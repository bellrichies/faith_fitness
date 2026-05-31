<?php

declare(strict_types=1);

namespace FaithFitness\Services\Payment;

use FaithFitness\Support\Logger;

final class PaystackGateway implements PaymentGatewayInterface
{
    private string $baseUrl;

    public function __construct(
        private readonly string $secretKey,
        private readonly string $webhookSecret,
        private readonly Logger $logger,
        private readonly int    $timeout = 30,
        string                  $baseUrl = 'https://api.paystack.co',
    ) {
        $this->baseUrl = rtrim($baseUrl !== '' ? $baseUrl : 'https://api.paystack.co', '/');
    }

    public function initializePayment(PaymentInitializationData $data): PaymentInitializationResult
    {
        $payload = [
            'email'        => $data->email,
            'amount'       => $data->amountInKobo(),
            'currency'     => $data->currency,
            'reference'    => $data->reference,
            'callback_url' => $data->callbackUrl,
            'metadata'     => $data->metadata,
        ];

        try {
            $response = $this->post('/transaction/initialize', $payload);
        } catch (\RuntimeException $e) {
            $this->logger->error('Paystack initialization failed.', ['error' => $e->getMessage(), 'reference' => $data->reference]);

            return new PaymentInitializationResult(
                success: false,
                reference: $data->reference,
                authorizationUrl: '',
                errorMessage: $e->getMessage()
            );
        }

        if (! ($response['status'] ?? false)) {
            $this->logger->error('Paystack initialization rejected by gateway.', [
                'reference' => $data->reference,
                'code'      => $response['code'] ?? null,
                'type'      => $response['type'] ?? null,
                'message'   => $response['message'] ?? null,
            ]);

            return new PaymentInitializationResult(
                success: false,
                reference: $data->reference,
                authorizationUrl: '',
                errorMessage: $response['message'] ?? 'Payment initialization failed.'
            );
        }

        return new PaymentInitializationResult(
            success: true,
            reference: $response['data']['reference'] ?? $data->reference,
            authorizationUrl: $response['data']['authorization_url'] ?? '',
            accessCode: $response['data']['access_code'] ?? ''
        );
    }

    public function verifyPayment(string $reference): PaymentVerificationResult
    {
        try {
            $response = $this->get('/transaction/verify/' . urlencode($reference));
        } catch (\RuntimeException $e) {
            $isTimeout = str_contains($e->getMessage(), 'timed out') || str_contains($e->getMessage(), 'timeout');
            $this->logger->error('Paystack verification error.', ['reference' => $reference, 'error' => $e->getMessage(), 'is_timeout' => $isTimeout]);

            return new PaymentVerificationResult(
                success: false,
                status: 'unknown',
                reference: $reference,
                amount: 0.0,
                currency: 'NGN',
                isTimeout: $isTimeout,
                errorMessage: $isTimeout ? 'Payment gateway unreachable.' : $e->getMessage()
            );
        }

        if (! ($response['status'] ?? false)) {
            return new PaymentVerificationResult(
                success: false,
                status: 'failed',
                reference: $reference,
                amount: 0.0,
                currency: 'NGN',
                errorMessage: $response['message'] ?? 'Verification failed.'
            );
        }

        $data   = $response['data'];
        $status = $data['status'] ?? 'failed';

        return new PaymentVerificationResult(
            success: $status === 'success',
            status: $status === 'success' ? 'success' : 'failed',
            reference: $data['reference'] ?? $reference,
            amount: (float) (($data['amount'] ?? 0) / 100),
            currency: $data['currency'] ?? 'NGN',
            gatewayResponse: [
                'id'          => $data['id'] ?? null,
                'status'      => $data['status'] ?? null,
                'channel'     => $data['channel'] ?? null,
                'paid_at'     => $data['paid_at'] ?? null,
                'fees'        => $data['fees'] ?? null,
            ]
        );
    }

    public function verifyWebhookSignature(array $headers, string $payload): bool
    {
        $signature = $headers['x-paystack-signature'] ?? $headers['X-Paystack-Signature'] ?? '';

        if ($signature === '') {
            return false;
        }

        $expected = hash_hmac('sha512', $payload, $this->webhookSecret);

        return hash_equals($expected, $signature);
    }

    /**
     * Redact personally identifiable information before logging a request payload.
     *
     * @param array<string, mixed> $data
     * @return array<string, mixed>
     */
    private function redactPayload(array $data): array
    {
        if (isset($data['email']) && \is_string($data['email'])) {
            $data['email'] = preg_replace('/(?<=.).(?=.*@)/', '*', $data['email']);
        }

        return $data;
    }

    /**
     * @param array<string, mixed> $data
     * @return array<string, mixed>
     */
    private function post(string $path, array $data): array
    {
        return $this->request('POST', $path, $data);
    }

    /**
     * @return array<string, mixed>
     */
    private function get(string $path): array
    {
        return $this->request('GET', $path, []);
    }

    /**
     * @param array<string, mixed> $data
     * @return array<string, mixed>
     */
    private function request(string $method, string $path, array $data): array
    {
        if ($this->secretKey === '') {
            throw new \RuntimeException('Paystack secret key is not configured.');
        }

        $url  = $this->baseUrl . $path;
        $curl = curl_init();

        $options = [
            CURLOPT_URL            => $url,
            CURLOPT_RETURNTRANSFER => true,
            CURLOPT_TIMEOUT        => $this->timeout,
            CURLOPT_CONNECTTIMEOUT => 10,
            CURLOPT_HTTPHEADER     => [
                'Authorization: Bearer ' . $this->secretKey,
                'Content-Type: application/json',
                'Cache-Control: no-cache',
            ],
            CURLOPT_SSL_VERIFYPEER => true,
            CURLOPT_SSL_VERIFYHOST => 2,
        ];

        if ($method === 'POST') {
            $options[CURLOPT_POST]       = true;
            $options[CURLOPT_POSTFIELDS] = json_encode($data);
        }

        // Log the outgoing request. Never log the secret key; redact PII from the payload.
        $this->logger->info('Paystack request →', [
            'method'  => $method,
            'url'     => $url,
            'payload' => $this->redactPayload($data),
        ]);

        curl_setopt_array($curl, $options);

        $response   = curl_exec($curl);
        $errno      = curl_errno($curl);
        $error      = curl_error($curl);
        $httpStatus = (int) curl_getinfo($curl, CURLINFO_HTTP_CODE);
        curl_close($curl);

        if ($errno !== 0 || $response === false) {
            $this->logger->error('Paystack request transport failure.', [
                'method'      => $method,
                'url'         => $url,
                'curl_errno'  => $errno,
                'curl_error'  => $error,
                'http_status' => $httpStatus,
            ]);

            throw new \RuntimeException("Paystack API connection error ({$errno}): {$error}");
        }

        $decoded = json_decode((string) $response, true);

        if (! \is_array($decoded)) {
            $this->logger->error('Paystack returned a non-JSON response.', [
                'method'      => $method,
                'url'         => $url,
                'http_status' => $httpStatus,
                'body'        => mb_substr((string) $response, 0, 500),
            ]);

            throw new \RuntimeException("Invalid response from Paystack (HTTP {$httpStatus}).");
        }

        // Log the response envelope (status flag, business code, message) for diagnostics.
        $this->logger->info('Paystack response ←', [
            'http_status' => $httpStatus,
            'status'      => $decoded['status'] ?? null,
            'code'        => $decoded['code'] ?? null,
            'message'     => $decoded['message'] ?? null,
        ]);

        // Paystack returns its own {status:false,message} envelope for business errors
        // (e.g. disabled_merchant) even with non-2xx HTTP codes. Pass the decoded body
        // through so callers can surface the precise message; only throw on a transport
        // failure that produced no usable JSON (handled above).
        return $decoded;
    }
}

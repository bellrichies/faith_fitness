<?php

declare(strict_types=1);

namespace FaithFitness\Controllers;

use FaithFitness\Services\PaymentService;
use FaithFitness\Support\Logger;
use FaithFitness\Support\Request;
use FaithFitness\Support\Response;

final class PaymentWebhookController
{
    public function __construct(
        private readonly PaymentService $paymentService,
        private readonly Logger         $logger,
    ) {
    }

    /** POST /payment/webhook/paystack */
    public function paystack(Request $request): Response
    {
        $rawBody = $request->rawBody();
        $headers = $this->normalizeHeaders($request);

        try {
            $this->paymentService->handleWebhook($headers, $rawBody, 'paystack');
        } catch (\RuntimeException $e) {
            $this->logger->error('Paystack webhook error.', ['error' => $e->getMessage()]);

            return Response::json(['error' => 'Webhook rejected.'], 401);
        } catch (\Throwable $e) {
            $this->logger->error('Paystack webhook processing error.', ['error' => $e->getMessage()]);

            return Response::json(['error' => 'Internal error.'], 500);
        }

        return Response::json(['status' => 'ok']);
    }

    /** POST /payment/webhook/flutterwave */
    public function flutterwave(Request $request): Response
    {
        $rawBody = $request->rawBody();
        $headers = $this->normalizeHeaders($request);

        try {
            $this->paymentService->handleWebhook($headers, $rawBody, 'flutterwave');
        } catch (\RuntimeException $e) {
            $this->logger->error('Flutterwave webhook error.', ['error' => $e->getMessage()]);

            return Response::json(['error' => 'Webhook rejected.'], 401);
        } catch (\Throwable $e) {
            $this->logger->error('Flutterwave webhook processing error.', ['error' => $e->getMessage()]);

            return Response::json(['error' => 'Internal error.'], 500);
        }

        return Response::json(['status' => 'ok']);
    }

    /**
     * @return array<string, string>
     */
    private function normalizeHeaders(Request $request): array
    {
        $headers    = [];
        $serverKeys = $_SERVER;

        foreach ($serverKeys as $key => $value) {
            if (str_starts_with($key, 'HTTP_')) {
                $name           = strtolower(str_replace('_', '-', substr($key, 5)));
                $headers[$name] = (string) $value;
            }
        }

        return $headers;
    }
}

<?php

declare(strict_types=1);

namespace FaithFitness\Services\Payment;

use FaithFitness\Support\Logger;

/**
 * Flutterwave gateway stub — interface-compliant but not yet fully implemented.
 * Activate when Flutterwave live keys are provided.
 */
final class FlutterwaveGateway implements PaymentGatewayInterface
{
    public function __construct(
        private readonly string $secretKey,
        private readonly string $webhookSecret,
        private readonly Logger $logger,
        private readonly int    $timeout = 30,
    ) {
    }

    public function initializePayment(PaymentInitializationData $data): PaymentInitializationResult
    {
        $this->logger->info('Flutterwave gateway stub called — not yet implemented.', ['reference' => $data->reference]);

        return new PaymentInitializationResult(
            success: false,
            reference: $data->reference,
            authorizationUrl: '',
            errorMessage: 'Flutterwave gateway is not yet activated.'
        );
    }

    public function verifyPayment(string $reference): PaymentVerificationResult
    {
        return new PaymentVerificationResult(
            success: false,
            status: 'failed',
            reference: $reference,
            amount: 0.0,
            currency: 'NGN',
            errorMessage: 'Flutterwave gateway is not yet activated.'
        );
    }

    public function verifyWebhookSignature(array $headers, string $payload): bool
    {
        $signature = $headers['verif-hash'] ?? $headers['Verif-Hash'] ?? '';

        if ($signature === '' || $this->webhookSecret === '') {
            return false;
        }

        return hash_equals($this->webhookSecret, $signature);
    }
}

<?php

declare(strict_types=1);

namespace FaithFitness\Services\Payment;

interface PaymentGatewayInterface
{
    /**
     * Initialize a payment and return a result including the authorization URL.
     */
    public function initializePayment(PaymentInitializationData $data): PaymentInitializationResult;

    /**
     * Verify a payment by reference from the gateway API.
     */
    public function verifyPayment(string $reference): PaymentVerificationResult;

    /**
     * Verify the webhook signature.
     *
     * @param array<string, string> $headers
     */
    public function verifyWebhookSignature(array $headers, string $payload): bool;
}

<?php

declare(strict_types=1);

namespace FaithFitness\Services\Payment;

final class PaymentVerificationResult
{
    public function __construct(
        public readonly bool   $success,
        public readonly string $status,
        public readonly string $reference,
        public readonly float  $amount,
        public readonly string $currency,
        public readonly bool   $isTimeout = false,
        public readonly string $errorMessage = '',
        public readonly array  $gatewayResponse = [],
    ) {
    }

    public function isPaid(): bool
    {
        return $this->success && $this->status === 'success';
    }
}

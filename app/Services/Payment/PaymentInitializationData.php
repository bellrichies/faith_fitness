<?php

declare(strict_types=1);

namespace FaithFitness\Services\Payment;

final class PaymentInitializationData
{
    public function __construct(
        public readonly string $email,
        public readonly float  $amount,
        public readonly string $currency,
        public readonly string $reference,
        public readonly string $callbackUrl,
        public readonly array  $metadata = [],
    ) {
    }

    /** Return amount in smallest unit (kobo for NGN). */
    public function amountInKobo(): int
    {
        return (int) round($this->amount * 100);
    }
}

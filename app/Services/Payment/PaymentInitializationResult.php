<?php

declare(strict_types=1);

namespace FaithFitness\Services\Payment;

final class PaymentInitializationResult
{
    public function __construct(
        public readonly bool   $success,
        public readonly string $reference,
        public readonly string $authorizationUrl,
        public readonly string $accessCode = '',
        public readonly string $errorMessage = '',
    ) {
    }
}

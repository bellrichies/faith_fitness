<?php

declare(strict_types=1);

namespace FaithFitness\Tests\Unit;

use FaithFitness\Services\Payment\PaymentVerificationResult;
use PHPUnit\Framework\TestCase;

final class PaymentVerificationResultTest extends TestCase
{
    public function test_successful_payment_is_paid(): void
    {
        $result = new PaymentVerificationResult(
            success: true,
            status: 'success',
            reference: 'FFRL-ABC123',
            amount: 3500.0,
            currency: 'NGN'
        );

        $this->assertTrue($result->isPaid());
        $this->assertFalse($result->isTimeout);
    }

    public function test_failed_payment_is_not_paid(): void
    {
        $result = new PaymentVerificationResult(
            success: false,
            status: 'failed',
            reference: 'FFRL-ABC123',
            amount: 0.0,
            currency: 'NGN'
        );

        $this->assertFalse($result->isPaid());
    }

    public function test_timeout_result_is_not_paid(): void
    {
        $result = new PaymentVerificationResult(
            success: false,
            status: 'unknown',
            reference: 'FFRL-ABC123',
            amount: 0.0,
            currency: 'NGN',
            isTimeout: true,
            errorMessage: 'Gateway unreachable.'
        );

        $this->assertFalse($result->isPaid());
        $this->assertTrue($result->isTimeout);
    }

    public function test_success_status_without_success_flag_is_not_paid(): void
    {
        $result = new PaymentVerificationResult(
            success: false,
            status: 'success',
            reference: 'FFRL-ABC123',
            amount: 3500.0,
            currency: 'NGN'
        );

        // Both flags must be true
        $this->assertFalse($result->isPaid());
    }
}

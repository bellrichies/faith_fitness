<?php

declare(strict_types=1);

namespace FaithFitness\Tests\Unit;

use FaithFitness\Services\Payment\PaystackGateway;
use FaithFitness\Support\Logger;
use PHPUnit\Framework\TestCase;

final class WebhookSignatureTest extends TestCase
{
    private function makeGateway(string $secret): PaystackGateway
    {
        $logger = new Logger(sys_get_temp_dir(), 'error');

        return new PaystackGateway('pk_test_fake', $secret, $logger);
    }

    public function test_valid_signature_is_accepted(): void
    {
        $secret  = 'webhook_secret_123';
        $payload = '{"event":"charge.success","data":{"reference":"FFRL-TEST"}}';
        $sig     = hash_hmac('sha512', $payload, $secret);

        $gateway = $this->makeGateway($secret);

        $this->assertTrue($gateway->verifyWebhookSignature(
            ['x-paystack-signature' => $sig],
            $payload
        ));
    }

    public function test_invalid_signature_is_rejected(): void
    {
        $gateway = $this->makeGateway('webhook_secret_123');

        $this->assertFalse($gateway->verifyWebhookSignature(
            ['x-paystack-signature' => 'invalid_signature'],
            '{"event":"charge.success"}'
        ));
    }

    public function test_missing_signature_header_is_rejected(): void
    {
        $gateway = $this->makeGateway('webhook_secret_123');

        $this->assertFalse($gateway->verifyWebhookSignature(
            [],
            '{"event":"charge.success"}'
        ));
    }

    public function test_tampered_payload_is_rejected(): void
    {
        $secret          = 'webhook_secret_123';
        $originalPayload = '{"event":"charge.success","data":{"amount":350000}}';
        $tamperedPayload = '{"event":"charge.success","data":{"amount":100}}';
        $sig             = hash_hmac('sha512', $originalPayload, $secret);

        $gateway = $this->makeGateway($secret);

        $this->assertFalse($gateway->verifyWebhookSignature(
            ['x-paystack-signature' => $sig],
            $tamperedPayload
        ));
    }
}

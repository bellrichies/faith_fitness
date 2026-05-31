<?php

declare(strict_types=1);

namespace FaithFitness\Services;

use FaithFitness\Repositories\PaymentRepository;
use FaithFitness\Repositories\RegistrationRepository;
use FaithFitness\Services\Payment\PaymentGatewayInterface;
use FaithFitness\Services\Payment\PaymentInitializationData;
use FaithFitness\Services\Payment\PaymentInitializationResult;
use FaithFitness\Services\Payment\PaymentVerificationResult;
use FaithFitness\Support\Config;
use FaithFitness\Support\Database;
use FaithFitness\Support\Logger;

final class PaymentService
{
    public function __construct(
        private readonly Database               $db,
        private readonly PaymentRepository      $paymentRepo,
        private readonly RegistrationRepository $registrationRepo,
        private readonly PaymentGatewayInterface $gateway,
        private readonly EmailQueueService      $emailQueue,
        private readonly Config                 $config,
        private readonly Logger                 $logger,
    ) {
    }

    /**
     * Initialize payment for a registration.
     */
    public function initialize(string $registrationCode): PaymentInitializationResult
    {
        $registration = $this->registrationRepo->findByCode($registrationCode);

        if (! $registration) {
            throw new \RuntimeException('Registration not found.');
        }

        if (! in_array($registration['status'], ['pending_payment', 'payment_processing', 'failed'], true)) {
            throw new \RuntimeException('This registration cannot be paid.');
        }

        // Supersede any earlier un-completed attempts so we never accumulate
        // duplicate pending rows for the same registration.
        $this->paymentRepo->abandonPendingForRegistration((int) $registration['id']);

        $reference = $this->generateReference();
        $gateway   = $this->config->get('payment.default', 'paystack');

        // Create payment record before redirecting
        $paymentId = $this->paymentRepo->create([
            'registration_id' => (int) $registration['id'],
            'gateway'         => $gateway,
            'reference'       => $reference,
            'amount'          => $registration['amount'],
            'currency'        => $registration['currency'] ?? 'NGN',
            'status'          => 'pending',
            'created_at'      => date('Y-m-d H:i:s'),
            'updated_at'      => date('Y-m-d H:i:s'),
        ]);

        $initData = new PaymentInitializationData(
            email: $registration['email'],
            amount: (float) $registration['amount'],
            currency: $registration['currency'] ?? 'NGN',
            reference: $reference,
            callbackUrl: url('/payment/callback'),
            metadata: [
                'registration_code' => $registration['registration_code'],
                'full_name'         => $registration['full_name'],
                'payment_id'        => $paymentId,
            ]
        );

        $result = $this->gateway->initializePayment($initData);
        if ($result->success) {
            $this->logger->info('Payment initialized successfully.', [
                'reference' => $reference,
                'reg_code'  => $registrationCode,
            ]);
            $this->paymentRepo->updateAuthorizationUrl($paymentId, $result->authorizationUrl);
            
            // Move registration to payment_processing
            $this->registrationRepo->updateStatus((int) $registration['id'], 'payment_processing');
        } else {
            $this->paymentRepo->markFailed($paymentId, ['error' => $result->errorMessage]);
            $this->logger->error('Payment initialization failed.', [
                'reference' => $reference,
                'error'     => $result->errorMessage,
                'reg_code'  => $registrationCode,
            ]);
        }

        return $result;
    }

    /**
     * Handle payment callback from gateway.
     */
    public function handleCallback(string $reference): PaymentVerificationResult
    {
        $payment = $this->paymentRepo->findByReference($reference);

        if (! $payment) {
            $this->logger->error('Payment callback: reference not found.', ['reference' => $reference]);

            return new PaymentVerificationResult(
                success: false,
                status: 'failed',
                reference: $reference,
                amount: 0.0,
                currency: 'NGN',
                errorMessage: 'Payment record not found.'
            );
        }

        // If already confirmed, return success without re-processing
        if ($payment['status'] === 'success') {
            $this->logger->info('Payment callback: already confirmed.', ['reference' => $reference]);

            return new PaymentVerificationResult(
                success: true,
                status: 'success',
                reference: $reference,
                amount: (float) $payment['amount'],
                currency: $payment['currency']
            );
        }

        $result = $this->gateway->verifyPayment($reference);

        if ($result->isTimeout) {
            // Do NOT change status — leave for reconciliation. Registration stays payment_processing.
            $this->logger->error('Payment callback: gateway timeout/unreachable.', ['reference' => $reference]);

            return $result;
        }

        if ($result->isPaid()) {
            $confirmed = $this->confirmPayment($payment, $result);

            if (! $confirmed) {
                // Gateway said paid but our checks rejected it (amount/currency mismatch).
                // Surface as a non-paid result so the user is not sent to the success page.
                return new PaymentVerificationResult(
                    success: false,
                    status: 'failed',
                    reference: $reference,
                    amount: $result->amount,
                    currency: $result->currency,
                    errorMessage: 'Payment could not be verified against your registration. Please contact support.',
                    gatewayResponse: $result->gatewayResponse
                );
            }

            return $result;
        }

        // Definitive verification failure — mark payment failed and keep registration payable.
        $this->paymentRepo->markFailed((int) $payment['id'], $result->gatewayResponse);
        $this->registrationRepo->updateStatus((int) $payment['registration_id'], 'failed');
        $this->logger->info('Payment callback: payment failed.', ['reference' => $reference, 'status' => $result->status]);

        return $result;
    }

    /**
     * Handle webhook from payment gateway.
     */
    public function handleWebhook(array $headers, string $rawBody, string $gateway): void
    {
        if (! $this->gateway->verifyWebhookSignature($headers, $rawBody)) {
            $this->logger->error('Webhook signature verification failed.', ['gateway' => $gateway]);
            throw new \RuntimeException('Invalid webhook signature.');
        }

        $payload = json_decode($rawBody, true);

        if (! is_array($payload)) {
            throw new \RuntimeException('Invalid webhook payload.');
        }

        $event     = $payload['event'] ?? '';
        $reference = $payload['data']['reference'] ?? '';

        $this->logger->info('Webhook received.', ['gateway' => $gateway, 'event' => $event, 'reference' => $reference]);

        if (! in_array($event, ['charge.success', 'payment.completed'], true) || $reference === '') {
            return;
        }

        $payment = $this->paymentRepo->findByReference($reference);

        if (! $payment) {
            $this->logger->error('Webhook: reference not found.', ['reference' => $reference]);

            return;
        }

        // Idempotent: skip if already confirmed
        if ($payment['status'] === 'success') {
            $this->logger->info('Webhook: already confirmed, skipping.', ['reference' => $reference]);

            return;
        }

        $result = $this->gateway->verifyPayment($reference);

        if ($result->isPaid()) {
            $this->confirmPayment($payment, $result);
        }
    }

    /**
     * Mark payment and registration as paid in a single transaction.
     *
     * @return bool True if the payment was confirmed (or already confirmed); false if rejected.
     */
    private function confirmPayment(array $payment, PaymentVerificationResult $result): bool
    {
        // Idempotency: never downgrade a paid registration
        $registration = $this->registrationRepo->find((int) $payment['registration_id']);

        if (! $registration) {
            $this->logger->error('Confirm payment: registration missing.', ['registration_id' => $payment['registration_id']]);

            return false;
        }

        if (in_array($registration['status'], ['paid', 'checked_in'], true)) {
            $this->logger->info('Confirm payment: registration already paid, skipping.', ['registration_id' => $payment['registration_id']]);

            return true;
        }

        // SECURITY: amount and currency must match the registration exactly.
        // A mismatch indicates tampering or a misrouted transaction — never confirm.
        $registrationAmount   = (float) $registration['amount'];
        $registrationCurrency = strtoupper((string) ($registration['currency'] ?? 'NGN'));
        $paidCurrency         = strtoupper($result->currency);

        if (abs($result->amount - $registrationAmount) > 0.01 || $paidCurrency !== $registrationCurrency) {
            $this->logger->error('Payment confirmation REJECTED: amount/currency mismatch.', [
                'expected_amount'   => $registrationAmount,
                'received_amount'   => $result->amount,
                'expected_currency' => $registrationCurrency,
                'received_currency' => $paidCurrency,
                'reference'         => $result->reference,
                'registration_id'   => $registration['id'],
            ]);

            // Flag the payment record so an admin can reconcile; do NOT mark the registration paid.
            $this->paymentRepo->markFailed((int) $payment['id'], array_merge($result->gatewayResponse, [
                'rejection_reason' => 'amount_or_currency_mismatch',
                'expected_amount'  => $registrationAmount,
                'received_amount'  => $result->amount,
            ]));

            return false;
        }

        $this->db->transaction(function () use ($payment, $result, $registration): void {
            $this->paymentRepo->markSuccess((int) $payment['id'], $result->gatewayResponse);
            $this->registrationRepo->markPaid((int) $registration['id']);

            $this->logger->info('Payment confirmed.', [
                'payment_id'      => $payment['id'],
                'registration_id' => $registration['id'],
                'reference'       => $result->reference,
            ]);
        });

        // Queue confirmation emails outside the transaction
        $this->emailQueue->dispatchIfNotQueued('registration_confirmation', (int) $registration['id'], [
            'registration_id'   => (int) $registration['id'],
            'registration_code' => $registration['registration_code'],
            'full_name'         => $registration['full_name'],
            'email'             => $registration['email'],
            'amount'            => $registration['amount'],
            'package_name'      => $payment['package_name'] ?? '',
        ]);

        $this->emailQueue->dispatchIfNotQueued('admin_new_registration', (int) $registration['id'], [
            'registration_id'   => (int) $registration['id'],
            'registration_code' => $registration['registration_code'],
            'full_name'         => $registration['full_name'],
            'email'             => $registration['email'],
            'amount'            => $registration['amount'],
        ]);

        return true;
    }

    private function generateReference(): string
    {
        do {
            $reference = 'FFRL-' . strtoupper(bin2hex(random_bytes(8)));
        } while ($this->paymentRepo->referenceExists($reference));

        return $reference;
    }
}

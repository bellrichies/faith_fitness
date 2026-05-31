<?php

declare(strict_types=1);

namespace FaithFitness\Tests\Feature;

use FaithFitness\Repositories\PaymentRepository;
use FaithFitness\Repositories\RegistrationRepository;
use FaithFitness\Services\EmailQueueService;
use FaithFitness\Services\Payment\PaymentGatewayInterface;
use FaithFitness\Services\Payment\PaymentInitializationData;
use FaithFitness\Services\Payment\PaymentInitializationResult;
use FaithFitness\Services\Payment\PaymentVerificationResult;
use FaithFitness\Services\PaymentService;
use FaithFitness\Support\Config;
use FaithFitness\Support\Database;
use FaithFitness\Support\Logger;
use PHPUnit\Framework\TestCase;

/**
 * Drives PaymentService against an in-memory SQLite database and a fake gateway
 * to prove the verify -> confirm flow records successful payments correctly,
 * rejects amount/currency mismatches, and is idempotent.
 */
final class PaymentConfirmationTest extends TestCase
{
    private \PDO $pdo;
    private Database $db;
    private PaymentRepository $payments;
    private RegistrationRepository $regs;

    protected function setUp(): void
    {
        $this->pdo = new \PDO('sqlite::memory:');
        $this->pdo->setAttribute(\PDO::ATTR_ERRMODE, \PDO::ERRMODE_EXCEPTION);
        $this->pdo->setAttribute(\PDO::ATTR_DEFAULT_FETCH_MODE, \PDO::FETCH_ASSOC);

        // Shim MySQL functions the repositories rely on, so the same SQL runs under SQLite.
        $this->pdo->sqliteCreateFunction('NOW', fn () => date('Y-m-d H:i:s'), 0);

        $this->pdo->exec('CREATE TABLE registrations (
            id INTEGER PRIMARY KEY AUTOINCREMENT, ticket_package_id INTEGER, registration_code TEXT,
            full_name TEXT, phone TEXT, email TEXT, status TEXT, amount REAL, currency TEXT,
            paid_at TEXT, checked_in_at TEXT, created_at TEXT, updated_at TEXT
        )');
        $this->pdo->exec('CREATE TABLE payments (
            id INTEGER PRIMARY KEY AUTOINCREMENT, registration_id INTEGER, gateway TEXT, reference TEXT,
            amount REAL, currency TEXT, status TEXT, authorization_url TEXT, gateway_response TEXT,
            paid_at TEXT, failed_at TEXT, created_at TEXT, updated_at TEXT
        )');
        $this->pdo->exec('CREATE TABLE ticket_packages (id INTEGER PRIMARY KEY, name TEXT, slug TEXT, price REAL, currency TEXT)');
        $this->pdo->exec('CREATE TABLE email_jobs (
            id INTEGER PRIMARY KEY AUTOINCREMENT, queue TEXT, job_type TEXT, payload TEXT, attempts INTEGER DEFAULT 0,
            max_attempts INTEGER DEFAULT 3, status TEXT, scheduled_at TEXT, attempted_at TEXT, failed_at TEXT,
            error_message TEXT, created_at TEXT, updated_at TEXT
        )');

        $logger = new Logger(sys_get_temp_dir(), 'error');
        $this->db = new Database([], $logger);
        (new \ReflectionProperty($this->db, 'connection'))->setValue($this->db, $this->pdo);

        $this->payments = new PaymentRepository($this->db);
        $this->regs     = new RegistrationRepository($this->db);
    }

    private function seedRegistration(string $status = 'payment_processing', float $amount = 3500.0): array
    {
        $now = date('Y-m-d H:i:s');
        $this->pdo->prepare('INSERT INTO registrations (ticket_package_id, registration_code, full_name, phone, email, status, amount, currency, created_at, updated_at) VALUES (1, ?, ?, ?, ?, ?, ?, "NGN", ?, ?)')
            ->execute(['FFRL-2026-TEST01', 'Jane Doe', '+2348000000000', 'jane@example.com', $status, $amount, $now, $now]);
        $regId = (int) $this->pdo->lastInsertId();

        $this->pdo->prepare('INSERT INTO payments (registration_id, gateway, reference, amount, currency, status, created_at, updated_at) VALUES (?, "paystack", ?, ?, "NGN", "pending", ?, ?)')
            ->execute([$regId, 'FFRL-REF-001', $amount, $now, $now]);

        return ['reg_id' => $regId, 'reference' => 'FFRL-REF-001'];
    }

    private function makeService(PaymentVerificationResult $verifyResult): PaymentService
    {
        $gateway = new class($verifyResult) implements PaymentGatewayInterface {
            public function __construct(private PaymentVerificationResult $r) {}
            public function initializePayment(PaymentInitializationData $d): PaymentInitializationResult {
                return new PaymentInitializationResult(true, $d->reference, 'https://checkout.test/x');
            }
            public function verifyPayment(string $reference): PaymentVerificationResult { return $this->r; }
            public function verifyWebhookSignature(array $headers, string $payload): bool { return true; }
        };

        $config = new Config(\dirname(__DIR__, 2));
        $logger = new Logger(sys_get_temp_dir(), 'error');

        // Real EmailQueueService writing to the in-memory email_jobs table
        $emailQueue = new EmailQueueService(new \FaithFitness\Repositories\EmailJobRepository($this->db), $logger, 3);

        return new PaymentService($this->db, $this->payments, $this->regs, $gateway, $emailQueue, $config, $logger);
    }

    public function test_successful_payment_marks_registration_paid(): void
    {
        $seed = $this->seedRegistration();
        $service = $this->makeService(new PaymentVerificationResult(
            success: true, status: 'success', reference: $seed['reference'], amount: 3500.0, currency: 'NGN'
        ));

        $result = $service->handleCallback($seed['reference']);

        $this->assertTrue($result->isPaid());
        $reg = $this->regs->find($seed['reg_id']);
        $this->assertSame('paid', $reg['status']);
        $this->assertNotNull($reg['paid_at']);
        $pay = $this->payments->findByReference($seed['reference']);
        $this->assertSame('success', $pay['status']);
    }

    public function test_amount_mismatch_is_rejected(): void
    {
        $seed = $this->seedRegistration('payment_processing', 3500.0);
        // Gateway claims paid but for the wrong amount (e.g. 100 NGN)
        $service = $this->makeService(new PaymentVerificationResult(
            success: true, status: 'success', reference: $seed['reference'], amount: 100.0, currency: 'NGN'
        ));

        $result = $service->handleCallback($seed['reference']);

        $this->assertFalse($result->isPaid(), 'Mismatched amount must not confirm');
        $reg = $this->regs->find($seed['reg_id']);
        $this->assertNotSame('paid', $reg['status']);
        $pay = $this->payments->findByReference($seed['reference']);
        $this->assertSame('failed', $pay['status']);
    }

    public function test_currency_mismatch_is_rejected(): void
    {
        $seed = $this->seedRegistration('payment_processing', 3500.0);
        $service = $this->makeService(new PaymentVerificationResult(
            success: true, status: 'success', reference: $seed['reference'], amount: 3500.0, currency: 'USD'
        ));

        $result = $service->handleCallback($seed['reference']);

        $this->assertFalse($result->isPaid(), 'Mismatched currency must not confirm');
        $reg = $this->regs->find($seed['reg_id']);
        $this->assertNotSame('paid', $reg['status']);
    }

    public function test_failed_verification_keeps_registration_payable(): void
    {
        $seed = $this->seedRegistration('payment_processing', 3500.0);
        $service = $this->makeService(new PaymentVerificationResult(
            success: false, status: 'failed', reference: $seed['reference'], amount: 0.0, currency: 'NGN'
        ));

        $result = $service->handleCallback($seed['reference']);

        $this->assertFalse($result->isPaid());
        $reg = $this->regs->find($seed['reg_id']);
        $this->assertSame('failed', $reg['status'], 'Failed payment leaves registration in retryable failed state');
        $pay = $this->payments->findByReference($seed['reference']);
        $this->assertSame('failed', $pay['status']);
    }

    public function test_duplicate_callback_is_idempotent(): void
    {
        $seed = $this->seedRegistration();
        $service = $this->makeService(new PaymentVerificationResult(
            success: true, status: 'success', reference: $seed['reference'], amount: 3500.0, currency: 'NGN'
        ));

        $service->handleCallback($seed['reference']);
        $firstPaidAt = $this->regs->find($seed['reg_id'])['paid_at'];

        // Second callback — must not error, must not change paid state
        $result = $service->handleCallback($seed['reference']);
        $this->assertTrue($result->isPaid());
        $reg = $this->regs->find($seed['reg_id']);
        $this->assertSame('paid', $reg['status']);
        $this->assertSame($firstPaidAt, $reg['paid_at']);

        // Only one successful payment row
        $count = (int) $this->pdo->query("SELECT COUNT(*) c FROM payments WHERE status='success'")->fetch()['c'];
        $this->assertSame(1, $count);
    }

    public function test_paid_registration_not_downgraded_by_late_failure(): void
    {
        $seed = $this->seedRegistration();
        // First confirm success
        $this->makeService(new PaymentVerificationResult(true, 'success', $seed['reference'], 3500.0, 'NGN'))
            ->handleCallback($seed['reference']);

        // Late failed webhook for the same reference
        $this->makeService(new PaymentVerificationResult(false, 'failed', $seed['reference'], 0.0, 'NGN'))
            ->handleWebhook(['x-paystack-signature' => 'x'], json_encode(['event' => 'charge.success', 'data' => ['reference' => $seed['reference']]]), 'paystack');

        $reg = $this->regs->find($seed['reg_id']);
        $this->assertSame('paid', $reg['status'], 'Paid registration must never be downgraded');
    }
}

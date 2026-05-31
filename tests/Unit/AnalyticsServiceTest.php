<?php

declare(strict_types=1);

namespace FaithFitness\Tests\Unit;

use FaithFitness\Services\AnalyticsService;
use FaithFitness\Services\Payment\PaymentVerificationResult;
use FaithFitness\Support\Database;
use FaithFitness\Support\Logger;
use PHPUnit\Framework\TestCase;

/**
 * Uses an in-memory SQLite database injected into Database via reflection,
 * because Database is final and cannot be mocked by PHPUnit.
 */
final class AnalyticsServiceTest extends TestCase
{
    private function buildService(array $registrations = [], array $payments = []): AnalyticsService
    {
        $pdo = new \PDO('sqlite::memory:');
        $pdo->setAttribute(\PDO::ATTR_ERRMODE, \PDO::ERRMODE_EXCEPTION);
        $pdo->setAttribute(\PDO::ATTR_DEFAULT_FETCH_MODE, \PDO::FETCH_ASSOC);

        $pdo->exec('CREATE TABLE registrations (
            id INTEGER PRIMARY KEY,
            status TEXT NOT NULL,
            ticket_package_id INTEGER DEFAULT 1,
            created_at TEXT NOT NULL DEFAULT CURRENT_TIMESTAMP
        )');

        $pdo->exec('CREATE TABLE payments (
            id INTEGER PRIMARY KEY,
            status TEXT NOT NULL,
            created_at TEXT NOT NULL DEFAULT CURRENT_TIMESTAMP
        )');

        foreach ($registrations as $r) {
            $pdo->prepare('INSERT INTO registrations (id, status, ticket_package_id, created_at) VALUES (?,?,?,?)')
                ->execute([$r['id'], $r['status'], $r['pkg'] ?? 1, $r['created_at'] ?? date('Y-m-d H:i:s')]);
        }

        foreach ($payments as $p) {
            $pdo->prepare('INSERT INTO payments (id, status, created_at) VALUES (?,?,?)')
                ->execute([$p['id'], $p['status'], $p['created_at'] ?? date('Y-m-d H:i:s')]);
        }

        $logger = new Logger(sys_get_temp_dir(), 'error');
        $db     = new Database([], $logger);

        (new \ReflectionProperty($db, 'connection'))->setValue($db, $pdo);

        return new AnalyticsService($db);
    }

    public function test_conversion_rate_returns_zero_when_no_registrations(): void
    {
        $this->assertSame(0.0, $this->buildService()->getConversionRate());
    }

    public function test_conversion_rate_correct_when_half_paid(): void
    {
        $service = $this->buildService([
            ['id' => 1, 'status' => 'paid'],
            ['id' => 2, 'status' => 'paid'],
            ['id' => 3, 'status' => 'pending_payment'],
            ['id' => 4, 'status' => 'pending_payment'],
        ]);

        $this->assertSame(50.0, $service->getConversionRate());
    }

    public function test_payment_success_rate_returns_zero_when_no_payments(): void
    {
        $this->assertSame(0.0, $this->buildService()->getPaymentSuccessRate());
    }

    public function test_payment_success_rate_correct_when_all_succeed(): void
    {
        $service = $this->buildService([], [
            ['id' => 1, 'status' => 'success'],
            ['id' => 2, 'status' => 'success'],
        ]);

        $this->assertSame(100.0, $service->getPaymentSuccessRate());
    }

    public function test_payment_success_rate_partial(): void
    {
        $service = $this->buildService([], [
            ['id' => 1, 'status' => 'success'],
            ['id' => 2, 'status' => 'failed'],
            ['id' => 3, 'status' => 'success'],
            ['id' => 4, 'status' => 'failed'],
        ]);

        $this->assertSame(50.0, $service->getPaymentSuccessRate());
    }

    /**
     * Abandoned registrations query uses MySQL DATE_SUB — skipped on SQLite.
     * Covered by integration tests against a real MySQL instance.
     */
    public function test_abandoned_excludes_paid_registrations(): void
    {
        $this->markTestSkipped('Abandoned-registration query requires MySQL DATE_SUB; run as an integration test.');
    }

    public function test_idempotency_rule_late_failure_does_not_mark_paid(): void
    {
        $result = new PaymentVerificationResult(
            success: false,
            status: 'failed',
            reference: 'REF-001',
            amount: 0.0,
            currency: 'NGN'
        );

        $this->assertFalse($result->isPaid());
    }
}

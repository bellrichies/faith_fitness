<?php

declare(strict_types=1);

namespace FaithFitness\Tests\Feature;

use FaithFitness\Repositories\PaymentRepository;
use FaithFitness\Repositories\RegistrationRepository;
use FaithFitness\Repositories\TicketPackageRepository;
use FaithFitness\Services\RegistrationService;
use FaithFitness\Support\Database;
use FaithFitness\Support\Logger;
use PHPUnit\Framework\TestCase;

/**
 * Verifies the registration recovery + duplicate-prevention rules against an
 * in-memory SQLite database (with a UNIQUE email/phone constraint mirroring
 * the production migration).
 */
final class RegistrationRecoveryTest extends TestCase
{
    private \PDO $pdo;
    private RegistrationService $service;
    private RegistrationRepository $regs;

    protected function setUp(): void
    {
        $this->pdo = new \PDO('sqlite::memory:');
        $this->pdo->setAttribute(\PDO::ATTR_ERRMODE, \PDO::ERRMODE_EXCEPTION);
        $this->pdo->setAttribute(\PDO::ATTR_DEFAULT_FETCH_MODE, \PDO::FETCH_ASSOC);
        $this->pdo->sqliteCreateFunction('NOW', fn () => date('Y-m-d H:i:s'), 0);

        $this->pdo->exec('CREATE TABLE ticket_packages (id INTEGER PRIMARY KEY, name TEXT, slug TEXT, price REAL, currency TEXT, is_active INTEGER)');
        $this->pdo->exec('CREATE TABLE registrations (
            id INTEGER PRIMARY KEY AUTOINCREMENT, ticket_package_id INTEGER, registration_code TEXT UNIQUE,
            full_name TEXT, phone TEXT UNIQUE, email TEXT UNIQUE, gender TEXT, age_range TEXT,
            emergency_contact TEXT, fitness_level TEXT, medical_note TEXT,
            waiver_accepted_at TEXT, consent_accepted_at TEXT, privacy_consent_at TEXT,
            status TEXT, amount REAL, currency TEXT, paid_at TEXT, checked_in_at TEXT,
            created_at TEXT, updated_at TEXT
        )');
        $this->pdo->prepare('INSERT INTO ticket_packages (id,name,slug,price,currency,is_active) VALUES (1,?,?,?,?,1)')
            ->execute(['Regular Pass', 'regular-pass', 3500.0, 'NGN']);
        $this->pdo->prepare('INSERT INTO ticket_packages (id,name,slug,price,currency,is_active) VALUES (2,?,?,?,?,1)')
            ->execute(['Premium Pass', 'premium-pass', 9500.0, 'NGN']);

        $logger = new Logger(sys_get_temp_dir(), 'error');
        $db = new Database([], $logger);
        (new \ReflectionProperty($db, 'connection'))->setValue($db, $this->pdo);

        $this->regs = new RegistrationRepository($db);
        $this->service = new RegistrationService(
            $db,
            $this->regs,
            new TicketPackageRepository($db),
            new PaymentRepository($db),
            $logger
        );
    }

    private function payload(array $overrides = []): array
    {
        return array_merge([
            'full_name'            => 'Jane Doe',
            'email'                => 'jane@example.com',
            'phone'                => '+2348011112222',
            'ticket_package_id'    => 1,
            'waiver_accepted'      => '1',
            'communication_consent'=> '1',
            'privacy_consent'      => '1',
        ], $overrides);
    }

    public function test_first_registration_is_created(): void
    {
        $r = $this->service->createOrResume($this->payload());
        $this->assertSame('created', $r['outcome']);
        $this->assertSame('pending_payment', $r['registration']['status']);
        $this->assertNotEmpty($r['registration']['registration_code']);
        $this->assertEqualsWithDelta(3500.0, (float) $r['registration']['amount'], 0.001);
    }

    public function test_resubmitting_same_email_resumes_not_duplicates(): void
    {
        $first  = $this->service->createOrResume($this->payload());
        $second = $this->service->createOrResume($this->payload(['full_name' => 'Jane Updated', 'ticket_package_id' => 2]));

        $this->assertSame('resumed', $second['outcome']);
        // Same underlying record (same code), not a new one.
        $this->assertSame($first['registration']['registration_code'], $second['registration']['registration_code']);
        // Details refreshed from the latest submission.
        $this->assertSame('Jane Updated', $second['registration']['full_name']);
        $this->assertEqualsWithDelta(9500.0, (float) $second['registration']['amount'], 0.001);
        // Exactly one row exists.
        $count = (int) $this->pdo->query('SELECT COUNT(*) c FROM registrations')->fetch()['c'];
        $this->assertSame(1, $count);
    }

    public function test_failed_registration_can_be_resumed(): void
    {
        $first = $this->service->createOrResume($this->payload());
        $this->regs->updateStatus((int) $first['registration']['id'], 'failed');

        $resumed = $this->service->createOrResume($this->payload());
        $this->assertSame('resumed', $resumed['outcome']);
        $this->assertSame('pending_payment', $resumed['registration']['status']);
    }

    public function test_cancelled_registration_is_reactivated(): void
    {
        $first = $this->service->createOrResume($this->payload());
        $this->regs->updateStatus((int) $first['registration']['id'], 'cancelled');

        $resumed = $this->service->createOrResume($this->payload());
        $this->assertSame('resumed', $resumed['outcome']);
        $this->assertSame('pending_payment', $resumed['registration']['status']);
    }

    public function test_paid_registration_blocks_new_registration(): void
    {
        $first = $this->service->createOrResume($this->payload());
        $this->regs->markPaid((int) $first['registration']['id']);

        $blocked = $this->service->createOrResume($this->payload());
        $this->assertSame('blocked', $blocked['outcome']);
        // Still exactly one registration; no duplicate created.
        $count = (int) $this->pdo->query('SELECT COUNT(*) c FROM registrations')->fetch()['c'];
        $this->assertSame(1, $count);
    }

    public function test_checked_in_registration_blocks_new_registration(): void
    {
        $first = $this->service->createOrResume($this->payload());
        $this->regs->markCheckedIn((int) $first['registration']['id']);

        $blocked = $this->service->createOrResume($this->payload());
        $this->assertSame('blocked', $blocked['outcome']);
    }

    public function test_duplicate_phone_with_different_email_resumes_same_record(): void
    {
        $this->service->createOrResume($this->payload());
        // Same phone, different email — phone match resumes the existing record.
        $second = $this->service->createOrResume($this->payload(['email' => 'different@example.com']));
        $this->assertSame('resumed', $second['outcome']);
        $count = (int) $this->pdo->query('SELECT COUNT(*) c FROM registrations')->fetch()['c'];
        $this->assertSame(1, $count);
    }

    public function test_distinct_applicants_create_separate_registrations(): void
    {
        $a = $this->service->createOrResume($this->payload());
        $b = $this->service->createOrResume($this->payload(['email' => 'bob@example.com', 'phone' => '+2349099998888', 'full_name' => 'Bob']));
        $this->assertSame('created', $a['outcome']);
        $this->assertSame('created', $b['outcome']);
        $count = (int) $this->pdo->query('SELECT COUNT(*) c FROM registrations')->fetch()['c'];
        $this->assertSame(2, $count);
    }

    public function test_inspect_classifies_states(): void
    {
        $this->assertSame('none', $this->service->inspect('nobody@example.com', '')['outcome']);

        $first = $this->service->createOrResume($this->payload());
        $this->assertSame('resumable', $this->service->inspect('jane@example.com', '')['outcome']);

        $this->regs->markPaid((int) $first['registration']['id']);
        $this->assertSame('blocked', $this->service->inspect('jane@example.com', '')['outcome']);
    }

    public function test_amount_always_copied_from_package_not_input(): void
    {
        // Even if a malicious "amount" is injected, the package price wins.
        $r = $this->service->createOrResume($this->payload(['amount' => 1]));
        $this->assertEqualsWithDelta(3500.0, (float) $r['registration']['amount'], 0.001);
    }
}

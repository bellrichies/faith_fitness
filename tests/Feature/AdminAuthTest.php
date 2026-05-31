<?php

declare(strict_types=1);

namespace FaithFitness\Tests\Feature;

use FaithFitness\Middleware\AuthMiddleware;
use FaithFitness\Middleware\RoleMiddleware;
use FaithFitness\Repositories\UserRepository;
use FaithFitness\Support\Database;
use FaithFitness\Support\Logger;
use FaithFitness\Support\Request;
use FaithFitness\Support\Response;
use FaithFitness\Support\Session;
use PHPUnit\Framework\TestCase;

/**
 * Verifies credential verification, role-based middleware gating, and the
 * seeded-user contract without needing a live HTTP server.
 */
final class AdminAuthTest extends TestCase
{
    private \PDO $pdo;
    private UserRepository $users;

    protected function setUp(): void
    {
        $this->pdo = new \PDO('sqlite::memory:');
        $this->pdo->setAttribute(\PDO::ATTR_ERRMODE, \PDO::ERRMODE_EXCEPTION);
        $this->pdo->setAttribute(\PDO::ATTR_DEFAULT_FETCH_MODE, \PDO::FETCH_ASSOC);
        $this->pdo->sqliteCreateFunction('NOW', fn () => date('Y-m-d H:i:s'), 0);

        $this->pdo->exec('CREATE TABLE users (
            id INTEGER PRIMARY KEY AUTOINCREMENT, name TEXT, email TEXT, password_hash TEXT,
            role TEXT, status TEXT, last_login_at TEXT, created_at TEXT, updated_at TEXT
        )');

        $logger = new Logger(sys_get_temp_dir(), 'error');
        $db = new Database([], $logger);
        (new \ReflectionProperty($db, 'connection'))->setValue($db, $this->pdo);
        $this->users = new UserRepository($db);

        $hash = password_hash('Password123!', PASSWORD_BCRYPT, ['cost' => 10]);
        $now  = date('Y-m-d H:i:s');
        $stmt = $this->pdo->prepare('INSERT INTO users (name,email,password_hash,role,status,created_at,updated_at) VALUES (?,?,?,?,?,?,?)');
        $stmt->execute(['System Administrator', 'admin@faithfitness.test',   $hash, 'super_admin',   'active',   $now, $now]);
        $stmt->execute(['Event Manager',        'manager@faithfitness.test', $hash, 'event_manager', 'active',   $now, $now]);
        $stmt->execute(['Check-In Staff',       'checkin@faithfitness.test', $hash, 'checkin_staff', 'active',   $now, $now]);
        $stmt->execute(['Retired Admin',        'retired@faithfitness.test', $hash, 'event_manager', 'inactive', $now, $now]);
    }

    // ── Seeded-user contract ──────────────────────────────────
    public function test_all_seeded_admins_verify_with_documented_password(): void
    {
        foreach (['admin@faithfitness.test', 'manager@faithfitness.test', 'checkin@faithfitness.test'] as $email) {
            $user = $this->users->findByEmail($email);
            $this->assertNotNull($user, "{$email} must exist");
            $this->assertSame('active', $user['status']);
            $this->assertTrue(password_verify('Password123!', $user['password_hash']), "{$email} password must verify");
        }
    }

    public function test_lookup_is_case_and_whitespace_insensitive_after_normalization(): void
    {
        // Mirrors the controller's normalization: strtolower(trim(...))
        $normalized = strtolower(trim('  Admin@FaithFitness.TEST  '));
        $user = $this->users->findByEmail($normalized);
        $this->assertNotNull($user);
        $this->assertSame('admin@faithfitness.test', $user['email']);
    }

    public function test_wrong_password_does_not_verify(): void
    {
        $user = $this->users->findByEmail('admin@faithfitness.test');
        $this->assertFalse(password_verify('WrongPassword', $user['password_hash']));
    }

    // ── AuthMiddleware ────────────────────────────────────────
    public function test_auth_middleware_blocks_anonymous(): void
    {
        $session = $this->freshSession();
        $mw = new AuthMiddleware($session);
        $resp = $mw->handle($this->request('GET', '/admin/dashboard'), fn () => Response::html('OK'));
        $this->assertSame(302, $resp->status());
        $this->assertSame('/admin/login', $resp->headers()['Location'] ?? null);
    }

    public function test_auth_middleware_allows_authenticated(): void
    {
        $session = $this->freshSession();
        $_SESSION['admin_user_id'] = 1;
        $mw = new AuthMiddleware($session);
        $resp = $mw->handle($this->request('GET', '/admin/dashboard'), fn () => Response::html('OK'));
        $this->assertSame(200, $resp->status());
        $this->assertSame('OK', $resp->content());
    }

    // ── RoleMiddleware (manager gate) ─────────────────────────
    public function test_role_middleware_blocks_checkin_staff_from_manager_routes(): void
    {
        $session = $this->freshSession();
        $_SESSION['admin_role'] = 'checkin_staff';
        $mw = new RoleMiddleware($session, ['super_admin', 'event_manager']);
        $resp = $mw->handle($this->request('GET', '/admin/settings'), fn () => Response::html('SETTINGS'));
        $this->assertSame(302, $resp->status());
        $this->assertSame('/admin/dashboard', $resp->headers()['Location'] ?? null);
    }

    public function test_role_middleware_allows_event_manager(): void
    {
        $session = $this->freshSession();
        $_SESSION['admin_role'] = 'event_manager';
        $mw = new RoleMiddleware($session, ['super_admin', 'event_manager']);
        $resp = $mw->handle($this->request('GET', '/admin/settings'), fn () => Response::html('SETTINGS'));
        $this->assertSame(200, $resp->status());
    }

    public function test_role_middleware_allows_super_admin(): void
    {
        $session = $this->freshSession();
        $_SESSION['admin_role'] = 'super_admin';
        $mw = new RoleMiddleware($session, ['super_admin', 'event_manager']);
        $resp = $mw->handle($this->request('GET', '/admin/settings'), fn () => Response::html('SETTINGS'));
        $this->assertSame(200, $resp->status());
    }

    public function test_role_middleware_returns_403_json_for_api(): void
    {
        $session = $this->freshSession();
        $_SESSION['admin_role'] = 'checkin_staff';
        $mw = new RoleMiddleware($session, ['super_admin', 'event_manager']);
        $resp = $mw->handle($this->request('GET', '/admin/settings', json: true), fn () => Response::html('x'));
        $this->assertSame(403, $resp->status());
    }

    private function freshSession(): Session
    {
        $_SESSION = [];
        // Real Session — get()/set() operate on the $_SESSION superglobal directly,
        // so no session_start() is required for these middleware checks.
        return new Session(new \FaithFitness\Support\Config(\dirname(__DIR__, 2)));
    }

    private function request(string $method, string $path, bool $json = false): Request
    {
        $headers = $json ? ['accept' => 'application/json'] : [];
        return new Request($method, $path, [], [], $headers, ['REMOTE_ADDR' => '127.0.0.1'], '', []);
    }
}

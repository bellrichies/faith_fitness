<?php

declare(strict_types=1);

namespace FaithFitness\Support;

final class Session
{
    public function __construct(private readonly Config $config)
    {
    }

    public function start(): void
    {
        if (session_status() === PHP_SESSION_ACTIVE) {
            return;
        }

        session_name((string) $this->config->get('app.session.name', 'faith_fitness_session'));
        session_set_cookie_params([
            'lifetime' => 0,
            'path'     => '/',
            'domain'   => '',
            'secure'   => (bool) $this->config->get('app.session.secure', false),
            'httponly' => (bool) $this->config->get('app.session.http_only', true),
            'samesite' => (string) $this->config->get('app.session.same_site', 'Lax'),
        ]);

        session_start();
    }

    public function close(): void
    {
        if (session_status() === PHP_SESSION_ACTIVE) {
            session_write_close();
        }
    }

    public function regenerate(): void
    {
        if (session_status() === PHP_SESSION_ACTIVE) {
            session_regenerate_id(true);
        }
    }

    public function get(string $key, mixed $default = null): mixed
    {
        return $_SESSION[$key] ?? $default;
    }

    public function set(string $key, mixed $value): void
    {
        $_SESSION[$key] = $value;
    }

    public function has(string $key): bool
    {
        return isset($_SESSION[$key]);
    }

    public function forget(string $key): void
    {
        unset($_SESSION[$key]);
    }

    /**
     * Read and immediately remove a flash value from session.
     */
    public function flash(string $key, mixed $default = null): mixed
    {
        $value = $_SESSION[$key] ?? $default;
        unset($_SESSION[$key]);

        return $value;
    }

    public function destroy(): void
    {
        if (session_status() === PHP_SESSION_ACTIVE) {
            $_SESSION = [];
            session_destroy();
            setcookie(session_name() ?: 'PHPSESSID', '', ['expires' => 0, 'path' => '/']);
        }
    }

    public function all(): array
    {
        return $_SESSION ?? [];
    }

    public function getId(): string
    {
        return session_id() ?: '';
    }
}

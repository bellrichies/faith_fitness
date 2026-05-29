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
            'path' => '/',
            'domain' => '',
            'secure' => (bool) $this->config->get('app.session.secure', false),
            'httponly' => (bool) $this->config->get('app.session.http_only', true),
            'samesite' => (string) $this->config->get('app.session.same_site', 'Lax'),
        ]);

        session_start();
    }

    public function regenerate(): void
    {
        if (session_status() === PHP_SESSION_ACTIVE) {
            session_regenerate_id(true);
        }
    }
}

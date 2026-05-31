<?php

declare(strict_types=1);

if (! function_exists('base_path')) {
    function base_path(string $path = ''): string
    {
        $basePath = defined('BASE_PATH') ? BASE_PATH : dirname(__DIR__, 2);

        return $path === '' ? $basePath : $basePath . DIRECTORY_SEPARATOR . ltrim($path, DIRECTORY_SEPARATOR);
    }
}

if (! function_exists('app_path')) {
    function app_path(string $path = ''): string
    {
        return base_path('app' . ($path !== '' ? DIRECTORY_SEPARATOR . ltrim($path, DIRECTORY_SEPARATOR) : ''));
    }
}

if (! function_exists('public_path')) {
    function public_path(string $path = ''): string
    {
        return base_path('public' . ($path !== '' ? DIRECTORY_SEPARATOR . ltrim($path, DIRECTORY_SEPARATOR) : ''));
    }
}

if (! function_exists('storage_path')) {
    function storage_path(string $path = ''): string
    {
        return base_path('storage' . ($path !== '' ? DIRECTORY_SEPARATOR . ltrim($path, DIRECTORY_SEPARATOR) : ''));
    }
}

if (! function_exists('env')) {
    function env(string $key, mixed $default = null): mixed
    {
        $value = $_ENV[$key] ?? $_SERVER[$key] ?? getenv($key);

        if ($value === false || $value === null) {
            return $default;
        }

        if (! is_string($value)) {
            return $value;
        }

        $normalized = strtolower(trim($value));

        return match ($normalized) {
            'true', '(true)' => true,
            'false', '(false)' => false,
            'null', '(null)' => null,
            'empty', '(empty)' => '',
            default => trim($value, "\"'"),
        };
    }
}

if (! function_exists('e')) {
    function e(mixed $value): string
    {
        return htmlspecialchars((string) $value, ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8');
    }
}

if (! function_exists('asset')) {
    function asset(string $path): string
    {
        return '/' . ltrim($path, '/');
    }
}

if (! function_exists('url')) {
    function url(string $path = ''): string
    {
        $path    = '/' . ltrim($path, '/');
        $baseUrl = rtrim((string) env('APP_URL', ''), '/');

        // In local development the built-in server may run on any port
        // (e.g. `php -S localhost:8002`). Prefer the actual request host so
        // generated links — and the Paystack callback URL — always match the
        // running server instead of a stale APP_URL. Production keeps using the
        // canonical APP_URL, which is also safe against Host-header injection.
        if (env('APP_ENV', 'production') === 'local' && ! empty($_SERVER['HTTP_HOST'])) {
            $isHttps = (! empty($_SERVER['HTTPS']) && strtolower((string) $_SERVER['HTTPS']) !== 'off')
                || (($_SERVER['SERVER_PORT'] ?? null) == 443);
            $baseUrl = ($isHttps ? 'https' : 'http') . '://' . $_SERVER['HTTP_HOST'];
        }

        return $baseUrl === '' ? $path : $baseUrl . $path;
    }
}

if (! function_exists('per_page')) {
    /**
     * Normalize a per-page request value to an allowed, capped option.
     */
    function per_page(mixed $raw, int $default = 20, array $allowed = [10, 20, 50, 100]): int
    {
        $value = (int) $raw;

        return in_array($value, $allowed, true) ? $value : $default;
    }
}

if (! function_exists('company_name')) {
    function company_name(): string
    {
        return (string) env('COMPANY_NAME', 'TomNash Fitness Hub');
    }
}

if (! function_exists('company_reg')) {
    function company_reg(): string
    {
        return (string) env('COMPANY_REG_NUMBER', '9578101');
    }
}

if (! function_exists('csrf_token')) {
    function csrf_token(): string
    {
        if (session_status() !== PHP_SESSION_ACTIVE) {
            return '';
        }

        if (! isset($_SESSION['_csrf_token'])) {
            $_SESSION['_csrf_token'] = bin2hex(random_bytes(32));
        }

        return $_SESSION['_csrf_token'];
    }
}

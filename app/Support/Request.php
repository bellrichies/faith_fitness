<?php

declare(strict_types=1);

namespace FaithFitness\Support;

final class Request
{
    /**
     * @param array<string, mixed> $query
     * @param array<string, mixed> $post
     * @param array<string, string> $headers
     * @param array<string, mixed> $server
     * @param array<string, mixed> $json
     */
    public function __construct(
        private readonly string $method,
        private readonly string $path,
        private readonly array $query,
        private readonly array $post,
        private readonly array $headers,
        private readonly array $server,
        private readonly string $rawBody = '',
        private readonly array $json = []
    ) {
    }

    public static function fromGlobals(): self
    {
        $rawBody = file_get_contents('php://input') ?: '';
        $headers = self::headersFromServer($_SERVER);
        $contentType = strtolower($headers['content-type'] ?? '');
        $json = [];

        if (str_contains($contentType, 'application/json') && $rawBody !== '') {
            $decoded = json_decode($rawBody, true);
            $json = is_array($decoded) ? $decoded : [];
        }

        return new self(
            strtoupper((string) ($_SERVER['REQUEST_METHOD'] ?? 'GET')),
            self::normalizePath((string) ($_SERVER['REQUEST_URI'] ?? '/')),
            $_GET,
            $_POST,
            $headers,
            $_SERVER,
            $rawBody,
            $json
        );
    }

    public function method(): string
    {
        return $this->method;
    }

    public function path(): string
    {
        return $this->path;
    }

    public function input(string $key, mixed $default = null): mixed
    {
        return $this->json[$key] ?? $this->post[$key] ?? $this->query[$key] ?? $default;
    }

    /**
     * @return array<string, mixed>
     */
    public function all(): array
    {
        return array_merge($this->query, $this->post, $this->json);
    }

    public function header(string $key, mixed $default = null): mixed
    {
        return $this->headers[strtolower($key)] ?? $default;
    }

    public function rawBody(): string
    {
        return $this->rawBody;
    }

    public function wantsJson(): bool
    {
        $accept = (string) $this->header('accept', '');
        $requestedWith = (string) $this->header('x-requested-with', '');

        return str_contains(strtolower($accept), 'application/json')
            || strtolower($requestedWith) === 'xmlhttprequest';
    }

    public function ip(): string
    {
        return (string) ($this->server['REMOTE_ADDR'] ?? '127.0.0.1');
    }

    public function userAgent(): string
    {
        return (string) ($this->server['HTTP_USER_AGENT'] ?? '');
    }

    /**
     * @param array<string, mixed> $server
     * @return array<string, string>
     */
    private static function headersFromServer(array $server): array
    {
        $headers = [];

        foreach ($server as $key => $value) {
            if (str_starts_with((string) $key, 'HTTP_')) {
                $name = strtolower(str_replace('_', '-', substr((string) $key, 5)));
                $headers[$name] = (string) $value;
            }
        }

        if (isset($server['CONTENT_TYPE'])) {
            $headers['content-type'] = (string) $server['CONTENT_TYPE'];
        }

        return $headers;
    }

    private static function normalizePath(string $uri): string
    {
        $path = parse_url($uri, PHP_URL_PATH);
        $path = is_string($path) && $path !== '' ? $path : '/';

        return '/' . trim($path, '/');
    }
}

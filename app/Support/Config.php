<?php

declare(strict_types=1);

namespace FaithFitness\Support;

final class Config
{
    /** @var array<string, mixed> */
    private array $items = [];

    public function __construct(private readonly string $basePath)
    {
    }

    public function load(string $directory = 'config'): void
    {
        $configPath = $this->basePath . DIRECTORY_SEPARATOR . trim($directory, DIRECTORY_SEPARATOR);

        foreach (glob($configPath . DIRECTORY_SEPARATOR . '*.php') ?: [] as $file) {
            $key = basename($file, '.php');
            $this->items[$key] = require $file;
        }
    }

    public function get(string $key, mixed $default = null): mixed
    {
        $segments = explode('.', $key);
        $value = $this->items;

        foreach ($segments as $segment) {
            if (! is_array($value) || ! array_key_exists($segment, $value)) {
                return $default;
            }

            $value = $value[$segment];
        }

        return $value;
    }

    /**
     * @return array<string, mixed>
     */
    public function all(): array
    {
        return $this->items;
    }
}

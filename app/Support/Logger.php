<?php

declare(strict_types=1);

namespace FaithFitness\Support;

use Throwable;

final class Logger
{
    public function __construct(
        private readonly string $logPath,
        private readonly string $minimumLevel = 'debug'
    ) {
    }

    /**
     * @param array<string, mixed> $context
     */
    public function log(string $level, string $message, array $context = []): void
    {
        // Logging must never crash the application. If the log destination is
        // not writable (e.g. wrong permissions on the production storage dir),
        // fall back to PHP's error_log and continue silently.
        try {
            if (! is_dir($this->logPath)) {
                @mkdir($this->logPath, 0775, true);
            }

            $record = [
                'timestamp' => gmdate('c'),
                'level' => $level,
                'message' => $message,
                'context' => $this->normalizeContext($context),
            ];

            $line = json_encode($record, JSON_UNESCAPED_SLASHES) . PHP_EOL;
            $file = $this->logPath . DIRECTORY_SEPARATOR . 'app-' . gmdate('Y-m-d') . '.log';

            $written = @file_put_contents($file, $line, FILE_APPEND | LOCK_EX);

            if ($written === false) {
                error_log(sprintf('[FaithFitness][%s] %s %s', $level, $message, $line));
            }
        } catch (Throwable $exception) {
            // Never propagate logging failures to the caller.
            error_log(sprintf(
                '[FaithFitness] Logger failure (%s): %s | original: [%s] %s',
                $exception::class,
                $exception->getMessage(),
                $level,
                $message
            ));
        }
    }

    /**
     * @param array<string, mixed> $context
     */
    public function error(string $message, array $context = []): void
    {
        $this->log('error', $message, $context);
    }

    /**
     * @param array<string, mixed> $context
     */
    public function info(string $message, array $context = []): void
    {
        $this->log('info', $message, $context);
    }

    /**
     * @param array<string, mixed> $context
     * @return array<string, mixed>
     */
    private function normalizeContext(array $context): array
    {
        foreach ($context as $key => $value) {
            if ($value instanceof Throwable) {
                $context[$key] = [
                    'class' => $value::class,
                    'message' => $value->getMessage(),
                    'file' => $value->getFile(),
                    'line' => $value->getLine(),
                ];
            }
        }

        return $context;
    }
}

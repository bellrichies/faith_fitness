<?php

declare(strict_types=1);

namespace FaithFitness\Support;

use ErrorException;
use Throwable;

final class ErrorHandler
{
    public function __construct(
        private readonly Config $config,
        private readonly Logger $logger
    ) {
    }

    public function register(): void
    {
        error_reporting(E_ALL);

        set_error_handler(function (int $severity, string $message, string $file, int $line): bool {
            if (! (error_reporting() & $severity)) {
                return false;
            }

            throw new ErrorException($message, 0, $severity, $file, $line);
        });

        set_exception_handler(function (Throwable $exception): void {
            $this->renderException($exception);
        });

        register_shutdown_function(function (): void {
            $error = error_get_last();

            if ($error === null || ! in_array($error['type'], [E_ERROR, E_PARSE, E_CORE_ERROR, E_COMPILE_ERROR], true)) {
                return;
            }

            $this->renderException(new ErrorException(
                $error['message'],
                0,
                $error['type'],
                $error['file'],
                $error['line']
            ));
        });
    }

    public function renderException(Throwable $exception): void
    {
        try {
            $this->logger->error('Unhandled application exception.', [
                'exception' => $exception,
            ]);
        } catch (Throwable $loggingFailure) {
            error_log('[FaithFitness] Failed to log unhandled exception: ' . $loggingFailure->getMessage());
        }

        $debug = (bool) $this->config->get('app.debug', false);
        $status = 500;

        if (! headers_sent()) {
            http_response_code($status);
            header('Content-Type: text/html; charset=UTF-8');
        }

        if ($debug) {
            echo '<h1>Application Error</h1>';
            echo '<pre>' . e($exception::class . ': ' . $exception->getMessage()) . "\n";
            echo e($exception->getFile() . ':' . $exception->getLine()) . "\n\n";
            echo e($exception->getTraceAsString()) . '</pre>';

            return;
        }

        echo '<h1>Something went wrong</h1>';
        echo '<p>The Faith & Fitness Rally Lagos team has been notified. Please try again shortly.</p>';
    }
}

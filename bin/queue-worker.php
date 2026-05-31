#!/usr/bin/env php
<?php

declare(strict_types=1);

/**
 * Email Queue Worker
 * Usage: php bin/queue-worker.php [--once]
 *
 * --once  Process available jobs and exit (useful for cron).
 * Without --once, runs continuously until SIGTERM or SIGINT.
 *
 * Environment:
 *   QUEUE_MAX_ATTEMPTS  Max delivery attempts before marking job failed (default: 3)
 *   QUEUE_RETRY_AFTER   Seconds to wait before retrying failed jobs (default: 90)
 */

define('BASE_PATH', dirname(__DIR__));

require_once BASE_PATH . '/vendor/autoload.php';

use Dotenv\Dotenv;
use FaithFitness\Repositories\EmailJobRepository;
use FaithFitness\Services\NotificationService;
use FaithFitness\Services\MailService;
use FaithFitness\Support\Config;
use FaithFitness\Support\Database;
use FaithFitness\Support\Logger;
use FaithFitness\Support\View;

if (is_file(BASE_PATH . '/.env')) {
    Dotenv::createImmutable(BASE_PATH)->safeLoad();
}

$config = new Config(BASE_PATH);
$config->load();

date_default_timezone_set((string) $config->get('app.timezone', 'Africa/Lagos'));

$logger = new Logger(BASE_PATH . '/storage/logs', 'info');

/** @var array $dbConfig */
$dbConfig = $config->get('database.connections.mysql', []);
$db       = new Database(is_array($dbConfig) ? $dbConfig : [], $logger);

$view         = new View(BASE_PATH . '/resources/views');
$mailService  = new MailService($config, $logger);
$notification = new NotificationService($mailService, $view, $config, $logger);
$jobRepo      = new EmailJobRepository($db);

$maxAttempts    = (int) $config->get('queue.max_attempts', 3);
$processOnce    = in_array('--once', $argv ?? [], true);
$stalledTimeout = 300;

$logger->info('Queue worker started.', ['once' => $processOnce]);

// Register graceful shutdown on POSIX signals
$running = true;
if (function_exists('pcntl_signal')) {
    pcntl_signal(SIGTERM, function () use (&$running) { $running = false; });
    pcntl_signal(SIGINT,  function () use (&$running) { $running = false; });
}

do {
    if (function_exists('pcntl_signal_dispatch')) {
        pcntl_signal_dispatch();
    }

    // Reset stalled jobs
    $reset = $jobRepo->resetStalProcessing($stalledTimeout);
    if ($reset > 0) {
        $logger->info("Reset {$reset} stalled processing job(s).");
    }

    $jobs = $jobRepo->fetchPending(10);

    if (empty($jobs)) {
        if ($processOnce) {
            break;
        }
        sleep(5);
        continue;
    }

    foreach ($jobs as $job) {
        if (! $running) {
            break 2;
        }

        $jobRepo->markProcessing((int) $job['id']);
        $logger->info("Processing job #{$job['id']} [{$job['job_type']}].");

        $payload = json_decode((string) $job['payload'], true) ?? [];

        try {
            dispatch($notification, $job['job_type'], $payload);
            $jobRepo->markSent((int) $job['id']);
            $logger->info("Job #{$job['id']} sent successfully.");
        } catch (\Throwable $e) {
            $attempts = (int) $job['attempts'] + 1;
            $logger->error("Job #{$job['id']} failed (attempt {$attempts}/{$maxAttempts}).", ['error' => $e->getMessage()]);

            if ($attempts >= $maxAttempts) {
                $jobRepo->markFailed((int) $job['id'], $e->getMessage());
                $logger->error("Job #{$job['id']} permanently failed after {$maxAttempts} attempts.");
            } else {
                $jobRepo->incrementAttempts((int) $job['id']);
            }
        }
    }

    if ($processOnce) {
        break;
    }

    sleep(3);

} while ($running);

$logger->info('Queue worker stopped.');

function dispatch(NotificationService $notification, string $jobType, array $payload): void
{
    match ($jobType) {
        'registration_confirmation'    => $notification->sendRegistrationConfirmation($payload),
        'admin_new_registration'       => $notification->sendAdminRegistrationAlert($payload),
        'payment_failure_alert'        => $notification->sendPaymentFailureAlert($payload),
        'sponsor_enquiry_notification' => $notification->sendSponsorEnquiryNotification($payload),
        default => throw new \RuntimeException("Unknown job type: {$jobType}"),
    };
}

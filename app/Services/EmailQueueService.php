<?php

declare(strict_types=1);

namespace FaithFitness\Services;

use FaithFitness\Repositories\EmailJobRepository;
use FaithFitness\Support\Logger;

final class EmailQueueService
{
    private const VALID_JOB_TYPES = [
        'registration_confirmation',
        'admin_new_registration',
        'payment_failure_alert',
        'sponsor_enquiry_notification',
    ];

    public function __construct(
        private readonly EmailJobRepository $repo,
        private readonly Logger             $logger,
        private readonly int                $maxAttempts = 3,
    ) {
    }

    /**
     * Write an email job to the queue. Never sends email directly.
     *
     * @param array<string, mixed> $payload
     */
    public function dispatch(string $jobType, array $payload, ?\DateTimeInterface $scheduledAt = null): void
    {
        if (! in_array($jobType, self::VALID_JOB_TYPES, true)) {
            $this->logger->error('Unknown email job type.', ['job_type' => $jobType]);
            throw new \InvalidArgumentException("Unknown email job type: {$jobType}");
        }

        $scheduled = $scheduledAt ? $scheduledAt->format('Y-m-d H:i:s') : date('Y-m-d H:i:s');

        $id = $this->repo->create([
            'queue'        => 'default',
            'job_type'     => $jobType,
            'payload'      => json_encode($payload),
            'attempts'     => 0,
            'max_attempts' => $this->maxAttempts,
            'status'       => 'pending',
            'scheduled_at' => $scheduled,
            'created_at'   => date('Y-m-d H:i:s'),
            'updated_at'   => date('Y-m-d H:i:s'),
        ]);

        $this->logger->info('Email job queued.', ['job_id' => $id, 'job_type' => $jobType]);
    }

    /**
     * Dispatch without duplicating for already-queued jobs of the same type and registration.
     */
    public function dispatchIfNotQueued(string $jobType, int $registrationId, array $payload): void
    {
        if ($this->repo->hasDuplicateByTypeAndRegistration($jobType, $registrationId)) {
            $this->logger->info('Duplicate email job skipped.', ['job_type' => $jobType, 'registration_id' => $registrationId]);

            return;
        }

        $this->dispatch($jobType, $payload);
    }
}

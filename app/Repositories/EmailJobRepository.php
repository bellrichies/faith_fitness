<?php

declare(strict_types=1);

namespace FaithFitness\Repositories;

final class EmailJobRepository extends BaseRepository
{
    public function create(array $data): int
    {
        return $this->insertInto('email_jobs', $data);
    }

    public function find(int $id): ?array
    {
        return $this->findById('email_jobs', $id);
    }

    /**
     * Fetch pending jobs ready to process.
     */
    public function fetchPending(int $limit = 10): array
    {
        return $this->db->select(
            "SELECT * FROM email_jobs
             WHERE status = 'pending' AND scheduled_at <= NOW()
             ORDER BY scheduled_at ASC
             LIMIT ?",
            [$limit]
        );
    }

    /**
     * Reset stale processing jobs older than $timeoutSeconds back to pending.
     */
    public function resetStalProcessing(int $timeoutSeconds = 300): int
    {
        return $this->db->affectingStatement(
            "UPDATE email_jobs
             SET status = 'pending', updated_at = NOW()
             WHERE status = 'processing'
               AND updated_at < DATE_SUB(NOW(), INTERVAL ? SECOND)",
            [$timeoutSeconds]
        );
    }

    public function markProcessing(int $id): int
    {
        return $this->db->affectingStatement(
            "UPDATE email_jobs SET status = 'processing', attempted_at = NOW(), updated_at = NOW() WHERE id = ?",
            [$id]
        );
    }

    public function markSent(int $id): int
    {
        return $this->db->affectingStatement(
            "UPDATE email_jobs SET status = 'sent', updated_at = NOW() WHERE id = ?",
            [$id]
        );
    }

    public function markFailed(int $id, string $errorMessage): int
    {
        return $this->db->affectingStatement(
            "UPDATE email_jobs SET status = 'failed', failed_at = NOW(), error_message = ?, updated_at = NOW() WHERE id = ?",
            [$errorMessage, $id]
        );
    }

    public function incrementAttempts(int $id): int
    {
        return $this->db->affectingStatement(
            "UPDATE email_jobs SET attempts = attempts + 1, status = 'pending', scheduled_at = DATE_ADD(NOW(), INTERVAL 60 SECOND), updated_at = NOW() WHERE id = ?",
            [$id]
        );
    }

    public function countFailed(): int
    {
        return $this->count('email_jobs', "status = 'failed'");
    }

    public function hasDuplicateByTypeAndRegistration(string $jobType, int $registrationId): bool
    {
        $row = $this->db->selectOne(
            "SELECT id FROM email_jobs
             WHERE job_type = ?
               AND JSON_EXTRACT(payload, '$.registration_id') = ?
               AND status IN ('pending','processing','sent')
             LIMIT 1",
            [$jobType, $registrationId]
        );

        return $row !== null;
    }
}

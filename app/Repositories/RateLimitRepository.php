<?php

declare(strict_types=1);

namespace FaithFitness\Repositories;

final class RateLimitRepository extends BaseRepository
{
    public function findByKeyHash(string $keyHash): ?array
    {
        return $this->db->selectOne(
            'SELECT * FROM rate_limits WHERE key_hash = ? LIMIT 1',
            [$keyHash]
        );
    }

    public function increment(string $keyHash, int $windowSeconds): int
    {
        $existing = $this->findByKeyHash($keyHash);

        if (! $existing) {
            $this->db->query(
                'INSERT INTO rate_limits (key_hash, attempts, expires_at, created_at, updated_at)
                 VALUES (?, 1, DATE_ADD(NOW(), INTERVAL ? SECOND), NOW(), NOW())',
                [$keyHash, $windowSeconds]
            );

            return 1;
        }

        if (strtotime($existing['expires_at']) < time()) {
            $this->db->query(
                'UPDATE rate_limits SET attempts = 1, expires_at = DATE_ADD(NOW(), INTERVAL ? SECOND), updated_at = NOW() WHERE key_hash = ?',
                [$windowSeconds, $keyHash]
            );

            return 1;
        }

        $this->db->query(
            'UPDATE rate_limits SET attempts = attempts + 1, updated_at = NOW() WHERE key_hash = ?',
            [$keyHash]
        );

        return (int) $existing['attempts'] + 1;
    }

    public function countAttempts(string $keyHash): int
    {
        $row = $this->findByKeyHash($keyHash);

        if (! $row || strtotime($row['expires_at']) < time()) {
            return 0;
        }

        return (int) $row['attempts'];
    }

    public function reset(string $keyHash): void
    {
        $this->db->affectingStatement('DELETE FROM rate_limits WHERE key_hash = ?', [$keyHash]);
    }
}

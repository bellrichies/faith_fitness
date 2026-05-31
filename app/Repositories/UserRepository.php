<?php

declare(strict_types=1);

namespace FaithFitness\Repositories;

final class UserRepository extends BaseRepository
{
    public function find(int $id): ?array
    {
        return $this->findById('users', $id);
    }

    public function findByEmail(string $email): ?array
    {
        return $this->db->selectOne(
            'SELECT * FROM users WHERE email = ? LIMIT 1',
            [strtolower($email)]
        );
    }

    public function create(array $data): int
    {
        return $this->insertInto('users', $data);
    }

    public function updateLastLogin(int $id): void
    {
        $this->db->affectingStatement(
            'UPDATE users SET last_login_at = NOW(), updated_at = NOW() WHERE id = ?',
            [$id]
        );
    }

    public function updatePasswordHash(int $id, string $hash): void
    {
        $this->db->affectingStatement(
            'UPDATE users SET password_hash = ?, updated_at = NOW() WHERE id = ?',
            [$hash, $id]
        );
    }

    public function all(): array
    {
        return $this->db->select('SELECT id, name, email, role, status, last_login_at, created_at FROM users ORDER BY name ASC');
    }
}

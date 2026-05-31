<?php

declare(strict_types=1);

namespace FaithFitness\Repositories;

use FaithFitness\Support\Database;

abstract class BaseRepository
{
    public function __construct(
        protected readonly Database $db
    ) {
    }

    /**
     * @return array<string, mixed>|null
     */
    protected function findById(string $table, int $id): ?array
    {
        $row = $this->db->selectOne("SELECT * FROM `{$table}` WHERE id = ? LIMIT 1", [$id]);

        return $row ?: null;
    }

    /**
     * @param array<string, mixed> $data
     */
    protected function insertInto(string $table, array $data): int
    {
        $columns      = implode(', ', array_map(fn ($col) => "`{$col}`", array_keys($data)));
        $placeholders = implode(', ', array_fill(0, count($data), '?'));

        $this->db->query("INSERT INTO `{$table}` ({$columns}) VALUES ({$placeholders})", array_values($data));

        return (int) $this->db->lastInsertId();
    }

    /**
     * @param array<string, mixed> $data
     */
    protected function updateById(string $table, int $id, array $data): int
    {
        $sets = implode(', ', array_map(fn ($col) => "`{$col}` = ?", array_keys($data)));

        return $this->db->affectingStatement(
            "UPDATE `{$table}` SET {$sets}, updated_at = NOW() WHERE id = ?",
            [...array_values($data), $id]
        );
    }

    protected function deleteById(string $table, int $id): int
    {
        return $this->db->affectingStatement("DELETE FROM `{$table}` WHERE id = ?", [$id]);
    }

    protected function count(string $table, string $where = '1', array $bindings = []): int
    {
        $row = $this->db->selectOne("SELECT COUNT(*) AS total FROM `{$table}` WHERE {$where}", $bindings);

        return (int) ($row['total'] ?? 0);
    }

    /**
     * @return array<int, array<string, mixed>>
     */
    protected function paginate(string $sql, array $bindings, int $page, int $perPage): array
    {
        $offset = ($page - 1) * $perPage;

        return $this->db->select($sql . " LIMIT ? OFFSET ?", [...$bindings, $perPage, $offset]);
    }
}

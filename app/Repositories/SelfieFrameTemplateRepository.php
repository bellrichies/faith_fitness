<?php

declare(strict_types=1);

namespace FaithFitness\Repositories;

class SelfieFrameTemplateRepository extends BaseRepository
{
    private const TABLE = 'selfie_frame_templates';

    /** @return array<int, array<string, mixed>> */
    public function all(): array
    {
        return $this->db->select('SELECT * FROM `' . self::TABLE . '` ORDER BY id DESC');
    }

    /** @return array<string, mixed>|null */
    public function findActive(): ?array
    {
        $row = $this->db->selectOne(
            'SELECT * FROM `' . self::TABLE . '` WHERE `is_active` = 1 LIMIT 1'
        );
        return $row ?: null;
    }

    /** @return array<string, mixed>|null */
    public function findById(int $id): ?array
    {
        $row = $this->db->selectOne(
            'SELECT * FROM `' . self::TABLE . '` WHERE `id` = ? LIMIT 1',
            [$id]
        );
        return $row ?: null;
    }

    /** @param array<string, mixed> $data */
    public function create(array $data): int
    {
        $cols = implode(', ', array_map(fn ($col) => "`{$col}`", array_keys($data)));
        $phs  = implode(', ', array_fill(0, count($data), '?'));
        $this->db->query(
            "INSERT INTO `" . self::TABLE . "` ({$cols}) VALUES ({$phs})",
            array_values($data)
        );
        return (int) $this->db->lastInsertId();
    }

    /** @param array<string, mixed> $data */
    public function update(int $id, array $data): void
    {
        $sets = implode(', ', array_map(fn ($col) => "`{$col}` = ?", array_keys($data)));
        $this->db->affectingStatement(
            "UPDATE `" . self::TABLE . "` SET {$sets}, updated_at = NOW() WHERE id = ?",
            [...array_values($data), $id]
        );
    }

    public function deactivateAll(): void
    {
        $this->db->affectingStatement(
            "UPDATE `" . self::TABLE . "` SET `is_active` = 0, updated_at = NOW()"
        );
    }

    public function activate(int $id): void
    {
        $this->deactivateAll();
        $this->db->affectingStatement(
            "UPDATE `" . self::TABLE . "` SET `is_active` = 1, updated_at = NOW() WHERE id = ?",
            [$id]
        );
    }

    public function delete(int $id): void
    {
        $this->db->affectingStatement(
            "DELETE FROM `" . self::TABLE . "` WHERE id = ?",
            [$id]
        );
    }
}

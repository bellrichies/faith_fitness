<?php

declare(strict_types=1);

namespace FaithFitness\Repositories;

class SelfieFrameCampaignTextRepository extends BaseRepository
{
    private const TABLE = 'selfie_frame_campaign_texts';

    /** @return array<int, array<string, mixed>> */
    public function allActive(): array
    {
        return $this->db->select(
            'SELECT * FROM `' . self::TABLE . '` WHERE `is_active` = 1 ORDER BY `sort_order` ASC, `id` ASC'
        );
    }

    /** @return array<int, array<string, mixed>> */
    public function all(): array
    {
        return $this->db->select(
            'SELECT * FROM `' . self::TABLE . '` ORDER BY `sort_order` ASC, `id` ASC'
        );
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

    public function create(string $text, int $sortOrder = 0): int
    {
        $this->db->query(
            "INSERT INTO `" . self::TABLE . "` (`text`, `is_active`, `sort_order`) VALUES (?, 1, ?)",
            [$text, $sortOrder]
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

    public function delete(int $id): void
    {
        $this->db->affectingStatement(
            "DELETE FROM `" . self::TABLE . "` WHERE id = ?",
            [$id]
        );
    }
}

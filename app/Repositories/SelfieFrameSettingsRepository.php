<?php

declare(strict_types=1);

namespace FaithFitness\Repositories;

class SelfieFrameSettingsRepository extends BaseRepository
{
    private const TABLE = 'selfie_frame_settings';

    /** @return array<string, mixed>|null */
    public function first(): ?array
    {
        $row = $this->db->selectOne('SELECT * FROM `' . self::TABLE . '` LIMIT 1');
        return $row ?: null;
    }

    /** @param array<string, mixed> $data */
    public function updateOrCreate(array $data): void
    {
        $existing = $this->first();

        if ($existing) {
            $sets  = implode(', ', array_map(fn ($col) => "`{$col}` = ?", array_keys($data)));
            $id    = (int) $existing['id'];
            $this->db->affectingStatement(
                "UPDATE `" . self::TABLE . "` SET {$sets}, updated_at = NOW() WHERE id = ?",
                [...array_values($data), $id]
            );
        } else {
            $cols  = implode(', ', array_map(fn ($col) => "`{$col}`", array_keys($data)));
            $phs   = implode(', ', array_fill(0, count($data), '?'));
            $this->db->query(
                "INSERT INTO `" . self::TABLE . "` ({$cols}) VALUES ({$phs})",
                array_values($data)
            );
        }
    }

    public function setActiveTemplate(?int $templateId): void
    {
        $existing = $this->first();
        if ($existing) {
            $this->db->affectingStatement(
                "UPDATE `" . self::TABLE . "` SET `active_template_id` = ?, updated_at = NOW() WHERE id = ?",
                [$templateId, (int) $existing['id']]
            );
        }
    }
}

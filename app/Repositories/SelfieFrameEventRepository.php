<?php

declare(strict_types=1);

namespace FaithFitness\Repositories;

class SelfieFrameEventRepository extends BaseRepository
{
    private const TABLE = 'selfie_frame_events';

    private const ALLOWED_TYPES = [
        'page_view', 'photo_uploaded', 'preview_generated',
        'download_clicked', 'share_clicked', 'register_clicked', 'generation_failed',
    ];

    /** @param array<string, mixed> $data */
    public function record(array $data): void
    {
        $cols = implode(', ', array_map(fn ($col) => "`{$col}`", array_keys($data)));
        $phs  = implode(', ', array_fill(0, count($data), '?'));
        $this->db->query(
            "INSERT INTO `" . self::TABLE . "` ({$cols}) VALUES ({$phs})",
            array_values($data)
        );
    }

    public function isAllowedType(string $type): bool
    {
        return in_array($type, self::ALLOWED_TYPES, true);
    }

    /** @return array<string, int> */
    public function getCountsByType(): array
    {
        $rows = $this->db->select(
            'SELECT `event_type`, COUNT(*) AS cnt FROM `' . self::TABLE . '` GROUP BY `event_type`'
        );

        $counts = array_fill_keys(self::ALLOWED_TYPES, 0);
        foreach ($rows as $row) {
            $counts[$row['event_type']] = (int) $row['cnt'];
        }
        return $counts;
    }
}

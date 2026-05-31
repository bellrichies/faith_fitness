<?php

declare(strict_types=1);

namespace FaithFitness\Repositories;

final class EventSettingsRepository extends BaseRepository
{
    public function first(): ?array
    {
        return $this->db->selectOne('SELECT * FROM event_settings LIMIT 1');
    }

    public function update(array $data): int
    {
        $existing = $this->first();
        if (! $existing) {
            return 0;
        }

        return $this->updateById('event_settings', (int) $existing['id'], $data);
    }

    public function getSalesStatus(): string
    {
        $row = $this->db->selectOne('SELECT sales_status FROM event_settings LIMIT 1');

        return $row['sales_status'] ?? 'open';
    }
}

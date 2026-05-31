<?php

declare(strict_types=1);

namespace FaithFitness\Repositories;

final class MediaItemRepository extends BaseRepository
{
    public function find(int $id): ?array
    {
        return $this->findById('media_items', $id);
    }

    public function allActive(): array
    {
        return $this->db->select(
            'SELECT * FROM media_items WHERE is_active = 1 ORDER BY sort_order ASC, id ASC'
        );
    }

    public function all(): array
    {
        return $this->db->select('SELECT * FROM media_items ORDER BY sort_order ASC, id ASC');
    }

    public function create(array $data): int
    {
        return $this->insertInto('media_items', $data);
    }

    public function update(int $id, array $data): int
    {
        return $this->updateById('media_items', $id, $data);
    }

    public function delete(int $id): int
    {
        return $this->deleteById('media_items', $id);
    }

    public function setActive(int $id, bool $active): int
    {
        return $this->db->affectingStatement(
            'UPDATE media_items SET is_active = ?, updated_at = NOW() WHERE id = ?',
            [(int) $active, $id]
        );
    }

    public function updateSortOrder(int $id, int $sortOrder): int
    {
        return $this->db->affectingStatement(
            'UPDATE media_items SET sort_order = ?, updated_at = NOW() WHERE id = ?',
            [$sortOrder, $id]
        );
    }

    public function countActive(): int
    {
        return $this->count('media_items', 'is_active = 1');
    }
}

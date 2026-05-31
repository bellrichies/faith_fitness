<?php

declare(strict_types=1);

namespace FaithFitness\Repositories;

final class FaqRepository extends BaseRepository
{
    public function find(int $id): ?array
    {
        return $this->findById('faqs', $id);
    }

    public function allActive(): array
    {
        return $this->db->select('SELECT * FROM faqs WHERE is_active = 1 ORDER BY sort_order ASC, id ASC');
    }

    public function all(): array
    {
        return $this->db->select('SELECT * FROM faqs ORDER BY sort_order ASC, id ASC');
    }

    public function create(array $data): int
    {
        return $this->insertInto('faqs', $data);
    }

    public function update(int $id, array $data): int
    {
        return $this->updateById('faqs', $id, $data);
    }

    public function delete(int $id): int
    {
        return $this->deleteById('faqs', $id);
    }
}

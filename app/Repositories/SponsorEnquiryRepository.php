<?php

declare(strict_types=1);

namespace FaithFitness\Repositories;

final class SponsorEnquiryRepository extends BaseRepository
{
    public function find(int $id): ?array
    {
        return $this->findById('sponsor_enquiries', $id);
    }

    public function create(array $data): int
    {
        return $this->insertInto('sponsor_enquiries', $data);
    }

    public function updateStatus(int $id, string $status): int
    {
        return $this->db->affectingStatement(
            'UPDATE sponsor_enquiries SET status = ?, updated_at = NOW() WHERE id = ?',
            [$status, $id]
        );
    }

    /**
     * @return array{items: array<int, array<string, mixed>>, total: int}
     */
    public function list(array $filters = [], int $page = 1, int $perPage = 20): array
    {
        [$where, $bindings] = $this->buildWhere($filters);
        $total = (int) ($this->db->selectOne(
            "SELECT COUNT(*) AS cnt FROM sponsor_enquiries WHERE {$where}",
            $bindings
        )['cnt'] ?? 0);
        $items = $this->paginate(
            "SELECT * FROM sponsor_enquiries WHERE {$where} ORDER BY created_at DESC",
            $bindings,
            $page,
            $perPage
        );

        return ['items' => $items, 'total' => $total];
    }

    public function countNew(): int
    {
        return $this->count('sponsor_enquiries', 'status = ?', ['new']);
    }

    private function buildWhere(array $filters): array
    {
        $conditions = ['1'];
        $bindings   = [];
        if (! empty($filters['status']))        { $conditions[] = 'status = ?';        $bindings[] = $filters['status']; }
        if (! empty($filters['interest_type'])) { $conditions[] = 'interest_type = ?'; $bindings[] = $filters['interest_type']; }

        return [implode(' AND ', $conditions), $bindings];
    }
}

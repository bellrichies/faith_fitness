<?php

declare(strict_types=1);

namespace FaithFitness\Repositories;

final class LeadCaptureRepository extends BaseRepository
{
    public function create(array $data): int
    {
        return $this->insertInto('lead_captures', $data);
    }

    /**
     * @return array{items: array<int, array<string, mixed>>, total: int}
     */
    public function list(array $filters = [], int $page = 1, int $perPage = 20): array
    {
        [$where, $bindings] = $this->buildWhere($filters);
        $total = (int) ($this->db->selectOne(
            "SELECT COUNT(*) AS cnt FROM lead_captures WHERE {$where}",
            $bindings
        )['cnt'] ?? 0);
        $items = $this->paginate(
            "SELECT * FROM lead_captures WHERE {$where} ORDER BY created_at DESC",
            $bindings,
            $page,
            $perPage
        );

        return ['items' => $items, 'total' => $total];
    }

    public function exportAll(array $filters = []): array
    {
        [$where, $bindings] = $this->buildWhere($filters);

        return $this->db->select(
            "SELECT id, email, whatsapp_number, created_at FROM lead_captures WHERE {$where} ORDER BY created_at DESC",
            $bindings
        );
    }

    private function buildWhere(array $filters): array
    {
        $conditions = ['1'];
        $bindings   = [];
        if (! empty($filters['date_from'])) { $conditions[] = 'DATE(created_at) >= ?'; $bindings[] = $filters['date_from']; }
        if (! empty($filters['date_to']))   { $conditions[] = 'DATE(created_at) <= ?'; $bindings[] = $filters['date_to']; }

        return [implode(' AND ', $conditions), $bindings];
    }
}

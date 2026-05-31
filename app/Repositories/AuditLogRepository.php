<?php

declare(strict_types=1);

namespace FaithFitness\Repositories;

final class AuditLogRepository extends BaseRepository
{
    public function create(array $data): int
    {
        return $this->insertInto('admin_audit_logs', $data);
    }

    /**
     * @return array{items: array<int, array<string, mixed>>, total: int}
     */
    public function list(array $filters = [], int $page = 1, int $perPage = 30): array
    {
        [$where, $bindings] = $this->buildWhere($filters);
        $total = (int) ($this->db->selectOne(
            "SELECT COUNT(*) AS cnt FROM admin_audit_logs al WHERE {$where}",
            $bindings
        )['cnt'] ?? 0);
        $items = $this->paginate(
            "SELECT al.*, u.name AS user_name, u.email AS user_email
             FROM admin_audit_logs al
             LEFT JOIN users u ON u.id = al.user_id
             WHERE {$where}
             ORDER BY al.created_at DESC",
            $bindings,
            $page,
            $perPage
        );

        return ['items' => $items, 'total' => $total];
    }

    private function buildWhere(array $filters): array
    {
        $conditions = ['1'];
        $bindings   = [];
        if (! empty($filters['user_id']))   { $conditions[] = 'al.user_id = ?'; $bindings[] = $filters['user_id']; }
        if (! empty($filters['action']))    { $conditions[] = 'al.action LIKE ?'; $bindings[] = '%' . $filters['action'] . '%'; }
        if (! empty($filters['date_from'])) { $conditions[] = 'DATE(al.created_at) >= ?'; $bindings[] = $filters['date_from']; }
        if (! empty($filters['date_to']))   { $conditions[] = 'DATE(al.created_at) <= ?'; $bindings[] = $filters['date_to']; }

        return [implode(' AND ', $conditions), $bindings];
    }
}

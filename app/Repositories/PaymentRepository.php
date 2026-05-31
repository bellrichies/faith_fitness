<?php

declare(strict_types=1);

namespace FaithFitness\Repositories;

final class PaymentRepository extends BaseRepository
{
    public function find(int $id): ?array
    {
        return $this->findById('payments', $id);
    }

    public function findByReference(string $reference): ?array
    {
        return $this->db->selectOne(
            'SELECT p.*, r.registration_code, r.full_name, r.email, r.status AS registration_status, r.amount AS registration_amount, r.currency AS registration_currency
             FROM payments p
             JOIN registrations r ON r.id = p.registration_id
             WHERE p.reference = ? LIMIT 1',
            [$reference]
        );
    }

    public function findLatestForRegistration(int $registrationId): ?array
    {
        return $this->db->selectOne(
            'SELECT * FROM payments WHERE registration_id = ? ORDER BY created_at DESC LIMIT 1',
            [$registrationId]
        );
    }

    public function allForRegistration(int $registrationId): array
    {
        return $this->db->select(
            'SELECT * FROM payments WHERE registration_id = ? ORDER BY created_at DESC',
            [$registrationId]
        );
    }

    public function create(array $data): int
    {
        return $this->insertInto('payments', $data);
    }

    public function updateStatus(int $id, string $status): int
    {
        return $this->db->affectingStatement(
            'UPDATE payments SET status = ?, updated_at = NOW() WHERE id = ?',
            [$status, $id]
        );
    }

    public function markSuccess(int $id, array $gatewayResponse = []): int
    {
        return $this->db->affectingStatement(
            'UPDATE payments SET status = ?, paid_at = NOW(), gateway_response = ?, updated_at = NOW() WHERE id = ?',
            ['success', json_encode($gatewayResponse), $id]
        );
    }

    public function markFailed(int $id, array $gatewayResponse = []): int
    {
        return $this->db->affectingStatement(
            'UPDATE payments SET status = ?, failed_at = NOW(), gateway_response = ?, updated_at = NOW() WHERE id = ?',
            ['failed', json_encode($gatewayResponse), $id]
        );
    }

    public function updateAuthorizationUrl(int $id, string $url): int
    {
        return $this->db->affectingStatement(
            'UPDATE payments SET authorization_url = ?, updated_at = NOW() WHERE id = ?',
            [$url, $id]
        );
    }

    /**
     * Mark any still-pending payment attempts for a registration as abandoned.
     * Called before starting a fresh attempt so the table never accumulates
     * duplicate pending rows for the same registration.
     */
    public function abandonPendingForRegistration(int $registrationId): int
    {
        return $this->db->affectingStatement(
            "UPDATE payments SET status = 'abandoned', updated_at = NOW() WHERE registration_id = ? AND status = 'pending'",
            [$registrationId]
        );
    }

    public function referenceExists(string $reference): bool
    {
        return $this->db->selectOne(
            'SELECT id FROM payments WHERE reference = ? LIMIT 1',
            [$reference]
        ) !== null;
    }

    public function hasSuccessfulPayment(int $registrationId): bool
    {
        return $this->db->selectOne(
            'SELECT id FROM payments WHERE registration_id = ? AND status = ? LIMIT 1',
            [$registrationId, 'success']
        ) !== null;
    }

    /**
     * @return array{items: array<int, array<string, mixed>>, total: int}
     */
    public function list(array $filters = [], int $page = 1, int $perPage = 20): array
    {
        [$where, $bindings] = $this->buildListWhere($filters);
        $total = (int) ($this->db->selectOne(
            "SELECT COUNT(*) AS cnt FROM payments p JOIN registrations r ON r.id = p.registration_id WHERE {$where}",
            $bindings
        )['cnt'] ?? 0);
        $items = $this->paginate(
            "SELECT p.*, r.full_name, r.email, r.registration_code
             FROM payments p
             JOIN registrations r ON r.id = p.registration_id
             WHERE {$where}
             ORDER BY p.created_at DESC",
            $bindings,
            $page,
            $perPage
        );

        return ['items' => $items, 'total' => $total];
    }

    private function buildListWhere(array $filters): array
    {
        $conditions = ['1'];
        $bindings   = [];
        if (! empty($filters['status'])) { $conditions[] = 'p.status = ?'; $bindings[] = $filters['status']; }
        if (! empty($filters['gateway'])) { $conditions[] = 'p.gateway = ?'; $bindings[] = $filters['gateway']; }

        return [implode(' AND ', $conditions), $bindings];
    }
}

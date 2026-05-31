<?php

declare(strict_types=1);

namespace FaithFitness\Repositories;

final class RegistrationRepository extends BaseRepository
{
    private const SENSITIVE_FIELDS = ['medical_note', 'emergency_contact'];

    public function find(int $id): ?array
    {
        return $this->findById('registrations', $id);
    }

    public function findWithSensitiveFields(int $id): ?array
    {
        return $this->db->selectOne(
            'SELECT r.*, tp.name AS package_name, tp.slug AS package_slug
             FROM registrations r
             LEFT JOIN ticket_packages tp ON tp.id = r.ticket_package_id
             WHERE r.id = ? LIMIT 1',
            [$id]
        );
    }

    public function findWithoutSensitiveFields(int $id): ?array
    {
        $cols = $this->safeColumns();

        return $this->db->selectOne(
            "SELECT {$cols}, tp.name AS package_name, tp.slug AS package_slug
             FROM registrations r
             LEFT JOIN ticket_packages tp ON tp.id = r.ticket_package_id
             WHERE r.id = ? LIMIT 1",
            [$id]
        );
    }

    public function findByCode(string $code): ?array
    {
        return $this->db->selectOne(
            'SELECT r.*, tp.name AS package_name, tp.slug AS package_slug, tp.price AS package_price
             FROM registrations r
             LEFT JOIN ticket_packages tp ON tp.id = r.ticket_package_id
             WHERE r.registration_code = ? LIMIT 1',
            [strtoupper($code)]
        );
    }

    public function existsByEmail(string $email): bool
    {
        $row = $this->db->selectOne(
            'SELECT id FROM registrations WHERE email = ? LIMIT 1',
            [strtolower($email)]
        );

        return $row !== null;
    }

    public function existsByPhone(string $phone): bool
    {
        $row = $this->db->selectOne(
            'SELECT id FROM registrations WHERE phone = ? LIMIT 1',
            [$phone]
        );

        return $row !== null;
    }

    public function findByEmail(string $email): ?array
    {
        return $this->db->selectOne(
            'SELECT id, registration_code, status FROM registrations WHERE email = ? LIMIT 1',
            [strtolower($email)]
        );
    }

    public function findByPhone(string $phone): ?array
    {
        return $this->db->selectOne(
            'SELECT id, registration_code, status FROM registrations WHERE phone = ? LIMIT 1',
            [$phone]
        );
    }

    /**
     * Find an existing registration matching the email OR phone, returning the
     * full record. An email match is preferred; otherwise the phone match is
     * returned. Used by the recovery/resume flow.
     *
     * @return array<string, mixed>|null
     */
    public function findExisting(string $email, string $phone): ?array
    {
        $email = strtolower(trim($email));
        $phone = trim($phone);

        $row = $this->db->selectOne(
            'SELECT * FROM registrations WHERE email = ? LIMIT 1',
            [$email]
        );

        if ($row) {
            return $row;
        }

        if ($phone === '') {
            return null;
        }

        return $this->db->selectOne(
            'SELECT * FROM registrations WHERE phone = ? LIMIT 1',
            [$phone]
        );
    }

    public function create(array $data): int
    {
        return $this->insertInto('registrations', $data);
    }

    /**
     * Restore an unpaid/cancelled registration so the applicant can resume it:
     * refreshes mutable fields, re-records consent, and returns it to
     * pending_payment. Never touches paid/checked-in records.
     *
     * @param array<string, mixed> $data
     */
    public function reactivate(int $id, array $data): int
    {
        return $this->db->affectingStatement(
            'UPDATE registrations
             SET ticket_package_id = ?, full_name = ?, phone = ?, email = ?,
                 gender = ?, age_range = ?, emergency_contact = ?, fitness_level = ?, medical_note = ?,
                 waiver_accepted_at = ?, consent_accepted_at = ?, privacy_consent_at = ?,
                 amount = ?, currency = ?, status = ?, updated_at = NOW()
             WHERE id = ?',
            [
                (int) $data['ticket_package_id'],
                $data['full_name'],
                $data['phone'],
                $data['email'],
                $data['gender'] ?? null,
                $data['age_range'] ?? null,
                $data['emergency_contact'] ?? null,
                $data['fitness_level'] ?? null,
                $data['medical_note'] ?? null,
                $data['waiver_accepted_at'] ?? null,
                $data['consent_accepted_at'] ?? null,
                $data['privacy_consent_at'] ?? null,
                $data['amount'],
                $data['currency'] ?? 'NGN',
                'pending_payment',
                $id,
            ]
        );
    }

    public function updateStatus(int $id, string $status): int
    {
        return $this->db->affectingStatement(
            'UPDATE registrations SET status = ?, updated_at = NOW() WHERE id = ?',
            [$status, $id]
        );
    }

    public function markPaid(int $id): int
    {
        return $this->db->affectingStatement(
            'UPDATE registrations SET status = ?, paid_at = NOW(), updated_at = NOW() WHERE id = ?',
            ['paid', $id]
        );
    }

    public function markCheckedIn(int $id): int
    {
        return $this->db->affectingStatement(
            'UPDATE registrations SET status = ?, checked_in_at = NOW(), updated_at = NOW() WHERE id = ?',
            ['checked_in', $id]
        );
    }

    public function codeExists(string $code): bool
    {
        $row = $this->db->selectOne(
            'SELECT id FROM registrations WHERE registration_code = ? LIMIT 1',
            [strtoupper($code)]
        );

        return $row !== null;
    }

    /**
     * @return array{items: array<int, array<string, mixed>>, total: int}
     */
    public function list(array $filters = [], int $page = 1, int $perPage = 20): array
    {
        [$where, $bindings] = $this->buildListWhere($filters);

        $total = (int) ($this->db->selectOne(
            "SELECT COUNT(*) AS cnt FROM registrations r WHERE {$where}",
            $bindings
        )['cnt'] ?? 0);

        $items = $this->paginate(
            "SELECT r.*, tp.name AS package_name
             FROM registrations r
             LEFT JOIN ticket_packages tp ON tp.id = r.ticket_package_id
             WHERE {$where}
             ORDER BY r.created_at DESC",
            $bindings,
            $page,
            $perPage
        );

        return ['items' => $items, 'total' => $total];
    }

    public function exportAll(array $filters = [], bool $includeSensitive = false): array
    {
        [$where, $bindings] = $this->buildListWhere($filters);
        $cols = $includeSensitive ? 'r.*, tp.name AS package_name' : $this->safeColumns() . ', tp.name AS package_name';

        return $this->db->select(
            "SELECT {$cols}
             FROM registrations r
             LEFT JOIN ticket_packages tp ON tp.id = r.ticket_package_id
             WHERE {$where}
             ORDER BY r.created_at DESC",
            $bindings
        );
    }

    private function buildListWhere(array $filters): array
    {
        $conditions = ['1'];
        $bindings   = [];

        if (! empty($filters['search'])) {
            $conditions[] = '(r.full_name LIKE ? OR r.email LIKE ? OR r.phone LIKE ? OR r.registration_code LIKE ?)';
            $s = '%' . $filters['search'] . '%';
            $bindings = array_merge($bindings, [$s, $s, $s, $s]);
        }
        if (! empty($filters['status'])) {
            $conditions[] = 'r.status = ?';
            $bindings[] = $filters['status'];
        }
        if (! empty($filters['package_id'])) {
            $conditions[] = 'r.ticket_package_id = ?';
            $bindings[] = (int) $filters['package_id'];
        }
        if (! empty($filters['date_from'])) {
            $conditions[] = 'DATE(r.created_at) >= ?';
            $bindings[] = $filters['date_from'];
        }
        if (! empty($filters['date_to'])) {
            $conditions[] = 'DATE(r.created_at) <= ?';
            $bindings[] = $filters['date_to'];
        }

        return [implode(' AND ', $conditions), $bindings];
    }

    private function safeColumns(): string
    {
        $all     = ['id', 'ticket_package_id', 'registration_code', 'full_name', 'phone', 'email',
                    'gender', 'age_range', 'fitness_level', 'waiver_accepted_at', 'consent_accepted_at',
                    'privacy_consent_at', 'status', 'amount', 'currency', 'paid_at', 'checked_in_at',
                    'created_at', 'updated_at'];
        $prefixed = array_map(fn ($c) => "r.{$c}", $all);

        return implode(', ', $prefixed);
    }
}

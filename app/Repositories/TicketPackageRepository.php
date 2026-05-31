<?php

declare(strict_types=1);

namespace FaithFitness\Repositories;

final class TicketPackageRepository extends BaseRepository
{
    public function allActive(): array
    {
        return $this->db->select(
            'SELECT * FROM ticket_packages WHERE is_active = 1 ORDER BY sort_order ASC, id ASC'
        );
    }

    public function all(): array
    {
        return $this->db->select('SELECT * FROM ticket_packages ORDER BY sort_order ASC, id ASC');
    }

    public function find(int $id): ?array
    {
        return $this->findById('ticket_packages', $id);
    }

    public function findBySlug(string $slug): ?array
    {
        return $this->db->selectOne('SELECT * FROM ticket_packages WHERE slug = ? LIMIT 1', [$slug]);
    }

    public function findActiveBySlug(string $slug): ?array
    {
        return $this->db->selectOne(
            'SELECT * FROM ticket_packages WHERE slug = ? AND is_active = 1 LIMIT 1',
            [$slug]
        );
    }

    public function create(array $data): int
    {
        return $this->insertInto('ticket_packages', $data);
    }

    public function update(int $id, array $data): int
    {
        return $this->updateById('ticket_packages', $id, $data);
    }

    public function setActive(int $id, bool $active): int
    {
        return $this->db->affectingStatement(
            'UPDATE ticket_packages SET is_active = ?, updated_at = NOW() WHERE id = ?',
            [(int) $active, $id]
        );
    }
}

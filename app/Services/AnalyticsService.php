<?php

declare(strict_types=1);

namespace FaithFitness\Services;

use FaithFitness\Support\Database;

final class AnalyticsService
{
    public function __construct(
        private readonly Database $db,
    ) {
    }

    public function getConversionRate(): float
    {
        $total = (int) ($this->db->selectOne('SELECT COUNT(*) AS cnt FROM registrations')['cnt'] ?? 0);

        if ($total === 0) {
            return 0.0;
        }

        $paid = (int) ($this->db->selectOne(
            "SELECT COUNT(*) AS cnt FROM registrations WHERE status IN ('paid','checked_in')"
        )['cnt'] ?? 0);

        return round($paid / $total * 100, 1);
    }

    public function getAbandonedRegistrations(int $ageInHours = 24): array
    {
        return $this->db->select(
            "SELECT r.registration_code, r.full_name, r.email, r.amount, r.status, r.created_at
             FROM registrations r
             WHERE r.status IN ('pending_payment','payment_processing')
               AND r.created_at < DATE_SUB(NOW(), INTERVAL ? HOUR)
             ORDER BY r.created_at ASC
             LIMIT 200",
            [$ageInHours]
        );
    }

    public function getPaymentSuccessRate(): float
    {
        $total = (int) ($this->db->selectOne('SELECT COUNT(*) AS cnt FROM payments')['cnt'] ?? 0);

        if ($total === 0) {
            return 0.0;
        }

        $success = (int) ($this->db->selectOne(
            "SELECT COUNT(*) AS cnt FROM payments WHERE status = 'success'"
        )['cnt'] ?? 0);

        return round($success / $total * 100, 1);
    }

    public function getPackageSplit(): array
    {
        return $this->db->select(
            "SELECT tp.name AS package_name, COUNT(r.id) AS count
             FROM registrations r
             JOIN ticket_packages tp ON tp.id = r.ticket_package_id
             WHERE r.status IN ('paid','checked_in')
             GROUP BY r.ticket_package_id, tp.name
             ORDER BY count DESC"
        );
    }

    public function getSponsorEnquirySplit(): array
    {
        return $this->db->select(
            'SELECT status, COUNT(*) AS count FROM sponsor_enquiries GROUP BY status ORDER BY count DESC'
        );
    }

    /**
     * Daily registration counts over the past N days.
     */
    public function getRegistrationsOverTime(int $days = 30): array
    {
        return $this->db->select(
            "SELECT DATE(created_at) AS date, COUNT(*) AS count
             FROM registrations
             WHERE created_at >= DATE_SUB(CURDATE(), INTERVAL ? DAY)
             GROUP BY DATE(created_at)
             ORDER BY date ASC",
            [$days]
        );
    }
}

-- Migration 010: Create check_in_logs table
CREATE TABLE IF NOT EXISTS `check_in_logs` (
    `id`               BIGINT UNSIGNED NOT NULL AUTO_INCREMENT,
    `registration_id`  BIGINT UNSIGNED NOT NULL,
    `checked_in_by`    BIGINT UNSIGNED NULL,
    `checked_in_at`    DATETIME        NOT NULL DEFAULT CURRENT_TIMESTAMP,
    `method`           ENUM('manual','qr') NOT NULL DEFAULT 'manual',
    `notes`            TEXT            NULL,
    PRIMARY KEY (`id`),
    KEY `idx_checkin_registration_id` (`registration_id`),
    KEY `idx_checkin_checked_in_by` (`checked_in_by`),
    CONSTRAINT `fk_checkin_registration` FOREIGN KEY (`registration_id`) REFERENCES `registrations` (`id`) ON DELETE RESTRICT ON UPDATE CASCADE,
    CONSTRAINT `fk_checkin_user` FOREIGN KEY (`checked_in_by`) REFERENCES `users` (`id`) ON DELETE SET NULL ON UPDATE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

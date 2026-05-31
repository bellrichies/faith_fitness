-- Migration 007: Create contact_messages table
CREATE TABLE IF NOT EXISTS `contact_messages` (
    `id`         BIGINT UNSIGNED NOT NULL AUTO_INCREMENT,
    `name`       VARCHAR(190)    NOT NULL,
    `email`      VARCHAR(190)    NOT NULL,
    `phone`      VARCHAR(50)     NULL,
    `subject`    VARCHAR(190)    NULL,
    `message`    TEXT            NOT NULL,
    `status`     ENUM('new','read','closed') NOT NULL DEFAULT 'new',
    `created_at` TIMESTAMP       NOT NULL DEFAULT CURRENT_TIMESTAMP,
    `updated_at` TIMESTAMP       NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    PRIMARY KEY (`id`),
    KEY `idx_contact_status` (`status`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

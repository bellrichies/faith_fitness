-- Migration 013: Create lead_captures table
CREATE TABLE IF NOT EXISTS `lead_captures` (
    `id`               BIGINT UNSIGNED NOT NULL AUTO_INCREMENT,
    `email`            VARCHAR(190)    NOT NULL,
    `whatsapp_number`  VARCHAR(50)     NOT NULL,
    `created_at`       TIMESTAMP       NOT NULL DEFAULT CURRENT_TIMESTAMP,
    PRIMARY KEY (`id`),
    KEY `idx_lead_captures_email` (`email`),
    KEY `idx_lead_captures_whatsapp` (`whatsapp_number`),
    KEY `idx_lead_captures_created_at` (`created_at`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

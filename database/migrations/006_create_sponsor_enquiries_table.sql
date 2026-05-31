-- Migration 006: Create sponsor_enquiries table
CREATE TABLE IF NOT EXISTS `sponsor_enquiries` (
    `id`                BIGINT UNSIGNED NOT NULL AUTO_INCREMENT,
    `organization_name` VARCHAR(190)    NOT NULL,
    `contact_name`      VARCHAR(190)    NOT NULL,
    `email`             VARCHAR(190)    NOT NULL,
    `phone`             VARCHAR(50)     NULL,
    `message`           TEXT            NULL,
    `interest_type`     ENUM('financial_sponsor','product_sponsor','fitness_partner','media_partner') NULL,
    `status`            ENUM('new','contacted','converted','closed') NOT NULL DEFAULT 'new',
    `created_at`        TIMESTAMP       NOT NULL DEFAULT CURRENT_TIMESTAMP,
    `updated_at`        TIMESTAMP       NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    PRIMARY KEY (`id`),
    KEY `idx_sponsor_interest_type` (`interest_type`),
    KEY `idx_sponsor_status` (`status`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

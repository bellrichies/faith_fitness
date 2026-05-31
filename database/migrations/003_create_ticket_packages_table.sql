-- Migration 003: Create ticket_packages table
CREATE TABLE IF NOT EXISTS `ticket_packages` (
    `id`          BIGINT UNSIGNED  NOT NULL AUTO_INCREMENT,
    `name`        VARCHAR(100)     NOT NULL,
    `slug`        VARCHAR(120)     NOT NULL,
    `price`       DECIMAL(12,2)   NOT NULL,
    `currency`    VARCHAR(10)      NOT NULL DEFAULT 'NGN',
    `benefits`    JSON             NULL,
    `is_active`   BOOLEAN          NOT NULL DEFAULT TRUE,
    `sales_limit` INT UNSIGNED     NULL,
    `sort_order`  INT              NOT NULL DEFAULT 0,
    `created_at`  TIMESTAMP        NOT NULL DEFAULT CURRENT_TIMESTAMP,
    `updated_at`  TIMESTAMP        NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    PRIMARY KEY (`id`),
    UNIQUE KEY `uq_ticket_packages_slug` (`slug`),
    KEY `idx_ticket_packages_is_active` (`is_active`),
    KEY `idx_ticket_packages_sort_order` (`sort_order`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

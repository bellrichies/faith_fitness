-- Migration 009: Create faqs table
CREATE TABLE IF NOT EXISTS `faqs` (
    `id`         BIGINT UNSIGNED NOT NULL AUTO_INCREMENT,
    `question`   VARCHAR(255)    NOT NULL,
    `answer`     TEXT            NOT NULL,
    `is_active`  BOOLEAN         NOT NULL DEFAULT TRUE,
    `sort_order` INT             NOT NULL DEFAULT 0,
    `created_at` TIMESTAMP       NOT NULL DEFAULT CURRENT_TIMESTAMP,
    `updated_at` TIMESTAMP       NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    PRIMARY KEY (`id`),
    KEY `idx_faqs_is_active` (`is_active`),
    KEY `idx_faqs_sort_order` (`sort_order`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

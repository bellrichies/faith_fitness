-- Migration 019: Create selfie_frame_campaign_texts table
CREATE TABLE IF NOT EXISTS `selfie_frame_campaign_texts` (
    `id`         BIGINT UNSIGNED NOT NULL AUTO_INCREMENT,
    `text`       VARCHAR(255)    NOT NULL,
    `is_active`  TINYINT(1)      NOT NULL DEFAULT 1,
    `sort_order` INT             NOT NULL DEFAULT 0,
    `created_at` TIMESTAMP       NULL DEFAULT CURRENT_TIMESTAMP,
    `updated_at` TIMESTAMP       NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    PRIMARY KEY (`id`),
    KEY `idx_selfie_frame_campaign_texts_active_sort` (`is_active`, `sort_order`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

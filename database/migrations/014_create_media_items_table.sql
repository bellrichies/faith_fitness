-- Migration 014: Create media_items table
CREATE TABLE IF NOT EXISTS `media_items` (
    `id`          BIGINT UNSIGNED NOT NULL AUTO_INCREMENT,
    `title`       VARCHAR(190)    NOT NULL,
    `description` TEXT            NULL,
    `media_type`  ENUM('video','image') NOT NULL,
    `url`         TEXT            NULL,
    `embed_code`  TEXT            NULL,
    `category`    VARCHAR(100)    NULL,
    `is_active`   BOOLEAN         NOT NULL DEFAULT TRUE,
    `sort_order`  INT             NOT NULL DEFAULT 0,
    `created_at`  TIMESTAMP       NOT NULL DEFAULT CURRENT_TIMESTAMP,
    `updated_at`  TIMESTAMP       NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    PRIMARY KEY (`id`),
    KEY `idx_media_items_is_active` (`is_active`),
    KEY `idx_media_items_sort_order` (`sort_order`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Migration 018: Create selfie_frame_templates table
CREATE TABLE IF NOT EXISTS `selfie_frame_templates` (
    `id`              BIGINT UNSIGNED NOT NULL AUTO_INCREMENT,
    `name`            VARCHAR(150)    NOT NULL,
    `overlay_path`    VARCHAR(500)    NOT NULL,
    `preview_path`    VARCHAR(500)    NULL,
    `canvas_width`    INT             NOT NULL DEFAULT 1080,
    `canvas_height`   INT             NOT NULL DEFAULT 1080,
    `photo_area_json` JSON            NULL,
    `text_layout_json` JSON           NULL,
    `is_active`       TINYINT(1)      NOT NULL DEFAULT 0,
    `created_by`      BIGINT UNSIGNED NULL,
    `created_at`      TIMESTAMP       NULL DEFAULT CURRENT_TIMESTAMP,
    `updated_at`      TIMESTAMP       NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    PRIMARY KEY (`id`),
    KEY `idx_selfie_frame_templates_active` (`is_active`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

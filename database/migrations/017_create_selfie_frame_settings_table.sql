-- Migration 017: Create selfie_frame_settings table
CREATE TABLE IF NOT EXISTS `selfie_frame_settings` (
    `id`                    BIGINT UNSIGNED NOT NULL AUTO_INCREMENT,
    `is_enabled`            TINYINT(1)      NOT NULL DEFAULT 1,
    `active_template_id`    BIGINT UNSIGNED NULL,
    `event_date`            VARCHAR(255)    NOT NULL DEFAULT 'Saturday, July 18, 2026',
    `event_venue`           VARCHAR(500)    NOT NULL DEFAULT '12/13 Phidel College Street, Isheri-Olofin, Idimu, Lagos State',
    `website_url`           VARCHAR(255)    NOT NULL DEFAULT 'faithfitness.cardinapoints.com.ng',
    `default_campaign_text` VARCHAR(255)    NOT NULL DEFAULT 'I''M JOINING THE MOVEMENT',
    `allow_text_selection`  TINYINT(1)      NOT NULL DEFAULT 1,
    `created_at`            TIMESTAMP       NULL DEFAULT CURRENT_TIMESTAMP,
    `updated_at`            TIMESTAMP       NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

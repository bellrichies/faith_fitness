-- Migration 020: Create selfie_frame_events table (analytics)
CREATE TABLE IF NOT EXISTS `selfie_frame_events` (
    `id`               BIGINT UNSIGNED NOT NULL AUTO_INCREMENT,
    `session_uuid`     CHAR(36)        NOT NULL,
    `event_type`       VARCHAR(50)     NOT NULL,
    `template_id`      BIGINT UNSIGNED NULL,
    `campaign_text`    VARCHAR(255)    NULL,
    `source`           VARCHAR(100)    NULL,
    `ip_hash`          VARCHAR(128)    NULL,
    `user_agent_hash`  VARCHAR(128)    NULL,
    `metadata`         JSON            NULL,
    `created_at`       TIMESTAMP       NULL DEFAULT CURRENT_TIMESTAMP,
    PRIMARY KEY (`id`),
    KEY `idx_selfie_frame_events_type` (`event_type`),
    KEY `idx_selfie_frame_events_template` (`template_id`),
    KEY `idx_selfie_frame_events_created_at` (`created_at`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

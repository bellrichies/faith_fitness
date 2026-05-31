-- Migration 002: Create event_settings table
CREATE TABLE IF NOT EXISTS `event_settings` (
    `id`               BIGINT UNSIGNED NOT NULL AUTO_INCREMENT,
    `event_name`       VARCHAR(190)    NOT NULL DEFAULT 'Faith & Fitness Rally Lagos',
    `tagline`          VARCHAR(255)    NULL,
    `description`      TEXT            NULL,
    `event_date`       DATE            NULL,
    `event_time`       TIME            NULL,
    `venue`            VARCHAR(255)    NULL,
    `contact_phone`    VARCHAR(50)     NULL,
    `contact_email`    VARCHAR(190)    NULL,
    `whatsapp_group_url` TEXT          NULL,
    `capacity`         INT UNSIGNED    NULL,
    `sales_status`     ENUM('draft','open','paused','closed','sold_out','pre_launch') NOT NULL DEFAULT 'open',
    `created_at`       TIMESTAMP       NOT NULL DEFAULT CURRENT_TIMESTAMP,
    `updated_at`       TIMESTAMP       NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

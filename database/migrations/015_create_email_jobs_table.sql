-- Migration 015: Create email_jobs table
CREATE TABLE IF NOT EXISTS `email_jobs` (
    `id`            BIGINT UNSIGNED  NOT NULL AUTO_INCREMENT,
    `queue`         VARCHAR(100)     NOT NULL DEFAULT 'default',
    `job_type`      VARCHAR(120)     NOT NULL,
    `payload`       JSON             NOT NULL,
    `attempts`      TINYINT UNSIGNED NOT NULL DEFAULT 0,
    `max_attempts`  TINYINT UNSIGNED NOT NULL DEFAULT 3,
    `status`        ENUM('pending','processing','sent','failed') NOT NULL DEFAULT 'pending',
    `scheduled_at`  DATETIME         NOT NULL,
    `attempted_at`  DATETIME         NULL,
    `failed_at`     DATETIME         NULL,
    `error_message` TEXT             NULL,
    `created_at`    TIMESTAMP        NOT NULL DEFAULT CURRENT_TIMESTAMP,
    `updated_at`    TIMESTAMP        NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    PRIMARY KEY (`id`),
    KEY `idx_email_jobs_status_scheduled` (`status`, `scheduled_at`),
    KEY `idx_email_jobs_job_type` (`job_type`),
    KEY `idx_email_jobs_queue` (`queue`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Migration 001: Create users table
CREATE TABLE IF NOT EXISTS `users` (
    `id`             BIGINT UNSIGNED  NOT NULL AUTO_INCREMENT,
    `name`           VARCHAR(150)     NOT NULL,
    `email`          VARCHAR(190)     NOT NULL,
    `password_hash`  VARCHAR(255)     NOT NULL,
    `role`           ENUM('super_admin','event_manager','checkin_staff') NOT NULL,
    `status`         ENUM('active','inactive') NOT NULL DEFAULT 'active',
    `last_login_at`  DATETIME         NULL,
    `created_at`     TIMESTAMP        NOT NULL DEFAULT CURRENT_TIMESTAMP,
    `updated_at`     TIMESTAMP        NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    PRIMARY KEY (`id`),
    UNIQUE KEY `uq_users_email` (`email`),
    KEY `idx_users_role` (`role`),
    KEY `idx_users_status` (`status`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

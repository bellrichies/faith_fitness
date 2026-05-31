-- Migration 011: Create admin_audit_logs table
CREATE TABLE IF NOT EXISTS `admin_audit_logs` (
    `id`          BIGINT UNSIGNED NOT NULL AUTO_INCREMENT,
    `user_id`     BIGINT UNSIGNED NULL,
    `action`      VARCHAR(120)    NOT NULL,
    `entity_type` VARCHAR(120)    NULL,
    `entity_id`   BIGINT UNSIGNED NULL,
    `ip_address`  VARCHAR(64)     NULL,
    `user_agent`  VARCHAR(255)    NULL,
    `metadata`    JSON            NULL,
    `created_at`  TIMESTAMP       NOT NULL DEFAULT CURRENT_TIMESTAMP,
    PRIMARY KEY (`id`),
    KEY `idx_audit_user_id` (`user_id`),
    KEY `idx_audit_action` (`action`),
    KEY `idx_audit_entity` (`entity_type`, `entity_id`),
    KEY `idx_audit_created_at` (`created_at`),
    CONSTRAINT `fk_audit_user` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE SET NULL ON UPDATE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

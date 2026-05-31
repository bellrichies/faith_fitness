-- Migration 005: Create payments table
CREATE TABLE IF NOT EXISTS `payments` (
    `id`                BIGINT UNSIGNED NOT NULL AUTO_INCREMENT,
    `registration_id`   BIGINT UNSIGNED NOT NULL,
    `gateway`           ENUM('paystack','flutterwave') NOT NULL,
    `reference`         VARCHAR(190)    NOT NULL,
    `amount`            DECIMAL(12,2)   NOT NULL,
    `currency`          VARCHAR(10)     NOT NULL DEFAULT 'NGN',
    `status`            ENUM('pending','success','failed','abandoned') NOT NULL DEFAULT 'pending',
    `authorization_url` TEXT            NULL,
    `gateway_response`  JSON            NULL,
    `paid_at`           DATETIME        NULL,
    `failed_at`         DATETIME        NULL,
    `created_at`        TIMESTAMP       NOT NULL DEFAULT CURRENT_TIMESTAMP,
    `updated_at`        TIMESTAMP       NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    PRIMARY KEY (`id`),
    UNIQUE KEY `uq_payments_reference` (`reference`),
    KEY `idx_payments_registration_id` (`registration_id`),
    KEY `idx_payments_gateway` (`gateway`),
    KEY `idx_payments_status` (`status`),
    CONSTRAINT `fk_payments_registration` FOREIGN KEY (`registration_id`) REFERENCES `registrations` (`id`) ON DELETE RESTRICT ON UPDATE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

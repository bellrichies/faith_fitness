-- Migration 016: Enforce one registration per email and per phone.
-- Supports the registration-recovery model: the application reuses/resumes an
-- existing registration instead of creating duplicates, and these unique
-- constraints are the race-condition safety net at the database level.
--
-- Replaces the original non-unique lookup indexes with unique keys.
ALTER TABLE `registrations` DROP INDEX `idx_registrations_email`;
ALTER TABLE `registrations` DROP INDEX `idx_registrations_phone`;
ALTER TABLE `registrations` ADD UNIQUE KEY `uq_registrations_email` (`email`);
ALTER TABLE `registrations` ADD UNIQUE KEY `uq_registrations_phone` (`phone`);

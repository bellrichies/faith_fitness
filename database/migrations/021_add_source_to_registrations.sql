-- Migration 021: Add source tracking column to registrations table
ALTER TABLE `registrations`
    ADD COLUMN IF NOT EXISTS `source` VARCHAR(100) NULL AFTER `currency`;

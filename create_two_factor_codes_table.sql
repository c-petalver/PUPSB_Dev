-- Two Factor Authentication Codes Table
-- Run this SQL in MySQL Workbench

-- Your admin_id is: int NOT NULL AUTO_INCREMENT
-- This SQL matches your exact admin table structure

CREATE TABLE `two_factor_codes` (
  `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT,
  `admin_id` int NOT NULL,  -- Exact match: INT (no UNSIGNED, no size)
  `code` varchar(6) NOT NULL,
  `expires_at` timestamp NOT NULL,
  `verified_at` timestamp NULL DEFAULT NULL,
  `ip_address` varchar(45) NULL,
  `user_agent` text NULL,
  `created_at` timestamp NULL DEFAULT CURRENT_TIMESTAMP,
  `updated_at` timestamp NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`),
  INDEX `idx_admin_id` (`admin_id`),
  INDEX `idx_code` (`code`),
  INDEX `idx_expires_at` (`expires_at`),
  FOREIGN KEY (`admin_id`) REFERENCES `admin` (`admin_id`) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Add 2FA settings to admin table
ALTER TABLE `admin` 
ADD COLUMN `two_factor_enabled` BOOLEAN DEFAULT TRUE AFTER `email`,
ADD COLUMN `two_factor_backup_codes` JSON NULL AFTER `two_factor_enabled`;

-- ========================================
-- JWT Token Revocation System - Database Setup
-- Run this script in MySQL Workbench
-- ========================================

-- Use your database (replace 'your_database_name' with your actual database name)
-- USE your_database_name;

-- ========================================
-- Create revoked_tokens table
-- ========================================
CREATE TABLE IF NOT EXISTS `revoked_tokens` (
  `id` BIGINT UNSIGNED NOT NULL AUTO_INCREMENT,
  `token_id` VARCHAR(255) NOT NULL COMMENT 'JWT ID (jti claim)',
  `token_hash` VARCHAR(255) NOT NULL COMMENT 'Hashed token for additional security',
  `user_id` BIGINT UNSIGNED DEFAULT NULL COMMENT 'User/Admin ID who owned the token',
  `user_type` VARCHAR(50) DEFAULT NULL COMMENT 'Type: admin or user',
  `revoked_at` TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP COMMENT 'When the token was revoked',
  `expires_at` TIMESTAMP NOT NULL COMMENT 'Original token expiration time',
  `revoked_by` VARCHAR(255) DEFAULT NULL COMMENT 'Who revoked the token (admin ID or system)',
  `reason` VARCHAR(255) DEFAULT NULL COMMENT 'Reason for revocation',
  `created_at` TIMESTAMP NULL DEFAULT NULL,
  `updated_at` TIMESTAMP NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `revoked_tokens_token_id_unique` (`token_id`),
  KEY `revoked_tokens_token_id_expires_at_index` (`token_id`, `expires_at`),
  KEY `revoked_tokens_user_id_user_type_index` (`user_id`, `user_type`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci COMMENT='Stores revoked JWT tokens for security';

-- ========================================
-- Verify table creation
-- ========================================
SELECT 
    'Table created successfully!' AS Status,
    COUNT(*) AS TotalRows 
FROM revoked_tokens;

-- ========================================
-- Show table structure
-- ========================================
DESCRIBE revoked_tokens;

-- ========================================
-- OPTIONAL: Sample queries for testing
-- ========================================

-- Check if a specific token is revoked (replace with actual token_id)
-- SELECT * FROM revoked_tokens 
-- WHERE token_id = 'your_token_id_here' 
-- AND expires_at > NOW();

-- View all active revoked tokens (not expired yet)
-- SELECT * FROM revoked_tokens 
-- WHERE expires_at > NOW() 
-- ORDER BY revoked_at DESC;

-- Clean up expired revoked tokens (maintenance query)
-- DELETE FROM revoked_tokens 
-- WHERE expires_at < NOW();

-- Get count of revoked tokens by user
-- SELECT 
--     user_type,
--     user_id,
--     COUNT(*) as revoked_count
-- FROM revoked_tokens
-- GROUP BY user_type, user_id
-- ORDER BY revoked_count DESC;

-- ========================================
-- NOTES:
-- ========================================
-- 1. This table stores JWT tokens that have been revoked (logged out, compromised, etc.)
-- 2. Tokens are checked against this table on each API request
-- 3. Expired entries can be cleaned up periodically using the cleanup query above
-- 4. The token_hash provides additional security by hashing the actual token
-- ========================================
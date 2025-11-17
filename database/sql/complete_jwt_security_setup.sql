-- ========================================
-- COMPLETE JWT SECURITY SYSTEM SETUP
-- Run this script in MySQL Workbench
-- ========================================

-- Replace 'your_database_name' with your actual database name
-- Example: USE statsbulletin_db;

-- USE your_database_name;

-- ========================================
-- 1. CREATE REVOKED TOKENS TABLE
-- ========================================
DROP TABLE IF EXISTS `revoked_tokens`;

CREATE TABLE `revoked_tokens` (
  `id` BIGINT UNSIGNED NOT NULL AUTO_INCREMENT,
  `token_id` VARCHAR(255) NOT NULL COMMENT 'JWT ID (jti claim) - unique identifier for the token',
  `token_hash` VARCHAR(255) NOT NULL COMMENT 'SHA256 hash of the actual token for verification',
  `user_id` BIGINT UNSIGNED DEFAULT NULL COMMENT 'ID of the user/admin who owned this token',
  `user_type` VARCHAR(50) DEFAULT NULL COMMENT 'Type of user: admin, user, etc.',
  `revoked_at` TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP COMMENT 'Timestamp when token was revoked',
  `expires_at` TIMESTAMP NOT NULL COMMENT 'Original expiration time of the token',
  `revoked_by` VARCHAR(255) DEFAULT NULL COMMENT 'Who revoked it: admin_123, system, user_456',
  `reason` VARCHAR(255) DEFAULT NULL COMMENT 'Reason: User logout, Security breach, Token refresh, etc.',
  `created_at` TIMESTAMP NULL DEFAULT NULL,
  `updated_at` TIMESTAMP NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `revoked_tokens_token_id_unique` (`token_id`),
  KEY `revoked_tokens_token_id_expires_at_index` (`token_id`, `expires_at`),
  KEY `revoked_tokens_user_id_user_type_index` (`user_id`, `user_type`),
  KEY `revoked_tokens_expires_at_index` (`expires_at`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci 
COMMENT='JWT token blacklist - stores revoked tokens for security validation';

-- ========================================
-- 2. VERIFY TABLE CREATION
-- ========================================
SELECT 
    'revoked_tokens' AS TableName,
    'Table created successfully!' AS Status,
    COUNT(*) AS CurrentRows
FROM revoked_tokens;

-- ========================================
-- 3. SHOW TABLE STRUCTURE
-- ========================================
DESCRIBE revoked_tokens;

-- ========================================
-- 4. INSERT SAMPLE DATA (OPTIONAL - for testing)
-- ========================================
-- Uncomment to insert sample revoked token
/*
INSERT INTO revoked_tokens (
    token_id, 
    token_hash, 
    user_id, 
    user_type, 
    revoked_at, 
    expires_at, 
    revoked_by, 
    reason
) VALUES (
    'sample_token_abc123_1234567890',
    SHA2('sample_token_full_content', 256),
    1,
    'admin',
    NOW(),
    DATE_ADD(NOW(), INTERVAL 1 HOUR),
    'admin_1',
    'Testing - Sample revoked token'
);
*/

-- ========================================
-- 5. USEFUL QUERIES FOR MANAGEMENT
-- ========================================

-- A. Check if a specific token is revoked
-- Replace 'TOKEN_ID_HERE' with actual token ID
/*
SELECT 
    token_id,
    user_id,
    user_type,
    revoked_at,
    expires_at,
    reason,
    CASE 
        WHEN expires_at > NOW() THEN 'ACTIVE - Token is revoked'
        ELSE 'EXPIRED - Can be cleaned up'
    END AS Status
FROM revoked_tokens 
WHERE token_id = 'TOKEN_ID_HERE';
*/

-- B. View all currently active revoked tokens (not expired)
SELECT 
    id,
    token_id,
    user_id,
    user_type,
    revoked_at,
    expires_at,
    revoked_by,
    reason,
    TIMESTAMPDIFF(MINUTE, NOW(), expires_at) AS minutes_until_expiry
FROM revoked_tokens 
WHERE expires_at > NOW() 
ORDER BY revoked_at DESC
LIMIT 50;

-- C. Count revoked tokens by reason
SELECT 
    reason,
    COUNT(*) AS count
FROM revoked_tokens
GROUP BY reason
ORDER BY count DESC;

-- D. Count revoked tokens by user type
SELECT 
    user_type,
    COUNT(*) AS count
FROM revoked_tokens
GROUP BY user_type
ORDER BY count DESC;

-- E. Recent revocations (last 24 hours)
SELECT 
    token_id,
    user_id,
    user_type,
    revoked_at,
    expires_at,
    revoked_by,
    reason
FROM revoked_tokens 
WHERE revoked_at >= DATE_SUB(NOW(), INTERVAL 24 HOUR)
ORDER BY revoked_at DESC;

-- ========================================
-- 6. MAINTENANCE QUERIES
-- ========================================

-- A. Clean up expired tokens (run this periodically)
-- This removes tokens that have already expired and are no longer needed
/*
DELETE FROM revoked_tokens 
WHERE expires_at < NOW();

SELECT 
    ROW_COUNT() AS deleted_count,
    'Expired tokens cleaned up' AS Status;
*/

-- B. Clean up very old tokens (older than 30 days)
/*
DELETE FROM revoked_tokens 
WHERE revoked_at < DATE_SUB(NOW(), INTERVAL 30 DAY);

SELECT 
    ROW_COUNT() AS deleted_count,
    'Old tokens cleaned up' AS Status;
*/

-- C. Get table statistics
SELECT 
    'revoked_tokens' AS TableName,
    COUNT(*) AS TotalRows,
    COUNT(CASE WHEN expires_at > NOW() THEN 1 END) AS ActiveRevokedTokens,
    COUNT(CASE WHEN expires_at <= NOW() THEN 1 END) AS ExpiredTokens,
    MIN(revoked_at) AS OldestRevocation,
    MAX(revoked_at) AS LatestRevocation,
    ROUND(SUM(LENGTH(token_id) + LENGTH(token_hash)) / 1024, 2) AS ApproximateSizeKB
FROM revoked_tokens;

-- ========================================
-- 7. CREATE STORED PROCEDURE FOR TOKEN CLEANUP (OPTIONAL)
-- ========================================
DELIMITER //

DROP PROCEDURE IF EXISTS CleanupExpiredTokens //

CREATE PROCEDURE CleanupExpiredTokens()
BEGIN
    DECLARE deleted_count INT;
    
    -- Delete expired tokens
    DELETE FROM revoked_tokens 
    WHERE expires_at < NOW();
    
    -- Get count of deleted rows
    SET deleted_count = ROW_COUNT();
    
    -- Return result
    SELECT 
        deleted_count AS DeletedTokens,
        NOW() AS CleanupTime,
        'Expired tokens cleaned successfully' AS Status;
END //

DELIMITER ;

-- Test the stored procedure (uncomment to run)
-- CALL CleanupExpiredTokens();

-- ========================================
-- 8. CREATE EVENT FOR AUTO CLEANUP (OPTIONAL)
-- ========================================
-- This will automatically clean up expired tokens daily at 2 AM
-- Make sure MySQL Event Scheduler is enabled: SET GLOBAL event_scheduler = ON;

/*
DROP EVENT IF EXISTS auto_cleanup_expired_tokens;

CREATE EVENT auto_cleanup_expired_tokens
ON SCHEDULE EVERY 1 DAY
STARTS TIMESTAMP(CURRENT_DATE + INTERVAL 1 DAY, '02:00:00')
DO
    DELETE FROM revoked_tokens WHERE expires_at < NOW();
*/

-- To enable event scheduler (requires SUPER privilege):
-- SET GLOBAL event_scheduler = ON;

-- Check event scheduler status:
-- SHOW VARIABLES LIKE 'event_scheduler';

-- View all scheduled events:
-- SHOW EVENTS;

-- ========================================
-- 9. GRANT PERMISSIONS (if needed)
-- ========================================
-- Replace 'your_username' with your application's database username
/*
GRANT SELECT, INSERT, DELETE ON revoked_tokens TO 'your_username'@'localhost';
FLUSH PRIVILEGES;
*/

-- ========================================
-- 10. FINAL VERIFICATION
-- ========================================
SELECT 
    'Setup Complete!' AS Status,
    (SELECT COUNT(*) FROM information_schema.TABLES 
     WHERE TABLE_SCHEMA = DATABASE() 
     AND TABLE_NAME = 'revoked_tokens') AS TableExists,
    (SELECT COUNT(*) FROM revoked_tokens) AS CurrentRows;

-- ========================================
-- NOTES & BEST PRACTICES
-- ========================================
/*
1. TOKEN REVOCATION FLOW:
   - When user logs out → Insert token into this table
   - When token is compromised → Insert token into this table
   - When token is refreshed → Insert old token into this table

2. TOKEN VERIFICATION:
   - Before processing any authenticated request
   - Check if token_id exists in this table
   - If exists and not expired → Reject request
   - If not exists or expired → Allow request

3. CLEANUP STRATEGY:
   - Run cleanup daily or weekly to remove expired tokens
   - Keep tokens for at least their expiration time
   - Consider keeping for longer for audit purposes

4. SECURITY CONSIDERATIONS:
   - Store hash of token, not the actual token
   - Use indexes on token_id and expires_at for fast lookups
   - Monitor table size and clean up regularly
   - Consider partitioning if table grows very large

5. MONITORING:
   - Track number of revocations per user
   - Alert on unusual revocation patterns
   - Monitor table size and query performance
   - Keep cleanup logs for audit

6. PERFORMANCE:
   - Index on (token_id, expires_at) for fast lookups
   - Delete expired tokens to keep table small
   - Consider Redis for high-traffic applications
   - Use connection pooling for database access
*/

-- ========================================
-- END OF SCRIPT
-- ========================================
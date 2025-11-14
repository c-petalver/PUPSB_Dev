-- Migration to enhance existing centralized_audit_log table
-- This will add the missing columns to your existing table

-- First, let's add the missing columns to your existing table
ALTER TABLE `centralized_audit_log` 
ADD COLUMN `record_id` varchar(255) DEFAULT NULL AFTER `operation_type`,
ADD COLUMN `user_name` varchar(255) DEFAULT NULL AFTER `changed_by`,
ADD COLUMN `ip_address` varchar(45) DEFAULT NULL AFTER `change_date`,
ADD COLUMN `user_agent` text DEFAULT NULL AFTER `ip_address`,
ADD COLUMN `campus_id` int(11) DEFAULT NULL AFTER `user_agent`,
ADD COLUMN `campus_name` varchar(255) DEFAULT NULL AFTER `campus_id`,
ADD COLUMN `action_description` varchar(500) DEFAULT NULL AFTER `campus_name`;

-- Update the operation_type enum to include the new values
ALTER TABLE `centralized_audit_log` 
MODIFY `operation_type` enum('INSERT','UPDATE','DELETE','CREATE','LOGIN','LOGOUT','VIEW','DOWNLOAD','UPLOAD','EXPORT') NOT NULL;

-- Add the new indexes for better performance
CREATE INDEX `idx_table_operation` ON `centralized_audit_log` (`table_name`, `operation_type`);
CREATE INDEX `idx_change_date` ON `centralized_audit_log` (`change_date`);
CREATE INDEX `idx_campus_id` ON `centralized_audit_log` (`campus_id`);

-- Add foreign key for campus if the campuses table exists
-- Note: Remove this line if you don't have a campuses table
ALTER TABLE `centralized_audit_log` 
ADD CONSTRAINT `fk_audit_campus` FOREIGN KEY (`campus_id`) REFERENCES `campuses` (`campus_id`) ON DELETE SET NULL;

-- Update table_name column to be larger
ALTER TABLE `centralized_audit_log` 
MODIFY `table_name` varchar(100) NOT NULL;

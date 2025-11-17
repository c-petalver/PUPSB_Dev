-- Enhanced Centralized Audit Log Table
-- This will track all user activities comprehensively

CREATE TABLE IF NOT EXISTS `centralized_audit_log` (
  `audit_id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT,
  `table_name` varchar(100) NOT NULL,
  `operation_type` enum('CREATE','READ','UPDATE','DELETE','LOGIN','LOGOUT','VIEW','DOWNLOAD','UPLOAD','EXPORT') NOT NULL,
  `record_id` varchar(255) DEFAULT NULL,
  `old_values` longtext DEFAULT NULL,
  `new_values` longtext DEFAULT NULL,
  `changed_by` int(11) DEFAULT NULL,
  `user_name` varchar(255) DEFAULT NULL,
  `change_date` timestamp NOT NULL DEFAULT CURRENT_TIMESTAMP,
  `ip_address` varchar(45) DEFAULT NULL,
  `user_agent` text DEFAULT NULL,
  `campus_id` int(11) DEFAULT NULL,
  `campus_name` varchar(255) DEFAULT NULL,
  `action_description` varchar(500) DEFAULT NULL,
  PRIMARY KEY (`audit_id`),
  INDEX `idx_table_operation` (`table_name`, `operation_type`),
  INDEX `idx_changed_by` (`changed_by`),
  INDEX `idx_change_date` (`change_date`),
  INDEX `idx_campus_id` (`campus_id`),
  FOREIGN KEY (`changed_by`) REFERENCES `admin` (`admin_id`) ON DELETE SET NULL,
  FOREIGN KEY (`campus_id`) REFERENCES `campuses` (`campus_id`) ON DELETE SET NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Device Detection Tables for StatsBulletin System
-- Execute these in MySQL Workbench

-- Table to store trusted devices for each admin
CREATE TABLE admin_trusted_devices (
    id BIGINT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    admin_id INT NOT NULL,
    device_fingerprint VARCHAR(255) NOT NULL,
    device_name VARCHAR(255) NULL,
    browser VARCHAR(100) NULL,
    platform VARCHAR(100) NULL,
    ip_address VARCHAR(45) NULL,
    user_agent TEXT NULL,
    is_trusted BOOLEAN DEFAULT FALSE,
    verification_token VARCHAR(255) NULL,
    verified_at TIMESTAMP NULL,
    last_used_at TIMESTAMP NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    expires_at TIMESTAMP NULL,
    
    UNIQUE KEY unique_admin_device (admin_id, device_fingerprint),
    INDEX idx_admin_id (admin_id),
    INDEX idx_device_fingerprint (device_fingerprint),
    INDEX idx_verification_token (verification_token),
    INDEX idx_is_trusted (is_trusted),
    
    FOREIGN KEY (admin_id) REFERENCES admin(admin_id) ON DELETE CASCADE
);

-- Table to log device verification attempts
CREATE TABLE device_verification_logs (
    id BIGINT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    admin_id INT NOT NULL,
    device_fingerprint VARCHAR(255) NOT NULL,
    ip_address VARCHAR(45) NULL,
    user_agent TEXT NULL,
    verification_token VARCHAR(255) NULL,
    action ENUM('verification_sent', 'verification_clicked', 'verification_approved', 'verification_denied', 'device_trusted') NOT NULL,
    status ENUM('pending', 'success', 'failed', 'expired') DEFAULT 'pending',
    metadata JSON NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    
    INDEX idx_admin_id (admin_id),
    INDEX idx_device_fingerprint (device_fingerprint),
    INDEX idx_verification_token (verification_token),
    INDEX idx_action (action),
    INDEX idx_status (status),
    INDEX idx_created_at (created_at),
    
    FOREIGN KEY (admin_id) REFERENCES admin(admin_id) ON DELETE CASCADE
);

-- Table to store temporary device verification tokens
CREATE TABLE device_verification_tokens (
    id BIGINT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    admin_id INT NOT NULL,
    device_fingerprint VARCHAR(255) NOT NULL,
    token VARCHAR(255) NOT NULL,
    ip_address VARCHAR(45) NULL,
    user_agent TEXT NULL,
    expires_at TIMESTAMP NOT NULL,
    used_at TIMESTAMP NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    
    UNIQUE KEY unique_token (token),
    INDEX idx_admin_id (admin_id),
    INDEX idx_device_fingerprint (device_fingerprint),
    INDEX idx_expires_at (expires_at),
    INDEX idx_used_at (used_at),
    
    FOREIGN KEY (admin_id) REFERENCES admin(admin_id) ON DELETE CASCADE
);

-- Optional: Add device-related columns to admin table (if you want to store device preferences)
-- ALTER TABLE admin ADD COLUMN device_verification_enabled BOOLEAN DEFAULT TRUE;
-- ALTER TABLE admin ADD COLUMN trusted_devices_limit INT DEFAULT 5;

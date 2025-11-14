<?php

return [
    /*
    |--------------------------------------------------------------------------
    | Device Detection Configuration
    |--------------------------------------------------------------------------
    |
    | Configuration options for the device detection and verification system.
    |
    */

    // Enable or disable device detection globally
    'enabled' => env('DEVICE_DETECTION_ENABLED', true),

    // How long to trust a device (in days)
    'trust_duration_days' => env('DEVICE_TRUST_DURATION', 30),

    // How long verification tokens are valid (in minutes)
    'verification_token_lifetime_minutes' => env('DEVICE_VERIFICATION_TOKEN_LIFETIME', 60),

    // Maximum number of trusted devices per user
    'max_trusted_devices_per_user' => env('MAX_TRUSTED_DEVICES_PER_USER', 10),

    // Email settings
    'email' => [
        'enabled' => env('DEVICE_VERIFICATION_EMAIL_ENABLED', true),
        'from_name' => env('DEVICE_VERIFICATION_FROM_NAME', config('app.name') . ' Security'),
        'subject_prefix' => env('DEVICE_VERIFICATION_SUBJECT_PREFIX', 'Security Alert'),
    ],

    // Cleanup settings
    'cleanup' => [
        // How often to run automatic cleanup (in minutes)
        'auto_cleanup_interval_minutes' => env('DEVICE_CLEANUP_INTERVAL', 60),
        
        // How long to keep verification logs (in days)
        'log_retention_days' => env('DEVICE_LOG_RETENTION_DAYS', 90),
        
        // Clean up expired tokens automatically
        'auto_cleanup_expired_tokens' => env('DEVICE_AUTO_CLEANUP_TOKENS', true),
    ],

    // Security settings
    'security' => [
        // Block login entirely if device verification fails
        'block_login_on_verification_failure' => env('DEVICE_BLOCK_LOGIN_ON_FAILURE', false),
        
        // Rate limiting for verification attempts
        'max_verification_attempts_per_hour' => env('DEVICE_MAX_VERIFICATION_ATTEMPTS', 5),
        
        // Require admin approval for new devices (future feature)
        'require_admin_approval' => env('DEVICE_REQUIRE_ADMIN_APPROVAL', false),
    ],

    // Integration with other systems
    'integration' => [
        // Skip device verification for 2FA-enabled accounts
        'skip_for_2fa_users' => env('DEVICE_SKIP_FOR_2FA', false),
        
        // Log device events to audit log
        'log_to_audit' => env('DEVICE_LOG_TO_AUDIT', true),
    ],
];

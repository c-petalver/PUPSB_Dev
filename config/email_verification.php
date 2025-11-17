<?php

return [
    /*
    |--------------------------------------------------------------------------
    | Email Verification Settings
    |--------------------------------------------------------------------------
    |
    | These settings control how email verification is performed when admins
    | add new users to the system.
    |
    */

    'enabled' => env('EMAIL_VERIFICATION_ENABLED', true),

    /*
    |--------------------------------------------------------------------------
    | SMTP Verification
    |--------------------------------------------------------------------------
    |
    | Enable SMTP verification to check if email addresses actually exist.
    | This provides the most comprehensive validation but may be slower.
    |
    */

    'smtp_verification' => env('EMAIL_SMTP_VERIFICATION_ENABLED', false),

    /*
    |--------------------------------------------------------------------------
    | Verification Timeout
    |--------------------------------------------------------------------------
    |
    | Timeout in seconds for email verification operations.
    |
    */

    'timeout' => env('EMAIL_VERIFICATION_TIMEOUT', 10),

    /*
    |--------------------------------------------------------------------------
    | Connection Timeout
    |--------------------------------------------------------------------------
    |
    | Connection timeout in seconds for SMTP verification.
    |
    */

    'connection_timeout' => env('EMAIL_VERIFICATION_CONNECTION_TIMEOUT', 5),

    /*
    |--------------------------------------------------------------------------
    | Cache Results
    |--------------------------------------------------------------------------
    |
    | Cache email verification results to improve performance.
    | Time in seconds (3600 = 1 hour).
    |
    */

    'cache_duration' => env('EMAIL_VERIFICATION_CACHE_DURATION', 3600),

    /*
    |--------------------------------------------------------------------------
    | From Email
    |--------------------------------------------------------------------------
    |
    | The email address to use as the "from" address for SMTP verification.
    | If not set, it will use noreply@{domain}.
    |
    */

    'from_email' => env('EMAIL_VERIFICATION_FROM_EMAIL', null),

    /*
    |--------------------------------------------------------------------------
    | Disposable Email Domains
    |--------------------------------------------------------------------------
    |
    | Whether to check against disposable email domains.
    |
    */

    'check_disposable' => env('EMAIL_CHECK_DISPOSABLE', true),

    /*
    |--------------------------------------------------------------------------
    | DNS Validation
    |--------------------------------------------------------------------------
    |
    | Whether to perform DNS validation for email domains.
    |
    */

    'dns_validation' => env('EMAIL_DNS_VALIDATION', true),

    /*
    |--------------------------------------------------------------------------
    | MX Record Validation
    |--------------------------------------------------------------------------
    |
    | Whether to check for MX records for email domains.
    |
    */

    'mx_validation' => env('EMAIL_MX_VALIDATION', true),
];

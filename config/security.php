<?php

return [
    /*
    |--------------------------------------------------------------------------
    | JWT Security Configuration
    |--------------------------------------------------------------------------
    |
    | This file contains security settings for JWT tokens and other 
    | authentication mechanisms in your application.
    |
    */

    /*
    |--------------------------------------------------------------------------
    | JWT Settings
    |--------------------------------------------------------------------------
    */
    'jwt' => [
        'secret' => env('JWT_SECRET', env('APP_KEY')),
        'algorithm' => env('JWT_ALGORITHM', 'HS256'),
        'expiration' => env('JWT_EXPIRATION', 3600), // 1 hour
        'refresh_ttl' => env('JWT_REFRESH_TTL', 86400), // 24 hours
        'blacklist_grace_period' => env('JWT_BLACKLIST_GRACE_PERIOD', 60), // 1 minute
    ],

    /*
    |--------------------------------------------------------------------------
    | RSA Key Management
    |--------------------------------------------------------------------------
    */
    'rsa' => [
        'private_key_path' => storage_path('keys/jwt-private.pem'),
        'public_key_path' => storage_path('keys/jwt-public.pem'),
        'key_rotation_days' => env('RSA_KEY_ROTATION_DAYS', 30),
        'backup_keys_count' => env('RSA_BACKUP_KEYS_COUNT', 3),
    ],

    /*
    |--------------------------------------------------------------------------
    | Token Security
    |--------------------------------------------------------------------------
    */
    'token_security' => [
        'encrypt_tokens' => env('ENCRYPT_TOKENS', true),
        'use_secure_cookies' => env('USE_SECURE_COOKIES', true),
        'cookie_name' => env('AUTH_COOKIE_NAME', 'secure_auth_token'),
        'max_token_age' => env('MAX_TOKEN_AGE', 7200), // 2 hours
        'bind_token_to_ip' => env('BIND_TOKEN_TO_IP', false),
        'bind_token_to_user_agent' => env('BIND_TOKEN_TO_USER_AGENT', false),
    ],

    /*
    |--------------------------------------------------------------------------
    | Rate Limiting
    |--------------------------------------------------------------------------
    */
    'rate_limiting' => [
        'login_attempts' => env('LOGIN_RATE_LIMIT', 5),
        'login_decay_minutes' => env('LOGIN_DECAY_MINUTES', 15),
        'api_requests_per_minute' => env('API_RATE_LIMIT', 60),
        'token_refresh_per_hour' => env('TOKEN_REFRESH_LIMIT', 10),
    ],

    /*
    |--------------------------------------------------------------------------
    | Session Security
    |--------------------------------------------------------------------------
    */
    'session' => [
        'regenerate_on_login' => env('REGENERATE_SESSION_ON_LOGIN', true),
        'invalidate_on_password_change' => env('INVALIDATE_SESSION_ON_PASSWORD_CHANGE', true),
        'concurrent_sessions_limit' => env('CONCURRENT_SESSIONS_LIMIT', 3),
    ],

    /*
    |--------------------------------------------------------------------------
    | IP Protection
    |--------------------------------------------------------------------------
    */
    'ip_protection' => [
        'anonymize_ips' => env('ANONYMIZE_IPS', true),
        'use_proxy_detection' => env('USE_PROXY_DETECTION', true),
        'trusted_proxies' => env('TRUSTED_PROXIES', ''),
        'mask_ip_in_logs' => env('MASK_IP_IN_LOGS', true),
    ],

    /*
    |--------------------------------------------------------------------------
    | CSRF Protection
    |--------------------------------------------------------------------------
    */
    'csrf' => [
        'token_in_header' => env('CSRF_TOKEN_IN_HEADER', true),
        'double_submit_cookie' => env('CSRF_DOUBLE_SUBMIT_COOKIE', true),
        'verify_origin' => env('CSRF_VERIFY_ORIGIN', true),
    ],

    /*
    |--------------------------------------------------------------------------
    | Security Headers
    |--------------------------------------------------------------------------
    */
    'headers' => [
        'hide_php_version' => env('HIDE_PHP_VERSION', true),
        'hide_server_signature' => env('HIDE_SERVER_SIGNATURE', true),
        'strict_transport_security' => env('STRICT_TRANSPORT_SECURITY', true),
        'content_type_options' => env('CONTENT_TYPE_OPTIONS', true),
        'frame_options' => env('FRAME_OPTIONS', 'SAMEORIGIN'),
        'xss_protection' => env('XSS_PROTECTION', true),
    ],

    /*
    |--------------------------------------------------------------------------
    | Audit Logging
    |--------------------------------------------------------------------------
    */
    'audit' => [
        'log_token_usage' => env('LOG_TOKEN_USAGE', true),
        'log_failed_attempts' => env('LOG_FAILED_ATTEMPTS', true),
        'log_ip_changes' => env('LOG_IP_CHANGES', true),
        'retention_days' => env('AUDIT_LOG_RETENTION_DAYS', 90),
    ],
];
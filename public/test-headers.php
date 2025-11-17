<?php
// Test script to verify security headers
header_remove('X-Powered-By');
header('X-Powered-By: Love');
header('X-Content-Type-Options: nosniff');
header('X-Frame-Options: SAMEORIGIN');

echo json_encode([
    'status' => 'success',
    'message' => 'Security headers test',
    'headers_set' => true,
    'timestamp' => time()
]);

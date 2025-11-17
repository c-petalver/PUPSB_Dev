<?php

require __DIR__ . '/bootstrap/app.php';

use App\Services\EmailVerificationService;

$app = Illuminate\Foundation\Application::getInstance();
$app->boot();

$service = new EmailVerificationService();

$testEmails = [
    'test@fakemaindoesnotexist12345.com',
    'user@gmail.com',
    'test@nonexistentdomain99999.com'
];

echo "Email Verification Debug Test:\n";
echo "==============================\n\n";

foreach($testEmails as $email) {
    echo "Testing: $email\n";
    
    // Extract domain
    $domain = substr(strrchr($email, "@"), 1);
    echo "Domain: $domain\n";
    
    // Test DNS functions directly
    echo "DNS A record: " . (checkdnsrr($domain, 'A') ? 'EXISTS' : 'NOT FOUND') . "\n";
    echo "DNS MX record: " . (checkdnsrr($domain, 'MX') ? 'EXISTS' : 'NOT FOUND') . "\n";
    
    // Test through service
    $result = $service->verifyEmail($email);
    echo "Service result: " . ($result['valid'] ? 'VALID' : 'INVALID') . "\n";
    echo "Message: " . $result['message'] . "\n";
    
    echo "---\n";
}

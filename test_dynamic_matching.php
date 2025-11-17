<?php

require_once 'vendor/autoload.php';

// Bootstrap Laravel
$app = require_once 'bootstrap/app.php';
$app->boot();

use App\Services\DynamicProgramMatchingService;

// Test the dynamic matching service
$service = new DynamicProgramMatchingService();

echo "Testing Dynamic Program Matching Service\n";
echo "==========================================\n\n";

// Test cases from your problematic programs
$testCases = [
    "Bachelor of Secondary Education - major in English",
    "Bachelor of Science in Business Administration - major in Marketing Management",
    "Bachelor of Science in Information Technology",
    "Master of Arts in Education"
];

foreach ($testCases as $testCase) {
    echo "Testing: '$testCase'\n";
    
    try {
        $result = $service->findProgram($testCase, 1);
        
        if ($result && isset($result['program'])) {
            echo "✅ MATCH FOUND: '{$result['program']->Name}' (ID: {$result['program']->Id})\n";
            echo "   Strategy: {$result['strategy']}\n";
            echo "   Score: " . ($result['program']->match_score ?? 'N/A') . "\n";
        } else {
            echo "❌ NO MATCH FOUND\n";
        }
    } catch (Exception $e) {
        echo "🔥 ERROR: " . $e->getMessage() . "\n";
    }
    
    echo "\n" . str_repeat("-", 50) . "\n\n";
}

echo "Test completed!\n";

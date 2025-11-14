<?php

require_once __DIR__ . '/vendor/autoload.php';

$app = require_once __DIR__ . '/bootstrap/app.php';
$kernel = $app->make(Illuminate\Contracts\Console\Kernel::class);
$kernel->bootstrap();

use Illuminate\Support\Facades\DB;

try {
    echo "=== Testing Percentage Conversion Fix ===\n\n";
    
    // Test the parseNumericValue logic
    $testCases = [
        ['value' => 0.13, 'isPercentage' => true, 'expected' => 13.00],
        ['value' => 0.23, 'isPercentage' => true, 'expected' => 23.00],
        ['value' => '0.31', 'isPercentage' => true, 'expected' => 31.00],
        ['value' => 13, 'isPercentage' => true, 'expected' => 13.00],
        ['value' => '23%', 'isPercentage' => true, 'expected' => 23.00],
        ['value' => 118, 'isPercentage' => false, 'expected' => 118],
        ['value' => '  203 ', 'isPercentage' => false, 'expected' => 203],
    ];
    
    // Simulate the parseNumericValue function
    function testParseNumericValue($value, $isPercentage = false) {
        // Handle null or empty values
        if (is_null($value) || $value === '') {
            return 0;
        }

        // If already numeric, handle percentage conversion
        if (is_numeric($value)) {
            $numericValue = (float) $value;
            
            if ($isPercentage) {
                // Check if value is already a percentage (> 1) or a decimal (< 1)
                if ($numericValue <= 1.0 && $numericValue > 0) {
                    // Convert decimal to percentage (0.13 -> 13%)
                    $numericValue = $numericValue * 100;
                }
                return round($numericValue, 2);
            }
            
            return (int) $numericValue;
        }

        // Clean string values: remove commas, spaces, currency symbols, etc.
        $cleaned = preg_replace('/[^\d.-]/', '', (string) $value);

        // Handle percentage symbols
        if ($isPercentage && strpos((string) $value, '%') !== false) {
            $cleaned = str_replace('%', '', (string) $value);
            $cleaned = preg_replace('/[^\d.-]/', '', $cleaned);
        }

        // Parse the cleaned value
        if (is_numeric($cleaned)) {
            $numericValue = (float) $cleaned;
            
            if ($isPercentage) {
                // Check if value is already a percentage (> 1) or a decimal (< 1)
                if ($numericValue <= 1.0 && $numericValue > 0) {
                    // Convert decimal to percentage (0.13 -> 13%)
                    $numericValue = $numericValue * 100;
                }
                return round($numericValue, 2);
            }
            
            return (int) $numericValue;
        }

        return 0;
    }
    
    echo "Testing percentage conversion logic:\n";
    foreach ($testCases as $test) {
        $result = testParseNumericValue($test['value'], $test['isPercentage']);
        $status = ($result == $test['expected']) ? "✅ PASS" : "❌ FAIL";
        echo sprintf("- %s -> %s (expected %s) %s\n", 
            json_encode($test['value']), 
            $result, 
            $test['expected'], 
            $status
        );
    }
    
    echo "\n=== Expected Results After Fix ===\n";
    echo "Your Excel data shows:\n";
    echo "- Bachelor of Science in Accountancy: 118 students, 0.13\n";
    echo "- Bachelor of Science in Business Administration - Major in Human Resource Management: 203 students, 0.23\n";
    echo "- Bachelor of Science in Business Administration - Major in Marketing Management: 269 students, 0.31\n";
    echo "\nAfter the fix, this should become:\n";
    echo "- Bachelor of Science in Accountancy: 118 students, 13.00%\n";
    echo "- Bachelor of Science in Business Administration - major in Human Resource Management: 203 students, 23.00%\n";
    echo "- Bachelor of Science in Business Administration - major in Marketing Management: 269 students, 31.00%\n";
    echo "\nTotal percentage should be around 100% instead of 1.89%\n";
    
    echo "\n=== Row Skipping Test ===\n";
    function testShouldSkipRow($programName) {
        $skipPatterns = [
            '/^total$/i',
            '/^grand total$/i',
            '/^subtotal$/i',
            '/city$/i',
            '/campus$/i',
            '/^school$/i',
            '/^university$/i',
            '/^college$/i',
            '/^summary$/i',
            '/^overview$/i',
            '/^header$/i',
            '/^note:/i',
            '/^\s*$/', // Empty or whitespace only
        ];
        
        foreach ($skipPatterns as $pattern) {
            if (preg_match($pattern, $programName)) {
                return true;
            }
        }
        
        return false;
    }
    
    $skipTests = [
        'Taguig City' => true,
        'Total' => true,
        'Bachelor of Science in Accountancy' => false,
        'Grand Total' => true,
        'Manila City' => true,
        'Bachelor of Science in Information Technology' => false,
    ];
    
    echo "Testing row skipping logic:\n";
    foreach ($skipTests as $rowName => $shouldSkip) {
        $result = testShouldSkipRow($rowName);
        $status = ($result == $shouldSkip) ? "✅ PASS" : "❌ FAIL";
        echo sprintf("- '%s' -> %s (expected %s) %s\n", 
            $rowName, 
            $result ? 'SKIP' : 'PROCESS', 
            $shouldSkip ? 'SKIP' : 'PROCESS', 
            $status
        );
    }
    
} catch (Exception $e) {
    echo "Error: " . $e->getMessage() . "\n";
}

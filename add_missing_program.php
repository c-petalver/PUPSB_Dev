<?php

require_once __DIR__ . '/vendor/autoload.php';

$app = require_once __DIR__ . '/bootstrap/app.php';
$kernel = $app->make(Illuminate\Contracts\Console\Kernel::class);
$kernel->bootstrap();

use Illuminate\Support\Facades\DB;

try {
    echo "=== ADDING MISSING PROGRAM ===\n\n";
    
    // Check if "Diploma in Information Communication Technology" exists
    $existing = DB::table('programs')
        ->where('Name', 'Diploma in Information Communication Technology')
        ->first();
    
    if ($existing) {
        echo "Program 'Diploma in Information Communication Technology' already exists (ID: {$existing->Id})\n";
    } else {
        // Add the missing program
        $programId = DB::table('programs')->insertGetId([
            'Name' => 'Diploma in Information Communication Technology',
            'Description' => 'Diploma in Information Communication Technology',
            'IsActive' => 1,
            'CreatedBy' => 1,
            'CreatedOn' => now()
        ]);
        
        echo "✅ Created 'Diploma in Information Communication Technology' with ID: {$programId}\n";
    }
    
    echo "\n=== TESTING PROGRAM MATCHING ===\n";
    
    // Test the programs that were having issues
    $testPrograms = [
        'Diploma in Information Communication Technology',
        'Diploma in Office Management Technology - with specialization in Legal Office Management',
        'Bachelor of Secondary Education - Major in Mathematics'
    ];
    
    // Simulate the matching logic
    function testProgramMatching($programName) {
        echo "\nTesting: '{$programName}'\n";
        
        // Strategy 1: Exact match
        $program = DB::table('programs')->where('Name', '=', $programName)->first();
        if ($program) {
            echo "  ✅ EXACT MATCH: {$program->Name} (ID: {$program->Id})\n";
            return $program;
        }
        
        // Strategy 2: Case-insensitive exact match
        $program = DB::table('programs')->whereRaw('LOWER(Name) = LOWER(?)', [$programName])->first();
        if ($program) {
            echo "  ✅ CASE INSENSITIVE: {$program->Name} (ID: {$program->Id})\n";
            return $program;
        }
        
        // Strategy 7: Handle common typos
        $fixedName = $programName;
        $fixedName = str_replace('Technolog ', 'Technology ', $fixedName);
        $fixedName = preg_replace('/\s*-\s*/', ' - ', $fixedName);
        $fixedName = preg_replace('/\s+/', ' ', trim($fixedName));
        
        $program = DB::table('programs')->whereRaw('LOWER(TRIM(REGEXP_REPLACE(Name, "\\\\s+", " "))) = LOWER(?)', [$fixedName])->first();
        if ($program) {
            echo "  ✅ TYPO FIXED: {$program->Name} (ID: {$program->Id})\n";
            return $program;
        }
        
        // Strategy 8: Similarity matching
        $programs = DB::table('programs')->get(['Id', 'Name']);
        $bestMatch = null;
        $bestSimilarity = 0;
        
        foreach ($programs as $dbProgram) {
            similar_text(strtolower($programName), strtolower($dbProgram->Name), $similarity);
            if ($similarity > $bestSimilarity && $similarity >= 85) {
                $bestSimilarity = $similarity;
                $bestMatch = $dbProgram;
            }
        }
        
        if ($bestMatch) {
            echo "  ✅ SIMILARITY ({$bestSimilarity}%): {$bestMatch->Name} (ID: {$bestMatch->Id})\n";
            return $bestMatch;
        }
        
        echo "  ❌ NO MATCH FOUND\n";
        return null;
    }
    
    foreach ($testPrograms as $testProgram) {
        testProgramMatching($testProgram);
    }
    
} catch (Exception $e) {
    echo "Error: " . $e->getMessage() . "\n";
}

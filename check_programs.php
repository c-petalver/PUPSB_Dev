<?php

require_once __DIR__ . '/vendor/autoload.php';

$app = require_once __DIR__ . '/bootstrap/app.php';
$kernel = $app->make(Illuminate\Contracts\Console\Kernel::class);
$kernel->bootstrap();

use Illuminate\Support\Facades\DB;

try {
    echo "=== DATABASE PROGRAM ANALYSIS ===\n\n";
    
    echo "Secondary Education programs:\n";
    $secondaryPrograms = DB::table('programs')->where('Name', 'like', '%Secondary Education%')->get(['Id', 'Name']);
    foreach ($secondaryPrograms as $p) {
        echo "{$p->Id}: {$p->Name}\n";
    }
    
    echo "\nDiploma programs:\n";
    $diplomaPrograms = DB::table('programs')->where('Name', 'like', '%Diploma%')->get(['Id', 'Name']);
    foreach ($diplomaPrograms as $p) {
        echo "{$p->Id}: {$p->Name}\n";
    }
    
    echo "\nAll programs containing 'Information':\n";
    $infoPrograms = DB::table('programs')->where('Name', 'like', '%Information%')->get(['Id', 'Name']);
    foreach ($infoPrograms as $p) {
        echo "{$p->Id}: {$p->Name}\n";
    }
    
    echo "\nAll programs containing 'Office':\n";
    $officePrograms = DB::table('programs')->where('Name', 'like', '%Office%')->get(['Id', 'Name']);
    foreach ($officePrograms as $p) {
        echo "{$p->Id}: {$p->Name}\n";
    }
    
    echo "\n=== MISSING PROGRAM ANALYSIS ===\n";
    $missingPrograms = [
        'Diploma in Information Communication Technology',
        'Diploma in Office Management Technology - with specialization in Legal Office Management',
        'Bachelor of Secondary Education - Major in Mathematics'
    ];
    
    foreach ($missingPrograms as $missing) {
        echo "\nSearching for: '{$missing}'\n";
        
        // Try exact match
        $exact = DB::table('programs')->where('Name', $missing)->first();
        if ($exact) {
            echo "  ✅ EXACT MATCH: {$exact->Name}\n";
            continue;
        }
        
        // Try case insensitive
        $caseInsensitive = DB::table('programs')->whereRaw('LOWER(Name) = LOWER(?)', [$missing])->first();
        if ($caseInsensitive) {
            echo "  ✅ CASE INSENSITIVE: {$caseInsensitive->Name}\n";
            continue;
        }
        
        // Try partial matches
        $words = explode(' ', $missing);
        $mainWords = array_filter($words, function($word) {
            return !in_array(strtolower($word), ['in', 'of', 'the', 'a', 'an', 'with', '-', 'major', 'specialization']);
        });
        
        echo "  Key words: " . implode(', ', $mainWords) . "\n";
        
        foreach ($mainWords as $word) {
            if (strlen($word) > 3) {
                $partial = DB::table('programs')->where('Name', 'like', "%{$word}%")->get(['Id', 'Name']);
                if ($partial->count() > 0) {
                    echo "  Possible matches for '{$word}':\n";
                    foreach ($partial as $p) {
                        echo "    - {$p->Id}: {$p->Name}\n";
                    }
                }
            }
        }
        echo "  ❌ NO EXACT MATCH FOUND\n";
    }
    
} catch (Exception $e) {
    echo "Error: " . $e->getMessage() . "\n";
}

<?php

require_once __DIR__ . '/vendor/autoload.php';

$app = require_once __DIR__ . '/bootstrap/app.php';
$kernel = $app->make(Illuminate\Contracts\Console\Kernel::class);
$kernel->bootstrap();

use Illuminate\Support\Facades\DB;

try {
    echo "=== ENROLLMENT COUNT ANALYSIS ===\n\n";
    
    // Get latest upload
    $latest = DB::table('upload_file_new')->latest('Id')->first();
    $imported = DB::table('imported_file')->where('UploadFileId', $latest->Id)->first();
    
    // Get current database data
    $dbData = DB::table('enrollment as e')
        ->leftJoin('programs as p', 'e.ProgramId', '=', 'p.Id')
        ->where('e.ImportedFileId', $imported->Id)
        ->select('p.Name as program_name', 'e.EnrollmentCount', 'e.EnrollmentPercentage')
        ->orderBy('p.Name')
        ->get();
    
    // Expected data from Excel analysis
    $excelData = [
        ['program_name' => 'Bachelor of Science in Accountancy', 'enrollment_count' => 118, 'enrollment_percentage' => 13],
        ['program_name' => 'Bachelor of Science in Business Administration - Major in Human Resource Management', 'enrollment_count' => 203, 'enrollment_percentage' => 23],
        ['program_name' => 'Bachelor of Science in Business Administration - Major in Marketing Management', 'enrollment_count' => 269, 'enrollment_percentage' => 31],
        ['program_name' => 'Bachelor of Science in Electronics Engineering', 'enrollment_count' => 136, 'enrollment_percentage' => 16],
        ['program_name' => 'Bachelor of Science in Information Technology', 'enrollment_count' => 213, 'enrollment_percentage' => 24],
        ['program_name' => 'Bachelor of Science in Mechanical Engineering', 'enrollment_count' => 145, 'enrollment_percentage' => 17],
        ['program_name' => 'Bachelor of Science in Office Administration - Major in Legal Transcription', 'enrollment_count' => 178, 'enrollment_percentage' => 20],
        ['program_name' => 'Bachelor of Secondary Education - Major in English', 'enrollment_count' => 181, 'enrollment_percentage' => 21],
        ['program_name' => 'Bachelor of Secondary Education - Major in Mathematics', 'enrollment_count' => 150, 'enrollment_percentage' => 17],
        ['program_name' => 'Diploma in Information Communication Technology', 'enrollment_count' => 18, 'enrollment_percentage' => 2],
        ['program_name' => 'Diploma in Information Technology', 'enrollment_count' => 60, 'enrollment_percentage' => 7],
        ['program_name' => 'Diploma in Office Management Technology - with specialization in Legal Office Management', 'enrollment_count' => 69, 'enrollment_percentage' => 8],
    ];
    
    echo "=== COMPARISON: EXCEL vs DATABASE ===\n\n";
    
    $dbTotalStudents = $dbData->sum('EnrollmentCount');
    $excelTotalStudents = array_sum(array_column($excelData, 'enrollment_count'));
    
    echo "Database Total Students: {$dbTotalStudents}\n";
    echo "Excel Total Students: {$excelTotalStudents}\n";
    echo "Difference: " . ($dbTotalStudents - $excelTotalStudents) . "\n\n";
    
    echo "=== DETAILED COMPARISON ===\n";
    printf("%-70s %8s %8s %8s %8s\n", "Program Name", "DB Count", "Excel", "DB %", "Excel %");
    echo str_repeat("-", 110) . "\n";
    
    // Create a map of Excel data for easier comparison
    $excelMap = [];
    foreach ($excelData as $program) {
        $key = strtolower(trim($program['program_name']));
        $excelMap[$key] = $program;
    }
    
    foreach ($dbData as $dbProgram) {
        $dbName = trim($dbProgram->program_name);
        $dbKey = strtolower($dbName);
        
        // Try to find matching Excel program
        $excelProgram = null;
        foreach ($excelMap as $excelKey => $excelProg) {
            if (strpos($excelKey, $dbKey) !== false || strpos($dbKey, $excelKey) !== false) {
                $excelProgram = $excelProg;
                break;
            }
        }
        
        $excelCount = $excelProgram ? $excelProgram['enrollment_count'] : 'NOT FOUND';
        $excelPercent = $excelProgram ? $excelProgram['enrollment_percentage'] : 'N/A';
        
        $countMatch = ($excelProgram && $excelProgram['enrollment_count'] == $dbProgram->EnrollmentCount) ? '✅' : '❌';
        $percentMatch = ($excelProgram && $excelProgram['enrollment_percentage'] == $dbProgram->EnrollmentPercentage) ? '✅' : '❌';
        
        printf("%-70s %8d %8s %7.1f%% %7s%% %s %s\n", 
            substr($dbName, 0, 70), 
            $dbProgram->EnrollmentCount, 
            $excelCount,
            $dbProgram->EnrollmentPercentage,
            $excelPercent,
            $countMatch,
            $percentMatch
        );
    }
    
    echo "\n=== PROGRAMS IN EXCEL BUT NOT IN DATABASE ===\n";
    foreach ($excelData as $excelProgram) {
        $found = false;
        foreach ($dbData as $dbProgram) {
            $dbKey = strtolower(trim($dbProgram->program_name));
            $excelKey = strtolower(trim($excelProgram['program_name']));
            if (strpos($excelKey, $dbKey) !== false || strpos($dbKey, $excelKey) !== false) {
                $found = true;
                break;
            }
        }
        
        if (!$found) {
            echo "- {$excelProgram['program_name']}: {$excelProgram['enrollment_count']} students ({$excelProgram['enrollment_percentage']}%)\n";
        }
    }
    
} catch (Exception $e) {
    echo "Error: " . $e->getMessage() . "\n";
}

<?php

require_once __DIR__ . '/vendor/autoload.php';

$app = require_once __DIR__ . '/bootstrap/app.php';
$kernel = $app->make(Illuminate\Contracts\Console\Kernel::class);
$kernel->bootstrap();

use Illuminate\Support\Facades\DB;

try {
    echo "=== Current Data Analysis ===\n\n";
    
    // Get latest upload
    $latest = DB::table('upload_file_new')->latest('Id')->first();
    if (!$latest) {
        echo "No uploads found!\n";
        exit;
    }
    
    echo "Latest Upload ID: {$latest->Id}\n";
    
    // Check what columns are available
    $columns = get_object_vars($latest);
    echo "Available columns: " . implode(', ', array_keys($columns)) . "\n";
    
    // Use correct column names
    $fileName = $latest->Filename ?? $latest->FileName ?? 'Unknown';
    $uploadDate = $latest->CreatedOn ?? $latest->UploadDate ?? 'Unknown';
    $schoolYearId = $latest->SchoolYearId ?? 'Unknown';
    $campusId = $latest->CampusId ?? 'Unknown';
    
    echo "File Name: {$fileName}\n";
    echo "Upload Date: {$uploadDate}\n";
    echo "School Year ID: {$schoolYearId}\n";
    echo "Campus ID: {$campusId}\n\n";
    
    // Get imported file
    $imported = DB::table('imported_file')->where('UploadFileId', $latest->Id)->first();
    if (!$imported) {
        echo "No imported file record found!\n";
        exit;
    }
    
    echo "Imported File ID: {$imported->Id}\n";
    echo "Template ID: {$imported->TemplateId}\n\n";
    
    // Get enrollment data with detailed analysis
    $enrollments = DB::table('enrollment as e')
        ->leftJoin('programs as p', 'e.ProgramId', '=', 'p.Id')
        ->where('e.ImportedFileId', $imported->Id)
        ->select(
            'e.Id as enrollment_id',
            'e.ProgramId',
            'p.Name as program_name', 
            'e.EnrollmentCount', 
            'e.EnrollmentPercentage',
            'e.CreatedBy',
            'e.CreatedOn'
        )
        ->orderBy('p.Name')
        ->get();
        
    echo "=== ENROLLMENT DATA ANALYSIS ===\n";
    echo "Total Enrollment Records: " . $enrollments->count() . "\n";
    echo "Total Students: " . $enrollments->sum('EnrollmentCount') . "\n";
    echo "Total Percentage: " . round($enrollments->sum('EnrollmentPercentage'), 2) . "%\n\n";
    
    // Show detailed breakdown
    echo "=== DETAILED PROGRAM BREAKDOWN ===\n";
    foreach ($enrollments as $e) {
        $status = "";
        if ($e->EnrollmentCount == 0) $status .= " [ZERO COUNT]";
        if ($e->EnrollmentPercentage == 0) $status .= " [ZERO PERCENT]";
        if ($e->EnrollmentPercentage > 100) $status .= " [OVER 100%]";
        
        echo sprintf(
            "- %-30s: %4d students (%6.2f%%)%s\n", 
            $e->program_name ?: "[NULL PROGRAM]", 
            $e->EnrollmentCount, 
            $e->EnrollmentPercentage,
            $status
        );
    }
    
    // Check for data quality issues
    echo "\n=== DATA QUALITY CHECKS ===\n";
    
    $zeroCount = $enrollments->where('EnrollmentCount', 0)->count();
    $zeroPercent = $enrollments->where('EnrollmentPercentage', 0)->count();
    $overHundred = $enrollments->where('EnrollmentPercentage', '>', 100)->count();
    $nullPrograms = $enrollments->whereNull('program_name')->count();
    
    echo "Programs with zero enrollment: {$zeroCount}\n";
    echo "Programs with zero percentage: {$zeroPercent}\n";
    echo "Programs with >100% percentage: {$overHundred}\n";
    echo "Programs with null names: {$nullPrograms}\n";
    
    $totalPercent = $enrollments->sum('EnrollmentPercentage');
    $percentageStatus = (abs($totalPercent - 100) <= 5) ? "GOOD" : "PROBLEMATIC";
    echo "Total percentage sum: {$totalPercent}% [{$percentageStatus}]\n";
    
    // Check program matching
    echo "\n=== PROGRAM MATCHING ANALYSIS ===\n";
    $totalPrograms = DB::table('programs')->count();
    $activePrograms = DB::table('programs')->where('IsActive', 1)->count();
    $usedPrograms = $enrollments->whereNotNull('program_name')->pluck('ProgramId')->unique()->count();
    
    echo "Total programs in database: {$totalPrograms}\n";
    echo "Active programs: {$activePrograms}\n";
    echo "Programs with enrollment data: {$usedPrograms}\n";
    
} catch (Exception $e) {
    echo "Error: " . $e->getMessage() . "\n";
    echo "Trace: " . $e->getTraceAsString() . "\n";
}

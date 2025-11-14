<?php

use Illuminate\Support\Facades\Route;
use Illuminate\Support\Facades\DB;

Route::get('/fix-verification', function() {
    $results = [
        'timestamp' => now()->toDateTimeString(),
        'verification_results' => [],
        'recommendations' => []
    ];
    
    try {
        // 1. Verify Controllers are Fixed
        $controllerFiles = [
            'StatisticsController.php' => app_path('Http/Controllers/StatisticsController.php'),
            'EnrollmentDataController.php' => app_path('Http/Controllers/EnrollmentDataController.php'),
            'DataValidationController.php' => app_path('Http/Controllers/Admin/DataValidationController.php')
        ];
        
        $results['verification_results']['controller_fixes'] = [];
        
        foreach ($controllerFiles as $name => $path) {
            if (file_exists($path)) {
                $content = file_get_contents($path);
                $hasFloorPattern = strpos($content, 'FLOOR(') !== false || 
                                 strpos($content, 'ImportedFileId/1000') !== false ||
                                 strpos($content, 'ImportedFileId / 1000') !== false;
                
                $results['verification_results']['controller_fixes'][$name] = [
                    'file_exists' => true,
                    'has_floor_pattern' => $hasFloorPattern,
                    'status' => $hasFloorPattern ? 'NEEDS_FIX' : 'CLEAN'
                ];
                
                if ($hasFloorPattern) {
                    $results['recommendations'][] = "File {$name} still contains FLOOR pattern - needs manual cleanup";
                }
            } else {
                $results['verification_results']['controller_fixes'][$name] = [
                    'file_exists' => false,
                    'status' => 'FILE_NOT_FOUND'
                ];
            }
        }
        
        // 2. Verify Model is Fixed
        $enrollmentModelPath = app_path('Models/Enrollment.php');
        if (file_exists($enrollmentModelPath)) {
            $content = file_get_contents($enrollmentModelPath);
            $hasFloorPattern = strpos($content, 'ImportedFileId/1000') !== false ||
                             strpos($content, 'ImportedFileId / 1000') !== false ||
                             strpos($content, '* 1000') !== false;
            
            $results['verification_results']['enrollment_model'] = [
                'file_exists' => true,
                'has_floor_pattern' => $hasFloorPattern,
                'status' => $hasFloorPattern ? 'NEEDS_FIX' : 'CLEAN'
            ];
            
            if ($hasFloorPattern) {
                $results['recommendations'][] = "Enrollment.php model still contains FLOOR pattern - needs manual cleanup";
            }
        }
        
        // 3. Database Consistency Check
        $latestUpload = DB::table('upload_file_new')->latest('Id')->first();
        if ($latestUpload) {
            $importedFile = DB::table('imported_file')->where('UploadFileId', $latestUpload->Id)->first();
            
            if ($importedFile) {
                // Check enrollment records for this specific imported file
                $directEnrollments = DB::table('enrollment')
                    ->where('ImportedFileId', $importedFile->Id)
                    ->count();
                
                // Check for any enrollment records with multiplied IDs (old pattern)
                $multipliedEnrollments = DB::table('enrollment')
                    ->where('ImportedFileId', '>=', $importedFile->Id * 1000)
                    ->where('ImportedFileId', '<', ($importedFile->Id + 1) * 1000)
                    ->count();
                
                $results['verification_results']['database_consistency'] = [
                    'latest_upload_id' => $latestUpload->Id,
                    'latest_imported_file_id' => $importedFile->Id,
                    'direct_enrollment_records' => $directEnrollments,
                    'multiplied_enrollment_records' => $multipliedEnrollments,
                    'data_integrity_status' => $multipliedEnrollments > 0 ? 'CONTAMINATED' : 'CLEAN'
                ];
                
                if ($multipliedEnrollments > 0) {
                    $results['recommendations'][] = "Database still contains records with multiplied ImportedFileId values - run data cleanup";
                }
                
                // Check program data accuracy
                if ($directEnrollments > 0) {
                    $enrollmentData = DB::table('enrollment as e')
                        ->leftJoin('programs as p', 'e.ProgramId', '=', 'p.Id')
                        ->where('e.ImportedFileId', $importedFile->Id)
                        ->select('p.Name as program_name', 'e.EnrollmentCount', 'e.EnrollmentPercentage')
                        ->get();
                    
                    $totalCount = $enrollmentData->sum('EnrollmentCount');
                    $totalPercentage = $enrollmentData->sum('EnrollmentPercentage');
                    
                    $results['verification_results']['data_accuracy_check'] = [
                        'total_programs' => $enrollmentData->count(),
                        'total_enrollment_count' => $totalCount,
                        'total_percentage_sum' => round($totalPercentage, 2),
                        'percentage_accuracy' => abs($totalPercentage - 100) <= 5 ? 'ACCURATE' : 'INACCURATE',
                        'programs_with_zero_count' => $enrollmentData->where('EnrollmentCount', 0)->count(),
                        'sample_programs' => $enrollmentData->take(5)->toArray()
                    ];
                    
                    if (abs($totalPercentage - 100) > 5) {
                        $results['recommendations'][] = "Percentage sum ({$totalPercentage}%) deviates from 100% - check calculation logic";
                    }
                }
            }
        }
        
        // 4. Overall Status Assessment
        $hasIssues = false;
        foreach ($results['verification_results'] as $category => $data) {
            if (is_array($data)) {
                foreach ($data as $item) {
                    if (isset($item['status']) && in_array($item['status'], ['NEEDS_FIX', 'CONTAMINATED', 'INACCURATE'])) {
                        $hasIssues = true;
                        break 2;
                    }
                }
            }
        }
        
        $results['overall_status'] = $hasIssues ? 'ISSUES_FOUND' : 'ALL_CLEAN';
        
        if (!$hasIssues) {
            $results['recommendations'][] = "✅ All systems appear clean! Data accuracy issues should be resolved.";
        }
        
        return response()->json($results, 200, [], JSON_PRETTY_PRINT);
        
    } catch (\Exception $e) {
        return response()->json([
            'error' => 'Verification failed: ' . $e->getMessage(),
            'trace' => $e->getTraceAsString()
        ], 500);
    }
});

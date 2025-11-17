<?php

use Illuminate\Support\Facades\Route;
use Illuminate\Support\Facades\DB;

Route::get('/debug-upload-data/{upload_id?}', function($upload_id = null) {
    if (!$upload_id) {
        $upload_id = DB::table('upload_file_new')->latest('Id')->value('Id');
    }
    
    $debug = [
        'upload_id' => $upload_id,
        'timestamp' => now()->toDateTimeString(),
        'upload_file_details' => [],
        'imported_file_details' => [],
        'enrollment_data' => [],
        'program_matching_details' => [],
        'data_accuracy_analysis' => [],
        'potential_issues' => []
    ];
    
    try {
        // 1. Get upload file details
        $uploadFile = DB::table('upload_file_new')->where('Id', $upload_id)->first();
        $debug['upload_file_details'] = $uploadFile;
        
        if (!$uploadFile) {
            return response()->json(['error' => "Upload file not found with ID: {$upload_id}"], 404);
        }
        
        // 2. Get imported file details
        $importedFile = DB::table('imported_file as if')
            ->leftJoin('template as t', 'if.TemplateId', '=', 't.Id')
            ->leftJoin('school_years as sy', 'if.SchoolYearId', '=', 'sy.school_year_id')
            ->leftJoin('campuses as c', 'if.CampusId', '=', 'c.campus_id')
            ->leftJoin('dimsemester as s', 'if.SemesterId', '=', 's.semester_id')
            ->where('if.UploadFileId', $upload_id)
            ->select(
                'if.*',
                't.Name as template_name',
                'sy.school_year',
                'c.campus_name',
                's.semester_type'
            )
            ->first();
        
        $debug['imported_file_details'] = $importedFile;
        
        if (!$importedFile) {
            $debug['potential_issues'][] = "No imported_file record found for upload_id {$upload_id}";
            return response()->json($debug);
        }
        
        // 3. Get enrollment data with detailed program information
        $enrollmentData = DB::table('enrollment as e')
            ->leftJoin('programs as p', 'e.ProgramId', '=', 'p.Id')
            ->where('e.ImportedFileId', $importedFile->Id)
            ->select(
                'e.Id as enrollment_id',
                'e.ImportedFileId',
                'e.ProgramId',
                'e.EnrollmentCount',
                'e.EnrollmentPercentage',
                'e.CreatedBy',
                'e.CreatedOn',
                'p.Name as program_name',
                'p.Description as program_description',
                'p.IsActive as program_active'
            )
            ->orderBy('p.Name')
            ->get();
        
        $debug['enrollment_data'] = [
            'total_records' => $enrollmentData->count(),
            'total_students' => $enrollmentData->sum('EnrollmentCount'),
            'total_percentage' => round($enrollmentData->sum('EnrollmentPercentage'), 2),
            'records' => $enrollmentData->toArray()
        ];
        
        // 4. Program matching analysis
        $allPrograms = DB::table('programs')
            ->select('Id', 'Name', 'Description', 'IsActive')
            ->orderBy('Name')
            ->get();
        
        $debug['program_matching_details'] = [
            'total_programs_in_db' => $allPrograms->count(),
            'active_programs' => $allPrograms->where('IsActive', 1)->count(),
            'programs_with_enrollment_data' => $enrollmentData->pluck('ProgramId')->unique()->count(),
            'all_programs' => $allPrograms->toArray(),
            'programs_used_in_enrollment' => $enrollmentData->pluck('program_name')->filter()->unique()->values()->toArray()
        ];
        
        // 5. Data accuracy analysis
        $issues = [];
        
        // Check for zero enrollment counts
        $zeroEnrollments = $enrollmentData->where('EnrollmentCount', 0);
        if ($zeroEnrollments->count() > 0) {
            $issues[] = "Found {$zeroEnrollments->count()} programs with zero enrollment";
        }
        
        // Check percentage sum
        $totalPercentage = $enrollmentData->sum('EnrollmentPercentage');
        if (abs($totalPercentage - 100) > 5) {
            $issues[] = "Percentage sum ({$totalPercentage}%) deviates from expected 100%";
        }
        
        // Check for missing program names
        $missingPrograms = $enrollmentData->whereNull('program_name');
        if ($missingPrograms->count() > 0) {
            $issues[] = "Found {$missingPrograms->count()} enrollment records with missing program names";
        }
        
        // Check for duplicate program enrollments
        $programCounts = $enrollmentData->groupBy('ProgramId');
        $duplicates = $programCounts->filter(function($group) {
            return $group->count() > 1;
        });
        if ($duplicates->count() > 0) {
            $issues[] = "Found {$duplicates->count()} programs with duplicate enrollment records";
        }
        
        $debug['data_accuracy_analysis'] = [
            'issues_found' => $issues,
            'percentage_distribution' => $enrollmentData->groupBy(function($item) {
                if ($item->EnrollmentPercentage == 0) return '0%';
                if ($item->EnrollmentPercentage <= 5) return '1-5%';
                if ($item->EnrollmentPercentage <= 20) return '6-20%';
                return '20%+';
            })->map(function($group) {
                return $group->count();
            }),
            'enrollment_distribution' => $enrollmentData->groupBy(function($item) {
                if ($item->EnrollmentCount == 0) return '0';
                if ($item->EnrollmentCount <= 10) return '1-10';
                if ($item->EnrollmentCount <= 50) return '11-50';
                return '50+';
            })->map(function($group) {
                return $group->count();
            })
        ];
        
        // 6. Create expected vs actual comparison framework
        $debug['comparison_framework'] = [
            'expected_total_from_percentages' => "If percentages are correct, total should be around " . round($enrollmentData->sum('EnrollmentCount')),
            'percentage_validation' => $totalPercentage <= 105 && $totalPercentage >= 95 ? 'VALID' : 'INVALID',
            'data_consistency' => $enrollmentData->count() > 0 ? 'HAS_DATA' : 'NO_DATA',
            'suggestions' => [
                "1. Check if Excel file has {$enrollmentData->count()} programs",
                "2. Verify total students in Excel matches {$enrollmentData->sum('EnrollmentCount')}",
                "3. Confirm percentage sum in Excel is around {$totalPercentage}%",
                "4. Check program name matching accuracy"
            ]
        ];
        
        // 7. Quick Excel comparison template
        $debug['excel_comparison_template'] = [
            'headers' => ['Program Name', 'Enrollment Count', 'Percentage', 'Status'],
            'data_for_comparison' => $enrollmentData->map(function($item) {
                return [
                    'program_name' => $item->program_name ?? 'UNKNOWN PROGRAM',
                    'enrollment_count' => $item->EnrollmentCount,
                    'percentage' => $item->EnrollmentPercentage . '%',
                    'status' => ($item->EnrollmentCount == 0 ? 'ZERO_COUNT' : 'NORMAL') . 
                               ($item->program_name ? '' : ' | MISSING_PROGRAM')
                ];
            })->toArray()
        ];
        
        return response()->json($debug, 200, [], JSON_PRETTY_PRINT);
        
    } catch (\Exception $e) {
        return response()->json([
            'error' => 'Debug analysis failed: ' . $e->getMessage(),
            'trace' => $e->getTraceAsString()
        ], 500);
    }
});

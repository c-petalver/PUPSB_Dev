<?php

use Illuminate\Support\Facades\Route;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;

Route::get('/schema-diagnosis/{upload_id}', function($upload_id) {
    $diagnosis = [
        'upload_id' => $upload_id,
        'timestamp' => now()->toDateTimeString(),
        'schema_analysis' => [],
        'data_flow_analysis' => [],
        'program_matching_analysis' => [],
        'numerical_accuracy_analysis' => [],
        'foreign_key_integrity' => [],
        'recommendations' => []
    ];
    
    try {
        // 1. Schema Analysis
        $diagnosis['schema_analysis'] = [
            'table_structures' => [],
            'foreign_keys' => [],
            'indexes' => [],
            'constraints' => []
        ];
        
        // Get table structures
        $tables = ['upload_file_new', 'imported_file', 'enrollment', 'programs'];
        foreach ($tables as $table) {
            $diagnosis['schema_analysis']['table_structures'][$table] = DB::select("DESCRIBE {$table}");
        }
        
        // Get foreign key relationships
        $diagnosis['schema_analysis']['foreign_keys'] = DB::select("
            SELECT 
                TABLE_NAME,
                COLUMN_NAME,
                CONSTRAINT_NAME,
                REFERENCED_TABLE_NAME,
                REFERENCED_COLUMN_NAME
            FROM information_schema.KEY_COLUMN_USAGE 
            WHERE TABLE_SCHEMA = DATABASE()
            AND REFERENCED_TABLE_NAME IS NOT NULL
            AND TABLE_NAME IN ('upload_file_new', 'imported_file', 'enrollment', 'programs')
            ORDER BY TABLE_NAME, COLUMN_NAME
        ");
        
        // Get indexes
        foreach ($tables as $table) {
            $diagnosis['schema_analysis']['indexes'][$table] = DB::select("SHOW INDEX FROM {$table}");
        }
        
        // 2. Data Flow Analysis
        $uploadFile = DB::table('upload_file_new')->where('Id', $upload_id)->first();
        if (!$uploadFile) {
            throw new \Exception("Upload file not found with ID: {$upload_id}");
        }
        
        $importedFile = DB::table('imported_file')->where('UploadFileId', $upload_id)->first();
        
        $diagnosis['data_flow_analysis'] = [
            'upload_file' => $uploadFile,
            'imported_file' => $importedFile,
            'enrollment_records' => [],
            'data_consistency_checks' => []
        ];
        
        if ($importedFile) {
            // Get enrollment records
            $enrollmentRecords = DB::table('enrollment as e')
                ->leftJoin('programs as p', 'e.ProgramId', '=', 'p.Id')
                ->select('e.*', 'p.Name as program_name')
                ->where('e.ImportedFileId', $importedFile->Id)
                ->get();
            
            $diagnosis['data_flow_analysis']['enrollment_records'] = $enrollmentRecords;
            
            // Data consistency checks
            $diagnosis['data_flow_analysis']['data_consistency_checks'] = [
                'total_enrollment_records' => $enrollmentRecords->count(),
                'total_enrollment_count' => $enrollmentRecords->sum('EnrollmentCount'),
                'average_enrollment_percentage' => round($enrollmentRecords->avg('EnrollmentPercentage'), 2),
                'programs_with_zero_enrollment' => $enrollmentRecords->where('EnrollmentCount', 0)->count(),
                'programs_with_invalid_percentage' => $enrollmentRecords->filter(function($record) {
                    return $record->EnrollmentPercentage < 0 || $record->EnrollmentPercentage > 100;
                })->count(),
                'duplicate_programs' => $enrollmentRecords->groupBy('ProgramId')->filter(function($group) {
                    return $group->count() > 1;
                })->count()
            ];
        }
        
        // 3. Program Matching Analysis
        $diagnosis['program_matching_analysis'] = [
            'total_programs_in_db' => DB::table('programs')->count(),
            'active_programs' => DB::table('programs')->where('IsActive', 1)->count(),
            'program_name_patterns' => [],
            'potential_matching_issues' => []
        ];
        
        // Analyze program name patterns
        $programs = DB::table('programs')->select('Id', 'Name')->get();
        $patterns = [];
        foreach ($programs as $program) {
            $length = strlen($program->Name);
            $hasHyphen = strpos($program->Name, '-') !== false;
            $hasParentheses = strpos($program->Name, '(') !== false;
            $wordCount = str_word_count($program->Name);
            
            $patterns[] = [
                'id' => $program->Id,
                'name' => $program->Name,
                'length' => $length,
                'word_count' => $wordCount,
                'has_hyphen' => $hasHyphen,
                'has_parentheses' => $hasParentheses
            ];
        }
        
        $diagnosis['program_matching_analysis']['program_name_patterns'] = $patterns;
        
        // Find potential matching issues
        $programNames = $programs->pluck('Name')->toArray();
        $similarNames = [];
        
        for ($i = 0; $i < count($programNames); $i++) {
            for ($j = $i + 1; $j < count($programNames); $j++) {
                $similarity = 0;
                similar_text(strtolower($programNames[$i]), strtolower($programNames[$j]), $similarity);
                if ($similarity > 70 && $similarity < 100) {
                    $similarNames[] = [
                        'program1' => $programNames[$i],
                        'program2' => $programNames[$j],
                        'similarity_percent' => round($similarity, 2)
                    ];
                }
            }
        }
        
        $diagnosis['program_matching_analysis']['potential_matching_issues'] = $similarNames;
        
        // 4. Numerical Accuracy Analysis
        if ($importedFile && !$enrollmentRecords->isEmpty()) {
            $diagnosis['numerical_accuracy_analysis'] = [
                'enrollment_count_distribution' => [],
                'percentage_distribution' => [],
                'sum_verification' => [],
                'outlier_detection' => []
            ];
            
            // Enrollment count distribution
            $countGroups = $enrollmentRecords->groupBy(function($record) {
                if ($record->EnrollmentCount == 0) return '0';
                if ($record->EnrollmentCount <= 10) return '1-10';
                if ($record->EnrollmentCount <= 50) return '11-50';
                if ($record->EnrollmentCount <= 100) return '51-100';
                return '100+';
            });
            
            $diagnosis['numerical_accuracy_analysis']['enrollment_count_distribution'] = $countGroups->map(function($group) {
                return $group->count();
            })->toArray();
            
            // Percentage distribution
            $percentageGroups = $enrollmentRecords->groupBy(function($record) {
                if ($record->EnrollmentPercentage == 0) return '0%';
                if ($record->EnrollmentPercentage <= 5) return '1-5%';
                if ($record->EnrollmentPercentage <= 20) return '6-20%';
                if ($record->EnrollmentPercentage <= 50) return '21-50%';
                return '50%+';
            });
            
            $diagnosis['numerical_accuracy_analysis']['percentage_distribution'] = $percentageGroups->map(function($group) {
                return $group->count();
            })->toArray();
            
            // Sum verification
            $totalCount = $enrollmentRecords->sum('EnrollmentCount');
            $totalPercentage = $enrollmentRecords->sum('EnrollmentPercentage');
            
            $diagnosis['numerical_accuracy_analysis']['sum_verification'] = [
                'total_enrollment_count' => $totalCount,
                'total_percentage_sum' => round($totalPercentage, 2),
                'percentage_sum_expected' => 100,
                'percentage_sum_deviation' => round(abs($totalPercentage - 100), 2),
                'is_percentage_sum_valid' => abs($totalPercentage - 100) <= 5 // Allow 5% tolerance
            ];
            
            // Outlier detection
            $counts = $enrollmentRecords->pluck('EnrollmentCount')->toArray();
            $percentages = $enrollmentRecords->pluck('EnrollmentPercentage')->toArray();
            
            if (!empty($counts)) {
                sort($counts);
                sort($percentages);
                
                $countQ1 = $counts[floor(count($counts) * 0.25)] ?? 0;
                $countQ3 = $counts[floor(count($counts) * 0.75)] ?? 0;
                $countIQR = $countQ3 - $countQ1;
                
                $percentQ1 = $percentages[floor(count($percentages) * 0.25)] ?? 0;
                $percentQ3 = $percentages[floor(count($percentages) * 0.75)] ?? 0;
                $percentIQR = $percentQ3 - $percentQ1;
                
                $diagnosis['numerical_accuracy_analysis']['outlier_detection'] = [
                    'count_outliers' => $enrollmentRecords->filter(function($record) use ($countQ1, $countQ3, $countIQR) {
                        return $record->EnrollmentCount < ($countQ1 - 1.5 * $countIQR) || 
                               $record->EnrollmentCount > ($countQ3 + 1.5 * $countIQR);
                    })->values(),
                    'percentage_outliers' => $enrollmentRecords->filter(function($record) use ($percentQ1, $percentQ3, $percentIQR) {
                        return $record->EnrollmentPercentage < ($percentQ1 - 1.5 * $percentIQR) || 
                               $record->EnrollmentPercentage > ($percentQ3 + 1.5 * $percentIQR);
                    })->values()
                ];
            }
        }
        
        // 5. Foreign Key Integrity Check
        $diagnosis['foreign_key_integrity'] = [
            'orphaned_records' => [],
            'referential_integrity' => []
        ];
        
        // Check for orphaned enrollment records
        $orphanedEnrollments = DB::table('enrollment as e')
            ->leftJoin('imported_file as if', 'e.ImportedFileId', '=', 'if.Id')
            ->leftJoin('programs as p', 'e.ProgramId', '=', 'p.Id')
            ->whereNull('if.Id')
            ->orWhereNull('p.Id')
            ->select('e.*')
            ->get();
        
        $diagnosis['foreign_key_integrity']['orphaned_records'] = [
            'enrollment_without_imported_file' => $orphanedEnrollments->filter(function($record) {
                return DB::table('imported_file')->where('Id', $record->ImportedFileId)->doesntExist();
            })->count(),
            'enrollment_without_program' => $orphanedEnrollments->filter(function($record) {
                return DB::table('programs')->where('Id', $record->ProgramId)->doesntExist();
            })->count()
        ];
        
        // Check imported_file to upload_file_new integrity
        $orphanedImportedFiles = DB::table('imported_file as if')
            ->leftJoin('upload_file_new as uf', 'if.UploadFileId', '=', 'uf.Id')
            ->whereNull('uf.Id')
            ->count();
        
        $diagnosis['foreign_key_integrity']['orphaned_records']['imported_file_without_upload_file'] = $orphanedImportedFiles;
        
        // 6. Recommendations
        $recommendations = [];
        
        if ($diagnosis['data_flow_analysis']['data_consistency_checks']['duplicate_programs'] > 0) {
            $recommendations[] = "Found duplicate program records in enrollment table. Add unique constraint on (ImportedFileId, ProgramId).";
        }
        
        if ($diagnosis['data_flow_analysis']['data_consistency_checks']['programs_with_zero_enrollment'] > 0) {
            $recommendations[] = "Found programs with zero enrollment. Review data import validation logic.";
        }
        
        if ($diagnosis['data_flow_analysis']['data_consistency_checks']['programs_with_invalid_percentage'] > 0) {
            $recommendations[] = "Found programs with invalid percentages. Improve percentage validation in import process.";
        }
        
        if (!empty($diagnosis['program_matching_analysis']['potential_matching_issues'])) {
            $recommendations[] = "Found similar program names that might cause matching issues. Consider improving program matching logic.";
        }
        
        if (isset($diagnosis['numerical_accuracy_analysis']['sum_verification']) && 
            !$diagnosis['numerical_accuracy_analysis']['sum_verification']['is_percentage_sum_valid']) {
            $recommendations[] = "Percentage sum deviates significantly from 100%. Review percentage calculation logic.";
        }
        
        if ($diagnosis['foreign_key_integrity']['orphaned_records']['enrollment_without_imported_file'] > 0 ||
            $diagnosis['foreign_key_integrity']['orphaned_records']['enrollment_without_program'] > 0 ||
            $diagnosis['foreign_key_integrity']['orphaned_records']['imported_file_without_upload_file'] > 0) {
            $recommendations[] = "Found orphaned records that violate referential integrity. Clean up database and review cascade deletion policies.";
        }
        
        $diagnosis['recommendations'] = $recommendations;
        
        // Return formatted response
        return response()->json($diagnosis, 200, [], JSON_PRETTY_PRINT);
        
    } catch (\Exception $e) {
        Log::error('Schema diagnosis failed: ' . $e->getMessage());
        return response()->json([
            'error' => 'Schema diagnosis failed: ' . $e->getMessage(),
            'trace' => $e->getTraceAsString()
        ], 500);
    }
});

Route::get('/schema-diagnosis-summary', function() {
    try {
        $summary = [
            'database_overview' => [
                'total_upload_files' => DB::table('upload_file_new')->count(),
                'total_imported_files' => DB::table('imported_file')->count(),
                'total_enrollment_records' => DB::table('enrollment')->count(),
                'total_programs' => DB::table('programs')->count(),
                'active_programs' => DB::table('programs')->where('IsActive', 1)->count()
            ],
            'recent_uploads' => DB::table('upload_file_new as uf')
                ->leftJoin('imported_file as if', 'uf.Id', '=', 'if.UploadFileId')
                ->select('uf.Id', 'uf.Filename', 'uf.CreatedOn', 'if.Id as imported_file_id', 'if.Status')
                ->orderBy('uf.CreatedOn', 'desc')
                ->limit(10)
                ->get(),
            'data_integrity_issues' => [
                'enrollment_without_programs' => DB::table('enrollment as e')
                    ->leftJoin('programs as p', 'e.ProgramId', '=', 'p.Id')
                    ->whereNull('p.Id')
                    ->count(),
                'imported_files_without_uploads' => DB::table('imported_file as if')
                    ->leftJoin('upload_file_new as uf', 'if.UploadFileId', '=', 'uf.Id')
                    ->whereNull('uf.Id')
                    ->count(),
                'zero_enrollment_programs' => DB::table('enrollment')
                    ->where('EnrollmentCount', 0)
                    ->count(),
                'invalid_percentage_programs' => DB::table('enrollment')
                    ->where(function($query) {
                        $query->where('EnrollmentPercentage', '<', 0)
                              ->orWhere('EnrollmentPercentage', '>', 100);
                    })
                    ->count()
            ]
        ];
        
        return response()->json($summary, 200, [], JSON_PRETTY_PRINT);
        
    } catch (\Exception $e) {
        return response()->json(['error' => $e->getMessage()], 500);
    }
});

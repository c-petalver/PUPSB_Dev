<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;
use PhpOffice\PhpSpreadsheet\IOFactory;

class DataValidationController extends Controller
{
    /**
     * Compare uploaded file data with original Excel file
     */
    public function compareFileData(Request $request, $upload_id)
    {
        try {
            // Get file details
            $file = DB::table('upload_file_new as uf')
                ->leftJoin('imported_file as if', 'uf.Id', '=', 'if.UploadFileId')
                ->leftJoin('template as t', 'if.TemplateId', '=', 't.Id')
                ->select(
                    'uf.Id as upload_id',
                    'uf.Filename as file_name',
                    'if.Id as imported_file_id',
                    't.Name as template_name'
                )
                ->where('uf.Id', $upload_id)
                ->first();

            if (!$file) {
                return response()->json(['error' => 'File not found'], 404);
            }

            // Get stored data based on template type
            $storedData = $this->getStoredData($file);
            
            // Try to read the original Excel file (if available)
            $originalData = $this->getOriginalExcelData($file);

            $comparison = [
                'file_info' => $file,
                'stored_data' => $storedData,
                'original_data' => $originalData,
                'discrepancies' => $this->findDiscrepancies($storedData, $originalData)
            ];

            return response()->json($comparison);

        } catch (\Exception $e) {
            Log::error('Data validation error: ' . $e->getMessage());
            return response()->json(['error' => 'Validation failed: ' . $e->getMessage()], 500);
        }
    }

    private function getStoredData($file)
    {
        $templateName = strtolower($file->template_name ?? '');
        
        if (str_contains($templateName, 'enrollment')) {
            return DB::table('enrollment as e')
                ->leftJoin('programs as p', 'e.ProgramId', '=', 'p.Id')
                ->select(
                    'p.Name as program_name',
                    'e.EnrollmentCount',
                    'e.EnrollmentPercentage'
                )
                ->where('e.ImportedFileId', $file->imported_file_id)
                ->orderBy('p.Name')
                ->get();
        } elseif (str_contains($templateName, 'graduation')) {
            return DB::table('graduate as g')
                ->leftJoin('programs as p', 'g.ProgramId', '=', 'p.Id')
                ->select(
                    'p.Name as program_name',
                    'g.MidYearCount',
                    'g.MidYearPercentage',
                    'g.EndYearCount',
                    'g.EndYearPercentage',
                    'g.TotalCount',
                    'g.TotalPercentage'
                )
                ->where('g.ImportedFileId', $file->imported_file_id)
                ->orderBy('p.Name')
                ->get();
        } elseif (str_contains($templateName, 'gender')) {
            return DB::table('gender as g')
                ->leftJoin('programs as p', 'g.ProgramId', '=', 'p.Id')
                ->select(
                    'p.Name as program_name',
                    'g.MaleCount',
                    'g.MalePercentage',
                    'g.FemaleCount',
                    'g.FemalePercentage'
                    // TotalCount and TotalPercentage removed - Gender now uses 4-column structure
                )
                ->where('g.ImportedFileId', $file->imported_file_id)
                ->orderBy('p.Name')
                ->get();
        }

        return collect();
    }

    private function getOriginalExcelData($file)
    {
        try {
            // Try to find the original file path if it was stored
            $filePath = storage_path('app/public/uploads/' . $file->file_name);
            
            if (!file_exists($filePath)) {
                // Look for files with similar names
                $uploadDir = storage_path('app/public/uploads/');
                if (is_dir($uploadDir)) {
                    $files = scandir($uploadDir);
                    $possibleFiles = array_filter($files, function($f) use ($file) {
                        return strpos($f, pathinfo($file->file_name, PATHINFO_FILENAME)) !== false;
                    });
                    
                    if (!empty($possibleFiles)) {
                        $filePath = $uploadDir . reset($possibleFiles);
                    }
                }
            }
            
            if (file_exists($filePath)) {
                $spreadsheet = \PhpOffice\PhpSpreadsheet\IOFactory::load($filePath);
                $worksheet = $spreadsheet->getActiveSheet();
                $rows = $worksheet->toArray();
                
                // Skip header row and process data
                $dataRows = array_slice($rows, 1);
                $excelData = [];
                
                foreach ($dataRows as $index => $row) {
                    if (empty(array_filter($row))) continue;
                    
                    $programName = trim($row[0] ?? '');
                    $enrollmentCount = $this->parseNumericValue($row[1] ?? 0);
                    $enrollmentPercentage = $this->parseNumericValue($row[2] ?? 0);
                    
                    if (!empty($programName)) {
                        $excelData[] = [
                            'row_number' => $index + 2, // +2 because of header and 0-indexing
                            'program_name' => $programName,
                            'enrollment_count' => $enrollmentCount,
                            'enrollment_percentage' => $enrollmentPercentage,
                            'raw_data' => $row
                        ];
                    }
                }
                
                return [
                    'file_found' => true,
                    'file_path' => $filePath,
                    'total_rows' => count($dataRows),
                    'parsed_rows' => count($excelData),
                    'data' => $excelData
                ];
            }
        } catch (\Exception $e) {
            Log::error('Error reading original Excel file: ' . $e->getMessage());
        }
        
        return [
            'file_found' => false,
            'message' => 'Original Excel file not found in storage',
            'recommendation' => 'Files are not preserved after upload. Consider implementing file storage.'
        ];
    }
    
    /**
     * Parse numeric values that might contain spaces, commas, or other formatting
     */
    private function parseNumericValue($value)
    {
        if (is_numeric($value)) {
            return (float) $value;
        }
        
        // Remove spaces, commas, and other non-numeric characters except decimal points
        $cleaned = preg_replace('/[^\d.]/', '', $value);
        
        return is_numeric($cleaned) ? (float) $cleaned : 0;
    }

    private function findDiscrepancies($storedData, $originalData)
    {
        $discrepancies = [];
        
        // If we have original Excel data, do detailed comparison
        if (isset($originalData['file_found']) && $originalData['file_found'] && isset($originalData['data'])) {
            $excelData = $originalData['data'];
            
            // Create lookup arrays for easier comparison
            $excelLookup = [];
            foreach ($excelData as $row) {
                $cleanName = strtolower(trim($row['program_name']));
                $excelLookup[$cleanName] = $row;
            }
            
            $storedLookup = [];
            foreach ($storedData as $record) {
                $cleanName = strtolower(trim($record->program_name ?? ''));
                $storedLookup[$cleanName] = $record;
            }
            
            // Check each Excel row against stored data
            foreach ($excelData as $excelRow) {
                $excelProgramClean = strtolower(trim($excelRow['program_name']));
                $issues = [];
                
                // Try to find matching stored record
                $matchedStored = null;
                foreach ($storedLookup as $storedName => $storedRecord) {
                    // Try exact match first
                    if ($storedName === $excelProgramClean) {
                        $matchedStored = $storedRecord;
                        break;
                    }
                    // Try partial match
                    if (str_contains($storedName, $excelProgramClean) || str_contains($excelProgramClean, $storedName)) {
                        $matchedStored = $storedRecord;
                        break;
                    }
                }
                
                if (!$matchedStored) {
                    $issues[] = "Program '{$excelRow['program_name']}' from Excel not found in stored data";
                } else {
                    // Compare values
                    $excelCount = $excelRow['enrollment_count'];
                    $storedCount = $matchedStored->EnrollmentCount ?? 0;
                    
                    if ($excelCount != $storedCount) {
                        $issues[] = "Enrollment count mismatch - Excel: {$excelCount}, Stored: {$storedCount}";
                    }
                    
                    $excelPercent = $excelRow['enrollment_percentage'];
                    $storedPercent = $matchedStored->EnrollmentPercentage ?? 0;
                    
                    if (abs($excelPercent - $storedPercent) > 0.01) {
                        $issues[] = "Percentage mismatch - Excel: {$excelPercent}%, Stored: {$storedPercent}%";
                    }
                }
                
                if (!empty($issues)) {
                    $discrepancies[] = [
                        'row' => $excelRow['row_number'],
                        'program' => $excelRow['program_name'],
                        'issues' => $issues,
                        'excel_data' => $excelRow,
                        'stored_data' => $matchedStored
                    ];
                }
            }
            
            // Check for stored records not in Excel
            foreach ($storedData as $index => $storedRecord) {
                $storedProgramClean = strtolower(trim($storedRecord->program_name ?? ''));
                $foundInExcel = false;
                
                foreach ($excelLookup as $excelName => $excelRow) {
                    if ($excelName === $storedProgramClean || 
                        str_contains($excelName, $storedProgramClean) || 
                        str_contains($storedProgramClean, $excelName)) {
                        $foundInExcel = true;
                        break;
                    }
                }
                
                if (!$foundInExcel) {
                    $discrepancies[] = [
                        'row' => 'N/A',
                        'program' => $storedRecord->program_name,
                        'issues' => ["Program exists in stored data but not found in Excel file"],
                        'excel_data' => null,
                        'stored_data' => $storedRecord
                    ];
                }
            }
            
        } else {
            // Fallback to basic validation when original file is not available
            foreach ($storedData as $index => $record) {
                $issues = [];
                
                // Check for potential data conversion issues
                if (isset($record->EnrollmentCount) && $record->EnrollmentCount == 0) {
                    $issues[] = 'Zero enrollment count - possible data parsing issue';
                }
                
                if (isset($record->EnrollmentPercentage) && $record->EnrollmentPercentage > 100) {
                    $issues[] = 'Percentage over 100% - possible data format issue';
                }
                
                // Check for program name matching issues
                if (empty($record->program_name) || $record->program_name === 'Unknown Program') {
                    $issues[] = 'Program not found or name mismatch';
                }
                
                if (!empty($issues)) {
                    $discrepancies[] = [
                        'row' => $index + 1,
                        'program' => $record->program_name,
                        'issues' => $issues,
                        'data' => $record
                    ];
                }
            }
        }
        
        return $discrepancies;
    }

    /**
     * Preview raw Excel data without processing
     */
    public function previewRawExcel(Request $request)
    {
        try {
            $request->validate([
                'excel_file' => 'required|file|mimes:xlsx,xls,csv'
            ]);

            $file = $request->file('excel_file');
            $spreadsheet = IOFactory::load($file->getPathname());
            $worksheet = $spreadsheet->getActiveSheet();
            $rows = $worksheet->toArray();

            // Get first 20 rows for preview
            $previewRows = array_slice($rows, 0, 20);
            
            // Analyze the structure
            $analysis = [
                'total_rows' => count($rows),
                'columns_count' => !empty($rows) ? count($rows[0]) : 0,
                'sample_rows' => $previewRows,
                'headers' => $rows[0] ?? [],
                'data_types' => $this->analyzeDataTypes($rows)
            ];

            return response()->json($analysis);

        } catch (\Exception $e) {
            Log::error('Raw Excel preview error: ' . $e->getMessage());
            return response()->json(['error' => 'Preview failed: ' . $e->getMessage()], 500);
        }
    }

    private function analyzeDataTypes($rows)
    {
        if (count($rows) < 2) return [];
        
        $headers = $rows[0];
        $dataTypes = [];
        
        foreach ($headers as $index => $header) {
            $columnData = array_slice(array_column($rows, $index), 1, 10); // Skip header, take 10 samples
            $dataTypes[$header] = $this->detectDataType($columnData);
        }
        
        return $dataTypes;
    }

    private function detectDataType($values)
    {
        $numeric = 0;
        $text = 0;
        $percentage = 0;
        
        foreach ($values as $value) {
            if (is_numeric($value)) {
                $numeric++;
                if (strpos($value, '%') !== false || ($value > 0 && $value <= 100)) {
                    $percentage++;
                }
            } else {
                $text++;
            }
        }
        
        if ($percentage > $numeric / 2) return 'percentage';
        if ($numeric > $text) return 'numeric';
        return 'text';
    }

    /**
     * Generate data accuracy report
     */
    public function generateAccuracyReport(Request $request)
    {
        try {
            $report = [
                'summary' => $this->getDataSummary(),
                'program_matching' => $this->analyzeProgramMatching(),
                'data_integrity' => $this->checkDataIntegrity(),
                'recommendations' => $this->getRecommendations()
            ];

            return response()->json($report);

        } catch (\Exception $e) {
            Log::error('Accuracy report error: ' . $e->getMessage());
            return response()->json(['error' => 'Report generation failed: ' . $e->getMessage()], 500);
        }
    }

    private function getDataSummary()
    {
        return [
            'total_uploads' => DB::table('upload_file_new')->count(),
            'total_enrollment_records' => DB::table('enrollment')->count(),
            'total_graduation_records' => DB::table('graduate')->count(),
            'total_gender_records' => DB::table('gender')->count(),
            'programs_with_data' => DB::table('programs')->whereExists(function($query) {
                $query->select(DB::raw(1))
                      ->from('enrollment')
                      ->whereRaw('enrollment.ProgramId = programs.Id');
            })->count()
        ];
    }

    private function analyzeProgramMatching()
    {
        // Find potential program matching issues
        $unmatchedPrograms = DB::table('enrollment')
            ->leftJoin('programs', 'enrollment.ProgramId', '=', 'programs.Id')
            ->whereNull('programs.Id')
            ->count();

        return [
            'unmatched_records' => $unmatchedPrograms,
            'total_programs' => DB::table('programs')->count(),
            'programs_with_enrollment' => DB::table('enrollment')
                ->distinct('ProgramId')
                ->count()
        ];
    }

    private function checkDataIntegrity()
    {
        $issues = [];

        // Check for zero values
        $zeroEnrollments = DB::table('enrollment')
            ->where('EnrollmentCount', 0)
            ->count();

        if ($zeroEnrollments > 0) {
            $issues[] = "Found {$zeroEnrollments} enrollment records with zero count";
        }

        // Check for percentage anomalies
        $highPercentages = DB::table('enrollment')
            ->where('EnrollmentPercentage', '>', 100)
            ->count();

        if ($highPercentages > 0) {
            $issues[] = "Found {$highPercentages} enrollment records with percentage > 100%";
        }

        return $issues;
    }

    private function getRecommendations()
    {
        return [
            'data_validation' => 'Implement stronger data validation during upload',
            'program_matching' => 'Improve program name matching algorithms',
            'preview_feature' => 'Add data preview before final import',
            'error_logging' => 'Enhanced error logging for data discrepancies',
            'file_preservation' => 'Store original files for comparison and re-processing'
        ];
    }

    /**
     * Debug program matching issues
     */
    public function debugProgramMatching(Request $request, $upload_id)
    {
        try {
            // Get file details
            $file = DB::table('upload_file_new as uf')
                ->leftJoin('imported_file as if', 'uf.Id', '=', 'if.UploadFileId')
                ->leftJoin('template as t', 'if.TemplateId', '=', 't.Id')
                ->select('uf.*', 'if.Id as imported_file_id', 't.Name as template_name')
                ->where('uf.Id', $upload_id)
                ->first();

            if (!$file) {
                return response()->json(['error' => 'File not found'], 404);
            }

            // Get all programs in database
            $allPrograms = DB::table('programs')->select('Id', 'Name')->orderBy('Name')->get();
            
            // Get original Excel data
            $originalData = $this->getOriginalExcelData($file);
            
            // Get stored enrollment data for this specific file
            $storedData = DB::table('enrollment as e')
                ->leftJoin('programs as p', 'e.ProgramId', '=', 'p.Id')
                ->select('p.Name as program_name', 'e.EnrollmentCount', 'e.EnrollmentPercentage', 'e.ProgramId', 'e.ImportedFileId')
                ->where('e.ImportedFileId', $file->imported_file_id)
                ->orderBy('p.Name')
                ->get();
            
            $debug = [
                'file_info' => $file,
                'imported_file_id' => $file->imported_file_id,
                'programs_in_database' => $allPrograms->count(),
                'stored_records_count' => $storedData->count(),
                'stored_records' => $storedData,
                'excel_data' => $originalData,
                'data_comparison' => [],
                'program_matching_analysis' => []
            ];
            
            if (isset($originalData['file_found']) && $originalData['file_found']) {
                // Compare Excel vs Stored data row by row
                foreach ($originalData['data'] as $excelRow) {
                    $excelProgram = $excelRow['program_name'];
                    
                    // Find the stored record for this program
                    $matchedStored = null;
                    foreach ($storedData as $stored) {
                        if (strtolower(trim($stored->program_name)) === strtolower(trim($excelProgram))) {
                            $matchedStored = $stored;
                            break;
                        }
                    }
                    
                    $debug['data_comparison'][] = [
                        'excel_program' => $excelProgram,
                        'excel_count' => $excelRow['enrollment_count'],
                        'excel_percentage' => $excelRow['enrollment_percentage'],
                        'stored_program' => $matchedStored ? $matchedStored->program_name : 'NOT FOUND',
                        'stored_count' => $matchedStored ? $matchedStored->EnrollmentCount : 'N/A',
                        'stored_percentage' => $matchedStored ? $matchedStored->EnrollmentPercentage : 'N/A',
                        'count_difference' => $matchedStored ? ($excelRow['enrollment_count'] - $matchedStored->EnrollmentCount) : 'N/A',
                        'percentage_difference' => $matchedStored ? ($excelRow['enrollment_percentage'] - $matchedStored->EnrollmentPercentage) : 'N/A'
                    ];
                    
                    // Program matching analysis
                    $matches = [];
                    foreach ($allPrograms as $dbProgram) {
                        $similarity = similar_text(strtolower($excelProgram), strtolower($dbProgram->Name), $percent);
                        if ($percent > 70) {
                            $matches[] = [
                                'db_program' => $dbProgram->Name,
                                'db_id' => $dbProgram->Id,
                                'similarity_percent' => round($percent, 2)
                            ];
                        }
                    }
                    
                    usort($matches, function($a, $b) {
                        return $b['similarity_percent'] <=> $a['similarity_percent'];
                    });
                    
                    $debug['program_matching_analysis'][] = [
                        'excel_program' => $excelProgram,
                        'excel_row' => $excelRow['row_number'],
                        'potential_matches' => $matches,
                        'best_match' => $matches[0] ?? null,
                        'has_exact_match' => !empty($matches) && $matches[0]['similarity_percent'] == 100
                    ];
                }
                
                // Check for any records in stored data that weren't in Excel
                foreach ($storedData as $stored) {
                    $foundInExcel = false;
                    foreach ($originalData['data'] as $excelRow) {
                        if (strtolower(trim($stored->program_name)) === strtolower(trim($excelRow['program_name']))) {
                            $foundInExcel = true;
                            break;
                        }
                    }
                    
                    if (!$foundInExcel) {
                        $debug['data_comparison'][] = [
                            'excel_program' => 'NOT IN EXCEL',
                            'excel_count' => 'N/A',
                            'excel_percentage' => 'N/A',
                            'stored_program' => $stored->program_name,
                            'stored_count' => $stored->EnrollmentCount,
                            'stored_percentage' => $stored->EnrollmentPercentage,
                            'count_difference' => 'EXTRA RECORD',
                            'percentage_difference' => 'EXTRA RECORD'
                        ];
                    }
                }
            }
            
            return response()->json($debug);

        } catch (\Exception $e) {
            Log::error('Debug program matching error: ' . $e->getMessage());
            return response()->json(['error' => 'Debug failed: ' . $e->getMessage()], 500);
        }
    }

    /**
     * Detailed file analysis - trace the complete upload process
     */
    public function analyzeFileProcessing(Request $request, $upload_id)
    {
        try {
            $analysis = [
                'upload_file_record' => DB::table('upload_file_new')->where('Id', $upload_id)->first(),
                'imported_file_record' => DB::table('imported_file')->where('UploadFileId', $upload_id)->first(),
                'enrollment_records' => [],
                'file_processing_history' => [],
                'potential_issues' => [],
                'data_contamination_analysis' => []
            ];
            
            // Get imported file record
            $importedFile = $analysis['imported_file_record'];
            
            if ($importedFile) {
                // Get all enrollment records for this imported file
                $analysis['enrollment_records'] = DB::table('enrollment as e')
                    ->leftJoin('programs as p', 'e.ProgramId', '=', 'p.Id')
                    ->select('e.*', 'p.Name as program_name')
                    ->where('e.ImportedFileId', $importedFile->Id)
                    ->get();
                
                // Detailed contamination analysis
                $analysis['data_contamination_analysis'] = $this->analyzeDataContamination($importedFile->Id);
                
                // Check if there are multiple files with similar data
                $similarFiles = DB::table('enrollment as e1')
                    ->join('enrollment as e2', function($join) use ($importedFile) {
                        $join->on('e1.ProgramId', '=', 'e2.ProgramId')
                             ->where('e2.ImportedFileId', '!=', $importedFile->Id);
                    })
                    ->where('e1.ImportedFileId', $importedFile->Id)
                    ->select('e2.ImportedFileId', DB::raw('COUNT(*) as matching_programs'))
                    ->groupBy('e2.ImportedFileId')
                    ->orderBy('matching_programs', 'desc')
                    ->get();
                
                $analysis['similar_imports'] = $similarFiles;
                
                // Get details about similar imports
                $analysis['similar_imports_details'] = [];
                foreach ($similarFiles as $similar) {
                    $importDetails = DB::table('imported_file as if')
                        ->leftJoin('upload_file_new as uf', 'if.UploadFileId', '=', 'uf.Id')
                        ->select('if.Id', 'if.UploadFileId', 'uf.Filename', 'uf.UploadDate', 'uf.Status')
                        ->where('if.Id', $similar->ImportedFileId)
                        ->first();
                    
                    if ($importDetails) {
                        $analysis['similar_imports_details'][] = [
                            'imported_file_id' => $similar->ImportedFileId,
                            'upload_file_id' => $importDetails->UploadFileId,
                            'filename' => $importDetails->Filename,
                            'upload_date' => $importDetails->UploadDate,
                            'status' => $importDetails->Status,
                            'matching_programs' => $similar->matching_programs
                        ];
                    }
                }
                
                // Check for data integrity issues
                if (count($analysis['enrollment_records']) == 0) {
                    $analysis['potential_issues'][] = 'No enrollment records found for this import';
                }
                
                // Check for unusual data patterns
                foreach ($analysis['enrollment_records'] as $record) {
                    if ($record->EnrollmentCount == 0) {
                        $analysis['potential_issues'][] = "Zero enrollment count for {$record->program_name}";
                    }
                    if ($record->EnrollmentPercentage < 0.5) {
                        $analysis['potential_issues'][] = "Unusually low percentage ({$record->EnrollmentPercentage}%) for {$record->program_name}";
                    }
                }
                
                // Check for duplicate program enrollments across different imports
                $duplicatePrograms = DB::select("
                    SELECT p.Name as program_name, COUNT(DISTINCT e.ImportedFileId) as import_count, 
                           GROUP_CONCAT(DISTINCT e.ImportedFileId) as import_files,
                           SUM(e.EnrollmentCount) as total_count
                    FROM enrollment e 
                    LEFT JOIN programs p ON e.ProgramId = p.Id 
                    WHERE e.ProgramId IN (
                        SELECT DISTINCT ProgramId FROM enrollment WHERE ImportedFileId = ?
                    )
                    GROUP BY e.ProgramId, p.Name 
                    HAVING import_count > 1
                    ORDER BY import_count DESC
                ", [$importedFile->Id]);
                
                $analysis['duplicate_programs'] = $duplicatePrograms;
                
                if (!empty($duplicatePrograms)) {
                    $analysis['potential_issues'][] = 'Program data exists in multiple import files - possible data contamination';
                }
            }
            
            return response()->json($analysis);
            
        } catch (\Exception $e) {
            Log::error('File analysis error: ' . $e->getMessage());
            return response()->json(['error' => 'Analysis failed: ' . $e->getMessage()], 500);
        }
    }
    
    /**
     * Analyze data contamination between imports
     */
    private function analyzeDataContamination($importedFileId)
    {
        // Get programs in current import
        $currentPrograms = DB::table('enrollment')
            ->where('ImportedFileId', $importedFileId)
            ->pluck('ProgramId')
            ->toArray();
        
        if (empty($currentPrograms)) {
            return ['message' => 'No programs found in current import'];
        }
        
        // Find all other imports that have the same programs
        $contaminationData = DB::select("
            SELECT 
                e.ImportedFileId,
                COUNT(e.ProgramId) as shared_programs,
                GROUP_CONCAT(p.Name) as program_names,
                AVG(e.EnrollmentCount) as avg_enrollment,
                SUM(e.EnrollmentCount) as total_enrollment
            FROM enrollment e
            LEFT JOIN programs p ON e.ProgramId = p.Id
            WHERE e.ProgramId IN (" . implode(',', $currentPrograms) . ")
              AND e.ImportedFileId != ?
            GROUP BY e.ImportedFileId
            ORDER BY shared_programs DESC
        ", [$importedFileId]);
        
        // Get file details for contaminating imports
        $contaminationAnalysis = [];
        foreach ($contaminationData as $contamination) {
            $fileDetails = DB::table('imported_file as if')
                ->leftJoin('upload_file_new as uf', 'if.UploadFileId', '=', 'uf.Id')
                ->select('uf.Filename', 'uf.UploadDate', 'if.CreatedDate')
                ->where('if.Id', $contamination->ImportedFileId)
                ->first();
            
            $contaminationAnalysis[] = [
                'imported_file_id' => $contamination->ImportedFileId,
                'filename' => $fileDetails->Filename ?? 'Unknown',
                'upload_date' => $fileDetails->UploadDate ?? 'Unknown',
                'shared_programs' => $contamination->shared_programs,
                'total_enrollment' => $contamination->total_enrollment,
                'avg_enrollment' => round($contamination->avg_enrollment, 2),
                'program_names' => explode(',', $contamination->program_names)
            ];
        }
        
        return [
            'current_import_programs' => count($currentPrograms),
            'contaminating_imports' => $contaminationAnalysis,
            'contamination_severity' => $this->assessContaminationSeverity($contaminationAnalysis)
        ];
    }
    
    /**
     * Assess the severity of data contamination
     */
    private function assessContaminationSeverity($contaminationAnalysis)
    {
        if (empty($contaminationAnalysis)) {
            return 'NONE';
        }
        
        $maxSharedPrograms = max(array_column($contaminationAnalysis, 'shared_programs'));
        $contaminatingCount = count($contaminationAnalysis);
        
        if ($maxSharedPrograms >= 8 && $contaminatingCount >= 3) {
            return 'SEVERE - High program overlap across multiple imports';
        } elseif ($maxSharedPrograms >= 5 || $contaminatingCount >= 2) {
            return 'MODERATE - Some program overlap detected';
        } else {
            return 'MINOR - Limited overlap detected';
        }
    }
    
    /**
     * Clean and isolate data for specific import
     */
    public function isolateImportData(Request $request, $upload_id)
    {
        try {
            // Get the import file ID
            $file = DB::table('upload_file_new as uf')
                ->leftJoin('imported_file as if', 'uf.Id', '=', 'if.UploadFileId')
                ->select('if.Id as imported_file_id', 'uf.Filename')
                ->where('uf.Id', $upload_id)
                ->first();
            
            if (!$file || !$file->imported_file_id) {
                return response()->json(['error' => 'Import file not found'], 404);
            }
            
            // Get ONLY the records for this specific import
            $isolatedData = DB::table('enrollment as e')
                ->leftJoin('programs as p', 'e.ProgramId', '=', 'p.Id')
                ->select('p.Name as program_name', 'e.EnrollmentCount', 'e.EnrollmentPercentage', 'e.ImportedFileId')
                ->where('e.ImportedFileId', $file->imported_file_id)
                ->orderBy('p.Name')
                ->get();
            
            // Check for enrollment records without this specific ImportedFileId
            $orphanedRecords = DB::table('enrollment as e')
                ->leftJoin('programs as p', 'e.ProgramId', '=', 'p.Id')
                ->select('p.Name as program_name', 'e.EnrollmentCount', 'e.EnrollmentPercentage', 'e.ImportedFileId')
                ->where('e.ImportedFileId', '!=', $file->imported_file_id)
                ->whereIn('e.ProgramId', function($query) use ($file) {
                    $query->select('ProgramId')
                          ->from('enrollment')
                          ->where('ImportedFileId', $file->imported_file_id);
                })
                ->get();
            
            $result = [
                'file_info' => $file,
                'isolated_data' => $isolatedData,
                'isolated_count' => $isolatedData->count(),
                'total_enrollment' => $isolatedData->sum('EnrollmentCount'),
                'orphaned_records' => $orphanedRecords,
                'orphaned_count' => $orphanedRecords->count(),
                'contamination_summary' => [
                    'clean_records' => $isolatedData->count(),
                    'contaminated_records' => $orphanedRecords->count(),
                    'recommendation' => $orphanedRecords->count() > 0 ? 
                        'Data contamination detected. Consider cleaning orphaned records.' : 
                        'Data appears clean for this import.'
                ]
            ];
            
            return response()->json($result);
            
        } catch (\Exception $e) {
            Log::error('Data isolation error: ' . $e->getMessage());
            return response()->json(['error' => 'Isolation failed: ' . $e->getMessage()], 500);
        }
    }

    /**
     * Fix data contamination issues - remove orphaned records and ensure proper isolation
     */
    public function fixDataContamination(Request $request, $upload_id)
    {
        try {
            // Get the import file ID
            $file = DB::table('upload_file_new as uf')
                ->leftJoin('imported_file as if', 'uf.Id', '=', 'if.UploadFileId')
                ->select('if.Id as imported_file_id', 'uf.Filename')
                ->where('uf.Id', $upload_id)
                ->first();
            
            if (!$file || !$file->imported_file_id) {
                return response()->json(['error' => 'Import file not found'], 404);
            }

            $fixResults = [
                'file_info' => $file,
                'actions_taken' => [],
                'before_counts' => [],
                'after_counts' => [],
                'success' => true
            ];

            // Count records before cleanup
            $fixResults['before_counts'] = [
                'total_enrollment_records' => DB::table('enrollment')->count(),
                'records_for_this_import' => DB::table('enrollment')->where('ImportedFileId', $file->imported_file_id)->count(),
                'duplicate_program_records' => DB::select("
                    SELECT COUNT(*) as count FROM (
                        SELECT ProgramId, COUNT(*) as cnt 
                        FROM enrollment 
                        WHERE ProgramId IN (SELECT DISTINCT ProgramId FROM enrollment WHERE ImportedFileId = ?)
                        GROUP BY ProgramId 
                        HAVING cnt > 1
                    ) duplicates
                ", [$file->imported_file_id])[0]->count
            ];

            // Find and remove orphaned/duplicate records
            $duplicatePrograms = DB::select("
                SELECT e.Id, e.ProgramId, e.ImportedFileId, p.Name as program_name
                FROM enrollment e
                LEFT JOIN programs p ON e.ProgramId = p.Id
                WHERE e.ProgramId IN (
                    SELECT DISTINCT ProgramId FROM enrollment WHERE ImportedFileId = ?
                ) AND e.ImportedFileId != ?
                ORDER BY e.ProgramId, e.ImportedFileId
            ", [$file->imported_file_id, $file->imported_file_id]);

            if (!empty($duplicatePrograms)) {
                $duplicateIds = array_column($duplicatePrograms, 'Id');
                $deletedCount = DB::table('enrollment')->whereIn('Id', $duplicateIds)->delete();
                
                $fixResults['actions_taken'][] = "Removed {$deletedCount} duplicate/orphaned enrollment records";
                $fixResults['actions_taken'][] = "Programs cleaned: " . count(array_unique(array_column($duplicatePrograms, 'program_name')));
                
                // Log the cleanup action with simplified logging
                try {
                    \App\Models\CentralizedAuditLog::logEvent(
                        'enrollment',
                        'BULK_DELETE',
                        "Data contamination cleanup - removed {$deletedCount} orphaned records for upload {$upload_id}",
                        null,
                        ['upload_id' => $upload_id, 'deleted_count' => $deletedCount, 'import_file_id' => $file->imported_file_id]
                    );
                } catch (\Exception $auditError) {
                    Log::warning('Audit logging failed during data cleanup', [
                        'error' => $auditError->getMessage(),
                        'upload_id' => $upload_id,
                        'deleted_count' => $deletedCount
                    ]);
                }
            } else {
                $fixResults['actions_taken'][] = "No duplicate/orphaned records found - data is already clean";
            }

            // Count records after cleanup
            $fixResults['after_counts'] = [
                'total_enrollment_records' => DB::table('enrollment')->count(),
                'records_for_this_import' => DB::table('enrollment')->where('ImportedFileId', $file->imported_file_id)->count(),
                'duplicate_program_records' => DB::select("
                    SELECT COUNT(*) as count FROM (
                        SELECT ProgramId, COUNT(*) as cnt 
                        FROM enrollment 
                        WHERE ProgramId IN (SELECT DISTINCT ProgramId FROM enrollment WHERE ImportedFileId = ?)
                        GROUP BY ProgramId 
                        HAVING cnt > 1
                    ) duplicates
                ", [$file->imported_file_id])[0]->count
            ];

            // Calculate improvement
            $recordsRemoved = $fixResults['before_counts']['total_enrollment_records'] - $fixResults['after_counts']['total_enrollment_records'];
            $duplicatesRemoved = $fixResults['before_counts']['duplicate_program_records'] - $fixResults['after_counts']['duplicate_program_records'];

            $fixResults['summary'] = [
                'total_records_removed' => $recordsRemoved,
                'duplicate_programs_fixed' => $duplicatesRemoved,
                'data_integrity_improved' => $recordsRemoved > 0 || $duplicatesRemoved > 0
            ];

            return response()->json($fixResults);

        } catch (\Exception $e) {
            Log::error('Data contamination fix error: ' . $e->getMessage());
            return response()->json(['error' => 'Fix failed: ' . $e->getMessage(), 'success' => false], 500);
        }
    }
}

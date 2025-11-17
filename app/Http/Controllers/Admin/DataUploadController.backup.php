<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Services\DataImportService;
use App\Services\DataAccuracyService;
use App\Services\DynamicProgramMatchingService;
use App\Models\ImportedFile;
use App\Models\UploadFileNew;
use App\Models\Enrollment;
use App\Models\Graduate;
use App\Models\Gender;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Validator;
use Illuminate\Support\Facades\Auth;
use Maatwebsite\Excel\Facades\Excel;
use PhpOffice\PhpSpreadsheet\IOFactory;

class DataUploadController extends Controller
{
    protected $dataImportService;
    protected $dataAccuracyService;
    protected $dynamicProgramMatching;

    public function __construct(
        DataImportService $dataImportService, 
        DataAccuracyService $dataAccuracyService,
        DynamicProgramMatchingService $dynamicProgramMatching
    ) {
        $this->dataImportService = $dataImportService;
        $this->dataAccuracyService = $dataAccuracyService;
        $this->dynamicProgramMatching = $dynamicProgramMatching;
    }

    public function showUploadForm()
    {
        $campuses = \App\Models\Campus::all();
        $schoolYears = \App\Models\SchoolYear::all();
        $semesters = DB::table('dimsemester')
            ->select('semester_id', 'semester_type')
            ->get();
        $templates = DB::table('template')
            ->where('IsActive', true)
            ->select('Id', 'Name', 'Description')
            ->orderBy('Name')
            ->get();

        return view('admin.statistics-management', compact(
            'campuses',
            'schoolYears',
            'semesters',
            'templates'
        ));
    }

    public function processUpload(Request $request)
    {
        // FIRST - Log that we hit this controller method
        Log::info('=== UPLOAD CONTROLLER HIT ===', [
            'timestamp' => now(),
            'method' => $request->method(),
            'url' => $request->url()
        ]);

        // Log the data import attempt
        \App\Models\CentralizedAuditLog::logEvent(
            'upload_file_new',
            'CREATE',
            null,
            [
                'file_name' => $request->hasFile('excel_file') ? $request->file('excel_file')->getClientOriginalName() : 'No file',
                'template_id' => $request->template_id,
                'campus_id' => $request->campus_id,
                'school_year_id' => $request->school_year_id,
                'attempt_time' => now()->toDateTimeString()
            ],
            Auth::guard('admin')->id(),
            null,
            'Admin attempted to upload data file: ' . ($request->hasFile('excel_file') ? $request->file('excel_file')->getClientOriginalName() : 'Unknown file')
        );

        // Log all request data for debugging
        Log::info('Form submission data:', [
            'all_data' => $request->all(),
            'has_file' => $request->hasFile('excel_file'),
            'auth_admin_id' => Auth::guard('admin')->id(),
            'auth_user_id' => Auth::id()
        ]);

        try {
            $validator = Validator::make($request->all(), [
                'excel_file' => 'required|file|mimes:xlsx,xls,csv|max:10240', // max 10MB
                'template_id' => 'required|exists:template,Id',
                'campus_id' => 'required|exists:campuses,campus_id',
                'school_year_id' => 'required|exists:school_years,school_year_id',
                'semester_id' => 'required|exists:dimsemester,semester_id'
            ]);

            if ($validator->fails()) {
                Log::error('Upload validation failed', ['errors' => $validator->errors()]);
                if ($request->ajax()) {
                    return response()->json([
                        'success' => false,
                        'message' => 'Validation failed',
                        'errors' => $validator->errors()
                    ], 422);
                }
                return redirect()->back()->withErrors($validator)->withInput();
            }

            $file = $request->file('excel_file');
            Log::info('File details:', [
                'original_name' => $file->getClientOriginalName(),
                'mime_type' => $file->getMimeType(),
                'size' => $file->getSize(),
                'path' => $file->getPathname()
            ]);
            $data = $request->only([
                'template_id',
                'campus_id',
                'school_year_id',
                'semester_id'
            ]);

            Log::info('Upload data:', [
                'form_data' => $data,
                'selected_template' => $request->input('template_id')
            ]);

            Log::info('About to call processNewUpload', [
                'file_info' => [
                    'name' => $file->getClientOriginalName(),
                    'size' => $file->getSize(),
                    'type' => $file->getClientMimeType()
                ],
                'data_info' => $data
            ]);

            // Process the file using new table structure
            $result = $this->processNewUpload($file, $data);

            Log::info('processNewUpload returned', ['result' => $result]);

            if ($result['success']) {
                if ($request->ajax()) {
                    return response()->json([
                        'success' => true,
                        'message' => $result['message']
                    ]);
                }
                return redirect()->back()->with('success', $result['message']);
            } else {
                if ($request->ajax()) {
                    return response()->json([
                        'success' => false,
                        'message' => $result['message']
                    ], 400);
                }
                return redirect()->back()->with('error', $result['message'])->withInput();
            }
        } catch (\Exception $e) {
            Log::error('Data upload error: ' . $e->getMessage(), [
                'file' => $e->getFile(),
                'line' => $e->getLine(),
                'trace' => $e->getTraceAsString()
            ]);
            
                $errorMessage = $e->getMessage();
                if ($request->ajax()) {
                    return response()->json([
                        'success' => false,
                        'message' => $errorMessage,
                        'error' => $errorMessage,
                        'debug' => [
                            'file' => $e->getFile(),
                            'line' => $e->getLine()
                        ]
                    ], 500);
                }
                return redirect()->back()
                    ->with('error', $errorMessage)
                    ->withInput();
        }
    }

    public function previewExcel(Request $request)
    {
        try {
            Log::info('Preview request received', ['data' => $request->all()]);

            $validator = Validator::make($request->all(), [
                'excel_file' => 'required|file|mimes:xlsx,xls,csv',
                'template_id' => 'required|exists:template,Id',
                'campus_id' => 'required',
                'school_year_id' => 'required',
                'semester_id' => 'required',
            ]);

            if ($validator->fails()) {
                Log::error('Preview validation failed', ['errors' => $validator->errors()]);
                return response()->json([
                    'success' => false,
                    'message' => 'Validation failed: ' . $validator->errors()->first()
                ], 422);
            }

            $file = $request->file('excel_file');
            Log::info('File received', [
                'original_name' => $file->getClientOriginalName(),
                'mime_type' => $file->getMimeType(),
                'size' => $file->getSize()
            ]);
            
            // Use the import service to get a preview
            $preview = $this->dataImportService->previewExcelFile($file, [
                'template_id' => $request->template_id,
                'campus_id' => $request->campus_id,
                'school_year_id' => $request->school_year_id,
                'semester_id' => $request->semester_id,
            ]);

            return response()->json([
                'success' => true,
                'preview' => $preview
            ]);

        } catch (\Exception $e) {
            Log::error('Excel preview failed', [
                'error' => $e->getMessage(),
                'trace' => $e->getTraceAsString()
            ]);

            return response()->json([
                'success' => false,
                'message' => 'Failed to preview file: ' . $e->getMessage()
            ], 500);
        }
    }

    /**
     * Process file upload with new database schema
     */
    private function processNewUpload($file, $data)
    {
        Log::info('processNewUpload method called', [
            'file_provided' => !is_null($file),
            'data_provided' => !is_null($data),
            'data_content' => $data
        ]);

        try {
            DB::beginTransaction();

            $adminId = Auth::guard('admin')->id();
            if (!$adminId) {
                Log::warning('No admin ID found, using default value 1');
                $adminId = 1;
            }

            Log::info('About to create UploadFileNew record', [
                'filename' => $file->getClientOriginalName(),
                'filesize' => $file->getSize(),
                'filetype' => $file->getClientMimeType(),
                'created_by' => $adminId,
                'created_on' => now(),
                'model_fillable' => (new UploadFileNew())->getFillable()
            ]);

            $createData = [
                'Filename' => $file->getClientOriginalName(),
                'Filesize' => $file->getSize(),
                'FileType' => $file->getClientMimeType(),
                'CreatedBy' => $adminId,
                'CreatedOn' => now()
            ];

            Log::info('Create data array:', ['data' => $createData]);

            // 1. Store the uploaded file in upload_file_new table
            $uploadFile = UploadFileNew::create($createData);

            // 2. Create imported_file record with proper UploadFileId relationship
            $importedFile = ImportedFile::create([
                'UploadFileId' => $uploadFile->Id,
                'TemplateId' => $data['template_id'],
                'SchoolYearId' => $data['school_year_id'],
                'CampusId' => $data['campus_id'],
                'SemesterId' => $data['semester_id'],
                'isShow' => 1
            ]);

            // 3. Store the file
            $path = $file->store('uploads', 'public');

            // 4. Process Excel file and store data based on template type
            $processResult = $this->processExcelData($file, $importedFile->Id, $data['template_id']);

            // 5. (No status update needed, handled by isShow only)

            // Log successful data import
            \App\Models\CentralizedAuditLog::logEvent(
                'imported_file',
                'CREATE',
                null,
                [
                    'upload_file_id' => $uploadFile->Id,
                    'imported_file_id' => $importedFile->id,
                    'file_name' => $file->getClientOriginalName(),
                    'records_created' => $processResult['records_created'] ?? 0,
                    'template_id' => $data['template_id'],
                    'campus_id' => $data['campus_id'],
                    'school_year_id' => $data['school_year_id'],
                    'completion_time' => now()->toDateTimeString()
                ],
                Auth::guard('admin')->id(),
                $uploadFile->Id,
                "Successfully imported data file: {$file->getClientOriginalName()} with " . ($processResult['records_created'] ?? 0) . " records"
            );

            DB::commit();

            return [
                'success' => true,
                'message' => 'File uploaded and processed successfully!',
                'imported_file_id' => $importedFile->id
            ];

        } catch (\Exception $e) {
            DB::rollBack();
            Log::error('Upload processing error: ' . $e->getMessage());
            throw $e;
        }
    }

    /**
     * Process Excel data and store in appropriate table based on template
     */
    private function processExcelData($file, $importedFileId, $templateId)
    {
        try {
            Log::info('Starting Excel processing', [
                'file_path' => $file->getPathname(),
                'imported_file_id' => $importedFileId,
                'template_id' => $templateId
            ]);

            // Validate data before processing
            $validationIssues = $this->dataAccuracyService->validateExcelData($file->getPathname(), $templateId);
            
            if (!empty($validationIssues)) {
                Log::warning('Data validation issues found', ['issues' => $validationIssues]);
                
                // Log validation issues
                \App\Models\CentralizedAuditLog::logEvent(
                    'imported_file',
                    'UPDATE',
                    null,
                    ['validation_issues' => $validationIssues],
                    Auth::guard('admin')->id(),
                    $importedFileId,
                    'Data validation found ' . count($validationIssues) . ' potential issues'
                );
            }

            // Get template information
            $template = DB::table('template')->where('Id', $templateId)->first();
            if (!$template) {
                throw new \Exception("Template not found with ID: {$templateId}");
            }

            Log::info('Template found', [
                'template_name' => $template->Name,
                'template_type' => $template->Type ?? 'N/A'
            ]);

            $spreadsheet = IOFactory::load($file->getPathname());
            $worksheet = $spreadsheet->getActiveSheet();
            $rows = $worksheet->toArray();

            Log::info('Excel loaded', ['total_rows' => count($rows)]);

                // Column verification for enrollment template
                $templateName = strtolower($template->Name);
                if (str_contains($templateName, 'enrollment')) {
                    // Flexible mapping for alternate column names
                    $requiredColumns = [
                        'programid' => ['programid', 'programs'],
                        'enrollmentcount' => ['enrollmentcount', 'enrollment no.'],
                        'enrollmentpercentage' => ['enrollmentpercentage', 'enrollment %']
                    ];
                    $headerRowRaw = $rows[0];
                    $headerRowNorm = array_map(function($col) {
                        return strtolower(trim($col));
                    }, $headerRowRaw);
                    $columnIndexes = [];
                    $missingColumns = [];
                    foreach ($requiredColumns as $key => $alternates) {
                        $found = false;
                        foreach ($alternates as $alt) {
                            $idx = array_search($alt, $headerRowNorm);
                            if ($idx !== false) {
                                $columnIndexes[$key] = $idx;
                                $found = true;
                                break;
                            }
                        }
                        if (!$found) {
                            $missingColumns[] = $key;
                        }
                    }
                    if (!empty($missingColumns)) {
                        Log::error('Missing required columns in uploaded file', ['missing_columns' => $missingColumns, 'header_row' => $headerRowRaw]);
                        throw new \Exception('The uploaded file is missing required columns: ' . implode(', ', $missingColumns) . '. Found columns: ' . implode(', ', $headerRowRaw));
                    }
                    // Use mapped index for ProgramId
                    $programIdIndex = $columnIndexes['programid'];
                        // Use dynamic program matching instead of static validation
                        // $programIdIndex is already set by flexible mapping above
                        $dataRows = array_slice($rows, 1);
                        // Dynamically get campus names from campuses table (case-insensitive)
                        $campusNames = DB::table('campuses')->pluck('campus_name')->map(function($name){ return strtolower(trim($name)); })->toArray();
                        $summaryLabels = ['total', 'sub-total', 'subtotal', 'sub total'];
                        $programIds = [];
                        foreach ($dataRows as $row) {
                            $val = strtolower(trim($row[$programIdIndex]));
                            if (empty($val)) continue;
                            if (in_array($val, $campusNames)) continue;
                            // Case-insensitive summary label check
                            foreach ($summaryLabels as $label) {
                                if ($val === strtolower($label)) {
                                    continue 2;
                                }
                            }
                            $programIds[] = $row[$programIdIndex];
                        }
                        $programIds = array_unique($programIds);
                        
                        // Use dynamic matching instead of static validation
                        $invalidProgramIds = [];
                        foreach ($programIds as $pid) {
                            $result = $this->dynamicProgramMatching->findProgram($pid);
                            if (!$result) {
                                $invalidProgramIds[] = $pid;
                            }
                        }
                        
                        if (!empty($invalidProgramIds)) {
                            Log::error('Invalid ProgramId(s) found in uploaded file after dynamic matching', ['invalid_program_ids' => $invalidProgramIds]);
                            
                            // Create user-friendly error message
                            $errorMessage = "Some programs in your file were not recognized in our system. This could be due to:\n";
                            $errorMessage .= "• Spelling differences or typos\n";
                            $errorMessage .= "• Missing programs in the database\n";
                            $errorMessage .= "• Formatting variations (extra spaces, punctuation, etc.)\n\n";
                            $errorMessage .= "Programs that need attention:\n";
                            
                            // Limit to first 5 programs to avoid overwhelming error message
                            $displayPrograms = array_slice($invalidProgramIds, 0, 5);
                            foreach ($displayPrograms as $program) {
                                $errorMessage .= "• " . $program . "\n";
                            }
                            
                            if (count($invalidProgramIds) > 5) {
                                $errorMessage .= "• ... and " . (count($invalidProgramIds) - 5) . " more programs\n";
                            }
                            
                            $errorMessage .= "\nPlease contact your system administrator to add these programs to the database, or verify the program names in your Excel file match exactly with the existing programs.";
                            
                            throw new \Exception($errorMessage);
                        }
                    }
                }

            // Skip header row
            $dataRows = array_slice($rows, 1);
            
            $recordsCreated = 0;
            $programsProcessed = [];
            $result = ['records_created' => 0, 'programs_processed' => []]; // Default result

            // Determine processing method based on template name
            $templateName = strtolower($template->Name);
            if (str_contains($templateName, 'enrollment')) {
                $result = $this->processEnrollmentData($dataRows, $importedFileId, $recordsCreated, $programsProcessed);
            } elseif (str_contains($templateName, 'graduation')) {
                $result = $this->processGraduationData($dataRows, $importedFileId, $recordsCreated, $programsProcessed);
            } elseif (str_contains($templateName, 'gender')) {
                $result = $this->processGenderData($dataRows, $importedFileId, $recordsCreated, $programsProcessed);
            } else {
                throw new \Exception("Unsupported template type: {$template->Name}");
            }

            // Generate data quality report
            $qualityReport = $this->dataAccuracyService->generateQualityReport($importedFileId);
            
            Log::info('Data quality report generated', [
                'quality_score' => $qualityReport['quality_score'],
                'issues_count' => count($qualityReport['issues'])
            ]);

            // Log quality issues if any
            if (!empty($qualityReport['issues'])) {
                \App\Models\CentralizedAuditLog::logEvent(
                    'imported_file',
                    'UPDATE',
                    null,
                    $qualityReport,
                    Auth::guard('admin')->id(),
                    $importedFileId,
                    'Data quality check found ' . count($qualityReport['issues']) . ' issues (Score: ' . $qualityReport['quality_score'] . '%)'
                );
            }

            return array_merge($result, [
                'validation_issues' => $validationIssues,
                'quality_report' => $qualityReport
            ]);

        } catch (\Exception $e) {
            Log::error('Excel processing error: ' . $e->getMessage(), [
                'file' => $e->getFile(),
                'line' => $e->getLine(),
                'trace' => $e->getTraceAsString()
            ]);
            throw $e;
        }
    }

    /**
     * Process enrollment data
     */
    private function processEnrollmentData($dataRows, $importedFileId, &$recordsCreated, &$programsProcessed)
    {
        try {
            // Clear any existing enrollment records for this ImportedFileId first
            DB::table('enrollment')->where('ImportedFileId', $importedFileId)->delete();
            Log::info('Cleared existing enrollment records for ImportedFileId', ['imported_file_id' => $importedFileId]);

            foreach ($dataRows as $rowIndex => $row) {
                // Skip empty rows
                if (empty(array_filter($row))) {
                    continue;
                }

                Log::info('Processing enrollment row', [
                    'row_index' => $rowIndex + 2,
                    'row_data' => $row
                ]);

                // Extract and clean program name
                $programName = $this->cleanProgramName($row[0] ?? '');
                if (empty($programName)) {
                    Log::warning('Empty program name in row', ['row_index' => $rowIndex + 2]);
                    continue;
                }

                // Skip non-program rows (campus names, totals, etc.)
                if ($this->shouldSkipRow($programName)) {
                    Log::info('Skipping non-program row', [
                        'row_index' => $rowIndex + 2,
                        'program_name' => $programName
                    ]);
                    continue;
                }

                // Find program
                $program = $this->findProgram($programName, $rowIndex + 2);
                if (!$program) {
                    continue;
                }

                // Parse numeric values more carefully
                $enrollmentCount = $this->parseNumericValue($row[1] ?? 0);
                $enrollmentPercentage = $this->parseNumericValue($row[2] ?? 0, true); // true for percentage
                
                // Validate parsed values
                if ($enrollmentCount < 0) {
                    Log::warning('Negative enrollment count detected', [
                        'row_index' => $rowIndex + 2,
                        'program' => $programName,
                        'raw_value' => $row[1] ?? 0,
                        'parsed_value' => $enrollmentCount
                    ]);
                    $enrollmentCount = 0;
                }
                
                if ($enrollmentPercentage < 0 || $enrollmentPercentage > 100) {
                    Log::warning('Invalid enrollment percentage detected', [
                        'row_index' => $rowIndex + 2,
                        'program' => $programName,
                        'raw_value' => $row[2] ?? 0,
                        'parsed_value' => $enrollmentPercentage
                    ]);
                    $enrollmentPercentage = 0;
                }
                
                $enrollmentData = [
                    'ImportedFileId' => $importedFileId,
                    'ProgramId' => $program->Id,
                    'EnrollmentCount' => $enrollmentCount,
                    'EnrollmentPercentage' => $enrollmentPercentage,
                    'CreatedBy' => Auth::guard('admin')->id() ?? 1,
                    'CreatedOn' => now()
                ];

                Log::info('Creating enrollment record with validated data', [
                    'program_name' => $programName,
                    'enrollment_count' => $enrollmentCount,
                    'enrollment_percentage' => $enrollmentPercentage,
                    'imported_file_id' => $importedFileId
                ]);

                Log::info('Creating enrollment record', ['data' => $enrollmentData]);

                try {
                    DB::table('enrollment')->insert($enrollmentData);
                    $recordsCreated++;
                    
                    $programsProcessed[] = [
                        'program_id' => $program->Id,
                        'program_name' => $program->Name,
                        'enrollment_count' => $enrollmentCount,
                        'enrollment_percentage' => $enrollmentPercentage
                    ];
                    
                    Log::info('Enrollment record created successfully', [
                        'program_name' => $programName,
                        'enrollment_count' => $enrollmentCount,
                        'imported_file_id' => $importedFileId,
                        'program_id' => $program->Id
                    ]);
                    
                } catch (\Exception $insertError) {
                    Log::error('Failed to create enrollment record', [
                        'error' => $insertError->getMessage(),
                        'data' => $enrollmentData
                    ]);
                }
            }

            Log::info('Enrollment data processing completed', [
                'records_created' => $recordsCreated,
                'programs_processed' => count($programsProcessed)
            ]);

            return [
                'records_created' => $recordsCreated,
                'programs_processed' => $programsProcessed
            ];

        } catch (\Exception $e) {
            Log::error('Enrollment processing error: ' . $e->getMessage());
            throw $e;
        }
    }

    /**
     * Process graduation data
     */
    private function processGraduationData($dataRows, $importedFileId, &$recordsCreated, &$programsProcessed)
    {
        try {
            // Clear any existing graduation records for this ImportedFileId first
            DB::table('graduate')->where('ImportedFileId', $importedFileId)->delete();
            Log::info('Cleared existing graduation records for ImportedFileId', ['imported_file_id' => $importedFileId]);

            foreach ($dataRows as $rowIndex => $row) {
                // Skip empty rows
                if (empty(array_filter($row))) {
                    continue;
                }

                Log::info('Processing graduation row', [
                    'row_index' => $rowIndex + 2,
                    'row_data' => $row
                ]);

                // Extract and clean program name (program name is in column 1, not 0)
                $programName = $this->cleanProgramName($row[1] ?? '');
                if (empty($programName)) {
                    Log::warning('Empty program name in row', ['row_index' => $rowIndex + 2]);
                    continue;
                }

                // Find program
                $program = $this->findProgram($programName, $rowIndex + 2);
                if (!$program) {
                    continue;
                }

                // For graduation template, columns are:
                // 0: Empty/Index, 1: Program Name, 2: MidYearCount, 3: MidYearPercentage, 4: EndYearCount, 5: EndYearPercentage, 6: TotalCount, 7: TotalPercentage
                $midYearCount = intval($row[2] ?? 0);
                $midYearPercentage = floatval($row[3] ?? 0);
                $endYearCount = intval($row[4] ?? 0);
                $endYearPercentage = floatval($row[5] ?? 0);
                $totalCount = intval($row[6] ?? 0);
                $totalPercentage = floatval($row[7] ?? 0);
                
                $graduationData = [
                    'ImportedFileId' => $importedFileId,
                    'ProgramId' => $program->Id,
                    'MidYearCount' => $midYearCount,
                    'MidYearPercentage' => $midYearPercentage,
                    'EndYearCount' => $endYearCount,
                    'EndYearPercentage' => $endYearPercentage,
                    'TotalCount' => $totalCount,
                    'TotalPercentage' => $totalPercentage,
                    'CreatedBy' => Auth::guard('admin')->id() ?? 1
                ];

                Log::info('Creating graduation record', ['data' => $graduationData]);

                try {
                    DB::table('graduate')->insert($graduationData);
                    $recordsCreated++;
                    
                    $programsProcessed[] = [
                        'program_id' => $program->Id,
                        'program_name' => $program->Name,
                        'mid_year_count' => $midYearCount,
                        'end_year_count' => $endYearCount,
                        'total_count' => $totalCount
                    ];
                    
                    Log::info('Graduation record created successfully', [
                        'program_name' => $programName,
                        'total_count' => $totalCount,
                        'imported_file_id' => $importedFileId,
                        'program_id' => $program->Id
                    ]);
                    
                } catch (\Exception $insertError) {
                    Log::error('Failed to create graduation record', [
                        'error' => $insertError->getMessage(),
                        'data' => $graduationData
                    ]);
                }
            }

            Log::info('Graduation data processing completed', [
                'records_created' => $recordsCreated,
                'programs_processed' => count($programsProcessed)
            ]);

            return [
                'records_created' => $recordsCreated,
                'programs_processed' => $programsProcessed
            ];

        } catch (\Exception $e) {
            Log::error('Graduation processing error: ' . $e->getMessage());
            throw $e;
        }
    }

    /**
     * Process gender data
     */
    private function processGenderData($dataRows, $importedFileId, &$recordsCreated, &$programsProcessed)
    {
        try {
            // Log the deletion of existing gender records
            $existingRecords = DB::table('gender')->where('ImportedFileId', $importedFileId)->get();
            foreach ($existingRecords as $record) {
                \App\Models\CentralizedAuditLog::logEvent(
                    'gender',
                    'DELETE',
                    (array) $record,
                    null,
                    Auth::guard('admin')->id(),
                    $record->Id,
                    "Deleted gender record during re-import for ImportedFileId: {$importedFileId}"
                );
            }
            
            // Clear any existing gender records for this ImportedFileId first
            DB::table('gender')->where('ImportedFileId', $importedFileId)->delete();
            Log::info('Cleared existing gender records for ImportedFileId', ['imported_file_id' => $importedFileId]);

            foreach ($dataRows as $rowIndex => $row) {
                // Skip empty rows
                if (empty(array_filter($row))) {
                    continue;
                }

                Log::info('Processing gender row', [
                    'row_index' => $rowIndex + 2,
                    'row_data' => $row
                ]);

                // Extract and clean program name (program name is in column 1, not 0)
                $programName = $this->cleanProgramName($row[1] ?? '');
                if (empty($programName)) {
                    Log::warning('Empty program name in row', ['row_index' => $rowIndex + 2]);
                    continue;
                }

                // Find program
                $program = $this->findProgram($programName, $rowIndex + 2);
                if (!$program) {
                    continue;
                }

                // For gender template, columns are:
                // 0: Empty/Index, 1: Program Name, 2: FemaleCount, 3: FemalePercentage, 4: MaleCount, 5: MalePercentage, 6: TotalCount, 7: TotalPercentage
                $femaleCount = intval($row[2] ?? 0);
                $femalePercentage = floatval($row[3] ?? 0);
                $maleCount = intval($row[4] ?? 0);
                $malePercentage = floatval($row[5] ?? 0);
                $totalCount = intval($row[6] ?? 0);
                $totalPercentage = floatval($row[7] ?? 0);
                
                $genderData = [
                    'ImportedFileId' => $importedFileId,
                    'ProgramId' => $program->Id,
                    'FemaleCount' => $femaleCount,
                    'FemalePercentage' => $femalePercentage,
                    'MaleCount' => $maleCount,
                    'MalePercentage' => $malePercentage,
                    'TotalCount' => $totalCount,
                    'TotalPercentage' => $totalPercentage,
                    'CreatedBy' => Auth::guard('admin')->id() ?? 1
                ];

                Log::info('Creating gender record', ['data' => $genderData]);

                try {
                    DB::table('gender')->insert($genderData);
                    $recordsCreated++;
                    
                    // Log the gender creation
                    \App\Models\CentralizedAuditLog::logEvent(
                        'gender',
                        'CREATE',
                        null,
                        $genderData,
                        Auth::guard('admin')->id(),
                        null,
                        "Created gender record for program: {$programName}"
                    );
                    
                    $programsProcessed[] = [
                        'program_id' => $program->Id,
                        'program_name' => $program->Name,
                        'female_count' => $femaleCount,
                        'male_count' => $maleCount,
                        'total_count' => $totalCount
                    ];
                    
                    Log::info('Gender record created successfully', [
                        'program_name' => $programName,
                        'total_count' => $totalCount,
                        'imported_file_id' => $importedFileId,
                        'program_id' => $program->Id
                    ]);
                    
                } catch (\Exception $insertError) {
                    Log::error('Failed to create gender record', [
                        'error' => $insertError->getMessage(),
                        'data' => $genderData
                    ]);
                }
            }

            Log::info('Gender data processing completed', [
                'records_created' => $recordsCreated,
                'programs_processed' => count($programsProcessed)
            ]);

            return [
                'records_created' => $recordsCreated,
                'programs_processed' => $programsProcessed
            ];

        } catch (\Exception $e) {
            Log::error('Gender processing error: ' . $e->getMessage());
            throw $e;
        }
    }

    /**
     * Clean program name by removing quotes and extra whitespace
     */
    private function cleanProgramName($rawProgramName)
    {
        $programName = trim($rawProgramName);
        
        // Remove surrounding quotes if present (both single and double quotes)
        if ((str_starts_with($programName, '"') && str_ends_with($programName, '"')) ||
            (str_starts_with($programName, "'") && str_ends_with($programName, "'"))) {
            $programName = substr($programName, 1, -1);
        }
        
        return trim($programName);
    }

    /**
     * Check if a row should be skipped (not a program row)
     */
    private function shouldSkipRow($programName)
    {
        // Skip common non-program rows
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

    /**
     * Find program by name using dynamic learning approach
     */
    private function findProgram($programName, $rowIndex = null)
    {
        return $this->dynamicProgramMatching->findProgram($programName, $rowIndex);
    }

    /**
     * Parse numeric values from Excel cells, handling various formats
     */
    private function parseNumericValue($value, $isPercentage = false)
    {
        // Handle null or empty values
        if (is_null($value) || $value === '') {
            return 0;
        }

        // If already numeric, handle percentage conversion
        if (is_numeric($value)) {
            $numericValue = (float) $value;
            
            if ($isPercentage) {
                // For percentage values, store them as-is from Excel
                // Excel values like 8.22, 0.09, 19.18 should be stored exactly as they appear
                // No conversion needed since Excel already has the values in the desired format
                return round($numericValue, 6); // Use 6 decimal places to preserve precision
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
                    Log::info('Converted decimal string to percentage', [
                        'original' => $value,
                        'cleaned' => $cleaned,
                        'converted' => $numericValue
                    ]);
                }
                return round($numericValue, 2);
            }
            
            return (int) $numericValue;
        }

        // If all else fails, return 0
        Log::warning('Unable to parse numeric value', [
            'original_value' => $value,
            'cleaned_value' => $cleaned,
            'is_percentage' => $isPercentage
        ]);

        return 0;
    }
}

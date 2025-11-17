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
use Carbon\Carbon;

class DataUploadController extends Controller
{
    protected $dataImportService;
    protected $dataAccuracyService;
    protected $dynamicProgramMatching;

    public function __construct(DataImportService $dataImportService, DataAccuracyService $dataAccuracyService, DynamicProgramMatchingService $dynamicProgramMatching)
    {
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

    public function showSimpleUploadForm()
    {
        // Get basic data needed for the simple upload form
        $semesters = DB::table('dimsemester')
            ->select('semester_id', 'semester_type')
            ->get();
            
        $templates = DB::table('template')
            ->where('IsActive', true)
            ->select('Id', 'Name', 'Description')
            ->orderBy('Name')
            ->get();

        return view('admin.upload-statistics', compact('semesters', 'templates'));
    }

    public function processSimpleUpload(Request $request)
    {
        // COMPLETELY separate method for simple upload to avoid any shared error handling
        Log::info('=== SIMPLE UPLOAD CONTROLLER HIT ===', [
            'timestamp' => now(),
            'method' => $request->method(),
            'url' => $request->url(),
            'all_data' => $request->all(),
            'is_ajax' => $request->ajax()
        ]);

        try {
            // Simple validation for upload-statistics form only
            $validator = Validator::make($request->all(), [
                'excel_file' => 'required|file|mimes:xlsx,xls,csv|max:10240',
                'template_id' => 'required|exists:template,Id',
                'campus_id' => 'required|exists:campuses,campus_id',
                'school_year_id' => 'required|exists:school_years,school_year_id',
                'semester_id' => 'required|exists:dimsemester,semester_id'
            ]);

            if ($validator->fails()) {
                Log::error('Simple upload validation failed', ['errors' => $validator->errors()]);
                
                // ALWAYS return JSON response to prevent any automatic Laravel error display
                $errorMessage = 'Please fix the following issues:<br>' . implode('<br>', $validator->errors()->all());
                
                return response()->json([
                    'success' => false,
                    'message' => $errorMessage
                ], 422);
            }

            // Check for duplicate uploads before processing
            $duplicateCheck = $this->checkForDuplicateUploads(
                $request->school_year_id,
                $request->campus_id,
                $request->semester_id,
                $request->template_id
            );

            if ($duplicateCheck['hasDuplicate'] && !$request->has('confirm_duplicate')) {
                $duplicateMessage = $this->formatDuplicateMessage($duplicateCheck['existingFiles']);
                return response()->json([
                    'success' => false,
                    'requiresConfirmation' => true,
                    'message' => $duplicateMessage,
                    'duplicateData' => $duplicateCheck
                ], 409); // Conflict status code
            }

            // Map data_type to template_id for processing
            $file = $request->file('excel_file');
            $data = [
                'template_id' => $request->template_id,
                'campus_id' => $request->campus_id,
                'school_year_id' => $request->school_year_id,
                'semester_id' => $request->semester_id
            ];

            // Process the file using the same processing method
            $result = $this->processNewUpload($file, $data);

            if ($result['success']) {
                return response()->json([
                    'success' => true,
                    'message' => $result['message']
                ]);
            } else {
                return response()->json([
                    'success' => false,
                    'message' => $result['message']
                ], 400);
            }
        } catch (\Exception $e) {
            Log::error('Simple upload error: ' . $e->getMessage(), [
                'file' => $e->getFile(),
                'line' => $e->getLine(),
                'trace' => $e->getTraceAsString()
            ]);
            
            $errorMessage = 'An error occurred while uploading the file. Please try again.';
            
            return response()->json([
                'success' => false,
                'message' => $errorMessage
            ], 500);
        }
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
            // Check if this is the simple upload form (upload-statistics) or complex form (statistics-management)
            $isSimpleForm = $request->has('data_type') && !$request->has('template_id');
            
            if ($isSimpleForm) {
                // Validation for simple upload-statistics form (only core fields)
                $validator = Validator::make($request->all(), [
                    'excel_file' => 'required|file|mimes:xlsx,xls,csv|max:10240',
                    'data_type' => 'required|in:enrollment,graduate,gender',
                    'campus_id' => 'required|exists:campuses,campus_id',
                    'school_year_id' => 'required|exists:school_years,school_year_id',
                    'semester_id' => 'required|exists:dimsemester,semester_id'
                ]);
                
                // Map data_type to template_id for processing
                $dataTypeToTemplateMap = [
                    'enrollment' => 1, // Will be determined by actual template data
                    'graduate' => 2,  
                    'gender' => 3      
                ];
                $request->merge(['template_id' => $dataTypeToTemplateMap[$request->data_type]]);
            } else {
                // Validation for complex statistics-management form
                $validator = Validator::make($request->all(), [
                    'excel_file' => 'required|file|mimes:xlsx,xls,csv|max:10240', // max 10MB
                    'template_id' => 'required|exists:template,Id',
                    'campus_id' => 'required|exists:campuses,campus_id',
                    'school_year_id' => 'required|exists:school_years,school_year_id',
                    'semester_id' => 'required|exists:dimsemester,semester_id'
                ]);
            }

            if ($validator->fails()) {
                Log::error('Upload validation failed', ['errors' => $validator->errors()]);
                
                // Handle validation errors differently for simple vs complex forms
                $errors = $validator->errors()->all();
                $errorMessage = "Please fix the following issues:<br>" . implode("<br>", $errors);
                
                if ($request->ajax()) {
                    return response()->json([
                        'success' => false,
                        'message' => $errorMessage,
                        'errors' => $validator->errors()
                    ], 422);
                }
                
                if ($isSimpleForm) {
                    // For simple form, redirect to upload-statistics with modal error
                    return redirect()->route('admin.upload.statistics')
                        ->with('error', $errorMessage)
                        ->withInput();
                } else {
                    // For complex form, use regular redirect back
                    return redirect()->back()
                        ->with('error', $errorMessage)
                        ->withInput();
                }
            }

            // Check for duplicate uploads after basic validation passes
            $duplicateCheck = $this->checkForDuplicateUploads(
                $request->school_year_id,
                $request->campus_id,
                $request->semester_id,
                $request->template_id
            );

            // If duplicates found and user hasn't confirmed to proceed, show warning
            if ($duplicateCheck['hasDuplicate'] && !$request->has('confirm_duplicate')) {
                $duplicateMessage = $this->formatDuplicateMessage($duplicateCheck['existingFiles']);
                
                if ($request->ajax()) {
                    return response()->json([
                        'success' => false,
                        'requiresConfirmation' => true,
                        'message' => $duplicateMessage,
                        'duplicateData' => $duplicateCheck
                    ], 409); // Conflict status code
                }
                
                // For non-AJAX requests, redirect with warning
                $warningMessage = "⚠️ <strong>Potential Duplicate Upload Detected</strong><br><br>" . $duplicateMessage . 
                    "<br><br>If you still want to proceed with this upload, please confirm that you want to add another file for this combination.";
                
                if ($isSimpleForm) {
                    return redirect()->route('admin.upload.statistics')
                        ->with('warning', $warningMessage)
                        ->withInput();
                } else {
                    return redirect()->back()
                        ->with('warning', $warningMessage)
                        ->withInput();
                }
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
                
                if ($isSimpleForm) {
                    // For simple form, redirect to upload-statistics with success modal
                    return redirect()->route('admin.upload.statistics')->with('success', $result['message']);
                } else {
                    // For complex form, use regular redirect back
                    return redirect()->back()->with('success', $result['message']);
                }
            } else {
                if ($request->ajax()) {
                    return response()->json([
                        'success' => false,
                        'message' => $result['message']
                    ], 400);
                }
                
                if ($isSimpleForm) {
                    // For simple form, redirect to upload-statistics with error modal
                    return redirect()->route('admin.upload.statistics')
                        ->with('error', $result['message'])
                        ->withInput();
                } else {
                    // For complex form, use regular redirect back
                    return redirect()->back()
                        ->with('error', $result['message'])
                        ->withInput();
                }
            }
        } catch (\Exception $e) {
            Log::error('Data upload error: ' . $e->getMessage(), [
                'file' => $e->getFile(),
                'line' => $e->getLine(),
                'trace' => $e->getTraceAsString()
            ]);
            
            // Create user-friendly error message
            $errorMessage = $e->getMessage();
            
            // Convert technical line breaks to HTML line breaks for better display
            $errorMessage = nl2br($errorMessage);
            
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

                // Column verification for all templates
                $templateName = strtolower($template->Name);
                $headerRowRaw = $rows[0];
                $headerRowNorm = array_map(function($col) {
                    return strtolower(trim($col));
                }, $headerRowRaw);
                $columnIndexes = [];
                $missingColumns = [];
                
                if (str_contains($templateName, 'enrollment')) {
                    // Flexible mapping for alternate column names
                    $requiredColumns = [
                        'programid' => ['programid', 'programs'],
                        'enrollmentcount' => ['enrollmentcount', 'enrollment no.'],
                        'enrollmentpercentage' => ['enrollmentpercentage', 'enrollment %']
                    ];
                } elseif (str_contains($templateName, 'graduation') || str_contains($templateName, 'graduate')) {
                    // Required columns for graduation template
                    $requiredColumns = [
                        'programid' => ['programid', 'programs', 'program'],
                        'graduatecount' => ['graduatecount', 'graduate count', 'graduation count', 'count', 'graduate no.', 'graduation no.', 'no.'],
                        'graduatepercentage' => ['graduatepercentage', 'graduate %', 'graduation %', 'percentage', '%']
                    ];
                } elseif (str_contains($templateName, 'gender')) {
                    // Required columns for gender template - Gender template uses program name in first column, not programid
                    $requiredColumns = [
                        'malecount' => ['malecount', 'male count'],
                        'malepercentage' => ['malepercentage', 'male %', 'male percentage'],
                        'femalecount' => ['femalecount', 'female count'],
                        'femalepercentage' => ['femalepercentage', 'female %', 'female percentage']
                    ];
                } else {
                    // For unknown templates, just check for program column
                    $requiredColumns = [
                        'programid' => ['programid', 'programs', 'program']
                    ];
                }
                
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
                    Log::error('Missing required columns in uploaded file', ['missing_columns' => $missingColumns, 'header_row' => $headerRowRaw, 'template_name' => $templateName]);
                    throw new \Exception('The uploaded file is missing required columns: ' . implode(', ', $missingColumns) . '. Found columns: ' . implode(', ', $headerRowRaw));
                }
                
                // Use mapped index for ProgramId validation (only for enrollment template for now)
                if (str_contains($templateName, 'enrollment')) {
                    $programIdIndex = $columnIndexes['programid'];
                    // Validate ProgramId values exist in programs table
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
            // Skip header row
            $dataRows = array_slice($rows, 1);
            
            $recordsCreated = 0;
            $programsProcessed = [];
            $result = ['records_created' => 0, 'programs_processed' => []]; // Default result

            // Determine processing method based on template name
            $templateName = strtolower($template->Name);
            if (str_contains($templateName, 'enrollment')) {
                $result = $this->processEnrollmentData($dataRows, $importedFileId, $recordsCreated, $programsProcessed);
            } elseif (str_contains($templateName, 'graduate')) {
                $result = $this->processGraduateData($dataRows, $importedFileId, $recordsCreated, $programsProcessed);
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
    private function processGraduateData($dataRows, $importedFileId, &$recordsCreated, &$programsProcessed)
    {
        try {
            // Clear any existing graduation records for this ImportedFileId first
            DB::table('graduate')->where('ImportedFileId', $importedFileId)->delete();
            Log::info('Cleared existing graduate records for ImportedFileId', ['imported_file_id' => $importedFileId]);

            foreach ($dataRows as $rowIndex => $row) {
                // Skip empty rows
                if (empty(array_filter($row))) {
                    continue;
                }

                Log::info('Processing graduate row', [
                    'row_index' => $rowIndex + 2,
                    'row_data' => $row
                ]);

                // Extract and clean program name (program name is in column 0)
                $programName = $this->cleanProgramName($row[0] ?? '');
                if (empty($programName)) {
                    Log::warning('Empty program name in row', ['row_index' => $rowIndex + 2]);
                    continue;
                }

                // Skip non-program rows (totals, headers, etc.)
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

                // Parse numeric values for graduation
                $graduateCount = $this->parseNumericValue($row[1] ?? 0);
                $graduatePercentage = $this->parseNumericValue($row[2] ?? 0, true);

                // Validate parsed values
                if ($graduateCount < 0) {
                    Log::warning('Negative graduate count detected', [
                        'row_index' => $rowIndex + 2,
                        'program' => $programName,
                        'raw_value' => $row[1] ?? 0,
                        'parsed_value' => $graduateCount
                    ]);
                    $graduateCount = 0;
                }
                if ($graduatePercentage < 0 || $graduatePercentage > 100) {
                    Log::warning('Invalid graduate percentage detected', [
                        'row_index' => $rowIndex + 2,
                        'program' => $programName,
                        'raw_value' => $row[2] ?? 0,
                        'parsed_value' => $graduatePercentage
                    ]);
                    $graduatePercentage = 0;
                }

                $graduateData = [
                    'ImportedFileId' => $importedFileId,
                    'ProgramId' => $program->Id,
                    'GraduateCount' => $graduateCount,
                    'GraduatePercentage' => $graduatePercentage,
                    'CreatedBy' => Auth::guard('admin')->id() ?? 1,
                    'CreatedOn' => now()
                ];

                Log::info('Creating graduate record with validated data', [
                    'program_name' => $programName,
                    'graduate_count' => $graduateCount,
                    'graduate_percentage' => $graduatePercentage,
                    'imported_file_id' => $importedFileId
                ]);

                try {
                    DB::table('graduate')->insert($graduateData);
                    $recordsCreated++;
                    $programsProcessed[] = [
                        'program_id' => $program->Id,
                        'program_name' => $program->Name,
                        'graduate_count' => $graduateCount,
                        'graduate_percentage' => $graduatePercentage
                    ];
                    Log::info('Graduate record created successfully', [
                        'program_name' => $programName,
                        'graduate_count' => $graduateCount,
                        'imported_file_id' => $importedFileId,
                        'program_id' => $program->Id
                    ]);
                } catch (\Exception $insertError) {
                    Log::error('Failed to create graduate record', [
                        'error' => $insertError->getMessage(),
                        'data' => $graduateData
                    ]);
                }
            }

            Log::info('Graduate data processing completed', [
                'records_created' => $recordsCreated,
                'programs_processed' => count($programsProcessed)
            ]);

            return [
                'records_created' => $recordsCreated,
                'programs_processed' => $programsProcessed
            ];

        } catch (\Exception $e) {
            Log::error('Graduate processing error: ' . $e->getMessage());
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

                // Extract and clean program name (program name is in column 0)
                $programName = $this->cleanProgramName($row[0] ?? '');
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
                // 0: Program Name, 1: MaleCount, 2: MalePercentage, 3: FemaleCount, 4: FemalePercentage
                $maleCount = intval($row[1] ?? 0);
                $malePercentageRaw = floatval($row[2] ?? 0);
                $femaleCount = intval($row[3] ?? 0);
                $femalePercentageRaw = floatval($row[4] ?? 0);
                
                // Calculate Grand Total
                $grandTotal = $maleCount + $femaleCount;
                
                // Calculate improved percentages based on Grand Total
                $malePercentage = $grandTotal > 0 ? round(($maleCount / $grandTotal) * 100, 2) : 0;
                $femalePercentage = $grandTotal > 0 ? round(($femaleCount / $grandTotal) * 100, 2) : 0;
                $grandPercentage = 100.00; // Always 100% for the grand total
                
                $genderData = [
                    'ImportedFileId' => $importedFileId,
                    'ProgramId' => $program->Id,
                    'MaleCount' => $maleCount,
                    'MalePercentage' => $malePercentage,
                    'FemaleCount' => $femaleCount,
                    'FemalePercentage' => $femalePercentage,
                    'GrandTotal' => $grandTotal,
                    'GrandPercentage' => $grandPercentage,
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
                        'male_count' => $maleCount,
                        'female_count' => $femaleCount,
                        'grand_total' => $grandTotal
                    ];
                    
                    Log::info('Gender record created successfully', [
                        'program_name' => $programName,
                        'male_count' => $maleCount,
                        'female_count' => $femaleCount,
                        'grand_total' => $grandTotal,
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
     * Find program by name using multiple search strategies
     */
    private function findProgram($programName, $rowIndex)
    {
        $program = null;
        $matchStrategy = '';
        
        // Strategy 1: Exact match
        $program = DB::table('programs')
            ->where('Name', '=', $programName)
            ->first();
        if ($program) $matchStrategy = 'exact_match';
        
        // Strategy 2: Case-insensitive exact match
        if (!$program) {
            $program = DB::table('programs')
                ->whereRaw('LOWER(Name) = LOWER(?)', [$programName])
                ->first();
            if ($program) $matchStrategy = 'case_insensitive_exact';
        }
        
        // Strategy 3: Contains match (program name contains the search term)
        if (!$program) {
            $program = DB::table('programs')
                ->where('Name', 'LIKE', '%' . $programName . '%')
                ->first();
            if ($program) $matchStrategy = 'contains_match';
        }
        
        // Strategy 4: Reverse contains match (search term contains the program name)
        if (!$program) {
            $program = DB::table('programs')
                ->whereRaw("? LIKE CONCAT('%', Name, '%')", [$programName])
                ->first();
            if ($program) $matchStrategy = 'reverse_contains';
        }
        
        // Strategy 5: Fuzzy matching by removing common variations
        if (!$program) {
            $cleanedProgramName = preg_replace('/\s*-\s*/', ' ', $programName);
            $cleanedProgramName = preg_replace('/\s+/', ' ', $cleanedProgramName);
            
            $program = DB::table('programs')
                ->whereRaw("LOWER(REPLACE(REPLACE(Name, ' - ', ' '), '  ', ' ')) LIKE LOWER(?)", ['%' . $cleanedProgramName . '%'])
                ->first();
            if ($program) $matchStrategy = 'fuzzy_match';
        }
        
        // Strategy 6: Handle "Major" vs "major" case variations and spacing
        if (!$program) {
            $normalizedProgramName = preg_replace('/\s*-\s*major\s+in\s+/i', ' major in ', $programName);
            $normalizedProgramName = preg_replace('/\s*-\s*Major\s+in\s+/i', ' major in ', $normalizedProgramName);
            $normalizedProgramName = preg_replace('/\s+/', ' ', trim($normalizedProgramName));
            
            $program = DB::table('programs')
                ->whereRaw('LOWER(TRIM(REGEXP_REPLACE(REGEXP_REPLACE(Name, "\\\\s*-\\\\s*[Mm]ajor\\\\s+in\\\\s+", " major in "), "\\\\s+", " "))) = LOWER(?)', [$normalizedProgramName])
                ->first();
            if ($program) $matchStrategy = 'case_normalized_match';
        }
        
        // Strategy 7: Handle common typos and abbreviations
        if (!$program) {
            $fixedName = $programName;
            
            // Fix common typos
            $fixedName = str_replace('Technolog ', 'Technology ', $fixedName); // Fix "Technolog" -> "Technology"
            $fixedName = str_replace('Engincering', 'Engineering', $fixedName); // Fix "Engincering" -> "Engineering"
            
            // Normalize spaces around dashes
            $fixedName = preg_replace('/\s*-\s*/', ' - ', $fixedName);
            $fixedName = preg_replace('/\s+/', ' ', trim($fixedName));
            
            $program = DB::table('programs')
                ->whereRaw('LOWER(TRIM(REGEXP_REPLACE(Name, "\\\\s+", " "))) = LOWER(?)', [$fixedName])
                ->first();
            if ($program) $matchStrategy = 'typo_fixed_match';
        }
        
        // Strategy 8: Similarity matching for close matches
        if (!$program) {
            // Try to find the closest match using SOUNDEX or similar comparison
            $programs = DB::table('programs')->get(['Id', 'Name']);
            $bestMatch = null;
            $bestSimilarity = 0;
            
            foreach ($programs as $dbProgram) {
                // Calculate similarity
                similar_text(strtolower($programName), strtolower($dbProgram->Name), $similarity);
                if ($similarity > $bestSimilarity && $similarity >= 85) { // 85% similarity threshold
                    $bestSimilarity = $similarity;
                    $bestMatch = $dbProgram;
                }
            }
            
            if ($bestMatch) {
                $program = $bestMatch;
                $matchStrategy = "similarity_match_{$bestSimilarity}%";
                
                Log::info('Found program via similarity matching', [
                    'search_name' => $programName,
                    'matched_name' => $bestMatch->Name,
                    'similarity' => $bestSimilarity
                ]);
            }
        }

        if (!$program) {
            Log::warning('Program not found after all search strategies', [
                'program_name' => $programName,
                'row_index' => $rowIndex,
                'tried_strategies' => ['exact', 'case_insensitive', 'contains', 'reverse_contains', 'fuzzy', 'case_normalized', 'simplified']
            ]);
            return null;
        }

        Log::info('Found program', [
            'program_name' => $programName,
            'program_id' => $program->Id,
            'match_strategy' => $matchStrategy,
            'program_full_name' => $program->Name
        ]);

        return $program;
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

    /**
     * Check for duplicate uploads with the same School Year, Campus, and Semester combination
     */
    public function checkDuplicateUpload(Request $request)
    {
        try {
            $validator = Validator::make($request->all(), [
                'school_year_id' => 'required|exists:school_years,school_year_id',
                'campus_id' => 'required|exists:campuses,campus_id',
                'semester_id' => 'required|exists:dimsemester,semester_id',
                'template_id' => 'required|exists:template,Id'
            ]);

            if ($validator->fails()) {
                return response()->json([
                    'hasDuplicate' => false,
                    'existingFiles' => [],
                    'error' => 'Invalid input parameters'
                ], 400);
            }

            // Check for existing files with the same combination (now includes template_id)
            $existingFiles = DB::table('imported_file as if')
                ->join('upload_file_new as uf', 'if.UploadFileId', '=', 'uf.Id')
                ->join('template as t', 'if.TemplateId', '=', 't.Id')
                ->join('school_years as sy', 'if.SchoolYearId', '=', 'sy.school_year_id')
                ->join('campuses as c', 'if.CampusId', '=', 'c.campus_id')
                ->join('dimsemester as sem', 'if.SemesterId', '=', 'sem.semester_id')
                ->where('if.SchoolYearId', $request->school_year_id)
                ->where('if.CampusId', $request->campus_id)
                ->where('if.SemesterId', $request->semester_id)
                ->where('if.TemplateId', $request->template_id)
                ->where('if.isShow', 1) // Only show active files
                ->select([
                    'uf.Filename as file_name',
                    't.Name as template_name',
                    'uf.CreatedOn as upload_date',
                    'sy.school_year',
                    'c.campus_name',
                    'sem.semester_type',
                    'if.Id as imported_file_id',
                    'uf.Id as upload_file_id'
                ])
                ->orderBy('uf.CreatedOn', 'desc')
                ->get();

            $hasDuplicate = $existingFiles->count() > 0;

            // Format the response
            $formattedFiles = $existingFiles->map(function ($file) {
                return [
                    'file_name' => $file->file_name,
                    'template_name' => $file->template_name,
                    'upload_date' => \Carbon\Carbon::parse($file->upload_date)->format('M d, Y H:i'),
                    'school_year' => $file->school_year,
                    'campus_name' => $file->campus_name,
                    'semester_type' => $file->semester_type,
                    'imported_file_id' => $file->imported_file_id,
                    'upload_file_id' => $file->upload_file_id
                ];
            });

            return response()->json([
                'hasDuplicate' => $hasDuplicate,
                'existingFiles' => $formattedFiles,
                'combinationDetails' => [
                    'school_year_id' => $request->school_year_id,
                    'campus_id' => $request->campus_id,
                    'semester_id' => $request->semester_id,
                    'template_id' => $request->template_id,
                    'total_files' => $existingFiles->count()
                ]
            ]);

        } catch (\Exception $e) {
            Log::error('Error checking for duplicate uploads:', [
                'error' => $e->getMessage(),
                'trace' => $e->getTraceAsString(),
                'request_data' => $request->all()
            ]);

            return response()->json([
                'hasDuplicate' => false,
                'existingFiles' => [],
                'error' => 'An error occurred while checking for duplicates'
            ], 500);
        }
    }

    /**
     * Internal method to check for duplicate uploads (used by processUpload)
     */
    private function checkForDuplicateUploads($schoolYearId, $campusId, $semesterId)
    {
        try {
            // Accept template_id as a fourth argument for stricter duplicate checking
            $args = func_get_args();
            $templateId = isset($args[3]) ? $args[3] : null;

            $query = DB::table('imported_file as if')
                ->join('upload_file_new as uf', 'if.UploadFileId', '=', 'uf.Id')
                ->join('template as t', 'if.TemplateId', '=', 't.Id')
                ->join('school_years as sy', 'if.SchoolYearId', '=', 'sy.school_year_id')
                ->join('campuses as c', 'if.CampusId', '=', 'c.campus_id')
                ->join('dimsemester as sem', 'if.SemesterId', '=', 'sem.semester_id')
                ->where('if.SchoolYearId', $schoolYearId)
                ->where('if.CampusId', $campusId)
                ->where('if.SemesterId', $semesterId)
                ->where('if.isShow', 1);

            if ($templateId !== null) {
                $query->where('if.TemplateId', $templateId);
            }

            $existingFiles = $query->select([
                'uf.Filename as file_name',
                't.Name as template_name',
                'uf.CreatedOn as upload_date',
                'sy.school_year',
                'c.campus_name',
                'sem.semester_type'
            ])
            ->orderBy('uf.CreatedOn', 'desc')
            ->get();

            return [
                'hasDuplicate' => $existingFiles->count() > 0,
                'existingFiles' => $existingFiles
            ];

        } catch (\Exception $e) {
            Log::error('Error in checkForDuplicateUploads:', [
                'error' => $e->getMessage(),
                'school_year_id' => $schoolYearId,
                'campus_id' => $campusId,
                'semester_id' => $semesterId,
                'template_id' => $templateId
            ]);

            return [
                'hasDuplicate' => false,
                'existingFiles' => collect()
            ];
        }
    }

    /**
     * Format duplicate message for display
     */
    private function formatDuplicateMessage($existingFiles)
    {
        if ($existingFiles->isEmpty()) {
            return '';
        }

        $message = "The following files already exist for this School Year, Campus, Semester, and Template combination:<br><br>";
        
        foreach ($existingFiles as $file) {
            $uploadDate = \Carbon\Carbon::parse($file->upload_date)->format('M d, Y H:i');
            $message .= "• <strong>{$file->file_name}</strong> ({$file->template_name}) - Uploaded: {$uploadDate}<br>";
        }

        $message .= "<br>Proceeding will add another file to this combination. Please ensure this is intended to avoid data duplication.";
        
        return $message;
    }
}

<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Log;
use Maatwebsite\Excel\Facades\Excel;
use Barryvdh\DomPDF\Facade\Pdf;
use PhpOffice\PhpSpreadsheet\IOFactory;
use App\Services\DynamicProgramMatchingService;

use App\Models\Statistic;
use App\Models\UploadFile;
use App\Models\bulletinModel;
use App\Imports\StatisticsImport;
use App\Exports\StatsExport;

class StatisticsController extends Controller
{
    protected $dynamicProgramMatching;

    public function __construct(DynamicProgramMatchingService $dynamicProgramMatching)
    {
        $this->dynamicProgramMatching = $dynamicProgramMatching;
        // If there's an auth middleware, remove it or add specific exceptions
    }

    /**
     * Show the home page with stats cards.
     */
    public function index(Request $request)
    {
        // Filtering for public/statistics page
        $query = UploadFile::where('approved', 1)->with(['schoolYear', 'campus'])->orderBy('upload_date','desc');
        if ($request->filled('school_year_id')) {
            $query->where('school_year_id', $request->school_year_id);
        }
        if ($request->filled('campus_id')) {
            $query->where('campus_id', $request->campus_id);
        }
        $uploadFiles = $query->get();

        // Latest bulletins with file info
        $posts = DB::table('bulletin_posts')
            ->leftJoin('upload_file', 'bulletin_posts.upload_id', '=', 'upload_file.upload_id')
            ->select(
                'bulletin_posts.*',
                'upload_file.file_name',
                'upload_file.file_path'
            )
            ->where('bulletin_posts.is_published', 1)
            ->orderBy('bulletin_posts.post_date', 'desc')
            ->take(5)
            ->get();

        $schoolYears = \App\Models\SchoolYear::all();
        $campuses = \App\Models\Campus::all();

        // No longer using statistics table for academic year
        $currentAcademicYear = null;

        return view('statistics.index', compact(
            'uploadFiles',
            'posts',
            'schoolYears', 
            'campuses',
            'currentAcademicYear'
        ));
    }

    /**
     * Handle import of Excel/CSV uploads.
     */
    public function store(Request $request)
    {
        $request->validate([
            'excel_file' => 'required|file|mimes:xlsx,xls,csv',
            'data_type' => 'required|string',
            'campus_id' => 'required|exists:campuses,campus_id',
            'year_level_id' => 'required|exists:year_levels,year_level_id',
            'school_year_id' => 'required|exists:school_years,school_year_id',
            'semester' => 'required|exists:dimsemester,semester_id',
            'education_level' => 'required|exists:dimeducationlevel,education_level_id',
            'program_id' => 'required|exists:dimprogram,program_id'
        ]);

        // Create service instance and import data
        $service = new \App\Services\DataImportService();
        $result = $service->importData(
            $request->file('excel_file'),
            $request->data_type
        );

        if ($result['success']) {
            // Update additional metadata for the upload
            $uploadId = DB::table('upload_file')
                         ->where('file_name', $request->file('excel_file')->getClientOriginalName())
                         ->latest('upload_date')
                         ->first()
                         ->upload_id;

            DB::table('upload_file')
              ->where('upload_id', $uploadId)
              ->update([
                  'data_type' => $request->data_type,
                  'campus_id' => $request->campus_id,
                  'year_level_id' => $request->year_level_id,
                  'school_year_id' => $request->school_year_id,
                  'semester_id' => $request->semester,
                  'education_level_id' => $request->education_level,
                  'program_id' => $request->program_id
              ]);

            return redirect()
                ->route('statistics.maintenance')
                ->with('success', $result['message']);
        }

        return redirect()
            ->route('statistics.maintenance')
            ->with('error', $result['message']);
    }

    /**
     * API: gender distribution.
     */
    public function getGenderDistribution()
    {
        try {
            $maleCount = DB::table('gender')->sum('MaleCount');
            $femaleCount = DB::table('gender')->sum('FemaleCount');
            
            return response()->json([
                'male' => $maleCount ?: 0,
                'female' => $femaleCount ?: 0,
                'total' => ($maleCount + $femaleCount) ?: 0
            ]);
        } catch (\Exception $e) {
            return response()->json([
                'male' => 0,
                'female' => 0,
                'total' => 0
            ]);
        }
    }

    /**
     * API: graduation data.
     */
    public function getGraduationData()
    {
        try {
            $data = [
                'total' => DB::table('graduate')->sum('GraduateCount'),
                'this_year' => DB::table('graduate')
                    ->whereYear('CreatedOn', now()->year)
                    ->sum('GraduateCount'),
                'trend' => 'up'
            ];
            
            return response()->json($data);
        } catch (\Exception $e) {
            return response()->json([
                'total' => 0,
                'this_year' => 0,
                'trend' => 'neutral'
            ]);
        }
    }

    /**
     * API: enrollment data.
     */
    public function getEnrollmentData()
    {
        // Get enrollment data from the new Enrollment table
        $data = DB::table('enrollment')
            ->leftJoin('programs', 'enrollment.ProgramId', '=', 'programs.Id')
            ->leftJoin('imported_file', 'enrollment.ImportedFileId', '=', 'imported_file.Id')
            ->leftJoin('upload_file_new', 'imported_file.UploadFileId', '=', 'upload_file_new.Id')
            ->leftJoin('school_years', 'upload_file_new.SchoolYearId', '=', 'school_years.school_year_id')
            ->select([
                'school_years.school_year',
                DB::raw('AVG(enrollment.EnrollmentPercentage) as enrollment_rate'),
                DB::raw('SUM(enrollment.EnrollmentCount) as total_enrollment')
            ])
            ->whereNotNull('school_years.school_year')
            ->groupBy('school_years.school_year')
            ->orderBy('school_years.school_year', 'ASC')
            ->get();

        return response()->json([
            'labels'          => $data->pluck('school_year'),
            'enrollmentRates' => $data->pluck('enrollment_rate'),
            'totalEnrollment' => $data->pluck('total_enrollment')
        ]);
    }

    /**
     * List all uploads in maintenance view.
     */
    public function maintenance(Request $request)
    {
        // Log maintenance page access
        \App\Models\CentralizedAuditLog::logView(
            'maintenance',
            null,
            'Statistics Maintenance Page'
        );

        // Map allowed sort columns to DB fields
        $allowedSorts = [
            'file_name' => 'uf.Filename',
            'school_year' => 'sy.school_year',
            'campus' => 'c.campus_name',
            'uploader' => DB::raw("CONCAT(COALESCE(a.first_name, ''), ' ', COALESCE(a.last_name, ''))"),
            'upload_date' => 'uf.CreatedOn',
        ];

        $sortColumn = $request->get('sort_column', 'upload_date');
        $sortDirection = strtolower($request->get('sort_direction', 'desc')) === 'asc' ? 'asc' : 'desc';
        $column = array_key_exists($sortColumn, $allowedSorts) ? $sortColumn : 'upload_date';
        $direction = $sortDirection;

        $query = DB::table('upload_file_new as uf')
            ->leftJoin('imported_file as if', 'uf.Id', '=', 'if.UploadFileId')
            ->leftJoin('school_years as sy', 'if.SchoolYearId', '=', 'sy.school_year_id')
            ->leftJoin('campuses as c', 'if.CampusId', '=', 'c.campus_id')
            ->leftJoin('admin as a', 'uf.CreatedBy', '=', 'a.admin_id')
            ->select(
                'uf.Id as upload_id',
                'uf.Filename as file_name',
                'uf.FileType',
                'uf.Filesize',
                'uf.CreatedOn as upload_date',
                'uf.CreatedBy',
                'sy.school_year',
                'c.campus_name',
                'if.SchoolYearId as school_year_id',
                'if.CampusId as campus_id',
                'if.isShow as isShow',
                'if.Id as ImportedFileId',
                DB::raw("CONCAT(COALESCE(a.first_name, ''), ' ', COALESCE(a.last_name, '')) as uploader_name")
            );

        // Filter by school year from Imported_File
        if ($request->filled('school_year')) {
            $query->where('if.SchoolYearId', $request->school_year);
        }

        // Filter by campus from Imported_File
        if ($request->filled('campus')) {
            $query->where('if.CampusId', $request->campus);
        }

        // Apply sorting
        if ($column === 'uploader') {
            $query->orderByRaw("CONCAT(COALESCE(a.first_name, ''), ' ', COALESCE(a.last_name, '')) $direction");
        } else {
            $query->orderBy($allowedSorts[$column], $direction);
        }

        $files = $query->paginate(10);
        
        // Get reference data for filters
        $schoolYears = DB::table('school_years')->get();
        $campuses = DB::table('campuses')->get();

        return view('statistics.maintenance', compact(
            'files',
            'schoolYears',
            'campuses',
            'column',
            'direction'
        ));
    }

    /**
     * Show one file's details (modal or full page).
     */
    public function show(Request $request, $upload_id)
    {
        try {
            Log::info('Show method called for upload_id: ' . $upload_id);
            
            // Get file details from Upload_File_new table
            $file = DB::table('upload_file_new as uf')
                ->leftJoin('imported_file as if', 'uf.Id', '=', 'if.UploadFileId')
                ->leftJoin('template as t', 'if.TemplateId', '=', 't.Id')
                ->leftJoin('school_years as sy', 'if.SchoolYearId', '=', 'sy.school_year_id')
                ->leftJoin('campuses as c', 'if.CampusId', '=', 'c.campus_id')
                ->leftJoin('admin as a', 'uf.CreatedBy', '=', 'a.admin_id')
                ->select(
                    'uf.Id as upload_id',
                    'uf.Filename as file_name',
                    'uf.FileType as file_type',
                    'uf.Filesize as file_size',
                    'uf.CreatedOn as upload_date',
                    'uf.CreatedBy',
                    'sy.school_year',
                    'c.campus_name',
                    'if.Id as imported_file_id',
                    'if.isShow as is_show',
                    'if.Id as ImportedFileId',
                    DB::raw("'completed' as import_status"),
                    't.Name as template_name',
                    DB::raw("CONCAT(COALESCE(a.first_name, ''), ' ', COALESCE(a.last_name, '')) as uploader_name")
                )
                ->where('uf.Id', $upload_id)
                ->first();

            Log::info('File found: ' . ($file ? 'Yes' : 'No'));

            if (!$file) {
                return $request->ajax()
                    ? response()->json(['error' => 'File not found.'], 404)
                    : abort(404, 'File not found.');
            }

            // Log the document view event
            \App\Models\CentralizedAuditLog::logView(
                'upload_file',
                $upload_id,
                $file->file_name ?: 'Unknown File'
            );

            // Determine data type based on template name
            $isGraduationTemplate = false;
            $isGenderTemplate = false;
            if ($file->template_name) {
                $templateName = strtolower($file->template_name);
                $isGraduationTemplate = str_contains($templateName, 'graduation') || str_contains($templateName, 'graduate');
                $isGenderTemplate = str_contains($templateName, 'gender');
            }

            $enrollments = collect();
            $graduations = collect();
            $genders = collect();

            if ($file->imported_file_id) {
                if ($isGraduationTemplate) {
                    // Get graduation data for this file with program names
                    Log::info('Getting graduation data for imported_file_id: ' . $file->imported_file_id);
                    
                    $graduations = DB::table('graduate as g')
                        ->leftJoin('programs as p', 'g.ProgramId', '=', 'p.Id')
                        ->select(
                            'g.GraduateCount',
                            'g.GraduatePercentage',
                            'p.Name as ProgramName'
                        )
                        ->where('g.ImportedFileId', $file->imported_file_id)
                        ->orderBy('p.Name')
                        ->get();
                    
                    Log::info('Graduation records found: ' . $graduations->count());
                } elseif ($isGenderTemplate) {
                    // Get gender data for this file with program names
                    Log::info('Getting gender data for imported_file_id: ' . $file->imported_file_id);
                    
                    $genders = DB::table('gender as g')
                        ->leftJoin('programs as p', 'g.ProgramId', '=', 'p.Id')
                        ->select(
                            'g.MaleCount',
                            'g.MalePercentage',
                            'g.FemaleCount',
                            'g.FemalePercentage',
                            'g.GrandTotal',
                            'g.GrandPercentage',
                            'p.Name as program_name'
                        )
                        ->where('g.ImportedFileId', $file->imported_file_id)
                        ->orderBy('p.Name')
                        ->get();
                    
                    Log::info('Gender records found: ' . $genders->count());
                } else {
                    // Get enrollment data for this file with program names
                    Log::info('Getting enrollments for imported_file_id: ' . $file->imported_file_id);
                    
                    // Get enrollment data using ONLY the correct ImportedFileId (no range logic)
                    $enrollments = DB::table('enrollment as e')
                        ->leftJoin('programs as p', 'e.ProgramId', '=', 'p.Id')
                        ->select(
                            'e.EnrollmentCount',
                            'e.EnrollmentPercentage',
                            'p.Name as ProgramName'
                        )
                        ->where('e.ImportedFileId', $file->imported_file_id)
                        ->orderBy('p.Name')
                        ->get();
                    
                    Log::info('Enrollment records found for ImportedFileId ' . $file->imported_file_id . ': ' . $enrollments->count());
                    
                    Log::info('Total enrollments found: ' . $enrollments->count());
                }
            }

            if ($request->ajax()) {
                // Pass variables with names expected by the modal view
                $isGraduateTemplate = $isGraduationTemplate; // Alias for modal view compatibility
                $graduate = $graduations; // Alias for modal view compatibility
                return view('statistics.modal_view', compact('file', 'enrollments', 'graduations', 'genders', 'isGraduationTemplate', 'isGenderTemplate', 'isGraduateTemplate', 'graduate'));
            }

            // Get file details
            $file = DB::table('upload_file_new as uf')
                ->join('imported_file as if', 'uf.Id', '=', 'if.UploadFileId')
                ->join('template as t', 'if.TemplateId', '=', 't.Id')
                ->join('school_years as sy', 'if.SchoolYearId', '=', 'sy.school_year_id')
                ->join('dimsemester as sem', 'if.SemesterId', '=', 'sem.semester_id')
                ->join('campuses as c', 'if.CampusId', '=', 'c.campus_id')
                ->leftJoin('admins as a', 'uf.UploadedBy', '=', 'a.id')
                ->where('uf.Id', $upload_id)
                ->select([
                    'uf.*',
                    'if.Id as imported_file_id',
                    't.Name as template_name',
                    'sy.school_year',
                    'sem.semester_type',
                    'c.campus_name',
                    DB::raw("CONCAT(COALESCE(a.first_name, ''), ' ', COALESCE(a.last_name, '')) as uploader_name")
                ])->first();

            if (!$file) {
                return response()->json(['error' => 'File not found'], 404);
            }

            // Determine template types
            $templateName = strtolower($file->template_name);
            $isGraduationTemplate = str_contains($templateName, 'graduation') || str_contains($templateName, 'graduate');
            $isGenderTemplate = str_contains($templateName, 'gender');
            $isEnrollmentTemplate = str_contains($templateName, 'enrollment');

            // Get data based on template type
            $enrollments = collect();
            $graduations = collect();
            $genders = collect();

            if ($isEnrollmentTemplate) {
                $enrollments = DB::table('enrollment')
                    ->join('programs', 'enrollment.ProgramId', '=', 'programs.Id')
                    ->where('enrollment.ImportedFileId', $file->imported_file_id)
                    ->select('programs.Name as program_name', 'enrollment.*')
                    ->get();
            } elseif ($isGraduationTemplate) {
                $graduations = DB::table('graduate')
                    ->join('programs', 'graduate.ProgramId', '=', 'programs.Id')
                    ->where('graduate.ImportedFileId', $file->imported_file_id)
                    ->select('programs.Name as program_name', 'graduate.*')
                    ->get();
            } elseif ($isGenderTemplate) {
                $genders = DB::table('gender')
                    ->join('programs', 'gender.ProgramId', '=', 'programs.Id')
                    ->where('gender.ImportedFileId', $file->imported_file_id)
                    ->select('programs.Name as program_name', 'gender.*')
                    ->get();
            }

            // Pass variables with names expected by the show view as well
            $isGraduateTemplate = $isGraduationTemplate; // Alias for view compatibility
            $graduate = $graduations; // Alias for view compatibility
            return view('statistics.show', compact('file', 'enrollments', 'graduations', 'genders', 'isGraduationTemplate', 'isGenderTemplate', 'isGraduateTemplate', 'graduate'));
        } catch (\Exception $e) {
        } catch (\Exception $e) {
            Log::error('Error in show method: ' . $e->getMessage());
            return $request->ajax()
                ? response()->json(['error' => 'Error loading file details.'], 500)
                : abort(500, 'Error loading file details.');
        }
    }

    /**
     * Show the edit form.
     */
    public function edit(Request $request, $upload)
    {
        $file = UploadFile::with([
            'semester',
            'admin.campus',
            'schoolYear',
            'campus'
        ])->find($upload);

        if (!$file) {
            return response()->json(['error'=>'File not found.'],404);
        }
        $statistics = Statistic::where('upload_id',$upload)->get()->toArray();
        $dimensions = [
            'school_years'=>DB::table('school_years')->get(),
            'year_levels' =>DB::table('year_levels')->get(),
            'degrees'     =>DB::table('degrees')->get(),
            'programs'    =>DB::table('programs')->get(),
            'campuses'    =>DB::table('campuses')->get(),
            'semesters'   =>DB::table('dimsemester')->get(),
        ];

        $data = array_merge(compact('file','statistics'), $dimensions);
        $view = $request->ajax()
            ? 'statistics.edit_modal'
            : 'statistics.edit';

        return view($view, $data);
    }

    /**
     * Update file details by replacing it with a new file upload.
     */
    public function update(Request $request, $upload_id)
    {
        try {
            // Validate the uploaded file
            $request->validate([
                'excel_file' => 'required|file|mimes:xlsx,xls,csv|max:10240', // 10MB max
            ]);

            // Get the current file record from upload_file_new
            $currentFile = DB::table('upload_file_new')
                ->where('Id', $upload_id)
                ->first();

            if (!$currentFile) {
                return redirect()->route('statistics.maintenance')
                    ->withErrors(['file' => 'File not found.']);
            }

            // Get the imported_file record to preserve metadata
            $importedFile = DB::table('imported_file')
                ->where('UploadFileId', $upload_id)
                ->first();

            // Store old data for audit logging
            $oldData = [
                'upload_id' => $upload_id,
                'filename' => $currentFile->Filename,
                'filesize' => $currentFile->Filesize,
            ];

            // Store the new file
            $uploadedFile = $request->file('excel_file');
            $filename = $uploadedFile->getClientOriginalName();
            $filesize = $uploadedFile->getSize();
            $filePath = $uploadedFile->store('uploads', 'public');

            // If there's an imported_file record, validate the new file before updating
            if ($importedFile) {
                try {
                    // Validate the new file against the template
                    $this->validateUploadedFile($uploadedFile, $importedFile);
                } catch (\Exception $e) {
                    Log::error('File validation failed: ' . $e->getMessage());
                    
                    // Parse validation errors like upload-statistics does
                    $errorMessage = $e->getMessage();
                    $errors = [];
                    
                    if (str_contains($errorMessage, 'missing required columns') || 
                        str_contains($errorMessage, 'Required columns') ||
                        str_contains($errorMessage, 'Unsupported template')) {
                        $errors[] = 'File structure validation failed: ' . $errorMessage;
                    } elseif (str_contains($errorMessage, 'Some programs in your file were not recognized') ||
                             str_contains($errorMessage, 'do not exist in the database') ||
                             str_contains($errorMessage, 'Program validation failed')) {
                        // Use the detailed error message as-is for program validation
                        $errors[] = $errorMessage;
                    } else {
                        $errors[] = 'File validation failed: ' . $errorMessage;
                    }
                    
                    return redirect()->route('statistics.maintenance')
                        ->withErrors($errors);
                }
            }

            // Update the upload_file_new record (only update columns that exist)
            DB::table('upload_file_new')
                ->where('Id', $upload_id)
                ->update([
                    'Filename' => $filename,
                    'FileType' => $uploadedFile->getClientMimeType(),
                    'Filesize' => $filesize,
                ]);

            // If there's an imported_file record, we need to re-process the data
            if ($importedFile) {
                // Clear existing enrollment and graduation data for this imported file
                DB::table('enrollment')->where('ImportedFileId', $importedFile->Id)->delete();
                DB::table('graduate')->where('ImportedFileId', $importedFile->Id)->delete();

                // Re-process the Excel file data
                try {
                    $this->processUploadedFileData($uploadedFile, $importedFile);
                    Log::info('File updated and data reprocessed successfully for ImportedFileId: ' . $importedFile->Id);
                } catch (\Exception $e) {
                    Log::error('Failed to reprocess data: ' . $e->getMessage());
                    
                    // For processing errors after file is already updated, continue anyway
                    Log::warning('Data processing failed but file was updated successfully');
                }
            }

            // Log the update
            \App\Models\CentralizedAuditLog::logEvent(
                'upload_file_new',
                'UPDATE',
                $oldData,
                [
                    'upload_id' => $upload_id,
                    'filename' => $filename,
                    'filesize' => $filesize,
                ],
                auth()->guard('admin')->id(),
                "File replaced: {$filename} - Updated via Maintenance interface"
            );

            return redirect()->route('statistics.maintenance')
                ->with('success', 'File updated successfully.');

        } catch (\Illuminate\Validation\ValidationException $e) {
            // Handle Laravel validation errors like upload-statistics
            return redirect()->route('statistics.maintenance')
                ->withErrors($e->validator)
                ->withInput();
        } catch (\Exception $e) {
            Log::error('File update failed: ' . $e->getMessage());
            
            return redirect()->route('statistics.maintenance')
                ->withErrors(['file' => 'Failed to update file: ' . $e->getMessage()]);
        }
    }

    /**
     * Validate uploaded file before processing (similar to upload-statistics validation)
     */
    private function validateUploadedFile($file, $importedFile)
    {
        // Get template information
        $template = DB::table('template')->where('Id', $importedFile->TemplateId)->first();
        if (!$template) {
            throw new \Exception("Template not found with ID: {$importedFile->TemplateId}");
        }

        // Load Excel file
        $spreadsheet = \PhpOffice\PhpSpreadsheet\IOFactory::load($file->getPathname());
        $worksheet = $spreadsheet->getActiveSheet();
        $rows = $worksheet->toArray();

        if (count($rows) < 2) {
            throw new \Exception("Excel file must have at least a header row and one data row");
        }

        // Validate file structure matches template
        $this->validateFileStructure($rows, $template);

        // Validate program data
        $this->validateProgramData($rows, $template);
    }

    /**
     * Process uploaded file data for enrollment/graduation/gender
     */
    private function processUploadedFileData($file, $importedFile)
    {
        try {
            // Get template information
            $template = DB::table('template')->where('Id', $importedFile->TemplateId)->first();
            if (!$template) {
                throw new \Exception("Template not found with ID: {$importedFile->TemplateId}");
            }

            // Load Excel file
            $spreadsheet = \PhpOffice\PhpSpreadsheet\IOFactory::load($file->getPathname());
            $worksheet = $spreadsheet->getActiveSheet();
            $rows = $worksheet->toArray();

            if (count($rows) < 2) {
                throw new \Exception("Excel file must have at least a header row and one data row");
            }

            // Validate file structure matches template
            $this->validateFileStructure($rows, $template);

            // Validate program data
            $this->validateProgramData($rows, $template);

            // Remove header row
            $dataRows = array_slice($rows, 1);
            
            $templateName = strtolower($template->Name);
            $recordsCreated = 0;
            
            if (str_contains($templateName, 'enrollment')) {
                $this->processEnrollmentDataSimple($dataRows, $importedFile->Id, $recordsCreated);
            } elseif (str_contains($templateName, 'graduation') || str_contains($templateName, 'graduate')) {
                $this->processGraduationDataSimple($dataRows, $importedFile->Id, $recordsCreated);
            } elseif (str_contains($templateName, 'gender')) {
                $this->processGenderDataSimple($dataRows, $importedFile->Id, $recordsCreated);
            } else {
                throw new \Exception("Unsupported template type: {$template->Name}");
            }

            Log::info("Data processing completed: {$recordsCreated} records created");
            
        } catch (\Exception $e) {
            Log::error('Data processing error: ' . $e->getMessage());
            throw $e;
        }
    }

    /**
     * Simple enrollment data processing
     */
    private function processEnrollmentDataSimple($dataRows, $importedFileId, &$recordsCreated)
    {
        Log::info("Starting enrollment data processing", [
            'imported_file_id' => $importedFileId,
            'total_rows' => count($dataRows)
        ]);

        foreach ($dataRows as $rowIndex => $row) {
            // Skip empty rows
            if (empty(array_filter($row))) {
                Log::debug("Skipping empty row", ['row_index' => $rowIndex]);
                continue;
            }

            // Extract and clean program name
            $programName = $this->cleanProgramName($row[0] ?? '');
            if (empty($programName)) {
                Log::debug("Skipping row with empty program name", ['row_index' => $rowIndex]);
                continue;
            }

            // Skip non-program rows (campus names, totals, etc.)
            if ($this->shouldSkipRow($programName)) {
                Log::debug("Skipping non-program row", ['row_index' => $rowIndex, 'program_name' => $programName]);
                continue;
            }

            // Find program using flexible matching (like DataUploadController)
            $program = $this->findProgram($programName, $rowIndex + 2);
            if (!$program) {
                Log::warning("Program not found during processing", [
                    'row_index' => $rowIndex,
                    'program_name' => $programName
                ]);
                continue;
            }

            Log::info("Processing enrollment for program", [
                'row_index' => $rowIndex,
                'program_name' => $programName,
                'matched_program' => $program->Name,
                'program_id' => $program->Id
            ]);

            // Parse numeric values more carefully (like DataUploadController)
            $enrollmentCount = $this->parseNumericValue($row[1] ?? 0);
            $enrollmentPercentage = $this->parseNumericValue($row[2] ?? 0, true); // true for percentage
            
            // Ensure percentage is within valid range
            if ($enrollmentPercentage > 100) {
                $enrollmentPercentage = 0;
            }

            $enrollmentData = [
                'ImportedFileId' => $importedFileId,
                'ProgramId' => $program->Id,
                'EnrollmentCount' => $enrollmentCount,
                'EnrollmentPercentage' => $enrollmentPercentage,
                'CreatedBy' => auth()->guard('admin')->id() ?? 1,
                'CreatedOn' => now()
            ];

            try {
                DB::table('enrollment')->insert($enrollmentData);
                $recordsCreated++;
                Log::debug("Enrollment record created", ['program_id' => $program->Id, 'count' => $enrollmentCount]);
            } catch (\Exception $e) {
                Log::error("Failed to insert enrollment record", [
                    'error' => $e->getMessage(),
                    'data' => $enrollmentData
                ]);
                throw $e;
            }
        }

        Log::info("Enrollment processing completed", [
            'records_created' => $recordsCreated,
            'imported_file_id' => $importedFileId
        ]);
    }

    /**
     * Simple graduation data processing
     */
    private function processGraduationDataSimple($dataRows, $importedFileId, &$recordsCreated)
    {
        foreach ($dataRows as $rowIndex => $row) {
            // Skip empty rows
            if (empty(array_filter($row))) {
                continue;
            }

            $programName = $this->cleanProgramName($row[0] ?? '');
            
            // Skip rows that don't look like program data
            if (empty($programName) || $this->shouldSkipRow($programName)) {
                continue;
            }

            // Find program using dynamic matching
            $program = $this->findProgram($programName, $rowIndex);
            if (!$program) {
                Log::warning("Program not found for graduation row {$rowIndex}", ['program_name' => $programName]);
                continue;
            }

            // Parse graduation data
            $graduateCount = $this->parseNumericValue($row[1] ?? 0);
            $graduatePercentage = $this->parseNumericValue($row[2] ?? 0, true);

            // Insert into graduate table
            DB::table('graduate')->insert([
                'ImportedFileId' => $importedFileId,
                'ProgramId' => $program->Id,
                'GraduateCount' => $graduateCount,
                'GraduatePercentage' => $graduatePercentage,
                'CreatedBy' => Auth::guard('admin')->id(),
                'CreatedOn' => now(),
            ]);

            $recordsCreated++;
        }
    }

    /**
     * Simple gender data processing
     */
    private function processGenderDataSimple($dataRows, $importedFileId, &$recordsCreated)
    {
        Log::info("Starting gender data processing", [
            'imported_file_id' => $importedFileId,
            'total_rows' => count($dataRows)
        ]);

        foreach ($dataRows as $rowIndex => $row) {
            // Skip empty rows
            if (empty(array_filter($row))) {
                continue;
            }

            $programName = $this->cleanProgramName($row[0] ?? '');
            
            // Skip rows that don't look like program data
            if (empty($programName) || $this->shouldSkipRow($programName)) {
                Log::info("Skipping gender row {$rowIndex}", ['reason' => 'Invalid program name', 'program_name' => $programName]);
                continue;
            }

            // Find program using dynamic matching
            $program = $this->findProgram($programName, $rowIndex);
            if (!$program) {
                Log::warning("Program not found for gender row {$rowIndex}", ['program_name' => $programName]);
                continue;
            }

            // Parse gender data - Expected columns: Program, MaleCount, MalePercentage, FemaleCount, FemalePercentage
            $maleCount = $this->parseNumericValue($row[1] ?? 0);
            $malePercentageRaw = $this->parseNumericValue($row[2] ?? 0, true);
            $femaleCount = $this->parseNumericValue($row[3] ?? 0);
            $femalePercentageRaw = $this->parseNumericValue($row[4] ?? 0, true);

            // Calculate Grand Total and improved percentages
            $grandTotal = $maleCount + $femaleCount;
            $malePercentage = $grandTotal > 0 ? round(($maleCount / $grandTotal) * 100, 2) : 0;
            $femalePercentage = $grandTotal > 0 ? round(($femaleCount / $grandTotal) * 100, 2) : 0;
            $grandPercentage = 100.00; // Always 100% for the grand total

            // Insert into gender table
            DB::table('gender')->insert([
                'ImportedFileId' => $importedFileId,
                'ProgramId' => $program->Id,
                'MaleCount' => $maleCount,
                'MalePercentage' => $malePercentage,
                'FemaleCount' => $femaleCount,
                'FemalePercentage' => $femalePercentage,
                'GrandTotal' => $grandTotal,
                'GrandPercentage' => $grandPercentage,
                'CreatedBy' => Auth::guard('admin')->id(),
                'CreatedOn' => now(),
            ]);

            $recordsCreated++;

            Log::info("Gender record created", [
                'row_index' => $rowIndex,
                'program_id' => $program->Id,
                'program_name' => $program->Name,
                'male_count' => $maleCount,
                'female_count' => $femaleCount,
                'grand_total' => $grandTotal
            ]);
        }

        Log::info("Gender processing completed", [
            'records_created' => $recordsCreated,
            'imported_file_id' => $importedFileId
        ]);
    }

    /**
     * Check if a row should be skipped (not a program row) - like DataUploadController
     */
    private function shouldSkipRow($programName)
    {
        // Skip common non-program rows using regex patterns like DataUploadController
        $skipPatterns = [
            '/^total$/i',
            '/^grand total$/i',
            '/^subtotal$/i',
            '/^sub-total$/i',
            '/^sub total$/i',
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
     * Clean program name by removing extra whitespace and special characters
     */
    private function cleanProgramName($programName)
    {
        return trim($programName);
    }

    /**
     * Parse numeric values from Excel cells, handling various formats (like DataUploadController)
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
     * Find program by name using dynamic learning approach
     */
    private function findProgram($programName, $rowIndex = null)
    {
        return $this->dynamicProgramMatching->findProgram($programName, $rowIndex);
    }

    /**
     * Validate file structure matches template requirements
     */
    private function validateFileStructure($rows, $template)
    {
        $templateName = strtolower($template->Name);
        $headerRow = $rows[0];
        $headerRowNorm = array_map(function($col) {
            return strtolower(trim($col));
        }, $headerRow);

        if (str_contains($templateName, 'enrollment')) {
            // Required columns for enrollment template
            $requiredColumns = [
                'programid' => ['programid', 'programs', 'program'],
                'enrollmentcount' => ['enrollmentcount', 'enrollment no.', 'count', 'enrollment'],
                'enrollmentpercentage' => ['enrollmentpercentage', 'enrollment %', 'percentage', '%']
            ];

            $this->validateRequiredColumns($requiredColumns, $headerRowNorm, $headerRow);

        } elseif (str_contains($templateName, 'graduation') || str_contains($templateName, 'graduate')) {
            // Required columns for graduation template  
            $requiredColumns = [
                'programid' => ['programid', 'programs', 'program'],
                'midyear' => ['midyear', 'mid-year', 'mid year', 'midyearcount'],
                'endyear' => ['endyear', 'end-year', 'end year', 'endyearcount']
            ];

            $this->validateRequiredColumns($requiredColumns, $headerRowNorm, $headerRow);

        } elseif (str_contains($templateName, 'gender')) {
            // Required columns for gender template - Gender template uses program name in first column, not programid
            $requiredColumns = [
                'malecount' => ['malecount', 'male count'],
                'malepercentage' => ['malepercentage', 'male %', 'male percentage'],
                'femalecount' => ['femalecount', 'female count'],
                'femalepercentage' => ['femalepercentage', 'female %', 'female percentage']
            ];

            $this->validateRequiredColumns($requiredColumns, $headerRowNorm, $headerRow);
        }
    }

    /**
     * Validate required columns exist in header
     */
    private function validateRequiredColumns($requiredColumns, $headerRowNorm, $headerRow)
    {
        $missingColumns = [];
        
        foreach ($requiredColumns as $key => $alternates) {
            $found = false;
            foreach ($alternates as $alt) {
                if (in_array($alt, $headerRowNorm)) {
                    $found = true;
                    break;
                }
            }
            if (!$found) {
                $missingColumns[] = $key;
            }
        }

        if (!empty($missingColumns)) {
            throw new \Exception(
                'The uploaded file is missing required columns: ' . implode(', ', $missingColumns) . 
                '. Found columns: ' . implode(', ', $headerRow)
            );
        }
    }

    /**
     * Validate program data exists in database using dynamic program matching
     */
    private function validateProgramData($rows, $template)
    {
        $templateName = strtolower($template->Name);
        $dataRows = array_slice($rows, 1); // Skip header

        // Get campus names to skip them
        $campusNames = DB::table('campuses')
            ->pluck('campus_name')
            ->map(function($name) { 
                return strtolower(trim($name)); 
            })
            ->toArray();

        $summaryLabels = ['total', 'sub-total', 'subtotal', 'sub total', 'grand total'];
        $invalidPrograms = [];

        foreach ($dataRows as $rowIndex => $row) {
            // Get program name from first column
            $programName = trim($row[0] ?? '');
            if (empty($programName)) {
                continue;
            }

            $lowerProgramName = strtolower($programName);

            // Skip campus names
            if (in_array($lowerProgramName, $campusNames)) {
                continue;
            }

            // Skip summary labels
            $skipRow = false;
            foreach ($summaryLabels as $label) {
                if (str_contains($lowerProgramName, $label)) {
                    $skipRow = true;
                    break;
                }
            }
            if ($skipRow) {
                continue;
            }

            // Use dynamic program matching service to find program
            $matchedProgram = $this->findProgram($programName, $rowIndex);
            
            if (!$matchedProgram) {
                $invalidPrograms[] = $programName;
                
                Log::warning('Program validation failed - no match found', [
                    'program_name' => $programName,
                    'row_index' => $rowIndex,
                    'similar_programs' => DB::table('programs')
                        ->where('Name', 'like', '%' . substr($programName, 0, 20) . '%')
                        ->limit(5)
                        ->pluck('Name')
                        ->toArray()
                ]);
            } else {
                Log::info('Program validation passed', [
                    'input_program' => $programName,
                    'matched_program' => $matchedProgram->Name,
                    'program_id' => $matchedProgram->Id
                ]);
            }
        }

        if (!empty($invalidPrograms)) {
            // Limit to first 5 invalid programs to avoid overwhelming error message
            $displayPrograms = array_slice($invalidPrograms, 0, 5);
            
            // Create user-friendly error message
            $errorMessage = "Some programs in your file were not recognized in our system. This could be due to:\n";
            $errorMessage .= "• Spelling differences or typos\n";
            $errorMessage .= "• Missing programs in the database\n";
            $errorMessage .= "• Formatting variations (extra spaces, punctuation, etc.)\n\n";
            $errorMessage .= "Programs that need attention:\n";
            
            foreach ($displayPrograms as $program) {
                $errorMessage .= "• " . $program . "\n";
            }
            
            if (count($invalidPrograms) > 5) {
                $errorMessage .= "• ... and " . (count($invalidPrograms) - 5) . " more programs\n";
            }
            
            $errorMessage .= "\nPlease contact your system administrator to add these programs to the database, or verify the program names in your Excel file match exactly with the existing programs.";
            
            throw new \Exception($errorMessage);
        }
    }

    /**
     * Permanently delete one file & its related data from new tables.
     */
    public function destroy($upload_id)
    {
        try {
            // Start transaction for data integrity
            DB::beginTransaction();

            // Temporarily disable foreign key checks
            DB::statement('SET FOREIGN_KEY_CHECKS=0;');

            // Get the upload file data for audit log
            $uploadFile = DB::table('upload_file_new')->where('Id', $upload_id)->first();
            
            if (!$uploadFile) {
                return redirect()->route('statistics.maintenance')
                    ->with('error', 'File not found.');
            }

            $old = (array) $uploadFile;

            Log::info("Starting delete operation for upload file ID: {$upload_id}");

            // Now we can accurately find imported_file records using the UploadFileId foreign key
            $importedFiles = DB::table('imported_file')->where('UploadFileId', $upload_id)->get();
            Log::info("Found " . count($importedFiles) . " imported files to delete");


            // Determine template type (Enrollment or Graduation)

            $template = null;
            if (!empty($importedFiles[0])) {
                $template = DB::table('template')->where('Id', $importedFiles[0]->TemplateId)->first();
            }
            $templateName = $template ? $template->Name : 'UNKNOWN';
            Log::info("Template name for deletion: {$templateName}");

            $totalEnrollmentsDeleted = 0;
            $totalGraduatesDeleted = 0;
            foreach ($importedFiles as $importedFile) {
                Log::info("Processing imported file ID: {$importedFile->Id}");
                // Delete enrollment records
                $deletedEnrollments = DB::table('enrollment')
                    ->where('ImportedFileId', $importedFile->Id)
                    ->delete();
                $totalEnrollmentsDeleted += $deletedEnrollments;
                Log::info("Deleted {$deletedEnrollments} enrollment records for imported file ID: {$importedFile->Id}");

                // Always attempt to delete graduate records for this imported file
                $graduateCount = DB::table('graduate')->where('ImportedFileId', $importedFile->Id)->count();
                Log::info("Found {$graduateCount} graduate records for imported file ID: {$importedFile->Id}");
                $deletedGraduates = DB::table('graduate')
                    ->where('ImportedFileId', $importedFile->Id)
                    ->delete();
                $totalGraduatesDeleted += $deletedGraduates;
                Log::info("Deleted {$deletedGraduates} graduate records for imported file ID: {$importedFile->Id}");
            }

            // Delete the imported_file records
            $deletedImportedFiles = DB::table('imported_file')->where('UploadFileId', $upload_id)->delete();
            Log::info("Deleted {$deletedImportedFiles} imported file records for upload file ID: {$upload_id}");

            // Finally, delete the upload file record
            $deletedUploadFile = DB::table('upload_file_new')->where('Id', $upload_id)->delete();
            Log::info("Deleted upload file record. Rows affected: {$deletedUploadFile}");

            // Log the deletion with enhanced details
            $fileName = $uploadFile->Filename ?? "File ID: {$upload_id}";
            $deleteMsg = "File deleted: {$fileName} - Removed {$totalEnrollmentsDeleted} enrollment records, {$totalGraduatesDeleted} graduate records, and {$deletedImportedFiles} imported files";
            \App\Models\CentralizedAuditLog::logEvent(
                'upload_file_new',
                'DELETE',
                $old,
                null,
                auth()->guard('admin')->id(),
                $deleteMsg
            );

            // Re-enable foreign key checks
            DB::statement('SET FOREIGN_KEY_CHECKS=1;');

            DB::commit();
            Log::info("Transaction committed successfully. Total deleted: {$totalEnrollmentsDeleted} enrollments, {$totalGraduatesDeleted} graduates, {$deletedImportedFiles} imported files, {$deletedUploadFile} upload file");

            return redirect()->route('statistics.maintenance')
                ->with('success', "File and all related data deleted successfully. (Deleted: {$totalEnrollmentsDeleted} enrollment records, {$totalGraduatesDeleted} graduate records, {$deletedImportedFiles} imported files)");

        } catch (\Exception $e) {
            // Re-enable foreign key checks even on error
            DB::statement('SET FOREIGN_KEY_CHECKS=1;');
            DB::rollBack();
            Log::error("Delete operation failed: " . $e->getMessage());
            Log::error("Stack trace: " . $e->getTraceAsString());
            
            return redirect()->route('statistics.maintenance')
                ->with('error', 'Error deleting file: ' . $e->getMessage());
        }
    }

    /**
     * Detailed report page + export buttons.
     */
    public function details($upload_id)
    {
        $file  = UploadFile::findOrFail($upload_id);
        $statistics = $file->statistics()
                           ->with(['schoolYear','yearLevel','degree','program','campus'])
                           ->get();
        $post  = bulletinModel::where('upload_id',$upload_id)->first();

        // pass exactly the variables your Blade uses:
        return view('statistics.details', [
            'upload'     => $file,
            'statistics' => $statistics,
            'post'       => $post
        ]);
    }

    /**
     * Export stats as Excel.
     */
    public function exportExcel($upload_id)
    {
        // Get file info for audit log
        $file = UploadFile::findOrFail($upload_id);
        
        // Log the export action
        \App\Models\CentralizedAuditLog::logDownload(
            'statistics',
            "{$file->filename} (Excel format)",
            auth()->guard('admin')->id()
        );
        
        return Excel::download(
            new StatsExport($upload_id),
            "statistics_{$upload_id}.xlsx"
        );
    }

    /**
     * Export full report as PDF.
     */
    public function exportPdf($upload_id)
    {
        // load the UploadFile as $upload
        $upload = UploadFile::findOrFail($upload_id);

        // Log the export action
        \App\Models\CentralizedAuditLog::logDownload(
            'statistics',
            "{$upload->filename} (PDF format)",
            auth()->guard('admin')->id()
        );

        // pull in the related statistics
        $statistics = $upload
            ->statistics()
            ->with(['schoolYear','yearLevel','degree','program','campus'])
            ->get();

        // optional bulletin post
        $post = bulletinModel::where('upload_id',$upload_id)->first();

        // pass *exactly* the variables your Blade expects:
        $pdf = Pdf::loadView('exports.pdf', [
            'upload'     => $upload,
            'statistics' => $statistics,
            'post'       => $post,
        ])->setPaper('a4','portrait');

        return $pdf->download("report_{$upload_id}.pdf");
    }

    /**
     * Show the graduation data table.
     */
    public function graduationTable()
    {
        $statistics = \App\Models\Statistic::with([
            'schoolYear', 'yearLevel', 'degree', 'program', 'campus'
        ])->orderBy('school_year_id', 'desc')->get();

        return view('statistics.graduation-table', compact('statistics'));
    }

    /**
     * Show the gender data table.
     */
    public function genderTable()
    {
        $statistics = \App\Models\Statistic::with([
            'schoolYear', 'yearLevel', 'degree', 'program', 'campus'
        ])->orderBy('school_year_id', 'desc')->get();

        return view('statistics.gender-table', compact('statistics'));
    }

    /**
     * Show the enrollment data table.
     */
    public function enrollmentTable()
    {
        // Get enrollment data from the new Enrollment table with detailed information
        $enrollments = DB::table('enrollment')
            ->leftJoin('programs', 'enrollment.ProgramId', '=', 'programs.Id')
            ->leftJoin('imported_file', 'enrollment.ImportedFileId', '=', 'imported_file.Id')
            ->leftJoin('upload_file_new', 'imported_file.UploadFileId', '=', 'upload_file_new.Id')
            ->leftJoin('school_years', 'upload_file_new.SchoolYearId', '=', 'school_years.school_year_id')
            ->leftJoin('campuses', 'upload_file_new.CampusId', '=', 'campuses.campus_id')
            ->leftJoin('template', 'imported_file.TemplateId', '=', 'template.Id')
            ->select([
                'enrollment.ImportedFileId',
                'enrollment.EnrollmentCount',
                'enrollment.EnrollmentPercentage',
                'enrollment.CreatedOn',
                'programs.Name as program_name',
                'programs.Code as program_code',
                'school_years.school_year',
                'campuses.campus_name',
                'upload_file_new.FileName',
                'upload_file_new.UploadDate',
                'template.Name as template_name'
            ])
            ->orderBy('upload_file_new.UploadDate', 'desc')
            ->get();

        // Note: Due to database constraints, each uploaded file currently creates one enrollment record
        // that may represent aggregated data from multiple programs in the Excel file.
        // Individual program breakdowns are logged in the application logs.

        return view('statistics.enrollment-table', compact('enrollments'));
    }


    public function enrollment()
    {
        // Get enrollment data from the new Enrollment table  
        $data = DB::table('enrollment')
            ->leftJoin('programs', 'enrollment.ProgramId', '=', 'programs.Id')
            ->leftJoin('imported_file', 'enrollment.ImportedFileId', '=', 'imported_file.Id')
            ->leftJoin('upload_file_new', 'imported_file.UploadFileId', '=', 'upload_file_new.Id')
            ->leftJoin('school_years', 'upload_file_new.SchoolYearId', '=', 'school_years.school_year_id')
            ->leftJoin('campuses', 'upload_file_new.CampusId', '=', 'campuses.campus_id')
            ->select([
                'enrollment.EnrollmentCount',
                'enrollment.EnrollmentPercentage',
                'programs.Name as program_name',
                'school_years.school_year',
                'campuses.campus_name',
                'upload_file_new.UploadDate'
            ])
            ->orderBy('upload_file_new.UploadDate', 'desc')
            ->get();
            
        return view('statistics.enrollment', compact('data'));
    }

    public function uploadForm()
    {
        // Get all files with their relationships
        $query = \App\Models\UploadFile::with([
            'schoolYear',
            'campus',
            'admin.campus',
            'semester',
            'statistics.schoolYear',
            'statistics.yearLevel',
            'statistics.degree',
            'statistics.program',
            'statistics.campus'
        ])->orderBy('upload_date', 'desc');

        // Apply filters if they exist
        if (request()->filled('school_year_id')) {
            $query->whereHas('statistics', function($q) {
                $q->where('school_year_id', request('school_year_id'));
            });
        }

        if (request()->filled('campus_id')) {
            $query->whereHas('admin', function($q) {
                $q->where('campus_id', request('campus_id'));
            });
        }

        // Get the filtered files
        $files = $query->get();

        // Get all necessary metadata for dropdowns
        $campuses = \App\Models\Campus::all();
        $schoolYears = \App\Models\SchoolYear::orderBy('school_year', 'desc')->get();
        $semesters = \App\Models\Semester::all();
        $templates = \App\Models\Template::where('IsActive', 1)
            ->select('Id', 'Name', 'Description')
            ->orderBy('Name')
            ->get();
        
        // Return the combined view with all data
        return view('admin.statistics-management', compact(
            'files',
            'campuses',
            'schoolYears',
            'semesters',
            'templates'
        ));
    }

    /**
     * Analyze duplicate combinations across the system
     */
    public function analyzeDuplicates()
    {
        try {
            // Find all duplicate combinations
            $duplicateCombinations = DB::table('imported_file as if')
                ->join('upload_file_new as uf', 'if.UploadFileId', '=', 'uf.Id')
                ->join('template as t', 'if.TemplateId', '=', 't.Id')
                ->join('school_years as sy', 'if.SchoolYearId', '=', 'sy.school_year_id')
                ->join('campuses as c', 'if.CampusId', '=', 'c.campus_id')
                ->join('dimsemester as sem', 'if.SemesterId', '=', 'sem.semester_id')
                ->where('if.isShow', 1)
                ->select([
                    'sy.school_year',
                    'c.campus_name', 
                    'sem.semester_type',
                    'if.SchoolYearId',
                    'if.CampusId',
                    'if.SemesterId',
                    DB::raw('COUNT(*) as file_count'),
                    DB::raw('GROUP_CONCAT(CONCAT(uf.Filename, " (", t.Name, ") - ", DATE_FORMAT(uf.CreatedOn, "%M %d, %Y %H:%i")) ORDER BY uf.CreatedOn DESC SEPARATOR "<br>") as files')
                ])
                ->groupBy([
                    'if.SchoolYearId',
                    'if.CampusId', 
                    'if.SemesterId',
                    'sy.school_year',
                    'c.campus_name',
                    'sem.semester_type'
                ])
                ->having('file_count', '>', 1)
                ->orderBy('file_count', 'desc')
                ->get();

            return response()->json([
                'success' => true,
                'duplicates' => $duplicateCombinations,
                'total_duplicate_combinations' => $duplicateCombinations->count(),
                'total_duplicate_files' => $duplicateCombinations->sum('file_count')
            ]);

        } catch (\Exception $e) {
            Log::error('Error analyzing duplicates:', [
                'error' => $e->getMessage(),
                'trace' => $e->getTraceAsString()
            ]);

            return response()->json([
                'success' => false,
                'error' => 'Failed to analyze duplicates'
            ], 500);
        }
    }
}

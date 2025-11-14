<?php

namespace App\Http\Controllers;

use App\Exports\StatsExport;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Collection;
use Barryvdh\DomPDF\Facade\Pdf;
use Maatwebsite\Excel\Facades\Excel;
use PhpOffice\PhpWord\PhpWord;
use PhpOffice\PhpWord\IOFactory;
use PhpOffice\PhpWord\Element\Table;
use PhpOffice\PhpWord\SimpleType\TblWidth;

class EnrollmentDataController extends Controller
{
    // ...existing code...

    /**
     * AJAX endpoint to get dataset names by IDs (for summary table)
     */
    public function getDatasetNamesByIds(Request $request)
    {
        try {
            $ids = $request->input('ids', []);
            if (!is_array($ids) || empty($ids)) {
                return response()->json(['names' => []]);
            }
            $datasets = DB::table('imported_file as ifile')
                ->leftJoin('upload_file_new as uf', 'ifile.UploadFileId', '=', 'uf.Id')
                ->whereIn('ifile.Id', $ids)
                ->select(['ifile.Id', 'uf.Filename as FileName'])
                ->get();
            $result = [];
            foreach ($datasets as $ds) {
                $result[$ds->Id] = $ds->FileName;
            }
            return response()->json(['names' => $result]);
        } catch (\Exception $e) {
            return response()->json(['error' => 'Failed to fetch names'], 500);
        }
    }

    /**
     * Toggle the isShow property for an imported file.
     */
    public function toggleShow($id)
    {
        $file = \App\Models\ImportedFile::findOrFail($id);
        $file->isShow = !$file->isShow;
        $file->save();
        return back()->with('success', 'Visibility updated.');
    }
public function index(Request $request)
{
    try {
        // Get all datasets (per file/campus)
        $datasets = DB::table('imported_file AS ifile')
            ->join('school_years AS sy', 'ifile.SchoolYearId', '=', 'sy.school_year_id')
            ->join('dimsemester AS sem', 'ifile.SemesterId', '=', 'sem.semester_id')
            ->join('campuses AS c', 'ifile.CampusId', '=', 'c.campus_id')
            ->join('template AS t', 'ifile.TemplateId', '=', 't.Id')
            ->leftJoin('upload_file_new AS uf', 'ifile.UploadFileId', '=', 'uf.Id')
            ->where('ifile.isShow', 1)
            ->where('t.Name', 'LIKE', '%enrollment%')
            ->select([
                'ifile.Id as upload_id',
                'sy.school_year_id',
                'sy.school_year',
                'sem.semester_id',
                'sem.semester_type as semester_name',
                'c.campus_id',
                'c.campus_name',
                'uf.Filename as file_name',
                'uf.CreatedOn as upload_date',
                DB::raw('COALESCE(enrollment_summary.total_enrollment, 0) as total_enrollment')
            ])
            ->leftJoin(DB::raw('(SELECT ImportedFileId, SUM(EnrollmentCount) AS total_enrollment 
                                 FROM enrollment 
                                 GROUP BY ImportedFileId) AS enrollment_summary'),
                'ifile.Id', '=', 'enrollment_summary.ImportedFileId');

        // Search functionality
        if ($request->filled('search')) {
            $search = $request->search;
            $datasets->where(function($query) use ($search) {
                $query->where('sy.school_year', 'LIKE', "%{$search}%")
                      ->orWhere('sem.semester_type', 'LIKE', "%{$search}%")
                      ->orWhere('c.campus_name', 'LIKE', "%{$search}%")
                      ->orWhere('uf.Filename', 'LIKE', "%{$search}%");
            });
        }

        // Filter by school years
        if ($request->filled('school_years') && is_array($request->school_years)) {
            $datasets->whereIn('sy.school_year_id', $request->school_years);
        }

        // Filter by semesters
        if ($request->filled('semesters') && is_array($request->semesters)) {
            $datasets->whereIn('sem.semester_id', $request->semesters);
        }

        // Filter by campuses
        if ($request->filled('campuses') && is_array($request->campuses)) {
            $datasets->whereIn('c.campus_id', $request->campuses);
        }

        // Default ordering
        $datasets->orderBy('sy.school_year', 'desc')
                 ->orderBy('sem.semester_type', 'asc')
                 ->orderBy('c.campus_name', 'asc');

        $importedFiles = $datasets->paginate(12);

        // Ensure paginator is not null
        if (!$importedFiles) {
            $importedFiles = new \Illuminate\Pagination\LengthAwarePaginator([], 0, 12);
        }

        // Get all school years and semesters for filter dropdown
        $availableSchoolYears = DB::table('school_years')
            ->select(['school_year_id', 'school_year'])
            ->orderBy('school_year', 'desc')
            ->get();

        $availableSemesters = DB::table('dimsemester')
            ->select(['semester_id', 'semester_type'])
            ->orderBy('semester_type', 'asc')
            ->get();

        // Get campuses for filter dropdown --- to remove --cp
        $availableCampuses = DB::table('imported_file AS ifile')
            ->join('campuses AS c', 'ifile.CampusId', '=', 'c.campus_id')
            ->join('template AS t', 'ifile.TemplateId', '=', 't.Id')
            ->where('ifile.isShow', 1)
            ->where('t.Name', 'LIKE', '%enrollment%')
            ->select([
                'c.campus_id',
                'c.campus_name',
                DB::raw('COUNT(DISTINCT ifile.Id) AS dataset_count')
            ])
            ->groupBy('c.campus_id', 'c.campus_name')
            ->orderBy('c.campus_name', 'asc')
            ->get();

        return view('enrollmentdata.page', compact('importedFiles', 'availableSchoolYears', 'availableSemesters', 'availableCampuses'));

    } catch (\Exception $e) {
        Log::error('Error in enrollment data index:', [
            'message' => $e->getMessage(),
            'trace' => $e->getTraceAsString()
        ]);
        // Return empty view on error
        $importedFiles = new \Illuminate\Pagination\LengthAwarePaginator([], 0, 12);
        $availableSchoolYears = collect();
        $availableSemesters = collect();
        return view('enrollmentdata.page', compact('importedFiles', 'availableSchoolYears', 'availableSemesters'));
    }
}


public function variable(Request $request)
{
    Log::info('Variable method called with:', [
        'all_params' => $request->all()
    ]);

    // Multi-dataset selection
    if ($request->has('dataset_ids')) {
        $ids = $request->input('dataset_ids');
        if (!is_array($ids)) {
            $ids = [$ids];
        }

        $selectedDatasets = DB::table('imported_file AS ifile')
            ->join('school_years AS sy', 'ifile.SchoolYearId', '=', 'sy.school_year_id')
            ->join('dimsemester AS sem', 'ifile.SemesterId', '=', 'sem.semester_id')
            ->join('campuses AS c', 'ifile.CampusId', '=', 'c.campus_id')
            ->leftJoin('upload_file_new AS uf', 'ifile.UploadFileId', '=', 'uf.Id')
            ->whereIn('ifile.Id', $ids)
            ->select([
                'ifile.Id as upload_id',
                'sy.school_year_id',
                'sy.school_year',
                'sem.semester_id',
                'sem.semester_type as semester_name',
                'c.campus_id',
                'c.campus_name',
                'uf.Filename as file_name',
                'uf.CreatedOn as upload_date'
            ])->get();

        if ($selectedDatasets->isEmpty()) {
            return redirect()->route('enrollmentdata.page')->with('error', 'No datasets found for selection');
        }

        $programs = DB::table('enrollment')
            ->join('programs', 'enrollment.ProgramId', '=', 'programs.Id')
            ->whereIn('enrollment.ImportedFileId', $ids)
            ->select('programs.Id', 'programs.Name as program_name')
            ->distinct()
            ->orderBy('programs.Name')
            ->get();

        $metrics = [
            ['id' => 'enrollment_count', 'name' => 'Enrollment Count'],
            ['id' => 'enrollment_percentage', 'name' => 'Enrollment Percentage']
        ];

        return view('enrollmentdata.variable', [
            'selectedDatasets' => $selectedDatasets,
            'programs' => $programs,
            'metrics' => $metrics
        ]);
    }

    // Legacy single dataset
    if ($request->has('dataset_id')) {
        $dataset = DB::table('imported_file AS ifile')
            ->join('school_years AS sy', 'ifile.SchoolYearId', '=', 'sy.school_year_id')
            ->join('dimsemester AS sem', 'ifile.SemesterId', '=', 'sem.semester_id')
            ->join('campuses AS c', 'ifile.CampusId', '=', 'c.campus_id')
            ->leftJoin('upload_file_new AS uf', 'ifile.UploadFileId', '=', 'uf.Id')
            ->where('ifile.Id', $request->dataset_id)
            ->select([
                'ifile.Id as upload_id',
                'sy.school_year_id',
                'sy.school_year',
                'sem.semester_id',
                'sem.semester_type as semester_name',
                'c.campus_id',
                'c.campus_name',
                'uf.Filename as file_name',
                'uf.CreatedOn as upload_date'
            ])->first();

        if (!$dataset) {
            return redirect()->route('enrollmentdata.page')->with('error', 'Dataset not found');
        }

        $programs = DB::table('enrollment')
            ->join('programs', 'enrollment.ProgramId', '=', 'programs.Id')
            ->where('enrollment.ImportedFileId', $dataset->upload_id)
            ->select('programs.Id', 'programs.Name as program_name')
            ->distinct()
            ->orderBy('programs.Name')
            ->get();

        $metrics = [
            ['id' => 'enrollment_count', 'name' => 'Enrollment Count'],
            ['id' => 'enrollment_percentage', 'name' => 'Enrollment Percentage']
        ];

        return view('enrollmentdata.variable', [
            'selectedDatasets' => collect([$dataset]),
            'programs' => $programs,
            'metrics' => $metrics
        ]);
    }

    return redirect()->route('enrollmentdata.page')->with('error', 'No dataset(s) selected');
}
    /**
     * Handle grouped dataset selection (new approach)
     */
private function handleGroupedDataset(Request $request)
{
    Log::info('Handling grouped dataset with:', $request->all());

    try {
        // Get all files for this School Year + Semester combination
        $files = \App\Models\ImportedFile::with(['campus', 'schoolYear', 'semester', 'uploadFile', 'template'])
            ->where('SchoolYearId', $request->school_year_id)
            ->where('SemesterId', $request->semester_id)
            ->where('isShow', 1)
            ->whereHas('template', function($q) {
                $q->where('Name', 'LIKE', '%enrollment%');
            })
            ->get();

        if ($files->isEmpty()) {
            return redirect()->route('enrollmentdata.page')
                           ->with('error', 'No datasets found for selected School Year and Semester');
        }

        // Get available campuses from the files
        $campusData = [];
        foreach ($files as $file) {
            $campusId = $file->CampusId;
            if (!isset($campusData[$campusId])) {
                $campusData[$campusId] = [
                    'campus_id' => $campusId,
                    'campus_name' => $file->campus->campus_name ?? 'Unknown Campus',
                    'file_count' => 0,
                    'total_enrollment' => 0
                ];
            }
            $campusData[$campusId]['file_count']++;
            $campusData[$campusId]['total_enrollment'] += (int) DB::table('enrollment')
                ->where('ImportedFileId', $file->Id)
                ->sum('EnrollmentCount');
        }
        $availableCampuses = array_values($campusData);

        // Get all available programs across all files in this group
        $fileIds = $files->pluck('Id')->toArray();

        $programs = DB::table('enrollment')
            ->join('programs', 'enrollment.ProgramId', '=', 'programs.Id')
            ->whereIn('enrollment.ImportedFileId', $fileIds)
            ->select([
                'programs.Id',
                'programs.Name as program_name',
                DB::raw('COUNT(DISTINCT enrollment.ImportedFileId) as file_count'),
                DB::raw('SUM(enrollment.EnrollmentCount) as total_enrollment')
            ])
            ->groupBy('programs.Id', 'programs.Name')
            ->orderBy('programs.Name')
            ->get();

        // School year and semester info
        $schoolYear = $files->first()->schoolYear;
        $semester = $files->first()->semester;

        // Metrics
        $metrics = [
            ['id' => 'enrollment_count', 'name' => 'Enrollment Count'],
            ['id' => 'enrollment_percentage', 'name' => 'Enrollment Percentage']
        ];

        return view('enrollmentdata.variable', [
            'schoolYear' => $schoolYear,
            'semester' => $semester,
            'availableCampuses' => $availableCampuses,
            'programs' => $programs,
            'metrics' => $metrics,
            'totalFiles' => $files->count(),
            'fileIds' => $fileIds,
            'isGroupedView' => true
        ]);

    } catch (\Exception $e) {
        Log::error('Exception in grouped dataset handling:', [
            'message' => $e->getMessage(),
            'trace' => $e->getTraceAsString()
        ]);

        return redirect()->route('enrollmentdata.page')
                       ->with('error', 'Error loading variables: ' . $e->getMessage());
    }
}

public function step3(Request $request)
{
    Log::info('Step3 method called with:', [
        'all_params' => $request->all()
    ]);

    // Multi-dataset selection
    if ($request->has('dataset_ids')) {
        $ids = (array) $request->input('dataset_ids');
        if (empty($ids)) {
            return redirect()->route('enrollmentdata.page')->with('error', 'No datasets selected');
        }
        if (!$request->has('metrics') || !$request->has('programs')) {
            return redirect()->route('enrollmentdata.variable', ['dataset_ids' => $ids])
                ->with('error', 'Please select at least one metric and one program');
        }

        $selectedDatasets = DB::table('imported_file AS ifile')
            ->join('school_years AS sy', 'ifile.SchoolYearId', '=', 'sy.school_year_id')
            ->join('dimsemester AS sem', 'ifile.SemesterId', '=', 'sem.semester_id')
            ->join('campuses AS c', 'ifile.CampusId', '=', 'c.campus_id')
            ->leftJoin('upload_file_new AS uf', 'ifile.UploadFileId', '=', 'uf.Id')
            ->whereIn('ifile.Id', $ids)
            ->select([
                'ifile.Id as upload_id',
                'sy.school_year_id',
                'sy.school_year',
                'sem.semester_id',
                'sem.semester_type as semester_name',
                'c.campus_id',
                'c.campus_name',
                'uf.Filename as file_name',
                'uf.CreatedOn as upload_date'
            ])->get();

        foreach ($selectedDatasets as $dataset) {
            $dataset->programs = DB::table('enrollment')
                ->join('programs', 'enrollment.ProgramId', '=', 'programs.Id')
                ->where('enrollment.ImportedFileId', $dataset->upload_id)
                ->select('programs.Name as program_name')
                ->distinct()
                ->pluck('program_name')
                ->toArray();
        }

        $totalEnrollment = (int) DB::table('enrollment')
            ->whereIn('ImportedFileId', $ids)
            ->sum('EnrollmentCount');

        // Per-campus, per-program stats
        $campusProgramStats = [];
        foreach ($selectedDatasets as $dataset) {
            $campus = $dataset->campus_name;
            $fileId = $dataset->upload_id;
            $campusTotal = (int) DB::table('enrollment')
                ->where('ImportedFileId', $fileId)
                ->sum('EnrollmentCount');

            $programs = DB::table('enrollment')
                ->join('programs', 'enrollment.ProgramId', '=', 'programs.Id')
                ->where('enrollment.ImportedFileId', $fileId)
                ->select([
                    'programs.Id as program_id',
                    'programs.Name as program_name',
                    DB::raw('SUM(enrollment.EnrollmentCount) as enrollment_count')
                ])
                ->groupBy('programs.Id', 'programs.Name')
                ->get();

            foreach ($programs as $prog) {
                $campusProgramStats[$campus][$prog->program_name] = [
                    'enrollment_count' => (int) $prog->enrollment_count,
                    'enrollment_percentage' => $campusTotal > 0 ? round(($prog->enrollment_count / $campusTotal) * 100, 2) : 0.0
                ];
            }
        }

        // Aggregate program stats for all campuses
        $programStats = DB::table('enrollment')
            ->join('programs', 'enrollment.ProgramId', '=', 'programs.Id')
            ->whereIn('enrollment.ImportedFileId', $ids)
            ->whereIn('enrollment.ProgramId', $request->programs)
            ->select([
                'programs.Id as program_id',
                'programs.Name as program_name',
                DB::raw('SUM(enrollment.EnrollmentCount) as enrollment_count')
            ])
            ->groupBy('programs.Id', 'programs.Name')
            ->orderBy('enrollment_count', 'desc')
            ->get()
            ->map(function ($stat) use ($totalEnrollment) {
                $stat->enrollment_count = (int) $stat->enrollment_count;
                $stat->enrollment_percentage = ($totalEnrollment > 0)
                    ? round(($stat->enrollment_count / $totalEnrollment) * 100, 2)
                    : 0.0;
                return $stat;
            });

        return view('enrollmentdata.step3', [
            'request' => $request,
            'selectedDatasets' => $selectedDatasets,
            'programStats' => $programStats,
            'totalEnrollment' => $totalEnrollment,
            'campusProgramStats' => $campusProgramStats
        ]);
    }

    // Legacy single dataset
    if ($request->has('dataset_id')) {
        $dataset = DB::table('imported_file AS ifile')
            ->join('school_years AS sy', 'ifile.SchoolYearId', '=', 'sy.school_year_id')
            ->join('dimsemester AS sem', 'ifile.SemesterId', '=', 'sem.semester_id')
            ->join('campuses AS c', 'ifile.CampusId', '=', 'c.campus_id')
            ->leftJoin('upload_file_new AS uf', 'ifile.UploadFileId', '=', 'uf.Id')
            ->where('ifile.Id', $request->dataset_id)
            ->select([
                'ifile.Id as upload_id',
                'sy.school_year_id',
                'sy.school_year',
                'sem.semester_id',
                'sem.semester_type as semester_name',
                'c.campus_id',
                'c.campus_name',
                'uf.Filename as file_name',
                'uf.CreatedOn as upload_date'
            ])->first();

        if (!$dataset) {
            return redirect()->route('enrollmentdata.page')->with('error', 'Dataset not found');
        }

        $totalEnrollment = (int) DB::table('enrollment')
            ->where('ImportedFileId', $dataset->upload_id)
            ->sum('EnrollmentCount');

        $programStats = DB::table('enrollment')
            ->join('programs', 'enrollment.ProgramId', '=', 'programs.Id')
            ->where('enrollment.ImportedFileId', $dataset->upload_id)
            ->whereIn('enrollment.ProgramId', $request->programs)
            ->select([
                'programs.Id as program_id',
                'programs.Name as program_name',
                DB::raw('SUM(enrollment.EnrollmentCount) as enrollment_count')
            ])
            ->groupBy('programs.Id', 'programs.Name')
            ->orderBy('enrollment_count', 'desc')
            ->get()
            ->map(function ($stat) use ($totalEnrollment) {
                $stat->enrollment_count = (int) $stat->enrollment_count;
                $stat->enrollment_percentage = ($totalEnrollment > 0)
                    ? round(($stat->enrollment_count / $totalEnrollment) * 100, 2)
                    : 0.0;
                return $stat;
            });

        return view('enrollmentdata.step3', [
            'request' => $request,
            'selectedDatasets' => collect([$dataset]),
            'programStats' => $programStats,
            'totalEnrollment' => $totalEnrollment
        ]);
    }

    return redirect()->route('enrollmentdata.page')->with('error', 'No dataset(s) selected');
}
    /**
     * Handle grouped dataset step3 (new approach)
     */
private function handleGroupedStep3(Request $request)
{
    Log::info('Handling grouped step3 with:', $request->all());

    // Validate required parameters
    if (!$request->has('metrics') || !$request->has('programs')) {
        return redirect()->route('enrollmentdata.variable', [
            'school_year_id' => $request->school_year_id,
            'semester_id' => $request->semester_id
        ])->with('error', 'Please select at least one metric and one program');
    }

    try {
        // Get all files for this School Year + Semester combination
        $baseQuery = \App\Models\ImportedFile::with(['campus', 'schoolYear', 'semester', 'uploadFile', 'template'])
            ->where('SchoolYearId', $request->school_year_id)
            ->where('SemesterId', $request->semester_id)
            ->where('isShow', 1)
            ->whereHas('template', function($q) {
                $q->where('Name', 'LIKE', '%enrollment%');
            });

        // Filter by selected campuses if specified
        if ($request->has('campuses') && !empty($request->campuses)) {
            $baseQuery->whereIn('CampusId', $request->campuses);
        }

        $files = $baseQuery->get();
        $fileIds = $files->pluck('Id')->toArray();

        if (empty($fileIds)) {
            return redirect()->route('enrollmentdata.variable', [
                'school_year_id' => $request->school_year_id,
                'semester_id' => $request->semester_id
            ])->with('error', 'No data found for selected criteria');
        }

        // Calculate total enrollment across all selected files
        $totalEnrollment = (int) DB::table('enrollment')
            ->whereIn('ImportedFileId', $fileIds)
            ->sum('EnrollmentCount');

        // Get program statistics
        $programStats = DB::table('enrollment')
            ->join('programs', 'enrollment.ProgramId', '=', 'programs.Id')
            ->whereIn('enrollment.ImportedFileId', $fileIds)
            ->whereIn('enrollment.ProgramId', $request->programs)
            ->select([
                'programs.Id as program_id',
                'programs.Name as program_name',
                DB::raw('SUM(enrollment.EnrollmentCount) as enrollment_count')
            ])
            ->groupBy('programs.Id', 'programs.Name')
            ->orderBy('enrollment_count', 'desc')
            ->get()
            ->map(function ($stat) use ($totalEnrollment) {
                $stat->enrollment_count = (int) $stat->enrollment_count;
                $stat->enrollment_percentage = ($totalEnrollment > 0) 
                    ? round(($stat->enrollment_count / $totalEnrollment) * 100, 2) 
                    : 0.0;
                return $stat;
            });

        // Dataset info for display
        $datasetInfo = [
            'school_year' => $files->first()->schoolYear->school_year ?? 'Unknown',
            'semester' => $files->first()->semester->semester_type ?? 'Unknown',
            'total_files' => $files->count(),
            'campuses' => $files->pluck('campus.campus_name')->unique()->values()->toArray(),
            'date_range' => [
                'earliest' => $files->pluck('uploadFile.CreatedOn')->min(),
                'latest' => $files->pluck('uploadFile.CreatedOn')->max()
            ]
        ];

        // Dummy dataset for backward compatibility
        $dummyDataset = (object)[
            'Id' => null,
            'file_name' => $datasetInfo['school_year'] . ' - ' . $datasetInfo['semester'] . ' (Combined)',
            'upload_date' => now(),
            'upload_id' => null,
            'campus_name' => implode(', ', $datasetInfo['campuses']),
            'school_year' => $datasetInfo['school_year'],
            'campus_id' => null,
            'school_year_id' => $request->school_year_id,
            'campus' => null,
            'schoolYear' => null
        ];

        return view('enrollmentdata.step3', [
            'request' => $request,
            'programStats' => $programStats,
            'totalEnrollment' => $totalEnrollment,
            'datasetInfo' => $datasetInfo,
            'selectedMetrics' => $request->metrics,
            'isGroupedView' => true,
            'dataset' => $dummyDataset,
            'exportData' => [
                'school_year_id' => $request->school_year_id,
                'semester_id' => $request->semester_id,
                'campuses' => $request->campuses ?? [],
                'programs' => $request->programs,
                'metrics' => $request->metrics
            ]
        ]);

    } catch (\Exception $e) {
        Log::error('Exception in grouped step3:', [
            'message' => $e->getMessage(),
            'trace' => $e->getTraceAsString()
        ]);

        return redirect()->route('enrollmentdata.variable', [
            'school_year_id' => $request->school_year_id,
            'semester_id' => $request->semester_id
        ])->with('error', 'Error generating analysis: ' . $e->getMessage());
    }
}

    public function export(Request $request)
{
    Log::info('ENROLLMENT EXPORT STARTED', [
        'method' => $request->method(),
        'export_type' => $request->input('export_type'),
        'dataset_id' => $request->input('dataset_id'),
        'all_inputs' => $request->all()
    ]);

    // Validation
        $request->validate([
            'export_type' => 'required|in:pdf,xlsx,doc,jpg',
            // dataset_id is required for single-dataset exports, but grouped exports
            // will supply exportData instead.
            'dataset_id' => 'required_without:exportData',
            'exportData' => 'nullable|array',
            'metrics' => 'required|array',
            'programs' => 'required|array',
            // table_data is required only for single-dataset exports. For grouped
            // exports we'll build table rows server-side.
            'table_data' => 'required_without:exportData|array',
            'table_data.headers' => 'required_without:exportData|array',
            'table_data.rows' => 'required_without:exportData|array',
            'view_type' => 'required|in:chart,table',
            'chart_image' => 'nullable|string'
        ]);

    try {
        // Determine if this is a grouped export (by campus) or single-dataset export
        $exportData = $request->input('exportData');
        $dataset = null;
        if (empty($exportData)) {
            // single dataset export - retrieve dataset
            $dataset = DB::table('imported_file')
                ->leftJoin('upload_file_new', 'imported_file.UploadFileId', '=', 'upload_file_new.Id')
                ->where('imported_file.Id', $request->dataset_id)
                ->select('imported_file.*', 'upload_file_new.Filename as file_name', 'upload_file_new.CreatedOn as upload_date')
                ->firstOrFail();
        }

        $exportType = $request->export_type;
        $tableData = $request->table_data;
        $viewType = $request->view_type;

        // Handle JPG export for chart
        if ($exportType === 'jpg' && $viewType === 'chart' && $request->chart_image) {
            $imageData = $request->chart_image;
            if (strpos($imageData, 'data:image/') === 0) {
                $imageData = preg_replace('/^data:image\/[^;]+;base64,/', '', $imageData);
            }
            $imageBinary = base64_decode($imageData);
            if ($imageBinary === false) throw new \Exception('Invalid image data');

            $tempDir = storage_path('app/temp');
            if (!file_exists($tempDir)) mkdir($tempDir, 0755, true);

            $tempPath = $tempDir . '/chart_' . time() . '.jpg';

            $sourceImage = imagecreatefromstring($imageBinary);
            if ($sourceImage === false) throw new \Exception('Failed to create image from data');

            $width = imagesx($sourceImage);
            $height = imagesy($sourceImage);
            $newImage = imagecreatetruecolor($width, $height);
            $white = imagecolorallocate($newImage, 255, 255, 255);
            imagefill($newImage, 0, 0, $white);
            imagecopy($newImage, $sourceImage, 0, 0, 0, 0, $width, $height);
            if (!imagejpeg($newImage, $tempPath, 95)) throw new \Exception('Failed to save JPEG image');

            imagedestroy($sourceImage);
            imagedestroy($newImage);

            return response()->download($tempPath, 'enrollment_chart_' . date('Y-m-d') . '.jpg', [
                'Content-Type' => 'image/jpeg'
            ])->deleteFileAfterSend(true);
        }

        // Prepare Excel/Word/PDF data
        $headers = [];
        $rows = [];
        $calculations = [];

        // If this is a grouped export (exportData provided), build rows grouped by campus
        if (!empty($exportData) && is_array($exportData)) {
            // Required keys: school_year_id, semester_id, programs (array)
            $schoolYearId = $exportData['school_year_id'] ?? null;
            $semesterId = $exportData['semester_id'] ?? null;
            $campusesFilter = $exportData['campuses'] ?? [];
            $programIds = $exportData['programs'] ?? [];

            // Find files that match the criteria
            $filesQuery = DB::table('imported_file AS ifile')
                ->join('template AS t', 'ifile.TemplateId', '=', 't.Id')
                ->where('ifile.SchoolYearId', $schoolYearId)
                ->where('ifile.SemesterId', $semesterId)
                ->where('ifile.isShow', 1)
                ->where('t.Name', 'like', '%enrollment%');

            if (!empty($campusesFilter) && is_array($campusesFilter)) {
                $filesQuery->whereIn('ifile.CampusId', $campusesFilter);
            }

            $fileIds = $filesQuery->pluck('ifile.Id')->toArray();

            if (empty($fileIds)) {
                throw new \Exception('No data found for selected school year/semester/campuses');
            }

            // Total enrollment across selected files
            $totalEnrollmentAll = (int) DB::table('enrollment')
                ->whereIn('ImportedFileId', $fileIds)
                ->sum('EnrollmentCount');

            // Campus totals
            $campusTotals = DB::table('enrollment')
                ->join('imported_file', 'enrollment.ImportedFileId', '=', 'imported_file.Id')
                ->join('campuses', 'imported_file.CampusId', '=', 'campuses.campus_id')
                ->whereIn('enrollment.ImportedFileId', $fileIds)
                ->groupBy('campuses.campus_id', 'campuses.campus_name')
                ->select('campuses.campus_id', 'campuses.campus_name', DB::raw('SUM(enrollment.EnrollmentCount) as total_enrollment'))
                ->orderBy('campuses.campus_name')
                ->get();

            // Per-campus, per-program stats
            $campusProgramStats = DB::table('enrollment')
                ->join('imported_file', 'enrollment.ImportedFileId', '=', 'imported_file.Id')
                ->join('campuses', 'imported_file.CampusId', '=', 'campuses.campus_id')
                ->join('programs', 'enrollment.ProgramId', '=', 'programs.Id')
                ->whereIn('enrollment.ImportedFileId', $fileIds)
                ->whereIn('enrollment.ProgramId', $programIds)
                ->groupBy('campuses.campus_id', 'campuses.campus_name', 'programs.Id', 'programs.Name')
                ->select([
                    'campuses.campus_id',
                    'campuses.campus_name',
                    'programs.Id as program_id',
                    'programs.Name as program_name',
                    DB::raw('SUM(enrollment.EnrollmentCount) as enrollment_count')
                ])
                ->orderBy('campuses.campus_name')
                ->orderBy('programs.Name')
                ->get();

            // Build headers and rows: Campus | Program | Enrollment Count | Enrollment % (of campus)
            $headers = ['Campus', 'Program', 'Enrollment Count', 'Enrollment Percentage'];
            foreach ($campusTotals as $campus) {
                $campusId = $campus->campus_id;
                $campusTotal = (int) $campus->total_enrollment;

                $programsForCampus = $campusProgramStats->where('campus_id', $campusId);
                if ($programsForCampus->isEmpty()) {
                    // still include campus row with zeroes
                    $rows[] = [$campus->campus_name, '—', 0, '0%'];
                    continue;
                }

                foreach ($programsForCampus as $p) {
                    $pct = $campusTotal > 0 ? round(((int)$p->enrollment_count / $campusTotal) * 100, 2) : 0.0;
                    $rows[] = [$campus->campus_name, $p->program_name, (int)$p->enrollment_count, $pct . '%'];
                }
            }

            // calculations summary
            if (in_array('enrollment_count', $request->metrics)) {
                $calculations = [
                    ['label' => 'Total Enrollment (All Campuses)', 'value' => number_format($totalEnrollmentAll)],
                    ['label' => 'Number of Campuses', 'value' => number_format($campusTotals->count())]
                ];
            }

            // Build a dummy dataset name to show combined label
            $dataset = (object) [
                'file_name' => ($campusTotals->first()->campus_name ?? 'Combined') . ' - Combined by Campus',
                'upload_date' => now()
            ];

        } else {
            // Single dataset - use provided table_data
            $tableData = $request->table_data;
            $headers = $tableData['headers'];
            $rows = $tableData['rows'];

            // Metrics calculations for single-dataset mode
            if (in_array('enrollment_count', $request->metrics)) {
                $totalEnrollCount = collect($rows)->sum(fn($row) => isset($row[1]) ? (int)str_replace(',', '', $row[1]) : 0);
                $calculations = [
                    ['label' => 'Total Enrollment', 'value' => number_format($totalEnrollCount)],
                    ['label' => 'Average Enrollment', 'value' => number_format($totalEnrollCount / max(1, count($rows)), 2)],
                    ['label' => 'Total Percentage', 'value' => number_format(collect($rows)->sum(fn($row) => isset($row[2]) ? (float)str_replace(['%', ','], '', $row[2]) : 0), 2) . '%']
                ];
            }
        }

        switch ($exportType) {
            case 'pdf':
                $pdf = PDF::loadView('exports.template', [
                    'headers' => $headers,
                    'rows' => $rows,
                    'dataset' => $dataset,
                    'chartImage' => $viewType === 'chart' ? $request->chart_image : null,
                    'calculations' => $calculations
                ])->setPaper('A4', 'portrait');
                return $pdf->download('enrollment_data_' . date('Y-m-d') . '.pdf');

            case 'xlsx':
                $excelCollection = new Collection($rows);
                $export = new StatsExport($excelCollection);
                $export->setHeadings($headers);
                return Excel::download($export, 'enrollment_data_' . date('Y-m-d') . '.xlsx');

            case 'doc':
                $doc = new PhpWord();
                $section = $doc->addSection();

                // Logo and header
                $logoPath = public_path('images/puplogo.png');
                if (file_exists($logoPath)) $section->addImage($logoPath, ['width'=>80,'alignment'=>'center']);
                $section->addText('POLYTECHNIC UNIVERSITY OF THE PHILIPPINES', ['bold'=>true,'size'=>18,'name'=>'Arial'], ['alignment'=>'center']);
                $section->addText('OPEN STATISTICAL BULLETIN', ['bold'=>true,'size'=>16,'name'=>'Arial'], ['alignment'=>'center']);
                $section->addText('ENROLLMENT REPORT', ['bold'=>true,'size'=>16,'name'=>'Arial'], ['alignment'=>'center']);
                $section->addText($dataset->file_name ?? 'DATA REPORT', ['bold'=>true,'size'=>14,'name'=>'Arial'], ['alignment'=>'center']);
                $section->addTextBreak();

                // Calculations table
                if (!empty($calculations)) {
                    $cardTable = $section->addTable(['borderSize'=>0,'cellMargin'=>80,'alignment'=>'center']);
                    $cardRow = $cardTable->addRow();
                    foreach ($calculations as $calc) {
                        $cell = $cardRow->addCell(2000, ['bgColor'=>'F8F8F8','borderSize'=>6,'borderColor'=>'DDDDDD']);
                        $cell->addText($calc['label'], ['size'=>12,'color'=>'666666','name'=>'Arial'], ['alignment'=>'center']);
                        $cell->addText($calc['value'], ['bold'=>true,'size'=>16,'color'=>'800000','name'=>'Arial'], ['alignment'=>'center']);
                    }
                    $section->addTextBreak(2);
                }

                // Table
                $tableStyle = ['borderSize'=>6,'borderColor'=>'000000','cellMargin'=>80,'alignment'=>'center'];
                $firstRowStyle = ['bgColor'=>'DDDDDD'];
                $table = $section->addTable($tableStyle);
                $table->addRow();
                foreach ($headers as $header) $table->addCell(2000, $firstRowStyle)->addText($header, ['bold'=>true], ['alignment'=>'center']);
                foreach ($rows as $row) {
                    $table->addRow();
                    foreach ($row as $cellValue) $table->addCell(2000)->addText(is_numeric($cellValue) ? number_format($cellValue) : $cellValue, [], ['alignment'=>'center']);
                }

                // Add chart if chart view
                if ($viewType === 'chart' && $request->chart_image) {
                    try {
                        $imageData = base64_decode(preg_replace('#^data:image/\w+;base64,#i', '', $request->chart_image));
                        $tempFile = storage_path('app/temp/') . uniqid('chart_') . '.png';
                        file_put_contents($tempFile, $imageData);
                        if (file_exists($tempFile)) {
                            $section->addImage($tempFile, ['width'=>450,'height'=>300,'alignment'=>'center','wrappingStyle'=>'inline']);
                            unlink($tempFile);
                        }
                    } catch (\Exception $e) {
                        Log::error('Failed to add chart to Word document: ' . $e->getMessage());
                    }
                }

                // Save Word
                $fileName = 'enrollment_data_' . date('Y-m-d') . '.docx';
                $tempFile = storage_path('app/temp/' . $fileName);
                if (!file_exists(storage_path('app/temp'))) mkdir(storage_path('app/temp'), 0755, true);
                IOFactory::createWriter($doc, 'Word2007')->save($tempFile);

                return response()->download($tempFile, $fileName)->deleteFileAfterSend(true);

            default:
                throw new \Exception('Invalid export type');
        }

    } catch (\Exception $e) {
        Log::error('Export error: ' . $e->getMessage(), ['trace'=>$e->getTraceAsString()]);
        return response()->json(['error' => 'Export failed: ' . $e->getMessage()], 500);
    }
}

    /**
     * Get programs available for selected campuses (AJAX endpoint)
     */
    public function getProgramsByCampuses(Request $request)
{
    try {
        Log::info('getProgramsByCampuses called', $request->all());

        // Validate required parameters
        if (!$request->has('school_year_id') || !$request->has('semester_id')) {
            Log::warning('Missing required parameters', $request->all());
            return response()->json(['error' => 'Missing required parameters'], 400);
        }

        $schoolYearId = $request->school_year_id;
        $semesterId = $request->semester_id;

        // Base query for files matching school year, semester, and enrollment templates
        $baseQuery = \App\Models\ImportedFile::with(['template'])
            ->where('SchoolYearId', $schoolYearId)
            ->where('SemesterId', $semesterId)
            ->where('isShow', 1)
            ->whereHas('template', fn($q) => $q->where('Name', 'like', '%enrollment%'));

        // Optional campus filtering
        if ($request->filled('campus_ids')) {
            $campusIds = is_array($request->campus_ids) 
                ? $request->campus_ids 
                : explode(',', $request->campus_ids);

            Log::info('Filtering by campus IDs', ['campus_ids' => $campusIds]);
            $baseQuery->whereIn('CampusId', $campusIds);
        }

        $files = $baseQuery->get();
        $fileIds = $files->pluck('Id')->toArray();

        Log::info('Files found', ['count' => count($fileIds), 'ids' => $fileIds]);

        if (empty($fileIds)) {
            return response()->json(['programs' => []]);
        }

        // Retrieve programs linked to the selected files
        $programs = DB::table('enrollment')
            ->join('programs', 'enrollment.ProgramId', '=', 'programs.Id')
            ->whereIn('enrollment.ImportedFileId', $fileIds)
            ->select([
                'programs.Id',
                'programs.Name as program_name',
                DB::raw('COUNT(DISTINCT enrollment.ImportedFileId) as file_count'),
                DB::raw('SUM(enrollment.EnrollmentCount) as total_enrollment')
            ])
            ->groupBy('programs.Id', 'programs.Name')
            ->orderBy('programs.Name')
            ->get();

        Log::info('Programs retrieved', ['count' => $programs->count()]);

        return response()->json(['programs' => $programs]);
        
    } catch (\Exception $e) {
        Log::error('Error in getProgramsByCampuses', [
            'message' => $e->getMessage(),
            'trace' => $e->getTraceAsString(),
            'request' => $request->all()
        ]);
        return response()->json(['error' => 'An error occurred while fetching programs.'], 500);
    }
}


    /**
     * AJAX endpoint for filtering datasets without page reload
     */
    public function filterDatasets(Request $request)
{
    try {
        // Base dataset query
        $datasets = DB::table('imported_file as ifile')
            ->join('school_years as sy', 'ifile.SchoolYearId', '=', 'sy.school_year_id')
            ->join('dimsemester as sem', 'ifile.SemesterId', '=', 'sem.semester_id')
            ->join('campuses as c', 'ifile.CampusId', '=', 'c.campus_id')
            ->join('template as t', 'ifile.TemplateId', '=', 't.Id')
            ->leftJoin('upload_file_new as uf', 'ifile.UploadFileId', '=', 'uf.Id')
            ->leftJoin(DB::raw('(SELECT ImportedFileId, SUM(EnrollmentCount) as total_enrollment FROM enrollment GROUP BY ImportedFileId) as enrollment_summary'), 'ifile.Id', '=', 'enrollment_summary.ImportedFileId')
            ->where('ifile.isShow', 1)
            ->where('t.Name', 'like', '%enrollment%')
            ->select([
                'ifile.Id as upload_id',
                'sy.school_year_id',
                'sy.school_year',
                'sem.semester_id',
                'sem.semester_type as semester_name',
                'c.campus_id',
                'c.campus_name',
                'uf.Filename as file_name',
                'uf.CreatedOn as upload_date',
                DB::raw('COALESCE(enrollment_summary.total_enrollment, 0) as total_enrollment')
            ]);

        // Search filter
        if ($request->filled('search')) {
            $search = $request->search;
            $datasets->where(function($query) use ($search) {
                $query->where('sy.school_year', 'like', "%{$search}%")
                      ->orWhere('sem.semester_type', 'like', "%{$search}%")
                      ->orWhere('c.campus_name', 'like', "%{$search}%")
                      ->orWhere('uf.Filename', 'like', "%{$search}%");
            });
        }

        // Filter by school years, semesters, campuses
        if ($request->filled('school_years') && is_array($request->school_years)) {
            $datasets->whereIn('sy.school_year_id', $request->school_years);
        }

        if ($request->filled('semesters') && is_array($request->semesters)) {
            $datasets->whereIn('sem.semester_id', $request->semesters);
        }

        if ($request->filled('campuses') && is_array($request->campuses)) {
            $datasets->whereIn('c.campus_id', $request->campuses);
        }

        // Default ordering
        $datasets->orderBy('sy.school_year', 'desc')
                 ->orderBy('sem.semester_type', 'asc')
                 ->orderBy('c.campus_name', 'asc');

        $importedFiles = $datasets->paginate(12);

        // Fetch all available filters
        $availableSchoolYears = DB::table('school_years')
            ->select(['school_year_id', 'school_year'])
            ->orderBy('school_year', 'desc')
            ->get();

        $availableSemesters = DB::table('dimsemester')
            ->select(['semester_id', 'semester_type'])
            ->orderBy('semester_type', 'asc')
            ->get();

        $availableCampuses = DB::table('imported_file as ifile')
            ->join('campuses as c', 'ifile.CampusId', '=', 'c.campus_id')
            ->join('template as t', 'ifile.TemplateId', '=', 't.Id')
            ->where('ifile.isShow', 1)
            ->where('t.Name', 'like', '%enrollment%')
            ->select([
                'c.campus_id',
                'c.campus_name',
                DB::raw('COUNT(DISTINCT ifile.Id) as dataset_count')
            ])
            ->groupBy('c.campus_id', 'c.campus_name')
            ->orderBy('c.campus_name', 'asc')
            ->get();

        // Return response
        return response()->json([
            'success' => true,
            'datasets' => $importedFiles->items(),
            'pagination' => [
                'current_page' => $importedFiles->currentPage(),
                'last_page' => $importedFiles->lastPage(),
                'per_page' => $importedFiles->perPage(),
                'total' => $importedFiles->total(),
                'from' => $importedFiles->firstItem(),
                'to' => $importedFiles->lastItem(),
                'next_page_url' => $importedFiles->nextPageUrl(),
                'prev_page_url' => $importedFiles->previousPageUrl(),
            ],
            'filters' => [
                'school_years' => $availableSchoolYears,
                'semesters' => $availableSemesters,
                'campuses' => $availableCampuses,
                'active_school_years' => $request->school_years ?? [],
                'active_semesters' => $request->semesters ?? [],
                'active_campuses' => $request->campuses ?? [],
            ]
        ]);

    } catch (\Exception $e) {
        Log::error('Error filtering datasets:', [
            'message' => $e->getMessage(),
            'trace' => $e->getTraceAsString(),
            'request' => $request->all()
        ]);
        return response()->json([
            'success' => false,
            'error' => 'Error filtering datasets: ' . $e->getMessage()
        ], 500);
    }
}

    /**
     * AJAX endpoint to get all filtered dataset IDs (for Select All functionality)
     */
  public function getAllFilteredDatasetIds(Request $request)
{
    try {
        $datasets = DB::table('imported_file as ifile')
            ->join('school_years as sy', 'ifile.SchoolYearId', '=', 'sy.school_year_id')
            ->join('dimsemester as sem', 'ifile.SemesterId', '=', 'sem.semester_id')
            ->join('campuses as c', 'ifile.CampusId', '=', 'c.campus_id')
            ->join('template as t', 'ifile.TemplateId', '=', 't.Id')
            ->leftJoin('upload_file_new as uf', 'ifile.UploadFileId', '=', 'uf.Id')
            ->where('ifile.isShow', 1)
            ->where('t.Name', 'like', '%enrollment%');

        // Search filter
        if ($request->filled('search')) {
            $search = $request->search;
            $datasets->where(function ($query) use ($search) {
                $query->where('uf.Filename', 'like', "%{$search}%")
                      ->orWhere('c.campus_name', 'like', "%{$search}%")
                      ->orWhere('sy.school_year', 'like', "%{$search}%")
                      ->orWhere('sem.semester_type', 'like', "%{$search}%")
                      ->orWhere('t.Name', 'like', "%{$search}%")
                      ->orWhere('ifile.Id', 'like', "%{$search}%")
                      ->orWhere('ifile.Notes', 'like', "%{$search}%")
                      ->orWhere('uf.CreatedOn', 'like', "%{$search}%");
            });
        }

        // Filter by school years, semesters, campuses
        if ($request->filled('school_years') && is_array($request->school_years)) {
            $datasets->whereIn('sy.school_year_id', $request->school_years);
        }

        if ($request->filled('semesters') && is_array($request->semesters)) {
            $datasets->whereIn('sem.semester_id', $request->semesters);
        }

        if ($request->filled('campuses') && is_array($request->campuses)) {
            $datasets->whereIn('c.campus_id', $request->campuses);
        }

        // Fetch IDs
        $ids = $datasets->pluck('ifile.Id');

        return response()->json(['ids' => $ids]);

    } catch (\Exception $e) {
        Log::error('Error fetching filtered dataset IDs', [
            'message' => $e->getMessage(),
            'trace' => $e->getTraceAsString(),
            'request' => $request->all()
        ]);

        return response()->json(['error' => 'Failed to fetch dataset IDs'], 500);
        }
    }

}

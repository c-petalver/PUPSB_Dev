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

class GenderDataController extends Controller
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
            $datasets = DB::table('imported_file as if')
                ->join('upload_file_new as uf', 'if.UploadFileId', '=', 'uf.Id')
                ->whereIn('if.Id', $ids)
                ->select(['if.Id', 'uf.Filename as FileName'])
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
            $datasets = DB::table('imported_file as if')
                ->join('school_years as sy', 'if.SchoolYearId', '=', 'sy.school_year_id')
                ->join('dimsemester as sem', 'if.SemesterId', '=', 'sem.semester_id')
                ->join('campuses as c', 'if.CampusId', '=', 'c.campus_id')
                ->join('template as t', 'if.TemplateId', '=', 't.Id')
                ->join('upload_file_new as uf', 'if.UploadFileId', '=', 'uf.Id')
                ->where('if.isShow', 1)
                ->where('t.Name', 'like', '%gender%')
                ->select([
                    'if.Id as upload_id',
                    'sy.school_year_id',
                    'sy.school_year',
                    'sem.semester_id',
                    'sem.semester_type as semester_name',
                    'c.campus_id',
                    'c.campus_name',
                    'uf.Filename as file_name',
                    'uf.CreatedOn as upload_date',
                    DB::raw('COALESCE(gender_summary.total_male_count, 0) as total_male_count'),
                    DB::raw('COALESCE(gender_summary.total_female_count, 0) as total_female_count'),
                    DB::raw('COALESCE(gender_summary.avg_male_percentage, 0) as avg_male_percentage'),
                    DB::raw('COALESCE(gender_summary.avg_female_percentage, 0) as avg_female_percentage'),
                    DB::raw('COALESCE(gender_summary.total_grand_total, 0) as total_grand_total'),
                    DB::raw('COALESCE(gender_summary.avg_grand_percentage, 0) as avg_grand_percentage')
                ])
                ->leftJoin(DB::raw('(
    SELECT 
        ImportedFileId, 
        SUM(MaleCount) as total_male_count,
        SUM(FemaleCount) as total_female_count,
        AVG(MalePercentage) as avg_male_percentage,
        AVG(FemalePercentage) as avg_female_percentage,
        SUM(GrandTotal) as total_grand_total,
        AVG(GrandPercentage) as avg_grand_percentage
    FROM gender
    GROUP BY ImportedFileId
) as gender_summary'), 'if.Id', '=', 'gender_summary.ImportedFileId');

            // Handle search functionality
            if ($request->filled('search')) {
                $search = $request->search;
                $datasets->where(function($query) use ($search) {
                    $query->where('sy.school_year', 'like', "%{$search}%")
                          ->orWhere('sem.semester_type', 'like', "%{$search}%")
                          ->orWhere('c.campus_name', 'like', "%{$search}%")
                          ->orWhere('uf.Filename', 'like', "%{$search}%");
                });
            }


            // Handle filtering by selected school years
            if ($request->filled('school_years') && is_array($request->school_years)) {
                $datasets->whereIn('sy.school_year_id', $request->school_years);
            }

            // Handle filtering by selected semesters
            if ($request->filled('semesters') && is_array($request->semesters)) {
                $datasets->whereIn('sem.semester_id', $request->semesters);
            }

            // Handle filtering by selected campuses
            if ($request->filled('campuses') && is_array($request->campuses)) {
                $datasets->whereIn('c.campus_id', $request->campuses);
            }

            // Default ordering
            $datasets->orderBy('sy.school_year', 'desc')
                    ->orderBy('sem.semester_type', 'asc')
                    ->orderBy('c.campus_name', 'asc');

            $importedFiles = $datasets->paginate(12);
            // If no datasets, provide an empty paginator to avoid errors in Blade
            if (!$importedFiles) {
                $importedFiles = new \Illuminate\Pagination\LengthAwarePaginator([], 0, 12);
            }


            // Get ALL school years and semesters in the database (not just those with datasets)
            $availableSchoolYears = DB::table('school_years')
                ->select(['school_year_id', 'school_year'])
                ->orderBy('school_year', 'desc')
                ->get();

            $availableSemesters = DB::table('dimsemester')
                ->select(['semester_id', 'semester_type'])
                ->orderBy('semester_type', 'asc')
                ->get();

            // Get all available campuses for filter dropdown
            $availableCampuses = DB::table('imported_file as if')
                ->join('campuses as c', 'if.CampusId', '=', 'c.campus_id')
                ->join('template as t', 'if.TemplateId', '=', 't.Id')
                ->where('if.isShow', 1)
                ->where('t.Name', 'like', '%gender%')
                ->select([
                    'c.campus_id',
                    'c.campus_name',
                    DB::raw('COUNT(DISTINCT if.Id) as dataset_count')
                ])
                ->groupBy('c.campus_id', 'c.campus_name')
                ->orderBy('c.campus_name', 'asc')
                ->get();

            return view('genderdata.page', compact('importedFiles', 'availableSchoolYears', 'availableSemesters', 'availableCampuses'));

        } catch (\Exception $e) {
            Log::error('Error in gender data index:', [
                'message' => $e->getMessage(),
                'trace' => $e->getTraceAsString()
            ]);
            // Always return the view, but with empty paginator and filter lists
            $importedFiles = new \Illuminate\Pagination\LengthAwarePaginator([], 0, 12);
            $availableSchoolYears = collect();
            $availableSemesters = collect();
            return view('genderdata.page', compact('importedFiles', 'availableSchoolYears', 'availableSemesters'));
        }
    }

    public function variable(Request $request)
    {
        Log::info('Variable method called with:', [
            'all_params' => $request->all()
        ]);

        // Multi-dataset selection (new approach)
        if ($request->has('dataset_ids')) {
            $ids = $request->input('dataset_ids');
            if (!is_array($ids)) {
                $ids = [$ids];
            }
            $selectedDatasets = DB::table('imported_file as if')
                ->join('school_years as sy', 'if.SchoolYearId', '=', 'sy.school_year_id')
                ->join('dimsemester as sem', 'if.SemesterId', '=', 'sem.semester_id')
                ->join('campuses as c', 'if.CampusId', '=', 'c.campus_id')
                ->join('upload_file_new as uf', 'if.UploadFileId', '=', 'uf.Id')
                ->whereIn('if.Id', $ids)
                ->select([
                    'if.Id as upload_id',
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
                return redirect()->route('genderdata.page')->with('error', 'No datasets found for selection');
            }

            // Get all unique programs present in the selected files
            $programs = DB::table('gender')
                ->join('programs', 'gender.ProgramId', '=', 'programs.Id')
                ->whereIn('gender.ImportedFileId', $ids)
                ->select('programs.Id', 'programs.Name as program_name')
                ->distinct()
                ->orderBy('programs.Name')
                ->get();


                $metrics = [
                    ['id' => 'male_count', 'name' => 'Male Count'],
                    ['id' => 'male_percentage', 'name' => 'Male Percentage'],
                    ['id' => 'female_count', 'name' => 'Female Count'],
                    ['id' => 'female_percentage', 'name' => 'Female Percentage'],
                    ['id' => 'grand_total', 'name' => 'Grand Total'],
                    ['id' => 'grand_percentage', 'name' => 'Grand Percentage'],
                ];

            return view('genderdata.variable', [
                'selectedDatasets' => $selectedDatasets,
                'programs' => $programs,
                'metrics' => $metrics
            ]);
        }

        // Fallback: legacy single dataset (for compatibility)
        if ($request->has('dataset_id')) {
            $dataset = DB::table('imported_file as if')
                ->join('school_years as sy', 'if.SchoolYearId', '=', 'sy.school_year_id')
                ->join('dimsemester as sem', 'if.SemesterId', '=', 'sem.semester_id')
                ->join('campuses as c', 'if.CampusId', '=', 'c.campus_id')
                ->join('upload_file_new as uf', 'if.UploadFileId', '=', 'uf.Id')
                ->where('if.Id', $request->dataset_id)
                ->select([
                    'if.Id as upload_id',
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
                return redirect()->route('genderdata.page')->with('error', 'Dataset not found');
            }

            $programs = DB::table('gender')
                ->join('programs', 'gender.ProgramId', '=', 'programs.Id')
                ->where('gender.ImportedFileId', $dataset->upload_id)
                ->select('programs.Id', 'programs.Name as program_name')
                ->distinct()
                ->orderBy('programs.Name')
                ->get();

            $metrics = [
                ['id' => 'male_count', 'name' => 'Male Count'],
                ['id' => 'male_percentage', 'name' => 'Male Percentage'],
                ['id' => 'female_count', 'name' => 'Female Count'],
                ['id' => 'female_percentage', 'name' => 'Female Percentage'],
                ['id' => 'grand_total', 'name' => 'Grand Total'],
                ['id' => 'grand_percentage', 'name' => 'Grand Percentage'],
            ];

            return view('genderdata.variable', [
                'selectedDatasets' => collect([$dataset]),
                'programs' => $programs,
                'metrics' => $metrics
            ]);
        }

        return redirect()->route('genderdata.page')->with('error', 'No dataset(s) selected');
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
                    $q->where('Name', 'like', '%gender%');
                })
                ->get();

            if ($files->isEmpty()) {
                return redirect()->route('genderdata.page')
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
                        'total_male_count' => 0,
                        'total_female_count' => 0
                    ];
                }
                $campusData[$campusId]['file_count']++;
                $campusData[$campusId]['total_male_count'] += DB::table('gender')
                    ->where('ImportedFileId', $file->Id)
                    ->sum('MaleCount');
                $campusData[$campusId]['total_female_count'] += DB::table('gender')
                    ->where('ImportedFileId', $file->Id)
                    ->sum('FemaleCount');
            }
            $availableCampuses = array_values($campusData);

            // Get all available programs across all files in this group
            $fileIds = $files->pluck('Id')->toArray();
            
            $programs = DB::table('gender')
                ->join('programs', 'gender.ProgramId', '=', 'programs.Id')
                ->whereIn('gender.ImportedFileId', $fileIds)
                ->select([
                    'programs.Id',
                    'programs.Name as program_name',
                    DB::raw('COUNT(DISTINCT gender.ImportedFileId) as file_count'),
DB::raw('SUM(gender.MaleCount) as total_male_count'),
DB::raw('SUM(gender.FemaleCount) as total_female_count'),
DB::raw('AVG(gender.MalePercentage) as avg_male_percentage'),
DB::raw('AVG(gender.FemalePercentage) as avg_female_percentage'),
DB::raw('SUM(gender.GrandTotal) as total_grand_total'),
DB::raw('AVG(gender.GrandPercentage) as avg_grand_percentage'),                ])
                ->groupBy('programs.Id', 'programs.Name')
                ->orderBy('programs.Name')
                ->get();

            // Get school year and semester info for display
            $schoolYear = $files->first()->schoolYear;
            $semester = $files->first()->semester;

            // Get available metrics
            $metrics = [
                ['id' => 'male_count', 'name' => 'Male Count'],
                ['id' => 'male_percentage', 'name' => 'Male Percentage'],
                ['id' => 'female_count', 'name' => 'Female Count'],
                ['id' => 'female_percentage', 'name' => 'Female Percentage'],
                ['id' => 'grand_total', 'name' => 'Grand Total'],
                ['id' => 'grand_percentage', 'name' => 'Grand Percentage'],
            ];

            return view('genderdata.variable', [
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
            
            return redirect()->route('genderdata.page')
                           ->with('error', 'Error loading variables: ' . $e->getMessage());
        }
    }

    public function step3(Request $request)
    {
        Log::info('Step3 method called with:', [
            'all_params' => $request->all()
        ]);

        // Multi-dataset selection (new approach)
        if ($request->has('dataset_ids')) {
            $ids = $request->input('dataset_ids');
            if (!is_array($ids)) {
                $ids = [$ids];
            }
            if (empty($ids)) {
                return redirect()->route('genderdata.page')->with('error', 'No datasets selected');
            }
            if (!$request->has('metrics') || !$request->has('programs')) {
                return redirect()->route('genderdata.variable', ['dataset_ids' => $ids])
                    ->with('error', 'Please select at least one metric and one program');
            }

            // Get all selected files
            $selectedDatasets = DB::table('imported_file as if')
                ->join('school_years as sy', 'if.SchoolYearId', '=', 'sy.school_year_id')
                ->join('dimsemester as sem', 'if.SemesterId', '=', 'sem.semester_id')
                ->join('campuses as c', 'if.CampusId', '=', 'c.campus_id')
                ->join('upload_file_new as uf', 'if.UploadFileId', '=', 'uf.Id')
                ->whereIn('if.Id', $ids)
                ->select([
                    'if.Id as upload_id',
                    'sy.school_year_id',
                    'sy.school_year',
                    'sem.semester_id',
                    'sem.semester_type as semester_name',
                    'c.campus_id',
                    'c.campus_name',
                    'uf.Filename as file_name',
                    'uf.CreatedOn as upload_date'
                ])->get();

            // Attach programs array to each dataset
            foreach ($selectedDatasets as $dataset) {
                $dataset->programs = DB::table('gender')
                    ->join('programs', 'gender.ProgramId', '=', 'programs.Id')
                    ->where('gender.ImportedFileId', $dataset->upload_id)
                    ->select('programs.Name as program_name')
                    ->distinct()
                    ->pluck('program_name')
                    ->toArray();
            }

            // Aggregate total gender across all selected files
            $total_male_count = (int) DB::table('gender')
                ->whereIn('ImportedFileId', $ids)
                ->sum('MaleCount');
            $total_female_count = (int) DB::table('gender')
                ->whereIn('ImportedFileId', $ids)
                ->sum('FemaleCount');
            // Per-campus, per-program stats
            $campusProgramStats = [];
            foreach ($selectedDatasets as $dataset) {
                $campus = $dataset->campus_name;
                $fileId = $dataset->upload_id;
                $campus_male_count = (int) DB::table('gender')
                    ->where('ImportedFileId', $fileId)
                    ->sum('MaleCount');
                $campus_female_count = (int) DB::table('gender')
                    ->where('ImportedFileId', $fileId)
                    ->sum('FemaleCount');
                $campus_total = $campus_male_count + $campus_female_count;
                // Always get all programs present in this campus's dataset
                $programs = DB::table('gender')
                    ->join('programs', 'gender.ProgramId', '=', 'programs.Id')
                    ->where('gender.ImportedFileId', $fileId)
                    ->select([
                        'programs.Id as program_id',
                        'programs.Name as program_name',
                        DB::raw('SUM(gender.MaleCount) as total_male_count'),
                        DB::raw('SUM(gender.FemaleCount) as total_female_count'),
                        DB::raw('AVG(gender.MalePercentage) as avg_male_percentage'),
                        DB::raw('AVG(gender.FemalePercentage) as avg_female_percentage'),
                        DB::raw('SUM(gender.GrandTotal) as total_grand_total'),
                        DB::raw('AVG(gender.GrandPercentage) as avg_grand_percentage'),
                    ])
                    ->groupBy('programs.Id', 'programs.Name')
                    ->get();
                foreach ($programs as $prog) {
                    $campusProgramStats[$campus][$prog->program_name] = [
                        'total_male_count' => (int) $prog->total_male_count,
                        'total_female_count' => (int) $prog->total_female_count,
                        'avg_male_percentage' => (float) $prog->avg_male_percentage,
                        'avg_female_percentage' => (float) $prog->avg_female_percentage,
                        'male_percentage_of_campus' => $campus_total > 0 ? round(($prog->total_male_count / $campus_total) * 100, 2) : 0.0,
                        'female_percentage_of_campus' => $campus_total > 0 ? round(($prog->total_female_count / $campus_total) * 100, 2) : 0.0
                    ];
                }
            }

            // Aggregate program stats (all campuses, for All Campuses view)
            $programStats = DB::table('gender')
                ->join('programs', 'gender.ProgramId', '=', 'programs.Id')
                ->whereIn('gender.ImportedFileId', $ids)
                ->whereIn('gender.ProgramId', $request->programs)
                ->select([
                    'programs.Id as program_id',
                    'programs.Name as program_name',
                    DB::raw('SUM(gender.MaleCount) as total_male_count'),
                    DB::raw('SUM(gender.FemaleCount) as total_female_count'),
                    DB::raw('AVG(gender.MalePercentage) as avg_male_percentage'),
                    DB::raw('AVG(gender.FemalePercentage) as avg_female_percentage'),
                    DB::raw('SUM(gender.GrandTotal) as total_grand_total'),
                    DB::raw('AVG(gender.GrandPercentage) as avg_grand_percentage'),
                ])
                ->groupBy('programs.Id', 'programs.Name')
                ->orderBy('total_male_count', 'desc')
                ->get()
                ->map(function ($stat) use ($total_male_count, $total_female_count) {
                    $total = $total_male_count + $total_female_count;
                    $stat->total = (int) $stat->total_male_count + (int) $stat->total_female_count;
                    $stat->percentage_of_total = ($total > 0)
                        ? round(($stat->total / $total) * 100, 2)
                        : 0.0;
                    return $stat;
                });

            return view('genderdata.step3', [
                'request' => $request,
                'selectedDatasets' => $selectedDatasets,
                'programStats' => $programStats,
                'total_male_count' => $total_male_count,
                'total_female_count' => $total_female_count,
                'campusProgramStats' => $campusProgramStats
            ]);
        }

        // Fallback: legacy single dataset (for compatibility)
        if ($request->has('dataset_id')) {
            if (!$request->has('metrics') || !$request->has('programs')) {
                return redirect()->route('genderdata.variable', ['dataset_id' => $request->dataset_id])
                    ->with('error', 'Please select at least one metric and one program');
            }
            $dataset = DB::table('imported_file as if')
                ->join('school_years as sy', 'if.SchoolYearId', '=', 'sy.school_year_id')
                ->join('dimsemester as sem', 'if.SemesterId', '=', 'sem.semester_id')
                ->join('campuses as c', 'if.CampusId', '=', 'c.campus_id')
                ->join('upload_file_new as uf', 'if.UploadFileId', '=', 'uf.Id')
                ->where('if.Id', $request->dataset_id)
                ->select([
                    'if.Id as upload_id',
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
                return redirect()->route('genderdata.page')->with('error', 'Dataset not found');
            }

            $total_male_count = (int) DB::table('gender')
                ->where('ImportedFileId', $dataset->upload_id)
                ->sum('MaleCount');
            $total_female_count = (int) DB::table('gender')
                ->where('ImportedFileId', $dataset->upload_id)
                ->sum('FemaleCount');
            $programStats = DB::table('gender')
                ->join('programs', 'gender.ProgramId', '=', 'programs.Id')
                ->where('gender.ImportedFileId', $dataset->upload_id)
                ->whereIn('gender.ProgramId', $request->programs)
                ->select([
                    'programs.Id as program_id',
                    'programs.Name as program_name',
                    DB::raw('SUM(gender.MaleCount) as total_male_count'),
                    DB::raw('SUM(gender.FemaleCount) as total_female_count'),
                    DB::raw('AVG(gender.MalePercentage) as avg_male_percentage'),
                    DB::raw('AVG(gender.FemalePercentage) as avg_female_percentage'),
                    DB::raw('SUM(gender.GrandTotal) as total_grand_total'),
                    DB::raw('AVG(gender.GrandPercentage) as avg_grand_percentage'),
                ])
                ->groupBy('programs.Id', 'programs.Name')
                ->orderBy('total_male_count', 'desc')
                ->get();

            return view('genderdata.step3', [
                'request' => $request,
                'selectedDatasets' => collect([$dataset]),
                'programStats' => $programStats,
                'total_male_count' => $total_male_count,
                'total_female_count' => $total_female_count
            ]);
        }

        return redirect()->route('genderdata.page')->with('error', 'No dataset(s) selected');
    }

    /**
     * Handle grouped dataset step3 (new approach)
     */
    private function handleGroupedStep3(Request $request)
    {
        Log::info('Handling grouped step3 with:', $request->all());

        // Validate required parameters
        if (!$request->has('metrics') || !$request->has('programs')) {
            return redirect()->route('genderdata.variable', [
                'school_year_id' => $request->school_year_id,
                'semester_id' => $request->semester_id
            ])->with('error', 'Please select at least one metric and one program');
        }

        try {
            // Get all files for this School Year + Semester combination
            $baseQuery = \App\Models\ImportedFile::with(['campus', 'schoolYear', 'semester', 'uploadFile'])
                ->where('SchoolYearId', $request->school_year_id)
                ->where('SemesterId', $request->semester_id)
                ->where('isShow', 1)
                ->whereHas('template', function($q) {
                    $q->where('Name', 'like', '%gender%');
                });

            // Filter by selected campuses if specified
            if ($request->has('campuses') && !empty($request->campuses)) {
                $baseQuery->whereIn('CampusId', $request->campuses);
            }

            $files = $baseQuery->get();
            $fileIds = $files->pluck('Id')->toArray();

            if (empty($fileIds)) {
                return redirect()->route('genderdata.variable', [
                    'school_year_id' => $request->school_year_id,
                    'semester_id' => $request->semester_id
                ])->with('error', 'No data found for selected criteria');
            }

            // Calculate total gender across all selected data
            $total_male_count = DB::table('gender')
                ->whereIn('ImportedFileId', $fileIds)
                ->sum('MaleCount');
            $total_female_count = DB::table('gender')
                ->whereIn('ImportedFileId', $fileIds)
                ->sum('FemaleCount');

            // Get program statistics
            $programStats = DB::table('gender')
                ->join('programs', 'gender.ProgramId', '=', 'programs.Id')
                ->whereIn('gender.ImportedFileId', $fileIds)
                ->whereIn('gender.ProgramId', $request->programs)
                ->select([
                    'programs.Id as program_id',
                    'programs.Name as program_name',
DB::raw('SUM(gender.MaleCount) as total_male_count'),
DB::raw('SUM(gender.FemaleCount) as total_female_count'),
DB::raw('AVG(gender.MalePercentage) as avg_male_percentage'),
DB::raw('AVG(gender.FemalePercentage) as avg_female_percentage'),
DB::raw('SUM(gender.GrandTotal) as total_grand_total'),
DB::raw('AVG(gender.GrandPercentage) as avg_grand_percentage'),                ])
                ->groupBy('programs.Id', 'programs.Name')
                ->orderBy('total_male_count', 'desc')
                ->get()
                ->map(function ($stat) use ($total_male_count, $total_female_count) {
                    $total = $total_male_count + $total_female_count;
                    $stat->total = (int) $stat->total_male_count + (int) $stat->total_female_count;
                    $stat->percentage_of_total = ($total > 0)
                        ? round(($stat->total / $total) * 100, 2)
                        : 0.0;
                    return $stat;
                });

            // Get dataset information
            $datasetInfo = [
                'school_year' => $files->first()->schoolYear->school_year ?? 'Unknown',
                'semester' => $files->first()->semester->semester_type ?? 'Unknown',
                'total_files' => $files->count(),
                'campuses' => $files->map(function($file) {
                    return $file->campus->campus_name ?? 'Unknown';
                })->unique()->values()->toArray(),
                'date_range' => [
                    'earliest' => $files->min('uploadFile.CreatedOn'),
                    'latest' => $files->max('uploadFile.CreatedOn')
                ]
            ];

            // Create a dummy dataset object for backward compatibility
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

            return view('genderdata.step3', [
                'request' => $request,
                'programStats' => $programStats,
                'total_male_count' => $total_male_count,
                'total_female_count' => $total_female_count,
                'datasetInfo' => $datasetInfo,
                'selectedMetrics' => $request->metrics,
                'isGroupedView' => true,
                'dataset' => $dummyDataset, // Dummy dataset for backward compatibility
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
            
            return redirect()->route('genderdata.variable', [
                'school_year_id' => $request->school_year_id,
                'semester_id' => $request->semester_id
            ])->with('error', 'Error generating analysis: ' . $e->getMessage());
        }
    }

    public function export(Request $request)
    {
        Log::info('ENROLLMENT EXPORT STARTED - Request received', [
            'method' => $request->method(),
            'export_type' => $request->input('export_type'),
            'dataset_id' => $request->input('dataset_id'),
            'all_inputs' => $request->all()
        ]);

        // Validate request data
        $request->validate([
            'export_type' => 'required|in:pdf,xlsx,doc,jpg',
            'dataset_id' => 'required',
            'metrics' => 'required|array',
            'programs' => 'required|array',
            'table_data' => 'required|array',
            'table_data.headers' => 'required|array',
            'table_data.rows' => 'required|array',
            'view_type' => 'required|in:chart,table',
            'chart_image' => 'nullable|string'  // Base64 encoded image data
        ]);

        try {
            // Get dataset from our database structure
            $dataset = DB::table('imported_file')
                ->join('upload_file_new', 'imported_file.UploadFileId', '=', 'upload_file_new.Id')
                ->where('imported_file.Id', $request->dataset_id)
                ->select('imported_file.*', 'upload_file_new.Filename as file_name', 'upload_file_new.CreatedOn as upload_date')
                ->firstOrFail();
            
            $exportType = $request->export_type;
            $tableData = $request->table_data;
            $viewType = $request->view_type;

                        // Handle JPG export for chart view
            if ($exportType === 'jpg' && $viewType === 'chart' && $request->chart_image) {
                Log::info('Processing chart image export');
                
                // Decode base64 image data
                $imageData = $request->chart_image;
                
                // Remove data URL prefix if present (support both jpeg and png data URLs)
                if (strpos($imageData, 'data:image/') === 0) {
                    $imageData = preg_replace('/^data:image\/[^;]+;base64,/', '', $imageData);
                }
                
                // Decode base64 to binary
                $imageBinary = base64_decode($imageData);
                
                if ($imageBinary === false) {
                    Log::error('Failed to decode base64 image data');
                    throw new \Exception('Invalid image data');
                }
                
                // Create temporary file paths
                $tempDir = storage_path('app/temp');
                if (!file_exists($tempDir)) {
                    mkdir($tempDir, 0755, true);
                }
                
                $tempPath = $tempDir . '/chart_' . time() . '.jpg';
                
                try {
                    // Create image resource from the decoded data
                    $sourceImage = imagecreatefromstring($imageBinary);
                    
                    if ($sourceImage === false) {
                        throw new \Exception('Failed to create image from data');
                    }
                    
                    // Get dimensions
                    $width = imagesx($sourceImage);
                    $height = imagesy($sourceImage);
                    
                    // Create a new true color image with white background
                    $newImage = imagecreatetruecolor($width, $height);
                    $white = imagecolorallocate($newImage, 255, 255, 255);
                    imagefill($newImage, 0, 0, $white);
                    
                    // Copy the source image onto the white background
                    imagecopy($newImage, $sourceImage, 0, 0, 0, 0, $width, $height);
                    
                    // Save as JPEG with high quality
                    $success = imagejpeg($newImage, $tempPath, 95);
                    
                    // Clean up memory
                    imagedestroy($sourceImage);
                    imagedestroy($newImage);
                    
                    if (!$success) {
                        throw new \Exception('Failed to save JPEG image');
                    }
                    
                    Log::info('Successfully processed chart image: ' . $tempPath . ' (' . filesize($tempPath) . ' bytes)');
                    
                } catch (\Exception $e) {
                    // Fallback: Save the raw binary data
                    Log::warning('Image processing failed, using fallback: ' . $e->getMessage());
                    file_put_contents($tempPath, $imageBinary);
                }
                
                // Return the image file as download
                return response()->download($tempPath, 'enrollment_chart_' . date('Y-m-d') . '.jpg', [
                    'Content-Type' => 'image/jpeg',
                    'Content-Disposition' => 'attachment; filename="enrollment_chart_' . date('Y-m-d') . '.jpg"'
                ])->deleteFileAfterSend(true);
            }

            // Convert table data to Excel compatible format
            $headers = $tableData['headers'];
            $rows = $tableData['rows'];
            $excelData = array_merge([$headers], $rows);

            // Export based on type
            // Prepare calculation cards data
            $calculations = [];
            if (in_array('enrollment_count', $request->metrics)) {
                // Calculate total gender from rows
                $totalEnrollCount = collect($rows)->sum(function($row) {
                    return isset($row[1]) ? (int)str_replace(',', '', $row[1]) : 0;
                });
                

$calculations = [
    [
        'label' => 'Total Male Count',
        'value' => number_format(collect($rows)->sum(function($row) {
            // Adjust index if needed: 1 = MaleCount
            return isset($row[1]) ? (int)str_replace(',', '', $row[1]) : 0;
        }))
    ],
    [
        'label' => 'Total Female Count',
        'value' => number_format(collect($rows)->sum(function($row) {
            // Adjust index if needed: 3 = FemaleCount
            return isset($row[3]) ? (int)str_replace(',', '', $row[3]) : 0;
        }))
    ],
    [
        'label' => 'Average Male Percentage',
        'value' => number_format(collect($rows)->avg(function($row) {
            // Adjust index if needed: 2 = MalePercentage
            return isset($row[2]) ? (float)str_replace(['%', ','], '', $row[2]) : 0;
        }), 2) . '%'
    ],
    [
        'label' => 'Average Female Percentage',
        'value' => number_format(collect($rows)->avg(function($row) {
            // Adjust index if needed: 4 = FemalePercentage
            return isset($row[4]) ? (float)str_replace(['%', ','], '', $row[4]) : 0;
        }), 2) . '%'
    ],
];
            }

            switch ($exportType) {
                case 'pdf':
                    try {
                        Log::info('Starting PDF generation for gender data', [
                            'headers_count' => count($headers),
                            'rows_count' => count($rows),
                            'view_type' => $viewType,
                            'has_chart_image' => isset($request->chart_image)
                        ]);

                        $pdf = PDF::loadView('exports.template', [
                            'headers' => $headers,
                            'rows' => $rows,
                            'dataset' => $dataset,
                            'chartImage' => $viewType === 'chart' ? $request->chart_image : null,
                            'calculations' => $calculations
                        ]);
                        
                        $pdf->setPaper('A4', 'portrait');
                        
                        Log::info('PDF generated successfully, preparing download');
                        return $pdf->download('enrollment_data_' . date('Y-m-d') . '.pdf');
                    } catch (\Exception $e) {
                        Log::error('PDF generation failed', [
                            'error' => $e->getMessage(),
                            'file' => $e->getFile(),
                            'line' => $e->getLine(),
                            'trace' => $e->getTraceAsString()
                        ]);
                        return response()->json(['error' => 'PDF generation failed: ' . $e->getMessage()], 500);
                    }

                case 'xlsx':
                    try {
                        // Validate that we have data
                        if (empty($rows)) {
                            throw new \Exception('No data available for export');
                        }
                        
                        // Convert array to collection
                        $excelCollection = new Collection($rows);
                        $export = new StatsExport($excelCollection);
                        $export->setHeadings($headers);
                        
                        return Excel::download($export, 'enrollment_data_' . date('Y-m-d') . '.xlsx');
                    } catch (\Exception $e) {
                        Log::error('Excel generation failed: ' . $e->getMessage());
                        return response()->json(['error' => 'Excel generation failed: ' . $e->getMessage()], 500);
                    }

                case 'doc':
                    // Create Word document
                    $doc = new PhpWord();
                    
                    // Add styles
                    $doc->addFontStyle('header', ['bold' => true, 'size' => 18, 'name' => 'Arial', 'color' => '800000']);
                    $doc->addFontStyle('subheader', ['bold' => true, 'size' => 16, 'name' => 'Arial', 'color' => '800000']);
                    $doc->addFontStyle('sub2header', ['bold' => true, 'size' => 14, 'name' => 'Arial', 'color' => '666666']);
                    $doc->addFontStyle('normal', ['size' => 12, 'name' => 'Arial']);
                    $doc->addFontStyle('card-label', ['size' => 12, 'color' => '666666', 'name' => 'Arial']);
                    $doc->addFontStyle('card-value', ['bold' => true, 'size' => 16, 'color' => '800000', 'name' => 'Arial']);
                    $doc->addParagraphStyle('center', ['alignment' => 'center', 'spaceAfter' => 100]);
                    
                    $section = $doc->addSection();
                    
                    // Add logo
                    $logoPath = public_path('images/puplogo.png');
                    if (file_exists($logoPath)) {
                        $section->addImage($logoPath, [
                            'width' => 80,
                            'alignment' => 'center'
                        ]);
                        $section->addTextBreak();
                    }

                    // Add headers matching PDF template
                    $section->addText('POLYTECHNIC UNIVERSITY OF THE PHILIPPINES', 'header', 'center');
                    $section->addText('OPEN STATISTICAL BULLETIN', 'subheader', 'center');
                    $section->addText('ENROLLMENT REPORT', 'subheader', 'center');
                    $section->addText($dataset->file_name ?? 'DATA REPORT', 'sub2header', 'center');
                    
                    $section->addTextBreak();

                    // Add calculation cards BEFORE the table if metrics include gender count
                    if (!empty($calculations)) {
                        // Create a table for calculation cards
                        $cardTable = $section->addTable([
                            'borderSize' => 0,
                            'cellMargin' => 80,
                            'width' => 100 * 50,
                            'alignment' => 'center'
                        ]);
                        $cardRow = $cardTable->addRow();
                        
                        foreach ($calculations as $calc) {
                            $cell = $cardRow->addCell(2000, ['bgColor' => 'F8F8F8', 'borderSize' => 6, 'borderColor' => 'DDDDDD']);
                            $cell->addText($calc['label'], 'card-label', ['alignment' => 'center']);
                            $cell->addText($calc['value'], 'card-value', ['alignment' => 'center']);
                        }
                        
                        $section->addTextBreak(2);
                    }
                    
                    // Create table with enhanced styling and center alignment
                    $tableStyle = [
                        'borderSize' => 6,
                        'borderColor' => '000000',
                        'width' => 100 * 50, // 100%
                        'cellMargin' => 80,
                        'alignment' => 'center'
                    ];
                    $firstRowStyle = ['bgColor' => 'DDDDDD'];
                    $table = $section->addTable($tableStyle);
                    
                    // Add header row with background color
                    $table->addRow();
                    foreach ($headers as $header) {
                        $cell = $table->addCell(2000, $firstRowStyle);
                        $cell->addText($header, ['bold' => true], ['alignment' => 'center']);
                    }
                    
                    // Add data rows with proper formatting
                    foreach ($rows as $row) {
                        $table->addRow();
                        foreach ($row as $cellValue) {
                            $formattedValue = is_numeric($cellValue) ? number_format($cellValue) : $cellValue;
                            $cell = $table->addCell(2000);
                            $cell->addText($formattedValue, [], ['alignment' => 'center']);
                        }
                    }

                    // Add chart image if in chart view
                    if ($viewType === 'chart' && $request->chart_image) {
                        $section->addTextBreak();
                        try {
                            // Clean the base64 string and decode
                            $imageData = base64_decode(preg_replace('#^data:image/\w+;base64,#i', '', $request->chart_image));
                            
                            // Create a temp PNG file (PNG is widely supported)
                            $tempFile = storage_path('app/temp/') . uniqid('chart_') . '.png';
                            file_put_contents($tempFile, $imageData);
                            
                            // Verify the image was created and is valid
                            if (file_exists($tempFile) && filesize($tempFile) > 0) {
                                // Add the image with specific format options
                                $section->addImage($tempFile, [
                                    'width' => 450,
                                    'height' => 300,
                                    'alignment' => 'center',
                                    'wrappingStyle' => 'inline'
                                ]);
                            }
                            
                            // Clean up the temp file
                            if (file_exists($tempFile)) {
                                unlink($tempFile);
                            }
                        } catch (\Exception $e) {
                            Log::error('Failed to add chart to Word document: ' . $e->getMessage());
                        }
                    }

                    // Save document
                    $fileName = 'enrollment_data_' . date('Y-m-d') . '.docx';
                    $tempFile = storage_path('app/temp/' . $fileName);
                    
                    // Ensure temp directory exists
                    if (!file_exists(storage_path('app/temp'))) {
                        mkdir(storage_path('app/temp'), 0755, true);
                    }

                    $objWriter = IOFactory::createWriter($doc, 'Word2007');
                    $objWriter->save($tempFile);
                    
                    return response()->download($tempFile, $fileName)->deleteFileAfterSend(true);

                default:
                    throw new \Exception('Invalid export type');
            }
        } catch (\Exception $e) {
            Log::error('Export error: ' . $e->getMessage());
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
            
            if (!$request->has('school_year_id') || !$request->has('semester_id')) {
                Log::warning('Missing required parameters', $request->all());
                return response()->json(['error' => 'Missing required parameters'], 400);
            }

            // Get base files for this School Year + Semester
            $baseQuery = \App\Models\ImportedFile::with(['template'])
                ->where('SchoolYearId', $request->school_year_id)
                ->where('SemesterId', $request->semester_id)
                ->where('isShow', 1)
                ->whereHas('template', function($q) {
                    $q->where('Name', 'like', '%gender%');
                });

            // Filter by selected campuses if provided
            if ($request->has('campus_ids') && !empty($request->campus_ids)) {
                $campusIds = is_array($request->campus_ids) ? $request->campus_ids : explode(',', $request->campus_ids);
                Log::info('Filtering by campus IDs', ['campus_ids' => $campusIds]);
                $baseQuery->whereIn('CampusId', $campusIds);
            }

            $files = $baseQuery->get();
            $fileIds = $files->pluck('Id')->toArray();
            
            Log::info('Found files', ['file_count' => count($fileIds), 'file_ids' => $fileIds]);

            if (empty($fileIds)) {
                Log::info('No files found for criteria');
                return response()->json(['programs' => []]);
            }

            // Get programs available in the selected campus files
            $programs = DB::table('gender')
                ->join('programs', 'gender.ProgramId', '=', 'programs.Id')
                ->whereIn('gender.ImportedFileId', $fileIds)
                ->select([
                    'programs.Id',
                    'programs.Name as program_name',
                    DB::raw('COUNT(DISTINCT gender.ImportedFileId) as file_count'),
DB::raw('SUM(gender.MaleCount) as total_male_count'),
DB::raw('SUM(gender.FemaleCount) as total_female_count'),
DB::raw('AVG(gender.MalePercentage) as avg_male_percentage'),
DB::raw('AVG(gender.FemalePercentage) as avg_female_percentage'),
DB::raw('SUM(gender.GrandTotal) as total_grand_total'),
DB::raw('AVG(gender.GrandPercentage) as avg_grand_percentage'),                ])
                ->groupBy('programs.Id', 'programs.Name')
                ->orderBy('programs.Name')
                ->get();

            Log::info('Found programs', ['program_count' => count($programs)]);

            return response()->json(['programs' => $programs]);

        } catch (\Exception $e) {
            Log::error('Error in getProgramsByCampuses:', [
                'message' => $e->getMessage(),
                'trace' => $e->getTraceAsString(),
                'request_data' => $request->all()
            ]);
            return response()->json(['error' => $e->getMessage()], 500);
        }
    }

    /**
     * AJAX endpoint for filtering datasets without page reload
     */
    public function filterDatasets(Request $request)
    {
        try {
            // Get all datasets (per file/campus)
            $datasets = DB::table('imported_file as if')
                ->join('school_years as sy', 'if.SchoolYearId', '=', 'sy.school_year_id')
                ->join('dimsemester as sem', 'if.SemesterId', '=', 'sem.semester_id')
                ->join('campuses as c', 'if.CampusId', '=', 'c.campus_id')
                ->join('template as t', 'if.TemplateId', '=', 't.Id')
                ->join('upload_file_new as uf', 'if.UploadFileId', '=', 'uf.Id')
                ->where('if.isShow', 1)
                ->where('t.Name', 'like', '%gender%')
                ->select([
                    'if.Id as upload_id',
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
->leftJoin(DB::raw('(
    SELECT 
        ImportedFileId, 
        SUM(MaleCount) as total_male_count,
        SUM(FemaleCount) as total_female_count,
        AVG(MalePercentage) as avg_male_percentage,
        AVG(FemalePercentage) as avg_female_percentage
    FROM gender
    GROUP BY ImportedFileId
) as gender_summary'), 'if.Id', '=', 'gender_summary.ImportedFileId');

            // Handle search functionality
            if ($request->filled('search')) {
                $search = $request->search;
                $datasets->where(function($query) use ($search) {
                    $query->where('sy.school_year', 'like', "%{$search}%")
                          ->orWhere('sem.semester_type', 'like', "%{$search}%")
                          ->orWhere('c.campus_name', 'like', "%{$search}%")
                          ->orWhere('uf.Filename', 'like', "%{$search}%");
                });
            }


            // Handle filtering by selected school years
            if ($request->filled('school_years') && is_array($request->school_years)) {
                $datasets->whereIn('sy.school_year_id', $request->school_years);
            }

            // Handle filtering by selected semesters
            if ($request->filled('semesters') && is_array($request->semesters)) {
                $datasets->whereIn('sem.semester_id', $request->semesters);
            }

            // Handle filtering by selected campuses
            if ($request->filled('campuses') && is_array($request->campuses)) {
                $datasets->whereIn('c.campus_id', $request->campuses);
            }

            // Default ordering
            $datasets->orderBy('sy.school_year', 'desc')
                    ->orderBy('sem.semester_type', 'asc')
                    ->orderBy('c.campus_name', 'asc');

            $importedFiles = $datasets->paginate(12);


            // Get ALL school years and semesters in the database (not just those with datasets)
            $availableSchoolYears = DB::table('school_years')
                ->select(['school_year_id', 'school_year'])
                ->orderBy('school_year', 'desc')
                ->get();

            $availableSemesters = DB::table('dimsemester')
                ->select(['semester_id', 'semester_type'])
                ->orderBy('semester_type', 'asc')
                ->get();

            // Get all available campuses for filter dropdown
            $availableCampuses = DB::table('imported_file as if')
                ->join('campuses as c', 'if.CampusId', '=', 'c.campus_id')
                ->join('template as t', 'if.TemplateId', '=', 't.Id')
                ->where('if.isShow', 1)
                ->where('t.Name', 'like', '%gender%')
                ->select([
                    'c.campus_id',
                    'c.campus_name',
                    DB::raw('COUNT(DISTINCT if.Id) as dataset_count')
                ])
                ->groupBy('c.campus_id', 'c.campus_name')
                ->orderBy('c.campus_name', 'asc')
                ->get();

            // Return JSON response with the datasets and filter data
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
                    'prev_page_url' => $importedFiles->previousPageUrl()
                ],
                'filters' => [
                    'school_years' => $availableSchoolYears,
                    'semesters' => $availableSemesters,
                    'campuses' => $availableCampuses,
                    'active_school_years' => $request->school_years ?? [],
                    'active_semesters' => $request->semesters ?? [],
                    'active_campuses' => $request->campuses ?? []
                ]
            ]);

        } catch (\Exception $e) {
            Log::error('Error in AJAX filter datasets:', [
                'message' => $e->getMessage(),
                'trace' => $e->getTraceAsString()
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
            $datasets = DB::table('imported_file as if')
                ->join('school_years as sy', 'if.SchoolYearId', '=', 'sy.school_year_id')
                ->join('dimsemester as sem', 'if.SemesterId', '=', 'sem.semester_id')
                ->join('campuses as c', 'if.CampusId', '=', 'c.campus_id')
                ->join('template as t', 'if.TemplateId', '=', 't.Id')
                ->where('if.isShow', 1)
                ->where('t.Name', 'like', '%gender%');

            // Handle search functionality
            if ($request->filled('search')) {
                $search = $request->search;
                $datasets->where(function($query) use ($search) {
                    $query->where('uf.FileName', 'like', "%$search%")
                        ->orWhere('c.campus_name', 'like', "%$search%")
                        ->orWhere('sy.school_year', 'like', "%$search%")
                        ->orWhere('sem.semester_type', 'like', "%$search%")
                        ->orWhere('t.Name', 'like', "%$search%")
                        ->orWhere('if.Id', 'like', "%$search%")
                        ->orWhere('if.Notes', 'like', "%$search%")
                        ->orWhere('uf.CreatedOn', 'like', "%$search%")
                        ;
                });
            }

            // Handle filtering by selected school years
            if ($request->filled('school_years') && is_array($request->school_years)) {
                $datasets->whereIn('sy.school_year_id', $request->school_years);
            }

            // Handle filtering by selected semesters
            if ($request->filled('semesters') && is_array($request->semesters)) {
                $datasets->whereIn('sem.semester_id', $request->semesters);
            }

            // Handle filtering by selected campuses
            if ($request->filled('campuses') && is_array($request->campuses)) {
                $datasets->whereIn('c.campus_id', $request->campuses);
            }

            $ids = $datasets->pluck('if.Id');
            return response()->json(['ids' => $ids]);
        } catch (\Exception $e) {
            return response()->json(['error' => 'Failed to fetch IDs'], 500);
        }
    }
}

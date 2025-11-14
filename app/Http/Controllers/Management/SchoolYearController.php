<?php

namespace App\Http\Controllers\Management;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\SchoolYear;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;

class SchoolYearController extends Controller
{
    public function index(Request $request)
    {
        $sortColumn = $request->input('sort_column', 'school_year');
        $sortDirection = $request->input('sort_direction', 'desc');
        $allowedColumns = ['school_year'];
        $allowedDirections = ['asc', 'desc'];
        $column = in_array($sortColumn, $allowedColumns) ? $sortColumn : 'school_year';
        $direction = in_array($sortDirection, $allowedDirections) ? $sortDirection : 'desc';

        // For school_year, sort by the first year in the range
        $orderByRaw = "CAST(SUBSTRING_INDEX(school_year, '-', 1) AS SIGNED) $direction";
        $schoolYears = DB::table('school_years')
            ->orderByRaw($orderByRaw)
            ->paginate(10);
        $schoolYears->appends(['sort_column' => $column, 'sort_direction' => $direction]);
        return view('management.school-years', compact('schoolYears', 'column', 'direction'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'school_year' => 'required|string|max:255|unique:school_years',
        ]);

        DB::table('school_years')->insert([
            'school_year' => $request->school_year,
        ]);

        return redirect()->route('management.school-years.index')
            ->with('success', 'School year added successfully!');
    }

    public function update(Request $request, $id)
    {
        $request->validate([
            'school_year' => 'required|string|max:255|unique:school_years,school_year,' . $id . ',school_year_id',
        ]);

        DB::table('school_years')
            ->where('school_year_id', $id)
            ->update([
                'school_year' => $request->school_year,
            ]);

        return redirect()->route('management.school-years.index')
            ->with('success', 'School year updated successfully!');
    }

    public function destroy($id)
    {
        try {
            // Check for references in ACTIVE tables only (imported_file is the main active table)
            $importedFileCount = DB::table('imported_file')->where('SchoolYearId', $id)->count();
            
            // If you're not using statistics table anymore, comment this out:
            // $statisticsCount = DB::table('statistics')->where('school_year_id', $id)->count();
            $statisticsCount = 0; // Set to 0 since you're not using this table
            
            $totalActiveReferences = $statisticsCount + $importedFileCount;
            
            if ($totalActiveReferences > 0) {
                // Get the school year name for the error message
                $schoolYear = DB::table('school_years')->where('school_year_id', $id)->first();
                $schoolYearName = $schoolYear ? $schoolYear->school_year : 'Unknown';
                
                // Check if there are alternative school years available for migration
                $availableSchoolYears = DB::table('school_years')
                    ->where('school_year_id', '!=', $id)
                    ->orderBy('school_year', 'desc')
                    ->limit(3)
                    ->get();
                
                $migrationOptions = $availableSchoolYears->pluck('school_year')->implode(', ');
                
                return redirect()->route('management.school-years.index')
                    ->with('error', 
                        "Cannot delete school year '{$schoolYearName}': It is being used by {$totalActiveReferences} active records " .
                        "({$importedFileCount} imported files). " .
                        "To delete this school year, you must first migrate the data to another school year " .
                        "(available: {$migrationOptions}) or contact your system administrator."
                    );
            }
            
            // Check if there are references in LEGACY tables
            $legacyUploadFileCount = DB::table('upload_file')->where('school_year_id', $id)->count();
            $legacyStatisticsCount = DB::table('statistics')->where('school_year_id', $id)->count();
            
            if ($legacyUploadFileCount > 0 || $legacyStatisticsCount > 0) {
                // For legacy data, provide options to clean up
                return redirect()->route('management.school-years.index')
                    ->with('warning', 
                        "This school year has legacy data: {$legacyUploadFileCount} old upload files and {$legacyStatisticsCount} old statistics records. " .
                        "You can either clean up this legacy data first, or use the migration tool to move it to another school year."
                    );
            }
            
            DB::table('school_years')->where('school_year_id', $id)->delete();
            return redirect()->route('management.school-years.index')
                ->with('success', 'School year deleted successfully!');
                
        } catch (\Illuminate\Database\QueryException $e) {
            // Handle foreign key constraint violations gracefully
            if ($e->getCode() == 23000) {
                return redirect()->route('management.school-years.index')
                    ->with('error', 'Cannot delete school year: It is being referenced by other records. Please contact your system administrator for data migration assistance.');
            }
            
            // Log unexpected errors for debugging
            Log::error('School year deletion error: ' . $e->getMessage());
            return redirect()->route('management.school-years.index')
                ->with('error', 'An unexpected error occurred. Please try again or contact support.');
        }
    }

    public function migrateData(Request $request, $fromId)
    {
        $request->validate([
            'to_school_year_id' => 'required|exists:school_years,school_year_id|different:from_school_year_id'
        ]);
        
        $toId = $request->to_school_year_id;
        
        try {
            DB::beginTransaction();
            
            // Migrate ACTIVE data (imported_file is your current system)
            $importedFileCount = DB::table('imported_file')
                ->where('SchoolYearId', $fromId)
                ->update(['SchoolYearId' => $toId]);
                
            // Migrate LEGACY data (if you want to preserve it)
            $legacyStatisticsCount = DB::table('statistics')
                ->where('school_year_id', $fromId)
                ->update(['school_year_id' => $toId]);
                
            $legacyUploadFileCount = DB::table('upload_file')
                ->where('school_year_id', $fromId)
                ->update(['school_year_id' => $toId]);
            
            DB::commit();
            
            $fromSchoolYear = DB::table('school_years')->where('school_year_id', $fromId)->value('school_year');
            $toSchoolYear = DB::table('school_years')->where('school_year_id', $toId)->value('school_year');
            
            $totalMigrated = $importedFileCount + $legacyStatisticsCount + $legacyUploadFileCount;
            
            return redirect()->route('management.school-years.index')
                ->with('success', "Successfully migrated {$totalMigrated} records from '{$fromSchoolYear}' to '{$toSchoolYear}': " .
                       "{$importedFileCount} imported files, {$legacyStatisticsCount} legacy statistics, {$legacyUploadFileCount} legacy upload files. " .
                       "You can now safely delete the old school year.");
                
        } catch (\Exception $e) {
            DB::rollBack();
            Log::error('Data migration error: ' . $e->getMessage());
            return redirect()->route('management.school-years.index')
                ->with('error', 'Failed to migrate data. Please try again or contact support.');
        }
    }
}

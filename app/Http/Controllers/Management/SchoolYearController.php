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

        // Validate that the school year is not too far in the future
        $schoolYear = $request->school_year;
        $currentYear = date('Y');
        
        // Extract the starting year from the school year format (e.g., "2024-2025" -> 2024)
        if (preg_match('/^(\d{4})-(\d{4})$/', $schoolYear, $matches)) {
            $startYear = (int)$matches[1];
            $endYear = (int)$matches[2];
            
            // Validate format: end year should be start year + 1
            if ($endYear !== $startYear + 1) {
                return redirect()->route('management.school-years.index')
                    ->with('error', 'Invalid school year format. The end year must be exactly one year after the start year (e.g., 2024-2025).');
            }
            
            // Validate that the school year is not more than 1 year ahead
            if ($startYear > $currentYear + 1) {
                return redirect()->route('management.school-years.index')
                    ->with('error', "Cannot add school year '{$schoolYear}'. School years cannot be more than one year ahead of the current year ({$currentYear}).");
            }
        } else {
            return redirect()->route('management.school-years.index')
                ->with('error', 'Invalid school year format. Please use the format YYYY-YYYY (e.g., 2024-2025).');
        }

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

        // Validate that the school year is not too far in the future
        $schoolYear = $request->school_year;
        $currentYear = date('Y');
        
        // Extract the starting year from the school year format (e.g., "2024-2025" -> 2024)
        if (preg_match('/^(\d{4})-(\d{4})$/', $schoolYear, $matches)) {
            $startYear = (int)$matches[1];
            $endYear = (int)$matches[2];
            
            // Validate format: end year should be start year + 1
            if ($endYear !== $startYear + 1) {
                return redirect()->route('management.school-years.index')
                    ->with('error', 'Invalid school year format. The end year must be exactly one year after the start year (e.g., 2024-2025).');
            }
            
            // Validate that the school year is not more than 1 year ahead
            if ($startYear > $currentYear + 1) {
                return redirect()->route('management.school-years.index')
                    ->with('error', "Cannot update to school year '{$schoolYear}'. School years cannot be more than one year ahead of the current year ({$currentYear}).");
            }
        } else {
            return redirect()->route('management.school-years.index')
                ->with('error', 'Invalid school year format. Please use the format YYYY-YYYY (e.g., 2024-2025).');
        }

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
            // Validate that the ID exists
            $schoolYearExists = DB::table('school_years')->where('school_year_id', $id)->exists();
            if (!$schoolYearExists) {
                return redirect()->route('management.school-years.index')
                    ->with('error', 'School year not found.');
            }
            
            // Check for references in ACTIVE tables only (imported_file is the main active table)
            $importedFileCount = DB::table('imported_file')->where('SchoolYearId', $id)->count();
            
            // No statistics table anymore since you deleted it
            $totalActiveReferences = $importedFileCount;
            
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
            
            // No legacy tables to check since statistics table was deleted
            
            DB::table('school_years')->where('school_year_id', $id)->delete();
            return redirect()->route('management.school-years.index')
                ->with('success', 'School year deleted successfully!');
                
        } catch (\Illuminate\Database\QueryException $e) {
            // Handle foreign key constraint violations gracefully
            if ($e->getCode() == 23000) {
                return redirect()->route('management.school-years.index')
                    ->with('error', 'Cannot delete school year: It is being referenced by other records. Please contact your system administrator for data migration assistance.');
            }
            
            // Log unexpected errors for debugging with more context
            Log::error('School year deletion error', [
                'school_year_id' => $id,
                'error_code' => $e->getCode(),
                'error_message' => $e->getMessage(),
                'sql' => $e->getSql() ?? 'N/A'
            ]);
            
            return redirect()->route('management.school-years.index')
                ->with('error', 'Database error occurred while deleting school year. Error code: ' . $e->getCode() . '. Please check the logs or contact support.');
        } catch (\Exception $e) {
            // Handle any other unexpected errors
            Log::error('Unexpected error during school year deletion', [
                'school_year_id' => $id,
                'error_message' => $e->getMessage(),
                'trace' => $e->getTraceAsString()
            ]);
            
            return redirect()->route('management.school-years.index')
                ->with('error', 'An unexpected error occurred: ' . $e->getMessage() . '. Please try again or contact support.');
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
            
            DB::commit();
            
            $fromSchoolYear = DB::table('school_years')->where('school_year_id', $fromId)->value('school_year');
            $toSchoolYear = DB::table('school_years')->where('school_year_id', $toId)->value('school_year');
            
            return redirect()->route('management.school-years.index')
                ->with('success', "Successfully migrated {$importedFileCount} imported file records from '{$fromSchoolYear}' to '{$toSchoolYear}'. " .
                       "You can now safely delete the old school year.");
                
        } catch (\Exception $e) {
            DB::rollBack();
            Log::error('Data migration error: ' . $e->getMessage());
            return redirect()->route('management.school-years.index')
                ->with('error', 'Failed to migrate data. Please try again or contact support.');
        }
    }
}

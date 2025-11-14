<?php

namespace App\Http\Controllers\Management;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Log;

class ProgramController extends Controller
{
    /**
     * AJAX search for programs by name or description
     */
    public function search(Request $request)
    {
                $query = strtolower($request->input('q'));
                $programs = DB::table('Programs')
                        ->where(function($q) use ($query) {
                                $q->whereRaw('LOWER(Name) LIKE ?', ["%{$query}%"])
                                    ->orWhereRaw('LOWER(Description) LIKE ?', ["%{$query}%"]);
                        })
                        ->orderBy('Name')
                        ->limit(20)
                        ->get();

        // Return JSON for AJAX
        return response()->json(['programs' => $programs]);
    }
    public function index(Request $request)
    {
        $search = strtolower($request->input('q'));
        $sortColumn = $request->input('sort_column', 'Name');
        $sortDirection = $request->input('sort_direction', 'asc');
        $allowedColumns = ['Name'];
        $allowedDirections = ['asc', 'desc'];
        $column = in_array($sortColumn, $allowedColumns) ? $sortColumn : 'Name';
        $direction = in_array($sortDirection, $allowedDirections) ? $sortDirection : 'asc';

        $query = DB::table('Programs');
        if ($search) {
            $query->where(function($q) use ($search) {
                $q->whereRaw('LOWER(Name) LIKE ?', ["%{$search}%"])
                  ->orWhereRaw('LOWER(Description) LIKE ?', ["%{$search}%"]);
            });
        }

        $programs = $query->orderBy($column, $direction)->paginate(10)->appends(['q' => $search, 'sort_column' => $column, 'sort_direction' => $direction]);

        return view('management.programs', compact('programs', 'search', 'column', 'direction'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'name' => 'required|string|max:255|unique:Programs,Name',
            'description' => 'nullable|string|max:1000',
        ], [
            'name.required' => 'Program name is required.',
            'name.unique' => 'A program with this name already exists. Please choose a different name.',
            'name.max' => 'Program name cannot exceed 255 characters.',
            'description.max' => 'Description cannot exceed 1000 characters.',
        ]);

        try {
            DB::table('Programs')->insert([
                'Name' => $request->name,
                'Description' => $request->description,
                'CreatedBy' => Auth::guard('admin')->id(),
                'CreatedOn' => now(),
                'IsActive' => true,
            ]);

            return redirect()->route('management.programs.index')
                ->with('success', 'Program "' . $request->name . '" has been added successfully!');
        } catch (\Exception $e) {
            Log::error('Program creation error: ' . $e->getMessage());
            return redirect()->route('management.programs.index')
                ->with('error', 'An error occurred while adding the program. Please try again.');
        }
    }

    public function update(Request $request, $id)
    {
        $request->validate([
            'name' => 'required|string|max:255|unique:Programs,Name,' . $id . ',Id',
            'description' => 'nullable|string|max:1000',
            'is_active' => 'required|boolean',
        ]);

        DB::table('Programs')
            ->where('Id', $id)
            ->update([
                'Name' => $request->name,
                'Description' => $request->description,
                'IsActive' => $request->is_active,
                'UpdatedBy' => Auth::guard('admin')->id(),
                'UpdatedOn' => now(),
            ]);

        return redirect()->route('management.programs.index')
            ->with('success', 'Program updated successfully!');
    }

    public function destroy($id)
    {
        try {
            // Validate that ID is provided
            if (!$id) {
                return redirect()->route('management.programs.index')
                    ->with('error', 'Program ID is required.');
            }

            // Log the attempt
            Log::info('Attempting to delete program', ['id' => $id]);
            
            // First, check if the program exists
            $program = DB::table('Programs')->where('Id', $id)->first();
            Log::info('Program before delete', ['program' => $program]);
            
            if (!$program) {
                return redirect()->route('management.programs.index')
                    ->with('error', 'Program not found.');
            }
            
            // Hard delete - completely remove from database
            $deleted = DB::table('Programs')
                ->where('Id', $id)
                ->delete();

            Log::info('Program delete result', ['deleted_rows' => $deleted]);

            if ($deleted) {
                return redirect()->route('management.programs.index')
                    ->with('success', 'Program deleted successfully!');
            } else {
                return redirect()->route('management.programs.index')
                    ->with('error', 'Failed to delete program.');
            }
                
        } catch (\Exception $e) {
            Log::error('Program delete error: ' . $e->getMessage());
            return redirect()->route('management.programs.index')
                ->with('error', 'Error deleting program: ' . $e->getMessage());
        }
    }
    
    // Check if program name exists (for AJAX validation)
    public function checkDuplicate(Request $request)
    {
        $name = $request->input('name');
        $id = $request->input('id'); // For edit mode, exclude current record
        
        $query = DB::table('Programs')->where('Name', $name);
        
        if ($id) {
            $query->where('Id', '!=', $id);
        }
        
        $exists = $query->exists();
        
        return response()->json(['exists' => $exists]);
    }
    
    // Debug method to test program operations
    public function debug()
    {
        $output = [];
        
        try {
            // Get all programs
            $allPrograms = DB::table('Programs')->get();
            $output[] = "Total programs in database: " . $allPrograms->count();
            
            foreach ($allPrograms as $program) {
                $output[] = "Program ID {$program->Id}: Name='{$program->Name}', IsActive={$program->IsActive} (type: " . gettype($program->IsActive) . ")";
            }
            
            // Test different queries
            $activeTrue = DB::table('Programs')->where('IsActive', true)->count();
            $active1 = DB::table('Programs')->where('IsActive', 1)->count();
            $activeString1 = DB::table('Programs')->where('IsActive', '1')->count();
            
            $output[] = "\nQuery results:";
            $output[] = "where('IsActive', true): {$activeTrue} records";
            $output[] = "where('IsActive', 1): {$active1} records";
            $output[] = "where('IsActive', '1'): {$activeString1} records";
            
        } catch (\Exception $e) {
            $output[] = "Error: " . $e->getMessage();
        }
        
        return response('<pre>' . implode("\n", $output) . '</pre>');
    }
}

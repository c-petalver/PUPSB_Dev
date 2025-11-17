<?php

namespace App\Http\Controllers\Management;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class SemesterController extends Controller
{
    public function index(Request $request)
    {
        $sortColumn = $request->get('sort_column', 'semester_type');
        $sortDirection = $request->get('sort_direction', 'asc');
        $validColumns = ['semester_type'];
        $sortColumn = in_array($sortColumn, $validColumns) ? $sortColumn : 'semester_type';
        $sortDirection = ($sortDirection === 'desc') ? 'desc' : 'asc';

        $semesters = DB::table('dimsemester')
            ->orderBy($sortColumn, $sortDirection)
            ->paginate(10)
            ->appends(['sort_column' => $sortColumn, 'sort_direction' => $sortDirection]);

        return view('management.semesters', [
            'semesters' => $semesters,
            'column' => $sortColumn,
            'direction' => $sortDirection,
        ]);
    }

    public function store(Request $request)
    {
        $request->validate([
            'semester_type' => 'required|string|max:255|unique:dimsemester',
        ]);

        DB::table('dimsemester')->insert([
            'semester_type' => $request->semester_type,
        ]);

        return redirect()->route('management.semesters.index')
            ->with('success', 'Semester added successfully!');
    }

    public function update(Request $request, $id)
    {
        $request->validate([
            'semester_type' => 'required|string|max:255|unique:dimsemester,semester_type,' . $id . ',semester_id',
        ]);

        DB::table('dimsemester')
            ->where('semester_id', $id)
            ->update([
                'semester_type' => $request->semester_type,
            ]);

        return redirect()->route('management.semesters.index')
            ->with('success', 'Semester updated successfully!');
    }

    public function destroy($id)
    {
        DB::table('dimsemester')->where('semester_id', $id)->delete();
        return redirect()->route('management.semesters.index')
            ->with('success', 'Semester deleted successfully!');
    }
}

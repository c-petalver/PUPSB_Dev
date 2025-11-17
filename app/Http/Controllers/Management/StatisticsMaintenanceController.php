<?php

namespace App\Http\Controllers\Management;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Foundation\Auth\Access\AuthorizesRequests;
use Illuminate\Foundation\Bus\DispatchesJobs;
use Illuminate\Foundation\Validation\ValidatesRequests;

class StatisticsMaintenanceController extends Controller
{
    use AuthorizesRequests, DispatchesJobs, ValidatesRequests;

    // School Years
    public function schoolYears()
    {
        $schoolYears = DB::table('school_years')->orderBy('school_year', 'desc')->get();
        return view('management.school-years', compact('schoolYears'));
    }

    public function storeSchoolYear(Request $request)
    {
        $request->validate([
            'school_year' => 'required|string|max:255|unique:school_years,school_year'
        ]);

        DB::table('school_years')->insert([
            'school_year' => $request->school_year
        ]);

        return redirect()->route('management.school-years.index')->with('success', 'School year added successfully');
    }

    public function updateSchoolYear(Request $request, $id)
    {
        $request->validate([
            'school_year' => 'required|string|max:255|unique:school_years,school_year,'.$id.',school_year_id'
        ]);

        DB::table('school_years')
            ->where('school_year_id', $id)
            ->update(['school_year' => $request->school_year]);

        return redirect()->route('management.school-years.index')->with('success', 'School year updated successfully');
    }

    public function deleteSchoolYear($id)
    {
        DB::table('school_years')->where('school_year_id', $id)->delete();
        return redirect()->route('management.school-years.index')->with('success', 'School year deleted successfully');
    }

    // Semesters
    public function semesters()
    {
        $semesters = DB::table('dimsemester')->orderBy('semester_type')->get();
        return view('management.semesters', compact('semesters'));
    }

    public function storeSemester(Request $request)
    {
        $request->validate([
            'semester_type' => 'required|string|max:255|unique:dimsemester,semester_type'
        ]);

        DB::table('dimsemester')->insert([
            'semester_type' => $request->semester_type
        ]);

        return redirect()->route('management.semesters.index')->with('success', 'Semester added successfully');
    }

    public function updateSemester(Request $request, $id)
    {
        $request->validate([
            'semester_type' => 'required|string|max:255|unique:dimsemester,semester_type,'.$id.',semester_id'
        ]);

        DB::table('dimsemester')
            ->where('semester_id', $id)
            ->update(['semester_type' => $request->semester_type]);

        return redirect()->route('management.semesters.index')->with('success', 'Semester updated successfully');
    }

    public function deleteSemester($id)
    {
        DB::table('dimsemester')->where('semester_id', $id)->delete();
        return redirect()->route('management.semesters.index')->with('success', 'Semester deleted successfully');
    }

    // Year Levels
    public function yearLevels()
    {
        $yearLevels = DB::table('year_levels')->orderBy('year_level')->get();
        return view('management.year-levels', compact('yearLevels'));
    }

    public function storeYearLevel(Request $request)
    {
        $request->validate([
            'year_level' => 'required|string|max:255|unique:year_levels,year_level'
        ]);

        DB::table('year_levels')->insert([
            'year_level' => $request->year_level
        ]);

        return redirect()->route('management.year-levels.index')->with('success', 'Year level added successfully');
    }

    public function updateYearLevel(Request $request, $id)
    {
        $request->validate([
            'year_level' => 'required|string|max:255|unique:year_levels,year_level,'.$id.',year_level_id'
        ]);

        DB::table('year_levels')
            ->where('year_level_id', $id)
            ->update(['year_level' => $request->year_level]);

        return redirect()->route('management.year-levels.index')->with('success', 'Year level updated successfully');
    }

    public function deleteYearLevel($id)
    {
        DB::table('year_levels')->where('year_level_id', $id)->delete();
        return redirect()->route('management.year-levels.index')->with('success', 'Year level deleted successfully');
    }

    // Education Levels
    public function educationLevels()
    {
        $educationLevels = DB::table('dimeducationlevel')->orderBy('education_level')->get();
        return view('management.education-levels', compact('educationLevels'));
    }

    public function storeEducationLevel(Request $request)
    {
        $request->validate([
            'education_level' => 'required|string|max:255|unique:dimeducationlevel,education_level'
        ]);

        DB::table('dimeducationlevel')->insert([
            'education_level' => $request->education_level
        ]);

        return redirect()->route('management.education-levels.index')->with('success', 'Education level added successfully');
    }

    public function updateEducationLevel(Request $request, $id)
    {
        $request->validate([
            'education_level' => 'required|string|max:255|unique:dimeducationlevel,education_level,'.$id.',level_id'
        ]);

        DB::table('dimeducationlevel')
            ->where('level_id', $id)
            ->update(['education_level' => $request->education_level]);

        return redirect()->route('management.education-levels.index')->with('success', 'Education level updated successfully');
    }

    public function deleteEducationLevel($id)
    {
        DB::table('dimeducationlevel')->where('level_id', $id)->delete();
        return redirect()->route('management.education-levels.index')->with('success', 'Education level deleted successfully');
    }

    // Programs
    public function programs()
    {
        $programs = DB::table('dimprogramtype')->orderBy('program_type')->get();
        return view('management.programs', compact('programs'));
    }

    public function storeProgram(Request $request)
    {
        $request->validate([
            'program_type' => 'required|string|max:255|unique:dimprogramtype,program_type'
        ]);

        DB::table('dimprogramtype')->insert([
            'program_type' => $request->program_type
        ]);

        return redirect()->route('management.programs.index')->with('success', 'Program added successfully');
    }

    public function updateProgram(Request $request, $id)
    {
        $request->validate([
            'program_type' => 'required|string|max:255|unique:dimprogramtype,program_type,'.$id.',type_id'
        ]);

        DB::table('dimprogramtype')
            ->where('type_id', $id)
            ->update(['program_type' => $request->program_type]);

        return redirect()->route('management.programs.index')->with('success', 'Program updated successfully');
    }

    public function deleteProgram($id)
    {
        DB::table('dimprogramtype')->where('type_id', $id)->delete();
        return redirect()->route('management.programs.index')->with('success', 'Program deleted successfully');
    }
}

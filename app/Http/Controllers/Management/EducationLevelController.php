<?php

namespace App\Http\Controllers\Management;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class EducationLevelController extends Controller
{
    public function index()
    {
        $educationLevels = DB::table('dimeducationlevel')->orderBy('education_level')->paginate(10);
        return view('management.education-levels', compact('educationLevels'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'education_level' => 'required|string|max:255|unique:dimeducationlevel',
        ]);

        DB::table('dimeducationlevel')->insert([
            'education_level' => $request->education_level,
        ]);

        return redirect()->route('management.education-levels.index')
            ->with('success', 'Education level added successfully!');
    }

    public function update(Request $request, $id)
    {
        $request->validate([
            'education_level' => 'required|string|max:255|unique:dimeducationlevel,education_level,' . $id . ',level_id',
        ]);

        DB::table('dimeducationlevel')
            ->where('level_id', $id)
            ->update([
                'education_level' => $request->education_level,
            ]);

        return redirect()->route('management.education-levels.index')
            ->with('success', 'Education level updated successfully!');
    }

    public function destroy($id)
    {
        DB::table('dimeducationlevel')->where('level_id', $id)->delete();
        return redirect()->route('management.education-levels.index')
            ->with('success', 'Education level deleted successfully!');
    }
}

<?php

namespace App\Http\Controllers\Management;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class YearLevelController extends Controller
{
    public function index()
    {
        $yearLevels = DB::table('year_levels')->orderBy('year_level')->paginate(10);
        return view('management.year-levels', compact('yearLevels'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'year_level' => 'required|string|max:255|unique:year_levels',
        ]);

        DB::table('year_levels')->insert([
            'year_level' => $request->year_level,
        ]);

        return redirect()->route('management.year-levels.index')
            ->with('success', 'Year level added successfully!');
    }

    public function update(Request $request, $id)
    {
        $request->validate([
            'year_level' => 'required|string|max:255|unique:year_levels,year_level,' . $id . ',year_level_id',
        ]);

        DB::table('year_levels')
            ->where('year_level_id', $id)
            ->update([
                'year_level' => $request->year_level,
            ]);

        return redirect()->route('management.year-levels.index')
            ->with('success', 'Year level updated successfully!');
    }

    public function destroy($id)
    {
        DB::table('year_levels')->where('year_level_id', $id)->delete();
        return redirect()->route('management.year-levels.index')
            ->with('success', 'Year level deleted successfully!');
    }
}

<?php

namespace App\Http\Controllers;

use Illuminate\Support\Facades\DB;

class DashboardController extends Controller
{
    public function dashboard()
    {
        // 1. Fetch Graduation Data
        // Group by school year and sum graduate counts
        $graduateData = DB::table('statistics')
            ->select('school_year', DB::raw('SUM(graduate_count) as total'))
            ->groupBy('school_year')
            ->orderBy('school_year', 'asc')
            ->get();

        // 2. Fetch Gender Distribution
        // Calculate the total count for male and female students
        $genderData = DB::table('statistics')
            ->select(
                DB::raw('SUM(male_count) as male_total'),
                DB::raw('SUM(female_count) as female_total')
            )
            ->first();

        // 3. Fetch Enrollment Data
        // Group by school year and sum enrollment counts
        $enrollmentData = DB::table('statistics')
            ->select('school_year', DB::raw('SUM(enrollment_count) as total'))
            ->groupBy('school_year')
            ->orderBy('school_year', 'asc')
            ->get();

        // 4. Pass the data to the view
        return view('dashboard', compact('graduateData', 'genderData', 'enrollmentData'));
    }
}


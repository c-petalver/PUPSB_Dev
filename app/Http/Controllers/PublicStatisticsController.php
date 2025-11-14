<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class PublicStatisticsController extends Controller
{
    public function graduation()
    {
        $data = DB::table('statistics')
            ->join('degrees', 'statistics.degree_id', '=', 'degrees.degree_id')
            ->join('programs', 'statistics.program_id', '=', 'programs.program_id')
            ->join('campuses', 'statistics.campus_id', '=', 'campuses.campus_id')
            ->select(
                'school_year_id',
                'degrees.degree_name',
                'programs.program_name',
                'campuses.campus_name',
                'graduate_count',
                'graduate_percentage'
            )
            ->get();

        return view('public.statistics.graduation', compact('data'));
    }

    public function gender()
    {
        $data = DB::table('statistics')
            ->join('degrees', 'statistics.degree_id', '=', 'degrees.degree_id')
            ->join('programs', 'statistics.program_id', '=', 'programs.program_id')
            ->join('campuses', 'statistics.campus_id', '=', 'campuses.campus_id')
            ->select(
                'school_year_id',
                'degrees.degree_name',
                'programs.program_name',
                'campuses.campus_name',
                'male_count',
                'male_percentage',
                'female_count',
                'female_percentage'
            )
            ->get();

        return view('public.statistics.gender', compact('data'));
    }

    public function enrollment()
    {
        $data = DB::table('statistics')
            ->join('degrees', 'statistics.degree_id', '=', 'degrees.degree_id')
            ->join('programs', 'statistics.program_id', '=', 'programs.program_id')
            ->join('campuses', 'statistics.campus_id', '=', 'campuses.campus_id')
            ->select(
                'school_year_id',
                'degrees.degree_name',
                'programs.program_name',
                'campuses.campus_name',
                'enrollment_count',
                'enrollment_percentage'
            )
            ->get();

        return view('public.statistics.enrollment', compact('data'));
    }
}

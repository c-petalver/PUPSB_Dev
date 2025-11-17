<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Statistics;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;

class DashboardStatisticsController extends Controller
{
    public function index()
    {
        try {
            Log::info('Fetching dashboard statistics');

            // Get enrollment statistics from enrollment table
            $totalEnrollment = DB::table('enrollment')->sum('EnrollmentCount');

            // Get graduation statistics from graduate table
            $totalGraduates = DB::table('graduate')->sum('GraduateCount');
                
            // Get gender statistics from gender table
            $totalMale = DB::table('gender')->sum('MaleCount');
            $totalFemale = DB::table('gender')->sum('FemaleCount');

            $lastUpdate = now();

            Log::info('Statistics retrieved', [
                'enrollment' => $totalEnrollment,
                'graduates' => $totalGraduates,
                'male' => $totalMale,
                'female' => $totalFemale,
                'lastUpdate' => $lastUpdate
            ]);

            return response()->json([
                'totalEnrollment' => (int) $totalEnrollment,
                'totalGraduates' => (int) $totalGraduates,
                'totalMale' => (int) $totalMale,
                'totalFemale' => (int) $totalFemale,
                'lastEnrollmentUpdate' => $lastUpdate,
                'lastGraduateUpdate' => $lastUpdate,
                'lastGenderUpdate' => $lastUpdate
            ]);
        } catch (\Exception $e) {
            Log::error('Failed to fetch dashboard statistics', [
                'error' => $e->getMessage(),
                'trace' => $e->getTraceAsString()
            ]);

            return response()->json([
                'error' => 'Failed to fetch statistics',
                'message' => $e->getMessage()
            ], 500);
        }
    }
}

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

            // Simpler query approach
            $totalEnrollment = Statistics::whereNotNull('enrollment_count')
                ->sum('enrollment_count');

            $totalGraduates = Statistics::whereNotNull('graduate_count')
                ->sum('graduate_count');

            $lastUpdate = Statistics::max('load_date') ?? now();

            Log::info('Statistics retrieved', [
                'enrollment' => $totalEnrollment,
                'graduates' => $totalGraduates,
                'lastUpdate' => $lastUpdate
            ]);

            return response()->json([
                'totalEnrollment' => (int) $totalEnrollment,
                'totalGraduates' => (int) $totalGraduates,
                'lastEnrollmentUpdate' => $lastUpdate,
                'lastGraduateUpdate' => $lastUpdate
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

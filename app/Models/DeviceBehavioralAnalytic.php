<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class DeviceBehavioralAnalytic extends Model
{
    use HasFactory;

    protected $table = 'device_behavioral_analytics';

    protected $fillable = [
        'admin_id',
        'device_fingerprint',
        'session_id',
        'login_time',
        'login_day_of_week',
        'login_duration_minutes',
        'pages_visited',
        'actions_performed',
        'typing_patterns',
        'mouse_patterns',
        'screen_resolution',
        'timezone_offset',
        'language_preferences',
        'session_anomalies',
    ];

    protected $casts = [
        'login_time' => 'datetime:H:i:s',
        'typing_patterns' => 'array',
        'mouse_patterns' => 'array',
        'session_anomalies' => 'array',
        'created_at' => 'datetime',
    ];

    /**
     * Get the admin that owns this behavioral data
     */
    public function admin()
    {
        return $this->belongsTo(Admin::class, 'admin_id', 'admin_id');
    }

    /**
     * Get the device associated with this behavioral data
     */
    public function device()
    {
        return $this->belongsTo(AdminTrustedDevice::class, 'device_fingerprint', 'device_fingerprint')
                    ->where('admin_id', $this->admin_id);
    }

    /**
     * Record behavioral data for a session
     */
    public static function recordSession($adminId, $deviceFingerprint, $sessionData)
    {
        return self::create([
            'admin_id' => $adminId,
            'device_fingerprint' => $deviceFingerprint,
            'session_id' => $sessionData['session_id'] ?? session()->getId(),
            'login_time' => now()->format('H:i:s'),
            'login_day_of_week' => now()->dayOfWeek + 1, // Convert to 1-7 format
            'login_duration_minutes' => $sessionData['duration'] ?? 0,
            'pages_visited' => $sessionData['pages_visited'] ?? 0,
            'actions_performed' => $sessionData['actions_performed'] ?? 0,
            'typing_patterns' => $sessionData['typing_patterns'] ?? [],
            'mouse_patterns' => $sessionData['mouse_patterns'] ?? [],
            'screen_resolution' => $sessionData['screen_resolution'] ?? null,
            'timezone_offset' => $sessionData['timezone_offset'] ?? null,
            'language_preferences' => $sessionData['language_preferences'] ?? null,
            'session_anomalies' => $sessionData['anomalies'] ?? [],
        ]);
    }

    /**
     * Get behavioral baseline for a device
     */
    public static function getBaselineForDevice($adminId, $deviceFingerprint, $days = 30)
    {
        $data = self::where('admin_id', $adminId)
                   ->where('device_fingerprint', $deviceFingerprint)
                   ->where('created_at', '>=', now()->subDays($days))
                   ->get();

        if ($data->isEmpty()) {
            return null;
        }

        return [
            'typical_login_times' => $data->pluck('login_time')->unique()->values(),
            'typical_days' => $data->pluck('login_day_of_week')->unique()->values(),
            'avg_session_duration' => $data->avg('login_duration_minutes'),
            'avg_pages_visited' => $data->avg('pages_visited'),
            'avg_actions_performed' => $data->avg('actions_performed'),
            'common_screen_resolutions' => $data->pluck('screen_resolution')->unique()->filter()->values(),
            'timezone_consistency' => $data->pluck('timezone_offset')->unique()->count() === 1,
        ];
    }

    /**
     * Detect anomalies in current session compared to baseline
     */
    public static function detectAnomalies($adminId, $deviceFingerprint, $currentSession)
    {
        $baseline = self::getBaselineForDevice($adminId, $deviceFingerprint);
        
        if (!$baseline) {
            return ['status' => 'insufficient_data', 'anomalies' => []];
        }

        $anomalies = [];
        $currentTime = now()->format('H:i:s');
        $currentDay = now()->dayOfWeek + 1;

        // Check login time anomaly
        $typicalTimes = $baseline['typical_login_times'];
        $timeAnomaly = true;
        foreach ($typicalTimes as $typicalTime) {
            $timeDiff = abs(strtotime($currentTime) - strtotime($typicalTime));
            if ($timeDiff <= 7200) { // Within 2 hours
                $timeAnomaly = false;
                break;
            }
        }
        if ($timeAnomaly && $typicalTimes->count() > 3) {
            $anomalies[] = 'unusual_login_time';
        }

        // Check day anomaly
        if (!$baseline['typical_days']->contains($currentDay) && $baseline['typical_days']->count() > 2) {
            $anomalies[] = 'unusual_login_day';
        }

        // Check screen resolution
        if (isset($currentSession['screen_resolution']) && 
            !$baseline['common_screen_resolutions']->contains($currentSession['screen_resolution']) &&
            $baseline['common_screen_resolutions']->count() > 0) {
            $anomalies[] = 'unusual_screen_resolution';
        }

        // Check timezone consistency
        if (isset($currentSession['timezone_offset']) && 
            $baseline['timezone_consistency'] && 
            !empty($baseline['timezone_offset'])) {
            
            $previousTimezones = self::where('admin_id', $adminId)
                                   ->where('device_fingerprint', $deviceFingerprint)
                                   ->whereNotNull('timezone_offset')
                                   ->pluck('timezone_offset')
                                   ->unique();
                                   
            if ($previousTimezones->count() > 0 && 
                !$previousTimezones->contains($currentSession['timezone_offset'])) {
                $anomalies[] = 'timezone_change';
            }
        }

        return [
            'status' => 'analyzed',
            'anomalies' => $anomalies,
            'anomaly_count' => count($anomalies),
            'risk_score' => min(count($anomalies) * 20, 100), // 20 points per anomaly, max 100
        ];
    }

    /**
     * Get behavioral score for trust calculation
     */
    public static function getBehavioralScore($adminId, $deviceFingerprint)
    {
        $recentSessions = self::where('admin_id', $adminId)
                             ->where('device_fingerprint', $deviceFingerprint)
                             ->where('created_at', '>=', now()->subDays(14))
                             ->get();

        if ($recentSessions->isEmpty()) {
            return 50; // Neutral score for new devices
        }

        $totalAnomalies = $recentSessions->sum(function ($session) {
            return count($session->session_anomalies ?? []);
        });

        $totalSessions = $recentSessions->count();
        $anomalyRate = $totalAnomalies / $totalSessions;

        // Convert anomaly rate to behavioral score (0-100, higher is better)
        $behavioralScore = max(0, 100 - ($anomalyRate * 100));

        return round($behavioralScore, 2);
    }
}

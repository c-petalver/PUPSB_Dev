<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class SecurityEvent extends Model
{
    use HasFactory;

    protected $table = 'security_events';

    protected $fillable = [
        'admin_id',
        'device_fingerprint',
        'event_type',
        'severity',
        'source_ip',
        'user_agent',
        'event_data',
        'detection_method',
        'false_positive',
        'investigated',
        'resolved',
        'notes',
    ];

    protected $casts = [
        'event_data' => 'array',
        'false_positive' => 'boolean',
        'investigated' => 'boolean',
        'resolved' => 'boolean',
        'created_at' => 'datetime',
        'updated_at' => 'datetime',
    ];

    /**
     * Get the admin that owns this security event
     */
    public function admin()
    {
        return $this->belongsTo(Admin::class, 'admin_id', 'admin_id');
    }

    /**
     * Get the device associated with this security event
     */
    public function device()
    {
        return $this->belongsTo(AdminTrustedDevice::class, 'device_fingerprint', 'device_fingerprint')
                    ->where('admin_id', $this->admin_id);
    }

    /**
     * Log a security event
     */
    public static function logEvent($adminId, $eventType, $severity, $eventData = [], $deviceFingerprint = null, $detectionMethod = null)
    {
        return self::create([
            'admin_id' => $adminId,
            'device_fingerprint' => $deviceFingerprint,
            'event_type' => $eventType,
            'severity' => $severity,
            'source_ip' => request()->ip(),
            'user_agent' => request()->userAgent(),
            'event_data' => $eventData,
            'detection_method' => $detectionMethod,
        ]);
    }

    /**
     * Log login attempt
     */
    public static function logLoginAttempt($adminId, $success = true, $deviceFingerprint = null, $additionalData = [])
    {
        $eventType = $success ? 'login_attempt' : 'failed_login';
        $severity = $success ? 'INFO' : 'MEDIUM';
        
        $eventData = array_merge([
            'success' => $success,
            'timestamp' => now()->toISOString(),
        ], $additionalData);

        return self::logEvent($adminId, $eventType, $severity, $eventData, $deviceFingerprint, 'authentication_system');
    }

    /**
     * Log suspicious activity
     */
    public static function logSuspiciousActivity($adminId, $activityType, $severity, $details = [], $deviceFingerprint = null)
    {
        $eventData = array_merge([
            'activity_type' => $activityType,
            'detected_at' => now()->toISOString(),
        ], $details);

        return self::logEvent($adminId, 'suspicious_activity', $severity, $eventData, $deviceFingerprint, 'anomaly_detection');
    }

    /**
     * Log device-related events
     */
    public static function logDeviceEvent($adminId, $deviceFingerprint, $eventType, $eventData = [])
    {
        $severity = in_array($eventType, ['device_removed']) ? 'MEDIUM' : 'INFO';
        
        return self::logEvent($adminId, $eventType, $severity, $eventData, $deviceFingerprint, 'device_management');
    }

    /**
     * Log security violation
     */
    public static function logSecurityViolation($adminId, $violationType, $severity, $details = [], $deviceFingerprint = null)
    {
        $eventData = array_merge([
            'violation_type' => $violationType,
            'detected_at' => now()->toISOString(),
        ], $details);

        return self::logEvent($adminId, 'security_violation', $severity, $eventData, $deviceFingerprint, 'security_monitor');
    }

    /**
     * Log anomaly detection
     */
    public static function logAnomalyDetection($adminId, $anomalyType, $severity, $anomalyData = [], $deviceFingerprint = null)
    {
        $eventData = array_merge([
            'anomaly_type' => $anomalyType,
            'detected_at' => now()->toISOString(),
        ], $anomalyData);

        return self::logEvent($adminId, 'anomaly_detected', $severity, $eventData, $deviceFingerprint, 'ml_anomaly_detector');
    }

    /**
     * Mark event as investigated
     */
    public function markInvestigated($notes = null)
    {
        $this->update([
            'investigated' => true,
            'notes' => $notes,
        ]);
    }

    /**
     * Mark event as resolved
     */
    public function markResolved($notes = null)
    {
        $this->update([
            'investigated' => true,
            'resolved' => true,
            'notes' => $notes,
        ]);
    }

    /**
     * Mark event as false positive
     */
    public function markFalsePositive($notes = null)
    {
        $this->update([
            'false_positive' => true,
            'investigated' => true,
            'resolved' => true,
            'notes' => $notes,
        ]);
    }

    /**
     * Get unresolved critical events
     */
    public function scopeUnresolvedCritical($query)
    {
        return $query->where('severity', 'CRITICAL')
                     ->where('resolved', false)
                     ->where('false_positive', false);
    }

    /**
     * Get events requiring investigation
     */
    public function scopeRequiringInvestigation($query)
    {
        return $query->where('investigated', false)
                     ->whereIn('severity', ['HIGH', 'CRITICAL'])
                     ->where('false_positive', false);
    }

    /**
     * Get events by severity
     */
    public function scopeBySeverity($query, $severity)
    {
        return $query->where('severity', $severity);
    }

    /**
     * Get events by type
     */
    public function scopeByType($query, $eventType)
    {
        return $query->where('event_type', $eventType);
    }

    /**
     * Get recent events
     */
    public function scopeRecent($query, $hours = 24)
    {
        return $query->where('created_at', '>=', now()->subHours($hours));
    }

    /**
     * Get security summary for admin
     */
    public static function getSecuritySummary($adminId, $days = 7)
    {
        $events = self::where('admin_id', $adminId)
                     ->where('created_at', '>=', now()->subDays($days))
                     ->get();

        return [
            'total_events' => $events->count(),
            'by_severity' => [
                'CRITICAL' => $events->where('severity', 'CRITICAL')->count(),
                'HIGH' => $events->where('severity', 'HIGH')->count(),
                'MEDIUM' => $events->where('severity', 'MEDIUM')->count(),
                'LOW' => $events->where('severity', 'LOW')->count(),
                'INFO' => $events->where('severity', 'INFO')->count(),
            ],
            'by_type' => $events->groupBy('event_type')->map->count(),
            'unresolved_critical' => $events->where('severity', 'CRITICAL')
                                           ->where('resolved', false)
                                           ->where('false_positive', false)
                                           ->count(),
            'requiring_investigation' => $events->where('investigated', false)
                                               ->whereIn('severity', ['HIGH', 'CRITICAL'])
                                               ->where('false_positive', false)
                                               ->count(),
            'false_positives' => $events->where('false_positive', true)->count(),
        ];
    }

    /**
     * Get trending security patterns
     */
    public static function getSecurityTrends($adminId = null, $days = 30)
    {
        $query = self::where('created_at', '>=', now()->subDays($days));
        
        if ($adminId) {
            $query->where('admin_id', $adminId);
        }

        $events = $query->get();

        $dailyTrends = $events->groupBy(function ($event) {
            return $event->created_at->format('Y-m-d');
        })->map(function ($dayEvents) {
            return [
                'total' => $dayEvents->count(),
                'critical' => $dayEvents->where('severity', 'CRITICAL')->count(),
                'high' => $dayEvents->where('severity', 'HIGH')->count(),
                'medium' => $dayEvents->where('severity', 'MEDIUM')->count(),
            ];
        });

        return [
            'daily_trends' => $dailyTrends,
            'most_common_events' => $events->groupBy('event_type')->map->count()->sortDesc()->take(5),
            'most_common_severities' => $events->groupBy('severity')->map->count()->sortDesc(),
            'average_daily_events' => $events->count() / $days,
        ];
    }
}

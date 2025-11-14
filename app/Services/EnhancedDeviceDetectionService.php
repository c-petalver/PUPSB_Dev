<?php

namespace App\Services;

use App\Models\Admin;
use App\Models\AdminTrustedDevice;
use App\Models\DeviceVerificationLog;
use App\Models\DeviceVerificationToken;
use App\Models\DeviceRiskAssessment;
use App\Models\DeviceBehavioralAnalytic;
use App\Models\DeviceGeographicPattern;
use App\Models\SecurityEvent;
use App\Models\BackupAuthenticationMethod;
use App\Mail\DeviceVerificationMail;
use App\Mail\SecurityAlertMail;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Cache;
use Illuminate\Http\Request;

class EnhancedDeviceDetectionService
{
    /**
     * Enhanced device fingerprinting with additional entropy
     */
    public static function generateEnhancedFingerprint(Request $request)
    {
        $components = [
            $request->userAgent(),
            $request->header('Accept-Language'),
            $request->header('Accept-Encoding'),
            $request->header('Accept'),
            $request->header('DNT'), // Do Not Track
            self::extractBrowserInfo($request->userAgent())['browser'] ?? '',
            self::extractBrowserInfo($request->userAgent())['platform'] ?? '',
            self::extractBrowserInfo($request->userAgent())['version'] ?? '',
            self::getTimezoneFingerprint($request),
            self::getScreenFingerprint($request),
        ];

        // Filter out null/empty values
        $components = array_filter($components);
        
        return hash('sha256', implode('|', $components));
    }

    /**
     * Extract enhanced browser information
     */
    public static function extractBrowserInfo($userAgent)
    {
        $browser = 'Unknown';
        $platform = 'Unknown';
        $version = 'Unknown';

        // Enhanced browser detection with version
        if (preg_match('/Chrome\/([0-9.]+)/', $userAgent, $matches)) {
            $browser = 'Chrome';
            $version = $matches[1];
        } elseif (preg_match('/Firefox\/([0-9.]+)/', $userAgent, $matches)) {
            $browser = 'Firefox';
            $version = $matches[1];
        } elseif (preg_match('/Safari\/([0-9.]+)/', $userAgent, $matches) && !preg_match('/Chrome/', $userAgent)) {
            $browser = 'Safari';
            $version = $matches[1];
        } elseif (preg_match('/Edge\/([0-9.]+)/', $userAgent, $matches)) {
            $browser = 'Edge';
            $version = $matches[1];
        } elseif (preg_match('/Opera\/([0-9.]+)/', $userAgent, $matches)) {
            $browser = 'Opera';
            $version = $matches[1];
        }

        // Enhanced platform detection
        if (preg_match('/Windows NT ([0-9.]+)/', $userAgent, $matches)) {
            $platform = 'Windows ' . $matches[1];
        } elseif (preg_match('/Mac OS X ([0-9_]+)/', $userAgent, $matches)) {
            $platform = 'macOS ' . str_replace('_', '.', $matches[1]);
        } elseif (preg_match('/Linux/', $userAgent)) {
            $platform = 'Linux';
        } elseif (preg_match('/Android ([0-9.]+)/', $userAgent, $matches)) {
            $platform = 'Android ' . $matches[1];
        } elseif (preg_match('/iPhone OS ([0-9_]+)/', $userAgent, $matches)) {
            $platform = 'iOS ' . str_replace('_', '.', $matches[1]);
        } elseif (preg_match('/iPad OS ([0-9_]+)/', $userAgent, $matches)) {
            $platform = 'iPadOS ' . str_replace('_', '.', $matches[1]);
        }

        return [
            'browser' => $browser,
            'platform' => $platform,
            'version' => $version,
        ];
    }

    /**
     * Get timezone fingerprint
     */
    private static function getTimezoneFingerprint(Request $request)
    {
        $timezone = $request->header('X-Timezone-Offset') ?? $request->input('timezone_offset');
        return $timezone ?? 'unknown';
    }

    /**
     * Get screen fingerprint
     */
    private static function getScreenFingerprint(Request $request)
    {
        $screen = $request->header('X-Screen-Resolution') ?? $request->input('screen_resolution');
        return $screen ?? 'unknown';
    }

    /**
     * Get IP geolocation data
     */
    public static function getGeoLocationData($ipAddress)
    {
        // This is a basic implementation - in production, use a service like:
        // - MaxMind GeoIP2
        // - ipapi.co
        // - ipinfo.io
        
        if ($ipAddress === '127.0.0.1' || $ipAddress === '::1') {
            return [
                'country_code' => 'LOCAL',
                'region' => 'Local',
                'city' => 'Local Machine',
                'latitude' => null,
                'longitude' => null,
                'timezone' => config('app.timezone'),
                'isp' => 'Local',
                'is_vpn' => false,
                'is_proxy' => false,
                'is_tor' => false,
            ];
        }

        // For demo purposes, return mock data
        // In production, replace with actual API calls
        return [
            'country_code' => 'XX',
            'region' => 'Unknown',
            'city' => 'Unknown',
            'latitude' => null,
            'longitude' => null,
            'timezone' => 'UTC',
            'isp' => 'Unknown ISP',
            'is_vpn' => false,
            'is_proxy' => false,
            'is_tor' => false,
        ];
    }

    /**
     * Comprehensive risk assessment for device login
     */
    public static function assessLoginRisk($adminId, Request $request, $sessionData = [])
    {
        $deviceFingerprint = self::generateEnhancedFingerprint($request);
        $ipAddress = $request->ip();
        $geoData = self::getGeoLocationData($ipAddress);
        
        // Initialize risk factors
        $riskFactors = [];
        $riskScore = 0;

        // 1. Device Trust Level
        $device = AdminTrustedDevice::forAdmin($adminId)
                                   ->where('device_fingerprint', $deviceFingerprint)
                                   ->first();

        if (!$device) {
            $riskFactors['new_device'] = true;
            $riskScore += 30;
        } elseif (!$device->isTrusted()) {
            $riskFactors['untrusted_device'] = true;
            $riskScore += 40;
        } else {
            // Check device reputation
            if ($device->security_violations > 3) {
                $riskFactors['high_violation_count'] = $device->security_violations;
                $riskScore += min($device->security_violations * 5, 25);
            }
            
            // Check last used (device might be compromised if not used recently)
            $daysSinceLastUse = $device->last_used_at ? 
                now()->diffInDays($device->last_used_at) : 999;
            
            if ($daysSinceLastUse > 30) {
                $riskFactors['long_unused_device'] = $daysSinceLastUse;
                $riskScore += min($daysSinceLastUse, 20);
            }
        }

        // 2. Geographic Risk Assessment
        $geoRisk = self::assessGeographicRisk($adminId, $deviceFingerprint, $geoData);
        $riskScore += $geoRisk['risk_score'];
        $riskFactors = array_merge($riskFactors, $geoRisk['factors']);

        // 3. Behavioral Risk Assessment
        $behavioralRisk = self::assessBehavioralRisk($adminId, $deviceFingerprint, $sessionData);
        $riskScore += $behavioralRisk['risk_score'];
        $riskFactors = array_merge($riskFactors, $behavioralRisk['factors']);

        // 4. Temporal Risk Assessment
        $temporalRisk = self::assessTemporalRisk($adminId);
        $riskScore += $temporalRisk['risk_score'];
        $riskFactors = array_merge($riskFactors, $temporalRisk['factors']);

        // 5. IP Reputation Assessment
        $ipRisk = self::assessIPRisk($ipAddress, $geoData);
        $riskScore += $ipRisk['risk_score'];
        $riskFactors = array_merge($riskFactors, $ipRisk['factors']);

        // 6. Recent Security Events
        $securityRisk = self::assessRecentSecurityEvents($adminId);
        $riskScore += $securityRisk['risk_score'];
        $riskFactors = array_merge($riskFactors, $securityRisk['factors']);

        // Cap the risk score at 100
        $riskScore = min($riskScore, 100);

        // Determine action based on risk score and admin preferences
        $admin = Admin::find($adminId);
        $action = self::determineSecurityAction($riskScore, $admin, $riskFactors);

        // Create risk assessment record
        $assessment = DeviceRiskAssessment::createAssessment(
            $adminId,
            $deviceFingerprint,
            'login',
            $riskFactors,
            $riskScore,
            $action,
            [
                'ip_address' => $ipAddress,
                'user_agent' => $request->userAgent(),
                'geo_data' => $geoData,
                'session_data' => $sessionData,
            ]
        );

        // Record geographic pattern
        DeviceGeographicPattern::recordAccess($adminId, $deviceFingerprint, $ipAddress, $geoData);

        return [
            'risk_score' => $riskScore,
            'risk_level' => DeviceRiskAssessment::calculateRiskLevel($riskScore),
            'risk_factors' => $riskFactors,
            'recommended_action' => $action,
            'assessment_id' => $assessment->id,
        ];
    }

    /**
     * Assess geographic risk factors
     */
    private static function assessGeographicRisk($adminId, $deviceFingerprint, $geoData)
    {
        $factors = [];
        $riskScore = 0;

        // Check for VPN/Proxy/Tor usage
        if ($geoData['is_vpn']) {
            $factors['vpn_usage'] = true;
            $riskScore += 15;
        }
        if ($geoData['is_proxy']) {
            $factors['proxy_usage'] = true;
            $riskScore += 20;
        }
        if ($geoData['is_tor']) {
            $factors['tor_usage'] = true;
            $riskScore += 30;
        }

        // Check geographic anomalies
        $geoAnomalies = DeviceGeographicPattern::detectGeographicAnomalies(
            $adminId, 
            $deviceFingerprint, 
            $geoData
        );

        if ($geoAnomalies['status'] === 'analyzed' && $geoAnomalies['anomaly_count'] > 0) {
            $factors['geographic_anomalies'] = $geoAnomalies['anomalies'];
            $riskScore += $geoAnomalies['risk_score'];
        }

        return [
            'risk_score' => $riskScore,
            'factors' => $factors,
        ];
    }

    /**
     * Assess behavioral risk factors
     */
    private static function assessBehavioralRisk($adminId, $deviceFingerprint, $sessionData)
    {
        $factors = [];
        $riskScore = 0;

        // Check behavioral anomalies
        $behavioralAnomalies = DeviceBehavioralAnalytic::detectAnomalies(
            $adminId, 
            $deviceFingerprint, 
            $sessionData
        );

        if ($behavioralAnomalies['status'] === 'analyzed' && $behavioralAnomalies['anomaly_count'] > 0) {
            $factors['behavioral_anomalies'] = $behavioralAnomalies['anomalies'];
            $riskScore += $behavioralAnomalies['risk_score'];
        }

        return [
            'risk_score' => $riskScore,
            'factors' => $factors,
        ];
    }

    /**
     * Assess temporal risk factors
     */
    private static function assessTemporalRisk($adminId)
    {
        $factors = [];
        $riskScore = 0;

        $now = now();
        $hour = $now->hour;
        $dayOfWeek = $now->dayOfWeek;

        // Check for unusual hours (between 2 AM and 6 AM)
        if ($hour >= 2 && $hour <= 6) {
            $factors['unusual_hour'] = $hour;
            $riskScore += 10;
        }

        // Check for weekend access if admin usually works weekdays
        $recentWeekdayLogins = DeviceBehavioralAnalytic::where('admin_id', $adminId)
                                                      ->where('created_at', '>=', now()->subDays(30))
                                                      ->where('login_day_of_week', '<=', 5)
                                                      ->count();

        $recentWeekendLogins = DeviceBehavioralAnalytic::where('admin_id', $adminId)
                                                      ->where('created_at', '>=', now()->subDays(30))
                                                      ->where('login_day_of_week', '>', 5)
                                                      ->count();

        if ($recentWeekdayLogins > ($recentWeekendLogins * 3) && $dayOfWeek > 5) {
            $factors['unusual_weekend_access'] = true;
            $riskScore += 8;
        }

        return [
            'risk_score' => $riskScore,
            'factors' => $factors,
        ];
    }

    /**
     * Assess IP reputation risk
     */
    private static function assessIPRisk($ipAddress, $geoData)
    {
        $factors = [];
        $riskScore = 0;

        // Check if IP is in known bad reputation lists (basic implementation)
        // In production, integrate with threat intelligence feeds
        
        // For now, add basic checks
        if ($geoData['is_vpn'] || $geoData['is_proxy'] || $geoData['is_tor']) {
            $factors['anonymization_service'] = true;
            $riskScore += 15;
        }

        // Check for rapid IP changes (could indicate bot activity)
        $recentIPs = DeviceGeographicPattern::where('created_at', '>=', now()->subHours(1))
                                            ->distinct('ip_address')
                                            ->count();
        
        if ($recentIPs > 10) {
            $factors['rapid_ip_changes'] = $recentIPs;
            $riskScore += 20;
        }

        return [
            'risk_score' => $riskScore,
            'factors' => $factors,
        ];
    }

    /**
     * Assess recent security events
     */
    private static function assessRecentSecurityEvents($adminId)
    {
        $factors = [];
        $riskScore = 0;

        // Check for recent failed logins
        $recentFailedLogins = SecurityEvent::where('admin_id', $adminId)
                                          ->where('event_type', 'failed_login')
                                          ->where('created_at', '>=', now()->subHours(24))
                                          ->count();

        if ($recentFailedLogins > 3) {
            $factors['recent_failed_logins'] = $recentFailedLogins;
            $riskScore += min($recentFailedLogins * 5, 25);
        }

        // Check for recent security violations
        $recentViolations = SecurityEvent::where('admin_id', $adminId)
                                        ->where('event_type', 'security_violation')
                                        ->where('created_at', '>=', now()->subDays(7))
                                        ->count();

        if ($recentViolations > 0) {
            $factors['recent_security_violations'] = $recentViolations;
            $riskScore += $recentViolations * 15;
        }

        return [
            'risk_score' => $riskScore,
            'factors' => $factors,
        ];
    }

    /**
     * Determine security action based on risk assessment
     */
    private static function determineSecurityAction($riskScore, $admin, $riskFactors)
    {
        $riskTolerance = $admin->risk_tolerance ?? 'MEDIUM';
        
        // Adjust thresholds based on admin's risk tolerance
        $thresholds = [
            'LOW' => ['block' => 30, 'challenge' => 20, 'alert' => 10],
            'MEDIUM' => ['block' => 60, 'challenge' => 40, 'alert' => 20],
            'HIGH' => ['block' => 80, 'challenge' => 60, 'alert' => 40],
        ];

        $adminThresholds = $thresholds[$riskTolerance];

        // Critical factors that always require action
        $criticalFactors = ['tor_usage', 'impossible_travel', 'recent_security_violations'];
        $hasCriticalFactor = !empty(array_intersect(array_keys($riskFactors), $criticalFactors));

        if ($hasCriticalFactor || $riskScore >= $adminThresholds['block']) {
            return 'block';
        } elseif ($riskScore >= $adminThresholds['challenge']) {
            return 'challenge';
        } elseif ($riskScore >= $adminThresholds['alert']) {
            return 'alert';
        }

        return 'none';
    }

    /**
     * Calculate adaptive trust score for a device
     */
    public static function calculateAdaptiveTrustScore($adminId, $deviceFingerprint)
    {
        $device = AdminTrustedDevice::forAdmin($adminId)
                                   ->where('device_fingerprint', $deviceFingerprint)
                                   ->first();

        if (!$device) {
            return 30; // Low initial trust for new devices
        }

        $trustScore = 50; // Base score

        // 1. Device age and usage frequency
        $deviceAge = $device->created_at->diffInDays(now());
        $usageFrequency = DeviceVerificationLog::where('admin_id', $adminId)
                                              ->where('device_fingerprint', $deviceFingerprint)
                                              ->where('created_at', '>=', now()->subDays(30))
                                              ->count();

        $trustScore += min($deviceAge * 0.5, 15); // Max 15 points for age
        $trustScore += min($usageFrequency * 2, 20); // Max 20 points for frequency

        // 2. Security violations penalty
        $trustScore -= min($device->security_violations * 10, 30);

        // 3. Geographic consistency
        $geoScore = DeviceGeographicPattern::getGeographicConsistencyScore($adminId, $deviceFingerprint);
        $trustScore += ($geoScore - 50) * 0.3; // Adjust based on geo consistency

        // 4. Behavioral consistency
        $behavioralScore = DeviceBehavioralAnalytic::getBehavioralScore($adminId, $deviceFingerprint);
        $trustScore += ($behavioralScore - 50) * 0.2; // Adjust based on behavioral patterns

        // 5. Recent risk assessments
        $recentHighRiskAssessments = DeviceRiskAssessment::where('admin_id', $adminId)
                                                         ->where('device_fingerprint', $deviceFingerprint)
                                                         ->where('created_at', '>=', now()->subDays(14))
                                                         ->whereIn('risk_level', ['HIGH', 'CRITICAL'])
                                                         ->count();

        $trustScore -= $recentHighRiskAssessments * 5;

        // 6. Successful verifications bonus
        $successfulVerifications = DeviceVerificationLog::where('admin_id', $adminId)
                                                        ->where('device_fingerprint', $deviceFingerprint)
                                                        ->where('action', 'verification_approved')
                                                        ->where('created_at', '>=', now()->subDays(30))
                                                        ->count();

        $trustScore += min($successfulVerifications * 3, 15);

        // Ensure score is within bounds
        $trustScore = max(0, min(100, $trustScore));

        // Update device trust score
        if ($device) {
            $device->update([
                'trust_score' => $trustScore,
                'last_risk_assessment' => now(),
            ]);
        }

        return round($trustScore, 2);
    }

    /**
     * Enhanced email security notification
     */
    public static function sendSecurityAlert($adminId, $alertType, $alertData, $severity = 'MEDIUM')
    {
        $admin = Admin::find($adminId);
        if (!$admin || !$admin->security_notifications) {
            return false;
        }

        try {
            $alertMessages = [
                'high_risk_login' => 'High-risk login attempt detected',
                'impossible_travel' => 'Impossible travel pattern detected',
                'new_device_added' => 'New device added to your account',
                'security_violation' => 'Security violation detected on your account',
                'suspicious_activity' => 'Suspicious activity detected',
            ];

            $subject = $alertMessages[$alertType] ?? 'Security Alert';
            
            Mail::raw(
                self::generateSecurityAlertEmail($admin, $alertType, $alertData, $severity),
                function ($message) use ($admin, $subject) {
                    $message->to($admin->email)
                           ->subject($subject . ' - StatsBulletin');
                }
            );

            // Log the security event
            SecurityEvent::logEvent(
                $adminId,
                'security_alert_sent',
                $severity,
                [
                    'alert_type' => $alertType,
                    'alert_data' => $alertData,
                ],
                $alertData['device_fingerprint'] ?? null,
                'security_notification_system'
            );

            return true;
        } catch (\Exception $e) {
            Log::error('Failed to send security alert', [
                'admin_id' => $adminId,
                'alert_type' => $alertType,
                'error' => $e->getMessage(),
            ]);
            return false;
        }
    }

    /**
     * Generate security alert email content
     */
    private static function generateSecurityAlertEmail($admin, $alertType, $alertData, $severity)
    {
        $content = "Hello {$admin->first_name},\n\n";
        
        switch ($alertType) {
            case 'high_risk_login':
                $content .= "We detected a high-risk login attempt on your StatsBulletin account.\n\n";
                $content .= "Details:\n";
                $content .= "- Risk Score: {$alertData['risk_score']}/100\n";
                $content .= "- IP Address: {$alertData['ip_address']}\n";
                $content .= "- Location: {$alertData['location']}\n";
                $content .= "- Time: " . now()->format('F j, Y \a\t g:i:s A T') . "\n";
                if (!empty($alertData['risk_factors'])) {
                    $content .= "- Risk Factors: " . implode(', ', array_keys($alertData['risk_factors'])) . "\n";
                }
                break;
                
            case 'impossible_travel':
                $content .= "We detected an impossible travel pattern on your account.\n\n";
                $content .= "Details:\n";
                $content .= "- Previous Location: {$alertData['previous_location']}\n";
                $content .= "- Current Location: {$alertData['current_location']}\n";
                $content .= "- Distance: {$alertData['distance']} km\n";
                $content .= "- Time Between Logins: {$alertData['time_difference']} minutes\n";
                $content .= "- Calculated Speed: {$alertData['speed']} km/h\n";
                break;
                
            case 'new_device_added':
                $content .= "A new device was added to your trusted devices.\n\n";
                $content .= "Device Details:\n";
                $content .= "- Device: {$alertData['device_info']}\n";
                $content .= "- IP Address: {$alertData['ip_address']}\n";
                $content .= "- Location: {$alertData['location']}\n";
                $content .= "- Added: " . now()->format('F j, Y \a\t g:i:s A T') . "\n";
                break;
        }
        
        $content .= "\nIf this was not you, please:\n";
        $content .= "1. Log in to your account immediately\n";
        $content .= "2. Change your password\n";
        $content .= "3. Review your trusted devices\n";
        $content .= "4. Enable additional security measures\n\n";
        
        $content .= "Manage your security settings: " . url('/admin/security') . "\n\n";
        $content .= "Best regards,\n";
        $content .= "StatsBulletin Security Team";
        
        return $content;
    }

    /**
     * Progressive trust building based on behavior
     */
    public static function updateProgressiveTrust($adminId, $deviceFingerprint, $sessionData)
    {
        // Record the session behavior
        DeviceBehavioralAnalytic::recordSession($adminId, $deviceFingerprint, $sessionData);
        
        // Recalculate trust score
        $newTrustScore = self::calculateAdaptiveTrustScore($adminId, $deviceFingerprint);
        
        $device = AdminTrustedDevice::forAdmin($adminId)
                                   ->where('device_fingerprint', $deviceFingerprint)
                                   ->first();
        
        if ($device) {
            $oldScore = $device->trust_score;
            $device->update(['trust_score' => $newTrustScore]);
            
            // Log significant trust changes
            $scoreChange = abs($newTrustScore - $oldScore);
            if ($scoreChange > 10) {
                SecurityEvent::logEvent(
                    $adminId,
                    'trust_score_changed',
                    $scoreChange > 20 ? 'MEDIUM' : 'LOW',
                    [
                        'old_score' => $oldScore,
                        'new_score' => $newTrustScore,
                        'change' => $newTrustScore - $oldScore,
                    ],
                    $deviceFingerprint,
                    'progressive_trust_system'
                );
            }
        }
        
        return $newTrustScore;
    }

    /**
     * Smart device management - group similar devices
     */
    public static function findSimilarDevices($adminId, $deviceFingerprint)
    {
        $targetDevice = AdminTrustedDevice::forAdmin($adminId)
                                          ->where('device_fingerprint', $deviceFingerprint)
                                          ->first();
        
        if (!$targetDevice) {
            return [];
        }
        
        $allDevices = AdminTrustedDevice::forAdmin($adminId)
                                       ->where('device_fingerprint', '!=', $deviceFingerprint)
                                       ->get();
        
        $similarDevices = [];
        
        foreach ($allDevices as $device) {
            $similarity = self::calculateDeviceSimilarity($targetDevice, $device);
            
            if ($similarity > 70) { // 70% similarity threshold
                $similarDevices[] = [
                    'device' => $device,
                    'similarity' => $similarity,
                ];
            }
        }
        
        // Sort by similarity
        usort($similarDevices, function ($a, $b) {
            return $b['similarity'] <=> $a['similarity'];
        });
        
        return $similarDevices;
    }

    /**
     * Calculate similarity between two devices
     */
    private static function calculateDeviceSimilarity($device1, $device2)
    {
        $similarity = 0;
        $factors = 0;
        
        // Browser similarity
        if ($device1->browser === $device2->browser) {
            $similarity += 25;
        }
        $factors++;
        
        // Platform similarity
        if ($device1->platform === $device2->platform) {
            $similarity += 25;
        }
        $factors++;
        
        // IP address similarity (same subnet)
        $ip1Parts = explode('.', $device1->ip_address);
        $ip2Parts = explode('.', $device2->ip_address);
        
        if (count($ip1Parts) === 4 && count($ip2Parts) === 4) {
            // Same /24 subnet
            if ($ip1Parts[0] === $ip2Parts[0] && 
                $ip1Parts[1] === $ip2Parts[1] && 
                $ip1Parts[2] === $ip2Parts[2]) {
                $similarity += 20;
            }
        }
        $factors++;
        
        // Geographic proximity
        $geo1 = DeviceGeographicPattern::where('device_fingerprint', $device1->device_fingerprint)
                                      ->orderBy('created_at', 'desc')
                                      ->first();
        $geo2 = DeviceGeographicPattern::where('device_fingerprint', $device2->device_fingerprint)
                                      ->orderBy('created_at', 'desc')
                                      ->first();
        
        if ($geo1 && $geo2 && $geo1->country_code === $geo2->country_code) {
            $similarity += 15;
            if ($geo1->region === $geo2->region) {
                $similarity += 10;
            }
        }
        $factors++;
        
        // Usage pattern similarity
        $usage1 = DeviceBehavioralAnalytic::getBaselineForDevice($device1->admin_id, $device1->device_fingerprint);
        $usage2 = DeviceBehavioralAnalytic::getBaselineForDevice($device2->admin_id, $device2->device_fingerprint);
        
        if ($usage1 && $usage2) {
            $timeOverlap = count(array_intersect($usage1['typical_login_times']->toArray(), 
                                               $usage2['typical_login_times']->toArray()));
            if ($timeOverlap > 0) {
                $similarity += min($timeOverlap * 5, 15);
            }
        }
        $factors++;
        
        return min($similarity, 100);
    }

    /**
     * Advanced monitoring dashboard data
     */
    public static function getSecurityDashboardData($adminId, $days = 30)
    {
        $devices = AdminTrustedDevice::forAdmin($adminId)->get();
        $events = SecurityEvent::where('admin_id', $adminId)
                              ->where('created_at', '>=', now()->subDays($days))
                              ->get();
        
        return [
            'device_summary' => [
                'total_devices' => $devices->count(),
                'trusted_devices' => $devices->where('is_trusted', true)->count(),
                'high_risk_devices' => $devices->where('risk_level', 'HIGH')->count() + 
                                     $devices->where('risk_level', 'CRITICAL')->count(),
                'avg_trust_score' => $devices->avg('trust_score'),
            ],
            'security_events' => SecurityEvent::getSecuritySummary($adminId, $days),
            'risk_trends' => DeviceRiskAssessment::where('admin_id', $adminId)
                                                ->where('created_at', '>=', now()->subDays($days))
                                                ->selectRaw('DATE(created_at) as date, AVG(risk_score) as avg_risk')
                                                ->groupBy('date')
                                                ->orderBy('date')
                                                ->get(),
            'geographic_activity' => DeviceGeographicPattern::where('admin_id', $adminId)
                                                           ->where('created_at', '>=', now()->subDays($days))
                                                           ->select('country_code', 'city')
                                                           ->distinct()
                                                           ->get(),
            'backup_methods' => BackupAuthenticationMethod::getActiveMethodsForAdmin($adminId)
                                                          ->map(function ($method) {
                                                              return [
                                                                  'type' => $method->method_type,
                                                                  'summary' => $method->summary,
                                                                  'last_used' => $method->last_used_at,
                                                                  'is_available' => $method->isAvailable(),
                                                              ];
                                                          }),
        ];
    }

    /**
     * Cleanup old data for performance
     */
    public static function performSecurityCleanup()
    {
        // Remove old risk assessments (older than 90 days)
        DeviceRiskAssessment::where('created_at', '<=', now()->subDays(90))->delete();
        
        // Remove old behavioral analytics (older than 60 days)
        DeviceBehavioralAnalytic::where('created_at', '<=', now()->subDays(60))->delete();
        
        // Remove old geographic patterns (older than 90 days)
        DeviceGeographicPattern::where('created_at', '<=', now()->subDays(90))->delete();
        
        // Remove resolved security events (older than 180 days)
        SecurityEvent::where('created_at', '<=', now()->subDays(180))
                     ->where('resolved', true)
                     ->delete();
        
        // Remove expired verification tokens
        DeviceVerificationToken::cleanupExpired();
        
        // Remove expired trusted devices
        AdminTrustedDevice::where('expires_at', '<=', now())
                          ->where('expires_at', '!=', null)
                          ->delete();
        
        // Deactivate expired backup methods
        BackupAuthenticationMethod::where('expires_at', '<=', now())
                                  ->where('expires_at', '!=', null)
                                  ->update(['is_active' => false]);
        
        Log::info('Security cleanup completed', [
            'timestamp' => now()->toISOString(),
        ]);
    }
}

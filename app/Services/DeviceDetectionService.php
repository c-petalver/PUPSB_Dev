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
use App\Mail\DeviceVerificationMail;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Facades\Log;
use Illuminate\Http\Request;

class DeviceDetectionService
{
    /**
     * Import enhanced service functionality
     */
    public static function getEnhancedService()
    {
        return new EnhancedDeviceDetectionService();
    }
    /**
     * Generate device fingerprint based on request data
     */
    public static function generateDeviceFingerprint(Request $request)
    {
        $components = [
            $request->userAgent(),
            $request->header('Accept-Language'),
            $request->header('Accept-Encoding'),
            self::extractBrowserInfo($request->userAgent())['browser'] ?? '',
            self::extractBrowserInfo($request->userAgent())['platform'] ?? '',
        ];

        // Filter out null/empty values
        $components = array_filter($components);
        
        return hash('sha256', implode('|', $components));
    }

    /**
     * Extract browser and platform information from user agent
     */
    public static function extractBrowserInfo($userAgent)
    {
        $browser = 'Unknown';
        $platform = 'Unknown';

        // Browser detection
        if (preg_match('/Chrome\/([0-9.]+)/', $userAgent)) {
            $browser = 'Chrome';
        } elseif (preg_match('/Firefox\/([0-9.]+)/', $userAgent)) {
            $browser = 'Firefox';
        } elseif (preg_match('/Safari\/([0-9.]+)/', $userAgent) && !preg_match('/Chrome/', $userAgent)) {
            $browser = 'Safari';
        } elseif (preg_match('/Edge\/([0-9.]+)/', $userAgent)) {
            $browser = 'Edge';
        } elseif (preg_match('/Opera\/([0-9.]+)/', $userAgent)) {
            $browser = 'Opera';
        }

        // Platform detection
        if (preg_match('/Windows NT/', $userAgent)) {
            $platform = 'Windows';
        } elseif (preg_match('/Macintosh/', $userAgent)) {
            $platform = 'macOS';
        } elseif (preg_match('/Linux/', $userAgent)) {
            $platform = 'Linux';
        } elseif (preg_match('/Android/', $userAgent)) {
            $platform = 'Android';
        } elseif (preg_match('/iPhone|iPad/', $userAgent)) {
            $platform = 'iOS';
        }

        return [
            'browser' => $browser,
            'platform' => $platform,
        ];
    }

    /**
     * Check if current device is trusted with enhanced risk assessment
     */
    public static function isDeviceTrusted($adminId, Request $request)
    {
        $fingerprint = self::generateDeviceFingerprint($request);
        
        $device = AdminTrustedDevice::forAdmin($adminId)
            ->where('device_fingerprint', $fingerprint)
            ->first();

        if ($device && $device->isTrusted()) {
            // Perform risk assessment even for trusted devices
            $sessionData = [
                'screen_resolution' => $request->input('screen_resolution'),
                'timezone_offset' => $request->input('timezone_offset'),
                'session_id' => session()->getId(),
            ];
            
            // Use enhanced service for risk assessment
            $riskAssessment = EnhancedDeviceDetectionService::assessLoginRisk($adminId, $request, $sessionData);
            
            // Log the access attempt with risk data
            SecurityEvent::logLoginAttempt($adminId, true, $fingerprint, [
                'risk_score' => $riskAssessment['risk_score'],
                'risk_level' => $riskAssessment['risk_level'],
                'risk_factors' => $riskAssessment['risk_factors'],
            ]);
            
            // Update progressive trust score
            EnhancedDeviceDetectionService::updateProgressiveTrust($adminId, $fingerprint, $sessionData);
            
            // Take action based on risk assessment
            if ($riskAssessment['recommended_action'] === 'block') {
                SecurityEvent::logSecurityViolation($adminId, 'high_risk_access_blocked', 'HIGH', [
                    'risk_score' => $riskAssessment['risk_score'],
                    'risk_factors' => $riskAssessment['risk_factors'],
                ], $fingerprint);
                
                return false; // Block access even for trusted device
            }
            
            if ($riskAssessment['recommended_action'] === 'alert') {
                EnhancedDeviceDetectionService::sendSecurityAlert($adminId, 'high_risk_login', [
                    'risk_score' => $riskAssessment['risk_score'],
                    'ip_address' => $request->ip(),
                    'location' => EnhancedDeviceDetectionService::getGeoLocationData($request->ip())['city'] ?? 'Unknown',
                    'risk_factors' => $riskAssessment['risk_factors'],
                    'device_fingerprint' => $fingerprint,
                ]);
            }
            
            // Update last used timestamp
            $device->last_used_at = now();
            $device->save();
            
            return true;
        }

        return false;
    }

    /**
     * Handle new device detection with enhanced security
     */
    public static function handleNewDevice($adminId, Request $request)
    {
        $admin = Admin::find($adminId);
        if (!$admin) {
            Log::error('Admin not found for device verification', ['admin_id' => $adminId]);
            return false;
        }

        $deviceFingerprint = self::generateDeviceFingerprint($request);
        $browserInfo = self::extractBrowserInfo($request->userAgent());
        
        // Perform comprehensive risk assessment for new device
        $sessionData = [
            'screen_resolution' => $request->input('screen_resolution'),
            'timezone_offset' => $request->input('timezone_offset'),
            'session_id' => session()->getId(),
        ];
        
        $riskAssessment = EnhancedDeviceDetectionService::assessLoginRisk($adminId, $request, $sessionData);
        
        // Block if risk is too high
        if ($riskAssessment['recommended_action'] === 'block') {
            SecurityEvent::logSecurityViolation($adminId, 'new_device_blocked', 'HIGH', [
                'risk_score' => $riskAssessment['risk_score'],
                'risk_factors' => $riskAssessment['risk_factors'],
                'device_fingerprint' => $deviceFingerprint,
            ], $deviceFingerprint);
            
            return false;
        }

        // Create or update device record with risk data
        $device = AdminTrustedDevice::createOrUpdateDevice(
            $adminId,
            $deviceFingerprint,
            $browserInfo['browser'] ?? 'Unknown',
            $browserInfo['platform'] ?? 'Unknown',
            $request->ip(),
            $request->userAgent()
        );
        
        // Update device with risk assessment data
        $device->update([
            'risk_level' => $riskAssessment['risk_level'],
            'trust_score' => EnhancedDeviceDetectionService::calculateAdaptiveTrustScore($adminId, $deviceFingerprint),
            'last_risk_assessment' => now(),
        ]);

        // Generate verification token
        $verificationToken = DeviceVerificationToken::create([
            'admin_id' => $adminId,
            'device_fingerprint' => $deviceFingerprint,
            'token' => bin2hex(random_bytes(32)),
            'ip_address' => $request->ip(),
            'user_agent' => $request->userAgent(),
            'expires_at' => now()->addHours(24),
        ]);

        // Log verification attempt with risk data
        DeviceVerificationLog::logEvent(
            $adminId,
            $deviceFingerprint,
            'verification_sent',
            'pending',
            [
                'browser' => $browserInfo['browser'] ?? 'Unknown',
                'platform' => $browserInfo['platform'] ?? 'Unknown',
                'ip_address' => $request->ip(),
                'risk_score' => $riskAssessment['risk_score'],
                'risk_level' => $riskAssessment['risk_level'],
                'risk_factors' => $riskAssessment['risk_factors'],
            ],
            $verificationToken->token,
            $request->ip(),
            $request->userAgent()
        );

        // Send verification email
        try {
            Mail::to($admin->email)->send(new DeviceVerificationMail(
                $admin,
                $device,
                $verificationToken,
                $request
            ));

            Log::info('Device verification email sent', [
                'admin_id' => $adminId,
                'device_fingerprint' => $deviceFingerprint,
                'email' => $admin->email,
                'risk_score' => $riskAssessment['risk_score'],
            ]);
            
            // Send security alert if high risk
            if ($riskAssessment['recommended_action'] === 'alert' || $riskAssessment['risk_score'] >= 50) {
                EnhancedDeviceDetectionService::sendSecurityAlert($adminId, 'new_device_added', [
                    'device_info' => "{$browserInfo['browser']} on {$browserInfo['platform']}",
                    'ip_address' => $request->ip(),
                    'location' => EnhancedDeviceDetectionService::getGeoLocationData($request->ip())['city'] ?? 'Unknown',
                    'risk_score' => $riskAssessment['risk_score'],
                    'device_fingerprint' => $deviceFingerprint,
                ]);
            }

            return true;
        } catch (\Exception $e) {
            Log::error('Failed to send device verification email', [
                'admin_id' => $adminId,
                'device_fingerprint' => $deviceFingerprint,
                'error' => $e->getMessage(),
            ]);

            return false;
        }
    }

    /**
     * Verify device using token
     */
    public static function verifyDevice($token, $action = 'approve')
    {
        $verificationToken = DeviceVerificationToken::findValidToken($token);
        
        if (!$verificationToken) {
            return [
                'success' => false,
                'message' => 'Invalid or expired verification token.',
            ];
        }

        $device = AdminTrustedDevice::forAdmin($verificationToken->admin_id)
            ->where('device_fingerprint', $verificationToken->device_fingerprint)
            ->first();

        if (!$device) {
            return [
                'success' => false,
                'message' => 'Device not found.',
            ];
        }

        if ($action === 'approve') {
            // Trust the device
            $device->trustDevice();
            
            // Mark token as used
            $verificationToken->markAsUsed();
            
            // Log the approval
            DeviceVerificationLog::logEvent(
                $verificationToken->admin_id,
                $verificationToken->device_fingerprint,
                'verification_approved',
                'success',
                ['approved_at' => now()],
                $token
            );

            return [
                'success' => true,
                'message' => 'Device has been successfully verified and trusted.',
                'device' => $device,
            ];
        } else {
            // Deny the device
            $device->revokeTrust();
            
            // Mark token as used
            $verificationToken->markAsUsed();
            
            // Log the denial
            DeviceVerificationLog::logEvent(
                $verificationToken->admin_id,
                $verificationToken->device_fingerprint,
                'verification_denied',
                'success',
                ['denied_at' => now()],
                $token
            );

            return [
                'success' => true,
                'message' => 'Device verification was denied.',
                'device' => $device,
            ];
        }
    }

    /**
     * Get location from IP address (basic implementation)
     */
    public static function getLocationFromIP($ip)
    {
        // Simple IP geolocation - in production you might want to use a service like GeoIP2
        if ($ip === '127.0.0.1' || $ip === '::1') {
            return 'Local Machine';
        }
        
        // For now, return a generic location
        // You can integrate with services like ipapi.co, ipinfo.io, etc.
        return 'Unknown Location';
    }

    /**
     * Get trusted devices for an admin
     */
    public static function getTrustedDevices($adminId, $limit = 10)
    {
        return AdminTrustedDevice::forAdmin($adminId)
            ->trusted()
            ->orderBy('last_used_at', 'desc')
            ->limit($limit)
            ->get();
    }

    /**
     * Revoke trust for a specific device
     */
    public static function revokeDeviceTrust($adminId, $deviceId)
    {
        $device = AdminTrustedDevice::forAdmin($adminId)->find($deviceId);
        
        if ($device) {
            $device->revokeTrust();
            
            DeviceVerificationLog::logEvent(
                $adminId,
                $device->device_fingerprint,
                'device_revoked',
                'success',
                ['revoked_at' => now()]
            );
            
            return true;
        }
        
        return false;
    }

    /**
     * Trust the current device immediately (after successful 2FA)
     */
    public static function trustCurrentDevice($adminId, Request $request)
    {
        try {
            $fingerprint = self::generateDeviceFingerprint($request);
            $browserInfo = self::extractBrowserInfo($request->userAgent());
            
            // Create or update trusted device
            $device = AdminTrustedDevice::createOrUpdateDevice(
                $adminId,
                $fingerprint,
                $browserInfo['browser'] ?? 'Unknown',
                $browserInfo['platform'] ?? 'Unknown',
                $request->ip(),
                $request->userAgent()
            );
            
            // Mark as trusted immediately
            $device->is_trusted = true;
            $device->verified_at = now();
            $device->last_used_at = now();
            $device->expires_at = now()->addDays(30);
            $device->save();
            
            // Log the action
            DeviceVerificationLog::create([
                'admin_id' => $adminId,
                'device_fingerprint' => $fingerprint,
                'ip_address' => $request->ip(),
                'user_agent' => $request->userAgent(),
                'action' => 'device_trusted',
                'status' => 'success',
                'metadata' => json_encode([
                    'trusted_after_2fa' => true,
                    'browser' => $browserInfo['browser'] ?? 'Unknown',
                    'platform' => $browserInfo['platform'] ?? 'Unknown',
                ])
            ]);
            
            return true;
        } catch (\Exception $e) {
            Log::error('Failed to trust current device', [
                'admin_id' => $adminId,
                'error' => $e->getMessage(),
                'ip' => $request->ip()
            ]);
            return false;
        }
    }
    
    /**
     * Send notification email about new trusted device
     */
    public static function sendNewDeviceNotification($adminId, Request $request)
    {
        try {
            $admin = Admin::find($adminId);
            if (!$admin) {
                return false;
            }
            
            $fingerprint = self::generateDeviceFingerprint($request);
            $browserInfo = self::extractBrowserInfo($request->userAgent());
            
            // Send notification email (this is just informational)
            Mail::raw(
                "Hello {$admin->first_name},\n\n" .
                "We detected a successful login from a new device:\n\n" .
                "Device: {$browserInfo['browser']} on {$browserInfo['platform']}\n" .
                "IP Address: {$request->ip()}\n" .
                "Location: " . self::getLocationFromIP($request->ip()) . "\n" .
                "Time: " . now()->format('F j, Y \a\t g:i:s A T') . "\n\n" .
                "This device has been automatically trusted because you successfully completed two-factor authentication.\n\n" .
                "If this wasn't you, please log in to your account and revoke access to this device immediately.\n\n" .
                "You can manage your trusted devices at: " . url('/admin/security/trusted-devices') . "\n\n" .
                "Best regards,\n" .
                "StatsBulletin Security Team",
                function ($message) use ($admin) {
                    $message->to($admin->email)
                           ->subject('New Device Trusted - StatsBulletin');
                }
            );
            
            return true;
        } catch (\Exception $e) {
            Log::error('Failed to send new device notification', [
                'admin_id' => $adminId,
                'error' => $e->getMessage(),
                'ip' => $request->ip()
            ]);
            return false;
        }
    }

    /**
     * Clean up expired tokens and old device records
     */
    public static function cleanup()
    {
        // Remove expired verification tokens
        DeviceVerificationToken::cleanupExpired();
        
        // Remove expired trusted devices
        AdminTrustedDevice::where('expires_at', '<=', now())
            ->where('expires_at', '!=', null)
            ->delete();
        
        // Remove old verification logs (older than 90 days)
        DeviceVerificationLog::where('created_at', '<=', now()->subDays(90))->delete();
    }
}

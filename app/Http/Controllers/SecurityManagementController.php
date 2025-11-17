<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Validator;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;
use App\Services\EnhancedDeviceDetectionService;
use App\Models\AdminTrustedDevice;
use App\Models\DeviceRiskAssessment;
use App\Models\SecurityEvent;
use App\Models\BackupAuthenticationMethod;
use App\Models\DeviceBehavioralAnalytic;
use App\Models\DeviceGeographicPattern;

class SecurityManagementController extends Controller
{
    /**
     * Show security dashboard
     */
    public function dashboard()
    {
        $adminId = Auth::guard('admin')->id();
        $dashboardData = EnhancedDeviceDetectionService::getSecurityDashboardData($adminId);
        
        return view('admin.security.dashboard', compact('dashboardData'));
    }

    /**
     * Show trusted devices
     */
    public function trustedDevices()
    {
        $adminId = Auth::guard('admin')->id();
        $devices = AdminTrustedDevice::forAdmin($adminId)
                                    ->orderBy('last_used_at', 'desc')
                                    ->get();
        
        // Get similar devices for each device
        foreach ($devices as $device) {
            $device->similar_devices = EnhancedDeviceDetectionService::findSimilarDevices(
                $adminId, 
                $device->device_fingerprint
            );
        }
        
        return view('admin.security.trusted-devices', compact('devices'));
    }

    /**
     * Revoke device trust
     */
    public function revokeDevice(Request $request, $deviceId)
    {
        try {
            $adminId = Auth::guard('admin')->id();
            $device = AdminTrustedDevice::forAdmin($adminId)->findOrFail($deviceId);
            
            $device->revokeTrust();
            
            SecurityEvent::logDeviceEvent($adminId, $device->device_fingerprint, 'device_removed', [
                'device_info' => $device->device_info,
                'revoked_by_admin' => true,
            ]);
            
            if ($request->expectsJson()) {
                return response()->json(['success' => true, 'message' => 'Device trust has been revoked successfully.']);
            }
            
            return redirect()->back()->with('success', 'Device trust has been revoked successfully.');
        } catch (\Exception $e) {
            if ($request->expectsJson()) {
                return response()->json(['success' => false, 'message' => 'Failed to revoke device. Please try again.']);
            }
            
            return redirect()->back()->with('error', 'Failed to revoke device. Please try again.');
        }
    }

    /**
     * Show risk assessments
     */
    public function riskAssessments()
    {
        $adminId = Auth::guard('admin')->id();
        $assessments = DeviceRiskAssessment::where('admin_id', $adminId)
                                          ->orderBy('created_at', 'desc')
                                          ->paginate(20);
        
        return view('admin.security.risk-assessments', compact('assessments'));
    }

    /**
     * Show security events
     */
    public function securityEvents(Request $request)
    {
        $adminId = Auth::guard('admin')->id();
        $query = SecurityEvent::where('admin_id', $adminId);
        
        // Apply filters
        if ($request->filled('event_type')) {
            $query->where('event_type', $request->event_type);
        }
        
        if ($request->filled('severity')) {
            $query->where('severity', $request->severity);
        }
        
        if ($request->filled('date_from')) {
            $query->whereDate('created_at', '>=', $request->date_from);
        }
        
        if ($request->filled('date_to')) {
            $query->whereDate('created_at', '<=', $request->date_to);
        }
        
        $events = $query->with('admin')
                       ->orderBy('created_at', 'desc')
                       ->paginate(20)
                       ->appends($request->query());
        
        return view('admin.security.events', compact('events'));
    }

    /**
     * Mark security event as investigated
     */
    public function investigateEvent(Request $request, $eventId)
    {
        $adminId = Auth::guard('admin')->id();
        $event = SecurityEvent::where('admin_id', $adminId)->findOrFail($eventId);
        
        $event->markInvestigated($request->notes);
        
        return redirect()->back()->with('success', 'Event marked as investigated.');
    }

    /**
     * Mark security event as false positive
     */
    public function markFalsePositive(Request $request, $eventId)
    {
        $adminId = Auth::guard('admin')->id();
        $event = SecurityEvent::where('admin_id', $adminId)->findOrFail($eventId);
        
        $event->markFalsePositive($request->notes);
        
        return redirect()->back()->with('success', 'Event marked as false positive.');
    }

    /**
     * Show backup authentication methods
     */
    public function backupMethods()
    {
        $adminId = Auth::guard('admin')->id();
        $methods = BackupAuthenticationMethod::getActiveMethodsForAdmin($adminId);
        
        return view('admin.security.backup-methods', compact('methods'));
    }

    /**
     * Generate backup codes
     */
    public function generateBackupCodes()
    {
        $adminId = Auth::guard('admin')->id();
        $backupMethod = BackupAuthenticationMethod::generateBackupCodes($adminId);
        
        return view('admin.security.backup-codes', [
            'codes' => $backupMethod->method_data['codes'],
            'generated_at' => $backupMethod->created_at,
        ]);
    }

    /**
     * Setup trusted contact
     */
    public function setupTrustedContact(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'email' => 'required|email|different:' . Auth::guard('admin')->user()->email,
            'phone' => 'nullable|string',
        ]);

        if ($validator->fails()) {
            return redirect()->back()->withErrors($validator)->withInput();
        }

        $adminId = Auth::guard('admin')->id();
        BackupAuthenticationMethod::setupTrustedContact(
            $adminId, 
            $request->email, 
            $request->phone
        );

        return redirect()->back()->with('success', 'Trusted contact has been set up successfully.');
    }

    /**
     * Setup security questions
     */
    public function setupSecurityQuestions(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'questions' => 'required|array|min:3|max:5',
            'questions.*.question' => 'required|string|max:255',
            'questions.*.answer' => 'required|string|max:255',
        ]);

        if ($validator->fails()) {
            return redirect()->back()->withErrors($validator)->withInput();
        }

        $adminId = Auth::guard('admin')->id();
        BackupAuthenticationMethod::setupSecurityQuestions($adminId, $request->questions);

        return redirect()->back()->with('success', 'Security questions have been set up successfully.');
    }

    /**
     * Update security preferences
     */
    public function updatePreferences(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'risk_tolerance' => 'required|in:LOW,MEDIUM,HIGH',
            'auto_trust_threshold' => 'required|numeric|min:0|max:100',
            'security_notifications' => 'boolean',
            'suspicious_activity_alerts' => 'boolean',
            'device_verification_enabled' => 'boolean',
            'require_2fa_new_device' => 'boolean',
        ]);

        if ($validator->fails()) {
            return redirect()->back()->withErrors($validator)->withInput();
        }

        $admin = Auth::guard('admin')->user();
        
        // Update admin preferences using DB facade
        DB::table('admin')
            ->where('admin_id', $admin->admin_id)
            ->update([
                'risk_tolerance' => $request->risk_tolerance,
                'auto_trust_threshold' => $request->auto_trust_threshold,
                'security_notifications' => $request->has('security_notifications'),
                'suspicious_activity_alerts' => $request->has('suspicious_activity_alerts'),
                'device_verification_enabled' => $request->has('device_verification_enabled'),
                'require_2fa_new_device' => $request->has('require_2fa_new_device'),
                'updated_at' => now(),
            ]);

        SecurityEvent::logEvent(
            $admin->admin_id,
            'security_preferences_updated',
            'INFO',
            ['updated_fields' => array_keys($request->only([
                'risk_tolerance', 'auto_trust_threshold', 'security_notifications',
                'suspicious_activity_alerts', 'device_verification_enabled', 'require_2fa_new_device'
            ]))],
            null,
            'admin_action'
        );

        return redirect()->back()->with('success', 'Security preferences updated successfully.');
    }

    /**
     * Show device behavioral analytics
     */
    public function deviceAnalytics($deviceId)
    {
        $adminId = Auth::guard('admin')->id();
        $device = AdminTrustedDevice::forAdmin($adminId)->findOrFail($deviceId);
        
        $behavioralData = DeviceBehavioralAnalytic::where('admin_id', $adminId)
                                                 ->where('device_fingerprint', $device->device_fingerprint)
                                                 ->orderBy('created_at', 'desc')
                                                 ->take(100)
                                                 ->get();
        
        $geographicData = DeviceGeographicPattern::where('admin_id', $adminId)
                                                ->where('device_fingerprint', $device->device_fingerprint)
                                                ->orderBy('created_at', 'desc')
                                                ->take(50)
                                                ->get();
        
        $riskHistory = DeviceRiskAssessment::where('admin_id', $adminId)
                                          ->where('device_fingerprint', $device->device_fingerprint)
                                          ->orderBy('created_at', 'desc')
                                          ->take(30)
                                          ->get();
        
        return view('admin.security.device-analytics', compact(
            'device', 'behavioralData', 'geographicData', 'riskHistory'
        ));
    }

    /**
     * Force re-authentication for sensitive actions
     */
    public function reAuthenticate(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'password' => 'required',
        ]);

        if ($validator->fails()) {
            return response()->json(['success' => false, 'message' => 'Password is required.']);
        }

        $admin = Auth::guard('admin')->user();
        
        if (!Hash::check($request->password, $admin->password)) {
            return response()->json(['success' => false, 'message' => 'Invalid password.']);
        }

        // Store re-authentication timestamp in session
        session(['reauthenticated_at' => now()]);

        return response()->json(['success' => true, 'message' => 'Re-authentication successful.']);
    }

    /**
     * Export security report
     */
    public function exportSecurityReport(Request $request)
    {
        $adminId = Auth::guard('admin')->id();
        $days = $request->input('days', 30);
        
        $data = [
            'admin' => Auth::guard('admin')->user(),
            'period' => $days,
            'generated_at' => now(),
            'dashboard_data' => EnhancedDeviceDetectionService::getSecurityDashboardData($adminId, $days),
            'devices' => AdminTrustedDevice::forAdmin($adminId)->get(),
            'recent_events' => SecurityEvent::where('admin_id', $adminId)
                                          ->where('created_at', '>=', now()->subDays($days))
                                          ->orderBy('created_at', 'desc')
                                          ->get(),
            'risk_assessments' => DeviceRiskAssessment::where('admin_id', $adminId)
                                                     ->where('created_at', '>=', now()->subDays($days))
                                                     ->orderBy('risk_score', 'desc')
                                                     ->get(),
        ];

        return view('admin.security.report', compact('data'));
    }

    /**
     * Test security alert
     */
    public function testAlert(Request $request)
    {
        try {
            $adminId = Auth::guard('admin')->id();
            $admin = Auth::guard('admin')->user();
            
            // Auto-enable security notifications if not already enabled
            if (!$admin->security_notifications) {
                DB::table('admin')
                    ->where('admin_id', $adminId)
                    ->update(['security_notifications' => true]);
                
                // Refresh admin model by refetching
                $admin = Auth::guard('admin')->user();
            }
            
            $result = EnhancedDeviceDetectionService::sendSecurityAlert($adminId, 'suspicious_activity', [
                'activity_type' => 'Test Alert',
                'ip_address' => $request->ip(),
                'location' => 'Test Location',
                'description' => 'This is a test security alert to verify email notifications are working.',
                'test_alert' => true,
            ], 'LOW');

            if ($result) {
                return response()->json([
                    'success' => true, 
                    'message' => 'Test alert sent successfully! Check your email at ' . $admin->email
                ]);
            } else {
                return response()->json([
                    'success' => false, 
                    'message' => 'Failed to send test alert. Please check your email configuration in Laravel (.env file) and try again.'
                ]);
            }
        } catch (\Exception $e) {
            Log::error('Test alert failed', [
                'admin_id' => $adminId ?? null,
                'error' => $e->getMessage(),
                'trace' => $e->getTraceAsString()
            ]);
            
            return response()->json([
                'success' => false, 
                'message' => 'Test alert failed: ' . $e->getMessage() . '. Please check your mail configuration.'
            ]);
        }
    }

    /**
     * Bulk manage devices
     */
    public function bulkDeviceAction(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'action' => 'required|in:revoke,trust,delete',
            'device_ids' => 'required|array',
            'device_ids.*' => 'integer|exists:admin_trusted_devices,id',
        ]);

        if ($validator->fails()) {
            return redirect()->back()->withErrors($validator);
        }

        $adminId = Auth::guard('admin')->id();
        $devices = AdminTrustedDevice::forAdmin($adminId)
                                    ->whereIn('id', $request->device_ids)
                                    ->get();

        $count = 0;
        foreach ($devices as $device) {
            switch ($request->action) {
                case 'revoke':
                    $device->revokeTrust();
                    $count++;
                    break;
                    
                case 'trust':
                    $device->trustDevice();
                    $count++;
                    break;
                    
                case 'delete':
                    $device->delete();
                    $count++;
                    break;
            }
            
            SecurityEvent::logDeviceEvent($adminId, $device->device_fingerprint, 'bulk_' . $request->action, [
                'device_info' => $device->device_info,
                'admin_action' => true,
            ]);
        }

        return redirect()->back()->with('success', "Successfully {$request->action}d {$count} device(s).");
    }
}

<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Log;
use App\Services\DeviceDetectionService;
use App\Models\Admin;
use App\Models\AdminTrustedDevice;
use App\Models\DeviceVerificationLog;

class DeviceVerificationController extends Controller
{
    /**
     * Handle device verification from email link
     */
    public function verifyDevice(Request $request, $token)
    {
        $action = $request->get('action', 'approve');
        
        Log::info('Device verification attempt', [
            'token' => substr($token, 0, 10) . '...',
            'action' => $action,
            'ip' => $request->ip(),
        ]);

        $result = DeviceDetectionService::verifyDevice($token, $action);

        if ($result['success']) {
            if ($action === 'approve') {
                return view('device.verification-success', [
                    'title' => 'Device Verified Successfully',
                    'message' => $result['message'],
                    'device' => $result['device'],
                    'action' => 'approved',
                ]);
            } else {
                return view('device.verification-success', [
                    'title' => 'Device Access Denied',
                    'message' => $result['message'],
                    'device' => $result['device'],
                    'action' => 'denied',
                ]);
            }
        } else {
            return view('device.verification-error', [
                'title' => 'Verification Failed',
                'message' => $result['message'],
            ]);
        }
    }

    /**
     * Show trusted devices management page
     */
    public function showTrustedDevices()
    {
        $admin = Auth::guard('admin')->user();
        
        if (!$admin) {
            return redirect()->route('login')->withErrors(['You must be logged in to view this page.']);
        }

        $trustedDevices = DeviceDetectionService::getTrustedDevices($admin->admin_id);
        
        return view('admin.security.trusted-devices', [
            'trustedDevices' => $trustedDevices,
            'admin' => $admin,
        ]);
    }

    /**
     * Revoke trust for a specific device
     */
    public function revokeDevice(Request $request, $deviceId)
    {
        $admin = Auth::guard('admin')->user();
        
        if (!$admin) {
            return response()->json(['success' => false, 'message' => 'Unauthorized'], 401);
        }

        $success = DeviceDetectionService::revokeDeviceTrust($admin->admin_id, $deviceId);

        if ($success) {
            if ($request->expectsJson()) {
                return response()->json(['success' => true, 'message' => 'Device trust revoked successfully.']);
            }
            return redirect()->back()->with('success', 'Device trust revoked successfully.');
        } else {
            if ($request->expectsJson()) {
                return response()->json(['success' => false, 'message' => 'Failed to revoke device trust.']);
            }
            return redirect()->back()->withErrors(['Failed to revoke device trust.']);
        }
    }

    /**
     * API endpoint to check if current device is trusted
     */
    public function checkCurrentDevice(Request $request)
    {
        $admin = Auth::guard('admin')->user();
        
        if (!$admin) {
            return response()->json(['success' => false, 'message' => 'Unauthorized'], 401);
        }

        $isTrusted = DeviceDetectionService::isDeviceTrusted($admin->admin_id, $request);
        $deviceFingerprint = DeviceDetectionService::generateDeviceFingerprint($request);
        $browserInfo = DeviceDetectionService::extractBrowserInfo($request->userAgent());

        return response()->json([
            'success' => true,
            'isTrusted' => $isTrusted,
            'deviceInfo' => [
                'fingerprint' => substr($deviceFingerprint, 0, 16) . '...',
                'browser' => $browserInfo['browser'],
                'platform' => $browserInfo['platform'],
                'ip' => $request->ip(),
            ],
        ]);
    }

    /**
     * Show device verification logs for admin
     */
    public function showVerificationLogs()
    {
        $admin = Auth::guard('admin')->user();
        
        if (!$admin) {
            return redirect()->route('login')->withErrors(['You must be logged in to view this page.']);
        }

        $logs = DeviceVerificationLog::forAdmin($admin->admin_id)
            ->orderBy('created_at', 'desc')
            ->paginate(20);

        return view('admin.security.verification-logs', [
            'logs' => $logs,
            'admin' => $admin,
        ]);
    }

    /**
     * AJAX endpoint for device management
     */
    public function manageDevice(Request $request, $deviceId)
    {
        $admin = Auth::guard('admin')->user();
        
        if (!$admin) {
            return response()->json(['success' => false, 'message' => 'Unauthorized'], 401);
        }

        $action = $request->get('action');
        
        switch ($action) {
            case 'revoke':
                $success = DeviceDetectionService::revokeDeviceTrust($admin->admin_id, $deviceId);
                $message = $success ? 'Device trust revoked successfully.' : 'Failed to revoke device trust.';
                break;
                
            case 'rename':
                $newName = $request->get('name');
                $device = AdminTrustedDevice::forAdmin($admin->admin_id)->find($deviceId);
                if ($device && $newName) {
                    $device->update(['device_name' => $newName]);
                    $success = true;
                    $message = 'Device renamed successfully.';
                } else {
                    $success = false;
                    $message = 'Failed to rename device.';
                }
                break;
                
            default:
                $success = false;
                $message = 'Invalid action.';
        }

        return response()->json(['success' => $success, 'message' => $message]);
    }
}

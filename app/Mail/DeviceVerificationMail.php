<?php

namespace App\Mail;

use Illuminate\Bus\Queueable;
use Illuminate\Mail\Mailable;
use Illuminate\Queue\SerializesModels;
use App\Models\Admin;
use App\Models\AdminTrustedDevice;
use App\Models\DeviceVerificationToken;
use Illuminate\Http\Request;

class DeviceVerificationMail extends Mailable
{
    use Queueable, SerializesModels;

    public $admin;
    public $device;
    public $verificationToken;
    public $ipAddress;
    public $userAgent;
    public $location;
    public $deviceInfo;

    /**
     * Create a new message instance.
     */
    public function __construct(Admin $admin, AdminTrustedDevice $device, DeviceVerificationToken $verificationToken, Request $request)
    {
        $this->admin = $admin;
        $this->device = $device;
        $this->verificationToken = $verificationToken;
        $this->ipAddress = $request->ip();
        $this->userAgent = $request->userAgent();
        $this->location = $this->getLocationFromIP($request->ip());
        $this->deviceInfo = $this->formatDeviceInfo($device);
    }

    /**
     * Build the message.
     */
    public function build()
    {
        return $this->subject('New Device Login Detected - ' . config('app.name'))
                    ->view('emails.device-verification')
                    ->with([
                        'admin' => $this->admin,
                        'device' => $this->device,
                        'token' => $this->verificationToken->token,
                        'deviceInfo' => $this->deviceInfo,
                        'ipAddress' => $this->ipAddress,
                        'userAgent' => $this->userAgent,
                        'location' => $this->location,
                        'timestamp' => now()->format('F j, Y \a\t g:i A T'),
                        'approveUrl' => route('device.verify', ['token' => $this->verificationToken->token, 'action' => 'approve']),
                        'denyUrl' => route('device.verify', ['token' => $this->verificationToken->token, 'action' => 'deny']),
                        'expiresAt' => $this->verificationToken->expires_at->format('F j, Y \a\t g:i A T'),
                    ]);
    }

    /**
     * Format device information for display
     */
    private function formatDeviceInfo($device)
    {
        $info = [];
        
        if ($device->browser && $device->platform) {
            $info['device'] = $device->browser . ' on ' . $device->platform;
        } else if ($device->browser) {
            $info['device'] = $device->browser;
        } else if ($device->platform) {
            $info['device'] = $device->platform;
        } else {
            $info['device'] = 'Unknown Device';
        }
        
        $info['browser'] = $device->browser ?: 'Unknown Browser';
        $info['platform'] = $device->platform ?: 'Unknown Platform';
        
        return $info;
    }

    /**
     * Get location information from IP address
     * This is a basic implementation - you can integrate with GeoIP services
     */
    private function getLocationFromIP($ipAddress)
    {
        // Basic location detection - you can integrate with services like:
        // - MaxMind GeoIP2
        // - IP2Location
        // - ipapi.co
        // - ip-api.com
        
        // For now, just return the IP address
        if ($ipAddress === '127.0.0.1' || $ipAddress === '::1') {
            return 'Local Development';
        }
        
        // You can add GeoIP integration here
        return "IP: {$ipAddress}";
    }
}

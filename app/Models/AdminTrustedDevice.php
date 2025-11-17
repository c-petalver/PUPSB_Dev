<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Str;
use Carbon\Carbon;

class AdminTrustedDevice extends Model
{
    use HasFactory;

    protected $table = 'admin_trusted_devices';
    protected $primaryKey = 'id';

    protected $fillable = [
        'admin_id',
        'device_fingerprint',
        'device_name',
        'browser',
        'platform',
        'ip_address',
        'user_agent',
        'is_trusted',
        'verification_token',
        'verified_at',
        'last_used_at',
        'expires_at',
    ];

    protected $casts = [
        'is_trusted' => 'boolean',
        'verified_at' => 'datetime',
        'last_used_at' => 'datetime',
        'expires_at' => 'datetime',
        'created_at' => 'datetime',
        'updated_at' => 'datetime',
    ];

    /**
     * Get the admin that owns this device
     */
    public function admin()
    {
        return $this->belongsTo(Admin::class, 'admin_id', 'admin_id');
    }

    /**
     * Check if the device is currently trusted and not expired
     */
    public function isTrusted()
    {
        return $this->is_trusted && 
               $this->verified_at !== null && 
               ($this->expires_at === null || $this->expires_at->isFuture());
    }

    /**
     * Generate a unique verification token
     */
    public static function generateVerificationToken()
    {
        return Str::random(64);
    }

    /**
     * Create or update a device record
     */
    public static function createOrUpdateDevice($adminId, $deviceFingerprint, $browser = null, $platform = null, $ipAddress = null, $userAgent = null, $deviceData = [])
    {
        // Build the device data array
        $data = array_merge([
            'verification_token' => self::generateVerificationToken(),
            'last_used_at' => now(),
            'expires_at' => now()->addDays(30), // Trust device for 30 days
        ], $deviceData);

        // Add individual parameters if provided
        if ($browser !== null) {
            $data['browser'] = $browser;
        }
        if ($platform !== null) {
            $data['platform'] = $platform;
        }
        if ($ipAddress !== null) {
            $data['ip_address'] = $ipAddress;
        }
        if ($userAgent !== null) {
            $data['user_agent'] = $userAgent;
        }

        return self::updateOrCreate(
            [
                'admin_id' => $adminId,
                'device_fingerprint' => $deviceFingerprint,
            ],
            $data
        );
    }

    /**
     * Trust this device
     */
    public function trustDevice()
    {
        $this->update([
            'is_trusted' => true,
            'verified_at' => now(),
            'verification_token' => null,
        ]);
    }

    /**
     * Revoke trust for this device
     */
    public function revokeTrust()
    {
        $this->update([
            'is_trusted' => false,
            'verified_at' => null,
            'expires_at' => now(),
        ]);
    }

    /**
     * Update last used timestamp
     */
    public function updateLastUsed()
    {
        $this->update(['last_used_at' => now()]);
    }

    /**
     * Scope to get only trusted devices
     */
    public function scopeTrusted($query)
    {
        return $query->where('is_trusted', true)
                    ->where(function($q) {
                        $q->whereNull('expires_at')
                          ->orWhere('expires_at', '>', now());
                    });
    }

    /**
     * Scope to get devices for a specific admin
     */
    public function scopeForAdmin($query, $adminId)
    {
        return $query->where('admin_id', $adminId);
    }

    /**
     * Get formatted device information
     */
    public function getDeviceInfoAttribute()
    {
        $info = [];
        
        if ($this->browser) {
            $info[] = $this->browser;
        }
        
        if ($this->platform) {
            $info[] = $this->platform;
        }
        
        if ($this->device_name) {
            $info[] = $this->device_name;
        }
        
        return implode(' on ', $info) ?: 'Unknown Device';
    }

    /**
     * Get location info from IP (basic implementation)
     */
    public function getLocationAttribute()
    {
        // You can integrate with a GeoIP service here
        return $this->ip_address ? "IP: {$this->ip_address}" : 'Unknown Location';
    }
}

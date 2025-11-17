<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class DeviceVerificationLog extends Model
{
    use HasFactory;

    protected $table = 'device_verification_logs';
    protected $primaryKey = 'id';

    public $timestamps = false; // We only use created_at

    protected $fillable = [
        'admin_id',
        'device_fingerprint',
        'ip_address',
        'user_agent',
        'verification_token',
        'action',
        'status',
        'metadata',
    ];

    protected $casts = [
        'metadata' => 'array',
        'created_at' => 'datetime',
    ];

    /**
     * Get the admin that owns this log
     */
    public function admin()
    {
        return $this->belongsTo(Admin::class, 'admin_id', 'admin_id');
    }

    /**
     * Log a device verification event
     */
    public static function logEvent($adminId, $deviceFingerprint, $action, $status = 'pending', $metadata = [], $token = null, $ipAddress = null, $userAgent = null)
    {
        return self::create([
            'admin_id' => $adminId,
            'device_fingerprint' => $deviceFingerprint,
            'ip_address' => $ipAddress,
            'user_agent' => $userAgent,
            'verification_token' => $token,
            'action' => $action,
            'status' => $status,
            'metadata' => $metadata,
            'created_at' => now(),
        ]);
    }

    /**
     * Scope to get logs for a specific admin
     */
    public function scopeForAdmin($query, $adminId)
    {
        return $query->where('admin_id', $adminId);
    }

    /**
     * Scope to get logs for a specific device
     */
    public function scopeForDevice($query, $deviceFingerprint)
    {
        return $query->where('device_fingerprint', $deviceFingerprint);
    }

    /**
     * Scope to get logs by action
     */
    public function scopeByAction($query, $action)
    {
        return $query->where('action', $action);
    }

    /**
     * Scope to get logs by status
     */
    public function scopeByStatus($query, $status)
    {
        return $query->where('status', $status);
    }
}

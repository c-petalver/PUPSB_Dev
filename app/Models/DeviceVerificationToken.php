<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Str;
use Carbon\Carbon;

class DeviceVerificationToken extends Model
{
    use HasFactory;

    protected $table = 'device_verification_tokens';
    protected $primaryKey = 'id';

    public $timestamps = false; // We manage timestamps manually

    protected $fillable = [
        'admin_id',
        'device_fingerprint',
        'token',
        'ip_address',
        'user_agent',
        'expires_at',
        'used_at',
    ];

    protected $casts = [
        'expires_at' => 'datetime',
        'used_at' => 'datetime',
        'created_at' => 'datetime',
    ];

    /**
     * Get the admin that owns this token
     */
    public function admin()
    {
        return $this->belongsTo(Admin::class, 'admin_id', 'admin_id');
    }

    /**
     * Generate a new verification token
     */
    public static function generateToken()
    {
        return Str::random(64);
    }

    /**
     * Create a new verification token
     */
    public static function createToken($adminId, $deviceFingerprint, $ipAddress = null, $userAgent = null, $expiresInMinutes = 60)
    {
        // Clean up old tokens for this admin/device combination
        self::where('admin_id', $adminId)
            ->where('device_fingerprint', $deviceFingerprint)
            ->delete();

        return self::create([
            'admin_id' => $adminId,
            'device_fingerprint' => $deviceFingerprint,
            'token' => self::generateToken(),
            'ip_address' => $ipAddress,
            'user_agent' => $userAgent,
            'expires_at' => now()->addMinutes($expiresInMinutes),
            'created_at' => now(),
        ]);
    }

    /**
     * Check if the token is valid and not expired
     */
    public function isValid()
    {
        return $this->used_at === null && $this->expires_at->isFuture();
    }

    /**
     * Mark the token as used
     */
    public function markAsUsed()
    {
        $this->update(['used_at' => now()]);
    }

    /**
     * Find a valid token by token string
     */
    public static function findValidToken($tokenString)
    {
        return self::where('token', $tokenString)
                   ->whereNull('used_at')
                   ->where('expires_at', '>', now())
                   ->first();
    }

    /**
     * Scope to get valid tokens
     */
    public function scopeValid($query)
    {
        return $query->whereNull('used_at')
                    ->where('expires_at', '>', now());
    }

    /**
     * Scope to get expired tokens
     */
    public function scopeExpired($query)
    {
        return $query->where('expires_at', '<=', now());
    }

    /**
     * Clean up expired tokens
     */
    public static function cleanupExpired()
    {
        return self::expired()->delete();
    }
}

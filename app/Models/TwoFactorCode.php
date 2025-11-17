<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Carbon\Carbon;

class TwoFactorCode extends Model
{
    use HasFactory;

    protected $fillable = [
        'admin_id',
        'code',
        'expires_at',
        'verified_at',
        'ip_address',
        'user_agent'
    ];

    protected $casts = [
        'expires_at' => 'datetime',
        'verified_at' => 'datetime',
    ];

    /**
     * Generate a new 6-digit verification code
     */
    public static function generateCode(): string
    {
        return str_pad(random_int(100000, 999999), 6, '0', STR_PAD_LEFT);
    }

    /**
     * Create a new verification code for an admin
     */
    public static function createForAdmin($adminId, $request = null): self
    {
        // Delete any existing unexpired codes for this admin
        self::where('admin_id', $adminId)
            ->where('expires_at', '>', now())
            ->where('verified_at', null)
            ->delete();

        return self::create([
            'admin_id' => $adminId,
            'code' => self::generateCode(),
            'expires_at' => now()->addMinutes(6), // Code expires in 6 minutes
            'ip_address' => $request ? $request->ip() : null,
            'user_agent' => $request ? $request->userAgent() : null,
        ]);
    }

    /**
     * Verify a code for an admin
     */
    public static function verifyCode($adminId, $code): bool
    {
        $twoFactorCode = self::where('admin_id', $adminId)
            ->where('code', $code)
            ->where('expires_at', '>', now())
            ->whereNull('verified_at')
            ->first();

        if ($twoFactorCode) {
            $twoFactorCode->update(['verified_at' => now()]);
            return true;
        }

        return false;
    }

    /**
     * Check if admin has pending verification
     */
    public static function hasPendingVerification($adminId): bool
    {
        return self::where('admin_id', $adminId)
            ->where('expires_at', '>', now())
            ->whereNull('verified_at')
            ->exists();
    }

    /**
     * Get the latest code for an admin
     */
    public static function getLatestForAdmin($adminId)
    {
        return self::where('admin_id', $adminId)
            ->where('expires_at', '>', now())
            ->whereNull('verified_at')
            ->latest()
            ->first();
    }

    /**
     * Clean up expired codes
     */
    public static function cleanupExpired(): int
    {
        return self::where('expires_at', '<', now())->delete();
    }

    /**
     * Relationship with Admin
     */
    public function admin()
    {
        return $this->belongsTo(Admin::class);
    }

    /**
     * Check if code is expired
     */
    public function isExpired(): bool
    {
        return $this->expires_at < now();
    }

    /**
     * Check if code is verified
     */
    public function isVerified(): bool
    {
        return !is_null($this->verified_at);
    }

    /**
     * Get minutes until expiration
     */
    public function getMinutesUntilExpiration(): int
    {
        if ($this->isExpired()) {
            return 0;
        }

        return now()->diffInMinutes($this->expires_at);
    }
}

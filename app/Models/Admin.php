<?php
namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;
use Illuminate\Support\Str;

class Admin extends Authenticatable
{
    use HasFactory, Notifiable;

    protected $table = 'admin';
    protected $primaryKey = 'admin_id';

    protected $fillable = [
        'username',
        'email',
        'password',
        'first_name',
        'middle_name',
        'last_name',
        'campus_id',
        'two_factor_enabled',
        'two_factor_backup_codes',
        // Enhanced Security Fields
        'device_verification_enabled',
        'trusted_devices_limit',
        'risk_tolerance',
        'auto_trust_threshold',
        'security_notifications',
        'suspicious_activity_alerts',
        'geographic_restrictions',
        'allowed_hours',
        'require_2fa_new_device',
    ];

    protected $hidden = [
        'password',
        'remember_token',
        'two_factor_backup_codes',
    ];

    protected $casts = [
        'two_factor_enabled' => 'boolean',
        'two_factor_backup_codes' => 'array',
        // Enhanced Security Field Casts
        'device_verification_enabled' => 'boolean',
        'security_notifications' => 'boolean',
        'suspicious_activity_alerts' => 'boolean',
        'require_2fa_new_device' => 'boolean',
        'geographic_restrictions' => 'array',
        'allowed_hours' => 'array',
        'auto_trust_threshold' => 'decimal:2',
    ];

    public function getNameAttribute()
    {
        return $this->username;
    }

    public function roles()
    {
        return $this->belongsToMany(
            \App\Models\rolesModel::class,
            'user_roles',
            'admin_id',
            'role_id'
        );
    }

    public function hasPermission($permission)
    {
        $this->loadMissing('roles.permissions');

        // Grant all permissions if user is SuperAdmin
        foreach ($this->roles as $role) {
            if (strtolower($role->role_type) === 'superadmin') {
                return true;
            }
        }

        foreach ($this->roles as $role) {
            if ($role->permissions
                     ->pluck('name')
                     ->contains($permission)) {
                return true;
            }
        }
        return false;
    }

    public function schoolYear()
    {
        return $this->belongsTo(\App\Models\SchoolYear::class, 'school_year_id', 'school_year_id');
    }

    public function campus()
    {
        return $this->belongsTo(\App\Models\Campus::class, 'campus_id', 'campus_id');
    }

    /**
     * Two-Factor Authentication relationship
     */
    public function twoFactorCodes()
    {
        return $this->hasMany(TwoFactorCode::class, 'admin_id', 'admin_id');
    }

    /**
     * Check if 2FA is enabled for this admin
     */
    public function hasTwoFactorEnabled(): bool
    {
        return $this->two_factor_enabled ?? true; // Default to true for security
    }

    /**
     * Enable Two-Factor Authentication
     */
    public function enableTwoFactor()
    {
        $this->update(['two_factor_enabled' => true]);
    }

    /**
     * Disable Two-Factor Authentication
     */
    public function disableTwoFactor()
    {
        $this->update(['two_factor_enabled' => false]);
        // Clean up any pending codes
        $this->twoFactorCodes()->delete();
    }

    /**
     * Generate backup codes for account recovery
     */
    public function generateBackupCodes(): array
    {
        $codes = [];
        for ($i = 0; $i < 8; $i++) {
            $codes[] = strtoupper(Str::random(8));
        }
        
        $this->update(['two_factor_backup_codes' => $codes]);
        return $codes;
    }

    /**
     * Use a backup code
     */
    public function useBackupCode(string $code): bool
    {
        $codes = $this->two_factor_backup_codes ?? [];
        $code = strtoupper($code);
        
        if (in_array($code, $codes)) {
            // Remove the used code
            $codes = array_filter($codes, fn($c) => $c !== $code);
            $this->update(['two_factor_backup_codes' => array_values($codes)]);
            return true;
        }
        
        return false;
    }

    /**
     * Get the trusted devices for this admin
     */
    public function trustedDevices()
    {
        return $this->hasMany(\App\Models\AdminTrustedDevice::class, 'admin_id', 'admin_id');
    }

    /**
     * Get the device verification logs for this admin
     */
    public function deviceVerificationLogs()
    {
        return $this->hasMany(\App\Models\DeviceVerificationLog::class, 'admin_id', 'admin_id');
    }

    /**
     * Get the device verification tokens for this admin
     */
    public function deviceVerificationTokens()
    {
        return $this->hasMany(\App\Models\DeviceVerificationToken::class, 'admin_id', 'admin_id');
    }

    /**
     * Check if device verification is enabled for this admin
     */
    public function hasDeviceVerificationEnabled()
    {
        // You can add a database column 'device_verification_enabled' to control this per user
        // For now, it's enabled for all users
        return true;
    }

    // If you use remember_token, add this to your migration and database:
    // protected $rememberTokenName = 'remember_token';

    // If you do NOT want to use remember_token, add this to your model:
    public function setRememberToken($value) { /* do nothing */ }
    public function getRememberToken() { return null; }
    public function getRememberTokenName() { return 'remember_token'; }
}
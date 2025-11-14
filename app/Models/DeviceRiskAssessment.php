<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class DeviceRiskAssessment extends Model
{
    use HasFactory;

    protected $table = 'device_risk_assessments';

    protected $fillable = [
        'admin_id',
        'device_fingerprint',
        'ip_address',
        'assessment_type',
        'risk_factors',
        'risk_score',
        'risk_level',
        'action_taken',
        'assessment_details',
    ];

    protected $casts = [
        'risk_factors' => 'array',
        'assessment_details' => 'array',
        'risk_score' => 'decimal:2',
        'created_at' => 'datetime',
    ];

    /**
     * Get the admin that owns this assessment
     */
    public function admin()
    {
        return $this->belongsTo(Admin::class, 'admin_id', 'admin_id');
    }

    /**
     * Get the device associated with this assessment
     */
    public function device()
    {
        return $this->belongsTo(AdminTrustedDevice::class, 'device_fingerprint', 'device_fingerprint')
                    ->where('admin_id', $this->admin_id);
    }

    /**
     * Create a new risk assessment
     */
    public static function createAssessment($adminId, $deviceFingerprint, $assessmentType, $riskFactors, $riskScore, $actionTaken = 'none', $assessmentDetails = [])
    {
        $riskLevel = self::calculateRiskLevel($riskScore);
        
        return self::create([
            'admin_id' => $adminId,
            'device_fingerprint' => $deviceFingerprint,
            'ip_address' => request()->ip(),
            'assessment_type' => $assessmentType,
            'risk_factors' => $riskFactors,
            'risk_score' => $riskScore,
            'risk_level' => $riskLevel,
            'action_taken' => $actionTaken,
            'assessment_details' => $assessmentDetails,
        ]);
    }

    /**
     * Calculate risk level based on score
     */
    public static function calculateRiskLevel($score)
    {
        if ($score >= 80) return 'CRITICAL';
        if ($score >= 60) return 'HIGH';
        if ($score >= 40) return 'MEDIUM';
        return 'LOW';
    }

    /**
     * Get latest assessment for device
     */
    public static function getLatestForDevice($adminId, $deviceFingerprint)
    {
        return self::where('admin_id', $adminId)
                   ->where('device_fingerprint', $deviceFingerprint)
                   ->orderBy('created_at', 'desc')
                   ->first();
    }

    /**
     * Get high-risk assessments
     */
    public function scopeHighRisk($query)
    {
        return $query->whereIn('risk_level', ['HIGH', 'CRITICAL']);
    }

    /**
     * Get assessments requiring action
     */
    public function scopeRequiringAction($query)
    {
        return $query->where('action_taken', 'none')
                     ->whereIn('risk_level', ['HIGH', 'CRITICAL']);
    }
}

<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Facades\Log;

class BackupAuthenticationMethod extends Model
{
    use HasFactory;

    protected $table = 'backup_authentication_methods';

    protected $fillable = [
        'admin_id',
        'method_type',
        'method_data',
        'is_active',
        'last_used_at',
        'usage_count',
        'expires_at',
    ];

    protected $casts = [
        'method_data' => 'array',
        'is_active' => 'boolean',
        'last_used_at' => 'datetime',
        'expires_at' => 'datetime',
        'created_at' => 'datetime',
        'updated_at' => 'datetime',
    ];

    /**
     * Get the admin that owns this backup method
     */
    public function admin()
    {
        return $this->belongsTo(Admin::class, 'admin_id', 'admin_id');
    }

    /**
     * Generate backup codes for an admin
     */
    public static function generateBackupCodes($adminId, $codeCount = 10)
    {
        $codes = [];
        for ($i = 0; $i < $codeCount; $i++) {
            $codes[] = [
                'code' => strtoupper(substr(str_shuffle('ABCDEFGHIJKLMNOPQRSTUVWXYZ0123456789'), 0, 8)),
                'used' => false,
                'used_at' => null,
            ];
        }

        // Remove existing backup codes
        self::where('admin_id', $adminId)
            ->where('method_type', 'backup_codes')
            ->delete();

        return self::create([
            'admin_id' => $adminId,
            'method_type' => 'backup_codes',
            'method_data' => [
                'codes' => $codes,
                'generated_at' => now()->toISOString(),
            ],
            'is_active' => true,
            'expires_at' => now()->addMonths(6), // Backup codes expire in 6 months
        ]);
    }

    /**
     * Use a backup code
     */
    public function useBackupCode($code)
    {
        if (!$this->is_active || $this->method_type !== 'backup_codes') {
            return false;
        }

        $methodData = $this->method_data;
        $codes = $methodData['codes'] ?? [];

        foreach ($codes as $index => $codeData) {
            if ($codeData['code'] === strtoupper($code) && !$codeData['used']) {
                // Mark code as used
                $codes[$index]['used'] = true;
                $codes[$index]['used_at'] = now()->toISOString();

                // Update the method data
                $methodData['codes'] = $codes;
                $this->update([
                    'method_data' => $methodData,
                    'last_used_at' => now(),
                    'usage_count' => $this->usage_count + 1,
                ]);

                // Log the usage
                SecurityEvent::logEvent(
                    $this->admin_id,
                    'backup_code_used',
                    'INFO',
                    ['backup_code_used' => substr($code, 0, 2) . '****'],
                    null,
                    'backup_authentication'
                );

                return true;
            }
        }

        return false;
    }

    /**
     * Get remaining backup codes count
     */
    public function getRemainingCodesCount()
    {
        if ($this->method_type !== 'backup_codes') {
            return 0;
        }

        $codes = $this->method_data['codes'] ?? [];
        return count(array_filter($codes, function ($code) {
            return !$code['used'];
        }));
    }

    /**
     * Setup trusted contact method
     */
    public static function setupTrustedContact($adminId, $contactEmail, $contactPhone = null)
    {
        // Remove existing trusted contact
        self::where('admin_id', $adminId)
            ->where('method_type', 'trusted_contact')
            ->delete();

        return self::create([
            'admin_id' => $adminId,
            'method_type' => 'trusted_contact',
            'method_data' => [
                'email' => $contactEmail,
                'phone' => $contactPhone,
                'verification_code' => null,
                'setup_at' => now()->toISOString(),
            ],
            'is_active' => true,
        ]);
    }

    /**
     * Send trusted contact verification
     */
    public function sendTrustedContactVerification()
    {
        if ($this->method_type !== 'trusted_contact' || !$this->is_active) {
            return false;
        }

        $verificationCode = str_pad(random_int(0, 999999), 6, '0', STR_PAD_LEFT);
        
        $methodData = $this->method_data;
        $methodData['verification_code'] = $verificationCode;
        $methodData['code_sent_at'] = now()->toISOString();
        $methodData['code_expires_at'] = now()->addMinutes(30)->toISOString();

        $this->update(['method_data' => $methodData]);

        // Send email to trusted contact
        try {
            Mail::raw(
                "Hello,\n\n" .
                "A StatsBulletin admin is attempting to regain access to their account using you as a trusted contact.\n\n" .
                "Verification Code: {$verificationCode}\n\n" .
                "This code expires in 30 minutes.\n\n" .
                "If you did not expect this request, please ignore this email.\n\n" .
                "StatsBulletin Security Team",
                function ($message) use ($methodData) {
                    $message->to($methodData['email'])
                           ->subject('Account Recovery Verification - StatsBulletin');
                }
            );

            return true;
        } catch (\Exception $e) {
            Log::error('Failed to send trusted contact verification', [
                'admin_id' => $this->admin_id,
                'error' => $e->getMessage(),
            ]);
            return false;
        }
    }

    /**
     * Verify trusted contact code
     */
    public function verifyTrustedContactCode($code)
    {
        if ($this->method_type !== 'trusted_contact' || !$this->is_active) {
            return false;
        }

        $methodData = $this->method_data;
        $storedCode = $methodData['verification_code'] ?? null;
        $expiresAt = $methodData['code_expires_at'] ?? null;

        if (!$storedCode || !$expiresAt) {
            return false;
        }

        if (now()->isAfter($expiresAt)) {
            return false; // Code expired
        }

        if ($code === $storedCode) {
            // Clear the verification code
            $methodData['verification_code'] = null;
            $methodData['last_verified_at'] = now()->toISOString();

            $this->update([
                'method_data' => $methodData,
                'last_used_at' => now(),
                'usage_count' => $this->usage_count + 1,
            ]);

            // Log the usage
            SecurityEvent::logEvent(
                $this->admin_id,
                'trusted_contact_verified',
                'INFO',
                ['trusted_contact_email' => $methodData['email']],
                null,
                'backup_authentication'
            );

            return true;
        }

        return false;
    }

    /**
     * Setup security questions
     */
    public static function setupSecurityQuestions($adminId, $questions)
    {
        // Remove existing security questions
        self::where('admin_id', $adminId)
            ->where('method_type', 'security_questions')
            ->delete();

        // Hash the answers
        $hashedQuestions = array_map(function ($question) {
            return [
                'question' => $question['question'],
                'answer_hash' => hash('sha256', strtolower(trim($question['answer']))),
            ];
        }, $questions);

        return self::create([
            'admin_id' => $adminId,
            'method_type' => 'security_questions',
            'method_data' => [
                'questions' => $hashedQuestions,
                'setup_at' => now()->toISOString(),
            ],
            'is_active' => true,
        ]);
    }

    /**
     * Verify security questions
     */
    public function verifySecurityQuestions($answers)
    {
        if ($this->method_type !== 'security_questions' || !$this->is_active) {
            return false;
        }

        $questions = $this->method_data['questions'] ?? [];
        $correctAnswers = 0;

        foreach ($answers as $index => $answer) {
            if (isset($questions[$index])) {
                $answerHash = hash('sha256', strtolower(trim($answer)));
                if ($answerHash === $questions[$index]['answer_hash']) {
                    $correctAnswers++;
                }
            }
        }

        // Require all answers to be correct
        if ($correctAnswers === count($questions)) {
            $this->update([
                'last_used_at' => now(),
                'usage_count' => $this->usage_count + 1,
            ]);

            // Log the usage
            SecurityEvent::logEvent(
                $this->admin_id,
                'security_questions_verified',
                'INFO',
                ['questions_answered' => count($questions)],
                null,
                'backup_authentication'
            );

            return true;
        }

        return false;
    }

    /**
     * Get active backup methods for admin
     */
    public static function getActiveMethodsForAdmin($adminId)
    {
        return self::where('admin_id', $adminId)
                   ->where('is_active', true)
                   ->where(function ($query) {
                       $query->whereNull('expires_at')
                             ->orWhere('expires_at', '>', now());
                   })
                   ->get();
    }

    /**
     * Check if backup method is available
     */
    public function isAvailable()
    {
        if (!$this->is_active) {
            return false;
        }

        if ($this->expires_at && now()->isAfter($this->expires_at)) {
            return false;
        }

        // Special checks for specific method types
        if ($this->method_type === 'backup_codes') {
            return $this->getRemainingCodesCount() > 0;
        }

        return true;
    }

    /**
     * Deactivate method
     */
    public function deactivate()
    {
        $this->update(['is_active' => false]);
        
        SecurityEvent::logEvent(
            $this->admin_id,
            'backup_method_deactivated',
            'INFO',
            ['method_type' => $this->method_type],
            null,
            'backup_authentication'
        );
    }

    /**
     * Get method summary for display
     */
    public function getSummaryAttribute()
    {
        switch ($this->method_type) {
            case 'backup_codes':
                $remaining = $this->getRemainingCodesCount();
                return "Backup Codes ({$remaining} remaining)";
                
            case 'trusted_contact':
                $email = $this->method_data['email'] ?? 'Unknown';
                return "Trusted Contact ({$email})";
                
            case 'security_questions':
                $count = count($this->method_data['questions'] ?? []);
                return "Security Questions ({$count} questions)";
                
            case 'hardware_key':
                $name = $this->method_data['key_name'] ?? 'Unknown';
                return "Hardware Key ({$name})";
                
            default:
                return ucwords(str_replace('_', ' ', $this->method_type));
        }
    }
}

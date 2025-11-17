<?php

namespace App\Mail;

use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Mail\Mailable;
use Illuminate\Queue\SerializesModels;
use App\Models\Admin;

class SecurityAlertMail extends Mailable
{
    use Queueable, SerializesModels;

    public $admin;
    public $alertType;
    public $alertData;
    public $severity;

    /**
     * Create a new message instance.
     */
    public function __construct(Admin $admin, $alertType, $alertData, $severity = 'MEDIUM')
    {
        $this->admin = $admin;
        $this->alertType = $alertType;
        $this->alertData = $alertData;
        $this->severity = $severity;
    }

    /**
     * Build the message.
     */
    public function build()
    {
        $subject = $this->getSubjectForAlert($this->alertType);
        
        return $this->view('emails.security-alert')
                    ->subject($subject . ' - StatsBulletin')
                    ->with([
                        'admin' => $this->admin,
                        'alertType' => $this->alertType,
                        'alertData' => $this->alertData,
                        'severity' => $this->severity,
                        'timestamp' => now()->format('F j, Y \a\t g:i:s A T'),
                    ]);
    }

    /**
     * Get appropriate subject for alert type
     */
    private function getSubjectForAlert($alertType)
    {
        $subjects = [
            'high_risk_login' => 'High-Risk Login Detected',
            'impossible_travel' => 'Impossible Travel Pattern Detected',
            'new_device_added' => 'New Device Added to Account',
            'security_violation' => 'Security Violation Detected',
            'suspicious_activity' => 'Suspicious Activity Detected',
            'device_blocked' => 'Device Access Blocked',
            'anomaly_detected' => 'Anomaly Detected in Account Activity',
        ];

        return $subjects[$alertType] ?? 'Security Alert';
    }
}

<?php

namespace App\Mail;

use Illuminate\Bus\Queueable;
use Illuminate\Mail\Mailable;
use Illuminate\Queue\SerializesModels;
use App\Models\TwoFactorCode;
use App\Models\Admin;

class TwoFactorCodeMail extends Mailable
{
    use Queueable, SerializesModels;

    public $admin;
    public $twoFactorCode;
    public $ipAddress;
    public $userAgent;

    /**
     * Create a new message instance.
     */
    public function __construct(Admin $admin, TwoFactorCode $twoFactorCode, $ipAddress = null, $userAgent = null)
    {
        $this->admin = $admin;
        $this->twoFactorCode = $twoFactorCode;
        $this->ipAddress = $ipAddress;
        $this->userAgent = $userAgent;
    }

    /**
     * Build the message.
     */
    public function build()
    {
        return $this->subject('Two-Factor Authentication Code - ' . config('app.name'))
                    ->view('emails.two-factor-code')
                    ->with([
                        'admin' => $this->admin,
                        'code' => $this->twoFactorCode->code,
                        'expiresIn' => $this->twoFactorCode->getMinutesUntilExpiration(),
                        'ipAddress' => $this->ipAddress,
                        'userAgent' => $this->userAgent,
                        'timestamp' => now()->format('F j, Y \a\t g:i A T'),
                    ]);
    }
}

<?php

namespace App\Mail;

use Illuminate\Bus\Queueable;
use Illuminate\Mail\Mailable;
use Illuminate\Queue\SerializesModels;

class AdminAddedNotification extends Mailable
{
    use Queueable, SerializesModels;

    public $admin;
    public $role;

    public function __construct($admin, $role)
    {
        $this->admin = $admin;
        $this->role = $role;
    }

    public function build()
    {
        return $this->subject('You have been added as an Admin')
            ->view('emails.admin_added');
    }
}

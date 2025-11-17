<?php

namespace App\Mail;

use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Mail\Mailable;
use Illuminate\Queue\SerializesModels;

class DynamicEmail extends Mailable
{
    use Queueable, SerializesModels;

    public $data;

    /**
     * Create a new message instance.
     */
    public function __construct($data)
    {
        $this->data =  $data;
    }

    /**
     * Build the message.
     */
    public function build()
    {
        return $this->subject('PUP Accomplishment Report Notification')
            ->view('dynamic')
            ->with('data', $this->data);
    }

    
}



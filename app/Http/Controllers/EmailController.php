<?php

namespace App\Http\Controllers;

use App\Mail\DynamicEmail;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Mail;

class EmailController extends Controller
{
    public function showEmailForm()
    {
        return view('email-form'); // Points to resources/views/email-form.blade.php
    }

    public function sendEmail(Request $request)
    {
        $request->validate([
            'emails' => 'required|array|min:1',
            'emails.*' => 'email',
            'message' => 'required',
        ]);

        $recipients = $request->input('emails');
        $emailData = ['message' => $request->input('message')];

        foreach ($recipients as $email) {
            Mail::to($email)->send(new DynamicEmail($emailData));
        }

        return back()->with('success', 'Emails sent successfully!');
    }
}

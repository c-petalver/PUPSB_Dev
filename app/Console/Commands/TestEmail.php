<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use Illuminate\Support\Facades\Mail;

class TestEmail extends Command
{
    protected $signature = 'test:email {recipient}';
    protected $description = 'Test email functionality';

    public function handle()
    {
        $recipient = $this->argument('recipient');
        
        try {
            Mail::raw('This is a test email from your Laravel app on Hostinger!', function($message) use ($recipient) {
                $message->to($recipient)
                       ->subject('Test Email - Laravel on Hostinger');
            });
            
            $this->info('✅ Email sent successfully to: ' . $recipient);
        } catch (\Exception $e) {
            $this->error('❌ Email failed: ' . $e->getMessage());
        }
    }
}

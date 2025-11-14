<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use Illuminate\Support\Facades\DB;

class CleanupPasswordResets extends Command
{
    /**
     * The name and signature of the console command.
     */
    protected $signature = 'auth:cleanup-password-resets {--minutes=15 : Minutes after which tokens expire}';

    /**
     * The console command description.
     */
    protected $description = 'Clean up expired password reset tokens';

    /**
     * Execute the console command.
     */
    public function handle()
    {
        $minutes = $this->option('minutes');
        
        $deleted = DB::table('password_resets')
            ->where('created_at', '<', now()->subMinutes($minutes))
            ->delete();

        if ($deleted > 0) {
            $this->info("Cleaned up {$deleted} expired password reset tokens.");
        } else {
            $this->info('No expired password reset tokens found.');
        }

        return 0;
    }
}

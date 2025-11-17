<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use App\Models\TwoFactorCode;

class CleanupTwoFactorCodes extends Command
{
    /**
     * The name and signature of the console command.
     */
    protected $signature = 'twofactor:cleanup';

    /**
     * The console command description.
     */
    protected $description = 'Clean up expired two-factor authentication codes';

    /**
     * Execute the console command.
     */
    public function handle()
    {
        $deletedCount = TwoFactorCode::cleanupExpired();
        
        $this->info("Cleaned up {$deletedCount} expired two-factor authentication codes.");
        
        return 0;
    }
}

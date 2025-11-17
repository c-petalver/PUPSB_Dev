<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use App\Services\DeviceDetectionService;

class CleanupDeviceVerifications extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'device:cleanup';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'Clean up expired device verification tokens and old device records';

    /**
     * Execute the console command.
     */
    public function handle()
    {
        $this->info('Starting device verification cleanup...');

        try {
            DeviceDetectionService::cleanup();
            $this->info('Device verification cleanup completed successfully.');
        } catch (\Exception $e) {
            $this->error('Failed to cleanup device verifications: ' . $e->getMessage());
            return 1;
        }

        return 0;
    }
}

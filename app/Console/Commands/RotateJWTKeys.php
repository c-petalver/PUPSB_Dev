<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use App\Services\RSAKeyService;

class RotateJWTKeys extends Command
{
    protected $signature = 'jwt:rotate-keys 
                          {--force : Force rotation even if not due}
                          {--check : Only check if rotation is needed}';

    protected $description = 'Rotate RSA keys for JWT signing';

    private RSAKeyService $keyService;

    public function __construct(RSAKeyService $keyService)
    {
        parent::__construct();
        $this->keyService = $keyService;
    }

    public function handle(): int
    {
        try {
            $force = $this->option('force');
            $checkOnly = $this->option('check');

            $currentKeyId = $this->keyService->getCurrentKeyId();
            
            if (!$currentKeyId) {
                $this->warn('No current keys found. Use jwt:generate-keys to create initial keys.');
                return 1;
            }

            if ($checkOnly) {
                $needsRotation = $this->keyService->rotateKeysIfNeeded();
                if ($needsRotation) {
                    $this->info('Key rotation is needed.');
                    return 0;
                } else {
                    $this->info('Key rotation is not needed yet.');
                    return 0;
                }
            }

            $this->info("Current Key ID: {$currentKeyId}");

            if ($force) {
                $this->info('Forcing key rotation...');
                $rotated = $this->keyService->rotateKeys();
            } else {
                $this->info('Checking if key rotation is needed...');
                $rotated = $this->keyService->rotateKeysIfNeeded();
            }

            if ($rotated) {
                $newKeyId = $this->keyService->getCurrentKeyId();
                $this->info("Keys rotated successfully!");
                $this->info("New Key ID: {$newKeyId}");
                $this->info("Previous keys have been backed up.");
            } else {
                $this->info('Key rotation was not needed.');
            }

            return 0;
        } catch (\Exception $e) {
            $this->error("Key rotation failed: " . $e->getMessage());
            return 1;
        }
    }
}
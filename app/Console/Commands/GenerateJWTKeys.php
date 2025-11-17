<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use App\Services\RSAKeyService;
use Exception;

class GenerateJWTKeys extends Command
{
    protected $signature = 'jwt:generate-keys 
                          {--size=2048 : RSA key size in bits}
                          {--force : Force regeneration even if keys exist}';

    protected $description = 'Generate RSA key pair for JWT signing';

    private RSAKeyService $keyService;

    public function __construct(RSAKeyService $keyService)
    {
        parent::__construct();
        $this->keyService = $keyService;
    }

    public function handle(): int
    {
        try {
            $keySize = (int) $this->option('size');
            $force = $this->option('force');

            // Check if keys already exist
            if (!$force && $this->keyService->getCurrentKeyId()) {
                if (!$this->confirm('JWT keys already exist. Do you want to generate new ones?')) {
                    $this->info('Key generation cancelled.');
                    return 0;
                }
            }

            $this->info('Generating RSA key pair...');
            
            // Generate new key pair
            $keyPair = $this->keyService->generateKeyPair($keySize);
            
            // Save keys
            $keyId = $this->keyService->saveKeyPair($keyPair, !$force);
            
            $this->info("RSA key pair generated successfully!");
            $this->info("Key ID: {$keyId}");
            $this->info("Key Size: {$keySize} bits");
            $this->info("Algorithm: RS256");
            
            if (!$force) {
                $this->info("Previous keys have been backed up.");
            }

            return 0;
        } catch (Exception $e) {
            $this->error("Failed to generate keys: " . $e->getMessage());
            return 1;
        }
    }
}
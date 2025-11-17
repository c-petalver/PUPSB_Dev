<?php

namespace App\Services;

use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Facades\File;
use Carbon\Carbon;
use Exception;

class RSAKeyService
{
    private string $keyStoragePath;
    private string $privateKeyPath;
    private string $publicKeyPath;
    private int $keyRotationDays;

    public function __construct()
    {
        $this->keyStoragePath = storage_path('keys');
        $this->privateKeyPath = config('security.rsa.private_key_path');
        $this->publicKeyPath = config('security.rsa.public_key_path');
        $this->keyRotationDays = config('security.rsa.key_rotation_days', 30);
        
        $this->ensureKeyDirectoryExists();
    }

    /**
     * Generate new RSA key pair
     */
    public function generateKeyPair(int $keySize = 2048): array
    {
        $config = [
            "digest_alg" => "sha256",
            "private_key_bits" => $keySize,
            "private_key_type" => OPENSSL_KEYTYPE_RSA,
        ];

        $resource = openssl_pkey_new($config);
        
        if (!$resource) {
            throw new Exception('Failed to generate RSA key pair: ' . openssl_error_string());
        }

        // Extract private key
        if (!openssl_pkey_export($resource, $privateKey)) {
            throw new Exception('Failed to export private key: ' . openssl_error_string());
        }

        // Extract public key
        $publicKeyDetails = openssl_pkey_get_details($resource);
        if (!$publicKeyDetails) {
            throw new Exception('Failed to get public key details: ' . openssl_error_string());
        }
        
        $publicKey = $publicKeyDetails["key"];

        return [
            'private_key' => $privateKey,
            'public_key' => $publicKey,
            'key_id' => $this->generateKeyId(),
            'created_at' => now(),
        ];
    }

    /**
     * Save key pair to storage
     */
    public function saveKeyPair(array $keyPair, bool $backup = true): string
    {
        $keyId = $keyPair['key_id'];
        
        // Backup existing keys if they exist
        if ($backup && $this->currentKeysExist()) {
            $this->backupCurrentKeys();
        }

        // Save new private key
        $privateKeyFile = $this->privateKeyPath;
        File::put($privateKeyFile, $keyPair['private_key']);
        chmod($privateKeyFile, 0600); // Read/write for owner only

        // Save new public key
        $publicKeyFile = $this->publicKeyPath;
        File::put($publicKeyFile, $keyPair['public_key']);
        chmod($publicKeyFile, 0644); // Read for all, write for owner

        // Save key metadata
        $metadata = [
            'key_id' => $keyId,
            'created_at' => $keyPair['created_at']->toISOString(),
            'algorithm' => 'RS256',
            'key_size' => $this->getKeySize($keyPair['private_key']),
        ];
        
        File::put($this->keyStoragePath . '/key-metadata.json', json_encode($metadata, JSON_PRETTY_PRINT));

        return $keyId;
    }

    /**
     * Load current key pair
     */
    public function loadCurrentKeyPair(): ?array
    {
        if (!$this->currentKeysExist()) {
            return null;
        }

        $privateKey = File::get($this->privateKeyPath);
        $publicKey = File::get($this->publicKeyPath);
        $metadata = $this->loadKeyMetadata();

        return [
            'private_key' => $privateKey,
            'public_key' => $publicKey,
            'key_id' => $metadata['key_id'] ?? null,
            'created_at' => isset($metadata['created_at']) ? Carbon::parse($metadata['created_at']) : null,
        ];
    }

    /**
     * Rotate keys if needed
     */
    public function rotateKeysIfNeeded(): bool
    {
        $metadata = $this->loadKeyMetadata();
        
        if (!$metadata || !isset($metadata['created_at'])) {
            // No existing keys or metadata, generate new ones
            return $this->rotateKeys();
        }

        $createdAt = Carbon::parse($metadata['created_at']);
        $daysSinceCreation = $createdAt->diffInDays(now());

        if ($daysSinceCreation >= $this->keyRotationDays) {
            return $this->rotateKeys();
        }

        return false; // No rotation needed
    }

    /**
     * Force key rotation
     */
    public function rotateKeys(): bool
    {
        try {
            $newKeyPair = $this->generateKeyPair();
            $this->saveKeyPair($newKeyPair, true);
            
            // Clean old backups
            $this->cleanOldBackups();
            
            return true;
        } catch (Exception $e) {
            throw new Exception("Key rotation failed: " . $e->getMessage());
        }
    }

    /**
     * Get public key for external verification
     */
    public function getPublicKey(): ?string
    {
        if (!File::exists($this->publicKeyPath)) {
            return null;
        }
        
        return File::get($this->publicKeyPath);
    }

    /**
     * Get current key ID
     */
    public function getCurrentKeyId(): ?string
    {
        $metadata = $this->loadKeyMetadata();
        return $metadata['key_id'] ?? null;
    }

    /**
     * List all available key IDs (current + backups)
     */
    public function getAvailableKeyIds(): array
    {
        $keyIds = [];
        
        // Current key
        $currentKeyId = $this->getCurrentKeyId();
        if ($currentKeyId) {
            $keyIds[] = $currentKeyId;
        }

        // Backup keys
        $backupDir = $this->keyStoragePath . '/backups';
        if (is_dir($backupDir)) {
            $backups = glob($backupDir . '/*/key-metadata.json');
            foreach ($backups as $backupMetadataFile) {
                $metadata = json_decode(File::get($backupMetadataFile), true);
                if (isset($metadata['key_id'])) {
                    $keyIds[] = $metadata['key_id'];
                }
            }
        }

        return array_unique($keyIds);
    }

    /**
     * Get public key by key ID
     */
    public function getPublicKeyById(string $keyId): ?string
    {
        // Check current key
        $currentKeyId = $this->getCurrentKeyId();
        if ($currentKeyId === $keyId) {
            return $this->getPublicKey();
        }

        // Check backup keys
        $backupDir = $this->keyStoragePath . '/backups';
        if (is_dir($backupDir)) {
            $backups = glob($backupDir . '/*');
            foreach ($backups as $backupPath) {
                $metadataFile = $backupPath . '/key-metadata.json';
                if (File::exists($metadataFile)) {
                    $metadata = json_decode(File::get($metadataFile), true);
                    if (isset($metadata['key_id']) && $metadata['key_id'] === $keyId) {
                        $publicKeyFile = $backupPath . '/jwt-public.pem';
                        if (File::exists($publicKeyFile)) {
                            return File::get($publicKeyFile);
                        }
                    }
                }
            }
        }

        return null;
    }

    /**
     * Revoke a key by marking it as revoked
     */
    public function revokeKey(string $keyId, string $reason = ''): bool
    {
        $revokedKeysFile = $this->keyStoragePath . '/revoked-keys.json';
        
        $revokedKeys = [];
        if (File::exists($revokedKeysFile)) {
            $revokedKeys = json_decode(File::get($revokedKeysFile), true) ?: [];
        }

        $revokedKeys[$keyId] = [
            'revoked_at' => now()->toISOString(),
            'reason' => $reason,
        ];

        File::put($revokedKeysFile, json_encode($revokedKeys, JSON_PRETTY_PRINT));

        return true;
    }

    /**
     * Check if a key is revoked
     */
    public function isKeyRevoked(string $keyId): bool
    {
        $revokedKeysFile = $this->keyStoragePath . '/revoked-keys.json';
        
        if (!File::exists($revokedKeysFile)) {
            return false;
        }

        $revokedKeys = json_decode(File::get($revokedKeysFile), true) ?: [];
        
        return array_key_exists($keyId, $revokedKeys);
    }

    /**
     * Private helper methods
     */
    private function ensureKeyDirectoryExists(): void
    {
        if (!is_dir($this->keyStoragePath)) {
            mkdir($this->keyStoragePath, 0755, true);
        }
    }

    private function currentKeysExist(): bool
    {
        return File::exists($this->privateKeyPath) && File::exists($this->publicKeyPath);
    }

    private function backupCurrentKeys(): void
    {
        if (!$this->currentKeysExist()) {
            return;
        }

        $backupDir = $this->keyStoragePath . '/backups/' . now()->format('Y-m-d_H-i-s');
        mkdir($backupDir, 0755, true);

        // Copy current keys to backup
        copy($this->privateKeyPath, $backupDir . '/jwt-private.pem');
        copy($this->publicKeyPath, $backupDir . '/jwt-public.pem');

        // Copy metadata if exists
        $metadataFile = $this->keyStoragePath . '/key-metadata.json';
        if (File::exists($metadataFile)) {
            copy($metadataFile, $backupDir . '/key-metadata.json');
        }
    }

    private function loadKeyMetadata(): ?array
    {
        $metadataFile = $this->keyStoragePath . '/key-metadata.json';
        
        if (!File::exists($metadataFile)) {
            return null;
        }

        return json_decode(File::get($metadataFile), true);
    }

    private function generateKeyId(): string
    {
        return 'key_' . bin2hex(random_bytes(16)) . '_' . time();
    }

    private function getKeySize(string $privateKey): int
    {
        $resource = openssl_pkey_get_private($privateKey);
        if (!$resource) {
            return 0;
        }

        $details = openssl_pkey_get_details($resource);
        return $details['bits'] ?? 0;
    }

    private function cleanOldBackups(): void
    {
        $backupDir = $this->keyStoragePath . '/backups';
        $maxBackups = config('security.rsa.backup_keys_count', 3);

        if (!is_dir($backupDir)) {
            return;
        }

        $backups = glob($backupDir . '/*');
        usort($backups, function($a, $b) {
            return filemtime($b) - filemtime($a); // Sort by modification time, newest first
        });

        // Remove excess backups
        $backupsToRemove = array_slice($backups, $maxBackups);
        foreach ($backupsToRemove as $backup) {
            if (is_dir($backup)) {
                $this->removeDirectory($backup);
            }
        }
    }

    private function removeDirectory(string $dir): void
    {
        $files = array_diff(scandir($dir), ['.', '..']);
        foreach ($files as $file) {
            $path = $dir . DIRECTORY_SEPARATOR . $file;
            is_dir($path) ? $this->removeDirectory($path) : unlink($path);
        }
        rmdir($dir);
    }
}
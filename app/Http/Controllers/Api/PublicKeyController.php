<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Services\RSAKeyService;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class PublicKeyController extends Controller
{
    private RSAKeyService $keyService;

    public function __construct(RSAKeyService $keyService)
    {
        $this->keyService = $keyService;
    }

    /**
     * Get current public key for JWT verification
     */
    public function getCurrentPublicKey(): JsonResponse
    {
        try {
            $publicKey = $this->keyService->getPublicKey();
            $keyId = $this->keyService->getCurrentKeyId();

            if (!$publicKey || !$keyId) {
                return response()->json([
                    'error' => 'No public key available'
                ], 404);
            }

            return response()->json([
                'key_id' => $keyId,
                'public_key' => $publicKey,
                'algorithm' => 'RS256',
                'use' => 'sig',
                'key_type' => 'RSA',
                'issued_at' => now()->toISOString()
            ]);
        } catch (\Exception $e) {
            return response()->json([
                'error' => 'Failed to retrieve public key',
                'message' => $e->getMessage()
            ], 500);
        }
    }

    /**
     * Get public key by key ID
     */
    public function getPublicKeyById(string $keyId): JsonResponse
    {
        try {
            // Check if key is revoked
            if ($this->keyService->isKeyRevoked($keyId)) {
                return response()->json([
                    'error' => 'Key has been revoked',
                    'key_id' => $keyId
                ], 410); // Gone
            }

            $publicKey = $this->keyService->getPublicKeyById($keyId);

            if (!$publicKey) {
                return response()->json([
                    'error' => 'Public key not found',
                    'key_id' => $keyId
                ], 404);
            }

            return response()->json([
                'key_id' => $keyId,
                'public_key' => $publicKey,
                'algorithm' => 'RS256',
                'use' => 'sig',
                'key_type' => 'RSA',
            ]);
        } catch (\Exception $e) {
            return response()->json([
                'error' => 'Failed to retrieve public key',
                'message' => $e->getMessage()
            ], 500);
        }
    }

    /**
     * Get JWK Set (JSON Web Key Set) for multiple key support
     */
    public function getJWKSet(): JsonResponse
    {
        try {
            $keyIds = $this->keyService->getAvailableKeyIds();
            $keys = [];

            foreach ($keyIds as $keyId) {
                // Skip revoked keys
                if ($this->keyService->isKeyRevoked($keyId)) {
                    continue;
                }

                $publicKey = $this->keyService->getPublicKeyById($keyId);
                if ($publicKey) {
                    $keys[] = [
                        'kid' => $keyId,
                        'kty' => 'RSA',
                        'use' => 'sig',
                        'alg' => 'RS256',
                        'n' => $this->extractModulus($publicKey),
                        'e' => $this->extractExponent($publicKey),
                    ];
                }
            }

            return response()->json([
                'keys' => $keys
            ], 200, [
                'Cache-Control' => 'public, max-age=3600', // Cache for 1 hour
                'Content-Type' => 'application/json'
            ]);
        } catch (\Exception $e) {
            return response()->json([
                'error' => 'Failed to generate JWK Set',
                'message' => $e->getMessage()
            ], 500);
        }
    }

    /**
     * Revoke a public key (admin only)
     */
    public function revokeKey(Request $request, string $keyId): JsonResponse
    {
        try {
            $request->validate([
                'reason' => 'nullable|string|max:255'
            ]);

            $reason = $request->input('reason', 'Revoked via API');

            $success = $this->keyService->revokeKey($keyId, $reason);

            if ($success) {
                return response()->json([
                    'message' => 'Key revoked successfully',
                    'key_id' => $keyId,
                    'revoked_at' => now()->toISOString()
                ]);
            } else {
                return response()->json([
                    'error' => 'Failed to revoke key'
                ], 500);
            }
        } catch (\Exception $e) {
            return response()->json([
                'error' => 'Failed to revoke key',
                'message' => $e->getMessage()
            ], 500);
        }
    }

    /**
     * List all available key IDs and their status
     */
    public function listKeys(): JsonResponse
    {
        try {
            $keyIds = $this->keyService->getAvailableKeyIds();
            $currentKeyId = $this->keyService->getCurrentKeyId();
            
            $keys = [];
            foreach ($keyIds as $keyId) {
                $keys[] = [
                    'key_id' => $keyId,
                    'is_current' => $keyId === $currentKeyId,
                    'is_revoked' => $this->keyService->isKeyRevoked($keyId),
                ];
            }

            return response()->json([
                'keys' => $keys,
                'current_key_id' => $currentKeyId
            ]);
        } catch (\Exception $e) {
            return response()->json([
                'error' => 'Failed to list keys',
                'message' => $e->getMessage()
            ], 500);
        }
    }

    /**
     * Extract RSA modulus from public key (for JWK)
     */
    private function extractModulus(string $publicKey): string
    {
        $resource = openssl_pkey_get_public($publicKey);
        $details = openssl_pkey_get_details($resource);
        return rtrim(strtr(base64_encode($details['rsa']['n']), '+/', '-_'), '=');
    }

    /**
     * Extract RSA exponent from public key (for JWK)
     */
    private function extractExponent(string $publicKey): string
    {
        $resource = openssl_pkey_get_public($publicKey);
        $details = openssl_pkey_get_details($resource);
        return rtrim(strtr(base64_encode($details['rsa']['e']), '+/', '-_'), '=');
    }
}
<?php

namespace App\Services;

use Firebase\JWT\JWT;
use Firebase\JWT\Key;
use Carbon\Carbon;
use App\Models\RevokedToken;
use Illuminate\Support\Str;
use Exception;

class JWTService
{
    private string $secretKey;
    private string $algorithm;
    private int $tokenExpiration;

    public function __construct()
    {
        $this->secretKey = config('app.jwt_secret', env('JWT_SECRET', config('app.key')));
        $this->algorithm = 'HS256';
        $this->tokenExpiration = config('app.jwt_expiration', 3600); // 1 hour default
    }

    /**
     * Generate JWT token
     */
    public function generateToken(
        int $userId,
        string $userType = 'user',
        ?array $additionalClaims = null
    ): array {
        $issuedAt = now();
        $expiration = $issuedAt->copy()->addSeconds($this->tokenExpiration);
        $tokenId = Str::uuid()->toString();

        $payload = [
            'iss' => config('app.url'), // Issuer
            'aud' => config('app.url'), // Audience
            'iat' => $issuedAt->timestamp, // Issued at
            'exp' => $expiration->timestamp, // Expiration time
            'nbf' => $issuedAt->timestamp, // Not before
            'jti' => $tokenId, // JWT ID (unique identifier)
            'sub' => $userId, // Subject (user ID)
            'user_type' => $userType,
            'scope' => $this->getDefaultScope($userType),
        ];

        // Add any additional claims
        if ($additionalClaims) {
            $payload = array_merge($payload, $additionalClaims);
        }

        $token = JWT::encode($payload, $this->secretKey, $this->algorithm);

        return [
            'token' => $token,
            'token_id' => $tokenId,
            'expires_at' => $expiration,
            'token_type' => 'Bearer'
        ];
    }

    /**
     * Verify and decode JWT token
     */
    public function verifyToken(string $token): ?object
    {
        try {
            $decoded = JWT::decode($token, new Key($this->secretKey, $this->algorithm));

            // Check if token is revoked
            if (isset($decoded->jti) && RevokedToken::isRevoked($decoded->jti)) {
                throw new Exception('Token has been revoked');
            }

            return $decoded;
        } catch (Exception $e) {
            return null;
        }
    }

    /**
     * Revoke a token
     */
    public function revokeToken(
        string $token,
        ?string $reason = null,
        ?string $revokedBy = null
    ): bool {
        try {
            $decoded = $this->verifyToken($token);
            
            if (!$decoded) {
                return false;
            }

            $expiresAt = Carbon::createFromTimestamp($decoded->exp);

            RevokedToken::revokeToken(
                tokenId: $decoded->jti,
                tokenHash: hash('sha256', $token),
                userId: $decoded->sub ?? null,
                userType: $decoded->user_type ?? null,
                expiresAt: $expiresAt,
                revokedBy: $revokedBy,
                reason: $reason
            );

            return true;
        } catch (Exception $e) {
            return false;
        }
    }

    /**
     * Refresh token (revoke old and create new)
     */
    public function refreshToken(string $oldToken): ?array
    {
        $decoded = $this->verifyToken($oldToken);
        
        if (!$decoded) {
            return null;
        }

        // Revoke the old token
        $this->revokeToken($oldToken, 'Token refreshed');

        // Generate new token
        return $this->generateToken(
            userId: $decoded->sub,
            userType: $decoded->user_type ?? 'user',
            additionalClaims: [
                'refresh_from' => $decoded->jti
            ]
        );
    }

    /**
     * Generate RSA key pair
     */
    public function generateRSAKeyPair(): array
    {
        $config = [
            "digest_alg" => "sha256",
            "private_key_bits" => 2048,
            "private_key_type" => OPENSSL_KEYTYPE_RSA,
        ];

        $resource = openssl_pkey_new($config);
        
        if (!$resource) {
            throw new Exception('Failed to generate RSA key pair');
        }

        // Extract private key
        openssl_pkey_export($resource, $privateKey);

        // Extract public key
        $publicKeyDetails = openssl_pkey_get_details($resource);
        $publicKey = $publicKeyDetails["key"];

        return [
            'private_key' => $privateKey,
            'public_key' => $publicKey,
            'generated_at' => now(),
        ];
    }

    /**
     * Sign token with RSA private key
     */
    public function signWithRSA(array $payload, string $privateKey): string
    {
        return JWT::encode($payload, $privateKey, 'RS256');
    }

    /**
     * Verify RSA signed token
     */
    public function verifyRSAToken(string $token, string $publicKey): ?object
    {
        try {
            return JWT::decode($token, new Key($publicKey, 'RS256'));
        } catch (Exception $e) {
            return null;
        }
    }

    /**
     * Get default scope for user type
     */
    private function getDefaultScope(string $userType): array
    {
        return match($userType) {
            'admin' => ['read', 'write', 'admin', 'manage_users'],
            'user' => ['read', 'write'],
            default => ['read']
        };
    }

    /**
     * Create secure HTTP-only cookie
     */
    public function createSecureCookie(string $token, string $name = 'auth_token'): array
    {
        return [
            'name' => $name,
            'value' => $token,
            'minutes' => $this->tokenExpiration / 60,
            'path' => '/',
            'domain' => null,
            'secure' => request()->isSecure(),
            'httpOnly' => true,
            'sameSite' => 'strict'
        ];
    }
}
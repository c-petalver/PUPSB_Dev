<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Carbon\Carbon;

class RevokedToken extends Model
{
    use HasFactory;

    protected $fillable = [
        'token_id',
        'token_hash',
        'user_id',
        'user_type',
        'revoked_at',
        'expires_at',
        'revoked_by',
        'reason',
    ];

    protected $casts = [
        'revoked_at' => 'datetime',
        'expires_at' => 'datetime',
    ];

    /**
     * Check if a token is revoked
     */
    public static function isRevoked(string $tokenId): bool
    {
        return self::where('token_id', $tokenId)
            ->where('expires_at', '>', now())
            ->exists();
    }

    /**
     * Revoke a token
     */
    public static function revokeToken(
        string $tokenId,
        string $tokenHash,
        ?int $userId = null,
        ?string $userType = null,
        ?Carbon $expiresAt = null,
        ?string $revokedBy = null,
        ?string $reason = null
    ): self {
        return self::create([
            'token_id' => $tokenId,
            'token_hash' => $tokenHash,
            'user_id' => $userId,
            'user_type' => $userType,
            'revoked_at' => now(),
            'expires_at' => $expiresAt ?? now()->addHours(24),
            'revoked_by' => $revokedBy,
            'reason' => $reason,
        ]);
    }

    /**
     * Clean up expired revoked tokens
     */
    public static function cleanup(): int
    {
        return self::where('expires_at', '<', now())->delete();
    }

    /**
     * Revoke all tokens for a user
     */
    public static function revokeAllUserTokens(
        int $userId,
        string $userType,
        ?string $revokedBy = null,
        ?string $reason = null
    ): void {
        // This would need to be called with actual token IDs
        // Implementation depends on how you track active tokens
    }
}
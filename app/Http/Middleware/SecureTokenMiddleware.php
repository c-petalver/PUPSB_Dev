<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;
use App\Services\JWTService;
use Illuminate\Support\Facades\Crypt;
use Illuminate\Support\Facades\Log;

class SecureTokenMiddleware
{
    private JWTService $jwtService;

    public function __construct(JWTService $jwtService)
    {
        $this->jwtService = $jwtService;
    }

    /**
     * Handle an incoming request with enhanced token security
     */
    public function handle(Request $request, Closure $next): Response
    {
        // Get token from secure sources
        $token = $this->extractSecureToken($request);
        
        if (!$token) {
            return $this->unauthorizedResponse('Token not provided');
        }

        // Decrypt token if encrypted
        try {
            if ($this->isEncryptedToken($token)) {
                $token = Crypt::decrypt($token);
            }
        } catch (\Exception $e) {
            Log::warning('Failed to decrypt token', [
                'ip' => $request->ip(),
                'user_agent' => $request->userAgent(),
                'error' => $e->getMessage()
            ]);
            return $this->unauthorizedResponse('Invalid encrypted token');
        }

        // Verify token
        $payload = $this->jwtService->verifyToken($token);
        
        if (!$payload) {
            return $this->unauthorizedResponse('Invalid or expired token');
        }

        // Additional security checks
        if (!$this->performSecurityChecks($request, $payload)) {
            return $this->unauthorizedResponse('Security validation failed');
        }

        // Add payload to request for controllers
        $request->attributes->set('jwt_payload', $payload);
        $request->attributes->set('user_id', $payload->sub);
        $request->attributes->set('user_type', $payload->user_type ?? 'user');

        return $next($request);
    }

    /**
     * Extract token from secure sources
     */
    private function extractSecureToken(Request $request): ?string
    {
        // Priority: HTTP-only cookie > Authorization header
        
        // Check HTTP-only cookie first (most secure)
        $cookieToken = $request->cookie('secure_auth_token');
        if ($cookieToken) {
            return $cookieToken;
        }

        // Fallback to Authorization header
        $authHeader = $request->header('Authorization');
        if ($authHeader && preg_match('/Bearer\s+(.*)$/i', $authHeader, $matches)) {
            return $matches[1];
        }

        return null;
    }

    /**
     * Check if token is encrypted
     */
    private function isEncryptedToken(string $token): bool
    {
        // Encrypted tokens will have Laravel's encryption format
        return strpos($token, 'eyJpdiI6') === 0;
    }

    /**
     * Perform additional security checks
     */
    private function performSecurityChecks(Request $request, object $payload): bool
    {
        // Check token age (additional security for sensitive operations)
        $tokenAge = time() - ($payload->iat ?? 0);
        $maxAge = config('security.max_token_age', 3600 * 2); // 2 hours default
        
        if ($tokenAge > $maxAge) {
            Log::info('Token exceeded maximum age', [
                'token_id' => $payload->jti ?? 'unknown',
                'age' => $tokenAge,
                'max_age' => $maxAge
            ]);
            return false;
        }

        // IP binding (optional, can be configured)
        if (config('security.bind_token_to_ip', false)) {
            $currentIP = $request->ip();
            $tokenIP = $payload->ip ?? null;
            
            if ($tokenIP && $currentIP !== $tokenIP) {
                Log::warning('Token IP mismatch detected', [
                    'token_ip' => $tokenIP,
                    'current_ip' => $currentIP,
                    'token_id' => $payload->jti ?? 'unknown'
                ]);
                return false;
            }
        }

        // User agent binding (optional)
        if (config('security.bind_token_to_user_agent', false)) {
            $currentUA = hash('sha256', $request->userAgent());
            $tokenUA = $payload->user_agent ?? null;
            
            if ($tokenUA && $currentUA !== $tokenUA) {
                Log::warning('Token User-Agent mismatch detected', [
                    'token_id' => $payload->jti ?? 'unknown'
                ]);
                return false;
            }
        }

        return true;
    }

    /**
     * Return unauthorized response
     */
    private function unauthorizedResponse(string $message): Response
    {
        return response()->json([
            'error' => 'Unauthorized',
            'message' => $message,
            'timestamp' => now()->toISOString()
        ], 401);
    }
}
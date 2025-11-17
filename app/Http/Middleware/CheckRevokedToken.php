<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;
use App\Models\RevokedToken;
use Firebase\JWT\JWT;
use Firebase\JWT\Key;
use Exception;

class CheckRevokedToken
{
    /**
     * Handle an incoming request.
     *
     * @param  \Closure(\Illuminate\Http\Request): (\Symfony\Component\HttpFoundation\Response)  $next
     */
    public function handle(Request $request, Closure $next): Response
    {
        // Get token from Authorization header or cookie
        $token = $this->extractToken($request);
        
        if (!$token) {
            return response()->json(['error' => 'Token not provided'], 401);
        }

        try {
            // Decode JWT to get token ID (jti claim)
            $decoded = JWT::decode($token, new Key(config('app.jwt_secret'), 'HS256'));
            
            // Check if token is revoked
            if (isset($decoded->jti) && RevokedToken::isRevoked($decoded->jti)) {
                return response()->json([
                    'error' => 'Token has been revoked',
                    'code' => 'TOKEN_REVOKED'
                ], 401);
            }
            
            // Add decoded token to request for use in controllers
            $request->attributes->set('jwt_payload', $decoded);
            
        } catch (Exception $e) {
            return response()->json([
                'error' => 'Invalid token',
                'message' => $e->getMessage()
            ], 401);
        }

        return $next($request);
    }

    /**
     * Extract token from request
     */
    private function extractToken(Request $request): ?string
    {
        // Check Authorization header first
        $authHeader = $request->header('Authorization');
        if ($authHeader && preg_match('/Bearer\s+(.*)$/i', $authHeader, $matches)) {
            return $matches[1];
        }

        // Check for token in HTTP-only cookie
        return $request->cookie('auth_token');
    }
}
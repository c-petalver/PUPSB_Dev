<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Session;
use Illuminate\Support\Facades\Auth;

class AuthTokenController extends Controller
{
    /**
     * Get current user's JWT token information
     */
    public function getTokenInfo(Request $request)
    {
        // Check if user is authenticated
        if (!Auth::guard('admin')->check()) {
            return response()->json([
                'error' => 'Not authenticated',
                'message' => 'Please login first'
            ], 401);
        }

        $jwtToken = Session::get('jwt_token');
        $jwtTokenId = Session::get('jwt_token_id');
        $admin = Auth::guard('admin')->user();

        if (!$jwtToken) {
            return response()->json([
                'error' => 'No JWT token found',
                'message' => 'JWT token was not generated during login. Please logout and login again.',
                'user' => [
                    'id' => $admin->admin_id,
                    'email' => $admin->email,
                    'name' => $admin->first_name . ' ' . $admin->last_name
                ]
            ], 404);
        }

        // Decode token to get info
        try {
            $jwtService = app(\App\Services\JWTService::class);
            $payload = $jwtService->verifyToken($jwtToken);

            if (!$payload) {
                return response()->json([
                    'error' => 'Invalid token',
                    'message' => 'Your JWT token is invalid or has been revoked. Please logout and login again.'
                ], 401);
            }

            return response()->json([
                'success' => true,
                'token' => [
                    'jwt' => $jwtToken,
                    'token_id' => $jwtTokenId,
                    'type' => 'Bearer',
                    'expires_at' => date('Y-m-d H:i:s', $payload->exp),
                    'issued_at' => date('Y-m-d H:i:s', $payload->iat),
                ],
                'user' => [
                    'id' => $payload->sub,
                    'email' => $payload->email ?? $admin->email,
                    'role' => $payload->role ?? Session::get('admin_role'),
                    'type' => $payload->user_type ?? 'admin'
                ],
                'usage' => [
                    'header' => 'Authorization: Bearer ' . $jwtToken,
                    'cookie_name' => 'secure_auth_token',
                    'api_base_url' => url('/api')
                ]
            ]);
        } catch (\Exception $e) {
            return response()->json([
                'error' => 'Failed to decode token',
                'message' => $e->getMessage()
            ], 500);
        }
    }

    /**
     * Refresh the current JWT token
     */
    public function refreshToken(Request $request)
    {
        if (!Auth::guard('admin')->check()) {
            return response()->json([
                'error' => 'Not authenticated'
            ], 401);
        }

        $oldToken = Session::get('jwt_token');
        
        if (!$oldToken) {
            return response()->json([
                'error' => 'No token to refresh'
            ], 404);
        }

        try {
            $jwtService = app(\App\Services\JWTService::class);
            $newTokenData = $jwtService->refreshToken($oldToken);

            if (!$newTokenData) {
                return response()->json([
                    'error' => 'Failed to refresh token',
                    'message' => 'Old token is invalid or expired'
                ], 401);
            }

            // Update session with new token
            Session::put('jwt_token', $newTokenData['token']);
            Session::put('jwt_token_id', $newTokenData['token_id']);
            Session::save();

            return response()->json([
                'success' => true,
                'message' => 'Token refreshed successfully',
                'token' => [
                    'jwt' => $newTokenData['token'],
                    'token_id' => $newTokenData['token_id'],
                    'type' => 'Bearer',
                    'expires_at' => $newTokenData['expires_at']->toISOString()
                ]
            ]);
        } catch (\Exception $e) {
            return response()->json([
                'error' => 'Failed to refresh token',
                'message' => $e->getMessage()
            ], 500);
        }
    }
}
<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\RateLimiter;
use Symfony\Component\HttpFoundation\Response;

class PasswordResetThrottle
{
    /**
     * Handle an incoming request.
     */
    public function handle(Request $request, Closure $next): Response
    {
        $key = 'password-reset:' . $request->ip() . ':' . $request->input('email');
        
        // Allow 3 attempts per hour per IP/email combination
        $maxAttempts = 3;
        $decayMinutes = 60;
        
        if (RateLimiter::tooManyAttempts($key, $maxAttempts)) {
            $seconds = RateLimiter::availableIn($key);
            $minutes = ceil($seconds / 60);
            
            return back()->withErrors([
                'email' => "Too many password reset attempts. Please try again in {$minutes} minutes."
            ]);
        }
        
        // Add attempt to rate limiter
        RateLimiter::hit($key, $decayMinutes * 60);
        
        return $next($request);
    }
}

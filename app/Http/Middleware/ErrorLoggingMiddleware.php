<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Auth;
use Symfony\Component\HttpFoundation\Response;

class ErrorLoggingMiddleware
{
    /**
     * Handle an incoming request.
     *
     * @param  \Closure(\Illuminate\Http\Request): (\Symfony\Component\HttpFoundation\Response)  $next
     */
    public function handle(Request $request, Closure $next): Response
    {
        $startTime = microtime(true);
        
        try {
            $response = $next($request);
            
            // Log successful requests that take too long
            $executionTime = microtime(true) - $startTime;
            if ($executionTime > 5) { // Log if request takes more than 5 seconds
                Log::warning('Slow Request Detected', [
                    'url' => $request->fullUrl(),
                    'method' => $request->method(),
                    'execution_time' => $executionTime,
                    'user_id' => optional(Auth::guard('admin')->user())->admin_id ?? optional(Auth::user())->id ?? 'guest',
                    'ip' => $request->ip(),
                ]);
            }
            
            return $response;
            
        } catch (\Exception $e) {
            // Log detailed error information
            Log::error('Request Failed', [
                'exception' => get_class($e),
                'message' => $e->getMessage(),
                'file' => $e->getFile(),
                'line' => $e->getLine(),
                'url' => $request->fullUrl(),
                'method' => $request->method(),
                'ip' => $request->ip(),
                'user_agent' => $request->userAgent(),
                'user_id' => optional(Auth::guard('admin')->user())->admin_id ?? optional(Auth::user())->id ?? 'guest',
                'request_data' => $request->except(['password', 'password_confirmation', '_token']),
                'execution_time' => microtime(true) - $startTime,
            ]);
            
            // Re-throw the exception to let Laravel handle it
            throw $e;
        }
    }
}

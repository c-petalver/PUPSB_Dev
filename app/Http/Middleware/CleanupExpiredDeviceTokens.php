<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use App\Services\DeviceDetectionService;
use Illuminate\Support\Facades\Cache;

class CleanupExpiredDeviceTokens
{
    /**
     * Handle an incoming request.
     *
     * @param  \Illuminate\Http\Request  $request
     * @param  \Closure(\Illuminate\Http\Request): (\Illuminate\Http\Response|\Illuminate\Http\RedirectResponse)  $next
     * @return \Illuminate\Http\Response|\Illuminate\Http\RedirectResponse
     */
    public function handle(Request $request, Closure $next)
    {
        // Run cleanup only once per hour to avoid performance impact
        $lastCleanup = Cache::get('device_tokens_last_cleanup', 0);
        $currentTime = time();
        
        // If it's been more than an hour since last cleanup
        if ($currentTime - $lastCleanup > 3600) {
            try {
                DeviceDetectionService::cleanup();
                Cache::put('device_tokens_last_cleanup', $currentTime, 3600);
            } catch (\Exception $e) {
                // Log error but don't block the request
                \Illuminate\Support\Facades\Log::warning('Device token cleanup failed: ' . $e->getMessage());
            }
        }

        return $next($request);
    }
}

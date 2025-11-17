<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class HideServerHeaders
{
    /**
     * Handle an incoming request to hide server information
     */
    public function handle(Request $request, Closure $next): Response
    {
        $response = $next($request);

        // Remove or modify server-identifying headers
        $this->hideServerHeaders($response);
        
        // Add security headers
        $this->addSecurityHeaders($response);

        return $response;
    }

    /**
     * Hide server-identifying headers
     */
    private function hideServerHeaders(Response $response): void
    {
        // Remove PHP version information - multiple attempts to ensure it's gone
        $response->headers->remove('X-Powered-By');
        $response->headers->set('X-Powered-By', 'Love', true);
        
        // Also try to remove from header bag directly
        if ($response->headers->has('X-Powered-By')) {
            $response->headers->set('X-Powered-By', 'Love', true);
        }

        // Hide server signature
        if (config('security.headers.hide_server_signature', true)) {
            $response->headers->remove('Server');
            $response->headers->set('Server', 'WebServer', true);
        }

        // Remove Laravel-specific headers that might leak information
        $response->headers->remove('X-Turbo-Charged-By');
        
        // Remove any debug headers in production
        if (app()->environment('production')) {
            $response->headers->remove('X-Debug-Token');
            $response->headers->remove('X-Debug-Token-Link');
        }
    }

    /**
     * Add security headers
     */
    private function addSecurityHeaders(Response $response): void
    {
        // Strict-Transport-Security (HSTS) - force HTTPS
        if (request()->isSecure()) {
            $response->headers->set('Strict-Transport-Security', 'max-age=31536000; includeSubDomains; preload', true);
        }

        // X-Content-Type-Options - prevent MIME sniffing
        $response->headers->set('X-Content-Type-Options', 'nosniff', true);

        // X-Frame-Options - prevent clickjacking
        $frameOptions = config('security.headers.frame_options', 'SAMEORIGIN');
        if ($frameOptions) {
            $response->headers->set('X-Frame-Options', $frameOptions, true);
        }

        // X-XSS-Protection - legacy XSS protection (for older browsers)
        $response->headers->set('X-XSS-Protection', '1; mode=block', true);

        // Referrer-Policy
        $response->headers->set('Referrer-Policy', 'strict-origin-when-cross-origin', true);

        // Permissions-Policy (formerly Feature-Policy)
        $response->headers->set('Permissions-Policy', 'camera=(), microphone=(), geolocation=()', true);

        // Content-Security-Policy (enhanced policy)
        if (!$response->headers->has('Content-Security-Policy')) {
            $csp = implode('; ', [
                "default-src 'self'",
                "script-src 'self' 'unsafe-inline' 'unsafe-eval' https://cdn.jsdelivr.net https://cdnjs.cloudflare.com",
                "style-src 'self' 'unsafe-inline' https://cdn.jsdelivr.net https://cdnjs.cloudflare.com https://fonts.googleapis.com",
                "font-src 'self' https://fonts.gstatic.com https://cdn.jsdelivr.net",
                "img-src 'self' data: https: blob:",
                "connect-src 'self'",
                "frame-ancestors 'self'",
                "base-uri 'self'",
                "form-action 'self'"
            ]);
            $response->headers->set('Content-Security-Policy', $csp, true);
        }

        // Remove Cloudflare server header if possible
        $response->headers->remove('CF-RAY');
        $response->headers->remove('cf-request-id');
    }
}
<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;
use Illuminate\Support\Facades\Log;

class IPProtectionMiddleware
{
    /**
     * Handle an incoming request with IP protection features
     */
    public function handle(Request $request, Closure $next): Response
    {
        // Process IP protection
        $this->processIPProtection($request);
        
        // Detect and handle proxy usage
        $this->detectProxy($request);
        
        // Anonymize IP for logging if configured
        $this->setupAnonymizedLogging($request);

        return $next($request);
    }

    /**
     * Process IP protection features
     */
    private function processIPProtection(Request $request): void
    {
        $originalIP = $request->ip();
        
        // Store original IP for potential use
        $request->attributes->set('original_ip', $originalIP);
        
        // Anonymize IP if configured
        if (config('security.ip_protection.anonymize_ips', true)) {
            $anonymizedIP = $this->anonymizeIP($originalIP);
            $request->attributes->set('anonymized_ip', $anonymizedIP);
        }

        // Check for trusted proxies
        $this->processTrustedProxies($request);
    }

    /**
     * Anonymize IP address
     */
    private function anonymizeIP(string $ip): string
    {
        // IPv4 anonymization - zero out last octet
        if (filter_var($ip, FILTER_VALIDATE_IP, FILTER_FLAG_IPV4)) {
            $parts = explode('.', $ip);
            $parts[3] = '0'; // Zero out last octet
            return implode('.', $parts);
        }
        
        // IPv6 anonymization - zero out last 64 bits
        if (filter_var($ip, FILTER_VALIDATE_IP, FILTER_FLAG_IPV6)) {
            $binary = inet_pton($ip);
            if ($binary !== false) {
                // Zero out the last 8 bytes (64 bits)
                for ($i = 8; $i < 16; $i++) {
                    $binary[$i] = "\0";
                }
                return inet_ntop($binary);
            }
        }

        // Fallback for invalid IPs
        return '0.0.0.0';
    }

    /**
     * Detect proxy usage
     */
    private function detectProxy(Request $request): void
    {
        if (!config('security.ip_protection.use_proxy_detection', true)) {
            return;
        }

        $proxyHeaders = [
            'HTTP_X_FORWARDED_FOR',
            'HTTP_X_FORWARDED',
            'HTTP_X_CLUSTER_CLIENT_IP',
            'HTTP_FORWARDED_FOR',
            'HTTP_FORWARDED',
            'HTTP_CLIENT_IP',
        ];

        $proxyDetected = false;
        $proxyInfo = [];

        foreach ($proxyHeaders as $header) {
            if ($request->server($header)) {
                $proxyDetected = true;
                $proxyInfo[$header] = $request->server($header);
            }
        }

        // Additional proxy detection methods
        if ($this->detectCommonProxyPorts($request)) {
            $proxyDetected = true;
            $proxyInfo['proxy_port_detected'] = true;
        }

        if ($proxyDetected) {
            $request->attributes->set('proxy_detected', true);
            $request->attributes->set('proxy_info', $proxyInfo);
            
            // Log proxy detection
            Log::info('Proxy detected', [
                'ip' => $this->getLogSafeIP($request),
                'proxy_info' => $proxyInfo,
                'user_agent' => $request->userAgent(),
            ]);
        }
    }

    /**
     * Detect common proxy ports
     */
    private function detectCommonProxyPorts(Request $request): bool
    {
        $proxyPorts = [3128, 8080, 8081, 8888, 1080, 3129, 6588];
        $remotePort = $request->server('REMOTE_PORT');
        
        return $remotePort && in_array((int)$remotePort, $proxyPorts);
    }

    /**
     * Process trusted proxies configuration
     */
    private function processTrustedProxies(Request $request): void
    {
        $trustedProxies = config('security.ip_protection.trusted_proxies', '');
        
        if (!$trustedProxies) {
            return;
        }

        $trustedProxyList = array_map('trim', explode(',', $trustedProxies));
        $clientIP = $request->ip();

        $isTrustedProxy = false;
        foreach ($trustedProxyList as $trustedProxy) {
            if ($this->ipInRange($clientIP, $trustedProxy)) {
                $isTrustedProxy = true;
                break;
            }
        }

        $request->attributes->set('is_trusted_proxy', $isTrustedProxy);
    }

    /**
     * Check if IP is in range (supports CIDR notation)
     */
    private function ipInRange(string $ip, string $range): bool
    {
        if ($ip === $range) {
            return true;
        }

        // Handle CIDR notation
        if (strpos($range, '/') !== false) {
            list($rangeIP, $netmask) = explode('/', $range, 2);
            
            if (filter_var($ip, FILTER_VALIDATE_IP, FILTER_FLAG_IPV4) && 
                filter_var($rangeIP, FILTER_VALIDATE_IP, FILTER_FLAG_IPV4)) {
                
                $rangeDecimal = ip2long($rangeIP);
                $ipDecimal = ip2long($ip);
                $wildcardDecimal = pow(2, (32 - $netmask)) - 1;
                $netmaskDecimal = ~$wildcardDecimal;
                
                return ($ipDecimal & $netmaskDecimal) === ($rangeDecimal & $netmaskDecimal);
            }
        }

        return false;
    }

    /**
     * Setup anonymized logging
     */
    private function setupAnonymizedLogging(Request $request): void
    {
        if (!config('security.ip_protection.mask_ip_in_logs', true)) {
            return;
        }

        // Store masked IP for logging purposes
        $maskedIP = $this->maskIPForLogging($request->ip());
        $request->attributes->set('masked_ip_for_logging', $maskedIP);
    }

    /**
     * Mask IP address for logging (different from anonymization)
     */
    private function maskIPForLogging(string $ip): string
    {
        // IPv4: Show first two octets, mask the rest
        if (filter_var($ip, FILTER_VALIDATE_IP, FILTER_FLAG_IPV4)) {
            $parts = explode('.', $ip);
            return $parts[0] . '.' . $parts[1] . '.***.**';
        }
        
        // IPv6: Show first 32 bits, mask the rest
        if (filter_var($ip, FILTER_VALIDATE_IP, FILTER_FLAG_IPV6)) {
            $parts = explode(':', $ip);
            return $parts[0] . ':' . $parts[1] . ':****:****:****:****:****:****';
        }

        return '***.***.***.**';
    }

    /**
     * Get log-safe IP address
     */
    private function getLogSafeIP(Request $request): string
    {
        if (config('security.ip_protection.mask_ip_in_logs', true)) {
            return $request->attributes->get('masked_ip_for_logging', '***.***.***.**');
        }
        
        return $request->ip();
    }
}
<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class DeviceGeographicPattern extends Model
{
    use HasFactory;

    protected $table = 'device_geographic_patterns';

    protected $fillable = [
        'admin_id',
        'device_fingerprint',
        'ip_address',
        'country_code',
        'region',
        'city',
        'latitude',
        'longitude',
        'timezone',
        'isp',
        'is_vpn',
        'is_proxy',
        'is_tor',
        'distance_from_previous',
        'time_since_previous',
        'travel_speed_kmh',
        'is_impossible_travel',
    ];

    protected $casts = [
        'latitude' => 'decimal:8',
        'longitude' => 'decimal:8',
        'distance_from_previous' => 'decimal:2',
        'travel_speed_kmh' => 'decimal:2',
        'is_vpn' => 'boolean',
        'is_proxy' => 'boolean',
        'is_tor' => 'boolean',
        'is_impossible_travel' => 'boolean',
        'created_at' => 'datetime',
    ];

    /**
     * Get the admin that owns this geographic data
     */
    public function admin()
    {
        return $this->belongsTo(Admin::class, 'admin_id', 'admin_id');
    }

    /**
     * Get the device associated with this geographic data
     */
    public function device()
    {
        return $this->belongsTo(AdminTrustedDevice::class, 'device_fingerprint', 'device_fingerprint')
                    ->where('admin_id', $this->admin_id);
    }

    /**
     * Record geographic access pattern
     */
    public static function recordAccess($adminId, $deviceFingerprint, $ipAddress, $geoData = [])
    {
        // Get previous location for travel analysis
        $previousLocation = self::where('admin_id', $adminId)
                               ->where('device_fingerprint', $deviceFingerprint)
                               ->orderBy('created_at', 'desc')
                               ->first();

        $distance = null;
        $timeSince = null;
        $travelSpeed = null;
        $impossibleTravel = false;

        if ($previousLocation && 
            isset($geoData['latitude'], $geoData['longitude']) &&
            $previousLocation->latitude && $previousLocation->longitude) {
            
            $distance = self::calculateDistance(
                $previousLocation->latitude,
                $previousLocation->longitude,
                $geoData['latitude'],
                $geoData['longitude']
            );

            $timeSince = now()->diffInMinutes($previousLocation->created_at);
            
            if ($timeSince > 0 && $distance > 0) {
                $travelSpeed = ($distance / $timeSince) * 60; // km/h
                
                // Flag impossible travel (>1000 km/h sustained)
                if ($travelSpeed > 1000) {
                    $impossibleTravel = true;
                }
            }
        }

        return self::create([
            'admin_id' => $adminId,
            'device_fingerprint' => $deviceFingerprint,
            'ip_address' => $ipAddress,
            'country_code' => $geoData['country_code'] ?? null,
            'region' => $geoData['region'] ?? null,
            'city' => $geoData['city'] ?? null,
            'latitude' => $geoData['latitude'] ?? null,
            'longitude' => $geoData['longitude'] ?? null,
            'timezone' => $geoData['timezone'] ?? null,
            'isp' => $geoData['isp'] ?? null,
            'is_vpn' => $geoData['is_vpn'] ?? false,
            'is_proxy' => $geoData['is_proxy'] ?? false,
            'is_tor' => $geoData['is_tor'] ?? false,
            'distance_from_previous' => $distance,
            'time_since_previous' => $timeSince,
            'travel_speed_kmh' => $travelSpeed,
            'is_impossible_travel' => $impossibleTravel,
        ]);
    }

    /**
     * Calculate distance between two coordinates (Haversine formula)
     */
    public static function calculateDistance($lat1, $lon1, $lat2, $lon2)
    {
        $earthRadius = 6371; // km

        $latDelta = deg2rad($lat2 - $lat1);
        $lonDelta = deg2rad($lon2 - $lon1);

        $a = sin($latDelta / 2) * sin($latDelta / 2) +
             cos(deg2rad($lat1)) * cos(deg2rad($lat2)) *
             sin($lonDelta / 2) * sin($lonDelta / 2);

        $c = 2 * atan2(sqrt($a), sqrt(1 - $a));

        return $earthRadius * $c;
    }

    /**
     * Get geographic consistency score for a device
     */
    public static function getGeographicConsistencyScore($adminId, $deviceFingerprint, $days = 30)
    {
        $locations = self::where('admin_id', $adminId)
                        ->where('device_fingerprint', $deviceFingerprint)
                        ->where('created_at', '>=', now()->subDays($days))
                        ->get();

        if ($locations->isEmpty()) {
            return 50; // Neutral score for new devices
        }

        $score = 100;
        $penalties = 0;

        // Check for impossible travel
        $impossibleTravelCount = $locations->where('is_impossible_travel', true)->count();
        $penalties += $impossibleTravelCount * 30; // 30 points per impossible travel

        // Check for VPN/Proxy/Tor usage
        $vpnUsage = $locations->where('is_vpn', true)->count();
        $proxyUsage = $locations->where('is_proxy', true)->count();
        $torUsage = $locations->where('is_tor', true)->count();
        
        $penalties += ($vpnUsage + $proxyUsage + $torUsage) * 10; // 10 points per anonymization service

        // Check for country changes
        $uniqueCountries = $locations->pluck('country_code')->filter()->unique()->count();
        if ($uniqueCountries > 3) {
            $penalties += ($uniqueCountries - 3) * 15; // 15 points per additional country
        }

        // Check for high-speed travel
        $highSpeedTravel = $locations->where('travel_speed_kmh', '>', 800)->count();
        $penalties += $highSpeedTravel * 20; // 20 points per high-speed travel

        return max(0, $score - $penalties);
    }

    /**
     * Detect geographic anomalies
     */
    public static function detectGeographicAnomalies($adminId, $deviceFingerprint, $currentLocation)
    {
        $recentLocations = self::where('admin_id', $adminId)
                              ->where('device_fingerprint', $deviceFingerprint)
                              ->where('created_at', '>=', now()->subDays(30))
                              ->orderBy('created_at', 'desc')
                              ->take(10)
                              ->get();

        $anomalies = [];

        if ($recentLocations->isEmpty()) {
            return ['status' => 'insufficient_data', 'anomalies' => []];
        }

        // Check for new country
        $usualCountries = $recentLocations->pluck('country_code')->filter()->unique();
        if (isset($currentLocation['country_code']) && 
            !$usualCountries->contains($currentLocation['country_code']) &&
            $usualCountries->count() > 0) {
            $anomalies[] = 'new_country';
        }

        // Check for impossible travel from last location
        $lastLocation = $recentLocations->first();
        if ($lastLocation && 
            isset($currentLocation['latitude'], $currentLocation['longitude']) &&
            $lastLocation->latitude && $lastLocation->longitude) {
            
            $distance = self::calculateDistance(
                $lastLocation->latitude,
                $lastLocation->longitude,
                $currentLocation['latitude'],
                $currentLocation['longitude']
            );

            $timeSince = now()->diffInMinutes($lastLocation->created_at);
            
            if ($timeSince > 0 && $distance > 0) {
                $travelSpeed = ($distance / $timeSince) * 60; // km/h
                
                if ($travelSpeed > 1000) {
                    $anomalies[] = 'impossible_travel';
                }
            }
        }

        // Check for VPN/Proxy/Tor usage if not usual
        $usualVpnUsage = $recentLocations->where('is_vpn', true)->count() > ($recentLocations->count() / 2);
        if (($currentLocation['is_vpn'] ?? false) && !$usualVpnUsage) {
            $anomalies[] = 'vpn_usage';
        }

        // Check for timezone inconsistency
        $usualTimezones = $recentLocations->pluck('timezone')->filter()->unique();
        if (isset($currentLocation['timezone']) && 
            !$usualTimezones->contains($currentLocation['timezone']) &&
            $usualTimezones->count() > 0) {
            $anomalies[] = 'timezone_change';
        }

        return [
            'status' => 'analyzed',
            'anomalies' => $anomalies,
            'anomaly_count' => count($anomalies),
            'risk_score' => min(count($anomalies) * 25, 100), // 25 points per anomaly, max 100
        ];
    }

    /**
     * Get common locations for a device
     */
    public static function getCommonLocations($adminId, $deviceFingerprint, $days = 90)
    {
        return self::where('admin_id', $adminId)
                   ->where('device_fingerprint', $deviceFingerprint)
                   ->where('created_at', '>=', now()->subDays($days))
                   ->select('country_code', 'region', 'city')
                   ->groupBy('country_code', 'region', 'city')
                   ->orderByRaw('COUNT(*) DESC')
                   ->limit(5)
                   ->get();
    }
}

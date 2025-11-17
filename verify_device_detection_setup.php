<?php

/**
 * Device Detection System Verification Script
 * Run this script to verify all components are properly installed
 * 
 * Usage: php artisan tinker
 * Then: include 'verify_device_detection_setup.php';
 */

echo "🔧 Device Detection System Verification\n";
echo "=====================================\n\n";

$errors = [];
$warnings = [];
$success = [];

// 1. Check if required models exist
echo "1. Checking Models...\n";
try {
    if (class_exists('App\Models\AdminTrustedDevice')) {
        $success[] = "✅ AdminTrustedDevice model exists";
    } else {
        $errors[] = "❌ AdminTrustedDevice model not found";
    }
    
    if (class_exists('App\Models\DeviceVerificationLog')) {
        $success[] = "✅ DeviceVerificationLog model exists";
    } else {
        $errors[] = "❌ DeviceVerificationLog model not found";
    }
    
    if (class_exists('App\Models\DeviceVerificationToken')) {
        $success[] = "✅ DeviceVerificationToken model exists";
    } else {
        $errors[] = "❌ DeviceVerificationToken model not found";
    }
} catch (Exception $e) {
    $errors[] = "❌ Error checking models: " . $e->getMessage();
}

// 2. Check database tables
echo "\n2. Checking Database Tables...\n";
try {
    $tables = [
        'admin_trusted_devices',
        'device_verification_logs', 
        'device_verification_tokens'
    ];
    
    foreach ($tables as $table) {
        if (\Illuminate\Support\Facades\Schema::hasTable($table)) {
            $success[] = "✅ Table '$table' exists";
        } else {
            $errors[] = "❌ Table '$table' not found - run the SQL setup script";
        }
    }
} catch (Exception $e) {
    $errors[] = "❌ Database connection error: " . $e->getMessage();
}

// 3. Check services
echo "\n3. Checking Services...\n";
try {
    if (class_exists('App\Services\DeviceDetectionService')) {
        $success[] = "✅ DeviceDetectionService exists";
        
        // Test fingerprint generation
        $request = request();
        $fingerprint = App\Services\DeviceDetectionService::generateDeviceFingerprint($request);
        if ($fingerprint && strlen($fingerprint) === 64) {
            $success[] = "✅ Device fingerprinting working (hash: " . substr($fingerprint, 0, 16) . "...)";
        } else {
            $warnings[] = "⚠️ Device fingerprinting may not be working properly";
        }
    } else {
        $errors[] = "❌ DeviceDetectionService not found";
    }
} catch (Exception $e) {
    $errors[] = "❌ Error checking services: " . $e->getMessage();
}

// 4. Check controllers
echo "\n4. Checking Controllers...\n";
try {
    if (class_exists('App\Http\Controllers\DeviceVerificationController')) {
        $success[] = "✅ DeviceVerificationController exists";
    } else {
        $errors[] = "❌ DeviceVerificationController not found";
    }
} catch (Exception $e) {
    $errors[] = "❌ Error checking controllers: " . $e->getMessage();
}

// 5. Check mail classes
echo "\n5. Checking Mail Classes...\n";
try {
    if (class_exists('App\Mail\DeviceVerificationMail')) {
        $success[] = "✅ DeviceVerificationMail exists";
    } else {
        $errors[] = "❌ DeviceVerificationMail not found";
    }
} catch (Exception $e) {
    $errors[] = "❌ Error checking mail classes: " . $e->getMessage();
}

// 6. Check views
echo "\n6. Checking Views...\n";
$views = [
    'emails.device-verification',
    'device.verification-success',
    'device.verification-error',
    'admin.security.trusted-devices'
];

foreach ($views as $view) {
    try {
        if (view()->exists($view)) {
            $success[] = "✅ View '$view' exists";
        } else {
            $errors[] = "❌ View '$view' not found";
        }
    } catch (Exception $e) {
        $warnings[] = "⚠️ Could not check view '$view': " . $e->getMessage();
    }
}

// 7. Check routes
echo "\n7. Checking Routes...\n";
try {
    $routes = [
        'device.verify',
        'device.check-current',
        'admin.security.trusted-devices',
        'device.manage'
    ];
    
    foreach ($routes as $routeName) {
        try {
            if (\Illuminate\Support\Facades\Route::has($routeName)) {
                $success[] = "✅ Route '$routeName' exists";
            } else {
                $errors[] = "❌ Route '$routeName' not found";
            }
        } catch (Exception $e) {
            $warnings[] = "⚠️ Could not check route '$routeName'";
        }
    }
} catch (Exception $e) {
    $warnings[] = "⚠️ Could not check routes: " . $e->getMessage();
}

// 8. Check configuration
echo "\n8. Checking Configuration...\n";
try {
    $configPath = config_path('device_detection.php');
    if (file_exists($configPath)) {
        $success[] = "✅ Device detection config file exists";
        
        $config = config('device_detection');
        if ($config && isset($config['enabled'])) {
            $success[] = "✅ Device detection configuration loaded";
        } else {
            $warnings[] = "⚠️ Device detection configuration may not be properly loaded";
        }
    } else {
        $warnings[] = "⚠️ Device detection config file not found (optional)";
    }
} catch (Exception $e) {
    $warnings[] = "⚠️ Could not check configuration: " . $e->getMessage();
}

// 9. Test basic functionality
echo "\n9. Testing Basic Functionality...\n";
try {
    // Test admin relationship
    $admin = App\Models\Admin::first();
    if ($admin) {
        $success[] = "✅ Admin model accessible";
        
        // Test if relationships work
        try {
            $devices = $admin->trustedDevices();
            $success[] = "✅ Admin-TrustedDevice relationship working";
        } catch (Exception $e) {
            $warnings[] = "⚠️ Admin-TrustedDevice relationship issue: " . $e->getMessage();
        }
    } else {
        $warnings[] = "⚠️ No admin users found in database";
    }
} catch (Exception $e) {
    $warnings[] = "⚠️ Could not test basic functionality: " . $e->getMessage();
}

// Display results
echo "\n" . str_repeat("=", 50) . "\n";
echo "VERIFICATION RESULTS\n";
echo str_repeat("=", 50) . "\n";

if (!empty($success)) {
    echo "\n✅ SUCCESS (" . count($success) . " items):\n";
    foreach ($success as $item) {
        echo "   $item\n";
    }
}

if (!empty($warnings)) {
    echo "\n⚠️  WARNINGS (" . count($warnings) . " items):\n";
    foreach ($warnings as $item) {
        echo "   $item\n";
    }
}

if (!empty($errors)) {
    echo "\n❌ ERRORS (" . count($errors) . " items):\n";
    foreach ($errors as $item) {
        echo "   $item\n";
    }
    echo "\n🔧 Please fix the errors above before using the device detection system.\n";
} else {
    echo "\n🎉 SUCCESS! Device detection system is properly set up.\n";
    
    if (!empty($warnings)) {
        echo "⚠️  Some warnings were found but the system should work.\n";
    }
    
    echo "\n📋 Next Steps:\n";
    echo "   1. Run database setup SQL script if tables are missing\n";
    echo "   2. Test email delivery with your SMTP settings\n";
    echo "   3. Try logging in from a different browser to test device detection\n";
    echo "   4. Visit /admin/security/trusted-devices to manage devices\n";
}

echo "\n" . str_repeat("=", 50) . "\n";

// Quick test commands
echo "\n🧪 QUICK TEST COMMANDS:\n";
echo "   Test device fingerprint: App\\Services\\DeviceDetectionService::generateDeviceFingerprint(request())\n";
echo "   List admin devices: App\\Models\\Admin::first()->trustedDevices\n";
echo "   Check routes: \\Illuminate\\Support\\Facades\\Route::getRoutes()->getByName('device.verify')\n";
echo "   Test email: \\Illuminate\\Support\\Facades\\Mail::raw('Test', function(\$msg) { \$msg->to('your@email.com')->subject('Test'); })\n";

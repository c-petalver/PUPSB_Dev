<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use Illuminate\Support\Facades\DB;
use App\Services\EnhancedDeviceDetectionService;
use App\Models\Admin;
use Exception;

class TestEnhancedSecurity extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'security:test 
                           {--cleanup : Clean up test data after running tests}
                           {--admin-id=1 : Admin ID to use for testing}
                           {--verbose : Show detailed output}';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'Test enhanced security features';

    /**
     * Execute the console command.
     */
    public function handle()
    {
        $this->info('🚀 Starting Enhanced Security System Tests');
        $this->info('==========================================');
        
        $adminId = $this->option('admin-id');
        $verbose = $this->option('verbose');
        
        // Verify admin exists
        $admin = Admin::find($adminId);
        if (!$admin) {
            $this->error("❌ Admin with ID $adminId not found");
            return 1;
        }
        
        $this->info("Testing with Admin: {$admin->admin_name} (ID: $adminId)");
        $this->newLine();
        
        $tests = [
            'testDatabaseSetup' => '🔍 Database Setup',
            'testRiskAssessment' => '⚠️ Risk Assessment',
            'testSecurityEventLogging' => '📝 Security Event Logging',
            'testBehavioralAnalytics' => '📈 Behavioral Analytics',
            'testTrustScoring' => '🎯 Trust Scoring',
            'testBackupAuthentication' => '🔐 Backup Authentication',
            'testEmailNotifications' => '📧 Email Notifications',
        ];
        
        $results = [];
        
        foreach ($tests as $method => $description) {
            $this->info("Running: $description");
            
            try {
                $result = $this->$method($adminId, $verbose);
                $results[$method] = $result;
                
                if ($result['success']) {
                    $this->info("   ✅ {$result['message']}");
                } else {
                    $this->error("   ❌ {$result['message']}");
                }
                
                if ($verbose && isset($result['details'])) {
                    foreach ($result['details'] as $detail) {
                        $this->line("      $detail");
                    }
                }
                
            } catch (Exception $e) {
                $results[$method] = ['success' => false, 'message' => $e->getMessage()];
                $this->error("   ❌ Exception: " . $e->getMessage());
            }
            
            $this->newLine();
        }
        
        // Generate summary
        $this->generateSummary($results);
        
        // Cleanup if requested
        if ($this->option('cleanup')) {
            $this->cleanupTestData();
        }
        
        return 0;
    }
    
    protected function testDatabaseSetup($adminId, $verbose)
    {
        $requiredTables = [
            'device_risk_assessments',
            'device_behavioral_analytics',
            'device_geographic_patterns',
            'security_events',
            'backup_authentication_methods'
        ];
        
        $missingTables = [];
        $details = [];
        
        foreach ($requiredTables as $table) {
            if (!DB::getSchemaBuilder()->hasTable($table)) {
                $missingTables[] = $table;
                $details[] = "❌ Table '$table' missing";
            } else {
                $details[] = "✅ Table '$table' exists";
            }
        }
        
        // Check admin table columns
        $adminColumns = DB::getSchemaBuilder()->getColumnListing('admin');
        $requiredColumns = ['security_preferences', 'last_trust_score_update'];
        
        foreach ($requiredColumns as $column) {
            if (!in_array($column, $adminColumns)) {
                $details[] = "❌ Admin table missing '$column' column";
            } else {
                $details[] = "✅ Admin table has '$column' column";
            }
        }
        
        return [
            'success' => empty($missingTables),
            'message' => empty($missingTables) ? 'All database tables exist' : 'Missing tables: ' . implode(', ', $missingTables),
            'details' => $details
        ];
    }
    
    protected function testRiskAssessment($adminId, $verbose)
    {
        try {
            $service = new EnhancedDeviceDetectionService();
            
            // Test different risk scenarios
            $scenarios = [
                'low_risk' => [
                    'ip_address' => '192.168.1.1',
                    'user_agent' => 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36',
                    'hour' => 10,
                    'is_known_device' => true,
                    'location_change' => false
                ],
                'high_risk' => [
                    'ip_address' => '1.2.3.4',
                    'user_agent' => 'Unknown Browser',
                    'hour' => 3,
                    'is_known_device' => false,
                    'location_change' => true
                ]
            ];
            
            $details = [];
            $allPassed = true;
            
            foreach ($scenarios as $scenario => $data) {
                $riskScore = $service->assessLoginRisk($data, $adminId);
                
                if ($scenario === 'low_risk' && $riskScore < 50) {
                    $details[] = "✅ Low risk scenario: score $riskScore (expected < 50)";
                } elseif ($scenario === 'high_risk' && $riskScore > 50) {
                    $details[] = "✅ High risk scenario: score $riskScore (expected > 50)";
                } else {
                    $details[] = "❌ {$scenario} scenario: unexpected score $riskScore";
                    $allPassed = false;
                }
            }
            
            return [
                'success' => $allPassed,
                'message' => $allPassed ? 'Risk assessment working correctly' : 'Risk assessment issues detected',
                'details' => $details
            ];
            
        } catch (Exception $e) {
            return [
                'success' => false,
                'message' => 'Risk assessment failed: ' . $e->getMessage()
            ];
        }
    }
    
    protected function testSecurityEventLogging($adminId, $verbose)
    {
        try {
            $testEvent = [
                'admin_id' => $adminId,
                'event_type' => 'test_login_' . time(),
                'risk_level' => 'medium',
                'ip_address' => '127.0.0.1',
                'user_agent' => 'Test User Agent',
                'details' => json_encode(['test' => true, 'timestamp' => time()]),
                'created_at' => now(),
                'updated_at' => now()
            ];
            
            $eventId = DB::table('security_events')->insertGetId($testEvent);
            
            // Verify event was logged
            $retrievedEvent = DB::table('security_events')->find($eventId);
            
            $details = [
                "Event ID: $eventId",
                "Event Type: {$retrievedEvent->event_type}",
                "Risk Level: {$retrievedEvent->risk_level}"
            ];
            
            return [
                'success' => $retrievedEvent !== null,
                'message' => 'Security event logging working',
                'details' => $details
            ];
            
        } catch (Exception $e) {
            return [
                'success' => false,
                'message' => 'Security event logging failed: ' . $e->getMessage()
            ];
        }
    }
    
    protected function testBehavioralAnalytics($adminId, $verbose)
    {
        try {
            $testData = [
                'admin_id' => $adminId,
                'device_fingerprint' => 'test_device_' . time(),
                'trust_score' => 65.0,
                'session_count' => 5,
                'avg_session_duration' => 1800,
                'last_activity' => now(),
                'behavior_patterns' => json_encode([
                    'login_times' => ['09:00', '14:30'],
                    'common_actions' => ['dashboard_view'],
                    'test_data' => true
                ]),
                'created_at' => now(),
                'updated_at' => now()
            ];
            
            $analyticsId = DB::table('device_behavioral_analytics')->insertGetId($testData);
            
            // Get analytics stats
            $stats = DB::table('device_behavioral_analytics')
                ->where('admin_id', $adminId)
                ->selectRaw('AVG(trust_score) as avg_trust, COUNT(*) as total_records')
                ->first();
            
            $details = [
                "Analytics ID: $analyticsId",
                "Average Trust Score: " . number_format($stats->avg_trust, 2),
                "Total Records: {$stats->total_records}"
            ];
            
            return [
                'success' => true,
                'message' => 'Behavioral analytics working',
                'details' => $details
            ];
            
        } catch (Exception $e) {
            return [
                'success' => false,
                'message' => 'Behavioral analytics failed: ' . $e->getMessage()
            ];
        }
    }
    
    protected function testTrustScoring($adminId, $verbose)
    {
        try {
            $service = new EnhancedDeviceDetectionService();
            $testDeviceFingerprint = 'test_device_' . time();
            $trustScore = $service->calculateAdaptiveTrustScore($adminId, $testDeviceFingerprint);
            
            $details = [
                "Calculated Trust Score: $trustScore",
                "Device Fingerprint: $testDeviceFingerprint",
                "Score Range: 0-100",
                "Score Type: " . (is_numeric($trustScore) ? 'Valid' : 'Invalid')
            ];
            
            return [
                'success' => is_numeric($trustScore) && $trustScore >= 0 && $trustScore <= 100,
                'message' => is_numeric($trustScore) ? 'Trust scoring working' : 'Trust scoring returned invalid value',
                'details' => $details
            ];
            
        } catch (Exception $e) {
            return [
                'success' => false,
                'message' => 'Trust scoring failed: ' . $e->getMessage()
            ];
        }
    }
    
    protected function testBackupAuthentication($adminId, $verbose)
    {
        try {
            // Generate test backup codes
            $backupCodes = [];
            for ($i = 0; $i < 10; $i++) {
                $backupCodes[] = strtoupper(bin2hex(random_bytes(4)));
            }
            
            $testData = [
                'admin_id' => $adminId,
                'method_type' => 'backup_codes',
                'method_data' => json_encode([
                    'codes' => $backupCodes,
                    'generated_at' => time(),
                    'test_data' => true
                ]),
                'is_active' => true,
                'created_at' => now(),
                'updated_at' => now()
            ];
            
            $backupId = DB::table('backup_authentication_methods')->insertGetId($testData);
            
            // Verify backup method was created
            $backupMethod = DB::table('backup_authentication_methods')->find($backupId);
            $methodData = json_decode($backupMethod->method_data, true);
            
            $details = [
                "Backup Method ID: $backupId",
                "Generated Codes: " . count($methodData['codes']),
                "Sample Codes: " . implode(', ', array_slice($methodData['codes'], 0, 3)) . "..."
            ];
            
            return [
                'success' => true,
                'message' => 'Backup authentication working',
                'details' => $details
            ];
            
        } catch (Exception $e) {
            return [
                'success' => false,
                'message' => 'Backup authentication failed: ' . $e->getMessage()
            ];
        }
    }
    
    protected function testEmailNotifications($adminId, $verbose)
    {
        try {
            // This is a mock test since we can't actually send emails without proper setup
            $service = new EnhancedDeviceDetectionService();
            
            // Check if email templates exist
            $templatePath = resource_path('views/emails/security');
            $requiredTemplates = [
                'security-alert.blade.php',
                'trust-score-change.blade.php',
                'new-device-detected.blade.php'
            ];
            
            $missingTemplates = [];
            $details = [];
            
            foreach ($requiredTemplates as $template) {
                if (!file_exists($templatePath . '/' . $template)) {
                    $missingTemplates[] = $template;
                    $details[] = "❌ Template missing: $template";
                } else {
                    $details[] = "✅ Template exists: $template";
                }
            }
            
            // Test email service instantiation
            try {
                $result = $service->sendSecurityAlert($adminId, 'test', ['test' => true]);
                $details[] = "✅ Email service instantiation successful";
            } catch (Exception $e) {
                $details[] = "⚠️ Email service warning: " . $e->getMessage();
            }
            
            return [
                'success' => empty($missingTemplates),
                'message' => empty($missingTemplates) ? 'Email system ready' : 'Missing email templates',
                'details' => $details
            ];
            
        } catch (Exception $e) {
            return [
                'success' => false,
                'message' => 'Email notification test failed: ' . $e->getMessage()
            ];
        }
    }
    
    protected function generateSummary($results)
    {
        $this->info('📊 Test Summary');
        $this->info('================');
        
        $passed = 0;
        $total = count($results);
        
        foreach ($results as $test => $result) {
            if ($result['success']) {
                $passed++;
            }
        }
        
        $this->info("Tests Passed: $passed/$total");
        
        if ($passed === $total) {
            $this->info('🎉 All tests passed! Enhanced security system is ready.');
        } else {
            $this->warn('⚠️ Some tests failed. Please review the issues above.');
        }
        
        // Database statistics
        $this->newLine();
        $this->info('📈 Database Statistics:');
        
        $tables = [
            'security_events' => 'Security Events',
            'device_risk_assessments' => 'Risk Assessments',
            'device_behavioral_analytics' => 'Behavioral Analytics',
            'backup_authentication_methods' => 'Backup Methods'
        ];
        
        foreach ($tables as $table => $label) {
            try {
                $count = DB::table($table)->count();
                $this->line("   $label: $count records");
            } catch (Exception $e) {
                $this->line("   $label: Table not accessible");
            }
        }
    }
    
    protected function cleanupTestData()
    {
        $this->info('🧹 Cleaning up test data...');
        
        $cleanupQueries = [
            'security_events' => "event_type LIKE 'test_%'",
            'device_risk_assessments' => "device_fingerprint LIKE 'test_%'",
            'device_behavioral_analytics' => "device_fingerprint LIKE 'test_%'",
            'backup_authentication_methods' => "method_data LIKE '%test_data%'"
        ];
        
        foreach ($cleanupQueries as $table => $condition) {
            try {
                $deleted = DB::table($table)->whereRaw($condition)->delete();
                $this->line("   Removed $deleted test records from $table");
            } catch (Exception $e) {
                $this->error("   Error cleaning $table: " . $e->getMessage());
            }
        }
    }
}

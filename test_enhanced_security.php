<?php

/**
 * Enhanced Security Testing Script
 * 
 * This script helps you quickly test the enhanced security features
 * Run this from the command line: php test_enhanced_security.php
 */

require_once 'vendor/autoload.php';

class SecurityTester 
{
    private $pdo;
    
    public function __construct() 
    {
        // Database configuration - update these with your actual credentials
        $host = 'localhost';
        $dbname = 'statsbulletin'; // Update with your database name
        $username = 'root'; // Update with your username
        $password = ''; // Update with your password
        
        try {
            $this->pdo = new PDO("mysql:host=$host;dbname=$dbname", $username, $password);
            $this->pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
            echo "✅ Database connection successful!\n\n";
        } catch (PDOException $e) {
            die("❌ Database connection failed: " . $e->getMessage() . "\n");
        }
    }
    
    public function runAllTests() 
    {
        echo "🚀 Starting Enhanced Security System Tests\n";
        echo "==========================================\n\n";
        
        $this->testDatabaseSetup();
        $this->testSecurityEventLogging();
        $this->testRiskAssessmentData();
        $this->testBehavioralAnalytics();
        $this->testBackupAuthentication();
        
        echo "\n🎉 Testing Complete!\n";
        echo "Check the results above for any issues that need attention.\n";
    }
    
    public function testDatabaseSetup() 
    {
        echo "1. 🔍 Testing Database Setup\n";
        echo "----------------------------\n";
        
        $requiredTables = [
            'device_risk_assessments',
            'device_behavioral_analytics', 
            'device_geographic_patterns',
            'security_events',
            'backup_authentication_methods'
        ];
        
        foreach ($requiredTables as $table) {
            try {
                $stmt = $this->pdo->query("SHOW TABLES LIKE '$table'");
                if ($stmt->rowCount() > 0) {
                    echo "   ✅ Table '$table' exists\n";
                } else {
                    echo "   ❌ Table '$table' missing - run enhanced_security_database_updates.sql\n";
                }
            } catch (PDOException $e) {
                echo "   ❌ Error checking table '$table': " . $e->getMessage() . "\n";
            }
        }
        
        // Check admin table has new columns
        try {
            $stmt = $this->pdo->query("DESCRIBE admin");
            $columns = $stmt->fetchAll(PDO::FETCH_COLUMN);
            
            if (in_array('security_preferences', $columns)) {
                echo "   ✅ Admin table has security_preferences column\n";
            } else {
                echo "   ❌ Admin table missing security_preferences column\n";
            }
            
            if (in_array('last_trust_score_update', $columns)) {
                echo "   ✅ Admin table has last_trust_score_update column\n";
            } else {
                echo "   ❌ Admin table missing last_trust_score_update column\n";
            }
        } catch (PDOException $e) {
            echo "   ❌ Error checking admin table: " . $e->getMessage() . "\n";
        }
        
        echo "\n";
    }
    
    public function testSecurityEventLogging() 
    {
        echo "2. 📝 Testing Security Event Logging\n";
        echo "------------------------------------\n";
        
        try {
            // Insert a test security event
            $stmt = $this->pdo->prepare("
                INSERT INTO security_events 
                (admin_id, event_type, risk_level, ip_address, user_agent, details, created_at, updated_at) 
                VALUES (?, ?, ?, ?, ?, ?, NOW(), NOW())
            ");
            
            $testData = [
                1, // admin_id - update if needed
                'test_login',
                'medium',
                '127.0.0.1',
                'Test User Agent',
                json_encode(['test' => true, 'timestamp' => time()])
            ];
            
            $stmt->execute($testData);
            echo "   ✅ Test security event logged successfully\n";
            
            // Verify the event was logged
            $stmt = $this->pdo->prepare("
                SELECT * FROM security_events 
                WHERE event_type = 'test_login' AND admin_id = ? 
                ORDER BY created_at DESC LIMIT 1
            ");
            $stmt->execute([1]);
            $event = $stmt->fetch(PDO::FETCH_ASSOC);
            
            if ($event) {
                echo "   ✅ Test event retrieved successfully\n";
                echo "   📊 Event ID: {$event['id']}, Risk Level: {$event['risk_level']}\n";
            } else {
                echo "   ❌ Test event not found in database\n";
            }
            
        } catch (PDOException $e) {
            echo "   ❌ Error testing security event logging: " . $e->getMessage() . "\n";
        }
        
        echo "\n";
    }
    
    public function testRiskAssessmentData() 
    {
        echo "3. ⚠️ Testing Risk Assessment System\n";
        echo "-----------------------------------\n";
        
        try {
            // Insert test risk assessment
            $stmt = $this->pdo->prepare("
                INSERT INTO device_risk_assessments 
                (admin_id, device_fingerprint, ip_address, risk_score, risk_factors, assessment_timestamp, created_at, updated_at) 
                VALUES (?, ?, ?, ?, ?, NOW(), NOW(), NOW())
            ");
            
            $testData = [
                1, // admin_id
                'test_device_fingerprint_' . time(),
                '127.0.0.1',
                75.5,
                json_encode([
                    'new_device' => true,
                    'suspicious_time' => false,
                    'location_change' => true,
                    'test_data' => true
                ])
            ];
            
            $stmt->execute($testData);
            echo "   ✅ Test risk assessment created successfully\n";
            
            // Test risk score calculation
            $stmt = $this->pdo->prepare("
                SELECT AVG(risk_score) as avg_risk, COUNT(*) as total_assessments 
                FROM device_risk_assessments 
                WHERE admin_id = ?
            ");
            $stmt->execute([1]);
            $stats = $stmt->fetch(PDO::FETCH_ASSOC);
            
            if ($stats['total_assessments'] > 0) {
                echo "   📊 Average risk score: " . number_format($stats['avg_risk'], 2) . "\n";
                echo "   📊 Total assessments: " . $stats['total_assessments'] . "\n";
            }
            
        } catch (PDOException $e) {
            echo "   ❌ Error testing risk assessment: " . $e->getMessage() . "\n";
        }
        
        echo "\n";
    }
    
    public function testBehavioralAnalytics() 
    {
        echo "4. 📈 Testing Behavioral Analytics\n";
        echo "---------------------------------\n";
        
        try {
            // Insert test behavioral data
            $stmt = $this->pdo->prepare("
                INSERT INTO device_behavioral_analytics 
                (admin_id, device_fingerprint, trust_score, session_count, avg_session_duration, last_activity, behavior_patterns, created_at, updated_at) 
                VALUES (?, ?, ?, ?, ?, NOW(), ?, NOW(), NOW())
            ");
            
            $testData = [
                1, // admin_id
                'test_behavior_device_' . time(),
                65.0,
                5,
                1800, // 30 minutes in seconds
                json_encode([
                    'login_times' => ['09:00', '14:30', '16:45'],
                    'common_actions' => ['dashboard_view', 'report_generation'],
                    'typing_patterns' => ['normal_speed'],
                    'test_data' => true
                ])
            ];
            
            $stmt->execute($testData);
            echo "   ✅ Test behavioral analytics created successfully\n";
            
            // Test trust score trends
            $stmt = $this->pdo->prepare("
                SELECT AVG(trust_score) as avg_trust, MIN(trust_score) as min_trust, MAX(trust_score) as max_trust 
                FROM device_behavioral_analytics 
                WHERE admin_id = ?
            ");
            $stmt->execute([1]);
            $trustStats = $stmt->fetch(PDO::FETCH_ASSOC);
            
            if ($trustStats['avg_trust']) {
                echo "   📊 Trust Score Stats:\n";
                echo "      - Average: " . number_format($trustStats['avg_trust'], 2) . "\n";
                echo "      - Minimum: " . number_format($trustStats['min_trust'], 2) . "\n";
                echo "      - Maximum: " . number_format($trustStats['max_trust'], 2) . "\n";
            }
            
        } catch (PDOException $e) {
            echo "   ❌ Error testing behavioral analytics: " . $e->getMessage() . "\n";
        }
        
        echo "\n";
    }
    
    public function testBackupAuthentication() 
    {
        echo "5. 🔐 Testing Backup Authentication\n";
        echo "----------------------------------\n";
        
        try {
            // Generate test backup codes
            $backupCodes = [];
            for ($i = 0; $i < 10; $i++) {
                $backupCodes[] = strtoupper(bin2hex(random_bytes(4))); // 8-character codes
            }
            
            $stmt = $this->pdo->prepare("
                INSERT INTO backup_authentication_methods 
                (admin_id, method_type, method_data, is_active, created_at, updated_at) 
                VALUES (?, ?, ?, ?, NOW(), NOW())
            ");
            
            $testData = [
                1, // admin_id
                'backup_codes',
                json_encode([
                    'codes' => $backupCodes,
                    'generated_at' => time(),
                    'test_data' => true
                ]),
                1 // is_active
            ];
            
            $stmt->execute($testData);
            echo "   ✅ Test backup codes generated successfully\n";
            echo "   📊 Generated " . count($backupCodes) . " backup codes\n";
            echo "   🔑 Sample codes: " . implode(', ', array_slice($backupCodes, 0, 3)) . "...\n";
            
            // Test backup code retrieval
            $stmt = $this->pdo->prepare("
                SELECT * FROM backup_authentication_methods 
                WHERE admin_id = ? AND method_type = 'backup_codes' AND is_active = 1 
                ORDER BY created_at DESC LIMIT 1
            ");
            $stmt->execute([1]);
            $backupMethod = $stmt->fetch(PDO::FETCH_ASSOC);
            
            if ($backupMethod) {
                $methodData = json_decode($backupMethod['method_data'], true);
                echo "   ✅ Backup codes retrieved successfully\n";
                echo "   📊 Retrieved " . count($methodData['codes']) . " codes from database\n";
            }
            
        } catch (PDOException $e) {
            echo "   ❌ Error testing backup authentication: " . $e->getMessage() . "\n";
        }
        
        echo "\n";
    }
    
    public function generateTestReport() 
    {
        echo "📊 Generating Test Summary Report\n";
        echo "================================\n";
        
        try {
            // Count records in each table
            $tables = [
                'security_events' => 'Security Events',
                'device_risk_assessments' => 'Risk Assessments', 
                'device_behavioral_analytics' => 'Behavioral Analytics',
                'device_geographic_patterns' => 'Geographic Patterns',
                'backup_authentication_methods' => 'Backup Methods'
            ];
            
            foreach ($tables as $table => $label) {
                try {
                    $stmt = $this->pdo->query("SELECT COUNT(*) FROM $table");
                    $count = $stmt->fetchColumn();
                    echo "   $label: $count records\n";
                } catch (PDOException $e) {
                    echo "   $label: Table not accessible\n";
                }
            }
            
            // Recent activity summary
            echo "\n📅 Recent Activity (Last 24 hours):\n";
            $stmt = $this->pdo->query("
                SELECT COUNT(*) FROM security_events 
                WHERE created_at > DATE_SUB(NOW(), INTERVAL 24 HOUR)
            ");
            $recentEvents = $stmt->fetchColumn();
            echo "   Security Events: $recentEvents\n";
            
        } catch (PDOException $e) {
            echo "   ❌ Error generating report: " . $e->getMessage() . "\n";
        }
    }
    
    public function cleanupTestData() 
    {
        echo "\n🧹 Cleaning up test data...\n";
        
        try {
            // Remove test data (be careful with this in production!)
            $tables = [
                'security_events' => "event_type = 'test_login'",
                'device_risk_assessments' => "device_fingerprint LIKE 'test_device_fingerprint_%'",
                'device_behavioral_analytics' => "device_fingerprint LIKE 'test_behavior_device_%'",
                'backup_authentication_methods' => "method_data LIKE '%test_data%'"
            ];
            
            foreach ($tables as $table => $condition) {
                try {
                    $stmt = $this->pdo->prepare("DELETE FROM $table WHERE $condition");
                    $stmt->execute();
                    $deleted = $stmt->rowCount();
                    echo "   ✅ Removed $deleted test records from $table\n";
                } catch (PDOException $e) {
                    echo "   ❌ Error cleaning $table: " . $e->getMessage() . "\n";
                }
            }
            
        } catch (Exception $e) {
            echo "   ❌ Error during cleanup: " . $e->getMessage() . "\n";
        }
    }
}

// Main execution
if (php_sapi_name() === 'cli') {
    $tester = new SecurityTester();
    
    // Check command line arguments
    $options = getopt("", ["cleanup", "report-only", "help"]);
    
    if (isset($options['help'])) {
        echo "Enhanced Security Testing Script\n";
        echo "Usage: php test_enhanced_security.php [options]\n";
        echo "Options:\n";
        echo "  --cleanup      Clean up test data after running tests\n";
        echo "  --report-only  Only generate report, don't run tests\n";
        echo "  --help         Show this help message\n";
        exit(0);
    }
    
    if (isset($options['report-only'])) {
        $tester->generateTestReport();
    } else {
        $tester->runAllTests();
        $tester->generateTestReport();
        
        if (isset($options['cleanup'])) {
            $tester->cleanupTestData();
        }
    }
    
    echo "\n💡 Tips:\n";
    echo "- Run with --cleanup to remove test data\n";
    echo "- Run with --report-only to just see current stats\n";
    echo "- Check your Laravel logs for additional details\n";
    echo "- Use the web interface to test user interactions\n";
    
} else {
    echo "This script should be run from the command line.\n";
    echo "Usage: php test_enhanced_security.php\n";
}

?>

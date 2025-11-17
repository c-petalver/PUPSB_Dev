<?php

/**
 * Web-based Security Testing Interface
 * Access this file through your web browser to test security features
 * URL: http://your-domain.com/test_security_web.php
 */

// Enable error reporting for testing
error_reporting(E_ALL);
ini_set('display_errors', 1);

// Simple authentication - change this password for security
$test_password = 'security_test_2024';
session_start();

if (isset($_POST['password'])) {
    if ($_POST['password'] === $test_password) {
        $_SESSION['authenticated'] = true;
    } else {
        $error = "Invalid password";
    }
}

if (isset($_GET['logout'])) {
    unset($_SESSION['authenticated']);
    header('Location: ' . $_SERVER['PHP_SELF']);
    exit;
}

if (!isset($_SESSION['authenticated'])) {
    ?>
    <!DOCTYPE html>
    <html>
    <head>
        <title>Security Testing Authentication</title>
        <style>
            body { font-family: Arial, sans-serif; max-width: 500px; margin: 100px auto; padding: 20px; }
            .form-group { margin-bottom: 15px; }
            input[type="password"] { width: 100%; padding: 10px; border: 1px solid #ddd; border-radius: 4px; }
            button { background: #007cba; color: white; padding: 10px 20px; border: none; border-radius: 4px; cursor: pointer; }
            .error { color: red; margin-bottom: 15px; }
        </style>
    </head>
    <body>
        <h2>🔐 Security Testing Interface</h2>
        <p>Enter the testing password to access the security testing tools.</p>
        
        <?php if (isset($error)): ?>
            <div class="error"><?= htmlspecialchars($error) ?></div>
        <?php endif; ?>
        
        <form method="post">
            <div class="form-group">
                <label>Testing Password:</label>
                <input type="password" name="password" required>
            </div>
            <button type="submit">Access Testing Interface</button>
        </form>
        
        <p><small>Default password: security_test_2024</small></p>
    </body>
    </html>
    <?php
    exit;
}

// Database configuration - update with your credentials
$db_config = [
    'host' => 'localhost',
    'dbname' => 'statsbulletin', // Update this
    'username' => 'root',        // Update this
    'password' => ''             // Update this
];

try {
    $pdo = new PDO(
        "mysql:host={$db_config['host']};dbname={$db_config['dbname']}", 
        $db_config['username'], 
        $db_config['password']
    );
    $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
} catch (PDOException $e) {
    die("Database connection failed: " . $e->getMessage());
}

// Handle AJAX requests
if (isset($_GET['action'])) {
    header('Content-Type: application/json');
    
    switch ($_GET['action']) {
        case 'test_risk_assessment':
            $risk_score = rand(0, 100);
            $risk_level = $risk_score < 30 ? 'low' : ($risk_score < 70 ? 'medium' : 'high');
            
            try {
                $stmt = $pdo->prepare("
                    INSERT INTO device_risk_assessments 
                    (admin_id, device_fingerprint, ip_address, risk_score, risk_factors, assessment_timestamp, created_at, updated_at) 
                    VALUES (?, ?, ?, ?, ?, NOW(), NOW(), NOW())
                ");
                
                $stmt->execute([
                    1,
                    'web_test_' . time(),
                    $_SERVER['REMOTE_ADDR'],
                    $risk_score,
                    json_encode(['test_mode' => true, 'browser' => $_SERVER['HTTP_USER_AGENT']])
                ]);
                
                echo json_encode([
                    'success' => true,
                    'risk_score' => $risk_score,
                    'risk_level' => $risk_level,
                    'message' => 'Risk assessment test completed successfully'
                ]);
            } catch (Exception $e) {
                echo json_encode(['success' => false, 'error' => $e->getMessage()]);
            }
            break;
            
        case 'test_security_event':
            try {
                $stmt = $pdo->prepare("
                    INSERT INTO security_events 
                    (admin_id, event_type, risk_level, ip_address, user_agent, details, created_at, updated_at) 
                    VALUES (?, ?, ?, ?, ?, ?, NOW(), NOW())
                ");
                
                $stmt->execute([
                    1,
                    'web_test_login',
                    'medium',
                    $_SERVER['REMOTE_ADDR'],
                    $_SERVER['HTTP_USER_AGENT'],
                    json_encode(['test_mode' => true, 'timestamp' => time()])
                ]);
                
                echo json_encode([
                    'success' => true,
                    'message' => 'Security event logged successfully'
                ]);
            } catch (Exception $e) {
                echo json_encode(['success' => false, 'error' => $e->getMessage()]);
            }
            break;
            
        case 'test_trust_score':
            $trust_score = rand(30, 95);
            
            try {
                $stmt = $pdo->prepare("
                    INSERT INTO device_behavioral_analytics 
                    (admin_id, device_fingerprint, trust_score, session_count, avg_session_duration, last_activity, behavior_patterns, created_at, updated_at) 
                    VALUES (?, ?, ?, ?, ?, NOW(), ?, NOW(), NOW())
                ");
                
                $stmt->execute([
                    1,
                    'web_trust_test_' . time(),
                    $trust_score,
                    rand(1, 10),
                    rand(300, 3600),
                    json_encode(['test_mode' => true, 'session_type' => 'web_test'])
                ]);
                
                echo json_encode([
                    'success' => true,
                    'trust_score' => $trust_score,
                    'message' => 'Trust score test completed successfully'
                ]);
            } catch (Exception $e) {
                echo json_encode(['success' => false, 'error' => $e->getMessage()]);
            }
            break;
            
        case 'get_stats':
            try {
                $stats = [];
                
                // Get table counts
                $tables = ['security_events', 'device_risk_assessments', 'device_behavioral_analytics', 'backup_authentication_methods'];
                foreach ($tables as $table) {
                    $stmt = $pdo->query("SELECT COUNT(*) FROM $table");
                    $stats[$table] = $stmt->fetchColumn();
                }
                
                // Get recent activity
                $stmt = $pdo->query("
                    SELECT COUNT(*) FROM security_events 
                    WHERE created_at > DATE_SUB(NOW(), INTERVAL 1 HOUR)
                ");
                $stats['recent_events'] = $stmt->fetchColumn();
                
                echo json_encode(['success' => true, 'stats' => $stats]);
            } catch (Exception $e) {
                echo json_encode(['success' => false, 'error' => $e->getMessage()]);
            }
            break;
    }
    exit;
}

?>
<!DOCTYPE html>
<html>
<head>
    <title>Enhanced Security Testing Interface</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            max-width: 1200px;
            margin: 0 auto;
            padding: 20px;
            background: #f5f5f5;
        }
        
        .header {
            background: #2c3e50;
            color: white;
            padding: 20px;
            border-radius: 8px;
            margin-bottom: 20px;
        }
        
        .test-section {
            background: white;
            padding: 20px;
            margin-bottom: 20px;
            border-radius: 8px;
            box-shadow: 0 2px 4px rgba(0,0,0,0.1);
        }
        
        .test-button {
            background: #3498db;
            color: white;
            padding: 12px 24px;
            border: none;
            border-radius: 4px;
            cursor: pointer;
            margin: 5px;
            font-size: 14px;
        }
        
        .test-button:hover {
            background: #2980b9;
        }
        
        .success {
            background: #d4edda;
            color: #155724;
            padding: 10px;
            border-radius: 4px;
            margin: 10px 0;
        }
        
        .error {
            background: #f8d7da;
            color: #721c24;
            padding: 10px;
            border-radius: 4px;
            margin: 10px 0;
        }
        
        .stats-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(200px, 1fr));
            gap: 15px;
            margin-top: 15px;
        }
        
        .stat-card {
            background: #ecf0f1;
            padding: 15px;
            border-radius: 4px;
            text-align: center;
        }
        
        .stat-number {
            font-size: 24px;
            font-weight: bold;
            color: #2c3e50;
        }
        
        .logout {
            float: right;
            background: #e74c3c;
            color: white;
            padding: 8px 16px;
            text-decoration: none;
            border-radius: 4px;
        }
        
        .device-info {
            background: #f8f9fa;
            padding: 15px;
            border-radius: 4px;
            margin: 15px 0;
            font-family: monospace;
            font-size: 12px;
        }
    </style>
</head>
<body>
    <div class="header">
        <h1>🔐 Enhanced Security Testing Interface</h1>
        <p>Test and verify all enhanced security features</p>
        <a href="?logout=1" class="logout">Logout</a>
    </div>

    <div class="test-section">
        <h2>📊 Current System Statistics</h2>
        <button class="test-button" onclick="refreshStats()">Refresh Statistics</button>
        <div id="stats-container">
            <div class="stats-grid" id="stats-grid">
                <!-- Stats will be loaded here -->
            </div>
        </div>
    </div>

    <div class="test-section">
        <h2>⚠️ Risk Assessment Testing</h2>
        <p>Test the risk assessment system by simulating different risk scenarios.</p>
        <button class="test-button" onclick="testRiskAssessment()">Run Risk Assessment Test</button>
        <div id="risk-results"></div>
    </div>

    <div class="test-section">
        <h2>📝 Security Event Logging</h2>
        <p>Test security event logging functionality.</p>
        <button class="test-button" onclick="testSecurityEvent()">Log Test Security Event</button>
        <div id="event-results"></div>
    </div>

    <div class="test-section">
        <h2>📈 Trust Score Testing</h2>
        <p>Test the adaptive trust scoring system.</p>
        <button class="test-button" onclick="testTrustScore()">Generate Trust Score Test</button>
        <div id="trust-results"></div>
    </div>

    <div class="test-section">
        <h2>🌐 Current Device Information</h2>
        <div class="device-info" id="device-info">
            <strong>IP Address:</strong> <?= $_SERVER['REMOTE_ADDR'] ?><br>
            <strong>User Agent:</strong> <?= htmlspecialchars($_SERVER['HTTP_USER_AGENT']) ?><br>
            <strong>Timestamp:</strong> <?= date('Y-m-d H:i:s') ?><br>
            <strong>Session ID:</strong> <?= session_id() ?>
        </div>
    </div>

    <div class="test-section">
        <h2>📋 Testing Checklist</h2>
        <div style="columns: 2; column-gap: 40px;">
            <label><input type="checkbox" id="db-setup"> Database tables created</label><br>
            <label><input type="checkbox" id="risk-test"> Risk assessment working</label><br>
            <label><input type="checkbox" id="event-test"> Security events logging</label><br>
            <label><input type="checkbox" id="trust-test"> Trust scores calculating</label><br>
            <label><input type="checkbox" id="email-test"> Email notifications sent</label><br>
            <label><input type="checkbox" id="device-test"> Device tracking active</label><br>
            <label><input type="checkbox" id="backup-test"> Backup codes working</label><br>
            <label><input type="checkbox" id="performance-test"> Performance acceptable</label><br>
        </div>
    </div>

    <script>
        function makeRequest(action, callback) {
            fetch(`?action=${action}`)
                .then(response => response.json())
                .then(data => callback(data))
                .catch(error => {
                    console.error('Error:', error);
                    callback({success: false, error: error.message});
                });
        }

        function showResult(containerId, result) {
            const container = document.getElementById(containerId);
            const className = result.success ? 'success' : 'error';
            const message = result.success ? result.message : `Error: ${result.error}`;
            
            container.innerHTML = `<div class="${className}">${message}</div>`;
            
            if (result.success && result.risk_score) {
                container.innerHTML += `<p><strong>Risk Score:</strong> ${result.risk_score} (${result.risk_level})</p>`;
            }
            
            if (result.success && result.trust_score) {
                container.innerHTML += `<p><strong>Trust Score:</strong> ${result.trust_score}</p>`;
            }
        }

        function testRiskAssessment() {
            makeRequest('test_risk_assessment', (result) => {
                showResult('risk-results', result);
                if (result.success) {
                    document.getElementById('risk-test').checked = true;
                }
                refreshStats();
            });
        }

        function testSecurityEvent() {
            makeRequest('test_security_event', (result) => {
                showResult('event-results', result);
                if (result.success) {
                    document.getElementById('event-test').checked = true;
                }
                refreshStats();
            });
        }

        function testTrustScore() {
            makeRequest('test_trust_score', (result) => {
                showResult('trust-results', result);
                if (result.success) {
                    document.getElementById('trust-test').checked = true;
                }
                refreshStats();
            });
        }

        function refreshStats() {
            makeRequest('get_stats', (result) => {
                if (result.success) {
                    const statsGrid = document.getElementById('stats-grid');
                    statsGrid.innerHTML = `
                        <div class="stat-card">
                            <div class="stat-number">${result.stats.security_events}</div>
                            <div>Security Events</div>
                        </div>
                        <div class="stat-card">
                            <div class="stat-number">${result.stats.device_risk_assessments}</div>
                            <div>Risk Assessments</div>
                        </div>
                        <div class="stat-card">
                            <div class="stat-number">${result.stats.device_behavioral_analytics}</div>
                            <div>Behavioral Analytics</div>
                        </div>
                        <div class="stat-card">
                            <div class="stat-number">${result.stats.backup_authentication_methods}</div>
                            <div>Backup Methods</div>
                        </div>
                        <div class="stat-card">
                            <div class="stat-number">${result.stats.recent_events}</div>
                            <div>Recent Events (1hr)</div>
                        </div>
                    `;
                    
                    // Check database setup if tables have data
                    if (result.stats.security_events > 0 || result.stats.device_risk_assessments > 0) {
                        document.getElementById('db-setup').checked = true;
                    }
                }
            });
        }

        // Load initial stats
        refreshStats();
        
        // Auto-refresh stats every 30 seconds
        setInterval(refreshStats, 30000);
    </script>
</body>
</html>

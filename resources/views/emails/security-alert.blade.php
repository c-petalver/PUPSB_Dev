<!DOCTYPE html>
<html>
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Security Alert - StatsBulletin</title>
    <style>
        body {
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            line-height: 1.6;
            color: #333;
            background-color: #f8f9fa;
            margin: 0;
            padding: 20px;
        }
        .container {
            max-width: 600px;
            margin: 0 auto;
            background: white;
            border-radius: 8px;
            box-shadow: 0 2px 10px rgba(0,0,0,0.1);
            overflow: hidden;
        }
        .header {
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            color: white;
            padding: 30px;
            text-align: center;
        }
        .severity-critical { background: linear-gradient(135deg, #dc3545 0%, #c82333 100%); }
        .severity-high { background: linear-gradient(135deg, #fd7e14 0%, #e55d12 100%); }
        .severity-medium { background: linear-gradient(135deg, #ffc107 0%, #e0a800 100%); }
        .severity-low { background: linear-gradient(135deg, #28a745 0%, #1e7e34 100%); }
        
        .header h1 {
            margin: 0;
            font-size: 24px;
            font-weight: 600;
        }
        .content {
            padding: 30px;
        }
        .alert-icon {
            font-size: 48px;
            margin-bottom: 15px;
            display: block;
        }
        .alert-details {
            background: #f8f9fa;
            border-left: 4px solid #667eea;
            padding: 20px;
            margin: 20px 0;
            border-radius: 4px;
        }
        .detail-item {
            margin: 10px 0;
            display: flex;
            align-items: center;
        }
        .detail-label {
            font-weight: 600;
            min-width: 120px;
            color: #495057;
        }
        .detail-value {
            color: #212529;
        }
        .risk-score {
            display: inline-block;
            padding: 4px 12px;
            border-radius: 20px;
            font-weight: 600;
            font-size: 14px;
            color: white;
        }
        .risk-low { background: #28a745; }
        .risk-medium { background: #ffc107; color: #212529; }
        .risk-high { background: #fd7e14; }
        .risk-critical { background: #dc3545; }
        
        .actions {
            background: #e9ecef;
            padding: 25px;
            border-radius: 8px;
            margin: 25px 0;
        }
        .actions h3 {
            margin-top: 0;
            color: #495057;
            font-size: 18px;
        }
        .action-list {
            list-style: none;
            padding: 0;
            margin: 15px 0;
        }
        .action-list li {
            padding: 8px 0;
            border-bottom: 1px solid #dee2e6;
        }
        .action-list li:last-child {
            border-bottom: none;
        }
        .action-list li:before {
            content: "→";
            color: #667eea;
            font-weight: bold;
            margin-right: 10px;
        }
        .button {
            display: inline-block;
            padding: 12px 24px;
            background: #667eea;
            color: white;
            text-decoration: none;
            border-radius: 6px;
            font-weight: 600;
            margin: 10px 10px 10px 0;
            transition: background 0.3s;
        }
        .button:hover {
            background: #5a6fd8;
        }
        .button-danger {
            background: #dc3545;
        }
        .button-danger:hover {
            background: #c82333;
        }
        .footer {
            background: #f8f9fa;
            padding: 20px 30px;
            text-align: center;
            color: #6c757d;
            font-size: 14px;
            border-top: 1px solid #dee2e6;
        }
        .timestamp {
            background: #e9ecef;
            padding: 10px 15px;
            border-radius: 4px;
            font-family: 'Courier New', monospace;
            font-size: 13px;
            color: #495057;
            text-align: center;
            margin: 20px 0;
        }
    </style>
</head>
<body>
    <div class="container">
        <div class="header severity-{{ strtolower($severity) }}">
            <span class="alert-icon">⚠️</span>
            <h1>Security Alert</h1>
            <p style="margin: 10px 0 0 0; opacity: 0.9;">
                {{ $this->getAlertTitle($alertType) }}
            </p>
        </div>

        <div class="content">
            <p>Hello {{ $admin->first_name }},</p>
            
            <p>We detected a security event on your StatsBulletin account that requires your attention.</p>

            <div class="alert-details">
                <h3 style="margin-top: 0; color: #495057;">Event Details</h3>
                
                @if($alertType === 'high_risk_login')
                    <div class="detail-item">
                        <span class="detail-label">Risk Score:</span>
                        <span class="detail-value">
                            <span class="risk-score risk-{{ $this->getRiskClass($alertData['risk_score']) }}">
                                {{ $alertData['risk_score'] }}/100
                            </span>
                        </span>
                    </div>
                    <div class="detail-item">
                        <span class="detail-label">IP Address:</span>
                        <span class="detail-value">{{ $alertData['ip_address'] }}</span>
                    </div>
                    <div class="detail-item">
                        <span class="detail-label">Location:</span>
                        <span class="detail-value">{{ $alertData['location'] }}</span>
                    </div>
                    @if(!empty($alertData['risk_factors']))
                        <div class="detail-item">
                            <span class="detail-label">Risk Factors:</span>
                            <span class="detail-value">{{ implode(', ', array_keys($alertData['risk_factors'])) }}</span>
                        </div>
                    @endif
                
                @elseif($alertType === 'impossible_travel')
                    <div class="detail-item">
                        <span class="detail-label">Previous Location:</span>
                        <span class="detail-value">{{ $alertData['previous_location'] }}</span>
                    </div>
                    <div class="detail-item">
                        <span class="detail-label">Current Location:</span>
                        <span class="detail-value">{{ $alertData['current_location'] }}</span>
                    </div>
                    <div class="detail-item">
                        <span class="detail-label">Distance:</span>
                        <span class="detail-value">{{ $alertData['distance'] }} km</span>
                    </div>
                    <div class="detail-item">
                        <span class="detail-label">Time Between:</span>
                        <span class="detail-value">{{ $alertData['time_difference'] }} minutes</span>
                    </div>
                    <div class="detail-item">
                        <span class="detail-label">Travel Speed:</span>
                        <span class="detail-value">{{ $alertData['speed'] }} km/h</span>
                    </div>
                
                @elseif($alertType === 'new_device_added')
                    <div class="detail-item">
                        <span class="detail-label">Device:</span>
                        <span class="detail-value">{{ $alertData['device_info'] }}</span>
                    </div>
                    <div class="detail-item">
                        <span class="detail-label">IP Address:</span>
                        <span class="detail-value">{{ $alertData['ip_address'] }}</span>
                    </div>
                    <div class="detail-item">
                        <span class="detail-label">Location:</span>
                        <span class="detail-value">{{ $alertData['location'] }}</span>
                    </div>
                    @if(isset($alertData['risk_score']))
                        <div class="detail-item">
                            <span class="detail-label">Risk Score:</span>
                            <span class="detail-value">
                                <span class="risk-score risk-{{ $this->getRiskClass($alertData['risk_score']) }}">
                                    {{ $alertData['risk_score'] }}/100
                                </span>
                            </span>
                        </div>
                    @endif
                @endif
            </div>

            <div class="timestamp">
                Event Time: {{ $timestamp }}
            </div>

            <div class="actions">
                <h3>Immediate Actions Required</h3>
                <ul class="action-list">
                    <li>Review your recent account activity</li>
                    <li>Check your trusted devices list</li>
                    <li>Verify this activity was authorized by you</li>
                    @if($severity === 'HIGH' || $severity === 'CRITICAL')
                        <li>Consider changing your password immediately</li>
                        <li>Enable additional security measures</li>
                    @endif
                </ul>

                <div style="text-align: center; margin-top: 25px;">
                    <a href="{{ url('/admin/security') }}" class="button">
                        Review Security Settings
                    </a>
                    <a href="{{ url('/admin/security/trusted-devices') }}" class="button">
                        Manage Devices
                    </a>
                    @if($severity === 'HIGH' || $severity === 'CRITICAL')
                        <a href="{{ url('/admin/security/change-password') }}" class="button button-danger">
                            Change Password
                        </a>
                    @endif
                </div>
            </div>

            <p style="margin-top: 30px; padding-top: 20px; border-top: 1px solid #dee2e6; color: #6c757d;">
                <strong>Important:</strong> If you did not authorize this activity, please take immediate action to secure your account. If you believe this is a false alarm, you can mark it as such in your security dashboard.
            </p>
        </div>

        <div class="footer">
            <p style="margin: 0;">
                This security alert was generated automatically by StatsBulletin.<br>
                For questions or concerns, please contact our support team.
            </p>
        </div>
    </div>
</body>
</html>

@php
function getAlertTitle($alertType) {
    $titles = [
        'high_risk_login' => 'High-risk login attempt detected',
        'impossible_travel' => 'Impossible travel pattern detected',
        'new_device_added' => 'New device added to your account',
        'security_violation' => 'Security violation detected',
        'suspicious_activity' => 'Suspicious activity detected',
        'device_blocked' => 'Device access has been blocked',
        'anomaly_detected' => 'Unusual activity pattern detected',
    ];
    return $titles[$alertType] ?? 'Security event occurred';
}

function getRiskClass($score) {
    if ($score >= 80) return 'critical';
    if ($score >= 60) return 'high';
    if ($score >= 40) return 'medium';
    return 'low';
}
@endphp

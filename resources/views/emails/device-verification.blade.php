<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>New Device Login Detected</title>
    <style>
        body {
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            line-height: 1.6;
            color: #333;
            max-width: 600px;
            margin: 0 auto;
            background-color: #f4f4f4;
            padding: 20px;
        }
        .container {
            background: white;
            padding: 40px;
            border-radius: 10px;
            box-shadow: 0 0 20px rgba(0,0,0,0.1);
        }
        .header {
            text-align: center;
            margin-bottom: 30px;
            padding-bottom: 20px;
            border-bottom: 2px solid #e9ecef;
        }
        .logo {
            font-size: 24px;
            font-weight: bold;
            color: #007bff;
            margin-bottom: 10px;
        }
        .security-badge {
            display: inline-block;
            background: linear-gradient(135deg, #dc3545, #c82333);
            color: white;
            padding: 8px 16px;
            border-radius: 20px;
            font-size: 12px;
            font-weight: bold;
            text-transform: uppercase;
            letter-spacing: 1px;
        }
        .alert-container {
            background: linear-gradient(135deg, #fff3cd, #ffeaa7);
            border: 1px solid #ffd700;
            color: #856404;
            text-align: center;
            padding: 20px;
            border-radius: 8px;
            margin: 20px 0;
        }
        .alert-icon {
            font-size: 48px;
            margin-bottom: 10px;
        }
        .device-info {
            background: #f8f9fa;
            border: 1px solid #dee2e6;
            padding: 20px;
            border-radius: 8px;
            margin: 20px 0;
        }
        .device-info h3 {
            margin-top: 0;
            color: #495057;
            font-size: 18px;
        }
        .info-row {
            display: flex;
            justify-content: space-between;
            padding: 8px 0;
            border-bottom: 1px solid #e9ecef;
        }
        .info-row:last-child {
            border-bottom: none;
        }
        .info-label {
            font-weight: bold;
            color: #6c757d;
            flex: 1;
        }
        .info-value {
            flex: 2;
            text-align: right;
        }
        .action-buttons {
            text-align: center;
            margin: 30px 0;
        }
        .btn {
            display: inline-block;
            padding: 12px 30px;
            margin: 0 10px;
            text-decoration: none;
            border-radius: 6px;
            font-weight: bold;
            font-size: 16px;
            transition: all 0.3s ease;
            cursor: pointer;
            border: none;
        }
        .btn-approve {
            background: linear-gradient(135deg, #28a745, #20c997);
            color: white;
        }
        .btn-approve:hover {
            background: linear-gradient(135deg, #218838, #17a2b8);
            transform: translateY(-2px);
            box-shadow: 0 4px 12px rgba(40, 167, 69, 0.3);
        }
        .btn-deny {
            background: linear-gradient(135deg, #dc3545, #c82333);
            color: white;
        }
        .btn-deny:hover {
            background: linear-gradient(135deg, #c82333, #bd2130);
            transform: translateY(-2px);
            box-shadow: 0 4px 12px rgba(220, 53, 69, 0.3);
        }
        .security-info {
            background: #e7f3ff;
            border-left: 4px solid #007bff;
            padding: 15px;
            margin: 20px 0;
            border-radius: 0 6px 6px 0;
        }
        .footer {
            text-align: center;
            margin-top: 30px;
            padding-top: 20px;
            border-top: 2px solid #e9ecef;
            color: #6c757d;
            font-size: 14px;
        }
        .timestamp {
            background: #f1f3f4;
            padding: 10px;
            border-radius: 6px;
            font-family: 'Courier New', monospace;
            font-size: 14px;
            margin: 10px 0;
        }
        @media (max-width: 600px) {
            body {
                padding: 10px;
            }
            .container {
                padding: 20px;
            }
            .btn {
                display: block;
                margin: 10px 0;
                width: 100%;
                box-sizing: border-box;
            }
            .info-row {
                flex-direction: column;
            }
            .info-value {
                text-align: left;
                margin-top: 5px;
            }
        }
    </style>
</head>
<body>
    <div class="container">
        <div class="header">
            <div class="logo">{{ config('app.name', 'StatsBulletin') }}</div>
            <div class="security-badge">Security Alert</div>
        </div>

        <div class="alert-container">
            <div class="alert-icon">🔐</div>
            <h2>New Device Login Detected</h2>
            <p>We detected a login attempt from a device we don't recognize.</p>
        </div>

        <p>Hello <strong>{{ $admin->first_name }} {{ $admin->last_name }}</strong>,</p>

        <p>Someone just attempted to sign in to your account from a new device. If this was you, please click "This Was Me" below to verify this device. If this wasn't you, please click "This Wasn't Me" to deny access and secure your account.</p>

        <div class="device-info">
            <h3>📱 Device Information</h3>
            <div class="info-row">
                <span class="info-label">Device:</span>
                <span class="info-value">{{ $deviceInfo['device'] }}</span>
            </div>
            <div class="info-row">
                <span class="info-label">Browser:</span>
                <span class="info-value">{{ $deviceInfo['browser'] }}</span>
            </div>
            <div class="info-row">
                <span class="info-label">Platform:</span>
                <span class="info-value">{{ $deviceInfo['platform'] }}</span>
            </div>
            <div class="info-row">
                <span class="info-label">IP Address:</span>
                <span class="info-value">{{ $ipAddress }}</span>
            </div>
            <div class="info-row">
                <span class="info-label">Location:</span>
                <span class="info-value">{{ $location }}</span>
            </div>
            <div class="info-row">
                <span class="info-label">Time:</span>
                <span class="info-value">{{ $timestamp }}</span>
            </div>
        </div>

        <div class="action-buttons">
            <a href="{{ $approveUrl }}" class="btn btn-approve">✅ This Was Me</a>
            <a href="{{ $denyUrl }}" class="btn btn-deny">❌ This Wasn't Me</a>
        </div>

        <div class="security-info">
            <h4>🔒 Security Information</h4>
            <ul>
                <li><strong>If this was you:</strong> Click "This Was Me" to trust this device for future logins.</li>
                <li><strong>If this wasn't you:</strong> Click "This Wasn't Me" immediately and consider changing your password.</li>
                <li><strong>No action needed if ignored:</strong> This verification link will expire automatically.</li>
            </ul>
        </div>

        <div class="timestamp">
            <strong>Verification Expires:</strong> {{ $expiresAt }}
        </div>

        <div class="footer">
            <p>If you're having trouble with the buttons above, copy and paste one of these URLs into your web browser:</p>
            <p><strong>Approve:</strong><br>{{ $approveUrl }}</p>
            <p><strong>Deny:</strong><br>{{ $denyUrl }}</p>
            
            <hr style="margin: 20px 0; border: none; border-top: 1px solid #e9ecef;">
            
            <p>This is an automated security notification from {{ config('app.name') }}.<br>
            If you did not attempt to log in, please contact your system administrator immediately.</p>
            
            <p style="font-size: 12px; color: #adb5bd;">
                For security reasons, do not forward this email to anyone.<br>
                This email was sent to {{ $admin->email }}
            </p>
        </div>
    </div>
</body>
</html>

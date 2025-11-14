<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Two-Factor Authentication Code</title>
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
            background: linear-gradient(135deg, #007bff, #0056b3);
            color: white;
            padding: 8px 16px;
            border-radius: 20px;
            font-size: 12px;
            font-weight: bold;
            text-transform: uppercase;
            letter-spacing: 1px;
        }
        .code-container {
            background: linear-gradient(135deg, #28a745, #20c997);
            color: white;
            text-align: center;
            padding: 30px;
            border-radius: 10px;
            margin: 30px 0;
            box-shadow: 0 4px 15px rgba(40, 167, 69, 0.3);
        }
        .verification-code {
            font-size: 36px;
            font-weight: bold;
            letter-spacing: 8px;
            margin: 15px 0;
            text-shadow: 0 2px 4px rgba(0,0,0,0.3);
        }
        .code-label {
            font-size: 14px;
            margin-bottom: 10px;
            opacity: 0.9;
        }
        .expiry-info {
            font-size: 12px;
            opacity: 0.8;
            margin-top: 10px;
        }
        .info-section {
            background: #f8f9fa;
            padding: 20px;
            border-radius: 8px;
            margin: 20px 0;
            border-left: 4px solid #007bff;
        }
        .security-tips {
            background: #fff3cd;
            border-left: 4px solid #ffc107;
            padding: 20px;
            border-radius: 8px;
            margin: 20px 0;
        }
        .login-details {
            font-size: 12px;
            color: #6c757d;
            background: #f8f9fa;
            padding: 15px;
            border-radius: 5px;
            margin: 20px 0;
        }
        .footer {
            text-align: center;
            margin-top: 30px;
            padding-top: 20px;
            border-top: 1px solid #e9ecef;
            color: #6c757d;
            font-size: 12px;
        }
        .icon {
            display: inline-block;
            width: 20px;
            height: 20px;
            margin-right: 8px;
            vertical-align: middle;
        }
        .warning {
            color: #dc3545;
            font-weight: bold;
        }
        .success {
            color: #28a745;
            font-weight: bold;
        }
        @media (max-width: 600px) {
            body { padding: 10px; }
            .container { padding: 20px; }
            .verification-code { 
                font-size: 28px; 
                letter-spacing: 4px; 
            }
        }
    </style>
</head>
<body>
    <div class="container">
        <div class="header">
            <div class="logo">🛡️ {{ config('app.name') }}</div>
            <div class="security-badge">🔐 Two-Factor Authentication</div>
        </div>

        <h2>Hello, {{ $admin->name }}!</h2>
        
        <p>A login attempt was made to your admin account. To complete the login process, please use the verification code below:</p>

        <div class="code-container">
            <div class="code-label">Your Verification Code</div>
            <div class="verification-code">{{ $code }}</div>
            <div class="expiry-info">⏰ Expires in {{ $expiresIn }} minutes</div>
        </div>

        <div class="info-section">
            <h3>📱 How to use this code:</h3>
            <ol>
                <li>Return to the login page on your browser</li>
                <li>Enter this 6-digit code in the verification field</li>
                <li>Click "Verify & Continue" to access your admin panel</li>
            </ol>
        </div>

        <div class="security-tips">
            <h3>🔒 Security Notice:</h3>
            <ul>
                <li><strong>Never share this code</strong> with anyone</li>
                <li>This code will expire in <strong>{{ $expiresIn }} minutes</strong></li>
                <li>If you didn't attempt to log in, <span class="warning">secure your account immediately</span></li>
                <li>This code can only be used once</li>
            </ul>
        </div>

        <div class="login-details">
            <h4>📍 Login Attempt Details:</h4>
            <p><strong>🕒 Time:</strong> {{ $timestamp }}</p>
            <p><strong>🌐 IP Address:</strong> {{ $ipAddress ?? 'Unknown' }}</p>
            <p><strong>💻 Device:</strong> {{ Str::limit($userAgent ?? 'Unknown', 100) }}</p>
        </div>

        <div class="info-section">
            <h3>❓ Didn't request this code?</h3>
            <p>If you didn't try to log in, someone may be trying to access your account. Please:</p>
            <ul>
                <li>Change your password immediately</li>
                <li>Contact your system administrator</li>
                <li>Review your account security settings</li>
            </ul>
        </div>

        <div class="footer">
            <p>This is an automated security email from {{ config('app.name') }}.</p>
            <p>For security reasons, please do not reply to this email.</p>
            <p><small>Generated on {{ $timestamp }}</small></p>
        </div>
    </div>
</body>
</html>

<!DOCTYPE html>
<html>
<head>
    <title>Reset Your Password</title>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <style>
        body {
            font-family: 'Arial', sans-serif;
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
            border-radius: 10px;
            box-shadow: 0 4px 6px rgba(0, 0, 0, 0.1);
            overflow: hidden;
        }
        .header {
            background: linear-gradient(135deg, #800000, #a00000);
            color: white;
            text-align: center;
            padding: 30px 20px;
        }
        .header h1 {
            margin: 0;
            font-size: 24px;
            font-weight: normal;
        }
        .content {
            padding: 30px;
        }
        .reset-button {
            display: inline-block;
            background: #800000;
            color: white;
            padding: 15px 30px;
            text-decoration: none;
            border-radius: 5px;
            font-weight: bold;
            margin: 20px 0;
            text-align: center;
        }
        .reset-button:hover {
            background: #a00000;
        }
        .info-box {
            background: #f8f9fa;
            border-left: 4px solid #800000;
            padding: 15px;
            margin: 20px 0;
        }
        .footer {
            background: #f8f9fa;
            padding: 20px;
            text-align: center;
            color: #666;
            font-size: 14px;
            border-top: 1px solid #e9ecef;
        }
    </style>
</head>
<body>
    <div class="container">
        <div class="header">
            <h1>🔒 Password Reset Request</h1>
        </div>
        
        <div class="content">
            <h2>Hello!</h2>
            
            <p>We received a request to reset the password for your {{ config('app.name') }} account associated with <strong>{{ $email }}</strong>.</p>
            
            <p>Click the button below to reset your password:</p>
            
            <div style="text-align: center;">
                <a href="{{ $resetUrl }}" class="reset-button">Reset My Password</a>
            </div>
            
            <div class="info-box">
                <strong>⏰ Important:</strong> This password reset link will expire in <strong>{{ $expiry }} minutes</strong> for your security.
            </div>
            
            <p>If the button above doesn't work, copy and paste the following link into your web browser:</p>
            <p style="word-break: break-all; background: #f8f9fa; padding: 10px; border-radius: 4px; font-family: monospace;">
                {{ $resetUrl }}
            </p>
            
            <hr style="border: none; border-top: 1px solid #eee; margin: 30px 0;">
            
            <p><strong>🛡️ Security Note:</strong> If you did not request a password reset, please ignore this email. Your password will remain unchanged.</p>
            
            <p>For security reasons, we recommend that you:</p>
            <ul>
                <li>Use a strong, unique password</li>
                <li>Don't share your password with anyone</li>
                <li>Contact support if you notice any suspicious activity</li>
            </ul>
        </div>
        
        <div class="footer">
            <p>This email was sent from {{ config('app.name') }}.</p>
            <p>If you have any questions, please contact our support team.</p>
        </div>
    </div>
</body>
</html>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>{{ $title }} - {{ config('app.name') }}</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css" rel="stylesheet">
    <style>
        body {
            background: linear-gradient(135deg, #f8f9fa 0%, #e9ecef 100%);
            min-height: 100vh;
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            display: flex;
            align-items: center;
            justify-content: center;
            padding: 20px;
        }
        
        .auth-container {
            background: white;
            border-radius: 24px;
            box-shadow: 0 20px 60px rgba(0, 0, 0, 0.1);
            padding: 60px 50px;
            max-width: 480px;
            width: 100%;
            text-align: center;
            position: relative;
            overflow: hidden;
        }
        
        .auth-container::before {
            content: '';
            position: absolute;
            top: 0;
            left: 0;
            right: 0;
            height: 4px;
            background: linear-gradient(90deg, #28a745, #20c997, #28a745);
            border-radius: 24px 24px 0 0;
        }
        
        .logo-container {
            margin-bottom: 30px;
        }
        
        .logo-circle {
            width: 120px;
            height: 120px;
            background: linear-gradient(135deg, #28a745, #20c997);
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            margin: 0 auto 20px;
            box-shadow: 0 10px 30px rgba(40, 167, 69, 0.3);
        }
        
        .logo-circle i {
            font-size: 3rem;
            color: white;
        }
        
        .auth-title {
            color: #2c3e50;
            font-size: 2.2rem;
            font-weight: 700;
            margin-bottom: 15px;
            line-height: 1.2;
        }
        
        .auth-subtitle {
            color: #6c757d;
            font-size: 1.1rem;
            margin-bottom: 40px;
            line-height: 1.5;
        }
        
        .device-info-card {
            background: #f8f9fa;
            border-radius: 16px;
            padding: 30px;
            margin: 30px 0;
            border: 1px solid #e9ecef;
        }
        
        .device-detail {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 15px;
            padding: 10px 0;
            border-bottom: 1px solid #e9ecef;
        }
        
        .device-detail:last-child {
            margin-bottom: 0;
            border-bottom: none;
        }
        
        .device-label {
            font-weight: 600;
            color: #495057;
            font-size: 0.95rem;
        }
        
        .device-value {
            color: #6c757d;
            font-size: 0.95rem;
            text-align: right;
            max-width: 60%;
            word-break: break-word;
        }
        
        .btn-success-custom {
            background: linear-gradient(135deg, #28a745, #20c997);
            border: none;
            border-radius: 16px;
            padding: 16px 40px;
            font-size: 1.1rem;
            font-weight: 600;
            color: white;
            text-decoration: none;
            display: inline-block;
            transition: all 0.3s ease;
            box-shadow: 0 8px 25px rgba(40, 167, 69, 0.3);
        }
        
        .btn-success-custom:hover {
            transform: translateY(-2px);
            box-shadow: 0 12px 35px rgba(40, 167, 69, 0.4);
            color: white;
            text-decoration: none;
        }
        
        .btn-secondary-custom {
            background: #6c757d;
            border: none;
            border-radius: 16px;
            padding: 16px 40px;
            font-size: 1.1rem;
            font-weight: 600;
            color: white;
            text-decoration: none;
            display: inline-block;
            transition: all 0.3s ease;
            margin-left: 15px;
        }
        
        .btn-secondary-custom:hover {
            background: #5a6268;
            transform: translateY(-2px);
            color: white;
            text-decoration: none;
        }
        
        .alert-success-custom {
            background: linear-gradient(135deg, #d4edda, #c3e6cb);
            border: 1px solid #28a745;
            border-radius: 16px;
            padding: 20px;
            margin-bottom: 30px;
            color: #155724;
        }
        
        .security-note {
            background: #fff3cd;
            border: 1px solid #ffc107;
            border-radius: 12px;
            padding: 20px;
            margin-top: 30px;
            color: #856404;
            font-size: 0.95rem;
        }
        
        .security-note i {
            color: #ffc107;
            margin-right: 10px;
        }
        
        @media (max-width: 576px) {
            .auth-container {
                padding: 40px 30px;
                margin: 10px;
            }
            
            .auth-title {
                font-size: 1.8rem;
            }
            
            .btn-success-custom,
            .btn-secondary-custom {
                padding: 14px 30px;
                font-size: 1rem;
                margin-left: 0;
                margin-top: 10px;
                width: 100%;
                display: block;
            }
        }
    </style>
</head>
<body>
            text-align: center;
            animation: slideUp 0.6s ease-out;
        }
        
        @keyframes slideUp {
            from {
                opacity: 0;
                transform: translateY(30px);
            }
            to {
                opacity: 1;
                transform: translateY(0);
            }
        }
        
        .success-icon,
        .error-icon {
            width: 80px;
            height: 80px;
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            margin: 0 auto 20px;
            font-size: 40px;
            animation: pulse 1.5s infinite;
        }
        
        .success-icon {
            background: linear-gradient(135deg, #4CAF50, #45a049);
            color: white;
        }
        
        .error-icon {
            background: linear-gradient(135deg, #f44336, #da190b);
            color: white;
        }
        
        @keyframes pulse {
            0% {
                transform: scale(1);
            }
            50% {
                transform: scale(1.05);
            }
            100% {
                transform: scale(1);
            }
        }
        
        h1 {
            color: #333;
            margin-bottom: 20px;
            font-size: 28px;
            font-weight: 600;
        }
        
        .message {
            color: #666;
            font-size: 16px;
            line-height: 1.6;
            margin-bottom: 30px;
        }
        
        .device-info {
            background: #f8f9fa;
            border: 1px solid #e9ecef;
            border-radius: 10px;
            padding: 20px;
            margin: 20px 0;
            text-align: left;
        }
        
        .device-info h3 {
            color: #495057;
            margin-bottom: 15px;
            font-size: 18px;
        }
        
        .info-item {
            display: flex;
            justify-content: space-between;
            padding: 8px 0;
            border-bottom: 1px solid #e9ecef;
        }
        
        .info-item:last-child {
            border-bottom: none;
        }
        
        .info-label {
            font-weight: 600;
            color: #6c757d;
        }
        
        .info-value {
            color: #495057;
        }
        
        .action-buttons {
            margin-top: 30px;
        }
        
        .btn {
            display: inline-block;
            padding: 12px 30px;
            margin: 0 10px;
            text-decoration: none;
            border-radius: 8px;
            font-weight: 600;
            font-size: 16px;
            transition: all 0.3s ease;
            border: none;
            cursor: pointer;
        }
        
        .btn-primary {
            background: linear-gradient(135deg, #007bff, #0056b3);
            color: white;
        }
        
        .btn-primary:hover {
            background: linear-gradient(135deg, #0056b3, #004085);
            transform: translateY(-2px);
            box-shadow: 0 8px 25px rgba(0, 123, 255, 0.3);
        }
        
        .btn-secondary {
            background: #6c757d;
            color: white;
        }
        
        .btn-secondary:hover {
            background: #545b62;
            transform: translateY(-2px);
            box-shadow: 0 8px 25px rgba(108, 117, 125, 0.3);
        }
        
        .security-note {
            background: #e7f3ff;
            border-left: 4px solid #007bff;
            padding: 15px;
            margin: 20px 0;
            border-radius: 0 8px 8px 0;
            text-align: left;
        }
        
        .security-note h4 {
            color: #007bff;
            margin-bottom: 10px;
            font-size: 16px;
        }
        
        .security-note p {
            color: #495057;
            font-size: 14px;
            margin: 0;
        }
        
        @media (max-width: 600px) {
            .container {
                padding: 30px 20px;
                margin: 10px;
            }
            
            h1 {
                font-size: 24px;
            }
            
            .btn {
                display: block;
                margin: 10px 0;
                width: 100%;
            }
            
            .info-item {
                flex-direction: column;
                align-items: flex-start;
            }
            
            .info-value {
                margin-top: 5px;
                font-weight: 500;
            }
        }
    </style>
</head>
<body>
    <div class="auth-container">
        <div class="logo-container">
            <div class="logo-circle">
                @if($action === 'approved')
                    <i class="fas fa-shield-check"></i>
                @else
                    <i class="fas fa-shield-times"></i>
                @endif
            </div>
        </div>
        
        <h1 class="auth-title">{{ $title }}</h1>
        <p class="auth-subtitle">{{ $message }}</p>
        
        @if($action === 'approved')
            <div class="alert-success-custom">
                <i class="fas fa-check-circle me-2"></i>
                <strong>Device Verified Successfully!</strong> Your device has been trusted for future logins.
            </div>
        @else
            <div class="alert alert-danger border-0" style="border-radius: 16px; background: linear-gradient(135deg, #f8d7da, #f5c6cb); border: 1px solid #dc3545; padding: 20px; margin-bottom: 30px; color: #721c24;">
                <i class="fas fa-exclamation-triangle me-2"></i>
                <strong>Verification Failed!</strong> Access from this device has been denied.
            </div>
        @endif
        
        @if(isset($device))
            <div class="device-info-card">
                <h4 class="mb-3" style="color: #495057; font-weight: 600;">
                    <i class="fas fa-desktop me-2"></i>Device Information
                </h4>
                
                <div class="device-detail">
                    <span class="device-label">
                        <i class="fas fa-info-circle me-2"></i>Device:
                    </span>
                    <span class="device-value">{{ $device->device_info }}</span>
                </div>
                
                <div class="device-detail">
                    <span class="device-label">
                        <i class="fas fa-globe me-2"></i>Browser:
                    </span>
                    <span class="device-value">{{ $device->browser ?: 'Unknown' }}</span>
                </div>
                
                <div class="device-detail">
                    <span class="device-label">
                        <i class="fas fa-laptop me-2"></i>Platform:
                    </span>
                    <span class="device-value">{{ $device->platform ?: 'Unknown' }}</span>
                </div>
                
                <div class="device-detail">
                    <span class="device-label">
                        <i class="fas fa-clock me-2"></i>Last Used:
                    </span>
                    <span class="device-value">
                        {{ $device->last_used_at ? $device->last_used_at->format('M j, Y \a\t g:i A') : 'Never' }}
                    </span>
                </div>
                
                <div class="device-detail">
                    <span class="device-label">
                        <i class="fas fa-shield-alt me-2"></i>Status:
                    </span>
                    <span class="device-value">
                        @if($action === 'approved')
                            <span style="color: #28a745; font-weight: 600;">
                                <i class="fas fa-check-circle me-1"></i>Trusted
                            </span>
                        @else
                            <span style="color: #dc3545; font-weight: 600;">
                                <i class="fas fa-times-circle me-1"></i>Access Denied
                            </span>
                        @endif
                    </span>
                </div>
            </div>
        @endif
        
        <div class="mt-4">
            <a href="{{ route('login') }}" class="btn-success-custom">
                <i class="fas fa-sign-in-alt me-2"></i>Continue to Login
            </a>
            @if($action === 'denied')
                <a href="mailto:admin@{{ request()->getHost() }}" class="btn-secondary-custom">
                    <i class="fas fa-envelope me-2"></i>Report Issue
                </a>
            @endif
        </div>
        
        @if($action === 'approved')
            <div class="security-note">
                <i class="fas fa-info-circle"></i>
                <strong>Security Note:</strong> This device has been added to your trusted devices list. 
                You won't need to verify it again for future logins unless you revoke its trust or it expires.
            </div>
        @else
            <div class="security-note" style="background: #fff3cd; border: 1px solid #dc3545; color: #721c24;">
                <i class="fas fa-exclamation-triangle" style="color: #dc3545;"></i>
                <strong>Security Alert:</strong> Access from this device has been denied. 
                If you didn't initiate this action, please contact your system administrator immediately.
            </div>
        @endif
        
        <div style="margin-top: 30px; padding-top: 20px; border-top: 1px solid #e9ecef; color: #6c757d; font-size: 0.9rem; text-align: center;">
            <p class="mb-0">{{ config('app.name') }} Security System<br>
            <small>{{ now()->format('F j, Y \a\t g:i A T') }}</small></p>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>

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
            background: linear-gradient(90deg, #dc3545, #c82333, #dc3545);
            border-radius: 24px 24px 0 0;
        }
        
        .logo-container {
            margin-bottom: 30px;
        }
        
        .logo-circle {
            width: 120px;
            height: 120px;
            background: linear-gradient(135deg, #dc3545, #c82333);
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            margin: 0 auto 20px;
            box-shadow: 0 10px 30px rgba(220, 53, 69, 0.3);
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
        
        .btn-primary-custom {
            background: linear-gradient(135deg, #007bff, #0056b3);
            border: none;
            border-radius: 16px;
            padding: 16px 40px;
            font-size: 1.1rem;
            font-weight: 600;
            color: white;
            text-decoration: none;
            display: inline-block;
            transition: all 0.3s ease;
            box-shadow: 0 8px 25px rgba(0, 123, 255, 0.3);
        }
        
        .btn-primary-custom:hover {
            transform: translateY(-2px);
            box-shadow: 0 12px 35px rgba(0, 123, 255, 0.4);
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
        
        .alert-danger-custom {
            background: linear-gradient(135deg, #f8d7da, #f5c6cb);
            border: 1px solid #dc3545;
            border-radius: 16px;
            padding: 20px;
            margin-bottom: 30px;
            color: #721c24;
        }
        
        .security-note {
            background: #fff3cd;
            border: 1px solid #dc3545;
            border-radius: 12px;
            padding: 20px;
            margin-top: 30px;
            color: #721c24;
            font-size: 0.95rem;
        }
        
        .security-note i {
            color: #dc3545;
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
            
            .btn-primary-custom,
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
            color: white;
            display: flex;
            align-items: center;
            justify-content: center;
            margin: 0 auto 20px;
            font-size: 40px;
            animation: shake 0.8s ease-in-out;
        }
        
        @keyframes shake {
            0%, 100% {
                transform: translateX(0);
            }
            25% {
                transform: translateX(-5px);
            }
            75% {
                transform: translateX(5px);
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
        
        .error-details {
            background: #fff5f5;
            border: 1px solid #fed7d7;
            border-radius: 10px;
            padding: 20px;
            margin: 20px 0;
            text-align: left;
        }
        
        .error-details h3 {
            color: #c53030;
            margin-bottom: 15px;
            font-size: 18px;
        }
        
        .error-details p {
            color: #4a5568;
            margin-bottom: 10px;
        }
        
        .error-details ul {
            color: #4a5568;
            padding-left: 20px;
        }
        
        .error-details li {
            margin-bottom: 5px;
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
        
        .help-section {
            background: #f8f9fa;
            border: 1px solid #e9ecef;
            border-radius: 10px;
            padding: 20px;
            margin: 20px 0;
            text-align: left;
        }
        
        .help-section h4 {
            color: #495057;
            margin-bottom: 15px;
            font-size: 16px;
        }
        
        .help-section p {
            color: #6c757d;
            font-size: 14px;
            margin-bottom: 10px;
        }
        
        .help-section a {
            color: #007bff;
            text-decoration: none;
        }
        
        .help-section a:hover {
            text-decoration: underline;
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
        }
    </style>
</head>
<body>
    <div class="auth-container">
        <div class="logo-container">
            <div class="logo-circle">
                <i class="fas fa-shield-times"></i>
            </div>
        </div>
        
        <h1 class="auth-title">{{ $title }}</h1>
        <p class="auth-subtitle">{{ $message }}</p>
        
        <div class="alert-danger-custom">
            <i class="fas fa-exclamation-triangle me-2"></i>
            <strong>Verification Failed!</strong> We couldn't verify this device.
        </div>
        
        <div class="card" style="border: none; border-radius: 16px; background: #f8f9fa;">
            <div class="card-body p-4">
                <h5 class="card-title text-danger mb-3">
                    <i class="fas fa-info-circle me-2"></i>What went wrong?
                </h5>
                <p class="text-muted mb-3">The device verification could not be completed. This might be because:</p>
                <ul class="list-unstyled text-muted">
                    <li class="mb-2">
                        <i class="fas fa-clock me-2 text-warning"></i>
                        The verification link has expired
                    </li>
                    <li class="mb-2">
                        <i class="fas fa-link me-2 text-warning"></i>
                        The verification link has already been used
                    </li>
                    <li class="mb-2">
                        <i class="fas fa-key me-2 text-warning"></i>
                        The verification token is invalid or corrupted
                    </li>
                    <li class="mb-0">
                        <i class="fas fa-bug me-2 text-warning"></i>
                        There was a technical issue with the verification system
                    </li>
                </ul>
            </div>
        </div>
        
        <div class="card mt-3" style="border: none; border-radius: 16px; background: #f8f9fa;">
            <div class="card-body p-4">
                <h5 class="card-title text-primary mb-3">
                    <i class="fas fa-lightbulb me-2"></i>What can you do?
                </h5>
                <div class="text-muted">
                    <p class="mb-2">
                        <strong><i class="fas fa-redo me-2"></i>Try logging in again:</strong> 
                        Go back to the login page and try again. A new verification email will be sent if needed.
                    </p>
                    <p class="mb-2">
                        <strong><i class="fas fa-envelope me-2"></i>Check your email:</strong> 
                        Look for the most recent device verification email and make sure you're clicking the correct link.
                    </p>
                    <p class="mb-0">
                        <strong><i class="fas fa-headset me-2"></i>Contact support:</strong> 
                        If you continue to have issues, please contact your system administrator for assistance.
                    </p>
                </div>
            </div>
        </div>
        
        <div class="mt-4">
            <a href="{{ route('login') }}" class="btn-primary-custom">
                <i class="fas fa-sign-in-alt me-2"></i>Try Login Again
            </a>
            <a href="mailto:admin@{{ request()->getHost() }}" class="btn-secondary-custom">
                <i class="fas fa-envelope me-2"></i>Contact Support
            </a>
        </div>
        
        <div class="security-note">
            <i class="fas fa-exclamation-triangle"></i>
            <strong>Security Alert:</strong> If you didn't attempt to verify a device, 
            please contact support immediately as this could indicate unauthorized access attempts.
        </div>
        
        <div style="margin-top: 30px; padding-top: 20px; border-top: 1px solid #e9ecef; color: #6c757d; font-size: 0.9rem; text-align: center;">
            <p class="mb-0">{{ config('app.name') }} Security System<br>
            <small>{{ now()->format('F j, Y \a\t g:i A T') }}</small></p>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>

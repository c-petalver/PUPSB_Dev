<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Reset Password - {{ config('app.name') }}</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css" rel="stylesheet">
    <style>
        body {
            background: linear-gradient(135deg, #f8f9fa 0%, #e9ecef 100%);
            min-height: 100vh;
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
        }
        .card {
            box-shadow: 0 10px 30px rgba(0, 0, 0, 0.15);
            border: none;
            border-radius: 15px;
            overflow: hidden;
        }
        .card-header {
            background: linear-gradient(135deg, #800000, #a00000);
            color: white;
            border-bottom: none;
            padding: 2rem 0;
        }
        .password-wrapper {
            position: relative;
        }
        .password-toggle {
            position: absolute;
            right: 15px;
            top: 50%;
            transform: translateY(-50%);
            cursor: pointer;
            color: #6c757d;
        }
        .password-toggle:hover {
            color: #495057;
        }
        .form-control:focus {
            border-color: #800000;
            box-shadow: 0 0 0 0.2rem rgba(128, 0, 0, 0.25);
        }
        .btn-primary {
            background: linear-gradient(135deg, #800000, #a00000);
            border: none;
            padding: 12px 0;
            font-weight: 600;
            letter-spacing: 0.5px;
        }
        .btn-primary:hover {
            background: linear-gradient(135deg, #a00000, #c00000);
            transform: translateY(-1px);
            box-shadow: 0 4px 8px rgba(0, 0, 0, 0.2);
        }
        .password-requirements {
            font-size: 0.875rem;
            margin-top: 0.5rem;
        }
        .requirement {
            color: #dc3545;
            transition: color 0.3s ease;
        }
        .requirement.valid {
            color: #28a745;
        }
        .requirement i {
            margin-right: 5px;
        }
        .strength-meter {
            height: 4px;
            background: #e9ecef;
            border-radius: 2px;
            margin-top: 0.5rem;
            overflow: hidden;
        }
        .strength-bar {
            height: 100%;
            width: 0%;
            transition: all 0.3s ease;
            border-radius: 2px;
        }
        .strength-weak { background: #dc3545; }
        .strength-medium { background: #ffc107; }
        .strength-strong { background: #28a745; }
    </style>
</head>
<body>
    <div class="container">
        <div class="row justify-content-center">
            <div class="col-md-6 col-lg-5">
                <div class="card mt-5">
                    <div class="card-header text-center">
                        <h4 class="mb-0">
                            <i class="fas fa-lock"></i>
                            Reset Your Password
                        </h4>
                        <p class="mb-0 mt-2 opacity-75">Enter your new password below</p>
                    </div>
                    <div class="card-body p-4">
                        @if($errors->any())
                            <div class="alert alert-danger alert-dismissible fade show" role="alert">
                                <i class="fas fa-exclamation-triangle"></i>
                                <strong>Error!</strong>
                                <ul class="mb-0 mt-2">
                                    @foreach($errors->all() as $error)
                                        <li>{{ $error }}</li>
                                    @endforeach
                                </ul>
                                <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                            </div>
                        @endif

                        <form method="POST" action="{{ route('password.update') }}" id="resetForm">
                            @csrf
                            <input type="hidden" name="token" value="{{ $token }}">
                            <input type="hidden" name="email" value="{{ $email }}">

                            <div class="mb-3">
                                <label class="form-label fw-bold">
                                    <i class="fas fa-envelope"></i> Email Address
                                </label>
                                <input type="email" 
                                       class="form-control bg-light" 
                                       value="{{ $email }}" 
                                       readonly>
                                <small class="text-muted">This is the email address for password reset</small>
                            </div>

                            <div class="mb-3">
                                <label class="form-label fw-bold">
                                    <i class="fas fa-key"></i> New Password
                                </label>
                                <div class="password-wrapper">
                                    <input type="password" 
                                           class="form-control @error('password') is-invalid @enderror" 
                                           name="password" 
                                           id="password"
                                           placeholder="Enter your new password"
                                           required>
                                    <i class="fas fa-eye password-toggle" onclick="togglePassword('password')"></i>
                                </div>
                                
                                @error('password')
                                    <div class="invalid-feedback d-block">
                                        <i class="fas fa-exclamation-triangle"></i> {{ $message }}
                                    </div>
                                @enderror
                                
                                <!-- Same Password Warning -->
                                <div class="alert alert-warning mt-2 d-none" id="samePasswordWarning">
                                    <i class="fas fa-exclamation-triangle"></i>
                                    <strong>Security Notice:</strong> Your new password cannot be the same as your current password. Please choose a different password for security reasons.
                                </div>
                                
                                <!-- Password Strength Meter -->
                                <div class="strength-meter">
                                    <div class="strength-bar" id="strengthBar"></div>
                                </div>
                                <small class="text-muted" id="strengthText">Password strength will appear here</small>
                                
                                <!-- Password Requirements -->
                                <div class="password-requirements">
                                    <div class="requirement" id="req-length">
                                        <i class="fas fa-times"></i> At least 8 characters
                                    </div>
                                    <div class="requirement" id="req-upper">
                                        <i class="fas fa-times"></i> At least one uppercase letter
                                    </div>
                                    <div class="requirement" id="req-lower">
                                        <i class="fas fa-times"></i> At least one lowercase letter
                                    </div>
                                    <div class="requirement" id="req-number">
                                        <i class="fas fa-times"></i> At least one number
                                    </div>
                                    <div class="requirement" id="req-different">
                                        <i class="fas fa-times"></i> Different from current password
                                    </div>
                                </div>
                            </div>

                            <div class="mb-4">
                                <label class="form-label fw-bold">
                                    <i class="fas fa-key"></i> Confirm New Password
                                </label>
                                <div class="password-wrapper">
                                    <input type="password" 
                                           class="form-control" 
                                           name="password_confirmation" 
                                           id="password_confirmation"
                                           placeholder="Confirm your new password"
                                           required>
                                    <i class="fas fa-eye password-toggle" onclick="togglePassword('password_confirmation')"></i>
                                </div>
                                <div class="mt-2">
                                    <small class="text-muted" id="matchText"></small>
                                </div>
                            </div>

                            <button type="submit" class="btn btn-primary w-100" id="submitBtn" disabled>
                                <i class="fas fa-shield-alt"></i> Reset Password
                            </button>
                        </form>

                        <div class="text-center mt-3">
                            <a href="{{ route('login') }}" class="text-decoration-none">
                                <i class="fas fa-arrow-left"></i> Back to Login
                            </a>
                        </div>
                    </div>
                </div>
                
                <!-- Security Notice -->
                <div class="card mt-3">
                    <div class="card-body text-center">
                        <small class="text-muted">
                            <i class="fas fa-shield-alt"></i>
                            For your security, this reset link will expire after 15 minutes.
                        </small>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
    <script>
        function togglePassword(fieldId) {
            const field = document.getElementById(fieldId);
            const icon = field.nextElementSibling;
            
            if (field.type === 'password') {
                field.type = 'text';
                icon.classList.replace('fa-eye', 'fa-eye-slash');
            } else {
                field.type = 'password';
                icon.classList.replace('fa-eye-slash', 'fa-eye');
            }
        }

        // Password validation
        document.getElementById('password').addEventListener('input', function() {
            const password = this.value;
            const requirements = {
                'req-length': password.length >= 8,
                'req-upper': /[A-Z]/.test(password),
                'req-lower': /[a-z]/.test(password),
                'req-number': /\d/.test(password)
            };

            let validCount = 0;
            
            for (const [reqId, isValid] of Object.entries(requirements)) {
                const element = document.getElementById(reqId);
                const icon = element.querySelector('i');
                
                if (isValid) {
                    element.classList.add('valid');
                    icon.classList.replace('fa-times', 'fa-check');
                    validCount++;
                } else {
                    element.classList.remove('valid');
                    icon.classList.replace('fa-check', 'fa-times');
                }
            }

            // Update strength meter
            const strengthBar = document.getElementById('strengthBar');
            const strengthText = document.getElementById('strengthText');
            
            if (validCount === 0) {
                strengthBar.style.width = '0%';
                strengthText.textContent = 'Password strength will appear here';
            } else if (validCount < 3) {
                strengthBar.style.width = '33%';
                strengthBar.className = 'strength-bar strength-weak';
                strengthText.textContent = 'Weak password';
                strengthText.style.color = '#dc3545';
            } else if (validCount === 3) {
                strengthBar.style.width = '66%';
                strengthBar.className = 'strength-bar strength-medium';
                strengthText.textContent = 'Medium password';
                strengthText.style.color = '#ffc107';
            } else if (validCount === 4) {
                strengthBar.style.width = '100%';
                strengthBar.className = 'strength-bar strength-strong';
                strengthText.textContent = 'Strong password';
                strengthText.style.color = '#28a745';
            }

            checkPasswordMatch();
        });

        // Password confirmation validation
        document.getElementById('password_confirmation').addEventListener('input', checkPasswordMatch);

        function checkPasswordMatch() {
            const password = document.getElementById('password').value;
            const confirmation = document.getElementById('password_confirmation').value;
            const matchText = document.getElementById('matchText');
            const submitBtn = document.getElementById('submitBtn');

            const requirements = {
                length: password.length >= 8,
                upper: /[A-Z]/.test(password),
                lower: /[a-z]/.test(password),
                number: /\d/.test(password)
            };

            const allValid = Object.values(requirements).every(req => req === true);
            const passwordsMatch = password === confirmation && confirmation !== '';

            if (confirmation === '') {
                matchText.textContent = '';
                submitBtn.disabled = true;
            } else if (passwordsMatch) {
                matchText.innerHTML = '<i class="fas fa-check text-success"></i> Passwords match';
                matchText.style.color = '#28a745';
                submitBtn.disabled = !allValid;
            } else {
                matchText.innerHTML = '<i class="fas fa-times text-danger"></i> Passwords do not match';
                matchText.style.color = '#dc3545';
                submitBtn.disabled = true;
            }
        }

        // Form submission
        document.getElementById('resetForm').addEventListener('submit', function() {
            const submitBtn = document.getElementById('submitBtn');
            submitBtn.disabled = true;
            submitBtn.innerHTML = '<i class="fas fa-spinner fa-spin"></i> Resetting Password...';
        });
    </script>
</body>
</html>

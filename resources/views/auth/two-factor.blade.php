<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Two-Factor Authentication - {{ config('app.name') }}</title>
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
            background: linear-gradient(90deg, #8b0000, #a52a2a, #8b0000);
            border-radius: 24px 24px 0 0;
        }
        
        .logo-container {
            margin-bottom: 30px;
        }
        
        .logo-circle {
            width: 120px;
            height: 120px;
            background: linear-gradient(135deg, #f8f9fa, #e9ecef);
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            margin: 0 auto 20px;
            box-shadow: 0 10px 30px rgba(139, 0, 0, 0.1);
            border: 3px solid rgba(139, 0, 0, 0.1);
        }
        
        .logo-circle img {
            width: 70px;
            height: 70px;
            object-fit: contain;
        }
        
        .auth-title {
            font-size: 32px;
            font-weight: 300;
            color: #333;
            margin-bottom: 8px;
        }
        
        .auth-subtitle {
            color: #666;
            font-size: 15px;
            line-height: 1.5;
            margin-bottom: 40px;
        }
        
        .user-info {
            background: #f8f9fa;
            padding: 18px;
            border-radius: 16px;
            margin-bottom: 30px;
            border-left: 4px solid #8b0000;
        }
        
        .user-email {
            font-weight: 600;
            color: #495057;
            margin-bottom: 4px;
        }
        
        .code-container {
            margin: 30px 0;
        }
        
        .code-inputs-wrapper {
            display: flex;
            justify-content: center;
            gap: 12px;
            margin: 25px 0;
        }
        
        .code-input {
            width: 55px;
            height: 55px;
            border: 2px solid #e9ecef;
            border-radius: 12px;
            text-align: center;
            font-size: 24px;
            font-weight: 600;
            color: #333;
            background: white;
            transition: all 0.3s ease;
            outline: none;
        }
        
        .code-input:focus {
            border-color: #8b0000;
            box-shadow: 0 0 0 3px rgba(139, 0, 0, 0.1);
            transform: translateY(-2px);
        }
        
        .code-input.filled {
            border-color: #8b0000;
            background: rgba(139, 0, 0, 0.05);
        }
        
        .progress-indicator {
            text-align: center;
            margin: 20px 0;
            padding: 12px;
            background: #f8f9fa;
            border-radius: 12px;
            color: #666;
            font-size: 14px;
        }
        
        .btn-verify {
            background: linear-gradient(135deg, #8b0000, #a52a2a);
            border: none;
            border-radius: 16px;
            padding: 16px 40px;
            font-weight: 600;
            font-size: 16px;
            color: white;
            width: 100%;
            transition: all 0.3s ease;
            margin: 20px 0 15px 0;
            box-shadow: 0 4px 15px rgba(139, 0, 0, 0.2);
        }
        
        .btn-verify:hover:not(:disabled) {
            transform: translateY(-2px);
            box-shadow: 0 8px 25px rgba(139, 0, 0, 0.3);
            background: linear-gradient(135deg, #a52a2a, #8b0000);
        }
        
        .btn-verify:disabled {
            opacity: 0.6;
            cursor: not-allowed;
            transform: none;
        }
        
        .btn-resend {
            background: none;
            border: 2px solid #dee2e6;
            color: #6c757d;
            border-radius: 16px;
            padding: 14px 30px;
            font-weight: 500;
            width: 100%;
            transition: all 0.3s ease;
            margin-bottom: 20px;
        }
        
        .btn-resend:hover {
            border-color: #8b0000;
            color: #8b0000;
            background: rgba(139, 0, 0, 0.05);
            transform: translateY(-1px);
        }
        
        .timer-container {
            text-align: center;
            margin: 20px 0;
            padding: 16px;
            background: linear-gradient(135deg, #d4edda, #c3e6cb);
            border-radius: 12px;
            border-left: 4px solid #28a745;
        }
        
        .timer-container.expired {
            background: linear-gradient(135deg, #fff3cd, #ffeaa7);
            border-left-color: #ffc107;
        }
        
        .timer {
            font-weight: 700;
            color: #28a745;
            font-size: 20px;
            margin-top: 5px;
        }
        
        .timer.expired {
            color: #856404;
        }
        
        .security-info {
            background: rgba(139, 0, 0, 0.05);
            border-left: 4px solid #8b0000;
            padding: 20px;
            border-radius: 12px;
            margin: 25px 0;
            text-align: left;
        }
        
        .security-info h6 {
            color: #8b0000;
            margin-bottom: 12px;
            font-weight: 600;
        }
        
        .security-info ul {
            margin: 0;
            padding-left: 20px;
            font-size: 13px;
            color: #495057;
        }
        
        .security-info li {
            margin-bottom: 5px;
        }
        
        .back-to-login {
            text-align: center;
            margin-top: 25px;
        }
        
        .back-to-login a {
            color: #8b0000;
            text-decoration: none;
            font-size: 14px;
            font-weight: 500;
            transition: color 0.3s ease;
        }
        
        .back-to-login a:hover {
            color: #a52a2a;
        }
        
        .alert {
            border-radius: 12px;
            padding: 16px;
            margin-bottom: 20px;
            border: none;
        }
        
        .alert-success {
            background: linear-gradient(135deg, #d4edda, #c3e6cb);
            color: #155724;
        }
        
        .alert-danger {
            background: linear-gradient(135deg, #f8d7da, #f1aeb5);
            color: #721c24;
        }
        
        @media (max-width: 576px) {
            .auth-container {
                padding: 40px 30px;
                margin: 10px;
            }
            
            .code-input {
                width: 45px;
                height: 45px;
                font-size: 20px;
            }
            
            .code-inputs-wrapper {
                gap: 8px;
            }
            
            .auth-title {
                font-size: 28px;
            }
        }
    </style>
</head>
<body>
    <div class="auth-container">
        <div class="logo-container">
            <div class="logo-circle">
                <img src="{{ asset('images/puplogo.png') }}" alt="PUP Logo">
            </div>
            <h1 class="auth-title">Two-Factor Authentication</h1>
            <p class="auth-subtitle">
                Enter 6-digit code from your two factor authenticator APP.
            </p>
        </div>

        <!-- User Info -->
        <div class="user-info">
            <div class="user-email">{{ $admin->email }}</div>
            <small class="text-muted">Signed in as {{ $admin->first_name ?? $admin->username }}</small>
        </div>

        <!-- Success Message -->
        @if (session('status'))
            <div class="alert alert-success alert-dismissible fade show" role="alert">
                <i class="fas fa-check-circle"></i> {{ session('status') }}
                <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
            </div>
        @endif

        <!-- Error Messages -->
        @if ($errors->any())
            <div class="alert alert-danger alert-dismissible fade show" role="alert">
                <i class="fas fa-exclamation-triangle"></i>
                @foreach ($errors->all() as $error)
                    {{ $error }}
                @endforeach
                <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
            </div>
        @endif

        <!-- Timer Display -->
        <div class="timer-container {{ $expiresIn <= 0 ? 'expired' : '' }}" id="timerContainer">
            @if ($expiresIn > 0)
                <div>
                    <i class="fas fa-clock"></i>
                    <strong>Code expires in:</strong>
                </div>
                <div class="timer" id="timer">{{ $expiresIn }}:00</div>
            @else
                <div>
                    <i class="fas fa-exclamation-triangle"></i>
                    <strong>Your verification code has expired</strong>
                </div>
                <small>Please request a new code to continue</small>
            @endif
        </div>

        <!-- 2FA Form -->
        <form method="POST" action="{{ route('2fa.verify.submit') }}" id="verifyForm">
            @csrf
            
            <!-- Hidden input for the complete code -->
            <input type="hidden" name="code" id="hiddenCode">
            
            <!-- Visual code inputs -->
            <div class="code-container">
                <div class="code-inputs-wrapper">
                    <input type="text" class="code-input" maxlength="1" data-index="0" autocomplete="off" {{ $expiresIn <= 0 ? 'disabled' : '' }}>
                    <input type="text" class="code-input" maxlength="1" data-index="1" autocomplete="off" {{ $expiresIn <= 0 ? 'disabled' : '' }}>
                    <input type="text" class="code-input" maxlength="1" data-index="2" autocomplete="off" {{ $expiresIn <= 0 ? 'disabled' : '' }}>
                    <input type="text" class="code-input" maxlength="1" data-index="3" autocomplete="off" {{ $expiresIn <= 0 ? 'disabled' : '' }}>
                    <input type="text" class="code-input" maxlength="1" data-index="4" autocomplete="off" {{ $expiresIn <= 0 ? 'disabled' : '' }}>
                    <input type="text" class="code-input" maxlength="1" data-index="5" autocomplete="off" {{ $expiresIn <= 0 ? 'disabled' : '' }}>
                </div>
                
                <div class="progress-indicator" id="progressIndicator">
                    <span id="digitsEntered">0</span> of 6 digits entered
                </div>
            </div>

            <button type="submit" 
                    class="btn btn-primary btn-verify" 
                    id="verifyBtn"
                    disabled>
                <i class="fas fa-shield-alt"></i> Verify
            </button>
        </form>

        <!-- Resend Code -->
        <form method="POST" action="{{ route('2fa.resend') }}" style="display: inline;">
                        @csrf
                        @php
                                $waitSeconds = session('wait_seconds') ?? 0;
                        @endphp
                        @if($waitSeconds > 0)
                                <!-- Modal Trigger (auto) -->
                                <button type="button" id="showResendModal" style="display:none;" data-bs-toggle="modal" data-bs-target="#resendWaitModal"></button>
                                <!-- Modal -->
                                <div class="modal fade" id="resendWaitModal" tabindex="-1" aria-labelledby="resendWaitModalLabel" aria-hidden="true">
                                    <div class="modal-dialog modal-dialog-centered">
                                        <div class="modal-content">
                                            <div class="modal-header bg-warning-subtle">
                                                <h5 class="modal-title" id="resendWaitModalLabel"><i class="fas fa-exclamation-triangle"></i> Please Wait</h5>
                                                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                                            </div>
                                            <div class="modal-body text-center">
                                                <p class="mb-2">You must wait before requesting a new code.</p>
                                                <div class="fs-4 fw-bold"><span id="resendCountdown">0:00</span></div>
                                            </div>
                                            <div class="modal-footer">
                                                <button type="submit" class="btn btn-resend w-100" id="resendBtn" disabled>
                                                    <i class="fas fa-envelope"></i> Send new code
                                                </button>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                                <script>
                                        var waitSeconds = parseInt('{{ $waitSeconds }}');
                                        document.addEventListener('DOMContentLoaded', function() {
                                                // Show modal automatically
                                                document.getElementById('showResendModal').click();
                                                var countdownEl = document.getElementById('resendCountdown');
                                                var resendBtn = document.getElementById('resendBtn');
                                                function updateCountdown() {
                                                        if (waitSeconds <= 0) {
                                                                countdownEl.textContent = '0:00';
                                                                resendBtn.disabled = false;
                                                                var modal = bootstrap.Modal.getOrCreateInstance(document.getElementById('resendWaitModal'));
                                                                modal.hide();
                                                                return;
                                                        }
                                                        var minutes = Math.floor(waitSeconds / 60);
                                                        var seconds = waitSeconds % 60;
                                                        countdownEl.textContent = minutes + ':' + seconds.toString().padStart(2, '0');
                                                        waitSeconds--;
                                                }
                                                updateCountdown();
                                                var interval = setInterval(function() {
                                                        updateCountdown();
                                                        if (waitSeconds < 0) clearInterval(interval);
                                                }, 1000);
                                        });
                                </script>
                        @else
                                <button type="submit" class="btn btn-resend" id="resendBtn">
                                        <i class="fas fa-envelope"></i> Send new code
                                </button>
                        @endif
        </form>

        <!-- Security Information -->
        <div class="security-info">
            <h6><i class="fas fa-info-circle"></i> Security Tips</h6>
            <ul>
                <li>Never share your verification code with anyone</li>
                <li>The code is valid for 5 minutes only</li>
                <li>If you didn't request this, contact support immediately</li>
                <li>You can also use backup codes if available</li>
            </ul>
        </div>

        <!-- Back to Login -->
        <div class="back-to-login">
            <a href="{{ route('login') }}">
                <i class="fas fa-arrow-left"></i> Back to Login
            </a>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    <script>
        document.addEventListener('DOMContentLoaded', function() {
            const codeInputs = document.querySelectorAll('.code-input');
            const hiddenCodeInput = document.getElementById('hiddenCode');
            const verifyBtn = document.getElementById('verifyBtn');
            const verifyForm = document.getElementById('verifyForm');
            const timerElement = document.getElementById('timer');
            const timerContainer = document.getElementById('timerContainer');
            const progressIndicator = document.getElementById('progressIndicator');
            const digitsEnteredSpan = document.getElementById('digitsEntered');
            
            // Initialize timer
            let expiresIn = parseInt('{{ $expiresIn ?? 0 }}');
            let timeLeft = expiresIn * 60; // Convert to seconds
            
            function updateTimer() {
                if (timeLeft <= 0) {
                    timerElement.textContent = 'Expired';
                    timerElement.classList.add('expired');
                    timerContainer.classList.add('expired');
                    codeInputs.forEach(input => input.disabled = true);
                    verifyBtn.disabled = true;
                    return;
                }
                
                const minutes = Math.floor(timeLeft / 60);
                const seconds = timeLeft % 60;
                timerElement.textContent = `${minutes}:${seconds.toString().padStart(2, '0')}`;
                timeLeft--;
            }
            
            // Update timer every second
            if (timeLeft > 0) {
                const timerInterval = setInterval(updateTimer, 1000);
                updateTimer(); // Initial call
            }
            
            // Handle code input
            codeInputs.forEach((input, index) => {
                input.addEventListener('input', function(e) {
                    const value = e.target.value.replace(/\D/g, ''); // Remove non-digits
                    e.target.value = value;
                    
                    if (value) {
                        e.target.classList.add('filled');
                        // Move to next input
                        if (index < codeInputs.length - 1) {
                            codeInputs[index + 1].focus();
                        }
                    } else {
                        e.target.classList.remove('filled');
                    }
                    
                    updateProgress();
                });
                
                input.addEventListener('keydown', function(e) {
                    // Handle backspace
                    if (e.key === 'Backspace' && !e.target.value && index > 0) {
                        codeInputs[index - 1].focus();
                        codeInputs[index - 1].value = '';
                        codeInputs[index - 1].classList.remove('filled');
                        updateProgress();
                    }
                    
                    // Handle Enter key
                    if (e.key === 'Enter') {
                        e.preventDefault();
                        if (getCompleteCode().length === 6) {
                            submitForm();
                        }
                    }
                });
                
                // Handle paste
                input.addEventListener('paste', function(e) {
                    e.preventDefault();
                    const paste = (e.clipboardData || window.clipboardData).getData('text');
                    const digits = paste.replace(/\D/g, '').slice(0, 6);
                    
                    // Clear all inputs first
                    codeInputs.forEach(inp => {
                        inp.value = '';
                        inp.classList.remove('filled');
                    });
                    
                    // Fill inputs with pasted digits
                    for (let i = 0; i < digits.length && i < 6; i++) {
                        codeInputs[i].value = digits[i];
                        codeInputs[i].classList.add('filled');
                    }
                    
                    // Focus next empty input or last input
                    const nextEmpty = digits.length < 6 ? digits.length : 5;
                    codeInputs[nextEmpty].focus();
                    
                    updateProgress();
                });
            });
            
            function getCompleteCode() {
                return Array.from(codeInputs).map(input => input.value).join('');
            }
            
            function updateProgress() {
                const code = getCompleteCode();
                const filledCount = code.replace(/\s/g, '').length;
                
                digitsEnteredSpan.textContent = filledCount;
                hiddenCodeInput.value = code;
                
                // Enable/disable verify button
                verifyBtn.disabled = filledCount !== 6 || timeLeft <= 0;
                
                // Update progress indicator style
                if (filledCount === 6) {
                    progressIndicator.style.background = 'linear-gradient(135deg, #d4edda, #c3e6cb)';
                    progressIndicator.style.color = '#155724';
                } else {
                    progressIndicator.style.background = '#f8f9fa';
                    progressIndicator.style.color = '#666';
                }
            }
            
            function submitForm() {
                const code = getCompleteCode();
                if (code.length !== 6) {
                    alert('Please enter a complete 6-digit verification code.');
                    return;
                }
                
                if (timeLeft <= 0) {
                    alert('Your verification code has expired. Please request a new one.');
                    return;
                }
                
                // Disable button to prevent double submission
                verifyBtn.disabled = true;
                verifyBtn.innerHTML = '<i class="fas fa-spinner fa-spin"></i> Verifying...';
                
                verifyForm.submit();
            }
            
            // Handle form submission
            verifyForm.addEventListener('submit', function(e) {
                e.preventDefault();
                submitForm();
            });
            
            // Focus first input
            if (codeInputs[0] && !codeInputs[0].disabled) {
                codeInputs[0].focus();
            }
        });
    </script>
</body>
</html>

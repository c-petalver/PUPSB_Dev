<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>PSB Login</title>
  <!-- Add Font Awesome CDN link for icons -->
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/5.15.3/css/all.min.css">
  <style>
    /* Basic Reset */
    * {
      margin: 0;
      padding: 0;
      box-sizing: border-box;
    }
    body, html {
      height: 100%;
      font-family: Arial, sans-serif;
    }
    .login-container {
      display: flex;
      height: 100vh;
      position: relative;
    }
    .login-left {
      flex: 2;
      background: url('{{ asset("images/$randomBg") }}') no-repeat center center;
      background-size: cover;
    }
    .login-right {
      flex: 1;
      position: relative;
      display: flex;
      justify-content: center;
      align-items: center;
      background: url('{{ asset("images/$randomBg") }}') no-repeat center center;
      background-size: cover;
      padding: 40px;
    }
    .login-right::before {
      content: '';
      position: absolute;
      top: 0;
      left: 0;
      right: 0;
      bottom: 0;
      background: rgba(255, 255, 255, 0.15);
      backdrop-filter: blur(15px);
    }
    .login-form-container {
      width: 100%;
      max-width: 380px;
      text-align: center;
      background: transparent;
      padding: 0;
      border-radius: 0;
      box-shadow: none;
      border: none;
      backdrop-filter: none;
      position: relative;
      z-index: 3;
    }
    .login-form-container img.logo {
      max-width: 100px;
      margin-bottom: 20px;
    }
    .login-form-container h2 {
      margin-bottom: 30px;
      font-size: 22px;
      color: #000000;
      font-weight: bold;
      text-shadow: 0 1px 2px rgba(255, 255, 255, 0.8);
    }
    .login-form {
      display: flex;
      flex-direction: column;
      gap: 20px;
    }
    .login-form label {
      display: none;
    }
    .login-form input[type="text"],
    .login-form input[type="password"] {
      width: 100%;
      padding: 15px;
      border-radius: 10px;
      border: 2px solid rgba(255, 255, 255, 0.3);
      background-color: rgba(255, 255, 255, 0.9);
      color: #333;
      font-size: 16px;
      transition: all 0.3s ease;
    }
    .login-form input[type="text"]::placeholder,
    .login-form input[type="password"]::placeholder {
      color: #666;
      font-weight: normal;
    }
    .login-form input[type="text"]:focus,
    .login-form input[type="password"]:focus {
      outline: none;
      border-color: rgba(255, 255, 255, 0.8);
      background-color: #ffffff;
      box-shadow: 0 0 15px rgba(255, 255, 255, 0.3);
      transform: translateY(-2px);
    }
    .login-form button {
      width: 100%;
      padding: 15px;
      background: linear-gradient(135deg, #800000 0%, #a00000 100%);
      border: none;
      border-radius: 10px;
      color: #ffffff;
      font-size: 16px;
      font-weight: bold;
      cursor: pointer;
      transition: all 0.3s ease;
      box-shadow: 0 4px 15px rgba(128, 0, 0, 0.3);
      margin-top: 10px;
    }
    .login-form button:hover {
      background: linear-gradient(135deg, #a00000 0%, #800000 100%);
      transform: translateY(-2px);
      box-shadow: 0 6px 20px rgba(128, 0, 0, 0.4);
    }
    .login-form button:active {
      transform: translateY(0);
    }
    .links {
      margin-top: 25px;
      font-size: 14px;
    }
    .links a {
      color: #000000;
      text-decoration: none;
      font-weight: bold;
      transition: all 0.3s ease;
      text-shadow: 0 1px 2px rgba(255, 255, 255, 0.8);
    }
    .links a:hover {
      color: #800000;
      text-decoration: underline;
    }
    
    /* Tablet styles */
    @media (max-width: 1024px) and (min-width: 769px) {
      .login-left {
        flex: 1.5;
      }
      .login-right {
        flex: 1;
      }
      .login-form-container {
        max-width: 350px;
        padding: 35px;
      }
      .login-form-container h2 {
        font-size: 20px;
      }
    }
    
    /* Mobile styles */
    @media (max-width: 768px) {
      .login-container {
        flex-direction: column;
        background: url('{{ asset("images/$randomBg") }}') no-repeat center center;
        background-size: cover;
        min-height: 100vh;
      }
      .login-left {
        display: none;
      }
      .login-right {
        flex: 1;
        width: 100%;
        min-height: 100vh;
        background: url('{{ asset("images/$randomBg") }}') no-repeat center center;
        background-size: cover;
        padding: 40px 20px;
        position: relative;
        display: flex;
        justify-content: center;
        align-items: center;
      }
      .login-right::before {
        background: rgba(255, 255, 255, 0.1);
        backdrop-filter: blur(10px);
      }
      .login-form-container {
        max-width: 100%;
        width: 100%;
        background: transparent;
        padding: 0;
        border-radius: 0;
        backdrop-filter: none;
      }
      .login-form-container img.logo {
        max-width: 80px;
        margin-bottom: 15px;
      }
      .login-form-container h2 {
        font-size: 20px;
        margin-bottom: 25px;
      }
      .login-form {
        gap: 18px;
      }
      .login-form input[type="text"],
      .login-form input[type="password"] {
        padding: 12px;
        font-size: 16px;
      }
      .login-form button {
        padding: 12px;
        font-size: 16px;
      }
    }
    
    /* Small mobile styles */
    @media (max-width: 480px) {
      .login-right {
        padding: 20px 15px;
        min-height: 100vh;
      }
      .login-form-container {
        padding: 0;
        border-radius: 0;
        background: transparent;
      }
      .login-form-container h2 {
        font-size: 18px;
        margin-bottom: 20px;
      }
      .login-form input[type="text"],
      .login-form input[type="password"] {
        padding: 12px;
        font-size: 16px;
      }
      .login-form button {
        padding: 12px;
        font-size: 16px;
      }
      .links {
        margin-top: 20px;
        font-size: 13px;
      }
    }
    .modal {
      display: none;
      position: fixed;
      z-index: 1000;
      left: 0;
      top: 0;
      width: 100%;
      height: 100%;
      overflow: auto;
      background: rgba(0,0,0,0.6);
    }
    .modal-content {
      background-color: #fff;
      margin: 15% auto;
      padding: 20px;
      border-radius: 10px;
      width: 90%;
      max-width: 450px;
      text-align: center;
      box-shadow: 0 10px 30px rgba(0, 0, 0, 0.3);
    }
    
    /* Mobile modal adjustments */
    @media (max-width: 768px) {
      .modal-content {
        margin: 10% auto;
        padding: 25px 20px;
        width: 95%;
        border-radius: 15px;
      }
    }    /* Mobile modal adjustments */
    @media (max-width: 768px) {
      .modal-content {
        margin: 10% auto;
        padding: 25px 20px;
        width: 95%;
        border-radius: 15px;
      }
    }
    .modal-content h3 {
      margin-bottom: 15px;
      color: #d9534f;
    }
    .modal-content p {
      margin-bottom: 20px;
      color: #333;
    }
    .modal-content .close-btn {
      background-color: #d9534f;
      color: #fff;
      border: none;
      padding: 10px 20px;
      border-radius: 5px;
      cursor: pointer;
    }
    .modal-content .close-btn:hover {
      background-color: #c9302c;
    }

    /* Eye icon container */
    .password-wrapper {
      position: relative;
    }

    .password-wrapper input {
      padding-right: 45px;
    }

    .toggle-password {
      position: absolute;
      right: 15px;
      top: 50%;
      transform: translateY(-50%);
      cursor: pointer;
      font-size: 16px;
      color: #666;
      display: block; /* Always visible */
      transition: color 0.3s ease;
    }

    .toggle-password:hover {
      color: #333;
    }
  </style>
</head>
<body>
  <div class="login-container">
    <div class="login-left"></div>

    <div class="login-right">
      <div class="login-form-container">
        <img src="{{ asset('images/puplogo.png') }}" alt="Logo" class="logo">
        <h2>PUP Statistics Bulletin Admin (beta)</h2>

        <form class="login-form" action="{{ route('login.submit') }}" method="POST">
          @csrf
          <input type="text" id="email" name="email" placeholder="Email" required>

          <div class="password-wrapper">
            <input type="password" id="password" name="password" placeholder="Password" required oninput="toggleIconVisibility()">
            <i class="fas fa-eye toggle-password" onclick="togglePassword()"></i>
          </div>
          <button type="submit">Sign in</button>
        </form>

        <div class="links">
          <a href="https://www.pup.edu.ph/terms/" target="_blank">Terms of Use</a> |
          <a href="https://www.pup.edu.ph/privacy/" target="_blank">Privacy Agreement</a>
        </div>
        <div class="links" style="margin-top: 8px;">
          <a href="javascript:void(0);" onclick="openForgotModal()">Forgot Password?</a>
        </div>
      </div>
    </div>
  </div>

  <!-- Modal for error notification -->
  <div id="errorModal" class="modal">
    <div class="modal-content">
      <h3>Error</h3>
      <p id="errorText">{{ $errors->first() }}</p>
      <button class="close-btn" onclick="closeModal()">Close</button>
    </div>
  </div>

  <!-- Forgot Password Modal -->
  <div id="forgotModal" class="modal">
    <div class="modal-content">
      <h3>🔐 Forgot Password</h3>
      <p style="color:#666; margin-bottom:20px;">Enter your email address and we'll send you a link to reset your password.</p>
      
      <form id="forgotForm" method="POST" action="{{ route('password.email') }}">
        @csrf
        <label for="forgot_email" style="color:#333; font-weight:bold;">Email Address:</label>
        <input type="email" 
               id="forgot_email" 
               name="email" 
               required 
               placeholder="Enter your email address"
               style="width:100%;padding:12px;margin:10px 0 16px 0;border-radius:4px;border:1px solid #ccc;font-size:16px;"
               autocomplete="email">
        
        <div id="emailError" style="color:#dc3545; font-size:14px; margin-bottom:10px; display:none;"></div>
        
        <div style="display:flex; gap:10px; margin-top:20px;">
          <button type="submit" 
                  id="sendResetBtn" 
                  class="close-btn" 
                  style="background:#800000;color:#fff;flex:1;padding:12px;font-weight:bold;">
            <span id="btnText">📧 Send Reset Link</span>
          </button>
          <button type="button" 
                  class="close-btn" 
                  style="background:#6c757d;color:#fff;padding:12px 20px;" 
                  onclick="closeForgotModal()">
            Cancel
          </button>
        </div>
      </form>
      
      <div id="retryMessage" style="margin-top:15px; color:#dc3545; display:none; text-align:center; padding:10px; background:#f8f9fa; border-radius:4px;">
        <i class="fas fa-clock"></i> Please wait <span id="retryCountdown"></span>s before trying again
      </div>
      
      <div id="successMessage" style="margin-top:15px; color:#28a745; display:none; text-align:center; padding:15px; background:#d4edda; border-radius:4px; border:1px solid #c3e6cb;">
        <i class="fas fa-check-circle"></i> Reset link sent successfully! Please check your email.
      </div>
      
      @if(session('status'))
        <div class="alert alert-success" style="margin-top:15px; padding:15px; background:#d4edda; border-radius:4px; border:1px solid #c3e6cb; color:#155724;">
          <i class="fas fa-check-circle"></i> {{ session('status') }}
        </div>
      @endif

      @if(session('device_verification'))
        <div class="alert alert-warning" style="margin-top:15px; padding:15px; background:#fff3cd; border-radius:4px; border:1px solid #ffeaa7; color:#856404;">
          <i class="fas fa-shield-alt"></i> {{ session('device_verification') }}
        </div>
      @endif
      
      @if($errors->has('email'))
        <div class="alert alert-danger" style="margin-top:15px; padding:15px; background:#f8d7da; border-radius:4px; border:1px solid #f5c6cb; color:#721c24;">
          <i class="fas fa-exclamation-triangle"></i> {{ $errors->first('email') }}
        </div>
      @endif
    </div>
  </div>

  <script>
    function showModal() {
      document.getElementById('errorModal').style.display = 'block';
    }
    function closeModal() {
      document.getElementById('errorModal').style.display = 'none';
    }
    window.addEventListener('load', function () {
      var errorMessage = "{{ $errors->first() }}";
      if (errorMessage.trim() !== "") {
        showModal();
      }
    });

    // Toggle password visibility
    function togglePassword() {
        const passwordInput = document.getElementById("password");
        const toggleIcon = document.querySelector(".toggle-password");
        const isPassword = passwordInput.type === "password";
        passwordInput.type = isPassword ? "text" : "password";
        if (isPassword) {
          toggleIcon.classList.remove("fa-eye");
          toggleIcon.classList.add("fa-eye-slash");
        } else {
          toggleIcon.classList.remove("fa-eye-slash");
          toggleIcon.classList.add("fa-eye");
        }
    }

  // The eye icon is always visible now, so toggleIconVisibility is not needed.

    // Forgot Password Modal logic
    function openForgotModal() {
      document.getElementById('forgotModal').style.display = 'block';
      document.getElementById('forgot_email').focus();
    }

    // Email validation
    function validateEmail(email) {
      const emailRegex = /^[^\s@]+@[^\s@]+\.[^\s@]+$/;
      return emailRegex.test(email);
    }

    // Global variables for retry state
    let isRetrying = false;

    // Function to close forgot password modal
    function closeForgotModal() {
      if (isRetrying) {
        alert('Please wait for the retry countdown to finish before closing.');
        return;
      }
      document.getElementById('forgotModal').style.display = 'none';
      document.getElementById('forgotForm').reset();
      const emailError = document.getElementById('emailError');
      const successMessage = document.getElementById('successMessage');
      if (emailError) emailError.style.display = 'none';
      if (successMessage) successMessage.style.display = 'none';
    }

    // Countdown for retrying in forgot password
    document.addEventListener('DOMContentLoaded', function() {
      const forgotForm = document.getElementById('forgotForm');
      const sendBtn = document.getElementById('sendResetBtn');
      const btnText = document.getElementById('btnText');
      const retryMsg = document.getElementById('retryMessage');
      const retryCountdown = document.getElementById('retryCountdown');
      const emailInput = document.getElementById('forgot_email');
      const emailError = document.getElementById('emailError');
      const successMessage = document.getElementById('successMessage');
      let retrySeconds = 60; // Set your throttle time here (seconds)
      let retryTimer = null;

      // Real-time email validation
      emailInput.addEventListener('input', function() {
        const email = this.value.trim();
        emailError.style.display = 'none';
        
        if (email && !validateEmail(email)) {
          emailError.textContent = 'Please enter a valid email address';
          emailError.style.display = 'block';
        }
      });

      if (forgotForm) {
        forgotForm.addEventListener('submit', function(e) {
          const email = emailInput.value.trim();
          
          // Validate email before submission
          if (!email) {
            e.preventDefault();
            emailError.textContent = 'Email address is required';
            emailError.style.display = 'block';
            emailInput.focus();
            return;
          }
          
          if (!validateEmail(email)) {
            e.preventDefault();
            emailError.textContent = 'Please enter a valid email address';
            emailError.style.display = 'block';
            emailInput.focus();
            return;
          }

          if (sendBtn.disabled || isRetrying) {
            e.preventDefault();
            return false;
          }

          // Disable button and show loading state
          sendBtn.disabled = true;
          isRetrying = true;
          btnText.innerHTML = '⏳ Sending...';
          emailError.style.display = 'none';
          
          // Start countdown after form submission
          setTimeout(() => {
            retryMsg.style.display = 'block';
            retryCountdown.textContent = retrySeconds;
            
            retryTimer = setInterval(function() {
              retrySeconds--;
              retryCountdown.textContent = retrySeconds;
              
              if (retrySeconds <= 0) {
                clearInterval(retryTimer);
                sendBtn.disabled = false;
                retryMsg.style.display = 'none';
                btnText.innerHTML = '📧 Send Reset Link';
                retrySeconds = 60;
                isRetrying = false;
              }
            }, 1000);
          }, 100);
        });
      }
    });
  </script>

  @if(session('status'))
  <script>
    // Auto-close success message after form submission
    document.addEventListener('DOMContentLoaded', function() {
      const successMessage = document.getElementById('successMessage');
      setTimeout(function() {
        if (successMessage) {
          successMessage.style.display = 'block';
          setTimeout(function() {
            if (typeof closeForgotModal === 'function') {
              closeForgotModal();
            }
          }, 3000);
        }
      }, 500);
    });
  </script>
  @endif
</body>
</html>

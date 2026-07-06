<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0, user-scalable=yes">
    <title>Sign in · Modern Access</title>
    <link href="https://fonts.googleapis.com/css2?family=Inter:opsz,wght@14..32,300;14..32,400;14..32,500;14..32,600;14..32,700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0-beta3/css/all.min.css">
    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        body {
            font-family: 'Inter', system-ui, -apple-system, 'Segoe UI', Roboto, Helvetica, sans-serif;
            background: linear-gradient(135deg, #F6F9FC 0%, #EEF2F9 100%);
            min-height: 100vh;
            display: flex;
            align-items: center;
            justify-content: center;
            padding: 1.5rem;
            position: relative;
        }

        body::before {
            content: '';
            position: fixed;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
            background: radial-gradient(circle at 20% 30%, rgba(99, 102, 241, 0.08), transparent 70%),
                        radial-gradient(circle at 85% 70%, rgba(139, 92, 246, 0.06), transparent 70%);
            pointer-events: none;
            z-index: 0;
        }

        .login-container {
            width: 100%;
            max-width: 460px;
            margin: 0 auto;
            position: relative;
            z-index: 2;
        }

        .login-card {
            background: rgba(255, 255, 255, 0.97);
            backdrop-filter: blur(0px);
            border-radius: 2rem;
            box-shadow: 0 25px 45px -12px rgba(0, 0, 0, 0.2), 0 4px 12px rgba(0, 0, 0, 0.03);
            padding: 2rem 2rem 2.25rem;
            transition: transform 0.2s ease, box-shadow 0.2s ease;
            border: 1px solid rgba(255,255,255,0.5);
        }

        .login-card:hover {
            box-shadow: 0 30px 55px -15px rgba(0, 0, 0, 0.22);
        }

        .brand-header {
            text-align: center;
            margin-bottom: 1.8rem;
        }

        .logo-circle {
            background: linear-gradient(125deg, #4f46e5, #7c3aed);
            width: 52px;
            height: 52px;
            margin: 0 auto 1rem;
            display: flex;
            align-items: center;
            justify-content: center;
            border-radius: 28px;
            box-shadow: 0 8px 18px rgba(79, 70, 229, 0.25);
        }

        .logo-circle i {
            font-size: 28px;
            color: white;
        }

        .brand-header h1 {
            font-size: 1.85rem;
            font-weight: 700;
            background: linear-gradient(135deg, #1e1f2c, #2d2f45);
            background-clip: text;
            -webkit-background-clip: text;
            color: transparent;
            letter-spacing: -0.3px;
        }

        .brand-header p {
            color: #5b6b8c;
            font-size: 0.9rem;
            margin-top: 6px;
            font-weight: 450;
        }

        .session-status {
            background: #eef2ff;
            border-left: 4px solid #4f46e5;
            border-radius: 1rem;
            padding: 0.85rem 1rem;
            margin-bottom: 1.75rem;
            font-size: 0.85rem;
            color: #1e293b;
            font-weight: 500;
            display: flex;
            align-items: center;
            gap: 0.6rem;
        }

        .session-status i {
            color: #4f46e5;
            font-size: 1.1rem;
        }

        .input-group {
            margin-bottom: 1.5rem;
        }

        .input-label {
            display: block;
            font-size: 0.85rem;
            font-weight: 600;
            margin-bottom: 0.5rem;
            color: #1f2a44;
            letter-spacing: -0.2px;
        }

        .input-wrapper {
            position: relative;
            display: flex;
            align-items: center;
        }

        .input-icon {
            position: absolute;
            left: 1rem;
            color: #9ca3af;
            font-size: 1rem;
            pointer-events: none;
            transition: color 0.2s;
        }

        .input-field {
            width: 100%;
            padding: 0.85rem 1rem 0.85rem 2.7rem;
            font-size: 0.95rem;
            font-family: 'Inter', monospace;
            background-color: #ffffff;
            border: 1.5px solid #e2e8f0;
            border-radius: 1rem;
            transition: all 0.2s ease;
            outline: none;
            color: #0f172a;
            font-weight: 500;
        }

        .input-field:focus {
            border-color: #4f46e5;
            box-shadow: 0 0 0 3px rgba(79, 70, 229, 0.2);
        }

        .input-field:focus + .input-icon {
            color: #4f46e5;
        }

        .error-message {
            margin-top: 0.5rem;
            font-size: 0.75rem;
            color: #e11d48;
            display: flex;
            align-items: center;
            gap: 0.35rem;
            background: #fff0f3;
            padding: 0.4rem 0.8rem;
            border-radius: 2rem;
            width: fit-content;
        }

        .error-message i {
            font-size: 0.7rem;
        }

        .flex-options {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin: 1rem 0 1.5rem;
        }

        .checkbox-wrapper {
            display: flex;
            align-items: center;
            gap: 0.55rem;
            cursor: pointer;
        }

        .checkbox-wrapper input {
            width: 1rem;
            height: 1rem;
            accent-color: #4f46e5;
            border-radius: 0.3rem;
            cursor: pointer;
        }

        .checkbox-wrapper span {
            font-size: 0.85rem;
            font-weight: 500;
            color: #334155;
            user-select: none;
        }

        .forgot-link {
            font-size: 0.85rem;
            font-weight: 600;
            color: #4f46e5;
            text-decoration: none;
            transition: color 0.2s;
        }

        .forgot-link:hover {
            color: #6366f1;
            text-decoration: underline;
        }

        .login-button {
            width: 100%;
            background: linear-gradient(95deg, #4f46e5, #7c3aed);
            border: none;
            border-radius: 1.5rem;
            padding: 0.85rem 0;
            font-size: 1rem;
            font-weight: 600;
            color: white;
            display: flex;
            align-items: center;
            justify-content: center;
            gap: 0.6rem;
            cursor: pointer;
            transition: all 0.25s ease;
            box-shadow: 0 8px 20px -8px rgba(79, 70, 229, 0.5);
            font-family: inherit;
        }

        .login-button i {
            font-size: 1rem;
            transition: transform 0.2s;
        }

        .login-button:hover {
            background: linear-gradient(95deg, #4338ca, #6d28d9);
            transform: translateY(-1px);
            box-shadow: 0 15px 25px -10px rgba(79, 70, 229, 0.5);
        }

        .login-button:active {
            transform: translateY(1px);
        }

        .signup-prompt {
            text-align: center;
            margin-top: 1.8rem;
            font-size: 0.85rem;
            color: #475569;
            border-top: 1px solid #edf2f7;
            padding-top: 1.5rem;
        }

        .signup-prompt a {
            font-weight: 700;
            color: #4f46e5;
            text-decoration: none;
        }

        .signup-prompt a:hover {
            text-decoration: underline;
        }

        .demo-note {
            background: #f8fafc;
            margin-top: 1.2rem;
            border-radius: 1.2rem;
            padding: 0.7rem 1rem;
            text-align: center;
            font-size: 0.75rem;
            color: #475569;
            display: flex;
            align-items: center;
            justify-content: center;
            gap: 8px;
            border: 1px solid #e9eef3;
        }

        @media (max-width: 500px) {
            .login-card {
                padding: 1.5rem;
            }
            .brand-header h1 {
                font-size: 1.6rem;
            }
        }
    </style>
</head>
<body>
<div class="login-container">
    <div class="login-card">
        <div class="brand-header">
            <div class="logo-circle">
                <i class="fas fa-warehouse"></i>
            </div>
            <h1>Welcome</h1>
            <p>Sign in to your account warehouse</p>
        </div>

        <div id="sessionStatusContainer" class="session-status" style="display: none;">
            <i class="fas fa-check-circle"></i>
            <span id="sessionStatusText"></span>
        </div>

        <form method="POST" action="{{ route('login') }}" id="loginForm">
            @csrf
            <div class="input-group">
                <label class="input-label" for="email">
                    <i class="far fa- " style="margin-right: 6px;"></i> Email address
                </label>
                <div class="input-wrapper">
                    <i class="fas fa-envelope input-icon"></i>
                    <input type="email" id="email" name="email" class="input-field" value="{{ old('email') }}" required autofocus autocomplete="username" placeholder="name@company.com">
                </div>
                @error('email')
                <div class="error-message">
                    <i class="fas fa-exclamation-circle"></i> {{ $message }}
                </div>
                @enderror
                <div id="emailError" class="error-message" style="display: none;">
                    <i class="fas fa-exclamation-circle"></i> <span></span>
                </div>
            </div>

            <div class="input-group">
                <label class="input-label" for="password">
                    <i class="fas fa-lock" style="margin-right: 6px;"></i> Password
                </label>
                <div class="input-wrapper">
                    <i class="fas fa-key input-icon"></i>
                    <input type="password" id="password" name="password" class="input-field" required autocomplete="current-password" placeholder="••••••••">
                    <button type="button" id="togglePassword" style="position: absolute; right: 1rem; background: transparent; border: none; cursor: pointer; color: #94a3b8; font-size: 0.9rem;">
                        <i class="far fa-eye-slash" id="toggleIcon"></i>
                    </button>
                </div>
                @error('password')
                <div class="error-message">
                    <i class="fas fa-exclamation-circle"></i> {{ $message }}
                </div>
                @enderror
                <div id="passwordError" class="error-message" style="display: none;">
                    <i class="fas fa-exclamation-circle"></i> <span></span>
                </div>
            </div>

            <div class="flex-options">
                <label class="checkbox-wrapper">
                    <input type="checkbox" name="remember" id="remember_me">
                    <span>Keep me signed in</span>
                </label>
                @if (Route::has('password.request'))
                    <a href="{{ route('password.request') }}" class="forgot-link">Forgot password?</a>
                @endif
            </div>

            <button type="submit" class="login-button">
                <i class="fas fa-arrow-right-to-bracket"></i> Sign in
            </button>

            <div class="signup-prompt">
                Don't have an account?
                @if (Route::has('register'))
                    <a href="{{ route('register') }}">Create account</a>
                @else
                    <a href="#">Request access</a>
                @endif
            </div>
        </form>

        <div class="demo-note">
            <i class="fas fa-shield-alt" style="color:#4f46e5;"></i> Secure login • end-to-end encrypted
        </div>
    </div>
</div>

<script>
    (function(){
        const toggleBtn = document.getElementById('togglePassword');
        const passwordInput = document.getElementById('password');
        const toggleIcon = document.getElementById('toggleIcon');

        if(toggleBtn && passwordInput){
            toggleBtn.addEventListener('click', function(){
                const type = passwordInput.getAttribute('type') === 'password' ? 'text' : 'password';
                passwordInput.setAttribute('type', type);
                toggleIcon.classList.toggle('fa-eye-slash');
                toggleIcon.classList.toggle('fa-eye');
            });
        }

        const sessionStatusElem = document.getElementById('sessionStatusContainer');
        const sessionStatusTextSpan = document.getElementById('sessionStatusText');
        
        let flashedStatus = @json(session('status'));
        if(flashedStatus && flashedStatus !== null && flashedStatus !== '') {
            sessionStatusTextSpan.innerText = flashedStatus;
            sessionStatusElem.style.display = 'flex';
            setTimeout(() => {
                sessionStatusElem.style.opacity = '0';
                setTimeout(() => {
                    sessionStatusElem.style.display = 'none';
                    sessionStatusElem.style.opacity = '1';
                }, 300);
            }, 4000);
        }

        const emailField = document.getElementById('email');
        const emailErrorDiv = document.getElementById('emailError');
        const pwdErrorDiv = document.getElementById('passwordError');
        const pwdField = document.getElementById('password');

        function validateEmailClient() {
            const emailVal = emailField.value.trim();
            if(emailVal === '' && emailField.required){
                showError(emailErrorDiv, 'Email address is required');
                return false;
            } else if(emailVal !== '' && !/^\S+@\S+\.\S+$/.test(emailVal)){
                showError(emailErrorDiv, 'Please enter a valid email address');
                return false;
            } else {
                hideError(emailErrorDiv);
                return true;
            }
        }

        function validatePasswordClient() {
            const pwdVal = pwdField.value;
            if(pwdVal === '' && pwdField.required){
                showError(pwdErrorDiv, 'Password is required');
                return false;
            } else {
                hideError(pwdErrorDiv);
                return true;
            }
        }

        function showError(errorElement, message) {
            if(errorElement){
                errorElement.style.display = 'flex';
                const span = errorElement.querySelector('span');
                if(span) span.innerText = message;
            }
        }

        function hideError(errorElement) {
            if(errorElement) errorElement.style.display = 'none';
        }

        emailField.addEventListener('input', validateEmailClient);
        pwdField.addEventListener('input', validatePasswordClient);

        const form = document.getElementById('loginForm');
        if(form){
            form.addEventListener('submit', function(e) {
                const isEmailValid = validateEmailClient();
                const isPwdValid = validatePasswordClient();
                if(!isEmailValid || !isPwdValid){
                    e.preventDefault();
                    if(!isEmailValid) emailField.focus();
                    else if(!isPwdValid) pwdField.focus();
                }
            });
        }

        setTimeout(() => {
            document.querySelectorAll('.error-message').forEach(el => {
                if(el.innerText.trim().length > 0 && el.style.display !== 'none'){
                    setTimeout(() => {
                        el.style.opacity = '0.7';
                        setTimeout(() => {
                            if(el.style.display !== 'none') el.style.display = 'none';
                        }, 2000);
                    }, 4000);
                }
            });
        }, 2000);
    })();
</script>
</body>
</html>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login - POS ILHAM</title>
    <!-- Bootstrap CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <!-- Bootstrap Icons -->
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.1/font/bootstrap-icons.css">
    <!-- Google Fonts -->
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    
    <style>
        :root {
            --purple-deep: #6366f1;
            --purple-main: #8b5cf6;
            --purple-light: #a855f7;
            --purple-bright: #c084fc;
            --pink-accent: #e879f9;
        }

        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        body {
            background: linear-gradient(135deg, #6366f1 0%, #8b5cf6 25%, #a855f7 50%, #c084fc 75%, #e879f9 100%);
            min-height: 100vh;
            display: flex;
            align-items: center;
            justify-content: center;
            font-family: 'Inter', system-ui, -apple-system, sans-serif;
            padding: 1rem;
            position: relative;
            overflow: hidden;
        }

        /* Animated Background */
        body::before {
            content: '';
            position: absolute;
            top: -50%;
            left: -50%;
            width: 200%;
            height: 200%;
            background: radial-gradient(circle, rgba(255,255,255,0.1) 0%, transparent 50%);
            animation: pulse 15s ease-in-out infinite;
        }

        @keyframes pulse {
            0%, 100% { transform: scale(1); opacity: 0.5; }
            50% { transform: scale(1.1); opacity: 0.8; }
        }

        .login-container {
            position: relative;
            z-index: 1;
            width: 100%;
            max-width: 440px;
        }

        .login-card {
            border-radius: 24px;
            border: none;
            box-shadow: 0 25px 50px -12px rgba(0, 0, 0, 0.25);
            background: rgba(255, 255, 255, 0.95);
            backdrop-filter: blur(20px);
            overflow: hidden;
            width: 100%;
        }

        .login-header {
            background: linear-gradient(135deg, rgba(99, 102, 241, 0.1) 0%, rgba(139, 92, 246, 0.1) 100%);
            padding: 2.5rem 2rem 1.5rem 2rem;
            border-bottom: 1px solid rgba(139, 92, 246, 0.1);
        }

        .login-icon-wrapper {
            width: 80px;
            height: 80px;
            background: linear-gradient(135deg, var(--purple-main) 0%, var(--purple-light) 100%);
            color: white;
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            margin: 0 auto 1.5rem auto;
            box-shadow: 0 10px 30px rgba(139, 92, 246, 0.3);
            animation: float 3s ease-in-out infinite;
        }

        @keyframes float {
            0%, 100% { transform: translateY(0); }
            50% { transform: translateY(-10px); }
        }

        .login-icon-wrapper i {
            font-size: 2.5rem;
        }

        .form-control {
            border-radius: 14px;
            padding: 0.85rem 1rem 0.85rem 2.8rem;
            border: 2px solid #e2e8f0;
            font-size: 0.95rem;
            transition: all 0.3s ease;
            background: #f8fafc;
        }

        .form-control:focus {
            border-color: var(--purple-main);
            box-shadow: 0 0 0 4px rgba(139, 92, 246, 0.15);
            background: white;
        }

        .input-icon {
            position: absolute;
            left: 1rem;
            top: 50%;
            transform: translateY(-50%);
            color: #a0aec0;
            transition: color 0.3s ease;
        }

        .form-control:focus + .input-icon,
        .input-group:focus-within .input-icon {
            color: var(--purple-main);
        }

        .btn-gradient-login {
            background: linear-gradient(135deg, var(--purple-deep) 0%, var(--purple-main) 50%, var(--purple-light) 100%);
            border: none;
            color: white;
            padding: 0.9rem;
            border-radius: 14px;
            font-weight: 600;
            font-size: 1rem;
            transition: all 0.3s ease;
            position: relative;
            overflow: hidden;
        }

        .btn-gradient-login::before {
            content: '';
            position: absolute;
            top: 0;
            left: -100%;
            width: 100%;
            height: 100%;
            background: linear-gradient(90deg, transparent, rgba(255,255,255,0.2), transparent);
            transition: left 0.5s ease;
        }

        .btn-gradient-login:hover::before {
            left: 100%;
        }

        .btn-gradient-login:hover {
            transform: translateY(-2px);
            box-shadow: 0 10px 25px rgba(139, 92, 246, 0.4);
            color: white;
        }

        .btn-gradient-login:active {
            transform: translateY(0);
        }

        .forgot-password {
            color: var(--purple-main);
            text-decoration: none;
            font-weight: 500;
            font-size: 0.9rem;
            transition: color 0.3s ease;
        }

        .forgot-password:hover {
            color: var(--purple-light);
            text-decoration: underline;
        }

        .divider {
            display: flex;
            align-items: center;
            text-align: center;
            margin: 1.5rem 0;
            color: #a0aec0;
            font-size: 0.85rem;
        }

        .divider::before,
        .divider::after {
            content: '';
            flex: 1;
            border-bottom: 1px solid #e2e8f0;
        }

        .divider span {
            padding: 0 1rem;
        }

        .error-badge {
            font-size: 0.8rem;
            border-radius: 10px;
            padding: 0.5rem 0.75rem;
            margin-top: 0.5rem;
            display: inline-block;
            animation: shake 0.5s ease-in-out;
        }

        @keyframes shake {
            0%, 100% { transform: translateX(0); }
            25% { transform: translateX(-5px); }
            75% { transform: translateX(5px); }
        }

        .loading-spinner {
            display: none;
            width: 1.2rem;
            height: 1.2rem;
            border: 2px solid rgba(255,255,255,0.3);
            border-top-color: white;
            border-radius: 50%;
            animation: spin 0.8s linear infinite;
        }

        @keyframes spin {
            to { transform: rotate(360deg); }
        }

        .btn-gradient-login.loading .loading-spinner {
            display: inline-block;
        }

        .btn-gradient-login.loading span {
            display: none;
        }

        .password-toggle {
            position: absolute;
            right: 1rem;
            top: 50%;
            transform: translateY(-50%);
            background: none;
            border: none;
            color: #a0aec0;
            cursor: pointer;
            padding: 0;
            transition: color 0.3s ease;
        }

        .password-toggle:hover {
            color: var(--purple-main);
        }

        .input-wrapper {
            position: relative;
        }

        .remember-me {
            display: flex;
            align-items: center;
            gap: 0.5rem;
        }

        .remember-me input[type="checkbox"] {
            width: 1.1rem;
            height: 1.1rem;
            accent-color: var(--purple-main);
            cursor: pointer;
        }

        .remember-me label {
            font-size: 0.9rem;
            color: #64748b;
            cursor: pointer;
            user-select: none;
        }

        /* Password Strength Indicator */
        .password-strength {
            margin-top: 0.5rem;
            height: 4px;
            background: #e2e8f0;
            border-radius: 2px;
            overflow: hidden;
        }

        .password-strength-bar {
            height: 100%;
            width: 0%;
            transition: all 0.3s ease;
            border-radius: 2px;
        }

        .strength-weak { background: #ef4444; width: 25%; }
        .strength-fair { background: #f59e0b; width: 50%; }
        .strength-good { background: #3b82f6; width: 75%; }
        .strength-strong { background: #10b981; width: 100%; }

        .strength-text {
            font-size: 0.75rem;
            margin-top: 0.25rem;
            color: #64748b;
        }

        /* Caps Lock Warning */
        .caps-lock-warning {
            display: none;
            background: #fef3c7;
            border: 1px solid #fcd34d;
            color: #92400e;
            padding: 0.5rem 0.75rem;
            border-radius: 8px;
            font-size: 0.85rem;
            margin-top: 0.5rem;
            animation: slideDown 0.3s ease;
        }

        @keyframes slideDown {
            from { opacity: 0; transform: translateY(-10px); }
            to { opacity: 1; transform: translateY(0); }
        }

        /* Social Login Buttons */
        .social-login {
            display: flex;
            gap: 0.75rem;
            margin-top: 1rem;
        }

        .social-btn {
            flex: 1;
            padding: 0.75rem;
            border: 2px solid #e2e8f0;
            border-radius: 12px;
            background: white;
            color: #475569;
            font-weight: 500;
            font-size: 0.9rem;
            transition: all 0.3s ease;
            display: flex;
            align-items: center;
            justify-content: center;
            gap: 0.5rem;
            cursor: pointer;
        }

        .social-btn:hover {
            border-color: var(--purple-main);
            color: var(--purple-main);
            transform: translateY(-2px);
            box-shadow: 0 4px 12px rgba(139, 92, 246, 0.15);
        }

        .social-btn.google:hover {
            border-color: #ea4335;
            color: #ea4335;
        }

        .social-btn.microsoft:hover {
            border-color: #00a4ef;
            color: #00a4ef;
        }

        /* Session Timeout Warning */
        .session-warning {
            display: none;
            position: fixed;
            top: 20px;
            right: 20px;
            background: white;
            border-radius: 16px;
            box-shadow: 0 10px 40px rgba(0, 0, 0, 0.15);
            padding: 1.25rem;
            z-index: 9999;
            max-width: 350px;
            animation: slideIn 0.3s ease;
        }

        @keyframes slideIn {
            from { opacity: 0; transform: translateX(50px); }
            to { opacity: 1; transform: translateX(0); }
        }

        /* Login Attempts Counter */
        .attempts-warning {
            display: none;
            background: #fef2f2;
            border: 1px solid #fecaca;
            color: #991b1b;
            padding: 0.75rem 1rem;
            border-radius: 10px;
            font-size: 0.85rem;
            margin-bottom: 1rem;
            animation: shake 0.5s ease-in-out;
        }

        /* Keyboard Shortcuts Info */
        .keyboard-shortcuts {
            position: fixed;
            bottom: 20px;
            right: 20px;
            background: rgba(255, 255, 255, 0.9);
            backdrop-filter: blur(10px);
            border-radius: 12px;
            padding: 0.75rem 1rem;
            font-size: 0.8rem;
            color: #64748b;
            box-shadow: 0 4px 12px rgba(0, 0, 0, 0.1);
            z-index: 1000;
        }

        .keyboard-shortcuts kbd {
            background: #f1f5f9;
            border: 1px solid #e2e8f0;
            border-radius: 4px;
            padding: 0.2rem 0.4rem;
            font-family: monospace;
            font-size: 0.75rem;
        }
    </style>
</head>
<body>

<div class="login-container">
    <div class="card login-card">
        
        {{-- HEADER CARD --}}
        <div class="login-header text-center">
            <div class="login-icon-wrapper">
                <i class="bi bi-shop"></i>
            </div>
            <h3 class="fw-bold mb-2" style="color: #1e1b4b;">POS ILHAM</h3>
            <p class="text-muted mb-0" style="font-size: 0.95rem;">Masuk untuk mengelola bisnis Anda</p>
        </div>

        {{-- BODY CARD / FORM LOGIN --}}
        <div class="card-body p-4">
            {{-- LOGIN ATTEMPTS WARNING --}}
            <div class="attempts-warning" id="attemptsWarning">
                <i class="bi bi-shield-exclamation me-2"></i>
                <span id="attemptsText">Terlalu banyak percobaan login gagal. Coba lagi dalam beberapa menit.</span>
            </div>
            
            <form action="{{ route('auth') }}" method="POST" id="loginForm">
                @csrf

                {{-- EMAIL INPUT --}}
                <div class="mb-3">
                    <label for="email" class="form-label fw-semibold" style="color: #475569; font-size: 0.9rem;">Email</label>
                    <div class="input-wrapper">
                        <input type="email" 
                               name="email" 
                               value="{{ old('email') }}"
                               class="form-control @error('email') is-invalid @enderror" 
                               id="email" 
                               placeholder="nama@email.com" 
                               required 
                               autofocus
                               style="padding-left: 2.8rem;">
                        <i class="bi bi-envelope input-icon"></i>
                    </div>
                    @error('email')
                        <div class="badge bg-danger-subtle text-danger border border-danger-subtle error-badge">
                            <i class="bi bi-exclamation-circle me-1"></i> {{ $message }}
                        </div>
                    @enderror
                </div>

                {{-- PASSWORD INPUT --}}
                <div class="mb-3">
                    <label for="password" class="form-label fw-semibold" style="color: #475569; font-size: 0.9rem;">Kata Sandi</label>
                    <div class="input-wrapper">
                        <input type="password" 
                               name="password" 
                               class="form-control @error('password') is-invalid @enderror" 
                               id="password" 
                               placeholder="••••••••" 
                               required
                               style="padding-left: 2.8rem; padding-right: 2.8rem;">
                        <i class="bi bi-lock input-icon"></i>
                        <button type="button" class="password-toggle" onclick="togglePassword()">
                            <i class="bi bi-eye" id="passwordToggleIcon"></i>
                        </button>
                    </div>
                    
                    {{-- CAPS LOCK WARNING --}}
                    <div class="caps-lock-warning" id="capsLockWarning">
                        <i class="bi bi-exclamation-triangle me-2"></i>
                        <strong>Caps Lock aktif!</strong> Pastikan kata sandi benar.
                    </div>
                    
                    {{-- PASSWORD STRENGTH (untuk registrasi, tapi bisa jadi indikator) --}}
                    <div class="password-strength mt-2">
                        <div class="password-strength-bar" id="passwordStrength"></div>
                    </div>
                    <div class="strength-text" id="strengthText"></div>
                    
                    @error('password')
                        <div class="badge bg-danger-subtle text-danger border border-danger-subtle error-badge">
                            <i class="bi bi-exclamation-circle me-1"></i> {{ $message }}
                        </div>
                    @enderror
                </div>

                {{-- REMEMBER ME & FORGOT PASSWORD --}}
                <div class="d-flex justify-content-between align-items-center mb-4">
                    <div class="remember-me">
                        <input type="checkbox" name="remember" id="remember">
                        <label for="remember">Ingat saya</label>
                    </div>
                    <a href="#" class="forgot-password" onclick="showForgotPassword()">
                        Lupa kata sandi?
                    </a>
                </div>

                {{-- SUBMIT BUTTON --}}
                <div class="d-grid">
                    <button type="submit" class="btn btn-gradient-login d-flex align-items-center justify-content-center gap-2" id="loginButton">
                        <span>Masuk</span>
                        <div class="loading-spinner"></div>
                        <i class="bi bi-box-arrow-in-right fs-5"></i>
                    </button>
                </div>
            </form>

            {{-- SOCIAL LOGIN (Optional) --}}
            <div class="divider">
                <span>atau masuk dengan</span>
            </div>
            
            <div class="social-login">
                <button class="social-btn google" onclick="socialLogin('google')">
                    <i class="bi bi-google"></i>
                    <span>Google</span>
                </button>
                <button class="social-btn microsoft" onclick="socialLogin('microsoft')">
                    <i class="bi bi-microsoft"></i>
                    <span>Microsoft</span>
                </button>
            </div>

            {{-- FOOTER LINK --}}
            <div class="text-center mt-4">
                <p class="text-muted mb-0" style="font-size: 0.9rem;">
                    Belum punya akun? 
                    <a href="#" class="fw-bold" style="color: var(--purple-main); text-decoration: none;" onclick="showRegisterInfo()">Hubungi Admin</a>
                </p>
            </div>
        </div>

    </div>
</div>

{{-- KEYBOARD SHORTCUTS INFO --}}
<div class="keyboard-shortcuts">
    <kbd>Enter</kbd> Login <kbd>Tab</kbd> Navigate
</div>

{{-- SESSION TIMEOUT WARNING --}}
<div class="session-warning" id="sessionWarning">
    <div class="d-flex align-items-start gap-3">
        <div class="text-warning">
            <i class="bi bi-clock-history fs-4"></i>
        </div>
        <div>
            <h6 class="fw-bold mb-1" style="color: #1e1b4b;">Sesi Hampir Habis</h6>
            <p class="mb-2" style="font-size: 0.85rem; color: #64748b;">Sesi Anda akan berakhir dalam <span id="sessionTimer">5:00</span> menit.</p>
            <div class="d-flex gap-2">
                <button class="btn btn-sm btn-primary" style="background: var(--purple-main); border: none;" onclick="extendSession()">Perpanjang Sesi</button>
                <button class="btn btn-sm btn-outline-secondary" onclick="logoutNow()">Keluar Sekarang</button>
            </div>
        </div>
    </div>
</div>

<!-- SCRIPT SWEETALERT2 -->
<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>

<script>
    // Toggle Password Visibility
    function togglePassword() {
        const passwordInput = document.getElementById('password');
        const toggleIcon = document.getElementById('passwordToggleIcon');
        
        if (passwordInput.type === 'password') {
            passwordInput.type = 'text';
            toggleIcon.classList.remove('bi-eye');
            toggleIcon.classList.add('bi-eye-slash');
        } else {
            passwordInput.type = 'password';
            toggleIcon.classList.remove('bi-eye-slash');
            toggleIcon.classList.add('bi-eye');
        }
    }

    // Caps Lock Detection
    const passwordInput = document.getElementById('password');
    const capsLockWarning = document.getElementById('capsLockWarning');

    passwordInput.addEventListener('keydown', function(e) {
        if (e.getModifierState && e.getModifierState('CapsLock')) {
            capsLockWarning.style.display = 'block';
        } else {
            capsLockWarning.style.display = 'none';
        }
    });

    passwordInput.addEventListener('keyup', function(e) {
        if (e.getModifierState && e.getModifierState('CapsLock')) {
            capsLockWarning.style.display = 'block';
        } else {
            capsLockWarning.style.display = 'none';
        }
    });

    // Password Strength Indicator
    passwordInput.addEventListener('input', function() {
        const password = this.value;
        const strengthBar = document.getElementById('passwordStrength');
        const strengthText = document.getElementById('strengthText');
        
        let strength = 0;
        if (password.length >= 8) strength++;
        if (password.match(/[a-z]/) && password.match(/[A-Z]/)) strength++;
        if (password.match(/\d/)) strength++;
        if (password.match(/[^a-zA-Z\d]/)) strength++;
        
        strengthBar.className = 'password-strength-bar';
        
        switch(strength) {
            case 0:
            case 1:
                strengthBar.classList.add('strength-weak');
                strengthText.textContent = 'Lemah';
                strengthText.style.color = '#ef4444';
                break;
            case 2:
                strengthBar.classList.add('strength-fair');
                strengthText.textContent = 'Sedang';
                strengthText.style.color = '#f59e0b';
                break;
            case 3:
                strengthBar.classList.add('strength-good');
                strengthText.textContent = 'Kuat';
                strengthText.style.color = '#3b82f6';
                break;
            case 4:
                strengthBar.classList.add('strength-strong');
                strengthText.textContent = 'Sangat Kuat';
                strengthText.style.color = '#10b981';
                break;
        }
    });

    // Login Attempts Counter (Simulation)
    let loginAttempts = 0;
    const maxAttempts = 5;
    
    document.getElementById('loginForm').addEventListener('submit', function(e) {
        // This is a simulation - in real app, you'd track this server-side
        loginAttempts++;
        
        if (loginAttempts >= maxAttempts) {
            e.preventDefault();
            document.getElementById('attemptsWarning').style.display = 'block';
            document.getElementById('attemptsText').textContent = `Terlalu banyak percobaan login gagal. Akun terkunci sementara. Coba lagi dalam 15 menit.`;
            document.getElementById('loginButton').disabled = true;
            
            // Simulate account lockout
            setTimeout(() => {
                loginAttempts = 0;
                document.getElementById('attemptsWarning').style.display = 'none';
                document.getElementById('loginButton').disabled = false;
            }, 15 * 60 * 1000); // 15 minutes
        }
    });

    // Show Forgot Password Modal
    function showForgotPassword() {
        Swal.fire({
            title: 'Lupa Kata Sandi?',
            text: 'Masukkan email Anda untuk mereset kata sandi',
            input: 'email',
            inputPlaceholder: 'nama@email.com',
            showCancelButton: true,
            confirmButtonText: 'Kirim Link Reset',
            cancelButtonText: 'Batal',
            confirmButtonColor: '#8b5cf6',
            cancelButtonColor: '#64748b',
            customClass: {
                popup: 'rounded-4'
            },
            preConfirm: (email) => {
                if (!email) {
                    Swal.showValidationMessage('Email diperlukan');
                }
                return email;
            }
        }).then((result) => {
            if (result.isConfirmed) {
                Swal.fire({
                    icon: 'success',
                    title: 'Link Reset Terkirim',
                    text: 'Link reset kata sandi telah dikirim ke email Anda',
                    confirmButtonColor: '#8b5cf6',
                    customClass: {
                        popup: 'rounded-4'
                    }
                });
            }
        });
    }

    // Social Login (Real Implementation)
    function socialLogin(provider) {
        if (provider === 'google') {
            window.location.href = "{{ route('auth.google') }}";
        } else if (provider === 'microsoft') {
            Swal.fire({
                title: 'Login dengan Microsoft',
                text: 'Fitur ini akan segera tersedia',
                icon: 'info',
                confirmButtonColor: '#8b5cf6',
                customClass: {
                    popup: 'rounded-4'
                }
            });
        }
    }

    // Show Register Info
    function showRegisterInfo() {
        Swal.fire({
            title: 'Daftar Akun Baru',
            html: `
                <div style="text-align: left;">
                    <p>Untuk membuat akun baru, silakan hubungi administrator sistem:</p>
                    <ul style="margin-top: 1rem; padding-left: 1.5rem;">
                        <li>Admin POS ILHAM</li>
                        <li>Email: admin@posilham.com</li>
                        <li>Telepon: +62 812-3456-7890</li>
                    </ul>
                    <p style="margin-top: 1rem; font-size: 0.9rem; color: #64748b;">
                        Pastikan untuk menyertakan:
                    </p>
                    <ul style="font-size: 0.85rem; color: #64748b;">
                        <li>Nama lengkap</li>
                        <li>Email aktif</li>
                        <li>Role yang dibutuhkan (Admin/Kasir)</li>
                    </ul>
                </div>
            `,
            confirmButtonColor: '#8b5cf6',
            customClass: {
                popup: 'rounded-4'
            }
        });
    }

    // Session Timeout Warning (Simulation)
    let sessionTime = 5 * 60; // 5 minutes in seconds
    let sessionInterval;

    function startSessionTimer() {
        sessionInterval = setInterval(() => {
            sessionTime--;
            const minutes = Math.floor(sessionTime / 60);
            const seconds = sessionTime % 60;
            document.getElementById('sessionTimer').textContent = `${minutes}:${seconds.toString().padStart(2, '0')}`;
            
            if (sessionTime <= 0) {
                clearInterval(sessionInterval);
                logoutNow();
            }
        }, 1000);
    }

    function extendSession() {
        sessionTime = 5 * 60;
        document.getElementById('sessionWarning').style.display = 'none';
        Swal.fire({
            icon: 'success',
            title: 'Sesi Diperpanjang',
            text: 'Sesi Anda telah diperpanjang 5 menit lagi',
            timer: 2000,
            showConfirmButton: false,
            confirmButtonColor: '#8b5cf6',
            customClass: {
                popup: 'rounded-4'
            }
        });
    }

    function logoutNow() {
        window.location.href = '/logout';
    }

    // Form Loading State
    document.getElementById('loginForm').addEventListener('submit', function() {
        const button = document.getElementById('loginButton');
        button.classList.add('loading');
        button.disabled = true;
    });

    // Keyboard Shortcuts
    document.addEventListener('keydown', function(e) {
        if (e.key === 'Enter' && !e.shiftKey) {
            const activeElement = document.activeElement;
            if (activeElement.tagName !== 'BUTTON' && activeElement.tagName !== 'TEXTAREA') {
                e.preventDefault();
                document.getElementById('loginForm').dispatchEvent(new Event('submit'));
            }
        }
    });

    {{-- POP-UP SUKSES --}}
    @if(session('success'))
        Swal.fire({
            icon: 'success',
            title: 'Berhasil!',
            text: "{{ session('success') }}",
            timer: 2500,
            showConfirmButton: false,
            confirmButtonColor: '#8b5cf6',
            customClass: {
                popup: 'rounded-4'
            }
        });
    @endif

    {{-- POP-UP GAGAL LOGIN --}}
    @if(session('error'))
        Swal.fire({
            icon: 'error',
            title: 'Gagal Masuk',
            text: "{{ session('error') }}",
            confirmButtonColor: '#8b5cf6',
            customClass: {
                popup: 'rounded-4'
            }
        });
        
        // Show attempts warning on error
        loginAttempts++;
        if (loginAttempts >= 3) {
            document.getElementById('attemptsWarning').style.display = 'block';
            document.getElementById('attemptsText').textContent = `Peringatan: ${loginAttempts}/${maxAttempts} percobaan gagal. Akun akan terkunci setelah ${maxAttempts} percobaan.`;
        }
    @endif
</script>

</body>
</html>
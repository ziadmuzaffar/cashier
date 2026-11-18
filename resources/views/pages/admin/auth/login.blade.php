<!DOCTYPE html>
<html lang="ar" dir="rtl">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>تسجيل الدخول | نظام الكاشير الذكي</title>

    <!-- Google Fonts: Cairo -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Cairo:wght@300;400;500;600;700;800;900&display=swap" rel="stylesheet">

    <!-- Bootstrap 5 RTL -->
    <link rel="stylesheet" href="{{ asset('assets/admin/css/bootstrap.rtl.min.css') }}">

    <!-- FontAwesome 6 -->
    <link rel="stylesheet" href="{{ asset('assets/admin/css/all.min.css') }}">

    <style>
        :root {
            --primary: #4f46e5;
            --primary-hover: #4338ca;
            --primary-rgb: 79, 70, 229;
            --secondary: #0ea5e9;
            --secondary-rgb: 14, 165, 233;
            --dark: #0f172a;
            --light: #f8fafc;
            --gray: #64748b;
            --border-color: #e2e8f0;
            --shadow-indigo: rgba(79, 70, 229, 0.15);
            --transition-speed: 0.3s;
        }

        * {
            font-family: 'Cairo', sans-serif;
        }

        body {
            background-color: var(--light);
            color: var(--dark);
            min-height: 100vh;
            display: flex;
            align-items: stretch;
            overflow-x: hidden;
            margin: 0;
            padding: 0;
        }

        /* Container Layout */
        .login-wrapper {
            display: flex;
            width: 100%;
            min-height: 100vh;
        }

        /* Showcase Left Side (Desktop Only) */
        .showcase-column {
            position: relative;
            flex: 1.2;
            background: linear-gradient(135deg, var(--primary) 0%, var(--secondary) 100%);
            display: flex;
            flex-direction: column;
            justify-content: space-between;
            padding: 3rem;
            color: #ffffff;
            overflow: hidden;
            z-index: 1;
        }

        /* Decorative background graphics */
        .showcase-column::before {
            content: '';
            position: absolute;
            width: 400px;
            height: 400px;
            border-radius: 50%;
            background: radial-gradient(circle, rgba(255,255,255,0.15) 0%, rgba(255,255,255,0) 70%);
            top: -100px;
            right: -100px;
            z-index: -1;
            animation: floatGlow 8s ease-in-out infinite alternate;
        }

        .showcase-column::after {
            content: '';
            position: absolute;
            width: 500px;
            height: 500px;
            border-radius: 50%;
            background: radial-gradient(circle, rgba(255,255,255,0.1) 0%, rgba(255,255,255,0) 70%);
            bottom: -150px;
            left: -150px;
            z-index: -1;
            animation: floatGlow 12s ease-in-out infinite alternate-reverse;
        }

        /* Subtle grid background overlay */
        .grid-overlay {
            position: absolute;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
            background-image: linear-gradient(rgba(255, 255, 255, 0.05) 1px, transparent 1px),
                              linear-gradient(90deg, rgba(255, 255, 255, 0.05) 1px, transparent 1px);
            background-size: 30px 30px;
            background-position: center;
            opacity: 0.8;
            z-index: -2;
        }

        .showcase-header {
            display: flex;
            align-items: center;
            gap: 12px;
        }

        .showcase-logo {
            width: 48px;
            height: 48px;
            background: rgba(255, 255, 255, 0.2);
            backdrop-filter: blur(10px);
            border: 1px solid rgba(255, 255, 255, 0.3);
            border-radius: 12px;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 1.5rem;
            box-shadow: 0 8px 32px 0 rgba(31, 38, 135, 0.15);
        }

        .showcase-brand-name {
            font-weight: 800;
            font-size: 1.5rem;
            letter-spacing: 0.5px;
        }

        /* Glassmorphism POS Preview Card */
        .preview-card {
            background: rgba(255, 255, 255, 0.1);
            backdrop-filter: blur(16px);
            -webkit-backdrop-filter: blur(16px);
            border: 1px solid rgba(255, 255, 255, 0.2);
            border-radius: 24px;
            padding: 2rem;
            margin: 2rem 0;
            box-shadow: 0 20px 40px rgba(0, 0, 0, 0.15);
            transform: translateY(0px);
            animation: cardFloat 6s ease-in-out infinite;
        }

        .preview-header {
            display: flex;
            justify-content: space-between;
            align-items: center;
            border-bottom: 1px solid rgba(255, 255, 255, 0.15);
            padding-bottom: 1rem;
            margin-bottom: 1rem;
        }

        .preview-status {
            font-size: 0.8rem;
            background: rgba(16, 185, 129, 0.2);
            color: #34d399;
            padding: 4px 12px;
            border-radius: 20px;
            border: 1px solid rgba(16, 185, 129, 0.3);
            display: flex;
            align-items: center;
            gap: 6px;
            font-weight: 600;
        }

        .preview-status::before {
            content: '';
            width: 8px;
            height: 8px;
            border-radius: 50%;
            background-color: #10b981;
            display: inline-block;
            box-shadow: 0 0 8px #10b981;
            animation: pulseGreen 1.5s infinite;
        }

        .preview-metric {
            display: flex;
            align-items: center;
            justify-content: space-between;
            margin-bottom: 1rem;
            background: rgba(255, 255, 255, 0.05);
            padding: 0.75rem 1.25rem;
            border-radius: 12px;
            border: 1px solid rgba(255, 255, 255, 0.05);
            transition: all var(--transition-speed);
        }

        .preview-metric:hover {
            background: rgba(255, 255, 255, 0.1);
            transform: scale(1.02);
        }

        .preview-metric:last-child {
            margin-bottom: 0;
        }

        .metric-title {
            font-size: 0.9rem;
            opacity: 0.85;
            display: flex;
            align-items: center;
            gap: 8px;
        }

        .metric-value {
            font-weight: 700;
            font-size: 1.1rem;
        }

        /* Showcase Features List */
        .features-list {
            margin-bottom: 2rem;
        }

        .feature-item {
            display: flex;
            align-items: center;
            gap: 15px;
            margin-bottom: 1.25rem;
        }

        .feature-icon-wrapper {
            width: 40px;
            height: 40px;
            background: rgba(255, 255, 255, 0.15);
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 1.1rem;
            transition: transform var(--transition-speed);
        }

        .feature-item:hover .feature-icon-wrapper {
            transform: scale(1.15) rotate(5deg);
        }

        .feature-text {
            font-weight: 500;
            font-size: 1.05rem;
        }

        .showcase-footer {
            border-top: 1px solid rgba(255, 255, 255, 0.15);
            padding-top: 1.5rem;
            font-size: 0.9rem;
            opacity: 0.8;
            font-weight: 400;
            line-height: 1.6;
        }

        /* Form Right Side */
        .form-column {
            flex: 0.9;
            background-color: #ffffff;
            display: flex;
            align-items: center;
            justify-content: center;
            padding: 3rem;
            position: relative;
        }

        .form-container {
            width: 100%;
            max-width: 440px;
            animation: fadeInUp 0.6s cubic-bezier(0.16, 1, 0.3, 1) both;
        }

        .form-header {
            margin-bottom: 2.5rem;
            text-align: center;
        }

        .form-logo-mobile {
            display: none;
            width: 60px;
            height: 60px;
            background: linear-gradient(135deg, var(--primary) 0%, var(--secondary) 100%);
            border-radius: 16px;
            align-items: center;
            justify-content: center;
            margin: 0 auto 1.5rem auto;
            color: #ffffff;
            font-size: 1.8rem;
            box-shadow: 0 10px 25px rgba(79, 70, 229, 0.25);
        }

        .form-title {
            font-weight: 800;
            font-size: 1.8rem;
            color: var(--dark);
            margin-bottom: 0.5rem;
        }

        .form-subtitle {
            color: var(--gray);
            font-size: 0.95rem;
        }

        /* Input Controls custom styling */
        .form-label {
            font-weight: 600;
            font-size: 0.9rem;
            color: var(--dark);
            margin-bottom: 0.5rem;
        }

        .input-group-custom {
            position: relative;
            display: flex;
            align-items: center;
            width: 100%;
            background-color: var(--light);
            border: 1px solid var(--border-color);
            border-radius: 12px;
            transition: all var(--transition-speed);
        }

        .input-group-custom:focus-within {
            border-color: var(--primary);
            box-shadow: 0 0 0 4px var(--shadow-indigo);
            background-color: #ffffff;
        }

        .input-group-custom .form-control-custom {
            border: none;
            background: transparent;
            padding: 0.75rem 1rem 0.75rem 0.5rem;
            font-size: 0.95rem;
            flex-grow: 1;
            color: var(--dark);
            height: 48px;
        }

        .input-group-custom .form-control-custom:focus {
            outline: none;
        }

        .input-group-custom .input-icon-start {
            color: var(--gray);
            padding-right: 1.25rem;
            font-size: 1.1rem;
            display: flex;
            align-items: center;
            justify-content: center;
            width: 45px;
            transition: color var(--transition-speed);
        }

        .input-group-custom:focus-within .input-icon-start {
            color: var(--primary);
        }

        .input-group-custom .btn-toggle-password {
            background: transparent;
            border: none;
            padding-left: 1.25rem;
            color: var(--gray);
            cursor: pointer;
            transition: color var(--transition-speed);
            display: flex;
            align-items: center;
            height: 100%;
        }

        .input-group-custom .btn-toggle-password:hover {
            color: var(--dark);
        }

        /* Action Row (Remember me & Forgot Password) */
        .form-actions-row {
            display: flex;
            align-items: center;
            justify-content: space-between;
            margin-top: 1.25rem;
            margin-bottom: 2rem;
            font-size: 0.9rem;
        }

        .form-check-input-custom {
            width: 18px;
            height: 18px;
            border-radius: 4px;
            border: 1px solid var(--border-color);
            cursor: pointer;
            transition: all var(--transition-speed);
        }

        .form-check-input-custom:checked {
            background-color: var(--primary);
            border-color: var(--primary);
        }

        .form-check-label-custom {
            cursor: pointer;
            font-weight: 500;
            user-select: none;
        }

        .forgot-password-link {
            color: var(--primary);
            text-decoration: none;
            font-weight: 600;
            transition: color var(--transition-speed);
        }

        .forgot-password-link:hover {
            color: var(--primary-hover);
            text-decoration: underline;
        }

        /* Login Button Styling */
        .btn-login {
            background: linear-gradient(135deg, var(--primary) 0%, var(--primary-hover) 100%);
            color: #ffffff;
            border: none;
            border-radius: 12px;
            width: 100%;
            height: 48px;
            font-size: 1.05rem;
            font-weight: 700;
            display: flex;
            align-items: center;
            justify-content: center;
            gap: 10px;
            box-shadow: 0 4px 12px rgba(79, 70, 229, 0.25);
            transition: all var(--transition-speed);
            position: relative;
            overflow: hidden;
        }

        .btn-login:hover {
            transform: translateY(-2px);
            box-shadow: 0 8px 20px rgba(79, 70, 229, 0.35);
        }

        .btn-login:active {
            transform: translateY(0);
        }

        .btn-login:disabled {
            opacity: 0.75;
            cursor: not-allowed;
            transform: none;
        }

        /* Custom Alert styling */
        .alert-custom {
            border: 1px solid rgba(220, 38, 38, 0.2);
            background-color: rgba(254, 242, 242, 0.85);
            color: #dc2626;
            border-radius: 12px;
            padding: 1rem;
            margin-bottom: 1.5rem;
            font-size: 0.9rem;
            display: flex;
            align-items: flex-start;
            gap: 10px;
            animation: shakeAlert 0.4s ease-in-out;
        }

        .alert-custom i {
            font-size: 1.2rem;
            margin-top: 2px;
        }

        .alert-custom ul {
            margin: 0;
            padding-right: 1.25rem;
        }

        /* Animations */
        @keyframes floatGlow {
            0% {
                transform: translateY(0) scale(1);
            }
            100% {
                transform: translateY(-30px) scale(1.1);
            }
        }

        @keyframes cardFloat {
            0%, 100% {
                transform: translateY(0px) rotate(0deg);
            }
            50% {
                transform: translateY(-12px) rotate(1deg);
            }
        }

        @keyframes pulseGreen {
            0% {
                box-shadow: 0 0 0 0 rgba(16, 185, 129, 0.7);
            }
            70% {
                box-shadow: 0 0 0 6px rgba(16, 185, 129, 0);
            }
            100% {
                box-shadow: 0 0 0 0 rgba(16, 185, 129, 0);
            }
        }

        @keyframes fadeInUp {
            from {
                opacity: 0;
                transform: translateY(20px);
            }
            to {
                opacity: 1;
                transform: translateY(0);
            }
        }

        @keyframes shakeAlert {
            0%, 100% { transform: translateX(0); }
            20%, 60% { transform: translateX(-6px); }
            40%, 80% { transform: translateX(6px); }
        }

        /* Responsive Breakpoints */
        @media (max-width: 991.98px) {
            .showcase-column {
                display: none;
            }

            .form-column {
                flex: 1;
                padding: 2rem 1.5rem;
                background-color: var(--light);
            }

            .form-container {
                background-color: #ffffff;
                padding: 2.5rem 2rem;
                border-radius: 24px;
                box-shadow: 0 10px 30px rgba(0, 0, 0, 0.04), 0 1px 3px rgba(0, 0, 0, 0.02);
            }

            .form-logo-mobile {
                display: flex;
            }
        }

        @media (max-width: 480px) {
            .form-container {
                padding: 2rem 1.25rem;
                box-shadow: none;
                background: transparent;
            }
            .form-column {
                background-color: #ffffff;
            }
            .form-logo-mobile {
                margin-bottom: 1rem;
            }
        }
    </style>
</head>

<body>

    <div class="login-wrapper">
        <!-- Showcase Column (Left side) -->
        <div class="showcase-column">
            <div class="grid-overlay"></div>

            <!-- Showcase Header -->
            <div class="showcase-header">
                <div class="showcase-logo">
                    <i class="fa-solid fa-cash-register text-white"></i>
                </div>
                <span class="showcase-brand-name">الكاشير الذكي</span>
            </div>

            <!-- Showcase Middle Visual (Interactive card representation) -->
            <div class="preview-card">
                <div class="preview-header">
                    <span class="fw-bold fs-5">لوحة تحكم الفرع الرئيسي</span>
                    <span class="preview-status">نشط الآن</span>
                </div>
                
                <div class="preview-metric">
                    <span class="metric-title"><i class="fa-solid fa-chart-line text-info"></i> المبيعات اليومية</span>
                    <span class="metric-value text-info">2,450.50 {{ $currency_symbol }}</span>
                </div>

                <div class="preview-metric">
                    <span class="metric-title"><i class="fa-solid fa-receipt text-success"></i> فواتير اليوم</span>
                    <span class="metric-value text-success">48 فاتورة</span>
                </div>

                <div class="preview-metric">
                    <span class="metric-title"><i class="fa-solid fa-vault text-warning"></i> حالة الصندوق</span>
                    <span class="metric-value text-warning">متطابق ومغلق</span>
                </div>
            </div>

            <!-- Showcase Features List -->
            <div>
                <div class="features-list">
                    <div class="feature-item">
                        <div class="feature-icon-wrapper">
                            <i class="fa-solid fa-bolt"></i>
                        </div>
                        <span class="feature-text">نظام مبيعات Pos متكامل فائق السرعة.</span>
                    </div>

                    <div class="feature-item">
                        <div class="feature-icon-wrapper">
                            <i class="fa-solid fa-boxes-stacked"></i>
                        </div>
                        <span class="feature-text">تحديث فوري وجرد آلي للمخزون والمستودعات.</span>
                    </div>

                    <div class="feature-item">
                        <div class="feature-icon-wrapper">
                            <i class="fa-solid fa-file-invoice-dollar"></i>
                        </div>
                        <span class="feature-text">متوافق بالكامل مع متطلبات هيئة الزكاة والضريبة والجمارك.</span>
                    </div>
                </div>

                <div class="showcase-footer">
                    <p class="mb-0">جميع الحقوق محفوظة © {{ date('Y') }} نظام الكاشير الذكي لإدارة الأعمال التجارية.</p>
                </div>
            </div>
        </div>

        <!-- Form Column (Right side / Full screen on mobile) -->
        <div class="form-column">
            <div class="form-container">
                <!-- Mobile Logo -->
                <div class="form-logo-mobile">
                    <i class="fa-solid fa-cash-register"></i>
                </div>

                <div class="form-header">
                    <h1 class="form-title">مرحباً بك مجدداً 👋</h1>
                    <p class="form-subtitle">سجل دخولك الآن للبدء بإدارة متجرك ومبيعاتك</p>
                </div>

                <!-- Validation Alerts -->
                @if ($errors->any())
                    <div class="alert-custom" role="alert">
                        <i class="fa-solid fa-triangle-exclamation"></i>
                        <div>
                            <span class="fw-bold">حدث خطأ أثناء تسجيل الدخول:</span>
                            <ul class="mb-0 mt-1">
                                @foreach ($errors->all() as $error)
                                    <li>{{ $error }}</li>
                                @endforeach
                            </ul>
                        </div>
                    </div>
                @endif

                @if(session('success'))
                    <div class="alert alert-success border-0 rounded-3 mb-4 py-3" role="alert" style="background-color: #ecfdf5; color: #059669; font-size: 0.9rem;">
                        <i class="fa-regular fa-circle-check me-2 fs-5"></i>
                        {{ session('success') }}
                    </div>
                @endif

                <!-- Login Form -->
                <form action="{{ url('admin/login') }}" method="POST" id="loginForm">
                    @csrf

                    <!-- Email Input -->
                    <div class="mb-4">
                        <label for="email" class="form-label">البريد الإلكتروني</label>
                        <div class="input-group-custom @error('email') border-danger @enderror">
                            <div class="input-icon-start">
                                <i class="fa-regular fa-envelope"></i>
                            </div>
                            <input type="email" name="email" id="email" 
                                   class="form-control-custom" 
                                   placeholder="name@company.com" 
                                   value="{{ old('email') }}" 
                                   required autocomplete="email" autofocus>
                        </div>
                    </div>

                    <!-- Password Input -->
                    <div class="mb-3">
                        <label for="password" class="form-label">كلمة المرور</label>
                        <div class="input-group-custom @error('password') border-danger @enderror">
                            <div class="input-icon-start">
                                <i class="fa-solid fa-lock"></i>
                            </div>
                            <input type="password" name="password" id="password" 
                                   class="form-control-custom" 
                                   placeholder="••••••••" 
                                   required autocomplete="current-password">
                            <button type="button" class="btn-toggle-password" id="togglePasswordBtn" title="إظهار/إخفاء كلمة المرور">
                                <i class="fa-regular fa-eye" id="togglePasswordIcon"></i>
                            </button>
                        </div>
                    </div>

                    <!-- Actions: Remember me & Forgot Password -->
                    <div class="form-actions-row">
                        <div class="form-check d-flex align-items-center gap-2 m-0 p-0">
                            <input class="form-check-input form-check-input-custom m-0" type="checkbox" name="remember" id="remember" {{ old('remember') ? 'checked' : '' }}>
                            <label class="form-check-label form-check-label-custom m-0 text-muted" for="remember">
                                تذكرني على هذا الجهاز
                            </label>
                        </div>
                        <a href="#" class="forgot-password-link">هل نسيت كلمة المرور؟</a>
                    </div>

                    <!-- Submit Button -->
                    <button type="submit" class="btn-login" id="submitBtn">
                        <span id="btnText">تسجيل الدخول</span>
                        <i class="fa-solid fa-arrow-left-long" id="btnIcon"></i>
                        <span class="spinner-border spinner-border-sm d-none" id="btnSpinner" role="status" aria-hidden="true"></span>
                    </button>
                </form>
            </div>
        </div>
    </div>

    <!-- Script: Interactive behaviors -->
    <script>
        document.addEventListener('DOMContentLoaded', function () {
            const passwordInput = document.getElementById('password');
            const togglePasswordBtn = document.getElementById('togglePasswordBtn');
            const togglePasswordIcon = document.getElementById('togglePasswordIcon');
            const loginForm = document.getElementById('loginForm');
            const submitBtn = document.getElementById('submitBtn');
            const btnText = document.getElementById('btnText');
            const btnIcon = document.getElementById('btnIcon');
            const btnSpinner = document.getElementById('btnSpinner');

            // 1. Toggle Password Visibility
            togglePasswordBtn.addEventListener('click', function () {
                const type = passwordInput.getAttribute('type') === 'password' ? 'text' : 'password';
                passwordInput.setAttribute('type', type);
                
                // Toggle eye icon class
                if (type === 'text') {
                    togglePasswordIcon.classList.remove('fa-eye');
                    togglePasswordIcon.classList.add('fa-eye-slash');
                } else {
                    togglePasswordIcon.classList.remove('fa-eye-slash');
                    togglePasswordIcon.classList.add('fa-eye');
                }
            });

            // 2. Submit Button Loading State
            loginForm.addEventListener('submit', function () {
                submitBtn.disabled = true;
                btnText.textContent = 'جاري تسجيل الدخول...';
                btnIcon.classList.add('d-none');
                btnSpinner.classList.remove('d-none');
            });
        });
    </script>
</body>

</html>

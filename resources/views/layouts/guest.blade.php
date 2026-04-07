<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1, viewport-fit=cover">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <meta name="theme-color" content="#667eea">
    <meta name="apple-mobile-web-app-capable" content="yes">
    <meta name="apple-mobile-web-app-status-bar-style" content="black-translucent">

    <title>{{ config('app.name', 'Edulitra') }}</title>

    <!-- Fonts -->
    <link rel="preconnect" href="https://fonts.bunny.net">
    <link href="https://fonts.bunny.net/css?family=figtree:400,500,600,700&display=swap" rel="stylesheet" />

    <!-- Bootstrap 5.3 CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <!-- Bootstrap Icons -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.10.0/font/bootstrap-icons.css" rel="stylesheet">
    <!-- Bootstrap JS -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>

    <style>
        :root {
            --primary-color: #667eea;
            --primary-dark: #5568d3;
            --secondary-color: #764ba2;
            --gradient-primary: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            --gradient-hover: linear-gradient(135deg, #5a71d4 0%, #6a4190 100%);
            --text-dark: #1e293b;
            --text-muted: #64748b;
            --text-light: #94a3b8;
            --border-color: #e2e8f0;
            --bg-light: #f8fafc;
            --shadow-sm: 0 1px 3px rgba(0, 0, 0, 0.08);
            --shadow-md: 0 4px 12px rgba(0, 0, 0, 0.1);
            --shadow-lg: 0 10px 40px rgba(102, 126, 234, 0.15);
        }

        * {
            font-family: 'Figtree', sans-serif;
            -webkit-tap-highlight-color: transparent;
            box-sizing: border-box;
        }

        html {
            height: auto;
            min-height: 100vh;
        }

        body {
            height: auto;
            min-height: 100vh;
            margin: 0;
            padding: 0;
            font-size: 16px;
            line-height: 1.5;
            background: var(--gradient-primary);
            display: flex;
            align-items: flex-start;
            justify-content: center;
            color: var(--text-dark);
            -webkit-font-smoothing: antialiased;
            -moz-osx-font-smoothing: grayscale;
            padding: 1.5rem 1rem;
            overflow-y: auto;
        }

        /* Images */
        img {
            max-width: 100%;
            height: auto;
        }

        .auth-wrapper {
            width: 100%;
            max-width: 420px;
            display: flex;
            justify-content: center;
            align-items: flex-start;
            padding: 1rem 0;
        }

        /* Auth Card */
        .auth-card {
            border: none;
            border-radius: 1rem;
            box-shadow: var(--shadow-lg);
            background: white;
            overflow: visible;
            width: 100%;
            transition: transform 0.3s ease, box-shadow 0.3s ease;
        }

        .auth-card:hover {
            transform: translateY(-2px);
            box-shadow: 0 15px 50px rgba(102, 126, 234, 0.2);
        }

        .card-body-custom {
            padding: 1.5rem 1.25rem;
            overflow: visible;
        }

        /* Logo & Header */
        .auth-header {
            text-align: center;
            margin-bottom: 1.25rem;
        }

        .auth-icon {
            width: 70px;
            height: 70px;
            background: transparent;
            border-radius: 1rem;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            margin-bottom: 0.75rem;
            padding: 4px;
            box-shadow: 0 4px 15px rgba(102, 126, 234, 0.15);
            animation: float 3s ease-in-out infinite;
            overflow: hidden;
        }

        .auth-icon img {
            width: 100%;
            height: 100%;
            object-fit: contain;
        }

        .auth-icon i {
            font-size: 1.75rem;
            color: white;
        }

        @keyframes float {
            0%, 100% { transform: translateY(0); }
            50% { transform: translateY(-5px); }
        }

        .auth-title {
            font-size: 1.5rem;
            font-weight: 700;
            color: var(--text-dark);
            margin-bottom: 0.25rem;
        }

        .auth-subtitle {
            font-size: 0.875rem;
            color: var(--text-muted);
            margin: 0;
        }

        /* Form styling */
        .form-group {
            margin-bottom: 1rem;
        }

        .form-label-custom {
            display: block;
            font-size: 0.875rem;
            font-weight: 600;
            color: var(--text-dark);
            margin-bottom: 0.375rem;
        }

        .input-group-custom {
            position: relative;
        }

        .input-group-custom .input-icon {
            position: absolute;
            left: 0.875rem;
            top: 50%;
            transform: translateY(-50%);
            color: var(--text-light);
            font-size: 1rem;
            z-index: 10;
            transition: color 0.3s ease;
        }

        .form-control-custom {
            width: 100%;
            border: 2px solid var(--border-color);
            border-radius: 0.5rem;
            padding: 0.75rem 1rem 0.75rem 2.5rem;
            font-size: 1rem;
            font-weight: 500;
            color: var(--text-dark);
            background: var(--bg-light);
            transition: all 0.3s ease;
            min-height: 48px;
        }

        .form-control-custom:focus {
            border-color: var(--primary-color);
            background: white;
            box-shadow: 0 0 0 4px rgba(102, 126, 234, 0.15);
            outline: none;
        }

        .form-control-custom:focus + .input-icon,
        .form-control-custom:focus ~ .input-icon {
            color: var(--primary-color);
        }

        .form-control-custom::placeholder {
            color: var(--text-light);
            font-weight: 400;
        }

        .form-control-custom.is-invalid {
            border-color: #ef4444;
            background: #fef2f2;
        }

        .form-control-custom.is-invalid:focus {
            box-shadow: 0 0 0 4px rgba(239, 68, 68, 0.15);
        }

        .form-helper {
            font-size: 0.75rem;
            color: var(--text-muted);
            margin-top: 0.25rem;
            display: flex;
            align-items: center;
            gap: 0.25rem;
        }

        .invalid-feedback-custom {
            font-size: 0.8125rem;
            color: #ef4444;
            margin-top: 0.25rem;
            display: flex;
            align-items: center;
            gap: 0.375rem;
            font-weight: 500;
        }

        /* Checkbox */
        .form-check-custom {
            display: flex;
            align-items: flex-start;
            padding: 0;
            margin-bottom: 1rem;
        }

        .form-check-custom .form-check-input {
            width: 1.125rem;
            height: 1.125rem;
            margin: 0;
            margin-top: 0.125rem;
            border: 2px solid var(--border-color);
            border-radius: 0.375rem;
            background: var(--bg-light);
            cursor: pointer;
            transition: all 0.2s ease;
            flex-shrink: 0;
        }

        .form-check-custom .form-check-input:checked {
            background: var(--gradient-primary);
            border-color: var(--primary-color);
        }

        .form-check-custom .form-check-input:focus {
            box-shadow: 0 0 0 4px rgba(102, 126, 234, 0.2);
        }

        .form-check-custom .form-check-label {
            font-size: 0.8125rem;
            color: var(--text-muted);
            line-height: 1.5;
            cursor: pointer;
            padding-left: 0.5rem;
        }

        .form-check-custom .form-check-label a {
            color: var(--primary-color);
            font-weight: 600;
            text-decoration: none;
            transition: color 0.2s ease;
        }

        .form-check-custom .form-check-label a:hover {
            color: var(--primary-dark);
            text-decoration: underline;
        }

        /* Buttons */
        .btn-register {
            background: var(--gradient-primary);
            color: white;
            border: none;
            border-radius: 0.5rem;
            padding: 0.75rem 1.25rem;
            font-size: 0.95rem;
            font-weight: 600;
            min-height: 48px;
            width: 100%;
            transition: all 0.3s ease;
            box-shadow: 0 4px 15px rgba(102, 126, 234, 0.35);
            position: relative;
            overflow: hidden;
            cursor: pointer;
        }

        .btn-register:hover {
            background: var(--gradient-hover);
            transform: translateY(-1px);
            box-shadow: 0 6px 20px rgba(102, 126, 234, 0.45);
        }

        .btn-register:active {
            transform: translateY(0);
        }

        /* Divider */
        .divider {
            display: flex;
            align-items: center;
            margin: 1rem 0;
        }

        .divider::before,
        .divider::after {
            content: '';
            flex: 1;
            height: 1px;
            background: var(--border-color);
        }

        .divider span {
            padding: 0 0.75rem;
            font-size: 0.75rem;
            color: var(--text-light);
            font-weight: 500;
        }

        /* Login Link */
        .login-link {
            text-align: center;
        }

        .login-link p {
            font-size: 0.875rem;
            color: var(--text-muted);
            margin-bottom: 0.5rem;
        }

        .btn-login {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            width: 100%;
            padding: 0.625rem 1.25rem;
            font-size: 0.9rem;
            font-weight: 600;
            color: var(--primary-color);
            background: transparent;
            border: 2px solid var(--primary-color);
            border-radius: 0.5rem;
            text-decoration: none;
            transition: all 0.3s ease;
            min-height: 44px;
        }

        .btn-login:hover {
            background: var(--primary-color);
            color: white;
            transform: translateY(-1px);
        }

        /* Alert */
        .alert-custom {
            background: linear-gradient(135deg, #d1fae5 0%, #a7f3d0 100%);
            border: 1px solid #6ee7b7;
            border-radius: 0.5rem;
            padding: 0.75rem 1rem;
            margin-bottom: 1rem;
            font-size: 0.875rem;
            font-weight: 500;
            color: #065f46;
            display: flex;
            align-items: center;
            gap: 0.5rem;
        }

        .alert-custom i {
            font-size: 1rem;
        }

        /* Forgot Password */
        .forgot-password {
            text-align: right;
            margin-bottom: 1rem;
        }

        .forgot-password a {
            font-size: 0.875rem;
            font-weight: 600;
            color: var(--primary-color);
            text-decoration: none;
            transition: color 0.2s ease;
        }

        .forgot-password a:hover {
            color: var(--primary-dark);
            text-decoration: underline;
        }

        /* Animations */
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

        @keyframes fadeIn {
            from { opacity: 0; }
            to { opacity: 1; }
        }

        @keyframes pulse {
            0%, 100% { transform: scale(1); }
            50% { transform: scale(1.02); }
        }

        @keyframes shimmer {
            0% { background-position: -200% 0; }
            100% { background-position: 200% 0; }
        }

        @keyframes slideInLeft {
            from {
                opacity: 0;
                transform: translateX(-20px);
            }
            to {
                opacity: 1;
                transform: translateX(0);
            }
        }

        /* Page Load Animations */
        .auth-card {
            animation: fadeInUp 0.5s ease-out;
        }

        .form-group {
            animation: fadeInUp 0.5s ease-out;
            animation-fill-mode: both;
        }

        .form-group:nth-child(1) { animation-delay: 0.1s; }
        .form-group:nth-child(2) { animation-delay: 0.15s; }
        .form-group:nth-child(3) { animation-delay: 0.2s; }
        .form-group:nth-child(4) { animation-delay: 0.25s; }
        .form-group:nth-child(5) { animation-delay: 0.3s; }

        /* Smooth transitions */
        * {
            -webkit-font-smoothing: antialiased;
            -moz-osx-font-smoothing: grayscale;
        }

        /* Interactive hover effects */
        .hover-lift {
            transition: transform 0.3s ease, box-shadow 0.3s ease;
        }

        .hover-lift:hover {
            transform: translateY(-3px);
        }

        /* Focus animations */
        .form-control-custom {
            transition: border-color 0.3s ease, box-shadow 0.3s ease, background-color 0.3s ease;
        }

        .form-control-custom:focus {
            transition: border-color 0.2s ease, box-shadow 0.2s ease, background-color 0.2s ease;
        }

        /* Button animations */
        .btn-register {
            position: relative;
            overflow: hidden;
            transition: all 0.3s ease;
        }

        .btn-register::before {
            content: '';
            position: absolute;
            top: 50%;
            left: 50%;
            width: 0;
            height: 0;
            background: rgba(255, 255, 255, 0.2);
            border-radius: 50%;
            transform: translate(-50%, -50%);
            transition: width 0.4s ease, height 0.4s ease;
        }

        .btn-register:active::before {
            width: 200px;
            height: 200px;
        }

        .btn-register:active {
            transform: scale(0.98);
        }

        .btn-login {
            transition: all 0.3s ease;
        }

        .btn-login:active {
            transform: scale(0.96);
        }

        /* Checkbox animation */
        .form-check-custom .form-check-input {
            transition: all 0.2s ease;
        }

        .form-check-custom .form-check-input:checked {
            transition: all 0.15s ease;
        }

        /* Link hover animation */
        .forgot-password a,
        .form-check-custom .form-check-label a {
            position: relative;
            display: inline-block;
        }

        .forgot-password a::after,
        .form-check-custom .form-check-label a::after {
            content: '';
            position: absolute;
            bottom: 0;
            left: 0;
            width: 0;
            height: 1px;
            background: currentColor;
            transition: width 0.3s ease;
        }

        .forgot-password a:hover::after,
        .form-check-custom .form-check-label a:hover::after {
            width: 100%;
        }

        /* Icon hover animation */
        .auth-icon {
            transition: transform 0.3s ease;
        }

        .auth-icon:hover {
            transform: scale(1.05);
        }

        /* Alert animation */
        .alert-custom {
            animation: slideInLeft 0.4s ease-out;
        }

        /* Staggered animation helper */
        .stagger-1 { animation-delay: 0.05s; }
        .stagger-2 { animation-delay: 0.1s; }
        .stagger-3 { animation-delay: 0.15s; }
        .stagger-4 { animation-delay: 0.2s; }
        .stagger-5 { animation-delay: 0.25s; }

        /* Mobile - Small */
        @media (max-width: 400px) {
            body {
                padding: 1rem 0.75rem;
            }

            .auth-wrapper {
                padding: 0.5rem 0;
            }

            .card-body-custom {
                padding: 1.25rem 1rem;
            }

            .auth-icon {
                width: 60px;
                height: 60px;
            }

            .auth-title {
                font-size: 1.25rem;
            }

            .auth-subtitle {
                font-size: 0.8125rem;
            }

            .form-control-custom {
                min-height: 44px;
                font-size: 0.9375rem;
            }

            .btn-register {
                min-height: 44px;
            }

            .btn-login {
                min-height: 42px;
            }

            .form-check-custom .form-check-label {
                font-size: 0.75rem;
            }
        }

        /* Mobile */
        @media (max-width: 575px) {
            body {
                padding: 1rem;
            }

            .auth-card {
                border-radius: 0.875rem;
            }

            .card-body-custom {
                padding: 1.5rem 1.25rem;
            }

            .auth-icon {
                width: 65px;
                height: 65px;
            }
        }

        /* Tablet */
        @media (min-width: 576px) {
            .auth-card {
                max-width: 440px;
            }

            .card-body-custom {
                padding: 2rem 1.75rem;
            }
        }

        @media (min-width: 768px) {
            .auth-card {
                max-width: 460px;
            }
        }

        /* Accessibility */
        @supports (padding: max(0px)) {
            body {
                padding: max(1rem, env(safe-area-inset-top)) max(0.75rem, env(safe-area-inset-right)) max(1rem, env(safe-area-inset-bottom)) max(0.75rem, env(safe-area-inset-left));
            }
        }

        /* Scrollbar styling */
        ::-webkit-scrollbar {
            width: 6px;
        }

        ::-webkit-scrollbar-track {
            background: rgba(255, 255, 255, 0.1);
        }

        ::-webkit-scrollbar-thumb {
            background: rgba(255, 255, 255, 0.3);
            border-radius: 3px;
        }

        ::-webkit-scrollbar-thumb:hover {
            background: rgba(255, 255, 255, 0.5);
        }
    </style>
    </style>
</head>
<body>
    <div class="auth-wrapper">
        <!-- Main Card -->
        <div class="auth-card">
            <div class="card-body-custom">
                {{ $slot }}
            </div>
        </div>
    </div>
</body>
</html>

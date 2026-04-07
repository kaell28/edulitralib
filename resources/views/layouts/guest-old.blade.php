<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">
        <meta name="csrf-token" content="{{ csrf_token() }}">

        <title>{{ config('app.name', 'Edulitra') }}</title>

        <!-- Fonts -->
        <link rel="preconnect" href="https://fonts.bunny.net">
        <link href="https://fonts.bunny.net/css?family=figtree:400,500,600&display=swap" rel="stylesheet" />

        <!-- Bootstrap 5.3 CSS -->
        <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
        <!-- Bootstrap Icons -->
        <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.10.0/font/bootstrap-icons.css" rel="stylesheet">

        <style>
            :root {
                --primary-gradient: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
                --primary-color: #667eea;
            }
            
            body {
                font-family: 'Figtree', sans-serif;
                background: linear-gradient(135deg, #f5f7fa 0%, #c3cfe2 100%);
                min-height: 100vh;
            }

            .gradient-primary {
                background: var(--primary-gradient);
            }

            .auth-card {
                border: none;
                border-radius: 10px;
                box-shadow: 0 10px 40px rgba(0,0,0,0.1);
            }

            .btn-primary-gradient {
                background: var(--primary-gradient);
                border: none;
                padding: 10px 24px;
                font-weight: 500;
            }

            .btn-primary-gradient:hover {
                background: linear-gradient(135deg, #5568d3 0%, #663a8a 100%);
                color: white;
            }

            .link-primary-gradient {
                color: var(--primary-color);
                text-decoration: none;
                font-weight: 500;
            }

            .link-primary-gradient:hover {
                text-decoration: underline;
            }
        </style>
    </head>
    <body>
        <div class="min-vh-100 d-flex flex-column justify-content-center align-items-center py-5">
            <div class="w-100" style="max-width: 450px;">
                <!-- Logo & Title -->
                <div class="text-center mb-4">
                    <h1 class="mb-2" style="color: var(--primary-color);">
                        <i class="bi bi-book-fill"></i> Edulitra
                    </h1>
                    <p class="text-muted">Digital Library Management System</p>
                </div>

                <!-- Auth Card -->
                <div class="card auth-card">
                    <div class="card-body p-4">
                        {{ $slot }}
                    </div>
                </div>

                <!-- Footer Links -->
                <div class="text-center mt-4">
                    @if (Route::has('login'))
                        @auth
                            <a href="{{ url('/dashboard') }}" class="link-primary-gradient">
                                <i class="bi bi-speedometer2"></i> Go to Dashboard
                            </a>
                        @else
                            <p class="text-muted small">
                                @if (Route::has('register'))
                                    Don't have an account? <a href="{{ route('register') }}" class="link-primary-gradient">Register here</a>
                                @endif
                            </p>
                        @endauth
                    @endif
                </div>
            </div>
        </div>

        <!-- Bootstrap JS -->
        <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    </body>
</html>

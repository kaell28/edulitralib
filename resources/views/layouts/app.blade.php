<!DOCTYPE html>
<html lang="id">
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">
        <meta name="csrf-token" content="{{ csrf_token() }}">

        <title>{{ config('app.name', 'Edulitra') }} - Perpustakaan Digital</title>

        <!-- Fonts -->
        <link rel="preconnect" href="https://fonts.bunny.net">
        <link href="https://fonts.bunny.net/css?family=figtree:400,500,600&display=swap" rel="stylesheet" />

        <!-- Bootstrap 5.3 CSS -->
        <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
        <!-- Bootstrap Icons -->
        <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.10.0/font/bootstrap-icons.css" rel="stylesheet">
        <!-- Bootstrap JS -->
        <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>

        <style>
            :root {
                --primary-color: #667eea;
                --secondary-color: #764ba2;
                --gradient-primary: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            }

            * {
                font-family: 'Figtree', sans-serif;
            }

            body {
                background: #f8fafc;
                color: #2d3748;
            }

            /* Navigation */
            .navbar {
                background: white;
                border-bottom: 2px solid #e2e8f0;
                box-shadow: 0 2px 4px rgba(0, 0, 0, 0.05);
            }

            .navbar-brand {
                font-size: 1.5rem;
                font-weight: 700;
                background: var(--gradient-primary);
                -webkit-background-clip: text;
                -webkit-text-fill-color: transparent;
            }

            .nav-link {
                color: #718096 !important;
                font-weight: 500;
                transition: all 0.3s ease;
            }

            .nav-link:hover,
            .nav-link.active {
                color: var(--primary-color) !important;
            }

            /* Page Header */
            .page-header {
                background: white;
                border-bottom: 1px solid #e2e8f0;
                padding: 2rem 0;
            }

            .page-header h1 {
                margin-bottom: 0.5rem;
                color: #2d3748;
                font-weight: 700;
            }

            .page-header p {
                color: #718096;
                margin-bottom: 0;
            }

            /* Main Content */
            main {
                padding: 2rem 0;
            }

            .container-lg {
                max-width: 1200px;
            }

            /* Dropdown Styling */
            .dropdown-menu {
                border: 1px solid #e2e8f0;
                border-radius: 0.5rem;
                box-shadow: 0 4px 6px rgba(0, 0, 0, 0.07);
            }

            .dropdown-item {
                color: #2d3748;
                font-weight: 500;
                transition: all 0.2s ease;
            }

            .dropdown-item:hover {
                background: #f8fafc;
                color: var(--primary-color);
            }

            .dropdown-item.text-danger:hover {
                background: #fee2e2;
            }

            /* Logo */
            .logo-img {
                width: 150px;
                height: 150px;
                object-fit: contain;
            }

            @media (max-width: 768px) {
                .logo-img {
                    width: 120px;
                    height: 120px;
                }
            }
        </style>
    </head>
    <body>
        <!-- Navigation -->
        <nav class="navbar navbar-expand-lg sticky-top">
            <div class="container-lg">
                <a class="navbar-brand" href="{{ route('dashboard') }}">
                    <img src="{{ asset('images/Grey_Simple_Library_Logo-removebg-preview.png') }}" alt="Edulitra" class="logo-img">
                </a>
                <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav">
                    <span class="navbar-toggler-icon"></span>
                </button>
                <div class="collapse navbar-collapse" id="navbarNav">
                    <ul class="navbar-nav ms-auto">
                        <li class="nav-item">
                            <a class="nav-link {{ request()->routeIs('dashboard') ? 'active' : '' }}" href="{{ route('dashboard') }}">
                                <i class="bi bi-house-fill me-1"></i>Beranda
                            </a>
                        </li>
                        <li class="nav-item dropdown">
                            <a class="nav-link dropdown-toggle" href="#" id="userDropdown" role="button" data-bs-toggle="dropdown" aria-expanded="false">
                                @if(Auth::user()->photo)
                                    <img src="{{ asset('storage/' . Auth::user()->photo) }}" alt="{{ Auth::user()->name }}" class="rounded-circle me-1" style="width: 32px; height: 32px; object-fit: cover;">
                                @else
                                    <i class="bi bi-person-circle me-1"></i>
                                @endif
                                {{ Auth::user()->name }}
                            </a>
                            <ul class="dropdown-menu dropdown-menu-end" aria-labelledby="userDropdown">
                                <li><a class="dropdown-item" href="{{ route('profile.edit') }}"><i class="bi bi-person me-2"></i>Profil</a></li>
                                <li><hr class="dropdown-divider"></li>
                                <li>
                                    <form method="POST" action="{{ route('logout') }}" class="m-0">
                                        @csrf
                                        <button type="submit" class="dropdown-item text-danger" style="cursor: pointer;"><i class="bi bi-box-arrow-right me-2"></i>Keluar</button>
                                    </form>
                                </li>
                            </ul>
                        </li>
                    </ul>
                </div>
            </div>
        </nav>

        <!-- Page Heading -->
        @isset($header)
            <div class="page-header">
                <div class="container-lg">
                    {{ $header }}
                </div>
            </div>
        @endisset

        <!-- Page Content -->
        <main>
            <div class="container-lg">
                {{ $slot }}
            </div>
        </main>
    </body>
</html>

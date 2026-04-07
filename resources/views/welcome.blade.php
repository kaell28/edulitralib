<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Edulitra - Digital Library Management System</title>

    <!-- Fonts -->
    <link rel="preconnect" href="https://fonts.bunny.net">
    <link href="https://fonts.bunny.net/css?family=figtree:400,500,600,700&display=swap" rel="stylesheet" />

    <!-- Bootstrap 5.3 CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <!-- Bootstrap Icons -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.10.0/font/bootstrap-icons.css" rel="stylesheet">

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
            background: linear-gradient(135deg, #f8f9fa 0%, #e9ecef 100%);
            color: #2d3748;
        }

        /* ==================== ANIMATIONS ==================== */
        
        @keyframes fadeInUp {
            from {
                opacity: 0;
                transform: translateY(30px);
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

        @keyframes slideInLeft {
            from {
                opacity: 0;
                transform: translateX(-30px);
            }
            to {
                opacity: 1;
                transform: translateX(0);
            }
        }

        @keyframes slideInRight {
            from {
                opacity: 0;
                transform: translateX(30px);
            }
            to {
                opacity: 1;
                transform: translateX(0);
            }
        }

        @keyframes scaleIn {
            from {
                opacity: 0;
                transform: scale(0.9);
            }
            to {
                opacity: 1;
                transform: scale(1);
            }
        }

        @keyframes float {
            0%, 100% { transform: translateY(0); }
            50% { transform: translateY(-10px); }
        }

        @keyframes pulse {
            0%, 100% { transform: scale(1); }
            50% { transform: scale(1.02); }
        }

        @keyframes shimmer {
            0% { background-position: -200% 0; }
            100% { background-position: 200% 0; }
        }

        /* Scroll animations */
        .animate-on-scroll {
            opacity: 0;
            transform: translateY(30px);
            transition: opacity 0.6s ease, transform 0.6s ease;
        }

        .animate-on-scroll.visible {
            opacity: 1;
            transform: translateY(0);
        }

        /* ==================== NAVIGATION ==================== */
        
        .navbar-brand {
            font-size: 1.5rem;
            font-weight: 700;
            background: var(--gradient-primary);
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
            transition: transform 0.3s ease;
        }

        .navbar-brand:hover {
            transform: scale(1.02);
        }

        .nav-link {
            color: #2d3748 !important;
            font-weight: 500;
            transition: all 0.3s ease;
            position: relative;
        }

        .nav-link::after {
            content: '';
            position: absolute;
            bottom: 0;
            left: 50%;
            width: 0;
            height: 2px;
            background: var(--primary-color);
            transition: all 0.3s ease;
            transform: translateX(-50%);
        }

        .nav-link:hover {
            color: var(--primary-color) !important;
        }

        .nav-link:hover::after {
            width: 60%;
        }

        /* ==================== HERO SECTION ==================== */
        
        .hero-section {
            background: var(--gradient-primary);
            color: white;
            padding: 80px 20px;
            position: relative;
            overflow: hidden;
        }

        .hero-section::before {
            content: '';
            position: absolute;
            top: 0;
            right: -100px;
            width: 400px;
            height: 400px;
            background: rgba(255, 255, 255, 0.1);
            border-radius: 50%;
            animation: float 6s ease-in-out infinite;
        }

        .hero-section h1 {
            font-size: 3.5rem;
            font-weight: 700;
            margin-bottom: 20px;
            position: relative;
            z-index: 1;
            animation: fadeInUp 0.8s ease-out;
        }

        .hero-section .lead {
            font-size: 1.3rem;
            opacity: 0.95;
            margin-bottom: 40px;
            position: relative;
            z-index: 1;
            animation: fadeInUp 0.8s ease-out;
            animation-delay: 0.2s;
            animation-fill-mode: both;
        }

        .hero-section .hero-buttons {
            animation: fadeInUp 0.8s ease-out;
            animation-delay: 0.4s;
            animation-fill-mode: both;
        }

        .btn-light-gradient {
            background: white;
            color: var(--primary-color);
            border: none;
            padding: 12px 32px;
            font-weight: 600;
            border-radius: 8px;
            transition: all 0.3s ease;
            position: relative;
            overflow: hidden;
        }

        .btn-light-gradient::before {
            content: '';
            position: absolute;
            top: 50%;
            left: 50%;
            width: 0;
            height: 0;
            background: rgba(102, 126, 234, 0.1);
            border-radius: 50%;
            transform: translate(-50%, -50%);
            transition: width 0.4s ease, height 0.4s ease;
        }

        .btn-light-gradient:hover {
            transform: translateY(-3px);
            box-shadow: 0 10px 30px rgba(0,0,0,0.2);
        }

        .btn-light-gradient:hover::before {
            width: 250px;
            height: 250px;
        }

        .btn-light-gradient:active {
            transform: scale(0.98);
        }

        /* ==================== FEATURES SECTION ==================== */
        
        .features-section {
            padding: 80px 20px;
            background: white;
        }

        .features-section h2 {
            animation: fadeInUp 0.6s ease-out;
        }

        .features-section > .container-lg > .row:nth-child(2) > div {
            animation: fadeInUp 0.6s ease-out;
            animation-fill-mode: both;
        }

        .features-section > .container-lg > .row:nth-child(2) > div:nth-child(1) { animation-delay: 0.1s; }
        .features-section > .container-lg > .row:nth-child(2) > div:nth-child(2) { animation-delay: 0.2s; }
        .features-section > .container-lg > .row:nth-child(2) > div:nth-child(3) { animation-delay: 0.3s; }
        .features-section > .container-lg > .row:nth-child(2) > div:nth-child(4) { animation-delay: 0.4s; }
        .features-section > .container-lg > .row:nth-child(2) > div:nth-child(5) { animation-delay: 0.5s; }
        .features-section > .container-lg > .row:nth-child(2) > div:nth-child(6) { animation-delay: 0.6s; }

        .feature-card {
            background: white;
            border: 2px solid #e2e8f0;
            border-radius: 12px;
            padding: 30px;
            margin-bottom: 30px;
            transition: all 0.3s ease;
            text-align: center;
        }

        .feature-card:hover {
            border-color: var(--primary-color);
            box-shadow: 0 10px 30px rgba(102, 126, 234, 0.15);
            transform: translateY(-8px);
        }

        .feature-icon {
            font-size: 3rem;
            color: var(--primary-color);
            margin-bottom: 20px;
            transition: transform 0.3s ease;
        }

        .feature-card:hover .feature-icon {
            transform: scale(1.1);
        }

        .feature-card h5 {
            font-weight: 700;
            color: #2d3748;
            margin-bottom: 15px;
            transition: color 0.3s ease;
        }

        .feature-card:hover h5 {
            color: var(--primary-color);
        }

        .feature-card p {
            color: #718096;
            line-height: 1.6;
        }

        /* ==================== STATS SECTION ==================== */
        
        .stats-section {
            background: var(--gradient-primary);
            color: white;
            padding: 60px 20px;
        }

        .stat-item {
            text-align: center;
            margin-bottom: 30px;
            animation: fadeInUp 0.6s ease-out;
            animation-fill-mode: both;
        }

        .stat-item:nth-child(1) { animation-delay: 0.1s; }
        .stat-item:nth-child(2) { animation-delay: 0.2s; }
        .stat-item:nth-child(3) { animation-delay: 0.3s; }
        .stat-item:nth-child(4) { animation-delay: 0.4s; }

        .stat-number {
            font-size: 2.5rem;
            font-weight: 700;
            display: block;
            transition: transform 0.3s ease;
        }

        .stat-item:hover .stat-number {
            transform: scale(1.1);
        }

        .stat-label {
            font-size: 1rem;
            opacity: 0.9;
        }

        /* ==================== CTA SECTION ==================== */
        
        .cta-section {
            background: white;
            padding: 80px 20px;
            text-align: center;
        }

        .cta-section h2 {
            font-size: 2.5rem;
            font-weight: 700;
            color: #2d3748;
            margin-bottom: 30px;
            animation: fadeInUp 0.6s ease-out;
        }

        .cta-section > .container-lg > p {
            animation: fadeInUp 0.6s ease-out;
            animation-delay: 0.2s;
            animation-fill-mode: both;
        }

        .cta-section .cta-buttons {
            animation: fadeInUp 0.6s ease-out;
            animation-delay: 0.3s;
            animation-fill-mode: both;
        }

        .btn-primary-gradient {
            background: var(--gradient-primary);
            color: white;
            border: none;
            padding: 14px 40px;
            font-weight: 600;
            border-radius: 8px;
            transition: all 0.3s ease;
            margin: 0 10px;
            text-decoration: none;
            display: inline-block;
            position: relative;
            overflow: hidden;
        }

        .btn-primary-gradient::before {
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

        .btn-primary-gradient:hover {
            transform: translateY(-3px);
            box-shadow: 0 10px 30px rgba(102, 126, 234, 0.3);
            color: white;
        }

        .btn-primary-gradient:hover::before {
            width: 250px;
            height: 250px;
        }

        .btn-primary-gradient:active {
            transform: scale(0.98);
        }

        .btn-outline-primary {
            color: var(--primary-color);
            border: 2px solid var(--primary-color);
            padding: 12px 40px;
            font-weight: 600;
            border-radius: 8px;
            transition: all 0.3s ease;
            display: inline-block;
            text-decoration: none;
            margin: 0 10px;
        }

        .btn-outline-primary:hover {
            background: var(--primary-color);
            color: white;
            transform: translateY(-2px);
        }

        .btn-outline-primary:active {
            transform: scale(0.98);
        }

        /* ==================== FOOTER ==================== */
        
        .footer {
            background: #1a202c;
            color: white;
            padding: 60px 0 30px;
            animation: fadeIn 0.8s ease-out;
        }

        .footer h5, .footer h6 {
            color: white;
            transition: transform 0.3s ease;
        }

        .footer h5:hover, .footer h6:hover {
            transform: translateX(5px);
        }

        .footer a {
            color: rgba(255, 255, 255, 0.7);
            text-decoration: none;
            transition: color 0.3s, transform 0.3s;
            display: inline-block;
        }

        .footer a:hover {
            color: white;
            transform: translateX(5px);
        }

        /* ==================== RESPONSIVE ==================== */
        
        @media (max-width: 991.98px) {
            .navbar-collapse {
                background: white;
                padding: 1rem;
                border-radius: 0.5rem;
                margin-top: 0.5rem;
                box-shadow: 0 4px 6px rgba(0,0,0,0.1);
            }
        }

        @media (max-width: 768px) {
            .hero-section {
                padding: 60px 16px;
            }

            .hero-section h1 {
                font-size: 2rem;
            }

            .hero-section .lead {
                font-size: 1rem;
            }

            .hero-section::before {
                width: 200px;
                height: 200px;
                right: -80px;
            }

            .cta-section h2 {
                font-size: 1.5rem;
            }

            .cta-section p {
                font-size: 0.9rem;
            }

            .feature-card {
                padding: 1.5rem;
            }

            .feature-card i {
                font-size: 2rem;
            }

            .feature-card h4 {
                font-size: 1.1rem;
            }

            .btn {
                width: 100%;
                margin-bottom: 0.5rem;
            }

            .btn-light-gradient {
                padding: 10px 24px;
            }

            .cta-buttons .btn {
                width: 100%;
                margin: 0.5rem 0;
            }
        }

        @media (max-width: 576px) {
            .hero-section h1 {
                font-size: 1.75rem;
            }

            .hero-section .lead {
                font-size: 0.9rem;
            }

            .navbar-brand {
                font-size: 1.25rem;
            }
        }

        .btn {
            padding: 0.625rem 1.25rem;
            font-weight: 500;
            min-height: 44px;
        }

        .navbar-toggler {
            padding: 0.5rem;
            min-height: 44px;
            transition: transform 0.3s ease;
        }

        .navbar-toggler:hover {
            transform: scale(1.05);
        }

        .navbar-toggler:focus {
            box-shadow: none;
        }

        /* Navbar animation */
        .navbar {
            transition: all 0.3s ease;
        }

        .navbar.scrolled {
            box-shadow: 0 4px 20px rgba(0, 0, 0, 0.1);
        }

        .navbar.scrolled .nav-link::after {
            bottom: -4px;
        }
    </style>
</head>
<body>
    <!-- Navigation -->
    <nav class="navbar navbar-expand-lg navbar-light bg-white shadow-sm sticky-top">
        <div class="container-lg">
            <a class="navbar-brand d-flex align-items-center" href="#">
                <img src="{{ asset('images/Grey_Simple_Library_Logo-removebg-preview.png') }}" alt="Edulitra Logo" style="height: 40px; width: auto; margin-right: 8px;">
                <span class="d-none d-sm-inline">Edulitra</span>
            </a>
            <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav" aria-controls="navbarNav" aria-expanded="false" aria-label="Toggle navigation">
                <span class="navbar-toggler-icon"></span>
            </button>
            <div class="collapse navbar-collapse" id="navbarNav">
                <ul class="navbar-nav ms-auto">
                    <li class="nav-item">
                        <a class="nav-link" href="#features">Fitur</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" href="#stats">Statistik</a>
                    </li>
                    @if (Route::has('login'))
                        @auth
                            <li class="nav-item">
                                <a class="nav-link" href="{{ url('/dashboard') }}">Dashboard</a>
                            </li>
                        @else
                            <li class="nav-item">
                                <a class="nav-link" href="{{ route('login') }}">Masuk</a>
                            </li>
                            @if (Route::has('register'))
                                <li class="nav-item">
                                    <a class="nav-link" href="{{ route('register') }}">Daftar</a>
                                </li>
                            @endif
                        @endauth
                    @endif
                </ul>
            </div>
        </div>
    </nav>

    <!-- Hero Section -->
    <section class="hero-section">
        <div class="container-lg">
            <div class="row align-items-center">
                <div class="col-lg-8">
                    <h1>Welcome to Edulitra</h1>
                    <p class="lead">
                        A modern Digital Library Management System designed for educational institutions. 
                        Manage books, borrowing transactions, and user profiles with ease.
                    </p>
                    @auth
                        <a href="{{ url('/dashboard') }}" class="btn btn-light-gradient me-3">
                            <i class="bi bi-speedometer2"></i> Go to Dashboard
                        </a>
                    @else
                        <a href="{{ route('login') }}" class="btn btn-light-gradient me-3">
                            <i class="bi bi-box-arrow-in-right"></i> Login
                        </a>
                        @if (Route::has('register'))
                            <a href="{{ route('register') }}" class="btn btn-light-gradient">
                                <i class="bi bi-person-plus"></i> Get Started
                            </a>
                        @endif
                    @endauth
                </div>
                <div class="col-lg-4 text-center d-none d-lg-block">
                    <img src="{{ asset('images/Grey_Simple_Library_Logo-removebg-preview.png') }}" alt="Logo" style="width: 200px; height: auto; opacity: 0.3;">
                </div>
            </div>
        </div>
    </section>

    <!-- Features Section -->
    <section class="features-section" id="features">
        <div class="container-lg">
            <div class="row mb-5">
                <div class="col-lg-12 text-center">
                    <h2 style="font-size: 2.5rem; font-weight: 700; color: #2d3748; margin-bottom: 20px;">
                        Full-Featured Library Management
                    </h2>
                    <p style="font-size: 1.1rem; color: #718096; max-width: 600px; margin: 0 auto;">
                        Everything you need to manage your digital library efficiently
                    </p>
                </div>
            </div>

            <div class="row">
                <!-- Admin Features -->
                <div class="col-md-6 col-lg-4">
                    <div class="feature-card">
                        <div class="feature-icon">
                            <i class="bi bi-book-half"></i>
                        </div>
                        <h5>Book Management</h5>
                        <p>Complete CRUD operations for books, including title, author, ISBN, categories, and stock management.</p>
                    </div>
                </div>

                <div class="col-md-6 col-lg-4">
                    <div class="feature-card">
                        <div class="feature-icon">
                            <i class="bi bi-folder"></i>
                        </div>
                        <h5>Category System</h5>
                        <p>Organize books by categories to make searching and browsing easier for users.</p>
                    </div>
                </div>

                <div class="col-md-6 col-lg-4">
                    <div class="feature-card">
                        <div class="feature-icon">
                            <i class="bi bi-people"></i>
                        </div>
                        <h5>User Management</h5>
                        <p>Manage user accounts, roles, and administrative access with complete tracking.</p>
                    </div>
                </div>

                <!-- User Features -->
                <div class="col-md-6 col-lg-4">
                    <div class="feature-card">
                        <div class="feature-icon">
                            <i class="bi bi-search"></i>
                        </div>
                        <h5>Book Discovery</h5>
                        <p>Search and filter books by category, title, or author. Discover recommended collections.</p>
                    </div>
                </div>

                <div class="col-md-6 col-lg-4">
                    <div class="feature-card">
                        <div class="feature-icon">
                            <i class="bi bi-hand-thumbs-up"></i>
                        </div>
                        <h5>Book Borrowing</h5>
                        <p>Borrow books with automatic return reminders and fine calculations for late returns.</p>
                    </div>
                </div>

                <div class="col-md-6 col-lg-4">
                    <div class="feature-card">
                        <div class="feature-icon">
                            <i class="bi bi-person-circle"></i>
                        </div>
                        <h5>Profile Management</h5>
                        <p>Manage your personal information and view borrowing history in one place.</p>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- Stats Section -->
    <section class="stats-section" id="stats">
        <div class="container-lg">
            <div class="row">
                <div class="col-md-3">
                    <div class="stat-item">
                        <span class="stat-number">10+</span>
                        <span class="stat-label">Books Available</span>
                    </div>
                </div>
                <div class="col-md-3">
                    <div class="stat-item">
                        <span class="stat-number">8</span>
                        <span class="stat-label">Categories</span>
                    </div>
                </div>
                <div class="col-md-3">
                    <div class="stat-item">
                        <span class="stat-number">2</span>
                        <span class="stat-label">User Roles</span>
                    </div>
                </div>
                <div class="col-md-3">
                    <div class="stat-item">
                        <span class="stat-number">100%</span>
                        <span class="stat-label">Uptime</span>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- CTA Section -->
    <section class="cta-section">
        <div class="container-lg">
            <h2>Ready to Get Started?</h2>
            <p style="font-size: 1.1rem; color: #718096; margin-bottom: 40px;">
                Join our digital library today and manage your books efficiently
            </p>

            @auth
                <a href="{{ url('/dashboard') }}" class="btn btn-primary-gradient">
                    <i class="bi bi-speedometer2"></i> Go to Dashboard
                </a>
            @else
                <a href="{{ route('login') }}" class="btn btn-primary-gradient">
                    <i class="bi bi-box-arrow-in-right"></i> Login Now
                </a>
                @if (Route::has('register'))
                    <a href="{{ route('register') }}" class="btn btn-outline-primary">
                        <i class="bi bi-person-plus"></i> Create Account
                    </a>
                @endif
            @endauth
        </div>
    </section>

    <!-- Footer -->
    <footer class="footer">
        <div class="container">
            <div class="row">
                <div class="col-md-4 mb-4 mb-md-0">
                    <h5 class="fw-bold mb-3 d-flex align-items-center">
                        <img src="{{ asset('images/Grey_Simple_Library_Logo-removebg-preview.png') }}" alt="Logo" style="height: 30px; width: auto; margin-right: 8px;">
                        Edulitra
                    </h5>
                    <p class="text-white-50">Platform Perpustakaan Digital untuk literasi modern.</p>
                </div>
                <div class="col-md-4 mb-4 mb-md-0">
                    <h6 class="fw-bold mb-3">Tautan Cepat</h6>
                    <ul class="list-unstyled">
                        <li class="mb-2"><a href="{{ url('/') }}">Beranda</a></li>
                        <li class="mb-2"><a href="{{ route('login') }}">Masuk</a></li>
                        <li class="mb-2"><a href="{{ route('register') }}">Daftar</a></li>
                    </ul>
                </div>
                <div class="col-md-4">
                    <h6 class="fw-bold mb-3">Kontak</h6>
                    <ul class="list-unstyled text-white-50">
                        <li class="mb-2"><i class="bi bi-envelope me-2"></i>info@edulitra.com</li>
                        <li class="mb-2"><i class="bi bi-geo-alt me-2"></i>Indonesia</li>
                    </ul>
                </div>
            </div>
            <hr class="my-4 border-white-50">
            <div class="row text-center">
                <div class="col-12">
                    <p class="mb-0 text-white-50">&copy; {{ date('Y') }} Edulitra. Hak cipta dilindungi.</p>
                </div>
            </div>
        </div>
    </footer>

    <!-- Bootstrap JS -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>

    <!-- Scroll Animation Script -->
    <script>
        document.addEventListener('DOMContentLoaded', function() {
            // Navbar scroll effect
            const navbar = document.querySelector('.navbar');
            
            window.addEventListener('scroll', function() {
                if (window.scrollY > 50) {
                    navbar.classList.add('scrolled');
                } else {
                    navbar.classList.remove('scrolled');
                }
            });

            // Scroll Animation Observer
            const observerOptions = {
                root: null,
                rootMargin: '0px',
                threshold: 0.1
            };

            const observer = new IntersectionObserver(function(entries) {
                entries.forEach(function(entry) {
                    if (entry.isIntersecting) {
                        entry.target.classList.add('visible');
                    }
                });
            }, observerOptions);

            document.querySelectorAll('.animate-on-scroll').forEach(function(el) {
                observer.observe(el);
            });

            // Smooth scroll for anchor links
            document.querySelectorAll('a[href^="#"]').forEach(function(anchor) {
                anchor.addEventListener('click', function(e) {
                    e.preventDefault();
                    const target = document.querySelector(this.getAttribute('href'));
                    if (target) {
                        target.scrollIntoView({
                            behavior: 'smooth',
                            block: 'start'
                        });
                    }
                });
            });
        });
    </script>
</body>
</html>

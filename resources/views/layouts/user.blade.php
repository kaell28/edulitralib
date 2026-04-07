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
            --primary-color: #4f46e5;
            --secondary-color: #7c3aed;
            --success-color: #10b981;
            --warning-color: #f59e0b;
            --danger-color: #ef4444;
            --info-color: #3b82f6;
            --navbar-height: 70px;
        }

        * {
            box-sizing: border-box;
        }

        html {
            scroll-behavior: smooth;
        }

        body {
            font-family: 'Figtree', sans-serif;
            background-color: #f8fafc;
            font-size: 16px;
            line-height: 1.5;
            display: flex;
            flex-direction: column;
            min-height: 100vh;
        }

        /* ==================== ANIMATIONS ==================== */
        
        /* Page Load Keyframes */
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

        @keyframes slideInRight {
            from {
                opacity: 0;
                transform: translateX(20px);
            }
            to {
                opacity: 1;
                transform: translateX(0);
            }
        }

        @keyframes scaleIn {
            from {
                opacity: 0;
                transform: scale(0.95);
            }
            to {
                opacity: 1;
                transform: scale(1);
            }
        }

        @keyframes pulse {
            0%, 100% { transform: scale(1); }
            50% { transform: scale(1.02); }
        }

        @keyframes shimmer {
            0% { background-position: -200% 0; }
            100% { background-position: 200% 0; }
        }

        @keyframes float {
            0%, 100% { transform: translateY(0); }
            50% { transform: translateY(-5px); }
        }

        /* Scroll Animation Classes */
        .animate-on-scroll {
            opacity: 0;
            transform: translateY(20px);
            transition: opacity 0.5s ease, transform 0.5s ease;
        }

        .animate-on-scroll.visible {
            opacity: 1;
            transform: translateY(0);
        }

        .animate-fade-in {
            opacity: 0;
            transition: opacity 0.5s ease;
        }

        .animate-fade-in.visible {
            opacity: 1;
        }

        .animate-slide-left {
            opacity: 0;
            transform: translateX(-20px);
            transition: opacity 0.5s ease, transform 0.5s ease;
        }

        .animate-slide-left.visible {
            opacity: 1;
            transform: translateX(0);
        }

        .animate-slide-right {
            opacity: 0;
            transform: translateX(20px);
            transition: opacity 0.5s ease, transform 0.5s ease;
        }

        .animate-slide-right.visible {
            opacity: 1;
            transform: translateX(0);
        }

        .animate-scale {
            opacity: 0;
            transform: scale(0.95);
            transition: opacity 0.5s ease, transform 0.5s ease;
        }

        .animate-scale.visible {
            opacity: 1;
            transform: scale(1);
        }

        /* Stagger delays for grouped elements */
        .stagger-1 { transition-delay: 0.1s; }
        .stagger-2 { transition-delay: 0.2s; }
        .stagger-3 { transition-delay: 0.3s; }
        .stagger-4 { transition-delay: 0.4s; }
        .stagger-5 { transition-delay: 0.5s; }
        .stagger-6 { transition-delay: 0.6s; }

        /* ==================== NAVBAR ==================== */
        
        /* Navbar Scroll Effect */
        .navbar {
            background: linear-gradient(135deg, #4f46e5 0%, #7c3aed 100%);
            box-shadow: 0 2px 10px rgba(0, 0, 0, 0.1);
            padding: 0.5rem 1rem;
            min-height: var(--navbar-height);
            transition: all 0.3s ease;
        }

        .navbar.scrolled {
            background: linear-gradient(135deg, #4338ca 0%, #6d28d9 100%);
            box-shadow: 0 4px 20px rgba(79, 70, 229, 0.3);
        }

        .navbar.scrolled .logo-container img {
            transform: scale(1.05);
        }

        .logo-container img {
            transition: transform 0.3s ease;
        }

        .navbar-brand {
            font-weight: 700;
            font-size: 1.25rem;
        }

        .nav-link {
            font-weight: 500;
            transition: all 0.3s ease;
            padding: 0.5rem 0.75rem;
            display: flex;
            align-items: center;
            gap: 0.5rem;
            border-radius: 0.5rem;
            position: relative;
        }

        .nav-link::before {
            content: '';
            position: absolute;
            bottom: 0;
            left: 50%;
            width: 0;
            height: 2px;
            background: white;
            transition: all 0.3s ease;
            transform: translateX(-50%);
        }

        .nav-link:hover {
            background: rgba(255, 255, 255, 0.1);
        }

        .nav-link:hover::before {
            width: 60%;
        }

        .nav-link.active {
            background: rgba(255, 255, 255, 0.2);
        }

        .nav-link.active::before {
            width: 60%;
        }

        .navbar-toggler {
            padding: 0.5rem;
            border: none;
            min-height: 44px;
            min-width: 44px;
            transition: transform 0.3s ease;
        }

        .navbar-toggler:hover {
            transform: scale(1.05);
        }

        .navbar-toggler:focus {
            box-shadow: none;
        }

        .navbar-toggler-icon {
            background-image: url("data:image/svg+xml,%3csvg xmlns='http://www.w3.org/2000/svg' viewBox='0 0 30 30'%3e%3cpath stroke='rgba%28255, 255, 255, 0.9%29' stroke-linecap='round' stroke-miterlimit='10' stroke-width='2' d='M4 7h22M4 15h22M4 23h22'/%3e%3c/svg%3e");
        }

        /* Logo */
        .logo-container {
            display: flex;
            align-items: center;
        }

        .logo-container img {
            width: 40px;
            height: 40px;
            object-fit: contain;
        }

        /* Main Content */
        .main-content {
            flex: 1;
            padding: 1rem;
            width: 100%;
        }

        .container {
            max-width: 1200px;
            width: 100%;
        }

        /* ==================== CARDS ==================== */
        
        .card {
            border: none;
            border-radius: 1rem;
            box-shadow: 0 1px 3px rgba(0, 0, 0, 0.1);
            transition: transform 0.3s ease, box-shadow 0.3s ease;
            overflow: hidden;
        }

        .card {
            animation: fadeInUp 0.5s ease-out;
            animation-fill-mode: both;
        }

        .card:nth-child(1) { animation-delay: 0.1s; }
        .card:nth-child(2) { animation-delay: 0.15s; }
        .card:nth-child(3) { animation-delay: 0.2s; }
        .card:nth-child(4) { animation-delay: 0.25s; }

        .card:hover {
            transform: translateY(-4px);
            box-shadow: 0 8px 25px rgba(79, 70, 229, 0.15);
        }

        .card-body {
            padding: 1rem;
        }

        /* Stat Cards */
        .stat-card {
            border-radius: 1rem;
            padding: 1rem;
            transition: transform 0.3s ease, box-shadow 0.3s ease;
            background: #fff;
        }

        .stat-card:hover {
            transform: translateY(-5px);
            box-shadow: 0 10px 30px rgba(79, 70, 229, 0.15);
        }

        .stat-card .icon {
            width: 45px;
            height: 45px;
            border-radius: 0.75rem;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 1.1rem;
            flex-shrink: 0;
            transition: transform 0.3s ease;
        }

        .stat-card:hover .icon {
            transform: scale(1.1);
        }

        .stat-card h3 {
            font-size: 1.25rem;
            font-weight: 700;
            margin: 0;
            transition: transform 0.3s ease;
        }

        .stat-card:hover h3 {
            transform: scale(1.05);
        }

        /* Book Cards */
        .book-card {
            border-radius: 1rem;
            overflow: hidden;
            transition: transform 0.3s ease, box-shadow 0.3s ease;
            background: #fff;
        }

        .book-card:hover {
            transform: translateY(-8px);
            box-shadow: 0 12px 30px rgba(0, 0, 0, 0.15);
        }

        .book-card .book-cover {
            height: 200px;
            object-fit: cover;
            width: 100%;
            transition: transform 0.3s ease;
        }

        .book-card:hover .book-cover {
            transform: scale(1.05);
        }

        .book-card .book-placeholder {
            height: 200px;
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            display: flex;
            align-items: center;
            justify-content: center;
            transition: transform 0.3s ease;
        }

        .book-card:hover .book-placeholder {
            transform: scale(1.02);
        }

        /* ==================== BUTTONS ==================== */
        
        .btn {
            padding: 0.625rem 1.25rem;
            font-weight: 500;
            min-height: 44px;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            gap: 0.5rem;
            border-radius: 0.5rem;
            transition: all 0.3s ease;
            position: relative;
            overflow: hidden;
        }

        .btn::before {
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

        .btn:active::before {
            width: 200px;
            height: 200px;
        }

        .btn:active {
            transform: scale(0.96);
        }

        .btn:hover {
            transform: translateY(-2px);
        }

        .btn-mobile-full {
            width: 100%;
        }

        @media (min-width: 768px) {
            .btn-mobile-full {
                width: auto;
            }
        }

        .btn-primary {
            background: linear-gradient(135deg, #4f46e5 0%, #7c3aed 100%);
            border: none;
        }

        .btn-primary:hover {
            background: linear-gradient(135deg, #4338ca 0%, #6d28d9 100%);
            box-shadow: 0 4px 15px rgba(79, 70, 229, 0.4);
        }

        .btn-outline-primary {
            border: 2px solid #4f46e5;
            color: #4f46e5;
            background: transparent;
        }

        .btn-outline-primary:hover {
            background: linear-gradient(135deg, #4f46e5 0%, #7c3aed 100%);
            border-color: transparent;
            color: white;
        }

        .btn-outline-secondary {
            border: 2px solid #64748b;
            color: #64748b;
            background: transparent;
        }

        .btn-outline-secondary:hover {
            background: #64748b;
            border-color: #64748b;
            color: white;
        }

        /* ==================== FORMS ==================== */
        
        .form-control, .form-select {
            border-radius: 0.5rem;
            border: 1px solid #e2e8f0;
            padding: 0.75rem 1rem;
            min-height: 44px;
            font-size: 1rem;
            width: 100%;
            transition: border-color 0.3s ease, box-shadow 0.3s ease;
        }

        .form-control:focus, .form-select:focus {
            border-color: #4f46e5;
            box-shadow: 0 0 0 3px rgba(79, 70, 229, 0.1);
        }

        .form-control::placeholder {
            transition: opacity 0.3s ease;
        }

        .form-control:focus::placeholder {
            opacity: 0.6;
        }

        /* Page Header */
        .page-header {
            background: linear-gradient(135deg, #4f46e5 0%, #7c3aed 100%);
            color: #fff;
            padding: 1.25rem;
            border-radius: 1rem;
            margin-bottom: 1.25rem;
            animation: fadeInUp 0.5s ease-out;
        }

        .page-header h1 {
            font-size: 1.35rem;
            font-weight: 700;
            margin: 0 0 0.25rem 0;
        }

        .page-header p {
            margin: 0;
            opacity: 0.9;
            font-size: 0.9rem;
        }

        /* ==================== BADGES ==================== */
        
        .badge {
            padding: 0.35rem 0.65rem;
            border-radius: 0.375rem;
            font-weight: 500;
            font-size: 0.75rem;
            transition: transform 0.3s ease;
        }

        .badge:hover {
            transform: scale(1.05);
        }

        .category-badge {
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            color: #fff;
            padding: 0.35rem 0.75rem;
            border-radius: 2rem;
            font-size: 0.75rem;
            font-weight: 500;
        }

        /* Search Box */
        .search-box {
            background: #fff;
            border-radius: 2rem;
            padding: 0.5rem 1rem;
            box-shadow: 0 2px 10px rgba(0, 0, 0, 0.1);
            transition: box-shadow 0.3s ease;
        }

        .search-box:focus-within {
            box-shadow: 0 4px 20px rgba(79, 70, 229, 0.2);
        }

        .search-box .form-control {
            border: none;
            border-radius: 2rem;
            box-shadow: none;
        }

        /* Alerts */
        .alert {
            border-radius: 0.75rem;
            border: none;
            transition: all 0.3s ease;
            animation: slideInRight 0.4s ease-out;
        }

        .alert:hover {
            transform: translateX(5px);
        }

        /* Tables */
        .table th {
            font-weight: 600;
            background-color: #f8fafc;
            border-bottom: 2px solid #e2e8f0;
            font-size: 0.75rem;
            text-transform: uppercase;
            letter-spacing: 0.5px;
            white-space: nowrap;
        }

        .table td {
            vertical-align: middle;
            font-size: 0.875rem;
        }

        .table tbody tr {
            transition: background-color 0.3s ease, transform 0.3s ease;
        }

        .table tbody tr:hover {
            background-color: #f8fafc;
        }

        .table-responsive {
            overflow-x: auto;
            -webkit-overflow-scrolling: touch;
        }

        /* Pagination */
        .pagination {
            flex-wrap: wrap;
            justify-content: center;
            gap: 0.25rem;
        }

        .page-link {
            border-radius: 0.5rem;
            padding: 0.5rem 0.75rem;
            border: none;
            color: #4f46e5;
            min-width: 40px;
            min-height: 40px;
            display: flex;
            align-items: center;
            justify-content: center;
            transition: all 0.3s ease;
        }

        .page-link:hover {
            background: #f1f5f9;
            transform: translateY(-2px);
        }

        .page-link:active {
            transform: scale(0.95);
        }

        .page-item.active .page-link {
            background: linear-gradient(135deg, #4f46e5 0%, #7c3aed 100%);
            box-shadow: 0 4px 10px rgba(79, 70, 229, 0.3);
        }

        /* User Avatar */
        .user-avatar {
            width: 32px;
            height: 32px;
            border-radius: 50%;
            overflow: hidden;
            background: rgba(255, 255, 255, 0.2);
            display: flex;
            align-items: center;
            justify-content: center;
            transition: transform 0.3s ease;
        }

        .user-avatar:hover {
            transform: scale(1.1);
        }

        .user-avatar img {
            width: 100%;
            height: 100%;
            object-fit: cover;
        }

        /* Dropdown */
        .dropdown-menu {
            border: none;
            border-radius: 0.75rem;
            box-shadow: 0 4px 12px rgba(0, 0, 0, 0.15);
            padding: 0.5rem;
            transition: all 0.3s ease;
        }

        .dropdown-item {
            border-radius: 0.5rem;
            padding: 0.5rem 0.75rem;
            font-size: 0.9rem;
            transition: all 0.3s ease;
        }

        .dropdown-item:hover {
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            color: white;
            transform: translateX(5px);
        }

        /* Footer */
        .footer {
            background: #1e1b4b;
            color: #fff;
            padding: 2rem 1rem;
            margin-top: auto;
            animation: fadeIn 0.6s ease-out;
        }

        .footer a {
            color: rgba(255, 255, 255, 0.8);
            text-decoration: none;
            transition: color 0.3s ease;
            position: relative;
        }

        .footer a::after {
            content: '';
            position: absolute;
            bottom: -2px;
            left: 0;
            width: 0;
            height: 1px;
            background: currentColor;
            transition: width 0.3s ease;
        }

        .footer a:hover {
            color: #fff;
        }

        .footer a:hover::after {
            width: 100%;
        }

        /* ==================== RESPONSIVE ==================== */
        
        /* Responsive - Tablet */
        @media (max-width: 991.98px) {
            .main-content {
                padding: 0.75rem;
            }

            .navbar-collapse {
                background: linear-gradient(135deg, #4f46e5 0%, #7c3aed 100%);
                padding: 1rem;
                margin-top: 0.5rem;
                border-radius: 0.75rem;
            }

            .navbar-nav {
                margin-top: 0.5rem;
            }

            .navbar-nav .nav-item {
                margin-bottom: 0.25rem;
            }

            .nav-link {
                padding: 0.75rem;
            }

            .page-header {
                padding: 1rem;
            }

            .page-header h1 {
                font-size: 1.2rem;
            }

            .logo-container img {
                width: 32px;
                height: 32px;
            }

            .btn {
                width: 100%;
                margin-bottom: 0.5rem;
            }

            .btn-group .btn {
                width: auto;
                margin-bottom: 0;
            }
        }

        /* Responsive - Mobile */
        @media (max-width: 575.98px) {
            body {
                font-size: 14px;
            }

            .main-content {
                padding: 0.5rem;
            }

            .page-header {
                padding: 0.875rem;
                border-radius: 0.75rem;
                margin-bottom: 1rem;
            }

            .page-header h1 {
                font-size: 1.1rem;
            }

            .card-body {
                padding: 0.875rem;
            }

            .book-card .book-cover,
            .book-card .book-placeholder {
                height: 150px;
            }

            .stat-card {
                padding: 0.875rem;
            }

            .stat-card .icon {
                width: 40px;
                height: 40px;
            }

            .stat-card h3 {
                font-size: 1.1rem;
            }

            .stat-card p {
                font-size: 0.75rem;
            }

            .form-control, .form-select {
                font-size: 16px;
            }

            .table {
                font-size: 0.75rem;
            }

            .footer {
                padding: 1.5rem 1rem;
            }

            .footer h5 {
                font-size: 1rem;
            }

            .footer h6 {
                font-size: 0.9rem;
            }

            .category-badge {
                font-size: 0.65rem;
                padding: 0.25rem 0.5rem;
            }

            .badge {
                font-size: 0.65rem;
                padding: 0.25rem 0.5rem;
            }
        }

        /* Desktop */
        @media (min-width: 992px) {
            .navbar .dropdown-menu {
                display: block;
                opacity: 0;
                visibility: hidden;
                transition: all 0.3s ease;
                transform: translateY(10px);
            }

            .navbar .dropdown:hover .dropdown-menu {
                opacity: 1;
                visibility: visible;
                transform: translateY(0);
            }

            .logo-container img {
                width: 45px;
                height: 45px;
            }

            .main-content {
                padding: 1.5rem;
            }

            .btn {
                width: auto;
            }

            .btn-mobile-full {
                width: auto;
            }
        }

        /* Large Desktop */
        @media (min-width: 1400px) {
            .container {
                max-width: 1320px;
            }
        }

        /* ==================== SCROLLBAR ==================== */
        
        ::-webkit-scrollbar {
            width: 6px;
            height: 6px;
        }

        ::-webkit-scrollbar-track {
            background: #f1f1f1;
        }

        ::-webkit-scrollbar-thumb {
            background: #c1c1c1;
            border-radius: 3px;
        }

        ::-webkit-scrollbar-thumb:hover {
            background: #a1a1a1;
        }

        /* ==================== FLOATING LOGOUT ==================== */
        
        .mobile-logout-btn {
            display: none;
            position: fixed;
            bottom: 20px;
            right: 20px;
            z-index: 1000;
            background: #ef4444;
            color: white;
            border: none;
            border-radius: 50%;
            width: 56px;
            height: 56px;
            box-shadow: 0 4px 15px rgba(239, 68, 68, 0.4);
            cursor: pointer;
            transition: all 0.3s ease;
            align-items: center;
            justify-content: center;
        }

        .mobile-logout-btn:hover {
            transform: scale(1.1);
            box-shadow: 0 6px 20px rgba(239, 68, 68, 0.5);
        }

        .mobile-logout-btn:active {
            transform: scale(0.95);
        }

        .mobile-logout-btn i {
            font-size: 1.25rem;
        }

        @media (max-width: 991.98px) {
            .mobile-logout-btn {
                display: flex;
            }

            .mobile-nav-logout {
                display: block;
            }
        }

        @media (min-width: 992px) {
            .mobile-logout-btn {
                display: none;
            }

            .mobile-nav-logout {
                display: none;
            }
        }

        /* ==================== NAV USER INFO ==================== */
        
        .nav-user-info {
            display: flex;
            align-items: center;
            gap: 0.5rem;
            padding: 0.5rem;
            background: rgba(255, 255, 255, 0.1);
            border-radius: 0.5rem;
            margin-bottom: 0.5rem;
        }

        .nav-user-info .user-avatar {
            width: 36px;
            height: 36px;
        }

        .nav-user-info .user-name {
            color: white;
            font-weight: 500;
            font-size: 0.9rem;
        }

        .nav-user-info .user-role {
            color: rgba(255, 255, 255, 0.7);
            font-size: 0.75rem;
        }
    </style>
</head>
<body>
    <!-- Navigation -->
    <nav class="navbar navbar-expand-lg navbar-dark sticky-top">
        <div class="container-fluid px-3">
            <a class="navbar-brand d-flex align-items-center" href="{{ route('user.dashboard') }}">
                <div class="logo-container">
                    <img src="{{ asset('images/Grey_Simple_Library_Logo-removebg-preview.png') }}" alt="Edulitra Logo">
                </div>
                <span class="ms-2 d-none d-sm-inline">Edulitra</span>
            </a>
            <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav" aria-controls="navbarNav" aria-expanded="false" aria-label="Toggle navigation">
                <span class="navbar-toggler-icon"></span>
            </button>
            <div class="collapse navbar-collapse" id="navbarNav">
                <!-- User Info in Mobile Menu -->
                <div class="nav-user-info d-lg-none mb-3">
                    <div class="user-avatar">
                        @if(Auth::user()->photo)
                            <img src="{{ asset('storage/' . Auth::user()->photo) }}" alt="{{ Auth::user()->name }}">
                        @else
                            <i class="bi bi-person-fill text-white"></i>
                        @endif
                    </div>
                    <div>
                        <div class="user-name">{{ Auth::user()->name }}</div>
                        <div class="user-role">Pengguna</div>
                    </div>
                </div>

                <ul class="navbar-nav me-auto">
                    <li class="nav-item">
                        <a class="nav-link {{ request()->routeIs('user.dashboard') ? 'active' : '' }}" href="{{ route('user.dashboard') }}">
                            <i class="bi bi-house me-1"></i>Beranda
                        </a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link {{ request()->routeIs('user.catalog.*') ? 'active' : '' }}" href="{{ route('user.catalog.index') }}">
                            <i class="bi bi-collection me-1"></i>Katalog
                        </a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link {{ request()->routeIs('user.borrowings.*') ? 'active' : '' }}" href="{{ route('user.borrowings.index') }}">
                            <i class="bi bi-arrow-left-right me-1"></i>Peminjaman
                        </a>
                    </li>
                    <!-- Logout in mobile menu -->
                    <li class="nav-item mobile-nav-logout">
                        <form method="POST" action="{{ route('logout') }}" class="m-0">
                            @csrf
                            <button type="submit" class="nav-link text-danger w-100 text-start" style="background: none; border: none; cursor: pointer;">
                                <i class="bi bi-box-arrow-right me-1"></i>Keluar
                            </button>
                        </form>
                    </li>
                </ul>
                <ul class="navbar-nav d-none d-lg-flex">
                    <li class="nav-item dropdown">
                        <a class="nav-link dropdown-toggle d-flex align-items-center" href="#" id="userDropdownUser" role="button" data-bs-toggle="dropdown" aria-expanded="false">
                            <div class="user-avatar">
                                @if(Auth::user()->photo)
                                    <img src="{{ asset('storage/' . Auth::user()->photo) }}" alt="{{ Auth::user()->name }}">
                                @else
                                    <i class="bi bi-person-fill text-white"></i>
                                @endif
                            </div>
                            <span class="ms-2">{{ Auth::user()->name }}</span>
                        </a>
                        <ul class="dropdown-menu dropdown-menu-end" aria-labelledby="userDropdownUser">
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

    <!-- Floating Logout Button for Mobile -->
    <form method="POST" action="{{ route('logout') }}" class="mobile-logout-btn d-lg-none">
        @csrf
        <button type="submit" style="background: none; border: none; color: white; cursor: pointer; display: flex; align-items: center; justify-content: center; width: 100%; height: 100%;">
            <i class="bi bi-box-arrow-right"></i>
        </button>
    </form>

    <!-- Page Content -->
    <main class="main-content">
        <div class="container">
            @if(session('success'))
                <div class="alert alert-success alert-dismissible fade show" role="alert">
                    <i class="bi bi-check-circle me-2"></i>{{ session('success') }}
                    <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                </div>
            @endif

            @if(session('error'))
                <div class="alert alert-danger alert-dismissible fade show" role="alert">
                    <i class="bi bi-exclamation-circle me-2"></i>{{ session('error') }}
                    <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                </div>
            @endif

            {{ $slot }}
        </div>
    </main>

    <!-- Footer -->
    <footer class="footer">
        <div class="container">
            <div class="row text-center text-md-start">
                <div class="col-12 col-md-4 mb-4 mb-md-0">
                    <h5 class="fw-bold mb-3"><i class="bi bi-book-half me-2"></i>Edulitra</h5>
                    <p class="text-white-50 small mb-0">Platform Perpustakaan Digital untuk literasi modern.</p>
                </div>
                <div class="col-6 col-md-4">
                    <h6 class="fw-bold mb-3">Tautan Cepat</h6>
                    <ul class="list-unstyled">
                        <li class="mb-2"><a href="{{ route('user.dashboard') }}">Beranda</a></li>
                        <li class="mb-2"><a href="{{ route('user.catalog.index') }}">Katalog</a></li>
                        <li class="mb-2"><a href="{{ route('user.borrowings.index') }}">Peminjaman</a></li>
                    </ul>
                </div>
                <div class="col-6 col-md-4">
                    <h6 class="fw-bold mb-3">Kontak</h6>
                    <ul class="list-unstyled text-white-50">
                        <li class="mb-2 small"><i class="bi bi-envelope me-2"></i>info@edulitra.com</li>
                        <li class="mb-2 small"><i class="bi bi-geo-alt me-2"></i>Indonesia</li>
                    </ul>
                </div>
            </div>
            <hr class="my-4 border-white-50">
            <div class="row text-center">
                <div class="col-12">
                    <p class="mb-0 text-white-50 small">&copy; {{ date('Y') }} Edulitra. Hak cipta dilindungi.</p>
                </div>
            </div>
        </div>
    </footer>

    <!-- Bootstrap 5.3 JS -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>

    <!-- Alpine.js -->
    <script defer src="https://cdn.jsdelivr.net/npm/alpinejs@3.x.x/dist/cdn.min.js"></script>

    <!-- Scroll Animation Script -->
    <script>
        document.addEventListener('DOMContentLoaded', function() {
            // Navbar scroll effect
            const navbar = document.querySelector('.navbar');
            if (navbar) {
                window.addEventListener('scroll', function() {
                    if (window.scrollY > 50) {
                        navbar.classList.add('scrolled');
                    } else {
                        navbar.classList.remove('scrolled');
                    }
                });
            }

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

            // Observe all animated elements
            document.querySelectorAll('.animate-on-scroll, .animate-fade-in, .animate-slide-left, .animate-slide-right, .animate-scale').forEach(function(el) {
                observer.observe(el);
            });

            // Stagger animation for cards
            document.querySelectorAll('.card').forEach(function(card, index) {
                card.style.animationDelay = (index * 0.1) + 's';
            });

            // Stat cards animation
            document.querySelectorAll('.stat-card').forEach(function(card, index) {
                card.style.animationDelay = (index * 0.1) + 's';
            });
        });
    </script>

    @stack('scripts')
</body>
</html>

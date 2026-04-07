<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">

    <title>{{ config('app.name', 'Edulitra') }} - Panel Admin</title>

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
            --sidebar-width: 260px;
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
            overflow-x: hidden;
        }

        /* ==================== ANIMATIONS ==================== */
        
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

        .animate-on-scroll {
            opacity: 0;
            transform: translateY(20px);
            transition: opacity 0.5s ease, transform 0.5s ease;
        }

        .animate-on-scroll.visible {
            opacity: 1;
            transform: translateY(0);
        }

        /* Images responsive */
        img {
            max-width: 100%;
            height: auto;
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
            border-radius: 0.5rem;
            font-weight: 500;
        }

        .btn-primary:hover {
            background: linear-gradient(135deg, #4338ca 0%, #6d28d9 100%);
            box-shadow: 0 4px 15px rgba(79, 70, 229, 0.4);
        }

        .btn-danger {
            transition: all 0.3s ease;
        }

        .btn-danger:hover {
            box-shadow: 0 4px 15px rgba(239, 68, 68, 0.4);
        }

        /* ==================== CARDS ==================== */
        
        .card {
            border: none;
            border-radius: 1rem;
            box-shadow: 0 1px 3px rgba(0, 0, 0, 0.1);
            transition: transform 0.3s ease, box-shadow 0.3s ease;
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

        .stat-card {
            border-radius: 1rem;
            padding: 1.25rem;
            transition: transform 0.3s ease, box-shadow 0.3s ease;
            animation: fadeInUp 0.5s ease-out;
            animation-fill-mode: both;
        }

        .stat-card:hover {
            transform: translateY(-5px);
            box-shadow: 0 10px 30px rgba(79, 70, 229, 0.15);
        }

        .stat-card .icon {
            width: 50px;
            height: 50px;
            border-radius: 0.75rem;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 1.25rem;
            flex-shrink: 0;
            transition: transform 0.3s ease;
        }

        .stat-card:hover .icon {
            transform: scale(1.1);
        }

        .stat-card h3 {
            font-size: 1.5rem;
            font-weight: 700;
            margin: 0;
            transition: transform 0.3s ease;
        }

        .stat-card:hover h3 {
            transform: scale(1.05);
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

        /* Page Header */
        .page-header {
            background: linear-gradient(135deg, #4f46e5 0%, #7c3aed 100%);
            color: #fff;
            padding: 1.5rem;
            border-radius: 1rem;
            margin-bottom: 1.5rem;
            animation: fadeInUp 0.5s ease-out;
        }

        .page-header h1 {
            font-size: 1.5rem;
            font-weight: 700;
            margin: 0 0 0.5rem 0;
        }

        .page-header p {
            margin: 0;
            opacity: 0.9;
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
            transition: background-color 0.3s ease;
        }

        .table tbody tr {
            transition: background-color 0.3s ease;
        }

        .table tbody tr:hover {
            background-color: #f8fafc;
        }

        .table-responsive {
            overflow-x: auto;
            -webkit-overflow-scrolling: touch;
        }

        /* Badge */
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

        /* Alert */
        .alert {
            border-radius: 0.75rem;
            border: none;
            animation: slideInRight 0.4s ease-out;
        }

        /* Logo */
        .logo-container {
            display: flex;
            align-items: center;
            justify-content: center;
            padding: 0.5rem;
        }

        .logo-container img {
            width: 100px;
            height: 100px;
            object-fit: contain;
            transition: transform 0.3s ease;
        }

        .logo-container img:hover {
            transform: scale(1.05);
        }

        /* ==================== SIDEBAR ==================== */
        
        .sidebar {
            min-height: 100vh;
            background: linear-gradient(180deg, #1e1b4b 0%, #312e81 100%);
            width: var(--sidebar-width);
            position: fixed;
            left: 0;
            top: 0;
            z-index: 1050;
            transition: left 0.3s ease, box-shadow 0.3s ease;
        }

        .sidebar .nav-link {
            color: rgba(255, 255, 255, 0.8);
            padding: 0.875rem 1rem;
            border-radius: 0.5rem;
            margin: 0.25rem 0.5rem;
            transition: all 0.3s ease;
            display: flex;
            align-items: center;
            gap: 0.75rem;
            font-size: 0.9rem;
            position: relative;
        }

        .sidebar .nav-link::before {
            content: '';
            position: absolute;
            left: 0;
            top: 50%;
            transform: translateY(-50%);
            width: 3px;
            height: 0;
            background: white;
            border-radius: 0 3px 3px 0;
            transition: height 0.3s ease;
        }

        .sidebar .nav-link:hover,
        .sidebar .nav-link.active {
            background: rgba(255, 255, 255, 0.15);
            color: #fff;
        }

        .sidebar .nav-link:hover::before,
        .sidebar .nav-link.active::before {
            height: 60%;
        }

        .sidebar .nav-link i {
            font-size: 1.1rem;
            width: 20px;
            text-align: center;
            transition: transform 0.3s ease;
        }

        .sidebar .nav-link:hover i {
            transform: scale(1.1);
        }

        .sidebar .nav-link span {
            white-space: nowrap;
        }

        /* Main Content */
        .main-content {
            background-color: #f8fafc;
            min-height: 100vh;
            margin-left: var(--sidebar-width);
        }

        .content-wrapper {
            padding: 1rem;
        }

        /* Navbar */
        .navbar {
            background: #fff;
            box-shadow: 0 1px 3px rgba(0, 0, 0, 0.1);
            padding: 0.75rem 1rem;
            min-height: 60px;
            transition: box-shadow 0.3s ease;
        }

        .navbar.scrolled {
            box-shadow: 0 4px 20px rgba(0, 0, 0, 0.1);
        }

        .navbar-toggler {
            padding: 0.5rem;
            min-height: 44px;
            min-width: 44px;
            border: none;
            transition: transform 0.3s ease;
        }

        .navbar-toggler:hover {
            transform: scale(1.05);
        }

        .navbar-toggler:focus {
            box-shadow: none;
        }

        /* User dropdown */
        .user-avatar {
            width: 36px;
            height: 36px;
            border-radius: 50%;
            overflow: hidden;
            background: rgba(79, 70, 229, 0.1);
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

        /* Mobile Overlay */
        .sidebar-overlay {
            position: fixed;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
            background: rgba(0, 0, 0, 0.5);
            z-index: 1040;
            opacity: 0;
            visibility: hidden;
            transition: all 0.3s ease;
        }

        .sidebar-overlay.show {
            opacity: 1;
            visibility: visible;
        }

        /* Dropdown Menu */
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

        /* Modal */
        .modal-dialog {
            margin: 0.5rem;
            transition: all 0.3s ease;
        }

        @media (min-width: 576px) {
            .modal-dialog {
                margin: 1rem auto;
                max-width: 500px;
            }
        }

        /* ==================== RESPONSIVE ==================== */
        
        /* Responsive - Mobile/Tablet */
        @media (max-width: 768px) {
            .sidebar {
                position: fixed;
                left: -280px;
                top: 0;
                width: 280px;
                height: 100%;
                transform: translateX(0);
                z-index: 1050;
                transition: left 0.3s ease;
            }

            .sidebar.show {
                left: 0;
                box-shadow: 4px 0 20px rgba(0, 0, 0, 0.3);
            }

            .sidebar-overlay {
                position: fixed;
                top: 0;
                left: 0;
                width: 100%;
                height: 100%;
                background: rgba(0, 0, 0, 0.5);
                z-index: 1040;
                opacity: 0;
                visibility: hidden;
                transition: all 0.3s ease;
            }

            .sidebar-overlay.show {
                opacity: 1;
                visibility: visible;
            }

            .main-content {
                margin-left: 0 !important;
            }

            .content-wrapper {
                padding: 0.75rem;
            }

            .page-header {
                padding: 1rem;
                border-radius: 0.75rem;
                margin-bottom: 1rem;
            }

            .page-header h1 {
                font-size: 1.25rem;
            }

            .stat-card {
                padding: 1rem;
                margin-bottom: 0.75rem;
            }

            .stat-card .icon {
                width: 40px;
                height: 40px;
                font-size: 1rem;
            }

            .logo-container img {
                width: 60px;
                height: 60px;
            }

            .btn {
                width: 100%;
                margin-bottom: 0.5rem;
            }

            .btn-group .btn {
                width: auto;
                margin-bottom: 0;
            }

            .btn-sm {
                padding: 0.375rem 0.5rem;
                font-size: 0.8125rem;
            }

            .navbar {
                padding: 0.5rem 0.75rem;
                position: sticky;
                top: 0;
                z-index: 1030;
            }

            .navbar-brand-mobile {
                display: inline-block !important;
                font-weight: 700;
                color: #1e293b;
            }

            .topbar-user-info {
                display: flex !important;
                padding: 0.375rem 0.5rem;
            }

            .topbar-user-info .user-name {
                display: none;
            }

            .desktop-dropdown {
                display: none !important;
            }

            .table-responsive {
                margin: 0 -0.75rem;
                padding: 0 0.75rem;
                overflow-x: auto;
                -webkit-overflow-scrolling: touch;
            }

            .table {
                font-size: 0.75rem;
            }

            .table th, .table td {
                padding: 0.5rem 0.25rem;
                white-space: nowrap;
            }

            .form-control, .form-select {
                font-size: 16px;
                min-height: 44px;
            }

            .form-label {
                font-size: 0.875rem;
            }

            .card {
                border-radius: 0.75rem;
                margin-bottom: 0.75rem;
            }

            .card-body {
                padding: 1rem;
            }

            .modal-content {
                border-radius: 0.75rem;
                margin: 0.5rem;
            }

            .modal-body {
                padding: 1rem;
            }

            .badge {
                font-size: 0.65rem;
                padding: 0.25rem 0.5rem;
            }

            .pagination {
                gap: 0.25rem;
            }

            .page-link {
                min-width: 36px;
                min-height: 36px;
                padding: 0.375rem 0.5rem;
                font-size: 0.8125rem;
            }

            .btn {
                min-height: 44px;
                font-size: 0.875rem;
            }

            .btn-mobile-full {
                width: 100%;
            }

            .sidebar-user-info {
                display: flex !important;
                margin-bottom: 0.75rem;
            }

            .sidebar-user-info-mobile {
                display: flex !important;
            }

            .sidebar .btn-danger {
                width: 100%;
                margin-top: 0.5rem;
            }
        }

        /* Desktop */
        @media (min-width: 769px) {
            .sidebar {
                transform: translateX(0) !important;
            }

            .navbar-brand-mobile {
                display: none !important;
            }

            .topbar-user-info {
                display: none !important;
            }

            .desktop-dropdown {
                display: block !important;
            }

            .sidebar-user-info, 
            .sidebar-user-info-mobile {
                display: none !important;
            }

            .sidebar .btn-danger {
                width: auto;
            }
        }

        /* Large Desktop */
        @media (min-width: 1400px) {
            .content-wrapper {
                padding: 1.5rem 2rem;
            }
        }

        /* Touch targets */
        a, button, input, select, .form-check-input {
            min-height: 44px;
        }

        .form-check-input {
            width: 20px;
            height: 20px;
            margin-top: 0;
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

            .sidebar-user-info {
                display: flex;
            }

            .sidebar-user-info-mobile {
                display: flex;
            }
        }

        @media (min-width: 992px) {
            .mobile-logout-btn {
                display: none;
            }
        }

        /* ==================== SIDEBAR USER INFO ==================== */
        
        .sidebar-user-info {
            display: none;
            align-items: center;
            padding: 0.75rem;
            background: rgba(255, 255, 255, 0.1);
            border-radius: 0.75rem;
            margin-bottom: 0.5rem;
            transition: background 0.3s ease;
        }

        .sidebar-user-info:hover {
            background: rgba(255, 255, 255, 0.15);
        }

        .sidebar-user-info .user-avatar {
            width: 40px;
            height: 40px;
            border-radius: 50%;
            overflow: hidden;
            background: rgba(255, 255, 255, 0.2);
            display: flex;
            align-items: center;
            justify-content: center;
            flex-shrink: 0;
        }

        .sidebar-user-info .user-avatar img {
            width: 100%;
            height: 100%;
            object-fit: cover;
        }

        .sidebar-user-info .user-details {
            margin-left: 0.75rem;
            overflow: hidden;
        }

        .sidebar-user-info .user-name {
            color: white;
            font-weight: 600;
            font-size: 0.9rem;
            white-space: nowrap;
            overflow: hidden;
            text-overflow: ellipsis;
        }

        .sidebar-user-info .user-role {
            color: rgba(255, 255, 255, 0.6);
            font-size: 0.75rem;
        }

        /* Top navbar user info for mobile */
        .topbar-user-info {
            display: none;
            align-items: center;
            gap: 0.5rem;
            padding: 0.5rem 0.75rem;
            background: #f8fafc;
            border-radius: 0.5rem;
            text-decoration: none;
            color: #1e293b;
            transition: all 0.3s ease;
        }

        .topbar-user-info:hover {
            background: #f1f5f9;
        }

        .topbar-user-info .user-avatar {
            width: 32px;
            height: 32px;
            border-radius: 50%;
            overflow: hidden;
            background: #4f46e5;
            display: flex;
            align-items: center;
            justify-content: center;
        }

        .topbar-user-info .user-avatar img {
            width: 100%;
            height: 100%;
            object-fit: cover;
        }

        .topbar-user-info .user-name {
            font-weight: 500;
            font-size: 0.875rem;
        }

        @media (max-width: 991.98px) {
            .topbar-user-info {
                display: flex;
            }

            .desktop-dropdown {
                display: none;
            }
        }

        @media (min-width: 992px) {
            .topbar-user-info {
                display: none;
            }

            .desktop-dropdown {
                display: block;
            }
        }

        /* Notification badge animation */
        .position-absolute top-0 start-100 translate-middle {
            animation: pulse 2s infinite;
        }

        @keyframes pulse {
            0%, 100% { transform: translate(-50%, -50%) scale(1); }
            50% { transform: translate(-50%, -50%) scale(1.1); }
        }
    </style>
</head>
<body>
    <div class="d-flex">
        <!-- Sidebar Overlay for Mobile -->
        <div class="sidebar-overlay" id="sidebarOverlay"></div>
        
        <!-- Sidebar -->
        <div class="sidebar d-flex flex-column p-3" id="sidebar">
            <a href="{{ route('admin.dashboard') }}" class="d-flex align-items-center mb-3 mb-md-0 text-white text-decoration-none">
                <div class="logo-container">
                    <img src="{{ asset('images/Grey_Simple_Library_Logo-removebg-preview.png') }}" alt="Edulitra Logo">
                </div>
            </a>
            <hr class="text-white-50 my-2">
            <ul class="nav nav-pills flex-column mb-auto">
                <li class="nav-item">
                    <a href="{{ route('admin.dashboard') }}" class="nav-link {{ request()->routeIs('admin.dashboard') ? 'active' : '' }}">
                        <i class="bi bi-speedometer2"></i>
                        <span>Dashboard</span>
                    </a>
                </li>
                <li>
                    <a href="{{ route('admin.books.index') }}" class="nav-link {{ request()->routeIs('admin.books.*') ? 'active' : '' }}">
                        <i class="bi bi-book"></i>
                        <span>Buku</span>
                    </a>
                </li>
                <li>
                    <a href="{{ route('admin.categories.index') }}" class="nav-link {{ request()->routeIs('admin.categories.*') ? 'active' : '' }}">
                        <i class="bi bi-tags"></i>
                        <span>Kategori</span>
                    </a>
                </li>
                <li>
                    <a href="{{ route('admin.borrowings.index') }}" class="nav-link {{ request()->routeIs('admin.borrowings.*') ? 'active' : '' }}">
                        <i class="bi bi-arrow-left-right"></i>
                        <span>Peminjaman</span>
                    </a>
                </li>
                <li>
                    <a href="{{ route('admin.users.index') }}" class="nav-link {{ request()->routeIs('admin.users.*') ? 'active' : '' }}">
                        <i class="bi bi-people"></i>
                        <span>Pengguna</span>
                    </a>
                </li>
            </ul>
            <hr class="text-white-50 my-2">
            <!-- User Info in Sidebar -->
            <div class="sidebar-user-info sidebar-user-info-mobile">
                <div class="user-avatar">
                    @if(Auth::user()->photo)
                        <img src="{{ asset('storage/' . Auth::user()->photo) }}" alt="{{ Auth::user()->name }}">
                    @else
                        <i class="bi bi-person-fill text-white"></i>
                    @endif
                </div>
                <div class="user-details">
                    <div class="user-name">{{ Auth::user()->name }}</div>
                    <div class="user-role">Administrator</div>
                </div>
            </div>
            <div class="dropdown desktop-dropdown">
                <a href="#" class="d-flex align-items-center text-white text-decoration-none dropdown-toggle" id="userDropdownAdmin" role="button" data-bs-toggle="dropdown" aria-expanded="false">
                    <div class="user-avatar me-2">
                        @if(Auth::user()->photo)
                            <img src="{{ asset('storage/' . Auth::user()->photo) }}" alt="{{ Auth::user()->name }}">
                        @else
                            <i class="bi bi-person-fill text-white"></i>
                        @endif
                    </div>
                    <div class="d-none d-md-block">
                        <strong>{{ Auth::user()->name }}</strong>
                        <small class="d-block text-white-50" style="font-size: 0.75rem;">Administrator</small>
                    </div>
                </a>
                <ul class="dropdown-menu dropdown-menu-dark text-small shadow" aria-labelledby="userDropdownAdmin">
                    <li><a class="dropdown-item" href="{{ route('profile.edit') }}"><i class="bi bi-person me-2"></i>Profil</a></li>
                    <li><hr class="dropdown-divider"></li>
                    <li>
                        <form method="POST" action="{{ route('logout') }}" class="m-0">
                            @csrf
                            <button type="submit" class="dropdown-item text-danger" style="cursor: pointer;"><i class="bi bi-box-arrow-right me-2"></i>Keluar</button>
                        </form>
                    </li>
                </ul>
            </div>
            <!-- Direct Logout Button -->
            <form method="POST" action="{{ route('logout') }}" class="mt-3">
                @csrf
                <button type="submit" class="btn btn-danger btn-mobile-full">
                    <i class="bi bi-box-arrow-right me-2"></i><span class="d-none d-md-inline">Keluar</span>
                </button>
            </form>
        </div>

        <!-- Main Content -->
        <div class="main-content" id="mainContent">
            <!-- Top Navigation -->
            <nav class="navbar">
                <div class="container-fluid px-3">
                    <div class="d-flex align-items-center justify-content-between w-100">
                        <!-- Left: Hamburger + Brand -->
                        <div class="d-flex align-items-center">
                            <button class="navbar-toggler me-2" type="button" id="sidebarToggle" aria-label="Toggle menu" style="display: flex; align-items: center; justify-content: center;">
                                <i class="bi bi-list" style="font-size: 1.25rem;"></i>
                            </button>
                            <span class="navbar-brand-mobile fw-bold text-dark">Edulitra</span>
                        </div>

                        <!-- Right: User + Notifications -->
                        <div class="d-flex align-items-center gap-2">
                            <!-- User Info (Mobile) -->
                            <a href="{{ route('profile.edit') }}" class="topbar-user-info">
                                <div class="user-avatar">
                                    @if(Auth::user()->photo)
                                        <img src="{{ asset('storage/' . Auth::user()->photo) }}" alt="{{ Auth::user()->name }}">
                                    @else
                                        <i class="bi bi-person-fill text-white"></i>
                                    @endif
                                </div>
                                <span class="user-name">{{ Auth::user()->name }}</span>
                            </a>
                            
                            <!-- Notifications -->
                            <div class="dropdown">
                                <a class="nav-link position-relative p-2" href="#" role="button" data-bs-toggle="dropdown" aria-label="Notifications" style="min-width: 44px; display: flex; align-items: center; justify-content: center;">
                                    <i class="bi bi-bell fs-5"></i>
                                    @if(\App\Models\Borrowing::where('status', 'pending')->count() > 0)
                                        <span class="position-absolute top-0 start-100 translate-middle badge rounded-pill bg-danger" style="font-size: 0.6rem;">
                                            {{ \App\Models\Borrowing::where('status', 'pending')->count() }}
                                        </span>
                                    @endif
                                </a>
                                <div class="dropdown-menu dropdown-menu-end" style="width: 280px; max-height: 300px; overflow-y: auto;">
                                    <div class="dropdown-header fw-bold">Notifikasi</div>
                                    @php
                                        $pendingBorrowings = \App\Models\Borrowing::where('status', 'pending')->with(['user', 'book'])->take(5)->get();
                                    @endphp
                                    @forelse($pendingBorrowings as $borrowing)
                                        <a class="dropdown-item" href="{{ route('admin.borrowings.show', $borrowing) }}">
                                            <div class="small text-muted">{{ $borrowing->user->name }}</div>
                                            <div class="text-truncate" style="max-width: 200px;">{{ $borrowing->book->title }}</div>
                                        </a>
                                    @empty
                                        <div class="dropdown-item text-muted">Tidak ada notifikasi</div>
                                    @endforelse
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </nav>

            <!-- Page Content -->
            <div class="content-wrapper">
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
        </div>
    </div>

    <!-- Floating Logout Button for Mobile -->
    <form method="POST" action="{{ route('logout') }}" class="mobile-logout-btn">
        @csrf
        <button type="submit" style="background: none; border: none; color: white; cursor: pointer; display: flex; align-items: center; justify-content: center; width: 100%; height: 100%;">
            <i class="bi bi-box-arrow-right"></i>
        </button>
    </form>

    <!-- Bootstrap 5.3 JS -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>

    <!-- Alpine.js -->
    <script defer src="https://cdn.jsdelivr.net/npm/alpinejs@3.x.x/dist/cdn.min.js"></script>

    <script>
        // Mobile sidebar toggle
        document.addEventListener('DOMContentLoaded', function() {
            const sidebarToggle = document.getElementById('sidebarToggle');
            const sidebar = document.getElementById('sidebar');
            const sidebarOverlay = document.getElementById('sidebarOverlay');
            const navbar = document.querySelector('.navbar');

            if (sidebarToggle && sidebar && sidebarOverlay) {
                sidebarToggle.addEventListener('click', function(e) {
                    e.preventDefault();
                    sidebar.classList.toggle('show');
                    sidebarOverlay.classList.toggle('show');
                });

                sidebarOverlay.addEventListener('click', function() {
                    sidebar.classList.remove('show');
                    sidebarOverlay.classList.remove('show');
                });

                document.addEventListener('keydown', function(e) {
                    if (e.key === 'Escape') {
                        sidebar.classList.remove('show');
                        sidebarOverlay.classList.remove('show');
                    }
                });
            }

            // Navbar scroll effect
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

            document.querySelectorAll('.animate-on-scroll').forEach(function(el) {
                observer.observe(el);
            });

            // Stagger animation for cards
            document.querySelectorAll('.card').forEach(function(card, index) {
                card.style.animationDelay = (index * 0.1) + 's';
            });

            // Stagger animation for stat cards
            document.querySelectorAll('.stat-card').forEach(function(card, index) {
                card.style.animationDelay = (index * 0.1) + 's';
            });
        });
    </script>

    @stack('scripts')
</body>
</html>

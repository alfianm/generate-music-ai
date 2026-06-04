<!doctype html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}" data-bs-theme="dark">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <meta name="description" content="AI-assisted music production studio for YouTube creators">
    <title>@yield('title', 'MoodTrack Studio')</title>

    <link rel="dns-prefetch" href="//fonts.bunny.net">
    <link href="https://fonts.bunny.net/css?family=inter:400,500,600,700|jetbrains-mono:400" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.css" rel="stylesheet">

    @vite(['resources/sass/app.scss', 'resources/js/app.js'])
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>

    <style>
        :root {
            --mt-primary: #7c3aed;
            --mt-primary-rgb: 124, 58, 237;
            --mt-accent: #06b6d4;
            --mt-accent-rgb: 6, 182, 212;
            --mt-surface: #1e1b2e;
            --mt-surface-2: #2a2640;
            --mt-surface-3: #352f54;
            --mt-bg: #0f0d1a;
            --mt-sidebar-width: 260px;
            --mt-border: rgba(124, 58, 237, 0.15);
            --mt-glass: rgba(30, 27, 46, 0.7);
        }
        
        /* SweetAlert Customization */
        .swal2-popup {
            background: var(--mt-surface) !important;
            border: 1px solid var(--mt-border) !important;
            border-radius: 20px !important;
            color: #e2e0f0 !important;
        }
        .swal2-title { color: #fff !important; }
        .swal2-html-container { color: rgba(255,255,255,0.6) !important; }
        .swal2-confirm {
            background: linear-gradient(135deg, var(--mt-primary), #9333ea) !important;
            border-radius: 10px !important;
            padding: 0.6rem 2rem !important;
        }
        .swal2-cancel {
            background: var(--mt-surface-2) !important;
            border-radius: 10px !important;
            color: #fff !important;
        }
        .swal2-icon.swal2-warning { border-color: #f59e0b !important; color: #f59e0b !important; }

        * { font-family: 'Inter', sans-serif; }

        body {
            background: var(--mt-bg);
            color: #e2e0f0;
            min-height: 100vh;
            overflow-x: hidden;
        }

        /* Sidebar */
        .mt-sidebar {
            position: fixed;
            top: 0;
            left: 0;
            width: var(--mt-sidebar-width);
            height: 100vh;
            background: linear-gradient(180deg, var(--mt-surface) 0%, var(--mt-bg) 100%);
            border-right: 1px solid var(--mt-border);
            z-index: 1040;
            display: flex;
            flex-direction: column;
            transition: transform 0.3s ease;
        }

        .mt-sidebar-brand {
            padding: 1.5rem;
            display: flex;
            align-items: center;
            gap: 0.75rem;
            border-bottom: 1px solid var(--mt-border);
        }

        .mt-sidebar-brand .brand-icon {
            width: 40px;
            height: 40px;
            background: linear-gradient(135deg, var(--mt-primary), var(--mt-accent));
            border-radius: 12px;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 1.2rem;
        }

        .mt-sidebar-brand h5 {
            margin: 0;
            font-weight: 700;
            background: linear-gradient(135deg, #fff, var(--mt-accent));
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
            font-size: 1.1rem;
        }

        .mt-sidebar-nav {
            flex: 1;
            padding: 1rem;
            overflow-y: auto;
        }

        .mt-sidebar-nav .nav-section {
            font-size: 0.7rem;
            text-transform: uppercase;
            letter-spacing: 0.1em;
            color: rgba(255,255,255,0.35);
            padding: 0.75rem 0.75rem 0.5rem;
            font-weight: 600;
        }

        .mt-nav-item {
            display: flex;
            align-items: center;
            gap: 0.75rem;
            padding: 0.65rem 0.75rem;
            border-radius: 10px;
            color: rgba(255,255,255,0.6);
            text-decoration: none;
            font-size: 0.875rem;
            font-weight: 500;
            transition: all 0.2s ease;
            margin-bottom: 2px;
        }

        .mt-nav-item:hover {
            background: rgba(124, 58, 237, 0.1);
            color: #fff;
        }

        .mt-nav-item.active {
            background: linear-gradient(135deg, rgba(124, 58, 237, 0.2), rgba(6, 182, 212, 0.1));
            color: #fff;
            box-shadow: inset 0 0 0 1px rgba(124, 58, 237, 0.3);
        }

        .mt-nav-item i {
            font-size: 1.1rem;
            width: 20px;
            text-align: center;
        }

        /* Main Content */
        .mt-main {
            margin-left: var(--mt-sidebar-width);
            min-height: 100vh;
        }

        .mt-topbar {
            padding: 1rem 2rem;
            display: flex;
            align-items: center;
            justify-content: space-between;
            border-bottom: 1px solid var(--mt-border);
            background: rgba(15, 13, 26, 0.8);
            backdrop-filter: blur(12px);
            position: sticky;
            top: 0;
            z-index: 1030;
        }

        .mt-content {
            padding: 2rem;
        }

        /* Cards */
        .mt-card {
            background: var(--mt-surface);
            border: 1px solid var(--mt-border);
            border-radius: 16px;
            overflow: hidden;
            transition: all 0.3s ease;
        }

        .mt-card:hover {
            border-color: rgba(124, 58, 237, 0.3);
            box-shadow: 0 8px 32px rgba(124, 58, 237, 0.08);
        }

        .mt-card .card-body {
            padding: 1.25rem;
        }

        /* Stat Cards */
        .stat-card {
            position: relative;
            overflow: hidden;
        }

        .stat-card .stat-icon {
            width: 48px;
            height: 48px;
            border-radius: 12px;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 1.3rem;
        }

        .stat-card .stat-value {
            font-size: 1.75rem;
            font-weight: 700;
            line-height: 1;
        }

        .stat-card .stat-label {
            font-size: 0.8rem;
            color: rgba(255,255,255,0.5);
            font-weight: 500;
        }

        .stat-card::after {
            content: '';
            position: absolute;
            top: -50%;
            right: -30%;
            width: 120px;
            height: 120px;
            border-radius: 50%;
            opacity: 0.05;
        }

        /* Buttons */
        .btn-mt-primary {
            background: linear-gradient(135deg, var(--mt-primary), #9333ea);
            border: none;
            color: #fff;
            font-weight: 600;
            padding: 0.5rem 1.25rem;
            border-radius: 10px;
            transition: all 0.3s ease;
        }

        .btn-mt-primary:hover {
            transform: translateY(-1px);
            box-shadow: 0 6px 20px rgba(124, 58, 237, 0.4);
            color: #fff;
        }

        .btn-mt-accent {
            background: linear-gradient(135deg, var(--mt-accent), #0891b2);
            border: none;
            color: #fff;
            font-weight: 600;
            padding: 0.5rem 1.25rem;
            border-radius: 10px;
            transition: all 0.3s ease;
        }

        .btn-mt-accent:hover {
            transform: translateY(-1px);
            box-shadow: 0 6px 20px rgba(6, 182, 212, 0.4);
            color: #fff;
        }

        .btn-mt-glass {
            background: var(--mt-glass);
            border: 1px solid var(--mt-border);
            color: #e2e0f0;
            font-weight: 500;
            padding: 0.5rem 1.25rem;
            border-radius: 10px;
            transition: all 0.2s ease;
        }

        .btn-mt-glass:hover {
            background: var(--mt-surface-2);
            border-color: rgba(124, 58, 237, 0.3);
            color: #fff;
        }

        /* Badge */
        .badge-mt {
            font-weight: 600;
            font-size: 0.7rem;
            padding: 0.35rem 0.75rem;
            border-radius: 8px;
            letter-spacing: 0.03em;
        }

        /* Table */
        .mt-table {
            color: #e2e0f0;
        }

        .mt-table thead th {
            background: var(--mt-surface-2);
            border-bottom: 1px solid var(--mt-border);
            font-weight: 600;
            font-size: 0.8rem;
            text-transform: uppercase;
            letter-spacing: 0.05em;
            color: rgba(255,255,255,0.5);
            padding: 0.75rem 1rem;
        }

        .mt-table tbody td {
            padding: 0.85rem 1rem;
            border-bottom: 1px solid rgba(124, 58, 237, 0.08);
            vertical-align: middle;
        }

        .mt-table tbody tr:hover {
            background: rgba(124, 58, 237, 0.04);
        }

        /* Form */
        .form-control, .form-select {
            background: var(--mt-surface-2);
            border: 1px solid var(--mt-border);
            color: #e2e0f0;
            border-radius: 10px;
            padding: 0.6rem 0.875rem;
        }

        .form-control:focus, .form-select:focus {
            background: var(--mt-surface-3);
            border-color: var(--mt-primary);
            color: #fff;
            box-shadow: 0 0 0 3px rgba(124, 58, 237, 0.15);
        }

        .form-label {
            font-weight: 600;
            font-size: 0.85rem;
            color: rgba(255,255,255,0.7);
            margin-bottom: 0.35rem;
        }

        /* Tabs */
        .mt-tabs .nav-link {
            color: rgba(255,255,255,0.5);
            border: none;
            padding: 0.75rem 1.25rem;
            font-weight: 600;
            font-size: 0.875rem;
            border-radius: 10px 10px 0 0;
            transition: all 0.2s ease;
        }

        .mt-tabs .nav-link:hover {
            color: #fff;
            background: rgba(124, 58, 237, 0.1);
        }

        .mt-tabs .nav-link.active {
            color: #fff;
            background: var(--mt-surface);
            border-bottom: 2px solid var(--mt-primary);
        }

        /* Alert */
        .alert-mt {
            border-radius: 12px;
            border: 1px solid var(--mt-border);
            background: var(--mt-surface);
        }

        /* Progress */
        .mt-progress {
            height: 8px;
            border-radius: 4px;
            background: var(--mt-surface-3);
        }

        .mt-progress .progress-bar {
            background: linear-gradient(90deg, var(--mt-primary), var(--mt-accent));
            border-radius: 4px;
        }

        /* Responsive */
        @media (max-width: 991.98px) {
            .mt-sidebar {
                transform: translateX(-100%);
            }
            .mt-sidebar.show {
                transform: translateX(0);
            }
            .mt-main {
                margin-left: 0;
            }
        }

        /* Animations */
        @keyframes fadeInUp {
            from { opacity: 0; transform: translateY(20px); }
            to { opacity: 1; transform: translateY(0); }
        }

        .animate-fade-in {
            animation: fadeInUp 0.5s ease forwards;
        }

        .animate-delay-1 { animation-delay: 0.1s; opacity: 0; }
        .animate-delay-2 { animation-delay: 0.2s; opacity: 0; }
        .animate-delay-3 { animation-delay: 0.3s; opacity: 0; }
        .animate-delay-4 { animation-delay: 0.4s; opacity: 0; }

        /* Page header */
        .page-header {
            margin-bottom: 2rem;
        }

        .page-header h1 {
            font-weight: 700;
            font-size: 1.75rem;
            margin: 0;
        }

        .page-header p {
            color: rgba(255,255,255,0.5);
            margin: 0.25rem 0 0;
        }

        /* Scrollbar */
        ::-webkit-scrollbar { width: 6px; }
        ::-webkit-scrollbar-track { background: transparent; }
        ::-webkit-scrollbar-thumb {
            background: rgba(124, 58, 237, 0.3);
            border-radius: 3px;
        }

        /* Sidebar overlay for mobile */
        .mt-sidebar-overlay {
            display: none;
            position: fixed;
            inset: 0;
            background: rgba(0,0,0,0.5);
            z-index: 1035;
        }

        .mt-sidebar-overlay.show {
            display: block;
        }
    </style>
    @stack('styles')
</head>
<body>
    <!-- Sidebar Overlay (mobile) -->
    <div class="mt-sidebar-overlay" id="sidebarOverlay" onclick="toggleSidebar()"></div>

    <!-- Sidebar -->
    <aside class="mt-sidebar" id="sidebar">
        <div class="mt-sidebar-brand">
            <div class="brand-icon">
                <i class="bi bi-music-note-beamed"></i>
            </div>
            <h5>MoodTrack Studio</h5>
        </div>

        <nav class="mt-sidebar-nav">
            <div class="nav-section">Main</div>
            <a href="{{ route('dashboard') }}" class="mt-nav-item {{ request()->routeIs('dashboard') || request()->routeIs('home') ? 'active' : '' }}">
                <i class="bi bi-grid-1x2-fill"></i>
                Dashboard
            </a>

            <div class="nav-section">Production</div>
            <a href="{{ route('projects.index') }}" class="mt-nav-item {{ request()->routeIs('projects.index') ? 'active' : '' }}">
                <i class="bi bi-folder2-open"></i>
                Projects
            </a>
            <a href="{{ route('projects.create') }}" class="mt-nav-item {{ request()->routeIs('projects.create') ? 'active' : '' }}">
                <i class="bi bi-plus-circle"></i>
                Create Project
            </a>

            <div class="nav-section">Brand</div>
            <a href="{{ route('channel-identities.index') }}" class="mt-nav-item {{ request()->routeIs('channel-identities.*') ? 'active' : '' }}">
                <i class="bi bi-broadcast-pin"></i>
                Channel Identity
            </a>

            <div class="nav-section">Settings</div>
            <a href="{{ route('ai-settings.index') }}" class="mt-nav-item {{ request()->routeIs('ai-settings.*') ? 'active' : '' }}">
                <i class="bi bi-cpu"></i>
                AI Providers
            </a>
        </nav>

        <div class="p-3 border-top" style="border-color: var(--mt-border) !important;">
            <div class="d-flex align-items-center gap-2">
                <div class="rounded-circle d-flex align-items-center justify-content-center" style="width:36px;height:36px;background:linear-gradient(135deg, var(--mt-primary), var(--mt-accent));font-size:0.85rem;font-weight:700;">
                    {{ substr(Auth::user()->name ?? 'U', 0, 1) }}
                </div>
                <div class="flex-grow-1">
                    <div class="fw-semibold" style="font-size:0.85rem;">{{ Auth::user()->name ?? 'User' }}</div>
                    <div style="font-size:0.7rem;color:rgba(255,255,255,0.4);">Creator</div>
                </div>
                <a href="{{ route('logout') }}" onclick="event.preventDefault(); document.getElementById('sidebar-logout-form').submit();" class="text-white-50" title="Logout">
                    <i class="bi bi-box-arrow-right"></i>
                </a>
                <form id="sidebar-logout-form" action="{{ route('logout') }}" method="POST" class="d-none">@csrf</form>
            </div>
        </div>
    </aside>

    <!-- Main Content -->
    <div class="mt-main">
        <header class="mt-topbar">
            <div class="d-flex align-items-center gap-3">
                <button class="btn btn-sm btn-mt-glass d-lg-none" onclick="toggleSidebar()">
                    <i class="bi bi-list"></i>
                </button>
                <h6 class="mb-0 fw-semibold">@yield('page-title', 'Dashboard')</h6>
            </div>
            <div class="d-flex align-items-center gap-2">
                <a href="{{ route('projects.create') }}" class="btn btn-sm btn-mt-primary">
                    <i class="bi bi-plus-lg me-1"></i> New Project
                </a>
            </div>
        </header>

        <main class="mt-content">
            @if(session('success'))
                <div class="alert alert-mt alert-dismissible fade show mb-4" style="background: rgba(16, 185, 129, 0.1); border-color: rgba(16, 185, 129, 0.3); color: #6ee7b7;">
                    <i class="bi bi-check-circle-fill me-2"></i>{{ session('success') }}
                    <button type="button" class="btn-close" data-bs-dismiss="alert" style="filter: invert(1) brightness(0.7);"></button>
                </div>
            @endif
            @if(session('error'))
                <div class="alert alert-mt alert-dismissible fade show mb-4" style="background: rgba(239, 68, 68, 0.1); border-color: rgba(239, 68, 68, 0.3); color: #fca5a5;">
                    <i class="bi bi-exclamation-triangle-fill me-2"></i>{{ session('error') }}
                    <button type="button" class="btn-close" data-bs-dismiss="alert" style="filter: invert(1) brightness(0.7);"></button>
                </div>
            @endif
            @if(session('warning'))
                <div class="alert alert-mt alert-dismissible fade show mb-4" style="background: rgba(245, 158, 11, 0.1); border-color: rgba(245, 158, 11, 0.3); color: #fbbf24;">
                    <i class="bi bi-info-circle-fill me-2"></i>{{ session('warning') }}
                    <button type="button" class="btn-close" data-bs-dismiss="alert" style="filter: invert(1) brightness(0.7);"></button>
                </div>
            @endif

            @yield('content')
        </main>
    </div>

    <script>
        function toggleSidebar() {
            document.getElementById('sidebar').classList.toggle('show');
            document.getElementById('sidebarOverlay').classList.toggle('show');
        }
    </script>
    @stack('scripts')
</body>
</html>

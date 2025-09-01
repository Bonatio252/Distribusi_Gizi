<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>{{ config('app.name', 'GiziTrack') }}</title>

    <!-- Bootstrap CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.10.0/font/bootstrap-icons.css" rel="stylesheet">

    <style>
        :root {
            --primary-gradient: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            --sidebar-width: 280px;
            --header-height: 70px;
        }

        body {
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            background-color: #f8f9fa;
        }

        .sidebar {
            min-height: 100vh;
            background: var(--primary-gradient);
            box-shadow: 2px 0 10px rgba(0,0,0,0.1);
            position: fixed;
            top: 0;
            left: 0;
            width: var(--sidebar-width);
            z-index: 1000;
            transition: all 0.3s ease;
            overflow-y: auto;
        }

        .sidebar-brand {
            padding: 25px 20px;
            border-bottom: 1px solid rgba(255,255,255,0.1);
        }

        .sidebar-brand h5 {
            color: white;
            font-weight: 700;
            font-size: 1.4rem;
            margin-bottom: 5px;
            display: flex;
            align-items: center;
        }

        .sidebar-brand .brand-icon {
            width: 40px;
            height: 40px;
            background: rgba(255,255,255,0.2);
            border-radius: 10px;
            display: flex;
            align-items: center;
            justify-content: center;
            margin-right: 12px;
            backdrop-filter: blur(10px);
        }

        .sidebar-brand small {
            color: rgba(255,255,255,0.8);
            font-size: 0.85rem;
            font-weight: 400;
        }

        .sidebar-nav {
            padding: 20px 0;
            padding-bottom: 100px;
            height: calc(100vh - 150px);
            position: relative;
        }

        /* Dynamic scroll behavior for submenu */
        .sidebar-nav:has(.collapse.show) {
            overflow-y: auto;
            scroll-behavior: smooth;
        }

        .sidebar-nav .collapse {
            transition: all 0.4s cubic-bezier(0.25, 0.46, 0.45, 0.94);
        }

        /* Alternative: Use transform for dynamic expansion */
        .sidebar-nav.expanded {
            transform: translateY(-20px);
            transition: transform 0.3s ease;
        }

        /* Section Headers */
        .nav-section-header {
            padding: 12px 25px 6px;
            font-size: 0.75rem;
            font-weight: 600;
            color: rgba(255,255,255,0.6);
            text-transform: uppercase;
            letter-spacing: 0.8px;
            margin-top: 8px;
            margin-bottom: 2px;
        }

        .nav-section-header:first-child {
            margin-top: 0;
        }

        .nav-section-header i {
            margin-right: 8px;
            width: 16px;
            text-align: center;
        }

        .sidebar .nav-link {
            color: rgba(255,255,255,0.85);
            padding: 12px 25px;
            border-radius: 12px;
            margin: 2px 15px;
            transition: all 0.3s ease;
            font-weight: 500;
            font-size: 0.95rem;
            display: flex;
            align-items: center;
            position: relative;
            overflow: hidden;
            min-height: 44px; /* Consistent height for all nav items */
        }

        .sidebar .nav-link::before {
            content: '';
            position: absolute;
            left: 0;
            top: 0;
            height: 100%;
            width: 0;
            background: rgba(255,255,255,0.1);
            transition: width 0.3s ease;
            z-index: -1;
        }

        .sidebar .nav-link:hover {
            color: white;
            background: rgba(255,255,255,0.15);
            transform: translateX(8px);
            box-shadow: 0 4px 15px rgba(0,0,0,0.2);
        }

        .sidebar .nav-link:hover::before {
            width: 100%;
        }

        .sidebar .nav-link.active {
            color: white;
            background: rgba(255,255,255,0.2);
            box-shadow: 0 4px 20px rgba(0,0,0,0.3);
            transform: translateX(5px);
        }

        .sidebar .nav-link i {
            width: 24px;
            text-align: center;
            margin-right: 15px;
            font-size: 1.1rem;
        }

        .sidebar .nav-link .nav-text {
            flex: 1;
        }

        .sidebar .nav-link .nav-arrow {
            margin-left: auto;
            transition: transform 0.3s ease;
        }

        .sidebar .nav-link[aria-expanded="true"] .nav-arrow {
            transform: rotate(180deg);
        }

        .sidebar .collapse .nav-link {
            padding-left: 50px;
            font-size: 0.9em;
            font-weight: 400;
            margin: 1px 15px;
            padding-top: 10px;
            padding-bottom: 10px;
            min-height: 40px; /* Slightly smaller height for submenu items */
        }

        .sidebar .collapse .nav-link i {
            width: 18px;
            font-size: 0.9rem;
            margin-right: 12px;
        }

        .sidebar-divider {
            border-color: rgba(255,255,255,0.2);
            margin: 20px 25px;
        }

        .logout-section {
            position: absolute;
            bottom: 15px;
            left: 0;
            right: 0;
            padding: 0 15px;
        }

        .logout-btn {
            background: rgba(220, 53, 69, 0.2);
            border: 1px solid rgba(220, 53, 69, 0.3);
            color: rgba(255,255,255,0.9);
            transition: all 0.3s ease;
        }

        .logout-btn:hover {
            background: rgba(220, 53, 69, 0.4);
            color: white;
            transform: translateX(5px);
        }

        /* Main Content */
        .main-wrapper {
            margin-left: var(--sidebar-width);
            min-height: 100vh;
            transition: margin-left 0.3s ease;
            width: calc(100% - var(--sidebar-width));
            display: flex;
            flex-direction: column;
        }

        .main-content {
            background-color: #f8f9fa;
            min-height: 100vh;
            padding: 0;
        }

        .main-header {
            background: white;
            border-bottom: 1px solid #e3e6f0;
            padding: 20px 30px;
            box-shadow: 0 2px 10px rgba(0,0,0,0.05);
            position: sticky;
            top: 0;
            z-index: 100;
        }

        .main-header h1 {
            color: #495057;
            font-weight: 600;
            font-size: 1.8rem;
            margin: 0;
        }

        .user-info {
            display: flex;
            align-items: center;
            gap: 10px;
        }

        .user-avatar {
            width: 40px;
            height: 40px;
            background: var(--primary-gradient);
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            color: white;
            font-weight: 600;
        }

        .user-details {
            display: flex;
            flex-direction: column;
            align-items: flex-end;
        }

        .user-name {
            font-weight: 600;
            color: #495057;
            margin: 0;
            font-size: 0.95rem;
        }

        .user-role {
            font-size: 0.8rem;
            color: #6c757d;
            margin: 0;
        }

        .content-wrapper {
            padding: 30px;
            flex: 1;
            overflow-x: auto;
        }

        /* Mobile Responsive */
        @media (max-width: 768px) {
            .sidebar {
                transform: translateX(-100%);
                width: 280px;
            }

            .sidebar.show {
                transform: translateX(0);
            }

            .main-wrapper {
                margin-left: 0;
                width: 100%;
            }

            .mobile-toggle {
                display: block !important;
            }

            .main-header {
                padding: 15px 20px;
            }

            .content-wrapper {
                padding: 20px 15px;
            }
        }

        .mobile-toggle {
            display: none;
            background: var(--primary-gradient);
            border: none;
            color: white;
            padding: 8px 12px;
            border-radius: 8px;
            font-size: 1.2rem;
            transition: all 0.3s ease;
        }

        .mobile-toggle:hover {
            transform: scale(1.05);
            box-shadow: 0 4px 15px rgba(0,0,0,0.2);
        }

        /* Animation untuk alerts */
        .alert {
            animation: slideDown 0.5s ease-out;
        }

        @keyframes slideDown {
            from {
                opacity: 0;
                transform: translateY(-20px);
            }
            to {
                opacity: 1;
                transform: translateY(0);
            }
        }

        /* Submenu indicator - Remove dots, use clean design */
        .has-submenu .nav-link .nav-arrow {
            margin-left: auto;
            transition: transform 0.3s ease;
            opacity: 0.7;
        }

        .has-submenu .nav-link[aria-expanded="true"] .nav-arrow {
            transform: rotate(180deg);
            opacity: 1;
        }

        .has-submenu .nav-link:hover .nav-arrow {
            opacity: 1;
        }

        /* Scrollbar styling */
        .sidebar::-webkit-scrollbar {
            width: 6px;
        }

        .sidebar::-webkit-scrollbar-track {
            background: rgba(255,255,255,0.1);
        }

        .sidebar::-webkit-scrollbar-thumb {
            background: rgba(255,255,255,0.3);
            border-radius: 3px;
        }

        .sidebar::-webkit-scrollbar-thumb:hover {
            background: rgba(255,255,255,0.5);
        }
    </style>
    @stack('styles')
</head>
<body>
    <!-- Mobile Overlay -->
    <div class="d-md-none position-fixed w-100 h-100 bg-dark opacity-50 d-none" id="sidebarOverlay" style="z-index: 999;"></div>

    <div class="d-flex min-vh-100">
        <!-- Sidebar -->
        <nav class="sidebar" id="sidebar">
            <div class="d-flex flex-column h-100">
                <!-- Brand Section -->
                <div class="sidebar-brand">
                    <div class="d-flex align-items-center">
                        <div class="brand-icon">
                            <i class="bi bi-heart-pulse-fill"></i>
                        </div>
                        <div>
                            <h5 class="mb-1">GiziTrack</h5>
                            <small>Manajemen Distribusi Makan Bergizi</small>
                        </div>
                    </div>
                </div>

                <!-- Navigation Menu -->
                <div class="sidebar-nav flex-grow-1">
                    <ul class="nav flex-column">
                        @auth
                            @if(Auth::user()->role === 'kurir')
                                <!-- Dashboard Kurir -->
                                <li class="nav-item">
                                    <a class="nav-link {{ request()->routeIs('kurir.dashboard') ? 'active' : '' }}"
                                       href="{{ route('kurir.dashboard') }}">
                                        <i class="bi bi-speedometer2"></i>
                                        <span class="nav-text">Dashboard Kurir</span>
                                    </a>
                                </li>

                                <!-- Menu Kurir Section -->
                                <div class="nav-section-header">
                                    <i class="bi bi-camera-fill"></i>
                                    Tugas Kurir
                                </div>

                                <li class="nav-item">
                                    <a class="nav-link {{ request()->routeIs('kurir.penerima-mbg.*') ? 'active' : '' }}"
                                       href="{{ route('kurir.penerima-mbg.index') }}">
                                        <i class="bi bi-camera2"></i>
                                        <span class="nav-text">Upload Foto Penerimaan</span>
                                    </a>
                                </li>

                                <li class="nav-item">
                                    <a class="nav-link {{ request()->routeIs('kurir.penerima-mbg.index') && request('status_foto') === 'belum' ? 'active' : '' }}"
                                       href="{{ route('kurir.penerima-mbg.index', ['status_foto' => 'belum']) }}">
                                        <i class="bi bi-exclamation-triangle-fill"></i>
                                        <span class="nav-text">Penerima Belum Foto</span>
                                    </a>
                                </li>
                            @else
                                <!-- Dashboard Admin -->
                                <li class="nav-item">
                                    <a class="nav-link {{ request()->routeIs('dashboard') ? 'active' : '' }}"
                                       href="{{ route('dashboard') }}">
                                        <i class="bi bi-speedometer2"></i>
                                        <span class="nav-text">Dashboard</span>
                                    </a>
                                </li>

                                <!-- Data MBG Section -->
                                <div class="nav-section-header">
                                    <i class="bi bi-database-fill-gear"></i>
                                    Data MBG
                                </div>

                                <li class="nav-item has-submenu {{ request()->is('sekolah/*') || request()->is('data3b/*') ? 'show' : '' }}">
                                    <a class="nav-link {{ request()->is('sekolah/*') || request()->is('data3b/*') ? 'active' : '' }}"
                                       href="#dataMbgSubmenu"
                                       data-bs-toggle="collapse"
                                       aria-expanded="{{ request()->is('sekolah/*') || request()->is('data3b/*') ? 'true' : 'false' }}">
                                        <i class="bi bi-people-fill"></i>
                                        <span class="nav-text">Data Penerima</span>
                                        <i class="bi bi-chevron-down nav-arrow"></i>
                                    </a>
                                    <div class="collapse {{ request()->is('sekolah/*') || request()->is('data3b/*') ? 'show' : '' }}" id="dataMbgSubmenu">
                                        <ul class="nav flex-column">
                                            <li class="nav-item">
                                                <a class="nav-link {{ request()->routeIs('sekolah.*') ? 'active' : '' }}"
                                                   href="{{ route('sekolah.index') }}">
                                                    <i class="bi bi-mortarboard-fill"></i>
                                                    <span class="nav-text">Data Sekolah</span>
                                                </a>
                                            </li>
                                            <li class="nav-item">
                                                <a class="nav-link {{ request()->routeIs('data3b.*') ? 'active' : '' }}"
                                                   href="{{ route('data3b.index') }}">
                                                    <i class="bi bi-person-hearts"></i>
                                                    <span class="nav-text">Data 3B</span>
                                                </a>
                                            </li>
                                        </ul>
                                    </div>
                                </li>

                                <!-- Pengelolaan Menu Section -->
                                <div class="nav-section-header">
                                    <i class="bi bi-card-list"></i>
                                    Pengelolaan Menu
                                </div>

                                <li class="nav-item">
                                    <a class="nav-link {{ request()->routeIs('daftar-menu.*') ? 'active' : '' }}"
                                       href="{{ route('daftar-menu.index') }}">
                                        <i class="bi bi-journal-text"></i>
                                        <span class="nav-text">Daftar Menu</span>
                                    </a>
                                </li>

                                <!-- Distribusi Section -->
                                <div class="nav-section-header">
                                    <i class="bi bi-truck"></i>
                                    Distribusi
                                </div>

                                <li class="nav-item">
                                    <a class="nav-link {{ request()->routeIs('distribusi.*') ? 'active' : '' }}"
                                       href="{{ route('distribusi.index') }}">
                                        <i class="bi bi-calendar-check-fill"></i>
                                        <span class="nav-text">Penjadwalan Distribusi</span>
                                    </a>
                                </li>

                                <li class="nav-item">
                                    <a class="nav-link {{ request()->routeIs('penerima-mbg.*') ? 'active' : '' }}"
                                       href="{{ route('penerima-mbg.index') }}">
                                        <i class="bi bi-person-check-fill"></i>
                                        <span class="nav-text">Penerima MBG</span>
                                    </a>
                                </li>

                                <!-- Laporan Section -->
                                <div class="nav-section-header">
                                    <i class="bi bi-bar-chart-fill"></i>
                                    Laporan
                                </div>

                                <li class="nav-item">
                                    <a class="nav-link {{ request()->routeIs('laporan.index') ? 'active' : '' }}"
                                       href="{{ route('laporan.index') }}">
                                        <i class="bi bi-file-earmark-bar-graph-fill"></i>
                                        <span class="nav-text">Laporan Sistem</span>
                                    </a>
                                </li>

                                <!-- Sistem Section -->
                                <div class="nav-section-header">
                                    <i class="bi bi-gear-fill"></i>
                                    Sistem
                                </div>

                                <li class="nav-item">
                                    <a class="nav-link {{ request()->routeIs('users.*') ? 'active' : '' }}"
                                       href="{{ route('users.index') }}">
                                        <i class="bi bi-people-fill"></i>
                                        <span class="nav-text">Manajemen User</span>
                                    </a>
                                </li>
                            @endif
                        @endauth
                    </ul>
                </div>

                <!-- Logout Section -->
                <div class="logout-section">
                    <hr class="sidebar-divider">
                    <form action="{{ route('logout') }}" method="POST" class="d-inline w-100">
                        @csrf
                        <button type="submit" class="nav-link logout-btn border-0 w-100 text-start"
                                onclick="return confirm('Yakin ingin logout?')">
                            <i class="bi bi-box-arrow-right"></i>
                            <span class="nav-text">Logout</span>
                        </button>
                    </form>
                </div>
            </div>
        </nav>

        <!-- Main Content Wrapper -->
        <div class="main-wrapper flex-grow-1">
            <!-- Top Header -->
            <header class="main-header">
                <div class="d-flex justify-content-between align-items-center">
                    <div class="d-flex align-items-center">
                        <button class="mobile-toggle me-3" id="sidebarToggle">
                            <i class="bi bi-list"></i>
                        </button>
                        <h1>@yield('page-title', 'Dashboard')</h1>
                    </div>
                    
                    @auth
                    <div class="user-info">
                        <div class="user-avatar">
                            {{ substr(Auth::user()->name ?? 'U', 0, 1) }}
                        </div>
                        <div class="user-details">
                            <div class="user-name">{{ Auth::user()->name ?? 'User' }}</div>
                            <div class="user-role">{{ Auth::user()->role === 'kurir' ? 'Kurir' : 'Administrator' }}</div>
                        </div>
                    </div>
                    @else
                    <div class="user-info">
                        <div class="user-avatar">G</div>
                        <div class="user-details">
                            <div class="user-name">Guest</div>
                            <div class="user-role">Visitor</div>
                        </div>
                    </div>
                    @endauth
                </div>
            </header>

            <!-- Page Content -->
            <main class="content-wrapper">
                @yield('content')
            </main>
        </div>
    </div>

    <!-- Bootstrap JS -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>

    <!-- Custom Scripts -->
    <script>
        document.addEventListener('DOMContentLoaded', function () {
            // Mobile sidebar toggle
            const sidebarToggle = document.getElementById('sidebarToggle');
            const sidebar = document.getElementById('sidebar');
            const overlay = document.getElementById('sidebarOverlay');

            if (sidebarToggle) {
                sidebarToggle.addEventListener('click', function() {
                    sidebar.classList.toggle('show');
                    overlay.classList.toggle('d-none');
                });
            }

            // Close sidebar when clicking overlay
            if (overlay) {
                overlay.addEventListener('click', function() {
                    sidebar.classList.remove('show');
                    overlay.classList.add('d-none');
                });
            }

            // Auto dismiss alerts with animation
            const alerts = document.querySelectorAll('.alert-dismissible');
            alerts.forEach(function (alert) {
                setTimeout(function () {
                    alert.style.transition = 'all 0.3s ease-out';
                    alert.style.opacity = '0';
                    alert.style.transform = 'translateY(-20px)';
                    
                    setTimeout(function() {
                        const bsAlert = new bootstrap.Alert(alert);
                        bsAlert.close();
                    }, 300);
                }, 5000);
            });

            // Smooth scrolling for anchor links
            document.querySelectorAll('a[href^="#"]').forEach(anchor => {
                anchor.addEventListener('click', function (e) {
                    const target = document.querySelector(this.getAttribute('href'));
                    if (target) {
                        e.preventDefault();
                        target.scrollIntoView({
                            behavior: 'smooth',
                            block: 'start'
                        });
                    }
                });
            });

            // Add loading state to forms
            document.querySelectorAll('form').forEach(form => {
                form.addEventListener('submit', function() {
                    const submitBtn = form.querySelector('button[type="submit"]');
                    if (submitBtn && !submitBtn.disabled) {
                        const originalText = submitBtn.innerHTML;
                        submitBtn.disabled = true;
                        submitBtn.innerHTML = '<i class="bi bi-hourglass-split me-2"></i>Memproses...';
                        
                        // Reset after 10 seconds as fallback
                        setTimeout(() => {
                            submitBtn.disabled = false;
                            submitBtn.innerHTML = originalText;
                        }, 10000);
                    }
                });
            });

            // Enhanced hover effects for nav links
            document.querySelectorAll('.sidebar .nav-link').forEach(link => {
                link.addEventListener('mouseenter', function() {
                    this.style.transform = 'translateX(8px) scale(1.02)';
                });
                
                link.addEventListener('mouseleave', function() {
                    if (!this.classList.contains('active')) {
                        this.style.transform = 'translateX(0) scale(1)';
                    }
                });
            });

            // Dynamic scroll handling for submenu expansion
            const collapseElements = document.querySelectorAll('.collapse');
            const sidebarNav = document.querySelector('.sidebar-nav');

            collapseElements.forEach(collapse => {
                collapse.addEventListener('show.bs.collapse', function() {
                    // Enable smooth scrolling when submenu opens
                    sidebarNav.style.overflowY = 'auto';
                    sidebarNav.style.scrollBehavior = 'smooth';
                    
                    // Auto-scroll to show the opening submenu
                    setTimeout(() => {
                        const expandingMenu = this.previousElementSibling;
                        if (expandingMenu) {
                            expandingMenu.scrollIntoView({ 
                                behavior: 'smooth', 
                                block: 'center' 
                            });
                        }
                    }, 100);
                });
                
                collapse.addEventListener('hide.bs.collapse', function() {
                    // Check if any collapse is still open
                    const openCollapses = document.querySelectorAll('.collapse.show');
                    if (openCollapses.length <= 1) {
                        // Remove scroll if no submenu is open
                        setTimeout(() => {
                            sidebarNav.style.overflowY = 'visible';
                        }, 300);
                    }
                });
            });
        });

        // Add ripple effect to buttons
        function createRipple(event) {
            const button = event.currentTarget;
            const circle = document.createElement("span");
            const diameter = Math.max(button.clientWidth, button.clientHeight);
            const radius = diameter / 2;
            
            circle.style.width = circle.style.height = `${diameter}px`;
            circle.style.left = `${event.clientX - button.offsetLeft - radius}px`;
            circle.style.top = `${event.clientY - button.offsetTop - radius}px`;
            circle.classList.add("ripple");
            
            const ripple = button.getElementsByClassName("ripple")[0];
            if (ripple) {
                ripple.remove();
            }
            
            button.appendChild(circle);
        }

        // Apply ripple effect to buttons
        document.querySelectorAll('.btn, .nav-link').forEach(button => {
            button.addEventListener('click', createRipple);
        });

        // CSS for ripple effect
        const style = document.createElement('style');
        style.textContent = `
            .ripple {
                position: absolute;
                border-radius: 50%;
                transform: scale(0);
                animation: ripple 600ms linear;
                background-color: rgba(255, 255, 255, 0.7);
            }
            
            @keyframes ripple {
                to {
                    transform: scale(4);
                    opacity: 0;
                }
            }
        `;
        document.head.appendChild(style);
    </script>

    @stack('scripts')
</body>
</html>
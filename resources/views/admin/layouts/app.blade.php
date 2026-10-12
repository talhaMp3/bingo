<!doctype html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">

    <!-- CSRF Token -->
    <meta name="csrf-token" content="{{ csrf_token() }}">

    <title>@yield('title', config('app.name', 'Laravel'))</title>

    <!-- Fonts -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700&display=swap" rel="stylesheet">
<script src="https://cdnjs.cloudflare.com/ajax/libs/jquery/3.7.1/jquery.min.js" integrity="sha512-v2CJ7UaYy4JwqLDIrZUI/4hqeoQieOmAZNXBeQyjo21dadnwR+8ZaIJVT8EE2iyI61OV8e6M8PP2/4hpQINQ/g==" crossorigin="anonymous" referrerpolicy="no-referrer"></script>
    <!-- Bootstrap -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-sRIl4kxILFvY47J16cr9ZwB07vP4J8+LH7qKQnuqkuIAvNWLzeN8tE5YBujZqJLB" crossorigin="anonymous">

    <!-- Bootstrap Icons -->
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">

    <style>
        :root {
            --sidebar-width: 260px;
            --topbar-height: 64px;
            --primary-color: #2563eb;
            --primary-hover: #1d4ed8;
            --text-primary: #0f172a;
            --text-secondary: #64748b;
            --border-color: #e2e8f0;
            --bg-primary: #ffffff;
            --bg-secondary: #f8fafc;
            --sidebar-bg: #0f172a;
            --sidebar-text: #cbd5e1;
            --sidebar-active: #1e293b;
        }

        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        body {
            font-family: 'Inter', -apple-system, BlinkMacSystemFont, 'Segoe UI', sans-serif;
            background-color: var(--bg-secondary);
            color: var(--text-primary);
            font-size: 14px;
            line-height: 1.6;
        }

        /* Sidebar Styles */
        .sidebar {
            position: fixed;
            top: 0;
            left: 0;
            width: var(--sidebar-width);
            height: 100vh;
            background: var(--sidebar-bg);
            border-right: 1px solid rgba(255, 255, 255, 0.1);
            z-index: 1000;
            display: flex;
            flex-direction: column;
            transition: transform 0.3s ease;
        }

        .sidebar-header {
            padding: 1.25rem 1.5rem;
            border-bottom: 1px solid rgba(255, 255, 255, 0.1);
        }

        .sidebar-brand {
            font-size: 1.25rem;
            font-weight: 700;
            color: #ffffff;
            text-decoration: none;
            letter-spacing: -0.02em;
        }

        .sidebar-nav {
            flex: 1;
            overflow-y: auto;
            padding: 1.5rem 1rem;
        }

        .sidebar-nav::-webkit-scrollbar {
            width: 4px;
        }

        .sidebar-nav::-webkit-scrollbar-thumb {
            background: rgba(255, 255, 255, 0.2);
            border-radius: 4px;
        }

        .nav-section {
            margin-bottom: 1.5rem;
        }

        .nav-section-title {
            font-size: 0.75rem;
            font-weight: 600;
            text-transform: uppercase;
            letter-spacing: 0.05em;
            color: var(--sidebar-text);
            padding: 0 0.75rem;
            margin-bottom: 0.5rem;
            opacity: 0.6;
        }

        .nav-link {
            display: flex;
            align-items: center;
            padding: 0.625rem 0.75rem;
            margin-bottom: 0.25rem;
            color: var(--sidebar-text);
            text-decoration: none;
            border-radius: 0.5rem;
            font-weight: 500;
            transition: all 0.2s ease;
            position: relative;
        }

        .nav-link i {
            font-size: 1.125rem;
            width: 1.5rem;
            margin-right: 0.75rem;
            opacity: 0.8;
        }

        .nav-link:hover {
            background: var(--sidebar-active);
            color: #ffffff;
        }

        .nav-link:hover i {
            opacity: 1;
        }

        .nav-link.active {
            background: var(--primary-color);
            color: #ffffff;
        }

        .nav-link.active i {
            opacity: 1;
        }

        /* User Profile in Sidebar */
        .sidebar-footer {
            padding: 1rem;
            border-top: 1px solid rgba(255, 255, 255, 0.1);
        }

        .user-profile {
            display: flex;
            align-items: center;
            padding: 0.75rem;
            border-radius: 0.5rem;
            cursor: pointer;
            transition: background 0.2s ease;
        }

        .user-profile:hover {
            background: var(--sidebar-active);
        }

        .user-avatar {
            width: 36px;
            height: 36px;
            border-radius: 0.5rem;
            background: linear-gradient(135deg, var(--primary-color), #7c3aed);
            display: flex;
            align-items: center;
            justify-content: center;
            color: #ffffff;
            font-weight: 600;
            font-size: 0.875rem;
            margin-right: 0.75rem;
            flex-shrink: 0;
        }

        .user-info {
            flex: 1;
            min-width: 0;
        }

        .user-name {
            font-weight: 600;
            color: #ffffff;
            font-size: 0.875rem;
            white-space: nowrap;
            overflow: hidden;
            text-overflow: ellipsis;
        }

        .user-email {
            font-size: 0.75rem;
            color: var(--sidebar-text);
            white-space: nowrap;
            overflow: hidden;
            text-overflow: ellipsis;
        }

        /* Main Content Area */
        .main-wrapper {
            margin-left: var(--sidebar-width);
            min-height: 100vh;
            display: flex;
            flex-direction: column;
        }

        /* Top Navbar */
        .topbar {
            height: var(--topbar-height);
            background: var(--bg-primary);
            border-bottom: 1px solid var(--border-color);
            display: flex;
            align-items: center;
            padding: 0 2rem;
            position: sticky;
            top: 0;
            z-index: 900;
        }

        .topbar-left {
            flex: 1;
            display: flex;
            align-items: center;
            gap: 1rem;
        }

        .page-title {
            font-size: 1.5rem;
            font-weight: 700;
            color: var(--text-primary);
            letter-spacing: -0.02em;
        }

        .mobile-menu-btn {
            display: none;
            background: none;
            border: none;
            font-size: 1.5rem;
            color: var(--text-primary);
            cursor: pointer;
            padding: 0.5rem;
            margin-right: 0.5rem;
        }

        .topbar-right {
            display: flex;
            align-items: center;
            gap: 1rem;
        }

        .btn-auth {
            padding: 0.5rem 1.25rem;
            border-radius: 0.5rem;
            font-weight: 500;
            font-size: 0.875rem;
            text-decoration: none;
            transition: all 0.2s ease;
            border: none;
        }

        .btn-login {
            background: transparent;
            color: var(--text-secondary);
            border: 1px solid var(--border-color);
        }

        .btn-login:hover {
            background: var(--bg-secondary);
            color: var(--text-primary);
        }

        .btn-register {
            background: var(--primary-color);
            color: #ffffff;
        }

        .btn-register:hover {
            background: var(--primary-hover);
        }

        /* Main Content */
        .content {
            flex: 1;
            padding: 2rem;
        }

        /* Footer */
        .footer {
            background: var(--bg-primary);
            border-top: 1px solid var(--border-color);
            padding: 1.25rem 2rem;
            font-size: 0.875rem;
            color: var(--text-secondary);
        }

        /* Sidebar Backdrop for Mobile */
        .sidebar-backdrop {
            position: fixed;
            inset: 0;
            background: rgba(0, 0, 0, 0.5);
            z-index: 999;
            display: none;
            opacity: 0;
            transition: opacity 0.3s ease;
        }

        .sidebar-backdrop.show {
            display: block;
            opacity: 1;
        }

        /* Responsive Design */
        @media (max-width: 991.98px) {
            .sidebar {
                transform: translateX(-100%);
            }

            .sidebar.show {
                transform: translateX(0);
            }

            .main-wrapper {
                margin-left: 0;
            }

            .mobile-menu-btn {
                display: block;
            }

            .topbar {
                padding: 0 1rem;
            }

            .content {
                padding: 1.5rem 1rem;
            }

            .footer {
                padding: 1rem;
            }
        }

        /* Dropdown Menu Styling */
        .dropdown-menu {
            border: 1px solid var(--border-color);
            box-shadow: 0 4px 6px -1px rgba(0, 0, 0, 0.1), 0 2px 4px -1px rgba(0, 0, 0, 0.06);
            border-radius: 0.5rem;
            padding: 0.5rem;
            min-width: 200px;
        }

        .dropdown-item {
            padding: 0.625rem 0.75rem;
            border-radius: 0.375rem;
            font-size: 0.875rem;
            transition: background 0.2s ease;
        }

        .dropdown-item:hover {
            background: var(--bg-secondary);
        }

        .dropdown-divider {
            margin: 0.5rem 0;
            border-color: var(--border-color);
        }
    </style>

    @stack('styles')
</head>
<body>
<div id="app">

    <!-- Sidebar Backdrop -->
    <div id="sidebarBackdrop" class="sidebar-backdrop"></div>

    <!-- Sidebar -->
  <nav id="sidebar" class="sidebar">
    <div class="sidebar-header">
        <a href="{{ route('admin.home') }}" class="sidebar-brand">
            {{ config('app.name', 'Laravel') }}
        </a>
    </div>

    <div class="sidebar-nav">
        {{-- MAIN --}}
        <div class="nav-section">
            <div class="nav-section-title">Main</div>

            <a href="{{ route('admin.home') }}"
               class="nav-link {{ request()->routeIs('admin.home') ? 'active' : '' }}">
                <i class="bi bi-speedometer2"></i>
                <span>Dashboard</span>
            </a>

            <a href="{{ route('admin.orders.index') }}"
               class="nav-link {{ request()->routeIs('admin.orders.*') ? 'active' : '' }}">
                <i class="bi bi-box-seam"></i>
                <span>Orders</span>
            </a>

            <a href="{{ route('admin.customers.index') }}"
               class="nav-link {{ request()->routeIs('admin.customers.*') ? 'active' : '' }}">
                <i class="bi bi-people"></i>
                <span>Customers</span>
            </a>
            <a href="{{ route('admin.contact.index') }}"
               class="nav-link {{ request()->routeIs('admin.contact.index.*') ? 'active' : '' }}">
                <i class="bi bi-people"></i>
                <span>Contact Message</span>
            </a>
        </div>

        {{-- CATALOG --}}
        <div class="nav-section">
            <div class="nav-section-title">Catalog</div>

            <a href="{{ route('admin.products.index') }}"
               class="nav-link {{ request()->routeIs('admin.products.*') ? 'active' : '' }}">
                <i class="bi bi-bag"></i>
                <span>Products</span>
            </a>

            <a href="{{ route('admin.categories.index') }}"
               class="nav-link {{ request()->routeIs('admin.categories.*') ? 'active' : '' }}">
                <i class="bi bi-tags"></i>
                <span>Categories</span>
            </a>

            <a href="{{ route('admin.brand-logos.index') }}"
               class="nav-link {{ request()->routeIs('admin.brand-logos.*') ? 'active' : '' }}">
                <i class="bi bi-grid-3x3-gap"></i>
                <span>Brand Logos</span>
            </a>
        </div>

        {{-- WEBSITE CONTENT --}}
        <div class="nav-section">
            <div class="nav-section-title">Website</div>

            <a href="{{ route('admin.landing-page.index') }}"
               class="nav-link {{ request()->routeIs('admin.landing-page.*') ? 'active' : '' }}">
                <i class="bi bi-window-stack"></i>
                <span>Landing Page</span>
            </a>
            <a href="{{ route('admin.feature-section.index') }}"
               class="nav-link {{ request()->routeIs('admin.feature-section.*') ? 'active' : '' }}">
                <i class="bi bi-window-stack"></i>
                <span>Feature Section</span>
            </a>

            <a href="{{ route('admin.hero-section.index') }}"
               class="nav-link {{ request()->routeIs('admin.hero-section.*') ? 'active' : '' }}">
                <i class="bi bi-layout-text-window-reverse"></i>
                <span>Hero Section</span>
            </a>

            <a href="{{ route('admin.hero-banners.index') }}"
               class="nav-link {{ request()->routeIs('admin.hero-banners.*') ? 'active' : '' }}">
                <i class="bi bi-image"></i>
                <span>Hero Banners</span>
            </a>
            <a href="{{ route('admin.text-sliders.index') }}"
               class="nav-link {{ request()->routeIs('admin.text-sliders.*') ? 'active' : '' }}">
                <i class="bi bi-text-paragraph"></i>
                <span>Text Sliders</span>
            </a>
               <a href="{{ route('admin.blogs.index') }}"
               class="nav-link {{ request()->routeIs('admin.blogs.*') ? 'active' : '' }}">
                <i class="bi bi-layout-text-window-reverse"></i>
                <span>blogs</span>
            </a>

        </div>

        {{-- OPERATIONS --}}
        <div class="nav-section">
            <div class="nav-section-title">Operations</div>

            <a href="{{ route('admin.order-tracking.index') }}"
               class="nav-link {{ request()->routeIs('admin.order-tracking.*') ? 'active' : '' }}">
                <i class="bi bi-truck"></i>
                <span>Order Tracking</span>
            </a>
        </div>

        {{-- SETTINGS (kept as-is, just wired to a placeholder group) --}}
        <div class="nav-section">
            <div class="nav-section-title">Settings</div>
            <a href="#"
               class="nav-link {{ request()->routeIs('settings.*') ? 'active' : '' }}">
                <i class="bi bi-gear"></i>
                <span>Settings</span>
            </a>
        </div>
    </div>

    @auth
        <div class="sidebar-footer">
            <div class="dropdown dropup">
                <div class="user-profile" data-bs-toggle="dropdown" aria-expanded="false">
                    <div class="user-avatar">
                        {{ strtoupper(substr(Auth::user()->name, 0, 1)) }}
                    </div>
                    <div class="user-info">
                        <div class="user-name">{{ Auth::user()->name }}</div>
                        <div class="user-email">{{ Auth::user()->email }}</div>
                    </div>
                </div>
                <ul class="dropdown-menu">
                    <li>
                        <a class="dropdown-item" href="#">
                            <i class="bi bi-person me-2"></i> Profile
                        </a>
                    </li>
                    <li><hr class="dropdown-divider"></li>
                    <li>
                        <a class="dropdown-item" href="{{ route('logout') }}"
                           onclick="event.preventDefault();document.getElementById('logout-form').submit();">
                            <i class="bi bi-box-arrow-right me-2"></i> Logout
                        </a>
                    </li>
                </ul>
            </div>

            <form id="logout-form" action="{{ route('logout') }}" method="POST" class="d-none">
                @csrf
            </form>
        </div>
    @endauth
</nav>


    <!-- Main Content Wrapper -->
    <div class="main-wrapper">
        <!-- Top Navbar -->
        <nav class="topbar">
            <div class="topbar-left">
                <button class="mobile-menu-btn" id="sidebarToggle" type="button">
                    <i class="bi bi-list"></i>
                </button>
                <h1 class="page-title">@yield('page_title', 'Dashboard')</h1>
            </div>

            <div class="topbar-right">
                @guest
                    @if (Route::has('login'))
                        <a class="btn-auth btn-login" href="{{ route('login') }}">Login</a>
                    @endif
                    @if (Route::has('register'))
                        <a class="btn-auth btn-register" href="{{ route('register') }}">Register</a>
                    @endif
                @endguest
            </div>
        </nav>

        <!-- Page Content -->
        <main class="content">
            @yield('content')
        </main>

        <!-- Footer -->
        <footer class="footer">
            &copy; {{ date('Y') }} {{ config('app.name', 'Laravel') }}. All rights reserved.
        </footer>
    </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/js/bootstrap.bundle.min.js" integrity="sha384-FKyoEForCGlyvwx9Hj09JcYn3nv7wiPVlz7YYwJrWVcXK/BmnVDxM+D2scQbITxI" crossorigin="anonymous"></script>

<script>
    (function () {
        const sidebar = document.getElementById('sidebar');
        const sidebarToggle = document.getElementById('sidebarToggle');
        const backdrop = document.getElementById('sidebarBackdrop');

        if (sidebarToggle && sidebar && backdrop) {
            sidebarToggle.addEventListener('click', function () {
                sidebar.classList.toggle('show');
                backdrop.classList.toggle('show');
            });

            backdrop.addEventListener('click', function () {
                sidebar.classList.remove('show');
                backdrop.classList.remove('show');
            });

            // Close sidebar on escape key
            document.addEventListener('keydown', function(e) {
                if (e.key === 'Escape' && sidebar.classList.contains('show')) {
                    sidebar.classList.remove('show');
                    backdrop.classList.remove('show');
                }
            });
        }
    })();
</script>

@stack('scripts')
</body>
</html>
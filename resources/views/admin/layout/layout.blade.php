<!DOCTYPE html>
<html lang="ar" dir="rtl">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'لوحة التحكم - UrbanFit')</title>

    <!-- Google Fonts -->
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700;800&display=swap" rel="stylesheet">

    <!-- Font Awesome -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">

    <!-- Chart.js -->
    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>

    <!-- AOS -->
    <link href="https://unpkg.com/aos@2.3.1/dist/aos.css" rel="stylesheet">
    <link rel="stylesheet" href="{{ asset('admin/layout.css') }}">
    <link rel="stylesheet" href="{{ asset('admin/dasborad.css') }}">

    <style>
        .sidebar-logout {
            display: flex;
            align-items: center;
            width: 100%;
            gap: 15px;
            padding: 14px 18px;
            border-radius: 14px;
            border: none;
            background: transparent;
            color: rgba(255,255,255,0.6);
            font-weight: 500;
            font-size: 1rem;
            font-family: inherit;
            cursor: pointer;
            transition: 0.3s;
        }

        .sidebar-logout:hover {
            background: rgba(245,87,108,0.15);
            color: #f5576c;
        }

        .sidebar-logout i {
            width: 22px;
            font-size: 1.1rem;
        }
    </style>
</head>
<body>

    <div class="admin-wrapper">

        <!-- ===== SIDEBAR ===== -->
        <aside class="sidebar" id="sidebar">
            <div class="sidebar-brand">👟 Urban<span>Fit</span></div>
            <ul class="sidebar-menu">
                <li><a href="{{ route('admin.dashboard') }}" class="{{ request()->routeIs('admin.dashboard') ? 'active' : '' }}">
                    <i class="fas fa-chart-pie"></i> لوحة التحكم
                </a></li>
                <li><a href="{{ route('products.index') }}" class="{{ request()->routeIs('products.index') || request()->routeIs('admin.product.*') ? 'active' : '' }}">
                    <i class="fas fa-product"></i> المنتجات
                </a></li>
                <li><a href="{{ route('categories.index') }}" class="{{ request()->routeIs('categories.*') ? 'active' : '' }}">
                    <i class="fas fa-tags"></i> التصنيفات
                </a></li>
                <li><a href="{{ route('AdminOrders.index') }}" class="{{ request()->routeIs('AdminOrders.*') ? 'active' : '' }}">
                    <i class="fas fa-shopping-cart"></i> الطلبات
                </a></li>
                <li><a href="{{ route('customers.index') }}" class="{{ request()->routeIs('customers.*') ? 'active' : '' }}">
                    <i class="fas fa-users"></i> العملاء
                </a></li>
                <li><a href="{{ route('coupons.index') }}" class="{{ request()->routeIs('coupons.*') ? 'active' : '' }}">
                    <i class="fas fa-ticket"></i> الكوبونات
                </a></li>
                <li>
                    <form action="{{ route('logout') }}" method="POST">
                        @csrf
                        <button type="submit" class="sidebar-logout">
                            <i class="fas fa-sign-out-alt"></i> تسجيل الخروج
                        </button>
                    </form>
                </li>
            </ul>
        </aside>

        <!-- ===== MAIN CONTENT ===== -->
        <main class="main-content">

            <!-- ===== TOP BAR ===== -->
            <div class="topbar">
                <div>
                    <button class="sidebar-toggle" id="sidebarToggle">
                        <i class="fas fa-bars"></i>
                    </button>
                    <h1>@yield('page-title', 'لوحة التحكم')</h1>
                </div>
                <div class="topbar-right">
                    <div class="notification">
                        <i class="fas fa-bell"></i>
                        <span class="dot"></span>
                    </div>
                    <div class="admin-avatar">A</div>
                </div>
            </div>

            <!-- ===== CONTENT ===== -->
            @yield('content')

        </main>

    </div>

    <!-- ===== SCRIPTS ===== -->
    <script src="https://unpkg.com/aos@2.3.1/dist/aos.js"></script>
    <script>
        AOS.init({ duration: 800, once: true });

        // Sidebar Toggle
        document.getElementById('sidebarToggle').addEventListener('click', function() {
            document.getElementById('sidebar').classList.toggle('open');
        });

        // Close sidebar on click outside (mobile)
        document.addEventListener('click', function(e) {
            const sidebar = document.getElementById('sidebar');
            const toggle = document.getElementById('sidebarToggle');
            if (window.innerWidth <= 992) {
                if (!sidebar.contains(e.target) && !toggle.contains(e.target)) {
                    sidebar.classList.remove('open');
                }
            }
        });
    </script>

    @stack('scripts')

</body>
</html>
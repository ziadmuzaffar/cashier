<!DOCTYPE html>
<html lang="ar" dir="rtl">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'لوحة التحكم | نظام الكاشير الذكي')</title>

    <!-- Google Fonts: Cairo -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Cairo:wght@300;400;500;600;700;800;900&display=swap" rel="stylesheet">

    <!-- Bootstrap 5 RTL -->
    <link rel="stylesheet" href="{{ asset('assets/admin/css/bootstrap.rtl.min.css') }}">

    <!-- FontAwesome 6 -->
    <link rel="stylesheet" href="{{ asset('assets/admin/css/all.min.css') }}">


    <style>
        :root {
            --primary-color: #4f46e5;
            --primary-hover: #4338ca;
            --secondary-color: #0ea5e9;
            --bg-light: #f8fafc;
            --bg-sidebar: #ffffff;
            --text-main: #0f172a;
            --text-muted: #64748b;
            --border-color: #e2e8f0;
            --card-bg: #ffffff;
            --shadow-sm: 0 1px 2px 0 rgba(0, 0, 0, 0.05);
            --shadow-md: 0 4px 6px -1px rgba(0, 0, 0, 0.1), 0 2px 4px -2px rgba(0, 0, 0, 0.1);
            --shadow-lg: 0 10px 15px -3px rgba(0, 0, 0, 0.1), 0 4px 6px -4px rgba(0, 0, 0, 0.1);
            --transition-speed: 0.3s;
        }

        /* Dark Mode Theme */
        body.dark-mode {
            --bg-light: #0f172a;
            --bg-sidebar: #1e293b;
            --text-main: #f8fafc;
            --text-muted: #94a3b8;
            --border-color: #334155;
            --card-bg: #1e293b;
            --shadow-sm: 0 1px 2px 0 rgba(0, 0, 0, 0.5);
            --shadow-md: 0 4px 6px -1px rgba(0, 0, 0, 0.3), 0 2px 4px -2px rgba(0, 0, 0, 0.3);
            --shadow-lg: 0 10px 15px -3px rgba(0, 0, 0, 0.4), 0 4px 6px -4px rgba(0, 0, 0, 0.4);
        }

        html,
        body {
            max-width: 100%;
            overflow-x: hidden;
        }

        body {
            font-family: 'Cairo', sans-serif;
            background-color: var(--bg-light);
            color: var(--text-main);
            transition: background-color var(--transition-speed) ease, color var(--transition-speed) ease;
        }

        /* Custom Scrollbar */
        ::-webkit-scrollbar {
            width: 6px;
            height: 6px;
        }

        ::-webkit-scrollbar-track {
            background: transparent;
        }

        ::-webkit-scrollbar-thumb {
            background: var(--text-muted);
            border-radius: 10px;
            opacity: 0.5;
        }

        ::-webkit-scrollbar-thumb:hover {
            background: var(--primary-color);
        }

        /* Layout Structure */
        #wrapper {
            display: flex;
            width: 100%;
            min-height: 100vh;
            overflow-x: hidden;
        }

        /* Sidebar Styling */
        #sidebar-wrapper {
            min-width: 260px;
            max-width: 260px;
            background-color: var(--bg-sidebar);
            border-left: 1px solid var(--border-color);
            transition: all var(--transition-speed) ease;
            z-index: 1000;
            display: flex;
            flex-direction: column;
            box-shadow: var(--shadow-sm);
        }

        #sidebar-wrapper .sidebar-heading {
            padding: 1.5rem 1.25rem;
            border-bottom: 1px solid var(--border-color);
            font-weight: 800;
            font-size: 1.25rem;
            color: var(--primary-color);
            display: flex;
            align-items: center;
            gap: 10px;
        }

        #sidebar-wrapper .list-group {
            width: 100%;
            padding: 1rem 0;
            flex-grow: 1;
            overflow-y: auto;
        }

        #sidebar-wrapper .list-group-item {
            border: none;
            padding: 0.75rem 1.5rem;
            background-color: transparent;
            color: var(--text-main);
            display: flex;
            align-items: center;
            gap: 12px;
            font-weight: 500;
            transition: all 0.2s ease;
            border-radius: 8px;
            margin: 0.2rem 0.75rem;
            text-decoration: none;
        }

        #sidebar-wrapper .list-group-item i {
            font-size: 1.1rem;
            color: var(--text-muted);
            transition: color 0.2s ease;
            width: 24px;
            text-align: center;
        }

        #sidebar-wrapper .list-group-item:hover {
            background-color: rgba(79, 70, 229, 0.08);
            color: var(--primary-color);
        }

        #sidebar-wrapper .list-group-item:hover i {
            color: var(--primary-color);
            transform: scale(1.1);
        }

        #sidebar-wrapper .list-group-item.active {
            background-color: var(--primary-color);
            color: #ffffff;
            font-weight: 600;
        }

        #sidebar-wrapper .list-group-item.active i {
            color: #ffffff;
        }

        /* Sidebar Footer / User Profile */
        .sidebar-footer {
            padding: 1rem;
            border-top: 1px solid var(--border-color);
            background-color: rgba(0, 0, 0, 0.02);
        }

        body.dark-mode .sidebar-footer {
            background-color: rgba(255, 255, 255, 0.01);
        }

        /* Main Content Wrapper */
        #page-content-wrapper {
            flex-grow: 1;
            display: flex;
            flex-direction: column;
            min-width: 0;
        }

        /* Top Navbar */
        .navbar {
            background-color: var(--bg-sidebar);
            border-bottom: 1px solid var(--border-color);
            padding: 0.85rem 1.5rem;
            box-shadow: var(--shadow-sm);
        }

        .navbar-search {
            position: relative;
            max-width: 320px;
            width: 100%;
        }

        .navbar-search input {
            border: 1px solid var(--border-color);
            background-color: var(--bg-light);
            color: var(--text-main);
            border-radius: 30px;
            padding: 0.5rem 1rem 0.5rem 2.5rem;
            font-size: 0.9rem;
            width: 100%;
            transition: all var(--transition-speed);
        }

        .navbar-search input:focus {
            outline: none;
            border-color: var(--primary-color);
            box-shadow: 0 0 0 3px rgba(79, 70, 229, 0.15);
        }

        .navbar-search i {
            position: absolute;
            left: 15px;
            top: 50%;
            transform: translateY(-50%);
            color: var(--text-muted);
        }

        /* Theme Toggle Button */
        .btn-theme-toggle,
        .btn-action-nav {
            width: 40px;
            height: 40px;
            border-radius: 50%;
            border: 1px solid var(--border-color);
            background-color: var(--bg-sidebar);
            color: var(--text-main);
            display: flex;
            align-items: center;
            justify-content: center;
            cursor: pointer;
            transition: all 0.2s ease;
            position: relative;
        }

        .btn-theme-toggle:hover,
        .btn-action-nav:hover {
            background-color: var(--bg-light);
            color: var(--primary-color);
            border-color: var(--primary-color);
        }

        .btn-action-nav .badge-notify {
            position: absolute;
            top: -2px;
            right: -2px;
            width: 8px;
            height: 8px;
            border-radius: 50%;
            background-color: #ef4444;
        }

        /* Dropdown Dark Mode styling */
        body.dark-mode .dropdown-menu {
            background-color: var(--bg-sidebar) !important;
            color: var(--text-main) !important;
            border: 1px solid var(--border-color) !important;
        }

        body.dark-mode .dropdown-menu .list-group-item {
            background-color: transparent !important;
            color: var(--text-main) !important;
            border-bottom: 1px solid var(--border-color) !important;
        }

        body.dark-mode .dropdown-menu .border-bottom {
            border-bottom: 1px solid var(--border-color) !important;
        }

        body.dark-mode .dropdown-menu .border-top {
            border-top: 1px solid var(--border-color) !important;
        }

        body.dark-mode .dropdown-menu .bg-light {
            background-color: rgba(255, 255, 255, 0.05) !important;
        }

        body.dark-mode .dropdown-menu .dropdown-item {
            color: var(--text-main) !important;
        }

        body.dark-mode .dropdown-menu .dropdown-item:hover {
            background-color: rgba(255, 255, 255, 0.05) !important;
            color: var(--primary-color) !important;
        }

        body.dark-mode .dropdown-menu .dropdown-item.text-danger:hover {
            color: #ef4444 !important;
        }

        /* Sidebar Toggle Overlay */
        .sidebar-overlay {
            display: none;
            position: fixed;
            top: 0;
            left: 0;
            width: 100vw;
            height: 100vh;
            background: rgba(0, 0, 0, 0.4);
            z-index: 999;
        }

        /* Mobile Adjustments */
        @media (max-width: 991.98px) {
            #sidebar-wrapper {
                position: fixed;
                height: 100vh;
                left: auto;
                right: -260px;
            }

            #sidebar-wrapper.toggled {
                right: 0;
            }

            .sidebar-overlay.active {
                display: block;
            }
        }

        /* Cards styles */
        .card {
            background-color: var(--card-bg);
            border: 1px solid var(--border-color);
            border-radius: 12px;
            box-shadow: var(--shadow-sm);
            transition: transform var(--transition-speed) ease, box-shadow var(--transition-speed) ease, border-color var(--transition-speed) ease;
        }

        .card:hover {
            transform: translateY(-3px);
            box-shadow: var(--shadow-md);
        }

        /* Breadcrumb styling */
        .breadcrumb-item a {
            color: var(--primary-color);
            text-decoration: none;
        }

        .breadcrumb-item.active {
            color: var(--text-muted);
        }

        /* Page Main Title Section */
        .page-header {
            margin-bottom: 1.5rem;
        }

        .page-header h1 {
            font-size: 1.5rem;
            font-weight: 700;
            color: var(--text-main);
            margin: 0;
        }

        .page-header p {
            color: var(--text-muted);
            margin: 0;
            font-size: 0.9rem;
        }

        /* Custom Pagination Styling */
        .custom-pagination {
            display: flex;
            padding-left: 0;
            list-style: none;
            border-radius: 8px;
            gap: 6px;
            align-items: center;
            margin-bottom: 0;
        }

        .custom-pagination .page-item {
            display: inline-block;
        }

        .custom-pagination .page-link {
            display: flex;
            align-items: center;
            justify-content: center;
            min-width: 40px;
            height: 40px;
            padding: 0 8px;
            font-size: 0.95rem;
            font-weight: 600;
            color: var(--text-main);
            background-color: var(--card-bg);
            border: 1px solid var(--border-color);
            border-radius: 10px;
            text-decoration: none;
            transition: all 0.2s ease-in-out;
            box-shadow: var(--shadow-sm);
        }

        .custom-pagination .page-item:not(.disabled) .page-link:hover {
            color: #ffffff;
            background-color: var(--primary-color);
            border-color: var(--primary-color);
            transform: translateY(-2px);
            box-shadow: 0 4px 10px rgba(79, 70, 229, 0.25);
        }

        .custom-pagination .page-item.active .page-link {
            color: #ffffff !important;
            background-color: var(--primary-color) !important;
            border-color: var(--primary-color) !important;
            box-shadow: 0 4px 10px rgba(79, 70, 229, 0.25);
        }

        .custom-pagination .page-item.disabled .page-link {
            color: var(--text-muted);
            background-color: var(--bg-light);
            border-color: var(--border-color);
            opacity: 0.6;
            cursor: not-allowed;
            box-shadow: none;
        }

        .custom-pagination .mobile-indicator {
            background-color: rgba(79, 70, 229, 0.05);
            color: var(--primary-color);
            border-color: var(--border-color);
            font-weight: 700;
            pointer-events: none;
            min-width: 75px;
        }

        body.dark-mode .custom-pagination .mobile-indicator {
            background-color: rgba(79, 70, 229, 0.15);
        }
    </style>
    @yield('styles')
</head>

<body>

    <!-- Overlay for mobile sidebar toggling -->
    <div class="sidebar-overlay"></div>

    <div id="wrapper">
        <!-- Sidebar -->
        <div id="sidebar-wrapper" id="sidebar">
            <div class="sidebar-heading d-flex align-items-center gap-2">
                @if(isset($system_setting) && $system_setting->logo)
                <img src="{{ asset('storage/' . $system_setting->logo) }}" alt="Logo" style="height: 32px; max-width: 32px; object-fit: contain; border-radius: 4px;">
                @else
                <i class="fa-solid fa-calculator fs-4"></i>
                @endif
                <span class="text-truncate" style="max-width: 170px;">{{ $system_setting->business_name ?? 'كاشير الذكي' }}</span>
            </div>

            <div class="list-group list-group-flush">
                <a href="{{ route('admin.dashboard') }}" class="list-group-item {{ Request::routeIs('admin.dashboard') ? 'active' : '' }}">
                    <i class="fa-solid fa-chart-pie"></i>
                    <span>الرئيسية</span>
                </a>

                <!-- <a href="{{ route('admin.pos.index') }}" class="list-group-item {{ Request::routeIs('admin.pos.index') ? 'active' : '' }} d-flex justify-content-between align-items-center">
                    <div class="d-flex align-items-center gap-2">
                        <i class="fa-solid fa-desktop"></i>
                        <span>شاشة البيع</span>
                    </div>
                </a> -->

                <div class="text-muted small fw-bold px-4 pt-3 pb-1" style="font-size: 0.75rem;">المبيعات</div>

                <a href="{{ route('admin.sales.index') }}" class="list-group-item {{ Request::routeIs('admin.sales.*') ? 'active' : '' }}">
                    <i class="fa-solid fa-receipt"></i>
                    <span>الفواتير والمبيعات</span>
                </a>

                <a href="{{ route('admin.sale-returns.index') }}" class="list-group-item {{ Request::routeIs('admin.sale-returns.*') ? 'active' : '' }}">
                    <i class="fa-solid fa-rotate-left"></i>
                    <span>مرتجعات المبيعات</span>
                </a>

                <div class="text-muted small fw-bold px-4 pt-3 pb-1" style="font-size: 0.75rem;">العملاء والديون</div>

                <a href="{{ route('admin.customers.index') }}" class="list-group-item {{ Request::routeIs('admin.customers.*') ? 'active' : '' }}">
                    <i class="fa-solid fa-users"></i>
                    <span>العملاء</span>
                </a>

                <a href="{{ route('admin.debts.index') }}" class="list-group-item {{ Request::routeIs('admin.debts.*') ? 'active' : '' }}">
                    <i class="fa-solid fa-hand-holding-dollar"></i>
                    <span>الديون والتحصيل</span>
                </a>

                <div class="text-muted small fw-bold px-4 pt-3 pb-1" style="font-size: 0.75rem;">المخزون والمستودعات</div>

                <a href="{{ route('admin.products.index') }}" class="list-group-item {{ Request::routeIs('admin.products.*') ? 'active' : '' }}">
                    <i class="fa-solid fa-box"></i>
                    <span>المنتجات</span>
                </a>

                <a href="{{ route('admin.categories.index') }}" class="list-group-item {{ Request::routeIs('admin.categories.*') ? 'active' : '' }}">
                    <i class="fa-solid fa-tags"></i>
                    <span>التصنيفات</span>
                </a>

                <a href="{{ route('admin.warehouses.index') }}" class="list-group-item {{ Request::routeIs('admin.warehouses.*') ? 'active' : '' }}">
                    <i class="fa-solid fa-warehouse"></i>
                    <span>المستودعات</span>
                </a>

                <a href="{{ route('admin.stock-adjustments.index') }}" class="list-group-item {{ Request::routeIs('admin.stock-adjustments.*') ? 'active' : '' }}">
                    <i class="fa-solid fa-sliders-h"></i>
                    <span>تسويات المخزون</span>
                </a>

                <a href="{{ route('admin.stock-transfers.index') }}" class="list-group-item {{ Request::routeIs('admin.stock-transfers.*') ? 'active' : '' }}">
                    <i class="fa-solid fa-exchange-alt"></i>
                    <span>تحويلات المخزون</span>
                </a>

                <a href="{{ route('admin.inventory.index') }}" class="list-group-item {{ Request::routeIs('admin.inventory.*') ? 'active' : '' }}">
                    <i class="fa-solid fa-clipboard-list"></i>
                    <span>جرد وتقارير المخزون</span>
                </a>

                <div class="text-muted small fw-bold px-4 pt-3 pb-1" style="font-size: 0.75rem;">المشتريات والموردين</div>

                <a href="{{ route('admin.purchases.index') }}" class="list-group-item {{ Request::routeIs('admin.purchases.*') ? 'active' : '' }}">
                    <i class="fa-solid fa-shopping-cart"></i>
                    <span>المشتريات</span>
                </a>

                <a href="{{ route('admin.suppliers.index') }}" class="list-group-item {{ Request::routeIs('admin.suppliers.*') ? 'active' : '' }}">
                    <i class="fa-solid fa-truck"></i>
                    <span>الموردين</span>
                </a>

                <div class="text-muted small fw-bold px-4 pt-3 pb-1" style="font-size: 0.75rem;">المصاريف والعمليات</div>

                <a href="{{ route('admin.expenses.index') }}" class="list-group-item {{ Request::routeIs('admin.expenses.*') ? 'active' : '' }}">
                    <i class="fa-solid fa-money-bill-wave"></i>
                    <span>المصاريف</span>
                </a>

                <a href="{{ route('admin.expense-categories.index') }}" class="list-group-item {{ Request::routeIs('admin.expense-categories.*') ? 'active' : '' }}">
                    <i class="fa-solid fa-list-alt"></i>
                    <span>تصنيفات المصاريف</span>
                </a>

                <a href="{{ route('admin.branches.index') }}" class="list-group-item {{ Request::routeIs('admin.branches.*') ? 'active' : '' }}">
                    <i class="fa-solid fa-code-branch"></i>
                    <span>الفروع</span>
                </a>

                <a href="{{ route('admin.cashiers.index') }}" class="list-group-item {{ Request::routeIs('admin.cashiers.*') ? 'active' : '' }}">
                    <i class="fa-solid fa-user-tie"></i>
                    <span>الصرافين</span>
                </a>

                <a href="{{ route('admin.register-shifts.index') }}" class="list-group-item {{ Request::routeIs('admin.register-shifts.*') ? 'active' : '' }}">
                    <i class="fa-solid fa-clock-rotate-left"></i>
                    <span>ورديات الصندوق</span>
                </a>
            </div>
        </div>

        <!-- Page Content -->
        <div id="page-content-wrapper">
            <!-- Top Navbar -->
            <nav class="navbar navbar-expand-lg navbar-light d-flex justify-content-between align-items-center">
                <div class="d-flex align-items-center gap-3">
                    <!-- Toggle Sidebar Btn -->
                    <button class="btn btn-outline-secondary d-lg-none" id="menu-toggle">
                        <i class="fa-solid fa-bars-staggered"></i>
                    </button>
                    <button class="btn btn-outline-secondary d-none d-lg-flex" id="menu-toggle-desktop">
                        <i class="fa-solid fa-bars-staggered"></i>
                    </button>

                    <!-- Search Box -->
                    <div class="navbar-search d-none d-sm-block">
                        <i class="fa-solid fa-magnifying-glass"></i>
                        <input type="text" placeholder="بحث سريع عن منتج أو فاتورة...">
                    </div>
                </div>

                <!-- Right Side Info -->
                <div class="d-flex align-items-center gap-3">
                    <!-- Theme Toggle -->
                    <button class="btn-theme-toggle" id="themeToggleBtn" title="تبديل المظهر">
                        <i class="fa-solid fa-moon"></i>
                    </button>

                    <!-- Notifications Dropdown -->
                    <div class="dropdown">
                        <button class="btn-action-nav" type="button" id="notificationsDropdown" data-bs-toggle="dropdown" aria-expanded="false" title="الإشعارات">
                            <i class="fa-solid fa-bell"></i>
                            @if(isset($low_stock_alerts) && count($low_stock_alerts) > 0)
                            <span class="badge-notify"></span>
                            @endif
                        </button>
                        <div class="dropdown-menu dropdown-menu-end shadow-lg border-0 p-0" aria-labelledby="notificationsDropdown" style="width: 320px; max-height: 400px; overflow-y: auto; border-radius: 12px; z-index: 1100;">
                            <div class="p-3 border-bottom d-flex justify-content-between align-items-center bg-light" style="border-top-left-radius: 12px; border-top-right-radius: 12px;">
                                <h6 class="fw-bold mb-0 text-main" style="font-size: 0.95rem;">التنبيهات</h6>
                                @if(isset($low_stock_alerts) && count($low_stock_alerts) > 0)
                                <span class="badge bg-danger rounded-pill" style="font-size: 0.75rem;">{{ count($low_stock_alerts) }} تنبيه</span>
                                @endif
                            </div>
                            <div class="list-group list-group-flush">
                                @if(isset($low_stock_alerts) && count($low_stock_alerts) > 0)
                                @foreach($low_stock_alerts as $alert)
                                <div class="list-group-item p-3 d-flex align-items-start gap-3">
                                    <div class="rounded-circle d-flex align-items-center justify-content-center" style="width: 38px; height: 38px; flex-shrink: 0; background-color: rgba(239, 68, 68, 0.1); color: #ef4444;">
                                        <i class="fa-solid fa-triangle-exclamation fs-5"></i>
                                    </div>
                                    <div class="flex-grow-1">
                                        <p class="mb-1 text-main fw-bold" style="font-size: 0.85rem; line-height: 1.4;">
                                            نقص في المخزون: {{ $alert->product->name ?? 'منتج غير معروف' }}
                                        </p>
                                        <p class="mb-2 text-muted" style="font-size: 0.75rem;">
                                            المستودع: {{ $alert->warehouse->name ?? 'غير محدد' }}
                                        </p>
                                        <div class="d-flex justify-content-between align-items-center bg-light p-2 rounded" style="font-size: 0.75rem;">
                                            <span class="text-danger fw-bold">المتوفر: {{ $alert->quantity }}</span>
                                            <span class="text-muted">الحد الأدنى: {{ $alert->minimum_quantity }}</span>
                                        </div>
                                    </div>
                                </div>
                                @endforeach
                                @else
                                <div class="p-4 text-center text-muted">
                                    <i class="fa-solid fa-bell-slash fs-3 mb-2 d-block opacity-50"></i>
                                    <span style="font-size: 0.85rem;">لا توجد تنبيهات حالياً</span>
                                </div>
                                @endif
                            </div>
                            <div class="p-2 border-top text-center bg-light" style="border-bottom-left-radius: 12px; border-bottom-right-radius: 12px;">
                                <a href="{{ route('admin.inventory.index') }}" class="text-primary text-decoration-none fw-semibold" style="font-size: 0.8rem;">عرض جرد المخزون والتقارير</a>
                            </div>
                        </div>
                    </div>

                    <!-- Time Display -->
                    <div class="d-none d-md-flex flex-column align-items-end justify-content-center text-end">
                        <span id="current-time" class="fw-bold mb-0 text-main" style="font-size: 0.9rem;"></span>
                        <span id="current-date" class="text-muted" style="font-size: 0.75rem;"></span>
                    </div>

                    <!-- Vertical Separator -->
                    <div class="vr bg-secondary opacity-25 d-none d-md-block" style="height: 30px;"></div>

                    <!-- User Dropdown -->
                    <div class="dropdown">
                        <button class="btn-action-nav d-flex align-items-center justify-content-center p-0" type="button" id="userDropdown" data-bs-toggle="dropdown" aria-expanded="false" title="حسابي">
                            <i class="fa-solid fa-user-circle fs-5"></i>
                        </button>
                        <ul class="dropdown-menu dropdown-menu-end shadow-lg border-0 p-0" aria-labelledby="userDropdown" style="width: 240px; border-radius: 12px; overflow: hidden; z-index: 1100;">
                            <!-- User Info Header -->
                            <li class="p-3 border-bottom bg-light">
                                <h6 class="fw-bold mb-1 text-main text-truncate" style="font-size: 0.9rem;">{{ auth()->user()->name }}</h6>
                                <p class="text-muted mb-0 small text-truncate" style="font-size: 0.75rem;">{{ auth()->user()->email }}</p>
                            </li>
                            <!-- Links -->
                            <li>
                                <a class="dropdown-item py-2 px-3 d-flex align-items-center gap-2 text-main" href="{{ route('admin.users.edit', auth()->id()) }}">
                                    <i class="fa-solid fa-user-gear text-muted" style="width: 18px;"></i>
                                    <span style="font-size: 0.85rem;">إعدادات الحساب</span>
                                </a>
                            </li>
                            <li>
                                <a class="dropdown-item py-2 px-3 d-flex align-items-center gap-2 text-main" href="{{ route('admin.settings.edit') }}">
                                    <i class="fa-solid fa-sliders text-muted" style="width: 18px;"></i>
                                    <span style="font-size: 0.85rem;">إعدادات النظام</span>
                                </a>
                            </li>
                            <li class="border-top">
                                <form action="{{ route('admin.logout') }}" method="POST" class="m-0">
                                    @csrf
                                    <button type="submit" class="dropdown-item py-2 px-3 d-flex align-items-center gap-2 text-danger border-0 w-100 bg-transparent" style="text-align: right;">
                                        <i class="fa-solid fa-right-from-bracket" style="width: 18px;"></i>
                                        <span style="font-size: 0.85rem;">تسجيل الخروج</span>
                                    </button>
                                </form>
                            </li>
                        </ul>
                    </div>
                </div>
            </nav>

            <!-- Main Content Container -->
            <div class="container-fluid p-3 p-md-4" style="flex-grow: 1;">
                @if(session('success'))
                <div class="alert alert-success alert-dismissible fade show border-0 shadow-sm d-flex align-items-center gap-2 mb-4" role="alert" style="border-right: 4px solid #10b981 !important; background-color: rgba(16, 185, 129, 0.1); color: #064e3b;">
                    <i class="fa-solid fa-circle-check fs-5 text-success"></i>
                    <div>{{ session('success') }}</div>
                    <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                </div>
                @endif

                @if(session('error'))
                <div class="alert alert-danger alert-dismissible fade show border-0 shadow-sm d-flex align-items-center gap-2 mb-4" role="alert" style="border-right: 4px solid #ef4444 !important; background-color: rgba(239, 68, 68, 0.1); color: #7f1d1d;">
                    <i class="fa-solid fa-circle-exclamation fs-5 text-danger"></i>
                    <div>{{ session('error') }}</div>
                    <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                </div>
                @endif

                @yield('content')
            </div>
        </div>
    </div>

    <!-- jQuery 3.7.1 -->
    <script src="{{ asset('assets/admin/js/jquery.min.js') }}"></script>

    <!-- Bootstrap Bundle with Popper.js -->
    <script src="{{ asset('assets/admin/js/bootstrap.bundle.min.js') }}"></script>

    <!-- Chart.js for beautiful charts -->
    <script src="{{ asset('assets/admin/js/chart.js') }}"></script>

    <script>
        $(document).ready(function() {
            // Sidebar Toggle for Mobile
            $('#menu-toggle, .sidebar-overlay').click(function(e) {
                e.preventDefault();
                $('#sidebar-wrapper').toggleClass('toggled');
                $('.sidebar-overlay').toggleClass('active');
            });

            // Sidebar Toggle for Desktop
            $('#menu-toggle-desktop').click(function(e) {
                e.preventDefault();
                var sidebar = $('#sidebar-wrapper');
                if (sidebar.css('display') === 'none') {
                    sidebar.css('display', 'flex');
                } else {
                    sidebar.css('display', 'none');
                }
            });

            // Theme toggle: Dark / Light Mode
            const savedTheme = localStorage.getItem('theme');
            if (savedTheme === 'dark') {
                $('body').addClass('dark-mode');
                $('#themeToggleBtn i').removeClass('fa-moon').addClass('fa-sun');
            }

            $('#themeToggleBtn').click(function() {
                $('body').toggleClass('dark-mode');
                const isDarkMode = $('body').hasClass('dark-mode');

                if (isDarkMode) {
                    localStorage.setItem('theme', 'dark');
                    $(this).find('i').removeClass('fa-moon').addClass('fa-sun');
                } else {
                    localStorage.setItem('theme', 'light');
                    $(this).find('i').removeClass('fa-sun').addClass('fa-moon');
                }

                // Trigger event for any loaded charts to update their colors
                $(window).trigger('theme-changed', [isDarkMode ? 'dark' : 'light']);
            });

            // Time & Date display
            function updateDateTime() {
                const now = new Date();

                // Format Time
                let hours = now.getHours();
                let minutes = now.getMinutes();
                let ampm = hours >= 12 ? 'م' : 'ص';
                hours = hours % 12;
                hours = hours ? hours : 12; // the hour '0' should be '12'
                minutes = minutes < 10 ? '0' + minutes : minutes;
                const strTime = hours + ':' + minutes + ' ' + ampm;

                // Format Date
                const options = {
                    weekday: 'long',
                    year: 'numeric',
                    month: 'long',
                    day: 'numeric'
                };
                const strDate = now.toLocaleDateString('ar-SA', options);

                $('#current-time').text(strTime);
                $('#current-date').text(strDate);
            }

            updateDateTime();
            setInterval(updateDateTime, 30000); // update every 30 seconds
        });
    </script>

    @yield('scripts')
</body>

</html>
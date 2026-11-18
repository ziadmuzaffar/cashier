<!DOCTYPE html>
<html lang="ar" dir="rtl">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'بوابة الصراف | نظام الكاشير الذكي')</title>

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

        #sidebar-wrapper .list-group-item.active {
            background-color: var(--primary-color);
            color: #ffffff;
        }

        #sidebar-wrapper .list-group-item.active i {
            color: #ffffff;
        }

        /* Page Content Wrapper */
        #page-content-wrapper {
            width: 100%;
            display: flex;
            flex-direction: column;
            min-height: 100vh;
        }

        /* Top Navbar */
        .admin-navbar {
            background-color: var(--card-bg);
            border-bottom: 1px solid var(--border-color);
            padding: 0.75rem 1.5rem;
            display: flex;
            justify-content: space-between;
            align-items: center;
            box-shadow: var(--shadow-sm);
            transition: background-color var(--transition-speed) ease;
        }

        .btn-action-nav {
            background: transparent;
            border: 1px solid var(--border-color);
            color: var(--text-main);
            width: 38px;
            height: 38px;
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            cursor: pointer;
            transition: all 0.2s ease;
        }

        .btn-action-nav:hover {
            background-color: var(--bg-light);
            border-color: var(--text-muted);
        }

        .btn-theme-toggle {
            background: transparent;
            border: 1px solid var(--border-color);
            color: var(--text-main);
            width: 38px;
            height: 38px;
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            cursor: pointer;
            transition: all 0.2s;
        }

        .btn-theme-toggle:hover {
            background-color: var(--bg-light);
            border-color: var(--text-muted);
        }

        /* Overlay on Mobile */
        .sidebar-overlay {
            display: none;
            position: fixed;
            top: 0;
            left: 0;
            right: 0;
            bottom: 0;
            background-color: rgba(15, 23, 42, 0.4);
            z-index: 999;
            backdrop-filter: blur(4px);
        }

        .sidebar-overlay.active {
            display: block;
        }

        /* Mobile Responsive */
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
    <!-- Overlay for mobile sidebar -->
    <div class="sidebar-overlay"></div>

    <div id="wrapper">
        <!-- Sidebar -->
        <div id="sidebar-wrapper" class="border-left">
            <div class="sidebar-heading">
                <i class="fa-solid fa-cash-register text-primary fs-3"></i>
                <div class="d-flex flex-column">
                    <span style="font-size: 0.95rem; font-weight: 800; line-height: 1.2;">بوابة الصراف</span>
                    <span class="text-muted" style="font-size: 0.7rem; font-weight: 600;">نظام الكاشير الذكي</span>
                </div>
            </div>
            <div class="list-group list-group-flush">
                <a href="{{ route('cashier.dashboard') }}" class="list-group-item {{ Route::is('cashier.dashboard') ? 'active' : '' }}">
                    <i class="fa-solid fa-chart-line"></i>
                    <span>الرئيسية (الوردية)</span>
                </a>
                
                <a href="{{ route('cashier.pos.index') }}" class="list-group-item {{ Route::is('cashier.pos.index') ? 'active' : '' }}">
                    <i class="fa-solid fa-store"></i>
                    <span>شاشة البيع POS</span>
                </a>
            </div>
            
            <!-- Bottom user segment -->
            <div class="p-3 border-top border-light mt-auto">
                <div class="d-flex align-items-center gap-2">
                    <div class="avatar bg-primary text-white rounded-circle d-flex align-items-center justify-content-center fw-bold" style="width: 38px; height: 38px;">
                        {{ mb_substr(Auth::guard('cashier')->user()->name, 0, 1) }}
                    </div>
                    <div class="d-flex flex-column" style="width: calc(100% - 48px);">
                        <span class="fw-bold text-main text-truncate" style="font-size: 0.85rem;">{{ Auth::guard('cashier')->user()->name }}</span>
                        <span class="text-muted text-truncate" style="font-size: 0.7rem;">{{ Auth::guard('cashier')->user()->email }}</span>
                    </div>
                </div>
            </div>
        </div>

        <!-- Page Content -->
        <div id="page-content-wrapper">
            <!-- Navbar -->
            <nav class="admin-navbar">
                <div class="d-flex align-items-center gap-3">
                    <!-- Toggle sidebar buttons -->
                    <button class="btn-action-nav d-lg-none" id="menu-toggle">
                        <i class="fa-solid fa-bars"></i>
                    </button>
                    <button class="btn-action-nav d-none d-lg-flex" id="menu-toggle-desktop">
                        <i class="fa-solid fa-bars"></i>
                    </button>

                    <!-- Branch indicator -->
                    <div class="d-none d-sm-flex align-items-center gap-2 bg-light px-3 py-1.5 rounded-pill border" style="font-size: 0.85rem; color: var(--text-main);">
                        <i class="fa-solid fa-shop text-primary"></i>
                        <span>الفرع: <strong class="text-primary">{{ Auth::guard('cashier')->user()->branch->name }}</strong></span>
                    </div>
                </div>

                <div class="d-flex align-items-center gap-3">
                    <!-- Theme Toggle -->
                    <button class="btn-theme-toggle" id="themeToggleBtn" title="تبديل المظهر">
                        <i class="fa-solid fa-moon"></i>
                    </button>

                    <!-- Time Display -->
                    <div class="d-none d-md-flex flex-column align-items-end justify-content-center text-end">
                        <span id="current-time" class="fw-bold mb-0 text-main" style="font-size: 0.9rem;"></span>
                        <span id="current-date" class="text-muted" style="font-size: 0.75rem;"></span>
                    </div>

                    <!-- Vertical Separator -->
                    <div class="vr bg-secondary opacity-25 d-none d-md-block" style="height: 30px;"></div>

                    <!-- Logout -->
                    <form action="{{ route('cashier.logout') }}" method="POST" class="m-0">
                        @csrf
                        <button type="submit" class="btn btn-outline-danger d-flex align-items-center gap-2 border-0 rounded-pill px-3 py-2" style="font-size: 0.85rem;">
                            <i class="fa-solid fa-right-from-bracket"></i>
                            <span class="d-none d-sm-inline">تسجيل الخروج</span>
                        </button>
                    </form>
                </div>
            </nav>

            <!-- Main Content -->
            <div class="container-fluid p-4" style="flex-grow: 1;">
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
            });

            // Time & Date display
            function updateDateTime() {
                const now = new Date();

                // Format Time
                let hours = now.getHours();
                let minutes = now.getMinutes();
                let ampm = hours >= 12 ? 'م' : 'ص';
                hours = hours % 12;
                hours = hours ? hours : 12;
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
            setInterval(updateDateTime, 30000);
        });
    </script>

    @yield('scripts')
</body>

</html>

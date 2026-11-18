@extends('layouts.admin.app')

@section('title', 'إدارة المستخدمين | نظام كاشير الذكي')

@section('content')
<div class="row">
    <div class="col-12">

        <!-- Page Header -->
        <div class="page-header d-flex flex-column flex-sm-row justify-content-between align-items-start align-items-sm-center gap-3 mt-2 mb-4">
            <div>
                <h1>إدارة المستخدمين</h1>
                <p class="text-muted">إدارة حسابات مستخدمي النظام وتعديل بياناتهم ومتابعة مبيعاتهم وربطهم بالفروع.</p>
            </div>
            <a href="{{ route('admin.users.create') }}" class="btn btn-primary d-flex align-items-center gap-2 px-4 py-2 rounded-pill shadow-sm border-0" style="background-color: var(--primary-color);">
                <i class="fa-solid fa-plus fs-6"></i>
                <span class="fw-bold">إضافة مستخدم جديد</span>
            </a>
        </div>

        <!-- Filter & Search Card -->
        <div class="card border-0 shadow-sm mb-4">
            <div class="card-body p-3">
                <form action="{{ route('admin.users.index') }}" method="GET" class="row g-2 align-items-center">
                    <div class="position-relative search-input-wrapper">
                        <input type="text" name="search" class="form-control rounded-pill ps-4 py-2 border-light" value="{{ $search }}" placeholder="ابحث باسم المستخدم، البريد الإلكتروني، أو رقم الهاتف..." style="background-color: var(--bg-light); border: 1px solid var(--border-color); color: var(--text-main);">
                        <i class="fa-solid fa-magnifying-glass position-absolute text-muted search-icon" style="left: 15px; top: 50%; transform: translateY(-50%);"></i>
                        <div class="spinner-border spinner-border-sm text-primary position-absolute d-none search-spinner" style="left: 15px; top: 50%; transform: translateY(-50%); width: 1rem; height: 1rem;" role="status"></div>
                    </div>
                </form>
            </div>
        </div>

        <!-- Users List Container -->
        <div id="users-list-container">
            @include('pages.admin.users.partials.list')
        </div>

    </div>
</div>
@endsection

@section('scripts')
<script>
    $(document).ready(function() {
        let debounceTimer;
        const searchInput = $('input[name="search"]');
        const container = $('#users-list-container');
        const searchForm = searchInput.closest('form');

        // Confirmation alert before delete (using event delegation for AJAX-loaded items)
        $(document).on('submit', '.delete-form', function(e) {
            e.preventDefault();
            const form = this;
            const userName = $(this).find('.btn-delete-user').data('user-name');

            if (confirm(`هل أنت متأكد من رغبتك في حذف المستخدم "${userName}"؟ لا يمكن التراجع عن هذه العملية.`)) {
                form.submit();
            }
        });

        // Function to perform AJAX search
        function fetchUsers(url, searchVal) {
            // Show loading indicators
            container.addClass('loading-active');
            $('.search-icon').addClass('d-none');
            $('.search-spinner').removeClass('d-none');

            // Build the URL with search query if needed
            let fetchUrl = new URL(url);
            if (searchVal !== undefined) {
                fetchUrl.searchParams.set('search', searchVal);
                // When initiating a new search, reset page to 1
                fetchUrl.searchParams.delete('page');
            }

            $.ajax({
                url: fetchUrl.toString(),
                type: 'GET',
                headers: {
                    'X-Requested-With': 'XMLHttpRequest'
                },
                success: function(response) {
                    // Update content
                    container.html(response);

                    // Update browser URL history without reloading
                    history.pushState(null, '', fetchUrl.toString());

                    // Toggle visibility of Reset button
                    const query = searchVal !== undefined ? searchVal : fetchUrl.searchParams.get('search') || '';
                    if (query.trim() !== '') {
                        $('.btn-reset').removeClass('d-none');
                    } else {
                        $('.btn-reset').addClass('d-none');
                    }
                },
                error: function(xhr) {
                    console.error('Error fetching users:', xhr);
                },
                complete: function() {
                    // Hide loading indicators
                    container.removeClass('loading-active');
                    $('.search-spinner').addClass('d-none');
                    $('.search-icon').removeClass('d-none');
                }
            });
        }

        // Instant search on input/keyup with 300ms debounce
        searchInput.on('input', function() {
            clearTimeout(debounceTimer);
            const query = $(this).val();

            debounceTimer = setTimeout(function() {
                const currentUrl = window.location.origin + window.location.pathname;
                fetchUsers(currentUrl, query);
            }, 300);
        });

        // Intercept form submission
        searchForm.on('submit', function(e) {
            e.preventDefault();
            clearTimeout(debounceTimer);
            fetchUsers(window.location.origin + window.location.pathname, searchInput.val());
        });

        // AJAX pagination links
        $(document).on('click', '#users-list-container .pagination a', function(e) {
            e.preventDefault();
            const pageUrl = $(this).attr('href');
            if (pageUrl) {
                fetchUsers(pageUrl);
            }
        });

        // AJAX Reset/Clear search
        $(document).on('click', '.btn-reset', function(e) {
            e.preventDefault();
            searchInput.val('');
            fetchUsers("{{ route('admin.users.index') }}", '');
        });
    });
</script>
@endsection

@section('styles')
<style>
    /* Card Component */
    .card-user {
        border-radius: 16px !important;
        background-color: var(--card-bg) !important;
        border: 1px solid var(--border-color) !important;
        transition: all 0.35s cubic-bezier(0.4, 0, 0.2, 1) !important;
        box-shadow: var(--shadow-sm) !important;
        padding-top: 4px;
    }

    .card-user:hover {
        transform: translateY(-6px);
        box-shadow: 0 12px 24px -10px rgba(79, 70, 229, 0.18), var(--shadow-lg) !important;
        border-color: rgba(79, 70, 229, 0.3) !important;
    }

    /* Top Color Bar */
    .card-status-bar {
        position: absolute;
        top: 0;
        left: 0;
        right: 0;
        height: 4px;
        transition: height 0.25s ease;
        z-index: 10;
    }

    .card-user:hover .card-status-bar {
        height: 6px;
    }

    /* Avatar Container styling */
    .user-avatar-container {
        width: 48px;
        height: 48px;
        border-radius: 12px;
        display: flex;
        align-items: center;
        justify-content: center;
        background: linear-gradient(135deg, rgba(79, 70, 229, 0.08) 0%, rgba(14, 165, 233, 0.08) 100%);
        color: var(--primary-color);
        font-weight: 700;
        font-size: 1.1rem;
        transition: all 0.3s ease;
        border: 1px solid rgba(79, 70, 229, 0.12);
        flex-shrink: 0;
    }

    .card-user:hover .user-avatar-container {
        background: linear-gradient(135deg, var(--primary-color), var(--secondary-color)) !important;
        color: #ffffff !important;
        transform: scale(1.1) rotate(5deg);
        box-shadow: 0 4px 12px rgba(79, 70, 229, 0.25);
    }

    /* Dropdown Trigger */
    .btn-action-trigger {
        width: 32px;
        height: 32px;
        border-radius: 50%;
        border: none;
        background-color: transparent;
        transition: all 0.2s;
    }

    .btn-action-trigger:hover {
        background-color: rgba(0, 0, 0, 0.04);
    }

    body.dark-mode .btn-action-trigger:hover {
        background-color: rgba(255, 255, 255, 0.05);
    }

    /* Metric Sub-cards */
    .metric-card {
        background-color: var(--bg-light);
        border: 1px solid var(--border-color);
        border-radius: 12px;
        padding: 0.65rem 0.85rem;
        display: flex;
        align-items: center;
        gap: 10px;
        height: 100%;
        transition: background-color 0.2s ease;
    }

    .metric-icon {
        width: 32px;
        height: 32px;
        border-radius: 8px;
        display: flex;
        align-items: center;
        justify-content: center;
        font-size: 0.9rem;
        flex-shrink: 0;
    }

    .metric-info {
        display: flex;
        flex-direction: column;
        line-height: 1.25;
    }

    .metric-val {
        font-weight: 700;
        font-size: 0.95rem;
        color: var(--text-main);
    }

    .metric-lbl {
        font-size: 0.7rem;
        color: var(--text-muted);
    }

    /* Contact Details items */
    .detail-item {
        display: flex;
        align-items: center;
        gap: 8px;
        font-size: 0.825rem;
    }

    .detail-icon {
        width: 16px;
        color: var(--text-muted);
        text-align: center;
    }

    /* Action Links */
    .btn-manage-link {
        display: inline-flex;
        align-items: center;
        gap: 6px;
        color: var(--primary-color);
        text-decoration: none;
        font-weight: 600;
        font-size: 0.85rem;
        transition: color var(--transition-speed);
    }

    .btn-manage-link:hover {
        color: var(--primary-hover);
    }

    .btn-manage-link:hover i {
        transform: translateX(-4px);
    }

    /* Search bar styles */
    .search-input-wrapper input {
        box-shadow: var(--shadow-sm);
        transition: box-shadow 0.3s ease, border-color 0.3s ease;
    }

    .search-input-wrapper input:focus {
        box-shadow: 0 0 0 3px rgba(79, 70, 229, 0.15);
        border-color: var(--primary-color) !important;
        outline: none;
    }

    /* Loading state overlay for AJAX updates */
    #users-list-container {
        position: relative;
        transition: opacity 0.2s ease;
    }

    #users-list-container.loading-active {
        opacity: 0.5;
        pointer-events: none;
    }
</style>
@endsection

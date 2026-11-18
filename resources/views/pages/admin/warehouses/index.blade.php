@extends('layouts.admin.app')

@section('title', 'إدارة المستودعات | نظام كاشير الذكي')

@section('content')
<div class="row">
    <div class="col-12">

        <!-- Page Header -->
        <div class="page-header d-flex flex-column flex-sm-row justify-content-between align-items-start align-items-sm-center gap-3 mt-2 mb-4">
            <div>
                <h1>إدارة المستودعات</h1>
                <p class="text-muted">إدارة مستودعات المؤسسة ومتابعة تفاصيلها والعمليات عليها.</p>
            </div>
            <a href="{{ route('admin.warehouses.create') }}" class="btn btn-primary d-flex align-items-center gap-2 px-4 py-2 rounded-pill shadow-sm border-0" style="background-color: var(--primary-color);">
                <i class="fa-solid fa-plus fs-6"></i>
                <span class="fw-bold">إضافة مستودع جديد</span>
            </a>
        </div>

        <!-- Filter & Search Card -->
        <div class="card border-0 shadow-sm mb-4">
            <div class="card-body p-3">
                <form action="{{ route('admin.warehouses.index') }}" method="GET" class="row g-2 align-items-center">
                    <div class="position-relative search-input-wrapper">
                        <input type="text" name="search" class="form-control rounded-pill ps-4 py-2 border-light" value="{{ $search }}" placeholder="ابحث باسم المستودع، الكود، أو العنوان..." style="background-color: var(--bg-light); border: 1px solid var(--border-color); color: var(--text-main);">
                        <i class="fa-solid fa-magnifying-glass position-absolute text-muted search-icon" style="left: 15px; top: 50%; transform: translateY(-50%);"></i>
                        <div class="spinner-border spinner-border-sm text-primary position-absolute d-none search-spinner" style="left: 15px; top: 50%; transform: translateY(-50%); width: 1rem; height: 1rem;" role="status"></div>
                    </div>
                </form>
            </div>
        </div>

        <!-- Warehouses List Container -->
        <div id="warehouses-list-container">
            @include('pages.admin.warehouses.partials.list')
        </div>

    </div>
</div>
@endsection

@section('scripts')
<script>
    $(document).ready(function() {
        let debounceTimer;
        const searchInput = $('input[name="search"]');
        const container = $('#warehouses-list-container');
        const searchForm = searchInput.closest('form');

        // Confirmation alert before delete (using event delegation for AJAX-loaded items)
        $(document).on('submit', '.delete-form', function(e) {
            e.preventDefault();
            const form = this;
            const whName = $(this).find('.btn-delete-warehouse').data('warehouse-name');

            if (confirm(`هل أنت متأكد من رغبتك في حذف مستودع "${whName}"؟ لا يمكن التراجع عن هذه العملية.`)) {
                form.submit();
            }
        });

        // Function to perform AJAX search
        function fetchWarehouses(url, searchVal) {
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
                    console.error('Error fetching warehouses:', xhr);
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
                fetchWarehouses(currentUrl, query);
            }, 300);
        });

        // Intercept form submission
        searchForm.on('submit', function(e) {
            e.preventDefault();
            clearTimeout(debounceTimer);
            fetchWarehouses(window.location.origin + window.location.pathname, searchInput.val());
        });

        // AJAX pagination links
        $(document).on('click', '#warehouses-list-container .pagination a', function(e) {
            e.preventDefault();
            const pageUrl = $(this).attr('href');
            if (pageUrl) {
                fetchWarehouses(pageUrl);
            }
        });

        // AJAX Reset/Clear search
        $(document).on('click', '.btn-reset', function(e) {
            e.preventDefault();
            searchInput.val('');
            fetchWarehouses("{{ route('admin.warehouses.index') }}", '');
        });
    });
</script>
@endsection

@section('styles')
<style>
    /* Card Component */
    .card-warehouse {
        border-radius: 16px !important;
        background-color: var(--card-bg) !important;
        border: 1px solid var(--border-color) !important;
        transition: all 0.35s cubic-bezier(0.4, 0, 0.2, 1) !important;
        box-shadow: var(--shadow-sm) !important;
        padding-top: 4px;
    }

    .card-warehouse:hover {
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

    .card-warehouse:hover .card-status-bar {
        height: 6px;
    }

    /* Icon Container styling */
    .warehouse-icon-container {
        width: 46px;
        height: 46px;
        border-radius: 12px;
        display: flex;
        align-items: center;
        justify-content: center;
        background-color: rgba(79, 70, 229, 0.06);
        color: var(--primary-color);
        transition: all 0.3s ease;
        border: 1px solid rgba(79, 70, 229, 0.12);
        flex-shrink: 0;
    }

    .card-warehouse:hover .warehouse-icon-container {
        background: linear-gradient(135deg, var(--primary-color), var(--primary-hover)) !important;
        color: #ffffff !important;
        transform: scale(1.1) rotate(5deg);
        box-shadow: 0 4px 12px rgba(79, 70, 229, 0.3);
    }

    /* Warehouse Code Badge */
    .warehouse-code-badge {
        font-size: 0.725rem;
        font-family: monospace;
        background-color: rgba(100, 116, 139, 0.08);
        color: var(--text-muted);
        padding: 2px 8px;
        border-radius: 6px;
        border: 1px solid rgba(100, 116, 139, 0.12);
        font-weight: 600;
        display: inline-block;
    }

    /* Dropdown Trigger Button */
    .btn-action-trigger {
        width: 32px;
        height: 32px;
        border-radius: 8px;
        background-color: transparent;
        border: 1px solid transparent;
        transition: all 0.2s ease;
        padding: 0;
    }

    .btn-action-trigger:hover,
    .btn-action-trigger[aria-expanded="true"] {
        background-color: rgba(100, 116, 139, 0.08);
        border-color: var(--border-color);
    }

    .btn-action-trigger i {
        font-size: 1.1rem;
        transition: color 0.2s;
    }

    /* Metric Card inside grid */
    .metric-card {
        background-color: var(--bg-light);
        border: 1px solid var(--border-color);
        border-radius: 12px;
        padding: 10px 12px;
        display: flex;
        align-items: center;
        gap: 12px;
        transition: all 0.3s ease;
        height: 100%;
    }

    .card-warehouse:hover .metric-card {
        background-color: rgba(79, 70, 229, 0.02);
        border-color: rgba(79, 70, 229, 0.12);
    }

    .metric-icon {
        width: 34px;
        height: 34px;
        border-radius: 8px;
        display: flex;
        align-items: center;
        justify-content: center;
        font-size: 0.95rem;
        flex-shrink: 0;
    }

    .metric-info {
        display: flex;
        flex-direction: column;
        text-align: right;
    }

    .metric-val {
        font-size: 1.15rem;
        font-weight: 700;
        color: var(--text-main);
        line-height: 1.2;
    }

    .metric-lbl {
        font-size: 0.725rem;
        color: var(--text-muted);
        font-weight: 500;
    }

    /* Contact Details styling */
    .detail-item {
        padding: 4px 6px;
        border-radius: 8px;
        transition: all 0.2s ease;
    }

    .detail-item:hover {
        background-color: rgba(79, 70, 229, 0.03);
    }

    .detail-icon {
        width: 24px;
        height: 24px;
        border-radius: 6px;
        background-color: rgba(100, 116, 139, 0.05);
        color: var(--text-muted);
        display: flex;
        align-items: center;
        justify-content: center;
        font-size: 0.8rem;
        flex-shrink: 0;
        transition: all 0.2s;
    }

    .detail-item:hover .detail-icon {
        background-color: rgba(79, 70, 229, 0.1);
        color: var(--primary-color);
    }

    /* Pulse active dot indicator */
    .pulse-dot {
        width: 8px;
        height: 8px;
        background-color: #10b981;
        border-radius: 50%;
        display: inline-block;
        box-shadow: 0 0 0 0 rgba(16, 185, 129, 0.6);
        animation: pulse-green-glow 2s infinite;
    }

    .pulse-dot.inactive {
        background-color: #ef4444;
        box-shadow: none;
        animation: none;
    }

    @keyframes pulse-green-glow {
        0% {
            transform: scale(0.95);
            box-shadow: 0 0 0 0 rgba(16, 185, 129, 0.6);
        }

        70% {
            transform: scale(1);
            box-shadow: 0 0 0 6px rgba(16, 185, 129, 0);
        }

        100% {
            transform: scale(0.95);
            box-shadow: 0 0 0 0 rgba(16, 185, 129, 0);
        }
    }

    /* Status Pill Badge */
    .status-pill {
        display: inline-flex;
        align-items: center;
        gap: 8px;
        padding: 5px 12px;
        border-radius: 30px;
        font-size: 0.75rem;
        font-weight: 600;
        transition: all 0.25s ease;
        border: 1px solid transparent;
        cursor: pointer;
    }

    .status-pill.active {
        background-color: rgba(16, 185, 129, 0.08);
        color: #10b981;
        border-color: rgba(16, 185, 129, 0.15);
    }

    .status-pill.active:hover {
        background-color: rgba(16, 185, 129, 0.15);
        border-color: rgba(16, 185, 129, 0.3);
    }

    .status-pill.inactive {
        background-color: rgba(239, 68, 68, 0.08);
        color: #ef4444;
        border-color: rgba(239, 68, 68, 0.15);
    }

    .status-pill.inactive:hover {
        background-color: rgba(239, 68, 68, 0.15);
        border-color: rgba(239, 68, 68, 0.3);
    }

    /* Manage Link (Bottom Button alternative) */
    .btn-manage-link {
        display: inline-flex;
        align-items: center;
        gap: 6px;
        font-size: 0.85rem;
        font-weight: 600;
        color: var(--primary-color);
        text-decoration: none;
        transition: all 0.25s ease;
        padding: 6px 12px;
        border-radius: 8px;
    }

    .btn-manage-link:hover {
        color: var(--primary-hover);
        background-color: rgba(79, 70, 229, 0.06);
    }

    .btn-manage-link i {
        font-size: 0.85rem;
    }

    .btn-manage-link:hover i {
        transform: translateX(-4px);
        /* Moves arrow to left in RTL */
    }

    /* Dropdown overrides */
    .dropdown-item {
        color: var(--text-main) !important;
        transition: all 0.2s ease;
        font-size: 0.85rem;
        font-weight: 500;
    }

    .dropdown-item:hover {
        background-color: rgba(79, 70, 229, 0.08) !important;
        color: var(--primary-color) !important;
    }

    .dropdown-divider {
        border-color: var(--border-color) !important;
    }

    .text-main {
        color: var(--text-main) !important;
    }

    /* Loading indicator overlay */
    #warehouses-list-container {
        transition: opacity 0.2s ease-in-out;
    }

    #warehouses-list-container.loading-active {
        opacity: 0.5;
        pointer-events: none;
    }
</style>
@endsection

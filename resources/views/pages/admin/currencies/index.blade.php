@extends('layouts.admin.app')

@section('title', 'تعدد العملات وأسعارها | نظام كاشير الذكي')

@section('content')
<div class="row">
    <div class="col-12">

        <!-- Page Header -->
        <div class="page-header d-flex flex-column flex-sm-row justify-content-between align-items-start align-items-sm-center gap-3 mt-2 mb-4">
            <div>
                <h1>تعدد العملات وأسعارها</h1>
                <p class="text-muted">إدارة العملات المقبولة في النظام وتعديل أسعار الصرف الخاصة بها مقارنة بالعملة الأساسية.</p>
            </div>
            <a href="{{ route('admin.currencies.create') }}" class="btn btn-primary d-flex align-items-center gap-2 px-4 py-2 rounded-pill shadow-sm border-0" style="background-color: var(--primary-color);">
                <i class="fa-solid fa-plus fs-6"></i>
                <span class="fw-bold">إضافة عملة جديدة</span>
            </a>
        </div>

        <!-- Filter & Search Card -->
        <div class="card border-0 shadow-sm mb-4">
            <div class="card-body p-3">
                <form action="{{ route('admin.currencies.index') }}" method="GET" class="row g-2 align-items-center">
                    <div class="position-relative search-input-wrapper">
                        <input type="text" name="search" class="form-control rounded-pill ps-4 py-2 border-light" value="{{ $search }}" placeholder="ابحث باسم العملة، الكود (USD)، أو الرمز ($)..." style="background-color: var(--bg-light); border: 1px solid var(--border-color); color: var(--text-main);">
                        <i class="fa-solid fa-magnifying-glass position-absolute text-muted search-icon" style="left: 15px; top: 50%; transform: translateY(-50%);"></i>
                        <div class="spinner-border spinner-border-sm text-primary position-absolute d-none search-spinner" style="left: 15px; top: 50%; transform: translateY(-50%); width: 1rem; height: 1rem;" role="status"></div>
                    </div>
                </form>
            </div>
        </div>

        <!-- Currencies List Container -->
        <div id="currencies-list-container">
            @include('pages.admin.currencies.partials.list')
        </div>

    </div>
</div>
@endsection

@section('scripts')
<script>
    $(document).ready(function() {
        let debounceTimer;
        const searchInput = $('input[name="search"]');
        const container = $('#currencies-list-container');
        const searchForm = searchInput.closest('form');

        // Confirmation alert before delete
        $(document).on('submit', '.delete-form', function(e) {
            e.preventDefault();
            const form = this;
            const currencyName = $(this).find('.btn-delete-currency').data('currency-name');

            if (confirm(`هل أنت متأكد من رغبتك في حذف العملة "${currencyName}"؟ لا يمكن التراجع عن هذه العملية.`)) {
                form.submit();
            }
        });

        // Function to perform AJAX search
        function fetchCurrencies(url, searchVal) {
            container.addClass('loading-active');
            $('.search-icon').addClass('d-none');
            $('.search-spinner').removeClass('d-none');

            let fetchUrl = new URL(url);
            if (searchVal !== undefined) {
                fetchUrl.searchParams.set('search', searchVal);
                fetchUrl.searchParams.delete('page');
            }

            $.ajax({
                url: fetchUrl.toString(),
                type: 'GET',
                headers: {
                    'X-Requested-With': 'XMLHttpRequest'
                },
                success: function(response) {
                    container.html(response);
                    history.pushState(null, '', fetchUrl.toString());
                },
                error: function(xhr) {
                    console.error('Error fetching currencies:', xhr);
                },
                complete: function() {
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
                fetchCurrencies(currentUrl, query);
            }, 300);
        });

        // Intercept form submission
        searchForm.on('submit', function(e) {
            e.preventDefault();
            clearTimeout(debounceTimer);
            fetchCurrencies(window.location.origin + window.location.pathname, searchInput.val());
        });

        // AJAX pagination links
        $(document).on('click', '#currencies-list-container .pagination a', function(e) {
            e.preventDefault();
            const pageUrl = $(this).attr('href');
            if (pageUrl) {
                fetchCurrencies(pageUrl);
            }
        });
    });
</script>
@endsection

@section('styles')
<style>
    /* Card Component */
    .card-currency {
        border-radius: 16px !important;
        background-color: var(--card-bg) !important;
        border: 1px solid var(--border-color) !important;
        transition: all 0.35s cubic-bezier(0.4, 0, 0.2, 1) !important;
        box-shadow: var(--shadow-sm) !important;
        padding-top: 4px;
    }

    .card-currency:hover {
        transform: translateY(-5px);
        box-shadow: var(--shadow-md) !important;
        border-color: var(--primary-color) !important;
    }

    .card-status-bar {
        position: absolute;
        top: 0;
        left: 0;
        right: 0;
        height: 4px;
        background-color: var(--border-color);
        transition: background-color 0.3s;
    }

    /* Icon Container */
    .currency-icon-container {
        width: 48px;
        height: 48px;
        border-radius: 12px;
        background-color: rgba(79, 70, 229, 0.08);
        color: var(--primary-color);
        display: flex;
        align-items: center;
        justify-content: center;
        transition: all 0.3s;
    }

    .card-currency:hover .currency-icon-container {
        background-color: var(--primary-color);
        color: #ffffff;
    }

    /* Badges */
    .currency-code-badge {
        font-size: 0.75rem;
        font-weight: 600;
        padding: 2px 8px;
        border-radius: 6px;
        background-color: var(--bg-light);
        color: var(--text-muted);
        border: 1px solid var(--border-color);
    }

    /* Metric Card */
    .metric-card {
        background-color: var(--bg-light);
        border: 1px solid var(--border-color);
        border-radius: 12px;
        padding: 12px;
        display: flex;
        align-items: center;
        gap: 12px;
    }

    .metric-icon {
        width: 36px;
        height: 36px;
        border-radius: 8px;
        display: flex;
        align-items: center;
        justify-content: center;
        font-size: 1rem;
    }

    .metric-info {
        display: flex;
        flex-direction: column;
    }

    .metric-val {
        font-size: 1rem;
        font-weight: 700;
        color: var(--text-main);
    }

    .metric-lbl {
        font-size: 0.7rem;
        color: var(--text-muted);
    }

    /* Status Pill */
    .status-pill {
        display: inline-flex;
        align-items: center;
        gap: 6px;
        font-size: 0.8rem;
        font-weight: 600;
        padding: 4px 10px;
        border-radius: 30px;
        background-color: rgba(239, 68, 68, 0.08);
        color: #ef4444;
    }

    .status-pill.active {
        background-color: rgba(16, 185, 129, 0.08);
        color: #10b981;
    }

    .pulse-dot {
        width: 8px;
        height: 8px;
        border-radius: 50%;
        background-color: #10b981;
        display: inline-block;
        animation: pulse 1.8s infinite;
    }

    .pulse-dot.inactive {
        background-color: #ef4444;
        animation: none;
    }

    @keyframes pulse {
        0% {
            box-shadow: 0 0 0 0 rgba(16, 185, 129, 0.4);
        }
        70% {
            box-shadow: 0 0 0 6px rgba(16, 185, 129, 0);
        }
        100% {
            box-shadow: 0 0 0 0 rgba(16, 185, 129, 0);
        }
    }

    /* Action Trigger Button */
    .btn-action-trigger {
        width: 32px;
        height: 32px;
        border-radius: 50%;
        border: none;
        background: transparent;
        transition: background-color 0.2s;
    }

    .btn-action-trigger:hover {
        background-color: var(--bg-light);
    }
</style>
@endsection

@extends('layouts.admin.app')

@section('title', 'إدارة العملاء | نظام كاشير الذكي')

@section('content')
<div class="row">
    <div class="col-12">

        <!-- Page Header -->
        <div class="page-header d-flex flex-column flex-sm-row justify-content-between align-items-start align-items-sm-center gap-3 mt-2 mb-4">
            <div>
                <h1>إدارة العملاء</h1>
                <p class="text-muted">عرض وإدارة قائمة العملاء وتفاصيلهم ومتابعة حسابات المبيعات الآجلة الخاصة بهم.</p>
            </div>
            <a href="{{ route('admin.customers.create') }}" class="btn btn-primary d-flex align-items-center gap-2 px-4 py-2 rounded-pill shadow-sm border-0" style="background-color: var(--primary-color);">
                <i class="fa-solid fa-plus fs-6"></i>
                <span class="fw-bold">إضافة عميل جديد</span>
            </a>
        </div>

        <!-- Filter & Search Card -->
        <div class="card border-0 shadow-sm mb-4">
            <div class="card-body p-3">
                <form action="{{ route('admin.customers.index') }}" method="GET" class="row g-2 align-items-center">
                    <div class="position-relative search-input-wrapper">
                        <input type="text" name="search" class="form-control rounded-pill ps-4 py-2 border-light" value="{{ $search }}" placeholder="ابحث باسم العميل، رقم الهاتف، أو البريد الإلكتروني..." style="background-color: var(--bg-light); border: 1px solid var(--border-color); color: var(--text-main);">
                        <i class="fa-solid fa-magnifying-glass position-absolute text-muted search-icon" style="left: 15px; top: 50%; transform: translateY(-50%);"></i>
                        <div class="spinner-border spinner-border-sm text-primary position-absolute d-none search-spinner" style="left: 15px; top: 50%; transform: translateY(-50%); width: 1rem; height: 1rem;" role="status"></div>
                    </div>
                </form>
            </div>
        </div>

        <!-- Customers List Container -->
        <div id="customers-list-container">
            @include('pages.admin.customers.partials.list')
        </div>

    </div>
</div>
@endsection

@section('scripts')
<script>
    $(document).ready(function() {
        let debounceTimer;
        const searchInput = $('input[name="search"]');
        const container = $('#customers-list-container');
        const searchForm = searchInput.closest('form');

        // Confirmation alert before delete
        $(document).on('submit', '.delete-form', function(e) {
            e.preventDefault();
            const form = this;
            const customerName = $(this).find('.btn-delete-customer').data('customer-name');

            if (confirm(`هل أنت متأكد من رغبتك في حذف العميل "${customerName}"؟ لا يمكن التراجع عن هذه العملية.`)) {
                form.submit();
            }
        });

        // Function to perform AJAX search
        function fetchCustomers(url, searchVal) {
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
                    console.error('Error fetching customers:', xhr);
                },
                complete: function() {
                    container.removeClass('loading-active');
                    $('.search-spinner').addClass('d-none');
                    $('.search-icon').removeClass('d-none');
                }
            });
        }

        searchInput.on('input', function() {
            clearTimeout(debounceTimer);
            const query = $(this).val();

            debounceTimer = setTimeout(function() {
                const currentUrl = window.location.origin + window.location.pathname;
                fetchCustomers(currentUrl, query);
            }, 300);
        });

        searchForm.on('submit', function(e) {
            e.preventDefault();
            clearTimeout(debounceTimer);
            fetchCustomers(window.location.origin + window.location.pathname, searchInput.val());
        });

        $(document).on('click', '#customers-list-container .pagination a', function(e) {
            e.preventDefault();
            const pageUrl = $(this).attr('href');
            if (pageUrl) {
                fetchCustomers(pageUrl);
            }
        });
    });
</script>
@endsection

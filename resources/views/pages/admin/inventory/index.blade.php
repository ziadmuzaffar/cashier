@extends('layouts.admin.app')

@section('title', 'جرد وتقارير المخزون | نظام كاشير الذكي')

@section('styles')
<style>
    .stat-card {
        border-radius: 16px;
        transition: transform 0.3s ease, box-shadow 0.3s ease;
    }
    .stat-card:hover {
        transform: translateY(-5px);
        box-shadow: var(--shadow-lg) !important;
    }
    .gradient-blue {
        background: linear-gradient(135deg, #1e3a8a 0%, #3b82f6 100%);
        color: white;
    }
    .gradient-teal {
        background: linear-gradient(135deg, #0f766e 0%, #14b8a6 100%);
        color: white;
    }
    .gradient-indigo {
        background: linear-gradient(135deg, #4338ca 0%, #6366f1 100%);
        color: white;
    }
    .gradient-purple {
        background: linear-gradient(135deg, #6d28d9 0%, #a855f7 100%);
        color: white;
    }
    .period-btn {
        border-radius: 30px;
        padding: 0.5rem 1.25rem;
        font-weight: 600;
        transition: all 0.2s ease;
    }
    .movement-row {
        border-right: 4px solid var(--border-color);
        transition: all 0.2s ease;
    }
    .movement-row:hover {
        border-right-color: var(--primary-color);
        background-color: rgba(79, 70, 229, 0.03);
    }
    body.dark-mode .movement-row:hover {
        background-color: rgba(255, 255, 255, 0.02);
    }
    .nav-pills .nav-link {
        border-radius: 30px;
        font-weight: 600;
        padding: 0.6rem 1.5rem;
        color: var(--text-muted);
    }
    .nav-pills .nav-link.active {
        background-color: var(--primary-color);
        color: white;
    }
    .stock-row-danger {
        border-right: 4px solid #dc3545 !important;
        background-color: rgba(220, 53, 69, 0.025) !important;
    }
    .stock-row-warning {
        border-right: 4px solid #ffc107 !important;
        background-color: rgba(255, 193, 7, 0.02) !important;
    }
    .stock-row-success {
        border-right: 4px solid #198754 !important;
        background-color: rgba(25, 135, 84, 0.008) !important;
    }
    body.dark-mode .stock-row-danger {
        background-color: rgba(220, 53, 69, 0.05) !important;
    }
    body.dark-mode .stock-row-warning {
        background-color: rgba(255, 193, 7, 0.04) !important;
    }
    body.dark-mode .stock-row-success {
        background-color: rgba(25, 135, 84, 0.015) !important;
    }
</style>
@endsection

@section('content')
<div class="row">
    <div class="col-12">
        
        <!-- Page Header -->
        <div class="page-header d-flex flex-column flex-sm-row justify-content-between align-items-start align-items-sm-center gap-3 mt-2 mb-4">
            <div>
                <h1>جرد وتقارير المخزون</h1>
                <p class="text-muted">مراقبة مستويات المخزون، حركة الأصناف، وإجراء ومراجعة جلسات الجرد الدورية.</p>
            </div>
            <a href="{{ route('admin.inventory.create') }}" class="btn btn-primary d-flex align-items-center gap-2 px-4 py-2 rounded-pill shadow-sm border-0" style="background-color: var(--primary-color);">
                <i class="fa-solid fa-clipboard-check fs-5"></i>
                <span class="fw-bold">بدء جرد مخزني جديد</span>
            </a>
        </div>

        <!-- Filter Card -->
        <div class="card border-0 shadow-sm mb-4">
            <div class="card-body p-4">
                <form action="{{ route('admin.inventory.index') }}" method="GET" id="filter-form" class="row g-3 align-items-end">
                    
                    <!-- Warehouse Filter -->
                    <div class="col-md-3">
                        <label for="warehouse_id" class="form-label fw-bold text-main">المستودع</label>
                        <select name="warehouse_id" id="warehouse_id" class="form-select rounded-pill px-3" style="background-color: var(--bg-light); border: 1px solid var(--border-color); color: var(--text-main);" onchange="this.form.submit()">
                            <option value="">كل المستودعات</option>
                            @foreach($warehouses as $w)
                                <option value="{{ $w->id }}" {{ $warehouseId == $w->id ? 'selected' : '' }}>{{ $w->name }}</option>
                            @endforeach
                        </select>
                    </div>

                    <!-- Period Filter -->
                    <div class="col-md-5">
                        <label class="form-label fw-bold text-main d-block">فترة التقرير والحركة</label>
                        <div class="btn-group w-100" role="group">
                            <input type="radio" class="btn-check" name="period" id="p_today" value="today" {{ $period == 'today' ? 'checked' : '' }} onchange="toggleCustomDates(this.value); this.form.submit();">
                            <label class="btn btn-outline-secondary period-btn" for="p_today">يومي</label>

                            <input type="radio" class="btn-check" name="period" id="p_week" value="week" {{ $period == 'week' ? 'checked' : '' }} onchange="toggleCustomDates(this.value); this.form.submit();">
                            <label class="btn btn-outline-secondary period-btn" for="p_week">أسبوعي</label>

                            <input type="radio" class="btn-check" name="period" id="p_month" value="month" {{ $period == 'month' ? 'checked' : '' }} onchange="toggleCustomDates(this.value); this.form.submit();">
                            <label class="btn btn-outline-secondary period-btn" for="p_month">شهري</label>

                            <input type="radio" class="btn-check" name="period" id="p_year" value="year" {{ $period == 'year' ? 'checked' : '' }} onchange="toggleCustomDates(this.value); this.form.submit();">
                            <label class="btn btn-outline-secondary period-btn" for="p_year">سنوي</label>

                            <input type="radio" class="btn-check" name="period" id="p_custom" value="custom" {{ $period == 'custom' ? 'checked' : '' }} onchange="toggleCustomDates(this.value)">
                            <label class="btn btn-outline-secondary period-btn" for="p_custom">مخصص</label>
                        </div>
                    </div>

                    <!-- Custom Date Fields -->
                    <div class="col-md-4 d-none" id="custom-date-container">
                        <div class="row g-2">
                            <div class="col-6">
                                <label for="start_date" class="form-label small fw-bold text-muted">من تاريخ</label>
                                <input type="date" name="start_date" id="start_date" class="form-control rounded-pill" value="{{ $startDateInput }}" style="background-color: var(--bg-light); border: 1px solid var(--border-color); color: var(--text-main);">
                            </div>
                            <div class="col-6">
                                <label for="end_date" class="form-label small fw-bold text-muted">إلى تاريخ</label>
                                <div class="input-group">
                                    <input type="date" name="end_date" id="end_date" class="form-control rounded-pill" value="{{ $endDateInput }}" style="background-color: var(--bg-light); border: 1px solid var(--border-color); color: var(--text-main);">
                                    <button type="submit" class="btn btn-primary rounded-circle ms-2 d-flex align-items-center justify-content-center" style="width: 38px; height: 38px; background-color: var(--primary-color); border: none;">
                                        <i class="fa-solid fa-arrow-left"></i>
                                    </button>
                                </div>
                            </div>
                        </div>
                    </div>

                </form>
            </div>
        </div>

        <!-- Metrics Cards Grid -->
        <div class="row g-4 mb-4">
            
            <!-- Total Unique Products -->
            <div class="col-md-6 col-lg-3">
                <div class="card stat-card border-0 shadow-sm p-3 gradient-blue">
                    <div class="card-body d-flex justify-content-between align-items-center">
                        <div>
                            <h6 class="text-white text-opacity-75 fw-bold mb-2">أصناف المنتجات</h6>
                            <h2 class="fw-extrabold mb-0">{{ number_format($totalUniqueProducts) }}</h2>
                            <small class="text-white text-opacity-75">صنف فريد مسجل</small>
                        </div>
                        <div class="rounded-circle p-3 bg-white bg-opacity-20">
                            <i class="fa-solid fa-box fs-3"></i>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Total Units in Stock -->
            <div class="col-md-6 col-lg-3">
                <div class="card stat-card border-0 shadow-sm p-3 gradient-teal">
                    <div class="card-body d-flex justify-content-between align-items-center">
                        <div>
                            <h6 class="text-white text-opacity-75 fw-bold mb-2">إجمالي الوحدات بالمخزن</h6>
                            <h2 class="fw-extrabold mb-0">{{ number_format($totalCurrentUnits) }}</h2>
                            <small class="text-white text-opacity-75">قطعة/وحدة حالية</small>
                        </div>
                        <div class="rounded-circle p-3 bg-white bg-opacity-20">
                            <i class="fa-solid fa-boxes-stacked fs-3"></i>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Total Cost Value -->
            <div class="col-md-6 col-lg-3">
                <div class="card stat-card border-0 shadow-sm p-3 gradient-indigo">
                    <div class="card-body d-flex justify-content-between align-items-center">
                        <div>
                            <h6 class="text-white text-opacity-75 fw-bold mb-2">قيمة المخزون بالتكلفة</h6>
                            <h2 class="fw-extrabold mb-0" style="font-size: 1.6rem;">{{ number_format($totalCostValue, 2) }} <span class="fs-6">{{ $currency_symbol }}</span></h2>
                            <small class="text-white text-opacity-75">سعر البيع: {{ number_format($totalSellingValue, 2) }} {{ $currency_symbol }}</small>
                        </div>
                        <div class="rounded-circle p-3 bg-white bg-opacity-20">
                            <i class="fa-solid fa-money-bill-trend-up fs-3"></i>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Expected Profits & Alerts -->
            <div class="col-md-6 col-lg-3">
                <div class="card stat-card border-0 shadow-sm p-3 gradient-purple">
                    <div class="card-body d-flex justify-content-between align-items-center">
                        <div>
                            <h6 class="text-white text-opacity-75 fw-bold mb-2">الأرباح المتوقعة كلياً</h6>
                            <h2 class="fw-extrabold mb-0" style="font-size: 1.6rem;">{{ number_format($expectedProfit, 2) }} <span class="fs-6">{{ $currency_symbol }}</span></h2>
                            <small class="text-white text-opacity-75">
                                @if($lowStockCount > 0)
                                    <span class="badge bg-danger bg-opacity-20 text-white rounded-pill px-2">
                                        <i class="fa-solid fa-triangle-exclamation me-1"></i> {{ $lowStockCount }} أصناف منخفضة!
                                    </span>
                                @else
                                    <span class="text-white-50"><i class="fa-solid fa-circle-check me-1"></i> المخزون سليم وكافٍ</span>
                                @endif
                            </small>
                        </div>
                        <div class="rounded-circle p-3 bg-white bg-opacity-20">
                            <i class="fa-solid fa-chart-line fs-3"></i>
                        </div>
                    </div>
                </div>
            </div>

        </div>

        <div class="row g-4 mb-4">
            
            <!-- Stock Movement Summary (Filer period details) -->
            <div class="col-lg-12">
                <div class="card border-0 shadow-sm">
                    <div class="card-header border-0 bg-transparent pt-4 px-4 d-flex justify-content-between align-items-center">
                        <div>
                            <h5 class="fw-bold text-main mb-0">حركة المخزون الإجمالية للفترة المحددة</h5>
                            <small class="text-muted">من {{ $startDate->format('Y/m/d') }} إلى {{ $endDate->format('Y/m/d') }}</small>
                        </div>
                        <i class="fa-solid fa-arrow-right-arrow-left text-muted fs-4"></i>
                    </div>
                    <div class="card-body p-4">
                        <div class="row g-4 text-center">
                            
                            <!-- Purchases -->
                            <div class="col-md-4 col-lg-2-4">
                                <div class="p-3 movement-row">
                                    <div class="rounded-circle bg-success bg-opacity-10 text-success mx-auto mb-3 d-flex align-items-center justify-content-center" style="width: 48px; height: 48px;">
                                        <i class="fa-solid fa-cart-arrow-down fs-5"></i>
                                    </div>
                                    <h6 class="text-muted fw-semibold small mb-2">المشتريات (الوارد)</h6>
                                    <h4 class="fw-bold text-success mb-1">+{{ number_format($totalPurchasedQty) }} وحدة</h4>
                                    <small class="text-muted">{{ number_format($totalPurchasedVal, 2) }} {{ $currency_symbol }}</small>
                                </div>
                            </div>

                            <!-- Sales -->
                            <div class="col-md-4 col-lg-2-4">
                                <div class="p-3 movement-row">
                                    <div class="rounded-circle bg-danger bg-opacity-10 text-danger mx-auto mb-3 d-flex align-items-center justify-content-center" style="width: 48px; height: 48px;">
                                        <i class="fa-solid fa-receipt fs-5"></i>
                                    </div>
                                    <h6 class="text-muted fw-semibold small mb-2">المبيعات (المنصرف)</h6>
                                    <h4 class="fw-bold text-danger mb-1">-{{ number_format($totalSoldQty) }} وحدة</h4>
                                    <small class="text-muted">{{ number_format($totalSoldVal, 2) }} {{ $currency_symbol }}</small>
                                </div>
                            </div>

                            <!-- Returns -->
                            <div class="col-md-4 col-lg-2-4">
                                <div class="p-3 movement-row">
                                    <div class="rounded-circle bg-info bg-opacity-10 text-info mx-auto mb-3 d-flex align-items-center justify-content-center" style="width: 48px; height: 48px;">
                                        <i class="fa-solid fa-rotate-left fs-5"></i>
                                    </div>
                                    <h6 class="text-muted fw-semibold small mb-2">مرتجع مبيعات (وارد)</h6>
                                    <h4 class="fw-bold text-info mb-1">+{{ number_format($totalReturnedQty) }} وحدة</h4>
                                    <small class="text-muted">{{ number_format($totalReturnedVal, 2) }} {{ $currency_symbol }}</small>
                                </div>
                            </div>

                            <!-- Adjustments (Addition / Subtraction) -->
                            <div class="col-md-6 col-lg-2-4">
                                <div class="p-3 movement-row">
                                    <div class="rounded-circle bg-warning bg-opacity-10 text-warning mx-auto mb-3 d-flex align-items-center justify-content-center" style="width: 48px; height: 48px;">
                                        <i class="fa-solid fa-sliders fs-5"></i>
                                    </div>
                                    <h6 class="text-muted fw-semibold small mb-2">التسويات اليدوية</h6>
                                    <h5 class="fw-bold mb-1 text-success">+{{ number_format($totalAdjustedAdd) }} <span class="text-muted small">إضافة</span></h5>
                                    <h5 class="fw-bold text-danger mb-0">-{{ number_format($totalAdjustedSub) }} <span class="text-muted small">عجز/تلف</span></h5>
                                </div>
                            </div>

                            <!-- Transfers (In / Out) -->
                            <div class="col-md-6 col-lg-2-4">
                                <div class="p-3 movement-row border-0">
                                    <div class="rounded-circle bg-indigo bg-opacity-10 text-indigo mx-auto mb-3 d-flex align-items-center justify-content-center" style="width: 48px; height: 48px;">
                                        <i class="fa-solid fa-exchange-alt fs-5"></i>
                                    </div>
                                    <h6 class="text-muted fw-semibold small mb-2">تحويلات المستودعات</h6>
                                    <h5 class="fw-bold text-indigo mb-1">+{{ number_format($totalTransfersInQty) }} <span class="text-muted small">وارد</span></h5>
                                    <h5 class="fw-bold text-orange mb-0">-{{ number_format($totalTransfersOutQty) }} <span class="text-muted small">صادر</span></h5>
                                </div>
                            </div>

                        </div>
                    </div>
                </div>
            </div>

        </div>

        <!-- Details Tab System -->
        <div class="card border-0 shadow-sm mb-4">
            <div class="card-header border-0 bg-transparent pt-4 px-4 pb-0">
                <ul class="nav nav-pills" id="inventoryTab" role="tablist">
                    <li class="nav-item" role="presentation">
                        <button class="nav-link active" id="stock-list-tab" data-bs-toggle="tab" data-bs-target="#stock-list" type="button" role="tab" aria-controls="stock-list" aria-selected="true">
                            <i class="fa-solid fa-warehouse me-2"></i> حالة المخزون التفصيلية
                        </button>
                    </li>
                    <li class="nav-item" role="presentation">
                        <button class="nav-link" id="audit-history-tab" data-bs-toggle="tab" data-bs-target="#audit-history" type="button" role="tab" aria-controls="audit-history" aria-selected="false">
                            <i class="fa-solid fa-history me-2"></i> سجل جلسات الجرد المكتملة
                        </button>
                    </li>
                </ul>
            </div>
            
            <div class="card-body p-4">
                <div class="tab-content" id="inventoryTabContent">
                    
                    <!-- Tab 1: Current Stock List -->
                    <div class="tab-pane fade show active" id="stock-list" role="tabpanel" aria-labelledby="stock-list-tab">
                        
                        <!-- Search Table Input -->
                        <div class="row g-2 mb-3">
                            <div class="col-md-4">
                                <div class="input-group">
                                    <span class="input-group-text bg-light border-light text-muted"><i class="fa-solid fa-magnifying-glass"></i></span>
                                    <input type="text" id="stock-search" class="form-control bg-light border-light" placeholder="بحث سريع في المخزون الحركي...">
                                </div>
                            </div>
                        </div>

                        <!-- Stock Alerts Summary Banners -->
                        @php
                            $redStocks = $productsStock->filter(fn($s) => $s->quantity <= $s->minimum_quantity);
                            $yellowStocks = $productsStock->filter(fn($s) => $s->quantity > $s->minimum_quantity && $s->quantity <= ($s->minimum_quantity * 1.5 > 0 ? $s->minimum_quantity * 1.5 : 5));
                        @endphp

                        @if($redStocks->isNotEmpty())
                        <div class="alert alert-danger border-0 shadow-sm d-flex flex-column gap-2 mb-3 animate-fade-in" role="alert" style="border-right: 5px solid #ef4444 !important; background-color: rgba(239, 68, 68, 0.08); color: #7f1d1d; border-radius: 12px;">
                            <div class="d-flex align-items-center gap-2">
                                <i class="fa-solid fa-triangle-exclamation fs-4 text-danger animate-pulse"></i>
                                <h6 class="fw-bold mb-0">تحذير هام: المنتجات التالية وصلت للكمية المحددة أو نفذت من المخزون وتحتاج لإعادة طلب!</h6>
                            </div>
                            <div class="row g-2 mt-1 px-4">
                                @foreach($redStocks as $rs)
                                    <div class="col-md-4 col-sm-6">
                                        <div class="d-flex align-items-center justify-content-between p-2 rounded border border-danger border-opacity-10 shadow-sm" style="background-color: var(--card-bg); font-size: 0.85rem;">
                                            <div class="d-flex align-items-center gap-2 text-danger">
                                                <i class="fa-solid fa-box-open text-danger text-opacity-75"></i>
                                                <span class="fw-bold text-truncate" style="max-width: 150px;">{{ $rs->product->name }}</span>
                                            </div>
                                            <span class="badge bg-danger rounded-pill">{{ $rs->quantity }} قطعة</span>
                                        </div>
                                    </div>
                                @endforeach
                            </div>
                        </div>
                        @endif

                        @if($yellowStocks->isNotEmpty())
                        <div class="alert alert-warning border-0 shadow-sm d-flex flex-column gap-2 mb-3 animate-fade-in" role="alert" style="border-right: 5px solid #f59e0b !important; background-color: rgba(245, 158, 11, 0.08); color: #78350f; border-radius: 12px;">
                            <div class="d-flex align-items-center gap-2">
                                <i class="fa-solid fa-circle-exclamation fs-4 text-warning"></i>
                                <h6 class="fw-bold mb-0">تنبيه: المنتجات التالية اقتربت من الحد الأدنى للمخزون (مقربة):</h6>
                            </div>
                            <div class="row g-2 mt-1 px-4">
                                @foreach($yellowStocks as $ys)
                                    <div class="col-md-4 col-sm-6">
                                        <div class="d-flex align-items-center justify-content-between p-2 rounded border border-warning border-opacity-10 shadow-sm" style="background-color: var(--card-bg); font-size: 0.85rem;">
                                            <div class="d-flex align-items-center gap-2 text-warning">
                                                <i class="fa-solid fa-box text-warning text-opacity-75"></i>
                                                <span class="fw-bold text-truncate" style="max-width: 150px;">{{ $ys->product->name }}</span>
                                            </div>
                                            <span class="badge bg-warning text-dark rounded-pill">{{ $ys->quantity }} قطعة</span>
                                        </div>
                                    </div>
                                @endforeach
                            </div>
                        </div>
                        @endif

                        <div class="table-responsive">
                            <table class="table table-hover align-middle" id="stock-table">
                                <thead class="table-light">
                                    <tr>
                                        <th>المنتج</th>
                                        <th>الترميز (SKU)</th>
                                        <th>التصنيف</th>
                                        <th>المستودع</th>
                                        <th class="text-center">الكمية الحالية</th>
                                        <th>سعر التكلفة</th>
                                        <th>سعر البيع</th>
                                        <th>إجمالي التكلفة</th>
                                        <th>حالة المخزون</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @forelse($productsStock as $stockRecord)
                                        @php
                                            $prod = $stockRecord->product;
                                            $isRed = $stockRecord->quantity <= $stockRecord->minimum_quantity;
                                            $isYellow = !$isRed && ($stockRecord->quantity <= ($stockRecord->minimum_quantity * 1.5 > 0 ? $stockRecord->minimum_quantity * 1.5 : 5));
                                            $isGreen = !$isRed && !$isYellow;
                                        @endphp
                                        <tr class="stock-row @if($isRed) stock-row-danger @elseif($isYellow) stock-row-warning @else stock-row-success @endif">
                                            <td>
                                                <div class="d-flex align-items-center gap-2">
                                                    @if($prod->image_path)
                                                        <img src="{{ asset('storage/' . $prod->image_path) }}" alt="" class="rounded" style="width: 32px; height: 32px; object-fit: cover;">
                                                    @else
                                                        <div class="rounded bg-light text-muted d-flex align-items-center justify-content-center" style="width: 32px; height: 32px;">
                                                            <i class="fa-solid fa-box-open small"></i>
                                                        </div>
                                                    @endif
                                                    <span class="fw-bold text-main text-search">{{ $prod->name }}</span>
                                                </div>
                                            </td>
                                            <td class="text-muted text-search">{{ $prod->sku }}</td>
                                            <td><span class="badge bg-light text-dark rounded-pill">{{ $prod->category->name ?? 'غير مصنف' }}</span></td>
                                            <td class="text-muted">{{ $stockRecord->warehouse->name ?? '-' }}</td>
                                            <td class="text-center fw-bold text-main">{{ number_format($stockRecord->quantity) }}</td>
                                            <td class="text-muted">{{ number_format($prod->cost_price, 2) }} {{ $currency_symbol }}</td>
                                            <td class="text-muted">{{ number_format($prod->selling_price, 2) }} {{ $currency_symbol }}</td>
                                            <td class="fw-semibold text-main">{{ number_format($stockRecord->quantity * $prod->cost_price, 2) }} {{ $currency_symbol }}</td>
                                            <td>
                                                @if($isRed)
                                                    <span class="badge bg-danger bg-opacity-10 text-danger rounded-pill px-2 py-1"><i class="fa-solid fa-triangle-exclamation me-1"></i> تحذير: وصلت الكمية للحد المحدد!</span>
                                                @elseif($isYellow)
                                                    <span class="badge bg-warning bg-opacity-10 text-warning rounded-pill px-2 py-1"><i class="fa-solid fa-circle-exclamation me-1"></i> مقترب من الحد الأدنى</span>
                                                @else
                                                    <span class="badge bg-success bg-opacity-10 text-success rounded-pill px-2 py-1"><i class="fa-solid fa-check-circle me-1"></i> المخزون مليء وكافٍ</span>
                                                @endif
                                            </td>
                                        </tr>
                                    @empty
                                        <tr>
                                            <td colspan="9" class="text-center py-4 text-muted">لا يوجد منتجات مسجلة في المخزون المختار.</td>
                                        </tr>
                                    @endforelse
                                </tbody>
                            </table>
                        </div>
                    </div>

                    <!-- Tab 2: Inventory Audits History -->
                    <div class="tab-pane fade" id="audit-history" role="tabpanel" aria-labelledby="audit-history-tab">
                        <div class="table-responsive">
                            <table class="table table-hover align-middle">
                                <thead class="table-light">
                                    <tr>
                                        <th>رقم الجرد</th>
                                        <th>تاريخ الجلسة</th>
                                        <th>المستودع</th>
                                        <th>مسؤول الجرد</th>
                                        <th class="text-center">الأصناف المفحوصة</th>
                                        <th class="text-center">فارق الكميات</th>
                                        <th>القيمة المالية للفارق</th>
                                        <th>الملاحظات</th>
                                        <th class="text-end">العمليات</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @forelse($completedAudits as $audit)
                                        <tr>
                                            <td class="fw-bold">#{{ $audit->id }}</td>
                                            <td>{{ $audit->audit_date->format('Y/m/d') }}</td>
                                            <td class="text-muted">{{ $audit->warehouse->name ?? '-' }}</td>
                                            <td><span class="text-main"><i class="fa-solid fa-user-circle text-muted me-1"></i> {{ $audit->user->name ?? '-' }}</span></td>
                                            <td class="text-center">{{ number_format($audit->total_items_counted) }} صنف</td>
                                            <td class="text-center">
                                                @if($audit->total_discrepancy_qty > 0)
                                                    <span class="text-success fw-bold">+{{ number_format($audit->total_discrepancy_qty) }}</span>
                                                @elseif($audit->total_discrepancy_qty < 0)
                                                    <span class="text-danger fw-bold">{{ number_format($audit->total_discrepancy_qty) }}</span>
                                                @else
                                                    <span class="text-muted">مطابق (0)</span>
                                                @endif
                                            </td>
                                            <td>
                                                @if($audit->total_discrepancy_value > 0)
                                                    <span class="badge bg-success bg-opacity-10 text-success px-3 py-2 rounded-pill fw-bold">فائض: +{{ number_format($audit->total_discrepancy_value, 2) }} {{ $currency_symbol }}</span>
                                                @elseif($audit->total_discrepancy_value < 0)
                                                    <span class="badge bg-danger bg-opacity-10 text-danger px-3 py-2 rounded-pill fw-bold">عجز: {{ number_format($audit->total_discrepancy_value, 2) }} {{ $currency_symbol }}</span>
                                                @else
                                                    <span class="badge bg-light text-muted px-3 py-2 rounded-pill">مطابق (0.00 {{ $currency_symbol }})</span>
                                                @endif
                                            </td>
                                            <td class="text-muted small" title="{{ $audit->notes }}">{{ Str::limit($audit->notes, 35, '...') }}</td>
                                            <td class="text-end">
                                                <a href="{{ route('admin.inventory.show', $audit->id) }}" class="btn btn-sm btn-outline-primary rounded-pill px-3">
                                                    <i class="fa-solid fa-eye me-1"></i> عرض التفاصيل
                                                </a>
                                            </td>
                                        </tr>
                                    @empty
                                        <tr>
                                            <td colspan="9" class="text-center py-4 text-muted">لم يتم العثور على أي جلسات جرد مسجلة خلال هذه الفترة.</td>
                                        </tr>
                                    @endforelse
                                </tbody>
                            </table>
                        </div>
                    </div>

                </div>
            </div>
        </div>

    </div>
</div>
@endsection

@section('scripts')
<script>
    function toggleCustomDates(period) {
        const container = document.getElementById('custom-date-container');
        if (period === 'custom') {
            container.classList.remove('d-none');
        } else {
            container.classList.add('d-none');
        }
    }

    // Toggle on load if custom was selected
    document.addEventListener('DOMContentLoaded', function() {
        const activePeriod = document.querySelector('input[name="period"]:checked');
        if (activePeriod && activePeriod.value === 'custom') {
            toggleCustomDates('custom');
        }

        // Live table search logic
        const searchInput = document.getElementById('stock-search');
        if (searchInput) {
            searchInput.addEventListener('input', function() {
                const term = this.value.toLowerCase().trim();
                const rows = document.querySelectorAll('.stock-row');
                
                rows.forEach(row => {
                    const searchableElements = row.querySelectorAll('.text-search');
                    let matchFound = false;
                    
                    searchableElements.forEach(elem => {
                        if (elem.textContent.toLowerCase().includes(term)) {
                            matchFound = true;
                        }
                    });

                    if (matchFound) {
                        row.style.setProperty('display', '', 'important');
                    } else {
                        row.style.setProperty('display', 'none', 'important');
                    }
                });
            });
        }
    });
</script>
@endsection

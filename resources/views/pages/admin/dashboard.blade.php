@extends('layouts.admin.app')

@section('title', 'لوحة التحكم | نظام الكاشير الذكي')

@section('styles')
<style>
    .stat-card {
        border: none;
        border-radius: 16px;
        transition: transform 0.3s ease, box-shadow 0.3s ease;
        overflow: hidden;
        position: relative;
        background-color: var(--card-bg);
    }
    .stat-card::before {
        content: '';
        position: absolute;
        top: 0;
        right: 0;
        width: 6px;
        height: 100%;
    }
    .stat-card.sales::before { background: var(--primary-color); }
    .stat-card.purchases::before { background: var(--secondary-color); }
    .stat-card.expenses::before { background: #ef4444; }
    .stat-card.profit::before { background: #10b981; }
    .stat-card.loss::before { background: #f59e0b; }
    
    .stat-icon {
        width: 52px;
        height: 52px;
        border-radius: 14px;
        display: flex;
        align-items: center;
        justify-content: center;
        font-size: 1.45rem;
        transition: transform 0.3s ease;
    }
    .stat-card:hover .stat-icon {
        transform: scale(1.1);
    }
    
    .stat-card.sales .stat-icon { background: rgba(79, 70, 229, 0.1); color: var(--primary-color); }
    .stat-card.purchases .stat-icon { background: rgba(14, 165, 233, 0.1); color: var(--secondary-color); }
    .stat-card.expenses .stat-icon { background: rgba(239, 68, 68, 0.1); color: #ef4444; }
    .stat-card.profit .stat-icon { background: rgba(16, 185, 129, 0.1); color: #10b981; }
    .stat-card.loss .stat-icon { background: rgba(245, 158, 11, 0.1); color: #f59e0b; }

    .dashboard-table th {
        font-weight: 700;
        color: var(--text-muted);
        border-bottom: 2px solid var(--border-color) !important;
        font-size: 0.85rem;
        padding-bottom: 10px;
    }
    
    .dashboard-table td {
        vertical-align: middle;
        border-bottom: 1px solid var(--border-color);
        color: var(--text-main);
        padding: 12px 8px;
    }
    
    .chart-container {
        position: relative;
        height: 320px;
        width: 100%;
    }
</style>
@endsection

@section('content')
<div class="row align-items-center mb-4">
    <div class="col-md-6 col-12">
        <h1 class="h3 fw-bold mb-1">لوحة التحكم والتحليلات</h1>
        <p class="text-muted mb-0">مرحباً بك مجدداً، {{ auth()->user()->name }} 👋 | نظرة شاملة على أداء نظام الكاشير.</p>
    </div>
    
    <!-- Date Range Picker Form -->
    <div class="col-md-6 col-12 text-md-end mt-3 mt-md-0">
        <form method="GET" action="{{ route('admin.dashboard') }}" id="filter-form" class="d-inline-flex gap-2 flex-wrap justify-content-md-end justify-content-start align-items-center">
            <select name="range" id="range-select" class="form-select border-0 shadow-sm" style="width: auto; border-radius: 10px; font-weight: 600; padding: 0.5rem 2.5rem 0.5rem 1.25rem;">
                <option value="today" {{ $range === 'today' ? 'selected' : '' }}>اليوم (النشاط الحالي)</option>
                <option value="yesterday" {{ $range === 'yesterday' ? 'selected' : '' }}>أمس</option>
                <option value="last_7_days" {{ $range === 'last_7_days' ? 'selected' : '' }}>آخر 7 أيام</option>
                <option value="last_30_days" {{ $range === 'last_30_days' ? 'selected' : '' }}>آخر 30 يوم</option>
                <option value="this_month" {{ $range === 'this_month' ? 'selected' : '' }}>هذا الشهر</option>
                <option value="this_year" {{ $range === 'this_year' ? 'selected' : '' }}>هذه السنة</option>
                <option value="all_time" {{ $range === 'all_time' ? 'selected' : '' }}>كل الأوقات</option>
                <option value="custom" {{ $range === 'custom' ? 'selected' : '' }}>فترة مخصصة...</option>
            </select>
            
            <div id="custom-dates-picker" class="d-none align-items-center gap-2">
                <input type="date" name="start_date" id="start-date-input" value="{{ $start_date_input }}" class="form-control border-0 shadow-sm" style="border-radius: 10px; font-size: 0.85rem;">
                <span class="text-muted small">إلى</span>
                <input type="date" name="end_date" id="end-date-input" value="{{ $end_date_input }}" class="form-control border-0 shadow-sm" style="border-radius: 10px; font-size: 0.85rem;">
            </div>
            
            <button type="submit" class="btn btn-primary px-3 shadow-sm border-0 d-flex align-items-center gap-1" style="border-radius: 10px; background-color: var(--primary-color); height: 38px;">
                <i class="fa-solid fa-filter fs-6"></i>
                <span>تحديث</span>
            </button>
        </form>
    </div>
</div>

<!-- TOP KPI CARDS (Financials) -->
<div class="row g-3 mb-4">
    <!-- Card 1: Sales -->
    <div class="col-xl-3 col-md-6 col-12">
        <div class="card stat-card sales p-3 shadow-sm h-100">
            <div class="d-flex align-items-center justify-content-between mb-3">
                <div>
                    <span class="text-muted fw-bold d-block mb-1" style="font-size: 0.85rem;">إجمالي المبيعات</span>
                    <h3 class="fw-bold mb-0 text-main" style="font-size: 1.4rem;">{{ number_format($totalSales, 2) }} <span class="small fw-normal text-muted" style="font-size: 0.75rem;">{{ $currency_symbol }}</span></h3>
                </div>
                <div class="stat-icon">
                    <i class="fa-solid fa-receipt"></i>
                </div>
            </div>
            <div class="pt-2 border-top d-flex justify-content-between align-items-center" style="font-size: 0.75rem;">
                <span class="text-danger fw-bold"><i class="fa-solid fa-rotate-left me-1"></i>المرتجع: {{ number_format($totalRefunds, 2) }}</span>
                <span class="text-success fw-bold"><i class="fa-solid fa-calculator me-1"></i>الصافي: {{ number_format($netSales, 2) }}</span>
            </div>
        </div>
    </div>
    
    <!-- Card 2: Purchases -->
    <div class="col-xl-3 col-md-6 col-12">
        <div class="card stat-card purchases p-3 shadow-sm h-100">
            <div class="d-flex align-items-center justify-content-between mb-3">
                <div>
                    <span class="text-muted fw-bold d-block mb-1" style="font-size: 0.85rem;">إجمالي المشتريات</span>
                    <h3 class="fw-bold mb-0 text-main" style="font-size: 1.4rem;">{{ number_format($totalPurchases, 2) }} <span class="small fw-normal text-muted" style="font-size: 0.75rem;">{{ $currency_symbol }}</span></h3>
                </div>
                <div class="stat-icon">
                    <i class="fa-solid fa-shopping-cart"></i>
                </div>
            </div>
            <div class="pt-2 border-top text-muted" style="font-size: 0.75rem;">
                <i class="fa-solid fa-truck-loading me-1"></i>إجمالي الفواتير الصادرة للموردين
            </div>
        </div>
    </div>
    
    <!-- Card 3: Expenses -->
    <div class="col-xl-3 col-md-6 col-12">
        <div class="card stat-card expenses p-3 shadow-sm h-100">
            <div class="d-flex align-items-center justify-content-between mb-3">
                <div>
                    <span class="text-muted fw-bold d-block mb-1" style="font-size: 0.85rem;">إجمالي المصاريف</span>
                    <h3 class="fw-bold mb-0 text-main" style="font-size: 1.4rem;">{{ number_format($totalExpenses, 2) }} <span class="small fw-normal text-muted" style="font-size: 0.75rem;">{{ $currency_symbol }}</span></h3>
                </div>
                <div class="stat-icon">
                    <i class="fa-solid fa-money-bill-wave"></i>
                </div>
            </div>
            <div class="pt-2 border-top text-muted" style="font-size: 0.75rem;">
                <i class="fa-solid fa-list-check me-1"></i>إجمالي السندات المصروفة: {{ $expensesCount }} سنداً
            </div>
        </div>
    </div>
    
    <!-- Card 4: Net Profit -->
    <div class="col-xl-3 col-md-6 col-12">
        <div class="card stat-card {{ $netProfit >= 0 ? 'profit' : 'loss' }} p-3 shadow-sm h-100">
            <div class="d-flex align-items-center justify-content-between mb-3">
                <div>
                    <span class="text-muted fw-bold d-block mb-1" style="font-size: 0.85rem;">صافي الأرباح</span>
                    <h3 class="fw-bold mb-0 {{ $netProfit >= 0 ? 'text-success' : 'text-danger' }}" style="font-size: 1.4rem;">
                        {{ $netProfit >= 0 ? '+' : '' }}{{ number_format($netProfit, 2) }} 
                        <span class="small fw-normal text-muted" style="font-size: 0.75rem;">{{ $currency_symbol }}</span>
                    </h3>
                </div>
                <div class="stat-icon">
                    <i class="fa-solid {{ $netProfit >= 0 ? 'fa-sack-dollar' : 'fa-triangle-exclamation' }}"></i>
                </div>
            </div>
            <div class="pt-2 border-top d-flex justify-content-between align-items-center text-muted" style="font-size: 0.75rem;">
                <span>الهامش: <b class="{{ $netProfit >= 0 ? 'text-success' : 'text-danger' }}">{{ $netSales > 0 ? number_format(($netProfit / $netSales) * 100, 1) : 0 }}%</b></span>
                <span>تكلفة المبيعات: {{ number_format($cogs, 2) }}</span>
            </div>
        </div>
    </div>
</div>

<!-- SECONDARY KPI CARDS (Debts & Operations) -->
<div class="row g-3 mb-4">
    <!-- Products count -->
    <div class="col-xl-3 col-sm-6 col-12">
        <div class="card border-0 shadow-sm p-3 d-flex flex-row align-items-center justify-content-between" style="border-radius: 12px; background-color: var(--card-bg);">
            <div class="d-flex align-items-center gap-3">
                <div class="bg-primary bg-opacity-10 text-primary rounded p-3 d-flex align-items-center justify-content-center" style="width: 50px; height: 50px;">
                    <i class="fa-solid fa-box fs-4"></i>
                </div>
                <div>
                    <span class="text-muted small d-block mb-0">إجمالي المنتجات</span>
                    <span class="fw-bold fs-5 text-main">{{ number_format($productsCount) }} صنف</span>
                </div>
            </div>
            <a href="{{ route('admin.products.index') }}" class="text-muted" title="عرض الكل"><i class="fa-solid fa-chevron-left"></i></a>
        </div>
    </div>

    <!-- Customers count -->
    <div class="col-xl-3 col-sm-6 col-12">
        <div class="card border-0 shadow-sm p-3 d-flex flex-row align-items-center justify-content-between" style="border-radius: 12px; background-color: var(--card-bg);">
            <div class="d-flex align-items-center gap-3">
                <div class="bg-info bg-opacity-10 text-info rounded p-3 d-flex align-items-center justify-content-center" style="width: 50px; height: 50px;">
                    <i class="fa-solid fa-users fs-4"></i>
                </div>
                <div>
                    <span class="text-muted small d-block mb-0">إجمالي العملاء</span>
                    <span class="fw-bold fs-5 text-main">{{ number_format($customersCount) }} عميل</span>
                </div>
            </div>
            <a href="{{ route('admin.customers.index') }}" class="text-muted" title="عرض الكل"><i class="fa-solid fa-chevron-left"></i></a>
        </div>
    </div>

    <!-- Customer Debts -->
    <div class="col-xl-3 col-sm-6 col-12">
        <div class="card border-0 shadow-sm p-3 d-flex flex-row align-items-center justify-content-between" style="border-radius: 12px; background-color: var(--card-bg);">
            <div class="d-flex align-items-center gap-3">
                <div class="bg-warning bg-opacity-10 text-warning rounded p-3 d-flex align-items-center justify-content-center" style="width: 50px; height: 50px;">
                    <i class="fa-solid fa-hand-holding-dollar fs-4"></i>
                </div>
                <div>
                    <span class="text-muted small d-block mb-0">ديون العملاء (لنا)</span>
                    <span class="fw-bold fs-6 text-main text-truncate" style="max-width: 150px; display: inline-block;">{{ number_format($customerDebts, 2) }}</span>
                </div>
            </div>
            <a href="{{ route('admin.debts.index') }}" class="text-muted" title="عرض التحصيل"><i class="fa-solid fa-chevron-left"></i></a>
        </div>
    </div>

    <!-- Supplier Debts -->
    <div class="col-xl-3 col-sm-6 col-12">
        <div class="card border-0 shadow-sm p-3 d-flex flex-row align-items-center justify-content-between" style="border-radius: 12px; background-color: var(--card-bg);">
            <div class="d-flex align-items-center gap-3">
                <div class="bg-danger bg-opacity-10 text-danger rounded p-3 d-flex align-items-center justify-content-center" style="width: 50px; height: 50px;">
                    <i class="fa-solid fa-truck fs-4"></i>
                </div>
                <div>
                    <span class="text-muted small d-block mb-0">ديون الموردين (علينا)</span>
                    <span class="fw-bold fs-6 text-main text-truncate" style="max-width: 150px; display: inline-block;">{{ number_format($supplierDebts, 2) }}</span>
                </div>
            </div>
            <a href="{{ route('admin.debts.index') }}" class="text-muted" title="عرض السداد"><i class="fa-solid fa-chevron-left"></i></a>
        </div>
    </div>
</div>

<!-- CHARTS SECTION -->
<div class="row g-4 mb-4">
    <!-- Trend Chart -->
    <div class="col-xl-8 col-12">
        <div class="card border-0 shadow-sm p-4 h-100" style="border-radius: 16px; background-color: var(--card-bg);">
            <div class="d-flex justify-content-between align-items-center mb-3">
                <h5 class="fw-bold text-main mb-0"><i class="fa-solid fa-chart-line text-primary me-2"></i>حركة المبيعات والمشتريات</h5>
                <span class="badge bg-light text-muted p-2" style="font-size: 0.75rem;">تجميع تلقائي للفترة</span>
            </div>
            <div class="chart-container">
                <canvas id="trendChart"></canvas>
            </div>
        </div>
    </div>

    <!-- Expense Doughnut -->
    <div class="col-xl-4 col-12">
        <div class="card border-0 shadow-sm p-4 h-100" style="border-radius: 16px; background-color: var(--card-bg);">
            <h5 class="fw-bold text-main mb-4"><i class="fa-solid fa-chart-pie text-danger me-2"></i>توزيع المصاريف حسب التصنيف</h5>
            <div class="chart-container d-flex align-items-center justify-content-center">
                @if(count($expenseStats) > 0)
                    <canvas id="expensesChart"></canvas>
                @else
                    <div class="text-center py-5">
                        <i class="fa-solid fa-money-bill-transfer fs-1 text-muted mb-3 opacity-25"></i>
                        <p class="text-muted mb-0">لا توجد مصاريف مسجلة في هذه الفترة</p>
                    </div>
                @endif
            </div>
        </div>
    </div>
</div>

<!-- RECENT RECORDS & TABLES -->
<div class="row g-4 mb-4">
    <!-- Top Products -->
    <div class="col-xl-4 col-md-6 col-12">
        <div class="card border-0 shadow-sm p-3 h-100" style="border-radius: 12px; background-color: var(--card-bg);">
            <div class="d-flex justify-content-between align-items-center mb-3 pb-2 border-bottom">
                <h6 class="fw-bold text-main mb-0"><i class="fa-solid fa-fire text-warning me-2"></i>الأصناف الأكثر مبيعاً</h6>
                <span class="badge bg-warning bg-opacity-10 text-warning px-2 py-1" style="font-size: 0.7rem;">الأعلى طلباً</span>
            </div>
            @if(count($topProducts) > 0)
                <div class="table-responsive">
                    <table class="table table-borderless dashboard-table mb-0" style="font-size: 0.85rem;">
                        <thead>
                            <tr>
                                <th>اسم الصنف</th>
                                <th class="text-center">الكمية</th>
                                <th class="text-end">الإيراد</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach($topProducts as $item)
                            <tr>
                                <td class="fw-semibold text-main">{{ $item->product_name }}</td>
                                <td class="text-center">
                                    <span class="badge bg-secondary bg-opacity-10 text-dark rounded-pill px-2 py-1" style="font-size: 0.75rem;">
                                        {{ number_format($item->total_quantity) }}
                                    </span>
                                </td>
                                <td class="text-end fw-bold text-primary">{{ number_format($item->total_revenue, 2) }}</td>
                            </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            @else
                <div class="text-center py-5">
                    <i class="fa-solid fa-box-open fs-2 text-muted mb-2 opacity-25"></i>
                    <p class="text-muted mb-0">لا توجد مبيعات في هذه الفترة</p>
                </div>
            @endif
        </div>
    </div>

    <!-- Recent Sales -->
    <div class="col-xl-4 col-md-6 col-12">
        <div class="card border-0 shadow-sm p-3 h-100" style="border-radius: 12px; background-color: var(--card-bg);">
            <div class="d-flex justify-content-between align-items-center mb-3 pb-2 border-bottom">
                <h6 class="fw-bold text-main mb-0"><i class="fa-solid fa-file-invoice-dollar text-primary me-2"></i>أحدث الفواتير المسجلة</h6>
                <a href="{{ route('admin.sales.index') }}" class="text-primary small text-decoration-none fw-semibold">عرض الكل</a>
            </div>
            @if(count($recentSales) > 0)
                <div class="table-responsive">
                    <table class="table table-borderless dashboard-table mb-0" style="font-size: 0.85rem;">
                        <thead>
                            <tr>
                                <th>رقم الفاتورة</th>
                                <th>العميل</th>
                                <th class="text-end">المبلغ</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach($recentSales as $sale)
                            <tr>
                                <td>
                                    <a href="{{ route('admin.sales.show', $sale->id) }}" class="fw-bold text-decoration-none text-primary">
                                        {{ $sale->invoice_number }}
                                    </a>
                                </td>
                                <td>{{ $sale->customer->name ?? 'زبون نقدي' }}</td>
                                <td class="text-end fw-semibold text-main">{{ number_format($sale->total_amount, 2) }}</td>
                            </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            @else
                <div class="text-center py-5">
                    <i class="fa-solid fa-receipt fs-2 text-muted mb-2 opacity-25"></i>
                    <p class="text-muted mb-0">لا توجد فواتير مبيعات بعد</p>
                </div>
            @endif
        </div>
    </div>

    <!-- Low Stock alerts -->
    <div class="col-xl-4 col-12">
        <div class="card border-0 shadow-sm p-3 h-100" style="border-radius: 12px; background-color: var(--card-bg);">
            <div class="d-flex justify-content-between align-items-center mb-3 pb-2 border-bottom">
                <h6 class="fw-bold text-danger mb-0"><i class="fa-solid fa-triangle-exclamation text-danger me-2"></i>تنبيهات انخفاض المخزون</h6>
                <a href="{{ route('admin.inventory.index') }}" class="badge bg-danger bg-opacity-10 text-danger px-2 py-1 text-decoration-none">{{ $lowStockCount }} تنبيه</a>
            </div>
            @if(count($lowStockItems) > 0)
                <div class="table-responsive">
                    <table class="table table-borderless dashboard-table mb-0" style="font-size: 0.85rem;">
                        <thead>
                            <tr>
                                <th>المنتج</th>
                                <th>المستودع</th>
                                <th class="text-center">المتوفر</th>
                                <th class="text-center">الحد</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach($lowStockItems as $item)
                            <tr>
                                <td class="fw-semibold text-main">{{ $item->product->name ?? 'منتج محذوف' }}</td>
                                <td class="text-muted" style="font-size: 0.75rem;">{{ $item->warehouse->name ?? 'مستودع عام' }}</td>
                                <td class="text-center text-danger fw-bold bg-danger bg-opacity-10 rounded-pill px-1">{{ $item->quantity }}</td>
                                <td class="text-center text-muted">{{ $item->minimum_quantity }}</td>
                            </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            @else
                <div class="text-center py-5">
                    <i class="fa-solid fa-circle-check fs-2 text-success mb-2 opacity-25"></i>
                    <p class="text-muted mb-0">جميع المنتجات متوفرة بكميات كافية</p>
                </div>
            @endif
        </div>
    </div>
</div>
@endsection

@section('scripts')
<script>
    $(document).ready(function() {
        // Toggle custom date picker fields based on range value
        function checkRange(val) {
            if (val === 'custom') {
                $('#custom-dates-picker').removeClass('d-none').addClass('d-flex');
            } else {
                $('#custom-dates-picker').removeClass('d-flex').addClass('d-none');
            }
        }
        
        // Check initial state
        checkRange($('#range-select').val());
        
        // Listen for changes
        $('#range-select').change(function() {
            checkRange($(this).val());
            if ($(this).val() !== 'custom') {
                $('#filter-form').submit();
            }
        });

        // Theme and charts customization helper
        function getChartColors(isDark) {
            return {
                gridColor: isDark ? 'rgba(255, 255, 255, 0.08)' : 'rgba(0, 0, 0, 0.05)',
                textColor: isDark ? '#94a3b8' : '#64748b',
                salesColor: 'rgba(79, 70, 229, 1)',
                salesFill: 'rgba(79, 70, 229, 0.1)',
                purchasesColor: 'rgba(14, 165, 233, 1)',
                purchasesFill: 'rgba(14, 165, 233, 0.1)'
            };
        }

        let isDarkMode = $('body').hasClass('dark-mode');
        let chartColors = getChartColors(isDarkMode);

        // --- TREND CHART ---
        const trendCtx = document.getElementById('trendChart').getContext('2d');
        
        const labels = @json($labels);
        const salesTrendData = @json($salesTrend);
        const purchasesTrendData = @json($purchasesTrend);
        
        // Gradients
        let salesGradient = trendCtx.createLinearGradient(0, 0, 0, 300);
        salesGradient.addColorStop(0, 'rgba(79, 70, 229, 0.35)');
        salesGradient.addColorStop(1, 'rgba(79, 70, 229, 0.0)');

        let purchasesGradient = trendCtx.createLinearGradient(0, 0, 0, 300);
        purchasesGradient.addColorStop(0, 'rgba(14, 165, 233, 0.35)');
        purchasesGradient.addColorStop(1, 'rgba(14, 165, 233, 0.0)');

        let trendChart = new Chart(trendCtx, {
            type: 'line',
            data: {
                labels: labels,
                datasets: [
                    {
                        label: 'المبيعات',
                        data: salesTrendData,
                        borderColor: chartColors.salesColor,
                        backgroundColor: salesGradient,
                        borderWidth: 3,
                        fill: true,
                        tension: 0.3,
                        pointBackgroundColor: chartColors.salesColor,
                        pointBorderColor: '#fff',
                        pointHoverRadius: 6
                    },
                    {
                        label: 'المشتريات',
                        data: purchasesTrendData,
                        borderColor: chartColors.purchasesColor,
                        backgroundColor: purchasesGradient,
                        borderWidth: 3,
                        fill: true,
                        tension: 0.3,
                        pointBackgroundColor: chartColors.purchasesColor,
                        pointBorderColor: '#fff',
                        pointHoverRadius: 6
                    }
                ]
            },
            options: {
                responsive: true,
                maintainAspectRatio: false,
                plugins: {
                    legend: {
                        position: 'top',
                        rtl: true,
                        labels: {
                            font: {
                                family: 'Cairo',
                                size: 12,
                                weight: '500'
                            },
                            color: chartColors.textColor
                        }
                    },
                    tooltip: {
                        rtl: true,
                        bodyFont: { family: 'Cairo' },
                        titleFont: { family: 'Cairo' }
                    }
                },
                scales: {
                    x: {
                        grid: {
                            color: chartColors.gridColor
                        },
                        ticks: {
                            font: {
                                family: 'Cairo',
                                size: 10
                            },
                            color: chartColors.textColor
                        }
                    },
                    y: {
                        grid: {
                            color: chartColors.gridColor
                        },
                        ticks: {
                            font: {
                                family: 'Cairo',
                                size: 10
                            },
                            color: chartColors.textColor
                        }
                    }
                }
            }
        });

        // --- EXPENSES DOUGHNUT ---
        const expCtx = document.getElementById('expensesChart');
        let expensesChart = null;

        if (expCtx) {
            const expenseLabels = @json($expenseStats->pluck('category_name'));
            const expenseData = @json($expenseStats->pluck('total_amount'));
            
            expensesChart = new Chart(expCtx.getContext('2d'), {
                type: 'doughnut',
                data: {
                    labels: expenseLabels,
                    datasets: [{
                        data: expenseData,
                        backgroundColor: [
                            '#4f46e5', '#0ea5e9', '#10b981', '#f59e0b', '#ef4444', 
                            '#8b5cf6', '#ec4899', '#6366f1', '#14b8a6', '#f43f5e'
                        ],
                        borderWidth: isDarkMode ? 2 : 1,
                        borderColor: isDarkMode ? '#1e293b' : '#fff'
                    }]
                },
                options: {
                    responsive: true,
                    maintainAspectRatio: false,
                    plugins: {
                        legend: {
                            position: 'bottom',
                            rtl: true,
                            labels: {
                                font: {
                                    family: 'Cairo',
                                    size: 11
                                },
                                color: chartColors.textColor,
                                boxWidth: 10
                            }
                        },
                        tooltip: {
                            rtl: true,
                            bodyFont: { family: 'Cairo' },
                            titleFont: { family: 'Cairo' }
                        }
                    },
                    cutout: '65%'
                }
            });
        }

        // Listen for layout theme changes to dynamically update charts
        $(window).on('theme-changed', function(e, theme) {
            let isDark = (theme === 'dark');
            let colors = getChartColors(isDark);
            
            // Update trend chart options
            trendChart.options.scales.x.grid.color = colors.gridColor;
            trendChart.options.scales.x.ticks.color = colors.textColor;
            trendChart.options.scales.y.grid.color = colors.gridColor;
            trendChart.options.scales.y.ticks.color = colors.textColor;
            trendChart.options.plugins.legend.labels.color = colors.textColor;
            trendChart.update();

            // Update expenses chart if it exists
            if (expensesChart) {
                expensesChart.options.plugins.legend.labels.color = colors.textColor;
                expensesChart.data.datasets[0].borderColor = isDark ? '#1e293b' : '#fff';
                expensesChart.data.datasets[0].borderWidth = isDark ? 2 : 1;
                expensesChart.update();
            }
        });
    });
</script>
@endsection
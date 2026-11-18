@extends('layouts.admin.app')

@section('title', 'إجراء جرد مخزني | نظام كاشير الذكي')

@section('styles')
<style>
    .qty-input {
        max-width: 100px;
        text-align: center;
        border-radius: 20px;
    }

    .sticky-summary {
        position: sticky;
        bottom: 0;
        z-index: 1020;
        background-color: var(--card-bg);
        border-top: 2px solid var(--border-color);
        box-shadow: 0 -4px 10px rgba(0, 0, 0, 0.05);
        border-radius: 16px 16px 0 0;
    }

    .btn-qty {
        width: 32px;
        height: 32px;
        border-radius: 50%;
        display: flex;
        align-items: center;
        justify-content: center;
        padding: 0;
        border: 1px solid var(--border-color);
        background-color: var(--bg-light);
        color: var(--text-main);
    }

    .btn-qty:hover {
        background-color: var(--primary-color);
        color: white;
        border-color: var(--primary-color);
    }
</style>
@endsection

@section('content')
<div class="row">
    <div class="col-12">

        <!-- Page Header -->
        <div class="page-header d-flex flex-column flex-sm-row justify-content-between align-items-start align-items-sm-center gap-3 mt-2 mb-4">
            <div>
                <h1>إجراء جرد مخزني فعلي</h1>
                <p class="text-muted">تسوية فروقات المخزن الحالي ومطابقة الكميات الدفترية مع الكميات الفعلية.</p>
            </div>
            <a href="{{ route('admin.inventory.index') }}" class="btn btn-outline-secondary rounded-pill px-4">
                <i class="fa-solid fa-arrow-right me-1"></i> العودة للوحة الجرد
            </a>
        </div>

        @if(!$warehouseId)
        <!-- Step 1: Select Warehouse -->
        <div class="card border-0 shadow-sm mx-auto" style="margin-top: 4rem;">
            <div class="card-body p-5 text-center">
                <div class="rounded-circle bg-primary bg-opacity-10 text-primary mx-auto mb-4 d-flex align-items-center justify-content-center" style="width: 80px; height: 80px;">
                    <i class="fa-solid fa-warehouse fs-1"></i>
                </div>
                <h3 class="fw-bold text-main mb-3">بدء جلسة الجرد</h3>
                <p class="text-muted mb-4">يرجى اختيار المستودع الذي ترغب في جرد منتجاته الحالية لتنزيل قائمة كميات النظام.</p>

                <form action="{{ route('admin.inventory.create') }}" method="GET">
                    <div class="mb-4 text-start">
                        <label for="select_warehouse" class="form-label fw-bold text-main">المستودع المستهدف</label>
                        <select name="warehouse_id" id="select_warehouse" class="form-select rounded-pill px-3 py-2" required>
                            <option value="" disabled selected>اختر مستودعاً...</option>
                            @foreach($warehouses as $w)
                            <option value="{{ $w->id }}">{{ $w->name }}</option>
                            @endforeach
                        </select>
                    </div>
                    <button type="submit" class="btn btn-primary w-100 rounded-pill py-2.5 fw-bold" style="background-color: var(--primary-color); border: none;">
                        تحميل قائمة المنتجات والبدء <i class="fa-solid fa-arrow-left ms-2"></i>
                    </button>
                </form>
            </div>
        </div>
        @else
        <!-- Step 2: Perform Audit -->
        <div class="card border-0 shadow-sm mb-4">
            <div class="card-header border-0 bg-transparent pt-4 px-4 pb-0">
                <h5 class="fw-bold text-main"><i class="fa-solid fa-file-signature text-muted me-1"></i> تفاصيل جلسة الجرد لمستودع: <span class="text-primary">{{ $warehouses->firstWhere('id', $warehouseId)->name }}</span></h5>
            </div>
            <div class="card-body p-4">
                <form action="{{ route('admin.inventory.store') }}" method="POST" id="audit-form">
                    @csrf
                    <input type="hidden" name="warehouse_id" value="{{ $warehouseId }}">

                    <!-- Metadata Fields -->
                    <div class="row g-3 mb-4">
                        <div class="col-md-4">
                            <label for="audit_date" class="form-label fw-bold text-main">تاريخ الجرد</label>
                            <input type="date" name="audit_date" id="audit_date" class="form-control rounded-pill" value="{{ date('Y-m-d') }}" required>
                        </div>
                        <div class="col-md-8">
                            <label for="notes" class="form-label fw-bold text-main">ملاحظات عامة حول الجلسة</label>
                            <input type="text" name="notes" id="notes" class="form-control rounded-pill" placeholder="مثال: جرد نهاية الشهر، جرد عشوائي، جرد بسبب فروقات المبيعات..." value="{{ old('notes') }}">
                        </div>
                    </div>

                    <!-- Quick Search & Actions -->
                    <div class="row g-3 align-items-center mb-3">
                        <div class="col-md-4">
                            <div class="input-group">
                                <span class="input-group-text bg-light border-light text-muted"><i class="fa-solid fa-magnifying-glass"></i></span>
                                <input type="text" id="product-search" class="form-control bg-light border-light" placeholder="بحث سريع عن صنف بالاسم أو SKU...">
                            </div>
                        </div>
                        <div class="col-md-8 text-end">
                            <button type="button" class="btn btn-outline-success rounded-pill px-3 py-1.5 btn-sm" id="btn-match-all">
                                <i class="fa-solid fa-square-check me-1"></i> مطابقة الكل بالكميات الدفترية
                            </button>
                        </div>
                    </div>

                    <!-- Products Count Sheet -->
                    <div class="table-responsive" style="max-height: 550px; overflow-y: auto;">
                        <table class="table table-hover align-middle" id="audit-table">
                            <thead class="table-light sticky-top" style="z-index: 1;">
                                <tr>
                                    <th style="width: 30%;">المنتج</th>
                                    <th>التصنيف</th>
                                    <th class="text-center" style="width: 15%;">الكمية الدفترية (النظام)</th>
                                    <th class="text-center" style="width: 20%;">الكمية الفعلية</th>
                                    <th class="text-center" style="width: 10%;">الفارق</th>
                                    <th>سعر التكلفة</th>
                                    <th>قيمة الفارق</th>
                                    <th style="width: 20%;">ملاحظات الصنف</th>
                                </tr>
                            </thead>
                            <tbody>
                                @forelse($products as $index => $prod)
                                @php
                                $stockRecord = $prod->warehouseStocks->first();
                                $bookQty = $stockRecord ? $stockRecord->quantity : 0;
                                @endphp
                                <tr class="audit-row" data-product-id="{{ $prod->id }}">
                                    <input type="hidden" name="counts[{{ $index }}][product_id]" value="{{ $prod->id }}">

                                    <td>
                                        <div class="d-flex align-items-center gap-2">
                                            @if($prod->image_path)
                                            <img src="{{ asset('storage/' . $prod->image_path) }}" alt="" class="rounded" style="width: 32px; height: 32px; object-fit: cover;">
                                            @else
                                            <div class="rounded bg-light text-muted d-flex align-items-center justify-content-center" style="width: 32px; height: 32px;">
                                                <i class="fa-solid fa-box-open small"></i>
                                            </div>
                                            @endif
                                            <div>
                                                <span class="fw-bold text-main text-search d-block">{{ $prod->name }}</span>
                                                <small class="text-muted text-search">{{ $prod->sku }}</small>
                                            </div>
                                        </div>
                                    </td>

                                    <td><span class="badge bg-light text-dark rounded-pill">{{ $prod->category->name ?? 'غير مصنف' }}</span></td>

                                    <td class="text-center fw-bold text-main book-qty" data-qty="{{ $bookQty }}">{{ number_format($bookQty) }}</td>

                                    <td>
                                        <div class="d-flex align-items-center justify-content-center gap-2">
                                            <button type="button" class="btn-qty btn-minus"><i class="fa-solid fa-minus text-search small"></i></button>
                                            <input type="number" name="counts[{{ $index }}][physical_qty]" class="form-control qty-input physical-qty" value="{{ $bookQty }}" min="0" data-book-qty="{{ $bookQty }}" data-cost-price="{{ $prod->cost_price ?? 0 }}" required>
                                            <button type="button" class="btn-qty btn-plus"><i class="fa-solid fa-plus text-search small"></i></button>
                                        </div>
                                    </td>

                                    <td class="text-center discrepancy-badge">
                                        <span class="badge bg-secondary rounded-pill px-2 discrepancy-text">0</span>
                                    </td>

                                    <td class="text-muted cost-price" data-price="{{ $prod->cost_price ?? 0 }}">{{ number_format($prod->cost_price ?? 0, 2) }} {{ $currency_symbol }}</td>

                                    <td class="fw-semibold text-main discrepancy-value">0.00 {{ $currency_symbol }}</td>

                                    <td>
                                        <input type="text" name="counts[{{ $index }}][notes]" class="form-control form-control-sm rounded-pill" placeholder="ملاحظة حول الصنف...">
                                    </td>
                                </tr>
                                @empty
                                <tr>
                                    <td colspan="8" class="text-center py-4 text-muted">لا توجد منتجات مسجلة في النظام لتجريدها.</td>
                                </tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div>

                    <!-- Sticky Aggregates Summary and Submit Actions -->
                    <div class="sticky-summary p-4 mt-4">
                        <div class="row align-items-center g-3">
                            <div class="col-md-3">
                                <div class="small text-muted mb-1">إجمالي الأصناف المجرودة</div>
                                <h4 class="fw-bold text-main mb-0" id="total-counted">0 صنف</h4>
                            </div>
                            <div class="col-md-3">
                                <div class="small text-muted mb-1">إجمالي فارق الوحدات (كمية)</div>
                                <h4 class="fw-bold text-main mb-0" id="total-discrepancy-qty">0</h4>
                            </div>
                            <div class="col-md-3">
                                <div class="small text-muted mb-1">إجمالي القيمة المالية للفروقات (تكلفة)</div>
                                <h4 class="fw-bold text-main mb-0" id="total-discrepancy-value">0.00 {{ $currency_symbol }}</h4>
                            </div>
                            <div class="col-md-3 text-end">
                                <button type="submit" class="btn btn-success rounded-pill px-5 py-2.5 fw-bold w-100 w-sm-auto border-0" style="background-color: #10b981;">
                                    <i class="fa-solid fa-save me-1"></i> حفظ وتأكيد الجرد والتسوية
                                </button>
                            </div>
                        </div>
                    </div>

                </form>
            </div>
        </div>
        @endif

    </div>
</div>
@endsection

@section('scripts')
<script>
    document.addEventListener('DOMContentLoaded', function() {
        const systemCurrencySymbol = "{{ $currency_symbol }}";
        const rows = document.querySelectorAll('.audit-row');

        if (rows.length === 0) return;

        // Recalculate row math and aggregates
        function calculateRow(row) {
            const input = row.querySelector('.physical-qty');
            const bookQty = parseInt(input.dataset.bookQty);
            const physicalQty = parseInt(input.value) || 0;
            const costPrice = parseFloat(input.dataset.costPrice);

            const discrepancy = physicalQty - bookQty;
            const discrepancyValue = discrepancy * costPrice;

            // Update discrepancy badge
            const badge = row.querySelector('.discrepancy-text');
            badge.textContent = discrepancy > 0 ? `+${discrepancy}` : discrepancy;

            badge.className = 'badge rounded-pill px-2 discrepancy-text';
            if (discrepancy > 0) {
                badge.classList.add('bg-success');
            } else if (discrepancy < 0) {
                badge.classList.add('bg-danger');
            } else {
                badge.classList.add('bg-secondary');
            }

            // Update discrepancy value
            const valContainer = row.querySelector('.discrepancy-value');
            if (discrepancy > 0) {
                valContainer.textContent = `+${discrepancyValue.toFixed(2)} ${systemCurrencySymbol}`;
                valContainer.className = 'fw-semibold text-success discrepancy-value';
            } else if (discrepancy < 0) {
                valContainer.textContent = `${discrepancyValue.toFixed(2)} ${systemCurrencySymbol}`;
                valContainer.className = 'fw-semibold text-danger discrepancy-value';
            } else {
                valContainer.textContent = `0.00 ${systemCurrencySymbol}`;
                valContainer.className = 'fw-semibold text-muted discrepancy-value';
            }
        }

        function calculateAllAggregates() {
            let totalCounted = 0;
            let totalDiscrepancyQty = 0;
            let totalDiscrepancyValue = 0;

            rows.forEach(row => {
                const input = row.querySelector('.physical-qty');
                if (input) {
                    const bookQty = parseInt(input.dataset.bookQty);
                    const physicalQty = parseInt(input.value) || 0;
                    const costPrice = parseFloat(input.dataset.costPrice);

                    const discrepancy = physicalQty - bookQty;
                    const discrepancyValue = discrepancy * costPrice;

                    totalCounted++;
                    totalDiscrepancyQty += discrepancy;
                    totalDiscrepancyValue += discrepancyValue;
                }
            });

            document.getElementById('total-counted').textContent = `${totalCounted} صنف`;

            // Format discrepancy qty
            const qtyContainer = document.getElementById('total-discrepancy-qty');
            qtyContainer.textContent = totalDiscrepancyQty > 0 ? `+${totalDiscrepancyQty}` : totalDiscrepancyQty;
            qtyContainer.className = 'fw-bold mb-0 ' + (totalDiscrepancyQty > 0 ? 'text-success' : (totalDiscrepancyQty < 0 ? 'text-danger' : 'text-main'));

            // Format discrepancy cost value
            const valContainer = document.getElementById('total-discrepancy-value');
            valContainer.textContent = (totalDiscrepancyValue > 0 ? '+' : '') + totalDiscrepancyValue.toFixed(2) + ' ' + systemCurrencySymbol;
            valContainer.className = 'fw-bold mb-0 ' + (totalDiscrepancyValue > 0 ? 'text-success' : (totalDiscrepancyValue < 0 ? 'text-danger' : 'text-main'));
        }

        // Add event listeners on input values
        rows.forEach(row => {
            const input = row.querySelector('.physical-qty');

            input.addEventListener('input', function() {
                if (this.value < 0) this.value = 0;
                calculateRow(row);
                calculateAllAggregates();
            });

            // Increment button listener
            row.querySelector('.btn-plus').addEventListener('click', function() {
                input.value = (parseInt(input.value) || 0) + 1;
                calculateRow(row);
                calculateAllAggregates();
            });

            // Decrement button listener
            row.querySelector('.btn-minus').addEventListener('click', function() {
                let currentVal = parseInt(input.value) || 0;
                if (currentVal > 0) {
                    input.value = currentVal - 1;
                    calculateRow(row);
                    calculateAllAggregates();
                }
            });

            // Calculate initially
            calculateRow(row);
        });

        calculateAllAggregates();

        // Match all button logic
        const btnMatchAll = document.getElementById('btn-match-all');
        if (btnMatchAll) {
            btnMatchAll.addEventListener('click', function() {
                if (confirm('هل أنت متأكد من رغبتك في مطابقة كافة كميات الأصناف بالكميات الدفترية؟')) {
                    rows.forEach(row => {
                        const input = row.querySelector('.physical-qty');
                        input.value = input.dataset.bookQty;
                        calculateRow(row);
                    });
                    calculateAllAggregates();
                }
            });
        }

        // Live table search logic
        const searchInput = document.getElementById('product-search');
        if (searchInput) {
            searchInput.addEventListener('input', function() {
                const term = this.value.toLowerCase().trim();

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

        // Prevent negative manual submissions
        document.getElementById('audit-form').addEventListener('submit', function(e) {
            let valid = true;
            rows.forEach(row => {
                const input = row.querySelector('.physical-qty');
                if (parseInt(input.value) < 0) {
                    alert('الكمية الفعلية لا يمكن أن تكون أقل من صفر.');
                    valid = false;
                }
            });
            if (!valid) e.preventDefault();
        });
    });
</script>
@endsection
@extends('layouts.cashier.app')

@section('title', 'شاشة البيع POS | بوابة الصراف')

@section('styles')
<style>
    /* Modern POS Layout */
    #page-content-wrapper {
        display: flex;
        flex-direction: column;
        height: 100vh;
        overflow: hidden;
    }
    .admin-navbar {
        display: none !important; /* Hide navbar for full POS screen experience */
    }

    /* POS Sleek Top Bar */
    .pos-top-bar {
        background: var(--card-bg);
        border-bottom: 1px solid var(--border-color);
        padding: 8px 16px;
        display: flex;
        align-items: center;
        justify-content: space-between;
        gap: 12px;
        box-shadow: var(--shadow-sm);
        flex-wrap: wrap;
    }
    .pos-brand {
        font-weight: 800;
        font-size: 1.2rem;
        color: var(--primary-color);
        display: flex;
        align-items: center;
        gap: 8px;
    }
    .pos-meta-group {
        display: flex;
        align-items: center;
        gap: 8px;
        flex-wrap: wrap;
    }
    .pos-meta-item {
        font-size: 0.75rem;
        color: var(--text-muted);
        font-weight: 700;
        background: var(--bg-light);
        padding: 5px 12px;
        border-radius: 30px;
        display: flex;
        align-items: center;
        gap: 6px;
        border: 1px solid var(--border-color);
    }
    .pos-top-actions {
        display: flex;
        align-items: center;
        gap: 8px;
    }

    /* Main Container Split */
    .pos-container {
        display: flex;
        height: calc(100vh - 65px);
        margin: 0;
        padding: 10px;
        gap: 12px;
        background-color: var(--bg-light);
    }

    /* Left Panel: Cart */
    .pos-cart-panel {
        flex: 0 0 430px;
        background: var(--card-bg);
        border: 1px solid var(--border-color);
        border-radius: 12px;
        display: flex;
        flex-direction: column;
        box-shadow: var(--shadow-sm);
        overflow: hidden;
    }

    /* Right Panel: Products grid */
    .pos-products-panel {
        flex: 1;
        background: var(--card-bg);
        border: 1px solid var(--border-color);
        border-radius: 12px;
        display: flex;
        flex-direction: column;
        box-shadow: var(--shadow-sm);
        overflow: hidden;
        padding: 15px;
    }

    /* Custom Input Search styling */
    .pos-search-wrapper {
        position: relative;
        width: 100%;
    }
    .pos-search-wrapper i {
        position: absolute;
        top: 50%;
        right: 12px;
        transform: translateY(-50%);
        color: var(--text-muted);
    }
    .pos-search-wrapper input {
        width: 100%;
        padding: 10px 38px 10px 12px;
        border-radius: 30px;
        border: 1px solid var(--border-color);
        background-color: var(--bg-light);
        color: var(--text-main);
        font-weight: 600;
        font-size: 0.9rem;
        transition: all 0.2s;
    }
    .pos-search-wrapper input:focus {
        border-color: var(--primary-color);
        background-color: var(--card-bg);
        outline: none;
        box-shadow: 0 0 0 3px rgba(79, 70, 229, 0.15);
    }

    /* Cart Scroll Area */
    .cart-items-wrapper {
        flex-grow: 1;
        overflow-y: auto;
        padding: 12px;
    }
    .cart-item-row {
        display: flex;
        align-items: center;
        justify-content: space-between;
        padding: 10px;
        margin-bottom: 8px;
        background-color: var(--bg-light);
        border: 1px solid var(--border-color);
        border-radius: 8px;
        transition: all 0.2s;
    }
    .cart-item-row:hover {
        background-color: rgba(79, 70, 229, 0.04);
        border-color: var(--primary-color);
    }
    .cart-item-row.new-item-anim {
        animation: flashGreen 0.6s ease;
    }
    @keyframes flashGreen {
        0% { background-color: rgba(16, 185, 129, 0.25); border-color: #10b981; }
        100% { background-color: var(--bg-light); border-color: var(--border-color); }
    }
    .cart-item-info {
        flex: 1;
        min-width: 0;
        padding-left: 8px;
    }
    .cart-item-name {
        font-weight: 700;
        font-size: 0.88rem;
        color: var(--text-main);
        margin-bottom: 2px;
        text-overflow: ellipsis;
        white-space: nowrap;
        overflow: hidden;
    }
    .cart-item-price {
        font-size: 0.8rem;
        color: var(--primary-color);
        font-weight: 700;
    }
    .cart-item-actions {
        display: flex;
        align-items: center;
        gap: 6px;
    }
    .qty-btn {
        width: 26px;
        height: 26px;
        border-radius: 6px;
        border: 1px solid var(--border-color);
        background: var(--card-bg);
        color: var(--text-main);
        display: flex;
        align-items: center;
        justify-content: center;
        font-weight: bold;
        cursor: pointer;
        transition: all 0.2s;
    }
    .qty-btn:hover {
        background: var(--primary-color);
        color: white;
        border-color: var(--primary-color);
    }
    .qty-input-inline {
        width: 50px;
        text-align: center;
        font-weight: 700;
        font-size: 0.85rem;
        border: 1px solid var(--border-color);
        border-radius: 6px;
        padding: 2px;
        background-color: var(--card-bg);
        color: var(--text-main);
    }
    .qty-input-inline:focus {
        border-color: var(--primary-color);
        outline: none;
    }

    /* Product Grid Cards */
    .category-tab-btn {
        border-radius: 30px;
        padding: 6px 16px;
        font-weight: 700;
        font-size: 0.85rem;
        border: 1px solid var(--border-color);
        background: var(--bg-light);
        color: var(--text-muted);
        cursor: pointer;
        transition: all 0.2s;
        white-space: nowrap;
    }
    .category-tab-btn.active, .category-tab-btn:hover {
        background: var(--primary-color);
        color: white;
        border-color: var(--primary-color);
        box-shadow: 0 4px 6px rgba(79, 70, 229, 0.15);
    }

    .products-scroll-grid {
        flex-grow: 1;
        overflow-y: auto;
        margin-top: 10px;
        padding-right: 4px;
    }
    .product-pos-card {
        border: 1px solid var(--border-color);
        border-radius: 12px;
        background: var(--bg-light);
        cursor: pointer;
        transition: all 0.25s;
        position: relative;
        overflow: hidden;
        height: 100%;
        display: flex;
        flex-direction: column;
        justify-content: space-between;
    }
    .product-pos-card:hover {
        transform: translateY(-3px);
        box-shadow: var(--shadow-md);
        border-color: var(--primary-color);
        background-color: var(--card-bg);
    }
    .product-pos-card .card-body {
        padding: 12px;
        display: flex;
        flex-direction: column;
        height: 100%;
        justify-content: space-between;
    }
    .product-pos-stock {
        position: absolute;
        top: 8px;
        right: 8px;
        font-size: 0.65rem;
        font-weight: 800;
        padding: 3px 8px;
        border-radius: 30px;
        box-shadow: var(--shadow-sm);
        z-index: 2;
    }
    .product-pos-price {
        font-size: 1.05rem;
        font-weight: 800;
        color: var(--primary-color);
    }

    /* Summary Section */
    .cart-summary-section {
        background: var(--bg-light);
        border-top: 1px solid var(--border-color);
        padding: 16px;
    }

    /* Keyboard shortcut indicator KBD */
    kbd {
        background-color: #334155 !important;
        color: #f8fafc !important;
        font-size: 0.75rem;
        padding: 2px 6px;
        border-radius: 4px;
        font-family: inherit;
    }

    /* Thermal receipt printer styles */
    @media print {
        body * {
            visibility: hidden;
        }
        #thermal-receipt-modal, #thermal-receipt-modal * {
            visibility: visible;
        }
        #thermal-receipt-modal {
            position: absolute;
            left: 0;
            top: 0;
            width: {{ ($system_setting->printer_paper_size ?? '80mm') === 'A4' ? '210mm' : ($system_setting->printer_paper_size ?? '80mm') }};
            padding: 2mm;
        }
    }
</style>
@endsection

@section('content')
<!-- POS Sleek Top Bar -->
<div class="pos-top-bar">
    <div class="pos-brand">
        <i class="fa-solid fa-bolt-lightning text-primary fs-4"></i>
        <span>كاشير الذكي <span class="badge bg-primary fs-7 px-2">POS</span></span>
    </div>

    <!-- Metadata indicators -->
    <div class="pos-meta-group">
        <div class="pos-meta-item">
            <i class="fa-solid fa-shop text-primary"></i>
            <span>الفرع: {{ $branch->name }}</span>
        </div>
        <div class="pos-meta-item">
            <i class="fa-solid fa-user text-primary"></i>
            <span>الصراف: {{ $cashier->name }}</span>
        </div>
        <div class="pos-meta-item">
            <i class="fa-solid fa-toggle-on text-success"></i>
            <span>الوردية مفتوحة 🟢</span>
        </div>
        
        <!-- Warehouse Dropdown -->
        <div class="d-flex align-items-center gap-1">
            <label for="pos_warehouse_id" class="small fw-bold text-muted mb-0"><i class="fa-solid fa-warehouse text-primary"></i> المخزن:</label>
            <select id="pos_warehouse_id" class="form-select form-select-sm fw-bold border-primary-subtle" style="font-size: 0.75rem; width: 130px; border-radius: 8px;">
                @foreach($warehouses as $warehouse)
                <option value="{{ $warehouse->id }}">{{ $warehouse->name }}</option>
                @endforeach
            </select>
        </div>
    </div>

    <!-- Action buttons -->
    <div class="pos-top-actions">
        <!-- Held carts button -->
        <button class="btn btn-sm btn-outline-warning rounded-pill px-3 fw-bold position-relative" id="btn-resume-carts" title="الفواتير المعلقة [F8]">
            <i class="fa-solid fa-pause me-1"></i> الفواتير المعلقة
            <span class="position-absolute top-0 start-100 translate-middle badge rounded-pill bg-danger d-none" id="held-carts-badge">0</span>
        </button>

        <!-- Shortcut help button -->
        <button class="btn btn-sm btn-outline-info rounded-circle" id="btn-shortcut-help" title="اختصارات لوحة المفاتيح" style="width: 32px; height: 32px; padding:0; display:flex; align-items:center; justify-content:center;">
            <i class="fa-solid fa-keyboard"></i>
        </button>

        <!-- Dark/Light Theme Button -->
        <button class="btn btn-sm btn-outline-secondary rounded-circle" id="posThemeToggle" title="تغيير المظهر" style="width: 32px; height: 32px; padding:0; display:flex; align-items:center; justify-content:center;">
            <i class="fa-solid fa-moon"></i>
        </button>

        <!-- Fullscreen Button -->
        <button class="btn btn-sm btn-outline-secondary rounded-circle" id="btn-fullscreen" title="ملء الشاشة [F11]" style="width: 32px; height: 32px; padding:0; display:flex; align-items:center; justify-content:center;">
            <i class="fa-solid fa-expand"></i>
        </button>

        <!-- Dashboard Link -->
        <a href="{{ route('cashier.dashboard') }}" class="btn btn-sm btn-danger rounded-pill px-3 fw-bold text-white border-0" style="background-color: #ef4444;" title="خروج للرئيسية">
            <i class="fa-solid fa-right-from-bracket me-1"></i> خروج
        </a>
    </div>
</div>

<div class="pos-container">

    <!-- Left Panel: Cart & Actions -->
    <div class="pos-cart-panel">
        <!-- Customer Selection -->
        <div class="p-3 border-bottom border-light-subtle bg-light">
            <div class="d-flex justify-content-between align-items-center mb-2">
                <span class="small fw-bold text-main"><i class="fa-solid fa-calculator me-1 text-primary"></i> تفاصيل الفاتورة</span>
                <input type="hidden" id="pos_branch_id" value="{{ $branch->id }}">
                <input type="hidden" id="pos_cashier_id" value="{{ $cashier->id }}">
            </div>

            <!-- Customer Selection Dropdown & Quick Add -->
            <div class="d-flex gap-2">
                <div class="flex-grow-1">
                    <select id="pos_customer_id" class="form-select form-select-sm fw-semibold border-secondary-subtle" style="font-size: 0.8rem; border-radius: 8px;">
                        <option value="">عميل نقدي (سفري)</option>
                        @foreach($customers as $cust)
                        <option value="{{ $cust->id }}">{{ $cust->name }} @if($cust->phone) ({{ $cust->phone }}) @endif</option>
                        @endforeach
                    </select>
                </div>
                <button type="button" class="btn btn-sm btn-primary rounded-3 px-2 border-0 fw-bold d-flex align-items-center" id="btn-quick-customer-modal" title="إضافة عميل سريع [F2]" style="background-color: var(--primary-color);">
                    <i class="fa-solid fa-user-plus"></i> <span class="ms-1 small">+ جديد</span>
                </button>
            </div>
        </div>

        <!-- Cart Items Area -->
        <div class="cart-items-wrapper" id="cart-items-container">
            <!-- Dynamic Cart Items list -->
            <div class="text-center py-5 text-muted opacity-50" id="cart-empty-message">
                <i class="fa-solid fa-shopping-basket fs-1 mb-2"></i>
                <p class="mb-0">السلة فارغة. ابحث أو اضغط على المنتجات لإضافتها.</p>
            </div>
        </div>

        <!-- Summary Section -->
        <div class="cart-summary-section">
            <div class="d-flex justify-content-between mb-2">
                <span class="text-muted small">المجموع الفرعي:</span>
                <span class="fw-bold text-main" id="cart-subtotal">0.00 {{ $system_setting->currency }}</span>
            </div>

            <!-- Discount controls -->
            <div class="d-flex justify-content-between align-items-center mb-2">
                <span class="text-muted small">الخصم: <kbd>F3</kbd></span>
                <div class="d-flex align-items-center gap-1">
                    <input type="number" id="cart-discount-input" class="form-control form-control-sm text-center py-0 fw-bold" value="0" min="0" style="width: 75px; font-size: 0.85rem; border-radius: 6px;">
                    <select id="cart-discount-type" class="form-select form-select-sm py-0 fw-bold" style="width: 65px; font-size: 0.85rem; border-radius: 6px;">
                        <option value="fixed">ريال</option>
                        <option value="percent">%</option>
                    </select>
                </div>
            </div>

            <div class="d-flex justify-content-between mb-2">
                <span class="text-muted small">الضريبة ({{ $system_setting->tax_rate }}%):</span>
                <span class="fw-bold text-main" id="cart-tax">0.00 {{ $system_setting->currency }}</span>
            </div>

            <hr class="my-2 border-secondary opacity-25">

            <div class="d-flex justify-content-between align-items-center mb-3">
                <span class="h5 mb-0 fw-bold">المجموع الإجمالي:</span>
                <span class="h3 mb-0 fw-extrabold text-primary" id="cart-total" style="font-weight: 800; letter-spacing: 0.5px;">0.00 {{ $system_setting->currency }}</span>
            </div>

            <div class="row g-2">
                <div class="col-8">
                    <button type="button" class="btn btn-primary w-100 py-3 rounded-3 border-0 fw-bold text-uppercase shadow-sm" id="btn-trigger-payment" style="background-color: var(--primary-color);">
                        <i class="fa-solid fa-credit-card me-1"></i> إتمام الدفع والطباعة <kbd class="bg-light text-dark ms-1">F4</kbd>
                    </button>
                </div>
                <div class="col-4">
                    <div class="btn-group w-100" role="group">
                        <button type="button" class="btn btn-warning py-3 rounded-start border-0 fw-bold text-white shadow-sm" id="btn-hold-cart" title="تعليق الفاتورة [F7]">
                            <i class="fa-solid fa-pause"></i> تعليق
                        </button>
                        <button type="button" class="btn btn-danger py-3 rounded-end border-0 fw-bold text-white shadow-sm" id="btn-clear-cart" title="تفريغ السلة [F9]">
                            <i class="fa-solid fa-trash-can"></i>
                        </button>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Right Panel: Products Grid & Filtering -->
    <div class="pos-products-panel">
        <!-- Filter Tools -->
        <div class="d-flex gap-3 justify-content-between align-items-center">
            <!-- Search bar (Supports scanner input) -->
            <div class="pos-search-wrapper">
                <i class="fa-solid fa-magnifying-glass"></i>
                <input type="text" id="pos-search-input" placeholder="ابحث باسم المنتج، الكود أو الباركود... [F1]" autocomplete="off">
            </div>
        </div>

        <!-- Categories Tabs -->
        <div class="d-flex gap-2 overflow-auto py-2 my-2" style="white-space: nowrap;">
            <button class="category-tab-btn active" data-cat-id="all">الكل</button>
            @foreach($categories as $cat)
            <button class="category-tab-btn" data-cat-id="{{ $cat->id }}">{{ $cat->name }}</button>
            @endforeach
        </div>

        <!-- Products Scrollable Grid -->
        <div class="products-scroll-grid">
            <div class="row g-3" id="pos-products-grid">
                @foreach($products as $p)
                <!-- Product Card -->
                <div class="col-6 col-md-4 col-lg-3 product-item-card-wrapper" data-cat="{{ $p->category_id }}" data-search="{{ strtolower($p->name . ' ' . $p->sku . ' ' . $p->barcode) }}">
                    <div class="card product-pos-card border-0" 
                         data-product-id="{{ $p->id }}" 
                         data-name="{{ $p->name }}" 
                         data-price="{{ $p->selling_price }}" 
                         data-sku="{{ strtolower($p->sku ?? '') }}"
                         data-barcode="{{ strtolower($p->barcode ?? '') }}"
                         data-stocks='@json($p->stocks->pluck("quantity", "warehouse_id"))'>
                        <!-- Dynamic Stock Badge -->
                        <span class="product-pos-stock badge bg-success text-white" id="stock-badge-{{ $p->id }}">0 متوفر</span>
                        <div class="card-body">
                            <h6 class="fw-bold mb-1 text-truncate text-main" title="{{ $p->name }}">{{ $p->name }}</h6>
                            <small class="text-muted d-block mb-2" style="font-size: 0.7rem;">SKU: {{ $p->sku ?? '-' }}</small>
                            <div class="d-flex justify-content-between align-items-center">
                                <span class="product-pos-price">{{ number_format($p->selling_price, 2) }}</span>
                                <span class="small text-muted" style="font-size:0.75rem;">{{ $system_setting->currency }}</span>
                            </div>
                        </div>
                    </div>
                </div>
                @endforeach
            </div>
        </div>
    </div>
</div>

<!-- Checkout Payment Modal -->
<div class="modal fade" id="paymentModal" tabindex="-1" aria-labelledby="paymentModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content border-0 shadow-lg" style="background-color: var(--card-bg);">
            <div class="modal-header border-0 pb-0">
                <h5 class="modal-title fw-bold" id="paymentModalLabel"><i class="fa-solid fa-cash-register me-1 text-primary"></i> تفاصيل الدفع والإغلاق</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body p-4">
                <div class="mb-4 text-center">
                    <span class="text-muted d-block small mb-1">المبلغ المطلوب سداده</span>
                    <h1 class="fw-extrabold text-primary" id="modal-invoice-total" style="font-size: 2.2rem; font-weight: 900;">0.00 {{ $system_setting->currency }}</h1>
                </div>

                <div class="mb-3">
                    <label class="form-label fw-bold">طريقة الدفع</label>
                    <div class="row g-2">
                        <div class="col-3">
                            <input type="radio" class="btn-check" name="modal_payment_method" id="pay_cash" value="cash" checked>
                            <label class="btn btn-outline-primary w-100 py-3 fw-bold" for="pay_cash" style="font-size: 0.8rem; padding: 10px 0 !important; border-radius: 8px;">
                                <i class="fa-solid fa-money-bill-wave d-block mb-1 fs-5"></i> نقدي
                            </label>
                        </div>
                        <div class="col-3">
                            <input type="radio" class="btn-check" name="modal_payment_method" id="pay_card" value="card">
                            <label class="btn btn-outline-primary w-100 py-3 fw-bold" for="pay_card" style="font-size: 0.8rem; padding: 10px 0 !important; border-radius: 8px;">
                                <i class="fa-solid fa-credit-card d-block mb-1 fs-5"></i> بطاقة
                            </label>
                        </div>
                        <div class="col-3">
                            <input type="radio" class="btn-check" name="modal_payment_method" id="pay_split" value="split">
                            <label class="btn btn-outline-primary w-100 py-3 fw-bold" for="pay_split" style="font-size: 0.8rem; padding: 10px 0 !important; border-radius: 8px;">
                                <i class="fa-solid fa-exchange-alt d-block mb-1 fs-5"></i> متعدد
                            </label>
                        </div>
                        <div class="col-3">
                            <input type="radio" class="btn-check" name="modal_payment_method" id="pay_debt" value="debt">
                            <label class="btn btn-outline-primary w-100 py-3 fw-bold" for="pay_debt" style="font-size: 0.8rem; padding: 10px 0 !important; border-radius: 8px;" id="lbl_pay_debt">
                                <i class="fa-solid fa-file-invoice-dollar d-block mb-1 fs-5"></i> آجل
                            </label>
                        </div>
                    </div>
                </div>

                <!-- Quick Cash Buttons -->
                <div class="mb-3" id="quick-cash-container">
                    <label class="form-label fw-bold small text-muted">الدفع السريع (المبلغ المستلم من العميل)</label>
                    <div class="d-flex flex-wrap gap-1 mb-2">
                        <button type="button" class="btn btn-sm btn-outline-success fw-bold px-2 rounded-2 btn-quick-cash" data-amount="full" style="font-size: 0.75rem;">مدفوع بالكامل</button>
                        <button type="button" class="btn btn-sm btn-outline-primary fw-bold px-2 rounded-2 btn-quick-cash" data-amount="500" style="font-size: 0.75rem;">500 ريال</button>
                        <button type="button" class="btn btn-sm btn-outline-primary fw-bold px-2 rounded-2 btn-quick-cash" data-amount="1000" style="font-size: 0.75rem;">1,000 ريال</button>
                        <button type="button" class="btn btn-sm btn-outline-primary fw-bold px-2 rounded-2 btn-quick-cash" data-amount="5000" style="font-size: 0.75rem;">5,000 ريال</button>
                        <button type="button" class="btn btn-sm btn-outline-primary fw-bold px-2 rounded-2 btn-quick-cash" data-amount="10000" style="font-size: 0.75rem;">10,000 ريال</button>
                        <button type="button" class="btn btn-sm btn-outline-primary fw-bold px-2 rounded-2 btn-quick-cash" data-amount="20000" style="font-size: 0.75rem;">20,000 ريال</button>
                    </div>
                </div>

                <div class="mb-3">
                    <label for="modal_amount_paid" class="form-label fw-bold">المبلغ المدفوع من العميل ({{ $system_setting->currency }})</label>
                    <input type="number" step="0.01" id="modal_amount_paid" class="form-control form-control-lg fw-bold" placeholder="0.00" style="border: 1px solid var(--border-color); color: var(--text-main); background-color: var(--bg-light); border-radius: 8px;">
                </div>

                <div class="mb-3 text-center bg-light p-3 rounded-3" style="border: 1px dashed var(--border-color);">
                    <span class="text-muted d-block small mb-1" id="modal-invoice-change-lbl">المبلغ المتبقي للعميل (الباقي)</span>
                    <h3 class="fw-bold text-success mb-0" id="modal-invoice-change" style="font-weight: 800;">0.00 {{ $system_setting->currency }}</h3>
                </div>
            </div>
            <div class="modal-footer border-0">
                <button type="button" class="btn btn-outline-secondary rounded-pill px-4" data-bs-dismiss="modal">إلغاء</button>
                <button type="button" class="btn btn-success rounded-pill px-4 border-0 fw-bold" id="btn-submit-sale" style="background-color: #10b981;">
                    <i class="fa-solid fa-circle-check me-1"></i> حفظ وطباعة الفاتورة <kbd class="bg-light text-dark ms-1">F10</kbd>
                </button>
            </div>
        </div>
    </div>
</div>

<!-- Receipt Thermal Modal -->
<div class="modal fade" id="receiptModal" tabindex="-1" aria-labelledby="receiptModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered" style="max-width: 400px;">
        <div class="modal-content border-0 shadow-lg text-dark bg-white">
            <div class="modal-body p-3 text-center" id="thermal-receipt-modal" style="font-family: 'Cairo', sans-serif;">
                <!-- Receipt details populated via JS -->
            </div>
            <div class="modal-footer border-0 justify-content-center bg-light rounded-bottom">
                <button type="button" class="btn btn-primary rounded-pill px-4" onclick="window.print();">
                    <i class="fa-solid fa-print"></i> طباعة الفاتورة
                </button>
                <button type="button" class="btn btn-outline-secondary rounded-pill px-4" data-bs-dismiss="modal">إغلاق</button>
            </div>
        </div>
    </div>
</div>

<!-- Quick Customer Creation Modal -->
<div class="modal fade" id="quickCustomerModal" tabindex="-1" aria-labelledby="quickCustomerModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content border-0 shadow-lg" style="background-color: var(--card-bg);">
            <div class="modal-header border-0 pb-0">
                <h5 class="modal-title fw-bold" id="quickCustomerModalLabel"><i class="fa-solid fa-user-plus me-1 text-primary"></i> إضافة عميل سريع</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body p-4">
                <div class="alert alert-danger d-none" id="quick-cust-error"></div>
                <form id="quick-customer-form">
                    <div class="mb-3">
                        <label for="quick_customer_name" class="form-label fw-bold">اسم العميل <span class="text-danger">*</span></label>
                        <input type="text" id="quick_customer_name" class="form-control" placeholder="مثال: محمد صالح" required style="border: 1px solid var(--border-color); color: var(--text-main); background-color: var(--bg-light); border-radius: 8px;">
                    </div>
                    <div class="mb-3">
                        <label for="quick_customer_phone" class="form-label fw-bold">رقم الهاتف</label>
                        <input type="text" id="quick_customer_phone" class="form-control" placeholder="مثال: 777123456" style="border: 1px solid var(--border-color); color: var(--text-main); background-color: var(--bg-light); border-radius: 8px;">
                    </div>
                </form>
            </div>
            <div class="modal-footer border-0">
                <button type="button" class="btn btn-outline-secondary rounded-pill px-4" data-bs-dismiss="modal">إلغاء</button>
                <button type="button" class="btn btn-primary rounded-pill px-4 border-0 fw-bold" id="btn-submit-quick-customer" style="background-color: var(--primary-color);">
                    <i class="fa-solid fa-floppy-disk me-1"></i> حفظ وتحديد العميل
                </button>
            </div>
        </div>
    </div>
</div>

<!-- Held Carts Modal -->
<div class="modal fade" id="heldCartsModal" tabindex="-1" aria-labelledby="heldCartsModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered modal-lg">
        <div class="modal-content border-0 shadow-lg" style="background-color: var(--card-bg);">
            <div class="modal-header border-0 pb-0">
                <h5 class="modal-title fw-bold" id="heldCartsModalLabel"><i class="fa-solid fa-pause me-1 text-warning"></i> الفواتير المعلقة محلياً</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body p-4">
                <div class="table-responsive">
                    <table class="table align-middle text-main mb-0">
                        <thead>
                            <tr class="border-bottom text-muted small">
                                <th>رمز الفاتورة المعلقة</th>
                                <th>العميل</th>
                                <th>عدد المواد</th>
                                <th class="text-end">الإجراءات</th>
                            </tr>
                        </thead>
                        <tbody id="held-carts-list-body">
                            <!-- Populated dynamically via JS -->
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Keyboard Shortcuts Help Modal -->
<div class="modal fade" id="shortcutHelpModal" tabindex="-1" aria-labelledby="shortcutHelpModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content border-0 shadow-lg" style="background-color: var(--card-bg);">
            <div class="modal-header border-0 pb-0">
                <h5 class="modal-title fw-bold" id="shortcutHelpModalLabel"><i class="fa-solid fa-keyboard me-1 text-primary"></i> اختصارات لوحة المفاتيح السريعة</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body p-4">
                <table class="table table-borderless align-middle mb-0 text-main small">
                    <tbody>
                        <tr>
                            <td><kbd>F1</kbd></td>
                            <td>التركيز على مربع البحث عن منتج</td>
                        </tr>
                        <tr>
                            <td><kbd>F2</kbd></td>
                            <td>فتح شاشة إضافة عميل سريع</td>
                        </tr>
                        <tr>
                            <td><kbd>F3</kbd></td>
                            <td>التركيز على حقل نسبة أو قيمة الخصم للفاتورة</td>
                        </tr>
                        <tr>
                            <td><kbd>F4</kbd></td>
                            <td>إتمام عملية الدفع وفتح نافذة التأكيد والطباعة</td>
                        </tr>
                        <tr>
                            <td><kbd>F7</kbd></td>
                            <td>تعليق الفاتورة الحالية وحفظها في المتصفح</td>
                        </tr>
                        <tr>
                            <td><kbd>F8</kbd></td>
                            <td>فتح قائمة استعراض واسترجاع الفواتير المعلقة</td>
                        </tr>
                        <tr>
                            <td><kbd>F9</kbd></td>
                            <td>تفريغ سلة المشتريات الحالية بالكامل</td>
                        </tr>
                        <tr>
                            <td><kbd>F10</kbd> أو <kbd>Enter</kbd></td>
                            <td>تأكيد وحفظ الفاتورة الحالية (داخل نافذة الدفع)</td>
                        </tr>
                        <tr>
                            <td><kbd>Esc</kbd></td>
                            <td>إغلاق النوافذ المنبثقة النشطة أو إلغاء التحديد</td>
                        </tr>
                    </tbody>
                </table>
            </div>
            <div class="modal-footer border-0">
                <button type="button" class="btn btn-primary rounded-pill px-4 border-0 fw-bold" data-bs-dismiss="modal" style="background-color: var(--primary-color);">حسناً، فهمت</button>
            </div>
        </div>
    </div>
</div>
@endsection

@section('scripts')
<script>
    $(document).ready(function() {
        const systemCurrency = "{{ $system_setting->currency }}";
        let cart = [];

        // Scanner autofocus logic
        @if($system_setting->scanner_active && $system_setting->scanner_auto_focus)
            $('#pos-search-input').focus();
            $(document).on('click', function(e) {
                if (!$(e.target).closest('input, select, textarea, button, a, .modal').length) {
                    setTimeout(function() {
                        $('#pos-search-input').focus();
                    }, 150);
                }
            });
        @endif

        // Dynamic audio generator via Web Audio API (No asset files download needed)
        function playSound(type) {
            try {
                const ctx = new (window.AudioContext || window.webkitAudioContext)();
                const osc = ctx.createOscillator();
                const gain = ctx.createGain();
                osc.connect(gain);
                gain.connect(ctx.destination);
                
                if (type === 'success') {
                    osc.frequency.setValueAtTime(880, ctx.currentTime); // A5 note
                    gain.gain.setValueAtTime(0.08, ctx.currentTime);
                    osc.start();
                    gain.gain.exponentialRampToValueAtTime(0.001, ctx.currentTime + 0.15);
                    osc.stop(ctx.currentTime + 0.15);
                } else if (type === 'error') {
                    osc.frequency.setValueAtTime(180, ctx.currentTime); // Low note
                    gain.gain.setValueAtTime(0.12, ctx.currentTime);
                    osc.start();
                    gain.gain.exponentialRampToValueAtTime(0.001, ctx.currentTime + 0.35);
                    osc.stop(ctx.currentTime + 0.35);
                } else if (type === 'beep') {
                    osc.frequency.setValueAtTime(600, ctx.currentTime);
                    gain.gain.setValueAtTime(0.04, ctx.currentTime);
                    osc.start();
                    gain.gain.exponentialRampToValueAtTime(0.001, ctx.currentTime + 0.08);
                    osc.stop(ctx.currentTime + 0.08);
                }
            } catch (e) {
                console.warn('Audio API is blocked or not supported in this browser', e);
            }
        }

        // Fullscreen Mode Toggle
        function toggleFullscreen() {
            if (!document.fullscreenElement) {
                document.documentElement.requestFullscreen().catch(err => {
                    console.error(`Error enabling full-screen mode: ${err.message}`);
                });
            } else {
                document.exitFullscreen();
            }
        }
        $('#btn-fullscreen').click(toggleFullscreen);

        // Theme Toggle Programmatic Click Integration
        $('#posThemeToggle').click(function() {
            $('body').toggleClass('dark-mode');
            const isDarkMode = $('body').hasClass('dark-mode');
            
            if (isDarkMode) {
                localStorage.setItem('theme', 'dark');
                $(this).find('i').removeClass('fa-moon').addClass('fa-sun');
            } else {
                localStorage.setItem('theme', 'light');
                $(this).find('i').removeClass('fa-sun').addClass('fa-moon');
            }
            playSound('beep');
        });

        // Initialize theme toggle visual state on load
        if ($('body').hasClass('dark-mode')) {
            $('#posThemeToggle').find('i').removeClass('fa-moon').addClass('fa-sun');
        }

        // Keyboard Shortcuts Handler
        $(window).keydown(function(e) {
            // F1: Focus Search
            if (e.key === 'F1') {
                e.preventDefault();
                $('#pos-search-input').focus().select();
                playSound('beep');
            }
            // F2: Quick Customer Modal
            if (e.key === 'F2') {
                e.preventDefault();
                $('#btn-quick-customer-modal').click();
                playSound('beep');
            }
            // F3: Focus Discount
            if (e.key === 'F3') {
                e.preventDefault();
                $('#cart-discount-input').focus().select();
                playSound('beep');
            }
            // F4: Complete Payment Modal
            if (e.key === 'F4') {
                e.preventDefault();
                $('#btn-trigger-payment').click();
            }
            // F7: Hold Cart
            if (e.key === 'F7') {
                e.preventDefault();
                $('#btn-hold-cart').click();
            }
            // F8: View Held Carts
            if (e.key === 'F8') {
                e.preventDefault();
                $('#btn-resume-carts').click();
            }
            // F9: Clear Cart
            if (e.key === 'F9') {
                e.preventDefault();
                $('#btn-clear-cart').click();
            }
            // F10 or Enter inside Payment Modal: Submit sale
            if (e.key === 'F10') {
                e.preventDefault();
                if ($('#paymentModal').hasClass('show')) {
                    $('#btn-submit-sale').click();
                }
            }
        });

        // 1. Stock indicators updates when selecting warehouse
        function updateStockIndicators() {
            const whId = $('#pos_warehouse_id').val();

            $('.product-pos-card').each(function() {
                const stocks = $(this).data('stocks') || {};
                const currentStock = parseInt(stocks[whId]) || 0;
                const pId = $(this).data('product-id');
                const badge = $(`#stock-badge-${pId}`);

                badge.text(`${currentStock} متوفر`);

                if (currentStock <= 0) {
                    badge.removeClass('bg-success bg-warning text-dark').addClass('bg-danger');
                } else if (currentStock <= 5) {
                    badge.removeClass('bg-success bg-danger').addClass('bg-warning text-dark');
                } else {
                    badge.removeClass('bg-danger bg-warning text-dark').addClass('bg-success');
                }
            });
        }

        $('#pos_warehouse_id').change(function() {
            updateStockIndicators();
            playSound('beep');
        });
        updateStockIndicators(); // Initial trigger

        // 2. Filter products by Category
        $('.category-tab-btn').click(function() {
            $('.category-tab-btn').removeClass('active');
            $(this).addClass('active');

            const catId = $(this).data('cat-id');

            $('.product-item-card-wrapper').each(function() {
                const itemCat = $(this).data('cat');
                if (catId === 'all' || itemCat == catId) {
                    $(this).removeClass('d-none');
                } else {
                    $(this).addClass('d-none');
                }
            });
            playSound('beep');
        });

        // 3. Search filter & Barcode Scan detection
        $('#pos-search-input').on('input', function() {
            const query = $(this).val().toLowerCase().trim();

            $('.product-item-card-wrapper').each(function() {
                const searchTxt = $(this).data('search') || '';
                if (searchTxt.indexOf(query) !== -1) {
                    $(this).removeClass('d-none');
                } else {
                    $(this).addClass('d-none');
                }
            });
        });

        // Search Input Enter key -> Autocomplete Barcode or unique match
        $('#pos-search-input').on('keydown', function(e) {
            if (e.key === 'Enter') {
                e.preventDefault();
                @if(!$system_setting->scanner_active)
                    return;
                @endif
                const query = $(this).val().toLowerCase().trim();
                if (query.length === 0) return;

                let matchedCard = null;

                // A. Check exact barcode match first
                $('.product-pos-card').each(function() {
                    const barcode = ($(this).data('barcode') || '').toString();
                    const sku = ($(this).data('sku') || '').toString();
                    if (barcode === query || sku === query) {
                        matchedCard = $(this);
                        return false; // break
                    }
                });

                // B. If no exact barcode match, check if there is exactly 1 visible card in the filtered grid
                if (!matchedCard) {
                    const visibleWrappers = $('.product-item-card-wrapper:not(.d-none)');
                    if (visibleWrappers.length === 1) {
                        matchedCard = visibleWrappers.find('.product-pos-card');
                    }
                }

                if (matchedCard) {
                    @if($system_setting->scanner_auto_add)
                        matchedCard.click(); // Add to cart
                        $(this).val(''); // Clear search input
                        
                        // Reset grid view
                        $('.product-item-card-wrapper').removeClass('d-none');
                    @else
                        // Just filter and show it
                        $(this).val(query);
                        $('.product-item-card-wrapper').each(function() {
                            const searchTxt = $(this).data('search') || '';
                            if (searchTxt.indexOf(query) !== -1) {
                                $(this).removeClass('d-none');
                            } else {
                                $(this).addClass('d-none');
                            }
                        });
                    @endif
                } else {
                    playSound('error');
                    alert('عذراً، لم يتم العثور على منتج يطابق الباركود أو البحث المدخل.');
                }
            }
        });

        // 4. Cart Logic
        $(document).on('click', '.product-pos-card', function() {
            const pId = $(this).data('product-id');
            const pName = $(this).data('name');
            const pPrice = parseFloat($(this).data('price'));
            const whId = $('#pos_warehouse_id').val();
            const stocks = $(this).data('stocks') || {};
            const available = parseInt(stocks[whId]) || 0;

            const cartItemIndex = cart.findIndex(item => item.product_id === pId);

            if (cartItemIndex !== -1) {
                if (cart[cartItemIndex].quantity >= available) {
                    playSound('error');
                    alert('عذراً، لا يمكنك تجاوز الكمية المتوفرة في هذا المخزن.');
                    return;
                }
                cart[cartItemIndex].quantity++;
                playSound('success');
            } else {
                if (available <= 0) {
                    playSound('error');
                    alert('عذراً، هذا المنتج غير متوفر في المخزن المحدد حالياً.');
                    return;
                }
                cart.push({
                    product_id: pId,
                    name: pName,
                    price: pPrice,
                    quantity: 1,
                    available: available
                });
                playSound('success');
            }

            renderCart();
            
            // Apply flash animation to the row
            const targetRow = $(`.cart-item-row[data-product-id="${pId}"]`);
            if (targetRow.length > 0) {
                targetRow.addClass('new-item-anim');
                setTimeout(() => targetRow.removeClass('new-item-anim'), 600);
            }
        });

        function renderCart() {
            const container = $('#cart-items-container');
            container.empty();

            if (cart.length === 0) {
                $('#cart-empty-message').removeClass('d-none');
                container.append($('#cart-empty-message'));
            } else {
                $('#cart-empty-message').addClass('d-none');

                cart.forEach((item, index) => {
                    const rowHtml = `
                        <div class="cart-item-row" data-product-id="${item.product_id}">
                            <div class="cart-item-info">
                                <div class="cart-item-name" title="${item.name}">${item.name}</div>
                                <div class="cart-item-price">${item.price.toFixed(2)} ${systemCurrency}</div>
                            </div>
                            <div class="cart-item-actions">
                                <button type="button" class="qty-btn btn-qty-minus" data-idx="${index}">-</button>
                                <input type="number" class="qty-input-inline qty-change-input" data-idx="${index}" value="${item.quantity}" min="1" max="${item.available}">
                                <button type="button" class="qty-btn btn-qty-plus" data-idx="${index}">+</button>
                                <button type="button" class="btn btn-sm btn-outline-danger border-0 ms-1 btn-remove-cart-item" data-idx="${index}">
                                    <i class="fa-solid fa-trash-can"></i>
                                </button>
                            </div>
                        </div>
                    `;
                    container.append(rowHtml);
                });
            }

            calculateCart();
        }

        // Handle direct inline quantity changes
        $(document).on('change input', '.qty-change-input', function() {
            const idx = $(this).data('idx');
            let val = parseInt($(this).val()) || 1;
            const maxVal = parseInt(cart[idx].available) || 0;

            if (val > maxVal) {
                playSound('error');
                alert(`عذراً، الكمية المتوفرة بالمخزن هي ${maxVal} فقط.`);
                val = maxVal;
                $(this).val(val);
            } else if (val < 1) {
                val = 1;
                $(this).val(val);
            }

            cart[idx].quantity = val;
            calculateCart();
        });

        // Qty Increment/Decrement Buttons
        $(document).on('click', '.btn-qty-plus', function() {
            const idx = $(this).data('idx');
            if (cart[idx].quantity >= cart[idx].available) {
                playSound('error');
                alert('عذراً، لا يمكنك تجاوز الكمية المتوفرة في المخزن.');
                return;
            }
            cart[idx].quantity++;
            playSound('beep');
            renderCart();
        });

        $(document).on('click', '.btn-qty-minus', function() {
            const idx = $(this).data('idx');
            if (cart[idx].quantity > 1) {
                cart[idx].quantity--;
                playSound('beep');
            } else {
                cart.splice(idx, 1);
                playSound('error');
            }
            renderCart();
        });

        $(document).on('click', '.btn-remove-cart-item', function() {
            const idx = $(this).data('idx');
            cart.splice(idx, 1);
            playSound('error');
            renderCart();
        });

        // Clear Cart button
        $('#btn-clear-cart').click(function() {
            if (cart.length === 0) return;
            if (confirm('هل أنت متأكد من رغبتك في تفريغ سلة البيع؟')) {
                cart = [];
                renderCart();
                $('#cart-discount-input').val(0);
                playSound('error');
            }
        });

        // Trigger changes on discount input/type
        $('#cart-discount-input, #cart-discount-type').on('input change', calculateCart);

        function calculateCart() {
            let subtotal = 0;
            cart.forEach(item => {
                subtotal += item.price * item.quantity;
            });

            // Discount
            const discVal = parseFloat($('#cart-discount-input').val()) || 0;
            const discType = $('#cart-discount-type').val();
            let discount = 0;

            if (discType === 'percent') {
                discount = (subtotal * discVal) / 100;
            } else {
                discount = discVal;
            }
            discount = Math.min(discount, subtotal);

            const taxable = subtotal - discount;
            const tax = (taxable * {{ $system_setting->tax_rate }}) / 100;
            const total = taxable + tax;

            $('#cart-subtotal').text(`${subtotal.toFixed(2)} ${systemCurrency}`);
            $('#cart-tax').text(`${tax.toFixed(2)} ${systemCurrency}`);
            $('#cart-total').text(`${total.toFixed(2)} ${systemCurrency}`);

            return {
                subtotal,
                discount,
                tax,
                total
            };
        }

        // 5. Payment Modal Trigger & Fast Cash calculations
        $('#btn-trigger-payment').click(function() {
            if (cart.length === 0) {
                playSound('error');
                alert('الرجاء إضافة منتجات للسلة أولاً.');
                return;
            }

            const calc = calculateCart();
            $('#modal-invoice-total').text(`${calc.total.toFixed(2)} ${systemCurrency}`);
            
            // Reset payment method to cash by default
            $('#pay_cash').prop('checked', true);
            $('#quick-cash-container').removeClass('d-none'); // Show quick cash for cash payment
            $('#modal_amount_paid').val(calc.total.toFixed(2));
            $('#modal-invoice-change').text(`0.00 ${systemCurrency}`);
            $('#modal-invoice-change').removeClass('text-danger').addClass('text-success');
            $('#modal-invoice-change-lbl').text('المبلغ المتبقي للعميل (الباقي)');

            playSound('beep');
            const myModal = new bootstrap.Modal(document.getElementById('paymentModal'));
            myModal.show();
        });

        // Quick Cash Buttons Click handlers
        $(document).on('click', '.btn-quick-cash', function() {
            const amtType = $(this).data('amount');
            const calc = calculateCart();
            
            if (amtType === 'full') {
                $('#modal_amount_paid').val(calc.total.toFixed(2));
            } else {
                const clickAmount = parseFloat(amtType);
                $('#modal_amount_paid').val(clickAmount.toFixed(2));
            }
            
            playSound('beep');
            updateChangeDisplay();
        });

        $('input[name="modal_payment_method"]').change(function() {
            const method = $(this).val();
            const calc = calculateCart();
            const custId = $('#pos_customer_id').val();

            if (method === 'debt') {
                // Quick cash buttons make no sense for debt
                $('#quick-cash-container').addClass('d-none');
                
                if (!custId) {
                    playSound('error');
                    alert('عذراً، يجب اختيار عميل مسجل من القائمة لإتمام عملية البيع الآجل.');
                    $('#pay_cash').prop('checked', true);
                    $('#quick-cash-container').removeClass('d-none');
                    $('#modal_amount_paid').val(calc.total.toFixed(2));
                    updateChangeDisplay();
                    return;
                }
                
                // For debt, default amount paid is 0
                $('#modal_amount_paid').val('0.00');
                $('#modal-invoice-change-lbl').text('المبلغ المتبقي كدين على العميل');
                $('#modal-invoice-change').removeClass('text-success').addClass('text-danger');
            } else {
                // Show quick cash buttons for other methods
                $('#quick-cash-container').removeClass('d-none');
                $('#modal_amount_paid').val(calc.total.toFixed(2));
                $('#modal-invoice-change-lbl').text('المبلغ المتبقي للعميل (الباقي)');
                $('#modal-invoice-change').removeClass('text-danger').addClass('text-success');
            }
            playSound('beep');
            updateChangeDisplay();
        });

        function updateChangeDisplay() {
            const calc = calculateCart();
            const paid = parseFloat($('#modal_amount_paid').val()) || 0;
            const method = $('input[name="modal_payment_method"]:checked').val();
            
            if (method === 'debt') {
                const remainingDebt = Math.max(0, calc.total - paid);
                $('#modal-invoice-change').text(`${remainingDebt.toFixed(2)} ${systemCurrency}`);
            } else {
                const change = Math.max(0, paid - calc.total);
                $('#modal-invoice-change').text(`${change.toFixed(2)} ${systemCurrency}`);
            }
        }

        $('#modal_amount_paid').on('input', updateChangeDisplay);

        // 6. Submit Sale
        $('#btn-submit-sale').click(function() {
            const branchId = $('#pos_branch_id').val();
            const whId = $('#pos_warehouse_id').val();
            const cashierId = $('#pos_cashier_id').val();
            const customerId = $('#pos_customer_id').val();
            const paymentMethod = $('input[name="modal_payment_method"]:checked').val();
            const discVal = parseFloat($('#cart-discount-input').val()) || 0;
            const discType = $('#cart-discount-type').val();
            const amountPaid = parseFloat($('#modal_amount_paid').val()) || 0;

            const items = cart.map(item => {
                return {
                    product_id: item.product_id,
                    quantity: item.quantity,
                    unit_price: item.price
                };
            });

            // Loading state UI
            const originalBtnHtml = $(this).html();
            $(this).html('<i class="fa-solid fa-spinner fa-spin me-1"></i> جاري الحفظ...').prop('disabled', true);

            $.ajax({
                url: "{{ route('cashier.pos.store') }}",
                type: "POST",
                data: {
                    _token: "{{ csrf_token() }}",
                    branch_id: branchId,
                    warehouse_id: whId,
                    cashier_id: cashierId,
                    customer_id: customerId,
                    payment_method: paymentMethod,
                    discount_amount: discVal,
                    discount_type: discType,
                    amount_paid: amountPaid,
                    items: items
                },
                success: function(response) {
                    $('#btn-submit-sale').html(originalBtnHtml).prop('disabled', false);
                    if (response.success) {
                        playSound('success');

                        // Close Payment Modal
                        bootstrap.Modal.getInstance(document.getElementById('paymentModal')).hide();

                        // Populate Thermal Receipt view
                        populateReceipt(response.sale);

                        // Show Receipt Modal
                        const receiptModal = new bootstrap.Modal(document.getElementById('receiptModal'));
                        receiptModal.show();

                        // Clear Cart
                        cart = [];
                        renderCart();
                        $('#cart-discount-input').val(0);

                        // Reload Stocks dynamically
                        response.sale.items.forEach(item => {
                            const pCard = $(`.product-pos-card[data-product-id="${item.product_id}"]`);
                            if (pCard.length > 0) {
                                let stocks = pCard.data('stocks') || {};
                                stocks[whId] = (stocks[whId] || 0) - item.quantity;
                                pCard.data('stocks', stocks);
                            }
                        });
                        updateStockIndicators();
                    } else {
                        playSound('error');
                        alert('حدث خطأ: ' + response.message);
                    }
                },
                error: function(xhr) {
                    $('#btn-submit-sale').html(originalBtnHtml).prop('disabled', false);
                    playSound('error');
                    const errors = xhr.responseJSON;
                    alert('فشلت العملية: ' + (errors ? errors.message : xhr.statusText));
                }
            });
        });

        // 7. Thermal Receipt rendering
        function populateReceipt(sale) {
            const container = $('#thermal-receipt-modal');
            container.empty();

            const cName = sale.customer ? sale.customer.name : 'زبون نقدي';
            const changeAmt = parseFloat(sale.change_amount) || 0;

            let itemsHtml = '';
            sale.items.forEach(item => {
                itemsHtml += `
                    <div class="d-flex justify-content-between mb-1 small text-dark">
                        <span>${item.product_name} x ${item.quantity}</span>
                        <span>${parseFloat(item.total).toFixed(2)}</span>
                    </div>
                `;
            });

            const html = `
                <div class="text-dark">
                    <h5 class="fw-bold mb-1">${sale.branch ? sale.branch.name : 'كاشير الذكي'}</h5>
                    <p class="small text-muted mb-2">${sale.branch ? sale.branch.address || '' : ''}</p>
                    <hr class="my-1 border-dark">
                    <div class="text-start small mb-2" style="font-size: 0.75rem; text-align: right !important;">
                        <div><strong>رقم الفاتورة:</strong> #${sale.invoice_number}</div>
                        <div><strong>التاريخ:</strong> ${new Date(sale.created_at).toLocaleString('ar-SA')}</div>
                        <div><strong>الصراف:</strong> ${sale.cashier ? sale.cashier.name : ''}</div>
                    </div>
                    <hr class="my-1 border-dark">
                    <div class="mb-2">
                        ${itemsHtml}
                    </div>
                    <hr class="my-1 border-dark">
                    <div class="d-flex justify-content-between mb-1 small">
                        <span>العميل:</span>
                        <span>${cName}</span>
                    </div>
                    <div class="d-flex justify-content-between mb-1 small">
                        <span>طريقة الدفع:</span>
                        <span>${sale.payment_method === 'cash' ? 'نقدي' : (sale.payment_method === 'card' ? 'شبكة' : (sale.payment_method === 'debt' ? 'آجل' : 'متعدد'))}</span>
                    </div>
                    <hr class="my-1 border-dark">
                    <div class="d-flex justify-content-between mb-1 small">
                        <span>المجموع الفرعي:</span>
                        <span>${parseFloat(sale.subtotal).toFixed(2)} ${systemCurrency}</span>
                    </div>
                    <div class="d-flex justify-content-between mb-1 small">
                        <span>الخصم:</span>
                        <span>${parseFloat(sale.discount_amount).toFixed(2)} ${systemCurrency}</span>
                    </div>
                    <div class="d-flex justify-content-between mb-1 small">
                        <span>الضريبة (${sale.tax_rate}%):</span>
                        <span>${parseFloat(sale.tax_amount).toFixed(2)} ${systemCurrency}</span>
                    </div>
                    <div class="d-flex justify-content-between mb-1 fw-bold">
                        <span>الإجمالي:</span>
                        <span>${parseFloat(sale.total_amount).toFixed(2)} ${systemCurrency}</span>
                    </div>
                    <hr class="my-1 border-dark">
                    <div class="d-flex justify-content-between mb-1 small">
                        <span>المبلغ المدفوع:</span>
                        <span>${parseFloat(sale.amount_paid).toFixed(2)} ${systemCurrency}</span>
                    </div>
                    ${sale.payment_method === 'debt' ? `
                    <div class="d-flex justify-content-between mb-1 small text-danger fw-bold">
                        <span>المتبقي كدين:</span>
                        <span>${(parseFloat(sale.total_amount) - parseFloat(sale.amount_paid)).toFixed(2)} ${systemCurrency}</span>
                    </div>
                    ` : `
                    <div class="d-flex justify-content-between mb-1 small">
                        <span>المتبقي (الباقي):</span>
                        <span>${changeAmt.toFixed(2)} ${systemCurrency}</span>
                    </div>
                    `}
                    <hr class="my-2 border-dark">
                    <p class="mb-0 small fw-bold">شكراً لزيارتكم! نأمل رؤيتكم قريباً.</p>
                </div>
            `;

            container.html(html);
        }

        // 8. Quick Customer Creation Integration
        $('#btn-quick-customer-modal').click(function() {
            $('#quick-cust-error').addClass('d-none').text('');
            $('#quick-customer-form')[0].reset();
            const quickModal = new bootstrap.Modal(document.getElementById('quickCustomerModal'));
            quickModal.show();
        });

        $('#btn-submit-quick-customer').click(function() {
            const name = $('#quick_customer_name').val().trim();
            const phone = $('#quick_customer_phone').val().trim();

            if (!name) {
                $('#quick-cust-error').removeClass('d-none').text('يرجى كتابة اسم العميل أولاً.');
                playSound('error');
                return;
            }

            const btn = $(this);
            const originalText = btn.html();
            btn.html('<i class="fa-solid fa-spinner fa-spin me-1"></i> حفظ...').prop('disabled', true);

            $.ajax({
                url: "{{ route('cashier.customers.quick-store') }}",
                type: "POST",
                data: {
                    _token: "{{ csrf_token() }}",
                    name: name,
                    phone: phone
                },
                success: function(response) {
                    btn.html(originalText).prop('disabled', false);
                    if (response.success) {
                        playSound('success');
                        
                        // Add customer to dropdown option and select it
                        const newOption = new Option(
                            `${response.customer.name} ${response.customer.phone ? '('+response.customer.phone+')' : ''}`, 
                            response.customer.id, 
                            true, 
                            true
                        );
                        $('#pos_customer_id').append(newOption).trigger('change');

                        bootstrap.Modal.getInstance(document.getElementById('quickCustomerModal')).hide();
                    } else {
                        playSound('error');
                        $('#quick-cust-error').removeClass('d-none').text(response.message || 'حدث خطأ ما.');
                    }
                },
                error: function(xhr) {
                    btn.html(originalText).prop('disabled', false);
                    playSound('error');
                    const err = xhr.responseJSON;
                    $('#quick-cust-error').removeClass('d-none').text(err && err.message ? err.message : 'فشلت إضافة العميل. الهاتف قد يكون مكرراً.');
                }
            });
        });

        // 9. LocalStorage Hold / Resume Carts logic
        function updateHeldBadge() {
            const held = JSON.parse(localStorage.getItem('pos_held_carts')) || [];
            if (held.length > 0) {
                $('#held-carts-badge').text(held.length).removeClass('d-none');
            } else {
                $('#held-carts-badge').addClass('d-none');
            }
        }
        updateHeldBadge();

        $('#btn-hold-cart').click(function() {
            if (cart.length === 0) {
                playSound('error');
                alert('عذراً، السلة فارغة. لا يمكن تعليق فاتورة فارغة.');
                return;
            }

            const timeStr = new Date().toLocaleTimeString('ar-SA', { hour: '2-digit', minute: '2-digit', second: '2-digit' });
            let seq = parseInt(localStorage.getItem('pos_held_seq')) || 1;
            const code = `SUSP-${seq}-${timeStr}`;

            const heldData = {
                code: code,
                cart: cart,
                discountVal: $('#cart-discount-input').val(),
                discountType: $('#cart-discount-type').val(),
                customerId: $('#pos_customer_id').val()
            };

            const heldList = JSON.parse(localStorage.getItem('pos_held_carts')) || [];
            heldList.push(heldData);
            
            localStorage.setItem('pos_held_carts', JSON.stringify(heldList));
            localStorage.setItem('pos_held_seq', seq + 1);

            playSound('success');
            alert(`تم تعليق الفاتورة بنجاح بالرمز: ${code}`);

            // Reset current Cart UI
            cart = [];
            renderCart();
            $('#cart-discount-input').val(0);
            $('#pos_customer_id').val('').trigger('change');
            
            updateHeldBadge();
        });

        $('#btn-resume-carts').click(function() {
            const heldList = JSON.parse(localStorage.getItem('pos_held_carts')) || [];
            const container = $('#held-carts-list-body');
            container.empty();

            if (heldList.length === 0) {
                container.append('<tr><td colspan="4" class="text-center py-4 text-muted small">لا توجد أي فواتير معلقة حالياً.</td></tr>');
            } else {
                heldList.forEach((held, idx) => {
                    let totalCount = 0;
                    held.cart.forEach(i => totalCount += i.quantity);

                    const row = `
                        <tr>
                            <td class="fw-bold text-primary">${held.code}</td>
                            <td>${held.customerId ? 'عميل محدد' : 'زبون نقدي'}</td>
                            <td><span class="badge bg-secondary">${totalCount} مواد</span></td>
                            <td class="text-end">
                                <button type="button" class="btn btn-sm btn-success btn-action-resume fw-bold rounded-pill px-3 py-1 text-white border-0 me-1" data-idx="${idx}">استعادة</button>
                                <button type="button" class="btn btn-sm btn-outline-danger btn-action-delete-held rounded-circle" data-idx="${idx}" style="width:28px; height:28px; padding:0;"><i class="fa-solid fa-trash"></i></button>
                            </td>
                        </tr>
                    `;
                    container.append(row);
                });
            }

            playSound('beep');
            const heldModal = new bootstrap.Modal(document.getElementById('heldCartsModal'));
            heldModal.show();
        });

        $(document).on('click', '.btn-action-resume', function() {
            const idx = $(this).data('idx');
            const heldList = JSON.parse(localStorage.getItem('pos_held_carts')) || [];
            const target = heldList[idx];

            if (target) {
                // If there's already items in the current cart, ask if they want to overwrite
                if (cart.length > 0 && !confirm('لديك منتجات نشطة في السلة حالياً. هل ترغب في الكتابة فوقها بالملف المعلق؟')) {
                    return;
                }

                // Load to active POS
                cart = target.cart;
                $('#cart-discount-input').val(target.discountVal);
                $('#cart-discount-type').val(target.discountType);
                $('#pos_customer_id').val(target.customerId).trigger('change');

                renderCart();
                playSound('success');

                // Delete from held storage list
                heldList.splice(idx, 1);
                localStorage.setItem('pos_held_carts', JSON.stringify(heldList));
                updateHeldBadge();

                bootstrap.Modal.getInstance(document.getElementById('heldCartsModal')).hide();
            }
        });

        $(document).on('click', '.btn-action-delete-held', function() {
            if (confirm('هل أنت متأكد من حذف هذه الفاتورة المعلقة نهائياً؟')) {
                const idx = $(this).data('idx');
                const heldList = JSON.parse(localStorage.getItem('pos_held_carts')) || [];
                heldList.splice(idx, 1);
                localStorage.setItem('pos_held_carts', JSON.stringify(heldList));
                updateHeldBadge();
                playSound('error');
                
                // Re-render modal table list
                $('#btn-resume-carts').click();
            }
        });

        // 10. Shortcut help modal display
        $('#btn-shortcut-help').click(function() {
            playSound('beep');
            const helpModal = new bootstrap.Modal(document.getElementById('shortcutHelpModal'));
            helpModal.show();
        });
    });
</script>
@endsection

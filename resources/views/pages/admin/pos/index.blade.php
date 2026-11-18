@extends('layouts.admin.app')

@section('title', 'شاشة البيع POS | نظام كاشير الذكي')

@section('styles')
<style>
    /* POS Page Layout Adjustments */
    #page-content-wrapper {
        display: flex;
        flex-direction: column;
        height: 100vh;
        overflow: hidden;
    }
    .navbar {
        display: none !important; /* Hide navbar on POS screen for full screen cash register feel */
    }
    .pos-container {
        display: flex;
        height: calc(100vh - 20px);
        margin: 10px;
        gap: 15px;
    }

    /* Panels Styling */
    .pos-cart-panel {
        flex: 0 0 420px;
        background: var(--card-bg);
        border: 1px solid var(--border-color);
        border-radius: 16px;
        display: flex;
        flex-direction: column;
        box-shadow: var(--shadow-md);
        overflow: hidden;
    }
    .pos-products-panel {
        flex: 1;
        background: var(--card-bg);
        border: 1px solid var(--border-color);
        border-radius: 16px;
        display: flex;
        flex-direction: column;
        box-shadow: var(--shadow-md);
        overflow: hidden;
        padding: 20px;
    }

    /* Cart Scroll Area */
    .cart-items-wrapper {
        flex-grow: 1;
        overflow-y: auto;
        padding: 15px;
    }
    .cart-item-row {
        display: flex;
        align-items: center;
        justify-content: space-between;
        padding: 12px 0;
        border-bottom: 1px dashed var(--border-color);
    }
    .cart-item-info {
        flex: 1;
        min-width: 0;
        padding-left: 10px;
    }
    .cart-item-name {
        font-weight: 700;
        font-size: 0.95rem;
        color: var(--text-main);
        margin-bottom: 2px;
    }
    .cart-item-price {
        font-size: 0.85rem;
        color: var(--text-muted);
    }
    .cart-item-actions {
        display: flex;
        align-items: center;
        gap: 8px;
    }
    .qty-btn {
        width: 28px;
        height: 28px;
        border-radius: 50%;
        border: 1px solid var(--border-color);
        background: var(--bg-light);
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
    .qty-val {
        font-weight: 700;
        width: 25px;
        text-align: center;
    }

    /* Product Grid Cards */
    .category-tab-btn {
        border-radius: 30px;
        padding: 8px 20px;
        font-weight: 600;
        font-size: 0.9rem;
        border: 1px solid var(--border-color);
        background: var(--bg-light);
        color: var(--text-muted);
        cursor: pointer;
        transition: all 0.2s;
    }
    .category-tab-btn.active, .category-tab-btn:hover {
        background: var(--primary-color);
        color: white;
        border-color: var(--primary-color);
    }

    .products-scroll-grid {
        flex-grow: 1;
        overflow-y: auto;
        margin-top: 15px;
        padding-right: 5px;
    }
    .product-pos-card {
        border: 1px solid var(--border-color);
        border-radius: 12px;
        background: var(--bg-light);
        cursor: pointer;
        transition: all 0.2s;
        position: relative;
        overflow: hidden;
    }
    .product-pos-card:hover {
        transform: translateY(-3px);
        box-shadow: var(--shadow-md);
        border-color: var(--primary-color);
    }
    .product-pos-card .card-body {
        padding: 15px;
    }
    .product-pos-stock {
        position: absolute;
        top: 10px;
        right: 10px;
        font-size: 0.75rem;
        font-weight: 700;
        padding: 3px 8px;
        border-radius: 30px;
    }
    .product-pos-price {
        font-size: 1.1rem;
        font-weight: 800;
        color: var(--primary-color);
    }

    /* Summary Section */
    .cart-summary-section {
        background: var(--bg-light);
        border-top: 1px solid var(--border-color);
        padding: 20px;
    }

    /* Receipt Print Styling */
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
            padding: 5mm;
        }
    }
</style>
@endsection

@section('content')
<div class="pos-container">

    <!-- Left Panel: Cart & Actions -->
    <div class="pos-cart-panel">
        <!-- Cart Header: Context Selection -->
        <div class="p-3 border-bottom border-light-subtle bg-light">
            <div class="d-flex justify-content-between align-items-center mb-3">
                <h5 class="fw-bold mb-0 text-main"><i class="fa-solid fa-calculator me-1 text-primary"></i> الفاتورة الحالية</h5>
                <a href="{{ route('admin.dashboard') }}" class="btn btn-sm btn-outline-secondary rounded-pill px-3" title="العودة للرئيسية">
                    <i class="fa-solid fa-arrow-right"></i> الرئيسية
                </a>
            </div>

            <!-- Branch, Warehouse & Cashier Context Dropdowns -->
            <div class="row g-2">
                <div class="col-4">
                    <select id="pos_branch_id" class="form-select form-select-sm" required style="font-size: 0.75rem;">
                        @foreach($branches as $branch)
                        <option value="{{ $branch->id }}">{{ $branch->name }}</option>
                        @endforeach
                    </select>
                </div>
                <div class="col-4">
                    <select id="pos_warehouse_id" class="form-select form-select-sm" required style="font-size: 0.75rem;">
                        @foreach($warehouses as $warehouse)
                        <option value="{{ $warehouse->id }}">{{ $warehouse->name }}</option>
                        @endforeach
                    </select>
                </div>
                <div class="col-4">
                    <select id="pos_cashier_id" class="form-select form-select-sm" required style="font-size: 0.75rem;">
                        @foreach($cashiers as $cashier)
                        <option value="{{ $cashier->id }}">{{ $cashier->name }}</option>
                        @endforeach
                    </select>
                </div>
            </div>

            <!-- Customer Selection Dropdown -->
            <div class="mt-2">
                <select id="pos_customer_id" class="form-select form-select-sm" style="font-size: 0.75rem;">
                    <option value="">عميل نقدي (سفري)</option>
                    @foreach($customers as $cust)
                    <option value="{{ $cust->id }}">{{ $cust->name }} @if($cust->phone) ({{ $cust->phone }}) @endif</option>
                    @endforeach
                </select>
            </div>

        </div>

        <!-- Cart Items Area -->
        <div class="cart-items-wrapper" id="cart-items-container">
            <!-- Dynamic Cart Items list -->
            <div class="text-center py-5 text-muted opacity-50" id="cart-empty-message">
                <i class="fa-solid fa-shopping-basket fs-1 mb-2"></i>
                <p class="mb-0">السلة فارغة. اضغط على المنتجات لإضافتها.</p>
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
                <span class="text-muted small">الخصم:</span>
                <div class="d-flex align-items-center gap-1">
                    <input type="number" id="cart-discount-input" class="form-control form-control-sm text-center py-0" value="0" min="0" style="width: 60px; font-size: 0.8rem;">
                    <select id="cart-discount-type" class="form-select form-select-sm py-0" style="width: 55px; font-size: 0.8rem;">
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
                <span class="h4 mb-0 fw-bold text-primary" id="cart-total">0.00 {{ $system_setting->currency }}</span>
            </div>

            <button type="button" class="btn btn-primary w-100 py-3 rounded-3 border-0 fw-bold text-uppercase shadow-sm" id="btn-trigger-payment" style="background-color: var(--primary-color);">
                <i class="fa-solid fa-credit-card me-1"></i> إتمام عملية الدفع
            </button>
        </div>
    </div>

    <!-- Right Panel: Products Grid & Filtering -->
    <div class="pos-products-panel">
        <!-- Filter Tools -->
        <div class="d-flex flex-column flex-sm-row justify-content-between align-items-stretch align-items-sm-center gap-3">
            <!-- Search bar -->
            <div class="position-relative navbar-search flex-grow-1" style="max-width: 100%;">
                <i class="fa-solid fa-magnifying-glass"></i>
                <input type="text" id="pos-search-input" placeholder="ابحث باسم المنتج، الكود أو الباركود...">
            </div>

            <!-- Theme Toggle & Screen control -->
            <div class="d-flex align-items-center gap-2">
                <button class="btn btn-outline-secondary rounded-circle btn-action-nav" id="btn-fullscreen" title="ملء الشاشة">
                    <i class="fa-solid fa-expand"></i>
                </button>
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
                    <div class="card product-pos-card border-0" data-product-id="{{ $p->id }}" data-name="{{ $p->name }}" data-price="{{ $p->selling_price }}" data-min-stock="{{ $p->minimum_quantity }}" data-stocks='@json($p->stocks->pluck("quantity", "warehouse_id"))'>
                        <!-- Dynamic Stock Badge -->
                        <span class="product-pos-stock badge bg-success text-white" id="stock-badge-{{ $p->id }}">0 متوفر</span>
                        <div class="card-body">
                            <h6 class="fw-bold mb-1 text-truncate text-main" title="{{ $p->name }}">{{ $p->name }}</h6>
                            <small class="text-muted d-block mb-2">SKU: {{ $p->sku ?? '-' }}</small>
                            <div class="d-flex justify-content-between align-items-center">
                                <span class="product-pos-price">{{ number_format($p->selling_price, 2) }}</span>
                                <span class="small text-muted">{{ $system_setting->currency }}</span>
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
                    <h2 class="fw-bold text-primary" id="modal-invoice-total">0.00 {{ $system_setting->currency }}</h2>
                </div>

                <div class="mb-3">
                    <label class="form-label fw-bold">طريقة الدفع</label>
                    <div class="row g-2">
                        <div class="col-3">
                            <input type="radio" class="btn-check" name="modal_payment_method" id="pay_cash" value="cash" checked>
                            <label class="btn btn-outline-primary w-100 py-3 fw-bold" for="pay_cash" style="font-size: 0.8rem; padding: 10px 0 !important;">
                                <i class="fa-solid fa-money-bill-wave d-block mb-1 fs-5"></i> نقدي
                            </label>
                        </div>
                        <div class="col-3">
                            <input type="radio" class="btn-check" name="modal_payment_method" id="pay_card" value="card">
                            <label class="btn btn-outline-primary w-100 py-3 fw-bold" for="pay_card" style="font-size: 0.8rem; padding: 10px 0 !important;">
                                <i class="fa-solid fa-credit-card d-block mb-1 fs-5"></i> بطاقة
                            </label>
                        </div>
                        <div class="col-3">
                            <input type="radio" class="btn-check" name="modal_payment_method" id="pay_split" value="split">
                            <label class="btn btn-outline-primary w-100 py-3 fw-bold" for="pay_split" style="font-size: 0.8rem; padding: 10px 0 !important;">
                                <i class="fa-solid fa-exchange-alt d-block mb-1 fs-5"></i> متعدد
                            </label>
                        </div>
                        <div class="col-3">
                            <input type="radio" class="btn-check" name="modal_payment_method" id="pay_debt" value="debt">
                            <label class="btn btn-outline-primary w-100 py-3 fw-bold" for="pay_debt" style="font-size: 0.8rem; padding: 10px 0 !important;" id="lbl_pay_debt">
                                <i class="fa-solid fa-file-invoice-dollar d-block mb-1 fs-5"></i> آجل
                            </label>
                        </div>
                    </div>
                </div>

                <div class="mb-3">
                    <label for="modal_amount_paid" class="form-label fw-bold">المبلغ المستلم من العميل ({{ $system_setting->currency }})</label>
                    <input type="number" step="0.01" id="modal_amount_paid" class="form-control form-control-lg fw-bold" placeholder="0.00" style="border: 1px solid var(--border-color); color: var(--text-main); background-color: var(--bg-light);">
                </div>

                <div class="mb-3 text-center bg-light p-3 rounded-3" style="border: 1px dashed var(--border-color);">
                    <span class="text-muted d-block small mb-1" id="modal-invoice-change-lbl">المبلغ المتبقي للعميل (الباقي)</span>
                    <h4 class="fw-bold text-success mb-0" id="modal-invoice-change">0.00 {{ $system_setting->currency }}</h4>
                </div>
            </div>
            <div class="modal-footer border-0">
                <button type="button" class="btn btn-outline-secondary rounded-pill px-4" data-bs-dismiss="modal">إلغاء</button>
                <button type="button" class="btn btn-success rounded-pill px-4 border-0" id="btn-submit-sale" style="background-color: #10b981;">
                    <i class="fa-solid fa-circle-check me-1"></i> تأكيد وحفظ الفاتورة
                </button>
            </div>
        </div>
    </div>
</div>

<!-- Receipt Thermal Modal (Hidden normally, triggers print) -->
<div class="modal fade" id="receiptModal" tabindex="-1" aria-labelledby="receiptModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered" style="max-width: 400px;">
        <div class="modal-content border-0 shadow-lg text-dark bg-white">
            <div class="modal-body p-4 text-center" id="thermal-receipt-modal">
                <!-- Receipt details populated via JS -->
            </div>
            <div class="modal-footer border-0 justify-content-center">
                <button type="button" class="btn btn-primary rounded-pill px-4" onclick="window.print();">
                    <i class="fa-solid fa-print"></i> طباعة الفاتورة
                </button>
                <button type="button" class="btn btn-outline-secondary rounded-pill px-4" data-bs-dismiss="modal">إغلاق</button>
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

        // Fullscreen Mode Toggle
        $('#btn-fullscreen').click(function() {
            if (!document.fullscreenElement) {
                document.documentElement.requestFullscreen().catch(err => {
                    console.error(`Error enabling full-screen mode: ${err.message}`);
                });
            } else {
                document.exitFullscreen();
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
                const minStock = parseInt($(this).data('min-stock')) || 0;

                badge.text(`${currentStock} متوفر`);

                if (currentStock <= 0) {
                    badge.removeClass('bg-success bg-warning text-dark').addClass('bg-danger');
                } else if (currentStock <= minStock) {
                    badge.removeClass('bg-success bg-danger').addClass('bg-warning text-dark');
                } else {
                    badge.removeClass('bg-danger bg-warning text-dark').addClass('bg-success');
                }
            });
        }

        $('#pos_warehouse_id').change(updateStockIndicators);
        updateStockIndicators(); // Initial triggers

        // 2. Filters products by Category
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
        });

        // 3. Search filter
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

            // Check if product is in cart
            const cartItemIndex = cart.findIndex(item => item.product_id === pId);

            if (cartItemIndex !== -1) {
                if (cart[cartItemIndex].quantity >= available) {
                    alert('عذراً، لا يمكنك تجاوز الكمية المتوفرة في المخزن.');
                    return;
                }
                cart[cartItemIndex].quantity++;
            } else {
                if (available <= 0) {
                    alert('عذراً، هذا المنتج غير متوفر في المخزن المحدد.');
                    return;
                }
                cart.push({
                    product_id: pId,
                    name: pName,
                    price: pPrice,
                    quantity: 1,
                    available: available
                });
            }

            renderCart();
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
                        <div class="cart-item-row">
                            <div class="cart-item-info">
                                <div class="cart-item-name">${item.name}</div>
                                <div class="cart-item-price">${item.price.toFixed(2)} ${systemCurrency}</div>
                            </div>
                            <div class="cart-item-actions">
                                <button type="button" class="qty-btn btn-qty-minus" data-idx="${index}">-</button>
                                <span class="qty-val">${item.quantity}</span>
                                <button type="button" class="qty-btn btn-qty-plus" data-idx="${index}">+</button>
                                <button type="button" class="btn btn-sm btn-outline-danger border-0 ms-2 btn-remove-cart-item" data-idx="${index}">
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

        // Qty Increment/Decrement
        $(document).on('click', '.btn-qty-plus', function() {
            const idx = $(this).data('idx');
            if (cart[idx].quantity >= cart[idx].available) {
                alert('عذراً، لا يمكنك تجاوز الكمية المتوفرة في المخزن.');
                return;
            }
            cart[idx].quantity++;
            renderCart();
        });

        $(document).on('click', '.btn-qty-minus', function() {
            const idx = $(this).data('idx');
            if (cart[idx].quantity > 1) {
                cart[idx].quantity--;
            } else {
                cart.splice(idx, 1);
            }
            renderCart();
        });

        $(document).on('click', '.btn-remove-cart-item', function() {
            const idx = $(this).data('idx');
            cart.splice(idx, 1);
            renderCart();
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

        // 5. Payment calculations in Modal
        $('#btn-trigger-payment').click(function() {
            if (cart.length === 0) {
                alert('الرجاء إضافة منتجات للسلة أولاً.');
                return;
            }

            const calc = calculateCart();
            $('#modal-invoice-total').text(`${calc.total.toFixed(2)} ${systemCurrency}`);
            
            // Reset payment method to cash by default
            $('#pay_cash').prop('checked', true);
            $('#modal_amount_paid').val(calc.total.toFixed(2));
            $('#modal-invoice-change').text(`0.00 ${systemCurrency}`);
            $('#modal-invoice-change').removeClass('text-danger').addClass('text-success');
            $('#modal-invoice-change-lbl').text('المبلغ المتبقي للعميل (الباقي)');

            const myModal = new bootstrap.Modal(document.getElementById('paymentModal'));
            myModal.show();
        });

        $('input[name="modal_payment_method"]').change(function() {
            const method = $(this).val();
            const calc = calculateCart();
            const custId = $('#pos_customer_id').val();

            if (method === 'debt') {
                if (!custId) {
                    alert('عذراً، يجب اختيار عميل مسجل لإتمام عملية البيع الآجل.');
                    $('#pay_cash').prop('checked', true);
                    $('#modal_amount_paid').val(calc.total.toFixed(2));
                    updateChangeDisplay();
                    return;
                }
                
                // For debt, default amount paid is 0
                $('#modal_amount_paid').val('0.00');
                $('#modal-invoice-change-lbl').text('المبلغ المتبقي كدين على العميل');
                $('#modal-invoice-change').removeClass('text-success').addClass('text-danger');
            } else {
                $('#modal_amount_paid').val(calc.total.toFixed(2));
                $('#modal-invoice-change-lbl').text('المبلغ المتبقي للعميل (الباقي)');
                $('#modal-invoice-change').removeClass('text-danger').addClass('text-success');
            }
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

            $.ajax({
                url: "{{ route('admin.pos.store') }}",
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
                    if (response.success) {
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
                        // First, update stock values in dataset mapping
                        response.sale.items.forEach(item => {
                            const pCard = $(`.product-pos-card[data-product-id="${item.product_id}"]`);
                            if (pCard.length > 0) {
                                let stocks = pCard.data('stocks') || {};
                                stocks[whId] = (stocks[whId] || 0) - item.quantity;
                                pCard.data('stocks', stocks);
                            }
                        });
                        updateStockIndicators();

                        // Show low stock alerts if any
                        if (response.low_stock_alerts && response.low_stock_alerts.length > 0) {
                            let alertMsg = 'تنبيه بنفاذ الكمية أو اقتراب نفادها للمنتجات التالية:\n';
                            response.low_stock_alerts.forEach(function(item) {
                                alertMsg += `- المنتج: (${item.name}) المتبقي بالمخزن: ${item.quantity} وحدة (حد التنبيه: ${item.minimum_quantity})\n`;
                            });
                            setTimeout(function() {
                                alert(alertMsg);
                            }, 500);
                        }
                    } else {
                        alert('حدث خطأ: ' . response.message);
                    }
                },
                error: function(xhr) {
                    const errors = xhr.responseJSON;
                    alert('فشلت العملية: ' + (errors ? errors.message : xhr.statusText));
                }
            });
        });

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
                    <p class="small text-muted mb-3">${sale.branch ? sale.branch.address : ''}</p>
                    <hr class="my-2 border-dark">
                    <div class="text-start small mb-3">
                        <div><strong>رقم الفاتورة:</strong> #${sale.invoice_number}</div>
                        <div><strong>التاريخ:</strong> ${new Date(sale.created_at).toLocaleString('ar-SA')}</div>
                        <div><strong>الصراف:</strong> ${sale.cashier ? sale.cashier.name : ''}</div>
                    </div>
                    <hr class="my-2 border-dark">
                    <div class="mb-3">
                        ${itemsHtml}
                    </div>
                    <div class="d-flex justify-content-between mb-1 small">
                        <span>العميل:</span>
                        <span>${cName}</span>
                    </div>
                    <div class="d-flex justify-content-between mb-1 small">
                        <span>طريقة الدفع:</span>
                        <span>${sale.payment_method === 'cash' ? 'نقدي' : (sale.payment_method === 'card' ? 'شبكة' : (sale.payment_method === 'debt' ? 'آجل' : 'متعدد'))}</span>
                    </div>
                    <hr class="my-2 border-dark">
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
                    <hr class="my-2 border-dark">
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
                    <hr class="my-3 border-dark">
                    <p class="mb-0 small fw-bold">شكراً لزيارتكم! نأمل رؤيتكم قريباً.</p>
                </div>
            `;

            container.html(html);
        }
    });
</script>
@endsection

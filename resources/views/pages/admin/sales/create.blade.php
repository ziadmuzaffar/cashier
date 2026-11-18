@extends('layouts.admin.app')

@section('title', 'إنشاء فاتورة جديدة | نظام كاشير الذكي')

@section('content')
<div class="row justify-content-center">
    <!-- Page Header -->
    <div class="page-header mt-2 mb-4">
        <h1>إنشاء فاتورة مبيعات جديدة</h1>
        <p class="text-muted">أدخل تفاصيل الفاتورة وحدد المنتجات المباعة والكميات لإجراء عملية البيع.</p>
    </div>

    <!-- Form Card -->
    <div class="card border-0 shadow-sm mb-4">
        <div class="card-body p-4">
            <form action="{{ route('admin.sales.store') }}" method="POST" id="sale-form">
                @csrf

                <h5 class="fw-bold mb-3 text-primary"><i class="fa-solid fa-file-lines me-1"></i> البيانات الأساسية</h5>
                <div class="row g-3 mb-4">
                    <!-- Branch -->
                    <div class="col-12 col-md-6 col-lg-3">
                        <label for="branch_id" class="form-label fw-bold">الفرع <span class="text-danger">*</span></label>
                        <select name="branch_id" id="branch_id" class="form-select @error('branch_id') is-invalid @enderror" required style="border: 1px solid var(--border-color); color: var(--text-main); background-color: var(--bg-light);">
                            <option value="">-- اختر الفرع --</option>
                            @foreach($branches as $branch)
                            <option value="{{ $branch->id }}" {{ old('branch_id') == $branch->id ? 'selected' : '' }}>{{ $branch->name }}</option>
                            @endforeach
                        </select>
                        @error('branch_id')
                        <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <!-- Warehouse -->
                    <div class="col-12 col-md-6 col-lg-3">
                        <label for="warehouse_id" class="form-label fw-bold">المستودع <span class="text-danger">*</span></label>
                        <select name="warehouse_id" id="warehouse_id" class="form-select @error('warehouse_id') is-invalid @enderror" required style="border: 1px solid var(--border-color); color: var(--text-main); background-color: var(--bg-light);">
                            <option value="">-- اختر المستودع --</option>
                            @foreach($warehouses as $warehouse)
                            <option value="{{ $warehouse->id }}" {{ old('warehouse_id') == $warehouse->id ? 'selected' : '' }}>{{ $warehouse->name }}</option>
                            @endforeach
                        </select>
                        @error('warehouse_id')
                        <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <!-- Cashier -->
                    <div class="col-12 col-md-6 col-lg-3">
                        <label for="cashier_id" class="form-label fw-bold">الصراف المعالج <span class="text-danger">*</span></label>
                        <select name="cashier_id" id="cashier_id" class="form-select @error('cashier_id') is-invalid @enderror" required style="border: 1px solid var(--border-color); color: var(--text-main); background-color: var(--bg-light);">
                            <option value="">-- اختر الصراف --</option>
                            @foreach($cashiers as $cashier)
                            <option value="{{ $cashier->id }}" {{ old('cashier_id') == $cashier->id ? 'selected' : '' }}>{{ $cashier->name }}</option>
                            @endforeach
                        </select>
                        @error('cashier_id')
                        <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>



                    <!-- Invoice Number -->
                    <div class="col-12 col-md-6 col-lg-3">
                        <label for="invoice_number" class="form-label fw-bold">رقم الفاتورة (توليد تلقائي إذا تُرك فارغاً)</label>
                        <input type="text" name="invoice_number" id="invoice_number" class="form-control @error('invoice_number') is-invalid @enderror" value="{{ old('invoice_number') }}" placeholder="مثال: INV-1002938" style="border: 1px solid var(--border-color); color: var(--text-main); background-color: var(--bg-light);">
                        @error('invoice_number')
                        <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <!-- Customer Selection -->
                    <div class="col-12 col-md-6 col-lg-3">
                        <label for="customer_id" class="form-label fw-bold">العميل</label>
                        <select name="customer_id" id="customer_id" class="form-select @error('customer_id') is-invalid @enderror" style="border: 1px solid var(--border-color); color: var(--text-main); background-color: var(--bg-light);">
                            <option value="">-- زبون نقدي --</option>
                            @foreach($customers as $customer)
                            <option value="{{ $customer->id }}" {{ old('customer_id') == $customer->id ? 'selected' : '' }}>{{ $customer->name }}</option>
                            @endforeach
                        </select>
                        @error('customer_id')
                        <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <!-- Payment Method -->
                    <div class="col-12 col-md-6 col-lg-3">
                        <label for="payment_method" class="form-label fw-bold">طريقة الدفع <span class="text-danger">*</span></label>
                        <select name="payment_method" id="payment_method" class="form-select @error('payment_method') is-invalid @enderror" required style="border: 1px solid var(--border-color); color: var(--text-main); background-color: var(--bg-light);">
                            <option value="cash" {{ old('payment_method', 'cash') == 'cash' ? 'selected' : '' }}>نقدي (Cash)</option>
                            <option value="card" {{ old('payment_method') == 'card' ? 'selected' : '' }}>شبكة / بطاقة مدى (Card)</option>
                            <option value="split" {{ old('payment_method') == 'split' ? 'selected' : '' }}>دفع متعدد (Split)</option>
                            <option value="debt" {{ old('payment_method') == 'debt' ? 'selected' : '' }}>آجل / دين (Debt)</option>
                        </select>
                        @error('payment_method')
                        <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>
                </div>

                <hr class="my-4" style="border-color: var(--border-color);">

                <!-- Sale Items Table -->
                <div class="d-flex justify-content-between align-items-center mb-3">
                    <h5 class="fw-bold mb-0 text-primary"><i class="fa-solid fa-basket-shopping me-1"></i> عناصر الفاتورة</h5>
                    <button type="button" class="btn btn-sm btn-outline-primary rounded-pill px-3 py-1.5 border-0" id="btn-add-item" style="background-color: rgba(79, 70, 229, 0.08); color: var(--primary-color);">
                        <i class="fa-solid fa-plus me-1"></i> إضافة منتج للفاتورة
                    </button>
                </div>

                <div class="table-responsive mb-4">
                    <table class="table table-hover align-middle" id="items-table">
                        <thead class="table-light">
                            <tr>
                                <th scope="col" class="border-0" style="width: 25%;">الباركود <span class="text-danger">*</span></th>
                                <th scope="col" class="border-0" style="width: 25%;">اسم المنتج</th>
                                <th scope="col" class="border-0 text-center" style="width: 15%;">الكمية <span class="text-danger">*</span></th>
                                <th scope="col" class="border-0 text-end" style="width: 15%;">سعر البيع ({{ $currency_symbol }}) <span class="text-danger">*</span></th>
                                <th scope="col" class="border-0 text-end" style="width: 15%;">الإجمالي ({{ $currency_symbol }})</th>
                                <th scope="col" class="border-0 text-center" style="width: 5%;">إجراء</th>
                            </tr>
                        </thead>
                        <tbody id="items-tbody">
                            <!-- Rows will be dynamically loaded via JS -->
                        </tbody>
                    </table>
                </div>

                <hr class="my-4" style="border-color: var(--border-color);">

                <!-- Financial Calculation Section -->
                <h5 class="fw-bold mb-3 text-primary"><i class="fa-solid fa-calculator me-1"></i> الملخص المالي للفاتورة</h5>
                <div class="row g-4">
                    <div class="col-12 col-md-6 col-lg-4">
                        <div class="row g-2">
                            <!-- Discount Amount -->
                            <div class="col-6">
                                <label for="discount_amount" class="form-label fw-bold">قيمة الخصم</label>
                                <input type="number" step="0.01" name="discount_amount" id="discount_amount" class="form-control" value="{{ old('discount_amount', 0.00) }}" min="0" style="border: 1px solid var(--border-color); color: var(--text-main); background-color: var(--bg-light);">
                            </div>
                            <!-- Discount Type -->
                            <div class="col-6">
                                <label for="discount_type" class="form-label fw-bold">نوع الخصم</label>
                                <select name="discount_type" id="discount_type" class="form-select" style="border: 1px solid var(--border-color); color: var(--text-main); background-color: var(--bg-light);">
                                    <option value="fixed" {{ old('discount_type') == 'fixed' ? 'selected' : '' }}>ريال ثابت</option>
                                    <option value="percent" {{ old('discount_type') == 'percent' ? 'selected' : '' }}>نسبة مئوية %</option>
                                </select>
                            </div>
                            <!-- Tax Rate -->
                            <div class="col-12 mt-2">
                                <label for="tax_rate" class="form-label fw-bold">نسبة الضريبة %</label>
                                <input type="number" step="0.01" name="tax_rate" id="tax_rate" class="form-control" value="{{ old('tax_rate', $system_setting->tax_rate) }}" min="0" max="100" style="border: 1px solid var(--border-color); color: var(--text-main); background-color: var(--bg-light);">
                            </div>
                        </div>
                    </div>

                    <div class="col-12 col-md-6 col-lg-4 offset-lg-4">
                        <div class="p-3 rounded-3" style="background-color: var(--bg-light); border: 1px solid var(--border-color);">
                            <div class="d-flex justify-content-between mb-2">
                                <span class="text-muted">المجموع الفرعي:</span>
                                <span class="fw-bold font-monospace" id="lbl-subtotal">0.00 {{ $currency_symbol }}</span>
                            </div>
                            <div class="d-flex justify-content-between mb-2">
                                <span class="text-muted">قيمة الخصم:</span>
                                <span class="text-danger fw-bold font-monospace" id="lbl-discount">-0.00 {{ $currency_symbol }}</span>
                            </div>
                            <div class="d-flex justify-content-between mb-2">
                                <span class="text-muted">الضريبة المضافة:</span>
                                <span class="fw-bold font-monospace" id="lbl-tax">0.00 {{ $currency_symbol }}</span>
                            </div>
                            <hr class="my-2 opacity-50">
                            <div class="d-flex justify-content-between align-items-center mb-3">
                                <span class="text-main fw-bold fs-5">الإجمالي النهائي:</span>
                                <span class="text-primary fw-extrabold fs-4 font-monospace" style="color: var(--primary-color) !important;" id="lbl-total">0.00 {{ $currency_symbol }}</span>
                            </div>
                            <div class="mb-3">
                                <label for="amount_paid" class="form-label fw-bold">المبلغ المدفوع من العميل <span class="text-danger">*</span></label>
                                <input type="number" step="0.01" name="amount_paid" id="amount_paid" class="form-control fw-bold font-monospace text-success fs-5" value="{{ old('amount_paid', 0.00) }}" min="0" required style="border: 1px solid var(--border-color); background-color: var(--card-bg);">
                            </div>
                             <div class="d-flex justify-content-between text-muted small">
                                 <span id="lbl-change-text">المتبقي (المسترجع للعميل):</span>
                                 <span class="fw-bold font-monospace text-success" id="lbl-change">0.00 {{ $currency_symbol }}</span>
                             </div>
                        </div>
                    </div>
                </div>

                <!-- Divider -->
                <hr class="my-4" style="border-color: var(--border-color);">

                <!-- Action Buttons -->
                <div class="d-flex justify-content-end align-items-center gap-2">
                    <a href="{{ route('admin.sales.index') }}" class="btn btn-outline-secondary rounded-pill px-4 py-2">
                        إلغاء
                    </a>
                    <button type="submit" class="btn btn-primary rounded-pill px-4 py-2 border-0" style="background-color: var(--primary-color);">
                        <i class="fa-solid fa-floppy-disk me-1"></i> حفظ الفاتورة وإجراء البيع
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>

<!-- Template for adding dynamic product row -->
<table class="d-none">
    <tr id="row-template">
        <td>
            <div class="input-group input-group-sm">
                <input type="text" class="form-control form-control-sm input-barcode" placeholder="الباركود..." required style="border: 1px solid var(--border-color); color: var(--text-main); background-color: var(--bg-light);">
                <input type="hidden" name="items[{index}][product_id]" class="input-product-id">
            </div>
        </td>
        <td>
            <input type="text" class="form-control-plaintext form-control-sm product-name-display fw-bold text-main" readonly value="--" style="padding-right: 8px;">
        </td>
        <td>
            <input type="number" name="items[{index}][quantity]" class="form-control text-center input-qty" value="1" min="1" required style="border: 1px solid var(--border-color); color: var(--text-main); background-color: var(--bg-light);">
        </td>
        <td>
            <input type="number" step="0.01" name="items[{index}][unit_price]" class="form-control text-end input-price" value="0.00" min="0" required style="border: 1px solid var(--border-color); color: var(--text-main); background-color: var(--bg-light);">
        </td>
        <td class="text-end fw-bold font-monospace align-middle text-main td-row-total">
            0.00 {{ $currency_symbol }}
        </td>
        <td class="text-center align-middle">
            <button type="button" class="btn btn-link text-danger p-0 btn-remove-row" title="حذف العنصر">
                <i class="fa-solid fa-trash-can fs-5"></i>
            </button>
        </td>
    </tr>
</table>
@endsection

@section('scripts')
<script>
    $(document).ready(function() {
        const systemCurrencySymbol = "{{ $currency_symbol }}";
        let indexCounter = 0;
        const tbody = $('#items-tbody');
        const rowTemplate = $('#row-template').prop('outerHTML').replace('id="row-template"', '');

        const productsMap = {
            @foreach($products as $product)
                "{{ $product->barcode }}": {
                    "id": {{ $product->id }},
                    "name": "{{ $product->name }}",
                    "price": {{ $product->selling_price }}
                },
            @endforeach
        };

        // Function to add a product row
        function addRow() {
            const html = rowTemplate.replace(/{index}/g, indexCounter);
            tbody.append(html);
            indexCounter++;
            calculateTotals();
        }

        // Add initial empty product row
        addRow();

        // Add item event
        $('#btn-add-item').on('click', function() {
            addRow();
        });

        // Listen for barcode input/scanner event
        $(document).on('keydown', '.input-barcode', function(e) {
            if (e.key === 'Enter') {
                e.preventDefault();
                const barcode = $(this).val().trim();
                const tr = $(this).closest('tr');
                
                if (barcode && productsMap[barcode]) {
                    const prod = productsMap[barcode];
                    
                    // Check if already in another row
                    let isDuplicate = false;
                    tbody.find('tr').each(function() {
                        const row = $(this);
                        if (row[0] !== tr[0] && row.find('.input-product-id').val() == prod.id) {
                            isDuplicate = true;
                            const qtyInput = row.find('.input-qty');
                            qtyInput.val((parseInt(qtyInput.val()) || 0) + 1).trigger('change');
                            
                            row.css('background-color', 'rgba(16, 185, 129, 0.15)');
                            setTimeout(() => row.css('background-color', ''), 500);
                            return false;
                        }
                    });

                    if (isDuplicate) {
                        if (tbody.find('tr').length > 1 && !tr.find('.input-product-id').val()) {
                            tr.remove();
                        } else {
                            $(this).val('');
                            tr.find('.input-product-id').val('');
                            tr.find('.product-name-display').val('--');
                            tr.find('.input-price').val('0.00');
                            calculateRowTotal(tr);
                        }
                    } else {
                        tr.find('.input-product-id').val(prod.id);
                        tr.find('.product-name-display').val(prod.name);
                        tr.find('.input-price').val(prod.price.toFixed(2));
                        tr.find('.input-qty').focus().select();
                        calculateRowTotal(tr);
                    }
                } else {
                    alert('عذراً، هذا الباركود غير مسجل لأي منتج.');
                    tr.find('.input-product-id').val('');
                    tr.find('.product-name-display').val('--');
                    tr.find('.input-price').val('0.00');
                    calculateRowTotal(tr);
                    $(this).focus().select();
                }
            }
        });

        // Also handle when user changes or blur barcode field
        $(document).on('change', '.input-barcode', function() {
            const barcode = $(this).val().trim();
            const tr = $(this).closest('tr');
            
            if (barcode && productsMap[barcode]) {
                const prod = productsMap[barcode];
                
                let isDuplicate = false;
                tbody.find('tr').each(function() {
                    const row = $(this);
                    if (row[0] !== tr[0] && row.find('.input-product-id').val() == prod.id) {
                        isDuplicate = true;
                        const qtyInput = row.find('.input-qty');
                        qtyInput.val((parseInt(qtyInput.val()) || 0) + 1).trigger('change');
                        
                        row.css('background-color', 'rgba(16, 185, 129, 0.15)');
                        setTimeout(() => row.css('background-color', ''), 500);
                        return false;
                    }
                });

                if (isDuplicate) {
                    if (tbody.find('tr').length > 1 && !tr.find('.input-product-id').val()) {
                        tr.remove();
                    } else {
                        $(this).val('');
                        tr.find('.input-product-id').val('');
                        tr.find('.product-name-display').val('--');
                        tr.find('.input-price').val('0.00');
                        calculateRowTotal(tr);
                    }
                } else {
                    tr.find('.input-product-id').val(prod.id);
                    tr.find('.product-name-display').val(prod.name);
                    tr.find('.input-price').val(prod.price.toFixed(2));
                    calculateRowTotal(tr);
                }
            } else if (barcode) {
                tr.find('.input-product-id').val('');
                tr.find('.product-name-display').val('--');
                tr.find('.input-price').val('0.00');
                calculateRowTotal(tr);
            }
        });

         // Remove item event
         $(document).on('click', '.btn-remove-row', function() {
             if (tbody.find('tr').length > 1) {
                 $(this).closest('tr').remove();
                 calculateTotals();
             } else {
                 alert('يجب أن تحتوي الفاتورة على منتج واحد على الأقل.');
             }
         });

        // Listen for price or quantity input change
        $(document).on('input change', '.input-qty, .input-price', function() {
            const tr = $(this).closest('tr');
            calculateRowTotal(tr);
        });

        // Listen for general inputs
        $('#discount_amount, #discount_type, #tax_rate, #amount_paid').on('input change', function() {
            calculateTotals();
        });

        $('#payment_method').change(function() {
            const method = $(this).val();
            const customer = $('#customer_id').val();

            if (method === 'debt') {
                if (!customer) {
                    alert('عذراً، يجب اختيار عميل للبيع الآجل.');
                    $(this).val('cash');
                } else {
                    $('#amount_paid').val('0.00');
                }
            }
            calculateTotals();
        });

        $('#customer_id').change(function() {
            const customer = $(this).val();
            const method = $('#payment_method').val();

            if (!customer && method === 'debt') {
                $('#payment_method').val('cash');
                calculateTotals();
            }
        });

        // Function to add a product row
        function addRow() {
            const html = rowTemplate.replace(/{index}/g, indexCounter);
            tbody.append(html);
            indexCounter++;
            calculateTotals();
        }

        // Function to calculate row total
        function calculateRowTotal(tr) {
            const qty = parseInt(tr.find('.input-qty').val()) || 0;
            const price = parseFloat(tr.find('.input-price').val()) || 0;
            const total = qty * price;
            tr.find('.td-row-total').text(total.toFixed(2) + ' ' + systemCurrencySymbol);
            calculateTotals();
        }

        // Function to calculate all invoice totals
        function calculateTotals() {
            let subtotal = 0;

            tbody.find('tr').each(function() {
                const qty = parseInt($(this).find('.input-qty').val()) || 0;
                const price = parseFloat($(this).find('.input-price').val()) || 0;
                subtotal += qty * price;
            });

            // Discount
            const discAmt = parseFloat($('#discount_amount').val()) || 0;
            const discType = $('#discount_type').val();
            let discount = 0;

            if (discType === 'percent') {
                discount = (subtotal * discAmt) / 100;
            } else {
                discount = discAmt;
            }
            discount = Math.min(discount, subtotal);

            // Tax
            const taxRate = parseFloat($('#tax_rate').val()) || 0;
            const taxable = subtotal - discount;
            const tax = (taxable * taxRate) / 100;

            // Total
            const total = taxable + tax;

            // Paid and Change
            const paid = parseFloat($('#amount_paid').val()) || 0;
            const method = $('#payment_method').val();
            
            if (method === 'debt') {
                const remainingDebt = Math.max(0, total - paid);
                $('#lbl-change-text').text('المبلغ المتبقي كدين على العميل:');
                $('#lbl-change').text(remainingDebt.toFixed(2) + ' ' + systemCurrencySymbol).removeClass('text-success').addClass('text-danger');
            } else {
                const change = Math.max(0, paid - total);
                $('#lbl-change-text').text('المتبقي (المسترجع للعميل):');
                $('#lbl-change').text(change.toFixed(2) + ' ' + systemCurrencySymbol).removeClass('text-danger').addClass('text-success');
            }

            // Update Labels
            $('#lbl-subtotal').text(subtotal.toFixed(2) + ' ' + systemCurrencySymbol);
            $('#lbl-discount').text('-' + discount.toFixed(2) + ' ' + systemCurrencySymbol);
            $('#lbl-tax').text(tax.toFixed(2) + ' ' + systemCurrencySymbol);
            $('#lbl-total').text(total.toFixed(2) + ' ' + systemCurrencySymbol);
        }
    });
</script>
@endsection

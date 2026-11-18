@extends('layouts.admin.app')

@section('title', 'تسجيل فاتورة شراء جديدة | نظام كاشير الذكي')

@section('content')
<div class="row justify-content-center">
    <!-- Page Header -->
    <div class="page-header mt-2 mb-4">
        <h1>تسجيل فاتورة شراء جديدة</h1>
        <p class="text-muted">قم باختيار المورد وتحديد المنتجات الواردة وأسعار تكلفتها وكمياتها لزيادة المخزون.</p>
    </div>

    <!-- Form Card -->
    <div class="card border-0 shadow-sm mb-4">
        <div class="card-body p-4">
            <form action="{{ route('admin.purchases.store') }}" method="POST" id="purchase-form">
                @csrf

                <h5 class="fw-bold mb-3 text-primary"><i class="fa-solid fa-file-invoice me-1"></i> البيانات الأساسية</h5>
                <div class="row g-3 mb-4">
                    <!-- Supplier -->
                    <div class="col-12 col-md-6 col-lg-3">
                        <label for="supplier_id" class="form-label fw-bold">المورد <span class="text-danger">*</span></label>
                        <select name="supplier_id" id="supplier_id" class="form-select @error('supplier_id') is-invalid @enderror" required style="border: 1px solid var(--border-color); color: var(--text-main); background-color: var(--bg-light);">
                            <option value="">-- اختر المورد --</option>
                            @foreach($suppliers as $supplier)
                            <option value="{{ $supplier->id }}" data-arrears="{{ number_format($supplier->debt ?? 0, 2, '.', '') }}" {{ old('supplier_id') == $supplier->id ? 'selected' : '' }}>{{ $supplier->name }}</option>
                            @endforeach
                        </select>
                        <div id="supplier-arrears-wrapper" class="mt-2" style="display: none;">
                            <div class="d-flex align-items-center gap-2 p-2 rounded text-danger bg-danger bg-opacity-10 border border-danger border-opacity-20" style="font-size: 0.85rem;">
                                <i class="fa-solid fa-triangle-exclamation"></i>
                                <span>المتأخرات السابقة للمورد: <strong id="supplier-arrears-text">0.00</strong> {{ $system_setting->currency }}</span>
                            </div>
                        </div>
                        @error('supplier_id')
                        <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <!-- Warehouse -->
                    <div class="col-12 col-md-6 col-lg-3">
                        <label for="warehouse_id" class="form-label fw-bold">المستودع المستهدف <span class="text-danger">*</span></label>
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

                    <!-- Purchase Number -->
                    <div class="col-12 col-md-6 col-lg-3">
                        <label for="purchase_number" class="form-label fw-bold">رقم الفاتورة (توليد تلقائي إذا تُرك فارغاً)</label>
                        <input type="text" name="purchase_number" id="purchase_number" class="form-control @error('purchase_number') is-invalid @enderror" value="{{ old('purchase_number') }}" placeholder="مثال: PUR-1002938" style="border: 1px solid var(--border-color); color: var(--text-main); background-color: var(--bg-light);">
                        @error('purchase_number')
                        <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <!-- Status -->
                    <div class="col-12 col-md-6 col-lg-3">
                        <label for="status" class="form-label fw-bold">حالة الفاتورة <span class="text-danger">*</span></label>
                        <select name="status" id="status" class="form-select @error('status') is-invalid @enderror" required style="border: 1px solid var(--border-color); color: var(--text-main); background-color: var(--bg-light);">
                            <option value="completed" {{ old('status') == 'completed' ? 'selected' : '' }}>مكتمل (يُضاف للمخزون فوراً)</option>
                            <option value="pending" {{ old('status') == 'pending' ? 'selected' : '' }}>قيد الانتظار</option>
                        </select>
                        @error('status')
                        <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <!-- Payment Status -->
                    <div class="col-12 col-md-6 col-lg-3">
                        <label for="payment_status" class="form-label fw-bold">حالة الدفع <span class="text-danger">*</span></label>
                        <select name="payment_status" id="payment_status" class="form-select @error('payment_status') is-invalid @enderror" required style="border: 1px solid var(--border-color); color: var(--text-main); background-color: var(--bg-light);">
                            <option value="paid" {{ old('payment_status', 'paid') == 'paid' ? 'selected' : '' }}>مدفوع كامل</option>
                            <option value="unpaid" {{ old('payment_status') == 'unpaid' ? 'selected' : '' }}>آجل / غير مدفوع</option>
                            <option value="partial" {{ old('payment_status') == 'partial' ? 'selected' : '' }}>مدفوع جزئياً</option>
                        </select>
                        @error('payment_status')
                        <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <!-- Amount Paid -->
                    <div class="col-12 col-md-6 col-lg-3" id="amount_paid_group" style="display: none;">
                        <label for="amount_paid" class="form-label fw-bold">المبلغ المدفوع ({{ $system_setting->currency }}) <span class="text-danger">*</span></label>
                        <input type="number" step="0.01" name="amount_paid" id="amount_paid" class="form-control @error('amount_paid') is-invalid @enderror" value="{{ old('amount_paid') }}" placeholder="0.00" style="border: 1px solid var(--border-color); color: var(--text-main); background-color: var(--bg-light);">
                        @error('amount_paid')
                        <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>
                </div>

                <hr class="my-4" style="border-color: var(--border-color);">

                <h5 class="fw-bold mb-3 text-primary"><i class="fa-solid fa-boxes-stacked me-1"></i> إضافة المنتجات</h5>
                <div class="row g-3 mb-4 align-items-end" style="background-color: var(--bg-light); padding: 15px; border-radius: 8px; border: 1px solid var(--border-color);">
                    <!-- Product Selector -->
                    <div class="col-12 col-md-4">
                        <label for="product_selector" class="form-label fw-bold">اختر المنتج</label>
                        <select id="product_selector" class="form-select" style="border: 1px solid var(--border-color); color: var(--text-main); background-color: var(--card-bg);">
                            <option value="">-- ابحث واختر المنتج --</option>
                            @foreach($products as $product)
                            <option value="{{ $product->id }}" data-cost="{{ $product->cost_price ?? 0 }}">{{ $product->name }} (تكلفة النظام: {{ number_format($product->cost_price, 2) }} {{ $system_setting->currency }})</option>
                            @endforeach
                        </select>
                    </div>

                    <!-- Purchase Unit Selector -->
                    <div class="col-12 col-md-2">
                        <label for="purchase_unit" class="form-label fw-bold">وحدة الشراء</label>
                        <select id="purchase_unit" class="form-select" style="border: 1px solid var(--border-color); color: var(--text-main); background-color: var(--card-bg);">
                            <option value="piece" selected>حبة</option>
                            <option value="carton">كرتون</option>
                        </select>
                    </div>

                    <!-- Piece Inputs Container -->
                    <div class="col-12 col-md-4" id="piece-inputs-container">
                        <div class="row g-2">
                            <div class="col-6">
                                <label for="input_cost" class="form-label fw-bold">تكلفة الحبة ({{ $system_setting->currency }})</label>
                                <input type="number" step="0.01" id="input_cost" class="form-control" placeholder="0.00" style="border: 1px solid var(--border-color); color: var(--text-main); background-color: var(--card-bg);">
                            </div>
                            <div class="col-6">
                                <label for="input_qty" class="form-label fw-bold">الكمية (بالحبة)</label>
                                <input type="number" id="input_qty" class="form-control" value="1" min="1" style="border: 1px solid var(--border-color); color: var(--text-main); background-color: var(--card-bg);">
                            </div>
                        </div>
                    </div>

                    <!-- Carton Inputs Container -->
                    <div class="col-12 col-md-4" id="carton-inputs-container" style="display: none;">
                        <div class="row g-2">
                            <div class="col-4">
                                <label for="input_carton_cost" class="form-label fw-bold">تكلفة الكرتون</label>
                                <input type="number" step="0.01" id="input_carton_cost" class="form-control" placeholder="0.00" style="border: 1px solid var(--border-color); color: var(--text-main); background-color: var(--card-bg);">
                            </div>
                            <div class="col-4">
                                <label for="input_pieces_per_carton" class="form-label fw-bold">العدد بالكرتون</label>
                                <input type="number" id="input_pieces_per_carton" class="form-control" value="24" min="1" style="border: 1px solid var(--border-color); color: var(--text-main); background-color: var(--card-bg);">
                            </div>
                            <div class="col-4">
                                <label for="input_carton_qty" class="form-label fw-bold">عدد الكراتين</label>
                                <input type="number" id="input_carton_qty" class="form-control" value="1" min="1" style="border: 1px solid var(--border-color); color: var(--text-main); background-color: var(--card-bg);">
                            </div>
                        </div>
                    </div>

                    <!-- Add Button -->
                    <div class="col-12 col-md-2">
                        <button type="button" class="btn btn-secondary w-100 py-2 rounded" id="btn-add-item">
                            <i class="fa-solid fa-plus-circle me-1"></i> إضافة
                        </button>
                    </div>
                </div>

                <!-- Carton Calculation Helper Info -->
                <div class="alert alert-info py-2 px-3 mb-4 rounded-3 d-none align-items-center gap-2" id="carton-calc-preview" style="font-size: 0.9rem;">
                    <i class="fa-solid fa-calculator text-primary"></i>
                    <span id="carton-calc-preview-text"></span>
                </div>

                <!-- Products Table -->
                <div class="table-responsive mb-4">
                    <table class="table align-middle table-hover" id="items-table">
                        <thead class="table-light">
                            <tr>
                                <th>المنتج</th>
                                <th style="width: 150px;">سعر التكلفة</th>
                                <th style="width: 120px;">الكمية</th>
                                <th style="width: 180px;">المجموع الفرعي</th>
                                <th style="width: 80px;">خيارات</th>
                            </tr>
                        </thead>
                        <tbody>
                            <!-- Added items will appear here -->
                        </tbody>
                    </table>
                </div>

                <!-- Summary Panel -->
                <div class="row justify-content-end mb-4">
                    <div class="col-12 col-md-5 col-lg-4">
                        <div class="card bg-light border-0">
                            <div class="card-body">
                                <div class="d-flex justify-content-between mb-2">
                                    <span class="text-muted">المجموع الفرعي:</span>
                                    <span class="fw-bold" id="lbl-subtotal">0.00 {{ $system_setting->currency }}</span>
                                </div>
                                <div class="d-flex justify-content-between mb-2">
                                    <span class="text-muted">ضريبة القيمة المضافة ({{ $system_setting->tax_rate ?? 15.00 }}%):</span>
                                    <span class="fw-bold" id="lbl-tax">0.00 {{ $system_setting->currency }}</span>
                                </div>
                                <div class="d-flex justify-content-between mb-2 text-danger" id="summary-arrears-row" style="display: none !important;">
                                    <span>المتأخرات السابقة:</span>
                                    <span class="fw-bold" id="lbl-arrears">0.00 {{ $system_setting->currency }}</span>
                                </div>
                                <hr>
                                <div class="d-flex justify-content-between mb-2">
                                    <span class="h5 mb-0 fw-bold">إجمالي الفاتورة:</span>
                                    <span class="h5 mb-0 fw-bold text-primary" id="lbl-total">0.00 {{ $system_setting->currency }}</span>
                                </div>
                                <div class="d-flex justify-content-between text-success" id="summary-grand-total-row" style="display: none !important; border-top: 1px dashed var(--border-color); padding-top: 8px;">
                                    <span class="fw-bold">الإجمالي شامل المتأخرات:</span>
                                    <span class="h5 mb-0 fw-bold" id="lbl-grand-total">0.00 {{ $system_setting->currency }}</span>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Divider -->
                <hr class="my-4" style="border-color: var(--border-color);">

                <!-- Action Buttons -->
                <div class="d-flex justify-content-end align-items-center gap-2">
                    <a href="{{ route('admin.purchases.index') }}" class="btn btn-outline-secondary rounded-pill px-4 py-2">
                        إلغاء
                    </a>
                    <button type="submit" class="btn btn-primary rounded-pill px-4 py-2 border-0" style="background-color: var(--primary-color);">
                        <i class="fa-solid fa-floppy-disk me-1"></i> حفظ الفاتورة
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>
@endsection

@section('scripts')
<script>
    $(document).ready(function() {
        const systemCurrency = "{{ $system_setting->currency }}";
        let itemIndex = 0;

        // Toggle purchase unit inputs
        $('#purchase_unit').change(function() {
            const unit = $(this).val();
            if (unit === 'piece') {
                $('#piece-inputs-container').show();
                $('#carton-inputs-container').hide();
                $('#carton-calc-preview').addClass('d-none');
            } else {
                $('#piece-inputs-container').hide();
                $('#carton-inputs-container').show();
                updateCartonPreview();
            }
            // Trigger product changes to autofill costs based on the new unit
            $('#product_selector').change();
        });

        // When product changes, auto-fill cost price
        $('#product_selector').change(function() {
            const selectedOpt = $(this).find('option:selected');
            const unit = $('#purchase_unit').val();
            if (selectedOpt.val()) {
                const cost = parseFloat(selectedOpt.data('cost')) || 0;
                if (unit === 'piece') {
                    $('#input_cost').val(cost.toFixed(2));
                } else {
                    const piecesPerCarton = parseInt($('#input_pieces_per_carton').val()) || 24;
                    $('#input_carton_cost').val((cost * piecesPerCarton).toFixed(2));
                    updateCartonPreview();
                }
            } else {
                $('#input_cost').val('');
                $('#input_carton_cost').val('');
                $('#carton-calc-preview').addClass('d-none');
            }
        });

        // Event for updating carton preview calculation
        $('#input_carton_cost, #input_pieces_per_carton, #input_carton_qty').on('input change', function() {
            updateCartonPreview();
        });

        function updateCartonPreview() {
            const unit = $('#purchase_unit').val();
            if (unit !== 'carton') return;

            const cartonCost = parseFloat($('#input_carton_cost').val()) || 0;
            const piecesPerCarton = parseInt($('#input_pieces_per_carton').val()) || 0;
            const cartonQty = parseInt($('#input_carton_qty').val()) || 0;

            if (cartonCost > 0 && piecesPerCarton > 0 && cartonQty > 0) {
                const totalPieces = cartonQty * piecesPerCarton;
                const costPerPiece = cartonCost / piecesPerCarton;

                $('#carton-calc-preview-text').html(
                    `المعادل المحسوب: <strong>${cartonQty}</strong> كرتون × <strong>${piecesPerCarton}</strong> حبة = <strong>${totalPieces}</strong> حبة | تكلفة الحبة الواحدة: <strong>${costPerPiece.toFixed(2)}</strong> ${systemCurrency}`
                );
                $('#carton-calc-preview').removeClass('d-none').addClass('d-flex');
            } else {
                $('#carton-calc-preview').addClass('d-none');
            }
        }

        // Add item to table
        $('#btn-add-item').click(function() {
            const pSelect = $('#product_selector');
            const pId = pSelect.val();
            const pName = pSelect.find('option:selected').text().split(' (')[0];
            const unit = $('#purchase_unit').val();

            let pCost = 0;
            let pQty = 0;
            let cartonText = '';
            let cartonCostText = '';

            if (unit === 'piece') {
                pCost = parseFloat($('#input_cost').val());
                pQty = parseInt($('#input_qty').val());

                if (!pId || isNaN(pCost) || isNaN(pQty) || pQty <= 0) {
                    alert('الرجاء التأكد من اختيار المنتج وتعبئة الكمية والتكلفة بشكل صحيح.');
                    return;
                }
            } else {
                const cartonCost = parseFloat($('#input_carton_cost').val());
                const piecesPerCarton = parseInt($('#input_pieces_per_carton').val());
                const cartonQty = parseInt($('#input_carton_qty').val());

                if (!pId || isNaN(cartonCost) || isNaN(piecesPerCarton) || isNaN(cartonQty) || piecesPerCarton <= 0 || cartonQty <= 0) {
                    alert('الرجاء التأكد من اختيار المنتج وتعبئة حقول الكرتون بشكل صحيح.');
                    return;
                }

                pQty = cartonQty * piecesPerCarton;
                pCost = cartonCost / piecesPerCarton;

                cartonText = `<small class="text-muted d-block">(شراء بالكرتون: ${cartonQty} كرتون × ${piecesPerCarton} حبة)</small>`;
                cartonCostText = `<small class="text-muted d-block">(${cartonCost.toFixed(2)} / كرتون)</small>`;
            }

            // Check if product is already in the table
            let exists = false;
            $(`input[name^="items"][name$="[product_id]"]`).each(function() {
                if ($(this).val() === pId) {
                    exists = true;
                }
            });

            if (exists) {
                alert('هذا المنتج مضاف بالفعل في الفاتورة.');
                return;
            }

            const itemSubtotal = pCost * pQty;

            const html = `
                <tr id="item-row-${itemIndex}">
                    <td>
                        <span class="fw-bold">${pName}</span>
                        ${cartonText}
                        <input type="hidden" name="items[${itemIndex}][product_id]" value="${pId}">
                    </td>
                    <td>
                        <input type="number" step="0.01" name="items[${itemIndex}][unit_cost_price]" class="form-control form-control-sm item-cost" value="${pCost.toFixed(2)}" style="width: 120px; display: inline-block;">
                        ${cartonCostText}
                    </td>
                    <td>
                        <input type="number" name="items[${itemIndex}][quantity]" class="form-control form-control-sm item-qty" value="${pQty}" min="1" style="width: 100px;">
                    </td>
                    <td class="item-subtotal-val fw-bold" style="font-size: 1.05rem;">
                        ${itemSubtotal.toFixed(2)} ${systemCurrency}
                    </td>
                    <td>
                        <button type="button" class="btn btn-sm btn-outline-danger btn-remove-item rounded-circle" data-row-id="item-row-${itemIndex}">
                            <i class="fa-solid fa-trash"></i>
                        </button>
                    </td>
                </tr>
            `;

            $('#items-table tbody').append(html);
            itemIndex++;

            // Reset inputs
            pSelect.val('').change();
            $('#input_qty').val(1);
            $('#input_carton_qty').val(1);
            $('#carton-calc-preview').addClass('d-none');

            calculateInvoice();
        });

        // Remove item from table
        $(document).on('click', '.btn-remove-item', function() {
            const rowId = $(this).data('row-id');
            $(`#${rowId}`).remove();
            calculateInvoice();
        });

        // Event for inline changes of Qty or Cost
        $(document).on('inputChange change', '.item-cost, .item-qty', function() {
            const row = $(this).closest('tr');
            const cost = parseFloat(row.find('.item-cost').val()) || 0;
            const qty = parseInt(row.find('.item-qty').val()) || 0;
            const subtotal = cost * qty;
            row.find('.item-subtotal-val').text(`${subtotal.toFixed(2)} ${systemCurrency}`);
            calculateInvoice();
        });

        // Supplier change handler
        $('#supplier_id').change(function() {
            const selectedOpt = $(this).find('option:selected');
            const arrears = parseFloat(selectedOpt.data('arrears')) || 0;
            
            if ($(this).val() && arrears > 0) {
                $('#supplier-arrears-text').text(arrears.toFixed(2));
                $('#supplier-arrears-wrapper').fadeIn();
                
                $('#lbl-arrears').text(`${arrears.toFixed(2)} ${systemCurrency}`);
                $('#summary-arrears-row').attr('style', 'display: flex !important;');
                $('#summary-grand-total-row').attr('style', 'display: flex !important;');
            } else {
                $('#supplier-arrears-wrapper').fadeOut();
                $('#summary-arrears-row').attr('style', 'display: none !important;');
                $('#summary-grand-total-row').attr('style', 'display: none !important;');
            }
            calculateInvoice();
        });

        function calculateInvoice() {
            let subtotal = 0;
            $('.item-cost').each(function(index, element) {
                const row = $(element).closest('tr');
                const cost = parseFloat($(element).val()) || 0;
                const qty = parseInt(row.find('.item-qty').val()) || 0;
                subtotal += cost * qty;
            });

            const taxRate = {{ $system_setting->tax_rate ?? 15.00 }};
            const tax = (subtotal * taxRate) / 100;
            const total = subtotal + tax;

            $('#lbl-subtotal').text(`${subtotal.toFixed(2)} ${systemCurrency}`);
            $('#lbl-tax').text(`${tax.toFixed(2)} ${systemCurrency}`);
            $('#lbl-total').text(`${total.toFixed(2)} ${systemCurrency}`);

            // Arrears calculation
            const selectedOpt = $('#supplier_id').find('option:selected');
            const arrears = parseFloat(selectedOpt.data('arrears')) || 0;
            if ($('#supplier_id').val() && arrears > 0) {
                const grandTotal = total + arrears;
                $('#lbl-grand-total').text(`${grandTotal.toFixed(2)} ${systemCurrency}`);
            } else {
                $('#lbl-grand-total').text(`${total.toFixed(2)} ${systemCurrency}`);
            }
        }

        // Toggle payment_status amount_paid visibility
        function toggleAmountPaid() {
            const status = $('#payment_status').val();
            const group = $('#amount_paid_group');
            const input = $('#amount_paid');
            if (status === 'partial') {
                group.show();
                input.prop('required', true);
            } else {
                group.hide();
                input.prop('required', false);
                input.val('');
            }
        }

        $('#payment_status').on('change', function() {
            toggleAmountPaid();
        });

        // Run on page load
        toggleAmountPaid();
        if ($('#supplier_id').val()) {
            $('#supplier_id').trigger('change');
        }

        // Intercept form submit validation
        $('#purchase-form').submit(function(e) {
            if ($('#items-table tbody tr').length === 0) {
                e.preventDefault();
                alert('الرجاء إضافة منتج واحد على الأقل لحفظ فاتورة المشتريات.');
                return;
            }

            const status = $('#payment_status').val();
            if (status === 'partial') {
                const amountPaid = parseFloat($('#amount_paid').val()) || 0;
                
                // Calculate invoice total amount to validate against amountPaid
                let subtotal = 0;
                $('.item-cost').each(function(index, element) {
                    const row = $(element).closest('tr');
                    const cost = parseFloat($(element).val()) || 0;
                    const qty = parseInt(row.find('.item-qty').val()) || 0;
                    subtotal += cost * qty;
                });
                const taxRate = {{ $system_setting->tax_rate ?? 15.00 }};
                const total = subtotal + ((subtotal * taxRate) / 100);

                if (amountPaid <= 0) {
                    e.preventDefault();
                    alert('الرجاء إدخال مبلغ مدفوع أكبر من الصفر للدفع الجزئي.');
                    return;
                }

                if (amountPaid >= total) {
                    e.preventDefault();
                    alert('المبلغ المدفوع يجب أن يكون أقل من إجمالي الفاتورة في حالة الدفع الجزئي. للدفع الكامل، اختر "مدفوع كامل".');
                    return;
                }
            }
        });
    });
</script>
@endsection

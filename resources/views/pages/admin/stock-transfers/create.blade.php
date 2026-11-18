@extends('layouts.admin.app')

@section('title', 'إنشاء طلب تحويل مخزون جديد | نظام كاشير الذكي')

@section('content')
<div class="row justify-content-center">
    <!-- Page Header -->
    <div class="page-header mt-2 mb-4">
        <h1>إنشاء طلب تحويل مخزون جديد</h1>
        <p class="text-muted">اختر المستودع المرسل والمستقبل وحدد المنتجات والكميات لنقل البضائع بين الفروع والمخازن.</p>
    </div>

    <!-- Form Card -->
    <div class="card border-0 shadow-sm mb-4">
        <div class="card-body p-4">
            <form action="{{ route('admin.stock-transfers.store') }}" method="POST" id="transfer-form">
                @csrf

                <h5 class="fw-bold mb-3 text-primary"><i class="fa-solid fa-exchange-alt me-1"></i> البيانات الأساسية</h5>
                <div class="row g-3 mb-4">
                    <!-- From Warehouse -->
                    <div class="col-12 col-md-6 col-lg-3">
                        <label for="from_warehouse_id" class="form-label fw-bold">من مستودع (المصدر) <span class="text-danger">*</span></label>
                        <select name="from_warehouse_id" id="from_warehouse_id" class="form-select @error('from_warehouse_id') is-invalid @enderror" required style="border: 1px solid var(--border-color); color: var(--text-main); background-color: var(--bg-light);">
                            <option value="">-- اختر مستودع المصدر --</option>
                            @foreach($warehouses as $warehouse)
                            <option value="{{ $warehouse->id }}" {{ old('from_warehouse_id') == $warehouse->id ? 'selected' : '' }}>{{ $warehouse->name }}</option>
                            @endforeach
                        </select>
                        @error('from_warehouse_id')
                        <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <!-- To Warehouse -->
                    <div class="col-12 col-md-6 col-lg-3">
                        <label for="to_warehouse_id" class="form-label fw-bold">إلى مستودع (الوجهة) <span class="text-danger">*</span></label>
                        <select name="to_warehouse_id" id="to_warehouse_id" class="form-select @error('to_warehouse_id') is-invalid @enderror" required style="border: 1px solid var(--border-color); color: var(--text-main); background-color: var(--bg-light);">
                            <option value="">-- اختر مستودع الوجهة --</option>
                            @foreach($warehouses as $warehouse)
                            <option value="{{ $warehouse->id }}" {{ old('to_warehouse_id') == $warehouse->id ? 'selected' : '' }}>{{ $warehouse->name }}</option>
                            @endforeach
                        </select>
                        @error('to_warehouse_id')
                        <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <!-- Date -->
                    <div class="col-12 col-md-6 col-lg-3">
                        <label for="transfer_date" class="form-label fw-bold">تاريخ التحويل <span class="text-danger">*</span></label>
                        <input type="date" name="transfer_date" id="transfer_date" class="form-control @error('transfer_date') is-invalid @enderror" value="{{ old('transfer_date', date('Y-m-d')) }}" required style="border: 1px solid var(--border-color); color: var(--text-main); background-color: var(--bg-light);">
                        @error('transfer_date')
                        <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <!-- Status -->
                    <div class="col-12 col-md-6 col-lg-3">
                        <label for="status" class="form-label fw-bold">حالة الطلب <span class="text-danger">*</span></label>
                        <select name="status" id="status" class="form-select @error('status') is-invalid @enderror" required style="border: 1px solid var(--border-color); color: var(--text-main); background-color: var(--bg-light);">
                            <option value="completed" {{ old('status') == 'completed' ? 'selected' : '' }}>مكتمل (تحويل المخزون فوراً)</option>
                            <option value="pending" {{ old('status') == 'pending' ? 'selected' : '' }}>قيد الانتظار</option>
                        </select>
                        @error('status')
                        <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <!-- Notes -->
                    <div class="col-12">
                        <label for="notes" class="form-label fw-bold">ملاحظات التحويل (اختياري)</label>
                        <textarea name="notes" id="notes" rows="2" class="form-control" placeholder="اكتب أي ملاحظات أو تفاصيل عن هذا التحويل..." style="border: 1px solid var(--border-color); color: var(--text-main); background-color: var(--bg-light);"></textarea>
                    </div>
                </div>

                <hr class="my-4" style="border-color: var(--border-color);">

                <h5 class="fw-bold mb-3 text-primary"><i class="fa-solid fa-boxes-stacked me-1"></i> المنتجات المحولة</h5>
                <div class="row g-3 mb-4 align-items-end" style="background-color: var(--bg-light); padding: 15px; border-radius: 8px; border: 1px solid var(--border-color);">
                    <!-- Product Selector -->
                    <div class="col-12 col-md-7">
                        <label for="product_selector" class="form-label fw-bold">اختر المنتج</label>
                        <select id="product_selector" class="form-select" style="border: 1px solid var(--border-color); color: var(--text-main); background-color: var(--card-bg);">
                            <option value="">-- ابحث واختر المنتج --</option>
                            @foreach($products as $product)
                            <option value="{{ $product->id }}">{{ $product->name }} (SKU: {{ $product->sku ?? '-' }})</option>
                            @endforeach
                        </select>
                    </div>

                    <!-- Quantity -->
                    <div class="col-12 col-md-3">
                        <label for="input_qty" class="form-label fw-bold">الكمية</label>
                        <input type="number" id="input_qty" class="form-control" value="1" min="1" style="border: 1px solid var(--border-color); color: var(--text-main); background-color: var(--card-bg);">
                    </div>

                    <!-- Add Button -->
                    <div class="col-12 col-md-2">
                        <button type="button" class="btn btn-secondary w-100 py-2 rounded" id="btn-add-item">
                            <i class="fa-solid fa-plus-circle me-1"></i> إضافة
                        </button>
                    </div>
                </div>

                <!-- Products Table -->
                <div class="table-responsive mb-4">
                    <table class="table align-middle table-hover" id="items-table">
                        <thead class="table-light">
                            <tr>
                                <th>المنتج</th>
                                <th style="width: 150px;">الكمية</th>
                                <th style="width: 80px;">خيارات</th>
                            </tr>
                        </thead>
                        <tbody>
                            <!-- Added items will appear here -->
                        </tbody>
                    </table>
                </div>

                <!-- Divider -->
                <hr class="my-4" style="border-color: var(--border-color);">

                <!-- Action Buttons -->
                <div class="d-flex justify-content-end align-items-center gap-2">
                    <a href="{{ route('admin.stock-transfers.index') }}" class="btn btn-outline-secondary rounded-pill px-4 py-2">
                        إلغاء
                    </a>
                    <button type="submit" class="btn btn-primary rounded-pill px-4 py-2 border-0" style="background-color: var(--primary-color);">
                        <i class="fa-solid fa-floppy-disk me-1"></i> حفظ وإرسال طلب التحويل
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
        let itemIndex = 0;

        // Add item to table
        $('#btn-add-item').click(function() {
            const pSelect = $('#product_selector');
            const pId = pSelect.val();
            const pName = pSelect.find('option:selected').text();
            const pQty = parseInt($('#input_qty').val());

            if (!pId || isNaN(pQty) || pQty <= 0) {
                alert('الرجاء التأكد من اختيار المنتج وتعبئة الكمية بشكل صحيح.');
                return;
            }

            // Check if product is already in the table
            let exists = false;
            $(`input[name^="items"][name$="[product_id]"]`).each(function() {
                if ($(this).val() === pId) {
                    exists = true;
                }
            });

            if (exists) {
                alert('هذا المنتج مضاف بالفعل في طلب التحويل.');
                return;
            }

            const html = `
                <tr id="item-row-${itemIndex}">
                    <td>
                        <span class="fw-bold">${pName}</span>
                        <input type="hidden" name="items[${itemIndex}][product_id]" value="${pId}">
                    </td>
                    <td>
                        <input type="number" name="items[${itemIndex}][quantity]" class="form-control form-control-sm item-qty" value="${pQty}" min="1" style="width: 120px;">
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
            pSelect.val('');
            $('#input_qty').val(1);
        });

        // Remove item from table
        $(document).on('click', '.btn-remove-item', function() {
            const rowId = $(this).data('row-id');
            $(`#${rowId}`).remove();
        });

        // Intercept form submit validation
        $('#transfer-form').submit(function(e) {
            const fromW = $('#from_warehouse_id').val();
            const toW = $('#to_warehouse_id').val();

            if (fromW === toW) {
                e.preventDefault();
                alert('لا يمكن إتمام التحويل! مستودع المصدر ومستودع الوجهة متطابقان.');
                return;
            }

            if ($('#items-table tbody tr').length === 0) {
                e.preventDefault();
                alert('الرجاء إضافة منتج واحد على الأقل لحفظ طلب التحويل.');
            }
        });
    });
</script>
@endsection

@extends('layouts.admin.app')

@section('title', 'تسجيل مرتجع مبيعات جديد | نظام كاشير الذكي')

@section('content')
<div class="row justify-content-center">
    <!-- Page Header -->
    <div class="page-header mt-2 mb-4">
        <h1>تسجيل مرتجع مبيعات جديد</h1>
        <p class="text-muted">اختر فاتورة المبيعات الأصلية وحدد الكميات المرتجعة لإعادتها للمخزن واسترداد قيمتها للعميل.</p>
    </div>

    <!-- Step 1: Select Sale -->
    <div class="card border-0 shadow-sm mb-4">
        <div class="card-body p-4">
            <h5 class="fw-bold mb-3 text-primary"><i class="fa-solid fa-search me-1"></i> الخطوة 1: اختيار فاتورة المبيعات</h5>
            <form action="{{ route('admin.sale-returns.create') }}" method="GET" id="sale-select-form">
                <div class="row g-3 align-items-end">
                    <div class="col-12 col-md-9">
                        <label for="sale_id_select" class="form-label fw-bold">اختر الفاتورة الأصلية</label>
                        <select name="sale_id" id="sale_id_select" class="form-select" onchange="this.form.submit();" style="border: 1px solid var(--border-color); color: var(--text-main); background-color: var(--bg-light);">
                            <option value="">-- ابحث واختر رقم الفاتورة --</option>
                            @foreach($sales as $sale)
                            <option value="{{ $sale->id }}" {{ (isset($selectedSale) && $selectedSale->id == $sale->id) ? 'selected' : '' }}>
                                الفاتورة رقم: #{{ $sale->invoice_number }} | العميل: {{ $sale->customer->name ?? 'نقدي' }} | التاريخ: {{ $sale->created_at->format('Y-m-d') }} | الإجمالي: {{ number_format($sale->total_amount, 2) }} {{ $system_setting->currency }}
                            </option>
                            @endforeach
                        </select>
                    </div>
                    <div class="col-12 col-md-3">
                        <button type="submit" class="btn btn-secondary w-100 py-2">تحميل بيانات الفاتورة</button>
                    </div>
                </div>
            </form>
        </div>
    </div>

    <!-- Step 2: Form submission if sale is selected -->
    @if(isset($selectedSale))
    <div class="card border-0 shadow-sm">
        <div class="card-body p-4">
            <form action="{{ route('admin.sale-returns.store') }}" method="POST" id="return-form">
                @csrf
                <input type="hidden" name="sale_id" value="{{ $selectedSale->id }}">

                <h5 class="fw-bold mb-3 text-primary"><i class="fa-solid fa-file-signature me-1"></i> الخطوة 2: تحديد المنتجات والكميات المرتجعة</h5>

                <div class="row g-3 mb-4">
                    <!-- Cashier -->
                    <div class="col-12 col-md-6">
                        <label for="cashier_id" class="form-label fw-bold">الصراف المستلم <span class="text-danger">*</span></label>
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

                    <!-- Return Invoice Number -->
                    <div class="col-12 col-md-6">
                        <label for="return_number" class="form-label fw-bold">رقم فاتورة المرتجع (توليد تلقائي إذا تُرك فارغاً)</label>
                        <input type="text" name="return_number" id="return_number" class="form-control" placeholder="مثال: RET-1002938" style="border: 1px solid var(--border-color); color: var(--text-main); background-color: var(--bg-light);">
                    </div>

                    <!-- Reason -->
                    <div class="col-12">
                        <label for="reason" class="form-label fw-bold">سبب المرتجع (اختياري)</label>
                        <textarea name="reason" id="reason" rows="2" class="form-control" placeholder="توضيح سبب إرجاع المنتجات..." style="border: 1px solid var(--border-color); color: var(--text-main); background-color: var(--bg-light);"></textarea>
                    </div>
                </div>

                <!-- Sale Items Table -->
                <div class="table-responsive mb-4">
                    <table class="table align-middle">
                        <thead class="table-light">
                            <tr>
                                <th style="width: 50px;">تحديد</th>
                                <th>اسم المنتج</th>
                                <th>سعر الوحدة</th>
                                <th>الكمية المباعة</th>
                                <th style="width: 150px;">الكمية المرتجعة</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach($selectedSale->items as $index => $item)
                            <tr>
                                <td>
                                    <input type="checkbox" class="form-check-input row-chk cursor-pointer" data-row-idx="{{ $index }}" style="width: 1.25em; height: 1.25em;">
                                </td>
                                <td>
                                    <span class="fw-bold text-main">{{ $item->product_name }}</span>
                                    <input type="hidden" name="items[{{ $index }}][product_id]" value="{{ $item->product_id }}" disabled class="row-product-id">
                                </td>
                                <td>{{ number_format($item->unit_price, 2) }} {{ $system_setting->currency }}</td>
                                <td>{{ $item->quantity }}</td>
                                <td>
                                    <input type="number" name="items[{{ $index }}][quantity_returned]" class="form-control form-control-sm row-qty" value="1" min="1" max="{{ $item->quantity }}" disabled>
                                </td>
                            </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>

                <!-- Divider -->
                <hr class="my-4" style="border-color: var(--border-color);">

                <!-- Action Buttons -->
                <div class="d-flex justify-content-end align-items-center gap-2">
                    <a href="{{ route('admin.sale-returns.index') }}" class="btn btn-outline-secondary rounded-pill px-4 py-2">
                        إلغاء
                    </a>
                    <button type="submit" class="btn btn-danger rounded-pill px-4 py-2 border-0">
                        <i class="fa-solid fa-rotate-left me-1"></i> حفظ وتسجيل المرتجع
                    </button>
                </div>
            </form>
        </div>
    </div>
    @endif
</div>
@endsection

@section('scripts')
<script>
    $(document).ready(function() {
        // Toggle input fields based on checkbox check
        $(document).on('change', '.row-chk', function() {
            const idx = $(this).data('row-idx');
            const row = $(this).closest('tr');

            if ($(this).is(':checked')) {
                row.find('.row-product-id').prop('disabled', false);
                row.find('.row-qty').prop('disabled', false);
            } else {
                row.find('.row-product-id').prop('disabled', true);
                row.find('.row-qty').prop('disabled', true);
            }
        });

        // Form validation
        $('#return-form').submit(function(e) {
            if ($('.row-chk:checked').length === 0) {
                e.preventDefault();
                alert('الرجاء تحديد منتج واحد على الأقل لإرجاعه.');
            }
        });
    });
</script>
@endsection

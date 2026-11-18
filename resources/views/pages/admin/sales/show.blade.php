@extends('layouts.admin.app')

@section('title', 'تفاصيل الفاتورة | نظام كاشير الذكي')

@section('content')
<div class="row">
    <div class="col-12">

        <!-- Page Header -->
        <div class="page-header d-flex flex-column flex-sm-row justify-content-between align-items-start align-items-sm-center gap-3 mt-2 mb-4">
            <div>
                <h1>تفاصيل الفاتورة #{{ $sale->invoice_number }}</h1>
                <p class="text-muted">عرض البيانات العامة وعناصر الفاتورة الحالية ومتابعة تفاصيلها المالية.</p>
            </div>
            <div class="d-flex flex-wrap align-items-center gap-2">
                <!-- Back -->
                <a href="{{ route('admin.sales.index') }}" class="btn btn-outline-secondary rounded-pill px-3 py-2" title="العودة للقائمة">
                    <i class="fa-solid fa-arrow-right"></i> <span class="d-none d-sm-inline ms-1">العودة للقائمة</span>
                </a>
                <!-- Edit -->
                <a href="{{ route('admin.sales.edit', $sale) }}" class="btn btn-outline-primary rounded-pill px-3 py-2 border-0" style="background-color: rgba(79, 70, 229, 0.08); color: var(--primary-color);" title="تعديل الفاتورة">
                    <i class="fa-solid fa-pen-to-square"></i> <span class="d-none d-sm-inline ms-1">تعديل الفاتورة</span>
                </a>
                <!-- Delete -->
                <form action="{{ route('admin.sales.destroy', $sale) }}" method="POST" class="d-inline delete-form">
                    @csrf
                    @method('DELETE')
                    <button type="submit" class="btn btn-outline-danger rounded-pill px-3 py-2 border-0 btn-delete-sale" style="background-color: rgba(239, 68, 68, 0.08); color: #ef4444;" data-invoice-number="{{ $sale->invoice_number }}" title="حذف الفاتورة">
                        <i class="fa-solid fa-trash-can"></i> <span class="d-none d-sm-inline ms-1">حذف الفاتورة</span>
                    </button>
                </form>
            </div>
        </div>

        <!-- Summary Stats Cards -->
        <div class="row g-4 mb-4">
            <!-- Total amount Stat -->
            <div class="col-12 col-sm-6 col-lg-3">
                <div class="card border-0 shadow-sm">
                    <div class="card-body p-4 d-flex align-items-center justify-content-between">
                        <div>
                            <h6 class="text-muted mb-1 small">المجموع النهائي</h6>
                            <h3 class="fw-bold mb-0 text-main">{{ number_format($sale->total_amount, 2) }} {{ $currency_symbol }}</h3>
                        </div>
                        <div class="rounded-circle d-flex align-items-center justify-content-center" style="width: 48px; height: 48px; background-color: rgba(79, 70, 229, 0.1); color: var(--primary-color);">
                            <i class="fa-solid fa-dollar-sign fs-4"></i>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Items count Stat -->
            <div class="col-12 col-sm-6 col-lg-3">
                <div class="card border-0 shadow-sm">
                    <div class="card-body p-4 d-flex align-items-center justify-content-between">
                        <div>
                            <h6 class="text-muted mb-1 small">عناصر الفاتورة</h6>
                            <h3 class="fw-bold mb-0 text-main">{{ $sale->items->sum('quantity') }} قطع</h3>
                        </div>
                        <div class="rounded-circle d-flex align-items-center justify-content-center" style="width: 48px; height: 48px; background-color: rgba(14, 165, 233, 0.1); color: var(--secondary-color);">
                            <i class="fa-solid fa-cubes fs-4"></i>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Cashier name Stat -->
            <div class="col-12 col-sm-6 col-lg-3">
                <div class="card border-0 shadow-sm">
                    <div class="card-body p-4 d-flex align-items-center justify-content-between">
                        <div>
                            <h6 class="text-muted mb-1 small">الصراف المعالج</h6>
                            <h5 class="fw-bold mb-0 text-main text-truncate" style="max-width: 140px;" title="{{ $sale->cashier->name ?? 'غير محدد' }}">{{ $sale->cashier->name ?? 'غير محدد' }}</h5>
                        </div>
                        <div class="rounded-circle d-flex align-items-center justify-content-center" style="width: 48px; height: 48px; background-color: rgba(16, 185, 129, 0.1); color: #10b981;">
                            <i class="fa-solid fa-user-tie fs-4"></i>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Sale Status Stat -->
            <div class="col-12 col-sm-6 col-lg-3">
                <div class="card border-0 shadow-sm">
                    <div class="card-body p-4 d-flex align-items-center justify-content-between">
                        <div>
                            <h6 class="text-muted mb-1 small">حالة الفاتورة</h6>
                            @if($sale->status === 'completed')
                            <span class="badge px-3 py-2 rounded-pill fs-6" style="background-color: rgba(16, 185, 129, 0.1); color: #10b981; border: 1px solid rgba(16, 185, 129, 0.2);">
                                مكتملة
                            </span>
                            @else
                            <span class="badge px-3 py-2 rounded-pill fs-6" style="background-color: rgba(239, 68, 68, 0.1); color: #ef4444; border: 1px solid rgba(239, 68, 68, 0.2);">
                                مسترجعة
                            </span>
                            @endif
                        </div>
                        <div class="rounded-circle d-flex align-items-center justify-content-center" style="width: 48px; height: 48px; background-color: rgba(245, 158, 11, 0.1); color: #f59e0b;">
                            <i class="fa-solid fa-info fs-4"></i>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <div class="row g-4">
            <!-- Details Card (Right Side) -->
            <div class="col-12 col-lg-4">
                <div class="card border-0 shadow-sm h-100">
                    <div class="card-header bg-transparent border-0 pt-4 px-4 pb-0 d-flex justify-content-between align-items-center">
                        <h5 class="fw-bold mb-0 text-main">البطاقة التعريفية للفاتورة</h5>
                        <form action="{{ route('admin.sales.toggle-status', $sale) }}" method="POST" class="d-inline">
                            @csrf
                            @method('PATCH')
                            <button type="submit" class="btn btn-sm border-0 bg-transparent p-0" title="اضغط لتغيير الحالة">
                                @if($sale->status === 'completed')
                                <span class="badge px-3 py-2 rounded-pill" style="background-color: rgba(16, 185, 129, 0.1); color: #10b981; border: 1px solid rgba(16, 185, 129, 0.2);">
                                    <i class="fa-solid fa-circle-check me-1"></i> نشط
                                </span>
                                @else
                                <span class="badge px-3 py-2 rounded-pill" style="background-color: rgba(239, 68, 68, 0.1); color: #ef4444; border: 1px solid rgba(239, 68, 68, 0.2);">
                                    <i class="fa-solid fa-circle-xmark me-1"></i> مسترجعة
                                </span>
                                @endif
                            </button>
                        </form>
                    </div>
                    <div class="card-body p-4">
                        <div class="d-flex flex-column gap-3">
                            <div>
                                <span class="text-muted small">رقم الفاتورة</span>
                                <div class="fw-bold fs-5 text-main font-monospace">{{ $sale->invoice_number }}</div>
                            </div>
                            <div>
                                <span class="text-muted small">الفرع والمستودع</span>
                                <div class="text-main">
                                    <i class="fa-solid fa-store text-muted me-1 small"></i> <strong>الفرع:</strong> {{ $sale->branch->name ?? 'غير محدد' }}<br>
                                    <i class="fa-solid fa-warehouse text-muted me-1 small"></i> <strong>المستودع:</strong> {{ $sale->warehouse->name ?? 'غير محدد' }}
                                </div>
                            </div>

                             <div>
                                 <span class="text-muted small">العميل المرتبط</span>
                                 <div class="text-main">
                                     <i class="fa-solid fa-user text-muted me-1 small"></i> 
                                     @if($sale->customer)
                                         <a href="{{ route('admin.customers.show', $sale->customer) }}" class="text-decoration-none fw-bold text-primary">{{ $sale->customer->name }}</a>
                                     @else
                                         <span class="text-muted">زبون نقدي</span>
                                     @endif
                                 </div>
                             </div>

                             <div>
                                 <span class="text-muted small">تفاصيل الدفع والتسجيل</span>
                                 <div class="text-main">
                                     <i class="fa-solid fa-credit-card text-muted me-1 small"></i> <strong>طريقة الدفع:</strong> {{ $sale->payment_method === 'cash' ? 'نقدي' : ($sale->payment_method === 'card' ? 'بطاقة مدى' : ($sale->payment_method === 'debt' ? 'آجل / دين' : 'دفع متعدد')) }}<br>
                                     <i class="fa-solid fa-file-invoice text-muted me-1 small"></i> <strong>حالة الدفع:</strong>
                                     @if($sale->payment_status === 'paid')
                                     <span class="badge bg-success-subtle text-success rounded-pill px-2 py-0.5" style="font-size: 0.75rem;">مدفوع كامل</span>
                                     @elseif($sale->payment_status === 'partial')
                                     <span class="badge bg-warning-subtle text-warning rounded-pill px-2 py-0.5" style="font-size: 0.75rem;">مدفوع جزئياً</span>
                                     @else
                                     <span class="badge bg-danger-subtle text-danger rounded-pill px-2 py-0.5" style="font-size: 0.75rem;">غير مدفوع</span>
                                     @endif
                                     <br>
                                     <i class="fa-solid fa-clock text-muted me-1 small"></i> <strong>تاريخ الفاتورة:</strong> {{ $sale->created_at->format('Y-m-d H:i:s') }}
                                     @if($sale->refunded_at)
                                         <br><i class="fa-solid fa-clock-rotate-left text-danger me-1 small"></i> <strong class="text-danger">تاريخ الاسترجاع:</strong> {{ $sale->refunded_at }}
                                     @endif
                                 </div>
                             </div>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Items and financial details (Left Side) -->
            <div class="col-12 col-lg-8">
                <div class="card border-0 shadow-sm mb-4">
                    <div class="card-header bg-transparent border-0 pt-4 px-4 pb-0">
                        <h5 class="fw-bold mb-0 text-main">المنتجات المشتراة</h5>
                    </div>
                    <div class="card-body p-4">
                        <div class="table-responsive">
                            <table class="table table-hover align-middle">
                                <thead class="table-light">
                                    <tr>
                                        <th scope="col" class="border-0">المنتج</th>
                                        <th scope="col" class="border-0 text-center">الكمية</th>
                                        <th scope="col" class="border-0 text-end">سعر الوحدة</th>
                                        <th scope="col" class="border-0 text-end">الضريبة ({{ $sale->tax_rate }}%)</th>
                                        <th scope="col" class="border-0 text-end">الإجمالي</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @foreach($sale->items as $item)
                                    <tr>
                                        <td>
                                            <div class="d-flex align-items-center gap-2">
                                                <div class="rounded bg-light d-flex align-items-center justify-content-center" style="width: 38px; height: 38px; color: var(--primary-color);">
                                                    <i class="fa-solid fa-box"></i>
                                                </div>
                                                <div>
                                                    <h6 class="fw-bold mb-0 text-main">{{ $item->product_name }}</h6>
                                                    <span class="text-muted small font-monospace">#{{ $item->product->sku ?? '-' }}</span>
                                                </div>
                                            </div>
                                        </td>
                                        <td class="text-center fw-bold">{{ $item->quantity }}</td>
                                        <td class="text-end font-monospace">{{ number_format($item->unit_price, 2) }} {{ $currency_symbol }}</td>
                                        <td class="text-end font-monospace text-muted">{{ number_format($item->tax_amount, 2) }} {{ $currency_symbol }}</td>
                                        <td class="text-end fw-bold font-monospace">{{ number_format($item->total, 2) }} {{ $currency_symbol }}</td>
                                    </tr>
                                    @endforeach
                                </tbody>
                            </table>
                        </div>
                    </div>
                </div>

                <!-- Financial calculation summary -->
                <div class="card border-0 shadow-sm">
                    <div class="card-body p-4">
                        <div class="row g-3 justify-content-end">
                            <div class="col-12 col-md-6 col-lg-5">
                                <div class="d-flex justify-content-between mb-2">
                                    <span class="text-muted">المجموع الفرعي:</span>
                                    <span class="fw-bold font-monospace">{{ number_format($sale->subtotal, 2) }} {{ $currency_symbol }}</span>
                                </div>
                                <div class="d-flex justify-content-between mb-2">
                                    <span class="text-muted">الخصم ({{ $sale->discount_type === 'percent' ? $sale->discount_amount . '%' : 'ثابت' }}):</span>
                                    <span class="text-danger fw-bold font-monospace">-{{ number_format($sale->discount_type === 'percent' ? ($sale->subtotal * $sale->discount_amount / 100) : $sale->discount_amount, 2) }} {{ $currency_symbol }}</span>
                                </div>
                                <div class="d-flex justify-content-between mb-2">
                                    <span class="text-muted">ضريبة القيمة المضافة ({{ $sale->tax_rate }}%):</span>
                                    <span class="fw-bold font-monospace">{{ number_format($sale->tax_amount, 2) }} {{ $currency_symbol }}</span>
                                </div>
                                <hr class="my-2 opacity-50">
                                <div class="d-flex justify-content-between align-items-center mb-3">
                                    <span class="text-main fw-bold fs-5">المجموع النهائي:</span>
                                    <span class="text-primary fw-extrabold fs-4 font-monospace" style="color: var(--primary-color) !important;">{{ number_format($sale->total_amount, 2) }} {{ $currency_symbol }}</span>
                                </div>
                                 <div class="d-flex justify-content-between mb-2 text-success">
                                     <span>المبلغ المدفوع:</span>
                                     <span class="fw-bold font-monospace">{{ number_format($sale->amount_paid, 2) }} {{ $currency_symbol }}</span>
                                 </div>
                                 @if($sale->payment_method === 'debt' || $sale->payment_status !== 'paid')
                                 <div class="d-flex justify-content-between text-danger fw-bold mb-2">
                                     <span>المتبقي كدين (الذمة المالية):</span>
                                     <span class="font-monospace">{{ number_format($sale->total_amount - $sale->amount_paid, 2) }} {{ $currency_symbol }}</span>
                                 </div>
                                 @endif
                                 <div class="d-flex justify-content-between text-muted small">
                                     <span>المتبقي (المسترجع للعميل):</span>
                                     <span class="fw-bold font-monospace">{{ number_format($sale->change_amount, 2) }} {{ $currency_symbol }}</span>
                                 </div>
                            </div>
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
    $(document).ready(function() {
        $(document).on('submit', '.delete-form', function(e) {
            e.preventDefault();
            const form = this;
            const invoiceNum = $(this).find('.btn-delete-sale').data('invoice-number');

            if (confirm(`هل أنت متأكد من رغبتك في حذف الفاتورة ذي الرقم "${invoiceNum}"؟ لا يمكن التراجع عن هذه العملية وسيتم إعادة المنتجات للمخزن.`)) {
                form.submit();
            }
        });
    });
</script>
@endsection

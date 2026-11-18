@extends('layouts.admin.app')

@section('title', 'تفاصيل الصراف | نظام كاشير الذكي')

@section('content')
<div class="row">
    <div class="col-12">

        <!-- Page Header -->
        <div class="page-header d-flex flex-column flex-sm-row justify-content-between align-items-start align-items-sm-center gap-3 mt-2 mb-4">
            <div>
                <h1>تفاصيل الصراف</h1>
                <p class="text-muted">عرض البيانات العامة للصراف ومتابعة مبيعاته والعمليات المرتبطة به.</p>
            </div>
            <div class="d-flex flex-wrap align-items-center gap-2">
                <!-- Back -->
                <a href="{{ route('admin.cashiers.index') }}" class="btn btn-outline-secondary rounded-pill px-3 py-2" title="العودة للقائمة">
                    <i class="fa-solid fa-arrow-right"></i> <span class="d-none d-sm-inline ms-1">العودة للقائمة</span>
                </a>
                <!-- Edit -->
                <a href="{{ route('admin.cashiers.edit', $cashier) }}" class="btn btn-outline-primary rounded-pill px-3 py-2 border-0" style="background-color: rgba(79, 70, 229, 0.08); color: var(--primary-color);" title="تعديل البيانات">
                    <i class="fa-solid fa-pen-to-square"></i> <span class="d-none d-sm-inline ms-1">تعديل البيانات</span>
                </a>
                <!-- Delete -->
                <form action="{{ route('admin.cashiers.destroy', $cashier) }}" method="POST" class="d-inline delete-form">
                    @csrf
                    @method('DELETE')
                    <button type="submit" class="btn btn-outline-danger rounded-pill px-3 py-2 border-0 btn-delete-cashier" style="background-color: rgba(239, 68, 68, 0.08); color: #ef4444;" data-cashier-name="{{ $cashier->name }}" title="حذف الصراف">
                        <i class="fa-solid fa-trash-can"></i> <span class="d-none d-sm-inline ms-1">حذف الصراف</span>
                    </button>
                </form>
            </div>
        </div>

        <!-- Summary Stats Cards -->
        <div class="row g-4 mb-4">
            <!-- Sales Count Stat -->
            <div class="col-12 col-sm-6 col-lg-4">
                <div class="card border-0 shadow-sm">
                    <div class="card-body p-4 d-flex align-items-center justify-content-between">
                        <div>
                            <h6 class="text-muted mb-1 small">عمليات البيع المنجزة</h6>
                            <h3 class="fw-bold mb-0 text-main">{{ $cashier->sales_count }}</h3>
                        </div>
                        <div class="rounded-circle d-flex align-items-center justify-content-center" style="width: 48px; height: 48px; background-color: rgba(16, 185, 129, 0.1); color: #10b981;">
                            <i class="fa-solid fa-receipt fs-4"></i>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Total Sales Amount Stat -->
            <div class="col-12 col-sm-6 col-lg-4">
                <div class="card border-0 shadow-sm">
                    <div class="card-body p-4 d-flex align-items-center justify-content-between">
                        <div>
                            <h6 class="text-muted mb-1 small">إجمالي قيمة المبيعات</h6>
                            <h3 class="fw-bold mb-0 text-main">{{ number_format($totalSalesAmount, 2) }} {{ $currency_symbol }}</h3>
                        </div>
                        <div class="rounded-circle d-flex align-items-center justify-content-center" style="width: 48px; height: 48px; background-color: rgba(14, 165, 233, 0.1); color: var(--secondary-color);">
                            <i class="fa-solid fa-money-bill-wave fs-4"></i>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Branch Stat -->
            <div class="col-12 col-sm-6 col-lg-4">
                <div class="card border-0 shadow-sm">
                    <div class="card-body p-4 d-flex align-items-center justify-content-between">
                        <div>
                            <h6 class="text-muted mb-1 small">الفرع الحالي</h6>
                            <h3 class="fw-bold mb-0 text-main text-truncate" style="max-width: 180px;">{{ $cashier->branch ? $cashier->branch->name : 'بدون فرع' }}</h3>
                        </div>
                        <div class="rounded-circle d-flex align-items-center justify-content-center" style="width: 48px; height: 48px; background-color: rgba(79, 70, 229, 0.1); color: var(--primary-color);">
                            <i class="fa-solid fa-store fs-4"></i>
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
                        <h5 class="fw-bold mb-0 text-main">البطاقة التعريفية للصراف</h5>
                        <form action="{{ route('admin.cashiers.toggle-status', $cashier) }}" method="POST" class="d-inline">
                            @csrf
                            @method('PATCH')
                            <button type="submit" class="btn btn-sm border-0 bg-transparent p-0" title="اضغط لتغيير الحالة">
                                @if($cashier->status)
                                <span class="badge px-3 py-2 rounded-pill" style="background-color: rgba(16, 185, 129, 0.1); color: #10b981; border: 1px solid rgba(16, 185, 129, 0.2);">
                                    <i class="fa-solid fa-circle-check me-1"></i> نشط
                                </span>
                                @else
                                <span class="badge px-3 py-2 rounded-pill" style="background-color: rgba(239, 68, 68, 0.1); color: #ef4444; border: 1px solid rgba(239, 68, 68, 0.2);">
                                    <i class="fa-solid fa-circle-xmark me-1"></i> غير نشط
                                </span>
                                @endif
                            </button>
                        </form>
                    </div>
                    <div class="card-body p-4">
                        <div class="d-flex flex-column gap-3">
                            <div>
                                <span class="text-muted small">اسم الصراف</span>
                                <div class="fw-bold fs-5 text-main">{{ $cashier->name }}</div>
                            </div>
                            <div>
                                <span class="text-muted small">البريد الإلكتروني</span>
                                <div class="text-main fw-medium text-truncate">
                                    <i class="fa-solid fa-envelope text-muted me-1 small"></i> {{ $cashier->email }}
                                </div>
                            </div>
                            <div>
                                <span class="text-muted small">رقم الهاتف</span>
                                <div class="text-main fw-medium">
                                    @if($cashier->phone)
                                    <a href="tel:{{ $cashier->phone }}" class="text-decoration-none text-main"><i class="fa-solid fa-phone text-muted me-1 small"></i> {{ $cashier->phone }}</a>
                                    @else
                                    <span class="text-muted opacity-50">-</span>
                                    @endif
                                </div>
                            </div>
                            <div>
                                <span class="text-muted small">الفرع المرتبط</span>
                                <div class="text-main fw-medium">
                                    @if($cashier->branch)
                                    <a href="{{ route('admin.branches.show', $cashier->branch) }}" class="text-decoration-none text-main"><i class="fa-solid fa-store text-muted me-1 small"></i> {{ $cashier->branch->name }}</a>
                                    @else
                                    <span class="text-muted opacity-50">بدون فرع</span>
                                    @endif
                                </div>
                            </div>
                            <hr class="my-2 opacity-25">
                            <div>
                                <span class="text-muted small">تاريخ الإضافة</span>
                                <div class="text-muted small">{{ $cashier->created_at->format('Y-m-d H:i') }}</div>
                            </div>
                            <div>
                                <span class="text-muted small">آخر تحديث</span>
                                <div class="text-muted small">{{ $cashier->updated_at->format('Y-m-d H:i') }}</div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Sales list (Left Side) -->
            <div class="col-12 col-lg-8">
                <div class="card border-0 shadow-sm h-100">
                    <div class="card-header bg-transparent border-0 pt-4 px-4 pb-0 d-flex justify-content-between align-items-center">
                        <h5 class="fw-bold mb-0 text-main">أحدث المبيعات المنجزة بواسطة الصراف</h5>
                        <span class="badge bg-secondary-subtle text-secondary px-2 py-1 rounded border border-secondary-subtle">
                            إجمالي الفواتير: {{ $sales->total() }}
                        </span>
                    </div>
                    <div class="card-body px-0 py-3">
                        <div class="table-responsive">
                            <table class="table table-hover align-middle mb-0" style="color: var(--text-main);">
                                <thead class="table-light" style="background-color: rgba(0,0,0,0.01); color: var(--text-muted); border-bottom: 1px solid var(--border-color);">
                                    <tr>
                                        <th class="px-4 py-2 text-start">رقم الفاتورة</th>
                                        <th class="py-2 text-center">المبلغ الإجمالي</th>
                                        <th class="py-2 text-center">طريقة الدفع</th>
                                        <th class="py-2 text-center">التاريخ</th>
                                        <th class="px-4 py-2 text-center">الحالة</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @forelse($sales as $sale)
                                    <tr style="border-bottom: 1px solid var(--border-color);">
                                        <td class="px-4 py-2">
                                            <span class="badge bg-secondary-subtle text-secondary px-2 py-1 rounded border border-secondary-subtle font-monospace">
                                                {{ $sale->invoice_number }}
                                            </span>
                                        </td>
                                        <td class="py-2 text-center fw-bold text-success">{{ number_format($sale->total_amount, 2) }} {{ $currency_symbol }}</td>
                                        <td class="py-2 text-center text-muted small">
                                            @if($sale->payment_method === 'cash')
                                            نقدي
                                            @elseif($sale->payment_method === 'card')
                                            شبكة/بطاقة
                                            @else
                                            مدمج/متعدد
                                            @endif
                                        </td>
                                        <td class="py-2 text-center text-muted small">{{ $sale->created_at->format('Y-m-d H:i') }}</td>
                                        <td class="px-4 py-2 text-center">
                                            @if($sale->status === 'completed')
                                            <span class="badge bg-success-subtle text-success border border-success-subtle px-2 py-1 rounded-pill small">مكتملة</span>
                                            @else
                                            <span class="badge bg-danger-subtle text-danger border border-danger-subtle px-2 py-1 rounded-pill small">مرتجعة</span>
                                            @endif
                                        </td>
                                    </tr>
                                    @empty
                                    <tr>
                                        <td colspan="5" class="text-center py-4 text-muted small">
                                            لا توجد أي مبيعات مسجلة باسم هذا الصراف حالياً.
                                        </td>
                                    </tr>
                                    @endforelse
                                </tbody>
                            </table>
                        </div>

                        <!-- Pagination -->
                        @if($sales->hasPages())
                        <div class="px-4 pt-3">
                            {{ $sales->links() }}
                        </div>
                        @endif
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
        // Confirmation alert before delete
        $('.delete-form').submit(function(e) {
            e.preventDefault();
            const form = this;
            const cashierName = $(this).find('.btn-delete-cashier').data('cashier-name');

            if (confirm(`هل أنت متأكد من رغبتك في حذف الصراف "${cashierName}"؟ لا يمكن التراجع عن هذه العملية.`)) {
                form.submit();
            }
        });
    });
</script>
@endsection
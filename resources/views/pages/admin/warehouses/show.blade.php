@extends('layouts.admin.app')

@section('title', 'تفاصيل المستودع | نظام كاشير الذكي')

@section('content')
<div class="row">
    <div class="col-12">

        <!-- Page Header -->
        <div class="page-header d-flex flex-column flex-sm-row justify-content-between align-items-start align-items-sm-center gap-3 mt-2 mb-4">
            <div>
                <h1>تفاصيل المستودع</h1>
                <p class="text-muted">عرض البيانات العامة للمستودع ومتابعة المخزون والعمليات المرتبطة به.</p>
            </div>
            <div class="d-flex flex-wrap align-items-center gap-2">
                <!-- Back -->
                <a href="{{ route('admin.warehouses.index') }}" class="btn btn-outline-secondary rounded-pill px-3 py-2" title="العودة للقائمة">
                    <i class="fa-solid fa-arrow-right"></i> <span class="d-none d-sm-inline ms-1">العودة للقائمة</span>
                </a>
                <!-- Edit -->
                <a href="{{ route('admin.warehouses.edit', $warehouse) }}" class="btn btn-outline-primary rounded-pill px-3 py-2 border-0" style="background-color: rgba(79, 70, 229, 0.08); color: var(--primary-color);" title="تعديل البيانات">
                    <i class="fa-solid fa-pen-to-square"></i> <span class="d-none d-sm-inline ms-1">تعديل البيانات</span>
                </a>
                <!-- Delete -->
                <form action="{{ route('admin.warehouses.destroy', $warehouse) }}" method="POST" class="d-inline delete-form">
                    @csrf
                    @method('DELETE')
                    <button type="submit" class="btn btn-outline-danger rounded-pill px-3 py-2 border-0 btn-delete-warehouse" style="background-color: rgba(239, 68, 68, 0.08); color: #ef4444;" data-warehouse-name="{{ $warehouse->name }}" title="حذف المستودع">
                        <i class="fa-solid fa-trash-can"></i> <span class="d-none d-sm-inline ms-1">حذف المستودع</span>
                    </button>
                </form>
            </div>
        </div>

        <!-- Summary Stats Cards -->
        <div class="row g-4 mb-4">
            <!-- Stocks Count Stat -->
            <div class="col-12 col-sm-6 col-lg-4">
                <div class="card border-0 shadow-sm">
                    <div class="card-body p-4 d-flex align-items-center justify-content-between">
                        <div>
                            <h6 class="text-muted mb-1 small">المواد المخزنة</h6>
                            <h3 class="fw-bold mb-0 text-main">{{ $warehouse->stocks_count }}</h3>
                        </div>
                        <div class="rounded-circle d-flex align-items-center justify-content-center" style="width: 48px; height: 48px; background-color: rgba(14, 165, 233, 0.1); color: var(--secondary-color);">
                            <i class="fa-solid fa-box fs-4"></i>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Sales Stat -->
            <div class="col-12 col-sm-6 col-lg-4">
                <div class="card border-0 shadow-sm">
                    <div class="card-body p-4 d-flex align-items-center justify-content-between">
                        <div>
                            <h6 class="text-muted mb-1 small">عمليات البيع المرتبطة</h6>
                            <h3 class="fw-bold mb-0 text-main">{{ $warehouse->sales_count }}</h3>
                        </div>
                        <div class="rounded-circle d-flex align-items-center justify-content-center" style="width: 48px; height: 48px; background-color: rgba(16, 185, 129, 0.1); color: #10b981;">
                            <i class="fa-solid fa-receipt fs-4"></i>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Stock Adjustments Stat -->
            <div class="col-12 col-sm-6 col-lg-4">
                <div class="card border-0 shadow-sm">
                    <div class="card-body p-4 d-flex align-items-center justify-content-between">
                        <div>
                            <h6 class="text-muted mb-1 small">التسويات المخزنية</h6>
                            <h3 class="fw-bold mb-0 text-main">{{ $warehouse->stock_adjustments_count }}</h3>
                        </div>
                        <div class="rounded-circle d-flex align-items-center justify-content-center" style="width: 48px; height: 48px; background-color: rgba(245, 158, 11, 0.1); color: #f59e0b;">
                            <i class="fa-solid fa-sliders fs-4"></i>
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
                        <h5 class="fw-bold mb-0 text-main">البطاقة التعريفية للمستودع</h5>
                        <form action="{{ route('admin.warehouses.toggle-status', $warehouse) }}" method="POST" class="d-inline">
                            @csrf
                            @method('PATCH')
                            <button type="submit" class="btn btn-sm border-0 bg-transparent p-0" title="اضغط لتغيير الحالة">
                                @if($warehouse->status)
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
                                <span class="text-muted small">اسم المستودع</span>
                                <div class="fw-bold fs-5 text-main">{{ $warehouse->name }}</div>
                            </div>
                            <div>
                                <span class="text-muted small">كود المستودع</span>
                                <div>
                                    <span class="badge bg-secondary-subtle text-secondary font-monospace px-2 py-1 rounded border border-secondary-subtle">
                                        {{ $warehouse->code ?? 'بدون كود' }}
                                    </span>
                                </div>
                            </div>
                            <div>
                                <span class="text-muted small">الفرع المرتبط</span>
                                <div class="text-main fw-medium">
                                    @if($warehouse->branch)
                                    <a href="{{ route('admin.branches.show', $warehouse->branch) }}" class="text-decoration-none text-main"><i class="fa-solid fa-store text-muted me-1 small"></i> {{ $warehouse->branch->name }}</a>
                                    @else
                                    <span class="text-muted">بدون فرع (عام)</span>
                                    @endif
                                </div>
                            </div>
                            <div>
                                <span class="text-muted small">العنوان بالتفصيل</span>
                                <div class="text-main">
                                    @if($warehouse->address)
                                    <i class="fa-solid fa-location-dot text-muted me-1 small"></i> {{ $warehouse->address }}
                                    @else
                                    <span class="text-muted opacity-50">-</span>
                                    @endif
                                </div>
                            </div>
                            <hr class="my-2 opacity-25">
                            <div>
                                <span class="text-muted small">تاريخ الإضافة</span>
                                <div class="text-muted small">{{ $warehouse->created_at->format('Y-m-d H:i') }}</div>
                            </div>
                            <div>
                                <span class="text-muted small">آخر تحديث</span>
                                <div class="text-muted small">{{ $warehouse->updated_at->format('Y-m-d H:i') }}</div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Stock list (Left Side) -->
            <div class="col-12 col-lg-8">
                <div class="card border-0 shadow-sm h-100">
                    <div class="card-header bg-transparent border-0 pt-4 px-4 pb-0 d-flex justify-content-between align-items-center">
                        <h5 class="fw-bold mb-0 text-main">المنتجات المتوفرة في المستودع</h5>
                        <span class="badge bg-secondary-subtle text-secondary px-2 py-1 rounded border border-secondary-subtle">
                            إجمالي الأصناف: {{ $stocks->total() }}
                        </span>
                    </div>
                    <div class="card-body px-0 py-3">
                        <div class="table-responsive">
                            <table class="table table-hover align-middle mb-0" style="color: var(--text-main);">
                                <thead class="table-light" style="background-color: rgba(0,0,0,0.01); color: var(--text-muted); border-bottom: 1px solid var(--border-color);">
                                    <tr>
                                        <th class="px-4 py-2 text-start">SKU / الكود</th>
                                        <th class="py-2 text-start">اسم المنتج</th>
                                        <th class="py-2 text-center">الكمية المتوفرة</th>
                                        <th class="py-2 text-center">الحد الأدنى</th>
                                        <th class="px-4 py-2 text-center">حالة المخزون</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @forelse($stocks as $stock)
                                    <tr style="border-bottom: 1px solid var(--border-color);">
                                        <td class="px-4 py-2">
                                            <span class="badge bg-secondary-subtle text-secondary px-2 py-1 rounded border border-secondary-subtle font-monospace">
                                                {{ $stock->product->sku ?? $stock->product->id }}
                                            </span>
                                        </td>
                                        <td class="py-2 fw-semibold">{{ $stock->product->name }}</td>
                                        <td class="py-2 text-center fw-bold">{{ $stock->quantity }}</td>
                                        <td class="py-2 text-center text-muted">{{ $stock->minimum_quantity }}</td>
                                        <td class="px-4 py-2 text-center">
                                            @if($stock->quantity <= 0)
                                                <span class="badge bg-danger-subtle text-danger border border-danger-subtle px-2 py-1 rounded-pill small">نفذ المخزون</span>
                                                @elseif($stock->quantity <= $stock->minimum_quantity)
                                                    <span class="badge bg-warning-subtle text-warning border border-warning-subtle px-2 py-1 rounded-pill small">مخزون منخفض</span>
                                                    @else
                                                    <span class="badge bg-success-subtle text-success border border-success-subtle px-2 py-1 rounded-pill small">متوفر</span>
                                                    @endif
                                        </td>
                                    </tr>
                                    @empty
                                    <tr>
                                        <td colspan="5" class="text-center py-4 text-muted small">
                                            لا توجد أي منتجات مخزنة في هذا المستودع حالياً.
                                        </td>
                                    </tr>
                                    @endforelse
                                </tbody>
                            </table>
                        </div>

                        <!-- Pagination -->
                        @if($stocks->hasPages())
                        <div class="px-4 pt-3">
                            {{ $stocks->links() }}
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
            const whName = $(this).find('.btn-delete-warehouse').data('warehouse-name');

            if (confirm(`هل أنت متأكد من رغبتك في حذف مستودع "${whName}"؟ لا يمكن التراجع عن هذه العملية.`)) {
                form.submit();
            }
        });
    });
</script>
@endsection
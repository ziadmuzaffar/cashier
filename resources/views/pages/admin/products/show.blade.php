@extends('layouts.admin.app')

@section('title', 'تفاصيل المنتج | نظام كاشير الذكي')

@section('content')
<div class="row">
    <div class="col-12">

        <!-- Page Header -->
        <div class="page-header d-flex flex-column flex-sm-row justify-content-between align-items-start align-items-sm-center gap-3 mt-2 mb-4">
            <div>
                <h1>تفاصيل المنتج</h1>
                <p class="text-muted">عرض البيانات العامة للمنتج ومتابعة مبيعاته وحالة توفره بالمستودعات.</p>
            </div>
            <div class="d-flex flex-wrap align-items-center gap-2">
                <!-- Back -->
                <a href="{{ route('admin.products.index') }}" class="btn btn-outline-secondary rounded-pill px-3 py-2" title="العودة للقائمة">
                    <i class="fa-solid fa-arrow-right"></i> <span class="d-none d-sm-inline ms-1">العودة للقائمة</span>
                </a>
                <!-- Edit -->
                <a href="{{ route('admin.products.edit', $product) }}" class="btn btn-outline-primary rounded-pill px-3 py-2 border-0" style="background-color: rgba(79, 70, 229, 0.08); color: var(--primary-color);" title="تعديل البيانات">
                    <i class="fa-solid fa-pen-to-square"></i> <span class="d-none d-sm-inline ms-1">تعديل البيانات</span>
                </a>
                <!-- Delete -->
                <form action="{{ route('admin.products.destroy', $product) }}" method="POST" class="d-inline delete-form">
                    @csrf
                    @method('DELETE')
                    <button type="submit" class="btn btn-outline-danger rounded-pill px-3 py-2 border-0 btn-delete-product" style="background-color: rgba(239, 68, 68, 0.08); color: #ef4444;" data-product-name="{{ $product->name }}" title="حذف المنتج">
                        <i class="fa-solid fa-trash-can"></i> <span class="d-none d-sm-inline ms-1">حذف المنتج</span>
                    </button>
                </form>
            </div>
        </div>

        <!-- Summary Stats Cards -->
        <div class="row g-4 mb-4">
            <!-- Cost Price Stat -->
            <div class="col-12 col-sm-6 col-lg-3">
                <div class="card border-0 shadow-sm">
                    <div class="card-body p-4 d-flex align-items-center justify-content-between">
                        <div>
                            <h6 class="text-muted mb-1 small">سعر التكلفة</h6>
                            <h3 class="fw-bold mb-0 text-main">{{ number_format($product->cost_price, 2) }} {{ $currency_symbol }}</h3>
                        </div>
                        <div class="rounded-circle d-flex align-items-center justify-content-center" style="width: 48px; height: 48px; background-color: rgba(14, 165, 233, 0.1); color: var(--secondary-color);">
                            <i class="fa-solid fa-money-bill-wave fs-4"></i>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Selling Price Stat -->
            <div class="col-12 col-sm-6 col-lg-3">
                <div class="card border-0 shadow-sm">
                    <div class="card-body p-4 d-flex align-items-center justify-content-between">
                        <div>
                            <h6 class="text-muted mb-1 small">سعر البيع</h6>
                            <h3 class="fw-bold mb-0 text-success">{{ number_format($product->selling_price, 2) }} {{ $currency_symbol }}</h3>
                        </div>
                        <div class="rounded-circle d-flex align-items-center justify-content-center" style="width: 48px; height: 48px; background-color: rgba(16, 185, 129, 0.1); color: #10b981;">
                            <i class="fa-solid fa-tag fs-4"></i>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Total Stock Stat -->
            <div class="col-12 col-sm-6 col-lg-3">
                <div class="card border-0 shadow-sm">
                    <div class="card-body p-4 d-flex align-items-center justify-content-between">
                        <div>
                            <h6 class="text-muted mb-1 small">إجمالي المخزون</h6>
                            <h3 class="fw-bold mb-0 text-main">{{ $product->totalStock() }}</h3>
                        </div>
                        <div class="rounded-circle d-flex align-items-center justify-content-center" style="width: 48px; height: 48px; background-color: rgba(79, 70, 229, 0.1); color: var(--primary-color);">
                            <i class="fa-solid fa-cubes fs-4"></i>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Sales Amount Stat -->
            <div class="col-12 col-sm-6 col-lg-3">
                <div class="card border-0 shadow-sm">
                    <div class="card-body p-4 d-flex align-items-center justify-content-between">
                        <div>
                            <h6 class="text-muted mb-1 small">قيمة مبيعات المنتج</h6>
                            <h3 class="fw-bold mb-0 text-main">{{ number_format($totalSalesAmount, 2) }} {{ $currency_symbol }}</h3>
                        </div>
                        <div class="rounded-circle d-flex align-items-center justify-content-center" style="width: 48px; height: 48px; background-color: rgba(245, 158, 11, 0.1); color: #f59e0b;">
                            <i class="fa-solid fa-cart-shopping fs-4"></i>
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
                        <h5 class="fw-bold mb-0 text-main">البطاقة التعريفية للمنتج</h5>
                        <form action="{{ route('admin.products.toggle-status', $product) }}" method="POST" class="d-inline">
                            @csrf
                            @method('PATCH')
                            <button type="submit" class="btn btn-sm border-0 bg-transparent p-0" title="اضغط لتغيير الحالة">
                                @if($product->status)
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
                    <div class="card-body p-4 text-center text-lg-start">
                        <!-- Product Image -->
                        <div class="d-flex justify-content-center mb-4">
                            <div class="product-show-img-container shadow-sm border" style="width: 150px; height: 150px; border-radius: 20px; overflow: hidden; background-color: var(--bg-light); display: flex; align-items: center; justify-content: center;">
                                @if($product->image_path)
                                <img src="{{ asset($product->image_path) }}" alt="{{ $product->name }}" style="width: 100%; height: 100%; object-fit: cover;">
                                @else
                                <i class="fa-solid fa-box text-muted" style="font-size: 4rem;"></i>
                                @endif
                            </div>
                        </div>

                        <div class="d-flex flex-column gap-3 text-start">
                            <div>
                                <span class="text-muted small">اسم المنتج</span>
                                <div class="fw-bold fs-5 text-main">{{ $product->name }}</div>
                            </div>
                            <div>
                                <span class="text-muted small">الرمز التعريفي (SKU)</span>
                                <div class="text-main fw-bold font-monospace">{{ $product->sku }}</div>
                            </div>
                            <div>
                                <span class="text-muted small">الرمز الشريطي (Barcode)</span>
                                <div class="text-main fw-medium font-monospace">{{ $product->barcode ?? '-' }}</div>
                            </div>
                            <div>
                                <span class="text-muted small">القسم التابع له</span>
                                <div class="text-main fw-medium">
                                    @if($product->category)
                                    <a href="{{ route('admin.categories.show', $product->category) }}" class="text-decoration-none text-main"><i class="fa-solid fa-tags text-muted me-1 small"></i> {{ $product->category->name }}</a>
                                    @else
                                    <span class="text-muted opacity-50">بدون قسم</span>
                                    @endif
                                </div>
                            </div>
                            <hr class="my-2 opacity-25">
                            <div>
                                <span class="text-muted small">تاريخ الإضافة</span>
                                <div class="text-muted small">{{ $product->created_at->format('Y-m-d H:i') }}</div>
                            </div>
                            <div>
                                <span class="text-muted small">آخر تحديث</span>
                                <div class="text-muted small">{{ $product->updated_at->format('Y-m-d H:i') }}</div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Left Side Details -->
            <div class="col-12 col-lg-8 d-flex flex-column gap-4">
                <!-- Warehouse Stock List Card -->
                <div class="card border-0 shadow-sm">
                    <div class="card-header bg-transparent border-0 pt-4 px-4 pb-0">
                        <h5 class="fw-bold mb-0 text-main">حالة المخزون وتوفره بالمستودعات</h5>
                    </div>
                    <div class="card-body px-0 py-3">
                        <div class="table-responsive">
                            <table class="table align-middle mb-0" style="color: var(--text-main);">
                                <thead class="table-light" style="background-color: rgba(0,0,0,0.01); color: var(--text-muted); border-bottom: 1px solid var(--border-color);">
                                    <tr>
                                        <th class="px-4 py-2 text-start">المستودع</th>
                                        <th class="py-2 text-center">الكمية المتوفرة</th>
                                        <th class="py-2 text-center">الحد الأدنى للكمية</th>
                                        <th class="px-4 py-2 text-center">حالة المخزون</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @forelse($warehouseStocks as $stock)
                                    <tr style="border-bottom: 1px solid var(--border-color);">
                                        <td class="px-4 py-2">
                                            <a href="{{ route('admin.warehouses.show', $stock->warehouse) }}" class="text-decoration-none text-main fw-bold">
                                                {{ $stock->warehouse->name }}
                                            </a>
                                        </td>
                                        <td class="py-2 text-center fw-bold">{{ $stock->quantity }}</td>
                                        <td class="py-2 text-center text-muted">{{ $stock->minimum_quantity }}</td>
                                        <td class="px-4 py-2 text-center">
                                            @if($stock->quantity > $stock->minimum_quantity)
                                            <span class="badge bg-success-subtle text-success border border-success-subtle px-2 py-1 rounded-pill small">متوفر</span>
                                            @else
                                            <span class="badge bg-danger-subtle text-danger border border-danger-subtle px-2 py-1 rounded-pill small">منخفض المخزون</span>
                                            @endif
                                        </td>
                                    </tr>
                                    @empty
                                    <tr>
                                        <td colspan="4" class="text-center py-4 text-muted small">
                                            لا توجد أي سجلات مخزون لهذا المنتج في المستودعات حالياً.
                                        </td>
                                    </tr>
                                    @endforelse
                                </tbody>
                            </table>
                        </div>
                    </div>
                </div>

                <!-- Recent Sales containing this product -->
                <div class="card border-0 shadow-sm">
                    <div class="card-header bg-transparent border-0 pt-4 px-4 pb-0 d-flex justify-content-between align-items-center">
                        <h5 class="fw-bold mb-0 text-main">أحدث عمليات مبيعات المنتج</h5>
                        <span class="badge bg-secondary-subtle text-secondary px-2 py-1 rounded border border-secondary-subtle">
                            عمليات البيع: {{ $recentSales->total() }}
                        </span>
                    </div>
                    <div class="card-body px-0 py-3">
                        <div class="table-responsive">
                            <table class="table table-hover align-middle mb-0" style="color: var(--text-main);">
                                <thead class="table-light" style="background-color: rgba(0,0,0,0.01); color: var(--text-muted); border-bottom: 1px solid var(--border-color);">
                                    <tr>
                                        <th class="px-4 py-2 text-start">رقم الفاتورة</th>
                                        <th class="py-2 text-center">الكمية</th>
                                        <th class="py-2 text-center">سعر الوحدة</th>
                                        <th class="py-2 text-center">الإجمالي</th>
                                        <th class="py-2 text-center">الصراف</th>
                                        <th class="py-2 text-center">التاريخ</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @forelse($recentSales as $item)
                                    <tr style="border-bottom: 1px solid var(--border-color);">
                                        <td class="px-4 py-2">
                                            <span class="badge bg-secondary-subtle text-secondary px-2 py-1 rounded border border-secondary-subtle font-monospace">
                                                {{ $item->sale->invoice_number }}
                                            </span>
                                        </td>
                                        <td class="py-2 text-center fw-bold">{{ $item->quantity }}</td>
                                        <td class="py-2 text-center text-muted">{{ number_format($item->unit_price, 2) }} {{ $currency_symbol }}</td>
                                        <td class="py-2 text-center fw-bold text-success">{{ number_format($item->total, 2) }} {{ $currency_symbol }}</td>
                                        <td class="py-2 text-center text-muted small">
                                            @if($item->sale->cashier)
                                            <a href="{{ route('admin.cashiers.show', $item->sale->cashier) }}" class="text-decoration-none text-main">{{ $item->sale->cashier->name }}</a>
                                            @else
                                            -
                                            @endif
                                        </td>
                                        <td class="py-2 text-center text-muted small">{{ $item->created_at->format('Y-m-d H:i') }}</td>
                                    </tr>
                                    @empty
                                    <tr>
                                        <td colspan="6" class="text-center py-4 text-muted small">
                                            لم يتم بيع هذا المنتج في أي فاتورة بعد.
                                        </td>
                                    </tr>
                                    @endforelse
                                </tbody>
                            </table>
                        </div>

                        <!-- Pagination -->
                        @if($recentSales->hasPages())
                        <div class="px-4 pt-3">
                            {{ $recentSales->links() }}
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
            const productName = $(this).find('.btn-delete-product').data('product-name');

            if (confirm(`هل أنت متأكد من رغبتك في حذف المنتج "${productName}"؟ لا يمكن التراجع عن هذه العملية.`)) {
                form.submit();
            }
        });
    });
</script>
@endsection
@extends('layouts.admin.app')

@section('title', 'تفاصيل التصنيف | نظام كاشير الذكي')

@section('content')
<div class="row">
    <div class="col-12">

        <!-- Page Header -->
        <div class="page-header d-flex flex-column flex-sm-row justify-content-between align-items-start align-items-sm-center gap-3 mt-2 mb-4">
            <div>
                <h1>تفاصيل التصنيف</h1>
                <p class="text-muted">عرض البيانات العامة للتصنيف ومتابعة المنتجات التابعة له.</p>
            </div>
            <div class="d-flex flex-wrap align-items-center gap-2">
                <!-- Back -->
                <a href="{{ route('admin.categories.index') }}" class="btn btn-outline-secondary rounded-pill px-3 py-2" title="العودة للقائمة">
                    <i class="fa-solid fa-arrow-right"></i> <span class="d-none d-sm-inline ms-1">العودة للقائمة</span>
                </a>
                <!-- Edit -->
                <a href="{{ route('admin.categories.edit', $category) }}" class="btn btn-outline-primary rounded-pill px-3 py-2 border-0" style="background-color: rgba(79, 70, 229, 0.08); color: var(--primary-color);" title="تعديل البيانات">
                    <i class="fa-solid fa-pen-to-square"></i> <span class="d-none d-sm-inline ms-1">تعديل البيانات</span>
                </a>
                <!-- Delete -->
                <form action="{{ route('admin.categories.destroy', $category) }}" method="POST" class="d-inline delete-form">
                    @csrf
                    @method('DELETE')
                    <button type="submit" class="btn btn-outline-danger rounded-pill px-3 py-2 border-0 btn-delete-category" style="background-color: rgba(239, 68, 68, 0.08); color: #ef4444;" data-category-name="{{ $category->name }}" title="حذف التصنيف">
                        <i class="fa-solid fa-trash-can"></i> <span class="d-none d-sm-inline ms-1">حذف التصنيف</span>
                    </button>
                </form>
            </div>
        </div>

        <!-- Summary Stats Cards -->
        <div class="row g-4 mb-4">
            <!-- Products Count Stat -->
            <div class="col-12 col-sm-6">
                <div class="card border-0 shadow-sm">
                    <div class="card-body p-4 d-flex align-items-center justify-content-between">
                        <div>
                            <h6 class="text-muted mb-1 small">إجمالي المنتجات المضافة</h6>
                            <h3 class="fw-bold mb-0 text-main">{{ $category->products_count }}</h3>
                        </div>
                        <div class="rounded-circle d-flex align-items-center justify-content-center" style="width: 48px; height: 48px; background-color: rgba(16, 185, 129, 0.1); color: #10b981;">
                            <i class="fa-solid fa-box fs-4"></i>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Created At Stat -->
            <div class="col-12 col-sm-6">
                <div class="card border-0 shadow-sm">
                    <div class="card-body p-4 d-flex align-items-center justify-content-between">
                        <div>
                            <h6 class="text-muted mb-1 small">تاريخ إنشاء التصنيف</h6>
                            <h3 class="fw-bold mb-0 text-main">{{ $category->created_at->format('Y-m-d') }}</h3>
                        </div>
                        <div class="rounded-circle d-flex align-items-center justify-content-center" style="width: 48px; height: 48px; background-color: rgba(79, 70, 229, 0.1); color: var(--primary-color);">
                            <i class="fa-solid fa-calendar-day fs-4"></i>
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
                        <h5 class="fw-bold mb-0 text-main">البطاقة التعريفية للتصنيف</h5>
                    </div>
                    <div class="card-body p-4">
                        <div class="d-flex flex-column gap-3">
                            <div>
                                <span class="text-muted small">اسم التصنيف</span>
                                <div class="fw-bold fs-5 text-main">{{ $category->name }}</div>
                            </div>
                            <div>
                                <span class="text-muted small">كود اللون المخصص</span>
                                <div class="text-main fw-medium d-flex align-items-center gap-2 mt-1">
                                    <span class="d-inline-block rounded-circle" style="width: 16px; height: 16px; background-color: {{ $category->color_code ?? '#4f46e5' }}; border: 1px solid var(--border-color);"></span>
                                    <span>{{ $category->color_code ?? 'لون افتراضي (#4f46e5)' }}</span>
                                </div>
                            </div>
                            <div>
                                <span class="text-muted small">الوصف</span>
                                <div class="text-main fw-medium mt-1" style="white-space: pre-line; line-height: 1.6;">
                                    {{ $category->description ?? 'لا يوجد وصف متاح لهذا القسم.' }}
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Products List (Left Side) -->
            <div class="col-12 col-lg-8">
                <div class="card border-0 shadow-sm h-100">
                    <div class="card-header bg-transparent border-0 pt-4 px-4 pb-0 d-flex justify-content-between align-items-center">
                        <h5 class="fw-bold mb-0 text-main">المنتجات التابعة لهذا التصنيف</h5>
                    </div>
                    <div class="card-body p-4">
                        <div class="table-responsive">
                            <table class="table align-middle table-hover mb-0">
                                <thead class="table-light">
                                    <tr>
                                        <th class="border-0">المنتج</th>
                                        <th class="border-0">رمز SKU</th>
                                        <th class="border-0 text-center">سعر التكلفة</th>
                                        <th class="border-0 text-center">سعر البيع</th>
                                        <th class="border-0 text-center">المخزون الحالي</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @forelse($products as $product)
                                    <tr>
                                        <td>
                                            <div class="d-flex align-items-center gap-2">
                                                <div class="product-icon-wrapper rounded d-flex align-items-center justify-content-center bg-light" style="width: 40px; height: 40px; border: 1px solid var(--border-color);">
                                                    @if($product->image_path)
                                                    <img src="{{ asset('storage/' . $product->image_path) }}" alt="{{ $product->name }}" class="img-fluid rounded" style="max-height: 100%;">
                                                    @else
                                                    <i class="fa-solid fa-box text-muted"></i>
                                                    @endif
                                                </div>
                                                <span class="fw-bold text-main">{{ $product->name }}</span>
                                            </div>
                                        </td>
                                        <td>
                                            <code class="text-secondary small">{{ $product->sku ?? '-' }}</code>
                                        </td>
                                        <td class="text-center text-muted small">
                                            {{ number_format($product->cost_price, 2) }} {{ $currency_symbol }}
                                        </td>
                                        <td class="text-center fw-semibold text-main">
                                            {{ number_format($product->selling_price, 2) }} {{ $currency_symbol }}
                                        </td>
                                        <td class="text-center">
                                            <span class="badge rounded-pill {{ $product->totalStock() > 10 ? 'bg-success-subtle text-success border border-success-subtle' : 'bg-danger-subtle text-danger border border-danger-subtle' }} px-3 py-1" style="font-size: 0.8rem;">
                                                {{ $product->totalStock() }} وحدة
                                            </span>
                                        </td>
                                    </tr>
                                    @empty
                                    <tr>
                                        <td colspan="5" class="text-center py-5 text-muted">
                                            <div class="mb-2">
                                                <i class="fa-solid fa-box-open fs-2 opacity-50"></i>
                                            </div>
                                            لا توجد منتجات مرتبطة بهذا القسم حالياً.
                                        </td>
                                    </tr>
                                    @endforelse
                                </tbody>
                            </table>
                        </div>

                        <!-- Pagination -->
                        @if($products->hasPages())
                        <div class="d-flex justify-content-center justify-content-sm-between align-items-center flex-column flex-sm-row gap-3 mt-4">
                            <div class="text-muted small">
                                عرض {{ $products->firstItem() }} إلى {{ $products->lastItem() }} من أصل {{ $products->total() }} منتج
                            </div>
                            <div>
                                {{ $products->links() }}
                            </div>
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
            const categoryName = $(this).find('.btn-delete-category').data('category-name');

            if (confirm(`هل أنت متأكد من رغبتك في حذف التصنيف "${categoryName}"؟ لا يمكن التراجع عن هذه العملية.`)) {
                form.submit();
            }
        });
    });
</script>
@endsection

@section('styles')
<style>
    .text-main {
        color: var(--text-main) !important;
    }

    .product-icon-wrapper i {
        font-size: 1.2rem;
    }
</style>
@endsection
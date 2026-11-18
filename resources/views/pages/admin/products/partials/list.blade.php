<!-- Cards Grid -->
<div class="row g-4">
    @forelse($products as $product)
    <div class="col-12 col-md-6 col-lg-4">
        <div class="card border-0 shadow-sm h-100 position-relative overflow-hidden card-product transition-all" style="--status-color: {{ $product->status ? 'var(--primary-color)' : '#ef4444' }};">
            <!-- Card Top Decorator -->
            <div class="card-status-bar" style="background-color: var(--status-color);"></div>

            <div class="card-body p-4 d-flex flex-column justify-content-between">
                <div>
                    <!-- Header Info -->
                    <div class="d-flex justify-content-between align-items-start mb-3 gap-2">
                        <div class="d-flex align-items-center gap-3">
                            <div class="product-img-container">
                                @if($product->image_path)
                                <img src="{{ asset($product->image_path) }}" alt="{{ $product->name }}">
                                @else
                                <i class="fa-solid fa-box fs-4"></i>
                                @endif
                            </div>
                            <div>
                                <h5 class="fw-bold mb-1 text-truncate text-main" style="max-width: 160px;" title="{{ $product->name }}">{{ $product->name }}</h5>
                                <span class="product-sku-badge">
                                    SKU: {{ $product->sku }}
                                </span>
                            </div>
                        </div>

                        <!-- Dropdown actions -->
                        <div class="dropdown">
                            <button class="btn btn-action-trigger d-flex align-items-center justify-content-center" type="button" data-bs-toggle="dropdown" aria-expanded="false" title="خيارات المنتج">
                                <i class="fa-solid fa-ellipsis-vertical text-muted"></i>
                            </button>
                            <ul class="dropdown-menu dropdown-menu-end border-0 shadow-lg p-2 rounded-3" style="min-width: 160px; background-color: var(--card-bg);">
                                <li>
                                    <a class="dropdown-item d-flex align-items-center gap-2 py-2 text-main rounded-2" href="{{ route('admin.products.edit', $product) }}">
                                        <i class="fa-solid fa-pen-to-square text-muted fs-6"></i> <span>تعديل البيانات</span>
                                    </a>
                                </li>
                                <li>
                                    <hr class="dropdown-divider my-1 opacity-25">
                                </li>
                                <li>
                                    <form action="{{ route('admin.products.destroy', $product) }}" method="POST" class="delete-form m-0">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="dropdown-item text-danger d-flex align-items-center gap-2 py-2 rounded-2 btn-delete-product w-100 border-0 bg-transparent text-start" data-product-name="{{ $product->name }}">
                                            <i class="fa-solid fa-trash-can fs-6"></i> <span>حذف المنتج</span>
                                        </button>
                                    </form>
                                </li>
                            </ul>
                        </div>
                    </div>

                    <hr class="my-3 opacity-25">

                    <!-- Stats Metrics Grid -->
                    <div class="row g-2 mb-3">
                        <div class="col-6">
                            <div class="metric-card">
                                <div class="metric-icon" style="background-color: rgba(16, 185, 129, 0.08); color: #10b981;">
                                    <i class="fa-solid fa-tag"></i>
                                </div>
                                <div class="metric-info">
                                    <span class="metric-val" style="font-size: 0.95rem;">{{ number_format($product->selling_price, 2) }}</span>
                                    <span class="metric-lbl">سعر البيع ({{ $currency_symbol }})</span>
                                </div>
                            </div>
                        </div>
                        <div class="col-6">
                            <div class="metric-card">
                                <div class="metric-icon" style="background-color: rgba(14, 165, 233, 0.08); color: var(--secondary-color);">
                                    <i class="fa-solid fa-cubes"></i>
                                </div>
                                <div class="metric-info">
                                    <span class="metric-val">{{ $product->totalStock() }}</span>
                                    <span class="metric-lbl">إجمالي المخزون</span>
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- Product Details -->
                    <div class="d-flex flex-column gap-2 mb-4">
                        <div class="detail-item d-flex align-items-center gap-3 text-muted small">
                            <div class="detail-icon">
                                <i class="fa-solid fa-money-bill-wave"></i>
                            </div>
                            <span class="text-main fw-medium">التكلفة: {{ number_format($product->cost_price, 2) }} {{ $currency_symbol }}</span>
                        </div>
                        <div class="detail-item d-flex align-items-center gap-3 text-muted small">
                            <div class="detail-icon">
                                <i class="fa-solid fa-barcode"></i>
                            </div>
                            <span class="text-main fw-medium text-truncate" title="{{ $product->barcode ?? '-' }}">الباركود: {{ $product->barcode ?? '-' }}</span>
                        </div>
                        <div class="detail-item d-flex align-items-center gap-3 text-muted small">
                            <div class="detail-icon">
                                <i class="fa-solid fa-tags"></i>
                            </div>
                            @if($product->category)
                            <a href="{{ route('admin.categories.show', $product->category) }}" class="text-decoration-none text-main fw-medium text-truncate" title="{{ $product->category->name }}">{{ $product->category->name }}</a>
                            @else
                            <span class="text-muted opacity-50">بدون قسم</span>
                            @endif
                        </div>
                    </div>
                </div>

                <!-- Footer Actions and Status -->
                <div class="d-flex align-items-center justify-content-between pt-2 border-top border-light-subtle">
                    <!-- Status Pill Toggle Form -->
                    <form action="{{ route('admin.products.toggle-status', $product) }}" method="POST" class="d-inline m-0">
                        @csrf
                        @method('PATCH')
                        <button type="submit" class="btn p-0 border-0 bg-transparent" title="اضغط لتغيير الحالة">
                            @if($product->status)
                            <span class="status-pill active">
                                <span class="pulse-dot"></span>
                                <span>نشط</span>
                            </span>
                            @else
                            <span class="status-pill inactive">
                                <span class="pulse-dot inactive"></span>
                                <span>غير نشط</span>
                            </span>
                            @endif
                        </button>
                    </form>

                    <!-- Main Link -->
                    <a href="{{ route('admin.products.show', $product) }}" class="btn-manage-link">
                        <span>عرض التفاصيل</span>
                        <i class="fa-solid fa-arrow-left transition-all"></i>
                    </a>
                </div>
            </div>
        </div>
    </div>
    @empty
    <div class="col-12 text-center py-5 text-muted">
        <div class="mb-3">
            <i class="fa-solid fa-box-open fs-1 text-muted opacity-50"></i>
        </div>
        <span class="fs-5">لم يتم العثور على أي منتجات.</span>
    </div>
    @endforelse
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

<!-- Cards Grid -->
<div class="row g-4">
    @forelse($categories as $category)
    <div class="col-12 col-md-6 col-lg-4">
        <div class="card border-0 shadow-sm h-100 position-relative overflow-hidden card-category transition-all" style="--status-color: {{ $category->color_code ?? '#4f46e5' }};">
            <!-- Card Top Decorator -->
            <div class="card-status-bar" style="background-color: var(--status-color);"></div>

            <div class="card-body p-4 d-flex flex-column justify-content-between">
                <div>
                    <!-- Header Info -->
                    <div class="d-flex justify-content-between align-items-start mb-3 gap-2">
                        <div class="d-flex align-items-center gap-3">
                            <div class="category-icon-container">
                                <i class="fa-solid fa-tags fs-5"></i>
                            </div>
                            <div>
                                <h5 class="fw-bold mb-1 text-truncate text-main" style="max-width: 160px;" title="{{ $category->name }}">{{ $category->name }}</h5>
                                <span class="category-code-badge">
                                    #تصنيف
                                </span>
                            </div>
                        </div>

                        <!-- Dropdown actions -->
                        <div class="dropdown">
                            <button class="btn btn-action-trigger d-flex align-items-center justify-content-center" type="button" data-bs-toggle="dropdown" aria-expanded="false" title="خيارات التصنيف">
                                <i class="fa-solid fa-ellipsis-vertical text-muted"></i>
                            </button>
                            <ul class="dropdown-menu dropdown-menu-end border-0 shadow-lg p-2 rounded-3" style="min-width: 160px; background-color: var(--card-bg);">
                                <li>
                                    <a class="dropdown-item d-flex align-items-center gap-2 py-2 text-main rounded-2" href="{{ route('admin.categories.edit', $category) }}">
                                        <i class="fa-solid fa-pen-to-square text-muted fs-6"></i> <span>تعديل البيانات</span>
                                    </a>
                                </li>
                                <li>
                                    <hr class="dropdown-divider my-1 opacity-25">
                                </li>
                                <li>
                                    <form action="{{ route('admin.categories.destroy', $category) }}" method="POST" class="delete-form m-0">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="dropdown-item text-danger d-flex align-items-center gap-2 py-2 rounded-2 btn-delete-category w-100 border-0 bg-transparent text-start" data-category-name="{{ $category->name }}">
                                            <i class="fa-solid fa-trash-can fs-6"></i> <span>حذف التصنيف</span>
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
                                <div class="metric-icon" style="background-color: rgba(14, 165, 233, 0.08); color: var(--secondary-color);">
                                    <i class="fa-solid fa-box"></i>
                                </div>
                                <div class="metric-info">
                                    <span class="metric-val">{{ $category->products_count }}</span>
                                    <span class="metric-lbl">المنتجات</span>
                                </div>
                            </div>
                        </div>
                        <div class="col-6">
                            <div class="metric-card">
                                <div class="metric-icon" style="background-color: rgba(16, 185, 129, 0.08); color: #10b981;">
                                    <i class="fa-solid fa-palette"></i>
                                </div>
                                <div class="metric-info">
                                    <span class="metric-val text-truncate" style="max-width: 80px; font-size: 0.9rem;" title="{{ $category->color_code ?? 'افتراضي' }}">{{ $category->color_code ?? 'افتراضي' }}</span>
                                    <span class="metric-lbl">كود اللون</span>
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- Category Details -->
                    <div class="d-flex flex-column gap-2 mb-4">
                        <div class="detail-item d-flex align-items-start gap-3 text-muted small">
                            <div class="detail-icon mt-1">
                                <i class="fa-solid fa-circle-info"></i>
                            </div>
                            <span class="text-main fw-medium text-wrap" style="max-height: 48px; overflow: hidden; text-overflow: ellipsis; display: -webkit-box; -webkit-line-clamp: 2; -webkit-box-orient: vertical;">
                                {{ $category->description ?? 'لا يوجد وصف متاح لهذا القسم.' }}
                            </span>
                        </div>
                    </div>
                </div>

                <!-- Footer Actions -->
                <div class="d-flex align-items-center justify-content-between pt-2 border-top border-light-subtle">
                    <!-- Color dot preview -->
                    <span class="d-inline-flex align-items-center gap-2 small fw-semibold py-1 px-2 rounded" style="background-color: rgba(100, 116, 139, 0.05); color: var(--text-main);">
                        <span class="d-inline-block rounded-circle" style="width: 12px; height: 12px; background-color: {{ $category->color_code ?? '#4f46e5' }};"></span>
                        <span>{{ $category->color_code ? 'مخصص' : 'افتراضي' }}</span>
                    </span>

                    <!-- Main Link -->
                    <a href="{{ route('admin.categories.show', $category) }}" class="btn-manage-link">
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
            <i class="fa-solid fa-tags fs-1 text-muted opacity-50"></i>
        </div>
        <span class="fs-5">لم يتم العثور على أي تصنيفات.</span>
    </div>
    @endforelse
</div>

<!-- Pagination -->
@if($categories->hasPages())
<div class="d-flex justify-content-center justify-content-sm-between align-items-center flex-column flex-sm-row gap-3 mt-4">
    <div class="text-muted small">
        عرض {{ $categories->firstItem() }} إلى {{ $categories->lastItem() }} من أصل {{ $categories->total() }} تصنيف
    </div>
    <div>
        {{ $categories->links() }}
    </div>
</div>
@endif

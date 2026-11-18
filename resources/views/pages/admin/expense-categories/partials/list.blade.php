<!-- Cards Grid -->
<div class="row g-4">
    @forelse($categories as $category)
    <div class="col-12 col-md-6 col-lg-4">
        <div class="card border-0 shadow-sm h-100 position-relative overflow-hidden card-branch transition-all" style="--status-color: #f59e0b;">
            <!-- Card Top Decorator -->
            <div class="card-status-bar" style="background-color: var(--status-color);"></div>

            <div class="card-body p-4 d-flex flex-column justify-content-between">
                <div>
                    <!-- Header Info -->
                    <div class="d-flex justify-content-between align-items-start mb-3 gap-2">
                        <div class="d-flex align-items-center gap-3">
                            <div class="branch-icon-container" style="background-color: rgba(245, 158, 11, 0.08); color: #f59e0b;">
                                <i class="fa-solid fa-list-alt fs-5"></i>
                            </div>
                            <div>
                                <h5 class="fw-bold mb-1 text-truncate text-main" style="max-width: 160px;" title="{{ $category->name }}">{{ $category->name }}</h5>
                                <span class="branch-code-badge">
                                    {{ $category->expenses_count }} مصاريف مسجلة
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
                                    <a class="dropdown-item d-flex align-items-center gap-2 py-2 text-main rounded-2" href="{{ route('admin.expense-categories.edit', $category) }}">
                                        <i class="fa-solid fa-pen-to-square text-muted fs-6"></i> <span>تعديل البيانات</span>
                                    </a>
                                </li>
                                <li>
                                    <hr class="dropdown-divider my-1 opacity-25">
                                </li>
                                <li>
                                    <form action="{{ route('admin.expense-categories.destroy', $category) }}" method="POST" class="delete-form m-0">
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

                    <!-- Description Detail -->
                    <div class="d-flex flex-column gap-2 mb-4">
                        <div class="detail-item d-flex align-items-start gap-3 text-muted small">
                            <div class="detail-icon mt-0.5">
                                <i class="fa-solid fa-circle-info"></i>
                            </div>
                            <span class="text-truncate-2 text-main" style="min-height: 38px;" title="{{ $category->description ?? '-' }}">{{ $category->description ?? 'لا يوجد وصف مضاف لهذا التصنيف.' }}</span>
                        </div>
                    </div>
                </div>

                <!-- Footer Stats -->
                <div class="d-flex align-items-center justify-content-between pt-2 border-top border-light-subtle">
                    <span class="text-muted small">تاريخ الإضافة</span>
                    <span class="text-main fw-medium small">{{ $category->created_at->format('Y-m-d') }}</span>
                </div>
            </div>
        </div>
    </div>
    @empty
    <div class="col-12 text-center py-5 text-muted">
        <div class="mb-3">
            <i class="fa-solid fa-list-check fs-1 text-muted opacity-50"></i>
        </div>
        <span class="fs-5">لم يتم العثور على أي تصنيفات مصاريف.</span>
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

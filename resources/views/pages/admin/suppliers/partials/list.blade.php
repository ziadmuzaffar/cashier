<!-- Cards Grid -->
<div class="row g-4">
    @forelse($suppliers as $supplier)
    <div class="col-12 col-md-6 col-lg-4">
        <div class="card border-0 shadow-sm h-100 position-relative overflow-hidden card-branch transition-all" style="--status-color: var(--primary-color);">
            <!-- Card Top Decorator -->
            <div class="card-status-bar" style="background-color: var(--status-color);"></div>

            <div class="card-body p-4 d-flex flex-column justify-content-between">
                <div>
                    <!-- Header Info -->
                    <div class="d-flex justify-content-between align-items-start mb-3 gap-2">
                        <div class="d-flex align-items-center gap-3">
                            <div class="branch-icon-container" style="background-color: rgba(79, 70, 229, 0.08); color: var(--primary-color);">
                                <i class="fa-solid fa-truck fs-5"></i>
                            </div>
                            <div>
                                <h5 class="fw-bold mb-1 text-truncate text-main" style="max-width: 160px;" title="{{ $supplier->name }}">{{ $supplier->name }}</h5>
                                <span class="branch-code-badge">
                                    {{ $supplier->company_name ?? 'بدون شركة' }}
                                </span>
                            </div>
                        </div>

                        <!-- Dropdown actions -->
                        <div class="dropdown">
                            <button class="btn btn-action-trigger d-flex align-items-center justify-content-center" type="button" data-bs-toggle="dropdown" aria-expanded="false" title="خيارات المورد">
                                <i class="fa-solid fa-ellipsis-vertical text-muted"></i>
                            </button>
                            <ul class="dropdown-menu dropdown-menu-end border-0 shadow-lg p-2 rounded-3" style="min-width: 160px; background-color: var(--card-bg);">
                                <li>
                                    <a class="dropdown-item d-flex align-items-center gap-2 py-2 text-main rounded-2" href="{{ route('admin.suppliers.edit', $supplier) }}">
                                        <i class="fa-solid fa-pen-to-square text-muted fs-6"></i> <span>تعديل البيانات</span>
                                    </a>
                                </li>
                                <li>
                                    <a class="dropdown-item d-flex align-items-center gap-2 py-2 text-main rounded-2" href="{{ route('admin.suppliers.statement', $supplier) }}">
                                        <i class="fa-solid fa-file-invoice text-muted fs-6"></i> <span>كشف الحساب</span>
                                    </a>
                                </li>
                                <li>
                                    <hr class="dropdown-divider my-1 opacity-25">
                                </li>
                                <li>
                                    <form action="{{ route('admin.suppliers.destroy', $supplier) }}" method="POST" class="delete-form m-0">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="dropdown-item text-danger d-flex align-items-center gap-2 py-2 rounded-2 btn-delete-supplier w-100 border-0 bg-transparent text-start" data-supplier-name="{{ $supplier->name }}">
                                            <i class="fa-solid fa-trash-can fs-6"></i> <span>حذف المورد</span>
                                        </button>
                                    </form>
                                </li>
                            </ul>
                        </div>
                    </div>

                    <hr class="my-3 opacity-25">

                    <!-- Stats Metrics Grid -->
                    <div class="row g-2 mb-3">
                        <div class="col-12">
                            <div class="metric-card d-flex align-items-center gap-3 p-2 rounded-2" style="background-color: var(--bg-light); border: 1px solid var(--border-color);">
                                <div class="metric-icon d-flex align-items-center justify-content-center rounded-circle" style="width: 36px; height: 36px; background-color: rgba(14, 165, 233, 0.08); color: var(--secondary-color);">
                                    <i class="fa-solid fa-shopping-cart"></i>
                                </div>
                                <div class="metric-info">
                                    <span class="metric-val fw-bold text-main" style="font-size: 1rem;">{{ $supplier->purchases_count }}</span>
                                    <span class="metric-lbl text-muted small d-block">إجمالي المشتريات</span>
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- Contact Details -->
                    <div class="d-flex flex-column gap-2 mb-4">
                        <div class="detail-item d-flex align-items-center gap-3 text-muted small">
                            <div class="detail-icon">
                                <i class="fa-solid fa-phone"></i>
                            </div>
                            @if($supplier->phone)
                            <a href="tel:{{ $supplier->phone }}" class="text-decoration-none text-main fw-medium text-truncate">{{ $supplier->phone }}</a>
                            @else
                            <span class="text-muted opacity-50">-</span>
                            @endif
                        </div>
                        <div class="detail-item d-flex align-items-center gap-3 text-muted small">
                            <div class="detail-icon">
                                <i class="fa-solid fa-envelope"></i>
                            </div>
                            @if($supplier->email)
                            <span class="text-main text-truncate">{{ $supplier->email }}</span>
                            @else
                            <span class="text-muted opacity-50">-</span>
                            @endif
                        </div>
                        <div class="detail-item d-flex align-items-start gap-3 text-muted small">
                            <div class="detail-icon mt-0.5">
                                <i class="fa-solid fa-location-dot"></i>
                            </div>
                            <span class="text-truncate-2 text-main" title="{{ $supplier->address ?? '-' }}">{{ $supplier->address ?? '-' }}</span>
                        </div>
                    </div>
                </div>

                <!-- Footer Actions -->
                <div class="d-flex align-items-center justify-content-end pt-2 border-top border-light-subtle">
                    <a href="{{ route('admin.suppliers.show', $supplier) }}" class="btn-manage-link">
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
            <i class="fa-solid fa-truck-slash fs-1 text-muted opacity-50"></i>
        </div>
        <span class="fs-5">لم يتم العثور على أي موردين.</span>
    </div>
    @endforelse
</div>

<!-- Pagination -->
@if($suppliers->hasPages())
<div class="d-flex justify-content-center justify-content-sm-between align-items-center flex-column flex-sm-row gap-3 mt-4">
    <div class="text-muted small">
        عرض {{ $suppliers->firstItem() }} إلى {{ $suppliers->lastItem() }} من أصل {{ $suppliers->total() }} مورد
    </div>
    <div>
        {{ $suppliers->links() }}
    </div>
</div>
@endif

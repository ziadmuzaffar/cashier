<!-- Cards Grid -->
<div class="row g-4">
    @forelse($warehouses as $warehouse)
    <div class="col-12 col-md-6 col-lg-4">
        <div class="card border-0 shadow-sm h-100 position-relative overflow-hidden card-warehouse transition-all" style="--status-color: {{ $warehouse->status ? 'var(--primary-color)' : '#ef4444' }};">
            <!-- Card Top Decorator -->
            <div class="card-status-bar" style="background-color: var(--status-color);"></div>

            <div class="card-body p-4 d-flex flex-column justify-content-between">
                <div>
                    <!-- Header Info -->
                    <div class="d-flex justify-content-between align-items-start mb-3 gap-2">
                        <div class="d-flex align-items-center gap-3">
                            <div class="warehouse-icon-container">
                                <i class="fa-solid fa-warehouse fs-5"></i>
                            </div>
                            <div>
                                <h5 class="fw-bold mb-1 text-truncate text-main" style="max-width: 160px;" title="{{ $warehouse->name }}">{{ $warehouse->name }}</h5>
                                <span class="warehouse-code-badge">
                                    #{{ $warehouse->code ?? 'بدون كود' }}
                                </span>
                            </div>
                        </div>

                        <!-- Dropdown actions -->
                        <div class="dropdown">
                            <button class="btn btn-action-trigger d-flex align-items-center justify-content-center" type="button" data-bs-toggle="dropdown" aria-expanded="false" title="خيارات المستودع">
                                <i class="fa-solid fa-ellipsis-vertical text-muted"></i>
                            </button>
                            <ul class="dropdown-menu dropdown-menu-end border-0 shadow-lg p-2 rounded-3" style="min-width: 160px; background-color: var(--card-bg);">
                                <li>
                                    <a class="dropdown-item d-flex align-items-center gap-2 py-2 text-main rounded-2" href="{{ route('admin.warehouses.edit', $warehouse) }}">
                                        <i class="fa-solid fa-pen-to-square text-muted fs-6"></i> <span>تعديل البيانات</span>
                                    </a>
                                </li>
                                <li>
                                    <hr class="dropdown-divider my-1 opacity-25">
                                </li>
                                <li>
                                    <form action="{{ route('admin.warehouses.destroy', $warehouse) }}" method="POST" class="delete-form m-0">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="dropdown-item text-danger d-flex align-items-center gap-2 py-2 rounded-2 btn-delete-warehouse w-100 border-0 bg-transparent text-start" data-warehouse-name="{{ $warehouse->name }}">
                                            <i class="fa-solid fa-trash-can fs-6"></i> <span>حذف المستودع</span>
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
                                    <span class="metric-val">{{ $warehouse->stocks_count }}</span>
                                    <span class="metric-lbl">المواد المخزنة</span>
                                </div>
                            </div>
                        </div>
                        <div class="col-6">
                            <div class="metric-card">
                                <div class="metric-icon" style="background-color: rgba(16, 185, 129, 0.08); color: #10b981;">
                                    <i class="fa-solid fa-receipt"></i>
                                </div>
                                <div class="metric-info">
                                    <span class="metric-val">{{ $warehouse->sales_count }}</span>
                                    <span class="metric-lbl">المبيعات</span>
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- Warehouse Branch/Address Details -->
                    <div class="d-flex flex-column gap-2 mb-4">
                        <div class="detail-item d-flex align-items-center gap-3 text-muted small">
                            <div class="detail-icon">
                                <i class="fa-solid fa-store"></i>
                            </div>
                            @if($warehouse->branch)
                            <a href="{{ route('admin.branches.show', $warehouse->branch) }}" class="text-decoration-none text-main fw-medium text-truncate" title="{{ $warehouse->branch->name }}">{{ $warehouse->branch->name }}</a>
                            @else
                            <span class="text-muted opacity-50">بدون فرع</span>
                            @endif
                        </div>
                        <div class="detail-item d-flex align-items-start gap-3 text-muted small">
                            <div class="detail-icon mt-0.5">
                                <i class="fa-solid fa-location-dot"></i>
                            </div>
                            <span class="text-truncate-2 text-main" title="{{ $warehouse->address ?? '-' }}">{{ $warehouse->address ?? '-' }}</span>
                        </div>
                    </div>
                </div>

                <!-- Footer Actions and Status -->
                <div class="d-flex align-items-center justify-content-between pt-2 border-top border-light-subtle">
                    <!-- Status Pill Toggle Form -->
                    <form action="{{ route('admin.warehouses.toggle-status', $warehouse) }}" method="POST" class="d-inline m-0">
                        @csrf
                        @method('PATCH')
                        <button type="submit" class="btn p-0 border-0 bg-transparent" title="اضغط لتغيير الحالة">
                            @if($warehouse->status)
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
                    <a href="{{ route('admin.warehouses.show', $warehouse) }}" class="btn-manage-link">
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
            <i class="fa-solid fa-warehouse fs-1 text-muted opacity-50"></i>
        </div>
        <span class="fs-5">لم يتم العثور على أي مستودعات.</span>
    </div>
    @endforelse
</div>

<!-- Pagination -->
@if($warehouses->hasPages())
<div class="d-flex justify-content-center justify-content-sm-between align-items-center flex-column flex-sm-row gap-3 mt-4">
    <div class="text-muted small">
        عرض {{ $warehouses->firstItem() }} إلى {{ $warehouses->lastItem() }} من أصل {{ $warehouses->total() }} مستودع
    </div>
    <div>
        {{ $warehouses->links() }}
    </div>
</div>
@endif

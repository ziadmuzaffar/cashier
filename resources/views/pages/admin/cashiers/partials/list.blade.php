<!-- Cards Grid -->
<div class="row g-4">
    @forelse($cashiers as $cashier)
    <div class="col-12 col-md-6 col-lg-4">
        <div class="card border-0 shadow-sm h-100 position-relative overflow-hidden card-cashier transition-all" style="--status-color: {{ $cashier->status ? 'var(--primary-color)' : '#ef4444' }};">
            <!-- Card Top Decorator -->
            <div class="card-status-bar" style="background-color: var(--status-color);"></div>

            <div class="card-body p-4 d-flex flex-column justify-content-between">
                <div>
                    <!-- Header Info -->
                    <div class="d-flex justify-content-between align-items-start mb-3 gap-2">
                        <div class="d-flex align-items-center gap-3">
                            <div class="cashier-icon-container">
                                <i class="fa-solid fa-user-tie fs-5"></i>
                            </div>
                            <div>
                                <h5 class="fw-bold mb-1 text-truncate text-main" style="max-width: 160px;" title="{{ $cashier->name }}">{{ $cashier->name }}</h5>
                                <span class="cashier-code-badge">
                                    #صراف
                                </span>
                            </div>
                        </div>

                        <!-- Dropdown actions -->
                        <div class="dropdown">
                            <button class="btn btn-action-trigger d-flex align-items-center justify-content-center" type="button" data-bs-toggle="dropdown" aria-expanded="false" title="خيارات الصراف">
                                <i class="fa-solid fa-ellipsis-vertical text-muted"></i>
                            </button>
                            <ul class="dropdown-menu dropdown-menu-end border-0 shadow-lg p-2 rounded-3" style="min-width: 160px; background-color: var(--card-bg);">
                                <li>
                                    <a class="dropdown-item d-flex align-items-center gap-2 py-2 text-main rounded-2" href="{{ route('admin.cashiers.edit', $cashier) }}">
                                        <i class="fa-solid fa-pen-to-square text-muted fs-6"></i> <span>تعديل البيانات</span>
                                    </a>
                                </li>
                                <li>
                                    <hr class="dropdown-divider my-1 opacity-25">
                                </li>
                                <li>
                                    <form action="{{ route('admin.cashiers.destroy', $cashier) }}" method="POST" class="delete-form m-0">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="dropdown-item text-danger d-flex align-items-center gap-2 py-2 rounded-2 btn-delete-cashier w-100 border-0 bg-transparent text-start" data-cashier-name="{{ $cashier->name }}">
                                            <i class="fa-solid fa-trash-can fs-6"></i> <span>حذف الصراف</span>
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
                                    <i class="fa-solid fa-receipt"></i>
                                </div>
                                <div class="metric-info">
                                    <span class="metric-val">{{ $cashier->sales_count }}</span>
                                    <span class="metric-lbl">المبيعات</span>
                                </div>
                            </div>
                        </div>
                        <div class="col-6">
                            <div class="metric-card">
                                <div class="metric-icon" style="background-color: rgba(16, 185, 129, 0.08); color: #10b981;">
                                    <i class="fa-solid fa-store"></i>
                                </div>
                                <div class="metric-info">
                                    <span class="metric-val">{{ $cashier->branch ? $cashier->branch->code : '-' }}</span>
                                    <span class="metric-lbl">كود الفرع</span>
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- Cashier Contact Details -->
                    <div class="d-flex flex-column gap-2 mb-4">
                        <div class="detail-item d-flex align-items-center gap-3 text-muted small">
                            <div class="detail-icon">
                                <i class="fa-solid fa-envelope"></i>
                            </div>
                            <span class="text-main fw-medium text-truncate" title="{{ $cashier->email }}">{{ $cashier->email }}</span>
                        </div>
                        <div class="detail-item d-flex align-items-center gap-3 text-muted small">
                            <div class="detail-icon">
                                <i class="fa-solid fa-phone"></i>
                            </div>
                            @if($cashier->phone)
                            <a href="tel:{{ $cashier->phone }}" class="text-decoration-none text-main fw-medium text-truncate">{{ $cashier->phone }}</a>
                            @else
                            <span class="text-muted opacity-50">-</span>
                            @endif
                        </div>
                        <div class="detail-item d-flex align-items-center gap-3 text-muted small">
                            <div class="detail-icon">
                                <i class="fa-solid fa-building"></i>
                            </div>
                            @if($cashier->branch)
                            <a href="{{ route('admin.branches.show', $cashier->branch) }}" class="text-decoration-none text-main fw-medium text-truncate" title="{{ $cashier->branch->name }}">{{ $cashier->branch->name }}</a>
                            @else
                            <span class="text-muted opacity-50">بدون فرع</span>
                            @endif
                        </div>
                    </div>
                </div>

                <!-- Footer Actions and Status -->
                <div class="d-flex align-items-center justify-content-between pt-2 border-top border-light-subtle">
                    <!-- Status Pill Toggle Form -->
                    <form action="{{ route('admin.cashiers.toggle-status', $cashier) }}" method="POST" class="d-inline m-0">
                        @csrf
                        @method('PATCH')
                        <button type="submit" class="btn p-0 border-0 bg-transparent" title="اضغط لتغيير الحالة">
                            @if($cashier->status)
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
                    <a href="{{ route('admin.cashiers.show', $cashier) }}" class="btn-manage-link">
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
            <i class="fa-solid fa-user-slash fs-1 text-muted opacity-50"></i>
        </div>
        <span class="fs-5">لم يتم العثور على أي صرافين.</span>
    </div>
    @endforelse
</div>

<!-- Pagination -->
@if($cashiers->hasPages())
<div class="d-flex justify-content-center justify-content-sm-between align-items-center flex-column flex-sm-row gap-3 mt-4">
    <div class="text-muted small">
        عرض {{ $cashiers->firstItem() }} إلى {{ $cashiers->lastItem() }} من أصل {{ $cashiers->total() }} صراف
    </div>
    <div>
        {{ $cashiers->links() }}
    </div>
</div>
@endif

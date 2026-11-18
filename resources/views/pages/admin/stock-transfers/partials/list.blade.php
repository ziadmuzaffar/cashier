<!-- Cards Grid -->
<div class="row g-4">
    @forelse($transfers as $transfer)
    <div class="col-12 col-md-6 col-lg-4">
        <div class="card border-0 shadow-sm h-100 position-relative overflow-hidden card-branch transition-all" style="--status-color: {{ $transfer->status === 'completed' ? '#10b981' : ($transfer->status === 'pending' ? '#f59e0b' : '#ef4444') }};">
            <!-- Card Top Decorator -->
            <div class="card-status-bar" style="background-color: var(--status-color);"></div>

            <div class="card-body p-4 d-flex flex-column justify-content-between">
                <div>
                    <!-- Header Info -->
                    <div class="d-flex justify-content-between align-items-start mb-3 gap-2">
                        <div class="d-flex align-items-center gap-3">
                            <div class="branch-icon-container" style="background-color: rgba(79, 70, 229, 0.08); color: var(--primary-color);">
                                <i class="fa-solid fa-exchange-alt fs-5"></i>
                            </div>
                            <div>
                                <h5 class="fw-bold mb-1 text-main">طلب تحويل #{{ $transfer->id }}</h5>
                                <span class="branch-code-badge bg-primary-subtle text-primary border border-primary-subtle">
                                    {{ $transfer->items_count }} منتجات مختلفة
                                </span>
                            </div>
                        </div>

                        <!-- Dropdown actions -->
                        <div class="dropdown">
                            <button class="btn btn-action-trigger d-flex align-items-center justify-content-center" type="button" data-bs-toggle="dropdown" aria-expanded="false" title="خيارات العملية">
                                <i class="fa-solid fa-ellipsis-vertical text-muted"></i>
                            </button>
                            <ul class="dropdown-menu dropdown-menu-end border-0 shadow-lg p-2 rounded-3" style="min-width: 160px; background-color: var(--card-bg);">
                                <li>
                                    <form action="{{ route('admin.stock-transfers.destroy', $transfer) }}" method="POST" class="delete-form m-0">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="dropdown-item text-danger d-flex align-items-center gap-2 py-2 rounded-2 btn-delete-transfer w-100 border-0 bg-transparent text-start">
                                            <i class="fa-solid fa-trash-can fs-6"></i> <span>حذف وإلغاء الطلب</span>
                                        </button>
                                    </form>
                                </li>
                            </ul>
                        </div>
                    </div>

                    <hr class="my-3 opacity-25">

                    <!-- Details -->
                    <div class="d-flex flex-column gap-2 mb-4">
                        <div class="detail-item d-flex align-items-center gap-3 text-muted small">
                            <div class="detail-icon">
                                <i class="fa-solid fa-arrow-right-from-bracket text-danger"></i>
                            </div>
                            <span class="text-main fw-medium text-truncate">من: {{ $transfer->fromWarehouse->name ?? '-' }}</span>
                        </div>
                        <div class="detail-item d-flex align-items-center gap-3 text-muted small">
                            <div class="detail-icon">
                                <i class="fa-solid fa-arrow-right-to-bracket text-success"></i>
                            </div>
                            <span class="text-main fw-medium text-truncate">إلى: {{ $transfer->toWarehouse->name ?? '-' }}</span>
                        </div>
                        <div class="detail-item d-flex align-items-center gap-3 text-muted small">
                            <div class="detail-icon">
                                <i class="fa-solid fa-calendar"></i>
                            </div>
                            <span class="text-main">{{ $transfer->transfer_date }}</span>
                        </div>
                        <div class="detail-item d-flex align-items-start gap-3 text-muted small">
                            <div class="detail-icon mt-0.5">
                                <i class="fa-solid fa-sticky-note"></i>
                            </div>
                            <span class="text-truncate-2 text-main" style="min-height: 38px;" title="{{ $transfer->notes ?? '-' }}">{{ $transfer->notes ?? '-' }}</span>
                        </div>
                    </div>
                </div>

                <!-- Footer Actions -->
                <div class="d-flex align-items-center justify-content-between pt-2 border-top border-light-subtle">
                    <span>
                        @if($transfer->status === 'completed')
                        <span class="badge bg-success text-white rounded-pill px-3 py-1">مكتمل</span>
                        @elseif($transfer->status === 'pending')
                        <span class="badge bg-warning text-white rounded-pill px-3 py-1">قيد الانتظار</span>
                        @else
                        <span class="badge bg-danger text-white rounded-pill px-3 py-1">ملغي</span>
                        @endif
                    </span>

                    <a href="{{ route('admin.stock-transfers.show', $transfer) }}" class="btn-manage-link">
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
            <i class="fa-solid fa-dolly fs-1 text-muted opacity-50"></i>
        </div>
        <span class="fs-5">لم يتم العثور على أي تحويلات مخزون.</span>
    </div>
    @endforelse
</div>

<!-- Pagination -->
@if($transfers->hasPages())
<div class="d-flex justify-content-center justify-content-sm-between align-items-center flex-column flex-sm-row gap-3 mt-4">
    <div class="text-muted small">
        عرض {{ $transfers->firstItem() }} إلى {{ $transfers->lastItem() }} من أصل {{ $transfers->total() }} تحويل
    </div>
    <div>
        {{ $transfers->links() }}
    </div>
</div>
@endif

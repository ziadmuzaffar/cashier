<!-- Cards Grid -->
<div class="row g-4">
    @forelse($returns as $return)
    <div class="col-12 col-md-6 col-lg-4">
        <div class="card border-0 shadow-sm h-100 position-relative overflow-hidden card-branch transition-all" style="--status-color: #ef4444;">
            <!-- Card Top Decorator -->
            <div class="card-status-bar" style="background-color: var(--status-color);"></div>

            <div class="card-body p-4 d-flex flex-column justify-content-between">
                <div>
                    <!-- Header Info -->
                    <div class="d-flex justify-content-between align-items-start mb-3 gap-2">
                        <div class="d-flex align-items-center gap-3">
                            <div class="branch-icon-container" style="background-color: rgba(239, 68, 68, 0.08); color: #ef4444;">
                                <i class="fa-solid fa-rotate-left fs-5"></i>
                            </div>
                            <div>
                                <h5 class="fw-bold mb-1 text-main">#{{ $return->return_number }}</h5>
                                <span class="branch-code-badge bg-danger-subtle text-danger border border-danger-subtle">
                                    الفاتورة الأصلية: #{{ $return->sale->invoice_number ?? '-' }}
                                </span>
                            </div>
                        </div>

                        <!-- Dropdown actions -->
                        <div class="dropdown">
                            <button class="btn btn-action-trigger d-flex align-items-center justify-content-center" type="button" data-bs-toggle="dropdown" aria-expanded="false" title="خيارات المرتجع">
                                <i class="fa-solid fa-ellipsis-vertical text-muted"></i>
                            </button>
                            <ul class="dropdown-menu dropdown-menu-end border-0 shadow-lg p-2 rounded-3" style="min-width: 160px; background-color: var(--card-bg);">
                                <li>
                                    <form action="{{ route('admin.sale-returns.destroy', $return) }}" method="POST" class="delete-form m-0">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="dropdown-item text-danger d-flex align-items-center gap-2 py-2 rounded-2 btn-delete-return w-100 border-0 bg-transparent text-start">
                                            <i class="fa-solid fa-trash-can fs-6"></i> <span>حذف المرتجع</span>
                                        </button>
                                    </form>
                                </li>
                            </ul>
                        </div>
                    </div>

                    <hr class="my-3 opacity-25">

                    <!-- Metrics -->
                    <div class="row g-2 mb-3">
                        <div class="col-12">
                            <div class="metric-card d-flex align-items-center gap-3 p-2 rounded-2" style="background-color: var(--bg-light); border: 1px solid var(--border-color);">
                                <div class="metric-info">
                                    <span class="metric-lbl text-muted small d-block">إجمالي المبلغ المسترجع</span>
                                    <span class="metric-val fw-bold text-danger" style="font-size: 1.15rem;">{{ number_format($return->total_refunded, 2) }} {{ $system_setting->currency }}</span>
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- Details -->
                    <div class="d-flex flex-column gap-2 mb-4">
                        <div class="detail-item d-flex align-items-center gap-3 text-muted small">
                            <div class="detail-icon">
                                <i class="fa-solid fa-user-tie"></i>
                            </div>
                            <span class="text-main fw-medium text-truncate">الصراف: {{ $return->cashier->name ?? '-' }}</span>
                        </div>
                        <div class="detail-item d-flex align-items-center gap-3 text-muted small">
                            <div class="detail-icon">
                                <i class="fa-solid fa-calendar"></i>
                            </div>
                            <span class="text-main">{{ $return->created_at->format('Y-m-d H:i') }}</span>
                        </div>
                        <div class="detail-item d-flex align-items-start gap-3 text-muted small">
                            <div class="detail-icon mt-0.5">
                                <i class="fa-solid fa-question-circle"></i>
                            </div>
                            <span class="text-truncate-2 text-main" style="min-height: 38px;" title="{{ $return->reason ?? '-' }}">{{ $return->reason ?? '-' }}</span>
                        </div>
                    </div>
                </div>

                <!-- Footer Actions -->
                <div class="d-flex align-items-center justify-content-end pt-2 border-top border-light-subtle">
                    <a href="{{ route('admin.sale-returns.show', $return) }}" class="btn-manage-link">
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
            <i class="fa-solid fa-circle-exclamation fs-1 text-muted opacity-50"></i>
        </div>
        <span class="fs-5">لم يتم العثور على أي مرتجعات مبيعات.</span>
    </div>
    @endforelse
</div>

<!-- Pagination -->
@if($returns->hasPages())
<div class="d-flex justify-content-center justify-content-sm-between align-items-center flex-column flex-sm-row gap-3 mt-4">
    <div class="text-muted small">
        عرض {{ $returns->firstItem() }} إلى {{ $returns->lastItem() }} من أصل {{ $returns->total() }} فاتورة مرجعة
    </div>
    <div>
        {{ $returns->links() }}
    </div>
</div>
@endif

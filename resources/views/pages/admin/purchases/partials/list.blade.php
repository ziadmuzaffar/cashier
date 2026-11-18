<!-- Cards Grid -->
<div class="row g-4">
    @forelse($purchases as $purchase)
    <div class="col-12 col-md-6 col-lg-4">
        <div class="card border-0 shadow-sm h-100 position-relative overflow-hidden card-branch transition-all" style="--status-color: {{ $purchase->status === 'completed' ? 'var(--primary-color)' : '#f59e0b' }};">
            <!-- Card Top Decorator -->
            <div class="card-status-bar" style="background-color: var(--status-color);"></div>

            <div class="card-body p-4 d-flex flex-column justify-content-between">
                <div>
                    <!-- Header Info -->
                    <div class="d-flex justify-content-between align-items-start mb-3 gap-2">
                        <div class="d-flex align-items-center gap-3">
                            <div class="branch-icon-container" style="background-color: rgba(79, 70, 229, 0.08); color: var(--primary-color);">
                                <i class="fa-solid fa-shopping-cart fs-5"></i>
                            </div>
                            <div>
                                <h5 class="fw-bold mb-1 text-main">#{{ $purchase->purchase_number }}</h5>
                                <span class="branch-code-badge bg-primary-subtle text-primary border border-primary-subtle">
                                    {{ $purchase->items_count }} منتجات مختلفة
                                </span>
                            </div>
                        </div>

                        <!-- Dropdown actions -->
                        <div class="dropdown">
                            <button class="btn btn-action-trigger d-flex align-items-center justify-content-center" type="button" data-bs-toggle="dropdown" aria-expanded="false" title="خيارات الفاتورة">
                                <i class="fa-solid fa-ellipsis-vertical text-muted"></i>
                            </button>
                            <ul class="dropdown-menu dropdown-menu-end border-0 shadow-lg p-2 rounded-3" style="min-width: 160px; background-color: var(--card-bg);">
                                <li>
                                    <form action="{{ route('admin.purchases.destroy', $purchase) }}" method="POST" class="delete-form m-0">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="dropdown-item text-danger d-flex align-items-center gap-2 py-2 rounded-2 btn-delete-purchase w-100 border-0 bg-transparent text-start">
                                            <i class="fa-solid fa-trash-can fs-6"></i> <span>حذف الفاتورة</span>
                                        </button>
                                    </form>
                                </li>
                            </ul>
                        </div>
                    </div>

                    <hr class="my-3 opacity-25">

                    <!-- Metrics Grid -->
                    <div class="row g-2 mb-3">
                        <div class="col-12">
                            <div class="metric-card d-flex align-items-center gap-3 p-2 rounded-2" style="background-color: var(--bg-light); border: 1px solid var(--border-color);">
                                <div class="metric-info">
                                    <span class="metric-lbl text-muted small d-block">المبلغ الإجمالي</span>
                                    <span class="metric-val fw-bold text-main" style="font-size: 1.15rem;">{{ number_format($purchase->total_amount, 2) }} {{ $system_setting->currency }}</span>
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- Details -->
                    <div class="d-flex flex-column gap-2 mb-4">
                        <div class="detail-item d-flex align-items-center gap-3 text-muted small">
                            <div class="detail-icon">
                                <i class="fa-solid fa-truck"></i>
                            </div>
                            <span class="text-main fw-medium text-truncate">{{ $purchase->supplier->name ?? '-' }}</span>
                        </div>
                        <div class="detail-item d-flex align-items-center gap-3 text-muted small">
                            <div class="detail-icon">
                                <i class="fa-solid fa-warehouse"></i>
                            </div>
                            <span class="text-main text-truncate">{{ $purchase->warehouse->name ?? '-' }}</span>
                        </div>
                        <div class="detail-item d-flex align-items-center gap-3 text-muted small">
                            <div class="detail-icon">
                                <i class="fa-solid fa-credit-card"></i>
                            </div>
                            <span class="text-main">
                                @if($purchase->payment_status === 'paid')
                                <span class="badge bg-success text-white rounded-pill px-3">مدفوع</span>
                                @elseif($purchase->payment_status === 'partial')
                                <span class="badge bg-warning text-white rounded-pill px-3">مدفوع جزئياً</span>
                                @else
                                <span class="badge bg-danger text-white rounded-pill px-3">غير مدفوع</span>
                                @endif
                            </span>
                        </div>
                    </div>
                </div>

                <!-- Footer Actions -->
                <div class="d-flex align-items-center justify-content-between pt-2 border-top border-light-subtle">
                    @if($purchase->status === 'completed')
                    <span class="status-pill active">
                        <span class="pulse-dot"></span>
                        <span>مكتمل</span>
                    </span>
                    @else
                    <span class="status-pill inactive">
                        <span class="pulse-dot inactive"></span>
                        <span>قيد الانتظار</span>
                    </span>
                    @endif

                    <a href="{{ route('admin.purchases.show', $purchase) }}" class="btn-manage-link">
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
            <i class="fa-solid fa-shopping-cart fs-1 text-muted opacity-50"></i>
        </div>
        <span class="fs-5">لم يتم العثور على أي فواتير مشتريات.</span>
    </div>
    @endforelse
</div>

<!-- Pagination -->
@if($purchases->hasPages())
<div class="d-flex justify-content-center justify-content-sm-between align-items-center flex-column flex-sm-row gap-3 mt-4">
    <div class="text-muted small">
        عرض {{ $purchases->firstItem() }} إلى {{ $purchases->lastItem() }} من أصل {{ $purchases->total() }} فاتورة
    </div>
    <div>
        {{ $purchases->links() }}
    </div>
</div>
@endif

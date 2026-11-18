<!-- Cards Grid -->
<div class="row g-4">
    @forelse($adjustments as $adjustment)
    <div class="col-12 col-md-6 col-lg-4">
        <div class="card border-0 shadow-sm h-100 position-relative overflow-hidden card-branch transition-all" style="--status-color: {{ $adjustment->type === 'addition' ? '#10b981' : '#ef4444' }};">
            <!-- Card Top Decorator -->
            <div class="card-status-bar" style="background-color: var(--status-color);"></div>

            <div class="card-body p-4 d-flex flex-column justify-content-between">
                <div>
                    <!-- Header Info -->
                    <div class="d-flex justify-content-between align-items-start mb-3 gap-2">
                        <div class="d-flex align-items-center gap-3">
                            <div class="branch-icon-container" style="background-color: {{ $adjustment->type === 'addition' ? 'rgba(16, 185, 129, 0.08)' : 'rgba(239, 68, 68, 0.08)' }}; color: var(--status-color);">
                                <i class="fa-solid fa-sliders-h fs-5"></i>
                            </div>
                            <div>
                                <h5 class="fw-bold mb-1 text-truncate text-main" style="max-width: 160px;" title="{{ $adjustment->product->name ?? '-' }}">{{ $adjustment->product->name ?? '-' }}</h5>
                                <span class="branch-code-badge">
                                    {{ $adjustment->warehouse->name ?? '-' }}
                                </span>
                            </div>
                        </div>

                        <!-- Dropdown actions -->
                        <div class="dropdown">
                            <button class="btn btn-action-trigger d-flex align-items-center justify-content-center" type="button" data-bs-toggle="dropdown" aria-expanded="false" title="خيارات التسوية">
                                <i class="fa-solid fa-ellipsis-vertical text-muted"></i>
                            </button>
                            <ul class="dropdown-menu dropdown-menu-end border-0 shadow-lg p-2 rounded-3" style="min-width: 160px; background-color: var(--card-bg);">
                                <li>
                                    <form action="{{ route('admin.stock-adjustments.destroy', $adjustment) }}" method="POST" class="delete-form m-0">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="dropdown-item text-danger d-flex align-items-center gap-2 py-2 rounded-2 btn-delete-adjustment w-100 border-0 bg-transparent text-start">
                                            <i class="fa-solid fa-trash-can fs-6"></i> <span>حذف وإلغاء التسوية</span>
                                        </button>
                                    </form>
                                </li>
                            </ul>
                        </div>
                    </div>

                    <hr class="my-3 opacity-25">

                    <!-- Metrics -->
                    <div class="row g-2 mb-3">
                        <div class="col-6">
                            <div class="metric-card">
                                <span class="metric-lbl text-muted small d-block">الكمية</span>
                                <span class="metric-val fw-bold text-main" style="font-size: 1.1rem;">
                                    {{ ($adjustment->type === 'addition') ? '+' : '-' }}{{ $adjustment->quantity }}
                                </span>
                            </div>
                        </div>
                        <div class="col-6">
                            <div class="metric-card">
                                <span class="metric-lbl text-muted small d-block">النوع</span>
                                <span class="badge {{ $adjustment->type === 'addition' ? 'bg-success' : 'bg-danger' }} rounded-pill px-3 py-1 text-white">
                                    @if($adjustment->type === 'addition') إضافة
                                    @elseif($adjustment->type === 'subtraction') صرف/سحب
                                    @elseif($adjustment->type === 'damage') تالف
                                    @elseif($adjustment->type === 'loss') فقدان
                                    @elseif($adjustment->type === 'audit') تسوية جرد
                                    @endif
                                </span>
                            </div>
                        </div>
                    </div>

                    <!-- Contact Details -->
                    <div class="d-flex flex-column gap-2 mb-4">
                        <div class="detail-item d-flex align-items-center gap-3 text-muted small">
                            <div class="detail-icon">
                                <i class="fa-solid fa-user"></i>
                            </div>
                            <span class="text-main fw-medium text-truncate">المسؤول: {{ $adjustment->user->name ?? '-' }}</span>
                        </div>
                        <div class="detail-item d-flex align-items-start gap-3 text-muted small">
                            <div class="detail-icon mt-0.5">
                                <i class="fa-solid fa-notes-medical"></i>
                            </div>
                            <span class="text-truncate-2 text-main" style="min-height: 38px;" title="{{ $adjustment->notes ?? '-' }}">{{ $adjustment->notes ?? 'بدون ملاحظات.' }}</span>
                        </div>
                    </div>
                </div>

                <!-- Footer Actions -->
                <div class="d-flex align-items-center justify-content-end pt-2 border-top border-light-subtle">
                    <a href="{{ route('admin.stock-adjustments.show', $adjustment) }}" class="btn-manage-link">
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
            <i class="fa-solid fa-sliders-h fs-1 text-muted opacity-50"></i>
        </div>
        <span class="fs-5">لم يتم العثور على أي تسويات مخزون.</span>
    </div>
    @endforelse
</div>

<!-- Pagination -->
@if($adjustments->hasPages())
<div class="d-flex justify-content-center justify-content-sm-between align-items-center flex-column flex-sm-row gap-3 mt-4">
    <div class="text-muted small">
        عرض {{ $adjustments->firstItem() }} إلى {{ $adjustments->lastItem() }} من أصل {{ $adjustments->total() }} تسوية
    </div>
    <div>
        {{ $adjustments->links() }}
    </div>
</div>
@endif

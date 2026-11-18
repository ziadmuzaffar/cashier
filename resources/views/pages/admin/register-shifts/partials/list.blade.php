<!-- Cards Grid -->
<div class="row g-4">
    @forelse($shifts as $shift)
    <div class="col-12 col-md-6 col-lg-4">
        <div class="card border-0 shadow-sm h-100 position-relative overflow-hidden card-branch transition-all" style="--status-color: {{ $shift->status === 'open' ? '#10b981' : '#64748b' }};">
            <!-- Card Top Decorator -->
            <div class="card-status-bar" style="background-color: var(--status-color);"></div>

            <div class="card-body p-4 d-flex flex-column justify-content-between">
                <div>
                    <!-- Header Info -->
                    <div class="d-flex justify-content-between align-items-start mb-3 gap-2">
                        <div class="d-flex align-items-center gap-3">
                            <div class="branch-icon-container" style="background-color: {{ $shift->status === 'open' ? 'rgba(16, 185, 129, 0.08)' : 'rgba(100, 116, 139, 0.08)' }}; color: var(--status-color);">
                                <i class="fa-solid fa-clock-rotate-left fs-5"></i>
                            </div>
                            <div>
                                <h5 class="fw-bold mb-1 text-truncate text-main" style="max-width: 160px;" title="{{ $shift->cashier->name ?? 'صراف غير معروف' }}">{{ $shift->cashier->name ?? 'صراف غير معروف' }}</h5>
                                <span class="branch-code-badge">
                                    {{ $shift->branch->name ?? '-' }}
                                </span>
                            </div>
                        </div>

                        <!-- Dropdown actions -->
                        <div class="dropdown">
                            <button class="btn btn-action-trigger d-flex align-items-center justify-content-center" type="button" data-bs-toggle="dropdown" aria-expanded="false" title="خيارات الوردية">
                                <i class="fa-solid fa-ellipsis-vertical text-muted"></i>
                            </button>
                            <ul class="dropdown-menu dropdown-menu-end border-0 shadow-lg p-2 rounded-3" style="min-width: 160px; background-color: var(--card-bg);">
                                <li>
                                    <form action="{{ route('admin.register-shifts.destroy', $shift) }}" method="POST" class="delete-form m-0">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="dropdown-item text-danger d-flex align-items-center gap-2 py-2 rounded-2 btn-delete-shift w-100 border-0 bg-transparent text-start">
                                            <i class="fa-solid fa-trash-can fs-6"></i> <span>حذف السجل</span>
                                        </button>
                                    </form>
                                </li>
                            </ul>
                        </div>
                    </div>

                    <hr class="my-3 opacity-25">

                    <!-- Metrics Grid -->
                    <div class="row g-2 mb-3">
                        <div class="col-6">
                            <div class="metric-card">
                                <span class="metric-lbl text-muted small d-block">الرصيد الافتتاحي</span>
                                <span class="metric-val fw-bold text-main">{{ number_format($shift->opening_balance, 2) }} {{ $system_setting->currency }}</span>
                            </div>
                        </div>
                        <div class="col-6">
                            <div class="metric-card">
                                <span class="metric-lbl text-muted small d-block">الفروقات</span>
                                <span class="metric-val fw-bold {{ $shift->difference < 0 ? 'text-danger' : ($shift->difference > 0 ? 'text-success' : 'text-main') }}">
                                    {{ number_format($shift->difference, 2) }} {{ $system_setting->currency }}
                                </span>
                            </div>
                        </div>
                    </div>

                    <!-- Details -->
                    <div class="d-flex flex-column gap-2 mb-4">
                        <div class="detail-item d-flex align-items-center gap-3 text-muted small">
                            <div class="detail-icon">
                                <i class="fa-solid fa-door-open text-success"></i>
                            </div>
                            <span class="text-main">{{ $shift->opened_at }}</span>
                        </div>
                        <div class="detail-item d-flex align-items-center gap-3 text-muted small">
                            <div class="detail-icon">
                                <i class="fa-solid fa-door-closed text-danger"></i>
                            </div>
                            <span class="text-main">{{ $shift->closed_at ?? 'لا تزال مفتوحة' }}</span>
                        </div>
                    </div>
                </div>

                <!-- Footer Actions -->
                <div class="d-flex align-items-center justify-content-between pt-2 border-top border-light-subtle">
                    <span>
                        @if($shift->status === 'open')
                        <span class="badge bg-success text-white rounded-pill px-3 py-1">مفتوحة حالياً</span>
                        @else
                        <span class="badge bg-secondary text-white rounded-pill px-3 py-1">مغلقة</span>
                        @endif
                    </span>

                    <a href="{{ route('admin.register-shifts.show', $shift) }}" class="btn-manage-link">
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
            <i class="fa-solid fa-clock-rotate-left fs-1 text-muted opacity-50"></i>
        </div>
        <span class="fs-5">لم يتم العثور على أي ورديات صندوق.</span>
    </div>
    @endforelse
</div>

<!-- Pagination -->
@if($shifts->hasPages())
<div class="d-flex justify-content-center justify-content-sm-between align-items-center flex-column flex-sm-row gap-3 mt-4">
    <div class="text-muted small">
        عرض {{ $shifts->firstItem() }} إلى {{ $shifts->lastItem() }} من أصل {{ $shifts->total() }} وردية
    </div>
    <div>
        {{ $shifts->links() }}
    </div>
</div>
@endif

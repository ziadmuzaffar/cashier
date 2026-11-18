@php
    $defaultCurrency = \App\Models\Currency::where('is_default', true)->first();
    $baseCode = $defaultCurrency ? $defaultCurrency->code : 'YER';
@endphp

<!-- Cards Grid -->
<div class="row g-4">
    @forelse($currencies as $currency)
    <div class="col-12 col-md-6 col-lg-4">
        <div class="card border-0 shadow-sm h-100 position-relative overflow-hidden card-currency transition-all" style="--status-color: {{ $currency->is_active ? 'var(--primary-color)' : '#ef4444' }};">
            <!-- Card Top Decorator -->
            <div class="card-status-bar" style="background-color: var(--status-color);"></div>

            <div class="card-body p-4 d-flex flex-column justify-content-between">
                <div>
                    <!-- Header Info -->
                    <div class="d-flex justify-content-between align-items-start mb-3 gap-2">
                        <div class="d-flex align-items-center gap-3">
                            <div class="currency-icon-container">
                                <i class="fa-solid fa-coins fs-5"></i>
                            </div>
                            <div>
                                <h5 class="fw-bold mb-1 text-truncate text-main" style="max-width: 160px;" title="{{ $currency->name }}">
                                    {{ $currency->name }}
                                </h5>
                                <span class="currency-code-badge">
                                    {{ $currency->code }}
                                </span>
                                @if($currency->is_default)
                                <span class="badge bg-primary-subtle text-primary border border-primary-subtle fs-xs">
                                    الافتراضية
                                </span>
                                @endif
                            </div>
                        </div>

                        <!-- Dropdown actions -->
                        <div class="dropdown">
                            <button class="btn btn-action-trigger d-flex align-items-center justify-content-center" type="button" data-bs-toggle="dropdown" aria-expanded="false" title="خيارات العملة">
                                <i class="fa-solid fa-ellipsis-vertical text-muted"></i>
                            </button>
                            <ul class="dropdown-menu dropdown-menu-end border-0 shadow-lg p-2 rounded-3" style="min-width: 160px; background-color: var(--card-bg);">
                                <li>
                                    <button type="button" class="dropdown-item d-flex align-items-center gap-2 py-2 text-main rounded-2 btn-edit-currency" 
                                        data-id="{{ $currency->id }}"
                                        data-name="{{ $currency->name }}"
                                        data-code="{{ $currency->code }}"
                                        data-symbol="{{ $currency->symbol }}"
                                        data-rate="{{ $currency->exchange_rate }}"
                                        data-is-default="{{ $currency->is_default ? '1' : '0' }}"
                                        data-is-active="{{ $currency->is_active ? '1' : '0' }}">
                                        <i class="fa-solid fa-pen-to-square text-muted fs-6"></i> <span>تعديل البيانات</span>
                                    </button>
                                </li>
                                @if(!$currency->is_default)
                                <li>
                                    <hr class="dropdown-divider my-1 opacity-25">
                                </li>
                                <li>
                                    <form action="{{ route('admin.currencies.destroy', $currency) }}" method="POST" class="delete-form m-0">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="dropdown-item text-danger d-flex align-items-center gap-2 py-2 rounded-2 btn-delete-currency w-100 border-0 bg-transparent text-start" data-currency-name="{{ $currency->name }}">
                                            <i class="fa-solid fa-trash-can fs-6"></i> <span>حذف العملة</span>
                                        </button>
                                    </form>
                                </li>
                                @endif
                            </ul>
                        </div>
                    </div>

                    <hr class="my-3 opacity-25">

                    <!-- Stats / Details -->
                    <div class="d-flex flex-column gap-2 mb-4">
                        <!-- Exchange Rate Info -->
                        <div class="metric-card">
                            <div class="metric-icon" style="background-color: rgba(14, 165, 233, 0.08); color: var(--secondary-color);">
                                <i class="fa-solid fa-money-bill-transfer"></i>
                            </div>
                            <div class="metric-info">
                                <span class="metric-val">1 {{ $currency->code }} = {{ number_format($currency->exchange_rate, 4) }} {{ $baseCode }}</span>
                                <span class="metric-lbl">سعر الصرف الحالي</span>
                            </div>
                        </div>

                        <div class="detail-item d-flex align-items-center gap-3 text-muted small mt-2">
                            <span class="fw-semibold">رمز العملة:</span>
                            <span class="text-main fw-bold">{{ $currency->symbol ?? 'لا يوجد' }}</span>
                        </div>
                    </div>
                </div>

                <!-- Footer Actions and Status -->
                <div class="d-flex align-items-center justify-content-between pt-2 border-top border-light-subtle">
                    <!-- Status Pill Toggle Form -->
                    <form action="{{ route('admin.currencies.toggle-status', $currency) }}" method="POST" class="d-inline m-0">
                        @csrf
                        @method('PATCH')
                        <button type="submit" class="btn p-0 border-0 bg-transparent" title="{{ $currency->is_default ? 'لا يمكن تعطيل العملة الافتراضية' : 'اضغط لتغيير الحالة' }}" {{ $currency->is_default ? 'disabled' : '' }}>
                            @if($currency->is_active)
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

                    <span class="text-muted small">تحديث: {{ $currency->updated_at->diffForHumans() }}</span>
                </div>
            </div>
        </div>
    </div>
    @empty
    <div class="col-12 text-center py-5 text-muted">
        <div class="mb-3">
            <i class="fa-solid fa-coins fs-1 text-muted opacity-50"></i>
        </div>
        <span class="fs-5">لم يتم العثور على أي عملات مضافة.</span>
    </div>
    @endforelse
</div>

<!-- Pagination -->
@if($currencies->hasPages())
<div class="d-flex justify-content-center justify-content-sm-between align-items-center flex-column flex-sm-row gap-3 mt-4">
    <div class="text-muted small">
        عرض {{ $currencies->firstItem() }} إلى {{ $currencies->lastItem() }} من أصل {{ $currencies->total() }} عملة
    </div>
    <div>
        {{ $currencies->links() }}
    </div>
</div>
@endif

<!-- Cards Grid -->
<div class="row g-4">
    @forelse($sales as $sale)
    <div class="col-12 col-md-6 col-lg-4">
        <div class="card border-0 shadow-sm h-100 position-relative overflow-hidden card-sale transition-all" style="--status-color: {{ $sale->status === 'completed' ? 'var(--primary-color)' : '#ef4444' }};">
            <!-- Card Top Decorator -->
            <div class="card-status-bar" style="background-color: var(--status-color);"></div>

            <div class="card-body p-4 d-flex flex-column justify-content-between">
                <div>
                    <!-- Header Info -->
                    <div class="d-flex justify-content-between align-items-start mb-3 gap-2">
                        <div class="d-flex align-items-center gap-3">
                            <div class="sale-icon-container">
                                <i class="fa-solid fa-receipt fs-5"></i>
                            </div>
                            <div>
                                <h5 class="fw-bold mb-1 text-truncate text-main" style="max-width: 160px;" title="{{ $sale->invoice_number }}">{{ $sale->invoice_number }}</h5>
                                <span class="badge bg-secondary-subtle text-secondary font-monospace px-2 py-0.5 rounded" style="font-size: 0.75rem;">
                                    {{ $sale->branch->name ?? 'بدون فرع' }}
                                </span>
                            </div>
                        </div>

                        <!-- Dropdown actions -->
                        <div class="dropdown">
                            <button class="btn btn-action-trigger d-flex align-items-center justify-content-center" type="button" data-bs-toggle="dropdown" aria-expanded="false" title="خيارات الفاتورة" style="width: 32px; height: 32px; border-radius: 50%; border: none; background: transparent;">
                                <i class="fa-solid fa-ellipsis-vertical text-muted"></i>
                            </button>
                            <ul class="dropdown-menu dropdown-menu-end border-0 shadow-lg p-2 rounded-3" style="min-width: 160px; background-color: var(--card-bg);">
                                <li>
                                    <a class="dropdown-item d-flex align-items-center gap-2 py-2 text-main rounded-2" href="{{ route('admin.sales.edit', $sale) }}">
                                        <i class="fa-solid fa-pen-to-square text-muted fs-6"></i> <span>تعديل البيانات</span>
                                    </a>
                                </li>
                                <li>
                                    <hr class="dropdown-divider my-1 opacity-25">
                                </li>
                                <li>
                                    <form action="{{ route('admin.sales.destroy', $sale) }}" method="POST" class="delete-form m-0">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="dropdown-item text-danger d-flex align-items-center gap-2 py-2 rounded-2 btn-delete-sale w-100 border-0 bg-transparent text-start" data-invoice-number="{{ $sale->invoice_number }}">
                                            <i class="fa-solid fa-trash-can fs-6"></i> <span>حذف الفاتورة</span>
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
                                    <i class="fa-solid fa-dollar-sign"></i>
                                </div>
                                <div class="metric-info">
                                    <span class="metric-val text-truncate">{{ number_format($sale->total_amount, 2) }} {{ $currency_symbol }}</span>
                                    <span class="metric-lbl">المجموع الإجمالي</span>
                                </div>
                            </div>
                        </div>
                        <div class="col-6">
                            <div class="metric-card">
                                <div class="metric-icon" style="background-color: rgba(16, 185, 129, 0.08); color: #10b981;">
                                    <i class="fa-solid fa-cubes"></i>
                                </div>
                                <div class="metric-info">
                                    <span class="metric-val">{{ $sale->items_count }}</span>
                                    <span class="metric-lbl">عدد المنتجات</span>
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- Sale Contact/Address Details -->
                    <div class="d-flex flex-column gap-2 mb-4">
                        <div class="detail-item d-flex align-items-center gap-3 text-muted small">
                            <div class="detail-icon" style="width: 16px; text-align: center;">
                                <i class="fa-solid fa-user"></i>
                            </div>
                            <span class="text-main fw-medium text-truncate">العميل: {{ $sale->customer->name ?? 'زبون نقدي' }}</span>
                        </div>

                        <div class="detail-item d-flex align-items-center gap-3 text-muted small">
                            <div class="detail-icon" style="width: 16px; text-align: center;">
                                <i class="fa-solid fa-credit-card"></i>
                            </div>
                            <span class="text-main fw-medium text-truncate">
                                طريقة الدفع: {{ $sale->payment_method === 'cash' ? 'نقدي' : ($sale->payment_method === 'card' ? 'بطاقة مدى' : ($sale->payment_method === 'debt' ? 'آجل / دين' : 'دفع متعدد')) }}
                                @if($sale->payment_method === 'debt')
                                    (@if($sale->payment_status === 'partial') مدفوع جزئياً @else غير مدفوع @endif)
                                @endif
                            </span>
                        </div>
                        <div class="detail-item d-flex align-items-center gap-3 text-muted small">
                            <div class="detail-icon" style="width: 16px; text-align: center;">
                                <i class="fa-solid fa-calendar-days"></i>
                            </div>
                            <span class="text-main fw-medium text-truncate">{{ $sale->created_at->format('Y-m-d H:i') }}</span>
                        </div>
                    </div>
                </div>

                <!-- Footer Actions and Status -->
                <div class="d-flex align-items-center justify-content-between pt-2 border-top border-light-subtle">
                    <!-- Status Pill Toggle Form -->
                    <form action="{{ route('admin.sales.toggle-status', $sale) }}" method="POST" class="d-inline m-0">
                        @csrf
                        @method('PATCH')
                        <button type="submit" class="btn p-0 border-0 bg-transparent" title="اضغط لتغيير الحالة (مسترجعة / مكتملة)">
                            @if($sale->status === 'completed')
                            <span class="status-pill active">
                                <span class="pulse-dot"></span>
                                <span>مكتملة</span>
                            </span>
                            @else
                            <span class="status-pill inactive">
                                <span class="pulse-dot inactive"></span>
                                <span>مسترجعة</span>
                            </span>
                            @endif
                        </button>
                    </form>

                    <!-- Main Link -->
                    <a href="{{ route('admin.sales.show', $sale) }}" class="btn-manage-link">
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
            <i class="fa-solid fa-file-invoice fs-1 text-muted opacity-50"></i>
        </div>
        <span class="fs-5">لم يتم العثور على أي فواتير مبيعات.</span>
    </div>
    @endforelse
</div>

<!-- Pagination -->
@if($sales->hasPages())
<div class="d-flex justify-content-center justify-content-sm-between align-items-center flex-column flex-sm-row gap-3 mt-4">
    <div class="text-muted small">
        عرض {{ $sales->firstItem() }} إلى {{ $sales->lastItem() }} من أصل {{ $sales->total() }} فاتورة
    </div>
    <div>
        {{ $sales->links() }}
    </div>
</div>
@endif

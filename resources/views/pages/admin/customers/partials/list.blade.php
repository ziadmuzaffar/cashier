<!-- Cards Grid -->
<div class="row g-4">
    @forelse($customers as $customer)
    <div class="col-12 col-md-6 col-lg-4">
        <div class="card border-0 shadow-sm h-100 position-relative overflow-hidden transition-all" style="border-right: 4px solid {{ $customer->status ? 'var(--primary-color)' : '#94a3b8' }} !important;">
            <div class="card-body p-4 d-flex flex-column justify-content-between">
                <div>
                    <!-- Header Info -->
                    <div class="d-flex justify-content-between align-items-start mb-3 gap-2">
                        <div class="d-flex align-items-center gap-3">
                            <div class="rounded-circle d-flex align-items-center justify-content-center" style="width: 45px; height: 45px; background-color: rgba(79, 70, 229, 0.08); color: var(--primary-color);">
                                <i class="fa-solid fa-user fs-5"></i>
                            </div>
                            <div>
                                <h5 class="fw-bold mb-1 text-truncate text-main" style="max-width: 160px;" title="{{ $customer->name }}">{{ $customer->name }}</h5>
                                <span class="badge {{ $customer->status ? 'bg-success-subtle text-success border border-success-subtle' : 'bg-secondary-subtle text-secondary border border-secondary-subtle' }} rounded-pill px-2 py-0.5" style="font-size: 0.75rem;">
                                    {{ $customer->status ? 'نشط' : 'معطل' }}
                                </span>
                            </div>
                        </div>

                        <!-- Dropdown actions -->
                        <div class="dropdown">
                            <button class="btn btn-sm btn-outline-secondary border-0 d-flex align-items-center justify-content-center" type="button" data-bs-toggle="dropdown" aria-expanded="false" title="خيارات العميل">
                                <i class="fa-solid fa-ellipsis-vertical text-muted"></i>
                            </button>
                            <ul class="dropdown-menu dropdown-menu-end border-0 shadow-lg p-2 rounded-3" style="min-width: 160px; background-color: var(--card-bg);">
                                <li>
                                    <a class="dropdown-item d-flex align-items-center gap-2 py-2 text-main rounded-2" href="{{ route('admin.customers.show', $customer) }}">
                                        <i class="fa-solid fa-eye text-muted fs-6"></i> <span>الملف الشخصي</span>
                                    </a>
                                </li>
                                <li>
                                    <a class="dropdown-item d-flex align-items-center gap-2 py-2 text-main rounded-2" href="{{ route('admin.customers.edit', $customer) }}">
                                        <i class="fa-solid fa-pen-to-square text-muted fs-6"></i> <span>تعديل البيانات</span>
                                    </a>
                                </li>
                                <li>
                                    <a class="dropdown-item d-flex align-items-center gap-2 py-2 text-main rounded-2" href="{{ route('admin.customers.statement', $customer) }}">
                                        <i class="fa-solid fa-file-invoice text-muted fs-6"></i> <span>كشف الحساب</span>
                                    </a>
                                </li>
                                <li>
                                    <hr class="dropdown-divider my-1 opacity-25">
                                </li>
                                <li>
                                    <form action="{{ route('admin.customers.destroy', $customer) }}" method="POST" class="delete-form m-0">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="dropdown-item text-danger d-flex align-items-center gap-2 py-2 rounded-2 btn-delete-customer w-100 border-0 bg-transparent text-start" data-customer-name="{{ $customer->name }}">
                                            <i class="fa-solid fa-trash-can fs-6"></i> <span>حذف العميل</span>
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
                            <div class="p-2 rounded-2 text-center" style="background-color: var(--bg-light); border: 1px solid var(--border-color);">
                                <span class="text-muted small d-block mb-1">عدد الفواتير</span>
                                <span class="fw-bold text-main font-monospace">{{ $customer->sales_count }}</span>
                            </div>
                        </div>
                        <div class="col-6">
                            <div class="p-2 rounded-2 text-center" style="background-color: var(--bg-light); border: 1px solid var(--border-color);">
                                <span class="text-muted small d-block mb-1">الرصيد المتبقي (الدين)</span>
                                <span class="fw-bold text-danger font-monospace">{{ number_format($customer->sales()->where('status', 'completed')->sum('total_amount') - $customer->sales()->where('status', 'completed')->sum('amount_paid'), 2) }}</span>
                            </div>
                        </div>
                    </div>

                    <!-- Contact Details -->
                    <div class="d-flex flex-column gap-2 mb-2">
                        <div class="detail-item d-flex align-items-center gap-3 text-muted small">
                            <i class="fa-solid fa-phone" style="width: 15px;"></i>
                            @if($customer->phone)
                            <a href="tel:{{ $customer->phone }}" class="text-decoration-none text-main fw-medium text-truncate">{{ $customer->phone }}</a>
                            @else
                            <span class="text-muted opacity-50">-</span>
                            @endif
                        </div>
                        <div class="detail-item d-flex align-items-center gap-3 text-muted small">
                            <i class="fa-solid fa-envelope" style="width: 15px;"></i>
                            @if($customer->email)
                            <span class="text-main text-truncate">{{ $customer->email }}</span>
                            @else
                            <span class="text-muted opacity-50">-</span>
                            @endif
                        </div>
                        <div class="detail-item d-flex align-items-start gap-3 text-muted small">
                            <i class="fa-solid fa-location-dot mt-0.5" style="width: 15px;"></i>
                            <span class="text-truncate text-main">{{ $customer->address ?? '-' }}</span>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
    @empty
    <div class="col-12">
        <div class="card border-0 shadow-sm p-5 text-center text-muted">
            <i class="fa-solid fa-users fs-1 opacity-20 mb-3 text-primary"></i>
            <h5>لا يوجد عملاء مسجلين حالياً</h5>
            <p class="small text-muted mb-0">قم بإضافة أول عميل لبدء البيع الآجل.</p>
        </div>
    </div>
    @endforelse
</div>

<!-- Pagination Links -->
@if($customers->hasPages())
<div class="d-flex justify-content-center mt-4">
    {!! $customers->links() !!}
</div>
@endif

@extends('layouts.admin.app')

@section('title', 'نظام المديونيات والتحصيل | نظام كاشير الذكي')

@section('content')
<div class="row">
    <div class="col-12">

        <!-- Page Header -->
        <div class="page-header d-flex flex-column flex-sm-row justify-content-between align-items-start align-items-sm-center gap-3 mt-2 mb-4">
            <div>
                <h1>نظام المديونيات والتحصيل</h1>
                <p class="text-muted">إدارة حسابات البيع الآجل للعملاء (الذمم المدينة) ومستحقات المشتريات للموردين (الذمم الدائنة).</p>
            </div>
            <div class="d-flex gap-2">
                <button type="button" class="btn btn-primary d-flex align-items-center gap-2 px-4 py-2 rounded-pill shadow-sm border-0" style="background-color: var(--primary-color);" data-bs-toggle="modal" data-bs-target="#customerPaymentModal">
                    <i class="fa-solid fa-hand-holding-dollar fs-6"></i>
                    <span class="fw-bold">تسجيل تحصيل من عميل</span>
                </button>
                <button type="button" class="btn btn-success d-flex align-items-center gap-2 px-4 py-2 rounded-pill shadow-sm border-0" style="background-color: #10b981;" data-bs-toggle="modal" data-bs-target="#supplierPaymentModal">
                    <i class="fa-solid fa-money-bill-transfer fs-6"></i>
                    <span class="fw-bold">تسجيل سداد لمورد</span>
                </button>
            </div>
        </div>

        <!-- Debts Stats Dashboard -->
        <div class="row g-4 mb-4">
            <!-- Total Customer Debt -->
            <div class="col-12 col-md-6 col-lg-3">
                <div class="card border-0 shadow-sm h-100" style="border-right: 4px solid var(--primary-color) !important;">
                    <div class="card-body p-4 d-flex align-items-center gap-3">
                        <div class="rounded-circle d-flex align-items-center justify-content-center" style="width: 50px; height: 50px; background-color: rgba(79, 70, 229, 0.08); color: var(--primary-color);">
                            <i class="fa-solid fa-user-tag fs-4"></i>
                        </div>
                        <div>
                            <span class="text-muted small d-block mb-1">إجمالي ديون العملاء (لنا)</span>
                            <h4 class="fw-bold mb-0 text-main font-monospace">{{ number_format($totalCustomerDebt, 2) }} {{ $system_setting->currency }}</h4>
                            <small class="text-muted">على {{ $indebtedCustomersCount }} عميل مدين</small>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Total Collected Payments -->
            <div class="col-12 col-md-6 col-lg-3">
                <div class="card border-0 shadow-sm h-100" style="border-right: 4px solid #10b981 !important;">
                    <div class="card-body p-4 d-flex align-items-center gap-3">
                        <div class="rounded-circle d-flex align-items-center justify-content-center" style="width: 50px; height: 50px; background-color: rgba(16, 185, 129, 0.08); color: #10b981;">
                            <i class="fa-solid fa-circle-check fs-4"></i>
                        </div>
                        <div>
                            <span class="text-muted small d-block mb-1">إجمالي المبالغ المحصلة</span>
                            <h4 class="fw-bold mb-0 text-success font-monospace">{{ number_format($totalCustomerPaymentsCollected, 2) }} {{ $system_setting->currency }}</h4>
                            <small class="text-muted">متحصلات تراكمية للعملاء</small>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Total Supplier Debt -->
            <div class="col-12 col-md-6 col-lg-3">
                <div class="card border-0 shadow-sm h-100" style="border-right: 4px solid #ef4444 !important;">
                    <div class="card-body p-4 d-flex align-items-center gap-3">
                        <div class="rounded-circle d-flex align-items-center justify-content-center" style="width: 50px; height: 50px; background-color: rgba(239, 68, 68, 0.08); color: #ef4444;">
                            <i class="fa-solid fa-truck-loading fs-4"></i>
                        </div>
                        <div>
                            <span class="text-muted small d-block mb-1">إجمالي ديون الموردين (علينا)</span>
                            <h4 class="fw-bold mb-0 text-danger font-monospace">{{ number_format($totalSupplierDebt, 2) }} {{ $system_setting->currency }}</h4>
                            <small class="text-muted">لصالح {{ $creditorSuppliersCount }} مورد دائن</small>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Total Paid to Suppliers -->
            <div class="col-12 col-md-6 col-lg-3">
                <div class="card border-0 shadow-sm h-100" style="border-right: 4px solid #0ea5e9 !important;">
                    <div class="card-body p-4 d-flex align-items-center gap-3">
                        <div class="rounded-circle d-flex align-items-center justify-content-center" style="width: 50px; height: 50px; background-color: rgba(14, 165, 233, 0.08); color: #0ea5e9;">
                            <i class="fa-solid fa-handshake fs-4"></i>
                        </div>
                        <div>
                            <span class="text-muted small d-block mb-1">إجمالي المبالغ المسددة</span>
                            <h4 class="fw-bold mb-0 text-info font-monospace">{{ number_format($totalSupplierPaymentsMade, 2) }} {{ $system_setting->currency }}</h4>
                            <small class="text-muted">مدفوعات تراكمية للموردين</small>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- Tabs Container -->
        <div class="card border-0 shadow-sm">
            <div class="card-header bg-transparent border-0 pt-4 px-4 pb-0">
                <!-- Nav Tabs -->
                <ul class="nav nav-pills gap-2 mb-3" id="debtTabs" role="tablist">
                    <li class="nav-item" role="presentation">
                        <button class="nav-link active rounded-pill px-4 py-2 border-0 fw-bold d-flex align-items-center gap-2" id="customers-tab" data-bs-toggle="tab" data-bs-target="#customers-content" type="button" role="tab" aria-controls="customers-content" aria-selected="true">
                            <i class="fa-solid fa-users"></i> ديون العملاء (الذمم المدينة)
                        </button>
                    </li>
                    <li class="nav-item" role="presentation">
                        <button class="nav-link rounded-pill px-4 py-2 border-0 fw-bold d-flex align-items-center gap-2" id="suppliers-tab" data-bs-toggle="tab" data-bs-target="#suppliers-content" type="button" role="tab" aria-controls="suppliers-content" aria-selected="false">
                            <i class="fa-solid fa-truck"></i> ديون الموردين (الذمم الدائنة)
                        </button>
                    </li>
                </ul>
            </div>
            
            <div class="card-body p-4 pt-2">
                <div class="tab-content" id="debtTabsContent">
                    
                    <!-- Tab 1: Customer Debts -->
                    <div class="tab-pane fade show active" id="customers-content" role="tabpanel" aria-labelledby="customers-tab">
                        <!-- Search Form -->
                        <div class="row mb-3 g-2">
                            <div class="col-12 col-md-6">
                                <form action="{{ route('admin.debts.index') }}" method="GET">
                                    <div class="position-relative">
                                        <input type="text" name="customer_search" class="form-control rounded-pill ps-4 py-2" value="{{ $customerSearch }}" placeholder="بحث باسم العميل، أو رقم الهاتف..." style="background-color: var(--bg-light); border: 1px solid var(--border-color); color: var(--text-main);">
                                        <i class="fa-solid fa-magnifying-glass position-absolute text-muted" style="left: 15px; top: 50%; transform: translateY(-50%);"></i>
                                    </div>
                                </form>
                            </div>
                        </div>

                        <!-- Table -->
                        <div class="table-responsive">
                            <table class="table table-hover align-middle">
                                <thead class="table-light">
                                    <tr>
                                        <th>اسم العميل</th>
                                        <th>الجوال</th>
                                        <th class="text-end">إجمالي الفواتير الآجلة</th>
                                        <th class="text-end">المسدد</th>
                                        <th class="text-end text-danger">المتبقي (الدين)</th>
                                        <th class="text-center">الخيارات</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @forelse($indebtedCustomers as $c)
                                    <tr>
                                        <td class="fw-bold text-main">
                                            <a href="{{ route('admin.customers.show', $c) }}" class="text-decoration-none text-main">{{ $c->name }}</a>
                                        </td>
                                        <td>{{ $c->phone ?? '-' }}</td>
                                        <td class="text-end font-monospace">{{ number_format($c->total_sales, 2) }}</td>
                                        <td class="text-end text-success font-monospace">{{ number_format($c->total_paid, 2) }}</td>
                                        <td class="text-end text-danger fw-bold font-monospace">{{ number_format($c->debt, 2) }} {{ $system_setting->currency }}</td>
                                        <td class="text-center">
                                            <div class="d-flex justify-content-center gap-2">
                                                <button type="button" class="btn btn-sm btn-primary rounded-pill px-3 btn-pay-debt" data-id="{{ $c->id }}" data-name="{{ $c->name }}" data-debt="{{ $c->debt }}">
                                                    سداد دفعة
                                                </button>
                                                <a href="{{ route('admin.customers.statement', $c) }}" class="btn btn-sm btn-outline-secondary rounded-pill px-3">
                                                    كشف الحساب
                                                </a>
                                            </div>
                                        </td>
                                    </tr>
                                    @empty
                                    <tr>
                                        <td colspan="6" class="text-center text-muted py-5">
                                            لا توجد أي مديونيات مستحقة على العملاء.
                                        </td>
                                    </tr>
                                    @endforelse
                                </tbody>
                            </table>
                        </div>
                    </div>

                    <!-- Tab 2: Supplier Debts -->
                    <div class="tab-pane fade" id="suppliers-content" role="tabpanel" aria-labelledby="suppliers-tab">
                        <!-- Search Form -->
                        <div class="row mb-3 g-2">
                            <div class="col-12 col-md-6">
                                <form action="{{ route('admin.debts.index') }}" method="GET">
                                    <div class="position-relative">
                                        <input type="text" name="supplier_search" class="form-control rounded-pill ps-4 py-2" value="{{ $supplierSearch }}" placeholder="بحث باسم المورد، أو الشركة..." style="background-color: var(--bg-light); border: 1px solid var(--border-color); color: var(--text-main);">
                                        <i class="fa-solid fa-magnifying-glass position-absolute text-muted" style="left: 15px; top: 50%; transform: translateY(-50%);"></i>
                                    </div>
                                </form>
                            </div>
                        </div>

                        <!-- Table -->
                        <div class="table-responsive">
                            <table class="table table-hover align-middle">
                                <thead class="table-light">
                                    <tr>
                                        <th>اسم المورد</th>
                                        <th>الشركة</th>
                                        <th class="text-end">إجمالي مشترياتنا</th>
                                        <th class="text-end">المسدد له</th>
                                        <th class="text-end text-danger">المتبقي له (دين علينا)</th>
                                        <th class="text-center">الخيارات</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @forelse($creditorSuppliers as $s)
                                    <tr>
                                        <td class="fw-bold text-main">
                                            <a href="{{ route('admin.suppliers.show', $s) }}" class="text-decoration-none text-main">{{ $s->name }}</a>
                                        </td>
                                        <td>{{ $s->company_name ?? '-' }}</td>
                                        <td class="text-end font-monospace">{{ number_format($s->total_purchases, 2) }}</td>
                                        <td class="text-end text-success font-monospace">{{ number_format($s->total_paid, 2) }}</td>
                                        <td class="text-end text-danger fw-bold font-monospace">{{ number_format($s->debt, 2) }} {{ $system_setting->currency }}</td>
                                        <td class="text-center">
                                            <div class="d-flex justify-content-center gap-2">
                                                <button type="button" class="btn btn-sm btn-success rounded-pill px-3 btn-pay-supplier" data-id="{{ $s->id }}" data-name="{{ $s->name }}" data-debt="{{ $s->debt }}">
                                                    سداد دفعة
                                                </button>
                                                <a href="{{ route('admin.suppliers.statement', $s) }}" class="btn btn-sm btn-outline-secondary rounded-pill px-3">
                                                    كشف الحساب
                                                </a>
                                            </div>
                                        </td>
                                    </tr>
                                    @empty
                                    <tr>
                                        <td colspan="6" class="text-center text-muted py-5">
                                            لا توجد أي مديونيات مستحقة للموردين.
                                        </td>
                                    </tr>
                                    @endforelse
                                </tbody>
                            </table>
                        </div>
                    </div>

                </div>
            </div>
        </div>

    </div>
</div>

<!-- Modal: Record Customer Repayment -->
<div class="modal fade" id="customerPaymentModal" tabindex="-1" aria-labelledby="customerPaymentModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content border-0 shadow-lg" style="background-color: var(--card-bg);">
            <form action="{{ route('admin.debts.customer-payment') }}" method="POST">
                @csrf
                <div class="modal-header border-0 pb-0">
                    <h5 class="modal-title fw-bold" id="customerPaymentModalLabel"><i class="fa-solid fa-hand-holding-dollar text-primary me-1"></i> تسجيل تحصيل من عميل</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body p-4">
                    <div class="mb-3">
                        <label for="customer_id" class="form-label small fw-bold">العميل</label>
                        <select name="customer_id" id="customer_id" class="form-select" required style="border: 1px solid var(--border-color); color: var(--text-main); background-color: var(--card-bg);">
                            <option value="">اختر عميل مديون...</option>
                            @foreach($activeCustomers as $ac)
                            <option value="{{ $ac->id }}" data-debt="{{ $ac->debt }}">{{ $ac->name }} (الدين: {{ number_format($ac->debt, 2) }} {{ $system_setting->currency }})</option>
                            @endforeach
                        </select>
                    </div>

                    <div class="mb-3 d-none text-center bg-light p-2 rounded border border-light-subtle" id="customer-debt-alert">
                        <span class="text-muted small">إجمالي المديونية المستحقة:</span>
                        <h4 class="fw-bold text-danger mb-0 font-monospace" id="lbl-customer-debt">0.00 {{ $system_setting->currency }}</h4>
                    </div>

                    <div class="mb-3">
                        <label for="c_amount" class="form-label small fw-bold">المبلغ المحصل ({{ $system_setting->currency }}) <span class="text-danger">*</span></label>
                        <input type="number" step="0.01" min="0.01" name="amount" id="c_amount" class="form-control" required style="border: 1px solid var(--border-color); color: var(--text-main); background-color: var(--card-bg);">
                    </div>

                    <div class="row g-2 mb-3">
                        <div class="col-6">
                            <label for="c_payment_method" class="form-label small fw-bold">طريقة الدفع</label>
                            <select name="payment_method" id="c_payment_method" class="form-select" required style="border: 1px solid var(--border-color); color: var(--text-main); background-color: var(--card-bg);">
                                <option value="cash">نقدي</option>
                                <option value="card">شبكة / بطاقة</option>
                                <option value="bank_transfer">تحويل بنكي</option>
                            </select>
                        </div>
                        <div class="col-6">
                            <label for="c_payment_date" class="form-label small fw-bold">تاريخ السداد</label>
                            <input type="datetime-local" name="payment_date" id="c_payment_date" class="form-control" value="{{ now()->format('Y-m-d\TH:i') }}" required style="border: 1px solid var(--border-color); color: var(--text-main); background-color: var(--card-bg);">
                        </div>
                    </div>

                    <div class="mb-0">
                        <label for="c_notes" class="form-label small fw-bold">ملاحظات / تفاصيل</label>
                        <textarea name="notes" id="c_notes" rows="2" class="form-control" placeholder="أرقام التحويل أو ملاحظات إضافية..." style="border: 1px solid var(--border-color); color: var(--text-main); background-color: var(--card-bg);"></textarea>
                    </div>
                </div>
                <div class="modal-footer border-0">
                    <button type="button" class="btn btn-outline-secondary rounded-pill px-4" data-bs-dismiss="modal">إلغاء</button>
                    <button type="submit" class="btn btn-primary rounded-pill px-4 border-0" style="background-color: var(--primary-color);">تأكيد التحصيل والسداد</button>
                </div>
            </form>
        </div>
    </div>
</div>

<!-- Modal: Record Supplier Repayment -->
<div class="modal fade" id="supplierPaymentModal" tabindex="-1" aria-labelledby="supplierPaymentModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content border-0 shadow-lg" style="background-color: var(--card-bg);">
            <form action="{{ route('admin.debts.supplier-payment') }}" method="POST">
                @csrf
                <div class="modal-header border-0 pb-0">
                    <h5 class="modal-title fw-bold" id="supplierPaymentModalLabel"><i class="fa-solid fa-money-bill-transfer text-success me-1"></i> تسجيل سداد لمورد</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body p-4">
                    <div class="mb-3">
                        <label for="supplier_id" class="form-label small fw-bold">المورد</label>
                        <select name="supplier_id" id="supplier_id" class="form-select" required style="border: 1px solid var(--border-color); color: var(--text-main); background-color: var(--card-bg);">
                            <option value="">اختر مورد دائن...</option>
                            @foreach($activeSuppliers as $as)
                            <option value="{{ $as->id }}" data-debt="{{ $as->debt }}">{{ $as->name }} (المديونية: {{ number_format($as->debt, 2) }} {{ $system_setting->currency }})</option>
                            @endforeach
                        </select>
                    </div>

                    <div class="mb-3 d-none text-center bg-light p-2 rounded border border-light-subtle" id="supplier-debt-alert">
                        <span class="text-muted small">إجمالي المديونية المطلوبة:</span>
                        <h4 class="fw-bold text-danger mb-0 font-monospace" id="lbl-supplier-debt">0.00 {{ $system_setting->currency }}</h4>
                    </div>

                    <div class="mb-3">
                        <label for="s_amount" class="form-label small fw-bold">المبلغ المسدد ({{ $system_setting->currency }}) <span class="text-danger">*</span></label>
                        <input type="number" step="0.01" min="0.01" name="amount" id="s_amount" class="form-control" required style="border: 1px solid var(--border-color); color: var(--text-main); background-color: var(--card-bg);">
                    </div>

                    <div class="row g-2 mb-3">
                        <div class="col-6">
                            <label for="s_payment_method" class="form-label small fw-bold">طريقة الدفع</label>
                            <select name="payment_method" id="s_payment_method" class="form-select" required style="border: 1px solid var(--border-color); color: var(--text-main); background-color: var(--card-bg);">
                                <option value="cash">نقدي</option>
                                <option value="card">شبكة / بطاقة</option>
                                <option value="bank_transfer">تحويل بنكي</option>
                            </select>
                        </div>
                        <div class="col-6">
                            <label for="s_payment_date" class="form-label small fw-bold">تاريخ السداد</label>
                            <input type="datetime-local" name="payment_date" id="s_payment_date" class="form-control" value="{{ now()->format('Y-m-d\TH:i') }}" required style="border: 1px solid var(--border-color); color: var(--text-main); background-color: var(--card-bg);">
                        </div>
                    </div>

                    <div class="mb-0">
                        <label for="s_notes" class="form-label small fw-bold">ملاحظات / تفاصيل</label>
                        <textarea name="notes" id="s_notes" rows="2" class="form-control" placeholder="تفاصيل سداد أو رقم الحوالة الصادرة..." style="border: 1px solid var(--border-color); color: var(--text-main); background-color: var(--card-bg);"></textarea>
                    </div>
                </div>
                <div class="modal-footer border-0">
                    <button type="button" class="btn btn-outline-secondary rounded-pill px-4" data-bs-dismiss="modal">إلغاء</button>
                    <button type="submit" class="btn btn-success rounded-pill px-4 border-0" style="background-color: #10b981;">تأكيد الدفع والتسجيل</button>
                </div>
            </form>
        </div>
    </div>
</div>
@endsection

@section('scripts')
<script>
    $(document).ready(function() {
        const systemCurrency = "{{ $system_setting->currency }}";
        
        // Tab preservation on page reload
        const activeTab = localStorage.getItem('activeDebtTab');
        if (activeTab) {
            const triggerEl = document.querySelector(`#debtTabs button[id="${activeTab}"]`);
            if (triggerEl) {
                bootstrap.Tab.getOrCreateInstance(triggerEl).show();
            }
        }
        
        const tabElList = document.querySelectorAll('#debtTabs button');
        tabElList.forEach(tabEl => {
            tabEl.addEventListener('shown.bs.tab', event => {
                localStorage.setItem('activeDebtTab', event.target.id);
            });
        });

        // Quick Repayment Buttons (Customer)
        $(document).on('click', '.btn-pay-debt', function() {
            const id = $(this).data('id');
            const name = $(this).data('name');
            const debt = parseFloat($(this).data('debt')) || 0;

            const modal = $('#customerPaymentModal');
            modal.find('#customer_id').val(id).trigger('change');
            modal.find('#c_amount').val(debt.toFixed(2));
            modal.find('#c_amount').attr('max', debt.toFixed(2));

            new bootstrap.Modal(document.getElementById('customerPaymentModal')).show();
        });

        // Quick Repayment Buttons (Supplier)
        $(document).on('click', '.btn-pay-supplier', function() {
            const id = $(this).data('id');
            const name = $(this).data('name');
            const debt = parseFloat($(this).data('debt')) || 0;

            const modal = $('#supplierPaymentModal');
            modal.find('#supplier_id').val(id).trigger('change');
            modal.find('#s_amount').val(debt.toFixed(2));
            modal.find('#s_amount').attr('max', debt.toFixed(2));

            new bootstrap.Modal(document.getElementById('supplierPaymentModal')).show();
        });

        // Dynamic debt label inside Customer Payment modal
        $('#customer_id').change(function() {
            const opt = $(this).find('option:selected');
            const debt = parseFloat(opt.data('debt'));
            const container = $('#customer-debt-alert');
            const lbl = $('#lbl-customer-debt');
            const amountInput = $('#c_amount');

            if (opt.val() && debt > 0) {
                lbl.text(debt.toLocaleString('en-US', { minimumFractionDigits: 2, maximumFractionDigits: 2 }) + ' ' + systemCurrency);
                container.removeClass('d-none');
                amountInput.val(debt.toFixed(2));
                amountInput.attr('max', debt.toFixed(2));
            } else {
                container.addClass('d-none');
                amountInput.val('');
                amountInput.removeAttr('max');
            }
        });

        // Dynamic debt label inside Supplier Payment modal
        $('#supplier_id').change(function() {
            const opt = $(this).find('option:selected');
            const debt = parseFloat(opt.data('debt'));
            const container = $('#supplier-debt-alert');
            const lbl = $('#lbl-supplier-debt');
            const amountInput = $('#s_amount');

            if (opt.val() && debt > 0) {
                lbl.text(debt.toLocaleString('en-US', { minimumFractionDigits: 2, maximumFractionDigits: 2 }) + ' ' + systemCurrency);
                container.removeClass('d-none');
                amountInput.val(debt.toFixed(2));
                amountInput.attr('max', debt.toFixed(2));
            } else {
                container.addClass('d-none');
                amountInput.val('');
                amountInput.removeAttr('max');
            }
        });
    });
</script>
@endsection

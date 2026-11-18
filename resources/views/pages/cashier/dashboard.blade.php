@extends('layouts.cashier.app')

@section('title', 'الرئيسية | بوابة الصراف')

@section('content')
<div class="row g-4">
    <!-- Header Page Info -->
    <div class="col-12 d-flex flex-column flex-sm-row justify-content-between align-items-start align-items-sm-center gap-3">
        <div>
            <h3 class="fw-bold mb-1" style="color: var(--text-main);">لوحة تحكم الوردية</h3>
            <p class="text-muted small mb-0">متابعة حالة وردية الصندوق الحالية، وإجراء عمليات فتح وإغلاق الصندوق اليومي.</p>
        </div>
        <div>
            @if($openShift)
                <span class="badge bg-success-subtle text-success border border-success px-3 py-2 rounded-pill fw-bold" style="font-size: 0.85rem;">
                    <i class="fa-solid fa-circle-check me-1"></i> الوردية مفتوحة (نشطة)
                </span>
            @else
                <span class="badge bg-danger-subtle text-danger border border-danger px-3 py-2 rounded-pill fw-bold" style="font-size: 0.85rem;">
                    <i class="fa-solid fa-circle-xmark me-1"></i> الوردية مغلقة
                </span>
            @endif
        </div>
    </div>

    @if(!$openShift)
    <!-- CASE: SHIFT IS CLOSED -> SHOW OPEN SHIFT FORM -->
    <div class="col-12 col-lg-8 mx-auto">
        <div class="card border-0 shadow-sm rounded-4 p-4 p-md-5" style="background-color: var(--card-bg); transition: all 0.3s;">
            <div class="text-center mb-4">
                <div class="bg-danger-subtle text-danger rounded-circle d-inline-flex align-items-center justify-content-center mb-3" style="width: 80px; height: 80px;">
                    <i class="fa-solid fa-lock fs-1"></i>
                </div>
                <h4 class="fw-bold text-main">وردية الصندوق مغلقة حالياً</h4>
                <p class="text-muted small">يجب فتح وردية عمل جديدة وإدخال رصيد الافتتاح النقدي بالصندوق لتتمكن من استخدام شاشة البيع POS.</p>
            </div>

            <hr class="opacity-10 my-4">

            <form action="{{ route('cashier.shift.open') }}" method="POST">
                @csrf
                <div class="mb-4">
                    <label for="opening_balance" class="form-label fw-bold text-main">رصيد الافتتاح النقدي (كاش بالصندوق) <span class="text-danger">*</span></label>
                    <div class="input-group">
                        <span class="input-group-text bg-light text-muted border-end-0" style="border: 1px solid var(--border-color); border-radius: 12px 0 0 12px;"><i class="fa-solid fa-money-bill-wave"></i></span>
                        <input type="number" step="0.01" name="opening_balance" id="opening_balance" class="form-control form-control-lg fw-bold" placeholder="0.00" value="{{ old('opening_balance', '0') }}" style="border: 1px solid var(--border-color); border-radius: 0 12px 12px 0; background-color: var(--bg-light); color: var(--text-main);" required>
                        <span class="input-group-text bg-light text-muted" style="border: 1px solid var(--border-color); border-radius: 0 12px 12px 0; border-right: 0;">{{ $system_setting->currency }}</span>
                    </div>
                    <div class="form-text small text-muted mt-2">قم بجر الصندوق وعدّ النقدية المتوفرة بداخل الدرج قبل البدء بالعمل وإدخال المبلغ هنا كـ رصيد بداية الوردية.</div>
                </div>

                <div class="mb-4">
                    <label for="notes" class="form-label fw-bold text-main">ملاحظات الافتتاح (اختياري)</label>
                    <textarea name="notes" id="notes" rows="3" class="form-control" placeholder="اكتب أي ملاحظات تتعلق بحالة الصندوق أو العجز والفروقات السابقة إن وجدت..." style="border: 1px solid var(--border-color); border-radius: 12px; background-color: var(--bg-light); color: var(--text-main); font-size: 0.9rem;"></textarea>
                </div>

                <button type="submit" class="btn btn-success btn-lg w-100 py-3 rounded-pill fw-bold border-0 shadow-sm" style="background-color: #10b981; transition: all 0.2s;">
                    <i class="fa-solid fa-key me-2"></i> فتح الوردية وبدء عمليات البيع
                </button>
            </form>
        </div>
    </div>
    @else
    <!-- CASE: SHIFT IS OPEN -> SHOW STATISTICS & CLOSE SHIFT FORM -->
    <div class="col-12 col-lg-8">
        <div class="row g-4">
            <!-- Stats Grid -->
            <div class="col-12">
                <div class="card border-0 shadow-sm rounded-4 p-4" style="background-color: var(--card-bg);">
                    <h5 class="fw-bold mb-3 text-main"><i class="fa-solid fa-info-circle text-primary me-2"></i>معلومات الوردية النشطة</h5>
                    <div class="row g-3">
                        <div class="col-6 col-md-3">
                            <div class="bg-light p-3 rounded-3 border text-center">
                                <span class="text-muted d-block small mb-1">وقت الافتتاح</span>
                                <span class="fw-bold text-main d-block" style="font-size: 0.9rem;">{{ $openShift->opened_at->format('Y-m-d') }}</span>
                                <span class="fw-bold text-primary d-block" style="font-size: 0.85rem;">{{ $openShift->opened_at->format('h:i A') }}</span>
                            </div>
                        </div>
                        <div class="col-6 col-md-3">
                            <div class="bg-light p-3 rounded-3 border text-center">
                                <span class="text-muted d-block small mb-1">رصيد الافتتاح</span>
                                <span class="fw-bold text-main d-block fs-5">{{ number_format($openShift->opening_balance, 2) }}</span>
                                <span class="text-muted small">{{ $system_setting->currency }}</span>
                            </div>
                        </div>
                        <div class="col-6 col-md-3">
                            <div class="bg-light p-3 rounded-3 border text-center">
                                <span class="text-muted d-block small mb-1">إجمالي المبيعات</span>
                                <span class="fw-bold text-success d-block fs-5">{{ number_format($stats['total_sales_amount'], 2) }}</span>
                                <span class="text-muted small">{{ $stats['total_sales_count'] }} فواتير</span>
                            </div>
                        </div>
                        <div class="col-6 col-md-3">
                            <div class="bg-light p-3 rounded-3 border text-center" style="border: 1px dashed #10b981 !important;">
                                <span class="text-muted d-block small mb-1">الرصيد النقدي المتوقع</span>
                                <span class="fw-bold text-success d-block fs-5">{{ number_format($stats['expected_cash'], 2) }}</span>
                                <span class="text-muted small">{{ $system_setting->currency }}</span>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Detailed Payments breakdown -->
            <div class="col-12">
                <div class="card border-0 shadow-sm rounded-4 p-4" style="background-color: var(--card-bg);">
                    <h5 class="fw-bold mb-3 text-main"><i class="fa-solid fa-list text-primary me-2"></i>تفصيل المبيعات المحصلة خلال الوردية</h5>
                    <div class="table-responsive">
                        <table class="table table-hover align-middle mb-0">
                            <thead>
                                <tr class="text-muted small">
                                    <th>طريقة الدفع</th>
                                    <th class="text-center">عدد العمليات</th>
                                    <th class="text-end">المبلغ المحصل</th>
                                    <th class="text-end">التأثير على نقدية الصندوق (كاش)</th>
                                </tr>
                            </thead>
                            <tbody>
                                <tr>
                                    <td><span class="fw-semibold text-main"><i class="fa-solid fa-money-bill-wave text-success me-2"></i>نقدي (Cash)</span></td>
                                    <td class="text-center">-</td>
                                    <td class="text-end text-main fw-bold">{{ number_format($stats['cash_sales_amount'], 2) }} {{ $system_setting->currency }}</td>
                                    <td class="text-end text-success fw-bold">+{{ number_format($stats['cash_sales_amount'], 2) }} {{ $system_setting->currency }}</td>
                                </tr>
                                <tr>
                                    <td><span class="fw-semibold text-main"><i class="fa-solid fa-credit-card text-primary me-2"></i>بطاقة (Card)</span></td>
                                    <td class="text-center">-</td>
                                    <td class="text-end text-main fw-bold">{{ number_format($stats['card_sales_amount'], 2) }} {{ $system_setting->currency }}</td>
                                    <td class="text-end text-muted">0.00 {{ $system_setting->currency }} (إلكتروني)</td>
                                </tr>
                                <tr>
                                    <td><span class="fw-semibold text-main"><i class="fa-solid fa-exchange-alt text-info me-2"></i>دفع متعدد (Split)</span></td>
                                    <td class="text-center">-</td>
                                    <td class="text-end text-main fw-bold">{{ number_format($stats['split_sales_amount'], 2) }} {{ $system_setting->currency }}</td>
                                    <td class="text-end text-success fw-bold">+{{ number_format($stats['cash_collected'] - $stats['cash_sales_amount'] - $stats['debt_sales_amount'] > 0 ? $stats['cash_collected'] - $stats['cash_sales_amount'] - $stats['debt_sales_amount'] : 0, 2) }} {{ $system_setting->currency }} (جزء نقدي)</td>
                                </tr>
                                <tr>
                                    <td><span class="fw-semibold text-main"><i class="fa-solid fa-file-invoice-dollar text-warning me-2"></i>آجل (Debt)</span></td>
                                    <td class="text-center">-</td>
                                    <td class="text-end text-main fw-bold">{{ number_format($stats['debt_sales_amount'], 2) }} {{ $system_setting->currency }}</td>
                                    <td class="text-end text-success fw-bold">+{{ number_format($stats['debt_sales_amount'] > 0 ? $stats['cash_collected'] - $stats['cash_sales_amount'] - ($stats['split_sales_amount'] > 0 ? $stats['cash_collected'] - $stats['cash_sales_amount'] : 0) : 0, 2) }} {{ $system_setting->currency }} (الدفعة المقدمة إن وجدت)</td>
                                </tr>
                                <tr class="table-light">
                                    <td><strong class="text-main">مجموع نقدية الصندوق المضافة</strong></td>
                                    <td class="text-center">-</td>
                                    <td class="text-end">-</td>
                                    <td class="text-end text-primary fw-bold fs-6">+{{ number_format($stats['cash_collected'], 2) }} {{ $system_setting->currency }}</td>
                                </tr>
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Close Shift Form -->
    <div class="col-12 col-lg-4">
        <div class="card border-0 shadow-sm rounded-4 p-4 h-100" style="background-color: var(--card-bg);">
            <div class="d-flex align-items-center gap-2 mb-3">
                <div class="bg-danger-subtle text-danger rounded-circle d-flex align-items-center justify-content-center" style="width: 45px; height: 45px;">
                    <i class="fa-solid fa-vault"></i>
                </div>
                <h5 class="fw-bold mb-0 text-main">إغلاق الوردية والتحقق</h5>
            </div>

            <p class="text-muted small">قم بجر نقدية الصندوق حالياً، وعدّ المبالغ المتوفرة يدوياً بدقة وسجلها لمطابقتها مع الحسابات الإلكترونية.</p>

            <hr class="opacity-10 my-3">

            <form action="{{ route('cashier.shift.close') }}" method="POST">
                @csrf
                <div class="mb-3">
                    <label for="actual_balance" class="form-label fw-bold text-main">المبلغ الفعلي في الصندوق (الكاش الفعلي) <span class="text-danger">*</span></label>
                    <div class="input-group">
                        <span class="input-group-text bg-light text-muted border-end-0" style="border: 1px solid var(--border-color); border-radius: 12px 0 0 12px;"><i class="fa-solid fa-calculator"></i></span>
                        <input type="number" step="0.01" name="actual_balance" id="actual_balance" class="form-control form-control-lg fw-bold" placeholder="0.00" style="border: 1px solid var(--border-color); border-radius: 0 12px 12px 0; background-color: var(--bg-light); color: var(--text-main);" required>
                        <span class="input-group-text bg-light text-muted" style="border: 1px solid var(--border-color); border-radius: 0 12px 12px 0; border-right: 0;">{{ $system_setting->currency }}</span>
                    </div>
                </div>

                <div class="mb-4">
                    <label for="close_notes" class="form-label fw-bold text-main">ملاحظات الإغلاق (اختياري)</label>
                    <textarea name="notes" id="close_notes" rows="4" class="form-control" placeholder="اكتب تفاصيل الفروقات (إن وجدت)، أو أسباب العجز، أو أي ملاحظات أخرى بخصوص النقدية..." style="border: 1px solid var(--border-color); border-radius: 12px; background-color: var(--bg-light); color: var(--text-main); font-size: 0.9rem;"></textarea>
                </div>

                <button type="submit" class="btn btn-danger btn-lg w-100 py-3 rounded-pill fw-bold border-0 shadow-sm mt-auto" style="background-color: #ef4444; transition: all 0.2s;" onclick="return confirm('هل أنت متأكد من رغبتك في إغلاق الوردية الحالية وتسوية الحسابات؟ لا يمكن التراجع عن هذا الإجراء.')">
                    <i class="fa-solid fa-lock me-2"></i> تسليم الصندوق وإغلاق الوردية
                </button>
            </form>
        </div>
    </div>

    <!-- Recent Sales Table -->
    <div class="col-12 mt-4">
        <div class="card border-0 shadow-sm rounded-4 p-4" style="background-color: var(--card-bg);">
            <div class="d-flex justify-content-between align-items-center mb-3">
                <h5 class="fw-bold mb-0 text-main"><i class="fa-solid fa-history text-primary me-2"></i>أحدث الفواتير التي تمت في هذه الوردية</h5>
                <a href="{{ route('cashier.pos.index') }}" class="btn btn-sm btn-outline-primary rounded-pill px-3">
                    <i class="fa-solid fa-plus me-1"></i>فاتورة جديدة
                </a>
            </div>

            <div class="table-responsive">
                <table class="table table-hover align-middle mb-0 text-nowrap">
                    <thead>
                        <tr class="text-muted small">
                            <th>رقم الفاتورة</th>
                            <th>العميل</th>
                            <th>طريقة الدفع</th>
                            <th class="text-end">المجموع الفرعي</th>
                            <th class="text-end">الخصم</th>
                            <th class="text-end">الضريبة (15%)</th>
                            <th class="text-end">المجموع الكلي</th>
                            <th class="text-center">الوقت</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($recentSales as $sale)
                        <tr>
                            <td><strong class="text-primary">{{ $sale->invoice_number }}</strong></td>
                            <td>
                                @if($sale->customer)
                                    <span class="text-main fw-semibold">{{ $sale->customer->name }}</span>
                                    <span class="text-muted d-block small" style="font-size: 0.75rem;">{{ $sale->customer->phone }}</span>
                                @else
                                    <span class="text-muted italic">عميل نقدي</span>
                                @endif
                            </td>
                            <td>
                                @if($sale->payment_method === 'cash')
                                    <span class="badge bg-success-subtle text-success px-2 py-1 rounded"><i class="fa-solid fa-money-bill-wave me-1"></i>نقدي</span>
                                @elseif($sale->payment_method === 'card')
                                    <span class="badge bg-primary-subtle text-primary px-2 py-1 rounded"><i class="fa-solid fa-credit-card me-1"></i>بطاقة</span>
                                @elseif($sale->payment_method === 'split')
                                    <span class="badge bg-info-subtle text-info px-2 py-1 rounded"><i class="fa-solid fa-exchange-alt me-1"></i>متعدد</span>
                                @elseif($sale->payment_method === 'debt')
                                    <span class="badge bg-warning-subtle text-warning px-2 py-1 rounded"><i class="fa-solid fa-file-invoice-dollar me-1"></i>آجل</span>
                                @endif
                            </td>
                            <td class="text-end text-main">{{ number_format($sale->subtotal, 2) }} {{ $system_setting->currency }}</td>
                            <td class="text-end text-danger">{{ number_format($sale->discount_amount, 2) }} {{ $system_setting->currency }}</td>
                            <td class="text-end text-main">{{ number_format($sale->tax_amount, 2) }} {{ $system_setting->currency }}</td>
                            <td class="text-end text-success fw-bold">{{ number_format($sale->total_amount, 2) }} {{ $system_setting->currency }}</td>
                            <td class="text-center text-muted small">{{ $sale->created_at->format('h:i A') }}</td>
                        </tr>
                        @empty
                        <tr>
                            <td colspan="8" class="text-center py-4 text-muted">
                                <i class="fa-regular fa-folder-open d-block fs-3 mb-2"></i>
                                لم يتم تسجيل أي عمليات بيع في هذه الوردية حتى الآن.
                            </td>
                        </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>
    @endif
</div>
@endsection

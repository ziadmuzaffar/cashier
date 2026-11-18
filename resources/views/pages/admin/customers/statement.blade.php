@extends('layouts.admin.app')

@section('title', 'كشف حساب العميل | نظام كاشير الذكي')

@section('content')
<div class="row">
    <div class="col-12">
        
        <!-- Printable Header (Hidden in Screen view, shown only in Print) -->
        <div class="print-header d-none">
            <div class="text-center mb-4">
                <h2 class="fw-bold mb-1">كشف حساب عميل تفصيلي</h2>
                <h4 class="text-primary fw-bold">{{ $customer->name }}</h4>
                <p class="text-muted small">تم التوليد في: {{ now()->format('Y-m-d H:i') }}</p>
            </div>
            <div class="row border-top border-bottom py-3 mb-4 g-3">
                <div class="col-6">
                    <h6 class="fw-bold mb-2">معلومات العميل:</h6>
                    <div class="small">
                        <strong>رقم الجوال:</strong> {{ $customer->phone ?? '-' }}<br>
                        <strong>البريد الإلكتروني:</strong> {{ $customer->email ?? '-' }}<br>
                        <strong>العنوان:</strong> {{ $customer->address ?? '-' }}<br>
                    </div>
                </div>
                <div class="col-6 text-end">
                    <h6 class="fw-bold mb-2">معلومات التقرير:</h6>
                    <div class="small">
                        <strong>تاريخ التقرير:</strong> {{ now()->format('Y-m-d') }}<br>
                        @if($startDate || $endDate)
                            <strong>الفترة المحددة:</strong> 
                            @if($startDate) من {{ $startDate }}@endif
                            @if($endDate) إلى {{ $endDate }}@endif
                            <br>
                        @else
                            <strong>الفترة المحددة:</strong> كل العمليات<br>
                        @endif
                        <strong>حالة الدفع:</strong> 
                        @if($paymentStatus === 'paid')
                            مدفوع بالكامل
                        @elseif($paymentStatus === 'unpaid')
                            غير مدفوع / آجل
                        @elseif($paymentStatus === 'partial')
                            مدفوع جزئياً
                        @else
                            الكل
                        @endif
                    </div>
                </div>
            </div>
        </div>

        <!-- Page Header (Screen view only) -->
        <div class="page-header d-flex justify-content-between align-items-center mt-2 mb-4 no-print">
            <div>
                <h1>كشف حساب العميل: {{ $customer->name }}</h1>
                <p class="text-muted">عرض تفصيلي لفواتير المبيعات، المدفوعات المسجلة، والرصيد المتبقي المستحق على العميل.</p>
            </div>
            <div class="d-flex gap-2">
                <a href="{{ route('admin.customers.show', $customer) }}" class="btn btn-outline-secondary rounded-pill px-4">
                    <i class="fa-solid fa-arrow-right me-1"></i> ملف العميل
                </a>
                <button onclick="window.print()" class="btn btn-success rounded-pill px-4 border-0" style="background-color: #10b981;">
                    <i class="fa-solid fa-print me-1"></i> طباعة كشف الحساب
                </button>
            </div>
        </div>

        <!-- Filters Section (Screen view only) -->
        <div class="card border-0 shadow-sm mb-4 no-print">
            <div class="card-header bg-transparent border-0 pt-4 px-4 pb-0">
                <h5 class="fw-bold mb-0 text-main"><i class="fa-solid fa-filter me-1 text-primary"></i> تصفية وتحديد الفترة</h5>
            </div>
            <div class="card-body p-4">
                <form action="{{ route('admin.customers.statement', $customer) }}" method="GET" class="row g-3">
                    <div class="col-12 col-md-3">
                        <label for="start_date" class="form-label small fw-bold">من تاريخ</label>
                        <input type="date" name="start_date" id="start_date" class="form-control" value="{{ $startDate }}" style="border: 1px solid var(--border-color); color: var(--text-main); background-color: var(--card-bg);">
                    </div>
                    <div class="col-12 col-md-3">
                        <label for="end_date" class="form-label small fw-bold">إلى تاريخ</label>
                        <input type="date" name="end_date" id="end_date" class="form-control" value="{{ $endDate }}" style="border: 1px solid var(--border-color); color: var(--text-main); background-color: var(--card-bg);">
                    </div>
                    <div class="col-12 col-md-3">
                        <label for="payment_status" class="form-label small fw-bold">حالة دفع الفواتير</label>
                        <select name="payment_status" id="payment_status" class="form-select" style="border: 1px solid var(--border-color); color: var(--text-main); background-color: var(--card-bg);">
                            <option value="all" {{ $paymentStatus == 'all' ? 'selected' : '' }}>الكل</option>
                            <option value="paid" {{ $paymentStatus == 'paid' ? 'selected' : '' }}>مدفوع بالكامل</option>
                            <option value="unpaid" {{ $paymentStatus == 'unpaid' ? 'selected' : '' }}>غير مدفوع / آجل</option>
                            <option value="partial" {{ $paymentStatus == 'partial' ? 'selected' : '' }}>مدفوع جزئياً</option>
                        </select>
                    </div>
                    <div class="col-12 col-md-3 d-flex align-items-end gap-2">
                        <button type="submit" class="btn btn-primary w-100 py-2 rounded-3 border-0" style="background-color: var(--primary-color);">
                            تطبيق التصفية
                        </button>
                        <a href="{{ route('admin.customers.statement', $customer) }}" class="btn btn-outline-secondary w-100 py-2 rounded-3">
                            إعادة تعيين
                        </a>
                    </div>
                </form>
            </div>
        </div>

        <!-- Summary Stats Cards -->
        <div class="row g-4 mb-4">
            <!-- Total Sales -->
            <div class="col-12 col-md-4">
                <div class="card border-0 shadow-sm h-100" style="border-right: 4px solid var(--primary-color) !important;">
                    <div class="card-body p-4 d-flex align-items-center gap-3">
                        <div class="rounded-circle d-flex align-items-center justify-content-center" style="width: 50px; height: 50px; background-color: rgba(79, 70, 229, 0.08); color: var(--primary-color);">
                            <i class="fa-solid fa-cart-shopping fs-4"></i>
                        </div>
                        <div>
                            <span class="text-muted small d-block mb-1">إجمالي مشتريات العميل</span>
                            <h4 class="fw-bold mb-0 text-main font-monospace">{{ number_format($totalSales, 2) }} {{ $system_setting->currency }}</h4>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Total Paid -->
            <div class="col-12 col-md-4">
                <div class="card border-0 shadow-sm h-100" style="border-right: 4px solid #10b981 !important;">
                    <div class="card-body p-4 d-flex align-items-center gap-3">
                        <div class="rounded-circle d-flex align-items-center justify-content-center" style="width: 50px; height: 50px; background-color: rgba(16, 185, 129, 0.08); color: #10b981;">
                            <i class="fa-solid fa-circle-check fs-4"></i>
                        </div>
                        <div>
                            <span class="text-muted small d-block mb-1">إجمالي المبالغ المدفوعة</span>
                            <h4 class="fw-bold mb-0 text-success font-monospace">{{ number_format($totalPaid, 2) }} {{ $system_setting->currency }}</h4>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Total Remaining / Debt -->
            <div class="col-12 col-md-4">
                <div class="card border-0 shadow-sm h-100" style="border-right: 4px solid #ef4444 !important;">
                    <div class="card-body p-4 d-flex align-items-center gap-3">
                        <div class="rounded-circle d-flex align-items-center justify-content-center" style="width: 50px; height: 50px; background-color: rgba(239, 68, 68, 0.08); color: #ef4444;">
                            <i class="fa-solid fa-receipt fs-4"></i>
                        </div>
                        <div>
                            <span class="text-muted small d-block mb-1">الرصيد المتبقي (الدين المستحق)</span>
                            <h4 class="fw-bold mb-0 text-danger font-monospace">{{ number_format($totalRemaining, 2) }} {{ $system_setting->currency }}</h4>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- Ledger Container: Sales & Payments unified chronologically -->
        <div class="card border-0 shadow-sm mb-4">
            <div class="card-header bg-transparent border-0 pt-4 px-4 pb-0 d-flex justify-content-between align-items-center">
                <h5 class="fw-bold mb-0 text-main">تفاصيل المعاملات المالية والفواتير</h5>
                <span class="badge rounded-pill bg-light text-primary border px-3 py-2 small no-print">
                    عدد الفواتير: {{ $sales->count() }}
                </span>
            </div>
            <div class="card-body p-4">
                <div class="table-responsive">
                    <table class="table align-middle table-hover table-bordered-print">
                        <thead class="table-light">
                            <tr>
                                <th>الرقم المرجعي</th>
                                <th>التاريخ والوقت</th>
                                <th>البيان / نوع العملية</th>
                                <th class="text-end">قيمة الفاتورة</th>
                                <th class="text-end">المدفوع</th>
                                <th class="text-end text-danger">المتبقي (الدين)</th>
                                <th>حالة الدفع</th>
                            </tr>
                        </thead>
                        <tbody>
                            @php
                                $ledger = collect();
                                foreach($sales as $s) {
                                    $ledger->push([
                                        'ref' => '#' . $s->invoice_number,
                                        'date' => $s->created_at,
                                        'type' => 'فاتورة مبيعات',
                                        'type_class' => 'text-primary',
                                        'total' => $s->total_amount,
                                        'paid' => $s->amount_paid,
                                        'remaining' => $s->total_amount - $s->amount_paid,
                                        'status' => $s->payment_status,
                                        'route' => route('admin.sales.show', $s)
                                    ]);
                                }
                                foreach($payments as $p) {
                                    $ledger->push([
                                        'ref' => 'PAY-' . str_pad($p->id, 5, '0', STR_PAD_LEFT),
                                        'date' => $p->payment_date,
                                        'type' => 'دفعة سداد من العميل (' . ($p->payment_method === 'cash' ? 'نقدي' : ($p->payment_method === 'card' ? 'شبكة' : 'تحويل')) . ')',
                                        'type_class' => 'text-success fw-bold',
                                        'total' => 0.00,
                                        'paid' => $p->amount,
                                        'remaining' => 0.00,
                                        'status' => 'payment_log',
                                        'route' => null
                                    ]);
                                }
                                // Sort by date latest first
                                $ledger = $ledger->sortByDesc('date');
                            @endphp

                            @forelse($ledger as $item)
                            <tr>
                                <td class="fw-bold text-main">{{ $item['ref'] }}</td>
                                <td>{{ $item['date']->format('Y-m-d H:i') }}</td>
                                <td class="{{ $item['type_class'] }}">
                                    @if($item['route'])
                                        <a href="{{ $item['route'] }}" class="text-decoration-none {{ $item['type_class'] }}">{{ $item['type'] }}</a>
                                    @else
                                        {{ $item['type'] }}
                                    @endif
                                </td>
                                <td class="text-end font-monospace">{{ $item['total'] > 0 ? number_format($item['total'], 2) : '-' }}</td>
                                <td class="text-end text-success fw-bold font-monospace">{{ number_format($item['paid'], 2) }}</td>
                                <td class="text-end text-danger fw-bold font-monospace">{{ $item['remaining'] > 0 ? number_format($item['remaining'], 2) : '-' }}</td>
                                <td>
                                    @if($item['status'] === 'paid')
                                    <span class="badge bg-success-subtle text-success border border-success-subtle rounded-pill px-3 py-1">مدفوع كامل</span>
                                    @elseif($item['status'] === 'partial')
                                    <span class="badge bg-warning-subtle text-warning border border-warning-subtle rounded-pill px-3 py-1">مدفوع جزئياً</span>
                                    @elseif($item['status'] === 'unpaid')
                                    <span class="badge bg-danger-subtle text-danger border border-danger-subtle rounded-pill px-3 py-1">غير مدفوع</span>
                                    @elseif($item['status'] === 'payment_log')
                                    <span class="badge bg-info-subtle text-info border border-info-subtle rounded-pill px-3 py-1">عملية تحصيل</span>
                                    @endif
                                </td>
                            </tr>
                            @empty
                            <tr>
                                <td colspan="7" class="text-center py-5 text-muted">
                                    لا توجد معاملات مالية مسجلة للعميل خلال هذه الفترة.
                                </td>
                            </tr>
                            @endforelse
                        </tbody>
                        @if($ledger->count() > 0)
                        <tfoot class="table-light fw-bold text-main border-top-2">
                            <tr>
                                <td colspan="3" class="text-center">المجموع الإجمالي للعمليات المصفاة</td>
                                <td class="text-end font-monospace text-primary" style="font-size: 1.05rem;">{{ number_format($totalSales, 2) }} {{ $system_setting->currency }}</td>
                                <td class="text-end font-monospace text-success" style="font-size: 1.05rem;">{{ number_format($totalPaid + $payments->sum('amount'), 2) }} {{ $system_setting->currency }}</td>
                                <td class="text-end font-monospace text-danger" style="font-size: 1.05rem;">{{ number_format($totalRemaining, 2) }} {{ $system_setting->currency }}</td>
                                <td></td>
                            </tr>
                        </tfoot>
                        @endif
                    </table>
                </div>
            </div>
        </div>

    </div>
</div>

<style>
    /* Styling improvements and print support */
    @media screen {
        .border-top-2 {
            border-top: 2px solid var(--border-color) !important;
        }
    }

    @media print {
        body {
            background-color: #ffffff !important;
            color: #000000 !important;
            font-size: 11px !important;
            direction: rtl !important;
        }
        
        #sidebar-wrapper,
        .navbar,
        .sidebar-overlay,
        .no-print,
        .page-header .d-flex,
        form,
        footer,
        script {
            display: none !important;
        }

        #page-content-wrapper {
            margin: 0 !important;
            padding: 0 !important;
            width: 100% !important;
            background: #ffffff !important;
        }

        .container-fluid {
            padding: 0 !important;
            margin: 0 !important;
        }

        .print-header {
            display: block !important;
        }

        .card {
            border: none !important;
            box-shadow: none !important;
            background-color: transparent !important;
            padding: 0 !important;
            margin-bottom: 20px !important;
        }

        .card-body {
            padding: 0 !important;
        }

        .card-header {
            padding-left: 0 !important;
            padding-right: 0 !important;
            border-bottom: 1px solid #333 !important;
            margin-bottom: 15px !important;
        }

        .row {
            display: flex !important;
            flex-wrap: wrap !important;
            margin-right: -15px !important;
            margin-left: -15px !important;
        }

        .col-md-4 {
            flex: 0 0 33.333333% !important;
            max-width: 33.333333% !important;
            padding-right: 15px !important;
            padding-left: 15px !important;
        }

        .col-6 {
            flex: 0 0 50% !important;
            max-width: 50% !important;
            padding-right: 15px !important;
            padding-left: 15px !important;
        }

        .table-responsive {
            overflow: visible !important;
        }

        .table {
            width: 100% !important;
            border-collapse: collapse !important;
            margin-top: 15px !important;
        }

        .table th, .table td {
            border: 1px solid #111111 !important;
            padding: 6px 8px !important;
            color: #000000 !important;
            background-color: #ffffff !important;
        }

        .table-light {
            background-color: #f0f0f0 !important;
        }

        .table-bordered-print th, 
        .table-bordered-print td {
            border: 1px solid #666666 !important;
        }

        .badge {
            background-color: transparent !important;
            color: #000000 !important;
            border: 1px solid #333333 !important;
            font-weight: normal !important;
            padding: 2px 5px !important;
        }

        .text-success {
            color: #000000 !important;
        }

        .text-danger {
            color: #000000 !important;
            font-weight: bold !important;
        }

        .text-primary {
            color: #000000 !important;
        }
    }
</style>
@endsection

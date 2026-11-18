@extends('layouts.admin.app')

@section('title', 'كشف حساب المورد | نظام كاشير الذكي')

@section('content')
<div class="row">
    <div class="col-12">
        
        <!-- Printable Header (Hidden in Screen view, shown only in Print) -->
        <div class="print-header d-none">
            <div class="text-center mb-4">
                <h2 class="fw-bold mb-1">كشف حساب المورد</h2>
                <h4 class="text-primary fw-bold">{{ $supplier->name }}</h4>
                <p class="text-muted small">تم التوليد في: {{ now()->format('Y-m-d H:i') }}</p>
            </div>
            <div class="row border-top border-bottom py-3 mb-4 g-3">
                <div class="col-6">
                    <h6 class="fw-bold mb-2">معلومات المورد:</h6>
                    <div class="small">
                        <strong>اسم الشركة:</strong> {{ $supplier->company_name ?? 'مورد مستقل' }}<br>
                        <strong>الرقم الضريبي:</strong> {{ $supplier->vat_number ?? '-' }}<br>
                        <strong>رقم الهاتف:</strong> {{ $supplier->phone ?? '-' }}<br>
                        <strong>البريد الإلكتروني:</strong> {{ $supplier->email ?? '-' }}<br>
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
                            <strong>الفترة المحددة:</strong> كل الفواتير<br>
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
                <h1>كشف حساب المورد: {{ $supplier->name }}</h1>
                <p class="text-muted">عرض تفصيلي لفواتير المشتريات، المبالغ المدفوعة، والمبالغ المتبقية للشركة أو المورد.</p>
            </div>
            <div class="d-flex gap-2">
                <a href="{{ route('admin.suppliers.show', $supplier) }}" class="btn btn-outline-secondary rounded-pill px-4">
                    <i class="fa-solid fa-arrow-right me-1"></i> تفاصيل المورد
                </a>
                <button onclick="window.print()" class="btn btn-success rounded-pill px-4 border-0" style="background-color: #10b981;">
                    <i class="fa-solid fa-print me-1"></i> طباعة التقرير
                </button>
            </div>
        </div>

        <!-- Filters Section (Screen view only) -->
        <div class="card border-0 shadow-sm mb-4 no-print">
            <div class="card-header bg-transparent border-0 pt-4 px-4 pb-0">
                <h5 class="fw-bold mb-0 text-main"><i class="fa-solid fa-filter me-1 text-primary"></i> تصفية وتحديد الفترة</h5>
            </div>
            <div class="card-body p-4">
                <form action="{{ route('admin.suppliers.statement', $supplier) }}" method="GET" class="row g-3">
                    <div class="col-12 col-md-3">
                        <label for="start_date" class="form-label small fw-bold">من تاريخ</label>
                        <input type="date" name="start_date" id="start_date" class="form-control" value="{{ $startDate }}" style="border: 1px solid var(--border-color); color: var(--text-main); background-color: var(--card-bg);">
                    </div>
                    <div class="col-12 col-md-3">
                        <label for="end_date" class="form-label small fw-bold">إلى تاريخ</label>
                        <input type="date" name="end_date" id="end_date" class="form-control" value="{{ $endDate }}" style="border: 1px solid var(--border-color); color: var(--text-main); background-color: var(--card-bg);">
                    </div>
                    <div class="col-12 col-md-3">
                        <label for="payment_status" class="form-label small fw-bold">حالة الدفع</label>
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
                        <a href="{{ route('admin.suppliers.statement', $supplier) }}" class="btn btn-outline-secondary w-100 py-2 rounded-3">
                            إعادة تعيين
                        </a>
                    </div>
                </form>
            </div>
        </div>

        <!-- Summary Stats Cards -->
        <div class="row g-4 mb-4">
            <!-- Total Purchases -->
            <div class="col-12 col-md-4">
                <div class="card border-0 shadow-sm h-100" style="border-right: 4px solid var(--primary-color) !important;">
                    <div class="card-body p-4 d-flex align-items-center gap-3">
                        <div class="rounded-circle d-flex align-items-center justify-content-center" style="width: 50px; height: 50px; background-color: rgba(79, 70, 229, 0.08); color: var(--primary-color);">
                            <i class="fa-solid fa-cart-shopping fs-4"></i>
                        </div>
                        <div>
                            <span class="text-muted small d-block mb-1">إجمالي المشتريات</span>
                            <h4 class="fw-bold mb-0 text-main font-monospace">{{ number_format($totalPurchases, 2) }} {{ $system_setting->currency }}</h4>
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
                            <span class="text-muted small d-block mb-1">إجمالي المبالغ المتبقية (الدين)</span>
                            <h4 class="fw-bold mb-0 text-danger font-monospace">{{ number_format($totalRemaining, 2) }} {{ $system_setting->currency }}</h4>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- Detailed Statement Table Card -->
        <div class="card border-0 shadow-sm">
            <div class="card-header bg-transparent border-0 pt-4 px-4 pb-0 d-flex justify-content-between align-items-center">
                <h5 class="fw-bold mb-0 text-main">تفاصيل المعاملات المالية</h5>
                <span class="badge rounded-pill bg-light text-primary border px-3 py-2 small no-print">
                    عدد الفواتير: {{ $purchases->count() }}
                </span>
            </div>
            <div class="card-body p-4">
                <div class="table-responsive">
                    <table class="table align-middle table-hover table-bordered-print">
                        <thead class="table-light">
                            <tr>
                                <th>رقم الفاتورة</th>
                                <th>التاريخ</th>
                                <th>المستودع</th>
                                <th class="text-end">المجموع الفرعي</th>
                                <th class="text-end">الضريبة</th>
                                <th class="text-end">الإجمالي الكلي</th>
                                <th class="text-end">المدفوع</th>
                                <th class="text-end text-danger">المتبقي</th>
                                <th>حالة الدفع</th>
                                <th class="no-print">الخيارات</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse($purchases as $purchase)
                            <tr>
                                <td class="fw-bold text-main">#{{ $purchase->purchase_number }}</td>
                                <td>{{ $purchase->created_at->format('Y-m-d H:i') }}</td>
                                <td>{{ $purchase->warehouse->name ?? '-' }}</td>
                                <td class="text-end font-monospace">{{ number_format($purchase->subtotal, 2) }}</td>
                                <td class="text-end font-monospace">{{ number_format($purchase->tax_amount, 2) }}</td>
                                <td class="text-end fw-bold text-main font-monospace">{{ number_format($purchase->total_amount, 2) }} {{ $system_setting->currency }}</td>
                                <td class="text-end text-success fw-bold font-monospace">{{ number_format($purchase->amount_paid, 2) }}</td>
                                <td class="text-end text-danger fw-bold font-monospace">{{ number_format($purchase->total_amount - $purchase->amount_paid, 2) }}</td>
                                <td>
                                    @if($purchase->payment_status === 'paid')
                                    <span class="badge bg-success-subtle text-success border border-success-subtle rounded-pill px-3 py-1">مدفوع كامل</span>
                                    @elseif($purchase->payment_status === 'partial')
                                    <span class="badge bg-warning-subtle text-warning border border-warning-subtle rounded-pill px-3 py-1">مدفوع جزئياً</span>
                                    @else
                                    <span class="badge bg-danger-subtle text-danger border border-danger-subtle rounded-pill px-3 py-1">غير مدفوع</span>
                                    @endif
                                </td>
                                <td class="no-print">
                                    <a href="{{ route('admin.purchases.show', $purchase) }}" class="btn btn-sm btn-outline-primary rounded-pill px-3">
                                        عرض الفاتورة
                                    </a>
                                </td>
                            </tr>
                            @empty
                            <tr>
                                <td colspan="10" class="text-center py-5 text-muted">
                                    <div class="mb-2">
                                        <i class="fa-solid fa-file-invoice fs-1 opacity-20"></i>
                                    </div>
                                    <span>لا توجد معاملات مسجلة للمورد خلال هذه الفترة.</span>
                                </td>
                            </tr>
                            @endforelse
                        </tbody>
                        @if($purchases->count() > 0)
                        <tfoot class="table-light fw-bold text-main border-top-2">
                            <tr>
                                <td colspan="3" class="text-center">المجموع الإجمالي للعمليات المصفاة</td>
                                <td colspan="2" class="text-end"></td>
                                <td class="text-end font-monospace text-primary" style="font-size: 1.05rem;">{{ number_format($totalPurchases, 2) }} {{ $system_setting->currency }}</td>
                                <td class="text-end font-monospace text-success" style="font-size: 1.05rem;">{{ number_format($totalPaid, 2) }} {{ $system_setting->currency }}</td>
                                <td class="text-end font-monospace text-danger" style="font-size: 1.05rem;">{{ number_format($totalRemaining, 2) }} {{ $system_setting->currency }}</td>
                                <td colspan="2" class="no-print"></td>
                                <td class="d-none d-print-table-cell"></td>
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
        /* General layout overrides */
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

        /* Show the print-only header */
        .print-header {
            display: block !important;
        }

        /* Card and content format */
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

        /* Stats grid format */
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

        /* Tables */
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

        /* Badge printing overrides */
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

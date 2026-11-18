@extends('layouts.admin.app')

@section('title', 'تفاصيل جلسة الجرد | نظام كاشير الذكي')

@section('styles')
<style>
    @media print {
        #sidebar-wrapper,
        .navbar,
        .btn,
        .breadcrumb-wrapper,
        .alert,
        .page-header p,
        .no-print {
            display: none !important;
        }
        #page-content-wrapper {
            margin: 0 !important;
            padding: 0 !important;
            width: 100% !important;
        }
        .container-fluid {
            padding: 0 !important;
        }
        .card {
            border: none !important;
            box-shadow: none !important;
            background: transparent !important;
        }
        .card-body {
            padding: 0 !important;
        }
        body {
            background-color: white !important;
            color: black !important;
            font-size: 12pt;
        }
        .table {
            border-collapse: collapse !important;
            width: 100% !important;
        }
        .table th, .table td {
            border: 1px solid #000 !important;
            padding: 6px !important;
        }
        .print-header {
            display: block !important;
            margin-bottom: 2rem;
            text-align: center;
        }
    }
    .print-header {
        display: none;
    }
</style>
@endsection

@section('content')
<div class="row">
    <div class="col-12">

        <!-- Print Header (Only visible in Print) -->
        <div class="print-header">
            <h2 class="fw-bold">نظام الكاشير الذكي</h2>
            <h3>تقرير تسوية وجرد المستودع</h3>
            <hr>
        </div>

        <!-- Page Header -->
        <div class="page-header d-flex flex-column flex-sm-row justify-content-between align-items-start align-items-sm-center gap-3 mt-2 mb-4 no-print">
            <div>
                <h1>تفاصيل جلسة الجرد رقم #{{ $audit->id }}</h1>
                <p class="text-muted">مراجعة كميات النظام والكميات الفعلية والتسويات الناتجة عنها.</p>
            </div>
            <div class="d-flex gap-2">
                <button onclick="window.print()" class="btn btn-primary d-flex align-items-center gap-2 px-4 py-2 rounded-pill shadow-sm border-0" style="background-color: var(--primary-color);">
                    <i class="fa-solid fa-print fs-6"></i>
                    <span class="fw-bold">طباعة التقرير</span>
                </button>
                <a href="{{ route('admin.inventory.index') }}" class="btn btn-outline-secondary rounded-pill px-4">
                    العودة للوحة الجرد
                </a>
            </div>
        </div>

        <!-- Audit Metadata Card -->
        <div class="card border-0 shadow-sm mb-4">
            <div class="card-body p-4">
                <div class="row g-4">
                    
                    <!-- Main Details -->
                    <div class="col-md-6 border-end-md">
                        <h5 class="fw-bold text-main mb-3"><i class="fa-solid fa-circle-info text-muted me-1"></i> معلومات عامة</h5>
                        <div class="row g-3">
                            <div class="col-6">
                                <span class="text-muted small d-block">المستودع</span>
                                <strong class="text-main">{{ $audit->warehouse->name ?? '-' }}</strong>
                            </div>
                            <div class="col-6">
                                <span class="text-muted small d-block">تاريخ الجرد</span>
                                <strong class="text-main">{{ $audit->audit_date->format('Y/m/d') }}</strong>
                            </div>
                            <div class="col-6">
                                <span class="text-muted small d-block">مسؤول الجرد</span>
                                <strong class="text-main">{{ $audit->user->name ?? '-' }}</strong>
                            </div>
                            <div class="col-6">
                                <span class="text-muted small d-block">تاريخ التسجيل</span>
                                <strong class="text-main">{{ $audit->created_at->format('Y/m/d H:i') }}</strong>
                            </div>
                            <div class="col-12">
                                <span class="text-muted small d-block">ملاحظات الجلسة</span>
                                <p class="text-main mb-0">{{ $audit->notes ?? 'لا يوجد ملاحظات مسجلة.' }}</p>
                            </div>
                        </div>
                    </div>

                    <!-- Aggregates Metrics -->
                    <div class="col-md-6">
                        <h5 class="fw-bold text-main mb-3"><i class="fa-solid fa-calculator text-muted me-1"></i> ملخص التسويات والفروق</h5>
                        <div class="row g-3">
                            
                            <!-- Items Counted -->
                            <div class="col-sm-4 text-center">
                                <div class="bg-light p-3 rounded-3" style="background-color: var(--bg-light) !important;">
                                    <span class="text-muted small d-block mb-1">الأصناف المجرودة</span>
                                    <h4 class="fw-bold text-main mb-0">{{ number_format($audit->total_items_counted) }}</h4>
                                </div>
                            </div>

                            <!-- Discrepancy Units -->
                            <div class="col-sm-4 text-center">
                                <div class="bg-light p-3 rounded-3" style="background-color: var(--bg-light) !important;">
                                    <span class="text-muted small d-block mb-1">فارق الوحدات</span>
                                    @if($audit->total_discrepancy_qty > 0)
                                        <h4 class="fw-bold text-success mb-0">+{{ number_format($audit->total_discrepancy_qty) }}</h4>
                                    @elseif($audit->total_discrepancy_qty < 0)
                                        <h4 class="fw-bold text-danger mb-0">{{ number_format($audit->total_discrepancy_qty) }}</h4>
                                    @else
                                        <h4 class="fw-bold text-muted mb-0">0</h4>
                                    @endif
                                </div>
                            </div>

                            <!-- Discrepancy Value -->
                            <div class="col-sm-4 text-center">
                                <div class="bg-light p-3 rounded-3" style="background-color: var(--bg-light) !important;">
                                    <span class="text-muted small d-block mb-1">القيمة المالية (التكلفة)</span>
                                    @if($audit->total_discrepancy_value > 0)
                                        <h5 class="fw-bold text-success mb-0">+{{ number_format($audit->total_discrepancy_value, 2) }}</h5>
                                    @elseif($audit->total_discrepancy_value < 0)
                                        <h5 class="fw-bold text-danger mb-0">{{ number_format($audit->total_discrepancy_value, 2) }}</h5>
                                    @else
                                        <h5 class="fw-bold text-muted mb-0">0.00</h5>
                                    @endif
                                </div>
                            </div>

                        </div>
                    </div>

                </div>
            </div>
        </div>

        <!-- Audit Items Sheet -->
        <div class="card border-0 shadow-sm">
            <div class="card-header border-0 bg-transparent pt-4 px-4 pb-0">
                <h5 class="fw-bold text-main"><i class="fa-solid fa-list-check text-muted me-1"></i> قائمة الأصناف المفصلة للمطابقة والتسوية</h5>
            </div>
            <div class="card-body p-4">
                <div class="table-responsive">
                    <table class="table table-hover align-middle">
                        <thead class="table-light">
                            <tr>
                                <th>المنتج</th>
                                <th>الترميز (SKU)</th>
                                <th>التصنيف</th>
                                <th class="text-center">الكمية الدفترية</th>
                                <th class="text-center">الكمية الفعلية</th>
                                <th class="text-center">الفارق</th>
                                <th>سعر التكلفة</th>
                                <th>قيمة الفارق</th>
                                <th>ملاحظات الصنف</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach($audit->items as $item)
                                @php
                                    $prod = $item->product;
                                    $valDiff = $item->discrepancy * $item->cost_price;
                                @endphp
                                <tr>
                                    <td>
                                        <div class="d-flex align-items-center gap-2">
                                            <span class="fw-bold text-main">{{ $prod->name }}</span>
                                        </div>
                                    </td>
                                    <td class="text-muted">{{ $prod->sku }}</td>
                                    <td><span class="badge bg-light text-dark rounded-pill">{{ $prod->category->name ?? 'غير مصنف' }}</span></td>
                                    <td class="text-center fw-bold text-main">{{ number_format($item->book_quantity) }}</td>
                                    <td class="text-center fw-bold text-main">{{ number_format($item->physical_quantity) }}</td>
                                    <td class="text-center">
                                        @if($item->discrepancy > 0)
                                            <span class="badge bg-success bg-opacity-10 text-success rounded-pill px-2 fw-bold">+{{ number_format($item->discrepancy) }}</span>
                                        @elseif($item->discrepancy < 0)
                                            <span class="badge bg-danger bg-opacity-10 text-danger rounded-pill px-2 fw-bold">{{ number_format($item->discrepancy) }}</span>
                                        @else
                                            <span class="badge bg-light text-muted rounded-pill px-2 fw-bold">مطابق</span>
                                        @endif
                                    </td>
                                    <td class="text-muted">{{ number_format($item->cost_price, 2) }} {{ $currency_symbol }}</td>
                                    <td>
                                        @if($item->discrepancy > 0)
                                            <span class="text-success fw-bold">+{{ number_format($valDiff, 2) }} {{ $currency_symbol }}</span>
                                        @elseif($item->discrepancy < 0)
                                            <span class="text-danger fw-bold">{{ number_format($valDiff, 2) }} {{ $currency_symbol }}</span>
                                        @else
                                            <span class="text-muted">0.00 {{ $currency_symbol }}</span>
                                        @endif
                                    </td>
                                    <td class="text-muted small">{{ $item->notes ?? '-' }}</td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            </div>
        </div>

    </div>
</div>
@endsection

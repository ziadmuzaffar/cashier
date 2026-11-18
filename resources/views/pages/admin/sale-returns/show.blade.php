@extends('layouts.admin.app')

@section('title', 'تفاصيل مرتجع المبيعات | نظام كاشير الذكي')

@section('content')
<div class="row">
    <div class="col-12">
        <!-- Page Header -->
        <div class="page-header d-flex justify-content-between align-items-center mt-2 mb-4">
            <div>
                <h1>مرتجع مبيعات رقم: #{{ $saleReturn->return_number }}</h1>
                <p class="text-muted">عرض البيانات التفصيلية لفاتورة المرتجع وقيمة المبالغ المستردة.</p>
            </div>
            <div class="d-flex gap-2">
                <a href="{{ route('admin.sale-returns.index') }}" class="btn btn-outline-secondary rounded-pill px-4">
                    <i class="fa-solid fa-arrow-right me-1"></i> العودة للقائمة
                </a>
            </div>
        </div>

        <div class="row g-4">
            <!-- Left Info Panel -->
            <div class="col-12 col-md-4">
                <div class="card border-0 shadow-sm mb-4">
                    <div class="card-header bg-transparent border-0 pt-4 px-4 pb-0">
                        <h5 class="fw-bold mb-0">البيانات الأساسية</h5>
                    </div>
                    <div class="card-body p-4">
                        <div class="d-flex flex-column gap-3">
                            <div class="d-flex justify-content-between align-items-center">
                                <span class="text-muted small">رقم الفاتورة الأصلية</span>
                                <span class="fw-bold text-main">
                                    <a href="{{ route('admin.sales.show', $saleReturn->sale) }}" class="text-decoration-none text-primary">#{{ $saleReturn->sale->invoice_number }}</a>
                                </span>
                            </div>
                            <div class="d-flex justify-content-between align-items-center">
                                <span class="text-muted small">الفرع</span>
                                <span class="fw-bold text-main">{{ $saleReturn->sale->branch->name ?? '-' }}</span>
                            </div>
                            <div class="d-flex justify-content-between align-items-center">
                                <span class="text-muted small">المستودع</span>
                                <span class="fw-bold text-main">{{ $saleReturn->sale->warehouse->name ?? '-' }}</span>
                            </div>
                            <div class="d-flex justify-content-between align-items-center">
                                <span class="text-muted small">التاريخ</span>
                                <span class="fw-bold text-main">{{ $saleReturn->created_at->format('Y-m-d H:i') }}</span>
                            </div>
                            <div class="d-flex justify-content-between align-items-center">
                                <span class="text-muted small">الصراف المعالج</span>
                                <span class="fw-bold text-main">{{ $saleReturn->cashier->name }}</span>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Financial Card -->
                <div class="card border-0 shadow-sm bg-danger-subtle text-danger border border-danger-subtle">
                    <div class="card-body p-4">
                        <div class="d-flex justify-content-between mb-2">
                            <span class="text-danger-emphasis">المجموع الفرعي المسترد:</span>
                            <span class="fw-bold">{{ number_format($saleReturn->subtotal, 2) }} {{ $system_setting->currency }}</span>
                        </div>
                        <div class="d-flex justify-content-between mb-2">
                            <span class="text-danger-emphasis">الضريبة المستردة:</span>
                            <span class="fw-bold">{{ number_format($saleReturn->tax_amount, 2) }} {{ $system_setting->currency }}</span>
                        </div>
                        <hr>
                        <div class="d-flex justify-content-between">
                            <span class="h5 mb-0 fw-bold">إجمالي المبلغ المسترد:</span>
                            <span class="h5 mb-0 fw-bold text-danger">{{ number_format($saleReturn->total_refunded, 2) }} {{ $system_setting->currency }}</span>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Right Items Panel -->
            <div class="col-12 col-md-8">
                <div class="card border-0 shadow-sm">
                    <div class="card-header bg-transparent border-0 pt-4 px-4 pb-0">
                        <h5 class="fw-bold mb-0">المنتجات المرتجعة</h5>
                    </div>
                    <div class="card-body p-4">
                        <div class="table-responsive">
                            <table class="table align-middle">
                                <thead class="table-light">
                                    <tr>
                                        <th>المنتج</th>
                                        <th>سعر الوحدة</th>
                                        <th>الكمية المرتجعة</th>
                                        <th class="text-end">المجموع المسترد (+الضريبة)</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @foreach($saleReturn->items as $item)
                                    <tr>
                                        <td>
                                            <div class="fw-bold text-main">{{ $item->product->name ?? 'منتج غير معروف' }}</div>
                                        </td>
                                        <td>{{ number_format($item->unit_price, 2) }} {{ $system_setting->currency }}</td>
                                        <td class="fw-bold text-danger">{{ $item->quantity_returned }}</td>
                                        <td class="text-end fw-bold text-danger">
                                            {{ number_format($item->total, 2) }} {{ $system_setting->currency }}
                                        </td>
                                    </tr>
                                    @endforeach
                                </tbody>
                            </table>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection

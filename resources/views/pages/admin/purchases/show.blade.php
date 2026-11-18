@extends('layouts.admin.app')

@section('title', 'تفاصيل فاتورة الشراء | نظام كاشير الذكي')

@section('content')
<div class="row">
    <div class="col-12">
        <!-- Page Header -->
        <div class="page-header d-flex justify-content-between align-items-center mt-2 mb-4">
            <div>
                <h1>فاتورة شراء رقم: #{{ $purchase->purchase_number }}</h1>
                <p class="text-muted">عرض البيانات التفصيلية لفاتورة الشراء والمنتجات الواردة.</p>
            </div>
            <div class="d-flex gap-2">
                <a href="{{ route('admin.purchases.index') }}" class="btn btn-outline-secondary rounded-pill px-4">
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
                                <span class="text-muted small">المورد</span>
                                <span class="fw-bold text-main">
                                    <a href="{{ route('admin.suppliers.show', $purchase->supplier) }}" class="text-decoration-none text-primary">{{ $purchase->supplier->name }}</a>
                                </span>
                            </div>
                            <div class="d-flex justify-content-between align-items-center">
                                <span class="text-muted small">المستودع</span>
                                <span class="fw-bold text-main">{{ $purchase->warehouse->name }}</span>
                            </div>
                            <div class="d-flex justify-content-between align-items-center">
                                <span class="text-muted small">التاريخ</span>
                                <span class="fw-bold text-main">{{ $purchase->created_at->format('Y-m-d H:i') }}</span>
                            </div>
                            <div class="d-flex justify-content-between align-items-center">
                                <span class="text-muted small">المستخدم المسؤول</span>
                                <span class="fw-bold text-main">{{ $purchase->user->name ?? 'مدير النظام' }}</span>
                            </div>
                            <div class="d-flex justify-content-between align-items-center">
                                <span class="text-muted small">حالة الفاتورة</span>
                                <span>
                                    @if($purchase->status === 'completed')
                                    <span class="badge bg-success-subtle text-success border border-success-subtle rounded-pill px-3">مكتمل</span>
                                    @else
                                    <span class="badge bg-warning-subtle text-warning border border-warning-subtle rounded-pill px-3">قيد الانتظار</span>
                                    @endif
                                </span>
                            </div>
                            <div class="d-flex justify-content-between align-items-center">
                                <span class="text-muted small">حالة الدفع</span>
                                <span>
                                    @if($purchase->payment_status === 'paid')
                                    <span class="badge bg-success text-white rounded-pill px-3">مدفوع كامل</span>
                                    @elseif($purchase->payment_status === 'partial')
                                    <span class="badge bg-warning text-white rounded-pill px-3">مدفوع جزئياً</span>
                                    @else
                                    <span class="badge bg-danger text-white rounded-pill px-3">غير مدفوع</span>
                                    @endif
                                </span>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Financial Card -->
                <div class="card border-0 shadow-sm bg-light">
                    <div class="card-body p-4">
                        <div class="d-flex justify-content-between mb-2">
                            <span class="text-muted">المجموع الفرعي:</span>
                            <span class="fw-bold text-main">{{ number_format($purchase->subtotal, 2) }} {{ $system_setting->currency }}</span>
                        </div>
                        <div class="d-flex justify-content-between mb-2">
                            <span class="text-muted">الضريبة ({{ $purchase->subtotal > 0 ? round(($purchase->tax_amount / $purchase->subtotal) * 100) : 15 }}%):</span>
                            <span class="fw-bold text-main">{{ number_format($purchase->tax_amount, 2) }} {{ $system_setting->currency }}</span>
                        </div>
                        <div class="d-flex justify-content-between mb-2">
                            <span class="h5 mb-0 fw-bold">الإجمالي النهائي:</span>
                            <span class="h5 mb-0 fw-bold text-primary">{{ number_format($purchase->total_amount, 2) }} {{ $system_setting->currency }}</span>
                        </div>
                        <hr>
                        <div class="d-flex justify-content-between mb-2">
                            <span class="text-muted">المبلغ المدفوع:</span>
                            <span class="fw-bold text-success">{{ number_format($purchase->amount_paid, 2) }} {{ $system_setting->currency }}</span>
                        </div>
                        <div class="d-flex justify-content-between">
                            <span class="text-muted">المبلغ المتبقي:</span>
                            <span class="fw-bold text-danger">{{ number_format($purchase->total_amount - $purchase->amount_paid, 2) }} {{ $system_setting->currency }}</span>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Right Items Panel -->
            <div class="col-12 col-md-8">
                <div class="card border-0 shadow-sm">
                    <div class="card-header bg-transparent border-0 pt-4 px-4 pb-0">
                        <h5 class="fw-bold mb-0">المنتجات المدرجة بالفاتورة</h5>
                    </div>
                    <div class="card-body p-4">
                        <div class="table-responsive">
                            <table class="table align-middle">
                                <thead class="table-light">
                                    <tr>
                                        <th>المنتج</th>
                                        <th>تكلفة الوحدة</th>
                                        <th>الكمية الواردة</th>
                                        <th class="text-end">المجموع الإجمالي (+الضريبة)</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @foreach($purchase->items as $item)
                                    <tr>
                                        <td>
                                            <div class="fw-bold text-main">{{ $item->product_name }}</div>
                                            @if($item->product)
                                            <small class="text-muted">SKU: {{ $item->product->sku ?? '-' }}</small>
                                            @endif
                                        </td>
                                        <td>{{ number_format($item->unit_cost_price, 2) }} {{ $system_setting->currency }}</td>
                                        <td class="fw-bold">{{ $item->quantity }}</td>
                                        <td class="text-end fw-bold text-main">
                                            {{ number_format($item->total + $item->tax_amount, 2) }} {{ $system_setting->currency }}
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

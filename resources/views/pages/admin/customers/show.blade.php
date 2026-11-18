@extends('layouts.admin.app')

@section('title', 'الملف الشخصي للعميل | نظام كاشير الذكي')

@section('content')
<div class="row g-4">
    <!-- Customer Profile card -->
    <div class="col-12 col-lg-4">
        <div class="card border-0 shadow-sm text-center p-4">
            <div class="rounded-circle d-flex align-items-center justify-content-center mx-auto mb-3 text-white" style="width: 80px; height: 80px; background-color: var(--primary-color);">
                <i class="fa-solid fa-user fs-1"></i>
            </div>
            <h4 class="fw-bold mb-1 text-main">{{ $customer->name }}</h4>
            <span class="badge {{ $customer->status ? 'bg-success-subtle text-success' : 'bg-danger-subtle text-danger' }} rounded-pill px-3 py-1 mx-auto mb-3" style="font-size: 0.8rem; width: fit-content;">
                {{ $customer->status ? 'حساب نشط' : 'حساب معطل' }}
            </span>
            
            <hr class="my-3 opacity-25">
            
            <div class="text-end small">
                <div class="mb-2"><strong>رقم الهاتف:</strong> <span class="text-muted">{{ $customer->phone ?? 'غير متوفر' }}</span></div>
                <div class="mb-2"><strong>البريد الإلكتروني:</strong> <span class="text-muted">{{ $customer->email ?? 'غير متوفر' }}</span></div>
                <div class="mb-2"><strong>العنوان:</strong> <span class="text-muted">{{ $customer->address ?? 'غير متوفر' }}</span></div>
                <div class="mb-0"><strong>تاريخ الانضمام:</strong> <span class="text-muted">{{ $customer->created_at->format('Y-m-d') }}</span></div>
            </div>

            <hr class="my-3 opacity-25">
            
            <div class="d-grid gap-2">
                <a href="{{ route('admin.customers.edit', $customer) }}" class="btn btn-outline-primary rounded-pill py-2 text-decoration-none">
                    <i class="fa-solid fa-pen-to-square me-1"></i> تعديل البيانات
                </a>
                <a href="{{ route('admin.customers.statement', $customer) }}" class="btn btn-outline-secondary rounded-pill py-2 text-decoration-none">
                    <i class="fa-solid fa-file-invoice me-1"></i> كشف الحساب
                </a>
            </div>
        </div>
    </div>

    <!-- Financial Stats & Recent Sales -->
    <div class="col-12 col-lg-8">
        <!-- Financial Summary -->
        <div class="row g-3 mb-4">
            <div class="col-12 col-md-4">
                <div class="card border-0 shadow-sm" style="border-right: 4px solid var(--primary-color) !important;">
                    <div class="card-body p-3">
                        <span class="text-muted small d-block mb-1">إجمالي المشتريات</span>
                        <h4 class="fw-bold mb-0 text-main font-monospace">{{ number_format($customer->sales()->where('status', 'completed')->sum('total_amount'), 2) }} {{ $system_setting->currency }}</h4>
                    </div>
                </div>
            </div>
            <div class="col-12 col-md-4">
                <div class="card border-0 shadow-sm" style="border-right: 4px solid #10b981 !important;">
                    <div class="card-body p-3">
                        <span class="text-muted small d-block mb-1">إجمالي المبالغ المدفوعة</span>
                        <h4 class="fw-bold mb-0 text-success font-monospace">{{ number_format($customer->sales()->where('status', 'completed')->sum('amount_paid'), 2) }} {{ $system_setting->currency }}</h4>
                    </div>
                </div>
            </div>
            <div class="col-12 col-md-4">
                <div class="card border-0 shadow-sm" style="border-right: 4px solid #ef4444 !important;">
                    <div class="card-body p-3">
                        <span class="text-muted small d-block mb-1">الرصيد المستحق (الدين)</span>
                        <h4 class="fw-bold mb-0 text-danger font-monospace">
                            {{ number_format($customer->sales()->where('status', 'completed')->sum('total_amount') - $customer->sales()->where('status', 'completed')->sum('amount_paid'), 2) }} {{ $system_setting->currency }}
                        </h4>
                    </div>
                </div>
            </div>
        </div>

        <!-- Recent Sales Table Card -->
        <div class="card border-0 shadow-sm mb-4">
            <div class="card-header bg-transparent border-0 pt-4 px-4 pb-0">
                <h5 class="fw-bold mb-0 text-main">آخر المبيعات والفواتير</h5>
            </div>
            <div class="card-body p-4">
                <div class="table-responsive">
                    <table class="table align-middle table-hover">
                        <thead class="table-light">
                            <tr>
                                <th>رقم الفاتورة</th>
                                <th>التاريخ</th>
                                <th class="text-end">الإجمالي</th>
                                <th class="text-end">المدفوع</th>
                                <th class="text-end text-danger">المتبقي</th>
                                <th>حالة الدفع</th>
                                <th>الخيارات</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse($recentSales as $sale)
                            <tr>
                                <td class="fw-bold text-main">#{{ $sale->invoice_number }}</td>
                                <td>{{ $sale->created_at->format('Y-m-d H:i') }}</td>
                                <td class="text-end font-monospace">{{ number_format($sale->total_amount, 2) }} {{ $system_setting->currency }}</td>
                                <td class="text-end text-success font-monospace">{{ number_format($sale->amount_paid, 2) }}</td>
                                <td class="text-end text-danger fw-bold font-monospace">{{ number_format($sale->total_amount - $sale->amount_paid, 2) }}</td>
                                <td>
                                    @if($sale->payment_status === 'paid')
                                    <span class="badge bg-success-subtle text-success border border-success-subtle rounded-pill px-3 py-1">مدفوع كامل</span>
                                    @elseif($sale->payment_status === 'partial')
                                    <span class="badge bg-warning-subtle text-warning border border-warning-subtle rounded-pill px-3 py-1">مدفوع جزئياً</span>
                                    @else
                                    <span class="badge bg-danger-subtle text-danger border border-danger-subtle rounded-pill px-3 py-1">غير مدفوع</span>
                                    @endif
                                </td>
                                <td>
                                    <a href="{{ route('admin.sales.show', $sale) }}" class="btn btn-sm btn-outline-primary rounded-pill px-3">
                                        عرض
                                    </a>
                                </td>
                            </tr>
                            @empty
                            <tr>
                                <td colspan="7" class="text-center text-muted py-4">لا توجد فواتير مبيعات مسجلة لهذا العميل.</td>
                            </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>
        </div>

    </div>
</div>
@endsection

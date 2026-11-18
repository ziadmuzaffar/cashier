@extends('layouts.admin.app')

@section('title', 'تفاصيل المورد | نظام كاشير الذكي')

@section('content')
<div class="row">
    <div class="col-12">
        <!-- Page Header -->
        <div class="page-header d-flex justify-content-between align-items-center mt-2 mb-4">
            <div>
                <h1>تفاصيل المورد: {{ $supplier->name }}</h1>
                <p class="text-muted">عرض البيانات الشخصية وإحصائيات المشتريات المرتبطة بالمورد.</p>
            </div>
            <div class="d-flex gap-2">
                <a href="{{ route('admin.suppliers.index') }}" class="btn btn-outline-secondary rounded-pill px-4">
                    <i class="fa-solid fa-arrow-right me-1"></i> العودة للقائمة
                </a>
                <a href="{{ route('admin.suppliers.statement', $supplier) }}" class="btn btn-outline-primary rounded-pill px-4">
                    <i class="fa-solid fa-file-invoice me-1"></i> كشف الحساب
                </a>
                <a href="{{ route('admin.suppliers.edit', $supplier) }}" class="btn btn-primary rounded-pill px-4 border-0" style="background-color: var(--primary-color);">
                    <i class="fa-solid fa-pen-to-square me-1"></i> تعديل البيانات
                </a>
            </div>
        </div>

        <div class="row g-4">
            <!-- Left Info Panel -->
            <div class="col-12 col-md-4">
                <div class="card border-0 shadow-sm">
                    <div class="card-body p-4">
                        <div class="text-center mb-4">
                            <div class="d-inline-flex align-items-center justify-content-center rounded-circle mb-3" style="width: 80px; height: 80px; background-color: rgba(79, 70, 229, 0.08); color: var(--primary-color);">
                                <i class="fa-solid fa-truck fs-1"></i>
                            </div>
                            <h4 class="fw-bold mb-1">{{ $supplier->name }}</h4>
                            <span class="badge rounded-pill bg-light text-primary border border-primary-subtle px-3 py-2 small">
                                {{ $supplier->company_name ?? 'مورد مستقل' }}
                            </span>
                        </div>

                        <hr class="my-4 opacity-25">

                        <div class="d-flex flex-column gap-3">
                            <div class="d-flex justify-content-between align-items-center">
                                <span class="text-muted small">الرقم الضريبي</span>
                                <span class="fw-bold text-main">{{ $supplier->vat_number ?? '-' }}</span>
                            </div>
                            <div class="d-flex justify-content-between align-items-center">
                                <span class="text-muted small">رقم الهاتف</span>
                                <span class="fw-bold text-main">
                                    @if($supplier->phone)
                                    <a href="tel:{{ $supplier->phone }}" class="text-decoration-none text-main">{{ $supplier->phone }}</a>
                                    @else
                                    -
                                    @endif
                                </span>
                            </div>
                            <div class="d-flex justify-content-between align-items-center">
                                <span class="text-muted small">البريد الإلكتروني</span>
                                <span class="fw-bold text-main text-truncate" style="max-width: 150px;" title="{{ $supplier->email }}">{{ $supplier->email ?? '-' }}</span>
                            </div>
                            <div class="d-flex flex-column gap-1">
                                <span class="text-muted small">العنوان</span>
                                <span class="fw-bold text-main">{{ $supplier->address ?? '-' }}</span>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Right Content Panel: Purchases History -->
            <div class="col-12 col-md-8">
                <div class="card border-0 shadow-sm">
                    <div class="card-header bg-transparent border-0 pt-4 px-4 pb-0">
                        <h5 class="fw-bold mb-0">آخر المشتريات المرتبطة بالمورد</h5>
                    </div>
                    <div class="card-body p-4">
                        <div class="table-responsive">
                            <table class="table align-middle table-hover">
                                <thead class="table-light">
                                    <tr>
                                        <th>رقم الشراء</th>
                                        <th>التاريخ</th>
                                        <th>إجمالي الفاتورة</th>
                                        <th>الحالة</th>
                                        <th>حالة الدفع</th>
                                        <th>خيارات</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @forelse($recentPurchases as $purchase)
                                    <tr>
                                        <td class="fw-bold">#{{ $purchase->purchase_number }}</td>
                                        <td>{{ $purchase->created_at->format('Y-m-d H:i') }}</td>
                                        <td class="fw-bold">{{ number_format($purchase->total_amount, 2) }} {{ $system_setting->currency }}</td>
                                        <td>
                                            @if($purchase->status === 'completed')
                                            <span class="badge bg-success-subtle text-success border border-success-subtle rounded-pill px-3">مكتمل</span>
                                            @else
                                            <span class="badge bg-warning-subtle text-warning border border-warning-subtle rounded-pill px-3">قيد الانتظار</span>
                                            @endif
                                        </td>
                                        <td>
                                            @if($purchase->payment_status === 'paid')
                                            <span class="badge bg-success text-white rounded-pill px-3">مدفوع</span>
                                            @elseif($purchase->payment_status === 'partial')
                                            <span class="badge bg-warning text-white rounded-pill px-3">مدفوع جزئياً</span>
                                            @else
                                            <span class="badge bg-danger text-white rounded-pill px-3">غير مدفوع</span>
                                            @endif
                                        </td>
                                        <td>
                                            <a href="{{ route('admin.purchases.show', $purchase) }}" class="btn btn-sm btn-outline-primary rounded-pill">
                                                عرض الفاتورة
                                            </a>
                                        </td>
                                    </tr>
                                    @empty
                                    <tr>
                                        <td colspan="6" class="text-center py-4 text-muted">
                                            لا توجد أي فواتير مشتريات مسجلة لهذا المورد.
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
@endsection

@extends('layouts.admin.app')

@section('title', 'تفاصيل طلب تحويل المخزون | نظام كاشير الذكي')

@section('content')
<div class="row">
    <div class="col-12">
        <!-- Page Header -->
        <div class="page-header d-flex justify-content-between align-items-center mt-2 mb-4">
            <div>
                <h1>طلب تحويل مخزون رقم: #{{ $stockTransfer->id }}</h1>
                <p class="text-muted">عرض تفاصيل طلب تحويل البضائع بين المستودعات والكميات المدرجة.</p>
            </div>
            <div class="d-flex gap-2">
                <a href="{{ route('admin.stock-transfers.index') }}" class="btn btn-outline-secondary rounded-pill px-4">
                    <i class="fa-solid fa-arrow-right me-1"></i> العودة للقائمة
                </a>
            </div>
        </div>

        <div class="row g-4">
            <!-- Left Info Panel -->
            <div class="col-12 col-md-4">
                <div class="card border-0 shadow-sm mb-4">
                    <div class="card-header bg-transparent border-0 pt-4 px-4 pb-0">
                        <h5 class="fw-bold mb-0">بيانات التحويل</h5>
                    </div>
                    <div class="card-body p-4">
                        <div class="d-flex flex-column gap-3">
                            <div class="d-flex justify-content-between align-items-center">
                                <span class="text-muted small">مستودع المصدر</span>
                                <span class="fw-bold text-danger">{{ $stockTransfer->fromWarehouse->name ?? '-' }}</span>
                            </div>
                            <div class="d-flex justify-content-between align-items-center">
                                <span class="text-muted small">مستودع الوجهة</span>
                                <span class="fw-bold text-success">{{ $stockTransfer->toWarehouse->name ?? '-' }}</span>
                            </div>
                            <div class="d-flex justify-content-between align-items-center">
                                <span class="text-muted small">التاريخ</span>
                                <span class="fw-bold text-main">{{ $stockTransfer->transfer_date }}</span>
                            </div>
                            <div class="d-flex justify-content-between align-items-center">
                                <span class="text-muted small">المسؤول عن التحويل</span>
                                <span class="fw-bold text-main">{{ $stockTransfer->user->name ?? '-' }}</span>
                            </div>
                            <div class="d-flex justify-content-between align-items-center">
                                <span class="text-muted small">حالة الطلب</span>
                                <span>
                                    @if($stockTransfer->status === 'completed')
                                    <span class="badge bg-success text-white rounded-pill px-3 py-1">مكتمل</span>
                                    @elseif($stockTransfer->status === 'pending')
                                    <span class="badge bg-warning text-white rounded-pill px-3 py-1">قيد الانتظار</span>
                                    @else
                                    <span class="badge bg-danger text-white rounded-pill px-3 py-1">ملغي</span>
                                    @endif
                                </span>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Notes Card -->
                <div class="card border-0 shadow-sm">
                    <div class="card-body p-4">
                        <span class="text-muted small d-block mb-1">ملاحظات طلب التحويل</span>
                        <div class="p-3 rounded border bg-light text-main" style="min-height: 80px; white-space: pre-line;">
                            {{ $stockTransfer->notes ?? 'لا توجد ملاحظات إضافية مسجلة.' }}
                        </div>
                    </div>
                </div>
            </div>

            <!-- Right Items Panel -->
            <div class="col-12 col-md-8">
                <div class="card border-0 shadow-sm">
                    <div class="card-header bg-transparent border-0 pt-4 px-4 pb-0">
                        <h5 class="fw-bold mb-0">المنتجات المحولة والكميات</h5>
                    </div>
                    <div class="card-body p-4">
                        <div class="table-responsive">
                            <table class="table align-middle">
                                <thead class="table-light">
                                    <tr>
                                        <th>المنتج</th>
                                        <th>رمز المنتج SKU</th>
                                        <th class="text-end">الكمية المحولة</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @foreach($stockTransfer->items as $item)
                                    <tr>
                                        <td>
                                            <div class="fw-bold text-main">{{ $item->product->name ?? 'منتج غير معروف' }}</div>
                                        </td>
                                        <td>{{ $item->product->sku ?? '-' }}</td>
                                        <td class="text-end fw-bold text-main" style="font-size: 1.1rem;">
                                            {{ $item->quantity }}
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

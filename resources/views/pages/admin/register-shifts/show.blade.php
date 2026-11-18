@extends('layouts.admin.app')

@section('title', 'تفاصيل وردية الصندوق | نظام كاشير الذكي')

@section('content')
<div class="row justify-content-center">
    <div class="col-12 col-md-8">
        <!-- Page Header -->
        <div class="page-header d-flex justify-content-between align-items-center mt-2 mb-4">
            <div>
                <h1>تفاصيل الوردية رقم: #{{ $registerShift->id }}</h1>
                <p class="text-muted">عرض البيانات المالية وتقرير الموازنة والإغلاق لوردية الصندوق.</p>
            </div>
            <div class="d-flex gap-2">
                <a href="{{ route('admin.register-shifts.index') }}" class="btn btn-outline-secondary rounded-pill px-4">
                    <i class="fa-solid fa-arrow-right me-1"></i> العودة للقائمة
                </a>
            </div>
        </div>

        <!-- Detail Card -->
        <div class="card border-0 shadow-sm mb-4">
            <div class="card-body p-4">
                <div class="text-center mb-4">
                    <div class="d-inline-flex align-items-center justify-content-center rounded-circle mb-3" style="width: 80px; height: 80px; background-color: {{ $registerShift->status === 'open' ? 'rgba(16, 185, 129, 0.08)' : 'rgba(100, 116, 139, 0.08)' }}; color: {{ $registerShift->status === 'open' ? '#10b981' : '#64748b' }};">
                        <i class="fa-solid fa-calculator fs-1"></i>
                    </div>
                    <h3 class="fw-bold mb-1">{{ $registerShift->cashier->name ?? 'صراف غير معروف' }}</h3>
                    <span class="badge rounded-pill {{ $registerShift->status === 'open' ? 'bg-success' : 'bg-secondary' }} px-3 py-2 small text-white">
                        {{ $registerShift->status === 'open' ? 'مفتوحة' : 'مغلقة' }}
                    </span>
                </div>

                <hr class="my-4 opacity-25">

                <h5 class="fw-bold mb-3 text-primary">الموازنة والمالية</h5>
                <div class="row g-4 mb-4">
                    <div class="col-12 col-sm-6 col-lg-3">
                        <span class="text-muted small d-block mb-1">الرصيد الافتتاحي</span>
                        <span class="fw-bold text-main" style="font-size: 1.15rem;">{{ number_format($registerShift->opening_balance, 2) }} {{ $system_setting->currency }}</span>
                    </div>

                    <div class="col-12 col-sm-6 col-lg-3">
                        <span class="text-muted small d-block mb-1">المبلغ المتوقع</span>
                        <span class="fw-bold text-main" style="font-size: 1.15rem;">{{ number_format($registerShift->expected_balance, 2) }} {{ $system_setting->currency }}</span>
                    </div>

                    <div class="col-12 col-sm-6 col-lg-3">
                        <span class="text-muted small d-block mb-1">المبلغ الفعلي المستلم</span>
                        <span class="fw-bold text-main" style="font-size: 1.15rem;">{{ number_format($registerShift->actual_balance, 2) }} {{ $system_setting->currency }}</span>
                    </div>

                    <div class="col-12 col-sm-6 col-lg-3">
                        <span class="text-muted small d-block mb-1">الفروقات</span>
                        <span class="fw-bold {{ $registerShift->difference < 0 ? 'text-danger' : ($registerShift->difference > 0 ? 'text-success' : 'text-main') }}" style="font-size: 1.15rem;">
                            {{ number_format($registerShift->difference, 2) }} {{ $system_setting->currency }}
                        </span>
                    </div>
                </div>

                <h5 class="fw-bold mb-3 text-primary">التواريخ والأوقات</h5>
                <div class="row g-4">
                    <div class="col-12 col-sm-6">
                        <span class="text-muted small d-block mb-1">تاريخ ووقت الفتح</span>
                        <span class="fw-bold text-main">{{ $registerShift->opened_at }}</span>
                    </div>

                    <div class="col-12 col-sm-6">
                        <span class="text-muted small d-block mb-1">تاريخ ووقت الإغلاق</span>
                        <span class="fw-bold text-main">{{ $registerShift->closed_at ?? 'لا تزال مفتوحة للعمل' }}</span>
                    </div>

                    <div class="col-12">
                        <span class="text-muted small d-block mb-1">ملاحظات الإغلاق</span>
                        <div class="p-3 rounded border bg-light text-main" style="min-height: 80px; white-space: pre-line;">
                            {{ $registerShift->notes ?? 'لا توجد ملاحظات مسجلة لهذه الوردية.' }}
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection

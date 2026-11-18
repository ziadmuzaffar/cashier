@extends('layouts.admin.app')

@section('title', 'تفاصيل تسوية المخزون | نظام كاشير الذكي')

@section('content')
<div class="row justify-content-center">
    <div class="col-12 col-md-8">
        <!-- Page Header -->
        <div class="page-header d-flex justify-content-between align-items-center mt-2 mb-4">
            <div>
                <h1>تفاصيل تسوية المخزون</h1>
                <p class="text-muted">عرض البيانات التفصيلية لتسوية المخزون اليدوية وتأثيرها على المخزن.</p>
            </div>
            <div class="d-flex gap-2">
                <a href="{{ route('admin.stock-adjustments.index') }}" class="btn btn-outline-secondary rounded-pill px-4">
                    <i class="fa-solid fa-arrow-right me-1"></i> العودة للقائمة
                </a>
            </div>
        </div>

        <!-- Detail Card -->
        <div class="card border-0 shadow-sm">
            <div class="card-body p-4">
                <div class="text-center mb-4">
                    <div class="d-inline-flex align-items-center justify-content-center rounded-circle mb-3" style="width: 80px; height: 80px; background-color: {{ $stockAdjustment->type === 'addition' ? 'rgba(16, 185, 129, 0.08)' : 'rgba(239, 68, 68, 0.08)' }}; color: {{ $stockAdjustment->type === 'addition' ? '#10b981' : '#ef4444' }};">
                        <i class="fa-solid fa-sliders-h fs-1"></i>
                    </div>
                    <h3 class="fw-bold mb-1">{{ $stockAdjustment->product->name ?? '-' }}</h3>
                    <span class="badge rounded-pill {{ $stockAdjustment->type === 'addition' ? 'bg-success' : 'bg-danger' }} px-3 py-2 small text-white">
                        @if($stockAdjustment->type === 'addition') إضافة كميات (+)
                        @elseif($stockAdjustment->type === 'subtraction') صرف/سحب كميات (-)
                        @elseif($stockAdjustment->type === 'damage') تالف (-)
                        @elseif($stockAdjustment->type === 'loss') فقدان (-)
                        @elseif($stockAdjustment->type === 'audit') جرد
                        @endif
                    </span>
                </div>

                <hr class="my-4 opacity-25">

                <div class="row g-4">
                    <div class="col-12 col-sm-6">
                        <span class="text-muted small d-block mb-1">المستودع</span>
                        <span class="fw-bold text-main" style="font-size: 1.1rem;">{{ $stockAdjustment->warehouse->name ?? '-' }}</span>
                    </div>

                    <div class="col-12 col-sm-6">
                        <span class="text-muted small d-block mb-1">الكمية المعدلة</span>
                        <span class="fw-bold text-main" style="font-size: 1.1rem;">{{ $stockAdjustment->quantity }} وحدات</span>
                    </div>

                    <div class="col-12 col-sm-6">
                        <span class="text-muted small d-block mb-1">المسؤول عن التسوية</span>
                        <span class="fw-bold text-main" style="font-size: 1.1rem;">{{ $stockAdjustment->user->name ?? '-' }}</span>
                    </div>

                    <div class="col-12 col-sm-6">
                        <span class="text-muted small d-block mb-1">تاريخ العملية</span>
                        <span class="fw-bold text-main" style="font-size: 1.1rem;">{{ $stockAdjustment->created_at->format('Y-m-d H:i') }}</span>
                    </div>

                    <div class="col-12">
                        <span class="text-muted small d-block mb-1">ملاحظات وسبب التسوية</span>
                        <div class="p-3 rounded border bg-light text-main" style="min-height: 100px; white-space: pre-line;">
                            {{ $stockAdjustment->notes ?? 'لا توجد ملاحظات مسجلة.' }}
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection

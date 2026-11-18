@extends('layouts.admin.app')

@section('title', 'تفاصيل المصروف | نظام كاشير الذكي')

@section('content')
<div class="row justify-content-center">
    <div class="col-12 col-md-8">
        <!-- Page Header -->
        <div class="page-header d-flex justify-content-between align-items-center mt-2 mb-4">
            <div>
                <h1>تفاصيل المصروف</h1>
                <p class="text-muted">عرض البيانات التفصيلية وحالة المصروف المسجل.</p>
            </div>
            <div class="d-flex gap-2">
                <a href="{{ route('admin.expenses.index') }}" class="btn btn-outline-secondary rounded-pill px-4">
                    <i class="fa-solid fa-arrow-right me-1"></i> العودة للقائمة
                </a>
                <a href="{{ route('admin.expenses.edit', $expense) }}" class="btn btn-primary rounded-pill px-4 border-0" style="background-color: var(--primary-color);">
                    <i class="fa-solid fa-pen-to-square me-1"></i> تعديل البيانات
                </a>
            </div>
        </div>

        <!-- Detail Card -->
        <div class="card border-0 shadow-sm">
            <div class="card-body p-4">
                <div class="text-center mb-4">
                    <div class="d-inline-flex align-items-center justify-content-center rounded-circle mb-3" style="width: 80px; height: 80px; background-color: rgba(239, 68, 68, 0.08); color: #ef4444;">
                        <i class="fa-solid fa-money-bill-wave fs-1"></i>
                    </div>
                    <h2 class="fw-bold mb-1 text-danger">{{ number_format($expense->amount, 2) }} {{ $system_setting->currency }}</h2>
                    <span class="badge rounded-pill bg-light text-secondary border px-3 py-2 small">
                        {{ $expense->category->name ?? 'بدون تصنيف' }}
                    </span>
                </div>

                <hr class="my-4 opacity-25">

                <div class="row g-4">
                    <div class="col-12 col-sm-6">
                        <span class="text-muted small d-block mb-1">الفرع المرتبط</span>
                        <span class="fw-bold text-main" style="font-size: 1.1rem;">{{ $expense->branch->name ?? '-' }}</span>
                    </div>

                    <div class="col-12 col-sm-6">
                        <span class="text-muted small d-block mb-1">تاريخ الصرف</span>
                        <span class="fw-bold text-main" style="font-size: 1.1rem;">{{ $expense->expense_date }}</span>
                    </div>

                    <div class="col-12 col-sm-6">
                        <span class="text-muted small d-block mb-1">المستخدم المسؤول</span>
                        <span class="fw-bold text-main" style="font-size: 1.1rem;">{{ $expense->user->name ?? 'مدير النظام' }}</span>
                    </div>

                    <div class="col-12 col-sm-6">
                        <span class="text-muted small d-block mb-1">تاريخ التسجيل</span>
                        <span class="fw-bold text-main" style="font-size: 1.1rem;">{{ $expense->created_at->format('Y-m-d H:i') }}</span>
                    </div>

                    <div class="col-12">
                        <span class="text-muted small d-block mb-1">ملاحظات وتفاصيل</span>
                        <div class="p-3 rounded border bg-light text-main" style="min-height: 100px; white-space: pre-line;">
                            {{ $expense->notes ?? 'لا توجد ملاحظات إضافية مسجلة.' }}
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection

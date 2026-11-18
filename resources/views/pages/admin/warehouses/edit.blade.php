@extends('layouts.admin.app')

@section('title', 'تعديل بيانات المستودع | نظام كاشير الذكي')

@section('content')
<div class="row justify-content-center">
    <!-- Page Header -->
    <div class="page-header mt-2 mb-4">
        <h1>تعديل بيانات المستودع</h1>
        <p class="text-muted">قم بتعديل البيانات الأساسية للمستودع ثم اضغط على حفظ التعديلات.</p>
    </div>

    <!-- Form Card -->
    <div class="card border-0 shadow-sm">
        <div class="card-body p-4">
            <form action="{{ route('admin.warehouses.update', $warehouse) }}" method="POST">
                @csrf
                @method('PUT')

                <div class="row g-3">
                    <!-- Name -->
                    <div class="col-12 col-md-6">
                        <label for="name" class="form-label fw-bold">اسم المستودع <span class="text-danger">*</span></label>
                        <input type="text" name="name" id="name" class="form-control @error('name') is-invalid @enderror" value="{{ old('name', $warehouse->name) }}" placeholder="مثال: المستودع المركزي - الرياض" required style="border: 1px solid var(--border-color); color: var(--text-main); background-color: var(--bg-light);">
                        @error('name')
                        <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <!-- Branch Selection -->
                    <div class="col-12 col-md-6">
                        <label for="branch_id" class="form-label fw-bold">الفرع المرتبط (اختياري)</label>
                        <select name="branch_id" id="branch_id" class="form-select @error('branch_id') is-invalid @enderror" style="border: 1px solid var(--border-color); color: var(--text-main); background-color: var(--bg-light);">
                            <option value="">بدون فرع (عام)</option>
                            @foreach($branches as $branch)
                            <option value="{{ $branch->id }}" {{ old('branch_id', $warehouse->branch_id) == $branch->id ? 'selected' : '' }}>{{ $branch->name }}</option>
                            @endforeach
                        </select>
                        <div class="form-text text-muted small">ربط المستودع بفرع معين لتحديد نطاق عمله.</div>
                        @error('branch_id')
                        <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <!-- Code -->
                    <div class="col-12 col-md-6">
                        <label for="code" class="form-label fw-bold">كود المستودع (اختياري)</label>
                        <input type="text" name="code" id="code" class="form-control @error('code') is-invalid @enderror" value="{{ old('code', $warehouse->code) }}" placeholder="مثال: WH-RUH-01" style="border: 1px solid var(--border-color); color: var(--text-main); background-color: var(--bg-light);">
                        <div class="form-text text-muted small">كود مميز للمستودع يُستخدم في التقارير والربط السريع.</div>
                        @error('code')
                        <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <!-- Address -->
                    <div class="col-12 col-md-6">
                        <label for="address" class="form-label fw-bold">العنوان (اختياري)</label>
                        <input type="text" name="address" id="address" class="form-control @error('address') is-invalid @enderror" value="{{ old('address', $warehouse->address) }}" placeholder="مثال: الرياض، المنطقة الصناعية الثانية" style="border: 1px solid var(--border-color); color: var(--text-main); background-color: var(--bg-light);">
                        @error('address')
                        <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <!-- Status Switch -->
                    <div class="col-12 mt-4">
                        <div class="form-check form-switch d-flex align-items-center gap-3 ps-0">
                            <label class="form-check-label fw-bold cursor-pointer" for="status" style="user-select: none;">حالة المستودع (نشط / غير نشط)</label>
                            <input class="form-check-input ms-0 cursor-pointer" type="checkbox" role="switch" name="status" id="status" value="1" {{ old('status', $warehouse->status) ? 'checked' : '' }} style="width: 2.5em; height: 1.25em;">
                        </div>
                        <div class="form-text text-muted small mt-1">عند تعطيل المستودع، لن يتمكن النظام من نقل أو استخدام البضائع فيه.</div>
                    </div>
                </div>

                <!-- Divider -->
                <hr class="my-4" style="border-color: var(--border-color);">

                <!-- Action Buttons -->
                <div class="d-flex justify-content-end align-items-center gap-2">
                    <a href="{{ route('admin.warehouses.index') }}" class="btn btn-outline-secondary rounded-pill px-4 py-2">
                        إلغاء
                    </a>
                    <button type="submit" class="btn btn-primary rounded-pill px-4 py-2 border-0" style="background-color: var(--primary-color);">
                        <i class="fa-solid fa-floppy-disk me-1"></i> حفظ التعديلات
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>
@endsection
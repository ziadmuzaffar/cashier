@extends('layouts.admin.app')

@section('title', 'تعديل بيانات الفرع | نظام كاشير الذكي')

@section('content')
<div class="row justify-content-center">
    <!-- Page Header -->
    <div class="page-header mt-2 mb-4">
        <h1>تعديل بيانات الفرع</h1>
        <p class="text-muted">قم بتعديل البيانات الأساسية للفرع ثم اضغط على حفظ التعديلات.</p>
    </div>

    <!-- Form Card -->
    <div class="card border-0 shadow-sm">
        <div class="card-body p-4">
            <form action="{{ route('admin.branches.update', $branch) }}" method="POST">
                @csrf
                @method('PUT')

                <div class="row g-3">
                    <!-- Name -->
                    <div class="col-12 col-md-6">
                        <label for="name" class="form-label fw-bold">اسم الفرع <span class="text-danger">*</span></label>
                        <input type="text" name="name" id="name" class="form-control @error('name') is-invalid @enderror" value="{{ old('name', $branch->name) }}" placeholder="مثال: فرع الرياض - العليا" required style="border: 1px solid var(--border-color); color: var(--text-main); background-color: var(--bg-light);">
                        @error('name')
                        <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <!-- Code -->
                    <div class="col-12 col-md-6">
                        <label for="code" class="form-label fw-bold">كود الفرع (اختياري)</label>
                        <input type="text" name="code" id="code" class="form-control @error('code') is-invalid @enderror" value="{{ old('code', $branch->code) }}" placeholder="مثال: BR-RUH-01" style="border: 1px solid var(--border-color); color: var(--text-main); background-color: var(--bg-light);">
                        <div class="form-text text-muted small">كود مميز للفرع يُستخدم في التقارير والربط السريع.</div>
                        @error('code')
                        <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <!-- Phone -->
                    <div class="col-12 col-md-6">
                        <label for="phone" class="form-label fw-bold">رقم الهاتف (اختياري)</label>
                        <input type="text" name="phone" id="phone" class="form-control @error('phone') is-invalid @enderror" value="{{ old('phone', $branch->phone) }}" placeholder="مثال: 0112223333" style="border: 1px solid var(--border-color); color: var(--text-main); background-color: var(--bg-light);">
                        @error('phone')
                        <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <!-- Address -->
                    <div class="col-12 col-md-6">
                        <label for="address" class="form-label fw-bold">العنوان (اختياري)</label>
                        <input type="text" name="address" id="address" class="form-control @error('address') is-invalid @enderror" value="{{ old('address', $branch->address) }}" placeholder="مثال: الرياض، حي العليا، شارع الملك فهد" style="border: 1px solid var(--border-color); color: var(--text-main); background-color: var(--bg-light);">
                        @error('address')
                        <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <!-- Status Switch -->
                    <div class="col-12 mt-4">
                        <div class="form-check form-switch d-flex align-items-center gap-3 ps-0">
                            <label class="form-check-label fw-bold cursor-pointer" for="status" style="user-select: none;">حالة الفرع (نشط / غير نشط)</label>
                            <input class="form-check-input ms-0 cursor-pointer" type="checkbox" role="switch" name="status" id="status" value="1" {{ old('status', $branch->status) ? 'checked' : '' }} style="width: 2.5em; height: 1.25em;">
                        </div>
                        <div class="form-text text-muted small mt-1">عند تعطيل الفرع، لن يتمكن الصرافون والمستخدمون من العمل عليه.</div>
                    </div>
                </div>

                <!-- Divider -->
                <hr class="my-4" style="border-color: var(--border-color);">

                <!-- Action Buttons -->
                <div class="d-flex justify-content-end align-items-center gap-2">
                    <a href="{{ route('admin.branches.index') }}" class="btn btn-outline-secondary rounded-pill px-4 py-2">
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
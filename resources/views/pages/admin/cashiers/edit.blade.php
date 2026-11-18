@extends('layouts.admin.app')

@section('title', 'تعديل بيانات الصراف | نظام كاشير الذكي')

@section('content')
<div class="row justify-content-center">
    <!-- Page Header -->
    <div class="page-header mt-2 mb-4">
        <h1>تعديل بيانات الصراف</h1>
        <p class="text-muted">قم بتعديل البيانات الأساسية للصراف ثم اضغط على حفظ التعديلات.</p>
    </div>

    <!-- Form Card -->
    <div class="card border-0 shadow-sm">
        <div class="card-body p-4">
            <form action="{{ route('admin.cashiers.update', $cashier) }}" method="POST">
                @csrf
                @method('PUT')

                <div class="row g-3">
                    <!-- Name -->
                    <div class="col-12 col-md-6">
                        <label for="name" class="form-label fw-bold">اسم الصراف <span class="text-danger">*</span></label>
                        <input type="text" name="name" id="name" class="form-control @error('name') is-invalid @enderror" value="{{ old('name', $cashier->name) }}" placeholder="مثال: أحمد محمد" required style="border: 1px solid var(--border-color); color: var(--text-main); background-color: var(--bg-light);">
                        @error('name')
                        <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <!-- Email -->
                    <div class="col-12 col-md-6">
                        <label for="email" class="form-label fw-bold">البريد الإلكتروني <span class="text-danger">*</span></label>
                        <input type="email" name="email" id="email" class="form-control @error('email') is-invalid @enderror" value="{{ old('email', $cashier->email) }}" placeholder="مثال: cashier@example.com" required style="border: 1px solid var(--border-color); color: var(--text-main); background-color: var(--bg-light);">
                        @error('email')
                        <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <!-- Phone -->
                    <div class="col-12 col-md-6">
                        <label for="phone" class="form-label fw-bold">رقم الهاتف (اختياري)</label>
                        <input type="text" name="phone" id="phone" class="form-control @error('phone') is-invalid @enderror" value="{{ old('phone', $cashier->phone) }}" placeholder="مثال: 0500000000" style="border: 1px solid var(--border-color); color: var(--text-main); background-color: var(--bg-light);">
                        @error('phone')
                        <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <!-- Branch Selection -->
                    <div class="col-12 col-md-6">
                        <label for="branch_id" class="form-label fw-bold">الفرع المرتبط <span class="text-danger">*</span></label>
                        <select name="branch_id" id="branch_id" class="form-select @error('branch_id') is-invalid @enderror" required style="border: 1px solid var(--border-color); color: var(--text-main); background-color: var(--bg-light);">
                            <option value="" disabled>اختر الفرع المرتبط...</option>
                            @foreach($branches as $branch)
                            <option value="{{ $branch->id }}" {{ old('branch_id', $cashier->branch_id) == $branch->id ? 'selected' : '' }}>{{ $branch->name }}</option>
                            @endforeach
                        </select>
                        <div class="form-text text-muted small">يجب تحديد فرع معين ليعمل فيه الصراف.</div>
                        @error('branch_id')
                        <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <!-- Password -->
                    <div class="col-12 col-md-6">
                        <label for="password" class="form-label fw-bold">كلمة المرور الجديدة (اختياري)</label>
                        <input type="password" name="password" id="password" class="form-control @error('password') is-invalid @enderror" placeholder="اتركها فارغة إذا لم ترغب في تغييرها" style="border: 1px solid var(--border-color); color: var(--text-main); background-color: var(--bg-light);">
                        @error('password')
                        <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <!-- Status Switch -->
                    <div class="col-12 mt-4">
                        <div class="form-check form-switch d-flex align-items-center gap-3 ps-0">
                            <label class="form-check-label fw-bold cursor-pointer" for="status" style="user-select: none;">حالة الحساب (نشط / غير نشط)</label>
                            <input class="form-check-input ms-0 cursor-pointer" type="checkbox" role="switch" name="status" id="status" value="1" {{ old('status', $cashier->status) ? 'checked' : '' }} style="width: 2.5em; height: 1.25em;">
                        </div>
                        <div class="form-text text-muted small mt-1">عند تعطيل الحساب، لن يتمكن الصراف من الدخول للنظام.</div>
                    </div>
                </div>

                <!-- Divider -->
                <hr class="my-4" style="border-color: var(--border-color);">

                <!-- Action Buttons -->
                <div class="d-flex justify-content-end align-items-center gap-2">
                    <a href="{{ route('admin.cashiers.index') }}" class="btn btn-outline-secondary rounded-pill px-4 py-2">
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
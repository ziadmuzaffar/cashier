@extends('layouts.admin.app')

@section('title', 'تعديل بيانات المورد | نظام كاشير الذكي')

@section('content')
<div class="row justify-content-center">
    <!-- Page Header -->
    <div class="page-header mt-2 mb-4">
        <h1>تعديل بيانات المورد</h1>
        <p class="text-muted">تحديث معلومات الاتصال والشركة للمورد الحالي.</p>
    </div>

    <!-- Form Card -->
    <div class="card border-0 shadow-sm">
        <div class="card-body p-4">
            <form action="{{ route('admin.suppliers.update', $supplier) }}" method="POST">
                @csrf
                @method('PUT')

                <div class="row g-3">
                    <!-- Name -->
                    <div class="col-12 col-md-6">
                        <label for="name" class="form-label fw-bold">اسم المورد <span class="text-danger">*</span></label>
                        <input type="text" name="name" id="name" class="form-control @error('name') is-invalid @enderror" value="{{ old('name', $supplier->name) }}" required style="border: 1px solid var(--border-color); color: var(--text-main); background-color: var(--bg-light);">
                        @error('name')
                        <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <!-- Company Name -->
                    <div class="col-12 col-md-6">
                        <label for="company_name" class="form-label fw-bold">اسم الشركة (اختياري)</label>
                        <input type="text" name="company_name" id="company_name" class="form-control @error('company_name') is-invalid @enderror" value="{{ old('company_name', $supplier->company_name) }}" style="border: 1px solid var(--border-color); color: var(--text-main); background-color: var(--bg-light);">
                        @error('company_name')
                        <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <!-- VAT Number -->
                    <div class="col-12 col-md-6">
                        <label for="vat_number" class="form-label fw-bold">الرقم الضريبي (اختياري)</label>
                        <input type="text" name="vat_number" id="vat_number" class="form-control @error('vat_number') is-invalid @enderror" value="{{ old('vat_number', $supplier->vat_number) }}" style="border: 1px solid var(--border-color); color: var(--text-main); background-color: var(--bg-light);">
                        @error('vat_number')
                        <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <!-- Phone -->
                    <div class="col-12 col-md-6">
                        <label for="phone" class="form-label fw-bold">رقم الهاتف (اختياري)</label>
                        <input type="text" name="phone" id="phone" class="form-control @error('phone') is-invalid @enderror" value="{{ old('phone', $supplier->phone) }}" style="border: 1px solid var(--border-color); color: var(--text-main); background-color: var(--bg-light);">
                        @error('phone')
                        <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <!-- Email -->
                    <div class="col-12 col-md-6">
                        <label for="email" class="form-label fw-bold">البريد الإلكتروني (اختياري)</label>
                        <input type="email" name="email" id="email" class="form-control @error('email') is-invalid @enderror" value="{{ old('email', $supplier->email) }}" style="border: 1px solid var(--border-color); color: var(--text-main); background-color: var(--bg-light);">
                        @error('email')
                        <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <!-- Address -->
                    <div class="col-12 col-md-6">
                        <label for="address" class="form-label fw-bold">العنوان (اختياري)</label>
                        <input type="text" name="address" id="address" class="form-control @error('address') is-invalid @enderror" value="{{ old('address', $supplier->address) }}" style="border: 1px solid var(--border-color); color: var(--text-main); background-color: var(--bg-light);">
                        @error('address')
                        <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>
                </div>

                <!-- Divider -->
                <hr class="my-4" style="border-color: var(--border-color);">

                <!-- Action Buttons -->
                <div class="d-flex justify-content-end align-items-center gap-2">
                    <a href="{{ route('admin.suppliers.index') }}" class="btn btn-outline-secondary rounded-pill px-4 py-2">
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

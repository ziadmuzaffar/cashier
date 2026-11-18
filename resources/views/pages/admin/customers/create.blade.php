@extends('layouts.admin.app')

@section('title', 'إضافة عميل جديد | نظام كاشير الذكي')

@section('content')
<div class="row justify-content-center">
    <div class="col-12 col-lg-8">
        
        <!-- Page Header -->
        <div class="page-header mt-2 mb-4">
            <h1>إضافة عميل جديد</h1>
            <p class="text-muted">تسجيل عميل جديد في النظام لتمكينه من شراء السلع آجل ومتابعة حساباته.</p>
        </div>

        <div class="card border-0 shadow-sm">
            <div class="card-header bg-transparent border-0 pt-4 px-4 pb-0">
                <h5 class="fw-bold mb-0 text-main"><i class="fa-solid fa-user-plus me-1 text-primary"></i> بيانات العميل الأساسية</h5>
            </div>
            <div class="card-body p-4">
                <form action="{{ route('admin.customers.store') }}" method="POST" class="row g-3">
                    @csrf

                    <div class="col-12 col-md-6">
                        <label for="name" class="form-label small fw-bold">اسم العميل بالكامل <span class="text-danger">*</span></label>
                        <input type="text" name="name" id="name" class="form-control @error('name') is-invalid @enderror" value="{{ old('name') }}" placeholder="مثال: أحمد عبد الله الرويلي" required style="border: 1px solid var(--border-color); color: var(--text-main); background-color: var(--card-bg);">
                        @error('name')
                        <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="col-12 col-md-6">
                        <label for="phone" class="form-label small fw-bold">رقم الجوال</label>
                        <input type="text" name="phone" id="phone" class="form-control @error('phone') is-invalid @enderror" value="{{ old('phone') }}" placeholder="مثال: 0500000000" style="border: 1px solid var(--border-color); color: var(--text-main); background-color: var(--card-bg);">
                        @error('phone')
                        <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="col-12 col-md-6">
                        <label for="email" class="form-label small fw-bold">البريد الإلكتروني</label>
                        <input type="email" name="email" id="email" class="form-control @error('email') is-invalid @enderror" value="{{ old('email') }}" placeholder="مثال: name@domain.com" style="border: 1px solid var(--border-color); color: var(--text-main); background-color: var(--card-bg);">
                        @error('email')
                        <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="col-12 col-md-6">
                        <label for="status" class="form-label small fw-bold">حالة الحساب</label>
                        <select name="status" id="status" class="form-select @error('status') is-invalid @enderror" style="border: 1px solid var(--border-color); color: var(--text-main); background-color: var(--card-bg);">
                            <option value="1" {{ old('status', '1') == '1' ? 'selected' : '' }}>نشط (مسموح بالبيع له)</option>
                            <option value="0" {{ old('status') == '0' ? 'selected' : '' }}>معطل</option>
                        </select>
                        @error('status')
                        <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="col-12">
                        <label for="address" class="form-label small fw-bold">العنوان</label>
                        <textarea name="address" id="address" rows="3" class="form-control @error('address') is-invalid @enderror" placeholder="العنوان بالتفصيل..." style="border: 1px solid var(--border-color); color: var(--text-main); background-color: var(--card-bg);">{{ old('address') }}</textarea>
                        @error('address')
                        <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="col-12 d-flex gap-2 justify-content-end mt-4">
                        <a href="{{ route('admin.customers.index') }}" class="btn btn-outline-secondary rounded-pill px-4">إلغاء</a>
                        <button type="submit" class="btn btn-primary rounded-pill px-4 border-0" style="background-color: var(--primary-color);">حفظ وبيانات العميل</button>
                    </div>
                </form>
            </div>
        </div>

    </div>
</div>
@endsection

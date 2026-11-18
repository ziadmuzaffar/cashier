@extends('layouts.admin.app')

@section('title', 'تعديل بيانات العميل | نظام كاشير الذكي')

@section('content')
<div class="row justify-content-center">
    <div class="col-12 col-lg-8">
        
        <!-- Page Header -->
        <div class="page-header mt-2 mb-4">
            <h1>تعديل بيانات العميل: {{ $customer->name }}</h1>
            <p class="text-muted">تحديث معلومات التواصل أو حالة حساب العميل في النظام.</p>
        </div>

        <div class="card border-0 shadow-sm">
            <div class="card-header bg-transparent border-0 pt-4 px-4 pb-0">
                <h5 class="fw-bold mb-0 text-main"><i class="fa-solid fa-user-pen me-1 text-primary"></i> بيانات العميل</h5>
            </div>
            <div class="card-body p-4">
                <form action="{{ route('admin.customers.update', $customer) }}" method="POST" class="row g-3">
                    @csrf
                    @method('PUT')

                    <div class="col-12 col-md-6">
                        <label for="name" class="form-label small fw-bold">اسم العميل بالكامل <span class="text-danger">*</span></label>
                        <input type="text" name="name" id="name" class="form-control @error('name') is-invalid @enderror" value="{{ old('name', $customer->name) }}" required style="border: 1px solid var(--border-color); color: var(--text-main); background-color: var(--card-bg);">
                        @error('name')
                        <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="col-12 col-md-6">
                        <label for="phone" class="form-label small fw-bold">رقم الجوال</label>
                        <input type="text" name="phone" id="phone" class="form-control @error('phone') is-invalid @enderror" value="{{ old('phone', $customer->phone) }}" style="border: 1px solid var(--border-color); color: var(--text-main); background-color: var(--card-bg);">
                        @error('phone')
                        <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="col-12 col-md-6">
                        <label for="email" class="form-label small fw-bold">البريد الإلكتروني</label>
                        <input type="email" name="email" id="email" class="form-control @error('email') is-invalid @enderror" value="{{ old('email', $customer->email) }}" style="border: 1px solid var(--border-color); color: var(--text-main); background-color: var(--card-bg);">
                        @error('email')
                        <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="col-12 col-md-6">
                        <label for="status" class="form-label small fw-bold">حالة الحساب</label>
                        <select name="status" id="status" class="form-select @error('status') is-invalid @enderror" style="border: 1px solid var(--border-color); color: var(--text-main); background-color: var(--card-bg);">
                            <option value="1" {{ old('status', $customer->status) == '1' ? 'selected' : '' }}>نشط (مسموح بالبيع له)</option>
                            <option value="0" {{ old('status', $customer->status) == '0' ? 'selected' : '' }}>معطل</option>
                        </select>
                        @error('status')
                        <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="col-12">
                        <label for="address" class="form-label small fw-bold">العنوان</label>
                        <textarea name="address" id="address" rows="3" class="form-control @error('address') is-invalid @enderror" style="border: 1px solid var(--border-color); color: var(--text-main); background-color: var(--card-bg);">{{ old('address', $customer->address) }}</textarea>
                        @error('address')
                        <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="col-12 d-flex gap-2 justify-content-end mt-4">
                        <a href="{{ route('admin.customers.index') }}" class="btn btn-outline-secondary rounded-pill px-4">إلغاء</a>
                        <button type="submit" class="btn btn-primary rounded-pill px-4 border-0" style="background-color: var(--primary-color);">تحديث البيانات</button>
                    </div>
                </form>
            </div>
        </div>

    </div>
</div>
@endsection

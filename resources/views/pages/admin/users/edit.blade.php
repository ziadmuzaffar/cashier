@extends('layouts.admin.app')

@section('title', 'تعديل بيانات المستخدم | نظام كاشير الذكي')

@section('content')
<div class="row justify-content-center">
    <!-- Page Header -->
    <div class="page-header mt-2 mb-4">
        <h1>تعديل بيانات المستخدم</h1>
        <p class="text-muted">قم بتحديث بيانات المستخدم أو تغيير الفرع المرتبط، واضغط على حفظ التعديلات.</p>
    </div>

    <!-- Form Card -->
    <div class="card border-0 shadow-sm">
        <div class="card-body p-4">
            <form action="{{ route('admin.users.update', $user) }}" method="POST">
                @csrf
                @method('PUT')

                <div class="row g-3">
                    <!-- Name -->
                    <div class="col-12 col-md-6">
                        <label for="name" class="form-label fw-bold">الاسم الكامل <span class="text-danger">*</span></label>
                        <input type="text" name="name" id="name" class="form-control @error('name') is-invalid @enderror" value="{{ old('name', $user->name) }}" placeholder="مثال: أحمد محمد علي" required style="border: 1px solid var(--border-color); color: var(--text-main); background-color: var(--bg-light);">
                        @error('name')
                        <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <!-- Email -->
                    <div class="col-12 col-md-6">
                        <label for="email" class="form-label fw-bold">البريد الإلكتروني <span class="text-danger">*</span></label>
                        <input type="email" name="email" id="email" class="form-control @error('email') is-invalid @enderror" value="{{ old('email', $user->email) }}" placeholder="مثال: user@company.com" required style="border: 1px solid var(--border-color); color: var(--text-main); background-color: var(--bg-light);">
                        @error('email')
                        <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <!-- Phone -->
                    <div class="col-12 col-md-6">
                        <label for="phone" class="form-label fw-bold">رقم الهاتف (اختياري)</label>
                        <input type="text" name="phone" id="phone" class="form-control @error('phone') is-invalid @enderror" value="{{ old('phone', $user->phone) }}" placeholder="مثال: 0500000000" style="border: 1px solid var(--border-color); color: var(--text-main); background-color: var(--bg-light);">
                        @error('phone')
                        <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <!-- Branch Assignment -->
                    <div class="col-12 col-md-6">
                        <label for="branch_id" class="form-label fw-bold">الفرع المرتبط (اختياري)</label>
                        <select name="branch_id" id="branch_id" class="form-select @error('branch_id') is-invalid @enderror" style="border: 1px solid var(--border-color); color: var(--text-main); background-color: var(--bg-light);">
                            <option value="">لا يوجد فرع مرتبط (مدير عام للنظام)</option>
                            @foreach($branches as $branch)
                            <option value="{{ $branch->id }}" {{ old('branch_id', $user->branch_id) == $branch->id ? 'selected' : '' }}>
                                {{ $branch->name }}
                            </option>
                            @endforeach
                        </select>
                        <div class="form-text text-muted small">تحديد الفرع يربط العمليات ومبيعات المستخدم بفرع محدد.</div>
                        @error('branch_id')
                        <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <!-- Password -->
                    <div class="col-12 col-md-6">
                        <label for="password" class="form-label fw-bold">كلمة المرور الجديدة (اختياري)</label>
                        <input type="password" name="password" id="password" class="form-control @error('password') is-invalid @enderror" placeholder="••••••••" style="border: 1px solid var(--border-color); color: var(--text-main); background-color: var(--bg-light);">
                        <div class="form-text text-muted small">اترك حقل كلمة المرور فارغاً إذا كنت لا ترغب في تغييرها. (بحد أدنى 8 أحرف)</div>
                        @error('password')
                        <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <!-- Password Confirmation -->
                    <div class="col-12 col-md-6">
                        <label for="password_confirmation" class="form-label fw-bold">تأكيد كلمة المرور الجديدة</label>
                        <input type="password" name="password_confirmation" id="password_confirmation" class="form-control" placeholder="••••••••" style="border: 1px solid var(--border-color); color: var(--text-main); background-color: var(--bg-light);">
                    </div>
                </div>

                <!-- Divider -->
                <hr class="my-4" style="border-color: var(--border-color);">

                <!-- Action Buttons -->
                <div class="d-flex justify-content-end align-items-center gap-2">
                    <a href="{{ route('admin.users.index') }}" class="btn btn-outline-secondary rounded-pill px-4 py-2">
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

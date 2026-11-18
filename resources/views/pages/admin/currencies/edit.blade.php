@extends('layouts.admin.app')

@section('title', 'تعديل بيانات العملة | نظام كاشير الذكي')

@section('content')
<div class="row justify-content-center">
    <!-- Page Header -->
    <div class="page-header mt-2 mb-4">
        <h1>تعديل بيانات العملة: {{ $currency->name }}</h1>
        <p class="text-muted">قم بتعديل بيانات العملة وسعر الصرف المقابل للعملة الأساسية للنظام.</p>
    </div>

    <!-- Form Card -->
    <div class="card border-0 shadow-sm">
        <div class="card-body p-4">
            <form action="{{ route('admin.currencies.update', $currency) }}" method="POST">
                @csrf
                @method('PUT')

                <div class="row g-3">
                    <!-- Name -->
                    <div class="col-12 col-md-6">
                        <label for="name" class="form-label fw-bold">اسم العملة <span class="text-danger">*</span></label>
                        <input type="text" name="name" id="name" class="form-control @error('name') is-invalid @enderror" value="{{ old('name', $currency->name) }}" placeholder="مثال: دولار أمريكي" required style="border: 1px solid var(--border-color); color: var(--text-main); background-color: var(--bg-light);">
                        @error('name')
                        <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <!-- Code -->
                    <div class="col-12 col-md-6">
                        <label for="code" class="form-label fw-bold">كود العملة (ISO) <span class="text-danger">*</span></label>
                        <input type="text" name="code" id="code" class="form-control @error('code') is-invalid @enderror" value="{{ old('code', $currency->code) }}" placeholder="مثال: USD" required style="border: 1px solid var(--border-color); color: var(--text-main); background-color: var(--bg-light);">
                        <div class="form-text text-muted small">رمز العملة المكون من 3 أحرف طبقاً للمعيار الدولي.</div>
                        @error('code')
                        <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <!-- Symbol -->
                    <div class="col-12 col-md-6">
                        <label for="symbol" class="form-label fw-bold">رمز العملة (Symbol)</label>
                        <input type="text" name="symbol" id="symbol" class="form-control @error('symbol') is-invalid @enderror" value="{{ old('symbol', $currency->symbol) }}" placeholder="مثال: $ أو ر.س" style="border: 1px solid var(--border-color); color: var(--text-main); background-color: var(--bg-light);">
                        @error('symbol')
                        <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <!-- Exchange Rate -->
                    <div class="col-12 col-md-6">
                        <label for="exchange_rate" class="form-label fw-bold">سعر الصرف (مقابل العملة الأساسية) <span class="text-danger">*</span></label>
                        <input type="number" step="0.0001" name="exchange_rate" id="exchange_rate" class="form-control @error('exchange_rate') is-invalid @enderror" value="{{ old('exchange_rate', $currency->exchange_rate) }}" placeholder="مثال: 3.7500" required style="border: 1px solid var(--border-color); color: var(--text-main); background-color: var(--bg-light);" {{ $currency->is_default ? 'readonly' : '' }}>
                        <div class="form-text text-muted small">قيمة وحدة من هذه العملة بالعملة الأساسية للنظام (مثال: 1 دولار = 3.75 ريال).</div>
                        @error('exchange_rate')
                        <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <!-- Active Switch -->
                    <div class="col-12 col-md-6 mt-4">
                        <div class="form-check form-switch d-flex align-items-center gap-3 ps-0">
                            <label class="form-check-label fw-bold cursor-pointer" for="is_active" style="user-select: none;">حالة العملة (نشط / غير نشط)</label>
                            <input class="form-check-input ms-0 cursor-pointer" type="checkbox" role="switch" name="is_active" id="is_active" value="1" {{ old('is_active', $currency->is_active) ? 'checked' : '' }} {{ $currency->is_default ? 'disabled' : '' }} style="width: 2.5em; height: 1.25em;">
                            @if($currency->is_default)
                                <!-- Hidden field to ensure value is submitted if disabled -->
                                <input type="hidden" name="is_active" value="1">
                            @endif
                        </div>
                        <div class="form-text text-muted small mt-1">إذا كانت العملة غير نشطة، فلن تظهر في الخيارات المتاحة للنظام.</div>
                    </div>

                    <!-- Default Switch -->
                    <div class="col-12 col-md-6 mt-4">
                        <div class="form-check form-switch d-flex align-items-center gap-3 ps-0">
                            <label class="form-check-label fw-bold cursor-pointer" for="is_default" style="user-select: none;">العملة الافتراضية للنظام</label>
                            <input class="form-check-input ms-0 cursor-pointer" type="checkbox" role="switch" name="is_default" id="is_default" value="1" {{ old('is_default', $currency->is_default) ? 'checked' : '' }} {{ $currency->is_default ? 'disabled' : '' }} style="width: 2.5em; height: 1.25em;">
                            @if($currency->is_default)
                                <!-- Hidden field to ensure value is submitted if disabled -->
                                <input type="hidden" name="is_default" value="1">
                            @endif
                        </div>
                        <div class="form-text text-muted small mt-1">عند تفعيل هذا الخيار، ستصبح هذه العملة هي العملة الأساسية للمتجر والحسابات، وسيتم تعيين سعر صرفها تلقائياً إلى 1.0000.</div>
                    </div>
                </div>

                <!-- Divider -->
                <hr class="my-4" style="border-color: var(--border-color);">

                <!-- Action Buttons -->
                <div class="d-flex justify-content-end align-items-center gap-2">
                    <a href="{{ route('admin.currencies.index') }}" class="btn btn-outline-secondary rounded-pill px-4 py-2">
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

@section('scripts')
<script>
    $(document).ready(function() {
        const isDefaultSwitch = $('#is_default');
        const isActiveSwitch = $('#is_active');
        const exchangeRateInput = $('#exchange_rate');

        // Handle Default Switch toggles
        isDefaultSwitch.on('change', function() {
            if (this.checked) {
                // Default currency must be active and rate is always 1.0
                isActiveSwitch.prop('checked', true).prop('disabled', true);
                exchangeRateInput.val('1.0000').prop('readonly', true);
            } else {
                isActiveSwitch.prop('disabled', false);
                exchangeRateInput.prop('readonly', false);
            }
        });

        // Trigger change initially to set correct state if old values exist
        if (isDefaultSwitch.is(':checked') || "{{ $currency->is_default }}" == "1") {
            isActiveSwitch.prop('checked', true).prop('disabled', true);
            exchangeRateInput.val('1.0000').prop('readonly', true);
        }
    });
</script>
@endsection

@extends('layouts.admin.app')

@section('title', 'تعديل بيانات التصنيف | نظام كاشير الذكي')

@section('content')
<div class="row justify-content-center">
    <!-- Page Header -->
    <div class="page-header mt-2 mb-4">
        <h1>تعديل بيانات التصنيف</h1>
        <p class="text-muted">قم بتعديل البيانات الأساسية للتصنيف ثم اضغط على حفظ التعديلات.</p>
    </div>

    <!-- Form Card -->
    <div class="card border-0 shadow-sm">
        <div class="card-body p-4">
            <form action="{{ route('admin.categories.update', $category) }}" method="POST">
                @csrf
                @method('PUT')

                <div class="row g-3">
                    <!-- Name -->
                    <div class="col-12 col-md-6">
                        <label for="name" class="form-label fw-bold">اسم التصنيف <span class="text-danger">*</span></label>
                        <input type="text" name="name" id="name" class="form-control @error('name') is-invalid @enderror" value="{{ old('name', $category->name) }}" placeholder="مثال: مشروبات ساخنة، وجبات سريعة" required style="border: 1px solid var(--border-color); color: var(--text-main); background-color: var(--bg-light);">
                        @error('name')
                        <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <!-- Color Code -->
                    <div class="col-12 col-md-6">
                        <label for="color_code" class="form-label fw-bold">لون التصنيف في شاشة البيع (اختياري)</label>
                        <div class="d-flex gap-2">
                            <input type="color" id="color_picker" class="form-control form-control-color border-0 rounded-circle" value="{{ old('color_code', $category->color_code ?? '#4f46e5') }}" title="اختر اللون" style="width: 42px; height: 42px; padding: 0; background: none; cursor: pointer;">
                            <input type="text" name="color_code" id="color_code" class="form-control @error('color_code') is-invalid @enderror" value="{{ old('color_code', $category->color_code ?? '#4f46e5') }}" placeholder="#4f46e5" maxlength="7" style="border: 1px solid var(--border-color); color: var(--text-main); background-color: var(--bg-light);">
                        </div>
                        <div class="form-text text-muted small">يتم استخدام هذا اللون لتمييز أزرار التصنيف في شاشة المبيعات (POS).</div>
                        @error('color_code')
                        <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <!-- Description -->
                    <div class="col-12">
                        <label for="description" class="form-label fw-bold">الوصف (اختياري)</label>
                        <textarea name="description" id="description" class="form-control @error('description') is-invalid @enderror" placeholder="اكتب وصفاً مختصراً للتصنيف..." rows="3" style="border: 1px solid var(--border-color); color: var(--text-main); background-color: var(--bg-light);">{{ old('description', $category->description) }}</textarea>
                        @error('description')
                        <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>
                </div>

                <!-- Divider -->
                <hr class="my-4" style="border-color: var(--border-color);">

                <!-- Action Buttons -->
                <div class="d-flex justify-content-end align-items-center gap-2">
                    <a href="{{ route('admin.categories.index') }}" class="btn btn-outline-secondary rounded-pill px-4 py-2">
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
        const picker = $('#color_picker');
        const codeInput = $('#color_code');

        picker.on('input', function() {
            codeInput.val($(this).val());
        });

        codeInput.on('input', function() {
            let val = $(this).val();
            if (val && !val.startsWith('#')) {
                val = '#' + val;
                $(this).val(val);
            }
            if (/^#[0-9A-F]{6}$/i.test(val)) {
                picker.val(val);
            }
        });
    });
</script>
@endsection
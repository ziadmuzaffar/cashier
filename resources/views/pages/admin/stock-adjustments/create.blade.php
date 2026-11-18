@extends('layouts.admin.app')

@section('title', 'إجراء تسوية مخزون جديدة | نظام كاشير الذكي')

@section('content')
<div class="row justify-content-center">
    <!-- Page Header -->
    <div class="page-header mt-2 mb-4">
        <h1>إجراء تسوية مخزون جديدة</h1>
        <p class="text-muted">قم بتحديد المستودع والمنتج وتحديد نوع التعديل وقيمته لتحديث كميات المخزون يدوياً.</p>
    </div>

    <!-- Form Card -->
    <div class="card border-0 shadow-sm">
        <div class="card-body p-4">
            <form action="{{ route('admin.stock-adjustments.store') }}" method="POST">
                @csrf

                <div class="row g-3">
                    <!-- Warehouse -->
                    <div class="col-12 col-md-6">
                        <label for="warehouse_id" class="form-label fw-bold">المستودع <span class="text-danger">*</span></label>
                        <select name="warehouse_id" id="warehouse_id" class="form-select @error('warehouse_id') is-invalid @enderror" required style="border: 1px solid var(--border-color); color: var(--text-main); background-color: var(--bg-light);">
                            <option value="">-- اختر المستودع --</option>
                            @foreach($warehouses as $warehouse)
                            <option value="{{ $warehouse->id }}" {{ old('warehouse_id') == $warehouse->id ? 'selected' : '' }}>{{ $warehouse->name }}</option>
                            @endforeach
                        </select>
                        @error('warehouse_id')
                        <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <!-- Product -->
                    <div class="col-12 col-md-6">
                        <label for="product_id" class="form-label fw-bold">المنتج <span class="text-danger">*</span></label>
                        <select name="product_id" id="product_id" class="form-select @error('product_id') is-invalid @enderror" required style="border: 1px solid var(--border-color); color: var(--text-main); background-color: var(--bg-light);">
                            <option value="">-- اختر المنتج --</option>
                            @foreach($products as $product)
                            <option value="{{ $product->id }}" {{ old('product_id') == $product->id ? 'selected' : '' }}>{{ $product->name }} (SKU: {{ $product->sku ?? '-' }})</option>
                            @endforeach
                        </select>
                        @error('product_id')
                        <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <!-- Type -->
                    <div class="col-12 col-md-6">
                        <label for="type" class="form-label fw-bold">نوع التسوية <span class="text-danger">*</span></label>
                        <select name="type" id="type" class="form-select @error('type') is-invalid @enderror" required style="border: 1px solid var(--border-color); color: var(--text-main); background-color: var(--bg-light);">
                            <option value="addition" {{ old('type') == 'addition' ? 'selected' : '' }}>إضافة كميات (+)</option>
                            <option value="subtraction" {{ old('type') == 'subtraction' ? 'selected' : '' }}>سحب / صرف كميات (-)</option>
                            <option value="damage" {{ old('type') == 'damage' ? 'selected' : '' }}>تالف / بضاعة تالفة (-)</option>
                            <option value="loss" {{ old('type') == 'loss' ? 'selected' : '' }}>فقدان / نقص في المستودع (-)</option>
                            <option value="audit" {{ old('type') == 'audit' ? 'selected' : '' }}>تسوية جرد سنوي / دوري</option>
                        </select>
                        @error('type')
                        <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <!-- Quantity -->
                    <div class="col-12 col-md-6">
                        <label for="quantity" class="form-label fw-bold">الكمية المعدلة <span class="text-danger">*</span></label>
                        <input type="number" name="quantity" id="quantity" class="form-control @error('quantity') is-invalid @enderror" value="{{ old('quantity', 1) }}" min="1" required style="border: 1px solid var(--border-color); color: var(--text-main); background-color: var(--bg-light);">
                        @error('quantity')
                        <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <!-- Notes -->
                    <div class="col-12">
                        <label for="notes" class="form-label fw-bold">سبب التعديل أو ملاحظات إضافية (اختياري)</label>
                        <textarea name="notes" id="notes" rows="4" class="form-control @error('notes') is-invalid @enderror" placeholder="اكتب تفاصيل أو سبب تسوية المخزون..." style="border: 1px solid var(--border-color); color: var(--text-main); background-color: var(--bg-light);">{{ old('notes') }}</textarea>
                        @error('notes')
                        <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>
                </div>

                <!-- Divider -->
                <hr class="my-4" style="border-color: var(--border-color);">

                <!-- Action Buttons -->
                <div class="d-flex justify-content-end align-items-center gap-2">
                    <a href="{{ route('admin.stock-adjustments.index') }}" class="btn btn-outline-secondary rounded-pill px-4 py-2">
                        إلغاء
                    </a>
                    <button type="submit" class="btn btn-primary rounded-pill px-4 py-2 border-0" style="background-color: var(--primary-color);">
                        <i class="fa-solid fa-floppy-disk me-1"></i> حفظ وتعديل المخزون
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>
@endsection

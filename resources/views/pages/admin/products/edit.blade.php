@extends('layouts.admin.app')

@section('title', 'تعديل بيانات المنتج | نظام كاشير الذكي')

@section('content')
<div class="row justify-content-center">
    <!-- Page Header -->
    <div class="page-header mt-2 mb-4">
        <h1>تعديل بيانات المنتج</h1>
        <p class="text-muted">قم بتعديل البيانات الأساسية للمنتج ثم اضغط على حفظ التعديلات.</p>
    </div>

    <!-- Form Card -->
    <div class="card border-0 shadow-sm">
        <div class="card-body p-4">
            <form action="{{ route('admin.products.update', $product) }}" method="POST" enctype="multipart/form-data">
                @csrf
                @method('PUT')

                <div class="row g-3">
                    <!-- Name -->
                    <div class="col-12 col-md-6">
                        <label for="name" class="form-label fw-bold">اسم المنتج <span class="text-danger">*</span></label>
                        <input type="text" name="name" id="name" class="form-control @error('name') is-invalid @enderror" value="{{ old('name', $product->name) }}" placeholder="مثال: مشروب غازي 330 مل" required style="border: 1px solid var(--border-color); color: var(--text-main); background-color: var(--bg-light);">
                        @error('name')
                        <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <!-- Category Selection -->
                    <div class="col-12 col-md-6">
                        <label for="category_id" class="form-label fw-bold">القسم / التصنيف</label>
                        <select name="category_id" id="category_id" class="form-select @error('category_id') is-invalid @enderror" style="border: 1px solid var(--border-color); color: var(--text-main); background-color: var(--bg-light);">
                            <option value="">اختر القسم (اختياري)...</option>
                            @foreach($categories as $category)
                            <option value="{{ $category->id }}" {{ old('category_id', $product->category_id) == $category->id ? 'selected' : '' }}>{{ $category->name }}</option>
                            @endforeach
                        </select>
                        @error('category_id')
                        <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <!-- SKU -->
                    <div class="col-12 col-md-6">
                        <label for="sku" class="form-label fw-bold">الرمز التعريفي (SKU) <span class="text-danger">*</span></label>
                        <input type="text" name="sku" id="sku" class="form-control @error('sku') is-invalid @enderror" value="{{ old('sku', $product->sku) }}" placeholder="مثال: PROD-10023" required style="border: 1px solid var(--border-color); color: var(--text-main); background-color: var(--bg-light);">
                        @error('sku')
                        <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <!-- Barcode -->
                    <div class="col-12 col-md-6">
                        <label for="barcode" class="form-label fw-bold">الرمز الشريطي (Barcode)</label>
                        <input type="text" name="barcode" id="barcode" class="form-control @error('barcode') is-invalid @enderror" value="{{ old('barcode', $product->barcode) }}" placeholder="مثال: 6281000100019" style="border: 1px solid var(--border-color); color: var(--text-main); background-color: var(--bg-light);">
                        @error('barcode')
                        <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <!-- Cost Price -->
                    <div class="col-12 col-md-6">
                        <label for="cost_price" class="form-label fw-bold">سعر التكلفة ({{ $currency_symbol }}) <span class="text-danger">*</span></label>
                        <input type="number" step="0.01" name="cost_price" id="cost_price" class="form-control @error('cost_price') is-invalid @enderror" value="{{ old('cost_price', $product->cost_price) }}" placeholder="مثال: 3.50" required style="border: 1px solid var(--border-color); color: var(--text-main); background-color: var(--bg-light);">
                        @error('cost_price')
                        <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <!-- Selling Price -->
                    <div class="col-12 col-md-6">
                        <label for="selling_price" class="form-label fw-bold">سعر البيع ({{ $currency_symbol }}) <span class="text-danger">*</span></label>
                        <input type="number" step="0.01" name="selling_price" id="selling_price" class="form-control @error('selling_price') is-invalid @enderror" value="{{ old('selling_price', $product->selling_price) }}" placeholder="مثال: 5.00" required style="border: 1px solid var(--border-color); color: var(--text-main); background-color: var(--bg-light);">
                        @error('selling_price')
                        <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <!-- Minimum Stock Alert Quantity -->
                    <div class="col-12 col-md-6">
                        <label for="minimum_quantity" class="form-label fw-bold">حد التنبيه بالنقص (الحد الأدنى للمخزون) <span class="text-danger">*</span></label>
                        <input type="number" name="minimum_quantity" id="minimum_quantity" class="form-control @error('minimum_quantity') is-invalid @enderror" value="{{ old('minimum_quantity', $product->minimum_quantity) }}" placeholder="مثال: 5" required style="border: 1px solid var(--border-color); color: var(--text-main); background-color: var(--bg-light);">
                        @error('minimum_quantity')
                        <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <!-- Image Upload -->
                    <div class="col-12">
                        <label for="image" class="form-label fw-bold">صورة المنتج</label>
                        @if($product->image_path)
                        <div class="mb-3 d-flex align-items-center gap-3">
                            <img src="{{ asset($product->image_path) }}" alt="{{ $product->name }}" class="img-thumbnail" style="max-width: 100px; border-radius: 8px;">
                            <div class="text-muted small">هناك صورة مرفوعة بالفعل. يمكنك رفع صورة جديدة لاستبدالها.</div>
                        </div>
                        @endif
                        <input type="file" name="image" id="image" class="form-control @error('image') is-invalid @enderror" accept="image/*" style="border: 1px solid var(--border-color); color: var(--text-main); background-color: var(--bg-light);">
                        <div class="form-text text-muted small">الصيغ المقبولة: jpeg, png, jpg, gif, svg, webp. الحد الأقصى للملف: 2 ميجابايت.</div>
                        @error('image')
                        <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <!-- Status Switch -->
                    <div class="col-12 mt-4">
                        <div class="form-check form-switch d-flex align-items-center gap-3 ps-0">
                            <label class="form-check-label fw-bold cursor-pointer" for="status" style="user-select: none;">حالة المنتج (نشط / غير نشط)</label>
                            <input class="form-check-input ms-0 cursor-pointer" type="checkbox" role="switch" name="status" id="status" value="1" {{ old('status', $product->status) ? 'checked' : '' }} style="width: 2.5em; height: 1.25em;">
                        </div>
                        <div class="form-text text-muted small mt-1">عند تعطيل المنتج، لن يظهر في شاشة البيع (POS).</div>
                    </div>
                </div>

                <!-- Divider -->
                <hr class="my-4" style="border-color: var(--border-color);">

                <!-- Action Buttons -->
                <div class="d-flex justify-content-end align-items-center gap-2">
                    <a href="{{ route('admin.products.index') }}" class="btn btn-outline-secondary rounded-pill px-4 py-2">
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
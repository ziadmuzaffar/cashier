@extends('layouts.admin.app')

@section('title', 'إعدادات النظام | كاشير الذكي')

@section('content')
<div class="row">
    <!-- Page Header -->
    <div class="col-12 mt-2 mb-4">
        <h1 class="fw-bold text-main">إعدادات النظام والمنشأة</h1>
        <p class="text-muted mb-0">إدارة هوية المنشأة، الضرائب، خيارات العملات المتعددة وأسعار الصرف من مكان واحد.</p>
    </div>

    <!-- Settings Navigation (Tabs on Top) -->
    <div class="col-12 mb-4">
        <div class="card border-0 shadow-sm rounded-4 overflow-hidden" style="background-color: var(--card-bg); border: 1px solid var(--border-color) !important;">
            <div class="card-body p-2">
                <div class="nav nav-pills flex-row flex-nowrap overflow-x-auto gap-2 p-1 rounded-3 justify-content-start justify-content-md-center" id="settingsTabs" role="tablist" style="background-color: var(--bg-light); scrollbar-width: none; -ms-overflow-style: none;">
                    <button class="nav-link d-flex align-items-center gap-2 py-2 px-3 py-md-3 px-md-4 rounded-3 border-0 active flex-fill flex-md-grow-0 justify-content-center" 
                        id="profile-tab" data-bs-toggle="pill" data-bs-target="#profile" type="button" role="tab" aria-controls="profile" aria-selected="true">
                        <i class="fa-solid fa-building-user fs-5 text-muted-icon"></i>
                        <span class="fw-bold">هوية المنشأة</span>
                    </button>
                    
                    <button class="nav-link d-flex align-items-center gap-2 py-2 px-3 py-md-3 px-md-4 rounded-3 border-0 flex-fill flex-md-grow-0 justify-content-center" 
                        id="currencies-tab" data-bs-toggle="pill" data-bs-target="#currencies" type="button" role="tab" aria-controls="currencies" aria-selected="false">
                        <i class="fa-solid fa-money-bill-wave fs-5 text-muted-icon"></i>
                        <span class="fw-bold">العملات وأسعار الصرف</span>
                    </button>
                    
                    <button class="nav-link d-flex align-items-center gap-2 py-2 px-3 py-md-3 px-md-4 rounded-3 border-0 flex-fill flex-md-grow-0 justify-content-center" 
                        id="system-tab" data-bs-toggle="pill" data-bs-target="#system" type="button" role="tab" aria-controls="system" aria-selected="false">
                        <i class="fa-solid fa-gears fs-5 text-muted-icon"></i>
                        <span class="fw-bold">إعدادات النظام والضريبة</span>
                    </button>

                    <button class="nav-link d-flex align-items-center gap-2 py-2 px-3 py-md-3 px-md-4 rounded-3 border-0 flex-fill flex-md-grow-0 justify-content-center" 
                        id="hardware-tab" data-bs-toggle="pill" data-bs-target="#hardware" type="button" role="tab" aria-controls="hardware" aria-selected="false">
                        <i class="fa-solid fa-print fs-5 text-muted-icon"></i>
                        <span class="fw-bold">الطابعة والماسح الضوئي</span>
                    </button>
                </div>
            </div>
        </div>
    </div>

    <!-- Settings Content Panel -->
    <div class="col-12 mb-4">
        <div class="tab-content" id="settingsTabsContent">
            
            <!-- Profile Settings Tab Pane -->
            <div class="tab-pane fade show active" id="profile" role="tabpanel" aria-labelledby="profile-tab">
                <div class="card border-0 shadow-sm rounded-4" style="background-color: var(--card-bg); border: 1px solid var(--border-color) !important;">
                    <div class="card-header border-bottom border-light-subtle bg-transparent p-4">
                        <h4 class="fw-bold mb-0 text-main"><i class="fa-solid fa-building me-2 text-primary"></i> بيانات هوية المنشأة</h4>
                        <p class="text-muted small mb-0 mt-1">تحديد الهوية البصرية ومعلومات الفواتير والاتصال الرسمية.</p>
                    </div>
                    <div class="card-body p-4">
                        <form action="{{ route('admin.settings.update') }}" method="POST" enctype="multipart/form-data">
                            @csrf
                            @method('PUT')
                            <input type="hidden" name="active_tab" value="profile">

                            <div class="row g-4">
                                <!-- Logo Selection -->
                                <div class="col-12 d-flex flex-column flex-sm-row align-items-center gap-4 mb-3">
                                    <div class="logo-preview-container d-flex align-items-center justify-content-center border rounded-4 bg-light overflow-hidden shadow-sm" style="width: 120px; height: 120px; border: 1px solid var(--border-color) !important;">
                                        @if($setting->logo)
                                        <img src="{{ asset('storage/' . $setting->logo) }}" alt="شعار المنشأة" class="w-100 h-100 object-fit-contain" id="logo-preview">
                                        @else
                                        <i class="fa-solid fa-image text-muted fs-1" id="logo-icon-preview"></i>
                                        @endif
                                    </div>
                                    <div>
                                        <label for="logo" class="form-label fw-bold text-main">شعار المنشأة التجاري</label>
                                        <input type="file" name="logo" id="logo" class="form-control @error('logo') is-invalid @enderror" style="border: 1px solid var(--border-color); color: var(--text-main); background-color: var(--bg-light);" onchange="previewFile()">
                                        <div class="form-text text-muted small mt-1">يُفضل استخدام صورة شفافة من نوع PNG لا تتجاوز 2 ميجابايت.</div>
                                        @error('logo')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                        @enderror
                                    </div>
                                </div>

                                <!-- Business Name -->
                                <div class="col-12 col-md-6">
                                    <label for="business_name" class="form-label fw-bold text-main">اسم المنشأة / الاسم التجاري <span class="text-danger">*</span></label>
                                    <input type="text" name="business_name" id="business_name" class="form-control @error('business_name') is-invalid @enderror" value="{{ old('business_name', $setting->business_name) }}" required style="border: 1px solid var(--border-color); color: var(--text-main); background-color: var(--bg-light);">
                                    @error('business_name')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>

                                <!-- Tax Number -->
                                <div class="col-12 col-md-6">
                                    <label for="tax_number" class="form-label fw-bold text-main">الرقم الضريبي للمنشأة</label>
                                    <input type="text" name="tax_number" id="tax_number" class="form-control @error('tax_number') is-invalid @enderror" value="{{ old('tax_number', $setting->tax_number) }}" placeholder="مثال: 300012345600003" style="border: 1px solid var(--border-color); color: var(--text-main); background-color: var(--bg-light);">
                                    @error('tax_number')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>

                                <!-- Phone -->
                                <div class="col-12 col-md-6">
                                    <label for="phone" class="form-label fw-bold text-main">رقم الهاتف للاتصال</label>
                                    <input type="text" name="phone" id="phone" class="form-control @error('phone') is-invalid @enderror" value="{{ old('phone', $setting->phone) }}" placeholder="مثال: 0500000000" style="border: 1px solid var(--border-color); color: var(--text-main); background-color: var(--bg-light);">
                                    @error('phone')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>

                                <!-- Currency Select (Legacy placeholder) -->
                                <div class="col-12 col-md-6">
                                    <label for="currency" class="form-label fw-bold text-main">العملة الأساسية للنظام <span class="text-danger">*</span></label>
                                    <select name="currency" id="currency" class="form-select @error('currency') is-invalid @enderror" required style="border: 1px solid var(--border-color); color: var(--text-main); background-color: var(--bg-light);">
                                        @foreach($currencies as $curr)
                                            <option value="{{ $curr->code }}" {{ old('currency', $setting->currency) === $curr->code ? 'selected' : '' }}>
                                                {{ $curr->name }} ({{ $curr->code }})
                                            </option>
                                        @endforeach
                                    </select>
                                    @error('currency')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>

                                <!-- Address -->
                                <div class="col-12">
                                    <label for="address" class="form-label fw-bold text-main">العنوان الرئيسي</label>
                                    <input type="text" name="address" id="address" class="form-control @error('address') is-invalid @enderror" value="{{ old('address', $setting->address) }}" placeholder="المدينة، الشارع، الرمز البريدي" style="border: 1px solid var(--border-color); color: var(--text-main); background-color: var(--bg-light);">
                                    @error('address')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>

                                <!-- Hidden tax_rate to prevent validation error on general submit -->
                                <input type="hidden" name="tax_rate" value="{{ $setting->tax_rate }}">
                            </div>

                            <hr class="my-4" style="border-color: var(--border-color);">

                            <div class="d-flex justify-content-end">
                                <button type="submit" class="btn btn-primary rounded-pill px-5 py-2 border-0 shadow-sm" style="background-color: var(--primary-color);">
                                    <i class="fa-solid fa-floppy-disk me-1"></i> حفظ هوية المنشأة
                                </button>
                            </div>
                        </form>
                    </div>
                </div>
            </div>

            <!-- Currencies Management Tab Pane -->
            <div class="tab-pane fade" id="currencies" role="tabpanel" aria-labelledby="currencies-tab">
                <div class="card border-0 shadow-sm rounded-4" style="background-color: var(--card-bg); border: 1px solid var(--border-color) !important;">
                    <div class="card-header border-bottom border-light-subtle bg-transparent p-4 d-flex flex-column flex-sm-row justify-content-between align-items-start align-items-sm-center gap-3">
                        <div>
                            <h4 class="fw-bold mb-0 text-main"><i class="fa-solid fa-coins me-2 text-primary"></i> إدارة العملات وأسعار الصرف</h4>
                            <p class="text-muted small mb-0 mt-1">تحديد عملات المتجر وتحديث أسعار الصرف الحالية مقارنة بالعملة الأساسية.</p>
                        </div>
                        <button type="button" class="btn btn-primary d-flex align-items-center gap-2 px-4 py-2 rounded-pill shadow-sm border-0" 
                            data-bs-toggle="modal" data-bs-target="#addCurrencyModal" style="background-color: var(--primary-color);">
                            <i class="fa-solid fa-plus fs-6"></i>
                            <span class="fw-bold">إضافة عملة جديدة</span>
                        </button>
                    </div>
                    <div class="card-body p-4">
                        <!-- Search Form (AJAX target) -->
                        <div class="row mb-4">
                            <div class="col-12 col-md-6">
                                <div class="position-relative search-input-wrapper">
                                    <input type="text" name="currency_search" class="form-control rounded-pill ps-4 py-2 border-light" value="{{ $search }}" placeholder="ابحث باسم العملة، الكود (USD)، أو الرمز ($)..." style="background-color: var(--bg-light); border: 1px solid var(--border-color); color: var(--text-main);">
                                    <i class="fa-solid fa-magnifying-glass position-absolute text-muted search-icon" style="left: 15px; top: 50%; transform: translateY(-50%);"></i>
                                    <div class="spinner-border spinner-border-sm text-primary position-absolute d-none search-spinner" style="left: 15px; top: 50%; transform: translateY(-50%); width: 1rem; height: 1rem;" role="status"></div>
                                </div>
                            </div>
                        </div>

                        <!-- Currencies List Container -->
                        <div id="currencies-list-container" class="position-relative">
                            @include('pages.admin.currencies.partials.list', ['currencies' => $allCurrencies])
                        </div>
                    </div>
                </div>
            </div>

            <!-- System Settings Tab Pane -->
            <div class="tab-pane fade" id="system" role="tabpanel" aria-labelledby="system-tab">
                <div class="card border-0 shadow-sm rounded-4" style="background-color: var(--card-bg); border: 1px solid var(--border-color) !important;">
                    <div class="card-header border-bottom border-light-subtle bg-transparent p-4">
                        <h4 class="fw-bold mb-0 text-main"><i class="fa-solid fa-gears me-2 text-primary"></i> إعدادات النظام والضريبة</h4>
                        <p class="text-muted small mb-0 mt-1">التحكم في المتغيرات العامة للنظام مثل الضريبة وتذييل الفاتورة.</p>
                    </div>
                    <div class="card-body p-4">
                        <form action="{{ route('admin.settings.update') }}" method="POST">
                            @csrf
                            @method('PUT')
                            <input type="hidden" name="active_tab" value="system">
                            
                            <!-- Carry over business profile fields so they aren't blanked -->
                            <input type="hidden" name="business_name" value="{{ $setting->business_name }}">
                            <input type="hidden" name="tax_number" value="{{ $setting->tax_number }}">
                            <input type="hidden" name="currency" value="{{ $setting->currency }}">
                            <input type="hidden" name="phone" value="{{ $setting->phone }}">
                            <input type="hidden" name="address" value="{{ $setting->address }}">

                            <div class="row g-4">
                                <!-- VAT Rate -->
                                <div class="col-12 col-md-6">
                                    <label for="tax_rate" class="form-label fw-bold text-main">نسبة ضريبة القيمة المضافة الافتراضية (%) <span class="text-danger">*</span></label>
                                    <div class="input-group">
                                        <input type="number" step="0.01" name="tax_rate" id="tax_rate" class="form-control @error('tax_rate') is-invalid @enderror" value="{{ old('tax_rate', $setting->tax_rate) }}" required style="border: 1px solid var(--border-color); color: var(--text-main); background-color: var(--bg-light);">
                                        <span class="input-group-text" style="background-color: var(--bg-light); border: 1px solid var(--border-color); color: var(--text-muted);">%</span>
                                    </div>
                                    <div class="form-text text-muted small mt-1">تستخدم هذه النسبة افتراضياً عند إنشاء الفواتير وشاشات المبيعات و POS.</div>
                                    @error('tax_rate')
                                    <div class="invalid-feedback text-danger d-block">{{ $message }}</div>
                                    @enderror
                                </div>

                                <!-- Invoice Footer Text -->
                                <div class="col-12">
                                    <label for="footer_text" class="form-label fw-bold text-main">تذييل الفاتورة الافتراضي (نص ترحيبي أو شروط الاسترجاع)</label>
                                    <textarea name="footer_text" id="footer_text" rows="4" class="form-control @error('footer_text') is-invalid @enderror" placeholder="مثال: شكراً لتسوقكم معنا! البضاعة المباعة تسترجع خلال 3 أيام." style="border: 1px solid var(--border-color); color: var(--text-main); background-color: var(--bg-light);">{{ old('footer_text', $setting->footer_text) }}</textarea>
                                    @error('footer_text')
                                    <div class="invalid-feedback text-danger d-block">{{ $message }}</div>
                                    @enderror
                                </div>
                            </div>

                            <hr class="my-4" style="border-color: var(--border-color);">

                            <div class="d-flex justify-content-end">
                                <button type="submit" class="btn btn-primary rounded-pill px-5 py-2 border-0 shadow-sm" style="background-color: var(--primary-color);">
                                    <i class="fa-solid fa-floppy-disk me-1"></i> حفظ إعدادات النظام
                                </button>
                            </div>
                        </form>
                    </div>
            </div>

            <!-- Hardware Settings Tab Pane -->
            <div class="tab-pane fade" id="hardware" role="tabpanel" aria-labelledby="hardware-tab">
                <div class="card border-0 shadow-sm rounded-4" style="background-color: var(--card-bg); border: 1px solid var(--border-color) !important;">
                    <div class="card-header border-bottom border-light-subtle bg-transparent p-4">
                        <h4 class="fw-bold mb-0 text-main"><i class="fa-solid fa-print me-2 text-primary"></i> إعدادات الطابعة والماسح الضوئي</h4>
                        <p class="text-muted small mb-0 mt-1">تكوين أجهزة الطباعة الحرارية للفواتير وإعدادات قارئ الباركود/الماسح الضوئي للـ POS.</p>
                    </div>
                    <div class="card-body p-4">
                        <form action="{{ route('admin.settings.update') }}" method="POST">
                            @csrf
                            @method('PUT')
                            <input type="hidden" name="active_tab" value="hardware">
                            
                            <!-- Carry over business profile fields so they aren't blanked -->
                            <input type="hidden" name="business_name" value="{{ $setting->business_name }}">
                            <input type="hidden" name="tax_number" value="{{ $setting->tax_number }}">
                            <input type="hidden" name="currency" value="{{ $setting->currency }}">
                            <input type="hidden" name="phone" value="{{ $setting->phone }}">
                            <input type="hidden" name="address" value="{{ $setting->address }}">
                            <input type="hidden" name="tax_rate" value="{{ $setting->tax_rate }}">
                            <input type="hidden" name="footer_text" value="{{ $setting->footer_text }}">

                            <div class="row g-4">
                                <!-- SECTION 1: Printer Settings -->
                                <div class="col-12">
                                    <h5 class="fw-bold text-primary mb-3 border-bottom pb-2">
                                        <i class="fa-solid fa-print me-2"></i> إعدادات طابعة الفواتير الحرارية
                                    </h5>
                                </div>

                                <!-- Printer Type -->
                                <div class="col-12 col-md-6">
                                    <label for="printer_type" class="form-label fw-bold text-main">نوع اتصال الطابعة <span class="text-danger">*</span></label>
                                    <select name="printer_type" id="printer_type" class="form-select @error('printer_type') is-invalid @enderror" required style="border: 1px solid var(--border-color); color: var(--text-main); background-color: var(--bg-light);">
                                        <option value="local" {{ old('printer_type', $setting->printer_type) === 'local' ? 'selected' : '' }}>طباعة محلية (عبر المتصفح window.print)</option>
                                        <option value="network" {{ old('printer_type', $setting->printer_type) === 'network' ? 'selected' : '' }}>طابعة شبكة (Network/IP Printer)</option>
                                        <option value="bluetooth" {{ old('printer_type', $setting->printer_type) === 'bluetooth' ? 'selected' : '' }}>طابعة بلوتوث (Bluetooth Printer)</option>
                                    </select>
                                    <div class="form-text text-muted small mt-1">حدد كيفية اتصال جهاز الكاشير بالطابعة الحرارية.</div>
                                    @error('printer_type')
                                    <div class="invalid-feedback text-danger d-block">{{ $message }}</div>
                                    @enderror
                                </div>

                                <!-- Paper Size -->
                                <div class="col-12 col-md-6">
                                    <label for="printer_paper_size" class="form-label fw-bold text-main">حجم ورق الطباعة <span class="text-danger">*</span></label>
                                    <select name="printer_paper_size" id="printer_paper_size" class="form-select @error('printer_paper_size') is-invalid @enderror" required style="border: 1px solid var(--border-color); color: var(--text-main); background-color: var(--bg-light);">
                                        <option value="80mm" {{ old('printer_paper_size', $setting->printer_paper_size) === '80mm' ? 'selected' : '' }}>80 ملم (حراري قياسي)</option>
                                        <option value="58mm" {{ old('printer_paper_size', $setting->printer_paper_size) === '58mm' ? 'selected' : '' }}>58 ملم (حراري صغير)</option>
                                        <option value="A4" {{ old('printer_paper_size', $setting->printer_paper_size) === 'A4' ? 'selected' : '' }}>A4 (ورق قياسي)</option>
                                    </select>
                                    <div class="form-text text-muted small mt-1">تأثير حجم الورق على شكل وتنسيق الفاتورة المطبوعة.</div>
                                    @error('printer_paper_size')
                                    <div class="invalid-feedback text-danger d-block">{{ $message }}</div>
                                    @enderror
                                </div>

                                <!-- Network Printer IP -->
                                <div class="col-12 col-md-6 network-printer-field">
                                    <label for="printer_ip" class="form-label fw-bold text-main">عنوان IP الخاص بالطابعة</label>
                                    <input type="text" name="printer_ip" id="printer_ip" class="form-control @error('printer_ip') is-invalid @enderror" value="{{ old('printer_ip', $setting->printer_ip) }}" placeholder="مثال: 192.168.1.100" style="border: 1px solid var(--border-color); color: var(--text-main); background-color: var(--bg-light);">
                                    @error('printer_ip')
                                    <div class="invalid-feedback text-danger d-block">{{ $message }}</div>
                                    @enderror
                                </div>

                                <!-- Network Printer Port -->
                                <div class="col-12 col-md-6 network-printer-field">
                                    <label for="printer_port" class="form-label fw-bold text-main">منفذ الطابعة (Port)</label>
                                    <input type="text" name="printer_port" id="printer_port" class="form-control @error('printer_port') is-invalid @enderror" value="{{ old('printer_port', $setting->printer_port) }}" placeholder="مثال: 9100" style="border: 1px solid var(--border-color); color: var(--text-main); background-color: var(--bg-light);">
                                    @error('printer_port')
                                    <div class="invalid-feedback text-danger d-block">{{ $message }}</div>
                                    @enderror
                                </div>

                                <!-- SECTION 2: Barcode Scanner Settings -->
                                <div class="col-12 mt-5">
                                    <h5 class="fw-bold text-primary mb-3 border-bottom pb-2">
                                        <i class="fa-solid fa-barcode me-2"></i> إعدادات ماسح الباركود (قارئ الباركود)
                                    </h5>
                                </div>

                                <!-- Scanner Active -->
                                <div class="col-12 col-md-4">
                                    <div class="form-check form-switch d-flex align-items-center gap-3 ps-0">
                                        <label class="form-check-label fw-bold text-main cursor-pointer" for="scanner_active" style="user-select: none;">تفعيل قارئ الباركود</label>
                                        <input class="form-check-input ms-0 cursor-pointer" type="checkbox" role="switch" name="scanner_active" id="scanner_active" value="1" {{ old('scanner_active', $setting->scanner_active) ? 'checked' : '' }} style="width: 2.5em; height: 1.25em;">
                                    </div>
                                    <div class="form-text text-muted small mt-2">تشغيل أو إيقاف دعم إدخال الباركود السريع في شاشة المبيعات.</div>
                                </div>

                                <!-- Auto Add to Cart -->
                                <div class="col-12 col-md-4">
                                    <div class="form-check form-switch d-flex align-items-center gap-3 ps-0">
                                        <label class="form-check-label fw-bold text-main cursor-pointer" for="scanner_auto_add" style="user-select: none;">إضافة المنتج للسلة تلقائياً</label>
                                        <input class="form-check-input ms-0 cursor-pointer" type="checkbox" role="switch" name="scanner_auto_add" id="scanner_auto_add" value="1" {{ old('scanner_auto_add', $setting->scanner_auto_add) ? 'checked' : '' }} style="width: 2.5em; height: 1.25em;">
                                    </div>
                                    <div class="form-text text-muted small mt-2">عند مسح الباركود، يتم إدراج المنتج فوراً في السلة دون الحاجة للضغط عليه.</div>
                                </div>

                                <!-- Auto Focus Input -->
                                <div class="col-12 col-md-4">
                                    <div class="form-check form-switch d-flex align-items-center gap-3 ps-0">
                                        <label class="form-check-label fw-bold text-main cursor-pointer" for="scanner_auto_focus" style="user-select: none;">تركيز تلقائي لحقل البحث</label>
                                        <input class="form-check-input ms-0 cursor-pointer" type="checkbox" role="switch" name="scanner_auto_focus" id="scanner_auto_focus" value="1" {{ old('scanner_auto_focus', $setting->scanner_auto_focus) ? 'checked' : '' }} style="width: 2.5em; height: 1.25em;">
                                    </div>
                                    <div class="form-text text-muted small mt-2">إبقاء التركيز (Focus) على حقل إدخال الباركود لالتقاط البيانات باستمرار.</div>
                                </div>
                            </div>

                            <hr class="my-4" style="border-color: var(--border-color);">

                            <div class="d-flex justify-content-end">
                                <button type="submit" class="btn btn-primary rounded-pill px-5 py-2 border-0 shadow-sm" style="background-color: var(--primary-color);">
                                    <i class="fa-solid fa-floppy-disk me-1"></i> حفظ إعدادات الأجهزة
                                </button>
                            </div>
                        </form>
                    </div>
                </div>
            </div>

        </div>
    </div>
</div>

<!-- ========================================================================= -->
<!-- Modals Section -->
<!-- ========================================================================= -->

<!-- Add Currency Modal -->
<div class="modal fade" id="addCurrencyModal" tabindex="-1" aria-labelledby="addCurrencyModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered modal-lg">
        <div class="modal-content border-0 shadow-lg rounded-4" style="background-color: var(--card-bg); border: 1px solid var(--border-color) !important;">
            <div class="modal-header border-bottom border-light-subtle p-4">
                <h5 class="modal-title fw-bold text-main" id="addCurrencyModalLabel"><i class="fa-solid fa-coins me-2 text-primary"></i> إضافة عملة جديدة للنظام</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <form action="{{ route('admin.currencies.store') }}" method="POST">
                @csrf
                <div class="modal-body p-4">
                    <div class="row g-3">
                        <!-- Name -->
                        <div class="col-12 col-md-6">
                            <label for="name" class="form-label fw-bold text-main">اسم العملة <span class="text-danger">*</span></label>
                            <input type="text" name="name" id="name" class="form-control" placeholder="مثال: دولار أمريكي" required style="border: 1px solid var(--border-color); color: var(--text-main); background-color: var(--bg-light);">
                        </div>

                        <!-- Code -->
                        <div class="col-12 col-md-6">
                            <label for="code" class="form-label fw-bold text-main">كود العملة (ISO) <span class="text-danger">*</span></label>
                            <input type="text" name="code" id="code" class="form-control" placeholder="مثال: USD" required style="border: 1px solid var(--border-color); color: var(--text-main); background-color: var(--bg-light);">
                            <div class="form-text text-muted small">كود من 3 أحرف طبقاً للمعيار الدولي.</div>
                        </div>

                        <!-- Symbol -->
                        <div class="col-12 col-md-6">
                            <label for="symbol" class="form-label fw-bold text-main">رمز العملة (Symbol)</label>
                            <input type="text" name="symbol" id="symbol" class="form-control" placeholder="مثال: $ أو ر.س" style="border: 1px solid var(--border-color); color: var(--text-main); background-color: var(--bg-light);">
                        </div>

                        <!-- Exchange Rate -->
                        <div class="col-12 col-md-6">
                            <label for="exchange_rate" class="form-label fw-bold text-main">سعر الصرف (مقابل العملة الأساسية) <span class="text-danger">*</span></label>
                            <input type="number" step="0.0001" name="exchange_rate" id="exchange_rate" class="form-control" value="1.0000" placeholder="مثال: 3.7500" required style="border: 1px solid var(--border-color); color: var(--text-main); background-color: var(--bg-light);">
                            <div class="form-text text-muted small">قيمة وحدة من هذه العملة بالعملة الأساسية (مثال: 1 دولار = 3.75 ريال).</div>
                        </div>

                        <!-- Switches -->
                        <div class="col-12 col-md-6 mt-4">
                            <div class="form-check form-switch d-flex align-items-center gap-3 ps-0">
                                <label class="form-check-label fw-bold text-main cursor-pointer" for="is_active" style="user-select: none;">حالة العملة (نشط)</label>
                                <input class="form-check-input ms-0 cursor-pointer" type="checkbox" role="switch" name="is_active" id="is_active" value="1" checked style="width: 2.5em; height: 1.25em;">
                            </div>
                        </div>

                        <div class="col-12 col-md-6 mt-4">
                            <div class="form-check form-switch d-flex align-items-center gap-3 ps-0">
                                <label class="form-check-label fw-bold text-main cursor-pointer" for="is_default" style="user-select: none;">العملة الافتراضية للنظام</label>
                                <input class="form-check-input ms-0 cursor-pointer" type="checkbox" role="switch" name="is_default" id="is_default" value="1" style="width: 2.5em; height: 1.25em;">
                            </div>
                        </div>
                    </div>
                </div>
                <div class="modal-footer border-top border-light-subtle p-3">
                    <button type="button" class="btn btn-outline-secondary rounded-pill px-4 py-2" data-bs-dismiss="modal">إلغاء</button>
                    <button type="submit" class="btn btn-primary rounded-pill px-4 py-2 border-0" style="background-color: var(--primary-color);">
                        <i class="fa-solid fa-floppy-disk me-1"></i> حفظ العملة
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>

<!-- Edit Currency Modal -->
<div class="modal fade" id="editCurrencyModal" tabindex="-1" aria-labelledby="editCurrencyModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered modal-lg">
        <div class="modal-content border-0 shadow-lg rounded-4" style="background-color: var(--card-bg); border: 1px solid var(--border-color) !important;">
            <div class="modal-header border-bottom border-light-subtle p-4">
                <h5 class="modal-title fw-bold text-main" id="editCurrencyModalLabel"><i class="fa-solid fa-pen-to-square me-2 text-primary"></i> تعديل بيانات العملة</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <form action="" method="POST" id="editCurrencyForm">
                @csrf
                @method('PUT')
                <div class="modal-body p-4">
                    <div class="row g-3">
                        <!-- Name -->
                        <div class="col-12 col-md-6">
                            <label for="edit_name" class="form-label fw-bold text-main">اسم العملة <span class="text-danger">*</span></label>
                            <input type="text" name="name" id="edit_name" class="form-control" required style="border: 1px solid var(--border-color); color: var(--text-main); background-color: var(--bg-light);">
                        </div>

                        <!-- Code -->
                        <div class="col-12 col-md-6">
                            <label for="edit_code" class="form-label fw-bold text-main">كود العملة (ISO) <span class="text-danger">*</span></label>
                            <input type="text" name="code" id="edit_code" class="form-control" required style="border: 1px solid var(--border-color); color: var(--text-main); background-color: var(--bg-light);">
                        </div>

                        <!-- Symbol -->
                        <div class="col-12 col-md-6">
                            <label for="edit_symbol" class="form-label fw-bold text-main">رمز العملة (Symbol)</label>
                            <input type="text" name="symbol" id="edit_symbol" class="form-control" style="border: 1px solid var(--border-color); color: var(--text-main); background-color: var(--bg-light);">
                        </div>

                        <!-- Exchange Rate -->
                        <div class="col-12 col-md-6">
                            <label for="edit_exchange_rate" class="form-label fw-bold text-main">سعر الصرف (مقابل العملة الأساسية) <span class="text-danger">*</span></label>
                            <input type="number" step="0.0001" name="exchange_rate" id="edit_exchange_rate" class="form-control" required style="border: 1px solid var(--border-color); color: var(--text-main); background-color: var(--bg-light);">
                        </div>

                        <!-- Switches -->
                        <div class="col-12 col-md-6 mt-4">
                            <div class="form-check form-switch d-flex align-items-center gap-3 ps-0">
                                <label class="form-check-label fw-bold text-main cursor-pointer" for="edit_is_active" style="user-select: none;">حالة العملة (نشط)</label>
                                <input class="form-check-input ms-0 cursor-pointer" type="checkbox" role="switch" name="is_active" id="edit_is_active" value="1" style="width: 2.5em; height: 1.25em;">
                            </div>
                        </div>

                        <div class="col-12 col-md-6 mt-4">
                            <div class="form-check form-switch d-flex align-items-center gap-3 ps-0">
                                <label class="form-check-label fw-bold text-main cursor-pointer" for="edit_is_default" style="user-select: none;">العملة الافتراضية للنظام</label>
                                <input class="form-check-input ms-0 cursor-pointer" type="checkbox" role="switch" name="is_default" id="edit_is_default" value="1" style="width: 2.5em; height: 1.25em;">
                            </div>
                        </div>
                    </div>
                </div>
                <div class="modal-footer border-top border-light-subtle p-3">
                    <button type="button" class="btn btn-outline-secondary rounded-pill px-4 py-2" data-bs-dismiss="modal">إلغاء</button>
                    <button type="submit" class="btn btn-primary rounded-pill px-4 py-2 border-0" style="background-color: var(--primary-color);">
                        <i class="fa-solid fa-floppy-disk me-1"></i> حفظ التغييرات
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>

@endsection

@section('styles')
<style>
    /* Premium Tab Navigation Styling */
    #settingsTabs::-webkit-scrollbar {
        display: none; /* Hide scrollbar for Chrome, Safari and Opera */
    }

    #settingsTabs {
        scrollbar-width: none; /* Hide scrollbar for Firefox */
        -ms-overflow-style: none; /* Hide scrollbar for IE/Edge */
    }

    #settingsTabs .nav-link {
        color: var(--text-muted);
        background-color: transparent;
        transition: all 0.3s cubic-bezier(0.4, 0, 0.2, 1);
        border-radius: 10px !important;
        text-align: center;
        white-space: nowrap;
        font-size: 0.85rem;
    }

    @media (min-width: 768px) {
        #settingsTabs .nav-link {
            font-size: 1rem;
        }
    }

    #settingsTabs .nav-link:hover {
        background-color: rgba(79, 70, 229, 0.06);
        color: var(--primary-color);
    }

    #settingsTabs .nav-link:hover .text-muted-icon {
        color: var(--primary-color) !important;
    }

    #settingsTabs .nav-link.active {
        background: linear-gradient(135deg, var(--primary-color) 0%, var(--primary-hover) 100%) !important;
        color: #ffffff !important;
        box-shadow: 0 4px 15px rgba(79, 70, 229, 0.25) !important;
    }

    #settingsTabs .nav-link.active .text-muted-icon {
        color: #ffffff !important;
    }

    .text-muted-icon {
        color: var(--text-muted);
        transition: color 0.3s ease;
    }

    /* Input focus styling */
    .form-control:focus, .form-select:focus {
        border-color: var(--primary-color) !important;
        box-shadow: 0 0 0 0.25rem rgba(79, 70, 229, 0.15) !important;
    }

    /* Card Hover inside list */
    .card-currency {
        border-radius: 16px !important;
        background-color: var(--card-bg) !important;
        border: 1px solid var(--border-color) !important;
        transition: all 0.35s cubic-bezier(0.4, 0, 0.2, 1) !important;
        box-shadow: var(--shadow-sm) !important;
        padding-top: 4px;
    }

    .card-currency:hover {
        transform: translateY(-5px);
        box-shadow: var(--shadow-md) !important;
        border-color: var(--primary-color) !important;
    }

    .card-status-bar {
        position: absolute;
        top: 0;
        left: 0;
        right: 0;
        height: 4px;
        background-color: var(--border-color);
        transition: background-color 0.3s;
    }

    /* Icon Container */
    .currency-icon-container {
        width: 48px;
        height: 48px;
        border-radius: 12px;
        background-color: rgba(79, 70, 229, 0.08);
        color: var(--primary-color);
        display: flex;
        align-items: center;
        justify-content: center;
        transition: all 0.3s;
    }

    .card-currency:hover .currency-icon-container {
        background-color: var(--primary-color);
        color: #ffffff;
    }

    /* Badges */
    .currency-code-badge {
        font-size: 0.75rem;
        font-weight: 600;
        padding: 2px 8px;
        border-radius: 6px;
        background-color: var(--bg-light);
        color: var(--text-muted);
        border: 1px solid var(--border-color);
    }

    /* Metric Card */
    .metric-card {
        background-color: var(--bg-light);
        border: 1px solid var(--border-color);
        border-radius: 12px;
        padding: 12px;
        display: flex;
        align-items: center;
        gap: 12px;
    }

    .metric-icon {
        width: 36px;
        height: 36px;
        border-radius: 8px;
        display: flex;
        align-items: center;
        justify-content: center;
        font-size: 1rem;
    }

    .metric-info {
        display: flex;
        flex-direction: column;
    }

    .metric-val {
        font-size: 1rem;
        font-weight: 700;
        color: var(--text-main);
    }

    .metric-lbl {
        font-size: 0.7rem;
        color: var(--text-muted);
    }

    /* Status Pill */
    .status-pill {
        display: inline-flex;
        align-items: center;
        gap: 6px;
        font-size: 0.8rem;
        font-weight: 600;
        padding: 4px 10px;
        border-radius: 30px;
        background-color: rgba(239, 68, 68, 0.08);
        color: #ef4444;
    }

    .status-pill.active {
        background-color: rgba(16, 185, 129, 0.08);
        color: #10b981;
    }

    .pulse-dot {
        width: 8px;
        height: 8px;
        border-radius: 50%;
        background-color: #10b981;
        display: inline-block;
        animation: pulse 1.8s infinite;
    }

    .pulse-dot.inactive {
        background-color: #ef4444;
        animation: none;
    }

    @keyframes pulse {
        0% {
            box-shadow: 0 0 0 0 rgba(16, 185, 129, 0.4);
        }
        70% {
            box-shadow: 0 0 0 6px rgba(16, 185, 129, 0);
        }
        100% {
            box-shadow: 0 0 0 0 rgba(16, 185, 129, 0);
        }
    }

    /* Action Trigger Button */
    .btn-action-trigger {
        width: 32px;
        height: 32px;
        border-radius: 50%;
        border: none;
        background: transparent;
        transition: background-color 0.2s;
    }

    .btn-action-trigger:hover {
        background-color: var(--bg-light);
    }
</style>
@endsection

@section('scripts')
<script>
    function previewFile() {
        const preview = document.getElementById('logo-preview');
        const icon = document.getElementById('logo-icon-preview');
        const file = document.querySelector('input[name=logo]').files[0];
        const reader = new FileReader();

        reader.addEventListener("load", function() {
            if (preview) {
                preview.src = reader.result;
            } else {
                const container = document.querySelector('.logo-preview-container');
                container.innerHTML = `<img src="${reader.result}" class="w-100 h-100 object-fit-contain" id="logo-preview">`;
            }
        }, false);

        if (file) {
            reader.readAsDataURL(file);
        }
    }

    $(document).ready(function() {
        // Printer network fields conditional toggle
        function togglePrinterFields() {
            const printerType = $('#printer_type').val();
            if (printerType === 'network') {
                $('.network-printer-field').show();
            } else {
                $('.network-printer-field').hide();
            }
        }
        $(document).on('change', '#printer_type', togglePrinterFields);
        togglePrinterFields();

        // Activate correct tab from backend state or URL
        const activeTabParam = "{{ $activeTab }}";
        if (activeTabParam) {
            const triggerEl = document.querySelector(`#settingsTabs button[data-bs-target="#${activeTabParam}"]`);
            if (triggerEl) {
                bootstrap.Tab.getOrCreateInstance(triggerEl).show();
            }
        }

        // On tab switch, update URL parameter and hidden inputs
        $('#settingsTabs button').on('shown.bs.tab', function(e) {
            const targetId = $(e.target).data('bs-target').replace('#', '');
            const url = new URL(window.location.href);
            url.searchParams.set('tab', targetId);
            history.pushState(null, '', url.toString());
            
            // Set the active tab in all form hidden fields
            $('input[name="active_tab"]').val(targetId);
        });

        // Handle Add Currency default switch dynamics
        const isDefaultSwitch = $('#is_default');
        const isActiveSwitch = $('#is_active');
        const exchangeRateInput = $('#exchange_rate');

        isDefaultSwitch.on('change', function() {
            if (this.checked) {
                isActiveSwitch.prop('checked', true).prop('disabled', true);
                exchangeRateInput.val('1.0000').prop('readonly', true);
            } else {
                isActiveSwitch.prop('disabled', false);
                exchangeRateInput.prop('readonly', false);
            }
        });

        // Handle Edit Currency Modal values population
        $(document).on('click', '.btn-edit-currency', function() {
            const id = $(this).data('id');
            const name = $(this).data('name');
            const code = $(this).data('code');
            const symbol = $(this).data('symbol');
            const rate = $(this).data('rate');
            const isDefault = $(this).data('is-default') == '1';
            const isActive = $(this).data('is-active') == '1';

            const form = $('#editCurrencyForm');
            form.attr('action', `/admin/currencies/${id}`);

            form.find('#edit_name').val(name);
            form.find('#edit_code').val(code);
            form.find('#edit_symbol').val(symbol);
            form.find('#edit_exchange_rate').val(rate);

            const editIsDefault = form.find('#edit_is_default');
            const editIsActive = form.find('#edit_is_active');
            const editRateInput = form.find('#edit_exchange_rate');

            // Default currency logic for edit
            if (isDefault) {
                editIsDefault.prop('checked', true).prop('disabled', true);
                editIsActive.prop('checked', true).prop('disabled', true);
                editRateInput.val('1.0000').prop('readonly', true);
            } else {
                editIsDefault.prop('checked', false).prop('disabled', false);
                editIsActive.prop('checked', isActive).prop('disabled', false);
                editRateInput.prop('readonly', false);
            }

            // Bind switch changes on edit form
            editIsDefault.off('change').on('change', function() {
                if (this.checked) {
                    editIsActive.prop('checked', true).prop('disabled', true);
                    editRateInput.val('1.0000').prop('readonly', true);
                } else {
                    editIsActive.prop('disabled', false);
                    editRateInput.prop('readonly', false);
                }
            });

            $('#editCurrencyModal').modal('show');
        });

        // Currencies list delete confirmation
        $(document).on('submit', '.delete-form', function(e) {
            e.preventDefault();
            const form = this;
            const currencyName = $(this).find('.btn-delete-currency').data('currency-name');

            if (confirm(`هل أنت متأكد من رغبتك في حذف العملة "${currencyName}"؟ لا يمكن التراجع عن هذه العملية.`)) {
                form.submit();
            }
        });

        // AJAX search and pagination for currencies list
        let debounceTimer;
        const searchInput = $('input[name="currency_search"]');
        const container = $('#currencies-list-container');

        function fetchCurrencies(url, searchVal) {
            container.addClass('opacity-50');
            $('.search-icon').addClass('d-none');
            $('.search-spinner').removeClass('d-none');

            let fetchUrl = new URL(url);
            if (searchVal !== undefined) {
                fetchUrl.searchParams.set('search', searchVal);
                fetchUrl.searchParams.delete('currency_page'); // reset pagination on search
            }

            $.ajax({
                url: fetchUrl.toString(),
                type: 'GET',
                headers: {
                    'X-Requested-With': 'XMLHttpRequest'
                },
                success: function(response) {
                    container.html(response);
                    // update URL without page refresh
                    const currentUrl = new URL(window.location.href);
                    if (searchVal) {
                        currentUrl.searchParams.set('search', searchVal);
                    } else {
                        currentUrl.searchParams.delete('search');
                    }
                    if (fetchUrl.searchParams.has('currency_page')) {
                        currentUrl.searchParams.set('currency_page', fetchUrl.searchParams.get('currency_page'));
                    } else {
                        currentUrl.searchParams.delete('currency_page');
                    }
                    history.pushState(null, '', currentUrl.toString());
                },
                error: function(xhr) {
                    console.error('Error fetching currencies:', xhr);
                },
                complete: function() {
                    container.removeClass('opacity-50');
                    $('.search-spinner').addClass('d-none');
                    $('.search-icon').removeClass('d-none');
                }
            });
        }

        searchInput.on('input', function() {
            clearTimeout(debounceTimer);
            const query = $(this).val();

            debounceTimer = setTimeout(function() {
                // Fetch currencies from the currencies controller index but display in settings
                fetchCurrencies('/admin/currencies', query);
            }, 300);
        });

        // Intercept pagination inside container
        $(document).on('click', '#currencies-list-container .pagination a', function(e) {
            e.preventDefault();
            const pageUrl = $(this).attr('href');
            if (pageUrl) {
                // Replace page query param to match Laravel's default pagination
                let parsedUrl = new URL(pageUrl);
                let page = parsedUrl.searchParams.get('page');
                if (page) {
                    parsedUrl.searchParams.set('currency_page', page);
                    parsedUrl.searchParams.delete('page');
                }
                fetchCurrencies(parsedUrl.toString());
            }
        });
    });
</script>
@endsection
@extends('layouts.admin.app')

@section('title', 'تفاصيل الفرع | نظام كاشير الذكي')

@section('content')
<div class="row">
    <div class="col-12">

        <!-- Page Header -->
        <div class="page-header d-flex flex-column flex-sm-row justify-content-between align-items-start align-items-sm-center gap-3 mt-2 mb-4">
            <div>
                <h1>تفاصيل الفرع</h1>
                <p class="text-muted">عرض البيانات العامة للفرع ومتابعة المستودعات والصرافين التابعين له.</p>
            </div>
            <div class="d-flex flex-wrap align-items-center gap-2">
                <!-- Back -->
                <a href="{{ route('admin.branches.index') }}" class="btn btn-outline-secondary rounded-pill px-3 py-2" title="العودة للقائمة">
                    <i class="fa-solid fa-arrow-right"></i> <span class="d-none d-sm-inline ms-1">العودة للقائمة</span>
                </a>
                <!-- Edit -->
                <a href="{{ route('admin.branches.edit', $branch) }}" class="btn btn-outline-primary rounded-pill px-3 py-2 border-0" style="background-color: rgba(79, 70, 229, 0.08); color: var(--primary-color);" title="تعديل البيانات">
                    <i class="fa-solid fa-pen-to-square"></i> <span class="d-none d-sm-inline ms-1">تعديل البيانات</span>
                </a>
                <!-- Delete -->
                <form action="{{ route('admin.branches.destroy', $branch) }}" method="POST" class="d-inline delete-form">
                    @csrf
                    @method('DELETE')
                    <button type="submit" class="btn btn-outline-danger rounded-pill px-3 py-2 border-0 btn-delete-branch" style="background-color: rgba(239, 68, 68, 0.08); color: #ef4444;" data-branch-name="{{ $branch->name }}" title="حذف الفرع">
                        <i class="fa-solid fa-trash-can"></i> <span class="d-none d-sm-inline ms-1">حذف الفرع</span>
                    </button>
                </form>
            </div>
        </div>

        <!-- Summary Stats Cards -->
        <div class="row g-4 mb-4">
            <!-- Warehouses Stat -->
            <div class="col-12 col-sm-6 col-lg-3">
                <div class="card border-0 shadow-sm">
                    <div class="card-body p-4 d-flex align-items-center justify-content-between">
                        <div>
                            <h6 class="text-muted mb-1 small">المستودعات</h6>
                            <h3 class="fw-bold mb-0 text-main">{{ $branch->warehouses_count }}</h3>
                        </div>
                        <div class="rounded-circle d-flex align-items-center justify-content-center" style="width: 48px; height: 48px; background-color: rgba(14, 165, 233, 0.1); color: var(--secondary-color);">
                            <i class="fa-solid fa-warehouse fs-4"></i>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Cashiers Stat -->
            <div class="col-12 col-sm-6 col-lg-3">
                <div class="card border-0 shadow-sm">
                    <div class="card-body p-4 d-flex align-items-center justify-content-between">
                        <div>
                            <h6 class="text-muted mb-1 small">الصرافين</h6>
                            <h3 class="fw-bold mb-0 text-main">{{ $branch->cashiers_count }}</h3>
                        </div>
                        <div class="rounded-circle d-flex align-items-center justify-content-center" style="width: 48px; height: 48px; background-color: rgba(16, 185, 129, 0.1); color: #10b981;">
                            <i class="fa-solid fa-user-tie fs-4"></i>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Users Stat -->
            <div class="col-12 col-sm-6 col-lg-3">
                <div class="card border-0 shadow-sm">
                    <div class="card-body p-4 d-flex align-items-center justify-content-between">
                        <div>
                            <h6 class="text-muted mb-1 small">المستخدمين/المدراء</h6>
                            <h3 class="fw-bold mb-0 text-main">{{ $branch->users_count }}</h3>
                        </div>
                        <div class="rounded-circle d-flex align-items-center justify-content-center" style="width: 48px; height: 48px; background-color: rgba(79, 70, 229, 0.1); color: var(--primary-color);">
                            <i class="fa-solid fa-users fs-4"></i>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Sales Stat -->
            <div class="col-12 col-sm-6 col-lg-3">
                <div class="card border-0 shadow-sm">
                    <div class="card-body p-4 d-flex align-items-center justify-content-between">
                        <div>
                            <h6 class="text-muted mb-1 small">عمليات البيع</h6>
                            <h3 class="fw-bold mb-0 text-main">{{ $branch->sales_count }}</h3>
                        </div>
                        <div class="rounded-circle d-flex align-items-center justify-content-center" style="width: 48px; height: 48px; background-color: rgba(245, 158, 11, 0.1); color: #f59e0b;">
                            <i class="fa-solid fa-receipt fs-4"></i>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <div class="row g-4">
            <!-- Details Card (Right Side) -->
            <div class="col-12 col-lg-4">
                <div class="card border-0 shadow-sm h-100">
                    <div class="card-header bg-transparent border-0 pt-4 px-4 pb-0 d-flex justify-content-between align-items-center">
                        <h5 class="fw-bold mb-0 text-main">البطاقة التعريفية للفرع</h5>
                        <form action="{{ route('admin.branches.toggle-status', $branch) }}" method="POST" class="d-inline">
                            @csrf
                            @method('PATCH')
                            <button type="submit" class="btn btn-sm border-0 bg-transparent p-0" title="اضغط لتغيير الحالة">
                                @if($branch->status)
                                <span class="badge px-3 py-2 rounded-pill" style="background-color: rgba(16, 185, 129, 0.1); color: #10b981; border: 1px solid rgba(16, 185, 129, 0.2);">
                                    <i class="fa-solid fa-circle-check me-1"></i> نشط
                                </span>
                                @else
                                <span class="badge px-3 py-2 rounded-pill" style="background-color: rgba(239, 68, 68, 0.1); color: #ef4444; border: 1px solid rgba(239, 68, 68, 0.2);">
                                    <i class="fa-solid fa-circle-xmark me-1"></i> غير نشط
                                </span>
                                @endif
                            </button>
                        </form>
                    </div>
                    <div class="card-body p-4">
                        <div class="d-flex flex-column gap-3">
                            <div>
                                <span class="text-muted small">اسم الفرع</span>
                                <div class="fw-bold fs-5 text-main">{{ $branch->name }}</div>
                            </div>
                            <div>
                                <span class="text-muted small">كود الفرع</span>
                                <div>
                                    <span class="badge bg-secondary-subtle text-secondary font-monospace px-2 py-1 rounded border border-secondary-subtle">
                                        {{ $branch->code ?? 'بدون كود' }}
                                    </span>
                                </div>
                            </div>
                            <div>
                                <span class="text-muted small">رقم الهاتف</span>
                                <div class="text-main fw-medium">
                                    @if($branch->phone)
                                    <a href="tel:{{ $branch->phone }}" class="text-decoration-none text-main"><i class="fa-solid fa-phone text-muted me-1 small"></i> {{ $branch->phone }}</a>
                                    @else
                                    <span class="text-muted opacity-50">-</span>
                                    @endif
                                </div>
                            </div>
                            <div>
                                <span class="text-muted small">العنوان بالتفصيل</span>
                                <div class="text-main">
                                    @if($branch->address)
                                    <i class="fa-solid fa-location-dot text-muted me-1 small"></i> {{ $branch->address }}
                                    @else
                                    <span class="text-muted opacity-50">-</span>
                                    @endif
                                </div>
                            </div>
                            <hr class="my-2 opacity-25">
                            <div>
                                <span class="text-muted small">تاريخ الإضافة</span>
                                <div class="text-muted small">{{ $branch->created_at->format('Y-m-d H:i') }}</div>
                            </div>
                            <div>
                                <span class="text-muted small">آخر تحديث</span>
                                <div class="text-muted small">{{ $branch->updated_at->format('Y-m-d H:i') }}</div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Relationships lists (Left Side) -->
            <div class="col-12 col-lg-8">
                <div class="d-flex flex-column gap-4">

                    <!-- Warehouses Section -->
                    <div class="card border-0 shadow-sm">
                        <div class="card-header bg-transparent border-0 pt-4 px-4 pb-0 d-flex justify-content-between align-items-center">
                            <h5 class="fw-bold mb-0 text-main">المستودعات التابعة للفرع</h5>
                            <span class="badge bg-secondary-subtle text-secondary px-2 py-1 rounded border border-secondary-subtle">
                                إجمالي: {{ $branch->warehouses_count }}
                            </span>
                        </div>
                        <div class="card-body px-0 py-3">
                            <div class="table-responsive">
                                <table class="table table-hover align-middle mb-0" style="color: var(--text-main);">
                                    <thead class="table-light" style="background-color: rgba(0,0,0,0.01); color: var(--text-muted); border-bottom: 1px solid var(--border-color);">
                                        <tr>
                                            <th class="px-4 py-2 text-start">الكود</th>
                                            <th class="py-2 text-start">اسم المستودع</th>
                                            <th class="py-2 text-start">العنوان</th>
                                            <th class="px-4 py-2 text-center">الحالة</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        @forelse($warehouses as $wh)
                                        <tr style="border-bottom: 1px solid var(--border-color);">
                                            <td class="px-4 py-2">
                                                <span class="badge bg-secondary-subtle text-secondary px-2 py-1 rounded border border-secondary-subtle font-monospace">
                                                    {{ $wh->code }}
                                                </span>
                                            </td>
                                            <td class="py-2 fw-semibold">{{ $wh->name }}</td>
                                            <td class="py-2 small text-muted">{{ $wh->address ?? '-' }}</td>
                                            <td class="px-4 py-2 text-center">
                                                @if($wh->status)
                                                <span class="badge bg-success-subtle text-success border border-success-subtle px-2 py-1 rounded-pill small">نشط</span>
                                                @else
                                                <span class="badge bg-danger-subtle text-danger border border-danger-subtle px-2 py-1 rounded-pill small">غير نشط</span>
                                                @endif
                                            </td>
                                        </tr>
                                        @empty
                                        <tr>
                                            <td colspan="4" class="text-center py-4 text-muted small">
                                                لا توجد مستودعات مرتبطة بهذا الفرع حالياً.
                                            </td>
                                        </tr>
                                        @endforelse
                                    </tbody>
                                </table>
                            </div>
                        </div>
                    </div>

                    <!-- Cashiers Section -->
                    <div class="card border-0 shadow-sm">
                        <div class="card-header bg-transparent border-0 pt-4 px-4 pb-0 d-flex justify-content-between align-items-center">
                            <h5 class="fw-bold mb-0 text-main">الصرافين المعينين</h5>
                            <span class="badge bg-secondary-subtle text-secondary px-2 py-1 rounded border border-secondary-subtle">
                                إجمالي: {{ $branch->cashiers_count }}
                            </span>
                        </div>
                        <div class="card-body px-0 py-3">
                            <div class="table-responsive">
                                <table class="table table-hover align-middle mb-0" style="color: var(--text-main);">
                                    <thead class="table-light" style="background-color: rgba(0,0,0,0.01); color: var(--text-muted); border-bottom: 1px solid var(--border-color);">
                                        <tr>
                                            <th class="px-4 py-2 text-start">الاسم</th>
                                            <th class="py-2 text-start">البريد الإلكتروني</th>
                                            <th class="py-2 text-start">الهاتف</th>
                                            <th class="px-4 py-2 text-center">الحالة</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        @forelse($cashiers as $c)
                                        <tr style="border-bottom: 1px solid var(--border-color);">
                                            <td class="px-4 py-2 fw-semibold">{{ $c->name }}</td>
                                            <td class="py-2 small">{{ $c->email }}</td>
                                            <td class="py-2 small">{{ $c->phone ?? '-' }}</td>
                                            <td class="px-4 py-2 text-center">
                                                @if($c->status)
                                                <span class="badge bg-success-subtle text-success border border-success-subtle px-2 py-1 rounded-pill small">نشط</span>
                                                @else
                                                <span class="badge bg-danger-subtle text-danger border border-danger-subtle px-2 py-1 rounded-pill small">غير نشط</span>
                                                @endif
                                            </td>
                                        </tr>
                                        @empty
                                        <tr>
                                            <td colspan="4" class="text-center py-4 text-muted small">
                                                لا يوجد صرافون معينون لهذا الفرع حالياً.
                                            </td>
                                        </tr>
                                        @endforelse
                                    </tbody>
                                </table>
                            </div>
                        </div>
                    </div>

                </div>
            </div>
        </div>
    </div>
</div>
@endsection

@section('scripts')
<script>
    $(document).ready(function() {
        // Confirmation alert before delete
        $('.delete-form').submit(function(e) {
            e.preventDefault();
            const form = this;
            const branchName = $(this).find('.btn-delete-branch').data('branch-name');

            if (confirm(`هل أنت متأكد من رغبتك في حذف فرع "${branchName}"؟ لا يمكن التراجع عن هذه العملية.`)) {
                form.submit();
            }
        });
    });
</script>
@endsection
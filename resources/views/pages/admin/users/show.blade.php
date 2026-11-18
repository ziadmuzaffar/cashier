@extends('layouts.admin.app')

@section('title', 'تفاصيل المستخدم | نظام كاشير الذكي')

@section('content')
<div class="row">
    <div class="col-12">

        <!-- Page Header -->
        <div class="page-header d-flex flex-column flex-sm-row justify-content-between align-items-start align-items-sm-center gap-3 mt-2 mb-4">
            <div>
                <h1>تفاصيل المستخدم</h1>
                <p class="text-muted">عرض البيانات الشخصية للمستخدم ومتابعة العمليات والمبيعات المنجزة بواسطته.</p>
            </div>
            <div class="d-flex flex-wrap align-items-center gap-2">
                <!-- Back -->
                <a href="{{ route('admin.users.index') }}" class="btn btn-outline-secondary rounded-pill px-3 py-2" title="العودة للقائمة">
                    <i class="fa-solid fa-arrow-right"></i> <span class="d-none d-sm-inline ms-1">العودة للقائمة</span>
                </a>
                <!-- Edit -->
                <a href="{{ route('admin.users.edit', $user) }}" class="btn btn-outline-primary rounded-pill px-3 py-2 border-0" style="background-color: rgba(79, 70, 229, 0.08); color: var(--primary-color);" title="تعديل البيانات">
                    <i class="fa-solid fa-pen-to-square"></i> <span class="d-none d-sm-inline ms-1">تعديل البيانات</span>
                </a>
                <!-- Delete (only if not self) -->
                @if($user->id !== auth()->id())
                <form action="{{ route('admin.users.destroy', $user) }}" method="POST" class="d-inline delete-form">
                    @csrf
                    @method('DELETE')
                    <button type="submit" class="btn btn-outline-danger rounded-pill px-3 py-2 border-0 btn-delete-user" style="background-color: rgba(239, 68, 68, 0.08); color: #ef4444;" data-user-name="{{ $user->name }}" title="حذف المستخدم">
                        <i class="fa-solid fa-trash-can"></i> <span class="d-none d-sm-inline ms-1">حذف المستخدم</span>
                    </button>
                </form>
                @endif
            </div>
        </div>

        <!-- Summary Stats Cards -->
        <div class="row g-4 mb-4">
            <!-- Sales Stat -->
            <div class="col-12 col-md-6">
                <div class="card border-0 shadow-sm">
                    <div class="card-body p-4 d-flex align-items-center justify-content-between">
                        <div>
                            <h6 class="text-muted mb-1 small">إجمالي فواتير البيع</h6>
                            <h3 class="fw-bold mb-0 text-main">{{ $user->sales_count }}</h3>
                        </div>
                        <div class="rounded-circle d-flex align-items-center justify-content-center" style="width: 48px; height: 48px; background-color: rgba(79, 70, 229, 0.1); color: var(--primary-color);">
                            <i class="fa-solid fa-file-invoice-dollar fs-4"></i>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Branch Stat -->
            <div class="col-12 col-md-6">
                <div class="card border-0 shadow-sm">
                    <div class="card-body p-4 d-flex align-items-center justify-content-between">
                        <div>
                            <h6 class="text-muted mb-1 small">الفرع المرتبط</h6>
                            <h4 class="fw-bold mb-0 text-main">
                                {{ $user->branch ? $user->branch->name : 'مدير عام بالنظام' }}
                            </h4>
                        </div>
                        <div class="rounded-circle d-flex align-items-center justify-content-center" style="width: 48px; height: 48px; background-color: rgba(14, 165, 233, 0.1); color: var(--secondary-color);">
                            <i class="fa-solid fa-store fs-4"></i>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <div class="row g-4">
            <!-- Details Card (Right Side) -->
            <div class="col-12 col-lg-4">
                <div class="card border-0 shadow-sm h-100">
                    <div class="card-header bg-transparent border-0 pt-4 px-4 pb-0">
                        <h5 class="fw-bold mb-0 text-main">البطاقة التعريفية للمستخدم</h5>
                    </div>
                    <div class="card-body p-4">
                        <div class="d-flex flex-column gap-3">
                            <div>
                                <span class="text-muted small">الاسم الكامل</span>
                                <div class="fw-bold fs-5 text-main">{{ $user->name }}</div>
                            </div>
                            <div>
                                <span class="text-muted small">البريد الإلكتروني</span>
                                <div class="text-main fw-medium">
                                    <a href="mailto:{{ $user->email }}" class="text-decoration-none text-main"><i class="fa-regular fa-envelope text-muted me-1 small"></i> {{ $user->email }}</a>
                                </div>
                            </div>
                            <div>
                                <span class="text-muted small">رقم الهاتف</span>
                                <div class="text-main fw-medium">
                                    @if($user->phone)
                                    <a href="tel:{{ $user->phone }}" class="text-decoration-none text-main"><i class="fa-solid fa-phone text-muted me-1 small"></i> {{ $user->phone }}</a>
                                    @else
                                    <span class="text-muted opacity-50">-</span>
                                    @endif
                                </div>
                            </div>
                            <div>
                                <span class="text-muted small">الفرع</span>
                                <div>
                                    @if($user->branch)
                                    <span class="badge bg-indigo-subtle text-indigo rounded-pill px-3 py-2" style="background-color: rgba(79, 70, 229, 0.1); color: var(--primary-color);">
                                        {{ $user->branch->name }}
                                    </span>
                                    @else
                                    <span class="badge bg-secondary-subtle text-secondary rounded-pill px-3 py-2" style="background-color: rgba(100, 116, 139, 0.1); color: var(--gray);">
                                        مدير عام (جميع الفروع)
                                    </span>
                                    @endif
                                </div>
                            </div>
                            <hr class="my-2 opacity-25">
                            <div>
                                <span class="text-muted small">تاريخ التسجيل</span>
                                <div class="text-muted small">{{ $user->created_at->format('Y-m-d H:i') }}</div>
                            </div>
                            <div>
                                <span class="text-muted small">آخر تحديث للحساب</span>
                                <div class="text-muted small">{{ $user->updated_at->format('Y-m-d H:i') }}</div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Recent Sales Processed (Left Side) -->
            <div class="col-12 col-lg-8">
                <div class="card border-0 shadow-sm h-100">
                    <div class="card-header bg-transparent border-0 pt-4 px-4 pb-0 d-flex justify-content-between align-items-center">
                        <h5 class="fw-bold mb-0 text-main">آخر عمليات البيع المنجزة</h5>
                        <span class="badge bg-secondary-subtle text-secondary px-2 py-1 rounded border border-secondary-subtle">
                            المعروض: {{ count($sales) }}
                        </span>
                    </div>
                    <div class="card-body px-0 py-3">
                        <div class="table-responsive">
                            <table class="table align-middle mb-0" style="color: var(--text-main);">
                                <thead class="table-light">
                                    <tr style="font-size: 0.85rem; color: var(--text-muted);">
                                        <th class="ps-4">رقم الفاتورة</th>
                                        <th>العميل</th>
                                        <th>طريقة الدفع</th>
                                        <th>الإجمالي</th>
                                        <th>التاريخ</th>
                                        <th class="pe-4">الحالة</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @forelse($sales as $sale)
                                    <tr style="font-size: 0.9rem;">
                                        <td class="ps-4 font-monospace fw-bold">{{ $sale->invoice_number }}</td>
                                        <td>{{ $sale->customer ? $sale->customer->name : 'عميل سفري' }}</td>
                                        <td>
                                            @if($sale->payment_method === 'cash')
                                                <span class="badge rounded-pill bg-success-subtle text-success px-2 py-1" style="background-color: rgba(16, 185, 129, 0.1); color: #10b981;">نقدي</span>
                                            @elseif($sale->payment_method === 'card')
                                                <span class="badge rounded-pill bg-info-subtle text-info px-2 py-1" style="background-color: rgba(14, 165, 233, 0.1); color: var(--secondary-color);">بطاقة</span>
                                            @else
                                                <span class="badge rounded-pill bg-secondary-subtle text-secondary px-2 py-1" style="background-color: rgba(100, 116, 139, 0.1); color: var(--gray);">{{ $sale->payment_method }}</span>
                                            @endif
                                        </td>
                                        <td class="fw-bold">{{ number_format($sale->total_amount, 2) }} {{ $currency_symbol }}</td>
                                        <td class="text-muted" style="font-size: 0.8rem;">{{ $sale->created_at->format('Y-m-d H:i') }}</td>
                                        <td class="pe-4">
                                            @if($sale->status === 'completed')
                                                <span class="badge rounded-pill bg-success text-white px-2.5 py-1" style="font-size: 0.8rem; background-color: #10b981 !important;">مكتملة</span>
                                            @elseif($sale->status === 'pending')
                                                <span class="badge rounded-pill bg-warning text-dark px-2.5 py-1" style="font-size: 0.8rem; background-color: #f59e0b !important;">معلقة</span>
                                            @else
                                                <span class="badge rounded-pill bg-danger text-white px-2.5 py-1" style="font-size: 0.8rem; background-color: #ef4444 !important;">{{ $sale->status }}</span>
                                            @endif
                                        </td>
                                    </tr>
                                    @empty
                                    <tr>
                                        <td colspan="6" class="text-center py-4 text-muted">
                                            لم يقم هذا المستخدم بإتمام أي فواتير بيع بعد.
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

<script>
    document.addEventListener('DOMContentLoaded', function() {
        // Confirmation alert before delete
        const deleteForms = document.querySelectorAll('.delete-form');
        deleteForms.forEach(form => {
            form.addEventListener('submit', function(e) {
                e.preventDefault();
                const userName = this.querySelector('.btn-delete-user').dataset.userName;
                if (confirm(`هل أنت متأكد من رغبتك في حذف المستخدم "${userName}"؟ لا يمكن التراجع عن هذه العملية.`)) {
                    this.submit();
                }
            });
        });
    });
</script>
@endsection

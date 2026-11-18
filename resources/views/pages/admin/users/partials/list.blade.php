<!-- Cards Grid -->
<div class="row g-4">
    @forelse($users as $user)
    <div class="col-12 col-md-6 col-lg-4">
        <div class="card border-0 shadow-sm h-100 position-relative overflow-hidden card-user transition-all">
            <!-- Card Top Decorator -->
            <div class="card-status-bar" style="background-color: var(--primary-color);"></div>

            <div class="card-body p-4 d-flex flex-column justify-content-between">
                <div>
                    <!-- Header Info -->
                    <div class="d-flex justify-content-between align-items-start mb-3 gap-2">
                        <div class="d-flex align-items-center gap-3">
                            <div class="user-avatar-container">
                                {{ mb_strtoupper(mb_substr($user->name, 0, 2)) }}
                            </div>
                            <div>
                                <h5 class="fw-bold mb-1 text-truncate text-main" style="max-width: 160px;" title="{{ $user->name }}">{{ $user->name }}</h5>
                                <span class="text-muted small text-truncate d-block" style="max-width: 160px;" title="{{ $user->email }}">{{ $user->email }}</span>
                            </div>
                        </div>

                        <!-- Dropdown actions -->
                        <div class="dropdown">
                            <button class="btn btn-action-trigger d-flex align-items-center justify-content-center" type="button" data-bs-toggle="dropdown" aria-expanded="false" title="خيارات المستخدم">
                                <i class="fa-solid fa-ellipsis-vertical text-muted"></i>
                            </button>
                            <ul class="dropdown-menu dropdown-menu-end border-0 shadow-lg p-2 rounded-3" style="min-width: 160px; background-color: var(--card-bg);">
                                <li>
                                    <a class="dropdown-item d-flex align-items-center gap-2 py-2 text-main rounded-2" href="{{ route('admin.users.edit', $user) }}">
                                        <i class="fa-solid fa-pen-to-square text-muted fs-6"></i> <span>تعديل البيانات</span>
                                    </a>
                                </li>
                                @if($user->id !== auth()->id())
                                <li>
                                    <hr class="dropdown-divider my-1 opacity-25">
                                </li>
                                <li>
                                    <form action="{{ route('admin.users.destroy', $user) }}" method="POST" class="delete-form m-0">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="dropdown-item text-danger d-flex align-items-center gap-2 py-2 rounded-2 btn-delete-user w-100 border-0 bg-transparent text-start" data-user-name="{{ $user->name }}">
                                            <i class="fa-solid fa-trash-can fs-6"></i> <span>حذف المستخدم</span>
                                        </button>
                                    </form>
                                </li>
                                @endif
                            </ul>
                        </div>
                    </div>

                    <hr class="my-3 opacity-25">

                    <!-- Stats Metrics Grid -->
                    <div class="row g-2 mb-3">
                        <div class="col-12">
                            <div class="metric-card">
                                <div class="metric-icon" style="background-color: rgba(79, 70, 229, 0.08); color: var(--primary-color);">
                                    <i class="fa-solid fa-file-invoice-dollar"></i>
                                </div>
                                <div class="metric-info">
                                    <span class="metric-val">{{ $user->sales_count }}</span>
                                    <span class="metric-lbl">عمليات البيع المنجزة</span>
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- User Contact/Branch Details -->
                    <div class="d-flex flex-column gap-2 mb-4">
                        <div class="detail-item d-flex align-items-center gap-3 text-muted small">
                            <div class="detail-icon">
                                <i class="fa-solid fa-phone"></i>
                            </div>
                            @if($user->phone)
                            <a href="tel:{{ $user->phone }}" class="text-decoration-none text-main fw-medium text-truncate">{{ $user->phone }}</a>
                            @else
                            <span class="text-muted opacity-50">-</span>
                            @endif
                        </div>
                        <div class="detail-item d-flex align-items-start gap-3 text-muted small">
                            <div class="detail-icon mt-0.5">
                                <i class="fa-solid fa-store"></i>
                            </div>
                            <span class="text-truncate text-main" title="{{ $user->branch ? $user->branch->name : 'غير مرتبط بفرع' }}">
                                @if($user->branch)
                                    <span class="badge bg-indigo-subtle text-indigo rounded-pill px-2 py-1" style="font-size: 0.75rem; background-color: rgba(79, 70, 229, 0.1); color: var(--primary-color);">
                                        {{ $user->branch->name }}
                                    </span>
                                @else
                                    <span class="badge bg-secondary-subtle text-secondary rounded-pill px-2 py-1" style="font-size: 0.75rem; background-color: rgba(100, 116, 139, 0.1); color: var(--gray);">
                                        غير مرتبط بفرع
                                    </span>
                                @endif
                            </span>
                        </div>
                    </div>
                </div>

                <!-- Footer Actions -->
                <div class="d-flex align-items-center justify-content-between pt-2 border-top border-light-subtle">
                    <div>
                        @if($user->id === auth()->id())
                            <span class="badge bg-success-subtle text-success rounded-pill px-2 py-1" style="font-size: 0.75rem; background-color: rgba(16, 185, 129, 0.1); color: #10b981;">
                                حسابك الحالي
                            </span>
                        @endif
                    </div>

                    <!-- Main Link -->
                    <a href="{{ route('admin.users.show', $user) }}" class="btn-manage-link">
                        <span>عرض التفاصيل</span>
                        <i class="fa-solid fa-arrow-left transition-all"></i>
                    </a>
                </div>
            </div>
        </div>
    </div>
    @empty
    <div class="col-12 text-center py-5 text-muted">
        <div class="mb-3">
            <i class="fa-solid fa-user-slash fs-1 text-muted opacity-50"></i>
        </div>
        <span class="fs-5">لم يتم العثور على أي مستخدمين.</span>
    </div>
    @endforelse
</div>

<!-- Pagination -->
@if($users->hasPages())
<div class="d-flex justify-content-center justify-content-sm-between align-items-center flex-column flex-sm-row gap-3 mt-4">
    <div class="text-muted small">
        عرض {{ $users->firstItem() }} إلى {{ $users->lastItem() }} من أصل {{ $users->total() }} مستخدم
    </div>
    <div>
        {{ $users->links() }}
    </div>
</div>
@endif

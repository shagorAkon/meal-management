@extends('layouts.app')

@section('title', 'Dashboard - MessMeal')

@section('content')
<div class="row mb-4 align-items-center">
    <div class="col-md-8">
        <h2 class="fw-bold">Welcome, <span class="text-gradient">{{ $user->name }}</span>!</h2>
        <p class="text-secondary">Here is your quick summary of the mess operations for this month.</p>
    </div>
    <div class="col-md-4 text-md-end">
        <span class="badge-custom badge-{{ $user->role->slug ?? 'member' }} fs-6 shadow-sm">
            <i class="fa-solid fa-shield-halved me-1"></i>
            {{ $user->role->name ?? 'General Member' }}
        </span>
    </div>
</div>

@if($pinnedNotice)
    <!-- Pinned Notice Announcement Banner -->
    <div class="alert alert-primary glass-card border-primary text-light mb-4 p-4 notice-pinned-banner position-relative overflow-hidden fade-in-up">
        <div class="position-absolute top-0 end-0 p-3 opacity-25">
            <i class="fa-solid fa-bullhorn fs-1"></i>
        </div>
        <div class="d-flex gap-3 align-items-start">
            <div class="bg-primary bg-opacity-25 rounded-circle p-2 px-3 text-primary fs-4">
                <i class="fa-solid fa-bullhorn"></i>
            </div>
            <div>
                <span class="badge bg-primary text-uppercase px-2.5 py-1 mb-2">Pinned Notice</span>
                <h5 class="fw-bold text-light mb-1">{{ $pinnedNotice->title }}</h5>
                <p class="mb-0 text-secondary-light small mb-2">
                    Posted by {{ $pinnedNotice->creator->name }} &bull; {{ $pinnedNotice->created_at->diffForHumans() }}
                </p>
                <p class="mb-0 text-light-muted text-wrap-desc">{{ Str::limit($pinnedNotice->content, 200) }}</p>
                <a href="{{ route('notices.index') }}" class="btn btn-sm btn-link text-primary p-0 mt-2 fw-semibold">
                    View Noticeboard <i class="fa-solid fa-arrow-right-long ms-1"></i>
                </a>
            </div>
        </div>
    </div>
@endif

<!-- Live Metrics Grid -->
<div class="row g-4 mb-5 fade-in-up">
    <!-- Active Members -->
    <div class="col-md-6 col-lg-3">
        <div class="glass-card p-4 h-100 hover-card border-primary-subtle">
            <div class="d-flex justify-content-between align-items-start">
                <div>
                    <span class="text-secondary small d-block mb-1">Active Members</span>
                    <h3 class="fw-bold text-gradient mb-0">{{ $stats['active_members'] }}</h3>
                </div>
                <div class="fs-3 text-primary bg-primary bg-opacity-10 p-2.5 rounded-3">
                    <i class="fa-solid fa-users"></i>
                </div>
            </div>
        </div>
    </div>

    <!-- Monthly Meals -->
    <div class="col-md-6 col-lg-3">
        <div class="glass-card p-4 h-100 hover-card border-success-subtle">
            <div class="d-flex justify-content-between align-items-start">
                <div>
                    <span class="text-secondary small d-block mb-1">Meals This Month</span>
                    <h3 class="fw-bold text-gradient mb-0">{{ number_format($stats['total_meals'], 1) }}</h3>
                </div>
                <div class="fs-3 text-success bg-success bg-opacity-10 p-2.5 rounded-3">
                    <i class="fa-solid fa-utensils"></i>
                </div>
            </div>
        </div>
    </div>

    <!-- Monthly Expenses -->
    <div class="col-md-6 col-lg-3">
        <div class="glass-card p-4 h-100 hover-card border-warning-subtle">
            <div class="d-flex justify-content-between align-items-start">
                <div>
                    <span class="text-secondary small d-block mb-1">Expenses This Month</span>
                    <h3 class="fw-bold text-gradient mb-0">৳{{ number_format($stats['total_expenses'], 2) }}</h3>
                </div>
                <div class="fs-3 text-warning bg-warning bg-opacity-10 p-2.5 rounded-3">
                    <i class="fa-solid fa-wallet"></i>
                </div>
            </div>
        </div>
    </div>

    <!-- Estimated Rate -->
    <div class="col-md-6 col-lg-3">
        <div class="glass-card p-4 h-100 hover-card border-secondary-subtle">
            <div class="d-flex justify-content-between align-items-start">
                <div>
                    <span class="text-secondary small d-block mb-1">Estimated Meal Rate</span>
                    <h3 class="fw-bold text-gradient mb-0">৳{{ number_format($stats['estimated_rate'], 2) }}</h3>
                </div>
                <div class="fs-3 text-secondary bg-secondary bg-opacity-10 p-2.5 rounded-3">
                    <i class="fa-solid fa-calculator"></i>
                </div>
            </div>
        </div>
    </div>
</div>

<div class="row g-4 mb-5 fade-in-up">
    <!-- Audit logs Activity Timeline -->
    <div class="col-lg-8">
        <div class="glass-card p-4 h-100">
            <h4 class="fw-bold mb-4 text-gradient"><i class="fa-solid fa-clock-rotate-left me-2"></i> Recent Activity Logs</h4>
            
            <div class="activity-timeline-container" style="max-height: 480px; overflow-y: auto; padding-right: 8px;">
                @if($activities->isEmpty())
                    <div class="text-center py-5 text-secondary">
                        <i class="fa-solid fa-radar-pulse fs-2 mb-3"></i>
                        <p>No activity has been logged in this mess yet.</p>
                    </div>
                @else
                    <div class="timeline-trail">
                        @foreach($activities as $a)
                            <div class="timeline-item d-flex gap-3 mb-4">
                                <div class="timeline-icon-wrapper text-center">
                                    <div class="timeline-icon bg-secondary bg-opacity-25 rounded-circle p-2 border border-secondary text-primary">
                                        @if($a->action === 'member_added')
                                            <i class="fa-solid fa-user-plus text-primary"></i>
                                        @elseif($a->action === 'member_deleted')
                                            <i class="fa-solid fa-user-minus text-danger"></i>
                                        @elseif($a->action === 'meal_updated')
                                            <i class="fa-solid fa-cutlery text-success"></i>
                                        @elseif($a->action === 'meal_locked')
                                            <i class="fa-solid fa-lock text-warning"></i>
                                        @elseif($a->action === 'expense_recorded')
                                            <i class="fa-solid fa-cart-shopping text-warning"></i>
                                        @elseif($a->action === 'expense_deleted')
                                            <i class="fa-solid fa-trash text-danger"></i>
                                        @elseif($a->action === 'payment_recorded')
                                            <i class="fa-solid fa-receipt text-success"></i>
                                        @elseif($a->action === 'payment_deleted')
                                            <i class="fa-solid fa-trash-can text-danger"></i>
                                        @elseif($a->action === 'month_closed')
                                            <i class="fa-solid fa-file-invoice-dollar text-danger"></i>
                                        @elseif($a->action === 'notice_posted')
                                            <i class="fa-solid fa-paper-plane text-info"></i>
                                        @elseif($a->action === 'complaint_filed')
                                            <i class="fa-solid fa-bullhorn text-warning"></i>
                                        @elseif($a->action === 'complaint_resolved')
                                            <i class="fa-solid fa-circle-check text-success"></i>
                                        @elseif($a->action === 'inventory_adjusted')
                                            <i class="fa-solid fa-boxes-stacked text-primary"></i>
                                        @else
                                            <i class="fa-solid fa-circle-nodes text-secondary"></i>
                                        @endif
                                    </div>
                                    <div class="timeline-line bg-secondary bg-opacity-20 mx-auto" style="width: 2px; height: 100%;"></div>
                                </div>
                                <div class="timeline-content pb-2">
                                    <div class="d-flex justify-content-between align-items-start flex-wrap gap-2">
                                        <h6 class="fw-bold text-light mb-1">{{ ucwords(str_replace('_', ' ', $a->action)) }}</h6>
                                        <span class="text-secondary small">{{ \Carbon\Carbon::parse($a->created_at)->diffForHumans() }}</span>
                                    </div>
                                    <p class="text-secondary-light small mb-0">{{ $a->description }}</p>
                                    @if($a->user)
                                        <span class="text-secondary xxs-text d-block mt-1">Logged by {{ $a->user->name }}</span>
                                    @endif
                                </div>
                            </div>
                        @endforeach
                    </div>
                @endif
            </div>
        </div>
    </div>

    <!-- Quick Actions Panel & Low Stock Warnings -->
    <div class="col-lg-4">
        <div class="d-flex flex-column gap-4 h-100">
            <!-- Warnings / Alerts Card -->
            <div class="glass-card p-4 {{ $stats['low_stock'] > 0 ? 'border-danger glow-danger' : '' }}">
                <h4 class="fw-bold mb-3 text-gradient">
                    <i class="fa-solid fa-triangle-exclamation me-2"></i> Operations Warning
                </h4>
                @if($stats['low_stock'] > 0)
                    <div class="alert alert-danger bg-danger bg-opacity-10 border-danger text-light mb-0 p-3">
                        <i class="fa-solid fa-circle-exclamation text-danger me-2"></i>
                        There are <strong>{{ $stats['low_stock'] }}</strong> items in the pantry running low on stock.
                        <a href="{{ route('inventory.index') }}" class="d-block text-danger mt-2 fw-semibold text-decoration-none">
                            Restock Pantry <i class="fa-solid fa-arrow-right-long ms-1"></i>
                        </a>
                    </div>
                @else
                    <div class="alert alert-success bg-success bg-opacity-10 border-success text-light mb-0 p-3">
                        <i class="fa-solid fa-circle-check text-success me-2"></i>
                        All pantry inventory items are at stable levels!
                    </div>
                @endif
            </div>

            <!-- Quick Action Links -->
            <div class="glass-card p-4 flex-grow-1">
                <h4 class="fw-bold mb-4 text-gradient"><i class="fa-solid fa-compass me-2"></i> Quick Actions</h4>
                
                <div class="d-flex flex-column gap-3">
                    @if(Auth::user()->hasPermission('manage_meals'))
                        <a href="{{ route('meals.index') }}" class="btn glow-btn-primary py-2.5 text-center">
                            <i class="fa-solid fa-utensils me-2"></i> Record Daily Meals
                        </a>
                    @endif
                    
                    @if(Auth::user()->hasPermission('manage_expenses'))
                        <a href="{{ route('expenses.index') }}" class="btn btn-outline-warning py-2.5 text-light border-color hover-glow">
                            <i class="fa-solid fa-cart-shopping me-2 text-warning"></i> Add Bazaar Expense
                        </a>
                    @endif

                    <a href="{{ route('complaints.index') }}" class="btn btn-outline-info py-2.5 text-light border-color hover-glow">
                        <i class="fa-solid fa-bullhorn me-2 text-info"></i> File a Complaint
                    </a>

                    <a href="{{ route('notices.index') }}" class="btn btn-outline-primary py-2.5 text-light border-color hover-glow">
                        <i class="fa-regular fa-clipboard me-2 text-primary"></i> View Noticeboard
                    </a>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection

@section('styles')
<style>
    .notice-pinned-banner {
        box-shadow: 0 0 15px rgba(var(--primary-rgb), 0.15);
        background: linear-gradient(145deg, rgba(255,255,255,0.05) 0%, rgba(var(--primary-rgb), 0.05) 100%);
    }
    .text-light-muted {
        color: #d1d5db;
        line-height: 1.6;
    }
    .text-secondary-light {
        color: #9ca3af;
    }
    .text-wrap-desc {
        white-space: normal;
        word-break: break-word;
    }
    .activity-timeline-container::-webkit-scrollbar {
        width: 4px;
    }
    .activity-timeline-container::-webkit-scrollbar-thumb {
        background: rgba(255, 255, 255, 0.1);
        border-radius: 4px;
    }
    .timeline-icon-wrapper {
        position: relative;
    }
    .timeline-icon {
        width: 38px;
        height: 38px;
        display: flex;
        align-items: center;
        justify-content: center;
        box-shadow: 0 4px 10px rgba(0,0,0,0.25);
    }
    .timeline-content {
        flex-grow: 1;
    }
    .xxs-text {
        font-size: 0.7rem;
    }
    .hover-glow:hover {
        background: rgba(255, 255, 255, 0.03) !important;
        box-shadow: 0 4px 12px rgba(255, 255, 255, 0.03);
    }
    .glow-danger {
        box-shadow: 0 0 20px rgba(239, 68, 68, 0.1) !important;
    }
</style>
@endsection

@section('scripts')
<script>
    const dashboardApp = createApp({
        setup() {
            return {};
        }
    });
    dashboardApp.use(pinia);
    dashboardApp.mount('#app');
</script>
@endsection

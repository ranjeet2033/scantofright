@extends('layouts.admin')

@section('content')
<style>
    .action-bar-row {
        margin-top: 2rem;
        margin-bottom: 1.5rem;
        display: flex;
        justify-content: space-between;
        align-items: center;
        flex-wrap: wrap;
        gap: 1rem;
    }
    
    .search-input-wrapper {
        position: relative;
        width: 300px;
    }
    
    .search-input-wrapper i {
        position: absolute;
        left: 1rem;
        top: 50%;
        transform: translateY(-50%);
        color: var(--admin-text-secondary);
    }
    
    .search-input-wrapper input {
        width: 100%;
        background: transparent;
        border: 1px solid rgba(255, 255, 255, 0.1);
        color: var(--admin-text-primary);
        border-radius: 6px;
        padding: 0.5rem 1rem 0.5rem 2.5rem;
        outline: none;
    }
    
    .tabs-actions-row {
        margin-bottom: 1.5rem;
        border-bottom: 1px solid rgba(255, 255, 255, 0.1);
        padding-bottom: 0.5rem;
    }
    
    .tabs-container {
        display: flex;
        gap: 0.5rem;
        flex-wrap: wrap;
    }
    
    .tab-item {
        color: var(--admin-text-secondary);
        font-weight: 500;
        cursor: pointer;
        padding: 0.5rem 1rem;
        border-radius: 6px;
        display: flex;
        align-items: center;
        gap: 0.5rem;
    }
    
    .tab-item.active {
        color: var(--admin-text-primary);
        background: rgba(255, 255, 255, 0.1);
    }
    
    .tab-badge {
        font-size: 0.75rem;
        padding: 1px 6px;
        border-radius: 10px;
        background: rgba(255,255,255,0.1);
        color: var(--admin-text-secondary);
    }
    
    .tab-item.active .tab-badge {
        background: #fff;
        color: #000;
    }
    
    .tab-badge-red {
        background: rgba(239, 68, 68, 0.2);
        color: #ef4444;
    }
    
    .tab-item.active .tab-badge-red {
        background: #ef4444;
        color: #fff;
    }
    
    .select-all-bar {
        border: 1px solid rgba(255, 255, 255, 0.1);
        border-radius: 8px;
        padding: 0.75rem 1.25rem;
        margin-bottom: 1.5rem;
        display: flex;
        align-items: center;
        gap: 1rem;
        color: var(--admin-text-secondary);
        font-size: 0.875rem;
    }
    
    .notification-list {
        display: flex;
        flex-direction: column;
        gap: 1rem;
    }
    
    .notification-item-card {
        background: transparent;
        border: 1px solid rgba(255, 255, 255, 0.1);
        border-radius: 12px;
        padding: 1.25rem 1.5rem;
        display: flex;
        align-items: center;
        gap: 1.25rem;
        position: relative;
    }
    
    .notification-checkbox {
        flex-shrink: 0;
    }
    
    .notif-icon-wrapper {
        width: 40px;
        height: 40px;
        border-radius: 8px;
        display: flex;
        align-items: center;
        justify-content: center;
        flex-shrink: 0;
        font-size: 1.25rem;
    }
    .notif-success { color: #10b981; background: rgba(16, 185, 129, 0.1); border: 1px solid rgba(16, 185, 129, 0.2); }
    .notif-warning { color: #f59e0b; background: rgba(245, 158, 11, 0.1); border: 1px solid rgba(245, 158, 11, 0.2); }
    .notif-info { color: #3b82f6; background: rgba(59, 130, 246, 0.1); border: 1px solid rgba(59, 130, 246, 0.2); }
    
    .notif-content-block {
        flex-grow: 1;
    }
    
    .notif-title-row {
        display: flex;
        align-items: center;
        gap: 0.5rem;
        margin-bottom: 0.25rem;
    }
    
    .notif-title {
        color: var(--admin-text-primary);
        font-weight: 600;
        font-size: 1rem;
        margin: 0;
    }
    
    .unread-dot {
        width: 8px;
        height: 8px;
        border-radius: 50%;
        background: #3b82f6;
        display: inline-block;
    }
    
    .notif-text {
        color: var(--admin-text-secondary);
        font-size: 0.875rem;
        margin: 0 0 0.75rem 0;
    }
    
    .badges-row {
        display: flex;
        align-items: center;
        flex-wrap: wrap;
        gap: 0.5rem;
    }
    
    .badge-pill-fill {
        font-size: 0.7rem;
        font-weight: 700;
        padding: 2px 8px;
        border-radius: 4px;
        text-transform: lowercase;
    }
    .pill-success { background: rgba(16, 185, 129, 0.2); color: #10b981; }
    .pill-warning { background: rgba(245, 158, 11, 0.2); color: #f59e0b; }
    .pill-info { background: rgba(59, 130, 246, 0.2); color: #3b82f6; }
    
    .priority-badge-pill {
        border: 1px solid rgba(255, 255, 255, 0.1);
        color: var(--admin-text-secondary);
        font-size: 0.7rem;
        font-weight: 600;
        padding: 2px 8px;
        border-radius: 4px;
        text-transform: lowercase;
    }
    
    .action-required-badge {
        background: #ef4444;
        color: #fff;
        font-size: 0.7rem;
        font-weight: 700;
        padding: 2px 8px;
        border-radius: 4px;
    }
    
    .timestamp {
        color: var(--admin-text-secondary);
        font-size: 0.75rem;
        display: flex;
        align-items: center;
        gap: 0.35rem;
    }
    
    .notif-action-btn {
        background: transparent;
        border: none;
        color: var(--admin-text-secondary);
        cursor: pointer;
        padding: 0.5rem;
        font-size: 1rem;
        flex-shrink: 0;
    }
    .notif-action-btn:hover {
        color: #fff;
    }
    
    .btn-outline {
        background: transparent;
        border: 1px solid rgba(255, 255, 255, 0.2);
        color: var(--admin-text-primary);
        padding: 0.5rem 1rem;
        border-radius: 6px;
        font-size: 0.875rem;
        display: inline-flex;
        align-items: center;
        gap: 0.5rem;
    }
    
    .btn-white {
        background: #fff;
        color: #000;
        border: none;
        padding: 0.5rem 1rem;
        border-radius: 6px;
        font-size: 0.875rem;
        font-weight: 600;
        display: inline-flex;
        align-items: center;
        gap: 0.5rem;
    }
</style>

<div class="page-header mb-4">
    <div>
        <h1 class="page-title">Notifications</h1>
        <div class="page-subtitle mt-1">Stay updated with system alerts and important updates</div>
    </div>
    <div class="d-flex gap-2 mt-3 mt-md-0">
        <button class="btn-white"><i class="fas fa-plus"></i> Add Vehicle</button>
        <button class="btn-white"><i class="fas fa-plus"></i> New Shipment</button>
    </div>
</div>

<div class="action-bar-row">
    <div class="search-input-wrapper">
        <i class="fas fa-search"></i>
        <input type="text" placeholder="Search notifications...">
    </div>
    <button class="btn-white">Mark All Read</button>
</div>

<div class="tabs-actions-row">
    <div class="tabs-container">
        <div class="tab-item active">All <span class="tab-badge">8</span></div>
        <div class="tab-item">Unread <span class="tab-badge tab-badge-red">4</span></div>
        <div class="tab-item" style="font-weight: 700;">Action Required <span class="tab-badge">3</span></div>
        <div class="tab-item">Delivery</div>
        <div class="tab-item">Maintenance</div>
        <div class="tab-item">Orders</div>
        <div class="tab-item">System</div>
    </div>
</div>

<div class="select-all-bar">
    <input type="checkbox" class="form-check-input bg-transparent" style="border-color: var(--admin-text-secondary);">
    <span>Select all</span>
</div>

<!-- Notifications Stack -->
<div class="notification-list">
    @foreach($notifications as $n)
    <div class="notification-item-card" style="{{ $n['unread'] ? 'background: rgba(59, 130, 246, 0.02);' : '' }}">
        <input type="checkbox" class="form-check-input notification-checkbox bg-transparent" style="border-color: var(--admin-border);">
        
        <div class="notif-icon-wrapper notif-{{ $n['status'] }}">
            @if($n['type'] == 'delivery')
                <i class="fas fa-truck"></i>
            @elseif($n['type'] == 'maintenance')
                <i class="fas fa-wrench"></i>
            @elseif($n['type'] == 'orders')
                <i class="fas fa-shopping-cart"></i>
            @else
                <i class="fas fa-sync-alt"></i>
            @endif
        </div>
        
        <div class="notif-content-block">
            <div class="notif-title-row">
                <h4 class="notif-title">{{ $n['title'] }}</h4>
                @if($n['unread'])
                    <span class="unread-dot"></span>
                @endif
            </div>
            
            <p class="notif-text">{{ $n['text'] }}</p>
            
            <div class="badges-row">
                <span class="badge-pill-fill pill-{{ $n['status'] }}">{{ $n['status'] }}</span>
                <span class="priority-badge-pill">{{ $n['priority'] }}</span>
                @if($n['action_required'])
                    <span class="action-required-badge">Action Required</span>
                @endif
                <span class="timestamp"><i class="far fa-calendar-alt"></i> {{ $n['date'] }}</span>
            </div>
        </div>
        
        <button class="notif-action-btn"><i class="fas fa-ellipsis-v"></i></button>
    </div>
    @endforeach
</div>
@endsection


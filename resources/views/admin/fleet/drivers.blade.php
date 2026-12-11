@extends('layouts.admin')

@section('content')


<div class="page-header mb-4">
    <div>
        <h1 class="page-title">Driver Assignments</h1>
        <div class="page-subtitle mt-1">Manage driver assignments, schedules, and performance tracking</div>
    </div>
    <div class="d-flex gap-2 mt-3 mt-md-0">
        <button class="btn-outline"><i class="fas fa-download text-secondary"></i> Export <i class="fas fa-chevron-down ms-1" style="font-size: 0.7rem;"></i></button>
        <button class="btn-white"><i class="fas fa-plus"></i> Add Driver</button>
    </div>
</div>

<!-- Stats Grid -->
<div class="row mb-4 g-3">
    <div class="col-md-6 col-xl-3">
        <div class="stat-card">
            <div class="stat-header">
                <p class="stat-title">Total Drivers</p>
                <div class="stat-icon-wrapper text-secondary">
                    <i class="fas fa-users"></i>
                </div>
            </div>
            <h2 class="stat-value">5</h2>
            <p class="stat-subtext">+2 from last month</p>
        </div>
    </div>
    
    <div class="col-md-6 col-xl-3">
        <div class="stat-card">
            <div class="stat-header">
                <p class="stat-title">Available Drivers</p>
                <div class="stat-icon-wrapper" style="color: #10b981; background: rgba(16, 185, 129, 0.1); border-color: rgba(16, 185, 129, 0.2);">
                    <i class="far fa-check-circle"></i>
                </div>
            </div>
            <h2 class="stat-value">2</h2>
            <p class="stat-subtext">Ready for assignment</p>
        </div>
    </div>
    
    <div class="col-md-6 col-xl-3">
        <div class="stat-card">
            <div class="stat-header">
                <p class="stat-title">On Route</p>
                <div class="stat-icon-wrapper" style="color: #3b82f6; background: rgba(59, 130, 246, 0.1); border-color: rgba(59, 130, 246, 0.2);">
                    <i class="fas fa-route"></i>
                </div>
            </div>
            <h2 class="stat-value">1</h2>
            <p class="stat-subtext">Currently driving</p>
        </div>
    </div>
    
    <div class="col-md-6 col-xl-3">
        <div class="stat-card">
            <div class="stat-header">
                <p class="stat-title">Avg Rating</p>
                <div class="stat-icon-wrapper" style="color: #ef4444; background: rgba(239, 68, 68, 0.1); border-color: rgba(239, 68, 68, 0.2);">
                    <i class="far fa-star"></i>
                </div>
            </div>
            <h2 class="stat-value">4.7</h2>
            <p class="stat-subtext">Fleet average</p>
        </div>
    </div>
</div>

<div class="tabs-container">
    <div class="tab-item active">Drivers</div>
    <div class="tab-item">Assignments</div>
    <div class="tab-item">Performance</div>
</div>

<div class="driver-management-header">
    <h3 class="driver-management-title">Driver Management</h3>
    <div class="driver-management-subtitle">View and manage all drivers in your fleet</div>
</div>

<div class="filter-row">
    <div class="search-input-wrapper">
        <i class="fas fa-search"></i>
        <input type="text" placeholder="Search drivers...">
    </div>
    <div class="filter-actions">
        <i class="fas fa-filter text-secondary" style="font-size: 1.1rem; cursor: pointer;"></i>
        <select class="filter-select">
            <option>All Status</option>
        </select>
    </div>
</div>

<!-- Drivers Grid -->
<div class="row g-4">
    @foreach($drivers as $driver)
    <div class="col-md-6 col-lg-4 col-xl-3">
        <div class="driver-card">
            <div class="driver-header">
                <div class="driver-profile">
                    <div class="driver-avatar">
                        <i class="far fa-user"></i>
                    </div>
                    <div>
                        <h4 class="driver-name">{{ $driver['name'] }}</h4>
                        <p class="driver-id">{{ $driver['id'] }}</p>
                    </div>
                </div>
                <i class="fas fa-ellipsis-h text-secondary" style="cursor: pointer;"></i>
            </div>
            
            <div class="driver-meta">
                @if($driver['status'] == 'Available')
                    <span class="status-capsule status-available"><i class="far fa-check-circle"></i> Available</span>
                @elseif($driver['status'] == 'On Route')
                    <span class="status-capsule status-on-route"><i class="fas fa-route"></i> On Route</span>
                @elseif($driver['status'] == 'Off Duty')
                    <span class="status-capsule status-off-duty"><i class="far fa-times-circle"></i> Off Duty</span>
                @else
                    <span class="status-capsule status-maintenance"><i class="fas fa-wrench"></i> Maintenance</span>
                @endif
                
                <span class="driver-rating"><i class="fas fa-star"></i> {{ $driver['rating'] }}</span>
            </div>
            
            <ul class="driver-info-list">
                <li><i class="fas fa-truck"></i> {{ $driver['vehicle'] }}</li>
                <li><i class="fas fa-map-marker-alt"></i> {{ $driver['location'] }}</li>
                <li><i class="far fa-clock"></i> {{ $driver['time'] }}</li>
            </ul>
            
            <div class="driver-stats">
                <div class="driver-stat-col">
                    <span class="driver-stat-label">Deliveries:</span>
                    <span class="driver-stat-value">{{ $driver['deliveries'] }}</span>
                </div>
                <div class="driver-stat-col">
                    <span class="driver-stat-label">On-time:</span>
                    <span class="driver-stat-value">{{ $driver['ontime'] }}</span>
                </div>
            </div>
            
            <div class="driver-actions">
                <button class="btn-outline"><i class="fas fa-clipboard-check text-secondary"></i> Assign</button>
                <button class="btn-outline"><i class="far fa-eye text-secondary"></i> Details</button>
            </div>
        </div>
    </div>
    @endforeach
</div>
@endsection


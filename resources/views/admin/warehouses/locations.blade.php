@extends('layouts.admin')

@section('content')


<div class="page-header mb-4">
    <div>
        <h1 class="page-title">Warehouse Locations</h1>
        <div class="page-subtitle mt-1">Manage and monitor all warehouse facilities across your network</div>
    </div>
    <div class="d-flex gap-2 mt-3 mt-md-0">
        <button class="btn-outline"><i class="fas fa-download text-secondary"></i> Export <i class="fas fa-chevron-down ms-1" style="font-size: 0.7rem;"></i></button>
        <button class="btn-white"><i class="fas fa-plus"></i> Add Warehouse</button>
    </div>
</div>

<!-- Stats Grid -->
<div class="row mb-4 g-3">
    <div class="col-md-6 col-xl-3">
        <div class="stat-card">
            <div class="stat-header">
                <p class="stat-title">Total Warehouses</p>
                <div class="stat-icon-wrapper text-secondary">
                    <i class="fas fa-warehouse"></i>
                </div>
            </div>
            <h2 class="stat-value">4</h2>
            <p class="stat-subtext"><span class="text-success fw-bold">+2</span> from last month</p>
        </div>
    </div>
    
    <div class="col-md-6 col-xl-3">
        <div class="stat-card">
            <div class="stat-header">
                <p class="stat-title">Operational</p>
                <div class="stat-icon-wrapper" style="color: #10b981; background: rgba(16, 185, 129, 0.1); border-color: rgba(16, 185, 129, 0.2);">
                    <i class="far fa-check-circle"></i>
                </div>
            </div>
            <h2 class="stat-value">3</h2>
            <p class="stat-subtext">75.0% of total</p>
        </div>
    </div>
    
    <div class="col-md-6 col-xl-3">
        <div class="stat-card">
            <div class="stat-header">
                <p class="stat-title">Total Capacity</p>
                <div class="stat-icon-wrapper" style="color: #f97316; background: rgba(249, 115, 22, 0.1); border-color: rgba(249, 115, 22, 0.2);">
                    <i class="fas fa-box-open"></i>
                </div>
            </div>
            <h2 class="stat-value">1200K</h2>
            <p class="stat-subtext">sq ft total space</p>
        </div>
    </div>
    
    <div class="col-md-6 col-xl-3">
        <div class="stat-card">
            <div class="stat-header">
                <p class="stat-title">Utilization</p>
                <div class="stat-icon-wrapper" style="color: #3b82f6; background: rgba(59, 130, 246, 0.1); border-color: rgba(59, 130, 246, 0.2);">
                    <i class="fas fa-chart-bar"></i>
                </div>
            </div>
            <h2 class="stat-value mb-3">72.5%</h2>
            <div class="progress mb-2" style="height: 6px; background: rgba(255,255,255,0.1);">
                <div class="progress-bar" role="progressbar" style="width: 72.5%; background: #fff;"></div>
            </div>
        </div>
    </div>
</div>

<div class="warehouse-management-header">
    <h3 class="warehouse-management-title">Warehouse Management</h3>
    <div class="warehouse-management-subtitle">Search, filter, and manage your warehouse locations</div>
</div>

<div class="filter-row">
    <div class="search-input-wrapper">
        <i class="fas fa-search"></i>
        <input type="text" placeholder="Search warehouses...">
    </div>
    <div class="filter-actions">
        <select class="filter-select">
            <option>All Status</option>
        </select>
        <select class="filter-select">
            <option>All Types</option>
        </select>
    </div>
</div>

<!-- Warehouses Grid -->
<div class="row g-4">
    @foreach($warehouses as $wh)
    <div class="col-md-6 col-xl-4">
        <div class="warehouse-card">
            <div class="warehouse-header">
                <div class="warehouse-title-block">
                    <h4 class="warehouse-name">{{ $wh['name'] }}</h4>
                    <div class="badge-row">
                        <span class="type-badge">{{ $wh['id'] }}</span>
                        <span class="type-badge">{{ $wh['type'] }}</span>
                    </div>
                </div>
                <i class="fas fa-ellipsis-h text-secondary" style="cursor: pointer;"></i>
            </div>
            
            <ul class="info-list">
                <li class="d-flex align-items-center justify-content-between">
                    <div class="d-flex align-items-center gap-2">
                        <span class="text-secondary text-uppercase fw-bold" style="font-size: 0.75rem;">Status</span>
                    </div>
                    @if($wh['status'] == 'Operational')
                        <span class="status-badge status-operational"><i class="far fa-check-circle"></i> Operational</span>
                    @else
                        <span class="status-badge status-maintenance"><i class="fas fa-wrench"></i> Maintenance</span>
                    @endif
                </li>
                <li class="mt-3">
                    <i class="fas fa-map-marker-alt"></i>
                    <div>
                        <div class="fw-bold text-dark">{{ $wh['location'] }}</div>
                        <div class="text-secondary" style="font-size: 0.75rem;">{{ $wh['address'] }}</div>
                    </div>
                </li>
                <li class="mt-2">
                    <div class="d-flex align-items-center gap-2">
                        <div class="manager-avatar">
                            @php
                                $names = explode(' ', $wh['manager']);
                                echo strtoupper(substr($names[0], 0, 1) . substr($names[1] ?? '', 0, 1));
                            @endphp
                        </div>
                        <div>
                            <div class="fw-bold text-dark" style="font-size: 0.85rem;">{{ $wh['manager'] }}</div>
                            <div class="text-secondary" style="font-size: 0.75rem;">Manager</div>
                        </div>
                    </div>
                </li>
            </ul>
            
            <div class="capacity-section">
                <div class="capacity-header">
                    <span>Capacity</span>
                    <span class="capacity-value">{{ $wh['capacity_pct'] }}%</span>
                </div>
                <div class="capacity-bar mb-2">
                    <div class="capacity-fill" style="width: {{ $wh['capacity_pct'] }}%;"></div>
                </div>
                <div class="d-flex justify-content-between text-secondary" style="font-size: 0.7rem;">
                    <span>{{ $wh['capacity_used'] }} used</span>
                    <span>{{ $wh['capacity_total'] }} total</span>
                </div>
            </div>
            
            <div class="metrics-grid">
                <div class="metric-item">
                    <span class="metric-value">{{ $wh['items'] }}</span>
                    <span class="metric-label">Items</span>
                </div>
                <div class="metric-item">
                    <span class="metric-value">{{ $wh['staff_used'] }}/{{ $wh['staff_total'] }}</span>
                    <span class="metric-label">Staff</span>
                </div>
                @if($wh['capacity_pct'] > 0)
                <div class="metric-item">
                    <span class="metric-value metric-pct-success">{{ $wh['efficiency'] }}</span>
                    <span class="metric-label">Efficiency</span>
                </div>
                <div class="metric-item">
                    <span class="metric-value metric-pct-success">{{ $wh['accuracy'] }}</span>
                    <span class="metric-label">Accuracy</span>
                </div>
                @endif
            </div>
        </div>
    </div>
    @endforeach
</div>
@endsection


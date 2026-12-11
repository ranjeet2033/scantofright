@extends('layouts.admin')

@section('content')


<div class="page-header mb-4">
    <div>
        <h1 class="page-title">Maintenance Logs</h1>
        <div class="page-subtitle mt-1">Track and manage all vehicle maintenance records and schedules</div>
    </div>
    <div class="d-flex gap-2 mt-3 mt-md-0">
        <button class="btn-white"><i class="fas fa-plus"></i> Schedule Maintenance</button>
        <button class="btn-outline"><i class="fas fa-download text-secondary"></i> Export <i class="fas fa-chevron-down ms-1" style="font-size: 0.7rem;"></i></button>
    </div>
</div>

<!-- Stats Grid -->
<div class="row mb-4 g-3">
    <div class="col-md-6 col-xl-3">
        <div class="stat-card">
            <div class="stat-header">
                <p class="stat-title">Total Records</p>
                <div class="stat-icon-wrapper text-secondary">
                    <i class="far fa-file-alt"></i>
                </div>
            </div>
            <h2 class="stat-value">6</h2>
            <p class="stat-subtext">Maintenance records tracked</p>
        </div>
    </div>
    
    <div class="col-md-6 col-xl-3">
        <div class="stat-card">
            <div class="stat-header">
                <p class="stat-title">Completion Rate</p>
                <div class="stat-icon-wrapper" style="color: #10b981; background: rgba(16, 185, 129, 0.1); border-color: rgba(16, 185, 129, 0.2);">
                    <i class="far fa-check-circle"></i>
                </div>
            </div>
            <h2 class="stat-value mb-3">33.3%</h2>
            <div class="progress mb-2" style="height: 6px; background: rgba(255,255,255,0.1);">
                <div class="progress-bar" role="progressbar" style="width: 33.3%; background: #fff;"></div>
            </div>
        </div>
    </div>
    
    <div class="col-md-6 col-xl-3">
        <div class="stat-card">
            <div class="stat-header">
                <p class="stat-title">Total Cost</p>
                <div class="stat-icon-wrapper" style="color: #10b981; background: rgba(16, 185, 129, 0.1); border-color: rgba(16, 185, 129, 0.2);">
                    <i class="fas fa-dollar-sign"></i>
                </div>
            </div>
            <h2 class="stat-value">$3,730</h2>
            <p class="stat-subtext">Average: $622 per service</p>
        </div>
    </div>
    
    <div class="col-md-6 col-xl-3">
        <div class="stat-card">
            <div class="stat-header">
                <p class="stat-title">Overdue Items</p>
                <div class="stat-icon-wrapper" style="color: #ef4444; background: rgba(239, 68, 68, 0.1); border-color: rgba(239, 68, 68, 0.2);">
                    <i class="fas fa-exclamation-triangle"></i>
                </div>
            </div>
            <h2 class="stat-value" style="color: #ef4444;">1</h2>
            <p class="stat-subtext">Require immediate attention</p>
        </div>
    </div>
</div>

<!-- Filters -->
<div class="filter-card">
    <div class="filter-title">
        <i class="fas fa-filter text-secondary"></i> Filters & Search
    </div>
    <div class="search-row">
        <div class="search-input-wrapper">
            <i class="fas fa-search"></i>
            <input type="text" placeholder="Search by vehicle, description, provider, or technician...">
        </div>
        <button class="btn-grid"><i class="fas fa-th"></i></button>
    </div>
    <div class="select-row">
        <select class="filter-select">
            <option>All Statuses</option>
        </select>
        <select class="filter-select">
            <option>All Types</option>
        </select>
        <select class="filter-select">
            <option>All Categories</option>
        </select>
        <select class="filter-select">
            <option>All Priorities</option>
        </select>
        <select class="filter-select">
            <option>All Providers</option>
        </select>
    </div>
</div>

<!-- Table Card -->
<div class="table-card">
    <div class="table-header">
        <div class="d-flex align-items-center gap-2">
            <i class="fas fa-wrench text-primary"></i>
            <div>
                <h3 class="text-dark m-0 fw-bold" style="font-size: 1rem;">Maintenance Service Logs</h3>
                <p class="text-secondary m-0 mt-0.5" style="font-size: 0.8rem;">Showing 6 active maintenance logs and inspection records</p>
            </div>
        </div>
        <button class="btn btn-sm btn-outline-secondary px-3" style="border-radius: 6px;"><i class="fas fa-th-large me-1"></i> Card View</button>
    </div>
    
    <div class="table-responsive">
        <table class="table admin-table m-0 align-middle">
            <thead>
                <tr>
                    <th style="width: 40px; padding-left: 1.25rem;"><input type="checkbox" class="form-check-input"></th>
                    <th style="width: 110px;">Service ID</th>
                    <th style="min-width: 170px;">Vehicle</th>
                    <th style="width: 130px;">Service Type</th>
                    <th style="width: 120px;">Category</th>
                    <th style="min-width: 170px;">Description</th>
                    <th style="width: 125px;">Status</th>
                    <th style="width: 100px;">Priority</th>
                    <th style="min-width: 150px;">Provider</th>
                    <th style="width: 110px;" class="text-end pe-4">Cost</th>
                </tr>
            </thead>
            <tbody>
                @foreach($logs as $log)
                <tr>
                    <td style="padding-left: 1.25rem;"><input type="checkbox" class="form-check-input"></td>
                    <td><span class="badge-code font-monospace">{{ $log['id'] }}</span></td>
                    <td>
                        <div class="d-flex align-items-center gap-2">
                            <div class="customer-avatar" style="background: #f1f5f9; color: #475569;">
                                <i class="fas fa-truck"></i>
                            </div>
                            <div style="font-size: 0.85rem;">
                                @php
                                    $parts = explode(' ', $log['vehicle'], 2);
                                @endphp
                                <div class="fw-bold text-dark">{{ $parts[0] }}</div>
                                <div class="text-secondary small" style="font-size: 0.72rem;">{{ $parts[1] }}</div>
                            </div>
                        </div>
                    </td>
                    <td><span class="badge bg-light text-dark border px-2 py-1" style="font-size: 0.75rem;">{{ $log['type'] }}</span></td>
                    <td class="text-secondary small">{{ $log['category'] }}</td>
                    <td class="text-dark" style="max-width: 200px; white-space: nowrap; overflow: hidden; text-overflow: ellipsis;" title="{{ $log['desc'] }}">
                        {{ $log['desc'] }}
                    </td>
                    <td>
                        @if($log['status'] == 'Completed')
                            <span class="status-capsule status-accepted"><i class="fas fa-check-circle"></i> Completed</span>
                        @elseif($log['status'] == 'In Progress')
                            <span class="status-capsule status-transit"><i class="fas fa-spinner fa-spin"></i> In Progress</span>
                        @elseif($log['status'] == 'Scheduled')
                            <span class="status-capsule status-pending"><i class="far fa-calendar-check"></i> Scheduled</span>
                        @else
                            <span class="status-capsule status-rejected"><i class="fas fa-triangle-exclamation"></i> Overdue</span>
                        @endif
                    </td>
                    <td>
                        @php $lp = strtolower($log['priority']); @endphp
                        @if($lp == 'high')
                            <span class="badge bg-danger text-white px-2 py-1" style="font-size: 0.7rem; border-radius: 6px;">High</span>
                        @elseif($lp == 'medium')
                            <span class="badge bg-warning text-dark px-2 py-1" style="font-size: 0.7rem; border-radius: 6px;">Medium</span>
                        @else
                            <span class="badge bg-success text-white px-2 py-1" style="font-size: 0.7rem; border-radius: 6px;">Low</span>
                        @endif
                    </td>
                    <td>
                        <div class="text-dark fw-bold" style="font-size: 0.82rem;">{{ $log['provider'] }}</div>
                        <div class="text-secondary small" style="font-size: 0.72rem;">{{ $log['provider_contact'] }}</div>
                    </td>
                    <td class="text-end pe-4 text-dark fw-bold font-monospace">{{ $log['cost'] }}</td>
                </tr>
                @endforeach
            </tbody>
        </table>
    </div>
</div>
@endsection


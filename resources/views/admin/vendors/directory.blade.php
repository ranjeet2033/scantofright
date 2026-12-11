@extends('layouts.admin')

@section('content')


<!-- Stats Grid -->
<div class="row g-3">
    <div class="col-md-6 col-xl-3">
        <div class="stat-card">
            <div class="stat-header">
                <p class="stat-title">Total Vendors</p>
                <span class="stat-badge">+3</span>
            </div>
            <h2 class="stat-value">42</h2>
        </div>
    </div>
    
    <div class="col-md-6 col-xl-3">
        <div class="stat-card">
            <div class="stat-header">
                <p class="stat-title">Active Contracts</p>
                <span class="stat-badge">+2</span>
            </div>
            <h2 class="stat-value">38</h2>
        </div>
    </div>
    
    <div class="col-md-6 col-xl-3">
        <div class="stat-card">
            <div class="stat-header">
                <p class="stat-title">Avg. Performance</p>
                <span class="stat-badge">+2%</span>
            </div>
            <h2 class="stat-value">94%</h2>
        </div>
    </div>
    
    <div class="col-md-6 col-xl-3">
        <div class="stat-card">
            <div class="stat-header">
                <p class="stat-title">Expiring Soon</p>
                <span class="stat-badge stat-badge-danger">-1</span>
            </div>
            <h2 class="stat-value">5</h2>
        </div>
    </div>
</div>

<div class="vendor-header-row">
    <div>
        <h1 class="vendor-title">Vendor Directory</h1>
        <p class="vendor-subtitle">Manage your vendors, view performance metrics, and track contracts</p>
    </div>
    <a href="{{ route('admin.vendors.add') }}" class="btn-white"><i class="fas fa-plus"></i> Add New Vendor</a>
</div>

<div class="tabs-actions-row">
    <div class="tabs-container">
        <div class="tab-item active">All Vendors</div>
        <div class="tab-item">Premium</div>
        <div class="tab-item">International</div>
        <div class="tab-item">Domestic</div>
    </div>
</div>

<!-- Filters -->
<div class="filter-card">
    <div class="search-input-wrapper">
        <i class="fas fa-search"></i>
        <input type="text" placeholder="Search vendors...">
    </div>
    <select class="filter-select">
        <option>All Categories</option>
    </select>
    <select class="filter-select">
        <option>All Statuses</option>
    </select>
    <button class="btn-outline"><i class="fas fa-undo"></i> Reset</button>
</div>

<!-- Table Card -->
<div class="table-card">
    <div class="table-header">
        <div class="d-flex align-items-center gap-2">
            <i class="fas fa-handshake text-primary"></i>
            <div>
                <h3 class="text-dark m-0 fw-bold" style="font-size: 1rem;">Logistics Vendors Directory</h3>
                <p class="text-secondary m-0 mt-0.5" style="font-size: 0.8rem;">Showing 10 of 10 approved partner vendors</p>
            </div>
        </div>
        <span class="badge bg-light text-secondary border px-2.5 py-1">Partners Verified</span>
    </div>

    <div class="table-responsive">
        <table class="table admin-table m-0 align-middle">
            <thead>
                <tr>
                    <th style="width: 40px; padding-left: 1.25rem;"><input type="checkbox" class="form-check-input"></th>
                    <th style="width: 100px;">Vendor ID</th>
                    <th style="min-width: 180px;">Vendor Company</th>
                    <th style="width: 130px;">Category</th>
                    <th style="width: 120px;">Status</th>
                    <th style="width: 100px;">Rating</th>
                    <th style="min-width: 160px;">Contact Person</th>
                    <th style="width: 130px;">Location</th>
                    <th style="width: 130px;">Contract Expiry</th>
                    <th style="width: 80px;" class="text-end pe-4">Actions</th>
                </tr>
            </thead>
            <tbody>
                @foreach($vendors as $v)
                <tr>
                    <td style="padding-left: 1.25rem;"><input type="checkbox" class="form-check-input"></td>
                    <td><span class="badge-code font-monospace">{{ $v['id'] }}</span></td>
                    <td>
                        <div class="text-dark fw-bold" style="font-size: 0.88rem;">{{ $v['name'] }}</div>
                        <div class="d-flex gap-1 mt-0.5">
                            @foreach($v['badges'] as $badge)
                                <span class="badge bg-light text-secondary border px-1.5 py-0.5" style="font-size: 0.65rem;">{{ $badge }}</span>
                            @endforeach
                        </div>
                    </td>
                    <td><span class="badge bg-light text-dark border px-2 py-1" style="font-size: 0.75rem;">{{ $v['category'] }}</span></td>
                    <td>
                        @if($v['status'] == 'Active')
                            <span class="status-capsule status-accepted"><i class="far fa-check-circle"></i> Active</span>
                        @elseif($v['status'] == 'Inactive')
                            <span class="status-capsule status-rejected"><i class="far fa-times-circle"></i> Inactive</span>
                        @else
                            <span class="status-capsule status-pending"><i class="far fa-clock"></i> Under Review</span>
                        @endif
                    </td>
                    <td>
                        <span class="badge bg-amber-50 text-amber-800 border px-2 py-1 font-monospace" style="background: #fffbeb; color: #b45309; border-color: #fde68a;">
                            <i class="fas fa-star text-warning me-1"></i>{{ $v['rating'] }}
                        </span>
                    </td>
                    <td>
                        <div class="text-dark fw-semibold" style="font-size: 0.82rem;">{{ $v['contact_name'] }}</div>
                        <div class="text-secondary small" style="font-size: 0.72rem;"><i class="far fa-envelope text-muted me-1"></i>{{ $v['contact_email'] }}</div>
                    </td>
                    <td>
                        <span class="text-dark" style="font-size: 0.82rem;">
                            <i class="fas fa-location-dot text-danger me-1"></i>{{ $v['location'] }}
                        </span>
                    </td>
                    <td>
                        <span class="text-secondary small font-monospace">
                            <i class="far fa-calendar-alt text-muted me-1"></i>{{ $v['expiry'] }}
                        </span>
                    </td>
                    <td class="text-end pe-4">
                        <button class="btn btn-sm btn-light border px-2 py-1 text-secondary" style="border-radius: 6px;">
                            <i class="fas fa-ellipsis-vertical"></i>
                        </button>
                    </td>
                </tr>
                @endforeach
            </tbody>
        </table>
    </div>
    
    <div class="table-footer">
        <span class="text-secondary small">Showing 10 of 10 vendors</span>
        <div class="d-flex gap-2">
            <button class="btn btn-sm btn-outline-secondary px-3" style="border-radius: 6px;"><i class="fas fa-download me-1"></i> Export</button>
        </div>
    </div>
</div>
@endsection


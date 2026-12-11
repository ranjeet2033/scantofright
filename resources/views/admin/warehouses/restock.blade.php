@extends('layouts.admin')

@section('content')


<div class="page-header mb-4">
    <div>
        <h1 class="page-title">Restock Requests</h1>
        <div class="page-subtitle mt-1">Manage inventory restock requests across all warehouses</div>
    </div>
    <div class="mt-3 mt-md-0">
        <button class="btn-white"><i class="fas fa-plus"></i> Create Request</button>
    </div>
</div>

<!-- Stats Grid -->
<div class="row mb-4 g-3">
    <div class="col-md-6 col-xl-3">
        <div class="stat-card">
            <div class="stat-header">
                <p class="stat-title">Pending Requests</p>
                <div class="stat-icon-wrapper" style="color: #ef4444; background: rgba(239, 68, 68, 0.1); border-color: rgba(239, 68, 68, 0.2);">
                    <i class="far fa-clock"></i>
                </div>
            </div>
            <h2 class="stat-value">3</h2>
            <p class="stat-subtext">Value: $2,889.92</p>
        </div>
    </div>
    
    <div class="col-md-6 col-xl-3">
        <div class="stat-card">
            <div class="stat-header">
                <p class="stat-title">Approved & In Transit</p>
                <div class="stat-icon-wrapper" style="color: #10b981; background: rgba(16, 185, 129, 0.1); border-color: rgba(16, 185, 129, 0.2);">
                    <i class="fas fa-shipping-fast"></i>
                </div>
            </div>
            <h2 class="stat-value">5</h2>
            <p class="stat-subtext">Value: $5,364.85</p>
        </div>
    </div>
    
    <div class="col-md-6 col-xl-3">
        <div class="stat-card">
            <div class="stat-header">
                <p class="stat-title">Delivered This Month</p>
                <div class="stat-icon-wrapper" style="color: #f97316; background: rgba(249, 115, 22, 0.1); border-color: rgba(249, 115, 22, 0.2);">
                    <i class="fas fa-box"></i>
                </div>
            </div>
            <h2 class="stat-value">2</h2>
            <p class="stat-subtext">Last delivery: May 5, 2023</p>
        </div>
    </div>
    
    <div class="col-md-6 col-xl-3">
        <div class="stat-card">
            <div class="stat-header">
                <p class="stat-title">Critical Requests</p>
                <div class="stat-icon-wrapper" style="color: #3b82f6; background: rgba(59, 130, 246, 0.1); border-color: rgba(59, 130, 246, 0.2);">
                    <i class="far fa-times-circle"></i>
                </div>
            </div>
            <h2 class="stat-value">1</h2>
            <p class="stat-subtext">Requires immediate attention</p>
        </div>
    </div>
</div>

<div class="tabs-actions-row">
    <div class="tabs-container">
        <div class="tab-item active">All Requests <span class="tab-badge">10</span></div>
        <div class="tab-item">Pending <span class="tab-badge">3</span></div>
        <div class="tab-item">Approved <span class="tab-badge">3</span></div>
        <div class="tab-item">In Transit <span class="tab-badge">2</span></div>
        <div class="tab-item">Delivered <span class="tab-badge">2</span></div>
        <div class="tab-item">Critical <span class="tab-badge">1</span></div>
    </div>
    <button class="btn-outline"><i class="fas fa-download text-secondary"></i> Export <i class="fas fa-chevron-down ms-1" style="font-size: 0.7rem;"></i></button>
</div>

<!-- Filters -->
<div class="filter-card">
    <div class="search-input-wrapper">
        <i class="fas fa-search"></i>
        <input type="text" placeholder="Search requests...">
    </div>
    <select class="filter-select">
        <option>All Statuses</option>
    </select>
    <select class="filter-select">
        <option>All Priorities</option>
    </select>
    <select class="filter-select">
        <option>All Warehouses</option>
    </select>
</div>

<!-- Table Card -->
<div class="table-card">
    <div class="table-header">
        <div class="d-flex align-items-center gap-2">
            <i class="fas fa-boxes-packing text-primary"></i>
            <div>
                <h3 class="text-dark m-0 fw-bold" style="font-size: 1rem;">Restock Fulfillment Requests</h3>
                <p class="text-secondary m-0 mt-0.5" style="font-size: 0.8rem;">Showing 10 active restock purchase requisitions</p>
            </div>
        </div>
        <span class="badge bg-light text-secondary border px-2.5 py-1">Replenishment Active</span>
    </div>
    
    <div class="table-responsive">
        <table class="table admin-table m-0 align-middle">
            <thead>
                <tr>
                    <th style="width: 40px; padding-left: 1.25rem;"><input type="checkbox" class="form-check-input"></th>
                    <th style="width: 100px;">Req ID</th>
                    <th style="min-width: 160px;">Item Name</th>
                    <th style="min-width: 150px;">Warehouse Hub</th>
                    <th style="width: 120px;">Current Stock</th>
                    <th style="width: 120px;">Requested Qty</th>
                    <th style="width: 110px;">Total Cost</th>
                    <th style="width: 130px;">Status</th>
                    <th style="width: 100px;">Priority</th>
                    <th style="width: 120px;">Request Date</th>
                </tr>
            </thead>
            <tbody>
                @foreach($requests as $req)
                <tr>
                    <td style="padding-left: 1.25rem;"><input type="checkbox" class="form-check-input"></td>
                    <td><span class="badge-code font-monospace">{{ $req['id'] }}</span></td>
                    <td class="text-dark fw-bold" style="font-size: 0.85rem;">{{ $req['item'] }}</td>
                    <td>
                        <div class="d-flex align-items-center gap-1.5">
                            <i class="fas fa-warehouse text-secondary" style="font-size: 0.85rem;"></i>
                            <span class="text-dark fw-semibold" style="font-size: 0.82rem;">{{ $req['warehouse'] }}</span>
                        </div>
                    </td>
                    <td>
                        <span class="text-dark fw-bold font-monospace">{{ $req['stock'] }}</span>
                        @if($req['stock_status'] == 'Low')
                            <span class="badge bg-danger-subtle text-danger border border-danger-subtle px-1.5 py-0.5 ms-1" style="font-size: 0.65rem;">LOW</span>
                        @endif
                    </td>
                    <td class="text-dark fw-bold font-monospace">{{ number_format($req['qty']) }}</td>
                    <td class="text-dark fw-bold font-monospace">{{ $req['cost'] }}</td>
                    <td>
                        @if($req['status'] == 'Pending Approval')
                            <span class="status-capsule status-pending"><i class="far fa-clock"></i> Pending</span>
                        @elseif($req['status'] == 'Approved')
                            <span class="status-capsule status-accepted"><i class="far fa-check-circle"></i> Approved</span>
                        @elseif($req['status'] == 'In Transit')
                            <span class="status-capsule status-transit"><i class="fas fa-truck-fast"></i> In Transit</span>
                        @else
                            <span class="status-capsule status-accepted"><i class="fas fa-check-double"></i> Delivered</span>
                        @endif
                    </td>
                    <td>
                        @php $rp = strtolower($req['priority']); @endphp
                        @if($rp == 'critical')
                            <span class="badge bg-danger text-white px-2 py-1" style="font-size: 0.7rem; border-radius: 6px;">Critical</span>
                        @elseif($rp == 'high')
                            <span class="badge bg-danger-subtle text-danger border border-danger-subtle px-2 py-1" style="font-size: 0.7rem; border-radius: 6px;">High</span>
                        @elseif($rp == 'medium')
                            <span class="badge bg-warning text-dark px-2 py-1" style="font-size: 0.7rem; border-radius: 6px;">Medium</span>
                        @else
                            <span class="badge bg-success text-white px-2 py-1" style="font-size: 0.7rem; border-radius: 6px;">Low</span>
                        @endif
                    </td>
                    <td class="text-secondary small font-monospace">{{ $req['date'] }}</td>
                </tr>
                @endforeach
            </tbody>
        </table>
    </div>
    
    <div class="table-footer">
        <span class="text-secondary small">Showing 10 of 10 requests</span>
        <div class="d-flex gap-2">
            <button class="btn btn-sm btn-outline-secondary px-3" style="border-radius: 6px;">Previous</button>
            <button class="btn btn-sm btn-outline-secondary px-3" style="border-radius: 6px;">Next</button>
        </div>
    </div>
</div>
@endsection


@extends('layouts.customer')

@section('content')
<div class="page-header mb-4 d-flex justify-content-between align-items-center">
    <div>
        <h1 class="page-title">Scheduled Warehouse Pickups</h1>
        <div class="page-subtitle mt-1">Manage and schedule package pickups from your designated warehouses or facilities.</div>
    </div>
    <div class="mt-3 mt-md-0">
        <a href="{{ route('customer.shipments.book') }}" class="btn btn-primary d-inline-flex align-items-center gap-2 px-3 py-2 fw-bold" style="border-radius: 8px;">
            <i class="fas fa-plus"></i> Schedule Pickup
        </a>
    </div>
</div>

<!-- Stats Grid -->
<div class="row mb-4 g-3">
    <div class="col-md-4">
        <div class="stat-card">
            <div class="admin-card-header">
                <span class="text-secondary fw-semibold">Total Pickups</span>
                <div class="icon-box blue">
                    <i class="fas fa-truck-pickup"></i>
                </div>
            </div>
            <div class="admin-card-value text-dark">{{ $totalPickups }}</div>
            <div class="admin-card-meta">
                <span>All dispatch requests</span>
                <span class="badge-green ms-auto" style="background: #eff6ff; color: #2563eb; border-color: #bfdbfe;">Total</span>
            </div>
        </div>
    </div>
    
    <div class="col-md-4">
        <div class="stat-card">
            <div class="admin-card-header">
                <span class="text-secondary fw-semibold">Scheduled Pickups</span>
                <div class="icon-box yellow">
                    <i class="far fa-calendar-alt"></i>
                </div>
            </div>
            <div class="admin-card-value text-warning">{{ $scheduledPickups }}</div>
            <div class="admin-card-meta">
                <span>Upcoming slot windows</span>
                <span class="badge-red ms-auto" style="background: #fffbeb; color: #d97706; border-color: #fde68a;">Queued</span>
            </div>
        </div>
    </div>
    
    <div class="col-md-4">
        <div class="stat-card">
            <div class="admin-card-header">
                <span class="text-secondary fw-semibold">Completed</span>
                <div class="icon-box green">
                    <i class="far fa-check-circle"></i>
                </div>
            </div>
            <div class="admin-card-value text-success">{{ $completedPickups }}</div>
            <div class="admin-card-meta">
                <span>Loaded and dispatched</span>
                <span class="badge-green ms-auto"><i class="fas fa-check me-1"></i> Fulfilled</span>
            </div>
        </div>
    </div>
</div>

<!-- Table Card -->
<div class="table-card mb-4">
    <div class="table-header">
        <div>
            <h3 class="table-header-title">Pickup Requests Directory</h3>
            <p class="table-header-subtitle">Driver assignment and dispatch status</p>
        </div>
        <span class="badge bg-light text-dark border px-2.5 py-1.5" style="font-weight: 600; font-size: 0.75rem;">
            Total: {{ count($pickups) }} Pickups
        </span>
    </div>
    
    <div class="table-responsive">
        <table class="table admin-table m-0 align-middle">
            <thead>
                <tr>
                    <th style="min-width: 140px; padding-left: 1.5rem;">Pickup ID</th>
                    <th style="min-width: 150px;">Schedule Window</th>
                    <th style="min-width: 220px;">Pickup Address</th>
                    <th style="min-width: 140px;">Assigned Driver</th>
                    <th style="min-width: 180px;">Special Instructions</th>
                    <th style="min-width: 130px;">Status</th>
                    <th style="min-width: 80px; text-align: center;">Actions</th>
                </tr>
            </thead>
            <tbody>
                @foreach($pickups as $p)
                <tr>
                    <td style="padding-left: 1.5rem;">
                        <span class="badge-code font-monospace fw-bold">{{ $p['id'] }}</span>
                    </td>
                    <td class="text-secondary fw-medium" style="font-size: 0.825rem;">
                        <i class="far fa-calendar-alt text-muted me-1"></i>{{ $p['date'] }}
                    </td>
                    <td>
                        <div class="d-flex align-items-center gap-1.5 text-dark fw-bold" style="font-size: 0.85rem;">
                            <i class="fas fa-location-dot text-danger" style="font-size: 0.8rem;"></i>
                            <span>{{ $p['address'] }}</span>
                        </div>
                    </td>
                    <td class="text-dark fw-bold" style="font-size: 0.85rem;">{{ $p['driver'] }}</td>
                    <td class="text-secondary" style="font-size: 0.8rem;">{{ $p['notes'] ?: 'No instructions' }}</td>
                    <td>
                        @if($p['status'] == 'Scheduled')
                            <span class="badge-status badge-status-transit"><i class="fas fa-clock me-1"></i> Scheduled</span>
                        @elseif($p['status'] == 'Completed')
                            <span class="badge-status badge-status-delivered"><i class="fas fa-check-circle me-1"></i> Completed</span>
                        @else
                            <span class="badge-status badge-status-delayed"><i class="fas fa-times-circle me-1"></i> Cancelled</span>
                        @endif
                    </td>
                    <td class="text-center">
                        <button class="btn btn-sm btn-outline-secondary p-1 px-2 border-0" title="View Details">
                            <i class="far fa-eye text-primary"></i>
                        </button>
                    </td>
                </tr>
                @endforeach
            </tbody>
        </table>
    </div>
</div>
@endsection

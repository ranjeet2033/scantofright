@extends('layouts.customer')

@section('content')
<style>
    .customer-welcome-card {
        background: linear-gradient(135deg, #1e293b 0%, #0f172a 100%);
        border-radius: 16px;
        padding: 2rem;
        color: #ffffff;
        margin-bottom: 2rem;
        position: relative;
        overflow: hidden;
        box-shadow: 0 4px 20px -2px rgba(15, 23, 42, 0.15);
    }
    .customer-welcome-card::after {
        content: '';
        position: absolute;
        right: -30px;
        top: -30px;
        width: 200px;
        height: 200px;
        background: radial-gradient(circle, rgba(59, 130, 246, 0.25) 0%, rgba(255, 255, 255, 0) 70%);
        border-radius: 50%;
        pointer-events: none;
    }
    .quick-track-container {
        background: #ffffff;
        border: 1px solid #e2e8f0;
        border-radius: 14px;
        padding: 1.5rem;
        margin-bottom: 2rem;
        box-shadow: 0 1px 3px rgba(15, 23, 42, 0.04);
    }
</style>

<!-- Shipper Welcome Hero -->
<div class="customer-welcome-card">
    <div class="row align-items-center position-relative z-1">
        <div class="col-lg-7 mb-3 mb-lg-0">
            <span class="badge px-2.5 py-1 mb-2 font-monospace" style="background: rgba(56, 189, 248, 0.14); color: #7dd3fc; border: 1px solid rgba(56, 189, 248, 0.3); font-size: 0.7rem; letter-spacing: 0.06em;">
                <i class="fas fa-shield-halved me-1"></i> VERIFIED SHIPPER ACCOUNT
            </span>
            <h1 class="text-white fw-bold mb-1" style="font-size: clamp(1.3rem, 3vw, 1.7rem); letter-spacing: -0.02em;">Welcome back, {{ explode(' ', Auth::user()->name)[0] }}</h1>
            <p class="m-0" style="color: #cbd5e1; font-size: 0.875rem;">Monitor live cargo dispatches, track active waybills, and manage custom freight quotations.</p>
        </div>
        <div class="col-lg-5 text-lg-end">
            <div class="d-flex flex-column flex-sm-row justify-content-lg-end gap-2">
                <a href="{{ route('customer.shipments') }}" class="btn d-inline-flex align-items-center justify-content-center gap-2 px-3 py-2 fw-semibold" style="background: rgba(255,255,255,0.1); color: #ffffff; border: 1px solid rgba(255,255,255,0.2); border-radius: 10px;">
                    <i class="fas fa-box-open"></i> My Shipments
                </a>
                <a href="{{ route('customer.quote') }}" class="btn btn-primary d-inline-flex align-items-center justify-content-center gap-2 px-4 py-2 fw-semibold shadow-sm" style="border-radius: 10px;">
                    <i class="fas fa-plus-circle"></i> Request Freight Quote
                </a>
            </div>
        </div>
    </div>
</div>

<!-- Quick Track Form -->
<div class="quick-track-container">
    <form action="{{ route('customer.track') }}" method="GET">
        <div class="row align-items-center g-3">
            <div class="col-md-4">
                <div class="d-flex align-items-center gap-2">
                    <div class="icon-box blue" style="width: 38px; height: 38px;">
                        <i class="fas fa-search-location"></i>
                    </div>
                    <div>
                        <h4 class="fw-bold text-dark mb-0" style="font-size: 0.95rem;">Live Consignment Tracker</h4>
                        <p class="text-muted m-0" style="font-size: 0.75rem;">Track real-time GPS & transit milestones</p>
                    </div>
                </div>
            </div>
            <div class="col-md-6">
                <div class="search-bar w-100" style="padding: 0.6rem 1rem;">
                    <i class="fas fa-barcode text-muted me-2"></i>
                    <input type="text" name="tracking_num" placeholder="Enter Waybill or Consignment ID (e.g. TRK78901234)..." required style="font-size: 0.88rem;">
                </div>
            </div>
            <div class="col-md-2 text-md-end">
                <button type="submit" class="btn btn-primary w-100 py-2 fw-bold" style="border-radius: 10px;">
                    <i class="fas fa-search me-1"></i> Track Now
                </button>
            </div>
        </div>
    </form>
</div>

<!-- Stats Grid -->
<div class="row mb-4 g-3">
    <div class="col-12 col-sm-6 col-md-4">
        <div class="stat-card">
            <div class="admin-card-header">
                <span class="text-secondary fw-semibold">Total Consignments</span>
                <div class="icon-box purple">
                    <i class="fas fa-boxes-stacked"></i>
                </div>
            </div>
            <div class="admin-card-value text-dark">{{ $totalCount }}</div>
            <div class="admin-card-meta">
                <span>All lifetime bookings</span>
                <span class="badge-green ms-auto" style="background: #faf5ff; color: #9333ea; border-color: #e9d5ff;">Consolidated</span>
            </div>
        </div>
    </div>

    <div class="col-12 col-sm-6 col-md-4">
        <div class="stat-card">
            <div class="admin-card-header">
                <span class="text-secondary fw-semibold">Active In Transit</span>
                <div class="icon-box blue">
                    <i class="fas fa-truck-fast"></i>
                </div>
            </div>
            <div class="admin-card-value text-primary">{{ $activeCount }}</div>
            <div class="admin-card-meta">
                <span>En route to destination</span>
                <span class="badge-green ms-auto" style="background: #eff6ff; color: #2563eb; border-color: #bfdbfe;"><i class="fas fa-route me-1"></i> Live</span>
            </div>
        </div>
    </div>
    
    <div class="col-12 col-sm-12 col-md-4">
        <div class="stat-card">
            <div class="admin-card-header">
                <span class="text-secondary fw-semibold">Delivered & Closed</span>
                <div class="icon-box green">
                    <i class="fas fa-check-double"></i>
                </div>
            </div>
            <div class="admin-card-value text-success">{{ $deliveredCount }}</div>
            <div class="admin-card-meta">
                <span>Proof of delivery verified</span>
                <span class="badge-green ms-auto"><i class="fas fa-check me-1"></i> Verified</span>
            </div>
        </div>
    </div>
</div>

<!-- Table Card -->
<div class="table-card mb-4">
    <div class="table-header">
        <div>
            <h3 class="table-header-title">Recent Consignments</h3>
            <p class="table-header-subtitle">Your latest dispatches and transit statuses</p>
        </div>
        <a href="{{ route('customer.shipments') }}" class="btn btn-sm btn-outline-secondary d-inline-flex align-items-center gap-1.5 px-3 py-1.5" style="border-radius: 8px; font-weight: 600;">
            View All Shipments <i class="fas fa-arrow-right" style="font-size: 0.7rem;"></i>
        </a>
    </div>
    
    <div class="table-responsive">
        <table class="table admin-table m-0 align-middle">
            <thead>
                <tr>
                    <th style="min-width: 140px; padding-left: 1.5rem;">Tracking ID</th>
                    <th style="min-width: 220px;">Destination Route</th>
                    <th style="min-width: 140px;">Booking Date</th>
                    <th style="min-width: 130px;">Current Status</th>
                    <th style="min-width: 110px; text-align: right; padding-right: 1.5rem;">Actions</th>
                </tr>
            </thead>
            <tbody>
                @forelse($recentShipments as $rs)
                <tr>
                    <td style="padding-left: 1.5rem;">
                        <span class="badge-code font-monospace fw-bold">{{ $rs->id }}</span>
                    </td>
                    <td>
                        <div class="d-flex align-items-center gap-2">
                            <i class="fas fa-location-dot text-danger" style="font-size: 0.85rem;"></i>
                            <span class="fw-bold text-dark" style="font-size: 0.88rem;">{{ $rs->destination }}</span>
                        </div>
                    </td>
                    <td class="text-secondary fw-medium" style="font-size: 0.825rem;">
                        <i class="far fa-calendar-alt text-muted me-1"></i>{{ $rs->created_at->format('M d, Y') }}
                    </td>
                    <td>
                        @if($rs->status === 'In Transit')
                            <span class="badge-status badge-status-transit"><i class="fas fa-truck-fast me-1"></i> In Transit</span>
                        @elseif($rs->status === 'Delivered')
                            <span class="badge-status badge-status-delivered"><i class="fas fa-check-circle me-1"></i> Delivered</span>
                        @elseif($rs->status === 'Delayed')
                            <span class="badge-status badge-status-delayed"><i class="fas fa-triangle-exclamation me-1"></i> Delayed</span>
                        @else
                            <span class="badge-status badge-status-pending"><i class="far fa-clock me-1"></i> {{ $rs->status }}</span>
                        @endif
                    </td>
                    <td class="text-end" style="padding-right: 1.5rem;">
                        <a href="{{ route('customer.track') }}?tracking_num={{ $rs->id }}" class="btn btn-sm btn-outline-primary d-inline-flex align-items-center gap-1.5 px-3 py-1 font-weight-bold" style="border-radius: 8px; font-weight: 600; font-size: 0.78rem;">
                            <i class="fas fa-crosshairs"></i> Track
                        </a>
                    </td>
                </tr>
                @empty
                <tr>
                    <td colspan="5" class="text-center py-5 text-secondary">
                        <i class="fas fa-box-open mb-2 text-muted" style="font-size: 2.2rem; opacity: 0.4;"></i>
                        <div class="fw-semibold">No recent consignments found.</div>
                        <p class="text-muted small mt-1 mb-3">Request a custom quote or book your first shipment to get real-time tracking.</p>
                        <a href="{{ route('customer.quote') }}" class="btn btn-sm btn-primary px-3 py-1.5 rounded-pill">
                            <i class="fas fa-plus-circle me-1"></i> Request Freight Quote
                        </a>
                    </td>
                </tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>
@endsection

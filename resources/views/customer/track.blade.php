@extends('layouts.customer')

@section('content')
<style>
    .track-search-card {
        background: #ffffff;
        border: 1px solid #e2e8f0;
        border-radius: 12px;
        padding: 1.5rem;
        margin-bottom: 2rem;
        box-shadow: 0 1px 3px rgba(0, 0, 0, 0.04);
    }
    
    .search-row {
        display: flex;
        gap: 1rem;
        align-items: center;
    }
    
    .search-input-wrapper {
        flex-grow: 1;
        position: relative;
    }
    
    .search-input-wrapper i {
        position: absolute;
        left: 1rem;
        top: 50%;
        transform: translateY(-50%);
        color: #64748b;
    }
    
    .search-input-wrapper input {
        width: 100%;
        background: #ffffff;
        border: 1px solid #cbd5e1;
        color: #0f172a !important;
        border-radius: 6px;
        padding: 0.75rem 1rem 0.75rem 2.5rem;
        outline: none;
        font-size: 0.95rem;
    }

    .search-input-wrapper input:focus {
        border-color: #2563eb;
        box-shadow: 0 0 0 3px rgba(37, 99, 235, 0.1);
    }
    
    .tracker-card {
        background: #ffffff;
        border: 1px solid #e2e8f0;
        border-radius: 12px;
        padding: 2rem;
        box-shadow: 0 1px 3px rgba(0, 0, 0, 0.04);
    }
    
    .tracker-header {
        display: flex;
        justify-content: space-between;
        align-items: center;
        border-bottom: 1px solid #e2e8f0;
        padding-bottom: 1.25rem;
        margin-bottom: 2rem;
        flex-wrap: wrap;
        gap: 1rem;
    }
    
    .tracker-id-block {
        display: flex;
        align-items: center;
        gap: 0.75rem;
        color: #0f172a !important;
        font-weight: 800;
        font-size: 1.4rem;
    }
    
    .status-capsule {
        border-radius: 12px;
        padding: 6px 14px;
        font-size: 0.85rem;
        font-weight: 600;
        display: inline-block;
    }
    .status-transit { background: rgba(59, 130, 246, 0.15); color: #2563eb; border: 1px solid rgba(59, 130, 246, 0.3); }
    .status-delivered { background: rgba(16, 185, 129, 0.15); color: #10b981; border: 1px solid rgba(16, 185, 129, 0.3); }
    .status-pending { background: #f1f5f9; color: #475569; border: 1px solid #cbd5e1; }
    .status-delayed { background: rgba(239, 68, 68, 0.15); color: #ef4444; border: 1px solid rgba(239, 68, 68, 0.3); }

    .est-date {
        color: #64748b;
        font-size: 0.9rem;
    }
    
    .vertical-timeline {
        display: flex;
        flex-direction: column;
        gap: 2rem;
        position: relative;
        padding-left: 2.5rem;
    }
    
    .vertical-timeline::before {
        content: '';
        position: absolute;
        left: 11px;
        top: 8px;
        bottom: 8px;
        width: 2px;
        background: #cbd5e1;
    }
    
    .timeline-node {
        position: relative;
    }
    
    .node-dot {
        position: absolute;
        left: -32px;
        top: 2px;
        width: 20px;
        height: 20px;
        border-radius: 50%;
        background: #f8fafc;
        border: 2px solid #cbd5e1;
        display: flex;
        align-items: center;
        justify-content: center;
    }
    
    .node-dot.completed {
        border-color: #10b981;
        background: #10b981;
        box-shadow: 0 0 8px rgba(16, 185, 129, 0.3);
    }
    
    .node-dot.active {
        border-color: #2563eb;
        background: #2563eb;
        box-shadow: 0 0 8px rgba(37, 99, 235, 0.3);
    }
    .node-dot.delayed {
        border-color: #ef4444;
        background: #ef4444;
        box-shadow: 0 0 8px rgba(239, 68, 68, 0.3);
    }
    
    .node-title {
        color: #0f172a !important;
        font-weight: 700;
        font-size: 1.05rem;
        margin: 0 0 0.25rem 0;
    }
    
    .node-time {
        color: #64748b !important;
        font-size: 0.8rem;
        margin-bottom: 0.5rem;
        display: block;
        font-weight: 500;
    }
    
    .node-desc {
        color: #475569 !important;
        font-size: 0.875rem;
        margin: 0;
        line-height: 1.4;
    }
    
    .right-card {
        background: #ffffff;
        border: 1px solid #e2e8f0;
        border-radius: 12px;
        padding: 1.5rem;
        margin-bottom: 1.5rem;
        box-shadow: 0 1px 3px rgba(0, 0, 0, 0.04);
    }
    
    .right-card-title {
        color: #0f172a !important;
        font-size: 1.15rem;
        font-weight: 700;
        margin-bottom: 1.25rem;
        border-bottom: 1px solid #e2e8f0;
        padding-bottom: 0.75rem;
    }
    
    .meta-row {
        display: flex;
        justify-content: space-between;
        margin-bottom: 0.85rem;
        font-size: 0.875rem;
    }
    .meta-row:last-child {
        margin-bottom: 0;
    }
    
    .meta-lbl {
        color: #64748b !important;
    }
    
    .meta-val {
        color: #0f172a !important;
        font-weight: 600;
    }
    
    .btn-white {
        background: #2563eb !important;
        color: #ffffff !important;
        border: none;
        padding: 0.65rem 1.5rem;
        border-radius: 6px;
        font-size: 0.875rem;
        font-weight: 600;
        display: inline-flex;
        align-items: center;
        gap: 0.5rem;
        cursor: pointer;
        box-shadow: 0 1px 3px rgba(37, 99, 235, 0.2);
    }
    .btn-white:hover {
        background: #1d4ed8 !important;
    }
</style>

<div class="page-header mb-4">
    <div>
        <h1 class="page-title">Track Shipment Status</h1>
        <div class="page-subtitle mt-1">Check real-time status updates set by dispatch administration.</div>
    </div>
</div>

<!-- Track search -->
<form action="{{ route('customer.track') }}" method="GET" class="track-search-card">
    <div class="search-row">
        <div class="search-input-wrapper">
            <i class="fas fa-search"></i>
            <input type="text" name="tracking_num" placeholder="Enter Shipment ID or AWB Tracking Number..." value="{{ request('tracking_num') }}" required>
        </div>
        <button type="submit" class="btn-white"><i class="fas fa-magnifying-glass me-1"></i> Track Status</button>
    </div>
</form>

@if($shipment)
<div class="row g-4">
    <!-- Status Timeline Column -->
    <div class="col-lg-7">
        <div class="tracker-card">
            <div class="tracker-header">
                <div>
                    <div class="tracker-id-block">
                        <i class="fas fa-box text-primary"></i>
                        <span>{{ $shipment['id'] }}</span>
                        @if($shipment['tracking_num'] && $shipment['tracking_num'] !== $shipment['id'])
                            <small class="text-secondary fs-6 fw-normal">({{ $shipment['tracking_num'] }})</small>
                        @endif
                    </div>
                    <div class="mt-2 text-dark fw-bold" style="font-size: 0.95rem;">
                        <i class="fas fa-map-marker-alt text-primary me-1"></i> {{ $shipment['origin'] }} 
                        <i class="fas fa-arrow-right mx-2 text-secondary" style="font-size: 0.8rem;"></i> 
                        <i class="fas fa-location-dot text-danger me-1"></i> {{ $shipment['destination'] }}
                    </div>
                    <span class="est-date mt-2 d-block">Estimated Arrival (ETA): <strong class="text-dark fw-bold">{{ $shipment['est_date'] }}</strong></span>
                </div>
                <div>
                    @if($shipment['status'] === 'In Transit')
                        <span class="status-capsule status-transit"><i class="fas fa-truck-fast me-1"></i> In Transit</span>
                    @elseif($shipment['status'] === 'Delivered')
                        <span class="status-capsule status-delivered"><i class="fas fa-check-circle me-1"></i> Delivered</span>
                    @elseif($shipment['status'] === 'Delayed')
                        <span class="status-capsule status-delayed"><i class="fas fa-exclamation-circle me-1"></i> Delayed</span>
                    @else
                        <span class="status-capsule status-pending"><i class="fas fa-clock me-1"></i> {{ $shipment['status'] }}</span>
                    @endif
                </div>
            </div>

            <!-- Admin Notice / Incident alert if delayed -->
            @if($shipment['status'] === 'Delayed' || $shipment['cause'])
            <div class="alert alert-warning mb-4 d-flex align-items-start gap-3" style="background: #fffbeeb0; border: 1px solid #fde68a; color: #b45309; border-radius: 8px;">
                <i class="fas fa-exclamation-triangle fs-4 mt-1 text-warning"></i>
                <div>
                    <strong class="d-block text-dark mb-1">Dispatch Notice / Delay Update</strong>
                    <span>{{ $shipment['cause'] ?: 'Shipment route delay logged by admin.' }}</span>
                    @if($shipment['delay_hours'])
                        <span class="d-block mt-1 small opacity-75">Estimated Delay Duration: {{ $shipment['delay_hours'] }}</span>
                    @endif
                </div>
            </div>
            @endif
            
            <h4 class="text-dark fw-bold mb-4 fs-5"><i class="fas fa-route text-secondary me-2"></i> Status Progress Timeline</h4>
            <div class="vertical-timeline">
                @foreach($shipment['timeline'] as $node)
                <div class="timeline-node">
                    <div class="node-dot {{ $node['status'] == 'completed' ? 'completed' : ($node['status'] == 'active' ? 'active' : ($node['status'] == 'delayed' ? 'delayed' : '')) }}">
                        @if($node['status'] == 'completed')
                            <i class="fas fa-check text-white" style="font-size: 0.55rem;"></i>
                        @elseif($node['status'] == 'active')
                            <i class="fas fa-circle text-white" style="font-size: 0.4rem;"></i>
                        @elseif($node['status'] == 'delayed')
                            <i class="fas fa-exclamation text-white" style="font-size: 0.55rem;"></i>
                        @endif
                    </div>
                    <div class="d-flex align-items-center gap-2">
                        <h4 class="node-title mb-0">{{ $node['title'] }}</h4>
                        @if($node['status'] == 'active')
                            <span class="badge bg-primary" style="font-size: 0.65rem; padding: 2px 6px;">CURRENT STAGE</span>
                        @elseif($node['status'] == 'delayed')
                            <span class="badge bg-danger" style="font-size: 0.65rem; padding: 2px 6px;">TRANSIT HOLD</span>
                        @endif
                    </div>
                    <span class="node-time"><i class="far fa-clock me-1"></i> {{ $node['time'] }}</span>
                    <p class="node-desc">{{ $node['desc'] }}</p>
                </div>
                @endforeach
            </div>
        </div>
    </div>
    
    <!-- Meta Details Column -->
    <div class="col-lg-5">
        <div class="right-card">
            <h3 class="right-card-title"><i class="fas fa-info-circle me-2 text-primary"></i> Consignment Details</h3>
            <div class="meta-row">
                <span class="meta-lbl">Shipment ID</span>
                <span class="meta-val">{{ $shipment['id'] }}</span>
            </div>
            <div class="meta-row">
                <span class="meta-lbl">Carrier / Network</span>
                <span class="meta-val">{{ $shipment['carrier'] }}</span>
            </div>
            <div class="meta-row">
                <span class="meta-lbl">Assigned Driver / Handler</span>
                <span class="meta-val">{{ $shipment['driver'] }}</span>
            </div>
            <div class="meta-row">
                <span class="meta-lbl">Service Priority</span>
                <span class="meta-val text-primary">{{ $shipment['priority'] }}</span>
            </div>
            <div class="meta-row">
                <span class="meta-lbl">Departure Date</span>
                <span class="meta-val">{{ $shipment['departure'] }}</span>
            </div>
            <div class="meta-row">
                <span class="meta-lbl">Estimated Arrival</span>
                <span class="meta-val text-success">{{ $shipment['est_date'] }}</span>
            </div>
            <div class="meta-row">
                <span class="meta-lbl">Cargo Weight</span>
                <span class="meta-val">{{ $shipment['weight'] }}</span>
            </div>
            <div class="meta-row">
                <span class="meta-lbl">Package Dimensions</span>
                <span class="meta-val">{{ $shipment['dimensions'] }}</span>
            </div>
        </div>

        <div class="right-card" style="background: #f8fafc;">
            <h4 class="text-dark fw-bold mb-2 fs-6"><i class="fas fa-shield-alt text-primary me-2"></i> Verified Dispatch Status</h4>
            <p class="text-secondary small mb-0" style="line-height: 1.5;">Status updates are directly maintained and verified by dispatch administration. If you have questions about your delivery, please contact our support desk with your Shipment ID.</p>
        </div>
    </div>
</div>
@else
<div class="tracker-card text-center py-5">
    <i class="fas fa-search-location text-secondary mb-3" style="font-size: 3rem; opacity: 0.5;"></i>
    <h3 class="text-dark fw-bold mb-2">No Shipment Found</h3>
    <p class="text-secondary" style="max-width: 500px; margin: 0 auto;">Please enter a valid Shipment ID or AWB Tracking Number in the search bar above to fetch current dispatch status reports.</p>
</div>
@endif
@endsection

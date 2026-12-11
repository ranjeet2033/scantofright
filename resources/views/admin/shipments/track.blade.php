@extends('layouts.admin')

@section('content')
<!-- Leaflet CSS -->
<link rel="stylesheet" href="https://unpkg.com/leaflet@1.9.4/dist/leaflet.css" crossorigin=""/>

<style>
    .track-card {
        background: var(--admin-card-bg);
        border: 1px solid var(--admin-border);
        border-radius: 12px;
        padding: 2rem;
    }
    
    .track-input-group {
        display: flex;
        gap: 1rem;
        margin-bottom: 2rem;
        flex-wrap: wrap;
    }
    
    .track-input-wrapper {
        flex-grow: 1;
        position: relative;
        min-width: 280px;
    }
    
    .track-input-wrapper i {
        position: absolute;
        left: 1.25rem;
        top: 50%;
        transform: translateY(-50%);
        color: var(--admin-text-secondary);
        font-size: 1.1rem;
    }
    
    .track-input-wrapper input {
        width: 100%;
        background: var(--admin-bg);
        border: 1px solid var(--admin-border);
        color: var(--admin-text-primary);
        border-radius: 8px;
        padding: 0.875rem 1rem 0.875rem 3rem;
        outline: none;
        font-size: 1rem;
    }
    
    .track-input-wrapper input:focus {
        border-color: rgba(255, 255, 255, 0.4);
    }
    
    .btn-track {
        background: #fff;
        color: #000;
        border: none;
        padding: 0.875rem 2rem;
        border-radius: 8px;
        font-weight: 600;
        font-size: 1rem;
        white-space: nowrap;
        cursor: pointer;
        display: inline-flex;
        align-items: center;
        justify-content: center;
    }
    
    .recent-track-title {
        color: var(--admin-text-secondary);
        font-size: 0.875rem;
        margin-bottom: 1rem;
    }
    
    .recent-track-badges {
        display: flex;
        gap: 0.75rem;
        flex-wrap: wrap;
    }
    
    .recent-track-badge {
        background: var(--admin-bg);
        border: 1px solid var(--admin-border);
        color: var(--admin-text-primary);
        padding: 0.4rem 1rem;
        border-radius: 20px;
        font-size: 0.75rem;
        font-weight: 600;
        cursor: pointer;
        transition: all 0.2s ease;
        text-decoration: none;
    }
    
    .recent-track-badge:hover {
        background: var(--admin-hover);
        border-color: rgba(255, 255, 255, 0.3);
    }

    /* Tracker layout styling */
    .tracker-card {
        background: var(--admin-card-bg);
        border: 1px solid var(--admin-border);
        border-radius: 12px;
        padding: 2rem;
    }
    .tracker-header {
        display: flex;
        justify-content: space-between;
        align-items: center;
        border-bottom: 1px solid var(--admin-border);
        padding-bottom: 1.5rem;
        margin-bottom: 2rem;
        flex-wrap: wrap;
        gap: 1rem;
    }
    .tracker-id-block {
        display: flex;
        align-items: center;
        gap: 0.75rem;
        font-size: 1.5rem;
        font-weight: 700;
        color: var(--admin-text-primary);
    }
    .status-capsule {
        background: rgba(59, 130, 246, 0.2);
        color: #3b82f6;
        border-radius: 12px;
        padding: 4px 12px;
        font-size: 0.8rem;
        font-weight: 700;
        text-transform: uppercase;
    }
    .vertical-timeline {
        position: relative;
        padding-left: 2rem;
    }
    .vertical-timeline::before {
        content: '';
        position: absolute;
        left: 5px;
        top: 8px;
        bottom: 8px;
        width: 2px;
        background: var(--admin-border);
    }
    .timeline-node {
        position: relative;
        margin-bottom: 2rem;
    }
    .timeline-node:last-child {
        margin-bottom: 0;
    }
    .node-dot {
        position: absolute;
        left: -24px;
        top: 4px;
        width: 14px;
        height: 14px;
        border-radius: 50%;
        background: var(--admin-border);
        border: 3px solid var(--admin-card-bg);
        z-index: 2;
        display: flex;
        align-items: center;
        justify-content: center;
    }
    .node-dot.completed {
        background: #10b981;
    }
    .node-dot.active {
        background: #3b82f6;
        box-shadow: 0 0 0 4px rgba(59, 130, 246, 0.3);
    }
    .node-dot.delayed {
        background: #ef4444;
        box-shadow: 0 0 0 4px rgba(239, 68, 68, 0.3);
    }
    .node-dot.pending {
        background: #334155;
        border-color: #64748b;
    }
    .node-title {
        font-size: 1rem;
        font-weight: 600;
        color: var(--admin-text-primary);
        margin: 0;
    }
    .node-time {
        font-size: 0.75rem;
        color: var(--admin-text-secondary);
        display: block;
        margin-top: 0.25rem;
    }
    .node-desc {
        font-size: 0.85rem;
        color: var(--admin-text-secondary);
        margin-top: 0.5rem;
    }
    .progress-bar-container {
        background: rgba(255, 255, 255, 0.08);
        border-radius: 999px;
        height: 10px;
        overflow: hidden;
        margin-top: 0.75rem;
        width: 100%;
    }
    .progress-bar-fill {
        height: 100%;
        border-radius: 999px;
        transition: width 0.4s ease;
    }
    .quick-update-box {
        background: var(--admin-card-bg);
        border: 1px solid var(--admin-border);
        border-radius: 12px;
        padding: 1.5rem;
        margin-bottom: 1.5rem;
    }
    .right-card {
        background: var(--admin-card-bg);
        border: 1px solid var(--admin-border);
        border-radius: 12px;
        padding: 1.5rem;
        margin-bottom: 1.5rem;
    }
    .right-card-title {
        color: var(--admin-text-primary);
        font-size: 1.1rem;
        font-weight: 600;
        margin-bottom: 1.25rem;
        border-bottom: 1px solid var(--admin-border);
        padding-bottom: 0.75rem;
    }
    .meta-row {
        display: flex;
        justify-content: space-between;
        font-size: 0.875rem;
        margin-bottom: 0.75rem;
        border-bottom: 1px solid rgba(255,255,255,0.02);
        padding-bottom: 0.5rem;
    }
    .meta-row:last-child {
        margin-bottom: 0;
        border-bottom: none;
    }
    .meta-lbl {
        color: var(--admin-text-secondary);
    }
    .meta-val {
        color: var(--admin-text-primary);
        font-weight: 600;
    }
</style>

<div class="page-header mb-4">
    <div>
        <h1 class="page-title d-flex align-items-center gap-2">
            <i class="far fa-paper-plane text-secondary"></i> Track Shipment
        </h1>
        <div class="page-subtitle mt-2">Search, monitor and update dispatch timelines in real-time across regional terminals</div>
    </div>
</div>

@if(session('success'))
    <div class="alert alert-success alert-dismissible fade show mb-4" role="alert" style="background: rgba(16, 185, 129, 0.15); border: 1px solid #10b981; color: #10b981; border-radius: 8px;">
        <i class="fas fa-check-circle me-2"></i> {{ session('success') }}
        <button type="button" class="btn-close btn-close-white" data-bs-dismiss="alert" aria-label="Close"></button>
    </div>
@endif

<div class="track-card mb-4">
    <form action="{{ route('admin.shipments.track') }}" method="GET">
        <div class="track-input-group">
            <div class="track-input-wrapper">
                <i class="fas fa-search"></i>
                <input type="text" name="tracking_num" placeholder="Enter tracking number or ID (e.g., TRK78901234)" value="{{ $trackingNum }}" required>
            </div>
            <button type="submit" class="btn-track">Track Shipment</button>
        </div>
    </form>
    
    <div>
        <div class="recent-track-title">Recent Shipment Dispatches</div>
        <div class="recent-track-badges">
            @foreach($recentTracks as $trackId)
            <a href="{{ route('admin.shipments.track', ['tracking_num' => $trackId]) }}" class="recent-track-badge">{{ $trackId }}</a>
            @endforeach
        </div>
    </div>
</div>

@if($trackingNum)
    @if($shipment)
    <div class="row g-4">
        <!-- Timeline Column -->
        <div class="col-lg-8">
            <!-- Quick Update Status & Progress Card -->
            <div class="quick-update-box mb-4">
                <div class="d-flex justify-content-between align-items-center mb-3 flex-wrap gap-2">
                    <div class="d-flex align-items-center gap-2">
                        <i class="fas fa-sliders-h text-primary"></i>
                        <h5 class="mb-0 fw-bold" style="color: var(--admin-text-primary);">Update Live Tracking Status & Progress</h5>
                    </div>
                    <a href="{{ route('admin.shipments.edit', ['id' => $shipment['id']]) }}" class="btn btn-sm btn-outline-secondary" style="border-color: var(--admin-border); color: var(--admin-text-primary);">
                        <i class="fas fa-edit me-1"></i> Full Edit Record
                    </a>
                </div>
                <form action="{{ route('admin.shipments.update', ['id' => $shipment['id']]) }}" method="POST">
                    @csrf
                    <input type="hidden" name="redirect_to" value="track">
                    <div class="row g-3">
                        <div class="col-md-4">
                            <label class="form-label" style="font-size: 0.8rem; color: var(--admin-text-secondary); margin-bottom: 4px;">Operational Status</label>
                            <select name="status" id="quickStatusSelect" class="form-select form-select-sm" style="background: var(--admin-bg); color: var(--admin-text-primary); border-color: var(--admin-border);" required>
                                <option value="Pending" {{ in_array($shipment['status'], ['Pending', 'draft']) ? 'selected' : '' }}>Pending</option>
                                <option value="Processing" {{ $shipment['status'] == 'Processing' ? 'selected' : '' }}>Processing</option>
                                <option value="Dispatched" {{ $shipment['status'] == 'Dispatched' ? 'selected' : '' }}>Dispatched</option>
                                <option value="In Transit" {{ in_array($shipment['status'], ['In Transit', 'on the way']) ? 'selected' : '' }}>In Transit</option>
                                <option value="Customs Clearance" {{ in_array($shipment['status'], ['Customs Clearance', 'customs']) ? 'selected' : '' }}>Customs Clearance</option>
                                <option value="Out for Delivery" {{ $shipment['status'] == 'Out for Delivery' ? 'selected' : '' }}>Out for Delivery</option>
                                <option value="Delivered" {{ in_array($shipment['status'], ['Delivered', 'completed']) ? 'selected' : '' }}>Delivered</option>
                                <option value="Delayed" {{ in_array($shipment['status'], ['Delayed', 'hold']) ? 'selected' : '' }}>Delayed</option>
                            </select>
                        </div>
                        <div class="col-md-4">
                            <div class="d-flex justify-content-between align-items-center mb-1">
                                <label class="form-label mb-0" style="font-size: 0.8rem; color: var(--admin-text-secondary);">Journey Progress</label>
                                <span id="progressValDisplay" class="fw-bold text-primary" style="font-size: 0.85rem;">{{ $shipment['progress'] }}%</span>
                            </div>
                            <input type="range" name="progress" id="quickProgressSlider" min="0" max="100" value="{{ $shipment['progress'] }}" class="form-range" style="accent-color: #3b82f6;">
                        </div>
                        <div class="col-md-4">
                            <label class="form-label" style="font-size: 0.8rem; color: var(--admin-text-secondary); margin-bottom: 4px;">Assigned Driver</label>
                            <select name="driver" class="form-select form-select-sm" style="background: var(--admin-bg); color: var(--admin-text-primary); border-color: var(--admin-border);">
                                @foreach($drivers as $d)
                                    <option value="{{ $d }}" {{ ($shipment['driver'] ?? '') == $d ? 'selected' : '' }}>{{ $d }}</option>
                                @endforeach
                            </select>
                        </div>
                    </div>

                    <!-- Delay Fields (conditionally shown if Delayed selected) -->
                    <div id="quickDelayRow" class="row g-3 mt-1" style="{{ $shipment['status'] == 'Delayed' ? '' : 'display: none;' }}">
                        <div class="col-md-4">
                            <label class="form-label" style="font-size: 0.8rem; color: #ef4444; margin-bottom: 4px;">Delay Duration (e.g. 12 hrs hold)</label>
                            <input type="text" name="delay_hours" class="form-control form-control-sm" style="background: var(--admin-bg); color: var(--admin-text-primary); border-color: #ef4444;" value="{{ $shipment['delay_hours'] }}" placeholder="e.g. 12 hrs">
                        </div>
                        <div class="col-md-8">
                            <label class="form-label" style="font-size: 0.8rem; color: #ef4444; margin-bottom: 4px;">Delay Cause Narrative</label>
                            <input type="text" name="cause" class="form-control form-control-sm" style="background: var(--admin-bg); color: var(--admin-text-primary); border-color: #ef4444;" value="{{ $shipment['cause'] }}" placeholder="e.g. Weather hold at transit port">
                        </div>
                    </div>

                    <div class="d-flex justify-content-end mt-3">
                        <button type="submit" class="btn btn-primary btn-sm px-4 fw-bold">
                            <i class="fas fa-check-circle me-1"></i> Update Status & Progress
                        </button>
                    </div>
                </form>
            </div>

            <!-- Tracker Timeline Card -->
            <div class="tracker-card">
                <div class="tracker-header">
                    <div style="flex: 1;">
                        <div class="d-flex justify-content-between align-items-center flex-wrap gap-2">
                            <div class="tracker-id-block">
                                <i class="fas fa-box text-secondary" style="font-size: 1.25rem;"></i>
                                <span>{{ $shipment['id'] }}</span>
                            </div>
                            <span class="status-capsule {{ strtolower($shipment['status']) == 'delayed' ? 'bg-danger text-white' : '' }}">{{ $shipment['status'] }}</span>
                        </div>
                        <div class="d-flex align-items-center gap-3 mt-2 flex-wrap">
                            <span class="est-date text-secondary" style="font-size: 0.85rem;">Estimated Arrival: <strong class="text-white">{{ $shipment['est_date'] }}</strong></span>
                            <span class="text-secondary" style="font-size: 0.85rem;">• Route: <strong class="text-white">{{ $shipment['origin'] }} &rarr; {{ $shipment['destination'] }}</strong></span>
                        </div>
                        <!-- Progress Bar -->
                        <div class="d-flex align-items-center gap-2 mt-2">
                            <div class="progress-bar-container" style="flex: 1;">
                                <div class="progress-bar-fill" style="width: {{ $shipment['progress'] }}%; background: {{ strtolower($shipment['status']) == 'delayed' ? '#ef4444' : (strtolower($shipment['status']) == 'delivered' ? '#10b981' : 'linear-gradient(90deg, #3b82f6, #60a5fa)') }};"></div>
                            </div>
                            <span class="badge {{ strtolower($shipment['status']) == 'delayed' ? 'bg-danger' : 'bg-primary' }}">{{ $shipment['progress'] }}% Complete</span>
                        </div>
                    </div>
                </div>
                
                <div class="vertical-timeline">
                    @foreach($shipment['timeline'] as $node)
                    <div class="timeline-node">
                        <div class="node-dot {{ $node['status'] == 'completed' ? 'completed' : ($node['status'] == 'active' ? 'active' : ($node['status'] == 'delayed' ? 'delayed' : 'pending')) }}">
                            @if($node['status'] == 'completed')
                                <i class="fas fa-check text-white" style="font-size: 0.5rem;"></i>
                            @elseif($node['status'] == 'active')
                                <i class="fas fa-circle text-white" style="font-size: 0.35rem;"></i>
                            @elseif($node['status'] == 'delayed')
                                <i class="fas fa-exclamation text-white" style="font-size: 0.5rem;"></i>
                            @endif
                        </div>
                        <div class="d-flex align-items-center gap-2">
                            <h4 class="node-title">{{ $node['title'] }}</h4>
                            @if($node['status'] == 'active')
                                <span class="badge bg-primary" style="font-size: 0.65rem; padding: 2px 6px;">CURRENT STAGE</span>
                            @elseif($node['status'] == 'delayed')
                                <span class="badge bg-danger" style="font-size: 0.65rem; padding: 2px 6px;">HOLD / DELAY</span>
                            @endif
                        </div>
                        <span class="node-time"><i class="far fa-clock"></i> {{ $node['time'] }}</span>
                        <p class="node-desc">{{ $node['desc'] }}</p>
                    </div>
                    @endforeach
                </div>
            </div>
        </div>
        
        <!-- Meta Details Column -->
        <div class="col-lg-4">
            <div class="right-card">
                <h3 class="right-card-title">Shipment Details</h3>
                <div class="meta-row">
                    <span class="meta-lbl">Client</span>
                    <span class="meta-val">{{ $shipment['client'] ?? 'Consignee' }}</span>
                </div>
                <div class="meta-row">
                    <span class="meta-lbl">Assigned Driver</span>
                    <span class="meta-val">{{ $shipment['carrier'] }}</span>
                </div>
                <div class="meta-row">
                    <span class="meta-lbl">Weight</span>
                    <span class="meta-val">{{ $shipment['weight'] }}</span>
                </div>
                <div class="meta-row">
                    <span class="meta-lbl">Dimensions</span>
                    <span class="meta-val">{{ $shipment['dimensions'] }}</span>
                </div>
                <div class="meta-row">
                    <span class="meta-lbl">Priority</span>
                    <span class="meta-val" style="color: #3b82f6;">{{ $shipment['priority'] }}</span>
                </div>
                @if($shipment['delay_hours'])
                <div class="meta-row">
                    <span class="meta-lbl" style="color: #ef4444;">Delay Status</span>
                    <span class="meta-val" style="color: #ef4444;">+{{ $shipment['delay_hours'] }} hrs</span>
                </div>
                @endif
                @if($shipment['cause'])
                <div class="meta-row">
                    <span class="meta-lbl" style="color: #ef4444;">Delay Cause</span>
                    <span class="meta-val" style="color: #ef4444;">{{ $shipment['cause'] }}</span>
                </div>
                @endif
            </div>
            
            <div class="right-card" style="padding: 0; overflow: hidden; border: 1px solid var(--admin-border); height: 250px;">
                <div id="shipmentMap" style="width: 100%; height: 100%;"></div>
            </div>
        </div>
    </div>
    @else
    <div class="tracker-card text-center py-5">
        <i class="fas fa-search-location text-secondary mb-3" style="font-size: 3rem; opacity: 0.5;"></i>
        <h3 class="text-dark fw-bold mb-2">Shipment Not Found</h3>
        <p class="text-secondary" style="max-width: 500px; margin: 0 auto;">No matching records found for tracking ID <strong class="text-dark">"{{ $trackingNum }}"</strong>. Please verify the ID and try again.</p>
    </div>
    @endif
@endif

@endsection

@section('scripts')
@if($trackingNum && $shipment)
<!-- Leaflet JS -->
<script src="https://unpkg.com/leaflet@1.9.4/dist/leaflet.js" crossorigin=""></script>
<script>
    document.addEventListener("DOMContentLoaded", function () {
        var lat = {{ $shipment['lat'] }};
        var lng = {{ $shipment['lng'] }};
        
        var map = L.map('shipmentMap', {
            zoomControl: false
        }).setView([lat, lng], 6);

        L.tileLayer('https://{s}.basemaps.cartocdn.com/dark_all/{z}/{x}/{y}{r}.png', {
            attribution: '&copy; CartoDB',
            subdomains: 'abcd',
            maxZoom: 20
        }).addTo(map);

        L.circleMarker([lat, lng], {
            radius: 8,
            fillColor: '#3b82f6',
            color: '#fff',
            weight: 1.5,
            fillOpacity: 1
        }).addTo(map).bindPopup("Current location of consignment");

        // Quick update interaction
        var statusSelect = document.getElementById('quickStatusSelect');
        var delayRow = document.getElementById('quickDelayRow');
        var slider = document.getElementById('quickProgressSlider');
        var display = document.getElementById('progressValDisplay');

        if (slider && display) {
            slider.addEventListener('input', function() {
                display.textContent = slider.value + '%';
            });
        }

        if (statusSelect) {
            statusSelect.addEventListener('change', function() {
                var s = statusSelect.value;
                if (s === 'Delayed') {
                    if (delayRow) delayRow.style.display = 'flex';
                } else {
                    if (delayRow) delayRow.style.display = 'none';
                }

                if (slider && display) {
                    if (s === 'Delivered') {
                        slider.value = 100;
                    } else if (s === 'Out for Delivery') {
                        if (parseInt(slider.value) < 90) slider.value = 90;
                    } else if (s === 'Customs Clearance') {
                        if (parseInt(slider.value) < 80) slider.value = 80;
                    } else if (s === 'In Transit') {
                        if (parseInt(slider.value) < 60) slider.value = 60;
                    } else if (s === 'Dispatched') {
                        if (parseInt(slider.value) < 40) slider.value = 40;
                    } else if (s === 'Processing') {
                        if (parseInt(slider.value) < 25) slider.value = 25;
                    }
                    display.textContent = slider.value + '%';
                }
            });
        }
    });
</script>
@endif
@endsection


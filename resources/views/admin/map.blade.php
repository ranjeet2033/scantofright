@extends('layouts.admin')

@section('content')
<!-- Leaflet CSS -->
<link rel="stylesheet" href="https://unpkg.com/leaflet@1.9.4/dist/leaflet.css" crossorigin=""/>

<style>
    .live-map-layout {
        display: flex;
        gap: 1.5rem;
        height: calc(100vh - 180px);
        min-height: 600px;
    }
    
    .map-sidebar {
        width: 320px;
        flex-shrink: 0;
        display: flex;
        flex-direction: column;
        gap: 1.5rem;
        overflow-y: auto;
    }
    
    .map-main {
        flex-grow: 1;
        display: flex;
        flex-direction: column;
        border: 1px solid rgba(255, 255, 255, 0.1);
        border-radius: 12px;
        overflow: hidden;
        background: #0b0f19;
    }
    
    .map-header-bar {
        padding: 0.75rem 1.5rem;
        border-bottom: 1px solid rgba(255, 255, 255, 0.1);
        display: flex;
        justify-content: space-between;
        align-items: center;
        background: rgba(255, 255, 255, 0.02);
    }
    
    .map-toggle-group {
        display: flex;
        border: 1px solid rgba(255,255,255,0.1);
        border-radius: 6px;
        overflow: hidden;
    }
    
    .map-toggle-btn {
        background: transparent;
        border: none;
        color: var(--admin-text-secondary);
        padding: 0.4rem 1.25rem;
        font-size: 0.85rem;
        font-weight: 600;
        cursor: pointer;
    }
    
    .map-toggle-btn.active {
        background: rgba(255,255,255,0.1);
        color: #fff;
    }
    
    #liveMapContainer {
        flex-grow: 1;
        position: relative;
    }
    
    /* Map Legend Overlay */
    .map-legend-overlay {
        position: absolute;
        bottom: 20px;
        right: 20px;
        background: rgba(11, 15, 25, 0.9);
        border: 1px solid rgba(255, 255, 255, 0.15);
        border-radius: 8px;
        padding: 1rem;
        z-index: 1000;
        width: 180px;
        pointer-events: none;
    }
    
    .legend-title {
        color: #fff;
        font-size: 0.75rem;
        font-weight: 700;
        text-transform: uppercase;
        margin-bottom: 0.5rem;
        letter-spacing: 0.5px;
    }
    
    .legend-row {
        display: flex;
        align-items: center;
        gap: 0.5rem;
        font-size: 0.75rem;
        color: var(--admin-text-secondary);
        margin-bottom: 0.35rem;
    }
    .legend-row:last-child {
        margin-bottom: 0;
    }
    
    .legend-dot {
        width: 8px;
        height: 8px;
        border-radius: 50%;
        display: inline-block;
    }
    
    .legend-icon {
        width: 12px;
        text-align: center;
        font-size: 0.7rem;
    }
    
    .sidebar-card {
        background: transparent;
        border: 1px solid rgba(255, 255, 255, 0.1);
        border-radius: 12px;
        padding: 1.25rem 1.5rem;
    }
    
    .sidebar-card-title {
        color: var(--admin-text-primary);
        font-size: 1.1rem;
        font-weight: 600;
        margin-bottom: 1.25rem;
        display: flex;
        align-items: center;
        gap: 0.5rem;
    }
    
    .search-input-wrapper {
        position: relative;
        margin-bottom: 1rem;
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
        font-size: 0.875rem;
    }
    
    .filter-section {
        border-bottom: 1px solid rgba(255, 255, 255, 0.05);
        padding-bottom: 1rem;
        margin-bottom: 1rem;
    }
    .filter-section:last-child {
        border-bottom: none;
        padding-bottom: 0;
        margin-bottom: 0;
    }
    
    .filter-section-header {
        display: flex;
        justify-content: space-between;
        align-items: center;
        color: var(--admin-text-primary);
        font-size: 0.85rem;
        font-weight: 600;
        margin-bottom: 0.75rem;
        cursor: pointer;
    }
    
    .pill-group {
        display: flex;
        flex-wrap: wrap;
        gap: 0.4rem;
    }
    
    .filter-pill {
        background: rgba(255, 255, 255, 0.05);
        color: var(--admin-text-secondary);
        font-size: 0.75rem;
        font-weight: 600;
        padding: 4px 10px;
        border-radius: 15px;
        cursor: pointer;
        border: 1px solid transparent;
        transition: all 0.2s ease;
    }
    
    .filter-pill.active {
        background: transparent;
        color: #fff;
        border-color: rgba(255, 255, 255, 0.3);
    }
    
    .detail-card {
        background: transparent;
        border: 1px solid rgba(255, 255, 255, 0.1);
        border-radius: 12px;
        padding: 0;
        display: flex;
        flex-direction: column;
        overflow: hidden;
    }
    
    .detail-tabs {
        display: flex;
        border-bottom: 1px solid rgba(255, 255, 255, 0.1);
    }
    
    .detail-tab-btn {
        flex: 1;
        background: transparent;
        border: none;
        color: var(--admin-text-secondary);
        padding: 0.75rem 1rem;
        font-size: 0.85rem;
        font-weight: 600;
        cursor: pointer;
        text-align: center;
    }
    
    .detail-tab-btn.active {
        color: var(--admin-text-primary);
        border-bottom: 2px solid #3b82f6;
        background: rgba(255, 255, 255, 0.02);
    }
    
    .detail-content {
        padding: 1.5rem;
        overflow-y: auto;
        max-height: 350px;
    }
    
    .detail-header-row {
        display: flex;
        justify-content: space-between;
        align-items: center;
        margin-bottom: 1rem;
    }
    
    .shipment-id-block {
        display: flex;
        align-items: center;
        gap: 0.5rem;
        color: var(--admin-text-primary);
        font-weight: 700;
        font-size: 1.1rem;
    }
    
    .status-capsule {
        border-radius: 12px;
        padding: 2px 10px;
        font-size: 0.75rem;
        font-weight: 600;
        display: inline-block;
        background: rgba(59, 130, 246, 0.2);
        color: #3b82f6;
    }
    
    .progress-wrapper {
        margin-bottom: 1.5rem;
    }
    
    .progress-label-row {
        display: flex;
        justify-content: space-between;
        font-size: 0.75rem;
        color: var(--admin-text-secondary);
        margin-bottom: 0.4rem;
    }
    
    .detail-timeline {
        display: flex;
        flex-direction: column;
        gap: 1.25rem;
        position: relative;
        margin-bottom: 1.5rem;
    }
    
    .detail-timeline::before {
        content: '';
        position: absolute;
        left: 5px;
        top: 8px;
        bottom: 8px;
        width: 1px;
        background: rgba(255, 255, 255, 0.1);
    }
    
    .timeline-node {
        display: flex;
        gap: 1rem;
        position: relative;
        padding-left: 1.5rem;
    }
    
    .timeline-dot {
        position: absolute;
        left: 2px;
        top: 5px;
        width: 8px;
        height: 8px;
        border-radius: 50%;
        background: #3b82f6;
    }
    
    .timeline-dot-end {
        background: var(--admin-text-secondary);
    }
    
    .node-label {
        color: var(--admin-text-secondary);
        font-size: 0.75rem;
        text-transform: uppercase;
        font-weight: 600;
    }
    
    .node-val {
        color: var(--admin-text-primary);
        font-size: 0.9rem;
        font-weight: 700;
    }
    
    .node-subval {
        color: var(--admin-text-secondary);
        font-size: 0.75rem;
    }
    
    .detail-meta-grid {
        display: grid;
        grid-template-columns: 1fr 1fr;
        gap: 1rem;
        border-top: 1px solid rgba(255, 255, 255, 0.05);
        padding-top: 1.25rem;
    }
    
    .meta-col {
        display: flex;
        flex-direction: column;
    }
    
    .meta-lbl {
        color: var(--admin-text-secondary);
        font-size: 0.75rem;
    }
    
    .meta-val {
        color: var(--admin-text-primary);
        font-size: 0.85rem;
        font-weight: 700;
    }
    
    .btn-outline {
        background: transparent;
        border: 1px solid rgba(255, 255, 255, 0.2);
        color: var(--admin-text-primary);
        padding: 0.4rem 1rem;
        border-radius: 6px;
        font-size: 0.85rem;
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
    
    /* Leaflet popup customization overrides */
    .leaflet-popup-content-wrapper {
        background: #0b0f19 !important;
        border: 1px solid rgba(255,255,255,0.15) !important;
        color: #fff !important;
        border-radius: 8px !important;
    }
    .leaflet-popup-tip {
        background: #0b0f19 !important;
        border: 1px solid rgba(255,255,255,0.15) !important;
    }
    .leaflet-popup-close-button {
        color: var(--admin-text-secondary) !important;
    }
</style>

<div class="page-header mb-4">
    <div>
        <h1 class="page-title">Live Shipment Map</h1>
        <div class="page-subtitle mt-1">Track all active shipments in real-time across global logistics networks</div>
    </div>
    <div class="d-flex gap-2 mt-3 mt-md-0">
        <button class="btn-white"><i class="fas fa-plus"></i> Add Vehicle</button>
        <button class="btn-white"><i class="fas fa-plus"></i> New Shipment</button>
    </div>
</div>

<div class="live-map-layout">
    <!-- Sidebar -->
    <div class="map-sidebar">
        <!-- Filters Card -->
        <div class="sidebar-card">
            <div class="sidebar-card-title">
                <i class="fas fa-filter text-secondary"></i> Filters
            </div>
            
            <div class="search-input-wrapper">
                <i class="fas fa-search"></i>
                <input type="text" placeholder="Search shipments...">
            </div>
            
            <!-- Status Collapsible -->
            <div class="filter-section">
                <div class="filter-section-header">
                    <span>Status</span>
                    <i class="fas fa-chevron-up"></i>
                </div>
                <div class="pill-group">
                    <span class="filter-pill active">In Transit</span>
                    <span class="filter-pill">Delivered</span>
                    <span class="filter-pill">Delayed</span>
                    <span class="filter-pill">Pending</span>
                    <span class="filter-pill">Returned</span>
                </div>
            </div>
            
            <!-- Transport Type Collapsible -->
            <div class="filter-section">
                <div class="filter-section-header">
                    <span>Transport Type</span>
                    <i class="fas fa-chevron-up"></i>
                </div>
                <div class="pill-group">
                    <span class="filter-pill">Air Freight</span>
                    <span class="filter-pill">Sea Freight</span>
                    <span class="filter-pill">Road Freight</span>
                    <span class="filter-pill">Rail Freight</span>
                </div>
            </div>
            
            <!-- Priority Collapsible -->
            <div class="filter-section">
                <div class="filter-section-header">
                    <span>Priority</span>
                    <i class="fas fa-chevron-up"></i>
                </div>
                <div class="pill-group">
                    <span class="filter-pill">Express</span>
                    <span class="filter-pill">Normal</span>
                    <span class="filter-pill">Economy</span>
                </div>
            </div>
        </div>
        
        <!-- Details Card -->
        <div class="detail-card">
            <div class="detail-tabs">
                <button class="detail-tab-btn">Shipment List</button>
                <button class="detail-tab-btn active">Details</button>
            </div>
            
            <div class="detail-content">
                @if($selected)
                <div class="detail-header-row">
                    <div class="shipment-id-block">
                        <i class="fas fa-box text-secondary" style="font-size: 0.95rem;"></i>
                        <span>{{ $selected->id }}</span>
                    </div>
                    <span class="status-capsule">{{ strtolower($selected->status) }}</span>
                </div>
                
                <div class="progress-wrapper">
                    <div class="progress-label-row">
                        <span>Progress</span>
                        <span>{{ $selected->status == 'Delivered' ? 100 : ($selected->status == 'Pending' ? 0 : 55) }}%</span>
                    </div>
                    <div class="progress" style="height: 6px; background: rgba(255,255,255,0.1);">
                        <div class="progress-bar" role="progressbar" style="width: {{ $selected->status == 'Delivered' ? 100 : ($selected->status == 'Pending' ? 0 : 55) }}%; background: #3b82f6;"></div>
                    </div>
                </div>
                
                <div class="detail-timeline">
                    <div class="timeline-node">
                        <span class="timeline-dot"></span>
                        <div>
                            <div class="node-label">Origin</div>
                            <div class="node-val">{{ $selected->origin }}</div>
                        </div>
                    </div>
                    <div class="timeline-node">
                        <span class="timeline-dot timeline-dot-end"></span>
                        <div>
                            <div class="node-label">Destination</div>
                            <div class="node-val">{{ $selected->destination }}</div>
                        </div>
                    </div>
                </div>
                
                <div class="detail-meta-grid">
                    <div class="meta-col">
                        <span class="meta-lbl">Carrier</span>
                        <span class="meta-val">{{ $selected->carrier ?: 'Unassigned' }}</span>
                    </div>
                    <div class="meta-col">
                        <span class="meta-lbl">Priority</span>
                        <span class="meta-val" style="color: #3b82f6;">{{ strtolower($selected->priority) }}</span>
                    </div>
                    <div class="meta-col">
                        <span class="meta-lbl">Departure</span>
                        <span class="meta-val">{{ $selected->departure ?: 'N/A' }}</span>
                    </div>
                    <div class="meta-col">
                        <span class="meta-lbl">Estimated Arrival</span>
                        <span class="meta-val">{{ $selected->est_date ?: 'N/A' }}</span>
                    </div>
                </div>
                @else
                <div class="text-center py-4 text-secondary">
                    <i class="fas fa-box-open d-block mb-2" style="font-size: 2rem; opacity: 0.5;"></i>
                    No active shipments found.
                </div>
                @endif
            </div>
        </div>
    </div>
    
    <!-- Map panel -->
    <div class="map-main">
        <div class="map-header-bar">
            <div class="map-toggle-group">
                <button class="map-toggle-btn active">All Shipments</button>
                <button class="map-toggle-btn">Clusters</button>
                <button class="map-toggle-btn">Routes</button>
            </div>
            
            <div class="d-flex align-items-center gap-3">
                <span class="text-secondary" style="font-size: 0.85rem; font-weight: 600;">{{ $shipments->count() }} shipments</span>
                <button class="btn-outline" onclick="location.reload();"><i class="fas fa-sync-alt"></i> Refresh</button>
            </div>
        </div>
        
        <div id="liveMapContainer">
            <div id="shipmentMap" style="width: 100%; height: 100%;"></div>
            
            <!-- Custom Legend Overlay -->
            <div class="map-legend-overlay">
                <div class="legend-title">Legend</div>
                <div class="legend-row">
                    <span class="legend-dot" style="background: #3b82f6;"></span>
                    <span>In Transit</span>
                </div>
                <div class="legend-row">
                    <span class="legend-dot" style="background: #10b981;"></span>
                    <span>Delivered</span>
                </div>
                <div class="legend-row">
                    <span class="legend-dot" style="background: #f59e0b;"></span>
                    <span>Delayed</span>
                </div>
                <div class="legend-row">
                    <span class="legend-dot" style="background: #8b5cf6;"></span>
                    <span>Pending</span>
                </div>
                <div class="legend-row">
                    <span class="legend-dot" style="background: #ef4444;"></span>
                    <span>Returned</span>
                </div>
                
                <div class="legend-title mt-3">Transport</div>
                <div class="legend-row">
                    <i class="fas fa-plane legend-icon text-secondary"></i>
                    <span>Air</span>
                </div>
                <div class="legend-row">
                    <i class="fas fa-ship legend-icon text-secondary"></i>
                    <span>Sea</span>
                </div>
                <div class="legend-row">
                    <i class="fas fa-truck legend-icon text-secondary"></i>
                    <span>Road</span>
                </div>
                <div class="legend-row">
                    <i class="fas fa-train legend-icon text-secondary"></i>
                    <span>Rail</span>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Leaflet JS -->
<script src="https://unpkg.com/leaflet@1.9.4/dist/leaflet.js" crossorigin=""></script>
<script>
    document.addEventListener("DOMContentLoaded", function () {
        // Initialize Leaflet Map centered on a wider scope
        var map = L.map('shipmentMap', {
            zoomControl: false // Hide zoom control to keep map extremely clean
        }).setView([20, 0], 2);

        // Add premium dark tile layer from CartoDB
        L.tileLayer('https://{s}.basemaps.cartocdn.com/dark_all/{z}/{x}/{y}{r}.png', {
            attribution: '&copy; CartoDB',
            subdomains: 'abcd',
            maxZoom: 20
        }).addTo(map);

        // Dynamic coordinates matching the legend colors
        var globalShipments = @json($mappedShipments);

        // Draw custom markers with clean border/glow matching the color
        globalShipments.forEach(function (s) {
            // Circle marker representing the node
            L.circleMarker([s.lat, s.lng], {
                radius: 8,
                fillColor: s.color,
                color: '#fff',
                weight: 1.5,
                fillOpacity: 1
            }).addTo(map).bindPopup(
                `<div style="font-family: inherit; font-size: 0.8rem; font-weight: 600;">
                    <div style="color: ${s.color}; font-weight: 700; margin-bottom: 0.25rem;">${s.id}</div>
                    <div>${s.text}</div>
                </div>`
            );
        });
    });
</script>
@endsection


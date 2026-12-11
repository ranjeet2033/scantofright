@extends('layouts.admin')

@section('content')


<div class="page-header mb-4">
    <div>
        <h1 class="page-title">Scheduled Deliveries</h1>
        <div class="page-subtitle mt-1">Track and schedule all customer orders for delivery via partner carriers</div>
    </div>
</div>

<!-- Stats Grid -->
<div class="row mb-4 g-3">
    <div class="col-md-6 col-xl-3">
        <div class="stat-card">
            <div class="stat-header">
                <p class="stat-title">Active Dispatches</p>
                <div class="stat-icon-wrapper text-secondary">
                    <i class="far fa-calendar-alt"></i>
                </div>
            </div>
            <h2 class="stat-value">{{ $totalScheduled }}</h2>
            <p class="stat-subtext"><span style="color: #10b981;">{{ $todayCount }} scheduled today</span></p>
        </div>
    </div>
    
    <div class="col-md-6 col-xl-3">
        <div class="stat-card">
            <div class="stat-header">
                <p class="stat-title">Weekly Projection</p>
                <div class="stat-icon-wrapper" style="color: #3b82f6; background: rgba(59, 130, 246, 0.1); border-color: rgba(59, 130, 246, 0.2);">
                    <i class="far fa-calendar"></i>
                </div>
            </div>
            <h2 class="stat-value">{{ $totalScheduled * 4 }}</h2>
            <p class="stat-subtext"><span class="trend-up"><i class="fas fa-arrow-up"></i> +12%</span> volume trend</p>
        </div>
    </div>
    
    <div class="col-md-6 col-xl-3">
        <div class="stat-card">
            <div class="stat-header">
                <p class="stat-title">API Sync SLA</p>
                <div class="stat-icon-wrapper" style="color: #10b981; background: rgba(16, 185, 129, 0.1); border-color: rgba(16, 185, 129, 0.2);">
                    <i class="fas fa-stopwatch"></i>
                </div>
            </div>
            <h2 class="stat-value mb-3">99.8%</h2>
            <div class="progress mb-2" style="height: 6px; background: rgba(255,255,255,0.1);">
                <div class="progress-bar" role="progressbar" style="width: 99.8%; background: #fff;"></div>
            </div>
        </div>
    </div>
    
    <div class="col-md-6 col-xl-3">
        <div class="stat-card">
            <div class="stat-header">
                <p class="stat-title">API Response Latency</p>
                <div class="stat-icon-wrapper" style="color: #f97316; background: rgba(249, 115, 22, 0.1); border-color: rgba(249, 115, 22, 0.2);">
                    <i class="far fa-clock"></i>
                </div>
            </div>
            <h2 class="stat-value">120ms</h2>
            <p class="stat-subtext"><span class="trend-up" style="color: #10b981;"><i class="fas fa-arrow-down"></i> -15ms</span> optimized</p>
        </div>
    </div>
</div>

<!-- Filters -->
<div class="filter-card">
    <div class="delivery-schedule-title">
        <i class="fas fa-filter text-secondary"></i> Delivery Schedule
    </div>
    <div class="search-row">
        <div class="search-input-wrapper">
            <i class="fas fa-search"></i>
            <input type="text" id="scheduleSearch" placeholder="Search by order ID, customer name, carrier, or AWB tracking ID...">
        </div>
    </div>
    <div class="select-row">
        <select id="filterStatus" class="filter-select">
            <option value="">All Statuses</option>
            <option value="in transit">In Transit</option>
            <option value="delayed">Delayed</option>
            <option value="delivered">Delivered</option>
        </select>
        <select id="filterPriority" class="filter-select">
            <option value="">All Priorities</option>
            <option value="high">High</option>
            <option value="medium">Medium</option>
            <option value="low">Low</option>
        </select>
    </div>
</div>

<div class="tabs-actions-row">
    <div class="tabs-container">
        <div class="tab-item active" data-tab-status="">All Deliveries ({{ count($deliveries) }})</div>
        <div class="tab-item" data-tab-status="in transit">In Transit</div>
        <div class="tab-item" data-tab-status="delayed">Delayed</div>
        <div class="tab-item" data-tab-status="delivered">Delivered</div>
    </div>
</div>

<!-- Table Card -->
<div class="table-card">
    <div class="table-header">
        <div class="d-flex align-items-center gap-2">
            <i class="fas fa-calendar-check text-primary"></i>
            <div>
                <h3 class="text-dark m-0 fw-bold" style="font-size: 1rem;">Scheduled Delivery Dispatches</h3>
                <p class="text-secondary m-0 mt-0.5" style="font-size: 0.8rem;">Monitor and manage real-time planned courier and freight deliveries</p>
            </div>
        </div>
        <span class="badge bg-light text-secondary border px-2.5 py-1">Dispatches Active</span>
    </div>

    <div class="table-responsive">
        <table class="table admin-table m-0 align-middle">
            <thead>
                <tr>
                    <th style="padding-left: 1.5rem; width: 120px;">Order ID</th>
                    <th style="min-width: 170px;">Customer</th>
                    <th style="min-width: 170px;">Destination Depot</th>
                    <th style="width: 130px;">Schedule Window</th>
                    <th style="width: 120px;">Status</th>
                    <th style="width: 100px;">Priority</th>
                    <th style="min-width: 150px;">Carrier Integration</th>
                    <th style="width: 80px;" class="text-end pe-4">Actions</th>
                </tr>
            </thead>
            <tbody>
                @foreach($deliveries as $d)
                <tr class="delivery-row"
                    data-client="{{ strtolower($d['client']) }}"
                    data-id="{{ strtolower($d['id']) }}"
                    data-status="{{ strtolower($d['status']) }}"
                    data-priority="{{ strtolower($d['priority']) }}"
                    data-carrier="{{ strtolower($d['carrier']) }}"
                    data-awb="{{ strtolower($d['awb']) }}">
                    <td style="padding-left: 1.5rem;">
                        <span class="badge-code font-monospace">
                            <i class="fas fa-barcode text-muted me-1"></i>{{ $d['id'] }}
                        </span>
                    </td>
                    <td>
                        <div class="d-flex align-items-center gap-2">
                            <div class="customer-avatar">
                                @php
                                    $parts = explode(' ', $d['client']);
                                    echo strtoupper(substr($parts[0], 0, 1) . substr($parts[1] ?? '', 0, 1));
                                @endphp
                            </div>
                            <div style="min-width: 0;">
                                <div class="text-dark fw-bold text-truncate" style="font-size: 0.85rem; max-width: 150px;">{{ $d['client'] }}</div>
                                <div class="text-secondary text-truncate" style="font-size: 0.72rem; max-width: 150px;"><i class="fas fa-phone-alt text-muted me-1"></i>{{ $d['phone'] }}</div>
                            </div>
                        </div>
                    </td>
                    <td>
                        <div class="text-dark d-flex align-items-center gap-1.5" style="font-size: 0.82rem;">
                            <i class="fas fa-location-dot text-danger" style="font-size: 0.8rem;"></i>
                            <span class="text-truncate" style="max-width: 180px;" title="{{ $d['address'] }}">{{ $d['address'] }}</span>
                        </div>
                    </td>
                    <td>
                        @php
                            $timeparts = explode(' ', $d['time']);
                        @endphp
                        <div class="fw-bold text-dark" style="font-size: 0.82rem;">{{ $timeparts[0] }}</div>
                        <div class="text-secondary small font-monospace" style="font-size: 0.7rem;">{{ $timeparts[1] ?? '' }} {{ $timeparts[2] ?? '' }} {{ $timeparts[3] ?? '' }}</div>
                    </td>
                    <td>
                        @if($d['status'] == 'in transit')
                            <span class="status-capsule status-transit"><i class="fas fa-truck-fast"></i> In Transit</span>
                        @elseif($d['status'] == 'delayed')
                            <span class="status-capsule status-delayed"><i class="fas fa-triangle-exclamation"></i> Delayed</span>
                        @else
                            <span class="status-capsule status-accepted"><i class="fas fa-check-circle"></i> Delivered</span>
                        @endif
                    </td>
                    <td>
                        @php $dp = strtolower($d['priority']); @endphp
                        @if($dp == 'high')
                            <span class="badge bg-danger text-white px-2 py-1" style="font-size: 0.7rem; border-radius: 6px;">HIGH</span>
                        @elseif($dp == 'medium')
                            <span class="badge bg-warning text-dark px-2 py-1" style="font-size: 0.7rem; border-radius: 6px;">MED</span>
                        @else
                            <span class="badge bg-success text-white px-2 py-1" style="font-size: 0.7rem; border-radius: 6px;">LOW</span>
                        @endif
                    </td>
                    <td>
                        <div class="text-dark fw-bold" style="font-size: 0.82rem;"><i class="fas fa-truck-ramp-box text-secondary me-1"></i>{{ $d['carrier'] }}</div>
                        <div class="text-secondary small font-monospace" style="font-size: 0.7rem;">{{ $d['awb'] }}</div>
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
</div>
@endsection

@section('scripts')
<script>
    document.addEventListener("DOMContentLoaded", function () {
        const scheduleSearch = document.getElementById("scheduleSearch");
        const filterStatus = document.getElementById("filterStatus");
        const filterPriority = document.getElementById("filterPriority");
        const tabItems = document.querySelectorAll(".tab-item");

        let activeStatusTab = "";

        // Master function to execute filtering on schedule directory table
        function filterDeliveries() {
            const query = scheduleSearch.value.toLowerCase().trim();
            const statusVal = filterStatus.value;
            const priorityVal = filterPriority.value;

            const rows = document.querySelectorAll(".delivery-row");

            rows.forEach(row => {
                const client = row.getAttribute("data-client");
                const id = row.getAttribute("data-id");
                const status = row.getAttribute("data-status");
                const priority = row.getAttribute("data-priority");
                const carrier = row.getAttribute("data-carrier");
                const awb = row.getAttribute("data-awb");

                const matchesSearch = !query || 
                                      client.includes(query) || 
                                      id.includes(query) || 
                                      carrier.includes(query) || 
                                      awb.includes(query);
                
                const matchesStatus = !statusVal || status === statusVal;
                const matchesPriority = !priorityVal || priority === priorityVal;

                let matchesTab = true;
                if (activeStatusTab === "in transit") {
                    matchesTab = (status === "in transit" || status === "in-transit");
                } else if (activeStatusTab === "delayed") {
                    matchesTab = (status === "delayed");
                } else if (activeStatusTab === "delivered") {
                    matchesTab = (status === "delivered");
                }

                if (matchesSearch && matchesStatus && matchesPriority && matchesTab) {
                    row.style.setProperty("display", "", "important");
                } else {
                    row.style.setProperty("display", "none", "important");
                }
            });
        }

        scheduleSearch.addEventListener("input", filterDeliveries);
        filterStatus.addEventListener("change", filterDeliveries);
        filterPriority.addEventListener("change", filterDeliveries);

        tabItems.forEach(tab => {
            tab.addEventListener("click", function () {
                tabItems.forEach(t => t.classList.remove("active"));
                tab.classList.add("active");
                activeStatusTab = tab.getAttribute("data-tab-status");
                filterDeliveries();
            });
        });
    });
</script>
@endsection


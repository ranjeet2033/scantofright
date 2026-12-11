@extends('layouts.admin')

@section('content')
<div class="page-header mb-4">
    <div>
        <h1 class="page-title">All Shipments</h1>
        <div class="page-subtitle mt-1">Manage, monitor, and track all freight shipments across your logistics network.</div>
    </div>
    <div class="d-flex gap-2 mt-3 mt-md-0">
        <button class="toolbar-btn" onclick="location.reload();"><i class="fas fa-sync-alt text-primary"></i> Refresh</button>
        <a href="{{ route('admin.shipments.create') }}" class="btn-white"><i class="fas fa-plus-circle me-1"></i> New Shipment</a>
    </div>
</div>

@if(session('success'))
    <div class="alert alert-success border-0 mb-4 text-white" style="background: #10b981;">
        <i class="fas fa-check-circle me-2"></i> {{ session('success') }}
    </div>
@endif

<!-- Stats Cards -->
<div class="row g-3 mb-4">
    <!-- Total Shipments -->
    <div class="col-6 col-xl-3">
        <div class="stat-card h-100 d-flex flex-column justify-content-between" style="padding: 1.15rem 1.25rem;">
            <div class="d-flex justify-content-between align-items-start mb-2">
                <div>
                    <span class="text-secondary fw-semibold small text-uppercase" style="font-size: 0.72rem; letter-spacing: 0.05em;">Total Shipments</span>
                    <div class="stat-value fw-bold text-dark fs-3 mt-1 mb-0">{{ $totalShipments }}</div>
                </div>
                <div class="icon-box blue" style="width: 38px; height: 38px; border-radius: 10px; font-size: 0.95rem;">
                    <i class="fas fa-boxes-stacked"></i>
                </div>
            </div>
            <div class="d-flex align-items-center gap-1.5 flex-wrap pt-2 border-top" style="border-color: #f1f5f9 !important;">
                <span class="badge bg-primary-subtle text-primary border border-primary-subtle px-2 py-0.5" style="font-size: 0.72rem; font-weight: 600;"><i class="fas fa-truck-fast me-1"></i>{{ $inTransitCount }} Live</span>
                <span class="badge bg-success-subtle text-success border border-success-subtle px-2 py-0.5" style="font-size: 0.72rem; font-weight: 600;"><i class="fas fa-check me-1"></i>{{ $deliveredCount }} Done</span>
                <span class="badge bg-warning-subtle text-warning border border-warning-subtle px-2 py-0.5" style="font-size: 0.72rem; font-weight: 600;"><i class="fas fa-clock me-1"></i>{{ $delayedCount }} Pending</span>
            </div>
        </div>
    </div>
    
    <!-- Total Weight -->
    <div class="col-6 col-xl-3">
        <div class="stat-card h-100 d-flex flex-column justify-content-between" style="padding: 1.15rem 1.25rem;">
            <div class="d-flex justify-content-between align-items-start mb-2">
                <div>
                    <span class="text-secondary fw-semibold small text-uppercase" style="font-size: 0.72rem; letter-spacing: 0.05em;">Total Weight</span>
                    <div class="stat-value fw-bold text-dark fs-3 mt-1 mb-0">{{ number_format($totalWeight) }} <span class="fs-6 text-muted fw-normal">kg</span></div>
                </div>
                <div class="icon-box blue" style="width: 38px; height: 38px; border-radius: 10px; font-size: 0.95rem;">
                    <i class="fas fa-cube"></i>
                </div>
            </div>
            <div class="text-secondary small pt-2 border-top d-flex justify-content-between align-items-center" style="border-color: #f1f5f9 !important; font-size: 0.78rem;">
                <span>Avg weight / shipment</span>
                <strong class="text-dark">{{ number_format($avgWeight) }} kg</strong>
            </div>
        </div>
    </div>
    
    <!-- Total Cargo Value -->
    <div class="col-6 col-xl-3">
        <div class="stat-card h-100 d-flex flex-column justify-content-between" style="padding: 1.15rem 1.25rem;">
            <div class="d-flex justify-content-between align-items-start mb-2">
                <div>
                    <span class="text-secondary fw-semibold small text-uppercase" style="font-size: 0.72rem; letter-spacing: 0.05em;">Total Cargo Value</span>
                    <div class="stat-value fw-bold text-dark fs-3 mt-1 mb-0">${{ number_format($totalValue) }}</div>
                </div>
                <div class="icon-box green" style="width: 38px; height: 38px; border-radius: 10px; font-size: 0.95rem;">
                    <i class="fas fa-dollar-sign"></i>
                </div>
            </div>
            <div class="text-secondary small pt-2 border-top d-flex justify-content-between align-items-center" style="border-color: #f1f5f9 !important; font-size: 0.78rem;">
                <span>Avg consignment</span>
                <strong class="text-dark">${{ number_format($avgValue) }}</strong>
            </div>
        </div>
    </div>
    
    <!-- Total Packages -->
    <div class="col-6 col-xl-3">
        <div class="stat-card h-100 d-flex flex-column justify-content-between" style="padding: 1.15rem 1.25rem;">
            <div class="d-flex justify-content-between align-items-start mb-2">
                <div>
                    <span class="text-secondary fw-semibold small text-uppercase" style="font-size: 0.72rem; letter-spacing: 0.05em;">Total Packages</span>
                    <div class="stat-value fw-bold text-dark fs-3 mt-1 mb-0">{{ number_format($totalItems) }}</div>
                </div>
                <div class="icon-box" style="width: 38px; height: 38px; border-radius: 10px; font-size: 0.95rem; background: #f5f3ff; color: #7c3aed; border: 1px solid #ddd6fe;">
                    <i class="fas fa-box-open"></i>
                </div>
            </div>
            <div class="text-secondary small pt-2 border-top d-flex justify-content-between align-items-center" style="border-color: #f1f5f9 !important; font-size: 0.78rem;">
                <span>Avg items / shipment</span>
                <strong class="text-dark">{{ number_format($avgItems) }}</strong>
            </div>
        </div>
    </div>
</div>

<!-- List Layout Table Card -->
<div class="table-card mb-4" id="shipmentListViewCard">
    <!-- Header Row -->
    <div class="p-3.5 px-4 border-bottom bg-white d-flex flex-wrap justify-content-between align-items-center gap-3" style="border-color: #e2e8f0 !important; padding: 1.15rem 1.5rem;">
        <div>
            <div class="d-flex align-items-center gap-2">
                <div class="icon-box blue" style="width: 34px; height: 34px; border-radius: 8px; font-size: 0.9rem;">
                    <i class="fas fa-boxes-stacked"></i>
                </div>
                <h3 class="m-0 text-dark fw-bold" style="font-size: 1.1rem;">Active Shipment Master Registry</h3>
                <span class="badge bg-light text-secondary border ms-2" id="shipmentCountBadge" style="font-size: 0.75rem;">Total: {{ $totalShipments }} Shipments</span>
            </div>
            <p class="text-secondary small m-0 mt-1">Real-time status across domestic and global logistics network</p>
        </div>

        <div class="d-flex align-items-center gap-2">
            <button class="btn btn-sm btn-outline-secondary d-inline-flex align-items-center gap-1.5 px-3 py-1.5" id="exportCsvBtn" style="border-radius: 8px; font-weight: 600; font-size: 0.82rem;">
                <i class="fas fa-file-excel text-success"></i> Export CSV
            </button>
            <div class="btn-group btn-group-sm" role="group">
                <button type="button" class="btn btn-outline-secondary active px-2.5" id="listViewBtn" title="List View"><i class="fas fa-list"></i></button>
                <button type="button" class="btn btn-outline-secondary px-2.5" id="gridViewBtn" title="Grid View"><i class="fas fa-th-large"></i></button>
            </div>
        </div>
    </div>

    <!-- Status Tabs Bar -->
    <div class="px-4 py-2.5 bg-white border-bottom d-flex align-items-center gap-2 flex-wrap" style="border-color: #f1f5f9 !important;">
        <span class="text-secondary small fw-semibold me-2" style="font-size: 0.75rem; text-transform: uppercase; letter-spacing: 0.04em;">Filter Status:</span>
        <div class="tabs-container d-flex flex-wrap gap-1.5 m-0">
            <div class="tab-item active" data-tab-status="">All ({{ $totalShipments }})</div>
            <div class="tab-item" data-tab-status="in transit">In Transit ({{ $inTransitCount }})</div>
            <div class="tab-item" data-tab-status="delivered">Delivered ({{ $deliveredCount }})</div>
            <div class="tab-item" data-tab-status="delayed,pending">Delayed / Pending ({{ $delayedCount }})</div>
        </div>
    </div>

    <!-- Integrated Action Toolbar (100% Full-Width) -->
    <div class="p-3 bg-light border-bottom" style="border-color: #e2e8f0 !important;">
        <div class="row g-2 align-items-center">
            <!-- Search Input -->
            <div class="col-12 col-md-6 col-lg-6">
                <div class="search-input-wrapper position-relative">
                    <i class="fas fa-search position-absolute top-50 start-0 translate-middle-y ms-3 text-muted" style="font-size: 0.85rem;"></i>
                    <input type="text" id="shipmentSearch" class="form-control form-control-sm ps-5 bg-white border" placeholder="Search shipments by ID, client, origin, destination, tracking..." style="border-radius: 8px; font-size: 0.825rem; padding-top: 0.5rem; padding-bottom: 0.5rem; border-color: #cbd5e1 !important;">
                </div>
            </div>

            <!-- Filter Mode -->
            <div class="col-6 col-md-3 col-lg-3">
                <select id="filterType" class="form-select form-select-sm bg-white" style="border-radius: 8px; font-size: 0.825rem; border-color: #cbd5e1;">
                    <option value="">All Freight Modes</option>
                    <option value="road">Road Freight</option>
                    <option value="air">Air Cargo</option>
                    <option value="sea">Ocean / Sea</option>
                    <option value="rail">Rail Cargo</option>
                </select>
            </div>

            <!-- Filter Priority -->
            <div class="col-6 col-md-3 col-lg-3">
                <select id="filterPriority" class="form-select form-select-sm bg-white" style="border-radius: 8px; font-size: 0.825rem; border-color: #cbd5e1;">
                    <option value="">All Priorities</option>
                    <option value="standard">Standard Priority</option>
                    <option value="express">Express Priority</option>
                    <option value="economy">Economy Priority</option>
                </select>
            </div>
        </div>
    </div>

    <div class="table-responsive">
        <table class="table admin-table m-0 align-middle" id="shipmentTable">
            <thead>
                <tr>
                    <th style="width: 40px; padding-left: 1.25rem;"><input type="checkbox" id="selectAllCheckbox" class="form-check-input"></th>
                    <th style="width: 130px;">Shipment ID</th>
                    <th style="min-width: 160px;">Customer Client</th>
                    <th style="min-width: 170px;">Route Details</th>
                    <th style="width: 120px;">Departure</th>
                    <th style="width: 120px;">Est. Arrival</th>
                    <th style="width: 125px;">Status</th>
                    <th style="width: 115px;">Mode</th>
                    <th style="width: 100px;">Priority</th>
                    <th style="width: 100px;" class="text-end pe-4">Actions</th>
                </tr>
            </thead>
            <tbody>
                @foreach($shipments as $shipment)
                <tr class="shipment-row" 
                    data-search="{{ strtolower($shipment['id'] . ' ' . $shipment['tracking_num'] . ' ' . $shipment['client'] . ' ' . $shipment['origin'] . ' ' . $shipment['destination'] . ' ' . $shipment['type'] . ' ' . $shipment['priority'] . ' ' . $shipment['status']) }}"
                    data-client="{{ strtolower($shipment['client']) }}" 
                    data-origin="{{ strtolower($shipment['origin']) }}" 
                    data-destination="{{ strtolower($shipment['destination']) }}" 
                    data-id="{{ strtolower($shipment['id']) }}" 
                    data-tracking="{{ strtolower($shipment['tracking_num']) }}" 
                    data-status="{{ strtolower($shipment['status']) }}" 
                    data-type="{{ strtolower($shipment['type']) }}" 
                    data-priority="{{ strtolower($shipment['priority']) }}">
                    <td style="padding-left: 1.25rem;"><input type="checkbox" class="form-check-input shipment-checkbox"></td>
                    <td>
                        <span class="badge-code font-monospace">
                            <i class="fas fa-barcode text-muted me-1"></i>{{ $shipment['id'] }}
                        </span>
                        <div class="text-secondary small font-monospace mt-0.5" style="font-size: 0.7rem;">{{ $shipment['tracking_num'] }}</div>
                    </td>
                    <td>
                        <div class="d-flex align-items-center gap-2">
                            <div class="customer-avatar">
                                @php
                                    $cParts = explode(' ', $shipment['client']);
                                    echo strtoupper(substr($cParts[0], 0, 1) . substr($cParts[1] ?? '', 0, 1));
                                @endphp
                            </div>
                            <div class="text-dark fw-bold text-truncate" style="font-size: 0.85rem; max-width: 140px;">{{ $shipment['client'] }}</div>
                        </div>
                    </td>
                    <td>
                        <div class="d-flex flex-column gap-1" style="max-width: 200px;">
                            <div class="d-flex align-items-center gap-1.5 text-truncate" title="{{ $shipment['origin'] }}">
                                <span class="badge bg-success-subtle text-success border border-success-subtle px-1.5 py-0.5 rounded" style="font-size: 0.65rem; font-weight: 700;">FROM</span>
                                <span class="text-dark fw-semibold text-truncate" style="font-size: 0.8rem;">{{ $shipment['origin'] }}</span>
                            </div>
                            <div class="d-flex align-items-center gap-1.5 text-truncate" title="{{ $shipment['destination'] }}">
                                <span class="badge bg-danger-subtle text-danger border border-danger-subtle px-1.5 py-0.5 rounded" style="font-size: 0.65rem; font-weight: 700;">TO</span>
                                <span class="text-secondary text-truncate" style="font-size: 0.8rem;">{{ $shipment['destination'] }}</span>
                            </div>
                        </div>
                    </td>
                    <td class="text-secondary small font-monospace">{{ $shipment['departure'] }}</td>
                    <td class="text-success fw-bold small font-monospace"><i class="far fa-clock me-1"></i>{{ $shipment['eta'] }}</td>
                    <td>
                        @php $sst = strtolower($shipment['status']); @endphp
                        @if($sst == 'in transit' || $sst == 'in-transit')
                            <span class="status-capsule status-transit"><i class="fas fa-truck-fast"></i> In Transit</span>
                        @elseif($sst == 'delivered')
                            <span class="status-capsule status-accepted"><i class="fas fa-check-circle"></i> Delivered</span>
                        @elseif($sst == 'delayed')
                            <span class="status-capsule status-delayed"><i class="fas fa-exclamation-triangle"></i> Delayed</span>
                        @else
                            <span class="status-capsule status-pending"><i class="far fa-clock"></i> {{ $shipment['status'] }}</span>
                        @endif
                    </td>
                    <td>
                        @php
                            $m = strtolower($shipment['type']);
                            $bClass = 'badge-freight-road';
                            $icon = 'fa-truck';
                            if (str_contains($m, 'air')) { $bClass = 'badge-freight-air'; $icon = 'fa-plane'; }
                            elseif (str_contains($m, 'sea')) { $bClass = 'badge-freight-sea'; $icon = 'fa-ship'; }
                            elseif (str_contains($m, 'rail')) { $bClass = 'badge-freight-rail'; $icon = 'fa-train'; }
                        @endphp
                        <span class="badge-freight {{ $bClass }}">
                            <i class="fas {{ $icon }}"></i> {{ $shipment['type'] }}
                        </span>
                    </td>
                    <td>
                        @php $p = strtolower($shipment['priority']); @endphp
                        @if($p == 'express')
                            <span class="badge bg-danger text-white px-2 py-1" style="font-size: 0.7rem; border-radius: 6px;"><i class="fas fa-bolt me-1"></i>Express</span>
                        @elseif($p == 'standard')
                            <span class="badge bg-primary text-white px-2 py-1" style="font-size: 0.7rem; border-radius: 6px;"><i class="fas fa-shield me-1"></i>Standard</span>
                        @else
                            <span class="badge bg-success text-white px-2 py-1" style="font-size: 0.7rem; border-radius: 6px;"><i class="fas fa-leaf me-1"></i>Economy</span>
                        @endif
                    </td>
                    <td class="text-end pe-4">
                        <div class="dropdown">
                            <button class="btn btn-sm btn-light border dropdown-toggle" type="button" data-bs-toggle="dropdown" aria-expanded="false" style="border-radius: 6px; font-size: 0.78rem;">
                                Options
                            </button>
                            <ul class="dropdown-menu dropdown-menu-end shadow-sm" style="background: #ffffff; border-color: #e2e8f0;">
                                <li>
                                    <a class="dropdown-item" href="{{ route('admin.shipments.track', ['tracking_num' => $shipment['id']]) }}">
                                        <i class="fas fa-search-location me-2 text-primary"></i> Track Status
                                    </a>
                                </li>
                                <li>
                                    <a class="dropdown-item" href="{{ route('admin.shipments.edit', ['id' => $shipment['id']]) }}">
                                        <i class="fas fa-edit me-2 text-secondary"></i> Edit Details
                                    </a>
                                </li>
                            </ul>
                        </div>
                    </td>
                </tr>
                @endforeach
            </tbody>
        </table>
    </div>
    
    <div class="p-3 d-flex flex-column flex-sm-row justify-content-between align-items-center gap-2 text-secondary border-top table-manager-footer" style="border-color: #e2e8f0 !important; font-size: 0.85rem;">
        <span id="showingText" class="table-showing-info">Showing 1 to {{ count($shipments) }} of {{ count($shipments) }} shipments</span>
        <div class="d-flex align-items-center gap-1.5 table-pagination-controls" id="shipmentPagination"></div>
    </div>
</div>

<!-- Grid Layout Container (Hidden by default) -->
<div id="shipmentGridView" class="row g-3 d-none mb-4">
    @foreach($shipments as $shipment)
    <div class="col-md-6 col-xl-4 grid-shipment-card" 
        data-search="{{ strtolower($shipment['id'] . ' ' . $shipment['tracking_num'] . ' ' . $shipment['client'] . ' ' . $shipment['origin'] . ' ' . $shipment['destination'] . ' ' . $shipment['type'] . ' ' . $shipment['priority'] . ' ' . $shipment['status']) }}"
        data-client="{{ strtolower($shipment['client']) }}" 
        data-origin="{{ strtolower($shipment['origin']) }}" 
        data-destination="{{ strtolower($shipment['destination']) }}" 
        data-id="{{ strtolower($shipment['id']) }}" 
        data-tracking="{{ strtolower($shipment['tracking_num']) }}" 
        data-status="{{ strtolower($shipment['status']) }}" 
        data-type="{{ strtolower($shipment['type']) }}" 
        data-priority="{{ strtolower($shipment['priority']) }}">
        <div class="admin-card-container p-3" style="height: 100%;">
            <div class="d-flex justify-content-between align-items-center mb-3">
                <div>
                    <span class="fw-bold text-dark fs-5">{{ $shipment['id'] }}</span>
                    <div class="text-secondary small">{{ $shipment['tracking_num'] }}</div>
                </div>
                <span class="priority-badge priority-{{ strtolower($shipment['priority']) }}">{{ $shipment['priority'] }}</span>
            </div>
            <div class="text-secondary mb-2" style="font-size: 0.85rem;">Client: <strong class="text-dark">{{ $shipment['client'] }}</strong></div>
            <div class="d-flex justify-content-between align-items-center mb-3" style="font-size: 0.85rem; gap: 0.5rem; background: #f8fafc; padding: 0.75rem; border-radius: 8px;">
                <div style="flex: 1;">
                    <div class="text-dark fw-bold text-truncate">{{ $shipment['origin'] }}</div>
                    <div class="text-secondary" style="font-size: 0.75rem;">Origin</div>
                </div>
                <i class="fas fa-arrow-right text-primary"></i>
                <div class="text-end" style="flex: 1;">
                    <div class="text-dark fw-bold text-truncate">{{ $shipment['destination'] }}</div>
                    <div class="text-secondary" style="font-size: 0.75rem;">Destination</div>
                </div>
            </div>
            <div class="d-flex justify-content-between align-items-center pt-2" style="border-top: 1px solid #e2e8f0; font-size: 0.85rem;">
                <span class="status-capsule">
                    @if(strtolower($shipment['status']) == 'in transit' || strtolower($shipment['status']) == 'in-transit')
                        <i class="fas fa-truck-fast text-primary"></i> In Transit
                    @elseif(strtolower($shipment['status']) == 'delivered')
                        <i class="fas fa-check-circle text-success"></i> Delivered
                    @elseif(strtolower($shipment['status']) == 'delayed')
                        <i class="fas fa-exclamation-triangle text-danger"></i> Delayed
                    @else
                        <i class="far fa-clock text-secondary"></i> {{ $shipment['status'] }}
                    @endif
                </span>
                <div>
                    <a href="{{ route('admin.shipments.edit', ['id' => $shipment['id']]) }}" class="btn btn-sm btn-outline-primary me-1"><i class="fas fa-edit"></i> Edit</a>
                    <a href="{{ route('admin.shipments.track', ['tracking_num' => $shipment['id']]) }}" class="btn btn-sm btn-primary"><i class="fas fa-search-location"></i> Track</a>
                </div>
            </div>
        </div>
    </div>
    @endforeach
</div>

@endsection

@section('scripts')
<script>
    document.addEventListener("DOMContentLoaded", function () {
        const searchInput = document.getElementById("shipmentSearch");
        const filterToggleBtn = document.getElementById("filterToggleBtn");
        const filterPanel = document.getElementById("filterPanel");
        const filterStatus = document.getElementById("filterStatus");
        const filterType = document.getElementById("filterType");
        const filterPriority = document.getElementById("filterPriority");
        const selectAllCheckbox = document.getElementById("selectAllCheckbox");
        const shipmentCheckboxes = document.querySelectorAll(".shipment-checkbox");
        const exportCsvBtn = document.getElementById("exportCsvBtn");
        
        // Views Layout buttons
        const listViewBtn = document.getElementById("listViewBtn");
        const gridViewBtn = document.getElementById("gridViewBtn");
        const shipmentListViewCard = document.getElementById("shipmentListViewCard");
        const shipmentGridView = document.getElementById("shipmentGridView");

        // Filter toggle sliding panel
        if (filterToggleBtn) {
            filterToggleBtn.addEventListener("click", function() {
                filterPanel.classList.toggle("d-none");
                filterToggleBtn.classList.toggle("active");
            });
        }

        // Select all table checkboxes logic
        if (selectAllCheckbox) {
            selectAllCheckbox.addEventListener("change", function () {
                shipmentCheckboxes.forEach(chk => {
                    chk.checked = selectAllCheckbox.checked;
                });
            });
        }

        // Initialize TableManager for dynamic search, multi-filters & pagination
        TableManager.init({
            table: '#shipmentTable',
            search: '#shipmentSearch',
            filters: [
                { selector: '#filterType', attr: 'data-type' },
                { selector: '#filterPriority', attr: 'data-priority' }
            ],
            tabs: {
                selector: '.tab-item',
                attr: 'data-tab-status',
                activeClass: 'active'
            },
            pageSize: 10,
            itemLabel: 'shipments',
            paginationContainer: '#shipmentPagination',
            showingText: '#showingText',
            gridCards: '.grid-shipment-card'
        });

        // Layout Toggling logic
        if (listViewBtn && gridViewBtn) {
            listViewBtn.addEventListener("click", function () {
                listViewBtn.classList.add("active");
                gridViewBtn.classList.remove("active");
                shipmentListViewCard.classList.remove("d-none");
                shipmentGridView.classList.add("d-none");
            });

            gridViewBtn.addEventListener("click", function () {
                gridViewBtn.classList.add("active");
                listViewBtn.classList.remove("active");
                shipmentGridView.classList.remove("d-none");
                shipmentListViewCard.classList.add("d-none");
            });
        }

        // CSV Export Logic
        if (exportCsvBtn) {
            exportCsvBtn.addEventListener("click", function () {
                let csv = [];
                const rows = document.querySelectorAll("#shipmentTable tr");
                
                for (let i = 0; i < rows.length; i++) {
                    if (rows[i].style.display === "none") continue;
                    
                    let row = [], cols = rows[i].querySelectorAll("td, th");
                    
                    for (let j = 1; j < cols.length - 1; j++) {
                        let cleanText = cols[j].innerText.replace(/(\r\n|\n|\r)/gm, " ").trim();
                        row.push('"' + cleanText + '"');
                    }
                    
                    csv.push(row.join(","));
                }

                const csvFile = new Blob([csv.join("\n")], { type: "text/csv" });
                const downloadLink = document.createElement("a");
                downloadLink.download = `shipments-export-${new Date().toISOString().slice(0,10)}.csv`;
                downloadLink.href = window.URL.createObjectURL(csvFile);
                downloadLink.style.display = "none";
                document.body.appendChild(downloadLink);
                downloadLink.click();
                document.body.removeChild(downloadLink);
            });
        }
    });
</script>
@endsection

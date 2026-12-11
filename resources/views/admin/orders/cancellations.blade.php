@extends('layouts.admin')

@section('content')


<div class="page-header mb-4">
    <div>
        <h1 class="page-title">Order Cancellations</h1>
        <div class="page-subtitle mt-1">Manage and process customer order cancellation requests</div>
    </div>
    <div class="d-flex gap-2 mt-3 mt-md-0">
        <button class="btn-outline" id="exportCsvBtn"><i class="fas fa-download text-secondary"></i> Export CSV</button>
    </div>
</div>

<!-- Stats Grid -->
<div class="row mb-4 g-3">
    <div class="col-md-6 col-xl-3">
        <div class="stat-card">
            <div class="stat-header">
                <p class="stat-title">Total Cancellations</p>
                <div class="stat-icon-wrapper" style="color: #ef4444; background: rgba(239, 68, 68, 0.1); border-color: rgba(239, 68, 68, 0.2);">
                    <i class="far fa-times-circle"></i>
                </div>
            </div>
            <h2 class="stat-value">{{ $totalCancellations }}</h2>
            <p class="stat-subtext"><span class="trend-badge trend-up">+8%</span> from last month</p>
        </div>
    </div>
    
    <div class="col-md-6 col-xl-3">
        <div class="stat-card">
            <div class="stat-header">
                <p class="stat-title">Pending Review</p>
                <div class="stat-icon-wrapper" style="color: #eab308; background: rgba(234, 179, 8, 0.1); border-color: rgba(234, 179, 8, 0.2);">
                    <i class="far fa-clock"></i>
                </div>
            </div>
            <h2 class="stat-value">{{ $pendingCount }}</h2>
            <p class="stat-subtext">Requires attention</p>
        </div>
    </div>
    
    <div class="col-md-6 col-xl-3">
        <div class="stat-card">
            <div class="stat-header">
                <p class="stat-title">Cancellation Rate</p>
                <div class="stat-icon-wrapper" style="color: #3b82f6; background: rgba(59, 130, 246, 0.1); border-color: rgba(59, 130, 246, 0.2);">
                    <i class="fas fa-chart-bar"></i>
                </div>
            </div>
            <h2 class="stat-value">{{ $cancellationRate }}</h2>
            <p class="stat-subtext">Of total orders</p>
        </div>
    </div>
    
    <div class="col-md-6 col-xl-3">
        <div class="stat-card">
            <div class="stat-header">
                <p class="stat-title">Total Value</p>
                <div class="stat-icon-wrapper" style="color: #3b82f6; background: rgba(59, 130, 246, 0.1); border-color: rgba(59, 130, 246, 0.2);">
                    <i class="fas fa-dollar-sign"></i>
                </div>
            </div>
            <h2 class="stat-value">{{ $totalValue }}</h2>
            <p class="stat-subtext">Refund exposures</p>
        </div>
    </div>
</div>

<!-- Mini progress status row -->
<div class="row g-3 mini-progress-row">
    <div class="col-md-6 col-xl-2" style="flex: 1;">
        <div class="mini-progress-card">
            <div class="mini-card-header">
                <span>Pending Review</span>
                <span class="mini-card-value">{{ $pendingCount }}</span>
            </div>
            <div class="mini-card-bar">
                <div class="mini-card-fill" style="width: {{ $totalCancellations > 0 ? ($pendingCount / $totalCancellations) * 100 : 0 }}%; background: #f59e0b;"></div>
            </div>
        </div>
    </div>
    <div class="col-md-6 col-xl-2" style="flex: 1;">
        <div class="mini-progress-card">
            <div class="mini-card-header">
                <span>Approved</span>
                <span class="mini-card-value">{{ $approvedCount }}</span>
            </div>
            <div class="mini-card-bar">
                <div class="mini-card-fill" style="width: {{ $totalCancellations > 0 ? ($approvedCount / $totalCancellations) * 100 : 0 }}%; background: #10b981;"></div>
            </div>
        </div>
    </div>
    <div class="col-md-6 col-xl-2" style="flex: 1;">
        <div class="mini-progress-card">
            <div class="mini-card-header">
                <span>Processing</span>
                <span class="mini-card-value">{{ $processingCount }}</span>
            </div>
            <div class="mini-card-bar">
                <div class="mini-card-fill" style="width: {{ $totalCancellations > 0 ? ($processingCount / $totalCancellations) * 100 : 0 }}%; background: #3b82f6;"></div>
            </div>
        </div>
    </div>
    <div class="col-md-6 col-xl-2" style="flex: 1;">
        <div class="mini-progress-card">
            <div class="mini-card-header">
                <span>Completed</span>
                <span class="mini-card-value">{{ $completedCount }}</span>
            </div>
            <div class="mini-card-bar">
                <div class="mini-card-fill" style="width: {{ $totalCancellations > 0 ? ($completedCount / $totalCancellations) * 100 : 0 }}%; background: var(--admin-text-secondary);"></div>
            </div>
        </div>
    </div>
    <div class="col-md-6 col-xl-2" style="flex: 1;">
        <div class="mini-progress-card">
            <div class="mini-card-header">
                <span>Denied</span>
                <span class="mini-card-value">{{ $deniedCount }}</span>
            </div>
            <div class="mini-card-bar">
                <div class="mini-card-fill" style="width: {{ $totalCancellations > 0 ? ($deniedCount / $totalCancellations) * 100 : 0 }}%; background: #ef4444;"></div>
            </div>
        </div>
    </div>
</div>

<h3 class="cancellation-requests-title">Cancellation Requests</h3>
<p class="cancellation-requests-subtitle">View and manage customer order cancellation requests</p>

<!-- Filters -->
<div class="filter-card">
    <div class="search-row">
        <div class="search-input-wrapper">
            <i class="fas fa-search"></i>
            <input type="text" id="cancellationSearch" placeholder="Search by cancellation ID, order ID, or customer name...">
        </div>
        <select id="filterStatus" class="filter-select">
            <option value="">All Statuses</option>
            <option value="pending review">Pending Review</option>
            <option value="processing">Processing</option>
            <option value="completed">Completed</option>
            <option value="approved">Approved</option>
            <option value="denied">Denied</option>
        </select>
    </div>
</div>

<!-- Table Card -->
<div class="table-card">
    <div class="table-header">
        <div class="d-flex align-items-center gap-2">
            <i class="fas fa-ban text-danger"></i>
            <div>
                <h3 class="text-dark m-0 fw-bold" style="font-size: 1rem;">Order Cancellation Requests</h3>
                <p class="text-secondary m-0 mt-0.5" style="font-size: 0.8rem;">Review customer cancellation claims, refund requests, and approval status</p>
            </div>
        </div>
        <span class="badge bg-light text-secondary border px-2.5 py-1">Disputes Monitored</span>
    </div>

    <div class="table-responsive">
        <table class="table admin-table m-0 align-middle" id="cancellationTable">
            <thead>
                <tr>
                    <th style="width: 40px; padding-left: 1.25rem;"><input type="checkbox" class="form-check-input"></th>
                    <th style="width: 130px;">Cancellation ID</th>
                    <th style="min-width: 170px;">Customer</th>
                    <th style="min-width: 160px;">Items Affected</th>
                    <th style="min-width: 160px;">Reason</th>
                    <th style="width: 130px;">Status</th>
                    <th style="width: 110px;">Refund Value</th>
                    <th style="width: 120px;">Time Elapsed</th>
                    <th style="width: 100px;" class="text-end pe-4">Actions</th>
                </tr>
            </thead>
            <tbody>
                @foreach($cancellations as $c)
                <tr class="cancellation-row"
                    data-client="{{ strtolower($c['client']) }}"
                    data-id="{{ strtolower($c['id']) }}"
                    data-order="{{ strtolower($c['order_id']) }}"
                    data-status="{{ strtolower($c['status']) }}">
                    <td style="padding-left: 1.25rem;"><input type="checkbox" class="form-check-input"></td>
                    <td>
                        <span class="badge-code font-monospace">
                            <i class="fas fa-ban text-danger me-1"></i>{{ $c['id'] }}
                        </span>
                        <div class="text-secondary small font-monospace mt-0.5" style="font-size: 0.7rem;">{{ $c['order_id'] }}</div>
                    </td>
                    <td>
                        <div class="d-flex align-items-center gap-2">
                            <div class="customer-avatar">
                                @php
                                    $parts = explode(' ', $c['client']);
                                    echo strtoupper(substr($parts[0], 0, 1) . substr($parts[1] ?? '', 0, 1));
                                @endphp
                            </div>
                            <div style="min-width: 0;">
                                <div class="text-dark fw-bold text-truncate" style="font-size: 0.85rem; max-width: 150px;">{{ $c['client'] }}</div>
                                <div class="text-secondary text-truncate" style="font-size: 0.72rem; max-width: 150px;"><i class="far fa-envelope text-muted me-1"></i>{{ $c['email'] }}</div>
                            </div>
                        </div>
                    </td>
                    <td>
                        <div class="text-dark fw-bold text-truncate" style="font-size: 0.82rem; max-width: 160px;" title="{{ $c['items'] }}">{{ explode(',', $c['items'])[0] }}</div>
                        <div class="text-secondary small" style="font-size: 0.72rem;">{{ $c['items_count'] }} items</div>
                    </td>
                    <td class="text-secondary small" style="max-width: 180px; white-space: nowrap; overflow: hidden; text-overflow: ellipsis;" title="{{ $c['reason'] }}">{{ $c['reason'] }}</td>
                    <td>
                        @php $cst = strtolower($c['status']); @endphp
                        @if($cst == 'pending review' || $cst == 'pending')
                            <span class="status-capsule status-pending"><i class="far fa-clock"></i> Pending</span>
                        @elseif($cst == 'approved')
                            <span class="status-capsule status-accepted"><i class="far fa-check-circle"></i> Approved</span>
                        @elseif($cst == 'processing')
                            <span class="status-capsule status-transit"><i class="fas fa-sync-alt fa-spin"></i> Processing</span>
                        @elseif($cst == 'completed')
                            <span class="status-capsule status-accepted"><i class="fas fa-check-double"></i> Completed</span>
                        @else
                            <span class="status-capsule status-rejected"><i class="far fa-times-circle"></i> Denied</span>
                        @endif
                    </td>
                    <td class="text-dark fw-bold font-monospace">{{ $c['value'] }}</td>
                    <td class="text-secondary small font-monospace">{{ $c['time'] }}</td>
                    <td class="text-end pe-4">
                        <div class="d-flex align-items-center justify-content-end gap-2">
                            <button class="btn btn-sm btn-light border px-2 py-1 text-primary" title="View Details" style="border-radius: 6px;">
                                <i class="far fa-eye"></i>
                            </button>
                            <button class="btn btn-sm btn-light border px-2 py-1 text-danger" title="Review Dispute" style="border-radius: 6px;">
                                <i class="fas fa-gavel"></i>
                            </button>
                        </div>
                    </td>
                </tr>
                @endforeach
            </tbody>
        </table>
    </div>
    
    <div class="table-footer">
        <span class="text-secondary small" id="showingText">Showing {{ count($cancellations) }} cancellations</span>
        <div class="d-flex gap-2">
            <button class="btn btn-sm btn-outline-secondary px-3" style="border-radius: 6px;">Previous</button>
            <button class="btn btn-sm btn-primary px-3" style="border-radius: 6px;">1</button>
            <button class="btn btn-sm btn-outline-secondary px-3" style="border-radius: 6px;">Next</button>
        </div>
    </div>
</div>
@endsection

@section('scripts')
<script>
    document.addEventListener("DOMContentLoaded", function () {
        const cancellationSearch = document.getElementById("cancellationSearch");
        const filterStatus = document.getElementById("filterStatus");
        const exportCsvBtn = document.getElementById("exportCsvBtn");

        function filterCancellations() {
            const query = cancellationSearch.value.toLowerCase().trim();
            const statusVal = filterStatus.value;
            const rows = document.querySelectorAll(".cancellation-row");
            let visibleCount = 0;

            rows.forEach(row => {
                const client = row.getAttribute("data-client");
                const id = row.getAttribute("data-id");
                const order = row.getAttribute("data-order");
                const status = row.getAttribute("data-status");

                const matchesSearch = !query || client.includes(query) || id.includes(query) || order.includes(query);
                const matchesStatus = !statusVal || status === statusVal;

                if (matchesSearch && matchesStatus) {
                    row.style.setProperty("display", "", "important");
                    visibleCount++;
                } else {
                    row.style.setProperty("display", "none", "important");
                }
            });

            document.getElementById("showingText").innerText = `Showing ${visibleCount} of ${rows.length} cancellations`;
        }

        cancellationSearch.addEventListener("input", filterCancellations);
        filterStatus.addEventListener("change", filterCancellations);

        // CSV Export functionality
        exportCsvBtn.addEventListener("click", function () {
            let csv = [];
            const rows = document.querySelectorAll("#cancellationTable tr");
            
            for (let i = 0; i < rows.length; i++) {
                if (rows[i].style.display === "none") continue;
                
                let row = [], cols = rows[i].querySelectorAll("td, th");
                
                for (let j = 1; j < cols.length - 1; j++) {
                    let cleanText = cols[j].innerText.replace(/(\r\n|\n|\r)/gm, " ").trim();
                    row.push('"' + cleanText + '"');
                }
                
                csv.push(row.join(","));
            }

            // Download trigger
            const csvFile = new Blob([csv.join("\n")], { type: "text/csv" });
            const downloadLink = document.createElement("a");
            downloadLink.download = `cancellations-export-${new Date().toISOString().slice(0,10)}.csv`;
            downloadLink.href = window.URL.createObjectURL(csvFile);
            downloadLink.style.display = "none";
            document.body.appendChild(downloadLink);
            downloadLink.click();
            document.body.removeChild(downloadLink);
        });
    });
</script>
@endsection


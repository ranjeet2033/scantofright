@extends('layouts.admin')

@section('content')


<div class="page-header mb-4">
    <div>
        <h1 class="page-title">Returns Management</h1>
        <div class="page-subtitle mt-1">Process and track product returns and refunds</div>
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
                <p class="stat-title">Total Returns</p>
                <div class="stat-icon-wrapper" style="color: #3b82f6; background: rgba(59, 130, 246, 0.1); border-color: rgba(59, 130, 246, 0.2);">
                    <i class="fas fa-box"></i>
                </div>
            </div>
            <h2 class="stat-value">{{ $totalReturns }}</h2>
            <p class="stat-subtext"><span class="trend-up"><i class="fas fa-arrow-up"></i> +12%</span> from last month</p>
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
                <p class="stat-title">Processing</p>
                <div class="stat-icon-wrapper" style="color: #10b981; background: rgba(16, 185, 129, 0.1); border-color: rgba(16, 185, 129, 0.2);">
                    <i class="fas fa-sync-alt"></i>
                </div>
            </div>
            <h2 class="stat-value">{{ $processingCount }}</h2>
            <p class="stat-subtext">In progress</p>
        </div>
    </div>
    
    <div class="col-md-6 col-xl-3">
        <div class="stat-card">
            <div class="stat-header">
                <p class="stat-title">Total Refund Exposure</p>
                <div class="stat-icon-wrapper" style="color: #3b82f6; background: rgba(59, 130, 246, 0.1); border-color: rgba(59, 130, 246, 0.2);">
                    <i class="fas fa-dollar-sign"></i>
                </div>
            </div>
            <h2 class="stat-value">{{ $totalValue }}</h2>
            <p class="stat-subtext">Potential refunds</p>
        </div>
    </div>
</div>

<!-- Table Card -->
<div class="table-card">
    <div class="table-header">
        <div class="d-flex align-items-center gap-2">
            <i class="fas fa-rotate-left text-primary"></i>
            <div>
                <h3 class="text-dark m-0 fw-bold" style="font-size: 1rem;">Customer Return Requests</h3>
                <p class="text-secondary m-0 mt-0.5" style="font-size: 0.8rem;">Review and process reverse logistics & return shipments</p>
            </div>
        </div>
        <span class="badge bg-light text-secondary border px-2.5 py-1">Reverse Logistics</span>
    </div>
    
    <div class="table-responsive">
        <table class="table admin-table m-0 align-middle" id="returnsTable">
            <thead>
                <tr>
                    <th style="padding-left: 1.5rem; width: 130px;">Return ID</th>
                    <th style="min-width: 170px;">Customer</th>
                    <th style="min-width: 160px;">Returned Items</th>
                    <th style="min-width: 150px;">Reason</th>
                    <th style="width: 130px;">Status</th>
                    <th style="width: 110px;">Value</th>
                    <th style="width: 120px;">Date Requested</th>
                    <th style="width: 80px;" class="text-end pe-4">Actions</th>
                </tr>
            </thead>
            <tbody>
                @foreach($returns as $r)
                <tr class="return-row"
                    data-client="{{ strtolower($r['client']) }}"
                    data-id="{{ strtolower($r['id']) }}"
                    data-order="{{ strtolower($r['order_id']) }}"
                    data-status="{{ strtolower($r['status']) }}">
                    <td style="padding-left: 1.5rem;">
                        <span class="badge-code font-monospace">
                            <i class="fas fa-rotate-left text-muted me-1"></i>{{ $r['id'] }}
                        </span>
                        <div class="text-secondary small font-monospace mt-0.5" style="font-size: 0.7rem;">{{ $r['order_id'] }}</div>
                    </td>
                    <td>
                        <div class="d-flex align-items-center gap-2">
                            <div class="customer-avatar">
                                @php
                                    $parts = explode(' ', $r['client']);
                                    echo strtoupper(substr($parts[0], 0, 1) . substr($parts[1] ?? '', 0, 1));
                                @endphp
                            </div>
                            <div style="min-width: 0;">
                                <div class="text-dark fw-bold text-truncate" style="font-size: 0.85rem; max-width: 150px;">{{ $r['client'] }}</div>
                                <div class="text-secondary text-truncate" style="font-size: 0.72rem; max-width: 150px;"><i class="far fa-envelope text-muted me-1"></i>{{ $r['email'] }}</div>
                            </div>
                        </div>
                    </td>
                    <td class="text-dark" style="max-width: 180px; white-space: nowrap; overflow: hidden; text-overflow: ellipsis;" title="{{ $r['items'] }}">
                        <span class="badge bg-light text-dark border px-2 py-1"><i class="fas fa-box text-secondary me-1"></i>{{ $r['items'] }}</span>
                    </td>
                    <td class="text-dark" style="font-size: 0.82rem;">{{ $r['reason'] }}</td>
                    <td>
                        @php $rst = strtolower($r['status']); @endphp
                        @if($rst == 'pending review' || $rst == 'pending')
                            <span class="status-capsule status-pending"><i class="far fa-clock"></i> Pending</span>
                        @elseif($rst == 'approved')
                            <span class="status-capsule status-accepted"><i class="far fa-check-circle"></i> Approved</span>
                        @elseif($rst == 'processing')
                            <span class="status-capsule status-transit"><i class="fas fa-sync-alt fa-spin"></i> Processing</span>
                        @elseif($rst == 'completed')
                            <span class="status-capsule status-accepted"><i class="fas fa-check-double"></i> Completed</span>
                        @else
                            <span class="status-capsule status-rejected"><i class="far fa-times-circle"></i> Rejected</span>
                        @endif
                    </td>
                    <td class="text-dark fw-bold font-monospace">{{ $r['value'] }}</td>
                    <td class="text-secondary small font-monospace">{{ $r['date'] }}</td>
                    <td class="text-end pe-4">
                        <button class="btn btn-sm btn-light border px-2 py-1 text-secondary" style="border-radius: 6px;">
                            <i class="fas fa-chevron-right"></i>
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
        const returnSearch = document.getElementById("returnSearch");
        const filterStatus = document.getElementById("filterStatus");
        const exportCsvBtn = document.getElementById("exportCsvBtn");

        function filterReturns() {
            const query = returnSearch.value.toLowerCase().trim();
            const statusVal = filterStatus.value;
            const rows = document.querySelectorAll(".return-row");

            rows.forEach(row => {
                const client = row.getAttribute("data-client");
                const id = row.getAttribute("data-id");
                const order = row.getAttribute("data-order");
                const status = row.getAttribute("data-status");

                const matchesSearch = !query || client.includes(query) || id.includes(query) || order.includes(query);
                const matchesStatus = !statusVal || status === statusVal;

                if (matchesSearch && matchesStatus) {
                    row.style.setProperty("display", "", "important");
                } else {
                    row.style.setProperty("display", "none", "important");
                }
            });
        }

        returnSearch.addEventListener("input", filterReturns);
        filterStatus.addEventListener("change", filterReturns);

        // CSV Export functionality
        exportCsvBtn.addEventListener("click", function () {
            let csv = [];
            const rows = document.querySelectorAll("#returnsTable tr");
            
            for (let i = 0; i < rows.length; i++) {
                if (rows[i].style.display === "none") continue;
                
                let row = [], cols = rows[i].querySelectorAll("td, th");
                
                for (let j = 0; j < cols.length - 1; j++) {
                    let cleanText = cols[j].innerText.replace(/(\r\n|\n|\r)/gm, " ").trim();
                    row.push('"' + cleanText + '"');
                }
                
                csv.push(row.join(","));
            }

            // Download trigger
            const csvFile = new Blob([csv.join("\n")], { type: "text/csv" });
            const downloadLink = document.createElement("a");
            downloadLink.download = `returns-export-${new Date().toISOString().slice(0,10)}.csv`;
            downloadLink.href = window.URL.createObjectURL(csvFile);
            downloadLink.style.display = "none";
            document.body.appendChild(downloadLink);
            downloadLink.click();
            document.body.removeChild(downloadLink);
        });
    });
</script>
@endsection


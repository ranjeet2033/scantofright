@extends('layouts.admin')

@section('content')
<div class="page-header mb-4">
    <div>
        <h1 class="page-title">All Orders</h1>
        <div class="page-subtitle mt-1">Manage, search, and track all customer freight and dispatch orders</div>
    </div>
    <div class="d-flex gap-2 mt-3 mt-md-0">
        <button class="btn btn-outline-secondary d-inline-flex align-items-center gap-1.5" id="exportCsvBtn" style="border-radius: 8px; font-weight: 600; font-size: 0.85rem;"><i class="fas fa-download text-secondary"></i> Export CSV</button>
    </div>
</div>

<!-- Stats Grid -->
<div class="row mb-4 g-3">
    <div class="col-md-6 col-xl-2" style="flex: 1; min-width: 150px;">
        <div class="stat-card">
            <div class="stat-header">
                <p class="stat-title">Total Orders</p>
                <div class="stat-icon-wrapper" style="color: #10b981; background: rgba(16, 185, 129, 0.1); border-color: rgba(16, 185, 129, 0.2);">
                    <i class="far fa-clock"></i>
                </div>
            </div>
            <h2 class="stat-value text-dark">{{ $totalOrders }}</h2>
            <p class="stat-subtext"><span class="text-success fw-bold"><i class="fas fa-arrow-up"></i> +12%</span> from last month</p>
        </div>
    </div>
    
    <div class="col-md-6 col-xl-2" style="flex: 1; min-width: 150px;">
        <div class="stat-card">
            <div class="stat-header">
                <p class="stat-title">In Transit</p>
                <div class="stat-icon-wrapper" style="color: #3b82f6; background: rgba(59, 130, 246, 0.1); border-color: rgba(59, 130, 246, 0.2);">
                    <i class="fas fa-shipping-fast"></i>
                </div>
            </div>
            <h2 class="stat-value text-primary">{{ $inTransitCount }}</h2>
            <p class="stat-subtext"><span class="text-success fw-bold"><i class="fas fa-arrow-up"></i> +5%</span> from yesterday</p>
        </div>
    </div>
    
    <div class="col-md-6 col-xl-2" style="flex: 1; min-width: 150px;">
        <div class="stat-card">
            <div class="stat-header">
                <p class="stat-title">Delivered</p>
                <div class="stat-icon-wrapper" style="color: #10b981; background: rgba(16, 185, 129, 0.1); border-color: rgba(16, 185, 129, 0.2);">
                    <i class="far fa-check-circle"></i>
                </div>
            </div>
            <h2 class="stat-value text-success">{{ $deliveredCount }}</h2>
            <p class="stat-subtext"><span class="text-success fw-bold"><i class="fas fa-arrow-up"></i> +8%</span> from last week</p>
        </div>
    </div>
    
    <div class="col-md-6 col-xl-2" style="flex: 1; min-width: 150px;">
        <div class="stat-card">
            <div class="stat-header">
                <p class="stat-title">Delayed</p>
                <div class="stat-icon-wrapper" style="color: #ef4444; background: rgba(239, 68, 68, 0.1); border-color: rgba(239, 68, 68, 0.2);">
                    <i class="far fa-clock"></i>
                </div>
            </div>
            <h2 class="stat-value text-danger">{{ $delayedCount }}</h2>
            <p class="stat-subtext"><span class="text-danger fw-bold"><i class="fas fa-arrow-down"></i> -2%</span> from last week</p>
        </div>
    </div>
    
    <div class="col-md-6 col-xl-3">
        <div class="stat-card">
            <div class="stat-header">
                <p class="stat-title">Revenue</p>
                <div class="stat-icon-wrapper" style="color: #f97316; background: rgba(249, 115, 22, 0.1); border-color: rgba(249, 115, 22, 0.2);">
                    <i class="fas fa-dollar-sign"></i>
                </div>
            </div>
            <h2 class="stat-value text-dark">{{ $totalRevenue }}</h2>
            <p class="stat-subtext"><span class="text-success fw-bold"><i class="fas fa-arrow-up"></i> +15%</span> from last month</p>
        </div>
    </div>
</div>

<!-- Table Card -->
<div class="table-card mb-4" id="orderListViewCard">
    <!-- Header Row -->
    <div class="p-3.5 px-4 border-bottom bg-white d-flex flex-wrap justify-content-between align-items-center gap-3" style="border-color: #e2e8f0 !important; padding: 1.15rem 1.5rem;">
        <div>
            <div class="d-flex align-items-center gap-2">
                <div class="icon-box blue" style="width: 34px; height: 34px; border-radius: 8px; font-size: 0.9rem;">
                    <i class="fas fa-boxes-stacked"></i>
                </div>
                <h3 class="m-0 text-dark fw-bold" style="font-size: 1.1rem;">Customer Order Registry</h3>
                <span class="badge bg-light text-secondary border ms-2" id="orderCountBadge" style="font-size: 0.75rem;">Total: {{ $totalOrders }} Orders</span>
            </div>
            <p class="text-secondary small m-0 mt-1">Search, filter, and monitor all order lifecycle states</p>
        </div>

        <div class="d-flex align-items-center gap-2">
            <button class="btn btn-sm btn-outline-secondary d-inline-flex align-items-center gap-1.5 px-3 py-1.5" id="exportOrdersCsvBtn" style="border-radius: 8px; font-weight: 600; font-size: 0.82rem;">
                <i class="fas fa-file-excel text-success"></i> Export CSV
            </button>
        </div>
    </div>

    <!-- Status Tabs Bar -->
    <div class="px-4 py-2.5 bg-white border-bottom d-flex align-items-center gap-2 flex-wrap" style="border-color: #f1f5f9 !important;">
        <span class="text-secondary small fw-semibold me-2" style="font-size: 0.75rem; text-transform: uppercase; letter-spacing: 0.04em;">Filter Status:</span>
        <div class="tabs-container d-flex flex-wrap gap-1.5 m-0">
            <div class="tab-item active" data-tab-status="">All ({{ $totalOrders }})</div>
            <div class="tab-item" data-tab-status="processing">Processing ({{ $processingCount }})</div>
            <div class="tab-item" data-tab-status="in transit">In Transit ({{ $inTransitCount }})</div>
            <div class="tab-item" data-tab-status="delivered">Delivered ({{ $deliveredCount }})</div>
            <div class="tab-item" data-tab-status="delayed">Delayed ({{ $delayedCount }})</div>
            <div class="tab-item" data-tab-status="cancelled">Cancelled ({{ $cancelledCount }})</div>
        </div>
    </div>

    <!-- Integrated Action Toolbar (100% Full-Width) -->
    <div class="p-3 bg-light border-bottom" style="border-color: #e2e8f0 !important;">
        <div class="row g-2 align-items-center">
            <!-- Search Input -->
            <div class="col-12 col-md-5 col-lg-5">
                <div class="search-input-wrapper position-relative">
                    <i class="fas fa-search position-absolute top-50 start-0 translate-middle-y ms-3 text-muted" style="font-size: 0.85rem;"></i>
                    <input type="text" id="orderSearch" class="form-control form-control-sm ps-5 bg-white border" placeholder="Search orders by Client name or Order ID..." style="border-radius: 8px; font-size: 0.825rem; padding-top: 0.5rem; padding-bottom: 0.5rem; border-color: #cbd5e1 !important;">
                </div>
            </div>

            <!-- Filter Status -->
            <div class="col-4 col-md-2 col-lg-2">
                <select id="filterStatus" class="form-select form-select-sm bg-white" style="border-radius: 8px; font-size: 0.825rem; border-color: #cbd5e1;">
                    <option value="">All Statuses</option>
                    <option value="processing">Processing</option>
                    <option value="in transit">In Transit</option>
                    <option value="delivered">Delivered</option>
                    <option value="delayed">Delayed</option>
                    <option value="cancelled">Cancelled</option>
                </select>
            </div>

            <!-- Filter Priority -->
            <div class="col-4 col-md-2 col-lg-2">
                <select id="filterPriority" class="form-select form-select-sm bg-white" style="border-radius: 8px; font-size: 0.825rem; border-color: #cbd5e1;">
                    <option value="">All Priorities</option>
                    <option value="high">High</option>
                    <option value="medium">Medium</option>
                    <option value="low">Low</option>
                </select>
            </div>

            <!-- Filter Payment -->
            <div class="col-4 col-md-3 col-lg-3">
                <select id="filterPayment" class="form-select form-select-sm bg-white" style="border-radius: 8px; font-size: 0.825rem; border-color: #cbd5e1;">
                    <option value="">All Payments</option>
                    <option value="paid">Paid</option>
                    <option value="pending">Pending</option>
                    <option value="refunded">Refunded</option>
                </select>
            </div>
        </div>
    </div>

    <div class="table-responsive">
        <table class="table admin-table m-0 align-middle" id="ordersTable">
            <thead>
                <tr>
                    <th style="padding-left: 1.5rem; width: 120px;">Order ID</th>
                    <th style="min-width: 170px;">Customer</th>
                    <th style="min-width: 160px;">Items</th>
                    <th style="width: 110px;">Total Value</th>
                    <th style="width: 115px;">Status</th>
                    <th style="width: 100px;">Priority</th>
                    <th style="width: 110px;">Payment</th>
                    <th style="width: 120px;">Delivery Date</th>
                    <th style="width: 80px;" class="text-end pe-4">Actions</th>
                </tr>
            </thead>
            <tbody>
                @foreach($orders as $o)
                <tr class="order-row"
                    data-search="{{ strtolower($o['id'] . ' ' . $o['client'] . ' ' . $o['email'] . ' ' . $o['items'] . ' ' . $o['status'] . ' ' . $o['priority'] . ' ' . $o['payment']) }}"
                    data-client="{{ strtolower($o['client']) }}"
                    data-id="{{ strtolower($o['id']) }}"
                    data-status="{{ strtolower($o['status']) }}"
                    data-priority="{{ strtolower($o['priority']) }}"
                    data-payment="{{ strtolower($o['payment']) }}">
                    <td style="padding-left: 1.5rem;">
                        <span class="badge-code font-monospace">
                            <i class="fas fa-barcode text-muted me-1"></i>{{ $o['id'] }}
                        </span>
                    </td>
                    <td>
                        <div class="d-flex align-items-center gap-2">
                            <div class="customer-avatar">
                                @php
                                    $parts = explode(' ', $o['client']);
                                    echo strtoupper(substr($parts[0], 0, 1) . substr($parts[1] ?? '', 0, 1));
                                @endphp
                            </div>
                            <div style="min-width: 0;">
                                <div class="text-dark fw-bold text-truncate" style="font-size: 0.85rem; max-width: 150px;">{{ $o['client'] }}</div>
                                <div class="text-secondary text-truncate" style="font-size: 0.72rem; max-width: 150px;"><i class="far fa-envelope text-muted me-1"></i>{{ $o['email'] }}</div>
                            </div>
                        </div>
                    </td>
                    <td class="text-dark" style="max-width: 200px; white-space: nowrap; overflow: hidden; text-overflow: ellipsis;" title="{{ $o['items'] }}">
                        <span class="badge bg-light text-dark border px-2 py-1"><i class="fas fa-box text-secondary me-1"></i>{{ $o['items'] }}</span>
                    </td>
                    <td class="text-dark fw-bold font-monospace">{{ $o['value'] }}</td>
                    <td>
                        @if($o['status'] == 'Processing' || $o['status'] == 'Pending')
                            <span class="status-capsule status-pending"><i class="fas fa-spinner fa-spin"></i> Processing</span>
                        @elseif($o['status'] == 'In Transit')
                            <span class="status-capsule status-transit"><i class="fas fa-truck-fast"></i> In Transit</span>
                        @elseif($o['status'] == 'Delivered')
                            <span class="status-capsule status-accepted"><i class="fas fa-check-circle"></i> Delivered</span>
                        @elseif($o['status'] == 'Delayed')
                            <span class="status-capsule status-delayed"><i class="fas fa-exclamation-triangle"></i> Delayed</span>
                        @else
                            <span class="status-capsule status-rejected"><i class="fas fa-times-circle"></i> Cancelled</span>
                        @endif
                    </td>
                    <td>
                        @php
                            $pr = strtolower($o['priority']);
                        @endphp
                        @if($pr == 'high')
                            <span class="badge bg-danger text-white px-2 py-1" style="font-size: 0.7rem; border-radius: 6px;"><i class="fas fa-angles-up me-1"></i>High</span>
                        @elseif($pr == 'medium')
                            <span class="badge bg-warning text-dark px-2 py-1" style="font-size: 0.7rem; border-radius: 6px;"><i class="fas fa-angle-up me-1"></i>Medium</span>
                        @else
                            <span class="badge bg-success text-white px-2 py-1" style="font-size: 0.7rem; border-radius: 6px;"><i class="fas fa-angle-down me-1"></i>Low</span>
                        @endif
                    </td>
                    <td>
                        @if($o['payment'] == 'Paid')
                            <span class="status-capsule status-accepted"><i class="fas fa-check"></i> Paid</span>
                        @elseif($o['payment'] == 'Pending')
                            <span class="status-capsule status-pending"><i class="fas fa-clock"></i> Pending</span>
                        @else
                            <span class="status-capsule status-delayed"><i class="fas fa-rotate-left"></i> Refunded</span>
                        @endif
                    </td>
                    <td class="text-secondary small font-monospace">{{ $o['date'] }}</td>
                    <td class="text-end pe-4">
                        <button class="btn btn-sm btn-light border px-2 py-1 text-secondary" title="Order Actions" style="border-radius: 6px;">
                            <i class="fas fa-ellipsis-vertical"></i>
                        </button>
                    </td>
                </tr>
                @endforeach
            </tbody>
        </table>
    </div>

    <!-- Table Footer / Pagination -->
    <div class="p-3 border-top d-flex flex-column flex-sm-row justify-content-between align-items-center gap-2 text-secondary table-manager-footer" style="background: #ffffff; border-color: #e2e8f0 !important; font-size: 0.85rem;">
        <div id="showingOrdersText" class="table-showing-info">
            Showing <strong class="text-dark showing-start">1</strong> to <strong class="text-dark showing-end">{{ min(10, count($orders)) }}</strong> of <strong class="text-dark showing-total">{{ count($orders) }}</strong> orders
        </div>
        <div class="d-flex align-items-center gap-1.5 table-pagination-controls" id="ordersPagination"></div>
    </div>
</div>
@endsection

@section('scripts')
<script>
    document.addEventListener("DOMContentLoaded", function () {
        TableManager.init({
            table: '#ordersTable',
            search: '#orderSearch',
            filters: [
                { selector: '#filterStatus', attr: 'data-status' },
                { selector: '#filterPriority', attr: 'data-priority' },
                { selector: '#filterPayment', attr: 'data-payment' }
            ],
            tabs: {
                selector: '.tab-item',
                attr: 'data-tab-status',
                activeClass: 'active'
            },
            pageSize: 10,
            itemLabel: 'orders',
            paginationContainer: '#ordersPagination',
            showingText: '#showingOrdersText'
        });

        const exportCsvBtns = [document.getElementById("exportCsvBtn"), document.getElementById("exportOrdersCsvBtn")];

        // CSV Export functionality
        const handleCsvExport = function () {
            let csv = [];
            const rows = document.querySelectorAll("#ordersTable tr");
            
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
            downloadLink.download = `orders-export-${new Date().toISOString().slice(0,10)}.csv`;
            downloadLink.href = window.URL.createObjectURL(csvFile);
            downloadLink.style.display = "none";
            document.body.appendChild(downloadLink);
            downloadLink.click();
            document.body.removeChild(downloadLink);
        };

        exportCsvBtns.forEach(btn => {
            if (btn) btn.addEventListener("click", handleCsvExport);
        });
    });
</script>
@endsection


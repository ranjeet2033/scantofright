@extends('layouts.customer')

@section('content')
<div class="page-header mb-4 d-flex justify-content-between align-items-center">
    <div>
        <h1 class="page-title">My Consignments & Shipments</h1>
        <div class="page-subtitle mt-1">Real-time status, transit milestones and delivery tracking for all your freight dispatches.</div>
    </div>
    <div>
        <a href="{{ route('customer.quote') }}" class="btn btn-primary d-inline-flex align-items-center gap-2 px-3 py-2 fw-bold" style="border-radius: 8px;">
            <i class="fas fa-plus-circle"></i> Request Freight Quote
        </a>
    </div>
</div>

<!-- Stats Grid -->
<div class="row mb-4 g-3">
    <div class="col-6 col-xl-3">
        <div class="stat-card">
            <div class="admin-card-header">
                <span class="text-secondary fw-semibold">Total Consignments</span>
                <div class="icon-box blue">
                    <i class="fas fa-boxes-stacked"></i>
                </div>
            </div>
            <div class="admin-card-value text-dark">{{ $totalShipments }}</div>
            <div class="admin-card-meta">
                <span>All registered bookings</span>
                <span class="badge-green ms-auto" style="background: #eff6ff; color: #2563eb; border-color: #bfdbfe;">Total</span>
            </div>
        </div>
    </div>
    
    <div class="col-6 col-xl-3">
        <div class="stat-card">
            <div class="admin-card-header">
                <span class="text-secondary fw-semibold">In Active Transit</span>
                <div class="icon-box yellow">
                    <i class="fas fa-truck-fast"></i>
                </div>
            </div>
            <div class="admin-card-value text-primary">{{ $transitShipments }}</div>
            <div class="admin-card-meta">
                <span>Currently on route</span>
                <span class="badge-green ms-auto" style="background: #eff6ff; color: #2563eb; border-color: #bfdbfe;"><i class="fas fa-route me-1"></i> Live</span>
            </div>
        </div>
    </div>
    
    <div class="col-6 col-xl-3">
        <div class="stat-card">
            <div class="admin-card-header">
                <span class="text-secondary fw-semibold">Delivered Today</span>
                <div class="icon-box green">
                    <i class="far fa-check-circle"></i>
                </div>
            </div>
            <div class="admin-card-value text-success">{{ $deliveredShipments }}</div>
            <div class="admin-card-meta">
                <span>Successfully completed</span>
                <span class="badge-green ms-auto"><i class="fas fa-check me-1"></i> Verified</span>
            </div>
        </div>
    </div>
    
    <div class="col-6 col-xl-3">
        <div class="stat-card">
            <div class="admin-card-header">
                <span class="text-secondary fw-semibold">Delayed Exceptions</span>
                <div class="icon-box red">
                    <i class="fas fa-exclamation-triangle"></i>
                </div>
            </div>
            <div class="admin-card-value text-danger">{{ $delayedShipments }}</div>
            <div class="admin-card-meta">
                <span>Awaiting road resolution</span>
                <span class="badge-red ms-auto">Alert</span>
            </div>
        </div>
    </div>
</div>

<!-- Table Card -->
<div class="table-card mb-4" id="customerShipmentListViewCard">
    <!-- Header Row -->
    <div class="p-3.5 px-4 border-bottom bg-white d-flex flex-wrap justify-content-between align-items-center gap-3" style="border-color: #e2e8f0 !important; padding: 1.15rem 1.5rem;">
        <div>
            <div class="d-flex align-items-center gap-2">
                <div class="icon-box blue" style="width: 34px; height: 34px; border-radius: 8px; font-size: 0.9rem;">
                    <i class="fas fa-boxes-stacked"></i>
                </div>
                <h3 class="m-0 text-dark fw-bold" style="font-size: 1.1rem;">My Active Shipments</h3>
                <span class="badge bg-light text-secondary border ms-2" id="customerShipmentCountBadge" style="font-size: 0.75rem;">Total: {{ count($shipments) }} Consignments</span>
            </div>
            <p class="text-secondary small m-0 mt-1">Live tracking and telemetry across domestic and global transit legs</p>
        </div>

        <div class="d-flex flex-wrap align-items-center gap-2">
            <button class="btn btn-sm btn-outline-secondary d-inline-flex align-items-center gap-1.5 px-3 py-1.5" id="exportCustomerShipmentsCsvBtn" style="border-radius: 8px; font-weight: 600; font-size: 0.82rem;">
                <i class="fas fa-file-excel text-success"></i> Export CSV
            </button>
            <a href="{{ route('customer.shipments.book') }}" class="btn btn-sm btn-primary d-inline-flex align-items-center gap-1.5 px-3 py-1.5" style="border-radius: 8px; font-weight: 600; font-size: 0.82rem;">
                <i class="fas fa-plus"></i> New Consignment
            </a>
        </div>
    </div>

    <!-- Integrated Action Toolbar (100% Full-Width) -->
    <div class="p-3 bg-light border-bottom" style="border-color: #e2e8f0 !important;">
        <div class="row g-2 align-items-center">
            <!-- Search Input -->
            <div class="col-12 col-md-6 col-lg-7">
                <div class="search-input-wrapper position-relative">
                    <i class="fas fa-search position-absolute top-50 start-0 translate-middle-y ms-3 text-muted" style="font-size: 0.85rem;"></i>
                    <input type="text" id="shipmentFilterInput" class="form-control form-control-sm ps-5 bg-white border" placeholder="Search by Waybill ID, mode, origin, destination..." style="border-radius: 8px; font-size: 0.825rem; padding-top: 0.5rem; padding-bottom: 0.5rem; border-color: #cbd5e1 !important;">
                </div>
            </div>

            <!-- Filter Status -->
            <div class="col-6 col-md-3 col-lg-3">
                <select id="filterStatus" class="form-select form-select-sm bg-white" style="border-radius: 8px; font-size: 0.825rem; border-color: #cbd5e1;">
                    <option value="">All Statuses</option>
                    <option value="in transit">In Transit</option>
                    <option value="delivered">Delivered</option>
                    <option value="delayed">Delayed</option>
                    <option value="pending">Pending</option>
                </select>
            </div>

            <!-- Filter Mode -->
            <div class="col-6 col-md-3 col-lg-2">
                <select id="filterMode" class="form-select form-select-sm bg-white" style="border-radius: 8px; font-size: 0.825rem; border-color: #cbd5e1;">
                    <option value="">All Modes</option>
                    <option value="road">Road</option>
                    <option value="air">Air</option>
                    <option value="sea">Sea</option>
                    <option value="rail">Rail</option>
                </select>
            </div>
        </div>
    </div>
    
    <div class="table-responsive">
        <table class="table admin-table m-0 align-middle" id="customerShipmentsTable">
            <thead>
                <tr>
                    <th style="min-width: 140px; padding-left: 1.5rem;">Waybill / ID</th>
                    <th style="min-width: 150px;">Transport Mode</th>
                    <th style="min-width: 220px;">Route (Origin &rarr; Dest)</th>
                    <th style="min-width: 150px;">Est. Delivery</th>
                    <th style="min-width: 120px;">Declared Value</th>
                    <th style="min-width: 130px;">Status</th>
                    <th style="min-width: 110px; text-align: right; padding-right: 1.5rem;">Actions</th>
                </tr>
            </thead>
            <tbody>
                @foreach($shipments as $s)
                <tr class="customer-shipment-row"
                    data-search="{{ strtolower($s['id'] . ' ' . $s['origin'] . ' ' . $s['destination'] . ' ' . $s['mode'] . ' ' . $s['status']) }}"
                    data-status="{{ strtolower($s['status']) }}"
                    data-mode="{{ strtolower($s['mode']) }}">
                    <td style="padding-left: 1.5rem;">
                        <span class="badge-code font-monospace fw-bold">{{ $s['id'] }}</span>
                    </td>
                    <td>
                        @php
                            $m = strtolower($s['mode']);
                            $badgeClass = 'badge-freight-road';
                            $mIcon = 'fa-truck';
                            if (str_contains($m, 'air')) { $badgeClass = 'badge-freight-air'; $mIcon = 'fa-plane'; }
                            elseif (str_contains($m, 'sea') || str_contains($m, 'ocean')) { $badgeClass = 'badge-freight-sea'; $mIcon = 'fa-ship'; }
                            elseif (str_contains($m, 'rail')) { $badgeClass = 'badge-freight-rail'; $mIcon = 'fa-train'; }
                            elseif (str_contains($m, 'multi')) { $badgeClass = 'badge-freight-multi'; $mIcon = 'fa-cubes'; }
                        @endphp
                        <span class="badge-freight {{ $badgeClass }}">
                            <i class="fas {{ $mIcon }}"></i> {{ $s['mode'] }}
                        </span>
                    </td>
                    <td>
                        <div class="d-flex align-items-center gap-1.5 fw-bold text-dark" style="font-size: 0.85rem;">
                            <span>{{ $s['origin'] }}</span>
                            <i class="fas fa-arrow-right text-muted" style="font-size: 0.7rem;"></i>
                            <span>{{ $s['destination'] }}</span>
                        </div>
                    </td>
                    <td class="text-secondary fw-medium" style="font-size: 0.825rem;">
                        <i class="far fa-calendar-alt text-muted me-1"></i>{{ $s['est_date'] }}
                    </td>
                    <td class="fw-bold text-dark" style="font-size: 0.88rem;">
                        {{ $s['value'] }}
                    </td>
                    <td>
                        @if($s['status'] == 'In Transit')
                            <span class="badge-status badge-status-transit"><i class="fas fa-truck-fast me-1"></i> In Transit</span>
                        @elseif($s['status'] == 'Delivered')
                            <span class="badge-status badge-status-delivered"><i class="fas fa-check-circle me-1"></i> Delivered</span>
                        @elseif($s['status'] == 'Delayed')
                            <span class="badge-status badge-status-delayed"><i class="fas fa-triangle-exclamation me-1"></i> Delayed</span>
                        @else
                            <span class="badge-status badge-status-pending"><i class="far fa-clock me-1"></i> {{ $s['status'] }}</span>
                        @endif
                    </td>
                    <td class="text-end" style="padding-right: 1.5rem;">
                        <a href="{{ route('customer.track') }}?tracking_num={{ $s['id'] }}" class="btn btn-sm btn-outline-primary d-inline-flex align-items-center gap-1.5 px-2.5 py-1" style="border-radius: 8px; font-weight: 600; font-size: 0.78rem;">
                            <i class="fas fa-crosshairs"></i> Track
                        </a>
                    </td>
                </tr>
                @endforeach
            </tbody>
        </table>
    </div>

    <!-- Table Footer / Pagination -->
    <div class="p-3 border-top d-flex flex-column flex-sm-row justify-content-between align-items-center gap-2 text-secondary table-manager-footer" style="background: #ffffff; border-color: #e2e8f0 !important; font-size: 0.85rem;">
        <div id="showingCustomerShipmentsText" class="table-showing-info">
            Showing <strong class="text-dark showing-start">1</strong> to <strong class="text-dark showing-end">{{ min(10, count($shipments)) }}</strong> of <strong class="text-dark showing-total">{{ count($shipments) }}</strong> consignments
        </div>
        <div class="d-flex align-items-center gap-1.5 table-pagination-controls" id="customerShipmentsPagination"></div>
    </div>
</div>
@endsection

@section('scripts')
<script>
    document.addEventListener("DOMContentLoaded", function () {
        TableManager.init({
            table: '#customerShipmentsTable',
            search: '#shipmentFilterInput',
            filters: [
                { selector: '#filterStatus', attr: 'data-status', contains: true },
                { selector: '#filterMode', attr: 'data-mode', contains: true }
            ],
            pageSize: 10,
            itemLabel: 'consignments',
            paginationContainer: '#customerShipmentsPagination',
            showingText: '#showingCustomerShipmentsText'
        });

        // CSV Export
        const exportBtn = document.getElementById('exportCustomerShipmentsCsvBtn');
        if (exportBtn) {
            exportBtn.addEventListener('click', function () {
                let csv = 'Waybill ID,Mode,Origin,Destination,Est Delivery,Declared Value,Status\n';
                document.querySelectorAll('#customerShipmentsTable tbody tr.customer-shipment-row').forEach(tr => {
                    if (tr.style.display !== 'none') {
                        const cols = tr.querySelectorAll('td');
                        if (cols.length >= 6) {
                            const id = cols[0].innerText.trim();
                            const mode = cols[1].innerText.trim();
                            const originDest = cols[2].querySelectorAll('span');
                            const origin = originDest.length > 0 ? originDest[0].innerText.trim() : '';
                            const dest = originDest.length > 1 ? originDest[1].innerText.trim() : '';
                            const eta = cols[3].innerText.trim();
                            const val = cols[4].innerText.trim();
                            const status = cols[5].innerText.trim();

                            csv += `"${id}","${mode}","${origin}","${dest}","${eta}","${val}","${status}"\n`;
                        }
                    }
                });
                const blob = new Blob([csv], { type: 'text/csv;charset=utf-8;' });
                const link = document.createElement('a');
                link.href = URL.createObjectURL(blob);
                link.download = `my_shipments_${new Date().toISOString().slice(0,10)}.csv`;
                link.click();
            });
        }
    });
</script>
@endsection

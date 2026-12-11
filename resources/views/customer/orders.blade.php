@extends('layouts.customer')

@section('content')
<div class="page-header mb-4 d-flex justify-content-between align-items-center">
    <div>
        <h1 class="page-title">My Orders & Invoices</h1>
        <div class="page-subtitle mt-1">Track your orders, pricing details, and transaction history.</div>
    </div>
</div>

<!-- Stats Grid -->
<div class="row mb-4 g-3">
    <div class="col-md-3">
        <div class="stat-card">
            <div class="admin-card-header">
                <span class="text-secondary fw-semibold">Total Orders</span>
                <div class="icon-box blue">
                    <i class="fas fa-list-check"></i>
                </div>
            </div>
            <div class="admin-card-value text-dark">{{ $totalOrders }}</div>
            <div class="admin-card-meta">
                <span>All placements</span>
                <span class="badge-green ms-auto" style="background: #eff6ff; color: #2563eb; border-color: #bfdbfe;">Total</span>
            </div>
        </div>
    </div>
    
    <div class="col-md-3">
        <div class="stat-card">
            <div class="admin-card-header">
                <span class="text-secondary fw-semibold">In Progress</span>
                <div class="icon-box yellow">
                    <i class="fas fa-spinner fa-spin"></i>
                </div>
            </div>
            <div class="admin-card-value text-warning">{{ $inProgressOrders }}</div>
            <div class="admin-card-meta">
                <span>Active orders</span>
                <span class="badge-red ms-auto" style="background: #fffbeb; color: #d97706; border-color: #fde68a;">Processing</span>
            </div>
        </div>
    </div>
    
    <div class="col-md-3">
        <div class="stat-card">
            <div class="admin-card-header">
                <span class="text-secondary fw-semibold">Completed</span>
                <div class="icon-box green">
                    <i class="far fa-check-circle"></i>
                </div>
            </div>
            <div class="admin-card-value text-success">{{ $completedOrders }}</div>
            <div class="admin-card-meta">
                <span>Completed orders</span>
                <span class="badge-green ms-auto"><i class="fas fa-check me-1"></i> Fulfilled</span>
            </div>
        </div>
    </div>
    
    <div class="col-md-3">
        <div class="stat-card">
            <div class="admin-card-header">
                <span class="text-secondary fw-semibold">Pending Payment</span>
                <div class="icon-box red">
                    <i class="far fa-credit-card"></i>
                </div>
            </div>
            <div class="admin-card-value text-danger">{{ $pendingPaymentOrders }}</div>
            <div class="admin-card-meta">
                <span>Awaiting settlements</span>
                <span class="badge-red ms-auto">Pay Due</span>
            </div>
        </div>
    </div>
</div>

<!-- Table Card -->
<div class="table-card mb-4" id="customerOrderListViewCard">
    <!-- Header Row -->
    <div class="p-3.5 px-4 border-bottom bg-white d-flex flex-wrap justify-content-between align-items-center gap-3" style="border-color: #e2e8f0 !important; padding: 1.15rem 1.5rem;">
        <div>
            <div class="d-flex align-items-center gap-2">
                <div class="icon-box blue" style="width: 34px; height: 34px; border-radius: 8px; font-size: 0.9rem;">
                    <i class="fas fa-boxes-stacked"></i>
                </div>
                <h3 class="m-0 text-dark fw-bold" style="font-size: 1.1rem;">Orders Directory</h3>
                <span class="badge bg-light text-secondary border ms-2" id="customerOrderCountBadge" style="font-size: 0.75rem;">Total: {{ count($orders) }} Orders</span>
            </div>
            <p class="text-secondary small m-0 mt-1">Invoice history and financial settlement status</p>
        </div>

        <div class="d-flex align-items-center gap-2">
            <button class="btn btn-sm btn-outline-secondary d-inline-flex align-items-center gap-1.5 px-3 py-1.5" id="exportCustomerOrdersCsvBtn" style="border-radius: 8px; font-weight: 600; font-size: 0.82rem;">
                <i class="fas fa-file-excel text-success"></i> Export CSV
            </button>
        </div>
    </div>

    <!-- Integrated Action Toolbar (100% Full-Width) -->
    <div class="p-3 bg-light border-bottom" style="border-color: #e2e8f0 !important;">
        <div class="row g-2 align-items-center">
            <!-- Search Input -->
            <div class="col-12 col-md-6 col-lg-6">
                <div class="search-input-wrapper position-relative">
                    <i class="fas fa-search position-absolute top-50 start-0 translate-middle-y ms-3 text-muted" style="font-size: 0.85rem;"></i>
                    <input type="text" id="customerOrderSearch" class="form-control form-control-sm ps-5 bg-white border" placeholder="Search orders by ID, origin, destination, transit mode..." style="border-radius: 8px; font-size: 0.825rem; padding-top: 0.5rem; padding-bottom: 0.5rem; border-color: #cbd5e1 !important;">
                </div>
            </div>

            <!-- Filter Payment -->
            <div class="col-6 col-md-3 col-lg-3">
                <select id="customerOrderPaymentFilter" class="form-select form-select-sm bg-white" style="border-radius: 8px; font-size: 0.825rem; border-color: #cbd5e1;">
                    <option value="">All Payments</option>
                    <option value="paid">Paid</option>
                    <option value="pending">Pending</option>
                    <option value="refunded">Refunded</option>
                </select>
            </div>

            <!-- Filter Status -->
            <div class="col-6 col-md-3 col-lg-3">
                <select id="customerOrderStatusFilter" class="form-select form-select-sm bg-white" style="border-radius: 8px; font-size: 0.825rem; border-color: #cbd5e1;">
                    <option value="">All Statuses</option>
                    <option value="completed">Completed</option>
                    <option value="in progress">In Progress</option>
                    <option value="pending payment">Pending Payment</option>
                </select>
            </div>
        </div>
    </div>
    
    <div class="table-responsive">
        <table class="table admin-table m-0 align-middle" id="customerOrdersTable">
            <thead>
                <tr>
                    <th style="min-width: 140px; padding-left: 1.5rem;">Order ID</th>
                    <th style="min-width: 130px;">Date Placed</th>
                    <th style="min-width: 140px;">Transit Mode</th>
                    <th style="min-width: 220px;">Route</th>
                    <th style="min-width: 130px;">Order Amount</th>
                    <th style="min-width: 140px;">Payment Status</th>
                    <th style="min-width: 80px; text-align: center;">Actions</th>
                </tr>
            </thead>
            <tbody>
                @foreach($orders as $o)
                <tr data-status="{{ strtolower($o['status']) }}" data-payment="{{ strtolower($o['payment']) }}" data-search="{{ strtolower($o['id'] . ' ' . $o['route'] . ' ' . $o['mode']) }}">
                    <td style="padding-left: 1.5rem;">
                        <span class="badge-code font-monospace fw-bold">{{ $o['id'] }}</span>
                    </td>
                    <td class="text-secondary fw-medium" style="font-size: 0.825rem;">
                        <i class="far fa-calendar-alt text-muted me-1"></i>{{ $o['date'] }}
                    </td>
                    <td>
                        <span class="badge bg-light text-dark border px-2 py-1 fw-bold" style="font-size: 0.75rem;">
                            {{ $o['mode'] }}
                        </span>
                    </td>
                    <td>
                        <div class="d-flex align-items-center gap-1.5 fw-bold text-dark" style="font-size: 0.85rem;">
                            <span>{{ $o['origin'] }}</span>
                            <i class="fas fa-arrow-right text-muted" style="font-size: 0.7rem;"></i>
                            <span>{{ $o['destination'] }}</span>
                        </div>
                    </td>
                    <td class="text-dark fw-bold" style="font-size: 0.95rem;">
                        ${{ number_format((float)$o['price'], 2) }}
                    </td>
                    <td>
                        @if($o['status'] == 'Completed')
                            <span class="badge-status badge-status-delivered"><i class="fas fa-check-circle me-1"></i> Completed</span>
                        @elseif($o['status'] == 'In Progress')
                            <span class="badge-status badge-status-transit"><i class="fas fa-spinner fa-spin me-1"></i> In Progress</span>
                        @else
                            <span class="badge-status badge-status-delayed"><i class="fas fa-clock me-1"></i> Pending Payment</span>
                        @endif
                    </td>
                    <td class="text-center">
                        <button class="btn btn-sm btn-outline-secondary p-1 px-2 border-0" title="View Order">
                            <i class="far fa-eye text-primary"></i>
                        </button>
                    </td>
                </tr>
                @endforeach
            </tbody>
        </table>
    </div>

    <!-- Table Footer / Pagination -->
    <div class="p-3 border-top d-flex flex-column flex-sm-row justify-content-between align-items-center gap-2 text-secondary table-manager-footer" style="background: #ffffff; border-color: #e2e8f0 !important; font-size: 0.85rem;">
        <div id="showingCustomerOrdersText" class="table-showing-info">
            Showing <strong class="text-dark showing-start">1</strong> to <strong class="text-dark showing-end">{{ min(10, count($orders)) }}</strong> of <strong class="text-dark showing-total">{{ count($orders) }}</strong> orders
        </div>
        <div class="d-flex align-items-center gap-1.5 table-pagination-controls" id="customerOrdersPagination"></div>
    </div>
</div>
@endsection

@section('scripts')
<script>
    document.addEventListener("DOMContentLoaded", function () {
        TableManager.init({
            table: '#customerOrdersTable',
            search: '#customerOrderSearch',
            filters: [
                { selector: '#customerOrderPaymentFilter', attr: 'data-payment' },
                { selector: '#customerOrderStatusFilter', attr: 'data-status', contains: true }
            ],
            pageSize: 10,
            itemLabel: 'orders',
            paginationContainer: '#customerOrdersPagination',
            showingText: '#showingCustomerOrdersText'
        });

        // CSV Export
        const exportBtn = document.getElementById('exportCustomerOrdersCsvBtn');
        if (exportBtn) {
            exportBtn.addEventListener('click', function () {
                let csv = 'Order ID,Date Placed,Transit Mode,Origin,Destination,Amount,Status\n';
                document.querySelectorAll('#customerOrdersTable tbody tr').forEach(tr => {
                    if (tr.style.display !== 'none') {
                        const cols = tr.querySelectorAll('td');
                        if (cols.length >= 6) {
                            const id = cols[0].innerText.trim();
                            const date = cols[1].innerText.trim();
                            const mode = cols[2].innerText.trim();
                            const originDest = cols[3].querySelectorAll('span');
                            const origin = originDest.length > 0 ? originDest[0].innerText.trim() : '';
                            const dest = originDest.length > 1 ? originDest[1].innerText.trim() : '';
                            const price = cols[4].innerText.trim();
                            const status = cols[5].innerText.trim();

                            csv += `"${id}","${date}","${mode}","${origin}","${dest}","${price}","${status}"\n`;
                        }
                    }
                });
                const blob = new Blob([csv], { type: 'text/csv;charset=utf-8;' });
                const link = document.createElement('a');
                link.href = URL.createObjectURL(blob);
                link.download = `my_orders_${new Date().toISOString().slice(0,10)}.csv`;
                link.click();
            });
        }
    });
</script>
@endsection

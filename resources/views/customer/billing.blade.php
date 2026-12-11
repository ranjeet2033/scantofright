@extends('layouts.customer')

@section('content')
<div class="page-header mb-4 d-flex justify-content-between align-items-center">
    <div>
        <h1 class="page-title">Billing & Invoices</h1>
        <div class="page-subtitle mt-1">Review your billing statements, payment receipts, and outstanding account balances.</div>
    </div>
</div>

<!-- Stats Grid -->
<div class="row mb-4 g-3">
    <div class="col-md-4">
        <div class="stat-card">
            <div class="admin-card-header">
                <span class="text-secondary fw-semibold">Outstanding Balance</span>
                <div class="icon-box yellow">
                    <i class="fas fa-file-invoice-dollar"></i>
                </div>
            </div>
            <div class="admin-card-value text-dark">$450.00</div>
            <div class="admin-card-meta">
                <span>Due for current cycle</span>
                <span class="badge-red ms-auto" style="background: #fffbeb; color: #d97706; border-color: #fde68a;">Active Due</span>
            </div>
        </div>
    </div>
    
    <div class="col-md-4">
        <div class="stat-card">
            <div class="admin-card-header">
                <span class="text-secondary fw-semibold">Total Paid</span>
                <div class="icon-box green">
                    <i class="far fa-check-circle"></i>
                </div>
            </div>
            <div class="admin-card-value text-success">$3,400.00</div>
            <div class="admin-card-meta">
                <span>Lifetime settlements</span>
                <span class="badge-green ms-auto"><i class="fas fa-check me-1"></i> Cleared</span>
            </div>
        </div>
    </div>
    
    <div class="col-md-4">
        <div class="stat-card">
            <div class="admin-card-header">
                <span class="text-secondary fw-semibold">Overdue Balance</span>
                <div class="icon-box red">
                    <i class="fas fa-exclamation-circle"></i>
                </div>
            </div>
            <div class="admin-card-value text-dark">$0.00</div>
            <div class="admin-card-meta">
                <span>No overdue payments</span>
                <span class="badge-green ms-auto">Good Standing</span>
            </div>
        </div>
    </div>
</div>

<!-- Table Card -->
<div class="table-card mb-4" id="customerBillingListViewCard">
    <!-- Header Row -->
    <div class="p-3.5 px-4 border-bottom bg-white d-flex flex-wrap justify-content-between align-items-center gap-3" style="border-color: #e2e8f0 !important; padding: 1.15rem 1.5rem;">
        <div>
            <div class="d-flex align-items-center gap-2">
                <div class="icon-box blue" style="width: 34px; height: 34px; border-radius: 8px; font-size: 0.9rem;">
                    <i class="fas fa-file-invoice-dollar"></i>
                </div>
                <h3 class="m-0 text-dark fw-bold" style="font-size: 1.1rem;">Transaction & Invoice History</h3>
                <span class="badge bg-light text-secondary border ms-2" id="customerBillingCountBadge" style="font-size: 0.75rem;">Total: {{ count($invoices) }} Invoices</span>
            </div>
            <p class="text-secondary small m-0 mt-1">Official downloadable invoices, receipts, and payment vouchers</p>
        </div>

        <div class="d-flex align-items-center gap-2">
            <button class="btn btn-sm btn-outline-secondary d-inline-flex align-items-center gap-1.5 px-3 py-1.5" id="exportCustomerBillingCsvBtn" style="border-radius: 8px; font-weight: 600; font-size: 0.82rem;">
                <i class="fas fa-file-excel text-success"></i> Export CSV
            </button>
        </div>
    </div>

    <!-- Integrated Action Toolbar (100% Full-Width) -->
    <div class="p-3 bg-light border-bottom" style="border-color: #e2e8f0 !important;">
        <div class="row g-2 align-items-center">
            <!-- Search Input -->
            <div class="col-12 col-md-8 col-lg-8">
                <div class="search-input-wrapper position-relative">
                    <i class="fas fa-search position-absolute top-50 start-0 translate-middle-y ms-3 text-muted" style="font-size: 0.85rem;"></i>
                    <input type="text" id="customerBillingSearch" class="form-control form-control-sm ps-5 bg-white border" placeholder="Search invoices by ID, order reference, dates..." style="border-radius: 8px; font-size: 0.825rem; padding-top: 0.5rem; padding-bottom: 0.5rem; border-color: #cbd5e1 !important;">
                </div>
            </div>

            <!-- Filter Status -->
            <div class="col-12 col-md-4 col-lg-4">
                <select id="customerBillingStatusFilter" class="form-select form-select-sm bg-white" style="border-radius: 8px; font-size: 0.825rem; border-color: #cbd5e1;">
                    <option value="">All Statuses</option>
                    <option value="paid">Paid</option>
                    <option value="pending">Pending</option>
                    <option value="overdue">Overdue</option>
                </select>
            </div>
        </div>
    </div>
    
    <div class="table-responsive">
        <table class="table admin-table m-0 align-middle" id="customerBillingTable">
            <thead>
                <tr>
                    <th style="min-width: 130px; padding-left: 1.5rem;">Invoice ID</th>
                    <th style="min-width: 140px;">Order Ref</th>
                    <th style="min-width: 130px;">Issue Date</th>
                    <th style="min-width: 130px;">Due Date</th>
                    <th style="min-width: 130px;">Amount</th>
                    <th style="min-width: 120px;">Payment Status</th>
                    <th style="min-width: 90px; text-align: right; padding-right: 1.5rem;">Invoice</th>
                </tr>
            </thead>
            <tbody>
                @foreach($invoices as $i)
                <tr data-status="{{ strtolower($i['status']) }}" data-search="{{ strtolower($i['id'] . ' ' . $i['order_id']) }}">
                    <td style="padding-left: 1.5rem;">
                        <span class="badge-code font-monospace fw-bold">{{ $i['id'] }}</span>
                    </td>
                    <td class="text-dark fw-bold" style="font-size: 0.85rem;">{{ $i['order_id'] }}</td>
                    <td class="text-secondary fw-medium" style="font-size: 0.825rem;">
                        <i class="far fa-calendar text-muted me-1"></i>{{ $i['date'] }}
                    </td>
                    <td class="text-secondary fw-medium" style="font-size: 0.825rem;">
                        <i class="far fa-clock text-muted me-1"></i>{{ $i['due_date'] }}
                    </td>
                    <td class="text-dark fw-bold" style="font-size: 0.95rem;">
                        ${{ number_format((float)$i['amount'], 2) }}
                    </td>
                    <td>
                        @if($i['status'] == 'Paid')
                            <span class="badge-status badge-status-delivered"><i class="fas fa-check-circle me-1"></i> Paid</span>
                        @elseif($i['status'] == 'Pending')
                            <span class="badge-status badge-status-pending"><i class="fas fa-clock me-1"></i> Pending</span>
                        @else
                            <span class="badge-status badge-status-delayed"><i class="fas fa-exclamation-circle me-1"></i> Overdue</span>
                        @endif
                    </td>
                    <td class="text-end" style="padding-right: 1.5rem;">
                        <button class="btn btn-sm btn-outline-secondary p-1 px-2.5 d-inline-flex align-items-center gap-1.5" style="border-radius: 8px; font-weight: 600; font-size: 0.78rem;" title="Download PDF Invoice">
                            <i class="fas fa-download text-primary"></i> PDF
                        </button>
                    </td>
                </tr>
                @endforeach
            </tbody>
        </table>
    </div>

    <!-- Table Footer / Pagination -->
    <div class="p-3 border-top d-flex flex-column flex-sm-row justify-content-between align-items-center gap-2 text-secondary table-manager-footer" style="background: #ffffff; border-color: #e2e8f0 !important; font-size: 0.85rem;">
        <div id="showingCustomerBillingText" class="table-showing-info">
            Showing <strong class="text-dark showing-start">1</strong> to <strong class="text-dark showing-end">{{ min(10, count($invoices)) }}</strong> of <strong class="text-dark showing-total">{{ count($invoices) }}</strong> invoices
        </div>
        <div class="d-flex align-items-center gap-1.5 table-pagination-controls" id="customerBillingPagination"></div>
    </div>
</div>
@endsection

@section('scripts')
<script>
    document.addEventListener("DOMContentLoaded", function () {
        TableManager.init({
            table: '#customerBillingTable',
            search: '#customerBillingSearch',
            filters: [
                { selector: '#customerBillingStatusFilter', attr: 'data-status' }
            ],
            pageSize: 10,
            itemLabel: 'invoices',
            paginationContainer: '#customerBillingPagination',
            showingText: '#showingCustomerBillingText'
        });

        // CSV Export
        const exportBtn = document.getElementById('exportCustomerBillingCsvBtn');
        if (exportBtn) {
            exportBtn.addEventListener('click', function () {
                let csv = 'Invoice ID,Order Ref,Issue Date,Due Date,Amount,Payment Status\n';
                document.querySelectorAll('#customerBillingTable tbody tr').forEach(tr => {
                    if (tr.style.display !== 'none') {
                        const cols = tr.querySelectorAll('td');
                        if (cols.length >= 6) {
                            const id = cols[0].innerText.trim();
                            const ref = cols[1].innerText.trim();
                            const issue = cols[2].innerText.trim();
                            const due = cols[3].innerText.trim();
                            const amt = cols[4].innerText.trim();
                            const status = cols[5].innerText.trim();

                            csv += `"${id}","${ref}","${issue}","${due}","${amt}","${status}"\n`;
                        }
                    }
                });
                const blob = new Blob([csv], { type: 'text/csv;charset=utf-8;' });
                const link = document.createElement('a');
                link.href = URL.createObjectURL(blob);
                link.download = `my_invoices_${new Date().toISOString().slice(0,10)}.csv`;
                link.click();
            });
        }
    });
</script>
@endsection

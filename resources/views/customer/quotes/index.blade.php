@extends('layouts.customer')

@section('content')
<div class="page-header mb-4 d-flex justify-content-between align-items-center">
    <div>
        <h1 class="page-title">My Freight Quotations</h1>
        <div class="page-subtitle mt-1">Review custom pricing assigned to your quotation requests by our operations team.</div>
    </div>
    <div>
        <a href="{{ route('customer.quote') }}" class="btn btn-primary d-inline-flex align-items-center gap-2 px-3 py-2 fw-bold" style="border-radius: 8px;">
            <i class="fas fa-plus-circle"></i> Request New Quote
        </a>
    </div>
</div>

@if(session('success'))
    <div class="alert alert-success alert-dismissible fade show border-0 mb-4 text-dark d-flex align-items-center gap-2" role="alert" style="background: #ecfdf5; border: 1px solid #a7f3d0 !important; border-radius: 10px;">
        <i class="fas fa-check-circle text-success fs-5"></i>
        <div>{{ session('success') }}</div>
        <button type="button" class="btn-close ms-auto" data-bs-dismiss="alert" aria-label="Close"></button>
    </div>
@endif

@if(session('error'))
    <div class="alert alert-danger alert-dismissible fade show border-0 mb-4 text-dark d-flex align-items-center gap-2" role="alert" style="background: #fef2f2; border: 1px solid #fecaca !important; border-radius: 10px;">
        <i class="fas fa-exclamation-triangle text-danger fs-5"></i>
        <div>{{ session('error') }}</div>
        <button type="button" class="btn-close ms-auto" data-bs-dismiss="alert" aria-label="Close"></button>
    </div>
@endif

<!-- Stats Grid -->
<div class="row mb-4 g-3">
    <div class="col-6 col-md-3">
        <div class="stat-card">
            <div class="admin-card-header">
                <span class="text-secondary fw-semibold">Total Quotes</span>
                <div class="icon-box blue">
                    <i class="fas fa-file-invoice"></i>
                </div>
            </div>
            <div class="admin-card-value text-dark">{{ $quotes->count() }}</div>
            <div class="admin-card-meta">
                <span>All submitted inquiries</span>
                <span class="badge-green ms-auto" style="background: #eff6ff; color: #2563eb; border-color: #bfdbfe;">Total</span>
            </div>
        </div>
    </div>
    
    <div class="col-6 col-md-3">
        <div class="stat-card">
            <div class="admin-card-header">
                <span class="text-secondary fw-semibold">Awaiting Price</span>
                <div class="icon-box yellow">
                    <i class="fas fa-hourglass-half"></i>
                </div>
            </div>
            <div class="admin-card-value text-warning">{{ $quotes->filter(fn($q) => str_contains($q->status, 'Pending'))->count() }}</div>
            <div class="admin-card-meta">
                <span>Under review by team</span>
                <span class="badge-red ms-auto" style="background: #fffbeb; color: #d97706; border-color: #fde68a;">Pending</span>
            </div>
        </div>
    </div>
    
    <div class="col-6 col-md-3">
        <div class="stat-card">
            <div class="admin-card-header">
                <span class="text-secondary fw-semibold">Priced / Action Needed</span>
                <div class="icon-box blue">
                    <i class="fas fa-bell"></i>
                </div>
            </div>
            <div class="admin-card-value text-primary">{{ $quotes->where('status', 'Quoted')->count() }}</div>
            <div class="admin-card-meta">
                <span>Awaiting your approval</span>
                <span class="badge-green ms-auto" style="background: #eff6ff; color: #2563eb; border-color: #bfdbfe;">Action Req.</span>
            </div>
        </div>
    </div>
    
    <div class="col-6 col-md-3">
        <div class="stat-card">
            <div class="admin-card-header">
                <span class="text-secondary fw-semibold">Accepted & Booked</span>
                <div class="icon-box green">
                    <i class="far fa-check-circle"></i>
                </div>
            </div>
            <div class="admin-card-value text-success">{{ $quotes->where('status', 'Accepted')->count() }}</div>
            <div class="admin-card-meta">
                <span>Converted to shipments</span>
                <span class="badge-green ms-auto"><i class="fas fa-check me-1"></i> Booked</span>
            </div>
        </div>
    </div>
</div>

<!-- Table Card -->
<div class="table-card mb-4" id="customerQuoteListViewCard">
    <!-- Header Row -->
    <div class="p-3.5 px-4 border-bottom bg-white d-flex flex-wrap justify-content-between align-items-center gap-3" style="border-color: #e2e8f0 !important; padding: 1.15rem 1.5rem;">
        <div>
            <div class="d-flex align-items-center gap-2">
                <div class="icon-box blue" style="width: 34px; height: 34px; border-radius: 8px; font-size: 0.9rem;">
                    <i class="fas fa-file-invoice"></i>
                </div>
                <h3 class="m-0 text-dark fw-bold" style="font-size: 1.1rem;">Quotations Directory</h3>
                <span class="badge bg-light text-secondary border ms-2" id="customerQuoteCountBadge" style="font-size: 0.75rem;">Total: {{ $quotes->count() }} Quotes</span>
            </div>
            <p class="text-secondary small m-0 mt-1">Review custom rates and approve freight pricing for dispatch</p>
        </div>

        <div class="d-flex flex-wrap align-items-center gap-2">
            <button class="btn btn-sm btn-outline-secondary d-inline-flex align-items-center gap-1.5 px-3 py-1.5" id="exportCustomerQuotesCsvBtn" style="border-radius: 8px; font-weight: 600; font-size: 0.82rem;">
                <i class="fas fa-file-excel text-success"></i> Export CSV
            </button>
            <a href="{{ route('customer.quote') }}" class="btn btn-sm btn-primary d-inline-flex align-items-center gap-1.5 px-3 py-1.5" style="border-radius: 8px; font-weight: 600; font-size: 0.82rem;">
                <i class="fas fa-plus"></i> Request Quote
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
                    <input type="text" id="customerQuoteSearch" class="form-control form-control-sm ps-5 bg-white border" placeholder="Search by Quote ID, route, specifications..." style="border-radius: 8px; font-size: 0.825rem; padding-top: 0.5rem; padding-bottom: 0.5rem; border-color: #cbd5e1 !important;">
                </div>
            </div>

            <!-- Filter Status -->
            <div class="col-6 col-md-3 col-lg-3">
                <select id="customerQuoteStatusFilter" class="form-select form-select-sm bg-white" style="border-radius: 8px; font-size: 0.825rem; border-color: #cbd5e1;">
                    <option value="">All Statuses</option>
                    <option value="pending">Pending</option>
                    <option value="quoted">Quoted</option>
                    <option value="accepted">Accepted</option>
                    <option value="rejected">Rejected</option>
                </select>
            </div>

            <!-- Filter Mode -->
            <div class="col-6 col-md-3 col-lg-2">
                <select id="customerQuoteModeFilter" class="form-select form-select-sm bg-white" style="border-radius: 8px; font-size: 0.825rem; border-color: #cbd5e1;">
                    <option value="">All Modes</option>
                    <option value="air">Air</option>
                    <option value="sea">Sea</option>
                    <option value="road">Road</option>
                    <option value="rail">Rail</option>
                </select>
            </div>
        </div>
    </div>
    
    <div class="table-responsive">
        <table class="table admin-table m-0 align-middle" id="customerQuotesTable">
            <thead>
                <tr>
                    <th style="min-width: 120px; padding-left: 1.5rem;">Quote ID</th>
                    <th style="min-width: 130px;">Date Requested</th>
                    <th style="min-width: 140px;">Freight Type</th>
                    <th style="min-width: 220px;">Route Details</th>
                    <th style="min-width: 170px;">Specifications</th>
                    <th style="min-width: 130px;">Status</th>
                    <th style="min-width: 140px;">Assigned Price</th>
                    <th style="min-width: 180px;">Admin Notes</th>
                    <th style="min-width: 160px; text-align: right; padding-right: 1.5rem;">Decision</th>
                </tr>
            </thead>
            <tbody>
                @forelse($quotes as $q)
                <tr class="customer-quote-row"
                    data-status="{{ strtolower($q->status) }}"
                    data-mode="{{ strtolower($q->freight_type) }}"
                    data-search="{{ strtolower($q->id . ' ' . $q->origin . ' ' . $q->destination . ' ' . $q->freight_type) }}">
                    <td style="padding-left: 1.5rem;">
                        <span class="badge-code font-monospace fw-bold">{{ $q->id }}</span>
                    </td>
                    <td class="text-secondary fw-medium" style="font-size: 0.825rem;">
                        <i class="far fa-calendar-alt text-muted me-1"></i>{{ $q->created_at->format('M d, Y') }}
                    </td>
                    <td>
                        @php
                            $ft = strtolower($q->freight_type);
                            $badgeClass = 'badge-freight-road';
                            $fIcon = 'fa-truck';
                            if (str_contains($ft, 'air')) { $badgeClass = 'badge-freight-air'; $fIcon = 'fa-plane'; }
                            elseif (str_contains($ft, 'sea') || str_contains($ft, 'ocean')) { $badgeClass = 'badge-freight-sea'; $fIcon = 'fa-ship'; }
                            elseif (str_contains($ft, 'rail')) { $badgeClass = 'badge-freight-rail'; $fIcon = 'fa-train'; }
                            elseif (str_contains($ft, 'multi')) { $badgeClass = 'badge-freight-multi'; $fIcon = 'fa-cubes'; }
                        @endphp
                        <span class="badge-freight {{ $badgeClass }}">
                            <i class="fas {{ $fIcon }}"></i> {{ $q->freight_type }}
                        </span>
                    </td>
                    <td>
                        <div class="d-flex align-items-center gap-1.5 fw-bold text-dark" style="font-size: 0.85rem;">
                            <span>{{ $q->origin }}</span>
                            <i class="fas fa-arrow-right text-muted" style="font-size: 0.7rem;"></i>
                            <span>{{ $q->destination }}</span>
                        </div>
                    </td>
                    <td>
                        <div class="badge-spec d-inline-block">
                            <div><i class="fas fa-weight-hanging text-muted me-1"></i><strong>{{ $q->weight }} kg</strong></div>
                            @if($q->dimensions)
                            <div class="text-muted small mt-0.5"><i class="fas fa-ruler-combined text-muted me-1"></i>{{ $q->dimensions }}</div>
                            @endif
                        </div>
                    </td>
                    <td>
                        @if(str_contains($q->status, 'Pending'))
                            <span class="badge-status badge-status-pending"><i class="far fa-clock me-1"></i> Pending Review</span>
                        @elseif($q->status == 'Quoted')
                            <span class="badge-status badge-status-quoted"><i class="fas fa-tags me-1"></i> Quoted</span>
                        @elseif($q->status == 'Accepted')
                            <span class="badge-status badge-status-accepted"><i class="fas fa-check-circle me-1"></i> Accepted</span>
                        @else
                            <span class="badge-status badge-status-cancelled"><i class="fas fa-times-circle me-1"></i> Rejected</span>
                        @endif
                    </td>
                    <td>
                        @if($q->price)
                            <div class="fw-bold text-dark" style="font-size: 1rem;">${{ number_format($q->price, 2) }}</div>
                            <span class="badge bg-success bg-opacity-10 text-success border border-success border-opacity-25" style="font-size: 0.65rem; font-weight: 700;">Rate Assigned</span>
                            @if(is_array($q->charge_breakdown) && count($q->charge_breakdown) > 0)
                                <details class="mt-1.5">
                                    <summary class="text-primary fw-semibold" style="font-size: 0.72rem; cursor: pointer;">View Charge Breakdown</summary>
                                    <div class="mt-1 p-2 rounded border bg-light" style="min-width: 240px; font-size: 0.72rem;">
                                        @foreach(\App\Models\Quote::CHARGE_FIELDS as $cKey => $cLabel)
                                            <div class="d-flex justify-content-between gap-2 py-0.5 border-bottom" style="border-color: #e2e8f0 !important;">
                                                <span class="text-secondary">{{ $cLabel }}</span>
                                                <span class="fw-bold text-dark font-monospace">${{ number_format((float)($q->charge_breakdown[$cKey] ?? 0), 2) }}</span>
                                            </div>
                                        @endforeach
                                        <div class="d-flex justify-content-between gap-2 pt-1 fw-bold text-primary">
                                            <span>Total (USD)</span>
                                            <span class="font-monospace">${{ number_format($q->price, 2) }}</span>
                                        </div>
                                    </div>
                                </details>
                            @endif
                        @else
                            <span class="badge bg-light text-muted border" style="font-size: 0.72rem; font-style: italic;">Awaiting price</span>
                        @endif
                    </td>
                    <td class="text-secondary" style="font-size: 0.8rem; max-width: 200px; white-space: normal;">
                        {{ $q->admin_notes ?: '—' }}
                    </td>
                    <td class="text-end" style="padding-right: 1.5rem;">
                        <div class="d-flex gap-1.5 justify-content-end flex-wrap">
                            <button type="button" class="btn btn-sm btn-outline-primary px-2.5 py-1 fw-semibold d-inline-flex align-items-center gap-1" data-bs-toggle="modal" data-bs-target="#quoteDetailsModal-{{ $q->id }}" style="border-radius: 6px; font-size: 0.78rem;">
                                <i class="fas fa-eye"></i> Details
                            </button>
                            @if($q->status == 'Quoted')
                                <form action="{{ route('customer.quotes.accept', $q->id) }}" method="POST">
                                    @csrf
                                    <button type="submit" class="btn btn-sm btn-success px-2.5 py-1 fw-bold d-inline-flex align-items-center gap-1 shadow-sm" style="border-radius: 6px; font-size: 0.78rem;">
                                        <i class="fas fa-check"></i> Accept
                                    </button>
                                </form>
                                <form action="{{ route('customer.quotes.reject', $q->id) }}" method="POST">
                                    @csrf
                                    <button type="submit" class="btn btn-sm btn-outline-danger px-2.5 py-1 fw-bold d-inline-flex align-items-center gap-1" style="border-radius: 6px; font-size: 0.78rem;">
                                        <i class="fas fa-times"></i> Reject
                                    </button>
                                </form>
                            @elseif($q->status == 'Accepted')
                                <span class="badge bg-emerald-50 text-success border border-success border-opacity-25 px-2.5 py-1 fw-bold d-inline-flex align-items-center" style="font-size: 0.72rem;">
                                    <i class="fas fa-box-check me-1"></i> Booked
                                </span>
                            @endif
                        </div>
                    </td>
                </tr>
                @empty
                <tr>
                    <td colspan="9" class="text-center py-5 text-secondary">
                        <i class="fas fa-file-signature mb-2 text-muted" style="font-size: 2.2rem; opacity: 0.4;"></i>
                        <div class="fw-semibold">No quotation requests found.</div>
                        <p class="text-muted small mt-1 mb-3">Submit your freight requirements to receive instant custom rates from our dispatchers.</p>
                        <a href="{{ route('customer.quote') }}" class="btn btn-sm btn-primary px-3 py-1.5 rounded-pill">
                            <i class="fas fa-plus-circle me-1"></i> Request Freight Quote
                        </a>
                    </td>
                </tr>
                @endforelse
            </tbody>
        </table>
    </div>

    <!-- Table Footer / Pagination -->
    <div class="p-3 border-top d-flex flex-column flex-sm-row justify-content-between align-items-center gap-2 text-secondary table-manager-footer" style="background: #ffffff; border-color: #e2e8f0 !important; font-size: 0.85rem;">
        <div id="showingCustomerQuotesText" class="table-showing-info">
            Showing <strong class="text-dark showing-start">1</strong> to <strong class="text-dark showing-end">{{ min(10, $quotes->count()) }}</strong> of <strong class="text-dark showing-total">{{ $quotes->count() }}</strong> inquiries
        </div>
        <div class="d-flex align-items-center gap-1.5 table-pagination-controls" id="customerQuotesPagination"></div>
    </div>
</div>

<!-- Quote Details Modals -->
@foreach($quotes as $q)
<div class="modal fade" id="quoteDetailsModal-{{ $q->id }}" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-lg modal-dialog-centered modal-dialog-scrollable">
        <div class="modal-content border-0 shadow-lg" style="border-radius: 14px;">
            <div class="modal-header border-bottom px-4 py-3" style="background: #f8fafc;">
                <div>
                    <h5 class="modal-title fw-bold text-dark mb-0">
                        <i class="fas fa-file-invoice text-primary me-2"></i>Quote Details: <span class="font-monospace text-primary">{{ $q->id }}</span>
                    </h5>
                    <div class="text-muted small">Submitted on {{ $q->created_at->format('M d, Y h:i A') }} &bull; Status: <strong>{{ $q->status }}</strong></div>
                </div>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body p-4">
                <!-- Route & Mode -->
                <div class="row g-3 mb-3">
                    <div class="col-md-6">
                        <div class="p-3 rounded border bg-light h-100">
                            <div class="text-uppercase fw-bold text-muted" style="font-size: 0.7rem;">Route</div>
                            <div class="fw-bold text-dark mt-1">{{ $q->origin }} <i class="fas fa-arrow-right text-primary mx-1"></i> {{ $q->destination }}</div>
                            @if($q->routing_types_parsed)
                                <div class="text-muted small mt-1">{{ $q->routing_types_parsed }}</div>
                            @endif
                        </div>
                    </div>
                    <div class="col-md-6">
                        <div class="p-3 rounded border bg-light h-100">
                            <div class="text-uppercase fw-bold text-muted" style="font-size: 0.7rem;">Freight & Cargo</div>
                            <div class="fw-bold text-dark mt-1">{{ $q->freight_type }} &bull; {{ $q->weight }} kg</div>
                            <div class="text-muted small mt-1">Dimensions: {{ $q->dimensions ?: 'Standard' }} &bull; Incoterms: {{ $q->incoterms_parsed }}</div>
                        </div>
                    </div>
                </div>

                <!-- Commercial Targets -->
                <div class="row g-3 mb-3">
                    <div class="col-6 col-md-4">
                        <div class="p-2.5 px-3 py-2 rounded border">
                            <div class="text-muted" style="font-size: 0.72rem;">Cargo Value</div>
                            <div class="fw-bold text-dark font-monospace">${{ number_format((float)($q->cargo_value ?: 0), 2) }}</div>
                        </div>
                    </div>
                    <div class="col-6 col-md-4">
                        <div class="p-2.5 px-3 py-2 rounded border">
                            <div class="text-muted" style="font-size: 0.72rem;">Your Target Rate</div>
                            <div class="fw-bold text-primary font-monospace">{{ $q->ideal_freight ? '$' . number_format((float)$q->ideal_freight, 2) : 'Open' }}</div>
                        </div>
                    </div>
                    <div class="col-12 col-md-4">
                        <div class="p-2.5 px-3 py-2 rounded border">
                            <div class="text-muted" style="font-size: 0.72rem;">Max Accepted Rate</div>
                            <div class="fw-bold text-dark font-monospace">{{ $q->accepted_freight ? '$' . number_format((float)$q->accepted_freight, 2) : 'Not Specified' }}</div>
                        </div>
                    </div>
                </div>

                <!-- Admin Pricing Breakdown -->
                @if($q->price)
                <div class="p-3 rounded border mb-3" style="background: #eff6ff; border-color: #bfdbfe !important;">
                    <div class="d-flex justify-content-between align-items-center mb-2">
                        <span class="fw-bold text-primary text-uppercase" style="font-size: 0.75rem;">Quoted Price Breakdown (USD)</span>
                        <span class="fw-bold text-dark fs-5 font-monospace">${{ number_format($q->price, 2) }}</span>
                    </div>
                    @if(is_array($q->charge_breakdown) && count($q->charge_breakdown) > 0)
                        <div class="bg-white rounded border p-2">
                            @foreach(\App\Models\Quote::CHARGE_FIELDS as $cKey => $cLabel)
                                <div class="d-flex justify-content-between py-1 border-bottom" style="font-size: 0.82rem; border-color: #f1f5f9 !important;">
                                    <span class="text-secondary">{{ $cLabel }}</span>
                                    <span class="fw-semibold text-dark font-monospace">${{ number_format((float)($q->charge_breakdown[$cKey] ?? 0), 2) }}</span>
                                </div>
                            @endforeach
                        </div>
                    @endif
                    @if($q->admin_notes)
                        <div class="mt-2 small text-dark"><strong>Admin Notes:</strong> {{ $q->admin_notes }}</div>
                    @endif
                </div>
                @endif

                <!-- Full Specifications Submitted -->
                @if($q->description)
                <div class="mb-3">
                    <div class="text-uppercase fw-bold text-muted mb-2" style="font-size: 0.72rem;">Submitted Specifications</div>
                    <div class="row g-2">
                        @foreach(explode("\n", $q->description) as $line)
                            @php $trimmed = trim($line); @endphp
                            @if($trimmed)
                                <div class="col-md-6">
                                    <div class="px-3 py-2 rounded border bg-white" style="font-size: 0.82rem; word-break: break-word;">{{ $trimmed }}</div>
                                </div>
                            @endif
                        @endforeach
                    </div>
                </div>
                @endif

                @if($q->attachment)
                <div class="p-3 rounded border bg-light d-flex justify-content-between align-items-center flex-wrap gap-2">
                    <span class="fw-semibold text-dark small"><i class="fas fa-paperclip me-1 text-primary"></i> Attached Document</span>
                    <a href="{{ asset($q->attachment) }}" target="_blank" class="btn btn-sm btn-outline-primary">View / Download</a>
                </div>
                @endif
            </div>
            <div class="modal-footer border-top px-4 py-2.5">
                <button type="button" class="btn btn-sm btn-secondary" data-bs-dismiss="modal">Close</button>
            </div>
        </div>
    </div>
</div>
@endforeach
@endsection

@section('scripts')
<script>
    document.addEventListener("DOMContentLoaded", function () {
        TableManager.init({
            table: '#customerQuotesTable',
            search: '#customerQuoteSearch',
            filters: [
                { selector: '#customerQuoteStatusFilter', attr: 'data-status', contains: true },
                { selector: '#customerQuoteModeFilter', attr: 'data-mode', contains: true }
            ],
            pageSize: 10,
            itemLabel: 'inquiries',
            paginationContainer: '#customerQuotesPagination',
            showingText: '#showingCustomerQuotesText'
        });

        // CSV Export
        const exportBtn = document.getElementById('exportCustomerQuotesCsvBtn');
        if (exportBtn) {
            exportBtn.addEventListener('click', function () {
                let csv = 'Quote ID,Date Requested,Freight Type,Origin,Destination,Weight (kg),Dimensions,Status,Price\n';
                document.querySelectorAll('#customerQuotesTable tbody tr.customer-quote-row').forEach(tr => {
                    if (tr.style.display !== 'none') {
                        const cols = tr.querySelectorAll('td');
                        if (cols.length >= 7) {
                            const id = cols[0].innerText.trim();
                            const date = cols[1].innerText.trim();
                            const type = cols[2].innerText.trim();
                            const originDest = cols[3].querySelectorAll('span');
                            const origin = originDest.length > 0 ? originDest[0].innerText.trim() : '';
                            const dest = originDest.length > 1 ? originDest[1].innerText.trim() : '';
                            const specs = cols[4].innerText.replace(/[\n\r]+/g, ' ').trim();
                            const status = cols[5].innerText.trim();
                            const price = cols[6].innerText.replace(/[\n\r]+/g, ' ').trim();

                            csv += `"${id}","${date}","${type}","${origin}","${dest}","${specs}","${status}","${price}"\n`;
                        }
                    }
                });
                const blob = new Blob([csv], { type: 'text/csv;charset=utf-8;' });
                const link = document.createElement('a');
                link.href = URL.createObjectURL(blob);
                link.download = `my_quotes_${new Date().toISOString().slice(0,10)}.csv`;
                link.click();
            });
        }
    });
</script>
@endsection

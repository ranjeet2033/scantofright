@extends('layouts.admin')

@section('content')
<!-- Page Header -->
<div class="page-header mb-4 d-flex justify-content-between align-items-center flex-wrap gap-3">
    <div>
        <h1 class="page-title m-0">Customer Quotes</h1>
        <div class="page-subtitle mt-1">Review quotation requests and assign custom freight pricing manually.</div>
    </div>
    <div class="d-flex align-items-center gap-2">
        <button class="btn btn-sm btn-outline-secondary d-inline-flex align-items-center gap-1.5" onclick="location.reload();" style="border-radius: 8px; font-weight: 600; font-size: 0.82rem; padding: 0.45rem 0.9rem;">
            <i class="fas fa-sync-alt"></i> Refresh
        </button>
        <a href="{{ route('admin.shipments.create') }}" class="btn btn-sm btn-primary d-inline-flex align-items-center gap-1.5" style="border-radius: 8px; font-weight: 600; font-size: 0.82rem; padding: 0.45rem 1rem;">
            <i class="fas fa-plus"></i> New Consignment
        </a>
    </div>
</div>

@if(session('success'))
    <div class="alert alert-success alert-dismissible fade show border-0 mb-4 text-white d-flex align-items-center shadow-sm" role="alert" style="background: #10b981; border-radius: 10px;">
        <i class="fas fa-check-circle me-2"></i> {{ session('success') }}
        <button type="button" class="btn-close btn-close-white ms-auto" data-bs-dismiss="alert" aria-label="Close"></button>
    </div>
@endif

<!-- Stats Grid -->
<div class="row mb-4 g-3">
    <div class="col-sm-6 col-xl-3">
        <div class="stat-card">
            <div class="stat-header">
                <span class="stat-title">Total Quote Requests</span>
                <div class="icon-box blue">
                    <i class="fas fa-file-invoice"></i>
                </div>
            </div>
            <div class="stat-value">{{ $totalQuotes }}</div>
            <div class="stat-subtext text-secondary">All inquiries received</div>
        </div>
    </div>
    
    <div class="col-sm-6 col-xl-3">
        <div class="stat-card">
            <div class="stat-header">
                <span class="stat-title">Pending Reviews</span>
                <div class="icon-box yellow">
                    <i class="fas fa-hourglass-half"></i>
                </div>
            </div>
            <div class="stat-value text-warning">{{ $pendingQuotes }}</div>
            <div class="stat-subtext text-secondary">Awaiting price assignment</div>
        </div>
    </div>
    
    <div class="col-sm-6 col-xl-3">
        <div class="stat-card">
            <div class="stat-header">
                <span class="stat-title">Currently Quoted</span>
                <div class="icon-box green">
                    <i class="fas fa-calculator"></i>
                </div>
            </div>
            <div class="stat-value text-primary">{{ $quotedQuotes }}</div>
            <div class="stat-subtext text-secondary">Rates sent to customers</div>
        </div>
    </div>
    
    <div class="col-sm-6 col-xl-3">
        <div class="stat-card">
            <div class="stat-header">
                <span class="stat-title">Accepted & Booked</span>
                <div class="icon-box purple">
                    <i class="fas fa-circle-check"></i>
                </div>
            </div>
            <div class="stat-value text-success">{{ $acceptedQuotes }}</div>
            <div class="stat-subtext text-secondary">Orders generated</div>
        </div>
    </div>
</div>

<!-- Integrated Table Card -->
<div class="table-card mb-4" id="quoteListViewCard">
    <!-- Header Row -->
    <div class="p-3.5 px-4 border-bottom bg-white d-flex flex-wrap justify-content-between align-items-center gap-3" style="border-color: #e2e8f0 !important; padding: 1.15rem 1.5rem;">
        <div>
            <div class="d-flex align-items-center gap-2">
                <div class="icon-box blue" style="width: 34px; height: 34px; border-radius: 8px; font-size: 0.9rem;">
                    <i class="fas fa-file-invoice"></i>
                </div>
                <h3 class="m-0 text-dark fw-bold" style="font-size: 1.1rem;">Quotation Registry</h3>
                <span class="badge bg-light text-secondary border ms-2" id="quoteCountBadge" style="font-size: 0.75rem;">Total: {{ count($quotes) }} Inquiries</span>
            </div>
            <p class="text-secondary small m-0 mt-1">Review customer quotation requests and assign custom freight rates</p>
        </div>

        <div class="d-flex align-items-center gap-2">
            <button class="btn btn-sm btn-outline-secondary d-inline-flex align-items-center gap-1.5 px-3 py-1.5" id="exportQuotesCsvBtn" style="border-radius: 8px; font-weight: 600; font-size: 0.82rem;">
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
                    <input type="text" id="quoteSearch" class="form-control form-control-sm ps-5 bg-white border" placeholder="Search quotes by ID, client name, email, phone, route, cargo specs..." style="border-radius: 8px; font-size: 0.825rem; padding-top: 0.5rem; padding-bottom: 0.5rem; border-color: #cbd5e1 !important;">
                </div>
            </div>

            <!-- Filter Status -->
            <div class="col-6 col-md-3 col-lg-3">
                <select id="filterStatus" class="form-select form-select-sm bg-white" style="border-radius: 8px; font-size: 0.825rem; border-color: #cbd5e1;">
                    <option value="">All Statuses</option>
                    <option value="pending">Pending Review</option>
                    <option value="quoted">Quoted</option>
                    <option value="accepted">Accepted</option>
                    <option value="rejected">Rejected</option>
                </select>
            </div>

            <!-- Filter Mode -->
            <div class="col-6 col-md-3 col-lg-3">
                <select id="filterMode" class="form-select form-select-sm bg-white" style="border-radius: 8px; font-size: 0.825rem; border-color: #cbd5e1;">
                    <option value="">All Freight Modes</option>
                    <option value="air">Air Freight</option>
                    <option value="sea">Sea / Ocean</option>
                    <option value="road">Road Freight</option>
                    <option value="rail">Rail Freight</option>
                    <option value="multimodal">Multimodal</option>
                </select>
            </div>
        </div>
    </div>

    <!-- Table -->
    <div class="table-responsive">
        <table class="table admin-table m-0 align-middle" id="quotesTable">
            <thead>
                <tr>
                    <th style="padding-left: 1.25rem; width: 105px;">Quote ID</th>
                    <th style="min-width: 165px;">Customer / Contact</th>
                    <th style="width: 125px;">Freight Mode</th>
                    <th style="min-width: 175px;">Route Details</th>
                    <th style="min-width: 170px;">Cargo Specifications</th>
                    <th style="width: 110px;">Status</th>
                    <th style="min-width: 125px;">Pricing / Rates</th>
                    <th style="width: 175px;" class="text-end pe-3">Actions</th>
                </tr>
            </thead>
            <tbody>
                @forelse($quotes as $q)
                @php
                    $cName = $q->contact_name_parsed !== 'Walk-in Client' ? $q->contact_name_parsed : ($q->user ? $q->user->name : 'Walk-in Client');
                    $cEmail = $q->contact_email_parsed !== 'N/A' ? $q->contact_email_parsed : ($q->user ? $q->user->email : 'N/A');
                    $cPhone = $q->contact_phone_parsed ?: ($q->user ? $q->user->phone : null);
                    $cCompany = $q->contact_company_parsed ?: ($q->user ? $q->user->company : null);
                @endphp
                <tr class="quote-row"
                    data-search="{{ strtolower($q->id . ' ' . $q->origin . ' ' . $q->destination . ' ' . $q->freight_type . ' ' . $cName . ' ' . $cEmail . ' ' . $cPhone . ' ' . $cCompany . ' ' . $q->commodity_parsed) }}"
                    data-status="{{ strtolower($q->status) }}"
                    data-mode="{{ strtolower($q->freight_type) }}">
                    
                    <!-- Quote ID -->
                    <td style="padding-left: 1.25rem;">
                        <span class="badge-code">
                            <i class="fas fa-hashtag text-muted" style="font-size: 0.65rem;"></i>{{ $q->id }}
                        </span>
                        <div class="text-muted" style="font-size: 0.68rem; margin-top: 2px;">
                            {{ $q->created_at ? $q->created_at->format('M d, Y') : 'Recent' }}
                        </div>
                    </td>

                    <!-- Customer / Contact -->
                    <td>
                        <div class="d-flex align-items-center gap-2">
                            <div class="customer-avatar" style="width: 32px; height: 32px; font-size: 0.72rem; flex-shrink: 0;">
                                @php
                                    $words = explode(' ', trim($cName));
                                    echo strtoupper(substr($words[0] ?? 'C', 0, 1) . substr($words[1] ?? '', 0, 1));
                                @endphp
                            </div>
                            <div style="min-width: 0;">
                                <div class="fw-bold text-dark text-truncate" style="font-size: 0.825rem; max-width: 150px;" title="{{ $cName }}">{{ $cName }}</div>
                                @if($cEmail !== 'N/A')
                                    <div class="text-secondary text-truncate" style="font-size: 0.7rem; max-width: 150px;" title="{{ $cEmail }}">
                                        <i class="far fa-envelope text-muted me-1"></i>{{ $cEmail }}
                                    </div>
                                @endif
                                @if($cPhone)
                                    <div class="text-secondary text-truncate" style="font-size: 0.7rem;">
                                        <i class="fas fa-phone-alt text-muted me-1"></i>{{ $cPhone }}
                                    </div>
                                @endif
                                @if($cCompany)
                                    <div class="mt-0.5">
                                        <span class="badge bg-light text-secondary border px-1 py-0" style="font-size: 0.625rem;">{{ $cCompany }}</span>
                                    </div>
                                @endif
                            </div>
                        </div>
                    </td>

                    <!-- Freight Mode -->
                    <td>
                        @php
                            $ft = strtolower(trim($q->freight_type));
                            $badgeClass = 'badge-freight-road';
                            $ftIcon = 'fa-truck';
                            $ftLabel = 'Road';
                            if (str_contains($ft, 'air')) {
                                $badgeClass = 'badge-freight-air';
                                $ftIcon = 'fa-plane';
                                $ftLabel = 'Air Freight';
                            } elseif (str_contains($ft, 'sea') || str_contains($ft, 'ocean')) {
                                $badgeClass = 'badge-freight-sea';
                                $ftIcon = 'fa-ship';
                                $ftLabel = 'Sea / Ocean';
                            } elseif (str_contains($ft, 'rail')) {
                                $badgeClass = 'badge-freight-rail';
                                $ftIcon = 'fa-train';
                                $ftLabel = 'Rail Freight';
                            } elseif (str_contains($ft, 'multi')) {
                                $badgeClass = 'badge-freight-multi';
                                $ftIcon = 'fa-cubes';
                                $ftLabel = 'Multimodal';
                            }
                        @endphp
                        <span class="badge-freight {{ $badgeClass }}">
                            <i class="fas {{ $ftIcon }}"></i>
                            <span>{{ $ftLabel }}</span>
                        </span>
                        @if($q->incoterms_parsed && $q->incoterms_parsed !== 'N/A')
                            <div class="mt-1">
                                <span class="badge bg-light text-dark border px-1.5 py-0" style="font-size: 0.65rem; font-weight: 700;">{{ $q->incoterms_parsed }}</span>
                            </div>
                        @endif
                    </td>

                    <!-- Route Details -->
                    <td>
                        <div class="d-flex flex-column gap-1" style="max-width: 190px;">
                            <div class="d-flex align-items-center gap-1.5 text-truncate" title="{{ $q->origin }}">
                                <span class="badge bg-success-subtle text-success border border-success-subtle px-1 py-0 rounded" style="font-size: 0.625rem; font-weight: 700;">FROM</span>
                                <span class="fw-semibold text-dark text-truncate" style="font-size: 0.78rem;">{{ $q->origin }}</span>
                            </div>
                            <div class="d-flex align-items-center gap-1.5 text-truncate" title="{{ $q->destination }}">
                                <span class="badge bg-danger-subtle text-danger border border-danger-subtle px-1 py-0 rounded" style="font-size: 0.625rem; font-weight: 700;">TO</span>
                                <span class="text-secondary text-truncate" style="font-size: 0.78rem;">{{ $q->destination }}</span>
                            </div>
                        </div>
                    </td>

                    <!-- Cargo Specifications -->
                    <td>
                        <div class="d-flex flex-column gap-1" style="min-width: 150px;">
                            <!-- Commodity -->
                            <div class="fw-bold text-dark text-truncate" style="font-size: 0.78rem; max-width: 160px;" title="{{ $q->commodity_parsed }}">
                                <i class="fas fa-box text-primary me-1" style="font-size: 0.68rem;"></i>{{ $q->commodity_parsed }}
                            </div>
                            <!-- Weight & Dims -->
                            <div class="d-flex align-items-center gap-1 text-secondary" style="font-size: 0.72rem;">
                                <span><i class="fas fa-weight-hanging text-muted me-1"></i><strong>{{ number_format((float)$q->weight) }}</strong> kg</span>
                                @if($q->dimensions && !str_contains(strtolower($q->dimensions), 'standard'))
                                    <span class="text-muted">|</span>
                                    <span title="{{ $q->dimensions }}">{{ Str::limit($q->dimensions, 12) }}</span>
                                @endif
                            </div>
                            <!-- Cargo Value in USD -->
                            @if($q->cargo_value)
                                <div>
                                    <span class="badge bg-success-subtle text-success border border-success-subtle px-1.5 py-0" style="font-size: 0.65rem; font-weight: 700;">
                                        Val: ${{ number_format((float)$q->cargo_value, 2) }}
                                    </span>
                                </div>
                            @endif
                        </div>
                    </td>

                    <!-- Status -->
                    <td>
                        @php $st = strtolower(trim($q->status)); @endphp
                        @if(str_contains($st, 'pending'))
                            <span class="status-capsule status-pending">
                                <i class="fas fa-hourglass-half" style="font-size: 0.65rem;"></i> Pending
                            </span>
                        @elseif(str_contains($st, 'quoted'))
                            <span class="status-capsule status-quoted">
                                <i class="fas fa-check" style="font-size: 0.65rem;"></i> Quoted
                            </span>
                        @elseif(str_contains($st, 'accepted'))
                            <span class="status-capsule status-accepted">
                                <i class="fas fa-check-double" style="font-size: 0.65rem;"></i> Accepted
                            </span>
                        @else
                            <span class="status-capsule status-rejected">
                                <i class="fas fa-times" style="font-size: 0.65rem;"></i> {{ $q->status }}
                            </span>
                        @endif
                    </td>

                    <!-- Pricing / Rates -->
                    <td>
                        @if($q->price)
                            <div class="fw-bold text-dark font-monospace" style="font-size: 0.85rem;">${{ number_format($q->price, 2) }}</div>
                        @else
                            <span class="badge bg-warning-subtle text-warning-emphasis border border-warning-subtle" style="font-size: 0.68rem; padding: 2px 7px;">
                                <i class="fas fa-clock me-1"></i>Unpriced
                            </span>
                        @endif

                        @if($q->ideal_freight)
                            <div class="text-muted" style="font-size: 0.68rem; margin-top: 2px;">
                                Target: <strong class="text-primary font-monospace">${{ number_format((float)$q->ideal_freight, 2) }}</strong>
                            </div>
                        @endif
                        @if($q->accepted_freight)
                            <div class="text-muted" style="font-size: 0.68rem; margin-top: 1px;">
                                Accepted: <strong class="text-dark font-monospace">${{ number_format((float)$q->accepted_freight, 2) }}</strong>
                            </div>
                        @endif
                    </td>

                    <!-- Action Buttons -->
                    <td class="text-end pe-3">
                        <div class="d-inline-flex align-items-center gap-1.5">
                            <!-- Quick View Modal Trigger -->
                            <button type="button" class="btn btn-sm btn-outline-secondary d-inline-flex align-items-center gap-1 py-1 px-2" data-bs-toggle="modal" data-bs-target="#quoteDetailModal{{ $q->id }}" style="border-radius: 6px; font-size: 0.75rem; font-weight: 600;" title="View all specifications">
                                <i class="fas fa-eye text-primary"></i> Details
                            </button>

                            <!-- Review & Assign Price -->
                            <a href="{{ route('admin.quotes.edit', $q->id) }}" class="btn-action-primary py-1 px-2.5" style="border-radius: 6px; font-size: 0.75rem; font-weight: 700;">
                                <i class="fas fa-pencil"></i>
                                <span>Price</span>
                            </a>
                        </div>
                    </td>
                </tr>

                <!-- Full Specifications Modal for this Quote -->
                <div class="modal fade" id="quoteDetailModal{{ $q->id }}" tabindex="-1" aria-labelledby="modalLabel{{ $q->id }}" aria-hidden="true">
                    <div class="modal-dialog modal-lg modal-dialog-centered modal-dialog-scrollable">
                        <div class="modal-content border-0 shadow" style="border-radius: 14px; overflow: hidden;">
                            <div class="modal-header bg-light border-bottom p-3 px-4">
                                <div>
                                    <h5 class="modal-title fw-bold text-dark m-0" id="modalLabel{{ $q->id }}">
                                        <i class="fas fa-file-invoice text-primary me-2"></i> Quotation Specifications Dossier
                                    </h5>
                                    <div class="text-muted small mt-1">Reference: <strong>#{{ $q->id }}</strong> &bull; Submitted: {{ $q->created_at ? $q->created_at->format('M d, Y h:i A') : 'N/A' }}</div>
                                </div>
                                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                            </div>

                            <div class="modal-body p-4">
                                <!-- Section 1: Customer & Contact Person Details -->
                                <div class="p-3 mb-3 rounded" style="background: #f8fafc; border: 1px solid #e2e8f0;">
                                    <div class="text-secondary fw-bold small text-uppercase mb-2" style="letter-spacing: 0.4px;">
                                        <i class="fas fa-user-circle text-primary me-1"></i> Customer & Contact Information
                                    </div>
                                    <div class="row g-2">
                                        <div class="col-sm-6">
                                            <span class="text-muted small d-block">Contact Name:</span>
                                            <span class="fw-bold text-dark">{{ $cName }}</span>
                                        </div>
                                        <div class="col-sm-6">
                                            <span class="text-muted small d-block">Contact Email:</span>
                                            <span class="fw-bold text-dark">{{ $cEmail }}</span>
                                        </div>
                                        @if($cPhone)
                                        <div class="col-sm-6">
                                            <span class="text-muted small d-block">Contact Phone:</span>
                                            <span class="fw-bold text-dark">{{ $cPhone }}</span>
                                        </div>
                                        @endif
                                        @if($cCompany)
                                        <div class="col-sm-6">
                                            <span class="text-muted small d-block">Company / Organization:</span>
                                            <span class="fw-bold text-dark">{{ $cCompany }}</span>
                                        </div>
                                        @endif
                                    </div>
                                </div>

                                <!-- Section 2: Complete Route & Logistics Corridor -->
                                <div class="p-3 mb-3 rounded" style="background: #f8fafc; border: 1px solid #e2e8f0;">
                                    <div class="text-secondary fw-bold small text-uppercase mb-2" style="letter-spacing: 0.4px;">
                                        <i class="fas fa-route text-primary me-1"></i> Routing & Logistics Parameters
                                    </div>
                                    <div class="row g-2">
                                        <div class="col-sm-6">
                                            <span class="text-muted small d-block">Origin (From):</span>
                                            <span class="fw-bold text-dark"><i class="fas fa-map-marker-alt text-success me-1"></i> {{ $q->origin }}</span>
                                        </div>
                                        <div class="col-sm-6">
                                            <span class="text-muted small d-block">Destination (To):</span>
                                            <span class="fw-bold text-dark"><i class="fas fa-flag text-danger me-1"></i> {{ $q->destination }}</span>
                                        </div>
                                        <div class="col-sm-4">
                                            <span class="text-muted small d-block">Transport Mode:</span>
                                            <span class="badge bg-primary-subtle text-primary border border-primary-subtle">{{ $q->freight_type }}</span>
                                        </div>
                                        <div class="col-sm-4">
                                            <span class="text-muted small d-block">Incoterms:</span>
                                            <span class="badge bg-light text-dark border">{{ $q->incoterms_parsed }}</span>
                                        </div>
                                        <div class="col-sm-4">
                                            <span class="text-muted small d-block">Routing Type:</span>
                                            <span class="fw-semibold text-dark small">{{ $q->routing_types_parsed ?: 'Standard Corridor' }}</span>
                                        </div>
                                    </div>
                                </div>

                                <!-- Section 3: Cargo Specifications & Valuation -->
                                <div class="p-3 mb-3 rounded" style="background: #f8fafc; border: 1px solid #e2e8f0;">
                                    <div class="text-secondary fw-bold small text-uppercase mb-2" style="letter-spacing: 0.4px;">
                                        <i class="fas fa-boxes-stacked text-primary me-1"></i> Cargo Specifications & Measurements
                                    </div>
                                    <div class="row g-2">
                                        <div class="col-sm-6">
                                            <span class="text-muted small d-block">Commodity Profile:</span>
                                            <span class="fw-bold text-dark">{{ $q->commodity_parsed }}</span>
                                        </div>
                                        <div class="col-sm-6">
                                            <span class="text-muted small d-block">Total Gross Weight:</span>
                                            <span class="fw-bold text-dark">{{ number_format($q->weight, 2) }} kg</span>
                                        </div>
                                        <div class="col-sm-6">
                                            <span class="text-muted small d-block">Dimensions (L x W x H):</span>
                                            <span class="fw-bold text-dark">{{ $q->dimensions }}</span>
                                        </div>
                                        <div class="col-sm-6">
                                            <span class="text-muted small d-block">Estimated Cargo Value:</span>
                                            <span class="fw-bold text-success font-monospace">${{ number_format($q->cargo_value ?: 0, 2) }}</span>
                                        </div>
                                        @if($q->container_parsed || $q->load_type_parsed)
                                        <div class="col-sm-6">
                                            <span class="text-muted small d-block">Container / Load Type:</span>
                                            <span class="fw-semibold text-dark">{{ $q->load_type_parsed }} {{ $q->container_parsed }}</span>
                                        </div>
                                        @endif
                                        @if(str_contains(strtolower($q->oog_parsed), 'yes'))
                                        <div class="col-sm-6">
                                            <span class="text-muted small d-block">OOG / Heavy Lift:</span>
                                            <span class="badge bg-danger-subtle text-danger border border-danger-subtle">Out of Gauge (Yes)</span>
                                        </div>
                                        @endif
                                    </div>
                                </div>

                                <!-- Section 4: Pricing Target & Commercial Extras -->
                                <div class="p-3 mb-3 rounded" style="background: #eff6ff; border: 1px solid #bfdbfe;">
                                    <div class="text-primary fw-bold small text-uppercase mb-2" style="letter-spacing: 0.4px;">
                                        <i class="fas fa-hand-holding-dollar me-1"></i> Customer Rate Expectations & Insurance
                                    </div>
                                    <div class="row g-2">
                                        <div class="col-sm-4">
                                            <span class="text-secondary small d-block">Target / Ideal Rate:</span>
                                            <span class="fw-bold font-monospace" style="color: #1e40af; font-size: 1.05rem;">
                                                {{ $q->ideal_freight ? '$' . number_format((float)$q->ideal_freight, 2) : 'Open for Quote' }}
                                            </span>
                                        </div>
                                        <div class="col-sm-4">
                                            <span class="text-secondary small d-block">Customer Accepted Rate:</span>
                                            <span class="fw-bold font-monospace text-dark" style="font-size: 1.05rem;">
                                                {{ $q->accepted_freight ? '$' . number_format((float)$q->accepted_freight, 2) : 'Not specified' }}
                                            </span>
                                        </div>
                                        <div class="col-sm-4">
                                            <span class="text-secondary small d-block">Marine Insurance:</span>
                                            <span class="badge {{ str_contains(strtolower($q->insurance_parsed), 'yes') || str_contains(strtolower($q->insurance_parsed), 'request') ? 'bg-success text-white' : 'bg-light text-secondary border' }}">
                                                {{ $q->insurance_parsed }}
                                            </span>
                                        </div>
                                    </div>
                                </div>

                                <!-- Section 5: Handling Notes & Attachment -->
                                @if($q->handling_notes_parsed)
                                <div class="p-3 mb-3 rounded" style="background: #f8fafc; border: 1px solid #e2e8f0;">
                                    <div class="text-secondary fw-bold small text-uppercase mb-1" style="letter-spacing: 0.4px;">
                                        <i class="fas fa-clipboard-list text-primary me-1"></i> Customer Handling Instructions
                                    </div>
                                    <div class="text-dark small" style="white-space: pre-wrap;">{{ $q->handling_notes_parsed }}</div>
                                </div>
                                @endif

                                @if($q->attachment)
                                <div class="p-3 rounded d-flex justify-content-between align-items-center" style="background: #f0fdf4; border: 1px solid #bbf7d0;">
                                    <div>
                                        <div class="fw-bold text-dark small"><i class="fas fa-file-invoice text-success me-1"></i> Customer Uploaded Document</div>
                                        <div class="text-muted small">Invoice, packing list or technical specification sheet</div>
                                    </div>
                                    <a href="{{ asset($q->attachment) }}" target="_blank" class="btn btn-sm btn-success d-inline-flex align-items-center gap-1 font-weight-bold" style="border-radius: 6px;">
                                        <i class="fas fa-download"></i> View / Download
                                    </a>
                                </div>
                                @endif
                            </div>

                            <div class="modal-footer bg-light border-top p-3 px-4 d-flex justify-content-between align-items-center">
                                <button type="button" class="btn btn-sm btn-secondary" data-bs-dismiss="modal" style="border-radius: 8px;">Close</button>
                                <a href="{{ route('admin.quotes.edit', $q->id) }}" class="btn btn-sm btn-primary d-inline-flex align-items-center gap-1.5 px-3 py-1.5" style="border-radius: 8px; font-weight: 700; background: #2563eb;">
                                    <i class="fas fa-calculator"></i> Assign Price & Review
                                </a>
                            </div>
                        </div>
                    </div>
                </div>
                @empty
                <tr>
                    <td colspan="8" class="text-center py-5 text-secondary">
                        <i class="fas fa-file-invoice mb-3 text-muted" style="font-size: 2.2rem; opacity: 0.35;"></i>
                        <div class="fw-bold text-dark">No customer quotations found</div>
                        <p class="text-muted small m-0 mt-1">Quotes submitted by customers will show up here automatically.</p>
                    </td>
                </tr>
                @endforelse
            </tbody>
        </table>
    </div>

    <!-- Table Footer / Pagination -->
    <div class="p-3 border-top d-flex flex-column flex-sm-row justify-content-between align-items-center gap-2 text-secondary table-manager-footer" style="background: #ffffff; border-color: #e2e8f0 !important; font-size: 0.85rem;">
        <div id="showingQuotesText" class="table-showing-info">
            Showing <strong class="text-dark showing-start">1</strong> to <strong class="text-dark showing-end">{{ min(10, count($quotes)) }}</strong> of <strong class="text-dark showing-total">{{ count($quotes) }}</strong> quotation inquiries
        </div>
        <div class="d-flex align-items-center gap-1.5 table-pagination-controls" id="quotesPagination"></div>
    </div>
</div>
@endsection

@section('scripts')
<script>
    document.addEventListener("DOMContentLoaded", function () {
        const quoteTableMgr = TableManager.init({
            table: '#quotesTable',
            search: '#quoteSearch',
            filters: [
                { selector: '#filterStatus', attr: 'data-status', isStatus: true, contains: true },
                { selector: '#filterMode', attr: 'data-mode', isMode: true, contains: true }
            ],
            pageSize: 10,
            itemLabel: 'quotations',
            paginationContainer: '#quotesPagination',
            showingText: '#showingQuotesText',
            countBadge: '#quoteCountBadge'
        });

        // CSV Export Handler
        const exportBtn = document.getElementById("exportQuotesCsvBtn");
        if (exportBtn) {
            exportBtn.addEventListener("click", function () {
                let csv = [];
                const rows = document.querySelectorAll("#quotesTable tr");
                for (let i = 0; i < rows.length; i++) {
                    if (rows[i].style.display === "none") continue;
                    let row = [], cols = rows[i].querySelectorAll("td, th");
                    for (let j = 0; j < cols.length - 1; j++) {
                        let cleanText = cols[j].innerText.replace(/(\r\n|\n|\r)/gm, " ").trim();
                        row.push('"' + cleanText + '"');
                    }
                    if (row.length > 0) csv.push(row.join(","));
                }
                const csvFile = new Blob([csv.join("\n")], { type: "text/csv" });
                const downloadLink = document.createElement("a");
                downloadLink.download = `Scan2Freight_Quotes_${new Date().toISOString().slice(0,10)}.csv`;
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

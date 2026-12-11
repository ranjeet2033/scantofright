@extends('layouts.admin')

@section('content')
<style>
    .form-card {
        background: var(--admin-card-bg);
        border: 1px solid var(--admin-border);
        border-radius: 12px;
        padding: 2rem;
        margin-bottom: 2rem;
    }
    
    .form-section-title {
        display: flex;
        align-items: center;
        gap: 0.75rem;
        color: var(--admin-text-primary);
        font-size: 1.25rem;
        margin-bottom: 0.5rem;
        font-weight: 600;
    }
    
    .form-section-subtitle {
        color: var(--admin-text-secondary);
        font-size: 0.875rem;
        margin-bottom: 2rem;
    }
    
    .field-label {
        color: var(--admin-text-primary);
        font-size: 0.875rem;
        font-weight: 500;
        margin-bottom: 0.5rem;
        display: block;
    }
    
    .form-control-dark {
        width: 100%;
        background: var(--admin-bg);
        border: 1px solid var(--admin-border);
        color: var(--admin-text-primary);
        border-radius: 8px;
        padding: 0.75rem 1rem;
        outline: none;
    }
    
    .form-control-dark:focus {
        border-color: rgba(37, 99, 235, 0.4);
    }
    
    .filter-select {
        background: var(--admin-bg);
        border: 1px solid var(--admin-border);
        color: var(--admin-text-primary);
        border-radius: 8px;
        padding: 0.75rem 2.5rem 0.75rem 1rem;
        appearance: none;
        background-image: url("data:image/svg+xml;charset=UTF-8,%3csvg xmlns='http://www.w3.org/2000/svg' viewBox='0 0 24 24' fill='none' stroke='%23a1a1aa' stroke-width='2' stroke-linecap='round' stroke-linejoin='round'%3e%3cpolyline points='6 9 12 15 18 9'%3e%3c/polyline%3e%3c/svg%3e");
        background-repeat: no-repeat;
        background-position: right 0.75rem center;
        background-size: 1em;
        width: 100%;
        outline: none;
    }

    .btn-outline {
        background: transparent;
        border: 1px solid #cbd5e1;
        color: #64748b;
        padding: 0.6rem 1.25rem;
        border-radius: 8px;
        font-size: 0.875rem;
        display: inline-flex;
        align-items: center;
        gap: 0.5rem;
        text-decoration: none;
    }
    
    .btn-white {
        background: #2563eb;
        color: #fff;
        border: none;
        padding: 0.6rem 1.25rem;
        border-radius: 8px;
        font-size: 0.875rem;
        font-weight: 600;
    }

    .info-tile {
        background: #f8fafc;
        border: 1px solid #e2e8f0;
        padding: 1.15rem 1.25rem;
        border-radius: 12px;
        transition: border-color 0.15s ease;
    }

    .info-tile:hover {
        border-color: #cbd5e1;
    }

    .tile-kicker {
        font-size: 0.7rem;
        text-transform: uppercase;
        font-weight: 700;
        color: #64748b;
        letter-spacing: 0.06em;
    }

    .spec-item {
        background: #ffffff;
        border: 1px solid #e2e8f0;
        border-radius: 10px;
        padding: 0.65rem 0.9rem;
        height: 100%;
    }

    .pricing-sticky {
        top: 84px;
    }

    @media (max-width: 991px) {
        .pricing-sticky {
            position: static !important;
        }
    }

    .spec-badge {
        display: inline-flex;
        align-items: center;
        gap: 0.4rem;
        padding: 0.25rem 0.65rem;
        border-radius: 6px;
        font-size: 0.75rem;
        font-weight: 700;
    }
</style>

<div class="page-header mb-4 d-flex justify-content-between align-items-center flex-wrap gap-3">
    <div>
        <h1 class="page-title d-flex align-items-center gap-2 m-0">
            <i class="fas fa-file-invoice-dollar text-primary"></i> Review & Price Quote Request
        </h1>
        <div class="page-subtitle mt-1">Complete customer-submitted freight requirements, routing, and commercial pricing.</div>
    </div>
    <a href="{{ route('admin.quotes.index') }}" class="btn btn-sm btn-outline-secondary d-inline-flex align-items-center gap-1.5" style="border-radius: 8px; font-weight: 600;">
        <i class="fas fa-arrow-left"></i> Back to Quotations Registry
    </a>
</div>

@if($errors->any())
    <div class="alert alert-danger mb-4" style="background: #fef2f2; border: 1px solid #fecaca; color: #991b1b; border-radius: 10px;">
        <ul class="mb-0">
            @foreach($errors->all() as $error)
                <li>{{ $error }}</li>
            @endforeach
        </ul>
    </div>
@endif

<div class="row g-4">
    <!-- Specifications on the Left (Spacious) -->
    <div class="col-lg-8">
        <div class="form-card" style="background: #ffffff; border: 1px solid #e2e8f0; padding: 1.75rem; border-radius: 14px; margin-bottom: 1.5rem;">
            <div class="d-flex justify-content-between align-items-center flex-wrap gap-2 mb-2">
                <h3 class="form-section-title m-0" style="color: #0f172a;">
                    <i class="fas fa-clipboard-check text-primary"></i> Complete Quotation Dossier
                </h3>
                <span class="badge bg-primary-subtle text-primary border border-primary-subtle px-3 py-1.5" style="font-size: 0.78rem; font-weight: 700; border-radius: 8px;">
                    Ref: {{ $quote->id }}
                </span>
            </div>
            <div class="form-section-subtitle mb-4">All parameters and specifications entered by the customer in the quote wizard</div>

            <!-- Overview Grid (Customer, Route, Reference) -->
            <div class="row g-3 mb-4">
                <!-- Quote Reference & Status -->
                <div class="col-md-4">
                    <div class="info-tile h-100">
                        <div class="tile-kicker">Quotation ID & Status</div>
                        <div class="fw-bold fs-5 mt-1 text-primary font-monospace">{{ $quote->id }}</div>
                        <div class="mt-2">
                            @php $st = strtolower(trim($quote->status)); @endphp
                            @if(str_contains($st, 'pending'))
                                <span class="badge bg-warning-subtle text-warning-emphasis border border-warning-subtle px-2 py-0.5" style="font-size: 0.72rem; font-weight: 700;">
                                    <i class="fas fa-clock me-1"></i> Awaiting Pricing
                                </span>
                            @elseif(str_contains($st, 'quoted'))
                                <span class="badge bg-primary-subtle text-primary border border-primary-subtle px-2 py-0.5" style="font-size: 0.72rem; font-weight: 700;">
                                    <i class="fas fa-check me-1"></i> Quoted (${{ number_format($quote->price, 2) }})
                                </span>
                            @elseif(str_contains($st, 'accepted'))
                                <span class="badge bg-success-subtle text-success border border-success-subtle px-2 py-0.5" style="font-size: 0.72rem; font-weight: 700;">
                                    <i class="fas fa-check-double me-1"></i> Accepted & Booked
                                </span>
                            @else
                                <span class="badge bg-secondary-subtle text-secondary border px-2 py-0.5" style="font-size: 0.72rem; font-weight: 700;">
                                    {{ $quote->status }}
                                </span>
                            @endif
                        </div>
                    </div>
                </div>

                <!-- Customer & Contact Person Details -->
                <div class="col-md-4">
                    <div class="info-tile h-100">
                        <div class="text-secondary" style="font-size: 0.72rem; text-transform: uppercase; font-weight: 800; color: #64748b; letter-spacing: 0.5px;">Customer & Contact</div>
                        @php
                            $cName = $quote->contact_name_parsed !== 'Walk-in Client' ? $quote->contact_name_parsed : ($quote->user ? $quote->user->name : 'Walk-in Client');
                            $cEmail = $quote->contact_email_parsed !== 'N/A' ? $quote->contact_email_parsed : ($quote->user ? $quote->user->email : 'N/A');
                            $cPhone = $quote->contact_phone_parsed ?: ($quote->user ? $quote->user->phone : null);
                            $cCompany = $quote->contact_company_parsed ?: ($quote->user ? $quote->user->company : null);
                        @endphp
                        <div class="fw-bold mt-1 text-dark" style="font-size: 0.92rem;">{{ $cName }}</div>
                        <div class="text-secondary small mt-1"><i class="far fa-envelope text-muted me-1"></i>{{ $cEmail }}</div>
                        @if($cPhone)
                            <div class="text-secondary small mt-1"><i class="fas fa-phone-alt text-muted me-1"></i>{{ $cPhone }}</div>
                        @endif
                        @if($cCompany)
                            <div class="mt-1"><span class="badge bg-white text-secondary border px-1.5 py-0.5" style="font-size: 0.68rem;"><i class="fas fa-building text-muted me-1"></i>{{ $cCompany }}</span></div>
                        @endif
                    </div>
                </div>

                <!-- Complete Route & Departure/Arrival Types -->
                <div class="col-md-4">
                    <div class="info-tile h-100">
                        <div class="text-secondary" style="font-size: 0.72rem; text-transform: uppercase; font-weight: 800; color: #64748b; letter-spacing: 0.5px;">Logistics Route</div>
                        <div class="fw-bold mt-1 text-dark" style="font-size: 0.85rem;">
                            <span class="badge bg-success-subtle text-success border border-success-subtle px-1 py-0 me-1" style="font-size: 0.65rem;">FROM</span>
                            {{ $quote->origin }}
                        </div>
                        <div class="fw-bold mt-1.5 text-dark" style="font-size: 0.85rem;">
                            <span class="badge bg-danger-subtle text-danger border border-danger-subtle px-1 py-0 me-1" style="font-size: 0.65rem;">TO</span>
                            {{ $quote->destination }}
                        </div>
                        @if($quote->routing_types_parsed)
                            <div class="text-muted small mt-2" style="font-size: 0.72rem;">
                                <i class="fas fa-map-signs text-muted me-1"></i>{{ $quote->routing_types_parsed }}
                            </div>
                        @endif
                    </div>
                </div>
            </div>

            <!-- Parameters Tile: Freight Mode, Cargo Specs & Valuation -->
            <div class="info-tile mb-4">
                <div class="d-flex justify-content-between align-items-center mb-3">
                    <div class="text-secondary" style="font-size: 0.75rem; text-transform: uppercase; font-weight: 800; color: #64748b; letter-spacing: 0.5px;">
                        <i class="fas fa-boxes-stacked text-primary me-1"></i> Cargo & Freight Parameters
                    </div>
                    <span class="badge bg-white text-dark border px-2 py-1" style="font-size: 0.75rem;">
                        <i class="fas fa-cubes text-primary me-1"></i> {{ $quote->freight_type }}
                    </span>
                </div>
                
                <div class="row g-3">
                    <!-- Commodity -->
                    <div class="col-sm-6 col-md-4">
                        <span class="text-secondary d-block" style="font-size: 0.75rem; font-weight: 600;">Commodity & Classification:</span>
                        <span class="fw-bold text-dark" style="font-size: 0.92rem;">{{ $quote->commodity_parsed }}</span>
                    </div>

                    <!-- Gross Weight -->
                    <div class="col-sm-6 col-md-4">
                        <span class="text-secondary d-block" style="font-size: 0.75rem; font-weight: 600;">Total Cargo Weight:</span>
                        <span class="fw-bold text-dark" style="font-size: 0.92rem;">
                            <i class="fas fa-weight-hanging text-muted me-1"></i>{{ number_format($quote->weight, 2) }} kg
                        </span>
                    </div>

                    <!-- Dimensions -->
                    <div class="col-sm-6 col-md-4">
                        <span class="text-secondary d-block" style="font-size: 0.75rem; font-weight: 600;">Dimensions (L x W x H):</span>
                        <span class="fw-bold text-dark" style="font-size: 0.92rem;">
                            <i class="fas fa-ruler-combined text-muted me-1"></i>{{ $quote->dimensions ?: 'Standard Cargo Dims' }}
                        </span>
                    </div>

                    <!-- Declared Cargo Value -->
                    <div class="col-sm-6 col-md-4">
                        <span class="text-secondary d-block" style="font-size: 0.75rem; font-weight: 600;">Estimated Cargo Value:</span>
                        <span class="fw-bold text-success font-monospace" style="font-size: 1.05rem;">
                            ${{ number_format($quote->cargo_value ?: 0, 2) }}
                        </span>
                    </div>

                    <!-- Incoterms -->
                    <div class="col-sm-6 col-md-4">
                        <span class="text-secondary d-block" style="font-size: 0.75rem; font-weight: 600;">Incoterms:</span>
                        <span class="badge bg-primary-subtle text-primary border border-primary-subtle px-2 py-0.5" style="font-size: 0.78rem; font-weight: 700;">
                            {{ $quote->incoterms_parsed }}
                        </span>
                    </div>

                    <!-- Load / Container Type -->
                    <div class="col-sm-6 col-md-4">
                        <span class="text-secondary d-block" style="font-size: 0.75rem; font-weight: 600;">Load / Container Type:</span>
                        <span class="fw-bold text-dark" style="font-size: 0.9rem;">
                            {{ $quote->load_type_parsed ?: ($quote->container_parsed ?: 'Standard Consignment') }}
                        </span>
                    </div>
                </div>
            </div>

            <!-- Commercial Pricing Targets from Customer -->
            <div class="info-tile mb-4" style="background: #eff6ff; border-color: #bfdbfe;">
                <div class="text-secondary mb-3" style="font-size: 0.75rem; text-transform: uppercase; font-weight: 800; color: #1e40af; letter-spacing: 0.5px;">
                    <i class="fas fa-hand-holding-dollar text-primary me-1"></i> Customer Target Rates & Insurance
                </div>
                <div class="row g-3">
                    <div class="col-sm-6 col-md-4">
                        <span class="text-secondary d-block" style="font-size: 0.75rem; font-weight: 600; color: #1e3a8a !important;">Customer Ideal / Target Rate:</span>
                        <span class="fw-bold font-monospace" style="font-size: 1.1rem; color: #1e40af;">
                            @if($quote->ideal_freight)
                                ${{ number_format((float)$quote->ideal_freight, 2) }}
                            @else
                                <span class="text-muted" style="font-size: 0.85rem;">Open for Quote</span>
                            @endif
                        </span>
                    </div>

                    <div class="col-sm-6 col-md-4">
                        <span class="text-secondary d-block" style="font-size: 0.75rem; font-weight: 600; color: #1e3a8a !important;">Customer Accepted Rate:</span>
                        <span class="fw-bold font-monospace" style="font-size: 1.1rem; color: #0f172a;">
                            @if($quote->accepted_freight)
                                ${{ number_format((float)$quote->accepted_freight, 2) }}
                            @else
                                <span class="text-muted" style="font-size: 0.85rem;">Not Specified</span>
                            @endif
                        </span>
                    </div>

                    <div class="col-sm-6 col-md-4">
                        <span class="text-secondary d-block" style="font-size: 0.75rem; font-weight: 600; color: #1e3a8a !important;">Marine & Transit Insurance:</span>
                        @if(str_contains(strtolower($quote->insurance_parsed), 'yes') || str_contains(strtolower($quote->insurance_parsed), 'request'))
                            <span class="badge bg-success text-white px-2 py-0.5" style="font-size: 0.75rem; font-weight: 700;">
                                <i class="fas fa-shield-alt me-1"></i> Requested
                            </span>
                        @else
                            <span class="badge bg-secondary-subtle text-secondary border px-2 py-0.5" style="font-size: 0.75rem;">
                                Not Requested
                            </span>
                        @endif
                    </div>
                </div>
            </div>

            <!-- Complete Client Specifications, Handling Notes & OOG -->
            @if($quote->description)
            <div class="info-tile mb-4">
                <div class="text-secondary mb-3" style="font-size: 0.75rem; text-transform: uppercase; font-weight: 800; color: #64748b; letter-spacing: 0.5px;">
                    <i class="fas fa-list-check text-primary me-1"></i> All Client Specifications Breakdown
                </div>
                <div class="row g-2">
                    @foreach(explode("\n", $quote->description) as $line)
                        @php $trimmed = trim($line); @endphp
                        @if($trimmed)
                            @if(strpos($trimmed, ':') !== false && count(explode(':', $trimmed, 2)) === 2)
                                @php
                                    $parts = explode(':', $trimmed, 2);
                                    $label = trim($parts[0]);
                                    $value = trim($parts[1]);
                                @endphp
                                <div class="col-md-6">
                                    <div class="spec-item">
                                        <div class="tile-kicker">{{ $label }}</div>
                                        <div style="font-size: 0.88rem; font-weight: 600; color: #0f172a; margin-top: 3px; word-break: break-word;">{{ $value }}</div>
                                    </div>
                                </div>
                            @else
                                <div class="col-12">
                                    <div class="spec-item" style="color: #334155; font-weight: 500; font-size: 0.88rem; word-break: break-word;">{{ $trimmed }}</div>
                                </div>
                            @endif
                        @endif
                    @endforeach
                </div>
            </div>
            @endif

            <!-- Attachment Document -->
            @if($quote->attachment)
            <div class="info-tile" style="background: #f0fdf4; border-color: #bbf7d0;">
                <div class="d-flex justify-content-between align-items-center flex-wrap gap-2">
                    <div>
                        <div class="text-secondary" style="font-size: 0.72rem; text-transform: uppercase; font-weight: 800; color: #15803d; letter-spacing: 0.5px;">Customer Uploaded Document</div>
                        <div class="fw-bold text-dark mt-0.5" style="font-size: 0.85rem;">Invoice, Packing List or Specification Sheet</div>
                    </div>
                    <a href="{{ asset($quote->attachment) }}" target="_blank" class="btn btn-sm btn-success d-inline-flex align-items-center gap-1.5" style="border-radius: 8px; font-weight: 700; padding: 0.5rem 1rem;">
                        <i class="fas fa-file-download"></i> View / Download Document
                    </a>
                </div>
            </div>
            @endif
        </div>
    </div>

    <!-- Pricing Action Form on the Right -->
    <div class="col-lg-4">
        <div class="form-card sticky-top pricing-sticky" style="background: #ffffff; border: 1px solid #e2e8f0; padding: 1.75rem; border-radius: 14px;">
            <form action="{{ route('admin.quotes.update', $quote->id) }}" method="POST">
                @csrf
                
                <div class="form-section-title" style="color: #0f172a;">
                    <i class="fas fa-calculator text-primary"></i> Assign Freight Pricing
                </div>
                <div class="form-section-subtitle mb-3">Enter itemized USD ($) charges below — total calculates automatically.</div>

                @php
                    $existingCharges = is_array($quote->charge_breakdown) ? $quote->charge_breakdown : [];
                @endphp

                <!-- 8 Itemized Charges -->
                <div class="mb-3">
                    @foreach(\App\Models\Quote::CHARGE_FIELDS as $fieldKey => $fieldLabel)
                        <div class="mb-2">
                            <label class="field-label mb-1" style="font-size: 0.78rem; color: #334155; font-weight: 600;">{{ $fieldLabel }}</label>
                            <div class="input-group input-group-sm">
                                <span class="input-group-text bg-white border" style="border-color: #cbd5e1; font-weight: 700; color: #2563eb;">$</span>
                                <input type="number"
                                       name="{{ $fieldKey }}"
                                       step="0.01"
                                       min="0"
                                       class="form-control charge-input"
                                       value="{{ old($fieldKey, isset($existingCharges[$fieldKey]) ? $existingCharges[$fieldKey] : '') }}"
                                       placeholder="0.00"
                                       style="border-color: #cbd5e1; color: #0f172a; font-weight: 600;">
                            </div>
                        </div>
                    @endforeach
                </div>

                <!-- Total Quotation Price in USD -->
                <div class="mb-3 p-3 rounded" style="background: #eff6ff; border: 1px solid #bfdbfe;">
                    <span class="field-label mb-1" style="color: #1e40af; font-weight: 700;">Total Quotation Price (USD $) <span class="text-danger">*</span></span>
                    <div class="input-group">
                        <span class="input-group-text bg-white border" style="border-color: #93c5fd; font-weight: 800; color: #1d4ed8;">$</span>
                        <input type="number" id="total-quote-price" name="price" step="0.01" min="0" class="form-control" value="{{ old('price', $quote->price ?: '') }}" placeholder="0.00" required style="border-color: #93c5fd; color: #0f172a; font-weight: 800; font-size: 1.1rem;">
                    </div>
                    <div class="form-text small mt-1.5 d-flex flex-wrap gap-2">
                        @if($quote->ideal_freight)
                            <span class="text-primary"><i class="fas fa-bullseye me-1"></i>Target: <strong>${{ number_format((float)$quote->ideal_freight, 2) }}</strong></span>
                        @endif
                        @if($quote->accepted_freight)
                            <span class="text-secondary"><i class="fas fa-handshake me-1"></i>Max: <strong>${{ number_format((float)$quote->accepted_freight, 2) }}</strong></span>
                        @endif
                    </div>
                </div>

                <div class="mb-4">
                    <span class="field-label" style="color: #334155; font-weight: 700;">Review Status</span>
                    <select name="status" class="form-select" required style="border-color: #cbd5e1; color: #0f172a; font-weight: 600;">
                        <option value="Quoted" {{ ($quote->status == 'Quoted' || ($quote->status == 'Pending Review' && !$quote->price)) ? 'selected' : '' }}>Quoted (Send Rate to Customer)</option>
                        <option value="Pending Review" {{ ($quote->status == 'Pending Review' && $quote->price) ? 'selected' : '' }}>Pending Review (Hold)</option>
                        <option value="Accepted" {{ $quote->status == 'Accepted' ? 'selected' : '' }}>Accepted (Confirmed)</option>
                        <option value="Rejected" {{ $quote->status == 'Rejected' ? 'selected' : '' }}>Rejected</option>
                    </select>
                </div>

                <div class="mb-4">
                    <span class="field-label" style="color: #334155; font-weight: 700;">Admin Notes & Explanation</span>
                    <textarea name="admin_notes" class="form-control" rows="4" placeholder="Explain freight calculation, carrier transit time, or special terms..." style="border-color: #cbd5e1; color: #0f172a; font-size: 0.88rem;">{{ $quote->admin_notes }}</textarea>
                    <div class="form-text text-muted small mt-1">This note is displayed to the customer on their app and quotation card.</div>
                </div>

                <div class="pt-3 border-top d-flex gap-2" style="border-color: #e2e8f0 !important;">
                    <a href="{{ route('admin.quotes.index') }}" class="btn btn-outline-secondary flex-grow-1" style="border-radius: 8px; font-weight: 600;">Cancel</a>
                    <button type="submit" class="btn btn-primary flex-grow-1" style="border-radius: 8px; font-weight: 700; background: #2563eb;">
                        <i class="fas fa-paper-plane me-1"></i> Save & Send Price
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>

<script>
    (function() {
        const chargeInputs = document.querySelectorAll('.charge-input');
        const totalInput = document.getElementById('total-quote-price');
        if (!chargeInputs.length || !totalInput) return;

        function recalculateTotal() {
            let sum = 0;
            let anyFilled = false;
            chargeInputs.forEach((input) => {
                const raw = input.value.trim();
                if (raw !== '') {
                    anyFilled = true;
                    const val = parseFloat(raw);
                    if (!isNaN(val) && val >= 0) {
                        sum += val;
                    }
                }
            });
            if (anyFilled) {
                totalInput.value = sum.toFixed(2);
            }
        }

        chargeInputs.forEach((input) => {
            input.addEventListener('input', recalculateTotal);
        });
    })();
</script>
@endsection

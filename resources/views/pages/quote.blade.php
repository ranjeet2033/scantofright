@extends('layouts.app')
@section('content')
<!-- Bootstrap CSS CDN for form styling and grid alignment -->
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/bootstrap/5.3.0/css/bootstrap.min.css">
<style>
    a {
        text-decoration: none !important;
    }
    .quote-page-wrapper {
        background-color: #f8fafc;
        min-height: 100vh;
        font-family: 'Inter', 'Outfit', sans-serif;
    }

    /* Top Banner */
    .quote-banner {
        background: linear-gradient(90deg, rgba(30,39,46,0.95) 0%, rgba(0,128,128,0.7) 100%), url('{{ asset('images/hero.webp') }}') center/cover;
        color: white;
        padding: 60px 0;
        text-align: center;
    }

    .quote-banner h2 {
        font-size: 2.2rem;
        margin: 0 0 10px 0;
        font-weight: 800;
        letter-spacing: -0.5px;
    }

    .quote-subtext-container {
        padding: 20px 0;
        text-align: center;
        background-color: #f8fafc;
    }
    
    .quote-subtext {
        font-size: 0.9rem;
        color: #64748b;
        margin: 0;
    }

    /* Main Wizard Container */
    .wizard-container {
        background: #ffffff;
        border-radius: 6px;
        box-shadow: 0 4px 12px rgba(0,0,0,0.05);
        border: 1px solid #e2e8f0;
        margin-bottom: 50px;
        overflow: hidden;
    }

    /* Wizard Header & Steps */
    .wizard-header {
        display: flex;
        justify-content: space-between;
        align-items: center;
        padding: 25px 30px;
        border-bottom: 1px solid #f1f5f9;
    }

    .wizard-title {
        color: var(--primary-color);
        font-size: 1.4rem;
        font-weight: 700;
        margin: 0;
    }

    .wizard-steps {
        font-size: 0.75rem;
        font-weight: 700;
        letter-spacing: 1px;
    }

    .wizard-steps .step {
        color: #94a3b8;
        margin-left: 8px;
    }
    
    .wizard-steps .step.active {
        color: var(--primary-color);
    }

    /* Form Body */
    .wizard-body {
        padding: 30px;
    }

    /* Section Headers */
    .section-header {
        font-size: 0.9rem;
        font-weight: 800;
        color: #000;
        margin-bottom: 20px;
        display: flex;
        align-items: center;
    }

    .section-header::before {
        content: '';
        display: inline-block;
        width: 4px;
        height: 16px;
        background-color: #000;
        margin-right: 10px;
    }

    /* Form Controls */
    .form-label {
        font-size: 0.8rem;
        font-weight: 700;
        color: #000;
        margin-bottom: 6px;
    }

    .form-control, .form-select {
        border-radius: 4px;
        border: 1px solid #cbd5e1;
        padding: 8px 12px;
        font-size: 0.9rem;
        color: #334155;
    }

    .form-control:focus, .form-select:focus {
        border-color: var(--primary-color);
        box-shadow: 0 0 0 2px rgba(0, 128, 128, 0.1);
    }

    /* Gray Card for Items */
    .item-card {
        background-color: #f4f7f9;
        border-radius: 6px;
        padding: 20px;
        margin-bottom: 20px;
    }

    /* Wizard Footer Buttons */
    .wizard-footer {
        display: flex;
        gap: 15px;
        margin-top: 30px;
    }

    .btn-wizard-back {
        background-color: #fff;
        border: 1px solid #cbd5e1;
        color: #64748b;
        padding: 12px 20px;
        border-radius: 4px;
        font-weight: 600;
        flex: 1;
        text-align: center;
        transition: all 0.2s;
    }

    .btn-wizard-back:hover {
        background-color: #f1f5f9;
        color: #334155;
    }

    .btn-wizard-next {
        background-color: var(--accent);
        border: 1px solid var(--accent);
        color: white;
        padding: 12px 20px;
        border-radius: 4px;
        font-weight: 600;
        flex: 2; /* Make it wider */
        text-align: center;
        transition: all 0.2s;
        cursor: pointer;
    }

    .btn-wizard-next:hover {
        background-color: #c0392b;
        border-color: #c0392b;
    }

    /* Hide steps initially */
    .wizard-step-content {
        display: none;
    }

    .wizard-step-content.active {
        display: block;
        animation: fadeIn 0.3s;
    }

    @keyframes fadeIn {
        from { opacity: 0; transform: translateY(5px); }
        to { opacity: 1; transform: translateY(0); }
    }
    
    @media (max-width: 768px) {
        .quote-banner { padding: 40px 15px; }
        .wizard-container { margin-bottom: 30px; }
        .wizard-header { padding: 20px 15px; }
        .wizard-body { padding: 20px 15px; }
        .quote-banner h2 { font-size: 1.8rem; }
        .wizard-title { font-size: 1.2rem; }
        .quote-page-wrapper.pt-5 { padding-top: 1.5rem !important; }
    }
</style>

<div class="quote-banner">
    <div class="container">
        <h2>Request a Smart Quote</h2>
        <p style="margin: 0; opacity: 0.9; font-size: 1.1rem;">Provide your freight routing and cargo specs to calculate our customized rates.</p>
    </div>
</div>

<div class="quote-page-wrapper pt-5">
    
    <div class="container">
        <div class="row justify-content-center">
            <div class="col-lg-10">
                
                @if(session('success'))
                    <div class="alert alert-success mt-3 mb-4">
                        {{ session('success') }}
                    </div>
                @endif

                <div class="wizard-container">
                    <!-- Header -->
                    <div class="wizard-header">
                        <h3 class="wizard-title">Scan2Freight Smart Quote</h3>
                    </div>

                    <!-- Form -->
                    <form action="{{ route('public.quote.submit') }}" method="POST" enctype="multipart/form-data" id="quoteForm">
                        @csrf
                        <div class="wizard-body">

                            <!-- SECTION 1: ROUTE -->
                            <div class="section-content mb-5">
                                <div class="section-header">1. LOGISTICS & ROUTING</div>
                                
                                <div class="row g-4 mb-4">
                                    <div class="col-md-6">
                                        <label class="form-label">Transport Mode</label>
                                        <select name="mode" id="modeSelect" class="form-select" onchange="toggleCargoMode()" required>
                                            <option value="Multimodal / Combined Transport">Multimodal / Combined Transport</option>
                                            <option value="Sea">Sea Freight</option>
                                            <option value="Air">Air Freight</option>
                                            <option value="Road">Road Freight</option>
                                        </select>
                                    </div>
                                    <div class="col-md-6">
                                        <label class="form-label">Incoterms</label>
                                        <select name="incoterms" class="form-select">
                                            <option value="">Unknown (Select Incoterm if known)</option>
                                            <option value="EXW">EXW - Ex Works (Buyer collects from Seller's premises)</option>
                                            <option value="FCA">FCA - Free Carrier (Seller delivers to Buyer's nominated carrier)</option>
                                            <option value="CPT">CPT - Carriage Paid To (Seller pays freight to destination)</option>
                                            <option value="CIP">CIP - Carriage & Insurance Paid To (Seller pays freight & insurance)</option>
                                            <option value="DAP">DAP - Delivered At Place (Seller delivers to named place, import clearance by Buyer)</option>
                                            <option value="DPU">DPU - Delivered at Place Unloaded (Seller unloads goods at destination)</option>
                                            <option value="DDP">DDP - Delivered Duty Paid (Seller pays all costs including import duties/taxes)</option>
                                            <option value="FAS">FAS - Free Alongside Ship (Seller places goods next to vessel at port)</option>
                                            <option value="FOB">FOB - Free On Board (Seller loads goods onto vessel at port)</option>
                                            <option value="CFR">CFR - Cost and Freight (Seller pays freight to port, no insurance)</option>
                                            <option value="CIF">CIF - Cost, Insurance & Freight (Seller pays freight & marine insurance to port)</option>
                                        </select>
                                    </div>

                                    <div class="col-md-4">
                                        <label class="form-label">Origin Country <span class="text-danger">*</span></label>
                                        <select name="origin_country" id="originCountry" class="form-select" required>
                                            <option value="">Select Country</option>
                                            @foreach($countries ?? [] as $country)
                                                <option value="{{ $country }}">{{ $country }}</option>
                                            @endforeach
                                        </select>
                                    </div>
                                    <div class="col-md-4">
                                        <label class="form-label">Origin Town / City <span class="text-danger">*</span></label>
                                        <input type="text" name="origin_city" id="originCity" class="form-control" value="{{ request('origin_city') }}" required>
                                    </div>
                                    <div class="col-md-4">
                                        <label class="form-label">Departure Type</label>
                                        <select name="departure_type" class="form-select">
                                            <option value="Commercial Address">Commercial Address</option>
                                            <option value="Residential Address">Residential Address</option>
                                            <option value="Sea Port">Sea Port</option>
                                            <option value="Airport">Airport</option>
                                        </select>
                                    </div>

                                    <div class="col-md-4">
                                        <label class="form-label">Destination Country <span class="text-danger">*</span></label>
                                        <select name="destination_country" id="destinationCountry" class="form-select" required>
                                            <option value="">Select Country</option>
                                            @foreach($countries ?? [] as $country)
                                                <option value="{{ $country }}">{{ $country }}</option>
                                            @endforeach
                                        </select>
                                    </div>
                                    <div class="col-md-4">
                                        <label class="form-label">Destination Town / City <span class="text-danger">*</span></label>
                                        <input type="text" name="destination_city" id="destinationCity" class="form-control" value="{{ request('destination_city') }}" required>
                                    </div>
                                    <div class="col-md-4">
                                        <label class="form-label">Arrival Type</label>
                                        <select name="arrival_type" class="form-select">
                                            <option value="Commercial Address">Commercial Address</option>
                                            <option value="Residential Address">Residential Address</option>
                                            <option value="Sea Port">Sea Port</option>
                                            <option value="Airport">Airport</option>
                                        </select>
                                    </div>

                                    <div class="col-md-4">
                                        <label class="form-label">Arrival Date</label>
                                        <input type="date" name="arrival_date" class="form-control">
                                    </div>
                                </div>
                            </div>

                            <!-- SECTION 2: CARGO -->
                            <div class="section-content mb-5">
                                
                                <!-- 2. COMMODITY PROFILE -->
                                <div class="commodity-profile-card mb-4" style="background-color: #f0f7ff; border: 1px solid #bae0ff; border-radius: 6px; padding: 20px;">
                                    <div class="section-header" style="margin-top: -5px;">2. COMMODITY PROFILE</div>
                                    <div class="row g-4">
                                        <div class="col-md-6">
                                            <label class="form-label">Broad Commodity Class <span class="text-danger">*</span></label>
                                            <select name="commodity_class" class="form-select" required>
                                                <option value="General Cargo">General Cargo</option>
                                                <option value="Perishable / Temp Controlled">Perishable / Temp Controlled</option>
                                                <option value="Hazardous / Dangerous">Hazardous / Dangerous Goods</option>
                                                <option value="Oversized">Oversized / Heavy Lift</option>
                                                <option value="Vehicles">Vehicles / RoRo</option>
                                            </select>
                                        </div>
                                        <div class="col-md-6">
                                            <label class="form-label">Specific Description <span class="text-danger">*</span></label>
                                            <input type="text" name="commodity_description" class="form-control" required placeholder="e.g. Auto parts, electronics, fresh fruits">
                                        </div>
                                    </div>
                                </div>

                                <!-- 3. CARGO LINE-ITEM SPECIFICATIONS -->
                                <div class="d-flex justify-content-between align-items-center mb-3">
                                    <div class="section-header mb-0">3. CARGO LINE-ITEM SPECIFICATIONS</div>
                                    <div class="d-flex align-items-center" style="font-size: 0.8rem; font-weight: 600;">
                                        <span class="me-2 text-muted">Measurement System:</span>
                                        <select class="form-select form-select-sm" style="width: auto; font-size: 0.8rem; padding: 2px 24px 2px 8px;">
                                            <option>Metric (tons / kg / cm)</option>
                                            <option>Imperial (lbs / inches)</option>
                                        </select>
                                    </div>
                                </div>
                                
                                <!-- SEA CARGO FIELDS -->
                                <div id="seaFields" style="display:block;">
                                    <div class="item-card bg-light border" style="border-radius: 6px; padding: 20px;">
                                        <div class="text-muted fw-bold mb-3" style="font-size: 0.85rem;">Cargo Item #1</div>
                                        <div class="row g-4 mb-3">
                                            <div class="col-md-4">
                                                <label class="form-label">LCL / FCL <span class="text-danger">*</span></label>
                                                <select name="sea_lcl_fcl" class="form-select">
                                                    <option value="LCL">LCL</option>
                                                    <option value="FCL">FCL</option>
                                                </select>
                                            </div>
                                            <div class="col-md-4">
                                                <label class="form-label">Container Type <span class="text-danger">*</span></label>
                                                <select name="sea_container" class="form-select">
                                                    <option value="20ft">20ft</option>
                                                    <option value="40ft">40ft</option>
                                                    <option value="40HC">40HC</option>
                                                    <option value="20RF">20RF</option>
                                                    <option value="40RF">40RF</option>
                                                </select>
                                            </div>
                                            <div class="col-md-4">
                                                <label class="form-label">Total Weight (kg) <span class="text-danger">*</span></label>
                                                <input type="number" name="sea_weight" class="form-control">
                                            </div>
                                        </div>
                                        <div class="row g-4 align-items-end">
                                            <div class="col-md-8">
                                                <div class="row g-2">
                                                    <div class="col-4">
                                                        <label class="form-label">Length (cm) <span class="text-danger">*</span></label>
                                                        <input type="number" name="sea_length" class="form-control">
                                                    </div>
                                                    <div class="col-4">
                                                        <label class="form-label">Width (cm) <span class="text-danger">*</span></label>
                                                        <input type="number" name="sea_width" class="form-control">
                                                    </div>
                                                    <div class="col-4">
                                                        <label class="form-label">Height (cm) <span class="text-danger">*</span></label>
                                                        <input type="number" name="sea_height" class="form-control">
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                </div>

                                <!-- AIR CARGO FIELDS -->
                                <div id="airFields" style="display:none;">
                                    <div class="item-card bg-light border" style="border-radius: 6px; padding: 20px;">
                                        <div class="text-muted fw-bold mb-3" style="font-size: 0.85rem;">Cargo Item #1</div>
                                        <div class="row g-4 mb-3">
                                            <div class="col-md-4">
                                                <label class="form-label">Packaging Type <span class="text-danger">*</span></label>
                                                <select name="air_packaging" class="form-select">
                                                    <option value="Boxes / Cartons">Boxes / Cartons</option>
                                                    <option value="Pallets">Pallets</option>
                                                    <option value="Crates">Crates</option>
                                                </select>
                                            </div>
                                            <div class="col-md-4">
                                                <label class="form-label">Number of packages <span class="text-danger">*</span></label>
                                                <input type="number" name="air_packages" class="form-control">
                                            </div>
                                            <div class="col-md-4">
                                                <label class="form-label">Total Gross Weight (kg) <span class="text-danger">*</span></label>
                                                <input type="number" name="air_total_weight" class="form-control">
                                            </div>
                                        </div>
                                        <div class="row g-4 align-items-end mb-3">
                                            <div class="col-md-8">
                                                <div class="row g-2">
                                                    <div class="col-4">
                                                        <label class="form-label">Length (cm) <span class="text-danger">*</span></label>
                                                        <input type="number" name="air_length" class="form-control">
                                                    </div>
                                                    <div class="col-4">
                                                        <label class="form-label">Width (cm) <span class="text-danger">*</span></label>
                                                        <input type="number" name="air_width" class="form-control">
                                                    </div>
                                                    <div class="col-4">
                                                        <label class="form-label">Height (cm) <span class="text-danger">*</span></label>
                                                        <input type="number" name="air_height" class="form-control">
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                        
                                        <!-- Air specific toggle for OOG -->
                                        <div class="form-check form-switch mt-2">
                                            <input class="form-check-input" type="checkbox" id="oogSwitchAir" name="is_oog" value="1" onchange="toggleOogFields('Air')">
                                            <label class="form-check-label fw-bold" for="oogSwitchAir" style="font-size: 0.85rem;"> This is Out of Gauge (OOG) Cargo</label>
                                        </div>
                                    </div>
                                </div>

                                <!-- OOG FIELDS (Toggled) -->
                                <div id="oogFields" style="display:none;" class="mt-3">
                                    <div class="item-card" style="background-color: #fff5f5; border: 1px solid #ffcccc; border-radius: 6px; padding: 20px;">
                                        <div class="text-danger fw-bold mb-3" style="font-size: 0.85rem;"><i class="fas fa-exclamation-triangle me-1"></i> OOG Specifications</div>
                                        <div class="row g-3">
                                            <div class="col-md-6">
                                                <label class="form-label">Dimension per piece (L x W x H) <span class="text-danger">*</span></label>
                                                <input type="text" name="oog_dim_per_piece" class="form-control">
                                            </div>
                                            <div class="col-md-6">
                                                <label class="form-label">Weight per piece (kg) <span class="text-danger">*</span></label>
                                                <input type="number" name="oog_weight_per_piece" class="form-control">
                                            </div>
                                            <div class="col-md-12">
                                                <label class="form-label">Attach picture of the cargo <span class="text-danger">*</span></label>
                                                <input type="file" name="oog_picture" class="form-control bg-white" accept="image/*">
                                            </div>
                                        </div>
                                    </div>
                                </div>

                                <div class="mt-3">
                                    <button type="button" class="btn btn-outline-primary btn-sm px-3 fw-bold" style="border-radius: 4px;" onclick="addCargoItem()">
                                        <i class="fas fa-plus me-1"></i> Add Another Item Type
                                    </button>
                                </div>
                            </div>

                            <!-- SECTION 3: EXTRAS -->
                            <div class="section-content mb-3">
                                <div class="section-header">4. ADDITIONAL REQUIREMENTS & NOTES</div>
                                
                                <div class="form-check form-switch mb-4">
                                    <input class="form-check-input" type="checkbox" id="insuranceSwitch" name="insurance_required" value="1">
                                    <label class="form-check-label fw-bold" for="insuranceSwitch"> Insurance Required</label>
                                </div>

                                <div class="row g-4 mb-4">
                                    <div class="col-md-6">
                                        <label class="form-label">Accepted Freight (Rate)</label>
                                        <input type="number" name="accepted_freight" class="form-control" placeholder="e.g. 100000" step="any">
                                    </div>
                                    <div class="col-md-6">
                                        <label class="form-label">Ideal Freight (Target Rate)</label>
                                        <input type="number" name="ideal_freight" class="form-control" placeholder="e.g. 80000" step="any">
                                    </div>
                                    <div class="col-md-12">
                                        <label class="form-label">Attachment (Invoice, Packing List, or Specs)</label>
                                        <input type="file" name="attachment" class="form-control bg-white">
                                    </div>
                                </div>

                                <div class="mb-4">
                                    <label class="form-label">Shipment Notes / Handling Instructions</label>
                                    <textarea name="notes" class="form-control" rows="4" placeholder="Any handling instructions, special requirements, or additional details about your shipment...">{{ request('notes') }}</textarea>
                                </div>

                                <div class="section-header mt-4">5. CONTACT INFORMATION</div>
                                <div class="row g-3 mb-4">
                                    <div class="col-md-6">
                                        <label class="form-label">Your Name <span class="text-danger">*</span></label>
                                        <input type="text" name="contact_name" class="form-control" value="{{ request('name') }}" required>
                                    </div>
                                    <div class="col-md-6">
                                        <label class="form-label">Company Name</label>
                                        <input type="text" name="contact_company" class="form-control" value="{{ request('company') }}">
                                    </div>
                                    <div class="col-md-6">
                                        <label class="form-label">Email Address <span class="text-danger">*</span></label>
                                        <input type="email" name="contact_email" class="form-control" value="{{ request('email') }}" required>
                                    </div>
                                    <div class="col-md-6">
                                        <label class="form-label">Phone Number <span class="text-danger">*</span></label>
                                        <input type="tel" name="contact_phone" class="form-control" value="{{ request('phone') }}" required>
                                    </div>
                                </div>
                                
                                <div class="wizard-footer">
                                    <button type="submit" class="btn-wizard-next w-100 fs-5 py-3">Submit Rate Request</button>
                                </div>
                            </div>

                        </div>
                    </form>
                </div>
                
            </div>
        </div>
    </div>
</div>

<script>
    function toggleCargoMode() {
        const mode = document.getElementById('modeSelect').value;
        if(mode === 'Sea Freight' || mode === 'Sea' || mode.includes('Sea')) {
            document.getElementById('seaFields').style.display = 'block';
            document.getElementById('airFields').style.display = 'none';
        } else if (mode === 'Air Freight' || mode === 'Air' || mode.includes('Air')) {
            document.getElementById('seaFields').style.display = 'none';
            document.getElementById('airFields').style.display = 'block';
        } else {
            document.getElementById('seaFields').style.display = 'block';
            document.getElementById('airFields').style.display = 'none';
        }
    }

    function toggleOogFields(mode) {
        let isChecked = false;
        if(mode === 'Air') {
            const sw = document.getElementById('oogSwitchAir');
            if(sw) isChecked = sw.checked;
        } else {
            const sw = document.getElementById('oogSwitch');
            if(sw) isChecked = sw.checked;
        }
        
        const oogFields = document.getElementById('oogFields');
        if (isChecked) {
            oogFields.style.display = 'block';
        } else {
            oogFields.style.display = 'none';
        }
    }
    
    let itemCount = 1;
    function addCargoItem() {
        itemCount++;
        const mode = document.getElementById('modeSelect').value;
        let container;
        
        if(mode === 'Air Freight' || mode === 'Air' || mode.includes('Air')) {
            container = document.getElementById('airFields');
        } else {
            container = document.getElementById('seaFields');
        }
        
        const originalCard = container.querySelector('.item-card');
        
        if(originalCard) {
            const clone = originalCard.cloneNode(true);
            const oogToggle = clone.querySelector('.form-check');
            if (oogToggle) oogToggle.remove();
            
            const titleEl = clone.querySelector('.text-muted.fw-bold');
            if(titleEl) {
                titleEl.innerHTML = `Cargo Item #${itemCount} <button type="button" class="btn btn-sm btn-link text-danger p-0 ms-3 text-decoration-none" onclick="this.closest('.item-card').remove()">Remove</button>`;
            }
            
            clone.querySelectorAll('input').forEach(input => {
                if(input.type === 'number' || input.type === 'text') {
                    input.value = '';
                }
            });
            
            clone.querySelectorAll('input, select').forEach(input => {
                if(input.name && !input.name.includes('[]')) {
                    input.name = input.name + '[]'; 
                }
            });
            
            if (itemCount === 2) {
                originalCard.querySelectorAll('input, select').forEach(input => {
                    if(input.name && !input.name.includes('[]')) {
                        input.name = input.name + '[]';
                    }
                });
            }
            
            container.appendChild(clone);
        }
    }

    document.addEventListener('DOMContentLoaded', () => {
        const urlParams = new URLSearchParams(window.location.search);
        const modeParam = urlParams.get('mode');
        if (modeParam) {
            const select = document.getElementById('modeSelect');
            if (select) {
                for (let i = 0; i < select.options.length; i++) {
                    if (select.options[i].value.toLowerCase() === modeParam.toLowerCase() || 
                        select.options[i].text.toLowerCase().includes(modeParam.toLowerCase())) {
                        select.selectedIndex = i;
                        const event = new Event('change');
                        select.dispatchEvent(event);
                        break;
                    }
                }
            }
        }
        toggleCargoMode(); // Ensure correct fields are showing on load
    });
</script>
@endsection


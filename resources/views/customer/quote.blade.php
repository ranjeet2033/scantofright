@extends('layouts.customer')

@section('content')
<style>
    .wizard-container {
        background: #ffffff;
        border: 1px solid #e2e8f0;
        border-radius: 12px;
        box-shadow: 0 2px 8px rgba(0, 0, 0, 0.04);
        margin-bottom: 30px;
        overflow: hidden;
    }

    .wizard-header {
        display: flex;
        justify-content: space-between;
        align-items: center;
        padding: 20px 30px;
        border-bottom: 1px solid #e2e8f0;
        background: #f8fafc;
    }

    .wizard-title {
        color: #0f172a !important;
        font-size: 1.3rem;
        font-weight: 700;
        margin: 0;
    }

    .wizard-steps {
        font-size: 0.8rem;
        font-weight: 700;
        letter-spacing: 0.5px;
    }

    .wizard-steps .step {
        color: #94a3b8;
        margin-left: 6px;
    }
    
    .wizard-steps .step.active {
        color: #2563eb !important;
    }

    .wizard-body {
        padding: 30px;
    }

    .section-header {
        font-size: 0.95rem;
        font-weight: 800;
        color: #0f172a !important;
        margin-bottom: 20px;
        display: flex;
        align-items: center;
    }

    .section-header::before {
        content: '';
        display: inline-block;
        width: 4px;
        height: 16px;
        background-color: #2563eb;
        margin-right: 10px;
        border-radius: 2px;
    }

    .form-label {
        font-size: 0.825rem;
        font-weight: 700;
        color: #0f172a !important;
        margin-bottom: 6px;
        display: block;
    }

    .form-control, .form-select {
        border-radius: 6px;
        border: 1px solid #cbd5e1;
        padding: 9px 12px;
        font-size: 0.9rem;
        color: #0f172a !important;
        background-color: #ffffff;
    }

    .form-control:focus, .form-select:focus {
        border-color: #2563eb;
        box-shadow: 0 0 0 3px rgba(37, 99, 235, 0.1);
    }

    .item-card {
        background-color: #f8fafc;
        border: 1px solid #e2e8f0;
        border-radius: 8px;
        padding: 20px;
        margin-bottom: 20px;
    }

    .wizard-footer {
        display: flex;
        gap: 15px;
        margin-top: 30px;
    }

    .btn-wizard-back {
        background-color: #ffffff;
        border: 1px solid #cbd5e1;
        color: #475569 !important;
        padding: 12px 20px;
        border-radius: 6px;
        font-weight: 600;
        flex: 1;
        text-align: center;
        transition: all 0.2s;
        cursor: pointer;
    }

    .btn-wizard-back:hover {
        background-color: #f1f5f9;
        color: #0f172a !important;
    }

    .btn-wizard-next {
        background-color: #2563eb;
        border: 1px solid #2563eb;
        color: #ffffff !important;
        padding: 12px 20px;
        border-radius: 6px;
        font-weight: 600;
        flex: 2;
        text-align: center;
        transition: all 0.2s;
        cursor: pointer;
    }

    .btn-wizard-next:hover {
        background-color: #1d4ed8;
    }

    .wizard-step-content {
        display: none;
    }

    .wizard-step-content.active {
        display: block;
        animation: fadeIn 0.3s;
    }

    @keyframes fadeIn {
        from { opacity: 0; transform: translateY(4px); }
        to { opacity: 1; transform: translateY(0); }
    }
</style>

<div class="page-header mb-4">
    <div>
        <h1 class="page-title">Request a Smart Quote</h1>
        <div class="page-subtitle mt-1">Provide your complete freight routing and cargo specifications to receive customized pricing.</div>
    </div>
</div>

<div class="row justify-content-center">
    <div class="col-lg-12">
        
        @if(session('success'))
            <div class="alert alert-success mt-2 mb-4 text-white" style="background: #10b981; border: none;">
                <i class="fas fa-check-circle me-2"></i> {{ session('success') }}
            </div>
        @endif

        @if($errors->any())
            <div class="alert alert-danger mt-2 mb-4" style="background: #fef2f2; border: 1px solid #fecaca; color: #991b1b; border-radius: 10px;">
                <ul class="mb-0 ps-3">
                    @foreach($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        <div id="quoteWizardAlert" class="alert alert-danger mt-2 mb-4 d-none" style="background: #fef2f2; border: 1px solid #fecaca; color: #991b1b; border-radius: 10px;"></div>

        <div class="wizard-container">
            <!-- Header -->
            <div class="wizard-header">
                <h3 class="wizard-title"><i class="fas fa-calculator text-primary me-2"></i> Freight Quote Wizard</h3>
                <div class="wizard-steps">
                    <span class="step active" id="stepIndicator1">1. ROUTE & LOGISTICS</span> / 
                    <span class="step" id="stepIndicator2">2. CARGO SPECS</span> / 
                    <span class="step" id="stepIndicator3">3. EXTRAS & CONFIRM</span>
                </div>
            </div>

            <!-- Form -->
            <form action="{{ route('customer.quote.store') }}" method="POST" id="customerQuoteForm" enctype="multipart/form-data" novalidate>
                @csrf
                <div class="wizard-body">

                    <!-- STEP 1: ROUTE & LOGISTICS -->
                    <div class="wizard-step-content active" id="step1">
                        <div class="section-header">1. LOGISTICS & ROUTING PARAMETERS</div>
                        
                        <div class="row g-4 mb-4">
                            <div class="col-md-6">
                                <label class="form-label">Transport Mode <span class="text-danger">*</span></label>
                                <select name="mode" id="modeSelect" class="form-select" required>
                                    <option value="Multimodal / Combined Transport">Multimodal / Combined Transport</option>
                                    <option value="Sea Freight">Sea Freight</option>
                                    <option value="Air Freight">Air Freight</option>
                                    <option value="Road Freight">Road Freight</option>
                                    <option value="Rail Freight">Rail Freight</option>
                                </select>
                            </div>
                            <div class="col-md-6">
                                <label class="form-label">Incoterms (If applicable)</label>
                                <select name="incoterms" class="form-select">
                                    <option value="">Unknown (Select Incoterm if known)</option>
                                    <option value="EXW">EXW - Ex Works (Buyer collects from Seller's premises)</option>
                                    <option value="FCA">FCA - Free Carrier</option>
                                    <option value="CPT">CPT - Carriage Paid To</option>
                                    <option value="CIP">CIP - Carriage & Insurance Paid To</option>
                                    <option value="DAP">DAP - Delivered At Place</option>
                                    <option value="DPU">DPU - Delivered at Place Unloaded</option>
                                    <option value="DDP">DDP - Delivered Duty Paid</option>
                                    <option value="FAS">FAS - Free Alongside Ship</option>
                                    <option value="FOB">FOB - Free On Board</option>
                                    <option value="CFR">CFR - Cost and Freight</option>
                                    <option value="CIF">CIF - Cost, Insurance & Freight</option>
                                </select>
                            </div>

                            <div class="col-md-4">
                                <label class="form-label">Origin Country <span class="text-danger">*</span></label>
                                <select name="origin_country" id="originCountry" class="form-select" required>
                                    <option value="">Select Country</option>
                                    @foreach($countries ?? [] as $country)
                                        <option value="{{ $country }}" {{ old('origin_country', 'India') === $country ? 'selected' : '' }}>{{ $country }}</option>
                                    @endforeach
                                </select>
                            </div>
                            <div class="col-md-4">
                                <label class="form-label">Origin Town / City <span class="text-danger">*</span></label>
                                <input type="text" name="origin_city" id="originCity" class="form-control" required placeholder="City name or port">
                            </div>
                            <div class="col-md-4">
                                <label class="form-label">Departure Address Type</label>
                                <select name="departure_type" class="form-select">
                                    <option value="Commercial Address">Commercial Address / Warehouse</option>
                                    <option value="Residential Address">Residential Address</option>
                                    <option value="Sea Port">Sea Port Terminal</option>
                                    <option value="Airport">Airport Cargo Terminal</option>
                                </select>
                            </div>

                            <div class="col-md-4">
                                <label class="form-label">Destination Country <span class="text-danger">*</span></label>
                                <select name="destination_country" id="destinationCountry" class="form-select" required>
                                    <option value="">Select Country</option>
                                    @foreach($countries ?? [] as $country)
                                        <option value="{{ $country }}" {{ old('destination_country') === $country ? 'selected' : '' }}>{{ $country }}</option>
                                    @endforeach
                                </select>
                            </div>
                            <div class="col-md-4">
                                <label class="form-label">Destination Town / City <span class="text-danger">*</span></label>
                                <input type="text" name="destination_city" id="destinationCity" class="form-control" required placeholder="City name or port">
                            </div>
                            <div class="col-md-4">
                                <label class="form-label">Arrival Address Type</label>
                                <select name="arrival_type" class="form-select">
                                    <option value="Commercial Address">Commercial Address / Warehouse</option>
                                    <option value="Residential Address">Residential Address</option>
                                    <option value="Sea Port">Sea Port Terminal</option>
                                    <option value="Airport">Airport Cargo Terminal</option>
                                </select>
                            </div>
                        </div>
                        
                        <div class="wizard-footer">
                            <button type="button" class="btn-wizard-next w-100" onclick="nextStep(2)">Next Step &rarr; Cargo Specifications</button>
                        </div>
                    </div>

                    <!-- STEP 2: CARGO SPECS -->
                    <div class="wizard-step-content" id="step2">
                        
                        <!-- COMMODITY PROFILE -->
                        <div class="commodity-profile-card mb-4" style="background-color: #eff6ff; border: 1px solid #bfdbfe; border-radius: 8px; padding: 20px;">
                            <div class="section-header" style="margin-top: -5px;">2. COMMODITY PROFILE</div>
                            <div class="row g-4">
                                <div class="col-md-6">
                                    <label class="form-label">Broad Commodity Class</label>
                                    <select name="commodity_class" class="form-select">
                                        <option value="General Cargo">General Cargo</option>
                                        <option value="Perishable / Temp Controlled">Perishable / Temp Controlled</option>
                                        <option value="Hazardous / Dangerous">Hazardous / Dangerous Goods</option>
                                        <option value="Oversized">Oversized / Heavy Lift</option>
                                        <option value="Vehicles">Vehicles / RoRo</option>
                                    </select>
                                </div>
                                <div class="col-md-6">
                                    <label class="form-label">Specific Description</label>
                                    <input type="text" name="commodity_description" class="form-control" placeholder="e.g. Auto parts, electronics, fresh produce (optional)">
                                </div>
                            </div>
                        </div>

                        <!-- CARGO LINE-ITEM SPECIFICATIONS -->
                        <div class="section-header mb-3">3. CARGO SPECIFICATIONS</div>
                        
                        <!-- SEA CARGO FIELDS -->
                        <div id="seaFields">
                            <div class="item-card">
                                <div class="text-dark fw-bold mb-3" style="font-size: 0.9rem;"><i class="fas fa-boxes me-1 text-primary"></i> Cargo Specifications</div>
                                <div class="row g-4 mb-3">
                                    <div class="col-md-4">
                                        <label class="form-label">Load Type <span class="text-danger">*</span></label>
                                        <select name="sea_lcl_fcl" class="form-select">
                                            <option value="FCL">FCL - Full Container Load</option>
                                            <option value="LCL">LCL - Less than Container Load</option>
                                        </select>
                                    </div>
                                    <div class="col-md-4">
                                        <label class="form-label">Container Type</label>
                                        <select name="sea_container" class="form-select">
                                            <option value="20ft Standard">20ft Standard Container</option>
                                            <option value="40ft Standard">40ft Standard Container</option>
                                            <option value="40HC High Cube">40HC High Cube</option>
                                            <option value="20RF Reefer">20RF Refrigerated</option>
                                            <option value="40RF Reefer">40RF Refrigerated</option>
                                        </select>
                                    </div>
                                    <div class="col-md-4">
                                        <label class="form-label">Total Weight (kg) <span class="text-danger">*</span></label>
                                        <input type="number" name="sea_weight" class="form-control" placeholder="e.g. 500">
                                    </div>
                                </div>
                                <div class="row g-4 align-items-end">
                                    <div class="col-md-8">
                                        <label class="form-label">Dimensions per package (L x W x H in cm)</label>
                                        <div class="row g-2">
                                            <div class="col-4">
                                                <input type="number" name="sea_length" class="form-control" placeholder="Length">
                                            </div>
                                            <div class="col-4">
                                                <input type="number" name="sea_width" class="form-control" placeholder="Width">
                                            </div>
                                            <div class="col-4">
                                                <input type="number" name="sea_height" class="form-control" placeholder="Height">
                                            </div>
                                        </div>
                                    </div>
                                    <div class="col-md-4">
                                        <label class="form-label">Est. Cargo Value ($)</label>
                                        <input type="number" name="cargo_value" class="form-control" placeholder="e.g. 100000">
                                    </div>
                                </div>
                            </div>
                        </div>

                        <!-- OOG SPECIFICATIONS TOGGLE -->
                        <div class="form-check form-switch mt-3 mb-4">
                            <input class="form-check-input" type="checkbox" id="oogSwitch" name="is_oog" value="1" onchange="toggleOogFields()">
                            <label class="form-check-label fw-bold text-dark" for="oogSwitch" style="font-size: 0.875rem;"> This is Out of Gauge (OOG) or Heavy Lift Cargo</label>
                        </div>

                        <div id="oogFields" style="display:none;" class="mb-4">
                            <div class="item-card" style="background-color: #fff5f5; border: 1px solid #feb2b2;">
                                <div class="text-danger fw-bold mb-3" style="font-size: 0.9rem;"><i class="fas fa-exclamation-triangle me-1"></i> OOG Specifications</div>
                                <div class="row g-3">
                                    <div class="col-md-6">
                                        <label class="form-label">Dimension per piece (L x W x H) <span class="text-danger">*</span></label>
                                        <input type="text" name="oog_dim_per_piece" class="form-control" placeholder="e.g. 500 x 300 x 280 cm">
                                    </div>
                                    <div class="col-md-6">
                                        <label class="form-label">Weight per piece (kg) <span class="text-danger">*</span></label>
                                        <input type="number" name="oog_weight_per_piece" class="form-control" placeholder="e.g. 4500">
                                    </div>
                                </div>
                            </div>
                        </div>
                        
                        <div class="wizard-footer">
                            <button type="button" class="btn-wizard-back" onclick="prevStep(1)">&larr; Back</button>
                            <button type="button" class="btn-wizard-next" onclick="nextStep(3)">Next Step &rarr; Extras & Submit</button>
                        </div>
                    </div>

                    <!-- STEP 3: EXTRAS & CONFIRM -->
                    <div class="wizard-step-content" id="step3">
                        <div class="section-header">4. ADDITIONAL REQUIREMENTS & NOTES</div>
                        
                        <div class="form-check form-switch mb-4">
                            <input class="form-check-input" type="checkbox" id="insuranceSwitch" name="insurance_required" value="1">
                            <label class="form-check-label fw-bold text-dark" for="insuranceSwitch"> Comprehensive Marine & Transit Cargo Insurance Requested</label>
                        </div>

                        <div class="row g-3 mb-4">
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
                            <label class="form-label">Handling Notes & Special Instructions</label>
                            <textarea name="description" class="form-control" rows="4" placeholder="Any special handling parameters, gate access codes, temperature limits, or notes for our pricing team..."></textarea>
                        </div>

                        <div class="section-header mt-4">5. CONTACT INFORMATION</div>
                        <div class="row g-3 mb-4">
                            <div class="col-md-6">
                                <label class="form-label">Contact Name <span class="text-danger">*</span></label>
                                <input type="text" name="contact_name" class="form-control" value="{{ Auth::user()->name }}" required>
                            </div>
                            <div class="col-md-6">
                                <label class="form-label">Company Name</label>
                                <input type="text" name="contact_company" class="form-control" placeholder="e.g. Acme Global Shipping">
                            </div>
                            <div class="col-md-6">
                                <label class="form-label">Email Address <span class="text-danger">*</span></label>
                                <input type="email" name="contact_email" class="form-control" value="{{ Auth::user()->email }}" required>
                            </div>
                            <div class="col-md-6">
                                <label class="form-label">Phone Number</label>
                                <input type="tel" name="contact_phone" class="form-control" placeholder="e.g. +91 9876543210">
                            </div>
                        </div>
                        
                        <div class="wizard-footer">
                            <button type="button" class="btn-wizard-back" onclick="prevStep(2)">&larr; Back</button>
                            <button type="submit" class="btn-wizard-next">Submit Quotation Request</button>
                        </div>
                    </div>

                </div>
            </form>
        </div>
        
    </div>
</div>

<script>
    function showWizardError(msg) {
        const alertBox = document.getElementById('quoteWizardAlert');
        if (alertBox) {
            alertBox.textContent = msg;
            alertBox.classList.remove('d-none');
            alertBox.scrollIntoView({ behavior: 'smooth', block: 'center' });
        } else {
            alert(msg);
        }
    }

    function clearWizardError() {
        const alertBox = document.getElementById('quoteWizardAlert');
        if (alertBox) {
            alertBox.classList.add('d-none');
            alertBox.textContent = '';
        }
    }

    function goToStep(step) {
        document.querySelectorAll('.wizard-step-content').forEach(el => el.classList.remove('active'));
        document.querySelectorAll('.wizard-steps .step').forEach(el => el.classList.remove('active'));
        document.getElementById('step' + step).classList.add('active');
        for (let i = 1; i <= step; i++) {
            document.getElementById('stepIndicator' + i).classList.add('active');
        }
    }

    function nextStep(step) {
        clearWizardError();
        if (step === 2) {
            const mode = document.getElementById('modeSelect').value;
            const originC = document.getElementById('originCountry').value;
            const originCity = document.getElementById('originCity').value.trim();
            const destC = document.getElementById('destinationCountry').value;
            const destCity = document.getElementById('destinationCity').value.trim();

            if (!mode || !originC || !originCity || !destC || !destCity) {
                showWizardError('Please fill out all required fields (Freight Mode, Origin Country & City, Destination Country & City) before proceeding.');
                return;
            }
        }
        goToStep(step);
    }

    function prevStep(step) {
        clearWizardError();
        goToStep(step);
    }

    document.getElementById('customerQuoteForm')?.addEventListener('submit', function(e) {
        clearWizardError();
        const mode = document.getElementById('modeSelect').value;
        const originC = document.getElementById('originCountry').value;
        const originCity = document.getElementById('originCity').value.trim();
        const destC = document.getElementById('destinationCountry').value;
        const destCity = document.getElementById('destinationCity').value.trim();

        if (!mode || !originC || !originCity || !destC || !destCity) {
            e.preventDefault();
            goToStep(1);
            showWizardError('Please complete required Step 1 fields (Freight Mode, Origin Country & City, Destination Country & City).');
            return;
        }

        const contactName = this.querySelector('[name="contact_name"]')?.value.trim();
        const contactEmail = this.querySelector('[name="contact_email"]')?.value.trim();
        if (!contactName || !contactEmail) {
            e.preventDefault();
            goToStep(3);
            showWizardError('Please provide your Contact Name and Email Address.');
        }
    });
    
    function toggleOogFields() {
        const sw = document.getElementById('oogSwitch');
        const oogFields = document.getElementById('oogFields');
        if (sw && sw.checked) {
            oogFields.style.display = 'block';
        } else {
            oogFields.style.display = 'none';
        }
    }
</script>
@endsection

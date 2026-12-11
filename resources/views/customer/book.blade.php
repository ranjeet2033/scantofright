@extends('layouts.customer')

@section('content')
<style>
    .form-card {
        background: #ffffff;
        border: 1px solid #e2e8f0;
        border-radius: 12px;
        padding: 2rem;
        box-shadow: 0 1px 3px rgba(0, 0, 0, 0.04);
    }
    
    .form-section-title {
        color: #0f172a !important;
        font-size: 1.25rem;
        margin-bottom: 1.5rem;
        font-weight: 700;
        border-bottom: 1px solid #e2e8f0;
        padding-bottom: 0.75rem;
    }
    
    .field-label {
        color: #0f172a !important;
        font-size: 0.875rem;
        font-weight: 600;
        margin-bottom: 0.5rem;
        display: block;
    }
    
    .form-control-dark {
        width: 100%;
        background: #ffffff;
        border: 1px solid #cbd5e1;
        color: #0f172a !important;
        border-radius: 8px;
        padding: 0.75rem 1rem;
        outline: none;
        font-size: 0.9rem;
    }
    
    .form-control-dark:focus {
        border-color: #2563eb;
        box-shadow: 0 0 0 3px rgba(37, 99, 235, 0.1);
    }
    
    .filter-select {
        background: #ffffff;
        border: 1px solid #cbd5e1;
        color: #0f172a !important;
        border-radius: 8px;
        padding: 0.75rem 2.5rem 0.75rem 1rem;
        appearance: none;
        background-image: url("data:image/svg+xml;charset=UTF-8,%3csvg xmlns='http://www.w3.org/2000/svg' viewBox='0 0 24 24' fill='none' stroke='%23475569' stroke-width='2' stroke-linecap='round' stroke-linejoin='round'%3e%3cpolyline points='6 9 12 15 18 9'%3e%3c/polyline%3e%3c/svg%3e");
        background-repeat: no-repeat;
        background-position: right 0.75rem center;
        background-size: 1em;
        width: 100%;
        font-size: 0.9rem;
    }

    .filter-select option {
        background-color: #ffffff !important;
        color: #0f172a !important;
    }
    
    .right-column-card {
        background: #ffffff;
        border: 1px solid #e2e8f0;
        border-radius: 12px;
        padding: 1.5rem;
        margin-bottom: 1.5rem;
        box-shadow: 0 1px 3px rgba(0, 0, 0, 0.04);
    }
    
    .right-card-title {
        color: #0f172a !important;
        font-size: 1.15rem;
        font-weight: 700;
        margin-bottom: 1rem;
    }
    
    .insured-card {
        background: linear-gradient(135deg, #10b981, #059669) !important;
        border: none;
        border-radius: 12px;
        padding: 1.5rem;
        color: #ffffff !important;
        box-shadow: 0 2px 8px rgba(16, 185, 129, 0.2);
    }
    
    .btn-outline {
        background: transparent;
        border: 1px solid #cbd5e1;
        color: #0f172a !important;
        padding: 0.6rem 1.25rem;
        border-radius: 6px;
        font-size: 0.875rem;
        font-weight: 600;
        display: inline-flex;
        align-items: center;
        gap: 0.5rem;
        text-decoration: none;
    }
    .btn-outline:hover {
        background-color: #f1f5f9;
    }
    
    .btn-white {
        background: #2563eb !important;
        color: #ffffff !important;
        border: none;
        padding: 0.6rem 1.5rem;
        border-radius: 6px;
        font-size: 0.875rem;
        font-weight: 600;
        display: inline-flex;
        align-items: center;
        gap: 0.5rem;
        box-shadow: 0 1px 3px rgba(37, 99, 235, 0.2);
    }
    .btn-white:hover {
        background: #1d4ed8 !important;
    }
</style>

<div class="page-header mb-4">
    <div>
        <h1 class="page-title">Book a Shipment</h1>
        <div class="page-subtitle mt-1">Fill out the routing and cargo specifications below to book a new shipment.</div>
    </div>
</div>

@if($errors->any())
    <div class="alert alert-danger mb-4 text-white" style="background-color: #ef4444; border: none;">
        <ul class="mb-0">
            @foreach($errors->all() as $error)
                <li>{{ $error }}</li>
            @endforeach
        </ul>
    </div>
@endif

<div class="row g-4">
    <div class="col-lg-8">
        <div class="form-card">
            <h3 class="form-section-title"><i class="fas fa-shipping-fast text-primary me-2"></i> Shipment Booking Specifications</h3>
            
            <form action="{{ route('customer.shipments.store') }}" method="POST">
                @csrf
                
                <!-- ROUTING -->
                <div class="row mb-4">
                    <div class="col-md-6 mb-3 mb-md-0">
                        <label class="field-label">Pickup Location (Origin) <span class="text-danger">*</span></label>
                        <input type="text" name="origin" class="form-control-dark" placeholder="Enter pickup address or city" value="{{ request()->get('origin') }}" required>
                    </div>
                    <div class="col-md-6">
                        <label class="field-label">Drop-off Location (Destination) <span class="text-danger">*</span></label>
                        <input type="text" name="destination" class="form-control-dark" placeholder="Enter delivery address or city" value="{{ request()->get('destination') }}" required>
                    </div>
                </div>

                <!-- CARGO WEIGHT & VALUE -->
                <div class="row mb-4">
                    <div class="col-md-6 mb-3 mb-md-0">
                        <label class="field-label">Total Package Weight (kg) <span class="text-danger">*</span></label>
                        <input type="number" name="weight" step="0.1" class="form-control-dark" placeholder="e.g. 150" required>
                    </div>
                    <div class="col-md-6">
                        <label class="field-label">Declared Cargo Value ($)</label>
                        <input type="number" name="cargo_value" class="form-control-dark" placeholder="e.g. 25000">
                    </div>
                </div>

                <!-- DIMENSIONS -->
                <div class="mb-4">
                    <label class="field-label">Dimensions per package (L x W x H in cm)</label>
                    <div class="row g-2">
                        <div class="col-4">
                            <input type="number" name="length" class="form-control-dark" placeholder="Length (cm)">
                        </div>
                        <div class="col-4">
                            <input type="number" name="width" class="form-control-dark" placeholder="Width (cm)">
                        </div>
                        <div class="col-4">
                            <input type="number" name="height" class="form-control-dark" placeholder="Height (cm)">
                        </div>
                    </div>
                </div>

                <!-- SERVICE TYPE -->
                <div class="mb-4">
                    <label class="field-label">Transport Mode / Service Type <span class="text-danger">*</span></label>
                    <select name="type" class="filter-select" required>
                        <option value="Road Freight">Road Freight (Standard Trucking 3-5 Days)</option>
                        <option value="Air Freight">Air Freight (Express Shipping 1-2 Days)</option>
                        <option value="Sea Freight">Sea Freight (FCL / LCL Ocean Shipping)</option>
                        <option value="Refrigerated Freight">Refrigerated Freight (Temperature Controlled)</option>
                        <option value="Rail Freight">Rail Freight (Intermodal Bulk Transport)</option>
                    </select>
                </div>

                <!-- NOTES -->
                <div class="mb-4">
                    <label class="field-label">Additional Handling Instructions & Notes</label>
                    <textarea name="notes" class="form-control-dark" rows="3" placeholder="Handling instructions, gate access codes, recipient contact person..."></textarea>
                </div>

                <!-- SUBMIT BUTTONS -->
                <div class="d-flex justify-content-end gap-3 pt-3 border-top" style="border-color: #e2e8f0 !important;">
                    <a href="{{ route('customer.dashboard') }}" class="btn-outline">Cancel</a>
                    <button type="submit" class="btn-white"><i class="fas fa-check-circle me-1"></i> Confirm & Book Shipment</button>
                </div>
            </form>
        </div>
    </div>
    
    <!-- SIDEBAR -->
    <div class="col-lg-4">
        <div class="right-column-card">
            <h3 class="right-card-title"><i class="fas fa-headset text-primary me-2"></i>Need Assistance?</h3>
            <p class="text-secondary mb-3" style="font-size: 0.875rem; line-height: 1.5;">For complex project cargo, oversized heavy-lift machinery, or customs documentation support, reach out directly to our dispatch team.</p>
            <a href="{{ route('customer.contact') }}" class="btn-outline w-100 justify-content-center"><i class="fas fa-phone-alt me-1"></i> Contact Support Team</a>
        </div>
        
        <div class="insured-card text-white">
            <div class="d-flex align-items-center mb-3">
                <i class="fas fa-shield-alt text-white" style="font-size: 2rem;"></i>
                <h3 class="m-0 ms-3 text-white" style="font-size: 1.25rem; font-weight: 700;">Fully Insured Shipments</h3>
            </div>
            <p class="text-white" style="font-size: 0.875rem; margin: 0; opacity: 0.95; line-height: 1.5;">All shipments booked through Scan2freight include comprehensive Transit & Cargo Liability coverage.</p>
        </div>
    </div>
</div>
@endsection

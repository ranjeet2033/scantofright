@extends('layouts.admin')

@section('content')
<style>
    .form-card {
        background: #ffffff;
        border: 1px solid #e2e8f0;
        border-radius: 12px;
        padding: 2rem;
        margin-bottom: 2rem;
        box-shadow: 0 1px 3px rgba(0, 0, 0, 0.04);
    }
    
    .form-section-title {
        display: flex;
        align-items: center;
        gap: 0.75rem;
        color: #0f172a !important;
        font-size: 1.25rem;
        margin-bottom: 0.5rem;
        font-weight: 700;
    }
    
    .form-section-subtitle {
        color: #64748b !important;
        font-size: 0.875rem;
        margin-bottom: 2rem;
    }
    
    .field-label {
        color: #0f172a !important;
        font-size: 0.875rem;
        font-weight: 600;
        margin-bottom: 0.5rem;
        display: block;
    }
    
    .form-control-custom {
        width: 100%;
        background: #ffffff;
        border: 1px solid #cbd5e1;
        color: #0f172a !important;
        border-radius: 8px;
        padding: 0.75rem 1rem;
        outline: none;
        font-size: 0.9rem;
    }
    
    .form-control-custom:focus {
        border-color: #2563eb;
        box-shadow: 0 0 0 3px rgba(37, 99, 235, 0.1);
    }
    
    .select-custom {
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

    .select-custom option {
        background-color: #ffffff !important;
        color: #0f172a !important;
    }
    
    .date-input-wrapper {
        position: relative;
    }
    
    .date-input-wrapper i {
        position: absolute;
        left: 1rem;
        top: 50%;
        transform: translateY(-50%);
        color: #64748b;
    }
    
    .date-input-wrapper input {
        width: 100%;
        background: #ffffff;
        border: 1px solid #cbd5e1;
        color: #0f172a !important;
        border-radius: 8px;
        padding: 0.75rem 1rem 0.75rem 2.5rem;
        outline: none;
        font-size: 0.9rem;
    }

    .btn-cancel {
        background: #ffffff;
        border: 1px solid #cbd5e1;
        color: #0f172a !important;
        padding: 0.75rem 1.5rem;
        border-radius: 8px;
        font-size: 0.9rem;
        font-weight: 600;
        text-decoration: none;
        display: inline-flex;
        align-items: center;
        gap: 0.5rem;
    }
    
    .btn-primary-custom {
        background: #2563eb !important;
        color: #ffffff !important;
        border: none;
        padding: 0.75rem 1.75rem;
        border-radius: 8px;
        font-size: 0.9rem;
        font-weight: 600;
        cursor: pointer;
        display: inline-flex;
        align-items: center;
        gap: 0.5rem;
        box-shadow: 0 1px 3px rgba(37, 99, 235, 0.2);
    }
    .btn-primary-custom:hover {
        background: #1d4ed8 !important;
    }
</style>

<div class="page-header mb-4">
    <div>
        <h1 class="page-title">Create New Shipment</h1>
        <div class="page-subtitle mt-1">Register and dispatch a new consignment into the logistics database</div>
    </div>
</div>

@if($errors->any())
    <div class="alert alert-danger mb-4 border-0 text-white" style="background: #ef4444;">
        <ul class="mb-0">
            @foreach($errors->all() as $error)
                <li>{{ $error }}</li>
            @endforeach
        </ul>
    </div>
@endif

<div class="form-card">
    <div class="form-section-title">
        <i class="fas fa-boxes-stacked text-primary"></i> Consignment & Routing Details
    </div>
    <div class="form-section-subtitle">Fill in the dispatch specifications to generate a tracking ID and register the shipment.</div>
    
    <form action="{{ route('admin.shipments.store') }}" method="POST">
        @csrf
        
        <!-- Customer & Account Selection -->
        <div class="row mb-4">
            <div class="col-md-6 mb-3 mb-md-0">
                <label class="field-label">Select Registered Customer Account (Optional)</label>
                <select id="customerSelect" class="select-custom">
                    <option value="">-- Direct / Walk-in Client --</option>
                    @foreach($customers as $c)
                        <option value="{{ $c->id }}" data-name="{{ $c->name }}">{{ $c->name }} ({{ $c->email }})</option>
                    @endforeach
                </select>
                <input type="hidden" name="user_id" id="userIdInput" value="">
            </div>
            <div class="col-md-6">
                <label class="field-label">Client / Corporate Name <span class="text-danger">*</span></label>
                <input type="text" name="client" id="clientNameInput" class="form-control-custom" placeholder="e.g. Tata Global Logistics or Acme Corp" required>
            </div>
        </div>

        <!-- Origin & Destination -->
        <div class="row mb-4">
            <div class="col-md-6 mb-3 mb-md-0">
                <label class="field-label">Origin Departure City / Address <span class="text-danger">*</span></label>
                <input type="text" name="origin" class="form-control-custom" placeholder="e.g. Mumbai Port, MH" required>
            </div>
            <div class="col-md-6">
                <label class="field-label">Destination Arrival City / Address <span class="text-danger">*</span></label>
                <input type="text" name="destination" class="form-control-custom" placeholder="e.g. New Delhi ICD" required>
            </div>
        </div>

        <!-- Mode, Status, Priority -->
        <div class="row mb-4">
            <div class="col-md-4 mb-3 mb-md-0">
                <label class="field-label">Freight Mode <span class="text-danger">*</span></label>
                <select name="type" class="select-custom" required>
                    <option value="Road">Road Transportation</option>
                    <option value="Air">Air Freight</option>
                    <option value="Sea">Sea Freight</option>
                    <option value="Rail">Rail Freight</option>
                </select>
            </div>
            <div class="col-md-4 mb-3 mb-md-0">
                <label class="field-label">Initial Status <span class="text-danger">*</span></label>
                <select name="status" class="select-custom" required>
                    <option value="In Transit">In Transit</option>
                    <option value="Pending">Pending</option>
                    <option value="Delivered">Delivered</option>
                </select>
            </div>
            <div class="col-md-4">
                <label class="field-label">Transit Priority <span class="text-danger">*</span></label>
                <select name="priority" class="select-custom" required>
                    <option value="Standard">Standard Delivery</option>
                    <option value="Express">Express Priority</option>
                    <option value="Economy">Economy Saver</option>
                </select>
            </div>
        </div>

        <!-- Weight & Cargo Value -->
        <div class="row mb-4">
            <div class="col-md-6 mb-3 mb-md-0">
                <label class="field-label">Total Consignment Weight (kg) <span class="text-danger">*</span></label>
                <input type="number" name="weight" step="0.1" class="form-control-custom" placeholder="e.g. 2400" required>
            </div>
            <div class="col-md-6">
                <label class="field-label">Declared Cargo Value ($) <span class="text-danger">*</span></label>
                <input type="number" name="value" step="0.01" class="form-control-custom" placeholder="e.g. 150000" required>
            </div>
        </div>
        
        <!-- Scheduling Dates -->
        <div class="row mb-4">
            <div class="col-md-6 mb-3 mb-md-0">
                <label class="field-label">Scheduled Departure Date</label>
                <div class="date-input-wrapper">
                    <i class="far fa-calendar text-primary"></i>
                    <input type="date" name="departure" value="{{ date('Y-m-d') }}" required>
                </div>
            </div>
            <div class="col-md-6">
                <label class="field-label">Estimated Delivery Date (ETA)</label>
                <div class="date-input-wrapper">
                    <i class="far fa-calendar text-success"></i>
                    <input type="date" name="eta" value="{{ date('Y-m-d', strtotime('+5 days')) }}" required>
                </div>
            </div>
        </div>
        
        <div class="d-flex justify-content-between align-items-center pt-3 border-top" style="border-color: #e2e8f0 !important;">
            <a href="{{ route('admin.shipments.index') }}" class="btn-cancel"><i class="fas fa-times me-1"></i> Cancel</a>
            <button type="submit" class="btn-primary-custom"><i class="fas fa-plus-circle me-1"></i> Create & Dispatch Shipment</button>
        </div>
    </form>
</div>
@endsection

@section('scripts')
<script>
    document.addEventListener("DOMContentLoaded", function() {
        const customerSelect = document.getElementById("customerSelect");
        const userIdInput = document.getElementById("userIdInput");
        const clientNameInput = document.getElementById("clientNameInput");

        if (customerSelect) {
            customerSelect.addEventListener("change", function() {
                const selectedOpt = customerSelect.options[customerSelect.selectedIndex];
                if (customerSelect.value) {
                    userIdInput.value = customerSelect.value;
                    clientNameInput.value = selectedOpt.getAttribute("data-name") || "";
                } else {
                    userIdInput.value = "";
                }
            });
        }
    });
</script>
@endsection

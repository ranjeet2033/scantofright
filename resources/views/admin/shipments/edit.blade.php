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
        border-color: rgba(255, 255, 255, 0.4);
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

    .filter-select option {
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
        color: var(--admin-text-secondary);
    }
    
    .date-input-wrapper input {
        width: 100%;
        background: var(--admin-bg);
        border: 1px solid var(--admin-border);
        color: var(--admin-text-primary);
        border-radius: 8px;
        padding: 0.75rem 1rem 0.75rem 2.5rem;
        outline: none;
    }
    
    .date-input-wrapper input::-webkit-calendar-picker-indicator {
        opacity: 0.65;
        cursor: pointer;
    }
    
    .btn-outline {
        background: #ffffff;
        border: 1px solid #cbd5e1;
        color: #475569;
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
        color: #ffffff;
        border: none;
        padding: 0.6rem 1.25rem;
        border-radius: 8px;
        font-size: 0.875rem;
        font-weight: 600;
    }
</style>

<div class="page-header mb-4 d-flex justify-content-between align-items-center flex-wrap gap-3">
    <div>
        <h1 class="page-title d-flex align-items-center gap-2 m-0">
            <i class="fas fa-edit text-primary"></i> Edit Shipment Details
        </h1>
        <div class="page-subtitle mt-1">Modify transit configurations, scheduling dates, progress logs or delay statuses</div>
    </div>
    <a href="{{ route('admin.shipments.index') }}" class="btn btn-sm btn-outline-secondary d-inline-flex align-items-center gap-1.5" style="border-radius: 8px; font-weight: 600;">
        <i class="fas fa-arrow-left"></i> Back to All Shipments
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

<div class="form-card">
    <form action="{{ route('admin.shipments.update', ['id' => $shipment->id]) }}" method="POST">
        @csrf
        
        <!-- Section 1: Customer & Logistics Mode -->
        <div class="form-section-title">
            <i class="fas fa-cube text-secondary"></i> 1. Core Consignment Information
        </div>
        <div class="form-section-subtitle mb-4">Core metadata parameters defining the cargo load</div>

        <div class="row mb-4">
            <div class="col-md-6 mb-3 mb-md-0">
                <span class="field-label">Client Name / Corporate Customer</span>
                <input type="text" name="client" class="form-control-dark" value="{{ $shipment->client }}" required>
            </div>
            <div class="col-md-6">
                <span class="field-label">Transit Priority</span>
                <select name="priority" class="filter-select" required>
                    <option value="Standard" {{ $shipment->priority == 'Standard' ? 'selected' : '' }}>Standard</option>
                    <option value="Express" {{ $shipment->priority == 'Express' ? 'selected' : '' }}>Express</option>
                    <option value="Overnight" {{ $shipment->priority == 'Overnight' ? 'selected' : '' }}>Overnight</option>
                    <option value="Economy" {{ $shipment->priority == 'Economy' ? 'selected' : '' }}>Economy</option>
                </select>
            </div>
        </div>
        
        <div class="row mb-4">
            <div class="col-md-6 mb-3 mb-md-0">
                <span class="field-label">Origin Address</span>
                <input type="text" name="origin" class="form-control-dark" value="{{ $shipment->origin }}" required>
            </div>
            <div class="col-md-6">
                <span class="field-label">Destination Address</span>
                <input type="text" name="destination" class="form-control-dark" value="{{ $shipment->destination }}" required>
            </div>
        </div>

        <div class="row mb-5">
            <div class="col-md-4 mb-3 mb-md-0">
                <span class="field-label">Freight Transit Type</span>
                <select name="type" class="filter-select" required>
                    <option value="Road" {{ stripos($shipment->type, 'road') !== false ? 'selected' : '' }}>Road Freight</option>
                    <option value="Air" {{ stripos($shipment->type, 'air') !== false ? 'selected' : '' }}>Air Freight</option>
                    <option value="Sea" {{ stripos($shipment->type, 'sea') !== false ? 'selected' : '' }}>Sea Freight</option>
                    <option value="Rail" {{ stripos($shipment->type, 'rail') !== false ? 'selected' : '' }}>Rail Freight</option>
                </select>
            </div>
            <div class="col-md-4 mb-3 mb-md-0">
                <span class="field-label">Total Weight (kg)</span>
                <input type="number" name="weight" step="0.1" class="form-control-dark" value="{{ $cleanWeight }}" required>
            </div>
            <div class="col-md-4">
                <span class="field-label">Cargo Declared Value ($)</span>
                <input type="number" name="value" step="0.01" class="form-control-dark" value="{{ $cleanValue }}" required>
            </div>
        </div>

        <!-- Section 2: Progress Status & Tracking Details -->
        <div class="form-section-title">
            <i class="fas fa-route text-secondary"></i> 2. Operations & Progress Monitoring
        </div>
        <div class="form-section-subtitle mb-4">Manage shipment schedules, journey progress tracker, and status logs</div>

        <div class="row mb-4">
            <div class="col-md-6 mb-3 mb-md-0">
                <span class="field-label">Scheduled Departure Date</span>
                <div class="date-input-wrapper">
                    <i class="far fa-calendar"></i>
                    <input type="date" name="departure" value="{{ $shipment->departure }}" required>
                </div>
            </div>
            <div class="col-md-6">
                <span class="field-label">Estimated Delivery Date (ETA)</span>
                <div class="date-input-wrapper">
                    <i class="far fa-calendar"></i>
                    <input type="date" name="eta" value="{{ $shipment->eta }}" required>
                </div>
            </div>
        </div>

        <div class="row mb-5">
            <div class="col-md-4 mb-3 mb-md-0">
                <span class="field-label">Current Transit Status</span>
                <select name="status" class="filter-select" required>
                    <option value="Pending" {{ in_array($shipment->status, ['Pending', 'draft', 'submitted']) ? 'selected' : '' }}>Pending</option>
                    <option value="Processing" {{ $shipment->status == 'Processing' ? 'selected' : '' }}>Processing</option>
                    <option value="Dispatched" {{ $shipment->status == 'Dispatched' ? 'selected' : '' }}>Dispatched</option>
                    <option value="In Transit" {{ in_array($shipment->status, ['In Transit', 'on the way']) ? 'selected' : '' }}>In Transit</option>
                    <option value="Customs Clearance" {{ in_array($shipment->status, ['Customs Clearance', 'customs']) ? 'selected' : '' }}>Customs Clearance</option>
                    <option value="Out for Delivery" {{ $shipment->status == 'Out for Delivery' ? 'selected' : '' }}>Out for Delivery</option>
                    <option value="Delivered" {{ in_array($shipment->status, ['Delivered', 'completed']) ? 'selected' : '' }}>Delivered</option>
                    <option value="Delayed" {{ in_array($shipment->status, ['Delayed', 'hold']) ? 'selected' : '' }}>Delayed</option>
                </select>
            </div>
            <div class="col-md-4 mb-3 mb-md-0">
                <span class="field-label">Assigned Carrier Driver</span>
                <select name="driver" class="filter-select">
                    @foreach($drivers as $d)
                        <option value="{{ $d }}" {{ $shipment->driver == $d ? 'selected' : '' }}>{{ $d }}</option>
                    @endforeach
                </select>
            </div>
            <div class="col-md-4">
                <span class="field-label">Journey Progress Percentage (%)</span>
                <input type="number" name="progress" min="0" max="100" class="form-control-dark" value="{{ $shipment->progress }}" required>
            </div>
        </div>

        <!-- Section 3: Incident Report & Delay log -->
        <div class="form-section-title">
            <i class="fas fa-exclamation-triangle text-secondary"></i> 3. Exception Details / Incident Logging
        </div>
        <div class="form-section-subtitle mb-4">Complete this optional section only if status is set to Delayed</div>

        <div class="row mb-4">
            <div class="col-md-4 mb-3 mb-md-0">
                <span class="field-label">Logged Delay Hours (e.g. 24h)</span>
                <input type="text" name="delay_hours" class="form-control-dark" value="{{ $shipment->delay_hours }}" placeholder="e.g. 24h">
            </div>
            <div class="col-md-4 mb-3 mb-md-0">
                <span class="field-label">Delay Severity Warning</span>
                <select name="severity" class="filter-select">
                    <option value="" {{ !$shipment->severity ? 'selected' : '' }}>None / Clean Transit</option>
                    <option value="LOW" {{ $shipment->severity == 'LOW' ? 'selected' : '' }}>LOW</option>
                    <option value="MEDIUM" {{ $shipment->severity == 'MEDIUM' ? 'selected' : '' }}>MEDIUM</option>
                    <option value="HIGH" {{ $shipment->severity == 'HIGH' ? 'selected' : '' }}>HIGH</option>
                    <option value="CRITICAL" {{ $shipment->severity == 'CRITICAL' ? 'selected' : '' }}>CRITICAL</option>
                </select>
            </div>
            <div class="col-md-4">
                <span class="field-label">Cause / Incident Narrative</span>
                <input type="text" name="cause" class="form-control-dark" value="{{ $shipment->cause }}" placeholder="e.g. Route Congestion">
            </div>
        </div>
        
        <div class="action-bar pt-4 border-top" style="border-color: var(--admin-border) !important; display: flex; justify-content: space-between; align-items: center; margin-top: 2rem;">
            <a href="{{ route('admin.shipments.index') }}" class="btn-outline">Cancel</a>
            <button type="submit" class="btn-white">Save Changes</button>
        </div>
    </form>
</div>
@endsection


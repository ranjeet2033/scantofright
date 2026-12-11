@extends('layouts.admin')

@section('content')
<style>
    .btn-back {
        background: transparent;
        border: none;
        color: var(--admin-text-secondary);
        font-size: 0.875rem;
        display: inline-flex;
        align-items: center;
        gap: 0.5rem;
        margin-bottom: 1.5rem;
        text-decoration: none;
    }
    
    .btn-back:hover {
        color: var(--admin-text-primary);
    }
    
    .progress-container {
        margin-bottom: 2rem;
    }
    
    .progress-header {
        display: flex;
        justify-content: space-between;
        align-items: center;
        margin-bottom: 0.75rem;
    }
    
    .step-title {
        color: var(--admin-text-primary);
        font-weight: 600;
        font-size: 0.875rem;
    }
    
    .step-percent {
        color: var(--admin-text-secondary);
        font-size: 0.875rem;
    }
    
    .progress-track {
        height: 6px;
        background: rgba(255, 255, 255, 0.1);
        border-radius: 3px;
        margin-bottom: 1.5rem;
        position: relative;
    }
    
    .progress-fill {
        position: absolute;
        top: 0;
        left: 0;
        height: 100%;
        background: #fff;
        border-radius: 3px;
    }
    
    .wizard-tabs {
        display: grid;
        grid-template-columns: repeat(8, 1fr);
        gap: 0.75rem;
        margin-bottom: 2.5rem;
    }
    
    .wizard-tab-item {
        background: transparent;
        border: 1px solid rgba(255, 255, 255, 0.1);
        border-radius: 8px;
        padding: 1rem 0.5rem;
        text-align: center;
        color: var(--admin-text-secondary);
        display: flex;
        flex-direction: column;
        align-items: center;
        gap: 0.5rem;
        cursor: pointer;
        transition: all 0.2s ease;
    }
    
    .wizard-tab-item.active {
        border-color: #fff;
        color: var(--admin-text-primary);
        background: rgba(255, 255, 255, 0.02);
    }
    
    .wizard-tab-item i {
        font-size: 1.25rem;
    }
    
    .wizard-tab-title {
        font-size: 0.7rem;
        font-weight: 600;
        line-height: 1.2;
    }
    
    .wizard-tab-desc {
        font-size: 0.65rem;
        color: var(--admin-text-secondary);
        opacity: 0.8;
        display: block;
        margin-top: 0.2rem;
    }
    
    .form-card {
        background: transparent;
        border: 1px solid rgba(255, 255, 255, 0.1);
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
    
    .required-star {
        color: #ef4444;
        margin-left: 0.1rem;
    }
    
    .form-control-dark {
        width: 100%;
        background: transparent;
        border: 1px solid rgba(255, 255, 255, 0.15);
        color: var(--admin-text-primary);
        border-radius: 8px;
        padding: 0.75rem 1rem;
        outline: none;
    }
    
    .form-control-dark:focus {
        border-color: rgba(255, 255, 255, 0.4);
    }
    
    .form-select-dark {
        appearance: none;
        background-image: url("data:image/svg+xml;charset=UTF-8,%3csvg xmlns='http://www.w3.org/2000/svg' viewBox='0 0 24 24' fill='none' stroke='%23a1a1aa' stroke-width='2' stroke-linecap='round' stroke-linejoin='round'%3e%3cpolyline points='6 9 12 15 18 9'%3e%3c/polyline%3e%3c/svg%3e");
        background-repeat: no-repeat;
        background-position: right 1rem center;
        background-size: 1.1em;
    }
    
    .action-bar {
        display: flex;
        justify-content: space-between;
        align-items: center;
        margin-top: 2.5rem;
        padding-top: 2rem;
        border-top: 1px solid rgba(255, 255, 255, 0.1);
    }
    
    .btn-outline {
        background: transparent;
        border: 1px solid rgba(255, 255, 255, 0.2);
        color: var(--admin-text-secondary);
        padding: 0.6rem 1.25rem;
        border-radius: 8px;
        font-size: 0.875rem;
        display: inline-flex;
        align-items: center;
        gap: 0.5rem;
    }
    
    .btn-outline:hover {
        background: rgba(255, 255, 255, 0.05);
        color: var(--admin-text-primary);
    }
    
    .btn-white {
        background: #fff;
        color: #000;
        border: none;
        padding: 0.6rem 1.25rem;
        border-radius: 8px;
        font-size: 0.875rem;
        font-weight: 600;
        display: inline-flex;
        align-items: center;
        gap: 0.5rem;
    }
</style>

<a href="{{ route('admin.vendors.directory') }}" class="btn-back">
    <i class="fas fa-arrow-left"></i> Back
</a>

<div class="page-header mb-4 mt-0">
    <div>
        <h1 class="page-title">Add New Vendor</h1>
        <div class="page-subtitle mt-1">Add a new vendor to your directory with comprehensive details</div>
    </div>
</div>

<div class="progress-container">
    <div class="progress-header">
        <div class="step-title">Step 1 of 8</div>
        <div class="step-percent">13% Complete</div>
    </div>
    <div class="progress-track">
        <div class="progress-fill" style="width: 13%;"></div>
    </div>
</div>

<div class="wizard-tabs">
    <div class="wizard-tab-item active">
        <i class="far fa-file-alt"></i>
        <div class="wizard-tab-title">Basic Information</div>
        <span class="wizard-tab-desc">Company details and basic information</span>
    </div>
    <div class="wizard-tab-item">
        <i class="far fa-user"></i>
        <div class="wizard-tab-title">Contact Details</div>
        <span class="wizard-tab-desc">Primary and secondary contact information</span>
    </div>
    <div class="wizard-tab-item">
        <i class="fas fa-map-pin"></i>
        <div class="wizard-tab-title">Address & Location</div>
        <span class="wizard-tab-desc">Business address and location details</span>
    </div>
    <div class="wizard-tab-item">
        <i class="far fa-building"></i>
        <div class="wizard-tab-title">Business Details</div>
        <span class="wizard-tab-desc">Legal and business information</span>
    </div>
    <div class="wizard-tab-item">
        <i class="fas fa-truck-ramp-box"></i>
        <div class="wizard-tab-title">Services & Capabilities</div>
        <span class="wizard-tab-desc">Services offered and capabilities</span>
    </div>
    <div class="wizard-tab-item">
        <i class="fas fa-dollar-sign"></i>
        <div class="wizard-tab-title">Financial & Contract</div>
        <span class="wizard-tab-desc">Payment terms and financial details</span>
    </div>
    <div class="wizard-tab-item">
        <i class="far fa-shield-alt"></i>
        <div class="wizard-tab-title">Compliance & Certifications</div>
        <span class="wizard-tab-desc">Certifications and compliance standards</span>
    </div>
    <div class="wizard-tab-item">
        <i class="fas fa-cog"></i>
        <div class="wizard-tab-title">Final Details</div>
        <span class="wizard-tab-desc">Additional information and documents</span>
    </div>
</div>

<div class="form-card">
    <div class="form-section-title">
        <i class="far fa-file-alt text-secondary"></i> Basic Information
    </div>
    <div class="form-section-subtitle">Company details and basic information</div>
    
    <div class="row mb-4">
        <div class="col-md-6 mb-3 mb-md-0">
            <span class="field-label">Company Name<span class="required-star">*</span></span>
            <input type="text" class="form-control-dark" placeholder="Enter company name">
        </div>
        <div class="col-md-6">
            <span class="field-label">Vendor ID</span>
            <input type="text" class="form-control-dark" placeholder="Auto-generated or custom ID">
        </div>
    </div>
    
    <div class="row mb-4">
        <div class="col-md-6 mb-3 mb-md-0">
            <span class="field-label">Business Type<span class="required-star">*</span></span>
            <select class="form-control-dark form-select-dark">
                <option>Select business type</option>
            </select>
        </div>
        <div class="col-md-6">
            <span class="field-label">Category<span class="required-star">*</span></span>
            <select class="form-control-dark form-select-dark">
                <option>Select category</option>
            </select>
        </div>
    </div>
    
    <div class="row mb-4">
        <div class="col-12">
            <span class="field-label">Website</span>
            <input type="text" class="form-control-dark" placeholder="https://www.company.com">
        </div>
    </div>
    
    <div class="row">
        <div class="col-12">
            <span class="field-label">Company Description</span>
            <textarea class="form-control-dark" rows="4" placeholder="Brief description of the company and its services"></textarea>
        </div>
    </div>
    
    <div class="action-bar">
        <button class="btn-outline"><i class="fas fa-arrow-left"></i> Previous</button>
        <button class="btn-white">Next <i class="fas fa-arrow-right"></i></button>
    </div>
</div>
@endsection


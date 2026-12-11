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
    
    .btn-white {
        background: #2563eb !important;
        color: #ffffff !important;
        border: none;
        padding: 0.65rem 1.5rem;
        border-radius: 6px;
        font-size: 0.875rem;
        font-weight: 600;
        display: inline-flex;
        align-items: center;
        gap: 0.5rem;
        box-shadow: 0 1px 3px rgba(37, 99, 235, 0.2);
        cursor: pointer;
    }
    .btn-white:hover {
        background: #1d4ed8 !important;
    }
</style>

<div class="page-header mb-4">
    <div>
        <h1 class="page-title">System Settings</h1>
        <div class="page-subtitle mt-1">Manage corporate settings, contact details, and system parameters</div>
    </div>
    <div class="d-flex gap-2 mt-3 mt-md-0">
        <a href="{{ route('admin.shipments.create') }}" class="btn-white text-decoration-none"><i class="fas fa-plus-circle me-1"></i> New Shipment</a>
    </div>
</div>

@if(session('success'))
    <div class="alert alert-success border-0 mb-4 text-white" style="background: #10b981;">
        <i class="fas fa-check-circle me-2"></i> {{ session('success') }}
    </div>
@endif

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
    <div class="form-section-title">
        <i class="far fa-building text-primary"></i> Corporate & Company Information
    </div>
    <div class="form-section-subtitle">Update company brand details, GSTIN/Tax ID, and support contact channels</div>
    
    <form action="{{ route('admin.system.settings.update') }}" method="POST">
        @csrf
        
        <div class="row mb-4">
            <div class="col-md-6 mb-3 mb-md-0">
                <label class="field-label">Company Name *</label>
                <input type="text" name="company_name" class="form-control-dark" value="{{ old('company_name', $settings['company_name'] ?? 'Scan2Freight Logistics Pvt. Ltd.') }}" required>
            </div>
            <div class="col-md-6">
                <label class="field-label">GSTIN / Tax Registration ID</label>
                <input type="text" name="tax_id" class="form-control-dark" value="{{ old('tax_id', $settings['tax_id'] ?? '') }}">
            </div>
        </div>
        
        <div class="row mb-4">
            <div class="col-md-6 mb-3 mb-md-0">
                <label class="field-label">Support Email Address *</label>
                <input type="email" name="email" class="form-control-dark" value="{{ old('email', $settings['email'] ?? 'info@scan2freight.com') }}" required>
            </div>
            <div class="col-md-6">
                <label class="field-label">Quote Notification Email (Admin Alerts) *</label>
                <input type="email" name="quote_notification_email" class="form-control-dark" value="{{ old('quote_notification_email', $settings['quote_notification_email'] ?? ($settings['email'] ?? 'info@scan2freight.com')) }}" required>
                <div class="form-text text-muted small mt-1">All new customer quote requests will be emailed to this address.</div>
            </div>
        </div>

        <div class="row mb-4">
            <div class="col-md-6 mb-3 mb-md-0">
                <label class="field-label">Support Helpline Phone</label>
                <input type="text" name="phone" class="form-control-dark" value="{{ old('phone', $settings['phone'] ?? '') }}">
            </div>
            <div class="col-md-6">
                <label class="field-label">Official Portal Website</label>
                <input type="text" name="website" class="form-control-dark" value="{{ old('website', $settings['website'] ?? '') }}">
            </div>
        </div>
        
        <div class="row mb-4">
            <div class="col-12">
                <label class="field-label">Corporate Headquarters Address</label>
                <textarea name="address" class="form-control-dark" rows="3">{{ old('address', $settings['address'] ?? '') }}</textarea>
            </div>
        </div>
        
        <div class="d-flex justify-content-end">
            <button type="submit" class="btn-white"><i class="far fa-save me-1"></i> Save System Settings</button>
        </div>
    </form>
</div>

<div class="form-card">
    <div class="form-section-title">
        <i class="fas fa-lock text-primary"></i> Change Admin Password
    </div>
    <div class="form-section-subtitle">Update your administrator account password</div>

    <form action="{{ route('admin.system.password') }}" method="POST">
        @csrf

        <div class="row g-3 mb-4">
            <div class="col-md-4">
                <label class="field-label">Current Password *</label>
                <div class="position-relative">
                    <input type="password" id="admin-current-password" name="current_password" class="form-control-dark pe-5" required>
                    <button type="button" class="btn btn-sm position-absolute end-0 top-50 translate-middle-y me-1 text-secondary border-0 bg-transparent admin-pw-toggle" data-target="admin-current-password" aria-label="Show password">
                        <i class="far fa-eye"></i>
                    </button>
                </div>
            </div>
            <div class="col-md-4">
                <label class="field-label">New Password (min 8 chars) *</label>
                <div class="position-relative">
                    <input type="password" id="admin-new-password" name="password" class="form-control-dark pe-5" required>
                    <button type="button" class="btn btn-sm position-absolute end-0 top-50 translate-middle-y me-1 text-secondary border-0 bg-transparent admin-pw-toggle" data-target="admin-new-password" aria-label="Show password">
                        <i class="far fa-eye"></i>
                    </button>
                </div>
            </div>
            <div class="col-md-4">
                <label class="field-label">Confirm New Password *</label>
                <div class="position-relative">
                    <input type="password" id="admin-confirm-password" name="password_confirmation" class="form-control-dark pe-5" required>
                    <button type="button" class="btn btn-sm position-absolute end-0 top-50 translate-middle-y me-1 text-secondary border-0 bg-transparent admin-pw-toggle" data-target="admin-confirm-password" aria-label="Show password">
                        <i class="far fa-eye"></i>
                    </button>
                </div>
            </div>
        </div>

        <div class="d-flex justify-content-end">
            <button type="submit" class="btn-white"><i class="fas fa-key me-1"></i> Update Admin Password</button>
        </div>
    </form>
</div>

<script>
    document.querySelectorAll('.admin-pw-toggle').forEach((btn) => {
        btn.addEventListener('click', () => {
            const input = document.getElementById(btn.getAttribute('data-target'));
            if (!input) return;
            const isHidden = input.type === 'password';
            input.type = isHidden ? 'text' : 'password';
            const icon = btn.querySelector('i');
            if (icon) {
                icon.classList.toggle('fa-eye', !isHidden);
                icon.classList.toggle('fa-eye-slash', isHidden);
            }
        });
    });
</script>
@endsection

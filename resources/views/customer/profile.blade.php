@extends('layouts.customer')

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
        color: #0f172a !important;
        font-size: 1.15rem;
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
    
    .right-card {
        background: #ffffff;
        border: 1px solid #e2e8f0;
        border-radius: 12px;
        padding: 2rem;
        text-align: center;
        box-shadow: 0 1px 3px rgba(0, 0, 0, 0.04);
    }
    
    .profile-avatar-circle {
        width: 96px;
        height: 96px;
        border-radius: 50%;
        margin: 0 auto 1.5rem auto;
        border: 3px solid #e2e8f0;
        overflow: hidden;
    }
    
    .profile-name {
        color: #0f172a !important;
        font-size: 1.35rem;
        font-weight: 800;
        margin-bottom: 0.25rem;
    }
    
    .profile-role {
        color: #2563eb;
        font-weight: 700;
        font-size: 0.85rem;
        margin-bottom: 1.5rem;
        display: block;
        letter-spacing: 0.5px;
    }
    
    .profile-meta-row {
        display: flex;
        justify-content: space-between;
        flex-wrap: wrap;
        gap: 0.25rem 0.75rem;
        font-size: 0.875rem;
        border-bottom: 1px solid #e2e8f0;
        padding: 0.75rem 0;
        word-break: break-word;
    }
    .profile-meta-row:last-child {
        border-bottom: none;
    }
    
    .meta-lbl {
        color: #64748b !important;
    }
    
    .meta-val {
        color: #0f172a !important;
        font-weight: 600;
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
        <h1 class="page-title">Profile Settings</h1>
        <div class="page-subtitle mt-1">Manage your account profile information and security credentials.</div>
    </div>
</div>

<div class="row g-4">
    <!-- Forms Column -->
    <div class="col-lg-7">
        @if(session('success'))
            <div class="alert alert-success border-0 mb-4 text-white" style="background: #10b981;">
                <i class="fas fa-check-circle me-2"></i> {{ session('success') }}
            </div>
        @endif

        @if($errors->any())
            <div class="alert alert-danger border-0 mb-4 text-white" style="background: #ef4444;">
                <ul class="mb-0">
                    @foreach($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        <!-- Account Info Form -->
        <div class="form-card">
            <h3 class="form-section-title"><i class="fas fa-user-edit text-primary me-2"></i> Edit Personal & Business Profile</h3>
            
            <form action="{{ route('customer.profile.update') }}" method="POST">
                @csrf
                <div class="row mb-3">
                    <div class="col-md-6 mb-3 mb-md-0">
                        <label class="field-label">Full Name <span class="text-danger">*</span></label>
                        <input type="text" name="name" class="form-control-dark" value="{{ Auth::user()->name }}" required placeholder="Enter full name">
                    </div>
                    <div class="col-md-6">
                        <label class="field-label">Email Address <span class="text-danger">*</span></label>
                        <input type="email" name="email" class="form-control-dark" value="{{ Auth::user()->email }}" required placeholder="Enter email address">
                    </div>
                </div>

                <div class="row mb-3">
                    <div class="col-md-6 mb-3 mb-md-0">
                        <label class="field-label">Contact Phone Number</label>
                        <input type="text" name="phone" class="form-control-dark" value="{{ Auth::user()->phone ?: '' }}" placeholder="e.g. +91 9876543210">
                    </div>
                    <div class="col-md-6">
                        <label class="field-label">Company / Business Name</label>
                        <input type="text" name="company" class="form-control-dark" value="{{ Auth::user()->company ?: '' }}" placeholder="e.g. Acme Logistics Ltd.">
                    </div>
                </div>

                <div class="mb-3">
                    <label class="field-label">Street Address</label>
                    <input type="text" name="address" class="form-control-dark" value="{{ Auth::user()->address ?: '' }}" placeholder="Enter warehouse or billing address">
                </div>

                <div class="row mb-4">
                    <div class="col-md-6 mb-3 mb-md-0">
                        <label class="field-label">City</label>
                        <input type="text" name="city" class="form-control-dark" value="{{ Auth::user()->city ?: '' }}" placeholder="e.g. Ludhiana">
                    </div>
                    <div class="col-md-6">
                        <label class="field-label">Country</label>
                        <input type="text" name="country" class="form-control-dark" value="{{ Auth::user()->country ?: '' }}" placeholder="e.g. India">
                    </div>
                </div>
                
                <button type="submit" class="btn-white"><i class="fas fa-save me-1"></i> Save Profile Details</button>
            </form>
        </div>
        
        <!-- Password Form -->
        <div class="form-card">
            <h3 class="form-section-title"><i class="fas fa-lock text-primary me-2"></i> Change Account Password</h3>
            
            <form action="{{ route('customer.profile.password') }}" method="POST">
                @csrf
                <div class="mb-3">
                    <label class="field-label">Current Password <span class="text-danger">*</span></label>
                    <div class="position-relative">
                        <input type="password" name="current_password" class="form-control-dark pe-5" placeholder="Enter current account password" required>
                        <i class="far fa-eye position-absolute end-0 top-50 translate-middle-y me-3 text-secondary toggle-password" style="cursor: pointer;"></i>
                    </div>
                </div>
                
                <div class="mb-3">
                    <label class="field-label">New Password <span class="text-danger">*</span></label>
                    <div class="position-relative">
                        <input type="password" name="password" class="form-control-dark pe-5" placeholder="Enter new password (min. 8 chars)" required>
                        <i class="far fa-eye position-absolute end-0 top-50 translate-middle-y me-3 text-secondary toggle-password" style="cursor: pointer;"></i>
                    </div>
                </div>
                
                <div class="mb-4">
                    <label class="field-label">Confirm New Password <span class="text-danger">*</span></label>
                    <div class="position-relative">
                        <input type="password" name="password_confirmation" class="form-control-dark pe-5" placeholder="Re-enter new account password" required>
                        <i class="far fa-eye position-absolute end-0 top-50 translate-middle-y me-3 text-secondary toggle-password" style="cursor: pointer;"></i>
                    </div>
                </div>
                
                <button type="submit" class="btn-white"><i class="fas fa-key me-1"></i> Update Password</button>
            </form>
        </div>
    </div>
    
    <!-- Profile Summary Column -->
    <div class="col-lg-5">
        <div class="right-card">
            <div class="profile-avatar-circle d-flex align-items-center justify-content-center text-white fw-bold shadow-sm" style="background: linear-gradient(135deg, #2563eb, #1d4ed8); font-size: 2.2rem; user-select: none;">
                {{ strtoupper(substr(Auth::user()->name ?? 'CU', 0, 2)) }}
            </div>
            
            <h4 class="profile-name">{{ Auth::user()->name }}</h4>
            <span class="profile-role">PREMIUM CLIENT</span>
            
            <div class="profile-meta-row">
                <span class="meta-lbl">Registration Date</span>
                <span class="meta-val">{{ Auth::user()->created_at ? Auth::user()->created_at->format('M d, Y') : date('M d, Y') }}</span>
            </div>

            <div class="profile-meta-row">
                <span class="meta-lbl">Company</span>
                <span class="meta-val">{{ Auth::user()->company ?: 'Individual Account' }}</span>
            </div>

            <div class="profile-meta-row">
                <span class="meta-lbl">Phone</span>
                <span class="meta-val">{{ Auth::user()->phone ?: 'Not provided' }}</span>
            </div>
            
            <div class="profile-meta-row">
                <span class="meta-lbl">Account Status</span>
                <span class="meta-val text-success">Active</span>
            </div>
            
            <div class="profile-meta-row">
                <span class="meta-lbl">Total Shipments Booked</span>
                <span class="meta-val text-primary">{{ \App\Models\Shipment::where('user_id', Auth::id())->count() }}</span>
            </div>
        </div>
    </div>
</div>
@endsection

@section('scripts')
<script>
    document.querySelectorAll('.toggle-password').forEach(icon => {
        icon.addEventListener('click', function () {
            const input = this.parentElement.querySelector('input');
            if (input.type === 'password') {
                input.type = 'text';
                this.classList.remove('fa-eye');
                this.classList.add('fa-eye-slash');
            } else {
                input.type = 'password';
                this.classList.remove('fa-eye-slash');
                this.classList.add('fa-eye');
            }
        });
    });
</script>
@endsection

@extends('layouts.customer')

@section('content')
<style>
    .address-card {
        border: 1px solid #e2e8f0;
        border-radius: 14px;
        padding: 1.35rem 1.5rem;
        position: relative;
        background: #ffffff;
        display: flex;
        flex-direction: column;
        gap: 0.5rem;
        box-shadow: 0 1px 3px rgba(15, 23, 42, 0.04);
        transition: all 0.2s;
    }
    .address-card:hover {
        border-color: #cbd5e1;
        box-shadow: 0 4px 12px rgba(15, 23, 42, 0.06);
    }
    
    .address-label-badge {
        color: #2563eb;
        font-weight: 700;
        font-size: 0.95rem;
        display: flex;
        align-items: center;
        gap: 0.4rem;
    }
    
    .address-text {
        color: #0f172a;
        font-size: 0.88rem;
        font-weight: 500;
        line-height: 1.5;
    }
    
    .address-contact {
        color: #64748b;
        font-size: 0.8rem;
    }
</style>

<div class="page-header mb-4">
    <div>
        <h1 class="page-title">Address Book & Warehouses</h1>
        <div class="page-subtitle mt-1">Manage recurring shipment origin hubs, supplier locations, and customer delivery destinations.</div>
    </div>
</div>

<div class="row g-4">
    <!-- Saved Addresses List -->
    <div class="col-lg-7">
        <h3 class="fw-bold text-dark mb-3" style="font-size: 1.1rem;"><i class="fas fa-address-book text-primary me-2"></i> Saved Locations</h3>
        <div class="row g-3">
            @foreach($addresses as $a)
            <div class="col-12">
                <div class="address-card">
                    <div class="d-flex justify-content-between align-items-center">
                        <div class="address-label-badge">
                            <i class="fas fa-location-dot"></i> {{ $a['label'] }}
                        </div>
                        <span class="badge bg-light text-muted border" style="font-size: 0.7rem;">Verified</span>
                    </div>
                    <div class="address-text">{{ $a['address'] }}</div>
                    <div class="address-contact">
                        <span><i class="far fa-user me-1"></i> {{ $a['name'] }}</span>
                        <span class="mx-2 text-muted">|</span>
                        <span><i class="fas fa-phone-alt me-1"></i> {{ $a['phone'] }}</span>
                    </div>
                    <div class="d-flex gap-2 mt-2 pt-2 border-top justify-content-end">
                        <button class="btn btn-sm btn-outline-secondary px-2.5 py-1" style="font-size: 0.78rem; font-weight: 600; border-radius: 6px;"><i class="far fa-edit me-1"></i> Edit</button>
                        <button class="btn btn-sm btn-outline-danger px-2.5 py-1" style="font-size: 0.78rem; font-weight: 600; border-radius: 6px;"><i class="far fa-trash-alt me-1"></i> Delete</button>
                    </div>
                </div>
            </div>
            @endforeach
        </div>
    </div>
    
    <!-- Add New Address -->
    <div class="col-lg-5">
        <div class="form-card">
            <h3 class="form-section-title"><i class="fas fa-map-pin text-primary me-2"></i>Add New Address</h3>
            <form action="#" method="POST">
                @csrf
                <div class="mb-3">
                    <label class="form-label" style="font-size: 0.85rem; font-weight: 600;">Location Label / Title</label>
                    <input type="text" class="form-control" placeholder="e.g. Warehouse Hub Central" required>
                </div>
                
                <div class="mb-3">
                    <label class="form-label" style="font-size: 0.85rem; font-weight: 600;">Point of Contact Name</label>
                    <input type="text" class="form-control" placeholder="Full name of site supervisor" required>
                </div>
                
                <div class="mb-3">
                    <label class="form-label" style="font-size: 0.85rem; font-weight: 600;">Contact Phone Number</label>
                    <input type="text" class="form-control" placeholder="e.g. +91 98765 43210" required>
                </div>
                
                <div class="mb-4">
                    <label class="form-label" style="font-size: 0.85rem; font-weight: 600;">Complete Street Address & Landmark</label>
                    <textarea class="form-control" rows="3" placeholder="Plot No, Street, Industrial Area, City, Pincode..." required></textarea>
                </div>
                
                <button type="button" class="btn btn-primary w-100 py-2.5 fw-bold" style="border-radius: 8px;">
                    <i class="fas fa-save me-1.5"></i> Save Location to Address Book
                </button>
            </form>
        </div>
    </div>
</div>
@endsection

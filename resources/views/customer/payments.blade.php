@extends('layouts.customer')

@section('content')
<style>
    .credit-card {
        background: linear-gradient(135deg, #1e293b 0%, #0f172a 100%);
        border: 1px solid #334155;
        border-radius: 16px;
        padding: 1.5rem;
        position: relative;
        height: 180px;
        display: flex;
        flex-direction: column;
        justify-content: space-between;
        color: #ffffff;
        box-shadow: 0 8px 24px -4px rgba(15, 23, 42, 0.25);
    }
    
    .card-brand {
        font-size: 1.5rem;
        font-weight: 800;
    }
    
    .card-number {
        font-size: 1.25rem;
        letter-spacing: 2px;
        font-family: monospace;
        margin: 1rem 0;
        color: #f1f5f9;
    }
    
    .card-footer-row {
        display: flex;
        justify-content: space-between;
        font-size: 0.8rem;
    }
    
    .primary-badge {
        position: absolute;
        top: 1.25rem;
        right: 1.25rem;
        background: rgba(37, 99, 235, 0.3);
        color: #93c5fd;
        border: 1px solid rgba(147, 197, 253, 0.3);
        border-radius: 9999px;
        padding: 2px 10px;
        font-size: 0.7rem;
        font-weight: 700;
        letter-spacing: 0.05em;
    }
</style>

<div class="page-header mb-4">
    <div>
        <h1 class="page-title">Payment Methods & Banking</h1>
        <div class="page-subtitle mt-1">Add, manage, and verify corporate cards or credit accounts for freight settlements.</div>
    </div>
</div>

<div class="row g-4">
    <!-- Saved Cards List -->
    <div class="col-lg-7">
        <h3 class="fw-bold text-dark mb-3" style="font-size: 1.1rem;"><i class="fas fa-credit-card text-primary me-2"></i> Saved Payment Methods</h3>
        <div class="row g-3">
            @foreach($cards as $c)
            <div class="col-md-12 col-xl-6">
                <div class="credit-card">
                    @if($c['primary'])
                    <span class="primary-badge">PRIMARY</span>
                    @endif
                    <div class="card-brand">
                        <i class="fab fa-cc-{{ strtolower($c['brand']) }}"></i>
                    </div>
                    <div class="card-number">•••• •••• •••• {{ $c['last4'] }}</div>
                    <div class="card-footer-row">
                        <div>
                            <span class="text-white-50 d-block" style="font-size: 0.65rem;">CARDHOLDER</span>
                            <span class="fw-bold">{{ $c['name'] }}</span>
                        </div>
                        <div class="text-end">
                            <span class="text-white-50 d-block" style="font-size: 0.65rem;">EXPIRES</span>
                            <span class="fw-bold">{{ $c['expiry'] }}</span>
                        </div>
                    </div>
                </div>
                <div class="d-flex gap-2 mt-2 justify-content-end">
                    @if(!$c['primary'])
                    <button class="btn btn-sm btn-outline-secondary px-2.5 py-1" style="font-size: 0.78rem; font-weight: 600; border-radius: 6px;">Make Primary</button>
                    @endif
                    <button class="btn btn-sm btn-outline-danger px-2.5 py-1" style="font-size: 0.78rem; font-weight: 600; border-radius: 6px;">Remove</button>
                </div>
            </div>
            @endforeach
        </div>
    </div>
    
    <!-- Add New Card -->
    <div class="col-lg-5">
        <div class="form-card">
            <h3 class="form-section-title"><i class="fas fa-plus-circle text-primary me-2"></i>Add Payment Method</h3>
            <form action="#" method="POST">
                @csrf
                <div class="mb-3">
                    <label class="form-label" style="font-size: 0.85rem; font-weight: 600;">Cardholder Name</label>
                    <input type="text" class="form-control" placeholder="Name as printed on corporate card" required>
                </div>
                
                <div class="mb-3">
                    <label class="form-label" style="font-size: 0.85rem; font-weight: 600;">Card Number</label>
                    <div class="position-relative">
                        <input type="text" class="form-control" placeholder="4242 •••• •••• 4242" required>
                        <i class="far fa-credit-card position-absolute top-50 end-0 translate-middle-y me-3 text-muted"></i>
                    </div>
                </div>
                
                <div class="row mb-4 g-2">
                    <div class="col-6">
                        <label class="form-label" style="font-size: 0.85rem; font-weight: 600;">Expiration Date</label>
                        <input type="text" class="form-control" placeholder="MM / YY" required>
                    </div>
                    <div class="col-6">
                        <label class="form-label" style="font-size: 0.85rem; font-weight: 600;">CVV / CVC</label>
                        <input type="text" class="form-control" placeholder="123" required>
                    </div>
                </div>
                
                <button type="button" class="btn btn-primary w-100 py-2.5 fw-bold" style="border-radius: 8px;">
                    <i class="fas fa-lock me-1.5"></i> Save & Authorize Method
                </button>
            </form>
        </div>
    </div>
</div>
@endsection

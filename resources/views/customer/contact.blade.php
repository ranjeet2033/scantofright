@extends('layouts.customer')

@section('content')
<div class="page-header mb-4">
    <h1 class="page-title m-0">Contact Freight Support</h1>
    <div class="page-subtitle mt-1">Get in touch with customer representatives or our 24/7 centralized dispatch team.</div>
</div>

<div class="row g-4">
    <!-- Message Form -->
    <div class="col-lg-7">
        <div class="card p-4 border shadow-sm" style="background: #ffffff; border-color: #e2e8f0 !important; border-radius: 14px;">
            <div class="d-flex align-items-center gap-2 mb-3 pb-2 border-bottom">
                <div class="icon-box blue" style="width: 32px; height: 32px; font-size: 0.85rem;">
                    <i class="far fa-paper-plane"></i>
                </div>
                <div>
                    <h3 class="m-0 text-dark fw-bold" style="font-size: 1rem;">Direct Message Desk</h3>
                    <span class="text-secondary" style="font-size: 0.75rem;">Typical response time: Under 15 minutes</span>
                </div>
            </div>
            
            <form action="#" method="POST">
                @csrf
                <div class="mb-3">
                    <label class="form-label text-dark fw-semibold" style="font-size: 0.825rem;">Subject</label>
                    <input type="text" class="form-control" placeholder="What can we help you with?" style="border-radius: 8px; border-color: #cbd5e1; font-size: 0.85rem; padding: 0.6rem 0.85rem;">
                </div>
                
                <div class="mb-3">
                    <label class="form-label text-dark fw-semibold" style="font-size: 0.825rem;">Inquiry Department</label>
                    <select class="form-select" style="border-radius: 8px; border-color: #cbd5e1; font-size: 0.85rem; padding: 0.6rem 0.85rem;">
                        <option>Customer Support Team</option>
                        <option>Billing, Invoices & Statements</option>
                        <option>Corporate Accounts & Volume Rates</option>
                        <option>Claims & Cargo Insurance</option>
                        <option>General Operational Inquiry</option>
                    </select>
                </div>
                
                <div class="mb-4">
                    <label class="form-label text-dark fw-semibold" style="font-size: 0.825rem;">Message Details</label>
                    <textarea class="form-control" rows="5" placeholder="Provide consignment details, AWB numbers, or specific questions..." style="border-radius: 8px; border-color: #cbd5e1; font-size: 0.85rem; padding: 0.6rem 0.85rem;"></textarea>
                </div>
                
                <button type="button" class="btn btn-primary d-inline-flex align-items-center gap-2 px-4 py-2" style="border-radius: 8px; font-weight: 600; font-size: 0.85rem;">
                    <i class="fas fa-paper-plane"></i> Send Inquiry
                </button>
            </form>
        </div>
    </div>
    
    <!-- Office coordinates -->
    <div class="col-lg-5">
        <div class="card p-4 border shadow-sm mb-3" style="background: #ffffff; border-color: #e2e8f0 !important; border-radius: 14px;">
            <div class="d-flex align-items-center gap-2 mb-3 pb-2 border-bottom">
                <div class="icon-box purple" style="width: 32px; height: 32px; font-size: 0.85rem;">
                    <i class="fas fa-building"></i>
                </div>
                <h3 class="m-0 text-dark fw-bold" style="font-size: 1rem;">Corporate Dispatch HQ</h3>
            </div>
            
            <div class="d-flex gap-3 mb-3">
                <div class="icon-box blue flex-shrink-0" style="width: 32px; height: 32px; font-size: 0.8rem;">
                    <i class="fas fa-location-dot"></i>
                </div>
                <div>
                    <h4 class="text-dark fw-bold m-0" style="font-size: 0.85rem;">Office Address</h4>
                    <p class="text-secondary m-0 mt-0.5" style="font-size: 0.8rem; line-height: 1.4;">
                        Near Logistic Park, Ludhiana, Punjab, India<br>
                        <span class="text-muted" style="font-size: 0.75rem;">(Serving Pan-India freight networks)</span>
                    </p>
                </div>
            </div>
            
            <div class="d-flex gap-3 mb-3">
                <div class="icon-box green flex-shrink-0" style="width: 32px; height: 32px; font-size: 0.8rem;">
                    <i class="fas fa-phone"></i>
                </div>
                <div>
                    <h4 class="text-dark fw-bold m-0" style="font-size: 0.85rem;">24/7 Support Hotline</h4>
                    <p class="text-secondary m-0 mt-0.5" style="font-size: 0.8rem;">
                        <span class="fw-semibold text-dark font-monospace">+91-8847229778</span> (Call / WhatsApp)
                    </p>
                </div>
            </div>
            
            <div class="d-flex gap-3">
                <div class="icon-box yellow flex-shrink-0" style="width: 32px; height: 32px; font-size: 0.8rem;">
                    <i class="far fa-envelope"></i>
                </div>
                <div>
                    <h4 class="text-dark fw-bold m-0" style="font-size: 0.85rem;">Email Channels</h4>
                    <p class="text-secondary m-0 mt-0.5 font-monospace" style="font-size: 0.78rem; line-height: 1.4;">
                        admin@scan2freight.com<br>
                        sales@scan2freight.com
                    </p>
                </div>
            </div>
        </div>
        
        <div class="card p-4 border shadow-sm" style="background: #ffffff; border-color: #e2e8f0 !important; border-radius: 14px;">
            <div class="d-flex align-items-center gap-2 mb-3 pb-2 border-bottom">
                <div class="icon-box green" style="width: 32px; height: 32px; font-size: 0.85rem;">
                    <i class="far fa-clock"></i>
                </div>
                <h3 class="m-0 text-dark fw-bold" style="font-size: 1rem;">Network Operating Hours</h3>
            </div>
            <div class="d-flex justify-content-between py-1 border-bottom" style="font-size: 0.825rem;">
                <span class="text-secondary">Monday – Saturday</span>
                <span class="badge bg-success-subtle text-success border border-success-subtle px-2 py-0.5">24 Hours Active</span>
            </div>
            <div class="d-flex justify-content-between pt-2" style="font-size: 0.825rem;">
                <span class="text-secondary">Sunday</span>
                <span class="badge bg-light text-secondary border px-2 py-0.5">Emergency Dispatch Only</span>
            </div>
        </div>
    </div>
</div>
@endsection

@extends('layouts.admin')

@section('content')
<style>
    .form-card {
        background: transparent;
        border: 1px solid rgba(255, 255, 255, 0.1);
        border-radius: 12px;
        padding: 2rem;
        height: 100%;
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
    
    .filter-select {
        background: transparent;
        border: 1px solid rgba(255, 255, 255, 0.15);
        color: var(--admin-text-primary);
        border-radius: 8px;
        padding: 0.75rem 2.5rem 0.75rem 1rem;
        appearance: none;
        background-image: url("data:image/svg+xml;charset=UTF-8,%3csvg xmlns='http://www.w3.org/2000/svg' viewBox='0 0 24 24' fill='none' stroke='%23a1a1aa' stroke-width='2' stroke-linecap='round' stroke-linejoin='round'%3e%3cpolyline points='6 9 12 15 18 9'%3e%3c/polyline%3e%3c/svg%3e");
        background-repeat: no-repeat;
        background-position: right 0.75rem center;
        background-size: 1em;
        width: 100%;
    }
    
    .right-column-card {
        border: 1px solid rgba(255, 255, 255, 0.1);
        border-radius: 12px;
        padding: 1.5rem;
        margin-bottom: 1.5rem;
    }
    
    .right-card-title {
        color: var(--admin-text-primary);
        font-size: 1.15rem;
        font-weight: 600;
        margin-bottom: 1.5rem;
        display: flex;
        align-items: center;
        gap: 0.5rem;
    }
    
    .contact-item-row {
        display: flex;
        align-items: center;
        gap: 1rem;
        margin-bottom: 1.25rem;
    }
    .contact-item-row:last-child {
        margin-bottom: 0;
    }
    
    .contact-icon-wrapper {
        width: 36px;
        height: 36px;
        border-radius: 50%;
        display: flex;
        align-items: center;
        justify-content: center;
        font-size: 1rem;
    }
    .icon-phone { color: #3b82f6; background: rgba(59, 130, 246, 0.1); }
    .icon-email { color: #10b981; background: rgba(16, 185, 129, 0.1); }
    .icon-hours { color: #8b5cf6; background: rgba(139, 92, 246, 0.1); }
    
    .contact-label {
        color: var(--admin-text-primary);
        font-size: 0.85rem;
        font-weight: 600;
        margin: 0;
    }
    .contact-val {
        color: var(--admin-text-secondary);
        font-size: 0.8rem;
        margin: 0;
    }
    
    .emergency-badge {
        background: #ef4444;
        color: #fff;
        font-size: 0.65rem;
        font-weight: 700;
        padding: 2px 6px;
        border-radius: 4px;
        text-transform: uppercase;
        margin-left: auto;
    }
    
    .emergency-number {
        color: #ef4444;
        font-size: 1.5rem;
        font-weight: 700;
        margin: 0.5rem 0;
    }
    
    .emergency-desc {
        color: var(--admin-text-secondary);
        font-size: 0.8rem;
        margin: 0;
    }
    
    .section-title {
        color: var(--admin-text-primary);
        font-size: 1.25rem;
        font-weight: 600;
        margin-top: 3rem;
        margin-bottom: 0.25rem;
    }
    .section-subtitle {
        color: var(--admin-text-secondary);
        font-size: 0.875rem;
        margin-bottom: 1.5rem;
    }
    
    .profile-card {
        border: 1px solid rgba(255, 255, 255, 0.1);
        border-radius: 12px;
        padding: 1.5rem;
        text-align: center;
    }
    
    .profile-avatar {
        width: 60px;
        height: 60px;
        border-radius: 50%;
        background: rgba(255,255,255,0.05);
        border: 1px solid rgba(255,255,255,0.1);
        display: flex;
        align-items: center;
        justify-content: center;
        font-size: 1.5rem;
        color: var(--admin-text-secondary);
        margin: 0 auto 1rem auto;
        font-weight: 700;
    }
    
    .status-capsule {
        border-radius: 12px;
        padding: 2px 8px;
        font-size: 0.65rem;
        font-weight: 700;
        display: inline-block;
        text-transform: uppercase;
        margin-bottom: 0.5rem;
    }
    .status-available { background: rgba(16, 185, 129, 0.2); color: #10b981; }
    .status-busy { background: rgba(239, 68, 68, 0.2); color: #ef4444; }
    
    .profile-name {
        color: var(--admin-text-primary);
        font-weight: 600;
        font-size: 1.05rem;
        margin: 0;
    }
    
    .profile-role {
        color: var(--admin-text-secondary);
        font-size: 0.8rem;
        margin: 0 0 0.5rem 0;
    }
    
    .profile-star {
        color: #eab308;
        font-size: 0.8rem;
        margin-bottom: 1rem;
        display: block;
    }
    
    .profile-email {
        color: var(--admin-text-secondary);
        font-size: 0.8rem;
        text-decoration: none;
        display: block;
        margin-bottom: 0.5rem;
    }
    
    .profile-response {
        color: var(--admin-text-secondary);
        font-size: 0.75rem;
    }
    
    .location-card {
        border: 1px solid rgba(255, 255, 255, 0.1);
        border-radius: 12px;
        padding: 1.5rem;
    }
    
    .loc-title {
        color: var(--admin-text-primary);
        font-size: 1.1rem;
        font-weight: 600;
        margin-bottom: 1rem;
        display: flex;
        align-items: center;
        gap: 0.5rem;
    }
    
    .loc-details-row {
        display: flex;
        gap: 0.75rem;
        font-size: 0.85rem;
        color: var(--admin-text-secondary);
        margin-bottom: 0.75rem;
        align-items: flex-start;
    }
    .loc-details-row i {
        margin-top: 0.15rem;
    }
    .loc-details-row:last-child {
        margin-bottom: 0;
    }
    
    .btn-outline {
        background: transparent;
        border: 1px solid rgba(255, 255, 255, 0.2);
        color: var(--admin-text-primary);
        padding: 0.5rem 1rem;
        border-radius: 6px;
        font-size: 0.875rem;
        display: inline-flex;
        align-items: center;
        gap: 0.5rem;
    }
    
    .btn-white {
        background: #fff;
        color: #000;
        border: none;
        padding: 0.5rem 1rem;
        border-radius: 6px;
        font-size: 0.875rem;
        font-weight: 600;
        display: inline-flex;
        align-items: center;
        gap: 0.5rem;
    }
</style>

<div class="page-header mb-4">
    <div>
        <h1 class="page-title">Contact Us</h1>
        <div class="page-subtitle mt-1">Get in touch with our team for support, sales inquiries, or general questions</div>
    </div>
    <div class="d-flex gap-2 mt-3 mt-md-0">
        <button class="btn-white"><i class="fas fa-plus"></i> Add Vehicle</button>
        <button class="btn-white"><i class="fas fa-plus"></i> New Shipment</button>
    </div>
</div>

<div class="row g-4">
    <!-- Form column -->
    <div class="col-xl-8">
        <div class="form-card">
            <div class="form-section-title">
                <i class="far fa-envelope text-secondary"></i> Send us a Message
            </div>
            <div class="form-section-subtitle">Fill out the form below and we'll get back to you as soon as possible</div>
            
            <div class="row mb-4">
                <div class="col-md-6 mb-3 mb-md-0">
                    <span class="field-label">Full Name *</span>
                    <input type="text" class="form-control-dark" placeholder="Enter your full name">
                </div>
                <div class="col-md-6">
                    <span class="field-label">Email Address *</span>
                    <input type="email" class="form-control-dark" placeholder="Enter your email address">
                </div>
            </div>
            
            <div class="row mb-4">
                <div class="col-md-6 mb-3 mb-md-0">
                    <span class="field-label">Company</span>
                    <input type="text" class="form-control-dark" placeholder="Enter your company name">
                </div>
                <div class="col-md-6">
                    <span class="field-label">Phone Number</span>
                    <input type="text" class="form-control-dark" placeholder="Enter your phone number">
                </div>
            </div>
            
            <div class="row mb-4">
                <div class="col-md-6 mb-3 mb-md-0">
                    <span class="field-label">Category *</span>
                    <select class="filter-select">
                        <option>Select a category</option>
                    </select>
                </div>
                <div class="col-md-6">
                    <span class="field-label">Subject *</span>
                    <input type="text" class="form-control-dark" placeholder="Enter message subject">
                </div>
            </div>
            
            <div class="row mb-4">
                <div class="col-12">
                    <span class="field-label">Message *</span>
                    <textarea class="form-control-dark" rows="5" placeholder="Enter your message here..."></textarea>
                </div>
            </div>
            
            <button class="btn-white"><i class="far fa-paper-plane"></i> Send Message</button>
        </div>
    </div>
    
    <!-- Quick Contact Column -->
    <div class="col-xl-4">
        <div class="right-column-card">
            <h3 class="right-card-title"><i class="far fa-address-book text-secondary"></i> Quick Contact</h3>
            <div class="contact-item-row">
                <div class="contact-icon-wrapper icon-phone"><i class="fas fa-phone-alt"></i></div>
                <div>
                    <p class="contact-label">Phone / WhatsApp</p>
                    <p class="contact-val">+91-8847229778</p>
                </div>
            </div>
            <div class="contact-item-row">
                <div class="contact-icon-wrapper icon-email"><i class="far fa-envelope"></i></div>
                <div>
                    <p class="contact-label">Email</p>
                    <p class="contact-val">info@scan2freight.com</p>
                </div>
            </div>
            <div class="contact-item-row">
                <div class="contact-icon-wrapper icon-hours"><i class="far fa-clock"></i></div>
                <div>
                    <p class="contact-label">Business Hours</p>
                    <p class="contact-val">24 Hours Open</p>
                </div>
            </div>
        </div>
        
        <div class="right-column-card">
            <div class="right-card-title">
                <span>Emergency Support</span>
                <span class="emergency-badge">24/7</span>
            </div>
            <p class="emergency-desc">24/7 emergency support for critical shipments</p>
            <h4 class="emergency-number">+91-8847229778</h4>
            <p class="emergency-desc">For urgent shipment issues, delays, or emergencies</p>
        </div>
    </div>
</div>

<!-- Team -->
<h3 class="section-title">Our Team</h3>
<p class="section-subtitle">Meet our dedicated team members ready to assist you</p>

<div class="row g-4">
    @foreach($team as $t)
    <div class="col-md-6 col-xl-3">
        <div class="profile-card">
            <div class="profile-avatar">{{ $t['avatar'] }}</div>
            <div>
                <span class="status-capsule status-{{ $t['status'] }}">{{ $t['status'] }}</span>
            </div>
            <h4 class="profile-name">{{ $t['name'] }}</h4>
            <p class="profile-role">{{ $t['role'] }}</p>
            <span class="profile-star"><i class="fas fa-star text-warning"></i> {{ $t['rating'] }}</span>
            <a href="mailto:{{ $t['email'] }}" class="profile-email">{{ $t['email'] }}</a>
            <div class="profile-response"><i class="far fa-clock"></i> {{ $t['time'] }}</div>
        </div>
    </div>
    @endforeach
</div>

<!-- Office Locations -->
<h3 class="section-title">Office Locations</h3>
<p class="section-subtitle">Visit us at one of our global offices</p>

<div class="row g-4 mb-4">
    <div class="col-md-4">
        <div class="location-card">
            <h4 class="loc-title"><i class="far fa-building text-secondary"></i> Headquarters</h4>
            <div class="loc-details-row">
                <i class="fas fa-map-marker-alt"></i>
                <span>NEAR LOGISTIC PARK<br>LUDHIANA<br>India</span>
            </div>
            <div class="loc-details-row">
                <i class="fas fa-phone-alt"></i>
                <span>+91-8847229778</span>
            </div>
            <div class="loc-details-row">
                <i class="far fa-envelope"></i>
                <span>admin@scan2freight.com</span>
            </div>
            <div class="loc-details-row">
                <i class="far fa-clock"></i>
                <span>24 Hours Open</span>
            </div>
        </div>
    </div>
    
    <div class="col-md-4">
        <div class="location-card">
            <h4 class="loc-title"><i class="far fa-building text-secondary"></i> West Coast Office</h4>
            <div class="loc-details-row">
                <i class="fas fa-map-marker-alt"></i>
                <span>456 Shipping Boulevard<br>Los Angeles, CA 90210<br>United States</span>
            </div>
            <div class="loc-details-row">
                <i class="fas fa-phone-alt"></i>
                <span>+1 (555) 987-6543</span>
            </div>
            <div class="loc-details-row">
                <i class="far fa-envelope"></i>
                <span>sales@scan2freight.com</span>
            </div>
            <div class="loc-details-row">
                <i class="far fa-clock"></i>
                <span>Mon-Fri: 8:00 AM - 6:00 PM PST</span>
            </div>
        </div>
    </div>
    
    <div class="col-md-4">
        <div class="location-card">
            <h4 class="loc-title"><i class="far fa-building text-secondary"></i> European Office</h4>
            <div class="loc-details-row">
                <i class="fas fa-map-marker-alt"></i>
                <span>789 Cargo Street<br>London, UK SW1A 1AA<br>United Kingdom</span>
            </div>
            <div class="loc-details-row">
                <i class="fas fa-phone-alt"></i>
                <span>+44 20 7123 4567</span>
            </div>
            <div class="loc-details-row">
                <i class="far fa-envelope"></i>
                <span>info@scan2freight.com</span>
            </div>
            <div class="loc-details-row">
                <i class="far fa-clock"></i>
                <span>Mon-Fri: 9:00 AM - 5:00 PM GMT</span>
            </div>
        </div>
    </div>
</div>
@endsection


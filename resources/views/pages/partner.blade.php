@extends('layouts.app')

@section('content')
<style>
    /* Scoped CSS styling for Partner page */
    :root {
        --prt-primary: var(--brand-secondary);
        --prt-accent: var(--brand-primary);
        --prt-bg-light: #f8fafc;
        --prt-text-dark: #008080;
        --prt-text-muted: #64748b;
        --prt-transition: all 0.3s cubic-bezier(0.4, 0, 0.2, 1);
        --prt-shadow-sm: 0 2px 8px rgba(14, 44, 83, 0.05);
        --prt-shadow-md: 0 10px 30px -5px rgba(14, 44, 83, 0.08);
        --prt-shadow-lg: 0 20px 40px -10px rgba(14, 44, 83, 0.12);
        --prt-radius-sm: 8px;
        --prt-radius-md: 16px;
        --prt-radius-lg: 24px;
    }

    .prt-body {
        font-family: 'Outfit', sans-serif;
        color: var(--prt-text-dark);
        background-color: #ffffff;
        overflow-x: hidden;
    }

    /* Hero section styles */
    .prt-hero {
        position: relative;
        padding: 120px 0 100px 0;
        color: white;
        text-align: center;
        background: linear-gradient(135deg, var(--brand-secondary) 0%, #004d4d 100%);
        overflow: hidden;
    }

    .prt-hero::before {
        content: '';
        position: absolute;
        width: 400px;
        height: 400px;
        border-radius: 50%;
        background: radial-gradient(circle, rgba(225, 95, 65, 0.08) 0%, transparent 70%);
        top: -100px;
        right: -100px;
        z-index: 0;
    }

    .prt-hero-content {
        position: relative;
        z-index: 2;
        max-width: 800px;
        margin: 0 auto;
        padding: 0 20px;
    }

    .prt-hero-badge {
        display: inline-block;
        background: rgba(225, 95, 65, 0.1);
        border: 1px solid rgba(225, 95, 65, 0.2);
        color: var(--prt-accent);
        padding: 6px 18px;
        border-radius: 30px;
        font-size: 0.85rem;
        font-weight: 700;
        text-transform: uppercase;
        letter-spacing: 1.5px;
        margin-bottom: 20px;
    }

    .prt-hero h1 {
        font-size: 3.5rem;
        font-weight: 900;
        line-height: 1.15;
        margin-bottom: 20px;
        letter-spacing: -1px;
    }

    .prt-hero h1 span {
        color: var(--prt-accent);
    }

    .prt-hero p {
        font-size: 1.15rem;
        color: rgba(255, 255, 255, 0.8);
        line-height: 1.6;
        margin-bottom: 0;
    }

    /* Section Headers */
    .prt-section-heading {
        text-align: center;
        margin-bottom: 60px;
        position: relative;
    }

    .prt-section-eyebrow {
        color: var(--prt-accent);
        font-weight: 800;
        font-size: 0.85rem;
        text-transform: uppercase;
        letter-spacing: 2px;
        display: block;
        margin-bottom: 10px;
    }

    .prt-section-title {
        color: var(--prt-primary);
        font-weight: 900;
        font-size: 2.5rem;
        letter-spacing: -0.5px;
    }

    .prt-section-title::after {
        content: '';
        display: block;
        width: 60px;
        height: 4px;
        background: var(--prt-accent);
        margin: 15px auto 0 auto;
        border-radius: 2px;
    }

    /* Partner Option Cards */
    .prt-card {
        background: #ffffff;
        border: 1px solid rgba(14, 44, 83, 0.06);
        border-radius: var(--prt-radius-md);
        padding: 40px 30px;
        box-shadow: var(--prt-shadow-sm);
        transition: var(--prt-transition);
        height: 100%;
        display: flex;
        flex-direction: column;
        position: relative;
        overflow: hidden;
    }

    .prt-card::after {
        content: '';
        position: absolute;
        top: 0;
        left: 0;
        width: 100%;
        height: 4px;
        background: linear-gradient(90deg, var(--prt-primary) 0%, var(--prt-accent) 100%);
        transform: scaleX(0);
        transform-origin: left;
        transition: var(--prt-transition);
    }

    .prt-card:hover {
        transform: translateY(-5px);
        box-shadow: var(--prt-shadow-lg);
        border-color: rgba(225, 95, 65, 0.15);
    }

    .prt-card:hover::after {
        transform: scaleX(1);
    }

    .prt-icon-wrapper {
        width: 65px;
        height: 65px;
        border-radius: var(--prt-radius-sm);
        background: rgba(14, 44, 83, 0.05);
        color: var(--prt-primary);
        display: flex;
        align-items: center;
        justify-content: center;
        font-size: 1.8rem;
        margin-bottom: 25px;
        transition: var(--prt-transition);
    }

    .prt-card:hover .prt-icon-wrapper {
        background: var(--prt-accent);
        color: #ffffff;
        transform: scale(1.05) rotate(3deg);
    }

    .prt-card h3 {
        font-size: 1.35rem;
        font-weight: 850;
        color: var(--prt-primary);
        margin-bottom: 12px;
    }

    .prt-card p {
        color: var(--prt-text-muted);
        line-height: 1.6;
        margin-bottom: 20px;
        font-size: 0.95rem;
        flex-grow: 1;
    }

    /* Form Section */
    .prt-form-section {
        background: linear-gradient(135deg, var(--prt-primary) 0%, #004d4d 100%);
        color: white;
        padding: 90px 0;
    }

    .prt-form-container {
        max-width: 900px;
        margin: 0 auto;
        background: rgba(255, 255, 255, 0.04);
        border: 1px solid rgba(255, 255, 255, 0.08);
        border-radius: var(--prt-radius-lg);
        padding: 50px;
        backdrop-filter: blur(10px);
        box-shadow: 0 25px 60px rgba(0, 0, 0, 0.25);
    }

    .prt-form-container h2 {
        font-size: 2.2rem;
        font-weight: 900;
        text-align: center;
        margin-bottom: 15px;
        color: #fff;
    }

    .prt-form-container p {
        text-align: center;
        color: rgba(255, 255, 255, 0.7);
        margin-bottom: 40px;
        font-size: 1.05rem;
    }

    .prt-grid-layout {
        display: grid;
        grid-template-columns: 1fr 1fr;
        gap: 25px;
        margin-bottom: 30px;
    }

    .prt-form-group {
        display: flex;
        flex-direction: column;
    }

    .prt-form-group.full-width {
        grid-column: span 2;
    }

    .prt-form-group label {
        font-size: 0.85rem;
        font-weight: 700;
        color: rgba(255, 255, 255, 0.8);
        text-transform: uppercase;
        letter-spacing: 0.5px;
        margin-bottom: 8px;
    }

    .prt-form-group input, .prt-form-group select, .prt-form-group textarea {
        padding: 14px 18px;
        background: rgba(255, 255, 255, 0.08);
        border: 1px solid rgba(255, 255, 255, 0.15);
        border-radius: var(--prt-radius-sm);
        color: white;
        font-size: 0.95rem;
        font-weight: 600;
        transition: var(--prt-transition);
        outline: none;
    }

    .prt-form-group input::placeholder, .prt-form-group textarea::placeholder {
        color: rgba(255, 255, 255, 0.4);
    }

    .prt-form-group input:focus, .prt-form-group select:focus, .prt-form-group textarea:focus {
        border-color: var(--prt-accent);
        background: rgba(255, 255, 255, 0.12);
        box-shadow: 0 0 0 3px rgba(225, 95, 65, 0.25);
    }

    .prt-form-group select option {
        background: var(--prt-primary);
        color: white;
    }

    .prt-submit-btn {
        width: 100%;
        padding: 16px;
        background: var(--prt-accent);
        color: white;
        border: none;
        border-radius: var(--prt-radius-sm);
        font-size: 1.1rem;
        font-weight: 700;
        text-transform: uppercase;
        letter-spacing: 1px;
        cursor: pointer;
        transition: var(--prt-transition);
        box-shadow: 0 4px 15px rgba(225, 95, 65, 0.35);
    }

    .prt-submit-btn:hover {
        background: #ff2a4e;
        box-shadow: 0 8px 25px rgba(225, 95, 65, 0.5);
        transform: translateY(-2px);
    }

    .prt-form-alert {
        display: none;
        padding: 15px;
        border-radius: var(--prt-radius-sm);
        margin-top: 20px;
        font-size: 0.95rem;
        font-weight: 600;
    }

    .prt-form-alert.success {
        background-color: rgba(25, 135, 84, 0.1);
        border: 1px solid rgba(25, 135, 84, 0.2);
        color: #198754;
    }

    @media (max-width: 991px) {
        .prt-hero h1 { font-size: 2.8rem; }
        .prt-form-container { padding: 30px 20px; }
    }
    @media (max-width: 768px) {
        .prt-grid-layout { grid-template-columns: 1fr; }
        .prt-form-group.full-width { grid-column: span 1; }
    }
</style>

<main class="prt-body">
    <!-- Hero Section -->
    <section class="prt-hero">
        <div class="prt-hero-content">
            <span class="prt-hero-badge">Partnership programs</span>
            <h1>Partner with <span>Scan2Freight</span></h1>
            <p>Expand your commercial logistics operations by running a local booking counter franchise, contracting route trucks, or operating automated sorting depots.</p>
        </div>
    </section>

    <!-- Options Section -->
    <section class="py-5 bg-white">
        <div class="container py-4">
            <div class="prt-section-heading">
                <span class="prt-section-eyebrow">Onboarding Programs</span>
                <h2 class="prt-section-title">Logistics Partnership Models</h2>
            </div>

            <div class="row g-4">
                <!-- Option 1 -->
                <div class="col-lg-4 col-md-6">
                    <div class="prt-card">
                        <div class="prt-icon-wrapper">
                            <i class="fas fa-store"></i>
                        </div>
                        <h3>Retail booking franchise</h3>
                        <p>Open a Scan2Freight retail parcel drop-off desk at your retail store. Secure flat booking margins and get marketing flyers, receipt templates, and training support.</p>
                    </div>
                </div>

                <!-- Option 2 -->
                <div class="col-lg-4 col-md-6">
                    <div class="prt-card">
                        <div class="prt-icon-wrapper">
                            <i class="fas fa-truck-moving"></i>
                        </div>
                        <h3>Fleet delivery operator</h3>
                        <p>Contract your medium/heavy transport trucks, container trucks, or motorcycle delivery pilots to coordinate our regional sorting terminals with guaranteed weekly payouts.</p>
                    </div>
                </div>

                <!-- Option 3 -->
                <div class="col-lg-4 col-md-12">
                    <div class="prt-card">
                        <div class="prt-icon-wrapper">
                            <i class="fas fa-boxes"></i>
                        </div>
                        <h3>Authorized sorting agents</h3>
                        <p>Operate regional 3PL inventory sorting centers under Scan2Freight SLA directives, with complete WMS software integrations, and security training logs.</p>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- Registration Form Section -->
    <section class="prt-form-section" id="partnerForm">
        <div class="container">
            <div class="prt-form-container">
                <h2>Partnership Registration Portal</h2>
                <p>Submit your enterprise details below. Our supply chain managers will verify business logs and connect within 5 working days.</p>

                <form id="prtRegForm" onsubmit="submitPrtReg(event)">
                    <div class="prt-grid-layout">
                        <div class="prt-form-group">
                            <label for="prt-name">Contact Full Name</label>
                            <input type="text" id="prt-name" placeholder="John Doe" required>
                        </div>
                        <div class="prt-form-group">
                            <label for="prt-comp">Company / Enterprise Name</label>
                            <input type="text" id="prt-comp" placeholder="e.g. Express Logistics Ltd" required>
                        </div>
                        <div class="prt-form-group">
                            <label for="prt-email">Email Address</label>
                            <input type="email" id="prt-email" placeholder="john@company.com" required>
                        </div>
                        <div class="prt-form-group">
                            <label for="prt-phone">Phone Number</label>
                            <input type="tel" id="prt-phone" placeholder="e.g. +91 88472 29778" required>
                        </div>
                        <div class="prt-form-group">
                            <label for="prt-model">Partnership Category</label>
                            <select id="prt-model" required>
                                <option value="retail">Retail Booking Franchise</option>
                                <option value="fleet">Fleet Delivery Operator</option>
                                <option value="sorting">Authorized Sorting Depot Agent</option>
                            </select>
                        </div>
                        <div class="prt-form-group">
                            <label for="prt-location">Operation Target City / State</label>
                            <input type="text" id="prt-location" placeholder="e.g. Mumbai, Maharashtra" required>
                        </div>
                        <div class="prt-form-group full-width">
                            <label for="prt-desc">Describe your fleet size / retail space / logistics experience</label>
                            <textarea id="prt-desc" placeholder="Details of your business infrastructure..." style="min-height: 100px;" required></textarea>
                        </div>
                    </div>

                    <button type="submit" class="prt-submit-btn">Submit Registration Request</button>
                </form>
                <div class="prt-form-alert" id="prtFormAlert"></div>
            </div>
        </div>
    </section>
</main>

<script>
    function submitPrtReg(event) {
        event.preventDefault();
        const name = document.getElementById('prt-name').value;
        const alertBox = document.getElementById('prtFormAlert');

        alertBox.className = 'prt-form-alert success';
        alertBox.textContent = 'Thank you, ' + name + '! Your partnership registration details have been successfully uploaded. A regional manager will email you.';
        alertBox.style.display = 'block';

        document.getElementById('prtRegForm').reset();
        setTimeout(() => alertBox.style.display = 'none', 5000);
    }
</script>
@endsection



@extends('layouts.app')

@section('content')
<style>
    /* Scoped CSS styling for CSR page */
    :root {
        --csr-primary: var(--brand-secondary);
        --csr-accent: var(--brand-primary);
        --csr-green: #10b981;
        --csr-bg-light: #f8fafc;
        --csr-text-dark: #008080;
        --csr-text-muted: #64748b;
        --csr-transition: all 0.3s cubic-bezier(0.4, 0, 0.2, 1);
        --csr-shadow-sm: 0 2px 8px rgba(16, 185, 129, 0.05);
        --csr-shadow-md: 0 10px 30px -5px rgba(16, 185, 129, 0.08);
        --csr-shadow-lg: 0 20px 40px -10px rgba(16, 185, 129, 0.12);
        --csr-radius-sm: 8px;
        --csr-radius-md: 16px;
        --csr-radius-lg: 24px;
    }

    .csr-body {
        font-family: 'Outfit', sans-serif;
        color: var(--csr-text-dark);
        background-color: #ffffff;
        overflow-x: hidden;
    }

    /* Hero section styles */
    .csr-hero {
        position: relative;
        padding: 120px 0 100px 0;
        color: white;
        text-align: center;
        background: linear-gradient(135deg, var(--brand-secondary) 0%, #004d4d 100%);
        overflow: hidden;
    }

    .csr-hero::before {
        content: '';
        position: absolute;
        width: 400px;
        height: 400px;
        border-radius: 50%;
        background: radial-gradient(circle, rgba(16, 185, 129, 0.08) 0%, transparent 70%);
        top: -100px;
        right: -100px;
        z-index: 0;
    }

    .csr-hero-content {
        position: relative;
        z-index: 2;
        max-width: 800px;
        margin: 0 auto;
        padding: 0 20px;
    }

    .csr-hero-badge {
        display: inline-block;
        background: rgba(16, 185, 129, 0.1);
        border: 1px solid rgba(16, 185, 129, 0.2);
        color: var(--csr-green);
        padding: 6px 18px;
        border-radius: 30px;
        font-size: 0.85rem;
        font-weight: 700;
        text-transform: uppercase;
        letter-spacing: 1.5px;
        margin-bottom: 20px;
    }

    .csr-hero h1 {
        font-size: 3.5rem;
        font-weight: 900;
        line-height: 1.15;
        margin-bottom: 20px;
        letter-spacing: -1px;
    }

    .csr-hero h1 span {
        color: var(--csr-green);
    }

    .csr-hero p {
        font-size: 1.15rem;
        color: rgba(255, 255, 255, 0.8);
        line-height: 1.6;
        margin-bottom: 0;
    }

    /* Section Headers */
    .csr-section-heading {
        text-align: center;
        margin-bottom: 60px;
        position: relative;
    }

    .csr-section-eyebrow {
        color: var(--csr-green);
        font-weight: 800;
        font-size: 0.85rem;
        text-transform: uppercase;
        letter-spacing: 2px;
        display: block;
        margin-bottom: 10px;
    }

    .csr-section-title {
        color: var(--csr-primary);
        font-weight: 900;
        font-size: 2.5rem;
        letter-spacing: -0.5px;
    }

    .csr-section-title::after {
        content: '';
        display: block;
        width: 60px;
        height: 4px;
        background: var(--csr-green);
        margin: 15px auto 0 auto;
        border-radius: 2px;
    }

    /* CSR Pillar Cards */
    .csr-card {
        background: #ffffff;
        border: 1px solid rgba(16, 185, 129, 0.08);
        border-radius: var(--csr-radius-md);
        padding: 40px 30px;
        box-shadow: var(--csr-shadow-sm);
        transition: var(--csr-transition);
        height: 100%;
        display: flex;
        flex-direction: column;
    }

    .csr-card:hover {
        transform: translateY(-5px);
        box-shadow: var(--csr-shadow-lg);
        border-color: rgba(16, 185, 129, 0.25);
    }

    .csr-icon-wrapper {
        width: 70px;
        height: 70px;
        border-radius: var(--csr-radius-sm);
        background: rgba(16, 185, 129, 0.08);
        color: var(--csr-green);
        display: flex;
        align-items: center;
        justify-content: center;
        font-size: 2.2rem;
        margin-bottom: 25px;
        transition: var(--csr-transition);
    }

    .csr-card:hover .csr-icon-wrapper {
        background: var(--csr-green);
        color: #ffffff;
        transform: scale(1.05) rotate(3deg);
    }

    .csr-card-title {
        color: var(--csr-primary);
        font-size: 1.35rem;
        font-weight: 850;
        margin-bottom: 12px;
    }

    .csr-card-desc {
        color: var(--csr-text-muted);
        font-size: 0.95rem;
        line-height: 1.6;
        margin: 0;
        flex-grow: 1;
    }

    /* Metrics Dashboard */
    .csr-metrics-section {
        background-color: var(--csr-bg-light);
        padding: 80px 0;
    }

    .csr-metric-card {
        background: #ffffff;
        border: 1px solid rgba(16, 185, 129, 0.08);
        border-radius: var(--csr-radius-md);
        padding: 40px 20px;
        text-align: center;
        box-shadow: var(--csr-shadow-sm);
        transition: var(--csr-transition);
    }

    .csr-metric-card:hover {
        transform: translateY(-5px);
        box-shadow: var(--csr-shadow-lg);
    }

    .csr-metric-icon {
        font-size: 2.8rem;
        color: var(--csr-green);
        margin-bottom: 15px;
        display: inline-block;
    }

    .csr-metric-number {
        font-size: 3rem;
        font-weight: 900;
        color: var(--csr-primary);
        margin-bottom: 5px;
    }

    .csr-metric-label {
        font-size: 0.95rem;
        font-weight: 700;
        color: var(--csr-text-muted);
        text-transform: uppercase;
        letter-spacing: 1px;
        margin: 0;
    }

    @media (max-width: 991px) {
        .csr-hero h1 { font-size: 2.8rem; }
    }
</style>

<main class="csr-body">
    <!-- Hero Section -->
    <section class="csr-hero">
        <div class="csr-hero-content">
            <span class="csr-hero-badge">Sustainability</span>
            <h1>Logistics CSR & <span>Pillars</span></h1>
            <p>Scan2Freight is committed to building eco-friendly cargo distribution chains, supporting rural education delivery projects, and eliminating carbon emissions.</p>
        </div>
    </section>

    <!-- Pillars grid container -->
    <section class="py-5 bg-white">
        <div class="container py-4">
            <div class="csr-section-heading">
                <span class="csr-section-eyebrow">Our Commitments</span>
                <h2 class="csr-section-title">Corporate Responsibility Pillars</h2>
            </div>

            <!-- Core Grid -->
            <div class="row g-4">
                <!-- Pillar 1 -->
                <div class="col-lg-4 col-md-6">
                    <div class="csr-card">
                        <div class="csr-icon-wrapper">
                            <i class="fas fa-leaf"></i>
                        </div>
                        <h3 class="csr-card-title">GoGreen Carbon Offsetting</h3>
                        <p class="csr-card-desc">Partnering with reforestation programs to offset greenhouse gases. We route deliveries through cleaner transit pathways to reduce carbon output per consignment.</p>
                    </div>
                </div>

                <!-- Pillar 2 -->
                <div class="col-lg-4 col-md-6">
                    <div class="csr-card">
                        <div class="csr-icon-wrapper">
                            <i class="fas fa-hands-helping"></i>
                        </div>
                        <h3 class="csr-card-title">Community Support</h3>
                        <p class="csr-card-desc">We leverage our shipping infrastructure to transport medical supplies, educational materials, and disaster relief packets to rural regions without logistics charges.</p>
                    </div>
                </div>

                <!-- Pillar 3 -->
                <div class="col-lg-4 col-md-12">
                    <div class="csr-card">
                        <div class="csr-icon-wrapper">
                            <i class="fas fa-recycle"></i>
                        </div>
                        <h3 class="csr-card-title">Zero-Plastic Packaging</h3>
                        <p class="csr-card-desc">Introducing reusable cargo insulation sleeves and replacing commercial bubble wrap sheets with certified biodegradable paper wraps at sorting centers.</p>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- Metrics Dashboard -->
    <section class="csr-metrics-section">
        <div class="container">
            <div class="csr-section-heading">
                <span class="csr-section-eyebrow">Carbon Balance</span>
                <h2 class="csr-section-title">Environmental Savings Registry</h2>
            </div>

            <div class="row g-4">
                <div class="col-lg-4 col-md-6">
                    <div class="csr-metric-card">
                        <span class="csr-metric-icon">🌳</span>
                        <div class="csr-metric-number">15,000+</div>
                        <h4 class="csr-metric-label">Trees Planted</h4>
                    </div>
                </div>

                <div class="col-lg-4 col-md-6">
                    <div class="csr-metric-card">
                        <span class="csr-metric-icon">🧴</span>
                        <div class="csr-metric-number">50 Tons</div>
                        <h4 class="csr-metric-label">Plastic Saved</h4>
                    </div>
                </div>

                <div class="col-lg-4 col-md-12">
                    <div class="csr-metric-card">
                        <span class="csr-metric-icon">💨</span>
                        <div class="csr-metric-number">2,200 Tons</div>
                        <h4 class="csr-metric-label">CO2 Offset</h4>
                    </div>
                </div>
            </div>
        </div>
    </section>
</main>
@endsection



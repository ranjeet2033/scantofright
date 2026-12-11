@extends('layouts.app')

@section('content')
<style>
    /* Scoped CSS styling for Service Guide page */
    :root {
        --gd-primary: var(--brand-secondary);
        --gd-accent: var(--brand-primary);
        --gd-bg-light: #f8fafc;
        --gd-text-dark: #008080;
        --gd-text-muted: #64748b;
        --gd-transition: all 0.3s cubic-bezier(0.4, 0, 0.2, 1);
        --gd-shadow-sm: 0 2px 8px rgba(14, 44, 83, 0.05);
        --gd-shadow-md: 0 10px 30px -5px rgba(14, 44, 83, 0.08);
        --gd-shadow-lg: 0 20px 40px -10px rgba(14, 44, 83, 0.12);
        --gd-radius-sm: 8px;
        --gd-radius-md: 16px;
        --gd-radius-lg: 24px;
    }

    .gd-body {
        font-family: 'Outfit', sans-serif;
        color: var(--gd-text-dark);
        background-color: #ffffff;
        overflow-x: hidden;
    }

    /* Hero section styles */
    .gd-hero {
        position: relative;
        padding: 120px 0 100px 0;
        color: white;
        text-align: center;
        background: linear-gradient(135deg, var(--brand-secondary) 0%, #004d4d 100%);
        overflow: hidden;
    }

    .gd-hero::before {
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

    .gd-hero-content {
        position: relative;
        z-index: 2;
        max-width: 800px;
        margin: 0 auto;
        padding: 0 20px;
    }

    .gd-hero-badge {
        display: inline-block;
        background: rgba(225, 95, 65, 0.1);
        border: 1px solid rgba(225, 95, 65, 0.2);
        color: var(--gd-accent);
        padding: 6px 18px;
        border-radius: 30px;
        font-size: 0.85rem;
        font-weight: 700;
        text-transform: uppercase;
        letter-spacing: 1.5px;
        margin-bottom: 20px;
    }

    .gd-hero h1 {
        font-size: 3.5rem;
        font-weight: 900;
        line-height: 1.15;
        margin-bottom: 20px;
        letter-spacing: -1px;
    }

    .gd-hero h1 span {
        color: var(--gd-accent);
    }

    .gd-hero p {
        font-size: 1.15rem;
        color: rgba(255, 255, 255, 0.8);
        line-height: 1.6;
        margin-bottom: 0;
    }

    /* Section Headers */
    .gd-section-heading {
        text-align: center;
        margin-bottom: 50px;
        position: relative;
    }

    .gd-section-eyebrow {
        color: var(--gd-accent);
        font-weight: 800;
        font-size: 0.85rem;
        text-transform: uppercase;
        letter-spacing: 2px;
        display: block;
        margin-bottom: 10px;
    }

    .gd-section-title {
        color: var(--gd-primary);
        font-weight: 900;
        font-size: 2.5rem;
        letter-spacing: -0.5px;
    }

    .gd-section-title::after {
        content: '';
        display: block;
        width: 60px;
        height: 4px;
        background: var(--gd-accent);
        margin: 15px auto 0 auto;
        border-radius: 2px;
    }

    /* Packing guide steps */
    .gd-step-card {
        background: #ffffff;
        border: 1px solid rgba(14, 44, 83, 0.06);
        border-radius: var(--gd-radius-md);
        padding: 35px 30px;
        box-shadow: var(--gd-shadow-sm);
        transition: var(--gd-transition);
        height: 100%;
        display: flex;
        flex-direction: column;
    }

    .gd-step-card:hover {
        transform: translateY(-5px);
        box-shadow: var(--gd-shadow-lg);
        border-color: rgba(225, 95, 65, 0.15);
    }

    .gd-step-number {
        font-size: 2.2rem;
        font-weight: 900;
        color: var(--gd-accent);
        margin-bottom: 15px;
        line-height: 1;
    }

    .gd-step-title {
        font-size: 1.25rem;
        font-weight: 850;
        color: var(--gd-primary);
        margin-bottom: 10px;
    }

    .gd-step-desc {
        font-size: 0.95rem;
        color: var(--gd-text-muted);
        line-height: 1.6;
        margin: 0;
    }

    /* Downloads card */
    .gd-download-card {
        background: #ffffff;
        border: 1px solid rgba(14, 44, 83, 0.06);
        border-radius: var(--gd-radius-md);
        padding: 30px;
        box-shadow: var(--gd-shadow-sm);
        transition: var(--gd-transition);
        display: flex;
        align-items: center;
        justify-content: space-between;
        margin-bottom: 15px;
    }

    .gd-download-card:hover {
        transform: translateY(-3px);
        box-shadow: var(--gd-shadow-md);
        border-color: rgba(225, 95, 65, 0.15);
    }

    .gd-download-info {
        display: flex;
        align-items: center;
        gap: 20px;
    }

    .gd-download-icon {
        font-size: 2rem;
        color: var(--gd-accent);
    }

    .gd-download-title {
        font-size: 1.1rem;
        font-weight: 800;
        color: var(--gd-primary);
        margin: 0;
    }

    .gd-download-meta {
        font-size: 0.85rem;
        color: var(--gd-text-muted);
        font-weight: 600;
        margin-top: 4px;
        display: block;
    }

    .gd-btn-link {
        background: rgba(14, 44, 83, 0.05);
        color: var(--gd-primary);
        border: none;
        border-radius: var(--gd-radius-sm);
        padding: 10px 20px;
        font-size: 0.9rem;
        font-weight: 700;
        cursor: pointer;
        transition: var(--gd-transition);
        display: inline-flex;
        align-items: center;
        gap: 8px;
        text-decoration: none !important;
    }

    .gd-download-card:hover .gd-btn-link {
        background: var(--gd-accent);
        color: #ffffff;
    }

    @media (max-width: 991px) {
        .gd-hero h1 { font-size: 2.8rem; }
        .gd-download-card { flex-direction: column; align-items: flex-start; gap: 20px; }
        .gd-btn-link { width: 100%; justify-content: center; }
    }
</style>

<main class="gd-body">
    <!-- Hero Section -->
    <section class="gd-hero">
        <div class="gd-hero-content">
            <span class="gd-hero-badge">Shipping handbook</span>
            <h1>Logistics <span>Service Guide</span></h1>
            <p>Read standard packing instructions, volumetric calculation divisors, and download global customs invoices.</p>
        </div>
    </section>

    <!-- Packing Instructions Section -->
    <section class="py-5 bg-white">
        <div class="container py-4">
            <div class="gd-section-heading">
                <span class="gd-section-eyebrow">Packing Guide</span>
                <h2 class="gd-section-title">Standard Operating Procedures</h2>
            </div>

            <div class="row g-4">
                <!-- Step 1 -->
                <div class="col-lg-4 col-md-6">
                    <div class="gd-step-card">
                        <div class="gd-step-number">01</div>
                        <h3 class="gd-step-title">Double-Wall Box Selection</h3>
                        <p class="gd-step-desc">Always choose sturdy corrugated boxes. Avoid using worn or pre-used cardboard boxes as they lose structural resistance during plane stacking.</p>
                    </div>
                </div>

                <!-- Step 2 -->
                <div class="col-lg-4 col-md-6">
                    <div class="gd-step-card">
                        <div class="gd-step-number">02</div>
                        <h3 class="gd-step-title">Bubble wrap & Cushioning</h3>
                        <p class="gd-step-desc">Wrap fragile glassware, electronic items, or pharmaceuticals individually. Fill all empty corner spaces inside the box with packing foam cubes.</p>
                    </div>
                </div>

                <!-- Step 3 -->
                <div class="col-lg-4 col-md-12">
                    <div class="gd-step-card">
                        <div class="gd-step-number">03</div>
                        <h3 class="gd-step-title">Heavy-Duty H-Taping</h3>
                        <p class="gd-step-desc">Seal all open container edges with heavy duct tape using the 'H' taping configuration. Attach clear waterproof pouch covers over printed barcode manifests.</p>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- Downloads Section -->
    <section class="py-5" style="background-color: var(--gd-bg-light);">
        <div class="container">
            <div class="row g-5 align-items-center">
                <!-- Text -->
                <div class="col-lg-5">
                    <div class="abt-section-heading text-start mb-4">
                        <span class="ir-section-eyebrow">Customs Forms</span>
                        <h2 class="ir-section-title" style="margin-left: 0; text-align: left; font-size: 1.8rem;">Required Disclosures</h2>
                    </div>
                    <p style="color: var(--gd-text-muted); font-size: 1.05rem; line-height: 1.7; margin-bottom: 25px;">
                        International shipping requires complete custom paperwork. Download standard templates to complete details beforehand. Our control towers will verify the forms on pickup.
                    </p>
                    <a href="{{ route('contact') }}" class="gd-btn-link" style="padding: 14px 28px; background: var(--gd-primary); color: #ffffff !important;"><i class="fas fa-question-circle"></i> Talk to Customs Expert</a>
                </div>

                <!-- Download list -->
                <div class="col-lg-7">
                    <!-- Doc 1 -->
                    <div class="gd-download-card">
                        <div class="gd-download-info">
                            <i class="far fa-file-excel gd-download-icon"></i>
                            <div>
                                <h4 class="gd-download-title">Commercial Invoice Template</h4>
                                <span class="gd-download-meta">Excel XLS • 150 KB • Mandatory for Customs</span>
                            </div>
                        </div>
                        <a href="#" class="gd-btn-link"><i class="fas fa-download"></i> Download</a>
                    </div>

                    <!-- Doc 2 -->
                    <div class="gd-download-card">
                        <div class="gd-download-info">
                            <i class="far fa-file-pdf gd-download-icon"></i>
                            <div>
                                <h4 class="gd-download-title">Non-DG (Dangerous Goods) Letter</h4>
                                <span class="gd-download-meta">PDF • 450 KB • Required for Chemical/Liquid dispatches</span>
                            </div>
                        </div>
                        <a href="#" class="gd-btn-link"><i class="fas fa-download"></i> Download</a>
                    </div>

                    <!-- Doc 3 -->
                    <div class="gd-download-card">
                        <div class="gd-download-info">
                            <i class="far fa-file-pdf gd-download-icon"></i>
                            <div>
                                <h4 class="gd-download-title">FDA Prior Notice Guidelines</h4>
                                <span class="gd-download-meta">PDF • 1.2 MB • Required for USA food dispatches</span>
                            </div>
                        </div>
                        <a href="#" class="gd-btn-link"><i class="fas fa-download"></i> Download</a>
                    </div>
                </div>
            </div>
        </div>
    </section>
</main>
@endsection



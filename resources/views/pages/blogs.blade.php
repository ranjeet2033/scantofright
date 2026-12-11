@extends('layouts.app')

@section('content')
<style>
    /* Scoped CSS styling for Blogs page */
    :root {
        --blg-primary: var(--brand-secondary);
        --blg-accent: var(--brand-primary);
        --blg-bg-light: #f8fafc;
        --blg-text-dark: #008080;
        --blg-text-muted: #64748b;
        --blg-transition: all 0.3s cubic-bezier(0.4, 0, 0.2, 1);
        --blg-shadow-sm: 0 2px 8px rgba(14, 44, 83, 0.05);
        --blg-shadow-md: 0 10px 30px -5px rgba(14, 44, 83, 0.08);
        --blg-shadow-lg: 0 20px 40px -10px rgba(14, 44, 83, 0.12);
        --blg-radius-sm: 8px;
        --blg-radius-md: 16px;
        --blg-radius-lg: 24px;
    }

    .blg-body {
        font-family: 'Outfit', sans-serif;
        color: var(--blg-text-dark);
        background-color: #ffffff;
        overflow-x: hidden;
    }

    /* Hero section styles */
    .blg-hero {
        position: relative;
        padding: 120px 0 100px 0;
        color: white;
        text-align: center;
        background: linear-gradient(135deg, var(--brand-secondary) 0%, #004d4d 100%);
        overflow: hidden;
    }

    .blg-hero::before {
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

    .blg-hero-content {
        position: relative;
        z-index: 2;
        max-width: 800px;
        margin: 0 auto;
        padding: 0 20px;
    }

    .blg-hero-badge {
        display: inline-block;
        background: rgba(225, 95, 65, 0.1);
        border: 1px solid rgba(225, 95, 65, 0.2);
        color: var(--blg-accent);
        padding: 6px 18px;
        border-radius: 30px;
        font-size: 0.85rem;
        font-weight: 700;
        text-transform: uppercase;
        letter-spacing: 1.5px;
        margin-bottom: 20px;
    }

    .blg-hero h1 {
        font-size: 3.5rem;
        font-weight: 900;
        line-height: 1.15;
        margin-bottom: 20px;
        letter-spacing: -1px;
    }

    .blg-hero h1 span {
        color: var(--blg-accent);
    }

    .blg-hero p {
        font-size: 1.15rem;
        color: rgba(255, 255, 255, 0.8);
        line-height: 1.6;
        margin-bottom: 0;
    }

    /* Section Headers */
    .blg-section-heading {
        text-align: center;
        margin-bottom: 50px;
        position: relative;
    }

    .blg-section-eyebrow {
        color: var(--blg-accent);
        font-weight: 800;
        font-size: 0.85rem;
        text-transform: uppercase;
        letter-spacing: 2px;
        display: block;
        margin-bottom: 10px;
    }

    .blg-section-title {
        color: var(--blg-primary);
        font-weight: 900;
        font-size: 2.5rem;
        letter-spacing: -0.5px;
    }

    .blg-section-title::after {
        content: '';
        display: block;
        width: 60px;
        height: 4px;
        background: var(--blg-accent);
        margin: 15px auto 0 auto;
        border-radius: 2px;
    }

    /* Blog Card styles */
    .blg-card {
        background: #ffffff;
        border: 1px solid rgba(14, 44, 83, 0.06);
        border-radius: var(--blg-radius-md);
        box-shadow: var(--blg-shadow-sm);
        transition: var(--blg-transition);
        height: 100%;
        display: flex;
        flex-direction: column;
        overflow: hidden;
    }

    .blg-card:hover {
        transform: translateY(-5px);
        box-shadow: var(--blg-shadow-lg);
        border-color: rgba(225, 95, 65, 0.15);
    }

    .blg-card-content {
        padding: 30px;
        display: flex;
        flex-direction: column;
        flex-grow: 1;
    }

    .blg-card-meta {
        display: flex;
        align-items: center;
        gap: 15px;
        margin-bottom: 15px;
        font-size: 0.85rem;
        font-weight: 700;
    }

    .blg-card-badge {
        background: rgba(14, 44, 83, 0.05);
        color: var(--blg-primary);
        padding: 4px 12px;
        border-radius: 30px;
        text-transform: uppercase;
        font-size: 0.75rem;
    }

    .blg-card-date {
        color: var(--blg-text-muted);
    }

    .blg-card-title {
        color: var(--blg-primary);
        font-size: 1.35rem;
        font-weight: 800;
        line-height: 1.3;
        margin-bottom: 12px;
    }

    .blg-card-desc {
        color: var(--blg-text-muted);
        font-size: 0.95rem;
        line-height: 1.6;
        margin-bottom: 20px;
        flex-grow: 1;
    }

    .blg-card-footer {
        border-top: 1px solid rgba(14, 44, 83, 0.06);
        padding-top: 15px;
        display: flex;
        justify-content: space-between;
        align-items: center;
        font-size: 0.85rem;
        font-weight: 700;
        color: var(--blg-primary);
    }

    .blg-readmore {
        color: var(--blg-accent);
        text-decoration: none;
        display: inline-flex;
        align-items: center;
        gap: 5px;
        transition: var(--blg-transition);
    }

    .blg-card:hover .blg-readmore {
        gap: 8px;
    }

    /* Featured Post */
    .blg-featured-card {
        background: #ffffff;
        border: 1px solid rgba(14, 44, 83, 0.08);
        border-radius: var(--blg-radius-md);
        box-shadow: var(--blg-shadow-lg);
        overflow: hidden;
        margin-bottom: 60px;
    }

    .blg-featured-content {
        padding: 50px;
    }

    .blg-featured-badge {
        background: rgba(225, 95, 65, 0.08);
        color: var(--blg-accent);
        padding: 6px 16px;
        border-radius: 30px;
        text-transform: uppercase;
        font-size: 0.8rem;
        font-weight: 800;
        border: 1px solid rgba(225, 95, 65, 0.15);
        display: inline-block;
        margin-bottom: 20px;
    }

    .blg-featured-title {
        color: var(--blg-primary);
        font-size: 2.2rem;
        font-weight: 900;
        line-height: 1.2;
        margin-bottom: 15px;
        letter-spacing: -0.5px;
    }

    .blg-featured-desc {
        color: var(--blg-text-muted);
        font-size: 1.1rem;
        line-height: 1.7;
        margin-bottom: 30px;
    }

    /* Newsletter Form */
    .blg-newsletter-section {
        background: linear-gradient(135deg, var(--blg-primary) 0%, #133a6b 100%);
        color: #ffffff;
        border-radius: var(--blg-radius-lg);
        padding: 60px;
        position: relative;
        overflow: hidden;
        box-shadow: var(--blg-shadow-lg);
    }

    .blg-newsletter-title {
        font-size: 2.2rem;
        font-weight: 900;
        margin-bottom: 15px;
        letter-spacing: -0.5px;
    }

    .blg-newsletter-sub {
        color: rgba(255, 255, 255, 0.8);
        font-size: 1rem;
        margin-bottom: 30px;
    }

    .blg-newsletter-input {
        background: rgba(255, 255, 255, 0.08);
        border: 1px solid rgba(255, 255, 255, 0.15);
        border-radius: var(--blg-radius-sm);
        padding: 14px 18px;
        color: #ffffff;
        font-size: 0.95rem;
        font-weight: 600;
        width: 100%;
        outline: none;
        transition: var(--blg-transition);
    }

    .blg-newsletter-input:focus {
        background: rgba(255, 255, 255, 0.15);
        border-color: #ffffff;
    }

    .blg-newsletter-btn {
        background: var(--blg-accent);
        color: #ffffff;
        border: none;
        border-radius: var(--blg-radius-sm);
        padding: 14px 28px;
        font-size: 0.95rem;
        font-weight: 700;
        text-transform: uppercase;
        cursor: pointer;
        width: 100%;
        box-shadow: 0 4px 12px rgba(225, 95, 65, 0.35);
    }

    .blg-newsletter-btn:hover {
        background: #ff2a4e;
        box-shadow: 0 8px 25px rgba(225, 95, 65, 0.5);
        transform: translateY(-2px);
    }

    .blg-form-alert {
        display: none;
        padding: 15px;
        border-radius: var(--blg-radius-sm);
        margin-top: 15px;
        font-size: 0.9rem;
        font-weight: 600;
    }

    .blg-form-alert.success {
        background-color: rgba(25, 135, 84, 0.1);
        border: 1px solid rgba(25, 135, 84, 0.2);
        color: #198754;
    }

    @media (max-width: 991px) {
        .blg-hero h1 { font-size: 2.8rem; }
        .blg-featured-content { padding: 30px; }
        .blg-featured-title { font-size: 1.8rem; }
        .blg-newsletter-section { padding: 40px 25px; text-align: center; }
    }
</style>

<main class="blg-body">
    <!-- Hero Section -->
    <section class="blg-hero">
        <div class="blg-hero-content">
            <span class="blg-hero-badge">Logistics Newsroom</span>
            <h1>Scan2Freight <span>Insights</span></h1>
            <p>Read the latest trade articles, customs clearance masterclasses, same-day delivery updates, and tech news from our logistics tower network.</p>
        </div>
    </section>

    <!-- Blogs grid container -->
    <section class="py-5 bg-white">
        <div class="container py-4">
            <!-- Featured Post -->
            <div class="blg-featured-card">
                <div class="blg-featured-content">
                    <span class="blg-featured-badge">Featured Article</span>
                    <h2 class="blg-featured-title">How the ONDC Protocol is Democratizing E-commerce Logistics in India</h2>
                    <p class="blg-featured-desc">Traditional marketplaces have held monopolies on merchant distribution for years, taxing commissions up to 25%. Discover how ONDC's open seller protocols combined with flat-rate shipping is unlocking major profits for direct-to-consumer store brands.</p>
                    <div class="d-flex align-items-center gap-3">
                        <span class="text-muted fw-bold small">By Tech Logistics Tower</span>
                        <span class="text-muted small">•</span>
                        <span class="text-muted small fw-bold">8 Min Read</span>
                    </div>
                </div>
            </div>

            <!-- Core Grid -->
            <div class="row g-4">
                <!-- Blog 1 -->
                <div class="col-lg-4 col-md-6">
                    <div class="blg-card">
                        <div class="blg-card-content">
                            <div class="blg-card-meta">
                                <span class="blg-card-badge">E-commerce</span>
                                <span class="blg-card-date">August 05, 2026</span>
                            </div>
                            <h3 class="blg-card-title">Managing the RTO return puzzle</h3>
                            <p class="blg-card-desc">Return to Origin (RTO) remains one of the largest financial drains on e-commerce merchants. Learn how geocoded address corrections and automatic WhatsApp delivery preference templates cut RTO rates by up to 24%.</p>
                            <div class="blg-card-footer">
                                <span>5 Min Read</span>
                                <a href="#" class="blg-readmore">Read Full Article <i class="fas fa-arrow-right"></i></a>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Blog 2 -->
                <div class="col-lg-4 col-md-6">
                    <div class="blg-card">
                        <div class="blg-card-content">
                            <div class="blg-card-meta">
                                <span class="blg-card-badge">Cold Chain</span>
                                <span class="blg-card-date">July 28, 2026</span>
                            </div>
                            <h3 class="blg-card-title">Pharma vaccine cold-chain stability</h3>
                            <p class="blg-card-desc">Maintaining pharmaceutical biological stability requires absolute temperature consistency. Discover the differences between active reefer vans and passive dry ice cryo boxes during multi-day highway transits.</p>
                            <div class="blg-card-footer">
                                <span>6 Min Read</span>
                                <a href="#" class="blg-readmore">Read Full Article <i class="fas fa-arrow-right"></i></a>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Blog 3 -->
                <div class="col-lg-4 col-md-12">
                    <div class="blg-card">
                        <div class="blg-card-content">
                            <div class="blg-card-meta">
                                <span class="blg-card-badge">Customs</span>
                                <span class="blg-card-date">July 15, 2026</span>
                            </div>
                            <h3 class="blg-card-title">Navigating custom clearances</h3>
                            <p class="blg-card-desc">A comprehensive walkthrough of the documentation required for seamless international customs processing. Learn how to draft detailed commercial invoices and prepare KYC details to avoid border check holds.</p>
                            <div class="blg-card-footer">
                                <span>7 Min Read</span>
                                <a href="#" class="blg-readmore">Read Full Article <i class="fas fa-arrow-right"></i></a>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- Newsletter Section -->
    <section class="py-5" style="background-color: var(--blg-bg-light);">
        <div class="container">
            <div class="blg-newsletter-section">
                <div class="row align-items-center">
                    <div class="col-lg-6 text-start mb-4 mb-lg-0">
                        <h2 class="blg-newsletter-title">Subscribe to Logistics Weekly</h2>
                        <p class="blg-newsletter-sub">Get weekly summaries of global shipping rate fluctuations, regulatory custom guidelines, and supply chain management case studies sent straight to your inbox.</p>
                    </div>

                    <div class="col-lg-6">
                        <form id="blgNewsletterForm" onsubmit="submitBlgNewsletter(event)">
                            <div class="row g-3">
                                <div class="col-md-8 text-start">
                                    <label class="form-label text-white-50 small fw-bold">Email Address</label>
                                    <input type="email" class="blg-newsletter-input" id="blgEmail" placeholder="e.g. user@brand.com" required>
                                </div>
                                <div class="col-md-4 d-flex align-items-end">
                                    <button type="submit" class="blg-newsletter-btn">Subscribe</button>
                                </div>
                            </div>
                        </form>
                        <div class="blg-form-alert" id="blgFormAlert"></div>
                    </div>
                </div>
            </div>
        </div>
    </section>
</main>

<script>
    function submitBlgNewsletter(event) {
        event.preventDefault();
        const email = document.getElementById('blgEmail').value;
        const alertBox = document.getElementById('blgFormAlert');

        alertBox.className = 'blg-form-alert success';
        alertBox.textContent = 'Thank you! ' + email + ' has been successfully added to our weekly logistics newsletter.';
        alertBox.style.display = 'block';

        document.getElementById('blgNewsletterForm').reset();
        setTimeout(() => alertBox.style.display = 'none', 5000);
    }
</script>
@endsection



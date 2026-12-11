@extends('layouts.app')

@section('content')
<style>
    /* Scoped CSS styling for Awards page */
    :root {
        --awd-primary: var(--brand-secondary);
        --awd-accent: var(--brand-primary);
        --awd-gold: #d4af37;
        --awd-bg-light: #f8fafc;
        --awd-text-dark: #008080;
        --awd-text-muted: #64748b;
        --awd-transition: all 0.3s cubic-bezier(0.4, 0, 0.2, 1);
        --awd-shadow-sm: 0 2px 8px rgba(14, 44, 83, 0.05);
        --awd-shadow-md: 0 10px 30px -5px rgba(14, 44, 83, 0.08);
        --awd-shadow-lg: 0 20px 40px -10px rgba(14, 44, 83, 0.12);
        --awd-radius-sm: 8px;
        --awd-radius-md: 16px;
        --awd-radius-lg: 24px;
    }

    .awd-body {
        font-family: 'Outfit', sans-serif;
        color: var(--awd-text-dark);
        background-color: #ffffff;
        overflow-x: hidden;
    }

    /* Hero section styles */
    .awd-hero {
        position: relative;
        padding: 120px 0 100px 0;
        color: white;
        text-align: center;
        background: linear-gradient(135deg, var(--brand-secondary) 0%, #004d4d 100%);
        overflow: hidden;
    }

    .awd-hero::before {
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

    .awd-hero-content {
        position: relative;
        z-index: 2;
        max-width: 800px;
        margin: 0 auto;
        padding: 0 20px;
    }

    .awd-hero-badge {
        display: inline-block;
        background: rgba(225, 95, 65, 0.1);
        border: 1px solid rgba(225, 95, 65, 0.2);
        color: var(--awd-accent);
        padding: 6px 18px;
        border-radius: 30px;
        font-size: 0.85rem;
        font-weight: 700;
        text-transform: uppercase;
        letter-spacing: 1.5px;
        margin-bottom: 20px;
    }

    .awd-hero h1 {
        font-size: 3.5rem;
        font-weight: 900;
        line-height: 1.15;
        margin-bottom: 20px;
        letter-spacing: -1px;
    }

    .awd-hero h1 span {
        color: var(--awd-gold);
    }

    .awd-hero p {
        font-size: 1.15rem;
        color: rgba(255, 255, 255, 0.8);
        line-height: 1.6;
        margin-bottom: 0;
    }

    /* Section Headers */
    .awd-section-heading {
        text-align: center;
        margin-bottom: 50px;
        position: relative;
    }

    .awd-section-eyebrow {
        color: var(--awd-accent);
        font-weight: 800;
        font-size: 0.85rem;
        text-transform: uppercase;
        letter-spacing: 2px;
        display: block;
        margin-bottom: 10px;
    }

    .awd-section-title {
        color: var(--awd-primary);
        font-weight: 900;
        font-size: 2.5rem;
        letter-spacing: -0.5px;
    }

    .awd-section-title::after {
        content: '';
        display: block;
        width: 60px;
        height: 4px;
        background: var(--awd-gold);
        margin: 15px auto 0 auto;
        border-radius: 2px;
    }

    /* Filter Tabs */
    .awd-tabs-nav {
        display: flex;
        gap: 10px;
        border-bottom: 2px solid rgba(14, 44, 83, 0.08);
        padding-bottom: 15px;
        margin-bottom: 40px;
        justify-content: center;
        flex-wrap: wrap;
    }

    .awd-tab-btn {
        background: transparent;
        border: none;
        color: var(--awd-text-muted);
        padding: 10px 24px;
        font-size: 0.95rem;
        font-weight: 700;
        border-radius: 30px;
        cursor: pointer;
        transition: var(--awd-transition);
    }

    .awd-tab-btn.active {
        color: #ffffff;
        background: var(--awd-primary);
        box-shadow: 0 4px 10px rgba(14, 44, 83, 0.15);
    }

    /* Award Card */
    .awd-card {
        background: #ffffff;
        border: 1px solid rgba(14, 44, 83, 0.06);
        border-radius: var(--awd-radius-md);
        padding: 40px 30px;
        box-shadow: var(--awd-shadow-sm);
        transition: var(--awd-transition);
        height: 100%;
        display: flex;
        flex-direction: column;
        position: relative;
        overflow: hidden;
    }

    .awd-card::before {
        content: '';
        position: absolute;
        top: 0;
        left: 0;
        right: 0;
        height: 4px;
        background: var(--awd-gold);
        transform: scaleX(0);
        transform-origin: left;
        transition: var(--awd-transition);
    }

    .awd-card:hover {
        transform: translateY(-5px);
        box-shadow: var(--awd-shadow-lg);
        border-color: rgba(212, 175, 55, 0.25);
    }

    .awd-card:hover::before {
        transform: scaleX(1);
    }

    .awd-icon-wrapper {
        width: 70px;
        height: 70px;
        border-radius: var(--awd-radius-sm);
        background: rgba(212, 175, 55, 0.1);
        color: var(--awd-gold);
        display: flex;
        align-items: center;
        justify-content: center;
        font-size: 2.2rem;
        margin-bottom: 25px;
        transition: var(--awd-transition);
    }

    .awd-card:hover .awd-icon-wrapper {
        background: var(--awd-gold);
        color: #ffffff;
        transform: scale(1.05) rotate(3deg);
    }

    .awd-card-year {
        font-size: 0.85rem;
        font-weight: 800;
        color: var(--awd-gold);
        text-transform: uppercase;
        letter-spacing: 1px;
        margin-bottom: 8px;
        display: block;
    }

    .awd-card-title {
        color: var(--awd-primary);
        font-size: 1.35rem;
        font-weight: 855;
        line-height: 1.3;
        margin-bottom: 12px;
    }

    .awd-card-desc {
        color: var(--awd-text-muted);
        font-size: 0.95rem;
        line-height: 1.6;
        margin: 0;
        flex-grow: 1;
    }

    /* Call to Action */
    .awd-cta-section {
        background: linear-gradient(135deg, var(--awd-primary) 0%, #133a6b 100%);
        color: #ffffff;
        border-radius: var(--awd-radius-lg);
        padding: 60px;
        position: relative;
        overflow: hidden;
        box-shadow: var(--awd-shadow-lg);
    }

    .awd-cta-title {
        font-size: 2.2rem;
        font-weight: 900;
        margin-bottom: 15px;
        letter-spacing: -0.5px;
    }

    .awd-cta-sub {
        color: rgba(255, 255, 255, 0.8);
        font-size: 1rem;
        margin-bottom: 30px;
    }

    .awd-cta-btn {
        display: inline-flex;
        align-items: center;
        justify-content: center;
        background: #ffffff;
        color: var(--awd-primary) !important;
        border: none;
        border-radius: var(--awd-radius-sm);
        padding: 14px 35px;
        font-size: 1rem;
        font-weight: 700;
        text-transform: uppercase;
        letter-spacing: 1px;
        cursor: pointer;
        transition: var(--awd-transition);
        box-shadow: 0 4px 15px rgba(0, 0, 0, 0.15);
        text-decoration: none !important;
    }

    .awd-cta-btn:hover {
        background: var(--awd-gold);
        color: #ffffff !important;
        transform: translateY(-2px);
        box-shadow: 0 8px 20px rgba(212, 175, 55, 0.35);
    }

    @media (max-width: 991px) {
        .awd-hero h1 { font-size: 2.8rem; }
        .awd-cta-section { padding: 40px 25px; text-align: center; }
    }
</style>

<main class="awd-body">
    <!-- Hero Section -->
    <section class="awd-hero">
        <div class="awd-hero-content">
            <span class="awd-hero-badge">Recognitions</span>
            <h1>Logistics Excellence <span>Awards</span></h1>
            <p>Scan2Freight is honored to be recognized by top trade boards, shipping organizations, and supply chain directories for outstanding service quality, environmental CSR actions, and e-commerce growth.</p>
        </div>
    </section>

    <!-- Awards grid container -->
    <section class="py-5 bg-white">
        <div class="container py-4">
            <!-- Filter Tabs -->
            <div class="awd-tabs-nav">
                <button class="awd-tab-btn active" onclick="filterAwards(event, 'all')">Show All</button>
                <button class="awd-tab-btn" onclick="filterAwards(event, 'logistics')">Logistics</button>
                <button class="awd-tab-btn" onclick="filterAwards(event, 'innovation')">Innovation</button>
                <button class="awd-tab-btn" onclick="filterAwards(event, 'csr')">CSR & Safety</button>
            </div>

            <!-- Core Grid -->
            <div class="row g-4" id="awardsGrid">
                <!-- Award 1 -->
                <div class="col-lg-4 col-md-6 award-item" data-category="logistics">
                    <div class="awd-card">
                        <div class="awd-icon-wrapper">
                            <i class="fas fa-trophy"></i>
                        </div>
                        <span class="awd-card-year">2025 • National Logistics Council</span>
                        <h3 class="awd-card-title">Best Express Logistics Provider</h3>
                        <p class="awd-card-desc">Awarded for securing top-tier transit SLAs, expanding shipping corridors, and executing 24hr COD payouts for SME merchants across Indian states.</p>
                    </div>
                </div>

                <!-- Award 2 -->
                <div class="col-lg-4 col-md-6 award-item" data-category="innovation">
                    <div class="awd-card">
                        <div class="awd-icon-wrapper">
                            <i class="fas fa-medal"></i>
                        </div>
                        <span class="awd-card-year">2026 • Retail Supply Chain Forum</span>
                        <h3 class="awd-card-title">ONDC Enabler Innovation Gold</h3>
                        <p class="awd-card-desc">Recognized for creating compliant JSON API schema maps, enabling automated storefront dispatches, and supporting open-network DTC sellers.</p>
                    </div>
                </div>

                <!-- Award 3 -->
                <div class="col-lg-4 col-md-6 award-item" data-category="csr">
                    <div class="awd-card">
                        <div class="awd-icon-wrapper">
                            <i class="fas fa-award"></i>
                        </div>
                        <span class="awd-card-year">2025 • Clean Green Supply Association</span>
                        <h3 class="awd-card-title">Green Supply Chain Certificate</h3>
                        <p class="awd-card-desc">Awarded for sustainability actions, including carbon-offset partnerships, optimized multi-stop motorcycle routes, and zero-plastic packaging standards.</p>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- Join Us Call to Action -->
    <section class="py-5" style="background-color: var(--awd-bg-light);">
        <div class="container">
            <div class="awd-cta-section">
                <div class="row align-items-center">
                    <div class="col-lg-8 text-start mb-4 mb-lg-0">
                        <h2 class="awd-cta-title">Join Our Award-Winning Operations</h2>
                        <p class="awd-cta-sub">Want to build premium logistics code, manage dedicated line-haul trucking, or coordinate corporate cargo accounts? Explore open roles today.</p>
                    </div>
                    <div class="col-lg-4 text-lg-end text-center">
                        <a href="{{ route('career') }}" class="awd-cta-btn">View Open Positions</a>
                    </div>
                </div>
            </div>
        </div>
    </section>
</main>

<script>
    function filterAwards(event, category) {
        const container = event.target.closest('.container');
        container.querySelectorAll('.awd-tab-btn').forEach(btn => btn.classList.remove('active'));
        event.target.classList.add('active');

        const items = container.querySelectorAll('.award-item');
        items.forEach(item => {
            if (category === 'all' || item.getAttribute('data-category') === category) {
                item.style.display = 'block';
                item.style.animation = 'fadeIn 0.4s ease forwards';
            } else {
                item.style.display = 'none';
            }
        });
    }
</script>
@endsection



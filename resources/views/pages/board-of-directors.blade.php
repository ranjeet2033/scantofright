@extends('layouts.app')

@section('content')
<style>
    /* Scoped CSS styling for Board of Directors page */
    :root {
        --bod-primary: var(--brand-secondary);
        --bod-accent: var(--brand-primary);
        --bod-bg-light: #f8fafc;
        --bod-text-dark: #008080;
        --bod-text-muted: #64748b;
        --bod-transition: all 0.3s cubic-bezier(0.4, 0, 0.2, 1);
        --bod-shadow-sm: 0 2px 8px rgba(14, 44, 83, 0.05);
        --bod-shadow-md: 0 10px 30px -5px rgba(14, 44, 83, 0.08);
        --bod-shadow-lg: 0 20px 40px -10px rgba(14, 44, 83, 0.12);
        --bod-radius-sm: 8px;
        --bod-radius-md: 16px;
        --bod-radius-lg: 24px;
    }

    .bod-body {
        font-family: 'Outfit', sans-serif;
        color: var(--bod-text-dark);
        background-color: #ffffff;
        overflow-x: hidden;
    }

    /* Hero section styles */
    .bod-hero {
        position: relative;
        padding: 120px 0 100px 0;
        color: white;
        text-align: center;
        background: linear-gradient(135deg, var(--brand-secondary) 0%, #004d4d 100%);
        overflow: hidden;
    }

    .bod-hero::before {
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

    .bod-hero-content {
        position: relative;
        z-index: 2;
        max-width: 800px;
        margin: 0 auto;
        padding: 0 20px;
    }

    .bod-hero-badge {
        display: inline-block;
        background: rgba(225, 95, 65, 0.1);
        border: 1px solid rgba(225, 95, 65, 0.2);
        color: var(--bod-accent);
        padding: 6px 18px;
        border-radius: 30px;
        font-size: 0.85rem;
        font-weight: 700;
        text-transform: uppercase;
        letter-spacing: 1.5px;
        margin-bottom: 20px;
    }

    .bod-hero h1 {
        font-size: 3.5rem;
        font-weight: 900;
        line-height: 1.15;
        margin-bottom: 20px;
        letter-spacing: -1px;
    }

    .bod-hero h1 span {
        color: var(--bod-accent);
    }

    .bod-hero p {
        font-size: 1.15rem;
        color: rgba(255, 255, 255, 0.8);
        line-height: 1.6;
        margin-bottom: 0;
    }

    /* Section Headers */
    .bod-section-heading {
        text-align: center;
        margin-bottom: 60px;
        position: relative;
    }

    .bod-section-eyebrow {
        color: var(--bod-accent);
        font-weight: 800;
        font-size: 0.85rem;
        text-transform: uppercase;
        letter-spacing: 2px;
        display: block;
        margin-bottom: 10px;
    }

    .bod-section-title {
        color: var(--bod-primary);
        font-weight: 900;
        font-size: 2.5rem;
        letter-spacing: -0.5px;
    }

    .bod-section-title::after {
        content: '';
        display: block;
        width: 60px;
        height: 4px;
        background: var(--bod-accent);
        margin: 15px auto 0 auto;
        border-radius: 2px;
    }

    /* Profile Cards Grid */
    .bod-card {
        background: #ffffff;
        border: 1px solid rgba(14, 44, 83, 0.06);
        border-radius: var(--bod-radius-md);
        padding: 40px 30px;
        box-shadow: var(--bod-shadow-sm);
        transition: var(--bod-transition);
        height: 100%;
        display: flex;
        flex-direction: column;
        align-items: center;
        text-align: center;
    }

    .bod-card:hover {
        transform: translateY(-5px);
        box-shadow: var(--bod-shadow-lg);
        border-color: rgba(225, 95, 65, 0.15);
    }

    .bod-avatar-wrapper {
        width: 110px;
        height: 110px;
        border-radius: 50%;
        background: linear-gradient(135deg, rgba(14, 44, 83, 0.05) 0%, rgba(225, 95, 65, 0.05) 100%);
        border: 2px solid rgba(14, 44, 83, 0.08);
        color: var(--bod-primary);
        display: flex;
        align-items: center;
        justify-content: center;
        font-size: 3rem;
        margin-bottom: 25px;
        transition: var(--bod-transition);
    }

    .bod-card:hover .bod-avatar-wrapper {
        border-color: var(--bod-accent);
        background: linear-gradient(135deg, var(--bod-primary) 0%, #1a4980 100%);
        color: #ffffff;
        transform: scale(1.05);
    }

    .bod-card-title {
        color: var(--bod-primary);
        font-size: 1.35rem;
        font-weight: 850;
        margin-bottom: 4px;
    }

    .bod-card-role {
        font-size: 0.85rem;
        font-weight: 800;
        color: var(--bod-accent);
        text-transform: uppercase;
        letter-spacing: 1px;
        margin-bottom: 20px;
        display: block;
    }

    .bod-card-bio {
        color: var(--bod-text-muted);
        font-size: 0.95rem;
        line-height: 1.6;
        margin-bottom: 25px;
        flex-grow: 1;
    }

    .bod-linkedin-link {
        display: inline-flex;
        align-items: center;
        gap: 8px;
        color: var(--bod-primary);
        text-decoration: none;
        font-weight: 700;
        font-size: 0.9rem;
        transition: var(--bod-transition);
    }

    .bod-linkedin-link i {
        font-size: 1.1rem;
    }

    .bod-linkedin-link:hover {
        color: var(--bod-accent);
    }

    /* Governance Section */
    .bod-gov-section {
        background-color: var(--bod-bg-light);
        padding: 60px;
        border-radius: var(--bod-radius-lg);
        border: 1px solid rgba(14, 44, 83, 0.05);
        box-shadow: var(--bod-shadow-md);
    }

    .bod-gov-title {
        color: var(--bod-primary);
        font-weight: 900;
        font-size: 1.8rem;
        margin-bottom: 20px;
    }

    .bod-gov-list {
        list-style: none;
        padding-left: 0;
        margin-bottom: 0;
    }

    .bod-gov-list li {
        position: relative;
        padding-left: 30px;
        font-size: 1rem;
        font-weight: 600;
        color: var(--bod-text-dark);
        margin-bottom: 15px;
    }

    .bod-gov-list li::before {
        content: '\f058';
        font-family: 'Font Awesome 6 Free';
        font-weight: 900;
        color: var(--bod-accent);
        position: absolute;
        left: 0;
        top: 2px;
        font-size: 1.1rem;
    }

    @media (max-width: 991px) {
        .bod-hero h1 { font-size: 2.8rem; }
        .bod-gov-section { padding: 40px 25px; }
    }
</style>

<main class="bod-body">
    <!-- Hero Section -->
    <section class="bod-hero">
        <div class="bod-hero-content">
            <span class="bod-hero-badge">Governance</span>
            <h1>Board of <span>Directors</span></h1>
            <p>Meet our executive leadership team driving corporate strategy, logistics innovation compliance, and international corridor expansion at Scan2Freight.</p>
        </div>
    </section>

    <!-- Board members grid container -->
    <section class="py-5 bg-white">
        <div class="container py-4">
            <div class="bod-section-heading">
                <span class="bod-section-eyebrow">Our Leaders</span>
                <h2 class="bod-section-title">The Executive Board</h2>
            </div>

            <!-- Core Grid -->
            <div class="row g-4 justify-content-center">
                <!-- Director 1 -->
                <div class="col-lg-3 col-md-6">
                    <div class="bod-card">
                        <div class="bod-avatar-wrapper">
                            <i class="fas fa-user-tie"></i>
                        </div>
                        <h3 class="bod-card-title">Vikram Yadav</h3>
                        <span class="bod-card-role">Founder & CEO</span>
                        <p class="bod-card-bio">Over 20 years of cargo and freight experience. Vikram handles company expansion routes, ONDC registry setups, and corporate SLAs.</p>
                        <a href="#" class="bod-linkedin-link"><i class="fab fa-linkedin"></i> Connect LinkedIn</a>
                    </div>
                </div>

                <!-- Director 2 -->
                <div class="col-lg-3 col-md-6">
                    <div class="bod-card">
                        <div class="bod-avatar-wrapper">
                            <i class="fas fa-user-tie"></i>
                        </div>
                        <h3 class="bod-card-title">Devashish Roy</h3>
                        <span class="bod-card-role">Managing Director, Operations</span>
                        <p class="bod-card-bio">Devashish coordinates sorting hub terminals, reefer van cooling SLAs, and express courier route planning across states.</p>
                        <a href="#" class="bod-linkedin-link"><i class="fab fa-linkedin"></i> Connect LinkedIn</a>
                    </div>
                </div>

                <!-- Director 3 -->
                <div class="col-lg-3 col-md-6">
                    <div class="bod-card">
                        <div class="bod-avatar-wrapper">
                            <i class="fas fa-user-tie"></i>
                        </div>
                        <h3 class="bod-card-title">Dr. Ananya Sharma</h3>
                        <span class="bod-card-role">Non-Executive Director</span>
                        <p class="bod-card-bio">Dr. Ananya governs CSR carbon offsets, ISO compliance audits, and clean-energy pilot dispatches across metro hubs.</p>
                        <a href="#" class="bod-linkedin-link"><i class="fab fa-linkedin"></i> Connect LinkedIn</a>
                    </div>
                </div>

                <!-- Director 4 -->
                <div class="col-lg-3 col-md-6">
                    <div class="bod-card">
                        <div class="bod-avatar-wrapper">
                            <i class="fas fa-user-tie"></i>
                        </div>
                        <h3 class="bod-card-title">Rohan Malhotra</h3>
                        <span class="bod-card-role">Independent Director</span>
                        <p class="bod-card-bio">Rohan handles financial governance, corporate investor reporting, audits, and corporate risk mitigation frameworks.</p>
                        <a href="#" class="bod-linkedin-link"><i class="fab fa-linkedin"></i> Connect LinkedIn</a>
                    </div>
                </div>
            </div>

            <!-- Corporate Governance -->
            <div class="row mt-5 pt-3">
                <div class="col-12">
                    <div class="bod-gov-section">
                        <h3 class="bod-gov-title">Corporate Governance Framework</h3>
                        <ul class="bod-gov-list">
                            <li>Commitment to SEBI guidelines and ISO audited annual operational sheets.</li>
                            <li>Quarterly safety audit governance across deep-frozen storage depots and long-haul trucks.</li>
                            <li>Transparent conflict-of-interest guidelines for all third-party cargo vendors.</li>
                        </ul>
                    </div>
                </div>
            </div>
        </div>
    </section>
</main>
@endsection



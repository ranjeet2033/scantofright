@extends('layouts.app')

@section('content')
<style>
    :root {
        --abt-primary: #008080;
        --abt-secondary: #004d4d;
        --abt-accent: #e15f41;
        --abt-text: #334155;
        --abt-light: #f8fafc;
        --abt-transition: all 0.3s cubic-bezier(0.4, 0, 0.2, 1);
    }
    
    .abt-root {
        background-color: var(--abt-light);
        font-family: 'Inter', sans-serif;
        color: var(--abt-text);
        padding-bottom: 60px;
    }
    
    .abt-container {
        max-width: 1100px;
        margin: 0 auto;
        padding: 0 15px;
    }

    /* Elegant Breadcrumb */
    .abt-breadcrumb {
        padding: 15px 0 10px;
        font-size: 0.8rem;
        text-transform: uppercase;
        letter-spacing: 1px;
        color: #64748b;
        font-weight: 600;
        margin-bottom: 10px;
    }
    .abt-breadcrumb a {
        color: var(--abt-primary);
        text-decoration: none;
        transition: color 0.2s ease;
    }
    .abt-breadcrumb a:hover { color: var(--abt-accent); }

    /* Premium Hero Banner (Card Style) */
    .abt-hero {
        padding: 60px 30px;
        background: linear-gradient(135deg, rgba(0, 128, 128, 0.92) 0%, rgba(0, 77, 77, 0.96) 100%), url('{{ asset("images/hero.webp") }}') center/cover;
        border-radius: 12px;
        margin-bottom: 30px;
        text-align: center;
        position: relative;
        overflow: hidden;
        box-shadow: 0 10px 20px -5px rgba(0, 128, 128, 0.2);
    }
    .abt-hero-badge {
        display: inline-block;
        padding: 4px 12px;
        background: var(--abt-accent);
        color: #ffffff;
        border-radius: 20px;
        font-family: 'Outfit', sans-serif;
        font-size: 0.75rem;
        font-weight: 800;
        text-transform: uppercase;
        letter-spacing: 1.5px;
        margin-bottom: 15px;
        box-shadow: 0 2px 5px rgba(225, 95, 65, 0.3);
    }
    .abt-hero h1 {
        font-family: 'Outfit', sans-serif;
        font-size: 2.8rem;
        font-weight: 800;
        margin-bottom: 15px;
        color: #ffffff;
        letter-spacing: -0.5px;
    }
    .abt-hero p {
        font-size: 1.05rem;
        color: rgba(255, 255, 255, 0.9);
        line-height: 1.5;
        max-width: 650px;
        margin: 0 auto;
    }

    /* Who We Are Section */
    .abt-intro-grid {
        display: grid;
        grid-template-columns: 1fr 1fr;
        gap: 30px;
        margin-bottom: 30px;
        align-items: center;
    }
    .abt-intro-text {
        background: #ffffff;
        padding: 30px;
        border-radius: 12px;
        border: 1px solid #e2e8f0;
        box-shadow: 0 2px 4px -1px rgba(0,0,0,0.02);
    }
    .abt-title {
        font-family: 'Outfit', sans-serif;
        font-size: 1.8rem;
        font-weight: 800;
        color: var(--abt-primary);
        margin-bottom: 15px;
    }
    .abt-lead {
        font-size: 0.95rem;
        line-height: 1.6;
        color: #475569;
        margin-bottom: 15px;
    }
    .abt-img-wrap {
        border-radius: 12px;
        overflow: hidden;
        box-shadow: 0 4px 6px -1px rgba(0,0,0,0.05);
        height: 100%;
    }
    .abt-img-wrap img {
        width: 100%;
        height: 100%;
        object-fit: cover;
        transition: var(--abt-transition);
    }
    .abt-img-wrap:hover img {
        transform: scale(1.03);
    }

    /* Mission & Vision */
    .mv-grid {
        display: grid;
        grid-template-columns: 1fr 1fr;
        gap: 20px;
        margin-bottom: 40px;
    }
    .mv-card {
        background: #ffffff;
        border: 1px solid #e2e8f0;
        border-radius: 12px;
        padding: 25px;
        transition: var(--abt-transition);
        display: flex;
        flex-direction: column;
        box-shadow: 0 2px 4px -1px rgba(0,0,0,0.02);
    }
    .mv-card:hover {
        transform: translateY(-4px);
        box-shadow: 0 10px 15px -3px rgba(0,0,0,0.05);
        border-color: var(--abt-primary);
    }
    .mv-icon {
        width: 50px;
        height: 50px;
        background: rgba(0, 128, 128, 0.1);
        color: var(--abt-primary);
        border-radius: 10px;
        display: flex;
        align-items: center;
        justify-content: center;
        font-size: 1.4rem;
        margin-bottom: 15px;
    }
    .mv-card h3 {
        font-family: 'Outfit', sans-serif;
        font-size: 1.25rem;
        font-weight: 700;
        color: var(--abt-primary);
        margin-bottom: 10px;
    }
    .mv-card p {
        font-size: 0.9rem;
        line-height: 1.5;
        color: #64748b;
        margin: 0;
    }

    /* Core Values */
    .values-wrap {
        background: #ffffff;
        padding: 35px;
        border-radius: 12px;
        border: 1px solid #e2e8f0;
        box-shadow: 0 2px 4px -1px rgba(0,0,0,0.02);
    }
    .values-header {
        text-align: center;
        margin-bottom: 30px;
    }
    .values-header h2 {
        font-family: 'Outfit', sans-serif;
        font-size: 1.8rem;
        font-weight: 800;
        color: var(--abt-primary);
        margin-bottom: 10px;
    }
    .values-header p {
        font-size: 0.95rem;
        color: #64748b;
        max-width: 600px;
        margin: 0 auto;
    }
    .values-grid {
        display: grid;
        grid-template-columns: repeat(auto-fit, minmax(220px, 1fr));
        gap: 20px;
    }
    .value-card {
        padding: 20px;
        border-radius: 10px;
        background: var(--abt-light);
        border: 1px solid transparent;
        transition: var(--abt-transition);
        text-align: center;
    }
    .value-card:hover {
        background: #ffffff;
        border-color: #e2e8f0;
        box-shadow: 0 4px 6px -1px rgba(0,0,0,0.05);
        transform: translateY(-3px);
    }
    .value-icon {
        width: 45px;
        height: 45px;
        background: rgba(225, 95, 65, 0.1);
        color: var(--abt-accent);
        border-radius: 8px;
        display: flex;
        align-items: center;
        justify-content: center;
        font-size: 1.2rem;
        margin: 0 auto 15px;
        transition: var(--abt-transition);
    }
    .value-card:hover .value-icon {
        background: var(--abt-accent);
        color: #ffffff;
    }
    .value-card h4 {
        font-family: 'Outfit', sans-serif;
        font-size: 1.1rem;
        font-weight: 700;
        color: var(--abt-primary);
        margin-bottom: 8px;
    }
    .value-card p {
        font-size: 0.85rem;
        line-height: 1.4;
        color: #475569;
        margin: 0;
    }

    /* App Download CTA */
    .app-cta {
        margin-top: 40px;
        background: linear-gradient(135deg, #1e293b 0%, #0f172a 100%);
        border-radius: 12px;
        padding: 40px;
        display: flex;
        align-items: center;
        justify-content: space-between;
        color: white;
        box-shadow: 0 10px 20px rgba(0,0,0,0.1);
    }
    .app-cta-content {
        max-width: 600px;
    }
    .app-cta-content h2 {
        font-family: 'Outfit', sans-serif;
        font-size: 2rem;
        margin-bottom: 15px;
        color: #fff;
    }
    .app-cta-content p {
        font-size: 1.05rem;
        line-height: 1.6;
        color: #cbd5e1;
        margin-bottom: 25px;
    }
    .btn-app-download {
        display: inline-flex;
        align-items: center;
        gap: 10px;
        background-color: #10B981;
        color: white;
        padding: 12px 25px;
        border-radius: 8px;
        font-weight: 600;
        font-size: 1.1rem;
        text-decoration: none;
        transition: background-color 0.2s;
    }
    .btn-app-download:hover {
        background-color: #059669;
        color: white;
    }
    .app-cta-image {
        font-size: 8rem;
        color: rgba(255, 255, 255, 0.1);
        margin-right: 40px;
    }

    @media (max-width: 991px) {
        .abt-intro-grid { grid-template-columns: 1fr; gap: 20px; }
        .abt-intro-text { padding: 20px; }
        .mv-grid { grid-template-columns: 1fr; gap: 15px; }
        .abt-hero { padding: 40px 20px; }
        .abt-hero h1 { font-size: 2rem; }
        .abt-hero p { font-size: 0.95rem; }
    }
    @media (max-width: 576px) {
        .abt-hero { padding: 30px 15px; }
        .abt-hero h1 { font-size: 1.6rem; }
        .abt-hero p { font-size: 0.85rem; }
        .abt-hero-badge { font-size: 0.65rem; padding: 3px 10px; margin-bottom: 10px; }
        .abt-title { font-size: 1.4rem; }
        .abt-lead { font-size: 0.85rem; }
        .values-wrap { padding: 20px 15px; }
        .values-header { margin-bottom: 20px; }
        .values-header h2 { font-size: 1.4rem; }
        .values-header p { font-size: 0.85rem; }
        .values-grid {
            grid-template-columns: repeat(2, 1fr);
            gap: 10px;
        }
        .value-card { padding: 12px; }
        .value-icon {
            width: 35px;
            height: 35px;
            font-size: 0.95rem;
            margin-bottom: 10px;
        }
        .value-card h4 { font-size: 0.85rem; }
        .value-card p { font-size: 0.72rem; line-height: 1.3; }
        
        .app-cta {
            flex-direction: column;
            text-align: center;
            padding: 30px 20px;
        }
        .app-cta-image {
            margin: 30px 0 0 0;
            font-size: 5rem;
        }
    }
</style>

<main class="abt-root">
    <div class="abt-container">
        
        <div class="abt-breadcrumb">
            <a href="{{ route('home') }}">Home</a> &nbsp;/&nbsp; 
            <span style="color:var(--abt-primary);">About Us</span>
        </div>

        <!-- Compact Premium Hero -->
        <section class="abt-hero">
            <div class="abt-hero-badge">Corporate Profile</div>
            <h1>Logistics Excellence</h1>
            <p>Delivering innovation, reliability, and precision in the global supply chain industry through advanced technology and dedicated expertise.</p>
        </section>

        <!-- Tight Intro Section -->
        <section class="abt-intro-grid">
            <div class="abt-intro-text">
                <h2 class="abt-title">Who We Are</h2>
                <p class="abt-lead">
                    Scan2Freight is a premier logistics and freight forwarding company dedicated to simplifying supply chains across the globe. With decades of industry experience, we understand that modern commerce demands speed, transparency, and absolute reliability.
                </p>
                <p class="abt-lead mb-0">
                    Whether you are a small business shipping your first international order, or an enterprise managing a massive global distribution network, our tailored solutions are designed to help you <strong>Do More with Less</strong>. We continuously invest in technology to provide real-time tracking, seamless integrations, and responsive support.
                </p>
            </div>
            <div class="abt-img-wrap">
                <img src="{{ asset('images/ground_transport.webp') }}" alt="Scan2Freight Fleet">
            </div>
        </section>

        <!-- Compact Mission & Vision -->
        <section class="mv-grid">
            <div class="mv-card">
                <div class="mv-icon"><i class="fas fa-bullseye"></i></div>
                <h3>Our Mission</h3>
                <p>To empower global trade by delivering innovative, cost-effective, and sustainable logistics solutions that consistently exceed our customers' expectations in an ever-evolving market.</p>
            </div>
            <div class="mv-card">
                <div class="mv-icon"><i class="fas fa-eye"></i></div>
                <h3>Our Vision</h3>
                <p>To be the world's most trusted logistics partner, recognized for our commitment to environmental sustainability, technological advancement, and unmatched supply chain efficiency.</p>
            </div>
        </section>

        <!-- Embedded Core Values -->
        <section class="values-wrap">
            <div class="values-header">
                <h2>Our Core Values</h2>
                <p>The principles that guide our operations, our relationships, and our commitment to service excellence across the globe.</p>
            </div>
            
            <div class="values-grid">
                <div class="value-card">
                    <div class="value-icon"><i class="fas fa-shield-alt"></i></div>
                    <h4>Reliability</h4>
                    <p>We deliver on our promises, ensuring your cargo arrives safely and on time, every time.</p>
                </div>
                <div class="value-card">
                    <div class="value-icon"><i class="fas fa-leaf"></i></div>
                    <h4>Sustainability</h4>
                    <p>Committed to reducing our carbon footprint through eco-friendly fleets and smart routing.</p>
                </div>
                <div class="value-card">
                    <div class="value-icon"><i class="fas fa-handshake"></i></div>
                    <h4>Integrity</h4>
                    <p>Transparent communication and honest, upfront pricing with zero hidden operational fees.</p>
                </div>
                <div class="value-card">
                    <div class="value-icon"><i class="fas fa-lightbulb"></i></div>
                    <h4>Innovation</h4>
                    <p>Continuously adapting and deploying advanced API technologies to simplify global trade.</p>
                </div>
            </div>
        </section>

        <!-- App Download CTA -->
        <section class="app-cta">
            <div class="app-cta-content">
                <h2>Manage Your Shipments on the Go</h2>
                <p>Download the official Scan2Freight mobile app to track shipments, request quotes, and manage your account directly from your smartphone.</p>
                <a href="{{ asset('downloads/TransportGlobal.apk') }}" download class="btn-app-download"><i class="fab fa-android"></i> Download App (.apk)</a>
            </div>
            <div class="app-cta-image">
                <i class="fas fa-mobile-alt"></i>
            </div>
        </section>

    </div>
</main>
@endsection


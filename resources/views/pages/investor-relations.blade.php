@extends('layouts.app')

@section('content')
<style>
    /* Scoped CSS styling for Investor Relations page */
    :root {
        --ir-primary: var(--brand-secondary);
        --ir-accent: var(--brand-primary);
        --ir-bg-light: #f8fafc;
        --ir-text-dark: #008080;
        --ir-text-muted: #64748b;
        --ir-transition: all 0.3s cubic-bezier(0.4, 0, 0.2, 1);
        --ir-shadow-sm: 0 2px 8px rgba(14, 44, 83, 0.05);
        --ir-shadow-md: 0 10px 30px -5px rgba(14, 44, 83, 0.08);
        --ir-shadow-lg: 0 20px 40px -10px rgba(14, 44, 83, 0.12);
        --ir-radius-sm: 8px;
        --ir-radius-md: 16px;
        --ir-radius-lg: 24px;
    }

    .ir-body {
        font-family: 'Outfit', sans-serif;
        color: var(--ir-text-dark);
        background-color: #ffffff;
        overflow-x: hidden;
    }

    /* Hero section styles */
    .ir-hero {
        position: relative;
        padding: 120px 0 100px 0;
        color: white;
        text-align: center;
        background: linear-gradient(135deg, var(--brand-secondary) 0%, #004d4d 100%);
        overflow: hidden;
    }

    .ir-hero::before {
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

    .ir-hero-content {
        position: relative;
        z-index: 2;
        max-width: 800px;
        margin: 0 auto;
        padding: 0 20px;
    }

    .ir-hero-badge {
        display: inline-block;
        background: rgba(225, 95, 65, 0.1);
        border: 1px solid rgba(225, 95, 65, 0.2);
        color: var(--ir-accent);
        padding: 6px 18px;
        border-radius: 30px;
        font-size: 0.85rem;
        font-weight: 700;
        text-transform: uppercase;
        letter-spacing: 1.5px;
        margin-bottom: 20px;
    }

    .ir-hero h1 {
        font-size: 3.5rem;
        font-weight: 900;
        line-height: 1.15;
        margin-bottom: 20px;
        letter-spacing: -1px;
    }

    .ir-hero h1 span {
        color: var(--ir-accent);
    }

    .ir-hero p {
        font-size: 1.15rem;
        color: rgba(255, 255, 255, 0.8);
        line-height: 1.6;
        margin-bottom: 0;
    }

    /* Section Headers */
    .ir-section-heading {
        text-align: center;
        margin-bottom: 60px;
        position: relative;
    }

    .ir-section-eyebrow {
        color: var(--ir-accent);
        font-weight: 800;
        font-size: 0.85rem;
        text-transform: uppercase;
        letter-spacing: 2px;
        display: block;
        margin-bottom: 10px;
    }

    .ir-section-title {
        color: var(--ir-primary);
        font-weight: 900;
        font-size: 2.5rem;
        letter-spacing: -0.5px;
    }

    .ir-section-title::after {
        content: '';
        display: block;
        width: 60px;
        height: 4px;
        background: var(--ir-accent);
        margin: 15px auto 0 auto;
        border-radius: 2px;
    }

    /* Report Card */
    .ir-report-card {
        background: #ffffff;
        border: 1px solid rgba(14, 44, 83, 0.06);
        border-radius: var(--ir-radius-md);
        padding: 30px;
        box-shadow: var(--ir-shadow-sm);
        transition: var(--ir-transition);
        display: flex;
        align-items: center;
        justify-content: space-between;
        margin-bottom: 15px;
    }

    .ir-report-card:hover {
        transform: translateY(-3px);
        box-shadow: var(--ir-shadow-md);
        border-color: rgba(225, 95, 65, 0.15);
    }

    .ir-report-info {
        display: flex;
        align-items: center;
        gap: 20px;
    }

    .ir-report-icon {
        font-size: 2rem;
        color: var(--ir-accent);
    }

    .ir-report-title {
        font-size: 1.15rem;
        font-weight: 800;
        color: var(--ir-primary);
        margin: 0;
    }

    .ir-report-meta {
        font-size: 0.85rem;
        color: var(--ir-text-muted);
        font-weight: 600;
        margin-top: 4px;
        display: block;
    }

    .ir-download-btn {
        background: rgba(14, 44, 83, 0.05);
        color: var(--ir-primary);
        border: none;
        border-radius: var(--ir-radius-sm);
        padding: 10px 20px;
        font-size: 0.9rem;
        font-weight: 700;
        cursor: pointer;
        transition: var(--ir-transition);
        display: inline-flex;
        align-items: center;
        gap: 8px;
        text-decoration: none !important;
    }

    .ir-report-card:hover .ir-download-btn {
        background: var(--ir-accent);
        color: #ffffff;
    }

    /* Interactive Stats grid */
    .ir-stats-grid {
        display: grid;
        grid-template-columns: repeat(3, 1fr);
        gap: 25px;
        margin-bottom: 50px;
    }

    .ir-stat-item {
        background: #ffffff;
        border: 1px solid rgba(14, 44, 83, 0.06);
        border-radius: var(--ir-radius-md);
        padding: 30px;
        text-align: center;
        box-shadow: var(--ir-shadow-sm);
    }

    .ir-stat-label {
        font-size: 0.85rem;
        font-weight: 700;
        color: var(--ir-text-muted);
        text-transform: uppercase;
        letter-spacing: 1.05px;
        margin-bottom: 8px;
        display: block;
    }

    .ir-stat-value {
        font-size: 2.2rem;
        font-weight: 900;
        color: var(--ir-primary);
    }

    .ir-stat-change {
        font-size: 0.9rem;
        font-weight: 700;
        color: #10b981;
        margin-top: 5px;
        display: block;
    }

    /* Corporate calendar */
    .ir-calendar-card {
        background: #ffffff;
        border: 1px solid rgba(14, 44, 83, 0.08);
        border-radius: var(--ir-radius-md);
        padding: 40px;
        box-shadow: var(--ir-shadow-md);
    }

    .ir-calendar-title {
        color: var(--ir-primary);
        font-weight: 900;
        font-size: 1.5rem;
        margin-bottom: 25px;
    }

    .ir-calendar-list {
        list-style: none;
        padding-left: 0;
        margin-bottom: 0;
    }

    .ir-calendar-item {
        display: flex;
        gap: 20px;
        border-bottom: 1.5px dashed rgba(14, 44, 83, 0.08);
        padding-bottom: 20px;
        margin-bottom: 20px;
    }

    .ir-calendar-item:last-child {
        border-bottom: none;
        padding-bottom: 0;
        margin-bottom: 0;
    }

    .ir-calendar-date-box {
        background: rgba(225, 95, 65, 0.08);
        color: var(--ir-accent);
        width: 70px;
        height: 70px;
        border-radius: var(--ir-radius-sm);
        display: flex;
        flex-direction: column;
        align-items: center;
        justify-content: center;
        font-weight: 850;
        flex-shrink: 0;
    }

    .ir-calendar-date-day {
        font-size: 1.4rem;
        line-height: 1;
    }

    .ir-calendar-date-month {
        font-size: 0.8rem;
        text-transform: uppercase;
        margin-top: 2px;
    }

    .ir-calendar-desc {
        display: flex;
        flex-direction: column;
        justify-content: center;
    }

    .ir-calendar-event-title {
        font-size: 1.1rem;
        font-weight: 800;
        color: var(--ir-primary);
        margin: 0 0 5px 0;
    }

    .ir-calendar-event-time {
        font-size: 0.85rem;
        color: var(--ir-text-muted);
        font-weight: 600;
    }

    @media (max-width: 991px) {
        .ir-hero h1 { font-size: 2.8rem; }
        .ir-stats-grid { grid-template-columns: 1fr; }
        .ir-report-card { flex-direction: column; align-items: flex-start; gap: 20px; }
        .ir-download-btn { width: 100%; justify-content: center; }
    }
</style>

<main class="ir-body">
    <!-- Hero Section -->
    <section class="ir-hero">
        <div class="ir-hero-content">
            <span class="ir-hero-badge">Financial Portal</span>
            <h1>Investor <span>Relations</span></h1>
            <p>Access our quarterly reports, operational audit sheets, SEBI financial announcement logs, and investor calendar schedules.</p>
        </div>
    </section>

    <!-- Investor Portal container -->
    <section class="py-5 bg-white">
        <div class="container py-4">
            <!-- Stats overview -->
            <div class="ir-stats-grid">
                <div class="ir-stat-item">
                    <span class="ir-stat-label">FY26 Q1 Revenue</span>
                    <div class="ir-stat-value">$450 Cr</div>
                    <span class="ir-stat-change"><i class="fas fa-arrow-up"></i> +18% YoY</span>
                </div>

                <div class="ir-stat-item">
                    <span class="ir-stat-label">EBITDA Margin</span>
                    <div class="ir-stat-value">16.4%</div>
                    <span class="ir-stat-change"><i class="fas fa-arrow-up"></i> +1.2% QoQ</span>
                </div>

                <div class="ir-stat-item">
                    <span class="ir-stat-label">Operational CAGR</span>
                    <div class="ir-stat-value">22.5%</div>
                    <span class="ir-stat-change"><i class="fas fa-arrow-up"></i> 5-Year Average</span>
                </div>
            </div>

            <div class="row g-5">
                <!-- Financial downloads -->
                <div class="col-lg-7">
                    <div class="abt-section-heading text-start mb-4">
                        <span class="ir-section-eyebrow">Downloads</span>
                        <h2 class="ir-section-title" style="margin-left: 0; text-align: left; font-size: 1.8rem;">Financial Disclosures</h2>
                    </div>

                    <!-- Report 1 -->
                    <div class="ir-report-card">
                        <div class="ir-report-info">
                            <i class="far fa-file-pdf ir-report-icon"></i>
                            <div>
                                <h4 class="ir-report-title">Q1 FY26 Financial Statement</h4>
                                <span class="ir-report-meta">PDF • 4.2 MB • Published August 2026</span>
                            </div>
                        </div>
                        <a href="#" class="ir-download-btn"><i class="fas fa-download"></i> Download</a>
                    </div>

                    <!-- Report 2 -->
                    <div class="ir-report-card">
                        <div class="ir-report-info">
                            <i class="far fa-file-pdf ir-report-icon"></i>
                            <div>
                                <h4 class="ir-report-title">Annual Operating Report FY25</h4>
                                <span class="ir-report-meta">PDF • 12.8 MB • Published May 2026</span>
                            </div>
                        </div>
                        <a href="#" class="ir-download-btn"><i class="fas fa-download"></i> Download</a>
                    </div>

                    <!-- Report 3 -->
                    <div class="ir-report-card">
                        <div class="ir-report-info">
                            <i class="far fa-file-pdf ir-report-icon"></i>
                            <div>
                                <h4 class="ir-report-title">Notice of Annual General Meeting 2025</h4>
                                <span class="ir-report-meta">PDF • 1.5 MB • Published September 2025</span>
                            </div>
                        </div>
                        <a href="#" class="ir-download-btn"><i class="fas fa-download"></i> Download</a>
                    </div>
                </div>

                <!-- Investor Calendar -->
                <div class="col-lg-5">
                    <div class="ir-calendar-card">
                        <h3 class="ir-calendar-title"><i class="far fa-calendar-alt"></i> Corporate Calendar</h3>
                        <ul class="ir-calendar-list">
                            <li class="ir-calendar-item">
                                <div class="ir-calendar-date-box">
                                    <span class="ir-calendar-date-day">14</span>
                                    <span class="ir-calendar-date-month">Sep</span>
                                </div>
                                <div class="ir-calendar-desc">
                                    <h4 class="ir-calendar-event-title">15th Annual General Meeting</h4>
                                    <span class="ir-calendar-event-time">11:00 AM IST • Virtual Meeting Portal</span>
                                </div>
                            </li>

                            <li class="ir-calendar-item">
                                <div class="ir-calendar-date-box">
                                    <span class="ir-calendar-date-day">08</span>
                                    <span class="ir-calendar-date-month">Nov</span>
                                </div>
                                <div class="ir-calendar-desc">
                                    <h4 class="ir-calendar-event-title">Q2 FY26 Earnings Conference Call</h4>
                                    <span class="ir-calendar-event-time">04:00 PM IST • Audio Webcast Link</span>
                                </div>
                            </li>
                        </ul>
                    </div>
                </div>
            </div>
        </div>
    </section>
</main>
@endsection



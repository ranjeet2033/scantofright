@extends('layouts.app')

@section('content')
<style>
    /* Scoped CSS styling for Career page */
    :root {
        --car-primary: var(--brand-secondary);
        --car-accent: var(--brand-primary);
        --car-bg-light: #f8fafc;
        --car-text-dark: #008080;
        --car-text-muted: #64748b;
        --car-transition: all 0.3s cubic-bezier(0.4, 0, 0.2, 1);
        --car-shadow-sm: 0 2px 8px rgba(14, 44, 83, 0.05);
        --car-shadow-md: 0 10px 30px -5px rgba(14, 44, 83, 0.08);
        --car-shadow-lg: 0 20px 40px -10px rgba(14, 44, 83, 0.12);
        --car-radius-sm: 8px;
        --car-radius-md: 16px;
        --car-radius-lg: 24px;
    }

    .car-body {
        font-family: 'Outfit', sans-serif;
        color: var(--car-text-dark);
        background-color: #ffffff;
        overflow-x: hidden;
    }

    /* Hero section styles */
    .car-hero {
        position: relative;
        padding: 120px 0 100px 0;
        color: white;
        text-align: center;
        background: linear-gradient(135deg, var(--brand-secondary) 0%, #004d4d 100%);
        overflow: hidden;
    }

    .car-hero::before {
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

    .car-hero-content {
        position: relative;
        z-index: 2;
        max-width: 800px;
        margin: 0 auto;
        padding: 0 20px;
    }

    .car-hero-badge {
        display: inline-block;
        background: rgba(225, 95, 65, 0.1);
        border: 1px solid rgba(225, 95, 65, 0.2);
        color: var(--car-accent);
        padding: 6px 18px;
        border-radius: 30px;
        font-size: 0.85rem;
        font-weight: 700;
        text-transform: uppercase;
        letter-spacing: 1.5px;
        margin-bottom: 20px;
    }

    .car-hero h1 {
        font-size: 3.5rem;
        font-weight: 900;
        line-height: 1.15;
        margin-bottom: 20px;
        letter-spacing: -1px;
    }

    .car-hero h1 span {
        color: var(--car-accent);
    }

    .car-hero p {
        font-size: 1.15rem;
        color: rgba(255, 255, 255, 0.8);
        line-height: 1.6;
        margin-bottom: 0;
    }

    /* Section Headers */
    .car-section-heading {
        text-align: center;
        margin-bottom: 60px;
        position: relative;
    }

    .car-section-eyebrow {
        color: var(--car-accent);
        font-weight: 800;
        font-size: 0.85rem;
        text-transform: uppercase;
        letter-spacing: 2px;
        display: block;
        margin-bottom: 10px;
    }

    .car-section-title {
        color: var(--car-primary);
        font-weight: 900;
        font-size: 2.5rem;
        letter-spacing: -0.5px;
    }

    .car-section-title::after {
        content: '';
        display: block;
        width: 60px;
        height: 4px;
        background: var(--car-accent);
        margin: 15px auto 0 auto;
        border-radius: 2px;
    }

    /* Perk Card style */
    .car-perk-card {
        background: #ffffff;
        border: 1px solid rgba(14, 44, 83, 0.06);
        border-radius: var(--car-radius-md);
        padding: 35px 30px;
        box-shadow: var(--car-shadow-sm);
        transition: var(--car-transition);
        height: 100%;
        display: flex;
        flex-direction: column;
    }

    .car-perk-card:hover {
        transform: translateY(-5px);
        box-shadow: var(--car-shadow-lg);
        border-color: rgba(225, 95, 65, 0.15);
    }

    .car-perk-icon {
        font-size: 2.5rem;
        color: var(--car-accent);
        margin-bottom: 20px;
    }

    .car-perk-title {
        font-size: 1.25rem;
        font-weight: 850;
        color: var(--car-primary);
        margin-bottom: 10px;
    }

    .car-perk-desc {
        font-size: 0.95rem;
        color: var(--car-text-muted);
        line-height: 1.6;
        margin: 0;
    }

    /* Open Positions Cards */
    .car-job-card {
        background: #ffffff;
        border: 1px solid rgba(14, 44, 83, 0.08);
        border-radius: var(--car-radius-md);
        padding: 30px;
        box-shadow: var(--car-shadow-sm);
        transition: var(--car-transition);
        margin-bottom: 20px;
        display: flex;
        justify-content: space-between;
        align-items: center;
    }

    .car-job-card:hover {
        border-color: rgba(225, 95, 65, 0.15);
        box-shadow: var(--car-shadow-md);
        transform: translateY(-2px);
    }

    .car-job-info {
        display: flex;
        flex-direction: column;
    }

    .car-job-title {
        font-size: 1.25rem;
        font-weight: 850;
        color: var(--car-primary);
        margin: 0 0 8px 0;
    }

    .car-job-meta {
        font-size: 0.85rem;
        font-weight: 700;
        color: var(--car-text-muted);
        display: flex;
        gap: 15px;
        align-items: center;
    }

    .car-job-badge {
        background: rgba(225, 95, 65, 0.08);
        color: var(--car-accent);
        padding: 2px 10px;
        border-radius: 30px;
        text-transform: uppercase;
        font-size: 0.75rem;
        font-weight: 800;
    }

    .car-apply-btn {
        background: var(--car-primary);
        color: #ffffff;
        border: none;
        border-radius: var(--car-radius-sm);
        padding: 12px 24px;
        font-size: 0.9rem;
        font-weight: 700;
        cursor: pointer;
        transition: var(--car-transition);
        text-decoration: none !important;
    }

    .car-job-card:hover .car-apply-btn {
        background: var(--car-accent);
        box-shadow: 0 4px 12px rgba(225, 95, 65, 0.25);
    }

    /* Application Form Section */
    .car-form-section {
        background: linear-gradient(135deg, var(--car-primary) 0%, #004d4d 100%);
        color: white;
        padding: 90px 0;
    }

    .car-form-container {
        max-width: 900px;
        margin: 0 auto;
        background: rgba(255, 255, 255, 0.04);
        border: 1px solid rgba(255, 255, 255, 0.08);
        border-radius: var(--car-radius-lg);
        padding: 50px;
        backdrop-filter: blur(10px);
        box-shadow: 0 25px 60px rgba(0, 0, 0, 0.25);
    }

    .car-form-container h2 {
        font-size: 2.2rem;
        font-weight: 900;
        text-align: center;
        margin-bottom: 15px;
        color: #fff;
    }

    .car-form-container p {
        text-align: center;
        color: rgba(255, 255, 255, 0.7);
        margin-bottom: 40px;
        font-size: 1.05rem;
    }

    .car-grid-layout {
        display: grid;
        grid-template-columns: 1fr 1fr;
        gap: 25px;
        margin-bottom: 30px;
    }

    .car-form-group {
        display: flex;
        flex-direction: column;
    }

    .car-form-group.full-width {
        grid-column: span 2;
    }

    .car-form-group label {
        font-size: 0.85rem;
        font-weight: 700;
        color: rgba(255, 255, 255, 0.8);
        text-transform: uppercase;
        letter-spacing: 0.5px;
        margin-bottom: 8px;
    }

    .car-form-group input, .car-form-group select, .car-form-group textarea {
        padding: 14px 18px;
        background: rgba(255, 255, 255, 0.08);
        border: 1px solid rgba(255, 255, 255, 0.15);
        border-radius: var(--car-radius-sm);
        color: white;
        font-size: 0.95rem;
        font-weight: 600;
        transition: var(--car-transition);
        outline: none;
    }

    .car-form-group input::placeholder, .car-form-group textarea::placeholder {
        color: rgba(255, 255, 255, 0.4);
    }

    .car-form-group input:focus, .car-form-group select:focus, .car-form-group textarea:focus {
        border-color: var(--car-accent);
        background: rgba(255, 255, 255, 0.12);
        box-shadow: 0 0 0 3px rgba(225, 95, 65, 0.25);
    }

    .car-form-group select option {
        background: var(--car-primary);
        color: white;
    }

    .car-submit-btn {
        width: 100%;
        padding: 16px;
        background: var(--car-accent);
        color: white;
        border: none;
        border-radius: var(--car-radius-sm);
        font-size: 1.1rem;
        font-weight: 700;
        text-transform: uppercase;
        letter-spacing: 1px;
        cursor: pointer;
        transition: var(--car-transition);
        box-shadow: 0 4px 15px rgba(225, 95, 65, 0.35);
    }

    .car-submit-btn:hover {
        background: #ff2a4e;
        box-shadow: 0 8px 25px rgba(225, 95, 65, 0.5);
        transform: translateY(-2px);
    }

    .car-form-alert {
        display: none;
        padding: 15px;
        border-radius: var(--car-radius-sm);
        margin-top: 20px;
        font-size: 0.95rem;
        font-weight: 600;
    }

    .car-form-alert.success {
        background-color: rgba(25, 135, 84, 0.1);
        border: 1px solid rgba(25, 135, 84, 0.2);
        color: #198754;
    }

    @media (max-width: 991px) {
        .car-hero h1 { font-size: 2.8rem; }
        .car-job-card { flex-direction: column; align-items: flex-start; gap: 20px; }
        .car-apply-btn { width: 100%; justify-content: center; }
        .car-form-container { padding: 30px 20px; }
    }
    @media (max-width: 768px) {
        .car-grid-layout { grid-template-columns: 1fr; }
        .car-form-group.full-width { grid-column: span 1; }
    }
</style>

<main class="car-body">
    <!-- Hero Section -->
    <section class="car-hero">
        <div class="car-hero-content">
            <span class="car-hero-badge">Join our team</span>
            <h1>Careers at <span>Scan2Freight</span></h1>
            <p>Ready to build automated shipping APIs, coordinate cold-chain sorting systems, or manage global airline manifests? Join our growing logistics towers.</p>
        </div>
    </section>

    <!-- Why Join Us Section -->
    <section class="py-5 bg-white">
        <div class="container py-4">
            <div class="car-section-heading">
                <span class="car-section-eyebrow">Perks & Benefits</span>
                <h2 class="car-section-title">Why Build with Scan2Freight?</h2>
            </div>

            <div class="row g-4">
                <!-- Perk 1 -->
                <div class="col-lg-4 col-md-6">
                    <div class="car-perk-card">
                        <div class="car-perk-icon">💼</div>
                        <h3 class="car-perk-title">Competitive Packages</h3>
                        <p class="car-perk-desc">Industry-leading salaries, performance bonuses, health insurance schemes, and PF/gratuity allocations.</p>
                    </div>
                </div>

                <!-- Perk 2 -->
                <div class="col-lg-4 col-md-6">
                    <div class="car-perk-card">
                        <div class="car-perk-icon">🚀</div>
                        <h3 class="car-perk-title">Fast Growth Track</h3>
                        <p class="car-perk-desc">Own logistics tower routes or develop new API workflows with flat hierarchy and direct founder alignments.</p>
                    </div>
                </div>

                <!-- Perk 3 -->
                <div class="col-lg-4 col-md-12">
                    <div class="car-perk-card">
                        <div class="car-perk-icon">🎓</div>
                        <h3 class="car-perk-title">Continuous Upskilling</h3>
                        <p class="car-perk-desc">Regular training workshops for customs broker clearance laws, modern 3PL warehouse dispatches, and cloud APIs.</p>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- Open Positions List -->
    <section class="py-5" style="background-color: var(--car-bg-light);">
        <div class="container">
            <div class="car-section-heading">
                <span class="car-section-eyebrow">We are hiring</span>
                <h2 class="car-section-title">Active Job Openings</h2>
            </div>

            <div class="max-width-800 mx-auto" style="max-width: 850px; margin: 0 auto;">
                <!-- Job 1 -->
                <div class="car-job-card">
                    <div class="car-job-info">
                        <h3 class="car-job-title">Senior Full-Stack Laravel Engineer</h3>
                        <div class="car-job-meta">
                            <span>Logistics Tech Tower</span>
                            <span>•</span>
                            <span>Ludhiana (HQ), India</span>
                            <span class="car-job-badge">Full Time</span>
                        </div>
                    </div>
                    <a href="#applyForm" class="car-apply-btn" onclick="selectRole('Senior Laravel Engineer')">Apply Job</a>
                </div>

                <!-- Job 2 -->
                <div class="car-job-card">
                    <div class="car-job-info">
                        <h3 class="car-job-title">Cold-Chain sorting Depo Lead</h3>
                        <div class="car-job-meta">
                            <span>Operations & Cold-Chain</span>
                            <span>•</span>
                            <span>Mumbai Port Terminal</span>
                            <span class="car-job-badge">Full Time</span>
                        </div>
                    </div>
                    <a href="#applyForm" class="car-apply-btn" onclick="selectRole('Cold-Chain Depo Lead')">Apply Job</a>
                </div>

                <!-- Job 3 -->
                <div class="car-job-card">
                    <div class="car-job-info">
                        <h3 class="car-job-title">Customs Clearance Broker & Compliance Manager</h3>
                        <div class="car-job-meta">
                            <span>Global Trade Compliance</span>
                            <span>•</span>
                            <span>Gurugram Regional HQ</span>
                            <span class="car-job-badge">Full Time</span>
                        </div>
                    </div>
                    <a href="#applyForm" class="car-apply-btn" onclick="selectRole('Customs Compliance Manager')">Apply Job</a>
                </div>
            </div>
        </div>
    </section>

    <!-- Application Intake Form -->
    <section class="car-form-section" id="applyForm">
        <div class="container">
            <div class="car-form-container">
                <h2>Submit Your Application</h2>
                <p>Submit your resume details, and our human resource team will contact you for virtual interviews within 3 working days.</p>

                <form id="carAppForm" onsubmit="submitCarApp(event)">
                    <div class="car-grid-layout">
                        <div class="car-form-group">
                            <label for="car-name">Full Name</label>
                            <input type="text" id="car-name" placeholder="John Doe" required>
                        </div>
                        <div class="car-form-group">
                            <label for="car-email">Email Address</label>
                            <input type="email" id="car-email" placeholder="john@example.com" required>
                        </div>
                        <div class="car-form-group">
                            <label for="car-phone">Phone Number</label>
                            <input type="tel" id="car-phone" placeholder="e.g. +91 88472 29778" required>
                        </div>
                        <div class="car-form-group">
                            <label for="car-role">Select Target Role</label>
                            <select id="car-role" required>
                                <option value="Senior Laravel Engineer">Senior Full-Stack Laravel Engineer</option>
                                <option value="Cold-Chain Depo Lead">Cold-Chain sorting Depo Lead</option>
                                <option value="Customs Compliance Manager">Customs Broker & Compliance Manager</option>
                                <option value="other">Other Operations / Internship Roles</option>
                            </select>
                        </div>
                        <div class="car-form-group full-width">
                            <label for="car-cv">Link to Resume (Google Drive / Dropbox)</label>
                            <input type="url" id="car-cv" placeholder="e.g. https://drive.google.com/..." required>
                        </div>
                        <div class="car-form-group full-width">
                            <label for="car-cover">Cover Letter / Describe your logistics background</label>
                            <textarea id="car-cover" placeholder="Tell us why you are a great fit for Scan2Freight..." style="min-height: 120px;" required></textarea>
                        </div>
                    </div>

                    <button type="submit" class="car-submit-btn">Submit Application</button>
                </form>
                <div class="car-form-alert" id="carFormAlert"></div>
            </div>
        </div>
    </section>
</main>

<script>
    function selectRole(roleName) {
        const select = document.getElementById('car-role');
        if (select) {
            select.value = roleName;
        }
    }

    function submitCarApp(event) {
        event.preventDefault();
        const name = document.getElementById('car-name').value;
        const alertBox = document.getElementById('carFormAlert');

        alertBox.className = 'car-form-alert success';
        alertBox.textContent = 'Congratulations, ' + name + '! Your application was successfully submitted to our recruitment desk.';
        alertBox.style.display = 'block';

        document.getElementById('carAppForm').reset();
        setTimeout(() => alertBox.style.display = 'none', 5000);
    }
</script>
@endsection



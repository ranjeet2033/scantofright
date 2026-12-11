@extends('layouts.app')

@section('content')
<style>
    /* Scoped CSS styling for Media page */
    :root {
        --med-primary: var(--brand-secondary);
        --med-accent: var(--brand-primary);
        --med-bg-light: #f8fafc;
        --med-text-dark: #008080;
        --med-text-muted: #64748b;
        --med-transition: all 0.3s cubic-bezier(0.4, 0, 0.2, 1);
        --med-shadow-sm: 0 2px 8px rgba(14, 44, 83, 0.05);
        --med-shadow-md: 0 10px 30px -5px rgba(14, 44, 83, 0.08);
        --med-shadow-lg: 0 20px 40px -10px rgba(14, 44, 83, 0.12);
        --med-radius-sm: 8px;
        --med-radius-md: 16px;
        --med-radius-lg: 24px;
    }

    .med-body {
        font-family: 'Outfit', sans-serif;
        color: var(--med-text-dark);
        background-color: #ffffff;
        overflow-x: hidden;
    }

    /* Hero section styles */
    .med-hero {
        position: relative;
        padding: 120px 0 100px 0;
        color: white;
        text-align: center;
        background: linear-gradient(135deg, var(--brand-secondary) 0%, #004d4d 100%);
        overflow: hidden;
    }

    .med-hero::before {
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

    .med-hero-content {
        position: relative;
        z-index: 2;
        max-width: 800px;
        margin: 0 auto;
        padding: 0 20px;
    }

    .med-hero-badge {
        display: inline-block;
        background: rgba(225, 95, 65, 0.1);
        border: 1px solid rgba(225, 95, 65, 0.2);
        color: var(--med-accent);
        padding: 6px 18px;
        border-radius: 30px;
        font-size: 0.85rem;
        font-weight: 700;
        text-transform: uppercase;
        letter-spacing: 1.5px;
        margin-bottom: 20px;
    }

    .med-hero h1 {
        font-size: 3.5rem;
        font-weight: 900;
        line-height: 1.15;
        margin-bottom: 20px;
        letter-spacing: -1px;
    }

    .med-hero h1 span {
        color: var(--med-accent);
    }

    .med-hero p {
        font-size: 1.15rem;
        color: rgba(255, 255, 255, 0.8);
        line-height: 1.6;
        margin-bottom: 0;
    }

    /* Section Headers */
    .med-section-heading {
        text-align: center;
        margin-bottom: 50px;
        position: relative;
    }

    .med-section-eyebrow {
        color: var(--med-accent);
        font-weight: 800;
        font-size: 0.85rem;
        text-transform: uppercase;
        letter-spacing: 2px;
        display: block;
        margin-bottom: 10px;
    }

    .med-section-title {
        color: var(--med-primary);
        font-weight: 900;
        font-size: 2.5rem;
        letter-spacing: -0.5px;
    }

    .med-section-title::after {
        content: '';
        display: block;
        width: 60px;
        height: 4px;
        background: var(--med-accent);
        margin: 15px auto 0 auto;
        border-radius: 2px;
    }

    /* Press Card */
    .med-card {
        background: #ffffff;
        border: 1px solid rgba(14, 44, 83, 0.06);
        border-radius: var(--med-radius-md);
        box-shadow: var(--med-shadow-sm);
        transition: var(--med-transition);
        height: 100%;
        display: flex;
        flex-direction: column;
    }

    .med-card:hover {
        transform: translateY(-5px);
        box-shadow: var(--med-shadow-lg);
        border-color: rgba(225, 95, 65, 0.15);
    }

    .med-card-content {
        padding: 30px;
        display: flex;
        flex-direction: column;
        flex-grow: 1;
    }

    .med-card-meta {
        font-size: 0.85rem;
        color: var(--med-accent);
        font-weight: 800;
        text-transform: uppercase;
        letter-spacing: 1px;
        margin-bottom: 10px;
        display: block;
    }

    .med-card-title {
        color: var(--med-primary);
        font-size: 1.3rem;
        font-weight: 855;
        line-height: 1.35;
        margin-bottom: 12px;
    }

    .med-card-desc {
        color: var(--med-text-muted);
        font-size: 0.95rem;
        line-height: 1.6;
        margin-bottom: 20px;
        flex-grow: 1;
    }

    .med-card-footer {
        border-top: 1px solid rgba(14, 44, 83, 0.06);
        padding-top: 15px;
        display: flex;
        justify-content: space-between;
        align-items: center;
        font-size: 0.85rem;
        font-weight: 700;
        color: var(--med-primary);
    }

    .med-readmore {
        color: var(--med-accent);
        text-decoration: none;
        display: inline-flex;
        align-items: center;
        gap: 5px;
        transition: var(--med-transition);
    }

    .med-card:hover .med-readmore {
        gap: 8px;
    }

    /* Press Kit section */
    .med-kit-card {
        background: #ffffff;
        border: 1px solid rgba(14, 44, 83, 0.08);
        border-radius: var(--med-radius-md);
        padding: 40px;
        box-shadow: var(--med-shadow-md);
    }

    .med-kit-title {
        color: var(--med-primary);
        font-weight: 900;
        font-size: 1.5rem;
        margin-bottom: 25px;
    }

    .med-kit-list {
        list-style: none;
        padding-left: 0;
        margin-bottom: 0;
    }

    .med-kit-item {
        display: flex;
        align-items: center;
        justify-content: space-between;
        border-bottom: 1.5px dashed rgba(14, 44, 83, 0.08);
        padding-bottom: 15px;
        margin-bottom: 15px;
    }

    .med-kit-item:last-child {
        border-bottom: none;
        padding-bottom: 0;
        margin-bottom: 0;
    }

    .med-kit-info {
        display: flex;
        align-items: center;
        gap: 15px;
    }

    .med-kit-file-icon {
        font-size: 1.8rem;
        color: var(--med-accent);
    }

    .med-kit-file-name {
        font-size: 1rem;
        font-weight: 800;
        color: var(--med-primary);
        margin: 0;
    }

    .med-kit-file-size {
        font-size: 0.8rem;
        color: var(--med-text-muted);
        font-weight: 600;
        display: block;
        margin-top: 2px;
    }

    .med-kit-download-btn {
        color: var(--med-primary);
        font-size: 1.1rem;
        transition: var(--med-transition);
        text-decoration: none !important;
    }

    .med-kit-download-btn:hover {
        color: var(--med-accent);
    }

    /* Callback Form */
    .med-callback-section {
        background: linear-gradient(135deg, var(--med-primary) 0%, #133a6b 100%);
        color: #ffffff;
        border-radius: var(--med-radius-lg);
        padding: 60px;
        position: relative;
        overflow: hidden;
        box-shadow: var(--med-shadow-lg);
    }

    .med-callback-title {
        font-size: 2.2rem;
        font-weight: 900;
        margin-bottom: 15px;
        letter-spacing: -0.5px;
    }

    .med-callback-sub {
        color: rgba(255, 255, 255, 0.8);
        font-size: 1rem;
        margin-bottom: 30px;
    }

    .med-callback-input, .med-callback-textarea {
        background: rgba(255, 255, 255, 0.08);
        border: 1px solid rgba(255, 255, 255, 0.15);
        border-radius: var(--med-radius-sm);
        padding: 14px 18px;
        color: #ffffff;
        font-size: 0.95rem;
        font-weight: 600;
        width: 100%;
        outline: none;
        transition: var(--med-transition);
    }

    .med-callback-input:focus, .med-callback-textarea:focus {
        background: rgba(255, 255, 255, 0.15);
        border-color: #ffffff;
    }

    .med-callback-btn {
        background: var(--med-accent);
        color: #ffffff;
        border: none;
        border-radius: var(--med-radius-sm);
        padding: 14px 28px;
        font-size: 0.95rem;
        font-weight: 700;
        text-transform: uppercase;
        cursor: pointer;
        width: 100%;
        box-shadow: 0 4px 12px rgba(225, 95, 65, 0.35);
    }

    .med-callback-btn:hover {
        background: #ff2a4e;
        box-shadow: 0 8px 25px rgba(225, 95, 65, 0.5);
        transform: translateY(-2px);
    }

    .med-form-alert {
        display: none;
        padding: 15px;
        border-radius: var(--med-radius-sm);
        margin-top: 15px;
        font-size: 0.9rem;
        font-weight: 600;
    }

    .med-form-alert.success {
        background-color: rgba(25, 135, 84, 0.1);
        border: 1px solid rgba(25, 135, 84, 0.2);
        color: #198754;
    }

    @media (max-width: 991px) {
        .med-hero h1 { font-size: 2.8rem; }
        .med-callback-section { padding: 40px 25px; text-align: center; }
    }
</style>

<main class="med-body">
    <!-- Hero Section -->
    <section class="med-hero">
        <div class="med-hero-content">
            <span class="med-hero-badge">Press Room</span>
            <h1>Media & <span>Press Kit</span></h1>
            <p>Read our recent corporate press releases, download official high-resolution logo assets, or request media commentary from our executive panel.</p>
        </div>
    </section>

    <!-- Content Section -->
    <section class="py-5 bg-white">
        <div class="container py-4">
            <div class="row g-5">
                <!-- Press Releases -->
                <div class="col-lg-7">
                    <div class="med-section-heading text-start mb-4">
                        <span class="med-section-eyebrow">News</span>
                        <h2 class="med-section-title" style="margin-left: 0; text-align: left; font-size: 1.8rem;">Recent Press Releases</h2>
                    </div>

                    <div class="row g-4">
                        <!-- News 1 -->
                        <div class="col-12">
                            <div class="med-card">
                                <div class="med-card-content">
                                    <span class="med-card-meta">Corporate • Aug 02, 2026</span>
                                    <h3 class="med-card-title">Scan2Freight opens 5 new temperature controlled sorting depots</h3>
                                    <p class="med-card-desc">To meet growing healthcare and clinical vaccine shipping demand, we have launched five certified cold storage hubs in major western states, expanding reefer truck networks.</p>
                                    <div class="med-card-footer">
                                        <span>Read Time: 3 Min</span>
                                        <a href="#" class="med-readmore">Download PDF <i class="fas fa-arrow-right"></i></a>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <!-- News 2 -->
                        <div class="col-12">
                            <div class="med-card">
                                <div class="med-card-content">
                                    <span class="med-card-meta">Technology • Jul 20, 2026</span>
                                    <h3 class="med-card-title">Scan2Freight completes ONDC network direct logistics module</h3>
                                    <p class="med-card-desc">We have completed direct protocol API schema mappings with the ONDC seller registry, enabling local merchants to fulfill orders without paying heavy marketplace commissions.</p>
                                    <div class="med-card-footer">
                                        <span>Read Time: 4 Min</span>
                                        <a href="#" class="med-readmore">Download PDF <i class="fas fa-arrow-right"></i></a>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Press Kit downloads -->
                <div class="col-lg-5">
                    <div class="med-kit-card">
                        <h3 class="med-kit-title"><i class="fas fa-folder-open"></i> Brand Press Kit</h3>
                        <ul class="med-kit-list">
                            <li class="med-kit-item">
                                <div class="med-kit-info">
                                    <i class="far fa-file-archive med-kit-file-icon"></i>
                                    <div>
                                        <h4 class="med-kit-file-name">Scan2Freight Logos Pack</h4>
                                        <span class="med-kit-file-size">ZIP • SVG & PNG • 3.5 MB</span>
                                    </div>
                                </div>
                                <a href="#" class="med-kit-download-btn"><i class="fas fa-download"></i></a>
                            </li>

                            <li class="med-kit-item">
                                <div class="med-kit-info">
                                    <i class="far fa-file-pdf med-kit-file-icon"></i>
                                    <div>
                                        <h4 class="med-kit-file-name">Company Corporate Profile</h4>
                                        <span class="med-kit-file-size">PDF • 1.2 MB • Updated 2026</span>
                                    </div>
                                </div>
                                <a href="#" class="med-kit-download-btn"><i class="fas fa-download"></i></a>
                            </li>

                            <li class="med-kit-item">
                                <div class="med-kit-info">
                                    <i class="far fa-file-archive med-kit-file-icon"></i>
                                    <div>
                                        <h4 class="med-kit-file-name">Board Directors Portraits</h4>
                                        <span class="med-kit-file-size">ZIP • High-Res JPG • 15.4 MB</span>
                                    </div>
                                </div>
                                <a href="#" class="med-kit-download-btn"><i class="fas fa-download"></i></a>
                            </li>
                        </ul>
                    </div>
                </div>
            </div>

            <!-- Media relations contact form -->
            <div class="med-callback-section">
                <div class="row align-items-center">
                    <div class="col-lg-6 text-start mb-4 mb-lg-0">
                        <h2 class="med-callback-title">Media Relations Contact</h2>
                        <p class="med-callback-sub">Are you a journalist seeking quotes, statistics on supply chain shifts, or executive board interviews? Drop a request, and our media team will connect with you.</p>
                    </div>

                    <div class="col-lg-6">
                        <form id="medCallbackForm" onsubmit="submitMedCallback(event)">
                            <div class="row g-3">
                                <div class="col-md-6 text-start">
                                    <label class="form-label text-white-50 small fw-bold">Journalist Name</label>
                                    <input type="text" class="med-callback-input" id="medName" placeholder="e.g. Ramesh Kumar" required>
                                </div>
                                <div class="col-md-6 text-start">
                                    <label class="form-label text-white-50 small fw-bold">Publication Name</label>
                                    <input type="text" class="med-callback-input" id="medPub" placeholder="e.g. Business News" required>
                                </div>
                                <div class="col-md-12 text-start">
                                    <label class="form-label text-white-50 small fw-bold">Inquiry Details</label>
                                    <textarea class="med-callback-textarea" id="medDetails" placeholder="Details of your press request..." style="min-height: 80px;" required></textarea>
                                </div>
                                <div class="col-md-12">
                                    <button type="submit" class="med-callback-btn">Send Press Inquiry</button>
                                </div>
                            </div>
                        </form>
                        <div class="med-form-alert" id="medFormAlert"></div>
                    </div>
                </div>
            </div>
        </div>
    </section>
</main>

<script>
    function submitMedCallback(event) {
        event.preventDefault();
        const name = document.getElementById('medName').value;
        const alertBox = document.getElementById('medFormAlert');

        alertBox.className = 'med-form-alert success';
        alertBox.textContent = 'Press inquiry recorded for ' + name + '. Our media coordinator will email you shortly.';
        alertBox.style.display = 'block';

        document.getElementById('medCallbackForm').reset();
        setTimeout(() => alertBox.style.display = 'none', 5000);
    }
</script>
@endsection



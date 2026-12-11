@extends('layouts.app')

@section('content')
<style>
    /* Scoped CSS styling for Locate Us page */
    :root {
        --loc-primary: var(--brand-secondary);
        --loc-accent: var(--brand-primary);
        --loc-bg-light: #f8fafc;
        --loc-text-dark: #008080;
        --loc-text-muted: #64748b;
        --loc-transition: all 0.3s cubic-bezier(0.4, 0, 0.2, 1);
        --loc-shadow-sm: 0 2px 8px rgba(14, 44, 83, 0.05);
        --loc-shadow-md: 0 10px 30px -5px rgba(14, 44, 83, 0.08);
        --loc-shadow-lg: 0 20px 40px -10px rgba(14, 44, 83, 0.12);
        --loc-radius-sm: 8px;
        --loc-radius-md: 16px;
        --loc-radius-lg: 24px;
    }

    .loc-body {
        font-family: 'Outfit', sans-serif;
        color: var(--loc-text-dark);
        background-color: #ffffff;
        overflow-x: hidden;
    }

    /* Hero section styles */
    .loc-hero {
        position: relative;
        padding: 120px 0 100px 0;
        color: white;
        text-align: center;
        background: linear-gradient(135deg, var(--brand-secondary) 0%, #004d4d 100%);
        overflow: hidden;
    }

    .loc-hero::before {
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

    .loc-hero-content {
        position: relative;
        z-index: 2;
        max-width: 800px;
        margin: 0 auto;
        padding: 0 20px;
    }

    .loc-hero-badge {
        display: inline-block;
        background: rgba(225, 95, 65, 0.1);
        border: 1px solid rgba(225, 95, 65, 0.2);
        color: var(--loc-accent);
        padding: 6px 18px;
        border-radius: 30px;
        font-size: 0.85rem;
        font-weight: 700;
        text-transform: uppercase;
        letter-spacing: 1.5px;
        margin-bottom: 20px;
    }

    .loc-hero h1 {
        font-size: 3.5rem;
        font-weight: 900;
        line-height: 1.15;
        margin-bottom: 20px;
        letter-spacing: -1px;
    }

    .loc-hero h1 span {
        color: var(--loc-accent);
    }

    .loc-hero p {
        font-size: 1.15rem;
        color: rgba(255, 255, 255, 0.8);
        line-height: 1.6;
        margin-bottom: 30px;
    }

    /* Locate Search Bar */
    .loc-search-wrapper {
        position: relative;
        max-width: 600px;
        margin: 0 auto;
    }

    .loc-search-input {
        width: 100%;
        padding: 16px 25px 16px 55px;
        background: #ffffff;
        border: 1px solid rgba(14, 44, 83, 0.15);
        border-radius: 50px;
        color: var(--loc-text-dark);
        font-size: 1.05rem;
        font-weight: 600;
        outline: none;
        box-shadow: var(--loc-shadow-md);
        transition: var(--loc-transition);
    }

    .loc-search-input:focus {
        border-color: var(--loc-accent);
        box-shadow: 0 0 0 3px rgba(225, 95, 65, 0.15);
    }

    .loc-search-icon {
        position: absolute;
        left: 22px;
        top: 50%;
        transform: translateY(-50%);
        font-size: 1.2rem;
        color: var(--loc-text-muted);
    }

    /* Office Card style */
    .loc-card {
        background: #ffffff;
        border: 1px solid rgba(14, 44, 83, 0.06);
        border-radius: var(--loc-radius-md);
        padding: 35px 30px;
        box-shadow: var(--loc-shadow-sm);
        transition: var(--loc-transition);
        height: 100%;
        display: flex;
        flex-direction: column;
        position: relative;
        overflow: hidden;
    }

    .loc-card::after {
        content: '';
        position: absolute;
        top: 0;
        left: 0;
        width: 100%;
        height: 4px;
        background: linear-gradient(90deg, var(--loc-primary) 0%, var(--loc-accent) 100%);
        transform: scaleX(0);
        transform-origin: left;
        transition: var(--loc-transition);
    }

    .loc-card:hover {
        transform: translateY(-5px);
        box-shadow: var(--loc-shadow-lg);
        border-color: rgba(225, 95, 65, 0.15);
    }

    .loc-card:hover::after {
        transform: scaleX(1);
    }

    .loc-card-badge {
        display: inline-block;
        background: rgba(14, 44, 83, 0.05);
        color: var(--loc-primary);
        padding: 4px 12px;
        border-radius: 30px;
        text-transform: uppercase;
        font-size: 0.75rem;
        font-weight: 800;
        align-self: flex-start;
        margin-bottom: 20px;
    }

    .loc-card-title {
        color: var(--loc-primary);
        font-size: 1.35rem;
        font-weight: 850;
        margin-bottom: 15px;
    }

    .loc-detail-row {
        display: flex;
        gap: 12px;
        margin-bottom: 12px;
        align-items: flex-start;
        font-size: 0.95rem;
    }

    .loc-detail-row:last-child {
        margin-bottom: 20px;
    }

    .loc-detail-icon {
        color: var(--loc-accent);
        font-size: 1.1rem;
        width: 20px;
        text-align: center;
        margin-top: 3px;
    }

    .loc-detail-text {
        color: var(--loc-text-muted);
        line-height: 1.5;
        margin: 0;
    }

    .loc-detail-text a {
        color: inherit;
        text-decoration: none;
        transition: var(--loc-transition);
    }

    .loc-detail-text a:hover {
        color: var(--loc-accent);
    }

    .loc-map-btn {
        margin-top: auto;
        display: inline-flex;
        align-items: center;
        justify-content: center;
        width: 100%;
        padding: 12px;
        background: var(--loc-bg-light);
        color: var(--loc-primary) !important;
        font-weight: 700;
        border-radius: var(--loc-radius-sm);
        text-decoration: none !important;
        border: 1px solid rgba(14, 44, 83, 0.08);
        transition: var(--loc-transition);
    }

    .loc-card:hover .loc-map-btn {
        background: var(--loc-primary);
        color: #ffffff !important;
        border-color: var(--loc-primary);
    }

    @media (max-width: 991px) {
        .loc-hero h1 { font-size: 2.8rem; }
    }
</style>

<main class="loc-body">
    <!-- Hero Section -->
    <section class="loc-hero">
        <div class="loc-hero-content">
            <span class="loc-hero-badge">Global Presence</span>
            <h1>Locate Our <span>Offices & Hubs</span></h1>
            <p>Find Scan2Freight corporate office parks, sorting terminals, and service drop-off coordinates nearest to you.</p>

            <div class="loc-search-wrapper">
                <i class="fas fa-search loc-search-icon"></i>
                <input type="text" id="locSearchInput" class="loc-search-input" placeholder="Search by city, country, or terminal category..." onkeyup="searchLocations()">
            </div>
        </div>
    </section>

    <!-- Location grid container -->
    <section class="py-5 bg-white">
        <div class="container py-4">
            <div class="row g-4" id="locGrid">
                <!-- Location 1 -->
                <div class="col-lg-4 col-md-6 loc-item-box">
                    <div class="loc-card">
                        <span class="loc-card-badge">Headquarters</span>
                        <h3 class="loc-card-title">Corporate Headquarters</h3>
                        
                        <div class="loc-detail-row">
                            <i class="fas fa-map-marker-alt loc-detail-icon"></i>
                            <p class="loc-detail-text">NEAR LOGISTIC PARK, LUDHIANA<br><small style="font-style: italic;">(serving all over India through agency network)</small></p>
                        </div>
                        <div class="loc-detail-row">
                            <i class="fas fa-phone-alt loc-detail-icon"></i>
                            <p class="loc-detail-text"><a href="tel:+918847229778">+91 88472 29778</a></p>
                        </div>
                        <div class="loc-detail-row">
                            <i class="fas fa-envelope loc-detail-icon"></i>
                            <p class="loc-detail-text"><a href="mailto:admin@scan2freight.com">admin@scan2freight.com</a><br><a href="mailto:info@scan2freight.com">info@scan2freight.com</a></p>
                        </div>

                        <a href="https://maps.google.com" target="_blank" class="loc-map-btn"><i class="fas fa-location-arrow me-2"></i> View on Map</a>
                    </div>
                </div>

                <!-- Location 2 -->
                <div class="col-lg-4 col-md-6 loc-item-box">
                    <div class="loc-card">
                        <span class="loc-card-badge">Regional Sorting Terminal</span>
                        <h3 class="loc-card-title">Mumbai Port Hub</h3>
                        
                        <div class="loc-detail-row">
                            <i class="fas fa-map-marker-alt loc-detail-icon"></i>
                            <p class="loc-detail-text">JNPT Logistics Yard Gate 4, Navi Mumbai, Maharashtra 400707, India</p>
                        </div>
                        <div class="loc-detail-row">
                            <i class="fas fa-phone-alt loc-detail-icon"></i>
                            <p class="loc-detail-text"><a href="tel:+912288880000">+91 22 8888 0000</a></p>
                        </div>
                        <div class="loc-detail-row">
                            <i class="fas fa-envelope loc-detail-icon"></i>
                            <p class="loc-detail-text"><a href="mailto:mumbai.hub@scan2freight.com">mumbai.hub@scan2freight.com</a></p>
                        </div>

                        <a href="https://maps.google.com" target="_blank" class="loc-map-btn"><i class="fas fa-location-arrow me-2"></i> View on Map</a>
                    </div>
                </div>

                <!-- Location 3 -->
                <div class="col-lg-4 col-md-6 loc-item-box">
                    <div class="loc-card">
                        <span class="loc-card-badge">Regional Sorting Terminal</span>
                        <h3 class="loc-card-title">Bengaluru Airport Depot</h3>
                        
                        <div class="loc-detail-row">
                            <i class="fas fa-map-marker-alt loc-detail-icon"></i>
                            <p class="loc-detail-text">KIA Air Cargo Village Block C, Devanahalli, Bengaluru 560300, India</p>
                        </div>
                        <div class="loc-detail-row">
                            <i class="fas fa-phone-alt loc-detail-icon"></i>
                            <p class="loc-detail-text"><a href="tel:+918077770000">+91 80 7777 0000</a></p>
                        </div>
                        <div class="loc-detail-row">
                            <i class="fas fa-envelope loc-detail-icon"></i>
                            <p class="loc-detail-text"><a href="mailto:blr.hub@scan2freight.com">blr.hub@scan2freight.com</a></p>
                        </div>

                        <a href="https://maps.google.com" target="_blank" class="loc-map-btn"><i class="fas fa-location-arrow me-2"></i> View on Map</a>
                    </div>
                </div>

                <!-- Location 4 -->
                <div class="col-lg-4 col-md-6 loc-item-box">
                    <div class="loc-card">
                        <span class="loc-card-badge">International Office</span>
                        <h3 class="loc-card-title">London Heathrow Terminal</h3>
                        
                        <div class="loc-detail-row">
                            <i class="fas fa-map-marker-alt loc-detail-icon"></i>
                            <p class="loc-detail-text">Heathrow Air Cargo Terminal Office 10, Hounslow TW6 3QJ, UK</p>
                        </div>
                        <div class="loc-detail-row">
                            <i class="fas fa-phone-alt loc-detail-icon"></i>
                            <p class="loc-detail-text"><a href="tel:+442079460000">+44 20 7946 0000</a></p>
                        </div>
                        <div class="loc-detail-row">
                            <i class="fas fa-envelope loc-detail-icon"></i>
                            <p class="loc-detail-text"><a href="mailto:london.hub@scan2freight.com">london.hub@scan2freight.com</a></p>
                        </div>

                        <a href="https://maps.google.com" target="_blank" class="loc-map-btn"><i class="fas fa-location-arrow me-2"></i> View on Map</a>
                    </div>
                </div>

                <!-- Location 5 -->
                <div class="col-lg-4 col-md-6 loc-item-box">
                    <div class="loc-card">
                        <span class="loc-card-badge">International Office</span>
                        <h3 class="loc-card-title">New York JFK Depot</h3>
                        
                        <div class="loc-detail-row">
                            <i class="fas fa-map-marker-alt loc-detail-icon"></i>
                            <p class="loc-detail-text">JFK International Airport Cargo Bldg 82, Jamaica, NY 11430, USA</p>
                        </div>
                        <div class="loc-detail-row">
                            <i class="fas fa-phone-alt loc-detail-icon"></i>
                            <p class="loc-detail-text"><a href="tel:+12125550000">+1 212 555 0000</a></p>
                        </div>
                        <div class="loc-detail-row">
                            <i class="fas fa-envelope loc-detail-icon"></i>
                            <p class="loc-detail-text"><a href="mailto:jfk.hub@scan2freight.com">jfk.hub@scan2freight.com</a></p>
                        </div>

                        <a href="https://maps.google.com" target="_blank" class="loc-map-btn"><i class="fas fa-location-arrow me-2"></i> View on Map</a>
                    </div>
                </div>

                <!-- Location 6 -->
                <div class="col-lg-4 col-md-6 loc-item-box">
                    <div class="loc-card">
                        <span class="loc-card-badge">International Office</span>
                        <h3 class="loc-card-title">Sydney Airport Hub</h3>
                        
                        <div class="loc-detail-row">
                            <i class="fas fa-map-marker-alt loc-detail-icon"></i>
                            <p class="loc-detail-text">Kingsford Smith Cargo Terminal Bldg 1, Mascot NSW 2020, Australia</p>
                        </div>
                        <div class="loc-detail-row">
                            <i class="fas fa-phone-alt loc-detail-icon"></i>
                            <p class="loc-detail-text"><a href="tel:+61293820000">+61 2 9382 0000</a></p>
                        </div>
                        <div class="loc-detail-row">
                            <i class="fas fa-envelope loc-detail-icon"></i>
                            <p class="loc-detail-text"><a href="mailto:syd.hub@scan2freight.com">syd.hub@scan2freight.com</a></p>
                        </div>

                        <a href="https://maps.google.com" target="_blank" class="loc-map-btn"><i class="fas fa-location-arrow me-2"></i> View on Map</a>
                    </div>
                </div>
            </div>
        </div>
    </section>
</main>

<script>
    function searchLocations() {
        const query = document.getElementById('locSearchInput').value.toLowerCase();
        const items = document.querySelectorAll('.loc-item-box');

        items.forEach(item => {
            const title = item.querySelector('.loc-card-title').textContent.toLowerCase();
            const badge = item.querySelector('.loc-card-badge').textContent.toLowerCase();
            const desc = item.querySelector('.loc-detail-row p').textContent.toLowerCase();
            const text = title + ' ' + badge + ' ' + desc;
            
            if (text.includes(query)) {
                item.style.display = 'block';
            } else {
                item.style.display = 'none';
            }
        });
    }
</script>
@endsection



<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta http-equiv="Cache-Control" content="no-cache, no-store, must-revalidate">
    <meta http-equiv="Pragma" content="no-cache">
    <meta http-equiv="Expires" content="0">
    <title>Scan2Freight - Global Logistics Solutions</title>
@include('partials.pwa-head')

    <!-- Fonts & Icons -->
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&display=swap" rel="stylesheet">
    
    <!-- Font Awesome -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    
    <!-- Custom CSS (with auto-cache busting) -->
    <link rel="stylesheet" href="{{ asset('css/style.css') }}?v={{ file_exists(public_path('css/style.css')) ? filemtime(public_path('css/style.css')) : time() }}">

    <style>
        .s2f-navbar-top {
            display: flex;
            justify-content: space-between;
            align-items: center;
            padding: 7px 24px;
            background-color: #006666;
            color: #ffffff;
            font-size: 0.82rem;
            flex-wrap: wrap;
            gap: 8px;
        }
        .s2f-top-contacts {
            display: flex;
            align-items: center;
            gap: 18px;
        }
        .s2f-top-auth {
            display: flex;
            align-items: center;
            gap: 10px;
        }
        .s2f-top-auth a {
            color: #ffffff;
            text-decoration: none;
            font-weight: 600;
            display: inline-flex;
            align-items: center;
            gap: 5px;
            transition: color 0.2s;
        }
        .s2f-top-auth a:hover {
            color: #ffd700;
        }
        .s2f-auth-sep {
            color: rgba(255, 255, 255, 0.4);
            font-size: 0.75rem;
        }
        .btn-nav-login {
            display: inline-flex;
            align-items: center;
            gap: 6px;
            padding: 8px 16px;
            border: 1.5px solid var(--primary-color, #008080);
            border-radius: 4px;
            color: var(--primary-color, #008080) !important;
            font-weight: 700;
            font-size: 0.88rem;
            transition: all 0.25s ease;
            background: #ffffff;
            text-decoration: none;
            flex-shrink: 0;
        }
        .btn-nav-login:hover {
            background-color: var(--primary-color, #008080);
            color: #ffffff !important;
            box-shadow: 0 2px 8px rgba(0, 128, 128, 0.25);
        }
        .btn-nav-dashboard {
            display: inline-flex;
            align-items: center;
            gap: 6px;
            padding: 8px 16px;
            background-color: #0284c7;
            border: 1.5px solid #0284c7;
            border-radius: 4px;
            color: #ffffff !important;
            font-weight: 700;
            font-size: 0.88rem;
            transition: all 0.25s ease;
            text-decoration: none;
            flex-shrink: 0;
        }
        .btn-nav-dashboard:hover {
            background-color: #0369a1;
            border-color: #0369a1;
            color: #ffffff !important;
            box-shadow: 0 2px 8px rgba(2, 132, 199, 0.3);
        }
        @media (max-width: 991px) {
            .s2f-navbar-top {
                justify-content: center;
                text-align: center;
            }
            .s2f-top-contacts {
                justify-content: center;
                font-size: 0.75rem;
                gap: 12px;
            }
            .s2f-top-auth {
                justify-content: center;
                font-size: 0.75rem;
            }
            .btn-nav-login, .btn-nav-dashboard {
                width: 100% !important;
                text-align: center !important;
                justify-content: center !important;
                margin-top: 6px;
                padding: 10px 14px !important;
                box-sizing: border-box;
            }
        }
    </style>
</head>
<body>

    <!-- Topbar -->
    <div class="s2f-navbar-top">
        <div class="s2f-top-contacts">
            <span><i class="fas fa-headset"></i> +91 88472 29778</span>
            <span><i class="fas fa-paper-plane"></i> info@scan2freight.com</span>
        </div>
        <div class="s2f-top-auth">
            @auth
                @if(Auth::user()->role === 'admin')
                    <a href="{{ route('admin.dashboard') }}" style="color: #ffd700; font-weight: 700;"><i class="fas fa-shield-alt"></i> Admin Panel ({{ Str::limit(Auth::user()->name, 14) }})</a>
                @else
                    <a href="{{ route('customer.dashboard') }}" style="color: #ffd700; font-weight: 700;"><i class="fas fa-tachometer-alt"></i> Customer Portal ({{ Str::limit(Auth::user()->name, 14) }})</a>
                @endif
                <span class="s2f-auth-sep">|</span>
                <form action="{{ route('logout') }}" method="POST" style="display:inline;" id="topbar-logout-form">
                    @csrf
                    <a href="#" onclick="event.preventDefault(); document.getElementById('topbar-logout-form').submit();" style="color: #ffffff;"><i class="fas fa-sign-out-alt"></i> Logout</a>
                </form>
            @else
                <a href="{{ route('login') }}"><i class="fas fa-user-lock"></i> Client Login</a>
                <span class="s2f-auth-sep">|</span>
                <a href="{{ route('register') }}"><i class="fas fa-user-plus"></i> Register</a>
            @endauth
        </div>
    </div>

    <!-- Main Navbar -->
    <nav class="s2f-navbar">
        <div class="s2f-navbar-main">
            <a href="{{ route('home') }}" class="s2f-navbar-brand" style="display: flex; align-items: center; gap: 10px; text-decoration: none; margin-right: 40px; flex-shrink: 0;">
                <img src="{{ asset('images/logo.jpg') }}" alt="Scan2Freight Logo" style="height: 55px; max-height: 50px; width: auto; max-width: 100%; object-fit: contain;">
            </a>
            <!-- Hamburger Menu Toggle -->
            <button class="s2f-nav-toggle" aria-label="Toggle navigation" onclick="document.querySelector('.s2f-navbar-nav').classList.toggle('active'); this.classList.toggle('active');">
                <span></span>
                <span></span>
                <span></span>
            </button>
            
            <div class="s2f-navbar-nav">
                <!-- <a href="{{ route('home') }}">Home</a> -->
                <!-- Dropdown 1: Freight & Transit -->
                <div class="s2f-dropdown">
                    <a href="{{ route('services') }}#freight" class="s2f-dropbtn" style="display: inline-flex; align-items: center; gap: 5px;">
                        Freight & Transit <i class="fas fa-chevron-down" style="font-size: 0.8rem; margin-left: 2px;"></i>
                    </a>
                    <div class="s2f-dropdown-content">
                        <div class="s2f-megamenu-2col">
                            <div class="s2f-megamenu-col">
                                <a href="{{ route('air-freight') }}" style="font-weight: 700;">Air Freight (Overview)</a>
                                <a href="{{ route('air-freight.express') }}" style="padding-left: 25px; font-size: 0.85rem; opacity: 0.85;"><i class="fas fa-bolt" style="margin-right: 5px;"></i> Express Cargo</a>
                                <a href="{{ route('air-freight.charter') }}" style="padding-left: 25px; font-size: 0.85rem; opacity: 0.85;"><i class="fas fa-helicopter" style="margin-right: 5px;"></i> Air Charter</a>
                                <a href="{{ route('air-freight.consolidation') }}" style="padding-left: 25px; font-size: 0.85rem; opacity: 0.85;"><i class="fas fa-boxes" style="margin-right: 5px;"></i> Air Consolidation</a>
                                <a href="{{ route('sea-freight') }}" style="font-weight: 700; margin-top: 10px;">Sea Freight (Overview)</a>
                                <a href="{{ route('sea-freight.fcl') }}" style="padding-left: 25px; font-size: 0.85rem; opacity: 0.85;"><i class="fas fa-ship" style="margin-right: 5px;"></i> FCL Services</a>
                                <a href="{{ route('sea-freight.lcl') }}" style="padding-left: 25px; font-size: 0.85rem; opacity: 0.85;"><i class="fas fa-cubes" style="margin-right: 5px;"></i> LCL Consolidation</a>
                                <a href="{{ route('sea-freight.roro-breakbulk') }}" style="padding-left: 25px; font-size: 0.85rem; opacity: 0.85;"><i class="fas fa-anchor" style="margin-right: 5px;"></i> RoRo & Breakbulk</a>
                                <a href="{{ route('road-transportation') }}" style="font-weight: 700; margin-top: 10px;">Road Transport (Overview)</a>
                                <a href="{{ route('road-transportation.ftl') }}" style="padding-left: 25px; font-size: 0.85rem; opacity: 0.85;"><i class="fas fa-truck" style="margin-right: 5px;"></i> FTL Full Truckload</a>
                                <a href="{{ route('road-transportation.ltl') }}" style="padding-left: 25px; font-size: 0.85rem; opacity: 0.85;"><i class="fas fa-truck-loading" style="margin-right: 5px;"></i> LTL Groupage</a>
                                <a href="{{ route('road-transportation.heavy-haulage') }}" style="padding-left: 25px; font-size: 0.85rem; opacity: 0.85;"><i class="fas fa-trailer" style="margin-right: 5px;"></i> ODC & Heavy Haulage</a>
                            </div>
                            <div class="s2f-megamenu-col">
                                <a href="{{ route('rail-freight') }}" style="font-weight: 700;">Rail Freight (Overview)</a>
                                <a href="{{ route('rail-freight.intermodal') }}" style="padding-left: 25px; font-size: 0.85rem; opacity: 0.85;"><i class="fas fa-train" style="margin-right: 5px;"></i> FCL Intermodal</a>
                                <a href="{{ route('rail-freight.bulk') }}" style="padding-left: 25px; font-size: 0.85rem; opacity: 0.85;"><i class="fas fa-dumpster" style="margin-right: 5px;"></i> Bulk & Wagon</a>
                                <a href="{{ route('rail-freight.reefer') }}" style="padding-left: 25px; font-size: 0.85rem; opacity: 0.85;"><i class="fas fa-snowflake" style="margin-right: 5px;"></i> Reefer Rail Cargo</a>
                                <a href="{{ route('multimodal-transport') }}" style="font-weight: 700; margin-top: 10px;">Multimodal Transport</a>
                                <a href="{{ route('multimodal-transport.sea-air') }}" style="padding-left: 25px; font-size: 0.85rem; opacity: 0.85;"><i class="fas fa-plane-departure" style="margin-right: 5px;"></i> Sea-Air Services</a>
                                <a href="{{ route('multimodal-transport.rail-road') }}" style="padding-left: 25px; font-size: 0.85rem; opacity: 0.85;"><i class="fas fa-truck-moving" style="margin-right: 5px;"></i> Rail-Road Intermodal</a>
                                <a href="{{ route('multimodal-transport.sea-rail') }}" style="padding-left: 25px; font-size: 0.85rem; opacity: 0.85;"><i class="fas fa-train" style="margin-right: 5px;"></i> Sea-Rail Staging</a>
                                <a href="{{ route('cargo-consolidation') }}" style="font-weight: 700; margin-top: 10px;">Cargo Consolidation</a>
                                <a href="{{ route('cargo-consolidation.ocean-lcl') }}" style="padding-left: 25px; font-size: 0.85rem; opacity: 0.85;"><i class="fas fa-ship" style="margin-right: 5px;"></i> Ocean LCL Consol</a>
                                <a href="{{ route('cargo-consolidation.air-consol') }}" style="padding-left: 25px; font-size: 0.85rem; opacity: 0.85;"><i class="fas fa-plane" style="margin-right: 5px;"></i> Air Consolidation</a>
                                <a href="{{ route('cargo-consolidation.road-groupage') }}" style="padding-left: 25px; font-size: 0.85rem; opacity: 0.85;"><i class="fas fa-truck-loading" style="margin-right: 5px;"></i> Road Groupage / LTL</a>
                                <a href="{{ route('customs-brokerage') }}" style="font-weight: 700; margin-top: 10px; color: #008080;"><i class="fas fa-file-invoice-dollar" style="margin-right: 5px;"></i> Customs Clearance & Brokerage</a>
                                <a href="{{ route('import-services') }}" style="font-weight: 700; margin-top: 6px; color: #e15f41;"><i class="fas fa-file-import" style="margin-right: 5px;"></i> Import Services</a>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Dropdown 2: Specialized Services -->
                <div class="s2f-dropdown">
                    <a href="{{ route('services') }}#specialized" class="s2f-dropbtn" style="display: inline-flex; align-items: center; gap: 5px;">
                        Specialized Services <i class="fas fa-chevron-down" style="font-size: 0.8rem; margin-left: 2px;"></i>
                    </a>
                    <div class="s2f-dropdown-content s2f-dropdown-center">
                        <div class="s2f-megamenu-3col">
                            <div class="s2f-megamenu-col">
                                <a href="{{ route('perishable-goods') }}" style="font-weight: 700;">Perishable Goods (Cold Chain)</a>
                                <a href="{{ route('perishable-goods.chilled') }}" style="padding-left: 20px; font-size: 0.82rem; opacity: 0.85;"><i class="fas fa-temperature-low" style="margin-right: 5px;"></i> Chilled & Fresh</a>
                                <a href="{{ route('perishable-goods.frozen') }}" style="padding-left: 20px; font-size: 0.82rem; opacity: 0.85;"><i class="fas fa-snowflake" style="margin-right: 5px;"></i> Frozen & Deep Freeze</a>
                                <a href="{{ route('perishable-goods.pharma') }}" style="padding-left: 20px; font-size: 0.82rem; opacity: 0.85;"><i class="fas fa-prescription-bottle-alt" style="margin-right: 5px;"></i> Pharma Compliance</a>
                                
                                <a href="{{ route('break-bulk') }}" style="margin-top: 10px; font-weight: 700;">Break Bulk Cargo</a>
                                <a href="{{ route('break-bulk.steel') }}" style="padding-left: 20px; font-size: 0.82rem; opacity: 0.85;"><i class="fas fa-boxes" style="margin-right: 5px;"></i> Steel & Metals</a>
                                <a href="{{ route('break-bulk.heavy-lift') }}" style="padding-left: 20px; font-size: 0.82rem; opacity: 0.85;"><i class="fas fa-cogs" style="margin-right: 5px;"></i> Heavy-Lift Machinery</a>
                                <a href="{{ route('break-bulk.timber') }}" style="padding-left: 20px; font-size: 0.82rem; opacity: 0.85;"><i class="fas fa-tree" style="margin-right: 5px;"></i> Forestry & Timber</a>
                            </div>
                            <div class="s2f-megamenu-col">
                                <a href="{{ route('oog-cargo') }}" style="font-weight: 700;">OOG Cargo</a>
                                <a href="{{ route('oog-cargo.containers') }}" style="padding-left: 20px; font-size: 0.82rem; opacity: 0.85;"><i class="fas fa-box" style="margin-right: 5px;"></i> Flat-Racks & Open-Tops</a>
                                <a href="{{ route('oog-cargo.drayage') }}" style="padding-left: 20px; font-size: 0.82rem; opacity: 0.85;"><i class="fas fa-truck-moving" style="margin-right: 5px;"></i> Heavy Haulage Drayage</a>
                                
                                <a href="{{ route('container-services') }}" style="margin-top: 10px; font-weight: 700;">Container Services</a>
                                <a href="{{ route('container-services.depot') }}" style="padding-left: 20px; font-size: 0.82rem; opacity: 0.85;"><i class="fas fa-warehouse" style="margin-right: 5px;"></i> Depot & Storage</a>
                                <a href="{{ route('container-services.maintenance') }}" style="padding-left: 20px; font-size: 0.82rem; opacity: 0.85;"><i class="fas fa-tools" style="margin-right: 5px;"></i> Maintenance & Repairs</a>
                                <a href="{{ route('container-services.specs') }}" style="padding-left: 20px; font-size: 0.82rem; opacity: 0.85;"><i class="fas fa-clipboard-list" style="margin-right: 5px;"></i> ISO Specifications</a>
                            </div>
                            <div class="s2f-megamenu-col">
                                <a href="{{ route('container-leasing') }}" style="font-weight: 700;">Container Leasing</a>
                                <a href="{{ route('container-leasing.schemes') }}" style="padding-left: 20px; font-size: 0.82rem; opacity: 0.85;"><i class="fas fa-file-contract" style="margin-right: 5px;"></i> Schemes & Contracts</a>
                                <a href="{{ route('container-leasing.sales') }}" style="padding-left: 20px; font-size: 0.82rem; opacity: 0.85;"><i class="fas fa-shopping-cart" style="margin-right: 5px;"></i> Sales & Purchase</a>
                                <a href="{{ route('container-leasing.repositioning') }}" style="padding-left: 20px; font-size: 0.82rem; opacity: 0.85;"><i class="fas fa-exchange-alt" style="margin-right: 5px;"></i> One-Way Repositioning</a>
                                
                                <a href="{{ route('african-freight') }}" style="margin-top: 10px; font-weight: 700;">African Landlocked Freight</a>
                                <a href="{{ route('african-freight.durban') }}" style="padding-left: 20px; font-size: 0.82rem; opacity: 0.85;"><i class="fas fa-truck" style="margin-right: 5px;"></i> Durban-Lusaka Corridor</a>
                                <a href="{{ route('african-freight.beira') }}" style="padding-left: 20px; font-size: 0.82rem; opacity: 0.85;"><i class="fas fa-route" style="margin-right: 5px;"></i> Beira-Harare Corridor</a>
                                <a href="{{ route('african-freight.mombasa') }}" style="padding-left: 20px; font-size: 0.82rem; opacity: 0.85;"><i class="fas fa-shipping-fast" style="margin-right: 5px;"></i> Mombasa-Kampala Corridor</a>
                                <a href="{{ route('customs-brokerage') }}" style="padding-left: 20px; font-size: 0.82rem; color: #e15f41; font-weight: 600;"><i class="fas fa-certificate" style="margin-right: 5px;"></i> African Waiver Certificates</a>
                                
                                <a href="{{ route('mongolia-freight') }}" style="margin-top: 10px; font-weight: 700;">Mongolia Consignment</a>
                                <a href="{{ route('mongolia-freight.tianjin') }}" style="padding-left: 20px; font-size: 0.82rem; opacity: 0.85;"><i class="fas fa-train" style="margin-right: 5px;"></i> Tianjin Rail Corridor</a>
                                <a href="{{ route('mongolia-freight.border') }}" style="padding-left: 20px; font-size: 0.82rem; opacity: 0.85;"><i class="fas fa-file-contract" style="margin-right: 5px;"></i> Border Clearance</a>
                                <a href="{{ route('mongolia-freight.dry-port') }}" style="padding-left: 20px; font-size: 0.82rem; opacity: 0.85;"><i class="fas fa-warehouse" style="margin-right: 5px;"></i> Dry Port Distribution</a>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Dropdown 3: Supply Chain Solutions -->
                <div class="s2f-dropdown">
                    <a href="{{ route('services') }}#solutions" class="s2f-dropbtn" style="display: inline-flex; align-items: center; gap: 5px;">
                        Supply Chain Solutions <i class="fas fa-chevron-down" style="font-size: 0.8rem; margin-left: 2px;"></i>
                    </a>
                    <div class="s2f-dropdown-content">
                        <a href="{{ route('customs-brokerage') }}" style="font-weight: 700; color: #008080;"><i class="fas fa-file-invoice-dollar me-1" style="color: #008080;"></i> Customs Clearance & Brokerage</a>
                        <a href="{{ route('import-services') }}" style="font-weight: 700; color: #e15f41;"><i class="fas fa-file-import me-1" style="color: #e15f41;"></i> Import Services</a>
                        <a href="{{ route('3pl') }}">Warehousing & 3PL</a>
                        <a href="{{ route('b2b') }}">B2B Enterprise Logistics</a>
                        <a href="{{ route('ecommerce') }}">E-commerce Shipping</a>
                        <a href="{{ route('ondc') }}">ONDC Fulfillment</a>
                        <a href="{{ route('personal-courier') }}">Personal Courier</a>
                    </div>
                </div>
                <a href="{{ route('public.network') }}">Port & Airport Directory</a>
                <a href="{{ route('about') }}">About Us</a>
                <a href="{{ route('track') }}">Track</a>
                <a href="{{ route('contact') }}">Contact Us</a>

                @auth
                    @if(Auth::user()->role === 'admin')
                        <a href="{{ route('admin.dashboard') }}" class="btn-nav-dashboard"><i class="fas fa-shield-alt"></i> Admin Panel</a>
                    @else
                        <a href="{{ route('customer.dashboard') }}" class="btn-nav-dashboard"><i class="fas fa-user-circle"></i> Customer Portal</a>
                    @endif
                @else
                    <a href="{{ route('login') }}" class="btn-nav-login"><i class="fas fa-user-lock"></i> Login</a>
                @endauth

                <a href="{{ route('public.quote') }}" class="btn-quote">Get a Quote</a>
            </div>
        </div>
    </nav>

    <!-- Main Content -->
    <main>
        @yield('content')
    </main>

    <!-- Premium Footer -->
    <footer id="contact" class="s2f-footer">
        <div class="s2f-footer-container">
            <!-- Newsletter / Top Section -->
            <div class="s2f-footer-newsletter">
                <div class="newsletter-text">
                    <h3>Stay Ahead in Global Logistics</h3>
                    <p>Subscribe to our newsletter for the latest supply chain insights and updates.</p>
                </div>
                <form class="newsletter-form">
                    <input type="email" placeholder="Enter your email address" required>
                    <button type="submit">Subscribe</button>
                </form>
            </div>

            <div class="s2f-footer-grid">
                <div class="s2f-footer-col s2f-footer-brand">
                    <img src="{{ asset('images/logo.jpg') }}" alt="Scan2Freight Logo" style="height: 60px; width: auto; margin-bottom: 15px; border-radius: 8px;">
                    <p>Delivering excellence in global logistics, intelligent supply chain management, and specialized freight forwarding. Do more with less.</p>
                    <div class="s2f-social-links">
                        <a href="#"><i class="fab fa-linkedin-in"></i></a>
                        <a href="#"><i class="fab fa-twitter"></i></a>
                        <a href="#"><i class="fab fa-facebook-f"></i></a>
                        <a href="#"><i class="fab fa-youtube"></i></a>
                    </div>
                </div>
                
                <div class="s2f-footer-col">
                    <h4>Company</h4>
                    <ul>
                        <li><a href="{{ route('about') }}">About Us</a></li>
                        <li><a href="{{ route('public.network') }}">Port & Airport Directory</a></li>
                        <li><a href="{{ route('about') }}#vision">Our Vision</a></li>
                        <li><a href="{{ route('about') }}#values">Core Values</a></li>
                        <li><a href="{{ route('login') }}"><i class="fas fa-user-lock me-1"></i> Customer Login</a></li>
                        <li><a href="{{ route('register') }}"><i class="fas fa-user-plus me-1"></i> Register Account</a></li>
                        <li><a href="{{ asset('downloads/TransportGlobal.apk') }}" download style="color: #10B981; font-weight: bold;"><i class="fab fa-android"></i> Download Mobile App</a></li>
                    </ul>
                </div>
                
                <div class="s2f-footer-col">
                    <h4>Services</h4>
                    <ul>
                        <li><a href="{{ route('air-freight') }}">Air Freight</a></li>
                        <li><a href="{{ route('sea-freight') }}">Sea Freight</a></li>
                        <li><a href="{{ route('international-shipping') }}">Road Distribution</a></li>
                        <li><a href="{{ route('customs-brokerage') }}">Customs Clearance</a></li>
                        <li><a href="{{ route('import-services') }}">Import Services</a></li>
                    </ul>
                </div>
                
                <div class="s2f-footer-col">
                    <h4>Contact Info</h4>
                    <ul class="s2f-contact-info">
                        <li><i class="fas fa-map-marker-alt"></i> <span>NEAR LOGISTIC PARK,<br>LUDHIANA</span></li>
                        <li><i class="fas fa-phone-alt"></i> <span>+91-8847229778</span></li>
                        <li><i class="fas fa-envelope"></i> <span>info@scan2freight.com<br>admin@scan2freight.com<br>sales@scan2freight.com</span></li>
                        <li style="margin-top: 10px; font-size: 0.85rem; font-style: italic;">(serving all over India through agency network)</li>
                    </ul>
                </div>
            </div>
            
            <div class="s2f-footer-bottom">
                <div class="s2f-footer-copy">
                    &copy; {{ date('Y') }} Scan2Freight. All rights reserved.
                </div>
                <div class="s2f-footer-legal">
                    <a href="{{ route('privacy') }}">Privacy Policy</a>
                    <a href="{{ route('terms') }}">Terms of Service</a>
                </div>
            </div>
        </div>
    </footer>

    <script>
        document.addEventListener('DOMContentLoaded', function() {
            document.querySelectorAll('.s2f-dropdown > .s2f-dropbtn').forEach(trigger => {
                trigger.addEventListener('click', function(e) {
                    if (window.innerWidth < 992) {
                        e.preventDefault();
                        const dropdown = this.closest('.s2f-dropdown');
                        const isActive = dropdown.classList.contains('active');
                        
                        // Close all active dropdowns
                        document.querySelectorAll('.s2f-dropdown').forEach(d => {
                            d.classList.remove('active');
                            const icon = d.querySelector('.s2f-dropbtn i');
                            if(icon) {
                                icon.classList.remove('fa-chevron-up');
                                icon.classList.add('fa-chevron-down');
                            }
                        });
                        
                        // Toggle this one
                        if (!isActive) {
                            dropdown.classList.add('active');
                            const icon = this.querySelector('i');
                            if(icon) {
                                icon.classList.remove('fa-chevron-down');
                                icon.classList.add('fa-chevron-up');
                            }
                        }
                    }
                });
            });
        });
    </script>
    @include('partials.pwa-scripts')
</body>
</html>


@extends('layouts.app')

<!-- 
  SEO TITLE TAG: Complete International Shipping & Logistics Services | Scan2Freight
  META DESCRIPTION: Complete international shipping, customs brokerage, and supply chain logistics services by Scan2Freight. Explore all 22 global shipping modes.
  SEO KEYWORDS: global shipping services, international freight forwarder Ludhiana, customs broker India, cold chain reefer, break bulk, hazmat transport
-->

@section('content')
<style>
    :root {
        --srv-primary: #008080;
        --srv-secondary: #004d4d;
        --srv-accent: #e15f41;
        --srv-text: #334155;
        --srv-light: #f8fafc;
        --srv-border: #e2e8f0;
        --srv-transition: all 0.3s cubic-bezier(0.4, 0, 0.2, 1);
    }
    
    .srv-root {
        font-family: 'Inter', sans-serif;
        color: var(--srv-text);
        background-color: #ffffff;
    }
    
    .srv-hero {
        position: relative;
        padding: 80px 20px;
        background: linear-gradient(rgba(0, 77, 77, 0.9), rgba(0, 128, 128, 0.95)), url('{{ asset("images/warehousing.webp") }}') center/cover;
        color: #ffffff;
        text-align: center;
        overflow: hidden;
    }
    .srv-hero-content {
        position: relative;
        z-index: 2;
        max-width: 800px;
        margin: 0 auto;
    }
    .srv-hero-badge {
        display: inline-block;
        padding: 5px 12px;
        background: rgba(225, 95, 65, 0.2);
        border: 1px solid rgba(225, 95, 65, 0.4);
        color: #e15f41;
        border-radius: 50px;
        font-family: 'Outfit', sans-serif;
        font-size: 0.8rem;
        font-weight: 700;
        text-transform: uppercase;
        letter-spacing: 1px;
        margin-bottom: 15px;
    }
    .srv-hero h1 {
        font-family: 'Outfit', sans-serif;
        font-size: 2.8rem;
        font-weight: 800;
        margin-bottom: 12px;
    }
    .srv-hero p {
        font-size: 1.05rem;
        color: #cbd5e1;
        line-height: 1.5;
        margin-bottom: 0;
    }

    /* Categories & Cards */
    .srv-section {
        padding: 40px 0;
        background: var(--srv-light);
    }
    .srv-container {
        max-width: 1200px;
        margin: 0 auto;
        padding: 0 20px;
    }
    .srv-category-title {
        font-family: 'Outfit', sans-serif;
        font-size: 1.75rem;
        font-weight: 800;
        color: var(--srv-secondary);
        margin-top: 0;
        margin-bottom: 25px;
        border-left: 5px solid var(--srv-accent);
        padding-left: 12px;
        line-height: 1.2;
    }
    .srv-grid {
        display: grid;
        grid-template-columns: repeat(auto-fill, minmax(360px, 1fr));
        gap: 25px;
        margin-bottom: 45px;
    }
    .srv-card {
        background: #ffffff;
        border: 1px solid var(--srv-border);
        border-radius: 12px;
        padding: 30px 25px;
        transition: var(--srv-transition);
        box-shadow: 0 4px 6px -1px rgba(0,0,0,0.02);
        text-decoration: none !important;
        display: flex;
        flex-direction: column;
        justify-content: space-between;
        color: inherit;
        position: relative;
        overflow: hidden;
    }
    .srv-card::after {
        content: '';
        position: absolute;
        bottom: 0;
        left: 0;
        width: 100%;
        height: 4px;
        background: var(--srv-accent);
        transform: scaleX(0);
        transform-origin: left;
        transition: var(--srv-transition);
    }
    .srv-card:hover {
        transform: translateY(-5px);
        box-shadow: 0 15px 30px -10px rgba(0, 128, 128, 0.08);
        border-color: var(--srv-accent);
    }
    .srv-card:hover::after {
        transform: scaleX(1);
    }
    .srv-card-top {
        text-align: center;
        margin-bottom: 15px;
    }
    .srv-icon {
        width: 60px;
        height: 60px;
        background: rgba(0, 128, 128, 0.05);
        color: var(--srv-primary);
        border-radius: 14px;
        display: flex;
        align-items: center;
        justify-content: center;
        font-size: 1.7rem;
        margin: 0 auto 15px;
        transition: var(--srv-transition);
    }
    .srv-card:hover .srv-icon {
        background: var(--srv-primary);
        color: #ffffff;
        transform: rotateY(180deg);
    }
    .srv-card h3 {
        font-family: 'Outfit', sans-serif;
        font-size: 1.25rem;
        font-weight: 800;
        color: var(--srv-secondary);
        margin-bottom: 10px;
    }
    .srv-card p {
        font-size: 0.9rem;
        line-height: 1.5;
        color: #475569;
        margin: 0;
    }
    .srv-card-links {
        margin-top: 15px;
        font-size: 0.8rem;
        color: var(--srv-primary);
        border-top: 1px solid #f1f2f6;
        padding-top: 12px;
        display: flex;
        justify-content: center;
        gap: 6px;
        font-weight: 700;
    }
    .srv-card-links span {
        transition: color 0.2s;
    }
    .srv-card:hover .srv-card-links span {
        color: var(--srv-accent);
    }

    /* Shipping Process */
    .process-sec {
        background: #ffffff;
        padding: 60px 0;
        text-align: center;
    }
    .process-title {
        font-family: 'Outfit', sans-serif;
        font-size: 2.2rem;
        font-weight: 800;
        color: var(--srv-secondary);
        margin-bottom: 12px;
    }
    .process-desc {
        font-size: 1rem;
        color: #64748b;
        max-width: 600px;
        margin: 0 auto 40px;
    }
    .process-grid {
        display: grid;
        grid-template-columns: repeat(auto-fit, minmax(220px, 1fr));
        gap: 25px;
    }
    .process-step {
        background: var(--srv-light);
        border: 1px solid var(--srv-border);
        border-radius: 12px;
        padding: 30px 20px;
        transition: var(--srv-transition);
    }
    .process-step:hover {
        transform: translateY(-3px);
        box-shadow: 0 10px 20px rgba(15, 23, 42, 0.04);
    }
    .step-num {
        width: 40px;
        height: 40px;
        background: var(--srv-accent);
        color: #ffffff;
        border-radius: 50%;
        display: flex;
        align-items: center;
        justify-content: center;
        font-family: 'Outfit', sans-serif;
        font-size: 1.15rem;
        font-weight: 800;
        margin: 0 auto 15px;
    }
    .process-step h4 {
        font-family: 'Outfit', sans-serif;
        font-size: 1.1rem;
        font-weight: 700;
        color: var(--srv-secondary);
        margin-bottom: 8px;
    }
    .process-step p {
        font-size: 0.9rem;
        line-height: 1.4;
        margin: 0;
    }

    @media (max-width: 991px) {
        .srv-hero h1 { font-size: 2.4rem; }
    }
    @media (max-width: 767px) {
        .srv-grid {
            grid-template-columns: 1fr 1fr !important;
            gap: 15px;
        }
    }
    @media (max-width: 576px) {
        .srv-hero { padding: 50px 15px 30px; }
        .srv-hero h1 { font-size: 1.8rem; }
        .srv-hero p { font-size: 0.9rem; }
        .srv-category-title { font-size: 1.4rem; margin-bottom: 20px; }
        .srv-section { padding: 30px 0; }
        .srv-grid { 
            grid-template-columns: 1fr !important; 
            gap: 15px; 
            margin-bottom: 30px;
        }
        .srv-card { padding: 20px; }
        .srv-icon { width: 50px; height: 50px; font-size: 1.4rem; margin-bottom: 12px; }
        .srv-card h3 { font-size: 1.1rem; margin-bottom: 6px; }
        .srv-card p { font-size: 0.8rem; line-height: 1.4; }
        
        .process-sec { padding: 40px 0; }
        .process-title { font-size: 1.5rem; }
        .process-desc { font-size: 0.85rem; margin-bottom: 20px; }
        .process-grid { grid-template-columns: 1fr; gap: 15px; }
        .process-step { padding: 20px 15px; }
        .step-num { width: 32px; height: 32px; font-size: 0.95rem; margin-bottom: 8px; }
        .process-step h4 { font-size: 0.95rem; }
        .process-step p { font-size: 0.78rem; }
    }
</style>

<main class="srv-root">
    <!-- Hero Banner -->
    <section class="srv-hero">
        <div class="srv-hero-content">
            <span class="srv-hero-badge">Global Logistics Directory</span>
            <h1>Our International Shipping Services</h1>
            <p>Explore all 22 cargo forwarding, customs clearing, trade compliance, and supply chain solutions.</p>
        </div>
    </section>

    <!-- Services Grid -->
    <section class="srv-section">
        <div class="srv-container">
            
            <!-- Category 1 -->
            <h2 class="srv-category-title" id="freight">Core Freight & Intermodal</h2>
            <div class="srv-grid">
                <a href="{{ route('sea-freight') }}" class="srv-card">
                    <div class="srv-card-top">
                        <div class="srv-icon"><i class="fas fa-ship"></i></div>
                        <h3>Sea Freight</h3>
                        <p>Weekly FCL and consolidated LCL cargo container routes connecting global manufacturing centers to major seaports.</p>
                    </div>
                    <div class="srv-card-links">
                        <span>FCL</span> &bull; <span>LCL Consol</span> &bull; <span>RoRo Breakbulk</span>
                    </div>
                </a>
                <a href="{{ route('air-freight') }}" class="srv-card">
                    <div class="srv-card-top">
                        <div class="srv-icon"><i class="fas fa-plane"></i></div>
                        <h3>Air Freight</h3>
                        <p>Time-sensitive commercial cargo flights, express custom clearing, and full heavy-cargo aircraft charters.</p>
                    </div>
                    <div class="srv-card-links">
                        <span>Express</span> &bull; <span>Air Charter</span> &bull; <span>Consolidation</span>
                    </div>
                </a>
                <a href="{{ route('road-transportation') }}" class="srv-card">
                    <div class="srv-card-top">
                        <div class="srv-icon"><i class="fas fa-truck"></i></div>
                        <h3>Road Transport</h3>
                        <p>Dedicated full truckload (FTL), groupage (LTL), and heavy-lift modular flatbed trailers across national highways.</p>
                    </div>
                    <div class="srv-card-links">
                        <span>FTL</span> &bull; <span>LTL Groupage</span> &bull; <span>ODC Lowboys</span>
                    </div>
                </a>
                <a href="{{ route('rail-freight') }}" class="srv-card">
                    <div class="srv-card-top">
                        <div class="srv-icon"><i class="fas fa-train"></i></div>
                        <h3>Rail Freight</h3>
                        <p>Cost-effective intermodal container wagons, raw bulk wagon rakes, and Dedicated Freight Corridor (DFC) rail routing.</p>
                    </div>
                    <div class="srv-card-links">
                        <span>Intermodal</span> &bull; <span>Bulk Wagon</span> &bull; <span>Reefer Cargo</span>
                    </div>
                </a>
                <a href="{{ route('multimodal-transport') }}" class="srv-card">
                    <div class="srv-card-top">
                        <div class="srv-icon"><i class="fas fa-random"></i></div>
                        <h3>Multimodal Transport</h3>
                        <p>Single-contract combined transit integrating sea, road, rail, and air segments under one FIATA bill of lading.</p>
                    </div>
                    <div class="srv-card-links">
                        <span>Sea-Air</span> &bull; <span>Rail-Road</span> &bull; <span>Sea-Rail Staging</span>
                    </div>
                </a>
                <a href="{{ route('cargo-consolidation') }}" class="srv-card">
                    <div class="srv-card-top">
                        <div class="srv-icon"><i class="fas fa-layer-group"></i></div>
                        <h3>Cargo Consolidation</h3>
                        <p>Weekly cargo consolidation at bonded sorting warehouses, bundling smaller packages into cost-effective shared containers.</p>
                    </div>
                    <div class="srv-card-links">
                        <span>Ocean LCL</span> &bull; <span>Air Consol</span> &bull; <span>Road LTL</span>
                    </div>
                </a>
            </div>

            <!-- Category 2 -->
            <h2 class="srv-category-title" id="specialized">Specialized & Project Cargo</h2>
            <div class="srv-grid">
                <a href="{{ route('perishable-goods') }}" class="srv-card">
                    <div class="srv-card-top">
                        <div class="srv-icon"><i class="fas fa-snowflake"></i></div>
                        <h3>Perishable Goods</h3>
                        <p>Temperature-controlled cold chain logistics with active reefer power checks for fresh foods and pharmaceuticals.</p>
                    </div>
                    <div class="srv-card-links">
                        <span>Chilled</span> &bull; <span>Frozen</span> &bull; <span>Pharma Compliance</span>
                    </div>
                </a>
                <a href="{{ route('break-bulk') }}" class="srv-card">
                    <div class="srv-card-top">
                        <div class="srv-icon"><i class="fas fa-cubes"></i></div>
                        <h3>Break Bulk Cargo</h3>
                        <p>Rigging, lifting, and transport of non-containerized raw metals, steel plate rolls, and bulk minerals.</p>
                    </div>
                    <div class="srv-card-links">
                        <span>Steel Plates</span> &bull; <span>Minerals</span> &bull; <span>Quay Rigging</span>
                    </div>
                </a>
                <a href="{{ route('oog-cargo') }}" class="srv-card">
                    <div class="srv-card-top">
                        <div class="srv-icon"><i class="fas fa-expand-arrows-alt"></i></div>
                        <h3>OOG Cargo</h3>
                        <p>Over-Dimensional Cargo (ODC) logistics utilizing modular hydraulic multi-axles and custom bridge clearance permits.</p>
                    </div>
                    <div class="srv-card-links">
                        <span>Oversized</span> &bull; <span>Hydraulic Axles</span> &bull; <span>Permits</span>
                    </div>
                </a>
                <a href="{{ route('hazmat-shipping') }}" class="srv-card">
                    <div class="srv-card-top">
                        <div class="srv-icon"><i class="fas fa-exclamation-triangle"></i></div>
                        <h3>Hazmat Shipping</h3>
                        <p>Certified IMDG and IATA DGR shipping solutions for hazardous chemicals and lithium battery cargoes.</p>
                    </div>
                    <div class="srv-card-links">
                        <span>Class 1-9</span> &bull; <span>UN Packaging</span> &bull; <span>MSDS Audit</span>
                    </div>
                </a>
                <a href="{{ route('project-cargo') }}" class="srv-card">
                    <div class="srv-card-top">
                        <div class="srv-icon"><i class="fas fa-cogs"></i></div>
                        <h3>Project Cargo & Charters</h3>
                        <p>Turn-key relocation of industrial plant machinery, heavy crane lifts, and full aircraft or vessel chartering.</p>
                    </div>
                    <div class="srv-card-links">
                        <span>Full Charters</span> &bull; <span>Heavy Lift</span> &bull; <span>Plant Relocation</span>
                    </div>
                </a>
            </div>

            <!-- Category 3 -->
            <h2 class="srv-category-title" id="compliance">Customs, Compliance & Insurance</h2>
            <div class="srv-grid">
                <a href="{{ route('customs-brokerage') }}" class="srv-card">
                    <div class="srv-card-top">
                        <div class="srv-icon"><i class="fas fa-file-invoice-dollar"></i></div>
                        <h3>Customs Brokerage</h3>
                        <p>Customs clearances, Bill of Entry filings, duty calculations, and cargo inspection support on ICEGATE.</p>
                    </div>
                    <div class="srv-card-links">
                        <span>ICEGATE</span> &bull; <span>Bill of Entry</span> &bull; <span>LEO Release</span>
                    </div>
                </a>
                <a href="{{ route('trade-compliance') }}" class="srv-card">
                    <div class="srv-card-top">
                        <div class="srv-icon"><i class="fas fa-clipboard-check"></i></div>
                        <h3>Trade Compliance</h3>
                        <p>Import-export licensing clearances, tariff classification consultations, and Certificate of Origin (CoO) certifications.</p>
                    </div>
                    <div class="srv-card-links">
                        <span>DGFT Licenses</span> &bull; <span>COO Origin</span> &bull; <span>Tariff Audit</span>
                    </div>
                </a>
                <a href="{{ route('import-services') }}" class="srv-card">
                    <div class="srv-card-top">
                        <div class="srv-icon"><i class="fas fa-file-import"></i></div>
                        <h3>Import Services</h3>
                        <p>End-to-end import forwarding: overseas pickup, sea/air freight, electronic Bill of Entry clearance, and pan-India delivery.</p>
                    </div>
                    <div class="srv-card-links">
                        <span>Origin Pickup</span> &bull; <span>Customs BoE</span> &bull; <span>Pan-India Drayage</span>
                    </div>
                </a>
                <a href="{{ route('marine-insurance') }}" class="srv-card">
                    <div class="srv-card-top">
                        <div class="srv-icon"><i class="fas fa-shield-alt"></i></div>
                        <h3>Marine Insurance</h3>
                        <p>Transit cargo insurance coverages protecting shipments against loss or damage under Institute Cargo Clauses A/B/C.</p>
                    </div>
                    <div class="srv-card-links">
                        <span>Clause A All-Risk</span> &bull; <span>Claims</span> &bull; <span>Transit Cover</span>
                    </div>
                </a>
            </div>

            <!-- Category 4 -->
            <h2 class="srv-category-title" id="solutions">Supply Chain & Regional Corridors</h2>
            <div class="srv-grid">
                <a href="{{ route('3pl') }}" class="srv-card">
                    <div class="srv-card-top">
                        <div class="srv-icon"><i class="fas fa-warehouse"></i></div>
                        <h3>Warehousing & 3PL</h3>
                        <p>Commercial warehousing, inventory sorting, packing, and optimized outbound distribution centers.</p>
                    </div>
                    <div class="srv-card-links">
                        <span>Bonded Depot</span> &bull; <span>Order Packing</span> &bull; <span>Cross-Dock</span>
                    </div>
                </a>
                <a href="{{ route('ecommerce') }}" class="srv-card">
                    <div class="srv-card-top">
                        <div class="srv-icon"><i class="fas fa-shopping-cart"></i></div>
                        <h3>E-commerce Shipping</h3>
                        <p>Scalable last-mile B2C package deliveries, API tracking integrations, and return logistics.</p>
                    </div>
                    <div class="srv-card-links">
                        <span>API Track</span> &bull; <span>B2C Fulfillment</span> &bull; <span>Returns</span>
                    </div>
                </a>
                <a href="{{ route('b2b') }}" class="srv-card">
                    <div class="srv-card-top">
                        <div class="srv-icon"><i class="fas fa-building"></i></div>
                        <h3>B2B Logistics</h3>
                        <p>Enterprise-grade distribution networks, factory supply lines, and contract logistics.</p>
                    </div>
                    <div class="srv-card-links">
                        <span>Factory Supply</span> &bull; <span>Distribution</span> &bull; <span>Contracts</span>
                    </div>
                </a>
                <a href="{{ route('personal-courier') }}" class="srv-card">
                    <div class="srv-card-top">
                        <div class="srv-icon"><i class="fas fa-box"></i></div>
                        <h3>Personal Courier</h3>
                        <p>Door-to-door courier services for shipping documents, personal packages, and excess baggage.</p>
                    </div>
                    <div class="srv-card-links">
                        <span>Documents</span> &bull; <span>Gifts</span> &bull; <span>Baggage</span>
                    </div>
                </a>
                <a href="{{ route('ondc') }}" class="srv-card">
                    <div class="srv-card-top">
                        <div class="srv-icon"><i class="fas fa-laptop-code"></i></div>
                        <h3>ONDC Fulfillment</h3>
                        <p>Direct API integration and package fulfillment solutions for merchant sellers on the ONDC network.</p>
                    </div>
                    <div class="srv-card-links">
                        <span>Seller Sync</span> &bull; <span>ONDC Ship</span> &bull; <span>Tracking</span>
                    </div>
                </a>
                <a href="{{ route('african-freight') }}" class="srv-card">
                    <div class="srv-card-top">
                        <div class="srv-icon"><i class="fas fa-globe-africa"></i></div>
                        <h3>African Landlocked Freight</h3>
                        <p>Specialized corridors connecting ports to landlocked African nations under customs transit bonds.</p>
                    </div>
                    <div class="srv-card-links">
                        <span>Mombasa</span> &bull; <span>Durban</span> &bull; <span>Transit Bonds</span>
                    </div>
                </a>
                <a href="{{ route('mongolia-freight') }}" class="srv-card">
                    <div class="srv-card-top">
                        <div class="srv-icon"><i class="fas fa-map"></i></div>
                        <h3>Mongolia Consignment</h3>
                        <p>Secure intermodal rail & highway transshipments from Tianjin gateway port to Ulaanbaatar.</p>
                    </div>
                    <div class="srv-card-links">
                        <span>Tianjin Port</span> &bull; <span>Rail Link</span> &bull; <span>Ulaanbaatar</span>
                    </div>
                </a>
            </div>

            <!-- Category 5 -->
            <h2 class="srv-category-title" id="container">Container Management</h2>
            <div class="srv-grid" style="margin-bottom: 0;">
                <a href="{{ route('container-services') }}" class="srv-card">
                    <div class="srv-card-top">
                        <div class="srv-icon"><i class="fas fa-toolbox"></i></div>
                        <h3>Container Services</h3>
                        <p>Depot storage, inspection, washing, structural repairs, and tracking of sea cargo container boxes.</p>
                    </div>
                    <div class="srv-card-links">
                        <span>Box Repairs</span> &bull; <span>Depot Storage</span> &bull; <span>Sweeping</span>
                    </div>
                </a>
                <a href="{{ route('container-leasing') }}" class="srv-card">
                    <div class="srv-card-top">
                        <div class="srv-icon"><i class="fas fa-hand-holding-usd"></i></div>
                        <h3>Container Leasing</h3>
                        <p>Flexible short-term and long-term lease terms for standard dry vans, open-tops, flat-racks, and reefers.</p>
                    </div>
                    <div class="srv-card-links">
                        <span>One-Way Lease</span> &bull; <span>Reefers</span> &bull; <span>Dry Vans</span>
                    </div>
                </a>
            </div>

        </div>
    </section>

    <!-- Shipping Process -->
    <section class="process-sec">
        <div class="srv-container">
            <h2 class="process-title">Our Shipping Process</h2>
            <p class="process-desc">A simple, transparent 4-step process to ensure your cargo gets safely from origin to destination.</p>
            
            <div class="process-grid">
                <div class="process-step">
                    <div class="step-num">1</div>
                    <h4>Request a Quote</h4>
                    <p>Fill out our quick online quote request form with your shipment dimensions and routing details.</p>
                </div>
                <div class="process-step">
                    <div class="step-num">2</div>
                    <h4>Pickup & Consolidation</h4>
                    <p>Our team dispatches support vehicles to collect your cargo and consolidate it at our closest hub.</p>
                </div>
                <div class="process-step">
                    <div class="step-num">3</div>
                    <h4>Transit & Customs</h4>
                    <p>Your cargo is shipped via selected routes while our customs brokers handle compliance clearance.</p>
                </div>
                <div class="process-step">
                    <div class="step-num">4</div>
                    <h4>Safe Delivery</h4>
                    <p>The final leg of transportation is executed right to the consignee's doorstep, fully logged.</p>
                </div>
            </div>
        </div>
    </section>
</main>
@endsection


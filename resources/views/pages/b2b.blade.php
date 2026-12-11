@extends('layouts.app')

<!-- 
  SEO TITLE TAG: B2B Enterprise Logistics & Fleet Solutions India | Scan2Freight
  META DESCRIPTION: Secure B2B enterprise logistics & dedicated contract trucking by Scan2Freight. Custom shipping SLAs, ERP API integrations, & bulk cargo. Get a quote!
  SEO KEYWORDS: B2B logistics India, enterprise trucking Ludhiana, contract carrier fleet, freight SLA contract, bulk cargo distribution
-->

@section('content')
<main class="minimal-service-page">
  <link rel="stylesheet" href="{{ asset('assets/css/intl-services.css') }}?v={{ file_exists(public_path('assets/css/intl-services.css')) ? filemtime(public_path('assets/css/intl-services.css')) : time() }}">

  <!-- JSON-LD Structured Data (Schemas) -->
  <script type="application/ld+json">
  {
    "@@context": "https://schema.org",
    "@@type": "Service",
    "serviceType": "B2B Enterprise Logistics",
    "provider": {
      "@@type": "LocalBusiness",
      "name": "Scan2Freight",
      "address": {
        "@@type": "PostalAddress",
        "addressLocality": "Ludhiana",
        "addressRegion": "Punjab",
        "addressCountry": "IN"
      }
    },
    "areaServed": "Worldwide",
    "description": "High-volume contract carriage, vendor cargo consolidation, ERP API integrations, and SLA compliance monitoring."
  }
  </script>

  <div class="container">
    <!-- Breadcrumb Section -->
    <div class="min-breadcrumb">
      <a href="{{ route('home') }}">Home</a> &nbsp;/&nbsp; 
      <a href="{{ route('services') }}">Services</a> &nbsp;/&nbsp; 
      <span style="color:#008080;">B2B Enterprise Logistics</span>
    </div>

    <!-- Hero Banner -->
    <div class="min-hero" style="--hero-bg: url('{{ asset('images/svc_b2b.webp') }}');">
      <span class="min-tag">Enterprise Solutions</span>
      <h1><b>B2B Enterprise</b> Logistics</h1>
      <p>High-volume freight, dedicated fleet routing, and custom contract logistics for commercial businesses.</p>
    </div>

    <!-- Two Column Layout -->
    <div class="sea-layout">
      
      <!-- Left Column: Sticky Sidebar -->
      <aside class="sea-sidebar">
        <h3>Supply Chain Guide</h3>
        <ul class="sea-sidebar-menu">
          <li class="sea-sidebar-item">
            <a href="{{ route('3pl') }}">
              <i class="fas fa-warehouse"></i> Warehousing & 3PL
            </a>
          </li>
          <li class="sea-sidebar-item active">
            <a href="{{ route('b2b') }}">
              <i class="fas fa-truck-loading"></i> B2B Enterprise Logistics
            </a>
          </li>
          <li class="sea-sidebar-item">
            <a href="{{ route('ecommerce') }}">
              <i class="fas fa-shopping-cart"></i> E-commerce Shipping
            </a>
          </li>
          <li class="sea-sidebar-item">
            <a href="{{ route('ondc') }}">
              <i class="fas fa-store"></i> ONDC Fulfillment
            </a>
          </li>
          <li class="sea-sidebar-item">
            <a href="{{ route('personal-courier') }}">
              <i class="fas fa-paper-plane"></i> Personal Courier
            </a>
          </li>
        </ul>

        <div class="sea-sidebar-cta">
          <h4>Enterprise Contract?</h4>
          <p>Request contract carriage rates, dedicated fleets, or ERP API integrations. Talk to our corporate managers.</p>
          <a href="{{ route('public.quote') }}" class="btn-sidebar-quote">Get a Quote</a>
        </div>
      </aside>

      <!-- Right Column: Content Area -->
      <div class="sea-content">
        
        <!-- Overview Card -->
        <div class="sea-content-card">
          <h2>Enterprise-Grade Cargo Logistics</h2>
          <p style="font-size: 0.95rem; line-height: 1.6; color: #475569; margin-bottom: 15px;">
            Commercial businesses require reliable freight services to keep manufacturing plants supplied and distribution networks stocked. We offer dedicated contract carriage and scalable freight services for corporate enterprises.
          </p>
          <p style="font-size: 0.95rem; line-height: 1.6; color: #475569; margin-bottom: 0;">
            We secure dedicated truck capacities, manage regulatory compliance, and guarantee on-time delivery across national shipping lanes.
          </p>
        </div>

        <!-- Contract Carriage & Fleet staging -->
        <div class="sea-content-card" style="border-left: 5px solid #008080;">
          <h2>Dedicated Contract Carriage & Vendor Consolidation</h2>
          <p style="font-size: 0.95rem; line-height: 1.6; color: #475569; margin-bottom: 15px;">
            We help companies optimize transport costs:
          </p>
          <ul style="padding-left: 20px; font-size: 0.9rem; line-height: 1.7; color: #475569; margin-bottom: 0;">
            <li><strong>Dedicated Fleet Capacity:</strong> Full truckload (FTL) and multi-axle trailer routing under long-term contract pricing.</li>
            <li><strong>Vendor Consolidation:</strong> Combining raw material shipments from multiple suppliers into full container loads (FCL) to reduce transportation costs.</li>
            <li><strong>SLA Monitoring:</strong> Geofenced cargo tracking and automated arrival alerts to maintain strict supply chain SLAs.</li>
          </ul>
        </div>

        <!-- Workflow -->
        <div class="sea-content-card">
          <h2>Enterprise Logistics Workflow</h2>
          <div class="process-steps" style="font-size: 0.9rem; line-height: 1.8; color: #475569;">
            <div class="step mb-3"><strong>1. Route Engineering:</strong> Analyzing your shipment lanes, container capacities, and frequency to optimize transit schedules.</div>
            <div class="step mb-3"><strong>2. Fleet Allocation:</strong> Dispatching dedicated drivers and trucks under pre-negotiated SLA rates.</div>
            <div class="step mb-3"><strong>3. Border & Road Compliance:</strong> Processing e-way bills and customs paperwork at transit checkpoints.</div>
            <div class="step"><strong>4. Distribution Delivery:</strong> Releasing container cargo directly to your manufacturing plants or distribution centers.</div>
          </div>
        </div>

        <!-- FAQs -->
        <div class="min-faq-sec mt-5">
          <h3 class="mb-3">B2B FAQ</h3>
          
          <div class="min-faq-item">
            <div class="min-faq-header d-flex justify-content-between align-items-center">
              <span>What is dedicated contract carriage?</span>
              <i class="fas fa-chevron-down faq-icon"></i>
            </div>
            <div class="min-faq-body mt-2">
              Dedicated contract carriage reserves a fixed fleet of trucks and drivers for your exclusive use, ensuring consistent capacity and pricing for your shipping routes.
            </div>
          </div>

          <div class="min-faq-item">
            <div class="min-faq-header d-flex justify-content-between align-items-center">
              <span>Do you provide cross-docking services?</span>
              <i class="fas fa-chevron-down faq-icon"></i>
            </div>
            <div class="min-faq-body mt-2">
              Yes, our logistics centers offer cross-docking to sort and transfer incoming vendor shipments directly to outbound distribution trucks with minimal storage time.
            </div>
          </div>
        </div>

        <!-- CTA Section -->
        <div style="background: linear-gradient(135deg, #004d4d, #008080); color: #ffffff; padding: 35px; border-radius: 12px; text-align: center; margin-top: 30px; box-shadow: 0 10px 20px rgba(0, 128, 128, 0.15);">
          <h3 style="font-family: 'Outfit', sans-serif; font-size: 1.8rem; font-weight: 800; margin-bottom: 10px; color: #ffffff;">Need High-Volume Freight Capacity?</h3>
          <p style="font-size: 1rem; color: rgba(255,255,255,0.9); max-width: 600px; margin: 0 auto 20px;">
            Partner with Scan2Freight for dedicated contract carriage and corporate logistics.
          </p>
          <a href="{{ route('public.quote') }}" class="btn-quote" style="display: inline-block; padding: 12px 35px; background: #e15f41; color: white; border-radius: 30px; text-decoration: none; font-weight: 700; transition: background 0.2s; box-shadow: 0 4px 10px rgba(225,95,65,0.4);">
            Request B2B Proposal
          </a>
        </div>

      </div>
    </div>
  </div>
</main>

<style>
  .sea-layout {
    display: grid;
    grid-template-columns: 280px 1fr;
    gap: 30px;
    margin-top: 30px;
    align-items: start;
  }
  .sea-sidebar {
    background: #ffffff;
    padding: 25px;
    border-radius: 12px;
    border: 1px solid #e2e8f0;
    position: sticky;
    top: 100px;
    box-shadow: 0 4px 12px rgba(0,0,0,0.03);
  }
  .sea-sidebar h3 {
    font-family: 'Outfit', sans-serif;
    font-size: 1.15rem;
    font-weight: 700;
    color: #004d4d;
    margin-top: 0;
    margin-bottom: 20px;
    border-bottom: 2px solid rgba(0, 128, 128, 0.08);
    padding-bottom: 10px;
  }
  .sea-sidebar-menu {
    list-style: none;
    padding: 0;
    margin: 0;
  }
  .sea-sidebar-item {
    margin-bottom: 10px;
  }
  .sea-sidebar-item a {
    display: flex;
    align-items: center;
    gap: 12px;
    padding: 12px 15px;
    border-radius: 8px;
    color: #475569;
    font-weight: 600;
    font-size: 0.95rem;
    transition: all 0.2s ease;
  }
  .sea-sidebar-item a i {
    font-size: 1.1rem;
    width: 20px;
    text-align: center;
  }
  .sea-sidebar-item.active a, .sea-sidebar-item a:hover {
    background: rgba(0, 128, 128, 0.08);
    color: #008080;
  }
  .sea-sidebar-cta {
    margin-top: 25px;
    padding: 20px;
    background: linear-gradient(135deg, #004d4d, #008080);
    border-radius: 10px;
    color: #ffffff;
    text-align: center;
  }
  .sea-sidebar-cta h4 {
    font-family: 'Outfit', sans-serif;
    font-size: 1rem;
    font-weight: 700;
    margin-top: 0;
    margin-bottom: 10px;
  }
  .sea-sidebar-cta p {
    font-size: 0.8rem;
    margin-bottom: 15px;
    line-height: 1.4;
    color: rgba(255,255,255,0.9);
  }
  .sea-sidebar-cta .btn-sidebar-quote {
    display: block;
    padding: 10px 15px;
    background: #e15f41;
    color: #ffffff;
    border-radius: 6px;
    font-weight: 700;
    font-size: 0.85rem;
    text-decoration: none;
    box-shadow: 0 4px 8px rgba(225,95,65,0.3);
  }

  .sea-content-card {
    background: #ffffff;
    padding: 30px;
    border-radius: 12px;
    border: 1px solid #e2e8f0;
    box-shadow: 0 4px 12px rgba(0,0,0,0.03);
    margin-bottom: 25px;
  }
  .sea-content-card h2 {
    font-family: 'Outfit', sans-serif;
    font-size: 1.35rem;
    font-weight: 800;
    color: #004d4d;
    margin-top: 0;
    margin-bottom: 20px;
  }

  @media (max-width: 1199px) {
    .sea-layout {
      grid-template-columns: 1fr;
    }
    .sea-sidebar {
      position: relative;
      top: 0;
    }
  }

  .min-faq-item.active .min-faq-body { display: block !important; }
  .min-faq-item.active .faq-icon { transform: rotate(180deg); }
</style>
<script>
  document.querySelectorAll('.min-faq-header').forEach(btn => {
    btn.addEventListener('click', function() {
      this.parentElement.classList.toggle('active');
    });
  });
</script>
@endsection


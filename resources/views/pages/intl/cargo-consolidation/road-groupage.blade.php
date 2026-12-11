@extends('layouts.app')

<!-- 
  SEO TITLE TAG: Road Groupage & LTL Cargo Consolidation India | Scan2Freight
  META DESCRIPTION: Shared container trucking road groupage services by Scan2Freight. Sorting terminals, transshipment loading, and LTL math. Get a quote!
  SEO KEYWORDS: road groupage India, LTL cargo consolidation, shared truck shipping Ludhiana, volumetric weight road CBM, cross docking hubs
-->

@section('content')
<main class="minimal-service-page">
  <link rel="stylesheet" href="{{ asset('assets/css/intl-services.css') }}?v={{ file_exists(public_path('assets/css/intl-services.css')) ? filemtime(public_path('assets/css/intl-services.css')) : time() }}">

  <!-- JSON-LD Structured Data (Schemas) -->
  <script type="application/ld+json">
  {
    "@@context": "https://schema.org",
    "@@type": "Service",
    "serviceType": "Road Groupage Consolidation",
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
    "areaServed": "India, Nepal, Bangladesh",
    "description": "LTL road groupage forwarding, consolidating multiple partial shipments into shared container trucks."
  }
  </script>

  <div class="container">
    <!-- Breadcrumb Section -->
    <div class="min-breadcrumb">
      <a href="{{ route('home') }}">Home</a> &nbsp;/&nbsp; 
      <a href="{{ route('services') }}">Services</a> &nbsp;/&nbsp; 
      <a href="{{ route('cargo-consolidation') }}">Consolidation</a> &nbsp;/&nbsp;
      <span style="color:#008080;">Road Groupage / LTL</span>
    </div>

    <!-- Hero Banner -->
    <div class="min-hero" style="--hero-bg: url('{{ asset('images/warehousing.webp') }}');">
      <span class="min-tag" style="background:#e15f41;">Road Consolidation</span>
      <h1><b>Road Groupage</b> / LTL</h1>
      <p>Consolidate your smaller road shipments into shared container trucks at our regional sorting hubs.</p>
    </div>

    <!-- Two Column Layout -->
    <div class="sea-layout">
      
      <!-- Left Column: Sticky Sidebar -->
      <aside class="sea-sidebar">
        <h3>Consolidation Modes</h3>
        <ul class="sea-sidebar-menu">
          <li class="sea-sidebar-item">
            <a href="{{ route('cargo-consolidation') }}">
              <i class="fas fa-info-circle"></i> Overview & Guide
            </a>
          </li>
          <li class="sea-sidebar-item">
            <a href="{{ route('cargo-consolidation.ocean-lcl') }}">
              <i class="fas fa-ship"></i> Ocean LCL Consol
            </a>
          </li>
          <li class="sea-sidebar-item">
            <a href="{{ route('cargo-consolidation.air-consol') }}">
              <i class="fas fa-plane"></i> Air Consolidation
            </a>
          </li>
          <li class="sea-sidebar-item active">
            <a href="{{ route('cargo-consolidation.road-groupage') }}">
              <i class="fas fa-truck-loading"></i> Road Groupage / LTL
            </a>
          </li>
        </ul>

        <div class="sea-sidebar-cta">
          <h4>Road Consol Rates?</h4>
          <p>Book space in our next weekly departures. Save on commercial trucking costs.</p>
          <a href="{{ route('public.quote') }}" class="btn-sidebar-quote">Get a Quote</a>
        </div>
      </aside>

      <!-- Right Column: Content Area -->
      <div class="sea-content">
        
        <!-- Overview Card -->
        <div class="sea-content-card">
          <h2>Regional Sorting & Road Groupage</h2>
          <p style="font-size: 0.95rem; line-height: 1.6; color: #475569; margin-bottom: 15px;">
            Road groupage (LTL consolidation) allows businesses to ship smaller palletized loads over domestic highways without paying for a full dedicated truck.
          </p>
          <p style="font-size: 0.95rem; line-height: 1.6; color: #475569; margin-bottom: 0;">
            We operate scheduled departures from Ludhiana, consolidating cargos at regional terminals before long-haul dispatch.
          </p>
        </div>

        <!-- Transshipment Hubs -->
        <div class="sea-content-card">
          <h2>Regional Hub Operations</h2>
          <p style="font-size: 0.95rem; line-height: 1.6; color: #475569; margin-bottom: 15px;">
            Consolidation cargo is managed at our regional transport terminals:
          </p>
          <ul style="padding-left: 20px; font-size: 0.9rem; line-height: 1.8; color: #475569; margin-bottom: 0;">
            <li><strong>Intake Terminals:</strong> Local pick-up shipments are collected, weighed, and labeled at origin depots.</li>
            <li><strong>Cross-Dock Consolidation:</strong> Packages are combined with cargo headed for the same destination zone and loaded into long-haul trucks.</li>
            <li><strong>Last-Mile Deconsolidation:</strong> Unloading at destination hubs for door-to-door distribution.</li>
          </ul>
        </div>

        <!-- FAQs -->
        <div class="min-faq-sec mt-5">
          <h3 class="mb-3">Road Groupage FAQ</h3>
          
          <div class="min-faq-item">
            <div class="min-faq-header d-flex justify-content-between align-items-center">
              <span>What is road groupage?</span>
              <i class="fas fa-chevron-down faq-icon"></i>
            </div>
            <div class="min-faq-body mt-2">
              Road groupage (or Less-than-Truckload consolidation) is the process of combining small commercial shipments from different shippers into a single truckload to optimize transport costs.
            </div>
          </div>

          <div class="min-faq-item">
            <div class="min-faq-header d-flex justify-content-between align-items-center">
              <span>What is the road conversion factor for volumetric weight?</span>
              <i class="fas fa-chevron-down faq-icon"></i>
            </div>
            <div class="min-faq-body mt-2">
              The standard road transport conversion factor is 1 CBM = 333 kilograms. Chargeable weight is billed as the greater of actual gross weight or volumetric weight.
            </div>
          </div>
        </div>

        <!-- CTA Section -->
        <div style="background: linear-gradient(135deg, #004d4d, #008080); color: #ffffff; padding: 35px; border-radius: 12px; text-align: center; margin-top: 30px; box-shadow: 0 10px 20px rgba(0, 128, 128, 0.15);">
          <h3 style="font-family: 'Outfit', sans-serif; font-size: 1.8rem; font-weight: 800; margin-bottom: 10px; color: #ffffff;">Need Road Groupage Booking?</h3>
          <p style="font-size: 1rem; color: rgba(255,255,255,0.9); max-width: 600px; margin: 0 auto 20px;">
            Book space in our scheduled weekly container truck departures and save on road freight.
          </p>
          <a href="{{ route('public.quote') }}" class="btn-quote" style="display: inline-block; padding: 12px 35px; background: #e15f41; color: white; border-radius: 30px; text-decoration: none; font-weight: 700; transition: background 0.2s; box-shadow: 0 4px 10px rgba(225,95,65,0.4);">
            Book Groupage Space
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


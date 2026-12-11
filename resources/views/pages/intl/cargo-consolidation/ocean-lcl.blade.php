@extends('layouts.app')

<!-- 
  SEO TITLE TAG: Ocean LCL Consolidation & CFS stuffing India | Scan2Freight
  META DESCRIPTION: Ocean LCL cargo consolidation by Scan2Freight. Detailed guide on Container Freight Station (CFS) stuffing, loading, and transit. Get a quote!
  SEO KEYWORDS: ocean LCL consolidation, CFS container stuffing Ludhiana, shared container shipping India, cargo packing CFS yard, export customs release
-->

@section('content')
<main class="minimal-service-page">
  <link rel="stylesheet" href="{{ asset('assets/css/intl-services.css') }}?v={{ file_exists(public_path('assets/css/intl-services.css')) ? filemtime(public_path('assets/css/intl-services.css')) : time() }}">

  <!-- JSON-LD Structured Data (Schemas) -->
  <script type="application/ld+json">
  {
    "@@context": "https://schema.org",
    "@@type": "Service",
    "serviceType": "Ocean LCL Consolidation",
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
    "description": "CFS stuffing and ocean Less-than-Container Load (LCL) consolidation forwarding."
  }
  </script>

  <div class="container">
    <!-- Breadcrumb Section -->
    <div class="min-breadcrumb">
      <a href="{{ route('home') }}">Home</a> &nbsp;/&nbsp; 
      <a href="{{ route('services') }}">Services</a> &nbsp;/&nbsp; 
      <a href="{{ route('cargo-consolidation') }}">Consolidation</a> &nbsp;/&nbsp;
      <span style="color:#008080;">Ocean LCL Consol</span>
    </div>

    <!-- Hero Banner -->
    <div class="min-hero" style="--hero-bg: url('{{ asset('images/warehousing.webp') }}');">
      <span class="min-tag" style="background:#e15f41;">Ocean Consolidation</span>
      <h1><b>Ocean LCL</b> Consolidation</h1>
      <p>Consolidate your smaller shipments into shared ocean containers at key Container Freight Stations (CFS).</p>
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
          <li class="sea-sidebar-item active">
            <a href="{{ route('cargo-consolidation.ocean-lcl') }}">
              <i class="fas fa-ship"></i> Ocean LCL Consol
            </a>
          </li>
          <li class="sea-sidebar-item">
            <a href="{{ route('cargo-consolidation.air-consol') }}">
              <i class="fas fa-plane"></i> Air Consolidation
            </a>
          </li>
          <li class="sea-sidebar-item">
            <a href="{{ route('cargo-consolidation.road-groupage') }}">
              <i class="fas fa-truck-loading"></i> Road Groupage / LTL
            </a>
          </li>
        </ul>

        <div class="sea-sidebar-cta">
          <h4>Ocean Consol Rates?</h4>
          <p>Book cubic volume slots in our next scheduled weekly departures. Save on ocean freight.</p>
          <a href="{{ route('public.quote') }}" class="btn-sidebar-quote">Get a Quote</a>
        </div>
      </aside>

      <!-- Right Column: Content Area -->
      <div class="sea-content">
        
        <!-- Overview Card -->
        <div class="sea-content-card">
          <h2>CFS Staging & Ocean Consolidation</h2>
          <p style="font-size: 0.95rem; line-height: 1.6; color: #475569; margin-bottom: 15px;">
            Ocean LCL (Less-than-Container Load) consolidation is the primary method for moving smaller cargo volumes across deep-sea lanes. Shippers only pay for the exact volume (CBM) their crates consume inside the container box.
          </p>
          <p style="font-size: 0.95rem; line-height: 1.6; color: #475569; margin-bottom: 0;">
            Scan2Freight coordinates receipt of LCL cargo at local CFS yards, manages wood pallet stuffing, applies security custom seals, and tracks transit schedules.
          </p>
        </div>

        <!-- CFS Yard Stuffing Procedures -->
        <div class="sea-content-card" style="border-left: 5px solid #008080;">
          <h2>Container Freight Station (CFS) Stuffing Procedures</h2>
          <p style="font-size: 0.95rem; line-height: 1.6; color: #475569; margin-bottom: 15px;">
            Consolidating cargo at the Container Freight Station (CFS) follows a structured sequence:
          </p>
          <ul style="padding-left: 20px; font-size: 0.9rem; line-height: 1.7; color: #475569; margin-bottom: 0;">
            <li><strong>Intake Survey:</strong> Packages are verified for weight, dimensions, and damage before gating into the CFS yard.</li>
            <li><strong>Customs Inspection:</strong> Customs officers verify cargo descriptions against the Shipping Bill and grant the Let Export Order (LEO).</li>
            <li><strong>Stuffing & Lashing:</strong> Heavy wooden crates are loaded at the bottom of the container, with lighter packages on top, secured with dunnage bags to prevent shifts.</li>
            <li><strong>FCL Sealing:</strong> The container door is locked with a high-security custom bolt seal before transport to the seaport.</li>
          </ul>
        </div>

        <!-- FAQs -->
        <div class="min-faq-sec mt-5">
          <h3 class="mb-3">Ocean LCL FAQ</h3>
          
          <div class="min-faq-item">
            <div class="min-faq-header d-flex justify-content-between align-items-center">
              <span>What is a Container Freight Station (CFS)?</span>
              <i class="fas fa-chevron-down faq-icon"></i>
            </div>
            <div class="min-faq-body mt-2">
              A CFS is a customs-licensed warehouse terminal where Less-than-Container Load (LCL) cargo is received, sorted, stuffed into containers for export, or unpacked for import distribution.
            </div>
          </div>

          <div class="min-faq-item">
            <div class="min-faq-header d-flex justify-content-between align-items-center">
              <span>How are LCL ocean shipping rates billed?</span>
              <i class="fas fa-chevron-down faq-icon"></i>
            </div>
            <div class="min-faq-body mt-2">
              Ocean LCL is billed based on the W/M (Weight or Measure) rule, where 1 Cubic Meter (CBM) is equivalent to 1,000 kilograms (1 ton). You are billed for whichever value is greater.
            </div>
          </div>
        </div>

        <!-- CTA Section -->
        <div style="background: linear-gradient(135deg, #004d4d, #008080); color: #ffffff; padding: 35px; border-radius: 12px; text-align: center; margin-top: 30px; box-shadow: 0 10px 20px rgba(0, 128, 128, 0.15);">
          <h3 style="font-family: 'Outfit', sans-serif; font-size: 1.8rem; font-weight: 800; margin-bottom: 10px; color: #ffffff;">Need an Ocean LCL Booking?</h3>
          <p style="font-size: 1rem; color: rgba(255,255,255,0.9); max-width: 600px; margin: 0 auto 20px;">
            Book CBM slots in our scheduled weekly ocean container departures.
          </p>
          <a href="{{ route('public.quote') }}" class="btn-quote" style="display: inline-block; padding: 12px 35px; background: #e15f41; color: white; border-radius: 30px; text-decoration: none; font-weight: 700; transition: background 0.2s; box-shadow: 0 4px 10px rgba(225,95,65,0.4);">
            Book LCL Volume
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


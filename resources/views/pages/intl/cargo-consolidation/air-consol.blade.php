@extends('layouts.app')

<!-- 
  SEO TITLE TAG: Air Cargo Consolidation & ULD Staging India | Scan2Freight
  META DESCRIPTION: High-efficiency Air Cargo consolidation by Scan2Freight. Detailed guide on airport terminal sorting, ULD loading, and airline transits. Get a quote!
  SEO KEYWORDS: air cargo consolidation, airport cargo sorting Ludhiana, ULD container air cargo, air freight weight volume math, House Air Waybill HAWB
-->

@section('content')
<main class="minimal-service-page">
  <link rel="stylesheet" href="{{ asset('assets/css/intl-services.css') }}?v={{ file_exists(public_path('assets/css/intl-services.css')) ? filemtime(public_path('assets/css/intl-services.css')) : time() }}">

  <!-- JSON-LD Structured Data (Schemas) -->
  <script type="application/ld+json">
  {
    "@@context": "https://schema.org",
    "@@type": "Service",
    "serviceType": "Air Cargo Consolidation",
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
    "description": "Air Cargo consolidation services bundling smaller air shipments into Unit Load Devices (ULDs)."
  }
  </script>

  <div class="container">
    <!-- Breadcrumb Section -->
    <div class="min-breadcrumb">
      <a href="{{ route('home') }}">Home</a> &nbsp;/&nbsp; 
      <a href="{{ route('services') }}">Services</a> &nbsp;/&nbsp; 
      <a href="{{ route('cargo-consolidation') }}">Consolidation</a> &nbsp;/&nbsp;
      <span style="color:#008080;">Air Consolidation</span>
    </div>

    <!-- Hero Banner -->
    <div class="min-hero" style="--hero-bg: url('{{ asset('images/warehousing.webp') }}');">
      <span class="min-tag" style="background:#e15f41;">Air Consolidation</span>
      <h1><b>Air Cargo</b> Consolidation</h1>
      <p>Bundle your smaller air shipments into shared airline Unit Load Devices (ULD) for cost-effective global transit.</p>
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
          <li class="sea-sidebar-item active">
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
          <h4>Air Consol Rates?</h4>
          <p>Book airline slots in our scheduled weekly consolidation flights. Save on air cargo fees.</p>
          <a href="{{ route('public.quote') }}" class="btn-sidebar-quote">Get a Quote</a>
        </div>
      </aside>

      <!-- Right Column: Content Area -->
      <div class="sea-content">
        
        <!-- Overview Card -->
        <div class="sea-content-card">
          <h2>Airport Terminal Staging & Air Consolidation</h2>
          <p style="font-size: 0.95rem; line-height: 1.6; color: #475569; margin-bottom: 15px;">
            Air cargo consolidation is the process of bundling multiple individual air shipments into a single, master shipment. This allows shippers to access bulk air rates from airlines, reducing air transport costs for smaller packages.
          </p>
          <p style="font-size: 0.95rem; line-height: 1.6; color: #475569; margin-bottom: 0;">
            We manage the consolidation process at major airport cargo terminals, checking package security (X-ray scanning), building ULD pallets, and issuing House Air Waybills (HAWB).
          </p>
        </div>

        <!-- Air Volumetric Conversion Math -->
        <div class="sea-content-card" style="border-left: 5px solid #008080;">
          <h2>How Air Freight Volumetric Weight is Calculated</h2>
          <p style="font-size: 0.95rem; line-height: 1.6; color: #475569; margin-bottom: 15px;">
            Air cargo is billed based on actual gross weight or volumetric weight, whichever is greater. The standard conversion factor set by IATA for air cargo is **1 CBM = 167 kg** (conversion factor of 6000):
          </p>
          <div style="background: #f8fafc; padding: 15px; border-radius: 8px; border: 1px solid #e2e8f0; font-family: monospace; font-size: 0.9rem; color: #004d4d; margin-bottom: 15px;">
            Volumetric Weight (kg) = Length (m) x Width (m) x Height (m) x 167
          </div>
          <p style="font-size: 0.85rem; color: #64748b; margin-bottom: 0;">
            <em>Example:</em> A package measuring 1.0m x 1.0m x 1.2m has a volume of 1.2 CBM. Its volumetric weight is 1.2 * 167 = 200.4 kg. If it actually weighs 80 kg, you are billed for 200.4 kg.
          </p>
        </div>

        <!-- FAQs -->
        <div class="min-faq-sec mt-5">
          <h3 class="mb-3">Air Consolidation FAQ</h3>
          
          <div class="min-faq-item">
            <div class="min-faq-header d-flex justify-content-between align-items-center">
              <span>What is a House Air Waybill (HAWB)?</span>
              <i class="fas fa-chevron-down faq-icon"></i>
            </div>
            <div class="min-faq-body mt-2">
              The HAWB is the receipt of carriage issued by a freight forwarder to an individual shipper for a consolidated shipment, detailing cargo descriptions and destinations.
            </div>
          </div>

          <div class="min-faq-item">
            <div class="min-faq-header d-flex justify-content-between align-items-center">
              <span>How are consolidated air cargo boxes secured?</span>
              <i class="fas fa-chevron-down faq-icon"></i>
            </div>
            <div class="min-faq-body mt-2">
              All packages must pass through mandatory airport security screenings, including high-capacity X-ray machines and explosive trace detection (ETD) before being loaded into ULD containers.
            </div>
          </div>

          <div class="min-faq-item">
            <div class="min-faq-header d-flex justify-content-between align-items-center">
              <span>What is a Master Air Waybill (MAWB)?</span>
              <i class="fas fa-chevron-down faq-icon"></i>
            </div>
            <div class="min-faq-body mt-2">
              The MAWB is the contract of carriage issued by the operating airline to the freight consolidator, covering the full Unit Load Device (ULD) cargo stack.
            </div>
          </div>
        </div>

        <!-- CTA Section -->
        <div style="background: linear-gradient(135deg, #004d4d, #008080); color: #ffffff; padding: 35px; border-radius: 12px; text-align: center; margin-top: 30px; box-shadow: 0 10px 20px rgba(0, 128, 128, 0.15);">
          <h3 style="font-family: 'Outfit', sans-serif; font-size: 1.8rem; font-weight: 800; margin-bottom: 10px; color: #ffffff;">Need an Air Consolidation Booking?</h3>
          <p style="font-size: 1rem; color: rgba(255,255,255,0.9); max-width: 600px; margin: 0 auto 20px;">
            Book slots in our weekly consolidated air cargo departures and reduce your shipping costs.
          </p>
          <a href="{{ route('public.quote') }}" class="btn-quote" style="display: inline-block; padding: 12px 35px; background: #e15f41; color: white; border-radius: 30px; text-decoration: none; font-weight: 700; transition: background 0.2s; box-shadow: 0 4px 10px rgba(225,95,65,0.4);">
            Book Air Consol Slot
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


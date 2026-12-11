@extends('layouts.app')

<!-- 
  SEO TITLE TAG: Heavy Haulage Drayage & Lowboys India | Scan2Freight
  META DESCRIPTION: Heavy road drayage & lowboy trailer transportation for OOG cargo by Scan2Freight. Details on multi-axles, pilot cars, & MoRTH rules. Get a quote!
  SEO KEYWORDS: heavy road haulage India, lowboy trailer transport Ludhiana, hydraulic multi axle modular trailer, MoRTH axle load limits, pilot safety car
-->

@section('content')
<main class="minimal-service-page">
  <link rel="stylesheet" href="{{ asset('assets/css/intl-services.css') }}?v={{ file_exists(public_path('assets/css/intl-services.css')) ? filemtime(public_path('assets/css/intl-services.css')) : time() }}">

  <!-- JSON-LD Structured Data (Schemas) -->
  <script type="application/ld+json">
  {
    "@@context": "https://schema.org",
    "@@type": "Service",
    "serviceType": "OOG Heavy Drayage",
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
    "description": "Road transport of oversized OOG cargo using lowboy trailers, hydraulic modular axles, and pilot safety car escorts."
  }
  </script>

  <div class="container">
    <!-- Breadcrumb Section -->
    <div class="min-breadcrumb">
      <a href="{{ route('home') }}">Home</a> &nbsp;/&nbsp; 
      <a href="{{ route('services') }}">Services</a> &nbsp;/&nbsp; 
      <a href="{{ route('oog-cargo') }}">OOG Cargo</a> &nbsp;/&nbsp;
      <span style="color:#008080;">Heavy Drayage</span>
    </div>

    <!-- Hero Banner -->
    <div class="min-hero" style="--hero-bg: url('{{ asset('images/sea_freight.webp') }}');">
      <span class="min-tag" style="background:#e15f41;">Road Haulage</span>
      <h1><b>Heavy Haulage</b> Drayage</h1>
      <p>Manage transport of oversized OOG cargo on national highways using lowbeds and multi-axle modular trailers.</p>
    </div>

    <!-- Two Column Layout -->
    <div class="sea-layout">
      
      <!-- Left Column: Sticky Sidebar -->
      <aside class="sea-sidebar">
        <h3>OOG Cargo Guide</h3>
        <ul class="sea-sidebar-menu">
          <li class="sea-sidebar-item">
            <a href="{{ route('oog-cargo') }}">
              <i class="fas fa-info-circle"></i> Overview & Guide
            </a>
          </li>
          <li class="sea-sidebar-item">
            <a href="{{ route('oog-cargo.containers') }}">
              <i class="fas fa-box"></i> Flat-Racks & Open-Tops
            </a>
          </li>
          <li class="sea-sidebar-item active">
            <a href="{{ route('oog-cargo.drayage') }}">
              <i class="fas fa-truck-moving"></i> Heavy Drayage
            </a>
          </li>
        </ul>

        <div class="sea-sidebar-cta">
          <h4>Drayage Booking?</h4>
          <p>Book hydraulic modular trailers or drop-deck lowboys. Consult our road haulage team.</p>
          <a href="{{ route('public.quote') }}" class="btn-sidebar-quote">Get a Quote</a>
        </div>
      </aside>

      <!-- Right Column: Content Area -->
      <div class="sea-content">
        
        <!-- Overview Card -->
        <div class="sea-content-card">
          <h2>Highway Drayage & Heavy Transport Equipment</h2>
          <p style="font-size: 0.95rem; line-height: 1.6; color: #475569; margin-bottom: 15px;">
            Oversized road haulage is the critical connection between shipper warehouses and ocean ports. Standard dry cargo trucks cannot carry loads that are too wide or exceed axle-weight limitations.
          </p>
          <p style="font-size: 0.95rem; line-height: 1.6; color: #475569; margin-bottom: 0;">
            We operate a fleet of specialized heavy transport trailers, including lowboys, semi-lowloaders, drop decks, and hydraulic multi-axle modular trailers, configured to distribute weight safely across highway lanes.
          </p>
        </div>

        <!-- MoRTH Axle weight limits -->
        <div class="sea-content-card" style="border-left: 5px solid #008080;">
          <h2>Axle Load Regulations (MoRTH India)</h2>
          <p style="font-size: 0.95rem; line-height: 1.6; color: #475569; margin-bottom: 15px;">
            Heavy haulage must comply with axle-weight limits defined by the Ministry of Road Transport and Highways (MoRTH) to protect road infrastructure:
          </p>
          <ul style="padding-left: 20px; font-size: 0.9rem; line-height: 1.7; color: #475569; margin-bottom: 0;">
            <li><strong>Single Axle (2 tyres):</strong> Maximum weight limit of 9 metric tons.</li>
            <li><strong>Single Axle (4 tyres):</strong> Maximum weight limit of 11.5 metric tons.</li>
            <li><strong>Tandem Axle (8 tyres):</strong> Maximum weight limit of 21 metric tons.</li>
            <li><strong>Hydraulic Modular Axles:</strong> Capable of carrying up to 18 metric tons per axle row, used to distribute extreme machinery weights.</li>
          </ul>
        </div>

        <!-- Safety pilot cars -->
        <div class="sea-content-card">
          <h2>Road Safety & Escort Vehicle Staging</h2>
          <p style="font-size: 0.95rem; line-height: 1.6; color: #475569; margin-bottom: 15px;">
            Ensuring safe transit on public roads requires specialized safety measures:
          </p>
          <ul style="padding-left: 20px; font-size: 0.9rem; line-height: 1.8; color: #475569; margin-bottom: 0;">
            <li><strong>Pilot Escort Cars:</strong> Vehicles equipped with yellow flashing warning beacons driving ahead of and behind the oversized trailer to warn traffic.</li>
            <li><strong>Night Transit Restrictions:</strong> Large OOG cargo moves are restricted to off-peak hours (typically 11:00 PM to 5:00 AM) inside municipal limits to prevent traffic gridlock.</li>
          </ul>
        </div>

        <!-- FAQs -->
        <div class="min-faq-sec mt-5">
          <h3 class="mb-3">Drayage FAQ</h3>
          
          <div class="min-faq-item">
            <div class="min-faq-header d-flex justify-content-between align-items-center">
              <span>What is a lowboy trailer and why is it used?</span>
              <i class="fas fa-chevron-down faq-icon"></i>
            </div>
            <div class="min-faq-body mt-2">
              A lowboy trailer is a semi-trailer with a low deck height, designed to carry exceptionally tall cargo (like cranes or transformers) while remaining within highway height clearance limits.
            </div>
          </div>

          <div class="min-faq-item">
            <div class="min-faq-header d-flex justify-content-between align-items-center">
              <span>What is a hydraulic modular trailer?</span>
              <i class="fas fa-chevron-down faq-icon"></i>
            </div>
            <div class="min-faq-body mt-2">
              A hydraulic modular trailer consists of connectable wheel units with hydraulic suspension systems that can be configured in length and width to distribute and carry extreme loads (exceeding 100 metric tons).
            </div>
          </div>
        </div>

        <!-- CTA Section -->
        <div style="background: linear-gradient(135deg, #004d4d, #008080); color: #ffffff; padding: 35px; border-radius: 12px; text-align: center; margin-top: 30px; box-shadow: 0 10px 20px rgba(0, 128, 128, 0.15);">
          <h3 style="font-family: 'Outfit', sans-serif; font-size: 1.8rem; font-weight: 800; margin-bottom: 10px; color: #ffffff;">Need Heavy Drayage Support?</h3>
          <p style="font-size: 1rem; color: rgba(255,255,255,0.9); max-width: 600px; margin: 0 auto 20px;">
            Book lowboy trailers or multi-axle modular configurations for your port drayage.
          </p>
          <a href="{{ route('public.quote') }}" class="btn-quote" style="display: inline-block; padding: 12px 35px; background: #e15f41; color: white; border-radius: 30px; text-decoration: none; font-weight: 700; transition: background 0.2s; box-shadow: 0 4px 10px rgba(225,95,65,0.4);">
            Request Drayage Rates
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


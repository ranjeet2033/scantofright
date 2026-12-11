@extends('layouts.app')

<!-- 
  SEO TITLE TAG: Reefer & Refrigerated Rail Cargo India | Scan2Freight
  META DESCRIPTION: Cold chain reefer rail freight logistics by Scan2Freight. Continuous power generator sets, temperature tracking & pre-cooling. Get a quote!
  SEO KEYWORDS: reefer rail freight India, cold chain rail cargo, refrigerated container wagon, rail gen-set power, pharmaceutical shipping rail
-->

@section('content')
<main class="minimal-service-page">
  <link rel="stylesheet" href="{{ asset('assets/css/intl-services.css') }}?v={{ file_exists(public_path('assets/css/intl-services.css')) ? filemtime(public_path('assets/css/intl-services.css')) : time() }}">

  <!-- JSON-LD Structured Data (Schemas) -->
  <script type="application/ld+json">
  {
    "@@context": "https://schema.org",
    "@@type": "Service",
    "serviceType": "Refrigerated Reefer Rail Logistics",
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
    "description": "Temperature-controlled rail shipping services utilizing intermodal reefer container boxes and diesel generator flatcars."
  }
  </script>

  <div class="container">
    <!-- Breadcrumb Section -->
    <div class="min-breadcrumb">
      <a href="{{ route('home') }}">Home</a> &nbsp;/&nbsp; 
      <a href="{{ route('services') }}">Services</a> &nbsp;/&nbsp; 
      <a href="{{ route('rail-freight') }}">Rail Freight</a> &nbsp;/&nbsp;
      <span style="color:#008080;">Reefer Rail Cargo</span>
    </div>

    <!-- Hero Banner -->
    <div class="min-hero" style="--hero-bg: url('{{ asset('images/ground_transport.webp') }}');">
      <span class="min-tag" style="background:#e15f41;">Cold Chain Logistics</span>
      <h1><b>Reefer</b> Rail Freight</h1>
      <p>Temperature-controlled intermodal rail shipping utilizing mobile diesel generators and continuous thermal tracking.</p>
    </div>

    <!-- Two Column Layout -->
    <div class="sea-layout">
      
      <!-- Left Column: Sticky Sidebar -->
      <aside class="sea-sidebar">
        <h3>Rail Freight</h3>
        <ul class="sea-sidebar-menu">
          <li class="sea-sidebar-item">
            <a href="{{ route('rail-freight') }}">
              <i class="fas fa-info-circle"></i> Overview & Guide
            </a>
          </li>
          <li class="sea-sidebar-item">
            <a href="{{ route('rail-freight.intermodal') }}">
              <i class="fas fa-train"></i> FCL Intermodal
            </a>
          </li>
          <li class="sea-sidebar-item">
            <a href="{{ route('rail-freight.bulk') }}">
              <i class="fas fa-dumpster"></i> Bulk & Wagon
            </a>
          </li>
          <li class="sea-sidebar-item active">
            <a href="{{ route('rail-freight.reefer') }}">
              <i class="fas fa-snowflake"></i> Reefer Rail Cargo
            </a>
          </li>
        </ul>

        <div class="sea-sidebar-cta">
          <h4>Reefer Rail Quote?</h4>
          <p>Book refrigerated containers with active Gen-Set flatcars. Consult our cold chain team.</p>
          <a href="{{ route('public.quote') }}" class="btn-sidebar-quote">Get a Quote</a>
        </div>
      </aside>

      <!-- Right Column: Content Area -->
      <div class="sea-content">
        
        <!-- Overview Card -->
        <div class="sea-content-card">
          <h2>Refrigerated (Reefer) Rail Intermodal Solutions</h2>
          <p style="font-size: 0.95rem; line-height: 1.6; color: #475569; margin-bottom: 15px;">
            Reefer rail transport is crucial for maintaining cold chain integrity over long distances. Fresh agricultural produce, frozen meat, dairy, pharmaceuticals, and sensitive chemicals require precise temperature-controlled environments from loading dock to port gates.
          </p>
          <p style="font-size: 0.95rem; line-height: 1.6; color: #475569; margin-bottom: 0;">
            Scan2Freight manages reefer cargo by loading temperature-controlled container boxes onto rail flatcars, utilizing active diesel generator units (Gen-Sets) to maintain power throughout the journey.
          </p>
        </div>

        <!-- Reefer Rail Power and Gen-Sets -->
        <div class="sea-content-card" style="border-left: 5px solid #008080;">
          <h2>How Reefer Containers Maintain Power on Trains</h2>
          <p style="font-size: 0.95rem; line-height: 1.6; color: #475569; margin-bottom: 15px;">
            Unlike cargo ships or port terminals, railway lines do not provide electrical hookups for containers. To maintain power during rail transit:
          </p>
          <ul style="padding-left: 20px; font-size: 0.9rem; line-height: 1.7; color: #475569; margin-bottom: 0;">
            <li><strong>Clip-On Generator Sets (Gen-Sets):</strong> Mobile diesel generator sets are attached directly to the container frame, supplying continuous 460V power to the refrigeration units.</li>
            <li><strong>Under-Slung Gen-Sets:</strong> Mounted on the rail wagon chassis below the container, providing an alternative power source.</li>
            <li><strong>Fuel Management:</strong> Our transit teams check diesel fuel levels at key railway hubs to prevent power interruptions during long-distance routes.</li>
          </ul>
        </div>

        <!-- Cold Chain Monitoring and Sensors -->
        <div class="sea-content-card">
          <h2>Continuous Temperature & Humidity Tracking</h2>
          <p style="font-size: 0.95rem; line-height: 1.6; color: #475569; margin-bottom: 15px;">
            To ensure cargo quality, reefer shipments are equipped with real-time sensor telematics:
          </p>
          <ul style="padding-left: 20px; font-size: 0.9rem; line-height: 1.8; color: #475569; margin-bottom: 0;">
            <li><strong>Thermal Logging:</strong> Sensors record temperatures at regular intervals, generating a temperature log for the receiver.</li>
            <li><strong>GPS Tracking:</strong> Sends real-time alerts if temperature levels deviate from target settings (+/- 0.5°C).</li>
            <li><strong>Humidity and Vent Controls:</strong> Adjusts fresh air ventilation and dehumidification systems to prevent condensation and spoilage.</li>
          </ul>
        </div>

        <!-- FAQs -->
        <div class="min-faq-sec mt-5">
          <h3 class="mb-3">Reefer Rail FAQ</h3>
          
          <div class="min-faq-item">
            <div class="min-faq-header d-flex justify-content-between align-items-center">
              <span>What is a Clip-On Gen-Set?</span>
              <i class="fas fa-chevron-down faq-icon"></i>
            </div>
            <div class="min-faq-body mt-2">
              A Clip-On Gen-Set is a portable diesel generator that attaches to the front of a reefer container, providing continuous power to run the refrigeration unit when external power is unavailable (such as during road or rail transport).
            </div>
          </div>

          <div class="min-faq-item">
            <div class="min-faq-header d-flex justify-content-between align-items-center">
              <span>Are pharmaceuticals shipped via rail freight?</span>
              <i class="fas fa-chevron-down faq-icon"></i>
            </div>
            <div class="min-faq-body mt-2">
              Yes. Temperature-sensitive pharmaceuticals and vaccine raw materials are shipped in qualified reefer containers on scheduled express block trains, utilizing real-time temperature tracking.
            </div>
          </div>

          <div class="min-faq-item">
            <div class="min-faq-header d-flex justify-content-between align-items-center">
              <span>What is the temperature range supported by reefer rail containers?</span>
              <i class="fas fa-chevron-down faq-icon"></i>
            </div>
            <div class="min-faq-body mt-2">
              Reefer units can maintain precise temperatures ranging from deep freeze (-30°C) to ambient heat (+25°C), depending on the requirements of the commodity.
            </div>
          </div>
        </div>

        <!-- CTA Section -->
        <div style="background: linear-gradient(135deg, #004d4d, #008080); color: #ffffff; padding: 35px; border-radius: 12px; text-align: center; margin-top: 30px; box-shadow: 0 10px 20px rgba(0, 128, 128, 0.15);">
          <h3 style="font-family: 'Outfit', sans-serif; font-size: 1.8rem; font-weight: 800; margin-bottom: 10px; color: #ffffff;">Need Reefer Container Rail Bookings?</h3>
          <p style="font-size: 1rem; color: rgba(255,255,255,0.9); max-width: 600px; margin: 0 auto 20px;">
            Secure refrigerated container slots and active Gen-Set services for cold chain shipments.
          </p>
          <a href="{{ route('public.quote') }}" class="btn-quote" style="display: inline-block; padding: 12px 35px; background: #e15f41; color: white; border-radius: 30px; text-decoration: none; font-weight: 700; transition: background 0.2s; box-shadow: 0 4px 10px rgba(225,95,65,0.4);">
            Request Reefer Rates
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


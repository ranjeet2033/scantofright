@extends('layouts.app')

<!-- 
  SEO TITLE TAG: Multimodal Transport & Intermodal Logistics India | Scan2Freight
  META DESCRIPTION: Global multimodal transport solutions by Scan2Freight. Single-contract sea-air, rail-road, and sea-rail shipping. Get a quote!
  SEO KEYWORDS: multimodal transport India, intermodal cargo forwarding Ludhiana, FIATA multimodal bill of lading, sea air logistics Mumbai, transit cargo customs bond
-->

@section('content')
<main class="minimal-service-page">
  <link rel="stylesheet" href="{{ asset('assets/css/intl-services.css') }}?v={{ file_exists(public_path('assets/css/intl-services.css')) ? filemtime(public_path('assets/css/intl-services.css')) : time() }}">

  <!-- JSON-LD Structured Data (Schemas) -->
  <script type="application/ld+json">
  {
    "@@context": "https://schema.org",
    "@@type": "Service",
    "serviceType": "Multimodal Transport Logistics",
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
    "description": "Seamless end-to-end multimodal logistics linking ocean, road, rail, and air networks under a single contract."
  }
  </script>

  <div class="container">
    <!-- Breadcrumb Section -->
    <div class="min-breadcrumb">
      <a href="{{ route('home') }}">Home</a> &nbsp;/&nbsp; 
      <a href="{{ route('services') }}">Services</a> &nbsp;/&nbsp; 
      <span style="color:#008080;">Multimodal Overview</span>
    </div>

    <!-- Hero Banner -->
    <div class="min-hero" style="--hero-bg: url('{{ asset('images/ground_transport.webp') }}');">
      <span class="min-tag">Integrated Logistics</span>
      <h1><b>Multimodal</b> Transport</h1>
      <p>End-to-end global transit linking sea, rail, road, and air networks under a single contract and tracking bill.</p>
    </div>

    <!-- Two Column Layout -->
    <div class="sea-layout">
      
      <!-- Left Column: Sticky Sidebar -->
      <aside class="sea-sidebar">
        <h3>Multimodal Services</h3>
        <ul class="sea-sidebar-menu">
          <li class="sea-sidebar-item active">
            <a href="{{ route('multimodal-transport') }}">
              <i class="fas fa-info-circle"></i> Overview & Guide
            </a>
          </li>
          <li class="sea-sidebar-item">
            <a href="{{ route('multimodal-transport.sea-air') }}">
              <i class="fas fa-plane-departure"></i> Sea-Air Services
            </a>
          </li>
          <li class="sea-sidebar-item">
            <a href="{{ route('multimodal-transport.rail-road') }}">
              <i class="fas fa-truck-moving"></i> Rail-Road Intermodal
            </a>
          </li>
          <li class="sea-sidebar-item">
            <a href="{{ route('multimodal-transport.sea-rail') }}">
              <i class="fas fa-train"></i> Sea-Rail Staging
            </a>
          </li>
        </ul>

        <div class="sea-sidebar-cta">
          <h4>Integrated Rates?</h4>
          <p>Request intermodal sea-air or rail-road pricing and route optimization designs.</p>
          <a href="{{ route('public.quote') }}" class="btn-sidebar-quote">Get a Quote</a>
        </div>
      </aside>

      <!-- Right Column: Content Area -->
      <div class="sea-content">
        
        <!-- Overview Card -->
        <div class="sea-content-card">
          <h2>Seamless Multimodal Transit Solutions</h2>
          <p style="font-size: 0.95rem; line-height: 1.6; color: #475569; margin-bottom: 15px;">
            Multimodal transport combines the strengths of different transport modes—air, ocean, rail, and road—into a single, integrated shipping solution. At Scan2Freight, we manage the entire intermodal chain under a single contract, coordinating customs at transshipment points to provide seamless door-to-door delivery.
          </p>
          <p style="font-size: 0.95rem; line-height: 1.6; color: #475569; margin-bottom: 0;">
            Whether you require high-speed **Sea-Air** connections to bypass port delays or **Rail-Road** corridors to move heavy industrial containers from Ludhiana to gateway docks, we optimize every segment to reduce costs and operational delays.
          </p>
        </div>

        <!-- FIATA Bill of Lading & Documentation -->
        <div class="sea-content-card">
          <h2>Single-Contract FIATA Multimodal Bill of Lading (FBL)</h2>
          <p style="font-size: 0.95rem; line-height: 1.6; color: #475569; margin-bottom: 15px;">
            We simplify complex intermodal transport documentation by acting as a Multimodal Transport Operator (MTO), issuing a single legally binding contract:
          </p>
          <ul style="padding-left: 20px; font-size: 0.9rem; line-height: 1.8; color: #475569; margin-bottom: 0;">
            <li><strong>Single Contract:</strong> The FIATA Multimodal Bill of Lading (FBL) covers all ocean, rail, air, and road transit segments.</li>
            <li><strong>Single Point of Contact:</strong> Shippers coordinate with our customer support team for all tracing, claims, and customs clearance updates.</li>
            <li><strong>Simplified Claims:</strong> We assume carrier liability for the entire journey, simplifying cargo damage claims.</li>
          </ul>
        </div>

        <!-- Custom Transit Bonds -->
        <div class="sea-content-card" style="border-left: 5px solid #008080;">
          <h2>International Transit Customs Bonds</h2>
          <p style="font-size: 0.95rem; line-height: 1.6; color: #475569; margin-bottom: 15px;">
            Intermodal cargo moving across borders or between seaports and dry terminals requires customs bonds:
          </p>
          <ul style="padding-left: 20px; font-size: 0.9rem; line-height: 1.7; color: #475569; margin-bottom: 0;">
            <li><strong>Sub-Manifest (SMTP) filings:</strong> Automated filing of sub-manifests to allow direct rail transfers from arrival ports to inland dry docks (ICD) without customs delays at seaport gates.</li>
            <li><strong>Transit Bonds (Carnet):</strong> Financial guarantees submitted to border customs authorities ensuring cargo is in-transit and will not be diverted locally.</li>
            <li><strong>GPS Tracking Seals:</strong> Electronic customs seals with GPS telematics are applied to containers to verify routes at land border gates.</li>
          </ul>
        </div>

        

        <!-- FAQs -->
        <div class="min-faq-sec mt-5">
          <h3 class="mb-3">Multimodal FAQ</h3>
          
          <div class="min-faq-item">
            <div class="min-faq-header d-flex justify-content-between align-items-center">
              <span>What is a Multimodal Transport Operator (MTO)?</span>
              <i class="fas fa-chevron-down faq-icon"></i>
            </div>
            <div class="min-faq-body mt-2">
              An MTO is a licensed logistics provider that coordinates cargo shipping across multiple modes of transport under a single, unified contract (FBL) and assumes common carrier liability for the entire journey.
            </div>
          </div>

          <div class="min-faq-item">
            <div class="min-faq-header d-flex justify-content-between align-items-center">
              <span>What is the difference between Intermodal and Multimodal?</span>
              <i class="fas fa-chevron-down faq-icon"></i>
            </div>
            <div class="min-faq-body mt-2">
              Intermodal transport uses multiple transport contracts with different carriers for each segment of the journey. Multimodal transport uses a single contract (FBL) with a single provider managing the entire journey.
            </div>
          </div>
        </div>

        <!-- CTA Section -->
        <div style="background: linear-gradient(135deg, #004d4d, #008080); color: #ffffff; padding: 35px; border-radius: 12px; text-align: center; margin-top: 30px; box-shadow: 0 10px 20px rgba(0, 128, 128, 0.15);">
          <h3 style="font-family: 'Outfit', sans-serif; font-size: 1.8rem; font-weight: 800; margin-bottom: 10px; color: #ffffff;">Need an Optimized Route Plan?</h3>
          <p style="font-size: 1rem; color: rgba(255,255,255,0.9); max-width: 600px; margin: 0 auto 20px;">
            Consult with our intermodal logistics engineers to plan sea-air, rail-road, and seaport staging.
          </p>
          <a href="{{ route('public.quote') }}" class="btn-quote" style="display: inline-block; padding: 12px 35px; background: #e15f41; color: white; border-radius: 30px; text-decoration: none; font-weight: 700; transition: background 0.2s; box-shadow: 0 4px 10px rgba(225,95,65,0.4);">
            Speak to a Logistics Engineer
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


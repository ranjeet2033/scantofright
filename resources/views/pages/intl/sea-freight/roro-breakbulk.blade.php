@extends('layouts.app')

<!-- 
  SEO TITLE TAG: RoRo & Breakbulk Shipping | Project Cargo Logistics | Scan2Freight
  META DESCRIPTION: Professional RoRo & Breakbulk shipping by Scan2Freight. Details on heavy machinery transport, crane loading, and marine port staging.
  SEO KEYWORDS: breakbulk ocean cargo India, RoRo vehicle shipping, heavy project cargo logistics, industrial crane rigging, out-of-gauge shipping
-->

@section('content')
<main class="minimal-service-page">
  <link rel="stylesheet" href="{{ asset('assets/css/intl-services.css') }}?v={{ file_exists(public_path('assets/css/intl-services.css')) ? filemtime(public_path('assets/css/intl-services.css')) : time() }}">

  <!-- JSON-LD Structured Data (Schemas) -->
  <script type="application/ld+json">
  {
    "@@context": "https://schema.org",
    "@@type": "Service",
    "serviceType": "RoRo and Breakbulk Project Logistics",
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
    "description": "Comprehensive project cargo guides detailing RoRo vehicle staging, breakbulk crane loading, and industrial cargo lashing profiles."
  }
  </script>

  <div class="container">
    <!-- Breadcrumb Section -->
    <div class="min-breadcrumb">
      <a href="{{ route('home') }}">Home</a> &nbsp;/&nbsp; 
      <a href="{{ route('services') }}">Services</a> &nbsp;/&nbsp; 
      <a href="{{ route('sea-freight') }}">Sea Freight</a> &nbsp;/&nbsp;
      <span style="color:#008080;">RoRo & Breakbulk</span>
    </div>

    <!-- Hero Banner -->
    <div class="min-hero" style="--hero-bg: url('{{ asset('images/sea_freight.webp') }}');">
      <span class="min-tag" style="background:#e15f41;">Oversized Cargo</span>
      <h1><b>RoRo & Breakbulk</b></h1>
      <p>The complete guide to Roll-on/Roll-off vehicle shipping, industrial crane rigging, and heavy breakbulk project cargos.</p>
    </div>

    <!-- Two Column Layout -->
    <div class="sea-layout">
      
      <!-- Left Column: Sticky Sidebar -->
      <aside class="sea-sidebar">
        <h3>Sea Freight Services</h3>
        <ul class="sea-sidebar-menu">
          <li class="sea-sidebar-item">
            <a href="{{ route('sea-freight') }}">
              <i class="fas fa-info-circle"></i> Overview & Guide
            </a>
          </li>
          <li class="sea-sidebar-item">
            <a href="{{ route('sea-freight.fcl') }}">
              <i class="fas fa-ship"></i> FCL Ocean Freight
            </a>
          </li>
          <li class="sea-sidebar-item">
            <a href="{{ route('sea-freight.lcl') }}">
              <i class="fas fa-cubes"></i> LCL Consolidation
            </a>
          </li>
          <li class="sea-sidebar-item active">
            <a href="{{ route('sea-freight.roro-breakbulk') }}">
              <i class="fas fa-anchor"></i> RoRo & Breakbulk
            </a>
          </li>
        </ul>

        <div class="sea-sidebar-cta">
          <h4>Heavy Lift Inquiries?</h4>
          <p>Consult our maritime logistics engineers to plan crane loading and vessel charters.</p>
          <a href="{{ route('public.quote') }}" class="btn-sidebar-quote">Contact Us</a>
        </div>
      </aside>

      <!-- Right Column: Content Area -->
      <div class="sea-content">
        
        <!-- Overview Card -->
        <div class="sea-content-card">
          <h2>Specialized Project Cargo & Heavy Roll-On Services</h2>
          <p style="font-size: 0.95rem; line-height: 1.6; color: #475569; margin-bottom: 20px;">
            Certain shipments—such as industrial turbine components, heavy generator rotors, structural steel assemblies, commercial buses, and heavy civil construction rollers—cannot physically fit into standard 20ft or 40ft containers. For these, we provide specialized **RoRo (Roll-on/Roll-off)** and **Breakbulk** logistics.
          </p>

          <img src="{{ asset('images/breakbulk_cargo.jpg') }}" alt="Scan2Freight RoRo & Breakbulk Heavy Cargo Shipping" style="width: 100%; height: auto; border-radius: 8px; margin-bottom: 20px; box-shadow: 0 5px 15px rgba(0,0,0,0.1);">

          <p style="font-size: 0.95rem; line-height: 1.6; color: #475569; margin-bottom: 0;">
            RoRo vessels use dedicated cargo ramps allowing wheeled vehicles and heavy trailers to roll directly on and off the ship. Breakbulk services handle separate, loose, heavy-lift crates loaded directly into ship cargo holds using high-capacity terminal or vessel-deck cranes.
          </p>
        </div>

        <!-- RoRo Vehicle Categories -->
        <div class="sea-content-card">
          <h2>Roll-on/Roll-off (RoRo) Cargo Categories</h2>
          <p style="font-size: 0.95rem; line-height: 1.6; color: #475569; margin-bottom: 15px;">
            RoRo shipping handles any self-propelled or towable wheeled unit securely parked inside the vessel decks:
          </p>
          <ul style="padding-left: 20px; font-size: 0.9rem; line-height: 1.8; color: #475569; margin-bottom: 0;">
            <li><strong>Commercial Vehicles:</strong> Utility trucks, municipal transport buses, and heavy-duty chassis.</li>
            <li><strong>Civil Construction Machinery:</strong> Heavy excavators, backhoes, motor graders, road rollers, and asphalt pavers.</li>
            <li><strong>Static Wheeled Units:</strong> Generators, transformers, and industrial boilers loaded on lowbed trailers and towed on-board.</li>
            <li><strong>Agricultural Units:</strong> Combine harvesters, seeders, and high-horsepower farming tractors.</li>
          </ul>
        </div>

        <!-- Breakbulk Crane & Rigging Guidelines -->
        <div class="sea-content-card">
          <h2>Breakbulk Crane Rigging & Marine Staging</h2>
          <p style="font-size: 0.95rem; line-height: 1.6; color: #475569; margin-bottom: 15px;">
            Breakbulk shipping requires precision crane engineering to lift multi-ton machinery safely:
          </p>
          <div style="background: #f8fafc; padding: 20px; border-radius: 10px; border: 1px solid #e2e8f0; font-size: 0.9rem; color: #475569;">
            <ul style="margin: 0; padding-left: 20px; line-height: 1.8;">
              <li><strong>Rigging Profile Analysis:</strong> Verification of exact center of gravity, certified lift points, and weight balances based on engineering blueprints.</li>
              <li><strong>Spreader Bar Allocation:</strong> Utilizing heavy steel spreader bars to distribute crane wire tensions evenly and prevent structural damage to machinery casings.</li>
              <li><strong>Seaworthy Lashing:</strong> Cargo is expertly secured to the ship deck using heavy-duty turnbuckles and steel wire tensioners to resist high-seas rolling.</li>
              <li><strong>Port Stevedoring Coordination:</strong> Certified port crews handle ship hatch movements, crane alignments, and under-deck cargo positioning.</li>
            </ul>
          </div>
        </div>

        <!-- Key Features of RoRo & Breakbulk -->
        <h2 style="font-family: 'Outfit', sans-serif; font-size: 1.4rem; font-weight: 800; color: #004d4d; margin-top: 30px; margin-bottom: 20px;">Why Choose RoRo & Breakbulk Shipping?</h2>
        <div class="min-features" style="margin-bottom: 30px;">
          <div class="min-feature">
            <div class="min-icon"><i class="fas fa-truck-pickup"></i></div>
            <h3>Roll-On/Roll-Off (RoRo)</h3>
            <p>Designed for complete wheeled units rolling directly onto secure under-deck ship slots.</p>
          </div>
          <div class="min-feature">
            <div class="min-icon"><i class="fas fa-cogs"></i></div>
            <h3>Oversized Breakbulk Packing</h3>
            <p>Direct loading of heavy structural crates and giant machinery onto customized vessel beds.</p>
          </div>
          <div class="min-feature">
            <div class="min-icon"><i class="fas fa-compress-arrows-alt"></i></div>
            <h3>Heavy Lift Crane Supervision</h3>
            <p>We coordinate heavy crane staging, dock clearances, and on-board lashing to ensure safe ocean transits.</p>
          </div>
        </div>

        <!-- FAQs -->
        <div class="min-faq-sec mt-5">
          <h3 class="mb-3">RoRo & Breakbulk FAQ</h3>
          
          <div class="min-faq-item">
            <div class="min-faq-header d-flex justify-content-between align-items-center">
              <span>Is cargo protected from sea weather on RoRo ships?</span>
              <i class="fas fa-chevron-down faq-icon"></i>
            </div>
            <div class="min-faq-body mt-2">
              Yes. The majority of modern RoRo vessels store vehicles and machinery inside fully enclosed, multi-tier decks protected from saltwater, wind, and rain during the ocean voyage.
            </div>
          </div>

          <div class="min-faq-item">
            <div class="min-faq-header d-flex justify-content-between align-items-center">
              <span>What documentation is required for breakbulk exports?</span>
              <i class="fas fa-chevron-down faq-icon"></i>
            </div>
            <div class="min-faq-body mt-2">
              In addition to standard commercial invoices and packing lists, breakbulk cargo requires engineering blueprints detailing lift points, center-of-gravity markers, and structural crane rigging plans.
            </div>
          </div>

          <div class="min-faq-item">
            <div class="min-faq-header d-flex justify-content-between align-items-center">
              <span>Can heavy static cargo be shipped on a RoRo vessel?</span>
              <i class="fas fa-chevron-down faq-icon"></i>
            </div>
            <div class="min-faq-body mt-2">
                Yes. Heavy machinery without wheels is typically placed onto specialized lowbed flat trailers and towed directly into the RoRo ship.
            </div>
          </div>
        </div>

        <!-- CTA Section -->
        <div style="background: linear-gradient(135deg, #004d4d, #008080); color: #ffffff; padding: 35px; border-radius: 12px; text-align: center; margin-top: 30px; box-shadow: 0 10px 20px rgba(0, 128, 128, 0.15);">
          <h3 style="font-family: 'Outfit', sans-serif; font-size: 1.8rem; font-weight: 800; margin-bottom: 10px; color: #ffffff;">Planning a Heavy Cargo Project?</h3>
          <p style="font-size: 1rem; color: rgba(255,255,255,0.9); max-width: 600px; margin: 0 auto 20px;">
            Consult with our heavy project cargo engineers to coordinate lowbed trailers, crane loading, and ship vessel requirements.
          </p>
          <a href="{{ route('public.quote') }}" class="btn-quote" style="display: inline-block; padding: 12px 35px; background: #e15f41; color: white; border-radius: 30px; text-decoration: none; font-weight: 700; transition: background 0.2s; box-shadow: 0 4px 10px rgba(225,95,65,0.4);">
            Speak to an Engineer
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

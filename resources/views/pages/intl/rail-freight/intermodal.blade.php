@extends('layouts.app')

<!-- 
  SEO TITLE TAG: FCL Intermodal Rail Container Shipping India | Scan2Freight
  META DESCRIPTION: Direct intermodal rail container shipping by Scan2Freight. Details on double-stack wagon specs, twist-locks, & dry ports. Get a quote!
  SEO KEYWORDS: intermodal rail shipping India, double stack container flatcar, BLC wagon specifications, rail container tracking, dry port rail staging
-->

@section('content')
<main class="minimal-service-page">
  <link rel="stylesheet" href="{{ asset('assets/css/intl-services.css') }}?v={{ file_exists(public_path('assets/css/intl-services.css')) ? filemtime(public_path('assets/css/intl-services.css')) : time() }}">

  <!-- JSON-LD Structured Data (Schemas) -->
  <script type="application/ld+json">
  {
    "@@context": "https://schema.org",
    "@@type": "Service",
    "serviceType": "Intermodal FCL Rail Shipping",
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
    "description": "FCL intermodal rail container logistics utilizing double-stack flatcars and terminal reach stackers."
  }
  </script>

  <div class="container">
    <!-- Breadcrumb Section -->
    <div class="min-breadcrumb">
      <a href="{{ route('home') }}">Home</a> &nbsp;/&nbsp; 
      <a href="{{ route('services') }}">Services</a> &nbsp;/&nbsp; 
      <a href="{{ route('rail-freight') }}">Rail Freight</a> &nbsp;/&nbsp;
      <span style="color:#008080;">FCL Intermodal</span>
    </div>

    <!-- Hero Banner -->
    <div class="min-hero" style="--hero-bg: url('{{ asset('images/ground_transport.webp') }}');">
      <span class="min-tag" style="background:#e15f41;">Double-Stack Intermodal</span>
      <h1><b>FCL</b> Intermodal Rail</h1>
      <p>Seamless door-to-port container transport using specialized double-stack container flatcars.</p>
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
          <li class="sea-sidebar-item active">
            <a href="{{ route('rail-freight.intermodal') }}">
              <i class="fas fa-train"></i> FCL Intermodal
            </a>
          </li>
          <li class="sea-sidebar-item">
            <a href="{{ route('rail-freight.bulk') }}">
              <i class="fas fa-dumpster"></i> Bulk & Wagon
            </a>
          </li>
          <li class="sea-sidebar-item">
            <a href="{{ route('rail-freight.reefer') }}">
              <i class="fas fa-snowflake"></i> Reefer Rail Cargo
            </a>
          </li>
        </ul>

        <div class="sea-sidebar-cta">
          <h4>Intermodal Rates?</h4>
          <p>Book FCL container space on DFC double-stack trains. Contact our dispatch desk.</p>
          <a href="{{ route('public.quote') }}" class="btn-sidebar-quote">Get a Quote</a>
        </div>
      </aside>

      <!-- Right Column: Content Area -->
      <div class="sea-content">
        
        <!-- Overview Card -->
        <div class="sea-content-card">
          <h2>Full Container Load (FCL) Rail Intermodal</h2>
          <p style="font-size: 0.95rem; line-height: 1.6; color: #475569; margin-bottom: 15px;">
            Intermodal rail shipping provides a reliable bridge between ocean shipping and inland dry ports. By loading standard 20ft and 40ft ocean containers directly onto train flatcars, cargo is moved from manufacturing hubs to port docks without the need for manual cargo repacking.
          </p>
          <p style="font-size: 0.95rem; line-height: 1.6; color: #475569; margin-bottom: 0;">
            This intermodal flow combines the flexibility of local trucking (for factory-to-ICD drayage) with the high volume, speed, and safety of dedicated long-haul rail corridors.
          </p>
        </div>

        <!-- Container Wagon Specifications -->
        <div class="sea-content-card">
          <h2>Container Flatcar Wagon Specifications</h2>
          <p style="font-size: 0.95rem; line-height: 1.6; color: #475569; margin-bottom: 20px;">
            We operate container shipments utilizing standard Indian Railways BLC (Bogie Low-Height Container) flatcars:
          </p>
          <div class="table-responsive" style="overflow-x: auto;">
            <table class="table" style="width: 100%; border-collapse: collapse; font-size: 0.9rem; text-align: left; margin-bottom: 0;">
              <thead>
                <tr style="background: #f1f2f6; border-bottom: 2px solid #e2e8f0; color: #004d4d; font-weight: 700;">
                  <th style="padding: 12px 15px;">Wagon Model</th>
                  <th style="padding: 12px 15px;">Platform Height (from Rail)</th>
                  <th style="padding: 12px 15px;">Max Capacity</th>
                  <th style="padding: 12px 15px;">Container Load Setup</th>
                </tr>
              </thead>
              <tbody>
                <tr style="border-bottom: 1px solid #e2e8f0;">
                  <td style="padding: 12px 15px; font-weight: 600;">BLCA (A-Car Flatcar)</td>
                  <td style="padding: 12px 15px;">1,009 mm</td>
                  <td style="padding: 12px 15px; font-weight: 600; color: #008080;">61 Tons</td>
                  <td style="padding: 12px 15px;">One 40ft container OR two 20ft containers</td>
                </tr>
                <tr style="border-bottom: 1px solid #e2e8f0;">
                  <td style="padding: 12px 15px; font-weight: 600;">BLCB (B-Car Flatcar)</td>
                  <td style="padding: 12px 15px;">1,009 mm</td>
                  <td style="padding: 12px 15px; font-weight: 600; color: #008080;">61 Tons</td>
                  <td style="padding: 12px 15px;">One 40ft container OR two 20ft containers</td>
                </tr>
              </tbody>
            </table>
          </div>
        </div>

        <!-- Safe Twist-Lock Mechanics -->
        <div class="sea-content-card">
          <h2>Twist-Lock Security & Terminal Gantry Handling</h2>
          <p style="font-size: 0.95rem; line-height: 1.6; color: #475569; margin-bottom: 15px;">
            Containers are secured and handled at rail terminals using specialized mechanics:
          </p>
          <ul style="padding-left: 20px; font-size: 0.9rem; line-height: 1.8; color: #475569; margin-bottom: 0;">
            <li><strong>Automatic Twist-Locks (ATL):</strong> Built-in steel locks on flatcar platforms engage container corner castings, locking them down automatically as the container is lowered.</li>
            <li><strong>Reach Stackers & RTGs:</strong> Rail terminals utilize heavy reach stacker cranes and Rubber-Tyred Gantry (RTG) cranes to load and unload containers from train platforms.</li>
          </ul>
        </div>

        <!-- FAQs -->
        <div class="min-faq-sec mt-5">
          <h3 class="mb-3">Intermodal Rail FAQ</h3>
          
          <div class="min-faq-item">
            <div class="min-faq-header d-flex justify-content-between align-items-center">
              <span>What is terminal container drayage?</span>
              <i class="fas fa-chevron-down faq-icon"></i>
            </div>
            <div class="min-faq-body mt-2">
              Drayage is the short-distance road trucking used to move container cargo from a manufacturer's factory gate to the local Dry Port rail yard (ICD), or from seaport rail docks to sea terminals.
            </div>
          </div>

          <div class="min-faq-item">
            <div class="min-faq-header d-flex justify-content-between align-items-center">
              <span>Are there size restrictions for intermodal rail containers?</span>
              <i class="fas fa-chevron-down faq-icon"></i>
            </div>
            <div class="min-faq-body mt-2">
              Standard 20ft and 40ft ISO dry containers, open tops, and high cubes are fully supported. Special out-of-gauge (OOG) container shipments require clearance approvals from railway engineers.
            </div>
          </div>

          <div class="min-faq-item">
            <div class="min-faq-header d-flex justify-content-between align-items-center">
              <span>What is a BLC railcar wagon?</span>
              <i class="fas fa-chevron-down faq-icon"></i>
            </div>
            <div class="min-faq-body mt-2">
              BLC stands for Bogie Low-Height Container flatcar. These are specialized low-bed railway wagons used by Indian Railways, designed to keep container heights low to satisfy track clearance limits.
            </div>
          </div>
        </div>

        <!-- CTA Section -->
        <div style="background: linear-gradient(135deg, #004d4d, #008080); color: #ffffff; padding: 35px; border-radius: 12px; text-align: center; margin-top: 30px; box-shadow: 0 10px 20px rgba(0, 128, 128, 0.15);">
          <h3 style="font-family: 'Outfit', sans-serif; font-size: 1.8rem; font-weight: 800; margin-bottom: 10px; color: #ffffff;">Need Intermodal Container Booking?</h3>
          <p style="font-size: 1rem; color: rgba(255,255,255,0.9); max-width: 600px; margin: 0 auto 20px;">
            Book dedicated intermodal container rail slots for high-speed transit to seaports.
          </p>
          <a href="{{ route('public.quote') }}" class="btn-quote" style="display: inline-block; padding: 12px 35px; background: #e15f41; color: white; border-radius: 30px; text-decoration: none; font-weight: 700; transition: background 0.2s; box-shadow: 0 4px 10px rgba(225,95,65,0.4);">
            Book Intermodal Slots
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


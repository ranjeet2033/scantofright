@extends('layouts.app')

<!-- 
  SEO TITLE TAG: Steel Coils, Plates & Metals Maritime Shipping | Scan2Freight
  META DESCRIPTION: Professional steel coil, plate, and wire rod maritime shipping by Scan2Freight. C-Hooks, coil cradles, & hold condensation controls. Get a quote!
  SEO KEYWORDS: steel coil shipping India, hot rolled coil logistics Ludhiana, C-hook coil lifter, under-deck steel cargo stowage, cargo sweat rust prevention
-->

@section('content')
<main class="minimal-service-page">
  <link rel="stylesheet" href="{{ asset('assets/css/intl-services.css') }}?v={{ file_exists(public_path('assets/css/intl-services.css')) ? filemtime(public_path('assets/css/intl-services.css')) : time() }}">

  <!-- JSON-LD Structured Data (Schemas) -->
  <script type="application/ld+json">
  {
    "@@context": "https://schema.org",
    "@@type": "Service",
    "serviceType": "Steel & Metals Logistics",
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
    "description": "Port rigging, C-hook lifts, and cargo hold condensation controls for structural steel beams, HR coils, and wire rods."
  }
  </script>

  <div class="container">
    <!-- Breadcrumb Section -->
    <div class="min-breadcrumb">
      <a href="{{ route('home') }}">Home</a> &nbsp;/&nbsp; 
      <a href="{{ route('services') }}">Services</a> &nbsp;/&nbsp; 
      <a href="{{ route('break-bulk') }}">Break Bulk</a> &nbsp;/&nbsp;
      <span style="color:#008080;">Steel & Metals</span>
    </div>

    <!-- Hero Banner -->
    <div class="min-hero" style="--hero-bg: url('{{ asset('images/sea_freight.webp') }}');">
      <span class="min-tag" style="background:#e15f41;">Steel Logistics</span>
      <h1><b>Steel & Metals</b> Cargo</h1>
      <p>Specialized port rigging and dry under-deck hold stowage for hot rolled coils, steel plates, and structural beams.</p>
    </div>

    <!-- Two Column Layout -->
    <div class="sea-layout">
      
      <!-- Left Column: Sticky Sidebar -->
      <aside class="sea-sidebar">
        <h3>Break Bulk Guide</h3>
        <ul class="sea-sidebar-menu">
          <li class="sea-sidebar-item">
            <a href="{{ route('break-bulk') }}">
              <i class="fas fa-info-circle"></i> Overview & Guide
            </a>
          </li>
          <li class="sea-sidebar-item active">
            <a href="{{ route('break-bulk.steel') }}">
              <i class="fas fa-boxes"></i> Steel & Metals
            </a>
          </li>
          <li class="sea-sidebar-item">
            <a href="{{ route('break-bulk.heavy-lift') }}">
              <i class="fas fa-cogs"></i> Heavy-Lift Machinery
            </a>
          </li>
          <li class="sea-sidebar-item">
            <a href="{{ route('break-bulk.timber') }}">
              <i class="fas fa-tree"></i> Forestry & Timber
            </a>
          </li>
        </ul>

        <div class="sea-sidebar-cta">
          <h4>Steel Loading?</h4>
          <p>Book heavy-forklift coil handlers or C-hook rigging berths. Consult our steel transit team.</p>
          <a href="{{ route('public.quote') }}" class="btn-sidebar-quote">Get a Quote</a>
        </div>
      </aside>

      <!-- Right Column: Content Area -->
      <div class="sea-content">
        
        <!-- Overview Card -->
        <div class="sea-content-card">
          <h2>Industrial Steel & Base Metals Transport</h2>
          <p style="font-size: 0.95rem; line-height: 1.6; color: #475569; margin-bottom: 15px;">
            Structural steel products, pipe bundles, and hot rolled steel coils are dense, heavy cargoes that require careful weight distribution. Improper stowage can exceed deck load limits, compromise vessel stability, or cause cargo shifting.
          </p>
          <p style="font-size: 0.95rem; line-height: 1.6; color: #475569; margin-bottom: 0;">
            At Scan2Freight, we operate specialized cargo holds and heavy lifting gear to ensure structural metals are handled without damage and stowed securely.
          </p>
        </div>

        <!-- C-Hooks & Coil Lifters -->
        <div class="sea-content-card" style="border-left: 5px solid #008080;">
          <h2>Rigging Equipment: C-Hooks & Coil Lifters</h2>
          <p style="font-size: 0.95rem; line-height: 1.6; color: #475569; margin-bottom: 15px;">
            Lifting heavy coils requires specialized equipment to prevent metal damage:
          </p>
          <ul style="padding-left: 20px; font-size: 0.9rem; line-height: 1.7; color: #475569; margin-bottom: 0;">
            <li><strong>C-Hooks:</strong> Balanced counter-weighted steel hooks that insert through the core of the coil, allowing rapid, secure lifts without damaging the outer steel wraps.</li>
            <li><strong>Timber Cradles & Wedges:</strong> Coils are placed in custom timber cradles and secured with hardwood wedges to prevent rolling in the hold during rough seas.</li>
          </ul>
        </div>

        <!-- Cargo Sweat Rust Prevention -->
        <div class="sea-content-card">
          <h2>Preventing Cargo Sweat & Rust</h2>
          <p style="font-size: 0.95rem; line-height: 1.6; color: #475569; margin-bottom: 15px;">
            Steel cargo is highly susceptible to rust caused by moisture condensation (sweat):
          </p>
          <ul style="padding-left: 20px; font-size: 0.9rem; line-height: 1.8; color: #475569; margin-bottom: 0;">
            <li><strong>Cargo Sweat:</strong> Occurs when a vessel loaded with cold steel voyages into warm, humid climates, causing air moisture to condense on the cold steel surfaces.</li>
            <li><strong>Dew Point Monitoring:</strong> Cargo holds are monitored, and ventilation is kept closed when the outside air dew point is higher than the cargo temperature.</li>
          </ul>
        </div>

        <!-- FAQs -->
        <div class="min-faq-sec mt-5">
          <h3 class="mb-3">Steel Shipping FAQ</h3>
          
          <div class="min-faq-item">
            <div class="min-faq-header d-flex justify-content-between align-items-center">
              <span>Why are steel coils stowed on timber cradles?</span>
              <i class="fas fa-chevron-down faq-icon"></i>
            </div>
            <div class="min-faq-body mt-2">
              Steel coils are extremely heavy and have a rounded shape. Placing them on timber cradles distributes the weight across the ship's frames and prevents them from rolling when the ship rolls in rough seas.
            </div>
          </div>

          <div class="min-faq-item">
            <div class="min-faq-header d-flex justify-content-between align-items-center">
              <span>What is a dew point and how does it affect steel cargo?</span>
              <i class="fas fa-chevron-down faq-icon"></i>
            </div>
            <div class="min-faq-body mt-2">
              Dew point is the temperature at which air moisture condenses into water droplets. If the dew point of the air in the hold is higher than the steel temperature, water will condense on the steel, causing rust. Proper ventilation management prevents this.
            </div>
          </div>
        </div>

        <!-- CTA Section -->
        <div style="background: linear-gradient(135deg, #004d4d, #008080); color: #ffffff; padding: 35px; border-radius: 12px; text-align: center; margin-top: 30px; box-shadow: 0 10px 20px rgba(0, 128, 128, 0.15);">
          <h3 style="font-family: 'Outfit', sans-serif; font-size: 1.8rem; font-weight: 800; margin-bottom: 10px; color: #ffffff;">Need Steel Shipping Capacity?</h3>
          <p style="font-size: 1rem; color: rgba(255,255,255,0.9); max-width: 600px; margin: 0 auto 20px;">
            Book C-hook rigging and humidity-controlled cargo hold space for your metal shipments.
          </p>
          <a href="{{ route('public.quote') }}" class="btn-quote" style="display: inline-block; padding: 12px 35px; background: #e15f41; color: white; border-radius: 30px; text-decoration: none; font-weight: 700; transition: background 0.2s; box-shadow: 0 4px 10px rgba(225,95,65,0.4);">
            Request Steel Rates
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


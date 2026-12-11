@extends('layouts.app')

<!-- 
  SEO TITLE TAG: Heavy Lift Industrial Cargo & Charters India | Scan2Freight
  META DESCRIPTION: Heavy-lift machinery, turbine, and industrial boiler transport logistics by Scan2Freight. Details on crane riggings, stoppers, & chartering. Get a quote!
  SEO KEYWORDS: heavy lift cargo shipping India, industrial generator logistics Ludhiana, turbine blade shipping, floating sheerleg crane port, welded deck stopper plates
-->

@section('content')
<main class="minimal-service-page">
  <link rel="stylesheet" href="{{ asset('assets/css/intl-services.css') }}?v={{ file_exists(public_path('assets/css/intl-services.css')) ? filemtime(public_path('assets/css/intl-services.css')) : time() }}">

  <!-- JSON-LD Structured Data (Schemas) -->
  <script type="application/ld+json">
  {
    "@@context": "https://schema.org",
    "@@type": "Service",
    "serviceType": "Heavy-Lift & Machinery Logistics",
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
    "description": "Port crane staging, dynamic load calculations, and deck-welding securing for heavy industrial machinery, boilers, and transformers."
  }
  </script>

  <div class="container">
    <!-- Breadcrumb Section -->
    <div class="min-breadcrumb">
      <a href="{{ route('home') }}">Home</a> &nbsp;/&nbsp; 
      <a href="{{ route('services') }}">Services</a> &nbsp;/&nbsp; 
      <a href="{{ route('break-bulk') }}">Break Bulk</a> &nbsp;/&nbsp;
      <span style="color:#008080;">Heavy-Lift Machinery</span>
    </div>

    <!-- Hero Banner -->
    <div class="min-hero" style="--hero-bg: url('{{ asset('images/sea_freight.webp') }}');">
      <span class="min-tag" style="background:#e15f41;">Heavy Lift</span>
      <h1><b>Heavy-Lift</b> Machinery</h1>
      <p>Port-side crane staging, dynamic force rigging plans, and welded deck-securement configurations for oversized cargo.</p>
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
          <li class="sea-sidebar-item">
            <a href="{{ route('break-bulk.steel') }}">
              <i class="fas fa-boxes"></i> Steel & Metals
            </a>
          </li>
          <li class="sea-sidebar-item active">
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
          <h4>Heavy Lift Booking?</h4>
          <p>Secure MHC crane capacities or book floating sheerleg hooks. Talk with our heavy lift engineers.</p>
          <a href="{{ route('public.quote') }}" class="btn-sidebar-quote">Get a Quote</a>
        </div>
      </aside>

      <!-- Right Column: Content Area -->
      <div class="sea-content">
        
        <!-- Overview Card -->
        <div class="sea-content-card">
          <h2>Industrial Heavy-Lift Cargo & Plant Equipment</h2>
          <p style="font-size: 0.95rem; line-height: 1.6; color: #475569; margin-bottom: 15px;">
            Moving massive equipment like gas turbines, steam boilers, electrical transformers, and heavy-duty stamping presses requires highly engineered logistics. These components exceed standard highway and seaport lifting capacities.
          </p>
          <p style="font-size: 0.95rem; line-height: 1.6; color: #475569; margin-bottom: 0;">
            Scan2Freight handles all technical aspects, including centers of gravity audits, lifting plans, port crane synchronization, and custom vessel deck-welding configurations.
          </p>
        </div>

        <!-- Port Crane Staging & MHC -->
        <div class="sea-content-card" style="border-left: 5px solid #008080;">
          <h2>Port Crane Staging: MHC & Floating Sheerlegs</h2>
          <p style="font-size: 0.95rem; line-height: 1.6; color: #475569; margin-bottom: 15px;">
            Lifting heavy industrial components requires selecting the correct crane setup at the terminal:
          </p>
          <ul style="padding-left: 20px; font-size: 0.9rem; line-height: 1.7; color: #475569; margin-bottom: 0;">
            <li><strong>Mobile Harbor Cranes (MHC):</strong> High-capacity shore cranes capable of lifting loads up to 120 metric tons under single-hook configurations.</li>
            <li><strong>Floating Sheerlegs:</strong> Barges equipped with massive A-frame sheerleg cranes, towed alongside vessels to perform heavy lifts of up to 400+ metric tons.</li>
          </ul>
        </div>

        <!-- Deck Welding & Stopper Securing -->
        <div class="sea-content-card">
          <h2>Welded Stoppers & Cargo Securing</h2>
          <p style="font-size: 0.95rem; line-height: 1.6; color: #475569; margin-bottom: 15px;">
            Heavy machinery cannot be secured with standard lashing wires alone:
          </p>
          <ul style="padding-left: 20px; font-size: 0.9rem; line-height: 1.8; color: #475569; margin-bottom: 0;">
            <li><strong>Welded Stoppers:</strong> Heavy steel blocks or brackets are welded directly onto the vessel deck plates around the cargo footprint to prevent lateral shifting.</li>
            <li><strong>Turnbuckle and Chain Lashings:</strong> High-tensile steel chains are tightened with turnbuckles to secure cargo to deck lashing eyes.</li>
          </ul>
        </div>

        <!-- FAQs -->
        <div class="min-faq-sec mt-5">
          <h3 class="mb-3">Heavy Lift FAQ</h3>
          
          <div class="min-faq-item">
            <div class="min-faq-header d-flex justify-content-between align-items-center">
              <span>What is a floating sheerleg crane?</span>
              <i class="fas fa-chevron-down faq-icon"></i>
            </div>
            <div class="min-faq-body mt-2">
              A floating sheerleg crane is a crane mounted on a pontoon or barge, used for lifting extremely heavy loads that shore-based port cranes cannot handle.
            </div>
          </div>

          <div class="min-faq-item">
            <div class="min-faq-header d-flex justify-content-between align-items-center">
              <span>Why are stoppers welded to the ship's deck?</span>
              <i class="fas fa-chevron-down faq-icon"></i>
            </div>
            <div class="min-faq-body mt-2">
              Welded steel stoppers act as physical barriers that block lateral cargo movement during heavy ship rolling, preventing damage to the cargo and the vessel.
            </div>
          </div>
        </div>

        <!-- CTA Section -->
        <div style="background: linear-gradient(135deg, #004d4d, #008080); color: #ffffff; padding: 35px; border-radius: 12px; text-align: center; margin-top: 30px; box-shadow: 0 10px 20px rgba(0, 128, 128, 0.15);">
          <h3 style="font-family: 'Outfit', sans-serif; font-size: 1.8rem; font-weight: 800; margin-bottom: 10px; color: #ffffff;">Need Heavy-Lift Engineering?</h3>
          <p style="font-size: 1rem; color: rgba(255,255,255,0.9); max-width: 600px; margin: 0 auto 20px;">
            Consult our engineering division to prepare lifting plans and secure vessel crane bookings.
          </p>
          <a href="{{ route('public.quote') }}" class="btn-quote" style="display: inline-block; padding: 12px 35px; background: #e15f41; color: white; border-radius: 30px; text-decoration: none; font-weight: 700; transition: background 0.2s; box-shadow: 0 4px 10px rgba(225,95,65,0.4);">
            Speak to a Project Engineer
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


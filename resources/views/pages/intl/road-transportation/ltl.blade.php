@extends('layouts.app')

<!-- 
  SEO TITLE TAG: LTL Less-Than-Truckload Shipping & Cargo Logistics India | Scan2Freight
  META DESCRIPTION: Shared container truck LTL cargo logistics by Scan2Freight. Groupage operations, hub sorting, and cross-docking. Get a quote!
  SEO KEYWORDS: LTL road shipping India, shared truck cargo Ludhiana, LTL consolidation hubs India, LTL cargo transit, custom bond road
-->

@section('content')
<main class="minimal-service-page">
  <link rel="stylesheet" href="{{ asset('assets/css/intl-services.css') }}?v={{ file_exists(public_path('assets/css/intl-services.css')) ? filemtime(public_path('assets/css/intl-services.css')) : time() }}">

  <!-- JSON-LD Structured Data (Schemas) -->
  <script type="application/ld+json">
  {
    "@@context": "https://schema.org",
    "@@type": "Service",
    "serviceType": "LTL Less-than-Truckload Logistics Guide",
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
    "areaServed": "India, Nepal, Bangladesh, Bhutan",
    "description": "Weekly LTL road transport and shared container truck groupage guides explaining hub-and-spoke sorting and cross-docking hubs."
  }
  </script>

  <div class="container">
    <!-- Breadcrumb Section -->
    <div class="min-breadcrumb">
      <a href="{{ route('home') }}">Home</a> &nbsp;/&nbsp; 
      <a href="{{ route('services') }}">Services</a> &nbsp;/&nbsp; 
      <a href="{{ route('road-transportation') }}">Road Transport</a> &nbsp;/&nbsp;
      <span style="color:#008080;">LTL Less-Than-Truckload</span>
    </div>

    <!-- Hero Banner -->
    <div class="min-hero" style="--hero-bg: url('{{ asset('images/ground_transport.webp') }}');">
      <span class="min-tag" style="background:#e15f41;">Shared Cargo Space</span>
      <h1><b>LTL</b> Less-Than-Truckload</h1>
      <p>The complete guide to partial truckload shipping, groupage, and hub-and-spoke sorting operations.</p>
    </div>

    <!-- Two Column Layout -->
    <div class="sea-layout">
      
      <!-- Left Column: Sticky Sidebar -->
      <aside class="sea-sidebar">
        <h3>Road Transport</h3>
        <ul class="sea-sidebar-menu">
          <li class="sea-sidebar-item">
            <a href="{{ route('road-transportation') }}">
              <i class="fas fa-info-circle"></i> Overview & Guide
            </a>
          </li>
          <li class="sea-sidebar-item">
            <a href="{{ route('road-transportation.ftl') }}">
              <i class="fas fa-truck"></i> FTL Full Truckload
            </a>
          </li>
          <li class="sea-sidebar-item active">
            <a href="{{ route('road-transportation.ltl') }}">
              <i class="fas fa-truck-loading"></i> LTL Groupage
            </a>
          </li>
          <li class="sea-sidebar-item">
            <a href="{{ route('road-transportation.heavy-haulage') }}">
              <i class="fas fa-trailer"></i> ODC & Heavy Haulage
            </a>
          </li>
        </ul>

        <div class="sea-sidebar-cta">
          <h4>Get LTL Transport?</h4>
          <p>Book partial truckload spaces. Check schedules and organize road freight.</p>
          <a href="{{ route('public.quote') }}" class="btn-sidebar-quote">Contact Us</a>
        </div>
      </aside>

      <!-- Right Column: Content Area -->
      <div class="sea-content">
        
        <!-- Overview Card -->
        <div class="sea-content-card">
          <h2>Less-than-Truckload (LTL) Groupage & Road Consolidation</h2>
          <p style="font-size: 0.95rem; line-height: 1.6; color: #475569; margin-bottom: 15px;">
            LTL (Less-than-Truckload) shipping allows businesses to transport smaller commercial loads without the expense of hiring a full dedicated truck. By consolidating multiple shippers' pallets and packages into a single vehicle, road freight capacity is optimized.
          </p>
          <p style="font-size: 0.95rem; line-height: 1.6; color: #475569; margin-bottom: 0;">
            Operating through our hub-and-spoke warehouse network, Scan2Freight offers regular, scheduled LTL departures connecting any part of India to the ICDs as well as seaports, and border customs stations.
          </p>
        </div>

        <!-- LTL Hub Staging & Cross-Docking -->
        <div class="sea-content-card" style="border-left: 5px solid #008080;">
          <h2>Hub-and-Spoke Sorting & Cross-Docking Operations</h2>
          <p style="font-size: 0.95rem; line-height: 1.6; color: #475569; margin-bottom: 15px;">
            Road LTL cargo relies on optimized sorting operations at dedicated regional hubs:
          </p>
          <ul style="padding-left: 20px; font-size: 0.9rem; line-height: 1.8; color: #475569; margin-bottom: 0;">
            <li><strong>Intake Sorting:</strong> Packages are collected from origin shippers and sorted at local warehouses based on destination zones.</li>
            <li><strong>Cross-Docking:</strong> Cargo arriving from long-haul trucks is quickly transferred onto outbound local delivery vehicles with minimal storage time, reducing handling risks.</li>
            <li><strong>Barcode Scanning:</strong> Every box and pallet is scanned at each hub to provide real-time status updates.</li>
          </ul>
        </div>

        <!-- LTL Packaging & Protection Standards -->
        <div class="sea-content-card">
          <h2>Industrial Packaging Standards for LTL Cargo</h2>
          <p style="font-size: 0.95rem; line-height: 1.6; color: #475569; margin-bottom: 15px;">
            Because LTL shipments are handled at multiple sorting hubs, proper packaging is crucial to prevent transit damage:
          </p>
          <div style="display: grid; grid-template-columns: repeat(auto-fit, minmax(260px, 1fr)); gap: 15px;">
            <div style="background: #f8fafc; padding: 15px; border-radius: 8px; border-top: 3px solid #008080;">
              <strong style="color:#004d4d; font-size:0.95rem;">Heavy-Duty Plywood Crating</strong>
              <p style="font-size:0.8rem; color:#64748b; margin-top:5px; line-height:1.4;">Recommended for heavy machinery parts and industrial gearboxes to protect them from external impacts during forklift loading.</p>
            </div>
            <div style="background: #f8fafc; padding: 15px; border-radius: 8px; border-top: 3px solid #008080;">
              <strong style="color:#004d4d; font-size:0.95rem;">Corner Protectors & Wrapping</strong>
              <p style="font-size:0.8rem; color:#64748b; margin-top:5px; line-height:1.4;">Applying heavy-duty cardboard edge protectors and industrial stretch wrap prevents pallets from shifting and shields goods from dust.</p>
            </div>
          </div>
        </div>

        <!-- Key Features of LTL -->
        <h2 style="font-family: 'Outfit', sans-serif; font-size: 1.4rem; font-weight: 800; color: #004d4d; margin-top: 30px; margin-bottom: 20px;">Why Choose LTL Road Shipping?</h2>
        <div class="min-features" style="margin-bottom: 30px;">
          <div class="min-feature">
            <div class="min-icon"><i class="fas fa-wallet"></i></div>
            <h3>Optimized Shared Capacity</h3>
            <p>You utilize strictly the cubic volume or weight capacity your cargo crates require, avoiding the allocation of a full empty container.</p>
          </div>
          <div class="min-feature">
            <div class="min-icon"><i class="fas fa-sitemap"></i></div>
            <h3>Hub-and-Spoke Network</h3>
            <p>Our cargo is routed through structured consolidation terminals, ensuring reliable and secure transit schedules.</p>
          </div>
          <div class="min-feature">
            <div class="min-icon"><i class="fas fa-tag"></i></div>
            <h3>Structured Groupage</h3>
            <p>Clear, transparent weight-based or volume-based structuring with organized cross-docking transfers.</p>
          </div>
        </div>

        <!-- FAQs -->
        <div class="min-faq-sec mt-5">
          <h3 class="mb-3">LTL Cargo FAQ</h3>
          
          <div class="min-faq-item">
            <div class="min-faq-header d-flex justify-content-between align-items-center">
              <span>Is there a minimum volume limit for LTL shipments?</span>
              <i class="fas fa-chevron-down faq-icon"></i>
            </div>
            <div class="min-faq-body mt-2">
              Generally, LTL is best suited for shipments weighing between 100 kg and 5,000 kg. For cargos below 100 kg, express parcel courier routes are typically more suitable.
            </div>
          </div>

          <div class="min-faq-item">
            <div class="min-faq-header d-flex justify-content-between align-items-center">
              <span>What is a cross-docking process?</span>
              <i class="fas fa-chevron-down faq-icon"></i>
            </div>
            <div class="min-faq-body mt-2">
              Cross-docking is the process of unloading cargo from an incoming vehicle and directly loading it into outbound trucks with minimal storage. This ensures faster transitions between long-haul and local delivery.
            </div>
          </div>

          <div class="min-faq-item">
            <div class="min-faq-header d-flex justify-content-between align-items-center">
              <span>How does LTL consolidation optimize freight costs?</span>
              <i class="fas fa-chevron-down faq-icon"></i>
            </div>
            <div class="min-faq-body mt-2">
              By combining multiple smaller shipments heading along identical highway routes into one consolidated vehicle, shippers only pay for the specific pallet space and weight their goods occupy.
            </div>
          </div>
        </div>

        <!-- CTA Section -->
        <div style="background: linear-gradient(135deg, #004d4d, #008080); color: #ffffff; padding: 35px; border-radius: 12px; text-align: center; margin-top: 30px; box-shadow: 0 10px 20px rgba(0, 128, 128, 0.15);">
          <h3 style="font-family: 'Outfit', sans-serif; font-size: 1.8rem; font-weight: 800; margin-bottom: 10px; color: #ffffff;">Need Road Transport Consolidation?</h3>
          <p style="font-size: 1rem; color: rgba(255,255,255,0.9); max-width: 600px; margin: 0 auto 20px;">
            Book partial load spaces on our next scheduled LTL container truck departures.
          </p>
          <a href="{{ route('public.quote') }}" class="btn-quote" style="display: inline-block; padding: 12px 35px; background: #e15f41; color: white; border-radius: 30px; text-decoration: none; font-weight: 700; transition: background 0.2s; box-shadow: 0 4px 10px rgba(225,95,65,0.4);">
            Contact Us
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

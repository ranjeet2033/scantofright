@extends('layouts.app')

<!-- 
  SEO TITLE TAG: Air Cargo Consolidation India | LCL Air Freight Forwarding | Scan2Freight
  META DESCRIPTION: Cost-effective air cargo consolidation (LCL Air) services by Scan2Freight. Save shipping costs by pooling cargo into scheduled weekly ULD containers with bonded warehouse staging. Get a quote!
  SEO KEYWORDS: air cargo consolidation India, LCL air freight forwarder, shared aircraft container ULD, volumetric chargeable weight formula, groupage air shipments, HAWB MAWB air consol, scheduled air freight tariffs, CFS airport staging, customs bonded air warehouse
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
    "description": "Weekly air cargo groupage and consolidation services allowing exporters to share aircraft container space and pay only for utilized chargeable weight."
  }
  </script>

  <div class="container">
    <!-- Breadcrumb Section -->
    <div class="min-breadcrumb">
      <a href="{{ route('home') }}">Home</a> &nbsp;/&nbsp; 
      <a href="{{ route('services') }}">Services</a> &nbsp;/&nbsp; 
      <a href="{{ route('air-freight') }}">Air Freight</a> &nbsp;/&nbsp;
      <span style="color:#008080;">Air Consolidation</span>
    </div>

    <!-- Hero Banner -->
    <div class="min-hero" style="--hero-bg: url('{{ asset('images/svc_airmax.webp') }}');">
      <span class="min-tag" style="background:#e15f41;">LCL Air Groupage</span>
      <h1><b>Air Cargo</b> Consolidation</h1>
      <p>Combine compatible shipments into unified Unit Load Devices (ULD) to leverage wholesale airline bulk tariffs and reduce your shipping costs.</p>
    </div>

    <!-- Two Column Layout -->
    <div class="air-layout">
      
      <!-- Left Column: Sticky Sidebar -->
      <aside class="air-sidebar">
        <h3>Air Freight Services</h3>
        <ul class="air-sidebar-menu">
          <li class="air-sidebar-item">
            <a href="{{ route('air-freight') }}">
              <i class="fas fa-info-circle"></i> Overview
            </a>
          </li>
          <li class="air-sidebar-item">
            <a href="{{ route('air-freight.express') }}">
              <i class="fas fa-bolt"></i> Express Air Freight
            </a>
          </li>
          <li class="air-sidebar-item">
            <a href="{{ route('air-freight.charter') }}">
              <i class="fas fa-helicopter"></i> Air Charter
            </a>
          </li>
          <li class="air-sidebar-item active">
            <a href="{{ route('air-freight.consolidation') }}">
              <i class="fas fa-boxes"></i> Air Consolidation
            </a>
          </li>
        </ul>

        <div class="air-sidebar-cta">
          <h4>Consolidation Rates?</h4>
          <p>Secure space on scheduled consolidation flights.</p>
          <a href="{{ route('public.quote') }}" class="btn-sidebar-quote">Get a Quote</a>
        </div>
      </aside>

      <!-- Right Column: Content Area -->
      <div class="air-content">
        
        <!-- Overview Card -->
        <div class="air-content-card">
          <h2>Air Cargo Consolidation &amp; LCL Air Groupage</h2>
          <p style="font-size: 0.95rem; line-height: 1.6; color: #475569; margin-bottom: 15px;">
            For small to medium enterprises (SMEs) and frequent exporters, securing dedicated aircraft space for smaller shipments can be highly cost-prohibitive. Our <strong>Air Cargo Consolidation (LCL Air Freight)</strong> service solves this by grouping compatible shipments from multiple verified shippers into unified Unit Load Devices (ULDs).
          </p>
          <p style="font-size: 0.95rem; line-height: 1.6; color: #475569; margin-bottom: 0;">
            By leveraging bulk wholesale airline tariffs, you pay strictly for the chargeable weight your specific cargo occupies. We maintain pre-contracted, scheduled groupage flights from India to major global hubs across North America, Europe, the Middle East, and Asia-Pacific, ensuring consistent and predictable transit cycles for your supply chain.
          </p>
        </div>

        <!-- Key Features of Consolidation -->
        <h2 style="font-family: 'Outfit', sans-serif; font-size: 1.4rem; font-weight: 800; color: #004d4d; margin-top: 30px; margin-bottom: 20px;">Why Choose Consolidated Air Cargo?</h2>
        <div class="min-features" style="margin-bottom: 30px;">
          <div class="min-feature">
            <div class="min-icon"><i class="fas fa-percent"></i></div>
            <h3>Wholesale Airline Tariffs</h3>
            <p>Access heavily discounted bulk rates by sharing ULD space, significantly reducing overhead compared to back-to-back direct airway bills.</p>
          </div>
          <div class="min-feature">
            <div class="min-icon"><i class="fas fa-calendar-alt"></i></div>
            <h3>Fixed Departure Schedules</h3>
            <p>Weekly pre-booked flight allocations provide reliable and predictable departures, allowing for precise inventory and supply chain planning.</p>
          </div>
          <div class="min-feature">
            <div class="min-icon"><i class="fas fa-warehouse"></i></div>
            <h3>Secure Bonded Hubs</h3>
            <p>Freight is securely staged, measured, and palletized at our customs-bonded, temperature-monitored consolidation centers prior to airport transfer.</p>
          </div>
        </div>



        <!-- FAQs -->
        <div class="min-faq-sec mt-5">
          <h3 class="mb-3">Consolidation FAQs</h3>
          
          <div class="min-faq-item" style="background: #fff; border: 1px solid #e2e8f0; border-radius: 8px; margin-bottom: 10px; overflow: hidden;">
            <div class="min-faq-header d-flex justify-content-between align-items-center" style="padding: 15px 20px; cursor: pointer; background: #f8fafc; font-weight: 600; color: #004d4d;">
              <span>What happens if another exporter's cargo gets delayed?</span>
              <i class="fas fa-chevron-down faq-icon" style="transition: transform 0.3s;"></i>
            </div>
            <div class="min-faq-body" style="padding: 15px 20px; color: #475569; font-size: 0.95rem; line-height: 1.6; display: none; border-top: 1px solid #e2e8f0;">
              We operate on strict cargo cutoff times. If a partner shipper misses the cutoff or fails customs clearance, their cargo is rolled to the next schedule. The consolidated container departs exactly on time to protect the supply chain of all other shippers.
            </div>
          </div>

          <div class="min-faq-item" style="background: #fff; border: 1px solid #e2e8f0; border-radius: 8px; margin-bottom: 10px; overflow: hidden;">
            <div class="min-faq-header d-flex justify-content-between align-items-center" style="padding: 15px 20px; cursor: pointer; background: #f8fafc; font-weight: 600; color: #004d4d;">
              <span>Are there commodity restrictions for consolidation?</span>
              <i class="fas fa-chevron-down faq-icon" style="transition: transform 0.3s;"></i>
            </div>
            <div class="min-faq-body" style="padding: 15px 20px; color: #475569; font-size: 0.95rem; line-height: 1.6; display: none; border-top: 1px solid #e2e8f0;">
              Yes. Dangerous Goods (DG), hazardous materials, live animals, perishables, and extremely oversized cargo cannot be mixed into standard general cargo consolidations and require dedicated or specialized direct routing.
            </div>
          </div>

          <div class="min-faq-item" style="background: #fff; border: 1px solid #e2e8f0; border-radius: 8px; margin-bottom: 10px; overflow: hidden;">
            <div class="min-faq-header d-flex justify-content-between align-items-center" style="padding: 15px 20px; cursor: pointer; background: #f8fafc; font-weight: 600; color: #004d4d;">
              <span>How does air consolidation differ from direct air freight?</span>
              <i class="fas fa-chevron-down faq-icon" style="transition: transform 0.3s;"></i>
            </div>
            <div class="min-faq-body" style="padding: 15px 20px; color: #475569; font-size: 0.95rem; line-height: 1.6; display: none; border-top: 1px solid #e2e8f0;">
              Direct air freight books exclusive space on a single flight immediately, whereas consolidation groups multiple shipments into shared ULD containers at our bonded warehouse to offer substantial cost savings.
            </div>
          </div>

          <div class="min-faq-item" style="background: #fff; border: 1px solid #e2e8f0; border-radius: 8px; margin-bottom: 10px; overflow: hidden;">
            <div class="min-faq-header d-flex justify-content-between align-items-center" style="padding: 15px 20px; cursor: pointer; background: #f8fafc; font-weight: 600; color: #004d4d;">
              <span>How do I track my specific cargo inside a consolidated container?</span>
              <i class="fas fa-chevron-down faq-icon" style="transition: transform 0.3s;"></i>
            </div>
            <div class="min-faq-body" style="padding: 15px 20px; color: #475569; font-size: 0.95rem; line-height: 1.6; display: none; border-top: 1px solid #e2e8f0;">
              You will receive a House Airway Bill (HAWB) specific to your individual shipment. This allows you to track your cargo's milestones independently, even though it travels globally under our unified Master Airway Bill (MAWB).
            </div>
          </div>

        </div>

        <!-- CTA Section -->
        <div style="background: linear-gradient(135deg, #004d4d, #008080); color: #ffffff; padding: 35px; border-radius: 12px; text-align: center; margin-top: 30px; box-shadow: 0 10px 20px rgba(0, 128, 128, 0.15);">
          <h3 style="font-family: 'Outfit', sans-serif; font-size: 1.8rem; font-weight: 800; margin-bottom: 10px; color: #ffffff;">Save money with Consolidated Cargo</h3>
          <p style="font-size: 1rem; color: rgba(255,255,255,0.9); max-width: 600px; margin: 0 auto 20px;">
            Book space in our weekly containers to access wholesale shipping tariffs from India to worldwide destinations.
          </p>
          <a href="{{ route('public.quote') }}" class="btn-quote" style="display: inline-block; padding: 12px 35px; background: #e15f41; color: white; border-radius: 30px; text-decoration: none; font-weight: 700; transition: background 0.2s; box-shadow: 0 4px 10px rgba(225,95,65,0.4);">
            Get Consolidation Quote
          </a>
        </div>

      </div>
    </div>
  </div>
</main>

<style>
  .air-layout {
    display: grid;
    grid-template-columns: 280px 1fr;
    gap: 30px;
    margin-top: 30px;
    align-items: start;
  }
  .air-sidebar {
    background: #ffffff;
    padding: 25px;
    border-radius: 12px;
    border: 1px solid #e2e8f0;
    position: sticky;
    top: 100px;
    box-shadow: 0 4px 12px rgba(0,0,0,0.03);
  }
  .air-sidebar h3 {
    font-family: 'Outfit', sans-serif;
    font-size: 1.15rem;
    font-weight: 700;
    color: #004d4d;
    margin-top: 0;
    margin-bottom: 20px;
    border-bottom: 2px solid rgba(0, 128, 128, 0.08);
    padding-bottom: 10px;
  }
  .air-sidebar-menu {
    list-style: none;
    padding: 0;
    margin: 0;
  }
  .air-sidebar-item {
    margin-bottom: 10px;
  }
  .air-sidebar-item a {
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
  .air-sidebar-item a i {
    font-size: 1.1rem;
    width: 20px;
    text-align: center;
  }
  .air-sidebar-item.active a, .air-sidebar-item a:hover {
    background: rgba(0, 128, 128, 0.08);
    color: #008080;
  }
  .air-sidebar-cta {
    margin-top: 25px;
    padding: 20px;
    background: linear-gradient(135deg, #004d4d, #008080);
    border-radius: 10px;
    color: #ffffff;
    text-align: center;
  }
  .air-sidebar-cta h4 {
    font-family: 'Outfit', sans-serif;
    font-size: 1rem;
    font-weight: 700;
    margin-top: 0;
    margin-bottom: 10px;
  }
  .air-sidebar-cta p {
    font-size: 0.8rem;
    margin-bottom: 15px;
    line-height: 1.4;
    color: rgba(255,255,255,0.9);
  }
  .air-sidebar-cta .btn-sidebar-quote {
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

  .air-content-card {
    background: #ffffff;
    padding: 30px;
    border-radius: 12px;
    border: 1px solid #e2e8f0;
    box-shadow: 0 4px 12px rgba(0,0,0,0.03);
    margin-bottom: 25px;
  }
  .air-content-card h2 {
    font-family: 'Outfit', sans-serif;
    font-size: 1.35rem;
    font-weight: 800;
    color: #004d4d;
    margin-top: 0;
    margin-bottom: 20px;
  }

  @media (max-width: 991px) {
    .air-layout {
      grid-template-columns: 1fr;
    }
    .air-sidebar {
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

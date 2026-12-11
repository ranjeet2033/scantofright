@extends('layouts.app')

<!-- 
  SEO TITLE TAG: Express Air Freight Forwarder India | Priority Air Cargo Services | Scan2Freight
  META DESCRIPTION: Fast, secure express air freight forwarding by Scan2Freight. Next Flight Out (NFO), priority airline boarding, pre-arrival ICEGATE customs clearance, and global time-critical delivery. Get an instant quote!
  SEO KEYWORDS: express air freight India, priority air cargo, urgent air cargo Delhi airport, next flight out shipping India NFO, international express courier, time critical logistics, emergency spare parts shipping, commercial freight forwarding, door to door express air delivery
-->

@section('content')
<main class="minimal-service-page">
  <link rel="stylesheet" href="{{ asset('assets/css/intl-services.css') }}?v={{ file_exists(public_path('assets/css/intl-services.css')) ? filemtime(public_path('assets/css/intl-services.css')) : time() }}">

  <!-- JSON-LD Structured Data (Schemas) -->
  <script type="application/ld+json">
  {
    "@@context": "https://schema.org",
    "@@type": "Service",
    "serviceType": "Express Air Freight Forwarding",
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
    "description": "Expedited air cargo services with guaranteed priority airline routing, NFO options, and expedited door-to-door global delivery."
  }
  </script>

  <div class="container">
    <!-- Breadcrumb Section -->
    <div class="min-breadcrumb">
      <a href="{{ route('home') }}">Home</a> &nbsp;/&nbsp; 
      <a href="{{ route('services') }}">Services</a> &nbsp;/&nbsp; 
      <a href="{{ route('air-freight') }}">Air Freight</a> &nbsp;/&nbsp;
      <span style="color:#008080;">Express</span>
    </div>

    <!-- Hero Banner -->
    <div class="min-hero" style="--hero-bg: url('{{ asset('images/svc_airmax.webp') }}');">
      <span class="min-tag" style="background:#e15f41;">Priority Air Logistics</span>
      <h1><b>Express</b> Air Freight</h1>
      <p>Expedited routing and priority airline boarding for urgent, high-value, and time-critical international cargo.</p>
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
          <li class="air-sidebar-item active">
            <a href="{{ route('air-freight.express') }}">
              <i class="fas fa-bolt"></i> Express Air Freight
            </a>
          </li>
          <li class="air-sidebar-item">
            <a href="{{ route('air-freight.charter') }}">
              <i class="fas fa-helicopter"></i> Air Charter
            </a>
          </li>
          <li class="air-sidebar-item">
            <a href="{{ route('air-freight.consolidation') }}">
              <i class="fas fa-boxes"></i> Air Consolidation
            </a>
          </li>
        </ul>

        <div class="air-sidebar-cta">
          <h4>Urgent Shipment?</h4>
          <p>Contact our priority desk for immediate booking on the next flight out.</p>
          <a href="{{ route('public.quote') }}" class="btn-sidebar-quote">Get a Quote</a>
        </div>
      </aside>

      <!-- Right Column: Content Area -->
      <div class="air-content">
        
        <!-- Overview Card -->
        <div class="air-content-card">
          <h2>Express Air Cargo &amp; Priority Boarding</h2>
          <p style="font-size: 0.95rem; line-height: 1.6; color: #475569; margin-bottom: 15px;">
            When time is the ultimate constraint, our Express Air Freight service provides the immediate logistical supports to our clients according to their consignments either imports as well as exports.
          </p>
          <p style="font-size: 0.95rem; line-height: 1.6; color: #475569; margin-bottom: 0;">
            By securing immediate capacity with premium commercial carriers, we facilitate Next Flight Out (NFO) routing. This strictly bypasses standard cargo consolidation wait times, ensuring your time-critical shipment is loaded immediately and handled via expedited terminal channels at both origin and destination.
          </p>
        </div>

        <!-- Key Features of Express -->
        <h2 style="font-family: 'Outfit', sans-serif; font-size: 1.4rem; font-weight: 800; color: #004d4d; margin-top: 30px; margin-bottom: 20px;">Why Choose Express Air Cargo?</h2>
        <div class="min-features" style="margin-bottom: 30px;">
          <div class="min-feature">
            <div class="min-icon"><i class="fas fa-space-shuttle"></i></div>
            <h3>Next Flight Out (NFO)</h3>
            <p>Your cargo bypasses standard consolidation cycles and is aggressively booked onto the immediate next commercial departure to your destination.</p>
          </div>
          <div class="min-feature">
            <div class="min-icon"><i class="fas fa-file-invoice-dollar"></i></div>
            <h3>Pre-Arrival Customs</h3>
            <p>Commercial documentation is electronically submitted via EDI/ICEGATE while the aircraft is in transit, drastically reducing terminal dwell time.</p>
          </div>
          <div class="min-feature">
            <div class="min-icon"><i class="fas fa-shuttle-van"></i></div>
            <h3>Dedicated Courier Fleet</h3>
            <p>We utilize dedicated vehicles—rather than shared linehaul trucks—to rapidly extract cargo from the destination terminal for direct delivery.</p>
          </div>
        </div>


        <!-- FAQs -->
        <div class="min-faq-sec mt-5">
          <h3 class="mb-3">Express Air FAQs</h3>
          
          <div class="min-faq-item" style="background: #fff; border: 1px solid #e2e8f0; border-radius: 8px; margin-bottom: 10px; overflow: hidden;">
            <div class="min-faq-header d-flex justify-content-between align-items-center" style="padding: 15px 20px; cursor: pointer; background: #f8fafc; font-weight: 600; color: #004d4d;">
              <span>How fast is Next Flight Out (NFO) service?</span>
              <i class="fas fa-chevron-down faq-icon" style="transition: transform 0.3s;"></i>
            </div>
            <div class="min-faq-body" style="padding: 15px 20px; color: #475569; font-size: 0.95rem; line-height: 1.6; display: none; border-top: 1px solid #e2e8f0;">
              NFO guarantees that your shipment is prioritized for the absolute next available commercial departure, eliminating origin warehouse waiting times entirely.
            </div>
          </div>

          <div class="min-faq-item" style="background: #fff; border: 1px solid #e2e8f0; border-radius: 8px; margin-bottom: 10px; overflow: hidden;">
            <div class="min-faq-header d-flex justify-content-between align-items-center" style="padding: 15px 20px; cursor: pointer; background: #f8fafc; font-weight: 600; color: #004d4d;">
              <span>What types of cargo are suitable for Express Air?</span>
              <i class="fas fa-chevron-down faq-icon" style="transition: transform 0.3s;"></i>
            </div>
            <div class="min-faq-body" style="padding: 15px 20px; color: #475569; font-size: 0.95rem; line-height: 1.6; display: none; border-top: 1px solid #e2e8f0;">
              This premium service is strictly designed for high-value or highly time-critical shipments such as semiconductor microchips, critical commercial machinery parts, life-saving pharmaceuticals, and emergency manufacturing components.
            </div>
          </div>

          <div class="min-faq-item" style="background: #fff; border: 1px solid #e2e8f0; border-radius: 8px; margin-bottom: 10px; overflow: hidden;">
            <div class="min-faq-header d-flex justify-content-between align-items-center" style="padding: 15px 20px; cursor: pointer; background: #f8fafc; font-weight: 600; color: #004d4d;">
              <span>Is Express Air Freight guaranteed?</span>
              <i class="fas fa-chevron-down faq-icon" style="transition: transform 0.3s;"></i>
            </div>
            <div class="min-faq-body" style="padding: 15px 20px; color: #475569; font-size: 0.95rem; line-height: 1.6; display: none; border-top: 1px solid #e2e8f0;">
              While we secure the highest priority boarding codes with airlines, all aviation is subject to severe weather, air traffic control restrictions, or sudden commercial aircraft weight limitations. However, express cargo is the absolute last to be offloaded in any overbooking scenario.
            </div>
          </div>

          <div class="min-faq-item" style="background: #fff; border: 1px solid #e2e8f0; border-radius: 8px; margin-bottom: 10px; overflow: hidden;">
            <div class="min-faq-header d-flex justify-content-between align-items-center" style="padding: 15px 20px; cursor: pointer; background: #f8fafc; font-weight: 600; color: #004d4d;">
              <span>Do I need special documentation for Express shipments?</span>
              <i class="fas fa-chevron-down faq-icon" style="transition: transform 0.3s;"></i>
            </div>
            <div class="min-faq-body" style="padding: 15px 20px; color: #475569; font-size: 0.95rem; line-height: 1.6; display: none; border-top: 1px solid #e2e8f0;">
              Standard international commercial documentation is required, but it must be 100% accurate and provided immediately upon booking to enable rapid pre-arrival customs clearance without delays.
            </div>
          </div>
        </div>

        <!-- CTA Section -->
        <div style="background: linear-gradient(135deg, #004d4d, #008080); color: #ffffff; padding: 35px; border-radius: 12px; text-align: center; margin-top: 30px; box-shadow: 0 10px 20px rgba(0, 128, 128, 0.15);">
          <h3 style="font-family: 'Outfit', sans-serif; font-size: 1.8rem; font-weight: 800; margin-bottom: 10px; color: #ffffff;">Need Express Air Shipping?</h3>
          <p style="font-size: 1rem; color: rgba(255,255,255,0.9); max-width: 600px; margin: 0 auto 20px;">
            Accelerate your deliveries and keep your promises to your clients with Scan2Freight Priority cargo express.
          </p>
          <a href="{{ route('public.quote') }}" class="btn-quote" style="display: inline-block; padding: 12px 35px; background: #e15f41; color: white; border-radius: 30px; text-decoration: none; font-weight: 700; transition: background 0.2s; box-shadow: 0 4px 10px rgba(225,95,65,0.4);">
            Book Priority Flight Now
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

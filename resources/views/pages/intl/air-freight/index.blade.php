@extends('layouts.app')

<!-- 
  SEO TITLE TAG: Air Freight Forwarder India | International Air Cargo Services | Scan2Freight
  META DESCRIPTION: Professional air freight forwarding services by Scan2Freight. Fast transit, customs brokerage, door-to-door delivery, and global tracking from India to 220+ countries worldwide. Get a quote today!
  SEO KEYWORDS: air freight forwarder India, international air cargo services, air cargo agent Ludhiana, air freight services Punjab, international air freight forwarder India, global air shipping, express air freight, customs clearing agent Delhi airport, air cargo consolidation India, perishable air cargo services, dangerous goods shipping, door to door air freight India, airport to airport cargo, calculate air cargo chargeable weight, Incoterms FOB CIF DDP DAP air freight, Master Air Waybill MAWB, House Air Waybill HAWB, Delhi airport customs broker
-->

@section('content')
<main class="minimal-service-page">
  <link rel="stylesheet" href="{{ asset('assets/css/intl-services.css') }}?v={{ file_exists(public_path('assets/css/intl-services.css')) ? filemtime(public_path('assets/css/intl-services.css')) : time() }}">

  <!-- JSON-LD Structured Data (Schemas) -->
  <script type="application/ld+json">
  {
    "@@context": "https://schema.org",
    "@@type": "Service",
    "serviceType": "International Air Freight Forwarding",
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
    "description": "Premier international air freight forwarding, customs clearance, and global air logistics services from India to over 220 countries and territories worldwide."
  }
  </script>

  <div class="container">
    <!-- Breadcrumb Section -->
    <div class="min-breadcrumb">
      <a href="{{ route('home') }}">Home</a> &nbsp;/&nbsp; 
      <a href="{{ route('services') }}">Services</a> &nbsp;/&nbsp; 
      <span style="color:#008080;">Air Freight</span>
    </div>

    <!-- Hero Banner -->
    <div class="min-hero" style="--hero-bg: url('{{ asset('images/svc_airmax.webp') }}');">
      <span class="min-tag">Global Air Cargo Logistics</span>
      <h1><b>Air Freight</b> Services</h1>
      <p>Scan2Freight offers air cargo handling services from door to door of the commercial consignments of the clients from India to 220+ countries and territories worldwide.</p>
    </div>

    <!-- Two Column Layout -->
    <div class="air-layout">
      
      <!-- Left Column: Sticky Sidebar -->
      <aside class="air-sidebar">
        <h3>Air Freight Services</h3>
        <ul class="air-sidebar-menu">
          <li class="air-sidebar-item active">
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
          <li class="air-sidebar-item">
            <a href="{{ route('air-freight.consolidation') }}">
              <i class="fas fa-boxes"></i> Air Consolidation
            </a>
          </li>
          <li class="air-sidebar-item">
            <a href="{{ route('import-services') }}">
              <i class="fas fa-file-import"></i> Import Services
            </a>
          </li>
        </ul>

        <div class="air-sidebar-cta">
          <h4>Need Assistance?</h4>
          <p>Contact our dedicated air cargo desk for immediate tariff estimates and custom freight quotes.</p>
          <a href="{{ route('public.quote') }}" class="btn-sidebar-quote">Get a Quote</a>
        </div>
      </aside>

      <!-- Right Column: Content Area -->
      <div class="air-content">
        
        <!-- Overview Card -->
        <div class="air-content-card">
          <h2>Overview: India to Worldwide</h2>
          <p style="font-size: 0.95rem; line-height: 1.6; color: #475569; margin-bottom: 15px;">
            Scan2Freight offers comprehensive <strong>air cargo handling services from door to door of the commercial consignments of the clients</strong>. Headquartered in the industrial hub of <strong>Ludhiana, Punjab, India</strong>, we seamlessly bridge the gap between local exporters, commercial enterprises, and global markets, managing end-to-end air consignment arrangements from India to worldwide destinations across all standard freight terms (FOB, CIF, CFR, Ex-Works, DDP, DAP).
          </p>
          <p style="font-size: 0.95rem; line-height: 1.6; color: #475569; margin-bottom: 0;">
            By leveraging strategic carrier partnerships with leading international commercial airlines and dedicated cargo freighter operators, Scan2Freight manages streamlined air transportation to over 220 countries and territories. From origin warehouse pickup to export terminal customs brokerage and overseas destination clearance, we deliver a seamless, single-window global air cargo experience.
          </p>
        </div>

        <!-- Process for Air Consignment Card -->
        <div class="air-content-card">
          <h2>Process for the Air Consignment</h2>
          <p style="font-size: 0.95rem; line-height: 1.6; color: #475569; margin-bottom: 12px;">
            It is the process of transporting commercial goods and specialized air cargo via aircraft following secure pickup from the customer's facility, comprehensive export documentation, and smooth handover to the airline after regulatory customs clearance at the airport terminal. As the fastest shipping method in global logistics, air freight is the optimal solution for time-sensitive, high-value, perishable, or urgent consignments. Rather than waiting weeks for maritime shipping across oceans, air cargo utilizes scheduled commercial flights and dedicated cargo aircraft to transport goods across continents within days or even hours.
          </p>
          <p style="font-size: 0.95rem; line-height: 1.6; color: #475569; margin-bottom: 0;">
            For enterprises and exporters scaling globally, air freight ensures predictable flight schedules, minimal cargo transit risk, rigorous aviation security standards, and direct connectivity to landlocked global territories</p>
        </div>

        <!-- Specialized Sub-Services Grid -->
        <h2 style="font-family: 'Outfit', sans-serif; font-size: 1.4rem; font-weight: 800; color: #004d4d; margin-top: 30px; margin-bottom: 20px;">Specialized Air Logistics Solutions</h2>
        <div class="min-features" style="margin-bottom: 30px;">
          <div class="min-feature">
            <div class="min-icon"><i class="fas fa-bolt"></i></div>
            <h3>Express Air Freight</h3>
            <p>Guaranteed Next Flight Out (NFO) priority boarding and expedited customs clearance for critical, time-sensitive cargo worldwide.</p>
            <a href="{{ route('air-freight.express') }}" style="font-size: 0.8rem; font-weight: 700; color: #e15f41; margin-top: 10px; display: inline-block;">Learn More <i class="fas fa-arrow-right" style="font-size: 0.75rem;"></i></a>
          </div>
          <div class="min-feature">
            <div class="min-icon"><i class="fas fa-helicopter"></i></div>
            <h3>Air Charter Services</h3>
            <p>Full and part-charter private freighter aircraft arrangements for oversized, hazardous, or high-value project cargo on bespoke flight paths.</p>
            <a href="{{ route('air-freight.charter') }}" style="font-size: 0.8rem; font-weight: 700; color: #e15f41; margin-top: 10px; display: inline-block;">Learn More <i class="fas fa-arrow-right" style="font-size: 0.75rem;"></i></a>
          </div>
          <div class="min-feature">
            <div class="min-icon"><i class="fas fa-boxes"></i></div>
            <h3>Air Cargo Consolidation</h3>
            <p>Cost-effective scheduled groupage flights pooling multiple LCL shipments into secure Unit Load Devices (ULD) at wholesale tariffs.</p>
            <a href="{{ route('air-freight.consolidation') }}" style="font-size: 0.8rem; font-weight: 700; color: #e15f41; margin-top: 10px; display: inline-block;">Learn More <i class="fas fa-arrow-right" style="font-size: 0.75rem;"></i></a>
          </div>
        </div>

        <!-- Global Coverage Section -->
        <div class="air-content-card">
          <h2>Global Coverage: Regions & Countries Served</h2>
          <p style="font-size: 0.95rem; line-height: 1.5; color: #64748b; margin-bottom: 20px;">Scan2Freight connects India directly to all major international trade corridors. We group our global delivery network into the following key regions:</p>
          
          <div style="display: grid; grid-template-columns: repeat(auto-fit, minmax(180px, 1fr)); gap: 20px;">
            <div>
              <h4 style="font-family: 'Outfit', sans-serif; font-weight: 700; color: #008080; border-bottom: 2px solid rgba(0,128,128,0.1); padding-bottom: 5px; margin-bottom: 10px;">North America</h4>
              <ul style="list-style: none; padding-left: 0; font-size: 0.85rem; line-height: 1.8; color: #475569; margin-bottom: 0;">
                <li><i class="fas fa-check" style="color: #e15f41; margin-right: 8px;"></i> United States (USA)</li>
                <li><i class="fas fa-check" style="color: #e15f41; margin-right: 8px;"></i> Canada</li>
                <li><i class="fas fa-check" style="color: #e15f41; margin-right: 8px;"></i> Mexico</li>
              </ul>
            </div>
            <div>
              <h4 style="font-family: 'Outfit', sans-serif; font-weight: 700; color: #008080; border-bottom: 2px solid rgba(0,128,128,0.1); padding-bottom: 5px; margin-bottom: 10px;">Europe</h4>
              <ul style="list-style: none; padding-left: 0; font-size: 0.85rem; line-height: 1.8; color: #475569; margin-bottom: 0;">
                <li><i class="fas fa-check" style="color: #e15f41; margin-right: 8px;"></i> United Kingdom (UK)</li>
                <li><i class="fas fa-check" style="color: #e15f41; margin-right: 8px;"></i> Germany</li>
                <li><i class="fas fa-check" style="color: #e15f41; margin-right: 8px;"></i> France</li>
                <li><i class="fas fa-check" style="color: #e15f41; margin-right: 8px;"></i> Netherlands</li>
              </ul>
            </div>
            <div>
              <h4 style="font-family: 'Outfit', sans-serif; font-weight: 700; color: #008080; border-bottom: 2px solid rgba(0,128,128,0.1); padding-bottom: 5px; margin-bottom: 10px;">Middle East & Africa</h4>
              <ul style="list-style: none; padding-left: 0; font-size: 0.85rem; line-height: 1.8; color: #475569; margin-bottom: 0;">
                <li><i class="fas fa-check" style="color: #e15f41; margin-right: 8px;"></i> UAE (Dubai)</li>
                <li><i class="fas fa-check" style="color: #e15f41; margin-right: 8px;"></i> Saudi Arabia</li>
                <li><i class="fas fa-check" style="color: #e15f41; margin-right: 8px;"></i> South Africa</li>
                <li><i class="fas fa-check" style="color: #e15f41; margin-right: 8px;"></i> Egypt</li>
              </ul>
            </div>
            <div>
              <h4 style="font-family: 'Outfit', sans-serif; font-weight: 700; color: #008080; border-bottom: 2px solid rgba(0,128,128,0.1); padding-bottom: 5px; margin-bottom: 10px;">Asia Pacific</h4>
              <ul style="list-style: none; padding-left: 0; font-size: 0.85rem; line-height: 1.8; color: #475569; margin-bottom: 0;">
                <li><i class="fas fa-check" style="color: #e15f41; margin-right: 8px;"></i> Australia</li>
                <li><i class="fas fa-check" style="color: #e15f41; margin-right: 8px;"></i> Singapore</li>
                <li><i class="fas fa-check" style="color: #e15f41; margin-right: 8px;"></i> Japan</li>
                <li><i class="fas fa-check" style="color: #e15f41; margin-right: 8px;"></i> South Korea</li>
              </ul>
            </div>
            <div>
              <h4 style="font-family: 'Outfit', sans-serif; font-weight: 700; color: #008080; border-bottom: 2px solid rgba(0,128,128,0.1); padding-bottom: 5px; margin-bottom: 10px;">CIS & Central Asia</h4>
              <ul style="list-style: none; padding-left: 0; font-size: 0.85rem; line-height: 1.8; color: #475569; margin-bottom: 0;">
                <li><i class="fas fa-check" style="color: #e15f41; margin-right: 8px;"></i> Mongolia</li>
                <li><i class="fas fa-check" style="color: #e15f41; margin-right: 8px;"></i> Kazakhstan</li>
                <li><i class="fas fa-check" style="color: #e15f41; margin-right: 8px;"></i> Russia</li>
              </ul>
            </div>
            <div>
              <h4 style="font-family: 'Outfit', sans-serif; font-weight: 700; color: #008080; border-bottom: 2px solid rgba(0,128,128,0.1); padding-bottom: 5px; margin-bottom: 10px;">South America</h4>
              <ul style="list-style: none; padding-left: 0; font-size: 0.85rem; line-height: 1.8; color: #475569; margin-bottom: 0;">
                <li><i class="fas fa-check" style="color: #e15f41; margin-right: 8px;"></i> Brazil</li>
                <li><i class="fas fa-check" style="color: #e15f41; margin-right: 8px;"></i> Argentina</li>
                <li><i class="fas fa-check" style="color: #e15f41; margin-right: 8px;"></i> Colombia</li>
              </ul>
            </div>
          </div>
        </div>

        <!-- Why Choose Us (USPs) Section -->
        <div class="air-content-card">
          <h2>Why Choose Scan2Freight? (Our USPs)</h2>
          <div style="display: grid; grid-template-columns: repeat(auto-fit, minmax(200px, 1fr)); gap: 20px;">
            <div>
              <h4 style="font-family: 'Outfit', sans-serif; font-size: 0.95rem; font-weight: 700; color: #004d4d; margin-bottom: 8px;"><i class="fas fa-bolt" style="color: #e15f41; margin-right: 8px;"></i> Unmatched Speed</h4>
              <p style="font-size: 0.8rem; color: #64748b; line-height: 1.4; margin: 0;">Direct connections from Ludhiana via Punjab and Delhi hubs to major cargo terminals globally, minimizing transit delays.</p>
            </div>
            <div>
              <h4 style="font-family: 'Outfit', sans-serif; font-size: 0.95rem; font-weight: 700; color: #004d4d; margin-bottom: 8px;"><i class="fas fa-search-location" style="color: #e15f41; margin-right: 8px;"></i> End-to-End Tracking</h4>
              <p style="font-size: 0.8rem; color: #64748b; line-height: 1.4; margin: 0;">Advanced real-time GPS and airway bill (AWB) tracking so you know exactly where your cargo is from dispatch to delivery.</p>
            </div>
            <div>
              <h4 style="font-family: 'Outfit', sans-serif; font-size: 0.95rem; font-weight: 700; color: #004d4d; margin-bottom: 8px;"><i class="fas fa-file-invoice-dollar" style="color: #e15f41; margin-right: 8px;"></i> Customs Expertise</h4>
              <p style="font-size: 0.8rem; color: #64748b; line-height: 1.4; margin: 0;">In-house customs brokers in India and destination ports to manage documentation, HSN classification, and duties compliance smoothly.</p>
            </div>
            <div>
              <h4 style="font-family: 'Outfit', sans-serif; font-size: 0.95rem; font-weight: 700; color: #004d4d; margin-bottom: 8px;"><i class="fas fa-shield-alt" style="color: #e15f41; margin-right: 8px;"></i> Vetted Safety Standards</h4>
              <p style="font-size: 0.8rem; color: #64748b; line-height: 1.4; margin: 0;">Robust cargo handling protocols, secure airport staging, and comprehensive transit insurance options for absolute peace of mind.</p>
            </div>
          </div>
        </div>

        <!-- Industries Served Section -->
        <div class="air-content-card">
          <h2>Industries We Serve</h2>
          <div style="display: grid; grid-template-columns: repeat(auto-fit, minmax(110px, 1fr)); gap: 15px;">
            <div style="text-align: center; padding: 15px; border: 1px solid #e2e8f0; border-radius: 8px; background: #f8fafc;">
              <i class="fas fa-pills" style="font-size: 1.5rem; color: #e15f41; margin-bottom: 10px;"></i>
              <h4 style="font-family: 'Outfit', sans-serif; font-size: 0.85rem; font-weight: 700; color: #004d4d; margin-bottom: 5px; text-transform: uppercase;">Pharma</h4>
            </div>
            <div style="text-align: center; padding: 15px; border: 1px solid #e2e8f0; border-radius: 8px; background: #f8fafc;">
              <i class="fas fa-laptop" style="font-size: 1.5rem; color: #e15f41; margin-bottom: 10px;"></i>
              <h4 style="font-family: 'Outfit', sans-serif; font-size: 0.85rem; font-weight: 700; color: #004d4d; margin-bottom: 5px; text-transform: uppercase;">Electronics</h4>
            </div>
            <div style="text-align: center; padding: 15px; border: 1px solid #e2e8f0; border-radius: 8px; background: #f8fafc;">
              <i class="fas fa-shopping-bag" style="font-size: 1.5rem; color: #e15f41; margin-bottom: 10px;"></i>
              <h4 style="font-family: 'Outfit', sans-serif; font-size: 0.85rem; font-weight: 700; color: #004d4d; margin-bottom: 5px; text-transform: uppercase;">E-commerce</h4>
            </div>
            <div style="text-align: center; padding: 15px; border: 1px solid #e2e8f0; border-radius: 8px; background: #f8fafc;">
              <i class="fas fa-car" style="font-size: 1.5rem; color: #e15f41; margin-bottom: 10px;"></i>
              <h4 style="font-family: 'Outfit', sans-serif; font-size: 0.85rem; font-weight: 700; color: #004d4d; margin-bottom: 5px; text-transform: uppercase;">Automotive</h4>
            </div>
            <div style="text-align: center; padding: 15px; border: 1px solid #e2e8f0; border-radius: 8px; background: #f8fafc;">
              <i class="fas fa-leaf" style="font-size: 1.5rem; color: #e15f41; margin-bottom: 10px;"></i>
              <h4 style="font-family: 'Outfit', sans-serif; font-size: 0.85rem; font-weight: 700; color: #004d4d; margin-bottom: 5px; text-transform: uppercase;">Perishables</h4>
            </div>
          </div>
        </div>

        <!-- How It Works Section -->
        

        <!-- FAQ Section -->
        <div class="min-faq-sec mt-5">
          <h3 class="mb-3">Frequently Asked Questions</h3>
          
          <div class="min-faq-item">
            <div class="min-faq-header d-flex justify-content-between align-items-center">
              <span>What is the maximum weight and size allowed in air freight?</span>
              <i class="fas fa-chevron-down faq-icon"></i>
            </div>
            <div class="min-faq-body mt-2">
              Standard passenger aircraft carry cargo up to 160 cm in height and 150 kg per piece. However, dedicated cargo freighters can accommodate single pieces weighing several tons and oversized equipment.
            </div>
          </div>

          

          <div class="min-faq-item">
            <div class="min-faq-header d-flex justify-content-between align-items-center">
              <span>Do you assist with export customs clearance in Ludhiana?</span>
              <i class="fas fa-chevron-down faq-icon"></i>
            </div>
            <div class="min-faq-body mt-2">
              Yes, we handle complete export customs documentation, AD Code registration, and clearance through nearby ICDs (Ludhiana) or directly at Delhi (DEL) and Amritsar (ATQ) airports.
            </div>
          </div>

          <div class="min-faq-item">
            <div class="min-faq-header d-flex justify-content-between align-items-center">
              <span>Is cargo insurance mandatory for air freight shipments?</span>
              <i class="fas fa-chevron-down faq-icon"></i>
            </div>
            <div class="min-faq-body mt-2">
              Insurance is highly recommended to protect against unpredictable damage or losses, though it is not legally mandatory. Scan2Freight offers comprehensive all-risk transit insurance policies.
            </div>
          </div>
        </div>

        <!-- CTA Block Section -->
        <div style="background: linear-gradient(135deg, #004d4d, #008080); color: #ffffff; padding: 35px; border-radius: 12px; text-align: center; margin-top: 30px; box-shadow: 0 10px 20px rgba(0, 128, 128, 0.15);">
          <h3 style="font-family: 'Outfit', sans-serif; font-size: 1.8rem; font-weight: 800; margin-bottom: 10px; color: #ffffff;">Ready to Ship Globally? Get a Quote Today!</h3>
          <p style="font-size: 1rem; color: rgba(255,255,255,0.9); max-width: 600px; margin: 0 auto 20px;">
            Looking for a reliable logistics partner to handle your international cargo? Scan2Freight makes global shipping simple, affordable, and secure.
          </p>
          <div style="display: flex; justify-content: center; gap: 20px; flex-wrap: wrap; margin-bottom: 20px;">
            <span style="font-size: 0.95rem; font-weight: 600;"><i class="fas fa-phone-alt" style="color: #e15f41; margin-right: 8px;"></i> +91-8847229778</span>
            <span style="font-size: 0.95rem; font-weight: 600;"><i class="fas fa-envelope" style="color: #e15f41; margin-right: 8px;"></i> info&#64;scan2freight.com</span>
          </div>
          <a href="{{ route('public.quote') }}" class="btn-quote" style="display: inline-block; padding: 12px 35px; background: #e15f41; color: white; border-radius: 30px; text-decoration: none; font-weight: 700; transition: background 0.2s; box-shadow: 0 4px 10px rgba(225,95,65,0.4);">
            Get an Online Quote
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


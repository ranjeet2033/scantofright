@extends('layouts.app')

<!-- 
  SEO TITLE TAG: ODC Trailer Specs & Heavy Haulage India | Scan2Freight
  META DESCRIPTION: Over-Dimensional Cargo (ODC) & heavy haulage by Scan2Freight. Detailed guide on hydraulic multi-axles, lowboy deck specs, & MoRTH permits.
  SEO KEYWORDS: ODC trailer specs India, hydraulic multi axle capacity, lowboy trailer deck height, MoRTH highway permit, safety pilot cars India, heavy haulage route survey
-->

@section('content')
<main class="minimal-service-page">
  <link rel="stylesheet" href="{{ asset('assets/css/intl-services.css') }}?v={{ file_exists(public_path('assets/css/intl-services.css')) ? filemtime(public_path('assets/css/intl-services.css')) : time() }}">

  <!-- JSON-LD Structured Data (Schemas) -->
  <script type="application/ld+json">
  {
    "@@context": "https://schema.org",
    "@@type": "Service",
    "serviceType": "ODC & Heavy Haulage Transport Guide",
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
    "description": "Specialized heavy haulage road transport guides detailing hydraulic multi-axle specifications, lowbed decks, and MoRTH permits."
  }
  </script>

  <div class="container">
    <!-- Breadcrumb Section -->
    <div class="min-breadcrumb">
      <a href="{{ route('home') }}">Home</a> &nbsp;/&nbsp; 
      <a href="{{ route('services') }}">Services</a> &nbsp;/&nbsp; 
      <a href="{{ route('road-transportation') }}">Road Transport</a> &nbsp;/&nbsp;
      <span style="color:#008080;">ODC & Heavy Haulage</span>
    </div>

    <!-- Hero Banner -->
    <div class="min-hero" style="--hero-bg: url('{{ asset('images/odc_cargo.jpg') }}');">
      <span class="min-tag" style="background:#e15f41;">Oversized Cargo</span>
      <h1><b>ODC & Heavy Haulage</b></h1>
      <p>The complete guide to hydraulic multi-axle modular trailers, lowboy decks, and MoRTH highway permits.</p>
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
          <li class="sea-sidebar-item">
            <a href="{{ route('road-transportation.ltl') }}">
              <i class="fas fa-truck-loading"></i> LTL Groupage
            </a>
          </li>
          <li class="sea-sidebar-item active">
            <a href="{{ route('road-transportation.heavy-haulage') }}">
              <i class="fas fa-trailer"></i> ODC & Heavy Haulage
            </a>
          </li>
        </ul>

        <div class="sea-sidebar-cta">
          <h4>Heavy Lift Haulage?</h4>
          <p>Consult our highway transit engineers to plan route surveys and trailer allocations.</p>
          <a href="{{ route('public.quote') }}" class="btn-sidebar-quote">Contact Us</a>
        </div>
      </aside>

      <!-- Right Column: Content Area -->
      <div class="sea-content">
        
        <!-- Overview Card -->
        <div class="sea-content-card">
          <h2>Specialized Over-Dimensional Cargo (ODC) Road Logistics</h2>
          <p style="font-size: 0.95rem; line-height: 1.6; color: #475569; margin-bottom: 20px;">
            Over-Dimensional Cargo (ODC) refers to freight that exceeds the standard legal dimensional and weight limits of highway vehicles. Shipping items such as windmill blades, heavy boilers, concrete girders, electric transformers, and mining equipment requires specialized lowbed and hydraulic trailers.
          </p>

          <img src="{{ asset('images/odc_cargo.jpg') }}" alt="Specialized Over-Dimensional Cargo (ODC) Road Logistics" style="width: 100%; height: auto; border-radius: 8px; margin-bottom: 20px; box-shadow: 0 5px 15px rgba(0,0,0,0.1);">

          <p style="font-size: 0.95rem; line-height: 1.6; color: #475569; margin-bottom: 0;">
            At Scan2Freight, we manage complex project cargo logistics. From detailed highway route surveys and bridge weight inspections to securing national highway authority clearances, we ensure your heavy-lift cargo is transported safely.
          </p>
        </div>

        <!-- ODC Trailer Specs Table -->
        <div class="sea-content-card">
          <h2>Specialized Heavy Haulage Fleet Specifications</h2>
          <p style="font-size: 0.95rem; line-height: 1.6; color: #475569; margin-bottom: 20px;">
            Our trailers are configured to match specific heavy engineering weight loads and height clearances:
          </p>
          <div class="table-responsive" style="overflow-x: auto;">
            <table class="table" style="width: 100%; border-collapse: collapse; font-size: 0.9rem; text-align: left; margin-bottom: 0;">
              <thead>
                <tr style="background: #f1f2f6; border-bottom: 2px solid #e2e8f0; color: #004d4d; font-weight: 700;">
                  <th style="padding: 12px 15px;">Trailer Type</th>
                  <th style="padding: 12px 15px;">Deck Height (Ground Clearance)</th>
                  <th style="padding: 12px 15px;">Axle Count / Platform Type</th>
                  <th style="padding: 12px 15px;">Max Load Capacity</th>
                </tr>
              </thead>
              <tbody>
                <tr style="border-bottom: 1px solid #e2e8f0;">
                  <td style="padding: 12px 15px; font-weight: 600;">Semi Low-Bed (SLB)</td>
                  <td style="padding: 12px 15px;">0.90m - 1.10m</td>
                  <td style="padding: 12px 15px;">3 to 5 axles / Fixed platform</td>
                  <td style="padding: 12px 15px; font-weight: 600; color: #008080;">35 - 55 Tons</td>
                </tr>
                <tr style="border-bottom: 1px solid #e2e8f0;">
                  <td style="padding: 12px 15px; font-weight: 600;">Low-Bed (Lowboy)</td>
                  <td style="padding: 12px 15px;">0.60m - 0.75m</td>
                  <td style="padding: 12px 15px;">Multi-axle / Removable Gooseneck (RGN)</td>
                  <td style="padding: 12px 15px; font-weight: 600; color: #008080;">40 - 80 Tons</td>
                </tr>
                <tr style="border-bottom: 1px solid #e2e8f0;">
                  <td style="padding: 12px 15px; font-weight: 600;">Hydraulic Modular Trailer</td>
                  <td style="padding: 12px 15px;">1.15m (adjustable +/- 300mm)</td>
                  <td style="padding: 12px 15px;">4 to 12 axle lines / Modular combination</td>
                  <td style="padding: 12px 15px; font-weight: 600; color: #008080;">100 - 500+ Tons</td>
                </tr>
              </tbody>
            </table>
          </div>
        </div>

        <!-- MoRTH Axle Load Regulations -->
        <div class="sea-content-card">
          <h2>MoRTH Highway Axle Load Regulations</h2>
          <p style="font-size: 0.95rem; line-height: 1.6; color: #475569; margin-bottom: 15px;">
            The Ministry of Road Transport and Highways (MoRTH) regulates maximum axle loads to prevent road damage. Transporting heavy project cargo must adhere to these guidelines:
          </p>
          <ul style="padding-left: 20px; font-size: 0.9rem; line-height: 1.8; color: #475569; margin-bottom: 0;">
            <li><strong>Single Axle Limit:</strong> Maximum legal load is restricted to 11.5 metric tons per single axle (with dual wheels).</li>
            <li><strong>Tandem Axle Limit:</strong> Restricted to 21 metric tons for two consecutive axles.</li>
            <li><strong>Hydraulic Axle Rule:</strong> Modular hydraulic axles distribute weight over more wheels, allowing up to 18 tons per axle line under special permission.</li>
          </ul>
        </div>

        <!-- Safety Escort and Warning signs -->
        <div class="sea-content-card">
          <h2>Safety Escorts & Warning Specifications</h2>
          <p style="font-size: 0.95rem; line-height: 1.6; color: #475569; margin-bottom: 15px;">
            Oversized trailers cannot travel on public roads without active safety escorts:
          </p>
          <div style="background: #f8fafc; padding: 20px; border-radius: 10px; border: 1px solid #e2e8f0; font-size: 0.9rem; color: #475569;">
            <ul style="margin: 0; padding-left: 20px; line-height: 1.8;">
              <li><strong>Pilot Vehicles:</strong> Lead and chase escort cars warn oncoming traffic and verify vertical bridge clearances in real-time.</li>
              <li><strong>Reflective Warning Signs:</strong> Bright orange or yellow "OVERSIZED LOAD" sign banners must be attached to the trailer's front and rear bumpers.</li>
              <li><strong>Night-Transit Lighting:</strong> High-intensity yellow flashing beacons and red side-marker lights are required for night highway transits.</li>
            </ul>
          </div>
        </div>

        <!-- FAQs -->
        <div class="min-faq-sec mt-5">
          <h3 class="mb-3">ODC & Heavy Haulage FAQ</h3>
          
          <div class="min-faq-item">
            <div class="min-faq-header d-flex justify-content-between align-items-center">
              <span>What qualifies as Over-Dimensional Cargo (ODC) in India?</span>
              <i class="fas fa-chevron-down faq-icon"></i>
            </div>
            <div class="min-faq-body mt-2">
              Generally, cargo is considered ODC if it exceeds standard trailer dimensions: length over 12 meters, width over 2.6 meters, or height over 4.7 meters.
            </div>
          </div>

          <div class="min-faq-item">
            <div class="min-faq-header d-flex justify-content-between align-items-center">
              <span>How are bridge load limits verified?</span>
              <i class="fas fa-chevron-down faq-icon"></i>
            </div>
            <div class="min-faq-body mt-2">
              Our engineering team analyzes the bridge structural blueprints and distributes the vehicle weight across multiple hydraulic axles to keep the load per axle below maximum safety thresholds.
            </div>
          </div>

          <div class="min-faq-item">
            <div class="min-faq-header d-flex justify-content-between align-items-center">
              <span>Do you provide pilot safety cars?</span>
              <i class="fas fa-chevron-down faq-icon"></i>
            </div>
            <div class="min-faq-body mt-2">
              Yes, we deploy certified escort pilot vehicles equipped with warning signs and flashing light systems to guide the trailer and manage road traffic.
            </div>
          </div>

          <div class="min-faq-item">
            <div class="min-faq-header d-flex justify-content-between align-items-center">
              <span>What is a hydraulic multi-axle modular trailer?</span>
              <i class="fas fa-chevron-down faq-icon"></i>
            </div>
            <div class="min-faq-body mt-2">
              It is a specialized heavy-lift transport platform consisting of modular wheel sets that can be coupled together. It features hydraulic suspension, allowing each axle to support extreme weights while keeping the deck level on uneven roads.
            </div>
          </div>
        </div>

        <!-- CTA Section -->
        <div style="background: linear-gradient(135deg, #004d4d, #008080); color: #ffffff; padding: 35px; border-radius: 12px; text-align: center; margin-top: 30px; box-shadow: 0 10px 20px rgba(0, 128, 128, 0.15);">
          <h3 style="font-family: 'Outfit', sans-serif; font-size: 1.8rem; font-weight: 800; margin-bottom: 10px; color: #ffffff;">Planning a Heavy Haulage Project?</h3>
          <p style="font-size: 1rem; color: rgba(255,255,255,0.9); max-width: 600px; margin: 0 auto 20px;">
            Consult with our heavy haulage logistics engineers to coordinate multi-axle trailers, route surveys, and clearances.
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

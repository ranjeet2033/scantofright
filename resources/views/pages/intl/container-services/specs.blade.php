@extends('layouts.app')

<!-- 
  SEO TITLE TAG: ISO Shipping Container Dimensions & Specifications | Scan2Freight
  META DESCRIPTION: Complete guide to ISO container sizes, payloads, & dimensions by Scan2Freight. Internal/external details for dry vans, HC, reefers, & flat-racks. Get a quote!
  SEO KEYWORDS: ISO container specifications, shipping container dimensions India, 40ft high cube payload, reefer container internal size, CSC safety plate
-->

@section('content')
<main class="minimal-service-page">
  <link rel="stylesheet" href="{{ asset('assets/css/intl-services.css') }}?v={{ file_exists(public_path('assets/css/intl-services.css')) ? filemtime(public_path('assets/css/intl-services.css')) : time() }}">

  <!-- JSON-LD Structured Data (Schemas) -->
  <script type="application/ld+json">
  {
    "@@context": "https://schema.org",
    "@@type": "Service",
    "serviceType": "ISO Container Specifications Guide",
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
    "description": "ISO dimensions, door openings, tare weights, cubic capacities, and CSC plate certifications for shipping containers."
  }
  </script>

  <div class="container">
    <!-- Breadcrumb Section -->
    <div class="min-breadcrumb">
      <a href="{{ route('home') }}">Home</a> &nbsp;/&nbsp; 
      <a href="{{ route('services') }}">Services</a> &nbsp;/&nbsp; 
      <a href="{{ route('container-services') }}">Container Services</a> &nbsp;/&nbsp;
      <span style="color:#008080;">ISO Specifications</span>
    </div>

    <!-- Hero Banner -->
    <div class="min-hero" style="--hero-bg: url('{{ asset('images/sea_freight.webp') }}');">
      <span class="min-tag" style="background:#e15f41;">Container Guide</span>
      <h1><b>ISO Container</b> Specifications</h1>
      <p>The complete guide to internal dimensions, tare weights, door openings, and payloads for standard and special containers.</p>
    </div>

    <!-- Two Column Layout -->
    <div class="sea-layout">
      
      <!-- Left Column: Sticky Sidebar -->
      <aside class="sea-sidebar">
        <h3>Container Guide</h3>
        <ul class="sea-sidebar-menu">
          <li class="sea-sidebar-item">
            <a href="{{ route('container-services') }}">
              <i class="fas fa-info-circle"></i> Overview & Guide
            </a>
          </li>
          <li class="sea-sidebar-item">
            <a href="{{ route('container-services.depot') }}">
              <i class="fas fa-warehouse"></i> Depot & Storage
            </a>
          </li>
          <li class="sea-sidebar-item">
            <a href="{{ route('container-services.maintenance') }}">
              <i class="fas fa-tools"></i> Maintenance & Repairs
            </a>
          </li>
          <li class="sea-sidebar-item active">
            <a href="{{ route('container-services.specs') }}">
              <i class="fas fa-clipboard-list"></i> ISO Specifications
            </a>
          </li>
        </ul>

        <div class="sea-sidebar-cta">
          <h4>Need Specs Advice?</h4>
          <p>Book cargo inspections to determine the optimal container configuration. Talk to our logistics engineers.</p>
          <a href="{{ route('public.quote') }}" class="btn-sidebar-quote">Get a Quote</a>
        </div>
      </aside>

      <!-- Right Column: Content Area -->
      <div class="sea-content">
        
        <!-- Overview Card -->
        <div class="sea-content-card">
          <h2>ISO Standard Shipping Container Specifications</h2>
          <p style="font-size: 0.95rem; line-height: 1.6; color: #475569; margin-bottom: 15px;">
            Selecting the correct container type is essential to prevent cargo damage and optimize shipping costs. Standard dry vans, high cubes, flat racks, and reefers feature distinct interior heights and maximum payloads.
          </p>
          <p style="font-size: 0.95rem; line-height: 1.6; color: #475569; margin-bottom: 0;">
            Review our detailed ISO container specifications chart before planning your next shipment.
          </p>
        </div>

        <!-- Specifications Table -->
        <div class="sea-content-card">
          <h2>Container Dimensions & Payload Chart</h2>
          <div class="table-responsive" style="overflow-x: auto;">
            <table class="table" style="width: 100%; border-collapse: collapse; font-size: 0.85rem; text-align: left; margin-bottom: 0;">
              <thead>
                <tr style="background: #f1f2f6; border-bottom: 2px solid #e2e8f0; color: #004d4d; font-weight: 700;">
                  <th style="padding: 10px 12px;">Type</th>
                  <th style="padding: 10px 12px;">Internal Dim (L x W x H)</th>
                  <th style="padding: 10px 12px;">Door Opening (W x H)</th>
                  <th style="padding: 10px 12px;">Max Payload</th>
                  <th style="padding: 10px 12px;">Capacity</th>
                </tr>
              </thead>
              <tbody>
                <tr style="border-bottom: 1px solid #e2e8f0;">
                  <td style="padding: 10px 12px; font-weight: 600;">20ft Dry Van</td>
                  <td style="padding: 10px 12px;">5.90m x 2.35m x 2.39m</td>
                  <td style="padding: 10px 12px;">2.34m x 2.28m</td>
                  <td style="padding: 10px 12px;">28,200 kg</td>
                  <td style="padding: 10px 12px;">33.2 CBM</td>
                </tr>
                <tr style="border-bottom: 1px solid #e2e8f0;">
                  <td style="padding: 10px 12px; font-weight: 600;">40ft Dry Van</td>
                  <td style="padding: 10px 12px;">12.03m x 2.35m x 2.39m</td>
                  <td style="padding: 10px 12px;">2.34m x 2.28m</td>
                  <td style="padding: 10px 12px;">26,600 kg</td>
                  <td style="padding: 10px 12px;">67.7 CBM</td>
                </tr>
                <tr style="border-bottom: 1px solid #e2e8f0;">
                  <td style="padding: 10px 12px; font-weight: 600;">40ft High Cube</td>
                  <td style="padding: 10px 12px;">12.03m x 2.35m x 2.69m</td>
                  <td style="padding: 10px 12px;">2.34m x 2.58m</td>
                  <td style="padding: 10px 12px;">26,580 kg</td>
                  <td style="padding: 10px 12px;">76.4 CBM</td>
                </tr>
                <tr style="border-bottom: 1px solid #e2e8f0;">
                  <td style="padding: 10px 12px; font-weight: 600;">40ft Reefer</td>
                  <td style="padding: 10px 12px;">11.58m x 2.29m x 2.50m</td>
                  <td style="padding: 10px 12px;">2.29m x 2.44m</td>
                  <td style="padding: 10px 12px;">29,400 kg</td>
                  <td style="padding: 10px 12px;">66.2 CBM</td>
                </tr>
              </tbody>
            </table>
          </div>
        </div>

        <!-- CSC Plate Certification -->
        <div class="sea-content-card" style="border-left: 5px solid #008080;">
          <h2>CSC Safety Plates</h2>
          <p style="font-size: 0.95rem; line-height: 1.6; color: #475569; margin-bottom: 15px;">
            All containers used in international transport must carry a valid CSC plate (Convention for Safe Containers):
          </p>
          <ul style="padding-left: 20px; font-size: 0.9rem; line-height: 1.7; color: #475569; margin-bottom: 0;">
            <li><strong>Safety Approval:</strong> Certifies that the container has undergone structural tests (load, stacking, and racking strength) and is safe to be stacked aboard container ships.</li>
            <li><strong>Inspection Timelines:</strong> Inspections occur 5 years after manufacture, and then every 30 months under the PES (Periodic Examination Scheme).</li>
          </ul>
        </div>

        <!-- FAQs -->
        <div class="min-faq-sec mt-5">
          <h3 class="mb-3">Specifications FAQ</h3>
          
          <div class="min-faq-item">
            <div class="min-faq-header d-flex justify-content-between align-items-center">
              <span>What is a CSC plate?</span>
              <i class="fas fa-chevron-down faq-icon"></i>
            </div>
            <div class="min-faq-body mt-2">
              A CSC (Convention for Safe Containers) plate is a metal safety plate mounted on container doors, verifying that the container is structurally safe and approved for international shipping.
            </div>
          </div>

          <div class="min-faq-item">
            <div class="min-faq-header d-flex justify-content-between align-items-center">
              <span>Why is the payload limit of a 40ft container sometimes lower than a 20ft container?</span>
              <i class="fas fa-chevron-down faq-icon"></i>
            </div>
            <div class="min-faq-body mt-2">
              A 40ft container has a higher tare weight due to its larger size and structure, which can slightly reduce its maximum payload capacity compared to a heavier-built 20ft unit.
            </div>
          </div>
        </div>

        <!-- CTA Section -->
        <div style="background: linear-gradient(135deg, #004d4d, #008080); color: #ffffff; padding: 35px; border-radius: 12px; text-align: center; margin-top: 30px; box-shadow: 0 10px 20px rgba(0, 128, 128, 0.15);">
          <h3 style="font-family: 'Outfit', sans-serif; font-size: 1.8rem; font-weight: 800; margin-bottom: 10px; color: #ffffff;">Need Help Selecting a Container?</h3>
          <p style="font-size: 1rem; color: rgba(255,255,255,0.9); max-width: 600px; margin: 0 auto 20px;">
            Consult our engineering division to calculate cargo footprints and select container types.
          </p>
          <a href="{{ route('public.quote') }}" class="btn-quote" style="display: inline-block; padding: 12px 35px; background: #e15f41; color: white; border-radius: 30px; text-decoration: none; font-weight: 700; transition: background 0.2s; box-shadow: 0 4px 10px rgba(225,95,65,0.4);">
            Request Specs Advice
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


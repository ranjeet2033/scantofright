@extends('layouts.app')

<!-- 
  SEO TITLE TAG: Industrial Bulk & Wagon Rail Freight India | Scan2Freight
  META DESCRIPTION: Dedicated bulk rail cargo & wagon shipping by Scan2Freight. Wagon specifications (BOXN, BCN, BRN), rake bookings, & sidings. Get a quote!
  SEO KEYWORDS: bulk rail freight India, BOXN wagon capacity, BCN covered wagon cement, full rake booking railways, industrial siding operations
-->

@section('content')
<main class="minimal-service-page">
  <link rel="stylesheet" href="{{ asset('assets/css/intl-services.css') }}?v={{ file_exists(public_path('assets/css/intl-services.css')) ? filemtime(public_path('assets/css/intl-services.css')) : time() }}">

  <!-- JSON-LD Structured Data (Schemas) -->
  <script type="application/ld+json">
  {
    "@@context": "https://schema.org",
    "@@type": "Service",
    "serviceType": "Bulk & Wagon Rail Freight",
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
    "description": "Bulk rail freight and covered/open wagon logistics, including full rake bookings and industrial railway siding management."
  }
  </script>

  <div class="container">
    <!-- Breadcrumb Section -->
    <div class="min-breadcrumb">
      <a href="{{ route('home') }}">Home</a> &nbsp;/&nbsp; 
      <a href="{{ route('services') }}">Services</a> &nbsp;/&nbsp; 
      <a href="{{ route('rail-freight') }}">Rail Freight</a> &nbsp;/&nbsp;
      <span style="color:#008080;">Bulk & Wagon</span>
    </div>

    <!-- Hero Banner -->
    <div class="min-hero" style="--hero-bg: url('{{ asset('images/ground_transport.webp') }}');">
      <span class="min-tag" style="background:#e15f41;">Industrial Bulk Cargo</span>
      <h1><b>Bulk & Wagon</b> Rail Services</h1>
      <p>Full rake wagon bookings, industrial railway siding management, and bulk material logistics.</p>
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
          <li class="sea-sidebar-item">
            <a href="{{ route('rail-freight.intermodal') }}">
              <i class="fas fa-train"></i> FCL Intermodal
            </a>
          </li>
          <li class="sea-sidebar-item active">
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
          <h4>Bulk Wagon Quote?</h4>
          <p>Book full or mini rakes, or coordinate railway siding staging. Consult our industrial team.</p>
          <a href="{{ route('public.quote') }}" class="btn-sidebar-quote">Get a Quote</a>
        </div>
      </aside>

      <!-- Right Column: Content Area -->
      <div class="sea-content">
        
        <!-- Overview Card -->
        <div class="sea-content-card">
          <h2>Industrial Bulk Rail Logistics & Siding Staging</h2>
          <p style="font-size: 0.95rem; line-height: 1.6; color: #475569; margin-bottom: 15px;">
            Bulk rail transport is the most economical solution for moving large volumes of industrial raw materials, minerals, and bulk commodities over long distances. We manage logistics utilizing standard open, covered, and flatbed wagons.
          </p>
          <p style="font-size: 0.95rem; line-height: 1.6; color: #475569; margin-bottom: 0;">
            We coordinate full rake allocations directly with the railway administration, manage industrial siding loading, and handle terminal transshipment to ensure uninterrupted supply chains for factories and mills.
          </p>
        </div>

        <!-- Wagon Types Specifications -->
        <div class="sea-content-card">
          <h2>Standard Commercial Wagon Specifications</h2>
          <p style="font-size: 0.95rem; line-height: 1.6; color: #475569; margin-bottom: 20px;">
            Indian Railways operates a diverse fleet of freight wagons. Choose the wagon configuration suited to your commodity type:
          </p>
          <div class="table-responsive" style="overflow-x: auto;">
            <table class="table" style="width: 100%; border-collapse: collapse; font-size: 0.9rem; text-align: left; margin-bottom: 0;">
              <thead>
                <tr style="background: #f1f2f6; border-bottom: 2px solid #e2e8f0; color: #004d4d; font-weight: 700;">
                  <th style="padding: 12px 15px;">Wagon Type</th>
                  <th style="padding: 12px 15px;">Wagon Code</th>
                  <th style="padding: 12px 15px;">Max Payload per Wagon</th>
                  <th style="padding: 12px 15px;">Best Suited For</th>
                </tr>
              </thead>
              <tbody>
                <tr style="border-bottom: 1px solid #e2e8f0;">
                  <td style="padding: 12px 15px; font-weight: 600;">Open High-Sided Wagon</td>
                  <td style="padding: 12px 15px;">BOXN</td>
                  <td style="padding: 12px 15px; font-weight: 600; color: #008080;">58.0 Tons</td>
                  <td style="padding: 12px 15px;">Coal, iron ore, limestone, heavy raw scrap metal</td>
                </tr>
                <tr style="border-bottom: 1px solid #e2e8f0;">
                  <td style="padding: 12px 15px; font-weight: 600;">Covered Wagon</td>
                  <td style="padding: 12px 15px;">BCN</td>
                  <td style="padding: 12px 15px; font-weight: 600; color: #008080;">58.5 Tons</td>
                  <td style="padding: 12px 15px;">Packaged cement, chemical bags, grain bags, fertilizers</td>
                </tr>
                <tr style="border-bottom: 1px solid #e2e8f0;">
                  <td style="padding: 12px 15px; font-weight: 600;">Flat Wagon</td>
                  <td style="padding: 12px 15px;">BRN / BFRD</td>
                  <td style="padding: 12px 15px; font-weight: 600; color: #008080;">59.0 Tons</td>
                  <td style="padding: 12px 15px;">Steel plates, long rail girders, heavy structural machinery</td>
                </tr>
              </tbody>
            </table>
          </div>
        </div>

        <!-- Rake Bookings and Siding Management -->
        <div class="sea-content-card">
          <h2>Industrial Siding & Rake Bookings</h2>
          <p style="font-size: 0.95rem; line-height: 1.6; color: #475569; margin-bottom: 15px;">
            Moving bulk cargo requires coordination of full train compositions (rakes) and specialized rail sidings:
          </p>
          <ul style="padding-left: 20px; font-size: 0.9rem; line-height: 1.8; color: #475569; margin-bottom: 0;">
            <li><strong>Full Rake Bookings:</strong> Consists of a full train of 40 to 58 wagons, ideal for shipping steel plates, coal, or fertilizers in high volume.</li>
            <li><strong>Mini Rakes:</strong> Smaller compositions of 20 wagons, offering cost-effective transit for mid-scale bulk movements.</li>
            <li><strong>Siding Management:</strong> Coordinating loading directly at private factory rail sidings, eliminating double-handling trucking costs.</li>
          </ul>
        </div>

        <!-- FAQs -->
        <div class="min-faq-sec mt-5">
          <h3 class="mb-3">Bulk Rail FAQ</h3>
          
          <div class="min-faq-item">
            <div class="min-faq-header d-flex justify-content-between align-items-center">
              <span>What is a private railway siding?</span>
              <i class="fas fa-chevron-down faq-icon"></i>
            </div>
            <div class="min-faq-body mt-2">
              A private railway siding is a dedicated rail track extending from the main rail line directly into a private industrial plant, warehouse, or mine, allowing direct cargo loading onto train wagons.
            </div>
          </div>

          <div class="min-faq-item">
            <div class="min-faq-header d-flex justify-content-between align-items-center">
              <span>What is the difference between BCN and BOXN wagons?</span>
              <i class="fas fa-chevron-down faq-icon"></i>
            </div>
            <div class="min-faq-body mt-2">
              BCN is a covered wagon designed to protect moisture-sensitive commodities like food grains and cement. BOXN is an open wagon suited for heavy bulk commodities like coal and iron ore.
            </div>
          </div>

          <div class="min-faq-item">
            <div class="min-faq-header d-flex justify-content-between align-items-center">
              <span>What is demurrage in rail wagon operations?</span>
              <i class="fas fa-chevron-down faq-icon"></i>
            </div>
            <div class="min-faq-body mt-2">
              Demurrage is a penalty fee charged by the railway administration for keeping wagons at sidings past the allowed free time for loading or unloading.
            </div>
          </div>
        </div>

        <!-- CTA Section -->
        <div style="background: linear-gradient(135deg, #004d4d, #008080); color: #ffffff; padding: 35px; border-radius: 12px; text-align: center; margin-top: 30px; box-shadow: 0 10px 20px rgba(0, 128, 128, 0.15);">
          <h3 style="font-family: 'Outfit', sans-serif; font-size: 1.8rem; font-weight: 800; margin-bottom: 10px; color: #ffffff;">Need Rake Bookings or Siding Management?</h3>
          <p style="font-size: 1rem; color: rgba(255,255,255,0.9); max-width: 600px; margin: 0 auto 20px;">
            Consult with our heavy bulk rail logistics engineers to coordinate rakes, siding approvals, and clearances.
          </p>
          <a href="{{ route('public.quote') }}" class="btn-quote" style="display: inline-block; padding: 12px 35px; background: #e15f41; color: white; border-radius: 30px; text-decoration: none; font-weight: 700; transition: background 0.2s; box-shadow: 0 4px 10px rgba(225,95,65,0.4);">
            Speak to a Rail Engineer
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


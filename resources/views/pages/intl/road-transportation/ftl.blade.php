@extends('layouts.app')

<!-- 
  SEO TITLE TAG: FTL Fleet Dimensions & Dedicated Trucking India | Scan2Freight
  META DESCRIPTION: Exclusive FTL trucking services by Scan2Freight. Detailed guide on 19ft, 32ft single/multi-axle container specs, flatbeds & loading checks. Get a quote!
  SEO KEYWORDS: FTL fleet dimensions India, 32ft container truck capacity, dedicated truck rental Ludhiana, flatbed trailer specs, chassis load distribution
-->

@section('content')
<main class="minimal-service-page">
  <link rel="stylesheet" href="{{ asset('assets/css/intl-services.css') }}?v={{ file_exists(public_path('assets/css/intl-services.css')) ? filemtime(public_path('assets/css/intl-services.css')) : time() }}">

  <!-- JSON-LD Structured Data (Schemas) -->
  <script type="application/ld+json">
  {
    "@@context": "https://schema.org",
    "@@type": "Service",
    "serviceType": "FTL Dedicated Trucking Guide",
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
    "description": "Exclusive FTL trucking guides detailing closed container body dimensions, trailer capacities, and highway dispatch stages."
  }
  </script>

  <div class="container">
    <!-- Breadcrumb Section -->
    <div class="min-breadcrumb">
      <a href="{{ route('home') }}">Home</a> &nbsp;/&nbsp; 
      <a href="{{ route('services') }}">Services</a> &nbsp;/&nbsp; 
      <a href="{{ route('road-transportation') }}">Road Transport</a> &nbsp;/&nbsp;
      <span style="color:#008080;">FTL Full Truckload</span>
    </div>

    <!-- Hero Banner -->
    <div class="min-hero" style="--hero-bg: url('{{ asset('images/ground_transport.webp') }}');">
      <span class="min-tag" style="background:#e15f41;">Dedicated Capacity</span>
      <h1><b>FTL</b> Full Truckload</h1>
      <p>The complete guide to container truck dimensions, axle weight distributions, and FTL custom gate procedures.</p>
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
          <li class="sea-sidebar-item active">
            <a href="{{ route('road-transportation.ftl') }}">
              <i class="fas fa-truck"></i> FTL Full Truckload
            </a>
          </li>
          <li class="sea-sidebar-item">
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
          <h4>Dedicated Truck Quote?</h4>
          <p>Book dry vans or open flatbeds directly. Speak with our dispatch office today.</p>
          <a href="{{ route('public.quote') }}" class="btn-sidebar-quote">Get a Quote</a>
        </div>
      </aside>

      <!-- Right Column: Content Area -->
      <div class="sea-content">
        
        <!-- Overview Card -->
        <div class="sea-content-card">
          <h2>Full Truckload (FTL) Staging & Logistics</h2>
          <p style="font-size: 0.95rem; line-height: 1.6; color: #475569; margin-bottom: 15px;">
            For large shipments, Full Truckload (FTL) transport provides exclusive use of a dedicated commercial truck. Bypassing regional sorting transshipment hubs, FTL offers direct point-to-point delivery, minimizes cargo handling risks, and allows for flexible door-to-door schedules.
          </p>
          <p style="font-size: 0.95rem; line-height: 1.6; color: #475569; margin-bottom: 0;">
            Scan2Freight coordinates direct vehicle placements at your factory loading docks, secures cargo with protective lashing belts, applies security door seals, and dispatches the driver directly to the destination.
          </p>
        </div>

        <!-- FTL Container Fleet Dimensions Table -->
        <div class="sea-content-card">
          <h2>FTL Closed Container Fleet Specifications</h2>
          <p style="font-size: 0.95rem; line-height: 1.6; color: #475569; margin-bottom: 20px;">
            We operate a modernized fleet of weather-proof closed container body trucks. Match your cargo dimensions to our vehicle capacities:
          </p>
          <div class="table-responsive" style="overflow-x: auto;">
            <table class="table" style="width: 100%; border-collapse: collapse; font-size: 0.9rem; text-align: left; margin-bottom: 0;">
              <thead>
                <tr style="background: #f1f2f6; border-bottom: 2px solid #e2e8f0; color: #004d4d; font-weight: 700;">
                  <th style="padding: 12px 15px;">Container Body Type</th>
                  <th style="padding: 12px 15px;">Inner Dimensions (L x W x H)</th>
                  <th style="padding: 12px 15px;">Door Size (W x H)</th>
                  <th style="padding: 12px 15px;">Max Volume (CBM)</th>
                  <th style="padding: 12px 15px;">Max Payload</th>
                </tr>
              </thead>
              <tbody>
                <tr style="border-bottom: 1px solid #e2e8f0;">
                  <td style="padding: 12px 15px; font-weight: 600;">19ft Standard Container</td>
                  <td style="padding: 12px 15px;">5.80m x 2.20m x 2.20m</td>
                  <td style="padding: 12px 15px;">2.15m x 2.10m</td>
                  <td style="padding: 12px 15px; font-weight: 600; color: #008080;">28.0 CBM</td>
                  <td style="padding: 12px 15px;">7,000 kg</td>
                </tr>
                <tr style="border-bottom: 1px solid #e2e8f0;">
                  <td style="padding: 12px 15px; font-weight: 600;">24ft Standard Container</td>
                  <td style="padding: 12px 15px;">7.30m x 2.35m x 2.35m</td>
                  <td style="padding: 12px 15px;">2.30m x 2.25m</td>
                  <td style="padding: 12px 15px; font-weight: 600; color: #008080;">40.3 CBM</td>
                  <td style="padding: 12px 15px;">9,000 kg</td>
                </tr>
                <tr style="border-bottom: 1px solid #e2e8f0;">
                  <td style="padding: 12px 15px; font-weight: 600;">32ft Single Axle (SXL)</td>
                  <td style="padding: 12px 15px;">9.75m x 2.40m x 2.40m</td>
                  <td style="padding: 12px 15px;">2.35m x 2.30m</td>
                  <td style="padding: 12px 15px; font-weight: 600; color: #008080;">56.0 CBM</td>
                  <td style="padding: 12px 15px;">7,500 kg</td>
                </tr>
                <tr style="border-bottom: 1px solid #e2e8f0;">
                  <td style="padding: 12px 15px; font-weight: 600;">32ft Multi-Axle (MXL)</td>
                  <td style="padding: 12px 15px;">9.75m x 2.40m x 2.40m</td>
                  <td style="padding: 12px 15px;">2.35m x 2.30m</td>
                  <td style="padding: 12px 15px; font-weight: 600; color: #008080;">56.0 CBM</td>
                  <td style="padding: 12px 15px;">15,000 kg</td>
                </tr>
              </tbody>
            </table>
          </div>
        </div>

        <!-- FTL Cargo Staging & Loading Guidelines -->
        <div class="sea-content-card">
          <h2>FTL Cargo Packing & Stowage Guidelines</h2>
          <p style="font-size: 0.95rem; line-height: 1.6; color: #475569; margin-bottom: 15px;">
            To ensure safe road transit, cargo should be packed and secured according to these guidelines:
          </p>
          <ul style="padding-left: 20px; font-size: 0.9rem; line-height: 1.8; color: #475569; margin-bottom: 0;">
            <li><strong>Weight Distribution:</strong> Heavy items must be placed at the bottom, centered along the chassis axles to prevent trailer instability.</li>
            <li><strong>Lashing and Tie-Downs:</strong> Industrial ratchet straps, cargo nets, and dunnage bags fill voids, stopping boxes from shifting during highway turns or braking.</li>
            <li><strong>Sealing:</strong> High-security metal bolt seals are locked onto the container doors immediately after loading, with seal numbers recorded on the Lorry Receipt.</li>
          </ul>
        </div>

        <!-- Key Features of FTL -->
        <h2 style="font-family: 'Outfit', sans-serif; font-size: 1.4rem; font-weight: 800; color: #004d4d; margin-top: 30px; margin-bottom: 20px;">Why Choose FTL Shipping?</h2>
        <div class="min-features" style="margin-bottom: 30px;">
          <div class="min-feature">
            <div class="min-icon"><i class="fas fa-lock"></i></div>
            <h3>Dedicated Security</h3>
            <p>Your cargo is locked and sealed immediately after loading, remaining untouched until arrival, which reduces cargo damage and theft risks.</p>
          </div>
          <div class="min-feature">
            <div class="min-icon"><i class="fas fa-shipping-fast"></i></div>
            <h3>Point-to-Point Speed</h3>
            <p>FTL bypasses regional hub sorting stops, cutting delivery times by up to 48 hours compared to shared LTL transport.</p>
          </div>
          <div class="min-feature">
            <div class="min-icon"><i class="fas fa-truck-moving"></i></div>
            <h3>GPS-Monitored Fleet</h3>
            <p>Vessel containers and truck cargos are monitored continuously via satellite GPS tracking, providing real-time transit alerts.</p>
          </div>
        </div>

        <!-- Cross Border Checkpoint customs operations -->
        <div class="sea-content-card">
          <h2>Cross-Border Land Customs Checkpoint Processing</h2>
          <p style="font-size: 0.95rem; line-height: 1.6; color: #475569; margin-bottom: 15px;">
            Cross-border FTL trucking must clear specific border customs gate stages (e.g. Petrapole, Raxaul):
          </p>
          <div style="background: #f8fafc; padding: 20px; border-radius: 10px; border: 1px solid #e2e8f0; font-size: 0.9rem; color: #475569;">
            <ul style="margin: 0; padding-left: 20px; line-height: 1.8;">
              <li><strong>ICEGATE Filing:</strong> Indian Land Customs border filings are completed electronically prior to vehicle arrival at the border.</li>
              <li><strong>Border Yard Gate-In:</strong> The container truck enters the Land Customs Port (LCP) queue for seal verification and documents checking.</li>
              <li><strong>Custom Seal Audits:</strong> Officers audit the high-security bolt seal numbers, verifying physical matches against the Shipping Bill declarations.</li>
              <li><strong>Clearance & Transshipment:</strong> Once cleared, the truck either crosses the border directly or transships cargo to local vehicles inside the customs yard.</li>
            </ul>
          </div>
        </div>

        <!-- FAQs -->
        <div class="min-faq-sec mt-5">
          <h3 class="mb-3">FTL Cargo FAQ</h3>
          
          <div class="min-faq-item">
            <div class="min-faq-header d-flex justify-content-between align-items-center">
              <span>What is the difference between single axle and multi-axle trucks?</span>
              <i class="fas fa-chevron-down faq-icon"></i>
            </div>
            <div class="min-faq-body mt-2">
              Single axle trucks typically support payloads up to 7.5 tons and are ideal for light, bulky cargo. Multi-axle trucks distribute heavier weights across more axles, supporting up to 15 tons or more of dense machinery and materials.
            </div>
          </div>

          <div class="min-faq-item">
            <div class="min-faq-header d-flex justify-content-between align-items-center">
              <span>Can FTL trucks go directly to Nepal and Bangladesh?</span>
              <i class="fas fa-chevron-down faq-icon"></i>
            </div>
            <div class="min-faq-body mt-2">
              Yes, we coordinate cross-border FTL shipments. Depending on destination gate rules, trucks can either drive directly through or transship their cargo onto a local vehicle inside the border customs yard.
            </div>
          </div>

          <div class="min-faq-item">
            <div class="min-faq-header d-flex justify-content-between align-items-center">
              <span>What happens if the custom seal is broken during transit?</span>
              <i class="fas fa-chevron-down faq-icon"></i>
            </div>
            <div class="min-faq-body mt-2">
              If a seal must be broken for transit customs inspections, customs officers will verify the cargo against the invoice and apply a new custom seal, recording the new number on the shipping documents.
            </div>
          </div>

          <div class="min-faq-item">
            <div class="min-faq-header d-flex justify-content-between align-items-center">
              <span>What is the payload limit for 32ft multi-axle container trucks?</span>
              <i class="fas fa-chevron-down faq-icon"></i>
            </div>
            <div class="min-faq-body mt-2">
              Our 32ft multi-axle closed container fleet can support payloads up to 15,000kg (15 tons). It is ideal for shipping heavy machinery components, iron and steel castings, and copper reels.
            </div>
          </div>
        </div>

        <!-- CTA Section -->
        <div style="background: linear-gradient(135deg, #004d4d, #008080); color: #ffffff; padding: 35px; border-radius: 12px; text-align: center; margin-top: 30px; box-shadow: 0 10px 20px rgba(0, 128, 128, 0.15);">
          <h3 style="font-family: 'Outfit', sans-serif; font-size: 1.8rem; font-weight: 800; margin-bottom: 10px; color: #ffffff;">Ready to Hire a Dedicated Truck?</h3>
          <p style="font-size: 1rem; color: rgba(255,255,255,0.9); max-width: 600px; margin: 0 auto 20px;">
            Secure fleet capacity for your high-volume domestic or cross-border shipping needs.
          </p>
          <a href="{{ route('public.quote') }}" class="btn-quote" style="display: inline-block; padding: 12px 35px; background: #e15f41; color: white; border-radius: 30px; text-decoration: none; font-weight: 700; transition: background 0.2s; box-shadow: 0 4px 10px rgba(225,95,65,0.4);">
            Request FTL Rates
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


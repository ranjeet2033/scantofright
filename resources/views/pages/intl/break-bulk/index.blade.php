@extends('layouts.app')

<!-- 
  SEO TITLE TAG: Break Bulk & Non-Containerized Ocean Shipping | Scan2Freight
  META DESCRIPTION: Professional break bulk cargo forwarding and ocean shipping by Scan2Freight. Details on crane lifts, IMO CSS lashing codes, & W/M calculations. Get a quote!
  SEO KEYWORDS: break bulk cargo shipping India, non-containerized cargo Ludhiana, IMO CSS cargo lashing, heavy lift crane port, freight ton calculation
-->

@section('content')
<main class="minimal-service-page">
  <link rel="stylesheet" href="{{ asset('assets/css/intl-services.css') }}?v={{ file_exists(public_path('assets/css/intl-services.css')) ? filemtime(public_path('assets/css/intl-services.css')) : time() }}">

  <!-- JSON-LD Structured Data (Schemas) -->
  <script type="application/ld+json">
  {
    "@@context": "https://schema.org",
    "@@type": "Service",
    "serviceType": "Break Bulk Cargo Shipping",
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
    "description": "Rigging, crane staging, and vessel stowage for non-containerized breakbulk cargoes such as steel coils, timber, and turbines."
  }
  </script>

  <div class="container">
    <!-- Breadcrumb Section -->
    <div class="min-breadcrumb">
      <a href="{{ route('home') }}">Home</a> &nbsp;/&nbsp; 
      <a href="{{ route('services') }}">Services</a> &nbsp;/&nbsp; 
      <span style="color:#008080;">Break Bulk Overview</span>
    </div>

    <!-- Hero Banner -->
    <div class="min-hero" style="--hero-bg: url('{{ asset('images/sea_freight.webp') }}');">
      <span class="min-tag">Non-Containerized Cargo</span>
      <h1><b>Break Bulk</b> Cargo</h1>
      <p>The complete guide to crane rigging, IMO CSS securement codes, vessel stowage plans, and freight calculations.</p>
    </div>

    <!-- Two Column Layout -->
    <div class="sea-layout">
      
      <!-- Left Column: Sticky Sidebar -->
      <aside class="sea-sidebar">
        <h3>Break Bulk Guide</h3>
        <ul class="sea-sidebar-menu">
          <li class="sea-sidebar-item active">
            <a href="{{ route('break-bulk') }}">
              <i class="fas fa-info-circle"></i> Overview & Guide
            </a>
          </li>
          <li class="sea-sidebar-item">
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
          <h4>Bulk Stowage Booking?</h4>
          <p>Book heavy-lift crane slots, custom vessel holds, or derrick rigs. Consult our cargo engineers.</p>
          <a href="{{ route('public.quote') }}" class="btn-sidebar-quote">Get a Quote</a>
        </div>
      </aside>

      <!-- Right Column: Content Area -->
      <div class="sea-content">
        
        <!-- Overview Card -->
        <div class="sea-content-card">
          <h2>Managing Non-Containerized Maritime Transits</h2>
          <p style="font-size: 0.95rem; line-height: 1.6; color: #475569; margin-bottom: 20px;">
            Break bulk shipping represents the traditional cargo forwarding methodology for oversized commodities that cannot be packed into standard 20ft or 40ft containers. This includes steel plates, heavy coils, machinery parts, timber logs, locomotives, and power grid transformers.
          </p>

          <img src="{{ asset('images/breakbulk_cargo.jpg') }}" alt="Scan2Freight Break Bulk Cargo Shipping & Heavy Lift" style="width: 100%; height: auto; border-radius: 8px; margin-bottom: 20px; box-shadow: 0 5px 15px rgba(0,0,0,0.1);">

          <p style="font-size: 0.95rem; line-height: 1.6; color: #475569; margin-bottom: 0;">
            At Scan2Freight, we orchestrate all port-side rigging, heavy crane bookings, and vessel chartering procedures to guarantee safe stowage during transoceanic shipping.
          </p>
        </div>

        <!-- Typical Break Bulk Commodities Table -->
        <div class="sea-content-card">
          <h2>Common Break Bulk Commodity Requirements</h2>
          <p style="font-size: 0.95rem; line-height: 1.6; color: #475569; margin-bottom: 20px;">
            Explore the specialized handling setups required for core break bulk categories:
          </p>
          <div class="table-responsive" style="overflow-x: auto;">
            <table class="table" style="width: 100%; border-collapse: collapse; font-size: 0.9rem; text-align: left; margin-bottom: 0;">
              <thead>
                <tr style="background: #f1f2f6; border-bottom: 2px solid #e2e8f0; color: #004d4d; font-weight: 700;">
                  <th style="padding: 12px 15px;">Commodity</th>
                  <th style="padding: 12px 15px;">Handling Equipment</th>
                  <th style="padding: 12px 15px;">Lashing & Securing</th>
                  <th style="padding: 12px 15px;">Stowage Location</th>
                </tr>
              </thead>
              <tbody>
                <tr style="border-bottom: 1px solid #e2e8f0;">
                  <td style="padding: 12px 15px; font-weight: 600;">Structural Steel (H-Beams, Plates)</td>
                  <td style="padding: 12px 15px;">Spreader beams, magnets, steel slings</td>
                  <td style="padding: 12px 15px;">Wire ropes, turnbuckles, timber dunnage</td>
                  <td style="padding: 12px 15px;">Under-deck Cargo Hold (dry)</td>
                </tr>
                <tr style="border-bottom: 1px solid #e2e8f0;">
                  <td style="padding: 12px 15px; font-weight: 600;">Hot Rolled Steel Coils</td>
                  <td style="padding: 12px 15px;">C-Hooks, coil lifters, heavy forklifts</td>
                  <td style="padding: 12px 15px;">Timber cradles, steel banding, lashing wires</td>
                  <td style="padding: 12px 15px;">Lower Hold (requires moisture control)</td>
                </tr>
                <tr style="border-bottom: 1px solid #e2e8f0;">
                  <td style="padding: 12px 15px; font-weight: 600;">Industrial Boilers & Generators</td>
                  <td style="padding: 12px 15px;">Heavy-lift floating cranes, multi-shackle rigging</td>
                  <td style="padding: 12px 15px;">Welded stopper clips, high-tensile chains</td>
                  <td style="padding: 12px 15px;">Lower Hold or Weather Deck (under tarp)</td>
                </tr>
                <tr style="border-bottom: 1px solid #e2e8f0;">
                  <td style="padding: 12px 15px; font-weight: 600;">Timber Logs & Lumber Packs</td>
                  <td style="padding: 12px 15px;">Vessel cranes with timber grabs / slings</td>
                  <td style="padding: 12px 15px;">Chain lashings with automatic tensioners</td>
                  <td style="padding: 12px 15px;">Deck stowage (allowable moisture)</td>
                </tr>
              </tbody>
            </table>
          </div>
        </div>

        <!-- Rigging & Port Crane Staging -->
        <div class="sea-content-card" style="border-left: 5px solid #008080;">
          <h2>Port Staging & Heavy Lift Rigging Operations</h2>
          <p style="font-size: 0.95rem; line-height: 1.6; color: #475569; margin-bottom: 15px;">
            Lifting heavy break bulk cargo requires careful load engineering at the terminal quay:
          </p>
          <ul style="padding-left: 20px; font-size: 0.9rem; line-height: 1.7; color: #475569; margin-bottom: 0;">
            <li><strong>Crane Staging:</strong> Coordinating Mobile Harbor Cranes (MHC) or specialized floating sheerleg cranes for single-lift capacities exceeding 100 metric tons.</li>
            <li><strong>Rigging Gear Calculations:</strong> Engineering the lift with certified spreader bars, grommet slings, wire ropes, and high-load shackles to distribute load forces safely.</li>
            <li><strong>Liner Terms:</strong> Clarifying freight terms under **FILO (Free In Liner Out)** or **FLT (Full Liner Terms)** to allocate loading/discharging costs clearly between shippers and carriers.</li>
          </ul>
        </div>

        <!-- Freight Calculations (W/M Rule) -->
        <div class="sea-content-card" style="border-left: 5px solid #008080;">
          <h2>Freight Calculations: The W/M Rule</h2>
          <p style="font-size: 0.95rem; line-height: 1.6; color: #475569; margin-bottom: 15px;">
            Break bulk freight rates are calculated based on the **Weight or Measure (W/M)** rule, where the carrier bills on whichever value yields higher revenue:
          </p>
          <div class="bg-light p-3 rounded mb-0" style="font-family: monospace; font-size: 0.85rem; color: #334155; line-height: 1.5;">
            Example Calculation:<br>
            - Cargo Weight: 15 Metric Tons (MT)<br>
            - Cargo Volume: 32 Cubic Meters (CBM)<br>
            - Rate: $4,500 per Freight Ton (FT)<br>
            Since 32 CBM (Measure) > 15 MT (Weight), the cargo is billed on 32 FT.<br>
            Total Freight Cost = 32 x $4,500 = $1,44,000.
          </div>
        </div>

        <!-- FAQs -->
        <div class="min-faq-sec mt-5">
          <h3 class="mb-3">Break Bulk FAQ</h3>
          
          <div class="min-faq-item">
            <div class="min-faq-header d-flex justify-content-between align-items-center">
              <span>What qualifies as break bulk cargo?</span>
              <i class="fas fa-chevron-down faq-icon"></i>
            </div>
            <div class="min-faq-body mt-2">
              Break bulk refers to cargoes that are shipped loose and loaded individually onto vessels, such as steel plates, lumber, heavy machinery, or vehicles, rather than packed inside standard cargo containers.
            </div>
          </div>

          <div class="min-faq-item">
            <div class="min-faq-header d-flex justify-content-between align-items-center">
              <span>What does FILO stand for in maritime freight?</span>
              <i class="fas fa-chevron-down faq-icon"></i>
            </div>
            <div class="min-faq-body mt-2">
              FILO stands for "Free In Liner Out". This means the shipper pays for cargo loading costs at the origin port, while the carrier pays for discharging costs at the destination port.
            </div>
          </div>
        </div>

        <!-- CTA Section -->
        <div style="background: linear-gradient(135deg, #004d4d, #008080); color: #ffffff; padding: 35px; border-radius: 12px; text-align: center; margin-top: 30px; box-shadow: 0 10px 20px rgba(0, 128, 128, 0.15);">
          <h3 style="font-family: 'Outfit', sans-serif; font-size: 1.8rem; font-weight: 800; margin-bottom: 10px; color: #ffffff;">Planning a Break Bulk Voyage?</h3>
          <p style="font-size: 1rem; color: rgba(255,255,255,0.9); max-width: 600px; margin: 0 auto 20px;">
            Contact our project cargo division to arrange lifting plans.
          </p>
          <a href="{{ route('public.quote') }}" class="btn-quote" style="display: inline-block; padding: 12px 35px; background: #e15f41; color: white; border-radius: 30px; text-decoration: none; font-weight: 700; transition: background 0.2s; box-shadow: 0 4px 10px rgba(225,95,65,0.4);">
            Request Break Bulk Quote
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


@extends('layouts.app')

<!-- 
  SEO TITLE TAG: LCL Ocean Shipping & Consolidation | Scan2Freight
  META DESCRIPTION: Shared container LCL ocean shipping by Scan2Freight. Complete guide on consolidation, CFS staging, and groupage logistics. 
  SEO KEYWORDS: LCL ocean freight India, consolidation cargo, ocean groupage Ludhiana, CFS cargo stuffing, container sharing
-->

@section('content')
<main class="minimal-service-page">
  <link rel="stylesheet" href="{{ asset('assets/css/intl-services.css') }}?v={{ file_exists(public_path('assets/css/intl-services.css')) ? filemtime(public_path('assets/css/intl-services.css')) : time() }}">

  <!-- JSON-LD Structured Data (Schemas) -->
  <script type="application/ld+json">
  {
    "@@context": "https://schema.org",
    "@@type": "Service",
    "serviceType": "LCL Ocean Consolidation Guide",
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
    "description": "Weekly LCL ocean consolidation guides explaining CFS container staging and marine groupage logistics."
  }
  </script>

  <div class="container">
    <!-- Breadcrumb Section -->
    <div class="min-breadcrumb">
      <a href="{{ route('home') }}">Home</a> &nbsp;/&nbsp; 
      <a href="{{ route('services') }}">Services</a> &nbsp;/&nbsp; 
      <a href="{{ route('sea-freight') }}">Sea Freight</a> &nbsp;/&nbsp;
      <span style="color:#008080;">LCL Consolidation</span>
    </div>

    <!-- Hero Banner -->
    <div class="min-hero" style="--hero-bg: url('{{ asset('images/sea_freight.webp') }}');">
      <span class="min-tag" style="background:#e15f41;">Shared Shipping Space</span>
      <h1><b>LCL</b> Ocean Consolidation</h1>
      <p>The complete guide to shared cargo container logistics and CFS stuffing operations.</p>
    </div>

    <!-- Two Column Layout -->
    <div class="sea-layout">
      
      <!-- Left Column: Sticky Sidebar -->
      <aside class="sea-sidebar">
        <h3>Sea Freight Services</h3>
        <ul class="sea-sidebar-menu">
          <li class="sea-sidebar-item">
            <a href="{{ route('sea-freight') }}">
              <i class="fas fa-info-circle"></i> Overview & Guide
            </a>
          </li>
          <li class="sea-sidebar-item">
            <a href="{{ route('sea-freight.fcl') }}">
              <i class="fas fa-ship"></i> FCL Ocean Freight
            </a>
          </li>
          <li class="sea-sidebar-item active">
            <a href="{{ route('sea-freight.lcl') }}">
              <i class="fas fa-cubes"></i> LCL Consolidation
            </a>
          </li>
          <li class="sea-sidebar-item">
            <a href="{{ route('sea-freight.roro-breakbulk') }}">
              <i class="fas fa-anchor"></i> RoRo & Breakbulk
            </a>
          </li>
        </ul>

        <div class="sea-sidebar-cta">
          <h4>Consolidation Inquiries?</h4>
          <p>Contact our groupage team to schedule your shared container space today.</p>
          <a href="{{ route('public.quote') }}" class="btn-sidebar-quote">Contact Us</a>
        </div>
      </aside>

      <!-- Right Column: Content Area -->
      <div class="sea-content">
        
        <!-- Overview Card -->
        <div class="sea-content-card">
          <h2>Less-than-Container Load (LCL) Groupage Logistics</h2>
          <p style="font-size: 0.95rem; line-height: 1.6; color: #475569; margin-bottom: 15px;">
            LCL (Less-than-Container Load) shipping is the ideal solution for enterprises that do not require an entire 20ft or 40ft ocean container. By consolidating boxes, crates, or pallets with cargo from other exporters, capacity is optimized within a shared container unit.
          </p>
          <p style="font-size: 0.95rem; line-height: 1.6; color: #475569; margin-bottom: 0;">
            Scan2Freight manages scheduled consolidation departures from strategic warehouse hubs to major distribution ports worldwide, ensuring that cargo volumes of all sizes receive stable, predictable ocean transit planning.
          </p>
        </div>

        <!-- LCL Staging & CFS Operations -->
        <div class="sea-content-card" style="border-left: 5px solid #008080;">
          <h2>Container Freight Station (CFS) Stuffing Flow</h2>
          <p style="font-size: 0.95rem; line-height: 1.6; color: #475569; margin-bottom: 15px;">
            Since LCL cargo consists of goods from multiple shippers, items undergo dedicated staging at specialized Container Freight Stations (CFS):
          </p>
          <ul style="padding-left: 20px; font-size: 0.9rem; line-height: 1.8; color: #475569; margin-bottom: 0;">
            <li><strong>Cargo Staging:</strong> Individual pallets and crates are delivered to origin CFS hubs.</li>
            <li><strong>Consolidation (Stuffing):</strong> The CFS terminal team groups compatible goods and securely loads them into a shared container.</li>
            <li><strong>Ocean Voyage:</strong> The fully stuffed container travels as a single sealed unit aboard the ocean vessel.</li>
            <li><strong>De-Consolidation (Stripping):</strong> At the destination port, the container is transferred to a destination CFS, where cargo is sorted for individual consignees.</li>
          </ul>
        </div>

        <!-- Palletizing and Packing Guidelines -->
        <div class="sea-content-card">
          <h2>Exporters Packing & Palletizing Standards</h2>
          <p style="font-size: 0.95rem; line-height: 1.6; color: #475569; margin-bottom: 15px;">
            Proper packing limits the risk of shifting and protects goods during marine vessel transits and CFS handling:
          </p>
          <div style="display: grid; grid-template-columns: repeat(auto-fit, minmax(260px, 1fr)); gap: 15px;">
            <div style="background: #f8fafc; padding: 15px; border-radius: 8px; border-top: 3px solid #008080;">
              <strong style="color:#004d4d; font-size:0.95rem;">Wooden Pallet Staging</strong>
              <p style="font-size:0.8rem; color:#64748b; margin-top:5px; line-height:1.4;">Pallets must be fumigated and stamp-verified under ISPM-15 standards to satisfy international quarantine and agricultural regulations.</p>
            </div>
            <div style="background: #f8fafc; padding: 15px; border-radius: 8px; border-top: 3px solid #008080;">
              <strong style="color:#004d4d; font-size:0.95rem;">Shrink Wrapping & Strapping</strong>
              <p style="font-size:0.8rem; color:#64748b; margin-top:5px; line-height:1.4;">Cardboard cartons should be heavy-duty, thoroughly shrink-wrapped, and strapped to pallets to resist humidity and cargo shifts.</p>
            </div>
          </div>
        </div>

        <!-- Key Features of LCL -->
        <h2 style="font-family: 'Outfit', sans-serif; font-size: 1.4rem; font-weight: 800; color: #004d4d; margin-top: 30px; margin-bottom: 20px;">Why Choose LCL Consolidation?</h2>
        <div class="min-features" style="margin-bottom: 30px;">
          <div class="min-feature">
            <div class="min-icon"><i class="fas fa-boxes"></i></div>
            <h3>Optimized Space Utilization</h3>
            <p>Utilize and book strictly the spatial capacity your cargo requires without reserving an entire empty container.</p>
          </div>
          <div class="min-feature">
            <div class="min-icon"><i class="fas fa-calendar-check"></i></div>
            <h3>Consistent Sailings</h3>
            <p>Consolidated containers are aligned with scheduled vessel bookings to maintain reliable transit frequencies.</p>
          </div>
          <div class="min-feature">
            <div class="min-icon"><i class="fas fa-warehouse"></i></div>
            <h3>Secure Consolidating Hubs</h3>
            <p>Packages are meticulously labeled, barcode-scanned, and stacked securely at bonded consolidator warehouses.</p>
          </div>
        </div>

        <!-- FAQs -->
        <div class="min-faq-sec mt-5">
          <h3 class="mb-3">LCL Cargo FAQ</h3>
          
          <div class="min-faq-item">
            <div class="min-faq-header d-flex justify-content-between align-items-center">
              <span>How is LCL cargo protected during transit?</span>
              <i class="fas fa-chevron-down faq-icon"></i>
            </div>
            <div class="min-faq-body mt-2">
              LCL containers are stuffed by experienced warehouse professionals who strategically group compatible items. Exporters are advised to use robust, heavy-duty industrial wooden crating or palletizing to further safeguard their goods during CFS handling.
            </div>
          </div>

          <div class="min-faq-item">
            <div class="min-faq-header d-flex justify-content-between align-items-center">
              <span>What is a Container Freight Station (CFS) facility?</span>
              <i class="fas fa-chevron-down faq-icon"></i>
            </div>
            <div class="min-faq-body mt-2">
              A CFS is a secure warehouse facility specifically designated for the consolidation (stuffing) and de-consolidation (stripping) of LCL cargo before export or after import.
            </div>
          </div>

          <div class="min-faq-item">
            <div class="min-faq-header d-flex justify-content-between align-items-center">
              <span>Are there size limits for LCL boxes?</span>
              <i class="fas fa-chevron-down faq-icon"></i>
            </div>
            <div class="min-faq-body mt-2">
              Yes. Extremely oversized packages that cannot pass through a standard container door or exceed standard internal length limits cannot be loaded as standard LCL, requiring specialized breakbulk or flat rack transport instead.
            </div>
          </div>
        </div>

        <!-- CTA Section -->
        <div style="background: linear-gradient(135deg, #004d4d, #008080); color: #ffffff; padding: 35px; border-radius: 12px; text-align: center; margin-top: 30px; box-shadow: 0 10px 20px rgba(0, 128, 128, 0.15);">
          <h3 style="font-family: 'Outfit', sans-serif; font-size: 1.8rem; font-weight: 800; margin-bottom: 10px; color: #ffffff;">Ready to Book LCL Ocean Cargo?</h3>
          <p style="font-size: 1rem; color: rgba(255,255,255,0.9); max-width: 600px; margin: 0 auto 20px;">
            Secure space in our next consolidated container for reliable global shipping.
          </p>
          <a href="{{ route('public.quote') }}" class="btn-quote" style="display: inline-block; padding: 12px 35px; background: #e15f41; color: white; border-radius: 30px; text-decoration: none; font-weight: 700; transition: background 0.2s; box-shadow: 0 4px 10px rgba(225,95,65,0.4);">
            Book Consolidation Now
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

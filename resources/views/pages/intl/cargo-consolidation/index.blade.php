@extends('layouts.app')

<!-- 
  SEO TITLE TAG: Cargo Consolidation & LCL Groupage India | Scan2Freight
  META DESCRIPTION: Cost-effective cargo consolidation & LCL groupage by Scan2Freight. Custom-bonded warehousing, barcoding, & House B/L releases. Get a quote!
  SEO KEYWORDS: cargo consolidation India, LCL consolidation Ludhiana, bonded warehouse groupage, house bill of lading HBL, master bill of lading MBL
-->

@section('content')
<main class="minimal-service-page">
  <link rel="stylesheet" href="{{ asset('assets/css/intl-services.css') }}?v={{ file_exists(public_path('assets/css/intl-services.css')) ? filemtime(public_path('assets/css/intl-services.css')) : time() }}">

  <!-- JSON-LD Structured Data (Schemas) -->
  <script type="application/ld+json">
  {
    "@@context": "https://schema.org",
    "@@type": "Service",
    "serviceType": "Cargo Consolidation & Groupage",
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
    "description": "Weekly cargo consolidation services combining partial LCL cargo shipments into dedicated container loads at customs-bonded warehouses."
  }
  </script>

  <div class="container">
    <!-- Breadcrumb Section -->
    <div class="min-breadcrumb">
      <a href="{{ route('home') }}">Home</a> &nbsp;/&nbsp; 
      <a href="{{ route('services') }}">Services</a> &nbsp;/&nbsp; 
      <span style="color:#008080;">Consolidation Overview</span>
    </div>

    <!-- Hero Banner -->
    <div class="min-hero" style="--hero-bg: url('{{ asset('images/warehousing.webp') }}');">
      <span class="min-tag">LCL Hubs</span>
      <h1><b>Cargo</b> Consolidation</h1>
      <p>Cost-effective groupage services consolidating smaller shipments into full container loads at custom-bonded facilities.</p>
    </div>

    <!-- Two Column Layout -->
    <div class="sea-layout">
      
      <!-- Left Column: Sticky Sidebar -->
      <aside class="sea-sidebar">
        <h3>Consolidation Modes</h3>
        <ul class="sea-sidebar-menu">
          <li class="sea-sidebar-item active">
            <a href="{{ route('cargo-consolidation') }}">
              <i class="fas fa-info-circle"></i> Overview & Guide
            </a>
          </li>
          <li class="sea-sidebar-item">
            <a href="{{ route('cargo-consolidation.ocean-lcl') }}">
              <i class="fas fa-ship"></i> Ocean LCL Consol
            </a>
          </li>
          <li class="sea-sidebar-item">
            <a href="{{ route('cargo-consolidation.air-consol') }}">
              <i class="fas fa-plane"></i> Air Consolidation
            </a>
          </li>
          <li class="sea-sidebar-item">
            <a href="{{ route('cargo-consolidation.road-groupage') }}">
              <i class="fas fa-truck-loading"></i> Road Groupage / LTL
            </a>
          </li>
        </ul>

        <div class="sea-sidebar-cta">
          <h4>Consolidation Quote?</h4>
          <p>Book space in our next weekly consolidation containers. Get volume discounts.</p>
          <a href="{{ route('public.quote') }}" class="btn-sidebar-quote">Get a Quote</a>
        </div>
      </aside>

      <!-- Right Column: Content Area -->
      <div class="sea-content">
        
        <!-- Overview Card -->
        <div class="sea-content-card">
          <h2>Less-than-Container Load (LCL) Consolidation</h2>
          <p style="font-size: 0.95rem; line-height: 1.6; color: #475569; margin-bottom: 15px;">
            LCL cargo consolidation allows shippers to combine smaller boxes and pallets into single container loads, reducing shipping fees while optimizing cargo space. We manage consolidated cargo receiving, secure warehousing, and destination sorting with utmost precision.
          </p>
          <p style="font-size: 0.95rem; line-height: 1.6; color: #475569; margin-bottom: 0;">
            Ideal for growing e-commerce businesses and B2B traders, our consolidation strategy bypasses the need to pay for full, empty containers, enabling high-frequency shipping cycles without inflated overheads.
          </p>
        </div>

        <!-- Custom-Bonded Warehouses -->
        <div class="sea-content-card">
          <h2>Custom-Bonded Consolidation Warehouses</h2>
          <p style="font-size: 0.95rem; line-height: 1.6; color: #475569; margin-bottom: 15px;">
            We operate custom-bonded facilities at key logistics nodes to ensure secure staging and customs handling:
          </p>
          <ul style="padding-left: 20px; font-size: 0.9rem; line-height: 1.8; color: #475569; margin-bottom: 0;">
            <li><strong>Custom Bonding:</strong> Safe storage of international export cargo before customs clearance and stuffing.</li>
            <li><strong>Fumigation (ISPM-15):</strong> In-house fumigation and stamp verification of wooden pallets and crates to meet international quarantine standards.</li>
            <li><strong>DGR Staging:</strong> Dedicated storage areas for compatible dangerous goods (DGR) cargo classes.</li>
          </ul>
        </div>

        <!-- HBL vs MBL Documentation -->
        <div class="sea-content-card" style="border-left: 5px solid #008080;">
          <h2>House Bill of Lading (HBL) vs Master Bill of Lading (MBL)</h2>
          <p style="font-size: 0.95rem; line-height: 1.6; color: #475569; margin-bottom: 15px;">
            Consolidated shipping involves two distinct layers of transport documentation:
          </p>
          <ul style="padding-left: 20px; font-size: 0.9rem; line-height: 1.7; color: #475569; margin-bottom: 0;">
            <li><strong>House Bill of Lading (HBL):</strong> Issued by us (the freight forwarder) to each individual shipper. It details the specific cargo items, weights, and values of your shipment.</li>
            <li><strong>Master Bill of Lading (MBL):</strong> Issued by the ocean carrier to us. It covers the full container box, listing the consolidator as the shipper.</li>
            <li><strong>Delivery Orders:</strong> We release individual Delivery Orders (D/O) at destination CFS ports so buyers can collect their specific packages.</li>
          </ul>
        </div>

        <!-- FAQs -->
        <div class="min-faq-sec mt-5">
          <h3 class="mb-3">Consolidation FAQ</h3>
          
          <div class="min-faq-item">
            <div class="min-faq-header d-flex justify-content-between align-items-center">
              <span>What happens if another shipper's cargo gets delayed?</span>
              <i class="fas fa-chevron-down faq-icon"></i>
            </div>
            <div class="min-faq-body mt-2">
              We strictly enforce documentation cutoff times. If a partner shipper misses the deadline, their cargo rolls to the next week; the main container ships as scheduled.
            </div>
          </div>

          
        </div>

        <!-- CTA Section -->
        <div style="background: linear-gradient(135deg, #004d4d, #008080); color: #ffffff; padding: 35px; border-radius: 12px; text-align: center; margin-top: 30px; box-shadow: 0 10px 20px rgba(0, 128, 128, 0.15);">
          <h3 style="font-family: 'Outfit', sans-serif; font-size: 1.8rem; font-weight: 800; margin-bottom: 10px; color: #ffffff;">Need Cargo Consolidation Slots?</h3>
          <p style="font-size: 1rem; color: rgba(255,255,255,0.9); max-width: 600px; margin: 0 auto 20px;">
            Book partial load slots in our scheduled weekly consolidation containers and reduce your shipping costs.
          </p>
          <a href="{{ route('public.quote') }}" class="btn-quote" style="display: inline-block; padding: 12px 35px; background: #e15f41; color: white; border-radius: 30px; text-decoration: none; font-weight: 700; transition: background 0.2s; box-shadow: 0 4px 10px rgba(225,95,65,0.4);">
            Book Consolidation Slot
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


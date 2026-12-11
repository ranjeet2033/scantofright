@extends('layouts.app')

<!-- 
  SEO TITLE TAG: Out of Gauge (OOG) & Oversized Cargo Shipping | Scan2Freight
  META DESCRIPTION: Professional Out-of-Gauge (OOG) cargo forwarding by Scan2Freight. Flat-racks, open-tops, route clearances, & oversized permits. Get a quote!
  SEO KEYWORDS: OOG cargo shipping India, out of gauge logistics Ludhiana, flat rack container cargo, open top container tarp, oversized road permits
-->

@section('content')
<main class="minimal-service-page">
  <link rel="stylesheet" href="{{ asset('assets/css/intl-services.css') }}?v={{ file_exists(public_path('assets/css/intl-services.css')) ? filemtime(public_path('assets/css/intl-services.css')) : time() }}">

  <!-- JSON-LD Structured Data (Schemas) -->
  <script type="application/ld+json">
  {
    "@@context": "https://schema.org",
    "@@type": "Service",
    "serviceType": "OOG Cargo Logistics",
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
    "description": "Over-width and over-height cargo logistics utilizing open-top, flat-rack containers, and multi-axle trailers with route survey clearances."
  }
  </script>

  <div class="container">
    <!-- Breadcrumb Section -->
    <div class="min-breadcrumb">
      <a href="{{ route('home') }}">Home</a> &nbsp;/&nbsp; 
      <a href="{{ route('services') }}">Services</a> &nbsp;/&nbsp; 
      <span style="color:#008080;">OOG Cargo Overview</span>
    </div>

    <!-- Hero Banner -->
    <div class="min-hero" style="--hero-bg: url('{{ asset('images/sea_freight.webp') }}');">
      <span class="min-tag">Oversized Logistics</span>
      <h1><b>OOG</b> Cargo</h1>
      <p>The complete guide to Flat-Rack containers, Open-Top containers, heavy road drayage, and route surveys.</p>
    </div>

    <!-- Two Column Layout -->
    <div class="sea-layout">
      
      <!-- Left Column: Sticky Sidebar -->
      <aside class="sea-sidebar">
        <h3>OOG Cargo Guide</h3>
        <ul class="sea-sidebar-menu">
          <li class="sea-sidebar-item active">
            <a href="{{ route('oog-cargo') }}">
              <i class="fas fa-info-circle"></i> Overview & Guide
            </a>
          </li>
          <li class="sea-sidebar-item">
            <a href="{{ route('oog-cargo.containers') }}">
              <i class="fas fa-box"></i> Flat-Racks & Open-Tops
            </a>
          </li>
          <li class="sea-sidebar-item">
            <a href="{{ route('oog-cargo.drayage') }}">
              <i class="fas fa-truck-moving"></i> Heavy Drayage
            </a>
          </li>
        </ul>

        <div class="sea-sidebar-cta">
          <h4>OOG Space Booking?</h4>
          <p>Book open-tops, flat-racks, or lowboy trailers. Consult our project engineering desk.</p>
          <a href="{{ route('public.quote') }}" class="btn-sidebar-quote">Get a Quote</a>
        </div>
      </aside>

      <!-- Right Column: Content Area -->
      <div class="sea-content">
        
        <!-- Overview Card -->
        <div class="sea-content-card">
          <h2>Out of Gauge (OOG) Logistics</h2>
          <p style="font-size: 0.95rem; line-height: 1.6; color: #475569; margin-bottom: 15px;">
            OOG cargo refers to any shipment that exceeds the internal dimensions of standard 20ft or 40ft dry van containers. This includes tall machinery, wide fabrications, and long structural components.
          </p>
          <p style="font-size: 0.95rem; line-height: 1.6; color: #475569; margin-bottom: 0;">
            At Scan2Freight, we manage OOG transport across container vessels and highways. We secure specialized container spaces, plan securement lashing, and coordinate route permits.
          </p>
        </div>

        <!-- Key OOG Container Types -->
        <div class="sea-content-card">
          <h2>Core OOG Container Fleet</h2>
          <p style="font-size: 0.95rem; line-height: 1.6; color: #475569; margin-bottom: 20px;">
            Select the correct container type based on your cargo's dimensional overflow:
          </p>
          <div class="table-responsive" style="overflow-x: auto;">
            <table class="table" style="width: 100%; border-collapse: collapse; font-size: 0.9rem; text-align: left; margin-bottom: 0;">
              <thead>
                <tr style="background: #f1f2f6; border-bottom: 2px solid #e2e8f0; color: #004d4d; font-weight: 700;">
                  <th style="padding: 12px 15px;">Container Type</th>
                  <th style="padding: 12px 15px;">Overflow Direction</th>
                  <th style="padding: 12px 15px;">Typical Cargo</th>
                  <th style="padding: 12px 15px;">Securement Gear</th>
                </tr>
              </thead>
              <tbody>
                <tr style="border-bottom: 1px solid #e2e8f0;">
                  <td style="padding: 12px 15px; font-weight: 600;">Open-Top Container</td>
                  <td style="padding: 12px 15px; color: #008080; font-weight: 600;">Over-height</td>
                  <td style="padding: 12px 15px;">Boilers, sheet metal rolls, glass sheets</td>
                  <td style="padding: 12px 15px;">TIR cables, removable canvas tarpaulins</td>
                </tr>
                <tr style="border-bottom: 1px solid #e2e8f0;">
                  <td style="padding: 12px 15px; font-weight: 600;">Flat-Rack Container</td>
                  <td style="padding: 12px 15px; color: #008080; font-weight: 600;">Over-width / Over-height</td>
                  <td style="padding: 12px 15px;">Yachts, industrial engines, tractors</td>
                  <td style="padding: 12px 15px;">Collapsible end walls, side stanchions, lashing belts</td>
                </tr>
              </tbody>
            </table>
          </div>
        </div>

        <!-- FAQs -->
        <div class="min-faq-sec mt-5">
          <h3 class="mb-3">OOG Cargo FAQ</h3>
          
          <div class="min-faq-item">
            <div class="min-faq-header d-flex justify-content-between align-items-center">
              <span>What qualifies as Out of Gauge (OOG) cargo?</span>
              <i class="fas fa-chevron-down faq-icon"></i>
            </div>
            <div class="min-faq-body mt-2">
              Any cargo that cannot fit into a standard 20ft or 40ft dry container due to its excessive height, width, or length, requiring specialized containers like Flat-Racks or Open-Tops.
            </div>
          </div>

          
        </div>

        <!-- CTA Section -->
        <div style="background: linear-gradient(135deg, #004d4d, #008080); color: #ffffff; padding: 35px; border-radius: 12px; text-align: center; margin-top: 30px; box-shadow: 0 10px 20px rgba(0, 128, 128, 0.15);">
          <h3 style="font-family: 'Outfit', sans-serif; font-size: 1.8rem; font-weight: 800; margin-bottom: 10px; color: #ffffff;">Need OOG Container Space?</h3>
          <p style="font-size: 1rem; color: rgba(255,255,255,0.9); max-width: 600px; margin: 0 auto 20px;">
            Book Open-Top or Flat-Rack container slots for your oversized cargo transits.
          </p>
          <a href="{{ route('public.quote') }}" class="btn-quote" style="display: inline-block; padding: 12px 35px; background: #e15f41; color: white; border-radius: 30px; text-decoration: none; font-weight: 700; transition: background 0.2s; box-shadow: 0 4px 10px rgba(225,95,65,0.4);">
            Request OOG Quote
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


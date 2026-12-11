@extends('layouts.app')

<!-- 
  SEO TITLE TAG: Sea-Air Combined Freight & Transshipment Hubs | Scan2Freight
  META DESCRIPTION: Optimized Sea-Air combined shipping by Scan2Freight. Details on Singapore & Dubai transshipment hubs, ULD cargo staging, & costs. Get rates!
  SEO KEYWORDS: sea air freight India, combined sea air logistics, Dubai airport transshipment, Singapore seaport air corridor, ULD loading under customs bond
-->

@section('content')
<main class="minimal-service-page">
  <link rel="stylesheet" href="{{ asset('assets/css/intl-services.css') }}?v={{ file_exists(public_path('assets/css/intl-services.css')) ? filemtime(public_path('assets/css/intl-services.css')) : time() }}">

  <!-- JSON-LD Structured Data (Schemas) -->
  <script type="application/ld+json">
  {
    "@@context": "https://schema.org",
    "@@type": "Service",
    "serviceType": "Sea-Air Combined Freight Services",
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
    "description": "Hybrid Sea-Air transport forwarding combining ocean cost-efficiency with high-speed air cargo delivery via major transit hubs."
  }
  </script>

  <div class="container">
    <!-- Breadcrumb Section -->
    <div class="min-breadcrumb">
      <a href="{{ route('home') }}">Home</a> &nbsp;/&nbsp; 
      <a href="{{ route('services') }}">Services</a> &nbsp;/&nbsp; 
      <a href="{{ route('multimodal-transport') }}">Multimodal</a> &nbsp;/&nbsp;
      <span style="color:#008080;">Sea-Air Services</span>
    </div>

    <!-- Hero Banner -->
    <div class="min-hero" style="--hero-bg: url('{{ asset('images/ground_transport.webp') }}');">
      <span class="min-tag" style="background:#e15f41;">Hybrid Transit</span>
      <h1><b>Sea-Air</b> Services</h1>
      <p>Combine the economy of ocean freight with the speed of air cargo via top global transshipment hubs.</p>
    </div>

    <!-- Two Column Layout -->
    <div class="sea-layout">
      
      <!-- Left Column: Sticky Sidebar -->
      <aside class="sea-sidebar">
        <h3>Multimodal Services</h3>
        <ul class="sea-sidebar-menu">
          <li class="sea-sidebar-item">
            <a href="{{ route('multimodal-transport') }}">
              <i class="fas fa-info-circle"></i> Overview & Guide
            </a>
          </li>
          <li class="sea-sidebar-item active">
            <a href="{{ route('multimodal-transport.sea-air') }}">
              <i class="fas fa-plane-departure"></i> Sea-Air Services
            </a>
          </li>
          <li class="sea-sidebar-item">
            <a href="{{ route('multimodal-transport.rail-road') }}">
              <i class="fas fa-truck-moving"></i> Rail-Road Intermodal
            </a>
          </li>
          <li class="sea-sidebar-item">
            <a href="{{ route('multimodal-transport.sea-rail') }}">
              <i class="fas fa-train"></i> Sea-Rail Staging
            </a>
          </li>
        </ul>

        <div class="sea-sidebar-cta">
          <h4>Sea-Air Rates?</h4>
          <p>Book hybrid space in our next weekly scheduled departures. Save up to 40% on air cargo.</p>
          <a href="{{ route('public.quote') }}" class="btn-sidebar-quote">Get a Quote</a>
        </div>
      </aside>

      <!-- Right Column: Content Area -->
      <div class="sea-content">
        
        <!-- Overview Card -->
        <div class="sea-content-card">
          <h2>Hybrid Sea-Air Logistics</h2>
          <p style="font-size: 0.95rem; line-height: 1.6; color: #475569; margin-bottom: 15px;">
            Sea-Air shipping is a hybrid logistics model designed to bridge the gap between slow ocean freight and expensive air cargo. Cargo is loaded into ocean containers at origin and shipped to a gateway transshipment hub.
          </p>
          <p style="font-size: 0.95rem; line-height: 1.6; color: #475569; margin-bottom: 0;">
            At the transit hub, containers are cleared under customs transit bonds, destuffed, and repacked into Unit Load Devices (ULD air pallets) to be flown to the final destination.
          </p>
        </div>

        <!-- Global Transshipment Hubs Table -->
        <div class="sea-content-card">
          <h2>Core Sea-Air Transshipment Hubs & Routes</h2>
          <p style="font-size: 0.95rem; line-height: 1.6; color: #475569; margin-bottom: 20px;">
            We coordinate cargo transfers through major global airport-seaport transit corridors:
          </p>
          <div class="table-responsive" style="overflow-x: auto;">
            <table class="table" style="width: 100%; border-collapse: collapse; font-size: 0.9rem; text-align: left; margin-bottom: 0;">
              <thead>
                <tr style="background: #f1f2f6; border-bottom: 2px solid #e2e8f0; color: #004d4d; font-weight: 700;">
                  <th style="padding: 12px 15px;">Transit Hub</th>
                  <th style="padding: 12px 15px;">Ocean Leg</th>
                  <th style="padding: 12px 15px;">Air Leg</th>
                  <th style="padding: 12px 15px;">Avg. Combined Transit</th>
                </tr>
              </thead>
              <tbody>
                <tr style="border-bottom: 1px solid #e2e8f0;">
                  <td style="padding: 12px 15px; font-weight: 600;">Dubai (Jebel Ali / DXB)</td>
                  <td style="padding: 12px 15px;">India/Asia to Jebel Ali Port</td>
                  <td style="padding: 12px 15px;">DXB Airport to Europe / Americas</td>
                  <td style="padding: 12px 15px; color: #e15f41; font-weight: 600;">13 - 17 Days</td>
                </tr>
                <tr style="border-bottom: 1px solid #e2e8f0;">
                  <td style="padding: 12px 15px; font-weight: 600;">Singapore (PSA / Changi)</td>
                  <td style="padding: 12px 15px;">India/Vietnam to Singapore Port</td>
                  <td style="padding: 12px 15px;">Changi to USA / Oceania</td>
                  <td style="padding: 12px 15px; color: #e15f41; font-weight: 600;">12 - 15 Days</td>
                </tr>
                <tr style="border-bottom: 1px solid #e2e8f0;">
                  <td style="padding: 12px 15px; font-weight: 600;">Colombo (SLPA / CMB)</td>
                  <td style="padding: 12px 15px;">Bangladesh/India to Colombo Port</td>
                  <td style="padding: 12px 15px;">CMB Airport to Europe / Middle East</td>
                  <td style="padding: 12px 15px; color: #e15f41; font-weight: 600;">8 - 11 Days</td>
                </tr>
              </tbody>
            </table>
          </div>
        </div>

        <!-- ULD Staging under Customs Bond -->
        <div class="sea-content-card" style="border-left: 5px solid #008080;">
          <h2>ULD Staging & Air Transshipment mechanics</h2>
          <p style="font-size: 0.95rem; line-height: 1.6; color: #475569; margin-bottom: 15px;">
            Maintaining rapid transit speed during the ocean-to-air transfer requires specialized airport cargo terminal procedures:
          </p>
          <ul style="padding-left: 20px; font-size: 0.9rem; line-height: 1.7; color: #475569; margin-bottom: 0;">
            <li><strong>Cross-Docking under Bond:</strong> Containers are transferred from the seaport straight to the airport free-zone terminal under customs transit bonds, bypassing domestic duties.</li>
            <li><strong>ULD Staging:</strong> Cargo is unpacked, checked for weight restrictions, and built onto Unit Load Device (ULD) air pallets or contoured containers.</li>
            <li><strong>Airline Load Release:</strong> Pre-cleared cargo manifest profiles are sent ahead to airlines to ensure immediate loading onto flights.</li>
          </ul>
        </div>

        <!-- FAQs -->
        <div class="min-faq-sec mt-5">
          <h3 class="mb-3">Sea-Air FAQ</h3>
          
          <div class="min-faq-item">
            <div class="min-faq-header d-flex justify-content-between align-items-center">
              <span>What is a Unit Load Device (ULD)?</span>
              <i class="fas fa-chevron-down faq-icon"></i>
            </div>
            <div class="min-faq-body mt-2">
              A ULD is a specialized aluminum pallet or container used to bundle air cargo together so it can be safely locked inside passenger and freighter aircraft cargo bays.
            </div>
          </div>

          <div class="min-faq-item">
            <div class="min-faq-header d-flex justify-content-between align-items-center">
              <span>How does Sea-Air cargo clear customs at the transit hub?</span>
              <i class="fas fa-chevron-down faq-icon"></i>
            </div>
            <div class="min-faq-body mt-2">
              The cargo does not enter the commercial market of the transit country. It is moved between the seaport and the airport inside a customs-bonded truck under a transit manifest, bypassing import duties.
            </div>
          </div>

          <div class="min-faq-item">
            <div class="min-faq-header d-flex justify-content-between align-items-center">
              <span>Is Sea-Air shipping suitable for hazardous cargo?</span>
              <i class="fas fa-chevron-down faq-icon"></i>
            </div>
            <div class="min-faq-body mt-2">
              It is highly restricted. While ocean shipping allows many hazardous materials, air shipping rules (IATA DGR regulations) are extremely strict. Cargo must be compliant with airline regulations.
            </div>
          </div>
        </div>

        <!-- CTA Section -->
        <div style="background: linear-gradient(135deg, #004d4d, #008080); color: #ffffff; padding: 35px; border-radius: 12px; text-align: center; margin-top: 30px; box-shadow: 0 10px 20px rgba(0, 128, 128, 0.15);">
          <h3 style="font-family: 'Outfit', sans-serif; font-size: 1.8rem; font-weight: 800; margin-bottom: 10px; color: #ffffff;">Planning a Sea-Air Shipment?</h3>
          <p style="font-size: 1rem; color: rgba(255,255,255,0.9); max-width: 600px; margin: 0 auto 20px;">
            Book space on our weekly hybrid routes and cut your air freight bills by up to 40%.
          </p>
          <a href="{{ route('public.quote') }}" class="btn-quote" style="display: inline-block; padding: 12px 35px; background: #e15f41; color: white; border-radius: 30px; text-decoration: none; font-weight: 700; transition: background 0.2s; box-shadow: 0 4px 10px rgba(225,95,65,0.4);">
            Get Sea-Air Rates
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


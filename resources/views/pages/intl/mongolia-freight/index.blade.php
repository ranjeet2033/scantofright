@extends('layouts.app')

<!-- 
  SEO TITLE TAG: Mongolia Consignment & Multimodal Freight India | Scan2Freight
  META DESCRIPTION: Professional sea-to-rail transit logistics to landlocked Mongolia by Scan2Freight. Details on Tianjin rail, Erenhot, & Ulaanbaatar. Get a quote!
  SEO KEYWORDS: Mongolia consignment, sea to rail freight Mongolia, Tianjin to Ulaanbaatar railway, Erenhot border clearance, Zamyn-Uud customs
-->

@section('content')
<main class="minimal-service-page">
  <link rel="stylesheet" href="{{ asset('assets/css/intl-services.css') }}?v={{ file_exists(public_path('assets/css/intl-services.css')) ? filemtime(public_path('assets/css/intl-services.css')) : time() }}">

  <!-- JSON-LD Structured Data (Schemas) -->
  <script type="application/ld+json">
  {
    "@@context": "https://schema.org",
    "@@type": "Service",
    "serviceType": "Mongolia Multimodal Freight",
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
    "areaServed": "Mongolia",
    "description": "Multimodal sea-to-rail freight services routing containerized cargo via Tianjin Port and Erenhot/Zamyn-Uud border crossings to Ulaanbaatar."
  }
  </script>

  <div class="container">
    <!-- Breadcrumb Section -->
    <div class="min-breadcrumb">
      <a href="{{ route('home') }}">Home</a> &nbsp;/&nbsp; 
      <a href="{{ route('services') }}">Services</a> &nbsp;/&nbsp; 
      <span style="color:#008080;">Mongolia Consignment Overview</span>
    </div>

    <!-- Hero Banner -->
    <div class="min-hero" style="--hero-bg: url('{{ asset('images/ground_transport.webp') }}');">
      <span class="min-tag">Multimodal Transit</span>
      <h1><b>Mongolia</b> Consignment</h1>
      <p>The complete guide to sea-to-rail multimodal corridors, gauge transitions, and Ulaanbaatar dry port distribution.</p>
    </div>

    <!-- Two Column Layout -->
    <div class="sea-layout">
      
      <!-- Left Column: Sticky Sidebar -->
      <aside class="sea-sidebar">
        <h3>Mongolia Guide</h3>
        <ul class="sea-sidebar-menu">
          <li class="sea-sidebar-item active">
            <a href="{{ route('mongolia-freight') }}">
              <i class="fas fa-info-circle"></i> Overview & Guide
            </a>
          </li>
          <li class="sea-sidebar-item">
            <a href="{{ route('mongolia-freight.tianjin') }}">
              <i class="fas fa-train"></i> Tianjin Rail Corridor
            </a>
          </li>
          <li class="sea-sidebar-item">
            <a href="{{ route('mongolia-freight.border') }}">
              <i class="fas fa-file-contract"></i> Border Clearance
            </a>
          </li>
          <li class="sea-sidebar-item">
            <a href="{{ route('mongolia-freight.dry-port') }}">
              <i class="fas fa-warehouse"></i> Dry Port Distribution
            </a>
          </li>
        </ul>

        <div class="sea-sidebar-cta">
          <h4>Mongolia Booking?</h4>
          <p>Book sea-to-rail block train space or coordinate Erenhot border customs. Consult our East Asia trade desk.</p>
          <a href="{{ route('public.quote') }}" class="btn-sidebar-quote">Get a Quote</a>
        </div>
      </aside>

      <!-- Right Column: Content Area -->
      <div class="sea-content">
        
        <!-- Overview Card -->
        <div class="sea-content-card">
          <h2>Multimodal Sea-to-Rail Freight to Mongolia</h2>
          <p style="font-size: 0.95rem; line-height: 1.6; color: #475569; margin-bottom: 15px;">
            Shipping to landlocked Mongolia requires multimodal coordination. The primary routing begins with ocean freight arrivals at the Port of Tianjin (Xingang), China, followed by block train rail transport northbound across the border to Ulaanbaatar.
          </p>
          <p style="font-size: 0.95rem; line-height: 1.6; color: #475569; margin-bottom: 0;">
            At Scan2Freight, we manage the entire corridor: ocean transport, Chinese rail transit clearances, and Mongolian customs declarations at the border.
          </p>
        </div>

        <!-- Seaports Directory Card -->
        <div class="sea-content-card" style="border-left: 5px solid #008080;">
          <h2>Maritime Seaports Directory</h2>
          <p style="font-size: 0.95rem; line-height: 1.6; color: #475569; margin-bottom: 15px;">
            We operate sea-to-rail transit hubs across major North East Asian ports:
          </p>
          <ul style="padding-left: 20px; font-size: 0.9rem; line-height: 1.8; color: #475569; margin-bottom: 0;">
            <li><strong>Port of Tianjin (Xingang, China):</strong> The primary sea gateway. We operate a dedicated transit transshipment terminal inside the Xingang port yard, expediting loading onto block trains.</li>
            <li><strong>Port of Qingdao (China):</strong> Secondary gateway, utilized when Tianjin rail yards experience rail wagon shortages or winter congestion.</li>
            <li><strong>Port of Dalian (China):</strong> Heavy project cargo gateway, frequently utilized for mining machinery bound for Southern Gobi and Eastern Mongolian mining sites.</li>
            <li><strong>Port of Vladivostok (Russia):</strong> Northern maritime route, linking North Pacific cargo to the Trans-Siberian Railway directly into Ulaanbaatar from Russia.</li>
          </ul>
        </div>

        <!-- Airports Directory Card -->
        <div class="sea-content-card">
          <h2>International Airports Directory</h2>
          <p style="font-size: 0.95rem; line-height: 1.6; color: #475569; margin-bottom: 15px;">
            For high-value or time-sensitive cargo, we route air freight via key hub airports:
          </p>
          <ul style="padding-left: 20px; font-size: 0.9rem; line-height: 1.8; color: #475569; margin-bottom: 0;">
            <li><strong>Chinggis Khaan International (UBN, Ulaanbaatar):</strong> Mongolia's primary international airport terminal, equipped with cargo handling areas for wide-body freighters.</li>
            <li><strong>Beijing Capital (PEK) & Daxing (PKX) (Beijing, China):</strong> Key transit airports. Air cargo is consolidated here before final short-haul flight legs to Ulaanbaatar.</li>
            <li><strong>Seoul Incheon International (ICN, South Korea):</strong> The largest East Asian air transit center, linking global flights directly to Ulaanbaatar cargo routes.</li>
          </ul>
        </div>

        <!-- Corridor Operational facts -->
        <div class="sea-content-card" style="border-left: 5px solid #e15f41;">
          <h2>Key Corridor Operations</h2>
          <p style="font-size: 0.95rem; line-height: 1.6; color: #475569; margin-bottom: 15px;">
            Transit logs along this overland route are characterized by specific technical steps:
          </p>
          <ul style="padding-left: 20px; font-size: 0.9rem; line-height: 1.7; color: #475569; margin-bottom: 0;">
            <li><strong>Port Transfer:</strong> Unloading containers at Tianjin and shifting them onto rail wagons under Chinese transit custom bonds.</li>
            <li><strong>Gauge Changing:</strong> Transitioning container boxes between standard rail tracks (China) and broad-gauge tracks (Mongolia) at the border.</li>
            <li><strong>Dry Port Customs:</strong> Final destination cargo deconsolidation and import customs release at Ulaanbaatar terminal stations.</li>
          </ul>
        </div>

        <!-- FAQs -->
        <div class="min-faq-sec mt-5">
          <h3 class="mb-3">Mongolia Freight FAQ</h3>
          
          <div class="min-faq-item">
            <div class="min-faq-header d-flex justify-content-between align-items-center">
              <span>Why is Tianjin used as the port of entry?</span>
              <i class="fas fa-chevron-down faq-icon"></i>
            </div>
            <div class="min-faq-body mt-2">
              Tianjin Xingang is the nearest and most cost-effective seaport gateway linking global ocean freight routes directly to the Trans-Mongolian Railway corridor.
            </div>
          </div>

          <div class="min-faq-item">
            <div class="min-faq-header d-flex justify-content-between align-items-center">
              <span>What is rail gauge changing?</span>
              <i class="fas fa-chevron-down faq-icon"></i>
            </div>
            <div class="min-faq-body mt-2">
              China uses standard-gauge tracks (1435mm) while Mongolia uses broad-gauge tracks (1520mm). Container boxes must be lifted by crane from Chinese rail cars and loaded onto Mongolian wagons at the border.
            </div>
          </div>
        </div>

        <!-- CTA Section -->
        <div style="background: linear-gradient(135deg, #004d4d, #008080); color: #ffffff; padding: 35px; border-radius: 12px; text-align: center; margin-top: 30px; box-shadow: 0 10px 20px rgba(0, 128, 128, 0.15);">
          <h3 style="font-family: 'Outfit', sans-serif; font-size: 1.8rem; font-weight: 800; margin-bottom: 10px; color: #ffffff;">Planning a Mongolia Consignment?</h3>
          <p style="font-size: 1rem; color: rgba(255,255,255,0.9); max-width: 600px; margin: 0 auto 20px;">
            Secure block train wagon bookings and coordinate Chinese transit clearances today.
          </p>
          <a href="{{ route('public.quote') }}" class="btn-quote" style="display: inline-block; padding: 12px 35px; background: #e15f41; color: white; border-radius: 30px; text-decoration: none; font-weight: 700; transition: background 0.2s; box-shadow: 0 4px 10px rgba(225,95,65,0.4);">
            Request Mongolia Rates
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


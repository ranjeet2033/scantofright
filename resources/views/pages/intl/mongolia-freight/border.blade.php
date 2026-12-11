@extends('layouts.app')

<!-- 
  SEO TITLE TAG: Erenhot & Zamyn-Uud Border Clearance | Scan2Freight
  META DESCRIPTION: Professional border clearance & rail gauge transitions at Erenhot / Zamyn-Uud by Scan2Freight. Customs audits & transit manifest filings. Get a quote!
  SEO KEYWORDS: Erenhot Zamyn-Uud customs, rail gauge changing Mongolia, China Mongolia border rail, border transit manifest, customs documentation
-->

@section('content')
<main class="minimal-service-page">
  <link rel="stylesheet" href="{{ asset('assets/css/intl-services.css') }}?v={{ file_exists(public_path('assets/css/intl-services.css')) ? filemtime(public_path('assets/css/intl-services.css')) : time() }}">

  <!-- JSON-LD Structured Data (Schemas) -->
  <script type="application/ld+json">
  {
    "@@context": "https://schema.org",
    "@@type": "Service",
    "serviceType": "Mongolia Border Clearance",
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
    "description": "Rail gauge changes and import border customs clearance services at Erenhot and Zamyn-Uud."
  }
  </script>

  <div class="container">
    <!-- Breadcrumb Section -->
    <div class="min-breadcrumb">
      <a href="{{ route('home') }}">Home</a> &nbsp;/&nbsp; 
      <a href="{{ route('services') }}">Services</a> &nbsp;/&nbsp; 
      <a href="{{ route('mongolia-freight') }}">Mongolia Freight</a> &nbsp;/&nbsp;
      <span style="color:#008080;">Border Clearance</span>
    </div>

    <!-- Hero Banner -->
    <div class="min-hero" style="--hero-bg: url('{{ asset('images/ground_transport.webp') }}');">
      <span class="min-tag" style="background:#e15f41;">Border Gate</span>
      <h1><b>Erenhot &amp; Zamyn-Uud</b></h1>
      <p>Technical rail gauge transitions and joint customs operations at the China-Mongolia border.</p>
    </div>

    <!-- Two Column Layout -->
    <div class="sea-layout">
      
      <!-- Left Column: Sticky Sidebar -->
      <aside class="sea-sidebar">
        <h3>Mongolia Guide</h3>
        <ul class="sea-sidebar-menu">
          <li class="sea-sidebar-item">
            <a href="{{ route('mongolia-freight') }}">
              <i class="fas fa-info-circle"></i> Overview & Guide
            </a>
          </li>
          <li class="sea-sidebar-item">
            <a href="{{ route('mongolia-freight.tianjin') }}">
              <i class="fas fa-train"></i> Tianjin Rail Corridor
            </a>
          </li>
          <li class="sea-sidebar-item active">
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
          <h4>Border Clearance?</h4>
          <p>Get assistance with border customs declarations or gauge change schedules. Consult our compliance desk.</p>
          <a href="{{ route('public.quote') }}" class="btn-sidebar-quote">Get a Quote</a>
        </div>
      </aside>

      <!-- Right Column: Content Area -->
      <div class="sea-content">
        
        <!-- Overview Card -->
        <div class="sea-content-card">
          <h2>The China-Mongolia Border Crossing</h2>
          <p style="font-size: 0.95rem; line-height: 1.6; color: #475569; margin-bottom: 15px;">
            The Erenhot (China) and Zamyn-Uud (Mongolia) border junction is the main railway link on the Trans-Mongolian line. All cargo container trains traveling to Ulaanbaatar pass through this key gateway.
          </p>
          <p style="font-size: 0.95rem; line-height: 1.6; color: #475569; margin-bottom: 0;">
            Because the two countries use different rail gauge systems, specialized transfer and customs documentation are required to keep cargo moving without delay.
          </p>
        </div>

        <!-- Rail Gauge Transitions -->
        <div class="sea-content-card" style="border-left: 5px solid #008080;">
          <h2>Rail Gauge Transitions & Crane Operations</h2>
          <p style="font-size: 0.95rem; line-height: 1.6; color: #475569; margin-bottom: 15px;">
            Overcoming rail track differences is a key part of the logistics process:
          </p>
          <ul style="padding-left: 20px; font-size: 0.9rem; line-height: 1.7; color: #475569; margin-bottom: 0;">
            <li><strong>Track Differences:</strong> Chinese rail lines use standard-gauge tracks (1,435 mm), while Mongolian rail lines use broad-gauge tracks (1,520 mm).</li>
            <li><strong>Container Transfers:</strong> Containers are lifted by heavy gantry cranes from Chinese rail cars and loaded onto broad-gauge Mongolian wagons at Erenhot/Zamyn-Uud terminal yards.</li>
          </ul>
        </div>

        <!-- FAQs -->
        <div class="min-faq-sec mt-5">
          <h3 class="mb-3">Border FAQ</h3>
          
          <div class="min-faq-item">
            <div class="min-faq-header d-flex justify-content-between align-items-center">
              <span>Why do China and Mongolia use different rail gauges?</span>
              <i class="fas fa-chevron-down faq-icon"></i>
            </div>
            <div class="min-faq-body mt-2">
              China built its network using the international standard gauge (1435mm), whereas Mongolia adopted the broad gauge (1520mm) system, which is standard across Russia and CIS countries.
            </div>
          </div>

          <div class="min-faq-item">
            <div class="min-faq-header d-flex justify-content-between align-items-center">
              <span>How long does gauge changing take?</span>
              <i class="fas fa-chevron-down faq-icon"></i>
            </div>
            <div class="min-faq-body mt-2">
              The physical transfer of containers from one train to another takes a few hours, but scheduling and customs documentation audits can add 1 to 3 days of processing time at the border.
            </div>
          </div>
        </div>

        <!-- CTA Section -->
        <div style="background: linear-gradient(135deg, #004d4d, #008080); color: #ffffff; padding: 35px; border-radius: 12px; text-align: center; margin-top: 30px; box-shadow: 0 10px 20px rgba(0, 128, 128, 0.15);">
          <h3 style="font-family: 'Outfit', sans-serif; font-size: 1.8rem; font-weight: 800; margin-bottom: 10px; color: #ffffff;">Need Border Customs Support?</h3>
          <p style="font-size: 1rem; color: rgba(255,255,255,0.9); max-width: 600px; margin: 0 auto 20px;">
            Secure customs transit filings and coordinate gauge change schedules with our border team.
          </p>
          <a href="{{ route('public.quote') }}" class="btn-quote" style="display: inline-block; padding: 12px 35px; background: #e15f41; color: white; border-radius: 30px; text-decoration: none; font-weight: 700; transition: background 0.2s; box-shadow: 0 4px 10px rgba(225,95,65,0.4);">
            Request Border Quote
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


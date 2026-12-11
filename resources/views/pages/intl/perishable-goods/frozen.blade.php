@extends('layouts.app')

<!-- 
  SEO TITLE TAG: Frozen Meat & Deep Freeze Shipping India | Scan2Freight
  META DESCRIPTION: Deep freeze ocean & air logistics by Scan2Freight. Frozen meat, seafood, & ice cream shipping at -18C to -30C. Get a quote!
  SEO KEYWORDS: frozen meat shipping India, deep freeze seafood logistics, reefer container closed vents, ice cream shipping cold chain, seafood export custom release
-->

@section('content')
<main class="minimal-service-page">
  <link rel="stylesheet" href="{{ asset('assets/css/intl-services.css') }}?v={{ file_exists(public_path('assets/css/intl-services.css')) ? filemtime(public_path('assets/css/intl-services.css')) : time() }}">

  <!-- JSON-LD Structured Data (Schemas) -->
  <script type="application/ld+json">
  {
    "@@context": "https://schema.org",
    "@@type": "Service",
    "serviceType": "Frozen & Deep Freeze Logistics",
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
    "description": "Frozen cold chain logistics (-18°C to -30°C) for beef, poultry, seafood, and ice cream with active backup Gen-Sets."
  }
  </script>

  <div class="container">
    <!-- Breadcrumb Section -->
    <div class="min-breadcrumb">
      <a href="{{ route('home') }}">Home</a> &nbsp;/&nbsp; 
      <a href="{{ route('services') }}">Services</a> &nbsp;/&nbsp; 
      <a href="{{ route('perishable-goods') }}">Perishables</a> &nbsp;/&nbsp;
      <span style="color:#008080;">Frozen & Deep Freeze</span>
    </div>

    <!-- Hero Banner -->
    <div class="min-hero" style="--hero-bg: url('{{ asset('images/sea_freight.webp') }}');">
      <span class="min-tag" style="background:#e15f41;">Deep Freeze</span>
      <h1><b>Frozen & Deep Freeze</b></h1>
      <p>Maintain continuous -18°C to -30°C conditions for bulk frozen meat, seafood, and ice cream shipping.</p>
    </div>

    <!-- Two Column Layout -->
    <div class="sea-layout">
      
      <!-- Left Column: Sticky Sidebar -->
      <aside class="sea-sidebar">
        <h3>Perishables Guide</h3>
        <ul class="sea-sidebar-menu">
          <li class="sea-sidebar-item">
            <a href="{{ route('perishable-goods') }}">
              <i class="fas fa-info-circle"></i> Overview & Guide
            </a>
          </li>
          <li class="sea-sidebar-item">
            <a href="{{ route('perishable-goods.chilled') }}">
              <i class="fas fa-thermometer-half"></i> Chilled & Fresh
            </a>
          </li>
          <li class="sea-sidebar-item active">
            <a href="{{ route('perishable-goods.frozen') }}">
              <i class="fas fa-snowflake"></i> Frozen & Deep Freeze
            </a>
          </li>
          <li class="sea-sidebar-item">
            <a href="{{ route('perishable-goods.pharma') }}">
              <i class="fas fa-prescription-bottle-alt"></i> Pharma Compliance
            </a>
          </li>
        </ul>

        <div class="sea-sidebar-cta">
          <h4>Frozen Capacity?</h4>
          <p>Book lowbed reefer space or verify clip-on Gen-Set fuel schedules. Talk with our frozen logistics desk.</p>
          <a href="{{ route('public.quote') }}" class="btn-sidebar-quote">Get a Quote</a>
        </div>
      </aside>

      <!-- Right Column: Content Area -->
      <div class="sea-content">
        
        <!-- Overview Card -->
        <div class="sea-content-card">
          <h2>Deep Freeze Logistics & Fleet Operations</h2>
          <p style="font-size: 0.95rem; line-height: 1.6; color: #475569; margin-bottom: 15px;">
            Frozen meat, poultry, seafood, and specialty dairy (like ice cream) require constant temperatures below freezing point. Standard frozen shipping operates at -18°C to -22°C, while deep freeze (e.g. for premium tuna or ice cream) requires -25°C to -30°C.
          </p>
          <p style="font-size: 0.95rem; line-height: 1.6; color: #475569; margin-bottom: 0;">
            We operate modern high-performance reefer containers equipped with active diesel generator sets (Gen-Sets) and thick polyurethane insulation panels to ensure thermal stability.
          </p>
        </div>

        <!-- Closed Ventilation Mechanics -->
        <div class="sea-content-card" style="border-left: 5px solid #008080;">
          <h2>Why Vents Must Remain Closed for Frozen Goods</h2>
          <p style="font-size: 0.95rem; line-height: 1.6; color: #475569; margin-bottom: 15px;">
            Unlike fresh produce, frozen goods do not respire or produce ethylene gas. To maintain deep-freeze temperatures:
          </p>
          <ul style="padding-left: 20px; font-size: 0.9rem; line-height: 1.7; color: #475569; margin-bottom: 0;">
            <li><strong>Zero Fresh Air Intake:</strong> Air exchange vents must be kept **100% closed**. Opening vents would introduce warm, humid ambient air, creating ice frost on the reefer evaporator coils and blocking cooling.</li>
            <li><strong>Thermal Air Circulation:</strong> Cold air is blown from the bottom floor (T-bar floor) up through the cargo, ensuring equal cooling across all boxes.</li>
          </ul>
        </div>

        <!-- FAQs -->
        <div class="min-faq-sec mt-5">
          <h3 class="mb-3">Frozen Cargo FAQ</h3>
          
          <div class="min-faq-item">
            <div class="min-faq-header d-flex justify-content-between align-items-center">
              <span>Why must reefer vents be closed for frozen cargo?</span>
              <i class="fas fa-chevron-down faq-icon"></i>
            </div>
            <div class="min-faq-body mt-2">
              If vents are left open, the moisture in incoming warm air will freeze onto the container's cooling coils. This ice buildup acts as insulation, reducing cooling efficiency and risking temperature spikes.
            </div>
          </div>

          <div class="min-faq-item">
            <div class="min-faq-header d-flex justify-content-between align-items-center">
              <span>What is the standard shipping temperature for frozen seafood?</span>
              <i class="fas fa-chevron-down faq-icon"></i>
            </div>
            <div class="min-faq-body mt-2">
              International standard temperature for frozen seafood is -18°C or colder. Certain premium seafood items (such as Sashimi-grade tuna) require super-frozen transport at -50°C to -60°C.
            </div>
          </div>
        </div>

        <!-- CTA Section -->
        <div style="background: linear-gradient(135deg, #004d4d, #008080); color: #ffffff; padding: 35px; border-radius: 12px; text-align: center; margin-top: 30px; box-shadow: 0 10px 20px rgba(0, 128, 128, 0.15);">
          <h3 style="font-family: 'Outfit', sans-serif; font-size: 1.8rem; font-weight: 800; margin-bottom: 10px; color: #ffffff;">Need Deep-Freeze Capacity?</h3>
          <p style="font-size: 1rem; color: rgba(255,255,255,0.9); max-width: 600px; margin: 0 auto 20px;">
            Secure reefer container slots with active Gen-Sets for your bulk frozen food exports.
          </p>
          <a href="{{ route('public.quote') }}" class="btn-quote" style="display: inline-block; padding: 12px 35px; background: #e15f41; color: white; border-radius: 30px; text-decoration: none; font-weight: 700; transition: background 0.2s; box-shadow: 0 4px 10px rgba(225,95,65,0.4);">
            Request Frozen Rates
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


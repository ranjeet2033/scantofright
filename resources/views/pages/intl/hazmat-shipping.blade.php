@extends('layouts.app')

<!-- 
  SEO TITLE TAG: Dangerous Goods & Hazmat Cargo Shipping India | Scan2Freight
  META DESCRIPTION: Dangerous goods (hazmat) shipping services by Scan2Freight. IMDG code, IATA DGR hazard classes 1-9, & UN packaging. Get a quote!
  SEO KEYWORDS: dangerous goods shipping India, hazmat cargo logistics Ludhiana, IMDG code chemical transport, IATA DGR classification, UN packaging certificate
-->

@section('content')
<main class="minimal-service-page">
  <link rel="stylesheet" href="{{ asset('assets/css/intl-services.css') }}?v={{ file_exists(public_path('assets/css/intl-services.css')) ? filemtime(public_path('assets/css/intl-services.css')) : time() }}">

  <div class="container">
    <div class="min-breadcrumb">
      <a href="{{ route('home') }}">Home</a> &nbsp;/&nbsp; 
      <a href="{{ route('services') }}">Services</a> &nbsp;/&nbsp; 
      <span style="color:#008080;">Dangerous Goods</span>
    </div>

    <div class="min-hero" style="--hero-bg: url('{{ asset('images/sea_freight.webp') }}');">
      <span class="min-tag" style="background:#e15f41;">Compliance Logistics</span>
      <h1><b>Dangerous Goods</b> & Hazmat</h1>
      <p>Certified IMDG and IATA DGR shipping solutions for chemical and hazardous cargoes.</p>
    </div>

    <div class="sea-layout">
      
      <aside class="sea-sidebar">
        <h3>Hazmat Menu</h3>
        <ul class="sea-sidebar-menu">
          <li class="sea-sidebar-item active">
            <a href="{{ route('hazmat-shipping') }}">
              <i class="fas fa-exclamation-triangle"></i> Dangerous Goods
            </a>
          </li>
          <li class="sea-sidebar-item">
            <a href="{{ route('project-cargo') }}">
              <i class="fas fa-cogs"></i> Project Cargo
            </a>
          </li>
        </ul>

        <div class="sea-sidebar-cta">
          <h4>Hazmat Quote?</h4>
          <p>Book validated UN-packaging and certified DGD shipping services. Consult our hazmat experts.</p>
          <a href="{{ route('public.quote') }}" class="btn-sidebar-quote">Get a Quote</a>
        </div>
      </aside>

      <div class="sea-content">
        
        <div class="sea-content-card">
          <h2>Certified Hazardous Materials Logistics</h2>
          <p style="font-size: 0.95rem; line-height: 1.6; color: #475569; margin-bottom: 15px;">
            Shipping chemicals, lithium batteries, compressed gases, or flammable materials requires compliance with international safety laws. At Scan2Freight, we operate certified hazardous cargo transits following strict IMDG (Ocean) and IATA DGR (Air) codes.
          </p>
          <p style="font-size: 0.95rem; line-height: 1.6; color: #475569; margin-bottom: 0;">
            Our in-house dangerous goods safety advisers (DGSA) audit material safety data sheets (MSDS), classify hazard categories, verify UN-certified packaging, and complete customs clearances.
          </p>
        </div>

        <div class="sea-content-card">
          <h2>Standard Hazard Classes (1 to 9)</h2>
          <ul style="padding-left: 20px; font-size: 0.9rem; line-height: 1.8; color: #475569; margin-bottom: 0;">
            <li><strong>Class 2 - Gases:</strong> Compressed, liquefied, or dissolved under pressure (e.g. aerosols, propane).</li>
            <li><strong>Class 3 - Flammable Liquids:</strong> Chemicals, paints, and petroleum distillates.</li>
            <li><strong>Class 8 - Corrosives:</strong> Acidic and basic chemical substances.</li>
            <li><strong>Class 9 - Miscellaneous:</strong> Lithium-ion batteries, dry ice, and environmentally hazardous substances.</li>
          </ul>
        </div>

        <div class="min-faq-sec mt-5">
          <h3 class="mb-3">Hazmat FAQ</h3>
          <div class="min-faq-item">
            <div class="min-faq-header d-flex justify-content-between align-items-center">
              <span>What is a Dangerous Goods Declaration (DGD)?</span>
              <i class="fas fa-chevron-down faq-icon"></i>
            </div>
            <div class="min-faq-body mt-2">
              The DGD is a mandatory document completed by the shipper certifying that the hazardous substances are properly packed, labeled, and declared in compliance with international transport regulations.
            </div>
          </div>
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


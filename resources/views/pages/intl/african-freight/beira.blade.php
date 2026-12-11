@extends('layouts.app')

<!-- 
  SEO TITLE TAG: Beira to Harare Freight Corridor | Scan2Freight
  META DESCRIPTION: Secured, bonded road transport from Port of Beira to Harare, Zimbabwe by Scan2Freight. Details on Machipanda border customs & routes. Get a quote!
  SEO KEYWORDS: Beira to Harare road freight, Machipanda border customs, Beira port shipping, Harare dry port, Zimbabwe road transport
-->

@section('content')
<main class="minimal-service-page">
  <link rel="stylesheet" href="{{ asset('assets/css/intl-services.css') }}?v={{ file_exists(public_path('assets/css/intl-services.css')) ? filemtime(public_path('assets/css/intl-services.css')) : time() }}">

  <!-- JSON-LD Structured Data (Schemas) -->
  <script type="application/ld+json">
  {
    "@@context": "https://schema.org",
    "@@type": "Service",
    "serviceType": "Beira-Harare Transit Corridor",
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
    "areaServed": "Africa",
    "description": "Overland logistics corridor connecting Port of Beira, Mozambique, to Harare, Zimbabwe via Machipanda border customs."
  }
  </script>

  <div class="container">
    <!-- Breadcrumb Section -->
    <div class="min-breadcrumb">
      <a href="{{ route('home') }}">Home</a> &nbsp;/&nbsp; 
      <a href="{{ route('services') }}">Services</a> &nbsp;/&nbsp; 
      <a href="{{ route('african-freight') }}">African Freight</a> &nbsp;/&nbsp;
      <span style="color:#008080;">Beira-Harare Corridor</span>
    </div>

    <!-- Hero Banner -->
    <div class="min-hero" style="--hero-bg: url('{{ asset('images/sea_freight.webp') }}');">
      <span class="min-tag" style="background:#e15f41;">Central Corridor</span>
      <h1><b>Beira-Harare</b> Corridor</h1>
      <p>The shortest overland connection linking Zimbabwe's capital directly to the deep-water Port of Beira.</p>
    </div>

    <!-- Two Column Layout -->
    <div class="sea-layout">
      
      <!-- Left Column: Sticky Sidebar -->
      <aside class="sea-sidebar">
        <h3>African Guide</h3>
        <ul class="sea-sidebar-menu">
          <li class="sea-sidebar-item">
            <a href="{{ route('african-freight') }}">
              <i class="fas fa-info-circle"></i> Overview & Guide
            </a>
          </li>
          <li class="sea-sidebar-item">
            <a href="{{ route('african-freight.durban') }}">
              <i class="fas fa-truck"></i> Durban-Lusaka
            </a>
          </li>
          <li class="sea-sidebar-item active">
            <a href="{{ route('african-freight.beira') }}">
              <i class="fas fa-route"></i> Beira-Harare
            </a>
          </li>
          <li class="sea-sidebar-item">
            <a href="{{ route('african-freight.mombasa') }}">
              <i class="fas fa-shipping-fast"></i> Mombasa-Kampala
            </a>
          </li>
          <li class="sea-sidebar-item">
            <a href="{{ route('african-freight') }}#waiver-certificates" style="color: #e15f41; font-weight: 700;">
              <i class="fas fa-certificate" style="color: #e15f41;"></i> Waiver Certificates (25 Countries)
            </a>
          </li>
        </ul>

        <!-- African Waiver / Loading Certificates Box in Sidebar Column -->
        <div style="background: rgba(0, 128, 128, 0.05); border: 1px solid rgba(0, 128, 128, 0.2); border-left: 4px solid #e15f41; border-radius: 10px; padding: 16px 14px; margin-top: 18px; box-sizing: border-box;">
          <div style="display: flex; align-items: center; gap: 8px; margin-bottom: 8px;">
            <i class="fas fa-file-contract" style="color: #e15f41; font-size: 1.05rem;"></i>
            <h5 style="margin: 0; font-size: 0.92rem; font-weight: 700; color: #004d4d;">African Waiver Certificates</h5>
          </div>
          <p style="font-size: 0.8rem; line-height: 1.5; color: #475569; margin: 0 0 10px 0;">
            Mandatory requirement in <strong>25 African countries</strong> for the production of waiver/loading certificates (ARCCLA/CNCA, BESC, ECTN, FERI, ACID, etc.) for customs clearance upon arrival. We assist in full issuance.
          </p>
          <a href="{{ route('african-freight') }}#waiver-certificates" style="display: inline-flex; align-items: center; gap: 4px; font-size: 0.82rem; font-weight: 700; color: #008080; text-decoration: none;">
            <span>View 25 Countries List</span> <i class="fas fa-arrow-right" style="font-size: 0.75rem;"></i>
          </a>
        </div>

        <div class="sea-sidebar-cta">
          <h4>Beira-Harare Booking?</h4>
          <p>Book bonded trucking space or coordinate Machipanda customs clearances. Speak to our corridor team.</p>
          <a href="{{ route('public.quote') }}" class="btn-sidebar-quote">Get a Quote</a>
        </div>
      </aside>

      <!-- Right Column: Content Area -->
      <div class="sea-content">
        
        <!-- Overview Card -->
        <div class="sea-content-card">
          <h2>The Beira-to-Harare Road Transport Corridor</h2>
          <p style="font-size: 0.95rem; line-height: 1.6; color: #475569; margin-bottom: 15px;">
            The Beira-to-Harare corridor is the shortest geographical corridor for Zimbabwe's imports and exports, spanning approximately 560 kilometers. It links the coastal Port of Beira in Mozambique to the Harare Dry Port.
          </p>
          <p style="font-size: 0.95rem; line-height: 1.6; color: #475569; margin-bottom: 0;">
            This route offers a faster transit alternative to Durban, reducing shipping costs and travel times for Zimbabwean importers.
          </p>
        </div>

        <!-- Corridor Nodes -->
        <div class="sea-content-card" style="border-left: 5px solid #008080;">
          <h2>Key Transit Nodes & Processing</h2>
          <ul style="padding-left: 20px; font-size: 0.9rem; line-height: 1.7; color: #475569; margin-bottom: 0;">
            <li><strong>Port of Beira (Mozambique):</strong> Primary seaport terminal. Cargo is discharged and transferred to bonded trucks, secured by Mozambique customs transit declarations (Trânsito Aduaneiro).</li>
            <li><strong>Machipanda / Forbes Border Post (Mozambique / Zimbabwe):</strong> The main border gateway, handling customs clearances and vehicle checks.</li>
            <li><strong>Harare Dry Port (Zimbabwe):</strong> The destination terminal where cargo undergoes final clearing, tax assessments, and release.</li>
          </ul>
        </div>

        <!-- FAQs -->
        <div class="min-faq-sec mt-5">
          <h3 class="mb-3">Corridor FAQ</h3>
          
          <div class="min-faq-item">
            <div class="min-faq-header d-flex justify-content-between align-items-center">
              <span>What documents are required for transit from Beira to Harare?</span>
              <i class="fas fa-chevron-down faq-icon"></i>
            </div>
            <div class="min-faq-body mt-2">
              Shipments require the original Bill of Lading, Commercial Invoice, Packing List, Mozambique Transit Customs Bond, and the Zimbabwe CD3 declaration.
            </div>
          </div>

          <div class="min-faq-item">
            <div class="min-faq-header d-flex justify-content-between align-items-center">
              <span>Is Beira port suitable for containerized cargo?</span>
              <i class="fas fa-chevron-down faq-icon"></i>
            </div>
            <div class="min-faq-body mt-2">
              Yes, Beira features modern container terminal facilities, handling regular shipping liner schedules from major ocean carriers.
            </div>
          </div>
        </div>

        <!-- CTA Section -->
        <div style="background: linear-gradient(135deg, #004d4d, #008080); color: #ffffff; padding: 35px; border-radius: 12px; text-align: center; margin-top: 30px; box-shadow: 0 10px 20px rgba(0, 128, 128, 0.15);">
          <h3 style="font-family: 'Outfit', sans-serif; font-size: 1.8rem; font-weight: 800; margin-bottom: 10px; color: #ffffff;">Need Beira Corridor Capacity?</h3>
          <p style="font-size: 1rem; color: rgba(255,255,255,0.9); max-width: 600px; margin: 0 auto 20px;">
            Book space on our Beira-to-Harare bonded trucks.
          </p>
          <a href="{{ route('public.quote') }}" class="btn-quote" style="display: inline-block; padding: 12px 35px; background: #e15f41; color: white; border-radius: 30px; text-decoration: none; font-weight: 700; transition: background 0.2s; box-shadow: 0 4px 10px rgba(225,95,65,0.4);">
            Request Corridor Rates
          </a>
        </div>

      </div>
    </div>
  </div>
</main>

<style>
  /* Page specific FAQ toggle */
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


@extends('layouts.app')

<!-- 
  SEO TITLE TAG: Durban to Lusaka Freight Corridor & Transit | Scan2Freight
  META DESCRIPTION: Secure, bonded road transport from Port of Durban to Lusaka, Zambia. Details on Beitbridge customs & Chirundu OSBP. Get a quote!
  SEO KEYWORDS: Durban to Lusaka road freight, Beitbridge border customs, Chirundu OSBP transit, Durban port shipping, Lusaka dry port
-->

@section('content')
<main class="minimal-service-page">
  <link rel="stylesheet" href="{{ asset('assets/css/intl-services.css') }}?v={{ file_exists(public_path('assets/css/intl-services.css')) ? filemtime(public_path('assets/css/intl-services.css')) : time() }}">

  <!-- JSON-LD Structured Data (Schemas) -->
  <script type="application/ld+json">
  {
    "@@context": "https://schema.org",
    "@@type": "Service",
    "serviceType": "Durban-Lusaka Transit Corridor",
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
    "description": "Overland logistics corridor connecting Port of Durban to Zambia via Beitbridge and Chirundu One-Stop Border Post."
  }
  </script>

  <div class="container">
    <!-- Breadcrumb Section -->
    <div class="min-breadcrumb">
      <a href="{{ route('home') }}">Home</a> &nbsp;/&nbsp; 
      <a href="{{ route('services') }}">Services</a> &nbsp;/&nbsp; 
      <a href="{{ route('african-freight') }}">African Freight</a> &nbsp;/&nbsp;
      <span style="color:#008080;">Durban-Lusaka Corridor</span>
    </div>

    <!-- Hero Banner -->
    <div class="min-hero" style="--hero-bg: url('{{ asset('images/sea_freight.webp') }}');">
      <span class="min-tag" style="background:#e15f41;">Southern Corridor</span>
      <h1><b>Durban-Lusaka</b> Corridor</h1>
      <p>Seamless overland transit traversing South Africa, Zimbabwe, and Zambia under secure customs bonds.</p>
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
          <li class="sea-sidebar-item active">
            <a href="{{ route('african-freight.durban') }}">
              <i class="fas fa-truck"></i> Durban-Lusaka
            </a>
          </li>
          <li class="sea-sidebar-item">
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
          <h4>Durban-Lusaka Booking?</h4>
          <p>Book bonded trucking space or coordinate Beitbridge clearances. Speak to our corridor team.</p>
          <a href="{{ route('public.quote') }}" class="btn-sidebar-quote">Get a Quote</a>
        </div>
      </aside>

      <!-- Right Column: Content Area -->
      <div class="sea-content">
        
        <!-- Overview Card -->
        <div class="sea-content-card">
          <h2>The Durban-to-Lusaka Road Transport Corridor</h2>
          <p style="font-size: 0.95rem; line-height: 1.6; color: #475569; margin-bottom: 15px;">
            The Durban-to-Lusaka corridor is the primary Southern African arterial highway, spanning approximately 2,000 kilometers. It links the coastal seaport of Durban, South Africa, northbound through Zimbabwe into landlocked Zambia.
          </p>
          <p style="font-size: 0.95rem; line-height: 1.6; color: #475569; margin-bottom: 0;">
            We operate GPS-tracked multi-axle fleets along this route, coordinating customs transits across multiple borders to prevent delay penalties.
          </p>
        </div>

        <!-- Corridor Nodes -->
        <div class="sea-content-card" style="border-left: 5px solid #008080;">
          <h2>Key Transit Nodes & Processing</h2>
          <ul style="padding-left: 20px; font-size: 0.9rem; line-height: 1.7; color: #475569; margin-bottom: 0;">
            <li><strong>Port of Durban (South Africa):</strong> Ocean discharge gateway. Cargo is transferred to cross-border trucks and secured with customs bonds (SAD 500 & F1 declarations).</li>
            <li><strong>Beitbridge Border Post (South Africa / Zimbabwe):</strong> South Africa's exit customs are cleared, and Zimbabwean transit manifests are activated.</li>
            <li><strong>Chirundu One-Stop Border Post (Zimbabwe / Zambia):</strong> A single joint-customs facility over the Zambezi River that handles both export and import checks in one location, accelerating cross-border processing.</li>
            <li><strong>Lusaka Dry Port (Zambia):</strong> The destination terminal where final customs clearances, duties, and VAT payments are settled before cargo release.</li>
          </ul>
        </div>

        <!-- FAQs -->
        <div class="min-faq-sec mt-5">
          <h3 class="mb-3">Corridor FAQ</h3>
          
          <div class="min-faq-item">
            <div class="min-faq-header d-flex justify-content-between align-items-center">
              <span>What customs documents are needed for the Durban-Lusaka corridor?</span>
              <i class="fas fa-chevron-down faq-icon"></i>
            </div>
            <div class="min-faq-body mt-2">
              Shipments require the SAD 500 customs declaration, bonded road transit manifest (RIB/RIT), commercial invoice, packing list, and Zambia Revenue Authority (ZRA) T1 clearance documentation.
            </div>
          </div>

          <div class="min-faq-item">
            <div class="min-faq-header d-flex justify-content-between align-items-center">
              <span>Are trucks tracked during the journey?</span>
              <i class="fas fa-chevron-down faq-icon"></i>
            </div>
            <div class="min-faq-body mt-2">
              Yes, all trucks are equipped with active GPS devices and real-time electronic locks that trigger alarms if doors are opened outside designated depots.
            </div>
          </div>
        </div>

        <!-- CTA Section -->
        <div style="background: linear-gradient(135deg, #004d4d, #008080); color: #ffffff; padding: 35px; border-radius: 12px; text-align: center; margin-top: 30px; box-shadow: 0 10px 20px rgba(0, 128, 128, 0.15);">
          <h3 style="font-family: 'Outfit', sans-serif; font-size: 1.8rem; font-weight: 800; margin-bottom: 10px; color: #ffffff;">Need Southern Corridor Space?</h3>
          <p style="font-size: 1rem; color: rgba(255,255,255,0.9); max-width: 600px; margin: 0 auto 20px;">
            Book space on our Durban-to-Lusaka bonded trucks.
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


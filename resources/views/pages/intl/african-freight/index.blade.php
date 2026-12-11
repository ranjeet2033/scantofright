@extends('layouts.app')

<!-- 
  SEO TITLE TAG: African Landlocked Freight & Cross-Border Corridors | Scan2Freight
  META DESCRIPTION: Professional overland transit logistics to landlocked African nations by Scan2Freight. Details on custom bonds, Durban, Beira, & Mombasa corridors. Get a quote!
  SEO KEYWORDS: African landlocked freight, cross-border transit Durban, Beira Harare corridor, Mombasa Kampala logistics, customs bond Africa
-->

@section('content')
<main class="minimal-service-page">
  <link rel="stylesheet" href="{{ asset('assets/css/intl-services.css') }}?v={{ file_exists(public_path('assets/css/intl-services.css')) ? filemtime(public_path('assets/css/intl-services.css')) : time() }}">

  <!-- JSON-LD Structured Data (Schemas) -->
  <script type="application/ld+json">
  {
    "@@context": "https://schema.org",
    "@@type": "Service",
    "serviceType": "African Landlocked Freight",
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
    "description": "Overland transit corridors routing containerized cargo under customs bonds from coastal seaports to landlocked dry ports."
  }
  </script>

  <div class="container">
    <!-- Breadcrumb Section -->
    <div class="min-breadcrumb">
      <a href="{{ route('home') }}">Home</a> &nbsp;/&nbsp; 
      <a href="{{ route('services') }}">Services</a> &nbsp;/&nbsp; 
      <span style="color:#008080;">African Freight Overview</span>
    </div>

    <!-- Hero Banner -->
    <div class="min-hero" style="--hero-bg: url('{{ asset('images/sea_freight.webp') }}');">
      <span class="min-tag">Overland Transit</span>
      <h1><b>African Landlocked</b> Freight</h1>
      <p>The complete guide to cross-border logistics corridors, customs bonds, and Sub-Saharan dry port transits.</p>
    </div>

    <!-- Two Column Layout -->
    <div class="sea-layout">
      
      <!-- Left Column: Sticky Sidebar -->
      <aside class="sea-sidebar">
        <h3>African Guide</h3>
        <ul class="sea-sidebar-menu">
          <li class="sea-sidebar-item active">
            <a href="{{ route('african-freight') }}">
              <i class="fas fa-info-circle"></i> Overview & Guide
            </a>
          </li>
          <li class="sea-sidebar-item">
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
            <a href="#waiver-certificates" style="color: #e15f41; font-weight: 700;">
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
          <a href="#waiver-certificates" style="display: inline-flex; align-items: center; gap: 4px; font-size: 0.82rem; font-weight: 700; color: #008080; text-decoration: none;">
            <span>View 25 Countries List</span> <i class="fas fa-arrow-right" style="font-size: 0.75rem;"></i>
          </a>
        </div>

        <div class="sea-sidebar-cta">
          <h4>African Booking?</h4>
          <p>Book bonded trucking space or coordinate cross-border customs declarations. Consult our African trade desk.</p>
          <a href="{{ route('public.quote') }}" class="btn-sidebar-quote">Get a Quote</a>
        </div>
      </aside>

      <!-- Right Column: Content Area -->
      <div class="sea-content">
        
        <!-- Overview Card -->
        <div class="sea-content-card">
          <h2>Overland Transit to Landlocked Nations</h2>
          <p style="font-size: 0.95rem; line-height: 1.6; color: #475569; margin-bottom: 15px;">
            Shipping cargo to landlocked African countries (like Zambia, Zimbabwe, Uganda, Rwanda) requires coordinating coastal seaport arrivals (Durban, Beira, Mombasa) with long-haul overland trucking segments.
          </p>
          <p style="font-size: 0.95rem; line-height: 1.6; color: #475569; margin-bottom: 0;">
            At Scan2Freight, we specialize in cross-border logistics. We arrange transit customs bonds, manage border gate clearances, and deploy GPS-tracked fleets to secure cargo delivery.
          </p>
        </div>

        <!-- Seaports Directory Card -->
        <div class="sea-content-card" style="border-left: 5px solid #008080;">
          <h2>Coastal Seaports Directory</h2>
          <p style="font-size: 0.95rem; line-height: 1.6; color: #475569; margin-bottom: 15px;">
            We operate cargo handling desks at the key coastal seaports serving landlocked Africa:
          </p>
          <ul style="padding-left: 20px; font-size: 0.9rem; line-height: 1.8; color: #475569; margin-bottom: 0;">
            <li><strong>Port of Durban (South Africa):</strong> The largest container port in Sub-Saharan Africa. Handles deep-water container liners, heavy project break-bulk, and RoRo staging for Botswana, Zimbabwe, and Zambia.</li>
            <li><strong>Port of Beira (Mozambique):</strong> The geographically closest port for Zimbabwe, Malawi, and Zambia. Includes specialized grain, oil, and container terminals.</li>
            <li><strong>Port of Mombasa (Kenya):</strong> The gateway for East Africa's Northern Corridor. Features advanced berths that dispatch trucks to Uganda, Rwanda, Burundi, and South Sudan.</li>
            <li><strong>Port of Dar es Salaam (Tanzania):</strong> Central Corridor gate. Essential for routing cargo under customs bonds to Burundi, Rwanda, and Eastern DRC.</li>
          </ul>
        </div>

        <!-- Airports Directory Card -->
        <div class="sea-content-card">
          <h2>Inland & Hub Airports Directory</h2>
          <p style="font-size: 0.95rem; line-height: 1.6; color: #475569; margin-bottom: 15px;">
            For urgent cargo, we coordinate with major international airports across the continent:
          </p>
          <ul style="padding-left: 20px; font-size: 0.9rem; line-height: 1.8; color: #475569; margin-bottom: 0;">
            <li><strong>O.R. Tambo International (JNB, Johannesburg):</strong> The primary air cargo consolidation hub in Africa. Connects global air freight lines to local regional feeders.</li>
            <li><strong>Kenneth Kaunda International (LUN, Lusaka):</strong> The main air cargo terminal in Zambia, equipped with modern cold-chain warehouses for perishable imports.</li>
            <li><strong>Robert Gabriel Mugabe International (HRE, Harare):</strong> Zimbabwe's primary airport terminal, offering fast customs release for electronics and industrial parts.</li>
            <li><strong>Entebbe International (EBB, Kampala):</strong> Uganda's primary air terminal, serving as a distribution center for the Lake Victoria basin.</li>
            <li><strong>Kigali International (KGL, Rwanda):</strong> East Africa's cleanest logistics hub, offering immediate cross-border trucking connections to Eastern DRC.</li>
          </ul>
        </div>

        <!-- Custom Bonds & Clearing -->
        <div class="sea-content-card" style="border-left: 5px solid #e15f41;">
          <h2>Customs Transit Bonds & OSBP Clearances</h2>
          <p style="font-size: 0.95rem; line-height: 1.6; color: #475569; margin-bottom: 15px;">
            Moving cargo through transit countries without paying local import duties requires security bonds:
          </p>
          <ul style="padding-left: 20px; font-size: 0.9rem; line-height: 1.7; color: #475569; margin-bottom: 0;">
            <li><strong>Transit Bonds:</strong> Financial guarantees filed with customs authorities (e.g. SARS in South Africa, MRA in Malawi) ensuring cargo exits the transit country without being diverted into local markets.</li>
            <li><strong>One-Stop Border Posts (OSBP):</strong> Coordinating joint inspections between neighboring customs offices to reduce waiting times at border crossings like Chirundu or Malaba.</li>
          </ul>
        </div>

        <!-- Mandatory Waiver / Loading Certificates Section -->
        <div class="sea-content-card" id="waiver-certificates">
          <div style="display: flex; align-items: center; gap: 14px; margin-bottom: 18px;">
            <div style="background: rgba(225, 95, 65, 0.1); color: #e15f41; width: 46px; height: 46px; border-radius: 10px; display: flex; align-items: center; justify-content: center; font-size: 1.3rem; flex-shrink: 0;">
              <i class="fas fa-file-contract"></i>
            </div>
            <div>
              <span style="font-size: 0.75rem; text-transform: uppercase; letter-spacing: 1.5px; font-weight: 800; color: #e15f41; display: block;">Mandatory Customs Clearance Requirement</span>
              <h2 style="margin: 0; font-size: 1.35rem; color: #004d4d;">Assistance for Waiver Certificates & Loading Certificates (African Countries)</h2>
            </div>
          </div>
          
          <div style="background: rgba(0, 128, 128, 0.05); border-left: 4px solid #008080; padding: 16px 20px; border-radius: 6px; margin-bottom: 22px;">
            <p style="font-size: 0.95rem; line-height: 1.6; color: #004d4d; font-weight: 600; margin: 0;">
              There will be the mandatory requirement in the below African countries for the production of the waiver certificates or Loading certificates in the custom for the custom clearance after the arrival of the cargo and we shall assist for the issuance of these certificates:
            </p>
          </div>

          <div class="african-country-grid">
            <div class="african-country-card">
              <span style="font-weight: 700; color: #0f172a; font-size: 0.9rem;"><i class="fas fa-map-marker-alt me-2" style="color: #008080;"></i> Angola</span>
              <span style="background: rgba(0, 128, 128, 0.1); color: #008080; font-weight: 800; font-size: 0.8rem; padding: 4px 10px; border-radius: 20px; border: 1px solid rgba(0, 128, 128, 0.2);">ARCCLA / CNCA</span>
            </div>
            <div class="african-country-card">
              <span style="font-weight: 700; color: #0f172a; font-size: 0.9rem;"><i class="fas fa-map-marker-alt me-2" style="color: #008080;"></i> Benin</span>
              <span style="background: rgba(0, 128, 128, 0.1); color: #008080; font-weight: 800; font-size: 0.8rem; padding: 4px 10px; border-radius: 20px; border: 1px solid rgba(0, 128, 128, 0.2);">BESC</span>
            </div>
            <div class="african-country-card">
              <span style="font-weight: 700; color: #0f172a; font-size: 0.9rem;"><i class="fas fa-map-marker-alt me-2" style="color: #008080;"></i> Burkina Faso</span>
              <span style="background: rgba(0, 128, 128, 0.1); color: #008080; font-weight: 800; font-size: 0.8rem; padding: 4px 10px; border-radius: 20px; border: 1px solid rgba(0, 128, 128, 0.2);">ECTN</span>
            </div>
            <div class="african-country-card">
              <span style="font-weight: 700; color: #0f172a; font-size: 0.9rem;"><i class="fas fa-map-marker-alt me-2" style="color: #008080;"></i> Burundi</span>
              <span style="background: rgba(0, 128, 128, 0.1); color: #008080; font-weight: 800; font-size: 0.8rem; padding: 4px 10px; border-radius: 20px; border: 1px solid rgba(0, 128, 128, 0.2);">ECTN</span>
            </div>
            <div class="african-country-card">
              <span style="font-weight: 700; color: #0f172a; font-size: 0.9rem;"><i class="fas fa-map-marker-alt me-2" style="color: #008080;"></i> Cameroon</span>
              <span style="background: rgba(0, 128, 128, 0.1); color: #008080; font-weight: 800; font-size: 0.8rem; padding: 4px 10px; border-radius: 20px; border: 1px solid rgba(0, 128, 128, 0.2);">BESC</span>
            </div>
            <div class="african-country-card">
              <span style="font-weight: 700; color: #0f172a; font-size: 0.9rem;"><i class="fas fa-map-marker-alt me-2" style="color: #008080;"></i> Central African Republic</span>
              <span style="background: rgba(0, 128, 128, 0.1); color: #008080; font-weight: 800; font-size: 0.8rem; padding: 4px 10px; border-radius: 20px; border: 1px solid rgba(0, 128, 128, 0.2);">ECTN</span>
            </div>
            <div class="african-country-card">
              <span style="font-weight: 700; color: #0f172a; font-size: 0.9rem;"><i class="fas fa-map-marker-alt me-2" style="color: #008080;"></i> Chad</span>
              <span style="background: rgba(0, 128, 128, 0.1); color: #008080; font-weight: 800; font-size: 0.8rem; padding: 4px 10px; border-radius: 20px; border: 1px solid rgba(0, 128, 128, 0.2);">ECTN</span>
            </div>
            <div class="african-country-card">
              <span style="font-weight: 700; color: #0f172a; font-size: 0.9rem;"><i class="fas fa-map-marker-alt me-2" style="color: #008080;"></i> Congo</span>
              <span style="background: rgba(0, 128, 128, 0.1); color: #008080; font-weight: 800; font-size: 0.8rem; padding: 4px 10px; border-radius: 20px; border: 1px solid rgba(0, 128, 128, 0.2);">ECTN</span>
            </div>
            <div class="african-country-card">
              <span style="font-weight: 700; color: #0f172a; font-size: 0.9rem;"><i class="fas fa-map-marker-alt me-2" style="color: #008080;"></i> Democratic Republic Congo</span>
              <span style="background: rgba(0, 128, 128, 0.1); color: #008080; font-weight: 800; font-size: 0.8rem; padding: 4px 10px; border-radius: 20px; border: 1px solid rgba(0, 128, 128, 0.2);">FERI</span>
            </div>
            <div class="african-country-card">
              <span style="font-weight: 700; color: #0f172a; font-size: 0.9rem;"><i class="fas fa-map-marker-alt me-2" style="color: #008080;"></i> Djibouti</span>
              <span style="background: rgba(0, 128, 128, 0.1); color: #008080; font-weight: 800; font-size: 0.8rem; padding: 4px 10px; border-radius: 20px; border: 1px solid rgba(0, 128, 128, 0.2);">ECTN</span>
            </div>
            <div class="african-country-card">
              <span style="font-weight: 700; color: #0f172a; font-size: 0.9rem;"><i class="fas fa-map-marker-alt me-2" style="color: #008080;"></i> Equatorial Guinea</span>
              <span style="background: rgba(0, 128, 128, 0.1); color: #008080; font-weight: 800; font-size: 0.8rem; padding: 4px 10px; border-radius: 20px; border: 1px solid rgba(0, 128, 128, 0.2);">ECTN</span>
            </div>
            <div class="african-country-card">
              <span style="font-weight: 700; color: #0f172a; font-size: 0.9rem;"><i class="fas fa-map-marker-alt me-2" style="color: #008080;"></i> Egypt</span>
              <span style="background: rgba(0, 128, 128, 0.1); color: #008080; font-weight: 800; font-size: 0.8rem; padding: 4px 10px; border-radius: 20px; border: 1px solid rgba(0, 128, 128, 0.2);">ACID</span>
            </div>
            <div class="african-country-card">
              <span style="font-weight: 700; color: #0f172a; font-size: 0.9rem;"><i class="fas fa-map-marker-alt me-2" style="color: #008080;"></i> Gabon</span>
              <span style="background: rgba(0, 128, 128, 0.1); color: #008080; font-weight: 800; font-size: 0.8rem; padding: 4px 10px; border-radius: 20px; border: 1px solid rgba(0, 128, 128, 0.2);">BIETC</span>
            </div>
            <div class="african-country-card">
              <span style="font-weight: 700; color: #0f172a; font-size: 0.9rem;"><i class="fas fa-map-marker-alt me-2" style="color: #008080;"></i> Guinea</span>
              <span style="background: rgba(0, 128, 128, 0.1); color: #008080; font-weight: 800; font-size: 0.8rem; padding: 4px 10px; border-radius: 20px; border: 1px solid rgba(0, 128, 128, 0.2);">ECTN</span>
            </div>
            <div class="african-country-card">
              <span style="font-weight: 700; color: #0f172a; font-size: 0.9rem;"><i class="fas fa-map-marker-alt me-2" style="color: #008080;"></i> Guinea Bissau</span>
              <span style="background: rgba(0, 128, 128, 0.1); color: #008080; font-weight: 800; font-size: 0.8rem; padding: 4px 10px; border-radius: 20px; border: 1px solid rgba(0, 128, 128, 0.2);">CEE</span>
            </div>
            <div class="african-country-card">
              <span style="font-weight: 700; color: #0f172a; font-size: 0.9rem;"><i class="fas fa-map-marker-alt me-2" style="color: #008080;"></i> Ivory Coast</span>
              <span style="background: rgba(0, 128, 128, 0.1); color: #008080; font-weight: 800; font-size: 0.8rem; padding: 4px 10px; border-radius: 20px; border: 1px solid rgba(0, 128, 128, 0.2);">BSC</span>
            </div>
            <div class="african-country-card">
              <span style="font-weight: 700; color: #0f172a; font-size: 0.9rem;"><i class="fas fa-map-marker-alt me-2" style="color: #008080;"></i> Liberia</span>
              <span style="background: rgba(0, 128, 128, 0.1); color: #008080; font-weight: 800; font-size: 0.8rem; padding: 4px 10px; border-radius: 20px; border: 1px solid rgba(0, 128, 128, 0.2);">CTN</span>
            </div>
            <div class="african-country-card">
              <span style="font-weight: 700; color: #0f172a; font-size: 0.9rem;"><i class="fas fa-map-marker-alt me-2" style="color: #008080;"></i> Libya</span>
              <span style="background: rgba(0, 128, 128, 0.1); color: #008080; font-weight: 800; font-size: 0.8rem; padding: 4px 10px; border-radius: 20px; border: 1px solid rgba(0, 128, 128, 0.2);">ECTN</span>
            </div>
            <div class="african-country-card">
              <span style="font-weight: 700; color: #0f172a; font-size: 0.9rem;"><i class="fas fa-map-marker-alt me-2" style="color: #008080;"></i> Madagascar</span>
              <span style="background: rgba(0, 128, 128, 0.1); color: #008080; font-weight: 800; font-size: 0.8rem; padding: 4px 10px; border-radius: 20px; border: 1px solid rgba(0, 128, 128, 0.2);">BSC</span>
            </div>
            <div class="african-country-card">
              <span style="font-weight: 700; color: #0f172a; font-size: 0.9rem;"><i class="fas fa-map-marker-alt me-2" style="color: #008080;"></i> Mali</span>
              <span style="background: rgba(0, 128, 128, 0.1); color: #008080; font-weight: 800; font-size: 0.8rem; padding: 4px 10px; border-radius: 20px; border: 1px solid rgba(0, 128, 128, 0.2);">BESC</span>
            </div>
            <div class="african-country-card">
              <span style="font-weight: 700; color: #0f172a; font-size: 0.9rem;"><i class="fas fa-map-marker-alt me-2" style="color: #008080;"></i> Niger</span>
              <span style="background: rgba(0, 128, 128, 0.1); color: #008080; font-weight: 800; font-size: 0.8rem; padding: 4px 10px; border-radius: 20px; border: 1px solid rgba(0, 128, 128, 0.2);">ECTN</span>
            </div>
            <div class="african-country-card">
              <span style="font-weight: 700; color: #0f172a; font-size: 0.9rem;"><i class="fas fa-map-marker-alt me-2" style="color: #008080;"></i> Senegal</span>
              <span style="background: rgba(0, 128, 128, 0.1); color: #008080; font-weight: 800; font-size: 0.8rem; padding: 4px 10px; border-radius: 20px; border: 1px solid rgba(0, 128, 128, 0.2);">ECTN</span>
            </div>
            <div class="african-country-card">
              <span style="font-weight: 700; color: #0f172a; font-size: 0.9rem;"><i class="fas fa-map-marker-alt me-2" style="color: #008080;"></i> Sierra Leone</span>
              <span style="background: rgba(0, 128, 128, 0.1); color: #008080; font-weight: 800; font-size: 0.8rem; padding: 4px 10px; border-radius: 20px; border: 1px solid rgba(0, 128, 128, 0.2);">CTN</span>
            </div>
            <div class="african-country-card">
              <span style="font-weight: 700; color: #0f172a; font-size: 0.9rem;"><i class="fas fa-map-marker-alt me-2" style="color: #008080;"></i> South Sudan</span>
              <span style="background: rgba(0, 128, 128, 0.1); color: #008080; font-weight: 800; font-size: 0.8rem; padding: 4px 10px; border-radius: 20px; border: 1px solid rgba(0, 128, 128, 0.2);">ECTN</span>
            </div>
            <div class="african-country-card">
              <span style="font-weight: 700; color: #0f172a; font-size: 0.9rem;"><i class="fas fa-map-marker-alt me-2" style="color: #008080;"></i> Togo</span>
              <span style="background: rgba(0, 128, 128, 0.1); color: #008080; font-weight: 800; font-size: 0.8rem; padding: 4px 10px; border-radius: 20px; border: 1px solid rgba(0, 128, 128, 0.2);">ECTN</span>
            </div>
          </div>
        </div>

        <!-- FAQs -->
        <div class="min-faq-sec mt-5">
          <h3 class="mb-3">African Freight FAQ</h3>
          
          <div class="min-faq-item">
            <div class="min-faq-header d-flex justify-content-between align-items-center">
              <span>What is a customs transit bond?</span>
              <i class="fas fa-chevron-down faq-icon"></i>
            </div>
            <div class="min-faq-body mt-2">
              A customs transit bond is a financial guarantee filed with customs authorities, ensuring that import duties are covered while cargo travels through a transit country to its final landlocked destination.
            </div>
          </div>

          <div class="min-faq-item">
            <div class="min-faq-header d-flex justify-content-between align-items-center">
              <span>What is an OSBP?</span>
              <i class="fas fa-chevron-down faq-icon"></i>
            </div>
            <div class="min-faq-body mt-2">
              OSBP stands for One-Stop Border Post. It is a border crossing facility where neighboring countries house their immigration, customs, and security forces in a single yard, simplifying inspections and reducing delays.
            </div>
          </div>
        </div>

        <!-- CTA Section -->
        <div style="background: linear-gradient(135deg, #004d4d, #008080); color: #ffffff; padding: 35px; border-radius: 12px; text-align: center; margin-top: 30px; box-shadow: 0 10px 20px rgba(0, 128, 128, 0.15);">
          <h3 style="font-family: 'Outfit', sans-serif; font-size: 1.8rem; font-weight: 800; margin-bottom: 10px; color: #ffffff;">Planning an African Shipment?</h3>
          <p style="font-size: 1rem; color: rgba(255,255,255,0.9); max-width: 600px; margin: 0 auto 20px;">
            Secure bonded truck space and coordinate cross-border customs clearances today.
          </p>
          <a href="{{ route('public.quote') }}" class="btn-quote" style="display: inline-block; padding: 12px 35px; background: #e15f41; color: white; border-radius: 30px; text-decoration: none; font-weight: 700; transition: background 0.2s; box-shadow: 0 4px 10px rgba(225,95,65,0.4);">
            Request African Rates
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


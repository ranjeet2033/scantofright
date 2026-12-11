@extends('layouts.app')

<!-- 
  SEO TITLE TAG: Import Freight Forwarding & Customs Clearance India | Scan2Freight
  META DESCRIPTION: Complete import freight forwarding services by Scan2Freight. Origin supplier pickup, FCL/LCL ocean freight, air cargo, ICEGATE Bill of Entry customs clearance, port handling, and pan-India inland delivery.
  SEO KEYWORDS: import freight forwarding India, import customs clearance, Bill of Entry filing ICEGATE, overseas supplier pickup, import sea freight FCL LCL, air freight import India, customs duty assessment, port CFS handling, bonded warehousing India
-->

@section('content')
<main class="minimal-service-page">
  <link rel="stylesheet" href="{{ asset('assets/css/intl-services.css') }}?v={{ file_exists(public_path('assets/css/intl-services.css')) ? filemtime(public_path('assets/css/intl-services.css')) : time() }}">

  <!-- JSON-LD Structured Data (Schemas) -->
  <script type="application/ld+json">
  {
    "@@context": "https://schema.org",
    "@@type": "Service",
    "serviceType": "Import Freight Forwarding and Customs Clearance",
    "provider": {
      "@@type": "LocalBusiness",
      "name": "Scan2Freight",
      "address": {
        "@@type": "PostalAddress",
        "streetAddress": "NEAR LOGISTIC PARK",
        "addressLocality": "Ludhiana",
        "addressRegion": "Punjab",
        "addressCountry": "IN"
      },
      "telephone": "+91-8847229778",
      "email": "info@scan2freight.com"
    },
    "areaServed": "India",
    "description": "Comprehensive import freight-forwarding services including overseas origin pickup, sea and air freight, electronic Bill of Entry customs clearance, duty calculation, port handling, and pan-India inland distribution."
  }
  </script>

  <div class="container">
    <!-- Breadcrumb -->
    <div class="min-breadcrumb">
      <a href="{{ route('home') }}">Home</a> &nbsp;/&nbsp; 
      <a href="{{ route('services') }}">Services</a> &nbsp;/&nbsp; 
      <span style="color:#008080;">Import Services</span>
    </div>

    <!-- Hero Banner -->
    <div class="min-hero" style="--hero-bg: url('{{ asset('images/warehousing.webp') }}');">
      <span class="min-tag" style="background:#e15f41;">Global Inbound Logistics</span>
      <h1><b>Import Services</b> & Freight Forwarding</h1>
      <p>End-to-end import forwarding solutions from overseas suppliers to your facility across India.</p>
    </div>

    <!-- Two Column Layout -->
    <div class="sea-layout">
      
      <!-- Left Column: Sticky Sidebar -->
      <aside class="sea-sidebar">
        <h3>Import & Compliance</h3>
        <ul class="sea-sidebar-menu">
          <li class="sea-sidebar-item active">
            <a href="{{ route('import-services') }}">
              <i class="fas fa-file-import"></i> Import Services
            </a>
          </li>
          <li class="sea-sidebar-item">
            <a href="{{ route('customs-brokerage') }}">
              <i class="fas fa-file-invoice-dollar"></i> Customs Clearance
            </a>
          </li>
          <li class="sea-sidebar-item">
            <a href="{{ route('trade-compliance') }}">
              <i class="fas fa-clipboard-check"></i> Trade Compliance
            </a>
          </li>
          <li class="sea-sidebar-item">
            <a href="{{ route('sea-freight.fcl') }}">
              <i class="fas fa-ship"></i> FCL Services
            </a>
          </li>
          <li class="sea-sidebar-item">
            <a href="{{ route('marine-insurance') }}">
              <i class="fas fa-shield-alt"></i> Marine Insurance
            </a>
          </li>
        </ul>

        <div class="sea-sidebar-cta">
          <h4>Planning an Import?</h4>
          <p>Get immediate duty assessments, freight rates, and customs clearance timelines.</p>
          <a href="{{ route('public.quote') }}" class="btn-sidebar-quote">Request Import Quote</a>
        </div>
      </aside>

      <!-- Right Column: Content Area -->
      <div class="sea-content">
        
        <!-- Overview Card -->
        <div class="sea-content-card">
          <div style="display: flex; align-items: center; gap: 14px; margin-bottom: 20px;">
            <div style="background: rgba(0, 128, 128, 0.1); color: #008080; width: 48px; height: 48px; border-radius: 12px; display: flex; align-items: center; justify-content: center; font-size: 1.4rem; flex-shrink: 0;">
              <i class="fas fa-globe-asia"></i>
            </div>
            <div>
              <span style="font-size: 0.75rem; text-transform: uppercase; letter-spacing: 1.5px; font-weight: 800; color: #e15f41; display: block;">Comprehensive Inbound Freight</span>
              <h2 style="margin: 0; font-size: 1.4rem; color: #004d4d;">Main Import Freight-Forwarding Services</h2>
            </div>
          </div>
          <p style="font-size: 0.95rem; line-height: 1.6; color: #475569; margin-bottom: 15px;">
            Navigating international import regulations, overseas coordination, ocean/air shipping, customs clearance, and destination transport requires a single accountable partner. Scan2Freight provides comprehensive, single-window import logistics solutions that connect your overseas vendors directly to your factory, warehouse, or commercial distribution centers anywhere in India.
          </p>
          <p style="font-size: 0.95rem; line-height: 1.6; color: #475569; margin-bottom: 0;">
            Serving all over India through our robust agency network, our import specialists manage every phase of the inbound supply chain with complete operational transparency.
          </p>
        </div>

        <!-- 1. Origin Pickup -->
        <div class="sea-content-card">
          <div style="display: flex; align-items: center; gap: 12px; margin-bottom: 15px;">
            <div style="background: rgba(225, 95, 65, 0.1); color: #e15f41; width: 38px; height: 38px; border-radius: 8px; display: flex; align-items: center; justify-content: center; font-size: 1.1rem; flex-shrink: 0;">
              <i class="fas fa-warehouse"></i>
            </div>
            <h3 style="margin: 0; font-size: 1.2rem; color: #004d4d; font-family: 'Outfit', sans-serif;">1. Origin Pickup</h3>
          </div>
          <p style="font-size: 0.95rem; line-height: 1.6; color: #475569; margin-bottom: 12px;">
            Direct collection and origin handling from overseas production centers across North America, Europe, East Asia, and the Middle East:
          </p>
          <ul style="padding-left: 20px; font-size: 0.9rem; line-height: 1.8; color: #475569; margin-bottom: 0;">
            <li><strong>Pickup from your overseas supplier:</strong> Direct factory gate or export warehouse collection using vetted regional transport partners.</li>
            <li><strong>Coordination for cargo readiness & documents:</strong> Active communication with your supplier to verify packing schedules, weights, dimensions, commercial invoices, and export licenses prior to dispatch.</li>
          </ul>
        </div>

        <!-- 2. Sea Freight & 3. Air Freight Grid -->
        <div style="display: grid; grid-template-columns: repeat(auto-fit, minmax(280px, 1fr)); gap: 20px; margin-bottom: 25px;">
          
          <!-- 2. Sea Freight -->
          <div class="sea-content-card" style="margin-bottom: 0;">
            <div style="display: flex; align-items: center; gap: 12px; margin-bottom: 15px;">
              <div style="background: rgba(0, 128, 128, 0.1); color: #008080; width: 38px; height: 38px; border-radius: 8px; display: flex; align-items: center; justify-content: center; font-size: 1.1rem; flex-shrink: 0;">
                <i class="fas fa-ship"></i>
              </div>
              <h3 style="margin: 0; font-size: 1.2rem; color: #004d4d; font-family: 'Outfit', sans-serif;">2. Sea Freight</h3>
            </div>
            <p style="font-size: 0.9rem; line-height: 1.6; color: #475569; margin-bottom: 12px;">
              Cost-effective maritime transport for high-volume commercial shipments:
            </p>
            <ul style="padding-left: 18px; font-size: 0.85rem; line-height: 1.7; color: #475569; margin-bottom: 0;">
              <li><strong>FCL (Full Container Load):</strong> Dedicated 20ft, 40ft, 40ft High Cube, and temperature-controlled Reefer containers.</li>
              <li><strong>LCL (Less-than-Container Load):</strong> Shared container space for smaller commercial consignments.</li>
              <li><strong>Flexible Terms:</strong> Full support for Port-to-Port or Door-to-Door shipping arrangements.</li>
            </ul>
          </div>

          <!-- 3. Air Freight -->
          <div class="sea-content-card" style="margin-bottom: 0;">
            <div style="display: flex; align-items: center; gap: 12px; margin-bottom: 15px;">
              <div style="background: rgba(0, 128, 128, 0.1); color: #008080; width: 38px; height: 38px; border-radius: 8px; display: flex; align-items: center; justify-content: center; font-size: 1.1rem; flex-shrink: 0;">
                <i class="fas fa-plane-arrival"></i>
              </div>
              <h3 style="margin: 0; font-size: 1.2rem; color: #004d4d; font-family: 'Outfit', sans-serif;">3. Air Freight</h3>
            </div>
            <p style="font-size: 0.9rem; line-height: 1.6; color: #475569; margin-bottom: 12px;">
              High-speed transit for time-sensitive, urgent, or high-value cargo:
            </p>
            <ul style="padding-left: 18px; font-size: 0.85rem; line-height: 1.7; color: #475569; margin-bottom: 0;">
              <li><strong>Urgent & High-Value:</strong> Ideal for electronic components, automotive spares, pharmaceuticals, and critical parts.</li>
              <li><strong>Direct Airline Space:</strong> Contracted airline allocations across major international cargo corridors.</li>
              <li><strong>Delivery Options:</strong> Seamless Airport-to-Airport or Door Delivery across India.</li>
            </ul>
          </div>

        </div>

        <!-- 4. Import Customs Clearance -->
        <div class="sea-content-card">
          <div style="display: flex; align-items: center; gap: 12px; margin-bottom: 15px;">
            <div style="background: rgba(225, 95, 65, 0.1); color: #e15f41; width: 38px; height: 38px; border-radius: 8px; display: flex; align-items: center; justify-content: center; font-size: 1.1rem; flex-shrink: 0;">
              <i class="fas fa-stamp"></i>
            </div>
            <h3 style="margin: 0; font-size: 1.2rem; color: #004d4d; font-family: 'Outfit', sans-serif;">4. Import Customs Clearance</h3>
          </div>
          
          <div style="background: rgba(0, 128, 128, 0.05); border-left: 4px solid #008080; padding: 15px 18px; border-radius: 6px; margin-bottom: 18px;">
            <strong style="color: #004d4d; font-size: 0.95rem; display: block; margin-bottom: 4px;">Indian Customs Electronic Bill of Entry Requirement:</strong>
            <p style="font-size: 0.85rem; color: #475569; margin: 0; line-height: 1.5;">
              Indian Customs requires an importer to make an electronic Bill of Entry for imported goods through the ICEGATE portal before customs appraisal and clearance can proceed.
            </p>
          </div>

          <div style="display: grid; grid-template-columns: repeat(auto-fit, minmax(220px, 1fr)); gap: 15px;">
            <div style="background: #f8fafc; border: 1px solid #e2e8f0; border-radius: 8px; padding: 14px;">
              <h4 style="font-size: 0.95rem; font-weight: 700; color: #004d4d; margin: 0 0 6px 0;"><i class="fas fa-check-double text-success me-2"></i>Document Checking</h4>
              <p style="font-size: 0.85rem; color: #64748b; margin: 0; line-height: 1.4;">Pre-arrival verification of all commercial paperwork and customs coordination.</p>
            </div>
            <div style="background: #f8fafc; border: 1px solid #e2e8f0; border-radius: 8px; padding: 14px;">
              <h4 style="font-size: 0.95rem; font-weight: 700; color: #004d4d; margin: 0 0 6px 0;"><i class="fas fa-file-invoice text-success me-2"></i>Bill of Entry Filing</h4>
              <p style="font-size: 0.85rem; color: #64748b; margin: 0; line-height: 1.4;">Electronic filing of Home Consumption or In-Bond / Ex-Bond Bills of Entry.</p>
            </div>
            <div style="background: #f8fafc; border: 1px solid #e2e8f0; border-radius: 8px; padding: 14px;">
              <h4 style="font-size: 0.95rem; font-weight: 700; color: #004d4d; margin: 0 0 6px 0;"><i class="fas fa-tags text-success me-2"></i>HS-Code & Classification</h4>
              <p style="font-size: 0.85rem; color: #64748b; margin: 0; line-height: 1.4;">Accurate 8-digit HSN code mapping and customs duty assessment support.</p>
            </div>
            <div style="background: #f8fafc; border: 1px solid #e2e8f0; border-radius: 8px; padding: 14px;">
              <h4 style="font-size: 0.95rem; font-weight: 700; color: #004d4d; margin: 0 0 6px 0;"><i class="fas fa-box-open text-success me-2"></i>Examination & Release</h4>
              <p style="font-size: 0.85rem; color: #64748b; margin: 0; line-height: 1.4;">On-ground customs coordination for physical examination and final Out of Charge (OOC) order.</p>
            </div>
          </div>
        </div>

        <!-- Assistance for Waiver Certificates (African Countries) -->
        <div class="sea-content-card">
          <div style="display: flex; align-items: center; gap: 14px; margin-bottom: 18px;">
            <div style="background: rgba(225, 95, 65, 0.1); color: #e15f41; width: 46px; height: 46px; border-radius: 10px; display: flex; align-items: center; justify-content: center; font-size: 1.3rem; flex-shrink: 0;">
              <i class="fas fa-stamp"></i>
            </div>
            <div>
              <span style="font-size: 0.75rem; text-transform: uppercase; letter-spacing: 1.5px; font-weight: 800; color: #e15f41; display: block;">Import & Export Customs Clearance</span>
              <h2 style="margin: 0; font-size: 1.35rem; color: #004d4d;">Assistance for Waiver Certificates & Loading Certificates (African Countries)</h2>
            </div>
          </div>
          
          <div style="background: rgba(0, 128, 128, 0.05); border-left: 4px solid #008080; padding: 16px 20px; border-radius: 6px; margin-bottom: 22px;">
            <p style="font-size: 0.95rem; line-height: 1.6; color: #004d4d; font-weight: 600; margin: 0;">
              There will be the mandatory requirement in the below African countries for the production of the waiver certificates or Loading certificates in the custom for the custom clearance after the arrival of the cargo and we shall assist for the issuance of these certificates:
            </p>
          </div>

          <!-- Multi-column Grid of 25 African Countries -->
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

        <!-- 5. Import Documentation & 6. Duty & Tax Grid -->
        <div style="display: grid; grid-template-columns: repeat(auto-fit, minmax(280px, 1fr)); gap: 20px; margin-bottom: 25px;">
          
          <!-- 5. Import Documentation -->
          <div class="sea-content-card" style="margin-bottom: 0;">
            <div style="display: flex; align-items: center; gap: 12px; margin-bottom: 15px;">
              <div style="background: rgba(0, 128, 128, 0.1); color: #008080; width: 38px; height: 38px; border-radius: 8px; display: flex; align-items: center; justify-content: center; font-size: 1.1rem; flex-shrink: 0;">
                <i class="fas fa-folder-open"></i>
              </div>
              <h3 style="margin: 0; font-size: 1.2rem; color: #004d4d; font-family: 'Outfit', sans-serif;">5. Import Documentation</h3>
            </div>
            <p style="font-size: 0.9rem; line-height: 1.5; color: #64748b; margin-bottom: 12px;">
              Mandatory documents managed and verified for seamless import compliance:
            </p>
            <ul style="list-style: none; padding-left: 0; font-size: 0.85rem; line-height: 2; color: #475569; margin: 0;">
              <li><i class="fas fa-check-circle" style="color: #008080; margin-right: 8px;"></i> Commercial Invoice</li>
              <li><i class="fas fa-check-circle" style="color: #008080; margin-right: 8px;"></i> Packing List</li>
              <li><i class="fas fa-check-circle" style="color: #008080; margin-right: 8px;"></i> Bill of Lading (B/L) / Air Waybill (AWB)</li>
              <li><i class="fas fa-check-circle" style="color: #008080; margin-right: 8px;"></i> Electronic Bill of Entry</li>
              <li><i class="fas fa-check-circle" style="color: #008080; margin-right: 8px;"></i> Certificate of Origin (where applicable)</li>
              <li><i class="fas fa-check-circle" style="color: #008080; margin-right: 8px;"></i> Product-specific licences / certificates where required</li>
            </ul>
          </div>

          <!-- 6. Duty & Tax Coordination -->
          <div class="sea-content-card" style="margin-bottom: 0;">
            <div style="display: flex; align-items: center; gap: 12px; margin-bottom: 15px;">
              <div style="background: rgba(0, 128, 128, 0.1); color: #008080; width: 38px; height: 38px; border-radius: 8px; display: flex; align-items: center; justify-content: center; font-size: 1.1rem; flex-shrink: 0;">
                <i class="fas fa-calculator"></i>
              </div>
              <h3 style="margin: 0; font-size: 1.2rem; color: #004d4d; font-family: 'Outfit', sans-serif;">6. Duty & Tax Coordination</h3>
            </div>
            <p style="font-size: 0.9rem; line-height: 1.5; color: #64748b; margin-bottom: 12px;">
              Financial and compliance assistance for Indian customs duties:
            </p>
            <div style="background: #f8fafc; border: 1px solid #e2e8f0; border-radius: 8px; padding: 14px; margin-bottom: 12px;">
              <strong style="color: #004d4d; font-size: 0.9rem; display: block; margin-bottom: 4px;">Customs Duty Calculation:</strong>
              <p style="font-size: 0.85rem; color: #64748b; margin: 0; line-height: 1.4;">Accurate advance computation of Basic Customs Duty (BCD), IGST, Social Welfare Surcharge (SWS), and anti-dumping duties.</p>
            </div>
            <div style="background: #f8fafc; border: 1px solid #e2e8f0; border-radius: 8px; padding: 14px;">
              <strong style="color: #004d4d; font-size: 0.9rem; display: block; margin-bottom: 4px;">Payment Coordination:</strong>
              <p style="font-size: 0.85rem; color: #64748b; margin: 0; line-height: 1.4;">Coordination for direct payment of applicable duties and taxes via the electronic ICEGATE ECL / payment gateways.</p>
            </div>
          </div>

        </div>

        <!-- 7. Port/Airport Handling & 8. Inland Transportation Grid -->
        <div style="display: grid; grid-template-columns: repeat(auto-fit, minmax(280px, 1fr)); gap: 20px; margin-bottom: 25px;">
          
          <!-- 7. Port / Airport Handling -->
          <div class="sea-content-card" style="margin-bottom: 0;">
            <div style="display: flex; align-items: center; gap: 12px; margin-bottom: 15px;">
              <div style="background: rgba(225, 95, 65, 0.1); color: #e15f41; width: 38px; height: 38px; border-radius: 8px; display: flex; align-items: center; justify-content: center; font-size: 1.1rem; flex-shrink: 0;">
                <i class="fas fa-dolly"></i>
              </div>
              <h3 style="margin: 0; font-size: 1.2rem; color: #004d4d; font-family: 'Outfit', sans-serif;">7. Port / Airport Handling</h3>
            </div>
            <ul style="padding-left: 18px; font-size: 0.85rem; line-height: 1.8; color: #475569; margin: 0;">
              <li><strong>Delivery Order (DO) Coordination:</strong> Expedited collection and surrender of DO from shipping lines and airlines.</li>
              <li><strong>CFS / Terminal Handling:</strong> Smooth coordination with Container Freight Stations, port terminals, and air cargo complexes (ACC).</li>
              <li><strong>Container Movement:</strong> Port gate movements, container offloading, de-stuffing, and empty return formalities.</li>
            </ul>
          </div>

          <!-- 8. Inland Transportation -->
          <div class="sea-content-card" style="margin-bottom: 0;">
            <div style="display: flex; align-items: center; gap: 12px; margin-bottom: 15px;">
              <div style="background: rgba(225, 95, 65, 0.1); color: #e15f41; width: 38px; height: 38px; border-radius: 8px; display: flex; align-items: center; justify-content: center; font-size: 1.1rem; flex-shrink: 0;">
                <i class="fas fa-truck-fast"></i>
              </div>
              <h3 style="margin: 0; font-size: 1.2rem; color: #004d4d; font-family: 'Outfit', sans-serif;">8. Inland Transportation</h3>
            </div>
            <ul style="padding-left: 18px; font-size: 0.85rem; line-height: 1.8; color: #475569; margin: 0;">
              <li><strong>Factory & Warehouse Drayage:</strong> Dedicated trucking from seaports (Nhava Sheva, Mundra, Chennai), airports, or local ICDs directly to your facility.</li>
              <li><strong>Pan-India Delivery:</strong> Reliable connectivity across tier-1 and industrial hubs through our nationwide logistics network.</li>
              <li><strong>Multi-Axle & Container Trailers:</strong> Support for 20ft/40ft container trailers, closed body trucks, and specialized flatbeds.</li>
            </ul>
          </div>

        </div>

        <!-- 9. Warehousing & Distribution -->
        <div class="sea-content-card">
          <div style="display: flex; align-items: center; gap: 12px; margin-bottom: 15px;">
            <div style="background: rgba(0, 128, 128, 0.1); color: #008080; width: 38px; height: 38px; border-radius: 8px; display: flex; align-items: center; justify-content: center; font-size: 1.1rem; flex-shrink: 0;">
              <i class="fas fa-boxes-stacked"></i>
            </div>
            <h3 style="margin: 0; font-size: 1.2rem; color: #004d4d; font-family: 'Outfit', sans-serif;">9. Warehousing & Distribution</h3>
          </div>
          <p style="font-size: 0.95rem; line-height: 1.6; color: #475569; margin-bottom: 15px;">
            Flexible intermediate storage and nationwide distribution models for imported inventory:
          </p>
          <div style="display: grid; grid-template-columns: repeat(auto-fit, minmax(260px, 1fr)); gap: 15px;">
            <div style="background: #f8fafc; border: 1px solid #e2e8f0; border-radius: 8px; padding: 15px; border-left: 3px solid #008080;">
              <strong style="color: #004d4d; font-size: 0.95rem; display: block; margin-bottom: 4px;">Customs Bonded Warehousing</strong>
              <p style="font-size: 0.85rem; color: #64748b; margin: 0; line-height: 1.4;">Store imported goods under Section 49 / 59 without immediate customs duty payment until final domestic release.</p>
            </div>
            <div style="background: #f8fafc; border: 1px solid #e2e8f0; border-radius: 8px; padding: 15px; border-left: 3px solid #008080;">
              <strong style="color: #004d4d; font-size: 0.95rem; display: block; margin-bottom: 4px;">General Warehousing & Consolidation</strong>
              <p style="font-size: 0.85rem; color: #64748b; margin: 0; line-height: 1.4;">Modern, secure 3PL warehousing with WMS inventory tracking, pallet storage, and re-packaging services.</p>
            </div>
            <div style="background: #f8fafc; border: 1px solid #e2e8f0; border-radius: 8px; padding: 15px; border-left: 3px solid #008080;">
              <strong style="color: #004d4d; font-size: 0.95rem; display: block; margin-bottom: 4px;">Nationwide Secondary Distribution</strong>
              <p style="font-size: 0.85rem; color: #64748b; margin: 0; line-height: 1.4;">Direct distribution to your retail partners, branch godowns, or end-customers with proof of delivery (POD).</p>
            </div>
          </div>
        </div>

        <!-- FAQs Section -->
        <div class="min-faq-sec mt-5">
          <h3 class="mb-3">Frequently Asked Questions on Import Services</h3>
          
          <div class="min-faq-item">
            <div class="min-faq-header d-flex justify-content-between align-items-center">
              <span>Why is an electronic Bill of Entry mandatory for imports into India?</span>
              <i class="fas fa-chevron-down faq-icon"></i>
            </div>
            <div class="min-faq-body mt-2">
              Indian Customs regulations require every commercial importer to file an electronic Bill of Entry through the ICEGATE portal. It serves as the official legal declaration of imported cargo, enabling customs officers to assess classifications, calculate applicable BCD and IGST duties, and issue the final Out of Charge (OOC) order for cargo release.
            </div>
          </div>

          <div class="min-faq-item">
            <div class="min-faq-header d-flex justify-content-between align-items-center">
              <span>What is the difference between Home Consumption and In-Bond Bill of Entry?</span>
              <i class="fas fa-chevron-down faq-icon"></i>
            </div>
            <div class="min-faq-body mt-2">
              A Home Consumption Bill of Entry (White BoE) is filed when you intend to clear the cargo immediately by paying customs duties upfront. An In-Bond Bill of Entry (Yellow BoE) allows goods to be transferred to a licensed customs bonded warehouse, deferring duty payment until goods are cleared for domestic sale (Ex-Bond Green BoE).
            </div>
          </div>

          <div class="min-faq-item">
            <div class="min-faq-header d-flex justify-content-between align-items-center">
              <span>Can Scan2Freight handle overseas pickup on Ex-Works (EXW) or FOB terms?</span>
              <i class="fas fa-chevron-down faq-icon"></i>
            </div>
            <div class="min-faq-body mt-2">
              Yes. We coordinate door-to-door Ex-Works (EXW) pickups directly from supplier factories overseas, managing local foreign trucking, origin export customs, ocean or air freight, and final delivery anywhere in India. We also handle FOB consignments once cargo is loaded at the origin port.
            </div>
          </div>

          <div class="min-faq-item">
            <div class="min-faq-header d-flex justify-content-between align-items-center">
              <span>How do you handle inland transit from seaports to dry ports (ICDs)?</span>
              <i class="fas fa-chevron-down faq-icon"></i>
            </div>
            <div class="min-faq-body mt-2">
              We arrange direct multimodal container movement via CONCOR rail or dedicated bonded road trailers from gateway seaports (Nhava Sheva, Mundra) directly to inland container depots like ICD Ludhiana, ICD Delhi (TKD), or nearest ICDs for convenient local customs assessment.
            </div>
          </div>
        </div>

        <!-- CTA Section -->
        <div style="background: linear-gradient(135deg, #004d4d, #008080); color: #ffffff; padding: 35px; border-radius: 12px; text-align: center; margin-top: 30px; box-shadow: 0 10px 20px rgba(0, 128, 128, 0.15);">
          <h3 style="font-family: 'Outfit', sans-serif; font-size: 1.8rem; font-weight: 800; margin-bottom: 10px; color: #ffffff;">Ready to Import Cargo to India?</h3>
          <p style="font-size: 1rem; color: rgba(255,255,255,0.9); max-width: 650px; margin: 0 auto 20px;">
            Partner with Scan2Freight for smooth overseas supplier pickup, guaranteed shipping space, and expert electronic customs clearance.
          </p>
          <div style="display: flex; justify-content: center; gap: 20px; flex-wrap: wrap; margin-bottom: 20px;">
            <span style="font-size: 0.95rem; font-weight: 600;"><i class="fas fa-phone-alt" style="color: #e15f41; margin-right: 8px;"></i> +91-8847229778</span>
            <span style="font-size: 0.95rem; font-weight: 600;"><i class="fas fa-envelope" style="color: #e15f41; margin-right: 8px;"></i> info@scan2freight.com</span>
          </div>
          <a href="{{ route('public.quote') }}" class="btn-quote" style="display: inline-block; padding: 12px 35px; background: #e15f41; color: white; border-radius: 30px; text-decoration: none; font-weight: 700; transition: background 0.2s; box-shadow: 0 4px 10px rgba(225,95,65,0.4);">
            Request an Inbound Freight Quote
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

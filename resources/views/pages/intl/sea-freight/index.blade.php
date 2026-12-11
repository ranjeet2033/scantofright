@extends('layouts.app')

<!-- 
  SEO TITLE TAG: Ocean Sea Freight Services India | Seaports & Incoterms | Scan2Freight
  META DESCRIPTION: Comprehensive ocean sea freight forwarding by Scan2Freight. Details on FCL, LCL, global seaports, shipping lanes, Incoterms, & export documents.
  SEO KEYWORDS: sea freight India, ocean shipping lanes Ludhiana, sea export documents India, Incoterms 2020 definitions FOB CIF, marine cargo insurance, seaports
-->

@section('content')
<main class="minimal-service-page">
  <link rel="stylesheet" href="{{ asset('assets/css/intl-services.css') }}?v={{ file_exists(public_path('assets/css/intl-services.css')) ? filemtime(public_path('assets/css/intl-services.css')) : time() }}">

  <!-- JSON-LD Structured Data (Schemas) -->
  <script type="application/ld+json">
  {
    "@@context": "https://schema.org",
    "@@type": "Service",
    "serviceType": "Ocean Sea Freight Logistics",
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
    "description": "Comprehensive ocean sea freight services including FCL, LCL, global shipping lane directories, Incoterms, and customs broker coordination."
  }
  </script>

  <div class="container">
    <!-- Breadcrumb Section -->
    <div class="min-breadcrumb">
      <a href="{{ route('home') }}">Home</a> &nbsp;/&nbsp; 
      <a href="{{ route('services') }}">Services</a> &nbsp;/&nbsp; 
      <span style="color:#008080;">Sea Freight Overview</span>
    </div>

    <!-- Hero Banner -->
    <div class="min-hero" style="--hero-bg: url('{{ asset('images/sea_freight.webp') }}');">
      <span class="min-tag">Maritime Logistics</span>
      <h1><b>Sea</b> Freight Services</h1>
      <p>The ultimate guide to global ocean shipping, port networks, shipping lanes, and maritime regulations.</p>
    </div>

    <!-- Two Column Layout -->
    <div class="sea-layout">
      
      <!-- Left Column: Sticky Sidebar -->
      <aside class="sea-sidebar">
        <h3>Sea Freight Services</h3>
        <ul class="sea-sidebar-menu">
          <li class="sea-sidebar-item active">
            <a href="{{ route('sea-freight') }}">
              <i class="fas fa-info-circle"></i> Overview & Guide
            </a>
          </li>
          <li class="sea-sidebar-item">
            <a href="{{ route('sea-freight.fcl') }}">
              <i class="fas fa-ship"></i> FCL Services
            </a>
          </li>
          <li class="sea-sidebar-item">
            <a href="{{ route('sea-freight.lcl') }}">
              <i class="fas fa-cubes"></i> LCL Consolidation
            </a>
          </li>
          <li class="sea-sidebar-item">
            <a href="{{ route('sea-freight.roro-breakbulk') }}">
              <i class="fas fa-anchor"></i> RoRo & Breakbulk
            </a>
          </li>
          <li class="sea-sidebar-item">
            <a href="{{ route('import-services') }}">
              <i class="fas fa-file-import"></i> Import Services
            </a>
          </li>
        </ul>

        <div class="sea-sidebar-cta">
          <h4>Need Ocean Services?</h4>
          <p>Contact our maritime logistics team to secure container capacity across global shipping routes.</p>
          <a href="{{ route('public.quote') }}" class="btn-sidebar-quote">Contact Us</a>
        </div>
      </aside>

      <!-- Right Column: Content Area -->
      <div class="sea-content">
        
        <!-- Overview Card -->
        <div class="sea-content-card">
          <h2>International Sea Cargo Solutions</h2>
          <p style="font-size: 0.95rem; line-height: 1.6; color: #475569; margin-bottom: 15px;">
            At Scan2Freight, we manage global maritime logistics through contracted alliances with leading steamship lines. Our services are tailored to support exporters from major industrial hubs, providing secure container transport to key international ports.
          </p>
          <p style="font-size: 0.95rem; line-height: 1.6; color: #475569; margin-bottom: 0;">
            Whether you require full container capacity (FCL), consolidated groupage (LCL), or Roll-on/Roll-off transport for heavy rolling machinery, we coordinate trucking, inland customs depot operations, and destination terminal deliveries.
          </p>
        </div>

        <!-- Specialized Sub-Services Grid -->
        <h2 style="font-family: 'Outfit', sans-serif; font-size: 1.4rem; font-weight: 800; color: #004d4d; margin-top: 30px; margin-bottom: 20px;">Specialized Ocean Freight Solutions</h2>
        <div class="min-features" style="margin-bottom: 30px;">
          <div class="min-feature">
            <div class="min-icon"><i class="fas fa-ship"></i></div>
            <h3>FCL Services</h3>
            <p>Full Container Load (FCL) means one shipper uses an entire container exclusively. The cargo is packed, sealed at the origin, and only opened at the final destination.</p>
            <a href="{{ route('sea-freight.fcl') }}" style="font-size: 0.8rem; font-weight: 700; color: #e15f41; margin-top: 10px; display: inline-block;">Learn More <i class="fas fa-arrow-right" style="font-size: 0.75rem;"></i></a>
          </div>
          <div class="min-feature">
            <div class="min-icon"><i class="fas fa-cubes"></i></div>
            <h3>LCL Consolidation</h3>
            <p>Cost-effective shared container space pooling multiple consignments into scheduled boxes at specialized CFS hubs.</p>
            <a href="{{ route('sea-freight.lcl') }}" style="font-size: 0.8rem; font-weight: 700; color: #e15f41; margin-top: 10px; display: inline-block;">Learn More <i class="fas fa-arrow-right" style="font-size: 0.75rem;"></i></a>
          </div>
          <div class="min-feature">
            <div class="min-icon"><i class="fas fa-anchor"></i></div>
            <h3>RoRo & Breakbulk</h3>
            <p>Dedicated maritime shipping for heavy machinery, motorized industrial equipment, and non-containerized cargo.</p>
            <a href="{{ route('sea-freight.roro-breakbulk') }}" style="font-size: 0.8rem; font-weight: 700; color: #e15f41; margin-top: 10px; display: inline-block;">Learn More <i class="fas fa-arrow-right" style="font-size: 0.75rem;"></i></a>
          </div>
        </div>

        <!-- Process for FCL Container Consignment -->
        <div class="sea-content-card">
          <h2 style="font-size: 1.35rem; color: #004d4d; margin-bottom: 10px;">SCAN2FREIGHT SERVES FOR FCL CONTAINER</h2>
          <p style="font-size: 0.95rem; line-height: 1.6; color: #475569; margin-bottom: 20px;">
            Full Container Load (FCL) means one shipper uses an entire container exclusively. The cargo is packed, sealed at the origin, and only opened at the final destination. Scan2Freight provides end-to-end service coverage across every stage:
          </p>

          <div style="display: grid; grid-template-columns: repeat(auto-fit, minmax(260px, 1fr)); gap: 15px;">
            <div style="background: #f8fafc; border: 1px solid #e2e8f0; border-radius: 8px; padding: 15px; border-left: 3px solid #008080;">
              <strong style="color: #004d4d; font-size: 0.95rem; display: block; margin-bottom: 5px;">1. Pickup of Cargo</strong>
              <p style="font-size: 0.85rem; color: #64748b; margin: 0; line-height: 1.4;">Pick up of the cargo from the exporter warehouse or factory.</p>
            </div>
            <div style="background: #f8fafc; border: 1px solid #e2e8f0; border-radius: 8px; padding: 15px; border-left: 3px solid #008080;">
              <strong style="color: #004d4d; font-size: 0.95rem; display: block; margin-bottom: 5px;">2. Booking & Vessel Space</strong>
              <p style="font-size: 0.85rem; color: #64748b; margin: 0; line-height: 1.4;">After negotiation of the freight as per contract, apply space with the shipping line and arrange vessel space with ocean carriers.</p>
            </div>
            <div style="background: #f8fafc; border: 1px solid #e2e8f0; border-radius: 8px; padding: 15px; border-left: 3px solid #008080;">
              <strong style="color: #004d4d; font-size: 0.95rem; display: block; margin-bottom: 5px;">3. Release of Empty Container</strong>
              <p style="font-size: 0.85rem; color: #64748b; margin: 0; line-height: 1.4;">After booking confirmation release from shipping line, assist client for empty container release.</p>
            </div>
            <div style="background: #f8fafc; border: 1px solid #e2e8f0; border-radius: 8px; padding: 15px; border-left: 3px solid #008080;">
              <strong style="color: #004d4d; font-size: 0.95rem; display: block; margin-bottom: 5px;">4. Custom Clearance</strong>
              <p style="font-size: 0.85rem; color: #64748b; margin: 0; line-height: 1.4;">File checklist, and after shipper finalisation, arrange shipping bill.</p>
            </div>
            <div style="background: #f8fafc; border: 1px solid #e2e8f0; border-radius: 8px; padding: 15px; border-left: 3px solid #008080;">
              <strong style="color: #004d4d; font-size: 0.95rem; display: block; margin-bottom: 5px;">5. Container Stuffing</strong>
              <p style="font-size: 0.85rem; color: #64748b; margin: 0; line-height: 1.4;">Following shipping bill & empty release, assist for container stuffing as per client clearance plan.</p>
            </div>
            <div style="background: #f8fafc; border: 1px solid #e2e8f0; border-radius: 8px; padding: 15px; border-left: 3px solid #008080;">
              <strong style="color: #004d4d; font-size: 0.95rem; display: block; margin-bottom: 5px;">6. Inland Transport</strong>
              <p style="font-size: 0.85rem; color: #64748b; margin: 0; line-height: 1.4;">Assist for container movement by rail/road for inland cargo transport to the seaport.</p>
            </div>
            <div style="background: #f8fafc; border: 1px solid #e2e8f0; border-radius: 8px; padding: 15px; border-left: 3px solid #008080;">
              <strong style="color: #004d4d; font-size: 0.95rem; display: block; margin-bottom: 5px;">7. Documentation</strong>
              <p style="font-size: 0.85rem; color: #64748b; margin: 0; line-height: 1.4;">Assist with customs documentation, manage Bill of Lading as per shipping instructions, and finalise/release as per client instructions.</p>
            </div>
            <div style="background: #f8fafc; border: 1px solid #e2e8f0; border-radius: 8px; padding: 15px; border-left: 3px solid #008080;">
              <strong style="color: #004d4d; font-size: 0.95rem; display: block; margin-bottom: 5px;">8. Tracking & Visibility</strong>
              <p style="font-size: 0.85rem; color: #64748b; margin: 0; line-height: 1.4;">Provide milestone and real-time ocean visibility and assist client with tracking details sent by the shipping line.</p>
            </div>
          </div>
          <div style="margin-top: 20px; text-align: right;">
            <a href="{{ route('sea-freight.fcl') }}" style="font-size: 0.85rem; font-weight: 700; color: #e15f41; text-decoration: none;">View Detailed FCL Container Dimensions & Guide &rarr;</a>
          </div>
        </div>

        <!-- Global Seaports Card Grid -->
        <div class="sea-content-card">
          <h2>Major Seaports & Global Hubs We Operate Through</h2>
          <p style="font-size: 0.95rem; line-height: 1.5; color: #64748b; margin-bottom: 20px;">We coordinate container logistics, dry port filings, and ocean terminal bookings across these vital international seaports:</p>
          
          <div class="seaport-grid">
            <div class="seaport-card">
              <div class="seaport-code">NSA</div>
              <div class="seaport-info">
                <div class="seaport-name">Nhava Sheva (JNPT)</div>
                <div class="seaport-location">Mumbai, India</div>
              </div>
            </div>
            <div class="seaport-card">
              <div class="seaport-code">MUN</div>
              <div class="seaport-info">
                <div class="seaport-name">Mundra Port</div>
                <div class="seaport-location">Gujarat, India</div>
              </div>
            </div>
            <div class="seaport-card">
              <div class="seaport-code">MAA</div>
              <div class="seaport-info">
                <div class="seaport-name">Chennai Port</div>
                <div class="seaport-location">Chennai, India</div>
              </div>
            </div>
            <div class="seaport-card">
              <div class="seaport-code">SIN</div>
              <div class="seaport-info">
                <div class="seaport-name">Port of Singapore</div>
                <div class="seaport-location">Singapore</div>
              </div>
            </div>
            <div class="seaport-card">
              <div class="seaport-code">RTM</div>
              <div class="seaport-info">
                <div class="seaport-name">Port of Rotterdam</div>
                <div class="seaport-location">Netherlands</div>
              </div>
            </div>
            <div class="seaport-card">
              <div class="seaport-code">SHA</div>
              <div class="seaport-info">
                <div class="seaport-name">Port of Shanghai</div>
                <div class="seaport-location">China</div>
              </div>
            </div>
            <div class="seaport-card">
              <div class="seaport-code">JEA</div>
              <div class="seaport-info">
                <div class="seaport-name">Jebel Ali Port</div>
                <div class="seaport-location">Dubai, UAE</div>
              </div>
            </div>
            <div class="seaport-card">
              <div class="seaport-code">LAX</div>
              <div class="seaport-info">
                <div class="seaport-name">Port of Los Angeles</div>
                <div class="seaport-location">California, USA</div>
              </div>
            </div>
            <div class="seaport-card">
              <div class="seaport-code">ANR</div>
              <div class="seaport-info">
                <div class="seaport-name">Port of Antwerp</div>
                <div class="seaport-location">Belgium</div>
              </div>
            </div>
            <div class="seaport-card">
              <div class="seaport-code">HAM</div>
              <div class="seaport-info">
                <div class="seaport-name">Port of Hamburg</div>
                <div class="seaport-location">Germany</div>
              </div>
            </div>
            <div class="seaport-card">
              <div class="seaport-code">TYO</div>
              <div class="seaport-info">
                <div class="seaport-name">Port of Tokyo</div>
                <div class="seaport-location">Japan</div>
              </div>
            </div>
            <div class="seaport-card">
              <div class="seaport-code">SYD</div>
              <div class="seaport-info">
                <div class="seaport-name">Port of Sydney</div>
                <div class="seaport-location">Australia</div>
              </div>
            </div>
          </div>
        </div>

        <!-- Shipping Lanes & Port Hubs -->
        <div class="sea-content-card">
          <h2>Core Ocean Shipping Lanes & Port Hubs</h2>
          <p style="font-size: 0.95rem; line-height: 1.6; color: #475569; margin-bottom: 20px;">
            Connecting Indian manufacturing hubs directly to primary global ocean destinations:
          </p>
          <div class="table-responsive" style="overflow-x: auto;">
            <table class="table" style="width: 100%; border-collapse: collapse; font-size: 0.9rem; text-align: left; margin-bottom: 0;">
              <thead>
                <tr style="background: #f1f2f6; border-bottom: 2px solid #e2e8f0; color: #004d4d; font-weight: 700;">
                  <th style="padding: 12px 15px;">Shipping Lane</th>
                  <th style="padding: 12px 15px;">Key Seaport Hubs</th>
                  <th style="padding: 12px 15px;">Service Scope</th>
                </tr>
              </thead>
              <tbody>
                <tr style="border-bottom: 1px solid #e2e8f0;">
                  <td style="padding: 12px 15px; font-weight: 600;">India to North America</td>
                  <td style="padding: 12px 15px;">New York, Los Angeles, Savannah</td>
                  <td style="padding: 12px 15px; color: #008080; font-weight: 600;">Direct & Transshipment FCL / LCL</td>
                </tr>
                <tr style="border-bottom: 1px solid #e2e8f0;">
                  <td style="padding: 12px 15px; font-weight: 600;">India to Northern Europe</td>
                  <td style="padding: 12px 15px;">Rotterdam, Hamburg, Antwerp, Felixstowe</td>
                  <td style="padding: 12px 15px; color: #008080; font-weight: 600;">Weekly Scheduled Liner Service</td>
                </tr>
                <tr style="border-bottom: 1px solid #e2e8f0;">
                  <td style="padding: 12px 15px; font-weight: 600;">India to Middle East</td>
                  <td style="padding: 12px 15px;">Jebel Ali (Dubai), Jeddah, Dammam</td>
                  <td style="padding: 12px 15px; color: #008080; font-weight: 600;">High-Frequency Feeder & Direct</td>
                </tr>
                <tr style="border-bottom: 1px solid #e2e8f0;">
                  <td style="padding: 12px 15px; font-weight: 600;">India to Southeast Asia</td>
                  <td style="padding: 12px 15px;">Singapore, Port Klang, Bangkok</td>
                  <td style="padding: 12px 15px; color: #008080; font-weight: 600;">Direct Major Port Pairings</td>
                </tr>
                <tr style="border-bottom: 1px solid #e2e8f0;">
                  <td style="padding: 12px 15px; font-weight: 600;">India to East Asia</td>
                  <td style="padding: 12px 15px;">Shanghai, Tokyo, Busan</td>
                  <td style="padding: 12px 15px; color: #008080; font-weight: 600;">Direct Liner Bookings</td>
                </tr>
                <tr style="border-bottom: 1px solid #e2e8f0;">
                  <td style="padding: 12px 15px; font-weight: 600;">India to Oceania</td>
                  <td style="padding: 12px 15px;">Sydney, Melbourne, Auckland</td>
                  <td style="padding: 12px 15px; color: #008080; font-weight: 600;">Full Container & Consolidation</td>
                </tr>
              </tbody>
            </table>
          </div>
        </div>

        <!-- Landlocked Transit Corridors (Mongolia & Africa) -->
        <div class="sea-content-card">
          <h2>Specialized Landlocked Transit Corridors (Mongolia & Africa)</h2>
          <p style="font-size: 0.95rem; line-height: 1.6; color: #475569; margin-bottom: 15px;">
            Shipping cargo to landlocked countries requires specialized intermodal routing. Because these nations lack direct coastlines, ocean cargo must land at a nearby coastal **Gateway Seaport**, clear international transit customs, and proceed overland via dedicated rail or road transport corridors.
          </p>

          <h3 style="font-family: 'Outfit', sans-serif; font-size: 1.15rem; font-weight: 700; color: #004d4d; margin-top: 20px; margin-bottom: 12px;">1. Mongolia Intermodal Corridor</h3>
          <p style="font-size: 0.9rem; line-height: 1.6; color: #475569; margin-bottom: 10px;">
            Mongolia is completely landlocked between Russia and China. We coordinate container staging and rail transfers along the following routes:
          </p>
          <ul style="padding-left: 20px; font-size: 0.9rem; line-height: 1.7; color: #475569; margin-bottom: 15px;">
            <li><strong>Gateway Seaport:</strong> **Tianjin Port (TSN)**, China. Cargo ships from Mundra/Mumbai to Tianjin.</li>
            <li><strong>Overland Rail:</strong> Containers are transferred from vessel deck onto international railcars, clearing transit customs at the Erlian/Zamin-Uud border crossing directly to Ulaanbaatar, Mongolia.</li>
            <li><strong>Key Custom Documents:</strong> Chinese Transit Customs Declaration, Commercial Invoice, Packing List, Master B/L (marked "In Transit to Mongolia").</li>
          </ul>

          <h3 style="font-family: 'Outfit', sans-serif; font-size: 1.15rem; font-weight: 700; color: #004d4d; margin-top: 20px; margin-bottom: 12px;">2. East African Landlocked Corridors (Uganda, Rwanda, South Sudan)</h3>
          <p style="font-size: 0.9rem; line-height: 1.6; color: #475569; margin-bottom: 10px;">
            Serving East Africa's major inland hubs requires direct connections from Indian seaports to Kenya or Tanzania:
          </p>
          <ul style="padding-left: 20px; font-size: 0.9rem; line-height: 1.7; color: #475569; margin-bottom: 15px;">
            <li><strong>Northern Corridor:</strong> Cargo lands at **Mombasa Port (MBA)**, Kenya. Transported overland via highway or standard gauge railway (SGR) to Nairobi, Kampala (Uganda), Kigali (Rwanda), and Juba (South Sudan).</li>
            <li><strong>Central Corridor:</strong> Cargo lands at **Dar es Salaam Port (DAR)**, Tanzania. Routed overland via road/rail directly to Bujumbura (Burundi) and Rwanda.</li>
            <li><strong>Transit Bonds:</strong> We file Electronic Cargo Tracking System (ECTS) transit seals to prevent local taxation during cross-border transit.</li>
          </ul>

          <h3 style="font-family: 'Outfit', sans-serif; font-size: 1.15rem; font-weight: 700; color: #004d4d; margin-top: 20px; margin-bottom: 12px;">3. Southern African Landlocked Corridors (Zambia, Zimbabwe, Malawi)</h3>
          <p style="font-size: 0.9rem; line-height: 1.6; color: #475569; margin-bottom: 10px;">
            Southern Africa is connected via high-capacity road freight corridors from major regional ports:
          </p>
          <ul style="padding-left: 20px; font-size: 0.9rem; line-height: 1.7; color: #475569; margin-bottom: 0;">
            <li><strong>Durban Corridor:</strong> Landing at **Durban Port (DUR)**, South Africa, and routed via truck lanes north to Harare (Zimbabwe), Lusaka (Zambia), and Malawi.</li>
            <li><strong>Beira & Nacala Corridors:</strong> Landing at **Beira Port (BEI)**, Mozambique, providing the shortest overland road connection to Malawi and Zimbabwe.</li>
          </ul>
        </div>

        <!-- Required Export Documents -->
        <div class="sea-content-card">
          <h2>Essential Ocean Export Documentation Checklist</h2>
          <p style="font-size: 0.95rem; line-height: 1.6; color: #475569; margin-bottom: 20px;">
            To guarantee smooth customs clearances at inland dry ports and maritime export gateways, exporters must prepare the following documentation:
          </p>
          <ul style="padding-left: 20px; font-size: 0.9rem; line-height: 1.8; color: #475569; margin-bottom: 0;">
            <li><strong>Commercial Invoice (CI):</strong> Detailed list of products, weights, values, and transaction currencies.</li>
            <li><strong>Packing List (PL):</strong> Details the box count, pallet configurations, itemized contents, and physical box sizes.</li>
            <li><strong>Bill of Lading (B/L):</strong> Issued by the carrier. Master B/L (MBL) covers the full ship container, and House B/L (HBL) covers LCL buyers.</li>
            <li><strong>Shipping Bill:</strong> The key export customs clearance declaration processed through the ICEGATE electronic system in India.</li>
            <li><strong>Certificate of Origin (COO):</strong> Attests the manufacturing country, crucial for duty calculations at destination.</li>
            <li><strong>Material Safety Data Sheet (MSDS):</strong> Required for chemical and battery cargos to verify hazardous levels.</li>
          </ul>
        </div>

        <!-- Incoterms Guide -->
        <div class="sea-content-card">
          <h2>Incoterms 2020 Trade Guide</h2>
          <p style="font-size: 0.95rem; line-height: 1.6; color: #475569; margin-bottom: 20px;">
            Incoterms define transaction responsibilities, shipping capabilities, and risk transfers between sellers and buyers:
          </p>
          <div style="display: grid; grid-template-columns: repeat(auto-fit, minmax(260px, 1fr)); gap: 15px;">
            <div style="background: #f8fafc; padding: 15px; border-radius: 8px; border-left: 3px solid #008080;">
              <strong style="color:#004d4d; font-size:0.95rem;">FOB (Free On Board)</strong>
              <p style="font-size:0.8rem; color:#64748b; margin-top:5px; line-height:1.4;">Seller handles transport to the origin port and export customs. Buyer manages ocean shipping and destination transport.</p>
            </div>
            <div style="background: #f8fafc; padding: 15px; border-radius: 8px; border-left: 3px solid #008080;">
              <strong style="color:#004d4d; font-size:0.95rem;">CIF (Cost, Insurance & Freight)</strong>
              <p style="font-size:0.8rem; color:#64748b; margin-top:5px; line-height:1.4;">Seller handles shipping and basic marine insurance up to the destination seaport. Buyer clears customs on arrival.</p>
            </div>
            <div style="background: #f8fafc; padding: 15px; border-radius: 8px; border-left: 3px solid #008080;">
              <strong style="color:#004d4d; font-size:0.95rem;">EXW (Ex Works)</strong>
              <p style="font-size:0.8rem; color:#64748b; margin-top:5px; line-height:1.4;">Buyer assumes total responsibility at the seller's factory gate including all loading, customs, and ocean freight.</p>
            </div>
            <div style="background: #f8fafc; padding: 15px; border-radius: 8px; border-left: 3px solid #008080;">
              <strong style="color:#004d4d; font-size:0.95rem;">DDP (Delivered Duty Paid)</strong>
              <p style="font-size:0.8rem; color:#64748b; margin-top:5px; line-height:1.4;">Seller assumes all shipping, customs brokerage, and local duties, delivering directly to the buyer's destination warehouse door.</p>
            </div>
          </div>
        </div>

        <!-- Marine Cargo Insurance -->
        <div class="sea-content-card">
          <h2>Marine Cargo Insurance & Risk Coverage</h2>
          <p style="font-size: 0.95rem; line-height: 1.6; color: #475569; margin-bottom: 15px;">
            Ocean voyages carry risks of storm damage, container losses, or general average declarations. We coordinate complete marine cargo coverage under:
          </p>
          <ul style="padding-left: 20px; font-size: 0.9rem; line-height: 1.7; color: #475569; margin-bottom: 0;">
            <li><strong>Institute Cargo Clauses (A):</strong> Comprehensive 'All Risks' coverage, covering physical loss or damage from external causes.</li>
            <li><strong>Institute Cargo Clauses (B):</strong> Intermediate cover, protecting against named risks such as ship stranding, collisions, fires, and washing overboard.</li>
            <li><strong>Institute Cargo Clauses (C):</strong> Basic named perils cover, typically protecting against major accidents, ship sinking, or collisions.</li>
          </ul>
        </div>

        <!-- FAQ Accordion -->
        <div class="min-faq-sec mt-5">
          <h3 class="mb-3">General Sea Freight FAQ</h3>
          
          <div class="min-faq-item">
            <div class="min-faq-header d-flex justify-content-between align-items-center">
              <span>What is a Bill of Lading (B/L) and why is it needed?</span>
              <i class="fas fa-chevron-down faq-icon"></i>
            </div>
            <div class="min-faq-body mt-2">
              The Bill of Lading is the official contract of carriage issued by the ocean carrier. It serves as a receipt of cargo, evidence of contract, and a document of title required to claim goods at the destination port.
            </div>
          </div>

          <div class="min-faq-item">
            <div class="min-faq-header d-flex justify-content-between align-items-center">
              <span>How is inland container transport managed?</span>
              <i class="fas fa-chevron-down faq-icon"></i>
            </div>
            <div class="min-faq-body mt-2">
              Exports are cleared at local Inland Container Depots (ICDs) and shipped via dedicated cargo trains directly to seaport container docks for efficient vessel loading.
            </div>
          </div>

          <div class="min-faq-item">
            <div class="min-faq-header d-flex justify-content-between align-items-center">
              <span>What is General Average in maritime law?</span>
              <i class="fas fa-chevron-down faq-icon"></i>
            </div>
            <div class="min-faq-body mt-2">
              General Average is a legal principle where all cargo owners share proportionately in any loss or cost incurred during a marine emergency to save the vessel and cargo.
            </div>
          </div>
        </div>

        <!-- CTA Section -->
        <div style="background: linear-gradient(135deg, #004d4d, #008080); color: #ffffff; padding: 35px; border-radius: 12px; text-align: center; margin-top: 30px; box-shadow: 0 10px 20px rgba(0, 128, 128, 0.15);">
          <h3 style="font-family: 'Outfit', sans-serif; font-size: 1.8rem; font-weight: 800; margin-bottom: 10px; color: #ffffff;">Optimize Your Supply Chain</h3>
          <p style="font-size: 1rem; color: rgba(255,255,255,0.9); max-width: 600px; margin: 0 auto 20px;">
            Book FCL and LCL container slots on scheduled vessels to global seaports.
          </p>
          <a href="{{ route('public.quote') }}" class="btn-quote" style="display: inline-block; padding: 12px 35px; background: #e15f41; color: white; border-radius: 30px; text-decoration: none; font-weight: 700; transition: background 0.2s; box-shadow: 0 4px 10px rgba(225,95,65,0.4);">
            Contact Our Team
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

  /* Seaport Grid Styles */
  .seaport-grid {
    display: grid;
    grid-template-columns: repeat(auto-fill, minmax(260px, 1fr));
    gap: 15px;
    margin-top: 20px;
  }
  .seaport-card {
    display: flex;
    align-items: center;
    gap: 15px;
    background: #f8fafc;
    border: 1px solid #e2e8f0;
    border-radius: 10px;
    padding: 12px 15px;
    transition: all 0.2s ease;
  }
  .seaport-card:hover {
    transform: translateY(-2px);
    border-color: #008080;
    box-shadow: 0 4px 10px rgba(0, 128, 128, 0.05);
  }
  .seaport-code {
    font-family: 'Outfit', sans-serif;
    font-size: 1rem;
    font-weight: 800;
    color: #008080;
    background: rgba(0, 128, 128, 0.08);
    padding: 6px 12px;
    border-radius: 6px;
    min-width: 60px;
    text-align: center;
  }
  .seaport-info {
    display: flex;
    flex-direction: column;
    line-height: 1.3;
  }
  .seaport-name {
    font-size: 0.9rem;
    font-weight: 700;
    color: #004d4d;
  }
  .seaport-location {
    font-size: 0.8rem;
    color: #64748b;
    margin-top: 2px;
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

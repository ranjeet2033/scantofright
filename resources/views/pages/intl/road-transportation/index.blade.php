@extends('layouts.app')

<!-- 
  SEO TITLE TAG: Road Transport & Highway Trucking India | Scan2Freight
  META DESCRIPTION: Professional road transport & cross-border trucking by Scan2Freight. Highway freight corridors, Incoterms, Carriage by Road Act, & custom bonds. Get rates!
  SEO KEYWORDS: road transport India, highway trucking Ludhiana, domestic road freight corridors, inland Incoterms FCA CPT, Carriage by Road Act 2007, e-way bill compliance
-->

@section('content')
<main class="minimal-service-page">
  <link rel="stylesheet" href="{{ asset('assets/css/intl-services.css') }}?v={{ file_exists(public_path('assets/css/intl-services.css')) ? filemtime(public_path('assets/css/intl-services.css')) : time() }}">

  <!-- JSON-LD Structured Data (Schemas) -->
  <script type="application/ld+json">
  {
    "@@context": "https://schema.org",
    "@@type": "Service",
    "serviceType": "Inland Road Transportation Logistics",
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
    "areaServed": "India, Nepal, Bangladesh, Bhutan",
    "description": "Comprehensive road transport logistics including FTL, LTL, highway freight routes, inland Incoterms, and road act liability coverages."
  }
  </script>

  <div class="container">
    <!-- Breadcrumb Section -->
    <div class="min-breadcrumb">
      <a href="{{ route('home') }}">Home</a> &nbsp;/&nbsp; 
      <a href="{{ route('services') }}">Services</a> &nbsp;/&nbsp; 
      <span style="color:#008080;">Road Transport Overview</span>
    </div>

    <!-- Hero Banner -->
    <div class="min-hero" style="--hero-bg: url('{{ asset('images/ground_transport.webp') }}');">
      <span class="min-tag">Cross-Border Trucking</span>
      <h1><b>Road</b> Transport Services</h1>
      <p>The ultimate guide to national highway corridors, carrier liabilities, inland Incoterms, and cross-border trucking compliance.</p>
    </div>

    <!-- Two Column Layout -->
    <div class="sea-layout">
      
      <!-- Left Column: Sticky Sidebar -->
      <aside class="sea-sidebar">
        <h3>Road Transport</h3>
        <ul class="sea-sidebar-menu">
          <li class="sea-sidebar-item active">
            <a href="{{ route('road-transportation') }}">
              <i class="fas fa-info-circle"></i> Overview & Guide
            </a>
          </li>
          <li class="sea-sidebar-item">
            <a href="{{ route('road-transportation.ftl') }}">
              <i class="fas fa-truck"></i> FTL Full Truckload
            </a>
          </li>
          <li class="sea-sidebar-item">
            <a href="{{ route('road-transportation.ltl') }}">
              <i class="fas fa-truck-loading"></i> LTL Groupage
            </a>
          </li>
          <li class="sea-sidebar-item">
            <a href="{{ route('road-transportation.heavy-haulage') }}">
              <i class="fas fa-trailer"></i> ODC & Heavy Haulage
            </a>
          </li>
        </ul>

        <div class="sea-sidebar-cta">
          <h4>Need Truck Rates?</h4>
          <p>Get instant FTL and LTL transit tariffs for domestic and cross-border lanes.</p>
          <a href="{{ route('public.quote') }}" class="btn-sidebar-quote">Get a Quote</a>
        </div>
      </aside>

      <!-- Right Column: Content Area -->
      <div class="sea-content">
        
        <!-- Overview Card -->
        <div class="sea-content-card">
          <h2>National & International Road Freight Solutions</h2>
          <p style="font-size: 0.95rem; line-height: 1.6; color: #475569; margin-bottom: 15px;">
            Road transportation forms the backbone of global supply chains. At Scan2Freight, we coordinate premium trucking networks across India, as well as direct cross-border trade routes to neighboring landlocked and sovereign nations.
          </p>
          <p style="font-size: 0.95rem; line-height: 1.6; color: #475569; margin-bottom: 0;">
            Operating out of industrial hubs like Ludhiana, we connect manufacturers directly to major coastal seaports (Mundra, Mumbai, Kolkata) and dry ports (ICDs) via flatbeds, container body trucks, and specialized heavy haulage lowbeds.
          </p>
        </div>

        <!-- Truck Fleet specifications -->
        <div class="sea-content-card">
          <h2>Standard Commercial Truck Fleet Specifications</h2>
          <p style="font-size: 0.95rem; line-height: 1.6; color: #475569; margin-bottom: 20px;">
            Select the most appropriate truck fleet capacity for your cargo dimensions and gross weight:
          </p>
          <div class="table-responsive" style="overflow-x: auto;">
            <table class="table" style="width: 100%; border-collapse: collapse; font-size: 0.9rem; text-align: left; margin-bottom: 0;">
              <thead>
                <tr style="background: #f1f2f6; border-bottom: 2px solid #e2e8f0; color: #004d4d; font-weight: 700;">
                  <th style="padding: 12px 15px;">Vehicle Type</th>
                  <th style="padding: 12px 15px;">Dimensions (L x W x H)</th>
                  <th style="padding: 12px 15px;">Max Payload</th>
                  <th style="padding: 12px 15px;">Best Suited For</th>
                </tr>
              </thead>
              <tbody>
                <tr style="border-bottom: 1px solid #e2e8f0;">
                  <td style="padding: 12px 15px; font-weight: 600;">19ft Closed Container</td>
                  <td style="padding: 12px 15px;">19' x 7.5' x 7.5'</td>
                  <td style="padding: 12px 15px; font-weight: 600; color: #008080;">7,000 kg</td>
                  <td style="padding: 12px 15px;">Mid-volume electronics, garments, auto parts</td>
                </tr>
                <tr style="border-bottom: 1px solid #e2e8f0;">
                  <td style="padding: 12px 15px; font-weight: 600;">32ft Single Axle Container</td>
                  <td style="padding: 12px 15px;">32' x 8' x 8'</td>
                  <td style="padding: 12px 15px; font-weight: 600; color: #008080;">7,500 kg</td>
                  <td style="padding: 12px 15px;">Lightweight FMCG, bulk packaging materials</td>
                </tr>
                <tr style="border-bottom: 1px solid #e2e8f0;">
                  <td style="padding: 12px 15px; font-weight: 600;">32ft Multi-Axle Container</td>
                  <td style="padding: 12px 15px;">32' x 8' x 8'</td>
                  <td style="padding: 12px 15px; font-weight: 600; color: #008080;">15,000 kg</td>
                  <td style="padding: 12px 15px;">Heavy machinery, industrial metals, copper reels</td>
                </tr>
                <tr style="border-bottom: 1px solid #e2e8f0;">
                  <td style="padding: 12px 15px; font-weight: 600;">Trailer Flatbed (40ft)</td>
                  <td style="padding: 12px 15px;">40' x 8' x 8.5'</td>
                  <td style="padding: 12px 15px; font-weight: 600; color: #008080;">28,000 kg</td>
                  <td style="padding: 12px 15px;">Sea containers (FCL), pipes, girders, steel plate rolls</td>
                </tr>
              </tbody>
            </table>
          </div>
        </div>

        <!-- Domestic Highway Corridors -->
        <div class="sea-content-card">
          <h2>Core Domestic Highway Corridors & Transport Schedules</h2>
          <p style="font-size: 0.95rem; line-height: 1.6; color: #475569; margin-bottom: 20px;">
            Routing commercial cargo from our main dispatch depots in Ludhiana (Punjab) along key national highway routes:
          </p>
          <div class="table-responsive" style="overflow-x: auto;">
            <table class="table" style="width: 100%; border-collapse: collapse; font-size: 0.9rem; text-align: left; margin-bottom: 0;">
              <thead>
                <tr style="background: #f1f2f6; border-bottom: 2px solid #e2e8f0; color: #004d4d; font-weight: 700;">
                  <th style="padding: 12px 15px;">Destination City/Port</th>
                  <th style="padding: 12px 15px;">Primary Highway Route</th>
                  <th style="padding: 12px 15px;">Approx. Distance</th>
                  <th style="padding: 12px 15px;">Service Frequency</th>
                </tr>
              </thead>
              <tbody>
                <tr style="border-bottom: 1px solid #e2e8f0;">
                  <td style="padding: 12px 15px; font-weight: 600;">Mundra Port (Gujarat)</td>
                  <td style="padding: 12px 15px;">NH-48 & NH-15 (Western Corridor)</td>
                  <td style="padding: 12px 15px;">1,150 km</td>
                  <td style="padding: 12px 15px; color: #008080; font-weight: 600;">Daily Direct Dispatch</td>
                </tr>
                <tr style="border-bottom: 1px solid #e2e8f0;">
                  <td style="padding: 12px 15px; font-weight: 600;">Nhava Sheva Port (Mumbai)</td>
                  <td style="padding: 12px 15px;">NH-44 & NH-48 (Central-West Trunk Route)</td>
                  <td style="padding: 12px 15px;">1,450 km</td>
                  <td style="padding: 12px 15px; color: #008080; font-weight: 600;">Daily Direct Dispatch</td>
                </tr>
                <tr style="border-bottom: 1px solid #e2e8f0;">
                  <td style="padding: 12px 15px; font-weight: 600;">Delhi NCR</td>
                  <td style="padding: 12px 15px;">NH-44 (Northern Trunk Route)</td>
                  <td style="padding: 12px 15px;">320 km</td>
                  <td style="padding: 12px 15px; color: #008080; font-weight: 600;">Same-Day & Next-Day Runs</td>
                </tr>
                <tr style="border-bottom: 1px solid #e2e8f0;">
                  <td style="padding: 12px 15px; font-weight: 600;">Kolkata Port (West Bengal)</td>
                  <td style="padding: 12px 15px;">NH-19 (East-West Highway System)</td>
                  <td style="padding: 12px 15px;">1,650 km</td>
                  <td style="padding: 12px 15px; color: #008080; font-weight: 600;">Scheduled Direct Service</td>
                </tr>
                <tr style="border-bottom: 1px solid #e2e8f0;">
                  <td style="padding: 12px 15px; font-weight: 600;">Chennai Port (Tamil Nadu)</td>
                  <td style="padding: 12px 15px;">NH-44 (North-South Golden Quadrilateral)</td>
                  <td style="padding: 12px 15px;">2,450 km</td>
                  <td style="padding: 12px 15px; color: #008080; font-weight: 600;">Scheduled Direct Service</td>
                </tr>
              </tbody>
            </table>
          </div>
        </div>

        <!-- Cross-Border Corridors -->
        <div class="sea-content-card">
          <h2>Direct Cross-Border Highway Corridors</h2>
          <p style="font-size: 0.95rem; line-height: 1.6; color: #475569; margin-bottom: 15px;">
            We manage regular cross-border road trucking corridors, routing cargo directly through land customs border gates (LCPs):
          </p>
          <ul style="padding-left: 20px; font-size: 0.9rem; line-height: 1.8; color: #475569; margin-bottom: 0;">
            <li><strong>India to Nepal Corridor:</strong> Transit from northern industrial states to Kathmandu or Birgunj via the **Raxaul / Birgunj Border Gate**.</li>
            <li><strong>India to Bangladesh Corridor:</strong> Route from Ludhiana or Kolkata through the **Petrapole / Benapole Land Customs Port**, delivering directly to Dhaka and Chittagong.</li>
            <li><strong>India to Bhutan Corridor:</strong> Cross-border transport via Jaigaon to Phuentsholing.</li>
          </ul>
        </div>

        <!-- Inland Incoterms Guide -->
        <div class="sea-content-card">
          <h2>Inland Road Transport Incoterms 2020</h2>
          <p style="font-size: 0.95rem; line-height: 1.6; color: #475569; margin-bottom: 20px;">
            For domestic and cross-border road shipping, we handle transaction responsibilities under these specific terms:
          </p>
          <div style="display: grid; grid-template-columns: repeat(auto-fit, minmax(260px, 1fr)); gap: 15px;">
            <div style="background: #f8fafc; padding: 15px; border-radius: 8px; border-left: 3px solid #008080;">
              <strong style="color:#004d4d; font-size:0.95rem;">FCA (Free Carrier)</strong>
              <p style="font-size:0.8rem; color:#64748b; margin-top:5px; line-height:1.4;">Seller loads cargo onto the buyer's truck at their factory. Buyer assumes costs and risks for the highway journey.</p>
            </div>
            <div style="background: #f8fafc; padding: 15px; border-radius: 8px; border-left: 3px solid #008080;">
              <strong style="color:#004d4d; font-size:0.95rem;">CPT (Carriage Paid To)</strong>
              <p style="font-size:0.8rem; color:#64748b; margin-top:5px; line-height:1.4;">Seller pays transport up to the agreed inland destination point. Risk transfers to the buyer once cargo is given to the first road carrier.</p>
            </div>
            <div style="background: #f8fafc; padding: 15px; border-radius: 8px; border-left: 3px solid #008080;">
              <strong style="color:#004d4d; font-size:0.95rem;">DAP (Delivered At Place)</strong>
              <p style="font-size:0.8rem; color:#64748b; margin-top:5px; line-height:1.4;">Seller delivers cargo to the buyer's destination warehouse door, ready for unloading. Seller assumes all transit risk.</p>
            </div>
          </div>
        </div>

        <!-- Road Carrier Liabilities & Act -->
        <div class="sea-content-card">
          <h2>Carriage by Road Act 2007 & Insurance Liabilities</h2>
          <p style="font-size: 0.95rem; line-height: 1.6; color: #475569; margin-bottom: 15px;">
            Cargo transport on Indian national highways operates under the legal framework of the Carriage by Road Act 2007. We manage carrier declarations under two risk categories:
          </p>
          <ul style="padding-left: 20px; font-size: 0.9rem; line-height: 1.8; color: #475569; margin-bottom: 0;">
            <li><strong>Owners Risk (OR):</strong> Shippers declare their own cargo insurance coverage. The transporter is only liable for damage arising from direct negligence or accidents.</li>
            <li><strong>Carriers Risk (CR):</strong> The carrier assumes liability for loss, damage, or delivery delays. We issue a Carriers Risk consignment note, backed by comprehensive carrier insurance policies.</li>
          </ul>
        </div>

        <!-- Toll & Highway Compliance -->
        <div class="sea-content-card">
          <h2>FASTag & Green Tax Toll Compliances</h2>
          <p style="font-size: 0.95rem; line-height: 1.6; color: #475569; margin-bottom: 15px;">
            National highway compliance is digitized to prevent transport delays at checkpoint toll booths:
          </p>
          <ul style="padding-left: 20px; font-size: 0.9rem; line-height: 1.7; color: #475569; margin-bottom: 0;">
            <li><strong>FASTag Integration:</strong> All fleet vehicles are equipped with active RFID tags linked to prepaid transport wallets for electronic toll payments.</li>
            <li><strong>Green Tax Filings:</strong> Commercial trucks crossing specific state borders (e.g. entering Delhi NCR) clear environmental tax requirements beforehand.</li>
            <li><strong>NHAI Overload Sensors:</strong> Fleet loaders verify axle weight profiles to ensure vehicles do not exceed NHAI highway load limits, preventing fines and delays.</li>
          </ul>
        </div>

        <!-- Required Road Documentation -->
        <div class="sea-content-card">
          <h2>Essential Road Transport Documentation</h2>
          <p style="font-size: 0.95rem; line-height: 1.6; color: #475569; margin-bottom: 20px;">
            To comply with highway regulations and cross-border land custom rules, carriers must generate:
          </p>
          <ul style="padding-left: 20px; font-size: 0.9rem; line-height: 1.8; color: #475569; margin-bottom: 0;">
            <li><strong>Lorry Receipt (LR) / Consignment Note:</strong> The standard contract of carriage for road freight.</li>
            <li><strong>E-Way Bill:</strong> Mandatory electronic document generated on the Indian GST portal for transporting goods valued over $50,000.</li>
            <li><strong>Packing List & Commercial Invoice:</strong> Verified at land border customs checkpoints.</li>
            <li><strong>Transit Bond / Carnet:</strong> Required for cross-border transit to guarantee that cargo is not diverted into local markets without customs clearance.</li>
          </ul>
        </div>

        <!-- FAQs -->
        <div class="min-faq-sec mt-5">
          <h3 class="mb-3">Road Transport FAQ</h3>
          
          <div class="min-faq-item">
            <div class="min-faq-header d-flex justify-content-between align-items-center">
              <span>What is the validity period of an E-Way Bill in India?</span>
              <i class="fas fa-chevron-down faq-icon"></i>
            </div>
            <div class="min-faq-body mt-2">
              For standard cargo, the E-Way Bill is valid for 1 day per 200 km of travel distance. For Over-Dimensional Cargo (ODC) transport, it is valid for 1 day per 20 km.
            </div>
          </div>

          <div class="min-faq-item">
            <div class="min-faq-header d-flex justify-content-between align-items-center">
              <span>Do you provide transshipment at land borders?</span>
              <i class="fas fa-chevron-down faq-icon"></i>
            </div>
            <div class="min-faq-body mt-2">
              Depending on bilateral trade agreements, cargo is either directly driven across (direct trucking) or safely transshipped onto a destination-registered truck at the border custom yard (e.g. at the Benapole border yard).
            </div>
          </div>

          <div class="min-faq-item">
            <div class="min-faq-header d-flex justify-content-between align-items-center">
              <span>What is a Lorry Receipt (LR)?</span>
              <i class="fas fa-chevron-down faq-icon"></i>
            </div>
            <div class="min-faq-body mt-2">
              The Lorry Receipt is a legally binding document issued by the transport provider confirming receipt of cargo. It acts as an acknowledgment of consignment, detailing load descriptions, consignee addresses, and freight terms.
            </div>
          </div>
        </div>

        <!-- CTA Section -->
        <div style="background: linear-gradient(135deg, #004d4d, #008080); color: #ffffff; padding: 35px; border-radius: 12px; text-align: center; margin-top: 30px; box-shadow: 0 10px 20px rgba(0, 128, 128, 0.15);">
          <h3 style="font-family: 'Outfit', sans-serif; font-size: 1.8rem; font-weight: 800; margin-bottom: 10px; color: #ffffff;">Need Immediate Trucking Capacity?</h3>
          <p style="font-size: 1rem; color: rgba(255,255,255,0.9); max-width: 600px; margin: 0 auto 20px;">
            Book dedicated container trucks, open flatbeds, or scheduled LTL groupage today.
          </p>
          <a href="{{ route('public.quote') }}" class="btn-quote" style="display: inline-block; padding: 12px 35px; background: #e15f41; color: white; border-radius: 30px; text-decoration: none; font-weight: 700; transition: background 0.2s; box-shadow: 0 4px 10px rgba(225,95,65,0.4);">
            Request Road Rates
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

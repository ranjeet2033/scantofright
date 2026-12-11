@extends('layouts.app')

<!-- 
  SEO TITLE TAG: FCL Container Dimensions & Shipping India | Scan2Freight
  META DESCRIPTION: Complete FCL container shipping by Scan2Freight. Detailed guide on 20ft, 40ft, High Cube dimensions, reefer cargos, & customs clearing.
  SEO KEYWORDS: FCL container shipping India, 20ft container dimensions, 40ft container payload, reefer container shipping India, dry port customs clearing
-->

@section('content')
<main class="minimal-service-page">
  <link rel="stylesheet" href="{{ asset('assets/css/intl-services.css') }}?v={{ file_exists(public_path('assets/css/intl-services.css')) ? filemtime(public_path('assets/css/intl-services.css')) : time() }}">

  <!-- JSON-LD Structured Data (Schemas) -->
  <script type="application/ld+json">
  {
    "@@context": "https://schema.org",
    "@@type": "Service",
    "serviceType": "FCL Container Shipping Guide",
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
    "description": "Comprehensive FCL container shipping guide detailing dry van dimensions, reefer cargo handling, and inland container depot capabilities."
  }
  </script>

  <div class="container">
    <!-- Breadcrumb Section -->
    <div class="min-breadcrumb">
      <a href="{{ route('home') }}">Home</a> &nbsp;/&nbsp; 
      <a href="{{ route('services') }}">Services</a> &nbsp;/&nbsp; 
      <a href="{{ route('sea-freight') }}">Sea Freight</a> &nbsp;/&nbsp;
      <span style="color:#008080;">FCL Services</span>
    </div>

    <!-- Hero Banner -->
    <div class="min-hero" style="--hero-bg: url('{{ asset('images/sea_freight.webp') }}');">
      <span class="min-tag" style="background:#e15f41;">Dedicated Capacity</span>
      <h1><b>FCL</b> Services</h1>
      <p>Full Container Load (FCL) means one shipper uses an entire container exclusively. The cargo is packed, sealed at the origin, and only opened at the final destination.</p>
    </div>

    <!-- Two Column Layout -->
    <div class="sea-layout">
      
      <!-- Left Column: Sticky Sidebar -->
      <aside class="sea-sidebar">
        <h3>Sea Freight Services</h3>
        <ul class="sea-sidebar-menu">
          <li class="sea-sidebar-item">
            <a href="{{ route('sea-freight') }}">
              <i class="fas fa-info-circle"></i> Overview & Guide
            </a>
          </li>
          <li class="sea-sidebar-item active">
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
          <h4>Need Container Space?</h4>
          <p>Book dry vans or reefers directly. Speak with our container cargo division today.</p>
          <a href="{{ route('public.quote') }}" class="btn-sidebar-quote">Contact Us</a>
        </div>
      </aside>

      <!-- Right Column: Content Area -->
      <div class="sea-content">
        
        <!-- Overview Card -->
        <div class="sea-content-card">
          <h2>FCL Services (Full Container Load)</h2>
          <div style="background: rgba(0, 128, 128, 0.05); border-left: 4px solid #008080; padding: 18px 20px; border-radius: 6px; margin-bottom: 20px;">
            <p style="font-size: 1.05rem; line-height: 1.6; color: #004d4d; font-weight: 600; margin: 0;">
              Full Container Load (FCL) means one shipper uses an entire container exclusively. The cargo is packed, sealed at the origin, and only opened at the final destination.
            </p>
          </div>
          <p style="font-size: 0.95rem; line-height: 1.6; color: #475569; margin-bottom: 15px;">
            For large volume exporters, Full Container Load (FCL) shipping provides the highest level of security, speed, and cost efficiency. When utilizing an FCL service, the entire container is dedicated solely to your goods, eliminating intermediate handling risks, safeguarding cargo integrity, and avoiding groupage consolidation requirements.
          </p>
          <p style="font-size: 0.95rem; line-height: 1.6; color: #475569; margin-bottom: 0;">
            We coordinate empty container pickup from major ICDs, supervise direct cargo loading at your manufacturing site, seal the container with tamper-evident security seals, and transport it via direct rail or road corridors to seaport terminals for vessel boarding.
          </p>
        </div>

        <!-- Scan2Freight Serves for FCL Container (8-Step Workflow) -->
        <div class="sea-content-card">
          <div style="display: flex; align-items: center; gap: 14px; margin-bottom: 20px;">
            <div style="background: rgba(225, 95, 65, 0.1); color: #e15f41; width: 46px; height: 46px; border-radius: 10px; display: flex; align-items: center; justify-content: center; font-size: 1.3rem; flex-shrink: 0;">
              <i class="fas fa-boxes-packing"></i>
            </div>
            <div>
              <span style="font-size: 0.75rem; text-transform: uppercase; letter-spacing: 1.5px; font-weight: 800; color: #e15f41; display: block;">End-to-End FCL Workflow</span>
              <h2 style="margin: 0; font-size: 1.4rem; color: #004d4d;">SCAN2FREIGHT SERVES FOR FCL CONTAINER</h2>
            </div>
          </div>
          <p style="font-size: 0.95rem; line-height: 1.6; color: #64748b; margin-bottom: 25px;">
            From origin pickup to ocean destination delivery, Scan2Freight manages every critical milestone of your FCL container shipment:
          </p>

          <div style="display: grid; grid-template-columns: 1fr; gap: 14px;">
            
            <!-- Step 1 -->
            <div style="display: flex; gap: 16px; background: #f8fafc; border: 1px solid #e2e8f0; border-radius: 10px; padding: 16px 20px; align-items: flex-start;">
              <div style="width: 32px; height: 32px; border-radius: 50%; background: #008080; color: #fff; display: flex; align-items: center; justify-content: center; font-weight: 800; font-size: 0.9rem; flex-shrink: 0; margin-top: 2px;">1</div>
              <div>
                <h4 style="font-family: 'Outfit', sans-serif; font-size: 1.05rem; font-weight: 700; color: #004d4d; margin: 0 0 4px 0;">Pickup of the Cargo</h4>
                <p style="font-size: 0.9rem; color: #475569; margin: 0; line-height: 1.5;">Pick up of the cargo from the exporter warehouse or factory.</p>
              </div>
            </div>

            <!-- Step 2 -->
            <div style="display: flex; gap: 16px; background: #f8fafc; border: 1px solid #e2e8f0; border-radius: 10px; padding: 16px 20px; align-items: flex-start;">
              <div style="width: 32px; height: 32px; border-radius: 50%; background: #008080; color: #fff; display: flex; align-items: center; justify-content: center; font-weight: 800; font-size: 0.9rem; flex-shrink: 0; margin-top: 2px;">2</div>
              <div>
                <h4 style="font-family: 'Outfit', sans-serif; font-size: 1.05rem; font-weight: 700; color: #004d4d; margin: 0 0 4px 0;">Booking and Space</h4>
                <p style="font-size: 0.9rem; color: #475569; margin: 0; line-height: 1.5;">After the negotiation of the freight with the carrier as per the contract, apply space with the shipping line and arrange vessel space with ocean carriers.</p>
              </div>
            </div>

            <!-- Step 3 -->
            <div style="display: flex; gap: 16px; background: #f8fafc; border: 1px solid #e2e8f0; border-radius: 10px; padding: 16px 20px; align-items: flex-start;">
              <div style="width: 32px; height: 32px; border-radius: 50%; background: #008080; color: #fff; display: flex; align-items: center; justify-content: center; font-weight: 800; font-size: 0.9rem; flex-shrink: 0; margin-top: 2px;">3</div>
              <div>
                <h4 style="font-family: 'Outfit', sans-serif; font-size: 1.05rem; font-weight: 700; color: #004d4d; margin: 0 0 4px 0;">Release of Empty Container</h4>
                <p style="font-size: 0.9rem; color: #475569; margin: 0; line-height: 1.5;">After the release of the booking confirmation from the shipping line, we shall assist to client for the release of the empty container.</p>
              </div>
            </div>

            <!-- Step 4 -->
            <div style="display: flex; gap: 16px; background: #f8fafc; border: 1px solid #e2e8f0; border-radius: 10px; padding: 16px 20px; align-items: flex-start;">
              <div style="width: 32px; height: 32px; border-radius: 50%; background: #008080; color: #fff; display: flex; align-items: center; justify-content: center; font-weight: 800; font-size: 0.9rem; flex-shrink: 0; margin-top: 2px;">4</div>
              <div>
                <h4 style="font-family: 'Outfit', sans-serif; font-size: 1.05rem; font-weight: 700; color: #004d4d; margin: 0 0 4px 0;">Custom Clearance</h4>
                <p style="font-size: 0.9rem; color: #475569; margin: 0; line-height: 1.5;">We shall file checklist and after the finalisation of the checklist by the shipper, arrange shipping bill.</p>
              </div>
            </div>

            <!-- Step 5 -->
            <div style="display: flex; gap: 16px; background: #f8fafc; border: 1px solid #e2e8f0; border-radius: 10px; padding: 16px 20px; align-items: flex-start;">
              <div style="width: 32px; height: 32px; border-radius: 50%; background: #008080; color: #fff; display: flex; align-items: center; justify-content: center; font-weight: 800; font-size: 0.9rem; flex-shrink: 0; margin-top: 2px;">5</div>
              <div>
                <h4 style="font-family: 'Outfit', sans-serif; font-size: 1.05rem; font-weight: 700; color: #004d4d; margin: 0 0 4px 0;">Stuffing of the Container</h4>
                <p style="font-size: 0.9rem; color: #475569; margin: 0; line-height: 1.5;">After the finalisation of the shipping bill and empty release of the container by the shipping line, we shall assist for the stuffing of the container as per the clearance plan of the client.</p>
              </div>
            </div>

            <!-- Step 6 -->
            <div style="display: flex; gap: 16px; background: #f8fafc; border: 1px solid #e2e8f0; border-radius: 10px; padding: 16px 20px; align-items: flex-start;">
              <div style="width: 32px; height: 32px; border-radius: 50%; background: #008080; color: #fff; display: flex; align-items: center; justify-content: center; font-weight: 800; font-size: 0.9rem; flex-shrink: 0; margin-top: 2px;">6</div>
              <div>
                <h4 style="font-family: 'Outfit', sans-serif; font-size: 1.05rem; font-weight: 700; color: #004d4d; margin: 0 0 4px 0;">Inland Transport</h4>
                <p style="font-size: 0.9rem; color: #475569; margin: 0; line-height: 1.5;">We shall assist for the movement of the containers by rail/road for the inland cargo to the seaport.</p>
              </div>
            </div>

            <!-- Step 7 -->
            <div style="display: flex; gap: 16px; background: #f8fafc; border: 1px solid #e2e8f0; border-radius: 10px; padding: 16px 20px; align-items: flex-start;">
              <div style="width: 32px; height: 32px; border-radius: 50%; background: #008080; color: #fff; display: flex; align-items: center; justify-content: center; font-weight: 800; font-size: 0.9rem; flex-shrink: 0; margin-top: 2px;">7</div>
              <div>
                <h4 style="font-family: 'Outfit', sans-serif; font-size: 1.05rem; font-weight: 700; color: #004d4d; margin: 0 0 4px 0;">Documentation</h4>
                <p style="font-size: 0.9rem; color: #475569; margin: 0; line-height: 1.5;">We shall assist for the documentation in the custom, manages bill of lading as per the shipping instructions sent by the client and finalisation the bill of lading and release as per the instructions send by the client.</p>
              </div>
            </div>

            <!-- Step 8 -->
            <div style="display: flex; gap: 16px; background: #f8fafc; border: 1px solid #e2e8f0; border-radius: 10px; padding: 16px 20px; align-items: flex-start;">
              <div style="width: 32px; height: 32px; border-radius: 50%; background: #008080; color: #fff; display: flex; align-items: center; justify-content: center; font-weight: 800; font-size: 0.9rem; flex-shrink: 0; margin-top: 2px;">8</div>
              <div>
                <h4 style="font-family: 'Outfit', sans-serif; font-size: 1.05rem; font-weight: 700; color: #004d4d; margin: 0 0 4px 0;">Tracking</h4>
                <p style="font-size: 0.9rem; color: #475569; margin: 0; line-height: 1.5;">Provides milestone or real-time visibility while goods move across the ocean as per the tracking details by the shipping line and also assist to the client for the details of the tracking of the vessel send by the shipping line.</p>
              </div>
            </div>

          </div>
        </div>

        <!-- Container Specification Sheet -->
        <div class="sea-content-card">
          <h2>Standard Cargo Container Dimension Sheet</h2>
          <p style="font-size: 0.95rem; line-height: 1.6; color: #475569; margin-bottom: 20px;">
            Knowing the exact measurements of standard shipping containers allows you to plan your packing, staging, and cargo volume limits efficiently:
          </p>
          <div class="table-responsive" style="overflow-x: auto;">
            <table class="table" style="width: 100%; border-collapse: collapse; font-size: 0.9rem; text-align: left; margin-bottom: 0;">
              <thead>
                <tr style="background: #f1f2f6; border-bottom: 2px solid #e2e8f0; color: #004d4d; font-weight: 700;">
                  <th style="padding: 12px 15px;">Container Type</th>
                  <th style="padding: 12px 15px;">Inner Dimensions (L x W x H)</th>
                  <th style="padding: 12px 15px;">Door Opening (W x H)</th>
                  <th style="padding: 12px 15px;">Max Volume</th>
                  <th style="padding: 12px 15px;">Max Payload</th>
                </tr>
              </thead>
              <tbody>
                <tr style="border-bottom: 1px solid #e2e8f0;">
                  <td style="padding: 12px 15px; font-weight: 600;">20ft Standard Dry</td>
                  <td style="padding: 12px 15px;">5.90m x 2.35m x 2.39m</td>
                  <td style="padding: 12px 15px;">2.34m x 2.28m</td>
                  <td style="padding: 12px 15px; font-weight: 600; color: #008080;">33.2 CBM</td>
                  <td style="padding: 12px 15px;">~25,000 kg</td>
                </tr>
                <tr style="border-bottom: 1px solid #e2e8f0;">
                  <td style="padding: 12px 15px; font-weight: 600;">40ft Standard Dry</td>
                  <td style="padding: 12px 15px;">12.03m x 2.35m x 2.39m</td>
                  <td style="padding: 12px 15px;">2.34m x 2.28m</td>
                  <td style="padding: 12px 15px; font-weight: 600; color: #008080;">67.7 CBM</td>
                  <td style="padding: 12px 15px;">~27,600 kg</td>
                </tr>
                <tr style="border-bottom: 1px solid #e2e8f0;">
                  <td style="padding: 12px 15px; font-weight: 600;">40ft High Cube (HC)</td>
                  <td style="padding: 12px 15px;">12.03m x 2.35m x 2.69m</td>
                  <td style="padding: 12px 15px;">2.34m x 2.58m</td>
                  <td style="padding: 12px 15px; font-weight: 600; color: #008080;">76.4 CBM</td>
                  <td style="padding: 12px 15px;">~28,200 kg</td>
                </tr>
              </tbody>
            </table>
          </div>
        </div>

        <!-- Reefer Container Staging Guidelines -->
        <div class="sea-content-card">
          <h2>Reefer Cargo Handling & Cold Chain Management</h2>
          <p style="font-size: 0.95rem; line-height: 1.6; color: #475569; margin-bottom: 15px;">
            Perishable agricultural produce, frozen meat, dairy, chemicals, and pharmaceutical goods require constant temperature control:
          </p>
          <ul style="padding-left: 20px; font-size: 0.9rem; line-height: 1.8; color: #475569; margin-bottom: 0;">
            <li><strong>Pre-cooling:</strong> Cargo must be pre-cooled to the required carrying temperature before stuffing into the reefer container.</li>
            <li><strong>Air Circulation:</strong> Containers must be packed below the load limit line to ensure free air flow through the T-floor floorboards.</li>
            <li><strong>Humidity & Ventilation:</strong> Controlled fresh-air ventilation and humidity extraction settings prevent condensation mold during the voyage.</li>
            <li><strong>Continuous Power:</strong> Reefers are connected to terminal power on land and ship power at sea, using mobile generator sets (Gen-Sets) during road/rail transit.</li>
          </ul>
        </div>

        <!-- FAQs -->
        <div class="min-faq-sec mt-5">
          <h3 class="mb-3">FCL Cargo FAQ</h3>
          
          <div class="min-faq-item">
            <div class="min-faq-header d-flex justify-content-between align-items-center">
              <span>What is the standard payload limit for 20ft and 40ft containers?</span>
              <i class="fas fa-chevron-down faq-icon"></i>
            </div>
            <div class="min-faq-body mt-2">
              A standard 20ft container generally supports up to 25,000kg of cargo, while a 40ft container can accommodate up to 27,600kg. However, local road and rail weight limits at origin/destination must always be verified prior to loading.
            </div>
          </div>

          <div class="min-faq-item">
            <div class="min-faq-header d-flex justify-content-between align-items-center">
              <span>How are demurrage and detention managed?</span>
              <i class="fas fa-chevron-down faq-icon"></i>
            </div>
            <div class="min-faq-body mt-2">
              Demurrage relates to storing containers at the port past the allocated free days. Detention relates to keeping the empty container box past the agreed gate-return deadline. Both are managed strictly by adhering to shipping line schedules and inland clearance timelines.
            </div>
          </div>

          <div class="min-faq-item">
            <div class="min-faq-header d-flex justify-content-between align-items-center">
              <span>Can exporters choose specific steamship lines?</span>
              <i class="fas fa-chevron-down faq-icon"></i>
            </div>
            <div class="min-faq-body mt-2">
              Yes. Exporters have the flexibility to select specific shipping lines based on preferred routings, direct sailings, container equipment availability, and sailing schedules.
            </div>
          </div>

          <div class="min-faq-item">
            <div class="min-faq-header d-flex justify-content-between align-items-center">
              <span>What is Verified Gross Mass (VGM)?</span>
              <i class="fas fa-chevron-down faq-icon"></i>
            </div>
            <div class="min-faq-body mt-2">
              SOLAS regulations mandate that shippers declare the Verified Gross Mass (VGM) of every loaded container using certified scale readings before it can be legally loaded onto a commercial container ship.
            </div>
          </div>
        </div>

        <!-- CTA Section -->
        <div style="background: linear-gradient(135deg, #004d4d, #008080); color: #ffffff; padding: 35px; border-radius: 12px; text-align: center; margin-top: 30px; box-shadow: 0 10px 20px rgba(0, 128, 128, 0.15);">
          <h3 style="font-family: 'Outfit', sans-serif; font-size: 1.8rem; font-weight: 800; margin-bottom: 10px; color: #ffffff;">Require Dedicated Container Capacity?</h3>
          <p style="font-size: 1rem; color: rgba(255,255,255,0.9); max-width: 600px; margin: 0 auto 20px;">
            Ensure vessel capacity and secure reliable schedules for your international FCL exports.
          </p>
          <a href="{{ route('public.quote') }}" class="btn-quote" style="display: inline-block; padding: 12px 35px; background: #e15f41; color: white; border-radius: 30px; text-decoration: none; font-weight: 700; transition: background 0.2s; box-shadow: 0 4px 10px rgba(225,95,65,0.4);">
            Book Container Space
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

@extends('layouts.app')

<!-- 
  SEO TITLE TAG: Rail Freight & Double-Stack Intermodal India | Scan2Freight
  META DESCRIPTION: Professional rail freight & intermodal logistics by Scan2Freight. Dry port transit schedules, Western DFC routes, Railway Act, & customs. Get a quote!
  SEO KEYWORDS: rail freight India, double stack container Ludhiana, Western DFC route Pipavav, Indian Railways Act 1989 liability, dry port customs clearing
-->

@section('content')
<main class="minimal-service-page">
  <link rel="stylesheet" href="{{ asset('assets/css/intl-services.css') }}?v={{ file_exists(public_path('assets/css/intl-services.css')) ? filemtime(public_path('assets/css/intl-services.css')) : time() }}">

  <!-- JSON-LD Structured Data (Schemas) -->
  <script type="application/ld+json">
  {
    "@@context": "https://schema.org",
    "@@type": "Service",
    "serviceType": "Intermodal Rail Freight Logistics",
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
    "areaServed": "India, Nepal, Bangladesh",
    "description": "Premium intermodal rail freight services, double-stack block trains, DFC corridor connections, and ICD customs broker clearances."
  }
  </script>

  <div class="container">
    <!-- Breadcrumb Section -->
    <div class="min-breadcrumb">
      <a href="{{ route('home') }}">Home</a> &nbsp;/&nbsp; 
      <a href="{{ route('services') }}">Services</a> &nbsp;/&nbsp; 
      <span style="color:#008080;">Rail Freight Overview</span>
    </div>

    <!-- Hero Banner -->
    <div class="min-hero" style="--hero-bg: url('{{ asset('images/ground_transport.webp') }}'); font-family: 'Outfit', sans-serif;">
      <span class="min-tag">Rail Corridor Logistics</span>
      <h1><b>Rail</b> Freight Services</h1>
      <p>The complete guide to intermodal rail corridors, dedicated freight corridors (DFC), railway liabilities, and dry port customs clearances.</p>
    </div>

    <!-- Two Column Layout -->
    <div class="sea-layout">
      
      <!-- Left Column: Sticky Sidebar -->
      <aside class="sea-sidebar">
        <h3>Rail Freight</h3>
        <ul class="sea-sidebar-menu">
          <li class="sea-sidebar-item active">
            <a href="{{ route('rail-freight') }}">
              <i class="fas fa-info-circle"></i> Overview & Guide
            </a>
          </li>
          <li class="sea-sidebar-item">
            <a href="{{ route('rail-freight.intermodal') }}">
              <i class="fas fa-train"></i> FCL Intermodal
            </a>
          </li>
          <li class="sea-sidebar-item">
            <a href="{{ route('rail-freight.bulk') }}">
              <i class="fas fa-dumpster"></i> Bulk & Wagon
            </a>
          </li>
          <li class="sea-sidebar-item">
            <a href="{{ route('rail-freight.reefer') }}">
              <i class="fas fa-snowflake"></i> Reefer Rail Cargo
            </a>
          </li>
        </ul>

        <div class="sea-sidebar-cta">
          <h4>Need Rail Transport?</h4>
          <p>Book block train space or organize intermodal schedules with our rail cargo office.</p>
          <a href="{{ route('public.quote') }}" class="btn-sidebar-quote">Contact Us</a>
        </div>
      </aside>

      <!-- Right Column: Content Area -->
      <div class="sea-content">
        
        <!-- Overview Card -->
        <div class="sea-content-card">
          <h2>Inland & Intermodal Rail Freight Solutions</h2>
          <p style="font-size: 0.95rem; line-height: 1.6; color: #475569; margin-bottom: 15px;">
            Rail freight offers a highly reliable, eco-friendly, and cost-effective transit option for heavy volumes. At Scan2Freight, we coordinate rail logistics connecting Ludhiana's major Inland Container Depots (ICDs) directly to India's premier gateway seaports.
          </p>
          <p style="font-size: 0.95rem; line-height: 1.6; color: #475569; margin-bottom: 0;">
            With the commissioning of India's Dedicated Freight Corridors (DFC), our intermodal rail solutions allow double-stack container block trains to bypass congested highway corridors, significantly streamlining cargo movement for volume exporters.
          </p>
        </div>

        <!-- Rail Corridors and Staging -->
        <div class="sea-content-card">
          <h2>Dry Port Rail Corridor Staging & Connectivity</h2>
          <p style="font-size: 0.95rem; line-height: 1.6; color: #475569; margin-bottom: 20px;">
            Connecting ICD Ludhiana (Dhandari Kalan) via dedicated container flatcar trains (Concor) directly to sea terminal docks:
          </p>
          <div class="table-responsive" style="overflow-x: auto;">
            <table class="table" style="width: 100%; border-collapse: collapse; font-size: 0.9rem; text-align: left; margin-bottom: 0;">
              <thead>
                <tr style="background: #f1f2f6; border-bottom: 2px solid #e2e8f0; color: #004d4d; font-weight: 700;">
                  <th style="padding: 12px 15px;">Target Gateway Port</th>
                  <th style="padding: 12px 15px;">Rail Corridor Route</th>
                  <th style="padding: 12px 15px;">Approx. Distance</th>
                  <th style="padding: 12px 15px;">Service Connectivity</th>
                </tr>
              </thead>
              <tbody>
                <tr style="border-bottom: 1px solid #e2e8f0;">
                  <td style="padding: 12px 15px; font-weight: 600;">Mundra Port (Gujarat)</td>
                  <td style="padding: 12px 15px;">Western DFC Link (Rewari - Mundra)</td>
                  <td style="padding: 12px 15px;">1,150 km</td>
                  <td style="padding: 12px 15px; color: #008080; font-weight: 600;">Dedicated DFC Rake Dispatch</td>
                </tr>
                <tr style="border-bottom: 1px solid #e2e8f0;">
                  <td style="padding: 12px 15px; font-weight: 600;">Pipavav Port (Gujarat)</td>
                  <td style="padding: 12px 15px;">Western DFC Trunk Corridor</td>
                  <td style="padding: 12px 15px;">1,250 km</td>
                  <td style="padding: 12px 15px; color: #008080; font-weight: 600;">Direct Rail Link Service</td>
                </tr>
                <tr style="border-bottom: 1px solid #e2e8f0;">
                  <td style="padding: 12px 15px; font-weight: 600;">Nhava Sheva (JNPT Mumbai)</td>
                  <td style="padding: 12px 15px;">Central-Western DFC Link</td>
                  <td style="padding: 12px 15px;">1,450 km</td>
                  <td style="padding: 12px 15px; color: #008080; font-weight: 600;">Regular Port Feeder Express</td>
                </tr>
                <tr style="border-bottom: 1px solid #e2e8f0;">
                  <td style="padding: 12px 15px; font-weight: 600;">Kolkata Port (West Bengal)</td>
                  <td style="padding: 12px 15px;">Eastern DFC Route (Ludhiana - Dankuni)</td>
                  <td style="padding: 12px 15px;">1,650 km</td>
                  <td style="padding: 12px 15px; color: #008080; font-weight: 600;">Eastern Corridor Connection</td>
                </tr>
              </tbody>
            </table>
          </div>
        </div>

        <!-- Dedicated Freight Corridors (DFC) -->
        <div class="sea-content-card" style="border-left: 5px solid #008080;">
          <h2>India's Dedicated Freight Corridors (Western & Eastern DFC)</h2>
          <p style="font-size: 0.95rem; line-height: 1.6; color: #475569; margin-bottom: 15px;">
            The Dedicated Freight Corridor Corporation of India (DFCCIL) operates exclusive tracks separating freight trains from passenger rail traffic:
          </p>
          <ul style="padding-left: 20px; font-size: 0.9rem; line-height: 1.7; color: #475569; margin-bottom: 0;">
            <li><strong>Double-Stack Containers:</strong> DFC tracks feature taller overhead electric cables, allowing train flatcars to carry double-stacked containers, doubling capacity.</li>
            <li><strong>Optimized Speeds:</strong> DFC routes support reliable and continuous train transits compared to traditional mixed tracks, ensuring strict arrival schedules.</li>
            <li><strong>Heavier Axle Loads:</strong> Upgraded tracks support up to 25-ton axle loads, allowing heavier industrial steel and minerals to be loaded per car.</li>
          </ul>
        </div>

        <!-- Rail Incoterms Guide -->
        <div class="sea-content-card">
          <h2>Inland Rail Transport Incoterms 2020</h2>
          <p style="font-size: 0.95rem; line-height: 1.6; color: #475569; margin-bottom: 20px;">
            For domestic and cross-border rail shipping, we handle transaction responsibilities under these specific terms:
          </p>
          <div style="display: grid; grid-template-columns: repeat(auto-fit, minmax(260px, 1fr)); gap: 15px;">
            <div style="background: #f8fafc; padding: 15px; border-radius: 8px; border-left: 3px solid #008080;">
              <strong style="color:#004d4d; font-size:0.95rem;">FCA (Free Carrier) - ICD</strong>
              <p style="font-size:0.8rem; color:#64748b; margin-top:5px; line-height:1.4;">Seller clears export customs and hands the container over to the railway authority at ICD Ludhiana. Buyer assumes subsequent rail freight costs and risks.</p>
            </div>
            <div style="background: #f8fafc; padding: 15px; border-radius: 8px; border-left: 3px solid #008080;">
              <strong style="color:#004d4d; font-size:0.95rem;">CPT (Carriage Paid To) - Seaport</strong>
              <p style="font-size:0.8rem; color:#64748b; margin-top:5px; line-height:1.4;">Seller organizes intermodal rail freight to transport the container to Mundra/Mumbai port docks. Risk transfers to the buyer once the container is loaded onto the train at ICD.</p>
            </div>
          </div>
        </div>

        <!-- Rail Liabilities (Railways Act 1989) -->
        <div class="sea-content-card">
          <h2>Rail Carrier Liabilities & Indian Railways Act 1989</h2>
          <p style="font-size: 0.95rem; line-height: 1.6; color: #475569; margin-bottom: 15px;">
            Rail transport on Indian Railways networks is subject to the provisions of the Railways Act 1989. Rail Consignment Notes (Railway Receipts - RR) are issued under two liability types:
          </p>
          <ul style="padding-left: 20px; font-size: 0.9rem; line-height: 1.8; color: #475569; margin-bottom: 0;">
            <li><strong>Owner's Risk Rate (OR):</strong> Lower freight tariff. Shippers assume all cargo damage risk, and the railway administration is only liable if negligence or misconduct is proven.</li>
            <li><strong>Railway Risk Rate (RR):</strong> Standard freight tariff. The railway administration assumes total liability for loss, damage, or delivery delays, acting as a common carrier.</li>
          </ul>
        </div>

        <!-- Dry Port Clearances -->
        <div class="sea-content-card">
          <h2>Dry Port ICD Clearances & Customs Brokerage</h2>
          <p style="font-size: 0.95rem; line-height: 1.6; color: #475569; margin-bottom: 15px;">
            To ensure rapid customs processing at Dry Port Inland Container Depots (ICDs) before train loading, we compile:
          </p>
          <ul style="padding-left: 20px; font-size: 0.9rem; line-height: 1.7; color: #475569; margin-bottom: 0;">
            <li><strong>Shipping Bills & LEO:</strong> Electronic customs clearing, physical container checks, seal verification, and recording the Let Export Order (LEO) directly at ICD Ludhiana.</li>
            <li><strong>Railway Receipt (RR) Processing:</strong> Coordinating wagon allocations and customs clearances with the railway administration.</li>
            <li><strong>ECTS Border Seals:</strong> Applying electronic cargo tracking seals for cross-border rail links to Nepal or Bangladesh.</li>
          </ul>
        </div>

        <!-- FAQs -->
        <div class="min-faq-sec mt-5">
          <h3 class="mb-3">Rail Freight FAQ</h3>
          
          <div class="min-faq-item">
            <div class="min-faq-header d-flex justify-content-between align-items-center">
              <span>What is a Railway Receipt (RR)?</span>
              <i class="fas fa-chevron-down faq-icon"></i>
            </div>
            <div class="min-faq-body mt-2">
              The Railway Receipt (RR) is the official receipt of cargo issued by the railway administration confirming that the goods have been loaded for transit. It serves as a document of title required to claim cargo at the destination terminal.
            </div>
          </div>

          <div class="min-faq-item">
            <div class="min-faq-header d-flex justify-content-between align-items-center">
              <span>What is double-stacking in rail container logistics?</span>
              <i class="fas fa-chevron-down faq-icon"></i>
            </div>
            <div class="min-faq-body mt-2">
              Double-stacking involves stacking two standard ISO cargo containers on top of each other on a single railway flatcar. This is made possible by raised overhead electric power cables along India's Dedicated Freight Corridors (DFC).
            </div>
          </div>

          <div class="min-faq-item">
            <div class="min-faq-header d-flex justify-content-between align-items-center">
              <span>Do you coordinate rail transit to Nepal?</span>
              <i class="fas fa-chevron-down faq-icon"></i>
            </div>
            <div class="min-faq-body mt-2">
              Yes, we coordinate rail shipping via the Raxaul / Birgunj border rail link, moving container cargo directly from Indian ports (Kolkata/Visakhapatnam) to the Birgunj dry port terminal in Nepal.
            </div>
          </div>
        </div>

        <!-- CTA Section -->
        <div style="background: linear-gradient(135deg, #004d4d, #008080); color: #ffffff; padding: 35px; border-radius: 12px; text-align: center; margin-top: 30px; box-shadow: 0 10px 20px rgba(0, 128, 128, 0.15);">
          <h3 style="font-family: 'Outfit', sans-serif; font-size: 1.8rem; font-weight: 800; margin-bottom: 10px; color: #ffffff;">Optimize Your Supply Chain with Rail Logistics</h3>
          <p style="font-size: 1rem; color: rgba(255,255,255,0.9); max-width: 600px; margin: 0 auto 20px;">
            Speak to our intermodal experts to seamlessly link ICD operations with direct port block trains.
          </p>
          <a href="{{ route('public.quote') }}" class="btn-quote" style="display: inline-block; padding: 12px 35px; background: #e15f41; color: white; border-radius: 30px; text-decoration: none; font-weight: 700; transition: background 0.2s; box-shadow: 0 4px 10px rgba(225,95,65,0.4);">
            Contact Us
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

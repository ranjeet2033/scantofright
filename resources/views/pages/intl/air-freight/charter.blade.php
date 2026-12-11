@extends('layouts.app')

<!-- 
  SEO TITLE TAG: Cargo Air Charter Services | Dedicated Aircraft & Project Logistics
  META DESCRIPTION: Expert cargo air charter services for heavy, oversized, and time-critical freight. We manage dedicated aircraft routing, special cargo handling, and direct runway operations globally.
-->

@section('content')
<main class="minimal-service-page">
  <link rel="stylesheet" href="{{ asset('assets/css/intl-services.css') }}?v={{ file_exists(public_path('assets/css/intl-services.css')) ? filemtime(public_path('assets/css/intl-services.css')) : time() }}">

  <!-- JSON-LD Structured Data (Schemas) -->
  <script type="application/ld+json">
  {
    "@@context": "https://schema.org",
    "@@type": "Service",
    "serviceType": "Air Charter Services",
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
    "description": "Customized full and part aircraft chartering services for bulk, high-value, hazardous, or oversized project cargo requiring dedicated routing and flight scheduling."
  }
  </script>

  <div class="container">
    <!-- Breadcrumb Section -->
    <div class="min-breadcrumb">
      <a href="{{ route('home') }}">Home</a> &nbsp;/&nbsp; 
      <a href="{{ route('services') }}">Services</a> &nbsp;/&nbsp; 
      <a href="{{ route('air-freight') }}">Air Freight</a> &nbsp;/&nbsp;
      <span style="color:#008080;">Air Charter</span>
    </div>

    <!-- Hero Banner -->
    <div class="min-hero" style="--hero-bg: url('{{ asset('images/svc_airmax.webp') }}');">
      <span class="min-tag" style="background:#e15f41;">Dedicated Cargo Aircraft</span>
      <h1>Private Aircraft Charter <b>&amp; Project Logistics</b></h1>
      <p>Consult with our project logistics engineers to evaluate aircraft options, runway capabilities, and direct routing feasibility for your specialized cargo.</p>
    </div>

    <!-- Two Column Layout -->
    <div class="air-layout">
      
      <!-- Left Column: Sticky Sidebar -->
      <aside class="air-sidebar">
        <h3>Air Freight Services</h3>
        <ul class="air-sidebar-menu">
          <li class="air-sidebar-item">
            <a href="{{ route('air-freight') }}">
              <i class="fas fa-info-circle"></i> Overview
            </a>
          </li>
          <li class="air-sidebar-item">
            <a href="{{ route('air-freight.express') }}">
              <i class="fas fa-bolt"></i> Express Air Freight
            </a>
          </li>
          <li class="air-sidebar-item active">
            <a href="{{ route('air-freight.charter') }}">
              <i class="fas fa-helicopter"></i> Air Charter
            </a>
          </li>
          <li class="air-sidebar-item">
            <a href="{{ route('air-freight.consolidation') }}">
              <i class="fas fa-boxes"></i> Air Consolidation
            </a>
          </li>
        </ul>

      </aside>

      <!-- Right Column: Content Area -->
      <div class="air-content">
        
        <!-- Overview Card -->
        <div class="air-content-card">
          <h2>Overview: Private Aircraft Charter &amp; Project Logistics</h2>
          <p style="font-size: 0.95rem; line-height: 1.6; color: #475569; margin-bottom: 15px;">
            When standard scheduled airlines cannot accommodate your cargo's physical dimensions, hazardous classification, or strict timing constraints, our <strong>Air Charter Services</strong> offer customized operational solutions. We coordinate directly with global aircraft operators to secure dedicated cargo freighters, subject to operational feasibility and aircraft availability.
          </p>
          <p style="font-size: 0.95rem; line-height: 1.6; color: #475569; margin-bottom: 0;">
            This approach gives your business greater control over departure schedules, cargo loading configurations, routing, and destination airport staging. Our logistics teams manage runway clearances, heavy crane placements, and specialized tarmac handling from origin airports to final destination runways globally, ensuring your project cargo moves precisely as planned.
          </p>
        </div>

        <!-- Specialized Cargo -->
        <div class="air-content-card">
          <h2>Specialized Cargo Capabilities</h2>
          <p style="font-size: 0.95rem; line-height: 1.6; color: #475569; margin-bottom: 20px;">
            We provide tailored aircraft charter solutions specifically engineered for various specialized cargo types:
          </p>
          
          <h3 style="font-size: 1.05rem; color: #004d4d; margin-bottom: 8px;">1. Heavy and Out of Gauge (OOG)</h3>
          <p style="font-size: 0.9rem; line-height: 1.5; color: #475569; margin-bottom: 15px; padding-left: 15px; border-left: 2px solid #e15f41;">
            <strong>What it is:</strong> Industrial cargo that exceeds standard ULD dimensions or commercial aircraft weight limits.<br>
            <strong>Special Planning:</strong> Requires floor-bearing weight calculations and heavy-lift cranes for tarmac loading.<br>
            <strong>Process Differences:</strong> Bypasses standard cargo terminals; loaded directly on the runway.<br>
            <strong>Example:</strong> Transporting a 40-ton power generator that requires a nose-loading freighter.
          </p>

          <h3 style="font-size: 1.05rem; color: #004d4d; margin-bottom: 8px;">2. Oversized Cargo</h3>
          <p style="font-size: 0.9rem; line-height: 1.5; color: #475569; margin-bottom: 15px; padding-left: 15px; border-left: 2px solid #e15f41;">
            <strong>What it is:</strong> Freight with extreme length, width, or height.<br>
            <strong>Special Planning:</strong> Requires aircraft with specific door dimensions and route clearance for inland transport.<br>
            <strong>Process Differences:</strong> Often requires special convoy permits to reach the airport.<br>
            <strong>Example:</strong> Moving a 15-meter long helicopter fuselage.
          </p>

          <h3 style="font-size: 1.05rem; color: #004d4d; margin-bottom: 8px;">3. Dangerous Goods (DG)</h3>
          <p style="font-size: 0.9rem; line-height: 1.5; color: #475569; margin-bottom: 15px; padding-left: 15px; border-left: 2px solid #e15f41;">
            <strong>What it is:</strong> Substances posing a risk to health, safety, or property.<br>
            <strong>Special Planning:</strong> Strict adherence to IATA DGR; requires specialized packaging.<br>
            <strong>Process Differences:</strong> May require isolated storage and specific aircraft types.<br>
            <strong>Example:</strong> Shipping a large batch of lithium batteries for a manufacturing facility.
          </p>

          <h3 style="font-size: 1.05rem; color: #004d4d; margin-bottom: 8px;">4. Pharmaceuticals and Life Sciences</h3>
          <p style="font-size: 0.9rem; line-height: 1.5; color: #475569; margin-bottom: 15px; padding-left: 15px; border-left: 2px solid #e15f41;">
            <strong>What it is:</strong> Temperature-sensitive medical supplies or vaccines.<br>
            <strong>Special Planning:</strong> Requires active or passive cold chain management.<br>
            <strong>Process Differences:</strong> Expedited tarmac transfer to minimize temperature excursions.<br>
            <strong>Example:</strong> Transporting sensitive clinical trial supplies at 2&deg;C to 8&deg;C.
          </p>

          <h3 style="font-size: 1.05rem; color: #004d4d; margin-bottom: 8px;">5. High-Value and Vulnerable Cargo</h3>
          <p style="font-size: 0.9rem; line-height: 1.5; color: #475569; margin-bottom: 15px; padding-left: 15px; border-left: 2px solid #e15f41;">
            <strong>What it is:</strong>Electronics, fine art, or luxury goods <br>
            <strong>Special Planning:</strong> Strict chain-of-custody protocols<br>
            <strong>Process Differences:</strong> Bypasses standard storage areas; direct aircraft loading.<br>
            <strong>Example:</strong> Distributing high-value electronic components to manufacturers and distribution centers.
          </p>
          
          <h3 style="font-size: 1.05rem; color: #004d4d; margin-bottom: 8px;">6. Automotive &amp; Aerospace Components</h3>
          <p style="font-size: 0.9rem; line-height: 1.5; color: #475569; margin-bottom: 15px; padding-left: 15px; border-left: 2px solid #e15f41;">
            <strong>What it is:</strong> Critical parts required to keep assembly lines running.<br>
            <strong>Special Planning:</strong> Focuses entirely on speed and minimizing transit delays.<br>
            <strong>Process Differences:</strong> Often utilizes smaller, faster charter aircraft.<br>
            <strong>Example:</strong> Chartering a light jet to deliver steering columns.
          </p>

          <h3 style="font-size: 1.05rem; color: #004d4d; margin-bottom: 8px;">7. Oil, Gas, &amp; Energy Equipment</h3>
          <p style="font-size: 0.9rem; line-height: 1.5; color: #475569; margin-bottom: 15px; padding-left: 15px; border-left: 2px solid #e15f41;">
            <strong>What it is:</strong> Heavy pipes, valves, and drilling equipment.<br>
            <strong>Special Planning:</strong> Pre-flight assessments of destination runway capabilities.<br>
            <strong>Process Differences:</strong> Transport to remote regions with limited infrastructure.<br>
            <strong>Example:</strong> Delivering emergency blowout preventers offshore.
          </p>

          <h3 style="font-size: 1.05rem; color: #004d4d; margin-bottom: 8px;">8. Humanitarian Relief</h3>
          <p style="font-size: 0.9rem; line-height: 1.5; color: #475569; margin-bottom: 15px; padding-left: 15px; border-left: 2px solid #e15f41;">
            <strong>What it is:</strong> Food, water, medical tents for disaster zones.<br>
            <strong>Special Planning:</strong> Rapid response coordination with NGOs and governments.<br>
            <strong>Process Differences:</strong> Negotiating landing slots in congested airspaces.<br>
            <strong>Example:</strong> Flying water purification units to a natural disaster zone.
          </p>

          <h3 style="font-size: 1.05rem; color: #004d4d; margin-bottom: 8px;">9. Perishable Goods</h3>
          <p style="font-size: 0.9rem; line-height: 1.5; color: #475569; margin-bottom: 15px; padding-left: 15px; border-left: 2px solid #e15f41;">
            <strong>What it is:</strong> Fresh produce, seafood, or flowers.<br>
            <strong>Special Planning:</strong> Rapid dispatch and temperature-controlled environments.<br>
            <strong>Process Differences:</strong> Prioritized customs pre-clearance.<br>
            <strong>Example:</strong> Chartering an aircraft to move a season's first harvest.
          </p>

          <h3 style="font-size: 1.05rem; color: #004d4d; margin-bottom: 8px;">10. Events &amp; Exhibitions</h3>
          <p style="font-size: 0.9rem; line-height: 1.5; color: #475569; margin-bottom: 15px; padding-left: 15px; border-left: 2px solid #e15f41;">
            <strong>What it is:</strong> Stage sets, lighting, sound equipment.<br>
            <strong>Special Planning:</strong> Coordination for a strict setup deadline.<br>
            <strong>Process Differences:</strong> Often involves multi-stop charters.<br>
            <strong>Example:</strong> Transporting a concert stage setup for a world tour.
          </p>

          <h3 style="font-size: 1.05rem; color: #004d4d; margin-bottom: 8px;">11. Textiles and Fashion</h3>
          <p style="font-size: 0.9rem; line-height: 1.5; color: #475569; margin-bottom: 0; padding-left: 15px; border-left: 2px solid #e15f41;">
            <strong>What it is:</strong> Seasonal clothing collections.<br>
            <strong>Special Planning:</strong> Utilizes Garment on Hanger (GOH) ULDs.<br>
            <strong>Process Differences:</strong> Timed perfectly to meet specific retail launch dates.<br>
            <strong>Example:</strong> Delivering a designer's collection to a major fashion week.
          </p>
        </div>

        <!-- Comparisons -->
        <div class="air-content-card">
          <h2>Air Charter vs. Scheduled Air Freight</h2>
          <p style="font-size: 0.95rem; line-height: 1.6; color: #475569; margin-bottom: 0;">
            While scheduled air freight utilizes the cargo holds of commercial passenger flights or predetermined freighter routes, Air Charter provides a dedicated aircraft solely for your shipment. Scheduled air freight is subject to airline timetables, potential hub transshipments, and strict size limitations based on standard ULDs. In contrast, Air Charter offers operational flexibility&mdash;you dictate the schedule, the routing is typically direct, and the aircraft type is matched to accommodate massive or uniquely shaped cargo. Chartering is ideal for time-critical, high-security, or out-of-gauge shipments where standard commercial options are not feasible.
          </p>
        </div>

        <!-- Documentation -->
        <div class="air-content-card">
          <h2>Documentation and Tracking</h2>
          <h3 style="font-size: 1.05rem; color: #004d4d; margin-bottom: 10px;">Documentation</h3>
          <p style="font-size: 0.95rem; line-height: 1.6; color: #475569; margin-bottom: 15px;">
            Executing an Air Charter requires precise documentation. This includes the Air Waybill (AWB), detailed commercial invoices, packing lists with exact weights and dimensions, and any required customs export declarations. For special cargo, additional documentation is mandatory, such as Material Safety Data Sheets (MSDS) for dangerous goods, ATA Carnets for temporary event imports, or specific permits for oversized inland transport. We guide clients through the entire documentation compliance process.
          </p>
          <h3 style="font-size: 1.05rem; color: #004d4d; margin-bottom: 10px;">Tracking &amp; Updates</h3>
          <p style="font-size: 0.95rem; line-height: 1.6; color: #475569; margin-bottom: 0;">
            We provide high-touch milestone tracking rather than automated portal updates. Clients receive direct communications from a dedicated charter broker at critical junctures: aircraft positioning, commencement of loading, wheels-up (departure), wheels-down (arrival), and final cargo release. This ensures complete transparency and allows for proactive management of the receiving teams at the destination.
          </p>
        </div>

        <!-- Practical Examples -->
        <div class="air-content-card">
          <h2>Practical Examples</h2>
          <ol style="font-size: 0.95rem; line-height: 1.6; color: #475569; margin-bottom: 0; padding-left: 20px;">
            <li style="margin-bottom: 10px;"><strong>Manufacturing:</strong> A tier-1 automotive supplier faced an assembly line shutdown due to a delayed maritime shipment of microchips. We arranged a dedicated light jet charter, picking up the components from the factory, flying direct, and delivering them via specialized road transport, preventing millions in downtime penalties.</li>
            <li style="margin-bottom: 10px;"><strong>Pharma:</strong> A biotechnology firm needed to move a large batch of temperature-sensitive vaccines that exceeded the available capacity of scheduled cold-chain flights. A dedicated temperature-controlled freighter was chartered to move the entire payload in one secure, direct flight, maintaining integrity.</li>
            <li style="margin-bottom: 10px;"><strong>Oversized Machine:</strong> An energy company required a 35-ton turbine rotor at a remote facility. The dimensions exceeded standard cargo doors. We secured an Antonov aircraft with a ramp, loaded the rotor directly from a multi-axle trailer, and flew it to the nearest capable airstrip.</li>
            <li style="margin-bottom: 10px;"><strong>Commercial Component:</strong> An industrial enterprise required urgent critical machinery replacements to prevent factory downtime. Within hours, a dedicated cargo charter flight was arranged for expedited door-to-door transit to the client's destination facility.</li>
            <li><strong>Emergency Relief:</strong> Following a natural disaster, an NGO required immediate deployment of water purification systems. We coordinated a heavy-lift charter, managing complex overflight permits and congested destination airspace to deliver the critical supplies when commercial operations were suspended.</li>
          </ol>
        </div>

        <!-- FAQs Section -->
        <h2 style="font-family: 'Outfit', sans-serif; font-size: 1.4rem; font-weight: 800; color: #004d4d; margin-top: 30px; margin-bottom: 20px;">Frequently Asked Questions</h2>
        <div class="min-faq-container" style="margin-bottom: 30px;">
          
          <div class="min-faq-item" style="background: #fff; border: 1px solid #e2e8f0; border-radius: 8px; margin-bottom: 10px; overflow: hidden;">
            <div class="min-faq-header" style="padding: 15px 20px; cursor: pointer; display: flex; justify-content: space-between; align-items: center; background: #f8fafc; font-weight: 600; color: #004d4d;">
              Do you guarantee departure times for air charters?
              <i class="fas fa-chevron-down faq-icon" style="transition: transform 0.3s;"></i>
            </div>
            <div class="min-faq-body" style="padding: 15px 20px; color: #475569; font-size: 0.95rem; line-height: 1.6; display: none; border-top: 1px solid #e2e8f0;">
              We provide highly accurate scheduled departure windows; however, all flights are strictly subject to air traffic control clearances, weather conditions, and operational feasibility on the day of the flight.
            </div>
          </div>

          <div class="min-faq-item" style="background: #fff; border: 1px solid #e2e8f0; border-radius: 8px; margin-bottom: 10px; overflow: hidden;">
            <div class="min-faq-header" style="padding: 15px 20px; cursor: pointer; display: flex; justify-content: space-between; align-items: center; background: #f8fafc; font-weight: 600; color: #004d4d;">
              What is the maximum weight an air charter can carry?
              <i class="fas fa-chevron-down faq-icon" style="transition: transform 0.3s;"></i>
            </div>
            <div class="min-faq-body" style="padding: 15px 20px; color: #475569; font-size: 0.95rem; line-height: 1.6; display: none; border-top: 1px solid #e2e8f0;">
              The maximum payload depends entirely on the specific aircraft chartered. We source aircraft ranging from light jets carrying a few hundred kilograms up to heavy-lift freighters capable of transporting over 100 tons.
            </div>
          </div>

          <div class="min-faq-item" style="background: #fff; border: 1px solid #e2e8f0; border-radius: 8px; margin-bottom: 10px; overflow: hidden;">
            <div class="min-faq-header" style="padding: 15px 20px; cursor: pointer; display: flex; justify-content: space-between; align-items: center; background: #f8fafc; font-weight: 600; color: #004d4d;">
              Can a charter flight land at any airport?
              <i class="fas fa-chevron-down faq-icon" style="transition: transform 0.3s;"></i>
            </div>
            <div class="min-faq-body" style="padding: 15px 20px; color: #475569; font-size: 0.95rem; line-height: 1.6; display: none; border-top: 1px solid #e2e8f0;">
              No. Destination airports must have suitable runway lengths, weight-bearing capacities, and the necessary ground handling equipment (like high-loaders or cranes) to safely accommodate the specific aircraft and your cargo.
            </div>
          </div>

          <div class="min-faq-item" style="background: #fff; border: 1px solid #e2e8f0; border-radius: 8px; margin-bottom: 10px; overflow: hidden;">
            <div class="min-faq-header" style="padding: 15px 20px; cursor: pointer; display: flex; justify-content: space-between; align-items: center; background: #f8fafc; font-weight: 600; color: #004d4d;">
              Do you handle the customs clearance for charter flights?
              <i class="fas fa-chevron-down faq-icon" style="transition: transform 0.3s;"></i>
            </div>
            <div class="min-faq-body" style="padding: 15px 20px; color: #475569; font-size: 0.95rem; line-height: 1.6; display: none; border-top: 1px solid #e2e8f0;">
              Yes, we coordinate with specialized customs brokers to arrange pre-clearance whenever possible and ensure priority processing upon arrival to maintain the speed advantage of the charter.
            </div>
          </div>

        </div>

        <!-- CTA Section -->
        <div style="background: linear-gradient(135deg, #004d4d, #008080); color: #ffffff; padding: 35px; border-radius: 12px; text-align: center; margin-top: 30px; box-shadow: 0 10px 20px rgba(0, 128, 128, 0.15);">
          <h3 style="font-family: 'Outfit', sans-serif; font-size: 1.8rem; font-weight: 800; margin-bottom: 10px; color: #ffffff;">Require a Dedicated Cargo Aircraft?</h3>
          <p style="font-size: 1rem; color: rgba(255,255,255,0.9); max-width: 600px; margin: 0 auto 20px;">
            Consult with our project logistics engineers to evaluate aircraft options, runway capabilities, and direct routing feasibility for your specialized cargo.
          </p>
          <a href="{{ route('public.quote') }}" class="btn-quote" style="display: inline-block; padding: 12px 35px; background: #e15f41; color: white; border-radius: 30px; text-decoration: none; font-weight: 700; transition: background 0.2s; box-shadow: 0 4px 10px rgba(225,95,65,0.4);">
            Request Charter Consultation
          </a>
        </div>

      </div>
    </div>
  </div>
</main>

<style>
  .air-layout {
    display: grid;
    grid-template-columns: 280px 1fr;
    gap: 30px;
    margin-top: 30px;
    align-items: start;
  }
  .air-sidebar {
    background: #ffffff;
    padding: 25px;
    border-radius: 12px;
    border: 1px solid #e2e8f0;
    position: sticky;
    top: 100px;
    box-shadow: 0 4px 12px rgba(0,0,0,0.03);
  }
  .air-sidebar h3 {
    font-family: 'Outfit', sans-serif;
    font-size: 1.15rem;
    font-weight: 700;
    color: #004d4d;
    margin-top: 0;
    margin-bottom: 20px;
    border-bottom: 2px solid rgba(0, 128, 128, 0.08);
    padding-bottom: 10px;
  }
  .air-sidebar-menu {
    list-style: none;
    padding: 0;
    margin: 0;
  }
  .air-sidebar-item {
    margin-bottom: 10px;
  }
  .air-sidebar-item a {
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
  .air-sidebar-item a i {
    font-size: 1.1rem;
    width: 20px;
    text-align: center;
  }
  .air-sidebar-item.active a, .air-sidebar-item a:hover {
    background: rgba(0, 128, 128, 0.08);
    color: #008080;
  }
  .air-sidebar-cta {
    margin-top: 25px;
    padding: 20px;
    background: linear-gradient(135deg, #004d4d, #008080);
    border-radius: 10px;
    color: #ffffff;
    text-align: center;
  }
  .air-sidebar-cta h4 {
    font-family: 'Outfit', sans-serif;
    font-size: 1rem;
    font-weight: 700;
    margin-top: 0;
    margin-bottom: 10px;
  }
  .air-sidebar-cta p {
    font-size: 0.8rem;
    margin-bottom: 15px;
    line-height: 1.4;
    color: rgba(255,255,255,0.9);
  }
  .air-sidebar-cta .btn-sidebar-quote {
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

  .air-content-card {
    background: #ffffff;
    padding: 30px;
    border-radius: 12px;
    border: 1px solid #e2e8f0;
    box-shadow: 0 4px 12px rgba(0,0,0,0.03);
    margin-bottom: 25px;
  }
  .air-content-card h2 {
    font-family: 'Outfit', sans-serif;
    font-size: 1.35rem;
    font-weight: 800;
    color: #004d4d;
    margin-top: 0;
    margin-bottom: 20px;
  }

  @media (max-width: 991px) {
    .air-layout {
      grid-template-columns: 1fr;
    }
    .air-sidebar {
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

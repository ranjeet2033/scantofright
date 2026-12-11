@extends('layouts.app')

<!-- 
  SEO TITLE TAG: Pharmaceutical Cold Chain & GDP Compliance India | Scan2Freight
  META DESCRIPTION: GDP compliant pharmaceutical cold chain logistics by Scan2Freight. Vaccine shipping, active temperature loggers, & WHO standards. Get a quote!
  SEO KEYWORDS: pharmaceutical cold chain India, GDP compliance logistics, vaccine transport Ludhiana, temperature data logger usb, WHO cold chain standards
-->

@section('content')
<main class="minimal-service-page">
  <link rel="stylesheet" href="{{ asset('assets/css/intl-services.css') }}?v={{ file_exists(public_path('assets/css/intl-services.css')) ? filemtime(public_path('assets/css/intl-services.css')) : time() }}">

  <!-- JSON-LD Structured Data (Schemas) -->
  <script type="application/ld+json">
  {
    "@@context": "https://schema.org",
    "@@type": "Service",
    "serviceType": "Pharmaceutical Cold Chain Logistics",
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
    "description": "GDP-compliant pharmaceutical cold chain shipping, vaccine transport logistics, and active environmental sensor monitoring."
  }
  </script>

  <div class="container">
    <!-- Breadcrumb Section -->
    <div class="min-breadcrumb">
      <a href="{{ route('home') }}">Home</a> &nbsp;/&nbsp; 
      <a href="{{ route('services') }}">Services</a> &nbsp;/&nbsp; 
      <a href="{{ route('perishable-goods') }}">Perishables</a> &nbsp;/&nbsp;
      <span style="color:#008080;">Pharma Compliance</span>
    </div>

    <!-- Hero Banner -->
    <div class="min-hero" style="--hero-bg: url('{{ asset('images/sea_freight.webp') }}');">
      <span class="min-tag" style="background:#e15f41;">Pharma & Compliance</span>
      <h1><b>Pharma</b> Cold Chain</h1>
      <p>GDP-compliant pharmaceutical logistics utilizing temperature data loggers and strict cold chain validation protocols.</p>
    </div>

    <!-- Two Column Layout -->
    <div class="sea-layout">
      
      <!-- Left Column: Sticky Sidebar -->
      <aside class="sea-sidebar">
        <h3>Perishables Guide</h3>
        <ul class="sea-sidebar-menu">
          <li class="sea-sidebar-item">
            <a href="{{ route('perishable-goods') }}">
              <i class="fas fa-info-circle"></i> Overview & Guide
            </a>
          </li>
          <li class="sea-sidebar-item">
            <a href="{{ route('perishable-goods.chilled') }}">
              <i class="fas fa-thermometer-half"></i> Chilled & Fresh
            </a>
          </li>
          <li class="sea-sidebar-item">
            <a href="{{ route('perishable-goods.frozen') }}">
              <i class="fas fa-snowflake"></i> Frozen & Deep Freeze
            </a>
          </li>
          <li class="sea-sidebar-item active">
            <a href="{{ route('perishable-goods.pharma') }}">
              <i class="fas fa-prescription-bottle-alt"></i> Pharma Compliance
            </a>
          </li>
        </ul>

        <div class="sea-sidebar-cta">
          <h4>Pharma Logistics?</h4>
          <p>Book validated reefer or air freight containers for life science cargo. Consult our compliance team.</p>
          <a href="{{ route('public.quote') }}" class="btn-sidebar-quote">Get a Quote</a>
        </div>
      </aside>

      <!-- Right Column: Content Area -->
      <div class="sea-content">
        
        <!-- Overview Card -->
        <div class="sea-content-card">
          <h2>GDP-Compliant Pharmaceutical Cold Chain</h2>
          <p style="font-size: 0.95rem; line-height: 1.6; color: #475569; margin-bottom: 15px;">
            Shipping lifesaving pharmaceuticals, vaccines, active pharmaceutical ingredients (APIs), and clinical trial samples requires absolute compliance with Good Distribution Practice (GDP) standards. Temperature deviations in transit can destroy chemical formulations, rendering products ineffective or unsafe.
          </p>
          <p style="font-size: 0.95rem; line-height: 1.6; color: #475569; margin-bottom: 0;">
            Scan2Freight operates validated cold chain corridors, combining thick container insulation, calibrated refrigeration systems, and continuous data logging to ensure cargo safety.
          </p>
        </div>

        <!-- Calibrated Temperature Data Loggers -->
        <div class="sea-content-card" style="border-left: 5px solid #008080;">
          <h2>Continuous Calibrated Temperature Data Logging</h2>
          <p style="font-size: 0.95rem; line-height: 1.6; color: #475569; margin-bottom: 15px;">
            To satisfy international health ministry regulations (FDA, WHO, EMA), every pharmaceutical shipment must feature uninterrupted temperature monitoring logs:
          </p>
          <ul style="padding-left: 20px; font-size: 0.9rem; line-height: 1.7; color: #475569; margin-bottom: 0;">
            <li><strong>Single-Use USB Loggers:</strong> Stowed directly inside cargo boxes, recording temperature readings at 5-minute intervals. These are plugged into computers at destination to extract PDF logs.</li>
            <li><strong>Bluetooth & Cellular Beacons:</strong> Transmit real-time temperature, humidity, and light exposure alerts (indicating box openings) to our tracking dashboard.</li>
            <li><strong>NIST-Calibrated Sensors:</strong> All logger sensors undergo strict calibration checks periodically to verify reading accuracy.</li>
          </ul>
        </div>

        <!-- GDP and WHO Compliance Guidelines -->
        <div class="sea-content-card">
          <h2>GDP Compliance & WHO Temperature Standards</h2>
          <p style="font-size: 0.95rem; line-height: 1.6; color: #475569; margin-bottom: 15px;">
            We operate pharmaceutical transits under international safety bounds:
          </p>
          <ul style="padding-left: 20px; font-size: 0.9rem; line-height: 1.8; color: #475569; margin-bottom: 0;">
            <li><strong>GDP Audit Trails:</strong> Every transport segment—warehouse handling, road trucking, port transfer—is documented to prove cold chain continuity.</li>
            <li><strong>WHO guidelines (TRS 961):</strong> Standardized temperature controls for storage of sensitive vaccines (+2°C to +8°C) or ultra-cold frozen vaccines (-70°C).</li>
            <li><strong>Sanitization protocols:</strong> All vehicle container interiors are sanitized before cargo loading to prevent cross-contamination.</li>
          </ul>
        </div>

        <!-- FAQs -->
        <div class="min-faq-sec mt-5">
          <h3 class="mb-3">Pharma Compliance FAQ</h3>
          
          <div class="min-faq-item">
            <div class="min-faq-header d-flex justify-content-between align-items-center">
              <span>What is GDP in pharmaceutical logistics?</span>
              <i class="fas fa-chevron-down faq-icon"></i>
            </div>
            <div class="min-faq-body mt-2">
              GDP stands for Good Distribution Practice. It is a set of quality standards that logistics providers must meet to ensure the quality and integrity of pharmaceutical products is maintained throughout the distribution chain.
            </div>
          </div>

          <div class="min-faq-item">
            <div class="min-faq-header d-flex justify-content-between align-items-center">
              <span>How are ultra-cold vaccines shipped?</span>
              <i class="fas fa-chevron-down faq-icon"></i>
            </div>
            <div class="min-faq-body mt-2">
              Ultra-cold vaccine shipments (requiring temperatures below -70°C) are packed inside specialized vacuum-insulated containers filled with dry ice, which can maintain ultra-cold conditions for up to 10 days during air transit.
            </div>
          </div>
        </div>

        <!-- CTA Section -->
        <div style="background: linear-gradient(135deg, #004d4d, #008080); color: #ffffff; padding: 35px; border-radius: 12px; text-align: center; margin-top: 30px; box-shadow: 0 10px 20px rgba(0, 128, 128, 0.15);">
          <h3 style="font-family: 'Outfit', sans-serif; font-size: 1.8rem; font-weight: 800; margin-bottom: 10px; color: #ffffff;">Need Validated Pharma Shipping?</h3>
          <p style="font-size: 1rem; color: rgba(255,255,255,0.9); max-width: 600px; margin: 0 auto 20px;">
            Consult with our compliance specialists to arrange GDP-compliant transport and monitoring.
          </p>
          <a href="{{ route('public.quote') }}" class="btn-quote" style="display: inline-block; padding: 12px 35px; background: #e15f41; color: white; border-radius: 30px; text-decoration: none; font-weight: 700; transition: background 0.2s; box-shadow: 0 4px 10px rgba(225,95,65,0.4);">
            Speak to a Compliance Officer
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


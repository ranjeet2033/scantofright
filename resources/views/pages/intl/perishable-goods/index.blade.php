@extends('layouts.app')

<!-- 
  SEO TITLE TAG: Cold Chain Reefer & Perishable Goods Shipping India | Scan2Freight
  META DESCRIPTION: Professional perishable goods shipping & cold chain logistics by Scan2Freight. Temperature charts, FSSAI clearance, & phytosanitary rules. Get a quote!
  SEO KEYWORDS: perishable goods shipping India, cold chain logistics Ludhiana, reefer container temperature range, FSSAI customs clearance, phytosanitary certificate India
-->

@section('content')
<main class="minimal-service-page">
  <link rel="stylesheet" href="{{ asset('assets/css/intl-services.css') }}?v={{ file_exists(public_path('assets/css/intl-services.css')) ? filemtime(public_path('assets/css/intl-services.css')) : time() }}">

  <!-- JSON-LD Structured Data (Schemas) -->
  <script type="application/ld+json">
  {
    "@@context": "https://schema.org",
    "@@type": "Service",
    "serviceType": "Perishable Goods Cold Chain Logistics",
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
    "description": "Temperature-controlled cold chain logistics for food products, fruits, dairy, and pharmaceuticals under FSSAI and plant quarantine bounds."
  }
  </script>

  <div class="container">
    <!-- Breadcrumb Section -->
    <div class="min-breadcrumb">
      <a href="{{ route('home') }}">Home</a> &nbsp;/&nbsp; 
      <a href="{{ route('services') }}">Services</a> &nbsp;/&nbsp; 
      <span style="color:#008080;">Perishables Overview</span>
    </div>

    <!-- Hero Banner -->
    <div class="min-hero" style="--hero-bg: url('{{ asset('images/sea_freight.webp') }}');">
      <span class="min-tag">Cold Chain Logistics</span>
      <h1><b>Perishable Goods</b> Overview</h1>
      <p>The complete guide to temperature-controlled logistics, commodity charts, FSSAI rules, and cold chain safety.</p>
    </div>

    <!-- Two Column Layout -->
    <div class="sea-layout">
      
      <!-- Left Column: Sticky Sidebar -->
      <aside class="sea-sidebar">
        <h3>Perishables Guide</h3>
        <ul class="sea-sidebar-menu">
          <li class="sea-sidebar-item active">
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
          <li class="sea-sidebar-item">
            <a href="{{ route('perishable-goods.pharma') }}">
              <i class="fas fa-prescription-bottle-alt"></i> Pharma Compliance
            </a>
          </li>
        </ul>

        <div class="sea-sidebar-cta">
          <h4>Reefer Booking?</h4>
          <p>Book pre-cooled reefer slots and active thermal sensor setups. Consult our specialists.</p>
          <a href="{{ route('public.quote') }}" class="btn-sidebar-quote">Get a Quote</a>
        </div>
      </aside>

      <!-- Right Column: Content Area -->
      <div class="sea-content">
        
        <!-- Overview Card -->
        <div class="sea-content-card">
          <h2>End-to-End Cold Chain Integrity</h2>
          <p style="font-size: 0.95rem; line-height: 1.6; color: #475569; margin-bottom: 15px;">
            Perishable cargo shipping requires absolute precision. Even minor deviations from target storage conditions can trigger bacterial growth, rapid decay, or complete cargo spoilage.
          </p>
          <p style="font-size: 0.95rem; line-height: 1.6; color: #475569; margin-bottom: 0;">
            At Scan2Freight, we coordinate premium cold chain networks across sea, air, and road routes. From pre-loading container cooling to real-time temperature tracking and expedited customs clearance, we protect your goods every step of the way.
          </p>
        </div>

        <!-- Temperature Settings Table by Commodity -->
        <div class="sea-content-card">
          <h2>Required Storage Settings by Commodity</h2>
          <p style="font-size: 0.95rem; line-height: 1.6; color: #475569; margin-bottom: 20px;">
            Match your perishable products to our precise cargo hold and reefer container configurations:
          </p>
          <div class="table-responsive" style="overflow-x: auto;">
            <table class="table" style="width: 100%; border-collapse: collapse; font-size: 0.9rem; text-align: left; margin-bottom: 0;">
              <thead>
                <tr style="background: #f1f2f6; border-bottom: 2px solid #e2e8f0; color: #004d4d; font-weight: 700;">
                  <th style="padding: 12px 15px;">Commodity Type</th>
                  <th style="padding: 12px 15px;">Target Temp Range</th>
                  <th style="padding: 12px 15px;">Relative Humidity (RH)</th>
                  <th style="padding: 12px 15px;">Fresh Air Ventilation</th>
                </tr>
              </thead>
              <tbody>
                <tr style="border-bottom: 1px solid #e2e8f0;">
                  <td style="padding: 12px 15px; font-weight: 600;">Fresh Fruits & Green Vegetables</td>
                  <td style="padding: 12px 15px; color: #008080; font-weight: 600;">0°C to +4°C</td>
                  <td style="padding: 12px 15px;">90% - 95%</td>
                  <td style="padding: 12px 15px;">15 - 25 CBM/h (prevents ethylene buildup)</td>
                </tr>
                <tr style="border-bottom: 1px solid #e2e8f0;">
                  <td style="padding: 12px 15px; font-weight: 600;">Dairy, Butter & Fresh Cheeses</td>
                  <td style="padding: 12px 15px; color: #008080; font-weight: 600;">+2°C to +6°C</td>
                  <td style="padding: 12px 15px;">80% - 85%</td>
                  <td style="padding: 12px 15px;">Closed (0 CBM/h)</td>
                </tr>
                <tr style="border-bottom: 1px solid #e2e8f0;">
                  <td style="padding: 12px 15px; font-weight: 600;">Frozen Meat & Poultry</td>
                  <td style="padding: 12px 15px; color: #008080; font-weight: 600;">-18°C to -22°C</td>
                  <td style="padding: 12px 15px;">Not controlled</td>
                  <td style="padding: 12px 15px;">Closed (0 CBM/h)</td>
                </tr>
                <tr style="border-bottom: 1px solid #e2e8f0;">
                  <td style="padding: 12px 15px; font-weight: 600;">Frozen Ice Cream & Seafood</td>
                  <td style="padding: 12px 15px; color: #008080; font-weight: 600;">-25°C to -30°C</td>
                  <td style="padding: 12px 15px;">Not controlled</td>
                  <td style="padding: 12px 15px;">Closed (0 CBM/h)</td>
                </tr>
                <tr style="border-bottom: 1px solid #e2e8f0;">
                  <td style="padding: 12px 15px; font-weight: 600;">Clinical Pharma & Vaccines</td>
                  <td style="padding: 12px 15px; color: #008080; font-weight: 600;">+2°C to +8°C</td>
                  <td style="padding: 12px 15px;">Controlled < 60%</td>
                  <td style="padding: 12px 15px;">Closed (0 CBM/h)</td>
                </tr>
              </tbody>
            </table>
          </div>
        </div>

        <!-- Regulatory & Customs Compliance -->
        <div class="sea-content-card" style="border-left: 5px solid #008080;">
          <h2>Phytosanitary & Food Safety Clearances</h2>
          <p style="font-size: 0.95rem; line-height: 1.6; color: #475569; margin-bottom: 15px;">
            Cross-border shipping of agricultural and food items must comply with international quarantine laws:
          </p>
          <ul style="padding-left: 20px; font-size: 0.9rem; line-height: 1.7; color: #475569; margin-bottom: 0;">
            <li><strong>FSSAI Import Clearance:</strong> Food safety officers verify product labeling (expiry dates, ingredients lists) and extract physical samples for lab tests at Indian entry customs ports.</li>
            <li><strong>Phytosanitary Certificate:</strong> Mandatory document issued by the exporting country's plant quarantine authority, certifying that plant-based cargo is free from quarantine pests.</li>
            <li><strong>Animal Quarantine (AQCS) Release:</strong> Health clearance issued by government quarantine veterinarians verifying that imported dairy, meat, and animal derivatives are disease-free.</li>
          </ul>
        </div>

        <!-- FAQs -->
        <div class="min-faq-sec mt-5">
          <h3 class="mb-3">Cold Chain FAQ</h3>
          
          <div class="min-faq-item">
            <div class="min-faq-header d-flex justify-content-between align-items-center">
              <span>What is a phytosanitary certificate?</span>
              <i class="fas fa-chevron-down faq-icon"></i>
            </div>
            <div class="min-faq-body mt-2">
              A phytosanitary certificate is an official government document certifying that plants, plant products, or agricultural cargo have been inspected and are free from quarantine pests and plant diseases.
            </div>
          </div>

          <div class="min-faq-item">
            <div class="min-faq-header d-flex justify-content-between align-items-center">
              <span>What happens if the container loses power during transit?</span>
              <i class="fas fa-chevron-down faq-icon"></i>
            </div>
            <div class="min-faq-body mt-2">
              Our IoT sensors monitor power connections in real-time. If a power drop is detected, an automated alarm is sent to the nearest dispatch office, and a backup generator set (Gen-Set) is deployed to maintain cooling.
            </div>
          </div>
        </div>

        <!-- CTA Section -->
        <div style="background: linear-gradient(135deg, #004d4d, #008080); color: #ffffff; padding: 35px; border-radius: 12px; text-align: center; margin-top: 30px; box-shadow: 0 10px 20px rgba(0, 128, 128, 0.15);">
          <h3 style="font-family: 'Outfit', sans-serif; font-size: 1.8rem; font-weight: 800; margin-bottom: 10px; color: #ffffff;">Need Immediate Cold Chain Capacity?</h3>
          <p style="font-size: 1rem; color: rgba(255,255,255,0.9); max-width: 600px; margin: 0 auto 20px;">
            Book pre-cooled reefer containers or temperature-monitored air cargo slots today.
          </p>
          <a href="{{ route('public.quote') }}" class="btn-quote" style="display: inline-block; padding: 12px 35px; background: #e15f41; color: white; border-radius: 30px; text-decoration: none; font-weight: 700; transition: background 0.2s; box-shadow: 0 4px 10px rgba(225,95,65,0.4);">
            Request Cold Chain Quote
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


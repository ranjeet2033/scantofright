@extends('layouts.app')

<!-- 
  SEO TITLE TAG: International Personal Courier & Parcel Shipping India | Scan2Freight
  META DESCRIPTION: Fast, secure international personal courier services by Scan2Freight. Door-to-door parcel pickups, customs documentation help, & global tracking. Get a quote!
  SEO KEYWORDS: personal courier international, door to door parcel shipping, international gift courier, package wrapping guidelines, restricted shipping items
-->

@section('content')
<main class="minimal-service-page">
  <link rel="stylesheet" href="{{ asset('assets/css/intl-services.css') }}?v={{ file_exists(public_path('assets/css/intl-services.css')) ? filemtime(public_path('assets/css/intl-services.css')) : time() }}">

  <!-- JSON-LD Structured Data (Schemas) -->
  <script type="application/ld+json">
  {
    "@@context": "https://schema.org",
    "@@type": "Service",
    "serviceType": "Personal Courier Services",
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
    "description": "International door-to-door express parcel deliveries, secure custom packaging, and customs clearing assistance."
  }
  </script>

  <div class="container">
    <!-- Breadcrumb Section -->
    <div class="min-breadcrumb">
      <a href="{{ route('home') }}">Home</a> &nbsp;/&nbsp; 
      <a href="{{ route('services') }}">Services</a> &nbsp;/&nbsp; 
      <span style="color:#008080;">Personal Courier</span>
    </div>

    <!-- Hero Banner -->
    <div class="min-hero" style="--hero-bg: url('{{ asset('images/scan2freight_courier.jpg') }}');">
      <span class="min-tag">Courier Solutions</span>
      <h1><b>Personal</b> Courier</h1>
      <p>Fast, secure international parcel shipping for individuals and families.</p>
    </div>

    <!-- Two Column Layout -->
    <div class="sea-layout">
      
      <!-- Left Column: Sticky Sidebar -->
      <aside class="sea-sidebar">
        <h3>Supply Chain Guide</h3>
        <ul class="sea-sidebar-menu">
          <li class="sea-sidebar-item">
            <a href="{{ route('3pl') }}">
              <i class="fas fa-warehouse"></i> Warehousing & 3PL
            </a>
          </li>
          <li class="sea-sidebar-item">
            <a href="{{ route('b2b') }}">
              <i class="fas fa-truck-loading"></i> B2B Enterprise Logistics
            </a>
          </li>
          <li class="sea-sidebar-item">
            <a href="{{ route('ecommerce') }}">
              <i class="fas fa-shopping-cart"></i> E-commerce Shipping
            </a>
          </li>
          <li class="sea-sidebar-item">
            <a href="{{ route('ondc') }}">
              <i class="fas fa-store"></i> ONDC Fulfillment
            </a>
          </li>
          <li class="sea-sidebar-item active">
            <a href="{{ route('personal-courier') }}">
              <i class="fas fa-paper-plane"></i> Personal Courier
            </a>
          </li>
        </ul>

        <div class="sea-sidebar-cta">
          <h4>Ship a Parcel?</h4>
          <p>Book doorstep collection, calculate shipping weights, or review custom packing guidelines. Speak to our courier desk.</p>
          <a href="{{ route('public.quote') }}" class="btn-sidebar-quote">Get a Quote</a>
        </div>
      </aside>

      <!-- Right Column: Content Area -->
      <div class="sea-content">
        
        <!-- Overview Card -->
        <div class="sea-content-card">
          <h2>Door-to-Door Express Personal Courier</h2>
          <p style="font-size: 0.95rem; line-height: 1.6; color: #475569; margin-bottom: 20px;">
            Sending personal documents, university transcripts, or festival gifts to family abroad requires a reliable express shipping service. We offer secure door-to-door express parcel deliveries to over 220 countries and territories.
          </p>

          <img src="{{ asset('images/scan2freight_courier.jpg') }}" alt="Scan2Freight Express Courier Service - Door-to-Door Delivery" style="width: 100%; height: auto; border-radius: 8px; margin-bottom: 20px; box-shadow: 0 5px 15px rgba(0,0,0,0.1);">

          <p style="font-size: 0.95rem; line-height: 1.6; color: #475569; margin-bottom: 0;">
            Book online to schedule a doorstep parcel pickup, get packing materials, and complete customs declarations effortlessly.
          </p>
        </div>

        <!-- Custom Packaging & Restricted lists -->
        <div class="sea-content-card" style="border-left: 5px solid #008080;">
          <h2>Parcel Packing & Prohibited Items Guide</h2>
          <p style="font-size: 0.95rem; line-height: 1.6; color: #475569; margin-bottom: 15px;">
            Ensure your package complies with air transport safety rules:
          </p>
          <ul style="padding-left: 20px; font-size: 0.9rem; line-height: 1.7; color: #475569; margin-bottom: 0;">
            <li><strong>Double-Wall Packaging:</strong> Use thick, double-walled cardboard boxes for fragile gifts or heavy items, sealing corners with heavy-duty shipping tape.</li>
            <li><strong>Prohibited Items:</strong> Dangerous goods, aerosol cans, loose lithium batteries, flammable liquids, perfumes, currency, and perishables cannot be shipped.</li>
            <li><strong>Customs Invoices:</strong> Clearly detail every item inside the box (e.g., "Cotton Dress - Value Rs.1500") to avoid delays at international border gates.</li>
          </ul>
        </div>

        <!-- Process -->
        <div class="sea-content-card">
          <h2>Step-by-Step Courier Process</h2>
          <div class="process-steps" style="font-size: 0.9rem; line-height: 1.8; color: #475569;">
            <div class="step mb-3"><strong>1. Booking:</strong> Enter package dimensions, weights, and destination address to get instant rates.</div>
            <div class="step mb-3"><strong>2. Doorstep Pickup:</strong> A courier driver collects the sealed package from your home or office address.</div>
            <div class="step mb-3"><strong>3. Security Scan:</strong> The package is scanned at our local terminal to verify weight and check for restricted items.</div>
            <div class="step"><strong>4. Air Transit:</strong> Dispatched via partner cargo airlines, cleared through customs, and delivered directly to the recipient's door.</div>
          </div>
        </div>

        <!-- FAQs -->
        <div class="min-faq-sec mt-5">
          <h3 class="mb-3">Courier FAQ</h3>
          
          <div class="min-faq-item">
            <div class="min-faq-header d-flex justify-content-between align-items-center">
              <span>What items are prohibited from shipping?</span>
              <i class="fas fa-chevron-down faq-icon"></i>
            </div>
            <div class="min-faq-body mt-2">
              Flammable liquids, perfumes, aerosol sprays, batteries, loose cash, weapons, drugs, and perishable foods are prohibited on all international passenger and cargo flights.
            </div>
          </div>

          <div class="min-faq-item">
            <div class="min-faq-header d-flex justify-content-between align-items-center">
              <span>Do I need to pay customs duties for international gift shipments?</span>
              <i class="fas fa-chevron-down faq-icon"></i>
            </div>
            <div class="min-faq-body mt-2">
              Import duties and taxes are determined by the customs authorities of the destination country, and local taxes may apply even for packages marked as "Gifts."
            </div>
          </div>
        </div>

        <!-- CTA Section -->
        <div style="background: linear-gradient(135deg, #004d4d, #008080); color: #ffffff; padding: 35px; border-radius: 12px; text-align: center; margin-top: 30px; box-shadow: 0 10px 20px rgba(0, 128, 128, 0.15);">
          <h3 style="font-family: 'Outfit', sans-serif; font-size: 1.8rem; font-weight: 800; margin-bottom: 10px; color: #ffffff;">Need Express Parcel Shipping?</h3>
          <p style="font-size: 1rem; color: rgba(255,255,255,0.9); max-width: 600px; margin: 0 auto 20px;">
            Book doorstep parcel pickup and get international shipping rates.
          </p>
          <a href="{{ route('public.quote') }}" class="btn-quote" style="display: inline-block; padding: 12px 35px; background: #e15f41; color: white; border-radius: 30px; text-decoration: none; font-weight: 700; transition: background 0.2s; box-shadow: 0 4px 10px rgba(225,95,65,0.4);">
            Request Courier Rates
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


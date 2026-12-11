@extends('layouts.app')

<!-- 
  SEO TITLE TAG: ONDC Logistics & Fulfillment India | Scan2Freight
  META DESCRIPTION: Direct registry ONDC fulfillment & logistics service provider (LSP) by Scan2Freight. Automated order syncing & courier dispatches. Get a quote!
  SEO KEYWORDS: ONDC logistics provider, ONDC fulfillment India, open network for digital commerce, ONDC seller integration, LSP shipping API
-->

@section('content')
<main class="minimal-service-page">
  <link rel="stylesheet" href="{{ asset('assets/css/intl-services.css') }}?v={{ file_exists(public_path('assets/css/intl-services.css')) ? filemtime(public_path('assets/css/intl-services.css')) : time() }}">

  <!-- JSON-LD Structured Data (Schemas) -->
  <script type="application/ld+json">
  {
    "@@context": "https://schema.org",
    "@@type": "Service",
    "serviceType": "ONDC Logistics & Fulfillment",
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
    "areaServed": "India",
    "description": "Registered ONDC LSP logistics, automated network order syncs, shipping label generation, and SLA monitoring."
  }
  </script>

  <div class="container">
    <!-- Breadcrumb Section -->
    <div class="min-breadcrumb">
      <a href="{{ route('home') }}">Home</a> &nbsp;/&nbsp; 
      <a href="{{ route('services') }}">Services</a> &nbsp;/&nbsp; 
      <span style="color:#008080;">ONDC Fulfillment</span>
    </div>

    <!-- Hero Banner -->
    <div class="min-hero" style="--hero-bg: url('{{ asset('images/svc_ondc.webp') }}');">
      <span class="min-tag">ONDC Network Solutions</span>
      <h1><b>ONDC</b> Fulfillment</h1>
      <p>Direct-to-consumer open network delivery and automated order sync solutions.</p>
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
          <li class="sea-sidebar-item active">
            <a href="{{ route('ondc') }}">
              <i class="fas fa-store"></i> ONDC Fulfillment
            </a>
          </li>
          <li class="sea-sidebar-item">
            <a href="{{ route('personal-courier') }}">
              <i class="fas fa-paper-plane"></i> Personal Courier
            </a>
          </li>
        </ul>

        <div class="sea-sidebar-cta">
          <h4>ONDC Registry Setup?</h4>
          <p>Register Scan2Freight as your ONDC logistics provider (LSP) or request API keys. Talk to our ONDC desk.</p>
          <a href="{{ route('public.quote') }}" class="btn-sidebar-quote">Get a Quote</a>
        </div>
      </aside>

      <!-- Right Column: Content Area -->
      <div class="sea-content">
        
        <!-- Overview Card -->
        <div class="sea-content-card">
          <h2>Registered ONDC Logistics Service Provider (LSP)</h2>
          <p style="font-size: 0.95rem; line-height: 1.6; color: #475569; margin-bottom: 15px;">
            The Open Network for Digital Commerce (ONDC) is transforming B2C commerce in India. Sellers can bypass high-commission marketplaces and connect directly to buyers using open protocols.
          </p>
          <p style="font-size: 0.95rem; line-height: 1.6; color: #475569; margin-bottom: 0;">
            As a certified LSP on the ONDC registry, Scan2Freight helps local merchants, D2C brands, and retail shops fulfill orders with automated API syncs and fast courier dispatches.
          </p>
        </div>

        <!-- ODC Protocol & Barcodes -->
        <div class="sea-content-card" style="border-left: 5px solid #008080;">
          <h2>ONDC Protocol Sync & Label Generation</h2>
          <p style="font-size: 0.95rem; line-height: 1.6; color: #475569; margin-bottom: 15px;">
            We simplify ONDC logistics compliance for sellers:
          </p>
          <ul style="padding-left: 20px; font-size: 0.9rem; line-height: 1.7; color: #475569; margin-bottom: 0;">
            <li><strong>Beckn Protocol Mapping:</strong> Automated order syncing using Beckn API standards to accept delivery requests instantly.</li>
            <li><strong>Automated Label Printing:</strong> Instant generation of ONDC-compliant shipping labels and barcodes upon order confirmation.</li>
            <li><strong>SLA Compliance:</strong> Monitoring package pickups and delivery windows to meet strict network SLAs and reduce cancellations.</li>
          </ul>
        </div>

        <!-- Timeline -->
        <div class="sea-content-card">
          <h2>ONDC Fulfillment Workflow</h2>
          <div class="process-steps" style="font-size: 0.9rem; line-height: 1.8; color: #475569;">
            <div class="step mb-3"><strong>1. Seller Registry:</strong> Register your catalog on an ONDC seller app and select Scan2Freight as your logistics provider.</div>
            <div class="step mb-3"><strong>2. Order Receipt:</strong> A customer purchases from any buyer app, which triggers an automated booking request in our system.</div>
            <div class="step mb-3"><strong>3. Warehouse Pack:</strong> Printing labels, packing the items securely, and transferring the package to the courier.</div>
            <div class="step"><strong>4. SCT Delivery:</strong> Fast transit and door delivery, with real-time tracking updates synced back to the network.</div>
          </div>
        </div>

        <!-- FAQs -->
        <div class="min-faq-sec mt-5">
          <h3 class="mb-3">ONDC FAQ</h3>
          
          <div class="min-faq-item">
            <div class="min-faq-header d-flex justify-content-between align-items-center">
              <span>What is an LSP on ONDC?</span>
              <i class="fas fa-chevron-down faq-icon"></i>
            </div>
            <div class="min-faq-body mt-2">
              An LSP (Logistics Service Provider) is a shipping and delivery partner registered on the ONDC network that handles physical order collection and shipping for seller apps.
            </div>
          </div>

          <div class="min-faq-item">
            <div class="min-faq-header d-flex justify-content-between align-items-center">
              <span>Do I need to sign a separate contract with Scan2Freight?</span>
              <i class="fas fa-chevron-down faq-icon"></i>
            </div>
            <div class="min-faq-body mt-2">
              Once you configure us as your LSP on your ONDC seller console, logistics requests are processed automatically under standard network tariffs.
            </div>
          </div>
        </div>

        <!-- CTA Section -->
        <div style="background: linear-gradient(135deg, #004d4d, #008080); color: #ffffff; padding: 35px; border-radius: 12px; text-align: center; margin-top: 30px; box-shadow: 0 10px 20px rgba(0, 128, 128, 0.15);">
          <h3 style="font-family: 'Outfit', sans-serif; font-size: 1.8rem; font-weight: 800; margin-bottom: 10px; color: #ffffff;">Enable ONDC Deliveries for Your Store</h3>
          <p style="font-size: 1rem; color: rgba(255,255,255,0.9); max-width: 600px; margin: 0 auto 20px;">
            Connect your seller console to Scan2Freight LSP for automated shipping.
          </p>
          <a href="{{ route('public.quote') }}" class="btn-quote" style="display: inline-block; padding: 12px 35px; background: #e15f41; color: white; border-radius: 30px; text-decoration: none; font-weight: 700; transition: background 0.2s; box-shadow: 0 4px 10px rgba(225,95,65,0.4);">
            Request ONDC LSP Setup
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


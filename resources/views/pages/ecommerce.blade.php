@extends('layouts.app')

<!-- 
  SEO TITLE TAG: E-commerce Shipping & Fulfillment India | Scan2Freight
  META DESCRIPTION: Professional e-commerce shipping, API store integrations, & parcel fulfillment by Scan2Freight. Cash on Delivery (COD) & returns. Get a quote!
  SEO KEYWORDS: e-commerce shipping India, parcel fulfillment Ludhiana, Shopify shipping API, cash on delivery courier, reverse logistics returns
-->

@section('content')
<main class="minimal-service-page">
  <link rel="stylesheet" href="{{ asset('assets/css/intl-services.css') }}?v={{ file_exists(public_path('assets/css/intl-services.css')) ? filemtime(public_path('assets/css/intl-services.css')) : time() }}">

  <!-- JSON-LD Structured Data (Schemas) -->
  <script type="application/ld+json">
  {
    "@@context": "https://schema.org",
    "@@type": "Service",
    "serviceType": "E-commerce Shipping & Fulfillment",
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
    "description": "API store syncing, warehouse kitting, cash-on-delivery collections, and reverse logistics return services."
  }
  </script>

  <div class="container">
    <!-- Breadcrumb Section -->
    <div class="min-breadcrumb">
      <a href="{{ route('home') }}">Home</a> &nbsp;/&nbsp; 
      <a href="{{ route('services') }}">Services</a> &nbsp;/&nbsp; 
      <span style="color:#008080;">E-commerce Shipping</span>
    </div>

    <!-- Hero Banner -->
    <div class="min-hero" style="--hero-bg: url('{{ asset('images/svc_ecommerce.webp') }}');">
      <span class="min-tag">E-commerce Solutions</span>
      <h1><b>E-commerce</b> Shipping</h1>
      <p>Fast order fulfillment, API integrations, and scalable B2C distribution for online brands.</p>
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
          <li class="sea-sidebar-item active">
            <a href="{{ route('ecommerce') }}">
              <i class="fas fa-shopping-cart"></i> E-commerce Shipping
            </a>
          </li>
          <li class="sea-sidebar-item">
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
          <h4>Fulfillment Setup?</h4>
          <p>Request integration assistance, COD tariffs, or reverse logistics setups. Consult our e-commerce desk.</p>
          <a href="{{ route('public.quote') }}" class="btn-sidebar-quote">Get a Quote</a>
        </div>
      </aside>

      <!-- Right Column: Content Area -->
      <div class="sea-content">
        
        <!-- Overview Card -->
        <div class="sea-content-card">
          <h2>Omnichannel E-commerce Shipping</h2>
          <p style="font-size: 0.95rem; line-height: 1.6; color: #475569; margin-bottom: 15px;">
            E-commerce brands require fast, automated shipping solutions to meet customer expectations. We provide API-driven store integrations, secure warehouse staging, and prompt domestic courier distribution.
          </p>
          <p style="font-size: 0.95rem; line-height: 1.6; color: #475569; margin-bottom: 0;">
            Connect your storefront directly to our shipping panel to automate shipping label generation, schedule parcel pickups, and track packages in real-time.
          </p>
        </div>

        <!-- COD & Reverse Logistics -->
        <div class="sea-content-card" style="border-left: 5px solid #008080;">
          <h2>COD Collection & Returns Management</h2>
          <p style="font-size: 0.95rem; line-height: 1.6; color: #475569; margin-bottom: 15px;">
            We help online brands manage B2C cash flows and product returns:
          </p>
          <ul style="padding-left: 20px; font-size: 0.9rem; line-height: 1.7; color: #475569; margin-bottom: 0;">
            <li><strong>COD Remittances:</strong> Secure Cash-on-Delivery collections with fast remittance cycles to keep your business cash flow moving.</li>
            <li><strong>Reverse Logistics (Returns):</strong> Pick up returned items from customer locations, inspect product quality, and restock items back into active warehouse inventory.</li>
            <li><strong>Weight Reconciliation:</strong> Automated weight audits using laser sensors to prevent incorrect shipping charges from carriers.</li>
          </ul>
        </div>

        <!-- Timeline -->
        <div class="sea-content-card">
          <h2>B2C Fulfillment Process</h2>
          <div class="process-steps" style="font-size: 0.9rem; line-height: 1.8; color: #475569;">
            <div class="step mb-3"><strong>1. API Integration:</strong> Connect your Shopify, WooCommerce, or custom storefront to our APIs.</div>
            <div class="step mb-3"><strong>2. Stock Positioning:</strong> Distribute your inventory across our regional warehouses to place products closer to customers.</div>
            <div class="step mb-3"><strong>3. Same-Day Pick & Pack:</strong> Orders placed online are picked, packed, and labeled for dispatch within hours.</div>
            <div class="step"><strong>4. Last-Mile Delivery:</strong> Fast courier delivery to the buyer's address with digital proof of delivery.</div>
          </div>
        </div>

        <!-- FAQs -->
        <div class="min-faq-sec mt-5">
          <h3 class="mb-3">E-commerce FAQ</h3>
          
          <div class="min-faq-item">
            <div class="min-faq-header d-flex justify-content-between align-items-center">
              <span>Do you offer Cash on Delivery (COD) services?</span>
              <i class="fas fa-chevron-down faq-icon"></i>
            </div>
            <div class="min-faq-body mt-2">
              Yes, we support COD collections across major commercial pin codes, offering regular weekly remittances to your bank account.
            </div>
          </div>

          <div class="min-faq-item">
            <div class="min-faq-header d-flex justify-content-between align-items-center">
              <span>How are reverse shipments (returns) handled?</span>
              <i class="fas fa-chevron-down faq-icon"></i>
            </div>
            <div class="min-faq-body mt-2">
              Returned items are collected from buyers, routed back to our nearest sorting hub, inspected for damages, and either restocked or returned to your factory.
            </div>
          </div>
        </div>

        <!-- CTA Section -->
        <div style="background: linear-gradient(135deg, #004d4d, #008080); color: #ffffff; padding: 35px; border-radius: 12px; text-align: center; margin-top: 30px; box-shadow: 0 10px 20px rgba(0, 128, 128, 0.15);">
          <h3 style="font-family: 'Outfit', sans-serif; font-size: 1.8rem; font-weight: 800; margin-bottom: 10px; color: #ffffff;">Ready to Scale Your E-commerce Shipping?</h3>
          <p style="font-size: 1rem; color: rgba(255,255,255,0.9); max-width: 600px; margin: 0 auto 20px;">
            Set up warehouse fulfillment and secure courier accounts with Scan2Freight today.
          </p>
          <a href="{{ route('public.quote') }}" class="btn-quote" style="display: inline-block; padding: 12px 35px; background: #e15f41; color: white; border-radius: 30px; text-decoration: none; font-weight: 700; transition: background 0.2s; box-shadow: 0 4px 10px rgba(225,95,65,0.4);">
            Request E-commerce Tariffs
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


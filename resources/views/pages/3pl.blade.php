@extends('layouts.app')

<!-- 
  SEO TITLE TAG: 3PL Warehousing & Contract Logistics India | Scan2Freight
  META DESCRIPTION: Professional third-party logistics (3PL) & warehouse storage by Scan2Freight. Real-time WMS, inventory tracking, & pick-pack fulfillment. Get a quote!
  SEO KEYWORDS: 3PL warehousing India, third party logistics Ludhiana, contract logistics, warehouse management system, inventory storage
-->

@section('content')
<main class="minimal-service-page">
  <link rel="stylesheet" href="{{ asset('assets/css/intl-services.css') }}?v={{ file_exists(public_path('assets/css/intl-services.css')) ? filemtime(public_path('assets/css/intl-services.css')) : time() }}">

  <!-- JSON-LD Structured Data (Schemas) -->
  <script type="application/ld+json">
  {
    "@@context": "https://schema.org",
    "@@type": "Service",
    "serviceType": "3PL Warehousing & Contract Logistics",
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
    "description": "State-of-the-art 3PL warehousing, inventory management, pick and pack fulfillment, and WMS integration."
  }
  </script>

  <div class="container">
    <!-- Breadcrumb Section -->
    <div class="min-breadcrumb">
      <a href="{{ route('home') }}">Home</a> &nbsp;/&nbsp; 
      <a href="{{ route('services') }}">Services</a> &nbsp;/&nbsp; 
      <span style="color:#008080;">Warehousing & 3PL</span>
    </div>

    <!-- Hero Banner -->
    <div class="min-hero" style="--hero-bg: url('{{ asset('images/svc_3pl.webp') }}');">
      <span class="min-tag">Contract Logistics</span>
      <h1><b>Warehousing</b> & 3PL</h1>
      <p>Comprehensive third-party logistics, modern storage facilities, and scalable inventory management.</p>
    </div>

    <!-- Two Column Layout -->
    <div class="sea-layout">
      
      <!-- Left Column: Sticky Sidebar -->
      <aside class="sea-sidebar">
        <h3>Supply Chain Guide</h3>
        <ul class="sea-sidebar-menu">
          <li class="sea-sidebar-item active">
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
          <li class="sea-sidebar-item">
            <a href="{{ route('personal-courier') }}">
              <i class="fas fa-paper-plane"></i> Personal Courier
            </a>
          </li>
        </ul>

        <div class="sea-sidebar-cta">
          <h4>Need 3PL Space?</h4>
          <p>Book warehouse storage spaces, pick-pack fulfillment, or contract logistics. Talk to our logistics team.</p>
          <a href="{{ route('public.quote') }}" class="btn-sidebar-quote">Get a Quote</a>
        </div>
      </aside>

      <!-- Right Column: Content Area -->
      <div class="sea-content">
        
        <!-- Overview Card -->
        <div class="sea-content-card">
          <h2>Third-Party Logistics (3PL) & Storage Solutions</h2>
          <p style="font-size: 0.95rem; line-height: 1.6; color: #475569; margin-bottom: 15px;">
            Scaling your business requires efficient inventory storage and fulfillment without the heavy capital expenditure of building physical warehouses. Our 3PL solutions help you store and distribute products efficiently.
          </p>
          <p style="font-size: 0.95rem; line-height: 1.6; color: #475569; margin-bottom: 0;">
            We operate modern, multi-tenant fulfillment warehouses near major transportation hubs, helping businesses manage stock levels and fulfill orders efficiently.
          </p>
        </div>

        <!-- WMS & Inventory Audits -->
        <div class="sea-content-card" style="border-left: 5px solid #008080;">
          <h2>Advanced WMS & Real-Time Inventory Control</h2>
          <p style="font-size: 0.95rem; line-height: 1.6; color: #475569; margin-bottom: 15px;">
            We keep your inventory organized and tracked using advanced technologies:
          </p>
          <ul style="padding-left: 20px; font-size: 0.9rem; line-height: 1.7; color: #475569; margin-bottom: 0;">
            <li><strong>Warehouse Management System (WMS):</strong> Real-time inventory tracking, showing stock locations, SKUs, and batch codes.</li>
            <li><strong>Inventory Audits:</strong> Cycle counting and physical audits to maintain stock accuracy.</li>
            <li><strong>Value-Added Services (VAS):</strong> Specialized kitting, bundling, packaging, and custom barcode labeling for retail distribution.</li>
          </ul>
        </div>

        <!-- Workflow -->
        <div class="sea-content-card">
          <h2>The 3PL Fulfillment Process</h2>
          <div class="process-steps" style="font-size: 0.9rem; line-height: 1.8; color: #475569;">
            <div class="step mb-3"><strong>1. Inbound Receiving:</strong> Cargo arrives at our loading dock, is counted, checked for damage, and logged into the WMS.</div>
            <div class="step mb-3"><strong>2. Putaway:</strong> Goods are placed in optimized storage racks or bins based on product turn rate and size.</div>
            <div class="step mb-3"><strong>3. Pick & Pack:</strong> When orders flow in from your sales channels, our team picks the items, packs them securely, and prints shipping labels.</div>
            <div class="step"><strong>4. Outbound Shipping:</strong> Handing over parcels to courier networks or shipping lines for final-mile delivery.</div>
          </div>
        </div>

        <!-- FAQs -->
        <div class="min-faq-sec mt-5">
          <h3 class="mb-3">3PL FAQ</h3>
          
          <div class="min-faq-item">
            <div class="min-faq-header d-flex justify-content-between align-items-center">
              <span>What is a multi-tenant warehouse?</span>
              <i class="fas fa-chevron-down faq-icon"></i>
            </div>
            <div class="min-faq-body mt-2">
              A multi-tenant warehouse allows multiple companies to share storage space, labor, and equipment under one roof, reducing overhead costs for each business.
            </div>
          </div>

          <div class="min-faq-item">
            <div class="min-faq-header d-flex justify-content-between align-items-center">
              <span>Can we integrate our online store with your WMS?</span>
              <i class="fas fa-chevron-down faq-icon"></i>
            </div>
            <div class="min-faq-body mt-2">
              Yes, our WMS features standard APIs that connect to Shopify, WooCommerce, Magento, and major ERP systems to sync order and inventory data.
            </div>
          </div>
        </div>

        <!-- CTA Section -->
        <div style="background: linear-gradient(135deg, #004d4d, #008080); color: #ffffff; padding: 35px; border-radius: 12px; text-align: center; margin-top: 30px; box-shadow: 0 10px 20px rgba(0, 128, 128, 0.15);">
          <h3 style="font-family: 'Outfit', sans-serif; font-size: 1.8rem; font-weight: 800; margin-bottom: 10px; color: #ffffff;">Optimize Your Warehouse Operations</h3>
          <p style="font-size: 1rem; color: rgba(255,255,255,0.9); max-width: 600px; margin: 0 auto 20px;">
            Partner with Scan2Freight for scalable 3PL storage, picking, and packaging.
          </p>
          <a href="{{ route('public.quote') }}" class="btn-quote" style="display: inline-block; padding: 12px 35px; background: #e15f41; color: white; border-radius: 30px; text-decoration: none; font-weight: 700; transition: background 0.2s; box-shadow: 0 4px 10px rgba(225,95,65,0.4);">
            Request 3PL Proposal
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


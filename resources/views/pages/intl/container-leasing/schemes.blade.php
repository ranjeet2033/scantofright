@extends('layouts.app')

<!-- 
  SEO TITLE TAG: Container Leasing Schemes & Master Contracts India | Scan2Freight
  META DESCRIPTION: Short-term, long-term, & master container leasing agreements by Scan2Freight. Details on off-hire rules & wear evaluations. Get a quote!
  SEO KEYWORDS: container leasing contract, master lease agreement shipping, short term container hire Ludhiana, container off-hire inspection, leasing terms
-->

@section('content')
<main class="minimal-service-page">
  <link rel="stylesheet" href="{{ asset('assets/css/intl-services.css') }}?v={{ file_exists(public_path('assets/css/intl-services.css')) ? filemtime(public_path('assets/css/intl-services.css')) : time() }}">

  <!-- JSON-LD Structured Data (Schemas) -->
  <script type="application/ld+json">
  {
    "@@context": "https://schema.org",
    "@@type": "Service",
    "serviceType": "Container Leasing Schemes",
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
    "description": "Short-term spot rentals, long-term contract structures, and master lease arrangements with off-hire inspections."
  }
  </script>

  <div class="container">
    <!-- Breadcrumb Section -->
    <div class="min-breadcrumb">
      <a href="{{ route('home') }}">Home</a> &nbsp;/&nbsp; 
      <a href="{{ route('services') }}">Services</a> &nbsp;/&nbsp; 
      <a href="{{ route('container-leasing') }}">Container Leasing</a> &nbsp;/&nbsp;
      <span style="color:#008080;">Schemes & Contracts</span>
    </div>

    <!-- Hero Banner -->
    <div class="min-hero" style="--hero-bg: url('{{ asset('images/container_leasing_schemes.jpg') }}');">
      <span class="min-tag" style="background:#e15f41;">Leasing Schemes</span>
      <h1><b>Leasing Schemes</b> & Contracts</h1>
      <p>Flexible short-term, long-term, and master lease contract structures to balance shipping asset logistics costs.</p>
    </div>

    <!-- Two Column Layout -->
    <div class="sea-layout">
      
      <!-- Left Column: Sticky Sidebar -->
      <aside class="sea-sidebar">
        <h3>Leasing Guide</h3>
        <ul class="sea-sidebar-menu">
          <li class="sea-sidebar-item">
            <a href="{{ route('container-leasing') }}">
              <i class="fas fa-info-circle"></i> Overview & Guide
            </a>
          </li>
          <li class="sea-sidebar-item active">
            <a href="{{ route('container-leasing.schemes') }}">
              <i class="fas fa-file-contract"></i> Schemes & Contracts
            </a>
          </li>
          <li class="sea-sidebar-item">
            <a href="{{ route('container-leasing.sales') }}">
              <i class="fas fa-shopping-cart"></i> Sales & Purchase
            </a>
          </li>
          <li class="sea-sidebar-item">
            <a href="{{ route('container-leasing.repositioning') }}">
              <i class="fas fa-exchange-alt"></i> One-Way Repositioning
            </a>
          </li>
        </ul>

        <div class="sea-sidebar-cta">
          <h4>Need Leasing Advice?</h4>
          <p>Book contract evaluations to select the optimal container leasing structure. Consult our finance team.</p>
          <a href="{{ route('public.quote') }}" class="btn-sidebar-quote">Get a Quote</a>
        </div>
      </aside>

      <!-- Right Column: Content Area -->
      <div class="sea-content">
        
        <!-- Overview Card -->
        <div class="sea-content-card">
          <h2>Container Leasing Agreement Options</h2>
          <p style="font-size: 0.95rem; line-height: 1.6; color: #475569; margin-bottom: 20px;">
            Every shipper operates on unique trade patterns. For seasonal agricultural exports or continuous industrial manufacturing flows, we provide container leasing options that align with your operational patterns.
          </p>

          <img src="{{ asset('images/container_leasing_schemes.jpg') }}" alt="Scan2Freight 20ft and 40HC Container Leasing Schemes and Contracts" style="width: 100%; height: auto; border-radius: 8px; margin-bottom: 20px; box-shadow: 0 5px 15px rgba(0,0,0,0.1);">

          <p style="font-size: 0.95rem; line-height: 1.6; color: #475569; margin-bottom: 0;">
            Review our lease contract types to optimize your empty container overheads.
          </p>
        </div>

        <!-- Short Term vs Long Term vs Master Leases -->
        <div class="sea-content-card" style="border-left: 5px solid #008080;">
          <h2>Leasing Schemes Breakdown</h2>
          <ul style="padding-left: 20px; font-size: 0.9rem; line-height: 1.7; color: #475569; margin-bottom: 0;">
            <li><strong>Short-Term Leases (Spot Hires):</strong> Spot rentals ranging from 1 to 6 months, ideal for sudden volume spikes or short-term project cargo needs.</li>
            <li><strong>Long-Term Leases:</strong> Fixed-rate leases spanning 3 to 5 years, providing stable equipment availability and fixed operational costs.</li>
            <li><strong>Master Lease Agreements:</strong> High-flexibility contracts allowing shippers to pick up and drop off empty containers at various global depots based on real-time trade lane needs.</li>
          </ul>
        </div>

        <!-- Off-Hire Inspections -->
        <div class="sea-content-card">
          <h2>Container Off-Hire & Return Inspections</h2>
          <p style="font-size: 0.95rem; line-height: 1.6; color: #475569; margin-bottom: 15px;">
            Returning containers at the end of a lease requires clear inspection standards:
          </p>
          <ul style="padding-left: 20px; font-size: 0.9rem; line-height: 1.8; color: #475569; margin-bottom: 0;">
            <li><strong>Fair Wear-and-Tear:</strong> Minor scratches, superficial rust, and normal floor wear are accepted and covered under the lease.</li>
            <li><strong>Off-Hire Damage Assessments:</strong> Structural damage (holes, bent posts, broken door rods) is recorded, and repair costs are billed based on standardized IICL repair rates.</li>
          </ul>
        </div>

        <!-- FAQs -->
        <div class="min-faq-sec mt-5">
          <h3 class="mb-3">Contracts FAQ</h3>
          
          <div class="min-faq-item">
            <div class="min-faq-header d-flex justify-content-between align-items-center">
              <span>What is a Master Lease?</span>
              <i class="fas fa-chevron-down faq-icon"></i>
            </div>
            <div class="min-faq-body mt-2">
              A Master Lease is a flexible container contract where the lessor maintains an inventory at designated depots, allowing the lessee to pick up and return containers as needed, paying only for the days used.
            </div>
          </div>

          <div class="min-faq-item">
            <div class="min-faq-header d-flex justify-content-between align-items-center">
              <span>What happens if a container is lost?</span>
              <i class="fas fa-chevron-down faq-icon"></i>
            </div>
            <div class="min-faq-body mt-2">
              If a container is declared lost or damaged beyond repair, the lessee pays the lessor the depreciated replacement value defined in the lease agreement (Declared Value).
            </div>
          </div>
        </div>

        <!-- CTA Section -->
        <div style="background: linear-gradient(135deg, #004d4d, #008080); color: #ffffff; padding: 35px; border-radius: 12px; text-align: center; margin-top: 30px; box-shadow: 0 10px 20px rgba(0, 128, 128, 0.15);">
          <h3 style="font-family: 'Outfit', sans-serif; font-size: 1.8rem; font-weight: 800; margin-bottom: 10px; color: #ffffff;">Need a Custom Leasing Setup?</h3>
          <p style="font-size: 1rem; color: rgba(255,255,255,0.9); max-width: 600px; margin: 0 auto 20px;">
            Consult our container finance division to structure Master Lease or long-term agreements.
          </p>
          <a href="{{ route('public.quote') }}" class="btn-quote" style="display: inline-block; padding: 12px 35px; background: #e15f41; color: white; border-radius: 30px; text-decoration: none; font-weight: 700; transition: background 0.2s; box-shadow: 0 4px 10px rgba(225,95,65,0.4);">
            Request Contract Proposal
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


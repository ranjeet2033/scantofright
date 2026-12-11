@extends('layouts.app')

<!-- 
  SEO TITLE TAG: Trade Compliance & Customs Consultation India | Scan2Freight
  META DESCRIPTION: Global trade compliance & consulting services by Scan2Freight. Certificates of origin, import licenses, & custom regulations. Get a quote!
  SEO KEYWORDS: trade compliance India, customs consultation Ludhiana, certificate of origin COO, import license DGFT, trade regulations
-->

@section('content')
<main class="minimal-service-page">
  <link rel="stylesheet" href="{{ asset('assets/css/intl-services.css') }}?v={{ file_exists(public_path('assets/css/intl-services.css')) ? filemtime(public_path('assets/css/intl-services.css')) : time() }}">

  <div class="container">
    <div class="min-breadcrumb">
      <a href="{{ route('home') }}">Home</a> &nbsp;/&nbsp; 
      <a href="{{ route('services') }}">Services</a> &nbsp;/&nbsp; 
      <span style="color:#008080;">Trade Compliance</span>
    </div>

    <div class="min-hero" style="--hero-bg: url('{{ asset('images/warehousing.webp') }}');">
      <span class="min-tag">Consulting Services</span>
      <h1><b>Trade Compliance</b> & Consultation</h1>
      <p>Global trade compliance consulting, import-export licensing, and customs regulatory alignment.</p>
    </div>

    <div class="sea-layout">
      
      <aside class="sea-sidebar">
        <h3>Compliance Menu</h3>
        <ul class="sea-sidebar-menu">
          <li class="sea-sidebar-item">
            <a href="{{ route('customs-brokerage') }}">
              <i class="fas fa-file-invoice-dollar"></i> Customs Brokerage
            </a>
          </li>
          <li class="sea-sidebar-item">
            <a href="{{ route('import-services') }}">
              <i class="fas fa-file-import"></i> Import Services
            </a>
          </li>
          <li class="sea-sidebar-item active">
            <a href="{{ route('trade-compliance') }}">
              <i class="fas fa-clipboard-check"></i> Trade Compliance
            </a>
          </li>
          <li class="sea-sidebar-item">
            <a href="{{ route('marine-insurance') }}">
              <i class="fas fa-shield-alt"></i> Marine Insurance
            </a>
          </li>
        </ul>

        <div class="sea-sidebar-cta">
          <h4>Compliance Audit?</h4>
          <p>Optimize your tariffs or apply for export incentive programs. Contact our trade consultants.</p>
          <a href="{{ route('public.quote') }}" class="btn-sidebar-quote">Get a Quote</a>
        </div>
      </aside>

      <div class="sea-content">
        
        <div class="sea-content-card">
          <h2>Trade Policy & Regulatory Audits</h2>
          <p style="font-size: 0.95rem; line-height: 1.6; color: #475569; margin-bottom: 15px;">
            International trade is governed by complex regulations. At Scan2Freight, we help businesses navigate import-export restrictions, tariff classifications, and international trade agreements.
          </p>
          <p style="font-size: 0.95rem; line-height: 1.6; color: #475569; margin-bottom: 0;">
            Our compliance consultants audit transaction paperwork, evaluate tariff-saving free trade agreements (FTAs), and secure government licenses to ensure total regulatory compliance.
          </p>
        </div>

        <div class="sea-content-card">
          <h2>Key Compliance Documentation</h2>
          <ul style="padding-left: 20px; font-size: 0.9rem; line-height: 1.8; color: #475569; margin-bottom: 0;">
            <li><strong>Certificate of Origin (CoO):</strong> Verification of the country where goods were manufactured, crucial for claiming preferential import tariffs.</li>
            <li><strong>Import/Export Licensing (DGFT):</strong> Acquiring IEC codes and special import permissions from the Director General of Foreign Trade (DGFT).</li>
            <li><strong>FTA Tariff Optimization:</strong> Auditing trade routes to utilize bilateral agreements, reducing import duty overheads.</li>
          </ul>
        </div>

        <div class="min-faq-sec mt-5">
          <h3 class="mb-3">Compliance FAQ</h3>
          <div class="min-faq-item">
            <div class="min-faq-header d-flex justify-content-between align-items-center">
              <span>What is a Preferential Certificate of Origin?</span>
              <i class="fas fa-chevron-down faq-icon"></i>
            </div>
            <div class="min-faq-body mt-2">
              A Preferential Certificate of Origin is a document certifying that goods qualify for reduced customs tariffs under a specific bilateral or multilateral Free Trade Agreement (FTA).
            </div>
          </div>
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


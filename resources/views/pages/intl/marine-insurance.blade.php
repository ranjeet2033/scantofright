@extends('layouts.app')

<!-- 
  SEO TITLE TAG: Marine Cargo & Transit Insurance India | Scan2Freight
  META DESCRIPTION: Comprehensive marine cargo & transit insurance by Scan2Freight. Details on Institute Cargo Clauses A/B/C, claims, & rates. Get a quote!
  SEO KEYWORDS: marine cargo insurance India, transit insurance Ludhiana, Institute Cargo Clauses A, road act carrier risk, freight insurance claims
-->

@section('content')
<main class="minimal-service-page">
  <link rel="stylesheet" href="{{ asset('assets/css/intl-services.css') }}?v={{ file_exists(public_path('assets/css/intl-services.css')) ? filemtime(public_path('assets/css/intl-services.css')) : time() }}">

  <div class="container">
    <div class="min-breadcrumb">
      <a href="{{ route('home') }}">Home</a> &nbsp;/&nbsp; 
      <a href="{{ route('services') }}">Services</a> &nbsp;/&nbsp; 
      <span style="color:#008080;">Marine Insurance</span>
    </div>

    <div class="min-hero" style="--hero-bg: url('{{ asset('images/warehousing.webp') }}');">
      <span class="min-tag">Risk Management</span>
      <h1><b>Marine</b> Cargo Insurance</h1>
      <p>Protect your international transit cargo against loss, damage, or theft under premium transit insurance coverage.</p>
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
            <a href="{{ route('trade-compliance') }}">
              <i class="fas fa-clipboard-check"></i> Trade Compliance
            </a>
          </li>
          <li class="sea-sidebar-item active">
            <a href="{{ route('marine-insurance') }}">
              <i class="fas fa-shield-alt"></i> Marine Insurance
            </a>
          </li>
        </ul>

        <div class="sea-sidebar-cta">
          <h4>Insurance Quote?</h4>
          <p>Secure cargo coverage for your next export shipment. Get competitive premium rates.</p>
          <a href="{{ route('public.quote') }}" class="btn-sidebar-quote">Get a Quote</a>
        </div>
      </aside>

      <div class="sea-content">
        
        <div class="sea-content-card">
          <h2>Marine Transit Insurance & Risk Coverages</h2>
          <p style="font-size: 0.95rem; line-height: 1.6; color: #475569; margin-bottom: 15px;">
            Shipping across global trade lanes exposes cargo to various physical and environmental risks. At Scan2Freight, we coordinate comprehensive Marine Cargo Insurance policies to safeguard your shipments from origin to destination.
          </p>
          <p style="font-size: 0.95rem; line-height: 1.6; color: #475569; margin-bottom: 0;">
            Our risk management team helps you select the correct cargo coverage, manages claim documentation, and guides you through carrier liability limits under standard transit acts.
          </p>
        </div>

        <div class="sea-content-card">
          <h2>Institute Cargo Clauses (I.C.C.)</h2>
          <ul style="padding-left: 20px; font-size: 0.9rem; line-height: 1.8; color: #475569; margin-bottom: 0;">
            <li><strong>Institute Cargo Clauses (A):</strong> The most comprehensive "All Risks" cover. Protects against all physical loss or damage, excluding wear and tear, packaging faults, or willful misconduct.</li>
            <li><strong>Institute Cargo Clauses (B):</strong> A more restricted coverage, protecting against specific risks like cargo washing overboard, earthquake, or vessel stranding.</li>
            <li><strong>Institute Cargo Clauses (C):</strong> Basic coverage, restricted to accidents like vessel collision, sinking, fire, or derailment.</li>
          </ul>
        </div>

        <div class="min-faq-sec mt-5">
          <h3 class="mb-3">Insurance FAQ</h3>
          <div class="min-faq-item">
            <div class="min-faq-header d-flex justify-content-between align-items-center">
              <span>What is General Average in marine shipping?</span>
              <i class="fas fa-chevron-down faq-icon"></i>
            </div>
            <div class="min-faq-body mt-2">
              General Average is a maritime law principle stating that all cargo stakeholders share any sacrifice made to save the ship and crew during an emergency, requiring cargo owners to contribute to losses even if their own cargo was not damaged.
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


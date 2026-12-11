@extends('layouts.app')

@section('content')
<main class="minimal-service-page">
  <link rel="stylesheet" href="{{ asset('assets/css/intl-services.css') }}?v={{ file_exists(public_path('assets/css/intl-services.css')) ? filemtime(public_path('assets/css/intl-services.css')) : time() }}">

  <div class="container">
    <div class="min-breadcrumb">
      <a href="{{ route('home') }}">Home</a> &nbsp;/&nbsp; 
      <a href="{{ route('services') }}">Services</a> &nbsp;/&nbsp; 
      <span style="color:#008080;">LTL Freight</span>
    </div>

    <div class="min-hero" style="--hero-bg: url('{{ asset('images/svc_ltl.webp') }}');">
      <span class="min-tag">Road Transport</span>
      <h1><b>LTL</b> Freight Network</h1>
      <p>Flexible Less-Than-Truckload shipping for mid-sized cargo that balances speed and cost-efficiency.</p>
    </div>

    <div class="min-layout">
      <!-- Left Content -->
      <div class="min-left">
        <div class="min-overview">
          Less-Than-Truckload (LTL) freight is the ideal solution for shipments that are too large for standard parcel networks but do not require an entire dedicated trailer. We combine your cargo with other shipments heading in the same direction, allowing you to only pay for the space you use. This hub-and-spoke model dramatically reduces shipping costs while maintaining reliable transit schedules across our extensive domestic and international road network.
        </div>
        
        <div class="min-features">
          <div class="min-feature">
            <i class="fas fa-truck min-icon"></i>
            <h3>Cost Efficiency</h3>
            <p>Pay only for the pallet space or linear footage your freight occupies on the trailer.</p>
          </div>
          <div class="min-feature">
            <i class="fas fa-pallet min-icon"></i>
            <h3>Palletized Cargo</h3>
            <p>Designed specifically for secured, shrink-wrapped pallets and crated materials.</p>
          </div>
          <div class="min-feature">
            <i class="fas fa-map-marked-alt min-icon"></i>
            <h3>Hub & Spoke Network</h3>
            <p>Systematic routing through regional terminals to optimize consolidation and delivery speeds.</p>
          </div>
          <div class="min-feature">
            <i class="fas fa-truck-loading min-icon"></i>
            <h3>Liftgate Services</h3>
            <p>Optional specialized equipment for loading and unloading at locations without a standard loading dock.</p>
          </div>
        </div>

        

        <div class="min-faq-sec mt-5">
          <h3 class="mb-3">Frequently Asked Questions</h3>
          <div class="min-faq-item border-bottom py-3">
            <div class="min-faq-header d-flex justify-content-between align-items-center">
              <span>What is a freight class?</span>
              <i class="fas fa-chevron-down faq-icon"></i>
            </div>
            <div class="min-faq-body mt-2" style="display:none;">
              Freight class is a standardized classification system based on density, stowability, handling, and liability that determines your shipping rate.
            </div>
          </div>
          <div class="min-faq-item border-bottom py-3">
            <div class="min-faq-header d-flex justify-content-between align-items-center">
              <span>How should I package my LTL shipment?</span>
              <i class="fas fa-chevron-down faq-icon"></i>
            </div>
            <div class="min-faq-body mt-2" style="display:none;">
              Goods should be securely stacked on standard pallets, shrink-wrapped, and banded if necessary to prevent shifting during transit.
            </div>
          </div>
        </div>
      </div>
    </div>
  </div>
</main>

<style>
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


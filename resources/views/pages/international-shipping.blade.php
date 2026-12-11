@extends('layouts.app')

@section('content')
<main class="minimal-service-page">
  <link rel="stylesheet" href="{{ asset('assets/css/intl-services.css') }}?v={{ file_exists(public_path('assets/css/intl-services.css')) ? filemtime(public_path('assets/css/intl-services.css')) : time() }}">

  <div class="container">
    <div class="min-breadcrumb">
      <a href="{{ route('home') }}">Home</a> &nbsp;/&nbsp; 
      <a href="{{ route('services') }}">Services</a> &nbsp;/&nbsp; 
      <span style="color:#008080;">International Shipping</span>
    </div>

    <div class="min-hero" style="--hero-bg: url('{{ asset('images/hero.webp') }}');">
      <span class="min-tag">Global Reach</span>
      <h1><b>International</b> Shipping</h1>
      <p>Comprehensive global freight solutions spanning across air, sea, and land to connect your business to the world.</p>
    </div>

    <div class="min-layout">
      <div class="min-left">
        <div class="min-overview">
          Our International Shipping services provide end-to-end logistics solutions tailored to meet the demands of global trade. Whether you are shipping full container loads across oceans or urgent parcels via air freight, our extensive network ensures your cargo reaches its destination safely, efficiently, and on time. We handle everything from customs clearance and documentation to final-mile delivery.
        </div>
        
        <div class="min-features">
          <div class="min-feature">
            <i class="fas fa-ship min-icon"></i>
            <h3>Sea Freight</h3>
            <p>Cost-effective FCL and LCL shipping for large-volume cargo across all major global trade lanes.</p>
          </div>
          <div class="min-feature">
            <i class="fas fa-plane-departure min-icon"></i>
            <h3>Air Freight</h3>
            <p>Expedited delivery for time-critical and high-value shipments with dedicated priority handling.</p>
          </div>
          <div class="min-feature">
            <i class="fas fa-truck min-icon"></i>
            <h3>Cross-Border Road</h3>
            <p>Seamless international road transport for neighboring countries and regional distribution networks.</p>
          </div>
          <div class="min-feature">
            <i class="fas fa-file-signature min-icon"></i>
            <h3>Customs Brokerage</h3>
            <p>Expert handling of all customs documentation, duties, and regulatory compliance at borders.</p>
          </div>
        </div>

        

        <div class="min-faq-sec mt-5">
          <h3 class="mb-3">Frequently Asked Questions</h3>
          <div class="min-faq-item border-bottom py-3">
            <div class="min-faq-header d-flex justify-content-between align-items-center">
              <span>What is the difference between FCL and LCL?</span>
              <i class="fas fa-chevron-down faq-icon"></i>
            </div>
            <div class="min-faq-body mt-2" style="display:none;">
              FCL (Full Container Load) means you rent the entire container for your goods. LCL (Less than Container Load) means your goods share container space with other shippers, which is cost-effective for smaller shipments.
            </div>
          </div>
          <div class="min-faq-item border-bottom py-3">
            <div class="min-faq-header d-flex justify-content-between align-items-center">
              <span>Do you handle customs duties and taxes?</span>
              <i class="fas fa-chevron-down faq-icon"></i>
            </div>
            <div class="min-faq-body mt-2" style="display:none;">
              Yes, our customs brokerage team handles the calculation, documentation, and payment of duties and taxes on your behalf to ensure compliance and avoid delays.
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


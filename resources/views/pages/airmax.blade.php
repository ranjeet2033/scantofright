@extends('layouts.app')

@section('content')
<main class="minimal-service-page">
  <link rel="stylesheet" href="{{ asset('assets/css/intl-services.css') }}?v={{ file_exists(public_path('assets/css/intl-services.css')) ? filemtime(public_path('assets/css/intl-services.css')) : time() }}">

  <div class="container">
    <div class="min-breadcrumb">
      <a href="{{ route('home') }}">Home</a> &nbsp;/&nbsp; 
      <a href="{{ route('services') }}">Services</a> &nbsp;/&nbsp; 
      <span style="color:#008080;">AirMax Cargo</span>
    </div>

    <div class="min-hero" style="--hero-bg: url('{{ asset('images/svc_airmax.webp') }}');">
      <span class="min-tag">Priority Air Freight</span>
      <h1><b>AirMax</b> Cargo Express</h1>
      <p>Expedited global air freight solutions for urgent and high-value cargo with dedicated delivery management.</p>
    </div>

    <div class="min-layout">
      <!-- Left Content -->
      <div class="min-left">
        <div class="min-overview">
          AirMax provides expedited logistics for time-sensitive materials, urgent machinery parts, and high-value commercial goods. Utilizing our direct partnerships with top-tier global airlines, we ensure that your cargo is placed on the next available flight out (NFO). Our dedicated air freight division handles all export declarations, security screening, and priority runway clearances so that your supply chain experiences zero delays. 
        </div>
        
        <div class="min-features">
          <div class="min-feature">
            <i class="fas fa-plane-departure min-icon"></i>
            <h3>Next Flight Out (NFO)</h3>
            <p>Immediate routing on the first available commercial or cargo flight for extreme time-critical shipments.</p>
          </div>
          <div class="min-feature">
            <i class="fas fa-boxes min-icon"></i>
            <h3>Consolidated Air Freight</h3>
            <p>Cost-effective shared cargo space for standard priority shipments running on fixed weekly schedules.</p>
          </div>
          <div class="min-feature">
            <i class="fas fa-shield-alt min-icon"></i>
            <h3>High-Value Security</h3>
            <p>Dedicated secure handling, sealed cages, and continuous tarmac supervision for sensitive goods.</p>
          </div>
          <div class="min-feature">
            <i class="fas fa-file-invoice min-icon"></i>
            <h3>Express Customs Clearing</h3>
            <p>Pre-cleared documentation before the plane even lands to ensure immediate release upon arrival.</p>
          </div>
        </div>

        

        <div class="min-faq-sec mt-5">
          <h3 class="mb-3">Frequently Asked Questions</h3>
          <div class="min-faq-item border-bottom py-3">
            <div class="min-faq-header d-flex justify-content-between align-items-center">
              <span>What is the maximum weight for air freight?</span>
              <i class="fas fa-chevron-down faq-icon"></i>
            </div>
            <div class="min-faq-body mt-2" style="display:none;">
              Standard commercial aircraft can handle pieces up to 150kg, while dedicated freighter aircraft can handle single pieces weighing several tons.
            </div>
          </div>
          <div class="min-faq-item border-bottom py-3">
            <div class="min-faq-header d-flex justify-content-between align-items-center">
              <span>How fast is Next Flight Out (NFO)?</span>
              <i class="fas fa-chevron-down faq-icon"></i>
            </div>
            <div class="min-faq-body mt-2" style="display:none;">
              NFO guarantees that your shipment is loaded onto the first available aircraft heading to the destination city, delivering globally as per the priority flight schedule from the airport of departure or if the cargo was in transit, we shall immediately move the same.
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


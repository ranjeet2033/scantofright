@extends('layouts.app')

@section('content')
<main class="minimal-service-page">
  <link rel="stylesheet" href="{{ asset('assets/css/intl-services.css') }}?v={{ file_exists(public_path('assets/css/intl-services.css')) ? filemtime(public_path('assets/css/intl-services.css')) : time() }}">

  <div class="container">
    <div class="min-breadcrumb">
      <a href="{{ route('home') }}">Home</a> &nbsp;/&nbsp; 
      <a href="{{ route('services') }}">Services</a> &nbsp;/&nbsp; 
      <span style="color:#008080;">Express Parcel</span>
    </div>

    <div class="min-hero" style="--hero-bg: url('{{ asset('images/scan2freight_courier.jpg') }}');">
      <span class="min-tag">Express Delivery</span>
      <h1><b>Express</b> Parcel</h1>
      <p>Fast, reliable, and cost-effective door-to-door parcel delivery services for businesses and individuals.</p>
    </div>

    <div class="min-layout">
      <!-- Left Content -->
      <div class="min-left">
        <div class="min-overview">
          Our Express Parcel service is designed for rapid, secure, and reliable door-to-door delivery of small packages and documents. Whether you are shipping B2B commercial samples or urgent personal documents, we ensure your parcel reaches its destination safely and on time. We leverage an extensive local and global network to provide seamless transit, complete with detailed tracking at every scanning point.
        </div>

        <img src="{{ asset('images/scan2freight_courier.jpg') }}" alt="Scan2Freight Express Courier & Parcel Delivery" style="width: 100%; height: auto; border-radius: 8px; margin-bottom: 25px; box-shadow: 0 5px 15px rgba(0,0,0,0.1);">
        
        <div class="min-features">
          <div class="min-feature">
            <i class="fas fa-truck-fast min-icon"></i>
            <h3>Door-to-Door Delivery</h3>
            <p>We pick up the parcel directly from your location and deliver it straight to the receiver's hands.</p>
          </div>
          <div class="min-feature">
            <i class="fas fa-map-location-dot min-icon"></i>
            <h3>Global Network</h3>
            <p>Access to major international delivery hubs ensuring reliable, seamless dispatch across borders.</p>
          </div>
          <div class="min-feature">
            <i class="fas fa-box-open min-icon"></i>
            <h3>Secure Handling</h3>
            <p>Strict packaging and handling guidelines to ensure your parcel remains undamaged.</p>
          </div>
          <div class="min-feature">
            <i class="fas fa-mobile-screen-button min-icon"></i>
            <h3>Digital Tracking</h3>
            <p>End-to-end visibility with automated SMS and email notifications upon delivery.</p>
          </div>
        </div>

        

        <div class="min-faq-sec mt-5">
          <h3 class="mb-3">Frequently Asked Questions</h3>
          <div class="min-faq-item border-bottom py-3">
            <div class="min-faq-header d-flex justify-content-between align-items-center">
              <span>What are the size restrictions for a parcel?</span>
              <i class="fas fa-chevron-down faq-icon"></i>
            </div>
            <div class="min-faq-body mt-2" style="display:none;">
              Standard express parcels should not exceed 30kg in weight or 120cm in maximum length. Larger items require freight services.
            </div>
          </div>
          <div class="min-faq-item border-bottom py-3">
            <div class="min-faq-header d-flex justify-content-between align-items-center">
              <span>Can I ship electronics or batteries?</span>
              <i class="fas fa-chevron-down faq-icon"></i>
            </div>
            <div class="min-faq-body mt-2" style="display:none;">
              Yes, but they must be declared and packed according to strict safety regulations (e.g., lithium battery protocols).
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


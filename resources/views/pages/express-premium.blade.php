@extends('layouts.app')

@section('content')
<main class="minimal-service-page">
  <link rel="stylesheet" href="{{ asset('assets/css/intl-services.css') }}?v={{ file_exists(public_path('assets/css/intl-services.css')) ? filemtime(public_path('assets/css/intl-services.css')) : time() }}">

  <div class="container">
    <div class="min-breadcrumb">
      <a href="{{ route('home') }}">Home</a> &nbsp;/&nbsp; 
      <a href="{{ route('services') }}">Services</a> &nbsp;/&nbsp; 
      <span style="color:#008080;">Express Premium</span>
    </div>

    <div class="min-hero" style="--hero-bg: url('{{ asset('images/svc_express_premium.webp') }}');">
      <span class="min-tag">White-Glove Service</span>
      <h1><b>Express</b> Premium</h1>
      <p>Exclusive, dedicated handling for luxury goods, fragile items, and critical confidential documents.</p>
    </div>

    <div class="min-layout">
      <!-- Left Content -->
      <div class="min-left">
        <div class="min-overview">
          Express Premium is our elite tier of service designed for items that require extraordinary care, confidentiality, and speed. From high-fashion luxury goods and sensitive legal contracts to fragile medical equipment, we provide a white-glove experience. Your shipment is handled by dedicated couriers, bypasses standard sorting facilities, and includes enhanced insurance coverage.
        </div>
        
        <div class="min-features">
          <div class="min-feature">
            <i class="fas fa-hand-holding-heart min-icon"></i>
            <h3>White-Glove Handling</h3>
            <p>Personalized attention from pickup to delivery, bypassing automated belts to prevent any risk of damage.</p>
          </div>
          <div class="min-feature">
            <i class="fas fa-user-shield min-icon"></i>
            <h3>Dedicated Couriers</h3>
            <p>Direct chain of custody handled by specialized, background-checked personnel for maximum security.</p>
          </div>
          <div class="min-feature">
            <i class="fas fa-file-signature min-icon"></i>
            <h3>Confidential Transit</h3>
            <p>Discreet packaging and strict confidentiality protocols for sensitive legal or corporate documents.</p>
          </div>
          <div class="min-feature">
            <i class="fas fa-gem min-icon"></i>
            <h3>Luxury Goods Expertise</h3>
            <p>Tailored transport solutions specifically for jewelry, high-fashion, art, and high-value electronics.</p>
          </div>
        </div>

        

        <div class="min-faq-sec mt-5">
          <h3 class="mb-3">Frequently Asked Questions</h3>
          <div class="min-faq-item border-bottom py-3">
            <div class="min-faq-header d-flex justify-content-between align-items-center">
              <span>Is extra insurance included?</span>
              <i class="fas fa-chevron-down faq-icon"></i>
            </div>
            <div class="min-faq-body mt-2" style="display:none;">
              Yes, Express Premium includes enhanced baseline liability, and comprehensive full-value coverage options are available instantly.
            </div>
          </div>
          <div class="min-faq-item border-bottom py-3">
            <div class="min-faq-header d-flex justify-content-between align-items-center">
              <span>Can you handle climate-controlled items?</span>
              <i class="fas fa-chevron-down faq-icon"></i>
            </div>
            <div class="min-faq-body mt-2" style="display:none;">
              Absolutely. We can provide active or passive temperature control for pharmaceuticals, fine art, or perishables within the Premium tier.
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


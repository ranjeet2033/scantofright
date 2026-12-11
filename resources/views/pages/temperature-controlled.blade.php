@extends('layouts.app')

@section('content')
<main class="minimal-service-page">
  <link rel="stylesheet" href="{{ asset('assets/css/intl-services.css') }}?v={{ file_exists(public_path('assets/css/intl-services.css')) ? filemtime(public_path('assets/css/intl-services.css')) : time() }}">

  <div class="container">
    <div class="min-breadcrumb">
      <a href="{{ route('home') }}">Home</a> &nbsp;/&nbsp; 
      <a href="{{ route('services') }}">Services</a> &nbsp;/&nbsp; 
      <span style="color:#008080;">Temperature Controlled Cargo</span>
    </div>

    <div class="min-hero" style="--hero-bg: url('{{ asset('images/warehousing.webp') }}');">
      <span class="min-tag">Cold Chain Solutions</span>
      <h1><b>Temperature Controlled</b> Cargo</h1>
      <p>Reliable cold-chain storage and secure transit for pharmaceutical, medical, and food supplies.</p>
    </div>

    <div class="min-layout">
      <!-- Left Content -->
      <div class="min-left">
        <div class="min-overview" >
          Our Temperature Controlled Cargo services provide GDP-compliant cold chain logistics and temperature-sensitive storage solutions. We coordinate advanced reefer containers, temperature logging devices, and express transit lanes to preserve the integrity of your biological products, vaccines, fresh foods, and chemical compounds. From origin collection to destination delivery, we ensure the cold chain remains unbroken and fully documented.
        </div>
        
        <div class="min-features">
          <div class="min-feature">
            <i class="fas fa-snowflake min-icon"></i>
            <h3>Active Reefer Containers</h3>
            <p>Advanced refrigeration units with real-time temperature logs and power supply backups.</p>
          </div>
          <div class="min-feature">
            <i class="fas fa-file-medical min-icon"></i>
            <h3>GDP Compliance Audits</h3>
            <p>Fully compliant with Good Distribution Practices (GDP) for healthcare and pharmaceutical transport.</p>
          </div>
          <div class="min-feature">
            <i class="fas fa-thermometer-half min-icon"></i>
            <h3>Continuous Data Logging</h3>
            <p>GPS tracking tags detailing temperature, humidity, and location updates at every transit hub.</p>
          </div>
          <div class="min-feature">
            <i class="fas fa-temperature-low min-icon"></i>
            <h3>Multi-Temperature Zones</h3>
            <p>Staging and cargo transport environments spanning Deep Frozen (-20°C) to Controlled Ambient (+15°C to +25°C).</p>
          </div>
          <div class="min-feature">
            <i class="fas fa-ambulance min-icon"></i>
            <h3>Clinical Logistics</h3>
            <p>Priority lane handling for vaccine distributions and temperature-critical clinical trial goods.</p>
          </div>
        </div>

        

        <div class="min-faq-sec mt-5">
          <h3 class="mb-3" >Frequently Asked Questions</h3>
          <div class="min-faq-item border-bottom py-3">
            <div class="min-faq-header d-flex justify-content-between align-items-center" >
              <span>What temperature ranges do you support?</span>
              <i class="fas fa-chevron-down faq-icon" ></i>
            </div>
            <div class="min-faq-body mt-2" style="display:none;">
              We support ranges from Deep Frozen (-20°C), Controlled Cold (+2°C to +8°C), to Controlled Ambient (+15°C to +25°C).
            </div>
          </div>
          <div class="min-faq-item border-bottom py-3">
            <div class="min-faq-header d-flex justify-content-between align-items-center" >
              <span>How do we verify that the cold chain remained unbroken during transit?</span>
              <i class="fas fa-chevron-down faq-icon" ></i>
            </div>
            <div class="min-faq-body mt-2" style="display:none;">
              We attach certified digital data loggers to every shipment. Upon delivery, a full PDF report showing temperature logs is generated for audit.
            </div>
          </div>
          <div class="min-faq-item border-bottom py-3">
            <div class="min-faq-header d-flex justify-content-between align-items-center" >
              <span>Do you handle temperature-controlled air freight?</span>
              <i class="fas fa-chevron-down faq-icon" ></i>
            </div>
            <div class="min-faq-body mt-2" style="display:none;">
              Yes, we coordinate with leading air carriers to book active temperature-controlled ULD container bays for global transit.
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






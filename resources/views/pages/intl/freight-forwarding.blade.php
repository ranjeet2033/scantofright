@extends('layouts.app')

@section('content')
<main class="minimal-service-page">
  <link rel="stylesheet" href="{{ asset('assets/css/intl-services.css') }}?v={{ file_exists(public_path('assets/css/intl-services.css')) ? filemtime(public_path('assets/css/intl-services.css')) : time() }}">

  <div class="container">
    <div class="min-breadcrumb">
      <a href="{{ route('home') }}">Home</a> &nbsp;/&nbsp; 
      <a href="{{ route('international-shipping') }}">Services</a> &nbsp;/&nbsp; 
      <span style="color:#008080;">Forwarding</span>
    </div>

    <div class="min-hero" style="--hero-bg: url('{{ asset('images/sea_freight.webp') }}');">
      <span class="min-tag">Cargo Desk</span>
      <h1><b>Freight</b> Forwarding</h1>
      <p>Complete cargo coordination, vessel space bookings, customs filings, and route management.</p>
    </div>

    <div class="min-layout">
      <!-- Left Content -->
      <div class="min-left">
        <div class="min-overview">
          Our global freight forwarding services bridge the gap between merchants and international carriers. We secure cargo space on vessels, compile paperwork, and oversee cargo staging at ports with zero friction.
        </div>
        
        <div class="min-features">
          <div class="min-feature">
            <i class="fas fa-ship min-icon"></i>
            <h3>Vessel Booking & Staging</h3>
            <p>Manage carrier contracts and allocate container slots on ocean vessels and scheduled cargo flights.</p>
          </div>
          <div class="min-feature">
            <i class="fas fa-file-invoice min-icon"></i>
            <h3>Customs Paperwork</h3>
            <p>We handle HS Code classifications, commercial invoices, export declaration forms, and port clearance compliance.</p>
          </div>
          <div class="min-feature">
            <i class="fas fa-satellite min-icon"></i>
            <h3>Active Track-and-Trace</h3>
            <p>Monitor container movements from loading point to final receiver hand-off with proactive port updates.</p>
          </div>
        </div>
      </div>

      <!-- Right Form -->
      <div class="min-right">
        <div class="min-form-container">
          <h4>Inquiry</h4>
          <p>Request specifics for Forwarding</p>
          <form id="minForm" onsubmit="handleMinSubmit(event)">
            <div class="min-input-group">
              <input type="text" id="mf-name" required placeholder=" ">
              <label>Name / Company</label>
            </div>
            <div class="min-input-group">
              <input type="email" id="mf-email" required placeholder=" ">
              <label>Email Address</label>
            </div>
            <div class="min-input-group">
              <input type="text" id="mf-route" required placeholder=" ">
              <label>Origin & Destination</label>
            </div>
            <div class="min-input-group">
              <textarea id="mf-details" required placeholder=" "></textarea>
              <label>Cargo Requirements</label>
            </div>
            <button type="submit" class="min-btn">Request Details</button>
          </form>
          <div class="min-msg" id="minMsg">Your inquiry has been received.</div>
        </div>
      </div>
    </div>
  </div>
</main>

<script>
  function handleMinSubmit(e) {
    e.preventDefault();
    const msg = document.getElementById('minMsg');
    msg.style.display = 'block';
    document.getElementById('minForm').reset();
    setTimeout(() => { msg.style.display = 'none'; }, 5000);
  }
</script>
@endsection
@extends('layouts.app')

@section('content')
<main class="minimal-service-page">
  <style>
    @import url('https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600&family=Outfit:wght@300;400;500;700&display=swap');
    
    .minimal-service-page {
      background-color: #ffffff;
      font-family: 'Inter', sans-serif;
      color: #0f172a;
      padding-bottom: 60px;
    }
    
    /* Elegant Breadcrumb */
    .min-breadcrumb {
      padding: 20px 0 10px;
      font-size: 0.75rem;
      text-transform: uppercase;
      letter-spacing: 1.5px;
      color: #94a3b8;
      font-weight: 600;
    }
    .min-breadcrumb a {
      color: #94a3b8;
      text-decoration: none;
      transition: color 0.3s ease;
    }
    .min-breadcrumb a:hover { color: #0d9488; }
    
    /* Minimal Hero */
    .min-hero {
      padding: 10px 0 40px;
    }
    .min-tag {
      font-family: 'Outfit', sans-serif;
      font-size: 0.85rem;
      font-weight: 700;
      color: #0d9488;
      text-transform: uppercase;
      letter-spacing: 2px;
      margin-bottom: 15px;
      display: inline-block;
      border-bottom: 2px solid #0d9488;
      padding-bottom: 4px;
    }
    .min-hero h1 {
      font-family: 'Outfit', sans-serif;
      font-size: 3.5rem;
      font-weight: 300;
      line-height: 1.1;
      letter-spacing: -1.5px;
      margin-bottom: 15px;
      color: #0f172a;
      max-width: 900px;
    }
    .min-hero h1 b {
      font-weight: 700;
    }
    .min-hero p {
      font-size: 1.25rem;
      color: #64748b;
      line-height: 1.8;
      max-width: 650px;
      font-weight: 300;
    }

    /* Split Layout */
    .min-layout {
      display: grid;
      grid-template-columns: 1fr 420px;
      gap: 40px;
      align-items: start;
    }
    
    @media (max-width: 1199px) {
      .min-layout { gap: 30px; }
      .min-hero h1 { font-size: 3rem; }
    }
    @media (max-width: 991px) {
      .min-layout { grid-template-columns: 1fr; gap: 40px; }
      .min-hero h1 { font-size: 2.5rem; letter-spacing: -1px; }
      .min-hero { padding: 10px 0 30px; }
    }
    @media (max-width: 767px) {
      .min-hero h1 { font-size: 2.2rem; }
      .min-hero p { font-size: 1.1rem; }
      .min-layout { gap: 30px; }
      .min-features { grid-template-columns: 1fr; gap: 25px; }
      .min-overview { margin-bottom: 30px; font-size: 1rem; }
      .min-form-container { padding: 25px 20px; }
      .min-form-container h4 { font-size: 1.3rem; }
      .minimal-service-page { padding-bottom: 40px; }
      .min-breadcrumb { font-size: 0.65rem; padding: 15px 0; }
    }

    /* Left Side: Features */
    .min-overview {
      font-size: 1.05rem;
      line-height: 1.7;
      color: #475569;
      margin-bottom: 40px;
      font-weight: 300;
    }
    
    .min-features {
      display: grid;
      grid-template-columns: repeat(auto-fit, minmax(280px, 1fr));
      gap: 30px 20px;
    }
    .min-feature {
      display: flex;
      flex-direction: column;
    }
    .min-icon {
      font-size: 1.6rem;
      color: #0f172a;
      margin-bottom: 15px;
      opacity: 0.9;
    }
    .min-feature h3 {
      font-family: 'Outfit', sans-serif;
      font-size: 1.1rem;
      font-weight: 700;
      margin-bottom: 8px;
      color: #0f172a;
    }
    .min-feature p {
      font-size: 0.9rem;
      color: #64748b;
      line-height: 1.6;
      margin: 0;
      font-weight: 300;
    }

    /* Right Side: Ultra Minimal Form */
    .min-form-container {
      background: #f8fafc;
      padding: 35px 30px;
      border-radius: 4px;
    }
    .min-form-container h4 {
      font-family: 'Outfit', sans-serif;
      font-size: 1.5rem;
      font-weight: 700;
      margin-bottom: 8px;
      color: #0f172a;
      letter-spacing: -0.5px;
    }
    .min-form-container > p {
      font-size: 0.9rem;
      color: #64748b;
      margin-bottom: 30px;
      font-weight: 300;
    }
    .min-input-group {
      margin-bottom: 25px;
      position: relative;
    }
    .min-input-group input, .min-input-group textarea {
      width: 100%;
      background: transparent;
      border: none;
      border-bottom: 1px solid #cbd5e1;
      padding: 10px 0;
      font-family: 'Inter', sans-serif;
      font-size: 1rem;
      color: #0f172a;
      outline: none;
      transition: border-color 0.3s ease;
    }
    .min-input-group textarea {
      resize: none;
      height: 35px;
      overflow-y: hidden;
    }
    .min-input-group input:focus, .min-input-group textarea:focus {
      border-bottom-color: #0f172a;
    }
    .min-input-group label {
      position: absolute;
      top: 10px;
      left: 0;
      font-size: 0.95rem;
      color: #94a3b8;
      pointer-events: none;
      transition: all 0.3s ease;
      font-weight: 400;
    }
    .min-input-group input:focus ~ label,
    .min-input-group input:not(:placeholder-shown) ~ label,
    .min-input-group textarea:focus ~ label,
    .min-input-group textarea:not(:placeholder-shown) ~ label {
      top: -16px;
      font-size: 0.75rem;
      font-weight: 600;
      color: #0f172a;
      text-transform: uppercase;
      letter-spacing: 1px;
    }
    .min-btn {
      background: #0f172a;
      color: #ffffff;
      font-family: 'Outfit', sans-serif;
      font-weight: 700;
      letter-spacing: 1.5px;
      text-transform: uppercase;
      border: none;
      padding: 18px 30px;
      font-size: 0.85rem;
      cursor: pointer;
      width: 100%;
      transition: all 0.3s ease;
      margin-top: 10px;
    }
    .min-btn:hover {
      background: #0d9488;
      transform: translateY(-2px);
      box-shadow: 0 10px 20px rgba(13, 148, 136, 0.2);
    }
    .min-msg {
      display: none;
      margin-top: 20px;
      font-size: 0.9rem;
      color: #0d9488;
      font-weight: 500;
      padding: 15px;
      background: rgba(13, 148, 136, 0.1);
      text-align: center;
    }
  </style>

  <div class="container">
    <div class="min-breadcrumb">
      <a href="{{ route('home') }}">Home</a> &nbsp;/&nbsp; 
      <a href="{{ route('international-shipping') }}">Services</a> &nbsp;/&nbsp; 
      <span style="color:#0f172a;">Sea Freight</span>
    </div>

    <div class="min-hero">
      <span class="min-tag">Ocean Freight</span>
      <h1><b>Sea</b> Freight</h1>
      <p>Highly economical global shipping for Full Container Loads (FCL) and consolidated shipments (LCL).</p>
    </div>

    <div class="min-layout">
      <!-- Left Content -->
      <div class="min-left">
        <div class="min-overview">
          Our sea freight services provide cost-effective options for transporting commercial inventory, raw materials, and heavy cargo worldwide. We coordinate port staging, customs clearances, and delivery terms to ensure your supply chain remains uninterrupted.
        </div>
        
        <div class="min-features">
          <div class="min-feature">
            <i class="fas fa-box min-icon"></i>
            <h3>FCL Services</h3>
            <p>Full Container Load (FCL) means one shipper uses an entire container exclusively. The cargo is packed, sealed at the origin, and only opened at the final destination.</p>
          </div>
          <div class="min-feature">
            <i class="fas fa-ship min-icon"></i>
            <h3>Global Port Terminals</h3>
            <p>Direct connections to major global ocean ports with pre-scheduled vessel departure routes and contract container staging.</p>
          </div>
          <div class="min-feature">
            <i class="fas fa-clipboard-check min-icon"></i>
            <h3>Port Customs Clearing</h3>
            <p>Experienced maritime customs brokers compile packing lists, export declarations, and terminal tariff calculations.</p>
          </div>
        </div>
      </div>

      <!-- Right Form -->
      <div class="min-right">
        <div class="min-form-container">
          <h4>Inquiry</h4>
          <p>Request specifics for Sea Freight</p>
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
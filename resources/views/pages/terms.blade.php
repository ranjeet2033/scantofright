@extends('layouts.app')

<!-- 
  SEO TITLE TAG: Terms of Service & Carriage Conditions | Scan2Freight
  META DESCRIPTION: Review the Scan2Freight terms of service, commercial carriage SLAs, liability caps, and customs processing terms.
  SEO KEYWORDS: logistics terms of service, carriage liability limits, shipping SLA conditions
-->

@section('content')
<main class="minimal-service-page">
  <link rel="stylesheet" href="{{ asset('assets/css/intl-services.css') }}?v={{ file_exists(public_path('assets/css/intl-services.css')) ? filemtime(public_path('assets/css/intl-services.css')) : time() }}">

  <div class="container">
    <div class="min-breadcrumb">
      <a href="{{ route('home') }}">Home</a> &nbsp;/&nbsp; 
      <span style="color:#008080;">Terms of Service</span>
    </div>

    <div class="min-hero" style="--hero-bg: url('{{ asset('images/hero.webp') }}');">
      <span class="min-tag">Carriage Conditions</span>
      <h1>Terms of <b>Service</b></h1>
      <p>Standard terms and conditions governing international forwarding, customs bonds, and land transit.</p>
    </div>

    <div class="sea-layout" style="display: block; max-width: 900px; margin: 30px auto 0;">
      
      <div class="sea-content-card">
        <h2>1. Scope of Service</h2>
        <p style="font-size: 0.95rem; line-height: 1.6; color: #475569; margin-bottom: 15px;">
          These terms govern all shipping bookings, customs clearance coordination, block train container bookings, and 3PL storage services arranged through Scan2Freight. All shipments are subject to carrier space availability and regional border gate approvals.
        </p>
      </div>

      <div class="sea-content-card">
        <h2>2. Shipping Liabilities & Caps</h2>
        <p style="font-size: 0.95rem; line-height: 1.6; color: #475569; margin-bottom: 15px;">
          Our liability is governed by international maritime rules (Hague-Visby Rules) and standard aviation covenants (Montreal Convention). We recommend purchasing comprehensive marine cargo insurance to safeguard high-value enterprise shipments.
        </p>
      </div>

      <div class="sea-content-card">
        <h2>3. Customs & Border Processing</h2>
        <p style="font-size: 0.95rem; line-height: 1.6; color: #475569; margin-bottom: 15px;">
          Shippers must declare accurate weights, item classifications, and commercial invoice values. Incorrect declarations leading to border seizure, delays, or customs penalties are the sole liability of the shipper.
        </p>
      </div>

      <div class="sea-content-card">
        <h2>4. Billing & Remittances</h2>
        <p style="font-size: 0.95rem; line-height: 1.6; color: #475569; margin-bottom: 0;">
          All freight rates, customs bonds, and warehousing charges are billed under contract schedules. Standard COD collections for e-commerce deliveries are remitted to merchant accounts according to agreed cycles (typically 7-10 working days).
        </p>
      </div>

    </div>
  </div>
</main>
@endsection


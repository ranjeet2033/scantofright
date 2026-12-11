@extends('layouts.app')

<!-- 
  SEO TITLE TAG: Privacy Policy | Scan2Freight
  META DESCRIPTION: Review the Scan2Freight privacy policy. Details on how we collect, store, and process logistics and shipment tracking data.
  SEO KEYWORDS: logistics privacy policy, shipment tracking data security, GDPR compliance logistics
-->

@section('content')
<main class="minimal-service-page">
  <link rel="stylesheet" href="{{ asset('assets/css/intl-services.css') }}?v={{ file_exists(public_path('assets/css/intl-services.css')) ? filemtime(public_path('assets/css/intl-services.css')) : time() }}">

  <div class="container">
    <div class="min-breadcrumb">
      <a href="{{ route('home') }}">Home</a> &nbsp;/&nbsp; 
      <span style="color:#008080;">Privacy Policy</span>
    </div>

    <div class="min-hero" style="--hero-bg: url('{{ asset('images/hero.webp') }}');">
      <span class="min-tag">Legal Compliance</span>
      <h1>Privacy <b>Policy</b></h1>
      <p>How we safeguard your business shipping information, tracking logs, and account data.</p>
    </div>

    <div class="sea-layout" style="display: block; max-width: 900px; margin: 30px auto 0;">
      
      <div class="sea-content-card">
        <h2>1. Information We Collect</h2>
        <p style="font-size: 0.95rem; line-height: 1.6; color: #475569; margin-bottom: 15px;">
          At Scan2Freight, we collect personal and commercial shipping information to perform logistics services. This includes name, email, corporate phone numbers, loading/discharge addresses, invoice details, customs cargo values, and active geolocation tracking data from our trucks.
        </p>
      </div>

      <div class="sea-content-card">
        <h2>2. How We Use Your Data</h2>
        <p style="font-size: 0.95rem; line-height: 1.6; color: #475569; margin-bottom: 15px;">
          We process shipment details to arrange customs bonds, book block train container spaces, coordinate port discharges, generate air waybills, and provide real-time updates through our tracking panels.
        </p>
      </div>

      <div class="sea-content-card">
        <h2>3. Data Protection & Security</h2>
        <p style="font-size: 0.95rem; line-height: 1.6; color: #475569; margin-bottom: 15px;">
          We enforce 256-bit HTTPS/TLS encryption on all API and web payloads. Shipment documents and logs are securely stored in protected environments and accessible only to authorized logistics personnel. We never sell, rent, or trade your personal or shipping information to third-party advertisers.
        </p>
      </div>

      <div class="sea-content-card">
        <h2>4. Data Retention & Account Deletion Policy</h2>
        <p style="font-size: 0.95rem; line-height: 1.6; color: #475569; margin-bottom: 12px;">
          Scan2Freight respects your right to control your personal data. In full compliance with Google Play User Data policies and international privacy standards:
        </p>
        <ul style="padding-left: 20px; font-size: 0.92rem; color: #475569; line-height: 1.7; margin-bottom: 15px;">
          <li><strong>In-App Deletion:</strong> Registered customers can delete their account and associated personal data at any time directly inside the Scan2Freight Android application under <em>Profile &rarr; Account Management &rarr; Delete Account</em>.</li>
          <li><strong>Web Deletion:</strong> If you do not have the mobile application installed, you can submit an account and data deletion request via our public web portal at <a href="{{ route('account.deletion') }}" style="color: #008080; font-weight: 700;">scan2freight.com/account-deletion</a>.</li>
          <li><strong>Retention Requirements:</strong> When an account is deleted, personal profile information (name, email, phone number, address) and authentication credentials are permanently deleted or anonymized. Historical shipping documentation, customs manifests, and tax invoices are retained only for the minimum statutory period required by applicable international maritime, customs, and tax legislation.</li>
        </ul>
      </div>

      <div class="sea-content-card">
        <h2>5. Contact Compliance</h2>
        <p style="font-size: 0.95rem; line-height: 1.6; color: #475569; margin-bottom: 0;">
          If you have questions regarding data privacy, account deletion, or wish to exercise your rights, contact our Data Protection Officer at <strong>privacy@scan2freight.com</strong> or our general support team at <strong>info@scan2freight.com</strong>.
        </p>
      </div>

    </div>
  </div>
</main>
@endsection


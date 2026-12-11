@extends('layouts.app')

<!-- 
  SEO TITLE TAG: Request Account Deletion | Scan2Freight
  META DESCRIPTION: Submit an account deletion request for your Scan2Freight account and personal data. Learn about our deletion process and retention policies.
-->

@section('content')
<main class="minimal-service-page">
  <link rel="stylesheet" href="{{ asset('assets/css/intl-services.css') }}?v={{ file_exists(public_path('assets/css/intl-services.css')) ? filemtime(public_path('assets/css/intl-services.css')) : time() }}">

  <div class="container">
    <div class="min-breadcrumb">
      <a href="{{ route('home') }}">Home</a> &nbsp;/&nbsp; 
      <a href="{{ route('privacy') }}">Privacy Policy</a> &nbsp;/&nbsp; 
      <span style="color:#008080;">Account Deletion</span>
    </div>

    <div class="min-hero" style="--hero-bg: url('{{ asset('images/hero.webp') }}');">
      <span class="min-tag">Data Safety & Rights</span>
      <h1>Account <b>Deletion Request</b></h1>
      <p>Instructions and form for closing your Scan2Freight account and deleting personal data in accordance with Google Play and privacy regulations.</p>
    </div>

    <div class="sea-layout" style="display: block; max-width: 800px; margin: 30px auto 0;">
      
      <!-- Policy Details -->
      <div class="sea-content-card" style="margin-bottom: 25px;">
        <h2>How Account & Data Deletion Works</h2>
        <p style="font-size: 0.95rem; line-height: 1.6; color: #475569; margin-bottom: 12px;">
          At <strong>Scan2Freight</strong>, we respect your right to control your personal information. You can request the deletion of your account and associated personal data at any time either directly within the Android mobile application or via this web page.
        </p>

        <h3 style="font-size: 1.1rem; color: #1e293b; margin-top: 15px; margin-bottom: 8px;">1. Deletion Methods:</h3>
        <ul style="padding-left: 20px; font-size: 0.92rem; color: #475569; line-height: 1.7; margin-bottom: 15px;">
          <li><strong>Inside the Android App:</strong> Navigate to <em>Profile Settings &rarr; Account Management &rarr; Delete Account</em>. Confirm your intention, enter your password, and your account will be immediately deleted.</li>
          <li><strong>Via this Web Form:</strong> Fill out the request form below with your registered email address. Our privacy operations team will verify your identity and process your request within 48 to 72 business hours.</li>
          <li><strong>By Email:</strong> Email our privacy team at <a href="mailto:privacy@scan2freight.com" style="color: #008080; font-weight: 600;">privacy@scan2freight.com</a> or <a href="mailto:info@scan2freight.com" style="color: #008080; font-weight: 600;">info@scan2freight.com</a> with the subject line <em>"Account Deletion Request"</em>.</li>
        </ul>

        <h3 style="font-size: 1.1rem; color: #1e293b; margin-top: 15px; margin-bottom: 8px;">2. What Data Is Deleted?</h3>
        <p style="font-size: 0.92rem; color: #475569; line-height: 1.6; margin-bottom: 12px;">
          Upon processing your request:
        </p>
        <ul style="padding-left: 20px; font-size: 0.92rem; color: #475569; line-height: 1.7; margin-bottom: 15px;">
          <li>Your personal profile data (name, email address, phone number, company name, address) is permanently purged or anonymized.</li>
          <li>All active authentication tokens, login sessions, and device notification identifiers are revoked and destroyed.</li>
          <li>Your profile is marked as deleted and you will no longer receive notifications or marketing communications.</li>
        </ul>

        <h3 style="font-size: 1.1rem; color: #1e293b; margin-top: 15px; margin-bottom: 8px;">3. Legally Retained Data (Statutory Obligations):</h3>
        <p style="font-size: 0.92rem; color: #475569; line-height: 1.6; margin-bottom: 0;">
          As an international freight logistics provider, certain completed customs declarations, bills of lading, airway bills, tax invoices, and accounting records must be preserved for statutory periods mandated by customs and financial authorities (typically up to 5 to 7 years). These records are held in a secure, restricted audit archive and are stripped of optional personal contact details.
        </p>
      </div>

      <!-- Web Request Form -->
      <div class="sea-content-card">
        <h2>Submit Web Account Deletion Request</h2>
        <p style="font-size: 0.92rem; color: #64748b; margin-bottom: 20px;">
          If you no longer have access to the mobile application, please fill out the form below.
        </p>

        @if(session('success'))
          <div style="background-color: #dcfce7; border: 1px solid #86efac; color: #166534; padding: 15px; border-radius: 8px; margin-bottom: 20px; font-weight: 600;">
            {{ session('success') }}
          </div>
        @endif

        @if(session('error'))
          <div style="background-color: #fee2e2; border: 1px solid #fca5a5; color: #991b1b; padding: 15px; border-radius: 8px; margin-bottom: 20px; font-weight: 600;">
            {{ session('error') }}
          </div>
        @endif

        <form action="{{ route('account.deletion.submit') }}" method="POST" style="display: flex; flex-direction: column; gap: 16px;">
          @csrf
          <div>
            <label style="display: block; font-size: 0.88rem; font-weight: 700; color: #334155; margin-bottom: 6px;">Registered Account Email Address *</label>
            <input type="email" name="email" required placeholder="customer@company.com" style="width: 100%; padding: 12px 14px; border: 1px solid #cbd5e1; border-radius: 8px; font-size: 0.95rem; outline: none; box-sizing: border-box;">
          </div>

          <div>
            <label style="display: block; font-size: 0.88rem; font-weight: 700; color: #334155; margin-bottom: 6px;">Reason for Deletion (Optional)</label>
            <select name="reason" style="width: 100%; padding: 12px 14px; border: 1px solid #cbd5e1; border-radius: 8px; font-size: 0.95rem; outline: none; box-sizing: border-box; background: #fff;">
              <option value="No longer using services">No longer using logistics services</option>
              <option value="Duplicate account">Duplicate account</option>
              <option value="Privacy concerns">Privacy concerns</option>
              <option value="Other">Other</option>
            </select>
          </div>

          <div>
            <label style="display: block; font-size: 0.88rem; font-weight: 700; color: #334155; margin-bottom: 6px;">Additional Details (Optional)</label>
            <textarea name="comments" rows="3" placeholder="Provide any details to help verify your account..." style="width: 100%; padding: 12px 14px; border: 1px solid #cbd5e1; border-radius: 8px; font-size: 0.95rem; outline: none; box-sizing: border-box;"></textarea>
          </div>

          <div style="margin-top: 10px;">
            <button type="submit" style="background-color: #dc2626; color: #ffffff; border: none; padding: 14px 28px; border-radius: 8px; font-size: 1rem; font-weight: 700; cursor: pointer; transition: background-color 0.2s;">
              Submit Deletion Request
            </button>
          </div>
        </form>
      </div>

    </div>
  </div>
</main>
@endsection

@extends('layouts.app')

<!-- 
  SEO TITLE TAG: Customs Clearance & Brokerage India | Scan2Freight
  META DESCRIPTION: Professional customs clearance & brokerage services by Scan2Freight. ICEGATE, Bill of Entry, Shipping Bill filings, & HSN codes. Get a quote!
  SEO KEYWORDS: customs clearance India, ICEGATE customs broker Ludhiana, bill of entry shipping bill, customs duty calculation, HSN classification
-->

@section('content')
<main class="minimal-service-page">
  <link rel="stylesheet" href="{{ asset('assets/css/intl-services.css') }}?v={{ file_exists(public_path('assets/css/intl-services.css')) ? filemtime(public_path('assets/css/intl-services.css')) : time() }}">

  <!-- JSON-LD Structured Data (Schemas) -->
  <script type="application/ld+json">
  {
    "@@context": "https://schema.org",
    "@@type": "Service",
    "serviceType": "Customs Brokerage Services",
    "provider": {
      "@@type": "LocalBusiness",
      "name": "Scan2Freight",
      "address": {
        "@@type": "PostalAddress",
        "addressLocality": "Ludhiana",
        "addressRegion": "Punjab",
        "addressCountry": "IN"
      }
    },
    "areaServed": "India",
    "description": "Customs brokerage and digital import-export clearance through the ICEGATE portal."
  }
  </script>

  <div class="container">
    <div class="min-breadcrumb">
      <a href="{{ route('home') }}">Home</a> &nbsp;/&nbsp; 
      <a href="{{ route('services') }}">Services</a> &nbsp;/&nbsp; 
      <span style="color:#008080;">Customs Clearance</span>
    </div>

    <div class="min-hero" style="--hero-bg: url('{{ asset('images/warehousing.webp') }}');">
      <span class="min-tag">Compliance Services</span>
      <h1><b>Customs Clearance</b> & Brokerage</h1>
      <p>Customs brokerage and digital import-export clearance through the ICEGATE portal.</p>
    </div>

    <div class="sea-layout">
      
      <aside class="sea-sidebar">
        <h3>Compliance Menu</h3>
        <ul class="sea-sidebar-menu">
          <li class="sea-sidebar-item active">
            <a href="{{ route('customs-brokerage') }}">
              <i class="fas fa-file-invoice-dollar"></i> Customs Brokerage
            </a>
          </li>
          <li class="sea-sidebar-item">
            <a href="#cross-trade-consignment">
              <i class="fas fa-random"></i> Cross Trade Consignment
            </a>
          </li>
          <li class="sea-sidebar-item">
            <a href="{{ route('import-services') }}">
              <i class="fas fa-file-import"></i> Import Services
            </a>
          </li>
          <li class="sea-sidebar-item">
            <a href="{{ route('trade-compliance') }}">
              <i class="fas fa-clipboard-check"></i> Trade Compliance
            </a>
          </li>
          <li class="sea-sidebar-item">
            <a href="{{ route('marine-insurance') }}">
              <i class="fas fa-shield-alt"></i> Marine Insurance
            </a>
          </li>
        </ul>

        <div class="sea-sidebar-cta">
          <h4>Customs Booking?</h4>
          <p>Get instant customs clearance quotes for Mundra, Mumbai, or Delhi ICDs.</p>
          <a href="{{ route('public.quote') }}" class="btn-sidebar-quote">Get a Quote</a>
        </div>
      </aside>

      <div class="sea-content">
        
        <!-- On-Page Navigation Tabs -->
        <div class="customs-page-nav mb-4" style="display: flex; gap: 8px; flex-wrap: wrap;">
          <a href="#icegate-filings" style="padding: 8px 16px; border-radius: 20px; background: rgba(0, 128, 128, 0.1); color: #008080; font-weight: 700; font-size: 0.85rem; text-decoration: none; border: 1px solid rgba(0, 128, 128, 0.2);"><i class="fas fa-file-invoice me-1"></i> ICEGATE Brokerage</a>
          <a href="#import-clearance" style="padding: 8px 16px; border-radius: 20px; background: #ffffff; color: #475569; font-weight: 600; font-size: 0.85rem; text-decoration: none; border: 1px solid #e2e8f0;"><i class="fas fa-file-import me-1"></i> Import Clearance</a>
          <a href="#export-clearance" style="padding: 8px 16px; border-radius: 20px; background: #ffffff; color: #475569; font-weight: 600; font-size: 0.85rem; text-decoration: none; border: 1px solid #e2e8f0;"><i class="fas fa-file-export me-1"></i> Export Clearance</a>
          <a href="#cross-trade-consignment" style="padding: 8px 16px; border-radius: 20px; background: rgba(225, 95, 65, 0.1); color: #e15f41; font-weight: 700; font-size: 0.85rem; text-decoration: none; border: 1px solid rgba(225, 95, 65, 0.3);"><i class="fas fa-random me-1"></i> Cross Trade Consignment</a>
          <a href="#african-waivers" style="padding: 8px 16px; border-radius: 20px; background: #ffffff; color: #475569; font-weight: 600; font-size: 0.85rem; text-decoration: none; border: 1px solid #e2e8f0;"><i class="fas fa-certificate me-1"></i> African Waivers</a>
        </div>

        <div class="sea-content-card" id="icegate-filings">
          <h2>ICEGATE Customs Brokerage & Filings</h2>
          <p style="font-size: 0.95rem; line-height: 1.6; color: #475569; margin-bottom: 25px;">
            Clearing customs is a vital part of international shipping. Our dedicated custom broker handles all digital filings directly on the Indian ICEGATE portal, ensuring swift release of your goods via its custom house agents in any part of India either in air as well as sea import as well as export consignment.
          </p>
          
          <img src="{{ asset('images/customs_scanning.jpg') }}" alt="Scan2Freight Customs Clearance" style="width: 100%; height: auto; border-radius: 8px; margin-bottom: 25px; box-shadow: 0 5px 15px rgba(0,0,0,0.1);">

          <p style="font-size: 0.95rem; line-height: 1.6; color: #475569; margin-bottom: 0;">
            Our dedicated custom experts verify HSN codes, calculate customs duties, and coordinate inspections to prevent costly port delays.
          </p>
        </div>

        <div class="sea-content-card">
          <h2>Essential Customs Filings</h2>
          <ul style="padding-left: 20px; font-size: 0.9rem; line-height: 1.8; color: #475569; margin-bottom: 0;">
            <li><strong>Bill of Entry (BoE):</strong> Mandatory customs declaration filed for all import consignments entering the country, detailing description, value, and duty calculations.</li>
            <li><strong>Shipping Bill:</strong> Mandatory export declaration filed with customs before loading cargo onto a vessel or aircraft.</li>
            <li><strong>ICEGATE Port Clearances:</strong> Handling electronic manifest filings, custom duty payments, and coordinating Let Export Orders (LEO).</li>
          </ul>
        </div>

        <div class="sea-content-card" id="import-clearance">
          <h2>Import Customs Clearance Services</h2>
          <p style="font-size: 0.95rem; line-height: 1.6; color: #475569; margin-bottom: 15px;">
            Navigating the complexities of Indian import regulations requires deep expertise. When goods arrive at an Indian seaport, airport, or land border, they are subject to strict scrutiny by customs authorities. Any error in documentation or misclassification can lead to severe delays, heavy demurrage charges, or even cargo confiscation. Our dedicated custom experts ensure a frictionless import process from start to finish.
          </p>
          
          <h4 style="font-size: 1.1rem; color: #004d4d; margin-top: 20px; margin-bottom: 10px;">Our Comprehensive Import Clearance Process</h4>
          <ul style="padding-left: 20px; font-size: 0.9rem; line-height: 1.8; color: #475569; margin-bottom: 20px;">
            <li><strong>HSN Classification & Tariff Advice:</strong> Our dedicated custom experts classify your products under the correct Harmonized System of Nomenclature (HSN) codes. This ensures you pay the legally accurate Basic Customs Duty (BCD) and IGST, while preventing future audit disputes.</li>
            <li><strong>Bill of Entry (BoE) Filing:</strong> Our dedicated custom experts handle Prior, Advance, and Regular Bill of Entry submissions directly on the ICEGATE portal. By filing advance BoEs before vessel arrival, our dedicated custom experts significantly reduce clearance turnaround times.</li>
            <li><strong>FTA & Duty Exemption Utilization:</strong> Our dedicated custom experts help importers leverage Free Trade Agreements (FTAs), Comprehensive Economic Partnership Agreements (CEPA), and Preferential Trade Agreements (PTA) by ensuring valid Certificates of Origin (COO) are applied to legally reduce or eliminate import duties.</li>
            <li><strong>Specialized Clearances (SVB, EPCG, Advance Authorization):</strong> For multinational companies transferring goods between related entities, our dedicated custom experts handle Special Valuation Branch (SVB) procedures and also manage duty-free clearances under EPCG and Advance License schemes for manufacturers.</li>
            <li><strong>Customs Examination & OOC:</strong> Our dedicated custom experts and field agents physically coordinate with port authorities for seamless cargo examinations, scanning, and sampling (like FSSAI, Plant Quarantine, or ADC), rapidly securing the final 'Out of Charge' (OOC) order so your goods can be dispatched to your warehouse.</li>
          </ul>
        </div>

        <div class="sea-content-card" id="export-clearance">
          <h2>Export Customs Clearance Services</h2>
          <p style="font-size: 0.95rem; line-height: 1.6; color: #475569; margin-bottom: 15px;">
            Exporting goods from India demands precise compliance with the Directorate General of Foreign Trade (DGFT) and Customs laws. Whether you are shipping standard commercial goods, temperature-sensitive perishables, or hazardous materials, our dedicated custom experts ensure your cargo meets all regulatory requirements before it is loaded onto a vessel or aircraft.
          </p>

          <h4 style="font-size: 1.1rem; color: #004d4d; margin-top: 20px; margin-bottom: 10px;">Our Comprehensive Export Clearance Process</h4>
          <ul style="padding-left: 20px; font-size: 0.9rem; line-height: 1.8; color: #475569; margin-bottom: 0;">
            <li><strong>Shipping Bill Generation:</strong> Based on your Commercial Invoice and Packing List, our dedicated custom house agents instantly file the Shipping Bill on ICEGATE and handle all types of shipping bills: Free Shipping Bills, Dutiable Shipping Bills, and Ex-Bond Shipping Bills.</li>
            <li><strong>Export Incentives Management:</strong> Our dedicated custom house agents ensure your Shipping Bills are filed accurately to claim vital government export incentives and manage the documentation for Duty Drawback, RoDTEP (Remission of Duties and Taxes on Exported Products), and RoSCTL schemes, ensuring the benefits are credited directly to your ledger.</li>
            <li><strong>Factory & Dock Stuffing:</strong> Our dedicated custom house agents provide comprehensive support for both factory-stuffed containers (coordinating with central excise/customs inspectors at your premises) and dock-stuffed cargo (handling the consolidation and packing at the port CFS).</li>
            <li><strong>Let Export Order (LEO):</strong> Our on-ground port teams manage the physical verification of containers, seal checking, and document validation by customs officers to obtain the final 'Let Export Order' (LEO)—the ultimate permission to load your cargo.</li>
            <li><strong>Export General Manifest (EGM) Integration:</strong> Post-sailing, our custom experts rigorously track and ensure that the carrier files the EGM with customs. A successful EGM integration is mandatory for the closure of your export cycle and the realization of your export incentives.</li>
          </ul>
        </div>

        <!-- Cross Trade Consignment Section -->
        <div class="sea-content-card" id="cross-trade-consignment">
          <div style="display: flex; align-items: center; gap: 14px; margin-bottom: 18px;">
            <div style="background: rgba(225, 95, 65, 0.1); color: #e15f41; width: 46px; height: 46px; border-radius: 10px; display: flex; align-items: center; justify-content: center; font-size: 1.3rem; flex-shrink: 0;">
              <i class="fas fa-random"></i>
            </div>
            <div>
              <span style="font-size: 0.75rem; text-transform: uppercase; letter-spacing: 1.5px; font-weight: 800; color: #e15f41; display: block;">Triangular Freight Services</span>
              <h2 style="margin: 0; font-size: 1.35rem; color: #004d4d;">Cross Trade Consignment</h2>
            </div>
          </div>

          <p style="font-size: 0.95rem; line-height: 1.6; color: #475569; margin-bottom: 20px;">
            Our dedicated custom experts coordinate international cross-trade consignments (triangular shipments) moving cargo directly from origin to destination without entering the buyer or intermediary's home country, ensuring complete supply chain discretion, seamless documentation, and regulatory compliance:
          </p>

          <img src="{{ asset('images/cross_trade_consignment.jpg') }}" alt="Cross Trade Consignment Worldwide - Triangular Logistics Workflow" style="width: 100%; height: auto; border-radius: 8px; margin-bottom: 20px; box-shadow: 0 5px 15px rgba(0,0,0,0.1);">

          <div style="background: #f8fafc; border: 1px solid #e2e8f0; border-radius: 10px; padding: 22px; margin-bottom: 0;">
            <div style="display: grid; grid-template-columns: repeat(auto-fit, minmax(320px, 1fr)); gap: 14px;">
              
              <div style="display: flex; gap: 12px; align-items: flex-start; background: #ffffff; padding: 14px; border-radius: 8px; border: 1px solid #e2e8f0;">
                <div style="color: #008080; font-size: 1.1rem; margin-top: 2px;"><i class="fas fa-route"></i></div>
                <div>
                  <strong style="color: #0f172a; font-size: 0.9rem; display: block;">Cross-trade shipment planning</strong>
                  <span style="color: #64748b; font-size: 0.85rem; line-height: 1.5;">Seller in Country A &rarr; Buyer in Country B, arranged by a company in Country C.</span>
                </div>
              </div>

              <div style="display: flex; gap: 12px; align-items: flex-start; background: #ffffff; padding: 14px; border-radius: 8px; border: 1px solid #e2e8f0;">
                <div style="color: #008080; font-size: 1.1rem; margin-top: 2px;"><i class="fas fa-ship"></i></div>
                <div>
                  <strong style="color: #0f172a; font-size: 0.9rem; display: block;">Ocean freight</strong>
                  <span style="color: #64748b; font-size: 0.85rem; line-height: 1.5;">FCL/LCL, carrier booking, sailing schedules, and freight coordination.</span>
                </div>
              </div>

              <div style="display: flex; gap: 12px; align-items: flex-start; background: #ffffff; padding: 14px; border-radius: 8px; border: 1px solid #e2e8f0;">
                <div style="color: #008080; font-size: 1.1rem; margin-top: 2px;"><i class="fas fa-plane"></i></div>
                <div>
                  <strong style="color: #0f172a; font-size: 0.9rem; display: block;">Air freight</strong>
                  <span style="color: #64748b; font-size: 0.85rem; line-height: 1.5;">Express, standard, and consolidated shipments.</span>
                </div>
              </div>

              <div style="display: flex; gap: 12px; align-items: flex-start; background: #ffffff; padding: 14px; border-radius: 8px; border: 1px solid #e2e8f0;">
                <div style="color: #008080; font-size: 1.1rem; margin-top: 2px;"><i class="fas fa-truck-moving"></i></div>
                <div>
                  <strong style="color: #0f172a; font-size: 0.9rem; display: block;">Door-to-door logistics</strong>
                  <span style="color: #64748b; font-size: 0.85rem; line-height: 1.5;">Pickup, international transport, customs coordination, and final delivery.</span>
                </div>
              </div>

              <div style="display: flex; gap: 12px; align-items: flex-start; background: #ffffff; padding: 14px; border-radius: 8px; border: 1px solid #e2e8f0;">
                <div style="color: #008080; font-size: 1.1rem; margin-top: 2px;"><i class="fas fa-file-invoice"></i></div>
                <div>
                  <strong style="color: #0f172a; font-size: 0.9rem; display: block;">Documentation</strong>
                  <span style="color: #64748b; font-size: 0.85rem; line-height: 1.5;">Commercial invoice, packing list, bill of lading/air waybill, certificates, and other required documents.</span>
                </div>
              </div>

              <div style="display: flex; gap: 12px; align-items: flex-start; background: #ffffff; padding: 14px; border-radius: 8px; border: 1px solid #e2e8f0;">
                <div style="color: #008080; font-size: 1.1rem; margin-top: 2px;"><i class="fas fa-stamp"></i></div>
                <div>
                  <strong style="color: #0f172a; font-size: 0.9rem; display: block;">Customs & compliance coordination</strong>
                  <span style="color: #64748b; font-size: 0.85rem; line-height: 1.5;">Export/import requirements and shipment documentation.</span>
                </div>
              </div>

              <div style="display: flex; gap: 12px; align-items: flex-start; background: #ffffff; padding: 14px; border-radius: 8px; border: 1px solid #e2e8f0;">
                <div style="color: #008080; font-size: 1.1rem; margin-top: 2px;"><i class="fas fa-layer-group"></i></div>
                <div>
                  <strong style="color: #0f172a; font-size: 0.9rem; display: block;">Transshipment & consolidation</strong>
                  <span style="color: #64748b; font-size: 0.85rem; line-height: 1.5;">Cargo consolidation, deconsolidation, and hub operations.</span>
                </div>
              </div>

              <div style="display: flex; gap: 12px; align-items: flex-start; background: #ffffff; padding: 14px; border-radius: 8px; border: 1px solid #e2e8f0;">
                <div style="color: #008080; font-size: 1.1rem; margin-top: 2px;"><i class="fas fa-warehouse"></i></div>
                <div>
                  <strong style="color: #0f172a; font-size: 0.9rem; display: block;">Warehousing</strong>
                  <span style="color: #64748b; font-size: 0.85rem; line-height: 1.5;">Storage, inventory handling, packing, labeling, and distribution.</span>
                </div>
              </div>

              <div style="display: flex; gap: 12px; align-items: flex-start; background: #ffffff; padding: 14px; border-radius: 8px; border: 1px solid #e2e8f0;">
                <div style="color: #008080; font-size: 1.1rem; margin-top: 2px;"><i class="fas fa-shield-alt"></i></div>
                <div>
                  <strong style="color: #0f172a; font-size: 0.9rem; display: block;">Cargo insurance</strong>
                  <span style="color: #64748b; font-size: 0.85rem; line-height: 1.5;">Arrangement of appropriate transit coverage.</span>
                </div>
              </div>

              <div style="display: flex; gap: 12px; align-items: flex-start; background: #ffffff; padding: 14px; border-radius: 8px; border: 1px solid #e2e8f0;">
                <div style="color: #008080; font-size: 1.1rem; margin-top: 2px;"><i class="fas fa-map-marked-alt"></i></div>
                <div>
                  <strong style="color: #0f172a; font-size: 0.9rem; display: block;">Shipment tracking</strong>
                  <span style="color: #64748b; font-size: 0.85rem; line-height: 1.5;">Milestone updates from pickup through delivery.</span>
                </div>
              </div>

              <div style="display: flex; gap: 12px; align-items: flex-start; background: #ffffff; padding: 14px; border-radius: 8px; border: 1px solid #e2e8f0;">
                <div style="color: #008080; font-size: 1.1rem; margin-top: 2px;"><i class="fas fa-exclamation-triangle"></i></div>
                <div>
                  <strong style="color: #0f172a; font-size: 0.9rem; display: block;">Dangerous goods/project cargo</strong>
                  <span style="color: #64748b; font-size: 0.85rem; line-height: 1.5;">Coordination where applicable and subject to regulations.</span>
                </div>
              </div>

              <div style="display: flex; gap: 12px; align-items: flex-start; background: #ffffff; padding: 14px; border-radius: 8px; border: 1px solid #e2e8f0;">
                <div style="color: #008080; font-size: 1.1rem; margin-top: 2px;"><i class="fas fa-handshake"></i></div>
                <div>
                  <strong style="color: #0f172a; font-size: 0.9rem; display: block;">Incoterms support</strong>
                  <span style="color: #64748b; font-size: 0.85rem; line-height: 1.5;">EXW, FOB, CIF, CFR, FCA, DAP, DDP, etc.</span>
                </div>
              </div>

              <div style="display: flex; gap: 12px; align-items: flex-start; background: #ffffff; padding: 14px; border-radius: 8px; border: 1px solid #e2e8f0;">
                <div style="color: #008080; font-size: 1.1rem; margin-top: 2px;"><i class="fas fa-globe"></i></div>
                <div>
                  <strong style="color: #0f172a; font-size: 0.9rem; display: block;">Global destination delivery</strong>
                  <span style="color: #64748b; font-size: 0.85rem; line-height: 1.5;">Coordination with local agents/partners in the destination country.</span>
                </div>
              </div>

            </div>
          </div>
        </div>

        <!-- African Waiver / Loading Certificates Section -->
        <div class="sea-content-card" id="african-waivers">
          <div style="display: flex; align-items: center; gap: 14px; margin-bottom: 18px;">
            <div style="background: rgba(225, 95, 65, 0.1); color: #e15f41; width: 46px; height: 46px; border-radius: 10px; display: flex; align-items: center; justify-content: center; font-size: 1.3rem; flex-shrink: 0;">
              <i class="fas fa-file-contract"></i>
            </div>
            <div>
              <span style="font-size: 0.75rem; text-transform: uppercase; letter-spacing: 1.5px; font-weight: 800; color: #e15f41; display: block;">Mandatory Customs Compliance</span>
              <h2 style="margin: 0; font-size: 1.35rem; color: #004d4d;">Import & Export Customs Assistance for Waiver Certificates (African Countries)</h2>
            </div>
          </div>
          
          <div style="background: rgba(0, 128, 128, 0.05); border-left: 4px solid #008080; padding: 16px 20px; border-radius: 6px; margin-bottom: 22px;">
            <p style="font-size: 0.95rem; line-height: 1.6; color: #004d4d; font-weight: 600; margin: 0;">
              There will be the mandatory requirement in the below African countries for the production of the waiver certificates or Loading certificates in the custom for the custom clearance after the arrival of the cargo and our dedicated custom experts assist for the issuance of these certificates.
            </p>
          </div>

          <!-- Multi-column Grid of 25 African Countries -->
          <div class="african-country-grid">
            
            <div class="african-country-card">
              <span style="font-weight: 700; color: #0f172a; font-size: 0.9rem;"><i class="fas fa-map-marker-alt me-2" style="color: #008080;"></i> Angola</span>
              <span style="background: rgba(0, 128, 128, 0.1); color: #008080; font-weight: 800; font-size: 0.8rem; padding: 4px 10px; border-radius: 20px; border: 1px solid rgba(0, 128, 128, 0.2);">ARCCLA / CNCA</span>
            </div>

            <div class="african-country-card">
              <span style="font-weight: 700; color: #0f172a; font-size: 0.9rem;"><i class="fas fa-map-marker-alt me-2" style="color: #008080;"></i> Benin</span>
              <span style="background: rgba(0, 128, 128, 0.1); color: #008080; font-weight: 800; font-size: 0.8rem; padding: 4px 10px; border-radius: 20px; border: 1px solid rgba(0, 128, 128, 0.2);">BESC</span>
            </div>

            <div class="african-country-card">
              <span style="font-weight: 700; color: #0f172a; font-size: 0.9rem;"><i class="fas fa-map-marker-alt me-2" style="color: #008080;"></i> Burkina Faso</span>
              <span style="background: rgba(0, 128, 128, 0.1); color: #008080; font-weight: 800; font-size: 0.8rem; padding: 4px 10px; border-radius: 20px; border: 1px solid rgba(0, 128, 128, 0.2);">ECTN</span>
            </div>

            <div class="african-country-card">
              <span style="font-weight: 700; color: #0f172a; font-size: 0.9rem;"><i class="fas fa-map-marker-alt me-2" style="color: #008080;"></i> Burundi</span>
              <span style="background: rgba(0, 128, 128, 0.1); color: #008080; font-weight: 800; font-size: 0.8rem; padding: 4px 10px; border-radius: 20px; border: 1px solid rgba(0, 128, 128, 0.2);">ECTN</span>
            </div>

            <div class="african-country-card">
              <span style="font-weight: 700; color: #0f172a; font-size: 0.9rem;"><i class="fas fa-map-marker-alt me-2" style="color: #008080;"></i> Cameroon</span>
              <span style="background: rgba(0, 128, 128, 0.1); color: #008080; font-weight: 800; font-size: 0.8rem; padding: 4px 10px; border-radius: 20px; border: 1px solid rgba(0, 128, 128, 0.2);">BESC</span>
            </div>

            <div class="african-country-card">
              <span style="font-weight: 700; color: #0f172a; font-size: 0.9rem;"><i class="fas fa-map-marker-alt me-2" style="color: #008080;"></i> Central African Republic</span>
              <span style="background: rgba(0, 128, 128, 0.1); color: #008080; font-weight: 800; font-size: 0.8rem; padding: 4px 10px; border-radius: 20px; border: 1px solid rgba(0, 128, 128, 0.2);">ECTN</span>
            </div>

            <div class="african-country-card">
              <span style="font-weight: 700; color: #0f172a; font-size: 0.9rem;"><i class="fas fa-map-marker-alt me-2" style="color: #008080;"></i> Chad</span>
              <span style="background: rgba(0, 128, 128, 0.1); color: #008080; font-weight: 800; font-size: 0.8rem; padding: 4px 10px; border-radius: 20px; border: 1px solid rgba(0, 128, 128, 0.2);">ECTN</span>
            </div>

            <div class="african-country-card">
              <span style="font-weight: 700; color: #0f172a; font-size: 0.9rem;"><i class="fas fa-map-marker-alt me-2" style="color: #008080;"></i> Congo</span>
              <span style="background: rgba(0, 128, 128, 0.1); color: #008080; font-weight: 800; font-size: 0.8rem; padding: 4px 10px; border-radius: 20px; border: 1px solid rgba(0, 128, 128, 0.2);">ECTN</span>
            </div>

            <div class="african-country-card">
              <span style="font-weight: 700; color: #0f172a; font-size: 0.9rem;"><i class="fas fa-map-marker-alt me-2" style="color: #008080;"></i> Democratic Republic Congo</span>
              <span style="background: rgba(0, 128, 128, 0.1); color: #008080; font-weight: 800; font-size: 0.8rem; padding: 4px 10px; border-radius: 20px; border: 1px solid rgba(0, 128, 128, 0.2);">FERI</span>
            </div>

            <div class="african-country-card">
              <span style="font-weight: 700; color: #0f172a; font-size: 0.9rem;"><i class="fas fa-map-marker-alt me-2" style="color: #008080;"></i> Djibouti</span>
              <span style="background: rgba(0, 128, 128, 0.1); color: #008080; font-weight: 800; font-size: 0.8rem; padding: 4px 10px; border-radius: 20px; border: 1px solid rgba(0, 128, 128, 0.2);">ECTN</span>
            </div>

            <div class="african-country-card">
              <span style="font-weight: 700; color: #0f172a; font-size: 0.9rem;"><i class="fas fa-map-marker-alt me-2" style="color: #008080;"></i> Equatorial Guinea</span>
              <span style="background: rgba(0, 128, 128, 0.1); color: #008080; font-weight: 800; font-size: 0.8rem; padding: 4px 10px; border-radius: 20px; border: 1px solid rgba(0, 128, 128, 0.2);">ECTN</span>
            </div>

            <div class="african-country-card">
              <span style="font-weight: 700; color: #0f172a; font-size: 0.9rem;"><i class="fas fa-map-marker-alt me-2" style="color: #008080;"></i> Egypt</span>
              <span style="background: rgba(0, 128, 128, 0.1); color: #008080; font-weight: 800; font-size: 0.8rem; padding: 4px 10px; border-radius: 20px; border: 1px solid rgba(0, 128, 128, 0.2);">ACID</span>
            </div>

            <div class="african-country-card">
              <span style="font-weight: 700; color: #0f172a; font-size: 0.9rem;"><i class="fas fa-map-marker-alt me-2" style="color: #008080;"></i> Gabon</span>
              <span style="background: rgba(0, 128, 128, 0.1); color: #008080; font-weight: 800; font-size: 0.8rem; padding: 4px 10px; border-radius: 20px; border: 1px solid rgba(0, 128, 128, 0.2);">BIETC</span>
            </div>

            <div class="african-country-card">
              <span style="font-weight: 700; color: #0f172a; font-size: 0.9rem;"><i class="fas fa-map-marker-alt me-2" style="color: #008080;"></i> Guinea</span>
              <span style="background: rgba(0, 128, 128, 0.1); color: #008080; font-weight: 800; font-size: 0.8rem; padding: 4px 10px; border-radius: 20px; border: 1px solid rgba(0, 128, 128, 0.2);">ECTN</span>
            </div>

            <div class="african-country-card">
              <span style="font-weight: 700; color: #0f172a; font-size: 0.9rem;"><i class="fas fa-map-marker-alt me-2" style="color: #008080;"></i> Guinea Bissau</span>
              <span style="background: rgba(0, 128, 128, 0.1); color: #008080; font-weight: 800; font-size: 0.8rem; padding: 4px 10px; border-radius: 20px; border: 1px solid rgba(0, 128, 128, 0.2);">CEE</span>
            </div>

            <div class="african-country-card">
              <span style="font-weight: 700; color: #0f172a; font-size: 0.9rem;"><i class="fas fa-map-marker-alt me-2" style="color: #008080;"></i> Ivory Coast (Côte d'Ivoire)</span>
              <span style="background: rgba(0, 128, 128, 0.1); color: #008080; font-weight: 800; font-size: 0.8rem; padding: 4px 10px; border-radius: 20px; border: 1px solid rgba(0, 128, 128, 0.2);">BSC</span>
            </div>

            <div class="african-country-card">
              <span style="font-weight: 700; color: #0f172a; font-size: 0.9rem;"><i class="fas fa-map-marker-alt me-2" style="color: #008080;"></i> Liberia</span>
              <span style="background: rgba(0, 128, 128, 0.1); color: #008080; font-weight: 800; font-size: 0.8rem; padding: 4px 10px; border-radius: 20px; border: 1px solid rgba(0, 128, 128, 0.2);">CTN</span>
            </div>

            <div class="african-country-card">
              <span style="font-weight: 700; color: #0f172a; font-size: 0.9rem;"><i class="fas fa-map-marker-alt me-2" style="color: #008080;"></i> Libya</span>
              <span style="background: rgba(0, 128, 128, 0.1); color: #008080; font-weight: 800; font-size: 0.8rem; padding: 4px 10px; border-radius: 20px; border: 1px solid rgba(0, 128, 128, 0.2);">ECTN</span>
            </div>

            <div class="african-country-card">
              <span style="font-weight: 700; color: #0f172a; font-size: 0.9rem;"><i class="fas fa-map-marker-alt me-2" style="color: #008080;"></i> Madagascar</span>
              <span style="background: rgba(0, 128, 128, 0.1); color: #008080; font-weight: 800; font-size: 0.8rem; padding: 4px 10px; border-radius: 20px; border: 1px solid rgba(0, 128, 128, 0.2);">BSC</span>
            </div>

            <div class="african-country-card">
              <span style="font-weight: 700; color: #0f172a; font-size: 0.9rem;"><i class="fas fa-map-marker-alt me-2" style="color: #008080;"></i> Mali</span>
              <span style="background: rgba(0, 128, 128, 0.1); color: #008080; font-weight: 800; font-size: 0.8rem; padding: 4px 10px; border-radius: 20px; border: 1px solid rgba(0, 128, 128, 0.2);">BESC</span>
            </div>

            <div class="african-country-card">
              <span style="font-weight: 700; color: #0f172a; font-size: 0.9rem;"><i class="fas fa-map-marker-alt me-2" style="color: #008080;"></i> Niger</span>
              <span style="background: rgba(0, 128, 128, 0.1); color: #008080; font-weight: 800; font-size: 0.8rem; padding: 4px 10px; border-radius: 20px; border: 1px solid rgba(0, 128, 128, 0.2);">ECTN</span>
            </div>

            <div class="african-country-card">
              <span style="font-weight: 700; color: #0f172a; font-size: 0.9rem;"><i class="fas fa-map-marker-alt me-2" style="color: #008080;"></i> Senegal</span>
              <span style="background: rgba(0, 128, 128, 0.1); color: #008080; font-weight: 800; font-size: 0.8rem; padding: 4px 10px; border-radius: 20px; border: 1px solid rgba(0, 128, 128, 0.2);">ECTN</span>
            </div>

            <div class="african-country-card">
              <span style="font-weight: 700; color: #0f172a; font-size: 0.9rem;"><i class="fas fa-map-marker-alt me-2" style="color: #008080;"></i> Sierra Leone</span>
              <span style="background: rgba(0, 128, 128, 0.1); color: #008080; font-weight: 800; font-size: 0.8rem; padding: 4px 10px; border-radius: 20px; border: 1px solid rgba(0, 128, 128, 0.2);">CTN</span>
            </div>

            <div class="african-country-card">
              <span style="font-weight: 700; color: #0f172a; font-size: 0.9rem;"><i class="fas fa-map-marker-alt me-2" style="color: #008080;"></i> South Sudan</span>
              <span style="background: rgba(0, 128, 128, 0.1); color: #008080; font-weight: 800; font-size: 0.8rem; padding: 4px 10px; border-radius: 20px; border: 1px solid rgba(0, 128, 128, 0.2);">ECTN</span>
            </div>

            <div class="african-country-card">
              <span style="font-weight: 700; color: #0f172a; font-size: 0.9rem;"><i class="fas fa-map-marker-alt me-2" style="color: #008080;"></i> Togo</span>
              <span style="background: rgba(0, 128, 128, 0.1); color: #008080; font-weight: 800; font-size: 0.8rem; padding: 4px 10px; border-radius: 20px; border: 1px solid rgba(0, 128, 128, 0.2);">ECTN</span>
            </div>

          </div>

          <div style="border-top: 1px solid #e2e8f0; padding-top: 15px; font-size: 0.85rem; color: #64748b; line-height: 1.5;">
            <i class="fas fa-info-circle text-primary me-1"></i> <strong>Critical Compliance Notice:</strong> Failure to produce validated loading/waiver certificates prior to vessel discharge can result in heavy customs fines and cargo release impoundments. Our dedicated custom experts oversee the complete application, document verification, and official issuance directly with authorized regulatory councils.
          </div>
        </div>

        <div class="min-faq-sec mt-5">
          <h3 class="mb-3">Customs FAQ</h3>
          <div class="min-faq-item">
            <div class="min-faq-header d-flex justify-content-between align-items-center">
              <span>What is a Let Export Order (LEO)?</span>
              <i class="fas fa-chevron-down faq-icon"></i>
            </div>
            <div class="min-faq-body mt-2">
              The LEO is the final customs clearance order certifying that the cargo has passed all inspections and can be loaded onto the departing vessel or aircraft.
            </div>
          </div>
        </div>

      </div>
    </div>
  </div>
</main>

<style>
  /* Page specific FAQ toggle */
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


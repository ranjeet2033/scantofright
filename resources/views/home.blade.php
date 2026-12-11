@extends('layouts.app')

@section('content')

<style>
    .home-pad { padding: 35px 40px; }
    .home-gap { gap: 50px; }
    .home-form-pad { padding: 45px; }
    .home-img { height: 420px; }
    
    @media (max-width: 768px) {
        .home-pad { padding: 25px 20px; }
        .home-gap { gap: 30px; }
        .home-form-pad { padding: 25px; }
        .home-img { height: 300px; }
    }
    @media (max-width: 576px) {
        .home-pad { padding: 20px 15px; }
        .home-gap { gap: 20px; }
        .home-form-pad { padding: 20px; }
        .home-img { height: 220px; }
        .home-pad h2 { font-size: 1.8rem !important; }
    }
</style>
<!-- Hero Section -->
<section class="hero">
    <div class="hero-content">
        <h1>Global Logistics,<br>Simplified.</h1>
        <p>Seamless end-to-end freight forwarding and supply chain solutions tailored for your business needs.</p>
        <a href="{{ route('public.quote') }}" class="btn-primary">Get a Quote</a>
    </div>
</section>

<!-- Supply Chain Solutions (Services) -->
<section class="services-section" id="services">
    <h2>Supply Chain Solutions</h2>
    <div class="services-grid">
        
        <!-- Air Freight -->
        <div class="service-card">
            <img src="{{ asset('images/air_freight.webp') }}" alt="Air Freight">
            <div class="service-card-body">
                <h3>Air Freight Forwarding</h3>
                <p>Fast, reliable air cargo solutions for your urgent global shipments.</p>
                <ul class="service-details-list">
                    <li>Express Air Freight</li>
                    <li>Standard Air Cargo</li>
                    <li>Air Charter Services</li>
                    <li>Door-to-Door Delivery</li>
                    <li>Airport-to-Airport Transit</li>
                </ul>
            </div>
        </div>
        
        <!-- Sea Freight -->
        <div class="service-card">
            <img src="{{ asset('images/sea_freight.webp') }}" alt="Sea Freight">
            <div class="service-card-body">
                <h3>Sea Freight Forwarding</h3>
                <p>Cost-effective ocean freight forwarding for large volume shipments.</p>
                <ul class="service-details-list">
                    <li>FCL (Full Container Load)</li>
                    <li>LCL (Less than Container Load)</li>
                    <li>Roll-on/Roll-off (RoRo)</li>
                    <li>Break Bulk Cargo Services</li>
                    <li>Port-to-Port Delivery</li>
                </ul>
            </div>
        </div>
        
        <!-- Ground Transport -->
        <div class="service-card">
            <img src="{{ asset('images/ground_transport.webp') }}" alt="Ground Distribution">
            <div class="service-card-body">
                <h3>Ground Distribution</h3>
                <p>Reliable road transport and distribution networks across India.</p>
                <ul class="service-details-list">
                    <li>FTL (Full Truckload) Transport</li>
                    <li>LTL (Less than Truckload) Shipping</li>
                    <li>Express Road Cargo</li>
                    <li>Temperature-Controlled Fleet</li>
                    <li>Secondary Distribution</li>
                </ul>
            </div>
        </div>
        
        <!-- Customs Clearance & Imports -->
        <div class="service-card">
            <img src="{{ asset('images/customs_clearance.webp') }}" alt="Customs Clearance & Imports">
            <div class="service-card-body">
                <h3>Customs & Import Services</h3>
                <p>Expert brokerage to navigate global trade regulations & inbound freight effortlessly.</p>
                <ul class="service-details-list">
                    <li><a href="{{ route('import-services') }}" style="color: #008080; font-weight: 700; text-decoration: none;">Import Services (Full Inbound) &rarr;</a></li>
                    <li><a href="{{ route('customs-brokerage') }}" style="color: inherit; text-decoration: none;">Customs Clearance & BoE Filing</a></li>
                    <li>Origin Supplier Pickup & Staging</li>
                    <li>Tariff Classification & Duty Calculation</li>
                    <li>Pan-India Inland Transportation</li>
                </ul>
            </div>
        </div>

        <!-- Warehousing & Distribution -->
        <div class="service-card">
            <img src="{{ asset('images/warehousing.webp') }}" alt="Warehousing & Distribution">
            <div class="service-card-body">
                <h3>Warehousing & 3PL Solutions</h3>
                <p>Secure storage and optimized inventory fulfillment centers for scale.</p>
                <ul class="service-details-list">
                    <li>Shared & Dedicated Storage</li>
                    <li>Inventory Management</li>
                    <li>Order Fulfillment (Pick & Pack)</li>
                    <li>Cross-Docking & Distribution</li>
                    <li>ONDC Network Integration</li>
                </ul>
            </div>
        </div>

        <!-- B2B Enterprise Logistics -->
        <div class="service-card">
            <img src="{{ asset('images/b2b_logistics.jpg') }}" alt="B2B Enterprise Logistics">
            <div class="service-card-body">
                <h3>B2B Enterprise Logistics</h3>
                <p>Customized distribution and supply chain services for large commercial operations.</p>
                <ul class="service-details-list">
                    <li>End-to-End Fleet Transport</li>
                    <li>Just-In-Time (JIT) Delivery</li>
                    <li>Dedicated Contract Carriage</li>
                    <li>High-Volume Networks</li>
                    <li>Custom SLA Support</li>
                </ul>
            </div>
        </div>

    </div>
</section>

<!-- Why Choose Us Section -->
<section class="home-pad" style="background-color: var(--secondary-color);">
    <div class="home-gap" style="max-width: 1200px; margin: 0 auto; display: flex; flex-wrap: wrap; align-items: center;">
        
        <!-- Left Column: Image -->
        <div style="flex: 1; min-width: 300px;">
            <img src="{{ asset('images/sea_freight.webp') }}" class="home-img" alt="Scan2Freight Global Logistics" style="width: 100%; border-radius: 8px; box-shadow: 0 10px 30px rgba(0,0,0,0.08); object-fit: cover;">
        </div>
        
        <!-- Right Column: Content -->
        <div style="flex: 1.2; min-width: 300px;">
            <h2 style="color: var(--text-color); font-size: 2.5rem; margin-bottom: 25px; text-align: left;">Why Choose Scan2Freight?</h2>
            <p style="color: var(--light-text); font-size: 1.1rem; margin-bottom: 35px; line-height: 1.6;">
                At Scan2Freight, we connect commerce globally with integrated logistics infrastructure. We simplify your shipping operations using secure logistics, digital tracking, and customized service agreements.
            </p>
            
            <!-- Benefit 1 -->
            <div style="display: flex; gap: 20px; margin-bottom: 25px; align-items: flex-start;">
                <div style="background-color: var(--white); color: var(--accent); width: 55px; height: 55px; border-radius: 8px; display: flex; align-items: center; justify-content: center; font-size: 1.6rem; box-shadow: 0 4px 10px rgba(0,0,0,0.03); flex-shrink: 0;">
                    <i class="fas fa-globe-americas"></i>
                </div>
                <div>
                    <h4 style="color: var(--text-color); font-size: 1.2rem; margin: 0 0 6px 0;">Global Coverage</h4>
                    <p style="color: var(--light-text); margin: 0; line-height: 1.5; font-size: 0.95rem;">Extensive shipping network with dedicated global logistics partners worldwide.</p>
                </div>
            </div>

            <!-- Benefit 2 -->
            <div style="display: flex; gap: 20px; margin-bottom: 25px; align-items: flex-start;">
                <div style="background-color: var(--white); color: var(--accent); width: 55px; height: 55px; border-radius: 8px; display: flex; align-items: center; justify-content: center; font-size: 1.6rem; box-shadow: 0 4px 10px rgba(0,0,0,0.03); flex-shrink: 0;">
                    <i class="fas fa-stopwatch"></i>
                </div>
                <div>
                    <h4 style="color: var(--text-color); font-size: 1.2rem; margin: 0 0 6px 0;">Fast & Reliable</h4>
                    <p style="color: var(--light-text); margin: 0; line-height: 1.5; font-size: 0.95rem;">Consistent, secure transport transit across air, sea, and road freight networks.</p>
                </div>
            </div>

            <!-- Benefit 3 -->
            <div style="display: flex; gap: 20px; align-items: flex-start;">
                <div style="background-color: var(--white); color: var(--accent); width: 55px; height: 55px; border-radius: 8px; display: flex; align-items: center; justify-content: center; font-size: 1.6rem; box-shadow: 0 4px 10px rgba(0,0,0,0.03); flex-shrink: 0;">
                    <i class="fas fa-headset"></i>
                </div>
                <div>
                    <h4 style="color: var(--text-color); font-size: 1.2rem; margin: 0 0 6px 0;">24/7 Support</h4>
                    <p style="color: var(--light-text); margin: 0; line-height: 1.5; font-size: 0.95rem;">Our dedicated tracking and support team is always available to assist you.</p>
                </div>
            </div>
        </div>
        
    </div>
</section>

<!-- Global Network Hubs (Ports, Airports, & Countries Served) -->
<section class="home-pad" style="background-color: var(--white); text-align: center; border-top: 1px solid #e2e8f0; border-bottom: 1px solid #e2e8f0;">
    <h2 style="color: var(--text-color); font-size: 2.5rem; margin-bottom: 20px;">Global Transit Hubs & Port Networks</h2>
    <p style="color: var(--light-text); font-size: 1.1rem; max-width: 800px; margin: 0 auto 50px auto;">
        We connect international markets through our active transshipment hubs, deep-water ports, and major airports. Explore our key corridors below, or search our <a href="{{ route('public.network') }}" style="color: var(--accent); font-weight: 700; text-decoration: underline;">Full Port & Airport Directory</a>.
    </p>


    <div style="display: grid; grid-template-columns: repeat(auto-fit, minmax(320px, 1fr)); gap: 30px; max-width: 1200px; margin: 0 auto; text-align: left;">
        
        <!-- Ports Card -->
        <div style="background: #f8fafc; padding: 35px; border-radius: 12px; border: 1px solid #e2e8f0; box-shadow: 0 4px 10px rgba(0,0,0,0.02);">
            <div style="color: var(--accent); font-size: 2.2rem; margin-bottom: 20px;"><i class="fas fa-ship"></i></div>
            <h3 style="color: var(--text-color); font-size: 1.4rem; margin-bottom: 15px; font-weight: 700;">Coastal Seaports Gateway</h3>
            <p style="color: var(--light-text); font-size: 0.95rem; line-height: 1.6; margin-bottom: 15px;">
                Direct cargo consolidation, container handling, and customs staging at the world's primary seaports:
            </p>
            <ul style="padding-left: 20px; color: var(--light-text); font-size: 0.9rem; line-height: 1.7;">
                <li><strong>Port of Durban (ZA):</strong> Primary gateway container staging for South Africa &amp; landlocked corridors.</li>
                <li><strong>Port of Beira (MZ):</strong> Central corridor access gate for Zimbabwe and Malawi.</li>
                <li><strong>Port of Mombasa (KE):</strong> East African gateway feeding the Mombasa-Kampala corridor.</li>
                <li><strong>Port of Tianjin (CN):</strong> Deepwater interface dispatching sea-to-rail block trains to Mongolia.</li>
                <li><strong>Port of Shanghai (CN):</strong> Global logistics port dispatching daily liner cargo services.</li>
                <li><strong>Port of Rotterdam (NL):</strong> Major European container port handling bulk ocean transits.</li>
                <li><strong>Port of Singapore (SG):</strong> Prime transshipment hub connecting Asia-Pacific trade loops.</li>
            </ul>
        </div>

        <!-- Airports Card -->
        <div style="background: #f8fafc; padding: 35px; border-radius: 12px; border: 1px solid #e2e8f0; box-shadow: 0 4px 10px rgba(0,0,0,0.02);">
            <div style="color: var(--accent); font-size: 2.2rem; margin-bottom: 20px;"><i class="fas fa-plane"></i></div>
            <h3 style="color: var(--text-color); font-size: 1.4rem; margin-bottom: 15px; font-weight: 700;">Air Cargo Transshipment Hubs</h3>
            <p style="color: var(--light-text); font-size: 0.95rem; line-height: 1.6; margin-bottom: 15px;">
                Rapid consolidation, customs filing, and priority freighter bookings at main international airports:
            </p>
            <ul style="padding-left: 20px; color: var(--light-text); font-size: 0.9rem; line-height: 1.7;">
                <li><strong>O.R. Tambo International (JNB):</strong> The primary freight routing airport for Southern Africa.</li>
                <li><strong>Chinggis Khaan International (UBN):</strong> Mongolia's modern cargo gateway.</li>
                <li><strong>Seoul Incheon (ICN) &amp; Beijing (PEK):</strong> Major East Asian transshipment hubs.</li>
                <li><strong>Entebbe (EBB) &amp; Kigali (KGL):</strong> Central African hubs for cold-chain vaccines and commerce.</li>
                <li><strong>Frankfurt Airport (FRA):</strong> Europe's largest cargo hub with specialized pharma hubs.</li>
                <li><strong>Heathrow Airport (LHR):</strong> Transatlantic air parcel sorting and express courier gateway.</li>
                <li><strong>Dubai Al Maktoum (DWC):</strong> Sea-Air transshipment bridge linking Asia to Europe.</li>
            </ul>
        </div>

        <!-- Countries Card -->
        <div style="background: #f8fafc; padding: 35px; border-radius: 12px; border: 1px solid #e2e8f0; box-shadow: 0 4px 10px rgba(0,0,0,0.02);">
            <div style="color: var(--accent); font-size: 2.2rem; margin-bottom: 20px;"><i class="fas fa-globe"></i></div>
            <h3 style="color: var(--text-color); font-size: 1.4rem; margin-bottom: 15px; font-weight: 700;">Global Regions &amp; Corridors</h3>
            <p style="color: var(--light-text); font-size: 0.95rem; line-height: 1.6; margin-bottom: 15px;">
                Overland corridors and customs bond coverage spanning landlocked countries and trade blocks:
            </p>
            <ul style="padding-left: 20px; color: var(--light-text); font-size: 0.9rem; line-height: 1.7;">
                <li><strong>SADC Region (Southern Africa):</strong> Transit bonds for Zambia, Zimbabwe, Malawi, and Botswana.</li>
                <li><strong>EAC Network (East Africa):</strong> Seamless cross-border shipping to Uganda, Rwanda, and DRC.</li>
                <li><strong>Central East Asia:</strong> Rail transshipments connecting China and landlocked Mongolia.</li>
                <li><strong>Domestic India:</strong> Bonded trucking lanes connecting Ludhiana to major coastal seaports.</li>
                <li><strong>European Union Network:</strong> Bonded trailer transit lines linking Rotterdam, Hamburg, and beyond.</li>
                <li><strong>Middle East GCC Corridors:</strong> Cross-border trucking loops linking UAE, Saudi Arabia, and Oman.</li>
                <li><strong>North American Trade:</strong> Border clearance corridors between USA and Canada.</li>
            </ul>
        </div>

    </div>
</section>

<!-- Global Transit Hubs & Port Networks -->
<!-- <section class="home-pad" style="background-color: #f8fafc; text-align: center; border-bottom: 1px solid #e2e8f0;">
    <div style="max-width: 1200px; margin: 0 auto;">
        <h2 style="color: var(--text-color); font-size: 2.5rem; margin-bottom: 20px;">Country-wise Port &amp; Airport Directory</h2>
        <p style="color: var(--light-text); font-size: 1.1rem; max-width: 800px; margin: 0 auto 40px auto;">
            Access direct shipping lanes and transit clearance services across our primary network countries:
        </p>

        <div style="background: #ffffff; border-radius: 12px; border: 1px solid #e2e8f0; box-shadow: 0 4px 12px rgba(0,0,0,0.03); overflow-x: auto;">
            <table style="width: 100%; border-collapse: collapse; text-align: left; min-width: 700px;">
                <thead>
                    <tr style="background: #004d4d; color: #ffffff;">
                        <th style="padding: 15px 20px; font-weight: 700; font-size: 0.95rem; font-family: 'Outfit', sans-serif;">Country</th>
                        <th style="padding: 15px 20px; font-weight: 700; font-size: 0.95rem; font-family: 'Outfit', sans-serif;">Primary Seaport (Code)</th>
                        <th style="padding: 15px 20px; font-weight: 700; font-size: 0.95rem; font-family: 'Outfit', sans-serif;">Primary Airport Hub (Code)</th>
                        <th style="padding: 15px 20px; font-weight: 700; font-size: 0.95rem; font-family: 'Outfit', sans-serif;">Logistics Services Offered</th>
                    </tr>
                </thead>
                <tbody id="directoryTableBody">
                    <tr class="dir-row" style="border-bottom: 1px solid #f1f5f9;">
                        <td style="padding: 15px 20px; font-weight: 700; color: #008080;">United States</td>
                        <td style="padding: 15px 20px; color: #334155;"><i class="fas fa-ship" style="margin-right: 8px; color: #e15f41;"></i> Port of Los Angeles (LAX)</td>
                        <td style="padding: 15px 20px; color: #334155;"><i class="fas fa-plane" style="margin-right: 8px; color: #0d52a1;"></i> John F. Kennedy Int'l (JFK)</td>
                        <td style="padding: 15px 20px; font-size: 0.85rem; color: #64748b;">FCL/LCL shipping, Customs Clearing, Express Parcels</td>
                    </tr>
                    <tr class="dir-row" style="border-bottom: 1px solid #f1f5f9; background: #f8fafc;">
                        <td style="padding: 15px 20px; font-weight: 700; color: #008080;">United Kingdom</td>
                        <td style="padding: 15px 20px; color: #334155;"><i class="fas fa-ship" style="margin-right: 8px; color: #e15f41;"></i> Port of London (LON)</td>
                        <td style="padding: 15px 20px; color: #334155;"><i class="fas fa-plane" style="margin-right: 8px; color: #0d52a1;"></i> Heathrow Airport (LHR)</td>
                        <td style="padding: 15px 20px; font-size: 0.85rem; color: #64748b;">Daily airline staging, DDP Clearances, E-commerce sorting</td>
                    </tr>
                    <tr class="dir-row" style="border-bottom: 1px solid #f1f5f9;">
                        <td style="padding: 15px 20px; font-weight: 700; color: #008080;">Germany</td>
                        <td style="padding: 15px 20px; color: #334155;"><i class="fas fa-ship" style="margin-right: 8px; color: #e15f41;"></i> Port of Hamburg (HAM)</td>
                        <td style="padding: 15px 20px; color: #334155;"><i class="fas fa-plane" style="margin-right: 8px; color: #0d52a1;"></i> Frankfurt Airport (FRA)</td>
                        <td style="padding: 15px 20px; font-size: 0.85rem; color: #64748b;">Pharma-grade cold chain, heavy industrial cargo, warehousing</td>
                    </tr>
                    <tr class="dir-row" style="border-bottom: 1px solid #f1f5f9; background: #f8fafc;">
                        <td style="padding: 15px 20px; font-weight: 700; color: #008080;">China</td>
                        <td style="padding: 15px 20px; color: #334155;"><i class="fas fa-ship" style="margin-right: 8px; color: #e15f41;"></i> Port of Shanghai (SHA)</td>
                        <td style="padding: 15px 20px; color: #334155;"><i class="fas fa-plane" style="margin-right: 8px; color: #0d52a1;"></i> Beijing Capital (PEK)</td>
                        <td style="padding: 15px 20px; font-size: 0.85rem; color: #64748b;">High-volume ocean consolidations, factory pick-ups, raw materials</td>
                    </tr>
                    <tr class="dir-row" style="border-bottom: 1px solid #f1f5f9;">
                        <td style="padding: 15px 20px; font-weight: 700; color: #008080;">Singapore</td>
                        <td style="padding: 15px 20px; color: #334155;"><i class="fas fa-ship" style="margin-right: 8px; color: #e15f41;"></i> Port of Singapore (SGP)</td>
                        <td style="padding: 15px 20px; color: #334155;"><i class="fas fa-plane" style="margin-right: 8px; color: #0d52a1;"></i> Changi Airport (SIN)</td>
                        <td style="padding: 15px 20px; font-size: 0.85rem; color: #64748b;">Maritime transshipments, express air hubs, duty-free storage</td>
                    </tr>
                    <tr class="dir-row" style="border-bottom: 1px solid #f1f5f9; background: #f8fafc;">
                        <td style="padding: 15px 20px; font-weight: 700; color: #008080;">South Africa</td>
                        <td style="padding: 15px 20px; color: #334155;"><i class="fas fa-ship" style="margin-right: 8px; color: #e15f41;"></i> Port of Durban (DUR)</td>
                        <td style="padding: 15px 20px; color: #334155;"><i class="fas fa-plane" style="margin-right: 8px; color: #0d52a1;"></i> O.R. Tambo Int'l (JNB)</td>
                        <td style="padding: 15px 20px; font-size: 0.85rem; color: #64748b;">Cross-border transit bonds, multi-axle heavy haulage, mining staging</td>
                    </tr>
                    <tr class="dir-row" style="border-bottom: 1px solid #f1f5f9;">
                        <td style="padding: 15px 20px; font-weight: 700; color: #008080;">Kenya</td>
                        <td style="padding: 15px 20px; color: #334155;"><i class="fas fa-ship" style="margin-right: 8px; color: #e15f41;"></i> Port of Mombasa (MBA)</td>
                        <td style="padding: 15px 20px; color: #334155;"><i class="fas fa-plane" style="margin-right: 8px; color: #0d52a1;"></i> Jomo Kenyatta (NBO)</td>
                        <td style="padding: 15px 20px; font-size: 0.85rem; color: #64748b;">Northern Corridor truck dispatches, custom clearances, LCL consol</td>
                    </tr>
                    <tr class="dir-row" style="border-bottom: 1px solid #f1f5f9; background: #f8fafc;">
                        <td style="padding: 15px 20px; font-weight: 700; color: #008080;">Mongolia</td>
                        <td style="padding: 15px 20px; color: #334155;"><i class="fas fa-ship" style="margin-right: 8px; color: #e15f41;"></i> Ulaanbaatar Dry Port</td>
                        <td style="padding: 15px 20px; color: #334155;"><i class="fas fa-plane" style="margin-right: 8px; color: #0d52a1;"></i> Chinggis Khaan (UBN)</td>
                        <td style="padding: 15px 20px; font-size: 0.85rem; color: #64748b;">Sea-to-rail block trains, gauge transitions, customs audits</td>
                    </tr>
                    <tr class="dir-row" style="border-bottom: 1px solid #f1f5f9;">
                        <td style="padding: 15px 20px; font-weight: 700; color: #008080;">Japan</td>
                        <td style="padding: 15px 20px; color: #334155;"><i class="fas fa-ship" style="margin-right: 8px; color: #e15f41;"></i> Port of Tokyo (TYO)</td>
                        <td style="padding: 15px 20px; color: #334155;"><i class="fas fa-plane" style="margin-right: 8px; color: #0d52a1;"></i> Haneda Airport (HND)</td>
                        <td style="padding: 15px 20px; font-size: 0.85rem; color: #64748b;">High-tech cargo routing, auto components, express door delivery</td>
                    </tr>
                    <tr class="dir-row" style="border-bottom: 1px solid #f1f5f9; background: #f8fafc;">
                        <td style="padding: 15px 20px; font-weight: 700; color: #008080;">Netherlands</td>
                        <td style="padding: 15px 20px; color: #334155;"><i class="fas fa-ship" style="margin-right: 8px; color: #e15f41;"></i> Port of Rotterdam (RTM)</td>
                        <td style="padding: 15px 20px; color: #334155;"><i class="fas fa-plane" style="margin-right: 8px; color: #0d52a1;"></i> Schiphol Airport (AMS)</td>
                        <td style="padding: 15px 20px; font-size: 0.85rem; color: #64748b;">EU border bonds, bulk container distributions, freight staging</td>
                    </tr>
                    <tr class="dir-row" style="border-bottom: 1px solid #f1f5f9;">
                        <td style="padding: 15px 20px; font-weight: 700; color: #008080;">India</td>
                        <td style="padding: 15px 20px; color: #334155;"><i class="fas fa-ship" style="margin-right: 8px; color: #e15f41;"></i> Nhava Sheva (JNPT) / Mundra</td>
                        <td style="padding: 15px 20px; color: #334155;"><i class="fas fa-plane" style="margin-right: 8px; color: #0d52a1;"></i> Indira Gandhi Int'l (DEL)</td>
                        <td style="padding: 15px 20px; font-size: 0.85rem; color: #64748b;">Domestic logistics park consolidation, customs clearance, bonded carriage</td>
                    </tr>
                    <tr class="dir-row" style="border-bottom: 1px solid #f1f5f9; background: #f8fafc;">
                        <td style="padding: 15px 20px; font-weight: 700; color: #008080;">UAE</td>
                        <td style="padding: 15px 20px; color: #334155;"><i class="fas fa-ship" style="margin-right: 8px; color: #e15f41;"></i> Port of Jebel Ali (JEA)</td>
                        <td style="padding: 15px 20px; color: #334155;"><i class="fas fa-plane" style="margin-right: 8px; color: #0d52a1;"></i> Dubai International (DXB)</td>
                        <td style="padding: 15px 20px; font-size: 0.85rem; color: #64748b;">Sea-Air multimodal bridging, GCC trucking network, free-zone logs</td>
                    </tr>
                </tbody>
            </table>
        </div>

        <div style="margin-top: 35px;">
            <a href="{{ route('public.network') }}" class="btn-primary" style="display: inline-block; padding: 15px 35px; font-weight: 700; text-decoration: none; border-radius: 5px;">
                <i class="fas fa-search-location" style="margin-right: 8px;"></i> View Full Port & Airport Directory (600+ Locations)
            </a>
        </div>
    </div>
</section> -->


<script>
    function filterDirectory() {
        const input = document.getElementById("directorySearch");
        const filter = input.value.toUpperCase();
        const rows = document.querySelectorAll(".dir-row");

        rows.forEach(row => {
            const text = row.textContent || row.innerText;
            if (text.toUpperCase().indexOf(filter) > -1) {
                row.style.display = "";
            } else {
                row.style.display = "none";
            }
        });
    }
</script>

<!-- Industries We Serve Section -->
<section class="home-pad" style="background-color: var(--white); text-align: center;">
    <h2 style="color: var(--text-color); font-size: 2.5rem; margin-bottom: 20px;">Industries We Serve</h2>
    <p style="color: var(--light-text); font-size: 1.1rem; max-width: 700px; margin: 0 auto 50px auto;">We provide specialized logistics solutions tailored to the unique demands of diverse industries.</p>
    
    <div style="display: flex; justify-content: center; flex-wrap: wrap; gap: 30px; max-width: 1200px; margin: 0 auto;">
        <div style="flex: 1; min-width: 220px; background: var(--secondary-color); padding: 30px 20px; border-radius: 8px; border-top: 4px solid var(--primary-color);">
            <i class="fas fa-microchip" style="font-size: 2.5rem; color: var(--accent); margin-bottom: 15px;"></i>
            <h4 style="color: var(--text-color); font-size: 1.2rem; margin-bottom: 10px;">High-Tech & Electronics</h4>
            <p style="color: var(--light-text); font-size: 0.9rem; line-height: 1.5;">Secure, temperature-sensitive transit and warehouse inventory management for high-value components.</p>
        </div>
        <div style="flex: 1; min-width: 220px; background: var(--secondary-color); padding: 30px 20px; border-radius: 8px; border-top: 4px solid var(--primary-color);">
            <i class="fas fa-heartbeat" style="font-size: 2.5rem; color: var(--accent); margin-bottom: 15px;"></i>
            <h4 style="color: var(--text-color); font-size: 1.2rem; margin-bottom: 10px;">Healthcare & Pharma</h4>
            <p style="color: var(--light-text); font-size: 0.9rem; line-height: 1.5;">GDP-compliant temperature-controlled logistics for pharmaceuticals, vaccines, and medical devices.</p>
        </div>
        <div style="flex: 1; min-width: 220px; background: var(--secondary-color); padding: 30px 20px; border-radius: 8px; border-top: 4px solid var(--primary-color);">
            <i class="fas fa-car" style="font-size: 2.5rem; color: var(--accent); margin-bottom: 15px;"></i>
            <h4 style="color: var(--text-color); font-size: 1.2rem; margin-bottom: 10px;">Automotive Supply Chain</h4>
            <p style="color: var(--light-text); font-size: 0.9rem; line-height: 1.5;">Just-in-time delivery of parts and components to assembly lines to keep production running smoothly.</p>
        </div>
        <div style="flex: 1; min-width: 220px; background: var(--secondary-color); padding: 30px 20px; border-radius: 8px; border-top: 4px solid var(--primary-color);">
            <i class="fas fa-tshirt" style="font-size: 2.5rem; color: var(--accent); margin-bottom: 15px;"></i>
            <h4 style="color: var(--text-color); font-size: 1.2rem; margin-bottom: 10px;">Retail & Fashion</h4>
            <p style="color: var(--light-text); font-size: 0.9rem; line-height: 1.5;">Omnichannel fulfillment, inventory distribution, and rapid global supply restocking solutions.</p>
        </div>
    </div>
</section>


<!-- Sustainability Banner -->
<section class="sustainability-banner">
    <div class="sustainability-content">
        <h2>Explore our vision for sustainable logistics</h2>
        <p>Committed to reducing our carbon footprint and innovating eco-friendly supply chain operations for a greener tomorrow.</p>
        <a href="{{ route('about') }}" class="btn-primary" style="margin-top: 20px; display: inline-block;">Learn More</a>
    </div>
</section>

<!-- Global Solutions -->
<section class="global-solutions">
    <h2>Global Solutions</h2>
    <div class="solutions-grid">
        <div class="solution-item">
            <i class="fas fa-route"></i>
            <span>Global Reach</span>
        </div>
        <div class="solution-item">
            <i class="fas fa-boxes"></i>
            <span>3PL Services</span>
        </div>
        <div class="solution-item">
            <i class="fas fa-dolly-flatbed"></i>
            <span>Warehousing</span>
        </div>
        <div class="solution-item">
            <i class="fas fa-user-shield"></i>
            <span>Cargo Insurance</span>
        </div>
        <div class="solution-item">
            <i class="fas fa-project-diagram"></i>
            <span>Supply Chain Tech</span>
        </div>
        <div class="solution-item">
            <i class="fas fa-users-cog"></i>
            <span>Consulting</span>
        </div>
    </div>
</section>

<!-- Global Shipping Network Map -->
<section class="home-pad" style="background-color: var(--secondary-color); text-align: center;">
    <h2 style="color: var(--text-color); font-size: 2.5rem; margin-bottom: 20px;">Our Global Shipping Network</h2>
    <p style="color: var(--light-text); font-size: 1.1rem; max-width: 700px; margin: 0 auto 40px auto;">Connecting commerce globally with reliable, secure, and fully trackable international transit routes.</p>
    
    <div style="max-width: 1000px; margin: 0 auto; background: var(--white); padding: 20px; border-radius: 8px; box-shadow: 0 5px 15px rgba(0,0,0,0.05);">
        <img src="{{ asset('images/international_map.webp') }}" alt="Scan2Freight Global Shipping Routes Map" style="width: 100%; height: auto; border-radius: 4px; display: block;">
    </div>
</section>

<!-- Contact Us Details Section -->
<section id="contact-details" class="home-pad" style="background-color: var(--white);">
    <div class="home-gap" style="max-width: 1200px; margin: 0 auto; display: flex; flex-wrap: wrap;">
        
        <!-- Details Column -->
        <div style="flex: 1; min-width: 300px;">
            <h2 style="color: var(--text-color); font-size: 2.5rem; margin-bottom: 20px;">Contact Us</h2>
            <p style="color: var(--light-text); line-height: 1.6; margin-bottom: 35px; font-size: 1.1rem;">
                Need to book a shipment, inquire about our rates, or discuss partnership opportunities? Get in touch with our team of logistics experts.
            </p>
            
            <!-- Address -->
            <div style="margin-bottom: 30px; display: flex; gap: 20px; align-items: flex-start;">
                <div style="background-color: var(--secondary-color); color: var(--accent); width: 50px; height: 50px; border-radius: 50%; display: flex; align-items: center; justify-content: center; font-size: 1.3rem; flex-shrink: 0;">
                    <i class="fas fa-map-marked-alt"></i>
                </div>
                <div>
                    <h4 style="color: var(--text-color); font-size: 1.2rem; margin: 0 0 5px 0;">Corporate Headquarters</h4>
                    <p style="color: var(--light-text); margin: 0; line-height: 1.5; font-size: 0.95rem;">
                        NEAR LOGISTIC PARK,<br>LUDHIANA<br><small style="font-style: italic;">(serving all over India through agency network)</small>
                    </p>
                </div>
            </div>

            <!-- Phones -->
            <div style="margin-bottom: 30px; display: flex; gap: 20px; align-items: flex-start;">
                <div style="background-color: var(--secondary-color); color: var(--accent); width: 50px; height: 50px; border-radius: 50%; display: flex; align-items: center; justify-content: center; font-size: 1.3rem; flex-shrink: 0;">
                    <i class="fas fa-phone-alt"></i>
                </div>
                <div>
                    <h4 style="color: var(--text-color); font-size: 1.2rem; margin: 0 0 5px 0;">Phone / WhatsApp</h4>
                    <p style="color: var(--light-text); margin: 0; line-height: 1.5; font-size: 0.95rem;">
                        +91-8847229778 <br><small style="opacity: 0.8;">(Available 24/7 for Tracking)</small>
                    </p>
                </div>
            </div>

            <!-- Emails -->
            <div style="margin-bottom: 40px; display: flex; gap: 20px; align-items: flex-start;">
                <div style="background-color: var(--secondary-color); color: var(--accent); width: 50px; height: 50px; border-radius: 50%; display: flex; align-items: center; justify-content: center; font-size: 1.3rem; flex-shrink: 0;">
                    <i class="fas fa-envelope"></i>
                </div>
                <div>
                    <h4 style="color: var(--text-color); font-size: 1.2rem; margin: 0 0 5px 0;">Email Addresses</h4>
                    <p style="color: var(--light-text); margin: 0; line-height: 1.5; font-size: 0.95rem;">
                        admin@scan2freight.com<br>sales@scan2freight.com<br>info@scan2freight.com <br><small style="opacity: 0.8;">(Replies within 1 hour)</small>
                    </p>
                </div>
            </div>
            
            <!-- Social Icons -->
            <div>
                <h4 style="color: var(--text-color); font-size: 1.1rem; margin-bottom: 15px;">Connect with Us</h4>
                <div style="display: flex; gap: 15px;">
                    <a href="#" style="background: var(--primary-color); color: white; width: 40px; height: 40px; border-radius: 50%; display: flex; align-items: center; justify-content: center; transition: all 0.3s;" onmouseover="this.style.background='var(--accent)'" onmouseout="this.style.background='var(--primary-color)'"><i class="fab fa-facebook-f"></i></a>
                    <a href="#" style="background: var(--primary-color); color: white; width: 40px; height: 40px; border-radius: 50%; display: flex; align-items: center; justify-content: center; transition: all 0.3s;" onmouseover="this.style.background='var(--accent)'" onmouseout="this.style.background='var(--primary-color)'"><i class="fab fa-twitter"></i></a>
                    <a href="#" style="background: var(--primary-color); color: white; width: 40px; height: 40px; border-radius: 50%; display: flex; align-items: center; justify-content: center; transition: all 0.3s;" onmouseover="this.style.background='var(--accent)'" onmouseout="this.style.background='var(--primary-color)'"><i class="fab fa-linkedin-in"></i></a>
                    <a href="#" style="background: var(--primary-color); color: white; width: 40px; height: 40px; border-radius: 50%; display: flex; align-items: center; justify-content: center; transition: all 0.3s;" onmouseover="this.style.background='var(--accent)'" onmouseout="this.style.background='var(--primary-color)'"><i class="fab fa-youtube"></i></a>
                </div>
            </div>

        </div>

        <!-- Form Column -->
        <div class="home-form-pad" style="flex: 1.2; min-width: 300px; background-color: var(--secondary-color); border-radius: 8px;">
            <h3 style="color: var(--text-color); font-size: 1.8rem; margin-bottom: 25px;">Send Us a Message</h3>
            <form action="#" method="POST">
                <div style="display: flex; gap: 20px; margin-bottom: 20px; flex-wrap: wrap;">
                    <input type="text" placeholder="Your Name" required style="flex: 1; min-width: 200px; padding: 15px; border: 1px solid #ddd; border-radius: 4px; font-family: inherit; font-size: 0.95rem;">
                    <input type="email" placeholder="Email Address" required style="flex: 1; min-width: 200px; padding: 15px; border: 1px solid #ddd; border-radius: 4px; font-family: inherit; font-size: 0.95rem;">
                </div>
                <input type="text" placeholder="AWB / Tracking Number (Optional)" style="width: 100%; padding: 15px; margin-bottom: 20px; border: 1px solid #ddd; border-radius: 4px; font-family: inherit; font-size: 0.95rem; box-sizing: border-box;">
                <input type="text" placeholder="Subject" style="width: 100%; padding: 15px; margin-bottom: 20px; border: 1px solid #ddd; border-radius: 4px; font-family: inherit; font-size: 0.95rem; box-sizing: border-box;">
                <textarea placeholder="Your Message..." rows="5" required style="width: 100%; padding: 15px; margin-bottom: 25px; border: 1px solid #ddd; border-radius: 4px; font-family: inherit; font-size: 0.95rem; box-sizing: border-box; resize: vertical;"></textarea>
                <button type="submit" class="btn-primary" style="width: 100%; border: none; cursor: pointer; padding: 15px; font-size: 1rem;">Submit Inquiry</button>
            </form>
        </div>

    </div>
</section>

@endsection


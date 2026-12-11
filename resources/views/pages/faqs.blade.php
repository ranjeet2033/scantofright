@extends('layouts.app')

@section('content')
<style>
    /* Scoped CSS styling for FAQs page */
    :root {
        --faq-primary: var(--brand-secondary);
        --faq-accent: var(--brand-primary);
        --faq-bg-light: #f8fafc;
        --faq-text-dark: #008080;
        --faq-text-muted: #64748b;
        --faq-transition: all 0.3s cubic-bezier(0.4, 0, 0.2, 1);
        --faq-shadow-sm: 0 2px 8px rgba(14, 44, 83, 0.05);
        --faq-shadow-md: 0 10px 30px -5px rgba(14, 44, 83, 0.08);
        --faq-shadow-lg: 0 20px 40px -10px rgba(14, 44, 83, 0.12);
        --faq-radius-sm: 8px;
        --faq-radius-md: 16px;
        --faq-radius-lg: 24px;
    }

    .faq-body {
        font-family: 'Outfit', sans-serif;
        color: var(--faq-text-dark);
        background-color: #ffffff;
        overflow-x: hidden;
    }

    /* Hero section styles */
    .faq-hero {
        position: relative;
        padding: 120px 0 100px 0;
        color: white;
        text-align: center;
        background: linear-gradient(135deg, var(--brand-secondary) 0%, #004d4d 100%);
        overflow: hidden;
    }

    .faq-hero::before {
        content: '';
        position: absolute;
        width: 400px;
        height: 400px;
        border-radius: 50%;
        background: radial-gradient(circle, rgba(225, 95, 65, 0.08) 0%, transparent 70%);
        top: -100px;
        right: -100px;
        z-index: 0;
    }

    .faq-hero-content {
        position: relative;
        z-index: 2;
        max-width: 800px;
        margin: 0 auto;
        padding: 0 20px;
    }

    .faq-hero-badge {
        display: inline-block;
        background: rgba(225, 95, 65, 0.1);
        border: 1px solid rgba(225, 95, 65, 0.2);
        color: var(--faq-accent);
        padding: 6px 18px;
        border-radius: 30px;
        font-size: 0.85rem;
        font-weight: 700;
        text-transform: uppercase;
        letter-spacing: 1.5px;
        margin-bottom: 20px;
    }

    .faq-hero h1 {
        font-size: 3.5rem;
        font-weight: 900;
        line-height: 1.15;
        margin-bottom: 20px;
        letter-spacing: -1px;
    }

    .faq-hero h1 span {
        color: var(--faq-accent);
    }

    .faq-hero p {
        font-size: 1.15rem;
        color: rgba(255, 255, 255, 0.8);
        line-height: 1.6;
        margin-bottom: 30px;
    }

    /* FAQ Search Bar */
    .faq-search-wrapper {
        position: relative;
        max-width: 600px;
        margin: 0 auto;
    }

    .faq-search-input {
        width: 100%;
        padding: 16px 25px 16px 55px;
        background: #ffffff;
        border: 1px solid rgba(14, 44, 83, 0.15);
        border-radius: 50px;
        color: var(--faq-text-dark);
        font-size: 1.05rem;
        font-weight: 600;
        outline: none;
        box-shadow: var(--faq-shadow-md);
        transition: var(--faq-transition);
    }

    .faq-search-input:focus {
        border-color: var(--faq-accent);
        box-shadow: 0 0 0 3px rgba(225, 95, 65, 0.15);
    }

    .faq-search-icon {
        position: absolute;
        left: 22px;
        top: 50%;
        transform: translateY(-50%);
        font-size: 1.2rem;
        color: var(--faq-text-muted);
    }

    /* Categories Tabs Left */
    .faq-category-nav {
        display: flex;
        flex-direction: column;
        gap: 10px;
    }

    .faq-category-btn {
        background: transparent;
        border: 1px solid rgba(14, 44, 83, 0.06);
        color: var(--faq-text-dark);
        padding: 16px 24px;
        font-size: 1rem;
        font-weight: 750;
        border-radius: var(--faq-radius-sm);
        cursor: pointer;
        transition: var(--faq-transition);
        text-align: left;
        display: flex;
        align-items: center;
        justify-content: space-between;
        box-shadow: var(--faq-shadow-sm);
    }

    .faq-category-btn.active {
        color: #ffffff;
        background: var(--faq-primary);
        border-color: var(--faq-primary);
        box-shadow: var(--faq-shadow-md);
    }

    .faq-category-btn.active i {
        color: var(--faq-accent);
    }

    /* Accordion FAQ list */
    .faq-card {
        background: #ffffff;
        border: 1px solid rgba(14, 44, 83, 0.08);
        border-radius: var(--faq-radius-sm) !important;
        margin-bottom: 15px;
        overflow: hidden;
        transition: var(--faq-transition);
        box-shadow: var(--faq-shadow-sm);
    }

    .faq-header-btn {
        width: 100%;
        background: transparent;
        border: none;
        padding: 22px 25px;
        text-align: left;
        font-size: 1.1rem;
        font-weight: 750;
        color: var(--faq-primary);
        display: flex;
        justify-content: space-between;
        align-items: center;
        cursor: pointer;
        outline: none;
    }

    .faq-header-btn i {
        color: var(--faq-accent);
        transition: transform 0.3s ease;
    }

    .faq-header-btn.open {
        color: var(--faq-accent);
        border-bottom: 1px dashed rgba(14, 44, 83, 0.08);
    }

    .faq-header-btn.open i {
        transform: rotate(180deg);
    }

    .faq-body-content {
        max-height: 0;
        overflow: hidden;
        transition: max-height 0.35s cubic-bezier(0.4, 0, 0.2, 1);
        background: var(--faq-bg-light);
    }

    .faq-body-inner {
        padding: 22px 25px;
        color: var(--faq-text-muted);
        font-size: 0.98rem;
        line-height: 1.6;
    }

    /* Sidebar info */
    .faq-sidebar-info {
        background: var(--faq-bg-light);
        border: 1px solid rgba(14, 44, 83, 0.06);
        border-radius: var(--faq-radius-md);
        padding: 30px;
        margin-top: 30px;
        text-align: center;
    }

    .faq-sidebar-icon {
        font-size: 2.5rem;
        color: var(--faq-accent);
        margin-bottom: 15px;
        display: inline-block;
    }

    .faq-sidebar-title {
        font-size: 1.25rem;
        font-weight: 850;
        color: var(--faq-primary);
        margin-bottom: 10px;
    }

    .faq-sidebar-desc {
        font-size: 0.95rem;
        color: var(--faq-text-muted);
        line-height: 1.6;
        margin-bottom: 20px;
    }

    .faq-sidebar-btn {
        display: inline-flex;
        align-items: center;
        justify-content: center;
        width: 100%;
        padding: 12px;
        background: var(--faq-primary);
        color: #ffffff !important;
        font-weight: 700;
        border-radius: var(--faq-radius-sm);
        text-decoration: none !important;
        transition: var(--faq-transition);
        border: none;
    }

    .faq-sidebar-btn:hover {
        background: var(--faq-accent);
        box-shadow: 0 4px 12px rgba(225, 95, 65, 0.25);
    }

    @media (max-width: 991px) {
        .faq-hero h1 { font-size: 2.8rem; }
        .faq-category-nav { flex-direction: row; flex-wrap: wrap; margin-bottom: 30px; }
        .faq-category-btn { padding: 10px 20px; font-size: 0.9rem; border-radius: 30px; }
    }
</style>

<main class="faq-body">
    <!-- Hero Section -->
    <section class="faq-hero">
        <div class="faq-hero-content">
            <span class="faq-hero-badge">Help Center</span>
            <h1>Frequently Asked <span>Questions</span></h1>
            <p>Need answers to package calculations, global customs forms, or transit timing sheets? Find help topics below.</p>

            <div class="faq-search-wrapper">
                <i class="fas fa-search faq-search-icon"></i>
                <input type="text" id="faqSearchInput" class="faq-search-input" placeholder="Search for answers, billing terms, or shipping guides..." onkeyup="searchFAQs()">
            </div>
        </div>
    </section>

    <!-- FAQ content section -->
    <section class="py-5 bg-white">
        <div class="container py-4">
            <div class="row g-5">
                <!-- Left Sidebar Categories -->
                <div class="col-lg-4">
                    <div class="faq-category-nav">
                        <button class="faq-category-btn active" onclick="switchCategory(event, 'general')">
                            <span>General Support</span>
                            <i class="fas fa-arrow-right d-none d-lg-block"></i>
                        </button>
                        <button class="faq-category-btn" onclick="switchCategory(event, 'tracking')">
                            <span>Tracking & Dispatch</span>
                            <i class="fas fa-arrow-right d-none d-lg-block"></i>
                        </button>
                        <button class="faq-category-btn" onclick="switchCategory(event, 'customs')">
                            <span>Customs & Compliance</span>
                            <i class="fas fa-arrow-right d-none d-lg-block"></i>
                        </button>
                    </div>

                    <div class="faq-sidebar-info">
                        <span class="faq-sidebar-icon">💬</span>
                        <h4 class="faq-sidebar-title">Still Need Assistance?</h4>
                        <p class="faq-sidebar-desc">Our dedicated logistics support representatives are available around the clock to handle custom inquiries.</p>
                        <a href="{{ route('contact') }}" class="faq-sidebar-btn">Create Support Ticket</a>
                    </div>
                </div>

                <!-- Right FAQs Accordion -->
                <div class="col-lg-8">
                    <!-- General Category FAQs -->
                    <div class="faq-category-section" id="faq-general">
                        <div class="faq-card faq-item-box">
                            <button class="faq-header-btn" onclick="toggleAccordionFAQ(this)">
                                <span>What is the volumetric weight formula?</span>
                                <i class="fas fa-chevron-down"></i>
                            </button>
                            <div class="faq-body-content">
                                <div class="faq-body-inner">
                                    
                                    <strong>Length (cm) x Width (cm) x Height (cm) / 5000 = Volumetric Weight in KG.</strong>
                                </div>
                            </div>
                        </div>

                        <div class="faq-card faq-item-box">
                            <button class="faq-header-btn" onclick="toggleAccordionFAQ(this)">
                                <span>Can I ship homemade food items internationally?</span>
                                <i class="fas fa-chevron-down"></i>
                            </button>
                            <div class="faq-body-content">
                                <div class="faq-body-inner">
                                    Yes! We offer specialized Express Food Courier packaging for homemade sweets, snacks, non-perishable food grains, and spices with complete safety wrapping and custom approvals.
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- Tracking Category FAQs -->
                    <div class="faq-category-section d-none" id="faq-tracking">
                        <div class="faq-card faq-item-box">
                            <button class="faq-header-btn" onclick="toggleAccordionFAQ(this)">
                                <span>How do I track my cargo delivery live?</span>
                                <i class="fas fa-chevron-down"></i>
                            </button>
                            <div class="faq-body-content">
                                <div class="faq-body-inner">
                                    Enter your 11-digit AWB number directly in the tracking dashboard to pull live GPS tracking telemetry, pilot coordinates, and warehouse clearance logs.
                                </div>
                            </div>
                        </div>

                        <div class="faq-card faq-item-box">
                            <button class="faq-header-btn" onclick="toggleAccordionFAQ(this)">
                                <span>How do I get scheduled flight details and freight rates for express dispatches?</span>
                                <i class="fas fa-chevron-down"></i>
                            </button>
                            <div class="faq-body-content">
                                <div class="faq-body-inner">
                                    You can request an instant quote online or contact our operations team with your shipment origin, destination, and package dimensions to receive current schedules and competitive freight rates.
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- Customs Category FAQs -->
                    <div class="faq-category-section d-none" id="faq-customs">
                        <div class="faq-card faq-item-box">
                            <button class="faq-header-btn" onclick="toggleAccordionFAQ(this)">
                                <span>What documents are required for individual customs verification?</span>
                                <i class="fas fa-chevron-down"></i>
                            </button>
                            <div class="faq-body-content">
                                <div class="faq-body-inner">
                                    Individual dispatches require:
                                    <ul class="mb-0 mt-2">
                                        <li>Sender Aadhar/Passport copy</li>
                                        <li>Sender PAN card copy</li>
                                        <li>Recipient ID verification copy</li>
                                        <li>Itemized list with valuation details</li>
                                    </ul>
                                </div>
                            </div>
                        </div>

                        <div class="faq-card faq-item-box">
                            <button class="faq-header-btn" onclick="toggleAccordionFAQ(this)">
                                <span>Are there restricted items that cannot be shipped?</span>
                                <i class="fas fa-chevron-down"></i>
                            </button>
                            <div class="faq-body-content">
                                <div class="faq-body-inner">
                                    Yes. Flammables, pressurised aerosols, cash, precious gold or diamond jewelry, high-capacity batteries, and uncertified chemical compounds are prohibited under border control laws.
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>
</main>

<script>
    function toggleAccordionFAQ(button) {
        const card = button.closest('.faq-card');
        const bodyContent = card.querySelector('.faq-body-content');
        const isOpen = button.classList.contains('open');

        // Close other FAQs in the active section
        const section = card.closest('.faq-category-section');
        section.querySelectorAll('.faq-header-btn').forEach(btn => {
            btn.classList.remove('open');
            btn.closest('.faq-card').querySelector('.faq-body-content').style.maxHeight = '0';
        });

        if (!isOpen) {
            button.classList.add('open');
            bodyContent.style.maxHeight = bodyContent.scrollHeight + 'px';
        }
    }

    function switchCategory(event, category) {
        // Remove active class from buttons
        document.querySelectorAll('.faq-category-btn').forEach(btn => btn.classList.remove('active'));
        event.currentTarget.classList.add('active');

        // Hide all sections
        document.querySelectorAll('.faq-category-section').forEach(section => section.classList.add('d-none'));

        // Show selected section
        const targetSection = document.getElementById('faq-' + category);
        if (targetSection) {
            targetSection.classList.remove('d-none');
        }
    }

    function searchFAQs() {
        const query = document.getElementById('faqSearchInput').value.toLowerCase();
        const items = document.querySelectorAll('.faq-item-box');

        // Make all sections visible if searching, otherwise return to selected tab
        if (query.trim() !== '') {
            document.querySelectorAll('.faq-category-section').forEach(section => section.classList.remove('d-none'));
            document.querySelectorAll('.faq-category-btn').forEach(btn => btn.classList.add('disabled'));
        } else {
            // Restore active tab
            const activeBtn = document.querySelector('.faq-category-btn.active');
            document.querySelectorAll('.faq-category-btn').forEach(btn => btn.classList.remove('disabled'));
            document.querySelectorAll('.faq-category-section').forEach(section => section.classList.add('d-none'));
            
            if (activeBtn) {
                const textSpan = activeBtn.querySelector('span');
                if (textSpan) {
                    const text = textSpan.textContent.toLowerCase();
                    if (text.includes('general')) document.getElementById('faq-general').classList.remove('d-none');
                    else if (text.includes('tracking')) document.getElementById('faq-tracking').classList.remove('d-none');
                    else if (text.includes('customs')) document.getElementById('faq-customs').classList.remove('d-none');
                }
            }
        }

        items.forEach(item => {
            const btn = item.querySelector('.faq-header-btn span');
            const inner = item.querySelector('.faq-body-inner');
            const text = (btn ? btn.textContent.toLowerCase() : '') + ' ' + (inner ? inner.textContent.toLowerCase() : '');
            
            if (text.includes(query)) {
                item.style.display = 'block';
            } else {
                item.style.display = 'none';
            }
        });
    }
</script>
@endsection



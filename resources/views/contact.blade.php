@extends('layouts.app')

@section('content')
<style>
    :root {
        --con-primary: #008080;
        --con-secondary: #004d4d;
        --con-accent: #e15f41;
        --con-text: #334155;
        --con-light: #f8fafc;
        --con-border: #e2e8f0;
        --con-transition: all 0.3s cubic-bezier(0.4, 0, 0.2, 1);
    }
    
    .con-root {
        font-family: 'Inter', sans-serif;
        color: var(--con-text);
        background-color: var(--con-light);
        padding-bottom: 60px;
    }
    
    .con-container {
        max-width: 1000px;
        margin: 0 auto;
        padding: 0 15px;
    }

    /* Elegant Breadcrumb */
    .con-breadcrumb {
        padding: 15px 0 10px;
        font-size: 0.8rem;
        text-transform: uppercase;
        letter-spacing: 1px;
        color: #64748b;
        font-weight: 600;
        margin-bottom: 10px;
    }
    .con-breadcrumb a {
        color: var(--con-primary);
        text-decoration: none;
        transition: color 0.2s ease;
    }
    .con-breadcrumb a:hover { color: var(--con-accent); }

    /* Compact Premium Hero Banner */
    .con-hero {
        padding: 40px 30px;
        background: linear-gradient(135deg, rgba(0, 77, 77, 0.7) 0%, rgba(0, 0, 0, 0.6) 100%), url('{{ asset("images/get_in_touch.jpg") }}') center/cover;
        border-radius: 12px;
        margin-bottom: 30px;
        text-align: center;
        position: relative;
        overflow: hidden;
        box-shadow: 0 10px 20px -5px rgba(0, 128, 128, 0.2);
    }
    .con-hero-badge {
        display: inline-block;
        padding: 4px 12px;
        background: var(--con-accent);
        color: #ffffff;
        border-radius: 20px;
        font-family: 'Outfit', sans-serif;
        font-size: 0.75rem;
        font-weight: 800;
        text-transform: uppercase;
        letter-spacing: 1.5px;
        margin-bottom: 15px;
        box-shadow: 0 2px 5px rgba(225, 95, 65, 0.3);
    }
    .con-hero h1 {
        font-family: 'Outfit', sans-serif;
        font-size: 2.5rem;
        font-weight: 800;
        margin-bottom: 10px;
        color: #ffffff;
        letter-spacing: -0.5px;
    }
    .con-hero p {
        font-size: 1rem;
        color: rgba(255, 255, 255, 0.9);
        line-height: 1.4;
        max-width: 600px;
        margin: 0 auto;
    }

    /* Split Layout */
    .con-grid {
        display: grid;
        grid-template-columns: 1fr 1.5fr;
        gap: 30px;
        align-items: flex-start;
    }
    
    /* Contact Info Cards */
    .con-info-wrap {
        display: flex;
        flex-direction: column;
        gap: 15px;
    }
    .con-info-card {
        background: #ffffff;
        border: 1px solid var(--con-border);
        border-radius: 12px;
        padding: 20px;
        display: flex;
        align-items: flex-start;
        gap: 15px;
        transition: var(--con-transition);
        box-shadow: 0 2px 4px -1px rgba(0,0,0,0.02);
    }
    .con-info-card:hover {
        transform: translateX(3px);
        border-color: var(--con-primary);
        box-shadow: 0 10px 15px -3px rgba(0,0,0,0.05);
    }
    .con-icon {
        width: 45px;
        height: 45px;
        background: rgba(0, 128, 128, 0.1);
        color: var(--con-primary);
        border-radius: 10px;
        display: flex;
        align-items: center;
        justify-content: center;
        font-size: 1.2rem;
        flex-shrink: 0;
        transition: var(--con-transition);
    }
    .con-info-card:hover .con-icon {
        background: var(--con-primary);
        color: #ffffff;
    }
    .con-details h4 {
        font-family: 'Outfit', sans-serif;
        font-size: 1.1rem;
        font-weight: 700;
        color: var(--con-primary);
        margin-bottom: 5px;
    }
    .con-details p {
        font-size: 0.9rem;
        color: var(--con-text);
        line-height: 1.4;
        margin: 0;
    }
    .con-details small {
        display: block;
        color: #94a3b8;
        font-size: 0.8rem;
        margin-top: 5px;
    }

    /* Form Card */
    .con-form-card {
        background: #ffffff;
        border: 1px solid var(--con-border);
        border-radius: 12px;
        padding: 30px;
        box-shadow: 0 4px 6px -1px rgba(0,0,0,0.02);
    }
    .con-form-card h3 {
        font-family: 'Outfit', sans-serif;
        font-size: 1.5rem;
        font-weight: 800;
        color: var(--con-primary);
        margin-bottom: 20px;
        padding-bottom: 10px;
        border-bottom: 2px solid var(--con-accent);
        display: inline-block;
    }
    .con-input-group {
        margin-bottom: 15px;
    }
    .con-input-group label {
        display: block;
        font-weight: 700;
        color: var(--con-secondary);
        margin-bottom: 6px;
        font-size: 0.85rem;
    }
    .con-input-group input,
    .con-input-group textarea {
        width: 100%;
        padding: 12px 15px;
        border: 1px solid #cbd5e1;
        border-radius: 8px;
        font-family: 'Inter', sans-serif;
        font-size: 0.95rem;
        color: var(--con-primary);
        background: #f8fafc;
        transition: var(--con-transition);
        outline: none;
    }
    .con-input-group input:focus,
    .con-input-group textarea:focus {
        background: #ffffff;
        border-color: var(--con-accent);
        box-shadow: 0 0 0 4px rgba(225, 95, 65, 0.1);
    }
    .con-input-group textarea {
        resize: vertical;
        min-height: 100px;
    }
    .con-btn {
        background: var(--con-accent);
        color: #ffffff;
        border: none;
        padding: 14px 30px;
        font-family: 'Outfit', sans-serif;
        font-size: 1rem;
        font-weight: 700;
        border-radius: 8px;
        cursor: pointer;
        transition: var(--con-transition);
        width: 100%;
        margin-top: 10px;
    }
    .con-btn:hover {
        background: #0f766e;
        box-shadow: 0 4px 10px rgba(225, 95, 65, 0.2);
    }

    @media (max-width: 768px) {
        .con-grid { grid-template-columns: 1fr; gap: 20px; }
        .con-hero { padding: 30px 15px; }
        .con-hero h1 { font-size: 1.8rem; }
        .con-hero p { font-size: 0.9rem; }
        .con-hero-badge { font-size: 0.65rem; padding: 3px 10px; margin-bottom: 10px; }
        .con-form-card { padding: 20px; }
        .con-form-card h3 { font-size: 1.25rem; margin-bottom: 15px; }
        .con-input-group label { font-size: 0.8rem; }
        .con-input-group input, .con-input-group textarea { padding: 10px 12px; font-size: 0.9rem; }
        .con-btn { padding: 12px; font-size: 0.95rem; }
        .con-info-card { padding: 15px; gap: 10px; }
        .con-icon { width: 35px; height: 35px; font-size: 1rem; }
        .con-details h4 { font-size: 0.95rem; }
        .con-details p { font-size: 0.85rem; }
    }
</style>

<main class="con-root">
    <div class="con-container">
        
        <div class="con-breadcrumb">
            <a href="{{ route('home') }}">Home</a> &nbsp;/&nbsp; 
            <span style="color:var(--con-primary);">Contact Us</span>
        </div>

        <!-- Compact Premium Hero Banner -->
        <section class="con-hero">
            <div class="con-hero-badge">Support Center</div>
            <h1>Get in Touch</h1>
            <p>We are here to answer your questions, resolve issues, and help you with your global logistics needs.</p>
        </section>

        <!-- Compact Split Layout -->
        <div class="con-grid">
            
            <!-- Contact Info -->
            <div class="con-info-wrap">
                <div class="con-info-card">
                    <div class="con-icon"><i class="fas fa-map-pin"></i></div>
                    <div class="con-details">
                        <h4>Headquarters</h4>
                        <p>NEAR LOGISTIC PARK,<br>LUDHIANA</p>
                        <small style="font-style: italic;">(serving all over India through agency network)</small>
                    </div>
                </div>
                
                <div class="con-info-card">
                    <div class="con-icon"><i class="fas fa-headset"></i></div>
                    <div class="con-details">
                        <h4>Phone / WhatsApp</h4>
                        <p>+91-8847229778</p>
                        <small>Available 24/7 for dispatch tracking</small>
                    </div>
                </div>

                <div class="con-info-card">
                    <div class="con-icon"><i class="fas fa-paper-plane"></i></div>
                    <div class="con-details">
                        <h4>Email Addresses</h4>
                        <p>admin@scan2freight.com<br>sales@scan2freight.com<br>info@scan2freight.com</p>
                        <small>Estimated reply within 1 hour</small>
                    </div>
                </div>
            </div>

            <!-- Form Card -->
            <div class="con-form-card">
                <h3>Send us a Message</h3>
                <form action="#" method="POST" onsubmit="event.preventDefault(); alert('Message sent successfully!');">
                    <div style="display:flex; gap:15px; flex-wrap:wrap;">
                        <div class="con-input-group" style="flex:1; min-width:180px;">
                            <label for="name">Your Name</label>
                            <input type="text" id="name" placeholder="John Doe" required>
                        </div>
                        <div class="con-input-group" style="flex:1; min-width:180px;">
                            <label for="email">Email Address</label>
                            <input type="email" id="email" placeholder="john@example.com" required>
                        </div>
                    </div>
                    
                    <div class="con-input-group">
                        <label for="awb">AWB / Tracking Number (Optional)</label>
                        <input type="text" id="awb" placeholder="Enter 11-digit AWB if inquiring about a shipment">
                    </div>
                    
                    <div class="con-input-group">
                        <label for="subject">Subject</label>
                        <input type="text" id="subject" placeholder="What is this regarding?" required>
                    </div>
                    
                    <div class="con-input-group">
                        <label for="message">Your Message</label>
                        <textarea id="message" placeholder="Provide full details about your inquiry..." required></textarea>
                    </div>
                    
                    <button type="submit" class="con-btn">Send Message <i class="fas fa-paper-plane" style="margin-left: 5px;"></i></button>
                </form>
            </div>

        </div>
        
    </div>
</main>
@endsection


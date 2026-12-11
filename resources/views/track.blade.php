@extends('layouts.app')

@section('content')
<style>
    :root {
        --trk-primary: #008080;
        --trk-secondary: #004d4d;
        --trk-accent: #e15f41;
        --trk-text: #334155;
        --trk-light: #f8fafc;
        --trk-border: #e2e8f0;
        --trk-transition: all 0.3s cubic-bezier(0.4, 0, 0.2, 1);
    }
    
    .trk-root {
        font-family: 'Inter', sans-serif;
        color: var(--trk-text);
        background-color: var(--trk-light);
        padding: 60px 0 100px;
        min-height: calc(100vh - 300px);
    }
    
    .trk-container {
        max-width: 800px;
        margin: 0 auto;
        padding: 0 20px;
    }

    /* Centered Header */
    .trk-header {
        text-align: center;
        margin-bottom: 40px;
    }
    .trk-header-icon {
        width: 70px;
        height: 70px;
        background: rgba(0, 128, 128, 0.1);
        color: var(--trk-primary);
        border-radius: 50%;
        display: flex;
        align-items: center;
        justify-content: center;
        font-size: 2rem;
        margin: 0 auto 20px;
    }
    .trk-header h1 {
        font-family: 'Outfit', sans-serif;
        font-size: 2.8rem;
        font-weight: 800;
        color: var(--trk-secondary);
        margin-bottom: 15px;
        letter-spacing: -0.5px;
    }
    .trk-header p {
        font-size: 1.1rem;
        color: #64748b;
        max-width: 500px;
        margin: 0 auto;
        line-height: 1.5;
    }

    /* Search Box */
    .trk-search-box {
        background: #ffffff;
        padding: 10px;
        border-radius: 50px;
        box-shadow: 0 10px 25px -5px rgba(0, 0, 0, 0.08), 0 4px 10px -5px rgba(0, 0, 0, 0.04);
        display: flex;
        align-items: center;
        border: 1px solid #e2e8f0;
        transition: var(--trk-transition);
        position: relative;
        z-index: 10;
        margin-bottom: 50px;
    }
    .trk-search-box:focus-within {
        box-shadow: 0 20px 30px -10px rgba(0, 128, 128, 0.15);
        border-color: var(--trk-primary);
        transform: translateY(-2px);
    }
    .trk-search-icon {
        padding: 0 20px;
        color: #94a3b8;
        font-size: 1.2rem;
    }
    .trk-search-input {
        flex: 1;
        border: none;
        outline: none;
        padding: 15px 0;
        font-size: 1.15rem;
        font-family: 'Inter', sans-serif;
        color: var(--trk-secondary);
        background: transparent;
    }
    .trk-search-input::placeholder {
        color: #cbd5e1;
    }
    .trk-search-btn {
        background: var(--trk-accent);
        color: #ffffff;
        border: none;
        padding: 15px 35px;
        border-radius: 40px;
        font-family: 'Outfit', sans-serif;
        font-size: 1.05rem;
        font-weight: 700;
        cursor: pointer;
        transition: var(--trk-transition);
    }
    .trk-search-btn:hover {
        background: #0f766e;
        box-shadow: 0 4px 12px rgba(225, 95, 65, 0.3);
    }

    /* Empty State */
    .trk-empty-state {
        text-align: center;
        color: #94a3b8;
        padding: 40px;
    }
    .trk-empty-state i {
        font-size: 3rem;
        color: #e2e8f0;
        margin-bottom: 15px;
    }

    /* Result Section */
    #trackingResult {
        display: none;
        animation: slideUp 0.5s cubic-bezier(0.16, 1, 0.3, 1) forwards;
        background: #ffffff;
        border-radius: 16px;
        padding: 40px;
        box-shadow: 0 10px 30px -10px rgba(0,0,0,0.05);
        border: 1px solid #e2e8f0;
    }
    .trk-status-header {
        display: flex;
        align-items: center;
        justify-content: space-between;
        margin-bottom: 30px;
        padding-bottom: 20px;
        border-bottom: 1px solid var(--trk-border);
    }
    .trk-status-badge {
        background: rgba(16, 185, 129, 0.1);
        color: #10b981;
        padding: 6px 16px;
        border-radius: 30px;
        font-size: 0.85rem;
        font-weight: 800;
        text-transform: uppercase;
        letter-spacing: 1px;
    }
    .trk-status-header h4 {
        font-family: 'Outfit', sans-serif;
        font-size: 1.5rem;
        font-weight: 800;
        color: var(--trk-secondary);
        margin: 0;
    }
    .trk-status-header h4 span {
        color: #64748b;
        font-weight: 400;
        font-size: 1.1rem;
        margin-left: 10px;
    }

    /* Compact Vertical Timeline */
    .trk-timeline {
        position: relative;
        padding-left: 35px;
    }
    .trk-timeline::before {
        content: '';
        position: absolute;
        top: 10px;
        bottom: 20px;
        left: 7px;
        width: 2px;
        background: #e2e8f0;
    }
    .trk-node {
        position: relative;
        margin-bottom: 30px;
    }
    .trk-node:last-child {
        margin-bottom: 0;
    }
    .trk-node-dot {
        position: absolute;
        left: -33px;
        top: 4px;
        width: 14px;
        height: 14px;
        border-radius: 50%;
        background: #cbd5e1;
        border: 3px solid #ffffff;
        box-shadow: 0 0 0 1px #e2e8f0;
    }
    .trk-node.active .trk-node-dot {
        background: var(--trk-accent);
        box-shadow: 0 0 0 4px rgba(225, 95, 65, 0.15);
        border-color: #ffffff;
    }
    .trk-node-time {
        font-size: 0.8rem;
        color: #64748b;
        font-weight: 700;
        text-transform: uppercase;
        letter-spacing: 1px;
        margin-bottom: 6px;
        display: block;
    }
    .trk-node-title {
        font-family: 'Outfit', sans-serif;
        font-size: 1.1rem;
        font-weight: 700;
        color: var(--trk-secondary);
        margin: 0 0 5px 0;
    }
    .trk-node-desc {
        font-size: 0.95rem;
        color: #475569;
        line-height: 1.5;
        margin: 0;
    }

    @keyframes slideUp {
        from { opacity: 0; transform: translateY(20px); }
        to { opacity: 1; transform: translateY(0); }
    }

    @media (max-width: 768px) {
        .trk-root { padding: 40px 0 60px; }
        .trk-header { margin-bottom: 25px; }
        .trk-header h1 { font-size: 2rem; }
        .trk-header p { font-size: 0.95rem; }
        .trk-header-icon { width: 55px; height: 55px; font-size: 1.5rem; margin-bottom: 15px; }
        .trk-search-box {
            flex-direction: column;
            border-radius: 12px;
            padding: 10px;
            margin-bottom: 30px;
        }
        .trk-search-icon { display: none; }
        .trk-search-input {
            width: 100%;
            text-align: center;
            padding: 10px 0;
            margin-bottom: 10px;
            font-size: 1rem;
        }
        .trk-search-btn {
            width: 100%;
            border-radius: 8px;
            padding: 12px;
            font-size: 0.95rem;
        }
        #trackingResult { padding: 25px 20px; }
        .trk-status-header { flex-direction: column; align-items: flex-start; gap: 10px; margin-bottom: 20px; }
        .trk-status-header h4 { font-size: 1.15rem; }
        .trk-status-header h4 span { font-size: 0.95rem; margin-left: 5px; }
        .trk-node-title { font-size: 0.95rem; }
        .trk-node-desc { font-size: 0.85rem; }
        .trk-timeline::before { left: 5px; }
        .trk-node-dot { left: -29px; width: 12px; height: 12px; }
    }
</style>

<main class="trk-root">
    <div class="trk-container">
        
        <!-- Clean, Centered Header -->
        <div class="trk-header">
            <div class="trk-header-icon">
                <i class="fas fa-box-open"></i>
            </div>
            <h1>Track Your Shipment</h1>
            <p>Enter your AWB, Consignment, or Reference Number to get real-time status updates.</p>
        </div>

        <!-- Google-Style Search Box -->
        <form class="trk-search-box" onsubmit="event.preventDefault(); document.getElementById('emptyState').style.display='none'; document.getElementById('trackingResult').style.display='block'; document.getElementById('displayAwb').innerText = document.getElementById('awbInput').value || 'AWB-883921';">
            <div class="trk-search-icon"><i class="fas fa-search"></i></div>
            <input type="text" id="awbInput" class="trk-search-input" placeholder="e.g. AWB-123456789" required autocomplete="off">
            <button type="submit" class="trk-search-btn">Track Now</button>
        </form>

        <!-- Empty State -->
        <div id="emptyState" class="trk-empty-state">
            <i class="fas fa-route"></i>
            <p>Your live transit telemetry will appear here.</p>
        </div>

        <!-- Tracking Result -->
        <div id="trackingResult">
            <div class="trk-status-header">
                <h4><i class="fas fa-check-circle" style="color: var(--trk-accent); margin-right: 8px;"></i> Status <span>#<span id="displayAwb"></span></span></h4>
                <span class="trk-status-badge">In Transit</span>
            </div>
            
            <div class="trk-timeline">
                <div class="trk-node active">
                    <div class="trk-node-dot"></div>
                    <span class="trk-node-time">Today, 08:30 AM</span>
                    <h4 class="trk-node-title">In Transit - Departed Hub</h4>
                    <p class="trk-node-desc">Consignment departed international transit hub in Dubai, UAE. En route to destination port.</p>
                </div>
                
                <div class="trk-node">
                    <div class="trk-node-dot"></div>
                    <span class="trk-node-time">Yesterday, 14:15 PM</span>
                    <h4 class="trk-node-title">Customs Cleared</h4>
                    <p class="trk-node-desc">Cargo cleared border compliance scanning at Ludhiana Hub, Punjab.</p>
                </div>
                
                <div class="trk-node">
                    <div class="trk-node-dot"></div>
                    <span class="trk-node-time">Oct 12, 09:00 AM</span>
                    <h4 class="trk-node-title">Shipment Dispatched</h4>
                    <p class="trk-node-desc">Cargo picked up, weighed, and sorted at origin distribution center in Gurugram, IN.</p>
                </div>
            </div>
        </div>

    </div>
</main>
@endsection


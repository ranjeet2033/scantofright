<!-- PWA Install Banner -->
<div id="pwaInstallBanner" style="display:none; position:fixed; bottom:74px; left:12px; right:12px; max-width:420px; margin:0 auto; background:#0f172a; color:#ffffff; border-radius:14px; padding:12px 14px; box-shadow:0 12px 30px rgba(15,23,42,0.28); z-index:1100; align-items:center; justify-content:space-between; gap:10px; font-family:'Inter',sans-serif;">
    <div style="display:flex; align-items:center; gap:10px; min-width:0;">
        <img src="{{ asset('assets/img/scan2freight_logo.png') }}" alt="Scan2Freight" style="width:36px; height:36px; border-radius:8px; background:#ffffff; object-fit:contain; padding:2px; flex-shrink:0;">
        <div style="min-width:0;">
            <div style="font-weight:700; font-size:0.85rem; line-height:1.2;">Install Scan2Freight App</div>
            <div style="font-size:0.72rem; color:#cbd5e1; white-space:nowrap; overflow:hidden; text-overflow:ellipsis;">Quick access from your home screen</div>
        </div>
    </div>
    <div style="display:flex; align-items:center; gap:6px; flex-shrink:0;">
        <button type="button" id="pwaInstallBtn" style="background:#0284c7; color:#ffffff; border:none; border-radius:8px; padding:6px 12px; font-size:0.78rem; font-weight:700; cursor:pointer;">Install</button>
        <button type="button" id="pwaDismissBtn" aria-label="Dismiss" style="background:transparent; color:#94a3b8; border:none; padding:4px 6px; font-size:1rem; cursor:pointer;">&times;</button>
    </div>
</div>

<script>
    if ('serviceWorker' in navigator) {
        window.addEventListener('load', () => {
            navigator.serviceWorker.register("{{ asset('sw.js') }}").catch(() => {});
        });
    }

    (function() {
        let deferredPrompt = null;
        const banner = document.getElementById('pwaInstallBanner');
        const installBtn = document.getElementById('pwaInstallBtn');
        const dismissBtn = document.getElementById('pwaDismissBtn');

        if (!banner || localStorage.getItem('pwa_install_dismissed') === 'true') return;

        window.addEventListener('beforeinstallprompt', (e) => {
            e.preventDefault();
            deferredPrompt = e;
            banner.style.display = 'flex';
        });

        installBtn?.addEventListener('click', async () => {
            if (!deferredPrompt) return;
            deferredPrompt.prompt();
            await deferredPrompt.userChoice;
            deferredPrompt = null;
            banner.style.display = 'none';
        });

        dismissBtn?.addEventListener('click', () => {
            banner.style.display = 'none';
            localStorage.setItem('pwa_install_dismissed', 'true');
        });
    })();
</script>

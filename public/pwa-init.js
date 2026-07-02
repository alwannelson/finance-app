let deferredPrompt = null;
let installBanner = null;

function hideInstallBanner() {
    if (installBanner) {
        installBanner.remove();
        installBanner = null;
    }
}

function showInstallBanner() {
    if (installBanner || window.matchMedia('(display-mode: standalone)').matches) {
        return;
    }

    installBanner = document.createElement('div');
    installBanner.style.position = 'fixed';
    installBanner.style.left = '50%';
    installBanner.style.bottom = '16px';
    installBanner.style.transform = 'translateX(-50%)';
    installBanner.style.zIndex = '9999';
    installBanner.style.width = 'min(92vw, 420px)';
    installBanner.style.padding = '12px 14px';
    installBanner.style.borderRadius = '14px';
    installBanner.style.background = '#17171764';
    installBanner.style.color = '#ffffff';
    installBanner.style.boxShadow = '0 12px 30px rgba(0, 0, 0, 0.39)';
    installBanner.style.display = 'flex';
    installBanner.style.alignItems = 'center';
    installBanner.style.justifyContent = 'space-between';
    installBanner.style.gap = '12px';
    installBanner.innerHTML = `
        <div>
            <div style="font-weight:700; font-size:14px;">Install Bocoralus</div>
            <div style="font-size:12px; color:#d4d4d4;">Pasang aplikasi ini di perangkat Anda untuk akses lebih cepat.</div>
        </div>
        <div style="display:flex; gap:8px;">
            <button id="dismissInstallBtn" style="border:none; background:#2f2f2f; color:white; padding:8px 10px; border-radius:8px; cursor:pointer;">Nanti</button>
            <button id="installAppBtn" style="border:none; background:#ffffff; color:#171717; padding:8px 10px; border-radius:8px; cursor:pointer; font-weight:700;">Install</button>
        </div>
    `;

    document.body.appendChild(installBanner);

    installBanner.querySelector('#dismissInstallBtn').addEventListener('click', hideInstallBanner);
    installBanner.querySelector('#installAppBtn').addEventListener('click', async () => {
        if (!deferredPrompt) {
            return;
        }
        deferredPrompt.prompt();
        const { outcome } = await deferredPrompt.userChoice;
        if (outcome === 'accepted') {
            hideInstallBanner();
        }
    });
}

window.addEventListener('beforeinstallprompt', (event) => {
    event.preventDefault();
    deferredPrompt = event;
    showInstallBanner();
});

window.addEventListener('appinstalled', () => {
    hideInstallBanner();
    deferredPrompt = null;
});

if ('serviceWorker' in navigator) {
    window.addEventListener('load', () => {
        navigator.serviceWorker.register('./sw.js')
            .then((registration) => {
                console.info('Service worker registered successfully.', registration.scope);
            })
            .catch((error) => {
                console.error('Service worker registration failed:', error);
            });
    });
}

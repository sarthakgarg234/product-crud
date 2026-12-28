{{-- Online / offline banner --}}
<div id="netBanner" class="net-banner" role="status" aria-live="polite">
    <i id="netIcon" class="bi"></i>
    <span id="netText"></span>
</div>

<style>
    .net-banner {
        position: fixed; top: 0; left: 0; right: 0; z-index: 3000;
        display: flex; align-items: center; justify-content: center; gap: .6rem;
        padding: .6rem 1rem; color: #fff;
        font: 600 .9rem/1.3 'Inter', system-ui, sans-serif;
        box-shadow: 0 4px 16px rgba(0, 0, 0, .2);
        transform: translateY(-100%); transition: transform .3s ease;
    }
    .net-banner.show { transform: translateY(0); }
    .net-banner.offline { background: #dc3545; }
    .net-banner.online { background: #198754; }
</style>

<script>
    (function () {
        // Is URL ko ping karke asli internet check hota hai (response ka content nahi padhte)
        const PING_URL = 'https://www.gstatic.com/generate_204';

        const banner = document.getElementById('netBanner');
        const icon = document.getElementById('netIcon');
        const text = document.getElementById('netText');

        let isOnline = true;
        let failures = 0;
        let hideTimer = null;
        let loopTimer = null;

        function showOffline() {
            clearTimeout(hideTimer);
            banner.className = 'net-banner offline show';
            icon.className = 'bi bi-wifi-off';
            text.textContent = t('You are offline. Please check your internet connection.');
        }

        function showRestored() {
            clearTimeout(hideTimer);
            banner.className = 'net-banner online show';
            icon.className = 'bi bi-wifi';
            text.textContent = t('Your connection is restored.');
            hideTimer = setTimeout(() => banner.classList.remove('show'), 3500);
        }

        // Sirf tab message badlo jab state sach me badli ho
        function apply(nowOnline) {
            if (nowOnline === isOnline) return;
            isOnline = nowOnline;
            nowOnline ? showRestored() : showOffline();
        }

        async function ping() {
            if (!navigator.onLine) return false;

            const controller = new AbortController();
            const timeout = setTimeout(() => controller.abort(), 6000);

            try {
                await fetch(PING_URL + '?t=' + Date.now(), {
                    mode: 'no-cors',
                    cache: 'no-store',
                    signal: controller.signal,
                });
                return true;
            } catch (e) {
                return false;
            } finally {
                clearTimeout(timeout);
            }
        }

        async function checkNow() {
            clearTimeout(loopTimer);

            // Hidden tab me ping nahi
            if (document.hidden) {
                loopTimer = setTimeout(checkNow, 15000);
                return;
            }

            const ok = await ping();

            if (ok) {
                failures = 0;
                apply(true);
            } else {
                failures++;
                // Browser khud offline bataye to turant, warna 2 baar fail hone par
                if (!navigator.onLine || failures >= 2) apply(false);
            }

            loopTimer = setTimeout(checkNow, ok ? 15000 : 3000);
        }

        window.addEventListener('offline', () => { apply(false); checkNow(); });
        window.addEventListener('online', checkNow);
        document.addEventListener('visibilitychange', () => { if (!document.hidden) checkNow(); });

        // Dusre scripts ke liye: appIsOnline()
        window.appIsOnline = () => isOnline;

        if (!navigator.onLine) apply(false); // page offline hi khula ho to
        checkNow();
    })();
</script>
<script>
(function () {
    const IDLE_MS = {{ (int) config('app.idle_timeout', 5) }} * 60 * 1000;
    const WARN_MS = Math.min(30000, IDLE_MS / 2);   // aakhri 30 second me warning
    const PING_EVERY = 60000;                       // activity ho to har minute server ko batao
    const KEY = 'pm:lastActivity';
    const LOGOUT_KEY = 'pm:loggedOut';

    const pingUrl = @json(route('keep-alive'));
    const logoutUrl = @json(route('logout'));
    const loginUrl = @json(route('login'));

    let lastPing = 0;
    let warning = false;
    let loopTimer = null;
    let countdown = null;
    let leaving = false;

    const now = () => Date.now();
    const lastActivity = () => parseInt(localStorage.getItem(KEY) || String(now()), 10);

    // Page khulna bhi activity hai
    localStorage.setItem(KEY, String(now()));

    function markActive() {
        if (warning || leaving) return;   // warning khuli ho to sirf button se hi aage badhega
        const current = now();
        if (current - lastActivity() < 1000) return;
        localStorage.setItem(KEY, String(current)); // localStorage se saare tabs ek hi timer dekhte hain
    }
    ['mousemove', 'mousedown', 'keydown', 'scroll', 'touchstart', 'click'].forEach(ev =>
        window.addEventListener(ev, markActive, { passive: true, capture: true }));

    async function ping() {
        lastPing = now();
        try {
            const res = await fetch(pingUrl, {
                method: 'POST',
                headers: { 'X-CSRF-TOKEN': window.csrf, 'Accept': 'application/json', 'X-Requested-With': 'XMLHttpRequest' },
            });
            if (res.status === 401 || res.status === 419) window.location.href = loginUrl + '?inactive=1';
        } catch (e) { /* offline: ignore */ }
    }

    async function logout(reason) {
        if (leaving) return;
        leaving = true;
        localStorage.setItem(LOGOUT_KEY, String(now())); // dusre tabs ko bhi batao

        try {
            await fetch(logoutUrl, {
                method: 'POST',
                redirect: 'manual',
                headers: { 'X-CSRF-TOKEN': window.csrf, 'X-Requested-With': 'XMLHttpRequest' },
            });
        } catch (e) { /* server ka last-activity check backup hai */ }

        window.location.href = loginUrl + (reason === 'inactive' ? '?inactive=1' : '');
    }

    function showWarning() {
        if (warning) return;
        warning = true;

        const dark = document.documentElement.getAttribute('data-bs-theme') === 'dark';
        const remaining = Math.max(1000, IDLE_MS - (now() - lastActivity()));

        Swal.fire({
            title: t('Are you still there?'),
            html: t('You will be logged out in :p0 seconds because of inactivity.', { p0: '<b></b>' }),
            icon: 'warning',
            timer: remaining,
            timerProgressBar: true,
            allowOutsideClick: false,
            allowEscapeKey: false,
            showCancelButton: true,
            confirmButtonText: t('Stay logged in'),
            cancelButtonText: t('Log out now'),
            confirmButtonColor: '#6366f1',
            cancelButtonColor: '#6c757d',
            reverseButtons: true,
            background: dark ? '#1e2235' : '#ffffff',
            color: dark ? '#e5e7eb' : '#212529',
            didOpen: () => {
                const b = Swal.getHtmlContainer().querySelector('b');
                const update = () => { b.textContent = Math.ceil(Swal.getTimerLeft() / 1000); };
                update();
                countdown = setInterval(update, 250);
            },
            willClose: () => clearInterval(countdown),
        }).then((result) => {
            warning = false;
            if (result.isConfirmed) {
                localStorage.setItem(KEY, String(now()));
                ping();
            } else if (result.dismiss === Swal.DismissReason.cancel) {
                logout('manual');
            } else if (result.dismiss === Swal.DismissReason.timer) {
                logout('inactive');
            }
        });
    }

    function tick() {
        clearTimeout(loopTimer);
        loopTimer = setTimeout(tick, 1000);
        if (leaving) return;

        const idle = now() - lastActivity();

        if (idle >= IDLE_MS) return logout('inactive');
        if (idle >= IDLE_MS - WARN_MS) return showWarning();

        if (warning) Swal.close(); // dusre tab me activity hui to warning band
        if (now() - lastPing >= PING_EVERY && lastActivity() > lastPing) ping();
    }

    // Kisi aur tab me logout hua to yahan bhi login page par jao
    window.addEventListener('storage', (e) => {
        if (e.key === LOGOUT_KEY && !leaving) {
            leaving = true;
            window.location.href = loginUrl;
        }
    });

    // Computer sleep ke baad tab wapas khulne par turant check
    document.addEventListener('visibilitychange', () => { if (!document.hidden) tick(); });

    tick();
})();
</script>
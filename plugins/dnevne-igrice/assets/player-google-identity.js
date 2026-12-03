(() => {
    'use strict';
    const widgets = document.querySelectorAll('[data-snd-google-identity]');
    if (!widgets.length) return;
    let provider;
    function loadProvider() {
        if (window.google?.accounts?.id) return Promise.resolve(window.google.accounts.id);
        if (!provider) {
            provider = new Promise((resolve, reject) => {
                const script = document.createElement('script');
                script.src = 'https://accounts.google.com/gsi/client';
                script.async = true;
                const timer = setTimeout(() => { script.remove(); reject(new Error('Google prijava nije učitana. Proveri vezu ili koristi prijavu lozinkom.')); }, 15000);
                script.onload = () => {
                    clearTimeout(timer);
                    window.google?.accounts?.id ? resolve(window.google.accounts.id) : reject(new Error('Google prijava nije učitana.'));
                };
                script.onerror = () => { clearTimeout(timer); script.remove(); reject(new Error('Google prijava nije učitana. Proveri vezu ili koristi prijavu lozinkom.')); };
                document.head.append(script);
            }).catch(error => { provider = null; throw error; });
        }
        return provider;
    }
    function mount(widget) {
        if (widget.dataset.googleMounted) return;
        widget.dataset.googleMounted = "1";
        let config;
        try { config = JSON.parse(widget.dataset.config); } catch { return; }
        const status = widget.querySelector('[data-google-status]');
        const button = widget.querySelector('[data-google-button]');
        const retry = widget.querySelector('[data-google-retry]');
        let busy = false;
        let attempt = 0;
        async function post(url, payload) {
            if (new URL(url, location.href).origin !== location.origin) throw new Error('Adresa prijave nije ispravna.');
            const controller = new AbortController();
            const timer = setTimeout(() => controller.abort(), 20000);
            try {
                // Firefox otherwise sends an opaque Origin from no-referrer account pages.
                // Only this already-validated same-origin request may send its referrer.
                const response = await fetch(url, {
                    method: 'POST', credentials: 'same-origin', mode: 'same-origin', cache: 'no-store', referrerPolicy: 'same-origin',
                    headers: {'Content-Type': 'application/json', 'Accept': 'application/json', ...(config.restNonce ? {'X-WP-Nonce': config.restNonce} : {})},
                    body: JSON.stringify(payload), signal: controller.signal,
                });
                let data;
                try { data = await response.json(); } catch { throw new Error('Server nije prihvatio prijavu. Koristi prijavu lozinkom ili pokušaj ponovo.'); }
                if (!response.ok) throw new Error(data.message || 'Google prijava nije uspela. Pokušaj ponovo.');
                return data;
            } finally { clearTimeout(timer); }
        }
        function fail(error) {
            status.textContent = error.name === 'AbortError' ? 'Zahtev je istekao. Proveri vezu i pokušaj ponovo.' : error.message;
            status.setAttribute('role', 'alert');
            widget.classList.remove('is-busy');
            retry.hidden = false;
            button.replaceChildren();
            busy = false;
        }
        async function start() {
            const thisAttempt = ++attempt;
            retry.hidden = true;
            status.setAttribute('role', 'status');
            status.textContent = 'Učitavanje Google prijave…';
            try {
                const api = await loadProvider();
                const challenge = await post(config.challengeUrl, {intent: config.intent});
                if (attempt !== thisAttempt) return;
                api.initialize({
                    client_id: config.clientId, nonce: challenge.nonce, auto_select: false, ux_mode: 'popup',
                    callback: async result => {
                        if (busy || attempt !== thisAttempt) return;
                        if (typeof result.credential !== 'string') return fail(new Error('Google nije vratio potvrdu. Pokušaj ponovo.'));
                        busy = true;
                        widget.classList.add('is-busy');
                        status.textContent = config.intent === 'link' ? 'Povezivanje Google naloga…' : 'Prijavljivanje…';
                        try {
                            const data = await post(config.loginUrl, {credential: result.credential});
                            const target = new URL(data.redirect, location.href);
                            if (target.origin !== location.origin) throw new Error('Adresa naloga nije ispravna.');
                            document.dispatchEvent(new CustomEvent('dnevneigre:authenticated', {detail: {redirect: target.href}}));
                        } catch (error) { fail(error); }
                    },
                });
                button.replaceChildren();
                api.renderButton(button, {type: 'standard', theme: 'outline', size: 'large', text: 'continue_with',
                    shape: 'pill', locale: 'sr', width: Math.floor(Math.max(200, Math.min(360, button.clientWidth || button.parentElement.clientWidth || widget.clientWidth)))});
                status.textContent = '';
            } catch (error) { fail(error); }
        }
        retry.addEventListener('click', start);
        start();
    }
    window.DI_Google = {mount};
    for (const widget of widgets) { if (!widget.closest("dialog") || widget.closest("dialog").open) mount(widget); }
    document.addEventListener("dnevneigre:open-auth", () => { for (const widget of widgets) mount(widget); });
})();

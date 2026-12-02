(() => {
    'use strict';
    const config = window.sndClaim;
    if (!config) return;
    const kinds = 'district|municipality|city|river|mountain';
    const pattern = new RegExp('^snd:v1:session:v(?:2|4):guest:(?:daily|practice):(?:' + kinds + '):(?:' + config.date + '|practice)$');
    let pending;
    try {
        pending = Object.keys(localStorage).filter(key => pattern.test(key)).map(key => {
            try {
                const token = JSON.parse(localStorage.getItem(key))?.token;
                return typeof token === 'string' && /^[a-f0-9]{48}$/.test(token) ? {key, token} : null;
            } catch { return null; }
        }).filter(Boolean);
    } catch { return; }
    if (!pending.length) return;

    const notice = document.createElement('p');
    notice.className = 'snd-auth-notice';
    notice.setAttribute('role', 'status');
    const text = value => window.SND_L10N?.text(value) || value;
    const target = document.querySelector('.snd-account, .snd-ranking, .snd-app main, main');
    if (!target) return;
    target.prepend(notice);
    let busy = false;

    async function transfer() {
        if (busy) return;
        busy = true;
        notice.textContent = text('Čuvamo rezultate gostujućih partija na tvom nalogu…');
        const failed = [];
        let saved = false;
        for (const item of pending) {
            const controller = new AbortController();
            const timeout = setTimeout(() => controller.abort(), 15000);
            try {
                const response = await fetch(config.ajax, {
                    method: 'POST', credentials: 'same-origin', cache: 'no-store',
                    body: new URLSearchParams({
                        action: 'snd_game', route: 'claim', _wpnonce: config.nonce,
                        payload: JSON.stringify({token: item.token}),
                    }), signal: controller.signal,
                });
                const data = await response.json();
                if (!response.ok && !['snd_expired','snd_token','snd_new_day','snd_owner'].includes(data.code)) {
                    failed.push(item);
                    continue;
                }
                if (response.ok && (!data.state || !data.progress)) {
                    failed.push(item);
                    continue;
                }
                saved ||= response.ok;
                try { localStorage.removeItem(item.key); } catch {}
            } catch { failed.push(item); }
            finally { clearTimeout(timeout); }
        }
        pending = failed;
        busy = false;
        if (pending.length) {
            notice.textContent = text('Prenos nekih rezultata nije završen. Proveri vezu i pokušaj ponovo.');
            const retry = document.createElement('button');
            retry.type = 'button';
            retry.className = 'snd-app-button';
            retry.textContent = text('Pokušaj ponovo');
            retry.addEventListener('click', transfer);
            notice.append(' ', retry);
        } else if (saved) {
            location.reload();
        } else {
            notice.remove();
        }
    }
    transfer();
})();

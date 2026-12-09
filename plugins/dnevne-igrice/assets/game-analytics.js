(() => {
    const config = window.diActivityConfig;
    if (!config || !window.crypto?.getRandomValues || navigator.globalPrivacyControl || navigator.doNotTrack === '1') return;

    const storageKey = 'dnevne-igre-katalog-posetilac';
    const lifetime = config.visitorDays * 86400000;
    const randomId = () => Array.from(crypto.getRandomValues(new Uint8Array(16)), byte => byte.toString(16).padStart(2, '0')).join('');
    let visitor;

    function browserId() {
        const now = Date.now();
        if (!visitor) {
            try { visitor = JSON.parse(localStorage.getItem(storageKey)); } catch {}
        }
        if (!visitor || typeof visitor.id !== 'string' || !/^[a-f0-9]{32}$/.test(visitor.id) || !(visitor.expires > now)) {
            visitor = {id: randomId()};
        }
        visitor.expires = now + lifetime;
        try { localStorage.setItem(storageKey, JSON.stringify(visitor)); } catch {}
        return visitor.id;
    }

    function record(endpoint, game, event) {
        if (!endpoint || !game) return;
        const url = new URL(endpoint, location.href);
        if (url.origin !== location.origin) return;
        const body = new Blob([JSON.stringify({game, visitor: browserId(), [event]: randomId()})], {type: 'application/json'});
        try {
            if (navigator.sendBeacon?.(url, body)) return;
        } catch {}
        fetch(url, {method: 'POST', body, keepalive: true, credentials: 'same-origin'}).catch(() => {});
    }

    window.diCatalogueClick = (endpoint, game) => record(endpoint, game, 'click');
    if (config.game && config.openingUrl) {
        function reportVisible() {
            if (document.visibilityState !== 'visible' || document.prerendering) return;
            document.removeEventListener('visibilitychange', reportVisible);
            record(config.openingUrl, config.game, 'opening');
        }
        document.addEventListener('visibilitychange', reportVisible);
        reportVisible();
    }
})();

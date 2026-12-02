(() => {
    const target = document.getElementById('di-transfer').dataset.target;
    const known = ['snd:v1:stats', 'snd:v1:daily-results', 'snd:v1:preferences', 'snd:theme', 'dnevne-igrice-omiljene'];
    const data = {};
    let payload = '';
    try {
        const days = [];
        for (let i = 0; i < localStorage.length; i++) {
            const key = localStorage.key(i);
            if (/^oko-kustosa:v1:\d{4}-\d{2}-\d{2}:[a-f0-9]{12}$/.test(key || '')) days.push(key);
        }
        days.sort().reverse();
        for (const key of known.concat(days.slice(0, 45))) {
            const value = localStorage.getItem(key);
            if (value != null && value.length <= 10000) data[key] = value;
        }
        payload = encodeURIComponent(JSON.stringify({data,target}));
    } catch (_) {}
    location.replace('https://dnevneigre.rs/#prenos=' + payload);
})();

(() => {
    const shortcut = document.querySelector('[data-di-shortcut]');
    if (!shortcut) return;
    const link = shortcut.querySelector('.di-shortcut-link');
    const caption = shortcut.querySelector('.di-shortcut-caption');
    const status = shortcut.querySelector('.di-shortcut-status');
    const messages = {
        sr: 'Zaigraj još igara', en: 'Play more games', de: 'Weitere Spiele spielen', ru: 'Сыграй в другие игры',
    };
    const language = document.documentElement.lang.split('-')[0].toLowerCase();
    const label = messages[language] || messages.sr;
    let animation;
    document.addEventListener('dnevneigre:completed', ({detail}) => {
        shortcut.dataset.complete = '';
        caption.textContent = label;
        link.setAttribute('aria-label', label + ' – Dnevne igre');
        if (!detail?.animate) return;
        status.textContent = label;
        if (matchMedia('(prefers-reduced-motion: reduce)').matches) return;
        clearTimeout(animation);
        delete shortcut.dataset.celebrating;
        void shortcut.offsetWidth;
        shortcut.dataset.celebrating = '';
        animation = setTimeout(() => delete shortcut.dataset.celebrating, 1050);
    });
})();

// Shared navigation behavior. The panel remains available when JavaScript is absent.
(() => {
    'use strict';
    const mobile = matchMedia('(max-width: 1100px)');
    document.querySelectorAll('[data-di-header]').forEach(header => {
        const toggle = header.querySelector('[data-di-menu-toggle]');
        const panel = toggle && document.getElementById(toggle.getAttribute('aria-controls'));
        if (!toggle || !panel) return;
        function fitPanel() {
            const viewport = window.visualViewport;
            const bottom = (viewport?.height ?? innerHeight) + (viewport?.offsetTop ?? 0);
            panel.style.setProperty('--di-menu-max-height', Math.max(44, Math.floor(bottom - header.getBoundingClientRect().bottom - 20)) + 'px');
        }
        function setOpen(open, focus = false) {
            if (open && mobile.matches) fitPanel();
            header.dataset.diMenuOpen = String(open);
            toggle.setAttribute('aria-expanded', String(open));
            toggle.setAttribute('aria-label', open ? 'Zatvori meni' : 'Otvori meni');
            panel.inert = mobile.matches && !open;
            if (!open) panel.querySelectorAll('details[open]').forEach(el => { el.open = false; });
            if (focus) toggle.focus();
        }
        setOpen(false);
        header.classList.add('di-header-ready');
        toggle.hidden = false;
        const stickyHeader = header.closest('.site-header,.oko-top') || header;
        const updateScrollState = () => {
            if (scrollY > 24) stickyHeader.classList.add('di-is-scrolled');
            else if (scrollY < 4) stickyHeader.classList.remove('di-is-scrolled');
        };
        updateScrollState();
        const updateScrollOffset = () => {
            const top = parseFloat(getComputedStyle(stickyHeader).top) || 0;
            document.documentElement.style.setProperty('--di-sticky-offset', Math.ceil(stickyHeader.getBoundingClientRect().height + top + 12) + 'px');
        };
        new ResizeObserver(() => { updateScrollOffset(); if (toggle.getAttribute('aria-expanded') === 'true') fitPanel(); }).observe(stickyHeader);
        updateScrollOffset();
        toggle.addEventListener('click', () => setOpen(toggle.getAttribute('aria-expanded') !== 'true'));
        header.addEventListener('keydown', event => {
            if (event.key === 'Escape' && mobile.matches && toggle.getAttribute('aria-expanded') === 'true') {
                event.preventDefault(); setOpen(false, true);
            }
        });
        // Capture before the account dialog stores its return-focus target.
        panel.addEventListener('click', event => {
            if (mobile.matches && event.target.closest('a[href]')) setOpen(false, true);
        }, true);
        document.addEventListener('click', event => { if (!header.contains(event.target)) setOpen(false); });
        header.addEventListener('focusout', () => setTimeout(() => {
            if (!header.contains(document.activeElement)) setOpen(false);
        }, 0));
        mobile.addEventListener('change', () => setOpen(false));
        const fitOpenPanel = () => { if (mobile.matches && toggle.getAttribute('aria-expanded') === 'true') fitPanel(); };
        window.addEventListener('resize', fitOpenPanel);
        window.visualViewport?.addEventListener('resize', fitOpenPanel);
        window.addEventListener('scroll', () => { updateScrollState(); fitOpenPanel(); }, {passive:true});
        panel.querySelectorAll('.di-theme-picker').forEach(picker => {
            picker.addEventListener('keydown', event => {
                if (event.key === 'Escape' && picker.open) {
                    event.stopPropagation(); picker.open = false; picker.querySelector('summary').focus();
                }
            });
            document.addEventListener('click', event => { if (!picker.contains(event.target)) picker.open = false; });
        });
    });
})();

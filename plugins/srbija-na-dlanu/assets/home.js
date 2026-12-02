(() => {
    const carousel = document.querySelector('[data-snd-carousel]');
    const controls = carousel?.querySelector('.snd-banner-arrows');
    if (!controls) return;

    const track = carousel.querySelector('.snd-banner-track');
    const slides = [...track.children];
    const status = controls.querySelector('[data-banner-status]');
    const reducedMotion = matchMedia('(prefers-reduced-motion: reduce)');
    let active = 0;
    let settle;

    function position(index) {
        return slides[index].offsetLeft - slides[0].offsetLeft;
    }

    function move(index) {
        const next = (index + slides.length) % slides.length;
        active = next;
        track.scrollTo({left: position(next), behavior: reducedMotion.matches ? 'instant' : 'smooth'});
    }

    track.addEventListener('scroll', () => {
        clearTimeout(settle);
        settle = setTimeout(() => {
            const nearest = slides.reduce((best, slide, index) =>
                Math.abs(track.scrollLeft - position(index)) < Math.abs(track.scrollLeft - position(best)) ? index : best, 0);
            active = nearest;
            status.textContent = slides[nearest].querySelector('h2').textContent.trim();
        }, 100);
    }, {passive: true});

    track.addEventListener('keydown', (event) => {
        if (!['ArrowLeft', 'ArrowRight'].includes(event.key)) return;
        event.preventDefault();
        const focused = slides.indexOf(event.target);
        move((focused === -1 ? active : focused) + (event.key === 'ArrowRight' ? 1 : -1));
        if (focused !== -1) slides[active].focus({preventScroll: true});
    });
    controls.querySelectorAll('[data-banner-step]').forEach(button => {
        button.addEventListener('click', () => move(active + Number(button.dataset.bannerStep)));
    });

    carousel.dataset.ready = '';
    controls.hidden = false;
})();

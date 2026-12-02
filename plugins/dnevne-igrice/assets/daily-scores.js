(() => {
    const config = window.diDailyScores;
    const {labels, game} = config || {};

    function create(tag, className, text) {
        const element = document.createElement(tag);
        if (className) element.className = className;
        if (text != null) element.textContent = text;
        return element;
    }

    function context(detail) {
        if (game.startsWith('srbija-')) {
            if (detail?.mode !== 'daily') return null;
            return {
                anchor: document.querySelector('.snd-points-result'),
                day: detail.date,
                score: detail.score,
            };
        }
        const vuk = game === 'vukov-vez';
        const root = document.querySelector(vuk ? '[data-vv="results"]:not([hidden])' : '[data-oko="quiz"]');
        const result = root?.querySelector(vuk ? '[data-vv="final"]' : '.oko-point');
        const match = result?.textContent.match(/^\s*(\d{1,3})\s*\/\s*100\b/);
        if (!match) return null;
        return {
            anchor: vuk ? result : Array.from(root.querySelectorAll('.oko-result')).pop() || result,
            score: Number(match[1]),
            day: document.querySelector(vuk ? 'time[data-vv="date"]' : '.oko-date[datetime]')?.dateTime,
        };
    }

    function render(card, score, data, options) {
        const {labels, language, showEmpty = false} = options;
        const locale = language === 'sr' ? 'sr-Latn' : language;
        const percentages = new Intl.NumberFormat(locale, {style: 'percent', maximumFractionDigits: 1});
        card.setAttribute('aria-busy', 'false');
        card.replaceChildren(create('h3', '', labels.title));

        if (data.count || showEmpty) {
            const figure = create('figure', 'di-score-figure');
            figure.append(create('figcaption', '', labels.distribution));
            const scale = create('div', 'di-score-percentage-axis');
            scale.setAttribute('aria-hidden', 'true');
            for (const tick of [1, .75, .5, .25, 0]) scale.append(create('span', '', percentages.format(tick)));
            const plot = create('div', 'di-score-plot');
            const bars = create('ul', 'di-score-bars');
            bars.setAttribute('role', 'list');
            const mine = Math.min(9, Math.floor(score / 10));
            data.histogram.forEach((count, index) => {
                const range = (index * 10) + '–' + (index === 9 ? 100 : index * 10 + 9);
                const share = data.count ? count / data.count : 0;
                const details = [labels.range + ' ' + range, percentages.format(share)];
                if (index === mine && labels.ownRange) details.unshift(labels.ownRange);
                const text = details.join(' · ');
                const bar = create('li', index === mine ? 'is-mine' : '');
                const select = create('button', 'di-score-bin');
                select.type = 'button';
                select.disabled = data.count === 0;
                select.setAttribute('aria-label', text);
                select.setAttribute('aria-pressed', 'false');
                select.title = text;
                const column = create('span', 'di-score-bar');
                column.style.height = share * 100 + '%';
                column.setAttribute('aria-hidden', 'true');
                select.append(column);
                bar.append(select);
                bars.append(bar);
                select.addEventListener('click', () => {
                    const active = bars.querySelector('[aria-pressed="true"]');
                    active?.setAttribute('aria-pressed', 'false');
                    if (active !== select) select.setAttribute('aria-pressed', 'true');
                });
            });
            plot.append(bars);
            const axis = create('div', 'di-score-axis');
            for (let tick = 0; tick <= 100; tick += 10) axis.append(create('span', '', tick));
            axis.setAttribute('aria-hidden', 'true');
            figure.append(scale, plot, axis, create('div', 'di-score-axis-title', labels.points));
            card.append(figure);
        }
        if (data.compared === 0) {
            card.append(create('p', 'di-score-note', labels.early));
        } else if (data.lower > 0) {
            const percent = data.percent < 1 ? '<1' : data.percent;
            card.append(create('p', 'di-score-percent', labels.better.replace('{percent}', percent)));
        }
    }

    window.diRenderDailyScores = render;

    async function load(card, day, score) {
        card.setAttribute('aria-busy', 'true');
        card.querySelector('.di-score-note')?.remove();
        const url = new URL(config.endpoint, location.href);
        url.searchParams.set('game', game);
        url.searchParams.set('day', day);
        url.searchParams.set('score', score);
        try {
            const response = await fetch(url, {
                cache: 'no-store',
                headers: config.nonce ? {'X-WP-Nonce': config.nonce} : {},
            });
            if (!response.ok) throw new Error('Daily scores unavailable');
            const data = await response.json();
            if (card.isConnected) render(card, score, data, config);
        } catch {
            if (!card.isConnected) return;
            card.setAttribute('aria-busy', 'false');
            const button = create('button', 'di-score-retry', labels.retry);
            button.type = 'button';
            button.addEventListener('click', () => {
                button.remove();
                load(card, day, score);
            });
            card.append(create('p', 'di-score-note', labels.unavailable), button);
        }
    }

    function mount(detail) {
        const result = context(detail);
        if (!result?.anchor || !Number.isInteger(result.score) || result.score < 0 || result.score > 100
            || !/^\d{4}-\d{2}-\d{2}$/.test(result.day || '')
            || result.anchor.nextElementSibling?.classList.contains('di-score-card')) return;
        const card = create('section', 'di-score-card');
        card.setAttribute('aria-label', labels.title);
        card.append(create('h3', '', labels.title));
        result.anchor.after(card);
        load(card, result.day, result.score);
    }

    if (!config) return;
    document.addEventListener('dnevneigre:completed', event => queueMicrotask(() => mount(event.detail)));
    mount();
})();

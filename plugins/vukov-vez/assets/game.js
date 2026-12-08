(() => {
    const app = document.getElementById('vv-app');
    const settings = document.getElementById('vv-config');
    if (!app || !settings) return;

    const config = JSON.parse(settings.textContent);
    const labels = config.labels;
    const get = key => app.querySelector('[data-vv="' + key + '"]');
    const reduce = matchMedia('(prefers-reduced-motion: reduce)');
    const ns = 'http://www.w3.org/2000/svg';

    class ThreadRenderer {
        constructor(board, svg) {
            this.board = board;
            this.svg = svg;
            this.pairs = new Map();
            this.frame = 0;
            this.observer = new ResizeObserver(() => this.reflow());
            this.observer.observe(board);
        }

        anchor(card, box) {
            const knot = card.querySelector('.vv-knot').getBoundingClientRect();
            return {x: knot.left + knot.width / 2 - box.left, y: knot.top + knot.height / 2 - box.top};
        }

        connect(word, definition, color, source = null) {
            if (this.pairs.has(word.dataset.id)) return;

            const group = document.createElementNS(ns, 'g');
            group.classList.add('vv-thread');
            group.style.setProperty('--vv-thread', 'var(' + color + ')');
            for (const layer of ['shadow', 'fiber', 'shine']) {
                const path = document.createElementNS(ns, 'path');
                path.classList.add('vv-thread-' + layer);
                path.setAttribute('pathLength', '1');
                group.append(path);
            }
            const from = source === definition ? definition : word;
            const to = from === word ? definition : word;
            this.pairs.set(word.dataset.id, {from, to, group, animate: !!source && config.animation && !reduce.matches});
            this.observer.observe(word);
            this.observer.observe(definition);
            this.reflow();
        }

        reflow() {
            if (!this.frame && !this.disposed) {
                this.frame = requestAnimationFrame(() => this.render());
            }
        }

        render() {
            this.frame = 0;
            if (this.board.hidden || !this.pairs.size) return;

            const box = this.svg.getBoundingClientRect();
            this.svg.setAttribute('viewBox', '0 0 ' + box.width + ' ' + box.height);
            for (const {from, to, group, animate} of this.pairs.values()) {
                const a = this.anchor(from, box);
                const b = this.anchor(to, box);
                const sag = Math.min(10, Math.abs(a.x - b.x) * .11);
                const path = 'M' + a.x + ' ' + a.y + ' Q' + (a.x + b.x) / 2 + ' '
                    + ((a.y + b.y) / 2 + sag * 2) + ' ' + b.x + ' ' + b.y;
                for (const layer of group.children) layer.setAttribute('d', path);
                if (!group.parentNode) {
                    if (animate) group.setAttribute('data-draw', '');
                    this.svg.append(group);
                }
            }
        }

        reset() {
            cancelAnimationFrame(this.frame);
            this.frame = 0;
            this.observer.disconnect();
            this.observer.observe(this.board);
            this.pairs.clear();
            this.svg.replaceChildren();
        }

        dispose() {
            this.disposed = true;
            cancelAnimationFrame(this.frame);
            this.observer.disconnect();
        }
    }

    function announce(text = '', tone = '') {
        const status = get('status');
        status.dataset.tone = tone;
        status.textContent = text;
    }

    async function request(url, payload, token) {
        const headers = {Accept: 'application/json'};
        if (config.nonce) headers['X-WP-Nonce'] = config.nonce;
        const options = {method: payload ? 'POST' : 'GET', credentials: 'same-origin', cache: 'no-store', headers};
        if (payload) {
            headers['Content-Type'] = 'application/json';
            headers['X-VV-Token'] = token;
            options.body = JSON.stringify(payload);
        }
        const response = await fetch(url, options);
        const data = await response.json();
        if (!response.ok) {
            throw new Error(data.code || 'network');
        }
        return data;
    }

    class MatchingGame {
        constructor() {
            this.cards = new Map();
            this.threads = new ThreadRenderer(get('board'), get('threads'));
            get('retry').addEventListener('click', () => this.load());
            get('board').addEventListener('keydown', event => {
                if (event.key === 'Escape' && this.selected) {
                    event.preventDefault();
                    this.select(null);
                    announce(labels.pick);
                }
            });
            get('share').addEventListener('click', () => this.share());
        }

        async load() {
            if (this.loading || this.busy) return;
            this.loading = true;
            const loader = get('loader');
            loader.hidden = false;
            announce();
            get('retry').hidden = true;
            try {
                const data = await request(config.daily);
                this.state = data;
                this.select(null);
                this.threads.reset();
                this.cards.clear();
                const date = new Intl.DateTimeFormat('sr-Latn', {dateStyle: 'medium', timeZone: 'Europe/Belgrade'})
                    .format(new Date(data.date + 'T12:00:00Z'));
                this.dateLabel = date;
                get('date').dateTime = data.date;
                get('date').textContent = date;
                get('board').hidden = get('summary').hidden = get('progress').hidden = !data.available;
                get('results').hidden = true;
                if (!data.available) {
                    announce(labels.unavailable);
                    return;
                }
                get('pairs').replaceChildren(...data.word.flatMap((word, index) => [
                    this.card('word', word),
                    this.card('definition', data.definition[index]),
                ]));
                this.update(data);
                announce(data.completed ? '' : labels.pick);
            } catch {
                announce(labels.network, 'error');
                get('retry').hidden = false;
                return;
            } finally {
                loader.hidden = true;
                this.loading = false;
            }
        }

        card(side, item) {
            const button = document.createElement('button');
            button.type = 'button';
            button.className = 'vv-card';
            button.dataset.side = side;
            button.dataset.id = item.id;
            button.setAttribute('aria-pressed', 'false');
            button.setAttribute('aria-describedby', 'vv-' + side + '-heading');
            const text = document.createElement('span');
            text.textContent = item.text;
            const knot = document.createElement('span');
            knot.className = 'vv-knot';
            knot.setAttribute('aria-hidden', 'true');
            button.append(text, knot);
            button.addEventListener('click', () => this.choose(button));
            this.cards.set(item.id, button);
            return button;
        }

        select(card) {
            this.missed?.removeAttribute('data-missed');
            this.missed = null;
            this.selected?.setAttribute('aria-pressed', 'false');
            this.selected = card;
            card?.setAttribute('aria-pressed', 'true');
        }

        async choose(card) {
            if (this.busy || this.loading || this.state.completed || card.hasAttribute('data-solved')) return;
            const source = this.selected;
            if (!source || source === card || source.dataset.side === card.dataset.side) {
                this.select(source === card ? null : card);
                announce(!this.selected ? labels.pick : card.dataset.side === 'word'
                    ? card.firstElementChild.textContent + ' · ' + labels.right_pick
                    : labels.left_pick);
                return;
            }
            this.busy = true;
            get('retry').hidden = true;
            this.select(null);
            for (const button of [source, card]) {
                button.dataset.attempt = '';
                button.setAttribute('aria-busy', 'true');
            }
            announce(labels.checking);
            const [word, definition] = card.dataset.side === 'word' ? [card, source] : [source, card];
            try {
                const result = await request(config.match, {
                    challenge_id: this.state.date,
                    edition: this.state.edition,
                    word_token: word.dataset.id,
                    definition_token: definition.dataset.id,
                }, this.state.csrf);
                this.update(result, result.correct && !result.duplicate ? {word: word.dataset.id, source} : null);
                if (result.correct === false && !source.hasAttribute('data-solved')) {
                    this.select(source);
                }
                if (result.duplicate) announce(labels.duplicate);
                else if (result.correct) announce(labels.correct, 'success');
                else if (result.correct === false) {
                    if (!card.hasAttribute('data-solved')) {
                        this.missed = card;
                        card.dataset.missed = '';
                    }
                    announce(labels.incorrect, 'error');
                } else announce(labels.pick);
                if (result.completed) {
                    get('results').querySelector('h3').focus({preventScroll: true});
                }
            } catch (error) {
                this.select(source);
                const expired = error.message === 'vv_expired';
                const rate = error.message === 'vv_rate';
                const editionChanged = error.message === 'vv_edition';
                announce(editionChanged ? labels.edition :
                    expired ? labels.expired : rate ? labels.rate : labels.network, 'error');
                get('retry').hidden = rate;
            } finally {
                for (const button of [source, card]) {
                    delete button.dataset.attempt;
                    button.removeAttribute('aria-busy');
                }
                this.busy = false;
            }
        }

        update(data, animated = null) {
            Object.assign(this.state, data);
            get('solved').textContent = data.solved.length + '/10';
            get('score').textContent = data.score + '/100';
            get('mistakes').textContent = data.mistakes;
            Array.from(get('progress').children).forEach((piece, index) => piece.toggleAttribute('data-done', index < data.solved.length));
            data.solved.forEach((pair, index) => {
                const word = this.cards.get(pair.word), meaning = this.cards.get(pair.definition);
                const color = '--vv-thread-' + index % 4;
                for (const [button, partner] of [[word, meaning], [meaning, word]]) {
                    button.dataset.solved = '';
                    button.setAttribute('aria-disabled', 'true');
                    button.setAttribute('aria-pressed', 'false');
                    button.setAttribute('aria-label', button.firstElementChild.textContent + ' · ' +
                        labels.connected_to + ' ' + partner.firstElementChild.textContent);
                    button.tabIndex = -1;
                    button.style.setProperty('--vv-knot', 'var(' + color + ')');
                    button.querySelector('.vv-knot').textContent = index + 1;
                }
                this.threads.connect(word, meaning, color, animated?.word === pair.word ? animated.source : null);
            });
            if (data.completed) this.renderResult(data, Boolean(animated));
        }

        renderResult(data, animate) {
            get('results').hidden = false;
            document.dispatchEvent(new CustomEvent('dnevneigre:completed', {detail: {animate}}));
            get('final').textContent = data.score + '/100 · ' + labels.errors + ' ' + data.mistakes;
            const cards = data.dictionary.map(item => {
                const card = document.createElement('div');
                const key = document.createElement('dt');
                const value = document.createElement('dd');
                key.textContent = item.word + (item.cyrl ? ' · ' + item.cyrl : '');
                value.textContent = item.definition;
                for (const note of [item.region, item.note, item.example].filter(Boolean)) {
                    const detail = document.createElement('small');
                    detail.textContent = note;
                    value.append(detail);
                }
                if (item.source && /^https?:\/\//i.test(item.source)) {
                    const link = document.createElement('a');
                    link.href = item.source;
                    link.textContent = labels.source;
                    value.append(' ', link);
                }
                card.append(key, value);
                return card;
            });
            get('dictionary').replaceChildren(...cards);
            const count = () => {
                const seconds = Math.max(0, Math.ceil((this.state.next - Date.now()) / 1000));
                get('countdown').textContent = [Math.floor(seconds / 3600), Math.floor(seconds % 3600 / 60), seconds % 60]
                    .map(value => String(value).padStart(2, '0')).join(':');
                if (!seconds) {
                    get('retry').hidden = false;
                    clearInterval(this.timer);
                }
            };
            clearInterval(this.timer);
            this.timer = setInterval(count, 1000);
            count();
        }

        async share() {
            const text = 'Vukov vez — ' + this.dateLabel + '\n🧵 10/10 · ' + this.state.score + '/100\n' + labels.errors + ': ' + this.state.mistakes + '\n#DnevneIgre';
            try {
                if (navigator.share) await navigator.share({title: 'Vukov vez', text, url: config.url});
                else {
                    await navigator.clipboard.writeText(text + '\n' + config.url);
                    get('shared').textContent = labels.shared;
                }
            } catch (error) {
                if (error.name !== 'AbortError') get('shared').textContent = text + ' ' + config.url;
            }
        }
    }

    const theme = get('theme');
    const prefersDark = matchMedia('(prefers-color-scheme: dark)');
    const root = document.documentElement;
    const themeKey = 'dnevne-igrice-tema';
    let weave;
    const isDark = () => root.dataset.vvTheme ? root.dataset.vvTheme === 'dark' : prefersDark.matches;
    function labelTheme() {
        theme.toggleAttribute('data-dark', isDark());
        theme.setAttribute('aria-label', isDark() ? labels.light : labels.dark);
        theme.title = isDark() ? labels.light : labels.dark;
    }
    theme.hidden = false;
    labelTheme();
    prefersDark.addEventListener('change', labelTheme);
    theme.addEventListener('click', () => {
        root.dataset.vvTheme = isDark() ? 'light' : 'dark';
        try { localStorage.setItem(themeKey, root.dataset.vvTheme); } catch {}
        if (!reduce.matches) {
            delete app.dataset.weaving;
            void app.offsetWidth;
            app.dataset.weaving = '';
            clearTimeout(weave);
            weave = setTimeout(() => delete app.dataset.weaving, 790);
        }
        labelTheme();
    });

    for (const key of ['help', 'privacy']) {
        const opener = get(key), dialog = get(key + '-dialog');
        if (typeof dialog.showModal !== 'function') continue;
        opener.hidden = false;
        opener.addEventListener('click', event => {
            event.preventDefault();
            dialog.showModal();
        });
        dialog.addEventListener('click', event => {
            if (event.target === dialog) dialog.close();
        });
    }

    get('start').addEventListener('click', () => document.getElementById('vv-game').focus({preventScroll: true}));
    const game = new MatchingGame();
    game.load();
    addEventListener('pagehide', event => {
        if (!event.persisted) game.threads.dispose();
    });
})();

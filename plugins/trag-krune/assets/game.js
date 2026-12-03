(() => {
    'use strict';

    const game = document.querySelector('[data-tk-game]');
    const page = document.documentElement;
    const panel = game.querySelector('.tk-panel');
    const retry = game.querySelector('[data-action="retry"]');
    const spinner = game.querySelector('.tk-spinner');
    const loaderTitle = panel.querySelector('#tk-panel-title');
    const theme = game.querySelector('.tk-theme');
    const scriptControls = [...game.querySelectorAll('[data-script]')];
    const motion = matchMedia('(prefers-reduced-motion: reduce)');
    const system = matchMedia('(prefers-color-scheme: dark)');
    const themeKey = 'dnevne-igrice-tema';
    const scriptKey = 'trag-krune-pismo';
    const preview = game.dataset.preview === 'true';
    const errorMessage = game.querySelector('.tk-error');
    const scoreNumber = game.querySelector('.tk-score-visible');
    const scoreReader = game.querySelector('.tk-score-reader');
    const segments = game.querySelector('.tk-segments');

    const latin = 'a b v g d đ e ž z i j k l lj m n nj o p r s t ć u f h c č dž š'.split(' ');
    const cyrillic = 'а б в г д ђ е ж з и ј к л љ м н њ о п р с т ћ у ф х ц ч џ ш'.split(' ');
    const alphabet = Object.fromEntries(latin.map((letter, index) => [letter, cyrillic[index]]));

    let script = getPreference(scriptKey) === 'Cyrl' ? 'Cyrl' : 'Latn';
    let phase = 'loading';
    let round = null;
    let busy = false;
    let transition = false;
    let scoreFrame;
    let themeChange;

    function getPreference(key) {
        try { return localStorage.getItem(key); } catch (error) { return null; }
    }

    function savePreference(key, value) {
        try { localStorage.setItem(key, value); } catch (error) { /* Continue for this view. */ }
    }

    function translate(value) {
        if (typeof value === 'object' && value !== null) {
            return (script === 'Cyrl' && value.cyrl) || translate(value.latn);
        }
        if (script !== 'Cyrl' || typeof value !== 'string') return value;
        const parts = value.split(/(\b(?:[IVXLCDM]{2,}|I|V|X)\b)/g);
        return parts.map((part, index) => {
            if (index % 2) return part;
            return part.replace(/dž|lj|nj|[abvgdđežzijklmnoprstćufhcčš]/gi, token => {
                const character = alphabet[token.toLowerCase()];
                return token[0] === token[0].toUpperCase() ? character.toUpperCase() : character;
            });
        }).join('');
    }

    function node(tag, className, text) {
        const element = document.createElement(tag);
        if (className) element.className = className;
        if (text !== undefined) element.textContent = translate(text);
        return element;
    }

    function action(label, className, arrow) {
        const button = node('button', className, label);
        button.type = 'button';
        if (arrow) {
            const icon = node('span', '', '→');
            icon.setAttribute('aria-hidden', 'true');
            button.append(icon);
        }
        return button;
    }

    function themeValue() {
        return page.dataset.tkTheme || (system.matches ? 'dark' : 'light');
    }

    function syncTheme() {
        theme.setAttribute('aria-label', translate('Tamna tema'));
        theme.setAttribute('aria-pressed', String(themeValue() === 'dark'));
    }

    function changeTheme() {
        if (themeChange) return;
        const next = themeValue() === 'dark' ? 'light' : 'dark';
        const apply = () => {
            page.dataset.tkTheme = next;
            savePreference(themeKey, next);
            syncTheme();
        };
        if (motion.matches || typeof document.startViewTransition !== 'function') {
            apply();
            return;
        }
        const box = theme.getBoundingClientRect();
        const x = box.left + box.width / 2;
        const y = box.top + box.height / 2;
        const radius = Math.hypot(Math.max(x, innerWidth - x), Math.max(y, innerHeight - y));
        page.classList.add('tk-reveal');
        themeChange = document.startViewTransition(apply);
        themeChange.updateCallbackDone.catch(() => {});
        themeChange.ready.then(() => {
            return page.animate({
                clipPath: [`circle(0px at ${x}px ${y}px)`, `circle(${radius}px at ${x}px ${y}px)`],
            }, {
                duration: 600, easing: 'cubic-bezier(.22,.68,.23,1)', fill: 'both',
                pseudoElement: '::view-transition-new(root)',
            }).finished;
        }).catch(() => { /* The theme still changes if the browser interrupts the snapshot. */ });
        themeChange.finished.catch(() => {}).finally(() => {
            page.classList.remove('tk-reveal');
            themeChange = null;
        });
    }

    function setScript(value) {
        script = value;
        page.lang = `sr-${script}`;
        savePreference(scriptKey, script);
        document.querySelectorAll('[data-tk-text]').forEach(element => {
            element.textContent = translate(element.dataset.tkText);
        });
        document.querySelectorAll('[data-tk-label]').forEach(element => {
            element.setAttribute('aria-label', translate(element.dataset.tkLabel));
        });
        scriptControls.forEach(button => button.setAttribute('aria-pressed', String(button.dataset.script === script)));
        syncTheme();
        if (phase !== 'loading' && !busy && !transition) render();
        updateProgress(false);
    }

    function updateProgress(animate) {
        const total = round?.total ?? 5;
        const answered = round?.answered ?? 0;
        const score = round?.score ?? 0;
        game.querySelector('.tk-counter').textContent = `${answered} / ${total}`;
        segments.setAttribute('aria-valuemax', total);
        segments.setAttribute('aria-valuenow', answered);
        if (segments.children.length !== total) {
            segments.replaceChildren(...Array.from({length: total}, () => node('span')));
        }
        [...segments.children].forEach((segment, index) => {
            segment.classList.toggle('tk-segment-filled', index < answered);
        });
        scoreReader.textContent = `${score} / 100`;

        cancelAnimationFrame(scoreFrame);
        const current = Number(scoreNumber.textContent);
        if (!animate || motion.matches || current === score) {
            scoreNumber.textContent = score;
            return;
        }
        const begin = performance.now();
        function count(now) {
            const elapsed = Math.min(1, (now - begin) / 340);
            scoreNumber.textContent = Math.round(current + (score - current) * (1 - (1 - elapsed) ** 2));
            if (elapsed < 1) scoreFrame = requestAnimationFrame(count);
        }
        scoreFrame = requestAnimationFrame(count);
    }

    function checkedRound(value) {
        if (!value || typeof value.id !== 'string' || !/^\d{4}-\d{2}-\d{2}$/.test(value.day) || value.total !== 5 ||
            !Number.isInteger(value.answered) || value.answered < 0 || value.answered > value.total ||
            !Number.isInteger(value.score) || value.score < 0 || value.score > 100 ||
            !Number.isInteger(value.hints) || value.hints < 0 || value.hints > 5 ||
            (!value.question && value.answered !== value.total) ||
            (value.question && (!value.question.id || value.question.choices?.length !== 4))) {
            throw new Error('Invalid round response');
        }
        return value;
    }

    function showError(message, reload = false) {
        errorMessage.textContent = message ? translate(message) : '';
        errorMessage.hidden = !message;
        if (reload) {
            const button = action('Osveži stranicu', 'tk-quiet');
            button.addEventListener('click', () => location.reload());
            errorMessage.append(' ', button);
        }
    }

    async function request(payload) {
        const headers = {'Accept': 'application/json'};
        if (game.dataset.nonce) headers['X-WP-Nonce'] = game.dataset.nonce;
        let body;
        if (preview) {
            body = new URLSearchParams({
                action: 'tk_preview_round', _ajax_nonce: game.dataset.token,
                round_request: JSON.stringify(payload),
            });
        } else {
            headers['Content-Type'] = 'application/json';
            headers['X-Trag-Krune'] = game.dataset.token;
            body = JSON.stringify(payload);
        }
        const controller = new AbortController();
        const deadline = setTimeout(() => controller.abort(), 12000);
        try {
            const response = await fetch(game.dataset.endpoint, {
                method: 'POST', credentials: 'same-origin', cache: 'no-store',
                headers, body, signal: controller.signal,
            });
            const envelope = await response.json();
            const result = preview ? envelope.data : envelope;
            if (!response.ok || (preview && !envelope.success)) {
                const notice = preview ? result?.[0] : result;
                const error = new Error('Round request failed');
                error.notice = notice?.message;
                error.reload = notice?.code === 'tk_new_day' || notice?.code === 'tk_session';
                throw error;
            }
            return checkedRound(result.round);
        } finally {
            clearTimeout(deadline);
        }
    }

    async function play(command, trigger, choiceId) {
        if (busy || transition) return;
        busy = true;
        const previous = round;
        const isAnswer = command === 'answer';
        const isHint = command === 'hint';
        const silent = command === 'state';
        const blocked = isAnswer || isHint ? [...panel.querySelectorAll('.tk-choice, .tk-hint-toggle')] : trigger ? [trigger] : [];
        blocked.forEach(button => { button.disabled = true; });
        if (isAnswer) trigger.classList.add('tk-choice-pending');
        if (silent) {
            retry.hidden = true;
            spinner.hidden = false;
            loaderTitle.dataset.tkText = 'Učitavamo današnji izazov…';
            loaderTitle.textContent = translate(loaderTitle.dataset.tkText);
        }
        panel.setAttribute('aria-busy', 'true');
        showError('');
        try {
            round = await request({
                command, day: previous?.day, roundId: previous?.id,
                questionId: previous?.question?.id, choiceId,
            });
            if ((isAnswer || isHint) && round.question?.id === previous?.question?.id) {
                render();
                updateProgress(true);
                panel.querySelector(round.feedback ? '.tk-feedback' : '#tk-hint')?.focus();
            } else {
                await move(round.question ? 'question' : 'result', !silent);
            }
        } catch (error) {
            blocked.forEach(button => { button.disabled = false; });
            if (isAnswer) trigger.classList.remove('tk-choice-pending');
            if (silent) {
                spinner.hidden = true;
                loaderTitle.dataset.tkText = 'Učitavanje je prekinuto.';
                loaderTitle.textContent = translate(loaderTitle.dataset.tkText);
                retry.hidden = false;
            }
            if (trigger?.isConnected && !trigger.hidden) trigger.focus();
            showError(error.notice || 'Veza sa igrom je prekinuta. Pokušaj ponovo.', error.reload);
        } finally {
            busy = false;
            panel.removeAttribute('aria-busy');
        }
    }

    function render() {
        panel.className = `tk-panel tk-panel-mode-${phase}`;
        if (phase === 'question') {
            renderQuestion();
        } else if (phase === 'result') {
            renderResult();
        }
    }

    function heading(text, className) {
        const title = node('h2', className, text);
        title.id = 'tk-panel-title';
        title.tabIndex = -1;
        return title;
    }

    function makeArt(question) {
        if (!question.image?.url) return null;
        const art = node('div', 'tk-art tk-portrait');
        const figure = node('figure');
        const image = node('img');
        image.src = question.image.url;
        image.alt = translate(question.image.alt);
        figure.append(image);
        if (question.image.caption) figure.append(node('figcaption', '', question.image.caption));
        art.append(figure);
        image.addEventListener('error', () => {
            image.replaceWith(node('p', 'tk-art-fallback', 'Portret trenutno nije dostupan. Otvori trag za pomoć.'));
        }, {once: true});
        return art;
    }

    function mark(kind) {
        const namespace = 'http://www.w3.org/2000/svg';
        const svg = document.createElementNS(namespace, 'svg');
        const path = document.createElementNS(namespace, 'path');
        svg.setAttribute('viewBox', '0 0 16 16');
        svg.setAttribute('class', 'tk-choice-mark');
        svg.setAttribute('aria-hidden', 'true');
        path.setAttribute('d', kind === 'correct' ? 'm3 8 3 3 7-7' : 'm4 4 8 8m0-8-8 8');
        svg.append(path);
        return svg;
    }

    function renderQuestion() {
        const {question, feedback, answered, total} = round;
        const art = makeArt(question);
        panel.classList.toggle('tk-panel-split', Boolean(art));
        const content = node('div', 'tk-panel-content');
        const number = answered + (feedback ? 0 : 1);
        content.append(node('span', 'tk-question-number', `Pitanje ${number} / ${total}`),
            heading(question.prompt, 'tk-question-title'));

        const choices = node('div', 'tk-choices');
        choices.setAttribute('role', 'group');
        choices.setAttribute('aria-labelledby', 'tk-panel-title');
        question.choices.forEach((choice, index) => {
            const button = action(undefined, 'tk-choice');
            const key = node('span', 'tk-choice-key');
            key.textContent = (script === 'Cyrl' ? 'АБВГ' : 'ABCD')[index];
            key.setAttribute('aria-hidden', 'true');
            button.append(key, node('span', 'tk-choice-text', choice.text));
            if (feedback) {
                button.disabled = true;
                const correct = choice.id === feedback.correctId;
                const wrong = !correct && choice.id === feedback.choiceId;
                if (correct || wrong) {
                    button.classList.add(correct ? 'tk-choice-correct' : 'tk-choice-wrong');
                    button.append(mark(correct ? 'correct' : 'wrong'));
                    button.append(node('span', 'tk-visually-hidden', correct ? 'Tačan odgovor' : 'Tvoj odgovor, netačno'));
                }
            } else {
                button.addEventListener('click', () => play('answer', button, choice.id));
            }
            choices.append(button);
        });
        content.append(choices);

        if (question.hasHint && !feedback) {
            if (question.hint) {
                const hint = node('div', 'tk-hint', question.hint);
                hint.id = 'tk-hint';
                hint.tabIndex = -1;
                content.append(hint);
            } else {
                const openHint = action('Otvori trag · −5 poena', 'tk-secondary tk-hint-toggle');
                openHint.addEventListener('click', () => play('hint', openHint));
                content.append(openHint);
            }
        }
        if (feedback) {
            const summary = node('div', feedback.correct ? 'tk-feedback' : 'tk-feedback tk-feedback-wrong');
            summary.tabIndex = -1;
            const correct = question.choices.find(choice => choice.id === feedback.correctId);
            const label = node('strong', '', feedback.correct ? 'Tačno!' : 'Netačno.');
            summary.append(label);
            if (!feedback.correct && correct) {
                label.append(' ', translate('Tačan odgovor je'), ' ', translate(correct.text), '.');
            }
            if (feedback.detail) summary.append(node('p', '', feedback.detail));

            const next = action(answered === total ? 'Pogledaj rezultat' : 'Sledeće pitanje', 'tk-primary', true);
            next.addEventListener('click', () => play('advance', next));
            const controls = node('div', 'tk-step-actions');
            controls.append(next);
            content.append(summary, controls);
        }
        panel.replaceChildren(...(art ? [art, content] : [content]));
    }

    function renderResult() {
        const content = node('div', 'tk-result-summary');
        const top = node('div', 'tk-result-top');
        const seal = node('span', 'tk-result-seal');
        seal.setAttribute('aria-hidden', 'true');
        const info = node('div', 'tk-result-info');
        info.append(heading('Tvoj rezultat', 'tk-panel-title'),
            node('p', '', `Današnji vladar je ${round.ruler}.`));
        top.append(info, seal);

        const score = node('strong', 'tk-result-score', round.score);
        score.append(node('span', 'tk-result-total', ' / 100'));
        const breakdown = node('dl', 'tk-result-breakdown');
        const stats = [
            ['Tačni odgovori', `${round.correct} / ${round.total}`],
            ['Otvoreni tragovi', round.hints ? `${round.hints} · −${round.hints * 5}` : '0'],
        ];
        for (const [label, value] of stats) {
            const stat = node('div');
            stat.append(node('dt', '', label), node('dd', '', value));
            breakdown.append(stat);
        }
        const share = action(preview ? 'Kopiraj probni rezultat' : 'Podeli rezultat', 'tk-primary');
        const feedback = node('p', 'tk-share-message');
        feedback.setAttribute('role', 'status');
        share.addEventListener('click', () => shareResult(feedback));
        const actions = node('div', 'tk-actions');
        actions.append(share, node('span', 'tk-result-next', 'Novi izazov u ponoć.'));
        content.append(top, score, breakdown, actions, feedback);
        if (round.source) {
            const source = node('p', 'tk-image-source');
            const link = node('a', '', 'Izvor portreta');
            link.href = round.source.url;
            link.target = '_blank';
            link.rel = 'noopener';
            source.append(link, ' · ', translate(round.source.credit));
            content.append(source);
        }

        const comparison = node('section', 'di-score-card tk-result-comparison');
        comparison.setAttribute('aria-label', translate('Rezultati dana'));
        if (round.comparison && window.diRenderDailyScores) {
            const labels = Object.fromEntries(Object.entries({
                title: 'Rezultati dana',
                distribution: 'Raspodela poena', points: 'Poeni', range: 'Raspon poena',
                ownRange: 'Tvoj raspon',
                better: 'Osvojio si više poena od {percent}% ostalih igrača.',
                early: 'Još se prikupljaju rezultati za poređenje.',
            }).map(([key, value]) => [key, value.split('{percent}').map(translate).join('{percent}')]));
            window.diRenderDailyScores(comparison, round.score, round.comparison, {
                labels, language: `sr-${script}`, showEmpty: true,
            });
        } else {
            comparison.append(node('h3', '', 'Rezultati dana'),
                node('p', 'di-score-note', 'Poređenje rezultata trenutno nije dostupno.'));
        }
        panel.replaceChildren(content, comparison);
        if (round.fact) {
            const fact = node('aside', 'tk-ruler-fact');
            const link = node('a', '', 'Izvor zanimljivosti');
            link.href = round.fact.url;
            link.target = '_blank';
            link.rel = 'noopener';
            fact.append(node('h3', '', 'Zanimljivost o vladaru'), node('p', '', round.fact.text), link);
            panel.append(fact);
        }
    }

    async function shareResult(status) {
        const date = new Intl.DateTimeFormat(`sr-${script}`, {timeZone: 'UTC', dateStyle: 'medium'})
            .format(new Date(`${round.day}T00:00:00Z`));
        const score = translate(`Trag krune · ${date} · ${round.score}/100 poena`);
        const message = preview ? translate('Probni rezultat') + ' · ' + score : score + '\n' + game.dataset.url;
        try {
            if (!preview && navigator.share) {
                await navigator.share({title: translate('Trag krune'), text: score, url: game.dataset.url});
                return;
            }
            await navigator.clipboard.writeText(message);
            status.textContent = translate('Rezultat je kopiran.');
        } catch (error) {
            if (error.name !== 'AbortError') status.textContent = message;
        }
    }

    async function move(next, interactive) {
        if (transition) return;
        transition = true;
        panel.inert = true;
        const animate = interactive && !motion.matches && typeof panel.animate === 'function';
        if (animate) {
            await panel.animate([{opacity: 1}, {opacity: 0, transform: 'translateY(-3px)'}],
                {duration: 120, easing: 'ease-in'}).finished.catch(() => {});
        }
        phase = next;
        render();
        updateProgress(false);
        if (animate) {
            await panel.animate([{opacity: 0, transform: 'translateY(5px)'}, {opacity: 1, transform: 'none'}],
                {duration: 180, easing: 'ease-out'}).finished.catch(() => {});
        }
        panel.inert = false;
        transition = false;
        if (interactive) panel.querySelector('#tk-panel-title').focus();
        if (next === 'result') {
            document.dispatchEvent(new CustomEvent('dnevneigre:completed', {detail: {animate: interactive}}));
        }
    }

    setScript(script);
    retry.addEventListener('click', () => play('state', retry));
    theme.hidden = false;
    theme.addEventListener('click', changeTheme);
    system.addEventListener('change', syncTheme);
    game.querySelector('.tk-script').hidden = false;
    scriptControls.forEach(button => button.addEventListener('click', () => {
        if (!busy && !transition) setScript(button.dataset.script);
    }));
    game.querySelectorAll('[data-dialog]').forEach(trigger => {
        const dialog = document.getElementById(trigger.dataset.dialog);
        trigger.hidden = false;
        trigger.addEventListener('click', () => dialog.showModal());
    });
    play('state');
})();

(() => {
    'use strict';

    const app = document.getElementById('oko-kustosa');
    const get = name => app.querySelector('[data-oko="' + name + '"]');
    const { id, date, year, questions, answer, state, nonce, token } = JSON.parse(document.getElementById('oko-podaci').textContent);
    const key = 'oko-kustosa:v1:' + date + ':' + id;
    const quiz = get('quiz');
    const esc = value => String(value).replace(/[&<>"']/g, character => ({
        '&': '&amp;', '<': '&lt;', '>': '&gt;', '"': '&quot;', "'": '&#39;'
    })[character]);
    let answers = [];
    let reviewing = false;

    function restore() {
        try {
            const stored = JSON.parse(localStorage.getItem(key));
            const saved = Array.isArray(stored) ? stored : stored?.answers;
            if (Array.isArray(saved) && saved.length <= questions.length && saved.every((guess, step) => {
                if (step === 2) return Number.isInteger(guess) && guess >= 1700 && guess <= year;
                return (Number.isInteger(guess) && guess >= 0 && guess <= 3)
                    || questions[step].options.some(option => option.value === guess);
            })) {
                answers = saved;
                reviewing = saved.length > 0 && stored?.reviewing === true;
            }
        } catch (_) {}
    }

    function save() {
        try { localStorage.setItem(key, JSON.stringify({ answers, reviewing })); } catch (_) {}
    }

    async function request(data, endpoint = answer) {
        const response = await fetch(endpoint, {
            method: 'POST', credentials: 'same-origin', cache: 'no-store', headers: { 'Content-Type': 'application/json', 'X-OKO-Token': token, ...(nonce ? {'X-WP-Nonce':nonce} : {}) },
            body: JSON.stringify({ day: date, ...data })
        });
        const result = await response.json();
        if (!response.ok) throw new Error(result.message || 'Pokušaj ponovo.');
        return result;
    }

    function notice(text) {
        quiz.querySelector('[data-error]').textContent = text;
    }

    function progress(step) {
        return '<ol class="oko-progress" aria-label="Napredak">' + questions.map((question, index) => {
            const state = index === step ? ' aria-current="step"' : index < step ? ' class="oko-done"' : '';
            return '<li' + state + '>' + question.label + '</li>';
        }).join('') + '</ol>';
    }

    function focusHeading() {
        quiz.querySelector('h2')?.focus({ preventScroll: true });
    }

    function renderQuestion(step, focus) {
        const question = questions[step];
        const numeric = step === 2;
        const choices = numeric
            ? '<label for="oko-year">Tvoja procena godine</label><input id="oko-year" name="guess" type="number" min="1700" max="' + year + '" inputmode="numeric" required>'
            : '<div class="oko-options">' + question.options.map(option =>
                '<label class="oko-option"><input type="radio" name="guess" value="' + esc(option.value) + '" required><span>' + esc(option.label) + '</span></label>'
            ).join('') + '</div>';
        quiz.innerHTML = progress(step) + '<h2 id="oko-question" tabindex="-1">' + question.prompt + '</h2>'
            + (numeric ? '<p>Do pet godina odstupanja računa se kao dobra procena. Od šest do 30 godina je blizu.</p>' : '')
            + '<form aria-labelledby="oko-question">' + choices
            + '<div class="oko-actions"><button class="oko-button">Potvrdi odgovor</button></div>'
            + '<p class="oko-error" role="alert" data-error></p></form>';
        const form = quiz.querySelector('form');
        form.addEventListener('submit', async event => {
            event.preventDefault();
            const button = form.querySelector('button');
            if (button.disabled) return;
            button.disabled = true;
            notice('');
            const value = new FormData(form).get('guess');
            const guess = numeric ? Number(value) : value;
            try {
                const feedback = await request({ step, guess });
                answers.push(feedback.value);
                reviewing = true;
                save();
                renderFeedback(step, feedback);
            } catch (error) {
                notice(error.message || 'Veza je prekinuta. Pokušaj ponovo.');
                button.disabled = false;
            }
        });
        if (focus) focusHeading();
    }

    function status(feedback, step) {
        if (step === 2 && !feedback.exact) return feedback.correct ? 'Dobra procena' : (feedback.points ? 'Blizu' : 'Netačno');
        return feedback.correct ? 'Tačno' : 'Netačno';
    }

    function renderFeedback(step, feedback) {
        const question = questions[step];
        const numeric = step === 2;
        const message = status(feedback, step);
        const row = (text, state = '', badge = '') => {
            const symbol = state === 'correct' ? '✓' : state === 'close' ? '≈' : '✕';
            return '<li class="oko-reviewed-option' + (state ? ' oko-reviewed-' + state : '') + '"><span>' + esc(text) + '</span>'
                + (badge ? '<span class="oko-answer-label"><span aria-hidden="true">' + symbol + '</span> ' + badge + '</span>' : '') + '</li>';
        };
        const choices = numeric
            ? row('Tvoja procena: ' + feedback.selected, feedback.exact ? 'correct' : feedback.points ? 'close' : 'wrong', message)
            : question.options.map(option => {
                if (option.label === feedback.expected) return row(option.label, 'correct', 'Tačno');
                if (option.label === feedback.selected) return row(option.label, 'wrong', 'Netačno');
                return row(option.label);
            }).join('');
        const yearReveal = numeric
            ? '<p class="oko-year-reveal"><span>Godina nastanka</span><strong>' + esc(feedback.expected) + '.</strong></p>'
            : '';
        const announcement = numeric ? message + '. Godina nastanka: ' + feedback.expected + '.' : message;
        quiz.innerHTML = progress(step) + '<h2 tabindex="-1">' + esc(question.prompt) + '</h2>'
            + '<span class="oko-sr" role="status">' + esc(announcement) + '</span><ul class="oko-reviewed-options">' + choices + '</ul>' + yearReveal
            + '<div class="oko-actions"><button class="oko-button">' + (step === 3 ? 'Prikaži rezultat' : 'Sledeće pitanje') + ' <span aria-hidden="true">→</span></button></div>';
        const button = quiz.querySelector('button');
        button.addEventListener('click', () => {
            reviewing = false;
            save();
            render(true);
        });
        button.focus({ preventScroll: true });
    }

    function creditLink(label, link) {
        return '<a href="' + esc(link) + '" target="_blank" rel="noopener noreferrer">' + esc(label) + '</a>';
    }

    function artistBiography(result) {
        const bio = result.artist_bio;
        if (!bio) return '';
        return '<section class="oko-biography" aria-label="O autoru"><h3>' + esc(result.artist) + '</h3>'
            + '<p class="oko-lifespan">' + esc(bio.born) + '–' + esc(bio.died) + '</p>'
            + '<p>' + esc(bio.bio) + '</p><p class="oko-bio-source">' + creditLink('Izvor biografije', bio.source) + '</p></section>';
    }

    async function renderResult(focus) {
        quiz.innerHTML = '<h2 tabindex="-1">Rezultat</h2><p role="status">Učitavanje rezultata…</p><p class="oko-error" role="alert" data-error></p>';
        try {
            const result = await request({ answers });
            quiz.innerHTML = '<p class="oko-point">' + result.score + '/100 poena</p><h2 tabindex="-1">' + esc(result.title) + '</h2>'
                + result.answers.map((item, step) => '<div class="oko-result"><div><span>' + esc(item.label) + '</span><strong>' + esc(item.expected) + '</strong>'
                    + (!item.exact || !item.correct ? '<span>Tvoj odgovor: ' + esc(item.selected) + '</span>' : '') + '</div><span aria-label="' + status(item, step) + '">' + item.points + '/25</span></div>').join('')
                + '<h3>O delu</h3><p>' + esc(result.detail) + '</p>' + artistBiography(result) + '<p class="oko-credit">' + creditLink('Izvor reprodukcije', result.source)
                + ' · ' + creditLink(...result.license) + '</p><button class="oko-button" type="button" data-share>Podeli rezultat</button><p class="oko-share-status" role="status" data-shared></p>';
            get('caption').textContent = result.artist + ' · ' + result.year + '.';
            const imageLabel = result.title + ', ' + result.artist;
            get('painting').alt = imageLabel;
            get('large').alt = imageLabel;
            document.dispatchEvent(new CustomEvent('dnevneigre:completed', {detail: {animate: focus}}));
            quiz.querySelector('[data-share]').addEventListener('click', async () => {
                const text = 'Oko kustosa · ' + result.score + '/100 poena\n' + result.answers.map(item => item.correct ? '🟩' : item.points ? '🟨' : '⬜').join('');
                const url = location.origin + location.pathname;
                const feedback = quiz.querySelector('[data-shared]');
                try {
                    if (navigator.share) {
                        await navigator.share({ title: 'Oko kustosa', text, url });
                        return;
                    }
                    await navigator.clipboard.writeText(text + '\n' + url);
                    feedback.textContent = 'Rezultat je kopiran.';
                } catch (error) {
                    if (error.name !== 'AbortError') feedback.textContent = text + ' · ' + url;
                }
            });
        } catch (error) {
            notice(error.message || 'Rezultat trenutno nije dostupan.');
            const retry = document.createElement('button');
            retry.className = 'oko-button';
            retry.textContent = 'Pokušaj ponovo';
            retry.addEventListener('click', () => renderResult(true));
            quiz.append(retry);
        }
        if (focus) focusHeading();
    }

    async function resumeFeedback() {
        const step = answers.length - 1;
        quiz.innerHTML = progress(step) + '<h2 tabindex="-1">' + esc(questions[step].prompt) + '</h2>'
            + '<p role="status">Učitavanje odgovora…</p><p class="oko-error" role="alert" data-error></p>';
        try {
            renderFeedback(step, await request({ step, guess: answers[step] }));
        } catch (error) {
            notice(error.message || 'Odgovor trenutno nije dostupan.');
            const retry = document.createElement('button');
            retry.className = 'oko-button';
            retry.textContent = 'Pokušaj ponovo';
            retry.addEventListener('click', resumeFeedback);
            quiz.append(retry);
        }
    }

    function render(focus = false) {
        if (answers.length === questions.length) renderResult(focus);
        else renderQuestion(answers.length, focus);
    }

    const themeButton = get('theme');
    const root = document.documentElement;
    const systemTheme = matchMedia('(prefers-color-scheme: dark)');
    const reducedMotion = matchMedia('(prefers-reduced-motion: reduce)');
    const themeKey = 'dnevne-igrice-tema';
    let themePreference;
    let themeTransition;
    try { themePreference = localStorage.getItem(themeKey); } catch {}

    function applyTheme() {
        const dark = themePreference === 'dark' || (themePreference !== 'light' && systemTheme.matches);
        root.dataset.okoTheme = dark ? 'dark' : 'light';
        const label = dark ? 'Uključi svetlu temu' : 'Uključi tamnu temu';
        themeButton.setAttribute('aria-label', label);
        themeButton.title = label;
    }

    function changeTheme() {
        if (themeTransition) return;
        const nextTheme = root.dataset.okoTheme === 'dark' ? 'light' : 'dark';
        const update = () => {
            themePreference = nextTheme;
            try { localStorage.setItem(themeKey, themePreference); } catch {}
            applyTheme();
        };

        if (reducedMotion.matches || typeof document.startViewTransition !== 'function') {
            update();
            if (!reducedMotion.matches) app.animate?.([{opacity: .9}, {opacity: 1}], {duration: 240, easing: 'ease-out'});
            return;
        }

        const button = themeButton.getBoundingClientRect();
        const x = button.left + button.width / 2;
        const y = button.top + button.height / 2;
        const reach = Math.hypot(Math.max(x, innerWidth - x), Math.max(y, innerHeight - y));
        const light = {'--oko-light-x': x, '--oko-light-y': y, '--oko-light-reach': reach};
        Object.entries(light).forEach(([name, value]) => root.style.setProperty(name, value + 'px'));
        root.classList.add('oko-lighting');
        themeTransition = document.startViewTransition(update);
        themeTransition.ready.catch(() => {});
        themeTransition.finished.catch(() => {}).finally(() => {
            root.classList.remove('oko-lighting');
            Object.keys(light).forEach(name => root.style.removeProperty(name));
            themeTransition = null;
        });
    }

    applyTheme();
    themeButton.hidden = false;
    themeButton.addEventListener('click', changeTheme);
    systemTheme.addEventListener('change', applyTheme);
    window.addEventListener('storage', event => {
        if (event.key !== themeKey && event.key !== null) return;
        themePreference = event.newValue;
        applyTheme();
    });

    get('zoom').hidden = false;
    get('zoom').addEventListener('click', () => {
        get('large').src = get('painting').currentSrc || get('painting').src;
        get('dialog').showModal();
    });
    get('dialog').addEventListener('click', event => {
        if (event.target === get('dialog')) get('dialog').close();
    });
    const privacy = get('privacy');
    if (typeof privacy.showModal === 'function') {
        get('privacy-button').hidden = false;
        get('privacy-button').addEventListener('click', () => privacy.showModal());
        privacy.addEventListener('click', event => {
            if (event.target === privacy) privacy.close();
        });
    }
    // Local entries from older versions are not proof of a server-confirmed result.
    answers = [];
    async function initialize() {
        quiz.innerHTML = '<p role="status">Učitavanje tvoje partije…</p>';
        try {
            const saved = await request({}, state);
            answers = saved.answers;
            if (answers.length && answers.length < questions.length) resumeFeedback();
            else render();
        } catch (error) {
            quiz.innerHTML = '<p role="alert" data-error></p><button class="oko-button">Pokušaj ponovo</button>';
            notice(error.message || 'Partija nije učitana.');
            quiz.querySelector('button').addEventListener('click', initialize);
        }
    }
    initialize();
})();

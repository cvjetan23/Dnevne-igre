(() => {
    const editor = document.querySelector('.tk-admin-editor');
    if (!editor) return;

    const questions = editor.querySelector('[data-tk-questions]');
    const template = editor.querySelector('[data-tk-template]');
    const add = editor.querySelector('[data-tk-add]');
    let next = questions.children.length;

    function numberQuestions() {
        [...questions.children].forEach((question, index) => {
            const number = index + 1;
            question.querySelector('[data-tk-number]').textContent = number;
            question.querySelector('[data-tk-remove]').setAttribute('aria-label', 'Ukloni pitanje ' + number);
        });
    }

    add.addEventListener('click', () => {
        const item = template.content.cloneNode(true);
        item.querySelectorAll('[name]').forEach(input => {
            input.name = input.name.replace('__index__', String(next));
        });
        next++;
        const input = item.querySelector('input');
        questions.append(item);
        numberQuestions();
        input.focus();
    });

    questions.addEventListener('click', event => {
        const button = event.target.closest('[data-tk-remove]');
        if (!button) return;
        const question = button.closest('[data-tk-question]');
        const neighbor = question.nextElementSibling || question.previousElementSibling;
        question.remove();
        numberQuestions();
        (neighbor?.querySelector('input') || add).focus();
    });
    numberQuestions();

    const portrait = editor.querySelector('[data-tk-portrait]');
    const attachment = editor.querySelector('[data-tk-attachment]');
    const clear = editor.querySelector('[data-tk-clear]');
    let media;

    editor.querySelector('[data-tk-media]').addEventListener('click', () => {
        if (!media) {
            media = wp.media({
                title: 'Izaberi portret vladara',
                button: {text: 'Koristi ovaj portret'},
                library: {type: 'image'},
                multiple: false,
            });
            media.on('open', () => {
                const selected = media.state().get('selection');
                const id = Number(attachment.value);
                selected.reset(id ? [wp.media.attachment(id)] : []);
            });
            media.on('select', () => {
                const image = media.state().get('selection').first()?.toJSON();
                if (!image?.id || !image.url) return;
                attachment.value = image.id;
                portrait.src = image.sizes?.medium?.url || image.url;
                portrait.hidden = false;
                clear.hidden = false;
            });
        }
        media.open();
    });
    clear.addEventListener('click', () => {
        attachment.value = '0';
        if (portrait.dataset.bundled) {
            portrait.src = portrait.dataset.bundled;
        } else {
            portrait.removeAttribute('src');
        }
        portrait.hidden = !portrait.dataset.bundled;
        clear.hidden = true;
        editor.querySelector('[data-tk-media]').focus();
    });
})();

jQuery(function ($) {
    const form = document.querySelector('[data-di-catalogue-order]');
    if (!form) return;

    const list = form.querySelector('[data-order-list]');
    const order = form.elements.catalogue_order;
    const search = form.querySelector('[data-order-search]');
    const find = form.querySelector('[data-order-find]');
    const save = form.querySelector('[data-order-save]');
    const status = form.querySelector('[data-order-status]');
    const initial = order.value;
    const normalize = value => value.toLowerCase().normalize('NFD').replace(/[\u0300-\u036f]/g, '').trim();
    const title = row => row.querySelector('[data-order-name]').textContent;
    const tellPosition = (row, position) => {
        status.textContent = '„' + title(row) + '“ je na poziciji ' + position + '.';
    };

    function sync(moved) {
        const rows = Array.from(list.children);
        rows.forEach((row, index) => { row.querySelector('[data-order-position]').value = index + 1; });
        order.value = JSON.stringify(rows.map(row => row.dataset.orderId));
        save.disabled = order.value === initial;
        if (moved) tellPosition(moved, rows.indexOf(moved) + 1);
    }

    function move(input) {
        const row = input.closest('[data-order-id]');
        const rows = Array.from(list.children);
        const before = rows.indexOf(row);
        if (before < 0) return;
        const position = input.valueAsNumber;
        if (!Number.isInteger(position) || position < 1 || position > rows.length) {
            input.value = before + 1;
            status.textContent = 'Upiši poziciju od 1 do ' + rows.length + '.';
            return;
        }

        const after = position - 1;
        if (after === before) return;
        const focused = document.activeElement === input;
        const reference = rows[after];
        list.insertBefore(row, after > before ? reference.nextElementSibling : reference);
        if (focused) input.focus({preventScroll: true});
        row.scrollIntoView({block: 'nearest'});
        sync(row);
    }

    function findGame() {
        const query = normalize(search.value);
        if (!query) return;
        const rows = Array.from(list.children);
        const row = rows.find(item => normalize(title(item)) === query)
            || rows.find(item => normalize(item.querySelector('.di-order-game').textContent.replace(/\s+/g, ' ')).includes(query));
        if (!row) {
            status.textContent = 'Nema igre za taj pojam.';
            return;
        }
        row.scrollIntoView({block: 'nearest'});
        row.querySelector('[data-order-position]').focus({preventScroll: true});
        tellPosition(row, rows.indexOf(row) + 1);
    }

    $(list).sortable({
        axis: 'y',
        handle: '.di-order-handle',
        placeholder: 'di-order-placeholder',
        forceHelperSize: true,
        forcePlaceholderSize: true,
        scrollSensitivity: 36,
        update: (_, ui) => sync(ui.item[0]),
    });
    list.querySelectorAll('[data-order-position]').forEach(input => { input.disabled = false; });
    search.disabled = find.disabled = false;
    find.addEventListener('click', findGame);
    list.addEventListener('change', event => {
        if (event.target.matches('[data-order-position]')) move(event.target);
    });
    form.addEventListener('keydown', event => {
        if (event.key !== 'Enter') return;
        if (event.target === search) {
            event.preventDefault();
            findGame();
        } else if (event.target.matches('[data-order-position]')) {
            event.preventDefault();
            move(event.target);
        }
    });
});

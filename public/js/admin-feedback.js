(() => {
    const close = document.querySelector('.notice-ok button');
    if (close) {
        close.hidden = false;
        close.addEventListener('click', () => close.closest('.notice').remove());
    }

    const form = document.querySelector('[data-editor]');
    if (!form) return;

    const summary = document.getElementById('validation');
    const save = form.querySelector('[type=submit]');
    const label = save.textContent;
    const counter = document.getElementById('desc-count');
    if (counter) {
        const description = form.elements.desc;
        function count() {
            const size = Array.from(description.value).length;
            counter.textContent = size + ' / 255';
            counter.classList.toggle('over-limit', size > 255);
        }
        description.addEventListener('input', count);
        count();
    }

    function clearErrors() {
        summary.hidden = true;
        summary.replaceChildren();
        form.querySelectorAll('.field-error').forEach(el => el.remove());
        form.querySelectorAll('[aria-invalid]').forEach(field => {
            field.removeAttribute('aria-invalid');
            field.removeAttribute('aria-errormessage');
        });
    }

    function showErrors(title, errors = {}) {
        clearErrors();
        const heading = document.createElement('strong');
        heading.textContent = title;
        summary.append(heading);
        const list = document.createElement('ul');
        const fields = Array.from(form.elements);
        const entries = Object.entries(errors).map(([key, messages]) => {
            const name = key.split('.')[0];
            const field = name === 'members' ? form.querySelector('#pick-search')
                : ['images', 'order'].includes(name) ? form.querySelector('#im')
                : form.elements.namedItem(name);
            return {field, message: messages[0]};
        });
        entries.sort((a, b) => fields.indexOf(a.field) - fields.indexOf(b.field));
        for (const {field, message} of entries) {
            const item = document.createElement('li');
            if (field?.id) {
                const link = document.createElement('a');
                link.href = '#' + field.id;
                link.textContent = message;
                link.addEventListener('click', event => {
                    event.preventDefault();
                    field.focus({preventScroll: true});
                    field.scrollIntoView({block: 'center'});
                });
                item.append(link);
                field.setAttribute('aria-invalid', 'true');
                const id = 'error-' + field.id;
                let hint = document.getElementById(id);
                if (!hint) {
                    hint = document.createElement('div');
                    hint.className = 'field-error';
                    hint.id = id;
                    field.setAttribute('aria-errormessage', id);
                    field.after(hint);
                }
                const line = document.createElement('div');
                line.textContent = message;
                hint.append(line);
            } else {
                item.textContent = message;
            }
            list.append(item);
        }
        if (list.childElementCount) summary.append(list);
        summary.hidden = false;
        summary.focus({preventScroll: true});
        summary.scrollIntoView({block: 'start'});
    }

    // Laravel returns all field errors together. Keep the current form and file inputs intact.
    form.noValidate = true;
    form.addEventListener('submit', async event => {
        event.preventDefault();
        if (save.disabled) return;
        clearErrors();
        const data = new FormData(form);
        save.disabled = true;
        save.textContent = 'Сохраняем…';
        form.inert = true;
        let leaving = false;
        try {
            const response = await fetch(form.action, {
                method: 'POST',
                headers: {Accept: 'application/json'},
                body: data,
            });
            if (response.status === 422) {
                const {errors} = await response.json();
                showErrors('Исправьте ошибки и сохраните ещё раз', errors);
            } else if (response.status === 413) {
                showErrors('Общий размер файлов слишком большой. Уменьшите их и повторите попытку.');
            } else if (response.redirected || [401, 403, 419].includes(response.status)) {
                showErrors('Сеанс завершён. Скопируйте введённый текст и войдите в админку заново.');
            } else if (response.ok) {
                const {redirect} = await response.json();
                if (!redirect) throw new Error('Missing redirect');
                location.assign(redirect);
                leaving = true;
            } else {
                showErrors('Сервер не подтвердил сохранение. Проверьте список записей перед повторной отправкой.');
            }
        } catch {
            showErrors('Не удалось получить ответ. Проверьте соединение и список записей перед повторной отправкой.');
        } finally {
            if (!leaving) restoreForm();
        }
    });

    function restoreForm() {
        form.inert = false;
        save.disabled = false;
        save.textContent = label;
    }
    window.addEventListener('pageshow', restoreForm);
})();

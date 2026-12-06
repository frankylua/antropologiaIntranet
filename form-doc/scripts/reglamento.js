(function () {
    'use strict';
    const app = document.getElementById('reglamento-app');
    if (!app) return;
    const endpoint = app.dataset.endpoint;
    const list = document.getElementById('reglamento-lista');
    const empty = document.getElementById('reglamento-vacio');
    const message = document.getElementById('reglamento-mensaje');
    const form = document.getElementById('reglamento-form');
    const add = document.getElementById('reglamento-agregar');
    const save = document.getElementById('reglamento-guardar');
    const cancel = document.getElementById('reglamento-cancelar');
    let busy = false;

    function showMessage(text, error) {
        message.textContent = text;
        message.className = 'alert ' + (error ? 'alert-danger' : 'alert-success');
        message.hidden = false;
        message.focus();
    }

    async function responseData(response) {
        let data;
        try { data = await response.json(); } catch (_) {
            throw new Error('No fue posible leer la respuesta. Recargue la página y vuelva a intentar.');
        }
        if (!response.ok || !data.ok) throw new Error(data.mensaje || 'No fue posible completar la operación.');
        return data;
    }

    async function load() {
        const data = await responseData(await fetch(endpoint + '?op=list', {credentials: 'same-origin'}));
        if (!Array.isArray(data.datos)) throw new Error('No fue posible cargar los reglamentos.');
        const rows = document.createDocumentFragment();
        data.datos.forEach(function (row) {
            const id = Number(row.id_reglamento);
            if (!Number.isSafeInteger(id) || id < 1) throw new Error('Se recibió un documento inválido.');
            const item = document.createElement('li');
            item.className = 'list-group-item';
            const link = document.createElement('a');
            link.href = endpoint + '?op=download&id=' + id;
            link.className = 'link-dark';
            link.textContent = row.titulo;
            item.appendChild(link);
            rows.appendChild(item);
        });
        list.replaceChildren(rows);
        empty.hidden = data.datos.length !== 0;
        if (add) add.hidden = data.puedeAgregar !== true;
    }

    function closeForm() {
        form.hidden = true;
        form.reset();
        add.setAttribute('aria-expanded', 'false');
        add.focus();
    }

    if (form) {
        add.addEventListener('click', function () {
            form.hidden = false;
            add.setAttribute('aria-expanded', 'true');
            const title = document.getElementById('reglamento-titulo');
            title.scrollIntoView({block: 'center', behavior: 'smooth'});
            title.focus({preventScroll: true});
        });
        cancel.addEventListener('click', closeForm);
        form.addEventListener('submit', async function (event) {
            event.preventDefault();
            if (busy || !form.reportValidity()) return;
            const file = document.getElementById('reglamento-pdf').files[0];
            if (!file || file.size === 0 || file.size > 5242880 || !/\.pdf$/i.test(file.name)) {
                showMessage('Seleccione un PDF no vacío de hasta 5 MiB.', true);
                return;
            }
            const body = new FormData(form);
            body.append('op', 'create');
            busy = true;
            save.disabled = cancel.disabled = add.disabled = true;
            let created = false;
            try {
                const data = await responseData(await fetch(endpoint, {
                    method: 'POST', credentials: 'same-origin', body,
                    headers: {'X-CSRF-Token': document.getElementById('reglamento-csrf').value}
                }));
                created = true;
                closeForm();
                await load();
                showMessage(data.mensaje, false);
            } catch (error) {
                showMessage(created
                    ? 'El reglamento se guardó, pero no se pudo actualizar la lista. Recargue la página; no repita la carga.'
                    : error.message, true);
            } finally {
                busy = false;
                save.disabled = cancel.disabled = add.disabled = false;
            }
        });
    }
    load().catch(function (error) { showMessage(error.message, true); });
}());

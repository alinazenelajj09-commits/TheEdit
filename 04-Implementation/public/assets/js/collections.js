/** "Save to collection" in a dialog. Without JavaScript the bookmark opens /save/{id}. */
import { base, showToast } from './main.js';

const dialog = document.querySelector('[data-save-dialog]');
const list = dialog.querySelector('[data-save-list]');
const errorText = dialog.querySelector('[data-save-error]');
const newForm = dialog.querySelector('[data-save-new]');
let button;

async function request(articleId, fields) {
    const options = { headers: { Accept: 'application/json' } };
    if (fields) {
        options.method = 'POST';
        options.body = new URLSearchParams({ ...fields, _token: document.body.dataset.token });
    }
    const response = await fetch(`${base}/save/${articleId}`, options);
    const data = await response.json();
    if (!response.ok) throw new Error(data.message);
    return data;
}

function showError(message) {
    errorText.textContent = message;
    errorText.hidden = message === '';
}

function choice({ id, name, count, contains }) {
    const item = document.createElement('li');
    const choose = document.createElement('button');
    const label = document.createElement('span');
    const detail = document.createElement('small');
    choose.type = 'button';
    label.textContent = name;
    detail.textContent = contains ? 'Already saved' : `${count} saved`;
    choose.disabled = contains;
    choose.append(label, detail);
    choose.addEventListener('click', () => save({ collection_id: id }));
    item.append(choose);
    return item;
}

async function save(fields) {
    showError('');
    try {
        const { message } = await request(button.dataset.save, fields);
        for (const same of document.querySelectorAll(`[data-save="${button.dataset.save}"]`)) {
            same.classList.add('is-saved', 'just-saved');
            same.querySelector('[data-save-label]').textContent = 'Saved';
        }
        dialog.close();
        showToast(message);
    } catch (error) {
        showError(error.message);
    }
}

document.addEventListener('click', async (event) => {
    const link = event.target.closest('[data-save]');
    if (!link || event.ctrlKey || event.metaKey) return;
    event.preventDefault();
    button = link;
    try {
        const { article, collections } = await request(link.dataset.save);
        dialog.querySelector('[data-save-article]').textContent = article;
        list.replaceChildren(...collections.map(choice));
        list.hidden = collections.length === 0;
        newForm.reset();
        showError('');
        dialog.showModal();
    } catch {
        location.assign(link.href);
    }
});

newForm.addEventListener('submit', (event) => {
    event.preventDefault();
    save({ name: newForm.elements.name.value });
});

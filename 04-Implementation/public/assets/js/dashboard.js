/** Cover preview in the article form, a warning for unsaved text, and closing menus. */
import { base } from './main.js';

const form = document.querySelector('[data-article-form]');
if (form) {
    const preview = form.querySelector('[data-cover-preview]');
    const select = form.querySelector('[data-cover-select]');
    const upload = form.querySelector('[data-cover-upload]');
    const show = (address) => {
        const image = new Image();
        image.src = address;
        image.alt = '';
        const picture = document.createElement('picture');
        picture.append(image);
        preview.replaceChildren(...(address ? [picture] : []));
    };

    select.addEventListener('change', () => {
        upload.value = '';
        show(select.value.startsWith('upload:')
            ? `${base}/media/${select.value.slice(7)}`
            : select.value && `${base}/assets/images/${select.value}-800.jpg`);
    });
    upload.addEventListener('change', () => {
        const [file] = upload.files;
        if (file) show(URL.createObjectURL(file));
    });

    let hasChanges = false;
    form.addEventListener('input', () => { hasChanges = true; });
    form.addEventListener('submit', () => { hasChanges = false; });
    addEventListener('beforeunload', (event) => {
        if (hasChanges) event.preventDefault();
    });
}

const confirmations = document.querySelectorAll('details.confirm');
document.addEventListener('click', ({ target }) => {
    for (const details of confirmations) {
        if (details.open && !details.contains(target)) details.open = false;
    }
});

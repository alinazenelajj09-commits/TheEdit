/** Search overlay with suggestions from the server. Without JavaScript the icon opens /search. */
import { base } from './main.js';

const dialog = document.querySelector('[data-search-dialog]');
const input = dialog.querySelector('[data-search-input]');
const results = dialog.querySelector('[data-search-results]');
let timer;
let request;

for (const opener of document.querySelectorAll('[data-search-open]')) {
    opener.addEventListener('click', (event) => {
        event.preventDefault();
        dialog.showModal();
        input.focus();
    });
}

function paragraph(text) {
    const element = document.createElement('p');
    element.textContent = text;
    return element;
}

function render({ total, articles }, keyword) {
    if (articles.length === 0) {
        results.replaceChildren(paragraph('Nothing quite matches your search. Try another keyword.'));
        return;
    }
    const links = articles.map(({ title, category, url }) => {
        const link = document.createElement('a');
        const label = document.createElement('small');
        link.href = url;
        link.textContent = title;
        label.textContent = category;
        link.append(label);
        return link;
    });
    if (total > articles.length) {
        const all = document.createElement('a');
        all.href = `${base}/search?q=${encodeURIComponent(keyword)}`;
        all.textContent = `See all ${total} articles`;
        links.push(all);
    }
    results.replaceChildren(...links);
}

async function suggest() {
    const keyword = input.value.trim();
    request?.abort();
    if (keyword.length < 2) {
        results.classList.remove('is-loading');
        results.replaceChildren();
        return;
    }
    request = new AbortController();
    results.classList.add('is-loading');
    try {
        const response = await fetch(`${base}/api/search?q=${encodeURIComponent(keyword)}`, {
            headers: { Accept: 'application/json' },
            signal: request.signal,
        });
        if (!response.ok) throw new Error(String(response.status));
        render(await response.json(), keyword);
        results.classList.remove('is-loading');
    } catch (error) {
        if (error.name === 'AbortError') return;
        results.classList.remove('is-loading');
        results.replaceChildren(paragraph('Suggestions are not available. Press Enter to search.'));
    }
}

input.addEventListener('input', () => {
    clearTimeout(timer);
    timer = setTimeout(suggest, 220);
});

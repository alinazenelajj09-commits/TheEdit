/** Filters apply as soon as a list changes; the button stays for the keyboard. */

const filters = document.querySelector('[data-filters]');
filters?.addEventListener('change', ({ target }) => {
    if (target.matches('select')) filters.requestSubmit();
});
filters?.addEventListener('submit', () => {
    // Empty filters would only make the address longer.
    for (const control of filters.querySelectorAll('input, select')) control.disabled = control.value === '';
    filters.parentElement.classList.add('is-loading');
});
addEventListener('pageshow', () => {
    filters?.parentElement.classList.remove('is-loading');
    for (const control of filters?.querySelectorAll('input, select') ?? []) control.disabled = false;
});

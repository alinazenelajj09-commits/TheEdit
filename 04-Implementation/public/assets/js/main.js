/** Shared behaviour: messages, section entrance, password fields and form checks. */

export const base = document.body.dataset.base ?? '';

export function showToast(message) {
    const toast = document.querySelector('[data-toast]');
    if (!toast) return;
    toast.textContent = message;
    toast.hidden = false;
    clearTimeout(showToast.timer);
    showToast.timer = setTimeout(() => { toast.hidden = true; }, 4500);
}

const serverMessage = document.querySelector('[data-toast]:not([hidden])');
if (serverMessage) setTimeout(() => { serverMessage.hidden = true; }, 6000);

/** Only sections below the first screen are hidden, and only while they wait. */
function revealSections() {
    if (!('IntersectionObserver' in window) || matchMedia('(prefers-reduced-motion: reduce)').matches) return;
    const observer = new IntersectionObserver((entries) => {
        for (const { isIntersecting, target } of entries) {
            if (!isIntersecting) continue;
            target.classList.replace('will-reveal', 'reveal');
            observer.unobserve(target);
        }
    }, { rootMargin: '0px 0px -8% 0px' });

    for (const section of document.querySelectorAll('main > section:not(:first-child)')) {
        if (section.getBoundingClientRect().top > innerHeight) {
            section.classList.add('will-reveal');
            observer.observe(section);
        }
    }
}
revealSections();

for (const button of document.querySelectorAll('[data-show-password]')) {
    const input = button.parentElement.querySelector('input');
    button.hidden = false;
    button.addEventListener('click', () => {
        const show = input.type === 'password';
        input.type = show ? 'text' : 'password';
        button.setAttribute('aria-pressed', String(show));
    });
}

/** The server repeats every check; this one only answers sooner. */
function showFieldError(input) {
    const field = input.closest('.field');
    if (!field) return;
    const id = `${input.id}-error`;
    let message = field.querySelector('.field-error');
    if (input.validity.valid) {
        field.classList.remove('has-error');
        input.removeAttribute('aria-invalid');
        message?.remove();
        return;
    }
    if (!message) {
        message = document.createElement('p');
        message.className = 'field-error';
        message.id = id;
        field.append(message);
    }
    message.textContent = input.validationMessage;
    field.classList.add('has-error');
    input.setAttribute('aria-invalid', 'true');
    if (!(input.getAttribute('aria-describedby') ?? '').includes(id)) {
        input.setAttribute('aria-describedby', `${input.getAttribute('aria-describedby') ?? ''} ${id}`.trim());
    }
}

for (const form of document.querySelectorAll('form[data-validate]')) {
    form.noValidate = true;
    const inputs = [...form.querySelectorAll('input:not([type="hidden"]), textarea')];
    const checkMatch = () => {
        const repeat = form.querySelector('[data-matches]');
        if (!repeat) return;
        const original = form.querySelector(`#${repeat.dataset.matches}`);
        repeat.setCustomValidity(repeat.value && repeat.value !== original.value ? 'The two passwords do not match.' : '');
    };
    form.addEventListener('submit', (event) => {
        checkMatch();
        inputs.forEach(showFieldError);
        const firstInvalid = inputs.find((input) => !input.validity.valid);
        if (firstInvalid) {
            event.preventDefault();
            firstInvalid.focus();
        }
    });
    form.addEventListener('input', ({ target }) => {
        checkMatch();
        if (target.closest('.has-error')) showFieldError(target);
    });
}

for (const dialog of document.querySelectorAll('dialog')) {
    dialog.addEventListener('click', (event) => {
        if (event.target === dialog || event.target.closest('[data-close]')) dialog.close();
    });
}

/** Turns the three questions into a step-by-step quiz. Without JavaScript they form one page. */

const root = document.querySelector('[data-onboarding]');
if (root) {
    const steps = [...root.querySelectorAll('[data-step]')];
    const [back, next, finish, error, progress] = ['step-back', 'step-next', 'step-finish', 'step-error', 'progress']
        .map((name) => root.querySelector(`[data-${name}]`));
    let current = 0;

    const show = (index, moveFocus = true) => {
        current = index;
        steps.forEach((step, number) => {
            step.hidden = number !== index;
            step.classList.toggle('is-active', number === index);
        });
        back.hidden = index === 0;
        next.hidden = index === steps.length - 1;
        finish.hidden = index !== steps.length - 1;
        error.hidden = true;
        progress.querySelector('progress').value = index + 1;
        progress.querySelector('[data-progress-text]').textContent = `Question ${index + 1} of ${steps.length}`;
        if (moveFocus) {
            steps[index].querySelector('input:checked, input').focus({ preventScroll: true });
            root.scrollIntoView({ block: 'start' });
        }
    };

    const advance = () => {
        if (current === 0 && !steps[0].querySelector('input:checked')) {
            error.hidden = false;
            return;
        }
        show(current + 1);
    };

    progress.hidden = false;
    back.addEventListener('click', () => show(current - 1));
    next.addEventListener('click', advance);
    root.querySelector('form').addEventListener('submit', (event) => {
        if (current < steps.length - 1) {
            event.preventDefault();
            advance();
        }
    });
    show(0, false);
}

/** Compact header, mobile menu, account menu, hero slides and the horizontal rail. */

const header = document.querySelector('[data-header]');
addEventListener('scroll', () => {
    // Two thresholds, because the header itself becomes shorter.
    if (scrollY > 160) header.classList.add('is-stuck');
    else if (scrollY < 40) header.classList.remove('is-stuck');
}, { passive: true });

const menuButton = document.querySelector('[data-menu-button]');
const menu = document.getElementById('site-nav');
function setMenu(open) {
    menuButton.setAttribute('aria-expanded', String(open));
    menu.classList.toggle('is-open', open);
}
menuButton.addEventListener('click', () => setMenu(menuButton.getAttribute('aria-expanded') !== 'true'));

const userMenu = document.querySelector('[data-user-menu]');
document.addEventListener('click', ({ target }) => {
    if (userMenu?.open && !userMenu.contains(target)) userMenu.open = false;
});
document.addEventListener('keydown', ({ key }) => {
    if (key !== 'Escape') return;
    if (userMenu?.open) {
        userMenu.open = false;
        userMenu.querySelector('summary').focus();
    }
    if (menuButton.getAttribute('aria-expanded') === 'true') {
        setMenu(false);
        menuButton.focus();
    }
});

const hero = document.querySelector('[data-hero]');
const slides = hero ? [...hero.querySelectorAll('[data-hero-slide]')] : [];
if (slides.length > 1) {
    let current = 0;
    const show = (index) => {
        current = (index + slides.length) % slides.length;
        slides.forEach((slide, number) => { slide.hidden = number !== current; });
        hero.querySelector('[data-hero-count]').textContent = `${current + 1} / ${slides.length}`;
    };
    hero.querySelector('[data-hero-controls]').hidden = false;
    hero.querySelector('[data-hero-previous]').addEventListener('click', () => show(current - 1));
    hero.querySelector('[data-hero-next]').addEventListener('click', () => show(current + 1));
    hero.addEventListener('keydown', (event) => {
        if (event.key === 'ArrowLeft') show(current - 1);
        if (event.key === 'ArrowRight') show(current + 1);
    });
}

const rail = document.querySelector('[data-rail]');
if (rail) {
    const controls = document.querySelector('[data-rail-controls]');
    const move = (direction) => rail.scrollBy({ left: direction * rail.clientWidth * 0.7, behavior: 'smooth' });
    controls.hidden = rail.scrollWidth <= rail.clientWidth;
    controls.querySelector('[data-rail-previous]').addEventListener('click', () => move(-1));
    controls.querySelector('[data-rail-next]').addEventListener('click', () => move(1));
}

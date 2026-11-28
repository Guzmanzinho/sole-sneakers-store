import '@fontsource-variable/inter';
import '@fontsource-variable/space-grotesk';
import Alpine from 'alpinejs';
import { ChevronDown, ChevronRight, Heart, Menu, Search, createIcons } from 'lucide';

window.Alpine = Alpine;
Alpine.start();

createIcons({ icons: { ChevronDown, ChevronRight, Heart, Menu, Search } });

document.querySelectorAll('.campo .erro-campo').forEach((error) => {
    const control = error.parentElement.querySelector('input, textarea, select');
    if (!control) return;
    control.setAttribute('aria-invalid', 'true');
    if (!control.hasAttribute('aria-describedby')) control.setAttribute('aria-describedby', error.id);
});

document.querySelectorAll('input[type=file][data-preview]').forEach((input) => {
    const preview = document.getElementById(input.dataset.preview);
    if (!preview) return;

    const original = preview.getAttribute('src');
    let url;
    input.addEventListener('change', () => {
        if (url) URL.revokeObjectURL(url);
        const file = input.files[0];
        url = file?.type.startsWith('image/') ? URL.createObjectURL(file) : null;
        if (url || original) {
            preview.src = url ?? original;
            preview.hidden = false;
        } else {
            preview.removeAttribute('src');
            preview.hidden = true;
        }
    });
});

document.addEventListener('keydown', (event) => {
    if (event.key !== 'Escape') return;
    const menu = event.target.closest('.menu-movel[open], .menu-conta[open]');
    if (menu) {
        menu.open = false;
        menu.querySelector('summary').focus();
    }
});

const hero = document.querySelectorAll('[data-hero-anim]');
if (hero.length && window.matchMedia('(prefers-reduced-motion: no-preference)').matches) {
    import('gsap').then(({ gsap }) => {
        gsap.from(hero, { opacity: 0, y: 12, duration: 0.45, stagger: 0.065, ease: 'power2.out', clearProps: 'all' });
    });
}

import Alpine from 'alpinejs';

window.Alpine = Alpine;

const prefersReducedMotion = window.matchMedia('(prefers-reduced-motion: reduce)').matches;

function applyTheme(theme) {
    const root = document.documentElement;
    root.classList.toggle('light', theme === 'light');
    root.style.colorScheme = theme;
    try {
        localStorage.setItem('portfolio-theme', theme);
    } catch (e) {
        // ignore storage failures
    }
}

document.addEventListener('alpine:init', () => {
    Alpine.data('themeToggle', () => ({
        theme: document.documentElement.classList.contains('light') ? 'light' : 'dark',
        toggle() {
            this.theme = this.theme === 'dark' ? 'light' : 'dark';
            applyTheme(this.theme);
        },
    }));

    Alpine.data('projectGallery', (initial = 'All') => ({
        active: initial,
        show(category) {
            return this.active === 'All' || this.active === category;
        },
        select(category) {
            this.active = category;
        },
    }));

    Alpine.data('testimonialSlider', (count = 3) => ({
        index: 0,
        count,
        next() { this.index = (this.index + 1) % this.count; },
        prev() { this.index = (this.index - 1 + this.count) % this.count; },
        go(i) { this.index = i; },
    }));
});

document.addEventListener('DOMContentLoaded', () => {
    const header = document.querySelector('.site-header');
    const progress = document.querySelector('.scroll-progress');

    const onScroll = () => {
        const top = window.scrollY;
        header?.classList.toggle('is-scrolled', top > 12);

        if (progress) {
            const height = document.documentElement.scrollHeight - window.innerHeight;
            progress.style.width = height > 0 ? `${Math.min((top / height) * 100, 100)}%` : '0%';
        }
    };

    onScroll();
    window.addEventListener('scroll', onScroll, { passive: true });

    const hero = document.querySelector('.hero');
    if (hero) {
        requestAnimationFrame(() => hero.classList.add('is-ready'));
    }

    document.body.classList.add('page-ready');

    const reveals = document.querySelectorAll('[data-reveal]');

    if (prefersReducedMotion || !('IntersectionObserver' in window)) {
        reveals.forEach((element) => element.classList.add('is-visible'));
    } else {
        const observer = new IntersectionObserver((entries) => {
            entries.forEach((entry) => {
                if (entry.isIntersecting) {
                    entry.target.classList.add('is-visible');
                    observer.unobserve(entry.target);
                }
            });
        }, { threshold: 0.12, rootMargin: '0px 0px -8% 0px' });

        reveals.forEach((element) => observer.observe(element));
    }

    const toast = document.querySelector('[data-toast]');
    if (toast) {
        setTimeout(() => {
            toast.style.transition = 'opacity .6s ease, transform .6s ease';
            toast.style.opacity = '0';
            toast.style.transform = 'translateY(-8px)';
            setTimeout(() => toast.remove(), 700);
        }, 6000);
    }

    document.querySelectorAll('a[href^="#"]').forEach((anchor) => {
        anchor.addEventListener('click', (event) => {
            const targetId = anchor.getAttribute('href');
            if (!targetId || targetId === '#') return;
            const target = document.querySelector(targetId);
            if (!target) return;
            event.preventDefault();
            target.scrollIntoView({ behavior: prefersReducedMotion ? 'auto' : 'smooth', block: 'start' });
            history.replaceState(null, '', targetId);
        });
    });
});

Alpine.start();

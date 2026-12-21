document.querySelectorAll('[data-hero-carousel]').forEach((carousel) => {
    const slides = Array.from(carousel.querySelectorAll('[data-hero-slide]'));
    const dots = Array.from(carousel.querySelectorAll('[data-hero-dot]'));

    if (slides.length < 2) return;

    let activeIndex = Math.max(0, slides.findIndex((slide) => slide.classList.contains('is-active')));
    let timer;

    const showSlide = (nextIndex) => {
        activeIndex = (nextIndex + slides.length) % slides.length;

        slides.forEach((slide, index) => {
            const active = index === activeIndex;
            slide.classList.toggle('is-active', active);
            slide.setAttribute('aria-hidden', String(!active));
        });

        dots.forEach((dot, index) => {
            const active = index === activeIndex;
            dot.classList.toggle('is-active', active);
            dot.setAttribute('aria-selected', String(active));
        });
    };

    const stopTimer = () => window.clearInterval(timer);
    const startTimer = () => {
        stopTimer();
        timer = window.setInterval(() => showSlide(activeIndex + 1), 4000);
    };

    carousel.querySelector('[data-hero-prev]')?.addEventListener('click', () => {
        showSlide(activeIndex - 1);
        startTimer();
    });

    carousel.querySelector('[data-hero-next]')?.addEventListener('click', () => {
        showSlide(activeIndex + 1);
        startTimer();
    });

    dots.forEach((dot) => {
        dot.addEventListener('click', () => {
            showSlide(Number(dot.dataset.heroDot));
            startTimer();
        });
    });

    carousel.addEventListener('focusin', stopTimer);
    carousel.addEventListener('focusout', (event) => {
        if (!carousel.contains(event.relatedTarget)) startTimer();
    });

    document.addEventListener('visibilitychange', () => {
        if (document.hidden) stopTimer();
        else startTimer();
    });

    startTimer();
});

document.querySelectorAll('[data-product-carousel]').forEach((carousel) => {
    const cards = Array.from(carousel.querySelectorAll('.store-product-card'));
    if (cards.length < 2) return;
    const section = carousel.closest('.catalog-section');
    let timer;
    let resumeTimer;
    const step = () => cards[0].getBoundingClientRect().width + (parseFloat(getComputedStyle(carousel).columnGap) || 0);
    const stop = () => window.clearInterval(timer);
    const start = () => {
        stop();
        if (carousel.scrollWidth > carousel.clientWidth + 2 && !document.hidden && !window.matchMedia('(prefers-reduced-motion: reduce)').matches) {
            timer = window.setInterval(() => {
                const distance = step();
                const end = carousel.scrollWidth - carousel.clientWidth;
                carousel.scrollTo({ left: carousel.scrollLeft >= end - distance / 2 ? 0 : carousel.scrollLeft + distance, behavior: 'smooth' });
            }, 3400);
        }
    };
    const pauseAfterInteraction = () => {
        stop();
        window.clearTimeout(resumeTimer);
        resumeTimer = window.setTimeout(start, 5500);
    };
    section?.querySelector('[data-product-prev]')?.addEventListener('click', () => { carousel.scrollBy({ left: -step(), behavior: 'smooth' }); pauseAfterInteraction(); });
    section?.querySelector('[data-product-next]')?.addEventListener('click', () => { carousel.scrollBy({ left: step(), behavior: 'smooth' }); pauseAfterInteraction(); });
    carousel.addEventListener('pointerdown', pauseAfterInteraction, { passive: true });
    carousel.addEventListener('wheel', pauseAfterInteraction, { passive: true });
    carousel.addEventListener('mouseenter', stop);
    carousel.addEventListener('mouseleave', start);
    carousel.addEventListener('focusin', stop);
    carousel.addEventListener('focusout', (event) => { if (!carousel.contains(event.relatedTarget)) start(); });
    document.addEventListener('visibilitychange', () => document.hidden ? stop() : start());
    start();
});

document.querySelectorAll('[data-picks-carousel]').forEach((carousel) => {
    const slides = Array.from(carousel.querySelectorAll('[data-promo-slide]'));
    const dots = Array.from(carousel.querySelectorAll('[data-promo-dot]'));
    if (slides.length < 2) return;

    let activeIndex = 0;
    let timer;
    let swipeStartX = null;
    const show = (index) => {
        activeIndex = (index + slides.length) % slides.length;
        slides.forEach((slide, i) => {
            const active = i === activeIndex;
            slide.classList.toggle('is-active', active);
            slide.setAttribute('aria-hidden', String(!active));
        });
        dots.forEach((dot, i) => dot.setAttribute('aria-selected', String(i === activeIndex)));
    };
    const stop = () => window.clearInterval(timer);
    const start = () => { stop(); timer = window.setInterval(() => show(activeIndex + 1), 4000); };

    carousel.querySelector('[data-promo-prev]')?.addEventListener('click', () => { show(activeIndex - 1); start(); });
    carousel.querySelector('[data-promo-next]')?.addEventListener('click', () => { show(activeIndex + 1); start(); });
    dots.forEach((dot) => dot.addEventListener('click', () => { show(Number(dot.dataset.promoDot)); start(); }));
    carousel.addEventListener('pointerdown', (event) => {
        if (event.pointerType === 'touch') swipeStartX = event.clientX;
    }, { passive: true });
    carousel.addEventListener('pointerup', (event) => {
        if (swipeStartX === null) return;
        const distance = event.clientX - swipeStartX;
        swipeStartX = null;
        if (Math.abs(distance) < 45) return;
        show(activeIndex + (distance < 0 ? 1 : -1));
        start();
    }, { passive: true });
    carousel.addEventListener('pointercancel', () => { swipeStartX = null; }, { passive: true });
    carousel.addEventListener('mouseenter', stop);
    carousel.addEventListener('mouseleave', start);
    carousel.addEventListener('focusin', stop);
    carousel.addEventListener('focusout', (event) => { if (!carousel.contains(event.relatedTarget)) start(); });
    document.addEventListener('visibilitychange', () => document.hidden ? stop() : start());
    start();
});

const stickyHeader = document.querySelector('.store-header');
const stickyNav = document.querySelector('.store-nav');
const closeOpenMenus = (except = null) => {
    document.querySelectorAll('.store-more[open]').forEach((menu) => {
        if (menu !== except) menu.removeAttribute('open');
    });
};

document.addEventListener('pointerdown', (event) => {
    if (!event.target.closest('.store-more')) closeOpenMenus();
});

document.addEventListener('click', (event) => {
    const menuLink = event.target.closest('.store-more-menu a');
    if (menuLink) closeOpenMenus();
});

document.addEventListener('keydown', (event) => {
    if (event.key !== 'Escape') return;
    const openMenu = document.querySelector('.store-more[open]');
    if (!openMenu) return;
    closeOpenMenus();
    openMenu.querySelector('summary')?.focus();
});

if (stickyHeader) {
    let scrollUpdatePending = false;
    const updateStickyHeader = () => {
        stickyHeader.classList.toggle('is-scrolled', window.scrollY > 24);
        stickyNav?.classList.toggle('is-scrolled', window.scrollY > 24);
        scrollUpdatePending = false;
    };
    window.addEventListener('scroll', () => {
        if (scrollUpdatePending) return;
        scrollUpdatePending = true;
        window.requestAnimationFrame(updateStickyHeader);
    }, { passive: true });
    updateStickyHeader();
}

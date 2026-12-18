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
    const card = carousel.querySelector('.simple-product-card');
    if (!card) return;
    const gap = parseFloat(getComputedStyle(carousel).columnGap) || 14;
    const step = card.getBoundingClientRect().width + gap;
    const section = carousel.closest('.simple-section');
    section?.querySelector('[data-product-prev]')?.addEventListener('click', () => carousel.scrollBy({ left: -step, behavior: 'smooth' }));
    section?.querySelector('[data-product-next]')?.addEventListener('click', () => carousel.scrollBy({ left: step, behavior: 'smooth' }));
});

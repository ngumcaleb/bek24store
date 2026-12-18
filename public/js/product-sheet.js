(() => {
    const backdrop = document.querySelector('[data-product-sheet]');
    if (!backdrop) return;

    const sheet = backdrop.querySelector('.product-sheet');
    const image = backdrop.querySelector('[data-sheet-image]');
    const thumbnails = backdrop.querySelector('[data-sheet-thumbnails]');
    const closeButton = backdrop.querySelector('[data-product-sheet-close]');
    let previousFocus = null;

    const close = () => {
        backdrop.hidden = true;
        document.body.classList.remove('product-sheet-open');
        previousFocus?.focus();
    };

    const show = (card) => {
        const data = card.dataset;
        let images = [];
        try { images = JSON.parse(data.productImages || '[]').filter(Boolean); } catch (_) {}
        if (!images.length && data.productImage) images = [data.productImage];

        backdrop.querySelector('[data-sheet-category]').textContent = data.productCategory || '';
        backdrop.querySelector('[data-sheet-title]').textContent = data.productName || '';
        backdrop.querySelector('[data-sheet-price]').textContent = data.productPrice || '';
        backdrop.querySelector('[data-sheet-currency]').textContent = data.productCurrency || '';
        backdrop.querySelector('[data-sheet-description]').textContent = data.productDescription || '';
        backdrop.querySelector('[data-sheet-stock]').textContent = data.productStock || '';
        backdrop.querySelector('[data-sheet-whatsapp]').href = data.productWhatsapp || '#';

        thumbnails.replaceChildren();
        image.src = images[0] || '';
        image.alt = data.productName || '';
        images.forEach((src, index) => {
            const button = document.createElement('button');
            button.type = 'button';
            button.className = index === 0 ? 'is-active' : '';
            button.setAttribute('aria-label', `View product image ${index + 1}`);
            const thumb = document.createElement('img');
            thumb.src = src;
            thumb.alt = '';
            button.append(thumb);
            button.addEventListener('click', () => {
                image.src = src;
                thumbnails.querySelectorAll('button').forEach((item) => item.classList.toggle('is-active', item === button));
            });
            thumbnails.append(button);
        });

        previousFocus = document.activeElement;
        backdrop.hidden = false;
        document.body.classList.add('product-sheet-open');
        requestAnimationFrame(() => sheet.focus());
    };

    document.addEventListener('click', (event) => {
        const link = event.target.closest('.store-product-card a');
        if (!link || !window.matchMedia('(max-width: 760px)').matches) return;
        const card = link.closest('[data-product-modal]');
        if (!card) return;
        event.preventDefault();
        show(card);
    });

    closeButton.addEventListener('click', close);
    backdrop.addEventListener('click', (event) => { if (event.target === backdrop) close(); });
    document.addEventListener('keydown', (event) => {
        if (event.key === 'Escape' && !backdrop.hidden) close();
    });
})();

(() => {
    const backdrop = document.querySelector('[data-product-sheet]');
    if (!backdrop) return;

    const sheet = backdrop.querySelector('.product-sheet');
    const image = backdrop.querySelector('[data-sheet-image]');
    const thumbnails = backdrop.querySelector('[data-sheet-thumbnails]');
    const relatedSection = backdrop.querySelector('[data-sheet-related]');
    const relatedList = backdrop.querySelector('[data-sheet-related-list]');
    const closeButton = backdrop.querySelector('[data-product-sheet-close]');
    let previousFocus = null;
    let relatedRequest;

    const close = () => {
        backdrop.hidden = true;
        document.body.classList.remove('product-sheet-open');
        previousFocus?.focus();
    };

    const show = (card) => {
        const data = card.dataset;
        relatedRequest?.abort();
        relatedRequest = null;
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

        relatedSection.hidden = true;
        relatedList.replaceChildren();
        if (data.productRelatedUrl) {
            relatedRequest = new AbortController();
            fetch(data.productRelatedUrl, { headers: { Accept: 'application/json' }, signal: relatedRequest.signal })
                .then((response) => response.ok ? response.json() : [])
                .then((products) => {
                    if (!Array.isArray(products) || !products.length) return;
                    products.forEach((product) => {
                        const item = document.createElement('button');
                        item.type = 'button';
                        item.className = 'product-sheet-related-card';
                        item.dataset.productModal = '';
                        item.dataset.productName = product.name || '';
                        item.dataset.productPrice = product.price || '';
                        item.dataset.productCurrency = product.currency || '';
                        item.dataset.productCategory = product.category || '';
                        item.dataset.productDescription = product.description || '';
                        item.dataset.productStock = product.stock || '';
                        item.dataset.productImage = product.image || '';
                        item.dataset.productImages = JSON.stringify(product.images || []);
                        item.dataset.productWhatsapp = product.whatsapp || '#';
                        item.dataset.productRelatedUrl = product.related_url || '';

                        const photo = document.createElement('span');
                        photo.className = 'product-sheet-related-photo';
                        if (product.image) {
                            const thumb = document.createElement('img');
                            thumb.src = product.image;
                            thumb.alt = '';
                            thumb.loading = 'lazy';
                            photo.append(thumb);
                        }
                        const name = document.createElement('strong');
                        name.textContent = product.name || '';
                        const price = document.createElement('small');
                        price.textContent = `${product.price || ''} ${product.currency || ''}`.trim();
                        item.append(photo, name, price);
                        item.addEventListener('click', () => show(item));
                        relatedList.append(item);
                    });
                    relatedSection.hidden = false;
                })
                .catch((error) => { if (error.name !== 'AbortError') relatedSection.hidden = true; });
        }

        previousFocus = document.activeElement;
        backdrop.hidden = false;
        document.body.classList.add('product-sheet-open');
        requestAnimationFrame(() => sheet.focus());
    };

    document.addEventListener('click', (event) => {
        const link = event.target.closest('.store-product-card a, [data-open-product-sheet]');
        if (!link) return;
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

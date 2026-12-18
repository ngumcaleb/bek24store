(() => {
    document.querySelectorAll('[data-product-search]').forEach((form, formIndex) => {

    const input = form.querySelector('[data-search-input]');
    const list = form.querySelector('.search-suggestions');
    const endpoint = form.dataset.suggestionsUrl;
    let debounceTimer;
    let requestController;
    let activeIndex = -1;

    if (!input || !list || !endpoint) return;

    const closeSuggestions = () => {
        list.hidden = true;
        input.setAttribute('aria-expanded', 'false');
        input.removeAttribute('aria-activedescendant');
        activeIndex = -1;
    };

    const showMessage = (message) => {
        list.replaceChildren();
        const status = document.createElement('div');
        status.className = 'search-suggestion-message';
        status.setAttribute('role', 'status');
        status.textContent = message;
        list.append(status);
        list.hidden = false;
        input.setAttribute('aria-expanded', 'true');
        input.removeAttribute('aria-activedescendant');
        activeIndex = -1;
    };

    const renderSuggestions = (products, query) => {
        list.replaceChildren();

        if (!products.length) {
            showMessage(`No products found for “${query}”.`);
            return;
        }

        products.forEach((product, index) => {
            const option = document.createElement('a');
            option.className = 'search-suggestion';
            option.id = `product-suggestion-${formIndex}-${index}`;
            option.href = product.url;
            option.setAttribute('role', 'option');
            option.setAttribute('aria-selected', 'false');

            const imageBox = document.createElement('span');
            imageBox.className = 'search-suggestion-image';
            if (product.image) {
                const image = document.createElement('img');
                image.src = product.image;
                image.alt = '';
                image.loading = 'lazy';
                imageBox.append(image);
            }

            const copy = document.createElement('span');
            copy.className = 'search-suggestion-copy';

            const name = document.createElement('strong');
            name.textContent = product.name;
            copy.append(name);

            if (product.category) {
                const category = document.createElement('small');
                category.textContent = product.category;
                copy.append(category);
            }

            const price = document.createElement('span');
            price.className = 'search-suggestion-price';
            price.append(document.createTextNode(product.price+' '));
            const currency = document.createElement('small');
            currency.textContent = product.currency;
            price.append(currency);

            option.append(imageBox, copy, price);
            list.append(option);
        });

        list.hidden = false;
        input.setAttribute('aria-expanded', 'true');
        activeIndex = -1;
    };

    const loadSuggestions = async (query) => {
        requestController?.abort();
        requestController = new AbortController();

        const url = new URL(endpoint, window.location.origin);
        url.searchParams.set('q', query);
        showMessage('Searching products…');

        try {
            const response = await fetch(url, {
                headers: { Accept: 'application/json' },
                signal: requestController.signal,
            });

            if (!response.ok) throw new Error('Search suggestions request failed.');

            const products = await response.json();
            if (input.value.trim() === query) renderSuggestions(products, query);
        } catch (error) {
            if (error.name !== 'AbortError' && input.value.trim() === query) {
                showMessage('Suggestions are temporarily unavailable. Press Enter to search.');
            }
        }
    };

    input.addEventListener('input', () => {
        window.clearTimeout(debounceTimer);
        requestController?.abort();

        const query = input.value.trim();
        if (query.length < 2) {
            closeSuggestions();
            return;
        }

        debounceTimer = window.setTimeout(() => loadSuggestions(query), 180);
    });

    input.addEventListener('focus', () => {
        if (list.childElementCount && input.value.trim().length >= 2) {
            list.hidden = false;
            input.setAttribute('aria-expanded', 'true');
        }
    });

    input.addEventListener('keydown', (event) => {
        const options = Array.from(list.querySelectorAll('[role="option"]'));
        if (list.hidden || !options.length) {
            if (event.key === 'Escape') closeSuggestions();
            return;
        }

        if (event.key === 'ArrowDown' || event.key === 'ArrowUp') {
            event.preventDefault();
            const direction = event.key === 'ArrowDown' ? 1 : -1;
            activeIndex = (activeIndex + direction + options.length) % options.length;
            options.forEach((option, index) => {
                const active = index === activeIndex;
                option.classList.toggle('is-active', active);
                option.setAttribute('aria-selected', String(active));
            });
            input.setAttribute('aria-activedescendant', options[activeIndex].id);
        } else if (event.key === 'Enter' && activeIndex >= 0) {
            event.preventDefault();
            options[activeIndex].click();
        } else if (event.key === 'Escape') {
            closeSuggestions();
        }
    });

    document.addEventListener('pointerdown', (event) => {
        if (!form.contains(event.target)) closeSuggestions();
    });

    document.addEventListener('keydown', (event) => {
        if (event.key === 'Escape') closeSuggestions();
    });
    });
})();

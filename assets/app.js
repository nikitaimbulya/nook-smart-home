(() => {
    const cartLink = document.getElementById('cartLink');
    const cartCount = document.getElementById('cartCount');
    const toast = document.getElementById('toast');
    let toastTimer;

    function showToast(message, isError = false) {
        if (!toast) return;
        toast.textContent = message;
        toast.classList.toggle('toast-error', isError);
        toast.classList.add('show');
        window.clearTimeout(toastTimer);
        toastTimer = window.setTimeout(() => toast.classList.remove('show'), 2600);
    }

    function updateCount(count) {
        if (!cartCount) return;
        cartCount.textContent = String(count);
        if (cartLink) cartLink.setAttribute('aria-label', `Корзина, товаров: ${count}`);
        cartCount.classList.remove('count-pop');
        void cartCount.offsetWidth;
        cartCount.classList.add('count-pop');
    }

    function flyToCart(form) {
        if (!cartLink || window.matchMedia('(prefers-reduced-motion: reduce)').matches) return;
        const source = form.closest('.product-card')?.querySelector('.product-image')
            || form.closest('.detail-layout')?.querySelector('.detail-image')
            || form.querySelector('button');
        if (!source) return;
        const from = source.getBoundingClientRect();
        const to = cartLink.getBoundingClientRect();
        const particle = document.createElement('span');
        particle.className = 'fly-particle';
        const img = source.querySelector('img');
        if (img) {
            const clone = document.createElement('img');
            clone.src = img.currentSrc || img.src;
            clone.alt = '';
            particle.appendChild(clone);
        } else {
            particle.textContent = source.querySelector('.product-art-icon, .detail-art-icon')?.textContent || '✦';
        }
        document.body.appendChild(particle);
        const startX = from.left + from.width / 2 - 25;
        const startY = from.top + from.height / 2 - 25;
        const endX = to.left + to.width / 2 - 25;
        const endY = to.top + to.height / 2 - 25;
        particle.style.left = `${startX}px`;
        particle.style.top = `${startY}px`;
        const animation = particle.animate([
            { transform: 'translate(0, 0) scale(1) rotate(0deg)', opacity: 1 },
            { transform: `translate(${(endX - startX) * .55}px, ${(endY - startY) * .38 - 75}px) scale(.72) rotate(100deg)`, opacity: 1, offset: .62 },
            { transform: `translate(${endX - startX}px, ${endY - startY}px) scale(.12) rotate(190deg)`, opacity: .15 }
        ], { duration: 720, easing: 'cubic-bezier(.22,.75,.22,1)' });
        animation.onfinish = () => particle.remove();
        cartLink.classList.add('cart-arrive');
        window.setTimeout(() => cartLink.classList.remove('cart-arrive'), 500);
    }

    document.addEventListener('submit', async (event) => {
        const form = event.target.closest('.add-to-cart-form');
        if (!form) return;
        event.preventDefault();
        const button = form.querySelector('button[type="submit"]');
        if (!button || button.disabled || form.dataset.busy === '1') return;

        const isCardButton = button.classList.contains('add-button');
        const oldMarkup = button.innerHTML;
        const oldLabel = button.getAttribute('aria-label');
        const wait = (ms) => new Promise((resolve) => window.setTimeout(resolve, ms));
        form.dataset.busy = '1';
        button.disabled = true;

        if (isCardButton) {
            button.classList.add('is-expanded', 'is-loading');
            button.setAttribute('aria-label', 'Добавляем товар в корзину');
            const label = button.querySelector('.add-button-label');
            if (label) label.textContent = 'Добавляем…';
        } else {
            button.classList.add('is-loading');
            button.setAttribute('aria-label', 'Добавляем товар в корзину');
            button.innerHTML = '<span class="add-button-label">Добавляем…</span>';
        }

        try {
            const data = new FormData(form);
            data.set('ajax', '1');
            const response = await fetch(form.action, {
                method: 'POST',
                body: data,
                headers: { 'X-Requested-With': 'XMLHttpRequest' },
                credentials: 'same-origin'
            });
            const result = await response.json();
            if (!response.ok || !result.success) throw new Error(result.message || 'Не удалось добавить товар.');

            flyToCart(form);
            updateCount(result.count);
            showToast(`${form.dataset.productName || 'Товар'} добавлен в корзину`);

            if (isCardButton) {
                button.classList.remove('is-loading');
                button.classList.add('is-added');
                const label = button.querySelector('.add-button-label');
                if (label) label.textContent = 'Добавлено';
                button.setAttribute('aria-label', 'Товар добавлен в корзину');

                // Даём галочке и надписи немного задержаться, затем мягко
                // возвращаем кнопку к исходному компактному плюсику.
                await wait(1050);
                button.classList.remove('is-expanded', 'is-added');
                await wait(430);
                button.setAttribute('aria-label', oldLabel || 'Добавить в корзину');
            } else {
                button.classList.add('added');
                button.innerHTML = '<span class="add-button-icon" aria-hidden="true">✓</span><span class="add-button-label">Добавлено</span>';
                button.setAttribute('aria-label', 'Товар добавлен в корзину');
                await wait(1200);
                button.innerHTML = oldMarkup;
                button.classList.remove('added');
                button.setAttribute('aria-label', oldLabel || 'Добавить в корзину');
            }
        } catch (error) {
            showToast(error.message || 'Ошибка соединения. Попробуй ещё раз.', true);
            if (isCardButton) {
                button.classList.remove('is-loading', 'is-expanded', 'is-added');
                await wait(430);
                button.setAttribute('aria-label', oldLabel || 'Добавить в корзину');
            } else {
                button.innerHTML = oldMarkup;
                button.setAttribute('aria-label', oldLabel || 'Добавить в корзину');
            }
        } finally {
            button.disabled = false;
            button.classList.remove('is-loading');
            form.dataset.busy = '0';
        }
    });

    // Плавное появление блоков при прокрутке.
    // Карточки анимируем независимо от системного reduce-motion: это
    // явно запрошенный пользователем эффект, без резкого размытия.
    const prefersReducedMotion = window.matchMedia('(prefers-reduced-motion: reduce)').matches;
    if ('IntersectionObserver' in window) {
        const revealTargets = document.querySelectorAll(
            '.hero-copy, .hero-device, .category-strip, .catalog-heading, .filter-panel, .product-card, .bottom-promo, .stat-card, .admin-section, .page-intro, .detail-layout, .form-card'
        );
        let cardRevealIndex = 0;
        const observedTargets = [];

        revealTargets.forEach((el) => {
            const isProductCard = el.classList.contains('product-card');
            // Other page sections respect the operating-system motion preference.
            if (prefersReducedMotion && !isProductCard) {
                el.classList.add('is-visible');
                return;
            }
            el.classList.add('scroll-reveal');
            if (!isProductCard) el.classList.add('scroll-reveal-soft');
            if (isProductCard) {
                el.style.setProperty('--card-reveal-delay', `${(cardRevealIndex % 3) * 85}ms`);
                cardRevealIndex += 1;
            }
            observedTargets.push(el);
        });

        const observer = new IntersectionObserver((entries) => {
            entries.forEach((entry) => {
                if (!entry.isIntersecting) return;
                entry.target.classList.add('is-visible');
                observer.unobserve(entry.target);
            });
        }, { threshold: .12, rootMargin: '0px 0px -52px 0px' });

        observedTargets.forEach((el) => observer.observe(el));
    } else {
        document.querySelectorAll('.scroll-reveal, .product-card, .bottom-promo, .stat-card, .admin-section').forEach((el) => el.classList.add('is-visible'));
    }
})();

// Живой каталог: фильтры применяются без перезагрузки страницы.
(() => {
    const form = document.getElementById('catalogFilters');
    const results = document.getElementById('catalogResults');
    const categoryStrip = document.getElementById('categoryStrip');
    if (!form || !results) return;

    let debounceTimer = null;
    let activeController = null;
    let requestId = 0;

    const wait = (ms) => new Promise((resolve) => window.setTimeout(resolve, ms));

    function setBusy(busy) {
        results.setAttribute('aria-busy', busy ? 'true' : 'false');
        results.classList.toggle('is-updating', busy);
        form.classList.toggle('is-filtering', busy);
    }

    function syncCategoryChips(parsedDocument) {
        if (!categoryStrip) return;
        const incoming = parsedDocument.getElementById('categoryStrip');
        if (!incoming) return;
        const incomingLinks = Array.from(incoming.querySelectorAll('.category-chip'));
        const currentLinks = Array.from(categoryStrip.querySelectorAll('.category-chip'));
        currentLinks.forEach((link, index) => {
            link.classList.toggle('active', incomingLinks[index]?.classList.contains('active') || false);
        });
    }

    function animateNewCards() {
        const cards = Array.from(results.querySelectorAll('.product-card'));
        cards.forEach((card, index) => {
            card.classList.add('filter-enter', 'filter-live-card');
            card.style.setProperty('--filter-order', String(Math.min(index, 12)));
        });
        requestAnimationFrame(() => {
            requestAnimationFrame(() => {
                cards.forEach((card) => card.classList.remove('filter-enter'));
                window.setTimeout(() => cards.forEach((card) => card.style.removeProperty('--filter-order')), 650);
            });
        });
    }

    async function refreshCatalog({ updateAddress = true } = {}) {
        const currentRequest = ++requestId;
        if (activeController) activeController.abort();
        activeController = new AbortController();

        const targetUrl = new URL(form.action, window.location.href);
        const query = new URLSearchParams(new FormData(form));
        for (const [key, value] of [...query.entries()]) {
            if (String(value).trim() === '') query.delete(key);
        }
        targetUrl.search = query.toString();
        setBusy(true);

        try {
            const response = await fetch(targetUrl.toString(), {
                method: 'GET',
                headers: { 'X-Requested-With': 'XMLHttpRequest' },
                credentials: 'same-origin',
                cache: 'no-store',
                signal: activeController.signal
            });
            if (!response.ok) throw new Error('Не удалось обновить каталог.');
            const html = await response.text();
            if (currentRequest !== requestId) return;

            const parsed = new DOMParser().parseFromString(html, 'text/html');
            const incomingResults = parsed.getElementById('catalogResults');
            if (!incomingResults) throw new Error('Не удалось прочитать список товаров.');

            const oldCards = Array.from(results.querySelectorAll('.product-card'));
            oldCards.forEach((card) => card.classList.add('is-leaving'));
            if (oldCards.length) await wait(115);
            if (currentRequest !== requestId) return;

            results.innerHTML = incomingResults.innerHTML;
            syncCategoryChips(parsed);
            animateNewCards();
            if (updateAddress) {
                const nextAddress = targetUrl.pathname + targetUrl.search + targetUrl.hash;
                window.history.replaceState({ liveCatalog: true }, '', nextAddress);
            }
        } catch (error) {
            if (error.name !== 'AbortError' && currentRequest === requestId) {
                const toast = document.getElementById('toast');
                if (toast) {
                    toast.textContent = error.message || 'Не удалось обновить каталог. Попробуй ещё раз.';
                    toast.classList.add('toast-error', 'show');
                    window.setTimeout(() => toast.classList.remove('show'), 2400);
                }
            }
        } finally {
            if (currentRequest === requestId) setBusy(false);
        }
    }

    function scheduleRefresh(delay = 190) {
        window.clearTimeout(debounceTimer);
        debounceTimer = window.setTimeout(() => refreshCatalog(), delay);
    }

    form.addEventListener('input', (event) => {
        const field = event.target;
        if (!(field instanceof HTMLInputElement)) return;
        if (['q', 'min', 'max'].includes(field.name)) scheduleRefresh(220);
    });

    form.addEventListener('change', (event) => {
        const field = event.target;
        if (field instanceof HTMLSelectElement) scheduleRefresh(0);
        else if (field instanceof HTMLInputElement && ['q', 'min', 'max'].includes(field.name)) scheduleRefresh(0);
    });

    form.addEventListener('submit', (event) => {
        event.preventDefault();
        window.clearTimeout(debounceTimer);
        refreshCatalog();
    });

    const resetLink = form.querySelector('.reset-filter');
    if (resetLink) {
        resetLink.addEventListener('click', (event) => {
            event.preventDefault();
            form.reset();
            const sortField = form.elements.namedItem('sort');
            if (sortField) sortField.value = 'new';
            window.clearTimeout(debounceTimer);
            refreshCatalog();
        });
    }

    results.addEventListener('click', (event) => {
        const showAllLink = event.target.closest('a');
        if (!showAllLink) return;
        const linkUrl = new URL(showAllLink.href, window.location.href);
        if (linkUrl.origin !== window.location.origin || linkUrl.pathname !== new URL(form.action, window.location.href).pathname) return;
        event.preventDefault();
        const params = linkUrl.searchParams;
        ['q', 'min', 'max', 'category', 'availability', 'sort'].forEach((name) => {
            const field = form.elements.namedItem(name);
            if (field) field.value = params.get(name) || (name === 'sort' ? 'new' : '');
        });
        refreshCatalog();
    });

    if (categoryStrip) {
        categoryStrip.addEventListener('click', (event) => {
            const link = event.target.closest('a.category-chip');
            if (!link) return;
            const linkUrl = new URL(link.href, window.location.href);
            if (linkUrl.origin !== window.location.origin || linkUrl.pathname !== new URL(form.action, window.location.href).pathname) return;
            event.preventDefault();
            const categorySelect = form.elements.namedItem('category');
            if (categorySelect) categorySelect.value = linkUrl.searchParams.get('category') || '';
            refreshCatalog();
        });
    }

    window.addEventListener('popstate', () => {
        const params = new URLSearchParams(window.location.search);
        ['q', 'min', 'max', 'category', 'availability', 'sort'].forEach((name) => {
            const field = form.elements.namedItem(name);
            if (field) field.value = params.get(name) || (name === 'sort' ? 'new' : '');
        });
        refreshCatalog({ updateAddress: false });
    });
})();

// Soft botanical parallax: background ornaments move slower than the page scroll.
(() => {
    const layers = Array.from(document.querySelectorAll('.nook-atmosphere [data-parallax]'));
    if (!layers.length || window.matchMedia('(prefers-reduced-motion: reduce)').matches) return;

    let framePending = false;
    const updateParallax = () => {
        const scrollY = Math.max(0, window.scrollY || window.pageYOffset || 0);
        layers.forEach((layer) => {
            const speed = Number.parseFloat(layer.dataset.parallax || '0');
            if (!Number.isFinite(speed)) return;
            const shift = Math.min(scrollY * speed, 420);
            layer.style.setProperty('--parallax-shift', `${shift.toFixed(1)}px`);
        });
        framePending = false;
    };

    const requestParallaxUpdate = () => {
        if (framePending) return;
        framePending = true;
        window.requestAnimationFrame(updateParallax);
    };

    window.addEventListener('scroll', requestParallaxUpdate, { passive: true });
    window.addEventListener('resize', requestParallaxUpdate, { passive: true });
    updateParallax();
})();


// NOOK 5.19 — refined, non-distorting modal motion with a soft shared origin.
(() => {
    let activeModal = null;
    const reducedMotion = window.matchMedia('(prefers-reduced-motion: reduce)').matches;

    function makeElement(tag, className, text) {
        const node = document.createElement(tag);
        if (className) node.className = className;
        if (text !== undefined) node.textContent = text;
        return node;
    }

    function makeModal(card, sourceLink) {
        const overlay = makeElement('div', 'nook-product-modal');
        overlay.setAttribute('aria-hidden', 'false');
        const panel = makeElement('section', 'nook-product-modal__panel');
        panel.setAttribute('role', 'dialog');
        panel.setAttribute('aria-modal', 'true');

        const titleText = card.querySelector('.product-title-row h3')?.textContent.trim() || 'Товар NOOK';
        const titleId = `nook-product-modal-title-${Date.now()}`;
        panel.setAttribute('aria-labelledby', titleId);

        const close = makeElement('button', 'nook-product-modal__close', '×');
        close.type = 'button';
        close.setAttribute('aria-label', 'Закрыть подробности');

        const imageSource = card.querySelector('.product-image');
        const visual = makeElement('div', 'nook-product-modal__visual');
        if (imageSource) {
            imageSource.classList.forEach((className) => {
                if (className.startsWith('art-')) visual.classList.add(className);
            });
            const sourceImage = imageSource.querySelector('img');
            if (sourceImage) {
                const image = sourceImage.cloneNode(true);
                image.alt = titleText;
                visual.appendChild(image);
            } else {
                const icon = imageSource.querySelector('.product-art-icon');
                if (icon) {
                    const iconCopy = icon.cloneNode(true);
                    iconCopy.classList.remove('product-art-icon');
                    iconCopy.classList.add('detail-art-icon');
                    visual.appendChild(iconCopy);
                }
                const artLabel = imageSource.querySelector('.product-art-label');
                if (artLabel) visual.appendChild(artLabel.cloneNode(true));
            }
            const glow = imageSource.querySelector('.image-glow');
            if (glow) visual.appendChild(glow.cloneNode(true));
            const categoryTag = imageSource.querySelector('.product-category-tag');
            if (categoryTag) visual.appendChild(categoryTag.cloneNode(true));
        }

        const copy = makeElement('div', 'nook-product-modal__copy');
        const category = imageSource?.querySelector('.product-category-tag')?.textContent.trim() || 'Управление';
        const eyebrow = makeElement('p', 'nook-product-modal__eyebrow', `${category} / УМНЫЙ ДОМ`);
        const title = makeElement('h2', 'nook-product-modal__title', titleText);
        title.id = titleId;
        const sourceDescription = card.querySelector('.product-description');
        const description = makeElement('p', 'nook-product-modal__description', sourceDescription?.textContent.trim() || 'Устройство для комфортного и удобного дома.');
        const buyRow = makeElement('div', 'nook-product-modal__buy-row');
        const price = makeElement('strong', 'nook-product-modal__price', card.querySelector('.price')?.textContent.trim() || '');
        const sourceStock = card.querySelector('.stock');
        const stock = makeElement('span', `nook-product-modal__stock ${sourceStock?.classList.contains('out-stock') ? 'out-stock' : 'in-stock'}`, sourceStock?.textContent.trim() || 'Наличие уточняется');
        buyRow.append(price, stock);

        const perks = makeElement('div', 'nook-product-modal__perks');
        perks.append(
            makeElement('span', '', 'Подходит для умного дома'),
            makeElement('span', '', 'Управление комфортом каждый день')
        );

        const sourceForm = card.querySelector('.add-to-cart-form');
        let form = null;
        if (sourceForm) {
            form = sourceForm.cloneNode(false);
            form.className = 'add-to-cart-form nook-modal-add-form';
            sourceForm.querySelectorAll('input[type="hidden"]').forEach((input) => form.appendChild(input.cloneNode(true)));
            const addButton = makeElement('button', 'nook-product-modal__add', 'Добавить в корзину  ＋');
            addButton.type = 'submit';
            addButton.disabled = !!sourceForm.querySelector('button:disabled');
            addButton.setAttribute('aria-label', `Добавить ${titleText} в корзину`);
            form.appendChild(addButton);
        }

        copy.append(eyebrow, title, description, buyRow, perks);
        if (form) copy.appendChild(form);
        panel.append(close, visual, copy);
        overlay.appendChild(panel);
        return { overlay, panel, close, sourceLink };
    }

    function getSoftOriginOffset(sourceRect, targetRect) {
        const sourceX = sourceRect.left + sourceRect.width / 2;
        const sourceY = sourceRect.top + sourceRect.height / 2;
        const targetX = targetRect.left + targetRect.width / 2;
        const targetY = targetRect.top + targetRect.height / 2;
        const clamp = (value, limit) => Math.max(-limit, Math.min(limit, value));
        return {
            x: clamp((sourceX - targetX) * 0.11, 58),
            y: clamp((sourceY - targetY) * 0.11, 48)
        };
    }

    function animateOverlayIn(overlay) {
        return overlay.animate([
            { opacity: 0, backdropFilter: 'blur(0px)' },
            { opacity: 1, backdropFilter: 'blur(8px)' }
        ], {
            duration: 390,
            easing: 'cubic-bezier(.22, 1, .36, 1)',
            fill: 'both'
        });
    }

    function animatePanelIn(panel, offset) {
        return panel.animate([
            {
                opacity: 0.55,
                transform: `translate3d(${offset.x}px, ${offset.y}px, 0) scale(.955)`,
                filter: 'blur(.7px)'
            },
            {
                opacity: 1,
                transform: 'translate3d(0, 0, 0) scale(1)',
                filter: 'blur(0px)'
            }
        ], {
            duration: 510,
            easing: 'cubic-bezier(.16, 1, .3, 1)',
            fill: 'both'
        });
    }

    async function closeModal() {
        const state = activeModal;
        if (!state || state.closing) return;
        state.closing = true;
        const { overlay, panel, sourceLink } = state;

        panel.getAnimations().forEach((animation) => animation.cancel());
        overlay.getAnimations().forEach((animation) => animation.cancel());

        if (!reducedMotion) {
            const panelRect = panel.getBoundingClientRect();
            const sourceRect = sourceLink?.getBoundingClientRect();
            let x = 0;
            let y = 8;
            if (sourceRect && sourceRect.width > 0 && sourceRect.height > 0) {
                const panelX = panelRect.left + panelRect.width / 2;
                const panelY = panelRect.top + panelRect.height / 2;
                const sourceX = sourceRect.left + sourceRect.width / 2;
                const sourceY = sourceRect.top + sourceRect.height / 2;
                const clamp = (value, limit) => Math.max(-limit, Math.min(limit, value));
                x = clamp((sourceX - panelX) * 0.055, 30);
                y = clamp((sourceY - panelY) * 0.055, 26);
            }

            const panelExit = panel.animate([
                { opacity: 1, transform: 'translate3d(0, 0, 0) scale(1)', filter: 'blur(0px)' },
                { opacity: 0, transform: `translate3d(${x}px, ${y}px, 0) scale(.975)`, filter: 'blur(.45px)' }
            ], {
                duration: 330,
                easing: 'cubic-bezier(.4, 0, .8, .25)',
                fill: 'forwards'
            });
            const overlayExit = overlay.animate([
                { opacity: 1, backdropFilter: 'blur(8px)' },
                { opacity: 0, backdropFilter: 'blur(0px)' }
            ], {
                duration: 350,
                easing: 'cubic-bezier(.4, 0, .2, 1)',
                fill: 'forwards'
            });
            try {
                await Promise.all([panelExit.finished, overlayExit.finished]);
            } catch (_) {
                // The modal may be interrupted by navigation or page teardown.
            }
        }

        overlay.remove();
        document.body.style.overflow = state.previousOverflow;
        activeModal = null;
        if (sourceLink?.isConnected) sourceLink.focus({ preventScroll: true });
    }

    document.addEventListener('click', (event) => {
        const detailsLink = event.target.closest('.details-link');
        if (detailsLink) {
            if (event.defaultPrevented || event.button !== 0 || event.metaKey || event.ctrlKey || event.shiftKey || event.altKey) return;
            const card = detailsLink.closest('.product-card');
            if (!card || activeModal) return;
            event.preventDefault();

            const originRect = detailsLink.getBoundingClientRect();
            const modal = makeModal(card, detailsLink);
            const { overlay, panel, close } = modal;
            const previousOverflow = document.body.style.overflow;
            document.body.appendChild(overlay);
            document.body.style.overflow = 'hidden';
            activeModal = { ...modal, closing: false, previousOverflow };

            requestAnimationFrame(() => {
                overlay.classList.add('is-open');
                if (!reducedMotion && originRect.width > 0 && originRect.height > 0) {
                    const targetRect = panel.getBoundingClientRect();
                    const offset = getSoftOriginOffset(originRect, targetRect);
                    const overlayIn = animateOverlayIn(overlay);
                    const panelIn = animatePanelIn(panel, offset);
                    Promise.all([overlayIn.finished, panelIn.finished]).then(() => {
                        if (activeModal?.panel !== panel || activeModal.closing) return;
                        panel.style.transform = '';
                        panel.style.opacity = '';
                        panel.style.filter = '';
                        panelIn.cancel();
                        overlayIn.cancel();
                    }).catch(() => { /* animation intentionally interrupted */ });
                }
                close.focus({ preventScroll: true });
            });
        }

        if (!activeModal) return;
        if (event.target === activeModal.overlay || event.target.closest('.nook-product-modal__close')) {
            closeModal();
        }
    });

    document.addEventListener('keydown', (event) => {
        if (!activeModal) return;
        if (event.key === 'Escape') {
            event.preventDefault();
            closeModal();
            return;
        }
        if (event.key === 'Tab') {
            const focusable = Array.from(activeModal.panel.querySelectorAll('button:not(:disabled), a[href], input:not(:disabled), [tabindex]:not([tabindex="-1"])'));
            if (!focusable.length) return;
            const first = focusable[0];
            const last = focusable[focusable.length - 1];
            if (event.shiftKey && document.activeElement === first) { event.preventDefault(); last.focus(); }
            else if (!event.shiftKey && document.activeElement === last) { event.preventDefault(); first.focus(); }
        }
    });
})();

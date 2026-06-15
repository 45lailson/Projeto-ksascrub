(() => {
    const search = document.querySelector('#catalogSearch');
    const color = document.querySelector('#colorFilter');
    const featured = document.querySelector('#featuredFilter');
    const sort = document.querySelector('#sortFilter');
    const perPage = document.querySelector('#perPage');
    const grid = document.querySelector('#catalogGrid');
    const items = [...document.querySelectorAll('.catalog-item')];
    const empty = document.querySelector('#emptyCatalog');
    const visibleCount = document.querySelector('#visibleCatalogCount');
    const visibleLabel = document.querySelector('#visibleCatalogLabel');
    const paginationWrap = document.querySelector('#catalogPaginationWrap');
    const pagination = document.querySelector('#catalogPagination');
    let currentPage = 1;

    const normalize = value => (value || '')
        .toLocaleLowerCase('pt-BR')
        .normalize('NFD')
        .replace(/[\u0300-\u036f]/g, '');

    const pageSize = () => Math.max(1, Number(perPage?.value || 6));

    const compareByName = (a, b) => normalize(a.dataset.name).localeCompare(normalize(b.dataset.name), 'pt-BR');

    const filteredItems = () => {
        const term = normalize(search?.value);
        const selectedColor = normalize(color?.value);
        const selectedFeatured = featured?.value || '';
        const selectedSort = sort?.value || 'featured';

        const results = items.filter(item => {
            const matchesTerm = normalize(item.dataset.search).includes(term);
            const matchesColor = !selectedColor || normalize(item.dataset.color) === selectedColor;
            const matchesFeatured = selectedFeatured !== '1' || item.dataset.featured === '1';
            return matchesTerm && matchesColor && matchesFeatured;
        });

        results.sort((a, b) => {
            if (selectedSort === 'az') return compareByName(a, b);
            if (selectedSort === 'za') return compareByName(b, a);

            const featuredDiff = Number(b.dataset.featured || 0) - Number(a.dataset.featured || 0);
            if (featuredDiff !== 0) return featuredDiff;
            return Number(a.dataset.order || 0) - Number(b.dataset.order || 0);
        });

        return results;
    };

    const buildPagination = totalPages => {
        if (!pagination || !paginationWrap) return;
        pagination.innerHTML = '';
        paginationWrap.classList.toggle('d-none', totalPages <= 1);
        if (totalPages <= 1) return;

        const appendItem = (label, page, active = false, disabled = false) => {
            const li = document.createElement('li');
            li.className = `page-item${active ? ' active' : ''}${disabled ? ' disabled' : ''}`;
            const button = document.createElement('button');
            button.type = 'button';
            button.className = 'page-link';
            button.textContent = label;
            button.disabled = disabled;
            button.addEventListener('click', () => {
                if (disabled || page === currentPage) return;
                currentPage = page;
                applyFilter();
                document.querySelector('#catalogo')?.scrollIntoView({ behavior:'smooth', block:'start' });
            });
            li.append(button);
            pagination.append(li);
        };

        appendItem('‹', Math.max(1, currentPage - 1), false, currentPage === 1);

        const pages = [];
        for (let index = 1; index <= totalPages; index += 1) {
            const nearCurrent = Math.abs(index - currentPage) <= 1;
            if (index === 1 || index === totalPages || nearCurrent) {
                pages.push(index);
            } else if (pages[pages.length - 1] !== '…') {
                pages.push('…');
            }
        }

        pages.forEach(value => {
            if (value === '…') {
                const li = document.createElement('li');
                li.className = 'page-item disabled';
                li.innerHTML = '<span class="page-link">…</span>';
                pagination.append(li);
                return;
            }
            appendItem(String(value), Number(value), Number(value) === currentPage, false);
        });

        appendItem('›', Math.min(totalPages, currentPage + 1), false, currentPage === totalPages);
    };

    const applyFilter = () => {
        if (!grid || items.length === 0) {
            empty?.classList.toggle('d-none', true);
            return;
        }

        const results = filteredItems();
        const totalVisible = results.length;
        const totalPages = Math.max(1, Math.ceil(totalVisible / pageSize()));
        currentPage = Math.min(currentPage, totalPages);

        items.forEach(item => item.classList.add('d-none'));
        results.forEach(item => grid.appendChild(item));

        const start = (currentPage - 1) * pageSize();
        const currentItems = results.slice(start, start + pageSize());
        currentItems.forEach(item => item.classList.remove('d-none'));

        empty?.classList.toggle('d-none', totalVisible !== 0);
        if (visibleCount) visibleCount.textContent = String(totalVisible);
        if (visibleLabel) visibleLabel.textContent = totalVisible === 1 ? 'modelo disponível' : 'modelos disponíveis';
        buildPagination(totalPages);
    };

    [search, color, featured, sort, perPage].forEach(input => {
        input?.addEventListener(input.tagName === 'INPUT' ? 'input' : 'change', () => {
            currentPage = 1;
            applyFilter();
        });
    });
    applyFilter();

    const mobileWhatsapp = document.querySelector('.mobile-whatsapp');
    const updateMobileWhatsapp = () => {
        if (!mobileWhatsapp) return;
        mobileWhatsapp.classList.toggle('is-visible', window.scrollY > 220);
    };
    window.addEventListener('scroll', updateMobileWhatsapp, { passive:true });
    updateMobileWhatsapp();

    if (typeof bootstrap !== 'undefined') {
        const navCollapseElement = document.querySelector('#siteNav');
        if (navCollapseElement) {
            const navCollapse = bootstrap.Collapse.getOrCreateInstance(navCollapseElement, { toggle:false });
            document.querySelectorAll('#siteNav .nav-link, #siteNav .btn').forEach(link => link.addEventListener('click', () => {
                if (window.innerWidth < 992) navCollapse.hide();
            }));
        }
    }

    const modalElement = document.querySelector('#galleryModal');
    if (!modalElement || typeof bootstrap === 'undefined') return;

    const modal = new bootstrap.Modal(modalElement);
    const image = document.querySelector('#galleryImage');
    const title = document.querySelector('#galleryTitle');
    const counter = document.querySelector('#galleryCounter');
    let images = [];
    let index = 0;
    let scale = 1;
    let translateX = 0;
    let translateY = 0;
    let dragging = false;
    let startX = 0;
    let startY = 0;

    const clamp = (value, min, max) => Math.min(max, Math.max(min, value));
    const render = () => {
        if (!images.length || !image) return;
        image.src = images[index];
        image.style.transform = `translate(${translateX}px, ${translateY}px) scale(${scale})`;
        if (counter) counter.textContent = `${index + 1} de ${images.length}`;
    };
    const resetTransform = () => {
        scale = 1;
        translateX = 0;
        translateY = 0;
        render();
    };
    const changeImage = direction => {
        if (!images.length) return;
        index = (index + direction + images.length) % images.length;
        resetTransform();
    };

    document.addEventListener('click', event => {
        const trigger = event.target.closest('[data-gallery]');
        if (!trigger) return;
        try { images = JSON.parse(trigger.dataset.gallery || '[]'); } catch { images = []; }
        if (!images.length) return;
        index = Number(trigger.dataset.index || 0);
        if (title) title.textContent = trigger.dataset.title || 'Galeria';
        resetTransform();
        modal.show();
    });

    document.querySelector('#galleryPrev')?.addEventListener('click', () => changeImage(-1));
    document.querySelector('#galleryNext')?.addEventListener('click', () => changeImage(1));
    document.querySelector('#zoomIn')?.addEventListener('click', () => { scale = clamp(scale + .25, 1, 3.5); render(); });
    document.querySelector('#zoomOut')?.addEventListener('click', () => { scale = clamp(scale - .25, 1, 3.5); if (scale === 1) { translateX = 0; translateY = 0; } render(); });
    document.querySelector('#zoomReset')?.addEventListener('click', resetTransform);

    image?.addEventListener('wheel', event => {
        event.preventDefault();
        scale = clamp(scale + (event.deltaY < 0 ? .18 : -.18), 1, 3.5);
        if (scale === 1) { translateX = 0; translateY = 0; }
        render();
    }, { passive:false });

    image?.addEventListener('pointerdown', event => {
        if (scale <= 1) return;
        dragging = true;
        startX = event.clientX - translateX;
        startY = event.clientY - translateY;
        image.setPointerCapture?.(event.pointerId);
    });
    image?.addEventListener('pointermove', event => {
        if (!dragging) return;
        translateX = event.clientX - startX;
        translateY = event.clientY - startY;
        render();
    });
    const stopDragging = () => { dragging = false; };
    image?.addEventListener('pointerup', stopDragging);
    image?.addEventListener('pointercancel', stopDragging);
    image?.addEventListener('dblclick', () => {
        scale = scale > 1 ? 1 : 2;
        translateX = 0;
        translateY = 0;
        render();
    });

    document.addEventListener('keydown', event => {
        if (!modalElement.classList.contains('show')) return;
        if (event.key === 'ArrowLeft') changeImage(-1);
        if (event.key === 'ArrowRight') changeImage(1);
    });

    const detailImage = document.querySelector('#detailMainImage');
    const detailTrigger = document.querySelector('#detailMainTrigger');
    document.querySelectorAll('[data-detail-image]').forEach(button => button.addEventListener('click', () => {
        if (!detailImage) return;
        detailImage.src = button.dataset.detailImage || '';
        if (detailTrigger) detailTrigger.dataset.index = button.dataset.detailIndex || '0';
        document.querySelectorAll('[data-detail-image]').forEach(item => item.classList.remove('active'));
        button.classList.add('active');
    }));
})();

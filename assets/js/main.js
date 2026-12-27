/* A S Ceylon Tours — Lightweight Vanilla JavaScript */
(function () {
    'use strict';

    // 1. Sticky header scroll state (for transparent hero overlay)
    const header = document.querySelector('[data-header]');
    if (header && header.classList.contains('site-header--overlay')) {
        const onScroll = () => {
            header.classList.toggle('is-scrolled', window.scrollY > 36);
        };
        onScroll();
        window.addEventListener('scroll', onScroll, { passive: true });
    }

    // 2. Mobile navigation drawer
    const menuToggle = document.querySelector('[data-menu-toggle]');
    const drawer = document.querySelector('[data-mobile-drawer]');
    const menuClose = document.querySelector('[data-menu-close]');

    if (menuToggle && drawer) {
        const closeDrawer = () => {
            drawer.hidden = true;
            menuToggle.setAttribute('aria-expanded', 'false');
            document.body.style.overflow = '';
            menuToggle.focus();
        };

        menuToggle.addEventListener('click', () => {
            drawer.hidden = false;
            menuToggle.setAttribute('aria-expanded', 'true');
            document.body.style.overflow = 'hidden';
            if (menuClose) menuClose.focus();
        });

        if (menuClose) menuClose.addEventListener('click', closeDrawer);
        drawer.addEventListener('click', (e) => {
            if (e.target === drawer) closeDrawer();
        });
        document.addEventListener('keydown', (e) => {
            if (e.key === 'Escape' && !drawer.hidden) closeDrawer();
        });
    }

    // 3. Homepage Hero Slider (01 — 05 counter + prev/next + gentle autoplay)
    const hero = document.querySelector('[data-hero-slider]');
    if (hero) {
        const slides = Array.from(hero.querySelectorAll('[data-hero-slide]'));
        const titleEl = hero.querySelector('[data-hero-title]');
        const subtitleEl = hero.querySelector('[data-hero-subtitle]');
        const currentEl = hero.querySelector('[data-hero-current]');
        const prevBtn = hero.querySelector('[data-hero-prev]');
        const nextBtn = hero.querySelector('[data-hero-next]');
        const jsonEl = hero.querySelector('[data-hero-slides-json]');

        let slideCopy = [];
        try {
            slideCopy = jsonEl ? JSON.parse(jsonEl.textContent || '[]') : [];
        } catch (_) {
            slideCopy = [];
        }

        let index = 0;
        const reducedMotion = window.matchMedia('(prefers-reduced-motion: reduce)').matches;
        let timer = null;

        const goTo = (nextIdx) => {
            index = (nextIdx + slides.length) % slides.length;
            slides.forEach((el, i) => el.classList.toggle('is-active', i === index));
            if (currentEl) currentEl.textContent = String(index + 1).padStart(2, '0');
            if (slideCopy[index]) {
                if (titleEl) titleEl.textContent = slideCopy[index].title;
                if (subtitleEl) subtitleEl.textContent = slideCopy[index].subtitle;
            }
        };

        const restartTimer = () => {
            if (reducedMotion || slides.length <= 1) return;
            window.clearInterval(timer);
            timer = window.setInterval(() => goTo(index + 1), 7000);
        };

        if (prevBtn) prevBtn.addEventListener('click', () => { goTo(index - 1); restartTimer(); });
        if (nextBtn) nextBtn.addEventListener('click', () => { goTo(index + 1); restartTimer(); });
        restartTimer();
    }

    // 4. Tours category filter
    const tourFilterRoot = document.querySelector('[data-tour-filter-root]');
    if (tourFilterRoot) {
        const btns = Array.from(tourFilterRoot.querySelectorAll('[data-tour-filter]'));
        const blocks = Array.from(tourFilterRoot.querySelectorAll('[data-tour-category]'));

        btns.forEach((btn) => {
            btn.addEventListener('click', () => {
                const target = btn.getAttribute('data-tour-filter');
                btns.forEach((b) => {
                    const active = b === btn;
                    b.classList.toggle('is-active', active);
                    b.setAttribute('aria-pressed', active ? 'true' : 'false');
                });
                blocks.forEach((block) => {
                    const cat = block.getAttribute('data-tour-category');
                    block.hidden = target !== 'all' && cat !== target;
                });
            });
        });
    }

    // 5. Gallery category filter
    const galleryRoot = document.querySelector('[data-gallery-root]');
    if (galleryRoot) {
        const btns = Array.from(galleryRoot.querySelectorAll('[data-gallery-filter]'));
        const items = Array.from(galleryRoot.querySelectorAll('[data-gallery-item]'));

        btns.forEach((btn) => {
            btn.addEventListener('click', () => {
                const target = btn.getAttribute('data-gallery-filter');
                btns.forEach((b) => {
                    const active = b === btn;
                    b.classList.toggle('is-active', active);
                    b.setAttribute('aria-pressed', active ? 'true' : 'false');
                });
                items.forEach((item) => {
                    const cat = item.getAttribute('data-gallery-item');
                    item.hidden = target !== 'all' && cat !== target;
                });
            });
        });
    }

    // 6. Accessible Lightbox (Gallery & Tour Detail pages)
    const lightbox = document.querySelector('[data-lightbox]');
    const lightboxGroups = document.querySelectorAll('[data-lightbox-group]');
    if (lightbox && lightboxGroups.length > 0) {
        const imgEl = lightbox.querySelector('[data-lightbox-img]');
        const capEl = lightbox.querySelector('[data-lightbox-caption]');
        const closeBtn = lightbox.querySelector('[data-lightbox-close]');
        const prevBtn = lightbox.querySelector('[data-lightbox-prev]');
        const nextBtn = lightbox.querySelector('[data-lightbox-next]');

        let visibleItems = [];
        let currentIdx = 0;
        let lastTrigger = null;

        const showItem = (idx) => {
            if (!visibleItems.length) return;
            currentIdx = (idx + visibleItems.length) % visibleItems.length;
            const el = visibleItems[currentIdx];
            if (imgEl) {
                imgEl.src = el.getAttribute('data-lightbox-src') || '';
                imgEl.alt = el.getAttribute('data-lightbox-alt') || '';
            }
            if (capEl) capEl.textContent = el.getAttribute('data-lightbox-alt') || '';
        };

        const close = () => {
            lightbox.hidden = true;
            document.body.style.overflow = '';
            if (lastTrigger) lastTrigger.focus();
        };

        lightboxGroups.forEach((group) => {
            group.addEventListener('click', (e) => {
                const trigger = e.target.closest('[data-lightbox-src]');
                if (!trigger) return;
                visibleItems = Array.from(group.querySelectorAll('[data-lightbox-src]')).filter((el) => !el.hidden);
                const idx = visibleItems.indexOf(trigger);
                if (idx === -1) return;
                lastTrigger = trigger;
                showItem(idx);
                lightbox.hidden = false;
                document.body.style.overflow = 'hidden';
                if (closeBtn) closeBtn.focus();
            });
        });

        if (closeBtn) closeBtn.addEventListener('click', close);
        if (prevBtn) prevBtn.addEventListener('click', () => showItem(currentIdx - 1));
        if (nextBtn) nextBtn.addEventListener('click', () => showItem(currentIdx + 1));

        lightbox.addEventListener('click', (e) => {
            if (e.target === lightbox) close();
        });

        document.addEventListener('keydown', (e) => {
            if (lightbox.hidden) return;
            if (e.key === 'Escape') close();
            if (e.key === 'ArrowLeft') showItem(currentIdx - 1);
            if (e.key === 'ArrowRight') showItem(currentIdx + 1);
        });
    }

    // 7. Interactive Sri Lanka Destinations Map
    const mapRoot = document.querySelector('[data-sl-map-root]');
    if (mapRoot) {
        const jsonEl = mapRoot.querySelector('[data-sl-map-json]');
        const pins = Array.from(mapRoot.querySelectorAll('[data-map-pin]'));
        const pills = Array.from(mapRoot.querySelectorAll('[data-map-pill]'));
        const imgEl = mapRoot.querySelector('[data-map-img]');
        const titleEl = mapRoot.querySelector('[data-map-title]');
        const badgeEl = mapRoot.querySelector('[data-map-home-badge]');
        const introEl = mapRoot.querySelector('[data-map-intro]');
        const toursEl = mapRoot.querySelector('[data-map-tours]');
        const waEl = mapRoot.querySelector('[data-map-wa]');
        const jumpEl = mapRoot.querySelector('[data-map-jump]');

        let data = {};
        try {
            data = jsonEl ? JSON.parse(jsonEl.textContent || '{}') : {};
        } catch (_) {
            data = {};
        }

        const selectDestination = (slug) => {
            const item = data[slug];
            if (!item) return;

            pins.forEach((pin) => {
                const active = pin.getAttribute('data-map-pin') === slug;
                pin.classList.toggle('is-active', active);
                pin.setAttribute('aria-pressed', active ? 'true' : 'false');
            });

            pills.forEach((pill) => {
                const active = pill.getAttribute('data-map-pill') === slug;
                pill.classList.toggle('is-active', active);
                pill.setAttribute('aria-pressed', active ? 'true' : 'false');
            });

            if (imgEl) {
                imgEl.src = item.image;
                imgEl.alt = item.name;
            }
            if (titleEl) titleEl.textContent = item.name;
            if (badgeEl) badgeEl.hidden = !item.isHome;
            if (introEl) introEl.textContent = item.intro;
            if (waEl) waEl.href = item.waUrl;
            if (jumpEl) jumpEl.href = '#' + item.slug;

            if (toursEl) {
                toursEl.innerHTML = '';
                (item.tours || []).forEach((t) => {
                    const a = document.createElement('a');
                    a.className = 'tag-link';
                    a.href = t.url;
                    a.textContent = t.title;
                    toursEl.appendChild(a);
                });
            }
        };

        pins.forEach((pin) => {
            const slug = pin.getAttribute('data-map-pin');
            pin.addEventListener('click', () => selectDestination(slug));
            pin.addEventListener('keydown', (e) => {
                if (e.key === 'Enter' || e.key === ' ') {
                    e.preventDefault();
                    selectDestination(slug);
                }
            });
        });

        pills.forEach((pill) => {
            const slug = pill.getAttribute('data-map-pill');
            pill.addEventListener('click', () => selectDestination(slug));
        });
    }
})();

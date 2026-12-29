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
                if (!reducedMotion && titleEl && subtitleEl) {
                    titleEl.classList.add('is-swapping');
                    subtitleEl.classList.add('is-swapping');
                    window.setTimeout(() => {
                        titleEl.textContent = slideCopy[index].title;
                        subtitleEl.textContent = slideCopy[index].subtitle;
                        titleEl.classList.remove('is-swapping');
                        subtitleEl.classList.remove('is-swapping');
                    }, 180);
                } else {
                    if (titleEl) titleEl.textContent = slideCopy[index].title;
                    if (subtitleEl) subtitleEl.textContent = slideCopy[index].subtitle;
                }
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

    // 7. Interactive Real Sri Lanka Destinations Map (Leaflet + CartoDB Voyager)
    const mapRoot = document.querySelector('[data-sl-map-root]');
    if (mapRoot) {
        const jsonEl = mapRoot.querySelector('[data-sl-map-json]');
        const pills = Array.from(mapRoot.querySelectorAll('[data-map-pill]'));
        const imgEl = mapRoot.querySelector('[data-map-img]');
        const titleEl = mapRoot.querySelector('[data-map-title]');
        const badgeEl = mapRoot.querySelector('[data-map-home-badge]');
        const introEl = mapRoot.querySelector('[data-map-intro]');
        const toursEl = mapRoot.querySelector('[data-map-tours]');
        const waEl = mapRoot.querySelector('[data-map-wa]');
        const jumpEl = mapRoot.querySelector('[data-map-jump]');
        const mapEl = document.getElementById('sl-leaflet-map');

        let data = {};
        try {
            data = jsonEl ? JSON.parse(jsonEl.textContent || '{}') : {};
        } catch (_) {
            data = {};
        }

        const markers = {};
        let leafletMap = null;

        const updateSpotlight = (slug, panMap = false) => {
            const item = data[slug];
            if (!item) return;

            pills.forEach((pill) => {
                const active = pill.getAttribute('data-map-pill') === slug;
                pill.classList.toggle('is-active', active);
                pill.setAttribute('aria-pressed', active ? 'true' : 'false');
            });

            Object.keys(markers).forEach((key) => {
                const el = markers[key].getElement();
                if (!el) return;
                const dot = el.querySelector('.sl-leaflet-pin');
                if (dot) dot.classList.toggle('is-active', key === slug);
            });

            if (panMap && leafletMap) {
                leafletMap.panTo([item.lat, item.lng], { animate: true, duration: 0.5 });
            }

            if (imgEl) {
                imgEl.classList.add('is-swapping');
                window.setTimeout(() => {
                    imgEl.src = item.image;
                    imgEl.alt = item.name;
                    imgEl.classList.remove('is-swapping');
                }, 130);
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

        pills.forEach((pill) => {
            const slug = pill.getAttribute('data-map-pill');
            pill.addEventListener('click', () => updateSpotlight(slug, true));
        });

        const initLeaflet = () => {
            if (!mapEl || typeof window.L === 'undefined') return;
            const L = window.L;

            leafletMap = L.map(mapEl, {
                center: [7.05, 80.72],
                zoom: 8,
                minZoom: 7,
                maxZoom: 12,
                scrollWheelZoom: false,
            });

            L.tileLayer('https://server.arcgisonline.com/ArcGIS/rest/services/World_Topo_Map/MapServer/tile/{z}/{y}/{x}', {
                attribution: 'Tiles &copy; Esri',
                maxZoom: 18,
            }).addTo(leafletMap);

            // Subtle dashed route lines radiating from Bentota
            const routes = [
                ['bentota', 'hikkaduwa', 'galle'],
                ['bentota', 'sinharaja', 'udawalawe', 'yala'],
                ['bentota', 'kandy', 'dambulla', 'sigiriya'],
                ['kandy', 'nuwara-eliya', 'ella'],
            ];
            routes.forEach((seq) => {
                const pts = seq.filter((s) => data[s]).map((s) => [data[s].lat, data[s].lng]);
                if (pts.length > 1) {
                    L.polyline(pts, {
                        color: '#123B50',
                        weight: 2,
                        opacity: 0.35,
                        dashArray: '5, 6',
                    }).addTo(leafletMap);
                }
            });

            const bounds = [];
            Object.keys(data).forEach((slug) => {
                const item = data[slug];
                bounds.push([item.lat, item.lng]);
                const size = item.isHome ? 22 : 18;
                const icon = L.divIcon({
                    className: 'sl-leaflet-pin-wrap',
                    html: `<div class="sl-leaflet-pin${item.isHome ? ' sl-leaflet-pin--home is-active' : ''}"></div>`,
                    iconSize: [size, size],
                    iconAnchor: [size / 2, size / 2],
                });

                const marker = L.marker([item.lat, item.lng], { icon, title: item.name }).addTo(leafletMap);
                marker.bindTooltip(item.isHome ? `${item.name} · ${item.homeLabel}` : item.name, {
                    direction: 'top',
                    offset: [0, -10],
                    className: 'sl-leaflet-tooltip',
                });
                marker.on('click', () => updateSpotlight(slug, false));
                markers[slug] = marker;
            });

            if (bounds.length) {
                leafletMap.fitBounds(bounds, { padding: [36, 36] });
            }
            window.setTimeout(() => leafletMap.invalidateSize(), 250);
        };

        if (typeof window.L !== 'undefined') {
            initLeaflet();
        } else {
            window.addEventListener('load', initLeaflet);
        }
    }

    // 8. Subtle Editorial Scroll Reveals (transform + opacity only, reduced-motion safe)
    const prefersReduced = window.matchMedia('(prefers-reduced-motion: reduce)').matches;
    if (!prefersReduced && 'IntersectionObserver' in window) {
        document.documentElement.classList.add('has-motion');
        const revealSelectors = [
            '.section-header',
            '.split > *',
            '.river-highlight-grid > *',
            '.tour-card',
            '.why-card',
            '.dest-tile',
            '.dest-detail-card',
            '.lang-card',
            '.gallery-item',
            '.cta-band',
            '.contact-card',
            '.contact-form',
            '.sl-map-layout > *',
            '.tour-block',
            '.tour-sidebar',
        ];
        const targets = Array.from(document.querySelectorAll(revealSelectors.join(',')));

        // Assign subtle stagger within sibling grids
        const groupCounters = new WeakMap();
        targets.forEach((el) => {
            el.setAttribute('data-reveal', '');
            const parent = el.parentElement;
            if (parent) {
                const count = groupCounters.get(parent) || 0;
                const delay = Math.min(count, 5) * 55;
                if (delay > 0) el.style.setProperty('--reveal-delay', `${delay}ms`);
                groupCounters.set(parent, count + 1);
            }
        });

        const io = new IntersectionObserver(
            (entries) => {
                entries.forEach((entry) => {
                    if (entry.isIntersecting) {
                        entry.target.classList.add('is-revealed');
                        io.unobserve(entry.target);
                    }
                });
            },
            { threshold: 0.08, rootMargin: '0px 0px -36px 0px' }
        );

        targets.forEach((el) => io.observe(el));
    }

    // 9. Google Reviews Carousel
    const reviewsRoot = document.querySelector('[data-reviews-carousel]');
    if (reviewsRoot) {
        const track = reviewsRoot.querySelector('[data-reviews-track]');
        const prevBtn = reviewsRoot.querySelector('[data-reviews-prev]');
        const nextBtn = reviewsRoot.querySelector('[data-reviews-next]');
        const dots = Array.from(reviewsRoot.querySelectorAll('[data-reviews-dot]'));
        const cards = track ? Array.from(track.querySelectorAll('.review-card')) : [];

        if (track && cards.length) {
            const scrollToCard = (idx) => {
                const target = cards[(idx + cards.length) % cards.length];
                if (!target) return;
                track.scrollTo({ left: target.offsetLeft - track.offsetLeft, behavior: 'smooth' });
            };

            const syncDots = () => {
                let bestIdx = 0;
                let bestDist = Infinity;
                cards.forEach((card, i) => {
                    const dist = Math.abs((card.offsetLeft - track.offsetLeft) - track.scrollLeft);
                    if (dist < bestDist) {
                        bestDist = dist;
                        bestIdx = i;
                    }
                });
                dots.forEach((d, i) => d.classList.toggle('is-active', i === bestIdx));
                return bestIdx;
            };

            if (prevBtn) prevBtn.addEventListener('click', () => scrollToCard(syncDots() - 1));
            if (nextBtn) nextBtn.addEventListener('click', () => scrollToCard(syncDots() + 1));
            dots.forEach((d, i) => d.addEventListener('click', () => scrollToCard(i)));
            track.addEventListener('scroll', syncDots, { passive: true });
        }
    }
})();

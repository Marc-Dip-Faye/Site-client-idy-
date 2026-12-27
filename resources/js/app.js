document.documentElement.classList.add('js-ready');

const $ = (selector, context = document) => context.querySelector(selector);
const $$ = (selector, context = document) => Array.from(context.querySelectorAll(selector));

const reducedMotion = window.matchMedia('(prefers-reduced-motion: reduce)').matches;
const scrollBehavior = reducedMotion ? 'auto' : 'smooth';

const FAVORIS_KEY = 'teranga.favoris.v2';
const I18N = window.__I18N || {};

const INFO_CONTENT = I18N.info || {
    cgv: {
        title: 'Conditions de réservation',
        body: '<p><b>Votre demande.</b> Après l’envoi, Idrisse (Baobab Free Life Travel) vérifie la disponibilité et vous recontacte sous 24 h ouvrées pour confirmer le rendez-vous et le tarif.</p><p><b>Prestations et modalités.</b> Les éléments compris sont listés sur chaque fiche. Idrisse vous communique les modalités et éventuels frais avant toute confirmation.</p><p><b>Changement de programme.</b> En cas de météo défavorable ou d’imprévu, Idrisse vous contacte pour convenir ensemble d’un report ou d’une autre solution.</p>',
    },
    privacy: {
        title: 'Politique de confidentialité',
        body: '<p><b>Les informations demandées.</b> Les coordonnées et détails de sortie sont utilisés uniquement pour répondre à votre demande et préparer votre excursion.</p><p><b>Pas de revente.</b> Vos informations ne sont pas utilisées à des fins publicitaires ni transmises à des tiers.</p><p><b>Une question sur vos données ?</b> Contactez Idrisse (Baobab Free Life Travel) depuis la page Contact pour demander leur consultation ou leur suppression.</p>',
    },
};

function escapeHtml(value) {
    return String(value ?? '').replace(/[&<>"']/g, (char) => ({
        '&': '&amp;',
        '<': '&lt;',
        '>': '&gt;',
        '"': '&quot;',
        "'": '&#39;',
    })[char]);
}

function loadJson(key, fallback) {
    try {
        const raw = window.localStorage.getItem(key);

        return raw ? JSON.parse(raw) : fallback;
    } catch {
        return fallback;
    }
}

function saveJson(key, value) {
    try {
        window.localStorage.setItem(key, JSON.stringify(value));
    } catch {
        // Ignore storage errors (private mode / quota).
    }
}

function formatDateFr(value) {
    if (!value) {
        return '—';
    }

    try {
        const parsed = new Date(`${value}T12:00:00`);
        if (Number.isNaN(parsed.getTime())) {
            return value;
        }

        return parsed.toLocaleDateString('fr-FR', {
            day: '2-digit',
            month: 'long',
            year: 'numeric',
        });
    } catch {
        return value;
    }
}

/* ---------- Progressive Image Loading & Fallback ---------- */
function hydrateImages(root = document) {
    $$('img[data-img]', root).forEach((img) => {
        if (img.dataset.hydrated === '1') {
            return;
        }
        img.dataset.hydrated = '1';

        const frame = img.closest('.img-frame');
        const markLoaded = () => {
            img.classList.add('is-loaded');
            frame?.classList.remove('img-error');
            frame?.classList.add('img-ready');
        };
        const markError = () => {
            frame?.classList.add('img-error', 'img-ready');
        };

        if (img.complete) {
            if (img.naturalWidth > 0) {
                markLoaded();
            } else if (img.getAttribute('src')) {
                markError();
            }

            return;
        }

        img.addEventListener('load', markLoaded, { once: true });
        img.addEventListener('error', markError, { once: true });
    });
}

/* ---------- Toasts ---------- */
const toastHost = $('#toastHost');

function showToast(message, type = 'success') {
    if (!toastHost) {
        return;
    }

    const icons = {
        success: 'i-check',
        warn: 'i-undo',
        info: 'i-info',
        danger: 'i-x',
    };

    const el = document.createElement('div');
    el.className = `toast ${type}`;
    el.innerHTML = `<span class="tile"><svg class="ic"><use href="#${icons[type] ?? 'i-info'}"/></svg></span><p>${escapeHtml(message)}</p><button class="tx" type="button" aria-label="Fermer"><svg class="ic"><use href="#i-x"/></svg></button>`;
    toastHost.appendChild(el);

    while (toastHost.children.length > 3) {
        toastHost.removeChild(toastHost.firstChild);
    }

    let closed = false;
    const dismiss = () => {
        if (closed) {
            return;
        }
        closed = true;
        el.classList.add('out');
        window.setTimeout(() => el.remove(), 240);
    };

    el.querySelector('.tx')?.addEventListener('click', dismiss);
    window.setTimeout(dismiss, 3800);
}

/* ---------- Modals / Bottom Sheets ---------- */
const layerStack = [];
let lastOpener = null;

function openLayer(el) {
    if (!el) {
        return;
    }

    if (!layerStack.includes(el)) {
        layerStack.push(el);
    }
    if (!lastOpener) {
        lastOpener = document.activeElement;
    }

    el.classList.add('open');
    el.setAttribute('aria-hidden', 'false');
    document.documentElement.classList.add('locked');

    const sheet = el.querySelector('.sheet');
    if (sheet) {
        sheet.scrollTop = 0;
        window.setTimeout(() => sheet.focus({ preventScroll: true }), 80);
    }
}

function closeLayer(el) {
    if (!el) {
        return;
    }

    el.classList.remove('open');
    el.setAttribute('aria-hidden', 'true');

    const idx = layerStack.indexOf(el);
    if (idx > -1) {
        layerStack.splice(idx, 1);
    }

    if (layerStack.length === 0) {
        document.documentElement.classList.remove('locked');
        if (lastOpener && typeof lastOpener.focus === 'function') {
            try {
                lastOpener.focus({ preventScroll: true });
            } catch {
                // Ignore if opener detached.
            }
        }
        lastOpener = null;
    }
}

$$('.layer').forEach((layer) => {
    layer.addEventListener('click', (event) => {
        if (event.target.hasAttribute('data-close')) {
            closeLayer(layer);
        }
    });
});

/* ---------- Legal Info Modal ---------- */
const infoOverlay = $('#infoOverlay');
const infoTitle = $('#infoTitle');
const infoBody = $('#infoBody');

$$('[data-info]').forEach((button) => {
    button.addEventListener('click', () => {
        const content = INFO_CONTENT[button.getAttribute('data-info')];
        if (!content || !infoOverlay || !infoTitle || !infoBody) {
            return;
        }

        infoTitle.textContent = content.title;
        infoBody.innerHTML = content.body;
        openLayer(infoOverlay);
    });
});

$('#infoClose')?.addEventListener('click', () => closeLayer(infoOverlay));

/* ---------- Reveal Animations ---------- */
const mobileMotion = window.matchMedia('(hover:none), (max-width:767px), (prefers-reduced-motion:reduce)').matches;
const revealObserver = (!mobileMotion && 'IntersectionObserver' in window)
    ? new IntersectionObserver((entries) => {
        entries.forEach((entry) => {
            if (entry.isIntersecting) {
                entry.target.classList.add('in');
                revealObserver.unobserve(entry.target);
            }
        });
    }, { threshold: 0.1, rootMargin: '0px 0px -4% 0px' })
    : null;

function watchReveals(root = document) {
    $$('.reveal:not(.in)', root).forEach((el) => {
        if (revealObserver) {
            revealObserver.observe(el);
        } else {
            el.classList.add('in');
        }
    });
}

/* ---------- Header Scroll Elevation & Smooth Scroll ---------- */
function headerOffset() {
    return window.innerWidth < 768 ? 60 : 72;
}

function scrollToId(id) {
    if (id === 'accueil') {
        window.scrollTo({ top: 0, behavior: scrollBehavior });

        return;
    }

    const target = document.getElementById(id);
    if (!target) {
        return;
    }

    const top = target.getBoundingClientRect().top + window.scrollY - headerOffset() - 10;
    window.scrollTo({ top: Math.max(top, 0), behavior: scrollBehavior });
}

let scrollTicking = false;
function updateHeaderScroll() {
    scrollTicking = false;
    const y = window.scrollY || window.pageYOffset;
    document.body.classList.toggle('scrolled', y > 8);
}

function onScroll() {
    if (!scrollTicking) {
        window.requestAnimationFrame(updateHeaderScroll);
        scrollTicking = true;
    }
}

window.addEventListener('scroll', onScroll, { passive: true });
window.addEventListener('resize', onScroll, { passive: true });

/* ---------- Favorites ---------- */
const storedFavoris = loadJson(FAVORIS_KEY, []);
const favoris = new Set(
    Array.isArray(storedFavoris)
        ? storedFavoris.filter((slug) => typeof slug === 'string' && /^[a-z0-9-]+$/.test(slug)).slice(0, 60)
        : [],
);

function paintFavoris() {
    $$('[data-fav]').forEach((button) => {
        const slug = button.getAttribute('data-fav');
        const active = slug ? favoris.has(slug) : false;
        button.classList.toggle('on', active);
        button.setAttribute('aria-pressed', active ? 'true' : 'false');
    });

    const counter = $('#favCount');
    if (counter) {
        counter.textContent = String(favoris.size);
    }
}

/* ---------- Catalog Filtering & Pagination (Home + /excursions) ---------- */
const filtresForm = $('#filtresForm');
const champRecherche = $('#searchInput');
const searchClearBtn = $('#searchClear');
const champDuree = $('#dureeSelect');
const champTri = $('#sortSelect');
const champCategorie = $('#filtreCategorie');
const champRegion = $('#filtreRegion');
const champFavoris = $('#filtreFavoris');

let searchTimer = null;
let pendingRequest = null;

function isFavoritesMode() {
    return champFavoris?.value === '1';
}

function hasNoActiveFilter() {
    return !champCategorie?.value
        && !isFavoritesMode()
        && !champRegion?.value
        && !champDuree?.value
        && !(champRecherche?.value.trim());
}

function syncSearchClear() {
    if (!searchClearBtn || !champRecherche) {
        return;
    }

    searchClearBtn.classList.toggle('hidden', champRecherche.value.trim() === '');
}

function syncFilterChips() {
    const categorie = champCategorie?.value || '';
    const region = champRegion?.value || '';
    const favorisActifs = isFavoritesMode();

    $$('#chipRow .chip').forEach((chip) => {
        if (chip.hasAttribute('data-favoris')) {
            chip.classList.toggle('active', favorisActifs);

            return;
        }

        const value = chip.getAttribute('data-categorie') || '';
        chip.classList.toggle('active', !favorisActifs && (value === '' ? hasNoActiveFilter() : value === categorie));
    });

    $$('#regionRow [data-region-pill]').forEach((pill) => {
        const value = pill.getAttribute('data-region-pill') || '';
        pill.classList.toggle('active', value === region);
    });

    syncSearchClear();
}

function buildCatalogUrl(page) {
    const params = new URLSearchParams();
    const q = champRecherche?.value.trim() || '';

    if (q) {
        params.set('q', q);
    }
    if (champCategorie?.value) {
        params.set('categorie', champCategorie.value);
    }
    if (champDuree?.value) {
        params.set('duree', champDuree.value);
    }
    if (champRegion?.value) {
        params.set('region', champRegion.value);
    }
    if (champTri?.value && champTri.value !== 'pertinence') {
        params.set('tri', champTri.value);
    }
    if (isFavoritesMode()) {
        params.set('favoris', Array.from(favoris).slice(0, 60).join(','));
    }
    if (page && page > 1) {
        params.set('page', String(page));
    }

    const basePath = filtresForm?.getAttribute('action')
        ? new URL(filtresForm.getAttribute('action'), window.location.origin).pathname
        : window.location.pathname;
    const qs = params.toString();

    return basePath + (qs ? `?${qs}` : '');
}

function syncInputsFromUrl() {
    if (!filtresForm) {
        return;
    }

    const params = new URLSearchParams(window.location.search);
    if (champRecherche) {
        champRecherche.value = params.get('q') || '';
    }
    if (champDuree) {
        champDuree.value = params.get('duree') || '';
    }
    if (champTri) {
        champTri.value = params.get('tri') || 'pertinence';
    }
    if (champCategorie) {
        champCategorie.value = params.get('categorie') || '';
    }
    if (champRegion) {
        champRegion.value = params.get('region') || '';
    }
    if (champFavoris) {
        champFavoris.value = params.has('favoris') ? '1' : '0';
    }

    syncSearchClear();
}

function loadCatalogResults(historyMode, page, explicitUrl = null) {
    const target = $('#resultats');
    const url = explicitUrl ?? buildCatalogUrl(page);

    if (!target) {
        window.location.href = url;

        return;
    }

    if (pendingRequest) {
        pendingRequest.abort();
    }

    pendingRequest = 'AbortController' in window ? new AbortController() : null;
    target.setAttribute('aria-busy', 'true');

    window.fetch(url, {
        headers: {
            'X-Partial': 'results',
            'X-Requested-With': 'XMLHttpRequest',
            Accept: 'text/html',
        },
        credentials: 'same-origin',
        signal: pendingRequest?.signal,
    })
        .then((response) => {
            if (!response.ok) {
                throw new Error(String(response.status));
            }

            return response.text();
        })
        .then((html) => {
            const buffer = document.createElement('div');
            buffer.innerHTML = html;
            const nextResults = buffer.querySelector('#resultats');

            if (!nextResults) {
                throw new Error('Missing results fragment');
            }

            target.replaceWith(nextResults);

            if (historyMode === 'push') {
                window.history.pushState({}, '', url);
            } else if (historyMode === 'replace') {
                window.history.replaceState({}, '', url);
            }

            syncFilterChips();
            paintFavoris();
            hydrateImages(nextResults);
            watchReveals(nextResults);

            const count = $('#resultCount');
            const liveRegion = $('#annonceResultats');
            if (count && liveRegion) {
                liveRegion.textContent = `Résultats mis à jour : ${count.textContent.replace(/\s+/g, ' ').trim()}`;
            }
        })
        .catch((error) => {
            if (error?.name === 'AbortError') {
                return;
            }

            window.location.href = url;
        });
}

function toggleFavorite(slug, triggerButton) {
    if (!slug) {
        return;
    }

    const added = !favoris.has(slug);
    if (added) {
        favoris.add(slug);
    } else {
        favoris.delete(slug);
    }

    saveJson(FAVORIS_KEY, Array.from(favoris).slice(0, 60));
    paintFavoris();

    if (added && triggerButton) {
        triggerButton.classList.remove('pop');
        void triggerButton.offsetWidth;
        triggerButton.classList.add('pop');
    }

    if (filtresForm && isFavoritesMode()) {
        loadCatalogResults('replace', 1);
    }

    showToast(added ? 'Ajouté à vos favoris' : 'Retiré de vos favoris', added ? 'success' : 'info');
}

function resetFilters() {
    if (!filtresForm) {
        return;
    }

    if (champRecherche) {
        champRecherche.value = '';
    }
    if (champDuree) {
        champDuree.value = '';
    }
    if (champTri) {
        champTri.value = 'pertinence';
    }
    if (champCategorie) {
        champCategorie.value = '';
    }
    if (champRegion) {
        champRegion.value = '';
    }
    if (champFavoris) {
        champFavoris.value = '0';
    }

    syncSearchClear();
    loadCatalogResults('replace', 1);
}

if (filtresForm) {
    champRecherche?.addEventListener('input', () => {
        syncSearchClear();
        window.clearTimeout(searchTimer);
        searchTimer = window.setTimeout(() => loadCatalogResults('replace', 1), 280);
    });

    champRecherche?.addEventListener('search', () => {
        syncSearchClear();
        window.clearTimeout(searchTimer);
        loadCatalogResults('replace', 1);
    });

    searchClearBtn?.addEventListener('click', () => {
        if (!champRecherche) {
            return;
        }
        champRecherche.value = '';
        syncSearchClear();
        champRecherche.focus();
        loadCatalogResults('replace', 1);
    });

    champDuree?.addEventListener('change', () => loadCatalogResults('replace', 1));
    champTri?.addEventListener('change', () => loadCatalogResults('replace', 1));

    filtresForm.addEventListener('submit', (event) => {
        event.preventDefault();
        window.clearTimeout(searchTimer);
        loadCatalogResults('replace', 1);
    });

    window.addEventListener('popstate', () => {
        syncInputsFromUrl();
        loadCatalogResults('none', null, window.location.pathname + window.location.search);
    });
}

/* ---------- Hero Destinations Selector (Mobile Stories + Desktop List) ---------- */
const destButtons = $$('[data-dest]');
const heroImage = $('#heroImage');
const heroFallbackUse = $('#heroFallbackUse');
const heroRegionEl = $('#heroRegion');
const heroAccroche = $('#heroAccroche');
const heroCountText = $('#heroCountText');
const heroLink = $('#heroLink');
let heroSwapToken = 0;

function pickHeroPhotoUrl(photo, photoMedium) {
    if (window.innerWidth < 768 && photoMedium) {
        return photoMedium;
    }

    return photo || photoMedium || '';
}

function setHeroVisual(photo, photoMedium, photoThumb, alt, scene) {
    if (!heroImage) {
        return;
    }

    const frame = heroImage.closest('.img-frame');
    const targetUrl = pickHeroPhotoUrl(photo, photoMedium);
    const token = ++heroSwapToken;

    if (heroFallbackUse && scene) {
        heroFallbackUse.setAttribute('href', `#${scene}`);
    }

    if (!targetUrl) {
        frame?.classList.add('img-error', 'img-ready');

        return;
    }

    const applyLoaded = (url) => {
        if (token !== heroSwapToken) {
            return;
        }
        heroImage.removeAttribute('srcset');
        heroImage.src = url;
        heroImage.alt = alt;
        heroImage.classList.add('is-loaded');
        frame?.classList.remove('img-error');
        frame?.classList.add('img-ready');
    };

    const applyError = () => {
        if (token !== heroSwapToken) {
            return;
        }
        if (photoThumb && photoThumb !== targetUrl) {
            applyLoaded(photoThumb);

            return;
        }
        frame?.classList.add('img-error', 'img-ready');
    };

    // Affiche immédiatement la miniature déjà chargée si disponible, puis remplace par la HD sans écran vide.
    if (photoThumb && heroImage.currentSrc !== targetUrl && heroImage.src !== targetUrl) {
        const thumbProbe = new Image();
        thumbProbe.src = photoThumb;
        if (thumbProbe.complete && thumbProbe.naturalWidth > 0) {
            heroImage.removeAttribute('srcset');
            heroImage.src = photoThumb;
            heroImage.alt = alt;
            heroImage.classList.add('is-loaded');
            frame?.classList.remove('img-error');
            frame?.classList.add('img-ready');
        }
    }

    const loader = new Image();
    loader.decoding = 'async';
    loader.onload = () => applyLoaded(targetUrl);
    loader.onerror = applyError;
    loader.src = targetUrl;

    if (loader.complete && loader.naturalWidth > 0) {
        applyLoaded(targetUrl);
    }
}

destButtons.forEach((button) => {
    button.addEventListener('click', () => {
        const name = button.getAttribute('data-dest-name') || '';
        const photo = button.getAttribute('data-dest-photo') || '';
        const photoMedium = button.getAttribute('data-dest-photo-medium') || photo;
        const photoThumb = button.getAttribute('data-dest-photo-thumb') || '';
        const scene = button.getAttribute('data-dest-scene') || 'scene-hero';
        const alt = button.getAttribute('data-dest-alt') || name;
        const accroche = button.getAttribute('data-dest-accroche') || '';
        const total = Number.parseInt(button.getAttribute('data-dest-total') || '0', 10);
        const url = button.getAttribute('data-dest-url');

        destButtons.forEach((other) => {
            const matches = other.getAttribute('data-dest-name') === name;
            other.classList.toggle('active', matches);
            other.setAttribute('aria-pressed', matches ? 'true' : 'false');
        });

        setHeroVisual(photo, photoMedium, photoThumb, alt, scene);

        if (heroRegionEl) {
            heroRegionEl.textContent = name;
        }
        if (heroAccroche) {
            heroAccroche.textContent = accroche;
        }
        if (heroCountText) {
            const sing = I18N.excursion_singular || 'excursion';
            const plur = I18N.excursion_plural || 'excursions';
            heroCountText.textContent = total > 0 ? `${total} ${total > 1 ? plur : sing}` : (I18N.sorties_sur_mesure || 'Sorties sur mesure');
        }
        if (heroLink) {
            heroLink.setAttribute('data-region', name);
            if (url) {
                heroLink.setAttribute('href', url);
            }
        }
    });
});

// Précharge discrètement les photos des régions en arrière-plan pour un changement instantané au clic.
if (destButtons.length > 1) {
    window.addEventListener('load', () => {
        const seen = new Set();
        destButtons.forEach((button) => {
            const url = pickHeroPhotoUrl(
                button.getAttribute('data-dest-photo') || '',
                button.getAttribute('data-dest-photo-medium') || '',
            );
            if (!url || seen.has(url)) {
                return;
            }
            seen.add(url);
            const pre = new Image();
            pre.decoding = 'async';
            pre.src = url;
        });
    }, { once: true });
}

/* ---------- Mobile Excursion Photo Carousel Dots & Counter ---------- */
const showCarousel = $('#showCarousel');
const showCounter = $('#showCounter');
const showDots = $$('#showDots i');

if (showCarousel && (showCounter || showDots.length)) {
    let carouselTicking = false;
    const totalSlides = $$('.show-slide', showCarousel).length;

    const syncCarousel = () => {
        carouselTicking = false;
        const width = showCarousel.clientWidth || 1;
        const index = Math.min(totalSlides - 1, Math.max(0, Math.round(showCarousel.scrollLeft / width)));

        if (showCounter) {
            showCounter.textContent = `${index + 1} / ${totalSlides}`;
        }
        showDots.forEach((dot, i) => dot.classList.toggle('active', i === index));
    };

    showCarousel.addEventListener('scroll', () => {
        if (!carouselTicking) {
            window.requestAnimationFrame(syncCarousel);
            carouselTicking = true;
        }
    }, { passive: true });
}

/* ---------- Fullscreen Swipeable Photo Lightbox ---------- */
const lightbox = $('#photoLightbox');
const lbImage = $('#lbImage');
const lbCaption = $('#lbCaption');
const lbCount = $('#lbCount');
const lbStage = $('#lbStage');
let lbPhotos = [];
let lbIndex = 0;

if (lightbox) {
    try {
        lbPhotos = JSON.parse($('#lightboxData')?.textContent || '[]');
    } catch {
        lbPhotos = [];
    }
}

function renderLightbox(index) {
    if (!lbPhotos.length || !lbImage) {
        return;
    }

    lbIndex = (index + lbPhotos.length) % lbPhotos.length;
    const item = lbPhotos[lbIndex];

    lbImage.src = item.url;
    lbImage.alt = item.alt || '';
    if (lbCaption) {
        lbCaption.textContent = item.legende || item.alt || '';
    }
    if (lbCount) {
        lbCount.textContent = `${lbIndex + 1} / ${lbPhotos.length}`;
    }
}

function openLightbox(index) {
    if (!lightbox || !lbPhotos.length) {
        return;
    }

    renderLightbox(index);
    lightbox.classList.add('open');
    lightbox.setAttribute('aria-hidden', 'false');
    document.documentElement.classList.add('locked');
}

function closeLightbox() {
    if (!lightbox || !lightbox.classList.contains('open')) {
        return;
    }

    lightbox.classList.remove('open');
    lightbox.setAttribute('aria-hidden', 'true');
    if (layerStack.length === 0) {
        document.documentElement.classList.remove('locked');
    }
}

if (lightbox) {
    $('#lbClose')?.addEventListener('click', closeLightbox);
    $('#lbPrev')?.addEventListener('click', () => renderLightbox(lbIndex - 1));
    $('#lbNext')?.addEventListener('click', () => renderLightbox(lbIndex + 1));

    lbStage?.addEventListener('click', (event) => {
        if (event.target === lbStage) {
            closeLightbox();
        }
    });

    let touchStartX = 0;
    lbStage?.addEventListener('touchstart', (event) => {
        touchStartX = event.changedTouches[0]?.clientX || 0;
    }, { passive: true });

    lbStage?.addEventListener('touchend', (event) => {
        const deltaX = (event.changedTouches[0]?.clientX || 0) - touchStartX;
        if (Math.abs(deltaX) > 45 && lbPhotos.length > 1) {
            renderLightbox(deltaX < 0 ? lbIndex + 1 : lbIndex - 1);
        }
    }, { passive: true });
}

document.addEventListener('keydown', (event) => {
    if (lightbox?.classList.contains('open')) {
        if (event.key === 'Escape') {
            closeLightbox();
        } else if (event.key === 'ArrowRight') {
            renderLightbox(lbIndex + 1);
        } else if (event.key === 'ArrowLeft') {
            renderLightbox(lbIndex - 1);
        }

        return;
    }

    if (event.key === 'Escape' && layerStack.length > 0) {
        closeLayer(layerStack[layerStack.length - 1]);
    }
});

/* ---------- Delegated Click Events ---------- */
document.addEventListener('click', (event) => {
    const lightboxTrigger = event.target.closest('[data-lightbox-open]');
    if (lightboxTrigger) {
        event.preventDefault();
        openLightbox(Number.parseInt(lightboxTrigger.getAttribute('data-lightbox-open') || '0', 10));

        return;
    }

    const shareButton = event.target.closest('[data-share]');
    if (shareButton) {
        event.preventDefault();
        const shareData = {
            title: shareButton.getAttribute('data-share-title') || document.title,
            text: shareButton.getAttribute('data-share-text') || '',
            url: window.location.href,
        };

        if (navigator.share) {
            navigator.share(shareData).catch(() => {});
        } else if (navigator.clipboard?.writeText) {
            navigator.clipboard.writeText(shareData.url)
                .then(() => showToast(I18N.share_copied || 'Lien copié dans le presse-papiers.', 'success'))
                .catch(() => showToast(shareData.url, 'info'));
        }

        return;
    }

    const copyButton = event.target.closest('[data-copy]');
    if (copyButton) {
        event.preventDefault();
        const text = copyButton.getAttribute('data-copy') || '';
        if (text && navigator.clipboard?.writeText) {
            const msg = (I18N.copy_ok || 'Référence copiée : :ref').replace(':ref', text);
            navigator.clipboard.writeText(text)
                .then(() => showToast(msg, 'success'))
                .catch(() => showToast(text, 'info'));
        }

        return;
    }

    const favButton = event.target.closest('[data-fav]');
    if (favButton) {
        event.preventDefault();
        event.stopPropagation();
        toggleFavorite(favButton.getAttribute('data-fav'), favButton);

        return;
    }

    const scrollTrigger = event.target.closest('[data-scroll]');
    if (scrollTrigger) {
        const id = scrollTrigger.getAttribute('data-scroll');
        if (id && (id === 'accueil' || document.getElementById(id))) {
            event.preventDefault();
            if (scrollTrigger.hasAttribute('data-reset')) {
                resetFilters();
            }
            scrollToId(id);

            return;
        }
    }

    if (!filtresForm) {
        return;
    }

    const regionPill = event.target.closest('[data-region-pill]');
    if (regionPill) {
        event.preventDefault();
        if (champRegion) {
            champRegion.value = regionPill.getAttribute('data-region-pill') || '';
        }
        if (champFavoris) {
            champFavoris.value = '0';
        }
        loadCatalogResults('replace', 1);

        return;
    }

    const pageLink = event.target.closest('[data-page]');
    if (pageLink) {
        event.preventDefault();
        loadCatalogResults('push', Number.parseInt(pageLink.getAttribute('data-page') || '1', 10));
        scrollToId('explorer');

        return;
    }

    const clearChip = event.target.closest('[data-effacer]');
    if (clearChip) {
        event.preventDefault();
        const name = clearChip.getAttribute('data-effacer');
        if (name === 'q' && champRecherche) {
            champRecherche.value = '';
        } else if (name === 'categorie' && champCategorie) {
            champCategorie.value = '';
        } else if (name === 'duree' && champDuree) {
            champDuree.value = '';
        } else if (name === 'region' && champRegion) {
            champRegion.value = '';
        } else if (name === 'favoris' && champFavoris) {
            champFavoris.value = '0';
        }
        loadCatalogResults('replace', 1);

        return;
    }

    const resetTrigger = event.target.closest('[data-reinitialiser]');
    if (resetTrigger) {
        event.preventDefault();
        resetFilters();

        return;
    }

    const favChip = event.target.closest('[data-favoris]');
    if (favChip) {
        event.preventDefault();
        if (champFavoris) {
            champFavoris.value = isFavoritesMode() ? '0' : '1';
        }
        if (champCategorie) {
            champCategorie.value = '';
        }
        loadCatalogResults('replace', 1);

        return;
    }

    const categoryChip = event.target.closest('[data-categorie]');
    if (categoryChip) {
        event.preventDefault();
        if (champCategorie) {
            champCategorie.value = categoryChip.getAttribute('data-categorie') || '';
        }
        if (champFavoris) {
            champFavoris.value = '0';
        }
        loadCatalogResults('replace', 1);

        return;
    }

    const regionTrigger = event.target.closest('[data-region]');
    if (regionTrigger) {
        event.preventDefault();
        if (champRegion) {
            champRegion.value = regionTrigger.getAttribute('data-region') || '';
        }
        if (champCategorie) {
            champCategorie.value = '';
        }
        if (champFavoris) {
            champFavoris.value = '0';
        }
        loadCatalogResults('replace', 1);
        scrollToId('explorer');
    }
});

/* ---------- Contact Forms (Home + /contact) ---------- */
function setupContactForm(form) {
    if (!form) {
        return;
    }

    const nameInput = form.querySelector('[data-contact-name]');
    const emailInput = form.querySelector('[data-contact-email]');
    const subjectInput = form.querySelector('[data-contact-subject]');
    const messageInput = form.querySelector('[data-contact-message]');
    const submitBtn = form.querySelector('[type="submit"]');

    const markInvalid = (input, invalid) => {
        input?.closest('.field')?.classList.toggle('invalid', Boolean(invalid));

        return Boolean(invalid);
    };

    [nameInput, emailInput, messageInput].forEach((input) => {
        input?.addEventListener('input', () => input.closest('.field')?.classList.remove('invalid'));
    });

    form.addEventListener('submit', (event) => {
        event.preventDefault();

        const nom = nameInput?.value.trim() || '';
        const email = emailInput?.value.trim() || '';
        const subject = subjectInput?.value || I18N.contact_subject_default || 'Message depuis Baobab Free Life Travel';
        const message = messageInput?.value.trim() || '';
        const emailRequired = emailInput?.hasAttribute('data-required') ?? false;

        let hasError = false;
        hasError = markInvalid(nameInput, nom.length < 2) || hasError;
        hasError = markInvalid(emailInput, (emailRequired || email !== '') && !/^\S+@\S+\.\S+$/.test(email)) || hasError;
        hasError = markInvalid(messageInput, message.length < 10) || hasError;

        if (hasError) {
            return;
        }

        const whatsapp = form.dataset.whatsapp || '';
        const agenceEmail = form.dataset.email || '';

        const helloTpl = I18N.contact_wa_hello || 'Bonjour Idrisse (Baobab Free Life Travel), je m’appelle :nom.';
        const lines = [
            helloTpl.replace(':nom', nom),
            email ? `${I18N.contact_email_label || 'Email'} : ${email}` : '',
            subjectInput ? `${I18N.contact_subject_label || 'Sujet'} : ${subject}` : '',
            '',
            message,
        ].filter((line, index, arr) => line !== '' || (index > 0 && arr[index - 1] !== ''));

        const body = lines.join('\n');

        if (whatsapp) {
            window.open(`https://wa.me/${whatsapp}?text=${encodeURIComponent(body)}`, '_blank', 'noopener');
            showToast(I18N.contact_wa_toast || 'Votre message est prêt à être envoyé à Idrisse sur WhatsApp.', 'success');
        } else if (agenceEmail) {
            window.location.href = `mailto:${agenceEmail}?subject=${encodeURIComponent(subject)}&body=${encodeURIComponent(body)}`;
            showToast(I18N.contact_mail_toast || 'Votre messagerie s’ouvre avec le message prêt à envoyer.', 'success');
        }

        if (submitBtn) {
            const originalHtml = submitBtn.innerHTML;
            submitBtn.disabled = true;
            submitBtn.innerHTML = `<svg class="ic"><use href="#i-check"/></svg>${escapeHtml(I18N.contact_ready || 'Message prêt')}`;
            window.setTimeout(() => {
                submitBtn.disabled = false;
                submitBtn.innerHTML = originalHtml;
            }, 2400);
        }

        form.reset();
    });
}

setupContactForm($('#contactForm'));
setupContactForm($('#contactWhatsAppForm'));

/* ---------- Reservation Form: Stepper, Quick Dates & Mobile/Desktop Recap ---------- */
const reservationForm = $('#reservationForm');

if (reservationForm) {
    const select = $('#excursion_id', reservationForm);
    const voyageurs = $('#voyageurs', reservationForm);
    const voyageursLabel = $('#voyageursLabel', reservationForm);
    const stepper = $('[data-stepper]', reservationForm);
    const dateInput = $('#date_excursion', reservationForm);
    const dateMercrediHint = $('#dateMercrediHint', reservationForm);
    const quickDateButtons = $$('[data-quick-date]', reservationForm);
    const lieuDepart = $('#lieu_depart', reservationForm);

    const nextWednesdays = (minIso, count = 3) => {
        const base = minIso ? new Date(`${minIso}T12:00:00`) : new Date();
        if (Number.isNaN(base.getTime())) {
            return [];
        }
        while (base.getDay() !== 3) {
            base.setDate(base.getDate() + 1);
        }
        const results = [];
        for (let i = 0; i < count; i += 1) {
            const d = new Date(base.getTime());
            d.setDate(base.getDate() + i * 7);
            const iso = `${d.getFullYear()}-${String(d.getMonth() + 1).padStart(2, '0')}-${String(d.getDate()).padStart(2, '0')}`;
            const label = d.toLocaleDateString('fr-FR', { weekday: 'short', day: 'numeric', month: 'short' });
            results.push({ iso, label: label.charAt(0).toUpperCase() + label.slice(1) });
        }

        return results;
    };

    const isWednesdayIso = (iso) => {
        if (!iso) {
            return false;
        }
        const parsed = new Date(`${iso}T12:00:00`);

        return !Number.isNaN(parsed.getTime()) && parsed.getDay() === 3;
    };

    const syncWednesdayConstraint = (autoFixDate = false) => {
        const option = select?.options[select.selectedIndex];
        const wednesdayOnly = option?.getAttribute('data-jour-unique') === '3';

        if (!dateInput) {
            return;
        }

        if (wednesdayOnly) {
            const weds = nextWednesdays(dateInput.min, quickDateButtons.length || 3);
            quickDateButtons.forEach((btn, idx) => {
                const wed = weds[idx];
                if (wed) {
                    btn.setAttribute('data-quick-date', wed.iso);
                    btn.textContent = wed.label;
                }
            });

            if (autoFixDate && !isWednesdayIso(dateInput.value) && weds[0]) {
                dateInput.value = weds[0].iso;
            }

            const validWed = isWednesdayIso(dateInput.value);
            dateInput.setCustomValidity(validWed ? '' : 'Le marché de Ngueniène n’a lieu que le mercredi.');
            dateInput.closest('.field')?.classList.toggle('invalid', !validWed);
            if (dateMercrediHint) {
                dateMercrediHint.classList.remove('hidden');
                dateMercrediHint.textContent = validWed
                    ? 'Le marché de Ngueniène n’a lieu que le mercredi.'
                    : 'Attention : cette date n’est pas un mercredi. Choisissez un mercredi.';
            }
        } else {
            quickDateButtons.forEach((btn) => {
                const defDate = btn.getAttribute('data-default-date');
                const defLabel = btn.getAttribute('data-default-label');
                if (defDate) {
                    btn.setAttribute('data-quick-date', defDate);
                }
                if (defLabel) {
                    btn.textContent = defLabel;
                }
            });
            dateInput.setCustomValidity('');
            dateInput.closest('.field')?.classList.remove('invalid');
            dateMercrediHint?.classList.add('hidden');
        }
    };

    const recapNom = $('#recapNom');
    const recapMeta = $('#recapMeta');
    const recapDate = $('#recapDate');
    const recapVoyageurs = $('#recapVoyageurs');
    const recapLieu = $('#recapLieu');
    const recapImage = $('#recapImage');
    const recapPlaceholder = $('#recapPlaceholder');

    const recapMobileNom = $('#recapMobileNom');
    const recapMobileMeta = $('#recapMobileMeta');
    const recapMobileImage = $('#recapMobileImage');
    const recapMobilePlaceholder = $('#recapMobilePlaceholder');

    const syncQuickDates = () => {
        const current = dateInput?.value || '';
        quickDateButtons.forEach((btn) => btn.classList.toggle('active', btn.getAttribute('data-quick-date') === current));
    };

    const syncStepper = () => {
        if (!stepper || !voyageurs) {
            return;
        }
        const min = Number.parseInt(stepper.getAttribute('data-min') || '1', 10);
        const max = Number.parseInt(stepper.getAttribute('data-max') || '10', 10);
        const val = Math.min(max, Math.max(min, Number.parseInt(voyageurs.value || '1', 10) || min));

        voyageurs.value = String(val);
        const vSing = I18N.voyageur_singular || 'voyageur';
        const vPlur = I18N.voyageur_plural || 'voyageurs';
        if (voyageursLabel) {
            voyageursLabel.textContent = `${val} ${val > 1 ? vPlur : vSing}`;
        }

        const minus = $('[data-step="-1"]', stepper);
        const plus = $('[data-step="1"]', stepper);
        if (minus) {
            minus.disabled = val <= min;
        }
        if (plus) {
            plus.disabled = val >= max;
        }
    };

    const updateRecap = () => {
        const option = select?.options[select.selectedIndex];
        const hasSelection = Boolean(option && option.value !== '');
        const guests = Number.parseInt(voyageurs?.value || '1', 10) || 1;
        const formattedDate = formatDateFr(dateInput?.value || '');
        const vSing = I18N.voyageur_singular || 'voyageur';
        const vPlur = I18N.voyageur_plural || 'voyageurs';
        const guestsText = `${guests} ${guests > 1 ? vPlur : vSing}`;

        if (recapDate) {
            recapDate.textContent = formattedDate;
        }
        if (recapVoyageurs) {
            recapVoyageurs.textContent = guestsText;
        }
        if (recapLieu) {
            const lieu = lieuDepart?.value.trim() || '';
            recapLieu.textContent = lieu || 'À préciser';
        }

        syncQuickDates();
        syncStepper();

        if (!hasSelection) {
            if (recapNom) {
                recapNom.textContent = 'Choisissez une sortie';
            }
            if (recapMeta) {
                recapMeta.textContent = 'Les détails de la sortie apparaîtront ici.';
            }
            if (recapMobileNom) {
                recapMobileNom.textContent = 'Choisissez une sortie';
            }
            if (recapMobileMeta) {
                recapMobileMeta.textContent = `${formattedDate} · ${guestsText}`;
            }
            recapImage?.classList.add('hidden');
            recapPlaceholder?.classList.remove('hidden');
            recapMobileImage?.classList.add('hidden');
            recapMobilePlaceholder?.classList.remove('hidden');

            return;
        }

        const nom = option.getAttribute('data-nom') || option.textContent?.trim() || '';
        const photo = option.getAttribute('data-photo') || '';
        const photoAlt = option.getAttribute('data-photo-alt') || nom;
        const duree = option.getAttribute('data-duree') || '';
        const groupe = option.getAttribute('data-groupe') || '';
        const metaText = [duree, groupe ? `Groupe ${groupe}` : ''].filter(Boolean).join(' · ');

        if (recapNom) {
            recapNom.textContent = nom;
        }
        if (recapMeta) {
            recapMeta.textContent = metaText;
        }
        if (recapMobileNom) {
            recapMobileNom.textContent = nom;
        }
        if (recapMobileMeta) {
            recapMobileMeta.textContent = [duree, formattedDate, guestsText].filter(Boolean).join(' · ');
        }

        const setPreview = (imgEl, placeholderEl) => {
            if (!imgEl) {
                return;
            }
            if (photo) {
                imgEl.src = photo;
                imgEl.alt = photoAlt;
                imgEl.classList.remove('hidden');
                imgEl.classList.add('is-loaded');
                imgEl.closest('.img-frame')?.classList.add('img-ready');
                placeholderEl?.classList.add('hidden');
            } else {
                imgEl.classList.add('hidden');
                if (placeholderEl) {
                    placeholderEl.classList.remove('hidden');
                    if (placeholderEl.id === 'recapPlaceholder') {
                        placeholderEl.textContent = 'Photo du lieu à venir';
                    }
                }
            }
        };

        setPreview(recapImage, recapPlaceholder);
        setPreview(recapMobileImage, recapMobilePlaceholder);
    };

    stepper?.addEventListener('click', (event) => {
        const btn = event.target.closest('[data-step]');
        if (!btn || !voyageurs) {
            return;
        }
        const delta = Number.parseInt(btn.getAttribute('data-step') || '0', 10);
        const current = Number.parseInt(voyageurs.value || '1', 10) || 1;
        voyageurs.value = String(current + delta);
        updateRecap();
    });

    quickDateButtons.forEach((btn) => {
        btn.addEventListener('click', () => {
            if (!dateInput) {
                return;
            }
            dateInput.value = btn.getAttribute('data-quick-date') || '';
            syncWednesdayConstraint(false);
            updateRecap();
        });
    });

    select?.addEventListener('change', () => {
        syncWednesdayConstraint(true);
        updateRecap();
    });
    dateInput?.addEventListener('change', () => {
        syncWednesdayConstraint(false);
        updateRecap();
    });
    lieuDepart?.addEventListener('input', updateRecap);
    syncWednesdayConstraint(false);
    updateRecap();
}

/* ---------- Public Star Rating Picker ---------- */
$$('[data-star-picker]').forEach((picker) => {
    const input = picker.querySelector('input[name="note"]');
    const buttons = $$('[data-star-value]', picker);

    const paint = (val) => {
        buttons.forEach((btn) => {
            const n = Number.parseInt(btn.getAttribute('data-star-value') || '0', 10);
            btn.classList.toggle('lit', n <= val);
        });
    };

    picker.addEventListener('click', (event) => {
        const btn = event.target.closest('[data-star-value]');
        if (!btn || !input) {
            return;
        }
        const val = Number.parseInt(btn.getAttribute('data-star-value') || '5', 10);
        input.value = String(val);
        paint(val);
    });
});

/* ---------- Live File Image Preview (Admin Upload) ---------- */
$$('input[type="file"][data-preview-target]').forEach((input) => {
    input.addEventListener('change', () => {
        const file = input.files?.[0];
        if (!file) {
            return;
        }

        const targetImg = $(input.getAttribute('data-preview-target') || '');
        const placeholder = $(input.getAttribute('data-preview-placeholder') || '');

        if (targetImg) {
            const reader = new FileReader();
            reader.onload = (e) => {
                targetImg.src = String(e.target?.result || '');
                targetImg.classList.remove('hidden');
                targetImg.classList.add('is-loaded');
                targetImg.closest('.img-frame')?.classList.add('img-ready');
                placeholder?.classList.add('hidden');
            };
            reader.readAsDataURL(file);
        }
    });
});

/* ---------- Live Admin Unread Requests Polling ---------- */
const adminPollUrl = document.body.getAttribute('data-admin-poll');
if (adminPollUrl) {
    let lastUnreadCount = Number.parseInt(document.body.getAttribute('data-initial-unread') || '0', 10);
    let lastNotifiedId = null;

    const pollAdminRequests = () => {
        if (document.hidden) {
            return;
        }

        window.fetch(adminPollUrl, {
            headers: { Accept: 'application/json', 'X-Requested-With': 'XMLHttpRequest' },
            credentials: 'same-origin',
        })
            .then((res) => (res.ok ? res.json() : null))
            .then((data) => {
                if (!data) {
                    return;
                }

                const unread = Number(data.non_lues || 0);
                const badgeCount = unread > 0 ? unread : Number(data.en_attente || 0);

                $$('[data-admin-badge]').forEach((badge) => {
                    badge.textContent = String(badgeCount);
                    badge.classList.toggle('hidden', badgeCount <= 0);
                });

                if (unread > lastUnreadCount && data.derniere && data.derniere.id !== lastNotifiedId) {
                    lastNotifiedId = data.derniere.id;
                    showToast(`Nouvelle demande : ${data.derniere.nom} — ${data.derniere.excursion} (${data.derniere.date})`, 'success');
                }

                lastUnreadCount = unread;
            })
            .catch(() => {});
    };

    window.setInterval(pollAdminRequests, 25000);
}

/* ---------- PWA : Service Worker, Installation (Android/Desktop + iOS) ---------- */
const isAdminPwa = document.body.hasAttribute('data-admin-poll') || document.body.getAttribute('data-pwa-scope') === 'admin';
const PWA_DISMISS_KEY = isAdminPwa ? 'teranga.pwa.admin.dismissed.v1' : 'teranga.pwa.dismissed.v1';
const pwaBanner = $('#pwaInstallBanner');
const pwaDismissBtn = $('#pwaDismiss');
const iosInstallOverlay = $('#iosInstallOverlay');
const pwaInstallButtons = $$('[data-pwa-install]');
const pwaFooterButtons = $$('[data-pwa-footer-btn]');

let deferredInstallPrompt = null;

const isStandalonePwa = () => window.matchMedia('(display-mode: standalone)').matches
    || window.navigator.standalone === true;

const isIosSafari = () => {
    const ua = window.navigator.userAgent || '';
    const isIos = /iPad|iPhone|iPod/.test(ua) || (navigator.platform === 'MacIntel' && navigator.maxTouchPoints > 1);
    const isSafari = /Safari/.test(ua) && !/CriOS|FxiOS|EdgiOS/.test(ua);

    return isIos && isSafari;
};

const wasPwaDismissedRecently = () => {
    try {
        const ts = Number.parseInt(window.localStorage.getItem(PWA_DISMISS_KEY) || '0', 10);

        return ts > 0 && (Date.now() - ts) < 7 * 24 * 60 * 60 * 1000;
    } catch {
        return false;
    }
};

function togglePwaFooterButtons(visible) {
    pwaFooterButtons.forEach((btn) => btn.classList.toggle('hidden', !visible));
}

function hidePwaBanner(remember = false) {
    pwaBanner?.classList.add('hidden');
    if (remember) {
        try {
            window.localStorage.setItem(PWA_DISMISS_KEY, String(Date.now()));
        } catch {
            // Ignore storage errors.
        }
    }
}

function showPwaInstallOptions() {
    if (isStandalonePwa()) {
        return;
    }
    togglePwaFooterButtons(true);
    if (!wasPwaDismissedRecently()) {
        pwaBanner?.classList.remove('hidden');
    }
}

if ('serviceWorker' in navigator) {
    window.addEventListener('load', () => {
        navigator.serviceWorker.register('/sw.js', { scope: '/' }).catch(() => {});
    }, { once: true });
}

window.addEventListener('beforeinstallprompt', (event) => {
    event.preventDefault();
    deferredInstallPrompt = event;
    showPwaInstallOptions();
});

window.addEventListener('appinstalled', () => {
    deferredInstallPrompt = null;
    hidePwaBanner(true);
    togglePwaFooterButtons(false);
    showToast(isAdminPwa ? 'Baobab Admin est installé sur votre appareil !' : (I18N.pwa_installed || 'Baobab Free Life Travel est installé sur votre appareil !'), 'success');
});

if (!isStandalonePwa() && isIosSafari()) {
    // Sur iPhone/iPad Safari, on propose le guide d'installation en 2 étapes.
    togglePwaFooterButtons(true);
    if (!wasPwaDismissedRecently()) {
        window.setTimeout(() => pwaBanner?.classList.remove('hidden'), 2600);
    }
}

pwaDismissBtn?.addEventListener('click', () => hidePwaBanner(true));
$('#iosInstallClose')?.addEventListener('click', () => closeLayer(iosInstallOverlay));

pwaInstallButtons.forEach((btn) => {
    btn.addEventListener('click', async () => {
        if (deferredInstallPrompt) {
            deferredInstallPrompt.prompt();
            const choice = await deferredInstallPrompt.userChoice.catch(() => null);
            deferredInstallPrompt = null;
            if (choice?.outcome === 'accepted') {
                hidePwaBanner(true);
            }

            return;
        }

        if (isIosSafari() && iosInstallOverlay) {
            hidePwaBanner(false);
            openLayer(iosInstallOverlay);
        }
    });
});

/* ---------- Instant Navigation Prefetch (Touchstart mobile / Hover desktop) ---------- */
const prefetchedUrls = new Set();

function prefetchInternalLink(anchor) {
    if (!anchor || navigator.connection?.saveData) {
        return;
    }

    const href = anchor.getAttribute('href');
    if (!href || href.startsWith('#') || anchor.target === '_blank' || anchor.hasAttribute('download') || anchor.hasAttribute('data-no-prefetch')) {
        return;
    }

    let url;
    try {
        url = new URL(href, window.location.origin);
    } catch {
        return;
    }

    if (
        url.origin !== window.location.origin
        || url.pathname.startsWith('/admin')
        || url.pathname.startsWith('/langue')
        || (url.pathname === window.location.pathname && url.search === window.location.search)
        || prefetchedUrls.has(url.href)
    ) {
        return;
    }

    prefetchedUrls.add(url.href);
    const link = document.createElement('link');
    link.rel = 'prefetch';
    link.as = 'document';
    link.href = url.href;
    document.head.appendChild(link);
}

if (!document.body.hasAttribute('data-admin-poll')) {
    const onNavIntent = (event) => {
        const anchor = event.target.closest('a[href]');
        if (anchor) {
            prefetchInternalLink(anchor);
        }
    };
    document.addEventListener('touchstart', onNavIntent, { passive: true });
    document.addEventListener('pointerenter', onNavIntent, { capture: true, passive: true });
}

/* ---------- Language Switcher Dropdown ---------- */
$$('[data-lang-switcher]').forEach((switcher) => {
    const toggle = $('[data-lang-toggle]', switcher);
    const menu = $('[data-lang-menu]', switcher);
    if (!toggle || !menu) {
        return;
    }

    const setOpen = (open) => {
        menu.classList.toggle('hidden', !open);
        toggle.setAttribute('aria-expanded', open ? 'true' : 'false');
    };

    toggle.addEventListener('click', (event) => {
        event.stopPropagation();
        setOpen(menu.classList.contains('hidden'));
    });

    document.addEventListener('click', (event) => {
        if (!switcher.contains(event.target)) {
            setOpen(false);
        }
    });

    document.addEventListener('keydown', (event) => {
        if (event.key === 'Escape') {
            setOpen(false);
        }
    });
});

/* ---------- Init ---------- */
hydrateImages(document);
syncFilterChips();
paintFavoris();
watchReveals(document);
updateHeaderScroll();

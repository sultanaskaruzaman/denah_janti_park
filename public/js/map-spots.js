const SVG_NS = 'http://www.w3.org/2000/svg';

const PIN_WIDTH = 32;
const PIN_HEIGHT = 40;
const PIN_HEAD_OFFSET_Y = 25;
const LABEL_GAP_X = 20;
const LABEL_HEIGHT = 16;
const LABEL_PADDING = 3;

const CATEGORY_LABELS = {
    pendopo: 'Pendopo',
    lesehan: 'Lesehan',
    gazebo: 'Area Gazebo',
    masjid: 'Masjid',
    toilet: 'Toilet',
    warung: 'Warung Kuliner',
    'kolam-dewasa': 'Kolam Dewasa',
    'kolam-anak': 'Kolam Anak',
    outbond: 'Area Outbond',
    camp: 'Area Camp',
    'sewa-ban': 'Sewa Ban',
    'terapi-ikan': 'Terapi Ikan',
    rescue: 'Pos Rescue',
    'smoking-area': 'Smoking Area',
    'gedung-serba-guna': 'Gedung Serba Guna',
    parkir: 'Area Parkir',
    'loket-tiket': 'Loket Tiket',
    'titik-kumpul': 'Titik Kumpul',
};

const CATEGORY_COLORS = {
    pendopo: '#4f46e5',
    lesehan: '#0f766e',
    gazebo: '#d97706',
    'kolam-dewasa': '#0284c7',
    'kolam-anak': '#0284c7',
    'terapi-ikan': '#0284c7',
    'sewa-ban': '#0284c7',
    warung: '#ea580c',
    masjid: '#059669',
    outbond: '#4d7c0f',
    camp: '#4d7c0f',
    rescue: '#e11d48',
    toilet: '#475569',
    parkir: '#475569',
    'loket-tiket': '#475569',
    'gedung-serba-guna': '#475569',
    'smoking-area': '#475569',
    'titik-kumpul': '#475569',
};

const CATEGORY_LABEL_TEXT_COLORS = {
    pendopo: '#3730a3',
    lesehan: '#115e59',
    gazebo: '#92400e',
    'kolam-dewasa': '#0369a1',
    'kolam-anak': '#0369a1',
    'terapi-ikan': '#0369a1',
    'sewa-ban': '#0369a1',
    warung: '#9a3412',
    masjid: '#065f46',
    outbond: '#3f6212',
    camp: '#3f6212',
    rescue: '#9f1239',
    toilet: '#334155',
    parkir: '#334155',
    'loket-tiket': '#334155',
    'gedung-serba-guna': '#334155',
    'smoking-area': '#334155',
    'titik-kumpul': '#334155',
};

const LANDMARK_CATEGORIES = new Set([
    'pendopo',
    'gazebo',
    'masjid',
    'kolam-dewasa',
    'kolam-anak',
    'loket-tiket',
    'parkir',
    'outbond',
    'camp',
    'gedung-serba-guna',
]);

const CATEGORY_GLYPHS = {
    pendopo: '<path d="M3 10l9-6 9 6M5 10v9h14v-9M9 19v-5h6v5"/>',
    lesehan: '<path d="M4 11l8-5 8 5M6 11v7M18 11v7M4 18h16"/>',
    gazebo: '<path d="M3 10l9-5 9 5M6 10v9M18 10v9M4 19h16"/>',
    masjid: '<path d="M12 3c2 2 4 4.5 4 7H8c0-2.5 2-5 4-7zM6 10v10h12V10M10 20v-4a2 2 0 114 0v4"/>',
    toilet: '<circle cx="8" cy="6" r="2"/><path d="M6 10h4v5H9v5H7v-5H6z"/><circle cx="16" cy="6" r="2"/><path d="M14 10h4l1 5h-2v5h-2v-5h-2z"/>',
    warung: '<path d="M4 9h16l-1.5 11h-13L4 9zM3 9l2-5h14l2 5M9 13v3M15 13v3"/>',
    'kolam-dewasa': '<path d="M2 16c1.5-1.5 3.5-1.5 5 0s3.5 1.5 5 0 3.5-1.5 5 0 3.5 1.5 5 0M2 20c1.5-1.5 3.5-1.5 5 0s3.5 1.5 5 0 3.5-1.5 5 0 3.5 1.5 5 0"/><circle cx="9" cy="8" r="2"/><path d="M6 13l4-2 4 1"/>',
    'kolam-anak': '<path d="M2 17c1.5-1.5 3.5-1.5 5 0s3.5 1.5 5 0 3.5-1.5 5 0 3.5 1.5 5 0"/><circle cx="12" cy="9" r="3.5"/>',
    outbond: '<path d="M4 19L12 5l8 14M8 13h8"/>',
    camp: '<path d="M3 19L12 5l9 14H3zM12 5v14"/>',
    'sewa-ban': '<circle cx="12" cy="12" r="8"/><circle cx="12" cy="12" r="3.5"/>',
    'terapi-ikan': '<path d="M4 12c3-4 8-5 13-1 1.5 1 2.5 1 3 1s-1.5 0-3 1c-5 4-10 3-13-1z"/><path d="M4 12l-2-3v6l2-3z"/>',
    rescue: '<circle cx="12" cy="12" r="8"/><path d="M12 8v8M8 12h8"/>',
    'smoking-area': '<path d="M3 16h13v3H3zM18 16h3v3h-3zM17 12c0-2 2-2 2-4s-2-2-2-4"/>',
    'gedung-serba-guna': '<path d="M4 20V7l8-4 8 4v13M9 20v-5h6v5M8 10h2M14 10h2"/>',
    parkir: '<rect x="4" y="4" width="16" height="16" rx="3"/><path d="M9 17V7h4a3 3 0 010 6H9"/>',
    'loket-tiket': '<path d="M4 7h16v4a2 2 0 000 4v4H4v-4a2 2 0 000-4V7zM10 7v12"/>',
    'titik-kumpul': '<circle cx="12" cy="12" r="3"/><path d="M12 3v3M12 18v3M3 12h3M18 12h3"/>',
};

function createSvgElement(tag, attrs = {}) {
    const el = document.createElementNS(SVG_NS, tag);

    for (const [key, value] of Object.entries(attrs)) {
        el.setAttribute(key, String(value));
    }

    return el;
}

function formatCategoryLabel(category) {
    return CATEGORY_LABELS[category] ?? category.replace(/-/g, ' ').replace(/\b\w/g, (c) => c.toUpperCase());
}

function getCategoryColor(category) {
    return CATEGORY_COLORS[category] ?? '#475569';
}

function getCategoryLabelColor(category) {
    return CATEGORY_LABEL_TEXT_COLORS[category] ?? '#1e293b';
}

function rectsIntersect(a, b) {
    return !(a.right <= b.left || a.left >= b.right || a.bottom <= b.top || a.top >= b.bottom);
}

class MapSpotLayer {
    constructor({
        viewport,
        viewportEl,
        zonesLayer,
        routeLayer,
        pinsOverlay,
        spots,
        origin,
        userPinAssetUrl = null,
        routeEndpoint = '/api/route',
        reservationsUrl = '/reservations',
        selectedDate = '',
        assetBaseUrl = '',
    }) {
        this.viewport = viewport;
        this.viewportEl = viewportEl;
        this.zonesLayer = zonesLayer;
        this.routeLayer = routeLayer;
        this.pinsOverlay = pinsOverlay;
        this.spots = spots;
        this.origin = { ...origin };
        this.userPinAssetUrl = userPinAssetUrl;
        this.routeEndpoint = routeEndpoint;
        this.reservationsUrl = reservationsUrl;
        this.selectedDate = selectedDate;
        this.assetBaseUrl = assetBaseUrl.replace(/\/$/, '');

        this.selectedSpotId = null;
        this.hoveredSpotId = null;
        this.highlightedSpotIds = null;
        this.visibleSpotIds = null;
        this.activeRoute = null;
        this.activeRouteController = null;
        this.sheetState = 'closed';
        this.activeHalfRatio = 0.46;
        this.chipsHiddenBySheet = false;
        this.sheetCloseTimer = null;
        this.sheetDragState = null;

        this.spotById = new Map();
        this.pinItems = [];
        this.polygonBySpotId = new Map();
        this.pinButtonBySpotId = new Map();
        this.userMarkerEl = null;

        this.#cacheUiElements();
        this.#bindUiEvents();
        this.#renderAll();

        this.viewport.onTransformChange(() => this.updatePinPositions());
    }

    resolveAssetUrl(relativePath) {
        if (!relativePath) {
            return '';
        }
        if (/^https?:\/\//i.test(relativePath) || relativePath.startsWith('/')) {
            return relativePath;
        }

        return `${this.assetBaseUrl}/${relativePath.replace(/^\/+/, '')}`;
    }

    updateUserOrigin(x, y, label = 'Posisi Kamu', { focus = true } = {}) {
        this.origin = { x: Number(x), y: Number(y), label };
        this.clearRoute();
        this.#renderUserMarker();
        this.updatePinPositions();

        if (focus) {
            const targetZoom = Math.max(this.viewport.getState().zoom, 1.45);
            const safeRect = this.getSafeViewportRect();
            this.viewport.focusOn(this.origin.x, this.origin.y, targetZoom, safeRect);
        }
    }

    setOrigin(x, y, label = 'Posisi Kamu') {
        this.updateUserOrigin(x, y, label, { focus: false });
    }

    updateSpots(nextSpots) {
        this.spots = nextSpots;
        this.#renderAll();

        if (this.selectedSpotId !== null && this.spotById.has(this.selectedSpotId)) {
            this.#populateDetailPanel(this.spotById.get(this.selectedSpotId));
        }
    }

    filterVisibleIds(idsOrNull) {
        this.visibleSpotIds = idsOrNull === null ? null : new Set(idsOrNull);

        for (const spot of this.spots) {
            const visible = this.visibleSpotIds === null || this.visibleSpotIds.has(spot.id);
            const pinBtn = this.pinButtonBySpotId.get(spot.id);
            const polygon = this.polygonBySpotId.get(spot.id);

            if (pinBtn) {
                pinBtn.classList.toggle('hidden', !visible);
            }
            if (polygon) {
                polygon.style.display = visible ? '' : 'none';
            }
        }

        this.updatePinPositions();
    }

    applySearchHighlight(matchedIds) {
        this.highlightedSpotIds = new Set(
            Array.isArray(matchedIds) ? matchedIds.map((id) => Number(id)) : [],
        );
        this.#updateActiveHighlights();
        this.updatePinPositions();
    }

    clearSearchHighlight() {
        this.highlightedSpotIds = null;
        this.#updateActiveHighlights();
        this.updatePinPositions();
    }

    // Computes the unobstructed viewport rectangle free of top HUD, detail panel, and corner controls.
    getSafeViewportRect({ panelOpen = null } = {}) {
        const viewportRect = this.viewportEl.getBoundingClientRect();
        const width = viewportRect.width || window.innerWidth;
        const height = viewportRect.height || window.innerHeight;
        const isMobile = this.#isMobileViewport();

        let topHudBottom = 0;
        for (const el of document.querySelectorAll('[data-map-hud="top"]')) {
            const rect = el.getBoundingClientRect();
            if (rect.width <= 0 || rect.height <= 0) {
                continue;
            }
            topHudBottom = Math.max(topHudBottom, rect.bottom - viewportRect.top);
        }

        const topPadding = isMobile ? 20 : 32;
        let top = topHudBottom > 0 ? topHudBottom + topPadding : topPadding;
        let left = isMobile ? 24 : 36;
        let right = width - (isMobile ? 24 : 36);
        let bottom = height - (isMobile ? 24 : 36);

        const isPanelOpen = panelOpen ?? (isMobile
            ? this.sheetState !== 'closed'
            : Boolean(this.detailPanel && !this.detailPanel.classList.contains('hidden')));

        if (isMobile) {
            if (isPanelOpen) {
                const halfHeight = Math.round(height * this.activeHalfRatio);
                bottom = height - halfHeight - 20;
            } else {
                for (const el of document.querySelectorAll('[data-map-hud="bottom-bar"]')) {
                    const rect = el.getBoundingClientRect();
                    if (rect.width <= 0 || rect.height <= 0) {
                        continue;
                    }
                    bottom = Math.min(bottom, (rect.top - viewportRect.top) - 20);
                }
            }
        } else {
            if (isPanelOpen && this.detailPanel && !this.detailPanel.classList.contains('hidden')) {
                const panelRect = this.detailPanel.getBoundingClientRect();
                if (panelRect.width > 0 && panelRect.height > 0) {
                    const panelLeft = panelRect.left - viewportRect.left;
                    const panelRight = panelRect.right - viewportRect.left;

                    if (panelLeft < width / 2) {
                        left = Math.max(left, panelRight + 36);
                    } else {
                        right = Math.min(right, panelLeft - 36);
                    }
                }
            }

            for (const el of document.querySelectorAll('[data-map-hud="right-column"]')) {
                const rect = el.getBoundingClientRect();
                if (rect.width <= 0 || rect.height <= 0) {
                    continue;
                }
                right = Math.min(right, (rect.left - viewportRect.left) - 24);
            }

            for (const el of document.querySelectorAll('[data-map-hud="bottom-bar"]')) {
                const rect = el.getBoundingClientRect();
                if (rect.width <= 0 || rect.height <= 0) {
                    continue;
                }
                bottom = Math.min(bottom, (rect.top - viewportRect.top) - 24);
            }
        }

        left = Math.max(12, Math.min(width - 12, left));
        right = Math.max(12, Math.min(width - 12, right));
        top = Math.max(12, Math.min(height - 12, top));
        bottom = Math.max(12, Math.min(height - 12, bottom));

        if (left > right) {
            const midX = (left + right) / 2;
            left = midX;
            right = midX;
        }

        if (top > bottom) {
            const midY = (top + bottom) / 2;
            top = midY;
            bottom = midY;
        }

        return { left, right, top, bottom };
    }

    selectSpot(spotId, { focus = false, targetZoom = 1.6 } = {}) {
        const spot = this.spotById.get(spotId);

        if (!spot) {
            return;
        }

        this.selectedSpotId = spotId;
        this.#updateActiveHighlights();
        this.#populateDetailPanel(spot);
        this.#openDetailPanel();
        this.updatePinPositions();

        // Wait one frame after opening so HUD and panel rects reflect the final layout.
        requestAnimationFrame(() => {
            const safeRect = this.getSafeViewportRect({ panelOpen: true });

            if (focus) {
                this.viewport.focusOn(spot.coordinate.x, spot.coordinate.y, targetZoom, safeRect);
            } else {
                this.viewport.ensureVisibleInSafeRect(spot.coordinate.x, spot.coordinate.y, safeRect);
            }
        });
    }

    closePanel() {
        this.selectedSpotId = null;
        this.#updateActiveHighlights();
        this.updatePinPositions();

        if (!this.detailPanel) {
            return;
        }

        clearTimeout(this.sheetCloseTimer);
        this.sheetState = 'closed';
        this.detailPanel.dataset.sheetState = 'closed';
        this.detailPanel.setAttribute('aria-hidden', 'true');
        this.#restoreMobileSafeSpace();

        if (this.#isMobileViewport() && !this.detailPanel.classList.contains('hidden')) {
            this.detailPanel.classList.add('sheet-snapping');
            this.detailPanel.style.transform = 'translateY(100%)';
            this.sheetCloseTimer = setTimeout(() => {
                if (this.sheetState === 'closed' && this.detailPanel) {
                    this.detailPanel.classList.add('hidden');
                    this.detailPanel.classList.remove('flex');
                }
            }, 260);
        } else {
            this.detailPanel.classList.add('hidden');
            this.detailPanel.classList.remove('flex');
            this.#resetSheetInlineStyles();
        }
    }

    clearRoute() {
        if (this.activeRouteController) {
            this.activeRouteController.abort();
            this.activeRouteController = null;
        }

        this.activeRoute = null;
        this.routeLayer.replaceChildren();
        this.routeBanner?.classList.add('hidden');
        this.routeBanner?.classList.remove('flex');
    }

    async requestRouteToSpot(spot) {
        if (!spot) {
            return;
        }

        if (this.activeRouteController) {
            this.activeRouteController.abort();
        }
        this.activeRouteController = new AbortController();

        this.#setRouteButtonLoading(true);
        this.#setDetailError(null);

        const params = new URLSearchParams({
            from_x: String(Math.round(this.origin.x)),
            from_y: String(Math.round(this.origin.y)),
            to_spot_id: String(spot.id),
        });

        try {
            const response = await fetch(`${this.routeEndpoint}?${params.toString()}`, {
                headers: { Accept: 'application/json' },
                signal: this.activeRouteController.signal,
            });

            if (!response.ok) {
                throw new Error('Gagal menghitung rute terpendek.');
            }

            const data = await response.json();
            this.activeRoute = data;
            this.#drawRoute(data);
            this.#showRouteBanner(data);

            if (window.innerWidth < 768) {
                this.closePanel();
            }
        } catch (error) {
            if (error.name !== 'AbortError') {
                this.#setDetailError('Rute tidak dapat dihitung saat ini. Coba lagi.');
            }
        } finally {
            this.#setRouteButtonLoading(false);
        }
    }

    // Positions teardrop pins at exact tail tips and places non-overlapping side labels by zoom & priority.
    updatePinPositions() {
        const vw = this.viewportEl?.clientWidth || window.innerWidth;
        const vh = this.viewportEl?.clientHeight || window.innerHeight;
        const { zoom } = this.viewport.getState();
        const searchActive = this.highlightedSpotIds !== null;

        const occupiedRects = [];
        const candidates = [];

        if (this.userMarkerEl) {
            const pos = this.viewport.worldToScreen(this.origin.x, this.origin.y);
            this.userMarkerEl.style.transform = `translate3d(${pos.x}px, ${pos.y}px, 0) translate(-50%, -35%)`;
            occupiedRects.push({
                left: pos.x - 24,
                right: pos.x + 24,
                top: pos.y - 16,
                bottom: pos.y + 32,
            });
        }

        for (const item of this.pinItems) {
            const pos = this.viewport.worldToScreen(item.x, item.y);
            item.screenX = pos.x;
            item.screenY = pos.y;
            item.el.style.transform = `translate3d(${pos.x}px, ${pos.y}px, 0) translate(-50%, -100%)`;

            const isHidden = item.el.classList.contains('hidden');
            if (isHidden) {
                this.#hideLabel(item);

                continue;
            }

            if (pos.x >= -PIN_WIDTH && pos.x <= vw + PIN_WIDTH && pos.y >= -PIN_HEIGHT && pos.y <= vh + PIN_HEIGHT) {
                occupiedRects.push({
                    left: pos.x - PIN_WIDTH / 2 - 1,
                    right: pos.x + PIN_WIDTH / 2 + 1,
                    top: pos.y - PIN_HEIGHT,
                    bottom: pos.y + 1,
                });
            }

            const spot = item.spot;
            const isSelected = spot.id === this.selectedSpotId;
            const isHovered = spot.id === this.hoveredSpotId;
            const isMatched = searchActive && this.highlightedSpotIds.has(spot.id);
            const isDimmed = searchActive && !isMatched && !isSelected;

            let priority = null;
            if (isSelected || isHovered) {
                priority = 1;
            } else if (isMatched) {
                priority = 2;
            } else if (!isDimmed && zoom >= 1.15 && LANDMARK_CATEGORIES.has(spot.category)) {
                priority = 3;
            } else if (!isDimmed && zoom >= 1.55) {
                priority = 4;
            }

            if (priority !== null) {
                candidates.push({ item, priority });
            } else {
                this.#hideLabel(item);
            }
        }

        candidates.sort((a, b) => a.priority - b.priority || a.item.spot.id - b.item.spot.id);

        for (const { item } of candidates) {
            const x = item.screenX;
            const cy = item.screenY - PIN_HEAD_OFFSET_Y;
            const w = item.labelWidth;
            const halfH = LABEL_HEIGHT / 2;

            const rightRect = {
                left: x + LABEL_GAP_X,
                right: x + LABEL_GAP_X + w,
                top: cy - halfH,
                bottom: cy + halfH,
            };

            if (this.#canPlaceLabel(rightRect, occupiedRects, vw, vh)) {
                this.#showLabel(item, x + LABEL_GAP_X, cy, 'right');
                occupiedRects.push(this.#padRect(rightRect, LABEL_PADDING));

                continue;
            }

            const leftRect = {
                left: x - LABEL_GAP_X - w,
                right: x - LABEL_GAP_X,
                top: cy - halfH,
                bottom: cy + halfH,
            };

            if (this.#canPlaceLabel(leftRect, occupiedRects, vw, vh)) {
                this.#showLabel(item, x - LABEL_GAP_X, cy, 'left');
                occupiedRects.push(this.#padRect(leftRect, LABEL_PADDING));

                continue;
            }

            this.#hideLabel(item);
        }
    }

    #canPlaceLabel(rect, occupiedRects, vw, vh) {
        if (rect.left < 8 || rect.right > vw - 8 || rect.top < 8 || rect.bottom > vh - 8) {
            return false;
        }

        for (const occupied of occupiedRects) {
            if (rectsIntersect(rect, occupied)) {
                return false;
            }
        }

        return true;
    }

    #padRect(rect, pad) {
        return {
            left: rect.left - pad,
            right: rect.right + pad,
            top: rect.top - pad,
            bottom: rect.bottom + pad,
        };
    }

    #showLabel(item, anchorX, centerY, side) {
        const el = item.labelEl;
        el.dataset.side = side;
        el.style.textAlign = side === 'left' ? 'right' : 'left';
        el.style.transform = side === 'left'
            ? `translate3d(${anchorX}px, ${centerY}px, 0) translate(-100%, -50%)`
            : `translate3d(${anchorX}px, ${centerY}px, 0) translate(0, -50%)`;
        el.style.opacity = '1';
    }

    #hideLabel(item) {
        item.labelEl.dataset.side = 'hidden';
        item.labelEl.style.opacity = '0';
    }

    #cacheUiElements() {
        this.detailPanel = document.getElementById('spot-detail-panel');
        this.sheetDragArea = document.getElementById('sheet-drag-area');
        this.sheetDragHint = document.getElementById('sheet-drag-hint');
        this.chipsBarEl = document.getElementById('search-chips-bar');
        this.detailTitle = document.getElementById('detail-spot-name');
        this.detailStatusDot = document.getElementById('detail-status-dot');
        this.detailMetaText = document.getElementById('detail-spot-meta-text');
        this.detailExtraNote = document.getElementById('detail-extra-note');
        this.detailGallery = document.getElementById('detail-photo-gallery');
        this.detailDescription = document.getElementById('detail-spot-description');
        this.detailCoord = document.getElementById('detail-spot-coord');
        this.detailError = document.getElementById('detail-route-error');
        this.btnRouteToSpot = document.getElementById('btn-route-to-spot');
        this.btnSimulateReservation = document.getElementById('btn-simulate-reservation');
        this.btnCloseDetail = document.getElementById('btn-close-detail');

        this.routeBanner = document.getElementById('route-banner');
        this.routeBannerTitle = document.getElementById('route-banner-title');
        this.routeBannerMeta = document.getElementById('route-banner-meta');
        this.btnCloseRoute = document.getElementById('btn-close-route');

        this.lightbox = document.getElementById('photo-lightbox');
        this.lightboxContent = document.getElementById('photo-lightbox-content');
        this.lightboxCaption = document.getElementById('photo-lightbox-caption');
        this.btnCloseLightbox = document.getElementById('btn-close-lightbox');
    }

    #bindUiEvents() {
        this.btnCloseDetail?.addEventListener('click', () => this.closePanel());
        this.btnCloseRoute?.addEventListener('click', () => this.clearRoute());
        this.btnCloseLightbox?.addEventListener('click', () => this.#closeLightbox());

        this.lightbox?.addEventListener('click', (event) => {
            if (event.target === this.lightbox) {
                this.#closeLightbox();
            }
        });

        this.btnRouteToSpot?.addEventListener('click', () => {
            if (this.selectedSpotId !== null) {
                this.requestRouteToSpot(this.spotById.get(this.selectedSpotId));
            }
        });

        this.#bindMobileBottomSheet();

        window.addEventListener('resize', () => {
            if (!this.#isMobileViewport()) {
                this.#restoreMobileSafeSpace();
                this.#resetSheetInlineStyles();
            } else if (this.sheetState === 'half' || this.sheetState === 'full') {
                this.#restoreMobileSafeSpace();
                this.#prepareMobileSafeSpace();
                this.#setMobileSheetState(this.sheetState, false);
            }
            this.updatePinPositions();
        });

        document.addEventListener('keydown', (event) => {
            if (event.key !== 'Escape') {
                return;
            }
            if (this.lightbox && !this.lightbox.classList.contains('hidden')) {
                this.#closeLightbox();
            } else if (this.selectedSpotId !== null) {
                this.closePanel();
            }
        });
    }

    #isCoordinateModeActive() {
        return this.viewportEl?.dataset.coordMode === 'on';
    }

    #renderAll() {
        this.zonesLayer.replaceChildren();
        this.pinsOverlay.replaceChildren();
        this.spotById.clear();
        this.pinItems = [];
        this.polygonBySpotId.clear();
        this.pinButtonBySpotId.clear();

        for (const spot of this.spots) {
            this.spotById.set(spot.id, spot);

            if (spot.render_mode === 'polygon' && spot.polygon_points) {
                this.#renderPolygonZone(spot);
            }

            this.#renderSpotPin(spot);
        }

        this.#renderUserMarker();
        this.#updateActiveHighlights();
        this.updatePinPositions();
    }

    #renderPolygonZone(spot) {
        const polygon = createSvgElement('polygon', {
            points: spot.polygon_points,
            fill: 'rgba(217, 119, 6, 0.22)',
            stroke: '#d97706',
            'stroke-width': '2.5',
            'stroke-linejoin': 'round',
            'pointer-events': 'none',
            class: 'map-zone-polygon pointer-events-none',
            'data-spot-id': spot.id,
        });

        this.zonesLayer.appendChild(polygon);
        this.polygonBySpotId.set(spot.id, polygon);
    }

    #renderSpotPin(spot) {
        const categoryColor = getCategoryColor(spot.category);
        const statusColor = spot.status_meta?.color ?? '#16a34a';

        const btn = document.createElement('button');
        btn.type = 'button';
        btn.dataset.spotId = String(spot.id);
        btn.setAttribute('aria-label', `${spot.name} — ${spot.status_meta?.label ?? ''}`);
        btn.className = 'map-pin-item group pointer-events-auto absolute top-0 left-0 z-10 focus:outline-none hover:z-30';

        const body = document.createElement('span');
        body.className = 'pin-teardrop-body relative block h-[40px] w-[32px] group-hover:scale-110';

        const svg = createSvgElement('svg', {
            viewBox: '0 0 32 40',
            width: String(PIN_WIDTH),
            height: String(PIN_HEIGHT),
            class: 'block overflow-visible',
        });

        const path = createSvgElement('path', {
            d: 'M16 1.5C8.544 1.5 2.5 7.544 2.5 15C2.5 24.4 13.6 35.1 15.35 37.9C15.65 38.38 16.35 38.38 16.65 37.9C18.4 35.1 29.5 24.4 29.5 15C29.5 7.544 23.456 1.5 16 1.5Z',
            fill: categoryColor,
            stroke: '#94a3b8',
            'stroke-width': '1.8',
            class: 'pin-teardrop-shape',
        });

        svg.appendChild(path);

        const iconHolder = document.createElement('span');
        iconHolder.className = 'pointer-events-none absolute top-[6px] left-1/2 flex h-[18px] w-[18px] -translate-x-1/2 items-center justify-center';

        const img = document.createElement('img');
        img.src = this.resolveAssetUrl(spot.icon_path);
        img.alt = '';
        img.loading = 'lazy';
        img.className = 'pin-icon-white h-[17px] w-[17px] object-contain';

        const fallback = this.#createCategoryFallbackIcon(spot.category);
        fallback.classList.add('hidden');

        img.addEventListener('error', () => {
            img.classList.add('hidden');
            fallback.classList.remove('hidden');
        });

        iconHolder.append(img, fallback);
        body.append(svg, iconHolder);

        if (spot.reservable) {
            const statusDot = document.createElement('span');
            statusDot.className = 'pin-status-dot pointer-events-none absolute top-0 right-0 h-2.5 w-2.5 rounded-full border-[1.5px] border-white shadow-sm';
            statusDot.style.backgroundColor = statusColor;
            body.appendChild(statusDot);
        }

        btn.appendChild(body);

        const labelEl = document.createElement('span');
        labelEl.className = 'map-spot-label pointer-events-none absolute top-0 left-0 z-20';
        labelEl.dataset.spotId = String(spot.id);
        labelEl.dataset.side = 'hidden';
        labelEl.style.color = getCategoryLabelColor(spot.category);
        labelEl.style.opacity = '0';
        labelEl.textContent = spot.name;

        btn.addEventListener('pointerenter', () => {
            this.hoveredSpotId = spot.id;
            this.updatePinPositions();
        });

        btn.addEventListener('pointerleave', () => {
            if (this.hoveredSpotId === spot.id) {
                this.hoveredSpotId = null;
                this.updatePinPositions();
            }
        });

        btn.addEventListener('click', (event) => {
            if (this.viewport.wasRecentlyDragged() || this.#isCoordinateModeActive()) {
                return;
            }
            event.stopPropagation();
            this.selectSpot(spot.id);
        });

        this.pinsOverlay.append(btn, labelEl);
        this.pinButtonBySpotId.set(spot.id, btn);

        const measuredWidth = labelEl.offsetWidth || Math.ceil(spot.name.length * 6.8 + 6);
        this.pinItems.push({
            spot,
            el: btn,
            labelEl,
            shapeEl: path,
            bodyEl: body,
            labelWidth: measuredWidth,
            x: spot.coordinate.x,
            y: spot.coordinate.y,
            screenX: 0,
            screenY: 0,
        });
    }

    #createCategoryFallbackIcon(category) {
        const wrapper = document.createElement('span');
        wrapper.className = 'flex h-4 w-4 items-center justify-center text-white';

        const glyph = CATEGORY_GLYPHS[category];

        if (glyph) {
            wrapper.innerHTML = `<svg viewBox="0 0 24 24" class="h-4 w-4" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round">${glyph}</svg>`;
        } else {
            wrapper.className = 'text-[9px] font-bold leading-none text-white';
            wrapper.textContent = category.slice(0, 2).toUpperCase();
        }

        return wrapper;
    }

    #renderUserMarker() {
        if (this.userMarkerEl) {
            this.userMarkerEl.remove();
        }

        const wrapper = document.createElement('div');
        wrapper.id = 'visitor-origin-marker';
        wrapper.className = 'pointer-events-none absolute top-0 left-0 z-20 flex flex-col items-center';

        const dotHolder = document.createElement('div');
        dotHolder.className = 'relative flex h-7 w-7 items-center justify-center';

        const pulse = document.createElement('span');
        pulse.className = 'user-origin-pulse absolute inset-0 rounded-full bg-[#0284C7]/35 dark:bg-[#38BDF8]/40';

        dotHolder.appendChild(pulse);

        if (this.userPinAssetUrl) {
            const img = document.createElement('img');
            img.src = this.userPinAssetUrl;
            img.alt = 'Posisi Kamu';
            img.className = 'relative h-7 w-7 object-contain drop-shadow';
            dotHolder.appendChild(img);
        } else {
            const core = document.createElement('span');
            core.className = 'relative h-4 w-4 rounded-full border-[2.5px] border-white bg-[#0284C7] shadow-[0_0_0_2px_rgba(2,132,199,0.35)] dark:bg-[#38BDF8]';
            dotHolder.appendChild(core);
        }

        const tag = document.createElement('span');
        tag.className = 'mt-1 whitespace-nowrap rounded-full bg-[#0284C7] px-2 py-0.5 text-[10px] font-semibold text-white shadow dark:bg-[#38BDF8] dark:text-[#082F49]';
        tag.textContent = 'Posisi Kamu';

        wrapper.append(dotHolder, tag);
        this.pinsOverlay.appendChild(wrapper);
        this.userMarkerEl = wrapper;
    }

    #applyPolygonVisualState(spotId, polygon) {
        const isSelected = spotId === this.selectedSpotId;
        const searchActive = this.highlightedSpotIds !== null;
        const isMatched = searchActive && this.highlightedSpotIds.has(spotId);

        if (isSelected) {
            polygon.setAttribute('fill', 'rgba(217, 119, 6, 0.44)');
            polygon.setAttribute('stroke', '#b45309');
            polygon.setAttribute('stroke-width', '3.5');
            polygon.style.opacity = '1';
        } else if (isMatched) {
            polygon.setAttribute('fill', 'rgba(245, 158, 11, 0.40)');
            polygon.setAttribute('stroke', '#b45309');
            polygon.setAttribute('stroke-width', '3.5');
            polygon.style.opacity = '1';
        } else if (searchActive) {
            polygon.setAttribute('fill', 'rgba(217, 119, 6, 0.22)');
            polygon.setAttribute('stroke', '#d97706');
            polygon.setAttribute('stroke-width', '2.5');
            polygon.style.opacity = '0.25';
        } else {
            polygon.setAttribute('fill', 'rgba(217, 119, 6, 0.22)');
            polygon.setAttribute('stroke', '#d97706');
            polygon.setAttribute('stroke-width', '2.5');
            polygon.style.opacity = '1';
        }
    }

    #updateActiveHighlights() {
        const searchActive = this.highlightedSpotIds !== null;

        for (const [spotId, polygon] of this.polygonBySpotId.entries()) {
            this.#applyPolygonVisualState(spotId, polygon);
        }

        for (const item of this.pinItems) {
            const spotId = item.spot.id;
            const isSelected = spotId === this.selectedSpotId;
            const isMatched = searchActive && this.highlightedSpotIds.has(spotId);
            const isDimmed = searchActive && !isMatched && !isSelected;

            item.el.classList.toggle('z-30', isSelected);
            item.el.classList.toggle('z-20', !isSelected && isMatched);
            item.el.classList.toggle('z-10', !isSelected && !isMatched && !isDimmed);
            item.el.classList.toggle('z-0', isDimmed);
            item.el.style.opacity = isDimmed ? '0.25' : '1';

            if (isSelected) {
                item.shapeEl.setAttribute('stroke', '#ffffff');
                item.shapeEl.setAttribute('stroke-width', '2.4');
                item.bodyEl.style.transform = 'scale(1.18)';
                item.bodyEl.style.filter = 'drop-shadow(0 0 6px rgba(2, 132, 199, 0.78)) drop-shadow(0 3px 6px rgba(15, 23, 42, 0.35))';
            } else if (isMatched) {
                item.shapeEl.setAttribute('stroke', '#ffffff');
                item.shapeEl.setAttribute('stroke-width', '2.2');
                item.bodyEl.style.transform = 'scale(1.1)';
                item.bodyEl.style.filter = 'drop-shadow(0 0 6px rgba(56, 189, 248, 0.85)) drop-shadow(0 2px 5px rgba(15, 23, 42, 0.3))';
            } else {
                item.shapeEl.setAttribute('stroke', '#94a3b8');
                item.shapeEl.setAttribute('stroke-width', '1.8');
                item.bodyEl.style.transform = '';
                item.bodyEl.style.filter = '';
            }
        }
    }

    #isMobileViewport() {
        return window.innerWidth < 768;
    }

    #resetSheetInlineStyles() {
        if (!this.detailPanel) {
            return;
        }
        this.detailPanel.style.height = '';
        this.detailPanel.style.transform = '';
    }

    #prepareMobileSafeSpace() {
        this.activeHalfRatio = 0.46;

        if (!this.#isMobileViewport()) {
            return;
        }

        let safe = this.getSafeViewportRect({ panelOpen: true });

        if (safe.bottom - safe.top < 110 && this.chipsBarEl && !this.chipsBarEl.classList.contains('hidden')) {
            this.chipsBarEl.classList.add('hidden');
            this.chipsHiddenBySheet = true;
            safe = this.getSafeViewportRect({ panelOpen: true });
        }

        if (safe.bottom - safe.top < 110) {
            this.activeHalfRatio = 0.4;
        }
    }

    #restoreMobileSafeSpace() {
        this.activeHalfRatio = 0.46;

        if (this.chipsHiddenBySheet && this.chipsBarEl) {
            this.chipsBarEl.classList.remove('hidden');
            this.chipsHiddenBySheet = false;
        }
    }

    #setMobileSheetState(state, animate = true) {
        if (!this.detailPanel || !this.#isMobileViewport()) {
            return;
        }

        clearTimeout(this.sheetCloseTimer);
        this.sheetState = state;
        this.detailPanel.dataset.sheetState = state;
        this.detailPanel.classList.toggle('sheet-snapping', animate);

        const vh = window.innerHeight;
        const halfHeight = Math.round(vh * this.activeHalfRatio);
        const fullHeight = Math.round(vh * 0.92);

        if (state === 'full') {
            this.detailPanel.style.height = `${fullHeight}px`;
            this.detailPanel.style.transform = 'translateY(0px)';
            if (this.sheetDragHint) {
                this.sheetDragHint.textContent = 'Geser turun atau ketuk untuk perkecil';
            }
        } else if (state === 'half') {
            this.detailPanel.style.height = `${halfHeight}px`;
            this.detailPanel.style.transform = 'translateY(0px)';
            if (this.sheetDragHint) {
                this.sheetDragHint.textContent = 'Geser naik atau ketuk untuk layar penuh';
            }
        }
    }

    #bindMobileBottomSheet() {
        if (!this.sheetDragArea || !this.detailPanel) {
            return;
        }

        this.sheetDragArea.addEventListener('pointerdown', (event) => {
            if (!this.#isMobileViewport() || this.sheetState === 'closed') {
                return;
            }
            if (event.target.closest('#btn-close-detail')) {
                return;
            }

            const vh = window.innerHeight;
            this.sheetDragState = {
                pointerId: event.pointerId,
                startY: event.clientY,
                startTime: performance.now(),
                startHeight: this.detailPanel.getBoundingClientRect().height,
                startState: this.sheetState,
                halfHeight: Math.round(vh * this.activeHalfRatio),
                fullHeight: Math.round(vh * 0.92),
                moved: false,
            };

            this.detailPanel.classList.remove('sheet-snapping');
            try {
                this.sheetDragArea.setPointerCapture(event.pointerId);
            } catch {
                // Ignore if pointer cannot be captured.
            }
        });

        this.sheetDragArea.addEventListener('pointermove', (event) => {
            if (!this.sheetDragState || this.sheetDragState.pointerId !== event.pointerId) {
                return;
            }

            const dy = event.clientY - this.sheetDragState.startY;
            if (Math.abs(dy) > 4) {
                this.sheetDragState.moved = true;
            }

            const proposedHeight = this.sheetDragState.startHeight - dy;
            const { halfHeight, fullHeight } = this.sheetDragState;

            if (proposedHeight >= halfHeight) {
                this.detailPanel.style.height = `${Math.min(fullHeight, proposedHeight)}px`;
                this.detailPanel.style.transform = 'translateY(0px)';
            } else {
                this.detailPanel.style.height = `${halfHeight}px`;
                this.detailPanel.style.transform = `translateY(${Math.max(0, halfHeight - proposedHeight)}px)`;
            }
        });

        const finishSheetDrag = (event) => {
            if (!this.sheetDragState || this.sheetDragState.pointerId !== event.pointerId) {
                return;
            }

            const drag = this.sheetDragState;
            this.sheetDragState = null;

            const dy = event.clientY - drag.startY;
            const elapsed = Math.max(1, performance.now() - drag.startTime);
            const velocity = dy / elapsed;

            if (!drag.moved) {
                const toggled = drag.startState === 'full' ? 'half' : 'full';
                this.#setMobileSheetState(toggled, true);

                return;
            }

            const visibleHeight = Math.max(0, drag.startHeight - dy);

            if (velocity < -0.45) {
                this.#setMobileSheetState('full', true);
            } else if (velocity > 0.65) {
                if (drag.startState === 'full' && velocity < 1.15 && dy < window.innerHeight * 0.45) {
                    this.#setMobileSheetState('half', true);
                } else {
                    this.closePanel();
                }
            } else if (visibleHeight >= (drag.halfHeight + drag.fullHeight) / 2) {
                this.#setMobileSheetState('full', true);
            } else if (visibleHeight >= drag.halfHeight * 0.55) {
                this.#setMobileSheetState('half', true);
            } else {
                this.closePanel();
            }
        };

        this.sheetDragArea.addEventListener('pointerup', finishSheetDrag);
        this.sheetDragArea.addEventListener('pointercancel', finishSheetDrag);
    }

    #openDetailPanel() {
        if (!this.detailPanel) {
            return;
        }

        clearTimeout(this.sheetCloseTimer);
        const wasClosed = this.detailPanel.classList.contains('hidden');

        this.detailPanel.classList.remove('hidden');
        this.detailPanel.classList.add('flex');
        this.detailPanel.setAttribute('aria-hidden', 'false');

        if (this.#isMobileViewport()) {
            this.#prepareMobileSafeSpace();
            const halfHeight = Math.round(window.innerHeight * this.activeHalfRatio);
            this.sheetState = 'half';
            this.detailPanel.dataset.sheetState = 'half';

            if (wasClosed) {
                this.detailPanel.classList.remove('sheet-snapping');
                this.detailPanel.style.height = `${halfHeight}px`;
                this.detailPanel.style.transform = 'translateY(100%)';
                this.detailPanel.getBoundingClientRect();
            }

            this.#setMobileSheetState('half', true);
        } else {
            this.sheetState = 'desktop';
            this.detailPanel.dataset.sheetState = 'desktop';
            this.#resetSheetInlineStyles();
        }
    }

    #populateDetailPanel(spot) {
        const meta = spot.status_meta ?? { status: 'open', label: 'Fasilitas Umum', color: '#0284C7' };
        const categoryLabel = formatCategoryLabel(spot.category);
        const hasLiveStatus = meta.status === 'available' || meta.status === 'reserved' || meta.status === 'free_zone';

        if (this.detailTitle) {
            this.detailTitle.textContent = spot.name;
        }
        if (this.detailStatusDot) {
            if (hasLiveStatus) {
                this.detailStatusDot.style.backgroundColor = meta.color;
                this.detailStatusDot.classList.remove('hidden');
            } else {
                this.detailStatusDot.classList.add('hidden');
            }
        }
        if (this.detailMetaText) {
            this.detailMetaText.textContent = hasLiveStatus
                ? `${meta.label} · ${categoryLabel}`
                : `${categoryLabel} · ${meta.label}`;
        }
        if (this.detailExtraNote) {
            if (meta.reserved_by) {
                this.detailExtraNote.textContent = `Direservasi atas nama: ${meta.reserved_by}`;
                this.detailExtraNote.className = 'rounded-[14px] bg-black/[0.04] px-3.5 py-2.5 text-xs font-medium text-[#1D1D1F] dark:bg-white/[0.07] dark:text-[#F5F5F7]';
            } else if (spot.reservation_note) {
                this.detailExtraNote.textContent = spot.reservation_note;
                this.detailExtraNote.className = 'rounded-[14px] bg-black/[0.04] px-3.5 py-2.5 text-xs font-medium text-[#1D1D1F] dark:bg-white/[0.07] dark:text-[#F5F5F7]';
            } else {
                this.detailExtraNote.textContent = '';
                this.detailExtraNote.className = 'hidden';
            }
        }
        if (this.detailDescription) {
            this.detailDescription.textContent = spot.description || 'Belum ada deskripsi untuk lokasi ini.';
        }
        if (this.detailCoord) {
            this.detailCoord.textContent = `Koordinat peta: (${spot.coordinate.x}, ${spot.coordinate.y})`;
        }

        this.#setDetailError(null);
        this.#updateDetailReservationLink(spot);
        this.#renderPhotoGallery(spot);
    }

    #updateDetailReservationLink(spot) {
        if (!this.btnSimulateReservation) {
            return;
        }

        const canSimulate = spot.reservable === true && spot.status_meta?.status === 'available';

        if (canSimulate) {
            const params = new URLSearchParams({
                spot_id: String(spot.id),
                date: this.selectedDate,
            });
            this.btnSimulateReservation.href = `${this.reservationsUrl}?${params.toString()}`;
            this.btnSimulateReservation.classList.remove('hidden');
            this.btnSimulateReservation.classList.add('flex');
        } else {
            this.btnSimulateReservation.classList.add('hidden');
            this.btnSimulateReservation.classList.remove('flex');
        }
    }

    #renderPhotoGallery(spot) {
        if (!this.detailGallery) {
            return;
        }

        this.detailGallery.replaceChildren();
        const photos = Array.isArray(spot.photos) ? spot.photos : [];

        if (photos.length === 0) {
            const emptyCard = this.#createPhotoPlaceholderCard(
                spot.name,
                'Belum ada foto di galeri spot ini',
            );
            emptyCard.classList.add('w-full');
            this.detailGallery.appendChild(emptyCard);

            return;
        }

        for (const photo of photos) {
            const card = document.createElement('button');
            card.type = 'button';
            card.className = 'group relative h-32 w-48 shrink-0 snap-start overflow-hidden rounded-[14px] border border-black/[0.08] bg-black/[0.04] text-left shadow-sm transition hover:border-[#0284C7]/60 focus:outline-none dark:border-white/[0.1] dark:bg-white/[0.06] dark:hover:border-[#38BDF8]/60';

            const imgUrl = this.resolveAssetUrl(photo.image_path);
            const caption = photo.caption || spot.name;

            const img = document.createElement('img');
            img.src = imgUrl;
            img.alt = caption;
            img.className = 'h-full w-full object-cover transition duration-200 group-hover:scale-105';

            const captionBar = document.createElement('div');
            captionBar.className = 'absolute inset-x-0 bottom-0 bg-gradient-to-t from-slate-950/80 via-slate-950/35 to-transparent px-2.5 pt-5 pb-2';

            const captionText = document.createElement('p');
            captionText.className = 'line-clamp-2 text-[11px] font-medium leading-snug text-white';
            captionText.textContent = caption;
            captionBar.appendChild(captionText);

            let failed = false;
            img.addEventListener('error', () => {
                failed = true;
                card.replaceChildren(this.#createPhotoPlaceholderCard(caption, photo.image_path));
            });

            card.append(img, captionBar);
            card.addEventListener('click', () => this.#openLightbox({ imgUrl, caption, path: photo.image_path, failed }));
            this.detailGallery.appendChild(card);
        }
    }

    #createPhotoPlaceholderCard(title, subtitle) {
        const box = document.createElement('div');
        box.className = 'flex h-full min-h-[7.5rem] w-full flex-col items-center justify-center gap-1.5 rounded-[14px] bg-black/[0.04] px-3 py-3 text-center dark:bg-white/[0.06]';

        const icon = document.createElement('div');
        icon.className = 'flex h-8 w-8 items-center justify-center rounded-full bg-white/90 text-[#0284C7] shadow-sm dark:bg-white/10 dark:text-[#38BDF8]';
        icon.innerHTML = '<svg class="h-4 w-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><rect x="3" y="5" width="18" height="14" rx="2"/><circle cx="8.5" cy="10.5" r="1.5"/><path d="M21 15l-5-5L5 19"/></svg>';

        const heading = document.createElement('p');
        heading.className = 'line-clamp-2 text-[11px] font-semibold leading-snug text-[#1D1D1F] dark:text-[#F5F5F7]';
        heading.textContent = title;

        const hint = document.createElement('p');
        hint.className = 'max-w-full truncate font-mono text-[10px] text-[#6E6E73] dark:text-[#98989D]';
        hint.textContent = subtitle;

        box.append(icon, heading, hint);

        return box;
    }

    #openLightbox({ imgUrl, caption, path, failed }) {
        if (!this.lightbox || !this.lightboxContent || !this.lightboxCaption) {
            return;
        }

        this.lightboxContent.replaceChildren();
        this.lightboxCaption.textContent = caption;

        if (failed) {
            const placeholder = this.#createPhotoPlaceholderCard(caption, path);
            placeholder.classList.add('h-64', 'w-80', 'sm:w-[28rem]');
            this.lightboxContent.appendChild(placeholder);
        } else {
            const img = document.createElement('img');
            img.src = imgUrl;
            img.alt = caption;
            img.className = 'max-h-[72vh] max-w-[88vw] rounded-[14px] object-contain shadow-2xl';
            img.addEventListener('error', () => {
                const placeholder = this.#createPhotoPlaceholderCard(caption, path);
                placeholder.classList.add('h-64', 'w-80', 'sm:w-[28rem]');
                this.lightboxContent.replaceChildren(placeholder);
            });
            this.lightboxContent.appendChild(img);
        }

        this.lightbox.classList.remove('hidden');
        this.lightbox.classList.add('flex');
    }

    #closeLightbox() {
        if (!this.lightbox) {
            return;
        }
        this.lightbox.classList.add('hidden');
        this.lightbox.classList.remove('flex');
    }

    #drawRoute(routeData) {
        this.routeLayer.replaceChildren();

        if (!routeData.svg_polyline_points) {
            return;
        }

        const halo = createSvgElement('polyline', {
            points: routeData.svg_polyline_points,
            fill: 'none',
            stroke: '#7DD3FC',
            'stroke-width': '11',
            'stroke-opacity': '0.5',
            'stroke-linecap': 'round',
            'stroke-linejoin': 'round',
        });

        const line = createSvgElement('polyline', {
            points: routeData.svg_polyline_points,
            fill: 'none',
            stroke: '#0284C7',
            'stroke-width': '5',
            'stroke-dasharray': '12 8',
            'stroke-linecap': 'round',
            'stroke-linejoin': 'round',
            class: 'map-route-animated',
        });

        this.routeLayer.append(halo, line);

        const waypoints = Array.isArray(routeData.waypoints) ? routeData.waypoints : [];
        if (waypoints.length >= 2) {
            const first = waypoints[0];
            const last = waypoints[waypoints.length - 1];

            this.routeLayer.append(
                createSvgElement('circle', {
                    cx: first.x,
                    cy: first.y,
                    r: '6',
                    fill: '#0284C7',
                    stroke: '#ffffff',
                    'stroke-width': '2.5',
                }),
                createSvgElement('circle', {
                    cx: last.x,
                    cy: last.y,
                    r: '7',
                    fill: '#0369A1',
                    stroke: '#ffffff',
                    'stroke-width': '2.5',
                }),
            );
        }
    }

    #showRouteBanner(routeData) {
        if (!this.routeBanner) {
            return;
        }

        const destName = routeData.destination_spot?.name ?? 'Tujuan';
        const meters = Math.max(5, Math.round(Number(routeData.total_distance || 0) * 0.4));
        const minutes = routeData.estimated_minutes ?? 1;

        if (this.routeBannerTitle) {
            this.routeBannerTitle.textContent = `Rute ke ${destName}`;
        }
        if (this.routeBannerMeta) {
            this.routeBannerMeta.textContent = `±${meters} m • ~${minutes} menit jalan kaki`;
        }

        this.routeBanner.classList.remove('hidden');
        this.routeBanner.classList.add('flex');
    }

    #setRouteButtonLoading(loading) {
        if (!this.btnRouteToSpot) {
            return;
        }
        this.btnRouteToSpot.disabled = loading;
        this.btnRouteToSpot.textContent = loading ? 'Menghitung rute...' : 'Rute Terpendek';
    }

    #setDetailError(message) {
        if (!this.detailError) {
            return;
        }
        if (!message) {
            this.detailError.textContent = '';
            this.detailError.classList.add('hidden');

            return;
        }
        this.detailError.textContent = message;
        this.detailError.classList.remove('hidden');
    }
}

window.MapSpotLayer = MapSpotLayer;

document.addEventListener('DOMContentLoaded', () => {
    const bootstrapEl = document.getElementById('map-bootstrap-data');
    const viewport = window.jantiMapViewport;

    if (!bootstrapEl || !viewport) {
        return;
    }

    const payload = JSON.parse(bootstrapEl.textContent || '{}');

    window.jantiMapSpots = new MapSpotLayer({
        viewport,
        viewportEl: document.getElementById('map-viewport'),
        zonesLayer: document.getElementById('map-zones-layer'),
        routeLayer: document.getElementById('map-route-layer'),
        pinsOverlay: document.getElementById('map-pins-overlay'),
        spots: payload.spots ?? [],
        origin: payload.defaultOrigin ?? { x: 668, y: 558, label: 'Loket Tiket Masuk' },
        userPinAssetUrl: payload.userPinAssetUrl ?? null,
        routeEndpoint: payload.routeEndpoint ?? '/api/route',
        reservationsUrl: payload.reservationsUrl ?? '/reservations',
        selectedDate: payload.selectedDate ?? '',
        assetBaseUrl: payload.assetBaseUrl ?? '',
    });
});

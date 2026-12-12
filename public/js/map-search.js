const SEARCH_CATEGORY_LABELS = {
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

function getCategoryDisplayName(category) {
    return SEARCH_CATEGORY_LABELS[category] ?? category.replace(/-/g, ' ').replace(/\b\w/g, (c) => c.toUpperCase());
}

class MapSearchController {
    constructor({
        viewport,
        spotLayer,
        searchEndpoint = '/api/spots/search',
        activeDate = null,
        debounceMs = 250,
    }) {
        this.viewport = viewport;
        this.spotLayer = spotLayer;
        this.searchEndpoint = searchEndpoint;
        this.activeDate = activeDate;
        this.debounceMs = debounceMs;

        this.debounceTimer = null;
        this.abortController = null;
        this.activeChipQuery = null;
        this.lastResults = null;

        this.#cacheElements();
        this.#bindEvents();
    }

    setActiveDate(date) {
        this.activeDate = date;
        const current = this.inputEl?.value.trim() ?? '';

        if (current !== '') {
            this.executeSearch(current);
        }
    }

    clearSearch() {
        this.#cancelPending();
        this.activeChipQuery = null;
        this.lastResults = null;

        if (this.inputEl) {
            this.inputEl.value = '';
        }

        this.#updateClearButton(false);
        this.#updateChipStates();
        this.closeDropdown();
        this.spotLayer.clearSearchHighlight();
    }

    openDropdown() {
        if (!this.dropdownEl) {
            return;
        }
        this.dropdownEl.classList.remove('hidden');
        this.inputEl?.setAttribute('aria-expanded', 'true');
    }

    closeDropdown() {
        if (!this.dropdownEl) {
            return;
        }
        this.dropdownEl.classList.add('hidden');
        this.inputEl?.setAttribute('aria-expanded', 'false');
    }

    async executeSearch(rawQuery) {
        this.#cancelPending();

        const query = rawQuery.trim();
        this.#updateClearButton(query !== '');
        this.#syncChipWithQuery(query);

        if (query === '') {
            this.lastResults = null;
            this.closeDropdown();
            this.spotLayer.clearSearchHighlight();

            return;
        }

        this.abortController = new AbortController();
        this.#setLoading(true);

        const params = new URLSearchParams({ q: query });
        if (this.activeDate) {
            params.set('date', this.activeDate);
        }

        try {
            const response = await fetch(`${this.searchEndpoint}?${params.toString()}`, {
                headers: { Accept: 'application/json' },
                signal: this.abortController.signal,
            });

            if (!response.ok) {
                throw new Error('Gagal mencari spot.');
            }

            const data = await response.json();
            this.lastResults = data.results ?? [];
            this.spotLayer.applySearchHighlight(data.matched_ids ?? []);
            this.#renderDropdown(data);
            this.openDropdown();
        } catch (error) {
            if (error.name !== 'AbortError') {
                this.#renderErrorState();
                this.openDropdown();
            }
        } finally {
            this.#setLoading(false);
        }
    }

    #cacheElements() {
        this.containerEl = document.getElementById('map-search-container');
        this.inputEl = document.getElementById('map-search-input');
        this.clearBtn = document.getElementById('btn-search-clear');
        this.spinnerEl = document.getElementById('search-loading-spinner');
        this.dropdownEl = document.getElementById('map-search-dropdown');
        this.countEl = document.getElementById('map-search-count');
        this.resultsListEl = document.getElementById('map-search-results');
        this.emptyStateEl = document.getElementById('map-search-empty');
        this.chipsBarEl = document.getElementById('search-chips-bar');
        this.chipButtons = Array.from(document.querySelectorAll('[data-search-chip]'));
    }

    #bindEvents() {
        this.inputEl?.addEventListener('input', () => {
            const query = this.inputEl.value;
            this.#updateClearButton(query.trim() !== '');
            clearTimeout(this.debounceTimer);

            if (query.trim() === '') {
                this.clearSearch();

                return;
            }

            this.debounceTimer = setTimeout(() => {
                this.executeSearch(query);
            }, this.debounceMs);
        });

        this.inputEl?.addEventListener('keydown', (event) => {
            if (event.key === 'Enter') {
                event.preventDefault();
                clearTimeout(this.debounceTimer);
                this.executeSearch(this.inputEl.value);
            }
        });

        this.inputEl?.addEventListener('focus', () => {
            if (this.inputEl.value.trim() !== '' && this.lastResults !== null) {
                this.openDropdown();
            }
        });

        this.clearBtn?.addEventListener('click', () => {
            this.clearSearch();
            this.inputEl?.focus();
        });

        for (const chipBtn of this.chipButtons) {
            chipBtn.addEventListener('click', () => {
                const chipQuery = (chipBtn.dataset.searchChip || '').trim();
                const isSameChip = this.activeChipQuery !== null
                    && this.activeChipQuery.toLowerCase() === chipQuery.toLowerCase();

                if (isSameChip) {
                    this.clearSearch();

                    return;
                }

                this.activeChipQuery = chipQuery;
                if (this.inputEl) {
                    this.inputEl.value = chipQuery;
                }
                this.executeSearch(chipQuery);
            });
        }

        document.addEventListener('click', (event) => {
            if (!this.containerEl || !this.dropdownEl || this.dropdownEl.classList.contains('hidden')) {
                return;
            }

            if (!this.containerEl.contains(event.target) && !this.chipsBarEl?.contains(event.target)) {
                this.closeDropdown();
            }
        });

        document.addEventListener('keydown', (event) => {
            if (event.key === 'Escape' && this.dropdownEl && !this.dropdownEl.classList.contains('hidden')) {
                event.stopImmediatePropagation();
                this.closeDropdown();
                this.inputEl?.blur();
            }
        });
    }

    #renderDropdown(data) {
        if (!this.resultsListEl || !this.emptyStateEl) {
            return;
        }

        const results = Array.isArray(data.results) ? data.results : [];
        this.resultsListEl.replaceChildren();

        if (this.countEl) {
            this.countEl.textContent = `${results.length} lokasi cocok`;
        }

        if (results.length === 0) {
            this.resultsListEl.classList.add('hidden');
            this.emptyStateEl.classList.remove('hidden');

            return;
        }

        this.emptyStateEl.classList.add('hidden');
        this.resultsListEl.classList.remove('hidden');

        for (const spot of results) {
            const meta = spot.status_meta ?? { label: 'Info', color: '#2563eb' };

            const item = document.createElement('button');
            item.type = 'button';
            item.className = 'flex w-full items-center justify-between gap-3 px-3.5 py-2.5 text-left transition hover:bg-emerald-50/80 focus:bg-emerald-50 focus:outline-none';

            const left = document.createElement('div');
            left.className = 'flex min-w-0 items-center gap-2.5';

            const dot = document.createElement('span');
            dot.className = 'h-2.5 w-2.5 shrink-0 rounded-full';
            dot.style.backgroundColor = meta.color;

            const textWrap = document.createElement('div');
            textWrap.className = 'min-w-0';

            const title = document.createElement('p');
            title.className = 'truncate text-xs font-semibold text-slate-900';
            title.textContent = spot.name;

            const subtitle = document.createElement('p');
            subtitle.className = 'truncate text-[11px] text-slate-500';
            subtitle.textContent = getCategoryDisplayName(spot.category);

            textWrap.append(title, subtitle);
            left.append(dot, textWrap);

            const badge = document.createElement('span');
            badge.className = 'shrink-0 rounded-full border px-2 py-0.5 text-[10px] font-semibold';
            badge.textContent = meta.label;
            badge.style.backgroundColor = `${meta.color}16`;
            badge.style.color = meta.color;
            badge.style.borderColor = `${meta.color}40`;

            item.append(left, badge);

            item.addEventListener('click', () => {
                this.closeDropdown();
                this.viewport.focusOn(spot.coordinate.x, spot.coordinate.y);
                this.spotLayer.selectSpot(spot.id);
            });

            this.resultsListEl.appendChild(item);
        }
    }

    #renderErrorState() {
        if (!this.resultsListEl || !this.emptyStateEl) {
            return;
        }

        this.resultsListEl.replaceChildren();
        this.resultsListEl.classList.add('hidden');
        this.emptyStateEl.classList.remove('hidden');

        if (this.countEl) {
            this.countEl.textContent = 'Terjadi kendala pencarian';
        }
    }

    #syncChipWithQuery(query) {
        const lower = query.toLowerCase();
        const matchingChip = this.chipButtons.find(
            (btn) => (btn.dataset.searchChip || '').trim().toLowerCase() === lower,
        );
        this.activeChipQuery = matchingChip ? (matchingChip.dataset.searchChip || '').trim() : null;
        this.#updateChipStates();
    }

    #updateChipStates() {
        for (const btn of this.chipButtons) {
            const chipVal = (btn.dataset.searchChip || '').trim().toLowerCase();
            const isActive = this.activeChipQuery !== null && chipVal === this.activeChipQuery.toLowerCase();

            btn.setAttribute('aria-pressed', String(isActive));
            btn.classList.toggle('bg-emerald-600', isActive);
            btn.classList.toggle('text-white', isActive);
            btn.classList.toggle('border-emerald-700', isActive);
            btn.classList.toggle('shadow-md', isActive);
            btn.classList.toggle('bg-white/90', !isActive);
            btn.classList.toggle('text-slate-700', !isActive);
            btn.classList.toggle('border-emerald-950/10', !isActive);
        }
    }

    #updateClearButton(visible) {
        if (!this.clearBtn) {
            return;
        }
        this.clearBtn.classList.toggle('hidden', !visible);
        this.clearBtn.classList.toggle('flex', visible);
    }

    #setLoading(loading) {
        if (!this.spinnerEl) {
            return;
        }
        this.spinnerEl.classList.toggle('hidden', !loading);
    }

    #cancelPending() {
        clearTimeout(this.debounceTimer);
        if (this.abortController) {
            this.abortController.abort();
            this.abortController = null;
        }
    }
}

window.MapSearchController = MapSearchController;

document.addEventListener('DOMContentLoaded', () => {
    const bootstrapEl = document.getElementById('map-bootstrap-data');
    const viewport = window.jantiMapViewport;
    const spotLayer = window.jantiMapSpots;

    if (!bootstrapEl || !viewport || !spotLayer) {
        return;
    }

    const payload = JSON.parse(bootstrapEl.textContent || '{}');

    window.jantiMapSearch = new MapSearchController({
        viewport,
        spotLayer,
        searchEndpoint: payload.searchEndpoint ?? '/api/spots/search',
        activeDate: payload.activeDate ?? null,
    });
});

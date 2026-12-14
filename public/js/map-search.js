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
        debounceMs = 250,
    }) {
        this.viewport = viewport;
        this.spotLayer = spotLayer;
        this.searchEndpoint = searchEndpoint;
        this.debounceMs = debounceMs;

        this.debounceTimer = null;
        this.abortController = null;
        this.activeChipQuery = null;
        this.lastResults = null;

        this.#cacheElements();
        this.#bindEvents();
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
        document.getElementById('map-menu-popover')?.classList.add('hidden');
        document.getElementById('btn-map-menu')?.setAttribute('aria-expanded', 'false');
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

    async executeSearch(rawQuery, { fitResults = false } = {}) {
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

        try {
            const response = await fetch(`${this.searchEndpoint}?${params.toString()}`, {
                headers: { Accept: 'application/json' },
                signal: this.abortController.signal,
            });

            if (!response.ok) {
                throw new Error('Gagal mencari spot.');
            }

            const data = await response.json();
            const results = data.results ?? [];
            this.lastResults = results;
            this.spotLayer.applySearchHighlight(data.matched_ids ?? []);
            this.#renderDropdown(data);
            this.openDropdown();

            if (fitResults && results.length > 0) {
                const points = results.map((spot) => spot.coordinate);
                const safeRect = this.spotLayer.getSafeViewportRect();
                this.viewport.fitCoordinates(points, safeRect);
            }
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
                this.executeSearch(this.inputEl.value, { fitResults: true });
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
                this.executeSearch(chipQuery, { fitResults: true });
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
            const meta = spot.status_meta ?? { status: 'open', label: 'Fasilitas Umum', color: '#0284C7' };
            const categoryLabel = getCategoryDisplayName(spot.category);
            const hasLiveStatus = meta.status === 'available' || meta.status === 'reserved' || meta.status === 'free_zone';

            const item = document.createElement('button');
            item.type = 'button';
            item.className = 'flex w-full flex-col items-start rounded-[14px] px-3 py-2.5 text-left transition hover:bg-black/[0.05] focus:bg-black/[0.06] focus:outline-none dark:hover:bg-white/[0.08] dark:focus:bg-white/[0.1]';

            const title = document.createElement('p');
            title.className = 'w-full truncate text-[13px] font-semibold text-[#1D1D1F] dark:text-[#F5F5F7]';
            title.textContent = spot.name;

            const subtitleRow = document.createElement('p');
            subtitleRow.className = 'mt-0.5 flex w-full items-center gap-1.5 text-[12px] text-[#6E6E73] dark:text-[#98989D]';

            if (hasLiveStatus) {
                const dot = document.createElement('span');
                dot.className = 'h-2 w-2 shrink-0 rounded-full';
                dot.style.backgroundColor = meta.color;
                subtitleRow.appendChild(dot);
            }

            const subtitleText = document.createElement('span');
            subtitleText.className = 'truncate';
            subtitleText.textContent = hasLiveStatus
                ? `${meta.label} · ${categoryLabel}`
                : `${categoryLabel} · ${meta.label}`;
            subtitleRow.appendChild(subtitleText);

            item.append(title, subtitleRow);

            item.addEventListener('click', () => {
                this.closeDropdown();
                this.spotLayer.selectSpot(spot.id, { focus: true });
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
            btn.classList.toggle('glass-surface', !isActive);
            btn.classList.toggle('bg-[#0284C7]', isActive);
            btn.classList.toggle('dark:bg-[#38BDF8]', isActive);
            btn.classList.toggle('border', isActive);
            btn.classList.toggle('border-transparent', isActive);
            btn.classList.toggle('text-white', isActive);
            btn.classList.toggle('shadow-md', isActive);
            btn.classList.toggle('text-[#1D1D1F]', !isActive);
            btn.classList.toggle('dark:text-[#F5F5F7]', !isActive);
            btn.classList.toggle('hover:bg-white/95', !isActive);
            btn.classList.toggle('dark:hover:bg-white/[0.16]', !isActive);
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
    });
});

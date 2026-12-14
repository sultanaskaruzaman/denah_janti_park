class MapQrScanner {
    constructor({
        viewport,
        spotLayer,
        resolveEndpoint = '/api/qr/resolve',
        activeCheckpoint = null,
    }) {
        this.viewport = viewport;
        this.spotLayer = spotLayer;
        this.resolveEndpoint = resolveEndpoint;
        this.activeCheckpoint = activeCheckpoint;

        this.html5QrCode = null;
        this.isCameraRunning = false;
        this.isResolving = false;
        this.activeTab = 'camera';
        this.toastTimer = null;

        this.#cacheElements();
        this.#bindEvents();
        this.#handleInitialCheckpoint();
    }

    async openModal(initialTab = 'camera') {
        if (!this.modalEl) {
            return;
        }

        this.#setModalError(null);
        this.modalEl.classList.remove('hidden');
        this.modalEl.classList.add('flex');
        this.modalEl.setAttribute('aria-hidden', 'false');

        await this.switchTab(initialTab);
    }

    async closeModal() {
        await this.stopCamera();
        this.#setModalError(null);

        if (this.modalEl) {
            this.modalEl.classList.add('hidden');
            this.modalEl.classList.remove('flex');
            this.modalEl.setAttribute('aria-hidden', 'true');
        }
    }

    async switchTab(tab) {
        this.activeTab = tab;
        const isCamera = tab === 'camera';

        this.tabCameraBtn?.setAttribute('aria-selected', String(isCamera));
        this.tabManualBtn?.setAttribute('aria-selected', String(!isCamera));

        this.tabCameraBtn?.classList.toggle('bg-[#0284C7]', isCamera);
        this.tabCameraBtn?.classList.toggle('dark:bg-[#38BDF8]', isCamera);
        this.tabCameraBtn?.classList.toggle('text-white', isCamera);
        this.tabCameraBtn?.classList.toggle('dark:text-[#082F49]', isCamera);
        this.tabCameraBtn?.classList.toggle('text-[#6E6E73]', !isCamera);
        this.tabCameraBtn?.classList.toggle('dark:text-[#98989D]', !isCamera);

        this.tabManualBtn?.classList.toggle('bg-[#0284C7]', !isCamera);
        this.tabManualBtn?.classList.toggle('dark:bg-[#38BDF8]', !isCamera);
        this.tabManualBtn?.classList.toggle('text-white', !isCamera);
        this.tabManualBtn?.classList.toggle('dark:text-[#082F49]', !isCamera);
        this.tabManualBtn?.classList.toggle('text-[#6E6E73]', isCamera);
        this.tabManualBtn?.classList.toggle('dark:text-[#98989D]', isCamera);

        this.panelCameraEl?.classList.toggle('hidden', !isCamera);
        this.panelManualEl?.classList.toggle('hidden', isCamera);
        this.#setModalError(null);

        if (isCamera) {
            await this.startCamera();
        } else {
            await this.stopCamera();
            this.manualInputEl?.focus();
        }
    }

    async startCamera() {
        if (this.isCameraRunning || !this.readerEl) {
            return;
        }

        const isLocalhost = window.location.hostname === 'localhost' || window.location.hostname === '127.0.0.1';
        if (!window.isSecureContext && !isLocalhost) {
            this.#setCameraStatus('Kamera memerlukan koneksi HTTPS atau localhost. Silakan gunakan tab Input Manual.');

            return;
        }

        if (!navigator.mediaDevices || typeof navigator.mediaDevices.getUserMedia !== 'function') {
            this.#setCameraStatus('Browser tidak mendukung akses kamera. Silakan gunakan tab Input Manual.');

            return;
        }

        if (typeof window.Html5Qrcode === 'undefined') {
            this.#setCameraStatus('Library scanner kamera belum termuat. Silakan gunakan tab Input Manual.');

            return;
        }

        this.#setCameraStatus('Membuka kamera...');

        try {
            if (!this.html5QrCode) {
                this.html5QrCode = new window.Html5Qrcode('qr-reader');
            }

            const config = { fps: 10, qrbox: { width: 220, height: 220 } };
            const onDecode = (decodedText) => {
                if (!this.isResolving) {
                    this.resolveCode(decodedText, { fromCamera: true });
                }
            };

            try {
                await this.html5QrCode.start({ facingMode: 'environment' }, config, onDecode, () => {});
            } catch {
                const cameras = await window.Html5Qrcode.getCameras();
                if (!cameras || cameras.length === 0) {
                    throw new Error('NO_CAMERA');
                }
                await this.html5QrCode.start(cameras[0].id, config, onDecode, () => {});
            }

            this.isCameraRunning = true;
            this.#setCameraStatus('Arahkan kamera ke QR Checkpoint Janti Park.');
        } catch {
            this.isCameraRunning = false;
            this.#setCameraStatus('Izin kamera ditolak atau perangkat tidak memiliki kamera. Gunakan tab Input Manual.');
        }
    }

    async stopCamera() {
        if (!this.html5QrCode || !this.isCameraRunning) {
            return;
        }

        this.isCameraRunning = false;

        try {
            await this.html5QrCode.stop();
        } catch {
            // Ignore when stream has already stopped.
        }

        try {
            this.html5QrCode.clear();
        } catch {
            // Ignore cleanup errors on unmounted container.
        }
    }

    async resolveCode(rawInput, { fromCamera = false } = {}) {
        const cleaned = (rawInput || '').trim();
        if (cleaned === '' || this.isResolving) {
            return;
        }

        this.isResolving = true;
        this.#setModalError(null);
        this.#setManualLoading(true);

        try {
            const params = new URLSearchParams({ code: cleaned });
            const response = await fetch(`${this.resolveEndpoint}?${params.toString()}`, {
                headers: { Accept: 'application/json' },
            });

            const data = await response.json().catch(() => ({}));

            if (!response.ok || !data.checkpoint) {
                throw new Error(data.message || 'Kode QR checkpoint tidak dikenali.');
            }

            const { code, location_name: locationName, x, y } = data.checkpoint;
            await this.closeModal();

            if (this.manualInputEl) {
                this.manualInputEl.value = '';
            }

            this.spotLayer.updateUserOrigin(x, y, locationName);

            const nextUrl = new URL(window.location.href);
            nextUrl.searchParams.set('checkpoint', code);
            window.history.replaceState(null, '', nextUrl.toString());

            this.showToast(`Lokasi diperbarui: ${locationName}`);
        } catch (error) {
            this.#setModalError(error.message || 'Kode QR checkpoint tidak dikenali.');

            if (fromCamera) {
                await new Promise((resolve) => setTimeout(resolve, 1200));
            }
        } finally {
            this.#setManualLoading(false);
            this.isResolving = false;
        }
    }

    showToast(message, isError = false) {
        if (!this.toastEl) {
            return;
        }

        this.toastEl.textContent = message;
        this.toastEl.classList.remove('hidden', 'text-red-600', 'dark:text-red-400', 'text-[#1D1D1F]', 'dark:text-[#F5F5F7]');
        if (isError) {
            this.toastEl.classList.add('text-red-600', 'dark:text-red-400');
        } else {
            this.toastEl.classList.add('text-[#1D1D1F]', 'dark:text-[#F5F5F7]');
        }

        clearTimeout(this.toastTimer);
        this.toastTimer = setTimeout(() => {
            this.toastEl?.classList.add('hidden');
        }, 3800);
    }

    #cacheElements() {
        this.openBtn = document.getElementById('btn-open-qr-modal');
        this.modalEl = document.getElementById('qr-scanner-modal');
        this.closeBtn = document.getElementById('btn-close-qr-modal');
        this.tabCameraBtn = document.getElementById('qr-tab-camera');
        this.tabManualBtn = document.getElementById('qr-tab-manual');
        this.panelCameraEl = document.getElementById('qr-panel-camera');
        this.panelManualEl = document.getElementById('qr-panel-manual');
        this.readerEl = document.getElementById('qr-reader');
        this.cameraStatusEl = document.getElementById('qr-camera-status');
        this.manualFormEl = document.getElementById('qr-manual-form');
        this.manualInputEl = document.getElementById('qr-manual-input');
        this.manualSubmitBtn = document.getElementById('qr-manual-submit');
        this.modalErrorEl = document.getElementById('qr-modal-error');
        this.quickButtons = Array.from(document.querySelectorAll('[data-qr-quick]'));
        this.toastEl = document.getElementById('qr-location-toast');
    }

    #bindEvents() {
        this.openBtn?.addEventListener('click', () => this.openModal('camera'));
        this.closeBtn?.addEventListener('click', () => this.closeModal());
        this.tabCameraBtn?.addEventListener('click', () => this.switchTab('camera'));
        this.tabManualBtn?.addEventListener('click', () => this.switchTab('manual'));

        this.modalEl?.addEventListener('click', (event) => {
            if (event.target === this.modalEl) {
                this.closeModal();
            }
        });

        this.manualFormEl?.addEventListener('submit', (event) => {
            event.preventDefault();
            this.resolveCode(this.manualInputEl?.value ?? '');
        });

        for (const btn of this.quickButtons) {
            btn.addEventListener('click', () => {
                const code = btn.dataset.qrQuick || '';
                if (this.manualInputEl) {
                    this.manualInputEl.value = code;
                }
                this.resolveCode(code);
            });
        }

        document.addEventListener('keydown', (event) => {
            if (event.key === 'Escape' && this.modalEl && !this.modalEl.classList.contains('hidden')) {
                event.stopImmediatePropagation();
                this.closeModal();
            }
        });
    }

    #handleInitialCheckpoint() {
        if (this.activeCheckpoint) {
            requestAnimationFrame(() => {
                const safeRect = this.spotLayer.getSafeViewportRect({ panelOpen: false });
                this.viewport.focusOn(this.activeCheckpoint.x, this.activeCheckpoint.y, 1.5, safeRect);
                this.showToast(`Lokasi diperbarui: ${this.activeCheckpoint.location_name}`);
            });

            return;
        }

        const flashError = this.toastEl?.dataset.flashError?.trim();
        if (flashError) {
            this.showToast(flashError, true);
        }
    }

    #setCameraStatus(message) {
        if (this.cameraStatusEl) {
            this.cameraStatusEl.textContent = message;
        }
    }

    #setModalError(message) {
        if (!this.modalErrorEl) {
            return;
        }
        if (!message) {
            this.modalErrorEl.textContent = '';
            this.modalErrorEl.classList.add('hidden');

            return;
        }
        this.modalErrorEl.textContent = message;
        this.modalErrorEl.classList.remove('hidden');
    }

    #setManualLoading(loading) {
        if (!this.manualSubmitBtn) {
            return;
        }
        this.manualSubmitBtn.disabled = loading;
        this.manualSubmitBtn.textContent = loading ? 'Memeriksa...' : 'Terapkan Lokasi';
    }
}

window.MapQrScanner = MapQrScanner;

document.addEventListener('DOMContentLoaded', () => {
    const bootstrapEl = document.getElementById('map-bootstrap-data');
    const viewport = window.jantiMapViewport;
    const spotLayer = window.jantiMapSpots;

    if (!bootstrapEl || !viewport || !spotLayer) {
        return;
    }

    const payload = JSON.parse(bootstrapEl.textContent || '{}');

    window.jantiMapQr = new MapQrScanner({
        viewport,
        spotLayer,
        resolveEndpoint: payload.qrResolveEndpoint ?? '/api/qr/resolve',
        activeCheckpoint: payload.activeCheckpoint ?? null,
    });
});

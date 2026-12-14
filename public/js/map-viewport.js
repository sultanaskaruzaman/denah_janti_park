class MapViewport {
    constructor({
        viewport,
        stage,
        canvasWidth = 1000,
        canvasHeight = 700,
        minZoom = 0.6,
        maxZoom = 4.0,
        zoomStep = 0.25,
    }) {
        this.viewport = viewport;
        this.stage = stage;
        this.canvasWidth = canvasWidth;
        this.canvasHeight = canvasHeight;
        this.minZoom = minZoom;
        this.maxZoom = maxZoom;
        this.zoomStep = zoomStep;

        this.zoom = 1;
        this.rotation = 0;
        this.tx = 0;
        this.ty = 0;
        this.baseScale = 1;

        this.listeners = new Set();
        this.pointers = new Map();
        this.capturedPointers = new Set();
        this.pinchState = null;
        this.mouseRotateState = null;
        this.dragDistance = 0;
        this.lastDragExceededThreshold = false;
        this.animationFrameId = null;

        this.#updateBaseScale();
        this.#centerAt(this.canvasWidth / 2, this.canvasHeight / 2);
        this.#bindEvents();
        this.#render();
    }

    get effectiveScale() {
        return this.baseScale * this.zoom;
    }

    getState() {
        return {
            zoom: this.zoom,
            effectiveScale: this.effectiveScale,
            rotation: this.rotation,
            tx: this.tx,
            ty: this.ty,
            canvasWidth: this.canvasWidth,
            canvasHeight: this.canvasHeight,
        };
    }

    wasRecentlyDragged() {
        return this.lastDragExceededThreshold;
    }

    onTransformChange(callback) {
        this.listeners.add(callback);
        callback(this.getState());

        return () => this.listeners.delete(callback);
    }

    // Maps logical 1000x700 world coordinates to pixel coordinates inside the viewport.
    worldToScreen(x, y) {
        const rad = (this.rotation * Math.PI) / 180;
        const cos = Math.cos(rad);
        const sin = Math.sin(rad);
        const scale = this.effectiveScale;

        return {
            x: this.tx + scale * (x * cos - y * sin),
            y: this.ty + scale * (x * sin + y * cos),
        };
    }

    // Inverse transform from browser clientX/clientY back to logical 1000x700 world coordinates.
    screenToWorld(clientX, clientY) {
        const rect = this.viewport.getBoundingClientRect();

        return this.#localToWorld(clientX - rect.left, clientY - rect.top);
    }

    setZoom(nextZoom, focalLocal = null) {
        this.#cancelAnimation();

        const clamped = this.#clampZoom(nextZoom);
        const fx = focalLocal ? focalLocal.x : this.viewport.clientWidth / 2;
        const fy = focalLocal ? focalLocal.y : this.viewport.clientHeight / 2;
        const anchorWorld = this.#localToWorld(fx, fy);

        this.zoom = clamped;
        this.#pinWorldPointToLocal(anchorWorld.x, anchorWorld.y, fx, fy);
        this.#render();
    }

    zoomIn() {
        this.#animateTo({
            zoom: this.#clampZoom(this.zoom + this.zoomStep),
            rotation: this.rotation,
        });
    }

    zoomOut() {
        this.#animateTo({
            zoom: this.#clampZoom(this.zoom - this.zoomStep),
            rotation: this.rotation,
        });
    }

    setRotation(degrees, animate = false) {
        const normalized = this.#normalizeDegrees(degrees);

        if (animate) {
            this.#animateTo({ zoom: this.zoom, rotation: normalized });

            return;
        }

        this.#cancelAnimation();
        const cx = this.viewport.clientWidth / 2;
        const cy = this.viewport.clientHeight / 2;
        const centerWorld = this.#localToWorld(cx, cy);

        this.rotation = normalized;
        this.#pinWorldPointToLocal(centerWorld.x, centerWorld.y, cx, cy);
        this.#render();
    }

    rotateBy(deltaDegrees) {
        this.setRotation(this.rotation + deltaDegrees, true);
    }

    resetView() {
        this.#updateBaseScale();
        this.#animateTo({
            zoom: 1,
            rotation: 0,
            worldCenter: { x: this.canvasWidth / 2, y: this.canvasHeight / 2 },
        });
    }

    focusOn(worldX, worldY, targetZoom = 1.6, safeRect = null) {
        const rect = safeRect ? this.#normalizeSafeRect(safeRect) : null;
        const targetScreen = rect
            ? {
                x: (rect.left + rect.right) / 2,
                y: (rect.top + rect.bottom) / 2,
            }
            : null;

        this.#animateTo({
            zoom: this.#clampZoom(targetZoom),
            rotation: this.rotation,
            worldCenter: { x: Number(worldX), y: Number(worldY) },
            targetScreen,
            duration: 280,
        });
    }

    // Smoothly fits all given world coordinates inside safeRect, accounting for current map rotation.
    fitCoordinates(points, safeRect = null) {
        if (!Array.isArray(points) || points.length === 0) {
            return false;
        }

        const valid = points.filter((p) => p && Number.isFinite(Number(p.x)) && Number.isFinite(Number(p.y)));
        if (valid.length === 0) {
            return false;
        }

        const rect = this.#normalizeSafeRect(safeRect);

        if (valid.length === 1) {
            this.focusOn(valid[0].x, valid[0].y, Math.max(this.zoom, 1.5), rect);

            return true;
        }

        const rad = (this.rotation * Math.PI) / 180;
        const cos = Math.cos(rad);
        const sin = Math.sin(rad);

        let minU = Infinity;
        let maxU = -Infinity;
        let minV = Infinity;
        let maxV = -Infinity;

        for (const p of valid) {
            const x = Number(p.x);
            const y = Number(p.y);
            const u = x * cos - y * sin;
            const v = x * sin + y * cos;

            if (u < minU) minU = u;
            if (u > maxU) maxU = u;
            if (v < minV) minV = v;
            if (v > maxV) maxV = v;
        }

        const spanU = Math.max(1, maxU - minU);
        const spanV = Math.max(1, maxV - minV);
        const midU = (minU + maxU) / 2;
        const midV = (minV + maxV) / 2;

        const worldCenterX = midU * cos + midV * sin;
        const worldCenterY = -midU * sin + midV * cos;

        const safeW = rect.right - rect.left;
        const safeH = rect.bottom - rect.top;
        const padX = Math.min(48, safeW * 0.14);
        const padY = Math.min(54, safeH * 0.18);
        const availW = Math.max(60, safeW - padX * 2);
        const availH = Math.max(60, safeH - padY * 2);

        const targetScale = Math.min(availW / spanU, availH / spanV);
        const targetZoom = this.#clampZoom(Math.min(targetScale / this.baseScale, 2.2));

        this.#animateTo({
            zoom: targetZoom,
            rotation: this.rotation,
            worldCenter: { x: worldCenterX, y: worldCenterY },
            targetScreen: {
                x: (rect.left + rect.right) / 2,
                y: (rect.top + rect.bottom) / 2,
            },
            duration: 300,
        });

        return true;
    }

    ensureVisibleInSafeRect(worldX, worldY, safeRect) {
        const rect = this.#normalizeSafeRect(safeRect);
        const screen = this.worldToScreen(Number(worldX), Number(worldY));

        const outsideSafeRect = screen.x < rect.left
            || screen.x > rect.right
            || screen.y < rect.top
            || screen.y > rect.bottom;

        if (!outsideSafeRect) {
            return false;
        }

        // Pan smoothly to the safe area center without changing zoom or rotation.
        this.#animateTo({
            zoom: this.zoom,
            rotation: this.rotation,
            worldCenter: { x: Number(worldX), y: Number(worldY) },
            targetScreen: {
                x: (rect.left + rect.right) / 2,
                y: (rect.top + rect.bottom) / 2,
            },
            duration: 280,
        });

        return true;
    }

    ensureVisibleOutsideObstacle(worldX, worldY, obstacleRect, padding = 56) {
        const safe = this.#computeSafeArea(obstacleRect, padding);

        return this.ensureVisibleInSafeRect(worldX, worldY, {
            left: safe.minX,
            right: safe.maxX,
            top: safe.minY,
            bottom: safe.maxY,
        });
    }

    #normalizeSafeRect(safeRect) {
        const width = this.viewport.clientWidth;
        const height = this.viewport.clientHeight;

        let left = Number.isFinite(safeRect?.left) ? Number(safeRect.left) : 48;
        let right = Number.isFinite(safeRect?.right) ? Number(safeRect.right) : width - 48;
        let top = Number.isFinite(safeRect?.top) ? Number(safeRect.top) : 48;
        let bottom = Number.isFinite(safeRect?.bottom) ? Number(safeRect.bottom) : height - 48;

        left = Math.max(0, Math.min(width, left));
        right = Math.max(0, Math.min(width, right));
        top = Math.max(0, Math.min(height, top));
        bottom = Math.max(0, Math.min(height, bottom));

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

    // Fallback safe-area estimator when only a single obstacle rect is supplied.
    #computeSafeArea(obstacleRect, padding = 56) {
        const width = this.viewport.clientWidth;
        const height = this.viewport.clientHeight;
        const viewportRect = this.viewport.getBoundingClientRect();

        let minX = padding;
        let maxX = width - padding;
        let minY = padding;
        let maxY = height - padding;
        let obstacle = null;

        if (obstacleRect && obstacleRect.width > 0 && obstacleRect.height > 0) {
            obstacle = {
                left: obstacleRect.left - viewportRect.left,
                right: obstacleRect.right - viewportRect.left,
                top: obstacleRect.top - viewportRect.top,
                bottom: obstacleRect.bottom - viewportRect.top,
                width: obstacleRect.width,
                height: obstacleRect.height,
            };

            const isBottomSheet = obstacle.width >= width * 0.6 && obstacle.bottom >= height - 24;

            if (isBottomSheet) {
                maxY = Math.min(maxY, obstacle.top - padding);
                if (minY > maxY) {
                    const midY = Math.max(24, obstacle.top / 2);
                    minY = midY;
                    maxY = midY;
                }
            } else if (obstacle.left < width / 2) {
                minX = Math.max(minX, obstacle.right + padding);
                if (minX > maxX) {
                    const midX = Math.min(width - 24, (obstacle.right + width) / 2);
                    minX = midX;
                    maxX = midX;
                }
            } else {
                maxX = Math.min(maxX, obstacle.left - padding);
                if (minX > maxX) {
                    const midX = Math.max(24, obstacle.left / 2);
                    minX = midX;
                    maxX = midX;
                }
            }
        }

        return {
            minX,
            maxX,
            minY,
            maxY,
            obstacle,
            center: {
                x: (minX + maxX) / 2,
                y: (minY + maxY) / 2,
            },
        };
    }

    #localToWorld(sx, sy) {
        const rad = (this.rotation * Math.PI) / 180;
        const cos = Math.cos(rad);
        const sin = Math.sin(rad);
        const dx = sx - this.tx;
        const dy = sy - this.ty;
        const scale = this.effectiveScale;

        return {
            x: (dx * cos + dy * sin) / scale,
            y: (-dx * sin + dy * cos) / scale,
        };
    }

    #pinWorldPointToLocal(wx, wy, sx, sy) {
        const rad = (this.rotation * Math.PI) / 180;
        const cos = Math.cos(rad);
        const sin = Math.sin(rad);
        const scale = this.effectiveScale;

        this.tx = sx - scale * (wx * cos - wy * sin);
        this.ty = sy - scale * (wx * sin + wy * cos);
    }

    #centerAt(wx, wy) {
        this.#pinWorldPointToLocal(
            wx,
            wy,
            this.viewport.clientWidth / 2,
            this.viewport.clientHeight / 2,
        );
    }

    #updateBaseScale() {
        const padding = this.viewport.clientWidth < 640 ? 28 : 64;
        const availableWidth = Math.max(200, this.viewport.clientWidth - padding);
        const availableHeight = Math.max(200, this.viewport.clientHeight - padding);

        this.baseScale = Math.min(
            availableWidth / this.canvasWidth,
            availableHeight / this.canvasHeight,
        );
    }

    #clampZoom(value) {
        return Math.min(this.maxZoom, Math.max(this.minZoom, Number(value)));
    }

    #normalizeDegrees(degrees) {
        const normalized = ((Number(degrees) % 360) + 360) % 360;

        return normalized === 360 ? 0 : normalized;
    }

    #animateTo({ zoom, rotation, worldCenter = null, targetScreen = null, duration = 200 }) {
        this.#cancelAnimation();

        const targetX = targetScreen ? targetScreen.x : this.viewport.clientWidth / 2;
        const targetY = targetScreen ? targetScreen.y : this.viewport.clientHeight / 2;
        const startWorldAtTarget = this.#localToWorld(targetX, targetY);
        const endWorldAtTarget = worldCenter ?? startWorldAtTarget;

        const startZoom = this.zoom;
        const startRotation = this.rotation;
        // Choose shortest angular arc so resetting 315° -> 0° rotates +45° rather than -315°.
        const rotationDelta = ((rotation - startRotation + 540) % 360) - 180;
        const startTime = performance.now();

        const step = (now) => {
            const elapsed = now - startTime;
            const t = Math.min(1, elapsed / duration);
            const eased = 1 - Math.pow(1 - t, 3);

            this.zoom = startZoom + (zoom - startZoom) * eased;
            this.rotation = this.#normalizeDegrees(startRotation + rotationDelta * eased);

            const wx = startWorldAtTarget.x + (endWorldAtTarget.x - startWorldAtTarget.x) * eased;
            const wy = startWorldAtTarget.y + (endWorldAtTarget.y - startWorldAtTarget.y) * eased;
            this.#pinWorldPointToLocal(wx, wy, targetX, targetY);
            this.#render();

            if (t < 1) {
                this.animationFrameId = requestAnimationFrame(step);
            } else {
                this.zoom = zoom;
                this.rotation = this.#normalizeDegrees(rotation);
                this.#pinWorldPointToLocal(endWorldAtTarget.x, endWorldAtTarget.y, targetX, targetY);
                this.animationFrameId = null;
                this.#render();
            }
        };

        this.animationFrameId = requestAnimationFrame(step);
    }

    #cancelAnimation() {
        if (this.animationFrameId !== null) {
            cancelAnimationFrame(this.animationFrameId);
            this.animationFrameId = null;
        }
    }

    #bindEvents() {
        this.viewport.addEventListener('contextmenu', (event) => {
            event.preventDefault();
        });

        this.viewport.addEventListener('pointerdown', (event) => {
            if (event.pointerType === 'mouse' && event.button !== 0 && event.button !== 2) {
                return;
            }

            this.#cancelAnimation();

            if (event.pointerType === 'mouse' && (event.button === 2 || (event.button === 0 && event.shiftKey))) {
                const cx = this.viewport.clientWidth / 2;
                const cy = this.viewport.clientHeight / 2;
                this.mouseRotateState = {
                    pointerId: event.pointerId,
                    startX: event.clientX,
                    startRotation: this.rotation,
                    anchorWorld: this.#localToWorld(cx, cy),
                    cx,
                    cy,
                };
                this.dragDistance = 0;
                this.lastDragExceededThreshold = false;
                this.#capturePointer(event.pointerId);
                this.viewport.classList.add('cursor-ew-resize');

                return;
            }

            this.pointers.set(event.pointerId, { x: event.clientX, y: event.clientY });

            if (this.pointers.size === 1) {
                this.dragDistance = 0;
                this.lastDragExceededThreshold = false;
                this.pinchState = null;
            } else if (this.pointers.size === 2) {
                this.#capturePointer(event.pointerId);
                this.pinchState = this.#capturePinchState();
                this.lastDragExceededThreshold = true;
            }
        });

        this.viewport.addEventListener('pointermove', (event) => {
            if (this.mouseRotateState && this.mouseRotateState.pointerId === event.pointerId) {
                const dx = event.clientX - this.mouseRotateState.startX;
                this.dragDistance = Math.abs(dx);
                if (this.dragDistance > 3) {
                    this.lastDragExceededThreshold = true;
                }

                this.rotation = this.#normalizeDegrees(this.mouseRotateState.startRotation + dx * 0.45);
                this.#pinWorldPointToLocal(
                    this.mouseRotateState.anchorWorld.x,
                    this.mouseRotateState.anchorWorld.y,
                    this.mouseRotateState.cx,
                    this.mouseRotateState.cy,
                );
                this.#render();

                return;
            }

            if (!this.pointers.has(event.pointerId)) {
                return;
            }

            const previous = this.pointers.get(event.pointerId);
            const current = { x: event.clientX, y: event.clientY };
            this.pointers.set(event.pointerId, current);

            if (this.pointers.size === 1) {
                const dx = current.x - previous.x;
                const dy = current.y - previous.y;
                this.dragDistance += Math.hypot(dx, dy);

                // Defer pointer capture until drag threshold so clicks on child pins/polygons still fire.
                if (this.dragDistance > 4) {
                    this.lastDragExceededThreshold = true;
                    this.#capturePointer(event.pointerId);
                }

                this.tx += dx;
                this.ty += dy;
                this.#render();
            } else if (this.pointers.size === 2 && this.pinchState) {
                const p1 = this.pointers.get(this.pinchState.id1);
                const p2 = this.pointers.get(this.pinchState.id2);

                if (!p1 || !p2) {
                    this.pinchState = this.#capturePinchState();

                    return;
                }

                const distance = Math.hypot(p2.x - p1.x, p2.y - p1.y);
                const angle = Math.atan2(p2.y - p1.y, p2.x - p1.x);
                const deltaDeg = ((angle - this.pinchState.initialAngle) * 180) / Math.PI;
                const rect = this.viewport.getBoundingClientRect();
                const midX = (p1.x + p2.x) / 2 - rect.left;
                const midY = (p1.y + p2.y) / 2 - rect.top;

                if (this.pinchState.initialDistance > 0) {
                    this.zoom = this.#clampZoom(
                        this.pinchState.initialZoom * (distance / this.pinchState.initialDistance),
                    );
                    this.rotation = this.#normalizeDegrees(this.pinchState.initialRotation + deltaDeg);
                    this.#pinWorldPointToLocal(
                        this.pinchState.anchorWorld.x,
                        this.pinchState.anchorWorld.y,
                        midX,
                        midY,
                    );
                    this.#render();
                }
            }
        });

        const releasePointer = (event) => {
            if (this.mouseRotateState && this.mouseRotateState.pointerId === event.pointerId) {
                this.mouseRotateState = null;
                this.capturedPointers.delete(event.pointerId);
                this.viewport.classList.remove('cursor-ew-resize');

                return;
            }

            this.pointers.delete(event.pointerId);
            this.capturedPointers.delete(event.pointerId);

            if (this.pointers.size === 2) {
                this.pinchState = this.#capturePinchState();
            } else {
                this.pinchState = null;
            }
        };

        this.viewport.addEventListener('pointerup', releasePointer);
        this.viewport.addEventListener('pointercancel', releasePointer);

        this.viewport.addEventListener(
            'wheel',
            (event) => {
                event.preventDefault();
                const rect = this.viewport.getBoundingClientRect();
                const factor = Math.exp(-event.deltaY * 0.0016);

                this.setZoom(this.zoom * factor, {
                    x: event.clientX - rect.left,
                    y: event.clientY - rect.top,
                });
            },
            { passive: false },
        );

        const resizeObserver = new ResizeObserver(() => {
            const cx = this.viewport.clientWidth / 2;
            const cy = this.viewport.clientHeight / 2;
            const centerWorld = this.#localToWorld(cx, cy);

            this.#updateBaseScale();
            this.#pinWorldPointToLocal(centerWorld.x, centerWorld.y, cx, cy);
            this.#render();
        });

        resizeObserver.observe(this.viewport);
    }

    #capturePointer(pointerId) {
        if (this.capturedPointers.has(pointerId)) {
            return;
        }

        try {
            this.viewport.setPointerCapture(pointerId);
            this.capturedPointers.add(pointerId);
        } catch {
            // Ignore when pointer is no longer active.
        }
    }

    #capturePinchState() {
        const [[id1, p1], [id2, p2]] = Array.from(this.pointers.entries());
        const rect = this.viewport.getBoundingClientRect();
        const midX = (p1.x + p2.x) / 2 - rect.left;
        const midY = (p1.y + p2.y) / 2 - rect.top;

        return {
            id1,
            id2,
            initialDistance: Math.hypot(p2.x - p1.x, p2.y - p1.y),
            initialAngle: Math.atan2(p2.y - p1.y, p2.x - p1.x),
            initialZoom: this.zoom,
            initialRotation: this.rotation,
            anchorWorld: this.#localToWorld(midX, midY),
        };
    }

    #render() {
        const scale = this.effectiveScale;
        this.stage.style.transform = `translate(${this.tx}px, ${this.ty}px) rotate(${this.rotation}deg) scale(${scale})`;

        const state = this.getState();
        this.listeners.forEach((listener) => listener(state));
        this.viewport.dispatchEvent(new CustomEvent('map:transform', { detail: state }));
    }
}

async function copyTextToClipboard(text) {
    if (navigator.clipboard && window.isSecureContext) {
        await navigator.clipboard.writeText(text);

        return;
    }

    const textarea = document.createElement('textarea');
    textarea.value = text;
    textarea.style.position = 'fixed';
    textarea.style.opacity = '0';
    document.body.appendChild(textarea);
    textarea.select();
    document.execCommand('copy');
    textarea.remove();
}

window.MapViewport = MapViewport;

document.addEventListener('DOMContentLoaded', () => {
    const viewportEl = document.getElementById('map-viewport');
    const stageEl = document.getElementById('map-stage');

    if (!viewportEl || !stageEl) {
        return;
    }

    const canvasWidth = Number(viewportEl.dataset.canvasWidth || 1000);
    const canvasHeight = Number(viewportEl.dataset.canvasHeight || 700);

    const mapViewport = new MapViewport({
        viewport: viewportEl,
        stage: stageEl,
        canvasWidth,
        canvasHeight,
        minZoom: 0.6,
        maxZoom: 4.0,
    });

    window.jantiMapViewport = mapViewport;

    const zoomLevelEl = document.getElementById('zoom-level');
    const rotationSlider = document.getElementById('rotation-slider');
    const rotationValueEl = document.getElementById('rotation-value');
    const compassNeedle = document.getElementById('compass-needle');
    const compassDegreeEl = document.getElementById('compass-degree');

    mapViewport.onTransformChange(({ zoom, rotation }) => {
        const roundedZoom = Math.round(zoom * 100);
        const roundedDeg = Math.round(rotation) % 360;

        if (zoomLevelEl) {
            zoomLevelEl.textContent = `${roundedZoom}%`;
        }
        if (rotationSlider && document.activeElement !== rotationSlider) {
            rotationSlider.value = String(roundedDeg);
        }
        if (rotationValueEl) {
            rotationValueEl.textContent = `${roundedDeg}°`;
        }
        if (compassNeedle) {
            compassNeedle.style.transform = `rotate(${rotation}deg)`;
        }
        if (compassDegreeEl) {
            compassDegreeEl.textContent = `${roundedDeg}°`;
        }
    });

    document.getElementById('btn-zoom-in')?.addEventListener('click', () => mapViewport.zoomIn());
    document.getElementById('btn-zoom-out')?.addEventListener('click', () => mapViewport.zoomOut());
    document.getElementById('btn-reset-view')?.addEventListener('click', () => mapViewport.resetView());
    document.getElementById('btn-compass')?.addEventListener('click', () => mapViewport.resetView());
    document.getElementById('btn-rotate-left')?.addEventListener('click', () => mapViewport.rotateBy(-45));
    document.getElementById('btn-rotate-right')?.addEventListener('click', () => mapViewport.rotateBy(45));

    rotationSlider?.addEventListener('input', (event) => {
        mapViewport.setRotation(Number(event.target.value), false);
    });

    const menuBtn = document.getElementById('btn-map-menu');
    const menuPopover = document.getElementById('map-menu-popover');

    const closeMenu = () => {
        if (!menuPopover || menuPopover.classList.contains('hidden')) {
            return;
        }
        menuPopover.classList.add('hidden');
        menuBtn?.setAttribute('aria-expanded', 'false');
    };

    const toggleMenu = () => {
        if (!menuPopover) {
            return;
        }
        const willOpen = menuPopover.classList.contains('hidden');
        menuPopover.classList.toggle('hidden', !willOpen);
        menuBtn?.setAttribute('aria-expanded', String(willOpen));

        if (willOpen) {
            window.jantiMapSearch?.closeDropdown();
        }
    };

    menuBtn?.addEventListener('click', (event) => {
        event.stopPropagation();
        toggleMenu();
    });

    document.addEventListener('click', (event) => {
        if (!menuPopover || menuPopover.classList.contains('hidden')) {
            return;
        }
        if (!menuPopover.contains(event.target) && !menuBtn?.contains(event.target)) {
            closeMenu();
        }
    });

    document.addEventListener('keydown', (event) => {
        if (event.key === 'Escape' && menuPopover && !menuPopover.classList.contains('hidden')) {
            event.stopImmediatePropagation();
            closeMenu();
        }
    });

    const coordToggleBtn = document.getElementById('btn-coord-mode');
    const coordModePill = document.getElementById('coord-mode-pill');
    const coordOffBtn = document.getElementById('btn-coord-off');
    const coordReadout = document.getElementById('coord-readout');
    const coordXyEl = document.getElementById('coord-xy');
    const coordToast = document.getElementById('coord-copied-toast');

    let coordModeEnabled = false;
    let toastTimer = null;

    const setCoordMode = (enabled) => {
        coordModeEnabled = enabled;
        viewportEl.dataset.coordMode = enabled ? 'on' : 'off';
        coordToggleBtn?.setAttribute('aria-pressed', String(enabled));
        coordToggleBtn?.setAttribute('aria-checked', String(enabled));

        if (coordModePill) {
            coordModePill.textContent = enabled ? 'ON' : 'OFF';
            coordModePill.classList.toggle('bg-[#0284C7]', enabled);
            coordModePill.classList.toggle('dark:bg-[#38BDF8]', enabled);
            coordModePill.classList.toggle('text-white', enabled);
            coordModePill.classList.toggle('dark:text-[#082F49]', enabled);
            coordModePill.classList.toggle('bg-slate-200', !enabled);
            coordModePill.classList.toggle('dark:bg-white/15', !enabled);
            coordModePill.classList.toggle('text-[#6E6E73]', !enabled);
            coordModePill.classList.toggle('dark:text-[#98989D]', !enabled);
        }

        viewportEl.classList.toggle('cursor-crosshair', enabled);
        viewportEl.classList.toggle('cursor-grab', !enabled);
        viewportEl.classList.toggle('active:cursor-grabbing', !enabled);
        coordReadout?.classList.toggle('hidden', !enabled);
        coordReadout?.classList.toggle('flex', enabled);
    };

    coordToggleBtn?.addEventListener('click', () => {
        setCoordMode(!coordModeEnabled);
        closeMenu();
    });

    coordOffBtn?.addEventListener('click', () => setCoordMode(false));

    const formatWorldCoord = (clientX, clientY) => {
        const world = mapViewport.screenToWorld(clientX, clientY);
        const x = Math.round(world.x);
        const y = Math.round(world.y);
        const inside = x >= 0 && x <= canvasWidth && y >= 0 && y <= canvasHeight;

        return { x, y, inside };
    };

    viewportEl.addEventListener('pointermove', (event) => {
        if (!coordModeEnabled || !coordXyEl) {
            return;
        }

        const { x, y, inside } = formatWorldCoord(event.clientX, event.clientY);
        coordXyEl.textContent = `${x}, ${y}`;
        coordXyEl.classList.toggle('text-amber-500', !inside);
        coordXyEl.classList.toggle('text-[#0284C7]', inside);
        coordXyEl.classList.toggle('dark:text-[#38BDF8]', inside);
    });

    viewportEl.addEventListener('click', async (event) => {
        if (!coordModeEnabled || mapViewport.wasRecentlyDragged()) {
            return;
        }

        const { x, y } = formatWorldCoord(event.clientX, event.clientY);
        const formatted = `${x}, ${y}`;

        if (coordXyEl) {
            coordXyEl.textContent = formatted;
        }

        try {
            await copyTextToClipboard(formatted);
            if (coordToast) {
                coordToast.textContent = `Tersalin: ${formatted}`;
                coordToast.classList.remove('hidden');
                clearTimeout(toastTimer);
                toastTimer = setTimeout(() => coordToast.classList.add('hidden'), 1800);
            }
        } catch {
            // Clipboard permission denied; coordinate remains visible in the readout.
        }
    });
});

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0, maximum-scale=1.0, user-scalable=no">
    <title>Denah Interaktif Janti Park Klaten</title>

    @if (file_exists(public_path('build/manifest.json')) || file_exists(public_path('hot')))
        @vite(['resources/css/app.css'])
    @else
        <script src="https://cdn.tailwindcss.com"></script>
    @endif

    <style>
        .map-viewport-bg {
            background-color: #e9f2ec;
            background-image: radial-gradient(rgba(15, 76, 49, 0.12) 1px, transparent 1px);
            background-size: 22px 22px;
        }

        #map-viewport {
            touch-action: none;
        }

        #map-stage {
            position: absolute;
            top: 0;
            left: 0;
            transform-origin: 0 0;
            will-change: transform;
        }

        input[type="range"].map-rotation-slider::-webkit-slider-thumb {
            appearance: none;
            width: 14px;
            height: 14px;
            border-radius: 9999px;
            background: #059669;
            border: 2px solid #ffffff;
            box-shadow: 0 1px 4px rgba(0, 0, 0, 0.25);
            cursor: pointer;
        }
    </style>
</head>
<body class="h-screen w-screen overflow-hidden select-none antialiased text-slate-800 bg-[#e9f2ec]">
    <main class="relative h-screen w-screen overflow-hidden">
        <div
            id="map-viewport"
            data-canvas-width="{{ $canvasWidth }}"
            data-canvas-height="{{ $canvasHeight }}"
            class="map-viewport-bg absolute inset-0 overflow-hidden cursor-grab active:cursor-grabbing"
        >
            <div
                id="map-stage"
                style="width: {{ $canvasWidth }}px; height: {{ $canvasHeight }}px;"
            >
                <svg
                    id="map-svg"
                    viewBox="0 0 {{ $canvasWidth }} {{ $canvasHeight }}"
                    width="{{ $canvasWidth }}"
                    height="{{ $canvasHeight }}"
                    class="block rounded-2xl shadow-[0_20px_60px_rgba(15,61,40,0.16)]"
                >
                    @if ($mapAssetUrl)
                        <image
                            href="{{ $mapAssetUrl }}"
                            x="0"
                            y="0"
                            width="{{ $canvasWidth }}"
                            height="{{ $canvasHeight }}"
                            preserveAspectRatio="none"
                        />
                    @else
                        <g id="map-placeholder-layer">
                            <rect x="0" y="0" width="1000" height="700" rx="24" fill="#edf7ef" />
                            <rect x="24" y="24" width="952" height="652" rx="20" fill="#dff0e3" stroke="#86c59a" stroke-width="2.5" />

                            <rect x="60" y="65" width="245" height="165" rx="18" fill="#d0ead6" stroke="#9ad0a9" stroke-width="1.5" />
                            <rect x="470" y="65" width="260" height="110" rx="16" fill="#d7eedc" stroke="#9ad0a9" stroke-width="1.5" />
                            <rect x="770" y="185" width="180" height="140" rx="16" fill="#d7eedc" stroke="#9ad0a9" stroke-width="1.5" />

                            <rect x="550" y="405" width="145" height="98" rx="22" fill="#bae6fd" stroke="#38bdf8" stroke-width="2.5" />
                            <path d="M575 445 Q595 436 615 445 T655 445" fill="none" stroke="#7dd3fc" stroke-width="2" stroke-linecap="round" />
                            <path d="M575 468 Q595 459 615 468 T655 468" fill="none" stroke="#7dd3fc" stroke-width="2" stroke-linecap="round" />

                            <rect x="705" y="472" width="122" height="86" rx="26" fill="#bae6fd" stroke="#38bdf8" stroke-width="2.5" />
                            <path d="M730 510 Q748 502 766 510 T802 510" fill="none" stroke="#7dd3fc" stroke-width="2" stroke-linecap="round" />

                            <rect x="415" y="592" width="215" height="68" rx="12" fill="#e2e8f0" stroke="#cbd5e1" stroke-width="1.5" />

                            <g fill="none" stroke="#94a3b8" stroke-width="3" stroke-dasharray="8 7" stroke-linecap="round" stroke-linejoin="round" opacity="0.8">
                                <polyline points="500,585 480,515 295,515 265,415 365,315 255,225 155,145" />
                                <polyline points="480,515 490,410 560,295 600,185 755,265 755,405 720,520 615,450 480,515" />
                                <line x1="265" y1="415" x2="490" y2="410" />
                                <line x1="365" y1="315" x2="490" y2="410" />
                                <line x1="365" y1="315" x2="560" y2="295" />
                                <line x1="490" y1="410" x2="615" y2="450" />
                                <line x1="560" y1="295" x2="755" y2="265" />
                                <line x1="615" y1="450" x2="755" y2="405" />
                            </g>

                            <text
                                x="500"
                                y="688"
                                text-anchor="middle"
                                fill="#64748b"
                                font-size="12"
                                font-family="ui-sans-serif, system-ui, sans-serif"
                                letter-spacing="0.02em"
                            >
                                Placeholder Denah 1000x700 — ganti di public/assets/map/
                            </text>
                        </g>
                    @endif

                    <g id="map-zones-layer"></g>
                    <g id="map-route-layer"></g>
                </svg>
            </div>

            <div id="map-pins-overlay" class="pointer-events-none absolute inset-0 overflow-hidden"></div>
        </div>

        <header class="pointer-events-auto fixed top-4 left-4 z-20 flex items-center gap-3 rounded-2xl border border-emerald-950/10 bg-white/90 px-4 py-2.5 shadow-lg backdrop-blur-md">
            @if ($logoAssetUrl)
                <img
                    src="{{ $logoAssetUrl }}"
                    alt="Logo Janti Park Klaten"
                    class="h-9 w-auto max-w-[140px] object-contain"
                />
                <div class="hidden sm:block border-l border-slate-200 pl-3">
                    <h1 class="text-sm font-semibold leading-tight text-slate-900">Denah Interaktif Janti Park</h1>
                    <p class="text-xs text-slate-500">Klaten, Jawa Tengah</p>
                </div>
            @else
                <div class="flex h-9 w-9 shrink-0 items-center justify-center rounded-xl bg-emerald-600 text-white shadow-sm">
                    <svg class="h-5 w-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M9 20l-5.447-2.724A1 1 0 013 16.382V5.618a1 1 0 011.447-.894L9 7m0 13l6-3m-6 3V7m6 10l5.447 2.724A1 1 0 0021 18.382V7.618a1 1 0 00-.553-.894L15 4m0 13V4m0 0L9 7" />
                    </svg>
                </div>
                <div>
                    <h1 class="text-sm font-semibold leading-tight text-slate-900">Denah Interaktif Janti Park</h1>
                    <p class="text-xs text-slate-500">Klaten, Jawa Tengah</p>
                </div>
            @endif
        </header>

        <div class="pointer-events-auto fixed top-4 right-4 z-20 flex flex-col items-center gap-1.5">
            <button
                id="btn-compass"
                type="button"
                title="Klik untuk reset posisi, zoom, dan rotasi"
                class="group flex h-12 w-12 items-center justify-center rounded-full border border-emerald-950/10 bg-white/90 shadow-lg backdrop-blur-md transition hover:scale-105 hover:bg-white active:scale-95"
            >
                <svg
                    id="compass-needle"
                    class="h-7 w-7 transition-transform duration-75"
                    viewBox="0 0 32 32"
                    fill="none"
                >
                    <circle cx="16" cy="16" r="14" stroke="#cbd5e1" stroke-width="1.5" />
                    <polygon points="16,4 20,16 16,14 12,16" fill="#dc2626" />
                    <polygon points="16,28 12,16 16,18 20,16" fill="#475569" />
                    <circle cx="16" cy="16" r="2" fill="#ffffff" stroke="#334155" stroke-width="1.2" />
                </svg>
            </button>
            <span
                id="compass-degree"
                class="rounded-full border border-emerald-950/10 bg-white/90 px-2 py-0.5 text-[11px] font-semibold tabular-nums text-slate-600 shadow-sm backdrop-blur-md"
            >
                0°
            </span>
        </div>

        <aside class="pointer-events-auto fixed right-4 bottom-4 z-20 flex flex-col items-end gap-2.5">
            <div class="flex flex-col items-center overflow-hidden rounded-2xl border border-emerald-950/10 bg-white/90 shadow-lg backdrop-blur-md">
                <button
                    id="btn-zoom-in"
                    type="button"
                    aria-label="Perbesar peta"
                    class="flex h-10 w-10 items-center justify-center text-lg font-semibold text-slate-700 transition hover:bg-emerald-50 hover:text-emerald-700 active:bg-emerald-100"
                >
                    +
                </button>
                <div
                    id="zoom-level"
                    class="w-full border-y border-slate-200/80 py-1 text-center text-[11px] font-semibold tabular-nums text-slate-600"
                >
                    100%
                </div>
                <button
                    id="btn-zoom-out"
                    type="button"
                    aria-label="Perkecil peta"
                    class="flex h-10 w-10 items-center justify-center text-lg font-semibold text-slate-700 transition hover:bg-emerald-50 hover:text-emerald-700 active:bg-emerald-100"
                >
                    &minus;
                </button>
            </div>

            <div class="flex items-center gap-2 rounded-2xl border border-emerald-950/10 bg-white/90 px-3 py-2 shadow-lg backdrop-blur-md">
                <button
                    id="btn-rotate-left"
                    type="button"
                    title="Putar -45 derajat"
                    class="rounded-lg border border-slate-200 bg-slate-50 px-2 py-1 text-xs font-semibold text-slate-700 transition hover:border-emerald-300 hover:bg-emerald-50 hover:text-emerald-700"
                >
                    -45°
                </button>

                <div class="flex items-center gap-2">
                    <input
                        id="rotation-slider"
                        type="range"
                        min="0"
                        max="360"
                        value="0"
                        aria-label="Rotasi peta dalam derajat"
                        class="map-rotation-slider h-1.5 w-24 sm:w-28 cursor-pointer appearance-none rounded-full bg-slate-200 accent-emerald-600"
                    />
                    <span
                        id="rotation-value"
                        class="w-9 text-right text-xs font-semibold tabular-nums text-slate-600"
                    >
                        0°
                    </span>
                </div>

                <button
                    id="btn-rotate-right"
                    type="button"
                    title="Putar +45 derajat"
                    class="rounded-lg border border-slate-200 bg-slate-50 px-2 py-1 text-xs font-semibold text-slate-700 transition hover:border-emerald-300 hover:bg-emerald-50 hover:text-emerald-700"
                >
                    +45°
                </button>

                <button
                    id="btn-reset-view"
                    type="button"
                    title="Reset tampilan ke tengah, zoom 1x, rotasi 0°"
                    class="ml-0.5 rounded-lg bg-slate-800 px-2.5 py-1 text-xs font-semibold text-white transition hover:bg-emerald-700 active:scale-95"
                >
                    Reset
                </button>
            </div>
        </aside>

        <div class="pointer-events-auto fixed bottom-4 left-4 z-20 flex flex-col items-start gap-2">
            <div
                id="coord-copied-toast"
                class="hidden rounded-xl bg-slate-900/90 px-3 py-1.5 text-xs font-medium text-white shadow-lg"
            ></div>

            <div class="flex items-center gap-2">
                <button
                    id="btn-coord-mode"
                    type="button"
                    aria-pressed="false"
                    class="flex items-center gap-1.5 rounded-xl border border-emerald-950/10 bg-white/90 px-3 py-2 text-xs font-semibold text-slate-700 shadow-lg backdrop-blur-md transition hover:bg-white"
                >
                    <svg class="h-3.5 w-3.5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                        <circle cx="12" cy="12" r="3" />
                        <path stroke-linecap="round" d="M12 2v4m0 12v4M2 12h4m12 0h4" />
                    </svg>
                    <span>Koordinat</span>
                </button>

                <div
                    id="coord-readout"
                    class="hidden items-center gap-1.5 rounded-xl border border-emerald-950/10 bg-white/95 px-3 py-2 text-xs shadow-lg backdrop-blur-md"
                >
                    <span class="text-slate-400">XY:</span>
                    <span id="coord-xy" class="font-mono font-semibold tabular-nums text-emerald-700">0, 0</span>
                    <span class="hidden sm:inline text-[11px] text-slate-400">• klik salin</span>
                </div>
            </div>
        </div>
    </main>

    <script defer src="{{ asset('js/map-viewport.js') }}"></script>
</body>
</html>

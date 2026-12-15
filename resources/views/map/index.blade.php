<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0, maximum-scale=1.0, user-scalable=no">
    <title>Denah Interaktif Janti Park Klaten</title>

    @if (file_exists(public_path('build/manifest.json')) || file_exists(public_path('hot')))
        @vite(['resources/css/app.css'])
    @else
        <script src="https://cdn.jsdelivr.net/npm/@tailwindcss/browser@4"></script>
    @endif

    <style>
        @layer theme, base, components, utilities;

        :root {
            --jp-accent: #0284C7;
            --jp-accent-hover: #0369A1;
            --jp-yellow: #FACC15;
            --jp-canvas-bg: #F2F2F7;
            --jp-text-primary: #1D1D1F;
            --jp-text-secondary: #6E6E73;
            --jp-glass-bg: rgba(255, 255, 255, 0.78);
            --jp-glass-border: rgba(15, 23, 42, 0.08);
            --jp-glass-shadow: 0 10px 30px rgba(15, 23, 42, 0.10);
        }

        @media (prefers-color-scheme: dark) {
            :root {
                --jp-accent: #38BDF8;
                --jp-accent-hover: #0EA5E9;
                --jp-canvas-bg: #0D0F12;
                --jp-text-primary: #F5F5F7;
                --jp-text-secondary: #98989D;
                --jp-glass-bg: rgba(28, 28, 30, 0.78);
                --jp-glass-border: rgba(255, 255, 255, 0.12);
                --jp-glass-shadow: 0 12px 36px rgba(0, 0, 0, 0.45);
            }
        }

        @layer base {
            button:not(:disabled),
            [role="button"]:not([aria-disabled="true"]) {
                cursor: pointer;
            }
        }

        @layer components {
            .glass-surface {
                background: var(--jp-glass-bg);
                backdrop-filter: blur(18px) saturate(180%);
                -webkit-backdrop-filter: blur(18px) saturate(180%);
                border: 1px solid var(--jp-glass-border);
                box-shadow: var(--jp-glass-shadow);
            }

            .map-viewport-bg {
                background-color: var(--jp-canvas-bg);
                background-image: radial-gradient(rgba(15, 23, 42, 0.08) 1px, transparent 1px);
                background-size: 22px 22px;
            }

            @media (prefers-color-scheme: dark) {
                .map-viewport-bg {
                    background-image: radial-gradient(rgba(255, 255, 255, 0.08) 1px, transparent 1px);
                }
            }
        }

        @media (prefers-color-scheme: dark) {
            #map-svg {
                filter: brightness(0.88) contrast(1.03);
            }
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
            background: var(--jp-accent);
            border: 2px solid #ffffff;
            box-shadow: 0 1px 4px rgba(0, 0, 0, 0.25);
            cursor: pointer;
        }

        @keyframes origin-pulse {
            0% {
                transform: scale(0.75);
                opacity: 0.8;
            }
            100% {
                transform: scale(2.1);
                opacity: 0;
            }
        }

        .user-origin-pulse {
            animation: origin-pulse 2s cubic-bezier(0.2, 0.7, 0.4, 1) infinite;
        }

        @keyframes route-flow {
            from {
                stroke-dashoffset: 40;
            }
            to {
                stroke-dashoffset: 0;
            }
        }

        .map-route-animated {
            animation: route-flow 1.2s linear infinite;
        }

        .map-pin-item {
            transition: opacity 180ms ease;
            will-change: transform;
        }

        .pin-teardrop-body {
            transform-origin: 50% 100%;
            filter: drop-shadow(0 2px 4px rgba(15, 23, 42, 0.28));
            transition: transform 150ms ease, scale 150ms ease, filter 150ms ease;
        }

        .pin-icon-white {
            filter: brightness(0) invert(1);
        }

        .chip-icon {
            display: inline-block;
            background-color: currentColor;
            -webkit-mask-size: contain;
            mask-size: contain;
            -webkit-mask-repeat: no-repeat;
            mask-repeat: no-repeat;
            -webkit-mask-position: center;
            mask-position: center;
        }

        .map-spot-label {
            font-size: 11.5px;
            font-weight: 600;
            line-height: 1.15;
            white-space: nowrap;
            letter-spacing: -0.01em;
            text-shadow:
                -1.5px -1.5px 0 #ffffff,
                 1.5px -1.5px 0 #ffffff,
                -1.5px  1.5px 0 #ffffff,
                 1.5px  1.5px 0 #ffffff,
                 0      0     4px rgba(255, 255, 255, 0.95);
            transition: opacity 140ms ease;
            will-change: transform;
        }

        @media (prefers-color-scheme: dark) {
            .map-spot-label {
                color: #F5F5F7 !important;
                text-shadow:
                    -1.5px -1.5px 0 rgba(13, 15, 18, 0.92),
                     1.5px -1.5px 0 rgba(13, 15, 18, 0.92),
                    -1.5px  1.5px 0 rgba(13, 15, 18, 0.92),
                     1.5px  1.5px 0 rgba(13, 15, 18, 0.92),
                     0      1px  5px rgba(0, 0, 0, 0.88);
            }
        }

        #visitor-origin-marker {
            will-change: transform;
        }

        .map-zone-polygon {
            transition: opacity 180ms ease;
        }

        .no-scrollbar::-webkit-scrollbar {
            display: none;
        }

        .no-scrollbar {
            -ms-overflow-style: none;
            scrollbar-width: none;
        }

        @media (max-width: 767px) {
            #spot-detail-panel.sheet-snapping {
                transition: height 260ms cubic-bezier(0.22, 1, 0.36, 1), transform 260ms cubic-bezier(0.22, 1, 0.36, 1);
            }

            #sheet-drag-area {
                touch-action: none;
            }
        }
    </style>
</head>
<body class="h-screen w-screen overflow-hidden select-none antialiased bg-[#F2F2F7] text-[#1D1D1F] dark:bg-[#0D0F12] dark:text-[#F5F5F7]">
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
                    class="block rounded-3xl shadow-[0_20px_60px_rgba(15,23,42,0.16)] dark:shadow-[0_20px_60px_rgba(0,0,0,0.55)]"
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
                            <rect x="0" y="0" width="1000" height="700" rx="22" fill="#f3f6f1" />

                            <polygon
                                points="40,44 218,74 300,190 236,314 338,464 442,534 652,584 832,582 824,478 932,494 958,672 296,626 322,542 142,300 176,174"
                                fill="#eae4d7"
                                stroke="#cfc8b8"
                                stroke-width="2"
                                stroke-linejoin="round"
                            />

                            <g stroke="#d9d2c3" stroke-width="1.5" opacity="0.85">
                                <line x1="360" y1="600" x2="360" y2="620" />
                                <line x1="395" y1="603" x2="395" y2="623" />
                                <line x1="430" y1="606" x2="430" y2="626" />
                                <line x1="465" y1="609" x2="465" y2="629" />
                                <line x1="560" y1="616" x2="560" y2="636" />
                                <line x1="595" y1="619" x2="595" y2="639" />
                                <line x1="860" y1="530" x2="884" y2="530" />
                                <line x1="864" y1="565" x2="888" y2="565" />
                                <line x1="868" y1="600" x2="892" y2="600" />
                            </g>

                            <polygon
                                points="164,90 250,48 346,32 512,44 528,118 468,248 548,260 568,354 630,392 694,458 824,472 832,588 648,584 440,566 392,478 236,348 258,218 286,164 166,144"
                                fill="#d6edd8"
                                stroke="#8cc494"
                                stroke-width="2.4"
                                stroke-linejoin="round"
                            />

                            <path
                                d="M166,92 C194,64 240,54 276,68 C292,102 292,138 274,164 C236,162 188,154 164,132 Z"
                                fill="#a9d9ae"
                                stroke="#7ab882"
                                stroke-width="1.6"
                            />

                            <rect x="276" y="42" width="76" height="48" rx="14" fill="#c3e5c4" stroke="#8dc493" stroke-width="1.5" />

                            <rect x="358" y="68" width="110" height="34" rx="8" fill="#dfd5e8" stroke="#c0b1cf" stroke-width="1.5" />
                            <rect x="266" y="208" width="28" height="32" rx="6" fill="#dfd5e8" stroke="#c0b1cf" stroke-width="1.4" />
                            <rect x="298" y="216" width="28" height="32" rx="6" fill="#dfd5e8" stroke="#c0b1cf" stroke-width="1.4" />
                            <rect x="256" y="242" width="38" height="32" rx="7" fill="#f3d8bc" stroke="#d8ab7e" stroke-width="1.5" />
                            <rect x="238" y="282" width="36" height="32" rx="7" fill="#ece6da" stroke="#c9c1b0" stroke-width="1.5" />
                            <rect x="254" y="346" width="46" height="28" rx="6" transform="rotate(28 277 360)" fill="#dfd5e8" stroke="#c0b1cf" stroke-width="1.4" />
                            <rect x="308" y="392" width="52" height="26" rx="6" transform="rotate(24 334 405)" fill="#dfd5e8" stroke="#c0b1cf" stroke-width="1.4" />
                            <rect x="424" y="224" width="36" height="32" rx="7" fill="#dfd5e8" stroke="#c0b1cf" stroke-width="1.4" />

                            <rect x="526" y="360" width="54" height="38" rx="10" fill="#f5dfc5" stroke="#d8b48c" stroke-width="1.5" />
                            <rect x="514" y="404" width="44" height="34" rx="8" fill="#e2e8f0" stroke="#94a3b8" stroke-width="1.5" />
                            <rect x="554" y="428" width="36" height="32" rx="8" fill="#f3d8bc" stroke="#d8ab7e" stroke-width="1.5" />
                            <rect x="616" y="520" width="40" height="36" rx="8" fill="#f3d8bc" stroke="#d8ab7e" stroke-width="1.5" />

                            <rect x="400" y="432" width="34" height="24" rx="5" fill="#dfd5e8" stroke="#c0b1cf" stroke-width="1.4" />
                            <rect x="438" y="434" width="30" height="24" rx="5" fill="#f4d8c8" stroke="#d4aa94" stroke-width="1.4" />
                            <rect x="444" y="518" width="64" height="18" rx="5" fill="#dfd5e8" stroke="#c0b1cf" stroke-width="1.4" />
                            <rect x="442" y="544" width="68" height="22" rx="5" fill="#dfd5e8" stroke="#c0b1cf" stroke-width="1.4" />
                            <rect x="516" y="484" width="20" height="42" rx="5" fill="#dfd5e8" stroke="#c0b1cf" stroke-width="1.4" />
                            <rect x="536" y="460" width="46" height="18" rx="5" fill="#dfd5e8" stroke="#c0b1cf" stroke-width="1.4" />
                            <rect x="598" y="516" width="20" height="48" rx="5" fill="#dfd5e8" stroke="#c0b1cf" stroke-width="1.4" />

                            <rect x="694" y="482" width="106" height="18" rx="5" fill="#dfd5e8" stroke="#c0b1cf" stroke-width="1.4" />
                            <rect x="684" y="570" width="114" height="18" rx="5" fill="#dfd5e8" stroke="#c0b1cf" stroke-width="1.4" />

                            <rect x="364" y="110" width="84" height="60" rx="12" transform="rotate(14 406 140)" fill="#a5defa" stroke="#53b3e3" stroke-width="2" />
                            <rect x="454" y="132" width="54" height="82" rx="12" transform="rotate(16 481 173)" fill="#a5defa" stroke="#53b3e3" stroke-width="2" />

                            <path
                                d="M294,306 C322,286 382,292 436,296 C474,300 492,326 486,364 C480,398 446,416 394,412 C340,408 292,374 286,340 C282,324 286,312 294,306 Z"
                                fill="#a5defa"
                                stroke="#53b3e3"
                                stroke-width="2.2"
                            />
                            <path
                                d="M324,332 C346,324 388,326 426,334 C446,338 454,354 446,374 C434,388 394,390 354,378 C326,368 314,344 324,332 Z"
                                fill="#cde8ce"
                                stroke="#8cc494"
                                stroke-width="1.6"
                            />
                            <rect x="380" y="330" width="26" height="62" rx="5" fill="#e5d5bc" stroke="#c4ad8b" stroke-width="1.4" />

                            <rect x="448" y="460" width="68" height="54" rx="12" fill="#a5defa" stroke="#53b3e3" stroke-width="2" />
                            <path d="M462 482 Q474 476 486 482 T506 482" fill="none" stroke="#6ec5ef" stroke-width="1.8" stroke-linecap="round" />

                            <path
                                d="M540,480 L592,482 C598,510 594,540 578,554 C558,564 538,546 536,518 Z"
                                fill="#bdd2ec"
                                stroke="#7298c9"
                                stroke-width="2"
                            />

                            <ellipse cx="644" cy="476" rx="22" ry="14" fill="#9de5da" stroke="#45b5a6" stroke-width="1.8" />

                            <rect x="686" y="504" width="116" height="60" rx="10" fill="#9ad8fa" stroke="#45a8e0" stroke-width="2.4" />
                            <line x1="696" y1="520" x2="792" y2="520" stroke="#74c6f2" stroke-width="1.4" stroke-dasharray="6 5" />
                            <line x1="696" y1="534" x2="792" y2="534" stroke="#74c6f2" stroke-width="1.4" stroke-dasharray="6 5" />
                            <line x1="696" y1="548" x2="792" y2="548" stroke="#74c6f2" stroke-width="1.4" stroke-dasharray="6 5" />

                            <g fill="none" stroke="#d2cbbd" stroke-width="13" stroke-linecap="round" stroke-linejoin="round">
                                <polyline points="668,558 636,518 618,466 522,466 444,444 316,386 274,294 378,198 348,96" />
                                <polyline points="668,558 744,502 736,574 668,558" />
                                <polyline points="636,518 522,466 482,540 444,444" />
                                <polyline points="618,466 544,404 504,336 412,272 378,198" />
                                <line x1="444" y1="444" x2="544" y2="404" />
                                <line x1="412" y1="272" x2="274" y2="294" />
                            </g>
                            <g fill="none" stroke="#faf7f0" stroke-width="9" stroke-linecap="round" stroke-linejoin="round">
                                <polyline points="668,558 636,518 618,466 522,466 444,444 316,386 274,294 378,198 348,96" />
                                <polyline points="668,558 744,502 736,574 668,558" />
                                <polyline points="636,518 522,466 482,540 444,444" />
                                <polyline points="618,466 544,404 504,336 412,272 378,198" />
                                <line x1="444" y1="444" x2="544" y2="404" />
                                <line x1="412" y1="272" x2="274" y2="294" />
                            </g>

                            <g fill="#7bc184" opacity="0.65">
                                <circle cx="102" cy="70" r="10" />
                                <circle cx="152" cy="212" r="9" />
                                <circle cx="164" cy="340" r="10" />
                                <circle cx="268" cy="612" r="11" />
                                <circle cx="670" cy="650" r="9" />
                                <circle cx="910" cy="542" r="9" />
                                <circle cx="912" cy="602" r="10" />
                                <circle cx="628" cy="398" r="10" />
                            </g>

                            <text
                                x="976"
                                y="688"
                                text-anchor="end"
                                fill="#64748b"
                                font-size="11"
                                font-family="ui-sans-serif, system-ui, sans-serif"
                            >
                                Preview Denah — letakkan denah final di public/assets/map/denah-janti-park.png
                            </text>
                        </g>
                    @endif

                    <g id="map-zones-layer"></g>
                    <g id="map-route-layer"></g>
                </svg>
            </div>

            <div id="map-pins-overlay" class="pointer-events-none absolute inset-0 overflow-hidden"></div>
        </div>

        <div
            id="route-banner"
            data-map-hud="top"
            class="glass-surface pointer-events-auto fixed top-27 left-1/2 z-20 hidden w-[calc(100vw-2rem)] max-w-sm -translate-x-1/2 items-center justify-between gap-3 rounded-3xl px-4 py-2.5 md:top-19 md:right-20 md:left-auto md:w-auto md:translate-x-0"
        >
            <div class="flex min-w-0 items-center gap-2.5">
                <span class="flex h-8 w-8 shrink-0 items-center justify-center rounded-full bg-[#0284C7] text-white shadow-sm dark:bg-[#38BDF8] dark:text-[#082F49]">
                    <svg class="h-4 w-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M13 5l7 7-7 7M5 12h14" />
                    </svg>
                </span>
                <div class="min-w-0">
                    <p id="route-banner-title" class="truncate text-xs font-semibold text-[#1D1D1F] dark:text-[#F5F5F7]">Rute Terpendek</p>
                    <p id="route-banner-meta" class="truncate text-[11px] font-medium text-[#6E6E73] dark:text-[#98989D]"></p>
                </div>
            </div>
            <button
                id="btn-close-route"
                type="button"
                class="shrink-0 rounded-full bg-black/6 px-3 py-1.5 text-xs font-semibold text-[#1D1D1F] transition hover:bg-black/12 dark:bg-white/12 dark:text-[#F5F5F7] dark:hover:bg-white/20"
            >
                Tutup Rute
            </button>
        </div>

        <section
            id="spot-detail-panel"
            aria-hidden="true"
            data-sheet-state="closed"
            class="glass-surface sheet-snapping pointer-events-auto fixed inset-x-0 bottom-0 z-40 hidden flex-col overflow-hidden rounded-t-3xl md:inset-x-auto md:top-19 md:bottom-4 md:left-4 md:max-h-none md:w-90 md:rounded-3xl"
        >
            <div
                id="sheet-drag-area"
                class="shrink-0 cursor-grab active:cursor-grabbing md:cursor-default"
            >
                <div class="flex flex-col items-center gap-1 pt-2.5 pb-1 md:hidden">
                    <span class="h-1.5 w-11 rounded-full bg-black/20 dark:bg-white/25"></span>
                    <span id="sheet-drag-hint" class="text-[10px] font-medium text-[#6E6E73] dark:text-[#98989D]">Geser atau ketuk untuk layar penuh</span>
                </div>

                <div class="flex items-start justify-between gap-3 border-b border-black/7 px-5 pt-2.5 pb-3.5 md:pt-4 dark:border-white/10">
                    <div class="min-w-0">
                        <h2 id="detail-spot-name" class="text-lg font-semibold leading-snug text-[#1D1D1F] dark:text-[#F5F5F7]"></h2>
                        <p id="detail-spot-meta" class="mt-1 flex items-center gap-2 text-[13px] text-[#6E6E73] dark:text-[#98989D]">
                            <span id="detail-status-dot" class="hidden h-2 w-2 shrink-0 rounded-full"></span>
                            <span id="detail-spot-meta-text" class="truncate"></span>
                        </p>
                    </div>
                    <button
                        id="btn-close-detail"
                        type="button"
                        aria-label="Tutup detail spot"
                        class="flex h-8 w-8 shrink-0 items-center justify-center rounded-full bg-black/6 text-[#6E6E73] transition hover:bg-black/12 hover:text-[#1D1D1F] dark:bg-white/10 dark:text-[#98989D] dark:hover:bg-white/18 dark:hover:text-[#F5F5F7]"
                    >
                        <svg class="h-4 w-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M6 18L18 6M6 6l12 12" />
                        </svg>
                    </button>
                </div>
            </div>

            <div id="detail-panel-body" class="flex min-h-0 flex-1 flex-col gap-4 overflow-y-auto overscroll-contain px-5 py-4">
                <div id="detail-extra-note" class="hidden"></div>

                <div>
                    <h3 class="mb-2 text-xs font-semibold text-[#6E6E73] dark:text-[#98989D]">Galeri Foto</h3>
                    <div
                        id="detail-photo-gallery"
                        class="flex snap-x snap-mandatory gap-2.5 overflow-x-auto pb-1.5"
                    ></div>
                </div>

                <div>
                    <h3 class="mb-1.5 text-xs font-semibold text-[#6E6E73] dark:text-[#98989D]">Tentang Lokasi</h3>
                    <p id="detail-spot-description" class="text-sm leading-relaxed text-[#1D1D1F]/85 dark:text-[#F5F5F7]/85"></p>
                    <p id="detail-spot-coord" class="mt-2 font-mono text-[11px] text-[#6E6E73] dark:text-[#98989D]"></p>
                </div>

                <p id="detail-route-error" class="hidden rounded-[14px] bg-red-500/10 px-3.5 py-2.5 text-xs font-medium text-red-600 dark:text-red-400"></p>
            </div>

            <div class="flex flex-col gap-2 border-t border-black/7 px-5 py-3.5 dark:border-white/10">
                <a
                    id="btn-simulate-reservation"
                    href="{{ route('reservations.index', ['date' => $selectedDate]) }}"
                    class="hidden w-full items-center justify-center gap-2 rounded-full border border-[#0284C7]/40 bg-[#0284C7]/10 px-4 py-2 text-sm font-semibold text-[#0284C7] transition hover:bg-[#0284C7] hover:text-white active:scale-[0.99] dark:border-[#38BDF8]/40 dark:bg-[#38BDF8]/15 dark:text-[#38BDF8] dark:hover:bg-[#38BDF8] dark:hover:text-[#082F49]"
                >
                    Simulasikan Reservasi
                </a>
                <button
                    id="btn-route-to-spot"
                    type="button"
                    class="flex w-full items-center justify-center gap-2 rounded-full bg-[#0284C7] px-4 py-2.5 text-sm font-semibold text-white shadow-sm transition hover:bg-[#0369A1] active:scale-[0.99] disabled:cursor-not-allowed disabled:opacity-60 dark:bg-[#38BDF8] dark:text-[#082F49] dark:hover:bg-[#0EA5E9]"
                >
                    Rute Terpendek
                </button>
            </div>
        </section>

        <div
            id="qr-location-toast"
            data-flash-error="{{ session('error') ?? '' }}"
            class="glass-surface pointer-events-none fixed bottom-20 left-1/2 z-50 hidden max-w-[90vw] -translate-x-1/2 rounded-[14px] px-4 py-2.5 text-center text-xs font-semibold text-[#1D1D1F] dark:text-[#F5F5F7] sm:bottom-6"
        ></div>

        <div
            id="qr-scanner-modal"
            aria-hidden="true"
            class="fixed inset-0 z-50 hidden items-center justify-center bg-black/55 p-4 backdrop-blur-sm"
        >
            <div class="glass-surface w-full max-w-md overflow-hidden rounded-3xl">
                <div class="flex items-center justify-between border-b border-black/7 px-5 py-4 dark:border-white/10">
                    <div>
                        <h2 class="text-base font-semibold text-[#1D1D1F] dark:text-[#F5F5F7]">Scan QR Lokasi</h2>
                        <p class="text-xs text-[#6E6E73] dark:text-[#98989D]">Perbarui titik "Posisi Kamu" berdasarkan QR checkpoint.</p>
                    </div>
                    <button
                        id="btn-close-qr-modal"
                        type="button"
                        aria-label="Tutup scanner QR"
                        class="flex h-8 w-8 items-center justify-center rounded-full bg-black/6 text-[#6E6E73] transition hover:bg-black/12 hover:text-[#1D1D1F] dark:bg-white/10 dark:text-[#98989D] dark:hover:bg-white/18 dark:hover:text-[#F5F5F7]"
                    >
                        <svg class="h-4 w-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M6 18L18 6M6 6l12 12" />
                        </svg>
                    </button>
                </div>

                <div class="px-5 pt-4">
                    <div class="grid grid-cols-2 gap-1 rounded-full bg-black/5 p-1 dark:bg-white/8">
                        <button
                            id="qr-tab-camera"
                            type="button"
                            role="tab"
                            aria-selected="true"
                            class="rounded-full bg-[#0284C7] px-3 py-1.5 text-xs font-semibold text-white transition dark:bg-[#38BDF8] dark:text-[#082F49]"
                        >
                            Kamera
                        </button>
                        <button
                            id="qr-tab-manual"
                            type="button"
                            role="tab"
                            aria-selected="false"
                            class="rounded-full px-3 py-1.5 text-xs font-semibold text-[#6E6E73] transition hover:text-[#1D1D1F] dark:text-[#98989D] dark:hover:text-[#F5F5F7]"
                        >
                            Input Manual
                        </button>
                    </div>
                </div>

                <div class="p-5">
                    <p
                        id="qr-modal-error"
                        class="mb-3 hidden rounded-[14px] bg-red-500/10 px-3.5 py-2.5 text-xs font-medium text-red-600 dark:text-red-400"
                    ></p>

                    <div id="qr-panel-camera" class="space-y-3">
                        <div class="overflow-hidden rounded-[14px] border border-black/10 bg-[#0D0F12] dark:border-white/10">
                            <div id="qr-reader" class="min-h-60 w-full"></div>
                        </div>
                        <p id="qr-camera-status" class="text-center text-xs text-[#6E6E73] dark:text-[#98989D]">
                            Arahkan kamera ke QR Checkpoint Janti Park.
                        </p>
                    </div>

                    <div id="qr-panel-manual" class="hidden space-y-4">
                        <form id="qr-manual-form" class="space-y-2.5">
                            <label for="qr-manual-input" class="block text-xs font-semibold text-[#1D1D1F] dark:text-[#F5F5F7]">
                                Kode Checkpoint atau URL QR
                            </label>
                            <div class="flex gap-2">
                                <input
                                    id="qr-manual-input"
                                    type="text"
                                    placeholder="Misal: JP-MASJID-01"
                                    class="w-full min-w-0 rounded-[14px] border border-black/10 bg-black/4 px-3.5 py-2 text-sm text-[#1D1D1F] placeholder:text-[#6E6E73] focus:border-[#0284C7] focus:bg-white focus:outline-none dark:border-white/15 dark:bg-white/8 dark:text-[#F5F5F7] dark:placeholder:text-[#98989D] dark:focus:border-[#38BDF8] dark:focus:bg-white/12"
                                />
                                <button
                                    id="qr-manual-submit"
                                    type="submit"
                                    class="shrink-0 rounded-full bg-[#0284C7] px-4 py-2 text-xs font-semibold text-white transition hover:bg-[#0369A1] disabled:opacity-60 dark:bg-[#38BDF8] dark:text-[#082F49] dark:hover:bg-[#0EA5E9]"
                                >
                                    Terapkan Lokasi
                                </button>
                            </div>
                        </form>

                        @if (! empty($qrCheckpoints))
                            <div>
                                <p class="mb-2 text-xs font-semibold text-[#6E6E73] dark:text-[#98989D]">
                                    Pilih Cepat Checkpoint
                                </p>
                                <div class="grid grid-cols-1 gap-1.5 sm:grid-cols-2">
                                    @foreach ($qrCheckpoints as $cp)
                                        <button
                                            type="button"
                                            data-qr-quick="{{ $cp['code'] }}"
                                            class="flex flex-col items-start rounded-[14px] border border-black/8 bg-black/3 px-3 py-2 text-left transition hover:border-[#0284C7]/50 hover:bg-[#0284C7]/10 dark:border-white/10 dark:bg-white/5 dark:hover:border-[#38BDF8]/50 dark:hover:bg-[#38BDF8]/15"
                                        >
                                            <span class="font-mono text-xs font-semibold text-[#0284C7] dark:text-[#38BDF8]">{{ $cp['code'] }}</span>
                                            <span class="truncate text-[11px] text-[#6E6E73] dark:text-[#98989D]">{{ $cp['location_name'] }}</span>
                                        </button>
                                    @endforeach
                                </div>
                            </div>
                        @endif
                    </div>
                </div>
            </div>
        </div>

        <div
            id="photo-lightbox"
            class="fixed inset-0 z-50 hidden flex-col items-center justify-center gap-3 bg-slate-950/80 p-4 backdrop-blur-sm"
        >
            <button
                id="btn-close-lightbox"
                type="button"
                aria-label="Tutup pratinjau foto"
                class="fixed top-4 right-4 flex h-10 w-10 items-center justify-center rounded-full bg-white/15 text-white transition hover:bg-white/25"
            >
                <svg class="h-5 w-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M6 18L18 6M6 6l12 12" />
                </svg>
            </button>
            <div id="photo-lightbox-content" class="flex items-center justify-center"></div>
            <p id="photo-lightbox-caption" class="max-w-lg text-center text-sm font-medium text-white/90"></p>
        </div>

        @php
            $quickChips = [
                ['label' => 'Pendopo', 'icon' => 'pendopo.svg'],
                ['label' => 'Lesehan', 'icon' => 'lesehan.svg'],
                ['label' => 'Gazebo', 'icon' => 'gazebo.svg'],
                ['label' => 'Toilet', 'icon' => 'toilet.svg'],
                ['label' => 'Masjid', 'icon' => 'masjid.svg'],
                ['label' => 'Warung', 'icon' => 'warung.svg'],
                ['label' => 'Kolam', 'icon' => 'kolam-dewasa.svg'],
            ];
        @endphp

        <div class="pointer-events-none fixed top-3 left-3 right-17 z-30 flex flex-col gap-2 md:top-4 md:left-4 md:right-20 md:flex-row md:items-center md:gap-2.5">
            <div id="map-search-container" class="pointer-events-auto relative w-full shrink-0 md:w-85 lg:w-95">
                <div
                    data-map-hud="top"
                    class="glass-surface flex items-center gap-1.5 rounded-full py-1.5 pr-1.5 pl-2.5 focus-within:ring-2 focus-within:ring-[#0284C7]/35 dark:focus-within:ring-[#38BDF8]/40"
                >
                    <div class="flex h-8 w-8 shrink-0 items-center justify-center">
                        @if ($logoAssetUrl)
                            <img
                                src="{{ $logoAssetUrl }}"
                                alt="Janti Park"
                                class="h-7 w-7 object-contain"
                            />
                        @else
                            <span class="relative flex h-7 w-7 items-center justify-center rounded-full bg-[#0284C7] text-white shadow-sm dark:bg-[#38BDF8] dark:text-[#082F49]">
                                <svg class="h-4 w-4" viewBox="0 0 24 24" fill="currentColor">
                                    <path d="M12 2C8.13 2 5 5.13 5 9c0 5.25 7 13 7 13s7-7.75 7-13c0-3.87-3.13-7-7-7z" />
                                </svg>
                                <span class="absolute top-[7px] h-2 w-2 rounded-full bg-[#FACC15]"></span>
                            </span>
                        @endif
                    </div>

                    <input
                        id="map-search-input"
                        type="text"
                        autocomplete="off"
                        aria-label="Cari di Janti Park"
                        aria-expanded="false"
                        aria-controls="map-search-dropdown"
                        placeholder="Cari spot, wc, musholla, pendopo, gazebo..."
                        class="w-full min-w-0 bg-transparent text-xs font-medium text-[#1D1D1F] placeholder:text-[#6E6E73] focus:outline-none sm:text-sm dark:text-[#F5F5F7] dark:placeholder:text-[#98989D]"
                    />

                    <svg
                        id="search-loading-spinner"
                        class="hidden h-4 w-4 shrink-0 animate-spin text-[#0284C7] dark:text-[#38BDF8]"
                        viewBox="0 0 24 24"
                        fill="none"
                    >
                        <circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="3" />
                        <path class="opacity-85" fill="currentColor" d="M4 12a8 8 0 018-8V1a11 11 0 00-11 11h3z" />
                    </svg>

                    <button
                        id="btn-search-clear"
                        type="button"
                        aria-label="Hapus pencarian"
                        class="hidden h-7 w-7 shrink-0 items-center justify-center rounded-full text-[#6E6E73] transition hover:bg-black/6 hover:text-[#1D1D1F] dark:text-[#98989D] dark:hover:bg-white/10 dark:hover:text-[#F5F5F7]"
                    >
                        <svg class="h-4 w-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M6 18L18 6M6 6l12 12" />
                        </svg>
                    </button>

                    <button
                        id="btn-open-qr-modal"
                        type="button"
                        title="Scan QR Lokasi"
                        aria-label="Scan QR Lokasi"
                        class="flex h-8 w-8 shrink-0 items-center justify-center rounded-full text-[#1D1D1F]/80 transition hover:bg-[#0284C7]/12 hover:text-[#0284C7] active:scale-95 dark:text-[#F5F5F7]/85 dark:hover:bg-[#38BDF8]/15 dark:hover:text-[#38BDF8]"
                    >
                        <svg class="h-4.5 w-4.5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.1">
                            <rect x="3" y="3" width="7" height="7" rx="1.2" />
                            <rect x="14" y="3" width="7" height="7" rx="1.2" />
                            <rect x="3" y="14" width="7" height="7" rx="1.2" />
                            <path stroke-linecap="round" d="M14 14h3v3h-3zM20 14v3M14 20h6" />
                        </svg>
                    </button>

                    <span class="h-5 w-px shrink-0 bg-black/10 dark:bg-white/15"></span>

                    <button
                        id="btn-map-menu"
                        type="button"
                        title="Menu"
                        aria-label="Buka menu"
                        aria-expanded="false"
                        aria-controls="map-menu-popover"
                        class="flex h-8 w-8 shrink-0 items-center justify-center rounded-full text-[#1D1D1F]/80 transition hover:bg-black/6 hover:text-[#1D1D1F] active:scale-95 dark:text-[#F5F5F7]/85 dark:hover:bg-white/10 dark:hover:text-[#F5F5F7]"
                    >
                        <svg class="h-4.5 w-4.5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2">
                            <path stroke-linecap="round" d="M4 7h16M4 12h16M4 17h16" />
                        </svg>
                    </button>
                </div>

                <div
                    id="map-search-dropdown"
                    class="glass-surface absolute inset-x-0 top-full z-50 mt-2 hidden overflow-hidden rounded-3xl"
                >
                    <div class="border-b border-black/6 px-4 py-2 text-[11px] font-medium text-[#6E6E73] dark:border-white/8 dark:text-[#98989D]">
                        <span id="map-search-count">Hasil pencarian</span>
                    </div>
                    <div id="map-search-results" class="max-h-64 space-y-0.5 overflow-y-auto p-1.5"></div>
                    <div id="map-search-empty" class="hidden px-4 py-5 text-center">
                        <p class="text-xs font-semibold text-[#1D1D1F] dark:text-[#F5F5F7]">Spot tidak ditemukan</p>
                        <p class="mt-1 text-[11px] text-[#6E6E73] dark:text-[#98989D]">
                            Coba kata kunci: pendopo, lesehan, gazebo, wc, musholla, warung, atau kolam.
                        </p>
                    </div>
                </div>

                <div
                    id="map-menu-popover"
                    class="glass-surface absolute right-0 top-full z-50 mt-2 hidden w-60 overflow-hidden rounded-3xl p-2"
                >
                    <a
                        href="{{ route('reservations.index') }}"
                        class="flex items-center gap-2.5 rounded-[14px] px-3 py-2.5 text-xs font-semibold text-[#1D1D1F] transition hover:bg-black/5 dark:text-[#F5F5F7] dark:hover:bg-white/8"
                    >
                        <svg class="h-4 w-4 text-[#0284C7] dark:text-[#38BDF8]" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                            <rect x="3" y="4" width="18" height="18" rx="2" />
                            <path stroke-linecap="round" d="M16 2v4M8 2v4M3 10h18" />
                        </svg>
                        <span>Simulasi Reservasi</span>
                    </a>
                    <a
                        href="{{ route('qr.index') }}"
                        class="flex items-center gap-2.5 rounded-[14px] px-3 py-2.5 text-xs font-semibold text-[#1D1D1F] transition hover:bg-black/5 dark:text-[#F5F5F7] dark:hover:bg-white/8"
                    >
                        <svg class="h-4 w-4 text-[#0284C7] dark:text-[#38BDF8]" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                            <rect x="3" y="3" width="7" height="7" rx="1" />
                            <rect x="14" y="3" width="7" height="7" rx="1" />
                            <rect x="3" y="14" width="7" height="7" rx="1" />
                            <path stroke-linecap="round" d="M14 14h3v3h-3zM20 14v3M14 20h6" />
                        </svg>
                        <span>Daftar &amp; Cetak QR</span>
                    </a>
                    <div class="my-1 border-t border-black/7 dark:border-white/10"></div>
                    <button
                        id="btn-coord-mode"
                        type="button"
                        role="switch"
                        aria-checked="false"
                        aria-pressed="false"
                        class="flex w-full items-center justify-between gap-2 rounded-[14px] px-3 py-2.5 text-xs font-semibold text-[#1D1D1F] transition hover:bg-black/5 dark:text-[#F5F5F7] dark:hover:bg-white/8"
                    >
                        <span class="flex items-center gap-2.5">
                            <svg class="h-4 w-4 text-[#6E6E73] dark:text-[#98989D]" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                                <circle cx="12" cy="12" r="3" />
                                <path stroke-linecap="round" d="M12 2v4m0 12v4M2 12h4m12 0h4" />
                            </svg>
                            <span>Mode Koordinat</span>
                        </span>
                        <span
                            id="coord-mode-pill"
                            class="rounded-full bg-slate-200 px-2 py-0.5 text-[10px] font-bold text-[#6E6E73] dark:bg-white/15 dark:text-[#98989D]"
                        >
                            OFF
                        </span>
                    </button>
                </div>
            </div>

            <div
                id="search-chips-bar"
                data-map-hud="top"
                class="no-scrollbar pointer-events-auto flex min-w-0 flex-1 items-center gap-1.5 overflow-x-auto py-0.5"
            >
                @foreach ($quickChips as $chip)
                    <button
                        type="button"
                        data-search-chip="{{ $chip['label'] }}"
                        aria-pressed="false"
                        class="glass-surface inline-flex shrink-0 items-center gap-1.5 rounded-full px-3.5 py-1.5 text-xs font-semibold text-[#1D1D1F] transition hover:bg-white/95 dark:text-[#F5F5F7] dark:hover:bg-white/16"
                    >
                        <span
                            class="chip-icon h-4 w-4 shrink-0"
                            style="-webkit-mask-image: url('{{ asset('assets/icons/' . $chip['icon']) }}'); mask-image: url('{{ asset('assets/icons/' . $chip['icon']) }}');"
                            aria-hidden="true"
                        ></span>
                        <span>{{ $chip['label'] }}</span>
                    </button>
                @endforeach
            </div>
        </div>

        <div id="map-compass-hud" data-map-hud="top" class="pointer-events-auto fixed top-4 right-4 z-20 flex flex-col items-center gap-1.5">
            <button
                id="btn-compass"
                type="button"
                title="Klik untuk reset posisi, zoom, dan rotasi"
                class="glass-surface group flex h-12 w-12 items-center justify-center rounded-full transition hover:scale-105 active:scale-95"
            >
                <svg
                    id="compass-needle"
                    class="h-7 w-7 transition-transform duration-75"
                    viewBox="0 0 32 32"
                    fill="none"
                >
                    <circle cx="16" cy="16" r="14" stroke="currentColor" stroke-opacity="0.22" stroke-width="1.5" />
                    <polygon points="16,4 20,16 16,14 12,16" fill="#dc2626" />
                    <polygon points="16,28 12,16 16,18 20,16" fill="currentColor" fill-opacity="0.45" />
                    <circle cx="16" cy="16" r="2" fill="#ffffff" stroke="#334155" stroke-width="1.2" />
                </svg>
            </button>
            <span
                id="compass-degree"
                class="glass-surface rounded-full px-2.5 py-0.5 text-[11px] font-semibold tabular-nums text-[#6E6E73] dark:text-[#98989D]"
            >
                0°
            </span>
        </div>

        <aside id="map-controls-dock" data-map-hud="bottom-right" class="pointer-events-auto fixed right-4 bottom-4 z-20 flex flex-col items-end gap-2.5">
            <div data-map-hud="right-column" class="glass-surface flex flex-col items-center overflow-hidden rounded-full">
                <button
                    id="btn-zoom-in"
                    type="button"
                    aria-label="Perbesar peta"
                    class="flex h-10 w-10 items-center justify-center text-lg font-semibold text-[#1D1D1F] transition hover:bg-black/6 hover:text-[#0284C7] dark:text-[#F5F5F7] dark:hover:bg-white/10 dark:hover:text-[#38BDF8]"
                >
                    +
                </button>
                <div
                    id="zoom-level"
                    class="w-full border-y border-black/8 py-1 text-center text-[11px] font-semibold tabular-nums text-[#6E6E73] dark:border-white/10 dark:text-[#98989D]"
                >
                    100%
                </div>
                <button
                    id="btn-zoom-out"
                    type="button"
                    aria-label="Perkecil peta"
                    class="flex h-10 w-10 items-center justify-center text-lg font-semibold text-[#1D1D1F] transition hover:bg-black/6 hover:text-[#0284C7] dark:text-[#F5F5F7] dark:hover:bg-white/10 dark:hover:text-[#38BDF8]"
                >
                    &minus;
                </button>
            </div>

            <div data-map-hud="bottom-bar" class="glass-surface flex items-center gap-1.5 rounded-full px-2.5 py-1.5">
                <button
                    id="btn-rotate-left"
                    type="button"
                    title="Putar -45 derajat"
                    class="rounded-full bg-black/5 px-2.5 py-1 text-xs font-semibold text-[#1D1D1F] transition hover:bg-[#0284C7]/15 hover:text-[#0284C7] dark:bg-white/8 dark:text-[#F5F5F7] dark:hover:bg-[#38BDF8]/20 dark:hover:text-[#38BDF8]"
                >
                    -45°
                </button>

                <div class="flex items-center gap-2 px-1">
                    <input
                        id="rotation-slider"
                        type="range"
                        min="0"
                        max="360"
                        value="0"
                        aria-label="Rotasi peta dalam derajat"
                        class="map-rotation-slider h-1.5 w-24 cursor-pointer appearance-none rounded-full bg-black/15 accent-[#0284C7] sm:w-28 dark:bg-white/20 dark:accent-[#38BDF8]"
                    />
                    <span
                        id="rotation-value"
                        class="w-8 text-right text-xs font-semibold tabular-nums text-[#6E6E73] dark:text-[#98989D]"
                    >
                        0°
                    </span>
                </div>

                <button
                    id="btn-rotate-right"
                    type="button"
                    title="Putar +45 derajat"
                    class="rounded-full bg-black/5 px-2.5 py-1 text-xs font-semibold text-[#1D1D1F] transition hover:bg-[#0284C7]/15 hover:text-[#0284C7] dark:bg-white/8 dark:text-[#F5F5F7] dark:hover:bg-[#38BDF8]/20 dark:hover:text-[#38BDF8]"
                >
                    +45°
                </button>

                <button
                    id="btn-reset-view"
                    type="button"
                    title="Reset tampilan ke tengah, zoom 1x, rotasi 0°"
                    class="ml-0.5 rounded-full bg-[#1D1D1F] px-3 py-1 text-xs font-semibold text-white transition hover:bg-[#0284C7] active:scale-95 dark:bg-[#F5F5F7] dark:text-[#0D0F12] dark:hover:bg-[#38BDF8]"
                >
                    Reset
                </button>
            </div>
        </aside>

        <div id="map-coord-hud" class="pointer-events-none fixed bottom-4 left-4 z-20 flex flex-col items-start gap-2">
            <div
                id="coord-copied-toast"
                class="glass-surface hidden rounded-[14px] px-3.5 py-1.5 text-xs font-semibold text-[#1D1D1F] dark:text-[#F5F5F7]"
            ></div>

            <div
                id="coord-readout"
                data-map-hud="bottom-bar"
                class="glass-surface pointer-events-auto hidden items-center gap-2 rounded-[14px] px-3.5 py-2 text-xs"
            >
                <span class="font-semibold text-[#6E6E73] dark:text-[#98989D]">XY:</span>
                <span id="coord-xy" class="font-mono font-semibold tabular-nums text-[#0284C7] dark:text-[#38BDF8]">0, 0</span>
                <span class="hidden sm:inline text-[11px] text-[#6E6E73] dark:text-[#98989D]">&bull; klik salin</span>
                <button
                    id="btn-coord-off"
                    type="button"
                    aria-label="Matikan mode koordinat"
                    class="ml-0.5 flex h-5 w-5 items-center justify-center rounded-full bg-black/7 text-[#6E6E73] transition hover:bg-black/14 hover:text-[#1D1D1F] dark:bg-white/12 dark:text-[#98989D] dark:hover:bg-white/20 dark:hover:text-[#F5F5F7]"
                >
                    &times;
                </button>
            </div>
        </div>
    </main>

    @php
        $mapBootstrap = [
            'spots' => $spotsPayload,
            'defaultOrigin' => $defaultOrigin,
            'activeCheckpoint' => $activeCheckpoint,
            'userPinAssetUrl' => $userPinAssetUrl,
            'routeEndpoint' => route('map.route'),
            'searchEndpoint' => route('map.search'),
            'qrResolveEndpoint' => route('qr.resolve'),
            'reservationsUrl' => route('reservations.index'),
            'assetBaseUrl' => rtrim(asset(''), '/'),
            'selectedDate' => $selectedDate,
        ];
    @endphp
    <script id="map-bootstrap-data" type="application/json">@json($mapBootstrap)</script>
    <script defer src="https://unpkg.com/html5-qrcode@2.3.8/html5-qrcode.min.js"></script>
    <script defer src="{{ asset('js/map-viewport.js') }}"></script>
    <script defer src="{{ asset('js/map-spots.js') }}"></script>
    <script defer src="{{ asset('js/map-search.js') }}"></script>
    <script defer src="{{ asset('js/map-qr.js') }}"></script>
</body>
</html>

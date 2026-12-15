<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Daftar &amp; Cetak QR Checkpoint — Janti Park Klaten</title>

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
        }

        @media (prefers-color-scheme: dark) {
            :root {
                --jp-accent: #38BDF8;
                --jp-accent-hover: #0EA5E9;
                --jp-canvas-bg: #0D0F12;
                --jp-text-primary: #F5F5F7;
                --jp-text-secondary: #98989D;
            }
        }

        @layer base {
            button:not(:disabled),
            [role="button"]:not([aria-disabled="true"]) {
                cursor: pointer;
            }
        }

        @media print {
            body {
                background: #ffffff !important;
                color: #1D1D1F !important;
            }
        }
    </style>
</head>
<body class="min-h-screen bg-[#F2F2F7] text-[#1D1D1F] antialiased dark:bg-[#0D0F12] dark:text-[#F5F5F7]">
    <div class="mx-auto max-w-5xl px-4 py-6 sm:px-6 lg:px-8 print:max-w-none print:p-0">
        <header class="flex flex-col gap-4 rounded-3xl border border-black/8 bg-white p-5 shadow-sm sm:flex-row sm:items-center sm:justify-between dark:border-white/10 dark:bg-[#1C1C1E] print:hidden">
            <div class="flex flex-col gap-3 sm:flex-row sm:items-center sm:gap-4">
                <a
                    href="{{ route('map.index') }}"
                    class="inline-flex w-fit items-center gap-2 rounded-full border border-black/10 bg-black/4 px-4 py-2 text-xs font-semibold text-[#1D1D1F] transition hover:bg-black/8 dark:border-white/15 dark:bg-white/8 dark:text-[#F5F5F7] dark:hover:bg-white/14"
                >
                    <span>&larr;</span>
                    <span>Kembali ke Denah</span>
                </a>
                <div class="flex items-center gap-2.5">
                    <span class="relative flex h-8 w-8 shrink-0 items-center justify-center rounded-full bg-[#0284C7] text-white dark:bg-[#38BDF8] dark:text-[#082F49]">
                        <svg class="h-4 w-4" viewBox="0 0 24 24" fill="currentColor">
                            <path d="M12 2C8.13 2 5 5.13 5 9c0 5.25 7 13 7 13s7-7.75 7-13c0-3.87-3.13-7-7-7z" />
                        </svg>
                        <span class="absolute top-2 h-2 w-2 rounded-full bg-[#FACC15]"></span>
                    </span>
                    <div>
                        <h1 class="text-lg font-semibold text-[#1D1D1F] sm:text-xl dark:text-[#F5F5F7]">QR Checkpoint Janti Park</h1>
                        <p class="text-xs text-[#6E6E73] dark:text-[#98989D]">Cetak atau unduh QR untuk ditempel di titik strategis kawasan wisata.</p>
                    </div>
                </div>
            </div>

            <button
                type="button"
                onclick="window.print()"
                class="inline-flex w-fit items-center gap-2 rounded-full bg-[#0284C7] px-4 py-2.5 text-xs font-semibold text-white shadow-sm transition hover:bg-[#0369A1] active:scale-95 dark:bg-[#38BDF8] dark:text-[#082F49] dark:hover:bg-[#0EA5E9]"
            >
                <svg class="h-4 w-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M6 9V4h12v5M6 18H4a2 2 0 01-2-2v-5a2 2 0 012-2h16a2 2 0 012 2v5a2 2 0 01-2 2h-2M6 14h12v6H6v-6z" />
                </svg>
                <span>Cetak Semua QR</span>
            </button>
        </header>

        <section class="mt-6 grid grid-cols-1 gap-6 sm:grid-cols-2 print:mt-0 print:grid-cols-2 print:gap-4">
            @foreach ($checkpoints as $checkpoint)
                <article class="break-inside-avoid flex flex-col items-center rounded-3xl border border-black/8 bg-white p-6 text-center shadow-sm dark:border-white/10 dark:bg-[#1C1C1E] print:border-slate-300 print:bg-white print:shadow-none">
                    <p class="text-[11px] font-semibold text-[#6E6E73] dark:text-[#98989D] print:text-slate-600">
                        Janti Park Klaten &middot; Scan Lokasi
                    </p>

                    <div
                        class="qr-canvas-box mt-4 flex h-54 w-54 items-center justify-center rounded-[14px] border border-black/8 bg-white p-2.5 dark:border-white/15"
                        data-qr-url="{{ $checkpoint['scan_url'] }}"
                        data-qr-code="{{ $checkpoint['code'] }}"
                    ></div>

                    <h2 class="mt-4 text-base font-semibold text-[#1D1D1F] dark:text-[#F5F5F7] print:text-slate-900">
                        {{ $checkpoint['location_name'] }}
                    </h2>

                    <p class="mt-1 font-mono text-xs text-[#6E6E73] dark:text-[#98989D] print:text-slate-600">
                        {{ $checkpoint['code'] }} &middot; ({{ $checkpoint['pos_x'] }}, {{ $checkpoint['pos_y'] }})
                    </p>

                    <p class="mt-1.5 max-w-full truncate font-mono text-[11px] text-[#6E6E73]/80 dark:text-[#98989D]/80">
                        {{ $checkpoint['scan_url'] }}
                    </p>

                    <div class="mt-4 flex w-full items-center justify-center gap-2 print:hidden">
                        <button
                            type="button"
                            data-download-qr="{{ $checkpoint['code'] }}"
                            class="flex-1 rounded-full border border-black/10 bg-black/4 px-3.5 py-2 text-xs font-semibold text-[#1D1D1F] transition hover:bg-black/8 dark:border-white/15 dark:bg-white/8 dark:text-[#F5F5F7] dark:hover:bg-white/14"
                        >
                            Download PNG
                        </button>
                        <a
                            href="{{ $checkpoint['scan_url'] }}"
                            class="flex-1 rounded-full bg-[#0284C7] px-3.5 py-2 text-xs font-semibold text-white shadow-sm transition hover:bg-[#0369A1] dark:bg-[#38BDF8] dark:text-[#082F49] dark:hover:bg-[#0EA5E9]"
                        >
                            Uji Buka Link
                        </a>
                    </div>
                </article>
            @endforeach
        </section>
    </div>

    <script src="https://cdnjs.cloudflare.com/ajax/libs/qrcodejs/1.0.0/qrcode.min.js"></script>
    <script>
        document.addEventListener('DOMContentLoaded', () => {
            const boxes = document.querySelectorAll('.qr-canvas-box');

            boxes.forEach((box) => {
                const url = box.dataset.qrUrl || '';
                if (!url || typeof window.QRCode === 'undefined') {
                    box.textContent = 'QR gagal dimuat';

                    return;
                }

                new window.QRCode(box, {
                    text: url,
                    width: 196,
                    height: 196,
                    colorDark: '#0f172a',
                    colorLight: '#ffffff',
                    correctLevel: window.QRCode.CorrectLevel.H,
                });
            });

            document.querySelectorAll('[data-download-qr]').forEach((button) => {
                button.addEventListener('click', () => {
                    const code = button.dataset.downloadQr;
                    const box = document.querySelector(`.qr-canvas-box[data-qr-code="${code}"]`);
                    if (!box) {
                        return;
                    }

                    const sourceCanvas = box.querySelector('canvas');
                    const sourceImg = box.querySelector('img');
                    const exportSize = 260;
                    const padding = 24;

                    const exportCanvas = document.createElement('canvas');
                    exportCanvas.width = exportSize;
                    exportCanvas.height = exportSize;
                    const ctx = exportCanvas.getContext('2d');
                    if (!ctx) {
                        return;
                    }

                    ctx.fillStyle = '#ffffff';
                    ctx.fillRect(0, 0, exportSize, exportSize);

                    const drawSize = exportSize - padding * 2;
                    if (sourceCanvas) {
                        ctx.drawImage(sourceCanvas, padding, padding, drawSize, drawSize);
                    } else if (sourceImg && sourceImg.complete) {
                        ctx.drawImage(sourceImg, padding, padding, drawSize, drawSize);
                    } else {
                        return;
                    }

                    const link = document.createElement('a');
                    link.download = `qr-${code}.png`;
                    link.href = exportCanvas.toDataURL('image/png');
                    link.click();
                });
            });
        });
    </script>
</body>
</html>

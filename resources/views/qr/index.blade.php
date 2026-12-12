<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Daftar &amp; Cetak QR Checkpoint — Janti Park Klaten</title>

    @if (file_exists(public_path('build/manifest.json')) || file_exists(public_path('hot')))
        @vite(['resources/css/app.css'])
    @else
        <script src="https://cdn.tailwindcss.com"></script>
    @endif

    <style>
        @media print {
            body {
                background: #ffffff !important;
            }
        }
    </style>
</head>
<body class="min-h-screen bg-[#eef5f0] text-slate-800 antialiased">
    <div class="mx-auto max-w-5xl px-4 py-6 sm:px-6 lg:px-8 print:max-w-none print:p-0">
        <header class="flex flex-col gap-4 rounded-2xl border border-emerald-950/10 bg-white/95 p-5 shadow-sm sm:flex-row sm:items-center sm:justify-between print:hidden">
            <div class="flex flex-col gap-2 sm:flex-row sm:items-center sm:gap-4">
                <a
                    href="{{ route('map.index') }}"
                    class="inline-flex w-fit items-center gap-2 rounded-xl border border-slate-200 bg-slate-50 px-3.5 py-2 text-xs font-semibold text-slate-700 transition hover:border-emerald-400 hover:bg-emerald-50 hover:text-emerald-800"
                >
                    <span>&larr;</span>
                    <span>Kembali ke Denah</span>
                </a>
                <div>
                    <h1 class="text-lg font-bold text-slate-900 sm:text-xl">QR Checkpoint Janti Park</h1>
                    <p class="text-xs text-slate-500">Cetak atau unduh QR untuk ditempel di titik-titik strategis kawasan wisata.</p>
                </div>
            </div>

            <button
                type="button"
                onclick="window.print()"
                class="inline-flex w-fit items-center gap-2 rounded-xl bg-emerald-600 px-4 py-2.5 text-xs font-semibold text-white shadow-sm transition hover:bg-emerald-700 active:scale-95"
            >
                <svg class="h-4 w-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M6 9V4h12v5M6 18H4a2 2 0 01-2-2v-5a2 2 0 012-2h16a2 2 0 012 2v5a2 2 0 01-2 2h-2M6 14h12v6H6v-6z" />
                </svg>
                <span>Cetak Semua QR</span>
            </button>
        </header>

        <section class="mt-6 grid grid-cols-1 gap-6 sm:grid-cols-2 print:mt-0 print:grid-cols-2 print:gap-4">
            @foreach ($checkpoints as $checkpoint)
                <article class="break-inside-avoid flex flex-col items-center rounded-2xl border border-emerald-950/10 bg-white p-6 text-center shadow-sm print:border-slate-300 print:shadow-none">
                    <span class="rounded-full bg-emerald-50 px-3 py-1 text-[10px] font-bold tracking-wider text-emerald-700 uppercase">
                        Janti Park Klaten &bull; Scan Lokasi
                    </span>

                    <div
                        class="qr-canvas-box mt-4 flex h-[216px] w-[216px] items-center justify-center rounded-2xl border border-slate-200 bg-white p-2 shadow-inner"
                        data-qr-url="{{ $checkpoint['scan_url'] }}"
                        data-qr-code="{{ $checkpoint['code'] }}"
                    ></div>

                    <h2 class="mt-4 text-base font-bold text-slate-900">{{ $checkpoint['location_name'] }}</h2>

                    <div class="mt-1.5 flex flex-wrap items-center justify-center gap-2">
                        <span class="rounded-lg bg-blue-50 px-2.5 py-1 font-mono text-xs font-bold text-blue-700">
                            {{ $checkpoint['code'] }}
                        </span>
                        <span class="rounded-lg bg-slate-100 px-2.5 py-1 font-mono text-xs font-medium text-slate-600">
                            ({{ $checkpoint['pos_x'] }}, {{ $checkpoint['pos_y'] }})
                        </span>
                    </div>

                    <p class="mt-2 max-w-full truncate font-mono text-[11px] text-slate-400">
                        {{ $checkpoint['scan_url'] }}
                    </p>

                    <div class="mt-4 flex w-full items-center justify-center gap-2 print:hidden">
                        <button
                            type="button"
                            data-download-qr="{{ $checkpoint['code'] }}"
                            class="flex-1 rounded-xl border border-slate-200 bg-slate-50 px-3 py-2 text-xs font-semibold text-slate-700 transition hover:border-emerald-400 hover:bg-emerald-50 hover:text-emerald-800"
                        >
                            Download PNG
                        </button>
                        <a
                            href="{{ $checkpoint['scan_url'] }}"
                            class="flex-1 rounded-xl bg-blue-600 px-3 py-2 text-xs font-semibold text-white shadow-sm transition hover:bg-blue-700"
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

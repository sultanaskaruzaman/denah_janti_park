<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Simulasi Reservasi — Denah Interaktif Janti Park Klaten</title>

    @if (file_exists(public_path('build/manifest.json')) || file_exists(public_path('hot')))
        @vite(['resources/css/app.css'])
    @else
        <script src="https://cdn.tailwindcss.com"></script>
        <script>
            tailwind.config = { darkMode: 'media' };
        </script>
    @endif

    <style>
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
    </style>
</head>
<body class="min-h-screen bg-[#F2F2F7] text-[#1D1D1F] antialiased dark:bg-[#0D0F12] dark:text-[#F5F5F7]">
    <div class="mx-auto max-w-6xl px-4 py-6 sm:px-6 lg:px-8">
        <header class="flex flex-col gap-4 rounded-[24px] border border-black/[0.08] bg-white p-5 shadow-sm sm:flex-row sm:items-center sm:justify-between dark:border-white/[0.1] dark:bg-[#1C1C1E]">
            <div class="flex flex-col gap-3 sm:flex-row sm:items-center sm:gap-4">
                <a
                    href="{{ route('map.index', ['date' => $selectedDate]) }}"
                    class="inline-flex w-fit items-center gap-2 rounded-full border border-black/10 bg-black/[0.04] px-4 py-2 text-xs font-semibold text-[#1D1D1F] transition hover:bg-black/[0.08] dark:border-white/15 dark:bg-white/[0.08] dark:text-[#F5F5F7] dark:hover:bg-white/[0.14]"
                >
                    <span>&larr;</span>
                    <span>Kembali ke Denah</span>
                </a>
                <div class="flex items-center gap-2.5">
                    <span class="relative flex h-8 w-8 shrink-0 items-center justify-center rounded-full bg-[#0284C7] text-white dark:bg-[#38BDF8] dark:text-[#082F49]">
                        <svg class="h-4 w-4" viewBox="0 0 24 24" fill="currentColor">
                            <path d="M12 2C8.13 2 5 5.13 5 9c0 5.25 7 13 7 13s7-7.75 7-13c0-3.87-3.13-7-7-7z" />
                        </svg>
                        <span class="absolute top-[8px] h-2 w-2 rounded-full bg-[#FACC15]"></span>
                    </span>
                    <div>
                        <h1 class="text-lg font-semibold text-[#1D1D1F] sm:text-xl dark:text-[#F5F5F7]">Simulasi Reservasi</h1>
                        <p class="text-xs text-[#6E6E73] dark:text-[#98989D]">Pendopo &amp; Lesehan Janti Park Klaten</p>
                    </div>
                </div>
            </div>

            <form method="GET" action="{{ route('reservations.index') }}" class="flex items-center gap-2">
                <label for="filter-date" class="text-xs font-semibold text-[#6E6E73] dark:text-[#98989D]">Tanggal:</label>
                <input
                    id="filter-date"
                    type="date"
                    name="date"
                    value="{{ $selectedDate }}"
                    onchange="this.form.submit()"
                    class="rounded-[14px] border border-black/10 bg-black/[0.04] px-3 py-2 text-xs font-semibold text-[#1D1D1F] focus:border-[#0284C7] focus:bg-white focus:outline-none dark:border-white/15 dark:bg-white/[0.08] dark:text-[#F5F5F7] dark:focus:border-[#38BDF8]"
                />
                <button
                    type="submit"
                    class="rounded-full bg-[#1D1D1F] px-4 py-2 text-xs font-semibold text-white transition hover:bg-[#0284C7] dark:bg-[#F5F5F7] dark:text-[#0D0F12] dark:hover:bg-[#38BDF8]"
                >
                    Lihat
                </button>
            </form>
        </header>

        @if (session('success'))
            <div class="mt-4 flex items-center gap-2.5 rounded-[14px] border border-black/[0.08] bg-white px-4 py-3 text-sm font-medium text-[#1D1D1F] shadow-sm dark:border-white/[0.1] dark:bg-[#1C1C1E] dark:text-[#F5F5F7]">
                <span class="h-2 w-2 shrink-0 rounded-full bg-[#16A34A]"></span>
                <span>{{ session('success') }}</span>
            </div>
        @endif

        @if ($errors->any())
            <div class="mt-4 rounded-[14px] border border-red-500/25 bg-red-500/10 px-4 py-3 text-sm text-red-600 dark:text-red-400">
                <ul class="list-disc space-y-1 pl-5 font-medium">
                    @foreach ($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        <section class="mt-5 grid grid-cols-1 gap-4 sm:grid-cols-3">
            <div class="rounded-[24px] border border-black/[0.08] bg-white p-5 shadow-sm dark:border-white/[0.1] dark:bg-[#1C1C1E]">
                <p class="text-xs font-medium text-[#6E6E73] dark:text-[#98989D]">Total Pendopo &amp; Lesehan</p>
                <p class="mt-1.5 text-2xl font-semibold tabular-nums text-[#1D1D1F] dark:text-[#F5F5F7]">{{ $totalCount }}</p>
            </div>
            <div class="rounded-[24px] border border-black/[0.08] bg-white p-5 shadow-sm dark:border-white/[0.1] dark:bg-[#1C1C1E]">
                <p class="flex items-center gap-2 text-xs font-medium text-[#6E6E73] dark:text-[#98989D]">
                    <span class="h-2 w-2 rounded-full bg-[#16A34A]"></span>
                    <span>Tersedia ({{ $selectedDate }})</span>
                </p>
                <p class="mt-1.5 text-2xl font-semibold tabular-nums text-[#1D1D1F] dark:text-[#F5F5F7]">{{ $availableCount }}</p>
            </div>
            <div class="rounded-[24px] border border-black/[0.08] bg-white p-5 shadow-sm dark:border-white/[0.1] dark:bg-[#1C1C1E]">
                <p class="flex items-center gap-2 text-xs font-medium text-[#6E6E73] dark:text-[#98989D]">
                    <span class="h-2 w-2 rounded-full bg-[#DC2626]"></span>
                    <span>Tereservasi ({{ $selectedDate }})</span>
                </p>
                <p class="mt-1.5 text-2xl font-semibold tabular-nums text-[#1D1D1F] dark:text-[#F5F5F7]">{{ $reservedCount }}</p>
            </div>
        </section>

        @php
            $pendopoSpots = $reservableSpots->filter(fn ($spot) => $spot->getCategory() === 'pendopo');
            $lesehanSpots = $reservableSpots->filter(fn ($spot) => $spot->getCategory() === 'lesehan');
            $chosenSpotId = old('spot_id', $selectedSpotId);
        @endphp

        <div class="mt-6 grid grid-cols-1 gap-6 lg:grid-cols-12">
            <section class="rounded-[24px] border border-black/[0.08] bg-white p-5 shadow-sm lg:col-span-5 dark:border-white/[0.1] dark:bg-[#1C1C1E]">
                <h2 class="text-base font-semibold text-[#1D1D1F] dark:text-[#F5F5F7]">Input Simulasi Reservasi</h2>
                <p class="mt-1 text-xs text-[#6E6E73] dark:text-[#98989D]">
                    Uji perubahan status ketersediaan Pendopo dan Lesehan pada tanggal tertentu.
                </p>

                <form method="POST" action="{{ route('reservations.store') }}" class="mt-4 space-y-4">
                    @csrf

                    <div>
                        <label for="spot_id" class="block text-xs font-semibold text-[#1D1D1F] dark:text-[#F5F5F7]">
                            Pilih Pendopo / Lesehan
                        </label>
                        <select
                            id="spot_id"
                            name="spot_id"
                            required
                            class="mt-1.5 w-full rounded-[14px] border border-black/10 bg-black/[0.04] px-3.5 py-2.5 text-sm text-[#1D1D1F] focus:border-[#0284C7] focus:bg-white focus:outline-none dark:border-white/15 dark:bg-white/[0.08] dark:text-[#F5F5F7] dark:focus:border-[#38BDF8] dark:focus:bg-[#2C2C2E]"
                        >
                            <option value="">-- Pilih Spot --</option>
                            <optgroup label="Pendopo">
                                @foreach ($pendopoSpots as $spot)
                                    <option
                                        value="{{ $spot->getId() }}"
                                        @selected((string) $chosenSpotId === (string) $spot->getId())
                                    >
                                        {{ $spot->getName() }} ({{ $spot->isAvailable() ? 'Tersedia' : 'Tereservasi' }})
                                    </option>
                                @endforeach
                            </optgroup>
                            <optgroup label="Lesehan">
                                @foreach ($lesehanSpots as $spot)
                                    <option
                                        value="{{ $spot->getId() }}"
                                        @selected((string) $chosenSpotId === (string) $spot->getId())
                                    >
                                        {{ $spot->getName() }} ({{ $spot->isAvailable() ? 'Tersedia' : 'Tereservasi' }})
                                    </option>
                                @endforeach
                            </optgroup>
                        </select>
                    </div>

                    <div>
                        <label for="reservation_date" class="block text-xs font-semibold text-[#1D1D1F] dark:text-[#F5F5F7]">
                            Tanggal Reservasi
                        </label>
                        <input
                            id="reservation_date"
                            type="date"
                            name="reservation_date"
                            value="{{ old('reservation_date', $selectedDate) }}"
                            required
                            class="mt-1.5 w-full rounded-[14px] border border-black/10 bg-black/[0.04] px-3.5 py-2.5 text-sm text-[#1D1D1F] focus:border-[#0284C7] focus:bg-white focus:outline-none dark:border-white/15 dark:bg-white/[0.08] dark:text-[#F5F5F7] dark:focus:border-[#38BDF8]"
                        />
                    </div>

                    <div>
                        <label for="guest_name" class="block text-xs font-semibold text-[#1D1D1F] dark:text-[#F5F5F7]">
                            Nama Pemesan / Rombongan
                        </label>
                        <input
                            id="guest_name"
                            type="text"
                            name="guest_name"
                            maxlength="100"
                            value="{{ old('guest_name') }}"
                            placeholder="Contoh: Keluarga Besar Wijaya / SDN 2 Klaten"
                            required
                            class="mt-1.5 w-full rounded-[14px] border border-black/10 bg-black/[0.04] px-3.5 py-2.5 text-sm text-[#1D1D1F] placeholder:text-[#6E6E73] focus:border-[#0284C7] focus:bg-white focus:outline-none dark:border-white/15 dark:bg-white/[0.08] dark:text-[#F5F5F7] dark:placeholder:text-[#98989D] dark:focus:border-[#38BDF8]"
                        />
                    </div>

                    <button
                        type="submit"
                        class="w-full rounded-full bg-[#0284C7] px-4 py-2.5 text-sm font-semibold text-white shadow-sm transition hover:bg-[#0369A1] active:scale-[0.99] dark:bg-[#38BDF8] dark:text-[#082F49] dark:hover:bg-[#0EA5E9]"
                    >
                        Simpan Reservasi
                    </button>
                </form>

                <p class="mt-4 flex items-start gap-2 rounded-[14px] bg-black/[0.04] px-3.5 py-2.5 text-xs text-[#6E6E73] dark:bg-white/[0.06] dark:text-[#98989D]">
                    <span class="mt-1 h-2 w-2 shrink-0 rounded-full bg-[#D97706]"></span>
                    <span>Area Gazebo bersifat bebas (siapa cepat dia dapat) sehingga tidak memerlukan reservasi.</span>
                </p>
            </section>

            <section class="rounded-[24px] border border-black/[0.08] bg-white p-5 shadow-sm lg:col-span-7 dark:border-white/[0.1] dark:bg-[#1C1C1E]">
                <div class="flex items-center justify-between gap-2">
                    <div>
                        <h2 class="text-base font-semibold text-[#1D1D1F] dark:text-[#F5F5F7]">Daftar Reservasi ({{ $selectedDate }})</h2>
                        <p class="text-xs text-[#6E6E73] dark:text-[#98989D]">Batalkan reservasi aktif untuk mengembalikan status spot menjadi tersedia.</p>
                    </div>
                    <span class="text-xs font-medium text-[#6E6E73] dark:text-[#98989D]">
                        {{ $reservations->count() }} catatan
                    </span>
                </div>

                @if ($reservations->isEmpty())
                    <div class="mt-6 rounded-[14px] border border-dashed border-black/15 bg-black/[0.02] px-4 py-10 text-center dark:border-white/15 dark:bg-white/[0.03]">
                        <p class="text-sm font-semibold text-[#1D1D1F] dark:text-[#F5F5F7]">Belum ada reservasi pada tanggal {{ $selectedDate }}</p>
                        <p class="mt-1 text-xs text-[#6E6E73] dark:text-[#98989D]">Semua Pendopo dan Lesehan berstatus Tersedia.</p>
                    </div>
                @else
                    <div class="mt-4 space-y-2">
                        @foreach ($reservations as $reservation)
                            <div class="flex flex-col gap-3 rounded-[14px] border border-black/[0.07] bg-black/[0.02] px-4 py-3.5 sm:flex-row sm:items-center sm:justify-between dark:border-white/[0.08] dark:bg-white/[0.04]">
                                <div class="min-w-0">
                                    <p class="text-sm font-semibold text-[#1D1D1F] dark:text-[#F5F5F7]">
                                        {{ $reservation->spot?->name ?? 'Spot' }}
                                    </p>
                                    <p class="mt-0.5 flex flex-wrap items-center gap-1.5 text-xs text-[#6E6E73] dark:text-[#98989D]">
                                        <span class="h-2 w-2 shrink-0 rounded-full {{ $reservation->status === 'reserved' ? 'bg-[#DC2626]' : 'bg-[#6E6E73]' }}"></span>
                                        <span>{{ $reservation->status === 'reserved' ? 'Tereservasi' : 'Dibatalkan' }}</span>
                                        <span>&middot;</span>
                                        <span>{{ ucfirst((string) $reservation->spot?->category) }}</span>
                                        <span>&middot;</span>
                                        <span class="font-medium text-[#1D1D1F] dark:text-[#F5F5F7]">{{ $reservation->guest_name }}</span>
                                    </p>
                                </div>

                                @if ($reservation->status === 'reserved')
                                    <form method="POST" action="{{ route('reservations.cancel', $reservation) }}">
                                        @csrf
                                        @method('PATCH')
                                        <button
                                            type="submit"
                                            class="rounded-full border border-red-500/30 bg-red-500/10 px-3.5 py-1.5 text-xs font-semibold text-red-600 transition hover:bg-red-600 hover:text-white dark:text-red-400 dark:hover:bg-red-500 dark:hover:text-white"
                                        >
                                            Batalkan
                                        </button>
                                    </form>
                                @endif
                            </div>
                        @endforeach
                    </div>
                @endif

                <div class="mt-6 border-t border-black/[0.07] pt-4 dark:border-white/[0.1]">
                    <h3 class="text-xs font-semibold text-[#6E6E73] dark:text-[#98989D]">Status Ketersediaan Semua Spot</h3>
                    <div class="mt-2.5 grid grid-cols-2 gap-2 sm:grid-cols-3">
                        @foreach ($reservableSpots as $spot)
                            @php
                                $meta = $spot->getStatusMeta();
                            @endphp
                            <div class="flex items-center justify-between gap-2 rounded-[14px] border border-black/[0.06] bg-black/[0.02] px-3 py-2 dark:border-white/[0.08] dark:bg-white/[0.04]">
                                <span class="truncate text-xs font-medium text-[#1D1D1F] dark:text-[#F5F5F7]">{{ $spot->getName() }}</span>
                                <span
                                    class="h-2 w-2 shrink-0 rounded-full"
                                    title="{{ $meta['label'] }}"
                                    style="background-color: {{ $meta['color'] }};"
                                ></span>
                            </div>
                        @endforeach
                    </div>
                </div>
            </section>
        </div>
    </div>
</body>
</html>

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
    @endif
</head>
<body class="min-h-screen bg-[#eef5f0] text-slate-800 antialiased">
    <div class="mx-auto max-w-6xl px-4 py-6 sm:px-6 lg:px-8">
        <header class="flex flex-col gap-4 rounded-2xl border border-emerald-950/10 bg-white/95 p-5 shadow-sm sm:flex-row sm:items-center sm:justify-between">
            <div class="flex flex-col gap-2 sm:flex-row sm:items-center sm:gap-4">
                <a
                    href="{{ route('map.index', ['date' => $selectedDate]) }}"
                    class="inline-flex w-fit items-center gap-2 rounded-xl border border-slate-200 bg-slate-50 px-3.5 py-2 text-xs font-semibold text-slate-700 transition hover:border-emerald-400 hover:bg-emerald-50 hover:text-emerald-800"
                >
                    <span>&larr;</span>
                    <span>Kembali ke Denah</span>
                </a>
                <div>
                    <h1 class="text-lg font-bold text-slate-900 sm:text-xl">Simulasi Reservasi</h1>
                    <p class="text-xs text-slate-500">Pendopo &amp; Lesehan Janti Park Klaten</p>
                </div>
            </div>

            <form method="GET" action="{{ route('reservations.index') }}" class="flex items-center gap-2">
                <label for="filter-date" class="text-xs font-semibold text-slate-600">Tanggal:</label>
                <input
                    id="filter-date"
                    type="date"
                    name="date"
                    value="{{ $selectedDate }}"
                    onchange="this.form.submit()"
                    class="rounded-xl border border-slate-200 bg-slate-50 px-3 py-2 text-xs font-semibold text-slate-800 focus:border-emerald-500 focus:bg-white focus:outline-none"
                />
                <button
                    type="submit"
                    class="rounded-xl bg-slate-800 px-3 py-2 text-xs font-semibold text-white transition hover:bg-emerald-700"
                >
                    Lihat
                </button>
            </form>
        </header>

        @if (session('success'))
            <div class="mt-4 rounded-2xl border border-emerald-200 bg-emerald-50 px-4 py-3 text-sm font-medium text-emerald-800 shadow-sm">
                {{ session('success') }}
            </div>
        @endif

        @if ($errors->any())
            <div class="mt-4 rounded-2xl border border-red-200 bg-red-50 px-4 py-3 text-sm text-red-700 shadow-sm">
                <ul class="list-disc space-y-1 pl-5 font-medium">
                    @foreach ($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        <section class="mt-5 grid grid-cols-1 gap-4 sm:grid-cols-3">
            <div class="rounded-2xl border border-emerald-950/10 bg-white p-4 shadow-sm">
                <p class="text-xs font-semibold tracking-wide text-slate-400 uppercase">Total Pendopo &amp; Lesehan</p>
                <p class="mt-1 text-2xl font-bold text-slate-900">{{ $totalCount }}</p>
            </div>
            <div class="rounded-2xl border border-emerald-200 bg-white p-4 shadow-sm">
                <p class="text-xs font-semibold tracking-wide text-emerald-600 uppercase">Tersedia ({{ $selectedDate }})</p>
                <p class="mt-1 text-2xl font-bold text-emerald-600">{{ $availableCount }}</p>
            </div>
            <div class="rounded-2xl border border-red-200 bg-white p-4 shadow-sm">
                <p class="text-xs font-semibold tracking-wide text-red-600 uppercase">Tereservasi ({{ $selectedDate }})</p>
                <p class="mt-1 text-2xl font-bold text-red-600">{{ $reservedCount }}</p>
            </div>
        </section>

        @php
            $pendopoSpots = $reservableSpots->filter(fn ($spot) => $spot->getCategory() === 'pendopo');
            $lesehanSpots = $reservableSpots->filter(fn ($spot) => $spot->getCategory() === 'lesehan');
            $chosenSpotId = old('spot_id', $selectedSpotId);
        @endphp

        <div class="mt-6 grid grid-cols-1 gap-6 lg:grid-cols-12">
            <section class="rounded-2xl border border-emerald-950/10 bg-white p-5 shadow-sm lg:col-span-5">
                <h2 class="text-base font-bold text-slate-900">Input Simulasi Reservasi</h2>
                <p class="mt-1 text-xs text-slate-500">
                    Uji perubahan status pin hijau (Tersedia) menjadi merah (Tereservasi) secara real-time di denah.
                </p>

                <form method="POST" action="{{ route('reservations.store') }}" class="mt-4 space-y-4">
                    @csrf

                    <div>
                        <label for="spot_id" class="block text-xs font-semibold text-slate-700">
                            Pilih Pendopo / Lesehan
                        </label>
                        <select
                            id="spot_id"
                            name="spot_id"
                            required
                            class="mt-1.5 w-full rounded-xl border border-slate-200 bg-slate-50 px-3 py-2.5 text-sm text-slate-800 focus:border-emerald-500 focus:bg-white focus:outline-none"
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
                        <label for="reservation_date" class="block text-xs font-semibold text-slate-700">
                            Tanggal Reservasi
                        </label>
                        <input
                            id="reservation_date"
                            type="date"
                            name="reservation_date"
                            value="{{ old('reservation_date', $selectedDate) }}"
                            required
                            class="mt-1.5 w-full rounded-xl border border-slate-200 bg-slate-50 px-3 py-2.5 text-sm text-slate-800 focus:border-emerald-500 focus:bg-white focus:outline-none"
                        />
                    </div>

                    <div>
                        <label for="guest_name" class="block text-xs font-semibold text-slate-700">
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
                            class="mt-1.5 w-full rounded-xl border border-slate-200 bg-slate-50 px-3 py-2.5 text-sm text-slate-800 placeholder:text-slate-400 focus:border-emerald-500 focus:bg-white focus:outline-none"
                        />
                    </div>

                    <button
                        type="submit"
                        class="w-full rounded-xl bg-emerald-600 px-4 py-2.5 text-sm font-semibold text-white shadow-sm transition hover:bg-emerald-700 active:scale-[0.99]"
                    >
                        Simpan Reservasi
                    </button>
                </form>

                <p class="mt-4 rounded-xl border border-amber-200 bg-amber-50 px-3 py-2.5 text-xs text-amber-800">
                    Catatan: Area Gazebo bersifat bebas (siapa cepat dia dapat) sehingga tidak memerlukan reservasi.
                </p>
            </section>

            <section class="rounded-2xl border border-emerald-950/10 bg-white p-5 shadow-sm lg:col-span-7">
                <div class="flex items-center justify-between gap-2">
                    <div>
                        <h2 class="text-base font-bold text-slate-900">Daftar Reservasi ({{ $selectedDate }})</h2>
                        <p class="text-xs text-slate-500">Batalkan reservasi aktif untuk mengembalikan pin menjadi hijau di denah.</p>
                    </div>
                    <span class="rounded-full bg-slate-100 px-3 py-1 text-xs font-semibold text-slate-600">
                        {{ $reservations->count() }} catatan
                    </span>
                </div>

                @if ($reservations->isEmpty())
                    <div class="mt-6 rounded-2xl border border-dashed border-slate-200 bg-slate-50 px-4 py-10 text-center">
                        <p class="text-sm font-semibold text-slate-600">Belum ada reservasi pada tanggal {{ $selectedDate }}</p>
                        <p class="mt-1 text-xs text-slate-400">Semua Pendopo dan Lesehan berstatus Tersedia.</p>
                    </div>
                @else
                    <div class="mt-4 divide-y divide-slate-100 overflow-hidden rounded-xl border border-slate-100">
                        @foreach ($reservations as $reservation)
                            <div class="flex flex-col gap-3 bg-white px-4 py-3.5 sm:flex-row sm:items-center sm:justify-between">
                                <div class="min-w-0">
                                    <div class="flex flex-wrap items-center gap-2">
                                        <p class="text-sm font-bold text-slate-900">{{ $reservation->spot?->name ?? 'Spot' }}</p>
                                        <span class="rounded-md bg-slate-100 px-2 py-0.5 text-[10px] font-semibold tracking-wide text-slate-600 uppercase">
                                            {{ $reservation->spot?->category }}
                                        </span>
                                        @if ($reservation->status === 'reserved')
                                            <span class="rounded-full border border-red-200 bg-red-50 px-2.5 py-0.5 text-[11px] font-semibold text-red-700">
                                                Tereservasi
                                            </span>
                                        @else
                                            <span class="rounded-full border border-slate-200 bg-slate-100 px-2.5 py-0.5 text-[11px] font-semibold text-slate-500">
                                                Dibatalkan
                                            </span>
                                        @endif
                                    </div>
                                    <p class="mt-1 text-xs text-slate-600">
                                        Pemesan: <span class="font-semibold text-slate-800">{{ $reservation->guest_name }}</span>
                                    </p>
                                </div>

                                @if ($reservation->status === 'reserved')
                                    <form method="POST" action="{{ route('reservations.cancel', $reservation) }}">
                                        @csrf
                                        @method('PATCH')
                                        <button
                                            type="submit"
                                            class="rounded-xl border border-red-200 bg-red-50 px-3 py-1.5 text-xs font-semibold text-red-700 transition hover:bg-red-600 hover:text-white"
                                        >
                                            Batalkan
                                        </button>
                                    </form>
                                @endif
                            </div>
                        @endforeach
                    </div>
                @endif

                <div class="mt-6 border-t border-slate-100 pt-4">
                    <h3 class="text-xs font-semibold tracking-wide text-slate-500 uppercase">Status Ketersediaan Semua Spot</h3>
                    <div class="mt-2.5 grid grid-cols-2 gap-2 sm:grid-cols-3">
                        @foreach ($reservableSpots as $spot)
                            @php
                                $meta = $spot->getStatusMeta();
                            @endphp
                            <div class="flex items-center justify-between gap-2 rounded-xl border border-slate-100 bg-slate-50/70 px-2.5 py-2">
                                <span class="truncate text-xs font-medium text-slate-700">{{ $spot->getName() }}</span>
                                <span
                                    class="h-2.5 w-2.5 shrink-0 rounded-full"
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

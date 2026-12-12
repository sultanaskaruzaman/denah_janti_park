<?php

declare(strict_types=1);

namespace App\Http\Controllers;

use App\Domain\Map\SpotFactory;
use App\Domain\Map\Spots\ReservableSpot;
use App\Models\Reservation;
use App\Models\Spot;
use DateTimeImmutable;
use Illuminate\Contracts\View\View;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Carbon;

class ReservationController extends Controller
{
    public function index(Request $request): View
    {
        $selectedDate = $this->resolveTargetDate($request->query('date'));
        $selectedSpotId = $request->integer('spot_id') ?: null;

        $reservableSpots = Spot::with(['photos', 'reservations'])
            ->where('type', 'reservable')
            ->orderByRaw("CASE WHEN category = 'pendopo' THEN 0 ELSE 1 END")
            ->orderBy('name')
            ->get()
            ->map(static fn (Spot $spot): ReservableSpot => SpotFactory::fromModel($spot, $selectedDate))
            ->values();

        $totalCount = $reservableSpots->count();
        $availableCount = $reservableSpots->filter(
            static fn (ReservableSpot $spot): bool => $spot->isAvailable(),
        )->count();
        $reservedCount = $totalCount - $availableCount;

        $reservations = Reservation::with('spot')
            ->whereDate('reservation_date', $selectedDate)
            ->orderByRaw("CASE WHEN status = 'reserved' THEN 0 ELSE 1 END")
            ->latest('id')
            ->get();

        return view('reservations.index', [
            'selectedDate' => $selectedDate,
            'selectedSpotId' => $selectedSpotId,
            'reservableSpots' => $reservableSpots,
            'reservations' => $reservations,
            'totalCount' => $totalCount,
            'availableCount' => $availableCount,
            'reservedCount' => $reservedCount,
        ]);
    }

    public function store(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'spot_id' => ['required', 'integer', 'exists:spots,id'],
            'reservation_date' => ['required', 'date'],
            'guest_name' => ['required', 'string', 'max:100'],
        ]);

        $reservationDate = Carbon::parse($validated['reservation_date'])->toDateString();
        $spot = Spot::with('reservations')->findOrFail((int) $validated['spot_id']);
        $domainSpot = SpotFactory::fromModel($spot, $reservationDate);

        if (! $domainSpot->canBeReserved() || ! ($domainSpot instanceof ReservableSpot)) {
            return back()
                ->withInput()
                ->withErrors(['spot_id' => "{$spot->name} tidak mendukung reservasi."]);
        }

        if (! $domainSpot->isAvailable()) {
            return back()
                ->withInput()
                ->withErrors(['spot_id' => "{$spot->name} sudah tereservasi pada tanggal {$reservationDate}."]);
        }

        Reservation::create([
            'spot_id' => $spot->id,
            'reservation_date' => $reservationDate,
            'guest_name' => trim($validated['guest_name']),
            'status' => 'reserved',
        ]);

        return redirect()
            ->route('reservations.index', ['date' => $reservationDate])
            ->with('success', "Reservasi {$spot->name} atas nama {$validated['guest_name']} untuk {$reservationDate} berhasil disimpan.");
    }

    public function cancel(Reservation $reservation): RedirectResponse
    {
        $reservation->update(['status' => 'cancelled']);

        $date = $reservation->reservation_date?->toDateString() ?? now()->toDateString();
        $spotName = $reservation->spot?->name ?? 'Spot';

        return redirect()
            ->route('reservations.index', ['date' => $date])
            ->with('success', "Reservasi {$spotName} atas nama {$reservation->guest_name} telah dibatalkan.");
    }

    private function resolveTargetDate(mixed $rawDate): string
    {
        if (is_string($rawDate)) {
            $parsed = DateTimeImmutable::createFromFormat('Y-m-d', $rawDate);

            if ($parsed !== false && $parsed->format('Y-m-d') === $rawDate) {
                return $rawDate;
            }
        }

        return now()->toDateString();
    }
}

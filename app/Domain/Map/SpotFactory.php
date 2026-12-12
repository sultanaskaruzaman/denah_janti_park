<?php

declare(strict_types=1);

namespace App\Domain\Map;

use App\Domain\Map\Spots\AbstractSpot;
use App\Domain\Map\Spots\FacilitySpot;
use App\Domain\Map\Spots\ReservableSpot;
use App\Domain\Map\Spots\ZoneAreaSpot;
use App\Models\Reservation;
use App\Models\Spot;
use App\Models\SpotPhoto;
use InvalidArgumentException;

class SpotFactory
{
    public static function fromModel(Spot $spot, ?string $date = null): AbstractSpot
    {
        $coordinate = new Coordinate($spot->pos_x, $spot->pos_y);
        $photos = self::extractPhotos($spot);

        return match ($spot->type) {
            'reservable' => self::createReservableSpot($spot, $coordinate, $photos, $date ?? now()->toDateString()),
            'zone' => new ZoneAreaSpot(
                id: $spot->id,
                name: $spot->name,
                slug: $spot->slug,
                category: $spot->category,
                coordinate: $coordinate,
                description: $spot->description,
                photos: $photos,
                polygonPoints: (string) ($spot->polygon_points ?? ''),
            ),
            'facility' => new FacilitySpot(
                id: $spot->id,
                name: $spot->name,
                slug: $spot->slug,
                category: $spot->category,
                coordinate: $coordinate,
                description: $spot->description,
                photos: $photos,
            ),
            default => throw new InvalidArgumentException("Unsupported spot type: {$spot->type}"),
        };
    }

    /**
     * @param  list<array{id: int, image_path: string, caption: ?string, sort_order: int}>  $photos
     */
    private static function createReservableSpot(
        Spot $spot,
        Coordinate $coordinate,
        array $photos,
        string $targetDate,
    ): ReservableSpot {
        $activeReservation = self::findActiveReservation($spot, $targetDate);

        return new ReservableSpot(
            id: $spot->id,
            name: $spot->name,
            slug: $spot->slug,
            category: $spot->category,
            coordinate: $coordinate,
            description: $spot->description,
            photos: $photos,
            isReserved: $activeReservation !== null,
            reservedBy: $activeReservation?->guest_name,
        );
    }

    private static function findActiveReservation(Spot $spot, string $targetDate): ?Reservation
    {
        if ($spot->relationLoaded('reservations')) {
            /** @var ?Reservation $match */
            $match = $spot->reservations->first(
                static fn (Reservation $reservation): bool => $reservation->status === 'reserved'
                    && $reservation->reservation_date?->toDateString() === $targetDate
            );

            return $match;
        }

        /** @var ?Reservation $match */
        $match = $spot->reservations()
            ->whereDate('reservation_date', $targetDate)
            ->where('status', 'reserved')
            ->first();

        return $match;
    }

    /**
     * @return list<array{id: int, image_path: string, caption: ?string, sort_order: int}>
     */
    private static function extractPhotos(Spot $spot): array
    {
        $photos = $spot->photos->sortBy('sort_order')->values();

        return $photos->map(static fn (SpotPhoto $photo): array => [
            'id' => $photo->id,
            'image_path' => $photo->image_path,
            'caption' => $photo->caption,
            'sort_order' => $photo->sort_order,
        ])->all();
    }
}

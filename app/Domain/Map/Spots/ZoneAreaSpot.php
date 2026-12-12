<?php

declare(strict_types=1);

namespace App\Domain\Map\Spots;

use App\Domain\Map\Coordinate;

class ZoneAreaSpot extends AbstractSpot
{
    private string $polygonPoints;

    /**
     * @param  list<array{id: int, image_path: string, caption: ?string, sort_order: int}>  $photos
     */
    public function __construct(
        int $id,
        string $name,
        string $slug,
        string $category,
        Coordinate $coordinate,
        ?string $description = null,
        array $photos = [],
        string $polygonPoints = '',
    ) {
        parent::__construct($id, $name, $slug, $category, $coordinate, $description, $photos);
        $this->polygonPoints = trim($polygonPoints);
    }

    public function getPolygonPoints(): string
    {
        return $this->polygonPoints;
    }

    public function canBeReserved(): bool
    {
        return false;
    }

    public function getRenderMode(): string
    {
        return 'polygon';
    }

    /**
     * @return array{status: string, label: string, color: string}
     */
    public function getStatusMeta(): array
    {
        return [
            'status' => 'free_zone',
            'label' => 'Siapa Cepat Dia Dapat',
            'color' => '#d97706',
        ];
    }

    /**
     * @return array<string, mixed>
     */
    public function toMapPayload(): array
    {
        return [
            ...parent::toMapPayload(),
            'polygon_points' => $this->polygonPoints,
            'reservation_note' => 'Area bebas digunakan tanpa reservasi (siapa cepat dia dapat).',
        ];
    }
}

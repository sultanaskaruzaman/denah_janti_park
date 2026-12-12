<?php

declare(strict_types=1);

namespace App\Domain\Map\Spots;

use App\Domain\Map\Coordinate;

class ReservableSpot extends AbstractSpot
{
    private bool $isReserved;

    private ?string $reservedBy;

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
        bool $isReserved = false,
        ?string $reservedBy = null,
    ) {
        parent::__construct($id, $name, $slug, $category, $coordinate, $description, $photos);
        $this->isReserved = $isReserved;
        $this->reservedBy = $isReserved ? $reservedBy : null;
    }

    public function canBeReserved(): bool
    {
        return true;
    }

    public function getRenderMode(): string
    {
        return 'pin';
    }

    public function isAvailable(): bool
    {
        return ! $this->isReserved;
    }

    public function getReservedBy(): ?string
    {
        return $this->reservedBy;
    }

    /**
     * @return array<string, mixed>
     */
    public function getStatusMeta(): array
    {
        if ($this->isReserved) {
            return [
                'status' => 'reserved',
                'label' => 'Tereservasi',
                'color' => '#dc2626',
                'reserved_by' => $this->reservedBy,
            ];
        }

        return [
            'status' => 'available',
            'label' => 'Tersedia',
            'color' => '#16a34a',
        ];
    }
}

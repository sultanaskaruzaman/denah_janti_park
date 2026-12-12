<?php

declare(strict_types=1);

namespace App\Domain\Map\Spots;

class FacilitySpot extends AbstractSpot
{
    public function canBeReserved(): bool
    {
        return false;
    }

    public function getRenderMode(): string
    {
        return 'pin';
    }

    /**
     * @return array{status: string, label: string, color: string}
     */
    public function getStatusMeta(): array
    {
        return [
            'status' => 'open',
            'label' => 'Fasilitas Umum',
            'color' => '#2563eb',
        ];
    }
}

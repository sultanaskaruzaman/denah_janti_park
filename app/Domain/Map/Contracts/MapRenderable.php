<?php

declare(strict_types=1);

namespace App\Domain\Map\Contracts;

interface MapRenderable
{
    public function getRenderMode(): string;

    /**
     * @return array<string, mixed>
     */
    public function toMapPayload(): array;
}

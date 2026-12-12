<?php

declare(strict_types=1);

namespace App\Domain\Map;

use InvalidArgumentException;

class Coordinate
{
    public const MAX_X = 1000;

    public const MAX_Y = 700;

    public function __construct(
        private readonly int $x,
        private readonly int $y,
    ) {
        if ($x < 0 || $x > self::MAX_X || $y < 0 || $y > self::MAX_Y) {
            throw new InvalidArgumentException(
                "Coordinate ({$x}, {$y}) must be within 0..1000 (X) and 0..700 (Y)."
            );
        }
    }

    public function getX(): int
    {
        return $this->x;
    }

    public function getY(): int
    {
        return $this->y;
    }

    public function distanceTo(Coordinate $other): float
    {
        return hypot($this->x - $other->x, $this->y - $other->y);
    }

    public function equals(Coordinate $other): bool
    {
        return $this->x === $other->x && $this->y === $other->y;
    }

    /**
     * @return array{x: int, y: int}
     */
    public function toArray(): array
    {
        return [
            'x' => $this->x,
            'y' => $this->y,
        ];
    }
}

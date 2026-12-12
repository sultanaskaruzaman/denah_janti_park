<?php

declare(strict_types=1);

namespace App\Domain\Map;

use InvalidArgumentException;

class RouteResult
{
    /** @var list<Coordinate> */
    private readonly array $waypoints;

    /**
     * @param  list<Coordinate>  $waypoints
     */
    public function __construct(
        array $waypoints,
        private readonly float $totalDistance,
        private readonly int $estimatedMinutes,
    ) {
        foreach ($waypoints as $waypoint) {
            if (! $waypoint instanceof Coordinate) {
                throw new InvalidArgumentException('All waypoints must be instances of Coordinate.');
            }
        }

        $this->waypoints = array_values($waypoints);
    }

    /**
     * @return list<Coordinate>
     */
    public function getWaypoints(): array
    {
        return $this->waypoints;
    }

    public function getTotalDistance(): float
    {
        return $this->totalDistance;
    }

    public function getEstimatedMinutes(): int
    {
        return $this->estimatedMinutes;
    }

    public function toSvgPolylinePoints(): string
    {
        return implode(' ', array_map(
            static fn (Coordinate $point): string => "{$point->getX()},{$point->getY()}",
            $this->waypoints,
        ));
    }

    /**
     * @return array{
     *     waypoints: list<array{x: int, y: int}>,
     *     total_distance: float,
     *     estimated_minutes: int,
     *     svg_polyline_points: string
     * }
     */
    public function toArray(): array
    {
        return [
            'waypoints' => array_map(
                static fn (Coordinate $point): array => $point->toArray(),
                $this->waypoints,
            ),
            'total_distance' => round($this->totalDistance, 2),
            'estimated_minutes' => $this->estimatedMinutes,
            'svg_polyline_points' => $this->toSvgPolylinePoints(),
        ];
    }
}

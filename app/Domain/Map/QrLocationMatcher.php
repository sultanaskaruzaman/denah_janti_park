<?php

declare(strict_types=1);

namespace App\Domain\Map;

use App\Models\QrCheckpoint;

class QrLocationMatcher
{
    public function extractCode(string $rawInput): string
    {
        $trimmed = trim($rawInput);

        if ($trimmed === '') {
            return '';
        }

        if (str_contains($trimmed, '://') || str_starts_with($trimmed, '/')) {
            $parsedUrl = parse_url($trimmed);

            if (isset($parsedUrl['query'])) {
                parse_str($parsedUrl['query'], $queryParams);
                if (isset($queryParams['checkpoint']) && is_string($queryParams['checkpoint'])) {
                    return strtoupper(trim($queryParams['checkpoint']));
                }
            }

            if (isset($parsedUrl['path'])) {
                $segments = array_values(array_filter(
                    explode('/', rawurldecode($parsedUrl['path'])),
                    static fn (string $segment): bool => $segment !== '',
                ));

                if ($segments !== []) {
                    return strtoupper(trim($segments[array_key_last($segments)]));
                }
            }
        }

        return strtoupper($trimmed);
    }

    /**
     * @return ?array{code: string, location_name: string, x: int, y: int}
     */
    public function match(string $rawInput): ?array
    {
        $code = $this->extractCode($rawInput);

        if ($code === '') {
            return null;
        }

        $checkpoint = QrCheckpoint::query()
            ->where('code', $code)
            ->first();

        if (! $checkpoint) {
            return null;
        }

        $coordinate = new Coordinate($checkpoint->pos_x, $checkpoint->pos_y);

        return [
            'code' => $checkpoint->code,
            'location_name' => $checkpoint->location_name,
            'x' => $coordinate->getX(),
            'y' => $coordinate->getY(),
        ];
    }
}

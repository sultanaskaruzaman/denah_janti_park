<?php

declare(strict_types=1);

namespace App\Http\Controllers;

use App\Domain\Map\Coordinate;
use App\Domain\Map\QrLocationMatcher;
use App\Domain\Map\ShortestPathFinder;
use App\Domain\Map\SpotFactory;
use App\Domain\Map\Spots\AbstractSpot;
use App\Domain\Map\SpotSearchService;
use App\Models\QrCheckpoint;
use App\Models\Spot;
use DateTimeImmutable;
use Illuminate\Contracts\View\View;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class MapController extends Controller
{
    public function index(Request $request, QrLocationMatcher $matcher): View
    {
        $date = $this->resolveTargetDate($request->query('date'));

        $spotsPayload = Spot::with(['photos', 'reservations'])
            ->get()
            ->map(static fn (Spot $spot): array => SpotFactory::fromModel($spot, $date)->toMapPayload())
            ->values()
            ->all();

        $checkpointParam = $request->query('checkpoint');
        $activeCheckpoint = is_string($checkpointParam) && trim($checkpointParam) !== ''
            ? $matcher->match($checkpointParam)
            : null;

        if ($activeCheckpoint !== null) {
            $defaultOrigin = [
                'x' => $activeCheckpoint['x'],
                'y' => $activeCheckpoint['y'],
                'label' => $activeCheckpoint['location_name'],
                'code' => $activeCheckpoint['code'],
            ];
        } else {
            $checkpoint = QrCheckpoint::query()->where('code', 'JP-LOKET-01')->first()
                ?? QrCheckpoint::query()->first();

            $defaultOrigin = $checkpoint
                ? [
                    'x' => $checkpoint->pos_x,
                    'y' => $checkpoint->pos_y,
                    'label' => $checkpoint->location_name,
                    'code' => $checkpoint->code,
                ]
                : [
                    'x' => 500,
                    'y' => 620,
                    'label' => 'Loket Tiket Masuk',
                    'code' => null,
                ];
        }

        $qrCheckpoints = QrCheckpoint::query()
            ->orderBy('code')
            ->get(['code', 'location_name'])
            ->map(static fn (QrCheckpoint $cp): array => [
                'code' => $cp->code,
                'location_name' => $cp->location_name,
            ])
            ->values()
            ->all();

        return view('map.index', [
            'mapAssetUrl' => $this->resolvePublicAsset('assets/map/denah-janti-park'),
            'logoAssetUrl' => $this->resolvePublicAsset('assets/logo/logo-janti-park'),
            'userPinAssetUrl' => $this->resolvePublicAsset('assets/icons/user-pin'),
            'canvasWidth' => Coordinate::MAX_X,
            'canvasHeight' => Coordinate::MAX_Y,
            'selectedDate' => $date,
            'spotsPayload' => $spotsPayload,
            'defaultOrigin' => $defaultOrigin,
            'activeCheckpoint' => $activeCheckpoint,
            'qrCheckpoints' => $qrCheckpoints,
        ]);
    }

    public function spots(Request $request): JsonResponse
    {
        $date = $this->resolveTargetDate($request->query('date'));

        $spotsPayload = Spot::with(['photos', 'reservations'])
            ->get()
            ->map(static fn (Spot $spot): array => SpotFactory::fromModel($spot, $date)->toMapPayload())
            ->values()
            ->all();

        return response()->json([
            'date' => $date,
            'spots' => $spotsPayload,
        ]);
    }

    public function route(Request $request): JsonResponse
    {
        $validated = $request->validate([
            'from_x' => ['required', 'integer', 'min:0', 'max:'.Coordinate::MAX_X],
            'from_y' => ['required', 'integer', 'min:0', 'max:'.Coordinate::MAX_Y],
            'to_spot_id' => ['required', 'integer', 'exists:spots,id'],
        ]);

        $destinationSpot = Spot::query()->findOrFail((int) $validated['to_spot_id']);
        $origin = new Coordinate((int) $validated['from_x'], (int) $validated['from_y']);
        $destination = new Coordinate($destinationSpot->pos_x, $destinationSpot->pos_y);

        $routeResult = ShortestPathFinder::fromDatabase()->find($origin, $destination);

        return response()->json([
            ...$routeResult->toArray(),
            'destination_spot' => [
                'id' => $destinationSpot->id,
                'name' => $destinationSpot->name,
                'slug' => $destinationSpot->slug,
                'category' => $destinationSpot->category,
            ],
        ]);
    }

    public function search(Request $request): JsonResponse
    {
        $query = trim((string) $request->query('q', ''));
        $date = $this->resolveTargetDate($request->query('date'));

        $domainSpots = Spot::with(['photos', 'reservations'])
            ->get()
            ->map(static fn (Spot $spot): AbstractSpot => SpotFactory::fromModel($spot, $date))
            ->values()
            ->all();

        $matchedSpots = $query !== ''
            ? (new SpotSearchService)->search($domainSpots, $query)
            : $domainSpots;

        return response()->json([
            'query' => $query,
            'count' => count($matchedSpots),
            'matched_ids' => array_map(
                static fn (AbstractSpot $spot): int => $spot->getId(),
                $matchedSpots,
            ),
            'results' => array_map(
                static fn (AbstractSpot $spot): array => $spot->toMapPayload(),
                $matchedSpots,
            ),
        ]);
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

    private function resolvePublicAsset(string $baseRelativePath): ?string
    {
        foreach (['svg', 'png'] as $extension) {
            $relativePath = "{$baseRelativePath}.{$extension}";

            if (is_file(public_path($relativePath))) {
                return asset($relativePath);
            }
        }

        return null;
    }
}

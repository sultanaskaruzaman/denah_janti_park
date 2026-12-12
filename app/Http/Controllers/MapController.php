<?php

declare(strict_types=1);

namespace App\Http\Controllers;

use Illuminate\Contracts\View\View;

class MapController extends Controller
{
    public function index(): View
    {
        return view('map.index', [
            'mapAssetUrl' => $this->resolvePublicAsset('assets/map/denah-janti-park'),
            'logoAssetUrl' => $this->resolvePublicAsset('assets/logo/logo-janti-park'),
            'canvasWidth' => 1000,
            'canvasHeight' => 700,
        ]);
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

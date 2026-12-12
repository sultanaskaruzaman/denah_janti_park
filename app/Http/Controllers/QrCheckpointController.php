<?php

declare(strict_types=1);

namespace App\Http\Controllers;

use App\Domain\Map\QrLocationMatcher;
use App\Models\QrCheckpoint;
use Illuminate\Contracts\View\View;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;

class QrCheckpointController extends Controller
{
    public function index(): View
    {
        $checkpoints = QrCheckpoint::query()
            ->orderBy('code')
            ->get()
            ->map(static fn (QrCheckpoint $checkpoint): array => [
                'id' => $checkpoint->id,
                'code' => $checkpoint->code,
                'location_name' => $checkpoint->location_name,
                'pos_x' => $checkpoint->pos_x,
                'pos_y' => $checkpoint->pos_y,
                'scan_url' => route('qr.scan', $checkpoint->code),
            ])
            ->values()
            ->all();

        return view('qr.index', [
            'checkpoints' => $checkpoints,
        ]);
    }

    public function scan(string $code, QrLocationMatcher $matcher): RedirectResponse
    {
        $matched = $matcher->match($code);

        if ($matched !== null) {
            return redirect()->route('map.index', ['checkpoint' => $matched['code']]);
        }

        return redirect()
            ->route('map.index')
            ->with('error', 'Kode QR checkpoint tidak dikenali.');
    }

    public function resolve(Request $request, QrLocationMatcher $matcher): JsonResponse
    {
        $validated = $request->validate([
            'code' => ['required', 'string'],
        ]);

        $matched = $matcher->match($validated['code']);

        if ($matched === null) {
            return response()->json([
                'message' => 'Kode QR checkpoint tidak dikenali.',
            ], 404);
        }

        return response()->json([
            'checkpoint' => $matched,
        ]);
    }
}

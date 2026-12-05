<?php

namespace App\Http\Controllers;

use App\Models\Sale;
use App\Models\TrackedSkin;
use Illuminate\Http\Request;
use Illuminate\View\View;

class AnalyticsController extends Controller
{
    public function __invoke(Request $request): View
    {
        $skins = TrackedSkin::orderBy('market_hash_name')->pluck('market_hash_name');

        $selected = in_array($request->input('skin'), $skins->all(), true)
            ? $request->input('skin')
            : $skins->first();

        $query = Sale::query()->whereNotNull('sold_at')->orderBy('sold_at');

        if ($selected) {
            $query->where('market_hash_name', $selected);
        }

        $points = $query->get(['sold_at', 'price', 'float_value']);
        $prices = $points->map(fn (Sale $sale) => (float) $sale->price);

        return view('analytics.index', [
            'skins' => $skins,
            'selected' => $selected,
            'chart' => $points
                ->map(fn (Sale $sale) => [
                    'date' => $sale->sold_at?->format('Y-m-d H:i:s'),
                    'price' => (float) $sale->price,
                    'float' => $sale->float_value === null ? null : (float) $sale->float_value,
                ])
                ->values(),
            'stats' => [
                'average' => $prices->isNotEmpty() ? round($prices->avg(), 2) : 0,
                'highest' => $prices->max() ?? 0,
                'lowest' => $prices->min() ?? 0,
                'total' => $points->count(),
            ],
        ]);
    }
}

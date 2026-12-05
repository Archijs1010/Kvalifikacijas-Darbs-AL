<?php

namespace App\Http\Controllers;

use App\Models\Sale;
use App\Models\TrackedSkin;
use Illuminate\Http\Request;
use Illuminate\View\View;

class SaleController extends Controller
{
    public function index(Request $request): View
    {
        $query = Sale::query();

        if ($request->filled('skin')) {
            $query->where('market_hash_name', $request->string('skin'));
        }

        if ($request->filled('phase')) {
            $query->whereRaw('lower(phase) = ?', [mb_strtolower($request->string('phase'))]);
        }

        $ranges = [
            'min_float' => ['float_value', '>='],
            'max_float' => ['float_value', '<='],
            'min_price' => ['price', '>='],
            'max_price' => ['price', '<='],
        ];

        foreach ($ranges as $key => [$column, $operator]) {
            $value = $request->input($key);

            if (is_string($value) && $value !== '' && is_numeric($value)) {
                $query->where($column, $operator, (float) $value);
            }
        }

        $from = $request->input('from');
        if (is_string($from) && preg_match('/^\d{4}-\d{2}-\d{2}$/', $from)) {
            $query->where('sold_at', '>=', $from.' 00:00:00');
        }

        $to = $request->input('to');
        if (is_string($to) && preg_match('/^\d{4}-\d{2}-\d{2}$/', $to)) {
            $query->where('sold_at', '<=', $to.' 23:59:59');
        }

        $sortColumns = [
            'price' => 'price',
            'float' => 'float_value',
            'seed' => 'paint_seed',
        ];

        $sort = $request->input('sort');
        $sort = is_string($sort) && array_key_exists($sort, $sortColumns) ? $sort : null;
        $direction = $request->input('direction') === 'desc' ? 'desc' : 'asc';

        if ($sort === null) {
            $query->orderByDesc('sold_at');
        } else {
            $query->orderBy($sortColumns[$sort], $direction)->orderByDesc('sold_at');
        }

        $phaseOrder = [
            'Phase 1', 'Phase 2', 'Phase 3', 'Phase 4',
            'Ruby', 'Sapphire', 'Black Pearl', 'Emerald',
        ];

        $phases = collect($phaseOrder)
            ->merge(Sale::query()->whereNotNull('phase')->distinct()->pluck('phase'))
            ->reject(fn (string $phase) => mb_strtolower($phase) === 'pearl')
            ->unique(fn (string $phase) => mb_strtolower($phase))
            ->values()
            ->all();

        return view('sales.index', [
            'sales' => $query->paginate(25)->withQueryString(),
            'skins' => TrackedSkin::orderBy('market_hash_name')->pluck('market_hash_name'),
            'phases' => $phases,
            'filters' => array_merge($request->only([
                'skin',
                'min_float',
                'max_float',
                'min_price',
                'max_price',
                'phase',
                'from',
                'to',
                'sort',
                'direction',
            ]), [
                'sort' => $sort,
                'direction' => $direction,
            ]),
        ]);
    }

    public function show(Sale $sale): View
    {
        return view('sales.show', [
            'sale' => $sale,
            'rawJson' => json_encode($sale->raw_json, JSON_PRETTY_PRINT | JSON_UNESCAPED_SLASHES),
        ]);
    }
}

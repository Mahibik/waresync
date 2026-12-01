<?php

namespace App\Http\Controllers;

use App\Models\Category;
use App\Models\Item;
use App\Models\StockMovement;

class DashboardController extends Controller
{
    public function __invoke()
    {
        $counts = Item::counts();
        $totalStock = (int) Item::sum('current_stock');

        // Pergerakan 7 hari terakhir
        $sums = StockMovement::selectRaw('moved_at, type, SUM(quantity) as q')
            ->whereDate('moved_at', '>=', today()->subDays(6))
            ->groupBy('moved_at', 'type')->get()
            ->mapWithKeys(fn ($r) => [$r->moved_at->toDateString().'|'.$r->type => (int) $r->q]);

        $chart = collect(range(6, 0))->map(fn ($n) => today()->subDays($n))->map(fn ($d) => [
            'label' => $d->format('d/m'),
            'in' => $sums[$d->toDateString().'|in'] ?? 0,
            'out' => $sums[$d->toDateString().'|out'] ?? 0,
        ]);

        // Komposisi stok per kategori
        $comp = Category::withSum('items', 'current_stock')->get()
            ->filter(fn ($c) => $c->items_sum_current_stock > 0)
            ->map(fn ($c) => [
                'name' => $c->name,
                'qty' => (int) $c->items_sum_current_stock,
                'pct' => round($c->items_sum_current_stock / max(1, $totalStock) * 100, 1),
            ])->values();

        return view('dashboard', [
            'counts' => $counts,
            'totalStock' => $totalStock,
            'in7' => $chart->sum('in'),
            'out7' => $chart->sum('out'),
            'chart' => $chart,
            'cmax' => max(1, $chart->max(fn ($c) => max($c['in'], $c['out']))),
            'comp' => $comp,
            'palette' => ['#6D91F5', '#55D99A', '#F4C66A', '#B9A0F5', '#78A7F7', '#F07878'],
            'today' => $chart->last(),
            'attention' => Item::with('unit')->whereColumn('current_stock', '<=', 'min_stock')->orderBy('current_stock')->limit(6)->get(),
            'recent' => StockMovement::with(['item.unit', 'user'])->latest('moved_at')->latest('id')->limit(6)->get(),
        ]);
    }
}

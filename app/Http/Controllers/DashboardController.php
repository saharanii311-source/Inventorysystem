<?php

namespace App\Http\Controllers;

use App\Models\Product;
use App\Models\StockMovement;
use Illuminate\Support\Facades\DB;
use Illuminate\View\View;

class DashboardController extends Controller
{
    public function __invoke(): View
    {
        $today = now()->toDateString();

        $todayMovements = StockMovement::query()
            ->whereDate('created_at', $today)
            ->select('type', DB::raw('SUM(quantity) as total'))
            ->groupBy('type')
            ->pluck('total', 'type');

        return view('dashboard', [
            'productCount' => Product::count(),
            'goodCount' => Product::where('condition', Product::CONDITION_GOOD)->count(),
            'goodUnits' => (float) Product::where('condition', Product::CONDITION_GOOD)->sum('stock'),
            'damagedCount' => Product::where('condition', Product::CONDITION_DAMAGED)->count(),
            'damagedUnits' => (float) Product::where('condition', Product::CONDITION_DAMAGED)->sum('stock'),
            'lowStockCount' => Product::query()
                ->whereColumn('stock', '<=', 'minimum_stock')
                ->count(),
            'stockInToday' => (float) ($todayMovements[StockMovement::TYPE_IN] ?? 0),
            'stockOutToday' => (float) ($todayMovements[StockMovement::TYPE_OUT] ?? 0),
            'recentMovements' => StockMovement::with(['product', 'user'])
                ->latest()
                ->limit(8)
                ->get(),
            'lowStockProducts' => Product::query()
                ->whereColumn('stock', '<=', 'minimum_stock')
                ->orderBy('stock')
                ->limit(5)
                ->get(),
            'products' => Product::query()
            ->orderBy('name')
            ->paginate(10),
        ]);
    }
}

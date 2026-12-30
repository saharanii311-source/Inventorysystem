<?php

namespace App\Http\Controllers;

use App\Models\Sale;
use Illuminate\Http\Request;
use Illuminate\View\View;

class SaleController extends Controller
{
    public function index(Request $request): View
    {
        $request->validate([
            'date_from' => ['nullable', 'date'],
            'date_to' => ['nullable', 'date'],
        ]);

        $query = Sale::query()
            ->when($request->filled('q'), function ($query) use ($request) {
                $search = $request->string('q')->trim()->toString();
                $query->where(function ($query) use ($search) {
                    $query->where('invoice_no', 'like', "%{$search}%")
                        ->orWhere('customer_name', 'like', "%{$search}%")
                        ->orWhere('customer_phone', 'like', "%{$search}%");
                });
            })
            ->when($request->filled('customer'), fn ($query) => $query->where('customer_name', $request->input('customer')))
            ->when($request->filled('date_from'), fn ($query) => $query->whereDate('created_at', '>=', $request->input('date_from')))
            ->when($request->filled('date_to'), fn ($query) => $query->whereDate('created_at', '<=', $request->input('date_to')));

        $summary = [
            'count' => (clone $query)->count(),
            'total' => (float) (clone $query)->sum('total_amount'),
            'customers' => (clone $query)->distinct()->count('customer_name'),
        ];

        $sales = $query->with('user')
            ->withCount('items')
            ->latest()
            ->paginate(15)
            ->withQueryString();

        return view('sales.index', compact('sales', 'summary'));
    }

    public function show(Sale $sale): View
    {
        $sale->load(['items', 'user']);

        $history = Sale::query()
            ->where('customer_name', $sale->customer_name)
            ->selectRaw('COUNT(*) as trx_count, COALESCE(SUM(total_amount), 0) as trx_total')
            ->first();

        return view('sales.show', compact('sale', 'history'));
    }
}

<?php

namespace App\Http\Controllers;

use App\Models\Product;
use App\Models\StockMovement;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\ValidationException;
use Illuminate\View\View;

class StockMovementController extends Controller
{
    public function index(Request $request): View
    {
        $movements = StockMovement::with(['product', 'user'])
            ->when($request->filled('type') && in_array($request->input('type'), ['in', 'out'], true), function ($query) use ($request) {
                $query->where('type', $request->input('type'));
            })
            ->latest()
            ->paginate(15)
            ->withQueryString();

        return view('movements.index', compact('movements'));
    }

    public function create(string $type): View
    {
        $products = Product::orderBy('name')->get();

        return view('movements.form', compact('type', 'products'));
    }

    public function store(Request $request, string $type): RedirectResponse
    {
        $data = $request->validate([
            'product_id' => ['required', 'integer', 'exists:products,id'],
            'quantity' => ['required', 'numeric', 'gt:0', 'max:9999999999.99'],
            'notes' => ['nullable', 'string', 'max:1000'],
        ]);

        DB::transaction(function () use ($data, $type, $request) {
            $product = Product::query()->lockForUpdate()->findOrFail($data['product_id']);
            $before = (float) $product->stock;
            $quantity = (float) $data['quantity'];

            if ($type === 'keluar' && $quantity > $before) {
                throw ValidationException::withMessages([
                    'quantity' => 'Stok tidak mencukupi. Stok tersedia: '.$product->stock.' '.$product->unit.'.',
                ]);
            }

            $after = $type === 'masuk' ? $before + $quantity : $before - $quantity;

            $product->update(['stock' => $after]);
            $product->stockMovements()->create([
                'user_id' => $request->user()->id,
                'type' => $type === 'masuk' ? StockMovement::TYPE_IN : StockMovement::TYPE_OUT,
                'quantity' => $quantity,
                'stock_before' => $before,
                'stock_after' => $after,
                'notes' => $data['notes'] ?? null,
            ]);
        });

        return redirect()->route('movements.index')->with(
            'success',
            'Transaksi stok '.($type === 'masuk' ? 'masuk' : 'keluar').' berhasil dicatat.'
        );
    }
}

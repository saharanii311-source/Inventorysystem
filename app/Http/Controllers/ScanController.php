<?php

namespace App\Http\Controllers;

use App\Models\Product;
use App\Models\Sale;
use App\Models\StockMovement;
use App\Models\Supplier;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\Rule;
use Illuminate\Validation\ValidationException;
use Illuminate\View\View;

class ScanController extends Controller
{
    public function index(): View
    {
        return view('scan.index', [
            'suppliers' => Supplier::query()->orderBy('name')->get(['id', 'name']),
        ]);
    }

    /** Cari produk berdasarkan SKU hasil scan / baca QR. */
    public function lookup(Request $request): JsonResponse
    {
        $sku = trim((string) $request->query('sku', ''));
        $product = $sku === '' ? null : Product::query()->where('sku', $sku)->first();

        if (! $product) {
            return response()->json(['message' => "Produk dengan SKU \"{$sku}\" tidak ditemukan."], 404);
        }

        return response()->json([
            'id' => $product->id,
            'sku' => $product->sku,
            'name' => $product->name,
            'unit' => $product->unit,
            'stock' => (float) $product->stock,
            'stock_label' => $product->formatted_stock,
            'price' => (float) $product->selling_price,
            'condition' => $product->condition,
        ]);
    }

    public function store(Request $request): JsonResponse
    {
        $data = $request->validate([
            'mode' => ['required', Rule::in(['masuk', 'keluar'])],
            'items' => ['required', 'array', 'min:1', 'max:200'],
            'items.*.product_id' => ['required', 'integer', 'exists:products,id'],
            'items.*.quantity' => ['required', 'numeric', 'gt:0', 'max:9999999999.99'],
            'items.*.unit_price' => ['nullable', 'numeric', 'min:0', 'max:999999999999.99'],
            'customer_name' => ['nullable', 'string', 'max:150'],
            'customer_phone' => ['nullable', 'string', 'max:30'],
            'supplier_id' => ['nullable', 'integer', 'exists:suppliers,id'],
            'notes' => ['nullable', 'string', 'max:1000'],
        ]);

        // Gabungkan baris produk yang sama.
        $lines = [];
        foreach ($data['items'] as $item) {
            $id = (int) $item['product_id'];
            if (! isset($lines[$id])) {
                $lines[$id] = ['quantity' => 0.0, 'unit_price' => $item['unit_price'] ?? null];
            }
            $lines[$id]['quantity'] += (float) $item['quantity'];
        }

        $isOut = $data['mode'] === 'keluar';

        $sale = DB::transaction(function () use ($data, $lines, $isOut, $request) {
            $products = Product::query()
                ->whereIn('id', array_keys($lines))
                ->orderBy('id')
                ->lockForUpdate()
                ->get()
                ->keyBy('id');

            if ($isOut) {
                $errors = [];
                foreach ($lines as $id => $line) {
                    $product = $products[$id];
                    if ($line['quantity'] > (float) $product->stock) {
                        $errors[] = "Stok {$product->name} tidak mencukupi (tersedia {$product->formatted_stock}).";
                    }
                }
                if ($errors !== []) {
                    throw ValidationException::withMessages(['items' => $errors]);
                }
            }

            $sale = null;
            $supplier = null;
            $customerName = trim((string) ($data['customer_name'] ?? '')) ?: 'Pelanggan umum';

            if ($isOut) {
                $sale = Sale::create([
                    'customer_name' => $customerName,
                    'customer_phone' => $data['customer_phone'] ?? null,
                    'user_id' => $request->user()->id,
                    'total_amount' => 0,
                    'notes' => $data['notes'] ?? null,
                ]);
                $sale->invoice_no = sprintf('INV-%s-%05d', now()->format('Ymd'), $sale->id);
                $sale->save();
            } elseif (! empty($data['supplier_id'])) {
                $supplier = Supplier::find($data['supplier_id']);
            }

            $total = 0.0;

            foreach ($lines as $id => $line) {
                $product = $products[$id];
                $before = (float) $product->stock;
                $quantity = (float) $line['quantity'];
                $after = $isOut ? $before - $quantity : $before + $quantity;

                $product->update(['stock' => $after]);

                if ($isOut) {
                    $price = $line['unit_price'] !== null ? (float) $line['unit_price'] : (float) $product->selling_price;
                    $subtotal = round($quantity * $price, 2);
                    $total += $subtotal;

                    $sale->items()->create([
                        'product_id' => $product->id,
                        'product_name' => $product->name,
                        'sku' => $product->sku,
                        'quantity' => $quantity,
                        'unit_price' => $price,
                        'subtotal' => $subtotal,
                    ]);

                    $note = "Penjualan {$sale->invoice_no} · {$customerName}";
                } else {
                    $note = 'Scan stok masuk';
                    if ($supplier) {
                        $note .= " · Supplier: {$supplier->name}";
                    }
                    if (! empty($data['notes'])) {
                        $note .= " · {$data['notes']}";
                    }
                }

                $product->stockMovements()->create([
                    'user_id' => $request->user()->id,
                    'type' => $isOut ? StockMovement::TYPE_OUT : StockMovement::TYPE_IN,
                    'quantity' => $quantity,
                    'stock_before' => $before,
                    'stock_after' => $after,
                    'notes' => $note,
                ]);
            }

            if ($sale) {
                $sale->update(['total_amount' => $total]);
            }

            return $sale;
        });

        $count = count($lines);

        return response()->json([
            'message' => $isOut
                ? "Penjualan {$sale->invoice_no} tersimpan ({$count} produk)."
                : "Stok masuk tersimpan ({$count} produk).",
            'sale_url' => $sale ? route('sales.show', $sale) : null,
        ]);
    }
}

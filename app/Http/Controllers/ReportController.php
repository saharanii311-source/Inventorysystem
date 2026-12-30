<?php

namespace App\Http\Controllers;

use App\Models\Product;
use App\Models\StockMovement;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Http\Request;
use Illuminate\Validation\ValidationException;
use Illuminate\View\View;
use Symfony\Component\HttpFoundation\StreamedResponse;

class ReportController extends Controller
{
    public function index(Request $request): View
    {
        $filters = $this->validatedFilters($request);
        $query = $this->movementQuery($filters);

        $summary = (clone $query)
            ->selectRaw(
                'SUM(CASE WHEN type = ? THEN quantity ELSE 0 END) as total_in, SUM(CASE WHEN type = ? THEN quantity ELSE 0 END) as total_out',
                [StockMovement::TYPE_IN, StockMovement::TYPE_OUT]
            )
            ->first();

        $movements = $query->latest()->paginate(15)->withQueryString();

        return view('reports.index', [
            'filters' => $filters,
            'movements' => $movements,
            'totalIn' => (float) ($summary->total_in ?? 0),
            'totalOut' => (float) ($summary->total_out ?? 0),
            'productCount' => Product::count(),
            'lowStockCount' => Product::query()->whereColumn('stock', '<=', 'minimum_stock')->count(),
        ]);
    }

    public function export(Request $request): StreamedResponse
    {
        $filters = $this->validatedFilters($request);
        $movements = $this->movementQuery($filters)->with(['product', 'user'])->latest()->get();

        return response()->streamDownload(function () use ($movements) {
            $output = fopen('php://output', 'w');
            fwrite($output, "\xEF\xBB\xBF");
            fputcsv($output, ['Tanggal', 'Tipe', 'SKU', 'Produk', 'Jumlah', 'Stok Sebelum', 'Stok Sesudah', 'Petugas', 'Catatan']);

            foreach ($movements as $movement) {
                fputcsv($output, [
                    $movement->created_at->format('Y-m-d H:i:s'),
                    $movement->type === StockMovement::TYPE_IN ? 'Masuk' : 'Keluar',
                    $movement->product->sku,
                    $movement->product->name,
                    $movement->quantity,
                    $movement->stock_before,
                    $movement->stock_after,
                    $movement->user->name,
                    $movement->notes,
                ]);
            }

            fclose($output);
        }, 'laporan-stok-'.now()->format('Y-m-d').'.csv', [
            'Content-Type' => 'text/csv; charset=UTF-8',
        ]);
    }

    private function validatedFilters(Request $request): array
    {
        $filters = $request->validate([
            'from' => ['nullable', 'date'],
            'to' => ['nullable', 'date'],
        ]);

        if (! empty($filters['from']) && ! empty($filters['to']) && $filters['from'] > $filters['to']) {
            throw ValidationException::withMessages([
                'from' => 'Tanggal awal tidak boleh melewati tanggal akhir.',
            ]);
        }

        return $filters;
    }

    private function movementQuery(array $filters): Builder
    {
        return StockMovement::query()
            ->when($filters['from'] ?? null, fn (Builder $query, string $date) => $query->whereDate('created_at', '>=', $date))
            ->when($filters['to'] ?? null, fn (Builder $query, string $date) => $query->whereDate('created_at', '<=', $date));
    }
}

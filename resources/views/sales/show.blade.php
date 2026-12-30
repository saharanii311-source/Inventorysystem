@extends('layouts.app')

@section('title', 'Detail ' . $sale->invoice_no)
@section('heading', 'Detail Transaksi')

@section('content')
    <div class="page-heading-row">
        <div><h2>{{ $sale->invoice_no }}</h2><p class="muted">{{ $sale->created_at->translatedFormat('l, d F Y · H:i') }} · dicatat oleh {{ $sale->user->name }}</p></div>
        <a class="button button-outline" href="{{ route('sales.index') }}">← Kembali</a>
    </div>

    <div class="dashboard-grid">
        <section class="panel">
            <div class="panel-heading"><div><h2>Rincian barang</h2><p class="muted">Produk yang dijual pada transaksi ini</p></div></div>
            <div class="table-wrap">
                <table>
                    <thead><tr><th>Produk</th><th>Jumlah</th><th>Harga satuan</th><th>Subtotal</th></tr></thead>
                    <tbody>
                    @foreach ($sale->items as $item)
                        <tr>
                            <td><strong>{{ $item->product_name }}</strong><small class="table-sub">{{ $item->sku }}</small></td>
                            <td>{{ $item->formatted_quantity }}</td>
                            <td>Rp {{ number_format((float) $item->unit_price, 0, ',', '.') }}</td>
                            <td>Rp {{ number_format((float) $item->subtotal, 0, ',', '.') }}</td>
                        </tr>
                    @endforeach
                    <tr>
                        <td colspan="3" style="text-align:right"><strong>Total</strong></td>
                        <td><strong>Rp {{ number_format((float) $sale->total_amount, 0, ',', '.') }}</strong></td>
                    </tr>
                    </tbody>
                </table>
            </div>
        </section>

        <section class="panel">
            <div class="panel-heading"><div><h2>Customer</h2><p class="muted">Informasi pembeli</p></div></div>
            <div class="customer-card">
                <strong>{{ $sale->customer_name }}</strong>
                <span class="muted">{{ $sale->customer_phone ?: 'Telepon tidak dicatat' }}</span>
                <hr>
                <span class="muted">Total transaksi customer ini</span>
                <strong>{{ $history->trx_count }} transaksi · Rp {{ number_format((float) $history->trx_total, 0, ',', '.') }}</strong>
                <a class="text-link" href="{{ route('sales.index', ['customer' => $sale->customer_name]) }}">Lihat semua transaksi customer →</a>
                @if ($sale->notes)
                    <hr>
                    <span class="muted">Catatan</span>
                    <span>{{ $sale->notes }}</span>
                @endif
            </div>
        </section>
    </div>
@endsection

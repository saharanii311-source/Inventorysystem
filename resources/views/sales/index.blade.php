@extends('layouts.app')

@section('title', 'Transaksi Customer')
@section('heading', 'Transaksi Customer')

@section('content')
    <div class="page-heading-row">
        <div><h2>Riwayat transaksi customer</h2><p class="muted">Semua penjualan yang tercatat dari menu Scan stok keluar.</p></div>
        <a class="button button-primary" href="{{ route('scan.index') }}?mode=keluar">＋ Transaksi baru (scan)</a>
    </div>

    <div class="stats-grid stats-grid-6">
        <article class="stat-card">
            <div class="stat-icon icon-blue">≡</div>
            <span class="stat-label">Jumlah transaksi</span>
            <strong class="stat-value">{{ number_format($summary['count'], 0, ',', '.') }}</strong>
            <span class="stat-caption">Sesuai filter saat ini</span>
        </article>
        <article class="stat-card">
            <div class="stat-icon icon-green">Rp</div>
            <span class="stat-label">Total penjualan</span>
            <strong class="stat-value">Rp {{ number_format($summary['total'], 0, ',', '.') }}</strong>
            <span class="stat-caption">Akumulasi nilai transaksi</span>
        </article>
        <article class="stat-card">
            <div class="stat-icon icon-violet">☺</div>
            <span class="stat-label">Customer</span>
            <strong class="stat-value">{{ number_format($summary['customers'], 0, ',', '.') }}</strong>
            <span class="stat-caption">Nama customer berbeda</span>
        </article>
    </div>

    <section class="panel">
        <form class="filter-form" method="GET" action="{{ route('sales.index') }}">
            <div class="search-field"><span>⌕</span><input type="search" name="q" value="{{ request('q') }}" placeholder="Cari invoice, nama, atau telepon customer..."></div>
            <input type="date" name="date_from" value="{{ request('date_from') }}" style="width:auto" title="Dari tanggal">
            <input type="date" name="date_to" value="{{ request('date_to') }}" style="width:auto" title="Sampai tanggal">
            <button class="button button-outline" type="submit">Terapkan</button>
            @if (request()->hasAny(['q', 'customer', 'date_from', 'date_to']))<a class="text-link" href="{{ route('sales.index') }}">Hapus filter</a>@endif
        </form>
        @if (request()->filled('customer'))
            <div class="alert alert-success" style="margin:0 17px 12px">Menampilkan transaksi customer: <strong>{{ request('customer') }}</strong></div>
        @endif

        <div class="table-wrap">
            <table>
                <thead><tr><th>Invoice</th><th>Tanggal</th><th>Customer</th><th>Telepon</th><th>Produk</th><th>Total</th><th>Petugas</th><th>Aksi</th></tr></thead>
                <tbody>
                @forelse ($sales as $sale)
                    <tr>
                        <td><strong>{{ $sale->invoice_no }}</strong></td>
                        <td>{{ $sale->created_at->format('d/m/Y H:i') }}</td>
                        <td><a class="text-link" href="{{ route('sales.index', ['customer' => $sale->customer_name]) }}">{{ $sale->customer_name }}</a></td>
                        <td>{{ $sale->customer_phone ?: '—' }}</td>
                        <td>{{ $sale->items_count }} item</td>
                        <td><strong>Rp {{ number_format((float) $sale->total_amount, 0, ',', '.') }}</strong></td>
                        <td>{{ $sale->user->name }}</td>
                        <td><a class="button button-small button-outline" href="{{ route('sales.show', $sale) }}">Detail</a></td>
                    </tr>
                @empty
                    <tr><td class="empty-cell" colspan="8">Belum ada transaksi customer.</td></tr>
                @endforelse
                </tbody>
            </table>
        </div>
        @if ($sales->hasPages())<div class="pagination-wrap">{{ $sales->links() }}</div>@endif
    </section>
@endsection

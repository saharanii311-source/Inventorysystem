@extends('layouts.app')

@section('title', 'Laporan Persediaan')
@section('heading', 'Laporan Persediaan')

@section('content')
    <div class="page-heading-row">
        <div><h2>Laporan transaksi stok</h2><p class="muted">Ringkasan aktivitas persediaan sesuai periode yang dipilih.</p></div>
        <a class="button button-primary" href="{{ route('reports.export', request()->only(['from', 'to'])) }}">↓ Unduh CSV</a>
    </div>
    <section class="panel report-filter">
        <form class="filter-form" method="GET" action="{{ route('reports.index') }}">
            <div class="field compact-field"><label for="from">Dari tanggal</label><input id="from" type="date" name="from" value="{{ $filters['from'] ?? '' }}"></div>
            <div class="field compact-field"><label for="to">Sampai tanggal</label><input id="to" type="date" name="to" value="{{ $filters['to'] ?? '' }}"></div>
            <button class="button button-outline align-end" type="submit">Tampilkan laporan</button>
            @if ($filters)<a class="text-link align-end" href="{{ route('reports.index') }}">Reset</a>@endif
        </form>
    </section>
    <div class="stats-grid report-stats">
        <article class="stat-card"><div class="stat-icon icon-blue">▦</div><span class="stat-label">Total produk aktif</span><strong class="stat-value">{{ number_format($productCount, 0, ',', '.') }}</strong><span class="stat-caption">Jenis produk terdaftar</span></article>
        <article class="stat-card"><div class="stat-icon icon-amber">!</div><span class="stat-label" style="color: red;">Stok menipis</span><strong class="stat-value" style="color: red;">{{ number_format($lowStockCount, 0, ',', '.') }}</strong><span class="stat-caption" style="color: red;">Sesuai kondisi saat ini</span></article>
        <article class="stat-card"><div class="stat-icon icon-green">↓</div><span class="stat-label">Total stok masuk</span><strong class="stat-value">{{ number_format($totalIn, 2, ',', '.') }}</strong><span class="stat-caption">Unit dalam periode laporan</span></article>
        <article class="stat-card"><div class="stat-icon icon-violet">↑</div><span class="stat-label">Total stok keluar</span><strong class="stat-value">{{ number_format($totalOut, 2, ',', '.') }}</strong><span class="stat-caption">Unit dalam periode laporan</span></article>
    </div>
    <section class="panel">
        <div class="panel-heading"><div><h2>Rincian transaksi</h2><p class="muted">Klik unduh CSV untuk menyimpan data periode ini.</p></div></div>
        <div class="table-wrap">
            <table>
                <thead><tr><th>Tanggal</th><th>Produk</th><th>Tipe</th><th>Jumlah</th><th>Stok sesudah</th><th>Petugas</th><th>Catatan</th></tr></thead>
                <tbody>
                @forelse ($movements as $movement)
                    <tr>
                        <td>{{ $movement->created_at->format('d/m/Y H:i') }}</td>
                        <td><strong>{{ $movement->product->name }}</strong><small class="table-sub">{{ $movement->product->sku }}</small></td>
                        <td><span class="badge {{ $movement->type === 'in' ? 'badge-green' : 'badge-blue' }}">{{ $movement->type === 'in' ? 'Masuk' : 'Keluar' }}</span></td>
                        <td>{{ number_format((float) $movement->quantity, 2, ',', '.') }} {{ $movement->product->unit }}</td>
                        <td>{{ number_format((float) $movement->stock_after, 2, ',', '.') }} {{ $movement->product->unit }}</td>
                        <td>{{ $movement->user->name }}</td>
                        <td>{{ $movement->notes ?: '—' }}</td>
                    </tr>
                @empty
                    <tr><td class="empty-cell" colspan="7">Tidak ada transaksi pada periode yang dipilih.</td></tr>
                @endforelse
                </tbody>
            </table>
        </div>
        @if ($movements->hasPages())<div class="pagination-wrap">{{ $movements->links() }}</div>@endif
    </section>
@endsection

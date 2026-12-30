@extends('layouts.app')

@section('title', 'Riwayat Transaksi')
@section('heading', 'Riwayat Transaksi')

@section('content')
    <div class="page-heading-row">
        <div><h2>Semua transaksi stok</h2><p class="muted">Catatan barang masuk dan keluar dari persediaan.</p></div>
        <div class="quick-actions">
            <a class="button button-outline" href="{{ route('movements.create', 'keluar') }}">− Stok keluar</a>
            <a class="button button-primary" href="{{ route('movements.create', 'masuk') }}">＋ Stok masuk</a>
        </div>
    </div>
    <section class="panel">
        <form class="filter-form" method="GET" action="{{ route('movements.index') }}">
            <label class="filter-label" for="type">Tipe transaksi</label>
            <select id="type" name="type">
                <option value="">Semua transaksi</option>
                <option value="in" @selected(request('type') === 'in')>Stok masuk</option>
                <option value="out" @selected(request('type') === 'out')>Stok keluar</option>
            </select>
            <button class="button button-outline" type="submit">Terapkan</button>
        </form>
        <div class="table-wrap">
            <table>
                <thead><tr><th>Tanggal</th><th>Produk</th><th>Tipe</th><th>Jumlah</th><th>Perubahan stok</th><th>Petugas</th><th>Catatan</th></tr></thead>
                <tbody>
                @forelse ($movements as $movement)
                    <tr>
                        <td>{{ $movement->created_at->format('d/m/Y H:i') }}</td>
                        <td><strong>{{ $movement->product->name }}</strong><small class="table-sub">{{ $movement->product->sku }}</small></td>
                        <td><span class="badge {{ $movement->type === 'in' ? 'badge-green' : 'badge-blue' }}">{{ $movement->type === 'in' ? 'Masuk' : 'Keluar' }}</span></td>
                        <td><strong>{{ number_format((float) $movement->quantity, 2, ',', '.') }}</strong> {{ $movement->product->unit }}</td>
                        <td>{{ number_format((float) $movement->stock_before, 2, ',', '.') }} → {{ number_format((float) $movement->stock_after, 2, ',', '.') }}</td>
                        <td>{{ $movement->user->name }}</td>
                        <td>{{ $movement->notes ?: '—' }}</td>
                    </tr>
                @empty
                    <tr><td class="empty-cell" colspan="7">Belum ada transaksi untuk ditampilkan.</td></tr>
                @endforelse
                </tbody>
            </table>
        </div>
        @if ($movements->hasPages())<div class="pagination-wrap">{{ $movements->links() }}</div>@endif
    </section>
@endsection

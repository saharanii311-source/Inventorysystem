@extends('layouts.app')

@section('title', 'Data Supplier')
@section('heading', 'Data Supplier')

@section('content')
    @php $isAdmin = auth()->user()->isAdmin(); @endphp

    <div class="page-heading-row">
        <div><h2>Daftar mitra supplier</h2><p class="muted">Data pemasok dan vendor yang terhubung dengan inventaris barang.</p></div>
        @if ($isAdmin)
            <a class="button button-primary" href="{{ route('suppliers.create') }}">＋ Tambah supplier</a>
        @endif
    </div>

    <div class="stats-grid">
        <article class="stat-card">
            <div class="stat-icon icon-blue">◈</div>
            <span class="stat-label">Total supplier</span>
            <strong class="stat-value">{{ number_format($stats['total'], 0, ',', '.') }}</strong>
            <span class="stat-caption">Mitra terdaftar</span>
        </article>
        <article class="stat-card">
            <div class="stat-icon icon-green">✓</div>
            <span class="stat-label">Supplier aktif</span>
            <strong class="stat-value">{{ number_format($stats['active'], 0, ',', '.') }}</strong>
            <span class="stat-caption">Kerja sama berjalan</span>
        </article>
        <article class="stat-card">
            <div class="stat-icon icon-red">✕</div>
            <span class="stat-label">Supplier nonaktif</span>
            <strong class="stat-value">{{ number_format($stats['inactive'], 0, ',', '.') }}</strong>
            <span class="stat-caption">Kerja sama dihentikan</span>
        </article>
        <article class="stat-card">
            <div class="stat-icon icon-violet">▦</div>
            <span class="stat-label">Total distributor</span>
            <strong class="stat-value">{{ number_format($stats['distributors'], 0, ',', '.') }}</strong>
            <span class="stat-caption">Kategori distributor</span>
        </article>
    </div>

    <section class="panel">
        <form class="filter-form" method="GET" action="{{ route('suppliers.index') }}">
            <div class="search-field"><span>⌕</span><input type="search" name="q" value="{{ request('q') }}" placeholder="Cari nama supplier, email, telepon, atau alamat..."></div>
            <button class="button button-outline" type="submit">Cari</button>
            @if (request()->filled('q'))<a class="text-link" href="{{ route('suppliers.index') }}">Hapus filter</a>@endif
            <span class="panel-total" style="margin-left:auto">Total: {{ $suppliers->total() }} supplier</span>
        </form>

        <div class="table-wrap">
            <table>
                <thead>
                    <tr>
                        <th>No</th>
                        <th>Nama supplier</th>
                        <th>Kategori</th>
                        <th>Kontak</th>
                        <th>Alamat</th>
                        <th>Produk</th>
                        <th>Terdaftar</th>
                        <th>Kondisi</th>
                        @if ($isAdmin)<th>Aksi</th>@endif
                    </tr>
                </thead>
                <tbody>
                @forelse ($suppliers as $supplier)
                    <tr>
                        <td>{{ $suppliers->firstItem() + $loop->index }}</td>
                        <td>
                            <div class="supplier-name">
                                <span class="supplier-avatar">{{ strtoupper(mb_substr($supplier->name, 0, 1)) }}</span>
                                <div><strong>{{ $supplier->name }}</strong><small class="table-sub">ID: {{ $supplier->code }}</small></div>
                            </div>
                        </td>
                        <td><span class="badge badge-blue">{{ $supplier->supplier_type }}</span></td>
                        <td class="supplier-contact">
                            <strong>{{ $supplier->phone ?: '—' }}</strong>
                            @if ($supplier->email)<small class="table-sub">{{ $supplier->email }}</small>@endif
                        </td>
                        <td class="supplier-address">{{ $supplier->address ? \Illuminate\Support\Str::limit($supplier->address, 40) : '—' }}</td>
                        <td>{{ $supplier->products_count }}</td>
                        <td>{{ $supplier->created_at?->translatedFormat('d M Y') }}</td>
                        <td><span class="badge {{ $supplier->is_active ? 'badge-green' : 'badge-gray' }}">{{ $supplier->is_active ? 'Aktif' : 'Nonaktif' }}</span></td>
                        @if ($isAdmin)
                            <td>
                                <div class="action-row">
                                    <a class="button button-small button-outline" href="{{ route('suppliers.edit', $supplier) }}">Edit</a>
                                    <form method="POST" action="{{ route('suppliers.destroy', $supplier) }}" onsubmit="return confirm('Hapus supplier ini? Supplier yang masih terhubung dengan produk tidak dapat dihapus.')">
                                        @csrf @method('DELETE')
                                        <button class="button button-small button-danger" type="submit">Hapus</button>
                                    </form>
                                </div>
                            </td>
                        @endif
                    </tr>
                @empty
                    <tr><td class="empty-cell" colspan="{{ $isAdmin ? 9 : 8 }}">Belum ada supplier yang cocok.</td></tr>
                @endforelse
                </tbody>
            </table>
        </div>
        @if ($suppliers->hasPages())<div class="pagination-wrap">{{ $suppliers->links() }}</div>@endif
    </section>
@endsection

@extends('layouts.app')

@php($isIncoming = $type === 'masuk')

@section('title', $isIncoming ? 'Stok Masuk' : 'Stok Keluar')
@section('heading', $isIncoming ? 'Stok Masuk' : 'Stok Keluar')

@section('content')
    <div class="page-heading-row">
        <div><h2>{{ $isIncoming ? 'Catat barang masuk' : 'Catat barang keluar' }}</h2><p class="muted">{{ $isIncoming ? 'Tambahkan jumlah barang yang diterima ke persediaan.' : 'Kurangi persediaan untuk barang yang terjual atau digunakan.' }}</p></div>
        <a class="button button-outline" href="{{ route('movements.index') }}">Lihat riwayat →</a>
    </div>
    @if ($products->isEmpty())
        <section class="panel empty-state-block">
            <h3>Belum ada produk</h3>
            <p class="muted">Minta administrator menambahkan produk sebelum mencatat transaksi stok.</p>
        </section>
    @else
        <section class="panel form-panel narrow-panel">
            <form method="POST" action="{{ route('movements.store', $type) }}" class="form-stack">
                @csrf
                <div class="field">
                    <label for="product_id">Pilih produk <span class="required">*</span></label>
                    <select id="product_id" name="product_id" required>
                        <option value="">Pilih produk...</option>
                        @foreach ($products as $product)
                            <option value="{{ $product->id }}" @selected(old('product_id') == $product->id)>
                                {{ $product->name }} ({{ $product->sku }}) — stok {{ number_format((float) $product->stock, 2, ',', '.') }} {{ $product->unit }}
                            </option>
                        @endforeach
                    </select>
                </div>
                <div class="field">
                    <label for="quantity">Jumlah {{ $isIncoming ? 'masuk' : 'keluar' }} <span class="required">*</span></label>
                    <input id="quantity" name="quantity" type="number" min="0.01" step="0.01" value="{{ old('quantity') }}" placeholder="Contoh: 10" required>
                </div>
                <div class="field">
                    <label for="notes">Catatan <span class="optional">(opsional)</span></label>
                    <textarea id="notes" name="notes" rows="3" maxlength="1000" placeholder="{{ $isIncoming ? 'Contoh: Pembelian dari pemasok' : 'Contoh: Penjualan / pemakaian barang' }}">{{ old('notes') }}</textarea>
                </div>
                <div class="notice notice-info">{{ $isIncoming ? 'Stok produk akan bertambah setelah transaksi disimpan.' : 'Jumlah tidak dapat melebihi stok tersedia.' }}</div>
                <div class="form-actions">
                    <a class="button button-outline" href="{{ route('movements.index') }}">Batal</a>
                    <button class="button {{ $isIncoming ? 'button-primary' : 'button-dark' }}" type="submit">Simpan stok {{ $isIncoming ? 'masuk' : 'keluar' }}</button>
                </div>
            </form>
        </section>
    @endif
@endsection

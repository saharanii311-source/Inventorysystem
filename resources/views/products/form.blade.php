@extends('layouts.app')

@section('title', $product->exists ? 'Edit Produk' : 'Tambah Produk')
@section('heading', $product->exists ? 'Edit Produk' : 'Tambah Produk')

@section('content')
    <div class="page-heading-row">
        <div><h2>{{ $product->exists ? 'Perbarui informasi produk' : 'Tambahkan produk baru' }}</h2><p class="muted">Isi detail produk dan batas minimum persediaan.</p></div>
        <a class="button button-outline" href="{{ route('products.index') }}">← Kembali</a>
    </div>
    <section class="panel form-panel">
        <form method="POST" action="{{ $product->exists ? route('products.update', $product) : route('products.store') }}" class="form-grid">
            @csrf
            @if ($product->exists) @method('PUT') @endif
            <div class="field">
                <label for="sku">Kode SKU <span class="required">*</span></label>
                <input id="sku" name="sku" value="{{ old('sku', $product->sku) }}" placeholder="Contoh: BRG-001" maxlength="80" required>
            </div>
            <div class="field">
                <label for="name">Nama produk <span class="required">*</span></label>
                <input id="name" name="name" value="{{ old('name', $product->name) }}" placeholder="Contoh: Kertas A4" maxlength="150" required>
            </div>
            <div class="field">
                <label for="category">Kategori <span class="required">*</span></label>
                <input id="category" name="category" value="{{ old('category', $product->category ?: 'Umum') }}" placeholder="Contoh: Alat tulis" maxlength="100" required>
            </div>
            <div class="field">
                <label for="supplier_id">Supplier</label>
                <select id="supplier_id" name="supplier_id">
                    <option value="">— Tanpa supplier —</option>
                    @foreach ($suppliers as $supplier)
                        <option value="{{ $supplier->id }}" @selected((string) old('supplier_id', $product->supplier_id) === (string) $supplier->id)>{{ $supplier->name }}</option>
                    @endforeach
                </select>
                <small class="field-hint">Kelola daftar supplier di menu Data supplier.</small>
            </div>
            <div class="field">
                <label for="condition">Kondisi barang <span class="required">*</span></label>
                <select id="condition" name="condition" required>
                    @foreach (\App\Models\Product::CONDITIONS as $value => $label)
                        <option value="{{ $value }}" @selected(old('condition', $product->condition ?: 'baik') === $value)>{{ $label }}</option>
                    @endforeach
                </select>
            </div>
            <div class="field">
                <label for="stock">Stok <span class="required">*</span></label>
                <input
                    id="stock"
                    name="stock"
                    type="number"
                    step="0.01"
                    min="0"
                    value="{{ old('stock', $product->stock ?? 0) }}"
                    required
                    @if ($product->exists) data-editable="true" @endif
                >
                @if ($product->exists)
                    <small class="field-hint">Stok bisa diubah saat edit produk.</small>
                @endif
            </div>
            <div class="field">
                <label for="minimum_stock">Batas minimum stok <span class="required">*</span></label>
                <input id="minimum_stock" name="minimum_stock" type="number" step="0.01" min="0" value="{{ old('minimum_stock', $product->minimum_stock ?? 0) }}" required>
                <small class="field-hint">Stok awal diatur melalui transaksi stok masuk.</small>
            </div>
            <div class="field">
                <label for="selling_price">Harga jual (Rp) <span class="required">*</span></label>
                <input id="selling_price" name="selling_price" type="number" step="0.01" min="0" value="{{ old('selling_price', $product->selling_price ?? 0) }}" required>
            </div>
            <div class="form-actions">
                <a class="button button-outline" href="{{ route('products.index') }}">Batal</a>
                <button class="button button-primary" type="submit">{{ $product->exists ? 'Simpan perubahan' : 'Simpan produk' }}</button>
            </div>
        </form>
    </section>
@endsection

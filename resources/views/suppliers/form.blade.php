@extends('layouts.app')

@section('title', $supplier->exists ? 'Edit Supplier' : 'Tambah Supplier')
@section('heading', $supplier->exists ? 'Edit Supplier' : 'Tambah Supplier')

@section('content')
    <div class="page-heading-row">
        <div><h2>{{ $supplier->exists ? 'Perbarui data supplier' : 'Tambahkan supplier baru' }}</h2><p class="muted">Isi identitas, kontak, dan alamat pemasok.</p></div>
        <a class="button button-outline" href="{{ route('suppliers.index') }}">← Kembali</a>
    </div>
    <section class="panel form-panel">
        <form method="POST" action="{{ $supplier->exists ? route('suppliers.update', $supplier) : route('suppliers.store') }}" class="form-grid">
            @csrf
            @if ($supplier->exists) @method('PUT') @endif
            <div class="field">
                <label for="name">Nama supplier <span class="required">*</span></label>
                <input id="name" name="name" value="{{ old('name', $supplier->name) }}" placeholder="Contoh: PT Sumber Rezeki" maxlength="150" required>
            </div>
            <div class="field">
                <label for="supplier_type">Kategori supplier <span class="required">*</span></label>
                <input id="supplier_type" name="supplier_type" list="supplier-types" value="{{ old('supplier_type', $supplier->supplier_type ?: 'Distributor') }}" maxlength="100" required>
                <datalist id="supplier-types">
                    <option value="Distributor Utama"><option value="Distributor"><option value="Grosir"><option value="Produsen"><option value="Importir"><option value="Agen">
                </datalist>
            </div>
            <div class="field">
                <label for="phone">Telepon</label>
                <input id="phone" name="phone" value="{{ old('phone', $supplier->phone) }}" placeholder="Contoh: 08123456789" maxlength="30">
            </div>
            <div class="field">
                <label for="email">Email</label>
                <input id="email" name="email" type="email" value="{{ old('email', $supplier->email) }}" placeholder="nama@perusahaan.com" maxlength="150">
            </div>
            <div class="field" style="grid-column: 1 / -1">
                <label for="address">Alamat lengkap</label>
                <textarea id="address" name="address" rows="3" maxlength="500" placeholder="Jl. Industri Raya No. 4, Semarang">{{ old('address', $supplier->address) }}</textarea>
            </div>
            <div class="field">
                <label for="is_active">Kondisi kerja sama <span class="required">*</span></label>
                <select id="is_active" name="is_active" required>
                    <option value="1" @selected((string) old('is_active', (int) $supplier->is_active) === '1')>Aktif</option>
                    <option value="0" @selected((string) old('is_active', (int) $supplier->is_active) === '0')>Nonaktif</option>
                </select>
            </div>
            <div class="form-actions">
                <a class="button button-outline" href="{{ route('suppliers.index') }}">Batal</a>
                <button class="button button-primary" type="submit">{{ $supplier->exists ? 'Simpan perubahan' : 'Simpan supplier' }}</button>
            </div>
        </form>
    </section>
@endsection

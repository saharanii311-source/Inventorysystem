@extends('layouts.app')

@section('title', 'Daftar Produk')
@section('heading', 'Daftar Produk')

@section('content')
    <div class="page-heading-row">
        <div><h2>Semua produk</h2><p class="muted">Kelola data dan pantau jumlah persediaan.</p></div>
        <a class="button button-primary" href="{{ route('products.create') }}">＋ Tambah produk</a>
    </div>
    <section class="panel">
        <form class="filter-form" method="GET" action="{{ route('products.index') }}">
            <div class="search-field"><span>⌕</span><input type="search" name="q" value="{{ request('q') }}" placeholder="Cari nama, SKU, atau kategori..."></div>
            <button class="button button-outline" type="submit">Cari produk</button>
            @if (request()->filled('q'))<a class="text-link" href="{{ route('products.index') }}">Hapus filter</a>@endif
        </form>
        <div class="table-wrap">
            <table>
                <thead><tr><th style="color: black
                ;">Produk</th><th style="color: black
                ;">Kategori</th><th style="color: black;">Harga jual</th><th style="color: black
                ;">Stok</th><th style="color: black;">Batas minimum</th><th style="color: black
                ;">Status</th><th style="color: black
                ;">Kondisi</th><th style="color: black
                ;">Supplier</th><th style="color:red

                ;">Barcode</th><th style="color: black
                ;">Aksi</th></tr></thead>
                <tbody>
                @forelse ($products as $product)
                    <tr>
                        @php
                            $isLowStock = (float) $product->stock <= (float) $product->minimum_stock;
                        @endphp
                        <td><strong>{{ $product->name }}</strong><small class="table-sub">{{ $product->sku }}{{ $product->unit ? ' · ' . $product->unit : '' }}</small></td>
                        <td>{{ $product->category }}</td>
                        <td>Rp {{ number_format((float) $product->selling_price, 0, ',', '.') }}</td>
                        <td><strong>{{ $product->formatted_stock }}</strong>{{ $product->unit ? ' ' . $product->unit : '' }}</td>
                        <td>{{ $product->formatted_minimum_stock }}{{ $product->unit ? ' ' . $product->unit : '' }}</td>
                        <td><span class="badge {{ $product->isLowStock() ? 'badge-amber' : 'badge-green' }}"> {{ $product->isLowStock() ? 'Stok menipis' : 'Tersedia' }}</span></td>
                        <td><span class="badge {{ $product->isDamaged() ? 'badge-red' : 'badge-green' }}">{{ \App\Models\Product::CONDITIONS[$product->condition] ?? ucfirst($product->condition) }}</span></td>
                        <td>{{ $product->supplier?->name ?? '—' }}</td>
                        <td>
                            <svg id="prod-barcode-{{ $product->id }}" class="barcode-preview" data-sku="{{ $product->sku }}"></svg>
                        </td>
                        <td><div class="action-row">
                            <button
                                type="button"
                                class="button button-small button-outline"
                                title="Cetak Label Barcode"
                                onclick="printProductLabel(this)"
                                data-barcode-id="prod-barcode-{{ $product->id }}"
                                data-name="{{ $product->name }}"
                                data-sku="{{ $product->sku }}"
                                data-price="Rp {{ number_format((float) $product->selling_price, 0, ',', '.') }}"
                            >
                                🖨 Cetak Label
                            </button>
                            <a class="button button-small button-outline" href="{{ route('products.edit', $product) }}">Edit</a>
                            <form method="POST" action="{{ route('products.destroy', $product) }}" onsubmit="return confirm('Hapus produk ini? Produk dengan riwayat stok tidak dapat dihapus.')">
                                @csrf @method('DELETE')
                                <button class="button button-small button-danger" type="submit">Hapus</button>
                            </form>
                        </div></td>
                    </tr>
                @empty
                    <tr><td class="empty-cell" colspan="10">Belum ada produk yang cocok dengan pencarian.</td></tr>
                @endforelse
                </tbody>
            </table>
        </div>
        @if ($products->hasPages())<div class="pagination-wrap">{{ $products->links() }}</div>@endif
    </section>

    <script src="https://cdn.jsdelivr.net/npm/jsbarcode@3.11.6/dist/JsBarcode.all.min.js"></script>
    <script>
        function renderBarcodes() {
            document.querySelectorAll('.barcode-preview').forEach((barcode) => {
                const sku = barcode.dataset.sku;
                if (sku) {
                    try {
                        JsBarcode(barcode, sku, {
                            format: 'CODE128',
                            displayValue: true,
                            fontSize: 11,
                            height: 35,
                            margin: 2,
                        });
                    } catch (e) {
                        console.error('Gagal generate barcode:', sku, e);
                    }
                }
            });
        }

        if (document.readyState === 'loading') {
            document.addEventListener('DOMContentLoaded', renderBarcodes);
        } else {
            renderBarcodes();
        }

        function printProductLabel(button) {
            const barcode = document.getElementById(button.dataset.barcodeId);
            if (!barcode) {
                alert('Barcode tidak ditemukan.');
                return;
            }

            const printWindow = window.open('', '_blank', 'width=460,height=360');
            if (!printWindow) {
                alert('Izinkan pop-up di browser untuk mencetak label.');
                return;
            }

            const name = button.dataset.name || '';
            const sku = button.dataset.sku || '';
            const price = button.dataset.price || '';
            const barcodeSvgHtml = barcode.outerHTML;

            printWindow.document.write(`
                <!DOCTYPE html>
                <html>
                <head>
                    <meta charset="utf-8">
                    <title>Cetak Label - ${sku}</title>
                    <style>
                        @page {
                            size: 60mm 40mm;
                            margin: 2mm;
                        }
                        * {
                            box-sizing: border-box;
                            margin: 0;
                            padding: 0;
                        }
                        body {
                            font-family: Arial, sans-serif;
                            display: flex;
                            align-items: center;
                            justify-content: center;
                            min-height: 100vh;
                            background: #fff;
                        }
                        .label-card {
                            width: 56mm;
                            padding: 4mm 2mm;
                            text-align: center;
                            border: 1px dashed #aaa;
                            border-radius: 4px;
                        }
                        .brand-name {
                            font-size: 8px;
                            font-weight: 700;
                            letter-spacing: 0.5px;
                            color: #666;
                            text-transform: uppercase;
                            margin-bottom: 2px;
                        }
                        .product-name {
                            font-size: 11px;
                            font-weight: bold;
                            color: #111;
                            line-height: 1.25;
                            margin-bottom: 3px;
                            word-break: break-word;
                        }
                        .product-price {
                            font-size: 11px;
                            font-weight: 700;
                            color: #15976c;
                            margin-bottom: 3px;
                        }
                        .barcode-wrapper {
                            margin: 3px auto 0;
                            display: flex;
                            justify-content: center;
                        }
                        .barcode-wrapper svg {
                            max-width: 100%;
                            height: auto;
                        }
                        @media print {
                            body {
                                min-height: auto;
                            }
                            .label-card {
                                border: none;
                                width: 100%;
                                padding: 0;
                            }
                        }
                    </style>
                </head>
                <body>
                    <div class="label-card">
                        <div class="brand-name">Stokita Inventory</div>
                        <div class="product-name">${name}</div>
                        ${price ? `<div class="product-price">${price}</div>` : ''}
                        <div class="barcode-wrapper">
                            ${barcodeSvgHtml}
                        </div>
                    </div>
                </body>
                </html>
            `);

            printWindow.document.close();
            printWindow.focus();
            setTimeout(() => {
                printWindow.print();
            }, 300);
        }
    </script>
@endsection

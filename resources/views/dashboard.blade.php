@extends('layouts.app')

@section('title', 'Dashboard')
@section('heading', 'Dashboard')

@section('content')
    <div class="welcome-row">
        <div>
            <h2>Halo, {{ auth()->user()->name }} 👋</h2>
            <p class="muted">Berikut ringkasan kondisi persediaan hari ini.</p>
        </div>
        <div class="quick-actions">
            <a class="button button-outline" href="{{ route('movements.create', 'keluar') }}">− Stok keluar</a>
            <a class="button button-primary" href="{{ route('movements.create', 'masuk') }}">＋ Stok masuk</a>
        </div>
    </div>

    <div class="stats-grid stats-grid-6">
        <article class="stat-card">
            <div class="stat-icon icon-blue">▦</div>
            <span class="stat-label">Total produk</span>
            <strong class="stat-value">{{ number_format($productCount, 0, ',', '.') }}</strong>
            <span class="stat-caption">Jenis produk terdaftar</span>
        </article>
        <article class="stat-card">
            <div class="stat-icon icon-amber">!</div>
            <span class="stat-label">Stok menipis</span>
            <strong class="stat-value">{{ number_format($lowStockCount, 0, ',', '.') }}</strong>
            <span class="stat-caption">Perlu segera diperiksa</span>
        </article>
        <article class="stat-card">
            <div class="stat-icon icon-green">↓</div>
            <span class="stat-label">Barang masuk hari ini</span>
            <strong class="stat-value">{{ number_format($stockInToday, 2, ',', '.') }}</strong>
            <span class="stat-caption">Unit tercatat hari ini</span>
        </article>
        <article class="stat-card">
            <div class="stat-icon icon-violet">↑</div>
            <span class="stat-label">Barang keluar hari ini</span>
            <strong class="stat-value">{{ number_format($stockOutToday, 2, ',', '.') }}</strong>
            <span class="stat-caption">Unit tercatat hari ini</span>
        </article>
        <article class="stat-card">
            <div class="stat-icon icon-green">✓</div>
            <span class="stat-label">Kondisi baik</span>
            <strong class="stat-value">{{ number_format($goodCount, 0, ',', '.') }}</strong>
            <span class="stat-caption">Siap digunakan · {{ number_format($goodUnits, 0, ',', '.') }} unit</span>
        </article>
        <article class="stat-card">
            <div class="stat-icon icon-red">🔧</div>
            <span class="stat-label">Kondisi rusak</span>
            <strong class="stat-value">{{ number_format($damagedCount, 0, ',', '.') }}</strong>
            <span class="stat-caption">Perlu perbaikan · {{ number_format($damagedUnits, 0, ',', '.') }} unit</span>
        </article>
    </div>

    <section class="panel" style="margin-bottom: 16px">
        <div class="panel-heading">
            <div>
                <h2>Daftar produk</h2>
                <p class="muted">Informasi stok dan aksi produk saat ini</p>
            </div>
            <a class="text-link" href="{{ route('products.index') }}">Kelola semua produk →</a>
        </div>

        <div class="table-wrap">
            <table>
                <thead>
                    <tr>
                        <th>Produk</th>
                        <th>Kategori</th>
                        <th>Harga jual</th>
                        <th>Stok</th>
                        <th>Batas minimum</th>
                        <th>Status</th>
                        <th>Kondisi</th>
                        <th>Barcode</th>
                        <th>Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse ($products as $product)
                        <tr>
                            <td>
                                <strong>{{ $product->name }}</strong>
                                <small class="table-sub">{{ $product->sku }}{{ $product->unit ? ' · ' . $product->unit : '' }}</small>
                            </td>
                            <td>{{ $product->category }}</td>
                            <td>Rp {{ number_format((float) $product->selling_price, 0, ',', '.') }}</td>
                            <td><strong>{{ $product->formatted_stock }}</strong>{{ $product->unit ? ' ' . $product->unit : '' }}</td>
                            <td>{{ $product->formatted_minimum_stock }}{{ $product->unit ? ' ' . $product->unit : '' }}</td>
                            <td>
                                <span class="badge {{ $product->isLowStock() ? 'badge-amber' : 'badge-green' }}">
                                    {{ $product->isLowStock() ? 'Stok menipis' : 'Tersedia' }}
                                </span>
                            </td>
                            <td>
                                <span class="badge {{ $product->isDamaged() ? 'badge-red' : 'badge-green' }}">
                                    {{ \App\Models\Product::CONDITIONS[$product->condition] ?? ucfirst($product->condition) }}
                                </span>
                            </td>
                            <td>
                                <svg id="barcode-dash-{{ $product->id }}" class="barcode-preview" data-sku="{{ $product->sku }}"></svg>
                            </td>
                            <td>
                                <div class="action-row">
                                    <button
                                        type="button"
                                        class="button button-small button-outline"
                                        title="Cetak Label Barcode"
                                        onclick="printProductLabel(this)"
                                        data-barcode-id="barcode-dash-{{ $product->id }}"
                                        data-name="{{ $product->name }}"
                                        data-sku="{{ $product->sku }}"
                                        data-price="Rp {{ number_format((float) $product->selling_price, 0, ',', '.') }}"
                                    >
                                        🖨 Cetak Label
                                    </button>
                                    <a class="button button-small button-outline" href="{{ route('products.edit', $product) }}">Edit</a>
                                    <form method="POST" action="{{ route('products.destroy', $product) }}" onsubmit="return confirm('Hapus produk ini? Produk dengan riwayat stok tidak dapat dihapus.')">
                                        @csrf
                                        @method('DELETE')
                                        <button class="button button-small button-danger" type="submit">Hapus</button>
                                    </form>
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td class="empty-cell" colspan="9">Belum ada produk.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        @if ($products->hasPages())
            <div class="pagination-wrap">{{ $products->links() }}</div>
        @endif
    </section>

    <div class="dashboard-grid">
        <section class="panel">
            <div class="panel-heading">
                <div>
                    <h2>Transaksi terbaru</h2>
                    <p class="muted">Aktivitas stok terakhir</p>
                </div>
                <a class="text-link" href="{{ route('movements.index') }}">Lihat semua →</a>
            </div>

            @if ($recentMovements->isEmpty())
                <div class="empty-state">Belum ada transaksi stok.</div>
            @else
                <div class="table-wrap">
                    <table>
                        <thead>
                            <tr>
                                <th>Produk</th>
                                <th>Tipe</th>
                                <th>Jumlah</th>
                                <th>Petugas</th>
                                <th>Waktu</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach ($recentMovements as $movement)
                                <tr>
                                    <td>
                                        <strong>{{ $movement->product->name }}</strong>
                                        <small class="table-sub">{{ $movement->product->sku }}</small>
                                    </td>
                                    <td>
                                        <span class="badge {{ $movement->type === 'in' ? 'badge-green' : 'badge-blue' }}">
                                            {{ $movement->type === 'in' ? 'Masuk' : 'Keluar' }}
                                        </span>
                                    </td>
                                    <td>
                                        {{ number_format((float) $movement->quantity, 2, ',', '.') }}
                                        {{ $movement->product->unit }}
                                    </td>
                                    <td>{{ $movement->user->name }}</td>
                                    <td>{{ $movement->created_at->format('d/m/Y H:i') }}</td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            @endif
        </section>

        <section class="panel">
            <div class="panel-heading">
                <div>
                    <h2>Perlu restok</h2>
                    <p class="muted">Stok menyentuh batas minimum</p>
                </div>
                @if (auth()->user()->isAdmin())
                    <a class="text-link" href="{{ route('products.index') }}">Produk →</a>
                @endif
            </div>

            @if ($lowStockProducts->isEmpty())
                <div class="empty-state">Semua stok berada di atas batas minimum.</div>
            @else
                <div class="low-stock-list">
                    @foreach ($lowStockProducts as $product)
                        <div class="low-stock-item">
                            <span class="product-dot">{{ strtoupper(substr($product->name, 0, 1)) }}</span>
                            <span class="low-stock-name">
                                <strong>{{ $product->name }}</strong>
                                <small>{{ $product->sku }}</small>
                            </span>
                            <span class="low-stock-amount">
                                {{ $product->formatted_stock }}
                                <small>/ {{ $product->formatted_minimum_stock }} {{ $product->unit }}</small>
                            </span>
                        </div>
                    @endforeach
                </div>
            @endif
        </section>
    </div>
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
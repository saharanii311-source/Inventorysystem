@extends('layouts.app')

@section('title', 'Scan Stok')
@section('heading', 'Scan Stok')

@section('content')
    <div class="page-heading-row">
        <div><h2>Scan stok masuk &amp; keluar</h2><p class="muted">Scan atau unggah screenshot QR produk, lalu simpan sebagai stok masuk atau penjualan ke customer.</p></div>
        <a class="button button-outline" href="{{ route('sales.index') }}">Riwayat transaksi customer →</a>
    </div>

    <section class="panel scan-panel">
        <div class="mode-switch">
            <button type="button" class="mode-btn active" data-mode="masuk">↓ Stok masuk</button>
            <button type="button" class="mode-btn" data-mode="keluar">↑ Stok keluar (penjualan)</button>
        </div>

        <div class="scan-input-row">
            <input id="sku-input" type="text" placeholder="Scan barcode / ketik SKU lalu tekan Enter" autocomplete="off" autofocus>
            <button type="button" class="button button-outline" id="add-sku">Tambah</button>
        </div>

        <label class="dropzone" id="dropzone" for="qr-files">
            <strong>Unggah screenshot QR</strong>
            <span>Klik di sini, seret gambar, atau tempel dengan Ctrl+V. Boleh pilih beberapa gambar sekaligus.</span>
            <input type="file" id="qr-files" accept="image/*" multiple hidden>
        </label>

        <div id="scan-messages" class="scan-messages" aria-live="polite"></div>

        <div class="table-wrap">
            <table>
                <thead>
                    <tr><th>Produk</th><th>Stok</th><th>Jumlah</th><th class="col-price">Harga satuan</th><th class="col-price">Subtotal</th><th></th></tr>
                </thead>
                <tbody id="scan-rows"></tbody>
            </table>
        </div>

        <div class="scan-footer form-grid">
            <div class="field only-out">
                <label for="customer_name">Nama customer</label>
                <input id="customer_name" maxlength="150" placeholder="Kosongkan = Pelanggan umum">
            </div>
            <div class="field only-out">
                <label for="customer_phone">Telepon customer</label>
                <input id="customer_phone" maxlength="30" placeholder="Opsional">
            </div>
            <div class="field only-in">
                <label for="supplier_id">Supplier (opsional)</label>
                <select id="supplier_id">
                    <option value="">— Tanpa supplier —</option>
                    @foreach ($suppliers as $supplier)
                        <option value="{{ $supplier->id }}">{{ $supplier->name }}</option>
                    @endforeach
                </select>
            </div>
            <div class="field" style="grid-column: 1 / -1">
                <label for="notes">Catatan</label>
                <textarea id="notes" rows="2" maxlength="1000" placeholder="Opsional"></textarea>
            </div>
            <div class="form-actions">
                <span class="total-bar only-out">Total: <strong id="grand-total">Rp 0</strong></span>
                <button type="button" class="button button-outline" id="clear-all">Kosongkan</button>
                <button type="button" class="button button-primary" id="save-btn">Simpan transaksi</button>
            </div>
        </div>
    </section>

    <script src="https://cdn.jsdelivr.net/npm/jsqr@1.4.0/dist/jsQR.js"></script>
    <script>
    (function () {
        const lookupUrl = @json(route('scan.lookup'));
        const storeUrl = @json(route('scan.store'));
        const csrf = document.querySelector('meta[name="csrf-token"]').content;
        const money = new Intl.NumberFormat('id-ID');
        const items = new Map();
        let mode = new URLSearchParams(location.search).get('mode') === 'keluar' ? 'keluar' : 'masuk';

        const $ = (id) => document.getElementById(id);
        const rows = $('scan-rows');
        const skuInput = $('sku-input');

        const esc = (s) => String(s ?? '').replace(/[&<>"']/g, (c) => ({ '&': '&amp;', '<': '&lt;', '>': '&gt;', '"': '&quot;', "'": '&#39;' }[c]));

        function message(text, type, linkUrl) {
            const box = document.createElement('div');
            box.className = 'scan-msg scan-msg-' + type;
            box.textContent = text + ' ';
            if (linkUrl) {
                const a = document.createElement('a');
                a.href = linkUrl;
                a.className = 'text-link';
                a.textContent = 'Lihat detail →';
                box.appendChild(a);
            }
            $('scan-messages').prepend(box);
            while ($('scan-messages').children.length > 6) { $('scan-messages').lastChild.remove(); }
        }

        function setMode(next) {
            mode = next;
            document.querySelectorAll('.mode-btn').forEach((b) => b.classList.toggle('active', b.dataset.mode === mode));
            document.querySelectorAll('.only-out').forEach((el) => { el.style.display = mode === 'keluar' ? '' : 'none'; });
            document.querySelectorAll('.only-in').forEach((el) => { el.style.display = mode === 'masuk' ? '' : 'none'; });
            document.querySelectorAll('.col-price').forEach((el) => { el.style.display = mode === 'keluar' ? '' : 'none'; });
            render();
        }

        function grandTotal() {
            let total = 0;
            items.forEach((i) => { total += (parseFloat(i.quantity) || 0) * (parseFloat(i.unit_price) || 0); });
            return total;
        }

        function updateTotals() {
            items.forEach((i, id) => {
                const cell = rows.querySelector('[data-subtotal="' + id + '"]');
                if (cell) { cell.textContent = 'Rp ' + money.format((parseFloat(i.quantity) || 0) * (parseFloat(i.unit_price) || 0)); }
                const tr = rows.querySelector('tr[data-id="' + id + '"]');
                if (tr) { tr.classList.toggle('row-warn', mode === 'keluar' && (parseFloat(i.quantity) || 0) > i.stock); }
            });
            $('grand-total').textContent = 'Rp ' + money.format(grandTotal());
        }

        function render() {
            if (items.size === 0) {
                rows.innerHTML = '<tr><td class="empty-cell" colspan="6">Belum ada produk. Scan SKU atau unggah screenshot QR.</td></tr>';
                updateTotals();
                return;
            }
            let html = '';
            items.forEach((i, id) => {
                html += '<tr data-id="' + id + '">'
                    + '<td><strong>' + esc(i.name) + '</strong><small class="table-sub">' + esc(i.sku) + '</small></td>'
                    + '<td>' + esc(i.stock_label) + ' ' + esc(i.unit) + '</td>'
                    + '<td><input class="qty-input" type="number" min="0.01" step="any" value="' + esc(i.quantity) + '" data-field="quantity" data-id="' + id + '"></td>'
                    + '<td class="col-price" style="display:' + (mode === 'keluar' ? '' : 'none') + '"><input class="price-input" type="number" min="0" step="any" value="' + esc(i.unit_price) + '" data-field="unit_price" data-id="' + id + '"></td>'
                    + '<td class="col-price" style="display:' + (mode === 'keluar' ? '' : 'none') + '" data-subtotal="' + id + '"></td>'
                    + '<td><button type="button" class="button button-small button-danger" data-remove="' + id + '">Hapus</button></td>'
                    + '</tr>';
            });
            rows.innerHTML = html;
            updateTotals();
        }

        rows.addEventListener('input', (e) => {
            const field = e.target.dataset.field;
            if (!field) { return; }
            const item = items.get(Number(e.target.dataset.id));
            if (item) { item[field] = e.target.value; updateTotals(); }
        });

        rows.addEventListener('click', (e) => {
            const id = e.target.dataset.remove;
            if (id) { items.delete(Number(id)); render(); }
        });

        async function addBySku(sku) {
            sku = String(sku || '').trim();
            if (!sku) { return false; }
            try {
                const res = await fetch(lookupUrl + '?sku=' + encodeURIComponent(sku), { headers: { 'Accept': 'application/json' } });
                const body = await res.json().catch(() => ({}));
                if (!res.ok) { message(body.message || 'Produk tidak ditemukan.', 'error'); return false; }
                const existing = items.get(body.id);
                if (existing) {
                    existing.quantity = (parseFloat(existing.quantity) || 0) + 1;
                } else {
                    items.set(body.id, Object.assign({}, body, { quantity: 1, unit_price: body.price }));
                }
                render();
                message('Ditambahkan: ' + body.name + ' (' + body.sku + ')', 'ok');
                return true;
            } catch (err) {
                message('Gagal menghubungi server saat mencari SKU ' + sku + '.', 'error');
                return false;
            }
        }

        function decodeImage(file) {
            return new Promise((resolve) => {
                const url = URL.createObjectURL(file);
                const img = new Image();
                img.onload = () => {
                    let found = null;
                    for (const scale of [1, 0.5, 2]) {
                        const w = Math.round(img.naturalWidth * scale);
                        const h = Math.round(img.naturalHeight * scale);
                        if (w < 30 || h < 30 || w * h > 16000000) { continue; }
                        const canvas = document.createElement('canvas');
                        canvas.width = w;
                        canvas.height = h;
                        const ctx = canvas.getContext('2d', { willReadFrequently: true });
                        ctx.drawImage(img, 0, 0, w, h);
                        const data = ctx.getImageData(0, 0, w, h);
                        const code = jsQR(data.data, w, h, { inversionAttempts: 'attemptBoth' });
                        if (code && code.data) { found = code.data.trim(); break; }
                    }
                    URL.revokeObjectURL(url);
                    resolve(found);
                };
                img.onerror = () => { URL.revokeObjectURL(url); resolve(null); };
                img.src = url;
            });
        }

        async function handleFiles(files) {
            if (typeof jsQR === 'undefined') {
                message('Pembaca QR belum termuat. Periksa koneksi internet lalu muat ulang halaman.', 'error');
                return;
            }
            for (const file of files) {
                const text = await decodeImage(file);
                if (!text) { message('QR tidak terbaca pada gambar "' + (file.name || 'tempel') + '". Coba screenshot yang lebih besar dan jelas.', 'error'); continue; }
                await addBySku(text);
            }
        }

        $('qr-files').addEventListener('change', (e) => { handleFiles([...e.target.files]); e.target.value = ''; });
        const dz = $('dropzone');
        ['dragenter', 'dragover'].forEach((ev) => dz.addEventListener(ev, (e) => { e.preventDefault(); dz.classList.add('drag'); }));
        ['dragleave', 'drop'].forEach((ev) => dz.addEventListener(ev, (e) => { e.preventDefault(); dz.classList.remove('drag'); }));
        dz.addEventListener('drop', (e) => handleFiles([...e.dataTransfer.files].filter((f) => f.type.startsWith('image/'))));
        document.addEventListener('paste', (e) => {
            const files = [...(e.clipboardData ? e.clipboardData.files : [])].filter((f) => f.type.startsWith('image/'));
            if (files.length) { e.preventDefault(); handleFiles(files); }
        });

        skuInput.addEventListener('keydown', async (e) => {
            if (e.key === 'Enter') { e.preventDefault(); const v = skuInput.value; skuInput.value = ''; await addBySku(v); skuInput.focus(); }
        });
        $('add-sku').addEventListener('click', async () => { const v = skuInput.value; skuInput.value = ''; await addBySku(v); skuInput.focus(); });

        document.querySelectorAll('.mode-btn').forEach((b) => b.addEventListener('click', () => setMode(b.dataset.mode)));
        $('clear-all').addEventListener('click', () => { items.clear(); render(); });

        $('save-btn').addEventListener('click', async () => {
            if (items.size === 0) { message('Belum ada produk untuk disimpan.', 'error'); return; }
            const btn = $('save-btn');
            btn.disabled = true;
            const payload = {
                mode: mode,
                items: [...items.values()].map((i) => ({
                    product_id: i.id,
                    quantity: i.quantity,
                    unit_price: mode === 'keluar' ? i.unit_price : null,
                })),
                customer_name: mode === 'keluar' ? $('customer_name').value : null,
                customer_phone: mode === 'keluar' ? $('customer_phone').value : null,
                supplier_id: mode === 'masuk' ? ($('supplier_id').value || null) : null,
                notes: $('notes').value || null,
            };
            try {
                const res = await fetch(storeUrl, {
                    method: 'POST',
                    headers: { 'Content-Type': 'application/json', 'Accept': 'application/json', 'X-CSRF-TOKEN': csrf },
                    body: JSON.stringify(payload),
                });
                const body = await res.json().catch(() => ({}));
                if (!res.ok) {
                    const list = body.errors ? Object.values(body.errors).flat() : [body.message || 'Gagal menyimpan transaksi.'];
                    list.forEach((m) => message(m, 'error'));
                } else {
                    items.clear();
                    render();
                    ['customer_name', 'customer_phone', 'notes'].forEach((id) => { $(id).value = ''; });
                    $('supplier_id').value = '';
                    message(body.message, 'ok', body.sale_url);
                }
            } catch (err) {
                message('Gagal menghubungi server. Coba lagi.', 'error');
            } finally {
                btn.disabled = false;
                skuInput.focus();
            }
        });

        setMode(mode);
    })();
    </script>
@endsection

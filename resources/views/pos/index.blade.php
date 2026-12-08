@extends('layouts.app')
@section('title', 'Kasir / POS')

@section('content')
<div class="page-head pos-heading">
    <div>
        <span class="pos-eyebrow">POINT OF SALE</span>
        <h1>Kasir / POS</h1>
        <p class="sub mb-0">Cari produk, masukkan ke keranjang, lalu selesaikan pembayaran.</p>
    </div>
    <a href="{{ route('modules.show', 'transactions') }}" class="btn btn-outline-primary">
        <i class="bi bi-clock-history me-1"></i> Riwayat transaksi
    </a>
</div>

<div id="offlineStatus" class="alert alert-info py-2 small mb-3" role="status" aria-live="polite">Memuat katalog produk untuk penggunaan offline…</div>
<div class="row g-3 align-items-start">
    <section class="col-xl-7">
        <div class="card p-3 p-lg-4">
            <form method="GET" action="{{ route('pos.index') }}" id="productSearchForm" class="pos-search mb-3">
                <div class="pos-search-field">
                    <i class="bi bi-search"></i>
                    <input id="productSearch" type="search" name="q" value="{{ request('q') }}"
                        class="form-control" placeholder="Cari nama, SKU, atau scan barcode..."
                        autocomplete="off" aria-label="Cari produk">
                    @if(request('q'))
                        <a href="{{ route('pos.index', request()->except('q', 'page')) }}" class="pos-clear-search" aria-label="Hapus pencarian"><i class="bi bi-x-lg"></i></a>
                    @endif
                </div>
                <select id="categoryFilter" name="category" class="form-select pos-category" aria-label="Filter kategori" >
                    <option value="">Semua kategori</option>
                    @foreach($categories as $category)
                        <option value="{{ $category->id }}" @selected((string)request('category') === (string)$category->id)>{{ $category->name }}</option>
                    @endforeach
                </select>
                <button class="btn btn-primary" type="submit">Cari</button>
            </form>

            <div class="d-flex justify-content-between align-items-center mb-3">
                <div>
                    <h2 class="pos-section-title mb-1">Daftar produk</h2>
                    <span id="posProductCount" class="text-secondary small">{{ $products->total() }} produk ditemukan</span>
                </div>
                <span class="pos-shortcut d-none d-md-inline"><kbd>/</kbd> Cari produk</span>
            </div>

            <div class="row g-2" id="posProductGrid">
                @forelse($products as $p)
                    <div class="col-sm-6 col-lg-4">
                        <button type="button" class="pos-product w-100 text-start"
                            data-id="{{ $p->id }}" data-name="{{ $p->name }}"
                            data-price="{{ (int)$p->selling_price }}" data-stock="{{ $p->stock }}"
                            {{ $p->stock < 1 ? 'disabled' : '' }}>
                            <span class="pos-product-top">
                                <span class="pos-product-icon"><i class="bi bi-box-seam"></i></span>
                                @if($p->stock < 1)
                                    <span class="stock-badge stock-empty">Habis</span>
                                @elseif($p->stock <= $p->minimum_stock)
                                    <span class="stock-badge stock-low">Stok menipis</span>
                                @else
                                    <span class="stock-badge stock-ready">Tersedia</span>
                                @endif
                            </span>
                            <strong>{{ $p->name }}</strong>
                            <small>{{ $p->sku }} · {{ $p->stock }} {{ $p->unit }}</small>
                            <b>Rp {{ number_format($p->selling_price, 0, ',', '.') }}</b>
                        </button>
                    </div>
                @empty
                    <div class="col-12">
                        <div class="pos-empty">
                            <i class="bi bi-search"></i>
                            <strong>Produk tidak ditemukan</strong>
                            <span>Coba kata kunci atau kategori yang berbeda.</span>
                            <a href="{{ route('pos.index') }}" class="btn btn-sm btn-outline-primary mt-2">Tampilkan semua produk</a>
                        </div>
                    </div>
                @endforelse
            </div>
            <div class="mt-3">{{ $products->links() }}</div>
        </div>
    </section>

    <section class="col-xl-5">
        <div class="card p-3 p-lg-4 pos-cart">
            <div class="d-flex align-items-center justify-content-between mb-3">
                <div>
                    <span class="pos-eyebrow">CURRENT ORDER</span>
                    <h2 class="pos-section-title mb-0">Keranjang</h2>
                </div>
                <button type="button" id="clearCartButton" class="btn btn-sm btn-light border" disabled>
                    <i class="bi bi-trash3 me-1"></i> Kosongkan
                </button>
            </div>

            <div id="cartItems" class="pos-cart-items" aria-live="polite">
                <div class="pos-cart-empty"><i class="bi bi-basket3"></i><span>Keranjang masih kosong</span><small>Pilih produk untuk memulai transaksi.</small></div>
            </div>

            <div class="pos-summary">
                <div class="d-flex justify-content-between"><span>Subtotal</span><strong id="subtotalText">Rp 0</strong></div>
                <label for="discountInput" class="form-label small mt-3 mb-1">Diskon transaksi (Rp)</label>
                <input id="discountInput" type="number" min="0" step="1" value="0" class="form-control" inputmode="numeric">
                <div class="d-flex justify-content-between align-items-center pos-total mt-3">
                    <span>Total pembayaran</span><strong id="totalText">Rp 0</strong>
                </div>
            </div>

            <div class="pos-customer-fields mt-3">
                <h3 class="pos-field-heading">Informasi pelanggan <span>Opsional</span></h3>
                <div class="row g-2">
                    <div class="col-md-6"><input id="customerName" class="form-control" maxlength="150" placeholder="Nama pelanggan" autocomplete="off"></div>
                    <div class="col-md-6"><input id="customerPhone" type="tel" maxlength="30" class="form-control" placeholder="Nomor telepon" inputmode="tel" autocomplete="off"></div>
                </div>
            </div>

            <div class="mt-3">
                <label for="paymentMethod" class="form-label small fw-semibold">Metode pembayaran</label>
                <select id="paymentMethod" class="form-select">
                    <option>Tunai</option><option>QRIS</option><option>Transfer</option><option>Debit</option>
                </select>
                <label for="paidAmount" class="form-label small fw-semibold mt-3">Uang diterima (Rp)</label>
                <input id="paidAmount" type="number" min="0" step="1" class="form-control form-control-lg" placeholder="0" inputmode="numeric">
                <div id="quickCash" class="quick-cash mt-2">
                    <button type="button" data-value="exact">Uang pas</button>
                    <button type="button" data-value="20000">20.000</button>
                    <button type="button" data-value="50000">50.000</button>
                    <button type="button" data-value="100000">100.000</button>
                </div>
                <div class="d-flex justify-content-between align-items-center mt-3">
                    <span class="text-secondary small">Kembalian</span>
                    <strong id="changeText" class="pos-change">Rp 0</strong>
                </div>
            </div>

            <button id="checkoutButton" class="btn btn-primary btn-lg w-100 mt-3" disabled>
                <i class="bi bi-check2-circle me-1"></i> Simpan transaksi
            </button>
            <div id="posMessage" class="small mt-2" role="status" aria-live="polite"></div>
            <p class="pos-security-note mb-0"><i class="bi bi-shield-check me-1"></i> Stok dan total akan divalidasi ulang oleh server saat transaksi disimpan.</p>
        </div>
    </section>
</div>
<button type="button" id="mobileCartToggle" class="mobile-cart-trigger" hidden><span><i class="bi bi-basket3 me-2"></i><span id="mobileCartCount">Keranjang · 0 item</span></span><strong id="mobileCartTotal">Rp 0</strong></button>
<button type="button" id="mobileCartBackdrop" class="mobile-cart-backdrop" aria-label="Tutup keranjang" hidden></button>
@endsection

@push('styles')
<style>
.pos-heading{align-items:center}.pos-eyebrow{display:block;color:#7c8ba1;font-size:10px;font-weight:800;letter-spacing:.13em;margin-bottom:5px}.pos-section-title{font-size:17px;font-weight:750;letter-spacing:-.02em}.pos-search{display:grid;grid-template-columns:minmax(0,1fr) 180px auto;gap:8px}.pos-search-field{position:relative}.pos-search-field>i{position:absolute;left:13px;top:50%;transform:translateY(-50%);color:#8b98aa}.pos-search-field input{padding-left:38px;padding-right:38px;min-height:42px}.pos-clear-search{position:absolute;right:12px;top:50%;transform:translateY(-50%);color:#8994a5}.pos-category{min-height:42px}.pos-shortcut{font-size:11px;color:#8490a2}.pos-shortcut kbd{background:#f1f4f8;border:1px solid #e1e6ed;border-radius:5px;padding:2px 6px;color:#526174}.pos-product{border:1px solid #e8edf4;background:var(--bs-card-bg,#fff);color:inherit;border-radius:12px;padding:12px;display:flex;flex-direction:column;gap:7px;cursor:pointer;min-height:145px;transition:border-color .15s,transform .15s,box-shadow .15s}.pos-product:hover{border-color:#4778e8;transform:translateY(-2px);box-shadow:0 7px 18px rgba(40,75,140,.08)}.pos-product:disabled{opacity:.55;cursor:not-allowed;transform:none;box-shadow:none}.pos-product strong{font-size:13px;line-height:1.4}.pos-product small{color:#8490a2;font-size:10px}.pos-product b{color:#4778e8;font-size:13px;margin-top:auto}.pos-product-top{display:flex;justify-content:space-between;align-items:center}.pos-product-icon{width:30px;height:30px;border-radius:9px;display:grid;place-items:center;background:#eef3ff;color:#4778e8}.stock-badge{font-size:9px;font-weight:700;border-radius:20px;padding:4px 7px}.stock-ready{background:#eaf7ef;color:#21834a}.stock-low{background:#fff5df;color:#9a6900}.stock-empty{background:#fcecec;color:#b13d3d}.pos-cart{position:sticky;top:15px}.pos-cart-items{max-height:330px;overflow:auto}.pos-cart-empty,.pos-empty{display:flex;align-items:center;justify-content:center;flex-direction:column;gap:7px;color:#8490a2;text-align:center;padding:30px 10px}.pos-cart-empty i,.pos-empty i{font-size:28px;color:#a7b3c3}.pos-cart-empty span,.pos-empty strong{font-size:13px;font-weight:700;color:var(--bs-body-color)}.pos-cart-empty small,.pos-empty span{font-size:11px}.cart-line{display:grid;grid-template-columns:minmax(0,1fr) auto;gap:8px;padding:11px 0;border-bottom:1px solid var(--bs-border-color)}.cart-line strong{font-size:12px;display:block}.cart-line small{display:block;color:#8792a4;font-size:10px;margin-top:3px}.cart-line-total{font-size:11px;font-weight:700;text-align:right;margin-top:4px}.qty-controls{display:flex;align-items:center;gap:7px}.qty-controls button{border:1px solid var(--bs-border-color);background:var(--bs-tertiary-bg);color:inherit;border-radius:7px;width:27px;height:27px}.qty-controls span{font-size:11px;font-weight:700;min-width:12px;text-align:center}.pos-summary{border-top:1px solid var(--bs-border-color);border-bottom:1px solid var(--bs-border-color);padding:14px 0;margin-top:8px;font-size:12px}.pos-summary .form-control,.pos-customer-fields .form-control{font-size:12px;min-height:39px}.pos-total{font-size:13px}.pos-total strong{font-size:21px;color:#4778e8}.pos-field-heading{font-size:12px;font-weight:750;margin-bottom:9px}.pos-field-heading span{font-weight:400;color:#8994a5;margin-left:5px}.quick-cash{display:flex;flex-wrap:wrap;gap:6px}.quick-cash button{border:1px solid var(--bs-border-color);background:var(--bs-tertiary-bg);color:inherit;border-radius:7px;padding:5px 9px;font-size:10px}.quick-cash button:hover{border-color:#4778e8;color:#4778e8}.pos-change{font-size:15px}.pos-security-note{font-size:10px;color:#8792a4;margin-top:10px}.pos-security-note i{color:#26965a}@media(max-width:1199px){.pos-cart{position:static}}.mobile-cart-trigger,.mobile-cart-backdrop{display:none}
@media(max-width:1199px){
 .mobile-cart-trigger{position:fixed;display:flex;align-items:center;justify-content:space-between;gap:12px;left:14px;right:14px;bottom:calc(12px + env(safe-area-inset-bottom));z-index:1040;padding:14px 17px;border:0;border-radius:13px;background:#356ed8;color:#fff;box-shadow:0 10px 30px rgba(30,75,160,.28);font-size:12px}
 .mobile-cart-trigger strong{font-size:15px}
 .mobile-cart-trigger[hidden],.mobile-cart-backdrop[hidden]{display:none}
 .mobile-cart-backdrop{display:block;position:fixed;inset:0;z-index:1045;border:0;background:rgba(9,20,37,.52)}
 .pos-cart.mobile-open{position:fixed;z-index:1050;left:10px;right:10px;bottom:10px;top:auto;max-height:88dvh;overflow:auto;padding-bottom:calc(18px + env(safe-area-inset-bottom));box-shadow:0 18px 60px rgba(5,15,30,.28);border:1px solid var(--bs-border-color)}
 body{padding-bottom:80px}
}
@media(max-width:575px){.pos-heading{align-items:flex-start;gap:12px;flex-direction:column}.pos-search{grid-template-columns:1fr auto}.pos-category{grid-column:1/-1;grid-row:2}.pos-product{min-height:135px}.pos-cart-items{max-height:280px}}
</style>
@endpush

@push('scripts')
<script>
(() => {
    const cart = new Map();
    const storageKey = 'kasierin-pos-cart-v1-{{ auth()->user()->store_id }}';
    const requestStorageKey = storageKey + '-pending-request';
    let pendingRequest = null;
    try { pendingRequest = JSON.parse(sessionStorage.getItem(requestStorageKey) || 'null'); } catch (error) {}
    const makeRequestId = () => {
        if (window.crypto?.randomUUID) return window.crypto.randomUUID();
        return 'xxxxxxxx-xxxx-4xxx-yxxx-xxxxxxxxxxxx'.replace(/[xy]/g, char => {
            const random = Math.random() * 16 | 0;
            return (char === 'x' ? random : (random & 3 | 8)).toString(16);
        });
    };
    const requestIdFor = payload => {
        const fingerprint = JSON.stringify(payload);
        if (!pendingRequest || pendingRequest.fingerprint !== fingerprint) {
            pendingRequest = {fingerprint, id: makeRequestId()};
            try { sessionStorage.setItem(requestStorageKey, JSON.stringify(pendingRequest)); } catch (error) {}
        }
        return pendingRequest.id;
    };
    const clearPendingRequest = () => {
        pendingRequest = null;
        try { sessionStorage.removeItem(requestStorageKey); } catch (error) {}
    };
    const persistCart = () => {
        try { sessionStorage.setItem(storageKey, JSON.stringify(Array.from(cart.values()))); } catch (error) {}
    };
    const restoreCart = () => {
        try {
            const saved = JSON.parse(sessionStorage.getItem(storageKey) || '[]');
            if (!Array.isArray(saved)) return;
            saved.forEach(item => {
                const id = Number(item.id), price = Number(item.price), stock = Number(item.stock), qty = Number(item.qty);
                if (Number.isSafeInteger(id) && id > 0 && Number.isSafeInteger(price) && price >= 0
                    && Number.isSafeInteger(stock) && stock > 0 && Number.isSafeInteger(qty) && qty > 0
                    && typeof item.name === 'string') {
                    cart.set(id, {id, name: item.name.slice(0, 150), price, stock, qty: Math.min(qty, stock)});
                }
            });
        } catch (error) { try { sessionStorage.removeItem(storageKey); } catch (ignored) {} }
    };
    const fmt = value => 'Rp ' + new Intl.NumberFormat('id-ID').format(value);
    const $ = id => document.getElementById(id);
    const storeId = Number('{{ auth()->user()->store_id }}');
    const productGrid = $('posProductGrid');
    let catalogProducts = null;
    let catalogCategories = [];

    const offlineDb = new Promise((resolve, reject) => {
        if (!('indexedDB' in window)) { reject(new Error('IndexedDB tidak tersedia')); return; }
        const request = indexedDB.open('kasierin-pos-offline-v1', 1);
        request.onupgradeneeded = () => {
            const db = request.result;
            if (!db.objectStoreNames.contains('catalog')) db.createObjectStore('catalog', {keyPath: 'storeId'});
            if (!db.objectStoreNames.contains('outbox')) db.createObjectStore('outbox', {keyPath: 'id'});
        };
        request.onsuccess = () => resolve(request.result);
        request.onerror = () => reject(request.error || new Error('Database offline tidak dapat dibuka'));
    });
    const dbRequest = async (storeName, mode, operation) => {
        const db = await offlineDb;
        return new Promise((resolve, reject) => {
            const tx = db.transaction(storeName, mode);
            const request = operation(tx.objectStore(storeName));
            request.onsuccess = () => resolve(request.result);
            request.onerror = () => reject(request.error);
        });
    };
    const saveCatalog = record => dbRequest('catalog', 'readwrite', store => store.put(record));
    const loadCatalog = () => dbRequest('catalog', 'readonly', store => store.get(storeId));
    const saveOutbox = record => dbRequest('outbox', 'readwrite', store => store.put(record));
    const loadOutbox = () => dbRequest('outbox', 'readonly', store => store.getAll());

    const setOfflineStatus = (message, kind = 'info') => {
        const status = $('offlineStatus');
        if (!status) return;
        status.className = 'alert alert-' + kind + ' py-2 small mb-3';
        status.textContent = message;
    };
    const refreshCartFromCatalog = () => {
        if (!Array.isArray(catalogProducts)) return;
        const byId = new Map(catalogProducts.map(product => [Number(product.id), product]));
        cart.forEach((item, id) => {
            const latest = byId.get(Number(id));
            if (!latest || Number(latest.stock) < 1) {
                cart.delete(id);
                return;
            }
            item.name = latest.name;
            item.price = Number(latest.price);
            item.stock = Number(latest.stock);
            item.qty = Math.min(item.qty, item.stock);
        });
        render();
    };
    const renderCatalog = () => {
        if (!Array.isArray(catalogProducts) || !productGrid) return;
        const search = ($('productSearch').value || '').trim().toLocaleLowerCase('id-ID');
        const category = $('categoryFilter').value;
        const filtered = catalogProducts.filter(product => {
            const matchesSearch = !search || [product.name, product.sku, product.barcode || '']
                .some(value => String(value).toLocaleLowerCase('id-ID').includes(search));
            const matchesCategory = !category || String(product.category_id || '') === category;
            return matchesSearch && matchesCategory;
        });
        productGrid.replaceChildren();
        if (!filtered.length) {
            const emptyCol = document.createElement('div');
            emptyCol.className = 'col-12';
            const empty = document.createElement('div');
            empty.className = 'pos-empty';
            const title = document.createElement('strong');
            title.textContent = 'Produk tidak ditemukan';
            const hint = document.createElement('span');
            hint.textContent = 'Coba kata kunci atau kategori yang berbeda.';
            empty.append(title, hint);
            emptyCol.append(empty);
            productGrid.append(emptyCol);
        }
        filtered.forEach(product => {
            const col = document.createElement('div');
            col.className = 'col-sm-6 col-lg-4';
            const button = document.createElement('button');
            button.type = 'button';
            button.className = 'pos-product w-100 text-start';
            button.dataset.id = product.id;
            button.dataset.name = product.name;
            button.dataset.price = product.price;
            button.dataset.stock = product.stock;
            button.disabled = Number(product.stock) < 1;
            const top = document.createElement('span');
            top.className = 'pos-product-top';
            const icon = document.createElement('span');
            icon.className = 'pos-product-icon';
            const iconGlyph = document.createElement('i');
            iconGlyph.className = 'bi bi-box-seam';
            icon.append(iconGlyph);
            const badge = document.createElement('span');
            badge.className = 'stock-badge ' + (product.stock < 1 ? 'stock-empty' : product.stock <= product.minimum_stock ? 'stock-low' : 'stock-ready');
            badge.textContent = product.stock < 1 ? 'Habis' : product.stock <= product.minimum_stock ? 'Stok menipis' : 'Tersedia';
            top.append(icon, badge);
            const name = document.createElement('strong');
            name.textContent = product.name;
            const detail = document.createElement('small');
            detail.textContent = product.sku + ' · ' + product.stock + ' ' + product.unit;
            const price = document.createElement('b');
            price.textContent = fmt(Number(product.price));
            button.append(top, name, detail, price);
            col.append(button);
            productGrid.append(col);
        });
        $('posProductCount').textContent = filtered.length + ' produk ditemukan' + (navigator.onLine ? '' : ' · katalog tersimpan');
    };
    const reservePendingQuantities = async products => {
        const records = await loadOutbox();
        const reserved = new Map();
        records.filter(record => record.storeId === storeId && ['pending', 'needs_review'].includes(record.status))
            .forEach(record => record.payload.items.forEach(item => {
                const id = Number(item.product_id);
                reserved.set(id, (reserved.get(id) || 0) + Number(item.quantity));
            }));
        return products.map(product => ({
            ...product,
            stock: Math.max(0, Number(product.stock) - (reserved.get(Number(product.id)) || 0))
        }));
    };
    const refreshOfflineCatalog = async () => {
        try {
            const response = await fetch('{{ route('pos.offline-catalog') }}', {
                headers: {'Accept': 'application/json'},
                credentials: 'same-origin',
                cache: 'no-store'
            });
            if (response.redirected) {
                setOfflineStatus('Sesi POS perlu diperbarui. Hubungkan perangkat dan buka kembali POS setelah verifikasi PIN.', 'warning');
                return;
            }
            if (!response.headers.get('content-type')?.includes('application/json')) throw new Error('Katalog server tidak mengembalikan data JSON.');
            if (!response.ok) throw new Error('Katalog server tidak dapat dimuat.');
            const data = await response.json();
            catalogProducts = await reservePendingQuantities(data.products || []);
            catalogCategories = data.categories || [];
            refreshCartFromCatalog();
            await saveCatalog({storeId, products: catalogProducts, categories: catalogCategories, generatedAt: data.generated_at});
            const selected = $('categoryFilter').value;
            $('categoryFilter').replaceChildren(new Option('Semua kategori', ''));
            catalogCategories.forEach(category => $('categoryFilter').add(new Option(category.name, category.id)));
            $('categoryFilter').value = selected;
            renderCatalog();
            setOfflineStatus('Online · katalog offline diperbarui ' + new Date(data.generated_at).toLocaleString('id-ID'), 'success');
        } catch (error) {
            try {
                const cached = await loadCatalog();
                if (!cached || Number(cached.storeId) !== storeId) throw error;
                catalogProducts = cached.products || [];
                catalogCategories = cached.categories || [];
                refreshCartFromCatalog();
                const selected = $('categoryFilter').value;
                $('categoryFilter').replaceChildren(new Option('Semua kategori', ''));
                catalogCategories.forEach(category => $('categoryFilter').add(new Option(category.name, category.id)));
                $('categoryFilter').value = selected;
                renderCatalog();
                setOfflineStatus('Mode offline · memakai katalog tersimpan (' + new Date(cached.generatedAt).toLocaleString('id-ID') + '). Stok akan divalidasi server saat sinkronisasi.', 'warning');
            } catch (cacheError) {
                setOfflineStatus('Katalog offline belum tersedia. Buka POS saat online terlebih dahulu.', 'warning');
            }
        }
    };
    const syncPendingSales = async () => {
        if (!navigator.onLine) return;
        try {
            const records = (await loadOutbox()).filter(record => record.storeId === storeId && record.status === 'pending');
            if (!records.length) return;
            let synced = 0;
            for (const record of records) {
                try {
                    const response = await fetch('{{ route('sales.store') }}', {
                        method: 'POST',
                        headers: {
                            'Content-Type': 'application/json',
                            'Accept': 'application/json',
                            'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]')?.content || '{{ csrf_token() }}'
                        },
                        credentials: 'same-origin',
                        body: JSON.stringify(record.payload)
                    });
                    if (response.redirected || !response.headers.get('content-type')?.includes('application/json')) {
                        setOfflineStatus('Sesi POS perlu diperbarui sebelum transaksi offline dapat disinkronkan.', 'warning');
                        return;
                    }
                    const payload = await response.json().catch(() => ({}));
                    if (response.ok) {
                        await saveOutbox({...record, status: 'synced', invoiceNumber: payload.sale?.invoice_number, receiptUrl: payload.sale?.receipt_url, syncedAt: new Date().toISOString()});
                        synced++;
                    } else if (response.status === 422) {
                        await saveOutbox({...record, status: 'needs_review', error: Object.values(payload.errors || {}).flat().join(' ') || payload.message || 'Stok atau data transaksi perlu diperiksa.'});
                    } else if ([401, 403, 419].includes(response.status)) {
                        setOfflineStatus('Ada transaksi offline menunggu. Sesi perlu diperbarui sebelum sinkronisasi.', 'warning');
                        return;
                    } else {
                        return;
                    }
                } catch (error) { return; }
            }
            if (synced) {
                await refreshOfflineCatalog();
                setOfflineStatus(synced + ' transaksi offline berhasil disinkronkan. Periksa riwayat transaksi untuk struk.', 'success');
            }
            const unresolved = (await loadOutbox()).filter(record => record.storeId === storeId && record.status === 'needs_review');
            if (unresolved.length) setOfflineStatus(unresolved.length + ' transaksi offline perlu pemeriksaan stok/data sebelum dicatat.', 'warning');
        } catch (error) {
            setOfflineStatus('Penyimpanan offline belum siap pada perangkat ini.', 'warning');
        }
    };
    const queueOfflineSale = async payload => {
        const db = await offlineDb;
        await new Promise((resolve, reject) => {
            const tx = db.transaction(['catalog', 'outbox'], 'readwrite');
            const catalogStore = tx.objectStore('catalog');
            const outboxStore = tx.objectStore('outbox');
            outboxStore.put({id: payload.client_request_id, storeId, payload, status: 'pending', createdAt: new Date().toISOString()});
            const request = catalogStore.get(storeId);
            let queueError = null;
            request.onsuccess = () => {
                const cached = request.result;
                if (!cached) {
                    queueError = new Error('Katalog offline belum tersimpan. Hubungkan perangkat ke internet sebelum menggunakan checkout offline.');
                    tx.abort();
                    return;
                }
                const quantities = new Map(payload.items.map(item => [Number(item.product_id), Number(item.quantity)]));
                for (const [productId, quantity] of quantities) {
                    const product = cached.products.find(item => Number(item.id) === productId);
                    if (!product || Number(product.stock) < quantity) {
                        queueError = new Error('Stok lokal tidak mencukupi untuk salah satu produk. Perbarui katalog saat online.');
                        tx.abort();
                        return;
                    }
                }
                cached.products = cached.products.map(product => ({
                    ...product,
                    stock: Math.max(0, Number(product.stock) - (quantities.get(Number(product.id)) || 0))
                }));
                catalogStore.put(cached);
                catalogProducts = cached.products;
            };
            request.onerror = () => reject(request.error);
            tx.oncomplete = resolve;
            tx.onerror = () => reject(queueError || tx.error);
            tx.onabort = () => reject(queueError || tx.error || new Error('Penyimpanan offline dibatalkan'));
        });
        renderCatalog();
    };
    const itemsEl = $('cartItems');
    const discountEl = $('discountInput');
    const paidEl = $('paidAmount');
    const checkoutButton = $('checkoutButton');
    const subtotal = () => Array.from(cart.values()).reduce((sum, item) => sum + item.price * item.qty, 0);
    const safeNumber = value => {
        const number = Number(value);
        return Number.isSafeInteger(number) && number >= 0 ? number : 0;
    };
    const totals = () => {
        const sub = subtotal();
        const discount = Math.min(safeNumber(discountEl.value), sub);
        return { sub, discount, due: sub - discount };
    };

    function render() {
        itemsEl.replaceChildren();
        if (!cart.size) {
            const empty = document.createElement('div');
            empty.className = 'pos-cart-empty';
            const icon = document.createElement('i');
            icon.className = 'bi bi-basket3';
            const title = document.createElement('span');
            title.textContent = 'Keranjang masih kosong';
            const hint = document.createElement('small');
            hint.textContent = 'Pilih produk untuk memulai transaksi.';
            empty.append(icon, title, hint);
            itemsEl.append(empty);
        }

        cart.forEach(item => {
            const row = document.createElement('div');
            row.className = 'cart-line';
            const info = document.createElement('div');
            const name = document.createElement('strong');
            name.textContent = item.name;
            const detail = document.createElement('small');
            detail.textContent = fmt(item.price) + ' × ' + item.qty;
            const lineTotal = document.createElement('div');
            lineTotal.className = 'cart-line-total';
            lineTotal.textContent = fmt(item.price * item.qty);
            info.append(name, detail, lineTotal);

            const controls = document.createElement('div');
            controls.className = 'qty-controls';
            [['−', -1], ['+', 1]].forEach(([label, delta]) => {
                const button = document.createElement('button');
                button.type = 'button';
                button.textContent = label;
                button.setAttribute('aria-label', (delta > 0 ? 'Tambah ' : 'Kurangi ') + item.name);
                button.addEventListener('click', () => changeQuantity(item.id, delta));
                controls.append(button);
            });
            const quantity = document.createElement('span');
            quantity.textContent = item.qty;
            controls.append(quantity);
            row.append(info, controls);
            itemsEl.append(row);
        });

        const { sub, due } = totals();
        const received = safeNumber(paidEl.value);
        $('subtotalText').textContent = fmt(sub);
        $('totalText').textContent = fmt(due);
        $('changeText').textContent = fmt(Math.max(0, received - due));
        $('clearCartButton').disabled = cart.size === 0;
        checkoutButton.disabled = cart.size === 0;
        persistCart();
        const mobileTrigger = $('mobileCartToggle');
        if (mobileTrigger) {
            mobileTrigger.hidden = cart.size === 0;
            $('mobileCartCount').textContent = 'Keranjang · ' + Array.from(cart.values()).reduce((sum, item) => sum + item.qty, 0) + ' item';
            $('mobileCartTotal').textContent = fmt(due);
        }
    }

    function changeQuantity(id, delta) {
        const item = cart.get(id);
        if (!item) return;
        item.qty = Math.min(item.stock, item.qty + delta);
        if (item.qty <= 0) cart.delete(id);
        render();
    }

    productGrid?.addEventListener('click', event => {
        const button = event.target.closest('.pos-product:not(:disabled)');
        if (!button || !productGrid.contains(button)) return;
        const id = Number(button.dataset.id);
        const item = cart.get(id) || {
            id,
            name: button.dataset.name,
            price: Number(button.dataset.price),
            stock: Number(button.dataset.stock),
            qty: 0
        };
        if (item.qty < item.stock) item.qty++;
        cart.set(id, item);
        render();
    });
    $('productSearch').addEventListener('input', renderCatalog);
    $('categoryFilter').addEventListener('change', renderCatalog);
    $('productSearchForm').addEventListener('submit', event => {
        if (Array.isArray(catalogProducts)) {
            event.preventDefault();
            renderCatalog();
        }
    });

    $('clearCartButton').addEventListener('click', () => {
        if (!cart.size || !window.confirm('Kosongkan semua produk dari keranjang?')) return;
        cart.clear();
        render();
    });

    [discountEl, paidEl].forEach(input => input.addEventListener('input', render));
    $('paymentMethod').addEventListener('change', () => {
        if ($('paymentMethod').value !== 'Tunai') paidEl.value = totals().due;
        render();
    });

    $('quickCash').addEventListener('click', event => {
        const button = event.target.closest('button[data-value]');
        if (!button) return;
        paidEl.value = button.dataset.value === 'exact' ? totals().due : button.dataset.value;
        paidEl.focus();
        render();
    });

    document.addEventListener('keydown', event => {
        if (event.key === '/' && !['INPUT', 'TEXTAREA', 'SELECT'].includes(document.activeElement.tagName)) {
            event.preventDefault();
            $('productSearch').focus();
        }
        if (event.key === 'F2') {
            event.preventDefault();
            paidEl.focus();
        }
    });

    checkoutButton.addEventListener('click', async () => {
        const { discount, due } = totals();
        const received = Number(paidEl.value);
        if (!Number.isSafeInteger(received) || received < due) {
            $('posMessage').textContent = 'Uang diterima belum mencukupi total pembayaran.';
            paidEl.focus();
            return;
        }
        if (!cart.size) return;

        checkoutButton.disabled = true;
        let checkoutPayload = null;
        checkoutButton.innerHTML = '<span class="spinner-border spinner-border-sm me-2" aria-hidden="true"></span>Menyimpan transaksi...';
        $('posMessage').textContent = '';

        try {
            const response = await fetch('{{ route('sales.store') }}', {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/json',
                    'Accept': 'application/json',
                    'X-CSRF-TOKEN': '{{ csrf_token() }}'
                },
                body: JSON.stringify((() => {
                    const payload = {
                        customer_name: $('customerName').value,
                        customer_phone: $('customerPhone').value,
                        payment_method: $('paymentMethod').value,
                        paid_amount: received,
                        discount,
                        items: Array.from(cart.values()).map(item => ({
                            product_id: item.id,
                            quantity: item.qty
                        }))
                    };
                    payload.client_request_id = requestIdFor(payload);
                    checkoutPayload = payload;
                    return payload;
                })())
            });

            const payload = await response.json();
            if (!response.ok) {
                throw new Error(payload.message || Object.values(payload.errors || {}).flat().join(' ') || 'Transaksi gagal disimpan.');
            }

            const success = document.createElement('div');
            success.className = 'alert alert-success py-2 mb-2';
            success.textContent = 'Transaksi ' + payload.sale.invoice_number + ' berhasil disimpan.';
            const receipt = document.createElement('a');
            receipt.href = payload.sale.receipt_url;
            receipt.target = '_blank';
            receipt.rel = 'noopener';
            receipt.className = 'btn btn-sm btn-outline-primary';
            receipt.innerHTML = '<i class="bi bi-printer me-1"></i>Lihat / Cetak struk';
            $('posMessage').replaceChildren(success, receipt);

            cart.clear();
            clearPendingRequest();
            discountEl.value = 0;
            paidEl.value = '';
            $('customerName').value = '';
            $('customerPhone').value = '';
            $('paymentMethod').value = 'Tunai';
            render();
            closeMobileCart();
            refreshOfflineCatalog();
        } catch (error) {
            if (checkoutPayload && (!navigator.onLine || error instanceof TypeError)) {
                try {
                    await queueOfflineSale(checkoutPayload);
                    cart.clear();
                    clearPendingRequest();
                    discountEl.value = 0;
                    paidEl.value = '';
                    $('customerName').value = '';
                    $('customerPhone').value = '';
                    $('paymentMethod').value = 'Tunai';
                    render();
                    closeMobileCart();
                    $('posMessage').textContent = 'Transaksi disimpan sementara di perangkat dan menunggu koneksi untuk sinkronisasi.';
                    setOfflineStatus('Ada transaksi offline yang menunggu sinkronisasi. Transaksi belum masuk ke laporan sampai server mengonfirmasi.', 'warning');
                } catch (storageError) {
                    $('posMessage').textContent = 'Koneksi terputus dan penyimpanan offline gagal. Jangan tutup halaman; coba lagi setelah koneksi kembali.';
                }
            } else {
                $('posMessage').textContent = error.message;
            }
        } finally {
            checkoutButton.innerHTML = '<i class="bi bi-check2-circle me-1"></i>Simpan transaksi';
            checkoutButton.disabled = cart.size === 0;
        }
    });

    const cartPanel = document.querySelector('.pos-cart');
    const backdrop = $('mobileCartBackdrop');
    const closeMobileCart = () => {
        cartPanel?.classList.remove('mobile-open');
        backdrop.hidden = true;
        document.body.classList.remove('pos-cart-open');
    };
    $('mobileCartToggle')?.addEventListener('click', () => {
        cartPanel?.classList.add('mobile-open');
        backdrop.hidden = false;
        document.body.classList.add('pos-cart-open');
    });
    backdrop?.addEventListener('click', closeMobileCart);
    document.addEventListener('keydown', event => { if (event.key === 'Escape') closeMobileCart(); });

    restoreCart();
    render();
    refreshOfflineCatalog().then(syncPendingSales);
    window.addEventListener('online', () => {
        setOfflineStatus('Koneksi kembali. Menyinkronkan transaksi tertunda…', 'info');
        refreshOfflineCatalog().then(syncPendingSales);
    });
    window.addEventListener('offline', () => {
        setOfflineStatus('Mode offline aktif. Transaksi baru akan disimpan sementara di perangkat.', 'warning');
        refreshOfflineCatalog();
    });
    $('productSearch').focus();
})();
</script>
@endpush

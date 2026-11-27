<style>
    .pos-shell {
        --pos-green: #168f3f;
        --pos-green-dark: #117235;
        --pos-green-soft: #e8f6ec;
        --pos-line: #e6ece7;
        --pos-text: #16211a;
        --pos-muted: #7d8a81;
        --pos-bg: #f4f7f4;
        font-family: 'Segoe UI', system-ui, -apple-system, sans-serif;
        color: var(--pos-text);
        padding: 18px 6px 30px;
    }

    /* Top bar */
    .pos-topbar {
        display: flex;
        align-items: center;
        gap: 18px;
        margin-bottom: 18px;
    }
    .pos-search {
        flex: 1;
        display: flex;
        align-items: center;
        gap: 12px;
        background: #fff;
        border: 1px solid var(--pos-line);
        border-radius: 14px;
        padding: 0 16px;
        height: 50px;
        box-shadow: 0 4px 14px rgba(22, 33, 26, .04);
    }
    .pos-search i { color: var(--pos-muted); }
    .pos-search input {
        flex: 1;
        border: 0;
        outline: 0;
        background: transparent;
        font-size: 14px;
        color: var(--pos-text);
    }
    .pos-search input::placeholder { color: #a4b0a8; }
    .pos-search-clear {
        border: 0;
        background: transparent;
        color: var(--pos-muted);
        font-size: 14px;
        padding: 4px;
        cursor: pointer;
    }
    .pos-search-clear:hover { color: var(--pos-text); }

    .pos-user {
        display: flex;
        align-items: center;
        gap: 10px;
        background: #fff;
        border: 1px solid var(--pos-line);
        border-radius: 14px;
        padding: 7px 16px 7px 7px;
        height: 50px;
        box-shadow: 0 4px 14px rgba(22, 33, 26, .04);
        white-space: nowrap;
    }
    .pos-user-avatar {
        width: 36px;
        height: 36px;
        border-radius: 50%;
        background: var(--pos-green);
        color: #fff;
        font-weight: 700;
        font-size: 13px;
        display: inline-flex;
        align-items: center;
        justify-content: center;
    }
    .pos-user-meta { line-height: 1.15; }
    .pos-user-meta strong { display: block; font-size: 13px; }
    .pos-user-meta span { font-size: 11px; color: var(--pos-muted); }

    /* Layout */
    .pos-main {
        display: grid;
        grid-template-columns: minmax(0, 1fr) 360px;
        gap: 18px;
        align-items: start;
    }

    .pos-menu-panel {
        background: #fff;
        border: 1px solid var(--pos-line);
        border-radius: 20px;
        padding: 16px;
        box-shadow: 0 10px 30px rgba(22, 33, 26, .05);
    }

    /* Category chips */
    .pos-cats {
        display: flex;
        gap: 10px;
        overflow-x: auto;
        padding-bottom: 4px;
        scrollbar-width: thin;
    }
    .pos-cat {
        display: flex;
        align-items: center;
        gap: 10px;
        border: 1.5px solid transparent;
        background: transparent;
        border-radius: 14px;
        padding: 8px 14px 8px 8px;
        cursor: pointer;
        white-space: nowrap;
        transition: .15s;
    }
    .pos-cat:hover { background: #f5f8f5; }
    .pos-cat.active {
        border-color: var(--pos-green);
        background: #fff;
        box-shadow: 0 6px 16px rgba(22, 143, 63, .1);
    }
    .pos-cat-icon {
        width: 36px;
        height: 36px;
        border-radius: 11px;
        background: #f1f5f1;
        color: #6d7a70;
        display: inline-flex;
        align-items: center;
        justify-content: center;
        font-size: 14px;
    }
    .pos-cat.active .pos-cat-icon { background: var(--pos-green); color: #fff; }
    .pos-cat-text { display: flex; flex-direction: column; text-align: left; line-height: 1.2; }
    .pos-cat-text strong { font-size: 13px; font-weight: 600; }
    .pos-cat-text small { font-size: 11px; color: var(--pos-muted); }

    /* Product grid */
    .pos-grid {
        display: grid;
        grid-template-columns: repeat(auto-fill, minmax(168px, 1fr));
        gap: 14px;
        margin-top: 16px;
    }
    .pos-product {
        border: 1.5px solid #edf1ed;
        border-radius: 18px;
        padding: 12px;
        background: #fff;
        transition: .15s;
        display: flex;
        flex-direction: column;
    }
    .pos-product:hover { box-shadow: 0 10px 24px rgba(22, 33, 26, .08); transform: translateY(-1px); }
    .pos-product.selected {
        border-color: var(--pos-green);
        box-shadow: 0 0 0 3px rgba(22, 143, 63, .12);
    }
    .pos-product-media { position: relative; }
    .pos-product-media img,
    .pos-thumb-ph {
        width: 100%;
        height: 108px;
        border-radius: 13px;
        object-fit: cover;
        background: #f2f5f2;
        display: block;
    }
    .pos-thumb-ph {
        display: flex;
        align-items: center;
        justify-content: center;
        color: #b3bfb6;
        font-size: 26px;
    }
    .pos-stock-pill {
        position: absolute;
        top: 8px;
        left: 8px;
        background: rgba(255, 255, 255, .94);
        color: var(--pos-text);
        font-size: 10.5px;
        font-weight: 600;
        border-radius: 999px;
        padding: 3px 9px;
        box-shadow: 0 2px 6px rgba(22, 33, 26, .12);
    }
    .pos-product-name {
        margin-top: 10px;
        font-size: 13px;
        font-weight: 600;
        line-height: 1.3;
        overflow: hidden;
        text-overflow: ellipsis;
        display: -webkit-box;
        -webkit-line-clamp: 1;
        -webkit-box-orient: vertical;
    }
    .pos-product-meta {
        display: flex;
        align-items: center;
        justify-content: space-between;
        gap: 6px;
        margin-top: 6px;
    }
    .pos-price { font-size: 13.5px; font-weight: 700; color: var(--pos-green); }
    .pos-tag {
        display: inline-flex;
        align-items: center;
        gap: 5px;
        font-size: 10px;
        color: var(--pos-muted);
        border: 1px solid var(--pos-line);
        border-radius: 999px;
        padding: 2px 8px;
        max-width: 96px;
        overflow: hidden;
        white-space: nowrap;
        text-overflow: ellipsis;
    }
    .pos-tag .dot { width: 6px; height: 6px; border-radius: 50%; background: var(--pos-green); flex: 0 0 6px; }
    .pos-add {
        margin-top: 10px;
        width: 100%;
        border: 0;
        border-radius: 10px;
        background: var(--pos-green-soft);
        color: var(--pos-green-dark);
        font-size: 12.5px;
        font-weight: 600;
        padding: 8px 0;
        cursor: pointer;
        transition: .15s;
    }
    .pos-add:hover { background: #d8efe0; }
    .pos-add:disabled { opacity: .45; cursor: not-allowed; }
    .pos-stepper {
        margin-top: 10px;
        height: 34px;
        border-radius: 10px;
        background: var(--pos-green);
        color: #fff;
        display: flex;
        align-items: center;
        justify-content: space-between;
        overflow: hidden;
    }
    .pos-stepper button {
        border: 0;
        background: transparent;
        color: #fff;
        width: 34px;
        height: 34px;
        font-size: 14px;
        cursor: pointer;
    }
    .pos-stepper button:disabled { opacity: .4; cursor: not-allowed; }
    .pos-stepper span { font-size: 13px; font-weight: 700; }

    .pos-empty {
        grid-column: 1 / -1;
        text-align: center;
        padding: 40px 10px;
        color: var(--pos-muted);
        font-size: 13px;
    }
    .pos-empty i { display: block; font-size: 30px; opacity: .35; margin-bottom: 10px; }

    /* Order panel */
    .pos-order {
        background: #fff;
        border: 1px solid var(--pos-line);
        border-radius: 20px;
        box-shadow: 0 10px 30px rgba(22, 33, 26, .05);
        padding: 18px;
        position: sticky;
        top: 76px;
        height: calc(100vh - 225px);
        min-height: 480px;
        display: flex;
        flex-direction: column;
    }
    .pos-order-head {
        display: flex;
        align-items: center;
        justify-content: space-between;
        padding-bottom: 12px;
        border-bottom: 1px solid #eef2ee;
    }
    .pos-order-head h5 { margin: 0; font-size: 15px; font-weight: 700; }
    .pos-order-head .count {
        font-size: 11px;
        font-weight: 600;
        color: var(--pos-green-dark);
        background: var(--pos-green-soft);
        border-radius: 999px;
        padding: 4px 10px;
    }
    .pos-order-list {
        flex: 1;
        overflow-y: auto;
        padding: 4px 2px 4px 0;
        min-height: 90px;
    }
    .pos-order-empty {
        text-align: center;
        color: var(--pos-muted);
        font-size: 12.5px;
        padding: 34px 8px;
    }
    .pos-order-empty i { display: block; font-size: 26px; opacity: .35; margin-bottom: 8px; }
    .pos-order-item {
        display: grid;
        grid-template-columns: 44px minmax(0, 1fr);
        gap: 10px;
        padding: 11px 0;
        border-bottom: 1px dashed #eef2ee;
    }
    .pos-order-item:last-child { border-bottom: 0; }
    .pos-oi-thumb img,
    .pos-oi-thumb .pos-thumb-ph {
        width: 44px;
        height: 44px;
        border-radius: 10px;
        object-fit: cover;
    }
    .pos-oi-thumb .pos-thumb-ph { font-size: 16px; }
    .pos-oi-top, .pos-oi-bottom {
        display: flex;
        align-items: center;
        justify-content: space-between;
        gap: 8px;
    }
    .pos-oi-top strong {
        font-size: 12.5px;
        font-weight: 600;
        overflow: hidden;
        white-space: nowrap;
        text-overflow: ellipsis;
    }
    .pos-oi-top span { font-size: 12.5px; font-weight: 700; white-space: nowrap; }
    .pos-oi-bottom { margin-top: 6px; }
    .pos-oi-bottom small { font-size: 11px; color: var(--pos-muted); white-space: nowrap; }
    .pos-oi-actions { display: flex; align-items: center; gap: 4px; }
    .pos-oi-actions button {
        width: 22px;
        height: 22px;
        border-radius: 7px;
        border: 1px solid var(--pos-line);
        background: #fff;
        color: var(--pos-text);
        font-size: 10.5px;
        display: inline-flex;
        align-items: center;
        justify-content: center;
        cursor: pointer;
        padding: 0;
    }
    .pos-oi-actions button.del { border-color: transparent; color: #b6c0b8; }
    .pos-oi-actions button.del:hover { color: #d9534f; }
    .pos-oi-actions button:disabled { opacity: .4; cursor: not-allowed; }
    .pos-oi-actions span { min-width: 18px; text-align: center; font-size: 11.5px; font-weight: 700; }

    .pos-order-foot {
        border-top: 1px solid #eef2ee;
        padding-top: 14px;
        margin-top: 4px;
    }
    .pos-total-row {
        display: flex;
        align-items: baseline;
        justify-content: space-between;
    }
    .pos-total-row span { font-size: 12.5px; color: var(--pos-muted); }
    .pos-total-row strong { font-size: 21px; font-weight: 800; letter-spacing: -.4px; }
    .pos-pay-label {
        display: block;
        font-size: 12px;
        font-weight: 600;
        color: var(--pos-text);
        margin: 14px 0 6px;
    }
    .pos-pay-input {
        width: 100%;
        height: 44px;
        border: 1.5px solid #dfe7e1;
        border-radius: 12px;
        padding: 0 14px;
        font-size: 15px;
        font-weight: 600;
        color: var(--pos-text);
        outline: 0;
        transition: .15s;
    }
    .pos-pay-input:focus { border-color: var(--pos-green); box-shadow: 0 0 0 3px rgba(22, 143, 63, .12); }
    .pos-kembali-row {
        display: flex;
        align-items: baseline;
        justify-content: space-between;
        margin-top: 12px;
    }
    .pos-kembali-row span { font-size: 12.5px; color: var(--pos-muted); }
    .pos-kembali-row strong { font-size: 16px; font-weight: 700; color: var(--pos-green); }
    .pos-kembali-row strong.negatif { color: #d9534f; }
    .pos-pay-btn {
        width: 100%;
        height: 48px;
        margin-top: 14px;
        border: 0;
        border-radius: 14px;
        background: var(--pos-green);
        color: #fff;
        font-size: 14.5px;
        font-weight: 700;
        cursor: pointer;
        transition: .15s;
        box-shadow: 0 10px 20px rgba(22, 143, 63, .22);
    }
    .pos-pay-btn:hover { background: var(--pos-green-dark); }
    .pos-pay-btn:disabled { opacity: .45; cursor: not-allowed; box-shadow: none; }
    .pos-cancel-link {
        display: block;
        text-align: center;
        margin-top: 10px;
        font-size: 12px;
        color: var(--pos-muted);
    }
    .pos-cancel-link:hover { color: var(--pos-text); text-decoration: none; }

    /* Bottom strip */
    .pos-bottom {
        display: flex;
        flex-wrap: wrap;
        gap: 10px;
        margin-top: 18px;
    }
    .pos-chip {
        display: flex;
        align-items: center;
        gap: 10px;
        background: #fff;
        border: 1px solid var(--pos-line);
        border-radius: 999px;
        padding: 6px 16px 6px 6px;
        box-shadow: 0 4px 14px rgba(22, 33, 26, .04);
    }
    .pos-chip .avatar {
        width: 32px;
        height: 32px;
        border-radius: 50%;
        display: inline-flex;
        align-items: center;
        justify-content: center;
        font-size: 11.5px;
        font-weight: 700;
        background: #fff3d1;
        color: #8a6d1a;
    }
    .pos-chip .avatar.green { background: var(--pos-green-soft); color: var(--pos-green-dark); }
    .pos-chip .avatar.icon { border-radius: 10px; }
    .pos-chip-text { display: flex; flex-direction: column; line-height: 1.2; }
    .pos-chip-text strong { font-size: 12px; font-weight: 600; }
    .pos-chip-text small { font-size: 10.5px; color: var(--pos-muted); }

    @media (max-width: 991px) {
        .pos-main { grid-template-columns: 1fr; }
        .pos-order { position: static; height: auto; }
        .pos-order-list { max-height: 320px; }
    }
    @media (max-width: 575px) {
        .pos-topbar { flex-direction: column; align-items: stretch; gap: 10px; }
        .pos-user { height: auto; }
        .pos-grid { grid-template-columns: repeat(2, 1fr); }
    }
</style>

<div class="container-fluid">
    <div class="pos-shell">
        <!-- Top bar -->
        <div class="pos-topbar">
            <div class="pos-search">
                <i class="fas fa-search"></i>
                <input type="text" id="cariProduk" placeholder="Cari produk berdasarkan nama..." autocomplete="off">
                <button type="button" class="pos-search-clear" id="resetCari" title="Bersihkan"><i class="fas fa-times"></i></button>
            </div>
            <div class="pos-user">
                <span class="pos-user-avatar">{{ strtoupper(substr(auth()->user()->name, 0, 2)) }}</span>
                <div class="pos-user-meta">
                    <strong>{{ auth()->user()->name }}</strong>
                    <span>{{ auth()->user()->role === 'admin' ? 'Administrator' : 'Kasir' }}</span>
                </div>
            </div>
        </div>

        <div class="pos-main">
            <!-- Menu / products -->
            <div class="pos-menu-panel">
                <div class="pos-cats">
                    <button type="button" class="pos-cat active" data-kategori="all">
                        <span class="pos-cat-icon"><i class="fas fa-th-large"></i></span>
                        <span class="pos-cat-text"><strong>Semua</strong><small>{{ $produk->count() }} Produk</small></span>
                    </button>
                    @foreach ($kategori as $kat)
                    <button type="button" class="pos-cat" data-kategori="{{ $kat->id }}">
                        <span class="pos-cat-icon"><i class="fas fa-tag"></i></span>
                        <span class="pos-cat-text"><strong>{{ $kat->name }}</strong><small>{{ $produk->where('category_id', $kat->id)->count() }} Produk</small></span>
                    </button>
                    @endforeach
                </div>

                <div class="pos-grid" id="daftarProduk"></div>
            </div>

            <!-- Order panel -->
            <aside class="pos-order">
                <div class="pos-order-head">
                    <h5>Pesanan</h5>
                    <span class="count" id="orderCount">0 item</span>
                </div>

                <div class="pos-order-list" id="orderList"></div>

                <div class="pos-order-foot">
                    <div class="pos-total-row">
                        <span>Total Transaksi</span>
                        <strong id="totalTransaksi">Rp 0</strong>
                    </div>

                    <form action="/admin/transaksi" method="POST" id="formCheckout">
                        {{ csrf_field() }}
                        <input type="hidden" name="kode_transaksi" value="TRX-{{ now()->format('YmdHis') }}">
                        <input type="hidden" name="tanggal" value="{{ now()->format('Y-m-d') }}">
                        <div id="itemsPayload"></div>

                        <label class="pos-pay-label" for="inputBayar">Pembayaran Tunai</label>
                        <input type="number" id="inputBayar" name="bayar" class="pos-pay-input" min="0" placeholder="0" inputmode="numeric" autocomplete="off">

                        <div class="pos-kembali-row">
                            <span>Kembalian</span>
                            <strong id="kembalian">Rp 0</strong>
                        </div>

                        <button type="submit" class="pos-pay-btn" id="btnCheckout" disabled>
                            <i class="fas fa-check mr-2"></i>Bayar &amp; Cetak Struk
                        </button>
                        <a href="/admin/transaksi" class="pos-cancel-link">Batal</a>
                    </form>
                </div>
            </aside>
        </div>

        <!-- Bottom strip -->
        <div class="pos-bottom">
            <div class="pos-chip">
                <span class="avatar">{{ strtoupper(substr(auth()->user()->name, 0, 1)) }}</span>
                <div class="pos-chip-text">
                    <strong>{{ auth()->user()->name }}</strong>
                    <small>{{ auth()->user()->role === 'admin' ? 'Administrator' : 'Kasir' }}</small>
                </div>
            </div>
            <div class="pos-chip">
                <span class="avatar green icon"><i class="far fa-calendar-alt"></i></span>
                <div class="pos-chip-text">
                    <strong>{{ now()->format('d M Y') }}</strong>
                    <small>Tanggal</small>
                </div>
            </div>
            <div class="pos-chip">
                <span class="avatar green icon"><i class="fas fa-box"></i></span>
                <div class="pos-chip-text">
                    <strong>{{ $produk->count() }} produk</strong>
                    <small>Produk tersedia</small>
                </div>
            </div>
            <div class="pos-chip">
                <span class="avatar green icon"><i class="fas fa-shopping-basket"></i></span>
                <div class="pos-chip-text">
                    <strong id="stripItemCount">0 item</strong>
                    <small>Di pesanan</small>
                </div>
            </div>
        </div>
    </div>
</div>

<script>
    const PRODUCTS = @json($produk);
    const cart = [];
    let activeKategori = 'all';

    const cariInput = document.getElementById('cariProduk');
    const daftarProduk = document.getElementById('daftarProduk');
    const orderList = document.getElementById('orderList');
    const orderCount = document.getElementById('orderCount');
    const stripItemCount = document.getElementById('stripItemCount');
    const totalEl = document.getElementById('totalTransaksi');
    const inputBayar = document.getElementById('inputBayar');
    const kembaliEl = document.getElementById('kembalian');
    const btnCheckout = document.getElementById('btnCheckout');
    const itemsPayload = document.getElementById('itemsPayload');
    const formCheckout = document.getElementById('formCheckout');

    function esc(value) {
        return String(value).replace(/[&<>"']/g, ch => ({ '&': '&amp;', '<': '&lt;', '>': '&gt;', '"': '&quot;', "'": '&#39;' }[ch]));
    }

    function formatRp(angka) {
        return 'Rp ' + Number(angka).toLocaleString('id-ID');
    }

    function findProduct(id) {
        return PRODUCTS.find(p => String(p.id) === String(id));
    }

    function findCartItem(id) {
        return cart.find(c => String(c.id) === String(id));
    }

    function totalCart() {
        return cart.reduce((sum, item) => sum + item.price * item.qty, 0);
    }

    function thumbHtml(p) {
        return p.image
            ? `<img src="${esc(p.image)}" alt="${esc(p.name)}">`
            : '<div class="pos-thumb-ph"><i class="fas fa-box"></i></div>';
    }

    function cardHtml(p) {
        const inCart = findCartItem(p.id);
        const tag = p.category ? `<span class="pos-tag"><span class="dot"></span>${esc(p.category)}</span>` : '';
        const action = inCart
            ? `<div class="pos-stepper">
                    <button type="button" data-dec="${p.id}"><i class="fas fa-minus"></i></button>
                    <span>${inCart.qty}</span>
                    <button type="button" data-inc="${p.id}" ${inCart.qty >= p.stock ? 'disabled' : ''}><i class="fas fa-plus"></i></button>
               </div>`
            : `<button type="button" class="pos-add" data-add="${p.id}" ${p.stock < 1 ? 'disabled' : ''}>Tambah</button>`;

        return `
            <div class="pos-product ${inCart ? 'selected' : ''}" data-id="${p.id}">
                <div class="pos-product-media">
                    ${thumbHtml(p)}
                    <span class="pos-stock-pill">Stok ${p.stock}</span>
                </div>
                <div class="pos-product-name">${esc(p.name)}</div>
                <div class="pos-product-meta">
                    <span class="pos-price">${formatRp(p.price)}</span>
                    ${tag}
                </div>
                ${action}
            </div>`;
    }

    function renderGrid() {
        const q = cariInput.value.trim().toLowerCase();
        const list = PRODUCTS.filter(p =>
            (activeKategori === 'all' || String(p.category_id) === String(activeKategori)) &&
            (q === '' || p.name.toLowerCase().includes(q))
        );

        if (list.length === 0) {
            daftarProduk.innerHTML = `
                <div class="pos-empty">
                    <i class="fas fa-box-open"></i>
                    ${q !== '' ? 'Produk tidak ditemukan.' : 'Tidak ada produk pada kategori ini.'}
                </div>`;
            return;
        }

        daftarProduk.innerHTML = list.map(cardHtml).join('');
    }

    function orderItemHtml(item) {
        return `
            <div class="pos-order-item">
                <div class="pos-oi-thumb">${thumbHtml(item)}</div>
                <div class="pos-oi-main">
                    <div class="pos-oi-top">
                        <strong>${esc(item.name)}</strong>
                        <span>${formatRp(item.price * item.qty)}</span>
                    </div>
                    <div class="pos-oi-bottom">
                        <small>${formatRp(item.price)} × ${item.qty}</small>
                        <div class="pos-oi-actions">
                            <button type="button" data-dec="${item.id}"><i class="fas fa-minus"></i></button>
                            <span>${item.qty}</span>
                            <button type="button" data-inc="${item.id}" ${item.qty >= item.stock ? 'disabled' : ''}><i class="fas fa-plus"></i></button>
                            <button type="button" class="del" data-del="${item.id}" title="Hapus"><i class="fas fa-trash"></i></button>
                        </div>
                    </div>
                </div>
            </div>`;
    }

    function renderOrder() {
        if (cart.length === 0) {
            orderList.innerHTML = `
                <div class="pos-order-empty">
                    <i class="fas fa-shopping-basket"></i>
                    Belum ada pesanan.<br>Pilih produk untuk memulai.
                </div>`;
        } else {
            orderList.innerHTML = cart.map(orderItemHtml).join('');
        }

        itemsPayload.innerHTML = cart.map((item, index) => `
            <input type="hidden" name="items[${index}][produk_id]" value="${item.id}">
            <input type="hidden" name="items[${index}][qty]" value="${item.qty}">
        `).join('');

        const qtyTotal = cart.reduce((sum, item) => sum + item.qty, 0);
        orderCount.textContent = qtyTotal + ' item';
        stripItemCount.textContent = qtyTotal + ' item';
    }

    function refreshTotals() {
        const total = totalCart();
        totalEl.textContent = formatRp(total);

        const bayar = parseInt(inputBayar.value, 10) || 0;
        const kembali = bayar - total;
        kembaliEl.textContent = formatRp(Math.max(kembali, 0));
        kembaliEl.classList.toggle('negatif', kembali < 0);

        btnCheckout.disabled = cart.length === 0 || bayar < total || total <= 0;
    }

    function render() {
        renderGrid();
        renderOrder();
        refreshTotals();
    }

    function addToCart(id) {
        const produk = findProduct(id);
        if (!produk) return;

        const existing = findCartItem(id);
        if (existing) {
            if (existing.qty >= produk.stock) {
                alert('Stok produk "' + produk.name + '" sudah mencapai batas maksimal (' + produk.stock + ')');
                return;
            }
            existing.qty += 1;
        } else {
            cart.push({ id: produk.id, name: produk.name, price: produk.price, stock: produk.stock, image: produk.image, qty: 1 });
        }
        render();
    }

    function changeQty(id, delta) {
        const item = findCartItem(id);
        if (!item) return;
        item.qty += delta;
        if (item.qty > item.stock) item.qty = item.stock;
        if (item.qty < 1) item.qty = 1;
        render();
    }

    function removeItem(id) {
        const index = cart.findIndex(c => String(c.id) === String(id));
        if (index > -1) cart.splice(index, 1);
        render();
    }

    daftarProduk.addEventListener('click', (e) => {
        const add = e.target.closest('[data-add]');
        if (add) { addToCart(add.dataset.add); return; }
        const inc = e.target.closest('[data-inc]');
        if (inc) { changeQty(inc.dataset.inc, 1); return; }
        const dec = e.target.closest('[data-dec]');
        if (dec) { changeQty(dec.dataset.dec, -1); }
    });

    orderList.addEventListener('click', (e) => {
        const inc = e.target.closest('[data-inc]');
        if (inc) { changeQty(inc.dataset.inc, 1); return; }
        const dec = e.target.closest('[data-dec]');
        if (dec) { changeQty(dec.dataset.dec, -1); return; }
        const del = e.target.closest('[data-del]');
        if (del) { removeItem(del.dataset.del); }
    });

    document.querySelectorAll('.pos-cat').forEach(btn => {
        btn.addEventListener('click', () => {
            document.querySelectorAll('.pos-cat').forEach(b => b.classList.remove('active'));
            btn.classList.add('active');
            activeKategori = btn.dataset.kategori;
            renderGrid();
        });
    });

    cariInput.addEventListener('input', renderGrid);

    document.getElementById('resetCari').addEventListener('click', () => {
        cariInput.value = '';
        renderGrid();
        cariInput.focus();
    });

    inputBayar.addEventListener('input', refreshTotals);

    formCheckout.addEventListener('submit', (e) => {
        if (cart.length === 0) {
            e.preventDefault();
            alert('Keranjang tidak boleh kosong!');
            return;
        }
        const bayar = parseInt(inputBayar.value, 10) || 0;
        if (bayar < totalCart()) {
            e.preventDefault();
            alert('Pembayaran belum mencukupi!');
        }
    });

    render();
</script>

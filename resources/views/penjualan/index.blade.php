@extends('layouts.app')

@section('title', 'Penjualan / Kasir')
@section('breadcrumb', 'Penjualan / Kasir')

@section('content')
<div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-3 mb-6">
    <div>
        <h1 class="text-[26px] font-semibold text-[#1F2937]">Penjualan / Kasir</h1>
        <p class="text-sm text-gray-500 mt-0.5">Transaksi baru · <span class="font-semibold text-[#123B3A]">{{ $nextTrx }}</span> · Pengurangan batch otomatis berdasarkan FEFO</p>
    </div>
    <div class="flex items-center gap-2">
        <a href="{{ route('resep.index') }}" class="sp-btn-secondary">Cek harga resep</a>
        <a href="{{ route('penjualan.riwayat') }}" class="sp-btn-secondary">Riwayat penjualan</a>
    </div>
</div>

<form id="kasirForm" method="POST" action="{{ route('penjualan.store') }}">
    @csrf
    <input type="hidden" name="id_resep" id="id_resep" value="{{ $preloadResep['id_resep'] ?? '' }}">
    <div id="hiddenCartInputs"></div>

    <div class="grid grid-cols-1 lg:grid-cols-12 gap-5">
        {{-- Left: Pilih Obat & Resep --}}
        <div class="lg:col-span-7 space-y-5">
            <div class="sp-card p-5">
                <h2 class="text-[17px] font-semibold text-[#1F2937]">Pilih obat</h2>
                <p class="text-xs text-gray-500 mt-0.5 mb-3">Cari berdasarkan nama atau kode obat. Batch kedaluwarsa otomatis diblokir.</p>

                <div class="flex flex-col sm:flex-row gap-2.5 mb-3">
                    <input id="searchObat" type="text" placeholder="Cari nama atau kode obat..." class="sp-input flex-1">
                    <div class="flex gap-1.5 text-xs">
                        <button type="button" onclick="setFilter('semua')" data-f="semua" class="filter-btn px-3 py-2 rounded-lg font-semibold bg-[#E6F7F5] text-[#0D9488]">Semua</button>
                        <button type="button" onclick="setFilter('bebas')" data-f="bebas" class="filter-btn px-3 py-2 rounded-lg font-medium bg-gray-100 text-gray-600">Bebas</button>
                        <button type="button" onclick="setFilter('resep')" data-f="resep" class="filter-btn px-3 py-2 rounded-lg font-medium bg-gray-100 text-gray-600">Wajib resep</button>
                    </div>
                </div>

                <div class="overflow-x-auto max-h-[380px] overflow-y-auto border border-[#E5E7EB] rounded-xl">
                    <table class="w-full text-xs">
                        <thead class="sticky top-0 bg-[#F9FAFB] text-left text-gray-500 border-b border-[#E5E7EB]">
                            <tr>
                                <th class="px-3.5 py-2.5">Nama obat / stok</th>
                                <th class="px-3.5 py-2.5 text-right">Harga</th>
                                <th class="px-3.5 py-2.5 text-right">Aksi</th>
                            </tr>
                        </thead>
                        <tbody id="obatCatalogBody" class="divide-y divide-gray-100"></tbody>
                    </table>
                </div>
                <p class="text-[11px] text-gray-400 mt-2.5">Batch dipilih otomatis berdasarkan FEFO (kedaluwarsa terdekat lebih dulu).</p>
            </div>

            {{-- Resep & Otorisasi Apoteker --}}
            <div id="resepCard" class="sp-card p-5">
                <div class="flex items-center justify-between mb-3">
                    <div>
                        <h2 class="text-[17px] font-semibold text-[#1F2937]">Resep &amp; otorisasi Apoteker</h2>
                        <p class="text-xs text-gray-500">Wajib diisi apabila keranjang memuat obat golongan Keras, Psikotropika, atau Narkotika.</p>
                    </div>
                    <span id="resepBadge" class="px-2.5 py-0.5 rounded-md text-xs font-semibold bg-gray-100 text-gray-600">Opsional (Umum)</span>
                </div>

                <div id="resepWarningBanner" class="hidden mb-3 px-3.5 py-2.5 rounded-lg bg-amber-50 border border-amber-200 text-amber-900 text-xs">
                    <strong>Resep wajib diverifikasi!</strong> Keranjang berisi obat Keras / Psikotropika / Narkotika. Lengkapi nomor resep, pasien, dokter, dan Apoteker pemeriksa.
                </div>

                <div class="grid grid-cols-1 sm:grid-cols-2 gap-3.5">
                    <div>
                        <label class="sp-label" for="no_resep">Nomor resep</label>
                        <input id="no_resep" name="no_resep" type="text" value="{{ old('no_resep', $preloadResep['no_resep'] ?? '') }}" placeholder="RSP-281026-018" class="sp-input">
                    </div>
                    <div>
                        <label class="sp-label" for="nama_pasien">Nama pasien</label>
                        <input id="nama_pasien" name="nama_pasien" type="text" value="{{ old('nama_pasien', $preloadResep['nama_pasien'] ?? '') }}" placeholder="Nur Aisyah" class="sp-input">
                    </div>
                    <div>
                        <label class="sp-label" for="nama_dokter">Dokter</label>
                        <input id="nama_dokter" name="nama_dokter" type="text" value="{{ old('nama_dokter', $preloadResep['nama_dokter'] ?? '') }}" placeholder="dr. Fadli Rahman" class="sp-input">
                    </div>
                    <div>
                        <label class="sp-label" for="apoteker_pemeriksa">Apoteker pemeriksa</label>
                        <select id="apoteker_pemeriksa" name="apoteker_pemeriksa" class="sp-input">
                            <option value="">-- Pilih Apoteker pemeriksa --</option>
                            @foreach($apotekers as $apt)
                                <option value="{{ $apt->nama }}" @selected(old('apoteker_pemeriksa', $preloadResep['apoteker_pemeriksa'] ?? '') === $apt->nama)>{{ $apt->nama }}</option>
                            @endforeach
                        </select>
                    </div>
                </div>
            </div>
        </div>

        {{-- Right: Keranjang & Pembayaran --}}
        <div class="lg:col-span-5 space-y-5">
            <div class="sp-card p-5">
                <div class="flex items-center justify-between mb-3">
                    <div>
                        <h2 class="text-[17px] font-semibold text-[#1F2937]">Keranjang penjualan</h2>
                        <p id="cartMeta" class="text-xs text-gray-500">0 jenis obat</p>
                    </div>
                    <button type="button" onclick="clearCart()" class="text-xs font-semibold text-red-600 hover:underline">Kosongkan</button>
                </div>

                <div id="cartItems" class="divide-y divide-gray-100 min-h-[120px]"></div>

                <div class="mt-3 pt-3 border-t border-gray-100 flex items-center justify-between text-xs text-gray-500">
                    <span id="cartUnitSummary">0 item · Harga sudah termasuk PPN</span>
                    <span class="text-emerald-600 font-semibold">FEFO Aktif</span>
                </div>
            </div>

            <div class="sp-card p-5 space-y-4">
                <h2 class="text-[17px] font-semibold text-[#1F2937]">Pembayaran</h2>

                <div class="space-y-2.5 text-sm">
                    <div class="flex justify-between text-gray-600">
                        <span>Subtotal</span>
                        <span id="txtSubtotal" class="font-semibold text-[#1F2937]">Rp0</span>
                    </div>
                    <div class="flex items-center justify-between gap-3">
                        <label class="text-gray-600" for="diskon">Diskon transaksi (Rp)</label>
                        <input id="diskon" name="diskon" type="number" min="0" step="100" value="{{ old('diskon', $preloadResep['diskon'] ?? 0) }}" oninput="renderTotals()" class="sp-input w-36 text-right h-9">
                    </div>
                    <div class="pt-2 border-t border-gray-200 flex items-center justify-between">
                        <span class="font-semibold text-[#1F2937]">Total bayar</span>
                        <span id="txtTotal" class="text-2xl font-bold text-[#123B3A]">Rp0</span>
                    </div>
                </div>

                {{-- Metode Bayar --}}
                <div>
                    <label class="sp-label">Metode pembayaran</label>
                    <input type="hidden" name="metode_bayar" id="metode_bayar" value="Tunai">
                    <div class="grid grid-cols-3 gap-2">
                        <button type="button" onclick="setMetode('Tunai')" data-m="Tunai" class="metode-btn h-10 rounded-lg text-xs font-semibold bg-[#0D9488] text-white">Tunai</button>
                        <button type="button" onclick="setMetode('QRIS')" data-m="QRIS" class="metode-btn h-10 rounded-lg text-xs font-medium bg-white border border-[#E5E7EB] text-gray-700">QRIS</button>
                        <button type="button" onclick="setMetode('Debit')" data-m="Debit" class="metode-btn h-10 rounded-lg text-xs font-medium bg-white border border-[#E5E7EB] text-gray-700">Debit</button>
                    </div>
                </div>

                <div class="grid grid-cols-2 gap-3">
                    <div>
                        <label class="sp-label" for="jumlah_bayar">Uang diterima (Rp) *</label>
                        <input id="jumlah_bayar" name="jumlah_bayar" type="number" min="0" step="100" value="0" oninput="renderTotals()" class="sp-input font-semibold">
                    </div>
                    <div>
                        <label class="sp-label">Kembalian</label>
                        <input id="kembalianDisplay" type="text" readonly value="Rp0" class="sp-input bg-gray-50 font-semibold text-emerald-700">
                    </div>
                </div>

                {{-- Quick Cash Nominal Pills --}}
                <div class="flex flex-wrap gap-1.5">
                    <button type="button" onclick="quickPay('pas')" class="px-2.5 py-1 rounded-md text-[11px] font-semibold bg-[#E6F7F5] text-[#0D9488] hover:bg-teal-100 active:scale-95 transition cursor-pointer">Uang Pas</button>
                    <button type="button" onclick="quickPay(20000)" class="px-2.5 py-1 rounded-md text-[11px] font-medium bg-gray-100 text-gray-700 hover:bg-gray-200 active:scale-95 transition cursor-pointer">Rp20.000</button>
                    <button type="button" onclick="quickPay(50000)" class="px-2.5 py-1 rounded-md text-[11px] font-medium bg-gray-100 text-gray-700 hover:bg-gray-200 active:scale-95 transition cursor-pointer">Rp50.000</button>
                    <button type="button" onclick="quickPay(100000)" class="px-2.5 py-1 rounded-md text-[11px] font-medium bg-gray-100 text-gray-700 hover:bg-gray-200 active:scale-95 transition cursor-pointer">Rp100.000</button>
                </div>

                <button type="submit" id="btnSubmitKasir" class="sp-btn-primary w-full h-11 text-sm">
                    ✓ Selesaikan pembayaran · <span id="btnTotalLabel">Rp0</span>
                </button>
            </div>
        </div>
    </div>
</form>

@push('scripts')
<script>
const CATALOG = @json($obats->values());
const PRELOAD = @json($preloadResep);
let activeFilter = 'semua';
let cart = [];

function rp(n) {
    return 'Rp' + Math.round(n || 0).toLocaleString('id-ID');
}

function setFilter(f) {
    activeFilter = f;
    document.querySelectorAll('.filter-btn').forEach(btn => {
        if (btn.dataset.f === f) {
            btn.className = 'filter-btn px-3 py-2 rounded-lg font-semibold bg-[#E6F7F5] text-[#0D9488]';
        } else {
            btn.className = 'filter-btn px-3 py-2 rounded-lg font-medium bg-gray-100 text-gray-600';
        }
    });
    renderCatalog();
}

function renderCatalog() {
    const q = (document.getElementById('searchObat').value || '').toLowerCase();
    const body = document.getElementById('obatCatalogBody');
    const filtered = CATALOG.filter(o => {
        const matchQ = !q || o.nama_obat.toLowerCase().includes(q) || o.id_obat.toLowerCase().includes(q);
        const matchF = activeFilter === 'semua' || (activeFilter === 'bebas' && !o.wajib_resep) || (activeFilter === 'resep' && o.wajib_resep);
        return matchQ && matchF;
    });

    if (!filtered.length) {
        body.innerHTML = '<tr><td colspan="3" class="px-4 py-8 text-center text-gray-500">Obat tidak ditemukan.</td></tr>';
        return;
    }

    body.innerHTML = filtered.map(o => {
        let meta = `${o.id_obat} · ${o.stok} ${o.satuan_kecil} tersedia`;
        if (o.wajib_resep) meta += ` · <span class="text-red-600 font-semibold">${o.golongan} (Resep wajib)</span>`;
        if (o.stok > 0 && o.stok <= o.minimum_stok) meta += ` · <span class="text-amber-600 font-semibold">Stok menipis</span>`;
        if (o.nearest_ed) meta += ` · ED ${o.nearest_ed}`;

        let actionHtml = `<button type="button" onclick="addToCart('${o.id_obat}')" class="text-[#0D9488] font-semibold hover:underline">+ Pilih</button>`;
        if (o.only_expired) {
            meta = `${o.id_obat} · <span class="text-red-600 font-semibold">Kedaluwarsa ${o.expired_ed || ''}</span>`;
            actionHtml = `<span class="px-2 py-0.5 rounded bg-red-100 text-red-700 font-semibold">Diblokir</span>`;
        } else if (o.stok <= 0) {
            actionHtml = `<span class="px-2 py-0.5 rounded bg-gray-100 text-gray-500 font-medium">Habis</span>`;
        }

        return `<tr class="hover:bg-gray-50">
            <td class="px-3.5 py-2.5">
                <div class="font-semibold text-[#1F2937]">${o.nama_obat}</div>
                <div class="text-[11px] text-gray-500">${meta}</div>
            </td>
            <td class="px-3.5 py-2.5 text-right font-semibold">${rp(o.harga_jual)}</td>
            <td class="px-3.5 py-2.5 text-right">${actionHtml}</td>
        </tr>`;
    }).join('');
}

function addToCart(id, qty = 1) {
    const obat = CATALOG.find(o => o.id_obat === id);
    if (!obat || obat.stok <= 0) return;
    const existing = cart.find(c => c.id_obat === id);
    if (existing) {
        if (existing.jumlah + qty <= obat.stok) existing.jumlah += qty;
    } else {
        cart.push({ id_obat: id, jumlah: Math.min(qty, obat.stok) });
    }
    renderCart();
}

function changeQty(id, delta) {
    const idx = cart.findIndex(c => c.id_obat === id);
    if (idx === -1) return;
    const obat = CATALOG.find(o => o.id_obat === id);
    const next = cart[idx].jumlah + delta;
    if (next <= 0) {
        cart.splice(idx, 1);
    } else if (obat && next <= obat.stok) {
        cart[idx].jumlah = next;
    }
    renderCart();
}

function clearCart() {
    cart = [];
    renderCart();
}

function renderCart() {
    const wrap = document.getElementById('cartItems');
    const hidden = document.getElementById('hiddenCartInputs');
    let needResep = false;
    let totalQty = 0;

    if (!cart.length) {
        wrap.innerHTML = '<div class="py-10 text-center text-xs text-gray-400">Keranjang masih kosong. Klik "+ Pilih" pada daftar obat di sebelah kiri.</div>';
        hidden.innerHTML = '';
    } else {
        wrap.innerHTML = cart.map((item, i) => {
            const o = CATALOG.find(x => x.id_obat === item.id_obat);
            if (!o) return '';
            if (o.wajib_resep) needResep = true;
            totalQty += item.jumlah;
            const sub = item.jumlah * o.harga_jual;
            return `<div class="sp-cart-item-enter py-3 flex items-center justify-between gap-2 text-xs">
                <div class="min-w-0">
                    <div class="font-semibold text-[#1F2937] truncate">${o.nama_obat}</div>
                    <div class="text-[11px] text-gray-500">${rp(o.harga_jual)} / ${o.satuan_kecil} ${o.wajib_resep ? '· <span class="text-red-600 font-semibold">Resep wajib</span>' : ''}</div>
                </div>
                <div class="flex items-center gap-2 shrink-0">
                    <button type="button" onclick="changeQty('${o.id_obat}', -1)" class="w-6 h-6 rounded border border-gray-200 hover:bg-gray-100 active:scale-90 transition font-bold cursor-pointer">−</button>
                    <span class="w-6 text-center font-semibold sp-pop">${item.jumlah}</span>
                    <button type="button" onclick="changeQty('${o.id_obat}', 1)" class="w-6 h-6 rounded border border-gray-200 hover:bg-gray-100 active:scale-90 transition font-bold cursor-pointer">+</button>
                </div>
                <div class="text-right font-semibold w-24 shrink-0">${rp(sub)}</div>
            </div>`;
        }).join('');

        hidden.innerHTML = cart.map((item, i) => `
            <input type="hidden" name="items[${i}][id_obat]" value="${item.id_obat}">
            <input type="hidden" name="items[${i}][jumlah]" value="${item.jumlah}">
        `).join('');
    }

    document.getElementById('cartMeta').textContent = `${cart.length} jenis obat`;
    document.getElementById('cartUnitSummary').textContent = `${totalQty} item · Harga sudah termasuk PPN`;

    const badge = document.getElementById('resepBadge');
    const warn = document.getElementById('resepWarningBanner');
    if (needResep) {
        badge.className = 'px-2.5 py-0.5 rounded-md text-xs font-semibold bg-amber-100 text-amber-800';
        badge.textContent = 'Wajib verifikasi resep';
        warn.classList.remove('hidden');
    } else {
        badge.className = 'px-2.5 py-0.5 rounded-md text-xs font-semibold bg-gray-100 text-gray-600';
        badge.textContent = 'Opsional (Umum)';
        warn.classList.add('hidden');
    }

    renderTotals(true);
}

function setMetode(m) {
    document.getElementById('metode_bayar').value = m;
    document.querySelectorAll('.metode-btn').forEach(btn => {
        if (btn.dataset.m === m) {
            btn.className = 'metode-btn h-10 rounded-lg text-xs font-semibold bg-[#0D9488] text-white';
        } else {
            btn.className = 'metode-btn h-10 rounded-lg text-xs font-medium bg-white border border-[#E5E7EB] text-gray-700';
        }
    });
    renderTotals(true);
}

function renderTotals(syncBayar = false) {
    let sub = 0;
    cart.forEach(item => {
        const o = CATALOG.find(x => x.id_obat === item.id_obat);
        if (o) sub += item.jumlah * o.harga_jual;
    });
    const diskon = Math.min(parseFloat(document.getElementById('diskon').value) || 0, sub);
    const total = Math.max(0, Math.round(sub - diskon));
    const metode = document.getElementById('metode_bayar').value;
    const bayarInput = document.getElementById('jumlah_bayar');

    if (metode !== 'Tunai' || (syncBayar && (parseFloat(bayarInput.value) || 0) < total)) {
        bayarInput.value = total;
    }

    const bayar = parseFloat(bayarInput.value) || 0;
    const kembali = Math.max(0, Math.round(bayar - total));

    document.getElementById('txtSubtotal').textContent = rp(sub);
    document.getElementById('txtTotal').textContent = rp(total);
    document.getElementById('btnTotalLabel').textContent = rp(total);
    document.getElementById('kembalianDisplay').value = rp(kembali);
}

function quickPay(val) {
    let sub = 0;
    cart.forEach(item => {
        const o = CATALOG.find(x => x.id_obat === item.id_obat);
        if (o) sub += item.jumlah * o.harga_jual;
    });
    const diskon = Math.min(parseFloat(document.getElementById('diskon').value) || 0, sub);
    const total = Math.max(0, Math.round(sub - diskon));
    const input = document.getElementById('jumlah_bayar');
    input.value = val === 'pas' ? total : val;
    input.classList.remove('sp-pop');
    void input.offsetWidth;
    input.classList.add('sp-pop');
    renderTotals(false);
}

document.getElementById('searchObat').addEventListener('input', renderCatalog);

if (PRELOAD && PRELOAD.items) {
    PRELOAD.items.forEach(it => addToCart(it.id_obat, it.jumlah));
} else {
    renderCart();
}
renderCatalog();
</script>
@endpush
@endsection

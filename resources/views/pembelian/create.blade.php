@extends('layouts.app')

@section('title', 'Pembelian Baru & Penerimaan Obat')
@section('breadcrumb', 'Pembelian / Penerimaan Obat')

@section('content')
<div class="flex items-center justify-between gap-3 mb-6">
    <div>
        <h1 class="text-[26px] font-semibold text-[#1F2937]">Penerimaan obat dari faktur distributor</h1>
        <p class="text-sm text-gray-500 mt-0.5">Jumlah dalam satuan Box otomatis dikonversi menjadi satuan terkecil sesuai isi per box &amp; dicek terhadap batas stok maksimal.</p>
    </div>
    <a href="{{ route('pembelian.index') }}" class="sp-btn-secondary">← Kembali</a>
</div>

<form id="formPembelian" method="POST" action="{{ route('pembelian.store') }}" class="space-y-5">
    @csrf

    {{-- Informasi Faktur --}}
    <div class="sp-card p-5 space-y-4">
        <h2 class="text-[17px] font-semibold text-[#1F2937]">Informasi faktur distributor</h2>
        <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-4">
            <div>
                <label class="sp-label" for="id_distributor">Distributor *</label>
                <select id="id_distributor" name="id_distributor" required class="sp-input">
                    <option value="">-- Pilih distributor --</option>
                    @foreach($distributors as $d)
                        <option value="{{ $d->id_distributor }}" data-termin="{{ $d->termin_hari }}" @selected(old('id_distributor') === $d->id_distributor)>{{ $d->nama_distributor }}</option>
                    @endforeach
                </select>
            </div>
            <div>
                <label class="sp-label" for="no_faktur">Nomor faktur distributor *</label>
                <input id="no_faktur" name="no_faktur" type="text" required value="{{ old('no_faktur') }}" placeholder="Contoh: FK-KFT-2026-140" class="sp-input">
            </div>
            <div>
                <label class="sp-label" for="tanggal_faktur">Tanggal faktur *</label>
                <input id="tanggal_faktur" name="tanggal_faktur" type="date" required value="{{ old('tanggal_faktur', now()->format('Y-m-d')) }}" class="sp-input">
            </div>
            <div>
                <label class="sp-label" for="no_po">Nomor PO (opsional)</label>
                <input id="no_po" name="no_po" type="text" value="{{ old('no_po') }}" placeholder="PO-2026-020" class="sp-input">
            </div>
        </div>

        <div class="grid grid-cols-1 sm:grid-cols-3 gap-4">
            <div>
                <label class="sp-label" for="status_bayar">Status pembayaran faktur *</label>
                <select id="status_bayar" name="status_bayar" required class="sp-input">
                    <option value="Hutang" @selected(old('status_bayar', 'Hutang') === 'Hutang')>Hutang (Kredit Distributor)</option>
                    <option value="Lunas" @selected(old('status_bayar') === 'Lunas')>Lunas (Tunai / Transfer Langsung)</option>
                </select>
            </div>
            <div id="jatuhTempoWrap">
                <label class="sp-label" for="tanggal_jatuh_tempo">Tanggal jatuh tempo *</label>
                <input id="tanggal_jatuh_tempo" name="tanggal_jatuh_tempo" type="date" value="{{ old('tanggal_jatuh_tempo', now()->addDays(30)->format('Y-m-d')) }}" class="sp-input">
            </div>
            <div>
                <label class="sp-label">Petugas penerima</label>
                <input type="text" value="{{ auth()->user()->nama }}" disabled class="sp-input bg-gray-50 text-gray-600">
            </div>
        </div>
    </div>

    {{-- Live Alert Stok Maksimal --}}
    <div id="maxStockAlert" class="hidden px-4 py-3.5 rounded-xl bg-amber-50 border border-amber-300 text-amber-900 text-xs space-y-1">
        <div class="font-bold">⚠ Peringatan Stok Maksimal (DFD 5.4)</div>
        <ul id="maxStockList" class="list-disc pl-5 space-y-0.5"></ul>
    </div>

    {{-- Item Penerimaan --}}
    <div class="sp-card p-5">
        <div class="flex items-center justify-between mb-4">
            <div>
                <h2 class="text-[17px] font-semibold text-[#1F2937]">Item penerimaan obat</h2>
                <p class="text-xs text-gray-500">Masukkan jumlah dalam <strong>Box</strong>; sistem otomatis mengonversi ke satuan terkecil dan menghitung harga beli per satuan.</p>
            </div>
            <button type="button" onclick="addRow()" class="sp-btn-secondary h-9 text-xs">+ Tambah item</button>
        </div>

        <div class="overflow-x-auto">
            <table class="w-full text-xs">
                <thead>
                    <tr class="bg-[#F9FAFB] text-left text-gray-500 border-b border-[#E5E7EB]">
                        <th class="px-3 py-2.5 min-w-[210px]">Obat *</th>
                        <th class="px-2 py-2.5 w-20">Jml Box *</th>
                        <th class="px-2 py-2.5 w-32">Konversi Satuan</th>
                        <th class="px-2 py-2.5 w-32">Harga / Box (Rp) *</th>
                        <th class="px-2 py-2.5 w-28">Harga / Satuan</th>
                        <th class="px-2 py-2.5 w-28">No. Batch *</th>
                        <th class="px-2 py-2.5 w-36">Kedaluwarsa *</th>
                        <th class="px-2 py-2.5 text-right w-28">Subtotal</th>
                        <th class="px-2 py-2.5 w-10"></th>
                    </tr>
                </thead>
                <tbody id="itemsBody" class="divide-y divide-gray-100"></tbody>
            </table>
        </div>
    </div>

    {{-- Catatan & Ringkasan --}}
    <div class="grid grid-cols-1 lg:grid-cols-12 gap-5">
        <div class="lg:col-span-7 space-y-4">
            <div class="p-4 rounded-xl bg-[#ECFDF5] border border-teal-200 text-xs text-[#123B3A]">
                <div class="font-semibold">Konversi Box, Batch Baru &amp; Pembaruan Harga Jual</div>
                <p class="text-gray-600 mt-1">Konfirmasi <strong>Terima &amp; perbarui stok</strong> akan membuat batch baru terpisah, memperbarui stok obat sesuai hasil konversi satuan terkecil, memperbarui harga beli &amp; harga jual (PPN {{ (float) $pengaturan->ppn_persen }}% + margin obat), serta otomatis mencatat Hutang jika status pembayaran adalah Hutang.</p>
            </div>
            <div class="sp-card p-5">
                <label class="sp-label" for="catatan">Catatan pemeriksaan fisik</label>
                <textarea id="catatan" name="catatan" rows="2" placeholder="Kemasan utuh, jumlah box dan nomor batch sesuai faktur distributor." class="w-full p-3 rounded-lg border border-[#E5E7EB] text-sm outline-none focus:border-[#0D9488]">{{ old('catatan') }}</textarea>
            </div>
        </div>

        <div class="lg:col-span-5 sp-card p-5 flex flex-col justify-between">
            <div>
                <h2 class="text-[17px] font-semibold text-[#1F2937] mb-3">Ringkasan faktur</h2>
                <div class="space-y-2 text-sm">
                    <div class="flex justify-between text-gray-600">
                        <span>Subtotal</span>
                        <span id="sumSubtotal" class="font-medium text-[#1F2937]">Rp0</span>
                    </div>
                    <div class="flex justify-between text-gray-600">
                        <span>PPN {{ (float) $pengaturan->ppn_persen }}% sesuai pengaturan</span>
                        <span id="sumPpn" class="font-medium text-[#1F2937]">Rp0</span>
                    </div>
                    <div class="pt-2 border-t border-gray-200 flex justify-between text-base font-bold text-[#123B3A]">
                        <span>Total tagihan faktur</span>
                        <span id="sumTotal">Rp0</span>
                    </div>
                </div>
            </div>

            <div class="mt-5 pt-4 border-t border-gray-100 flex flex-wrap justify-end gap-2.5">
                <button type="submit" name="aksi" value="draf" class="sp-btn-secondary">Simpan draf</button>
                <button type="submit" name="aksi" value="terima" class="sp-btn-primary">✓ Terima &amp; perbarui stok</button>
            </div>
        </div>
    </div>
</form>

@push('scripts')
<script>
const OBAT_DATA = @json($obats->keyBy('id_obat'));
const PPN_PERSEN = {{ (float) $pengaturan->ppn_persen }};
const MIN_EXP = '{{ now()->addDay()->format("Y-m-d") }}';
const DEFAULT_EXP = '{{ now()->addMonths(18)->format("Y-m-d") }}';
let rowIndex = 0;

function rp(n) {
    return 'Rp' + Math.round(n || 0).toLocaleString('id-ID');
}

function buildOptions() {
    let html = '<option value="">-- Pilih obat --</option>';
    Object.values(OBAT_DATA).forEach(o => {
        html += `<option value="${o.id_obat}">${o.nama_obat} (Isi ${o.isi_per_box} ${o.satuan_kecil}/${o.satuan_besar})</option>`;
    });
    return html;
}

function addRow() {
    const idx = rowIndex++;
    const tr = document.createElement('tr');
    tr.dataset.row = idx;
    tr.innerHTML = `
        <td class="px-3 py-2.5">
            <select name="items[${idx}][id_obat]" required onchange="onObatChange(${idx})" class="sp-input h-9 text-xs row-obat">
                ${buildOptions()}
            </select>
            <div class="text-[11px] text-gray-400 mt-0.5 row-stok-info"></div>
        </td>
        <td class="px-2 py-2.5">
            <input type="number" min="1" value="1" required name="items[${idx}][jumlah_box]" oninput="recalc()" class="sp-input h-9 text-xs row-box">
        </td>
        <td class="px-2 py-2.5">
            <div class="font-semibold text-[#0D9488] row-konversi">—</div>
        </td>
        <td class="px-2 py-2.5">
            <input type="number" min="1" step="1" value="0" required name="items[${idx}][harga_beli_box]" oninput="recalc()" class="sp-input h-9 text-xs row-harga-box">
        </td>
        <td class="px-2 py-2.5 text-gray-700 font-medium row-harga-satuan">Rp0</td>
        <td class="px-2 py-2.5">
            <input type="text" required name="items[${idx}][batch]" placeholder="BCH-001" class="sp-input h-9 text-xs">
        </td>
        <td class="px-2 py-2.5">
            <input type="date" required min="${MIN_EXP}" value="${DEFAULT_EXP}" name="items[${idx}][tanggal_kedaluwarsa]" class="sp-input h-9 text-xs">
        </td>
        <td class="px-2 py-2.5 text-right font-semibold text-[#1F2937] row-sub">Rp0</td>
        <td class="px-2 py-2.5 text-center">
            <button type="button" onclick="this.closest('tr').remove(); recalc();" class="text-red-500 hover:text-red-700 font-bold text-base">&times;</button>
        </td>
    `;
    document.getElementById('itemsBody').appendChild(tr);
    recalc();
}

function onObatChange(idx) {
    const tr = document.querySelector(`tr[data-row="${idx}"]`);
    const id = tr.querySelector('.row-obat').value;
    const obat = OBAT_DATA[id];
    if (obat) {
        const estBoxPrice = Math.round(parseFloat(obat.harga_beli) * parseInt(obat.isi_per_box));
        tr.querySelector('.row-harga-box').value = estBoxPrice;
    }
    recalc();
}

function recalc() {
    let subtotal = 0;
    const warnings = [];
    document.querySelectorAll('#itemsBody tr').forEach(tr => {
        const id = tr.querySelector('.row-obat').value;
        const obat = OBAT_DATA[id];
        const jmlBox = parseInt(tr.querySelector('.row-box').value) || 0;
        const hargaBox = parseFloat(tr.querySelector('.row-harga-box').value) || 0;
        const lineSub = jmlBox * hargaBox;
        subtotal += lineSub;

        if (obat) {
            const isi = parseInt(obat.isi_per_box) || 1;
            const totalSatuan = jmlBox * isi;
            const hargaSatuan = hargaBox / isi;
            const proyeksi = parseInt(obat.stok) + totalSatuan;
            tr.querySelector('.row-konversi').textContent = `${totalSatuan} ${obat.satuan_kecil}`;
            tr.querySelector('.row-harga-satuan').textContent = rp(hargaSatuan);
            tr.querySelector('.row-stok-info').textContent = `Stok: ${obat.stok} · Maks: ${obat.maksimum_stok}`;
            if (obat.maksimum_stok > 0 && proyeksi > obat.maksimum_stok) {
                warnings.push(`${obat.nama_obat}: stok saat ini ${obat.stok} + masuk ${totalSatuan} = ${proyeksi} ${obat.satuan_kecil} (melebihi batas maksimal ${obat.maksimum_stok}).`);
            }
        } else {
            tr.querySelector('.row-konversi').textContent = '—';
            tr.querySelector('.row-harga-satuan').textContent = 'Rp0';
            tr.querySelector('.row-stok-info').textContent = '';
        }
        tr.querySelector('.row-sub').textContent = rp(lineSub);
    });

    const ppn = Math.round(subtotal * (PPN_PERSEN / 100));
    document.getElementById('sumSubtotal').textContent = rp(subtotal);
    document.getElementById('sumPpn').textContent = rp(ppn);
    document.getElementById('sumTotal').textContent = rp(subtotal + ppn);

    const alertBox = document.getElementById('maxStockAlert');
    const list = document.getElementById('maxStockList');
    if (warnings.length > 0) {
        list.innerHTML = warnings.map(w => `<li>${w}</li>`).join('');
        alertBox.classList.remove('hidden');
    } else {
        alertBox.classList.add('hidden');
    }
}

document.getElementById('status_bayar').addEventListener('change', function () {
    document.getElementById('jatuhTempoWrap').style.opacity = this.value === 'Hutang' ? '1' : '0.4';
});

addRow();
</script>
@endpush
@endsection

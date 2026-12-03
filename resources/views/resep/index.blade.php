@extends('layouts.app')

@section('title', 'Cek Harga Resep')
@section('breadcrumb', 'Cek harga resep')

@section('content')
@php use App\Support\Format; @endphp

<div class="mb-6">
    <h1 class="text-[26px] font-semibold text-[#1F2937]">Cek harga resep</h1>
    <p class="text-sm text-gray-500 mt-0.5">Hitung estimasi harga obat dalam sebuah resep sebelum transaksi. Pengecekan harga <strong>tidak mengurangi stok</strong>.</p>
</div>

<form method="POST" action="{{ route('resep.store') }}" class="space-y-5 mb-8">
    @csrf
    {{-- Header Resep --}}
    <div class="sp-card p-5">
        <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-4">
            <div>
                <label class="sp-label" for="no_resep">Nomor resep</label>
                <input id="no_resep" name="no_resep" type="text" value="{{ old('no_resep', 'RSP-'.now()->format('dmy').'-'.rand(10,99)) }}" class="sp-input">
            </div>
            <div>
                <label class="sp-label" for="nama_pasien">Pasien</label>
                <input id="nama_pasien" name="nama_pasien" type="text" value="{{ old('nama_pasien') }}" placeholder="Nur Aisyah" class="sp-input">
            </div>
            <div>
                <label class="sp-label" for="nama_dokter">Dokter</label>
                <input id="nama_dokter" name="nama_dokter" type="text" value="{{ old('nama_dokter') }}" placeholder="dr. Fadli Rahman" class="sp-input">
            </div>
            <div>
                <label class="sp-label" for="apoteker_pemeriksa">Apoteker pemeriksa</label>
                <select id="apoteker_pemeriksa" name="apoteker_pemeriksa" class="sp-input">
                    <option value="">-- Pilih Apoteker --</option>
                    @foreach($apotekers as $apt)
                        <option value="{{ $apt->nama }}">{{ $apt->nama }}</option>
                    @endforeach
                </select>
            </div>
        </div>
    </div>

    {{-- Rincian Obat & Ringkasan --}}
    <div class="grid grid-cols-1 lg:grid-cols-12 gap-5">
        <div class="lg:col-span-8 sp-card p-5">
            <div class="flex items-center justify-between mb-4">
                <div>
                    <h2 class="text-[17px] font-semibold text-[#1F2937]">Rincian obat resep</h2>
                    <p class="text-xs text-gray-500">Harga satuan sudah mencakup PPN dan persentase keuntungan aktif.</p>
                </div>
                <button type="button" onclick="addResepRow()" class="sp-btn-secondary h-9 text-xs">+ Tambah obat</button>
            </div>

            <div class="overflow-x-auto">
                <table class="w-full text-xs">
                    <thead>
                        <tr class="bg-[#F9FAFB] text-left text-gray-500 border-b border-[#E5E7EB]">
                            <th class="px-3 py-2.5">Obat / Golongan</th>
                            <th class="px-3 py-2.5 w-24">Jumlah *</th>
                            <th class="px-3 py-2.5 text-right w-28">Harga satuan</th>
                            <th class="px-3 py-2.5 text-right w-32">Subtotal</th>
                            <th class="px-2 py-2.5 w-8"></th>
                        </tr>
                    </thead>
                    <tbody id="resepBody" class="divide-y divide-gray-100"></tbody>
                </table>
            </div>

            <div id="resepStokStatus" class="mt-3 text-xs font-semibold text-[#0D9488]"></div>
        </div>

        <div class="lg:col-span-4 sp-card p-5 flex flex-col justify-between">
            <div class="space-y-3">
                <h2 class="text-[17px] font-semibold text-[#1F2937]">Ringkasan harga</h2>
                <div class="flex justify-between text-sm text-gray-600">
                    <span>Subtotal obat</span>
                    <span id="rSubtotal" class="font-semibold text-[#1F2937]">Rp0</span>
                </div>
                <div class="flex items-center justify-between text-sm text-gray-600 gap-2">
                    <label for="rDiskon">Diskon (Rp)</label>
                    <input id="rDiskon" name="diskon" type="number" min="0" step="100" value="0" oninput="recalcResep()" class="sp-input w-32 h-9 text-right">
                </div>
                <div class="pt-3 border-t border-gray-200">
                    <div class="text-xs text-gray-500">Estimasi total resep</div>
                    <div id="rTotal" class="text-3xl font-bold text-[#123B3A] mt-1">Rp0</div>
                    <p class="text-[11px] text-gray-400 mt-1">Estimasi mengikuti harga aktif. Tidak ada reservasi stok hingga pembayaran selesai di kasir.</p>
                </div>
            </div>

            <div class="mt-5 pt-4 border-t border-gray-100 space-y-2">
                <button type="submit" name="aksi" value="kasir" class="sp-btn-primary w-full">Lanjut ke kasir →</button>
                <button type="submit" name="aksi" value="simpan" class="sp-btn-secondary w-full">Simpan estimasi saja</button>
            </div>
        </div>
    </div>
</form>

{{-- Riwayat Cek Harga Resep --}}
<div class="sp-card overflow-hidden">
    <div class="px-5 py-4 border-b border-[#E5E7EB]">
        <h2 class="text-[17px] font-semibold text-[#1F2937]">Riwayat cek harga resep terbaru</h2>
    </div>
    <div class="overflow-x-auto">
        <table class="w-full text-sm">
            <thead>
                <tr class="bg-[#F9FAFB] text-left text-xs font-semibold text-gray-500 border-b border-[#E5E7EB]">
                    <th class="px-5 py-3">No. resep / ID</th>
                    <th class="px-5 py-3">Tanggal</th>
                    <th class="px-5 py-3">Pasien &amp; Dokter</th>
                    <th class="px-5 py-3 text-right">Estimasi Total</th>
                    <th class="px-5 py-3">Status</th>
                    <th class="px-5 py-3 text-right">Aksi</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-gray-100">
                @forelse($riwayatResep as $r)
                <tr class="hover:bg-gray-50/70">
                    <td class="px-5 py-3 font-semibold text-[#123B3A]">{{ $r->no_resep ?: $r->id_resep }}</td>
                    <td class="px-5 py-3 text-xs text-gray-600">{{ Format::tanggalWaktu($r->tanggal) }}</td>
                    <td class="px-5 py-3 text-xs">{{ $r->nama_pasien ?: '—' }} <span class="text-gray-400">· {{ $r->nama_dokter ?: '—' }}</span></td>
                    <td class="px-5 py-3 text-right font-semibold">{{ Format::rupiah($r->total_harga) }}</td>
                    <td class="px-5 py-3">
                        <span class="px-2 py-0.5 rounded text-xs font-semibold {{ $r->status === 'Diproses' ? 'bg-emerald-50 text-emerald-700' : 'bg-amber-50 text-amber-800' }}">{{ $r->status }}</span>
                    </td>
                    <td class="px-5 py-3 text-right space-x-2 whitespace-nowrap">
                        <a href="{{ route('resep.show', $r->id_resep) }}" class="text-xs font-semibold text-gray-600 hover:underline">Detail</a>
                        <a href="{{ route('penjualan.index', ['resep' => $r->id_resep]) }}" class="text-xs font-semibold text-[#0D9488] hover:underline">Lanjut ke kasir →</a>
                    </td>
                </tr>
                @empty
                <tr><td colspan="6" class="px-5 py-6 text-center text-gray-500 text-xs">Belum ada riwayat cek harga resep.</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>

@push('scripts')
<script>
const OBAT_RESEP = @json($obats->keyBy('id_obat'));
let rIdx = 0;

function rp(n) { return 'Rp' + Math.round(n || 0).toLocaleString('id-ID'); }

function obatOptions() {
    let h = '<option value="">-- Pilih obat --</option>';
    Object.values(OBAT_RESEP).forEach(o => {
        h += `<option value="${o.id_obat}">${o.nama_obat} · ${o.golongan} (Stok: ${o.stok} ${o.satuan_kecil})</option>`;
    });
    return h;
}

function addResepRow() {
    const idx = rIdx++;
    const tr = document.createElement('tr');
    tr.innerHTML = `
        <td class="px-3 py-2.5">
            <select name="items[${idx}][id_obat]" required onchange="recalcResep()" class="sp-input h-9 text-xs r-obat">${obatOptions()}</select>
        </td>
        <td class="px-3 py-2.5">
            <input type="number" min="1" value="1" required name="items[${idx}][jumlah]" oninput="recalcResep()" class="sp-input h-9 text-xs r-qty">
        </td>
        <td class="px-3 py-2.5 text-right text-gray-700 r-harga">Rp0</td>
        <td class="px-3 py-2.5 text-right font-semibold text-[#1F2937] r-sub">Rp0</td>
        <td class="px-2 py-2.5 text-center">
            <button type="button" onclick="this.closest('tr').remove(); recalcResep();" class="text-red-500 font-bold text-base">&times;</button>
        </td>
    `;
    document.getElementById('resepBody').appendChild(tr);
    recalcResep();
}

function recalcResep() {
    let sub = 0;
    let totalUnit = 0;
    let kurang = [];
    document.querySelectorAll('#resepBody tr').forEach(tr => {
        const id = tr.querySelector('.r-obat').value;
        const qty = parseInt(tr.querySelector('.r-qty').value) || 0;
        const o = OBAT_RESEP[id];
        if (o) {
            const h = parseFloat(o.harga_jual);
            const s = h * qty;
            sub += s;
            totalUnit += qty;
            tr.querySelector('.r-harga').textContent = rp(h);
            tr.querySelector('.r-sub').textContent = rp(s);
            if (qty > o.stok) kurang.push(`${o.nama_obat} (stok ${o.stok})`);
        } else {
            tr.querySelector('.r-harga').textContent = 'Rp0';
            tr.querySelector('.r-sub').textContent = 'Rp0';
        }
    });

    const diskon = Math.min(parseFloat(document.getElementById('rDiskon').value) || 0, sub);
    const total = Math.max(0, Math.round(sub - diskon));
    document.getElementById('rSubtotal').textContent = rp(sub);
    document.getElementById('rTotal').textContent = rp(total);

    const status = document.getElementById('resepStokStatus');
    if (kurang.length > 0) {
        status.className = 'mt-3 text-xs font-semibold text-amber-700';
        status.textContent = '⚠ Stok tidak mencukupi untuk: ' + kurang.join(', ');
    } else if (totalUnit > 0) {
        status.className = 'mt-3 text-xs font-semibold text-[#0D9488]';
        status.textContent = `Semua obat tersedia · ${totalUnit} satuan · Harga sudah termasuk PPN`;
    } else {
        status.textContent = '';
    }
}

addResepRow();
</script>
@endpush
@endsection

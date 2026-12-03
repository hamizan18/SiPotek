@extends('layouts.app')

@section('title', $obat ? 'Edit Obat' : 'Tambah Obat')
@section('breadcrumb', 'Data Obat / '.($obat ? $obat->nama_obat : 'Tambah Obat'))

@section('content')
@php use App\Support\Format; @endphp

<div class="flex items-center justify-between gap-3 mb-6">
    <div>
        <h1 class="text-[26px] font-semibold text-[#1F2937]">{{ $obat ? 'Edit obat' : 'Tambah obat baru' }}</h1>
        <p class="text-sm text-gray-500 mt-0.5">Data Obat / {{ $obat ? $obat->nama_obat.' / Edit' : 'Registrasi obat baru' }}</p>
    </div>
    <a href="{{ route('obat.index') }}" class="sp-btn-secondary">← Kembali ke data obat</a>
</div>

<form method="POST" action="{{ $obat ? route('obat.update', $obat->id_obat) : route('obat.store') }}">
    @csrf
    @if($obat)
        @method('PUT')
    @endif

    <div class="grid grid-cols-1 lg:grid-cols-12 gap-5">
        {{-- Left Column --}}
        <div class="lg:col-span-8 space-y-5">
            {{-- Identitas Obat --}}
            <div class="sp-card p-5 space-y-4">
                <div>
                    <h2 class="text-[17px] font-semibold text-[#1F2937]">Identitas obat</h2>
                    <p class="text-xs text-gray-500">Informasi utama yang digunakan pada kasir, resep, dan penerimaan faktur.</p>
                </div>

                <div class="grid grid-cols-1 sm:grid-cols-3 gap-4">
                    <div>
                        <label class="sp-label">Kode obat *</label>
                        <input type="text" value="{{ $kodeBaru }}" disabled class="sp-input bg-gray-50 text-gray-500">
                    </div>
                    <div class="sm:col-span-2">
                        <label class="sp-label" for="nama_obat">Nama obat *</label>
                        <input id="nama_obat" name="nama_obat" type="text" required value="{{ old('nama_obat', $obat?->nama_obat) }}" placeholder="Contoh: Paracetamol 500 mg" class="sp-input">
                    </div>
                </div>

                <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                    <div>
                        <label class="sp-label" for="id_kategori">Kategori *</label>
                        <select id="id_kategori" name="id_kategori" required class="sp-input">
                            <option value="">-- Pilih kategori --</option>
                            @foreach($kategoris as $k)
                                <option value="{{ $k->id_kategori }}" @selected(old('id_kategori', $obat?->id_kategori) === $k->id_kategori)>{{ $k->nama_kategori }}</option>
                            @endforeach
                        </select>
                    </div>
                    <div>
                        <label class="sp-label" for="golongan">Golongan obat *</label>
                        <select id="golongan" name="golongan" required class="sp-input">
                            @foreach($golonganList as $g)
                                <option value="{{ $g }}" @selected(old('golongan', $obat?->golongan ?? 'Bebas') === $g)>{{ $g }}</option>
                            @endforeach
                        </select>
                    </div>
                </div>

                <div class="grid grid-cols-1 sm:grid-cols-4 gap-4">
                    <div>
                        <label class="sp-label" for="merek">Merek / produsen</label>
                        <input id="merek" name="merek" type="text" value="{{ old('merek', $obat?->merek) }}" placeholder="Kimia Farma" class="sp-input">
                    </div>
                    <div>
                        <label class="sp-label" for="satuan_kecil">Satuan terkecil *</label>
                        <input id="satuan_kecil" name="satuan_kecil" type="text" required value="{{ old('satuan_kecil', $obat?->satuan_kecil ?? 'Tablet') }}" placeholder="Tablet / Strip / Botol" class="sp-input">
                    </div>
                    <div>
                        <label class="sp-label" for="satuan_besar">Satuan besar *</label>
                        <input id="satuan_besar" name="satuan_besar" type="text" required value="{{ old('satuan_besar', $obat?->satuan_besar ?? 'Box') }}" placeholder="Box" class="sp-input">
                    </div>
                    <div>
                        <label class="sp-label" for="isi_per_box">Isi per box *</label>
                        <input id="isi_per_box" name="isi_per_box" type="number" min="1" required value="{{ old('isi_per_box', $obat?->isi_per_box ?? 100) }}" class="sp-input">
                    </div>
                </div>

                <div>
                    <label class="sp-label" for="keterangan">Keterangan</label>
                    <input id="keterangan" name="keterangan" type="text" value="{{ old('keterangan', $obat?->keterangan) }}" placeholder="Catatan penyimpanan atau komposisi kemasan" class="sp-input">
                </div>
            </div>

            {{-- Harga & Pengendalian Stok --}}
            <div class="sp-card p-5 space-y-4">
                <div>
                    <h2 class="text-[17px] font-semibold text-[#1F2937]">Harga &amp; pengendalian stok</h2>
                    <p class="text-xs text-gray-500">Rumus otomatis: Harga Beli per Satuan × (1 + PPN {{ (float) $pengaturan->ppn_persen }}%) × (1 + Persen Keuntungan).</p>
                </div>

                <div class="grid grid-cols-1 sm:grid-cols-3 gap-4">
                    <div>
                        <label class="sp-label" for="harga_beli">Harga beli per satuan (Rp) *</label>
                        <input id="harga_beli" name="harga_beli" type="number" step="0.01" min="0" required value="{{ old('harga_beli', $obat ? (float) $obat->harga_beli : 1000) }}" class="sp-input">
                    </div>
                    <div>
                        <label class="sp-label" for="persen_untung">Persentase keuntungan (%) *</label>
                        <input id="persen_untung" name="persen_untung" type="number" step="0.01" min="0" required value="{{ old('persen_untung', $obat ? (float) $obat->persen_untung : (float) $pengaturan->persen_untung_default) }}" class="sp-input">
                    </div>
                    <div>
                        <label class="sp-label" for="harga_jual">Harga jual per satuan (Rp)</label>
                        <input id="harga_jual" name="harga_jual" type="number" step="0.01" min="0" value="{{ old('harga_jual', $obat ? (float) $obat->harga_jual : '') }}" class="sp-input">
                    </div>
                </div>

                <div class="p-3.5 rounded-xl bg-[#F5F7FA] border border-[#E5E7EB] flex flex-col sm:flex-row sm:items-center justify-between gap-2 text-xs">
                    <label class="inline-flex items-center gap-2 font-medium text-[#123B3A] cursor-pointer">
                        <input id="auto_harga" type="checkbox" name="auto_harga" value="1" checked class="rounded border-gray-300 text-[#0D9488] focus:ring-[#0D9488]">
                        <span>Hitung harga jual otomatis saat disimpan</span>
                    </label>
                    <div id="previewHarga" class="font-semibold text-[#0D9488]">—</div>
                </div>

                <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                    <div>
                        <label class="sp-label" for="minimum_stok">Stok minimum (satuan terkecil) *</label>
                        <input id="minimum_stok" name="minimum_stok" type="number" min="0" required value="{{ old('minimum_stok', $obat?->minimum_stok ?? 20) }}" class="sp-input">
                    </div>
                    <div>
                        <label class="sp-label" for="maksimum_stok">Stok maksimal (satuan terkecil) *</label>
                        <input id="maksimum_stok" name="maksimum_stok" type="number" min="0" required value="{{ old('maksimum_stok', $obat?->maksimum_stok ?? 500) }}" class="sp-input">
                    </div>
                </div>

                @if($obat)
                    <div class="text-xs text-gray-500">Stok layak jual saat ini: <strong>{{ $obat->stok }} {{ strtolower($obat->satuan_kecil) }}</strong> · Perubahan stok hanya dilakukan melalui faktur barang masuk, transaksi penjualan, atau stok opname.</div>
                @endif
            </div>

            {{-- Daftar Batch jika Edit --}}
            @if($obat)
            <div class="sp-card p-5">
                <div class="flex items-center justify-between mb-3">
                    <h2 class="text-[17px] font-semibold text-[#1F2937]">Batch &amp; kedaluwarsa</h2>
                    <span class="px-2.5 py-0.5 rounded-md bg-emerald-50 text-emerald-700 text-xs font-semibold">Pelacakan FEFO aktif</span>
                </div>
                <div class="overflow-x-auto">
                    <table class="w-full text-xs">
                        <thead>
                            <tr class="bg-[#F9FAFB] text-left text-gray-500 border-b border-gray-200">
                                <th class="px-3 py-2.5">No. batch</th>
                                <th class="px-3 py-2.5">Kedaluwarsa</th>
                                <th class="px-3 py-2.5 text-right">Harga Beli/Satuan</th>
                                <th class="px-3 py-2.5 text-right">Stok</th>
                                <th class="px-3 py-2.5">Status</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-gray-100">
                            @forelse($obat->batches as $b)
                            <tr>
                                <td class="px-3 py-2.5 font-semibold">{{ $b->nomor_batch }}</td>
                                <td class="px-3 py-2.5">{{ Format::tanggal($b->tanggal_kedaluwarsa) }}</td>
                                <td class="px-3 py-2.5 text-right">{{ Format::rupiah($b->harga_beli_satuan) }}</td>
                                <td class="px-3 py-2.5 text-right font-semibold">{{ $b->stok_batch }} {{ strtolower($obat->satuan_kecil) }}</td>
                                <td class="px-3 py-2.5">
                                    @if($b->isExpired())
                                        <span class="px-2 py-0.5 rounded bg-red-100 text-red-700 font-semibold">Kedaluwarsa · Diblokir</span>
                                    @elseif($b->isNearExpiry())
                                        <span class="px-2 py-0.5 rounded bg-amber-100 text-amber-800 font-semibold">{{ $b->sisa_hari }} hari lagi</span>
                                    @else
                                        <span class="px-2 py-0.5 rounded bg-emerald-50 text-emerald-700 font-semibold">Layak jual</span>
                                    @endif
                                </td>
                            </tr>
                            @empty
                            <tr>
                                <td colspan="5" class="px-3 py-6 text-center text-gray-500">Belum ada batch masuk. Tambahkan melalui Pembelian → Penerimaan obat.</td>
                            </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>
            @endif
        </div>

        {{-- Right Column --}}
        <div class="lg:col-span-4 space-y-5">
            <div class="sp-card p-5 space-y-3">
                <h2 class="text-[17px] font-semibold text-[#1F2937]">Status obat</h2>
                <div>
                    <label class="sp-label" for="status">Ketersediaan di kasir</label>
                    <select id="status" name="status" class="sp-input">
                        <option value="Aktif" @selected(old('status', $obat?->status ?? 'Aktif') === 'Aktif')>Aktif</option>
                        <option value="Nonaktif" @selected(old('status', $obat?->status) === 'Nonaktif')>Nonaktif</option>
                    </select>
                </div>
                <p class="text-xs text-gray-500">Obat nonaktif tetap tersimpan pada riwayat transaksi, tetapi tidak dapat dipilih di kasir.</p>
            </div>

            <div class="p-4 rounded-xl bg-[#ECFDF5] border border-teal-200 text-xs text-[#123B3A]">
                <div class="font-semibold mb-1">Pengelolaan batch &amp; konversi box otomatis</div>
                <p class="text-gray-600 leading-relaxed">Saat barang masuk dientri berdasarkan faktur distributor dalam satuan Box, sistem otomatis mengalikan dengan <strong>Isi per Box</strong> dan mencatat batch + tanggal kedaluwarsa untuk FEFO.</p>
            </div>

            <div class="sp-card p-5 text-xs space-y-2">
                <div class="font-semibold text-sm text-[#1F2937]">Sebelum menyimpan</div>
                <div class="text-gray-600">✓ Nama obat, satuan terkecil, &amp; isi per box sudah benar</div>
                <div class="text-gray-600">✓ Persentase keuntungan &amp; harga jual sesuai kebijakan</div>
                <div class="text-gray-600">✓ Batas stok minimum &amp; maksimal ditetapkan</div>
            </div>

            <div class="flex items-center justify-end gap-2.5">
                <a href="{{ route('obat.index') }}" class="sp-btn-secondary">Batal</a>
                <button type="submit" class="sp-btn-primary">✓ {{ $obat ? 'Simpan perubahan' : 'Simpan obat' }}</button>
            </div>
        </div>
    </div>
</form>

@if($obat)
<div class="mt-6 pt-5 border-t border-gray-200 flex justify-end">
    <form method="POST" action="{{ route('obat.destroy', $obat->id_obat) }}" onsubmit="return confirm('Hapus data obat ini?');">
        @csrf
        @method('DELETE')
        <button type="submit" class="sp-btn-danger text-xs h-9">Hapus obat</button>
    </form>
</div>
@endif

@push('scripts')
<script>
(function () {
    const ppn = {{ (float) $pengaturan->ppn_persen }};
    const hb = document.getElementById('harga_beli');
    const pu = document.getElementById('persen_untung');
    const hj = document.getElementById('harga_jual');
    const auto = document.getElementById('auto_harga');
    const preview = document.getElementById('previewHarga');

    function calc() {
        const beli = parseFloat(hb.value) || 0;
        const margin = parseFloat(pu.value) || 0;
        const hpp = beli * (1 + ppn / 100);
        const jual = Math.round(hpp * (1 + margin / 100));
        preview.textContent = `HPP + PPN: Rp${Math.round(hpp).toLocaleString('id-ID')} → Harga Jual: Rp${jual.toLocaleString('id-ID')}`;
        if (auto.checked) {
            hj.value = jual;
        }
    }

    hb.addEventListener('input', calc);
    pu.addEventListener('input', calc);
    auto.addEventListener('change', calc);
    calc();
})();
</script>
@endpush
@endsection

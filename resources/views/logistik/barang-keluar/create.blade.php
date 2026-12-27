@extends('layouts.app')

@section('title', 'Buat Barang Keluar — SIM-STOK')

@section('content')
<div class="mb-6">
    <h1 class="text-2xl font-bold text-slate-900">Buat Barang Keluar</h1>
    <p class="text-sm text-slate-500 mt-1">Jumlah keluar tidak boleh melebihi stok tersedia.</p>
</div>

<div class="bg-white rounded-2xl border border-slate-200/80 p-6 sm:p-7 shadow-[0_1px_2px_rgba(15,23,42,0.03)] max-w-5xl">
    @if($errors->any())
        <div class="mb-5 rounded-xl border border-red-200 bg-red-50 px-4 py-3 text-sm text-red-700">
            {{ $errors->first() }}
        </div>
    @endif

    @if($permintaanDisetujui->isEmpty())
        <div class="py-6 text-center">
            <p class="text-sm text-slate-600">Belum ada permintaan berstatus <strong>Disetujui</strong> yang menunggu pengeluaran barang.</p>
            <a href="{{ route('logistik.permintaan.index') }}"
               class="mt-4 inline-flex items-center rounded-xl bg-[#1A66FF] px-5 py-2.5 text-sm font-semibold text-white hover:bg-[#1455DB] transition">
                Lihat Daftar Permintaan
            </a>
        </div>
    @else
        <form method="POST" action="{{ route('logistik.barang-keluar.store') }}" class="space-y-6">
            @csrf

            <div class="grid grid-cols-1 md:grid-cols-2 gap-5">
                <div>
                    <label for="id_permintaan" class="block text-xs font-semibold text-slate-700 mb-1.5">Permintaan Disetujui *</label>
                    <select id="id_permintaan"
                            name="id_permintaan"
                            required
                            onchange="renderPermintaanItems()"
                            class="w-full rounded-xl border border-slate-300 bg-white px-3.5 py-2.5 text-sm text-slate-900 focus:border-[#1A66FF] focus:outline-none focus:ring-2 focus:ring-[#1A66FF]/20">
                        @foreach($permintaanDisetujui as $prm)
                            <option value="{{ $prm->id_permintaan }}" @selected((string) old('id_permintaan', $selectedId) === (string) $prm->id_permintaan)>
                                {{ $prm->kode }} — {{ $prm->proyek?->nama }} ({{ $prm->mandor?->nama }})
                            </option>
                        @endforeach
                    </select>
                </div>

                <div>
                    <label class="block text-xs font-semibold text-slate-700 mb-1.5">Proyek Tujuan</label>
                    <input id="proyek-tujuan"
                           type="text"
                           disabled
                           value=""
                           class="w-full rounded-xl border border-slate-200 bg-slate-100 px-3.5 py-2.5 text-sm text-slate-600">
                </div>

                <div>
                    <label for="tanggal" class="block text-xs font-semibold text-slate-700 mb-1.5">Tanggal Keluar</label>
                    <input id="tanggal"
                           name="tanggal"
                           type="date"
                           required
                           value="{{ old('tanggal', now()->toDateString()) }}"
                           class="w-full rounded-xl border border-slate-300 px-3.5 py-2.5 text-sm text-slate-900 focus:border-[#1A66FF] focus:outline-none focus:ring-2 focus:ring-[#1A66FF]/20">
                </div>

                <div>
                    <label for="keterangan_penggunaan" class="block text-xs font-semibold text-slate-700 mb-1.5">Keterangan Penggunaan *</label>
                    <input id="keterangan_penggunaan"
                           name="keterangan_penggunaan"
                           type="text"
                           required
                           value="{{ old('keterangan_penggunaan') }}"
                           placeholder="Keterangan Penggunaan"
                           class="w-full rounded-xl border border-slate-300 px-3.5 py-2.5 text-sm text-slate-900 placeholder-slate-400 focus:border-[#1A66FF] focus:outline-none focus:ring-2 focus:ring-[#1A66FF]/20">
                </div>
            </div>

            <div>
                <h2 class="text-xs font-semibold text-slate-700 mb-2">Daftar Material yang Dikeluarkan</h2>
                <div id="items-container" class="space-y-3"></div>
            </div>

            <div class="pt-2 flex items-center justify-end gap-3">
                <a href="{{ route('logistik.barang-keluar.index') }}"
                   class="rounded-xl bg-slate-100 px-5 py-2.5 text-sm font-semibold text-slate-700 hover:bg-slate-200 transition">
                    Batal
                </a>
                <button type="submit"
                        class="rounded-xl bg-[#1A66FF] px-6 py-2.5 text-sm font-semibold text-white hover:bg-[#1455DB] transition cursor-pointer">
                    Simpan
                </button>
            </div>
        </form>
    @endif
</div>
@endsection

@if($permintaanDisetujui->isNotEmpty())
@push('scripts')
@php
    $permintaanMap = $permintaanDisetujui->mapWithKeys(function ($p) {
        return [
            $p->id_permintaan => [
                'proyek' => $p->proyek?->nama ?? '-',
                'items' => $p->detail->map(fn ($d) => [
                    'id_material' => $d->id_material,
                    'nama' => $d->material?->nama ?? '-',
                    'satuan' => $d->material?->satuan ?? '',
                    'stok' => (float) ($d->material?->stok_saat_ini ?? 0),
                    'harga' => (float) ($d->material?->harga_satuan ?? 0),
                    'disetujui' => (float) ($d->jumlah_disetujui ?? $d->jumlah_diminta),
                ])->values(),
            ],
        ];
    });
@endphp
<script>
    const permintaanData = @json($permintaanMap, JSON_HEX_TAG | JSON_HEX_APOS | JSON_HEX_AMP | JSON_HEX_QUOT);

    function buatKolomInput(labelText, labelClass, inputEl, extraChild = null) {
        const col = document.createElement('div');
        const label = document.createElement('label');
        label.className = labelClass;
        label.textContent = labelText;
        col.appendChild(label);
        if (extraChild) {
            col.appendChild(extraChild);
        }
        col.appendChild(inputEl);
        return col;
    }

    function renderPermintaanItems() {
        const select = document.getElementById('id_permintaan');
        const info = permintaanData[select.value];
        const proyekInput = document.getElementById('proyek-tujuan');
        const container = document.getElementById('items-container');

        if (!info) return;
        proyekInput.value = info.proyek;
        container.replaceChildren();

        info.items.forEach((item, idx) => {
            const row = document.createElement('div');
            row.className = 'grid grid-cols-1 md:grid-cols-4 gap-4 rounded-xl border border-slate-200 bg-slate-50/50 p-4';

            const hiddenId = document.createElement('input');
            hiddenId.type = 'hidden';
            hiddenId.name = `items[${idx}][id_material]`;
            hiddenId.value = String(item.id_material);

            const namaInput = document.createElement('input');
            namaInput.type = 'text';
            namaInput.disabled = true;
            namaInput.value = item.nama;
            namaInput.className = 'w-full rounded-xl border border-slate-200 bg-slate-100 px-3 py-2 text-sm text-slate-700';

            const stokInput = document.createElement('input');
            stokInput.type = 'text';
            stokInput.disabled = true;
            stokInput.value = `${item.stok} ${item.satuan}`;
            stokInput.className = 'w-full rounded-xl border border-slate-200 bg-slate-100 px-3 py-2 text-sm text-slate-700';

            const hargaInput = document.createElement('input');
            hargaInput.type = 'text';
            hargaInput.disabled = true;
            hargaInput.value = Math.round(item.harga).toLocaleString('id-ID');
            hargaInput.className = 'w-full rounded-xl border border-slate-200 bg-slate-100 px-3 py-2 text-sm text-slate-700';

            const jumlahInput = document.createElement('input');
            jumlahInput.type = 'number';
            jumlahInput.step = '0.01';
            jumlahInput.min = '0.01';
            jumlahInput.max = String(item.stok);
            jumlahInput.required = true;
            jumlahInput.name = `items[${idx}][jumlah]`;
            jumlahInput.value = String(item.disetujui);
            jumlahInput.className = 'w-full rounded-xl border border-slate-300 bg-white px-3 py-2 text-sm text-slate-900 focus:border-[#1A66FF] focus:outline-none';

            row.appendChild(buatKolomInput('Material', 'block text-xs font-semibold text-slate-600 mb-1', namaInput, hiddenId));
            row.appendChild(buatKolomInput('Stok Tersedia', 'block text-xs font-semibold text-slate-600 mb-1', stokInput));
            row.appendChild(buatKolomInput('Harga Satuan (Rp)', 'block text-xs font-semibold text-slate-600 mb-1', hargaInput));
            row.appendChild(buatKolomInput(`Jumlah Keluar (${item.satuan}) *`, 'block text-xs font-semibold text-slate-700 mb-1', jumlahInput));

            container.appendChild(row);
        });
    }

    document.addEventListener('DOMContentLoaded', renderPermintaanItems);
</script>
@endpush
@endif

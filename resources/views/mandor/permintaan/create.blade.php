@extends('layouts.app')

@section('title', 'Buat Permintaan Material — SIM-STOK')

@section('content')
<div class="mb-6">
    <h1 class="text-2xl font-bold text-slate-900">Buat Permintaan Material</h1>
    <p class="text-sm text-slate-500 mt-1">Sistem memeriksa stok sebelum permintaan dikirim.</p>
</div>

<div id="stok-banner" class="mb-5 rounded-xl border border-blue-200 bg-blue-50 px-4 py-3 text-sm font-medium text-slate-800 max-w-5xl">
    Pilih material dan masukkan jumlah untuk memeriksa ketersediaan stok.
</div>

<div class="bg-white rounded-2xl border border-slate-200/80 p-6 sm:p-7 shadow-[0_1px_2px_rgba(15,23,42,0.03)] max-w-5xl">
    @if($errors->any())
        <div class="mb-5 rounded-xl border border-red-200 bg-red-50 px-4 py-3 text-sm text-red-700">
            {{ $errors->first() }}
        </div>
    @endif

    <form id="form-permintaan" method="POST" action="{{ route('mandor.permintaan.store') }}" class="space-y-5">
        @csrf

        <div class="grid grid-cols-1 md:grid-cols-3 gap-5">
            <div>
                <label for="id_proyek" class="block text-xs font-semibold text-slate-700 mb-1.5">Proyek Tujuan *</label>
                <select id="id_proyek"
                        name="id_proyek"
                        required
                        class="w-full rounded-xl border border-slate-300 bg-white px-3.5 py-2.5 text-sm text-slate-900 focus:border-[#1A66FF] focus:outline-none focus:ring-2 focus:ring-[#1A66FF]/20">
                    <option value="">Proyek Tujuan</option>
                    @foreach($proyekList as $proyek)
                        <option value="{{ $proyek->id_proyek }}" @selected((string) old('id_proyek') === (string) $proyek->id_proyek)>
                            {{ $proyek->nama }}
                        </option>
                    @endforeach
                </select>
            </div>

            <div>
                <label for="tgl_dibutuhkan" class="block text-xs font-semibold text-slate-700 mb-1.5">Tanggal Dibutuhkan</label>
                <input id="tgl_dibutuhkan"
                       name="tgl_dibutuhkan"
                       type="date"
                       value="{{ old('tgl_dibutuhkan', now()->addDay()->toDateString()) }}"
                       class="w-full rounded-xl border border-slate-300 px-3.5 py-2.5 text-sm text-slate-900 focus:border-[#1A66FF] focus:outline-none focus:ring-2 focus:ring-[#1A66FF]/20">
            </div>

            <div>
                <label for="catatan_kebutuhan" class="block text-xs font-semibold text-slate-700 mb-1.5">Catatan Kebutuhan</label>
                <input id="catatan_kebutuhan"
                       name="catatan_kebutuhan"
                       type="text"
                       value="{{ old('catatan_kebutuhan') }}"
                       placeholder="Catatan Kebutuhan"
                       class="w-full rounded-xl border border-slate-300 px-3.5 py-2.5 text-sm text-slate-900 placeholder-slate-400 focus:border-[#1A66FF] focus:outline-none focus:ring-2 focus:ring-[#1A66FF]/20">
            </div>
        </div>

        <div class="pt-1">
            <div class="flex items-center justify-between mb-2">
                <label class="text-xs font-semibold text-slate-700">Daftar Material Diminta *</label>
                <button type="button"
                        onclick="tambahBarisMaterial()"
                        class="text-xs font-semibold text-[#1A66FF] hover:underline cursor-pointer">
                    + Tambah Baris Material
                </button>
            </div>

            <div id="material-rows" class="space-y-3"></div>
        </div>

        <div class="pt-2 flex items-center justify-end gap-3">
            <a href="{{ route('mandor.permintaan.index') }}"
               class="rounded-xl bg-slate-100 px-5 py-2.5 text-sm font-semibold text-slate-700 hover:bg-slate-200 transition">
                Batal
            </a>
            <button id="btn-kirim"
                    type="submit"
                    class="rounded-xl bg-[#1A66FF] px-6 py-2.5 text-sm font-semibold text-white hover:bg-[#1455DB] transition cursor-pointer">
                Kirim permintaan
            </button>
        </div>
    </form>
</div>
@endsection

@push('scripts')
@php
    $materialOptions = $materialList->map(fn ($m) => [
        'id' => $m->id_material,
        'nama' => $m->nama,
        'satuan' => $m->satuan,
        'stok' => (float) $m->stok_saat_ini,
    ])->values();
    $oldItems = old('items', [['id_material' => $materialList->first()?->id_material ?? '', 'jumlah_diminta' => '']]);
@endphp
<script>
    const materials = @json($materialOptions, JSON_HEX_TAG | JSON_HEX_APOS | JSON_HEX_AMP | JSON_HEX_QUOT);
    const oldItems = @json($oldItems, JSON_HEX_TAG | JSON_HEX_APOS | JSON_HEX_AMP | JSON_HEX_QUOT);
    let rowIdx = 0;

    function findMaterial(id) {
        return materials.find(m => String(m.id) === String(id));
    }

    function buatFieldWrapper(colClass, labelText, inputEl) {
        const wrap = document.createElement('div');
        wrap.className = colClass;
        const label = document.createElement('label');
        label.className = 'block text-xs font-semibold text-slate-700 mb-1.5';
        label.textContent = labelText;
        wrap.appendChild(label);
        wrap.appendChild(inputEl);
        return wrap;
    }

    function tambahBarisMaterial(preset = { id_material: '', jumlah_diminta: '' }) {
        const container = document.getElementById('material-rows');
        const idx = rowIdx++;
        const row = document.createElement('div');
        row.className = 'grid grid-cols-1 md:grid-cols-12 gap-4 items-end rounded-xl border border-slate-200 p-4';

        const selectEl = document.createElement('select');
        selectEl.name = `items[${idx}][id_material]`;
        selectEl.required = true;
        selectEl.className = 'item-material w-full rounded-xl border border-slate-300 bg-white px-3.5 py-2.5 text-sm text-slate-900 focus:border-[#1A66FF] focus:outline-none';
        selectEl.addEventListener('change', periksaSemuaStok);

        const defaultOpt = document.createElement('option');
        defaultOpt.value = '';
        defaultOpt.textContent = 'Pilih Material';
        selectEl.appendChild(defaultOpt);

        materials.forEach(m => {
            const opt = document.createElement('option');
            opt.value = String(m.id);
            opt.textContent = m.nama;
            if (String(preset.id_material) === String(m.id)) {
                opt.selected = true;
            }
            selectEl.appendChild(opt);
        });

        const qtyInput = document.createElement('input');
        qtyInput.type = 'number';
        qtyInput.step = '0.01';
        qtyInput.min = '0.01';
        qtyInput.required = true;
        qtyInput.name = `items[${idx}][jumlah_diminta]`;
        qtyInput.value = preset.jumlah_diminta ?? '';
        qtyInput.placeholder = 'Jumlah Diminta';
        qtyInput.className = 'item-jumlah w-full rounded-xl border border-slate-300 px-3.5 py-2.5 text-sm text-slate-900 focus:border-[#1A66FF] focus:outline-none';
        qtyInput.addEventListener('input', periksaSemuaStok);

        const satInput = document.createElement('input');
        satInput.type = 'text';
        satInput.disabled = true;
        satInput.value = '-';
        satInput.className = 'item-satuan w-full rounded-xl border border-slate-200 bg-slate-100 px-3.5 py-2.5 text-sm text-slate-600';

        const actionWrap = document.createElement('div');
        actionWrap.className = 'md:col-span-1 flex justify-end';
        const removeBtn = document.createElement('button');
        removeBtn.type = 'button';
        removeBtn.textContent = 'Hapus';
        removeBtn.className = 'rounded-lg px-2.5 py-2 text-xs font-semibold text-red-600 hover:bg-red-50 cursor-pointer';
        removeBtn.addEventListener('click', () => hapusBaris(removeBtn));
        actionWrap.appendChild(removeBtn);

        row.appendChild(buatFieldWrapper('md:col-span-5', 'Material *', selectEl));
        row.appendChild(buatFieldWrapper('md:col-span-3', 'Jumlah Diminta *', qtyInput));
        row.appendChild(buatFieldWrapper('md:col-span-3', 'Satuan', satInput));
        row.appendChild(actionWrap);

        container.appendChild(row);
        periksaSemuaStok();
    }

    function hapusBaris(btn) {
        const container = document.getElementById('material-rows');
        if (container.children.length <= 1) return;
        btn.closest('.grid').remove();
        periksaSemuaStok();
    }

    function periksaSemuaStok() {
        const rows = document.querySelectorAll('#material-rows > div');
        const banner = document.getElementById('stok-banner');
        const btn = document.getElementById('btn-kirim');
        const totals = {};
        const infos = [];
        let adaKurang = false;
        let pesanKurang = [];

        rows.forEach(row => {
            const sel = row.querySelector('.item-material');
            const qtyInput = row.querySelector('.item-jumlah');
            const satInput = row.querySelector('.item-satuan');
            const mat = findMaterial(sel.value);

            satInput.value = mat ? mat.satuan : '-';
            if (mat) {
                const qty = parseFloat(qtyInput.value || '0');
                totals[mat.id] = (totals[mat.id] || 0) + (isNaN(qty) ? 0 : qty);
                infos.push(`Stok ${mat.nama} tersedia: ${mat.stok} ${mat.satuan}.`);
            }
        });

        Object.entries(totals).forEach(([id, total]) => {
            const mat = findMaterial(id);
            if (mat && total > mat.stok) {
                adaKurang = true;
                pesanKurang.push(`Stok tidak cukup. ${mat.nama} tersedia ${mat.stok} ${mat.satuan}, diminta ${total} ${mat.satuan}. Kurangi jumlah.`);
            }
        });

        if (adaKurang) {
            banner.className = 'mb-5 rounded-xl border border-red-200 bg-red-50 px-4 py-3 text-sm font-medium text-red-700 max-w-5xl';
            banner.textContent = pesanKurang.join(' ');
            btn.textContent = 'Sesuaikan jumlah';
            btn.disabled = true;
            btn.classList.add('opacity-60', 'cursor-not-allowed');
        } else {
            banner.className = 'mb-5 rounded-xl border border-blue-200 bg-blue-50 px-4 py-3 text-sm font-medium text-slate-800 max-w-5xl';
            banner.textContent = infos.length ? infos.join(' ') : 'Pilih material dan masukkan jumlah untuk memeriksa ketersediaan stok.';
            btn.textContent = 'Kirim permintaan';
            btn.disabled = false;
            btn.classList.remove('opacity-60', 'cursor-not-allowed');
        }
    }

    document.addEventListener('DOMContentLoaded', () => {
        oldItems.forEach(item => tambahBarisMaterial(item));
    });
</script>
@endpush

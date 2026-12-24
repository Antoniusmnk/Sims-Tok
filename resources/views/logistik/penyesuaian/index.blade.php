@extends('layouts.app')

@section('title', 'Penyesuaian Stok — SIM-STOK')

@section('content')
<div class="mb-6">
    <h1 class="text-2xl font-bold text-slate-900">Penyesuaian Stok</h1>
    <p class="text-sm text-slate-500 mt-1">Koreksi hasil opname. Wajib beralasan dan tercatat di Audit Log.</p>
</div>

<div class="bg-white rounded-2xl border border-slate-200/80 p-6 sm:p-7 shadow-[0_1px_2px_rgba(15,23,42,0.03)] max-w-5xl mb-7">
    @if($errors->any())
        <div class="mb-5 rounded-xl border border-red-200 bg-red-50 px-4 py-3 text-sm text-red-700">
            {{ $errors->first() }}
        </div>
    @endif

    <form method="POST" action="{{ route('logistik.penyesuaian.store') }}" class="space-y-5">
        @csrf

        <div class="grid grid-cols-1 md:grid-cols-2 gap-5">
            <div>
                <label for="id_material" class="block text-xs font-semibold text-slate-700 mb-1.5">Material *</label>
                <select id="id_material"
                        name="id_material"
                        required
                        class="w-full rounded-xl border border-slate-300 bg-white px-3.5 py-2.5 text-sm text-slate-900 focus:border-[#1A66FF] focus:outline-none">
                    @foreach($materials as $mat)
                        <option value="{{ $mat->id_material }}"
                                data-stok="{{ (float) $mat->stok_saat_ini }}"
                                data-satuan="{{ $mat->satuan }}"
                                @selected((string) old('id_material') === (string) $mat->id_material)>
                            {{ $mat->nama }}
                        </option>
                    @endforeach
                </select>
            </div>

            <div>
                <label class="block text-xs font-semibold text-slate-700 mb-1.5">Stok Sebelum</label>
                <input id="stok-sebelum"
                       type="text"
                       disabled
                       value=""
                       class="w-full rounded-xl border border-slate-200 bg-slate-100 px-3.5 py-2.5 text-sm text-slate-600">
            </div>

            <div>
                <label for="stok_sesudah" class="block text-xs font-semibold text-slate-700 mb-1.5">Stok Sesudah *</label>
                <input id="stok_sesudah"
                       name="stok_sesudah"
                       type="number"
                       step="0.01"
                       min="0"
                       required
                       value="{{ old('stok_sesudah') }}"
                       placeholder="Stok Sesudah"
                       class="w-full rounded-xl border border-slate-300 px-3.5 py-2.5 text-sm text-slate-900 placeholder-slate-400 focus:border-[#1A66FF] focus:outline-none">
            </div>

            <div>
                <label class="block text-xs font-semibold text-slate-700 mb-1.5">Selisih</label>
                <input id="selisih-otomatis"
                       type="text"
                       disabled
                       value="Otomatis"
                       class="w-full rounded-xl border border-slate-200 bg-slate-100 px-3.5 py-2.5 text-sm text-slate-600">
            </div>

            <div>
                <label for="alasan" class="block text-xs font-semibold text-slate-700 mb-1.5">Alasan Penyesuaian *</label>
                <select id="alasan"
                        name="alasan"
                        required
                        class="w-full rounded-xl border border-slate-300 bg-white px-3.5 py-2.5 text-sm text-slate-900 focus:border-[#1A66FF] focus:outline-none">
                    @foreach($alasanOptions as $opt)
                        <option value="{{ $opt }}" @selected(old('alasan', 'Hasil opname') === $opt)>{{ $opt }}</option>
                    @endforeach
                </select>
            </div>

            <div>
                <label for="keterangan" class="block text-xs font-semibold text-slate-700 mb-1.5">Keterangan</label>
                <input id="keterangan"
                       name="keterangan"
                       type="text"
                       value="{{ old('keterangan') }}"
                       placeholder="Keterangan"
                       class="w-full rounded-xl border border-slate-300 px-3.5 py-2.5 text-sm text-slate-900 placeholder-slate-400 focus:border-[#1A66FF] focus:outline-none">
            </div>
        </div>

        <div class="pt-2 flex items-center justify-end gap-3">
            <a href="{{ route('logistik.dashboard') }}"
               class="rounded-xl bg-slate-100 px-5 py-2.5 text-sm font-semibold text-slate-700 hover:bg-slate-200 transition">
                Batal
            </a>
            <button type="submit"
                    class="rounded-xl bg-[#1A66FF] px-6 py-2.5 text-sm font-semibold text-white hover:bg-[#1455DB] transition cursor-pointer">
                Simpan penyesuaian
            </button>
        </div>
    </form>
</div>

<section class="max-w-5xl">
    <h2 class="text-base font-bold text-slate-900 mb-3">Riwayat Penyesuaian Stok</h2>
    <div class="bg-white rounded-2xl border border-slate-200/80 overflow-hidden shadow-[0_1px_2px_rgba(15,23,42,0.03)]">
        <div class="overflow-x-auto">
            <table class="w-full text-left border-collapse">
                <thead>
                    <tr class="bg-[#DCE8FF] text-[#1E40AF] text-xs font-semibold">
                        <th class="px-5 py-3.5">Tanggal</th>
                        <th class="px-5 py-3.5">Material</th>
                        <th class="px-5 py-3.5">Sebelum</th>
                        <th class="px-5 py-3.5">Sesudah</th>
                        <th class="px-5 py-3.5">Selisih</th>
                        <th class="px-5 py-3.5">Alasan</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-100 text-sm">
                    @forelse($riwayatOpname as $op)
                        @php $selisih = $op->selisih; @endphp
                        <tr class="hover:bg-slate-50/70">
                            <td class="px-5 py-3.5 text-slate-700 whitespace-nowrap">{{ \App\Support\FormatHelper::tanggal($op->tanggal) }}</td>
                            <td class="px-5 py-3.5 font-medium text-slate-800">{{ $op->material?->nama ?? '-' }}</td>
                            <td class="px-5 py-3.5 text-slate-700">{{ \App\Support\FormatHelper::angka($op->stok_sebelum) }} {{ $op->material?->satuan }}</td>
                            <td class="px-5 py-3.5 text-slate-700">{{ \App\Support\FormatHelper::angka($op->stok_sesudah) }} {{ $op->material?->satuan }}</td>
                            <td class="px-5 py-3.5 font-semibold {{ $selisih < 0 ? 'text-red-600' : 'text-emerald-700' }}">
                                {{ $selisih >= 0 ? '+' : '' }}{{ \App\Support\FormatHelper::angka($selisih) }} {{ $op->material?->satuan }}
                            </td>
                            <td class="px-5 py-3.5 text-slate-700">
                                {{ $op->alasan }}
                                @if($op->keterangan)
                                    <span class="block text-xs text-slate-400">{{ $op->keterangan }}</span>
                                @endif
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="6" class="px-5 py-8 text-center text-sm text-slate-400">
                                Belum ada riwayat penyesuaian stok.
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
</section>
@endsection

@push('scripts')
<script>
    const matSelect = document.getElementById('id_material');
    const stokSebelumEl = document.getElementById('stok-sebelum');
    const stokSesudahEl = document.getElementById('stok_sesudah');
    const selisihEl = document.getElementById('selisih-otomatis');

    function updateOpnamePreview() {
        const opt = matSelect.options[matSelect.selectedIndex];
        if (!opt) return;
        const sebelum = parseFloat(opt.dataset.stok || '0');
        const satuan = opt.dataset.satuan || '';
        stokSebelumEl.value = `${sebelum} ${satuan} (otomatis)`;

        const sesudah = parseFloat(stokSesudahEl.value);
        if (!isNaN(sesudah)) {
            const diff = Math.round((sesudah - sebelum) * 100) / 100;
            selisihEl.value = `${diff >= 0 ? '+' : ''}${diff} ${satuan}`;
        } else {
            selisihEl.value = 'Otomatis';
        }
    }

    matSelect.addEventListener('change', updateOpnamePreview);
    stokSesudahEl.addEventListener('input', updateOpnamePreview);
    document.addEventListener('DOMContentLoaded', updateOpnamePreview);
</script>
@endpush

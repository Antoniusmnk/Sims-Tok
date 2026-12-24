@extends('layouts.app')

@php $isEdit = $proyek !== null; @endphp

@section('title', ($isEdit ? 'Edit Proyek' : 'Tambah Proyek') . ' — SIM-STOK')

@section('content')
<div class="mb-6">
    <h1 class="text-2xl font-bold text-slate-900">{{ $isEdit ? 'Edit Proyek' : 'Tambah Proyek' }}</h1>
    <p class="text-sm text-slate-500 mt-1">Kode dibuat otomatis dan tidak dapat diubah.</p>
</div>

<div class="bg-white rounded-2xl border border-slate-200/80 p-6 sm:p-7 shadow-[0_1px_2px_rgba(15,23,42,0.03)] max-w-5xl">
    @if($errors->any())
        <div class="mb-5 rounded-xl border border-red-200 bg-red-50 px-4 py-3 text-sm text-red-700">
            {{ $errors->first() }}
        </div>
    @endif

    <form method="POST"
          action="{{ $isEdit ? route('admin.proyek.update', $proyek) : route('admin.proyek.store') }}"
          class="space-y-5">
        @csrf
        @if($isEdit)
            @method('PUT')
        @endif

        <div class="grid grid-cols-1 md:grid-cols-2 gap-5">
            <div>
                <label class="block text-xs font-semibold text-slate-700 mb-1.5">Kode Proyek</label>
                <input id="kode-preview"
                       type="text"
                       disabled
                       value="{{ $isEdit ? $proyek->kode : 'Otomatis (' . (old('jenis', 'Proyek') === 'Gudang' ? $nextGudang : $nextProyek) . ')' }}"
                       class="w-full rounded-xl border border-slate-200 bg-slate-100 px-3.5 py-2.5 text-sm text-slate-500">
            </div>

            <div>
                <label for="jenis" class="block text-xs font-semibold text-slate-700 mb-1.5">Jenis *</label>
                <select id="jenis"
                        name="jenis"
                        required
                        class="w-full rounded-xl border border-slate-300 bg-white px-3.5 py-2.5 text-sm text-slate-900 focus:border-[#1A66FF] focus:outline-none focus:ring-2 focus:ring-[#1A66FF]/20">
                    <option value="Proyek" @selected(old('jenis', $proyek?->jenis ?? 'Proyek') === 'Proyek')>Proyek</option>
                    <option value="Gudang" @selected(old('jenis', $proyek?->jenis) === 'Gudang')>Gudang</option>
                </select>
            </div>

            <div>
                <label for="nama" class="block text-xs font-semibold text-slate-700 mb-1.5">Nama Proyek *</label>
                <input id="nama"
                       name="nama"
                       type="text"
                       required
                       value="{{ old('nama', $proyek?->nama) }}"
                       placeholder="Nama Proyek"
                       class="w-full rounded-xl border border-slate-300 px-3.5 py-2.5 text-sm text-slate-900 placeholder-slate-400 focus:border-[#1A66FF] focus:outline-none focus:ring-2 focus:ring-[#1A66FF]/20">
            </div>

            <div>
                <label for="penanggung_jawab" class="block text-xs font-semibold text-slate-700 mb-1.5">Penanggung Jawab</label>
                <select id="penanggung_jawab"
                        name="penanggung_jawab"
                        class="w-full rounded-xl border border-slate-300 bg-white px-3.5 py-2.5 text-sm text-slate-900 focus:border-[#1A66FF] focus:outline-none focus:ring-2 focus:ring-[#1A66FF]/20">
                    <option value="">Penanggung Jawab</option>
                    @foreach($penanggungJawabList as $pj)
                        <option value="{{ $pj->nama }}" @selected(old('penanggung_jawab', $proyek?->penanggung_jawab) === $pj->nama)>
                            {{ $pj->nama }} ({{ $pj->label_peran }})
                        </option>
                    @endforeach
                </select>
            </div>

            <div>
                <label for="tanggal_mulai" class="block text-xs font-semibold text-slate-700 mb-1.5">Tanggal Mulai</label>
                <input id="tanggal_mulai"
                       name="tanggal_mulai"
                       type="date"
                       value="{{ old('tanggal_mulai', $proyek?->tanggal_mulai?->format('Y-m-d')) }}"
                       class="w-full rounded-xl border border-slate-300 px-3.5 py-2.5 text-sm text-slate-900 focus:border-[#1A66FF] focus:outline-none focus:ring-2 focus:ring-[#1A66FF]/20">
            </div>

            <div>
                <label for="estimasi_selesai" class="block text-xs font-semibold text-slate-700 mb-1.5">Estimasi Selesai</label>
                <input id="estimasi_selesai"
                       name="estimasi_selesai"
                       type="date"
                       value="{{ old('estimasi_selesai', $proyek?->estimasi_selesai?->format('Y-m-d')) }}"
                       class="w-full rounded-xl border border-slate-300 px-3.5 py-2.5 text-sm text-slate-900 focus:border-[#1A66FF] focus:outline-none focus:ring-2 focus:ring-[#1A66FF]/20">
            </div>

            <div>
                <label for="alamat" class="block text-xs font-semibold text-slate-700 mb-1.5">Alamat / Lokasi</label>
                <input id="alamat"
                       name="alamat"
                       type="text"
                       value="{{ old('alamat', $proyek?->alamat) }}"
                       placeholder="Alamat / Lokasi"
                       class="w-full rounded-xl border border-slate-300 px-3.5 py-2.5 text-sm text-slate-900 placeholder-slate-400 focus:border-[#1A66FF] focus:outline-none focus:ring-2 focus:ring-[#1A66FF]/20">
            </div>

            <div>
                <label for="keterangan" class="block text-xs font-semibold text-slate-700 mb-1.5">Keterangan</label>
                <input id="keterangan"
                       name="keterangan"
                       type="text"
                       value="{{ old('keterangan', $proyek?->keterangan) }}"
                       placeholder="Keterangan"
                       class="w-full rounded-xl border border-slate-300 px-3.5 py-2.5 text-sm text-slate-900 placeholder-slate-400 focus:border-[#1A66FF] focus:outline-none focus:ring-2 focus:ring-[#1A66FF]/20">
            </div>
        </div>

        <div class="pt-2 flex items-center justify-end gap-3">
            <a href="{{ route('admin.proyek.index') }}"
               class="rounded-xl bg-slate-100 px-5 py-2.5 text-sm font-semibold text-slate-700 hover:bg-slate-200 transition">
                Batal
            </a>
            <button type="submit"
                    class="rounded-xl bg-[#1A66FF] px-6 py-2.5 text-sm font-semibold text-white hover:bg-[#1455DB] transition cursor-pointer">
                Simpan
            </button>
        </div>
    </form>
</div>
@endsection

@if(! $isEdit)
@push('scripts')
<script>
    const jenisSelect = document.getElementById('jenis');
    const kodePreview = document.getElementById('kode-preview');
    if (jenisSelect && kodePreview) {
        jenisSelect.addEventListener('change', function () {
            kodePreview.value = this.value === 'Gudang'
                ? 'Otomatis ({{ $nextGudang }})'
                : 'Otomatis ({{ $nextProyek }})';
        });
    }
</script>
@endpush
@endif

@extends('layouts.app')

@php $isEdit = $material !== null; @endphp

@section('title', ($isEdit ? 'Edit Material' : 'Tambah Material') . ' — SIM-STOK')

@section('content')
<div class="mb-6">
    <h1 class="text-2xl font-bold text-slate-900">{{ $isEdit ? 'Edit Material' : 'Tambah Material' }}</h1>
    <p class="text-sm text-slate-500 mt-1">Stok awal hanya bisa diisi sebelum ada transaksi pertama.</p>
</div>

<div class="bg-white rounded-2xl border border-slate-200/80 p-6 sm:p-7 shadow-[0_1px_2px_rgba(15,23,42,0.03)] max-w-5xl">
    @if($errors->any())
        <div class="mb-5 rounded-xl border border-red-200 bg-red-50 px-4 py-3 text-sm text-red-700">
            {{ $errors->first() }}
        </div>
    @endif

    <form method="POST"
          action="{{ $isEdit ? route('admin.material.update', $material) : route('admin.material.store') }}"
          class="space-y-5">
        @csrf
        @if($isEdit)
            @method('PUT')
        @endif

        <div class="grid grid-cols-1 md:grid-cols-2 gap-5">
            <div>
                <label class="block text-xs font-semibold text-slate-700 mb-1.5">Kode Material</label>
                <input type="text"
                       value="{{ $kodeTampil }}"
                       disabled
                       class="w-full rounded-xl border border-slate-200 bg-slate-100 px-3.5 py-2.5 text-sm text-slate-500">
            </div>

            <div>
                <label for="nama" class="block text-xs font-semibold text-slate-700 mb-1.5">Nama Material *</label>
                <input id="nama"
                       name="nama"
                       type="text"
                       required
                       value="{{ old('nama', $material?->nama) }}"
                       placeholder="Nama Material"
                       class="w-full rounded-xl border border-slate-300 px-3.5 py-2.5 text-sm text-slate-900 placeholder-slate-400 focus:border-[#1A66FF] focus:outline-none focus:ring-2 focus:ring-[#1A66FF]/20">
            </div>

            <div>
                <label for="kategori" class="block text-xs font-semibold text-slate-700 mb-1.5">Kategori</label>
                <select id="kategori"
                        name="kategori"
                        class="w-full rounded-xl border border-slate-300 bg-white px-3.5 py-2.5 text-sm text-slate-900 focus:border-[#1A66FF] focus:outline-none focus:ring-2 focus:ring-[#1A66FF]/20">
                    <option value="">Kategori</option>
                    @foreach($kategoriList as $kat)
                        <option value="{{ $kat }}" @selected(old('kategori', $material?->kategori) === $kat)>
                            {{ $kat }}
                        </option>
                    @endforeach
                </select>
            </div>

            <div>
                <label for="satuan" class="block text-xs font-semibold text-slate-700 mb-1.5">Satuan *</label>
                <select id="satuan"
                        name="satuan"
                        required
                        class="w-full rounded-xl border border-slate-300 bg-white px-3.5 py-2.5 text-sm text-slate-900 focus:border-[#1A66FF] focus:outline-none focus:ring-2 focus:ring-[#1A66FF]/20">
                    <option value="">Satuan</option>
                    @foreach($satuanList as $sat)
                        <option value="{{ $sat }}" @selected(old('satuan', $material?->satuan) === $sat)>
                            {{ $sat }}
                        </option>
                    @endforeach
                </select>
            </div>

            <div>
                <label for="stok_awal" class="block text-xs font-semibold text-slate-700 mb-1.5">Stok Awal</label>
                <input id="stok_awal"
                       name="stok_awal"
                       type="number"
                       step="0.01"
                       min="0"
                       @disabled($sudahAdaTransaksi)
                       value="{{ old('stok_awal', $material ? (float) $material->stok_saat_ini : '') }}"
                       placeholder="Stok Awal"
                       class="w-full rounded-xl border px-3.5 py-2.5 text-sm {{ $sudahAdaTransaksi ? 'border-slate-200 bg-slate-100 text-slate-500' : 'border-slate-300 text-slate-900 focus:border-[#1A66FF] focus:outline-none focus:ring-2 focus:ring-[#1A66FF]/20' }}">
                @if($sudahAdaTransaksi)
                    <p class="mt-1 text-xs text-amber-700">Terkunci karena material sudah memiliki riwayat transaksi.</p>
                @endif
            </div>

            <div>
                <label for="stok_minimum" class="block text-xs font-semibold text-slate-700 mb-1.5">Stok Minimum *</label>
                <input id="stok_minimum"
                       name="stok_minimum"
                       type="number"
                       step="0.01"
                       min="0"
                       required
                       value="{{ old('stok_minimum', $material ? (float) $material->stok_minimum : '') }}"
                       placeholder="Stok Minimum"
                       class="w-full rounded-xl border border-slate-300 px-3.5 py-2.5 text-sm text-slate-900 placeholder-slate-400 focus:border-[#1A66FF] focus:outline-none focus:ring-2 focus:ring-[#1A66FF]/20">
            </div>

            <div>
                <label for="harga_satuan" class="block text-xs font-semibold text-slate-700 mb-1.5">Harga per Satuan (Rp) *</label>
                <input id="harga_satuan"
                       name="harga_satuan"
                       type="number"
                       step="1"
                       min="0"
                       required
                       value="{{ old('harga_satuan', $material ? (float) $material->harga_satuan : '') }}"
                       placeholder="Harga per Satuan"
                       class="w-full rounded-xl border border-slate-300 px-3.5 py-2.5 text-sm text-slate-900 placeholder-slate-400 focus:border-[#1A66FF] focus:outline-none focus:ring-2 focus:ring-[#1A66FF]/20">
            </div>

            <div>
                <label for="id_lokasi" class="block text-xs font-semibold text-slate-700 mb-1.5">Lokasi Penyimpanan</label>
                <select id="id_lokasi"
                        name="id_lokasi"
                        class="w-full rounded-xl border border-slate-300 bg-white px-3.5 py-2.5 text-sm text-slate-900 focus:border-[#1A66FF] focus:outline-none focus:ring-2 focus:ring-[#1A66FF]/20">
                    <option value="">Lokasi Penyimpanan</option>
                    @foreach($lokasiList as $lok)
                        <option value="{{ $lok->id_proyek }}" @selected((string) old('id_lokasi', $material?->id_lokasi) === (string) $lok->id_proyek)>
                            {{ $lok->nama }} ({{ $lok->jenis }})
                        </option>
                    @endforeach
                </select>
            </div>
        </div>

        <div class="pt-2 flex items-center justify-end gap-3">
            <a href="{{ route('admin.material.index') }}"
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

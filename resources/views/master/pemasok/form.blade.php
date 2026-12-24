@extends('layouts.app')

@php $isEdit = $pemasok !== null; @endphp

@section('title', ($isEdit ? 'Edit Pemasok' : 'Tambah Pemasok') . ' — SIM-STOK')

@section('content')
<div class="mb-6">
    <h1 class="text-2xl font-bold text-slate-900">{{ $isEdit ? 'Edit Pemasok' : 'Tambah Pemasok' }}</h1>
    <p class="text-sm text-slate-500 mt-1">
        {{ $isEdit ? 'Nonaktifkan pemasok jika sudah ada transaksi.' : 'Data pemasok baru.' }}
    </p>
</div>

<div class="bg-white rounded-2xl border border-slate-200/80 p-6 sm:p-7 shadow-[0_1px_2px_rgba(15,23,42,0.03)] max-w-5xl">
    @if($errors->any())
        <div class="mb-5 rounded-xl border border-red-200 bg-red-50 px-4 py-3 text-sm text-red-700">
            {{ $errors->first() }}
        </div>
    @endif

    <form method="POST"
          action="{{ $isEdit ? route($routePrefix . '.pemasok.update', $pemasok) : route($routePrefix . '.pemasok.store') }}"
          class="space-y-5">
        @csrf
        @if($isEdit)
            @method('PUT')
        @endif

        <div class="grid grid-cols-1 md:grid-cols-2 gap-5">
            <div>
                <label for="nama" class="block text-xs font-semibold text-slate-700 mb-1.5">Nama Pemasok *</label>
                <input id="nama"
                       name="nama"
                       type="text"
                       required
                       value="{{ old('nama', $pemasok?->nama) }}"
                       placeholder="Nama Pemasok"
                       class="w-full rounded-xl border border-slate-300 px-3.5 py-2.5 text-sm text-slate-900 placeholder-slate-400 focus:border-[#1A66FF] focus:outline-none focus:ring-2 focus:ring-[#1A66FF]/20">
            </div>

            <div>
                <label for="telepon" class="block text-xs font-semibold text-slate-700 mb-1.5">Telepon *</label>
                <input id="telepon"
                       name="telepon"
                       type="text"
                       required
                       value="{{ old('telepon', $pemasok?->telepon) }}"
                       placeholder="Telepon"
                       class="w-full rounded-xl border border-slate-300 px-3.5 py-2.5 text-sm text-slate-900 placeholder-slate-400 focus:border-[#1A66FF] focus:outline-none focus:ring-2 focus:ring-[#1A66FF]/20">
            </div>

            <div>
                <label for="alamat" class="block text-xs font-semibold text-slate-700 mb-1.5">Alamat *</label>
                <input id="alamat"
                       name="alamat"
                       type="text"
                       required
                       value="{{ old('alamat', $pemasok?->alamat) }}"
                       placeholder="Alamat"
                       class="w-full rounded-xl border border-slate-300 px-3.5 py-2.5 text-sm text-slate-900 placeholder-slate-400 focus:border-[#1A66FF] focus:outline-none focus:ring-2 focus:ring-[#1A66FF]/20">
            </div>

            <div>
                <label for="email" class="block text-xs font-semibold text-slate-700 mb-1.5">Email</label>
                <input id="email"
                       name="email"
                       type="email"
                       value="{{ old('email', $pemasok?->email) }}"
                       placeholder="Email"
                       class="w-full rounded-xl border border-slate-300 px-3.5 py-2.5 text-sm text-slate-900 placeholder-slate-400 focus:border-[#1A66FF] focus:outline-none focus:ring-2 focus:ring-[#1A66FF]/20">
            </div>

            <div>
                <label for="kontak_person" class="block text-xs font-semibold text-slate-700 mb-1.5">Kontak Person</label>
                <input id="kontak_person"
                       name="kontak_person"
                       type="text"
                       value="{{ old('kontak_person', $pemasok?->kontak_person) }}"
                       placeholder="Kontak Person"
                       class="w-full rounded-xl border border-slate-300 px-3.5 py-2.5 text-sm text-slate-900 placeholder-slate-400 focus:border-[#1A66FF] focus:outline-none focus:ring-2 focus:ring-[#1A66FF]/20">
            </div>

            @if($isEdit && $isAdmin)
                <div>
                    <label for="status" class="block text-xs font-semibold text-slate-700 mb-1.5">Status</label>
                    <select id="status"
                            name="status"
                            class="w-full rounded-xl border border-slate-300 bg-white px-3.5 py-2.5 text-sm text-slate-900 focus:border-[#1A66FF] focus:outline-none focus:ring-2 focus:ring-[#1A66FF]/20">
                        <option value="Aktif" @selected(old('status', $pemasok->status) === 'Aktif')>Aktif</option>
                        <option value="Nonaktif" @selected(old('status', $pemasok->status) === 'Nonaktif')>Nonaktif</option>
                    </select>
                </div>
            @else
                <div>
                    <label for="catatan" class="block text-xs font-semibold text-slate-700 mb-1.5">Catatan</label>
                    <input id="catatan"
                           name="catatan"
                           type="text"
                           value="{{ old('catatan', $pemasok?->catatan) }}"
                           placeholder="Catatan"
                           class="w-full rounded-xl border border-slate-300 px-3.5 py-2.5 text-sm text-slate-900 placeholder-slate-400 focus:border-[#1A66FF] focus:outline-none focus:ring-2 focus:ring-[#1A66FF]/20">
                </div>
            @endif
        </div>

        <div class="pt-2 flex items-center justify-end gap-3">
            <a href="{{ route($routePrefix . '.pemasok.index') }}"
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

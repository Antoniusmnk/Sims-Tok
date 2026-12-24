@extends('layouts.app')

@php $isEdit = $pengguna !== null; @endphp

@section('title', ($isEdit ? 'Edit Pengguna' : 'Tambah Pengguna') . ' — SIM-STOK')

@section('content')
<div class="mb-6">
    <h1 class="text-2xl font-bold text-slate-900">{{ $isEdit ? 'Edit Pengguna' : 'Tambah Pengguna' }}</h1>
    <p class="text-sm text-slate-500 mt-1">Pengguna tidak dapat mendaftar sendiri. Akun dibuat administrator.</p>
</div>

<div class="bg-white rounded-2xl border border-slate-200/80 p-6 sm:p-7 shadow-[0_1px_2px_rgba(15,23,42,0.03)] max-w-5xl">
    @if($errors->any())
        <div class="mb-5 rounded-xl border border-red-200 bg-red-50 px-4 py-3 text-sm text-red-700">
            {{ $errors->first() }}
        </div>
    @endif

    <form method="POST"
          action="{{ $isEdit ? route('admin.pengguna.update', $pengguna) : route('admin.pengguna.store') }}"
          class="space-y-5">
        @csrf
        @if($isEdit)
            @method('PUT')
        @endif

        <div class="grid grid-cols-1 md:grid-cols-2 gap-5">
            <div>
                <label for="nama" class="block text-xs font-semibold text-slate-700 mb-1.5">Nama Lengkap *</label>
                <input id="nama"
                       name="nama"
                       type="text"
                       required
                       value="{{ old('nama', $pengguna?->nama) }}"
                       placeholder="Nama Lengkap"
                       class="w-full rounded-xl border border-slate-300 px-3.5 py-2.5 text-sm text-slate-900 placeholder-slate-400 focus:border-[#1A66FF] focus:outline-none focus:ring-2 focus:ring-[#1A66FF]/20">
            </div>

            <div>
                <label for="username" class="block text-xs font-semibold text-slate-700 mb-1.5">Username *</label>
                <input id="username"
                       name="username"
                       type="text"
                       required
                       value="{{ old('username', $pengguna?->username) }}"
                       placeholder="username"
                       class="w-full rounded-xl border border-slate-300 px-3.5 py-2.5 text-sm text-slate-900 placeholder-slate-400 focus:border-[#1A66FF] focus:outline-none focus:ring-2 focus:ring-[#1A66FF]/20">
            </div>

            <div>
                <label for="email" class="block text-xs font-semibold text-slate-700 mb-1.5">Email</label>
                <input id="email"
                       name="email"
                       type="email"
                       value="{{ old('email', $pengguna?->email) }}"
                       placeholder="email@simstok.test"
                       class="w-full rounded-xl border border-slate-300 px-3.5 py-2.5 text-sm text-slate-900 placeholder-slate-400 focus:border-[#1A66FF] focus:outline-none focus:ring-2 focus:ring-[#1A66FF]/20">
            </div>

            @if(! $isEdit)
                <div>
                    <label for="kata_sandi" class="block text-xs font-semibold text-slate-700 mb-1.5">Kata Sandi Awal *</label>
                    <input id="kata_sandi"
                           name="kata_sandi"
                           type="password"
                           required
                           placeholder="Kata Sandi Awal (min. 6 karakter)"
                           class="w-full rounded-xl border border-slate-300 px-3.5 py-2.5 text-sm text-slate-900 placeholder-slate-400 focus:border-[#1A66FF] focus:outline-none focus:ring-2 focus:ring-[#1A66FF]/20">
                </div>
            @endif

            <div>
                <label for="peran" class="block text-xs font-semibold text-slate-700 mb-1.5">Peran *</label>
                <select id="peran"
                        name="peran"
                        required
                        class="w-full rounded-xl border border-slate-300 bg-white px-3.5 py-2.5 text-sm text-slate-900 focus:border-[#1A66FF] focus:outline-none focus:ring-2 focus:ring-[#1A66FF]/20">
                    <option value="">Peran</option>
                    @foreach($peranOptions as $value => $label)
                        <option value="{{ $value }}" @selected(old('peran', $pengguna?->peran) === $value)>
                            {{ $label }}
                        </option>
                    @endforeach
                </select>
            </div>

            <div>
                <label for="status" class="block text-xs font-semibold text-slate-700 mb-1.5">Status Akun</label>
                <select id="status"
                        name="status"
                        class="w-full rounded-xl border border-slate-300 bg-white px-3.5 py-2.5 text-sm text-slate-900 focus:border-[#1A66FF] focus:outline-none focus:ring-2 focus:ring-[#1A66FF]/20">
                    <option value="Aktif" @selected(old('status', $pengguna?->status ?? 'Aktif') === 'Aktif')>Aktif</option>
                    <option value="Nonaktif" @selected(old('status', $pengguna?->status) === 'Nonaktif')>Nonaktif</option>
                </select>
            </div>

            <div class="{{ $isEdit ? '' : 'md:col-span-2' }}">
                <label for="catatan" class="block text-xs font-semibold text-slate-700 mb-1.5">Catatan</label>
                <input id="catatan"
                       name="catatan"
                       type="text"
                       value="{{ old('catatan', $pengguna?->catatan) }}"
                       placeholder="Catatan"
                       class="w-full rounded-xl border border-slate-300 px-3.5 py-2.5 text-sm text-slate-900 placeholder-slate-400 focus:border-[#1A66FF] focus:outline-none focus:ring-2 focus:ring-[#1A66FF]/20">
            </div>
        </div>

        <div class="pt-2 flex items-center justify-end gap-3">
            <a href="{{ route('admin.pengguna.index') }}"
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

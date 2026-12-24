@extends('layouts.app')

@section('title', 'Reset Kata Sandi — SIM-STOK')

@section('content')
<div class="mb-6">
    <h1 class="text-2xl font-bold text-slate-900">Reset Kata Sandi</h1>
    <p class="text-sm text-slate-500 mt-1">Atur ulang kata sandi pengguna yang terdaftar.</p>
</div>

<div class="bg-white rounded-2xl border border-slate-200/80 p-6 sm:p-7 shadow-[0_1px_2px_rgba(15,23,42,0.03)] max-w-5xl">
    @if($errors->any())
        <div class="mb-5 rounded-xl border border-red-200 bg-red-50 px-4 py-3 text-sm text-red-700">
            {{ $errors->first() }}
        </div>
    @endif

    <form method="POST" action="{{ route('admin.pengguna.reset-password.update', $pengguna) }}" class="space-y-5">
        @csrf
        @method('PUT')

        <div class="grid grid-cols-1 md:grid-cols-2 gap-5">
            <div>
                <label class="block text-xs font-semibold text-slate-700 mb-1.5">Pengguna</label>
                <input type="text"
                       disabled
                       value="{{ $pengguna->nama }} ({{ $pengguna->label_peran }})"
                       class="w-full rounded-xl border border-slate-200 bg-slate-100 px-3.5 py-2.5 text-sm text-slate-600">
            </div>

            <div>
                <label class="block text-xs font-semibold text-slate-700 mb-1.5">Username</label>
                <input type="text"
                       disabled
                       value="{{ $pengguna->username }}"
                       class="w-full rounded-xl border border-slate-200 bg-slate-100 px-3.5 py-2.5 text-sm text-slate-600">
            </div>

            <div>
                <label for="kata_sandi" class="block text-xs font-semibold text-slate-700 mb-1.5">Kata Sandi Baru *</label>
                <input id="kata_sandi"
                       name="kata_sandi"
                       type="password"
                       required
                       placeholder="Kata Sandi Baru"
                       class="w-full rounded-xl border border-slate-300 px-3.5 py-2.5 text-sm text-slate-900 placeholder-slate-400 focus:border-[#1A66FF] focus:outline-none focus:ring-2 focus:ring-[#1A66FF]/20">
            </div>

            <div>
                <label for="kata_sandi_confirmation" class="block text-xs font-semibold text-slate-700 mb-1.5">Konfirmasi Kata Sandi *</label>
                <input id="kata_sandi_confirmation"
                       name="kata_sandi_confirmation"
                       type="password"
                       required
                       placeholder="Konfirmasi Kata Sandi"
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
                Reset Sandi
            </button>
        </div>
    </form>
</div>
@endsection

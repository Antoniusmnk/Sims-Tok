@extends('layouts.app')

@section('title', $modul . ' — SIM-STOK')

@section('content')
<div class="mb-6">
    <h1 class="text-2xl font-bold text-slate-900">{{ $modul }}</h1>
    <p class="text-sm text-slate-500 mt-1">Halaman ini disiapkan untuk tahap pengembangan modul berikutnya.</p>
</div>

<div class="bg-white rounded-2xl border border-slate-200/80 p-8 max-w-2xl">
    <div class="inline-flex items-center rounded-full bg-blue-50 px-3 py-1 text-xs font-semibold text-[#1A66FF]">
        Tahap Selanjutnya
    </div>
    <h2 class="mt-3 text-lg font-bold text-slate-900">Modul {{ $modul }} siap dibangun</h2>
    <p class="mt-2 text-sm text-slate-600 leading-relaxed">
        Fondasi autentikasi, hak akses peran, skema database ERD, dan layout navigasi sudah aktif.
        Fitur penuh untuk <strong>{{ $modul }}</strong> akan dilengkapi pada tahap berikutnya sesuai jadwal pengerjaan.
    </p>
    <div class="mt-5">
        <a href="{{ route(auth()->user()->dashboardRouteName()) }}"
           class="inline-flex items-center rounded-xl bg-[#1A66FF] px-5 py-2.5 text-sm font-semibold text-white hover:bg-[#1455DB] transition">
            Kembali ke Dashboard
        </a>
    </div>
</div>
@endsection

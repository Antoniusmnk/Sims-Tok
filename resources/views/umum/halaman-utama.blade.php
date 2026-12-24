@extends('layouts.guest')

@section('title', 'SIM-STOK — Sistem Informasi Manajemen Stok')

@section('content')
<div class="relative min-h-screen sim-hero-gradient text-white overflow-hidden flex flex-col justify-between px-6 py-10 sm:px-12 lg:px-20">
    {{-- Dekorasi lingkaran halus sesuai mockup 01_Halaman-Utama --}}
    <div class="pointer-events-none absolute -top-16 -right-16 w-[380px] h-[380px] sm:w-[460px] sm:h-[460px] rounded-full bg-white/8"></div>
    <div class="pointer-events-none absolute -bottom-24 right-8 w-[320px] h-[320px] sm:w-[400px] sm:h-[400px] rounded-full bg-white/6"></div>

    <header class="relative z-10">
        <span class="text-xl sm:text-2xl font-bold tracking-tight">SIM-STOK</span>
    </header>

    <main class="relative z-10 my-auto max-w-2xl py-16">
        <h1 class="text-3xl sm:text-5xl font-bold leading-tight tracking-tight">
            Kelola material proyek<br>
            dengan lebih mudah dan teratur
        </h1>
        <p class="mt-5 text-base sm:text-lg text-blue-100/90">
            Stok real-time, laporan PDF, dan akses sesuai peran.
        </p>

        <div class="mt-7 flex flex-wrap gap-3">
            @foreach(['Administrator', 'Petugas Logistik', 'Mandor', 'Manajemen Proyek'] as $roleLabel)
                <span class="inline-flex items-center px-5 py-2 rounded-full bg-white/15 border border-white/15 text-xs sm:text-sm font-medium text-white backdrop-blur-xs">
                    {{ $roleLabel }}
                </span>
            @endforeach
        </div>

        <div class="mt-8">
            <a href="{{ route('login') }}"
               class="inline-flex items-center justify-center px-9 py-3 rounded-xl bg-white text-[#0B2A7A] font-semibold text-sm sm:text-base shadow-sm hover:bg-blue-50 transition">
                Masuk
            </a>
            <p class="mt-5 text-xs sm:text-sm text-blue-100/80">
                Belum punya akun? Hubungi administrator.
            </p>
        </div>
    </main>

    <footer class="relative z-10 text-xs text-blue-100/60">
        PT Ramayana &bull; Divisi Manajemen Konstruksi &amp; Pembangunan Gedung
    </footer>
</div>
@endsection

@extends('layouts.guest')

@section('title', 'Masuk — SIM-STOK')

@section('content')
<div class="min-h-screen flex items-center justify-center p-4 sm:p-8 bg-[#F4F7FB]">
    <div class="sim-fade-in w-full max-w-5xl bg-white rounded-2xl shadow-lg border border-slate-200/70 overflow-hidden grid grid-cols-1 md:grid-cols-2 min-h-[540px]">
        {{-- Panel Kiri (Gradient Biru) --}}
        <div class="sim-hero-gradient text-white p-8 sm:p-12 flex flex-col justify-between">
            <div>
                <a href="{{ route('landing') }}" class="text-xl font-bold tracking-tight hover:opacity-90">
                    SIM-STOK
                </a>
            </div>
            <div class="my-12 md:my-auto">
                <h1 class="text-2xl sm:text-3xl font-bold leading-snug">
                    Kelola material proyek<br>
                    dengan lebih mudah.
                </h1>
                <p class="mt-3 text-sm text-blue-100/85">
                    Web untuk komputer dan tablet.
                </p>
            </div>
            <div class="text-xs text-blue-100/60">
                PT Ramayana &bull; SIM-STOK
            </div>
        </div>

        {{-- Panel Kanan (Form Login) --}}
        <div class="p-8 sm:p-12 flex flex-col justify-center">
            <div class="max-w-sm w-full mx-auto">
                <h2 class="text-2xl font-bold text-slate-900">Masuk</h2>
                <p class="mt-1 text-sm text-slate-500">Gunakan akun yang dibuatkan administrator.</p>

                @if($errors->any())
                    <div class="mt-5 rounded-xl border border-red-200 bg-red-50 px-4 py-3 text-sm text-red-700">
                        {{ $errors->first() }}
                    </div>
                @endif

                <form method="POST" action="{{ route('login.submit') }}" class="mt-6 space-y-4">
                    @csrf
                    <div>
                        <label for="login" class="block text-xs font-semibold text-slate-700 mb-1.5">
                            Email / Username
                        </label>
                        <input id="login"
                               name="login"
                               type="text"
                               value="{{ old('login') }}"
                               required
                               autofocus
                               autocomplete="username"
                               placeholder="username"
                               class="w-full rounded-xl border border-slate-300 px-3.5 py-2.5 text-sm text-slate-900 placeholder-slate-400 focus:border-[#1A66FF] focus:outline-none focus:ring-2 focus:ring-[#1A66FF]/20">
                    </div>

                    <div>
                        <label for="kata_sandi" class="block text-xs font-semibold text-slate-700 mb-1.5">
                            Kata Sandi
                        </label>
                        <div class="relative">
                            <input id="kata_sandi"
                                   name="kata_sandi"
                                   type="password"
                                   required
                                   autocomplete="current-password"
                                   placeholder="••••••••"
                                   class="w-full rounded-xl border border-slate-300 px-3.5 py-2.5 pr-10 text-sm text-slate-900 placeholder-slate-400 focus:border-[#1A66FF] focus:outline-none focus:ring-2 focus:ring-[#1A66FF]/20 transition">
                            <button type="button"
                                    onclick="togglePasswordVisibility()"
                                    aria-label="Tampilkan atau sembunyikan kata sandi"
                                    class="absolute inset-y-0 right-0 px-3 text-slate-400 hover:text-slate-600 transition cursor-pointer">
                                <svg id="icon-eye" class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z" />
                                    <path stroke-linecap="round" stroke-linejoin="round" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z" />
                                </svg>
                            </button>
                        </div>
                    </div>

                    <div class="pt-1">
                        <button type="submit"
                                class="inline-flex items-center justify-center rounded-xl bg-[#1A66FF] px-6 py-2.5 text-sm font-semibold text-white hover:bg-[#1455DB] hover:-translate-y-0.5 hover:shadow-sm active:translate-y-0 transition-all duration-150 cursor-pointer">
                            Masuk
                        </button>
                    </div>
                </form>

                <div class="mt-6 rounded-xl border border-amber-200 bg-amber-50/70 px-4 py-3 text-xs text-slate-700 leading-relaxed">
                    <p class="font-semibold text-slate-800">Belum punya akun? Hubungi administrator.</p>
                    <p class="mt-0.5 text-slate-500">Pengguna tidak dapat mendaftar sendiri.</p>
                </div>
            </div>
        </div>
    </div>
</div>
<script>
    function togglePasswordVisibility() {
        const input = document.getElementById('kata_sandi');
        if (!input) return;
        input.type = input.type === 'password' ? 'text' : 'password';
    }
</script>
@endsection

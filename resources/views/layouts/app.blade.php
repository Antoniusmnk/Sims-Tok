@php
    $user = auth()->user();
    $menuItems = \App\Support\SidebarMenu::forUser($user);
    $punyaNotif = in_array($user->peran, ['logistik', 'mandor', 'manajemen'], true);
    $unreadNotifCount = $punyaNotif
        ? \App\Models\Notifikasi::where('id_pengguna', $user->id_pengguna)->where('dibaca', false)->count()
        : 0;
@endphp
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>@yield('title', 'SIM-STOK')</title>
    <link rel="preconnect" href="https://fonts.bunny.net">
    <link href="https://fonts.bunny.net/css?family=inter:400,500,600,700&display=swap" rel="stylesheet" />
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="font-sans antialiased bg-[#F5F8FC] text-slate-800">
<div class="min-h-screen flex">
    {{-- Backdrop untuk tablet/mobile --}}
    <div id="sidebar-backdrop"
         class="fixed inset-0 z-30 bg-slate-900/40 hidden lg:hidden"
         onclick="toggleSidebar(false)"></div>

    {{-- Sidebar Navy --}}
    <aside id="app-sidebar"
           class="fixed inset-y-0 left-0 z-40 w-60 bg-[#071A3C] text-white flex flex-col justify-between transform -translate-x-full transition-transform duration-200 ease-in-out lg:translate-x-0 lg:static lg:shrink-0">
        <div>
            <div class="px-6 pt-6 pb-5">
                <div class="flex items-center justify-between">
                    <div>
                        <div class="text-lg font-bold tracking-tight">SIM-STOK</div>
                        <div class="text-xs text-slate-400 mt-0.5">{{ $user->label_peran }}</div>
                    </div>
                    <button type="button"
                            class="lg:hidden text-slate-300 hover:text-white p-1"
                            onclick="toggleSidebar(false)"
                            aria-label="Tutup menu">
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M6 18L18 6M6 6l12 12" />
                        </svg>
                    </button>
                </div>
            </div>

            <nav class="px-3 space-y-1">
                @foreach($menuItems as $item)
                    @php $isActive = request()->routeIs($item['active']); @endphp
                    <a href="{{ route($item['route']) }}"
                       class="flex items-center justify-between rounded-xl px-4 py-2.5 text-sm font-medium transition-all duration-150 {{ $isActive ? 'bg-[#1A66FF] text-white shadow-xs' : 'text-slate-200 hover:bg-white/10 hover:text-white hover:translate-x-0.5' }}">
                        <span>{{ $item['label'] }}</span>
                        @if($item['label'] === 'Notifikasi' && $unreadNotifCount > 0)
                            <span class="ml-2 inline-flex items-center justify-center min-w-[20px] h-5 px-1.5 rounded-full text-[11px] font-bold {{ $isActive ? 'bg-white text-[#1A66FF]' : 'bg-[#1A66FF] text-white' }}">
                                {{ $unreadNotifCount }}
                            </span>
                        @endif
                    </a>
                @endforeach
            </nav>
        </div>

        <div class="px-3 pb-6 pt-4">
            <form method="POST" action="{{ route('logout') }}">
                @csrf
                <button type="submit"
                        class="w-full text-left rounded-xl px-4 py-2.5 text-sm font-medium text-slate-300 hover:bg-white/10 hover:text-white transition cursor-pointer">
                    Keluar
                </button>
            </form>
        </div>
    </aside>

    {{-- Main Wrapper --}}
    <div class="flex-1 flex flex-col min-w-0">
        {{-- Topbar --}}
        <header class="h-14 bg-white border-b border-slate-200/80 px-4 sm:px-7 flex items-center justify-between">
            <div class="flex items-center gap-3">
                <button type="button"
                        class="lg:hidden inline-flex items-center justify-center rounded-lg p-2 text-slate-600 hover:bg-slate-100"
                        onclick="toggleSidebar(true)"
                        aria-label="Buka menu">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M4 6h16M4 12h16M4 18h16" />
                    </svg>
                </button>
                <span class="lg:hidden text-sm font-semibold text-slate-800">SIM-STOK</span>
            </div>

            <div class="flex items-center gap-3.5">
                @if($punyaNotif)
                    @php $notifRoute = $user->peran . '.notifikasi.index'; @endphp
                    <a href="{{ route($notifRoute) }}"
                       aria-label="Notifikasi"
                       class="relative p-2 rounded-xl text-slate-500 hover:bg-slate-100 hover:text-slate-800 transition">
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" stroke-width="1.9" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M15 17h5l-1.405-1.405A2.032 2.032 0 0118 14.158V11a6.002 6.002 0 00-4-5.659V5a2 2 0 10-4 0v.341C7.67 6.165 6 8.388 6 11v3.159c0 .538-.214 1.055-.595 1.436L4 17h5m6 0v1a3 3 0 11-6 0v-1m6 0H9" />
                        </svg>
                        @if($unreadNotifCount > 0)
                            <span class="absolute top-1.5 right-1.5 flex h-2.5 w-2.5">
                                <span class="animate-ping absolute inline-flex h-full w-full rounded-full bg-red-400 opacity-75"></span>
                                <span class="relative inline-flex rounded-full h-2.5 w-2.5 bg-red-500"></span>
                            </span>
                        @endif
                    </a>
                @endif
                <div class="text-right leading-tight">
                    <div class="text-xs sm:text-sm font-semibold text-slate-800">{{ $user->nama }}</div>
                    <div class="text-[11px] text-slate-500 hidden sm:block">{{ $user->label_peran }}</div>
                </div>
                <div class="w-8 h-8 rounded-full bg-[#1A66FF] text-white flex items-center justify-center text-xs font-bold shadow-xs">
                    {{ $user->inisial }}
                </div>
            </div>
        </header>

        {{-- Page Content --}}
        <main class="flex-1 p-5 sm:p-7 sim-fade-in">
            @if(session('success'))
                <div data-flash-alert class="sim-fade-in mb-5 rounded-xl border border-emerald-200 bg-emerald-50 px-4 py-3 text-sm text-emerald-800 flex items-center justify-between gap-3 transition-opacity duration-300">
                    <span>{{ session('success') }}</span>
                    <button type="button" onclick="this.parentElement.remove()" class="text-emerald-600 hover:text-emerald-900 text-xs font-bold cursor-pointer">&times;</button>
                </div>
            @endif

            @if(session('error'))
                <div data-flash-alert class="sim-fade-in mb-5 rounded-xl border border-red-200 bg-red-50 px-4 py-3 text-sm text-red-700 flex items-center justify-between gap-3 transition-opacity duration-300">
                    <span>{{ session('error') }}</span>
                    <button type="button" onclick="this.parentElement.remove()" class="text-red-600 hover:text-red-900 text-xs font-bold cursor-pointer">&times;</button>
                </div>
            @endif

            @yield('content')
        </main>
    </div>
</div>

<script>
    function toggleSidebar(open) {
        const sidebar = document.getElementById('app-sidebar');
        const backdrop = document.getElementById('sidebar-backdrop');
        if (!sidebar || !backdrop) return;
        sidebar.classList.toggle('-translate-x-full', !open);
        backdrop.classList.toggle('hidden', !open);
    }

    document.addEventListener('DOMContentLoaded', () => {
        document.querySelectorAll('[data-flash-alert]').forEach((el) => {
            setTimeout(() => {
                el.style.opacity = '0';
                setTimeout(() => el.remove(), 300);
            }, 5000);
        });
    });
</script>
@stack('scripts')
</body>
</html>

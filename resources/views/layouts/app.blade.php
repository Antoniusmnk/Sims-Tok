@php
    $user = auth()->user();
    $menuItems = \App\Support\SidebarMenu::forUser($user);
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
                       class="block rounded-xl px-4 py-2.5 text-sm font-medium transition {{ $isActive ? 'bg-[#1A66FF] text-white shadow-xs' : 'text-slate-200 hover:bg-white/10 hover:text-white' }}">
                        {{ $item['label'] }}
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

            <div class="flex items-center gap-3">
                <div class="text-right leading-tight">
                    <div class="text-xs sm:text-sm font-semibold text-slate-800">{{ $user->nama }}</div>
                    <div class="text-[11px] text-slate-500 hidden sm:block">{{ $user->label_peran }}</div>
                </div>
                <div class="w-8 h-8 rounded-full bg-[#1A66FF] text-white flex items-center justify-center text-xs font-bold">
                    {{ $user->inisial }}
                </div>
            </div>
        </header>

        {{-- Page Content --}}
        <main class="flex-1 p-5 sm:p-7">
            @if(session('success'))
                <div class="mb-5 rounded-xl border border-emerald-200 bg-emerald-50 px-4 py-3 text-sm text-emerald-800">
                    {{ session('success') }}
                </div>
            @endif

            @if(session('error'))
                <div class="mb-5 rounded-xl border border-red-200 bg-red-50 px-4 py-3 text-sm text-red-700">
                    {{ session('error') }}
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
</script>
@stack('scripts')
</body>
</html>

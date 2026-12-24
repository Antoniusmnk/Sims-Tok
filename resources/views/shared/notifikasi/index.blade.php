@extends('layouts.app')

@section('title', 'Notifikasi — SIM-STOK')

@section('content')
<div class="mb-6 flex flex-col sm:flex-row sm:items-center sm:justify-between gap-3">
    <div>
        <h1 class="text-2xl font-bold text-slate-900">Notifikasi</h1>
        <p class="text-sm text-slate-500 mt-1">Peringatan stok dan perubahan status permintaan.</p>
    </div>

    @if($notifikasiList->where('dibaca', false)->isNotEmpty())
        <form method="POST" action="{{ route($routePrefix . '.notifikasi.read-all') }}">
            @csrf
            <button type="submit"
                    class="rounded-xl border border-slate-200 bg-white px-4 py-2 text-xs sm:text-sm font-semibold text-[#1A66FF] hover:bg-blue-50 transition cursor-pointer">
                Tandai semua dibaca
            </button>
        </form>
    @endif
</div>

<div class="bg-white rounded-2xl border border-slate-200/80 divide-y divide-slate-100 overflow-hidden shadow-[0_1px_2px_rgba(15,23,42,0.03)]">
    @forelse($notifikasiList as $notif)
        @php
            $judul = match ($notif->jenis) {
                'stok_kritis' => 'Stok kritis',
                'stok_menipis' => 'Stok menipis',
                'permintaan_baru' => 'Permintaan baru',
                'permintaan_disetujui' => 'Permintaan disetujui',
                'permintaan_ditolak' => 'Permintaan ditolak',
                'permintaan_selesai' => 'Permintaan selesai',
                'stok_tidak_cukup' => 'Stok tidak cukup',
                default => ucfirst(str_replace('_', ' ', $notif->jenis)),
            };
        @endphp
        <div class="px-5 py-4 flex items-start justify-between gap-4 {{ $notif->dibaca ? 'bg-white' : 'bg-blue-50/30' }}">
            <div class="flex items-start gap-3.5">
                <span class="mt-1.5 w-2.5 h-2.5 rounded-full shrink-0 {{ $notif->dibaca ? 'bg-slate-300' : 'bg-[#1A66FF]' }}"></span>
                <div>
                    <div class="text-sm font-bold text-slate-900">{{ $judul }}</div>
                    <p class="text-sm text-slate-600 mt-0.5">{{ $notif->pesan }}</p>
                </div>
            </div>

            <div class="flex items-center gap-3 shrink-0">
                <span class="text-xs text-slate-400 whitespace-nowrap">
                    {{ \App\Support\FormatHelper::waktu($notif->waktu) }}
                </span>
                @if(! $notif->dibaca)
                    <form method="POST" action="{{ route($routePrefix . '.notifikasi.read', $notif) }}">
                        @csrf
                        @method('PATCH')
                        <button type="submit" class="text-xs font-semibold text-[#1A66FF] hover:underline cursor-pointer">
                            Tandai dibaca
                        </button>
                    </form>
                @endif
            </div>
        </div>
    @empty
        <div class="px-5 py-10 text-center text-sm text-slate-400">
            Belum ada notifikasi.
        </div>
    @endforelse
</div>
@endsection

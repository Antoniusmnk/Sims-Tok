@extends('layouts.app')

@section('title', 'Daftar Barang Masuk — SIM-STOK')

@section('content')
<div class="mb-6">
    <h1 class="text-2xl font-bold text-slate-900">Daftar Barang Masuk</h1>
    <p class="text-sm text-slate-500 mt-1">Penerimaan material dari pemasok berdasarkan surat jalan.</p>
</div>

<div id="offline-pending-banner" class="hidden mb-5 rounded-xl border border-amber-200 bg-amber-50 px-4 py-3 text-sm text-amber-900 flex flex-col sm:flex-row sm:items-center sm:justify-between gap-3">
    <div>
        <strong>Ada <span id="offline-pending-count">0</span> transaksi tersimpan di perangkat.</strong>
        <span class="text-xs block sm:inline sm:ml-1">Klik sinkronkan saat koneksi internet tersedia.</span>
    </div>
    <button type="button"
            onclick="sinkronkanDataOffline()"
            class="rounded-xl bg-[#1A66FF] px-4 py-2 text-xs font-semibold text-white hover:bg-[#1455DB] transition cursor-pointer shrink-0">
        Sinkronkan Sekarang
    </button>
</div>

<div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-3 mb-5">
    <form method="GET" action="{{ route('logistik.barang-masuk.index') }}" class="w-full sm:max-w-xs">
        <input type="text"
               name="q"
               value="{{ $search }}"
               placeholder="Cari data..."
               class="w-full rounded-xl border border-slate-200 bg-white px-4 py-2.5 text-sm text-slate-800 placeholder-slate-400 focus:border-[#1A66FF] focus:outline-none focus:ring-2 focus:ring-[#1A66FF]/20">
    </form>

    <a href="{{ route('logistik.barang-masuk.create') }}"
       class="inline-flex items-center justify-center rounded-xl bg-[#1A66FF] px-5 py-2.5 text-sm font-semibold text-white hover:bg-[#1455DB] transition shrink-0">
        + Input Barang Masuk
    </a>
</div>

<div class="bg-white rounded-2xl border border-slate-200/80 overflow-hidden shadow-[0_1px_2px_rgba(15,23,42,0.03)]">
    <div class="overflow-x-auto">
        <table class="w-full text-left border-collapse">
            <thead>
                <tr class="bg-[#DCE8FF] text-[#1E40AF] text-xs font-semibold">
                    <th class="px-5 py-3.5">No. Surat Jalan</th>
                    <th class="px-5 py-3.5">Pemasok</th>
                    <th class="px-5 py-3.5">Material</th>
                    <th class="px-5 py-3.5">Jumlah</th>
                    <th class="px-5 py-3.5">Tanggal</th>
                    <th class="px-5 py-3.5">Total (Rp)</th>
                    <th class="px-5 py-3.5">Kondisi</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-slate-100 text-sm">
                @forelse($barangMasukList as $bm)
                    <tr class="hover:bg-slate-50/70">
                        <td class="px-5 py-3.5 font-medium text-slate-800 whitespace-nowrap">
                            {{ $bm->no_surat_jalan }}
                            @if($bm->is_offline_sync)
                                <span class="ml-1 text-[10px] rounded bg-slate-100 px-1.5 py-0.5 text-slate-500">Sync</span>
                            @endif
                        </td>
                        <td class="px-5 py-3.5 text-slate-700">{{ $bm->pemasok?->nama ?? '-' }}</td>
                        <td class="px-5 py-3.5 text-slate-800">{{ $bm->material?->nama ?? '-' }}</td>
                        <td class="px-5 py-3.5 text-slate-700 whitespace-nowrap">
                            {{ \App\Support\FormatHelper::angka($bm->jumlah) }} {{ $bm->material?->satuan }}
                        </td>
                        <td class="px-5 py-3.5 text-slate-700 whitespace-nowrap">
                            {{ \App\Support\FormatHelper::tanggal($bm->tanggal) }}
                        </td>
                        <td class="px-5 py-3.5 text-slate-700 whitespace-nowrap">
                            {{ number_format($bm->total_nilai, 0, ',', '.') }}
                        </td>
                        <td class="px-5 py-3.5">
                            <x-status-badge :status="$bm->kondisi" />
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="7" class="px-5 py-8 text-center text-sm text-slate-400">
                            Belum ada transaksi barang masuk.
                        </td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>

<div class="mt-5 rounded-xl border border-amber-200 bg-amber-50/70 px-5 py-3.5 text-xs sm:text-sm font-semibold text-slate-800">
    Barang rusak atau tidak sesuai ditolak dan diretur. Barang retur tidak menambah stok.
</div>
@endsection

@push('scripts')
<script>
    const OFFLINE_KEY = 'simstok_offline_barang_masuk';

    function ambilAntreanOffline() {
        try {
            return JSON.parse(localStorage.getItem(OFFLINE_KEY) || '[]');
        } catch {
            return [];
        }
    }

    function perbaruiBannerOffline() {
        const items = ambilAntreanOffline();
        const banner = document.getElementById('offline-pending-banner');
        const countEl = document.getElementById('offline-pending-count');
        if (!banner || !countEl) return;

        if (items.length > 0) {
            countEl.textContent = items.length;
            banner.classList.remove('hidden');
        } else {
            banner.classList.add('hidden');
        }
    }

    async function sinkronkanDataOffline() {
        const items = ambilAntreanOffline();
        if (!items.length || !navigator.onLine) return;

        const token = document.querySelector('meta[name="csrf-token"]').getAttribute('content');
        const res = await fetch('{{ route("logistik.barang-masuk.sync-offline") }}', {
            method: 'POST',
            headers: {
                'Content-Type': 'application/json',
                'X-CSRF-TOKEN': token,
                'Accept': 'application/json',
            },
            body: JSON.stringify({ entries: items }),
        });

        if (res.ok) {
            localStorage.removeItem(OFFLINE_KEY);
            window.location.reload();
        }
    }

    document.addEventListener('DOMContentLoaded', () => {
        perbaruiBannerOffline();
        if (navigator.onLine && ambilAntreanOffline().length > 0) {
            sinkronkanDataOffline();
        }
    });

    window.addEventListener('online', () => {
        sinkronkanDataOffline();
    });
</script>
@endpush

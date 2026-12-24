@extends('layouts.app')

@section('title', 'Daftar Barang Keluar — SIM-STOK')

@section('content')
<div class="mb-6">
    <h1 class="text-2xl font-bold text-slate-900">Daftar Barang Keluar</h1>
    <p class="text-sm text-slate-500 mt-1">Pengeluaran berdasarkan permintaan yang disetujui.</p>
</div>

<div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-3 mb-5">
    <form method="GET" action="{{ route('logistik.barang-keluar.index') }}" class="w-full sm:max-w-xs">
        <input type="text"
               name="q"
               value="{{ $search }}"
               placeholder="Cari data..."
               class="w-full rounded-xl border border-slate-200 bg-white px-4 py-2.5 text-sm text-slate-800 placeholder-slate-400 focus:border-[#1A66FF] focus:outline-none focus:ring-2 focus:ring-[#1A66FF]/20">
    </form>

    <a href="{{ route('logistik.barang-keluar.create') }}"
       class="inline-flex items-center justify-center rounded-xl bg-[#1A66FF] px-5 py-2.5 text-sm font-semibold text-white hover:bg-[#1455DB] transition shrink-0">
        + Buat Barang Keluar
    </a>
</div>

<div class="bg-white rounded-2xl border border-slate-200/80 overflow-hidden shadow-[0_1px_2px_rgba(15,23,42,0.03)]">
    <div class="overflow-x-auto">
        <table class="w-full text-left border-collapse">
            <thead>
                <tr class="bg-[#DCE8FF] text-[#1E40AF] text-xs font-semibold">
                    <th class="px-5 py-3.5">Kode</th>
                    <th class="px-5 py-3.5">Permintaan</th>
                    <th class="px-5 py-3.5">Material</th>
                    <th class="px-5 py-3.5">Jumlah</th>
                    <th class="px-5 py-3.5">Tujuan</th>
                    <th class="px-5 py-3.5">Nilai (Rp)</th>
                    <th class="px-5 py-3.5">Status</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-slate-100 text-sm">
                @forelse($barangKeluarList as $bk)
                    @php
                        $count = $bk->detail->count();
                        $first = $bk->detail->first();
                        $materialLabel = $first?->material?->nama ?? '-';
                        if ($count > 1) {
                            $materialLabel .= ' +' . ($count - 1) . ' lainnya';
                        }
                        $jumlahLabel = $count > 1
                            ? $count . ' item'
                            : ($first
                                ? \App\Support\FormatHelper::angka($first->jumlah) . ' ' . ($first->material?->satuan ?? '')
                                : '-');
                        $totalNilai = $bk->detail->sum(fn ($d) => (float) $d->jumlah * (float) $d->harga_satuan);
                    @endphp
                    <tr class="hover:bg-slate-50/70">
                        <td class="px-5 py-3.5 font-medium text-slate-800 whitespace-nowrap">{{ $bk->kode }}</td>
                        <td class="px-5 py-3.5 text-slate-700 whitespace-nowrap">{{ $bk->permintaan?->kode ?? '-' }}</td>
                        <td class="px-5 py-3.5 text-slate-800">{{ $materialLabel }}</td>
                        <td class="px-5 py-3.5 text-slate-700 whitespace-nowrap">{{ $jumlahLabel }}</td>
                        <td class="px-5 py-3.5 text-slate-700">{{ $bk->permintaan?->proyek?->nama ?? '-' }}</td>
                        <td class="px-5 py-3.5 text-slate-700 whitespace-nowrap">{{ number_format($totalNilai, 0, ',', '.') }}</td>
                        <td class="px-5 py-3.5"><x-status-badge status="Selesai" /></td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="7" class="px-5 py-8 text-center text-sm text-slate-400">
                            Belum ada transaksi barang keluar.
                        </td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>
@endsection

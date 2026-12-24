@extends('layouts.app')

@section('title', 'Dashboard Mandor — SIM-STOK')

@section('content')
<div class="mb-6">
    <h1 class="text-2xl font-bold text-slate-900">Dashboard</h1>
    <p class="text-sm text-slate-500 mt-1">Status permintaan material Anda.</p>
</div>

<div class="grid grid-cols-1 sm:grid-cols-2 xl:grid-cols-4 gap-4 mb-7 sim-stagger">
    <x-stat-card label="Permintaan Saya" :value="$stats['totalPermintaan']" />
    <x-stat-card label="Menunggu" :value="$stats['menunggu']" tone="amber" />
    <x-stat-card label="Selesai" :value="$stats['selesai']" tone="green" />
    <x-stat-card label="Notifikasi" :value="$stats['notifikasi']" />
</div>

<section>
    <h2 class="text-base font-bold text-slate-900 mb-3">Permintaan terbaru</h2>
    <div class="bg-white rounded-2xl border border-slate-200/80 overflow-hidden shadow-[0_1px_2px_rgba(15,23,42,0.03)]">
        <div class="overflow-x-auto">
            <table class="w-full text-left border-collapse">
                <thead>
                    <tr class="bg-[#DCE8FF] text-[#1E40AF] text-xs font-semibold">
                        <th class="px-5 py-3.5">Kode</th>
                        <th class="px-5 py-3.5">Peminta</th>
                        <th class="px-5 py-3.5">Proyek</th>
                        <th class="px-5 py-3.5">Material</th>
                        <th class="px-5 py-3.5">Jumlah</th>
                        <th class="px-5 py-3.5">Status</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-100 text-sm">
                    @forelse($permintaanTerbaru as $prm)
                        @php
                            $itemCount = $prm->detail->count();
                            $firstDetail = $prm->detail->first();
                            $materialLabel = $firstDetail?->material?->nama ?? '-';
                            if ($itemCount > 1) {
                                $materialLabel .= ' +' . ($itemCount - 1) . ' lainnya';
                            }
                            $jumlahLabel = $itemCount > 1
                                ? $itemCount . ' item'
                                : ($firstDetail
                                    ? \App\Support\FormatHelper::angka($firstDetail->jumlah_diminta) . ' ' . ($firstDetail->material?->satuan ?? '')
                                    : '-');
                        @endphp
                        <tr class="hover:bg-slate-50/70">
                            <td class="px-5 py-3.5 font-medium text-slate-800">{{ $prm->kode }}</td>
                            <td class="px-5 py-3.5 text-slate-700">{{ $prm->mandor?->nama ?? '-' }}</td>
                            <td class="px-5 py-3.5 text-slate-700">{{ $prm->proyek?->nama ?? '-' }}</td>
                            <td class="px-5 py-3.5 text-slate-700">{{ $materialLabel }}</td>
                            <td class="px-5 py-3.5 text-slate-700">{{ $jumlahLabel }}</td>
                            <td class="px-5 py-3.5">
                                <x-status-badge :status="$prm->status" />
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="6" class="px-5 py-8 text-center text-sm text-slate-400">
                                Belum ada permintaan material.
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
</section>
@endsection

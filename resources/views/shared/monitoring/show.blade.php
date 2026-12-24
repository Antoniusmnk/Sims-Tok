@extends('layouts.app')

@section('title', 'Detail Monitoring Stok - ' . $material->nama . ' — SIM-STOK')

@section('content')
<div class="mb-6 flex flex-col sm:flex-row sm:items-center sm:justify-between gap-3">
    <div>
        <h1 class="text-2xl font-bold text-slate-900">Detail Monitoring Stok - {{ $material->nama }}</h1>
        <p class="text-sm text-slate-500 mt-1">Posisi stok terhadap batas minimum.</p>
    </div>

    <a href="{{ route($routePrefix . '.monitoring.index') }}"
       class="rounded-xl bg-slate-100 px-4 py-2 text-sm font-semibold text-slate-700 hover:bg-slate-200 transition self-start sm:self-auto">
        Kembali
    </a>
</div>

@php
    $statusTone = match ($material->status) {
        'Kritis' => 'red',
        'Menipis' => 'amber',
        default => 'green',
    };
    $barColor = match ($material->status) {
        'Kritis' => 'bg-red-500',
        'Menipis' => 'bg-amber-500',
        default => 'bg-emerald-500',
    };
    $barWidth = min(100, max(4, $persenMinimum));
    $keterangan = match ($material->status) {
        'Kritis' => 'Stok di bawah 50% minimum. Segera lakukan pemesanan.',
        'Menipis' => 'Stok berada di batas menipis. Pertimbangkan pemesanan ulang.',
        default => 'Stok dalam kondisi aman di atas batas minimum.',
    };
@endphp

<div class="grid grid-cols-1 sm:grid-cols-2 xl:grid-cols-4 gap-4 mb-6 sim-stagger">
    <x-stat-card label="Stok Saat Ini" :value="\App\Support\FormatHelper::angka($material->stok_saat_ini) . ' ' . $material->satuan" />
    <x-stat-card label="Stok Minimum" :value="\App\Support\FormatHelper::angka($material->stok_minimum) . ' ' . $material->satuan" />
    <x-stat-card label="Persen dari Minimum" :value="number_format($persenMinimum, 1, ',', '.') . '%'" />
    <x-stat-card label="Status" :value="$material->status" :tone="$statusTone" />
</div>

<div class="bg-white rounded-2xl border border-slate-200/80 p-5 sm:p-6 mb-6 shadow-[0_1px_2px_rgba(15,23,42,0.03)]">
    <div class="text-sm font-bold text-slate-900 mb-3">{{ $material->nama }}</div>
    <div class="w-full h-3 rounded-full bg-slate-200 overflow-hidden">
        <div id="stok-progress-bar" class="h-full rounded-full {{ $barColor }} transition-all duration-700 ease-out" style="width: 0%" data-target-width="{{ $barWidth }}%"></div>
    </div>
    <p class="mt-2.5 text-xs text-slate-600">{{ $keterangan }}</p>
</div>
@push('scripts')
<script>
    document.addEventListener('DOMContentLoaded', () => {
        const bar = document.getElementById('stok-progress-bar');
        if (bar) {
            requestAnimationFrame(() => {
                bar.style.width = bar.dataset.targetWidth || '0%';
            });
        }
    });
</script>
@endpush

<div class="bg-white rounded-2xl border border-slate-200/80 overflow-hidden shadow-[0_1px_2px_rgba(15,23,42,0.03)]">
    <div class="overflow-x-auto">
        <table class="w-full text-left border-collapse">
            <thead>
                <tr class="bg-[#DCE8FF] text-[#1E40AF] text-xs font-semibold">
                    <th class="px-5 py-3.5">Tanggal</th>
                    <th class="px-5 py-3.5">Jenis</th>
                    <th class="px-5 py-3.5">Referensi</th>
                    <th class="px-5 py-3.5">Jumlah</th>
                    <th class="px-5 py-3.5">Nilai (Rp)</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-slate-100 text-sm">
                @forelse($riwayat as $mutasi)
                    @php
                        $prefix = match ($mutasi->jenis) {
                            'Masuk' => '+',
                            'Keluar' => '-',
                            default => ((float) $mutasi->jumlah >= 0 ? '+' : ''),
                        };
                    @endphp
                    <tr class="hover:bg-slate-50/70">
                        <td class="px-5 py-3.5 text-slate-700 whitespace-nowrap">{{ \App\Support\FormatHelper::tanggal($mutasi->tanggal) }}</td>
                        <td class="px-5 py-3.5 text-slate-800">{{ $mutasi->jenis }}</td>
                        <td class="px-5 py-3.5 font-medium text-slate-800">{{ $mutasi->referensi }}</td>
                        <td class="px-5 py-3.5 text-slate-800">{{ $prefix }}{{ \App\Support\FormatHelper::angka($mutasi->jumlah) }} {{ $material->satuan }}</td>
                        <td class="px-5 py-3.5 text-slate-700">{{ number_format((float) $mutasi->nilai, 0, ',', '.') }}</td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="5" class="px-5 py-8 text-center text-sm text-slate-400">
                            Belum ada riwayat mutasi untuk material ini.
                        </td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>
@endsection

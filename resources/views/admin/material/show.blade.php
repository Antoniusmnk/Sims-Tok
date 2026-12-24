@extends('layouts.app')

@section('title', 'Detail Material - ' . $material->nama . ' — SIM-STOK')

@section('content')
<div class="mb-6 flex flex-col sm:flex-row sm:items-center sm:justify-between gap-3">
    <div>
        <h1 class="text-2xl font-bold text-slate-900">Detail Material - {{ $material->nama }}</h1>
        <p class="text-sm text-slate-500 mt-1">Identitas, posisi stok, dan riwayat pergerakan.</p>
    </div>
    <div class="flex items-center gap-2">
        <a href="{{ route('admin.material.edit', $material) }}"
           class="rounded-xl border border-slate-200 bg-white px-4 py-2 text-sm font-semibold text-slate-700 hover:bg-slate-50 transition">
            Edit Material
        </a>
        <a href="{{ route('admin.material.index') }}"
           class="rounded-xl bg-slate-100 px-4 py-2 text-sm font-semibold text-slate-700 hover:bg-slate-200 transition">
            Kembali
        </a>
    </div>
</div>

<div class="grid grid-cols-1 sm:grid-cols-2 xl:grid-cols-4 gap-4 mb-7 sim-stagger">
    <x-stat-card label="Kode" :value="$material->kode" />
    <x-stat-card label="Stok Saat Ini" :value="\App\Support\FormatHelper::angka($material->stok_saat_ini) . ' ' . $material->satuan" />
    <x-stat-card label="Stok Minimum" :value="\App\Support\FormatHelper::angka($material->stok_minimum) . ' ' . $material->satuan" />
    <x-stat-card :label="'Harga per ' . ucfirst($material->satuan)" :value="\App\Support\FormatHelper::rupiah($material->harga_satuan)" />
</div>

<section>
    <h2 class="text-base font-bold text-slate-900 mb-3">Riwayat pergerakan</h2>
    <div class="bg-white rounded-2xl border border-slate-200/80 overflow-hidden shadow-[0_1px_2px_rgba(15,23,42,0.03)]">
        <div class="overflow-x-auto">
            <table class="w-full text-left border-collapse">
                <thead>
                    <tr class="bg-[#DCE8FF] text-[#1E40AF] text-xs font-semibold">
                        <th class="px-5 py-3.5">Tanggal</th>
                        <th class="px-5 py-3.5">Jenis</th>
                        <th class="px-5 py-3.5">Referensi</th>
                        <th class="px-5 py-3.5">Jumlah</th>
                        <th class="px-5 py-3.5">Status Arsip</th>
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
                            <td class="px-5 py-3.5 text-slate-700 whitespace-nowrap">
                                {{ \App\Support\FormatHelper::tanggal($mutasi->tanggal) }}
                            </td>
                            <td class="px-5 py-3.5 text-slate-800">{{ $mutasi->jenis }}</td>
                            <td class="px-5 py-3.5 font-medium text-slate-800">{{ $mutasi->referensi }}</td>
                            <td class="px-5 py-3.5 text-slate-800">
                                {{ $prefix }}{{ \App\Support\FormatHelper::angka($mutasi->jumlah) }} {{ $material->satuan }}
                            </td>
                            <td class="px-5 py-3.5">
                                <x-status-badge :status="$mutasi->terkunci ? 'Terkunci' : 'Terbuka'" />
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="5" class="px-5 py-8 text-center text-sm text-slate-400">
                                Belum ada riwayat pergerakan stok untuk material ini.
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
</section>
@endsection

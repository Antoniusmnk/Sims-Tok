@extends('layouts.app')

@section('title', 'Dashboard Administrator — SIM-STOK')

@section('content')
<div class="mb-6">
    <h1 class="text-2xl font-bold text-slate-900">Dashboard</h1>
    <p class="text-sm text-slate-500 mt-1">Ringkasan data master dan aktivitas sistem.</p>
</div>

<div class="grid grid-cols-1 sm:grid-cols-2 xl:grid-cols-4 gap-4 mb-7 sim-stagger">
    <x-stat-card label="Jenis Material" :value="$stats['totalMaterial']" />
    <x-stat-card label="Pengguna Aktif" :value="$stats['penggunaAktif']" />
    <x-stat-card label="Pemasok Aktif" :value="$stats['pemasokAktif']" />
    <x-stat-card label="Proyek / Gudang" :value="$stats['proyekGudang']" />
</div>

<section>
    <h2 class="text-base font-bold text-slate-900 mb-3">Aktivitas terbaru</h2>
    <div class="bg-white rounded-2xl border border-slate-200/80 overflow-hidden shadow-[0_1px_2px_rgba(15,23,42,0.03)]">
        <div class="overflow-x-auto">
            <table class="w-full text-left border-collapse">
                <thead>
                    <tr class="bg-[#DCE8FF] text-[#1E40AF] text-xs font-semibold">
                        <th class="px-5 py-3.5">Waktu</th>
                        <th class="px-5 py-3.5">Pengguna</th>
                        <th class="px-5 py-3.5">Aktivitas</th>
                        <th class="px-5 py-3.5">Data</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-100 text-sm">
                    @forelse($aktivitasTerbaru as $log)
                        <tr class="hover:bg-slate-50/70">
                            <td class="px-5 py-3.5 text-slate-700 whitespace-nowrap">
                                {{ \App\Support\FormatHelper::waktu($log->waktu) }}
                            </td>
                            <td class="px-5 py-3.5 text-slate-800">
                                {{ $log->pengguna?->label_peran ?? '-' }}
                            </td>
                            <td class="px-5 py-3.5 text-slate-700">{{ $log->aktivitas }}</td>
                            <td class="px-5 py-3.5 font-medium text-slate-800">{{ $log->data_ref ?? '-' }}</td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="4" class="px-5 py-8 text-center text-sm text-slate-400">
                                Belum ada aktivitas tercatat.
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
</section>
@endsection

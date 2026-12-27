@extends('layouts.app')

@php
    $judulTab = match ($tab) {
        'mutasi' => ['Laporan Mutasi Barang', 'Riwayat barang masuk, keluar, dan penyesuaian.'],
        'pemakaian' => ['Laporan Pemakaian Material', 'Total pemakaian dan biaya per proyek.'],
        default => ['Laporan Stok Material', 'Stok awal, mutasi, stok akhir, dan nilainya.'],
    };
@endphp

@section('title', $judulTab[0] . ' — SIM-STOK')

@section('content')
<div class="mb-5">
    <h1 class="text-2xl font-bold text-slate-900">{{ $judulTab[0] }}</h1>
    <p class="text-sm text-slate-500 mt-1">{{ $judulTab[1] }}</p>
</div>

{{-- Tab navigasi 3 jenis laporan --}}
<div class="flex flex-wrap gap-2 mb-5">
    @foreach(['stok' => 'Stok Material', 'mutasi' => 'Mutasi Barang', 'pemakaian' => 'Pemakaian Material'] as $key => $label)
        <a href="{{ route($routePrefix . '.laporan.index', ['tab' => $key, 'dari' => $dari, 'sampai' => $sampai, 'id_material' => $idMaterial]) }}"
           class="rounded-xl px-4 py-2 text-sm font-semibold transition {{ $tab === $key ? 'bg-[#1A66FF] text-white' : 'bg-white border border-slate-200 text-slate-700 hover:bg-slate-50' }}">
            {{ $label }}
        </a>
    @endforeach
</div>

<div class="bg-white rounded-2xl border border-slate-200/80 p-5 mb-5 shadow-[0_1px_2px_rgba(15,23,42,0.03)]">
    <form method="GET" action="{{ route($routePrefix . '.laporan.index') }}" class="flex flex-col lg:flex-row lg:items-end justify-between gap-4">
        <input type="hidden" name="tab" value="{{ $tab }}">
        <div class="grid grid-cols-1 sm:grid-cols-3 gap-4 flex-1">
            <div>
                <label for="dari" class="block text-xs font-semibold text-slate-700 mb-1.5">Dari Tanggal</label>
                <input id="dari" name="dari" type="date" value="{{ $dari }}"
                       class="w-full rounded-xl border border-slate-300 px-3.5 py-2 text-sm text-slate-800 focus:border-[#1A66FF] focus:outline-none">
            </div>

            <div>
                <label for="sampai" class="block text-xs font-semibold text-slate-700 mb-1.5">Sampai Tanggal</label>
                <input id="sampai" name="sampai" type="date" value="{{ $sampai }}"
                       class="w-full rounded-xl border border-slate-300 px-3.5 py-2 text-sm text-slate-800 focus:border-[#1A66FF] focus:outline-none">
            </div>

            <div>
                <label for="id_material" class="block text-xs font-semibold text-slate-700 mb-1.5">Material</label>
                <select id="id_material" name="id_material"
                        class="w-full rounded-xl border border-slate-300 bg-white px-3.5 py-2 text-sm text-slate-800 focus:border-[#1A66FF] focus:outline-none">
                    <option value="">Semua material</option>
                    @foreach($materials as $mat)
                        <option value="{{ $mat->id_material }}" @selected((string) $idMaterial === (string) $mat->id_material)>
                            {{ $mat->nama }}
                        </option>
                    @endforeach
                </select>
            </div>
        </div>

        <div class="flex items-center gap-2.5 shrink-0">
            <button type="submit"
                    class="rounded-xl border border-slate-300 bg-white px-4 py-2 text-sm font-semibold text-slate-700 hover:bg-slate-50 transition cursor-pointer">
                Terapkan
            </button>
            <a href="{{ route($routePrefix . '.laporan.pdf', ['tab' => $tab, 'dari' => $dari, 'sampai' => $sampai, 'id_material' => $idMaterial]) }}"
               class="inline-flex items-center rounded-xl bg-[#1A66FF] px-5 py-2 text-sm font-semibold text-white hover:bg-[#1455DB] transition">
                Unduh PDF
            </a>
        </div>
    </form>
</div>

<div class="bg-white rounded-2xl border border-slate-200/80 overflow-hidden shadow-[0_1px_2px_rgba(15,23,42,0.03)]">
    <div class="overflow-x-auto">
        @if($tab === 'stok')
            <table class="w-full text-left border-collapse">
                <thead>
                    <tr class="bg-[#DCE8FF] text-[#1E40AF] text-xs font-semibold">
                        <th class="px-5 py-3.5">Material</th>
                        <th class="px-5 py-3.5">Satuan</th>
                        <th class="px-5 py-3.5">Stok Awal</th>
                        <th class="px-5 py-3.5">Masuk</th>
                        <th class="px-5 py-3.5">Keluar</th>
                        <th class="px-5 py-3.5">Penyesuaian</th>
                        <th class="px-5 py-3.5">Stok Akhir</th>
                        <th class="px-5 py-3.5">Nilai (Rp)</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-100 text-sm">
                    @forelse($rows as $row)
                        @php
                            $penyesuaianPrefix = $row['penyesuaian'] > 0 ? '+' : '';
                        @endphp
                        <tr class="hover:bg-slate-50/70">
                            <td class="px-5 py-3.5 font-medium text-slate-800">{{ $row['material'] }}</td>
                            <td class="px-5 py-3.5 text-slate-700">{{ $row['satuan'] }}</td>
                            <td class="px-5 py-3.5 text-slate-700">{{ \App\Support\FormatHelper::angka($row['stok_awal']) }}</td>
                            <td class="px-5 py-3.5 text-slate-700">{{ \App\Support\FormatHelper::angka($row['masuk']) }}</td>
                            <td class="px-5 py-3.5 text-slate-700">{{ \App\Support\FormatHelper::angka($row['keluar']) }}</td>
                            <td class="px-5 py-3.5 text-slate-700">{{ $penyesuaianPrefix }}{{ \App\Support\FormatHelper::angka($row['penyesuaian']) }}</td>
                            <td class="px-5 py-3.5 font-semibold text-slate-900">{{ \App\Support\FormatHelper::angka($row['stok_akhir']) }}</td>
                            <td class="px-5 py-3.5 text-slate-700">{{ number_format($row['nilai'], 0, ',', '.') }}</td>
                        </tr>
                    @empty
                        <tr><td colspan="8" class="px-5 py-8 text-center text-slate-400">Tidak ada data material.</td></tr>
                    @endforelse
                </tbody>
            </table>
        @elseif($tab === 'mutasi')
            <table class="w-full text-left border-collapse">
                <thead>
                    <tr class="bg-[#DCE8FF] text-[#1E40AF] text-xs font-semibold">
                        <th class="px-5 py-3.5">Tanggal</th>
                        <th class="px-5 py-3.5">Material</th>
                        <th class="px-5 py-3.5">Jenis</th>
                        <th class="px-5 py-3.5">Jumlah</th>
                        <th class="px-5 py-3.5">Referensi</th>
                        <th class="px-5 py-3.5">Nilai (Rp)</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-100 text-sm">
                    @forelse($rows as $trx)
                        @php
                            $prefix = match ($trx->jenis) {
                                'Masuk' => '+',
                                'Keluar' => '-',
                                default => ((float) $trx->jumlah >= 0 ? '+' : ''),
                            };
                        @endphp
                        <tr class="hover:bg-slate-50/70">
                            <td class="px-5 py-3.5 text-slate-700 whitespace-nowrap">{{ \App\Support\FormatHelper::tanggal($trx->tanggal) }}</td>
                            <td class="px-5 py-3.5 font-medium text-slate-800">{{ $trx->material?->nama ?? '-' }}</td>
                            <td class="px-5 py-3.5 text-slate-700">{{ $trx->jenis }}</td>
                            <td class="px-5 py-3.5 text-slate-700">{{ $prefix }}{{ \App\Support\FormatHelper::angka($trx->jumlah) }} {{ $trx->material?->satuan }}</td>
                            <td class="px-5 py-3.5 text-slate-700">{{ $trx->referensi }}</td>
                            <td class="px-5 py-3.5 text-slate-700">{{ number_format((float) $trx->nilai, 0, ',', '.') }}</td>
                        </tr>
                    @empty
                        <tr><td colspan="6" class="px-5 py-8 text-center text-slate-400">Tidak ada mutasi pada periode ini.</td></tr>
                    @endforelse
                </tbody>
            </table>
        @else
            <table class="w-full text-left border-collapse">
                <thead>
                    <tr class="bg-[#DCE8FF] text-[#1E40AF] text-xs font-semibold">
                        <th class="px-5 py-3.5">Proyek</th>
                        <th class="px-5 py-3.5">Material</th>
                        <th class="px-5 py-3.5">Total Dipakai</th>
                        <th class="px-5 py-3.5">Harga Satuan (Rp)</th>
                        <th class="px-5 py-3.5">Biaya (Rp)</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-100 text-sm">
                    @forelse($rows as $row)
                        <tr class="hover:bg-slate-50/70">
                            <td class="px-5 py-3.5 text-slate-800">{{ $row['proyek'] }}</td>
                            <td class="px-5 py-3.5 font-medium text-slate-800">{{ $row['material'] }}</td>
                            <td class="px-5 py-3.5 text-slate-700">{{ \App\Support\FormatHelper::angka($row['total_dipakai']) }} {{ $row['satuan'] }}</td>
                            <td class="px-5 py-3.5 text-slate-700">{{ number_format($row['harga_satuan'], 0, ',', '.') }}</td>
                            <td class="px-5 py-3.5 font-semibold text-slate-900">{{ number_format($row['biaya'], 0, ',', '.') }}</td>
                        </tr>
                    @empty
                        <tr><td colspan="5" class="px-5 py-8 text-center text-slate-400">Belum ada pemakaian material pada periode ini.</td></tr>
                    @endforelse
                </tbody>
            </table>
        @endif
    </div>
</div>
@endsection

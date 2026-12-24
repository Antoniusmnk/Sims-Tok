@extends('layouts.app')

@section('title', 'Daftar Transaksi — SIM-STOK')

@section('content')
<div class="mb-6">
    <h1 class="text-2xl font-bold text-slate-900">Daftar Transaksi</h1>
    <p class="text-sm text-slate-500 mt-1">Riwayat transaksi harian.</p>
</div>

<div class="bg-white rounded-2xl border border-slate-200/80 p-5 mb-5 shadow-[0_1px_2px_rgba(15,23,42,0.03)]">
    <form method="GET" action="{{ route($routePrefix . '.transaksi.index') }}" class="flex flex-col lg:flex-row lg:items-end justify-between gap-4">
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
                <label for="jenis" class="block text-xs font-semibold text-slate-700 mb-1.5">Jenis</label>
                <select id="jenis" name="jenis"
                        class="w-full rounded-xl border border-slate-300 bg-white px-3.5 py-2 text-sm text-slate-800 focus:border-[#1A66FF] focus:outline-none">
                    @foreach(['Semua', 'Masuk', 'Keluar', 'Penyesuaian'] as $opt)
                        <option value="{{ $opt }}" @selected($jenis === $opt)>{{ $opt }}</option>
                    @endforeach
                </select>
            </div>
        </div>

        <div class="flex items-center gap-2.5 shrink-0">
            <button type="submit"
                    class="rounded-xl border border-slate-300 bg-white px-4 py-2 text-sm font-semibold text-slate-700 hover:bg-slate-50 transition cursor-pointer">
                Terapkan
            </button>
            <a href="{{ route($routePrefix . '.transaksi.pdf', ['dari' => $dari, 'sampai' => $sampai, 'jenis' => $jenis]) }}"
               class="inline-flex items-center rounded-xl bg-[#1A66FF] px-5 py-2 text-sm font-semibold text-white hover:bg-[#1455DB] transition">
                Unduh PDF
            </a>
        </div>
    </form>
</div>

<div class="bg-white rounded-2xl border border-slate-200/80 overflow-hidden shadow-[0_1px_2px_rgba(15,23,42,0.03)]">
    <div class="overflow-x-auto">
        <table class="w-full text-left border-collapse">
            <thead>
                <tr class="bg-[#DCE8FF] text-[#1E40AF] text-xs font-semibold">
                    <th class="px-5 py-3.5">Kode</th>
                    <th class="px-5 py-3.5">Tanggal</th>
                    <th class="px-5 py-3.5">Jenis</th>
                    <th class="px-5 py-3.5">Material</th>
                    <th class="px-5 py-3.5">Jumlah</th>
                    <th class="px-5 py-3.5">Nilai (Rp)</th>
                    <th class="px-5 py-3.5">Status</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-slate-100 text-sm">
                @forelse($transaksi as $trx)
                    @php
                        $prefix = match ($trx->jenis) {
                            'Masuk' => '+',
                            'Keluar' => '-',
                            default => ((float) $trx->jumlah >= 0 ? '+' : ''),
                        };
                    @endphp
                    <tr class="hover:bg-slate-50/70">
                        <td class="px-5 py-3.5 font-medium text-slate-800 whitespace-nowrap">{{ $trx->kode ?? $trx->referensi }}</td>
                        <td class="px-5 py-3.5 text-slate-700 whitespace-nowrap">{{ \App\Support\FormatHelper::tanggal($trx->tanggal) }}</td>
                        <td class="px-5 py-3.5 text-slate-800">{{ $trx->jenis }}</td>
                        <td class="px-5 py-3.5 text-slate-800">{{ $trx->material?->nama ?? '-' }}</td>
                        <td class="px-5 py-3.5 text-slate-700 whitespace-nowrap">
                            {{ $prefix }}{{ \App\Support\FormatHelper::angka($trx->jumlah) }} {{ $trx->material?->satuan }}
                        </td>
                        <td class="px-5 py-3.5 text-slate-700 whitespace-nowrap">{{ number_format((float) $trx->nilai, 0, ',', '.') }}</td>
                        <td class="px-5 py-3.5"><x-status-badge :status="$trx->terkunci ? 'Terkunci' : 'Terbuka'" /></td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="7" class="px-5 py-8 text-center text-sm text-slate-400">
                            Tidak ada transaksi pada periode ini.
                        </td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>

<div class="mt-5 rounded-xl border border-blue-200 bg-blue-50/80 px-5 py-3.5 text-xs sm:text-sm font-semibold text-slate-800">
    Arsip harian terkunci: transaksi tersimpan tidak dapat diubah atau dihapus. Koreksi hanya lewat Penyesuaian Stok.
</div>
@endsection

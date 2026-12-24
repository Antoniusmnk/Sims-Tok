@extends('layouts.app')

@section('title', 'Detail Permintaan ' . $permintaan->kode . ' — SIM-STOK')

@section('content')
<div class="mb-6 flex flex-col sm:flex-row sm:items-center sm:justify-between gap-3">
    <div>
        <h1 class="text-2xl font-bold text-slate-900">Detail Permintaan {{ $permintaan->kode }}</h1>
        <p class="text-sm text-slate-500 mt-1">Rincian dan riwayat status.</p>
    </div>

    <a href="{{ route('mandor.permintaan.index') }}"
       class="rounded-xl bg-slate-100 px-4 py-2 text-sm font-semibold text-slate-700 hover:bg-slate-200 transition self-start sm:self-auto">
        Kembali
    </a>
</div>

@if($permintaan->status === 'Ditolak')
    <div class="mb-6 rounded-2xl border border-red-200 bg-red-50 px-5 py-4 text-sm text-red-700">
        <strong>Permintaan Ditolak:</strong> {{ $permintaan->catatan_penolakan ?: 'Tidak ada catatan penolakan.' }}
    </div>
@else
    @php
        $stepAktif = match ($permintaan->status) {
            'Draft', 'Menunggu Verifikasi' => 1,
            'Disetujui' => 2,
            'Selesai' => 4,
            default => 1,
        };
        $steps = [
            1 => 'Diajukan',
            2 => 'Diverifikasi',
            3 => 'Barang keluar',
            4 => 'Selesai',
        ];
    @endphp
    <div class="bg-white rounded-2xl border border-slate-200/80 p-5 sm:p-6 mb-6 shadow-[0_1px_2px_rgba(15,23,42,0.03)]">
        <div class="grid grid-cols-4 gap-2 text-center">
            @foreach($steps as $num => $label)
                @php $done = $num <= $stepAktif; @endphp
                <div class="flex flex-col items-center">
                    <div class="w-8 h-8 rounded-full flex items-center justify-center text-xs font-bold {{ $done ? 'bg-[#1A66FF] text-white' : 'bg-slate-200 text-slate-500' }}">
                        {{ $num }}
                    </div>
                    <div class="mt-2 text-xs font-semibold {{ $done ? 'text-slate-900' : 'text-slate-400' }}">
                        {{ $label }}
                    </div>
                </div>
            @endforeach
        </div>
    </div>
@endif

<div class="bg-white rounded-2xl border border-slate-200/80 overflow-hidden shadow-[0_1px_2px_rgba(15,23,42,0.03)]">
    <div class="overflow-x-auto">
        <table class="w-full text-left border-collapse">
            <thead>
                <tr class="bg-[#DCE8FF] text-[#1E40AF] text-xs font-semibold">
                    <th class="px-5 py-3.5">Material</th>
                    <th class="px-5 py-3.5">Diminta</th>
                    <th class="px-5 py-3.5">Disetujui</th>
                    <th class="px-5 py-3.5">Stok Tersedia</th>
                    <th class="px-5 py-3.5">Status</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-slate-100 text-sm">
                @foreach($permintaan->detail as $detail)
                    @php
                        $mat = $detail->material;
                        $cukup = (float) $detail->jumlah_diminta <= (float) ($mat?->stok_saat_ini ?? 0);
                        $itemStatus = $permintaan->status === 'Menunggu Verifikasi' && ! $cukup
                            ? 'Stok kurang'
                            : $permintaan->status;
                    @endphp
                    <tr class="hover:bg-slate-50/70">
                        <td class="px-5 py-3.5 font-medium text-slate-800">{{ $mat?->nama ?? '-' }}</td>
                        <td class="px-5 py-3.5 text-slate-700">
                            {{ \App\Support\FormatHelper::angka($detail->jumlah_diminta) }} {{ $mat?->satuan }}
                        </td>
                        <td class="px-5 py-3.5 text-slate-700">
                            {{ $detail->jumlah_disetujui !== null ? \App\Support\FormatHelper::angka($detail->jumlah_disetujui) . ' ' . $mat?->satuan : '-' }}
                        </td>
                        <td class="px-5 py-3.5 text-slate-700">
                            {{ \App\Support\FormatHelper::angka($mat?->stok_saat_ini ?? 0) }} {{ $mat?->satuan }}
                        </td>
                        <td class="px-5 py-3.5">
                            <x-status-badge :status="$itemStatus" />
                        </td>
                    </tr>
                @endforeach
            </tbody>
        </table>
    </div>
</div>
@endsection

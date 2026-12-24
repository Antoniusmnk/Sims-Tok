@extends('layouts.app')

@section('title', 'Verifikasi Permintaan ' . $permintaan->kode . ' — SIM-STOK')

@section('content')
<div class="mb-6 flex flex-col sm:flex-row sm:items-center sm:justify-between gap-3">
    <div>
        <h1 class="text-2xl font-bold text-slate-900">
            {{ $permintaan->status === 'Menunggu Verifikasi' ? 'Verifikasi Permintaan ' : 'Detail Permintaan ' }}{{ $permintaan->kode }}
        </h1>
        <p class="text-sm text-slate-500 mt-1">Cek stok setiap item sebelum menyetujui.</p>
    </div>

    <a href="{{ route('logistik.permintaan.index') }}"
       class="rounded-xl bg-slate-100 px-4 py-2 text-sm font-semibold text-slate-700 hover:bg-slate-200 transition self-start sm:self-auto">
        Kembali
    </a>
</div>

@if($errors->any())
    <div class="mb-5 rounded-xl border border-red-200 bg-red-50 px-4 py-3 text-sm text-red-700">
        {{ $errors->first() }}
    </div>
@endif

<div class="grid grid-cols-1 sm:grid-cols-2 xl:grid-cols-4 gap-4 mb-6 sim-stagger">
    <x-stat-card label="Kode" :value="$permintaan->kode" />
    <x-stat-card label="Peminta" :value="$permintaan->mandor?->nama ?? '-'" />
    <x-stat-card label="Proyek" :value="$permintaan->proyek?->nama ?? '-'" />
    <x-stat-card label="Dibutuhkan" :value="$permintaan->tgl_dibutuhkan ? \App\Support\FormatHelper::tanggal($permintaan->tgl_dibutuhkan) : \App\Support\FormatHelper::tanggal($permintaan->tanggal)" />
</div>

<div class="bg-white rounded-2xl border border-slate-200/80 overflow-hidden shadow-[0_1px_2px_rgba(15,23,42,0.03)] mb-6">
    <div class="overflow-x-auto">
        <table class="w-full text-left border-collapse">
            <thead>
                <tr class="bg-[#DCE8FF] text-[#1E40AF] text-xs font-semibold">
                    <th class="px-5 py-3.5">Material</th>
                    <th class="px-5 py-3.5">Diminta</th>
                    <th class="px-5 py-3.5">Stok Tersedia</th>
                    <th class="px-5 py-3.5">Status</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-slate-100 text-sm">
                @foreach($permintaan->detail as $detail)
                    @php
                        $mat = $detail->material;
                        $cukup = (float) $detail->jumlah_diminta <= (float) ($mat?->stok_saat_ini ?? 0);
                    @endphp
                    <tr class="hover:bg-slate-50/70">
                        <td class="px-5 py-3.5 font-medium text-slate-800">{{ $mat?->nama ?? '-' }}</td>
                        <td class="px-5 py-3.5 text-slate-700">
                            {{ \App\Support\FormatHelper::angka($detail->jumlah_diminta) }} {{ $mat?->satuan }}
                        </td>
                        <td class="px-5 py-3.5 text-slate-700">
                            {{ \App\Support\FormatHelper::angka($mat?->stok_saat_ini ?? 0) }} {{ $mat?->satuan }}
                        </td>
                        <td class="px-5 py-3.5">
                            <x-status-badge :status="$cukup ? 'Cukup' : 'Kurang'" />
                        </td>
                    </tr>
                @endforeach
            </tbody>
        </table>
    </div>
</div>

@if($permintaan->status === 'Menunggu Verifikasi')
    <div class="bg-white rounded-2xl border border-slate-200/80 p-6 shadow-[0_1px_2px_rgba(15,23,42,0.03)]">
        <form method="POST" action="{{ route('logistik.permintaan.verifikasi', $permintaan) }}" class="space-y-4">
            @csrf
            <div>
                <label for="catatan_penolakan" class="block text-xs font-semibold text-slate-700 mb-1.5">
                    Catatan / Alasan Penolakan
                </label>
                <textarea id="catatan_penolakan"
                          name="catatan_penolakan"
                          rows="2"
                          placeholder="Isi alasan jika menolak permintaan..."
                          class="w-full rounded-xl border border-slate-300 px-3.5 py-2.5 text-sm text-slate-900 placeholder-slate-400 focus:border-[#1A66FF] focus:outline-none focus:ring-2 focus:ring-[#1A66FF]/20">{{ old('catatan_penolakan') }}</textarea>
            </div>

            <div class="flex items-center justify-end gap-3">
                <button type="submit"
                        name="keputusan"
                        value="tolak"
                        class="rounded-xl bg-slate-100 px-5 py-2.5 text-sm font-semibold text-slate-700 hover:bg-red-50 hover:text-red-700 transition cursor-pointer">
                    Tolak
                </button>
                <button type="submit"
                        name="keputusan"
                        value="setujui"
                        class="rounded-xl bg-[#1A66FF] px-6 py-2.5 text-sm font-semibold text-white hover:bg-[#1455DB] transition cursor-pointer">
                    Setujui
                </button>
            </div>
        </form>
    </div>
@else
    <div class="bg-white rounded-2xl border border-slate-200/80 p-6 flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4">
        <div class="space-y-1">
            <div class="text-sm font-semibold text-slate-800">
                Status Saat Ini: <x-status-badge :status="$permintaan->status" />
            </div>
            @if($permintaan->catatan_penolakan)
                <p class="text-sm text-red-700">Alasan penolakan: {{ $permintaan->catatan_penolakan }}</p>
            @endif
        </div>

        @if($permintaan->status === 'Disetujui' && ! $permintaan->barangKeluar)
            <a href="{{ route('logistik.barang-keluar.create', ['permintaan' => $permintaan->id_permintaan]) }}"
               class="inline-flex items-center rounded-xl bg-[#1A66FF] px-5 py-2.5 text-sm font-semibold text-white hover:bg-[#1455DB] transition">
                Catat Barang Keluar
            </a>
        @endif
    </div>
@endif
@endsection

@extends('layouts.app')

@section('title', 'Data Lokasi / Proyek — SIM-STOK')

@section('content')
<div class="mb-6">
    <h1 class="text-2xl font-bold text-slate-900">Data Lokasi / Proyek</h1>
    <p class="text-sm text-slate-500 mt-1">Gudang dan proyek tujuan material.</p>
</div>

<div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-3 mb-5">
    <form method="GET" action="{{ route('admin.proyek.index') }}" class="w-full sm:max-w-xs">
        <input type="text"
               name="q"
               value="{{ $search }}"
               placeholder="Cari data..."
               class="w-full rounded-xl border border-slate-200 bg-white px-4 py-2.5 text-sm text-slate-800 placeholder-slate-400 focus:border-[#1A66FF] focus:outline-none focus:ring-2 focus:ring-[#1A66FF]/20">
    </form>

    <a href="{{ route('admin.proyek.create') }}"
       class="inline-flex items-center justify-center rounded-xl bg-[#1A66FF] px-5 py-2.5 text-sm font-semibold text-white hover:bg-[#1455DB] transition shrink-0">
        + Tambah Proyek
    </a>
</div>

<div class="bg-white rounded-2xl border border-slate-200/80 overflow-hidden shadow-[0_1px_2px_rgba(15,23,42,0.03)]">
    <div class="overflow-x-auto">
        <table class="w-full text-left border-collapse">
            <thead>
                <tr class="bg-[#DCE8FF] text-[#1E40AF] text-xs font-semibold">
                    <th class="px-5 py-3.5">Kode</th>
                    <th class="px-5 py-3.5">Nama</th>
                    <th class="px-5 py-3.5">Jenis</th>
                    <th class="px-5 py-3.5">Penanggung Jawab</th>
                    <th class="px-5 py-3.5">Status</th>
                    <th class="px-5 py-3.5">Aksi</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-slate-100 text-sm">
                @forelse($proyekList as $proyek)
                    <tr class="hover:bg-slate-50/70">
                        <td class="px-5 py-3.5 font-medium text-slate-800 whitespace-nowrap">{{ $proyek->kode }}</td>
                        <td class="px-5 py-3.5 text-slate-800">{{ $proyek->nama }}</td>
                        <td class="px-5 py-3.5 text-slate-700">{{ $proyek->jenis }}</td>
                        <td class="px-5 py-3.5 text-slate-700">{{ $proyek->penanggung_jawab ?: '-' }}</td>
                        <td class="px-5 py-3.5"><x-status-badge :status="$proyek->status" /></td>
                        <td class="px-5 py-3.5 whitespace-nowrap text-xs sm:text-sm font-medium">
                            <div class="inline-flex items-center gap-1.5 text-[#1A66FF]">
                                <a href="{{ route('admin.proyek.edit', $proyek) }}" class="hover:underline">Edit</a>
                                <span class="text-slate-300">&middot;</span>
                                <form method="POST" action="{{ route('admin.proyek.toggle-status', $proyek) }}" class="inline">
                                    @csrf
                                    @method('PATCH')
                                    <button type="submit" class="hover:underline cursor-pointer">
                                        {{ $proyek->status === 'Aktif' ? 'Nonaktifkan' : 'Aktifkan' }}
                                    </button>
                                </form>
                            </div>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="6" class="px-5 py-8 text-center text-sm text-slate-400">
                            Data lokasi atau proyek tidak ditemukan.
                        </td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>
@endsection

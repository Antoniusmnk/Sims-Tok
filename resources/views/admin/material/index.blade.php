@extends('layouts.app')

@section('title', 'Data Material — SIM-STOK')

@section('content')
<div class="mb-6">
    <h1 class="text-2xl font-bold text-slate-900">Data Material</h1>
    <p class="text-sm text-slate-500 mt-1">Kelola material, satuan, stok minimum, dan harga per satuan.</p>
</div>

<div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-3 mb-5">
    <form method="GET" action="{{ route('admin.material.index') }}" class="w-full sm:max-w-xs">
        <input type="text"
               name="q"
               value="{{ $search }}"
               placeholder="Cari data..."
               class="w-full rounded-xl border border-slate-200 bg-white px-4 py-2.5 text-sm text-slate-800 placeholder-slate-400 focus:border-[#1A66FF] focus:outline-none focus:ring-2 focus:ring-[#1A66FF]/20">
    </form>

    <a href="{{ route('admin.material.create') }}"
       class="inline-flex items-center justify-center rounded-xl bg-[#1A66FF] px-5 py-2.5 text-sm font-semibold text-white hover:bg-[#1455DB] transition shrink-0">
        + Tambah Material
    </a>
</div>

<div class="bg-white rounded-2xl border border-slate-200/80 overflow-hidden shadow-[0_1px_2px_rgba(15,23,42,0.03)]">
    <div class="overflow-x-auto">
        <table class="w-full text-left border-collapse">
            <thead>
                <tr class="bg-[#DCE8FF] text-[#1E40AF] text-xs font-semibold">
                    <th class="px-5 py-3.5">Kode</th>
                    <th class="px-5 py-3.5">Material</th>
                    <th class="px-5 py-3.5">Satuan</th>
                    <th class="px-5 py-3.5">Stok</th>
                    <th class="px-5 py-3.5">Minimum</th>
                    <th class="px-5 py-3.5">Harga (Rp)</th>
                    <th class="px-5 py-3.5">Status</th>
                    <th class="px-5 py-3.5">Aksi</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-slate-100 text-sm">
                @forelse($materials as $item)
                    <tr class="hover:bg-slate-50/70">
                        <td class="px-5 py-3.5 font-medium text-slate-800 whitespace-nowrap">{{ $item->kode }}</td>
                        <td class="px-5 py-3.5 text-slate-800">{{ $item->nama }}</td>
                        <td class="px-5 py-3.5 text-slate-700">{{ $item->satuan }}</td>
                        <td class="px-5 py-3.5 text-slate-700">{{ \App\Support\FormatHelper::angka($item->stok_saat_ini) }}</td>
                        <td class="px-5 py-3.5 text-slate-700">{{ \App\Support\FormatHelper::angka($item->stok_minimum) }}</td>
                        <td class="px-5 py-3.5 text-slate-700">{{ number_format((float) $item->harga_satuan, 0, ',', '.') }}</td>
                        <td class="px-5 py-3.5"><x-status-badge :status="$item->status" /></td>
                        <td class="px-5 py-3.5 whitespace-nowrap text-xs sm:text-sm font-medium">
                            <div class="inline-flex items-center gap-1.5 text-[#1A66FF]">
                                <a href="{{ route('admin.material.show', $item) }}" class="hover:underline">Detail</a>
                                <span class="text-slate-300">&middot;</span>
                                <a href="{{ route('admin.material.edit', $item) }}" class="hover:underline">Edit</a>
                                <span class="text-slate-300">&middot;</span>
                                <form method="POST" action="{{ route('admin.material.toggle-status', $item) }}" class="inline">
                                    @csrf
                                    @method('PATCH')
                                    <button type="submit" class="hover:underline cursor-pointer">
                                        {{ $item->status === 'Nonaktif' ? 'Aktifkan' : 'Nonaktifkan' }}
                                    </button>
                                </form>
                                <span class="text-slate-300">&middot;</span>
                                <button type="button"
                                        onclick="bukaModalHapus('{{ route('admin.material.destroy', $item) }}', '{{ addslashes($item->nama) }}')"
                                        class="hover:underline text-red-600 cursor-pointer">
                                    Hapus
                                </button>
                            </div>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="8" class="px-5 py-8 text-center text-sm text-slate-400">
                            Data material tidak ditemukan.
                        </td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>

{{-- Modal Konfirmasi Hapus Material (sesuai mockup 04_hpsAdmData-Material 2) --}}
<div id="modal-hapus-material" class="fixed inset-0 z-50 hidden items-center justify-center bg-slate-900/40 backdrop-blur-[1px] p-4">
    <div class="w-full max-w-md rounded-2xl bg-white p-6 shadow-xl sim-modal-pop">
        <h3 class="text-lg font-bold text-slate-900">Hapus material?</h3>
        <p class="mt-2 text-sm text-slate-600 leading-relaxed">
            Data <strong id="modal-hapus-nama"></strong> hanya bisa dihapus jika belum ada transaksi.
            Jika sudah ada, gunakan <strong>Nonaktifkan</strong> agar riwayat tetap aman.
        </p>
        <div class="mt-6 flex items-center justify-end gap-3">
            <button type="button"
                    onclick="tutupModalHapus()"
                    class="rounded-xl bg-blue-100 px-5 py-2 text-sm font-semibold text-[#1A66FF] hover:bg-blue-200 transition cursor-pointer">
                Batal
            </button>
            <form id="form-hapus-material" method="POST" action="">
                @csrf
                @method('DELETE')
                <button type="submit"
                        class="rounded-xl bg-red-600 px-5 py-2 text-sm font-semibold text-white hover:bg-red-700 transition cursor-pointer">
                    Hapus
                </button>
            </form>
        </div>
    </div>
</div>
@endsection

@push('scripts')
<script>
    function bukaModalHapus(actionUrl, nama) {
        const modal = document.getElementById('modal-hapus-material');
        document.getElementById('form-hapus-material').action = actionUrl;
        document.getElementById('modal-hapus-nama').textContent = nama;
        modal.classList.remove('hidden');
        modal.classList.add('flex');
    }

    function tutupModalHapus() {
        const modal = document.getElementById('modal-hapus-material');
        modal.classList.add('hidden');
        modal.classList.remove('flex');
    }
</script>
@endpush

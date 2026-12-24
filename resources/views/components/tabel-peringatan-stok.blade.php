@props(['materials'])

<div class="bg-white rounded-2xl border border-slate-200/80 overflow-hidden shadow-[0_1px_2px_rgba(15,23,42,0.03)]">
    <div class="overflow-x-auto">
        <table class="w-full text-left border-collapse">
            <thead>
                <tr class="bg-[#DCE8FF] text-[#1E40AF] text-xs font-semibold">
                    <th class="px-5 py-3.5">Material</th>
                    <th class="px-5 py-3.5">Stok</th>
                    <th class="px-5 py-3.5">Minimum</th>
                    <th class="px-5 py-3.5">Kondisi</th>
                    <th class="px-5 py-3.5">Tindakan</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-slate-100 text-sm">
                @forelse($materials as $item)
                    @php
                        $tindakan = match ($item->status) {
                            'Kritis' => 'Segera pesan',
                            'Menipis' => 'Pesan ulang',
                            default => '-',
                        };
                    @endphp
                    <tr class="hover:bg-slate-50/70">
                        <td class="px-5 py-3.5 font-medium text-slate-800">{{ $item->nama }}</td>
                        <td class="px-5 py-3.5 text-slate-700">
                            {{ \App\Support\FormatHelper::angka($item->stok_saat_ini) }} {{ $item->satuan }}
                        </td>
                        <td class="px-5 py-3.5 text-slate-700">
                            {{ \App\Support\FormatHelper::angka($item->stok_minimum) }} {{ $item->satuan }}
                        </td>
                        <td class="px-5 py-3.5">
                            <x-status-badge :status="$item->status" />
                        </td>
                        <td class="px-5 py-3.5 text-slate-700">{{ $tindakan }}</td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="5" class="px-5 py-8 text-center text-sm text-slate-400">
                            Belum ada data material.
                        </td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>

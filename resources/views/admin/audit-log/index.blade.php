@extends('layouts.app')

@section('title', 'Audit Log — SIM-STOK')

@section('content')
<div class="mb-6">
    <h1 class="text-2xl font-bold text-slate-900">Audit Log</h1>
    <p class="text-sm text-slate-500 mt-1">Jejak aktivitas pengguna.</p>
</div>

<div class="mb-5">
    <form method="GET" action="{{ route('admin.audit-log.index') }}" class="w-full sm:max-w-xs">
        <input type="text"
               name="q"
               value="{{ $search }}"
               placeholder="Cari aktivitas atau pengguna..."
               class="w-full rounded-xl border border-slate-200 bg-white px-4 py-2.5 text-sm text-slate-800 placeholder-slate-400 focus:border-[#1A66FF] focus:outline-none focus:ring-2 focus:ring-[#1A66FF]/20">
    </form>
</div>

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
                @forelse($logs as $log)
                    <tr class="hover:bg-slate-50/70">
                        <td class="px-5 py-3.5 text-slate-700 whitespace-nowrap">
                            {{ \App\Support\FormatHelper::waktu($log->waktu) }}
                        </td>
                        <td class="px-5 py-3.5 text-slate-800">
                            {{ $log->pengguna?->nama ?? '-' }}
                            <span class="text-xs text-slate-400">({{ $log->pengguna?->label_peran ?? '-' }})</span>
                        </td>
                        <td class="px-5 py-3.5 text-slate-700">{{ $log->aktivitas }}</td>
                        <td class="px-5 py-3.5 font-medium text-slate-800">{{ $log->data_ref ?? '-' }}</td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="4" class="px-5 py-8 text-center text-sm text-slate-400">
                            Belum ada jejak aktivitas yang tercatat.
                        </td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>

@if($logs->hasPages())
    <div class="mt-4">
        {{ $logs->links() }}
    </div>
@endif
@endsection

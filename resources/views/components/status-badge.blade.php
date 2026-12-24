@props(['status'])

@php
    $classes = match ($status) {
        'Aman', 'Aktif', 'Baik', 'Selesai', 'Cukup', 'Disetujui' => 'bg-emerald-100 text-emerald-800',
        'Menipis', 'Menunggu Verifikasi', 'Draft' => 'bg-amber-100 text-amber-800',
        'Kritis', 'Ditolak', 'Retur', 'Kurang', 'Stok kurang', 'Nonaktif' => 'bg-red-100 text-red-700',
        'Terkunci' => 'bg-blue-100 text-blue-700',
        default => 'bg-slate-100 text-slate-700',
    };
@endphp

<span class="inline-flex items-center gap-1.5 rounded-full px-3 py-0.5 text-xs font-semibold {{ $classes }}">
    @if($status === 'Kritis')
        <span class="w-1.5 h-1.5 rounded-full bg-red-500 animate-pulse"></span>
    @endif
    {{ $status }}
</span>

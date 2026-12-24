@extends('layouts.app')

@section('title', 'Dashboard Manajemen Proyek — SIM-STOK')

@section('content')
<div class="mb-6">
    <h1 class="text-2xl font-bold text-slate-900">Dashboard</h1>
    <p class="text-sm text-slate-500 mt-1">Ringkasan stok dan nilai persediaan.</p>
</div>

<div class="grid grid-cols-1 sm:grid-cols-2 xl:grid-cols-4 gap-4 mb-7 sim-stagger">
    <x-stat-card label="Total Nilai Stok" :value="\App\Support\FormatHelper::rupiah($stats['totalNilaiStok'])" />
    <x-stat-card label="Material Menipis" :value="$stats['stokMenipis']" tone="amber" />
    <x-stat-card label="Material Kritis" :value="$stats['stokKritis']" tone="red" />
    <x-stat-card label="Transaksi Minggu Ini" :value="$stats['transaksiMingguIni']" />
</div>

<section>
    <h2 class="text-base font-bold text-slate-900 mb-3">Peringatan stok</h2>
    <x-tabel-peringatan-stok :materials="$materialAktif" />
</section>
@endsection

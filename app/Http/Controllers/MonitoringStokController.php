<?php

namespace App\Http\Controllers;

use App\Models\Material;
use App\Models\MutasiStok;
use Illuminate\Support\Facades\Auth;
use Illuminate\View\View;

class MonitoringStokController extends Controller
{
    private function routePrefix(): string
    {
        return Auth::user()?->peran === 'manajemen' ? 'manajemen' : 'logistik';
    }

    public function index(): View
    {
        $materials = Material::where('status', '!=', 'Nonaktif')
            ->orderByRaw("CASE status WHEN 'Kritis' THEN 1 WHEN 'Menipis' THEN 2 WHEN 'Aman' THEN 3 ELSE 4 END")
            ->orderBy('nama')
            ->get();

        return view('shared.monitoring.index', [
            'materials' => $materials,
            'routePrefix' => $this->routePrefix(),
        ]);
    }

    public function show(Material $material): View
    {
        $persenMinimum = (float) $material->stok_minimum > 0
            ? round(((float) $material->stok_saat_ini / (float) $material->stok_minimum) * 100, 1)
            : 100.0;

        $riwayat = MutasiStok::where('id_material', $material->id_material)
            ->orderByDesc('tanggal')
            ->orderByDesc('id_mutasi')
            ->get();

        return view('shared.monitoring.show', [
            'material' => $material,
            'persenMinimum' => $persenMinimum,
            'riwayat' => $riwayat,
            'routePrefix' => $this->routePrefix(),
        ]);
    }
}

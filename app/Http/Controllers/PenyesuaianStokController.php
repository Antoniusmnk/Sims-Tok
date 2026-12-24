<?php

namespace App\Http\Controllers;

use App\Models\Material;
use App\Models\PenyesuaianStok;
use App\Services\StokService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\View\View;

class PenyesuaianStokController extends Controller
{
    public const ALASAN_OPTIONS = [
        'Hasil opname',
        'Kerusakan / Susut',
        'Koreksi pencatatan',
        'Lainnya',
    ];

    public function __construct(private readonly StokService $stokService) {}

    public function index(): View
    {
        $materials = Material::where('status', '!=', 'Nonaktif')->orderBy('nama')->get();
        $riwayatOpname = PenyesuaianStok::with(['material', 'pengguna'])
            ->orderByDesc('tanggal')
            ->orderByDesc('id_penyesuaian')
            ->limit(15)
            ->get();

        return view('logistik.penyesuaian.index', [
            'materials' => $materials,
            'riwayatOpname' => $riwayatOpname,
            'alasanOptions' => self::ALASAN_OPTIONS,
        ]);
    }

    public function store(Request $request): RedirectResponse
    {
        $data = $request->validate([
            'id_material' => ['required', 'exists:material,id_material'],
            'stok_sesudah' => ['required', 'numeric', 'min:0'],
            'alasan' => ['required', 'string', 'max:100'],
            'keterangan' => ['nullable', 'string', 'max:1000'],
            'tanggal' => ['nullable', 'date'],
        ], [
            'id_material.required' => 'Material wajib dipilih.',
            'stok_sesudah.required' => 'Stok sesudah opname wajib diisi.',
            'stok_sesudah.min' => 'Stok sesudah tidak boleh bernilai negatif.',
            'alasan.required' => 'Alasan penyesuaian wajib dipilih.',
        ]);

        $penyesuaian = $this->stokService->catatPenyesuaianStok($data, Auth::user());

        return redirect()
            ->route('logistik.penyesuaian.index')
            ->with('success', "Penyesuaian stok {$penyesuaian->material->nama} berhasil disimpan dan tercatat di Audit Log.");
    }
}

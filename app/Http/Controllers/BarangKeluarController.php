<?php

namespace App\Http\Controllers;

use App\Models\BarangKeluar;
use App\Models\Permintaan;
use App\Services\StokService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\View\View;

class BarangKeluarController extends Controller
{
    public function __construct(private readonly StokService $stokService) {}

    public function index(Request $request): View
    {
        $search = trim((string) $request->query('q', ''));

        $barangKeluarList = BarangKeluar::with(['permintaan.proyek', 'detail.material', 'pengguna'])
            ->when($search !== '', function ($query) use ($search) {
                $query->where(function ($q) use ($search) {
                    $q->where('kode', 'like', "%{$search}%")
                        ->orWhere('keterangan_penggunaan', 'like', "%{$search}%")
                        ->orWhereHas('permintaan', function ($pq) use ($search) {
                            $pq->where('kode', 'like', "%{$search}%")
                                ->orWhereHas('proyek', fn ($pr) => $pr->where('nama', 'like', "%{$search}%"));
                        })
                        ->orWhereHas('detail.material', fn ($mq) => $mq->where('nama', 'like', "%{$search}%"));
                });
            })
            ->orderByDesc('tanggal')
            ->orderByDesc('id_keluar')
            ->get();

        return view('logistik.barang-keluar.index', compact('barangKeluarList', 'search'));
    }

    public function create(Request $request): View
    {
        $permintaanDisetujui = Permintaan::with(['proyek', 'mandor', 'detail.material'])
            ->where('status', 'Disetujui')
            ->doesntHave('barangKeluar')
            ->orderByDesc('id_permintaan')
            ->get();

        $selectedId = (string) $request->query('permintaan', '');
        if ($selectedId === '' && $permintaanDisetujui->isNotEmpty()) {
            $selectedId = (string) $permintaanDisetujui->first()->id_permintaan;
        }

        return view('logistik.barang-keluar.create', compact('permintaanDisetujui', 'selectedId'));
    }

    public function store(Request $request): RedirectResponse
    {
        $data = $request->validate([
            'id_permintaan' => ['required', 'exists:permintaan,id_permintaan'],
            'tanggal' => ['required', 'date'],
            'keterangan_penggunaan' => ['required', 'string', 'max:1000'],
            'items' => ['required', 'array', 'min:1'],
            'items.*.id_material' => ['required', 'exists:material,id_material'],
            'items.*.jumlah' => ['required', 'numeric', 'gt:0'],
        ], [
            'id_permintaan.required' => 'Permintaan disetujui wajib dipilih.',
            'tanggal.required' => 'Tanggal keluar wajib diisi.',
            'keterangan_penggunaan.required' => 'Keterangan penggunaan wajib diisi.',
            'items.*.jumlah.required' => 'Jumlah keluar wajib diisi.',
            'items.*.jumlah.gt' => 'Jumlah keluar harus lebih dari 0.',
        ]);

        $permintaan = Permintaan::findOrFail($data['id_permintaan']);

        $barangKeluar = $this->stokService->catatBarangKeluar(
            $permintaan,
            $data['items'],
            $data['tanggal'],
            $data['keterangan_penggunaan'],
            Auth::user()
        );

        return redirect()
            ->route('logistik.barang-keluar.index')
            ->with('success', "Barang keluar {$barangKeluar->kode} berhasil dicatat dan stok diperbarui.");
    }
}

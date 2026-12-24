<?php

namespace App\Http\Controllers;

use App\Models\DetailPermintaan;
use App\Models\Material;
use App\Models\Permintaan;
use App\Models\Proyek;
use App\Services\AuditLogger;
use App\Services\StokService;
use App\Support\FormatHelper;
use App\Support\KodeGenerator;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\ValidationException;
use Illuminate\View\View;

class MandorPermintaanController extends Controller
{
    public function __construct(private readonly StokService $stokService) {}

    public function index(Request $request): View
    {
        $search = trim((string) $request->query('q', ''));

        $permintaanList = Permintaan::with(['mandor', 'proyek', 'detail.material'])
            ->where('id_mandor', Auth::id())
            ->when($search !== '', function ($query) use ($search) {
                $query->where(function ($q) use ($search) {
                    $q->where('kode', 'like', "%{$search}%")
                        ->orWhere('status', 'like', "%{$search}%")
                        ->orWhereHas('proyek', fn ($pq) => $pq->where('nama', 'like', "%{$search}%"))
                        ->orWhereHas('detail.material', fn ($mq) => $mq->where('nama', 'like', "%{$search}%"));
                });
            })
            ->orderByDesc('id_permintaan')
            ->get();

        return view('mandor.permintaan.index', compact('permintaanList', 'search'));
    }

    public function create(): View
    {
        $proyekList = Proyek::where('status', 'Aktif')
            ->where('jenis', 'Proyek')
            ->orderBy('nama')
            ->get();

        $materialList = Material::where('status', '!=', 'Nonaktif')
            ->orderBy('nama')
            ->get();

        return view('mandor.permintaan.create', compact('proyekList', 'materialList'));
    }

    public function store(Request $request): RedirectResponse
    {
        $data = $request->validate([
            'id_proyek' => ['required', 'exists:proyek,id_proyek'],
            'tgl_dibutuhkan' => ['nullable', 'date'],
            'catatan_kebutuhan' => ['nullable', 'string'],
            'items' => ['required', 'array', 'min:1'],
            'items.*.id_material' => ['required', 'exists:material,id_material'],
            'items.*.jumlah_diminta' => ['required', 'numeric', 'gt:0'],
        ], [
            'id_proyek.required' => 'Proyek tujuan wajib dipilih.',
            'items.required' => 'Minimal harus ada 1 material yang diminta.',
            'items.*.id_material.required' => 'Material wajib dipilih.',
            'items.*.jumlah_diminta.required' => 'Jumlah diminta wajib diisi.',
            'items.*.jumlah_diminta.gt' => 'Jumlah diminta harus lebih dari 0.',
        ]);

        // Gabungkan jumlah jika material yang sama dipilih lebih dari sekali
        $aggregated = [];
        foreach ($data['items'] as $row) {
            $idMaterial = (int) $row['id_material'];
            $aggregated[$idMaterial] = ($aggregated[$idMaterial] ?? 0) + (float) $row['jumlah_diminta'];
        }

        $materials = Material::whereIn('id_material', array_keys($aggregated))->get()->keyBy('id_material');
        $kurangMessages = [];

        foreach ($aggregated as $idMaterial => $totalDiminta) {
            $mat = $materials->get($idMaterial);
            if (! $mat || $mat->status === 'Nonaktif') {
                $kurangMessages[] = 'Material yang dipilih sudah tidak aktif.';
                continue;
            }

            $tersedia = (float) $mat->stok_saat_ini;
            if ($totalDiminta > $tersedia) {
                $kurangMessages[] = "Stok tidak cukup. {$mat->nama} tersedia "
                    . FormatHelper::angka($tersedia) . " {$mat->satuan}, diminta "
                    . FormatHelper::angka($totalDiminta) . " {$mat->satuan}. Kurangi jumlah.";
            }
        }

        if (! empty($kurangMessages)) {
            throw ValidationException::withMessages([
                'stok_tidak_cukup' => implode(' ', $kurangMessages),
            ]);
        }

        $permintaan = DB::transaction(function () use ($data, $aggregated) {
            $kode = KodeGenerator::next('permintaan', 'kode', 'PRM');

            $permintaan = Permintaan::create([
                'kode' => $kode,
                'tanggal' => now()->toDateString(),
                'tgl_dibutuhkan' => ($data['tgl_dibutuhkan'] ?? null) ?: null,
                'id_mandor' => Auth::id(),
                'id_proyek' => $data['id_proyek'],
                'status' => 'Menunggu Verifikasi',
                'catatan_kebutuhan' => ($data['catatan_kebutuhan'] ?? null) ?: null,
            ]);

            foreach ($aggregated as $idMaterial => $jumlahDiminta) {
                DetailPermintaan::create([
                    'id_permintaan' => $permintaan->id_permintaan,
                    'id_material' => $idMaterial,
                    'jumlah_diminta' => $jumlahDiminta,
                ]);
            }

            return $permintaan;
        });

        $user = Auth::user();
        $this->stokService->kirimNotifikasiPeran(
            'logistik',
            'permintaan_baru',
            "Permintaan baru {$permintaan->kode} dari {$user->nama} menunggu verifikasi."
        );

        AuditLogger::catat($user, 'Mengajukan permintaan material', $permintaan->kode);

        return redirect()
            ->route('mandor.permintaan.index')
            ->with('success', "Permintaan {$permintaan->kode} berhasil dikirim dan menunggu verifikasi logistik.");
    }

    public function show(Permintaan $permintaan): View
    {
        if ($permintaan->id_mandor !== Auth::id()) {
            abort(403, 'Anda hanya dapat melihat permintaan milik Anda sendiri.');
        }

        $permintaan->load(['proyek', 'verifikator', 'detail.material', 'barangKeluar']);

        return view('mandor.permintaan.show', compact('permintaan'));
    }
}

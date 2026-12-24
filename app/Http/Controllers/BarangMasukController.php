<?php

namespace App\Http\Controllers;

use App\Models\BarangMasuk;
use App\Models\Material;
use App\Models\Pemasok;
use App\Services\StokService;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Validator;
use Illuminate\View\View;

class BarangMasukController extends Controller
{
    public function __construct(private readonly StokService $stokService) {}

    public function index(Request $request): View
    {
        $search = trim((string) $request->query('q', ''));

        $barangMasukList = BarangMasuk::with(['pemasok', 'material', 'pengguna'])
            ->when($search !== '', function ($query) use ($search) {
                $query->where(function ($q) use ($search) {
                    $q->where('no_surat_jalan', 'like', "%{$search}%")
                        ->orWhere('kondisi', 'like', "%{$search}%")
                        ->orWhereHas('pemasok', fn ($pq) => $pq->where('nama', 'like', "%{$search}%"))
                        ->orWhereHas('material', fn ($mq) => $mq->where('nama', 'like', "%{$search}%"));
                });
            })
            ->orderByDesc('tanggal')
            ->orderByDesc('id_masuk')
            ->get();

        return view('logistik.barang-masuk.index', compact('barangMasukList', 'search'));
    }

    public function create(): View
    {
        $pemasokList = Pemasok::where('status', 'Aktif')->orderBy('nama')->get();
        $materialList = Material::where('status', '!=', 'Nonaktif')->orderBy('nama')->get();

        return view('logistik.barang-masuk.create', compact('pemasokList', 'materialList'));
    }

    public function store(Request $request): RedirectResponse
    {
        $data = $request->validate($this->rules(), $this->messages());

        $barangMasuk = $this->stokService->catatBarangMasuk($data, Auth::user(), false);

        $pesan = $barangMasuk->kondisi === 'Baik'
            ? "Barang masuk ({$barangMasuk->no_surat_jalan}) berhasil dicatat dan stok diperbarui."
            : "Retur barang ({$barangMasuk->no_surat_jalan}) dicatat. Stok tidak berubah.";

        return redirect()->route('logistik.barang-masuk.index')->with('success', $pesan);
    }

    public function syncOffline(Request $request): JsonResponse
    {
        $entries = $request->input('entries');
        if (! is_array($entries) || count($entries) === 0) {
            return response()->json([
                'message' => 'Tidak ada data offline untuk disinkronkan.',
                'synced' => 0,
            ], 422);
        }

        $synced = 0;
        $errors = [];

        foreach ($entries as $idx => $entry) {
            $validator = Validator::make((array) $entry, $this->rules(), $this->messages());
            if ($validator->fails()) {
                $errors[] = 'Baris ' . ($idx + 1) . ': ' . $validator->errors()->first();
                continue;
            }

            $this->stokService->catatBarangMasuk($validator->validated(), Auth::user(), true);
            $synced++;
        }

        return response()->json([
            'synced' => $synced,
            'errors' => $errors,
            'message' => "{$synced} transaksi offline berhasil disinkronkan ke server.",
        ], count($errors) > 0 && $synced === 0 ? 422 : 200);
    }

    /**
     * @return array<string, array<int, string>>
     */
    private function rules(): array
    {
        return [
            'no_surat_jalan' => ['required', 'string', 'max:50'],
            'id_pemasok' => ['required', 'exists:pemasok,id_pemasok'],
            'id_material' => ['required', 'exists:material,id_material'],
            'jumlah' => ['required', 'numeric', 'gt:0'],
            'harga_satuan' => ['required', 'numeric', 'min:0'],
            'tanggal' => ['required', 'date'],
            'kondisi' => ['required', 'in:Baik,Retur'],
            'catatan' => ['nullable', 'string'],
        ];
    }

    /**
     * @return array<string, string>
     */
    private function messages(): array
    {
        return [
            'no_surat_jalan.required' => 'Nomor surat jalan wajib diisi.',
            'id_pemasok.required' => 'Pemasok wajib dipilih.',
            'id_material.required' => 'Material wajib dipilih.',
            'jumlah.required' => 'Jumlah barang masuk wajib diisi.',
            'jumlah.gt' => 'Jumlah barang masuk harus lebih dari 0.',
            'harga_satuan.required' => 'Harga satuan wajib diisi.',
            'tanggal.required' => 'Tanggal masuk wajib diisi.',
            'kondisi.required' => 'Kondisi barang wajib dipilih.',
        ];
    }
}

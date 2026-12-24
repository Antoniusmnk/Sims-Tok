<?php

namespace App\Http\Controllers;

use App\Models\Material;
use App\Models\MutasiStok;
use App\Models\Proyek;
use App\Services\AuditLogger;
use App\Support\KodeGenerator;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\View\View;

class MaterialController extends Controller
{
    public const KATEGORI_LIST = [
        'Perekat',
        'Besi & Baja',
        'Agregat',
        'Kayu & Bekisting',
        'Bata & Dinding',
        'Cat & Finishing',
        'Listrik & Plumbing',
        'Lainnya',
    ];

    public const SATUAN_LIST = [
        'sak',
        'batang',
        'm3',
        'kg',
        'liter',
        'lembar',
        'unit',
        'buah',
        'meter',
        'roll',
    ];

    public function index(Request $request): View
    {
        $search = trim((string) $request->query('q', ''));

        $materials = Material::with('lokasi')
            ->when($search !== '', function ($query) use ($search) {
                $query->where(function ($q) use ($search) {
                    $q->where('kode', 'like', "%{$search}%")
                        ->orWhere('nama', 'like', "%{$search}%")
                        ->orWhere('kategori', 'like', "%{$search}%")
                        ->orWhere('satuan', 'like', "%{$search}%");
                });
            })
            ->orderBy('kode')
            ->get();

        return view('admin.material.index', compact('materials', 'search'));
    }

    public function create(): View
    {
        $kodeBerikutnya = KodeGenerator::next('material', 'kode', 'MT');
        $lokasiList = Proyek::where('status', 'Aktif')->orderBy('nama')->get();
        $kategoriList = self::KATEGORI_LIST;
        $satuanList = self::SATUAN_LIST;

        return view('admin.material.form', [
            'material' => null,
            'kodeTampil' => 'Otomatis (' . $kodeBerikutnya . ')',
            'lokasiList' => $lokasiList,
            'kategoriList' => $kategoriList,
            'satuanList' => $satuanList,
            'sudahAdaTransaksi' => false,
        ]);
    }

    public function store(Request $request): RedirectResponse
    {
        $data = $request->validate([
            'nama' => ['required', 'string', 'max:255'],
            'kategori' => ['nullable', 'string', 'max:100'],
            'satuan' => ['required', 'string', 'max:50'],
            'stok_awal' => ['nullable', 'numeric', 'min:0'],
            'stok_minimum' => ['required', 'numeric', 'min:0'],
            'harga_satuan' => ['required', 'numeric', 'min:0'],
            'id_lokasi' => ['nullable', 'exists:proyek,id_proyek'],
        ], [
            'nama.required' => 'Nama material wajib diisi.',
            'satuan.required' => 'Satuan wajib dipilih.',
            'stok_minimum.required' => 'Stok minimum wajib diisi.',
            'harga_satuan.required' => 'Harga per satuan wajib diisi.',
        ]);

        $material = new Material([
            'kode' => KodeGenerator::next('material', 'kode', 'MT'),
            'nama' => $data['nama'],
            'kategori' => ($data['kategori'] ?? null) ?: null,
            'satuan' => $data['satuan'],
            'stok_minimum' => $data['stok_minimum'],
            'harga_satuan' => $data['harga_satuan'],
            'stok_saat_ini' => $data['stok_awal'] ?? 0,
            'id_lokasi' => ($data['id_lokasi'] ?? null) ?: null,
            'status' => 'Aman',
        ]);
        $material->status = $material->hitungStatusStok();
        $material->save();

        AuditLogger::catat(Auth::user(), 'Menambah data material', $material->kode . ' - ' . $material->nama);

        return redirect()
            ->route('admin.material.index')
            ->with('success', "Material {$material->nama} ({$material->kode}) berhasil ditambahkan.");
    }

    public function show(Material $material): View
    {
        $material->load('lokasi');

        $riwayat = MutasiStok::where('id_material', $material->id_material)
            ->orderByDesc('tanggal')
            ->orderByDesc('id_mutasi')
            ->get();

        return view('admin.material.show', compact('material', 'riwayat'));
    }

    public function edit(Material $material): View
    {
        $lokasiList = Proyek::where('status', 'Aktif')->orderBy('nama')->get();
        $kategoriList = self::KATEGORI_LIST;
        $satuanList = self::SATUAN_LIST;
        $sudahAdaTransaksi = $this->hasTransactions($material);

        return view('admin.material.form', [
            'material' => $material,
            'kodeTampil' => $material->kode,
            'lokasiList' => $lokasiList,
            'kategoriList' => $kategoriList,
            'satuanList' => $satuanList,
            'sudahAdaTransaksi' => $sudahAdaTransaksi,
        ]);
    }

    public function update(Request $request, Material $material): RedirectResponse
    {
        $sudahAdaTransaksi = $this->hasTransactions($material);

        $rules = [
            'nama' => ['required', 'string', 'max:255'],
            'kategori' => ['nullable', 'string', 'max:100'],
            'satuan' => ['required', 'string', 'max:50'],
            'stok_minimum' => ['required', 'numeric', 'min:0'],
            'harga_satuan' => ['required', 'numeric', 'min:0'],
            'id_lokasi' => ['nullable', 'exists:proyek,id_proyek'],
        ];

        if (! $sudahAdaTransaksi) {
            $rules['stok_awal'] = ['nullable', 'numeric', 'min:0'];
        }

        $data = $request->validate($rules);

        $material->nama = $data['nama'];
        $material->kategori = ($data['kategori'] ?? null) ?: null;
        $material->satuan = $data['satuan'];
        $material->stok_minimum = $data['stok_minimum'];
        $material->harga_satuan = $data['harga_satuan'];
        $material->id_lokasi = ($data['id_lokasi'] ?? null) ?: null;

        if (! $sudahAdaTransaksi && array_key_exists('stok_awal', $data) && $data['stok_awal'] !== null) {
            $material->stok_saat_ini = $data['stok_awal'];
        }

        if ($material->status !== 'Nonaktif') {
            $material->status = $material->hitungStatusStok();
        }

        $material->save();

        AuditLogger::catat(Auth::user(), 'Mengubah data material', $material->kode . ' - ' . $material->nama);

        return redirect()
            ->route('admin.material.index')
            ->with('success', "Data material {$material->nama} berhasil diperbarui.");
    }

    public function toggleStatus(Material $material): RedirectResponse
    {
        if ($material->status === 'Nonaktif') {
            $material->status = 'Aman';
            $material->status = $material->hitungStatusStok();
            $pesan = "Material {$material->nama} diaktifkan kembali.";
            $aktivitas = 'Mengaktifkan material';
        } else {
            $material->status = 'Nonaktif';
            $pesan = "Material {$material->nama} dinonaktifkan.";
            $aktivitas = 'Menonaktifkan material';
        }

        $material->save();
        AuditLogger::catat(Auth::user(), $aktivitas, $material->kode);

        return redirect()->route('admin.material.index')->with('success', $pesan);
    }

    public function destroy(Material $material): RedirectResponse
    {
        if ($this->hasTransactions($material)) {
            return redirect()
                ->route('admin.material.index')
                ->with('error', "Material {$material->nama} sudah memiliki riwayat transaksi dan tidak dapat dihapus. Gunakan Nonaktifkan agar riwayat tetap aman.");
        }

        $ref = $material->kode . ' - ' . $material->nama;
        $material->delete();

        AuditLogger::catat(Auth::user(), 'Menghapus material', $ref);

        return redirect()
            ->route('admin.material.index')
            ->with('success', "Material {$ref} berhasil dihapus.");
    }

    private function hasTransactions(Material $material): bool
    {
        return $material->barangMasuk()->exists()
            || $material->detailPermintaan()->exists()
            || $material->detailKeluar()->exists()
            || $material->mutasiStok()->exists()
            || $material->penyesuaianStok()->exists();
    }
}

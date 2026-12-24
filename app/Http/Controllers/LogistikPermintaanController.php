<?php

namespace App\Http\Controllers;

use App\Models\Permintaan;
use App\Services\AuditLogger;
use App\Services\StokService;
use App\Support\FormatHelper;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\View\View;

class LogistikPermintaanController extends Controller
{
    public function __construct(private readonly StokService $stokService) {}

    public function index(): View
    {
        $permintaanList = Permintaan::with(['mandor', 'proyek', 'detail.material'])
            ->orderByRaw("CASE status WHEN 'Menunggu Verifikasi' THEN 1 WHEN 'Disetujui' THEN 2 WHEN 'Selesai' THEN 3 ELSE 4 END")
            ->orderByDesc('id_permintaan')
            ->get();

        return view('logistik.permintaan.index', compact('permintaanList'));
    }

    public function show(Permintaan $permintaan): View
    {
        $permintaan->load(['mandor', 'proyek', 'verifikator', 'detail.material', 'barangKeluar']);

        return view('logistik.permintaan.show', compact('permintaan'));
    }

    public function verifikasi(Request $request, Permintaan $permintaan): RedirectResponse
    {
        if ($permintaan->status !== 'Menunggu Verifikasi') {
            return redirect()
                ->route('logistik.permintaan.show', $permintaan)
                ->with('error', 'Permintaan ini sudah diverifikasi sebelumnya.');
        }

        $data = $request->validate([
            'keputusan' => ['required', 'in:setujui,tolak'],
            'catatan_penolakan' => ['nullable', 'string', 'max:1000'],
        ]);

        if ($data['keputusan'] === 'tolak') {
            if (trim((string) ($data['catatan_penolakan'] ?? '')) === '') {
                return back()
                    ->withInput()
                    ->withErrors(['catatan_penolakan' => 'Catatan / alasan penolakan wajib diisi jika menolak permintaan.']);
            }

            $permintaan->update([
                'status' => 'Ditolak',
                'id_verifikator' => Auth::id(),
                'catatan_penolakan' => trim($data['catatan_penolakan']),
            ]);

            $this->stokService->kirimNotifikasiPengguna(
                $permintaan->id_mandor,
                'permintaan_ditolak',
                "Permintaan {$permintaan->kode} ditolak: {$permintaan->catatan_penolakan}"
            );

            AuditLogger::catat(Auth::user(), 'Menolak permintaan material', $permintaan->kode);

            return redirect()
                ->route('logistik.permintaan.index')
                ->with('success', "Permintaan {$permintaan->kode} ditolak dan notifikasi dikirim ke mandor.");
        }

        // Validasi stok masih cukup sebelum menyetujui
        $permintaan->load('detail.material');
        $kurang = [];
        foreach ($permintaan->detail as $detail) {
            $mat = $detail->material;
            if ((float) $detail->jumlah_diminta > (float) $mat->stok_saat_ini) {
                $kurang[] = "{$mat->nama} (tersedia " . FormatHelper::angka($mat->stok_saat_ini) . " {$mat->satuan})";
            }
        }

        if (! empty($kurang)) {
            return back()->withInput()->withErrors([
                'stok' => 'Tidak dapat menyetujui karena stok kurang: ' . implode(', ', $kurang) . '. Silakan tolak dengan alasan.',
            ]);
        }

        DB::transaction(function () use ($permintaan) {
            foreach ($permintaan->detail as $detail) {
                $detail->jumlah_disetujui = $detail->jumlah_diminta;
                $detail->save();
            }

            $permintaan->update([
                'status' => 'Disetujui',
                'id_verifikator' => Auth::id(),
                'catatan_penolakan' => null,
            ]);
        });

        $this->stokService->kirimNotifikasiPengguna(
            $permintaan->id_mandor,
            'permintaan_disetujui',
            "Permintaan {$permintaan->kode} disetujui dan sedang disiapkan oleh petugas logistik."
        );

        AuditLogger::catat(Auth::user(), 'Menyetujui permintaan material', $permintaan->kode);

        return redirect()
            ->route('logistik.barang-keluar.create', ['permintaan' => $permintaan->id_permintaan])
            ->with('success', "Permintaan {$permintaan->kode} disetujui. Silakan catat pengeluaran barang.");
    }
}

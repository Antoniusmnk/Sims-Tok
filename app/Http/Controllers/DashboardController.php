<?php

namespace App\Http\Controllers;

use App\Models\AuditLog;
use App\Models\BarangMasuk;
use App\Models\Material;
use App\Models\MutasiStok;
use App\Models\Notifikasi;
use App\Models\Pemasok;
use App\Models\Pengguna;
use App\Models\Permintaan;
use App\Models\Proyek;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\View\View;

class DashboardController extends Controller
{
    public function admin(): View
    {
        $stats = [
            'totalMaterial' => Material::where('status', '!=', 'Nonaktif')->count(),
            'penggunaAktif' => Pengguna::where('status', 'Aktif')->count(),
            'pemasokAktif' => Pemasok::where('status', 'Aktif')->count(),
            'proyekGudang' => Proyek::where('status', 'Aktif')->count(),
        ];

        $aktivitasTerbaru = AuditLog::with('pengguna')
            ->latest('waktu')
            ->limit(10)
            ->get();

        return view('dashboard.admin', compact('stats', 'aktivitasTerbaru'));
    }

    public function logistik(): View
    {
        $materialAktif = Material::where('status', '!=', 'Nonaktif')
            ->orderByRaw("CASE status WHEN 'Kritis' THEN 1 WHEN 'Menipis' THEN 2 WHEN 'Aman' THEN 3 ELSE 4 END")
            ->orderBy('nama')
            ->get();

        $stats = [
            'permintaanMenunggu' => Permintaan::where('status', 'Menunggu Verifikasi')->count(),
            'stokMenipis' => $materialAktif->where('status', 'Menipis')->count(),
            'stokKritis' => $materialAktif->where('status', 'Kritis')->count(),
            'barangMasukHariIni' => BarangMasuk::whereDate('tanggal', today())->count(),
        ];

        return view('dashboard.logistik', compact('stats', 'materialAktif'));
    }

    public function mandor(): View
    {
        /** @var Pengguna $user */
        $user = Auth::user();

        $permintaanQuery = Permintaan::where('id_mandor', $user->id_pengguna);

        $stats = [
            'totalPermintaan' => (clone $permintaanQuery)->count(),
            'menunggu' => (clone $permintaanQuery)->where('status', 'Menunggu Verifikasi')->count(),
            'selesai' => (clone $permintaanQuery)->where('status', 'Selesai')->count(),
            'notifikasi' => Notifikasi::where('id_pengguna', $user->id_pengguna)
                ->where('dibaca', false)
                ->count(),
        ];

        $permintaanTerbaru = Permintaan::with(['mandor', 'proyek', 'detail.material'])
            ->where('id_mandor', $user->id_pengguna)
            ->latest('id_permintaan')
            ->limit(10)
            ->get();

        return view('dashboard.mandor', compact('stats', 'permintaanTerbaru'));
    }

    public function manajemen(): View
    {
        $materialAktif = Material::where('status', '!=', 'Nonaktif')
            ->orderByRaw("CASE status WHEN 'Kritis' THEN 1 WHEN 'Menipis' THEN 2 WHEN 'Aman' THEN 3 ELSE 4 END")
            ->orderBy('nama')
            ->get();

        $totalNilaiStok = (float) $materialAktif->sum(
            fn (Material $m) => (float) $m->stok_saat_ini * (float) $m->harga_satuan
        );

        $stats = [
            'totalNilaiStok' => $totalNilaiStok,
            'stokMenipis' => $materialAktif->where('status', 'Menipis')->count(),
            'stokKritis' => $materialAktif->where('status', 'Kritis')->count(),
            'transaksiMingguIni' => MutasiStok::whereBetween('tanggal', [
                now()->startOfWeek()->toDateString(),
                now()->endOfWeek()->toDateString(),
            ])->count(),
        ];

        return view('dashboard.manajemen', compact('stats', 'materialAktif'));
    }

    public function comingSoon(Request $request): View
    {
        $modul = $request->route()->defaults['modul'] ?? 'Modul Sistem';

        return view('components.coming-soon', compact('modul'));
    }
}

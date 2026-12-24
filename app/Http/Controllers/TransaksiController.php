<?php

namespace App\Http\Controllers;

use App\Models\MutasiStok;
use Barryvdh\DomPDF\Facade\Pdf;
use Illuminate\Http\Request;
use Illuminate\Http\Response;
use Illuminate\Support\Facades\Auth;
use Illuminate\View\View;

class TransaksiController extends Controller
{
    private function routePrefix(): string
    {
        return Auth::user()?->peran === 'manajemen' ? 'manajemen' : 'logistik';
    }

    public function index(Request $request): View
    {
        [$dari, $sampai, $jenis, $transaksi] = $this->filteredData($request);

        return view('shared.transaksi.index', [
            'transaksi' => $transaksi,
            'dari' => $dari,
            'sampai' => $sampai,
            'jenis' => $jenis,
            'routePrefix' => $this->routePrefix(),
        ]);
    }

    public function exportPdf(Request $request): Response
    {
        [$dari, $sampai, $jenis, $transaksi] = $this->filteredData($request);

        $pdf = Pdf::loadView('pdf.daftar-transaksi', [
            'transaksi' => $transaksi,
            'dari' => $dari,
            'sampai' => $sampai,
            'jenis' => $jenis,
        ])->setPaper('a4', 'portrait');

        return $pdf->download('SIM-STOK-Daftar-Transaksi.pdf');
    }

    /**
     * @return array{0: string, 1: string, 2: string, 3: \Illuminate\Database\Eloquent\Collection<int, MutasiStok>}
     */
    private function filteredData(Request $request): array
    {
        $dari = (string) $request->query('dari', now()->startOfMonth()->toDateString());
        $sampai = (string) $request->query('sampai', now()->toDateString());
        $jenis = (string) $request->query('jenis', 'Semua');

        $transaksi = MutasiStok::with('material')
            ->when($dari !== '', fn ($q) => $q->whereDate('tanggal', '>=', $dari))
            ->when($sampai !== '', fn ($q) => $q->whereDate('tanggal', '<=', $sampai))
            ->when(in_array($jenis, ['Masuk', 'Keluar', 'Penyesuaian'], true), fn ($q) => $q->where('jenis', $jenis))
            ->orderByDesc('tanggal')
            ->orderByDesc('id_mutasi')
            ->get();

        return [$dari, $sampai, $jenis, $transaksi];
    }
}

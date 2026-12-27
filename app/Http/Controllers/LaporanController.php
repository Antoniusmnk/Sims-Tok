<?php

namespace App\Http\Controllers;

use App\Models\DetailKeluar;
use App\Models\Material;
use App\Models\MutasiStok;
use Barryvdh\DomPDF\Facade\Pdf;
use Illuminate\Http\Request;
use Illuminate\Http\Response;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\Auth;
use Illuminate\View\View;

class LaporanController extends Controller
{
    private function routePrefix(): string
    {
        return Auth::user()?->peran === 'manajemen' ? 'manajemen' : 'logistik';
    }

    public function index(Request $request): View
    {
        $payload = $this->buildReportData($request);

        return view('shared.laporan.index', array_merge($payload, [
            'routePrefix' => $this->routePrefix(),
        ]));
    }

    public function exportPdf(Request $request): Response
    {
        $payload = $this->buildReportData($request);

        $pdf = Pdf::loadView('pdf.laporan', $payload)->setPaper('a4', 'portrait');

        $slug = match ($payload['tab']) {
            'mutasi' => 'Mutasi-Barang',
            'pemakaian' => 'Pemakaian-Material',
            default => 'Stok-Material',
        };

        return $pdf->download("SIM-STOK-Laporan-{$slug}.pdf");
    }

    /**
     * @return array<string, mixed>
     */
    private function buildReportData(Request $request): array
    {
        $tab = in_array($request->query('tab'), ['stok', 'mutasi', 'pemakaian'], true)
            ? (string) $request->query('tab')
            : 'stok';

        $dari = (string) $request->query('dari', now()->startOfMonth()->toDateString());
        $sampai = (string) $request->query('sampai', now()->toDateString());
        $idMaterial = (string) $request->query('id_material', '');

        $materials = Material::where('status', '!=', 'Nonaktif')->orderBy('nama')->get();
        $filteredMaterials = $idMaterial !== ''
            ? $materials->where('id_material', (int) $idMaterial)->values()
            : $materials;

        $rows = collect();

        if ($tab === 'stok') {
            $rows = $this->buildStokRows($filteredMaterials, $dari, $sampai);
        } elseif ($tab === 'mutasi') {
            $rows = MutasiStok::with('material')
                ->when($dari !== '', fn ($q) => $q->whereDate('tanggal', '>=', $dari))
                ->when($sampai !== '', fn ($q) => $q->whereDate('tanggal', '<=', $sampai))
                ->when($idMaterial !== '', fn ($q) => $q->where('id_material', (int) $idMaterial))
                ->orderBy('tanggal')
                ->orderBy('id_mutasi')
                ->get();
        } else {
            $rows = $this->buildPemakaianRows($dari, $sampai, $idMaterial);
        }

        return [
            'tab' => $tab,
            'dari' => $dari,
            'sampai' => $sampai,
            'idMaterial' => $idMaterial,
            'materials' => $materials,
            'rows' => $rows,
        ];
    }

    /**
     * @param  Collection<int, Material>  $materials
     * @return Collection<int, array<string, mixed>>
     */
    private function buildStokRows(Collection $materials, string $dari, string $sampai): Collection
    {
        return $materials->map(function (Material $mat) use ($dari, $sampai) {
            $mutasiPeriode = MutasiStok::where('id_material', $mat->id_material)
                ->when($dari !== '', fn ($q) => $q->whereDate('tanggal', '>=', $dari))
                ->when($sampai !== '', fn ($q) => $q->whereDate('tanggal', '<=', $sampai))
                ->get();

            $masuk = (float) $mutasiPeriode->where('jenis', 'Masuk')->sum('jumlah');
            $keluar = (float) $mutasiPeriode->where('jenis', 'Keluar')->sum('jumlah');
            $penyesuaian = (float) $mutasiPeriode->where('jenis', 'Penyesuaian')->sum('jumlah');

            // Rekonstruksi stok pada akhir periode bila filter sampai < hari ini
            $mutasiSesudah = $sampai !== ''
                ? MutasiStok::where('id_material', $mat->id_material)
                    ->whereDate('tanggal', '>', $sampai)
                    ->get()
                : collect();

            $deltaSesudah = (float) $mutasiSesudah->where('jenis', 'Masuk')->sum('jumlah')
                - (float) $mutasiSesudah->where('jenis', 'Keluar')->sum('jumlah')
                + (float) $mutasiSesudah->where('jenis', 'Penyesuaian')->sum('jumlah');

            $stokAkhir = (float) $mat->stok_saat_ini - $deltaSesudah;
            $stokAwal = $stokAkhir - $masuk + $keluar - $penyesuaian;

            return [
                'material' => $mat->nama,
                'satuan' => $mat->satuan,
                'stok_awal' => $stokAwal,
                'masuk' => $masuk,
                'keluar' => $keluar,
                'penyesuaian' => $penyesuaian,
                'stok_akhir' => $stokAkhir,
                'nilai' => $stokAkhir * (float) $mat->harga_satuan,
            ];
        });
    }

    /**
     * @return Collection<int, array<string, mixed>>
     */
    private function buildPemakaianRows(string $dari, string $sampai, string $idMaterial): Collection
    {
        $details = DetailKeluar::with(['barangKeluar.permintaan.proyek', 'material'])
            ->whereHas('barangKeluar', function ($q) use ($dari, $sampai) {
                $q->when($dari !== '', fn ($dq) => $dq->whereDate('tanggal', '>=', $dari))
                    ->when($sampai !== '', fn ($dq) => $dq->whereDate('tanggal', '<=', $sampai));
            })
            ->when($idMaterial !== '', fn ($q) => $q->where('id_material', (int) $idMaterial))
            ->get();

        return $details
            ->groupBy(function (DetailKeluar $d) {
                $proyekId = $d->barangKeluar?->permintaan?->id_proyek ?? 0;

                return $proyekId . '-' . $d->id_material;
            })
            ->map(function (Collection $group) {
                /** @var DetailKeluar $first */
                $first = $group->first();
                $totalDipakai = (float) $group->sum('jumlah');
                $totalBiaya = (float) $group->sum(fn (DetailKeluar $d) => (float) $d->jumlah * (float) $d->harga_satuan);
                $hargaSatuan = $totalDipakai > 0 ? ($totalBiaya / $totalDipakai) : (float) $first->harga_satuan;

                return [
                    'proyek' => $first->barangKeluar?->permintaan?->proyek?->nama ?? '-',
                    'material' => $first->material?->nama ?? '-',
                    'satuan' => $first->material?->satuan ?? '',
                    'total_dipakai' => $totalDipakai,
                    'harga_satuan' => $hargaSatuan,
                    'biaya' => $totalBiaya,
                ];
            })
            ->values();
    }
}

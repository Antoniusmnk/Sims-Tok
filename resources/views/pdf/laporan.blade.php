<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>SIM-STOK - Laporan</title>
    <style>
        body { font-family: DejaVu Sans, sans-serif; color: #1e293b; font-size: 12px; margin: 28px; }
        .header { text-align: center; margin-bottom: 24px; }
        .header h1 { font-size: 18px; margin: 0 0 4px 0; color: #0f172a; }
        .header h2 { font-size: 13px; margin: 0 0 4px 0; color: #0f172a; font-weight: bold; }
        .header p { font-size: 11px; margin: 0; color: #64748b; }
        table { width: 100%; border-collapse: collapse; margin-top: 12px; }
        th { background-color: #dce8ff; color: #1e40af; font-weight: bold; text-align: left; padding: 9px 10px; font-size: 11px; }
        td { padding: 9px 10px; border-bottom: 1px solid #e2e8f0; font-size: 11px; }
        .footer { position: fixed; bottom: 0; left: 0; right: 0; font-size: 10px; color: #64748b; }
    </style>
</head>
<body>
    @php
        $judul = match ($tab) {
            'mutasi' => 'Laporan Mutasi Barang',
            'pemakaian' => 'Laporan Pemakaian Material',
            default => 'Laporan Stok Material',
        };
    @endphp
    <div class="header">
        <h1>SIM-STOK</h1>
        <h2>{{ $judul }}</h2>
        <p>Periode {{ $dari }} s.d. {{ $sampai }}</p>
    </div>

    @if($tab === 'stok')
        <table>
            <thead>
                <tr>
                    <th>Material</th>
                    <th>Satuan</th>
                    <th>Stok Awal</th>
                    <th>Masuk</th>
                    <th>Keluar</th>
                    <th>Penyesuaian</th>
                    <th>Stok Akhir</th>
                    <th>Nilai (Rp)</th>
                </tr>
            </thead>
            <tbody>
                @forelse($rows as $row)
                    @php
                        $penyesuaianPrefix = $row['penyesuaian'] > 0 ? '+' : '';
                    @endphp
                    <tr>
                        <td>{{ $row['material'] }}</td>
                        <td>{{ $row['satuan'] }}</td>
                        <td>{{ \App\Support\FormatHelper::angka($row['stok_awal']) }}</td>
                        <td>{{ \App\Support\FormatHelper::angka($row['masuk']) }}</td>
                        <td>{{ \App\Support\FormatHelper::angka($row['keluar']) }}</td>
                        <td>{{ $penyesuaianPrefix }}{{ \App\Support\FormatHelper::angka($row['penyesuaian']) }}</td>
                        <td>{{ \App\Support\FormatHelper::angka($row['stok_akhir']) }}</td>
                        <td>{{ number_format($row['nilai'], 0, ',', '.') }}</td>
                    </tr>
                @empty
                    <tr><td colspan="8" style="text-align:center; color:#94a3b8;">Tidak ada data.</td></tr>
                @endforelse
            </tbody>
        </table>
    @elseif($tab === 'mutasi')
        <table>
            <thead>
                <tr>
                    <th>Tanggal</th>
                    <th>Material</th>
                    <th>Jenis</th>
                    <th>Jumlah</th>
                    <th>Referensi</th>
                    <th>Nilai (Rp)</th>
                </tr>
            </thead>
            <tbody>
                @forelse($rows as $trx)
                    @php
                        $prefix = match ($trx->jenis) {
                            'Masuk' => '+',
                            'Keluar' => '-',
                            default => ((float) $trx->jumlah >= 0 ? '+' : ''),
                        };
                    @endphp
                    <tr>
                        <td>{{ \App\Support\FormatHelper::tanggal($trx->tanggal) }}</td>
                        <td>{{ $trx->material?->nama ?? '-' }}</td>
                        <td>{{ $trx->jenis }}</td>
                        <td>{{ $prefix }}{{ \App\Support\FormatHelper::angka($trx->jumlah) }} {{ $trx->material?->satuan }}</td>
                        <td>{{ $trx->referensi }}</td>
                        <td>{{ number_format((float) $trx->nilai, 0, ',', '.') }}</td>
                    </tr>
                @empty
                    <tr><td colspan="6" style="text-align:center; color:#94a3b8;">Tidak ada data.</td></tr>
                @endforelse
            </tbody>
        </table>
    @else
        <table>
            <thead>
                <tr>
                    <th>Proyek</th>
                    <th>Material</th>
                    <th>Total Dipakai</th>
                    <th>Harga Satuan (Rp)</th>
                    <th>Biaya (Rp)</th>
                </tr>
            </thead>
            <tbody>
                @forelse($rows as $row)
                    <tr>
                        <td>{{ $row['proyek'] }}</td>
                        <td>{{ $row['material'] }}</td>
                        <td>{{ \App\Support\FormatHelper::angka($row['total_dipakai']) }} {{ $row['satuan'] }}</td>
                        <td>{{ number_format($row['harga_satuan'], 0, ',', '.') }}</td>
                        <td>{{ number_format($row['biaya'], 0, ',', '.') }}</td>
                    </tr>
                @empty
                    <tr><td colspan="5" style="text-align:center; color:#94a3b8;">Tidak ada data.</td></tr>
                @endforelse
            </tbody>
        </table>
    @endif

    <div class="footer">
        Dicetak dari SIM-STOK - {{ \App\Support\FormatHelper::tanggal(now()) }}
    </div>
</body>
</html>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>SIM-STOK - Laporan Daftar Transaksi</title>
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
    <div class="header">
        <h1>SIM-STOK</h1>
        <h2>Laporan Daftar Transaksi</h2>
        <p>Periode {{ $dari }} s.d. {{ $sampai }} ({{ $jenis }})</p>
    </div>

    <table>
        <thead>
            <tr>
                <th>Kode</th>
                <th>Tanggal</th>
                <th>Jenis</th>
                <th>Material</th>
                <th>Jumlah</th>
                <th>Nilai (Rp)</th>
            </tr>
        </thead>
        <tbody>
            @forelse($transaksi as $trx)
                @php
                    $prefix = match ($trx->jenis) {
                        'Masuk' => '+',
                        'Keluar' => '-',
                        default => ((float) $trx->jumlah >= 0 ? '+' : ''),
                    };
                @endphp
                <tr>
                    <td>{{ $trx->kode ?? $trx->referensi }}</td>
                    <td>{{ \App\Support\FormatHelper::tanggal($trx->tanggal) }}</td>
                    <td>{{ $trx->jenis }}</td>
                    <td>{{ $trx->material?->nama ?? '-' }}</td>
                    <td>{{ $prefix }}{{ \App\Support\FormatHelper::angka($trx->jumlah) }} {{ $trx->material?->satuan }}</td>
                    <td>{{ number_format((float) $trx->nilai, 0, ',', '.') }}</td>
                </tr>
            @empty
                <tr>
                    <td colspan="6" style="text-align:center; color:#94a3b8;">Tidak ada transaksi pada periode ini.</td>
                </tr>
            @endforelse
        </tbody>
    </table>

    <div class="footer">
        Dicetak dari SIM-STOK - {{ \App\Support\FormatHelper::tanggal(now()) }}
    </div>
</body>
</html>

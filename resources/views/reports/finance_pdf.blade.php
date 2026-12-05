<!DOCTYPE html>
<html>
<head>
    <meta charset="UTF-8">
    <title>Laporan Keuangan RuangPanitia</title>
    <style>
        body { font-family: sans-serif; font-size: 12px; color: #1e293b; }
        .kop { text-align: center; border-bottom: 3px double #000; padding-bottom: 10px; margin-bottom: 18px; }
        .kop h2 { margin: 0; font-size: 16px; text-transform: uppercase; }
        .kop p { margin: 3px 0 0; font-size: 11px; color: #475569; }
        .meta { margin-bottom: 14px; font-size: 11px; }
        table { width: 100%; border-collapse: collapse; margin-bottom: 16px; }
        th, td { border: 1px solid #94a3b8; padding: 7px 8px; text-align: left; }
        th { background-color: #f1f5f9; font-weight: bold; }
        .text-right { text-align: right; }
        .summary { width: 50%; margin-left: auto; }
    </style>
</head>
<body>
    <div class="kop">
        <h2>ORGANISASI SISWA INTRA SEKOLAH (OSIS)<br>SMK NEGERI 4 BOJONEGORO</h2>
        <p>Sistem Informasi Manajemen Kepanitiaan — RuangPanitia</p>
    </div>

    <h3 style="text-align: center; margin-bottom: 4px;">LAPORAN PERTANGGUNGJAWABAN KEUANGAN</h3>
    <div class="meta" style="text-align: center;">
        Periode: {{ ($startDate && $endDate) ? "$startDate s/d $endDate" : "Semua Periode" }} |
        Dicetak pada: {{ now()->format('d/m/Y H:i') }} WIB
    </div>

    <table>
        <thead>
            <tr>
                <th style="width: 5%;">No</th>
                <th style="width: 14%;">Tanggal</th>
                <th style="width: 15%;">Kategori</th>
                <th>Keterangan Transaksi</th>
                <th style="width: 12%;">Jenis</th>
                <th style="width: 18%;" class="text-right">Nominal (Rp)</th>
            </tr>
        </thead>
        <tbody>
            @forelse($finances as $i => $f)
                <tr>
                    <td>{{ $i + 1 }}</td>
                    <td>{{ $f->transaction_date }}</td>
                    <td>{{ $f->category }}</td>
                    <td>{{ $f->description }}</td>
                    <td>{{ strtoupper($f->type) }}</td>
                    <td class="text-right">{{ number_format($f->amount, 0, ',', '.') }}</td>
                </tr>
            @empty
                <tr><td colspan="6" style="text-align: center;">Tidak ada data transaksi pada periode ini.</td></tr>
            @endforelse
        </tbody>
    </table>

    <table class="summary">
        <tr>
            <th>Total Pemasukan</th>
            <td class="text-right">Rp {{ number_format($totalMasuk, 0, ',', '.') }}</td>
        </tr>
        <tr>
            <th>Total Pengeluaran</th>
            <td class="text-right">Rp {{ number_format($totalKeluar, 0, ',', '.') }}</td>
        </tr>
        <tr>
            <th>Sisa Saldo Kas</th>
            <td class="text-right"><strong>Rp {{ number_format($sisaSaldo, 0, ',', '.') }}</strong></td>
        </tr>
    </table>
</body>
</html>
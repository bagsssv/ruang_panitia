<!DOCTYPE html>
<html>
<head>
    <meta charset="UTF-8">
    <title>Laporan Rekapitulasi Auto-LPJ</title>
    <style>
        body { font-family: sans-serif; font-size: 12px; color: #1e293b; }
        .kop { text-align: center; border-bottom: 3px double #000; padding-bottom: 10px; margin-bottom: 18px; }
        .kop h2 { margin: 0; font-size: 16px; text-transform: uppercase; }
        .kop p { margin: 3px 0 0; font-size: 11px; color: #475569; }
        table { width: 100%; border-collapse: collapse; margin-top: 12px; }
        th, td { border: 1px solid #94a3b8; padding: 7px 8px; text-align: left; }
        th { background-color: #f1f5f9; }
        .text-right { text-align: right; }
    </style>
</head>
<body>
    <div class="kop">
        <h2>ORGANISASI SISWA INTRA SEKOLAH (OSIS)<br>SMK NEGERI 4 BOJONEGORO</h2>
        <p>Laporan Rekapitulasi Administrasi & Auto-LPJ — RuangPanitia</p>
    </div>

    <h3 style="text-align: center; margin-bottom: 4px;">REKAPITULASI PENGAJUAN PROPOSAL & SURAT PEMINJAMAN</h3>
    <p style="text-align: center; font-size: 11px; margin-top: 0;">
        Periode: {{ ($startDate && $endDate) ? "$startDate s/d $endDate" : "Semua Periode" }} |
        Tanggal Cetak: {{ now()->format('d/m/Y H:i') }} WIB
    </p>

    <table>
        <thead>
            <tr>
                <th>No</th>
                <th>Nomor Surat</th>
                <th>Judul Kegiatan / Surat</th>
                <th>Jenis</th>
                <th>Tgl Acara</th>
                <th>Pengaju</th>
                <th>Status</th>
            </tr>
        </thead>
        <tbody>
            @forelse($documents as $i => $d)
                <tr>
                    <td>{{ $i + 1 }}</td>
                    <td>{{ $d->doc_number }}</td>
                    <td>{{ $d->title }}</td>
                    <td>{{ $d->type === 'proposal' ? 'Proposal' : 'Peminjaman' }}</td>
                    <td>{{ $d->event_date }}</td>
                    <td>{{ $d->creator_name }}</td>
                    <td>{{ strtoupper(str_replace('_', ' ', $d->status)) }}</td>
                </tr>
            @empty
                <tr><td colspan="7" style="text-align: center;">Tidak ada data dokumen.</td></tr>
            @endforelse
        </tbody>
    </table>

    <p style="text-align: right; margin-top: 14px;">
        <strong>Total Estimasi Anggaran (RAB) Terdaftar: Rp {{ number_format($totalAnggaran, 0, ',', '.') }}</strong>
    </p>
</body>
</html>
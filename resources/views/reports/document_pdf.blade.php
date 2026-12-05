<!DOCTYPE html>
<html>
<head>
    <meta charset="UTF-8">
    <title>{{ $document->doc_number }}</title>
    <style>
        body { font-family: sans-serif; font-size: 12px; color: #000; line-height: 1.5; }
        .kop { text-align: center; border-bottom: 3px double #000; padding-bottom: 8px; margin-bottom: 18px; }
        .kop h2 { margin: 0; font-size: 16px; }
        .kop p { margin: 2px 0 0; font-size: 11px; }
        table.items { width: 100%; border-collapse: collapse; margin: 14px 0; }
        table.items th, table.items td { border: 1px solid #000; padding: 6px 8px; }
        table.items th { background: #f1f5f9; }
        table.ttd { width: 100%; margin-top: 30px; text-align: center; border: none; }
        table.ttd td { border: none; vertical-align: bottom; padding: 8px; }
    </style>
</head>
<body>
    <div class="kop">
        <h2>ORGANISASI SISWA INTRA SEKOLAH (OSIS)<br>SMK NEGERI 4 BOJONEGORO</h2>
        <p>Sekretariat OSIS • Dicetak melalui Sistem RuangPanitia</p>
    </div>

    <p>
        <strong>Nomor:</strong> {{ $document->doc_number }}<br>
        <strong>Perihal:</strong> {{ $document->title }}<br>
        <strong>Kepada Yth.:</strong> {{ $document->target_recipient }}<br>
        <strong>Tanggal Pelaksanaan:</strong> {{ \Carbon\Carbon::parse($document->event_date)->format('d F Y') }}
    </p>

    <p>Dengan hormat, bersama surat ini kami mengajukan permohonan / rincian kebutuhan untuk pelaksanaan kegiatan dimaksud sebagai berikut:</p>

    <table class="items">
        <thead>
            <tr>
                <th>No</th>
                <th>Nama Barang / Rincian Kebutuhan</th>
                <th>Jumlah</th>
                <th>Harga Satuan</th>
                <th>Subtotal</th>
            </tr>
        </thead>
        <tbody>
            @foreach($items as $i => $item)
                <tr>
                    <td>{{ $i + 1 }}</td>
                    <td>{{ $item->item_name }}</td>
                    <td>{{ $item->qty }}</td>
                    <td>Rp {{ number_format($item->unit_price, 0, ',', '.') }}</td>
                    <td>Rp {{ number_format($item->subtotal, 0, ',', '.') }}</td>
                </tr>
            @endforeach
        </tbody>
    </table>

    <p>Demikian pengajuan ini kami sampaikan. Atas perhatian dan persetujuannya kami ucapkan terima kasih.</p>

    <table class="ttd">
        <tr>
            @foreach($approvals as $app)
                <td>
                    <p style="margin-bottom: 4px;">Mengetahui,<br><strong>{{ ucfirst($app->approver_role) }}</strong></p>
                    <div style="height: 65px;">
                        @if($app->status === 'approved' && $app->signature_path && file_exists(public_path('storage/' . $app->signature_path)))
                            <img src="{{ public_path('storage/' . $app->signature_path) }}" style="max-height: 60px;">
                        @elseif($app->status === 'approved')
                            <br><em>[TTD Digital Sah]</em>
                        @else
                            <br><span style="color: #94a3b8;">(Belum ACC)</span>
                        @endif
                    </div>
                    <p style="margin-top: 4px;"><u>{{ $app->approver_name ?? '........................' }}</u></p>
                </td>
            @endforeach
        </tr>
    </table>
</body>
</html>
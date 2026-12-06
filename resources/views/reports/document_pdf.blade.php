<!DOCTYPE html>
<html>
<head>
    <meta charset="UTF-8">
    <title>{{ $document->doc_number }}</title>
    <style>
        body { font-family: sans-serif; font-size: 12px; color: #000; line-height: 1.5; }
        .kop { text-align: center; border-bottom: 3px double #000; padding-bottom: 8px; margin-bottom: 16px; }
        .kop h2 { margin: 0; font-size: 15px; text-transform: uppercase; }
        .kop p { margin: 2px 0 0; font-size: 10px; }
        h3.judul-prop { text-align: center; font-size: 14px; text-transform: uppercase; margin: 10px 0 2px; }
        p.sub-prop { text-align: center; font-size: 11px; font-weight: bold; margin: 0 0 14px; }
        .bab-title { font-weight: bold; margin: 10px 0 3px; text-transform: uppercase; font-size: 11px; }
        table.items { width: 100%; border-collapse: collapse; margin: 10px 0; font-size: 11px; }
        table.items th, table.items td { border: 1px solid #000; padding: 5px 7px; }
        table.items th { background: #f1f5f9; }
        table.ttd { width: 100%; margin-top: 24px; text-align: center; border: none; font-size: 11px; }
        table.ttd td { border: none; vertical-align: bottom; padding: 6px; }
    </style>
</head>
<body>
    <div class="kop">
        <h2>ORGANISASI SISWA INTRA SEKOLAH (OSIS)<br>SMK NEGERI 4 BOJONEGORO</h2>
        <p>Jalan Raya Surabaya, Desa Sukowati, Kapas 62181 • Telp./Fax. (0353) 892418 • Web: www.smkn4bojonegoro.sch.id</p>
    </div>

    @if($document->type === 'surat_peminjaman')
        <!-- ================= CETAK PDF SURAT PEMINJAMAN ALAT ================= -->
        <p>
            <strong>Nomor:</strong> {{ $document->doc_number }}<br>
            <strong>Perihal:</strong> {{ $document->title }}<br><br>
            Kepada Yth.<br>
            <strong>{{ $document->target_recipient }}</strong><br>
            di Tempat
        </p>

        <p style="text-align: justify;">{{ $document->letter_body }}</p>

        <p>
            <strong>Hari / Tanggal:</strong> {{ \Carbon\Carbon::parse($document->event_date)->format('d F Y') }}<br>
            <strong>Waktu:</strong> {{ $document->event_time ?? '-' }}<br>
            <strong>Tempat:</strong> {{ $document->event_location ?? '-' }}
        </p>

        <p style="margin-bottom: 4px;">Adapun daftar sarana dan prasarana yang kami pinjam adalah sebagai berikut:</p>
        <table class="items">
            <thead>
                <tr>
                    <th style="width: 8%; text-align: center;">No</th>
                    <th>Nama Barang / Ruangan</th>
                    <th style="width: 20%; text-align: center;">Jumlah</th>
                </tr>
            </thead>
            <tbody>
                @foreach($items as $i => $item)
                    <tr>
                        <td style="text-align: center;">{{ $i + 1 }}</td>
                        <td>{{ $item->item_name }}</td>
                        <td style="text-align: center;">{{ $item->qty }} unit</td>
                    </tr>
                @endforeach
            </tbody>
        </table>

        <p>Demikian surat permohonan ini kami sampaikan. Atas perhatian dan izin yang diberikan kami ucapkan terima kasih.</p>
    @else
        <!-- ================= CETAK PDF PROPOSAL KEGIATAN OSIS ================= -->
        <h3 class="judul-prop">{{ $document->title }}</h3>
        <p class="sub-prop">TAHUN PELAJARAN {{ $document->academic_year ?? '2026/2027' }}</p>

        <div class="bab-title">A. Latar Belakang</div>
        <p style="text-align: justify; margin-top: 0;">{{ $document->background }}</p>

        <div class="bab-title">B. Dasar & Tujuan Kegiatan</div>
        <p style="white-space: pre-line; margin-top: 0;">{{ $document->basis_and_goals }}</p>

        <div class="bab-title">C. Tema, Peserta & Waktu Pelaksanaan</div>
        <p style="margin-top: 0;">
            <strong>Tema Kegiatan:</strong> {{ $document->event_theme }}<br>
            <strong>Peserta & Konsep:</strong> {{ $document->participants_concept }}<br>
            <strong>Tanggal & Waktu:</strong> {{ \Carbon\Carbon::parse($document->event_date)->format('d F Y') }} ({{ $document->event_time }})<br>
            <strong>Tempat:</strong> {{ $document->event_location }}
        </p>

        <div class="bab-title">D. Susunan Acara</div>
        <p style="white-space: pre-line; margin-top: 0;">{{ $document->rundown }}</p>

        <div class="bab-title">E. Rencana Anggaran Belanja (RAB)</div>
        <table class="items">
            <thead>
                <tr>
                    <th style="width: 6%;">No</th>
                    <th style="width: 20%;">Pos / Kategori</th>
                    <th>Uraian Kebutuhan</th>
                    <th style="width: 10%; text-align: center;">Jml</th>
                    <th style="width: 18%; text-align: right;">Nilai Satuan</th>
                    <th style="width: 20%; text-align: right;">Subtotal</th>
                </tr>
            </thead>
            <tbody>
                @foreach($items as $i => $item)
                    <tr>
                        <td style="text-align: center;">{{ $i + 1 }}</td>
                        <td>{{ $item->item_category ?? 'Umum' }}</td>
                        <td>{{ $item->item_name }}</td>
                        <td style="text-align: center;">{{ $item->qty }}</td>
                        <td style="text-align: right;">Rp {{ number_format($item->unit_price, 0, ',', '.') }}</td>
                        <td style="text-align: right;">Rp {{ number_format($item->subtotal, 0, ',', '.') }}</td>
                    </tr>
                @endforeach
                <tr style="background: #f1f5f9; font-weight: bold;">
                    <td colspan="5" style="text-align: right;">JUMLAH TOTAL ANGGARAN</td>
                    <td style="text-align: right;">Rp {{ number_format($items->sum('subtotal'), 0, ',', '.') }}</td>
                </tr>
            </tbody>
        </table>

        <div class="bab-title">F. Penutup</div>
        <p style="text-align: justify; margin-top: 0;">Demikian proposal kegiatan ini kami ajukan agar dapat diketahui dan ditindaklanjuti. Atas perhatian dan dukungan dari berbagai pihak kami ucapkan terima kasih.</p>
    @endif

    <!-- Lembar Pengesahan TTD Digital -->
    <table class="ttd">
        <tr>
            @foreach($approvals as $app)
                <td>
                    <p style="margin-bottom: 4px;">Mengetahui,<br><strong>{{ ucfirst($app->approver_role) }}</strong></p>
                    <div style="height: 60px;">
                        @if($app->status === 'approved' && $app->signature_path && file_exists(public_path('storage/' . $app->signature_path)))
                            <img src="{{ public_path('storage/' . $app->signature_path) }}" style="max-height: 55px;">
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
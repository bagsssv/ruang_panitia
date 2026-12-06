@extends('layouts.app')

@section('title', 'Buat Surat Peminjaman / Proposal')

@section('content')
    <div class="mb-6 flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4">
        <div>
            <a href="{{ route('documents.index') }}" class="text-xs font-semibold text-[#4F46E5] hover:underline">&larr; Kembali ke Pusat Dokumen</a>
            <h2 class="text-2xl font-bold text-slate-900 mt-1">Buat Dokumen Administrasi OSIS</h2>
            <p class="text-sm text-slate-500 mt-0.5">Pilih jenis dokumen di bawah ini — struktur form dan pratinjau otomatis menyesuaikan.</p>
        </div>

        <!-- Switcher Mode Dokumen -->
        <div class="inline-flex p-1 rounded-xl bg-slate-200/80 border border-slate-300/70">
            <button type="button" id="btnModeSurat" onclick="switchMode('surat_peminjaman')"
                class="px-4 py-2 rounded-lg text-xs font-bold bg-[#4F46E5] text-white shadow-sm transition">
                1. Surat Peminjaman Alat
            </button>
            <button type="button" id="btnModeProposal" onclick="switchMode('proposal')"
                class="px-4 py-2 rounded-lg text-xs font-bold text-slate-600 hover:text-slate-900 transition">
                2. Proposal Kegiatan (RAB)
            </button>
        </div>
    </div>

    @if($errors->any())
        <div class="mb-5 p-4 rounded-xl bg-rose-50 border border-rose-200 text-rose-700 text-sm">
            @foreach($errors->all() as $err) <p>• {{ $err }}</p> @endforeach
        </div>
    @endif

    <div class="grid grid-cols-1 xl:grid-cols-12 gap-6 items-start">
        <!-- KOLOM KIRI: FORM DINAMIS -->
        <form action="{{ route('documents.store') }}" method="POST" class="xl:col-span-7 bg-white p-6 rounded-2xl border border-[#E2E8F0] shadow-sm space-y-5">
            @csrf
            <input type="hidden" id="docTypeInput" name="type" value="surat_peminjaman">

            <!-- FORM MODE 1: SURAT PEMINJAMAN ALAT / RUANGAN -->
            <div id="formSuratSection" class="space-y-4">
                <div class="pb-2 border-b border-slate-100">
                    <span class="text-[11px] font-bold uppercase tracking-wider text-[#4F46E5]">Format Surat Peminjaman Sarpras</span>
                </div>

                <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                    <div>
                        <label class="block text-xs font-semibold text-slate-700 mb-1">Kepada Yth. (Tujuan Surat)</label>
                        <input type="text" id="suratRecipient" name="target_recipient" oninput="syncSuratPreview()"
                            value="Waka Sarana & Prasarana SMKN 4 Bojonegoro"
                            class="w-full px-3.5 py-2.5 rounded-xl border border-slate-300 text-sm">
                    </div>
                    <div>
                        <label class="block text-xs font-semibold text-slate-700 mb-1">Perihal / Judul Peminjaman</label>
                        <input type="text" id="suratTitle" name="title" oninput="syncSuratPreview()"
                            placeholder="Contoh: Permohonan Peminjaman Aula & Sound System"
                            class="w-full px-3.5 py-2.5 rounded-xl border border-slate-300 text-sm">
                    </div>
                </div>

                <div>
                    <label class="block text-xs font-semibold text-slate-700 mb-1">Redaksi Pembuka Surat</label>
                    <textarea id="suratBody" name="letter_body" rows="3" oninput="syncSuratPreview()"
                        class="w-full px-3.5 py-2.5 rounded-xl border border-slate-300 text-sm leading-relaxed">Dengan hormat, sehubungan dengan akan dilaksanakannya kegiatan kepanitiaan OSIS SMK Negeri 4 Bojonegoro, kami selaku pengurus bermaksud mengajukan permohonan peminjaman sarana dan prasarana sekolah guna kelancaran kegiatan tersebut pada:</textarea>
                </div>

                <div class="grid grid-cols-1 md:grid-cols-3 gap-3">
                    <div>
                        <label class="block text-xs font-semibold text-slate-700 mb-1">Hari / Tanggal</label>
                        <input type="date" id="suratDate" name="event_date" onchange="syncSuratPreview()" value="{{ date('Y-m-d') }}"
                            class="w-full px-3 py-2.5 rounded-xl border border-slate-300 text-sm">
                    </div>
                    <div>
                        <label class="block text-xs font-semibold text-slate-700 mb-1">Waktu</label>
                        <input type="text" id="suratTime" name="event_time" oninput="syncSuratPreview()" value="07.30 WIB - Selesai"
                            class="w-full px-3 py-2.5 rounded-xl border border-slate-300 text-sm">
                    </div>
                    <div>
                        <label class="block text-xs font-semibold text-slate-700 mb-1">Tempat / Lokasi</label>
                        <input type="text" id="suratLocation" name="event_location" oninput="syncSuratPreview()" value="Aula Utama SMKN 4 Bojonegoro"
                            class="w-full px-3 py-2.5 rounded-xl border border-slate-300 text-sm">
                    </div>
                </div>

                <div class="pt-2">
                    <div class="flex items-center justify-between mb-2">
                        <label class="text-sm font-bold text-slate-800">Daftar Barang / Ruangan yang Dipinjam</label>
                        <button type="button" onclick="addSuratRow()" class="text-xs font-semibold px-3 py-1.5 rounded-lg bg-indigo-50 text-[#4F46E5] hover:bg-indigo-100">
                            + Tambah Barang
                        </button>
                    </div>
                    <div id="surat-items-container" class="space-y-2">
                        <div class="grid grid-cols-12 gap-2 surat-row">
                            <input type="text" name="item_name[]" oninput="syncSuratPreview()" placeholder="Nama Barang / Ruangan (misal: Sound System)" class="col-span-8 s-name px-3 py-2 rounded-lg border border-slate-300 text-sm">
                            <input type="number" name="qty[]" oninput="syncSuratPreview()" value="1" min="1" placeholder="Jml" class="col-span-3 s-qty px-3 py-2 rounded-lg border border-slate-300 text-sm">
                            <button type="button" onclick="removeRow(this, 'surat')" class="col-span-1 text-rose-500 font-bold text-sm hover:bg-rose-50 rounded-lg">&times;</button>
                        </div>
                    </div>
                </div>
            </div>

            <!-- FORM MODE 2: PROPOSAL KEGIATAN OSIS (RAB) -->
            <div id="formProposalSection" class="hidden space-y-4">
                <div class="pb-2 border-b border-slate-100">
                    <span class="text-[11px] font-bold uppercase tracking-wider text-[#10B981]">Format Proposal Kegiatan Resmi OSIS</span>
                </div>

                <div class="grid grid-cols-1 md:grid-cols-3 gap-4">
                    <div class="md:col-span-2">
                        <label class="block text-xs font-semibold text-slate-700 mb-1">Nama / Judul Proposal Kegiatan</label>
                        <input type="text" id="propTitle" oninput="syncProposalPreview()"
                            placeholder="Contoh: Proposal Kegiatan Peringatan Isra' Mi'raj"
                            class="w-full px-3.5 py-2.5 rounded-xl border border-slate-300 text-sm">
                    </div>
                    <div>
                        <label class="block text-xs font-semibold text-slate-700 mb-1">Tahun Pelajaran</label>
                        <input type="text" id="propYear" name="academic_year" oninput="syncProposalPreview()" value="2026/2027"
                            class="w-full px-3.5 py-2.5 rounded-xl border border-slate-300 text-sm">
                    </div>
                </div>

                <div>
                    <label class="block text-xs font-semibold text-slate-700 mb-1">Tema Kegiatan</label>
                    <input type="text" id="propTheme" name="event_theme" oninput="syncProposalPreview()"
                        placeholder='Contoh: "Membangun Generasi Kreatif dan Berakhlak Mulia"'
                        class="w-full px-3.5 py-2.5 rounded-xl border border-slate-300 text-sm">
                </div>

                <div>
                    <label class="block text-xs font-semibold text-slate-700 mb-1">A. Latar Belakang Kegiatan</label>
                    <textarea id="propBackground" name="background" rows="3" oninput="syncProposalPreview()"
                        placeholder="Jelaskan latar belakang pentingnya kegiatan ini dilaksanakan di sekolah..."
                        class="w-full px-3.5 py-2.5 rounded-xl border border-slate-300 text-sm"></textarea>
                </div>

                <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                    <div>
                        <label class="block text-xs font-semibold text-slate-700 mb-1">B. Dasar & Tujuan Kegiatan</label>
                        <textarea id="propGoals" name="basis_and_goals" rows="3" oninput="syncProposalPreview()"
                            class="w-full px-3.5 py-2.5 rounded-xl border border-slate-300 text-sm">1. Program Kerja OSIS Masa Bhakti 2026/2027
                            2. Meningkatkan kreativitas dan kebersamaan siswa SMKN 4 Bojonegoro</textarea>
                    </div>
                    <div>
                        <label class="block text-xs font-semibold text-slate-700 mb-1">C. Peserta & Konsep Pelaksanaan</label>
                        <textarea id="propParticipants" name="participants_concept" rows="3" oninput="syncProposalPreview()"
                            class="w-full px-3.5 py-2.5 rounded-xl border border-slate-300 text-sm">Seluruh perwakilan siswa kelas X, XI, dan XII SMK Negeri 4 Bojonegoro dengan konsep perlombaan antar kelas.</textarea>
                    </div>
                </div>

                <div class="grid grid-cols-1 md:grid-cols-3 gap-3">
                    <div>
                        <label class="block text-xs font-semibold text-slate-700 mb-1">Tanggal Pelaksanaan</label>
                        <input type="date" id="propDate" onchange="syncProposalPreview()" value="{{ date('Y-m-d') }}"
                            class="w-full px-3 py-2.5 rounded-xl border border-slate-300 text-sm">
                    </div>
                    <div>
                        <label class="block text-xs font-semibold text-slate-700 mb-1">Waktu</label>
                        <input type="text" id="propTime" oninput="syncProposalPreview()" value="07.30 WIB - 12.00 WIB"
                            class="w-full px-3 py-2.5 rounded-xl border border-slate-300 text-sm">
                    </div>
                    <div>
                        <label class="block text-xs font-semibold text-slate-700 mb-1">Tempat Kegiatan</label>
                        <input type="text" id="propLocation" oninput="syncProposalPreview()" value="Masjid & Aula SMKN 4 Bojonegoro"
                            class="w-full px-3 py-2.5 rounded-xl border border-slate-300 text-sm">
                    </div>
                </div>

                <div>
                    <label class="block text-xs font-semibold text-slate-700 mb-1">D. Susunan Acara / Jadwal Kegiatan</label>
                    <textarea id="propRundown" name="rundown" rows="2" oninput="syncProposalPreview()"
                        class="w-full px-3.5 py-2.5 rounded-xl border border-slate-300 text-sm">07.30 - 08.00: Pembukaan & Sambutan | 08.00 - 11.30: Pelaksanaan Lomba | 11.30 - 12.00: Penutup & Pengumuman</textarea>
                </div>

                <div class="pt-2">
                    <div class="flex items-center justify-between mb-2">
                        <label class="text-sm font-bold text-slate-800">E. Rencana Anggaran Belanja (RAB)</label>
                        <button type="button" onclick="addProposalRow()" class="text-xs font-semibold px-3 py-1.5 rounded-lg bg-emerald-50 text-[#10B981] hover:bg-emerald-100">
                            + Tambah Item RAB
                        </button>
                    </div>
                    <div id="proposal-items-container" class="space-y-2">
                        <div class="grid grid-cols-12 gap-2 prop-row">
                            <select class="col-span-3 p-cat px-2 py-2 rounded-lg border border-slate-300 text-xs" onchange="syncProposalPreview()">
                                <option value="Kesekretariatan">Kesekretariatan</option>
                                <option value="Konsumsi">Konsumsi</option>
                                <option value="Hadiah & Lomba">Hadiah & Lomba</option>
                                <option value="Perlengkapan">Perlengkapan</option>
                            </select>
                            <input type="text" oninput="syncProposalPreview()" placeholder="Uraian Kebutuhan (misal: Cetak Sertifikat)" class="col-span-4 p-name px-2.5 py-2 rounded-lg border border-slate-300 text-xs">
                            <input type="number" oninput="syncProposalPreview()" value="1" min="1" placeholder="Jml" class="col-span-2 p-qty px-2 py-2 rounded-lg border border-slate-300 text-xs">
                            <input type="number" oninput="syncProposalPreview()" value="10000" min="0" placeholder="Harga" class="col-span-2 p-price px-2 py-2 rounded-lg border border-slate-300 text-xs">
                            <button type="button" onclick="removeRow(this, 'proposal')" class="col-span-1 text-rose-500 font-bold text-sm hover:bg-rose-50 rounded-lg">&times;</button>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Pilihan Pejabat Penandatangan -->
            <div class="p-4 rounded-xl bg-slate-50 border border-slate-200">
                <p class="text-xs font-bold uppercase text-slate-600 mb-2.5">Lembar Pengesahan / Pejabat Penandatangan (Urutan ACC):</p>
                <div class="grid grid-cols-2 md:grid-cols-4 gap-2.5 text-sm">
                    <label class="flex items-center gap-2 p-2.5 bg-white rounded-lg border border-slate-200 cursor-pointer">
                        <input type="checkbox" name="approvers[]" value="sekretaris" checked>
                        <span>1. Sekretaris</span>
                    </label>
                    <label class="flex items-center gap-2 p-2.5 bg-white rounded-lg border border-slate-200 cursor-pointer">
                        <input type="checkbox" id="chkBendahara" name="approvers[]" value="bendahara">
                        <span>2. Bendahara</span>
                    </label>
                    <label class="flex items-center gap-2 p-2.5 bg-white rounded-lg border border-slate-200 cursor-pointer">
                        <input type="checkbox" name="approvers[]" value="ketua" checked>
                        <span>3. Ketua OSIS</span>
                    </label>
                    <label class="flex items-center gap-2 p-2.5 bg-white rounded-lg border border-slate-200 cursor-pointer">
                        <input type="checkbox" name="approvers[]" value="pembina" checked>
                        <span>4. Pembina</span>
                    </label>
                </div>
            </div>

            <button type="submit" class="w-full py-3 rounded-xl bg-[#4F46E5] text-white text-sm font-semibold hover:bg-indigo-700 shadow-sm">
                Simpan & Lanjutkan ke Cetak PDF / TTD
            </button>
        </form>

        <!-- KOLOM KANAN: LIVE PREVIEW REAL-TIME -->
        <div class="xl:col-span-5 bg-white p-7 rounded-2xl border border-[#E2E8F0] text-xs text-slate-800 leading-relaxed shadow-sm sticky top-6">
            <div class="text-center border-b-2 border-slate-900 pb-3 mb-4">
                <p class="font-bold text-sm uppercase tracking-tight">ORGANISASI SISWA INTRA SEKOLAH (OSIS)<br>SMK NEGERI 4 BOJONEGORO</p>
                <p class="text-[10px] text-slate-500 mt-0.5">Jl. Raya Surabaya, Desa Sukowati, Kapas 62181 • Telp. (0353) 892418</p>
            </div>

            <!-- PREVIEW 1: SURAT PEMINJAMAN -->
            <div id="previewSuratBox">
                <div class="space-y-1 mb-3">
                    <p><strong>Nomor:</strong> 00X/SP-OSIS/XII/2026</p>
                    <p><strong>Perihal:</strong> <span id="prevSuratTitle" class="font-semibold text-[#4F46E5]">Permohonan Peminjaman Alat</span></p>
                    <p class="pt-2">Kepada Yth.<br><strong id="prevSuratRecipient">Waka Sarana & Prasarana SMKN 4 Bojonegoro</strong><br>di Tempat</p>
                </div>

                <p id="prevSuratBody" class="mb-2.5 text-justify"></p>

                <div class="bg-slate-50 p-2.5 rounded-lg border border-slate-200 mb-3 space-y-0.5 text-[11px]">
                    <p><strong>Hari / Tanggal:</strong> <span id="prevSuratDate">{{ date('Y-m-d') }}</span></p>
                    <p><strong>Waktu:</strong> <span id="prevSuratTime">07.30 WIB - Selesai</span></p>
                    <p><strong>Tempat:</strong> <span id="prevSuratLocation">Aula Utama SMKN 4 Bojonegoro</span></p>
                </div>

                <p class="font-bold text-[11px] mb-1">Adapun rincian sarana/barang yang dipinjam:</p>
                <table class="w-full border-collapse border border-slate-400 text-[11px] mb-3">
                    <thead>
                        <tr class="bg-slate-100">
                            <th class="border border-slate-400 px-2 py-1 text-center w-8">No</th>
                            <th class="border border-slate-400 px-2 py-1 text-left">Nama Barang / Ruangan</th>
                            <th class="border border-slate-400 px-2 py-1 text-center w-16">Jumlah</th>
                        </tr>
                    </thead>
                    <tbody id="prevSuratTableBody"></tbody>
                </table>

                <p class="mb-5">Demikian surat permohonan ini kami sampaikan. Atas perhatian dan izin yang diberikan kami ucapkan terima kasih.</p>
            </div>

            <!-- PREVIEW 2: PROPOSAL KEGIATAN OSIS -->
            <div id="previewProposalBox" class="hidden space-y-2.5">
                <div class="text-center py-2 bg-slate-50 rounded-lg border border-slate-200">
                    <p class="font-bold text-sm uppercase text-slate-900" id="prevPropTitle">PROPOSAL KEGIATAN OSIS</p>
                    <p class="text-[11px] font-semibold text-slate-600">TAHUN PELAJARAN <span id="prevPropYear">2026/2027</span></p>
                    <p class="text-[11px] italic text-[#4F46E5] mt-1" id="prevPropTheme">"Tema Kegiatan"</p>
                </div>

                <div>
                    <p class="font-bold text-[11px] uppercase text-slate-900">A. Latar Belakang</p>
                    <p id="prevPropBackground" class="text-[11px] text-slate-600 text-justify">Isi latar belakang akan tampil di sini...</p>
                </div>

                <div>
                    <p class="font-bold text-[11px] uppercase text-slate-900">B. Dasar & Tujuan Kegiatan</p>
                    <p id="prevPropGoals" class="text-[11px] text-slate-600 whitespace-pre-line"></p>
                </div>

                <div>
                    <p class="font-bold text-[11px] uppercase text-slate-900">C. Waktu, Tempat & Peserta</p>
                    <p class="text-[11px] text-slate-600">
                        <strong>Tanggal:</strong> <span id="prevPropDate"></span> | <strong>Waktu:</strong> <span id="prevPropTime"></span><br>
                        <strong>Tempat:</strong> <span id="prevPropLocation"></span><br>
                        <strong>Peserta:</strong> <span id="prevPropParticipants"></span>
                    </p>
                </div>

                <div>
                    <p class="font-bold text-[11px] uppercase text-slate-900">D. Susunan Acara</p>
                    <p id="prevPropRundown" class="text-[11px] text-slate-600"></p>
                </div>

                <div>
                    <p class="font-bold text-[11px] uppercase text-slate-900 mb-1">E. Rencana Anggaran Belanja (RAB)</p>
                    <table class="w-full border-collapse border border-slate-400 text-[10px]">
                        <thead>
                            <tr class="bg-slate-100">
                                <th class="border border-slate-400 px-1.5 py-1 text-left">Pos</th>
                                <th class="border border-slate-400 px-1.5 py-1 text-left">Uraian</th>
                                <th class="border border-slate-400 px-1.5 py-1 text-center">Jml</th>
                                <th class="border border-slate-400 px-1.5 py-1 text-right">Subtotal</th>
                            </tr>
                        </thead>
                        <tbody id="prevPropTableBody"></tbody>
                        <tfoot>
                            <tr class="bg-slate-100 font-bold">
                                <td colspan="3" class="border border-slate-400 px-1.5 py-1 text-right">JUMLAH TOTAL</td>
                                <td class="border border-slate-400 px-1.5 py-1 text-right" id="prevPropGrandTotal">Rp 0</td>
                            </tr>
                        </tfoot>
                    </table>
                </div>
            </div>

            <!-- Slot Tanda Tangan Bawah -->
            <div class="grid grid-cols-2 gap-4 text-center pt-3 mt-4 border-t border-dashed border-slate-300 text-[11px]">
                <div>
                    <p class="text-slate-500">Sekretaris,</p>
                    <div class="h-10 flex items-center justify-center text-[10px] text-slate-400">[TTD Digital]</div>
                    <p class="font-semibold underline">M Abid Mubarok</p>
                </div>
                <div>
                    <p class="text-slate-500">Ketua OSIS,</p>
                    <div class="h-10 flex items-center justify-center text-[10px] text-slate-400">[TTD Digital]</div>
                    <p class="font-semibold underline">M Bagus Shokhibul K.</p>
                </div>
            </div>
        </div>
    </div>

    <script src="{{ asset('js/document-form.js') }}?v=2"></script>
@endsection
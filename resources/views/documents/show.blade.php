@extends('layouts.app')

@section('title', 'Detail Dokumen — ' . $document->doc_number)

@section('content')
    <div class="mb-6 flex flex-col md:flex-row md:items-center md:justify-between gap-4">
        <div>
            <a href="{{ route('documents.index') }}" class="text-xs font-semibold text-[#4F46E5] hover:underline">&larr; Kembali ke Pusat Dokumen</a>
            <div class="flex items-center gap-2.5 mt-1">
                <h2 class="text-2xl font-bold text-slate-900">{{ $document->title }}</h2>
                <span class="px-2.5 py-0.5 rounded-full text-xs font-semibold {{ $document->type === 'proposal' ? 'bg-emerald-100 text-emerald-700' : 'bg-indigo-100 text-indigo-700' }}">
                    {{ $document->type === 'proposal' ? 'Proposal Kegiatan' : 'Surat Peminjaman' }}
                </span>
            </div>
            <p class="text-xs text-slate-500 mt-1">
                Nomor: <strong>{{ $document->doc_number }}</strong> • Pengaju: {{ $document->creator_name }}
            </p>
        </div>

        <!-- Bar Tombol Aksi: Jadikan PDF / Print Sekarang & ACC -->
        <div class="flex flex-wrap items-center gap-2.5">
            <a href="{{ route('documents.pdf', $document->id) }}" target="_blank"
                class="inline-flex items-center gap-2 px-4 py-2.5 rounded-xl bg-slate-900 hover:bg-slate-800 text-white text-sm font-semibold shadow-sm transition">
                <svg xmlns="http://www.w3.org/2000/svg" class="w-4 h-4 text-emerald-400" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M17 17h2a2 2 0 002-2v-4a2 2 0 00-2-2H5a2 2 0 00-2 2v4a2 2 0 002 2h2m2 4h6a2 2 0 002-2v-4a2 2 0 00-2-2H9a2 2 0 00-2 2v4a2 2 0 002 2zm8-12V5a2 2 0 00-2-2H9a2 2 0 00-2 2v4h10z" />
                </svg>
                <span>Jadikan PDF / Print Sekarang</span>
            </a>

            @if($canApprove)
                <form action="{{ route('documents.approve', $document->id) }}" method="POST">
                    @csrf
                    <button type="submit" class="px-4 py-2.5 rounded-xl bg-[#10B981] hover:bg-emerald-600 text-white text-sm font-semibold shadow-sm transition">
                        ACC & Bubuhkan TTD Saya
                    </button>
                </form>
            @endif
        </div>
    </div>

    @if(session('success'))
        <div class="mb-5 p-4 rounded-xl bg-emerald-50 border border-emerald-200 text-emerald-700 text-sm font-medium">{{ session('success') }}</div>
    @endif
    @if($errors->any())
        <div class="mb-5 p-4 rounded-xl bg-rose-50 border border-rose-200 text-rose-700 text-sm">
            @foreach($errors->all() as $err) <p>{{ $err }}</p> @endforeach
        </div>
    @endif

    <!-- Rincian Isi Dokumen -->
    <div class="bg-white p-6 rounded-2xl border border-[#E2E8F0] mb-6 space-y-5">
        @if($document->type === 'surat_peminjaman')
            <!-- Tampilan Detail Surat Peminjaman -->
            <div class="grid grid-cols-1 md:grid-cols-2 gap-4 p-4 rounded-xl bg-slate-50 border border-slate-200 text-sm">
                <div>
                    <p class="text-xs text-slate-500">Kepada Yth.</p>
                    <p class="font-semibold text-slate-900">{{ $document->target_recipient }}</p>
                </div>
                <div>
                    <p class="text-xs text-slate-500">Hari / Tanggal & Waktu</p>
                    <p class="font-semibold text-slate-900">{{ $document->event_date }} ({{ $document->event_time ?? '-' }})</p>
                </div>
                <div class="md:col-span-2">
                    <p class="text-xs text-slate-500">Tempat Penggunaan</p>
                    <p class="font-semibold text-slate-900">{{ $document->event_location ?? '-' }}</p>
                </div>
            </div>

            <div>
                <h3 class="text-xs font-bold uppercase text-slate-500 mb-1">Redaksi Surat</h3>
                <p class="text-sm text-slate-700 leading-relaxed">{{ $document->letter_body }}</p>
            </div>

            <div>
                <h3 class="font-bold text-slate-800 mb-3">Daftar Barang / Ruangan yang Dipinjam</h3>
                <table class="w-full text-sm text-left border border-slate-200 rounded-xl overflow-hidden">
                    <thead class="bg-slate-50 text-xs uppercase text-slate-500 border-b border-slate-200">
                        <tr>
                            <th class="py-3 px-4 w-12">No</th>
                            <th class="py-3 px-4">Nama Barang / Ruangan</th>
                            <th class="py-3 px-4 text-center w-32">Jumlah</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-slate-100">
                        @foreach($items as $i => $item)
                            <tr>
                                <td class="py-3 px-4">{{ $i + 1 }}</td>
                                <td class="py-3 px-4 font-medium text-slate-800">{{ $item->item_name }}</td>
                                <td class="py-3 px-4 text-center font-semibold">{{ $item->qty }} unit</td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        @else
            <!-- Tampilan Detail Proposal Kegiatan -->
            <div class="p-4 rounded-xl bg-slate-50 border border-slate-200 grid grid-cols-1 md:grid-cols-3 gap-4 text-sm">
                <div>
                    <p class="text-xs text-slate-500">Tahun Pelajaran</p>
                    <p class="font-bold text-slate-900">{{ $document->academic_year ?? '2026/2027' }}</p>
                </div>
                <div class="md:col-span-2">
                    <p class="text-xs text-slate-500">Tema Kegiatan</p>
                    <p class="font-semibold text-[#4F46E5]">{{ $document->event_theme ?? '-' }}</p>
                </div>
                <div>
                    <p class="text-xs text-slate-500">Tanggal & Waktu</p>
                    <p class="font-semibold text-slate-800">{{ $document->event_date }} • {{ $document->event_time }}</p>
                </div>
                <div class="md:col-span-2">
                    <p class="text-xs text-slate-500">Tempat Pelaksanaan</p>
                    <p class="font-semibold text-slate-800">{{ $document->event_location }}</p>
                </div>
            </div>

            <div class="grid grid-cols-1 md:grid-cols-2 gap-5 text-sm">
                <div>
                    <h4 class="font-bold text-slate-800 mb-1">A. Latar Belakang</h4>
                    <p class="text-slate-600 leading-relaxed whitespace-pre-line">{{ $document->background }}</p>
                </div>
                <div>
                    <h4 class="font-bold text-slate-800 mb-1">B. Dasar & Tujuan Kegiatan</h4>
                    <p class="text-slate-600 leading-relaxed whitespace-pre-line">{{ $document->basis_and_goals }}</p>
                </div>
                <div>
                    <h4 class="font-bold text-slate-800 mb-1">C. Peserta & Konsep Pelaksanaan</h4>
                    <p class="text-slate-600 leading-relaxed whitespace-pre-line">{{ $document->participants_concept }}</p>
                </div>
                <div>
                    <h4 class="font-bold text-slate-800 mb-1">D. Susunan Acara</h4>
                    <p class="text-slate-600 leading-relaxed whitespace-pre-line">{{ $document->rundown }}</p>
                </div>
            </div>

            <div>
                <h3 class="font-bold text-slate-800 mb-3">E. Rencana Anggaran Belanja (RAB)</h3>
                <table class="w-full text-sm text-left border border-slate-200">
                    <thead class="bg-slate-50 text-xs uppercase text-slate-500 border-b border-slate-200">
                        <tr>
                            <th class="py-3 px-4">Pos / Kategori</th>
                            <th class="py-3 px-4">Uraian Kebutuhan</th>
                            <th class="py-3 px-4 text-center">Jumlah</th>
                            <th class="py-3 px-4 text-right">Harga Satuan</th>
                            <th class="py-3 px-4 text-right">Subtotal</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-slate-100">
                        @foreach($items as $item)
                            <tr>
                                <td class="py-3 px-4 text-xs font-semibold text-slate-500">{{ $item->item_category ?? 'Umum' }}</td>
                                <td class="py-3 px-4 font-medium">{{ $item->item_name }}</td>
                                <td class="py-3 px-4 text-center">{{ $item->qty }}</td>
                                <td class="py-3 px-4 text-right">Rp {{ number_format($item->unit_price, 0, ',', '.') }}</td>
                                <td class="py-3 px-4 text-right font-semibold">Rp {{ number_format($item->subtotal, 0, ',', '.') }}</td>
                            </tr>
                        @endforeach
                    </tbody>
                    <tfoot class="bg-slate-50 font-bold">
                        <tr>
                            <td colspan="4" class="py-3 px-4 text-right">TOTAL ANGGARAN (RAB)</td>
                            <td class="py-3 px-4 text-right text-[#4F46E5]">Rp {{ number_format($items->sum('subtotal'), 0, ',', '.') }}</td>
                        </tr>
                    </tfoot>
                </table>
            </div>
        @endif
    </div>

    <!-- Alur Persetujuan & TTD Digital -->
    <div class="bg-white p-6 rounded-2xl border border-[#E2E8F0]">
        <h3 class="font-bold text-slate-800 mb-4">Alur Persetujuan & Tanda Tangan Digital</h3>
        <div class="grid grid-cols-1 md:grid-cols-4 gap-4">
            @foreach($approvals as $app)
                <div class="p-4 rounded-xl border {{ $app->status === 'approved' ? 'border-emerald-200 bg-emerald-50/40' : 'border-slate-200 bg-slate-50' }} text-center">
                    <p class="text-xs font-bold uppercase text-slate-500">Tahap {{ $app->step_order }}: {{ $app->approver_role }}</p>
                    <div class="h-20 my-2 flex items-center justify-center">
                        @if($app->status === 'approved' && $app->signature_path)
                            <img src="{{ asset('storage/' . $app->signature_path) }}" alt="TTD" class="max-h-16 object-contain">
                        @elseif($app->status === 'approved')
                            <span class="text-xs font-bold text-[#10B981]">[TTD Digital Sah]</span>
                        @else
                            <span class="text-xs text-slate-400">Menunggu ACC</span>
                        @endif
                    </div>
                    <p class="text-xs font-semibold text-slate-800">{{ $app->approver_name ?? 'Belum ditandatangani' }}</p>
                </div>
            @endforeach
        </div>
    </div>
@endsection
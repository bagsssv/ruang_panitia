@extends('layouts.app')

@section('title', 'Dashboard ' . ucfirst($user->role))

@section('content')
    <!-- Header -->
    <div class="flex flex-wrap items-center justify-between gap-4 mb-8">
        <div>
            <h2 class="text-2xl font-bold text-slate-900">Selamat Datang, {{ $user->name }}</h2>
            <p class="text-sm text-slate-500 mt-1">Ringkasan aktivitas organisasi, keuangan transparan, dan status persetujuan dokumen.</p>
        </div>

        <div class="flex items-center gap-2.5">
            @if(in_array($user->role, ['ketua', 'sekretaris', 'bendahara', 'pembina']))
                <a href="#" class="px-4 py-2.5 rounded-xl bg-white border border-slate-300 text-slate-700 text-sm font-semibold hover:bg-slate-50">
                    Setup TTD Digital
                </a>
            @endif
            <a href="#" class="px-4 py-2.5 rounded-xl bg-[#4F46E5] text-white text-sm font-semibold hover:bg-indigo-700">
                + Buat Surat / Proposal
            </a>
        </div>
    </div>

    <!-- 3 Kartu Statistik -->
    <div class="grid grid-cols-1 md:grid-cols-3 gap-6 mb-8">
        <div class="bg-white p-6 rounded-xl border border-[#E2E8F0]">
            <p class="text-sm font-medium text-slate-500">Sisa Saldo Kas Organisasi</p>
            <p class="text-2xl font-bold text-[#10B981] mt-2">Rp {{ number_format($sisaSaldo, 0, ',', '.') }}</p>
            <p class="text-xs text-slate-400 mt-2">Masuk: Rp {{ number_format($totalMasuk, 0, ',', '.') }} • Keluar: Rp {{ number_format($totalKeluar, 0, ',', '.') }}</p>
        </div>

        <div class="bg-white p-6 rounded-xl border border-[#E2E8F0]">
            <p class="text-sm font-medium text-slate-500">Dokumen Menunggu ACC</p>
            <p class="text-2xl font-bold text-amber-500 mt-2">{{ $dokumenMenunggu }} Dokumen</p>
            <p class="text-xs text-slate-400 mt-2">Dalam antrean tanda tangan digital</p>
        </div>

        <div class="bg-white p-6 rounded-xl border border-[#E2E8F0]">
            <p class="text-sm font-medium text-slate-500">Dokumen Siap Print</p>
            <p class="text-2xl font-bold text-[#4F46E5] mt-2">{{ $dokumenSiapPrint }} Dokumen</p>
            <p class="text-xs text-slate-400 mt-2">Sudah disahkan & siap cetak PDF</p>
        </div>
    </div>

    <!-- Tabel Pengajuan Dokumen Terbaru -->
    <div class="bg-white rounded-xl border border-[#E2E8F0] overflow-hidden">
        <div class="px-6 py-4 border-b border-[#E2E8F0] flex items-center justify-between">
            <h3 class="font-bold text-slate-800">Pengajuan Surat Peminjaman & Proposal Terbaru</h3>
            <span class="text-xs text-slate-500">Data Real-time MySQL</span>
        </div>
        <div class="overflow-x-auto">
            <table class="w-full text-left text-sm">
                <thead class="bg-slate-50 text-slate-600 border-b border-[#E2E8F0]">
                    <tr>
                        <th class="px-6 py-3.5 font-semibold">Nomor Surat</th>
                        <th class="px-6 py-3.5 font-semibold">Judul Dokumen</th>
                        <th class="px-6 py-3.5 font-semibold">Jenis</th>
                        <th class="px-6 py-3.5 font-semibold">Pengaju</th>
                        <th class="px-6 py-3.5 font-semibold">Status</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-[#E2E8F0]">
                    @forelse($recentDocuments as $doc)
                        <tr class="hover:bg-slate-50">
                            <td class="px-6 py-4 font-mono text-xs text-slate-600">{{ $doc->doc_number }}</td>
                            <td class="px-6 py-4 font-medium text-slate-900">{{ $doc->title }}</td>
                            <td class="px-6 py-4">
                                <span class="px-2.5 py-1 rounded-full text-xs font-medium {{ $doc->type === 'proposal' ? 'bg-purple-50 text-purple-700' : 'bg-sky-50 text-sky-700' }}">
                                    {{ $doc->type === 'proposal' ? 'Proposal' : 'Surat Peminjaman' }}
                                </span>
                            </td>
                            <td class="px-6 py-4 text-slate-600">{{ $doc->creator_name }}</td>
                            <td class="px-6 py-4">
                                @if($doc->status === 'siap_print')
                                    <span class="px-2.5 py-1 rounded-full text-xs font-semibold bg-emerald-50 text-emerald-700">Siap Print</span>
                                @else
                                    <span class="px-2.5 py-1 rounded-full text-xs font-semibold bg-amber-50 text-amber-700">Menunggu ACC</span>
                                @endif
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="5" class="px-6 py-8 text-center text-slate-400">Belum ada pengajuan surat atau proposal.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
@endsection
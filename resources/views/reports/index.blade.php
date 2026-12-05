@extends('layouts.app')

@section('title', 'Laporan Cetak (PDF)')

@section('content')
    <div class="mb-6">
        <h2 class="text-2xl font-bold text-slate-900">Pusat Laporan Cetak & Export PDF</h2>
        <p class="text-sm text-slate-500 mt-1">Pilih jenis laporan dan filter periode tanggal untuk mencetak dokumen resmi ber-kop sekolah.</p>
    </div>

    <div class="grid grid-cols-1 lg:grid-cols-2 gap-6">
        <!-- Card 1: Laporan Keuangan -->
        <div class="bg-white p-6 rounded-xl border border-[#E2E8F0]">
            <div class="flex items-center gap-3 mb-4">
                <div class="w-10 h-10 rounded-lg bg-emerald-50 text-[#10B981] flex items-center justify-center font-bold">Rp</div>
                <div>
                    <h3 class="font-bold text-slate-800">Laporan Arus Kas & Keuangan</h3>
                    <p class="text-xs text-slate-500">Rekap pemasukan, pengeluaran, dan sisa saldo kas organisasi.</p>
                </div>
            </div>

            <form action="{{ route('reports.finances.pdf') }}" method="GET" target="_blank" class="space-y-4">
                <div class="grid grid-cols-2 gap-3">
                    <div>
                        <label class="block text-xs font-semibold text-slate-600 mb-1">Dari Tanggal</label>
                        <input type="date" name="start_date" class="w-full px-3 py-2 rounded-lg border border-slate-300 text-sm">
                    </div>
                    <div>
                        <label class="block text-xs font-semibold text-slate-600 mb-1">Sampai Tanggal</label>
                        <input type="date" name="end_date" class="w-full px-3 py-2 rounded-lg border border-slate-300 text-sm">
                    </div>
                </div>
                <p class="text-[11px] text-slate-400">*Kosongkan tanggal jika ingin mencetak seluruh riwayat transaksi.</p>
                <button type="submit" class="w-full py-2.5 px-4 rounded-xl bg-[#10B981] hover:bg-emerald-600 text-white text-sm font-semibold">
                    Export Laporan Keuangan (PDF)
                </button>
            </form>
        </div>

        <!-- Card 2: Laporan Rekap Kegiatan / Auto-LPJ -->
        <div class="bg-white p-6 rounded-xl border border-[#E2E8F0]">
            <div class="flex items-center gap-3 mb-4">
                <div class="w-10 h-10 rounded-lg bg-indigo-50 text-[#4F46E5] flex items-center justify-center font-bold">LPJ</div>
                <div>
                    <h3 class="font-bold text-slate-800">Laporan Rekapitulasi & Auto-LPJ</h3>
                    <p class="text-xs text-slate-500">Daftar pengajuan proposal, peminjaman alat, dan total RAB.</p>
                </div>
            </div>

            <form action="{{ route('reports.documents.pdf') }}" method="GET" target="_blank" class="space-y-4">
                <div class="grid grid-cols-3 gap-2">
                    <div>
                        <label class="block text-xs font-semibold text-slate-600 mb-1">Status</label>
                        <select name="status" class="w-full px-2.5 py-2 rounded-lg border border-slate-300 text-sm">
                            <option value="">Semua</option>
                            <option value="siap_print">Siap Print (ACC)</option>
                            <option value="menunggu">Menunggu ACC</option>
                        </select>
                    </div>
                    <div>
                        <label class="block text-xs font-semibold text-slate-600 mb-1">Dari Tanggal</label>
                        <input type="date" name="start_date" class="w-full px-2.5 py-2 rounded-lg border border-slate-300 text-sm">
                    </div>
                    <div>
                        <label class="block text-xs font-semibold text-slate-600 mb-1">Sampai Tanggal</label>
                        <input type="date" name="end_date" class="w-full px-2.5 py-2 rounded-lg border border-slate-300 text-sm">
                    </div>
                </div>
                <p class="text-[11px] text-slate-400">*Kosongkan filter untuk mencetak rekap seluruh kegiatan.</p>
                <button type="submit" class="w-full py-2.5 px-4 rounded-xl bg-[#4F46E5] hover:bg-indigo-700 text-white text-sm font-semibold">
                    Export Laporan Auto-LPJ (PDF)
                </button>
            </form>
        </div>
    </div>
@endsection
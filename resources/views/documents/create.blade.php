@extends('layouts.app')

@section('title', 'Buat Surat / Proposal')

@section('content')
    <div class="mb-6">
        <a href="{{ route('documents.index') }}" class="text-xs font-semibold text-[#4F46E5] hover:underline">&larr; Kembali ke Pusat Dokumen</a>
        <h2 class="text-2xl font-bold text-slate-900 mt-1">Buat Pengajuan Surat Peminjaman / Proposal</h2>
    </div>

    @if($errors->any())
        <div class="mb-5 p-4 rounded-xl bg-rose-50 border border-rose-200 text-rose-700 text-sm">
            @foreach($errors->all() as $err) <p>{{ $err }}</p> @endforeach
        </div>
    @endif

    <form action="{{ route('documents.store') }}" method="POST" class="bg-white p-6 rounded-xl border border-[#E2E8F0] space-y-6">
        @csrf
        <!-- Header Dokumen -->
        <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
            <div>
                <label class="block text-xs font-semibold text-slate-600 mb-1">Jenis Template Dokumen</label>
                <select name="type" class="w-full px-3.5 py-2.5 rounded-lg border border-slate-300 text-sm">
                    <option value="surat_peminjaman">Surat Peminjaman Alat / Ruangan</option>
                    <option value="proposal">Proposal Kegiatan & Anggaran (RAB)</option>
                </select>
            </div>
            <div>
                <label class="block text-xs font-semibold text-slate-600 mb-1">Tanggal Pelaksanaan</label>
                <input type="date" name="event_date" value="{{ date('Y-m-d') }}" class="w-full px-3.5 py-2.5 rounded-lg border border-slate-300 text-sm">
            </div>
            <div>
                <label class="block text-xs font-semibold text-slate-600 mb-1">Judul Surat / Kegiatan</label>
                <input type="text" name="title" placeholder="Contoh: Peminjaman Sound System Aula" class="w-full px-3.5 py-2.5 rounded-lg border border-slate-300 text-sm">
            </div>
            <div>
                <label class="block text-xs font-semibold text-slate-600 mb-1">Tujuan / Kepada Yth.</label>
                <input type="text" name="target_recipient" placeholder="Contoh: Waka Sarpras / Kepala Sekolah" class="w-full px-3.5 py-2.5 rounded-lg border border-slate-300 text-sm">
            </div>
        </div>

        <!-- Detail Item Alat / RAB (Multi-Row Header-Detail) -->
        <div>
            <div class="flex items-center justify-between mb-2">
                <label class="text-sm font-bold text-slate-800">Rincian Alat Dipinjam / Item Anggaran (RAB)</label>
                <button type="button" onclick="addRow()" class="text-xs font-semibold px-3 py-1.5 rounded-lg bg-indigo-50 text-[#4F46E5] hover:bg-indigo-100">
                    + Tambah Baris Item
                </button>
            </div>
            <div id="items-container" class="space-y-2">
                <div class="grid grid-cols-12 gap-2">
                    <input type="text" name="item_name[]" placeholder="Nama Alat / Kebutuhan (misal: Mic Wireless)" class="col-span-6 px-3 py-2 rounded-lg border border-slate-300 text-sm">
                    <input type="number" name="qty[]" value="1" min="1" placeholder="Jumlah" class="col-span-2 px-3 py-2 rounded-lg border border-slate-300 text-sm">
                    <input type="number" name="unit_price[]" value="0" min="0" placeholder="Harga Satuan (0 jika pinjam)" class="col-span-4 px-3 py-2 rounded-lg border border-slate-300 text-sm">
                </div>
            </div>
        </div>

        <!-- Pilihan Tujuan Persetujuan & TTD Digital -->
        <div class="p-4 rounded-xl bg-slate-50 border border-slate-200">
            <p class="text-sm font-bold text-slate-800 mb-2">Pilih Tujuan Tanda Tangan & Persetujuan (Berurutan):</p>
            <div class="grid grid-cols-2 md:grid-cols-4 gap-3 text-sm">
                <label class="flex items-center gap-2 p-2.5 bg-white rounded-lg border border-slate-200 cursor-pointer">
                    <input type="checkbox" name="approvers[]" value="sekretaris" checked>
                    <span>1. Sekretaris</span>
                </label>
                <label class="flex items-center gap-2 p-2.5 bg-white rounded-lg border border-slate-200 cursor-pointer">
                    <input type="checkbox" name="approvers[]" value="bendahara">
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

        <button type="submit" class="px-6 py-2.5 rounded-xl bg-[#4F46E5] text-white text-sm font-semibold hover:bg-indigo-700">
            Ajukan Dokumen Sekarang
        </button>
    </form>

    <script>
        function addRow() {
            const container = document.getElementById('items-container');
            const row = document.createElement('div');
            row.className = 'grid grid-cols-12 gap-2';
            row.innerHTML = `
                <input type="text" name="item_name[]" placeholder="Nama Alat / Kebutuhan" class="col-span-6 px-3 py-2 rounded-lg border border-slate-300 text-sm">
                <input type="number" name="qty[]" value="1" min="1" class="col-span-2 px-3 py-2 rounded-lg border border-slate-300 text-sm">
                <input type="number" name="unit_price[]" value="0" min="0" class="col-span-4 px-3 py-2 rounded-lg border border-slate-300 text-sm">
            `;
            container.appendChild(row);
        }
    </script>
@endsection
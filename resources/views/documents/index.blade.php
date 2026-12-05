@extends('layouts.app')

@section('title', 'Pusat Surat & Proposal')

@section('content')
    <div class="flex flex-wrap items-center justify-between gap-4 mb-6">
        <div>
            <h2 class="text-2xl font-bold text-slate-900">Pusat Surat Peminjaman & Proposal</h2>
            <p class="text-sm text-slate-500 mt-1">Ajukan surat/proposal dengan template otomatis dan tanda tangan digital berjenjang.</p>
        </div>
        <a href="{{ route('documents.create') }}" class="px-4 py-2.5 rounded-xl bg-[#4F46E5] text-white text-sm font-semibold hover:bg-indigo-700">
            + Buat Surat / Proposal Baru
        </a>
    </div>

    @if(session('success'))
        <div class="mb-5 p-4 rounded-xl bg-emerald-50 border border-emerald-200 text-emerald-700 text-sm font-medium">{{ session('success') }}</div>
    @endif
    @if($errors->any())
        <div class="mb-5 p-4 rounded-xl bg-rose-50 border border-rose-200 text-rose-700 text-sm">
            @foreach($errors->all() as $err) <p>{{ $err }}</p> @endforeach
        </div>
    @endif

    <!-- Kotak Setup Tanda Tangan Digital (Muncul untuk 4 Pejabat Penandatangan) -->
    @if(in_array(auth()->user()->role, ['sekretaris', 'bendahara', 'ketua', 'pembina']))
    <div class="bg-white p-5 rounded-xl border border-[#E2E8F0] mb-6 flex flex-wrap items-center justify-between gap-4">
        <div class="flex items-center gap-4">
            @if(auth()->user()->signature_path)
                <img src="{{ asset('storage/' . auth()->user()->signature_path) }}" alt="TTD" class="h-14 border rounded-lg p-1 bg-slate-50">
            @else
                <div class="h-14 w-28 border border-dashed border-slate-300 rounded-lg flex items-center justify-center text-xs text-slate-400">Belum ada TTD</div>
            @endif
            <div>
                <h3 class="font-bold text-slate-800 text-sm">Tanda Tangan Digital Anda ({{ strtoupper(auth()->user()->role) }})</h3>
                <p class="text-xs text-slate-500">Upload gambar TTD (PNG/JPG) agar otomatis tertempel saat Anda menekan tombol ACC.</p>
            </div>
        </div>
        <form action="{{ route('documents.signature') }}" method="POST" enctype="multipart/form-data" class="flex items-center gap-2">
            @csrf
            <input type="file" name="signature" accept="image/*" class="text-xs border border-slate-300 rounded-lg p-1.5">
            <button type="submit" class="px-3.5 py-2 rounded-lg bg-slate-800 text-white text-xs font-semibold hover:bg-slate-700">
                Simpan TTD
            </button>
        </form>
    </div>
    @endif

    <!-- Tabel Dokumen + Filter -->
    <div class="bg-white rounded-xl border border-[#E2E8F0] overflow-hidden">
        <div class="p-5 border-b border-[#E2E8F0] flex flex-wrap items-center justify-between gap-4">
            <h3 class="font-bold text-slate-800">Daftar Pengajuan Dokumen</h3>
            <form method="GET" action="{{ route('documents.index') }}" class="flex gap-2 text-sm">
                <input type="text" name="search" value="{{ $search }}" placeholder="Cari judul / nomor surat..." class="px-3 py-1.5 rounded-lg border border-slate-300">
                <select name="status" class="px-3 py-1.5 rounded-lg border border-slate-300">
                    <option value="">Semua Status</option>
                    <option value="menunggu" {{ $status === 'menunggu' ? 'selected' : '' }}>Menunggu ACC</option>
                    <option value="siap_print" {{ $status === 'siap_print' ? 'selected' : '' }}>Siap Print</option>
                </select>
                <button type="submit" class="px-3.5 py-1.5 rounded-lg bg-slate-800 text-white font-medium">Filter</button>
            </form>
        </div>

        <table class="w-full text-left text-sm">
            <thead class="bg-slate-50 text-slate-600 border-b border-[#E2E8F0]">
                <tr>
                    <th class="px-6 py-3 font-semibold">Nomor Dokumen</th>
                    <th class="px-6 py-3 font-semibold">Judul & Tujuan</th>
                    <th class="px-6 py-3 font-semibold">Jenis</th>
                    <th class="px-6 py-3 font-semibold">Pengaju</th>
                    <th class="px-6 py-3 font-semibold">Status</th>
                    <th class="px-6 py-3 font-semibold">Aksi</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-[#E2E8F0]">
                @forelse($documents as $doc)
                    <tr class="hover:bg-slate-50">
                        <td class="px-6 py-3.5 font-mono text-xs text-slate-600">{{ $doc->doc_number }}</td>
                        <td class="px-6 py-3.5">
                            <p class="font-medium text-slate-900">{{ $doc->title }}</p>
                            <p class="text-xs text-slate-400">Kepada: {{ $doc->target_recipient }}</p>
                        </td>
                        <td class="px-6 py-3.5">
                            <span class="px-2.5 py-0.5 rounded-full text-xs font-medium {{ $doc->type === 'proposal' ? 'bg-purple-50 text-purple-700' : 'bg-sky-50 text-sky-700' }}">
                                {{ $doc->type === 'proposal' ? 'Proposal' : 'Surat Peminjaman' }}
                            </span>
                        </td>
                        <td class="px-6 py-3.5 text-slate-600">{{ $doc->creator_name }}</td>
                        <td class="px-6 py-3.5">
                            @if($doc->status === 'siap_print')
                                <span class="px-2.5 py-0.5 rounded-full text-xs font-semibold bg-emerald-50 text-emerald-700">Siap Print</span>
                            @else
                                <span class="px-2.5 py-0.5 rounded-full text-xs font-semibold bg-amber-50 text-amber-700">Menunggu ACC</span>
                            @endif
                        </td>
                        <td class="px-6 py-3.5">
                            <a href="{{ route('documents.show', $doc->id) }}" class="px-3 py-1.5 rounded-lg bg-[#4F46E5] text-white text-xs font-semibold hover:bg-indigo-700">
                                Detail & ACC
                            </a>
                        </td>
                    </tr>
                @empty
                    <tr><td colspan="6" class="px-6 py-6 text-center text-slate-400">Belum ada dokumen.</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>
@endsection
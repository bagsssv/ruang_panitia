@extends('layouts.app')

@section('title', 'Detail Dokumen')

@section('content')
    <div class="flex flex-wrap items-center justify-between gap-4 mb-6">
        <div>
            <a href="{{ route('documents.index') }}" class="text-xs font-semibold text-[#4F46E5] hover:underline">&larr; Kembali ke Pusat Dokumen</a>
            <h2 class="text-2xl font-bold text-slate-900 mt-1">{{ $document->title }}</h2>
            <p class="text-xs font-mono text-slate-500 mt-0.5">Nomor: {{ $document->doc_number }} • Pengaju: {{ $document->creator_name }}</p>
        </div>

        <div class="flex items-center gap-2">
            @if($canApprove)
                <form action="{{ route('documents.approve', $document->id) }}" method="POST">
                    @csrf
                    <button type="submit" class="px-4 py-2.5 rounded-xl bg-[#10B981] text-white text-sm font-semibold hover:bg-emerald-600">
                        ACC & Bubuhkan TTD Saya
                    </button>
                </form>
            @endif

            @if(auth()->user()->role === 'ketua' || auth()->id() === $document->user_id)
                <form action="{{ route('documents.destroy', $document->id) }}" method="POST" onsubmit="return confirm('Hapus dokumen ini beserta seluruh rincian itemnya?');">
                    @csrf
                    @method('DELETE')
                    <button type="submit" class="px-4 py-2.5 rounded-xl bg-rose-600 text-white text-sm font-semibold hover:bg-rose-700">
                        Hapus Dokumen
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

    <!-- Rincian Item Alat / Anggaran (Tabel Detail) -->
    <div class="bg-white rounded-xl border border-[#E2E8F0] overflow-hidden mb-6">
        <div class="px-6 py-4 border-b border-[#E2E8F0]">
            <h3 class="font-bold text-slate-800">Rincian Item / Anggaran (Kepada: {{ $document->target_recipient }})</h3>
        </div>
        <table class="w-full text-left text-sm">
            <thead class="bg-slate-50 text-slate-600 border-b border-[#E2E8F0]">
                <tr>
                    <th class="px-6 py-3 font-semibold">Nama Item / Alat</th>
                    <th class="px-6 py-3 font-semibold">Jumlah</th>
                    <th class="px-6 py-3 font-semibold">Harga Satuan</th>
                    <th class="px-6 py-3 font-semibold">Subtotal</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-[#E2E8F0]">
                @foreach($items as $item)
                    <tr>
                        <td class="px-6 py-3">{{ $item->item_name }}</td>
                        <td class="px-6 py-3">{{ $item->qty }}</td>
                        <td class="px-6 py-3">Rp {{ number_format($item->unit_price, 0, ',', '.') }}</td>
                        <td class="px-6 py-3 font-semibold">Rp {{ number_format($item->subtotal, 0, ',', '.') }}</td>
                    </tr>
                @endforeach
            </tbody>
        </table>
    </div>

    <!-- Status Tanda Tangan Berjenjang -->
    <div class="bg-white p-6 rounded-xl border border-[#E2E8F0]">
        <h3 class="font-bold text-slate-800 mb-4">Alur Persetujuan & Tanda Tangan Digital</h3>
        <div class="grid grid-cols-1 md:grid-cols-4 gap-4">
            @foreach($approvals as $app)
                <div class="p-4 rounded-xl border {{ $app->status === 'approved' ? 'border-emerald-300 bg-emerald-50/40' : 'border-slate-200 bg-slate-50' }} text-center">
                    <p class="text-xs font-bold uppercase text-slate-500">Tahap {{ $app->step_order }}: {{ $app->approver_role }}</p>
                    <div class="h-20 flex items-center justify-center my-2">
                        @if($app->status === 'approved' && $app->signature_path)
                            <img src="{{ asset('storage/' . $app->signature_path) }}" alt="TTD" class="max-h-16 mx-auto">
                        @elseif($app->status === 'approved')
                            <span class="text-xs font-bold text-emerald-600">[TER-ACC DIGITAL]</span>
                        @else
                            <span class="text-xs text-amber-600 font-medium">Menunggu Giliran...</span>
                        @endif
                    </div>
                    <p class="text-xs font-semibold text-slate-700">{{ $app->approver_name ?? 'Belum ditandatangani' }}</p>
                </div>
            @endforeach
        </div>
    </div>
@endsection
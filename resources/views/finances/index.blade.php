@extends('layouts.app')

@section('title', 'Keuangan & Bukti Nota')

@section('content')
    <div class="flex flex-wrap items-center justify-between gap-4 mb-6">
        <div>
            <h2 class="text-2xl font-bold text-slate-900">Keuangan Organisasi & Transparansi Nota</h2>
            <p class="text-sm text-slate-500 mt-1">
                @if(auth()->user()->role === 'bendahara')
                    Mode Bendahara Umum: Anda memiliki akses penuh untuk mencatat, mengedit, dan menghapus kas.
                @else
                    Mode Transparansi (View-Only): Seluruh anggota dapat memantau arus kas dan bukti nota belanja.
                @endif
            </p>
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

    <!-- 3 Kartu Ringkasan Kas -->
    <div class="grid grid-cols-1 md:grid-cols-3 gap-6 mb-8">
        <div class="bg-white p-5 rounded-xl border border-[#E2E8F0]">
            <p class="text-xs font-semibold uppercase text-slate-400">Total Pemasukan</p>
            <p class="text-2xl font-bold text-emerald-600 mt-1">Rp {{ number_format($totalMasuk, 0, ',', '.') }}</p>
        </div>
        <div class="bg-white p-5 rounded-xl border border-[#E2E8F0]">
            <p class="text-xs font-semibold uppercase text-slate-400">Total Pengeluaran</p>
            <p class="text-2xl font-bold text-rose-600 mt-1">Rp {{ number_format($totalKeluar, 0, ',', '.') }}</p>
        </div>
        <div class="bg-white p-5 rounded-xl border border-[#E2E8F0]">
            <p class="text-xs font-semibold uppercase text-slate-400">Sisa Saldo Kas</p>
            <p class="text-2xl font-bold text-[#4F46E5] mt-1">Rp {{ number_format($sisaSaldo, 0, ',', '.') }}</p>
        </div>
    </div>

    <!-- Form Tambah Transaksi + Upload Foto Nota (KHUSUS BENDAHARA) -->
    @if(auth()->user()->role === 'bendahara')
    <div class="bg-white p-6 rounded-xl border border-[#E2E8F0] mb-8">
        <h3 class="font-bold text-slate-800 mb-4">+ Catat Transaksi & Upload Foto Nota</h3>
        <form action="{{ route('finances.store') }}" method="POST" enctype="multipart/form-data" class="grid grid-cols-1 md:grid-cols-3 gap-4">
            @csrf
            <div>
                <label class="block text-xs font-semibold text-slate-600 mb-1">Jenis Transaksi</label>
                <select name="type" class="w-full px-3.5 py-2 rounded-lg border border-slate-300 text-sm">
                    <option value="keluar">Pengeluaran (Belanja)</option>
                    <option value="masuk">Pemasukan (Dana Kas/Sponsor)</option>
                </select>
            </div>
            <div>
                <label class="block text-xs font-semibold text-slate-600 mb-1">Kategori</label>
                <input type="text" name="category" placeholder="Konsumsi / Perlengkapan / Dana Sekolah" class="w-full px-3.5 py-2 rounded-lg border border-slate-300 text-sm">
            </div>
            <div>
                <label class="block text-xs font-semibold text-slate-600 mb-1">Nominal (Rp)</label>
                <input type="number" name="amount" placeholder="150000" class="w-full px-3.5 py-2 rounded-lg border border-slate-300 text-sm">
            </div>
            <div>
                <label class="block text-xs font-semibold text-slate-600 mb-1">Keterangan Transaksi</label>
                <input type="text" name="description" placeholder="Contoh: Beli air mineral gelas 5 dus" class="w-full px-3.5 py-2 rounded-lg border border-slate-300 text-sm">
            </div>
            <div>
                <label class="block text-xs font-semibold text-slate-600 mb-1">Tanggal Transaksi</label>
                <input type="date" name="transaction_date" value="{{ date('Y-m-d') }}" class="w-full px-3.5 py-2 rounded-lg border border-slate-300 text-sm">
            </div>
            <div>
                <label class="block text-xs font-semibold text-slate-600 mb-1">Upload Foto Nota (JPG/PNG)</label>
                <input type="file" name="receipt_image" accept="image/*" class="w-full px-3 py-1.5 rounded-lg border border-slate-300 text-sm">
            </div>
            <div class="md:col-span-3">
                <button type="submit" class="px-5 py-2.5 rounded-lg bg-[#10B981] text-white text-sm font-semibold hover:bg-emerald-600">
                    Simpan Transaksi Kas
                </button>
            </div>
        </form>
    </div>
    @endif

    <!-- Tabel Riwayat Keuangan + Filter -->
    <div class="bg-white rounded-xl border border-[#E2E8F0] overflow-hidden">
        <div class="p-5 border-b border-[#E2E8F0] flex flex-wrap items-center justify-between gap-4">
            <h3 class="font-bold text-slate-800">Riwayat Arus Kas</h3>
            <form method="GET" action="{{ route('finances.index') }}" class="flex flex-wrap items-center gap-2 text-sm">
                <select name="type" class="px-3 py-1.5 rounded-lg border border-slate-300">
                    <option value="">Semua Jenis</option>
                    <option value="masuk" {{ $type === 'masuk' ? 'selected' : '' }}>Pemasukan</option>
                    <option value="keluar" {{ $type === 'keluar' ? 'selected' : '' }}>Pengeluaran</option>
                </select>
                <input type="date" name="start_date" value="{{ $startDate }}" class="px-3 py-1.5 rounded-lg border border-slate-300">
                <input type="date" name="end_date" value="{{ $endDate }}" class="px-3 py-1.5 rounded-lg border border-slate-300">
                <button type="submit" class="px-3.5 py-1.5 rounded-lg bg-slate-800 text-white font-medium">Filter</button>
                <a href="{{ route('finances.index') }}" class="px-3 py-1.5 rounded-lg border border-slate-300 text-slate-600">Reset</a>
            </form>
        </div>

        <div class="overflow-x-auto">
            <table class="w-full text-left text-sm">
                <thead class="bg-slate-50 text-slate-600 border-b border-[#E2E8F0]">
                    <tr>
                        <th class="px-6 py-3 font-semibold">Tanggal</th>
                        <th class="px-6 py-3 font-semibold">Jenis</th>
                        <th class="px-6 py-3 font-semibold">Kategori & Keterangan</th>
                        <th class="px-6 py-3 font-semibold">Nominal</th>
                        <th class="px-6 py-3 font-semibold">Bukti Nota</th>
                        @if(auth()->user()->role === 'bendahara')
                            <th class="px-6 py-3 font-semibold">Aksi</th>
                        @endif
                    </tr>
                </thead>
                <tbody class="divide-y divide-[#E2E8F0]">
                    @forelse($finances as $f)
                        <tr class="hover:bg-slate-50">
                            <td class="px-6 py-3.5 text-slate-600">{{ \Carbon\Carbon::parse($f->transaction_date)->format('d M Y') }}</td>
                            <td class="px-6 py-3.5">
                                <span class="px-2.5 py-0.5 rounded-full text-xs font-semibold {{ $f->type === 'masuk' ? 'bg-emerald-50 text-emerald-700' : 'bg-rose-50 text-rose-700' }}">
                                    {{ $f->type === 'masuk' ? 'Masuk' : 'Keluar' }}
                                </span>
                            </td>
                            <td class="px-6 py-3.5">
                                <p class="font-medium text-slate-900">{{ $f->description }}</p>
                                <p class="text-xs text-slate-400">Kategori: {{ $f->category }} • Dicatat: {{ $f->recorder_name }}</p>
                            </td>
                            <td class="px-6 py-3.5 font-semibold {{ $f->type === 'masuk' ? 'text-emerald-600' : 'text-rose-600' }}">
                                {{ $f->type === 'masuk' ? '+' : '-' }} Rp {{ number_format($f->amount, 0, ',', '.') }}
                            </td>
                            <td class="px-6 py-3.5">
                                @if($f->receipt_image)
                                    <a href="{{ asset('storage/' . $f->receipt_image) }}" target="_blank" class="text-xs font-semibold text-[#4F46E5] underline">
                                        Lihat Foto Nota
                                    </a>
                                @else
                                    <span class="text-xs text-slate-400">Tanpa nota</span>
                                @endif
                            </td>
                            @if(auth()->user()->role === 'bendahara')
                            <td class="px-6 py-3.5">
                                <form action="{{ route('finances.destroy', $f->id) }}" method="POST" onsubmit="return confirm('Yakin ingin menghapus transaksi ini?');">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="text-xs font-semibold text-rose-600 hover:underline">Hapus</button>
                                </form>
                            </td>
                            @endif
                        </tr>
                    @empty
                        <tr><td colspan="6" class="px-6 py-6 text-center text-slate-400">Belum ada catatan transaksi.</td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
@endsection
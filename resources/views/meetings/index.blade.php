@extends('layouts.app')

@section('title', 'Jadwal Rapat Rutin')

@section('content')
    <div class="mb-6">
        <h2 class="text-2xl font-bold text-slate-900">Jadwal Rapat Rutin & Koordinasi</h2>
        <p class="text-sm text-slate-500 mt-1">Dikelola oleh Sekretaris untuk seluruh pengurus dan divisi.</p>
    </div>

    @if(session('success'))
        <div class="mb-5 p-4 rounded-xl bg-emerald-50 border border-emerald-200 text-emerald-700 text-sm font-medium">{{ session('success') }}</div>
    @endif

    @if($errors->any())
        <div class="mb-5 p-4 rounded-xl bg-rose-50 border border-rose-200 text-rose-700 text-sm">
            @foreach($errors->all() as $err) <p>{{ $err }}</p> @endforeach
        </div>
    @endif

    @if(in_array(auth()->user()->role, ['sekretaris', 'ketua']))
    <div class="bg-white p-6 rounded-xl border border-[#E2E8F0] mb-8">
        <h3 class="font-bold text-slate-800 mb-4">+ Buat Jadwal Rapat Baru</h3>
        <form action="{{ route('meetings.store') }}" method="POST" class="grid grid-cols-1 md:grid-cols-4 gap-4 items-end">
            @csrf
            <div>
                <label class="block text-xs font-semibold text-slate-600 mb-1">Agenda Rapat</label>
                <input type="text" name="title" placeholder="Contoh: Rapat Evaluasi Mingguan" class="w-full px-3.5 py-2 rounded-lg border border-slate-300 text-sm">
            </div>
            <div>
                <label class="block text-xs font-semibold text-slate-600 mb-1">Kategori</label>
                <select name="category" class="w-full px-3.5 py-2 rounded-lg border border-slate-300 text-sm">
                    <option value="rutin">Rapat Rutin</option>
                    <option value="koordinasi">Koordinasi Acara</option>
                    <option value="evaluasi">Evaluasi</option>
                </select>
            </div>
            <div>
                <label class="block text-xs font-semibold text-slate-600 mb-1">Tanggal & Jam</label>
                <input type="datetime-local" name="meeting_date" class="w-full px-3.5 py-2 rounded-lg border border-slate-300 text-sm">
            </div>
            <div>
                <label class="block text-xs font-semibold text-slate-600 mb-1">Lokasi / Link Video Call</label>
                <input type="text" name="location_or_link" placeholder="Ruang OSIS / Google Meet" class="w-full px-3.5 py-2 rounded-lg border border-slate-300 text-sm">
            </div>
            <div class="md:col-span-4">
                <button type="submit" class="px-5 py-2 rounded-lg bg-[#4F46E5] text-white text-sm font-semibold hover:bg-indigo-700">
                    Simpan & Umumkan Jadwal
                </button>
            </div>
        </form>
    </div>
    @endif

    <div class="bg-white rounded-xl border border-[#E2E8F0] overflow-hidden">
        <div class="p-5 border-b border-[#E2E8F0] flex items-center justify-between">
            <h3 class="font-bold text-slate-800">Daftar Agenda Rapat</h3>
            <form method="GET" action="{{ route('meetings.index') }}" class="flex gap-2 text-sm">
                <select name="category" onchange="this.form.submit()" class="px-3 py-1.5 rounded-lg border border-slate-300">
                    <option value="">Semua Kategori</option>
                    <option value="rutin" {{ $category === 'rutin' ? 'selected' : '' }}>Rapat Rutin</option>
                    <option value="koordinasi" {{ $category === 'koordinasi' ? 'selected' : '' }}>Koordinasi</option>
                    <option value="evaluasi" {{ $category === 'evaluasi' ? 'selected' : '' }}>Evaluasi</option>
                </select>
            </form>
        </div>
        <table class="w-full text-left text-sm">
            <thead class="bg-slate-50 text-slate-600 border-b border-[#E2E8F0]">
                <tr>
                    <th class="px-6 py-3 font-semibold">Agenda Rapat</th>
                    <th class="px-6 py-3 font-semibold">Kategori</th>
                    <th class="px-6 py-3 font-semibold">Waktu</th>
                    <th class="px-6 py-3 font-semibold">Lokasi / Link</th>
                    <th class="px-6 py-3 font-semibold">Dibuat Oleh</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-[#E2E8F0]">
                @forelse($meetings as $m)
                    <tr class="hover:bg-slate-50">
                        <td class="px-6 py-3.5 font-medium text-slate-900">{{ $m->title }}</td>
                        <td class="px-6 py-3.5 uppercase text-xs font-semibold text-indigo-600">{{ $m->category }}</td>
                        <td class="px-6 py-3.5 text-slate-600">{{ \Carbon\Carbon::parse($m->meeting_date)->format('d M Y, H:i') }} WIB</td>
                        <td class="px-6 py-3.5 text-slate-600">{{ $m->location_or_link }}</td>
                        <td class="px-6 py-3.5 text-slate-500">{{ $m->creator_name }}</td>
                    </tr>
                @empty
                    <tr><td colspan="5" class="px-6 py-6 text-center text-slate-400">Belum ada jadwal rapat.</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>
@endsection
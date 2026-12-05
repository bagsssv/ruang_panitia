@extends('layouts.app')

@section('title', 'Master Divisi & Anggota')

@section('content')
    <div class="mb-6">
        <h2 class="text-2xl font-bold text-slate-900">Master Data Divisi & Anggota Panitia</h2>
        <p class="text-sm text-slate-500 mt-1">Kelola struktur divisi, pengurus inti, dan pembagian hak akses role.</p>
    </div>

    @if(session('success'))
        <div class="mb-5 p-4 rounded-xl bg-emerald-50 border border-emerald-200 text-emerald-700 text-sm font-medium">
            {{ session('success') }}
        </div>
    @endif

    @if($errors->any())
        <div class="mb-5 p-4 rounded-xl bg-rose-50 border border-rose-200 text-rose-700 text-sm">
            <ul class="list-disc list-inside">
                @foreach($errors->all() as $err)
                    <li>{{ $err }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <!-- Form Input (Hanya Ketua & Sekretaris yang bisa menambah) -->
    @if(in_array(auth()->user()->role, ['ketua', 'sekretaris']))
    <div class="grid grid-cols-1 lg:grid-cols-2 gap-6 mb-8">
        <!-- Form Tambah Divisi -->
        <div class="bg-white p-6 rounded-xl border border-[#E2E8F0]">
            <h3 class="font-bold text-slate-800 mb-4">+ Tambah Divisi Baru</h3>
            <form action="{{ route('master.divisions.store') }}" method="POST" class="space-y-3">
                @csrf
                <div>
                    <label class="block text-xs font-semibold text-slate-600 mb-1">Nama Divisi</label>
                    <input type="text" name="name" placeholder="Contoh: Divisi Humas & Publikasi" class="w-full px-3.5 py-2 rounded-lg border border-slate-300 text-sm">
                </div>
                <div>
                    <label class="block text-xs font-semibold text-slate-600 mb-1">Deskripsi Tugas</label>
                    <input type="text" name="description" placeholder="Tugas singkat divisi..." class="w-full px-3.5 py-2 rounded-lg border border-slate-300 text-sm">
                </div>
                <button type="submit" class="px-4 py-2 rounded-lg bg-[#4F46E5] text-white text-sm font-semibold hover:bg-indigo-700">
                    Simpan Divisi
                </button>
            </form>
        </div>

        <!-- Form Tambah Anggota -->
        <div class="bg-white p-6 rounded-xl border border-[#E2E8F0]">
            <h3 class="font-bold text-slate-800 mb-4">+ Tambah Anggota / Pengurus</h3>
            <form action="{{ route('master.users.store') }}" method="POST" class="space-y-3">
                @csrf
                <div class="grid grid-cols-2 gap-3">
                    <div>
                        <label class="block text-xs font-semibold text-slate-600 mb-1">Nama Lengkap</label>
                        <input type="text" name="name" placeholder="Nama siswa/guru" class="w-full px-3.5 py-2 rounded-lg border border-slate-300 text-sm">
                    </div>
                    <div>
                        <label class="block text-xs font-semibold text-slate-600 mb-1">Email Login</label>
                        <input type="email" name="email" placeholder="nama@sekolah.sch.id" class="w-full px-3.5 py-2 rounded-lg border border-slate-300 text-sm">
                    </div>
                </div>
                <div class="grid grid-cols-2 gap-3">
                    <div>
                        <label class="block text-xs font-semibold text-slate-600 mb-1">Divisi</label>
                        <select name="division_id" class="w-full px-3.5 py-2 rounded-lg border border-slate-300 text-sm">
                            <option value="">-- Tanpa Divisi --</option>
                            @foreach($divisions as $div)
                                <option value="{{ $div->id }}">{{ $div->name }}</option>
                            @endforeach
                        </select>
                    </div>
                    <div>
                        <label class="block text-xs font-semibold text-slate-600 mb-1">Hak Akses (Role)</label>
                        <select name="role" class="w-full px-3.5 py-2 rounded-lg border border-slate-300 text-sm">
                            <option value="anggota">Anggota Panitia</option>
                            <option value="sekretaris">Sekretaris</option>
                            <option value="bendahara">Bendahara Umum</option>
                            <option value="ketua">Ketua Organisasi</option>
                            <option value="pembina">Pembina</option>
                        </select>
                    </div>
                </div>
                <button type="submit" class="px-4 py-2 rounded-lg bg-[#4F46E5] text-white text-sm font-semibold hover:bg-indigo-700">
                    Simpan Anggota
                </button>
            </form>
        </div>
    </div>
    @endif

    <!-- Tabel Anggota + Form Search, Filter, & Sorting -->
    <div class="bg-white rounded-xl border border-[#E2E8F0] overflow-hidden">
        <div class="p-5 border-b border-[#E2E8F0] flex flex-wrap items-center justify-between gap-4">
            <h3 class="font-bold text-slate-800">Daftar Pengurus & Anggota ({{ $users->count() }})</h3>
            <form method="GET" action="{{ route('master.index') }}" class="flex flex-wrap items-center gap-2 text-sm">
                <input type="text" name="search" value="{{ $search }}" placeholder="Cari nama / email..." class="px-3 py-1.5 rounded-lg border border-slate-300">
                <select name="role" class="px-3 py-1.5 rounded-lg border border-slate-300">
                    <option value="">Semua Role</option>
                    <option value="ketua" {{ $roleFilter === 'ketua' ? 'selected' : '' }}>Ketua</option>
                    <option value="sekretaris" {{ $roleFilter === 'sekretaris' ? 'selected' : '' }}>Sekretaris</option>
                    <option value="bendahara" {{ $roleFilter === 'bendahara' ? 'selected' : '' }}>Bendahara</option>
                    <option value="anggota" {{ $roleFilter === 'anggota' ? 'selected' : '' }}>Anggota</option>
                    <option value="pembina" {{ $roleFilter === 'pembina' ? 'selected' : '' }}>Pembina</option>
                </select>
                <select name="sort" class="px-3 py-1.5 rounded-lg border border-slate-300">
                    <option value="asc" {{ $sort === 'asc' ? 'selected' : '' }}>Urut: A - Z</option>
                    <option value="desc" {{ $sort === 'desc' ? 'selected' : '' }}>Urut: Z - A</option>
                </select>
                <button type="submit" class="px-3.5 py-1.5 rounded-lg bg-slate-800 text-white font-medium hover:bg-slate-700">Filter</button>
                <a href="{{ route('master.index') }}" class="px-3 py-1.5 rounded-lg border border-slate-300 text-slate-600 hover:bg-slate-50">Reset</a>
            </form>
        </div>

        <table class="w-full text-left text-sm">
            <thead class="bg-slate-50 text-slate-600 border-b border-[#E2E8F0]">
                <tr>
                    <th class="px-6 py-3 font-semibold">Nama</th>
                    <th class="px-6 py-3 font-semibold">Email</th>
                    <th class="px-6 py-3 font-semibold">Divisi</th>
                    <th class="px-6 py-3 font-semibold">Role</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-[#E2E8F0]">
                @forelse($users as $u)
                    <tr class="hover:bg-slate-50">
                        <td class="px-6 py-3.5 font-medium text-slate-900">{{ $u->name }}</td>
                        <td class="px-6 py-3.5 text-slate-600">{{ $u->email }}</td>
                        <td class="px-6 py-3.5 text-slate-600">{{ $u->division_name ?? '-' }}</td>
                        <td class="px-6 py-3.5">
                            <span class="px-2.5 py-0.5 rounded-full text-xs font-semibold uppercase bg-indigo-50 text-indigo-700">{{ $u->role }}</span>
                        </td>
                    </tr>
                @empty
                    <tr><td colspan="4" class="px-6 py-6 text-center text-slate-400">Data tidak ditemukan.</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>
@endsection
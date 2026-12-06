<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'RuangPanitia') — Manajemen Organisasi Sekolah</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700&display=swap" rel="stylesheet">
    <style>
        body { font-family: 'Plus Jakarta Sans', sans-serif; }
    </style>
</head>
<body class="bg-[#F8FAFC] text-slate-800 antialiased">
    <div class="flex min-h-screen">
        <!-- Sidebar Gelap Stabil (h-screen sticky top-0) -->
        <aside class="w-64 h-screen sticky top-0 bg-[#1E293B] text-white flex flex-col justify-between shrink-0 overflow-y-auto">
            <div>
                <!-- Brand Logo -->
                <div class="p-6 border-b border-slate-700/70">
                    <div class="flex items-center gap-3">
                        <img src="{{ asset('images/logo-ruangpanitia.jpg') }}" onerror="this.style.display='none'; this.nextElementSibling.style.display='flex';" alt="Logo" class="w-9 h-9 rounded-lg object-cover">
                        <div style="display:none;" class="w-9 h-9 rounded-lg bg-[#4F46E5] items-center justify-center font-bold text-lg">R</div>
                        <div>
                            <h1 class="font-bold text-base tracking-tight">RuangPanitia</h1>
                            <p class="text-xs text-slate-400">OSIS & Kepanitiaan</p>
                        </div>
                    </div>
                </div>

                <!-- Menu Navigasi Aktif Otomatis di Semua Role -->
                <nav class="p-4 space-y-1.5 text-sm">
                    <a href="{{ route('dashboard') }}"
                       class="flex items-center gap-3 px-3.5 py-2.5 rounded-lg transition {{ request()->routeIs('dashboard') ? 'bg-[#4F46E5] text-white font-semibold' : 'text-slate-300 hover:bg-slate-800' }}">
                        <span>Dashboard</span>
                    </a>

                    <a href="{{ route('documents.index') }}"
                       class="flex items-center justify-between px-3.5 py-2.5 rounded-lg transition {{ request()->routeIs('documents.*') ? 'bg-[#4F46E5] text-white font-semibold' : 'text-slate-300 hover:bg-slate-800' }}">
                        <span>Pusat Surat & Proposal</span>
                        <span class="text-[10px] {{ request()->routeIs('documents.*') ? 'bg-white/20 text-white' : 'bg-indigo-500/20 text-indigo-300' }} px-2 py-0.5 rounded-full">TTD</span>
                    </a>

                    <a href="{{ route('finances.index') }}"
                       class="flex items-center justify-between px-3.5 py-2.5 rounded-lg transition {{ request()->routeIs('finances.*') ? 'bg-[#4F46E5] text-white font-semibold' : 'text-slate-300 hover:bg-slate-800' }}">
                        <span>Keuangan & Nota</span>
                        @if(auth()->user()->role === 'bendahara')
                            <span class="text-[10px] {{ request()->routeIs('finances.*') ? 'bg-white/20 text-white' : 'bg-emerald-500/20 text-emerald-300' }} px-2 py-0.5 rounded-full">CRUD</span>
                        @else
                            <span class="text-[10px] {{ request()->routeIs('finances.*') ? 'bg-white/20 text-white' : 'bg-slate-700 text-slate-300' }} px-2 py-0.5 rounded-full">View</span>
                        @endif
                    </a>

                    <a href="{{ route('meetings.index') }}"
                       class="flex items-center gap-3 px-3.5 py-2.5 rounded-lg transition {{ request()->routeIs('meetings.*') ? 'bg-[#4F46E5] text-white font-semibold' : 'text-slate-300 hover:bg-slate-800' }}">
                        <span>Jadwal Rapat</span>
                    </a>

                    @if(in_array(auth()->user()->role, ['ketua', 'sekretaris']))
                    <a href="{{ route('master.index') }}"
                       class="flex items-center gap-3 px-3.5 py-2.5 rounded-lg transition {{ request()->routeIs('master.*') ? 'bg-[#4F46E5] text-white font-semibold' : 'text-slate-300 hover:bg-slate-800' }}">
                        <span>Master Divisi & Anggota</span>
                    </a>
                    @endif

                    <a href="{{ route('reports.index') }}"
                       class="flex items-center gap-3 px-3.5 py-2.5 rounded-lg transition {{ request()->routeIs('reports.*') ? 'bg-[#4F46E5] text-white font-semibold' : 'text-slate-300 hover:bg-slate-800' }}">
                        <span>Laporan Cetak (PDF)</span>
                    </a>
                </nav>
            </div>

            <!-- Profil & Logout Tetap Terkunci di Bawah -->
            <div class="p-4 border-t border-slate-700/70 bg-[#1E293B]">
                <div class="mb-3 px-2">
                    <p class="text-sm font-semibold text-white truncate">{{ auth()->user()->name }}</p>
                    <span class="inline-block mt-1 text-[11px] uppercase tracking-wider font-semibold px-2 py-0.5 rounded bg-indigo-500/20 text-indigo-300">
                        Role: {{ auth()->user()->role }}
                    </span>
                </div>
                <form action="{{ route('logout') }}" method="POST">
                    @csrf
                    <button type="submit" class="w-full text-left px-3.5 py-2 rounded-lg text-sm text-rose-400 hover:bg-rose-500/10 font-medium transition">
                        Keluar / Logout
                    </button>
                </form>
            </div>
        </aside>

        <!-- Konten Utama -->
        <main class="flex-1 p-8">
            @yield('content')
        </main>
    </div>

    <script src="{{ asset('js/app-helpers.js') }}"></script>
</body>
</html>
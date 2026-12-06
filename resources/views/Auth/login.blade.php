<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Masuk — RuangPanitia</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700&display=swap" rel="stylesheet">
    <style>
        body { font-family: 'Plus Jakarta Sans', sans-serif; }
        .bg-grid-pattern {
            background-image: radial-gradient(#cbd5e1 1px, transparent 1px);
            background-size: 24px 24px;
        }
    </style>
</head>
<body class="bg-[#F8FAFC] min-h-screen flex overflow-x-hidden">

    <!-- Panel Kiri: Branding Gelap Lebih Ramping (38%) -->
    <div class="hidden lg:flex lg:w-[38%] bg-[#1E293B] text-white p-10 flex-col justify-between shrink-0 relative overflow-hidden">
        <!-- Aksen Dekorasi Halus di Panel Gelap -->
        <div class="absolute -bottom-24 -left-24 w-72 h-72 rounded-full bg-[#4F46E5]/20 blur-3xl pointer-events-none"></div>

        <div class="flex items-center gap-3 relative z-10">
            <img src="{{ asset('images/logo-ruangpanitia.jpg') }}" onerror="this.style.display='none'; this.nextElementSibling.style.display='flex';" alt="Logo" class="w-10 h-10 rounded-xl object-cover">
            <div style="display:none;" class="w-10 h-10 rounded-xl bg-[#4F46E5] items-center justify-center font-bold text-lg">R</div>
            <div>
                <h1 class="font-bold text-lg tracking-tight">RuangPanitia</h1>
                <p class="text-xs text-slate-400">OSIS & Kepanitiaan Sekolah</p>
            </div>
        </div>

        <div class="space-y-5 relative z-10">
            <span class="inline-block px-3 py-1 rounded-full text-xs font-semibold bg-indigo-500/20 text-indigo-300 border border-indigo-400/20">
                Sistem Informasi Kepanitiaan
            </span>
            <h2 class="text-2xl xl:text-3xl font-bold leading-snug">
                Kelola Surat, Proposal, & Kas dalam Satu Ruang.
            </h2>
            <p class="text-sm text-slate-300 leading-relaxed">
                Format surat peminjaman resmi, tanda tangan digital berjenjang, serta transparansi kas berbasis bukti nota.
            </p>

            <div class="bg-slate-800/80 border border-slate-700/80 rounded-2xl p-4 space-y-3">
                <div class="flex items-center justify-between text-xs">
                    <span class="text-slate-400">Status Sistem</span>
                    <span class="text-[#10B981] font-semibold flex items-center gap-1.5">
                        <span class="w-2 h-2 rounded-full bg-[#10B981]"></span> Terhubung MySQL
                    </span>
                </div>
                <div class="grid grid-cols-3 gap-2 text-center text-xs">
                    <div class="p-2 rounded-xl bg-slate-900/70 border border-slate-700/70">
                        <p class="font-bold text-white">Surat</p>
                        <p class="text-[10px] text-slate-400 mt-0.5">Format Baku</p>
                    </div>
                    <div class="p-2 rounded-xl bg-slate-900/70 border border-slate-700/70">
                        <p class="font-bold text-white">TTD Digital</p>
                        <p class="text-[10px] text-slate-400 mt-0.5">ACC Urut</p>
                    </div>
                    <div class="p-2 rounded-xl bg-slate-900/70 border border-slate-700/70">
                        <p class="font-bold text-white">Keuangan</p>
                        <p class="text-[10px] text-slate-400 mt-0.5">Bukti Nota</p>
                    </div>
                </div>
            </div>
        </div>

        <p class="text-xs text-slate-400 relative z-10">&copy; {{ date('Y') }} RuangPanitia • SMK Negeri 4 Bojonegoro</p>
    </div>

    <!-- Panel Kanan: Area Form dengan Latar Pattern & Glow (62%) -->
    <div class="w-full lg:w-[62%] bg-[#F8FAFC] bg-grid-pattern relative flex flex-col justify-between p-6 sm:p-10 overflow-hidden">
        <!-- Aksen Visual Latar Belakang Form -->
        <div class="absolute top-10 right-10 w-80 h-80 bg-indigo-200/40 rounded-full blur-3xl pointer-events-none"></div>
        <div class="absolute bottom-10 left-10 w-72 h-72 bg-emerald-200/30 rounded-full blur-3xl pointer-events-none"></div>

        <!-- Bar Atas Tipis -->
        <div class="relative z-10 flex items-center justify-between text-xs text-slate-500">
            <div class="flex items-center gap-2 lg:hidden">
                <div class="w-8 h-8 rounded-lg bg-[#4F46E5] text-white font-bold flex items-center justify-center">R</div>
                <span class="font-bold text-sm text-slate-900">RuangPanitia</span>
            </div>
            <span class="hidden sm:inline-block ml-auto px-3 py-1 rounded-full bg-white/80 backdrop-blur border border-slate-200 text-slate-600 font-medium">
                Portal Pengurus Organisasi & Pembina
            </span>
        </div>

        <!-- Card Form Login -->
        <div class="relative z-10 w-full max-w-md mx-auto my-auto bg-white/95 backdrop-blur rounded-2xl border border-[#E2E8F0] p-8 shadow-xl shadow-slate-200/60">
            <div class="mb-6">
                <div class="w-11 h-11 rounded-xl bg-indigo-50 text-[#4F46E5] flex items-center justify-center mb-4 border border-indigo-100">
                    <svg xmlns="http://www.w3.org/2000/svg" class="w-5 h-5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M12 15v2m-6 4h12a2 2 0 002-2v-6a2 2 0 00-2-2H6a2 2 0 00-2 2v6a2 2 0 002 2zm10-10V7a4 4 0 00-8 0v4h8z" />
                    </svg>
                </div>
                <h2 class="text-2xl font-bold text-slate-900">Masuk ke Akun Anda</h2>
                <p class="text-sm text-slate-500 mt-1">Gunakan email dan password pengurus yang terdaftar di database.</p>
            </div>

            @if(session('success'))
                <div class="mb-5 p-3.5 rounded-xl bg-emerald-50 border border-emerald-200 text-emerald-700 text-sm font-medium">
                    {{ session('success') }}
                </div>
            @endif

            @if ($errors->any())
                <div class="mb-5 p-3.5 rounded-xl bg-rose-50 border border-rose-200 text-rose-700 text-sm">
                    <ul class="list-disc list-inside space-y-1">
                        @foreach ($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
            @endif

            <form action="{{ route('login.post') }}" method="POST" class="space-y-4">
                @csrf
                <div>
                    <label class="block text-sm font-medium text-slate-700 mb-1.5">Email Pengurus</label>
                    <input type="email" name="email" value="{{ old('email') }}" placeholder="nama@ruangpanitia.sch.id" required
                        class="w-full px-4 py-2.5 rounded-xl border border-slate-300 text-sm focus:outline-none focus:ring-2 focus:ring-[#4F46E5] focus:border-[#4F46E5]">
                </div>

                <div>
                    <label class="block text-sm font-medium text-slate-700 mb-1.5">Password</label>
                    <div class="relative">
                        <input type="password" id="passwordInput" name="password" placeholder="Masukkan password Anda" required
                            class="w-full pl-4 pr-11 py-2.5 rounded-xl border border-slate-300 text-sm focus:outline-none focus:ring-2 focus:ring-[#4F46E5] focus:border-[#4F46E5]">
                        <!-- Tombol Simbol Mata -->
                        <button type="button" onclick="togglePassword('passwordInput', 'eyeOpen', 'eyeClosed')"
                            class="absolute inset-y-0 right-0 px-3.5 flex items-center text-slate-400 hover:text-slate-700 focus:outline-none"
                            title="Lihat / Sembunyikan Password">
                            <!-- Ikon Mata Terbuka -->
                            <svg id="eyeOpen" xmlns="http://www.w3.org/2000/svg" class="w-5 h-5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z" />
                                <path stroke-linecap="round" stroke-linejoin="round" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z" />
                            </svg>
                            <!-- Ikon Mata Tercoret -->
                            <svg id="eyeClosed" xmlns="http://www.w3.org/2000/svg" class="w-5 h-5 hidden" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M13.875 18.825A10.05 10.05 0 0112 19c-4.478 0-8.268-2.943-9.543-7a9.97 9.97 0 011.563-3.029m5.858.908a3 3 0 114.243 4.243M9.878 9.878l4.242 4.242M9.88 9.88l-3.29-3.29m7.532 7.532l3.29 3.29M3 3l3.59 3.59m0 0A9.953 9.953 0 0112 5c4.478 0 8.268 2.943 9.543 7a10.025 10.025 0 01-4.132 5.411m0 0L21 21" />
                            </svg>
                        </button>
                    </div>

                    <!-- Opsi Lupa Sandi di Bawah Input Password -->
                    <div class="flex justify-end mt-2">
                        <button type="button" onclick="openResetModal()" class="text-xs font-semibold text-[#4F46E5] hover:text-indigo-700 hover:underline">
                            Lupa sandi?
                        </button>
                    </div>
                </div>

                <button type="submit" class="w-full py-3 px-4 rounded-xl bg-[#4F46E5] hover:bg-indigo-700 text-white font-semibold text-sm transition shadow-md shadow-indigo-500/20">
                    Masuk ke RuangPanitia
                </button>
            </form>
        </div>

        <!-- Footer Bawah -->
        <div class="relative z-10 text-center text-xs text-slate-400">
            Akses dibatasi berdasarkan Role (Ketua, Sekretaris, Bendahara, Anggota, Pembina)
        </div>
    </div>

    <!-- Modal Lupa Sandi -->
    <div id="resetModal" class="fixed inset-0 z-50 hidden bg-slate-900/50 backdrop-blur-sm flex items-center justify-center p-4">
        <div class="bg-white rounded-2xl border border-[#E2E8F0] w-full max-w-md p-6 shadow-2xl">
            <div class="flex items-center justify-between mb-4">
                <h3 class="text-lg font-bold text-slate-900">Atur Ulang Kata Sandi</h3>
                <button type="button" onclick="closeResetModal()" class="text-slate-400 hover:text-slate-600 text-xl leading-none">&times;</button>
            </div>
            <p class="text-xs text-slate-500 mb-4">Masukkan email pengurus yang terdaftar di database untuk membuat sandi baru.</p>

            <form action="{{ route('password.custom.reset') }}" method="POST" class="space-y-3.5">
                @csrf
                <div>
                    <label class="block text-xs font-semibold text-slate-700 mb-1">Email Terdaftar</label>
                    <input type="email" name="reset_email" required placeholder="nama@ruangpanitia.sch.id"
                        class="w-full px-3.5 py-2.5 rounded-xl border border-slate-300 text-sm focus:outline-none focus:ring-2 focus:ring-[#4F46E5]">
                </div>
                <div>
                    <label class="block text-xs font-semibold text-slate-700 mb-1">Password Baru (Min. 6 Karakter)</label>
                    <input type="password" name="new_password" required placeholder="••••••••"
                        class="w-full px-3.5 py-2.5 rounded-xl border border-slate-300 text-sm focus:outline-none focus:ring-2 focus:ring-[#4F46E5]">
                </div>
                <div>
                    <label class="block text-xs font-semibold text-slate-700 mb-1">Ulangi Password Baru</label>
                    <input type="password" name="new_password_confirmation" required placeholder="••••••••"
                        class="w-full px-3.5 py-2.5 rounded-xl border border-slate-300 text-sm focus:outline-none focus:ring-2 focus:ring-[#4F46E5]">
                </div>
                <div class="flex items-center justify-end gap-2 pt-2">
                    <button type="button" onclick="closeResetModal()" class="px-4 py-2 rounded-xl border border-slate-300 text-xs font-semibold text-slate-600 hover:bg-slate-50">
                        Batal
                    </button>
                    <button type="submit" class="px-4 py-2 rounded-xl bg-[#4F46E5] text-white text-xs font-semibold hover:bg-indigo-700">
                        Simpan Sandi Baru
                    </button>
                </div>
            </form>
        </div>
    </div>

    <script src="{{ asset('js/auth-login.js') }}"></script>
</body>
</html>
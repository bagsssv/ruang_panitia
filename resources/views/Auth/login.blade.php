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
    </style>
</head>
<body class="bg-[#F8FAFC] min-h-screen flex items-center justify-center p-4">
    <div class="w-full max-w-md bg-white rounded-2xl border border-[#E2E8F0] p-8 shadow-sm">
        <div class="text-center mb-6">
            <div class="w-12 h-12 rounded-xl bg-[#4F46E5] text-white font-bold text-xl flex items-center justify-center mx-auto mb-3">R</div>
            <h1 class="text-2xl font-bold text-slate-900">Masuk ke RuangPanitia</h1>
            <p class="text-sm text-slate-500 mt-1">Sistem Informasi Manajemen OSIS & Kepanitiaan Sekolah</p>
        </div>

        <!-- Alert Error Validasi / Gagal Login -->
        @if ($errors->any())
            <div class="mb-4 p-3.5 rounded-xl bg-rose-50 border border-rose-200 text-rose-700 text-sm">
                <ul class="list-disc list-inside space-y-1">
                    @foreach ($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        <!-- Tombol Cepat Simulasi 5 Role (Memudahkan Testing & Demo UKK) -->
        <div class="mb-5">
            <p class="text-xs font-semibold text-slate-500 uppercase tracking-wider mb-2">Pilih Role Cepat (Demo):</p>
            <div class="grid grid-cols-3 gap-1.5 text-xs">
                <button type="button" onclick="fillLogin('ketua@sekolah.sch.id')" class="py-1.5 px-2 rounded-lg border border-slate-200 hover:border-[#4F46E5] hover:bg-indigo-50 font-medium text-slate-700">Ketua</button>
                <button type="button" onclick="fillLogin('sekretaris@sekolah.sch.id')" class="py-1.5 px-2 rounded-lg border border-slate-200 hover:border-[#4F46E5] hover:bg-indigo-50 font-medium text-slate-700">Sekretaris</button>
                <button type="button" onclick="fillLogin('bendahara@sekolah.sch.id')" class="py-1.5 px-2 rounded-lg border border-slate-200 hover:border-[#4F46E5] hover:bg-indigo-50 font-medium text-slate-700">Bendahara</button>
                <button type="button" onclick="fillLogin('anggota@sekolah.sch.id')" class="py-1.5 px-2 rounded-lg border border-slate-200 hover:border-[#4F46E5] hover:bg-indigo-50 font-medium text-slate-700">Anggota</button>
                <button type="button" onclick="fillLogin('pembina@sekolah.sch.id')" class="py-1.5 px-2 rounded-lg border border-slate-200 hover:border-[#4F46E5] hover:bg-indigo-50 font-medium text-slate-700 col-span-2">Guru Pembina</button>
            </div>
        </div>

        <form action="{{ route('login.post') }}" method="POST" class="space-y-4">
            @csrf
            <div>
                <label class="block text-sm font-medium text-slate-700 mb-1">Email Panitia</label>
                <input type="email" id="email" name="email" value="{{ old('email') }}" placeholder="contoh: ketua@sekolah.sch.id"
                    class="w-full px-3.5 py-2.5 rounded-xl border border-slate-300 text-sm focus:outline-none focus:ring-2 focus:ring-[#4F46E5]">
            </div>

            <div>
                <label class="block text-sm font-medium text-slate-700 mb-1">Password</label>
                <input type="password" id="password" name="password" placeholder="••••••••"
                    class="w-full px-3.5 py-2.5 rounded-xl border border-slate-300 text-sm focus:outline-none focus:ring-2 focus:ring-[#4F46E5]">
            </div>

            <button type="submit" class="w-full py-2.5 px-4 rounded-xl bg-[#4F46E5] hover:bg-indigo-700 text-white font-semibold text-sm transition">
                Masuk ke Sistem
            </button>
        </form>
    </div>

    <script>
        function fillLogin(email) {
            document.getElementById('email').value = email;
            document.getElementById('password').value = 'password123';
        }
    </script>
</body>
</html>
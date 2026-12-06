<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;

class AuthController extends Controller
{
    // Menampilkan halaman login
    public function showLogin()
    {
        if (Auth::check()) {
            return redirect()->route('dashboard');
        }
        return view('auth.login');
    }

    // Proses Reset Password dari Modal Lupa Sandi
    public function resetPassword(Request $request)
    {
        $request->validate([
            'reset_email' => ['required', 'email', 'exists:users,email'],
            'new_password' => ['required', 'min:6', 'confirmed'],
        ], [
            'reset_email.required' => 'Email pengurus wajib diisi.',
            'reset_email.exists' => 'Email tidak terdaftar di database pengurus.',
            'new_password.required' => 'Password baru wajib diisi.',
            'new_password.min' => 'Password baru minimal 6 karakter.',
            'new_password.confirmed' => 'Konfirmasi password baru tidak cocok.',
        ]);

        DB::table('users')->where('email', $request->reset_email)->update([
            'password' => Hash::make($request->new_password),
            'updated_at' => now(),
        ]);

        return back()->with('success', 'Password berhasil diperbarui! Silakan masuk menggunakan sandi baru.');
    }

    // Proses validasi & pengecekan login ke database
    public function login(Request $request)
    {
        $credentials = $request->validate([
            'email' => ['required', 'email'],
            'password' => ['required'],
        ], [
            'email.required' => 'Email panitia wajib diisi.',
            'email.email' => 'Format email tidak valid.',
            'password.required' => 'Password wajib diisi.',
        ]);

        if (Auth::attempt($credentials)) {
            $request->session()->regenerate();
            return redirect()->intended(route('dashboard'));
        }

        return back()->withErrors([
            'email' => 'Email atau password salah! Silakan cek kembali.',
        ])->onlyInput('email');
    }

    // Halaman Dashboard (Menarik ringkasan data dari database)
    public function dashboard()
    {
        $user = Auth::user();

        // Hitung total pemasukan, pengeluaran, dan sisa saldo kas
        $totalMasuk = DB::table('finances')->where('type', 'masuk')->sum('amount');
        $totalKeluar = DB::table('finances')->where('type', 'keluar')->sum('amount');
        $sisaSaldo = $totalMasuk - $totalKeluar;

        // Hitung dokumen yang masih menunggu ACC & yang sudah siap print
        $dokumenMenunggu = DB::table('documents')->where('status', 'menunggu')->count();
        $dokumenSiapPrint = DB::table('documents')->where('status', 'siap_print')->count();

        // Ambil daftar dokumen terbaru beserta nama pengajunya
        $recentDocuments = DB::table('documents')
            ->join('users', 'documents.user_id', '=', 'users.id')
            ->select('documents.*', 'users.name as creator_name')
            ->orderByDesc('documents.created_at')
            ->limit(5)
            ->get();

        // Ambil jadwal rapat terdekat
        $upcomingMeetings = DB::table('meetings')
            ->orderBy('meeting_date', 'asc')
            ->limit(3)
            ->get();

        return view('dashboard.index', compact(
            'user',
            'totalMasuk',
            'totalKeluar',
            'sisaSaldo',
            'dokumenMenunggu',
            'dokumenSiapPrint',
            'recentDocuments',
            'upcomingMeetings'
        ));
    }

    // Proses Logout & hapus session
    public function logout(Request $request)
    {
        Auth::logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();
        return redirect()->route('login');
    }
}
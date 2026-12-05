<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;

class MasterController extends Controller
{
    // READ: Menampilkan Master Divisi & Anggota + Search, Filter, Sorting
    public function index(Request $request)
    {
        $search = $request->query('search');
        $roleFilter = $request->query('role');
        $sort = $request->query('sort', 'asc'); // asc atau desc

        $divisions = DB::table('divisions')->orderBy('name', 'asc')->get();

        $usersQuery = DB::table('users')
            ->leftJoin('divisions', 'users.division_id', '=', 'divisions.id')
            ->select('users.*', 'divisions.name as division_name');

        // Fitur Pencarian (Search Nama / Email)
        if ($search) {
            $usersQuery->where(function ($q) use ($search) {
                $q->where('users.name', 'like', "%{$search}%")
                  ->orWhere('users.email', 'like', "%{$search}%");
            });
        }

        // Fitur Filter berdasarkan Role
        if ($roleFilter) {
            $usersQuery->where('users.role', $roleFilter);
        }

        // Fitur Pengurutan (Sorting Nama A-Z / Z-A)
        $users = $usersQuery->orderBy('users.name', $sort)->get();

        return view('master.index', compact('divisions', 'users', 'search', 'roleFilter', 'sort'));
    }

    // CREATE: Tambah Divisi Baru
    public function storeDivision(Request $request)
    {
        $request->validate([
            'name' => 'required|string|max:100',
            'description' => 'nullable|string|max:255',
        ], [
            'name.required' => 'Nama divisi wajib diisi.',
        ]);

        try {
            DB::table('divisions')->insert([
                'name' => $request->name,
                'description' => $request->description,
                'created_at' => now(),
                'updated_at' => now(),
            ]);

            return back()->with('success', 'Divisi baru berhasil ditambahkan!');
        } catch (\Exception $e) {
            return back()->withErrors(['error' => 'Gagal menyimpan divisi: ' . $e->getMessage()]);
        }
    }

    // CREATE: Tambah Anggota / Pengurus Baru
    public function storeUser(Request $request)
    {
        $request->validate([
            'name' => 'required|string|max:100',
            'email' => 'required|email|unique:users,email',
            'role' => 'required|in:ketua,sekretaris,bendahara,anggota,pembina',
            'division_id' => 'nullable|exists:divisions,id',
        ], [
            'name.required' => 'Nama anggota wajib diisi.',
            'email.required' => 'Email wajib diisi.',
            'email.unique' => 'Email sudah terdaftar, gunakan email lain.',
        ]);

        try {
            DB::table('users')->insert([
                'name' => $request->name,
                'email' => $request->email,
                'password' => Hash::make('password123'), // Password default
                'role' => $request->role,
                'division_id' => $request->division_id,
                'created_at' => now(),
                'updated_at' => now(),
            ]);

            return back()->with('success', 'Anggota berhasil ditambahkan (Password default: password123).');
        } catch (\Exception $e) {
            return back()->withErrors(['error' => 'Gagal menambah anggota: ' . $e->getMessage()]);
        }
    }
}
<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;

class FinanceController extends Controller
{
    // READ & FILTER: Bisa diakses semua role (Bendahara = CRUD, Role lain = View-Only)
    public function index(Request $request)
    {
        $type = $request->query('type');
        $startDate = $request->query('start_date');
        $endDate = $request->query('end_date');

        $query = DB::table('finances')
            ->join('users', 'finances.user_id', '=', 'users.id')
            ->select('finances.*', 'users.name as recorder_name');

        if ($type) {
            $query->where('finances.type', $type);
        }
        if ($startDate && $endDate) {
            $query->whereBetween('finances.transaction_date', [$startDate, $endDate]);
        }

        $finances = $query->orderByDesc('finances.transaction_date')->orderByDesc('finances.id')->get();

        $totalMasuk = DB::table('finances')->where('type', 'masuk')->sum('amount');
        $totalKeluar = DB::table('finances')->where('type', 'keluar')->sum('amount');
        $sisaSaldo = $totalMasuk - $totalKeluar;

        return view('finances.index', compact(
            'finances', 'totalMasuk', 'totalKeluar', 'sisaSaldo', 'type', 'startDate', 'endDate'
        ));
    }

    // CREATE: Khusus Bendahara Umum
    public function store(Request $request)
    {
        if (Auth::user()->role !== 'bendahara') {
            abort(403, 'Akses ditolak! Hanya Bendahara Umum yang dapat mencatat transaksi.');
        }

        $request->validate([
            'type' => 'required|in:masuk,keluar',
            'category' => 'required|string|max:100',
            'amount' => 'required|numeric|min:1',
            'description' => 'required|string|max:255',
            'transaction_date' => 'required|date',
            'receipt_image' => 'nullable|image|mimes:jpg,jpeg,png|max:2048',
        ], [
            'amount.required' => 'Nominal wajib diisi.',
            'amount.numeric' => 'Nominal harus berupa angka.',
            'receipt_image.image' => 'File bukti nota harus berupa gambar (JPG/PNG).',
            'receipt_image.max' => 'Ukuran foto nota maksimal 2MB.',
        ]);

        try {
            $imagePath = null;
            if ($request->hasFile('receipt_image')) {
                $imagePath = $request->file('receipt_image')->store('receipts', 'public');
            }

            DB::table('finances')->insert([
                'user_id' => Auth::id(),
                'type' => $request->type,
                'category' => $request->category,
                'amount' => $request->amount,
                'description' => $request->description,
                'receipt_image' => $imagePath,
                'transaction_date' => $request->transaction_date,
                'created_at' => now(),
                'updated_at' => now(),
            ]);

            return back()->with('success', 'Transaksi keuangan berhasil dicatat!');
        } catch (\Exception $e) {
            return back()->withErrors(['error' => 'Gagal menyimpan transaksi: ' . $e->getMessage()]);
        }
    }

    // UPDATE: Khusus Bendahara Umum
    public function update(Request $request, $id)
    {
        if (Auth::user()->role !== 'bendahara') {
            abort(403, 'Akses ditolak!');
        }

        $request->validate([
            'type' => 'required|in:masuk,keluar',
            'category' => 'required|string|max:100',
            'amount' => 'required|numeric|min:1',
            'description' => 'required|string|max:255',
            'transaction_date' => 'required|date',
        ]);

        try {
            DB::table('finances')->where('id', $id)->update([
                'type' => $request->type,
                'category' => $request->category,
                'amount' => $request->amount,
                'description' => $request->description,
                'transaction_date' => $request->transaction_date,
                'updated_at' => now(),
            ]);

            return back()->with('success', 'Data transaksi berhasil diperbarui!');
        } catch (\Exception $e) {
            return back()->withErrors(['error' => 'Gagal update transaksi: ' . $e->getMessage()]);
        }
    }

    // DELETE: Khusus Bendahara Umum
    public function destroy($id)
    {
        if (Auth::user()->role !== 'bendahara') {
            abort(403, 'Akses ditolak!');
        }

        try {
            $finance = DB::table('finances')->where('id', $id)->first();
            if ($finance && $finance->receipt_image) {
                Storage::disk('public')->delete($finance->receipt_image);
            }

            DB::table('finances')->where('id', $id)->delete();
            return back()->with('success', 'Transaksi berhasil dihapus!');
        } catch (\Exception $e) {
            return back()->withErrors(['error' => 'Gagal menghapus transaksi: ' . $e->getMessage()]);
        }
    }
}
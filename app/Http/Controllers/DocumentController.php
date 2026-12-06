<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;

class DocumentController extends Controller
{
    // Daftar Surat & Proposal + Filter Status & Pencarian
    public function index(Request $request)
    {
        $status = $request->query('status');
        $search = $request->query('search');

        $query = DB::table('documents')
            ->join('users', 'documents.user_id', '=', 'users.id')
            ->select('documents.*', 'users.name as creator_name');

        if ($status) {
            $query->where('documents.status', $status);
        }
        if ($search) {
            $query->where(function ($q) use ($search) {
                $q->where('documents.title', 'like', "%{$search}%")
                  ->orWhere('documents.doc_number', 'like', "%{$search}%");
            });
        }

        $documents = $query->orderByDesc('documents.created_at')->get();

        return view('documents.index', compact('documents', 'status', 'search'));
    }

    // Upload Gambar Tanda Tangan Digital (Sekretaris, Bendahara, Ketua, Pembina)
    public function uploadSignature(Request $request)
    {
        if (!in_array(Auth::user()->role, ['sekretaris', 'bendahara', 'ketua', 'pembina'])) {
            abort(403, 'Role Anda tidak memiliki wewenang tanda tangan dokumen.');
        }

        $request->validate([
            'signature' => 'required|image|mimes:png,jpg,jpeg|max:2048',
        ], [
            'signature.required' => 'Pilih file gambar tanda tangan terlebih dahulu.',
            'signature.image' => 'File TTD harus berupa gambar (PNG/JPG).',
        ]);

        try {
            $user = Auth::user();
            if ($user->signature_path) {
                Storage::disk('public')->delete($user->signature_path);
            }

            $path = $request->file('signature')->store('signatures', 'public');
            DB::table('users')->where('id', $user->id)->update([
                'signature_path' => $path,
                'updated_at' => now(),
            ]);

            return back()->with('success', 'Tanda tangan digital berhasil disimpan!');
        } catch (\Exception $e) {
            return back()->withErrors(['error' => 'Gagal menyimpan TTD: ' . $e->getMessage()]);
        }
    }

    // Form Buat Surat Peminjaman / Proposal Baru
    public function create()
    {
        return view('documents.create');
    }

    // Simpan Transaksi Header-Detail (documents + document_items + document_approvals)
  // Simpan Surat Peminjaman ATAU Proposal Kegiatan (Header - Detail)
    public function store(Request $request)
    {
        $rules = [
            'type' => 'required|in:surat_peminjaman,proposal',
            'title' => 'required|string|max:200',
            'event_date' => 'required|date',
            'event_time' => 'required|string|max:100',
            'event_location' => 'required|string|max:150',
            'approvers' => 'required|array|min:1',
            'item_name' => 'required|array|min:1',
            'item_name.*' => 'required|string|max:150',
            'qty.*' => 'required|integer|min:1',
        ];

        if ($request->type === 'surat_peminjaman') {
            $rules['target_recipient'] = 'required|string|max:150';
            $rules['letter_body'] = 'required|string';
        } else {
            $rules['academic_year'] = 'required|string|max:50';
            $rules['event_theme'] = 'required|string|max:255';
            $rules['background'] = 'required|string';
            $rules['basis_and_goals'] = 'required|string';
            $rules['participants_concept'] = 'required|string';
            $rules['rundown'] = 'required|string';
            $rules['unit_price.*'] = 'required|numeric|min:0';
        }

        $request->validate($rules, [
            'approvers.required' => 'Pilih minimal 1 pejabat penandatangan (ACC).',
            'item_name.*.required' => 'Nama barang atau uraian anggaran tidak boleh kosong.',
        ]);

        DB::beginTransaction();
        try {
            $prefix = $request->type === 'proposal' ? 'PROP' : 'SP';
            $count = DB::table('documents')->count() + 1;
            $docNumber = str_pad($count, 3, '0', STR_PAD_LEFT) . "/{$prefix}-OSIS/XII/2026";

            $docId = DB::table('documents')->insertGetId([
                'user_id' => Auth::id(),
                'doc_number' => $docNumber,
                'type' => $request->type,
                'title' => $request->title,
                'academic_year' => $request->type === 'proposal' ? $request->academic_year : null,
                'event_theme' => $request->type === 'proposal' ? $request->event_theme : null,
                'target_recipient' => $request->type === 'surat_peminjaman'
                    ? $request->target_recipient
                    : 'Kepala SMK Negeri 4 Bojonegoro & Waka Kesiswaan',
                'event_date' => $request->event_date,
                'event_time' => $request->event_time,
                'event_location' => $request->event_location,
                'letter_body' => $request->type === 'surat_peminjaman' ? $request->letter_body : null,
                'background' => $request->type === 'proposal' ? $request->background : null,
                'basis_and_goals' => $request->type === 'proposal' ? $request->basis_and_goals : null,
                'participants_concept' => $request->type === 'proposal' ? $request->participants_concept : null,
                'rundown' => $request->type === 'proposal' ? $request->rundown : null,
                'status' => 'menunggu',
                'created_at' => now(),
                'updated_at' => now(),
            ]);

            foreach ($request->item_name as $index => $name) {
                $qty = (int) ($request->qty[$index] ?? 1);
                $price = $request->type === 'proposal' ? (int) ($request->unit_price[$index] ?? 0) : 0;
                $category = $request->type === 'proposal' ? ($request->item_category[$index] ?? 'Umum') : 'Sarpras';

                DB::table('document_items')->insert([
                    'document_id' => $docId,
                    'item_category' => $category,
                    'item_name' => $name,
                    'qty' => $qty,
                    'unit_price' => $price,
                    'subtotal' => $qty * $price,
                    'created_at' => now(),
                    'updated_at' => now(),
                ]);
            }

            $hierarchy = ['sekretaris', 'bendahara', 'ketua', 'pembina'];
            $selectedApprovers = array_values(array_intersect($hierarchy, $request->approvers));

            foreach ($selectedApprovers as $order => $role) {
                DB::table('document_approvals')->insert([
                    'document_id' => $docId,
                    'approver_role' => $role,
                    'step_order' => $order + 1,
                    'status' => 'pending',
                    'created_at' => now(),
                    'updated_at' => now(),
                ]);
            }

            DB::commit();
            return redirect()->route('documents.show', $docId)->with('success', 'Dokumen berhasil disimpan! Silakan cek detail atau cetak PDF.');
        } catch (\Exception $e) {
            DB::rollBack();
            return back()->withErrors(['error' => 'Gagal menyimpan dokumen: ' . $e->getMessage()])->withInput();
        }
    }

    // Detail Dokumen & Alur TTD Digital
    public function show($id)
    {
        $document = DB::table('documents')
            ->join('users', 'documents.user_id', '=', 'users.id')
            ->select('documents.*', 'users.name as creator_name')
            ->where('documents.id', $id)
            ->first();

        if (!$document) {
            abort(404);
        }

        $items = DB::table('document_items')->where('document_id', $id)->get();
        $approvals = DB::table('document_approvals')
            ->leftJoin('users', 'document_approvals.approver_id', '=', 'users.id')
            ->select('document_approvals.*', 'users.name as approver_name', 'users.signature_path')
            ->where('document_approvals.document_id', $id)
            ->orderBy('document_approvals.step_order', 'asc')
            ->get();

        $nextPending = $approvals->where('status', 'pending')->first();
        $canApprove = $nextPending && $nextPending->approver_role === Auth::user()->role;

        return view('documents.show', compact('document', 'items', 'approvals', 'canApprove', 'nextPending'));
    }
    
    // UPDATE: Proses ACC & Tempel Tanda Tangan Digital
    public function approve($id)
    {
        $user = Auth::user();

        if (!$user->signature_path) {
            return back()->withErrors(['error' => 'Anda belum mengunggah TTD Digital! Silakan upload tanda tangan di halaman Pusat Surat terlebih dahulu.']);
        }

        $approvals = DB::table('document_approvals')
            ->where('document_id', $id)
            ->orderBy('step_order', 'asc')
            ->get();

        $nextPending = $approvals->firstWhere('status', 'pending');

        if (!$nextPending || $nextPending->approver_role !== $user->role) {
            return back()->withErrors(['error' => 'Belum giliran role Anda untuk menandatangani dokumen ini.']);
        }

        try {
            DB::table('document_approvals')->where('id', $nextPending->id)->update([
                'approver_id' => $user->id,
                'status' => 'approved',
                'approved_at' => now(),
                'updated_at' => now(),
            ]);

            // Jika semua pejabat sudah ACC, ubah status dokumen menjadi siap_print
            $remaining = DB::table('document_approvals')
                ->where('document_id', $id)
                ->where('status', 'pending')
                ->count();

            if ($remaining === 0) {
                DB::table('documents')->where('id', $id)->update([
                    'status' => 'siap_print',
                    'updated_at' => now(),
                ]);
            }

            return back()->with('success', 'Dokumen berhasil di-ACC dan tanda tangan digital Anda telah dibubuhkan!');
        } catch (\Exception $e) {
            return back()->withErrors(['error' => 'Gagal memproses ACC: ' . $e->getMessage()]);
        }
    }

    // DELETE: Hapus Dokumen (Menghapus Header & Otomatis Cascade ke Detail & Approvals)
    public function destroy($id)
    {
        try {
            DB::table('documents')->where('id', $id)->delete();
            return redirect()->route('documents.index')->with('success', 'Dokumen beserta rincian itemnya berhasil dihapus!');
        } catch (\Exception $e) {
            return back()->withErrors(['error' => 'Gagal menghapus dokumen: ' . $e->getMessage()]);
        }
    }
}
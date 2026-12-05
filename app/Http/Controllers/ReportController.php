<?php

namespace App\Http\Controllers;

use Barryvdh\DomPDF\Facade\Pdf;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class ReportController extends Controller
{
    // Halaman Pusat Laporan & Filter Periode
    public function index()
    {
        return view('reports.index');
    }

    // 1. Export PDF Laporan Keuangan (Filter Periode Tanggal)
    public function cetakKeuangan(Request $request)
    {
        $startDate = $request->query('start_date');
        $endDate = $request->query('end_date');

        $query = DB::table('finances')
            ->join('users', 'finances.user_id', '=', 'users.id')
            ->select('finances.*', 'users.name as recorder_name');

        if ($startDate && $endDate) {
            $query->whereBetween('finances.transaction_date', [$startDate, $endDate]);
        }

        $finances = $query->orderBy('finances.transaction_date', 'asc')->get();

        $totalMasuk = $finances->where('type', 'masuk')->sum('amount');
        $totalKeluar = $finances->where('type', 'keluar')->sum('amount');
        $sisaSaldo = $totalMasuk - $totalKeluar;

        $pdf = Pdf::loadView('reports.finance_pdf', compact(
            'finances', 'totalMasuk', 'totalKeluar', 'sisaSaldo', 'startDate', 'endDate'
        ))->setPaper('a4', 'portrait');

        return $pdf->stream('Laporan-Keuangan-RuangPanitia.pdf');
    }

    // 2. Export PDF Laporan Rekapitulasi Kegiatan / Auto-LPJ
    public function cetakRekapDokumen(Request $request)
    {
        $status = $request->query('status');
        $startDate = $request->query('start_date');
        $endDate = $request->query('end_date');

        $query = DB::table('documents')
            ->join('users', 'documents.user_id', '=', 'users.id')
            ->select('documents.*', 'users.name as creator_name');

        if ($status) {
            $query->where('documents.status', $status);
        }
        if ($startDate && $endDate) {
            $query->whereBetween('documents.event_date', [$startDate, $endDate]);
        }

        $documents = $query->orderBy('documents.event_date', 'asc')->get();

        // Hitung total anggaran dari seluruh item dokumen yang tampil
        $docIds = $documents->pluck('id');
        $totalAnggaran = DB::table('document_items')->whereIn('document_id', $docIds)->sum('subtotal');

        $pdf = Pdf::loadView('reports.rekap_pdf', compact(
            'documents', 'totalAnggaran', 'status', 'startDate', 'endDate'
        ))->setPaper('a4', 'portrait');

        return $pdf->stream('Laporan-Auto-LPJ-RuangPanitia.pdf');
    }

    // 3. Cetak PDF Surat Peminjaman / Proposal Resmi + TTD Digital
    public function cetakSurat($id)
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

        $pdf = Pdf::loadView('reports.document_pdf', compact('document', 'items', 'approvals'))
            ->setPaper('a4', 'portrait');

        return $pdf->stream('Dokumen-' . str_replace('/', '-', $document->doc_number) . '.pdf');
    }
}
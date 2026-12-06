<?php

use App\Http\Controllers\AuthController;
use App\Http\Controllers\DocumentController;
use App\Http\Controllers\FinanceController;
use App\Http\Controllers\MasterController;
use App\Http\Controllers\MeetingController;
use App\Http\Controllers\ReportController;
use Illuminate\Support\Facades\Route;

Route::get('/', [AuthController::class, 'showLogin'])->name('login');
Route::post('/login', [AuthController::class, 'login'])->name('login.post');
Route::post('/forgot-password', [AuthController::class, 'resetPassword'])->name('password.custom.reset');

Route::middleware('auth')->group(function () {
    Route::get('/dashboard', [AuthController::class, 'dashboard'])->name('dashboard');
    Route::post('/logout', [AuthController::class, 'logout'])->name('logout');

    // Master Data & Jadwal Rapat
    Route::get('/master', [MasterController::class, 'index'])->name('master.index');
    Route::post('/master/divisions', [MasterController::class, 'storeDivision'])->name('master.divisions.store');
    Route::post('/master/users', [MasterController::class, 'storeUser'])->name('master.users.store');
    Route::get('/meetings', [MeetingController::class, 'index'])->name('meetings.index');
    Route::post('/meetings', [MeetingController::class, 'store'])->name('meetings.store');

    // Transaksi Keuangan & Foto Nota
    Route::get('/finances', [FinanceController::class, 'index'])->name('finances.index');
    Route::post('/finances', [FinanceController::class, 'store'])->name('finances.store');
    Route::put('/finances/{id}', [FinanceController::class, 'update'])->name('finances.update');
    Route::delete('/finances/{id}', [FinanceController::class, 'destroy'])->name('finances.destroy');

    // Transaksi Header-Detail Surat & Proposal + TTD Digital
    Route::get('/documents', [DocumentController::class, 'index'])->name('documents.index');
    Route::post('/documents/signature', [DocumentController::class, 'uploadSignature'])->name('documents.signature');
    Route::get('/documents/create', [DocumentController::class, 'create'])->name('documents.create');
    Route::post('/documents', [DocumentController::class, 'store'])->name('documents.store');
    Route::get('/documents/{id}', [DocumentController::class, 'show'])->name('documents.show');
    Route::post('/documents/{id}/approve', [DocumentController::class, 'approve'])->name('documents.approve');
    Route::delete('/documents/{id}', [DocumentController::class, 'destroy'])->name('documents.destroy');

    // Laporan Cetak & Export PDF (Anggota 5)
    Route::get('/reports', [ReportController::class, 'index'])->name('reports.index');
    Route::get('/reports/finances/pdf', [ReportController::class, 'cetakKeuangan'])->name('reports.finances.pdf');
    Route::get('/reports/documents/pdf', [ReportController::class, 'cetakRekapDokumen'])->name('reports.documents.pdf');
    Route::get('/documents/{id}/pdf', [ReportController::class, 'cetakSurat'])->name('documents.pdf');
});
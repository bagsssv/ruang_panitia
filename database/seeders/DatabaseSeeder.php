<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        // 1. Seed Divisi
        $divInti = DB::table('divisions')->insertGetId([
            'name' => 'Pengurus Inti (BPH)',
            'description' => 'Ketua, Sekretaris, dan Bendahara Umum',
            'created_at' => now(), 'updated_at' => now(),
        ]);

        $divAcara = DB::table('divisions')->insertGetId([
            'name' => 'Divisi Acara & Perlengkapan',
            'description' => 'Mengatur rundown kegiatan dan sarana prasarana',
            'created_at' => now(), 'updated_at' => now(),
        ]);

        // 2. Seed 5 Akun Role (Password: password123)
        $ketuaId = DB::table('users')->insertGetId([
            'division_id' => $divInti,
            'name' => 'Bagus (Ketua OSIS)',
            'email' => 'ketua@sekolah.sch.id',
            'password' => Hash::make('password123'),
            'role' => 'ketua',
            'created_at' => now(), 'updated_at' => now(),
        ]);

        DB::table('users')->insert([
            [
                'division_id' => $divInti,
                'name' => 'Siti (Sekretaris)',
                'email' => 'sekretaris@sekolah.sch.id',
                'password' => Hash::make('password123'),
                'role' => 'sekretaris',
                'created_at' => now(), 'updated_at' => now(),
            ],
            [
                'division_id' => $divInti,
                'name' => 'Rina (Bendahara Umum)',
                'email' => 'bendahara@sekolah.sch.id',
                'password' => Hash::make('password123'),
                'role' => 'bendahara',
                'created_at' => now(), 'updated_at' => now(),
            ],
            [
                'division_id' => $divAcara,
                'name' => 'Dimas (Anggota Panitia)',
                'email' => 'anggota@sekolah.sch.id',
                'password' => Hash::make('password123'),
                'role' => 'anggota',
                'created_at' => now(), 'updated_at' => now(),
            ],
            [
                'division_id' => null,
                'name' => 'Pak Hendra (Pembina)',
                'email' => 'pembina@sekolah.sch.id',
                'password' => Hash::make('password123'),
                'role' => 'pembina',
                'created_at' => now(), 'updated_at' => now(),
            ],
        ]);

        // 3. Seed Contoh Transaksi Keuangan
        DB::table('finances')->insert([
            [
                'user_id' => 3,
                'type' => 'masuk',
                'category' => 'Dana Kesiswaan',
                'amount' => 2500000,
                'description' => 'Anggaran awal kegiatan Classmeeting Semester Ganjil',
                'transaction_date' => now()->subDays(5)->toDateString(),
                'created_at' => now(), 'updated_at' => now(),
            ],
            [
                'user_id' => 3,
                'type' => 'keluar',
                'category' => 'Perlengkapan',
                'amount' => 350000,
                'description' => 'Pembelian banner panggung dan tali rafia',
                'transaction_date' => now()->subDays(2)->toDateString(),
                'created_at' => now(), 'updated_at' => now(),
            ],
        ]);

        // 4. Seed Contoh Transaksi Header-Detail (Proposal + RAB + Alur TTD)
        $docId = DB::table('documents')->insertGetId([
            'user_id' => 4,
            'doc_number' => '001/PROP-OSIS/XII/2026',
            'type' => 'proposal',
            'title' => 'Proposal Kegiatan Lomba Classmeeting',
            'target_recipient' => 'Kepala SMK Negeri 4 Bojonegoro',
            'event_date' => now()->addDays(10)->toDateString(),
            'status' => 'menunggu',
            'created_at' => now(), 'updated_at' => now(),
        ]);

        DB::table('document_items')->insert([
            ['document_id' => $docId, 'item_name' => 'Sewa Sound System Aula', 'qty' => 1, 'unit_price' => 500000, 'subtotal' => 500000, 'created_at' => now(), 'updated_at' => now()],
            ['document_id' => $docId, 'item_name' => 'Konsumsi Juri & Panitia', 'qty' => 20, 'unit_price' => 15000, 'subtotal' => 300000, 'created_at' => now(), 'updated_at' => now()],
        ]);

        DB::table('document_approvals')->insert([
            ['document_id' => $docId, 'approver_role' => 'sekretaris', 'step_order' => 1, 'status' => 'pending', 'created_at' => now(), 'updated_at' => now()],
            ['document_id' => $docId, 'approver_role' => 'bendahara', 'step_order' => 2, 'status' => 'pending', 'created_at' => now(), 'updated_at' => now()],
            ['document_id' => $docId, 'approver_role' => 'ketua', 'step_order' => 3, 'status' => 'pending', 'created_at' => now(), 'updated_at' => now()],
            ['document_id' => $docId, 'approver_role' => 'pembina', 'step_order' => 4, 'status' => 'pending', 'created_at' => now(), 'updated_at' => now()],
        ]);
    }
}
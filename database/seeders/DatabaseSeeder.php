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
    }
}
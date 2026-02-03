<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;

class DataAwalSeeder extends Seeder
{
    public function run(): void
    {
        // Seed Level
        DB::table('level')->insert([
            ['nama_level' => 'Admin', 'created_at' => now(), 'updated_at' => now()],
            ['nama_level' => 'Petugas', 'created_at' => now(), 'updated_at' => now()],
        ]);

        // Seed Tarif
        DB::table('tarif')->insert([
            ['daya' => 450, 'tarifperkwh' => 415, 'created_at' => now(), 'updated_at' => now()],
            ['daya' => 900, 'tarifperkwh' => 605, 'created_at' => now(), 'updated_at' => now()],
            ['daya' => 1300, 'tarifperkwh' => 1444.70, 'created_at' => now(), 'updated_at' => now()],
            ['daya' => 2200, 'tarifperkwh' => 1444.70, 'created_at' => now(), 'updated_at' => now()],
        ]);

        // Seed Admin
        DB::table('admin')->insert([
            [
                'username' => 'admin',
                'password' => Hash::make('admin123'),
                'nama_admin' => 'Administrator',
                'id_level' => 1,
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'username' => 'petugas1',
                'password' => Hash::make('petugas123'),
                'nama_admin' => 'Budi Santoso',
                'id_level' => 2,
                'created_at' => now(),
                'updated_at' => now(),
            ],
        ]);

        // Seed Pelanggan
        DB::table('pelanggan')->insert([
            [
                'username' => 'pelanggan1',
                'password' => Hash::make('pelanggan123'),
                'nomor_kwh' => '551234567890',
                'nama_pelanggan' => 'Ahmad Fauzi',
                'alamat' => 'Jl. Merdeka No. 10, Jakarta',
                'id_tarif' => 2,
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'username' => 'pelanggan2',
                'password' => Hash::make('pelanggan123'),
                'nomor_kwh' => '551234567891',
                'nama_pelanggan' => 'Siti Nurhaliza',
                'alamat' => 'Jl. Sudirman No. 25, Jakarta',
                'id_tarif' => 3,
                'created_at' => now(),
                'updated_at' => now(),
            ],
        ]);
    }
}

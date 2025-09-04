<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class RumahSakitSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        DB::table('rumah_sakits')->insert([
            [
                'nama_rumah_sakit' => 'RSUD Sidoarjo',
                'alamat' => 'Jl. Mojopahit No. 667, Sidoarjo',
                'email' => 'rsud_sidoarjo@mail.com',
                'telepon' => '0318961314',
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'nama_rumah_sakit' => 'RS Panti Waluyo',
                'alamat' => 'Jl. A. Yani No. 12, Surabaya',
                'email' => 'panti_waluyo@mail.com',
                'telepon' => '0315678901',
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'nama_rumah_sakit' => 'RS Mitra Keluarga',
                'alamat' => 'Jl. Juanda No. 100, Waru',
                'email' => 'mitra_keluarga@mail.com',
                'telepon' => '0318554433',
                'created_at' => now(),
                'updated_at' => now(),
            ]
        ]);
    }
}
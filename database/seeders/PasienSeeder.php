<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use App\Models\RumahSakit;

class PasienSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        // Ambil ID dari data Rumah Sakit yang sudah ada
        $rsud_sidoarjo_id = RumahSakit::where('nama_rumah_sakit', 'RSUD Sidoarjo')->value('id');
        $panti_waluyo_id = RumahSakit::where('nama_rumah_sakit', 'RS Panti Waluyo')->value('id');

        DB::table('pasiens')->insert([
            [
                'nama_pasien' => 'Budi Santoso',
                'alamat' => 'Jl. Kenangan No. 1',
                'no_telpon' => '081234567890',
                'rumah_sakit_id' => $rsud_sidoarjo_id,
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'nama_pasien' => 'Siti Aminah',
                'alamat' => 'Jl. Pahlawan No. 2',
                'no_telpon' => '087654321098',
                'rumah_sakit_id' => $rsud_sidoarjo_id,
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'nama_pasien' => 'Joko Permana',
                'alamat' => 'Jl. Mawar No. 5',
                'no_telpon' => '085432109876',
                'rumah_sakit_id' => $panti_waluyo_id,
                'created_at' => now(),
                'updated_at' => now(),
            ]
        ]);
    }
}
<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class LaporanSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        for ($i = 1; $i <= 15; $i++) {
            $total_kegiatan = rand(5, 20);
            $rata_rata_capaian = rand(60, 100);

            \App\Models\Laporan::create([
                'id_halaqah' => rand(1, 8),
                'id_periode' => rand(1, 4),
                'total_kegiatan' => $total_kegiatan,
                'rata_rata_capaian' => $rata_rata_capaian,
                'tanggal_generate' => now(),
                'dibuat_oleh' => rand(1, 10),
            ]);
        }
    }
}

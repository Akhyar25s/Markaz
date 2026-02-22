<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class PeriodeSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $periodes = [
            [
                'nama_periode' => 'Periode 2024-2025',
                'tanggal_mulai' => '2024-01-01',
                'tanggal_selesai' => '2024-12-31',
                'status' => 'selesai',
            ],
            [
                'nama_periode' => 'Periode 2025-2026',
                'tanggal_mulai' => '2025-01-01',
                'tanggal_selesai' => '2025-12-31',
                'status' => 'aktif',
            ],
            [
                'nama_periode' => 'Periode 2026-2027',
                'tanggal_mulai' => '2026-01-01',
                'tanggal_selesai' => '2026-12-31',
                'status' => 'aktif',
            ],
            [
                'nama_periode' => 'Periode 2027-2028',
                'tanggal_mulai' => '2027-01-01',
                'tanggal_selesai' => '2027-12-31',
                'status' => 'belum dimulai',
            ],
        ];

        foreach ($periodes as $periode) {
            \App\Models\Periode::create($periode);
        }
    }
}

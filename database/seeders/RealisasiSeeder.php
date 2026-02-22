<?php

namespace Database\Seeders;

use App\Models\Realisasi;
use Faker\Factory as Faker;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class RealisasiSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $faker = Faker::create('id_ID');
        $statuses = ['belum', 'dalam_progres', 'tercapai', 'terlampau'];

        for ($i = 0; $i < 25; $i++) {
            $nilai_target = rand(50, 1000);
            $nilai_realisasi = rand(0, $nilai_target + 100);
            $persentase = round(($nilai_realisasi / $nilai_target) * 100, 2);
            
            if ($persentase >= 100) {
                $status = 'tercapai';
            } elseif ($persentase >= 50) {
                $status = 'dalam_progres';
            } else {
                $status = 'belum';
            }

            Realisasi::create([
                'id_kegiatan' => rand(1, 15),
                'deskripsi_target' => 'Target ' . $faker->words(3, true),
                'nilai_target' => $nilai_target,
                'nilai_realisasi' => $nilai_realisasi,
                'persentase_capaian' => $persentase,
                'status_capaian' => $status,
                'tanggal_input' => $faker->dateTimeBetween('-1 month', 'now'),
            ]);
        }
    }
}

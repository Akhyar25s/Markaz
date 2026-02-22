<?php

namespace Database\Seeders;

use App\Models\Kegiatan;
use Faker\Factory as Faker;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class KegiatanSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $faker = Faker::create('id_ID');

        for ($i = 0; $i < 15; $i++) {
            Kegiatan::create([
                'id_halaqah' => rand(1, 8),
                'judul_kegiatan' => 'Kegiatan ' . $faker->words(3, true),
                'deskripsi' => $faker->paragraph(3),
                'tanggal_kegiatan' => $faker->dateTimeBetween('-1 month', '+2 months'),
                'created_by' => rand(1, 10),
            ]);
        }
    }
}

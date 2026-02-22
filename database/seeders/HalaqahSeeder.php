<?php

namespace Database\Seeders;

use App\Models\Halaqah;
use Faker\Factory as Faker;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class HalaqahSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $faker = Faker::create('id_ID');
        $statuses = ['aktif', 'tidak aktif', 'ditunda'];

        for ($i = 0; $i < 8; $i++) {
            Halaqah::create([
                'nama_halaqah' => 'Halaqah ' . $faker->words(2, true),
                'alamat_id' => rand(1, 15),
                'id_pembina' => rand(1, 10),
                'tanggal_dibuat' => $faker->dateTimeBetween('-1 year', 'now'),
                'status' => $statuses[array_rand($statuses)],
            ]);
        }
    }
}

<?php

namespace Database\Seeders;

use App\Models\AnggotaHalaqah;
use Faker\Factory as Faker;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class AnggotaHalaqahSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $faker = Faker::create('id_ID');
        $statuses = ['aktif', 'tidak aktif', 'keluar'];

        for ($i = 0; $i < 20; $i++) {
            AnggotaHalaqah::create([
                'id_halaqah' => rand(1, 8),
                'id_user' => rand(1, 10),
                'tanggal_bergabung' => $faker->dateTimeBetween('-1 year', 'now'),
                'status_anggota' => $statuses[array_rand($statuses)],
            ]);
        }
    }
}

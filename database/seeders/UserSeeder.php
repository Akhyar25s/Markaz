<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Faker\Factory as Faker;

class UserSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $faker = Faker::create('id_ID');

        for ($i = 0; $i < 10; $i++) {
            User::create([
                'nama' => $faker->name,
                'no_hp' => $faker->phoneNumber,
                'password' => bcrypt('password123'),
                'alamat_id' => rand(1, 15),
                'id_role' => rand(2, 4),
            ]);
        }
    }
}

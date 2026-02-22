<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class LogSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $activities = [
            'Login ke sistem',
            'Logout dari sistem',
            'Membuat halaqah baru',
            'Mengubah data halaqah',
            'Menghapus halaqah',
            'Menambah anggota halaqah',
            'Menghapus anggota halaqah',
            'Membuat kegiatan',
            'Mengubah kegiatan',
            'Menghapus kegiatan',
            'Menginput realisasi',
            'Mengubah realisasi',
            'Menghapus realisasi',
            'Mengakses laporan',
            'Mengekspor laporan',
            'Mengubah data pengguna',
            'Reset password pengguna',
            'Mengubah role pengguna',
        ];

        for ($i = 0; $i < 30; $i++) {
            \App\Models\Log::create([
                'id_user' => rand(1, 10),
                'aktivitas' => $activities[array_rand($activities)],
                'waktu' => now()->subDays(rand(0, 30))->subHours(rand(0, 23))->subMinutes(rand(0, 59)),
            ]);
        }
    }
}

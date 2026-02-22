<?php

namespace Database\Seeders;

use App\Models\Role;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class RoleSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $roles = [
            ['nama_role' => 'Admin', 'deskripsi' => 'Administrator dengan akses penuh'],
            ['nama_role' => 'Manager', 'deskripsi' => 'Manager yang dapat mengelola data'],
            ['nama_role' => 'User', 'deskripsi' => 'User biasa dengan akses terbatas'],
            ['nama_role' => 'Guest', 'deskripsi' => 'Tamu dengan akses minimal'],
        ];

        foreach ($roles as $role) {
            Role::create($role);
        }
    }
}

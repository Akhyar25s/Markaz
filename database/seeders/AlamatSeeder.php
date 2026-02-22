<?php

namespace Database\Seeders;

use App\Models\Alamat;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class AlamatSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $alamat_list = [
          'Timur 1',
          'Timur 2',
          'Timur 3',
          'Selatan',
          'Barat',
          'Tengah',
          'Utara 1',
          'Utara 2',
          'Utara 3',
          'Danda Jaya',
          'Marabahan / Barambai',
          'Tamban',
          'Kapuas',
          'Lamunte',
          'Anjir Wanaraya',
        ];

        foreach ($alamat_list as $alamat) {
            Alamat::create(['nama' => $alamat]);
        }
    }
}

<?php

namespace Database\Seeders;

use App\Models\Tarif;
use Illuminate\Database\Seeder;

class TarifSeeder extends Seeder
{
    public function run(): void
    {
        $tarif = [
            ['ukuran' => 'kecil', 'maks_berat' => 5, 'harga_per_hari' => 3000],
            ['ukuran' => 'sedang', 'maks_berat' => 15, 'harga_per_hari' => 6000],
            ['ukuran' => 'besar', 'maks_berat' => 30, 'harga_per_hari' => 10000],
        ];

        foreach ($tarif as $data) {
            Tarif::updateOrCreate(['ukuran' => $data['ukuran']], $data);
        }
    }
}

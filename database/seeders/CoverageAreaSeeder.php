<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\CoverageArea;

class CoverageAreaSeeder extends Seeder
{
    public function run(): void
    {
        $areas = [
            'Banjarnegara', 'Wonosobo', 'Jember', 'Madiun', 'Surabaya', 'Pasuruan',
            'Probolinggo', 'Salatiga', 'Sragen', 'Solo', 'Purworejo', 'Yogyakarta',
            'Kediri', 'Mojokerto', 'Pati', 'Semarang', 'Malang', 'Kudus', 'Purwokerto'
        ];

        foreach ($areas as $area) {
            CoverageArea::create(['name' => $area]);
        }
    }
}

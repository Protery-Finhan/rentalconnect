<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class RegionSeeder extends Seeder
{
    public function run(): void
    {
        $regions = [
            ['name' => 'Arusha', 'code' => 'AR'],
            ['name' => 'Dar es Salaam', 'code' => 'DSM'],
            ['name' => 'Dodoma', 'code' => 'DO'],
            ['name' => 'Geita', 'code' => 'GE'],
            ['name' => 'Iringa', 'code' => 'IR'],
            ['name' => 'Kagera', 'code' => 'KG'],
            ['name' => 'Katavi', 'code' => 'KA'],
            ['name' => 'Kigoma', 'code' => 'KI'],
            ['name' => 'Kilimanjaro', 'code' => 'KJ'],
            ['name' => 'Lindi', 'code' => 'LN'],
            ['name' => 'Manyara', 'code' => 'MY'],
            ['name' => 'Mara', 'code' => 'MR'],
            ['name' => 'Mbeya', 'code' => 'MB'],
            ['name' => 'Morogoro', 'code' => 'MO'],
            ['name' => 'Mtwara', 'code' => 'MT'],
            ['name' => 'Mwanza', 'code' => 'MW'],
            ['name' => 'Njombe', 'code' => 'NJ'],
            ['name' => 'Pwani', 'code' => 'PW'],
            ['name' => 'Rukwa', 'code' => 'RK'],
            ['name' => 'Ruvuma', 'code' => 'RV'],
            ['name' => 'Shinyanga', 'code' => 'SH'],
            ['name' => 'Simiyu', 'code' => 'SI'],
            ['name' => 'Singida', 'code' => 'SG'],
            ['name' => 'Songwe', 'code' => 'SO'],
            ['name' => 'Tabora', 'code' => 'TB'],
            ['name' => 'Tanga', 'code' => 'TN'],
        ];

        foreach ($regions as $region) {
            DB::table('regions')->updateOrInsert(
                ['name' => $region['name']],
                [
                    'code' => $region['code'],
                    'updated_at' => now(),
                    'created_at' => now(),
                ]
            );
        }
    }
}
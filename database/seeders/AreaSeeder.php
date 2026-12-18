<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class AreaSeeder extends Seeder
{
    public function run(): void
    {
        $areas = [

            'Mikocheni' => [
                'Mikocheni A',
                'Mikocheni B',
            ],

            'Msasani' => [
                'Msasani Peninsula',
                'Masaki',
                'Oysterbay',
            ],

            'Kijitonyama' => [
                'Kijitonyama',
                'Mwenge',
            ],

            'Sinza' => [
                'Sinza A',
                'Sinza B',
                'Sinza C',
                'Sinza D',
            ],

            'Manzese' => [
                'Manzese',
                'Urafiki',
            ],

            'Kimara' => [
                'Kimara',
                'Kimara Baruti',
                'Kimara Temboni',
            ],

            'Kunduchi' => [
                'Kunduchi',
                'Mtongani',
                'Ununio',
            ],

            'Bunju' => [
                'Bunju A',
                'Bunju B',
                'Bunju Beach',
            ],

            'Mwananyamala' => [
                'Mwananyamala',
                'Kambangwa',
            ],

            'Kariakoo' => [
                'Kariakoo',
                'Jangwani',
            ],

            'Buguruni' => [
                'Buguruni',
                'Malapa',
                'Mnyamani',
            ],

            'Mbagala' => [
                'Mbagala',
                'Mbagala Rangi Tatu',
            ],

            'Kigamboni' => [
                'Kigamboni Centre',
                'Kibada',
            ],
        ];

        foreach ($areas as $wardName => $areaNames) {

            $ward = DB::table('wards')
                ->where('name', $wardName)
                ->first();

            if (!$ward) {
                continue;
            }

            foreach ($areaNames as $areaName) {
                DB::table('areas')->updateOrInsert(
                    [
                        'ward_id' => $ward->id,
                        'name' => $areaName,
                    ],
                    [
                        'updated_at' => now(),
                        'created_at' => now(),
                    ]
                );
            }
        }
    }
}
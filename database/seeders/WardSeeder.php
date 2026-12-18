<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class WardSeeder extends Seeder
{
    public function run(): void
    {
        /*
        |--------------------------------------------------------------------------
        | Ward data
        |--------------------------------------------------------------------------
        |
        | Add official Tanzanian ward data here.
        |
        | Structure:
        |
        | [
        |     'District Name' => [
        |         'Ward 1',
        |         'Ward 2',
        |         'Ward 3',
        |     ],
        | ]
        |
        */

        $wards = [

            'Kinondoni' => [
                'Bunju',
                'Goba',
                'Kigogo',
                'Kijitonyama',
                'Kimara',
                'Kunduchi',
                'Mbezi Juu',
                'Mikocheni',
                'Msasani',
                'Mwananyamala',
                'Sinza',
                'Tandale',
                'Ubungo',
            ],

            'Ilala' => [
                'Buguruni',
                'Gerezani',
                'Ilala',
                'Jangwani',
                'Kariakoo',
                'Kisutu',
                'Kivukoni',
                'Mchafukoge',
                'Upanga Magharibi',
                'Upanga Mashariki',
            ],

            'Temeke' => [
                'Azimio',
                'Chamazi',
                'Keko',
                'Kigamboni',
                'Kurasini',
                'Mbagala',
                'Mbagala Kuu',
                'Temeke',
                'Tandika',
                'Toangoma',
            ],

            'Ubungo' => [
                'Goba',
                'Kibamba',
                'Kimara',
                'Kwembe',
                'Mbezi',
                'Mburahati',
                'Makuburi',
                'Manzese',
                'Sinza',
                'Ubungo',
            ],

            'Kigamboni' => [
                'Kibada',
                'Kigamboni',
                'Kimbiji',
                'Mbagala Kuu',
                'Somangila',
                'Tungi',
            ],
        ];

        foreach ($wards as $districtName => $wardNames) {

            $district = DB::table('districts')
                ->where('name', $districtName)
                ->first();

            if (!$district) {
                continue;
            }

            foreach ($wardNames as $wardName) {
                DB::table('wards')->updateOrInsert(
                    [
                        'district_id' => $district->id,
                        'name' => $wardName,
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
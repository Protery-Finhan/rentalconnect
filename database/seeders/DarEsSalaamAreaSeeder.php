<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use RuntimeException;

class DarEsSalaamAreaSeeder extends Seeder
{
    public function run(): void
    {
        $locations = [
            'Buyuni' => [
    'Buyuni',
],

'Chanika' => [
    'Chanika',
],

'Kisutu' => [
    'Kisutu',
],

'Kivule' => [
    'Kivule',
],

'Majohe' => [
    'Majohe',
],

'Mnyamani' => [
    'Mnyamani',
],

'Msongola' => [
    'Msongola',
],

'Mzinga' => [
    'Mzinga',
],

'Pugu Station' => [
    'Pugu Stesheni',
],

'Bonyokwa' => [
    'Bonyokwa',
],
'Kinyerezi' => [
    'Kinyerezi',
],

'Kisukuru' => [
    'Kisukuru',
],

'Liwiti' => [
    'Liwiti',
],

'Minazi Mirefu' => [
    'Minazi Mirefu',
],

'Upanga Magharibi' => [
    'Upanga Magharibi',
],

'Upanga Mashariki' => [
    'Upanga Mashariki',
],

'Zingiziwa' => [
    'Zingiziwa',
],
            'Gongolamboto' => [
                'Guruka Kwalala',
                'Gongo la Mboto',
                'Ulongoni',
            ],

            'Ukonga' => [
                'Ukonga',
                'Mwembe Madafu',
                'Mazizini',
                'Markaz',
                'Mongola Ndege',
            ],

            'Kipawa' => [
                'Mogo',
                'Karakata',
                'Kipawa',
            ],

            'Vingunguti' => [
                'Vingunguti',
                'Kombo',
                'Miembeni',
                'Mtakuja',
                'Mtambani',
            ],

            'Buguruni' => [
                'Madenge',
                'Kisiwani',
                'Malapa',
                'Mivinjeni',
            ],

            'Ilala' => [
                'Sharif Shamba',
                'Mafuriko',
                'Kasulu',
                'Karume',
            ],

            'Kivukoni' => [
                'Sea View',
                'Kitonga',
                'Kibasila',
                'Fire',
            ],

            'Mchafukoge' => [
                'Kitumbini',
                'Mchafukoge',
            ],

            'Kariakoo' => [
                'Kariakoo Magharibi',
                'Kariakoo Kaskazini',
                'Kariakoo Mashariki',
            ],

            'Gerezani' => [
                'Gerezani Mashariki',
                'Gerezani Magharibi',
            ],

            'Jangwani' => [
                'Ukombozi',
                'Mnazi Mmoja',
                'Mtambani A',
                'Mtambani B',
            ],

            'Mchikichini' => [
                'Misheni Kota',
                'Ilala Kota',
                'Msimbazi Bondeni',
            ],

            'Tabata' => [
                'Mandela',
                'Matumbi',
                'Msimbazi',
                'Kisiwani',
                'Tenge',
            ],

            'Kimanga' => [
                'Tembomgwaza',
                'Kimanga Darajani',
            ],

            'Segerea' => [
                'Mgombani',
                'Ugombolwa',
                'Amani',
            ],

            'Kitunda' => [
                'Kitunda Kati',
            ],

            'Pugu' => [
                'Kinyamwezi',
                'Bombani',
                'Kigogo Fresh',
                'Bangulo',
                'Kichangani',
            ],

            'Kiwalani' => [
                'Kigilagila',
                'Yombo',
            ],
        ];

        DB::transaction(function () use ($locations) {
            foreach ($locations as $wardName => $areas) {
                $ward = DB::table('wards')
                    ->join(
                        'districts',
                        'wards.district_id',
                        '=',
                        'districts.id'
                    )
                    ->where('districts.name', 'Ilala')
                    ->where('wards.name', $wardName)
                    ->select('wards.id')
                    ->first();

                if (!$ward) {
                    throw new RuntimeException(
                        "Ward {$wardName} was not found in Ilala."
                    );
                }

                foreach ($areas as $areaName) {
                    DB::table('areas')->updateOrInsert(
                        [
                            'ward_id' => $ward->id,
                            'name' => $areaName,
                        ],
                        [
                            'updated_at' => now(),
                        ]
                    );
                }
            }
        });
    }
}
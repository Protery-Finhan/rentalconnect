<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class DarEsSalaamWardSeeder extends Seeder
{
    public function run(): void
    {
        DB::transaction(function () {

            $districts = [         

'Ilala' => [
    'Bonyokwa',
    'Buguruni',
    'Buyuni',
    'Chanika',
    'Gerezani',
    'Gongolamboto',
    'Ilala',
    'Jangwani',
    'Kariakoo',
    'Kimanga',
    'Kinyerezi',
    'Kipawa',
    'Kipunguni',
    'Kisukuru',
    'Kisutu',
    'Kitunda',
    'Kivukoni',
    'Kivule',
    'Kiwalani',
    'Liwiti',
    'Majohe',
    'Mchafukoge',
    'Mchikichini',
    'Minazi Mirefu',
    'Mnyamani',
    'Msongola',
    'Mzinga',
    'Pugu',
    'Pugu Station',
    'Segerea',
    'Tabata',
    'Ukonga',
    'Upanga Magharibi',
    'Upanga Mashariki',
    'Vingunguti',
    'Zingiziwa',
],
                  'Kinondoni' => [
    'Bunju',
    'Hananasif',
    'Kawe',
    'Kigogo',
    'Kijitonyama',
    'Kimara',
    'Kinondoni',
    'Kunduchi',
    'Mabwepande',
    'Magomeni',
    'Makongo',
    'Makuburi',
    'Makumbusho',
    'Manzese',
    'Mbezi',
    'Mikocheni',
    'Msasani',
    'Mwananyamala',
    'Ndugumbi',
    'Tandale',
],

'Temeke' => [
    'Miburani',
    'Azimio',
    'Tandika',
    'Sandali',
    'Temeke',
    "Chang'ombe",
    'Keko',
    'Kurasini',
    'Mtoni',
    'Buza',
    'Makangarawe',
    'Yombo Vituka',
    'Kilakala',
    'Kijichi',
    'Mbagala Kuu',
    'Toangoma',
    'Mianzini',
    'Kibondemaji',
    'Chamazi',
    'Kilungule',
    'Charambe',
    'Mbagala',
    'Kiburugwa',
],

'Kigamboni' => [
    'Kigamboni',
    'Tungi',
    'Mjimwema',
    'Kibada',
    'Vijibweni',
    'Kimbiji',
    'Pembamnazi',
    'Somangila',
    'Kisarawe II',
],

'Ubungo' => [
    'Ubungo',
    'Sinza',
    'Manzese',
    'Makurumla',
    'Mburahati',
    'Mabibo',
    'Makuburi',
    'Kimara',
    'Saranga',
    'Msigani',
    'Kwembe',
    'Kibamba',
    'Mbezi',
    'Goba',
],

            ];

            foreach ($districts as $districtName => $wards) {

                $district = DB::table('districts')
                    ->where('name', $districtName)
                    ->where('region_id', function ($query) {
                        $query->select('id')
                            ->from('regions')
                            ->where('name', 'Dar es Salaam');
                    })
                    ->first();

                if (!$district) {
                    throw new \RuntimeException(
                        "District {$districtName} not found."
                    );
                }

                foreach ($wards as $wardName) {
                    DB::table('wards')->updateOrInsert(
                        [
                            'district_id' => $district->id,
                            'name' => $wardName,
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
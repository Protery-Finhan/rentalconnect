<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class DistrictSeeder extends Seeder
{
    public function run(): void
    {
        $districts = [

            'Arusha' => [
                'Arusha City',
                'Arusha District',
                'Karatu',
                'Longido',
                'Meru',
                'Monduli',
                'Ngorongoro',
            ],

            'Dar es Salaam' => [
                'Ilala',
                'Kinondoni',
                'Temeke',
                'Ubungo',
                'Kigamboni',
                'Dar es Salaam City',
            ],

            'Dodoma' => [
                'Bahi',
                'Chamwino',
                'Chemba',
                'Dodoma City',
                'Kondoa',
                'Kongwa',
                'Mpwapwa',
            ],

            'Geita' => [
                'Bukombe',
                'Chato',
                'Geita',
                'Mbogwe',
                'Nyang’hwale',
            ],

            'Iringa' => [
                'Iringa Municipal',
                'Iringa District',
                'Kilolo',
                'Mufindi',
            ],

            'Kagera' => [
                'Biharamulo',
                'Bukoba Municipal',
                'Bukoba District',
                'Karagwe',
                'Kyerwa',
                'Missenyi',
                'Muleba',
                'Ngara',
            ],

            'Katavi' => [
                'Mlele',
                'Mpanda Municipal',
                'Nsimbo',
                'Tanganyika',
            ],

            'Kigoma' => [
                'Buhigwe',
                'Kakonko',
                'Kasulu',
                'Kibondo',
                'Kigoma Municipal',
                'Kigoma District',
                'Uvinza',
            ],

            'Kilimanjaro' => [
                'Hai',
                'Moshi Municipal',
                'Moshi District',
                'Mwanga',
                'Rombo',
                'Same',
                'Siha',
            ],

            'Lindi' => [
                'Kilwa',
                'Lindi Municipal',
                'Lindi District',
                'Liwale',
                'Nachingwea',
                'Ruangwa',
            ],

            'Manyara' => [
                'Babati',
                'Babati Municipal',
                'Hanang',
                'Kiteto',
                'Mbulu',
                'Simanjiro',
            ],

            'Mara' => [
                'Bunda',
                'Butiama',
                'Musoma Municipal',
                'Musoma District',
                'Rorya',
                'Serengeti',
                'Tarime',
            ],

            'Mbeya' => [
                'Busokelo',
                'Chunya',
                'Kyela',
                'Mbarali',
                'Mbeya City',
                'Mbeya District',
                'Rungwe',
            ],

            'Morogoro' => [
                'Gairo',
                'Ifakara',
                'Kilombero',
                'Kilosa',
                'Morogoro Municipal',
                'Morogoro District',
                'Mvomero',
                'Ulanga',
            ],

            'Mtwara' => [
                'Masasi Town',
                'Masasi District',
                'Mtwara Municipal',
                'Mtwara District',
                'Nanyumbu',
                'Newala',
                'Tandahimba',
            ],

            'Mwanza' => [
                'Buchosa',
                'Ilemela',
                'Kwimba',
                'Magu',
                'Misungwi',
                'Nyamagana',
                'Sengerema',
                'Ukerewe',
            ],

            'Njombe' => [
                'Ludewa',
                'Makambako',
                'Makete',
                'Njombe Town',
                'Njombe District',
                'Wanging’ombe',
            ],

            'Pwani' => [
                'Bagamoyo',
                'Chalinze',
                'Kibaha Town',
                'Kibaha District',
                'Kisarawe',
                'Mafia',
                'Mkuranga',
                'Rufiji',
            ],

            'Rukwa' => [
                'Kalambo',
                'Nkasi',
                'Sumbawanga Municipal',
                'Sumbawanga District',
            ],

            'Ruvuma' => [
                'Madaba',
                'Mbinga',
                'Namtumbo',
                'Nyasa',
                'Songea Municipal',
                'Songea District',
                'Tunduru',
            ],

            'Shinyanga' => [
                'Bariadi',
                'Busega',
                'Kahama',
                'Kishapu',
                'Shinyanga Municipal',
                'Shinyanga District',
            ],

            'Simiyu' => [
                'Bariadi',
                'Busega',
                'Itilima',
                'Maswa',
                'Meatu',
            ],

            'Singida' => [
                'Ikungi',
                'Iramba',
                'Manyoni',
                'Mkalama',
                'Singida Municipal',
                'Singida District',
            ],

            'Songwe' => [
                'Ileje',
                'Mbozi',
                'Momba',
                'Songwe',
                'Tunduma',
            ],

            'Tabora' => [
                'Igunga',
                'Kaliua',
                'Nzega',
                'Sikonge',
                'Tabora Municipal',
                'Urambo',
                'Uyui',
            ],

            'Tanga' => [
                'Bumbuli',
                'Handeni',
                'Handeni Town',
                'Kilindi',
                'Korogwe',
                'Korogwe Town',
                'Lushoto',
                'Mkinga',
                'Muheza',
                'Pangani',
                'Tanga City',
            ],
        ];

        foreach ($districts as $regionName => $districtNames) {

            $region = DB::table('regions')
                ->where('name', $regionName)
                ->first();

            if (!$region) {
                continue;
            }

            foreach ($districtNames as $districtName) {
                DB::table('districts')->updateOrInsert(
                    [
                        'region_id' => $region->id,
                        'name' => $districtName,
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
<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class DarEsSalaamLocationSeeder extends Seeder
{
    public function run(): void
    {
        DB::transaction(function () {

            // Create Dar es Salaam region if it does not exist
            $regionId = DB::table('regions')
                ->where('name', 'Dar es Salaam')
                ->value('id');

            if (!$regionId) {
                $regionId = DB::table('regions')->insertGetId([
                    'name' => 'Dar es Salaam',
                    'code' => null,
                    'created_at' => now(),
                    'updated_at' => now(),
                ]);
            }

            // Dar es Salaam districts
            $districts = [
                'Ilala',
                'Kinondoni',
                'Temeke',
                'Kigamboni',
                'Ubungo',
            ];

            foreach ($districts as $district) {
                $exists = DB::table('districts')
                    ->where('region_id', $regionId)
                    ->where('name', $district)
                    ->exists();

                if (!$exists) {
                    DB::table('districts')->insert([
                        'region_id' => $regionId,
                        'name' => $district,
                        'code' => null,
                        'created_at' => now(),
                        'updated_at' => now(),
                    ]);
                }
            }
        });
    }
}
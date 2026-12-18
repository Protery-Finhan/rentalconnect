<?php

namespace App\Console\Commands;

use App\Models\Area;
use App\Models\District;
use App\Models\Region;
use App\Models\Ward;
use Illuminate\Console\Command;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\File;

class ImportLocations extends Command
{
    protected $signature = 'locations:import';

    protected $description = 'Import Tanzania regions, districts, wards and areas into RentalConnect';

    public function handle(): int
    {
        $path = database_path('data/tanzania_locations.json');

        if (!File::exists($path)) {
            $this->error('Location dataset not found.');
            $this->line("Expected file:");
            $this->line($path);

            return self::FAILURE;
        }

        $json = File::get($path);
        $locations = json_decode($json, true);

        if (!is_array($locations)) {
            $this->error('Invalid JSON location dataset.');

            return self::FAILURE;
        }

        $this->info('Starting Tanzania location import...');

        DB::transaction(function () use ($locations) {

            foreach ($locations as $regionData) {

                $region = Region::updateOrCreate(
                    [
                        'code' => $regionData['code'],
                    ],
                    [
                        'name' => $regionData['name'],
                    ]
                );

                $this->line("Region: {$region->name}");

                foreach ($regionData['districts'] ?? [] as $districtData) {

                    $district = District::updateOrCreate(
                        [
                            'code' => $districtData['code'],
                        ],
                        [
                            'region_id' => $region->id,
                            'name' => $districtData['name'],
                        ]
                    );

                    foreach ($districtData['wards'] ?? [] as $wardData) {

                        $ward = Ward::updateOrCreate(
                            [
                                'code' => $wardData['code'],
                            ],
                            [
                                'district_id' => $district->id,
                                'name' => $wardData['name'],
                            ]
                        );

                        foreach ($wardData['areas'] ?? [] as $areaData) {

                            Area::updateOrCreate(
                                [
                                    'code' => $areaData['code'],
                                ],
                                [
                                    'ward_id' => $ward->id,
                                    'name' => $areaData['name'],
                                ]
                            );
                        }
                    }
                }
            }
        });

        $this->newLine();
        $this->info('Tanzania location import completed successfully.');

        $this->table(
            ['Location', 'Count'],
            [
                ['Regions', Region::count()],
                ['Districts', District::count()],
                ['Wards', Ward::count()],
                ['Areas', Area::count()],
            ]
        );

        return self::SUCCESS;
    }
}
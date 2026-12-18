<?php

namespace Database\Seeders;

use App\Models\Area;
use App\Models\District;
use App\Models\Region;
use App\Models\Role;
use App\Models\User;
use App\Models\Ward;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        $this->call(RoleSeeder::class);

        /*
        |--------------------------------------------------------------------------
        | Development Location
        |--------------------------------------------------------------------------
        */

        $region = Region::firstOrCreate(
            ['code' => 'DSM'],
            ['name' => 'Dar es Salaam']
        );

        $district = District::firstOrCreate(
            [
                'region_id' => $region->id,
                'name' => 'Ubungo',
            ]
        );

        $ward = Ward::firstOrCreate(
            [
                'district_id' => $district->id,
                'name' => 'Ubungo',
            ]
        );

        Area::firstOrCreate(
            [
                'ward_id' => $ward->id,
                'name' => 'Ubungo',
            ]
        );

        /*
        |--------------------------------------------------------------------------
        | Development Admin
        |--------------------------------------------------------------------------
        */

        $adminRole = Role::where('name', 'admin')->firstOrFail();

        User::updateOrCreate(
            ['email' => 'admin@rentalconnect.test'],
            [
                'role_id' => $adminRole->id,
                'first_name' => 'RentalConnect',
                'last_name' => 'Admin',
                'phone' => '+255700000000',
                'password' => Hash::make('Admin@12345'),
                'status' => 'active',
            ]
        );
    }
}
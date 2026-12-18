<?php

namespace Database\Seeders;

use App\Models\Role;
use Illuminate\Database\Seeder;

class RoleSeeder extends Seeder
{
    public function run(): void
    {
        $roles = [
            ['name'=>'admin','description'=>'System administrator'],
            ['name'=>'agent','description'=>'Rental/property agent'],
            ['name'=>'landlord','description'=>'Property owner/landlord'],
            ['name'=>'tenant','description'=>'Person searching for a rental'],
        ];

        foreach ($roles as $role) {
            Role::updateOrCreate(['name'=>$role['name']], $role);
        }
    }
}

<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    use WithoutModelEvents;

    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        $this->call(CompanySeeder::class);
        $this->call(PersonnelProjectionSeeder::class);
        $this->call(MachinerySeeder::class);
        $this->call(VehicleSeeder::class);
        $this->call(OrganizationHierarchySeeder::class);
        $this->call(EmptyUnitsDemoSeeder::class);
        $this->call(ResourceMovementSeeder::class);
    }
}

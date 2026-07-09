<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        // Only the Super Admin login (plus institution-type reference data) is
        // seeded. Institution admins, campus admins, faculty, and students are
        // all created through the application's CRUD flows.
        $this->call([
            SuperAdminSeeder::class,
            InstitutionTypeSeeder::class,
        ]);
    }
}
